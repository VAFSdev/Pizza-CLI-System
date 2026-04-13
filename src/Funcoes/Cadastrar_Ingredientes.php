<?php 

    require_once __DIR__ . "/../Database/DB_Ingredientes.php";
    require_once "Verificar_string.php";
    require_once "Verificar_Numero.php";

        $SQL = new DB_Ingredientes();
        $Ingredientes = $SQL->get_all();
        

        echo "\033[2J\033[1;1H";
        echo "====== Adicionar Ingredientes ======\n";
        if(empty($Ingredientes)){
            echo "Sem ingredientes cadastrados!\n";
        }else{
           echo "\nID  | Nome         | Valor por KG | Quantidade (KG)\n";
           echo "----+--------------+--------------+----------------\n";

           foreach ($Ingredientes as $Ingrediente){
                printf(
                    "%-3d | %-12s | %12.2f | %14.2f\n",
                    $Ingrediente['ID'],
                    $Ingrediente['Nome'],
                    $Ingrediente['Valor_KG'],
                    $Ingrediente['Quantidade_KG']
                );
            }
        }

        $Lista_Ingredientes = array_column($Ingredientes, "Nome");

        while(true){
            echo "\nDigite o nome do ingrediente:\n";
            $Nome = trim(fgets(STDIN));

            if (in_array(ucwords($Nome), $Lista_Ingredientes)){
                echo "Esse ingrediente já está cadastrado no sistema";
                continue;
            }

            if (verificar_string($Nome) == true){
                "\033[2J\033[1;1H";
                break;
            }else{
                echo "\nNome inválido";
            }
        }

        while (true){
            echo "\nDigite o valor por KG do ingrediente:\n";
            $VLR = fgets(STDIN);
            $VLR = str_replace(",", ".", $VLR);

            if(verificar_decimal($VLR)){
                break;
            }else{
                echo "\nInsira um valor válido:\n";
            }

        }

        while(true){
            echo "\nDigite a quantidade em KG no estoque\n";
            $QTD = fgets(STDIN);

            if(verificar_decimal($QTD)){
                break;
            }else{
                echo "\nInsira um valor válido:\n";
            }
        }

        echo "\nInserindo ingredientes no DB\n";
        $SQL->add_Ingrediente($Nome, $VLR, $QTD);

        echo "\nAperte qualquer tecla para continuar...\n";
        fgets(STDIN);
        return;










?>