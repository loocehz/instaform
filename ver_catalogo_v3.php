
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
$nombreTabla="catalogo_v3";
$comando = "SELECT id,noInventarioAnterior,idCatalogoEstadoEncontrado,idPartidaConac,idClasificacion,descripcion,marca,modelo,numeroSerie,fechaCompra,fechaAlta,anoAdquisicion,idFactura,idProveedor,costo,resguardante,idArea,idPersonaAsignada,observaciones,idRegistro,idEstadoFisico,idResguardableInventariable FROM $nombreTabla";
$consulta = mysqli_query($conexionMySQL,$comando) or die(mysqli_error($conexionMySQL));
$totalLineas = mysqli_num_rows($consulta);


if ($totalLineas> 0) {
		
print<<<eof

	</head>

	<body>
	<section class='content content-width' id='contenido' style='display:none;'>
	<div class='titulos'>
		<center>
			<h1>lista</h1>
			<legend class='legends'>DESCRIPCIÓN</legend>
		</center>
	</div>
	
	 	<div class='table-responsive'><table class='table content content-width'><tr><th style='background-color:#353535; color:#ffffff;padding:12pt;'></th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>id</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>noInventarioAnterior</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>idCatalogoEstadoEncontrado</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>idPartidaConac</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>idClasificacion</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>descripcion</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>marca</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>modelo</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>numeroSerie</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>fechaCompra</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>fechaAlta</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>anoAdquisicion</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>idFactura</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>idProveedor</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>costo</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>resguardante</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>idArea</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>idPersonaAsignada</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>observaciones</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>idRegistro</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>idEstadoFisico</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>idResguardableInventariable</th></tr>
eof;
		
	$i=0;
	$color=0;
					
	while ($columnas = mysqli_fetch_assoc($consulta)) {
			$id=$columnas["id"];
$noInventarioAnterior=$columnas["noInventarioAnterior"];
$idCatalogoEstadoEncontrado=$columnas["idCatalogoEstadoEncontrado"];
$idPartidaConac=$columnas["idPartidaConac"];
$idClasificacion=$columnas["idClasificacion"];
$descripcion=$columnas["descripcion"];
$marca=$columnas["marca"];
$modelo=$columnas["modelo"];
$numeroSerie=$columnas["numeroSerie"];
$fechaCompra=$columnas["fechaCompra"];
$fechaAlta=$columnas["fechaAlta"];
$anoAdquisicion=$columnas["anoAdquisicion"];
$idFactura=$columnas["idFactura"];
$idProveedor=$columnas["idProveedor"];
$costo=$columnas["costo"];
$resguardante=$columnas["resguardante"];
$idArea=$columnas["idArea"];
$idPersonaAsignada=$columnas["idPersonaAsignada"];
$observaciones=$columnas["observaciones"];
$idRegistro=$columnas["idRegistro"];
$idEstadoFisico=$columnas["idEstadoFisico"];
$idResguardableInventariable=$columnas["idResguardableInventariable"];

			echo"<tr class='divs'><td>$i</td><td  align='center'>$id</td><td  align='center'>$noInventarioAnterior</td><td  align='center'>$idCatalogoEstadoEncontrado</td><td  align='center'>$idPartidaConac</td><td  align='center'>$idClasificacion</td><td  align='center'>$descripcion</td><td  align='center'>$marca</td><td  align='center'>$modelo</td><td  align='center'>$numeroSerie</td><td  align='center'>$fechaCompra</td><td  align='center'>$fechaAlta</td><td  align='center'>$anoAdquisicion</td><td  align='center'>$idFactura</td><td  align='center'>$idProveedor</td><td  align='center'>$costo</td><td  align='center'>$resguardante</td><td  align='center'>$idArea</td><td  align='center'>$idPersonaAsignada</td><td  align='center'>$observaciones</td><td  align='center'>$idRegistro</td><td  align='center'>$idEstadoFisico</td><td  align='center'>$idResguardableInventariable</td><tr>";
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
include("../../lib/php/codificarV4.php");
include("../../lib/php/decodificarV4.php");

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
				<link href="../../lib/amp/formularios.css" rel="stylesheet">
				<script async src="https://cdn.ampproject.org/v0.js"></script>
				<script async custom-element="amp-sidebar" src="https://cdn.ampproject.org/v0/amp-sidebar-0.1.js"></script>
				<script async custom-element="amp-fit-text" src="https://cdn.ampproject.org/v0/amp-fit-text-0.1.js"></script>
			<!-- amp -->
		
			<!-- jQuery -->
				<script type="text/javascript" src="http://code.jquery.com/jquery-1.9.1.min.js"></script>
				<!-- librerias jqueryUI -->
					<link href="../../lib/skin/jquery-ui-1.9.2.custom.min.css" rel="stylesheet">
					<link href="../../lib/skin/jquery-ui-1.9.2.custom.css" rel="stylesheet">
					<script src="../../lib/jquery/js/jquery-ui-1.9.2.custom.js"></script>
				<!-- librerias jqueryUI -->
			<!-- jQuery -->

			
			<!-- Bootstrap -->
				<meta name="viewport" content="width=device-width, initial-scale=1.0">
				<link href="../../lib/bootstrap/css/bootstrap.min.css" rel="stylesheet">
				<link href="../../lib/bootstrap/css/bootstrap-responsive.css" rel="stylesheet">
				<!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
				<!-- WARNING: Respond.js doesn"t work if you view the page via file:// -->
				<!--[if lt IE 9]>
				<script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
				<script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
				<![endif]-->
			<!-- Bootstrap -->


		<!-- HOJAS DE ESTILO Y SKIN jqueryUi -->
				<link href="../../lib/skinLX/jquery-ui.css" rel="stylesheet">
				<script src="../../lib/jquery/js/jquery-2.0.2.js"></script>
				<script src="../../lib/jquery/js/jquery-ui-1.9.2.custom.min.js"></script>
				<script src="../../lib/jquery/js/jquery-ui-1.9.2.custom.js"></script>
		<!-- HOJAS DE ESTILO Y SKIN jqueryUi -->
	<!-- Librerias de terceros -->
	
	
		<!-- hojas de estilo y visuales -->
				<link rel="stylesheet" href="lib/fonts/icons.css">
				<link href="../../lib/skinLX/estilo.css" rel="stylesheet">
				<link href="../../lib/skinLX/animaciones.css" rel="stylesheet">
				<link href="../../lib/skinLX/mainLX.css" rel="stylesheet">
				<link href="../../lib/skinLX/hintLX.css" rel="stylesheet">
		<!-- hojas de estilo y visuales -->
		
		<!-- FUNCIONES BASICAS QUE REQUIEREN DE LA LIBRERIA jquery -->
				<script src="../../lib/java/funcionAjax.js"></script>
				<script src="../../lib/java/funcionesBasicas.js"></script>
		<!-- FUNCIONES BASICAS QUE REQUIEREN DE LA LIBRERIA jquery -->
		






<?php
$conexionMySQL=conexionMySQL();
$nombreTabla="catalogo_v3";
$comando = "SELECT id,id,numInvSCG,idCatalogoEstadoEncontrado,idClasificacionConac,idClasificacion,descripcion,marca,modelo,numeroSerie,fechaCompra,fechaAlta,anoAdquisicion,idFactura,idProveedor,costo,idArea,idPersonaAsignada,idRegistro,idEstadoFisico,idResguardableInventariable,comentariosSistema,enable FROM $nombreTabla";
$consulta = mysqli_query($conexionMySQL,$comando) or die(mysqli_error($conexionMySQL));
$totalLineas = mysqli_num_rows($consulta);


if ($totalLineas> 0) {
		
print<<<eof

	<!-- SCRIPT LINEA EDITABLE -->
	<script>
	/*LEER VALORES GUARDADOS PREVIAMENTE*/	
	function modificarFormulario_modificar_etiqueta(idTabla){
		var ajax=funcionAjax();
		bandera=0;
		_('idTabla').value=idTabla;

	/* VALIDACIONES */
		if (idTabla==''){bandera=1; return false;}
	/* VALIDACIONES */
	
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
		if (bandera==1){alert('proporcione el Identificador ');return false;}
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
	
	
		ajax.open('POST', 'lib/php/modificar_etiquetaMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_modificar_etiqueta= JSON.parse(ajax.responseText);
															_('mensajesRetorno').innerHTML=ajax.responseText;
															
															_('id_valor_original').value=respuesta_modificar_etiqueta.id;
															_('numInvSCG_valor_original').value=respuesta_modificar_etiqueta.numInvSCG;
															_('idCatalogoEstadoEncontrado_valor_original').value=respuesta_modificar_etiqueta.idCatalogoEstadoEncontrado;
															_('idClasificacionConac_valor_original').value=respuesta_modificar_etiqueta.idClasificacionConac;
															_('idClasificacion_valor_original').value=respuesta_modificar_etiqueta.idClasificacion;
															_('descripcion_valor_original').value=respuesta_modificar_etiqueta.descripcion;
															_('marca_valor_original').value=respuesta_modificar_etiqueta.marca;
															_('modelo_valor_original').value=respuesta_modificar_etiqueta.modelo;
															_('numeroSerie_valor_original').value=respuesta_modificar_etiqueta.numeroSerie;
															_('fechaCompra_valor_original').value=respuesta_modificar_etiqueta.fechaCompra;
															_('fechaAlta_valor_original').value=respuesta_modificar_etiqueta.fechaAlta;
															_('anoAdquisicion_valor_original').value=respuesta_modificar_etiqueta.anoAdquisicion;
															_('idFactura_valor_original').value=respuesta_modificar_etiqueta.idFactura;
															_('idProveedor_valor_original').value=respuesta_modificar_etiqueta.idProveedor;
															_('costo_valor_original').value=respuesta_modificar_etiqueta.costo;
															_('idArea_valor_original').value=respuesta_modificar_etiqueta.idArea;
															_('idPersonaAsignada_valor_original').value=respuesta_modificar_etiqueta.idPersonaAsignada;
															_('idRegistro_valor_original').value=respuesta_modificar_etiqueta.idRegistro;
															_('idEstadoFisico_valor_original').value=respuesta_modificar_etiqueta.idEstadoFisico;
															_('idResguardableInventariable_valor_original').value=respuesta_modificar_etiqueta.idResguardableInventariable;
															_('comentariosSistema_valor_original').value=respuesta_modificar_etiqueta.comentariosSistema;
															_('enable_valor_original').value=respuesta_modificar_etiqueta.enable;
									}
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send('idTabla= '+ idTabla+'&accion=BF2M');
	}//FIN de la funcion modificarFormulario_
	/*LEER*/
	
	
	/*ELIMINAR LINEA SELECCIONADA*/	
	function eliminarLinea_modificar_etiqueta(){
		var ajax=funcionAjax();
		bandera=0;
		
		if (! confirm('Eliminará la línea seleccionada, ¿Desea continuar? ')){return false;}
		
		idTabla=_('idTabla').value;

	/* VALIDACIONES */
		if (idTabla==''){bandera=1; return false;}
	/* VALIDACIONES */
	
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
		if (bandera==1){alert('proporcione el Identificador ');return false;}
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
	
	
		ajax.open('POST', 'lib/php/modificar_etiquetaMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_modificar_etiqueta= JSON.parse(ajax.responseText);
															
															if (respuesta_modificar_etiqueta.RESPUESTA=='BORRADO_EXITOSO'){alert('La línea se ha elimando de manera exitosa');location.reload();}
															else{alert('Error al borrar la línea');}
															
															_('mensajesRetorno').innerHTML=ajax.responseText;
									}
									else{_('mensajesRetorno').innerHTML='Cargando...';}
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send('idTabla= '+ idTabla+'&accion=0E2M');
	}//FIN de la funcion eliminarLinea_
	/*LEER*/
/*ELIMINAR LINEA SELECCIONADA*/	
	
	
/* GUARDAR CAMBIOS EN LA LINEA SELECCIONADA */
	function guardarModificarFormulario_modificar_etiqueta(){
		
		var ajax=funcionAjax();
		bandera=0;
	
	/* OBJETOS */ 
		idTabla= _('idTabla').value;
		
	/* OBJETOS */ 
				
	/* VALIDACIONES */
		if (idTabla==''){bandera=1; return false;}
	/* VALIDACIONES */
	
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
		if (bandera==1){alert('proporcione el Identificador ');return false;}
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
	
	
		ajax.open('POST', 'lib/php/modificar_etiquetaMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															//alert(ajax.responseText);
															respuesta_modificar_etiqueta= JSON.parse(ajax.responseText);
															if (respuesta_modificar_etiqueta.RESPUESTA=='MODIFICACION_EXITOSA'){alert('Cambios realizados con éxito');location.reload();}
															else{alert('NO SE REALIZO EL CAMBIO');}
															_('mensajesRetorno').innerHTML=ajax.responseText;
		
										}
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send(
				'accion=xE2M'+
				'&idTabla='+idTabla + 
					'&id_nuevoValor='+_('id_valor_original').value+
					'&numInvSCG_nuevoValor='+_('numInvSCG_valor_original').value+
					'&idCatalogoEstadoEncontrado_nuevoValor='+_('idCatalogoEstadoEncontrado_valor_original').value+
					'&idClasificacionConac_nuevoValor='+_('idClasificacionConac_valor_original').value+
					'&idClasificacion_nuevoValor='+_('idClasificacion_valor_original').value+
					'&descripcion_nuevoValor='+_('descripcion_valor_original').value+
					'&marca_nuevoValor='+_('marca_valor_original').value+
					'&modelo_nuevoValor='+_('modelo_valor_original').value+
					'&numeroSerie_nuevoValor='+_('numeroSerie_valor_original').value+
					'&fechaCompra_nuevoValor='+_('fechaCompra_valor_original').value+
					'&fechaAlta_nuevoValor='+_('fechaAlta_valor_original').value+
					'&anoAdquisicion_nuevoValor='+_('anoAdquisicion_valor_original').value+
					'&idFactura_nuevoValor='+_('idFactura_valor_original').value+
					'&idProveedor_nuevoValor='+_('idProveedor_valor_original').value+
					'&costo_nuevoValor='+_('costo_valor_original').value+
					'&idArea_nuevoValor='+_('idArea_valor_original').value+
					'&idPersonaAsignada_nuevoValor='+_('idPersonaAsignada_valor_original').value+
					'&idRegistro_nuevoValor='+_('idRegistro_valor_original').value+
					'&idEstadoFisico_nuevoValor='+_('idEstadoFisico_valor_original').value+
					'&idResguardableInventariable_nuevoValor='+_('idResguardableInventariable_valor_original').value+
					'&comentariosSistema_nuevoValor='+_('comentariosSistema_valor_original').value+
					'&enable_nuevoValor='+_('enable_valor_original').value
		);
	}
/* FIN de la funcion guardarModificarFormulario_ */

	
/* NUEVA LA LINEA  */
	function validarFormularioNuevaLinea_modificar_etiqueta(){
	var ajax=funcionAjax();
	bandera=0;

	/* OBJETOS */ 
		
 id= _('id_nuevaLinea').value;
 numInvSCG= _('numInvSCG_nuevaLinea').value;
 idCatalogoEstadoEncontrado= _('idCatalogoEstadoEncontrado_nuevaLinea').value;
 idClasificacionConac= _('idClasificacionConac_nuevaLinea').value;
 idClasificacion= _('idClasificacion_nuevaLinea').value;
 descripcion= _('descripcion_nuevaLinea').value;
 marca= _('marca_nuevaLinea').value;
 modelo= _('modelo_nuevaLinea').value;
 numeroSerie= _('numeroSerie_nuevaLinea').value;
 fechaCompra= _('fechaCompra_nuevaLinea').value;
 fechaAlta= _('fechaAlta_nuevaLinea').value;
 anoAdquisicion= _('anoAdquisicion_nuevaLinea').value;
 idFactura= _('idFactura_nuevaLinea').value;
 idProveedor= _('idProveedor_nuevaLinea').value;
 costo= _('costo_nuevaLinea').value;
 idArea= _('idArea_nuevaLinea').value;
 idPersonaAsignada= _('idPersonaAsignada_nuevaLinea').value;
 idRegistro= _('idRegistro_nuevaLinea').value;
 idEstadoFisico= _('idEstadoFisico_nuevaLinea').value;
 idResguardableInventariable= _('idResguardableInventariable_nuevaLinea').value;
 comentariosSistema= _('comentariosSistema_nuevaLinea').value;
 enable= _('enable_nuevaLinea').value;
	/* OBJETOS */ 
			
	/* VALIDACIONES */
		
 if (id==''){cambiarClase('id_nuevaLinea','color2  form-control');alert('id_nuevaLinea');bandera=1; return false;}
 if (numInvSCG==''){cambiarClase('numInvSCG_nuevaLinea','color2  form-control');alert('numInvSCG_nuevaLinea');bandera=1; return false;}
 if (idCatalogoEstadoEncontrado==''){cambiarClase('idCatalogoEstadoEncontrado_nuevaLinea','color2  form-control');alert('idCatalogoEstadoEncontrado_nuevaLinea');bandera=1; return false;}
 if (idClasificacionConac==''){cambiarClase('idClasificacionConac_nuevaLinea','color2  form-control');alert('idClasificacionConac_nuevaLinea');bandera=1; return false;}
 if (idClasificacion==''){cambiarClase('idClasificacion_nuevaLinea','color2  form-control');alert('idClasificacion_nuevaLinea');bandera=1; return false;}
 if (descripcion==''){cambiarClase('descripcion_nuevaLinea','color2  form-control');alert('descripcion_nuevaLinea');bandera=1; return false;}
 if (marca==''){cambiarClase('marca_nuevaLinea','color2  form-control');alert('marca_nuevaLinea');bandera=1; return false;}
 if (modelo==''){cambiarClase('modelo_nuevaLinea','color2  form-control');alert('modelo_nuevaLinea');bandera=1; return false;}
 if (numeroSerie==''){cambiarClase('numeroSerie_nuevaLinea','color2  form-control');alert('numeroSerie_nuevaLinea');bandera=1; return false;}
 if (fechaCompra==''){cambiarClase('fechaCompra_nuevaLinea','color2  form-control');alert('fechaCompra_nuevaLinea');bandera=1; return false;}
 if (fechaAlta==''){cambiarClase('fechaAlta_nuevaLinea','color2  form-control');alert('fechaAlta_nuevaLinea');bandera=1; return false;}
 if (anoAdquisicion==''){cambiarClase('anoAdquisicion_nuevaLinea','color2  form-control');alert('anoAdquisicion_nuevaLinea');bandera=1; return false;}
 if (idFactura==''){cambiarClase('idFactura_nuevaLinea','color2  form-control');alert('idFactura_nuevaLinea');bandera=1; return false;}
 if (idProveedor==''){cambiarClase('idProveedor_nuevaLinea','color2  form-control');alert('idProveedor_nuevaLinea');bandera=1; return false;}
 if (costo==''){cambiarClase('costo_nuevaLinea','color2  form-control');alert('costo_nuevaLinea');bandera=1; return false;}
 if (idArea==''){cambiarClase('idArea_nuevaLinea','color2  form-control');alert('idArea_nuevaLinea');bandera=1; return false;}
 if (idPersonaAsignada==''){cambiarClase('idPersonaAsignada_nuevaLinea','color2  form-control');alert('idPersonaAsignada_nuevaLinea');bandera=1; return false;}
 if (idRegistro==''){cambiarClase('idRegistro_nuevaLinea','color2  form-control');alert('idRegistro_nuevaLinea');bandera=1; return false;}
 if (idEstadoFisico==''){cambiarClase('idEstadoFisico_nuevaLinea','color2  form-control');alert('idEstadoFisico_nuevaLinea');bandera=1; return false;}
 if (idResguardableInventariable==''){cambiarClase('idResguardableInventariable_nuevaLinea','color2  form-control');alert('idResguardableInventariable_nuevaLinea');bandera=1; return false;}
 if (comentariosSistema==''){cambiarClase('comentariosSistema_nuevaLinea','color2  form-control');alert('comentariosSistema_nuevaLinea');bandera=1; return false;}
 if (enable==''){cambiarClase('enable_nuevaLinea','color2  form-control');alert('enable_nuevaLinea');bandera=1; return false;}
	/* VALIDACIONES */

	/*Verifica si algun campo de captura se encuentra vacio*/					
		if (bandera==1){alert('campos incompletos');return false;}
	/*Verifica si algun campo de captura se encuentra vacio*/					
	
		ajax.open('POST', 'lib/php/modificar_etiquetaMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_modificar_etiqueta= JSON.parse(ajax.responseText);
															if (respuesta_modificar_etiqueta.RESPUESTA=='REGISTRO_EXITOSO'){alert('El registro se realizo con éxito');location.reload();}
															_('mensajesRetorno').innerHTML=ajax.responseText;
									}	
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send(
					
 'id= '+ id +
 '&numInvSCG= '+ numInvSCG +
 '&idCatalogoEstadoEncontrado= '+ idCatalogoEstadoEncontrado +
 '&idClasificacionConac= '+ idClasificacionConac +
 '&idClasificacion= '+ idClasificacion +
 '&descripcion= '+ descripcion +
 '&marca= '+ marca +
 '&modelo= '+ modelo +
 '&numeroSerie= '+ numeroSerie +
 '&fechaCompra= '+ fechaCompra +
 '&fechaAlta= '+ fechaAlta +
 '&anoAdquisicion= '+ anoAdquisicion +
 '&idFactura= '+ idFactura +
 '&idProveedor= '+ idProveedor +
 '&costo= '+ costo +
 '&idArea= '+ idArea +
 '&idPersonaAsignada= '+ idPersonaAsignada +
 '&idRegistro= '+ idRegistro +
 '&idEstadoFisico= '+ idEstadoFisico +
 '&idResguardableInventariable= '+ idResguardableInventariable +
 '&comentariosSistema= '+ comentariosSistema +
 '&enable= '+ enable +'&accion=CF2M'
				
				);
}
/* NUEVA LA LINEA  */





	</script>
	<!-- SCRIPT LINEA EDITABLE -->
</head>

<body>
	<section class='content content-width' id='contenido' style='display:none;'>
	<div class='titulos'>
		<center>
			<h1>modificar_etiqueta</h1>
			<legend class='legends'>DESCRIPCIÓN</legend>
			<div class="comoLinkAlternativo" on="tap:formulario_nuevaLinea.toggle" style='padding:10px;width:150px;' ><span class ='icon icon-plus-circle '></span></div>
		</center>
	</div>
	
	 	<div class=' table-responsive'><table class='table content content-width'><tr><th style='background-color:#353535; color:#ffffff;padding:12pt;'></th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>id</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>numInvSCG</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>idCatalogoEstadoEncontrado</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>idClasificacionConac</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>idClasificacion</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>descripcion</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>marca</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>modelo</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>numeroSerie</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>fechaCompra</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>fechaAlta</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>anoAdquisicion</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>idFactura</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>idProveedor</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>costo</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>idArea</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>idPersonaAsignada</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>idRegistro</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>idEstadoFisico</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>idResguardableInventariable</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>comentariosSistema</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>enable</th></tr>
eof;
		
	$i=0;
	$color=0;
					
	while ($columnas = mysqli_fetch_assoc($consulta)) {
			$i++;
			
		$idTabla=$columnas['id'];
		$idTabla=codificarV4($idTabla);
	$id=$columnas["id"];
$numInvSCG=$columnas["numInvSCG"];
$idCatalogoEstadoEncontrado=$columnas["idCatalogoEstadoEncontrado"];
$idClasificacionConac=$columnas["idClasificacionConac"];
$idClasificacion=$columnas["idClasificacion"];
$descripcion=$columnas["descripcion"];
$marca=$columnas["marca"];
$modelo=$columnas["modelo"];
$numeroSerie=$columnas["numeroSerie"];
$fechaCompra=$columnas["fechaCompra"];
$fechaAlta=$columnas["fechaAlta"];
$anoAdquisicion=$columnas["anoAdquisicion"];
$idFactura=$columnas["idFactura"];
$idProveedor=$columnas["idProveedor"];
$costo=$columnas["costo"];
$idArea=$columnas["idArea"];
$idPersonaAsignada=$columnas["idPersonaAsignada"];
$idRegistro=$columnas["idRegistro"];
$idEstadoFisico=$columnas["idEstadoFisico"];
$idResguardableInventariable=$columnas["idResguardableInventariable"];
$comentariosSistema=$columnas["comentariosSistema"];
$enable=$columnas["enable"];

			echo"<tr class='divs'><td>$i <span class='icon icon-lapiz comoLink' onclick=\"modificarFormulario_modificar_etiqueta('$idTabla')\" on='tap:formulario.toggle' ></span></td><td  align='center'>$id</td><td  align='center'>$numInvSCG</td><td  align='center'>$idCatalogoEstadoEncontrado</td><td  align='center'>$idClasificacionConac</td><td  align='center'>$idClasificacion</td><td  align='center'>$descripcion</td><td  align='center'>$marca</td><td  align='center'>$modelo</td><td  align='center'>$numeroSerie</td><td  align='center'>$fechaCompra</td><td  align='center'>$fechaAlta</td><td  align='center'>$anoAdquisicion</td><td  align='center'>$idFactura</td><td  align='center'>$idProveedor</td><td  align='center'>$costo</td><td  align='center'>$idArea</td><td  align='center'>$idPersonaAsignada</td><td  align='center'>$idRegistro</td><td  align='center'>$idEstadoFisico</td><td  align='center'>$idResguardableInventariable</td><td  align='center'>$comentariosSistema</td><td  align='center'>$enable</td><tr>";
	}
		
	echo "</table></div>
	
	</section>
	<script>$( document ).ready(function() {ocultarMe('cargando');desvanecerAparecer('contenido')});	</script>
	<div name='divResultado'  id='divResultado' style='display:block;'></div>
	<div name='cargando'  id='cargando'><h1>Cargando...</h1></div>
	<div name='mensajesRetorno'  id='mensajesRetorno'></div>
	
	<!-- FORMULARIO MODIFICAR -->
		<amp-sidebar id='formulario' layout='nodisplay' side='left'>
				<section>
					<fieldset>
					<legend class='legends'><span class='icon icon-lapiz'></span> Datos a modificar  <div onclick='eliminarLinea_modificar_etiqueta();' align='right' class='comoLinkAlternativo' style=' width:40px; ' ><span class='icon icon-cross-circle '></span></div></legend>
						<input type='text' id='idTabla'>
						<div class='features'>
							
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='id_valor_original'>id</label>
				<input type='text' id='id_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='numInvSCG_valor_original'>numInvSCG</label>
				<input type='text' id='numInvSCG_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='idCatalogoEstadoEncontrado_valor_original'>idCatalogoEstadoEncontrado</label>
				<input type='text' id='idCatalogoEstadoEncontrado_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='idClasificacionConac_valor_original'>idClasificacionConac</label>
				<input type='text' id='idClasificacionConac_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='idClasificacion_valor_original'>idClasificacion</label>
				<input type='text' id='idClasificacion_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='descripcion_valor_original'>descripcion</label>
				<input type='text' id='descripcion_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='marca_valor_original'>marca</label>
				<input type='text' id='marca_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='modelo_valor_original'>modelo</label>
				<input type='text' id='modelo_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='numeroSerie_valor_original'>numeroSerie</label>
				<input type='text' id='numeroSerie_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='fechaCompra_valor_original'>fechaCompra</label>
				<input type='text' id='fechaCompra_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='fechaAlta_valor_original'>fechaAlta</label>
				<input type='text' id='fechaAlta_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='anoAdquisicion_valor_original'>anoAdquisicion</label>
				<input type='text' id='anoAdquisicion_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='idFactura_valor_original'>idFactura</label>
				<input type='text' id='idFactura_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='idProveedor_valor_original'>idProveedor</label>
				<input type='text' id='idProveedor_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='costo_valor_original'>costo</label>
				<input type='text' id='costo_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='idArea_valor_original'>idArea</label>
				<input type='text' id='idArea_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='idPersonaAsignada_valor_original'>idPersonaAsignada</label>
				<input type='text' id='idPersonaAsignada_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='idRegistro_valor_original'>idRegistro</label>
				<input type='text' id='idRegistro_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='idEstadoFisico_valor_original'>idEstadoFisico</label>
				<input type='text' id='idEstadoFisico_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='idResguardableInventariable_valor_original'>idResguardableInventariable</label>
				<input type='text' id='idResguardableInventariable_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='comentariosSistema_valor_original'>comentariosSistema</label>
				<input type='text' id='comentariosSistema_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='enable_valor_original'>enable</label>
				<input type='text' id='enable_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
							
							
							<div class='feature'>
								<div class='span7' style='text-align:left;' >
									<fieldset style='margin-top:50px; padding-right:30px;'>
										<span class='comoLink botonSubmit' onClick='guardarModificarFormulario_modificar_etiqueta();'>Guardar cambios</span>
									</fieldset>
								</div>
							</div>
						</div>
					</fieldset>
				</section>
		</amp-sidebar>
	<!-- FIN FORMULARIO MODIFICAR -->
	
	<!-- FORMULARIO NUEVA LINEA -->
		<amp-sidebar id='formulario_nuevaLinea' layout='nodisplay' side='left'>
			<section>
				<fieldset>
				<legend class='legends'><span class='icon icon-lapiz'></span></legend>
					
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='id_nuevaLinea'>id</label>
							<input type='text' id='id_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='numInvSCG_nuevaLinea'>numInvSCG</label>
							<input type='text' id='numInvSCG_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='idCatalogoEstadoEncontrado_nuevaLinea'>idCatalogoEstadoEncontrado</label>
							<input type='text' id='idCatalogoEstadoEncontrado_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='idClasificacionConac_nuevaLinea'>idClasificacionConac</label>
							<input type='text' id='idClasificacionConac_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='idClasificacion_nuevaLinea'>idClasificacion</label>
							<input type='text' id='idClasificacion_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='descripcion_nuevaLinea'>descripcion</label>
							<input type='text' id='descripcion_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='marca_nuevaLinea'>marca</label>
							<input type='text' id='marca_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='modelo_nuevaLinea'>modelo</label>
							<input type='text' id='modelo_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='numeroSerie_nuevaLinea'>numeroSerie</label>
							<input type='text' id='numeroSerie_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='fechaCompra_nuevaLinea'>fechaCompra</label>
							<input type='text' id='fechaCompra_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='fechaAlta_nuevaLinea'>fechaAlta</label>
							<input type='text' id='fechaAlta_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='anoAdquisicion_nuevaLinea'>anoAdquisicion</label>
							<input type='text' id='anoAdquisicion_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='idFactura_nuevaLinea'>idFactura</label>
							<input type='text' id='idFactura_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='idProveedor_nuevaLinea'>idProveedor</label>
							<input type='text' id='idProveedor_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='costo_nuevaLinea'>costo</label>
							<input type='text' id='costo_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='idArea_nuevaLinea'>idArea</label>
							<input type='text' id='idArea_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='idPersonaAsignada_nuevaLinea'>idPersonaAsignada</label>
							<input type='text' id='idPersonaAsignada_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='idRegistro_nuevaLinea'>idRegistro</label>
							<input type='text' id='idRegistro_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='idEstadoFisico_nuevaLinea'>idEstadoFisico</label>
							<input type='text' id='idEstadoFisico_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='idResguardableInventariable_nuevaLinea'>idResguardableInventariable</label>
							<input type='text' id='idResguardableInventariable_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='comentariosSistema_nuevaLinea'>comentariosSistema</label>
							<input type='text' id='comentariosSistema_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='enable_nuevaLinea'>enable</label>
							<input type='text' id='enable_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
					
					<div class='feature'>
						<div class='span7' style='text-align:left;' >
								<fieldset style='margin-top:50px; padding-right:30px;'>
									<span class='comoLink botonSubmit' onClick='validarFormularioNuevaLinea_modificar_etiqueta();'>Guardar nuevo registro</span>
								</fieldset>
							</div>
						</div>
					</div>
				</fieldset>
			</section>
	</amp-sidebar>
					
	<!-- FORMULARIO NUEVA LINEA -->
	
	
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
include("../../lib/php/codificarV4.php");
include("../../lib/php/decodificarV4.php");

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
				<link href="../../lib/amp/formularios.css" rel="stylesheet">
				<script async src="https://cdn.ampproject.org/v0.js"></script>
				<script async custom-element="amp-sidebar" src="https://cdn.ampproject.org/v0/amp-sidebar-0.1.js"></script>
				<script async custom-element="amp-fit-text" src="https://cdn.ampproject.org/v0/amp-fit-text-0.1.js"></script>
			<!-- amp -->
		
			<!-- jQuery -->
				<script type="text/javascript" src="http://code.jquery.com/jquery-1.9.1.min.js"></script>
				<!-- librerias jqueryUI -->
					<link href="../../lib/skin/jquery-ui-1.9.2.custom.min.css" rel="stylesheet">
					<link href="../../lib/skin/jquery-ui-1.9.2.custom.css" rel="stylesheet">
					<script src="../../lib/jquery/js/jquery-ui-1.9.2.custom.js"></script>
				<!-- librerias jqueryUI -->
			<!-- jQuery -->

			
			<!-- Bootstrap -->
				<meta name="viewport" content="width=device-width, initial-scale=1.0">
				<link href="../../lib/bootstrap/css/bootstrap.min.css" rel="stylesheet">
				<link href="../../lib/bootstrap/css/bootstrap-responsive.css" rel="stylesheet">
				<!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
				<!-- WARNING: Respond.js doesn"t work if you view the page via file:// -->
				<!--[if lt IE 9]>
				<script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
				<script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
				<![endif]-->
			<!-- Bootstrap -->


		<!-- HOJAS DE ESTILO Y SKIN jqueryUi -->
				<link href="../../lib/skinLX/jquery-ui.css" rel="stylesheet">
				<script src="../../lib/jquery/js/jquery-2.0.2.js"></script>
				<script src="../../lib/jquery/js/jquery-ui-1.9.2.custom.min.js"></script>
				<script src="../../lib/jquery/js/jquery-ui-1.9.2.custom.js"></script>
		<!-- HOJAS DE ESTILO Y SKIN jqueryUi -->
	<!-- Librerias de terceros -->
	
	
		<!-- hojas de estilo y visuales -->
				<link rel="stylesheet" href="lib/fonts/icons.css">
				<link href="../../lib/skinLX/estilo.css" rel="stylesheet">
				<link href="../../lib/skinLX/animaciones.css" rel="stylesheet">
				<link href="../../lib/skinLX/mainLX.css" rel="stylesheet">
				<link href="../../lib/skinLX/hintLX.css" rel="stylesheet">
		<!-- hojas de estilo y visuales -->
		
		<!-- FUNCIONES BASICAS QUE REQUIEREN DE LA LIBRERIA jquery -->
				<script src="../../lib/java/funcionAjax.js"></script>
				<script src="../../lib/java/funcionesBasicas.js"></script>
		<!-- FUNCIONES BASICAS QUE REQUIEREN DE LA LIBRERIA jquery -->
		



		
		<!-- SCRIPT LINEA EDITABLE -->
		<script>
		/*LEER VALORES GUARDADOS PREVIAMENTE*/	
	function modificarFormulario_modificar_etiqueta(idTabla){
		var ajax=funcionAjax();
		bandera=0;
		_('idTabla').value=idTabla;

	/* VALIDACIONES */
		if (idTabla==''){bandera=1; return false;}
	/* VALIDACIONES */
	
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
		if (bandera==1){alert('proporcione el Identificador ');return false;}
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
	
	
		ajax.open('POST', 'lib/php/modificar_etiquetaMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_modificar_etiqueta= JSON.parse(ajax.responseText);
															_('mensajesRetorno').innerHTML=ajax.responseText;
															
															_('id_valor_original').value=respuesta_modificar_etiqueta.id;
															_('numInvSCG_valor_original').value=respuesta_modificar_etiqueta.numInvSCG;
															_('idCatalogoEstadoEncontrado_valor_original').value=respuesta_modificar_etiqueta.idCatalogoEstadoEncontrado;
															_('idClasificacionConac_valor_original').value=respuesta_modificar_etiqueta.idClasificacionConac;
															_('idClasificacion_valor_original').value=respuesta_modificar_etiqueta.idClasificacion;
															_('descripcion_valor_original').value=respuesta_modificar_etiqueta.descripcion;
															_('marca_valor_original').value=respuesta_modificar_etiqueta.marca;
															_('modelo_valor_original').value=respuesta_modificar_etiqueta.modelo;
															_('numeroSerie_valor_original').value=respuesta_modificar_etiqueta.numeroSerie;
															_('fechaCompra_valor_original').value=respuesta_modificar_etiqueta.fechaCompra;
															_('fechaAlta_valor_original').value=respuesta_modificar_etiqueta.fechaAlta;
															_('anoAdquisicion_valor_original').value=respuesta_modificar_etiqueta.anoAdquisicion;
															_('idFactura_valor_original').value=respuesta_modificar_etiqueta.idFactura;
															_('idProveedor_valor_original').value=respuesta_modificar_etiqueta.idProveedor;
															_('costo_valor_original').value=respuesta_modificar_etiqueta.costo;
															_('idArea_valor_original').value=respuesta_modificar_etiqueta.idArea;
															_('idPersonaAsignada_valor_original').value=respuesta_modificar_etiqueta.idPersonaAsignada;
															_('idRegistro_valor_original').value=respuesta_modificar_etiqueta.idRegistro;
															_('idEstadoFisico_valor_original').value=respuesta_modificar_etiqueta.idEstadoFisico;
															_('idResguardableInventariable_valor_original').value=respuesta_modificar_etiqueta.idResguardableInventariable;
															_('comentariosSistema_valor_original').value=respuesta_modificar_etiqueta.comentariosSistema;
															_('enable_valor_original').value=respuesta_modificar_etiqueta.enable;
									}
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send('idTabla= '+ idTabla+'&accion=BF2M');
	}//FIN de la funcion modificarFormulario_
	/*LEER*/
	
	
	/*ELIMINAR LINEA SELECCIONADA*/	
	function eliminarLinea_modificar_etiqueta(){
		var ajax=funcionAjax();
		bandera=0;
		
		if (! confirm('Eliminará la línea seleccionada, ¿Desea continuar? ')){return false;}
		
		idTabla=_('idTabla').value;

	/* VALIDACIONES */
		if (idTabla==''){bandera=1; return false;}
	/* VALIDACIONES */
	
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
		if (bandera==1){alert('proporcione el Identificador ');return false;}
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
	
	
		ajax.open('POST', 'lib/php/modificar_etiquetaMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_modificar_etiqueta= JSON.parse(ajax.responseText);
															
															if (respuesta_modificar_etiqueta.RESPUESTA=='BORRADO_EXITOSO'){alert('La línea se ha elimando de manera exitosa');location.reload();}
															else{alert('Error al borrar la línea');}
															
															_('mensajesRetorno').innerHTML=ajax.responseText;
									}
									else{_('mensajesRetorno').innerHTML='Cargando...';}
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send('idTabla= '+ idTabla+'&accion=0E2M');
	}//FIN de la funcion eliminarLinea_
	/*LEER*/
/*ELIMINAR LINEA SELECCIONADA*/	
	
	
/* GUARDAR CAMBIOS EN LA LINEA SELECCIONADA */
	function guardarModificarFormulario_modificar_etiqueta(){
		
		var ajax=funcionAjax();
		bandera=0;
	
	/* OBJETOS */ 
		idTabla= _('idTabla').value;
		
	/* OBJETOS */ 
				
	/* VALIDACIONES */
		if (idTabla==''){bandera=1; return false;}
	/* VALIDACIONES */
	
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
		if (bandera==1){alert('proporcione el Identificador ');return false;}
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
	
	
		ajax.open('POST', 'lib/php/modificar_etiquetaMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															//alert(ajax.responseText);
															respuesta_modificar_etiqueta= JSON.parse(ajax.responseText);
															if (respuesta_modificar_etiqueta.RESPUESTA=='MODIFICACION_EXITOSA'){alert('Cambios realizados con éxito');location.reload();}
															else{alert('NO SE REALIZO EL CAMBIO');}
															_('mensajesRetorno').innerHTML=ajax.responseText;
		
										}
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send(
				'accion=xE2M'+
				'&idTabla='+idTabla + 
					'&id_nuevoValor='+_('id_valor_original').value+
					'&numInvSCG_nuevoValor='+_('numInvSCG_valor_original').value+
					'&idCatalogoEstadoEncontrado_nuevoValor='+_('idCatalogoEstadoEncontrado_valor_original').value+
					'&idClasificacionConac_nuevoValor='+_('idClasificacionConac_valor_original').value+
					'&idClasificacion_nuevoValor='+_('idClasificacion_valor_original').value+
					'&descripcion_nuevoValor='+_('descripcion_valor_original').value+
					'&marca_nuevoValor='+_('marca_valor_original').value+
					'&modelo_nuevoValor='+_('modelo_valor_original').value+
					'&numeroSerie_nuevoValor='+_('numeroSerie_valor_original').value+
					'&fechaCompra_nuevoValor='+_('fechaCompra_valor_original').value+
					'&fechaAlta_nuevoValor='+_('fechaAlta_valor_original').value+
					'&anoAdquisicion_nuevoValor='+_('anoAdquisicion_valor_original').value+
					'&idFactura_nuevoValor='+_('idFactura_valor_original').value+
					'&idProveedor_nuevoValor='+_('idProveedor_valor_original').value+
					'&costo_nuevoValor='+_('costo_valor_original').value+
					'&idArea_nuevoValor='+_('idArea_valor_original').value+
					'&idPersonaAsignada_nuevoValor='+_('idPersonaAsignada_valor_original').value+
					'&idRegistro_nuevoValor='+_('idRegistro_valor_original').value+
					'&idEstadoFisico_nuevoValor='+_('idEstadoFisico_valor_original').value+
					'&idResguardableInventariable_nuevoValor='+_('idResguardableInventariable_valor_original').value+
					'&comentariosSistema_nuevoValor='+_('comentariosSistema_valor_original').value+
					'&enable_nuevoValor='+_('enable_valor_original').value
		);
	}
/* FIN de la funcion guardarModificarFormulario_ */

	
/* NUEVA LA LINEA  */
	function validarFormularioNuevaLinea_modificar_etiqueta(){
	var ajax=funcionAjax();
	bandera=0;

	/* OBJETOS */ 
		
 id= _('id_nuevaLinea').value;
 numInvSCG= _('numInvSCG_nuevaLinea').value;
 idCatalogoEstadoEncontrado= _('idCatalogoEstadoEncontrado_nuevaLinea').value;
 idClasificacionConac= _('idClasificacionConac_nuevaLinea').value;
 idClasificacion= _('idClasificacion_nuevaLinea').value;
 descripcion= _('descripcion_nuevaLinea').value;
 marca= _('marca_nuevaLinea').value;
 modelo= _('modelo_nuevaLinea').value;
 numeroSerie= _('numeroSerie_nuevaLinea').value;
 fechaCompra= _('fechaCompra_nuevaLinea').value;
 fechaAlta= _('fechaAlta_nuevaLinea').value;
 anoAdquisicion= _('anoAdquisicion_nuevaLinea').value;
 idFactura= _('idFactura_nuevaLinea').value;
 idProveedor= _('idProveedor_nuevaLinea').value;
 costo= _('costo_nuevaLinea').value;
 idArea= _('idArea_nuevaLinea').value;
 idPersonaAsignada= _('idPersonaAsignada_nuevaLinea').value;
 idRegistro= _('idRegistro_nuevaLinea').value;
 idEstadoFisico= _('idEstadoFisico_nuevaLinea').value;
 idResguardableInventariable= _('idResguardableInventariable_nuevaLinea').value;
 comentariosSistema= _('comentariosSistema_nuevaLinea').value;
 enable= _('enable_nuevaLinea').value;
	/* OBJETOS */ 
			
	/* VALIDACIONES */
		
 if (id==''){cambiarClase('id_nuevaLinea','color2  form-control');alert('id_nuevaLinea');bandera=1; return false;}
 if (numInvSCG==''){cambiarClase('numInvSCG_nuevaLinea','color2  form-control');alert('numInvSCG_nuevaLinea');bandera=1; return false;}
 if (idCatalogoEstadoEncontrado==''){cambiarClase('idCatalogoEstadoEncontrado_nuevaLinea','color2  form-control');alert('idCatalogoEstadoEncontrado_nuevaLinea');bandera=1; return false;}
 if (idClasificacionConac==''){cambiarClase('idClasificacionConac_nuevaLinea','color2  form-control');alert('idClasificacionConac_nuevaLinea');bandera=1; return false;}
 if (idClasificacion==''){cambiarClase('idClasificacion_nuevaLinea','color2  form-control');alert('idClasificacion_nuevaLinea');bandera=1; return false;}
 if (descripcion==''){cambiarClase('descripcion_nuevaLinea','color2  form-control');alert('descripcion_nuevaLinea');bandera=1; return false;}
 if (marca==''){cambiarClase('marca_nuevaLinea','color2  form-control');alert('marca_nuevaLinea');bandera=1; return false;}
 if (modelo==''){cambiarClase('modelo_nuevaLinea','color2  form-control');alert('modelo_nuevaLinea');bandera=1; return false;}
 if (numeroSerie==''){cambiarClase('numeroSerie_nuevaLinea','color2  form-control');alert('numeroSerie_nuevaLinea');bandera=1; return false;}
 if (fechaCompra==''){cambiarClase('fechaCompra_nuevaLinea','color2  form-control');alert('fechaCompra_nuevaLinea');bandera=1; return false;}
 if (fechaAlta==''){cambiarClase('fechaAlta_nuevaLinea','color2  form-control');alert('fechaAlta_nuevaLinea');bandera=1; return false;}
 if (anoAdquisicion==''){cambiarClase('anoAdquisicion_nuevaLinea','color2  form-control');alert('anoAdquisicion_nuevaLinea');bandera=1; return false;}
 if (idFactura==''){cambiarClase('idFactura_nuevaLinea','color2  form-control');alert('idFactura_nuevaLinea');bandera=1; return false;}
 if (idProveedor==''){cambiarClase('idProveedor_nuevaLinea','color2  form-control');alert('idProveedor_nuevaLinea');bandera=1; return false;}
 if (costo==''){cambiarClase('costo_nuevaLinea','color2  form-control');alert('costo_nuevaLinea');bandera=1; return false;}
 if (idArea==''){cambiarClase('idArea_nuevaLinea','color2  form-control');alert('idArea_nuevaLinea');bandera=1; return false;}
 if (idPersonaAsignada==''){cambiarClase('idPersonaAsignada_nuevaLinea','color2  form-control');alert('idPersonaAsignada_nuevaLinea');bandera=1; return false;}
 if (idRegistro==''){cambiarClase('idRegistro_nuevaLinea','color2  form-control');alert('idRegistro_nuevaLinea');bandera=1; return false;}
 if (idEstadoFisico==''){cambiarClase('idEstadoFisico_nuevaLinea','color2  form-control');alert('idEstadoFisico_nuevaLinea');bandera=1; return false;}
 if (idResguardableInventariable==''){cambiarClase('idResguardableInventariable_nuevaLinea','color2  form-control');alert('idResguardableInventariable_nuevaLinea');bandera=1; return false;}
 if (comentariosSistema==''){cambiarClase('comentariosSistema_nuevaLinea','color2  form-control');alert('comentariosSistema_nuevaLinea');bandera=1; return false;}
 if (enable==''){cambiarClase('enable_nuevaLinea','color2  form-control');alert('enable_nuevaLinea');bandera=1; return false;}
	/* VALIDACIONES */

	/*Verifica si algun campo de captura se encuentra vacio*/					
		if (bandera==1){alert('campos incompletos');return false;}
	/*Verifica si algun campo de captura se encuentra vacio*/					
	
		ajax.open('POST', 'lib/php/modificar_etiquetaMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_modificar_etiqueta= JSON.parse(ajax.responseText);
															if (respuesta_modificar_etiqueta.RESPUESTA=='REGISTRO_EXITOSO'){alert('El registro se realizo con éxito');location.reload();}
															_('mensajesRetorno').innerHTML=ajax.responseText;
									}	
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send(
					
 'id= '+ id +
 '&numInvSCG= '+ numInvSCG +
 '&idCatalogoEstadoEncontrado= '+ idCatalogoEstadoEncontrado +
 '&idClasificacionConac= '+ idClasificacionConac +
 '&idClasificacion= '+ idClasificacion +
 '&descripcion= '+ descripcion +
 '&marca= '+ marca +
 '&modelo= '+ modelo +
 '&numeroSerie= '+ numeroSerie +
 '&fechaCompra= '+ fechaCompra +
 '&fechaAlta= '+ fechaAlta +
 '&anoAdquisicion= '+ anoAdquisicion +
 '&idFactura= '+ idFactura +
 '&idProveedor= '+ idProveedor +
 '&costo= '+ costo +
 '&idArea= '+ idArea +
 '&idPersonaAsignada= '+ idPersonaAsignada +
 '&idRegistro= '+ idRegistro +
 '&idEstadoFisico= '+ idEstadoFisico +
 '&idResguardableInventariable= '+ idResguardableInventariable +
 '&comentariosSistema= '+ comentariosSistema +
 '&enable= '+ enable +'&accion=CF2M'
				
				);
}
/* NUEVA LA LINEA  */





		</script>
		<!-- SCRIPT LINEA EDITABLE -->

		</head>
		<body>
		
		<div class="comoLinkAlternativo" on="tap:formulario_nuevaLinea.toggle" style='padding:10px;width:150px;' ><span class ='icon icon-plus-circle '></span></div>
		
		<!-- FORMULARIO NUEVA LINEA -->
		<amp-sidebar id='formulario_nuevaLinea' layout='nodisplay' side='left'>
			<section>
				<fieldset>
				<legend class='legends'><span class='icon icon-lapiz'></span></legend>
					
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='id_nuevaLinea'>id</label>
							<input type='text' id='id_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='numInvSCG_nuevaLinea'>numInvSCG</label>
							<input type='text' id='numInvSCG_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='idCatalogoEstadoEncontrado_nuevaLinea'>idCatalogoEstadoEncontrado</label>
							<input type='text' id='idCatalogoEstadoEncontrado_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='idClasificacionConac_nuevaLinea'>idClasificacionConac</label>
							<input type='text' id='idClasificacionConac_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='idClasificacion_nuevaLinea'>idClasificacion</label>
							<input type='text' id='idClasificacion_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='descripcion_nuevaLinea'>descripcion</label>
							<input type='text' id='descripcion_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='marca_nuevaLinea'>marca</label>
							<input type='text' id='marca_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='modelo_nuevaLinea'>modelo</label>
							<input type='text' id='modelo_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='numeroSerie_nuevaLinea'>numeroSerie</label>
							<input type='text' id='numeroSerie_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='fechaCompra_nuevaLinea'>fechaCompra</label>
							<input type='text' id='fechaCompra_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='fechaAlta_nuevaLinea'>fechaAlta</label>
							<input type='text' id='fechaAlta_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='anoAdquisicion_nuevaLinea'>anoAdquisicion</label>
							<input type='text' id='anoAdquisicion_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='idFactura_nuevaLinea'>idFactura</label>
							<input type='text' id='idFactura_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='idProveedor_nuevaLinea'>idProveedor</label>
							<input type='text' id='idProveedor_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='costo_nuevaLinea'>costo</label>
							<input type='text' id='costo_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='idArea_nuevaLinea'>idArea</label>
							<input type='text' id='idArea_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='idPersonaAsignada_nuevaLinea'>idPersonaAsignada</label>
							<input type='text' id='idPersonaAsignada_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='idRegistro_nuevaLinea'>idRegistro</label>
							<input type='text' id='idRegistro_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='idEstadoFisico_nuevaLinea'>idEstadoFisico</label>
							<input type='text' id='idEstadoFisico_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='idResguardableInventariable_nuevaLinea'>idResguardableInventariable</label>
							<input type='text' id='idResguardableInventariable_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='comentariosSistema_nuevaLinea'>comentariosSistema</label>
							<input type='text' id='comentariosSistema_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='enable_nuevaLinea'>enable</label>
							<input type='text' id='enable_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
					
					<div class='feature'>
						<div class='span7' style='text-align:left;' >
								<fieldset style='margin-top:50px; padding-right:30px;'>
									<span class='comoLink botonSubmit' onClick='validarFormularioNuevaLinea_modificar_etiqueta();'>Guardar nuevo registro</span>
								</fieldset>
							</div>
						</div>
					</div>
				</fieldset>
			</section>
	</amp-sidebar>
					
	<!-- FORMULARIO NUEVA LINEA -->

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
include("../../lib/php/codificarV4.php");
include("../../lib/php/decodificarV4.php");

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
				<link href="../../lib/amp/formularios.css" rel="stylesheet">
				<script async src="https://cdn.ampproject.org/v0.js"></script>
				<script async custom-element="amp-sidebar" src="https://cdn.ampproject.org/v0/amp-sidebar-0.1.js"></script>
				<script async custom-element="amp-fit-text" src="https://cdn.ampproject.org/v0/amp-fit-text-0.1.js"></script>
			<!-- amp -->
		
			<!-- jQuery -->
				<script type="text/javascript" src="http://code.jquery.com/jquery-1.9.1.min.js"></script>
				<!-- librerias jqueryUI -->
					<link href="../../lib/skin/jquery-ui-1.9.2.custom.min.css" rel="stylesheet">
					<link href="../../lib/skin/jquery-ui-1.9.2.custom.css" rel="stylesheet">
					<script src="../../lib/jquery/js/jquery-ui-1.9.2.custom.js"></script>
				<!-- librerias jqueryUI -->
			<!-- jQuery -->

			
			<!-- Bootstrap -->
				<meta name="viewport" content="width=device-width, initial-scale=1.0">
				<link href="../../lib/bootstrap/css/bootstrap.min.css" rel="stylesheet">
				<link href="../../lib/bootstrap/css/bootstrap-responsive.css" rel="stylesheet">
				<!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
				<!-- WARNING: Respond.js doesn"t work if you view the page via file:// -->
				<!--[if lt IE 9]>
				<script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
				<script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
				<![endif]-->
			<!-- Bootstrap -->


		<!-- HOJAS DE ESTILO Y SKIN jqueryUi -->
				<link href="../../lib/skinLX/jquery-ui.css" rel="stylesheet">
				<script src="../../lib/jquery/js/jquery-2.0.2.js"></script>
				<script src="../../lib/jquery/js/jquery-ui-1.9.2.custom.min.js"></script>
				<script src="../../lib/jquery/js/jquery-ui-1.9.2.custom.js"></script>
		<!-- HOJAS DE ESTILO Y SKIN jqueryUi -->
	<!-- Librerias de terceros -->
	
	
		<!-- hojas de estilo y visuales -->
				<link rel="stylesheet" href="lib/fonts/icons.css">
				<link href="../../lib/skinLX/estilo.css" rel="stylesheet">
				<link href="../../lib/skinLX/animaciones.css" rel="stylesheet">
				<link href="../../lib/skinLX/mainLX.css" rel="stylesheet">
				<link href="../../lib/skinLX/hintLX.css" rel="stylesheet">
		<!-- hojas de estilo y visuales -->
		
		<!-- FUNCIONES BASICAS QUE REQUIEREN DE LA LIBRERIA jquery -->
				<script src="../../lib/java/funcionAjax.js"></script>
				<script src="../../lib/java/funcionesBasicas.js"></script>
		<!-- FUNCIONES BASICAS QUE REQUIEREN DE LA LIBRERIA jquery -->
		






<?php
$conexionMySQL=conexionMySQL();
$nombreTabla="catalogo_v3";
$comando = "SELECT id,id,numInvSCG,idCatalogoEstadoEncontrado,idClasificacionConac,idClasificacion,descripcion,marca,modelo,numeroSerie,costo,idEstadoFisico,idResguardableInventariable FROM $nombreTabla";
$consulta = mysqli_query($conexionMySQL,$comando) or die(mysqli_error($conexionMySQL));
$totalLineas = mysqli_num_rows($consulta);


if ($totalLineas> 0) {
		
print<<<eof

	<!-- SCRIPT LINEA EDITABLE -->
	<script>
	/*LEER VALORES GUARDADOS PREVIAMENTE*/	
	function modificarFormulario_modificar_etiqueta(idTabla){
		var ajax=funcionAjax();
		bandera=0;
		_('idTabla').value=idTabla;

	/* VALIDACIONES */
		if (idTabla==''){bandera=1; return false;}
	/* VALIDACIONES */
	
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
		if (bandera==1){alert('proporcione el Identificador ');return false;}
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
	
	
		ajax.open('POST', 'lib/php/modificar_etiquetaMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_modificar_etiqueta= JSON.parse(ajax.responseText);
															_('mensajesRetorno').innerHTML=ajax.responseText;
															
															_('id_valor_original').value=respuesta_modificar_etiqueta.id;
															_('numInvSCG_valor_original').value=respuesta_modificar_etiqueta.numInvSCG;
															_('idCatalogoEstadoEncontrado_valor_original').value=respuesta_modificar_etiqueta.idCatalogoEstadoEncontrado;
															_('idClasificacionConac_valor_original').value=respuesta_modificar_etiqueta.idClasificacionConac;
															_('idClasificacion_valor_original').value=respuesta_modificar_etiqueta.idClasificacion;
															_('descripcion_valor_original').value=respuesta_modificar_etiqueta.descripcion;
															_('marca_valor_original').value=respuesta_modificar_etiqueta.marca;
															_('modelo_valor_original').value=respuesta_modificar_etiqueta.modelo;
															_('numeroSerie_valor_original').value=respuesta_modificar_etiqueta.numeroSerie;
															_('costo_valor_original').value=respuesta_modificar_etiqueta.costo;
															_('idEstadoFisico_valor_original').value=respuesta_modificar_etiqueta.idEstadoFisico;
															_('idResguardableInventariable_valor_original').value=respuesta_modificar_etiqueta.idResguardableInventariable;
									}
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send('idTabla= '+ idTabla+'&accion=BF2M');
	}//FIN de la funcion modificarFormulario_
	/*LEER*/
	
	
	/*ELIMINAR LINEA SELECCIONADA*/	
	function eliminarLinea_modificar_etiqueta(){
		var ajax=funcionAjax();
		bandera=0;
		
		if (! confirm('Eliminará la línea seleccionada, ¿Desea continuar? ')){return false;}
		
		idTabla=_('idTabla').value;

	/* VALIDACIONES */
		if (idTabla==''){bandera=1; return false;}
	/* VALIDACIONES */
	
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
		if (bandera==1){alert('proporcione el Identificador ');return false;}
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
	
	
		ajax.open('POST', 'lib/php/modificar_etiquetaMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_modificar_etiqueta= JSON.parse(ajax.responseText);
															
															if (respuesta_modificar_etiqueta.RESPUESTA=='BORRADO_EXITOSO'){alert('La línea se ha elimando de manera exitosa');location.reload();}
															else{alert('Error al borrar la línea');}
															
															_('mensajesRetorno').innerHTML=ajax.responseText;
									}
									else{_('mensajesRetorno').innerHTML='Cargando...';}
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send('idTabla= '+ idTabla+'&accion=0E2M');
	}//FIN de la funcion eliminarLinea_
	/*LEER*/
/*ELIMINAR LINEA SELECCIONADA*/	
	
	
/* GUARDAR CAMBIOS EN LA LINEA SELECCIONADA */
	function guardarModificarFormulario_modificar_etiqueta(){
		
		var ajax=funcionAjax();
		bandera=0;
	
	/* OBJETOS */ 
		idTabla= _('idTabla').value;
		
	/* OBJETOS */ 
				
	/* VALIDACIONES */
		if (idTabla==''){bandera=1; return false;}
	/* VALIDACIONES */
	
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
		if (bandera==1){alert('proporcione el Identificador ');return false;}
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
	
	
		ajax.open('POST', 'lib/php/modificar_etiquetaMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															//alert(ajax.responseText);
															respuesta_modificar_etiqueta= JSON.parse(ajax.responseText);
															if (respuesta_modificar_etiqueta.RESPUESTA=='MODIFICACION_EXITOSA'){alert('Cambios realizados con éxito');location.reload();}
															else{alert('NO SE REALIZO EL CAMBIO');}
															_('mensajesRetorno').innerHTML=ajax.responseText;
		
										}
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send(
				'accion=xE2M'+
				'&idTabla='+idTabla + 
					'&id_nuevoValor='+_('id_valor_original').value+
					'&numInvSCG_nuevoValor='+_('numInvSCG_valor_original').value+
					'&idCatalogoEstadoEncontrado_nuevoValor='+_('idCatalogoEstadoEncontrado_valor_original').value+
					'&idClasificacionConac_nuevoValor='+_('idClasificacionConac_valor_original').value+
					'&idClasificacion_nuevoValor='+_('idClasificacion_valor_original').value+
					'&descripcion_nuevoValor='+_('descripcion_valor_original').value+
					'&marca_nuevoValor='+_('marca_valor_original').value+
					'&modelo_nuevoValor='+_('modelo_valor_original').value+
					'&numeroSerie_nuevoValor='+_('numeroSerie_valor_original').value+
					'&costo_nuevoValor='+_('costo_valor_original').value+
					'&idEstadoFisico_nuevoValor='+_('idEstadoFisico_valor_original').value+
					'&idResguardableInventariable_nuevoValor='+_('idResguardableInventariable_valor_original').value
		);
	}
/* FIN de la funcion guardarModificarFormulario_ */

	
/* NUEVA LA LINEA  */
	function validarFormularioNuevaLinea_modificar_etiqueta(){
	var ajax=funcionAjax();
	bandera=0;

	/* OBJETOS */ 
		
 id= _('id_nuevaLinea').value;
 numInvSCG= _('numInvSCG_nuevaLinea').value;
 idCatalogoEstadoEncontrado= _('idCatalogoEstadoEncontrado_nuevaLinea').value;
 idClasificacionConac= _('idClasificacionConac_nuevaLinea').value;
 idClasificacion= _('idClasificacion_nuevaLinea').value;
 descripcion= _('descripcion_nuevaLinea').value;
 marca= _('marca_nuevaLinea').value;
 modelo= _('modelo_nuevaLinea').value;
 numeroSerie= _('numeroSerie_nuevaLinea').value;
 costo= _('costo_nuevaLinea').value;
 idEstadoFisico= _('idEstadoFisico_nuevaLinea').value;
 idResguardableInventariable= _('idResguardableInventariable_nuevaLinea').value;
	/* OBJETOS */ 
			
	/* VALIDACIONES */
		
 if (id==''){cambiarClase('id_nuevaLinea','color2  form-control');alert('id_nuevaLinea');bandera=1; return false;}
 if (numInvSCG==''){cambiarClase('numInvSCG_nuevaLinea','color2  form-control');alert('numInvSCG_nuevaLinea');bandera=1; return false;}
 if (idCatalogoEstadoEncontrado==''){cambiarClase('idCatalogoEstadoEncontrado_nuevaLinea','color2  form-control');alert('idCatalogoEstadoEncontrado_nuevaLinea');bandera=1; return false;}
 if (idClasificacionConac==''){cambiarClase('idClasificacionConac_nuevaLinea','color2  form-control');alert('idClasificacionConac_nuevaLinea');bandera=1; return false;}
 if (idClasificacion==''){cambiarClase('idClasificacion_nuevaLinea','color2  form-control');alert('idClasificacion_nuevaLinea');bandera=1; return false;}
 if (descripcion==''){cambiarClase('descripcion_nuevaLinea','color2  form-control');alert('descripcion_nuevaLinea');bandera=1; return false;}
 if (marca==''){cambiarClase('marca_nuevaLinea','color2  form-control');alert('marca_nuevaLinea');bandera=1; return false;}
 if (modelo==''){cambiarClase('modelo_nuevaLinea','color2  form-control');alert('modelo_nuevaLinea');bandera=1; return false;}
 if (numeroSerie==''){cambiarClase('numeroSerie_nuevaLinea','color2  form-control');alert('numeroSerie_nuevaLinea');bandera=1; return false;}
 if (costo==''){cambiarClase('costo_nuevaLinea','color2  form-control');alert('costo_nuevaLinea');bandera=1; return false;}
 if (idEstadoFisico==''){cambiarClase('idEstadoFisico_nuevaLinea','color2  form-control');alert('idEstadoFisico_nuevaLinea');bandera=1; return false;}
 if (idResguardableInventariable==''){cambiarClase('idResguardableInventariable_nuevaLinea','color2  form-control');alert('idResguardableInventariable_nuevaLinea');bandera=1; return false;}
	/* VALIDACIONES */

	/*Verifica si algun campo de captura se encuentra vacio*/					
		if (bandera==1){alert('campos incompletos');return false;}
	/*Verifica si algun campo de captura se encuentra vacio*/					
	
		ajax.open('POST', 'lib/php/modificar_etiquetaMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_modificar_etiqueta= JSON.parse(ajax.responseText);
															if (respuesta_modificar_etiqueta.RESPUESTA=='REGISTRO_EXITOSO'){alert('El registro se realizo con éxito');location.reload();}
															_('mensajesRetorno').innerHTML=ajax.responseText;
									}	
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send(
					
 'id= '+ id +
 '&numInvSCG= '+ numInvSCG +
 '&idCatalogoEstadoEncontrado= '+ idCatalogoEstadoEncontrado +
 '&idClasificacionConac= '+ idClasificacionConac +
 '&idClasificacion= '+ idClasificacion +
 '&descripcion= '+ descripcion +
 '&marca= '+ marca +
 '&modelo= '+ modelo +
 '&numeroSerie= '+ numeroSerie +
 '&costo= '+ costo +
 '&idEstadoFisico= '+ idEstadoFisico +
 '&idResguardableInventariable= '+ idResguardableInventariable +'&accion=CF2M'
				
				);
}
/* NUEVA LA LINEA  */





	</script>
	<!-- SCRIPT LINEA EDITABLE -->
</head>

<body>
	<section class='content content-width' id='contenido' style='display:none;'>
	<div class='titulos'>
		<center>
			<h1>modificar_etiqueta</h1>
			<legend class='legends'>DESCRIPCIÓN</legend>
			<div class="comoLinkAlternativo" on="tap:formulario_nuevaLinea.toggle" style='padding:10px;width:150px;' ><span class ='icon icon-plus-circle '></span></div>
		</center>
	</div>
	
	 	<div class=' table-responsive'><table class='table content content-width'><tr><th style='background-color:#353535; color:#ffffff;padding:12pt;'></th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>id</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>numInvSCG</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>idCatalogoEstadoEncontrado</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>idClasificacionConac</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>idClasificacion</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>descripcion</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>marca</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>modelo</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>numeroSerie</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>costo</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>idEstadoFisico</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>idResguardableInventariable</th></tr>
eof;
		
	$i=0;
	$color=0;
					
	while ($columnas = mysqli_fetch_assoc($consulta)) {
			$i++;
			
		$idTabla=$columnas['id'];
		$idTabla=codificarV4($idTabla);
	$id=$columnas["id"];
$numInvSCG=$columnas["numInvSCG"];
$idCatalogoEstadoEncontrado=$columnas["idCatalogoEstadoEncontrado"];
$idClasificacionConac=$columnas["idClasificacionConac"];
$idClasificacion=$columnas["idClasificacion"];
$descripcion=$columnas["descripcion"];
$marca=$columnas["marca"];
$modelo=$columnas["modelo"];
$numeroSerie=$columnas["numeroSerie"];
$costo=$columnas["costo"];
$idEstadoFisico=$columnas["idEstadoFisico"];
$idResguardableInventariable=$columnas["idResguardableInventariable"];

			echo"<tr class='divs'><td>$i <span class='icon icon-lapiz comoLink' onclick=\"modificarFormulario_modificar_etiqueta('$idTabla')\" on='tap:formulario.toggle' ></span></td><td  align='center'>$id</td><td  align='center'>$numInvSCG</td><td  align='center'>$idCatalogoEstadoEncontrado</td><td  align='center'>$idClasificacionConac</td><td  align='center'>$idClasificacion</td><td  align='center'>$descripcion</td><td  align='center'>$marca</td><td  align='center'>$modelo</td><td  align='center'>$numeroSerie</td><td  align='center'>$costo</td><td  align='center'>$idEstadoFisico</td><td  align='center'>$idResguardableInventariable</td><tr>";
	}
		
	echo "</table></div>
	
	</section>
	<script>$( document ).ready(function() {ocultarMe('cargando');desvanecerAparecer('contenido')});	</script>
	<div name='divResultado'  id='divResultado' style='display:block;'></div>
	<div name='cargando'  id='cargando'><h1>Cargando...</h1></div>
	<div name='mensajesRetorno'  id='mensajesRetorno'></div>
	
	<!-- FORMULARIO MODIFICAR -->
		<amp-sidebar id='formulario' layout='nodisplay' side='left'>
				<section>
					<fieldset>
					<legend class='legends'><span class='icon icon-lapiz'></span> Datos a modificar  <div onclick='eliminarLinea_modificar_etiqueta();' align='right' class='comoLinkAlternativo' style=' width:40px; ' ><span class='icon icon-cross-circle '></span></div></legend>
						<input type='text' id='idTabla'>
						<div class='features'>
							
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='id_valor_original'>id</label>
				<input type='text' id='id_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='numInvSCG_valor_original'>numInvSCG</label>
				<input type='text' id='numInvSCG_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='idCatalogoEstadoEncontrado_valor_original'>idCatalogoEstadoEncontrado</label>
				<input type='text' id='idCatalogoEstadoEncontrado_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='idClasificacionConac_valor_original'>idClasificacionConac</label>
				<input type='text' id='idClasificacionConac_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='idClasificacion_valor_original'>idClasificacion</label>
				<input type='text' id='idClasificacion_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='descripcion_valor_original'>descripcion</label>
				<input type='text' id='descripcion_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='marca_valor_original'>marca</label>
				<input type='text' id='marca_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='modelo_valor_original'>modelo</label>
				<input type='text' id='modelo_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='numeroSerie_valor_original'>numeroSerie</label>
				<input type='text' id='numeroSerie_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='costo_valor_original'>costo</label>
				<input type='text' id='costo_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='idEstadoFisico_valor_original'>idEstadoFisico</label>
				<input type='text' id='idEstadoFisico_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='idResguardableInventariable_valor_original'>idResguardableInventariable</label>
				<input type='text' id='idResguardableInventariable_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
							
							
							<div class='feature'>
								<div class='span7' style='text-align:left;' >
									<fieldset style='margin-top:50px; padding-right:30px;'>
										<span class='comoLink botonSubmit' onClick='guardarModificarFormulario_modificar_etiqueta();'>Guardar cambios</span>
									</fieldset>
								</div>
							</div>
						</div>
					</fieldset>
				</section>
		</amp-sidebar>
	<!-- FIN FORMULARIO MODIFICAR -->
	
	<!-- FORMULARIO NUEVA LINEA -->
		<amp-sidebar id='formulario_nuevaLinea' layout='nodisplay' side='left'>
			<section>
				<fieldset>
				<legend class='legends'><span class='icon icon-lapiz'></span></legend>
					
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='id_nuevaLinea'>id</label>
							<input type='text' id='id_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='numInvSCG_nuevaLinea'>numInvSCG</label>
							<input type='text' id='numInvSCG_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='idCatalogoEstadoEncontrado_nuevaLinea'>idCatalogoEstadoEncontrado</label>
							<input type='text' id='idCatalogoEstadoEncontrado_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='idClasificacionConac_nuevaLinea'>idClasificacionConac</label>
							<input type='text' id='idClasificacionConac_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='idClasificacion_nuevaLinea'>idClasificacion</label>
							<input type='text' id='idClasificacion_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='descripcion_nuevaLinea'>descripcion</label>
							<input type='text' id='descripcion_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='marca_nuevaLinea'>marca</label>
							<input type='text' id='marca_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='modelo_nuevaLinea'>modelo</label>
							<input type='text' id='modelo_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='numeroSerie_nuevaLinea'>numeroSerie</label>
							<input type='text' id='numeroSerie_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='costo_nuevaLinea'>costo</label>
							<input type='text' id='costo_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='idEstadoFisico_nuevaLinea'>idEstadoFisico</label>
							<input type='text' id='idEstadoFisico_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='idResguardableInventariable_nuevaLinea'>idResguardableInventariable</label>
							<input type='text' id='idResguardableInventariable_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
					
					<div class='feature'>
						<div class='span7' style='text-align:left;' >
								<fieldset style='margin-top:50px; padding-right:30px;'>
									<span class='comoLink botonSubmit' onClick='validarFormularioNuevaLinea_modificar_etiqueta();'>Guardar nuevo registro</span>
								</fieldset>
							</div>
						</div>
					</div>
				</fieldset>
			</section>
	</amp-sidebar>
					
	<!-- FORMULARIO NUEVA LINEA -->
	
	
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
include("../../lib/php/codificarV4.php");
include("../../lib/php/decodificarV4.php");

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
				<link href="../../lib/amp/formularios.css" rel="stylesheet">
				<script async src="https://cdn.ampproject.org/v0.js"></script>
				<script async custom-element="amp-sidebar" src="https://cdn.ampproject.org/v0/amp-sidebar-0.1.js"></script>
				<script async custom-element="amp-fit-text" src="https://cdn.ampproject.org/v0/amp-fit-text-0.1.js"></script>
			<!-- amp -->
		
			<!-- jQuery -->
				<script type="text/javascript" src="http://code.jquery.com/jquery-1.9.1.min.js"></script>
				<!-- librerias jqueryUI -->
					<link href="../../lib/skin/jquery-ui-1.9.2.custom.min.css" rel="stylesheet">
					<link href="../../lib/skin/jquery-ui-1.9.2.custom.css" rel="stylesheet">
					<script src="../../lib/jquery/js/jquery-ui-1.9.2.custom.js"></script>
				<!-- librerias jqueryUI -->
			<!-- jQuery -->

			
			<!-- Bootstrap -->
				<meta name="viewport" content="width=device-width, initial-scale=1.0">
				<link href="../../lib/bootstrap/css/bootstrap.min.css" rel="stylesheet">
				<link href="../../lib/bootstrap/css/bootstrap-responsive.css" rel="stylesheet">
				<!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
				<!-- WARNING: Respond.js doesn"t work if you view the page via file:// -->
				<!--[if lt IE 9]>
				<script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
				<script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
				<![endif]-->
			<!-- Bootstrap -->


		<!-- HOJAS DE ESTILO Y SKIN jqueryUi -->
				<link href="../../lib/skinLX/jquery-ui.css" rel="stylesheet">
				<script src="../../lib/jquery/js/jquery-2.0.2.js"></script>
				<script src="../../lib/jquery/js/jquery-ui-1.9.2.custom.min.js"></script>
				<script src="../../lib/jquery/js/jquery-ui-1.9.2.custom.js"></script>
		<!-- HOJAS DE ESTILO Y SKIN jqueryUi -->
	<!-- Librerias de terceros -->
	
	
		<!-- hojas de estilo y visuales -->
				<link rel="stylesheet" href="lib/fonts/icons.css">
				<link href="../../lib/skinLX/estilo.css" rel="stylesheet">
				<link href="../../lib/skinLX/animaciones.css" rel="stylesheet">
				<link href="../../lib/skinLX/mainLX.css" rel="stylesheet">
				<link href="../../lib/skinLX/hintLX.css" rel="stylesheet">
		<!-- hojas de estilo y visuales -->
		
		<!-- FUNCIONES BASICAS QUE REQUIEREN DE LA LIBRERIA jquery -->
				<script src="../../lib/java/funcionAjax.js"></script>
				<script src="../../lib/java/funcionesBasicas.js"></script>
		<!-- FUNCIONES BASICAS QUE REQUIEREN DE LA LIBRERIA jquery -->
		



		
		<!-- SCRIPT LINEA EDITABLE -->
		<script>
		/*LEER VALORES GUARDADOS PREVIAMENTE*/	
	function modificarFormulario_modificar_etiqueta(idTabla){
		var ajax=funcionAjax();
		bandera=0;
		_('idTabla').value=idTabla;

	/* VALIDACIONES */
		if (idTabla==''){bandera=1; return false;}
	/* VALIDACIONES */
	
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
		if (bandera==1){alert('proporcione el Identificador ');return false;}
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
	
	
		ajax.open('POST', 'lib/php/modificar_etiquetaMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_modificar_etiqueta= JSON.parse(ajax.responseText);
															_('mensajesRetorno').innerHTML=ajax.responseText;
															
															_('id_valor_original').value=respuesta_modificar_etiqueta.id;
															_('numInvSCG_valor_original').value=respuesta_modificar_etiqueta.numInvSCG;
															_('idCatalogoEstadoEncontrado_valor_original').value=respuesta_modificar_etiqueta.idCatalogoEstadoEncontrado;
															_('idClasificacionConac_valor_original').value=respuesta_modificar_etiqueta.idClasificacionConac;
															_('idClasificacion_valor_original').value=respuesta_modificar_etiqueta.idClasificacion;
															_('descripcion_valor_original').value=respuesta_modificar_etiqueta.descripcion;
															_('marca_valor_original').value=respuesta_modificar_etiqueta.marca;
															_('modelo_valor_original').value=respuesta_modificar_etiqueta.modelo;
															_('numeroSerie_valor_original').value=respuesta_modificar_etiqueta.numeroSerie;
															_('costo_valor_original').value=respuesta_modificar_etiqueta.costo;
															_('idEstadoFisico_valor_original').value=respuesta_modificar_etiqueta.idEstadoFisico;
															_('idResguardableInventariable_valor_original').value=respuesta_modificar_etiqueta.idResguardableInventariable;
									}
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send('idTabla= '+ idTabla+'&accion=BF2M');
	}//FIN de la funcion modificarFormulario_
	/*LEER*/
	
	
	/*ELIMINAR LINEA SELECCIONADA*/	
	function eliminarLinea_modificar_etiqueta(){
		var ajax=funcionAjax();
		bandera=0;
		
		if (! confirm('Eliminará la línea seleccionada, ¿Desea continuar? ')){return false;}
		
		idTabla=_('idTabla').value;

	/* VALIDACIONES */
		if (idTabla==''){bandera=1; return false;}
	/* VALIDACIONES */
	
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
		if (bandera==1){alert('proporcione el Identificador ');return false;}
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
	
	
		ajax.open('POST', 'lib/php/modificar_etiquetaMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_modificar_etiqueta= JSON.parse(ajax.responseText);
															
															if (respuesta_modificar_etiqueta.RESPUESTA=='BORRADO_EXITOSO'){alert('La línea se ha elimando de manera exitosa');location.reload();}
															else{alert('Error al borrar la línea');}
															
															_('mensajesRetorno').innerHTML=ajax.responseText;
									}
									else{_('mensajesRetorno').innerHTML='Cargando...';}
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send('idTabla= '+ idTabla+'&accion=0E2M');
	}//FIN de la funcion eliminarLinea_
	/*LEER*/
/*ELIMINAR LINEA SELECCIONADA*/	
	
	
/* GUARDAR CAMBIOS EN LA LINEA SELECCIONADA */
	function guardarModificarFormulario_modificar_etiqueta(){
		
		var ajax=funcionAjax();
		bandera=0;
	
	/* OBJETOS */ 
		idTabla= _('idTabla').value;
		
	/* OBJETOS */ 
				
	/* VALIDACIONES */
		if (idTabla==''){bandera=1; return false;}
	/* VALIDACIONES */
	
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
		if (bandera==1){alert('proporcione el Identificador ');return false;}
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
	
	
		ajax.open('POST', 'lib/php/modificar_etiquetaMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															//alert(ajax.responseText);
															respuesta_modificar_etiqueta= JSON.parse(ajax.responseText);
															if (respuesta_modificar_etiqueta.RESPUESTA=='MODIFICACION_EXITOSA'){alert('Cambios realizados con éxito');location.reload();}
															else{alert('NO SE REALIZO EL CAMBIO');}
															_('mensajesRetorno').innerHTML=ajax.responseText;
		
										}
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send(
				'accion=xE2M'+
				'&idTabla='+idTabla + 
					'&id_nuevoValor='+_('id_valor_original').value+
					'&numInvSCG_nuevoValor='+_('numInvSCG_valor_original').value+
					'&idCatalogoEstadoEncontrado_nuevoValor='+_('idCatalogoEstadoEncontrado_valor_original').value+
					'&idClasificacionConac_nuevoValor='+_('idClasificacionConac_valor_original').value+
					'&idClasificacion_nuevoValor='+_('idClasificacion_valor_original').value+
					'&descripcion_nuevoValor='+_('descripcion_valor_original').value+
					'&marca_nuevoValor='+_('marca_valor_original').value+
					'&modelo_nuevoValor='+_('modelo_valor_original').value+
					'&numeroSerie_nuevoValor='+_('numeroSerie_valor_original').value+
					'&costo_nuevoValor='+_('costo_valor_original').value+
					'&idEstadoFisico_nuevoValor='+_('idEstadoFisico_valor_original').value+
					'&idResguardableInventariable_nuevoValor='+_('idResguardableInventariable_valor_original').value
		);
	}
/* FIN de la funcion guardarModificarFormulario_ */

	
/* NUEVA LA LINEA  */
	function validarFormularioNuevaLinea_modificar_etiqueta(){
	var ajax=funcionAjax();
	bandera=0;

	/* OBJETOS */ 
		
 id= _('id_nuevaLinea').value;
 numInvSCG= _('numInvSCG_nuevaLinea').value;
 idCatalogoEstadoEncontrado= _('idCatalogoEstadoEncontrado_nuevaLinea').value;
 idClasificacionConac= _('idClasificacionConac_nuevaLinea').value;
 idClasificacion= _('idClasificacion_nuevaLinea').value;
 descripcion= _('descripcion_nuevaLinea').value;
 marca= _('marca_nuevaLinea').value;
 modelo= _('modelo_nuevaLinea').value;
 numeroSerie= _('numeroSerie_nuevaLinea').value;
 costo= _('costo_nuevaLinea').value;
 idEstadoFisico= _('idEstadoFisico_nuevaLinea').value;
 idResguardableInventariable= _('idResguardableInventariable_nuevaLinea').value;
	/* OBJETOS */ 
			
	/* VALIDACIONES */
		
 if (id==''){cambiarClase('id_nuevaLinea','color2  form-control');alert('id_nuevaLinea');bandera=1; return false;}
 if (numInvSCG==''){cambiarClase('numInvSCG_nuevaLinea','color2  form-control');alert('numInvSCG_nuevaLinea');bandera=1; return false;}
 if (idCatalogoEstadoEncontrado==''){cambiarClase('idCatalogoEstadoEncontrado_nuevaLinea','color2  form-control');alert('idCatalogoEstadoEncontrado_nuevaLinea');bandera=1; return false;}
 if (idClasificacionConac==''){cambiarClase('idClasificacionConac_nuevaLinea','color2  form-control');alert('idClasificacionConac_nuevaLinea');bandera=1; return false;}
 if (idClasificacion==''){cambiarClase('idClasificacion_nuevaLinea','color2  form-control');alert('idClasificacion_nuevaLinea');bandera=1; return false;}
 if (descripcion==''){cambiarClase('descripcion_nuevaLinea','color2  form-control');alert('descripcion_nuevaLinea');bandera=1; return false;}
 if (marca==''){cambiarClase('marca_nuevaLinea','color2  form-control');alert('marca_nuevaLinea');bandera=1; return false;}
 if (modelo==''){cambiarClase('modelo_nuevaLinea','color2  form-control');alert('modelo_nuevaLinea');bandera=1; return false;}
 if (numeroSerie==''){cambiarClase('numeroSerie_nuevaLinea','color2  form-control');alert('numeroSerie_nuevaLinea');bandera=1; return false;}
 if (costo==''){cambiarClase('costo_nuevaLinea','color2  form-control');alert('costo_nuevaLinea');bandera=1; return false;}
 if (idEstadoFisico==''){cambiarClase('idEstadoFisico_nuevaLinea','color2  form-control');alert('idEstadoFisico_nuevaLinea');bandera=1; return false;}
 if (idResguardableInventariable==''){cambiarClase('idResguardableInventariable_nuevaLinea','color2  form-control');alert('idResguardableInventariable_nuevaLinea');bandera=1; return false;}
	/* VALIDACIONES */

	/*Verifica si algun campo de captura se encuentra vacio*/					
		if (bandera==1){alert('campos incompletos');return false;}
	/*Verifica si algun campo de captura se encuentra vacio*/					
	
		ajax.open('POST', 'lib/php/modificar_etiquetaMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_modificar_etiqueta= JSON.parse(ajax.responseText);
															if (respuesta_modificar_etiqueta.RESPUESTA=='REGISTRO_EXITOSO'){alert('El registro se realizo con éxito');location.reload();}
															_('mensajesRetorno').innerHTML=ajax.responseText;
									}	
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send(
					
 'id= '+ id +
 '&numInvSCG= '+ numInvSCG +
 '&idCatalogoEstadoEncontrado= '+ idCatalogoEstadoEncontrado +
 '&idClasificacionConac= '+ idClasificacionConac +
 '&idClasificacion= '+ idClasificacion +
 '&descripcion= '+ descripcion +
 '&marca= '+ marca +
 '&modelo= '+ modelo +
 '&numeroSerie= '+ numeroSerie +
 '&costo= '+ costo +
 '&idEstadoFisico= '+ idEstadoFisico +
 '&idResguardableInventariable= '+ idResguardableInventariable +'&accion=CF2M'
				
				);
}
/* NUEVA LA LINEA  */





		</script>
		<!-- SCRIPT LINEA EDITABLE -->

		</head>
		<body>
		
		<div class="comoLinkAlternativo" on="tap:formulario_nuevaLinea.toggle" style='padding:10px;width:150px;' ><span class ='icon icon-plus-circle '></span></div>
		
		<!-- FORMULARIO NUEVA LINEA -->
		<amp-sidebar id='formulario_nuevaLinea' layout='nodisplay' side='left'>
			<section>
				<fieldset>
				<legend class='legends'><span class='icon icon-lapiz'></span></legend>
					
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='id_nuevaLinea'>id</label>
							<input type='text' id='id_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='numInvSCG_nuevaLinea'>numInvSCG</label>
							<input type='text' id='numInvSCG_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='idCatalogoEstadoEncontrado_nuevaLinea'>idCatalogoEstadoEncontrado</label>
							<input type='text' id='idCatalogoEstadoEncontrado_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='idClasificacionConac_nuevaLinea'>idClasificacionConac</label>
							<input type='text' id='idClasificacionConac_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='idClasificacion_nuevaLinea'>idClasificacion</label>
							<input type='text' id='idClasificacion_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='descripcion_nuevaLinea'>descripcion</label>
							<input type='text' id='descripcion_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='marca_nuevaLinea'>marca</label>
							<input type='text' id='marca_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='modelo_nuevaLinea'>modelo</label>
							<input type='text' id='modelo_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='numeroSerie_nuevaLinea'>numeroSerie</label>
							<input type='text' id='numeroSerie_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='costo_nuevaLinea'>costo</label>
							<input type='text' id='costo_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='idEstadoFisico_nuevaLinea'>idEstadoFisico</label>
							<input type='text' id='idEstadoFisico_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='idResguardableInventariable_nuevaLinea'>idResguardableInventariable</label>
							<input type='text' id='idResguardableInventariable_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
					
					<div class='feature'>
						<div class='span7' style='text-align:left;' >
								<fieldset style='margin-top:50px; padding-right:30px;'>
									<span class='comoLink botonSubmit' onClick='validarFormularioNuevaLinea_modificar_etiqueta();'>Guardar nuevo registro</span>
								</fieldset>
							</div>
						</div>
					</div>
				</fieldset>
			</section>
	</amp-sidebar>
					
	<!-- FORMULARIO NUEVA LINEA -->

		<center><h1>No contiene registros</h1></center>
		<hr>
eof;
		}
				
?>
