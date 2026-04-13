<?php 
    require_once __DIR__ . "/../Database/DB_Vendas.php";
    date_default_timezone_set("America/Sao_Paulo");

    $SQL = new DB_Vendas();
    $Vendas = $SQL->get_all_limit();

    echo "\033[2J\033[1;1H";
    echo "\n====== Gerenciar Vendas ======\n";
    

    while(true){
        if (!empty($Vendas)){
                echo "\nÚltimas 10 Vendas cadastradas:";
                echo "\nID  | Horário      | Valor Total\n";
                echo "----+--------------+---------------\n";

                foreach ($Vendas as $Venda){
                    printf(
                        "%-3d | %-12s | %13.2f\n",
                        $Venda['ID'],
                        date("H:i", strtotime($Venda['Data'])),
                        $Venda['Valor_Total']
                    );
                }
        }else{
            echo "\nSem vendas cadastradas";
        }

        while(true){
            echo "\n[0] Cadastrar Venda     [1] Remover Venda       [2]Exibir tudo      [3]Sair\n";
            $Opção = trim(fgets(STDIN));

            switch($Opção){
                case '0':
                    require __DIR__ . "/../Funcoes/Cadastrar_Venda.php";
                    break;
                case '1':
                    require __DIR__ . "/../Funcoes/Remover_Venda.php";
                    break;
                case '2':
                    require __DIR__ . "/../Funcoes/Exibir_Vendas.php";
                    break;
                case '3':
                    return;
                default:
                    echo 'Opção inválida';
            }
        }
    }




?>