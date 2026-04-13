<?php 
    require_once __DIR__ . "/../Database/DB_Pizzas.php";

    $SQL = new Pizzas();

    echo "\n====== Gerenciar Pizzas ======";

    /**
     * Exibe totas as pizzas cadastradas na tela, ou mostra que não possui nenhuma pizza cadastrada;
     */
    $Pizzas = $SQL->get_all();
    
    
  
    while(true){
        echo "\033[2J\033[1;1H";
        if (!empty($Pizzas)){
            echo "\nPizzas cadastradas:";
            echo "\nID  | Nome         | Tamanho      | Custo     | Preço Venda     | Lucro        |\n";
            echo "----+---------------+---------------+-----------+-----------------+--------------+\n";

            foreach ($Pizzas as $Pizza){
                printf(
                    "%-3d | %-20s | %-10s | %-10s | %-15s | %-12s\n",
                    $Pizza['ID'],
                    $Pizza['Nome'],
                    $Pizza['Tamanho'],
                    ($Pizza['Custo'] == null) ? 'N/A' : 'R$ ' . number_format($Pizza['Custo'], 2, ',', '.'),
                    ($Pizza['Preco'] == null) ? 'N/A' : 'R$ ' . number_format($Pizza['Preco'], 2, ',', '.'),
                    ($Pizza['Custo'] == null ) || ($Pizza['Preco'] == null) ? 'N/A' : 'R$ ' . number_format(($Pizza['Preco'] - $Pizza['Custo']), 2, ',', '.')
                );
            }
        }else{
            echo "\nSem pizzas cadastradas";
        }
        echo "\nEscolha uma opção:";
        echo "\n[0] Adicionar Pizza     [1] Remover Pizza         [2] Retornar\n";
        $Opção = trim(fgets(STDIN));

        switch($Opção){
            case '0':
                require __DIR__ . "/../Funcoes/Cadastrar_Pizza.php";
                break;
            case '1':
                require __DIR__ . "/../Funcoes/Remover_Pizza.php";
                break;
            case '2':
                return;
            
            default:
                echo "Opção inválida";
        }
    }


?>