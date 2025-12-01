<?php
	$para = "ffarfanvazquez@gmail.com"; //
	$asunto = $_POST["asunto"];
	$cuerpo = $_POST["nombre"]."/".$_POST["mail"]." Dice: ".$_POST["mensaje"];
	str_replace(' ','%',$cuerpo);
	$link = "https://api.whatsapp.com/send?phone=52444 827 9003&text=".$cuerpo;
    header('Location: '.$link);
?>
