<?php
    date_default_timezone_set("America/Sao_Paulo");
    require_once __DIR__ . "/../Database/DB_Vendas.php";
    $Vendas = new DB_Vendas();
    $N_Pizzas = count($Vendas->Score_Pizzas());
    $Pizzas = $Vendas->Score_Pizzas();
    echo "\033[2J\033[1;1H";

    if ($N_Pizzas !== 0){
        echo "\n====== TOP {$N_Pizzas} PIZZAS MAIS VENDIDAS (Total) ======\n\n";
        echo "Rank | Pizza                | Quantidade | Custo/Pizza      | Lucro/Pizza     |\n";
        echo "-----+----------------------+------------+------------------+-----------------+\n";
        
        $rank = 1;
        
        foreach ($Pizzas as $Pizza){
        
            printf(
                "%-4d | %-20s | %9d | %17s | %17s\n",
                $rank,
                $Pizza['Pizza'],
                $Pizza['Quantidade'],
                $Pizza['Custo'] == null ? 'N/A' : 'R$ ' . number_format($Pizza['Custo'], 2, ",", "."),
                ($Pizza['Preco'] == null) || ($Pizza['Custo'] == null) ? 'N/A' : 'R$ ' . number_format($Pizza['Preco'] - $Pizza['Custo'], 2, ',', '.')
            );
        
            $rank++;
        }

        echo "\n\n\n";
    }else{
        echo "\nNenhuma pizza comercializada ainda";
    }

    $Pizzas = $Vendas->Score_Pizzas_Daily();
    $N_Pizzas = count($Vendas->Score_Pizzas_Daily());

    if ($N_Pizzas !== 0){
        echo "\n====== TOP {$N_Pizzas} PIZZAS MAIS VENDIDAS (". date("d/m/Y") .") ======\n\n";
        echo "Rank | Pizza                | Quantidade | Custo/Pizza      | Lucro/Pizza     |\n";
        echo "-----+----------------------+------------+------------------+-----------------+\n";
        
        $rank = 1;
        
        foreach ($Pizzas as $Pizza){
        
            printf(
                "%-4d | %-20s | %9d | %17s | %17s\n",
                $rank,
                $Pizza['Pizza'],
                $Pizza['Quantidade'],
                $Pizza['Custo'] == null ? 'N/A' : number_format($Pizza['Custo'], 2, ",", "."),
                ($Pizza['Preco'] == null) || ($Pizza['Custo'] == null) ? 'N/A' : 'R$ ' . number_format($Pizza['Preco'] - $Pizza['Custo'], 2, ',', '.')
            );
        
            $rank++;
        }
    }else{
        echo "\nNenhuma pizza vendida hoje\n";
    }

    echo "\nAperte qualquer tecla para retornar\n";
    fgets(STDIN);
    return;

?>