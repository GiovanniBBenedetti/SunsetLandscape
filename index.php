<?php
session_start();
if(isset( $_SESSION['nome'])){
  $nome=$_SESSION['nome']; 
}


if(isset($_SESSION['nomeAdm'])){
    header("location: indexAdm.php");
}



?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="icon" href="img/IconeGuia.png">
    <script scr="script.js" defer></script>
    <title>Sunset Landscape</title>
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







    <!-- BRIQUEDOTECA -->

    <div class="container">
        <div class="brinquedos">
            <div class="containerBriquedos">
                <img src="img/Brinquedos.png" alt="">
            </div>
            <div class="textoBrinquedos">
                <h1>Nossa briquedoteca</h1>
                <p>Desperte a criatividade no cantinho de leitura e nas mesas para atividades artísticas, divirta-se com
                    brinquedos, uma piscina de bolinhas, um
                    escorregador, videogames e muito mais.</p>

            </div>
        </div>
    </div>

    <!-- BRIQUEDOTECA -->






    <div class="restaurante">
    </div>







    <!-- ANIMAIS -->
    <div class="container">
        <div class="animais">
            <div class="containerAnimais">
                <h1>Aceitamos animais de estimação</h1>
                <p>Seus cães de estimação são bem-vindos em nosso hotel. O hotel tem um parque para cães com brinquedos
                    exclusivos, área verde e bastante espaço para seus amigos de quatro patas correrem. No check-in, o
                    animal de estimação de cada hóspede recebe um tapete higiênico e duas tigelas, uma para água e outra
                    para comida. Além disso, oferecemos um menu elaborado especialmente para animais de estimação,
                    incluindo
                    alimentos naturais e saudáveis.</p>
            </div>
            <div class="imagemAnimal">
                <img src="img/cachorro.png" alt="">
            </div>
        </div>
    </div>
    <!----- ANIMAIS -->









    <!---------- Mapa de localização --------->
    <div class="mapa">
        <div class="comochegar">
            <h2>Como chegar</h2>
            <p>R. Boa Vista, 825 - Boa Vista, São Caetano do Sul - SP, 09572-300</p>
            <p>sunset@ladnscape.com</p>
            <p>+55 11999215191</p>
        </div>
        <div>
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d58476.20726944688!2d-46.587204950648214!3d-23.648658796495805!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x94ce4328c992748f%3A0xcea3c3e698444297!2sSENAI%20S%C3%A3o%20Caetano%20do%20Sul!5e0!3m2!1spt-BR!2sbr!4v1731279696606!5m2!1spt-BR!2sbr"
                style="border:0;" allowfullscreen="" loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </div>
    <!----------- fim do mapa de localização --------->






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