<?php 
    require_once __DIR__ . "/../Database/DB_Vendas.php";
    date_default_timezone_set("America/Sao_Paulo");

    $Vendas = new DB_Vendas();
    $Vendas_Info = $Vendas->Resumo_Dia();

    echo "\033[2J\033[1;1H";
    
    echo "\n==============================\n";
    echo "\n========Resumo Diário=========\n";
    echo "\n Data: ". date("d/m/Y");
    echo "\n Vendas realizadas: ". ($Vendas_Info[0] !== null  ? number_format($Vendas_Info[0], 0, ",", ".") : "0");
    echo "\n Pizzas vendidas: ". ($Vendas_Info[1] !== null ? number_format($Vendas_Info[1], 0, ",", ".") : "0");
    echo "\n Faturamento: R$". ($Vendas_Info[2] !== null ? number_format($Vendas_Info[2], 2, ",", ".") : "0.00");
    echo "\n Ticket Médio: R$" . ($Vendas_Info[3] !== null ? number_format($Vendas_Info[3], 2, ",", ".") : "0.00");
    echo "\n Custo Total: R$" . ($Vendas_Info[5] !== null ? number_format($Vendas_Info[5], 2, ",", ".") : "0.00");
    echo "\n Lucro: R$" . ($Vendas_Info[4] !== null ? number_format($Vendas_Info[4], 2, ",", ".") : "0.00");
    echo "\n-----------------------------\n";
    echo "Aperte qualquer tecla para retornar\n";
    fgets(STDIN);
    return;

?>