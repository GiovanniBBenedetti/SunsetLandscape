<?php
require_once "../Crud/crud.php";
if (isset($_POST["nome"])) {
    if ($_POST["nome"] != '') {
        $nome = $_POST["nome"];
    }
}
if (isset($_GET["id"])) {
    $readAll = readAll($pdo, "usuarios");
    $count = 0;
    $index = $_GET["id"];
    foreach ($readAll as $data) {
        if ($index == $count) {
            $telefone = $data["telefone"];
            $nome = $data["nome"];
            $sobrenome = $data["sobrenome"];
            $email = $data["email"];
            $cpf = $data["cpf"];
?>
            <h1><?php echo $nome . " " . $sobrenome; ?></h1>
            <h3>Email : <?php echo $email; ?></h3>
            <h3>Telefone : <?php echo $telefone ?></h3>
            <h3>CPF : <?php echo $cpf ?></h3>
            <?php
            $readAll = readAll($pdo, "reserva", "cpf = $cpf");
            if ($readAll) {
                foreach ($readAll as $data) {
                    echo "
                    <fieldset>
                        <h2>Reserva " . $data["id_reserva"] . "</h2>
                        <h2>Quarto " . $data["idQuarto"] . "</h2>
                        <h3>Do dia " . $data["diaEntrada"] . " até " . $data["diaSaida"] . "</h3>
                    </fieldset>";
                }
            } else {
                echo "<h3>Este usuário não tem nenhuma reserva agendada</h3>";
            }
            $count++;
        } else {
            $count++;
        }
    }
} else {
    if (isset($nome)) {
        $readAll = readAll($pdo, "usuarios");
        $compare = readAll($pdo, "usuarios", "nome = '$nome'");
        $count = 0;
        if ($compare) {
            foreach ($readAll as $data) {
                foreach ($compare as $item) {
                    if ($item["nome"] == $data["nome"]) {
            ?>
                        <fieldset>
                            <h3><?php echo $data["nome"] . " " . $data["sobrenome"] ?>
                            </h3>
                            <a href="./pesquisar.php?id=<?php echo $count ?>"><button>Ver</button></a>
                            <br>
                            <br>
                            <a href="./pesquisar.php?id=a<?php echo $count ?>">Deletar</a><?php echo "             " ?><a href="./pesquisar.php?id=b<?php echo $count ?>">Alterar</a>
                            </form>
                        </fieldset>

            <?php
                    }
                }
                $count++;
            }
        }
        else{
            echo "Erro, não foi encontrado nenhum usuário";
        }
    } else {
        $readAll = readAll($pdo, "usuarios");
        $count = 0;
        foreach ($readAll as $data) {
            ?>
            <fieldset>
                <h3><?php echo $data["nome"] . " " . $data["sobrenome"] ?>
                </h3>
                <a href="./pesquisar.php?id=<?php echo $count ?>"><button>Ver</button></a>
                <br>
                <br>
                <a href="./deletar.php?id=<?php echo $count ?>">Deletar</a><?php echo "             " ?><a href="./userChange.php?id=<?php echo $count ?>">Alterar</a>
                </form>
            </fieldset>
<?php
            $count++;
        }
    }
}

?>