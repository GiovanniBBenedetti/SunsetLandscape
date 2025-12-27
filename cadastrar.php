<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/login.css">
    <script scr="script.js" defer></script>
    <title>Sunset Landscape</title>
</head>

<body>

<?php
include_once'header.php'

?>
  










<?php
require_once 'Crud/crud.php';
require_once 'conexao.php';
$msg='';

if(isset($_POST['senha'])){

    

$cpf=$_POST['cpf'];
$nome = $_POST['nome'];
$sobrenome= $_POST['sobrenome'];
$email = $_POST['email'];
$senha = $_POST['senha'];
$telefone=$_POST['telefone'];


$novoUsuario = [
    'cpf'=>$cpf,
    'nome' => $nome,
    'sobrenome'=>$sobrenome,
    'email' =>$email,
    'senha' =>$senha,
    'telefone' =>$telefone
    
];
$idNovoUsário = create($pdo, 'usuarios', $novoUsuario);
}
?>






    <div class="container">
        <form class="login" action="cadastrar.php" method="POST">
        <div class="mb-3">
                <label for="nome" class="form-label">CPF</label>
                <input type="number" class="form-control" name="cpf" >
            </div>
            <div class="mb-3">
                <label for="nome" class="form-label">Nome</label>
                <input type="text" class="form-control" name="nome" >
            </div>
            <div class="mb-3">
                <label for="sobrenome" class="form-label">Sobrenome completo</label>
                <input type="text" name="sobrenome" class="form-control">
            </div>
            <div class="mb-3">
                <label for="telefone" class="form-label">Telefone</label>
                <input type="number" name="telefone" class="form-control">
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" class="form-control">
            </div>
            <div class="mb-3">
                <label for="senha" class="form-label">Senha</label>
                <input type="password" name="senha" class="form-control">
            </div>
            <button type="submit" class="btn btn-primary">Cadastrar-se</button>
            <a href="login.php">Voltar</a>
        </form>
    </div>













    <!-- inicio footer -->
    <footer>
        <div id="footer_content">
            <div id="footer_contacts">
                <img src="img/logo2.png">


                <div id="footer_social_media">
                    <a href="#" class="footer-link" id="instagram">
                        <i class="bi bi-instagram"></i>
                    </a>

                    <a href="#" class="footer-link" id="facebook">
                        <i class="bi bi-facebook"></i>
                    </a>

                    <a href="#" class="footer-link" id="whatsapp">
                        <i class="bi bi-whatsapp"></i>
                    </a>
                </div>
            </div>

            <ul class="footer-list">
                <li>
                    <h3>Blog</h3>
                </li>
                <li>
                    <a href="#" class="footer-link">Tech</a>
                </li>
                <li>
                    <a href="#" class="footer-link">Adventures</a>
                </li>
                <li>
                    <a href="#" class="footer-link">Music</a>
                </li>
            </ul>

            <ul class="footer-list">
                <li>
                    <h3>Products</h3>
                </li>
                <li>
                    <a href="#" class="footer-link">App</a>
                </li>
                <li>
                    <a href="#" class="footer-link">Desktop</a>
                </li>
                <li>
                    <a href="#" class="footer-link">Cloud</a>
                </li>
            </ul>

            <div id="footer_subscribe">
                <h3>Subscribe</h3>

                <p>
                    Quer receber informações e promoções ? inscreva-se.
                </p>

                <div id="input_group">
                    <input type="email" id="email" placeholder="Seu email...">
                    <button>
                        <i class="bi bi-envelope"></i>
                    </button>
                </div>
            </div>
        </div>

        <div id="footer_copyright">
            <p>@2024 SunsetLandcape . Todos os direitos reservados</p>
        </div>
    </footer>


    <!-- fim footer -->



    <script src="script.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
</body>

</html>