<!DOCTYPE html>
<html lang="en">

  <head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <title>Nube | Propiedades</title>

    <!-- Bootstrap core CSS -->
    <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">

    <!-- Additional CSS Files -->
    <link rel="stylesheet" href="assets/css/fontawesome.css">
    <link rel="stylesheet" href="assets/css/templatemo-villa-agency.css">
    <link rel="stylesheet" href="assets/css/owl.css">
    <link rel="stylesheet" href="assets/css/animate.css">
    <link rel="stylesheet"href="https://unpkg.com/swiper@7/swiper-bundle.min.css"/>
<!--

TemplateMo 591 villa agency

https://templatemo.com/tm-591-villa-agency

-->
  </head>

<body>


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
          <span class="breadcrumb"><a href="index.php">Home</a> / Propiedades</span>
          <h3>Propiedades</h3>
        </div>
      </div>
    </div>
  </div>

  <div class="section properties">
    <div class="container">
      <ul class="properties-filter">
        <li>
          <a class="is_active" href="#!" data-filter="*">Todo</a>
        </li>
        <li>
          <a href="#!" data-filter=".adv">Apartamentos</a>
        </li>
        <li>
          <a href="#!" data-filter=".str">Casas</a>
        </li>
        <li>
          <a href="#!" data-filter=".rac">Otros</a>
        </li>
      </ul>
      <div class="row properties-box">
<?php
include("config.php");
$conexion = mysqli_connect($server,$db_user, $db_pass) or die("error en la conexion");
if($conexion){
    mysqli_select_db($conexion, $database) or die("error bd");
    $query= "SELECT * FROM casas;";
    $registros=mysqli_query($conexion,$query) or die("error query");
    while($tupla=mysqli_fetch_array($registros)){
        if($tupla["activo"]==true){
      if($tupla["tipoC"]=="casa"){
        $tipoP="str";
      }else if($tupla["tipoC"]=="depa"){
        $tipoP="adv";
      }else{
        $tipoP="rac";
      }
      echo '        <div class="col-lg-4 col-md-6 align-self-center mb-30 properties-items col-md-6 '.$tipoP.'">';
      echo '          <div class="item">';
      echo '            <a href="property-details.php?idCasa='.$tupla["id_casa"].'"><img src="assets/images/'.$tupla["id_casa"].'_1.jpg" alt="" style="width: 320px; height: 337px; object-fit: cover;"></a>';
      echo '            <span class="category">'.$tupla["tipo"].'</span>';
      if($tupla["tipo"]=="venta"){
        echo '            <h6>$'.number_format($tupla["precio"]).'</h6>';
      }else{
        echo '            <h6>$'.number_format($tupla["precio"]).'/mes</h6>';
      }
      echo '            <h4><a href="property-details.php?idCasa='.$tupla["id_casa"].'">'.$tupla["nombre"].'</a></h4>';
      echo '            <ul>';
      if($tupla["nCuartos"]!=0)echo '              <li>Recamaras: <span>'.$tupla["nCuartos"].'</span></li>';
      if($tupla["nBanos"]!=0)echo '              <li>Baños: <span>'.$tupla["nBanos"].'</span></li>';
      if($tupla["area"]!=0)echo '              <li>Area: <span>'.$tupla["area"].'m2</span></li>';
      if($tupla["nPisos"]!=0)echo '              <li>Pisos: <span>'.$tupla["nPisos"].'</span></li>';
      if($tupla["nCochera"]!=0)echo '              <li>Cochera: <span>'.$tupla["nCochera"].' &nbsplugares</span></li>';
      echo '            </ul>';
      echo '            <div class="main-button">';
      echo '              <a href="property-details.php?idCasa='.$tupla["id_casa"].'">Ver detalles</a>';
      echo '            </div>';
      echo '          </div>';
      echo '        </div>';
        }

    }
    mysqli_close($conexion);
}





?>
        
      </div>
    </div>
  </div>

  <footer>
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