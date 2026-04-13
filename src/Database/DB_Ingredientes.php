<?php 
    require_once "DB_Connection.php";
    require_once "DB_Pizzas.php";
    require_once "DB_Vendas.php";

    class DB_Ingredientes{

        private $SQL;
        public function __construct()
        {
            try{
                $this->SQL = DB_Connection::getConnection();

            }catch(PDOException $e){
                echo "Database error: {$e->getCode()}\n Message: {$e->getMessage()}";
                exit;
            }
        }

        public function get_all(){
            $stmt = $this->SQL->prepare("SELECT * FROM Ingredientes");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        public function get_allbyID(int $_ID){
            $stmt = $this->SQL->prepare("SELECT * FROM Ingredientes WHERE ID = :ID");
            $stmt->bindValue(":ID", $_ID);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        public function add_Ingrediente(string $_Nome, float $_ValorKG, float $_QTDKG){
            try{
                $this->SQL->beginTransaction();
                $stmt = $this->SQL->prepare("INSERT INTO Ingredientes(Nome, Valor_KG, Quantidade_KG) VALUES(:Nome, :VLR, :QTD)");
                $stmt->bindValue(":Nome", ucwords($_Nome));
                $stmt->bindValue(":VLR", (float) $_ValorKG);
                $stmt->bindValue(":QTD", (float) $_QTDKG);
                $stmt->execute();

                $this->SQL->commit();
                return "Ingrediente adicionado com sucesso!";

            }catch(PDOException $e){
                if ($e->getCode() == 23000){
                    echo "\nJá existe um ingrediente com esse nome\n";
                    return false;
                }else{
                    echo "Database error: {$e->getCode()}\n Message: {$e->getMessage()}";
                    exit;
                }
            }

        }

        public function deletar_ingrediente(int $_ID){
            try{
                $this->SQL->beginTransaction();
                $stmt = $this->SQL->prepare("DELETE FROM Ingredientes WHERE ID = :ID");
                $stmt->bindValue(":ID", $_ID);
                $stmt->execute();

                $this->SQL->commit();
                return true;
            }catch(PDOException $e){
                echo "Database error: {$e->getCode()}\n Message: {$e->getMessage()}";
                exit; 
            }
        }

        public function Estoque_Baixo(){
            try{
                $stmt = $this->SQL->prepare("SELECT * FROM Ingredientes WHERE Quantidade_KG < 2");
                $stmt->execute();

                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            }catch(PDOException $e){
                echo "Database error: {$e->getCode()}\n Message: {$e->getMessage()}";
                exit; 
            }
        }
    }


?>