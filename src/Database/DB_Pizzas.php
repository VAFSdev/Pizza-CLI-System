<?php 

    require_once "DB_Connection.php";
    require_once "DB_Ingredientes.php";
    require_once "DB_Vendas.php";
    require_once "DB_Tamanhos.php";

    /**
     * Summary of Pizzas
     */
    class Pizzas{

        private $SQL;
        private $SQL_Ingredientes;
        private $SQL_Pizzas;
        private $SQL_Vendas;

        /**
         * Inicia a classe de Pizzas, com base no Database SQLite
         */
        public function __construct()
        {
            try{
                
                $this->SQL = DB_Connection::getConnection();
                $this->SQL_Vendas = new DB_Vendas();
                $this->SQL_Ingredientes = new DB_Ingredientes();

            }catch(PDOException $e){
                echo "Database error: {$e->getCode()}\n Message: {$e->getMessage()}";
                exit;
            }
        }

        /**
         * Retorna todos as minhas pizzas em uma array associativa
         * @return array
         */
        public function get_all(){
            try{
                $stmt = $this->SQL->prepare("SELECT Pizzas.ID, Pizzas.Nome, Tam.Tamanho as 'Tamanho', Item.'Custo_Uni' as 'Custo', Item.Preco as 'Preco' FROM Pizzas JOIN Tamanhos Tam ON Tam.ID = Pizzas.Tamanho_ID LEFT JOIN Itens_Vendas Item ON Item.Pizza_ID = Pizzas.ID GROUP BY Pizzas.ID ORDER BY Pizzas.Nome, Tamanho ASC");
                $stmt->execute();
                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            }catch(PDOException $e){
                echo "Database error: {$e->getCode()}\n Message: {$e->getMessage()}";
                exit;
            }
        }

        public function get_allbyID(int $_ID){
            try{
                $stmt = $this->SQL->prepare("SELECT *, Tam.Multiplicador as 'Multiplicador' FROM Pizzas JOIN Tamanhos Tam ON Tam.ID = Pizzas.Tamanho_ID WHERE Pizzas.ID = :ID");
                $stmt->bindValue(":ID", $_ID);
                $stmt->execute();
                return $stmt->fetch(PDO::FETCH_ASSOC);
            }catch(PDOException $e){
                echo "Database error: {$e->getCode()}\n Message: {$e->getMessage()}";
                exit;
            }
        }


        public function add_Pizza(string $_Nome, array $_Ingredientes, array $_Quantidade, int $_Tamanho_ID){
            try{

                /**
                 * Verifica se Pizza já existe no DB
                 */
                $this->SQL->beginTransaction(); //Guarda cada registro no DB;

                $stmt = $this->SQL->prepare("SELECT ID FROM Pizzas WHERE Nome = :Nome");
                $stmt->bindValue(":Nome", ucwords($_Nome));
                $stmt->execute();
                $Pizza = $stmt->fetch(PDO::FETCH_ASSOC);
                
                
                if(!($Pizza)){
                    /**
                    * Adiciona Pizza no DB de Pizzas
                    */
                
                    $stmt = $this->SQL->prepare("INSERT INTO Pizzas(Nome, Tamanho_ID) Values(:Nome, :Tamanho)");
                    $stmt->bindValue(":Nome", ucwords($_Nome));
                    $stmt->bindValue(":Tamanho", $_Tamanho_ID);
                    $stmt->execute();

                    /**
                     * Capturar ID da pizza adicionada
                     */
                    $Pizza_ID = $this->SQL->lastInsertId();
                }else{

                    $Pizza_ID = (int) $Pizza['ID'];
                }
                
                /**
                 * Adiciona Pizza na relação de pizzas e ingredientes
                 */

                
                $stmt = $this->SQL->prepare("INSERT INTO Pizzas_Ingredientes(Pizza_ID, Ingrediente_ID, Quantidade_Gramas) VALUES(:Pizza, :Ingrediente, :Quantidade)");

                for ($i = 0; $i < count($_Ingredientes); $i++){
                    $stmt->bindValue(":Pizza", $Pizza_ID);
                    $stmt->bindValue(":Ingrediente", (int) $_Ingredientes[$i]);
                    $stmt->bindValue(":Quantidade", (int) $_Quantidade[$i]);
                    $stmt->execute();
                }

                $this->SQL->commit(); //Salva tudo no DB;

                return "\nPizza adicionada com sucesso!";

            }catch(PDOException $e){
                if ($e->getCode() == 23000){
                    return "Não é possível adicionar uma pizza igual ou com ingredientes iguais";
                    
                }else{
                    $this->SQL->rollBack(); //Aborta querys SQL;
                    echo "Database error: {$e->getCode()}\n Message: {$e->getMessage()}";
                    exit;
                }
            }
        }

        public function Excluir(int $_ID){
            try{
                $this->SQL->beginTransaction();

                $stmt = $this->SQL->prepare("DELETE FROM Pizzas WHERE ID = :ID");
                $stmt->bindValue(":ID", $_ID);
                $stmt->execute();

                $this->SQL->commit();
                return "\nPizza excluída com sucesso!";
            }catch(PDOException $e){
                $this->SQL->rollBack(); //Aborta querys SQL;
                echo "Database error: {$e->getCode()}\n Message: {$e->getMessage()}";
                exit;
            }

        }

        public function Vender_Pizza(array $_Pedido){

            try{
        
                $this->SQL->beginTransaction();
        
                $ID_Venda = $this->SQL_Vendas->add_Venda();
        
                $Valor_Total = 0;
        
                foreach($_Pedido as $Item){
        
                    $stmt = $this->SQL->prepare(
                        "SELECT 
                            pi.Ingrediente_ID,
                            pi.Quantidade_Gramas,
                            i.Nome,
                            i.Valor_KG
                        FROM Pizzas_Ingredientes pi
                        JOIN Ingredientes i
                            ON i.ID = pi.Ingrediente_ID
                        WHERE pi.Pizza_ID = :Pizza"
                    );
                    
                    $stmt->bindValue(":Pizza", $Item['Pizza']);
                    $stmt->execute();
        
                    $Ingredientes = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
                    $Pizza = $this->get_allbyID($Item['Pizza']);
        
                    $update = $this->SQL->prepare(
                        "UPDATE Ingredientes
                        SET Quantidade_KG = Quantidade_KG - :Quantidade
                        WHERE ID = :ID
                        AND Quantidade_KG >= :Quantidade"
                    );
        
                    $Valor_Pizza = 0;
        
                    foreach ($Ingredientes as $Ingrediente){
        
                        /**
                         * quantidade usada no estoque (considera quantidade de pizzas)
                         */
                        $QTD_KG = ($Ingrediente['Quantidade_Gramas'] / 1000) * $Item['Quantidade'];
        
                        $update->bindValue(":Quantidade", $QTD_KG);
                        $update->bindValue(":ID", $Ingrediente['Ingrediente_ID']);
                        $update->execute();
        
                        if($update->rowCount() === 0){
        
                            echo "\nIngrediente em falta: {$Ingrediente['Nome']}";
                            echo "\nA pizza {$Pizza['Nome']} não pode ser feita";
                            echo "\nVenda cancelada!";
        
                            $this->SQL->rollBack();
                            return false;
                        }
        
                        /**
                         * valor de UMA pizza
                         */

                        $Valor_Pizza += $Ingrediente['Valor_KG'] * ($Ingrediente['Quantidade_Gramas'] / 1000);
                    }
        
                    /**
                     * aplica multiplicador de tamanho
                     */
                    $Preco_Final_Pizza = $Valor_Pizza * $Item['Tamanho'];
        
                    $this->SQL_Vendas->add_item_venda(
                        (int)$ID_Venda,
                        (int)$Item['Pizza'],
                        (int)$Item['Tamanho_ID'],
                        (int)$Item['Quantidade'],
                        (float)$Preco_Final_Pizza,
                        (float)$Valor_Pizza
                    );
        
                    /**
                     * soma no total considerando quantidade
                     */
                    $Valor_Total += $Preco_Final_Pizza * $Item['Quantidade'];
                }
        
                $this->SQL_Vendas->Update_Venda($ID_Venda, $Valor_Total);
        
                $this->SQL->commit();
        
                return [$Valor_Total, $ID_Venda];
        
            }catch(PDOException $e){
        
                if($this->SQL->inTransaction()){
                    $this->SQL->rollBack();
                }
        
                echo "Database error: {$e->getCode()}\n Message: {$e->getMessage()}";
        
                return false;
            }
        }
        
    }
?>