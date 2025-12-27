<?php
session_start();
require_once "Crud/crud.php";

if(isset( $_SESSION['nome'])){
    $nome=$_SESSION['nome']; 
  }else{
    header('location:login.php');
  }
  
  
  if(isset($_SESSION['nomeAdm'])){
      header("location: indexAdm.php");
  }

$email = $_SESSION["email"];

$identifier = null;

$submit = 0;

if(isset($_POST["submit"])){
    $submit = $_POST["submit"];
}


if ($submit == 0) {

?>
    <!DOCTYPE html>
    <html lang="ptBR">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=, initial-scale=1.0">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
        <title>Document</title>
    </head>

    <body>
<?php
include_once 'header.php';


?>
        <center>
            <fieldset>
                <form action="FaleConosco.php" method="post">
                    <br>
                    <h3>Título</h3>
                    <input type="text" name="titulo"><br><br>
                    <h3>Reclame</h3>
                    <input style="width: 500px; height:250px;" type="text" name="text"><br><br>
                    <input type="submit">
                    <input type="hidden" name="submit" value=1>
                    <br>
                </form>
            </fieldset>
        </center>



        

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
    </body>

    </html>

<?php
}else{
    $titulo = $_POST["titulo"];
    $mensagem = $_POST["text"];
    $email = $_SESSION["email"];
    $cliente = readAll($pdo, "usuarios", "email = '$email'");
    foreach($cliente as $quem){
        $cpf = $quem["cpf"];
    }
    $mensagem =
    [
        "titulo" => $titulo,
        "mensagem" => $mensagem,
        "cpf" => $cpf
    ];
    $create = create($pdo, "ajuda", $mensagem);
    header("Location: index.php");
}
