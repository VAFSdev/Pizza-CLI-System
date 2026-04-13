<?php 

require_once __DIR__ . "/../Database/DB_Ingredientes.php";
$SQL_Ingredientes = new DB_Ingredientes();

$Ingredientes = $SQL_Ingredientes->get_all();

echo "\033[2J\033[1;1H";
echo "====== Estoques Baixos ======\n";
if(empty($Ingredientes)){
    echo "Sem ingredientes cadastrados!\n";
}else{
   $Ingredientes = $SQL_Ingredientes->Estoque_Baixo();

   if(!empty($Ingredientes)){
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
    }else{
        echo "\n Sem ingredientes em estoque baixo!";
    }
}

echo "\nDigite qualquer tecla para retornar...\n";
fgets(STDIN);
return;


?>