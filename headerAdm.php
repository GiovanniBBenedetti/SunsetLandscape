
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/style.css">
    
</head>

<body>


    <!-- navbar para desktop -->
    <header class="d-none d-lg-block">
        <div class="cabeçalho">

            <div class="logoDesk">
                <a href="indexAdm.php">
                    <img src="img/Logo.png" alt="">
                </a>
            </div>




            <div class="icones">
                <?php
                if (isset($nomeAdm)) {
                    echo '<div class="dropdown">
  <button class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
   Olá, ' . $nomeAdm . '
  </button>';
                    echo ' <ul class="dropdown-menu">
    <li><a class="dropdown-item" href="#">Meu Perfil</a></li>
   <li><a class="dropdown-item" href="logout.php">Sair</a></li>
  </ul>
</div>';
                } else {

                    echo '<a href="login.php"><i class="bi bi-person-fill"></i></a>';
                    

                }



                ?>

            </div>

        </div>
      
    </header>
    <!-- Navbar para desktop -->

    <!-- navbar para celulares e tablets -->
    <nav class="fixed-top d-lg-none navbar cor ">
        <div class="container-fluid">
            <div class="logoSmart">
                <a class="navbar-brand logo" href="index.html"><img src="img/Logo.png" alt=""></a>
            </div>

            <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar"
                aria-controls="offcanvasNavbar" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNavbar"
                aria-labelledby="offcanvasNavbarLabel">

                <div class="offcanvas-body">
                    <div class="iconeSmatphone">
                        <div> <a href=""><i class="bi bi-person-fill"></i></a></div>
                        <div><a href=""><i class="bi bi-building-fill"></i></a></div>

                    </div>
                    <ul class="navbar-nav justify-content-end flex-grow-1 pe-3">
                        <div class="linha">

                        </div>

                  
                    </ul>


                </div>
            </div>
        </div>
    </nav>
    <!-- navbar para celulares e tablets -->



</body>

</html>