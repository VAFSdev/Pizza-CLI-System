<?php 


    require_once __DIR__ . "/../Database/DB_Vendas.php";

    $Vendas = new DB_Vendas();
    $Vendas = $Vendas->get_comandas_limit();
    $QTD_Vendas = count($Vendas);
    $SQL_Vendas = new DB_Vendas();

    echo "\033[2J\033[1;1H";
    echo "\n====== Comandas ======\n";

    if($QTD_Vendas > 0){
        $Comanda = 1;
        echo "\nÚltimas {$QTD_Vendas} vendas:\n";
        foreach($Vendas as $Venda){
            echo "\nComprovante {$Comanda} de {$QTD_Vendas}:\n";

            echo "\nComprovante do cliente:\n";
            echo "===================================\n";
            echo "=========PIZZARIA CLI SYS==========\n";
            echo "Data e hora: " . date("d/m/Y H:i", strtotime($Venda['Venda_Data'])) . "\n";
            echo "Número da venda: #{$Venda['Venda_ID']}\n";
            echo "Modo de entrega: {$Venda['Modo_Entrega']}\n";

            switch ($Venda['Modo_Entrega']){
                case "Delivery":
                    echo "Nome do Cliente: {$Venda['Nome_Cliente']}\n";
                    echo "Endereço: {$Venda['Endereco']}\n";
                    echo "Observação: {$Venda['observacao']}\n";
                    break;
                case "Levar":
                    echo "Nome do Cliente: {$Venda['Nome_Cliente']}\n";
                    if ($Venda['Prioridade'] == true){
                        echo "Prioridade: SIM\n";
                    }else{
                        echo "Prioridade: NÃO\n";
                    }

                    echo "Observação: {$Venda['observacao']}";
                    break;
                case "Comer Local":
                    echo "Mesa: {$Venda['Mesa']}\n";
                    if ($Venda['Prioridade'] == true){
                        echo "Prioridade: SIM\n";
                    }else{
                        echo "Prioridade: NÃO\n";
                    }

                    echo "Observação: {$Venda['observacao']}\n";
                    break;
            }
            echo "===================================\n";
            echo "==============ITENS================\n";

        
            foreach($SQL_Vendas->get_byID_ItensVendas($Venda['Venda_ID']) as $Item){
                echo "\n{$Item['Quantidade']}x       {$Item['Pizza']}({$Item['Tamanho']})   R$ " . number_format($Item['Preco'], 2, ',', '.') . "\n";
            }

            echo "\nTotal: R$" . number_format($Venda['Valor_Total'], 2, ',', '.') . "\n";
            echo "-------------------------------------\n";
            echo "Obrigado pela preferência!\n\n";
            
            echo "\nComanda gerada para cozinha:\n";
            echo "===================================\n";
            echo "=========PIZZARIA CLI SYS==========\n";
            echo "Pedido: #{$Venda['Venda_ID']}\n";
            echo "Hora: " . date("H:i", strtotime($Venda['Venda_Data'])) . "\n";
            echo "Modo de entrega: {$Venda['Modo_Entrega']}\n";
            
            switch ($Venda['Modo_Entrega']){
                case "Delivery":
                    echo "Nome do Cliente: {$Venda['Nome_Cliente']}\n";
                    echo "Endereço: {$Venda['Endereco']}\n";
                    echo "Observação: {$Venda['observacao']}\n";
                    break;
                case "Levar":
                    echo "Nome do Cliente: {$Venda['Nome_Cliente']}\n";
                    if ($Venda['Prioridade'] == true){
                        echo "Prioridade: SIM\n";
                    }else{
                        echo "Prioridade: NÃO\n";
                    }

                    echo "Observação: {$Venda['observacao']}";
                    break;
                case "Comer Local":
                    echo "Mesa: {$Venda['Mesa']}\n";
                    if ($Venda['Prioridade'] == true){
                        echo "Prioridade: SIM\n";
                    }else{
                        echo "Prioridade: NÃO\n";
                    }

                    echo "Observação: {$Venda['observacao']}\n";
                    break;
            }

            echo "===================================\n";
            echo "==============ITENS================\n";
            foreach($SQL_Vendas->get_byID_ItensVendas($Venda['Venda_ID']) as $Item){
                echo "\n{$Item['Quantidade']}x       {$Item['Pizza']}({$Item['Tamanho']})\n";
            }

            $Comanda++;
        }
    }else{
        echo "\nSem comandas disponíveis\n";
        echo "\nAperte qualquer tecla para retornar\n";
        fgets(STDIN);
        return;
    }

    while(true){
        echo "\n[0]Exibir todas as comandas      [1]Sair\n";
        $Opção = trim(fgets(STDIN));

        switch($Opção){
            case '0':
                require __DIR__ . "/../Funcoes/Exibir_Comandas.php";
                break;
            case '1':
                return;
            default:
                echo 'Opção inválida';
        }
    }

    

?>