<?php
session_start();
$_SESSION["checkpoint"] = "search";
require_once "Crud/crud.php";
$_SESSION["dataE"] = $_GET["DataEntrada"];
$_SESSION["dataS"] = $_GET["DataSaída"];
$qPessoas = $_GET["pessoas"];
$_SESSION["qPessoas"] = $qPessoas;
$email = $_SESSION["email"];

if (isset($_SESSION['nome'])) {
    $nome = $_SESSION['nome'];
}else{
    header('location: login.php?EfetuarLogin=1');
}


if (isset($_SESSION['nomeAdm'])) {
    header("location: indexAdm.php");
}

if (isset($_GET['DataEntrada']) & isset($_GET['DataSaída'])) {

} 

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="css/search.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <title>quarto</title>
</head>


<body>
    <?php
    include_once 'header.php';
    ?>
    <div class="container">

        <?php
        $ouccupied = 0;
        $null = 0;
        $read = readAll($pdo, "reserva");
        if ($qPessoas == 1) {
            $quarto = readAll($pdo, "quarto", "tipo = 'solteiro'");
        } else if ($qPessoas == 2) {
            $quarto = readAll($pdo, "quarto", "tipo = 'casal premium'");
        } else if ($qPessoas == 3) {
            $quarto = readAll($pdo, "quarto", "tipo = 'familia'");
        } else if ($qPessoas == 4) {
            $quarto = readAll($pdo, "quarto", "tipo = 'familia'");
        } else if ($qPessoas == 5) {
            $quarto = readAll($pdo, "quarto", "tipo = 'familia premium'");
        } else if ($qPessoas == 6) {
            $quarto = readAll($pdo, "quarto", "tipo = 'familia premium'");
        }

        $dataE = $_GET["DataEntrada"];
        $dataS = $_GET["DataSaída"];
        $_SESSION["dataE"] = $dataE;
        $_SESSION["dataS"] = $dataS;
        $dataE = strtotime($dataE);
        $dataS = strtotime($dataS);

        if (isset($dataE) && isset($dataS)) {
            foreach ($quarto as $quartos) {
                $ouccupied = 0;
                echo "
                            <div class='cardquarto'>
                            <form action='check.php' method='post'>
                            <h1>Quarto " . $quartos["idQuarto"] . "</h1>
                            <h3>" . $quartos["tipo"] . "</h3>
                            <h3>Andar " . $quartos["andar"] . "</h3>
                            <input type='hidden' name='idQuarto' value=" . $quartos["idQuarto"] . ">
                            ";
                foreach ($read as $data) {
                    $out = $data["diaSaida"];
                    $in = $data["diaEntrada"];
                    $roomIn = strtotime($in);
                    $roomOut = strtotime($out);
                    if ($data["idQuarto"] == $quartos["idQuarto"]) {
                        if ($dataE > $roomOut) {
                            ;
                            $null = $null + 0;
                        } else if ($dataS < $roomIn) {
                            $null = $null + 0;
                        } else {
                            $ouccupied = 1;
                        }
                    }
                }
                if ($ouccupied != 1) {
                    echo "<input type='submit' value='Conhecer'></form>";
                } else {
                    echo "<p>Oucupado</p>";
                }
                echo "</div>";
            }
        }

        ?>

    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
</body>

</html>