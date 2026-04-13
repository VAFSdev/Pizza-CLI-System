create database if not exists Pizzaria
default charset utf8mb4
collate utf8mb4_general_ci;

use Pizzaria;


/**
	Tabela de ingredientes determina quais ingredientes existem, seu valor por KG e sua quantidade em estoque
*/
create table Ingredientes(
	ID serial,
    Nome varchar(100) unique not null,
    Valor_KG decimal(10,2) not null,
    Quantidade_KG decimal(10,2) not null,
    Primary key(ID)
);

/**
	Tabela de Pizzas determinam quais pizzas existem
*/
create table Pizzas(
	ID serial,
	Nome varchar(100) unique not null,
	Primary key(ID)
);

/**
	Tabela que define tamanhos de pizzas e um multiplicador decimal do preço
*/

create table Tamanhos(
	ID serial,
    Tamanho varchar(3) not null unique,
    Multiplicador decimal(4,2) unique not null,
    primary key(ID)
);


/**
	Tabela que define a relação entre pizza e ingredientes
*/
create table Pizzas_Ingredientes(
	ID serial,
    Pizza_ID int not null,
    Ingrediente_ID int not null,
    Quantidade_Gramas int not null,
    Primary key(ID, Pizza_ID, Ingrediente_ID),
    Foreign Key(Pizza_ID) references Pizzas(ID)
    on update cascade
    on delete cascade,
    Foreign Key (Ingrediente_ID) references Ingredientes(ID)
    on update cascade
    on delete cascade
);

drop table Pizzas_Ingredientes;

use pizzaria;

create table Vendas(
	ID serial,
    Data datetime not null,
    Valor_Total decimal(10,2) not null,
    primary key(ID)
);

create table Itens_Vendas(
	ID serial,
    Venda_ID int not null,
    Pizza_ID int not null,
    Tamanho_ID int not null,
    Quantidade int not null,
    Preco decimal(10,2),
    Primary key(ID),
    foreign key(Venda_ID) references Vendas(ID)
    on update cascade
    on delete cascade,
    foreign key(Pizza_ID) references Pizzas(ID)
    on update cascade
    on delete cascade
);

create table Pedidos(
	ID serial,
    Venda_ID int not null,
    Modo_Entrega varchar(20) not null,
    Nome_Cliente varchar(100) default '',
    Mesa varchar(4) default '',
    Prioridade varchar (20) default '',
    observação varchar(255) default '',
    primary key(ID),
    foreign key(Venda_ID) references Vendas(ID)
    on delete cascade
    on update cascade
);

