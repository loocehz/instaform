<?php
function generarReceptorSoloformulario($cuantosCajasDeTexto,$nombreCajasDeTexto,$nombreTabla,$validarVariableEvitarDuplicadoMySQL,$nombreSession){
		$apostrofe ="'";
		$cabeceraTabla="<table><tr><th style='background-color:#353535; color:#ffffff;padding:12pt;'></th>";
		$postTxT="";
		$postTxTColumnas="";
		for ($i=1;$i<=$cuantosCajasDeTexto;$i++){
		if ($i==$cuantosCajasDeTexto){$comma="";}else{$comma=",";}
		
		$postTxT.='
		$'.$nombreCajasDeTexto[$i].'=isset($_POST["'.$nombreCajasDeTexto[$i].'"]) ? $_POST["'.$nombreCajasDeTexto[$i].'"]:NULL; 
		$'.$nombreCajasDeTexto[$i].'=eliminarInyecciones("$'.$nombreCajasDeTexto[$i].'"); 
		';
		
		$postTxTColumnas.='[APOSTROFE]$'.$nombreCajasDeTexto[$i].'[APOSTROFE]'.$comma;
		}
	

$consultaTieneVariablesGlobales='<?php
session_name("'.$nombreSession.'");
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

'.$postTxT;


if ($validarVariableEvitarDuplicadoMySQL==NULL){
	$consultaTieneVariablesGlobales.='
	$comando=" INSERT INTO '.$nombreTabla.' values ('.$postTxTColumnas.');";
	mysqli_query($conexionMySQL,$comando);
	echo "REGISTRADO";
	mysqli_close($conexionMySQL);
?>
';}else{
	
$consultaTieneVariablesGlobales.='

	$comando = "SELECT * FROM '.$nombreTabla.' WHERE '.$validarVariableEvitarDuplicadoMySQL.'='.$apostrofe.'$'.$validarVariableEvitarDuplicadoMySQL.$apostrofe.'";
	$consulta = mysqli_query($conexionMySQL,$comando) or die(mysqli_error());
	$totalLineas = mysqli_num_rows($consulta);
	if ($totalLineas<=0){
						$comando=" INSERT INTO '.$nombreTabla.' values (NULL,'.$postTxTColumnas.');";
						mysqli_query($conexionMySQL,$comando);
						echo"Se realizo el registro con éxito";
		}
		else{echo"DUPLICADO: '.$validarVariableEvitarDuplicadoMySQL.'";}
?>';
}
return $consultaTieneVariablesGlobales;
}
?>