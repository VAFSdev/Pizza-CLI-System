<?php 
    require_once __DIR__ . "/../Database/DB_Vendas.php";
    date_default_timezone_set("America/Sao_Paulo");

    $SQL = new DB_Vendas();
    $Vendas = $SQL->get_all();

    echo "\033[2J\033[1;1H";
    echo "\n====== Exibir Vendas ======\n";
    

    while(true){
        if (!empty($Vendas)){
                echo "\nVendas cadastradas: ";
                echo "\nID  | Data      | Valor Total\n";
                echo "----+--------------+---------------\n";

                foreach ($Vendas as $Venda){
                    printf(
                        "%-3d | %-12s | %13.2f\n",
                        $Venda['ID'],
                        date_format(date_create($Venda['Data']), "d/m/Y H:i"),
                        $Venda['Valor_Total']
                    );
                }

                $Valor_Total = $SQL->Somar_Vendas();
                echo "Valor Total: R$" . number_format($Valor_Total[0]['Valor_Total'], 2, ",", ".");
                break;
        }else{
            echo "\nSem vendas cadastradas";
            break;
        }
    }

    echo "\nDigite qualquer tecla para retornar...\n";
    fgets(STDIN);
    return;

?>