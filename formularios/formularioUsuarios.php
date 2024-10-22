<?php
session_name("$nombreAplicacion");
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
	<title>Registro de usuarios</title>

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
		




<!-- SCRIPT DE VALIDACIONES -->
	<script src="lib/java/validarFormulario_formularioUsuarios.js"></script>
<!-- SCRIPT DE VALIDACIONES -->

<script>
function cambiarClase(nombreElemento,nombreClase){_(nombreElemento).className=nombreClase;return false;}
</script>
</head>

<body>
	<section class='content content-width' style="display:none;" id="contenido">
		<div class='titulos'  id='nombreFormularioContenedor'>Registro de usuarios</div>
			<legend class='legends'>Ingrese los valores solicitados</legend>
			<div class='features'>
			<form action='#'  name='formulario' id='formulario'   method='POST' onSubmit='return false;' enctype='multipart/form-data'>
		<div class='feature'>
				<div class='span7' style='text-align:left;' >
					<fieldset>
						<label for='nombre'>nombre</label>
						<input type='text' name='nombre' id='nombre'  onKeypress='eliminarInyeccionesJava(this)' onKeyUp='eliminarInyeccionesJava(this)' onFocus=" cambiarClase(this.id,'color1 form-control'); " required value='' autocomplete='off' placeholder ='nombre'  class='form-control'>
					</fieldset>
			</div>
		</div>
		
		<div class='feature'>
				<div class='span7' style='text-align:left;' >
					<fieldset>
						<label for='edad'>edad</label>
						<input type='text' name='edad' id='edad'  onKeypress='eliminarInyeccionesJava(this)' onKeyUp='eliminarInyeccionesJava(this)' onFocus=" cambiarClase(this.id,'color1 form-control'); " required value='' autocomplete='off' placeholder ='edad'  class='form-control'>
					</fieldset>
			</div>
		</div>
		
		<div class='feature'>
				<div class='span7' style='text-align:left;' >
					<fieldset>
						<label for='curp'>curp</label>
						<input type='text' name='curp' id='curp'  onKeypress='eliminarInyeccionesJava(this)' onKeyUp='eliminarInyeccionesJava(this)' onFocus=" cambiarClase(this.id,'color1 form-control'); " required value='' autocomplete='off' placeholder ='curp'  class='form-control'>
					</fieldset>
			</div>
		</div>
		
		<div class='feature'>
				<div class='span7' style='text-align:left;' >
					<fieldset>
						<label for='sexo'>sexo</label>
						<input type='text' name='sexo' id='sexo'  onKeypress='eliminarInyeccionesJava(this)' onKeyUp='eliminarInyeccionesJava(this)' onFocus=" cambiarClase(this.id,'color1 form-control'); " required value='' autocomplete='off' placeholder ='sexo'  class='form-control'>
					</fieldset>
			</div>
		</div>
		
		<div class='feature'>
				<div class='span7' style='text-align:left;' >
					<fieldset>
						<label for='email'>email</label>
						<input type='text' name='email' id='email'  onKeypress='eliminarInyeccionesJava(this)' onKeyUp='eliminarInyeccionesJava(this)' onFocus=" cambiarClase(this.id,'color1 form-control'); " required value='' autocomplete='off' placeholder ='email'  class='form-control'>
					</fieldset>
			</div>
		</div>
		
		<div class='feature'>
				<div class='span7' style='text-align:left;' >
					<fieldset>
						<label for='distancia'>distancia</label>
						<input type='text' name='distancia' id='distancia'  onKeypress='eliminarInyeccionesJava(this)' onKeyUp='eliminarInyeccionesJava(this)' onFocus=" cambiarClase(this.id,'color1 form-control'); " required value='' autocomplete='off' placeholder ='distancia'  class='form-control'>
					</fieldset>
			</div>
		</div>
		
		<div class='feature'>
				<div class='span7' style='text-align:left;' >
					<fieldset>
						<label for='discapacidad'>discapacidad</label>
						<input type='text' name='discapacidad' id='discapacidad'  onKeypress='eliminarInyeccionesJava(this)' onKeyUp='eliminarInyeccionesJava(this)' onFocus=" cambiarClase(this.id,'color1 form-control'); " required value='' autocomplete='off' placeholder ='discapacidad'  class='form-control'>
					</fieldset>
			</div>
		</div>
		
		<div class='feature'>
				<div class='span7' style='text-align:left;' >
					<fieldset>
						<label for='fecha'>fecha</label>
						<input type='text' name='fecha' id='fecha'  onKeypress='eliminarInyeccionesJava(this)' onKeyUp='eliminarInyeccionesJava(this)' onFocus=" cambiarClase(this.id,'color1 form-control'); " required value='' autocomplete='off' placeholder ='fecha'  class='form-control'>
					</fieldset>
			</div>
		</div>
				
				</form>
			</div> <!-- FEATURES -->

		<div class='span10'>
				<br><br>
			 <span class='comoLink botonSubmit' onClick='validarFormulario_formularioUsuarios();'>Validar</span>
		</div>
	
	</section><!-- contenedor -->
	
	<script>$( document ).ready(function() {ocultarMe('cargando');desvanecerAparecer('contenido')});	</script>
	<div name='divResultado'  id='divResultado' style='display:block;'></div>
	<div name='debug'  id='cargando'><h1>Cargando...</h1></div>
	<div name='debug'  id='debug'></div>
</body>
</html>
