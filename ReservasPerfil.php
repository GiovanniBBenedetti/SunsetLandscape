<?php
session_start();
if(isset($_SESSION['nome'])){
$nome = $_SESSION['nome'];
$cpf = $_SESSION['cpf'];
}else{
    header('location:login.php');
}


if(isset($_SESSION['nomeAdm'])){
    header('location:indexAdm.php');
}
?>

<!DOCTYPE html>
<html lang="Reservas">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <title>Minhas reservas</title>
</head>
<body>
    
<?php
include_once 'header.php';
require_once 'Crud/crud.php';




$reservas = readAll($pdo, 'reserva', "cpf = '$cpf'");


if($reservas){
    foreach($reservas as $reserva){
        $eDia = $reserva["diaEntrada"];
        $eMes = $reserva["diaEntrada"];
        $eAno = $reserva["diaEntrada"];
    
        $dia = substr($eDia, 8, 2);
        $mes = substr($eMes,5,2);
        $ano = substr($eAno, 0 , 4);
    
      echo "Quarto ".$reserva['idQuarto'].'<br>';    
        echo $dia."-".$mes."-".$ano.' / ';
    
    
    
        $sDia = $reserva['diaSaida'];
        $sMes = $reserva['diaSaida'];
        $sAno = $reserva['diaSaida'];
    
        $diaS = substr($sDia, 8, 2);
        $mesS = substr($sMes,5,2);
        $anoS = substr($sAno, 0 , 4);
    
        echo $diaS."-".$mesS."-".$anoS.'<br>';
    
    }
}else{
    echo "Você não possui reservas";
}




?>




<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
</body>
</html>