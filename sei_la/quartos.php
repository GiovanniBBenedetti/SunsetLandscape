<?php
require_once "../Crud/crud.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php

    if (isset($_GET["id"])) {
        $id = $_GET["id"];
        $reservas = readAll($pdo, "reserva", "idQuarto = $id");
        echo "
        <h3>Este é o quarto $id</h3>
    ";
        if ($reservas) {
            foreach ($reservas as $reserva) {
                $cpf = $reserva["cpf"];
                $cliente = readAll($pdo, "usuarios", "cpf = '$cpf'");
                foreach ($cliente as $nome) {
                    $quem = $nome["nome"];
                    $quem .= " ";
                    $quem .= $nome["sobrenome"];
                }
    ?>
                <div>
                    <fieldset>
                        <h3>Reserva <?php echo $reserva["id_reserva"] ?></h3>
                        <h3>Quarto <?php echo $reserva["idQuarto"] ?></h3>
                        <h3>Por <?php echo $quem; ?></h3>
                        <h3>Do dia <?php echo $reserva["diaEntrada"] ?> até <?php echo $reserva["diaSaida"] ?></h3>
                        <br>
                        <?php
                        $id = $reserva["id_reserva"];
                        $acompanhantes = readAll($pdo, "acompanhantes", "id_reserva = $id");
                        if ($acompanhantes) {
                        ?>
                            <h3>Acompanhantes</h3>
                            <?php
                            $count = 0;
                            foreach ($acompanhantes as $acompanhante) {
                                $count++;
                            ?>
                            <fieldset>
                                <center>
                                    <h3>Acompanhante <?php echo $count; ?></h3>
                                </center>
                                <h3>Nome:</h3>
                                <p><?php
                                    $quem = $acompanhante["nome"];
                                    $quem .= " ";
                                    $quem .= $acompanhante["sobrenome"];
                                    echo $quem;
                                    ?></p>
                                <h3>Idade:</h3>
                                <p><?php
                                    echo $acompanhante["idade"] . "<br><br>";
                                    ?>
                                <h3>CPF:</h3>
                                <?php
                                echo $acompanhante["cpf"] . "<br>";
                                ?></p>
                                </fieldset>
                        <?php
                            }
                        } else {
                            echo "<h3>Não há acompanhantes nesta reserva</h3>";
                        }
                        ?>
                    </fieldset>
                </div>
            <?php
            }
        } else {
            echo "Não há reservas neste quarto";
        }
    } else {
        $read = readAll($pdo, "quarto");
        foreach ($read as $quarto) {
            ?>
            <fieldset>
                <h3>Quarto <?php echo $quarto["idQuarto"] ?></h3>
                <h3><?php echo $quarto["tipo"] ?></h3>
                <a href="./quartos.php?id=<?php echo $quarto["idQuarto"] ?>">Ver</a>
            </fieldset>
    <?php
        }
    }


    ?>

</body>

</html>