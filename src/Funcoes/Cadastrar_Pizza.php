<?php
    
    require_once "Verificar_string.php";

    echo "\n====== Cadastrar pizza ======";

    require_once __DIR__ . "/../Database/DB_Ingredientes.php";

    $Ingredientes = new DB_Ingredientes();
    
    if (empty($Ingredientes->get_all())){
        echo "\nNenhum ingrediente cadastrado, cadastre um primeiro para adicionar uma nova pizza";
        echo "\nAperte qualquer tecla para continuar...\n";
        fgets(STDIN);
        return;
    }

    while(true){
        echo "\033[2J\033[1;1H";
        echo "\nDigite o nome da pizza:\n";
        $Nome = trim(fgets(STDIN));
        if (verificar_string($Nome) == true):
            break;
        endif;
    }

    require_once __DIR__ . "/Verificar_Numero.php";

        $Resposta = "S";
        $Lista_Ingredientes = [];
        $Lista_Quantidade = [];

        $ingredientes_lista = $Ingredientes->get_all();
        $ingredientes_ids = array_column($ingredientes_lista, 'ID');

        while (strtoupper($Resposta) == "S"){
            echo "\033[2J\033[1;1H";
            echo "\nID  | Nome         | Valor por KG | Quantidade (KG)\n";
            echo "----+--------------+--------------+----------------\n";

            foreach ($Ingredientes->get_all() as $Ingrediente){
                printf(
                    "%-3d | %-12s | %12.2f | %14.2f\n",
                    $Ingrediente['ID'],
                    $Ingrediente['Nome'],
                    $Ingrediente['Valor_KG'],
                    $Ingrediente['Quantidade_KG']
                );
            }

            echo "\n\nSelecione o ID do ingrediente da Pizza:\n";
            $Ingrediente = trim(fgets(STDIN));

            if(!verificar_numero_lista($Ingrediente, $ingredientes_ids)){
                echo "\nDigite uma opção válida\n";
                fgets(STDIN);
                continue;
            }

            if(!in_array($Ingrediente, $Lista_Ingredientes)){

                $Lista_Ingredientes[] = (int) $Ingrediente;
                

                while(true){
                    echo "\033[2J\033[1;1H";
                    echo "\nDigite a quantidade do ingrediente selecionado (em gramas):\n";
                    $Quantidade = trim(fgets(STDIN));

                    if (verificar_numero($Quantidade)){
                        break;
                    }else{
                        echo "\nDigite um número válido\n";
                    }
                }

                $Lista_Quantidade[] = (int) $Quantidade;

                

                while(true){

                    echo "\nDeseja adicionar mais ingredientes? (S/N)\n";
                    $Resposta = strtoupper(trim(fgets(STDIN)));

                    if(in_array($Resposta, ['S','N'])){
                        break;
                    }

                }

            }else{

                echo "\nEsse ingrediente já está adicionado\n";
                fgets(STDIN);

            }


        }

        /**
         * Pedir para selecionar um tamanho
         */

         require_once __DIR__ . "/../Database/DB_Tamanhos.php";
         $SQL_Tamanho = new DB_Tamanhos();
         $Tamanhos = $SQL_Tamanho->get_all();

         echo "\033[2J\033[1;1H";


         if (!empty($Tamanhos)){
            echo "\nTamanhos cadastrados:";
            echo "\nID  | Tamanho      | Multiplicador\n";
            echo "----+--------------+---------------\n";

            foreach ($Tamanhos as $Tamanho){
                printf(
                    "%-3d | %-12s | %13.2f\n",
                    $Tamanho['ID'],
                    $Tamanho['Tamanho'],
                    $Tamanho['Multiplicador']
                );
            }

        }else{
            echo "\nSem tamanhos cadastrados";
            echo "\n Aperte qualquer tecla para voltar ao menu\n";
            fgets(STDIN);
            return;

        }

        $Tamanho_IDs = array_column($Tamanhos, 'ID');

        while(true){
            echo "\nSelecione o ID de um dos tamanhos de pizza: \n";
            $ID_Tamanho = trim(fgets(STDIN));

            if (in_array($ID_Tamanho, $Tamanho_IDs)){
                break;
            }else{
                echo "\nDigite um ID válido";
            }
        }

        echo "\033[2J\033[1;1H";
        echo "\nInserindo Pizza no Banco de Dados...\n";
        
        require_once __DIR__ . "/../Database/DB_Pizzas.php";
        $Pizza = new Pizzas();
        echo $Pizza->add_Pizza($Nome, $Lista_Ingredientes, $Lista_Quantidade, (int) $ID_Tamanho);
        echo "\n Aperte qualquer tecla para voltar ao menu\n";
        fgets(STDIN);
        return;

        





    
    



?>