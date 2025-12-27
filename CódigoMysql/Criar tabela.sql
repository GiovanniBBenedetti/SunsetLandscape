create database sunsetlandscape;

use sunsetlandscape;

Create table usuarios (
cpf varchar(11) NOT NULL primary key,
nome text not null,
sobrenome text not null,
telefone varchar(15) not null,
email text not null,
senha text not null
)
	