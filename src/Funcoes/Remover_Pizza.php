<?php 
    echo "\033[2J\033[1;1H";
    echo "====== Remover Pizzas ======\n";

    require_once __DIR__ . "/../Database/DB_Pizzas.php";

    $SQL = new Pizzas();
    $Pizzas = $SQL->get_all();

    $Lista_IDs = [];
    $Lista_IDs = array_column($Pizzas, 'ID');

    if(empty($Pizzas)){
        echo "\nSem pizzas para excluir\n";
        echo "Pressione qualquer tecla para retornar\n";
        fgets(STDIN);
        return;
    }

    while(true){
        echo "\nID  | Nome         |\n";
        echo "----+---------------\n";

        foreach ($Pizzas as $Pizza){
            printf(
                "%-3d | %-12s\n",
                $Pizza['ID'],
                $Pizza['Nome'],
            );
        }

        echo "\nEscolha um ID para excluir:\n ";
        $Excluir = fgets(STDIN);
        
        if (!in_array($Excluir, $Lista_IDs)){
            echo "\n Digite um ID válido";
            continue;
        }else{
            break;
        }
    }

       echo $SQL->Excluir((int) $Excluir);
       echo "\n Digite qualquer tecla para retornar...\n";
       fgets(STDIN);
       return;






  


?>