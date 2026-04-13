<?php 
    require_once __DIR__ . "/.../../../Database/DB_Tamanhos.php";
    require_once "Verificar_Numero.php";
    require_once "Verificar_string.php";

    $SQL = new DB_Tamanhos();
    $Tamanhos = $SQL->get_all();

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
        echo "\nSem tamanhos cadastrados";
    }

    while(true){
        echo "\nDigite a sigla do Tamanho:\n";
        $Tamanho = trim(fgets(STDIN));

        if(verificar_string($Tamanho)){
            break;
        }else{
            echo "Digite uma sigla válida";
        }
    }

    while(true){
        echo "\nDigite a taxa de lucro em cima do valor da pizza, em porcentagem:\n";
        $Taxa = trim(fgets(STDIN));
        
        if(verificar_decimal($Taxa)){
            $Lucro = ($Taxa / 100) + 1;
            break;
        }else{
            echo "Insira um valor válido";
        }
    }

    if(!$SQL->add_tamanho(strtoupper($Tamanho), $Lucro)){
        echo "Aperte qualquer tecla para retornar...\n";
        fgets(STDIN);
        return;
    }

    echo "\nTamanho adicionado com sucesso!\n";
    echo "Aperte qualquer tecla para retornar...\n";
    fgets(STDIN);
    return;




?>