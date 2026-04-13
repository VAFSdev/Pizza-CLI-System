<?php 
    class DB_Connection extends PDO{

    private static $instance = null;

    private $DSN = "sqlite:" . __DIR__ . "/../../database/Pizzaria.db";

    private function __construct(){
        parent::__construct($this->DSN);
        $this->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    public static function getConnection(){

        if(self::$instance === null){
            self::$instance = new self();
        }

        return self::$instance;
    }

}

?>