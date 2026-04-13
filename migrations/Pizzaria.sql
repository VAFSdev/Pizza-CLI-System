create database if not exists Pizzaria
default charset utf8mb4
collate utf8mb4_general_ci;

use Pizzaria;


/**
	Tabela de ingredientes determina quais ingredientes existem, seu valor por KG e sua quantidade em estoque
*/
CREATE TABLE Ingredientes (
	ID	INTEGER,
	Nome	varchar(100) NOT NULL UNIQUE,
	Valor_KG	decimal(10, 2) NOT NULL,
	Quantidade_KG	decimal(10, 2) NOT NULL,
	PRIMARY KEY(ID AUTOINCREMENT)
);

/**
	Tabela de Pizzas determinam quais pizzas existem
*/
CREATE TABLE "Pizzas" (
	"ID"	INTEGER,
	"Nome"	VARCHAR(100) NOT NULL,
	"Tamanho_ID"	INTEGER NOT NULL,
	PRIMARY KEY("ID" AUTOINCREMENT),
	UNIQUE("Nome","Tamanho_ID"),
	FOREIGN KEY("Tamanho_ID") REFERENCES "Tamanhos"("ID")
);

/**
	Tabela que define tamanhos de pizzas e um multiplicador decimal do preço
*/

CREATE TABLE "Tamanhos" (
	"ID"	INTEGER,
	"Tamanho"	varchar(3) NOT NULL UNIQUE,
	"Multiplicador"	decimal(4, 2) NOT NULL UNIQUE,
	PRIMARY KEY("ID" AUTOINCREMENT)
);


/**
	Tabela que define a relação entre pizza e ingredientes
*/

CREATE TABLE "Pizzas_Ingredientes" (
	"ID"	INTEGER,
	"Pizza_ID"	int NOT NULL,
	"Ingrediente_ID"	int NOT NULL,
	"Quantidade_Gramas"	int NOT NULL,
	PRIMARY KEY("ID" AUTOINCREMENT),
	FOREIGN KEY("Ingrediente_ID") REFERENCES "Ingredientes"("ID") on update cascade on delete cascade,
	FOREIGN KEY("Pizza_ID") REFERENCES "Pizzas"("ID") on update cascade on delete cascade
);


/**
	Tabela de vendas
*/
CREATE TABLE "Vendas" (
	"ID"	INTEGER,
	"Data"	datetime NOT NULL,
	"Valor_Total"	decimal(10, 2) NOT NULL,
	PRIMARY KEY("ID" AUTOINCREMENT)
);

/**
	Tabela de itens pertencentes a vendas
*/

CREATE TABLE "Itens_Vendas" (
	"ID"	INTEGER,
	"Venda_ID"	int NOT NULL,
	"Pizza_ID"	int NOT NULL,
	"Tamanho_ID"	int NOT NULL,
	"Quantidade"	int NOT NULL,
	"Preco"	decimal(10, 2),
	"Custo_Uni"	decimal(10, 2),
	PRIMARY KEY("ID" AUTOINCREMENT),
	FOREIGN KEY("Pizza_ID") REFERENCES "Pizzas"("ID") on update cascade on delete cascade,
	FOREIGN KEY("Venda_ID") REFERENCES "Vendas"("ID") on update cascade on delete cascade
);


/**
	Tabela que organiza os pedidos das vendas
*/
CREATE TABLE "Pedidos" (
	"ID"	INTEGER,
	"Venda_ID"	INTEGER NOT NULL,
	"Modo_Entrega"	VARCHAR(20) NOT NULL,
	"Nome_Cliente"	VARCHAR(100) DEFAULT '',
	"Endereco"	VARCHAR(255) DEFAULT '',
	"Mesa"	VARCHAR(4) DEFAULT '',
	"Prioridade"	VARCHAR(20) DEFAULT '',
	"observacao"	VARCHAR(255) DEFAULT '',
	PRIMARY KEY("ID" AUTOINCREMENT),
	FOREIGN KEY("Venda_ID") REFERENCES "Vendas"("ID") ON DELETE CASCADE ON UPDATE CASCADE
);

