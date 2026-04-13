<?php 
    function verificar_string(string $_string): bool{
        if((trim($_string ) !== '') && !empty($_string)){
            return true;
        }else{
            return false;
        }
    }

?>