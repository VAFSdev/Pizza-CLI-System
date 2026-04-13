<?php 
    require_once __DIR__ . "/../Database/DB_Ingredientes.php";
    $SQL = new DB_Ingredientes();
    $Ingredientes = $SQL->get_all();
    var_dump($Ingredientes);

    echo "\033[2J\033[1;1H";
    echo "====== Gerenciar Ingredientes ======\n";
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

    while(true){ 
        echo "\n[0] Cadastrar Ingredientes    [1] Excluir Ingredientes   [2] Sair\n";
        $Opção = fgets(STDIN);
        switch($Opção){
            case '0':
                require __DIR__ . "/../Funcoes/Cadastrar_Ingredientes.php";
                break;
            case '1':
                require __DIR__ . "/../Funcoes/Remover_Ingrediente.php";
                break;
            case '2':
                return;
            default:
                echo "Opção inválida";
        }
    }

    





?>