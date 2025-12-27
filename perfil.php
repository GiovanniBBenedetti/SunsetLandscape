<?php
session_start();


$nome = $_SESSION['nome'];
$email=$_SESSION['email']


?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/perfil.css">
    <link rel="icon" href="img/IconeGuia.png">
    <script scr="script.js" defer></script>
    <title>Sunset Landscape</title>
</head>

<body>


<?php
include_once 'header.php'

?>




    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
</body>

<?php
require_once 'conexao.php';


if(isset($nome)){
$sql = "SELECT * FROM  usuarios where email = '$email' ";
$stmt = $pdo->query($sql);
$resultados = $stmt->fetch(PDO::FETCH_ASSOC);



echo $resultados['cpf'] . '<br>';
echo $resultados['nome'] . '<br>';
echo $resultados['sobrenome'] . "<br>";
echo $resultados['email'] . "<br>";
echo $resultados['telefone'];

}else{
    header("location: login.php");
}

?>