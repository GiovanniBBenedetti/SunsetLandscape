<?php
require_once "../Crud/crud.php";

$id = $_GET["id"];
$usuarios = readAll($pdo, "usuarios");
$count = 0;
foreach ($usuarios as $quem) {
    if ($count == $id) {
        $cpf = $quem["cpf"];
    }
    $count++;
}
$read = readAll($pdo, "reserva", "cpf = $cpf");
foreach ($read as $reserva) {
    $reservas = $reserva["id_reserva"];
}
$ajuda = readAll($pdo, "ajuda", "cpf = $cpf");
if($ajuda){
    $delete = delete($pdo, "ajuda", "cpf = $cpf");
}
if(isset($reservas)){
    $delete = del($pdo, "acompanhantes", "id_reserva = $reservas");
    $delete = del($pdo, "reserva", "cpf = $cpf");
}
$delete = del($pdo, "usuarios", "cpf = $cpf");
header("Location: pesquisar.php");
