<?php


session_start();
if (isset($_SESSION['nome'])) {
  $nome = $_SESSION['nome'];
}



?>

<!doctype html>
<html lang="pt-BR">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Nossos quartos</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <link rel="stylesheet" href="css/quarto.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body>




  <?php
  include_once 'header.php';

  ?>






  <!-- inicio do formulário -->
  <div class="banner">
    <form action="search.php" method="get">
      <div class="ContainerBuscar">
        <div class="inputs">
          <label for="DataEntrada">check in</label>
          <input type="date" name="DataEntrada" required>
        </div>
        <div class="inputs">
          <label for="DataSaída">check out</label>
          <input type="date" name="DataSaída" required>
        </div>
        <div class="select">
          <label for="pessoas">Pessoas: </label>
          <select name="pessoas">
            <option value="1">1</option>
            <option value="2" selected>2</option>
            <option value="3">3</option>
            <option value="4">4</option>
            <option value="5">5</option>
            <option value="6">6</option>
          </select>
        </div>
        <div class="Containerbotao">
          <button>Buscar</button>
        </div>


      </div>
    </form>
  </div>
  <!-- fim do do formulário -->




  <div class="tituloAcomodções">
    <h1>Acomodações</h1>
  </div>




  <div class="container">

    <div class="card">
      <img src="img/Presidencial.png" class="" alt="...">
      <div class="card-body">
        <h5 class="card-title">Quarto família premium</h5>
        <p class="card-text">o ambiente mais sofisticado e elegante do nosso hotel. Projetado para oferecer uma
          experiência única, esse espaço combina design contemporâneo, serviços exclusivos e uma vista deslumbrante para
          proporcionar uma estadia inesquecível.</p>
          <div class="iconesQuartos">
          <div class="iconeTexto"><i class="bi bi-person-arms-up"></i><p>110m²</p></div>
          <div class="iconeTexto"> <i class="bi bi-tv"></i><p>Smart tv</p></div>
          <div class="iconeTexto"><i class="bi bi-wifi"></i><p>Wifi liberado</p></div>
          <div class="iconeTexto"> <i class="bi bi-people-fill"></i><p>6 pessoas</p></div>
         
          
         
          </div>
        <a href="#" class="btn btn-primary">Go somewhere</a>
      </div>
    </div>

    <div class="card">
      <div class="card-body">
        <h5 class="card-title">Card title</h5>
        <p class="card-text">O Quarto de Casal foi cuidadosamente projetado para proporcionar uma experiência acolhedora
          e confortável, ideal para casais que buscam relaxar e aproveitar uma estadia tranquila.</p>
        <a href="#" class="btn btn-primary">Go somewhere</a>
      </div>
      <img src="img/QuartoCasal.png" class="" alt="...">
    </div>



    <div class="card">
      <img src="..." class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">Card title</h5>
        <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's
          content.</p>
        <a href="#" class="btn btn-primary">Go somewhere</a>
      </div>
    </div>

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






  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
    crossorigin="anonymous"></script>
</body>

</html>