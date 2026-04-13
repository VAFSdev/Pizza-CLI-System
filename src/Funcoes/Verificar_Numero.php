<?php 

    function verificar_numero_lista(string $valor, array $lista_ids): bool{

        if(!ctype_digit($valor)){
            return false;
        }

        return in_array((int)$valor, $lista_ids);
    }

    function verificar_numero(string $_Quantidade):bool{
        return ctype_digit($_Quantidade);
    }

    function verificar_decimal(string $_Valor){
        if(is_numeric($_Valor)){
            return true;
        }else{
            return false;
        }
    }
        

?>