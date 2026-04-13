<?php 
    date_default_timezone_set("America/Sao_Paulo");

    while (true){
        echo "\033[2J\033[1;1H";
        echo ("\n====== Pizzaria CLI Software ======\n");
        echo "Escolha uma opção:\n";
        echo "[0] Gerenciar Pizzas     [1] Gerenciar Ingredientes     [2] Gerenciar Tamanhos        [3] Realizar Vendas     [4] Relatórios       [5] Comandas        [6] Sair\n";
        $Opção = trim(fgets(STDIN));

        switch ($Opção){
            case '0':
                require __DIR__ ."/src/Menus/Pizza_Menu.php";
                break;
            case '1':
                require __DIR__ . "/src/Menus/Ingredientes_Menu.php";
                break;
            case '2':
                require __DIR__ . "/src/Menus/Tamanhos_menu.php";
                break;
            case '3':
                require __DIR__ . "/src/Menus/Venda_Menu.php";
                break;
            case '4':
                require __DIR__ . "/src/Menus/Relatorios_Menu.php";
                break;
            case '5':
                require __DIR__ . "/src/Menus/Comandas_Menu.php";
                break;
            case '6':
                echo "\nExecução finalizada pelo operador!";
                exit;
                
            default:
                echo "Opção inválida";

        }
    }
  

?>