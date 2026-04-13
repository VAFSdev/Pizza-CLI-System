<?php 
    /**
     * Selecionar Pizza a ser vendida
     */

    date_default_timezone_set("America/Sao_Paulo");
    require_once __DIR__ . "/../Database/DB_Pizzas.php";
    require_once "Verificar_Numero.php";
    require_once "Verificar_string.php";
    require_once __DIR__ . "/../Database/DB_Vendas.php";
    $SQL_Vendas = new DB_Vendas();
    $SQL = new Pizzas();
    $Pizzas = $SQL->get_all();
    $Lista_Pizzas = array_column($Pizzas, "ID");

        echo "\033[2J\033[1;1H";
        if (!empty($Pizzas)){
            echo "\nPizzas cadastradas:";
            echo "\nID  | Nome         | Tamanho      |\n";
            echo "----+---------------+--------------+\n";

            foreach ($Pizzas as $Pizza){
                printf(
                    "%-3d | %-12s | %-3s\n",
                    $Pizza['ID'],
                    $Pizza['Nome'],
                    $Pizza['Tamanho']
                );
            }
        }else{
            echo "\nNenhuma pizza cadastrada ainda...\n";
            echo "Aperte qualquer tecla para retornar\n";
            fgets(STDIN);
            return;
        }

        $Resposta = "S";
        $Array_Respostas = ['S', 'N'];
        $Valor_Total = 0;
        $Pedido = [];

        while($Resposta == "S"){

            while(true){

                echo "\nSelecione o ID da pizza:\n";
                $Pizza_ID = trim(fgets(STDIN));

                if(verificar_numero_lista($Pizza_ID, $Lista_Pizzas)){
                    break;
                }else{
                    echo "\nID inválido, digite novamente\n";
                }
            }

            while(true){
                echo "\nDigite a quantidade de pizzas:\n";
                $Quantidade = trim(fgets(STDIN));

                if(verificar_numero($Quantidade)){
                    break;
                }else{
                    echo "\nDigite um número válido";
                }
            }

            $Multiplicador = $SQL->get_allbyID((int) $Pizza_ID);

            $Pedido[] = [
                'Pizza' => (int) $Pizza_ID,
                'Quantidade' => (int) $Quantidade,
                'Tamanho' => (float) $Multiplicador['Multiplicador'],
                'Tamanho_ID' => (int) $Multiplicador['Tamanho_ID']
            ];

            while(true){
                echo "\nDeseja adicionar mais uma pizza para venda? (S/N)\n";
                $Resposta = trim(strtoupper(fgets(STDIN)));

                if(in_array($Resposta, $Array_Respostas)){
                    break;
                }else{
                    echo "\nDigite uma resposta válida\n";
                }
            }   
        }
    
        while(true){
            echo "\nSelecione uma opção de modo de entrega:\n";
            echo "[0] Delivery     [1] Levar para casa     [2] Comer no Restaurante\n";
            $Opção = trim(fgets(STDIN));
        
        
            switch ($Opção){
                case '0':
                    $Modo_Entrega = "Delivery";
                     $SQL = new Pizzas();
                     $Venda = $SQL->Vender_Pizza($Pedido);
                    
                    while(true){
                        echo "\nDigite o nome do cliente:\n";
                        $Nome_Cliente = trim(fgets(STDIN), "\n");

                        if (verificar_string($Nome_Cliente)){
                            break;
                        }else{
                            echo "\nDigite um nome válido!\n";
                        }
                    }

                    while(true){
                         echo "\nDigite o endereço:\n";
                        $Endereco = trim(fgets(STDIN), "\n");

                        if (verificar_string($Endereco)){
                            break;
                        }else{
                            echo "\nDigite um endereço válido!\n";
                        }
                    }

                    echo "\nObservação:\n";
                    $OBS = trim(fgets(STDIN), "\n");

                    /**
                     * Chamar função
                     */
                    
                    $SQL_Vendas->add_pedido($Venda[1], $Modo_Entrega, $Nome_Cliente, $Endereco, '', false, $OBS);
                    echo "\nPedido adicionado com sucesso!";

                    break 2;           
                case '1':
                    $Modo_Entrega = "Levar";
                    $SQL = new Pizzas();
                     $Venda = $SQL->Vender_Pizza($Pedido);

                     while(true){
                        echo "\nDigite o nome do cliente:\n";
                        $Nome_Cliente = trim(fgets(STDIN), "\n");

                        if (verificar_string($Nome_Cliente)){
                            break;
                        }else{
                            echo "\nDigite um nome válido!\n";
                        }
                    }

                    while(true){
                        echo "\nÉ prioridade (S/N):\n";
                        $Prioridade = strtoupper(trim(fgets(STDIN)));

                        if (in_array($Prioridade, ['S', 'N'])){
                            if($Prioridade == "S"){
                                $Prioridade = true;
                            }else{
                                $Prioridade = false;
                            }
                            break;
                        }else{
                            echo "\nDigite uma resposta válida!\n";
                        }
                    }

                    echo "\nObservação:\n";
                    $OBS = trim(fgets(STDIN), "\n");

                    /**
                     * Chamar função
                     */
                    
                    $SQL_Vendas->add_pedido($Venda[1], $Modo_Entrega, $Nome_Cliente, '', '', $Prioridade, $OBS);


                    break 2;
                case '2':
                    $Modo_Entrega = "Comer Local";
                        $SQL = new Pizzas();
                        $Venda = $SQL->Vender_Pizza($Pedido);

                     while(true){
                        echo "\nInsira a mesa:\n";
                        $Mesa = trim(fgets(STDIN));

                        if (verificar_string($Mesa)){
                            break;
                        }else{
                            echo "\nDigite uma mesa válida\n";
                        }
                    }
                    
                    while(true){
                        echo "\nÉ prioridade (S/N):\n";
                        $Prioridade = strtoupper(trim(fgets(STDIN)));

                        if (in_array($Prioridade, ['S', 'N'])){
                            if($Prioridade == "S"){
                                $Prioridade = true;
                            }else{
                                $Prioridade = false;
                            }
                            break;
                        }else{
                            echo "\nDigite uma resposta válida!\n";
                        }
                    }

                    echo "\nObservação:\n";
                    $OBS = trim(fgets(STDIN), "\n");

                    /**
                     * Chamar função
                     */

                    $SQL_Vendas->add_pedido($Venda[1], $Modo_Entrega, '', '', $Mesa, $Prioridade, $OBS);

                    break 2;
                default:
                    echo "Opção Inválida";
    
            }
        }



       

        if($Venda !== false){
            echo "\nComprovante do cliente:\n";
            echo "===================================\n";
            echo "=========PIZZARIA CLI SYS==========\n";
            echo "Data e hora: " . date("d/m/Y H:i:s") . "\n";
            echo "Número da venda: #{$Venda[1]}\n";
            echo "Modo de entrega: {$Modo_Entrega}\n";
            switch ($Modo_Entrega){
                case "Delivery":
                    echo "Nome do Cliente: {$Nome_Cliente}\n";
                    echo "Endereço: {$Endereco}\n";
                    echo "Observação: {$OBS}\n";
                    break;
                case "Levar":
                    echo "Nome do Cliente: {$Nome_Cliente}\n";
                    if ($Prioridade == true){
                        echo "Prioridade: SIM\n";
                    }else{
                        echo "Prioridade: NÃO\n";
                    }

                    echo "Observação: {$OBS}";
                    break;
                case "Comer Local":
                    echo "Mesa: {$Mesa}\n";
                    if ($Prioridade == true){
                        echo "Prioridade: SIM\n";
                    }else{
                        echo "Prioridade: NÃO\n";
                    }

                    echo "Observação: {$OBS}\n";
                    break;
            }
            echo "===================================\n";
            echo "==============ITENS================\n";
            foreach($SQL_Vendas->get_byID_ItensVendas($Venda[1]) as $Item){
                echo "\n{$Item['Quantidade']}x       {$Item['Pizza']}({$Item['Tamanho']})   R$ " . number_format($Item['Preco'], 2, ',', '.') . "\n";
            }

            echo "\nTotal: R$" . number_format($Venda[0], 2, ',', '.') . "\n";
            echo "-------------------------------------\n";
            echo "Obrigado pela preferência!\n";
            
            echo "Aperte para gerar a comanda:\n";
            fgets(STDIN);
            echo "\nComanda gerada:\n";
            echo "===================================\n";
            echo "=========PIZZARIA CLI SYS==========\n";
            echo "Pedido: #{$Venda[1]}\n";
            echo "Hora: " . date("H:i") . "\n";
            echo "Modo de entrega: {$Modo_Entrega}\n";
            
            switch ($Modo_Entrega){
                case "Delivery":
                    echo "Nome do Cliente: {$Nome_Cliente}\n";
                    echo "Observação: {$OBS}\n";
                    break;
                case "Levar":
                    echo "Nome do Cliente: {$Nome_Cliente}\n";
                    if ($Prioridade == true){
                        echo "Prioridade: SIM\n";
                    }else{
                        echo "Prioridade: NÃO\n";
                    }

                    echo "Observação: {$OBS}";
                    break;
                case "Comer Local":
                    echo "Mesa: {$Mesa}\n";
                    if ($Prioridade == true){
                        echo "Prioridade: SIM\n";
                    }else{
                        echo "Prioridade: NÃO\n";
                    }

                    echo "Observação: {$OBS}\n";
                    break;
            }

            echo "===================================\n";
            echo "==============ITENS================\n";
            foreach($SQL_Vendas->get_byID_ItensVendas($Venda[1]) as $Item){
                echo "\n{$Item['Quantidade']}x       {$Item['Pizza']}({$Item['Tamanho']})\n";
            }

            echo "\nAperte qualquer tecla para retornar\n";
            fgets(STDIN);
            return;

        }


?>