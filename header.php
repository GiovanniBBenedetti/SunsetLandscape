<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/header.css">

</head>

<body>


    <!-- navbar para desktop -->
    <header class="d-none d-lg-block">
        <div class="cabeçalho">

            <div class="link">
                <a href="FaleConosco.php">FALE CONOSCO</a>
            </div>

            <div class="logoDesk">
                <a href="index.php">
                    <img src="img/Logo.png" alt="">
                </a>
            </div>




            <div class="icones">
                <?php
                if (isset($nome)) {
                    echo '<div class="dropdown">
  <button class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
   Olá, ' . $nome . '
  </button>';
                    echo ' <ul class="dropdown-menu">
    <li><a class="dropdown-item" href="perfil.php">Meu Perfil</a></li>
    <li><a class="dropdown-item" href="ReservasPerfil.php"/>Minhas reservas</a></li>
    <li><a class="dropdown-item" href="logout.php">Sair</a></li>
  </ul>
</div>';
                } else {

                    echo '<a href="login.php"><i class="bi bi-person-fill"></i></a>';
                    

                }

                ?>

            </div>

        </div>
        <nav class="navegação">
            <a href="retaurante.php">Restaurante</a>
            <a href="quarto.php">Acomodações</a>
            <a href="#">Eventos</a>
        </nav>
    </header>
    <!-- Navbar para desktop -->

    <!-- navbar para celulares e tablets -->
    <nav class="fixed-top d-lg-none navbar cor ">
        <div class="container-fluid">
            <div class="logoSmart">
                <a class="navbar-brand logo" href="index.php"><img src="img/Logo.png" alt=""></a>
            </div>

            <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar"
                aria-controls="offcanvasNavbar" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNavbar"
                aria-labelledby="offcanvasNavbarLabel">

                <div class="offcanvas-body">
                    <div class="iconeSmatphone">
                    <?php
                if (isset($nome)) {
                    echo '<div><a href="Perfil.php"><i class="bi bi-person-fill"></i>
                    <p>Olá, '.$nome.'</p>
                    </a></div>
                    <div class="sair"><a href="logout.php"><i class="bi bi-box-arrow-right"></i></a></div>';
                } else {

                    echo '<a href="login.php"><i class="bi bi-person-fill"></i></a>';
                    

                }

                ?>  

                    </div>
                    <ul class="navbar-nav justify-content-end flex-grow-1 pe-3">
                        <div class="linha">

                        </div>

                        <li class="nav-item">
                            <a class="nav-link" href="retaurante.php">Restaurante</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="quarto.php">Acomodações</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Eventos</a>
                        </li>
                    </ul>


                </div>
            </div>
        </div>
    </nav>
    <!-- navbar para celulares e tablets -->

</body>

</html>