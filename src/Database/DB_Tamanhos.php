<?php 
    require_once "DB_Connection.php";
    require_once "DB_Pizzas.php";
    require_once "DB_Ingredientes.php";
    require_once "DB_Vendas.php";

    class DB_Tamanhos{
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
            try{
                $this->SQL->beginTransaction();
                $stmt = $this->SQL->prepare("SELECT * FROM Tamanhos");
                $stmt->execute();
                
                $this->SQL->commit();

                return $stmt->fetchAll(PDO::FETCH_ASSOC);

            }catch(PDOException $e){
                $this->SQL->rollBack();
                echo "Database error: {$e->getCode()}\n Message: {$e->getMessage()}";
                exit;
            }
        }

        public function get_allbyID(int $_ID){
            try{
                $this->SQL->beginTransaction();
                $stmt = $this->SQL->prepare("SELECT * FROM Tamanhos WHERE ID = :ID");
                $stmt->bindValue(":ID", $_ID);
                $stmt->execute();
                
                $this->SQL->commit();

                return $stmt->fetchAll(PDO::FETCH_ASSOC);

            }catch(PDOException $e){
                $this->SQL->rollBack();
                echo "Database error: {$e->getCode()}\n Message: {$e->getMessage()}";
                exit;
            }
        }

        public function add_tamanho(string $_Tamanho, float $_Multiplicador){
            try{
                $this->SQL->beginTransaction();
                $stmt = $this->SQL->prepare("INSERT INTO Tamanhos(Tamanho, Multiplicador) VALUES (:Tamanho, :Multiplicador)");
                $stmt->bindValue(":Tamanho", $_Tamanho);
                $stmt->bindValue(":Multiplicador", $_Multiplicador);
                $stmt->execute();

                $this->SQL->commit();
                return true;

            }catch(PDOException $e){
                if ($e->getCode() == 23000){
                    echo "Não é possivel adicionar tamanhos com a mesma sigla";
                }else{
                  echo "Database error: {$e->getCode()}\n Message: {$e->getMessage()}";
                }

                return false;
            }
        }

        public function deletar_tamanho(int $_ID){
            try{
                $this->SQL->beginTransaction();
                $stmt = $this->SQL->prepare("DELETE FROM Tamanhos WHERE ID = :ID");
                $stmt->bindValue(":ID", $_ID);
                $stmt->execute();

                $this->SQL->commit();
                return true;
            }catch(PDOException $e){
                echo "Database error: {$e->getCode()}\n Message: {$e->getMessage()}";
                return false;  
            }
        }
    }


?>