<?php 

    require_once "DB_Connection.php";
    require_once "DB_Ingredientes.php";
    require_once "DB_Pizzas.php";
    require_once "DB_Tamanhos.php";

    class DB_Vendas{

        private $SQL;

        public function __construct()
        {   
            try{
                $this->SQL = DB_Connection::getConnection();

            }catch(PDOException $e){
                echo "Database error: {$e->getCode()}\n Message: {$e->getMessage()}";
            }
        }

        public function get_all_bydate(){
            try{
                $Inicio = date("Y-m-d 00:00:00");
                $Fim = date("Y-m-d 23:59:59");

                $stmt = $this->SQL->prepare("SELECT * FROM Vendas WHERE Data >= :Inicio AND Data <= :Fim");
                $stmt->bindValue(":Inicio", $Inicio);
                $stmt->bindValue(":Fim", $Fim);
                $stmt->execute();

                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            }catch(PDOException $e){
                echo "Database error: {$e->getCode()}\n Message: {$e->getMessage()}";
            }
        }

        public function get_all(){
            try{
                $this->SQL->beginTransaction();
                $stmt = $this->SQL->prepare("SELECT * FROM Vendas ORDER BY Data DESC");
                $stmt->execute();

                $this->SQL->commit();
                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            }catch(PDOException $e){
                echo "Database error: {$e->getCode()}\n Message: {$e->getMessage()}";
            }
        }

        public function get_all_limit(){
            try{
                $this->SQL->beginTransaction();
                $stmt = $this->SQL->prepare("SELECT * FROM Vendas ORDER BY Data DESC LIMIT 10");
                $stmt->execute();

                $this->SQL->commit();
                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            }catch(PDOException $e){
                echo "Database error: {$e->getCode()}\n Message: {$e->getMessage()}";
            }
        }

        public function add_Venda(){
            try{
                date_default_timezone_set("America/Sao_Paulo");
                $stmt = $this->SQL->prepare("INSERT INTO Vendas(Data, Valor_Total) VALUES (:Data, :VLR_T)");
                $stmt->bindValue(":Data", date("Y-m-d H:i:s"));
                $stmt->bindValue(":VLR_T", 0);
                $stmt->execute();


                return $this->SQL->lastInsertId();
            }catch(PDOException $e){
                echo "Database error: {$e->getCode()}\n Message: {$e->getMessage()}";
                return false;
            }
        }

        public function Update_Venda(int $_ID, float $_VLR){
            try{
                $stmt = $this->SQL->prepare("UPDATE Vendas SET Valor_Total = :VLR WHERE ID = :ID");
                $stmt->bindValue(":VLR", $_VLR);
                $stmt->bindValue(":ID", $_ID);
                $stmt->execute();
            }catch(PDOException $e){
                echo "Database error: {$e->getCode()}\n Message: {$e->getMessage()}";
                exit;
            }
        }

        public function add_item_venda(int $_Venda_ID, int $_Pizza_ID, int $_Tamanho_ID, int $_Quantidade, float $_Preco, float $_Preco_Uni){
            try{
                $stmt = $this->SQL->prepare("INSERT INTO Itens_Vendas(Venda_ID, Pizza_ID, Tamanho_ID, Quantidade, Preco, Custo_Uni) VALUES (:Venda, :Pizza, :Tamanho, :Quantidade, :Preco, :Custo)");
                $stmt->bindValue(":Venda", $_Venda_ID);
                $stmt->bindValue(":Pizza", $_Pizza_ID);
                $stmt->bindValue(":Tamanho", $_Tamanho_ID);
                $stmt->bindValue(":Quantidade", $_Quantidade);
                $stmt->bindValue(":Preco", $_Preco);
                $stmt->bindValue(":Custo", $_Preco_Uni);
                $stmt->execute();
            }catch(PDOException $e){
                echo "Database error: {$e->getCode()}\n Message: {$e->getMessage()}";
                exit;
            }
        }

        public function add_pedido(int $_Venda_ID, string $_Modo_Entrega, string $_Nome_Cliente = '', string $_Endereco = '', string $_Mesa = '', bool $_Prioridade = false, string $_OBS = ''){
            try{
                $this->SQL->beginTransaction();
                $stmt = $this->SQL->prepare("INSERT INTO Pedidos(Venda_ID, Modo_Entrega, Nome_Cliente, Endereco, Mesa, Prioridade, observacao) VALUES (:Venda, :M_Entrega, :Nome, :Endereco, :Mesa, :Prioridade, :observacao)");
                $stmt->bindValue(":Venda", $_Venda_ID);
                $stmt->bindValue(":M_Entrega", $_Modo_Entrega);
                $stmt->bindValue(":Nome", $_Nome_Cliente);
                $stmt->bindValue(":Endereco", $_Endereco);
                $stmt->bindValue(":Mesa", $_Mesa);
                $stmt->bindValue(":Prioridade", $_Prioridade);
                $stmt->bindValue(":observacao", $_OBS);
                $stmt->execute();

                $this->SQL->commit();
            }catch(PDOException $e){
                $this->SQL->rollBack();
                echo "Database error: {$e->getCode()}\n Message: {$e->getMessage()}";
                exit;
            }
        }

        public function get_byID_ItensVendas(int $_IDVenda){
            try{
                $this->SQL->beginTransaction();

                $stmt = $this->SQL->prepare("SELECT Piz.Nome as 'Pizza', Tam.Tamanho as 'Tamanho', Item.Quantidade as 'Quantidade', Item.Preco as 'Preco' FROM Itens_Vendas Item JOIN Pizzas Piz ON Piz.ID = Item.Pizza_ID JOIN Tamanhos Tam ON Tam.ID = Item.Tamanho_ID WHERE Item.Venda_ID = :ID ORDER BY Piz.Nome");
                $stmt->bindValue(":ID", $_IDVenda);
                $stmt->execute();

                $this->SQL->commit();

                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            }catch(PDOException $e){
                $this->SQL->rollBack();
                echo "Database error: {$e->getCode()}\n Message: {$e->getMessage()}";
                exit;
            }
        }

        public function Remover_Venda(int $_IDVenda){


            /**
             * Primeiro, em itens_vendas capturar a quantidade de pizzas e O ID da pizza
             */


            /**
             * Captar todos os ingredientes gastos em Pizzas_Ingredientes com o ID da pizza 
             * Adicionar ingredientes já gastos de volta em Ingrendientes             
             * 
             */

            /**
             * Deletar Itens_Vendas, Pedidos, E Vendas com o ID $_IDVenda */ 


            try{
                $this->SQL->beginTransaction();

                $stmt = $this->SQL->prepare("SELECT Pizza_ID, Quantidade FROM Itens_Vendas WHERE Venda_ID = :ID");
                $stmt->bindValue(":ID", $_IDVenda);
                $stmt->execute();

                $Pizzas = $stmt->fetchAll(PDO::FETCH_ASSOC); //Quantidade e ID da pizza capturados

                foreach ($Pizzas as $Pizza){
                    $stmt = $this->SQL->prepare("SELECT Ingrediente_ID, Quantidade_Gramas FROM Pizzas_Ingredientes WHERE Pizza_ID = :ID");
                    $stmt->bindValue(":ID", $Pizza['Pizza_ID']);
                    $stmt->execute();

                    $Ingredientes = $stmt->fetchAll(PDO::FETCH_ASSOC); //IDs dos ingredientes das pizza e quantidade de cada um capturados

                    foreach($Ingredientes as $Ingrediente){
                            $stmt = $this->SQL->prepare("UPDATE Ingredientes SET Quantidade_KG = Quantidade_KG + :QTD WHERE ID = :ID");
                            $stmt->bindValue(":ID", $Ingrediente['Ingrediente_ID']);
                            
                            $QTD = ($Ingrediente['Quantidade_Gramas'] / 1000 ) * $Pizza['Quantidade']; //Converte para KG

                            $stmt->bindValue(":QTD", $QTD);
                            $stmt->execute();
                    }
                }

                /**
                 * Deletar registros
                 */

                 /**
                  * Deletar de Itens_Vendas
                  */

                  $stmt = $this->SQL->prepare("DELETE FROM Itens_Vendas WHERE Venda_ID = :ID");
                  $stmt->bindValue(":ID", $_IDVenda);
                  $stmt->execute();

                  /**
                   * Deletar de Pedidos
                   */

                  $stmt = $this->SQL->prepare("DELETE FROM Pedidos WHERE Venda_ID = :ID");
                  $stmt->bindValue(":ID", $_IDVenda);
                  $stmt->execute();

                  /**
                   * Deletar Venda
                   */
                
                   $stmt = $this->SQL->prepare("DELETE FROM Vendas WHERE ID = :ID");
                   $stmt->bindValue(":ID", $_IDVenda);
                   $stmt->execute();


                $this->SQL->commit();

                echo "\nVenda removida com sucesso!\n";
                return true;

            }catch(PDOException $e){
                $this->SQL->rollBack();
                echo "Database error: {$e->getCode()}\n Message: {$e->getMessage()}";
                exit;
            }

        }

        public function Somar_Vendas(){
            try{
                $stmt = $this->SQL->prepare("SELECT Sum(Valor_Total) as 'Valor_Total' FROM Vendas");
                $stmt->execute();
            
                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            }catch(PDOException $e){
                echo "Database error: {$e->getCode()}\n Message: {$e->getMessage()}";
                exit;
            }
        }

        public function Resumo_Dia(){
            try{
                /**
                 * Vendas realizadas no dia
                 * Quantidade de pizzas vendidas
                 * Faturamento total
                 * Ticket Médio = faturamento / qtd de vendas
                 */

                 /**
                  * Vendas
                  */
                
                  $Inicio = date("Y-m-d 00:00:00");
                  $Fim = date("Y-m-d 23:59:59");

                  $stmt = $this->SQL->prepare("SELECT COALESCE(Count(ID), 0) as 'QTD_Vendas' FROM Vendas WHERE Data BETWEEN :Inicio AND :Fim");
                  $stmt->bindValue(":Inicio", $Inicio);
                  $stmt->bindValue(":Fim", $Fim);
                  $stmt->execute();

                  $Vendas = $stmt->fetch(PDO::FETCH_ASSOC);

                  /**
                   * Pizzas
                   */

                   $stmt = $this->SQL->prepare("SELECT COALESCE(SUM(Item.Quantidade), 0) as 'QTD_Pizzas', Sum((Item.Quantidade * Preco) - (Item.Quantidade * Custo_Uni)) as 'Lucro', Sum(Item.Quantidade * Custo_Uni) as 'Custo' FROM Itens_Vendas Item JOIN Vendas Ven ON Ven.ID = Item.Venda_ID WHERE Ven.Data BETWEEN :Inicio AND :Fim");
                   $stmt->bindValue(":Inicio", $Inicio);
                   $stmt->bindValue(":Fim", $Fim);
                   $stmt->execute();

                   $QTD_Pizzas = $stmt->fetch(PDO::FETCH_ASSOC);

                   /**
                    * Faturamento total no dia
                    */

                    $stmt = $this->SQL->prepare("SELECT COALESCE(Sum(Valor_Total), 0) as 'Valor_Total' FROM Vendas WHERE Data BETWEEN :Inicio AND :Fim");
                    $stmt->bindValue(":Inicio", $Inicio);
                    $stmt->bindValue(":Fim", $Fim);
                    $stmt->execute();

                    $Faturamento = $stmt->fetch(PDO::FETCH_ASSOC);

                    $Ticket_Medio = 0;

                    if ($Vendas['QTD_Vendas'] > 0){
                        $Ticket_Medio = $Faturamento['Valor_Total'] / $Vendas['QTD_Vendas'];
                    }
                    
                    


                    return [$Vendas['QTD_Vendas'], $QTD_Pizzas['QTD_Pizzas'], $Faturamento['Valor_Total'], $Ticket_Medio, $QTD_Pizzas['Lucro'], $QTD_Pizzas['Custo']];


            }catch(PDOException $e){
                echo "Database error: {$e->getCode()}\n Message: {$e->getMessage()}";
                exit;
            }
        }

        public function Score_Pizzas(){
            try{
                $stmt = $this->SQL->prepare("SELECT P.Nome as 'Pizza', Sum(Item.Quantidade) as 'Quantidade', Item.Custo_Uni as 'Custo', Item.Preco as 'Preco' FROM Itens_Vendas Item JOIN Pizzas P ON P.ID = Item.Pizza_ID GROUP BY P.ID ORDER BY Quantidade DESC LIMIT 10");
                $stmt->execute();

                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            }catch(PDOException $e){
                echo "Database error: {$e->getCode()}\n Message: {$e->getMessage()}";
                exit;
            }
        }

        public function Score_Pizzas_Daily(){
            try{

                $Inicio = date("Y-m-d 00:00:00");
                $Fim = date("Y-m-d 23:59:59");
                $stmt = $this->SQL->prepare("SELECT P.Nome as 'Pizza', Sum(Item.Quantidade) as 'Quantidade', Item.Custo_Uni as 'Custo', Item.Preco as 'Preco' FROM Itens_Vendas Item JOIN Pizzas P ON P.ID = Item.Pizza_ID JOIN Vendas Ven ON Ven.ID = Item.Venda_ID WHERE Ven.Data BETWEEN :inicio AND :fim GROUP BY P.ID ORDER BY Quantidade DESC LIMIT 10");
                $stmt->bindValue(":inicio", $Inicio);
                $stmt->bindValue(":fim", $Fim);
                $stmt->execute();

                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            }catch(PDOException $e){
                echo "Database error: {$e->getCode()}\n Message: {$e->getMessage()}";
                exit;
            }
        }

        public function get_comandas_limit(){
            try{
                /**
                 * Capturar data da venda, ID da venda e Valor total de Vendas
                 */
                /**
                 * De pedidos, capturar modo de entrega e depois tratar com switch
                 */

                $stmt = $this->SQL->prepare("SELECT Ven.ID as 'Venda_ID', Ven.Data as 'Venda_Data', Ven.Valor_Total, Ped.Modo_Entrega, Ped.Nome_Cliente, Ped.Endereco, Ped.Mesa, Ped.Prioridade, Ped.observacao FROM Pedidos Ped JOIN Vendas Ven ON Venda_ID = Ped.Venda_ID ORDER BY Venda_Data DESC LIMIT 10 ");
                $stmt->execute();

                return $stmt->fetchAll(PDO::FETCH_ASSOC);

            }catch(PDOException $e){
                echo "Database error: {$e->getCode()}\n Message: {$e->getMessage()}";
                exit;
            }

        }

        public function get_comandas(){
            try{
                /**
                 * Capturar data da venda, ID da venda e Valor total de Vendas
                 */
                /**
                 * De pedidos, capturar modo de entrega e depois tratar com switch
                 */

                $stmt = $this->SQL->prepare("SELECT Ven.ID as 'Venda_ID', Ven.Data as 'Venda_Data', Ven.Valor_Total, Ped.Modo_Entrega, Ped.Nome_Cliente, Ped.Endereco, Ped.Mesa, Ped.Prioridade, Ped.observacao FROM Pedidos Ped JOIN Vendas Ven ON Venda_ID = Ped.Venda_ID ORDER BY Venda_Data DESC");
                $stmt->execute();

                return $stmt->fetchAll(PDO::FETCH_ASSOC);

            }catch(PDOException $e){
                echo "Database error: {$e->getCode()}\n Message: {$e->getMessage()}";
                exit;
            }
        }

    }


?>