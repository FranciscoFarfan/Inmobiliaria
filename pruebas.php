
<?php
$ruta = "assets/images/";
$patron = '/^1_\d+\.jpg$/';
$archivos = scandir($ruta);
$contador = 0;
foreach ($archivos as $archivo) {
    if (preg_match($patron, $archivo)) {
        $contador++;
    }
}



echo "Número de imágenes con el formato '1_#.jpg': $contador";

?>