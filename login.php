<?php
session_start();
if (isset($_SESSION['nome']) || isset($_SESSION['nomeAdm'])) {
  session_destroy();
}




?>


<!doctype html>
<html lang="pt-BR">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="css/login.css">
</head>

<body>


  <?php
  include_once 'header.php';

  ?>



  <?php
  require_once 'conexao.php';


  $msg1 = '';
  $msg2 = '';

  if (isset($_POST['login']) & isset($_POST['senha'])) {
    if (strlen($_POST['login']) == 0) {
      $msg2 = "Preencha o campo email ou CPF ";
    } else if (strlen($_POST['senha']) == 0) {
      $msg2 = "Preencha a sua senha";
    } else {

      $login = $_POST['login'];
      $senha = $_POST['senha'];

      $sqlAdm = "SELECT * FROM  funcionarios where (email= '$login' || cpf = '$login') AND senha = '$senha'";
      $stmt2 = $pdo->query($sqlAdm);
      $resultadosAdm = $stmt2->fetch(PDO::FETCH_ASSOC);

      $sqlUser = "SELECT * FROM  usuarios where (email = '$login' || cpf = '$login') AND senha = '$senha'";
      $stmt1 = $pdo->query($sqlUser);
      $resultadosUser = $stmt1->fetch(PDO::FETCH_ASSOC);

      if ($resultadosUser) { 
        header("location: index.php");
        $_SESSION['nome'] = $resultadosUser['nome'];
        $_SESSION['email'] = $resultadosUser['email'];
        $_SESSION['cpf'] = $resultadosUser['cpf'];

      } elseif ($resultadosAdm) {
        header('location: indexAdm.php');
        $_SESSION['nomeAdm'] = $resultadosAdm['nome'];
      } else {
        $msg1 = 'Usuário ou senha incorretos';
      }
    }
  }


  ?>



  <div class="container">
    <form class="login" action="" method="POST">

      <div class="mb-3">
        <?php
        if (isset($_GET["EfetuarLogin"])) {
          echo "<p style='color:red;'>Por favor entre na sua conta antes de prosseguir</p>";
        }
        ?>
        <label for="exampleInputEmail1" class="form-label">Digite o seu email ou CPF</label>

        <input type="text" class="form-control" name="login">
      </div>
      <div class="mb-3">
        <label class="form-label">Digite a sua senha</label>
        <input type="password" name="senha" class="form-control">
        <?php
        echo '<p>' . $msg2 . '</p>'
          ?>
      </div>
      <button type="submit" class="btn btn-primary">Entrar</button>
      <a href="cadastrar.php">Cadastra-se</a>
    </form>
  </div>


  <?php
  echo $msg1;
  ?>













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






  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
    crossorigin="anonymous"></script>
</body>

</html>