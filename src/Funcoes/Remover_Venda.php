<?php 
     require_once "Verificar_Numero.php";
     require_once "Verificar_string.php";
     require_once __DIR__ . "/../Database/DB_Vendas.php";
     $SQL_Vendas = new DB_Vendas();
     $Vendas = $SQL_Vendas->get_all();

     $Lista_Vendas = array_column($Vendas, "ID");
 
         echo "\033[2J\033[1;1H";
         if (!empty($Vendas)){
            echo "\nVendas cadastradas do dia " . date("d/m/Y") .":";
            echo "\nID  | Horário      | Valor Total\n";
            echo "----+--------------+---------------\n";

            foreach ($Vendas as $Venda){
                printf(
                    "%-3d | %-12s | %13.2f\n",
                    $Venda['ID'],
                    date_format(date_create($Venda['Data']), "H:i"),
                    $Venda['Valor_Total']
                );
            }
         }else{
             echo "\nNenhuma venda cadastrada ainda...\n";
             echo "Aperte qualquer tecla para retornar\n";
             fgets(STDIN);
             return;
         }

         while(true){
            echo "\nSelecione o ID da venda que deseja excluir:\n";
            $ID_Venda = (int) trim(fgets(STDIN), "\n");

            if(in_array($ID_Venda, $Lista_Vendas)){
                break;
            }else{
                echo "\nID inválido, digite novamente\n";
            }
         }

         $Venda = $SQL_Vendas->Remover_Venda((int) $ID_Venda);
         
         echo "Aperte qualquer tecla para retornar\n";
         fgets(STDIN);
         return;




?>