<?php
session_start();
if(isset($_SESSION['nomeAdm'])){
    $nomeAdm = $_SESSION['nomeAdm']; 
}elseif($_SESSION['nome']){
   header("location:index.php");
}else{
     header("location:login.php");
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
    <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>

    <title>Sunset Landscape</title>
</head>

<body>
  <?php
  include_once 'headerAdm.php'
  ?>



    <script type="text/javascript">
      google.charts.load('current', {'packages':['corechart']});
      google.charts.setOnLoadCallback(drawChart);

      function drawChart() {
        var data = google.visualization.arrayToDataTable([
          ['Month', 'hospedaem', 'Expenses'],
          ['Janeiro',  2000,      400],
          ['Fevereiro',  1170,      460],
          ['Março',  660,       1120],
          ['Abril',  1030,      540],
          ['Maio',  1090,      900]
        ]);

        var options = {
          title: 'Informações sobre hotel',
          hAxis: {title: 'Mês',  titleTextStyle: {color: '#333'}},
          vAxis: {minValue: 0}
        };

        var chart = new google.visualization.AreaChart(document.getElementById('chart_div'));
        chart.draw(data, options);
      }
    </script>
<div id="chart_div" style="width: 100%; height: 500px;"></div>




<div style="display: flex; justify-content:center;">
<div style="display: flex; justify-content:center;">
        <fieldset>
            <h1>Pesquisar pessoa</h1>
            <div>
                <form action="./sei_la/pesquisar.php" method="post">
                    <input type="hidden" name="value">
                    <input type="text" name="nome">
                    <input type="submit">
                </form>
            </div>
        </fieldset>
        <br>
        <fieldset>
            <h1>Ver todos os quartos</h1>
            <div>
                <a href="./sei_la/quartos.php">
                    <p>Ver</p>
                </a>
            </div>
        </fieldset>
        <fieldset>
            <h1>Cadastrar novo Usuarios</h1>
            <div>
                <a href="./sei_la/reservas.php">
                    <p>Ver</p>
                </a>
            </div>
        </fieldset>
        <fieldset>
            <div>
                <h1>Caixa de entrada</h1>
                <div>
                    <a href="./sei_la/caixaEntrada.php">
                        <p>Ver</p>
                    </a>
                </div>
            </div>
        </fieldset>
    </div>




  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
          integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
          crossorigin="anonymous"></script>
</body>

</html>