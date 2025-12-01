<!DOCTYPE html>
<html lang="en">

  <head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <title>Nube | Detalles del inmueble</title>

    <!-- Bootstrap core CSS -->
    <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">


    <!-- Additional CSS Files -->
    <link rel="stylesheet" href="assets/css/fontawesome.css">
    <link rel="stylesheet" href="assets/css/templatemo-villa-agency.css">
    <link rel="stylesheet" href="assets/css/owl.css">
    <link rel="stylesheet" href="assets/css/animate.css">
    <link rel="stylesheet"href="https://unpkg.com/swiper@7/swiper-bundle.min.css"/>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    <!--

TemplateMo 591 villa agency

https://templatemo.com/tm-591-villa-agency

-->
  </head>

<body>
<?php
include("config.php");
$conexion = mysqli_connect($server,$db_user, $db_pass) or die("error en la conexion");
if($conexion){
    mysqli_select_db($conexion, $database) or die("error bd");
    $query= "SELECT * FROM casas WHERE id_casa=".$_GET["idCasa"].";";
    $registros=mysqli_query($conexion,$query) or die("error query");
    $tupla=mysqli_fetch_array($registros);
}
?>

<?php
$idCasa = $_GET["idCasa"]; // Puedes cambiar este valor según tus necesidades
$ruta = "assets/images/";
$patron = '/^' . $idCasa . '_\d+\.jpg$/';
$archivos = scandir($ruta);
$contador = 0;

foreach ($archivos as $archivo) {
    if (preg_match($patron, $archivo)) {
        $contador++;
    }
}
?>
  <!-- ***** Preloader Start ***** -->
  <div id="js-preloader" class="js-preloader">
    <div class="preloader-inner">
      <span class="dot"></span>
      <div class="dots">
        <span></span>
        <span></span>
        <span></span>
      </div>
    </div>
  </div>
  <!-- ***** Preloader End ***** -->

  <div class="sub-header">
    <div class="container">
      <div class="row">
        <div class="col-lg-8 col-md-8">
          <ul class="info">
            <li><i class="fa fa-envelope"></i> lety_4valdez@hotmail.com</li>
            <li><i class="fa fa-map"></i> Himno Nacional, SLP 78280</li>
          </ul>
        </div>
        <div class="col-lg-4 col-md-4">
          <ul class="social-links">
            <li><a href="https://www.facebook.com/profile.php?id=100063663503337"><i class="fab fa-facebook"></i></a></li>
            
          </ul>
        </div>
      </div>
    </div>
  </div>

  <!-- ***** Header Area Start ***** -->
  <header class="header-area header-sticky">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav class="main-nav">
                    <!-- ***** Logo Start ***** -->
                    <a href="index.php" class="logo">
                        <h1>nube</h1>
                    </a>
                    <!-- ***** Logo End ***** -->
                    <!-- ***** Menu Start ***** -->
                    <ul class="nav">
                      <li><a href="index.php" class="active">Home</a></li>
                      <li><a href="properties.php">Propiedades</a></li>
                      <li><a href="contact.php"><i class="fa fa-calendar"></i> Informes</a></li>
                  </ul>   
                    <a class='menu-trigger'>
                        <span>Menu</span>
                    </a>
                    <!-- ***** Menu End ***** -->
                </nav>
            </div>
        </div>
    </div>
  </header>
  <!-- ***** Header Area End ***** -->

  <div class="page-heading header-text">
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <span class="breadcrumb"><a href="index.php">Home</a>  /  Propiedad individual</span>
          <h3><?php echo $tupla["nombre"];  ?></h3>
        </div>
      </div>
    </div>
  </div>

  <div class="single-property section">
    <div class="container">
      <div class="row">
        <div class="col-lg-8">
          

        <div class="container" style="width:100%;">
          <div id="myCarousel" class="carousel slide" data-ride="carousel">
            <!-- Indicators -->
           
            <ol class="carousel-indicators">
              <?php
              
              echo '<li data-target="#myCarousel" data-slide-to="0" class="active"></li>';
                for( $i=1; $i<$contador; $i++){
                  echo '<li data-target="#myCarousel" data-slide-to="'.$i.'"></li>';
                }
              ?>
              
            </ol>

            <!-- Wrapper for slides -->
            <div class="carousel-inner" >
            <?php
                
              echo '<div class="item active">
              <img src="assets/images/'.$idCasa.'_1.jpg"  style="width:100%; object-fit: cover;">
               </div>';
              for( $i=2; $i<=$contador; $i++){
                echo '<div class="item">
                <img src="assets/images/'.$idCasa.'_'.$i.'.jpg"  style="width:100%; object-fit: cover;">
              </div>';
              }
              ?>
              
            </div>

            <!-- Left and right controls -->
            <a class="left carousel-control" href="#myCarousel" data-slide="prev">
              <span class="glyphicon glyphicon-chevron-left"></span>
              <span class="sr-only">Previous</span>
            </a>
            <a class="right carousel-control" href="#myCarousel" data-slide="next">
              <span class="glyphicon glyphicon-chevron-right"></span>
              <span class="sr-only">Next</span>
            </a>
          </div>
        </div>


          <div class="main-content">
            <span class="category"><?php echo $tupla["tipo"]  ?></span>
            <h4><?php echo $tupla["direccion"]  ?></h4>
            </div> 
          
            <div id="map">
             <?php echo $tupla["maps"] ?>
            </div>  
        
        </div>
        <div class="col-lg-4">
          <div class="info-table">
            <ul>
              <?php
              if($tupla["area"]!=0){
                echo '<li>';
                echo '<img src="assets/images/info-icon-01.png" alt="" style="max-width: 52px;">';
                echo '<h4>'.number_format($tupla["area"]).' m2<br><span>Area total </span></h4>';
                echo '</li>';
              }else if($tupla["nCuartos"]!=0){
                echo '<li>';
                echo '<img src="assets/images/info-icon-01.png" alt="" style="max-width: 52px;">';
                echo '<h4>'.number_format($tupla["nCuartos"]).' <br><span>Recamaras </span></h4>';
                echo '</li>';
              }
                ?>
              <?php
              
                echo '<li>';
                echo '<img src="assets/images/info-icon-02.png" alt="" style="max-width: 52px;">';
                echo '<h4>'.strtoupper($tupla["tipo"]).' <br><span>Tipo de contrato</span></h4>';
                echo '</li>';
              
                ?>
              
              <li>
                <img src="assets/images/info-icon-03.png" alt="" style="max-width: 52px;">
                <h4>$<?php  if($tupla["tipo"]=="venta"){ echo number_format($tupla["precio"]);
      }else{
        echo number_format($tupla["precio"])."/mes";
      }
                 ?><br><span>Precio</span></h4>
                
              </li>
              
            </ul>
          </div>
          <br>
          <div class="info-table">
            <ul>
              <?php if($tupla["nCuartos"]!=0) echo  '<li>Recamaras: <span>'.$tupla["nCuartos"].'</span></li>'   ?>
              <?php if($tupla["nCochera"]!=0) echo  '<li>Estacionamiento: <span>'.$tupla["nCochera"].' Lugares</span></li>'   ?>
              <?php if($tupla["nBanos"]!=0) echo  '<li>Baños: <span>'.$tupla["nBanos"].'</span></li>'   ?>
              <?php if($tupla["nPisos"]!=0) echo  '<li>Pisos: <span>'.$tupla["nPisos"].'</span></li>'   ?>
              <?php if($tupla["nCuartos"]!=0) echo  '<li>Cuartos: <span>'.$tupla["nCuartos"].'</span></li>'   ?>
              <?php if($tupla["detalles"]!=0) echo  '<li><span>'.$tupla["detalles"].'</span></li>'   ?>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>

  

  <br><br>

  <footer class="footer-no-gap">
    <div class="container">
      <div class="col-lg-12">
        <p>Copyright © 2048 Villa Agency Co., Ltd. All rights reserved. 
        
        Design: <a rel="nofollow" href="https://templatemo.com" target="_blank">TemplateMo</a></p>
      </div>
    </div>
  </footer>

  <!-- Scripts -->
  <!-- Bootstrap core JavaScript -->
  <script src="vendor/jquery/jquery.min.js"></script>
  <script src="vendor/bootstrap/js/bootstrap.min.js"></script>
  <script src="assets/js/isotope.min.js"></script>
  <script src="assets/js/owl-carousel.js"></script>
  <script src="assets/js/counter.js"></script>
  <script src="assets/js/custom.js"></script>

  </body>
</html>