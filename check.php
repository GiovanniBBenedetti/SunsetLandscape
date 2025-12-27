<?php

session_start();

require_once "Crud/crud.php";

$email = $_SESSION["email"];
if (isset($_SESSION["dataE"]) && isset($_SESSION["dataS"])) {

    $dataE = $_SESSION["dataE"];
    $dataS = $_SESSION["dataS"];
}
//código acompanhantes
$qPessoas = $_SESSION["qPessoas"];
//variável

$exception = null;

if (isset($_POST["change"])) {
    $change = $_POST["change"];
    if ($change == 1) {
        $idQuarto = $_POST["idQuarto"];
        $dataE = $_POST["dataE"];
        $dataS = $_POST["dataS"];
        $idReserva = $_POST["id_reserva"];
    } else {
        $readAll = readAll($pdo, "usuarios", "email = '$email'");
        foreach ($readAll as $guess) {
            $cpf = $guess["cpf"];
        }
        $idQuarto = $_POST["quarto"];
        $dataE = $_POST["dataE"];
        $dataS = $_POST["dataS"];
        $qPessoas = $_SESSION["qPessoas"];
        $idReserva = $_POST["id_reserva"];
        $data =
            [
                "cpf" => $cpf,
                "idQuarto" => $idQuarto,
                "diaEntrada" => $dataE,
                "diaSaida" => $dataS,
                "qPessoas" => $qPessoas
            ];

        $update = update($pdo, "reserva", $data, "cpf=$cpf AND id_reserva='$idReserva'");
        header("Location: index.php");
    }
} else if (isset($_POST["pagamento"])) {
    $idQuarto = $_POST["quarto"];
    $email = $_POST["email"];
    $readAll = readAll($pdo, "usuarios", "email = '$email'");
    foreach ($readAll as $items) {
        $cpf = $items["cpf"];
    }
    $readAll = readAll($pdo, "reserva", "cpf='$cpf'");
    $idQuarto = $_POST["quarto"];
    $dataE = $_POST["dataE"];
    $dataS = $_POST["dataS"];
    $qPessoas = $_SESSION["qPessoas"];

    $reserva =
        [
            "cpf" => $cpf,
            "idQuarto" => $idQuarto,
            "diaEntrada" => $dataE,
            "diaSaida" => $dataS,
            "qPessoas" => $qPessoas
        ];

    foreach ($readAll as $data) {
        $exceptionE = $data["diaEntrada"];
        $exceptionS = $data["diaSaida"];

        if ($dataE < $exceptionS) {
            $exception = 0;
        } else if ($dataS > $exceptionE) {
            $exception = 0;
        } else {
            $exception++;
        }
    }
    if ($exception == 0) {
        $create = create($pdo, 'reserva', $reserva);
        $readAll = readAll($pdo, "reserva", "cpf = $cpf AND diaEntrada = '$dataE'");
        foreach($readAll as $data){
            $id = $data["id_reserva"]; 
        }
        $dataE = $_SESSION["dataE"];
        $dataS = $_SESSION["dataS"];
        if (isset($qPessoas)) {
            if ($qPessoas > 1) {
                $acompahnhantes =
                    [
                        "cpf" => $_POST["cpf1"],
                        "nome" => $_POST["nome1"],
                        "id_reserva" => $id,
                        "sobrenome" => $_POST["sNome1"],
                        "idade" => $_POST["idade1"],
                        "sexo" => $_POST["sexo1"]
                    ];
                $create = create($pdo, "acompanhantes", $acompahnhantes);
            }
            if ($qPessoas > 2) {
                $acompahnhantes =
                    [
                        "cpf" => $_POST["cpf2"],
                        "nome" => $_POST["nome2"],
                        "id_reserva" => $id,
                        "sobrenome" => $_POST["sNome2"],
                        "idade" => $_POST["idade2"],
                        "sexo" => $_POST["sexo2"]
                    ];
                $create = create($pdo, "acompanhantes", $acompahnhantes);
            }
            if ($qPessoas > 3) {
                $acompahnhantes =
                    [
                        "cpf" => $_POST["cpf3"],
                        "nome" => $_POST["nome3"],
                        "id_reserva" => $id,
                        "sobrenome" => $_POST["sNome3"],
                        "idade" => $_POST["idade3"],
                        "sexo" => $_POST["sexo3"]
                    ];
                    $create = create($pdo, "acompanhantes", $acompahnhantes);
            }
            if ($qPessoas > 4) {
                $acompahnhantes =
                    [
                        "cpf" => $_POST["cpf4"],
                        "nome" => $_POST["nome4"],
                        "id_reserva" => $id,
                        "sobrenome" => $_POST["sNome4"],
                        "idade" => $_POST["idade4"],
                        "sexo" => $_POST["sexo4"]
                    ];
                    $create = create($pdo, "acompanhantes", $acompahnhantes);
            }
            if ($qPessoas > 5) {
                $acompahnhantes =
                    [
                        "cpf" => $_POST["cpf5"],
                        "nome" => $_POST["nome5"],
                        "id_reserva" => $id,
                        "sobrenome" => $_POST["sNome5"],
                        "idade" => $_POST["idade5"],
                        "sexo" => $_POST["sexo5"]
                    ];
                    $create = create($pdo, "acompanhantes", $acompahnhantes);
            }
        }
        header("Location: index.php");
    } else {
        $exception = "Você já tem uma reserva para esse dia";
    }
} else if (isset($_POST["id"])) {
    $idQuarto = $_POST["id"];
} else {
    $idQuarto = $_POST["idQuarto"];
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <img style="width: 50px; height:auto;" src="./guest.png" alt="">
    <?php $readAll = readAll($pdo, 'usuarios', "email='$email'");
    foreach ($readAll as $n) {
        echo $n["nome"] . " " . $n["sobrenome"];
        $email = $n["email"];
    }
    ?>
    <center>
        <h1>Este é o quarto
            <?php
            echo $idQuarto;
            ?></h1>
        <br>
        <h2>Não sei quanto ele custa</h2>
        <br>
        <br>
        <form action="check.php" method="post">
            <?php if (isset($_POST["change"])) {
                echo "<input type='hidden' value='2' name='change'>
                <input type='hidden' value='$idReserva' name='id_reserva'>";
            } ?>
            <input type="hidden" value="<?php echo $idQuarto; ?>" name="quarto">
            <input type="hidden" value="<?php echo $email; ?>" name="email">
            <input type="hidden" name="pagamento">
            <h2>De</h2>
            <input type="date" value="<?php echo $dataE; ?>" name="dataE">
            <br>
            <h2>Até</h2>
            <input type="date" value="<?php echo $dataS; ?>" name="dataS">
            <br>
            <br>
            <!-- Código acompanhantes -->
            <br>
            <h3>Quarto para <?php echo $qPessoas; ?> pessoa<?php if($qPessoas > 1){echo "s";} ?></h3>
            <br>
            <?php 
            if($qPessoas > 1){
                echo "<h3>Insira os acompanhantes</h3>";
            }
            ?>
            <br>
            <?php
            $count = 1;
            while ($count < $qPessoas) {
                echo "
                <fieldset>
                <h3>CPF</h3>
                <input type='text' name='cpf" . $count . "'>
                <h3>Nome</h3>
                <input type='text' name='nome" . $count . "'>
                <h3>Sobrenome</h3>
                <input type='text' name='sNome" . $count . "'>
                <h3>Idade</h3>
                <input type='text' name='idade" . $count . "'>
                <h3>Sexo</h3>
                <input type='text' name='sexo" . $count . "'>
                </fieldset>
                <br>
                <br>
                ";
                $count++;
            }
            ?>
            <!-- Fim -->
            <br>
            <input type="submit">
        </form>
        <?php echo "<h1>$exception</h1>"; ?>
    </center>
</body>

</html>