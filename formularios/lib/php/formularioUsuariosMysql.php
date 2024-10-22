<?php
session_name("$nombreAplicacion");
session_start();
/*Requisito para validar sesion */
include ("../../../../lib/php/variablesEntorno.php");
include ("../../../../lib/php/verificarSesion.php");
include ("../../../../lib/php/conexionMySQL.php");
/*Requisito para validar sesion */
include ("../../../../lib/php/eliminarInyecciones.php");
include ("../../../../lib/php/datosEnLaSesion.php");
$verificarSesion=verificarSesion();
if ($verificarSesion!="SI"){echo "error de sesi&oacute;n ";exit;}
$conexionMySQL=conexionMySQL();


		$nombre=isset($_POST["nombre"]) ? $_POST["nombre"]:NULL; 
		$nombre=eliminarInyecciones("$nombre"); 
		
		$edad=isset($_POST["edad"]) ? $_POST["edad"]:NULL; 
		$edad=eliminarInyecciones("$edad"); 
		
		$curp=isset($_POST["curp"]) ? $_POST["curp"]:NULL; 
		$curp=eliminarInyecciones("$curp"); 
		
		$sexo=isset($_POST["sexo"]) ? $_POST["sexo"]:NULL; 
		$sexo=eliminarInyecciones("$sexo"); 
		
		$email=isset($_POST["email"]) ? $_POST["email"]:NULL; 
		$email=eliminarInyecciones("$email"); 
		
		$distancia=isset($_POST["distancia"]) ? $_POST["distancia"]:NULL; 
		$distancia=eliminarInyecciones("$distancia"); 
		
		$discapacidad=isset($_POST["discapacidad"]) ? $_POST["discapacidad"]:NULL; 
		$discapacidad=eliminarInyecciones("$discapacidad"); 
		
		$fecha=isset($_POST["fecha"]) ? $_POST["fecha"]:NULL; 
		$fecha=eliminarInyecciones("$fecha"); 
		
	$comando=" INSERT INTO carrera-2024 values ('$nombre','$edad','$curp','$sexo','$email','$distancia','$discapacidad','$fecha');";
	mysqli_query($conexionMySQL,$comando);
	echo "REGISTRADO";
	mysqli_close($conexionMySQL);
?>
