<?php
/* VARIABLES GLOBALES*/
include ("../lib/php/variablesEntorno.php");
include ("../lib/var/VAR_MENU.php");
include ("../lib/var/VAR_HEAD.php");
include ("../lib/var/VAR_HEAD_PHP.php");
include ("../lib/var/VAR_HEAD_EDITOR_HTML_PHP_FORMULARIOS.php");


/* agrega un directorio en retroceso para localizar los archivos de referencia*/
	$VAR_HEAD=str_ireplace ('href="lib','href="../../../lib',$VAR_HEAD);
	$VAR_HEAD=str_ireplace ('src="lib','src="../../../lib',$VAR_HEAD);
	$VAR_HEAD=str_ireplace ('include("lib/','include("../../lib/',$VAR_HEAD);
	
	

/* agrega un directorio en retroceso para localizar los archivos de referencia*/

/* VARIABLES GLOBALES*/

/* FUNCIONES */
include ("../lib/php/eliminarInyecciones.php");
include ("../lib/php/idPrograma2InfoPrograma.php");

/* FUNCIONES */

include ("GenerarJavaScript.php");
include ("generarReceptorSoloformulario.php");
include ("GenerarMYSQL.php");



/* Titulo de cabecera que mostrara el formulario*/
	$tituloFormulario= isset($_POST["tituloFormulario"]) ? $_POST["tituloFormulario"]:NULL;
	if ($tituloFormulario==NULL){$tituloFormulario="Titulo del formulario";}
/* Titulo de cabecera que mostrara el formulario*/

/* Nombre que denomina el formulario*/
	$nombreFormulario= isset($_POST["nombreFormulario"]) ? $_POST["nombreFormulario"]:NULL;
	if ($nombreFormulario==NULL){$nombreFormulario="nombreformulario";}
/* Nombre que denomina el formulario*/


/* Nombre de la tabra que en la que se realizara la consulta*/
	$nombreTabla=isset($_POST['nombreTabla'])? $_POST['nombreTabla']:NULL;
	if ($nombreTabla==NULL){$nombreTabla="nombreTabla";}
/* Nombre de la tabra que en la que se realizara la consulta*/

/* Nombre de la carpeta donde se realizara la instalación del formulario*/
	$nombreCarpeta=isset($_POST['nombreCarpeta'])? $_POST['nombreCarpeta']:NULL;
	if ($nombreCarpeta==NULL){$nombreCarpeta="nombreCarpeta";}
/* Nombre de la carpeta donde se realizara la instalación del formulario*/

/* Nombre de la sesion para la validacion del inicio de acceso*/
	$nombreSession=isset($_POST['nombreSession'])? $_POST['nombreSession']:NULL;
	if ($nombreSession==NULL){$nombreSession="nombreSession";}
/* Nombre de la sesion para la validacion del inicio de acceso*/



/* El numero de variables que se generaran*/
	$cuantosCajasDeTexto= isset($_POST["cuantosCajasDeTexto"]) ? $_POST["cuantosCajasDeTexto"]:NULL;
	if ($cuantosCajasDeTexto==NULL){echo "Debe proporcionar al menos un elemento en la seccion de columnas de la tabla"; exit;}
	$cuantosCajasDeTexto=str_replace(" ","",$cuantosCajasDeTexto);
	$cuantosCajasDeTexto=explode("|",$cuantosCajasDeTexto);
	$nombreCajasDeTexto=array_filter($cuantosCajasDeTexto);
	$cuantosCajasDeTexto=count($nombreCajasDeTexto);
/* El numero de variables que se generaran*/

/* Que tipo sera el resultado. lista o consulta*/
	$consultaSoloLectura=isset($_POST['consultaSoloLectura'])? $_POST['consultaSoloLectura']:NULL;
	if ($consultaSoloLectura==NULL){echo "Debe proporcionar cual sera el tipo de la consulta"; exit;}
/* Que tipo sera el resultado. lista o consulta*/

/* Que tipo sera el resultado. lista o consulta*/
	$validarVariableEvitarDuplicadoMySQL =isset($_POST['validarVariableEvitarDuplicadoMySQL'])? $_POST['validarVariableEvitarDuplicadoMySQL']:NULL;
/* Que tipo sera el resultado. lista o consulta*/



/*Declaracion de variables*/
$scriptAutocompletableAJAX="";
$scriptAutocompletablePHP ="";
/*Declaracion de variables*/



/*Si se seleccion generar una consulta de lectura */
	if ($consultaSoloLectura=="soloLectura"){ 
												include ("GenerarConsultaSoloLectura.php");
												GenerarConsultaSoloLectura($cuantosCajasDeTexto,$nombreCajasDeTexto,$nombreTabla,$nombreSession,$tituloFormulario,$VAR_HEAD);exit;}
/*Si se seleccion generar una consulta de lectura */


/*Si se seleccion generar una consulta de lectura */
	if ($consultaSoloLectura=="tablaFilaModificable"){
		
														/*Archivos para realizar la modificación en filas*/
														include ("GenerarConsulta_Editable.php");
														include ("GenerarJavaScript_editable.php");
														include ("GenerarScript_editablePHP.php");
														include ("GenerarJavaScriptNuevaLinea.php");
														include ("GenerarPHP_NuevaLinea.php");
														include ("GenerarFORMULARIO_NuevaLinea.php");
														
														/*Archivos para realizar la modificación en filas*/
														$GenerarMYSQL_nuevaLinea=GenerarMYSQL($cuantosCajasDeTexto,$nombreCajasDeTexto,$nombreTabla);/*GENERA EL CODIGO PARA CREAR LA TABLA*/
														$GenerarJavaScriptNuevaLinea=GenerarJavaScriptNuevaLinea($cuantosCajasDeTexto,$nombreCajasDeTexto,$nombreFormulario);
														$GenerarJavaScript_editable=GenerarJavaScript_editable($cuantosCajasDeTexto,$nombreCajasDeTexto,$nombreFormulario,$GenerarJavaScriptNuevaLinea);
														$GenerarPHP_NuevaLinea=GenerarPHP_NuevaLinea($cuantosCajasDeTexto,$nombreCajasDeTexto,$nombreTabla);
														$GenerarFORMULARIO_NuevaLinea=GenerarFORMULARIO_NuevaLinea($cuantosCajasDeTexto,$nombreCajasDeTexto,$nombreTabla);
														$GenerarScript_editablePHP= GenerarScript_editablePHP($cuantosCajasDeTexto,$nombreCajasDeTexto,$nombreTabla,$nombreSession,$tituloFormulario,$VAR_HEAD_PHP,$GenerarPHP_NuevaLinea);
														GenerarConsulta_Editable($cuantosCajasDeTexto,$nombreCajasDeTexto,$nombreTabla,$nombreFormulario,$nombreSession,$tituloFormulario,$VAR_HEAD_EDITOR_HTML_PHP_FORMULARIOS,$GenerarJavaScript_editable,$GenerarScript_editablePHP,$GenerarMYSQL_nuevaLinea,$GenerarFORMULARIO_NuevaLinea);
														exit;
														}
/*Si se seleccion generar una consulta de lectura */


if ($consultaSoloLectura=="formulario"){

	
			
$instaForm='
	<?php
	/* VARIABLES GLOBALES*/
	include ("lib/php/variablesEntorno.php");
	include ("lib/var/VAR_MENU.php");
	include ("lib/var/VAR_HEAD.php");
	include ("lib/var/VAR_FOOTER.php");
	/* VARIABLES GLOBALES*/
	
	/* FUNCIONES */
	include ("lib/php/eliminarInyecciones.php");
	include ("lib/php/idPrograma2InfoPrograma.php");
	
	/* FUNCIONES */
	
	
	
	print<<<eof
	<!-- variable cabecera -->
		$VAR_HEAD
	<!-- variable cabecera -->
	
	<!-- variable menu -->
		$VAR_MENU
	<!-- variable menu -->
	
	
	eof;

	<script>
	function cambiarClase(nombreElemento,nombreClase){
								_.className=nombreClase;
								return false;
							}
	</script>
	</head>
	<body>
	</head>
	<center><h1>$tituloFormulario</h1></center>
	<br>


	<form action="#"  name="formulario" id="formulario"   method="POST" onSubmit="return false;" enctype="multipart/form-data">
	<table>
';


for ($i = 1; $i <= $cuantosCajasDeTexto; $i++){
								$nombreCajasDeTexto[$i]=str_replace(" ","",$nombreCajasDeTexto[$i]);
								$commas='"';
								$nombreCheckbox ="check_".$nombreCajasDeTexto[$i];
								$variableCheckbox=isset($_POST[$nombreCheckbox])? $_POST[$nombreCheckbox]:NULL;


$instaForm='
	<div class="span7" style="text-align:left;">
		<span class="comoLink" onClick="validarFormulario_'.$nombreFormulario.'();"><span class="ui-button-text">Validar</span></span>
	</div>
	</form>

	<li><div name="mensajesRetorno"  id="mensajesRetorno">mensajesRetorno</div></li>
	<li><div name="divResultado"  id="divResultado" style="display:block;">divResultado</div></li>
	</body>
	</html>
	'.$nombreFormulario.'
	</textarea>
';
}



$mi=<<<eof
$VAR_HEAD

<!-- SCRIPT DE VALIDACIONES -->
	<script src="lib/java/validarFormulario_$nombreFormulario.js"></script>
<!-- SCRIPT DE VALIDACIONES -->

<script>
function cambiarClase(nombreElemento,nombreClase){_(nombreElemento).className=nombreClase;return false;}
</script>
</head>

<body>
	<section class='content content-width' style="display:none;" id="contenido">
		<div class='titulos'  id='nombreFormularioContenedor'>$tituloFormulario</div>
			<legend class='legends'>Ingrese los valores solicitados</legend>
			<div class='features'>
			<form action='#'  name='formulario' id='formulario'   method='POST' onSubmit='return false;' enctype='multipart/form-data'>
eof;



$contadorSalto=0;
for ($i = 1; $i <= $cuantosCajasDeTexto; $i++){
	
		$contadorSalto++;
		if ($contadorSalto==1){$aperturaDiv='<div class="row-fluid show-grid">';$cerradoDiv='';}
		else{$aperturaDiv='';}
		if ($contadorSalto==3){$cerradoDiv='</div>';$contadorSalto=0;}
		$commas='"';
		$nombreCheckbox ="check_".$nombreCajasDeTexto[$i];
		$nombreCajasDeTexto[$i]=str_replace(" ","",$nombreCajasDeTexto[$i]);

		$mi.="
		<div class='feature'>
				<div class='span7' style='text-align:left;' >
					<fieldset>
						<label for='$nombreCajasDeTexto[$i]'>$nombreCajasDeTexto[$i]</label>
						<input type='text' name='$nombreCajasDeTexto[$i]' id='$nombreCajasDeTexto[$i]'  onKeypress='eliminarInyeccionesJava(this)' onKeyUp='eliminarInyeccionesJava(this)' onFocus=$commas cambiarClase(this.id,'color1 form-control'); $commas required value='' autocomplete='off' placeholder ='$nombreCajasDeTexto[$i]'  class='form-control'>
					</fieldset>
			</div>
		</div>
		";

}

/* Genera el formulario  y los campos de captura*/							 
	$scriptReceptorFormularioPHP=generarReceptorSoloformulario($cuantosCajasDeTexto,$nombreCajasDeTexto,$nombreTabla,$validarVariableEvitarDuplicadoMySQL,$nombreSession);
	$scriptReceptorFormularioPHP=str_replace("[APOSTROFE]","'",$scriptReceptorFormularioPHP);//hace limpieza de la variable
/* Genera el formulario  y los campos de captura*/							 

/* Genera el script que valida el formulario y realiza el registro en el receptor Ajax*/
	$GenerarJavaScript=GenerarJavaScript($cuantosCajasDeTexto,$nombreCajasDeTexto,$nombreFormulario);
/* Genera el script que valida el formulario y realiza el registro en el receptor Ajax*/

/* Genera el script que crea una estructura de la tabla propuesta*/
	$GenerarMYSQL=GenerarMYSQL($cuantosCajasDeTexto,$nombreCajasDeTexto,$nombreTabla);
/* Genera el script que crea una estructura de la tabla propuesta*/


$mi.="		
				</form>
			</div> <!-- FEATURES -->

		<div class='span10'>
				<br><br>
			 <span class='comoLink botonSubmit' onClick='validarFormulario_".$nombreFormulario."();'>Validar</span>
		</div>
	
	</section><!-- contenedor -->
	
	<script>$( document ).ready(function() {ocultarMe('cargando');desvanecerAparecer('contenido')});	</script>
	<div name='divResultado'  id='divResultado' style='display:block;'></div>
	<div name='debug'  id='cargando'><h1>Cargando...</h1></div>
	<div name='debug'  id='debug'></div>
</body>
</html>
";


$mi=str_replace("_:::SESSION:::_",$nombreSession,$mi);
$mi=str_replace("_:::tituloFormulario:::_",$tituloFormulario,$mi);

//echo"<textarea cols='200' rows='20'>$mi</textarea><br> ";
//echo"<textarea cols='200' rows='20'>$scriptReceptorFormularioPHP</textarea><br> ";
//echo"<textarea cols='200' rows='20'>$GenerarJavaScript</textarea><br> ";


/*Crea la estructura de de directorios para guardar el formulario y postertiormente comprimir la ruta completa*/
	@mkdir ("$nombreCarpeta" ,0777,true);
	@mkdir ("$nombreCarpeta/lib/php/" ,0777,true);
	@mkdir ("$nombreCarpeta/lib/java/" ,0777,true);
/*Crea la estructura de de directorios para guardar el formulario y postertiormente comprimir la ruta completa*/

/*Escribe el formulario en formato html*/
	$fp=fopen ("$nombreCarpeta/$nombreFormulario.php", "a+");
	fwrite($fp, $mi);
	fclose($fp);
/*Escribe el formulario en formato html*/

/*Escribe el receptor del formulario para registrarlo en la base de datos*/
	
	$fp=fopen ("$nombreCarpeta/lib/php/".$nombreFormulario."Mysql.php", "a+");
	fwrite($fp, $scriptReceptorFormularioPHP);
	fclose($fp);
	
/*Escribe el receptor del formulario para registrarlo en la base de datos*/

/*Escribe el validador del formulario para registrarlo en la base de datos*/
	$fp=fopen ("$nombreCarpeta/lib/java/validarFormulario_".$nombreFormulario.".js", "a+");
	fwrite($fp, $GenerarJavaScript);
	fclose($fp);
/*Escribe el validador del formulario para registrarlo en la base de datos*/
	
/*Escribe el codigo de creacion de tabla*/
	$fp=fopen ("$nombreCarpeta/$nombreFormulario.sql", "a+");
	fwrite($fp, $GenerarMYSQL);
	fclose($fp);
/*Escribe el codigo de creacion de tabla*/





$zip=new ZipArchive ();
$zipSalida=$nombreFormulario.".zip";

if ($zip->open( $zipSalida, ZIPARCHIVE::CREATE)===true)
		{
			$zip->addFile ("$nombreCarpeta/$nombreFormulario.php");
			$zip->addFile ("$nombreCarpeta/lib/php/".$nombreFormulario."Mysql.php");
			$zip->addFile ("$nombreCarpeta/lib/java/validarFormulario_".$nombreFormulario.".js");
			$zip->addFile ("$nombreCarpeta/$nombreFormulario.sql");
			$zip->close();
			//echo "Comprimido";
		}
		
		else{echo "Error al crear el archivo ZIP";exit;}

}



unlink("$nombreCarpeta/$nombreFormulario.php");
unlink("$nombreCarpeta/lib/php/".$nombreFormulario."Mysql.php");
unlink("$nombreCarpeta/lib/java/validarFormulario_".$nombreFormulario.".js");
unlink("$nombreCarpeta/$nombreFormulario.sql");


rmdir ("$nombreCarpeta/lib/php");
rmdir ("$nombreCarpeta/lib/java");
rmdir ("$nombreCarpeta/lib");
rmdir ("$nombreCarpeta");


///Then download the zipped file.
header('Content-Type: application/zip');
header('Content-disposition: attachment; filename='.$zipSalida);
header('Content-Length: ' . filesize($zipSalida));
readfile($zipSalida);



print<<<eof
<!-- variable cabecera -->
	$VAR_HEAD
<!-- variable cabecera -->

<!-- variable menu -->
$VAR_MENU
<!-- variable menu -->

eof;




?>