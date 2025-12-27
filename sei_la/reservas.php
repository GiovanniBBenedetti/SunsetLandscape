<?php
require_once "../crud.php";
$read = readAll($pdo, "reserva");

foreach ($read as $item) {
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

?>