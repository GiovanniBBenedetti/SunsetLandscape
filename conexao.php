<?php

$host = "localhost";
$dbname = "sunsetLandscape";
$username = "root";
$password = "Desenvolvedor@123";



try{
    $pdo = new PDO ("mysql:host=$host;dbname=$dbname", $username, 
    $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
    

}catch(PDOException $e){
    echo "Erro: ".$e->getMessage();
}






?>