# Pizza CLI System

## Descrição
Sistema de gerenciamento de uma pizzaria via linha de comando, desenvolvido em PHP com POO e banco de dados SQLite.

## Funcionalidades
- Cadastro e gerenciamento de pizzas
- Cadastro e gerenciamento de ingredientes (com valor por kg e estoque)
- Cadastro e gerenciamento de tamanhos (com multiplicador de preço)
- Realização de vendas com desconto automático de ingredientes no estoque
- Geração de comanda/comprovante (pizzas, valor total, data)
- Relatório de lucro total
- Ranking de pizzas mais vendidas (Top 10)
- Alerta de estoque baixo

## Entidades
- **Pizza** — nome
- **Ingrediente** — nome, valor por kg, quantidade em estoque
- **PizzaIngrediente** — relação entre pizza e seus ingredientes (quantidade em gramas)
- **Tamanho** — sigla, multiplicador de preço
- **Venda** — data, valor total
- **ItemVenda** — pizza, tamanho, quantidade, preço
- **Pedido** — modo de entrega, cliente, mesa, prioridade, observação

## Banco de Dados
- SQLite

## Tecnologias
- PHP (POO)
- SQLite
- DB Browser for SQLite

## Requisitos
- PHP instalado no sistema
- Extensão `pdo_sqlite` habilitada no PHP

## Menu Principal
```
[0] Gerenciar Pizzas
[1] Gerenciar Ingredientes
[2] Gerenciar Tamanhos
[3] Realizar Vendas
[4] Relatórios
[5] Comandas
[6] Sair
```

## Submenus

### Gerenciar Pizzas
```
[0] Cadastrar Pizza
[1] Alterar Pizza
[2] Excluir Pizza
[3] Listar Pizzas
[4] Retornar
```

### Gerenciar Ingredientes
```
[0] Cadastrar Ingrediente
[1] Alterar Ingrediente
[2] Excluir Ingrediente
[3] Listar Ingredientes
[4] Retornar
```

### Gerenciar Tamanhos
```
[0] Cadastrar Tamanho
[1] Alterar Tamanho
[2] Excluir Tamanho
[3] Listar Tamanhos
[4] Retornar
```

### Realizar Vendas
```
- Selecionar pizza(s) desejada(s)
- Selecionar tamanho e quantidade
- Desconto automático dos ingredientes no estoque
- Geração automática de comanda com:
  - Pizza(s) pedida(s)
  - Valor total
  - Data e hora
```

### Relatórios
```
[0] Lucro total
[1] Ranking de pizzas mais vendidas (Top 10)
[2] Retornar
```

## Como Usar
Abra o CMD e navegue até a pasta do projeto:
```
cd caminho/ate/a/pasta/Pizzaria
```
Execute o sistema:
```
php Pizzaria.php
```

## Versões Futuras
- Controle de acesso por funcionário (login)
- Relatórios por período
- Exportação de relatórios

## Contexto
Este projeto foi desenvolvido para entrega na matéria curricular **STIC** (Sistema de Tecnologia da Informação e Comunicação ) do curso **Técnico em Informática** na **ETEC - Joaquim Ferreira do Amaral**, Jaú/SP.
Pretendia com isso aumentar as habilidades práticas com PHP, de um jeito inusitado e diferente, via **CLI**.