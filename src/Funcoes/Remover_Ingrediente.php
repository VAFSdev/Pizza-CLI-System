<?php 
    require_once __DIR__ . "/../Database/DB_Ingredientes.php";
    require_once "Verificar_Numero.php";

    $SQL = new DB_Ingredientes();
    $Ingrediente = $SQL->get_all();

    echo "\033[2J\033[1;1H";
    echo "====== Remover Ingrediente ======\n";
    if(empty($Ingredientes)){
        echo "Sem ingredientes cadastrados!\n";
        echo "Aperta qualquer tecla para retornar...\n";
        fgets(STDIN);
        return;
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

    while (true){
        echo "\nSelecione o ID do ingrendiente que deseja remover:\n";
        $Excluir = trim(fgets(STDIN));

        if(verificar_numero($Excluir) && verificar_numero_lista($Excluir, $Ingrediente)){
            break;
        }else{
            echo "\nOpção inválida";
        }
    }

    if($SQL->deletar_ingrediente($Excluir)){
        echo "\nIngrediente deletado com sucesso!";
        echo "\nDigite qualquer tecla para continuar...\n";
        fgets(STDIN);
        return;
    }




?>