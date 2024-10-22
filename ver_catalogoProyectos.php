
<?php
session_name("REQUIS2");
session_start();
/*Requisito para validar sesion */
include("../../lib/php/variablesEntorno.php");
include("../../lib/php/verificarSesion.php");
include("../../lib/php/conexionMySQL.php");
/*Requisito para validar sesion */
include("../../lib/php/datosEnLaSesion.php");
include("../../lib/php/eliminarInyecciones.php");

$verificarSesion=verificarSesion();
if ($verificarSesion!="SI"){echo "error de sesi&oacute;n ";exit;}
?><!DOCTYPE html>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<title>_:::tituloFormulario:::_</title>

	<!-- Librerias de terceros -->
			<!-- amp -->
				<link href="../../../lib/amp/formularios.css" rel="stylesheet">
				<script async src="https://cdn.ampproject.org/v0.js"></script>
				<script async custom-element="amp-sidebar" src="https://cdn.ampproject.org/v0/amp-sidebar-0.1.js"></script>
				<script async custom-element="amp-fit-text" src="https://cdn.ampproject.org/v0/amp-fit-text-0.1.js"></script>
			<!-- amp -->
		
			<!-- jQuery -->
				<script type="text/javascript" src="http://code.jquery.com/jquery-1.9.1.min.js"></script>
				<!-- librerias jqueryUI -->
					<link href="../../../lib/skin/jquery-ui-1.9.2.custom.min.css" rel="stylesheet">
					<link href="../../../lib/skin/jquery-ui-1.9.2.custom.css" rel="stylesheet">
					<script src="../../../lib/jquery/js/jquery-ui-1.9.2.custom.js"></script>
				<!-- librerias jqueryUI -->
			<!-- jQuery -->

			
			<!-- Bootstrap -->
				<meta name="viewport" content="width=device-width, initial-scale=1.0">
				<link href="../../../lib/bootstrap/css/bootstrap.min.css" rel="stylesheet">
				<link href="../../../lib/bootstrap/css/bootstrap-responsive.css" rel="stylesheet">
				<!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
				<!-- WARNING: Respond.js doesn"t work if you view the page via file:// -->
				<!--[if lt IE 9]>
				<script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
				<script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
				<![endif]-->
			<!-- Bootstrap -->


		<!-- HOJAS DE ESTILO Y SKIN jqueryUi -->
				<link href="../../../lib/skinLX/jquery-ui.css" rel="stylesheet">
				<script src="../../../lib/jquery/js/jquery-2.0.2.js"></script>
				<script src="../../../lib/jquery/js/jquery-ui-1.9.2.custom.min.js"></script>
				<script src="../../../lib/jquery/js/jquery-ui-1.9.2.custom.js"></script>
		<!-- HOJAS DE ESTILO Y SKIN jqueryUi -->
	<!-- Librerias de terceros -->
	
	
		<!-- hojas de estilo y visuales -->
				<link rel="stylesheet" href="../../../lib/fonts/icons.css">
				<link href="../../../lib/skinLX/estilo.css" rel="stylesheet">
				<link href="../../../lib/skinLX/animaciones.css" rel="stylesheet">
				<link href="../../../lib/skinLX/mainLX.css" rel="stylesheet">
				<link href="../../../lib/skinLX/hintLX.css" rel="stylesheet">
		<!-- hojas de estilo y visuales -->
		
		<!-- FUNCIONES BASICAS QUE REQUIEREN DE LA LIBRERIA jquery -->
				<script src="../../../lib/java/funcionAjax.js"></script>
				<script src="../../../lib/java/funcionesBasicas.js"></script>
		<!-- FUNCIONES BASICAS QUE REQUIEREN DE LA LIBRERIA jquery -->
		




<?php
$conexionMySQL=conexionMySQL();
$nombreTabla="catalogoProyectos";
$comando = "SELECT nombreProyecto,descripcion,tipo,idCatalogoEstatusProyectos,comentariosSistema,id FROM $nombreTabla";
$consulta = mysqli_query($conexionMySQL,$comando) or die(mysqli_error($conexionMySQL));
$totalLineas = mysqli_num_rows($consulta);


if ($totalLineas> 0) {
		
print<<<eof

	</head>

	<body>
	<section class='content content-width' id='contenido' style='display:none;'>
	<div class='titulos'>
		<center>
			<h1>Mis proyectos temporales</h1>
			<legend class='legends'>DESCRIPCIÓN</legend>
		</center>
	</div>
	
	 	<div class='table-responsive'><table class='table content content-width'><tr><th style='background-color:#353535; color:#ffffff;padding:12pt;'></th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>nombreProyecto</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>descripcion</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>tipo</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>idCatalogoEstatusProyectos</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>comentariosSistema</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>id</th></tr>
eof;
		
	$i=0;
	$color=0;
					
	while ($columnas = mysqli_fetch_assoc($consulta)) {
			$nombreProyecto=$columnas["nombreProyecto"];
$descripcion=$columnas["descripcion"];
$tipo=$columnas["tipo"];
$idCatalogoEstatusProyectos=$columnas["idCatalogoEstatusProyectos"];
$comentariosSistema=$columnas["comentariosSistema"];
$id=$columnas["id"];

			echo"<tr class='divs'><td>$i</td><td  align='center'>$nombreProyecto</td><td  align='center'>$descripcion</td><td  align='center'>$tipo</td><td  align='center'>$idCatalogoEstatusProyectos</td><td  align='center'>$comentariosSistema</td><td  align='center'>$id</td><tr>";
	}
		
	echo "</table>
	
	</section>
	<script>$( document ).ready(function() {ocultarMe('cargando');desvanecerAparecer('contenido')});	</script>
	<div name='divResultado'  id='divResultado' style='display:block;'></div>
	<div name='debug'  id='cargando'><h1>Cargando...</h1></div>
	<div name='debug'  id='debug'></div>
	</body>
	</html>";
}
			
			
	else{
print<<<eof
		<?php
session_name("REQUIS2");
session_start();
/*Requisito para validar sesion */
include("../../lib/php/variablesEntorno.php");
include("../../lib/php/verificarSesion.php");
include("../../lib/php/conexionMySQL.php");
/*Requisito para validar sesion */
include("../../lib/php/datosEnLaSesion.php");
include("../../lib/php/eliminarInyecciones.php");

$verificarSesion=verificarSesion();
if ($verificarSesion!="SI"){echo "error de sesi&oacute;n ";exit;}
?><!DOCTYPE html>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<title>_:::tituloFormulario:::_</title>

	<!-- Librerias de terceros -->
			<!-- amp -->
				<link href="../../../lib/amp/formularios.css" rel="stylesheet">
				<script async src="https://cdn.ampproject.org/v0.js"></script>
				<script async custom-element="amp-sidebar" src="https://cdn.ampproject.org/v0/amp-sidebar-0.1.js"></script>
				<script async custom-element="amp-fit-text" src="https://cdn.ampproject.org/v0/amp-fit-text-0.1.js"></script>
			<!-- amp -->
		
			<!-- jQuery -->
				<script type="text/javascript" src="http://code.jquery.com/jquery-1.9.1.min.js"></script>
				<!-- librerias jqueryUI -->
					<link href="../../../lib/skin/jquery-ui-1.9.2.custom.min.css" rel="stylesheet">
					<link href="../../../lib/skin/jquery-ui-1.9.2.custom.css" rel="stylesheet">
					<script src="../../../lib/jquery/js/jquery-ui-1.9.2.custom.js"></script>
				<!-- librerias jqueryUI -->
			<!-- jQuery -->

			
			<!-- Bootstrap -->
				<meta name="viewport" content="width=device-width, initial-scale=1.0">
				<link href="../../../lib/bootstrap/css/bootstrap.min.css" rel="stylesheet">
				<link href="../../../lib/bootstrap/css/bootstrap-responsive.css" rel="stylesheet">
				<!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
				<!-- WARNING: Respond.js doesn"t work if you view the page via file:// -->
				<!--[if lt IE 9]>
				<script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
				<script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
				<![endif]-->
			<!-- Bootstrap -->


		<!-- HOJAS DE ESTILO Y SKIN jqueryUi -->
				<link href="../../../lib/skinLX/jquery-ui.css" rel="stylesheet">
				<script src="../../../lib/jquery/js/jquery-2.0.2.js"></script>
				<script src="../../../lib/jquery/js/jquery-ui-1.9.2.custom.min.js"></script>
				<script src="../../../lib/jquery/js/jquery-ui-1.9.2.custom.js"></script>
		<!-- HOJAS DE ESTILO Y SKIN jqueryUi -->
	<!-- Librerias de terceros -->
	
	
		<!-- hojas de estilo y visuales -->
				<link rel="stylesheet" href="../../../lib/fonts/icons.css">
				<link href="../../../lib/skinLX/estilo.css" rel="stylesheet">
				<link href="../../../lib/skinLX/animaciones.css" rel="stylesheet">
				<link href="../../../lib/skinLX/mainLX.css" rel="stylesheet">
				<link href="../../../lib/skinLX/hintLX.css" rel="stylesheet">
		<!-- hojas de estilo y visuales -->
		
		<!-- FUNCIONES BASICAS QUE REQUIEREN DE LA LIBRERIA jquery -->
				<script src="../../../lib/java/funcionAjax.js"></script>
				<script src="../../../lib/java/funcionesBasicas.js"></script>
		<!-- FUNCIONES BASICAS QUE REQUIEREN DE LA LIBRERIA jquery -->
		



		</head>
		<body>
		<center><h1>No contiene registros</h1></center>
		<hr>
eof;
		}
				
?>

<?php
session_name("REQUIS2");
session_start();
/*Requisito para validar sesion */
include("../../lib/php/variablesEntorno.php");
include("../../lib/php/verificarSesion.php");
include("../../lib/php/conexionMySQL.php");
/*Requisito para validar sesion */
include("../../lib/php/datosEnLaSesion.php");
include("../../lib/php/eliminarInyecciones.php");

$verificarSesion=verificarSesion();
if ($verificarSesion!="SI"){echo "error de sesi&oacute;n ";exit;}
?><!DOCTYPE html>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<title>_:::tituloFormulario:::_</title>

	<!-- Librerias de terceros -->
			<!-- amp -->
				<link href="../../../lib/amp/formularios.css" rel="stylesheet">
				<script async src="https://cdn.ampproject.org/v0.js"></script>
				<script async custom-element="amp-sidebar" src="https://cdn.ampproject.org/v0/amp-sidebar-0.1.js"></script>
				<script async custom-element="amp-fit-text" src="https://cdn.ampproject.org/v0/amp-fit-text-0.1.js"></script>
			<!-- amp -->
		
			<!-- jQuery -->
				<script type="text/javascript" src="http://code.jquery.com/jquery-1.9.1.min.js"></script>
				<!-- librerias jqueryUI -->
					<link href="../../../lib/skin/jquery-ui-1.9.2.custom.min.css" rel="stylesheet">
					<link href="../../../lib/skin/jquery-ui-1.9.2.custom.css" rel="stylesheet">
					<script src="../../../lib/jquery/js/jquery-ui-1.9.2.custom.js"></script>
				<!-- librerias jqueryUI -->
			<!-- jQuery -->

			
			<!-- Bootstrap -->
				<meta name="viewport" content="width=device-width, initial-scale=1.0">
				<link href="../../../lib/bootstrap/css/bootstrap.min.css" rel="stylesheet">
				<link href="../../../lib/bootstrap/css/bootstrap-responsive.css" rel="stylesheet">
				<!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
				<!-- WARNING: Respond.js doesn"t work if you view the page via file:// -->
				<!--[if lt IE 9]>
				<script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
				<script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
				<![endif]-->
			<!-- Bootstrap -->


		<!-- HOJAS DE ESTILO Y SKIN jqueryUi -->
				<link href="../../../lib/skinLX/jquery-ui.css" rel="stylesheet">
				<script src="../../../lib/jquery/js/jquery-2.0.2.js"></script>
				<script src="../../../lib/jquery/js/jquery-ui-1.9.2.custom.min.js"></script>
				<script src="../../../lib/jquery/js/jquery-ui-1.9.2.custom.js"></script>
		<!-- HOJAS DE ESTILO Y SKIN jqueryUi -->
	<!-- Librerias de terceros -->
	
	
		<!-- hojas de estilo y visuales -->
				<link rel="stylesheet" href="../../../lib/fonts/icons.css">
				<link href="../../../lib/skinLX/estilo.css" rel="stylesheet">
				<link href="../../../lib/skinLX/animaciones.css" rel="stylesheet">
				<link href="../../../lib/skinLX/mainLX.css" rel="stylesheet">
				<link href="../../../lib/skinLX/hintLX.css" rel="stylesheet">
		<!-- hojas de estilo y visuales -->
		
		<!-- FUNCIONES BASICAS QUE REQUIEREN DE LA LIBRERIA jquery -->
				<script src="../../../lib/java/funcionAjax.js"></script>
				<script src="../../../lib/java/funcionesBasicas.js"></script>
		<!-- FUNCIONES BASICAS QUE REQUIEREN DE LA LIBRERIA jquery -->
		




<?php
$conexionMySQL=conexionMySQL();
$nombreTabla="catalogoProyectos";
$comando = "SELECT nombreProyecto,descripcion,tipo,idCatalogoEstatusProyectos,comentariosSistema,id FROM $nombreTabla";
$consulta = mysqli_query($conexionMySQL,$comando) or die(mysqli_error($conexionMySQL));
$totalLineas = mysqli_num_rows($consulta);


if ($totalLineas> 0) {
		
print<<<eof

	</head>

	<body>
	<section class='content content-width' id='contenido' style='display:none;'>
	<div class='titulos'>
		<center>
			<h1>Mis proyectos temporales</h1>
			<legend class='legends'>DESCRIPCIÓN</legend>
		</center>
	</div>
	
	 	<div class='table-responsive'><table class='table content content-width'><tr><th style='background-color:#353535; color:#ffffff;padding:12pt;'></th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>nombreProyecto</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>descripcion</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>tipo</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>idCatalogoEstatusProyectos</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>comentariosSistema</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>id</th></tr>
eof;
		
	$i=0;
	$color=0;
					
	while ($columnas = mysqli_fetch_assoc($consulta)) {
			$nombreProyecto=$columnas["nombreProyecto"];
$descripcion=$columnas["descripcion"];
$tipo=$columnas["tipo"];
$idCatalogoEstatusProyectos=$columnas["idCatalogoEstatusProyectos"];
$comentariosSistema=$columnas["comentariosSistema"];
$id=$columnas["id"];

			echo"<tr class='divs'><td>$i</td><td  align='center'>$nombreProyecto</td><td  align='center'>$descripcion</td><td  align='center'>$tipo</td><td  align='center'>$idCatalogoEstatusProyectos</td><td  align='center'>$comentariosSistema</td><td  align='center'>$id</td><tr>";
	}
		
	echo "</table>
	
	</section>
	<script>$( document ).ready(function() {ocultarMe('cargando');desvanecerAparecer('contenido')});	</script>
	<div name='divResultado'  id='divResultado' style='display:block;'></div>
	<div name='debug'  id='cargando'><h1>Cargando...</h1></div>
	<div name='debug'  id='debug'></div>
	</body>
	</html>";
}
			
			
	else{
print<<<eof
		<?php
session_name("REQUIS2");
session_start();
/*Requisito para validar sesion */
include("../../lib/php/variablesEntorno.php");
include("../../lib/php/verificarSesion.php");
include("../../lib/php/conexionMySQL.php");
/*Requisito para validar sesion */
include("../../lib/php/datosEnLaSesion.php");
include("../../lib/php/eliminarInyecciones.php");

$verificarSesion=verificarSesion();
if ($verificarSesion!="SI"){echo "error de sesi&oacute;n ";exit;}
?><!DOCTYPE html>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<title>_:::tituloFormulario:::_</title>

	<!-- Librerias de terceros -->
			<!-- amp -->
				<link href="../../../lib/amp/formularios.css" rel="stylesheet">
				<script async src="https://cdn.ampproject.org/v0.js"></script>
				<script async custom-element="amp-sidebar" src="https://cdn.ampproject.org/v0/amp-sidebar-0.1.js"></script>
				<script async custom-element="amp-fit-text" src="https://cdn.ampproject.org/v0/amp-fit-text-0.1.js"></script>
			<!-- amp -->
		
			<!-- jQuery -->
				<script type="text/javascript" src="http://code.jquery.com/jquery-1.9.1.min.js"></script>
				<!-- librerias jqueryUI -->
					<link href="../../../lib/skin/jquery-ui-1.9.2.custom.min.css" rel="stylesheet">
					<link href="../../../lib/skin/jquery-ui-1.9.2.custom.css" rel="stylesheet">
					<script src="../../../lib/jquery/js/jquery-ui-1.9.2.custom.js"></script>
				<!-- librerias jqueryUI -->
			<!-- jQuery -->

			
			<!-- Bootstrap -->
				<meta name="viewport" content="width=device-width, initial-scale=1.0">
				<link href="../../../lib/bootstrap/css/bootstrap.min.css" rel="stylesheet">
				<link href="../../../lib/bootstrap/css/bootstrap-responsive.css" rel="stylesheet">
				<!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
				<!-- WARNING: Respond.js doesn"t work if you view the page via file:// -->
				<!--[if lt IE 9]>
				<script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
				<script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
				<![endif]-->
			<!-- Bootstrap -->


		<!-- HOJAS DE ESTILO Y SKIN jqueryUi -->
				<link href="../../../lib/skinLX/jquery-ui.css" rel="stylesheet">
				<script src="../../../lib/jquery/js/jquery-2.0.2.js"></script>
				<script src="../../../lib/jquery/js/jquery-ui-1.9.2.custom.min.js"></script>
				<script src="../../../lib/jquery/js/jquery-ui-1.9.2.custom.js"></script>
		<!-- HOJAS DE ESTILO Y SKIN jqueryUi -->
	<!-- Librerias de terceros -->
	
	
		<!-- hojas de estilo y visuales -->
				<link rel="stylesheet" href="../../../lib/fonts/icons.css">
				<link href="../../../lib/skinLX/estilo.css" rel="stylesheet">
				<link href="../../../lib/skinLX/animaciones.css" rel="stylesheet">
				<link href="../../../lib/skinLX/mainLX.css" rel="stylesheet">
				<link href="../../../lib/skinLX/hintLX.css" rel="stylesheet">
		<!-- hojas de estilo y visuales -->
		
		<!-- FUNCIONES BASICAS QUE REQUIEREN DE LA LIBRERIA jquery -->
				<script src="../../../lib/java/funcionAjax.js"></script>
				<script src="../../../lib/java/funcionesBasicas.js"></script>
		<!-- FUNCIONES BASICAS QUE REQUIEREN DE LA LIBRERIA jquery -->
		



		</head>
		<body>
		<center><h1>No contiene registros</h1></center>
		<hr>
eof;
		}
				
?>
