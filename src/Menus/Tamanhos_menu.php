<?php 

    require_once __DIR__ . "/../Database/DB_Tamanhos.php";

    $SQL = new DB_Tamanhos();
    $Tamanhos = $SQL->get_all();

    echo "\033[2J\033[1;1H";
    echo "\n====== Gerenciar Tamanhos ======\n";
    

    while(true){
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
        }

        echo "\n[0] Cadastrar Tamanho     [1] Remover tamanho       [2]Sair\n";
        $Opção = trim(fgets(STDIN));

        switch($Opção){
            case '0':
                require __DIR__ . "/../Funcoes/Cadastrar_Tamanho.php";
                break;
            case '1':
                require __DIR__ . "/../Funcoes/Remover_Tamanho.php";
                break;
            case '2':
                return;
            default:
                echo 'Opção inválida';
        }
    }

?>