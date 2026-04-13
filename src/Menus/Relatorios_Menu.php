<?php 
    echo "\033[2J\033[1;1H";
    echo "\n====== Relatórios ======\n";

        while(true){
            echo "\n[0] Resumo do Dia     [1] Pizzas mais vendidas       [2] Estoques baixos     [3] Retornar\n";
            $Opção = trim(fgets(STDIN));

            switch($Opção){
                case '0':
                    require __DIR__ . "/../Funcoes/Resumo.php";
                    break;
                case '1':
                    require __DIR__ . "/../Funcoes/Score_Pizzas.php";
                    break;
                case '2':
                    require __DIR__ . "/../Funcoes/Estoque_Baixo.php";
                    break;
                case '3':
                    return;
                default:
                    echo 'Opção inválida';
            }
        }


?>