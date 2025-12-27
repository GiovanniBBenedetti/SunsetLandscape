use sunsetlandscape;

create table funcionarios (
cpf varchar(11) primary key not null,
nome text not null,
sobrenome text not null,
email text not null,
telefone varchar(15) not null,
senha text not null
)