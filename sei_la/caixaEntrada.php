<?php
require_once "../Crud/crud.php";
$read = readAll($pdo, "ajuda");

foreach ($read as $mensagem) {
    $cpf = $mensagem["CPF"];
    $clientes = readAll($pdo, "usuarios", "cpf = $cpf");
    foreach($clientes as $cliente){
        $quem = $cliente["nome"];
        $quem .= " ";
        $quem .= $cliente["sobrenome"];
    }
?>
    <fieldset>
        <h3><?php echo $mensagem["titulo"] ?></h3>
        <h3><?php echo $mensagem["mensagem"]; ?></h3>
        <h4>Por <?php echo $quem ?></h4>
    </fieldset>
<?php
}

?>