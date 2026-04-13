<?php 
    require_once __DIR__ . "/.../../../Database/DB_Tamanhos.php";
    require_once "Verificar_Numero.php";
    require_once "Verificar_string.php";

    $SQL = new DB_Tamanhos();
    $Tamanhos = $SQL->get_all();
    $Lista_Tamanhos = array_column($Tamanhos, "ID");

    echo "\033[2J\033[1;1H";
    
    echo "\n====== Cadastrar Tamanho ======\n";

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
        echo "\nSem tamanhos cadastrados\n";
        echo "Pressione qualquer tecla para continuar...\n";
        fgets(STDIN);
        return;
    }

    while(true){
        echo "\nSelecione um ID do tamanho que deseja excluir:\n";
        $ID = trim(fgets(STDIN));

        if(verificar_numero_lista($ID, $Lista_Tamanhos)){
            break;
        }else{
            echo "Digite um ID válido";
        }
    }

    if($SQL->deletar_tamanho($ID)){
        echo "\nTamanho deletado com sucesso!\n";
        echo "Aperte qualquer tecla para retornar...\n";
        fgets(STDIN);
        return;
    }else{
        echo "Aperte qualquer tecla para retornar...\n";
        fgets(STDIN);
        return;
    }



?>