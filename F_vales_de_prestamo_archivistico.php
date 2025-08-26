
<?php
/*Requisito para validar sesion */
include("lib/php/variablesEntorno.php");
session_name("$nombreSesion"); /* ACTRUALIZAR MEDIANTE VARIABLES DE ENTORNO */
session_start();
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
$nombreTabla="vales_de_prestamo_archivistico";
$comando = "SELECT id,fechaPrestamo,organoTecnicoAdministrativo,tripoPrestamo,motivoPrestamo,nombreResguardante,cargoResguardante,adscripcionResguardante,noExpedienteResguardante,correoElectronicoResguardante,telefonoExtension,procedenciaPersonaExterna,datosExpediende_numero,datosExpediende_codigoClasificacionArchivistica,datosExpediende_DescripcionDelExpediente,datosExpediende_numeroFojas,datosExpediende_observaciones,datosExpediende_totalExpedientes,datosExpediende_nombreYfirma,datosExpediende_autorizaNombreFirma,valeDevolucion_Observaciones,valeDevolucion_fechaDevolucion,valeDevolucion_fechaProrroga,valeDevolucion_nombreFirmaQuienEntrega,valeDevolucion_NombreFirmaQuienRecibe,estatus FROM $nombreTabla";
$consulta = mysqli_query($conexionMySQL,$comando) or die(mysqli_error($conexionMySQL));
$totalLineas = mysqli_num_rows($consulta);


if ($totalLineas> 0) {
		
print<<<eof

	<!-- SCRIPT LINEA EDITABLE -->
	<script>
	/*LEER VALORES GUARDADOS PREVIAMENTE*/	
	function modificarFormulario_vales_de_prestamo_archivistico(idTabla){
		var ajax=funcionAjax();
		bandera=0;
		_('idTabla').value=idTabla;

	/* VALIDACIONES */
		if (idTabla==''){bandera=1; return false;}
	/* VALIDACIONES */
	
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
		if (bandera==1){alert('proporcione el Identificador ');return false;}
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
	
	
		ajax.open('POST', 'lib/php/CRUD_vales_de_prestamo_archivistico.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_vales_de_prestamo_archivistico= JSON.parse(ajax.responseText);
															_('mensajesRetorno').innerHTML=ajax.responseText;
															
															_('fechaPrestamo_valor_original').value=respuesta_vales_de_prestamo_archivistico.fechaPrestamo;
															_('organoTecnicoAdministrativo_valor_original').value=respuesta_vales_de_prestamo_archivistico.organoTecnicoAdministrativo;
															_('tripoPrestamo_valor_original').value=respuesta_vales_de_prestamo_archivistico.tripoPrestamo;
															_('motivoPrestamo_valor_original').value=respuesta_vales_de_prestamo_archivistico.motivoPrestamo;
															_('nombreResguardante_valor_original').value=respuesta_vales_de_prestamo_archivistico.nombreResguardante;
															_('cargoResguardante_valor_original').value=respuesta_vales_de_prestamo_archivistico.cargoResguardante;
															_('adscripcionResguardante_valor_original').value=respuesta_vales_de_prestamo_archivistico.adscripcionResguardante;
															_('noExpedienteResguardante_valor_original').value=respuesta_vales_de_prestamo_archivistico.noExpedienteResguardante;
															_('correoElectronicoResguardante_valor_original').value=respuesta_vales_de_prestamo_archivistico.correoElectronicoResguardante;
															_('telefonoExtension_valor_original').value=respuesta_vales_de_prestamo_archivistico.telefonoExtension;
															_('procedenciaPersonaExterna_valor_original').value=respuesta_vales_de_prestamo_archivistico.procedenciaPersonaExterna;
															_('datosExpediende_numero_valor_original').value=respuesta_vales_de_prestamo_archivistico.datosExpediende_numero;
															_('datosExpediende_codigoClasificacionArchivistica_valor_original').value=respuesta_vales_de_prestamo_archivistico.datosExpediende_codigoClasificacionArchivistica;
															_('datosExpediende_DescripcionDelExpediente_valor_original').value=respuesta_vales_de_prestamo_archivistico.datosExpediende_DescripcionDelExpediente;
															_('datosExpediende_numeroFojas_valor_original').value=respuesta_vales_de_prestamo_archivistico.datosExpediende_numeroFojas;
															_('datosExpediende_observaciones_valor_original').value=respuesta_vales_de_prestamo_archivistico.datosExpediende_observaciones;
															_('datosExpediende_totalExpedientes_valor_original').value=respuesta_vales_de_prestamo_archivistico.datosExpediende_totalExpedientes;
															_('datosExpediende_nombreYfirma_valor_original').value=respuesta_vales_de_prestamo_archivistico.datosExpediende_nombreYfirma;
															_('datosExpediende_autorizaNombreFirma_valor_original').value=respuesta_vales_de_prestamo_archivistico.datosExpediende_autorizaNombreFirma;
															_('valeDevolucion_Observaciones_valor_original').value=respuesta_vales_de_prestamo_archivistico.valeDevolucion_Observaciones;
															_('valeDevolucion_fechaDevolucion_valor_original').value=respuesta_vales_de_prestamo_archivistico.valeDevolucion_fechaDevolucion;
															_('valeDevolucion_fechaProrroga_valor_original').value=respuesta_vales_de_prestamo_archivistico.valeDevolucion_fechaProrroga;
															_('valeDevolucion_nombreFirmaQuienEntrega_valor_original').value=respuesta_vales_de_prestamo_archivistico.valeDevolucion_nombreFirmaQuienEntrega;
															_('valeDevolucion_NombreFirmaQuienRecibe_valor_original').value=respuesta_vales_de_prestamo_archivistico.valeDevolucion_NombreFirmaQuienRecibe;
															_('estatus_valor_original').value=respuesta_vales_de_prestamo_archivistico.estatus;
									}
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send('idTabla= '+ idTabla+'&accion=BF2M');
	}//FIN de la funcion modificarFormulario_
	/*LEER*/
	
	
	/*ELIMINAR LINEA SELECCIONADA*/	
	function eliminarLinea_vales_de_prestamo_archivistico(){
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
	
	
		ajax.open('POST', 'lib/php/CRUD_vales_de_prestamo_archivistico.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_vales_de_prestamo_archivistico= JSON.parse(ajax.responseText);
															
															if (respuesta_vales_de_prestamo_archivistico.RESPUESTA=='BORRADO_EXITOSO'){alert('La línea se ha elimando de manera exitosa');location.reload();}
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
	function guardarModificarFormulario_vales_de_prestamo_archivistico(){
		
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
	
	
		ajax.open('POST', 'lib/php/CRUD_vales_de_prestamo_archivistico.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															//alert(ajax.responseText);
															respuesta_vales_de_prestamo_archivistico= JSON.parse(ajax.responseText);
															if (respuesta_vales_de_prestamo_archivistico.RESPUESTA=='MODIFICACION_EXITOSA'){alert('Cambios realizados con éxito');location.reload();}
															else{alert('NO SE REALIZO EL CAMBIO');}
															_('mensajesRetorno').innerHTML=ajax.responseText;
		
										}
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send(
				'accion=xE2M'+
				'&idTabla='+idTabla + 
					'&fechaPrestamo_nuevoValor='+_('fechaPrestamo_valor_original').value+
					'&organoTecnicoAdministrativo_nuevoValor='+_('organoTecnicoAdministrativo_valor_original').value+
					'&tripoPrestamo_nuevoValor='+_('tripoPrestamo_valor_original').value+
					'&motivoPrestamo_nuevoValor='+_('motivoPrestamo_valor_original').value+
					'&nombreResguardante_nuevoValor='+_('nombreResguardante_valor_original').value+
					'&cargoResguardante_nuevoValor='+_('cargoResguardante_valor_original').value+
					'&adscripcionResguardante_nuevoValor='+_('adscripcionResguardante_valor_original').value+
					'&noExpedienteResguardante_nuevoValor='+_('noExpedienteResguardante_valor_original').value+
					'&correoElectronicoResguardante_nuevoValor='+_('correoElectronicoResguardante_valor_original').value+
					'&telefonoExtension_nuevoValor='+_('telefonoExtension_valor_original').value+
					'&procedenciaPersonaExterna_nuevoValor='+_('procedenciaPersonaExterna_valor_original').value+
					'&datosExpediende_numero_nuevoValor='+_('datosExpediende_numero_valor_original').value+
					'&datosExpediende_codigoClasificacionArchivistica_nuevoValor='+_('datosExpediende_codigoClasificacionArchivistica_valor_original').value+
					'&datosExpediende_DescripcionDelExpediente_nuevoValor='+_('datosExpediende_DescripcionDelExpediente_valor_original').value+
					'&datosExpediende_numeroFojas_nuevoValor='+_('datosExpediende_numeroFojas_valor_original').value+
					'&datosExpediende_observaciones_nuevoValor='+_('datosExpediende_observaciones_valor_original').value+
					'&datosExpediende_totalExpedientes_nuevoValor='+_('datosExpediende_totalExpedientes_valor_original').value+
					'&datosExpediende_nombreYfirma_nuevoValor='+_('datosExpediende_nombreYfirma_valor_original').value+
					'&datosExpediende_autorizaNombreFirma_nuevoValor='+_('datosExpediende_autorizaNombreFirma_valor_original').value+
					'&valeDevolucion_Observaciones_nuevoValor='+_('valeDevolucion_Observaciones_valor_original').value+
					'&valeDevolucion_fechaDevolucion_nuevoValor='+_('valeDevolucion_fechaDevolucion_valor_original').value+
					'&valeDevolucion_fechaProrroga_nuevoValor='+_('valeDevolucion_fechaProrroga_valor_original').value+
					'&valeDevolucion_nombreFirmaQuienEntrega_nuevoValor='+_('valeDevolucion_nombreFirmaQuienEntrega_valor_original').value+
					'&valeDevolucion_NombreFirmaQuienRecibe_nuevoValor='+_('valeDevolucion_NombreFirmaQuienRecibe_valor_original').value+
					'&estatus_nuevoValor='+_('estatus_valor_original').value
		);
	}
/* FIN de la funcion guardarModificarFormulario_ */

	
/* NUEVA LA LINEA  */
	function validarFormularioNuevaLinea_vales_de_prestamo_archivistico(){
	var ajax=funcionAjax();
	bandera=0;

	/* OBJETOS */ 
		
 fechaPrestamo= _('fechaPrestamo_nuevaLinea').value;
 organoTecnicoAdministrativo= _('organoTecnicoAdministrativo_nuevaLinea').value;
 tripoPrestamo= _('tripoPrestamo_nuevaLinea').value;
 motivoPrestamo= _('motivoPrestamo_nuevaLinea').value;
 nombreResguardante= _('nombreResguardante_nuevaLinea').value;
 cargoResguardante= _('cargoResguardante_nuevaLinea').value;
 adscripcionResguardante= _('adscripcionResguardante_nuevaLinea').value;
 noExpedienteResguardante= _('noExpedienteResguardante_nuevaLinea').value;
 correoElectronicoResguardante= _('correoElectronicoResguardante_nuevaLinea').value;
 telefonoExtension= _('telefonoExtension_nuevaLinea').value;
 procedenciaPersonaExterna= _('procedenciaPersonaExterna_nuevaLinea').value;
 datosExpediende_numero= _('datosExpediende_numero_nuevaLinea').value;
 datosExpediende_codigoClasificacionArchivistica= _('datosExpediende_codigoClasificacionArchivistica_nuevaLinea').value;
 datosExpediende_DescripcionDelExpediente= _('datosExpediende_DescripcionDelExpediente_nuevaLinea').value;
 datosExpediende_numeroFojas= _('datosExpediende_numeroFojas_nuevaLinea').value;
 datosExpediende_observaciones= _('datosExpediende_observaciones_nuevaLinea').value;
 datosExpediende_totalExpedientes= _('datosExpediende_totalExpedientes_nuevaLinea').value;
 datosExpediende_nombreYfirma= _('datosExpediende_nombreYfirma_nuevaLinea').value;
 datosExpediende_autorizaNombreFirma= _('datosExpediende_autorizaNombreFirma_nuevaLinea').value;
 valeDevolucion_Observaciones= _('valeDevolucion_Observaciones_nuevaLinea').value;
 valeDevolucion_fechaDevolucion= _('valeDevolucion_fechaDevolucion_nuevaLinea').value;
 valeDevolucion_fechaProrroga= _('valeDevolucion_fechaProrroga_nuevaLinea').value;
 valeDevolucion_nombreFirmaQuienEntrega= _('valeDevolucion_nombreFirmaQuienEntrega_nuevaLinea').value;
 valeDevolucion_NombreFirmaQuienRecibe= _('valeDevolucion_NombreFirmaQuienRecibe_nuevaLinea').value;
 estatus= _('estatus_nuevaLinea').value;
	/* OBJETOS */ 
			
	/* VALIDACIONES */
		
 if (fechaPrestamo==''){cambiarClase('fechaPrestamo_nuevaLinea','color2  form-control');alert('fechaPrestamo_nuevaLinea');bandera=1; return false;}
 if (organoTecnicoAdministrativo==''){cambiarClase('organoTecnicoAdministrativo_nuevaLinea','color2  form-control');alert('organoTecnicoAdministrativo_nuevaLinea');bandera=1; return false;}
 if (tripoPrestamo==''){cambiarClase('tripoPrestamo_nuevaLinea','color2  form-control');alert('tripoPrestamo_nuevaLinea');bandera=1; return false;}
 if (motivoPrestamo==''){cambiarClase('motivoPrestamo_nuevaLinea','color2  form-control');alert('motivoPrestamo_nuevaLinea');bandera=1; return false;}
 if (nombreResguardante==''){cambiarClase('nombreResguardante_nuevaLinea','color2  form-control');alert('nombreResguardante_nuevaLinea');bandera=1; return false;}
 if (cargoResguardante==''){cambiarClase('cargoResguardante_nuevaLinea','color2  form-control');alert('cargoResguardante_nuevaLinea');bandera=1; return false;}
 if (adscripcionResguardante==''){cambiarClase('adscripcionResguardante_nuevaLinea','color2  form-control');alert('adscripcionResguardante_nuevaLinea');bandera=1; return false;}
 if (noExpedienteResguardante==''){cambiarClase('noExpedienteResguardante_nuevaLinea','color2  form-control');alert('noExpedienteResguardante_nuevaLinea');bandera=1; return false;}
 if (correoElectronicoResguardante==''){cambiarClase('correoElectronicoResguardante_nuevaLinea','color2  form-control');alert('correoElectronicoResguardante_nuevaLinea');bandera=1; return false;}
 if (telefonoExtension==''){cambiarClase('telefonoExtension_nuevaLinea','color2  form-control');alert('telefonoExtension_nuevaLinea');bandera=1; return false;}
 if (procedenciaPersonaExterna==''){cambiarClase('procedenciaPersonaExterna_nuevaLinea','color2  form-control');alert('procedenciaPersonaExterna_nuevaLinea');bandera=1; return false;}
 if (datosExpediende_numero==''){cambiarClase('datosExpediende_numero_nuevaLinea','color2  form-control');alert('datosExpediende_numero_nuevaLinea');bandera=1; return false;}
 if (datosExpediende_codigoClasificacionArchivistica==''){cambiarClase('datosExpediende_codigoClasificacionArchivistica_nuevaLinea','color2  form-control');alert('datosExpediende_codigoClasificacionArchivistica_nuevaLinea');bandera=1; return false;}
 if (datosExpediende_DescripcionDelExpediente==''){cambiarClase('datosExpediende_DescripcionDelExpediente_nuevaLinea','color2  form-control');alert('datosExpediende_DescripcionDelExpediente_nuevaLinea');bandera=1; return false;}
 if (datosExpediende_numeroFojas==''){cambiarClase('datosExpediende_numeroFojas_nuevaLinea','color2  form-control');alert('datosExpediende_numeroFojas_nuevaLinea');bandera=1; return false;}
 if (datosExpediende_observaciones==''){cambiarClase('datosExpediende_observaciones_nuevaLinea','color2  form-control');alert('datosExpediende_observaciones_nuevaLinea');bandera=1; return false;}
 if (datosExpediende_totalExpedientes==''){cambiarClase('datosExpediende_totalExpedientes_nuevaLinea','color2  form-control');alert('datosExpediende_totalExpedientes_nuevaLinea');bandera=1; return false;}
 if (datosExpediende_nombreYfirma==''){cambiarClase('datosExpediende_nombreYfirma_nuevaLinea','color2  form-control');alert('datosExpediende_nombreYfirma_nuevaLinea');bandera=1; return false;}
 if (datosExpediende_autorizaNombreFirma==''){cambiarClase('datosExpediende_autorizaNombreFirma_nuevaLinea','color2  form-control');alert('datosExpediende_autorizaNombreFirma_nuevaLinea');bandera=1; return false;}
 if (valeDevolucion_Observaciones==''){cambiarClase('valeDevolucion_Observaciones_nuevaLinea','color2  form-control');alert('valeDevolucion_Observaciones_nuevaLinea');bandera=1; return false;}
 if (valeDevolucion_fechaDevolucion==''){cambiarClase('valeDevolucion_fechaDevolucion_nuevaLinea','color2  form-control');alert('valeDevolucion_fechaDevolucion_nuevaLinea');bandera=1; return false;}
 if (valeDevolucion_fechaProrroga==''){cambiarClase('valeDevolucion_fechaProrroga_nuevaLinea','color2  form-control');alert('valeDevolucion_fechaProrroga_nuevaLinea');bandera=1; return false;}
 if (valeDevolucion_nombreFirmaQuienEntrega==''){cambiarClase('valeDevolucion_nombreFirmaQuienEntrega_nuevaLinea','color2  form-control');alert('valeDevolucion_nombreFirmaQuienEntrega_nuevaLinea');bandera=1; return false;}
 if (valeDevolucion_NombreFirmaQuienRecibe==''){cambiarClase('valeDevolucion_NombreFirmaQuienRecibe_nuevaLinea','color2  form-control');alert('valeDevolucion_NombreFirmaQuienRecibe_nuevaLinea');bandera=1; return false;}
 if (estatus==''){cambiarClase('estatus_nuevaLinea','color2  form-control');alert('estatus_nuevaLinea');bandera=1; return false;}
	/* VALIDACIONES */

	/*Verifica si algun campo de captura se encuentra vacio*/					
		if (bandera==1){alert('campos incompletos');return false;}
	/*Verifica si algun campo de captura se encuentra vacio*/					
	
		ajax.open('POST', 'lib/php/vales_de_prestamo_archivisticoMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_vales_de_prestamo_archivistico= JSON.parse(ajax.responseText);
															if (respuesta_vales_de_prestamo_archivistico.RESPUESTA=='REGISTRO_EXITOSO'){alert('El registro se realizo con éxito');location.reload();}
															_('mensajesRetorno').innerHTML=ajax.responseText;
									}	
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send(
					
 'fechaPrestamo= '+ fechaPrestamo +
 '&organoTecnicoAdministrativo= '+ organoTecnicoAdministrativo +
 '&tripoPrestamo= '+ tripoPrestamo +
 '&motivoPrestamo= '+ motivoPrestamo +
 '&nombreResguardante= '+ nombreResguardante +
 '&cargoResguardante= '+ cargoResguardante +
 '&adscripcionResguardante= '+ adscripcionResguardante +
 '&noExpedienteResguardante= '+ noExpedienteResguardante +
 '&correoElectronicoResguardante= '+ correoElectronicoResguardante +
 '&telefonoExtension= '+ telefonoExtension +
 '&procedenciaPersonaExterna= '+ procedenciaPersonaExterna +
 '&datosExpediende_numero= '+ datosExpediende_numero +
 '&datosExpediende_codigoClasificacionArchivistica= '+ datosExpediende_codigoClasificacionArchivistica +
 '&datosExpediende_DescripcionDelExpediente= '+ datosExpediende_DescripcionDelExpediente +
 '&datosExpediende_numeroFojas= '+ datosExpediende_numeroFojas +
 '&datosExpediende_observaciones= '+ datosExpediende_observaciones +
 '&datosExpediende_totalExpedientes= '+ datosExpediende_totalExpedientes +
 '&datosExpediende_nombreYfirma= '+ datosExpediende_nombreYfirma +
 '&datosExpediende_autorizaNombreFirma= '+ datosExpediende_autorizaNombreFirma +
 '&valeDevolucion_Observaciones= '+ valeDevolucion_Observaciones +
 '&valeDevolucion_fechaDevolucion= '+ valeDevolucion_fechaDevolucion +
 '&valeDevolucion_fechaProrroga= '+ valeDevolucion_fechaProrroga +
 '&valeDevolucion_nombreFirmaQuienEntrega= '+ valeDevolucion_nombreFirmaQuienEntrega +
 '&valeDevolucion_NombreFirmaQuienRecibe= '+ valeDevolucion_NombreFirmaQuienRecibe +
 '&estatus= '+ estatus +'&accion=CF2M'
				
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
			<h1>VALE DE PRÉSTAMO ARCHIVO HISTÓRICO Y CONSULTA PÚBLICA</h1>
			<legend class='legends'>DESCRIPCIÓN</legend>
			<div class="comoLinkAlternativo" on="tap:formulario_nuevaLinea.toggle" style='padding:10px;width:150px;' ><span class ='icon icon-plus-circle '></span></div>
		</center>
	</div>
	
	 	<div class=' table-responsive'><table class='table content content-width'><tr><th style='background-color:#353535; color:#ffffff;padding:12pt;'></th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>fechaPrestamo</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>organoTecnicoAdministrativo</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>tripoPrestamo</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>motivoPrestamo</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>nombreResguardante</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>cargoResguardante</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>adscripcionResguardante</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>noExpedienteResguardante</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>correoElectronicoResguardante</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>telefonoExtension</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>procedenciaPersonaExterna</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>datosExpediende_numero</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>datosExpediende_codigoClasificacionArchivistica</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>datosExpediende_DescripcionDelExpediente</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>datosExpediende_numeroFojas</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>datosExpediende_observaciones</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>datosExpediende_totalExpedientes</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>datosExpediende_nombreYfirma</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>datosExpediende_autorizaNombreFirma</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>valeDevolucion_Observaciones</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>valeDevolucion_fechaDevolucion</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>valeDevolucion_fechaProrroga</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>valeDevolucion_nombreFirmaQuienEntrega</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>valeDevolucion_NombreFirmaQuienRecibe</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>estatus</th></tr>
eof;
		
	$i=0;
	$color=0;
					
	while ($columnas = mysqli_fetch_assoc($consulta)) {
			$i++;
			
		$idTabla=$columnas['id'];
		$idTabla=codificarV4($idTabla);
	$fechaPrestamo=$columnas["fechaPrestamo"];
$organoTecnicoAdministrativo=$columnas["organoTecnicoAdministrativo"];
$tripoPrestamo=$columnas["tripoPrestamo"];
$motivoPrestamo=$columnas["motivoPrestamo"];
$nombreResguardante=$columnas["nombreResguardante"];
$cargoResguardante=$columnas["cargoResguardante"];
$adscripcionResguardante=$columnas["adscripcionResguardante"];
$noExpedienteResguardante=$columnas["noExpedienteResguardante"];
$correoElectronicoResguardante=$columnas["correoElectronicoResguardante"];
$telefonoExtension=$columnas["telefonoExtension"];
$procedenciaPersonaExterna=$columnas["procedenciaPersonaExterna"];
$datosExpediende_numero=$columnas["datosExpediende_numero"];
$datosExpediende_codigoClasificacionArchivistica=$columnas["datosExpediende_codigoClasificacionArchivistica"];
$datosExpediende_DescripcionDelExpediente=$columnas["datosExpediende_DescripcionDelExpediente"];
$datosExpediende_numeroFojas=$columnas["datosExpediende_numeroFojas"];
$datosExpediende_observaciones=$columnas["datosExpediende_observaciones"];
$datosExpediende_totalExpedientes=$columnas["datosExpediende_totalExpedientes"];
$datosExpediende_nombreYfirma=$columnas["datosExpediende_nombreYfirma"];
$datosExpediende_autorizaNombreFirma=$columnas["datosExpediende_autorizaNombreFirma"];
$valeDevolucion_Observaciones=$columnas["valeDevolucion_Observaciones"];
$valeDevolucion_fechaDevolucion=$columnas["valeDevolucion_fechaDevolucion"];
$valeDevolucion_fechaProrroga=$columnas["valeDevolucion_fechaProrroga"];
$valeDevolucion_nombreFirmaQuienEntrega=$columnas["valeDevolucion_nombreFirmaQuienEntrega"];
$valeDevolucion_NombreFirmaQuienRecibe=$columnas["valeDevolucion_NombreFirmaQuienRecibe"];
$estatus=$columnas["estatus"];

			echo"<tr class='divs'><td>$i <span class='icon icon-lapiz comoLink' onclick=\"modificarFormulario_vales_de_prestamo_archivistico('$idTabla')\" on='tap:formulario.toggle' ></span></td><td  align='center'>$fechaPrestamo</td><td  align='center'>$organoTecnicoAdministrativo</td><td  align='center'>$tripoPrestamo</td><td  align='center'>$motivoPrestamo</td><td  align='center'>$nombreResguardante</td><td  align='center'>$cargoResguardante</td><td  align='center'>$adscripcionResguardante</td><td  align='center'>$noExpedienteResguardante</td><td  align='center'>$correoElectronicoResguardante</td><td  align='center'>$telefonoExtension</td><td  align='center'>$procedenciaPersonaExterna</td><td  align='center'>$datosExpediende_numero</td><td  align='center'>$datosExpediende_codigoClasificacionArchivistica</td><td  align='center'>$datosExpediende_DescripcionDelExpediente</td><td  align='center'>$datosExpediende_numeroFojas</td><td  align='center'>$datosExpediende_observaciones</td><td  align='center'>$datosExpediende_totalExpedientes</td><td  align='center'>$datosExpediende_nombreYfirma</td><td  align='center'>$datosExpediende_autorizaNombreFirma</td><td  align='center'>$valeDevolucion_Observaciones</td><td  align='center'>$valeDevolucion_fechaDevolucion</td><td  align='center'>$valeDevolucion_fechaProrroga</td><td  align='center'>$valeDevolucion_nombreFirmaQuienEntrega</td><td  align='center'>$valeDevolucion_NombreFirmaQuienRecibe</td><td  align='center'>$estatus</td><tr>";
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
					<legend class='legends'><span class='icon icon-lapiz'></span> Datos a modificar  <div onclick='eliminarLinea_vales_de_prestamo_archivistico();' align='right' class='comoLinkAlternativo' style=' width:40px; ' ><span class='icon icon-cross-circle '></span></div></legend>
						<input type='text' id='idTabla'>
						<div class='features'>
							
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='fechaPrestamo_valor_original'>fechaPrestamo</label>
				<input type='text' id='fechaPrestamo_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='organoTecnicoAdministrativo_valor_original'>organoTecnicoAdministrativo</label>
				<input type='text' id='organoTecnicoAdministrativo_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='tripoPrestamo_valor_original'>tripoPrestamo</label>
				<input type='text' id='tripoPrestamo_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='motivoPrestamo_valor_original'>motivoPrestamo</label>
				<input type='text' id='motivoPrestamo_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='nombreResguardante_valor_original'>nombreResguardante</label>
				<input type='text' id='nombreResguardante_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='cargoResguardante_valor_original'>cargoResguardante</label>
				<input type='text' id='cargoResguardante_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='adscripcionResguardante_valor_original'>adscripcionResguardante</label>
				<input type='text' id='adscripcionResguardante_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='noExpedienteResguardante_valor_original'>noExpedienteResguardante</label>
				<input type='text' id='noExpedienteResguardante_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='correoElectronicoResguardante_valor_original'>correoElectronicoResguardante</label>
				<input type='text' id='correoElectronicoResguardante_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='telefonoExtension_valor_original'>telefonoExtension</label>
				<input type='text' id='telefonoExtension_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='procedenciaPersonaExterna_valor_original'>procedenciaPersonaExterna</label>
				<input type='text' id='procedenciaPersonaExterna_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='datosExpediende_numero_valor_original'>datosExpediende_numero</label>
				<input type='text' id='datosExpediende_numero_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='datosExpediende_codigoClasificacionArchivistica_valor_original'>datosExpediende_codigoClasificacionArchivistica</label>
				<input type='text' id='datosExpediende_codigoClasificacionArchivistica_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='datosExpediende_DescripcionDelExpediente_valor_original'>datosExpediende_DescripcionDelExpediente</label>
				<input type='text' id='datosExpediende_DescripcionDelExpediente_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='datosExpediende_numeroFojas_valor_original'>datosExpediende_numeroFojas</label>
				<input type='text' id='datosExpediende_numeroFojas_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='datosExpediende_observaciones_valor_original'>datosExpediende_observaciones</label>
				<input type='text' id='datosExpediende_observaciones_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='datosExpediende_totalExpedientes_valor_original'>datosExpediende_totalExpedientes</label>
				<input type='text' id='datosExpediende_totalExpedientes_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='datosExpediende_nombreYfirma_valor_original'>datosExpediende_nombreYfirma</label>
				<input type='text' id='datosExpediende_nombreYfirma_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='datosExpediende_autorizaNombreFirma_valor_original'>datosExpediende_autorizaNombreFirma</label>
				<input type='text' id='datosExpediende_autorizaNombreFirma_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='valeDevolucion_Observaciones_valor_original'>valeDevolucion_Observaciones</label>
				<input type='text' id='valeDevolucion_Observaciones_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='valeDevolucion_fechaDevolucion_valor_original'>valeDevolucion_fechaDevolucion</label>
				<input type='text' id='valeDevolucion_fechaDevolucion_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='valeDevolucion_fechaProrroga_valor_original'>valeDevolucion_fechaProrroga</label>
				<input type='text' id='valeDevolucion_fechaProrroga_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='valeDevolucion_nombreFirmaQuienEntrega_valor_original'>valeDevolucion_nombreFirmaQuienEntrega</label>
				<input type='text' id='valeDevolucion_nombreFirmaQuienEntrega_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='valeDevolucion_NombreFirmaQuienRecibe_valor_original'>valeDevolucion_NombreFirmaQuienRecibe</label>
				<input type='text' id='valeDevolucion_NombreFirmaQuienRecibe_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='estatus_valor_original'>estatus</label>
				<input type='text' id='estatus_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
							
							
							<div class='feature'>
								<div class='span7' style='text-align:left;' >
									<fieldset style='margin-top:50px; padding-right:30px;'>
										<span class='comoLink botonSubmit' onClick='guardarModificarFormulario_vales_de_prestamo_archivistico();'>Guardar cambios</span>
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
							<label for='fechaPrestamo_nuevaLinea'>fechaPrestamo</label>
							<input type='text' id='fechaPrestamo_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='organoTecnicoAdministrativo_nuevaLinea'>organoTecnicoAdministrativo</label>
							<input type='text' id='organoTecnicoAdministrativo_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='tripoPrestamo_nuevaLinea'>tripoPrestamo</label>
							<input type='text' id='tripoPrestamo_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='motivoPrestamo_nuevaLinea'>motivoPrestamo</label>
							<input type='text' id='motivoPrestamo_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='nombreResguardante_nuevaLinea'>nombreResguardante</label>
							<input type='text' id='nombreResguardante_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='cargoResguardante_nuevaLinea'>cargoResguardante</label>
							<input type='text' id='cargoResguardante_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='adscripcionResguardante_nuevaLinea'>adscripcionResguardante</label>
							<input type='text' id='adscripcionResguardante_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='noExpedienteResguardante_nuevaLinea'>noExpedienteResguardante</label>
							<input type='text' id='noExpedienteResguardante_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='correoElectronicoResguardante_nuevaLinea'>correoElectronicoResguardante</label>
							<input type='text' id='correoElectronicoResguardante_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='telefonoExtension_nuevaLinea'>telefonoExtension</label>
							<input type='text' id='telefonoExtension_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='procedenciaPersonaExterna_nuevaLinea'>procedenciaPersonaExterna</label>
							<input type='text' id='procedenciaPersonaExterna_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='datosExpediende_numero_nuevaLinea'>datosExpediende_numero</label>
							<input type='text' id='datosExpediende_numero_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='datosExpediende_codigoClasificacionArchivistica_nuevaLinea'>datosExpediende_codigoClasificacionArchivistica</label>
							<input type='text' id='datosExpediende_codigoClasificacionArchivistica_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='datosExpediende_DescripcionDelExpediente_nuevaLinea'>datosExpediende_DescripcionDelExpediente</label>
							<input type='text' id='datosExpediende_DescripcionDelExpediente_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='datosExpediende_numeroFojas_nuevaLinea'>datosExpediende_numeroFojas</label>
							<input type='text' id='datosExpediende_numeroFojas_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='datosExpediende_observaciones_nuevaLinea'>datosExpediende_observaciones</label>
							<input type='text' id='datosExpediende_observaciones_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='datosExpediende_totalExpedientes_nuevaLinea'>datosExpediende_totalExpedientes</label>
							<input type='text' id='datosExpediende_totalExpedientes_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='datosExpediende_nombreYfirma_nuevaLinea'>datosExpediende_nombreYfirma</label>
							<input type='text' id='datosExpediende_nombreYfirma_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='datosExpediende_autorizaNombreFirma_nuevaLinea'>datosExpediende_autorizaNombreFirma</label>
							<input type='text' id='datosExpediende_autorizaNombreFirma_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='valeDevolucion_Observaciones_nuevaLinea'>valeDevolucion_Observaciones</label>
							<input type='text' id='valeDevolucion_Observaciones_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='valeDevolucion_fechaDevolucion_nuevaLinea'>valeDevolucion_fechaDevolucion</label>
							<input type='text' id='valeDevolucion_fechaDevolucion_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='valeDevolucion_fechaProrroga_nuevaLinea'>valeDevolucion_fechaProrroga</label>
							<input type='text' id='valeDevolucion_fechaProrroga_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='valeDevolucion_nombreFirmaQuienEntrega_nuevaLinea'>valeDevolucion_nombreFirmaQuienEntrega</label>
							<input type='text' id='valeDevolucion_nombreFirmaQuienEntrega_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='valeDevolucion_NombreFirmaQuienRecibe_nuevaLinea'>valeDevolucion_NombreFirmaQuienRecibe</label>
							<input type='text' id='valeDevolucion_NombreFirmaQuienRecibe_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='estatus_nuevaLinea'>estatus</label>
							<input type='text' id='estatus_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
					
					<div class='feature'>
						<div class='span7' style='text-align:left;' >
								<fieldset style='margin-top:50px; padding-right:30px;'>
									<span class='comoLink botonSubmit' onClick='validarFormularioNuevaLinea_vales_de_prestamo_archivistico();'>Guardar nuevo registro</span>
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
/*Requisito para validar sesion */
include("lib/php/variablesEntorno.php");
session_name("$nombreSesion"); /* ACTRUALIZAR MEDIANTE VARIABLES DE ENTORNO */
session_start();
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
	function modificarFormulario_vales_de_prestamo_archivistico(idTabla){
		var ajax=funcionAjax();
		bandera=0;
		_('idTabla').value=idTabla;

	/* VALIDACIONES */
		if (idTabla==''){bandera=1; return false;}
	/* VALIDACIONES */
	
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
		if (bandera==1){alert('proporcione el Identificador ');return false;}
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
	
	
		ajax.open('POST', 'lib/php/CRUD_vales_de_prestamo_archivistico.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_vales_de_prestamo_archivistico= JSON.parse(ajax.responseText);
															_('mensajesRetorno').innerHTML=ajax.responseText;
															
															_('fechaPrestamo_valor_original').value=respuesta_vales_de_prestamo_archivistico.fechaPrestamo;
															_('organoTecnicoAdministrativo_valor_original').value=respuesta_vales_de_prestamo_archivistico.organoTecnicoAdministrativo;
															_('tripoPrestamo_valor_original').value=respuesta_vales_de_prestamo_archivistico.tripoPrestamo;
															_('motivoPrestamo_valor_original').value=respuesta_vales_de_prestamo_archivistico.motivoPrestamo;
															_('nombreResguardante_valor_original').value=respuesta_vales_de_prestamo_archivistico.nombreResguardante;
															_('cargoResguardante_valor_original').value=respuesta_vales_de_prestamo_archivistico.cargoResguardante;
															_('adscripcionResguardante_valor_original').value=respuesta_vales_de_prestamo_archivistico.adscripcionResguardante;
															_('noExpedienteResguardante_valor_original').value=respuesta_vales_de_prestamo_archivistico.noExpedienteResguardante;
															_('correoElectronicoResguardante_valor_original').value=respuesta_vales_de_prestamo_archivistico.correoElectronicoResguardante;
															_('telefonoExtension_valor_original').value=respuesta_vales_de_prestamo_archivistico.telefonoExtension;
															_('procedenciaPersonaExterna_valor_original').value=respuesta_vales_de_prestamo_archivistico.procedenciaPersonaExterna;
															_('datosExpediende_numero_valor_original').value=respuesta_vales_de_prestamo_archivistico.datosExpediende_numero;
															_('datosExpediende_codigoClasificacionArchivistica_valor_original').value=respuesta_vales_de_prestamo_archivistico.datosExpediende_codigoClasificacionArchivistica;
															_('datosExpediende_DescripcionDelExpediente_valor_original').value=respuesta_vales_de_prestamo_archivistico.datosExpediende_DescripcionDelExpediente;
															_('datosExpediende_numeroFojas_valor_original').value=respuesta_vales_de_prestamo_archivistico.datosExpediende_numeroFojas;
															_('datosExpediende_observaciones_valor_original').value=respuesta_vales_de_prestamo_archivistico.datosExpediende_observaciones;
															_('datosExpediende_totalExpedientes_valor_original').value=respuesta_vales_de_prestamo_archivistico.datosExpediende_totalExpedientes;
															_('datosExpediende_nombreYfirma_valor_original').value=respuesta_vales_de_prestamo_archivistico.datosExpediende_nombreYfirma;
															_('datosExpediende_autorizaNombreFirma_valor_original').value=respuesta_vales_de_prestamo_archivistico.datosExpediende_autorizaNombreFirma;
															_('valeDevolucion_Observaciones_valor_original').value=respuesta_vales_de_prestamo_archivistico.valeDevolucion_Observaciones;
															_('valeDevolucion_fechaDevolucion_valor_original').value=respuesta_vales_de_prestamo_archivistico.valeDevolucion_fechaDevolucion;
															_('valeDevolucion_fechaProrroga_valor_original').value=respuesta_vales_de_prestamo_archivistico.valeDevolucion_fechaProrroga;
															_('valeDevolucion_nombreFirmaQuienEntrega_valor_original').value=respuesta_vales_de_prestamo_archivistico.valeDevolucion_nombreFirmaQuienEntrega;
															_('valeDevolucion_NombreFirmaQuienRecibe_valor_original').value=respuesta_vales_de_prestamo_archivistico.valeDevolucion_NombreFirmaQuienRecibe;
															_('estatus_valor_original').value=respuesta_vales_de_prestamo_archivistico.estatus;
									}
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send('idTabla= '+ idTabla+'&accion=BF2M');
	}//FIN de la funcion modificarFormulario_
	/*LEER*/
	
	
	/*ELIMINAR LINEA SELECCIONADA*/	
	function eliminarLinea_vales_de_prestamo_archivistico(){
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
	
	
		ajax.open('POST', 'lib/php/CRUD_vales_de_prestamo_archivistico.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_vales_de_prestamo_archivistico= JSON.parse(ajax.responseText);
															
															if (respuesta_vales_de_prestamo_archivistico.RESPUESTA=='BORRADO_EXITOSO'){alert('La línea se ha elimando de manera exitosa');location.reload();}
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
	function guardarModificarFormulario_vales_de_prestamo_archivistico(){
		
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
	
	
		ajax.open('POST', 'lib/php/CRUD_vales_de_prestamo_archivistico.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															//alert(ajax.responseText);
															respuesta_vales_de_prestamo_archivistico= JSON.parse(ajax.responseText);
															if (respuesta_vales_de_prestamo_archivistico.RESPUESTA=='MODIFICACION_EXITOSA'){alert('Cambios realizados con éxito');location.reload();}
															else{alert('NO SE REALIZO EL CAMBIO');}
															_('mensajesRetorno').innerHTML=ajax.responseText;
		
										}
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send(
				'accion=xE2M'+
				'&idTabla='+idTabla + 
					'&fechaPrestamo_nuevoValor='+_('fechaPrestamo_valor_original').value+
					'&organoTecnicoAdministrativo_nuevoValor='+_('organoTecnicoAdministrativo_valor_original').value+
					'&tripoPrestamo_nuevoValor='+_('tripoPrestamo_valor_original').value+
					'&motivoPrestamo_nuevoValor='+_('motivoPrestamo_valor_original').value+
					'&nombreResguardante_nuevoValor='+_('nombreResguardante_valor_original').value+
					'&cargoResguardante_nuevoValor='+_('cargoResguardante_valor_original').value+
					'&adscripcionResguardante_nuevoValor='+_('adscripcionResguardante_valor_original').value+
					'&noExpedienteResguardante_nuevoValor='+_('noExpedienteResguardante_valor_original').value+
					'&correoElectronicoResguardante_nuevoValor='+_('correoElectronicoResguardante_valor_original').value+
					'&telefonoExtension_nuevoValor='+_('telefonoExtension_valor_original').value+
					'&procedenciaPersonaExterna_nuevoValor='+_('procedenciaPersonaExterna_valor_original').value+
					'&datosExpediende_numero_nuevoValor='+_('datosExpediende_numero_valor_original').value+
					'&datosExpediende_codigoClasificacionArchivistica_nuevoValor='+_('datosExpediende_codigoClasificacionArchivistica_valor_original').value+
					'&datosExpediende_DescripcionDelExpediente_nuevoValor='+_('datosExpediende_DescripcionDelExpediente_valor_original').value+
					'&datosExpediende_numeroFojas_nuevoValor='+_('datosExpediende_numeroFojas_valor_original').value+
					'&datosExpediende_observaciones_nuevoValor='+_('datosExpediende_observaciones_valor_original').value+
					'&datosExpediende_totalExpedientes_nuevoValor='+_('datosExpediende_totalExpedientes_valor_original').value+
					'&datosExpediende_nombreYfirma_nuevoValor='+_('datosExpediende_nombreYfirma_valor_original').value+
					'&datosExpediende_autorizaNombreFirma_nuevoValor='+_('datosExpediende_autorizaNombreFirma_valor_original').value+
					'&valeDevolucion_Observaciones_nuevoValor='+_('valeDevolucion_Observaciones_valor_original').value+
					'&valeDevolucion_fechaDevolucion_nuevoValor='+_('valeDevolucion_fechaDevolucion_valor_original').value+
					'&valeDevolucion_fechaProrroga_nuevoValor='+_('valeDevolucion_fechaProrroga_valor_original').value+
					'&valeDevolucion_nombreFirmaQuienEntrega_nuevoValor='+_('valeDevolucion_nombreFirmaQuienEntrega_valor_original').value+
					'&valeDevolucion_NombreFirmaQuienRecibe_nuevoValor='+_('valeDevolucion_NombreFirmaQuienRecibe_valor_original').value+
					'&estatus_nuevoValor='+_('estatus_valor_original').value
		);
	}
/* FIN de la funcion guardarModificarFormulario_ */

	
/* NUEVA LA LINEA  */
	function validarFormularioNuevaLinea_vales_de_prestamo_archivistico(){
	var ajax=funcionAjax();
	bandera=0;

	/* OBJETOS */ 
		
 fechaPrestamo= _('fechaPrestamo_nuevaLinea').value;
 organoTecnicoAdministrativo= _('organoTecnicoAdministrativo_nuevaLinea').value;
 tripoPrestamo= _('tripoPrestamo_nuevaLinea').value;
 motivoPrestamo= _('motivoPrestamo_nuevaLinea').value;
 nombreResguardante= _('nombreResguardante_nuevaLinea').value;
 cargoResguardante= _('cargoResguardante_nuevaLinea').value;
 adscripcionResguardante= _('adscripcionResguardante_nuevaLinea').value;
 noExpedienteResguardante= _('noExpedienteResguardante_nuevaLinea').value;
 correoElectronicoResguardante= _('correoElectronicoResguardante_nuevaLinea').value;
 telefonoExtension= _('telefonoExtension_nuevaLinea').value;
 procedenciaPersonaExterna= _('procedenciaPersonaExterna_nuevaLinea').value;
 datosExpediende_numero= _('datosExpediende_numero_nuevaLinea').value;
 datosExpediende_codigoClasificacionArchivistica= _('datosExpediende_codigoClasificacionArchivistica_nuevaLinea').value;
 datosExpediende_DescripcionDelExpediente= _('datosExpediende_DescripcionDelExpediente_nuevaLinea').value;
 datosExpediende_numeroFojas= _('datosExpediende_numeroFojas_nuevaLinea').value;
 datosExpediende_observaciones= _('datosExpediende_observaciones_nuevaLinea').value;
 datosExpediende_totalExpedientes= _('datosExpediende_totalExpedientes_nuevaLinea').value;
 datosExpediende_nombreYfirma= _('datosExpediende_nombreYfirma_nuevaLinea').value;
 datosExpediende_autorizaNombreFirma= _('datosExpediende_autorizaNombreFirma_nuevaLinea').value;
 valeDevolucion_Observaciones= _('valeDevolucion_Observaciones_nuevaLinea').value;
 valeDevolucion_fechaDevolucion= _('valeDevolucion_fechaDevolucion_nuevaLinea').value;
 valeDevolucion_fechaProrroga= _('valeDevolucion_fechaProrroga_nuevaLinea').value;
 valeDevolucion_nombreFirmaQuienEntrega= _('valeDevolucion_nombreFirmaQuienEntrega_nuevaLinea').value;
 valeDevolucion_NombreFirmaQuienRecibe= _('valeDevolucion_NombreFirmaQuienRecibe_nuevaLinea').value;
 estatus= _('estatus_nuevaLinea').value;
	/* OBJETOS */ 
			
	/* VALIDACIONES */
		
 if (fechaPrestamo==''){cambiarClase('fechaPrestamo_nuevaLinea','color2  form-control');alert('fechaPrestamo_nuevaLinea');bandera=1; return false;}
 if (organoTecnicoAdministrativo==''){cambiarClase('organoTecnicoAdministrativo_nuevaLinea','color2  form-control');alert('organoTecnicoAdministrativo_nuevaLinea');bandera=1; return false;}
 if (tripoPrestamo==''){cambiarClase('tripoPrestamo_nuevaLinea','color2  form-control');alert('tripoPrestamo_nuevaLinea');bandera=1; return false;}
 if (motivoPrestamo==''){cambiarClase('motivoPrestamo_nuevaLinea','color2  form-control');alert('motivoPrestamo_nuevaLinea');bandera=1; return false;}
 if (nombreResguardante==''){cambiarClase('nombreResguardante_nuevaLinea','color2  form-control');alert('nombreResguardante_nuevaLinea');bandera=1; return false;}
 if (cargoResguardante==''){cambiarClase('cargoResguardante_nuevaLinea','color2  form-control');alert('cargoResguardante_nuevaLinea');bandera=1; return false;}
 if (adscripcionResguardante==''){cambiarClase('adscripcionResguardante_nuevaLinea','color2  form-control');alert('adscripcionResguardante_nuevaLinea');bandera=1; return false;}
 if (noExpedienteResguardante==''){cambiarClase('noExpedienteResguardante_nuevaLinea','color2  form-control');alert('noExpedienteResguardante_nuevaLinea');bandera=1; return false;}
 if (correoElectronicoResguardante==''){cambiarClase('correoElectronicoResguardante_nuevaLinea','color2  form-control');alert('correoElectronicoResguardante_nuevaLinea');bandera=1; return false;}
 if (telefonoExtension==''){cambiarClase('telefonoExtension_nuevaLinea','color2  form-control');alert('telefonoExtension_nuevaLinea');bandera=1; return false;}
 if (procedenciaPersonaExterna==''){cambiarClase('procedenciaPersonaExterna_nuevaLinea','color2  form-control');alert('procedenciaPersonaExterna_nuevaLinea');bandera=1; return false;}
 if (datosExpediende_numero==''){cambiarClase('datosExpediende_numero_nuevaLinea','color2  form-control');alert('datosExpediende_numero_nuevaLinea');bandera=1; return false;}
 if (datosExpediende_codigoClasificacionArchivistica==''){cambiarClase('datosExpediende_codigoClasificacionArchivistica_nuevaLinea','color2  form-control');alert('datosExpediende_codigoClasificacionArchivistica_nuevaLinea');bandera=1; return false;}
 if (datosExpediende_DescripcionDelExpediente==''){cambiarClase('datosExpediende_DescripcionDelExpediente_nuevaLinea','color2  form-control');alert('datosExpediende_DescripcionDelExpediente_nuevaLinea');bandera=1; return false;}
 if (datosExpediende_numeroFojas==''){cambiarClase('datosExpediende_numeroFojas_nuevaLinea','color2  form-control');alert('datosExpediende_numeroFojas_nuevaLinea');bandera=1; return false;}
 if (datosExpediende_observaciones==''){cambiarClase('datosExpediende_observaciones_nuevaLinea','color2  form-control');alert('datosExpediende_observaciones_nuevaLinea');bandera=1; return false;}
 if (datosExpediende_totalExpedientes==''){cambiarClase('datosExpediende_totalExpedientes_nuevaLinea','color2  form-control');alert('datosExpediende_totalExpedientes_nuevaLinea');bandera=1; return false;}
 if (datosExpediende_nombreYfirma==''){cambiarClase('datosExpediende_nombreYfirma_nuevaLinea','color2  form-control');alert('datosExpediende_nombreYfirma_nuevaLinea');bandera=1; return false;}
 if (datosExpediende_autorizaNombreFirma==''){cambiarClase('datosExpediende_autorizaNombreFirma_nuevaLinea','color2  form-control');alert('datosExpediende_autorizaNombreFirma_nuevaLinea');bandera=1; return false;}
 if (valeDevolucion_Observaciones==''){cambiarClase('valeDevolucion_Observaciones_nuevaLinea','color2  form-control');alert('valeDevolucion_Observaciones_nuevaLinea');bandera=1; return false;}
 if (valeDevolucion_fechaDevolucion==''){cambiarClase('valeDevolucion_fechaDevolucion_nuevaLinea','color2  form-control');alert('valeDevolucion_fechaDevolucion_nuevaLinea');bandera=1; return false;}
 if (valeDevolucion_fechaProrroga==''){cambiarClase('valeDevolucion_fechaProrroga_nuevaLinea','color2  form-control');alert('valeDevolucion_fechaProrroga_nuevaLinea');bandera=1; return false;}
 if (valeDevolucion_nombreFirmaQuienEntrega==''){cambiarClase('valeDevolucion_nombreFirmaQuienEntrega_nuevaLinea','color2  form-control');alert('valeDevolucion_nombreFirmaQuienEntrega_nuevaLinea');bandera=1; return false;}
 if (valeDevolucion_NombreFirmaQuienRecibe==''){cambiarClase('valeDevolucion_NombreFirmaQuienRecibe_nuevaLinea','color2  form-control');alert('valeDevolucion_NombreFirmaQuienRecibe_nuevaLinea');bandera=1; return false;}
 if (estatus==''){cambiarClase('estatus_nuevaLinea','color2  form-control');alert('estatus_nuevaLinea');bandera=1; return false;}
	/* VALIDACIONES */

	/*Verifica si algun campo de captura se encuentra vacio*/					
		if (bandera==1){alert('campos incompletos');return false;}
	/*Verifica si algun campo de captura se encuentra vacio*/					
	
		ajax.open('POST', 'lib/php/vales_de_prestamo_archivisticoMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_vales_de_prestamo_archivistico= JSON.parse(ajax.responseText);
															if (respuesta_vales_de_prestamo_archivistico.RESPUESTA=='REGISTRO_EXITOSO'){alert('El registro se realizo con éxito');location.reload();}
															_('mensajesRetorno').innerHTML=ajax.responseText;
									}	
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send(
					
 'fechaPrestamo= '+ fechaPrestamo +
 '&organoTecnicoAdministrativo= '+ organoTecnicoAdministrativo +
 '&tripoPrestamo= '+ tripoPrestamo +
 '&motivoPrestamo= '+ motivoPrestamo +
 '&nombreResguardante= '+ nombreResguardante +
 '&cargoResguardante= '+ cargoResguardante +
 '&adscripcionResguardante= '+ adscripcionResguardante +
 '&noExpedienteResguardante= '+ noExpedienteResguardante +
 '&correoElectronicoResguardante= '+ correoElectronicoResguardante +
 '&telefonoExtension= '+ telefonoExtension +
 '&procedenciaPersonaExterna= '+ procedenciaPersonaExterna +
 '&datosExpediende_numero= '+ datosExpediende_numero +
 '&datosExpediende_codigoClasificacionArchivistica= '+ datosExpediende_codigoClasificacionArchivistica +
 '&datosExpediende_DescripcionDelExpediente= '+ datosExpediende_DescripcionDelExpediente +
 '&datosExpediende_numeroFojas= '+ datosExpediende_numeroFojas +
 '&datosExpediende_observaciones= '+ datosExpediende_observaciones +
 '&datosExpediende_totalExpedientes= '+ datosExpediende_totalExpedientes +
 '&datosExpediende_nombreYfirma= '+ datosExpediende_nombreYfirma +
 '&datosExpediende_autorizaNombreFirma= '+ datosExpediende_autorizaNombreFirma +
 '&valeDevolucion_Observaciones= '+ valeDevolucion_Observaciones +
 '&valeDevolucion_fechaDevolucion= '+ valeDevolucion_fechaDevolucion +
 '&valeDevolucion_fechaProrroga= '+ valeDevolucion_fechaProrroga +
 '&valeDevolucion_nombreFirmaQuienEntrega= '+ valeDevolucion_nombreFirmaQuienEntrega +
 '&valeDevolucion_NombreFirmaQuienRecibe= '+ valeDevolucion_NombreFirmaQuienRecibe +
 '&estatus= '+ estatus +'&accion=CF2M'
				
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
							<label for='fechaPrestamo_nuevaLinea'>fechaPrestamo</label>
							<input type='text' id='fechaPrestamo_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='organoTecnicoAdministrativo_nuevaLinea'>organoTecnicoAdministrativo</label>
							<input type='text' id='organoTecnicoAdministrativo_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='tripoPrestamo_nuevaLinea'>tripoPrestamo</label>
							<input type='text' id='tripoPrestamo_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='motivoPrestamo_nuevaLinea'>motivoPrestamo</label>
							<input type='text' id='motivoPrestamo_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='nombreResguardante_nuevaLinea'>nombreResguardante</label>
							<input type='text' id='nombreResguardante_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='cargoResguardante_nuevaLinea'>cargoResguardante</label>
							<input type='text' id='cargoResguardante_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='adscripcionResguardante_nuevaLinea'>adscripcionResguardante</label>
							<input type='text' id='adscripcionResguardante_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='noExpedienteResguardante_nuevaLinea'>noExpedienteResguardante</label>
							<input type='text' id='noExpedienteResguardante_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='correoElectronicoResguardante_nuevaLinea'>correoElectronicoResguardante</label>
							<input type='text' id='correoElectronicoResguardante_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='telefonoExtension_nuevaLinea'>telefonoExtension</label>
							<input type='text' id='telefonoExtension_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='procedenciaPersonaExterna_nuevaLinea'>procedenciaPersonaExterna</label>
							<input type='text' id='procedenciaPersonaExterna_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='datosExpediende_numero_nuevaLinea'>datosExpediende_numero</label>
							<input type='text' id='datosExpediende_numero_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='datosExpediende_codigoClasificacionArchivistica_nuevaLinea'>datosExpediende_codigoClasificacionArchivistica</label>
							<input type='text' id='datosExpediende_codigoClasificacionArchivistica_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='datosExpediende_DescripcionDelExpediente_nuevaLinea'>datosExpediende_DescripcionDelExpediente</label>
							<input type='text' id='datosExpediende_DescripcionDelExpediente_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='datosExpediende_numeroFojas_nuevaLinea'>datosExpediende_numeroFojas</label>
							<input type='text' id='datosExpediende_numeroFojas_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='datosExpediende_observaciones_nuevaLinea'>datosExpediende_observaciones</label>
							<input type='text' id='datosExpediende_observaciones_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='datosExpediende_totalExpedientes_nuevaLinea'>datosExpediende_totalExpedientes</label>
							<input type='text' id='datosExpediende_totalExpedientes_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='datosExpediende_nombreYfirma_nuevaLinea'>datosExpediende_nombreYfirma</label>
							<input type='text' id='datosExpediende_nombreYfirma_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='datosExpediende_autorizaNombreFirma_nuevaLinea'>datosExpediende_autorizaNombreFirma</label>
							<input type='text' id='datosExpediende_autorizaNombreFirma_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='valeDevolucion_Observaciones_nuevaLinea'>valeDevolucion_Observaciones</label>
							<input type='text' id='valeDevolucion_Observaciones_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='valeDevolucion_fechaDevolucion_nuevaLinea'>valeDevolucion_fechaDevolucion</label>
							<input type='text' id='valeDevolucion_fechaDevolucion_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='valeDevolucion_fechaProrroga_nuevaLinea'>valeDevolucion_fechaProrroga</label>
							<input type='text' id='valeDevolucion_fechaProrroga_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='valeDevolucion_nombreFirmaQuienEntrega_nuevaLinea'>valeDevolucion_nombreFirmaQuienEntrega</label>
							<input type='text' id='valeDevolucion_nombreFirmaQuienEntrega_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='valeDevolucion_NombreFirmaQuienRecibe_nuevaLinea'>valeDevolucion_NombreFirmaQuienRecibe</label>
							<input type='text' id='valeDevolucion_NombreFirmaQuienRecibe_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='estatus_nuevaLinea'>estatus</label>
							<input type='text' id='estatus_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
					
					<div class='feature'>
						<div class='span7' style='text-align:left;' >
								<fieldset style='margin-top:50px; padding-right:30px;'>
									<span class='comoLink botonSubmit' onClick='validarFormularioNuevaLinea_vales_de_prestamo_archivistico();'>Guardar nuevo registro</span>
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
/*Requisito para validar sesion */
include("lib/php/variablesEntorno.php");
session_name("$nombreSesion"); /* ACTRUALIZAR MEDIANTE VARIABLES DE ENTORNO */
session_start();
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
$nombreTabla="vales_de_prestamo_archivistico";
$comando = "SELECT id,fechaPrestamo,organoTecnicoAdministrativo,tipoPrestamo,motivoPrestamo,usuario_nombre,usuario_cargo,usuario_adscripcion,usuario_expediente,usuario_correoe,usuario_telefono,usuario_procedencia_externa,expedientes,observaciones,fechaDevolucion,fechaProrroga,nombreEntregaExpedientes FROM $nombreTabla";
$consulta = mysqli_query($conexionMySQL,$comando) or die(mysqli_error($conexionMySQL));
$totalLineas = mysqli_num_rows($consulta);


if ($totalLineas> 0) {
		
print<<<eof

	<!-- SCRIPT LINEA EDITABLE -->
	<script>
	/*LEER VALORES GUARDADOS PREVIAMENTE*/	
	function modificarFormulario_Interfaz_vales_de_prestamo_archivistico(idTabla){
		var ajax=funcionAjax();
		bandera=0;
		_('idTabla').value=idTabla;

	/* VALIDACIONES */
		if (idTabla==''){bandera=1; return false;}
	/* VALIDACIONES */
	
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
		if (bandera==1){alert('proporcione el Identificador ');return false;}
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
	
	
		ajax.open('POST', 'lib/php/CRUD_Interfaz_vales_de_prestamo_archivistico.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_Interfaz_vales_de_prestamo_archivistico= JSON.parse(ajax.responseText);
															_('mensajesRetorno').innerHTML=ajax.responseText;
															
															_('fechaPrestamo_valor_original').value=respuesta_Interfaz_vales_de_prestamo_archivistico.fechaPrestamo;
															_('organoTecnicoAdministrativo_valor_original').value=respuesta_Interfaz_vales_de_prestamo_archivistico.organoTecnicoAdministrativo;
															_('tipoPrestamo_valor_original').value=respuesta_Interfaz_vales_de_prestamo_archivistico.tipoPrestamo;
															_('motivoPrestamo_valor_original').value=respuesta_Interfaz_vales_de_prestamo_archivistico.motivoPrestamo;
															_('usuario_nombre_valor_original').value=respuesta_Interfaz_vales_de_prestamo_archivistico.usuario_nombre;
															_('usuario_cargo_valor_original').value=respuesta_Interfaz_vales_de_prestamo_archivistico.usuario_cargo;
															_('usuario_adscripcion_valor_original').value=respuesta_Interfaz_vales_de_prestamo_archivistico.usuario_adscripcion;
															_('usuario_expediente_valor_original').value=respuesta_Interfaz_vales_de_prestamo_archivistico.usuario_expediente;
															_('usuario_correoe_valor_original').value=respuesta_Interfaz_vales_de_prestamo_archivistico.usuario_correoe;
															_('usuario_telefono_valor_original').value=respuesta_Interfaz_vales_de_prestamo_archivistico.usuario_telefono;
															_('usuario_procedencia_externa_valor_original').value=respuesta_Interfaz_vales_de_prestamo_archivistico.usuario_procedencia_externa;
															_('expedientes_valor_original').value=respuesta_Interfaz_vales_de_prestamo_archivistico.expedientes;
															_('observaciones_valor_original').value=respuesta_Interfaz_vales_de_prestamo_archivistico.observaciones;
															_('fechaDevolucion_valor_original').value=respuesta_Interfaz_vales_de_prestamo_archivistico.fechaDevolucion;
															_('fechaProrroga_valor_original').value=respuesta_Interfaz_vales_de_prestamo_archivistico.fechaProrroga;
															_('nombreEntregaExpedientes_valor_original').value=respuesta_Interfaz_vales_de_prestamo_archivistico.nombreEntregaExpedientes;
									}
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send('idTabla= '+ idTabla+'&accion=BF2M');
	}//FIN de la funcion modificarFormulario_
	/*LEER*/
	
	
	/*ELIMINAR LINEA SELECCIONADA*/	
	function eliminarLinea_Interfaz_vales_de_prestamo_archivistico(){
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
	
	
		ajax.open('POST', 'lib/php/CRUD_Interfaz_vales_de_prestamo_archivistico.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_Interfaz_vales_de_prestamo_archivistico= JSON.parse(ajax.responseText);
															
															if (respuesta_Interfaz_vales_de_prestamo_archivistico.RESPUESTA=='BORRADO_EXITOSO'){alert('La línea se ha elimando de manera exitosa');location.reload();}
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
	function guardarModificarFormulario_Interfaz_vales_de_prestamo_archivistico(){
		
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
	
	
		ajax.open('POST', 'lib/php/CRUD_Interfaz_vales_de_prestamo_archivistico.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															//alert(ajax.responseText);
															respuesta_Interfaz_vales_de_prestamo_archivistico= JSON.parse(ajax.responseText);
															if (respuesta_Interfaz_vales_de_prestamo_archivistico.RESPUESTA=='MODIFICACION_EXITOSA'){alert('Cambios realizados con éxito');location.reload();}
															else{alert('NO SE REALIZO EL CAMBIO');}
															_('mensajesRetorno').innerHTML=ajax.responseText;
		
										}
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send(
				'accion=xE2M'+
				'&idTabla='+idTabla + 
					'&fechaPrestamo_nuevoValor='+_('fechaPrestamo_valor_original').value+
					'&organoTecnicoAdministrativo_nuevoValor='+_('organoTecnicoAdministrativo_valor_original').value+
					'&tipoPrestamo_nuevoValor='+_('tipoPrestamo_valor_original').value+
					'&motivoPrestamo_nuevoValor='+_('motivoPrestamo_valor_original').value+
					'&usuario_nombre_nuevoValor='+_('usuario_nombre_valor_original').value+
					'&usuario_cargo_nuevoValor='+_('usuario_cargo_valor_original').value+
					'&usuario_adscripcion_nuevoValor='+_('usuario_adscripcion_valor_original').value+
					'&usuario_expediente_nuevoValor='+_('usuario_expediente_valor_original').value+
					'&usuario_correoe_nuevoValor='+_('usuario_correoe_valor_original').value+
					'&usuario_telefono_nuevoValor='+_('usuario_telefono_valor_original').value+
					'&usuario_procedencia_externa_nuevoValor='+_('usuario_procedencia_externa_valor_original').value+
					'&expedientes_nuevoValor='+_('expedientes_valor_original').value+
					'&observaciones_nuevoValor='+_('observaciones_valor_original').value+
					'&fechaDevolucion_nuevoValor='+_('fechaDevolucion_valor_original').value+
					'&fechaProrroga_nuevoValor='+_('fechaProrroga_valor_original').value+
					'&nombreEntregaExpedientes_nuevoValor='+_('nombreEntregaExpedientes_valor_original').value
		);
	}
/* FIN de la funcion guardarModificarFormulario_ */

	
/* NUEVA LA LINEA  */
	function validarFormularioNuevaLinea_Interfaz_vales_de_prestamo_archivistico(){
	var ajax=funcionAjax();
	bandera=0;

	/* OBJETOS */ 
		
 fechaPrestamo= _('fechaPrestamo_nuevaLinea').value;
 organoTecnicoAdministrativo= _('organoTecnicoAdministrativo_nuevaLinea').value;
 tipoPrestamo= _('tipoPrestamo_nuevaLinea').value;
 motivoPrestamo= _('motivoPrestamo_nuevaLinea').value;
 usuario_nombre= _('usuario_nombre_nuevaLinea').value;
 usuario_cargo= _('usuario_cargo_nuevaLinea').value;
 usuario_adscripcion= _('usuario_adscripcion_nuevaLinea').value;
 usuario_expediente= _('usuario_expediente_nuevaLinea').value;
 usuario_correoe= _('usuario_correoe_nuevaLinea').value;
 usuario_telefono= _('usuario_telefono_nuevaLinea').value;
 usuario_procedencia_externa= _('usuario_procedencia_externa_nuevaLinea').value;
 expedientes= _('expedientes_nuevaLinea').value;
 observaciones= _('observaciones_nuevaLinea').value;
 fechaDevolucion= _('fechaDevolucion_nuevaLinea').value;
 fechaProrroga= _('fechaProrroga_nuevaLinea').value;
 nombreEntregaExpedientes= _('nombreEntregaExpedientes_nuevaLinea').value;
	/* OBJETOS */ 
			
	/* VALIDACIONES */
		
 if (fechaPrestamo==''){cambiarClase('fechaPrestamo_nuevaLinea','color2  form-control');alert('fechaPrestamo_nuevaLinea');bandera=1; return false;}
 if (organoTecnicoAdministrativo==''){cambiarClase('organoTecnicoAdministrativo_nuevaLinea','color2  form-control');alert('organoTecnicoAdministrativo_nuevaLinea');bandera=1; return false;}
 if (tipoPrestamo==''){cambiarClase('tipoPrestamo_nuevaLinea','color2  form-control');alert('tipoPrestamo_nuevaLinea');bandera=1; return false;}
 if (motivoPrestamo==''){cambiarClase('motivoPrestamo_nuevaLinea','color2  form-control');alert('motivoPrestamo_nuevaLinea');bandera=1; return false;}
 if (usuario_nombre==''){cambiarClase('usuario_nombre_nuevaLinea','color2  form-control');alert('usuario_nombre_nuevaLinea');bandera=1; return false;}
 if (usuario_cargo==''){cambiarClase('usuario_cargo_nuevaLinea','color2  form-control');alert('usuario_cargo_nuevaLinea');bandera=1; return false;}
 if (usuario_adscripcion==''){cambiarClase('usuario_adscripcion_nuevaLinea','color2  form-control');alert('usuario_adscripcion_nuevaLinea');bandera=1; return false;}
 if (usuario_expediente==''){cambiarClase('usuario_expediente_nuevaLinea','color2  form-control');alert('usuario_expediente_nuevaLinea');bandera=1; return false;}
 if (usuario_correoe==''){cambiarClase('usuario_correoe_nuevaLinea','color2  form-control');alert('usuario_correoe_nuevaLinea');bandera=1; return false;}
 if (usuario_telefono==''){cambiarClase('usuario_telefono_nuevaLinea','color2  form-control');alert('usuario_telefono_nuevaLinea');bandera=1; return false;}
 if (usuario_procedencia_externa==''){cambiarClase('usuario_procedencia_externa_nuevaLinea','color2  form-control');alert('usuario_procedencia_externa_nuevaLinea');bandera=1; return false;}
 if (expedientes==''){cambiarClase('expedientes_nuevaLinea','color2  form-control');alert('expedientes_nuevaLinea');bandera=1; return false;}
 if (observaciones==''){cambiarClase('observaciones_nuevaLinea','color2  form-control');alert('observaciones_nuevaLinea');bandera=1; return false;}
 if (fechaDevolucion==''){cambiarClase('fechaDevolucion_nuevaLinea','color2  form-control');alert('fechaDevolucion_nuevaLinea');bandera=1; return false;}
 if (fechaProrroga==''){cambiarClase('fechaProrroga_nuevaLinea','color2  form-control');alert('fechaProrroga_nuevaLinea');bandera=1; return false;}
 if (nombreEntregaExpedientes==''){cambiarClase('nombreEntregaExpedientes_nuevaLinea','color2  form-control');alert('nombreEntregaExpedientes_nuevaLinea');bandera=1; return false;}
	/* VALIDACIONES */

	/*Verifica si algun campo de captura se encuentra vacio*/					
		if (bandera==1){alert('campos incompletos');return false;}
	/*Verifica si algun campo de captura se encuentra vacio*/					
	
		ajax.open('POST', 'lib/php/Interfaz_vales_de_prestamo_archivisticoMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_Interfaz_vales_de_prestamo_archivistico= JSON.parse(ajax.responseText);
															if (respuesta_Interfaz_vales_de_prestamo_archivistico.RESPUESTA=='REGISTRO_EXITOSO'){alert('El registro se realizo con éxito');location.reload();}
															_('mensajesRetorno').innerHTML=ajax.responseText;
									}	
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send(
					
 'fechaPrestamo= '+ fechaPrestamo +
 '&organoTecnicoAdministrativo= '+ organoTecnicoAdministrativo +
 '&tipoPrestamo= '+ tipoPrestamo +
 '&motivoPrestamo= '+ motivoPrestamo +
 '&usuario_nombre= '+ usuario_nombre +
 '&usuario_cargo= '+ usuario_cargo +
 '&usuario_adscripcion= '+ usuario_adscripcion +
 '&usuario_expediente= '+ usuario_expediente +
 '&usuario_correoe= '+ usuario_correoe +
 '&usuario_telefono= '+ usuario_telefono +
 '&usuario_procedencia_externa= '+ usuario_procedencia_externa +
 '&expedientes= '+ expedientes +
 '&observaciones= '+ observaciones +
 '&fechaDevolucion= '+ fechaDevolucion +
 '&fechaProrroga= '+ fechaProrroga +
 '&nombreEntregaExpedientes= '+ nombreEntregaExpedientes +'&accion=CF2M'
				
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
			<h1>Vales de Prestamos Archivistico</h1>
			<legend class='legends'>DESCRIPCIÓN</legend>
			<div class="comoLinkAlternativo" on="tap:formulario_nuevaLinea.toggle" style='padding:10px;width:150px;' ><span class ='icon icon-plus-circle '></span></div>
		</center>
	</div>
	
	 	<div class=' table-responsive'><table class='table content content-width'><tr><th style='background-color:#353535; color:#ffffff;padding:12pt;'></th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>fechaPrestamo</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>organoTecnicoAdministrativo</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>tipoPrestamo</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>motivoPrestamo</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>usuario_nombre</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>usuario_cargo</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>usuario_adscripcion</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>usuario_expediente</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>usuario_correoe</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>usuario_telefono</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>usuario_procedencia_externa</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>expedientes</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>observaciones</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>fechaDevolucion</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>fechaProrroga</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>nombreEntregaExpedientes</th></tr>
eof;
		
	$i=0;
	$color=0;
					
	while ($columnas = mysqli_fetch_assoc($consulta)) {
			$i++;
			
		$idTabla=$columnas['id'];
		$idTabla=codificarV4($idTabla);
	$fechaPrestamo=$columnas["fechaPrestamo"];
$organoTecnicoAdministrativo=$columnas["organoTecnicoAdministrativo"];
$tipoPrestamo=$columnas["tipoPrestamo"];
$motivoPrestamo=$columnas["motivoPrestamo"];
$usuario_nombre=$columnas["usuario_nombre"];
$usuario_cargo=$columnas["usuario_cargo"];
$usuario_adscripcion=$columnas["usuario_adscripcion"];
$usuario_expediente=$columnas["usuario_expediente"];
$usuario_correoe=$columnas["usuario_correoe"];
$usuario_telefono=$columnas["usuario_telefono"];
$usuario_procedencia_externa=$columnas["usuario_procedencia_externa"];
$expedientes=$columnas["expedientes"];
$observaciones=$columnas["observaciones"];
$fechaDevolucion=$columnas["fechaDevolucion"];
$fechaProrroga=$columnas["fechaProrroga"];
$nombreEntregaExpedientes=$columnas["nombreEntregaExpedientes"];

			echo"<tr class='divs'><td>$i <span class='icon icon-lapiz comoLink' onclick=\"modificarFormulario_Interfaz_vales_de_prestamo_archivistico('$idTabla')\" on='tap:formulario.toggle' ></span></td><td  align='center'>$fechaPrestamo</td><td  align='center'>$organoTecnicoAdministrativo</td><td  align='center'>$tipoPrestamo</td><td  align='center'>$motivoPrestamo</td><td  align='center'>$usuario_nombre</td><td  align='center'>$usuario_cargo</td><td  align='center'>$usuario_adscripcion</td><td  align='center'>$usuario_expediente</td><td  align='center'>$usuario_correoe</td><td  align='center'>$usuario_telefono</td><td  align='center'>$usuario_procedencia_externa</td><td  align='center'>$expedientes</td><td  align='center'>$observaciones</td><td  align='center'>$fechaDevolucion</td><td  align='center'>$fechaProrroga</td><td  align='center'>$nombreEntregaExpedientes</td><tr>";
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
					<legend class='legends'><span class='icon icon-lapiz'></span> Datos a modificar  <div onclick='eliminarLinea_Interfaz_vales_de_prestamo_archivistico();' align='right' class='comoLinkAlternativo' style=' width:40px; ' ><span class='icon icon-cross-circle '></span></div></legend>
						<input type='text' id='idTabla'>
						<div class='features'>
							
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='fechaPrestamo_valor_original'>fechaPrestamo</label>
				<input type='text' id='fechaPrestamo_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='organoTecnicoAdministrativo_valor_original'>organoTecnicoAdministrativo</label>
				<input type='text' id='organoTecnicoAdministrativo_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='tipoPrestamo_valor_original'>tipoPrestamo</label>
				<input type='text' id='tipoPrestamo_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='motivoPrestamo_valor_original'>motivoPrestamo</label>
				<input type='text' id='motivoPrestamo_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='usuario_nombre_valor_original'>usuario_nombre</label>
				<input type='text' id='usuario_nombre_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='usuario_cargo_valor_original'>usuario_cargo</label>
				<input type='text' id='usuario_cargo_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='usuario_adscripcion_valor_original'>usuario_adscripcion</label>
				<input type='text' id='usuario_adscripcion_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='usuario_expediente_valor_original'>usuario_expediente</label>
				<input type='text' id='usuario_expediente_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='usuario_correoe_valor_original'>usuario_correoe</label>
				<input type='text' id='usuario_correoe_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='usuario_telefono_valor_original'>usuario_telefono</label>
				<input type='text' id='usuario_telefono_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='usuario_procedencia_externa_valor_original'>usuario_procedencia_externa</label>
				<input type='text' id='usuario_procedencia_externa_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='expedientes_valor_original'>expedientes</label>
				<input type='text' id='expedientes_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='observaciones_valor_original'>observaciones</label>
				<input type='text' id='observaciones_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='fechaDevolucion_valor_original'>fechaDevolucion</label>
				<input type='text' id='fechaDevolucion_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='fechaProrroga_valor_original'>fechaProrroga</label>
				<input type='text' id='fechaProrroga_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='nombreEntregaExpedientes_valor_original'>nombreEntregaExpedientes</label>
				<input type='text' id='nombreEntregaExpedientes_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
							
							
							<div class='feature'>
								<div class='span7' style='text-align:left;' >
									<fieldset style='margin-top:50px; padding-right:30px;'>
										<span class='comoLink botonSubmit' onClick='guardarModificarFormulario_Interfaz_vales_de_prestamo_archivistico();'>Guardar cambios</span>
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
							<label for='fechaPrestamo_nuevaLinea'>fechaPrestamo</label>
							<input type='text' id='fechaPrestamo_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='organoTecnicoAdministrativo_nuevaLinea'>organoTecnicoAdministrativo</label>
							<input type='text' id='organoTecnicoAdministrativo_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='tipoPrestamo_nuevaLinea'>tipoPrestamo</label>
							<input type='text' id='tipoPrestamo_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='motivoPrestamo_nuevaLinea'>motivoPrestamo</label>
							<input type='text' id='motivoPrestamo_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='usuario_nombre_nuevaLinea'>usuario_nombre</label>
							<input type='text' id='usuario_nombre_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='usuario_cargo_nuevaLinea'>usuario_cargo</label>
							<input type='text' id='usuario_cargo_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='usuario_adscripcion_nuevaLinea'>usuario_adscripcion</label>
							<input type='text' id='usuario_adscripcion_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='usuario_expediente_nuevaLinea'>usuario_expediente</label>
							<input type='text' id='usuario_expediente_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='usuario_correoe_nuevaLinea'>usuario_correoe</label>
							<input type='text' id='usuario_correoe_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='usuario_telefono_nuevaLinea'>usuario_telefono</label>
							<input type='text' id='usuario_telefono_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='usuario_procedencia_externa_nuevaLinea'>usuario_procedencia_externa</label>
							<input type='text' id='usuario_procedencia_externa_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='expedientes_nuevaLinea'>expedientes</label>
							<input type='text' id='expedientes_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='observaciones_nuevaLinea'>observaciones</label>
							<input type='text' id='observaciones_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='fechaDevolucion_nuevaLinea'>fechaDevolucion</label>
							<input type='text' id='fechaDevolucion_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='fechaProrroga_nuevaLinea'>fechaProrroga</label>
							<input type='text' id='fechaProrroga_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='nombreEntregaExpedientes_nuevaLinea'>nombreEntregaExpedientes</label>
							<input type='text' id='nombreEntregaExpedientes_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
					
					<div class='feature'>
						<div class='span7' style='text-align:left;' >
								<fieldset style='margin-top:50px; padding-right:30px;'>
									<span class='comoLink botonSubmit' onClick='validarFormularioNuevaLinea_Interfaz_vales_de_prestamo_archivistico();'>Guardar nuevo registro</span>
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
/*Requisito para validar sesion */
include("lib/php/variablesEntorno.php");
session_name("$nombreSesion"); /* ACTRUALIZAR MEDIANTE VARIABLES DE ENTORNO */
session_start();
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
	function modificarFormulario_Interfaz_vales_de_prestamo_archivistico(idTabla){
		var ajax=funcionAjax();
		bandera=0;
		_('idTabla').value=idTabla;

	/* VALIDACIONES */
		if (idTabla==''){bandera=1; return false;}
	/* VALIDACIONES */
	
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
		if (bandera==1){alert('proporcione el Identificador ');return false;}
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
	
	
		ajax.open('POST', 'lib/php/CRUD_Interfaz_vales_de_prestamo_archivistico.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_Interfaz_vales_de_prestamo_archivistico= JSON.parse(ajax.responseText);
															_('mensajesRetorno').innerHTML=ajax.responseText;
															
															_('fechaPrestamo_valor_original').value=respuesta_Interfaz_vales_de_prestamo_archivistico.fechaPrestamo;
															_('organoTecnicoAdministrativo_valor_original').value=respuesta_Interfaz_vales_de_prestamo_archivistico.organoTecnicoAdministrativo;
															_('tipoPrestamo_valor_original').value=respuesta_Interfaz_vales_de_prestamo_archivistico.tipoPrestamo;
															_('motivoPrestamo_valor_original').value=respuesta_Interfaz_vales_de_prestamo_archivistico.motivoPrestamo;
															_('usuario_nombre_valor_original').value=respuesta_Interfaz_vales_de_prestamo_archivistico.usuario_nombre;
															_('usuario_cargo_valor_original').value=respuesta_Interfaz_vales_de_prestamo_archivistico.usuario_cargo;
															_('usuario_adscripcion_valor_original').value=respuesta_Interfaz_vales_de_prestamo_archivistico.usuario_adscripcion;
															_('usuario_expediente_valor_original').value=respuesta_Interfaz_vales_de_prestamo_archivistico.usuario_expediente;
															_('usuario_correoe_valor_original').value=respuesta_Interfaz_vales_de_prestamo_archivistico.usuario_correoe;
															_('usuario_telefono_valor_original').value=respuesta_Interfaz_vales_de_prestamo_archivistico.usuario_telefono;
															_('usuario_procedencia_externa_valor_original').value=respuesta_Interfaz_vales_de_prestamo_archivistico.usuario_procedencia_externa;
															_('expedientes_valor_original').value=respuesta_Interfaz_vales_de_prestamo_archivistico.expedientes;
															_('observaciones_valor_original').value=respuesta_Interfaz_vales_de_prestamo_archivistico.observaciones;
															_('fechaDevolucion_valor_original').value=respuesta_Interfaz_vales_de_prestamo_archivistico.fechaDevolucion;
															_('fechaProrroga_valor_original').value=respuesta_Interfaz_vales_de_prestamo_archivistico.fechaProrroga;
															_('nombreEntregaExpedientes_valor_original').value=respuesta_Interfaz_vales_de_prestamo_archivistico.nombreEntregaExpedientes;
									}
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send('idTabla= '+ idTabla+'&accion=BF2M');
	}//FIN de la funcion modificarFormulario_
	/*LEER*/
	
	
	/*ELIMINAR LINEA SELECCIONADA*/	
	function eliminarLinea_Interfaz_vales_de_prestamo_archivistico(){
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
	
	
		ajax.open('POST', 'lib/php/CRUD_Interfaz_vales_de_prestamo_archivistico.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_Interfaz_vales_de_prestamo_archivistico= JSON.parse(ajax.responseText);
															
															if (respuesta_Interfaz_vales_de_prestamo_archivistico.RESPUESTA=='BORRADO_EXITOSO'){alert('La línea se ha elimando de manera exitosa');location.reload();}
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
	function guardarModificarFormulario_Interfaz_vales_de_prestamo_archivistico(){
		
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
	
	
		ajax.open('POST', 'lib/php/CRUD_Interfaz_vales_de_prestamo_archivistico.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															//alert(ajax.responseText);
															respuesta_Interfaz_vales_de_prestamo_archivistico= JSON.parse(ajax.responseText);
															if (respuesta_Interfaz_vales_de_prestamo_archivistico.RESPUESTA=='MODIFICACION_EXITOSA'){alert('Cambios realizados con éxito');location.reload();}
															else{alert('NO SE REALIZO EL CAMBIO');}
															_('mensajesRetorno').innerHTML=ajax.responseText;
		
										}
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send(
				'accion=xE2M'+
				'&idTabla='+idTabla + 
					'&fechaPrestamo_nuevoValor='+_('fechaPrestamo_valor_original').value+
					'&organoTecnicoAdministrativo_nuevoValor='+_('organoTecnicoAdministrativo_valor_original').value+
					'&tipoPrestamo_nuevoValor='+_('tipoPrestamo_valor_original').value+
					'&motivoPrestamo_nuevoValor='+_('motivoPrestamo_valor_original').value+
					'&usuario_nombre_nuevoValor='+_('usuario_nombre_valor_original').value+
					'&usuario_cargo_nuevoValor='+_('usuario_cargo_valor_original').value+
					'&usuario_adscripcion_nuevoValor='+_('usuario_adscripcion_valor_original').value+
					'&usuario_expediente_nuevoValor='+_('usuario_expediente_valor_original').value+
					'&usuario_correoe_nuevoValor='+_('usuario_correoe_valor_original').value+
					'&usuario_telefono_nuevoValor='+_('usuario_telefono_valor_original').value+
					'&usuario_procedencia_externa_nuevoValor='+_('usuario_procedencia_externa_valor_original').value+
					'&expedientes_nuevoValor='+_('expedientes_valor_original').value+
					'&observaciones_nuevoValor='+_('observaciones_valor_original').value+
					'&fechaDevolucion_nuevoValor='+_('fechaDevolucion_valor_original').value+
					'&fechaProrroga_nuevoValor='+_('fechaProrroga_valor_original').value+
					'&nombreEntregaExpedientes_nuevoValor='+_('nombreEntregaExpedientes_valor_original').value
		);
	}
/* FIN de la funcion guardarModificarFormulario_ */

	
/* NUEVA LA LINEA  */
	function validarFormularioNuevaLinea_Interfaz_vales_de_prestamo_archivistico(){
	var ajax=funcionAjax();
	bandera=0;

	/* OBJETOS */ 
		
 fechaPrestamo= _('fechaPrestamo_nuevaLinea').value;
 organoTecnicoAdministrativo= _('organoTecnicoAdministrativo_nuevaLinea').value;
 tipoPrestamo= _('tipoPrestamo_nuevaLinea').value;
 motivoPrestamo= _('motivoPrestamo_nuevaLinea').value;
 usuario_nombre= _('usuario_nombre_nuevaLinea').value;
 usuario_cargo= _('usuario_cargo_nuevaLinea').value;
 usuario_adscripcion= _('usuario_adscripcion_nuevaLinea').value;
 usuario_expediente= _('usuario_expediente_nuevaLinea').value;
 usuario_correoe= _('usuario_correoe_nuevaLinea').value;
 usuario_telefono= _('usuario_telefono_nuevaLinea').value;
 usuario_procedencia_externa= _('usuario_procedencia_externa_nuevaLinea').value;
 expedientes= _('expedientes_nuevaLinea').value;
 observaciones= _('observaciones_nuevaLinea').value;
 fechaDevolucion= _('fechaDevolucion_nuevaLinea').value;
 fechaProrroga= _('fechaProrroga_nuevaLinea').value;
 nombreEntregaExpedientes= _('nombreEntregaExpedientes_nuevaLinea').value;
	/* OBJETOS */ 
			
	/* VALIDACIONES */
		
 if (fechaPrestamo==''){cambiarClase('fechaPrestamo_nuevaLinea','color2  form-control');alert('fechaPrestamo_nuevaLinea');bandera=1; return false;}
 if (organoTecnicoAdministrativo==''){cambiarClase('organoTecnicoAdministrativo_nuevaLinea','color2  form-control');alert('organoTecnicoAdministrativo_nuevaLinea');bandera=1; return false;}
 if (tipoPrestamo==''){cambiarClase('tipoPrestamo_nuevaLinea','color2  form-control');alert('tipoPrestamo_nuevaLinea');bandera=1; return false;}
 if (motivoPrestamo==''){cambiarClase('motivoPrestamo_nuevaLinea','color2  form-control');alert('motivoPrestamo_nuevaLinea');bandera=1; return false;}
 if (usuario_nombre==''){cambiarClase('usuario_nombre_nuevaLinea','color2  form-control');alert('usuario_nombre_nuevaLinea');bandera=1; return false;}
 if (usuario_cargo==''){cambiarClase('usuario_cargo_nuevaLinea','color2  form-control');alert('usuario_cargo_nuevaLinea');bandera=1; return false;}
 if (usuario_adscripcion==''){cambiarClase('usuario_adscripcion_nuevaLinea','color2  form-control');alert('usuario_adscripcion_nuevaLinea');bandera=1; return false;}
 if (usuario_expediente==''){cambiarClase('usuario_expediente_nuevaLinea','color2  form-control');alert('usuario_expediente_nuevaLinea');bandera=1; return false;}
 if (usuario_correoe==''){cambiarClase('usuario_correoe_nuevaLinea','color2  form-control');alert('usuario_correoe_nuevaLinea');bandera=1; return false;}
 if (usuario_telefono==''){cambiarClase('usuario_telefono_nuevaLinea','color2  form-control');alert('usuario_telefono_nuevaLinea');bandera=1; return false;}
 if (usuario_procedencia_externa==''){cambiarClase('usuario_procedencia_externa_nuevaLinea','color2  form-control');alert('usuario_procedencia_externa_nuevaLinea');bandera=1; return false;}
 if (expedientes==''){cambiarClase('expedientes_nuevaLinea','color2  form-control');alert('expedientes_nuevaLinea');bandera=1; return false;}
 if (observaciones==''){cambiarClase('observaciones_nuevaLinea','color2  form-control');alert('observaciones_nuevaLinea');bandera=1; return false;}
 if (fechaDevolucion==''){cambiarClase('fechaDevolucion_nuevaLinea','color2  form-control');alert('fechaDevolucion_nuevaLinea');bandera=1; return false;}
 if (fechaProrroga==''){cambiarClase('fechaProrroga_nuevaLinea','color2  form-control');alert('fechaProrroga_nuevaLinea');bandera=1; return false;}
 if (nombreEntregaExpedientes==''){cambiarClase('nombreEntregaExpedientes_nuevaLinea','color2  form-control');alert('nombreEntregaExpedientes_nuevaLinea');bandera=1; return false;}
	/* VALIDACIONES */

	/*Verifica si algun campo de captura se encuentra vacio*/					
		if (bandera==1){alert('campos incompletos');return false;}
	/*Verifica si algun campo de captura se encuentra vacio*/					
	
		ajax.open('POST', 'lib/php/Interfaz_vales_de_prestamo_archivisticoMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_Interfaz_vales_de_prestamo_archivistico= JSON.parse(ajax.responseText);
															if (respuesta_Interfaz_vales_de_prestamo_archivistico.RESPUESTA=='REGISTRO_EXITOSO'){alert('El registro se realizo con éxito');location.reload();}
															_('mensajesRetorno').innerHTML=ajax.responseText;
									}	
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send(
					
 'fechaPrestamo= '+ fechaPrestamo +
 '&organoTecnicoAdministrativo= '+ organoTecnicoAdministrativo +
 '&tipoPrestamo= '+ tipoPrestamo +
 '&motivoPrestamo= '+ motivoPrestamo +
 '&usuario_nombre= '+ usuario_nombre +
 '&usuario_cargo= '+ usuario_cargo +
 '&usuario_adscripcion= '+ usuario_adscripcion +
 '&usuario_expediente= '+ usuario_expediente +
 '&usuario_correoe= '+ usuario_correoe +
 '&usuario_telefono= '+ usuario_telefono +
 '&usuario_procedencia_externa= '+ usuario_procedencia_externa +
 '&expedientes= '+ expedientes +
 '&observaciones= '+ observaciones +
 '&fechaDevolucion= '+ fechaDevolucion +
 '&fechaProrroga= '+ fechaProrroga +
 '&nombreEntregaExpedientes= '+ nombreEntregaExpedientes +'&accion=CF2M'
				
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
							<label for='fechaPrestamo_nuevaLinea'>fechaPrestamo</label>
							<input type='text' id='fechaPrestamo_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='organoTecnicoAdministrativo_nuevaLinea'>organoTecnicoAdministrativo</label>
							<input type='text' id='organoTecnicoAdministrativo_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='tipoPrestamo_nuevaLinea'>tipoPrestamo</label>
							<input type='text' id='tipoPrestamo_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='motivoPrestamo_nuevaLinea'>motivoPrestamo</label>
							<input type='text' id='motivoPrestamo_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='usuario_nombre_nuevaLinea'>usuario_nombre</label>
							<input type='text' id='usuario_nombre_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='usuario_cargo_nuevaLinea'>usuario_cargo</label>
							<input type='text' id='usuario_cargo_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='usuario_adscripcion_nuevaLinea'>usuario_adscripcion</label>
							<input type='text' id='usuario_adscripcion_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='usuario_expediente_nuevaLinea'>usuario_expediente</label>
							<input type='text' id='usuario_expediente_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='usuario_correoe_nuevaLinea'>usuario_correoe</label>
							<input type='text' id='usuario_correoe_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='usuario_telefono_nuevaLinea'>usuario_telefono</label>
							<input type='text' id='usuario_telefono_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='usuario_procedencia_externa_nuevaLinea'>usuario_procedencia_externa</label>
							<input type='text' id='usuario_procedencia_externa_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='expedientes_nuevaLinea'>expedientes</label>
							<input type='text' id='expedientes_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='observaciones_nuevaLinea'>observaciones</label>
							<input type='text' id='observaciones_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='fechaDevolucion_nuevaLinea'>fechaDevolucion</label>
							<input type='text' id='fechaDevolucion_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='fechaProrroga_nuevaLinea'>fechaProrroga</label>
							<input type='text' id='fechaProrroga_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='nombreEntregaExpedientes_nuevaLinea'>nombreEntregaExpedientes</label>
							<input type='text' id='nombreEntregaExpedientes_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
					
					<div class='feature'>
						<div class='span7' style='text-align:left;' >
								<fieldset style='margin-top:50px; padding-right:30px;'>
									<span class='comoLink botonSubmit' onClick='validarFormularioNuevaLinea_Interfaz_vales_de_prestamo_archivistico();'>Guardar nuevo registro</span>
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
/*Requisito para validar sesion */
include("lib/php/variablesEntorno.php");
session_name("$nombreSesion"); /* ACTRUALIZAR MEDIANTE VARIABLES DE ENTORNO */
session_start();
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
$nombreTabla="vales_de_prestamo_archivistico";
$comando = "SELECT id,fechaPrestamo,organoTecnicoAdministrativo,tipoPrestamo,motivoPrestamo,usuario_nombre,usuario_cargo,usuario_adscripcion,usuario_expediente,usuario_correoe,usuario_telefono,usuario_procedencia_externa,observaciones,fechaDevolucion,fechaProrroga,nombreEntregaExpedientes,estatus FROM $nombreTabla";
$consulta = mysqli_query($conexionMySQL,$comando) or die(mysqli_error($conexionMySQL));
$totalLineas = mysqli_num_rows($consulta);


if ($totalLineas> 0) {
		
print<<<eof

	<!-- SCRIPT LINEA EDITABLE -->
	<script>
	/*LEER VALORES GUARDADOS PREVIAMENTE*/	
	function modificarFormulario_vales_de_prestamo_archivistico(idTabla){
		var ajax=funcionAjax();
		bandera=0;
		_('idTabla').value=idTabla;

	/* VALIDACIONES */
		if (idTabla==''){bandera=1; return false;}
	/* VALIDACIONES */
	
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
		if (bandera==1){alert('proporcione el Identificador ');return false;}
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
	
	
		ajax.open('POST', 'lib/php/CRUD_vales_de_prestamo_archivistico.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_vales_de_prestamo_archivistico= JSON.parse(ajax.responseText);
															_('mensajesRetorno').innerHTML=ajax.responseText;
															
															_('fechaPrestamo_valor_original').value=respuesta_vales_de_prestamo_archivistico.fechaPrestamo;
															_('organoTecnicoAdministrativo_valor_original').value=respuesta_vales_de_prestamo_archivistico.organoTecnicoAdministrativo;
															_('tipoPrestamo_valor_original').value=respuesta_vales_de_prestamo_archivistico.tipoPrestamo;
															_('motivoPrestamo_valor_original').value=respuesta_vales_de_prestamo_archivistico.motivoPrestamo;
															_('usuario_nombre_valor_original').value=respuesta_vales_de_prestamo_archivistico.usuario_nombre;
															_('usuario_cargo_valor_original').value=respuesta_vales_de_prestamo_archivistico.usuario_cargo;
															_('usuario_adscripcion_valor_original').value=respuesta_vales_de_prestamo_archivistico.usuario_adscripcion;
															_('usuario_expediente_valor_original').value=respuesta_vales_de_prestamo_archivistico.usuario_expediente;
															_('usuario_correoe_valor_original').value=respuesta_vales_de_prestamo_archivistico.usuario_correoe;
															_('usuario_telefono_valor_original').value=respuesta_vales_de_prestamo_archivistico.usuario_telefono;
															_('usuario_procedencia_externa_valor_original').value=respuesta_vales_de_prestamo_archivistico.usuario_procedencia_externa;
															_('observaciones_valor_original').value=respuesta_vales_de_prestamo_archivistico.observaciones;
															_('fechaDevolucion_valor_original').value=respuesta_vales_de_prestamo_archivistico.fechaDevolucion;
															_('fechaProrroga_valor_original').value=respuesta_vales_de_prestamo_archivistico.fechaProrroga;
															_('nombreEntregaExpedientes_valor_original').value=respuesta_vales_de_prestamo_archivistico.nombreEntregaExpedientes;
															_('estatus_valor_original').value=respuesta_vales_de_prestamo_archivistico.estatus;
									}
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send('idTabla= '+ idTabla+'&accion=BF2M');
	}//FIN de la funcion modificarFormulario_
	/*LEER*/
	
	
	/*ELIMINAR LINEA SELECCIONADA*/	
	function eliminarLinea_vales_de_prestamo_archivistico(){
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
	
	
		ajax.open('POST', 'lib/php/CRUD_vales_de_prestamo_archivistico.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_vales_de_prestamo_archivistico= JSON.parse(ajax.responseText);
															
															if (respuesta_vales_de_prestamo_archivistico.RESPUESTA=='BORRADO_EXITOSO'){alert('La línea se ha elimando de manera exitosa');location.reload();}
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
	function guardarModificarFormulario_vales_de_prestamo_archivistico(){
		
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
	
	
		ajax.open('POST', 'lib/php/CRUD_vales_de_prestamo_archivistico.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															//alert(ajax.responseText);
															respuesta_vales_de_prestamo_archivistico= JSON.parse(ajax.responseText);
															if (respuesta_vales_de_prestamo_archivistico.RESPUESTA=='MODIFICACION_EXITOSA'){alert('Cambios realizados con éxito');location.reload();}
															else{alert('NO SE REALIZO EL CAMBIO');}
															_('mensajesRetorno').innerHTML=ajax.responseText;
		
										}
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send(
				'accion=xE2M'+
				'&idTabla='+idTabla + 
					'&fechaPrestamo_nuevoValor='+_('fechaPrestamo_valor_original').value+
					'&organoTecnicoAdministrativo_nuevoValor='+_('organoTecnicoAdministrativo_valor_original').value+
					'&tipoPrestamo_nuevoValor='+_('tipoPrestamo_valor_original').value+
					'&motivoPrestamo_nuevoValor='+_('motivoPrestamo_valor_original').value+
					'&usuario_nombre_nuevoValor='+_('usuario_nombre_valor_original').value+
					'&usuario_cargo_nuevoValor='+_('usuario_cargo_valor_original').value+
					'&usuario_adscripcion_nuevoValor='+_('usuario_adscripcion_valor_original').value+
					'&usuario_expediente_nuevoValor='+_('usuario_expediente_valor_original').value+
					'&usuario_correoe_nuevoValor='+_('usuario_correoe_valor_original').value+
					'&usuario_telefono_nuevoValor='+_('usuario_telefono_valor_original').value+
					'&usuario_procedencia_externa_nuevoValor='+_('usuario_procedencia_externa_valor_original').value+
					'&observaciones_nuevoValor='+_('observaciones_valor_original').value+
					'&fechaDevolucion_nuevoValor='+_('fechaDevolucion_valor_original').value+
					'&fechaProrroga_nuevoValor='+_('fechaProrroga_valor_original').value+
					'&nombreEntregaExpedientes_nuevoValor='+_('nombreEntregaExpedientes_valor_original').value+
					'&estatus_nuevoValor='+_('estatus_valor_original').value
		);
	}
/* FIN de la funcion guardarModificarFormulario_ */

	
/* NUEVA LA LINEA  */
	function validarFormularioNuevaLinea_vales_de_prestamo_archivistico(){
	var ajax=funcionAjax();
	bandera=0;

	/* OBJETOS */ 
		
 fechaPrestamo= _('fechaPrestamo_nuevaLinea').value;
 organoTecnicoAdministrativo= _('organoTecnicoAdministrativo_nuevaLinea').value;
 tipoPrestamo= _('tipoPrestamo_nuevaLinea').value;
 motivoPrestamo= _('motivoPrestamo_nuevaLinea').value;
 usuario_nombre= _('usuario_nombre_nuevaLinea').value;
 usuario_cargo= _('usuario_cargo_nuevaLinea').value;
 usuario_adscripcion= _('usuario_adscripcion_nuevaLinea').value;
 usuario_expediente= _('usuario_expediente_nuevaLinea').value;
 usuario_correoe= _('usuario_correoe_nuevaLinea').value;
 usuario_telefono= _('usuario_telefono_nuevaLinea').value;
 usuario_procedencia_externa= _('usuario_procedencia_externa_nuevaLinea').value;
 observaciones= _('observaciones_nuevaLinea').value;
 fechaDevolucion= _('fechaDevolucion_nuevaLinea').value;
 fechaProrroga= _('fechaProrroga_nuevaLinea').value;
 nombreEntregaExpedientes= _('nombreEntregaExpedientes_nuevaLinea').value;
 estatus= _('estatus_nuevaLinea').value;
	/* OBJETOS */ 
			
	/* VALIDACIONES */
		
 if (fechaPrestamo==''){cambiarClase('fechaPrestamo_nuevaLinea','color2  form-control');alert('fechaPrestamo_nuevaLinea');bandera=1; return false;}
 if (organoTecnicoAdministrativo==''){cambiarClase('organoTecnicoAdministrativo_nuevaLinea','color2  form-control');alert('organoTecnicoAdministrativo_nuevaLinea');bandera=1; return false;}
 if (tipoPrestamo==''){cambiarClase('tipoPrestamo_nuevaLinea','color2  form-control');alert('tipoPrestamo_nuevaLinea');bandera=1; return false;}
 if (motivoPrestamo==''){cambiarClase('motivoPrestamo_nuevaLinea','color2  form-control');alert('motivoPrestamo_nuevaLinea');bandera=1; return false;}
 if (usuario_nombre==''){cambiarClase('usuario_nombre_nuevaLinea','color2  form-control');alert('usuario_nombre_nuevaLinea');bandera=1; return false;}
 if (usuario_cargo==''){cambiarClase('usuario_cargo_nuevaLinea','color2  form-control');alert('usuario_cargo_nuevaLinea');bandera=1; return false;}
 if (usuario_adscripcion==''){cambiarClase('usuario_adscripcion_nuevaLinea','color2  form-control');alert('usuario_adscripcion_nuevaLinea');bandera=1; return false;}
 if (usuario_expediente==''){cambiarClase('usuario_expediente_nuevaLinea','color2  form-control');alert('usuario_expediente_nuevaLinea');bandera=1; return false;}
 if (usuario_correoe==''){cambiarClase('usuario_correoe_nuevaLinea','color2  form-control');alert('usuario_correoe_nuevaLinea');bandera=1; return false;}
 if (usuario_telefono==''){cambiarClase('usuario_telefono_nuevaLinea','color2  form-control');alert('usuario_telefono_nuevaLinea');bandera=1; return false;}
 if (usuario_procedencia_externa==''){cambiarClase('usuario_procedencia_externa_nuevaLinea','color2  form-control');alert('usuario_procedencia_externa_nuevaLinea');bandera=1; return false;}
 if (observaciones==''){cambiarClase('observaciones_nuevaLinea','color2  form-control');alert('observaciones_nuevaLinea');bandera=1; return false;}
 if (fechaDevolucion==''){cambiarClase('fechaDevolucion_nuevaLinea','color2  form-control');alert('fechaDevolucion_nuevaLinea');bandera=1; return false;}
 if (fechaProrroga==''){cambiarClase('fechaProrroga_nuevaLinea','color2  form-control');alert('fechaProrroga_nuevaLinea');bandera=1; return false;}
 if (nombreEntregaExpedientes==''){cambiarClase('nombreEntregaExpedientes_nuevaLinea','color2  form-control');alert('nombreEntregaExpedientes_nuevaLinea');bandera=1; return false;}
 if (estatus==''){cambiarClase('estatus_nuevaLinea','color2  form-control');alert('estatus_nuevaLinea');bandera=1; return false;}
	/* VALIDACIONES */

	/*Verifica si algun campo de captura se encuentra vacio*/					
		if (bandera==1){alert('campos incompletos');return false;}
	/*Verifica si algun campo de captura se encuentra vacio*/					
	
		ajax.open('POST', 'lib/php/vales_de_prestamo_archivisticoMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_vales_de_prestamo_archivistico= JSON.parse(ajax.responseText);
															if (respuesta_vales_de_prestamo_archivistico.RESPUESTA=='REGISTRO_EXITOSO'){alert('El registro se realizo con éxito');location.reload();}
															_('mensajesRetorno').innerHTML=ajax.responseText;
									}	
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send(
					
 'fechaPrestamo= '+ fechaPrestamo +
 '&organoTecnicoAdministrativo= '+ organoTecnicoAdministrativo +
 '&tipoPrestamo= '+ tipoPrestamo +
 '&motivoPrestamo= '+ motivoPrestamo +
 '&usuario_nombre= '+ usuario_nombre +
 '&usuario_cargo= '+ usuario_cargo +
 '&usuario_adscripcion= '+ usuario_adscripcion +
 '&usuario_expediente= '+ usuario_expediente +
 '&usuario_correoe= '+ usuario_correoe +
 '&usuario_telefono= '+ usuario_telefono +
 '&usuario_procedencia_externa= '+ usuario_procedencia_externa +
 '&observaciones= '+ observaciones +
 '&fechaDevolucion= '+ fechaDevolucion +
 '&fechaProrroga= '+ fechaProrroga +
 '&nombreEntregaExpedientes= '+ nombreEntregaExpedientes +
 '&estatus= '+ estatus +'&accion=CF2M'
				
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
			<h1>VALE DE PRÉSTAMO ARCHIVO HISTÓRICO Y CONSULTA PÚBLICA</h1>
			<legend class='legends'>DESCRIPCIÓN</legend>
			<div class="comoLinkAlternativo" on="tap:formulario_nuevaLinea.toggle" style='padding:10px;width:150px;' ><span class ='icon icon-plus-circle '></span></div>
		</center>
	</div>
	
	 	<div class=' table-responsive'><table class='table content content-width'><tr><th style='background-color:#353535; color:#ffffff;padding:12pt;'></th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>fechaPrestamo</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>organoTecnicoAdministrativo</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>tipoPrestamo</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>motivoPrestamo</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>usuario_nombre</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>usuario_cargo</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>usuario_adscripcion</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>usuario_expediente</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>usuario_correoe</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>usuario_telefono</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>usuario_procedencia_externa</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>observaciones</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>fechaDevolucion</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>fechaProrroga</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>nombreEntregaExpedientes</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>estatus</th></tr>
eof;
		
	$i=0;
	$color=0;
					
	while ($columnas = mysqli_fetch_assoc($consulta)) {
			$i++;
			
		$idTabla=$columnas['id'];
		$idTabla=codificarV4($idTabla);
	$fechaPrestamo=$columnas["fechaPrestamo"];
$organoTecnicoAdministrativo=$columnas["organoTecnicoAdministrativo"];
$tipoPrestamo=$columnas["tipoPrestamo"];
$motivoPrestamo=$columnas["motivoPrestamo"];
$usuario_nombre=$columnas["usuario_nombre"];
$usuario_cargo=$columnas["usuario_cargo"];
$usuario_adscripcion=$columnas["usuario_adscripcion"];
$usuario_expediente=$columnas["usuario_expediente"];
$usuario_correoe=$columnas["usuario_correoe"];
$usuario_telefono=$columnas["usuario_telefono"];
$usuario_procedencia_externa=$columnas["usuario_procedencia_externa"];
$observaciones=$columnas["observaciones"];
$fechaDevolucion=$columnas["fechaDevolucion"];
$fechaProrroga=$columnas["fechaProrroga"];
$nombreEntregaExpedientes=$columnas["nombreEntregaExpedientes"];
$estatus=$columnas["estatus"];

			echo"<tr class='divs'><td>$i <span class='icon icon-lapiz comoLink' onclick=\"modificarFormulario_vales_de_prestamo_archivistico('$idTabla')\" on='tap:formulario.toggle' ></span></td><td  align='center'>$fechaPrestamo</td><td  align='center'>$organoTecnicoAdministrativo</td><td  align='center'>$tipoPrestamo</td><td  align='center'>$motivoPrestamo</td><td  align='center'>$usuario_nombre</td><td  align='center'>$usuario_cargo</td><td  align='center'>$usuario_adscripcion</td><td  align='center'>$usuario_expediente</td><td  align='center'>$usuario_correoe</td><td  align='center'>$usuario_telefono</td><td  align='center'>$usuario_procedencia_externa</td><td  align='center'>$observaciones</td><td  align='center'>$fechaDevolucion</td><td  align='center'>$fechaProrroga</td><td  align='center'>$nombreEntregaExpedientes</td><td  align='center'>$estatus</td><tr>";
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
					<legend class='legends'><span class='icon icon-lapiz'></span> Datos a modificar  <div onclick='eliminarLinea_vales_de_prestamo_archivistico();' align='right' class='comoLinkAlternativo' style=' width:40px; ' ><span class='icon icon-cross-circle '></span></div></legend>
						<input type='text' id='idTabla'>
						<div class='features'>
							
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='fechaPrestamo_valor_original'>fechaPrestamo</label>
				<input type='text' id='fechaPrestamo_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='organoTecnicoAdministrativo_valor_original'>organoTecnicoAdministrativo</label>
				<input type='text' id='organoTecnicoAdministrativo_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='tipoPrestamo_valor_original'>tipoPrestamo</label>
				<input type='text' id='tipoPrestamo_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='motivoPrestamo_valor_original'>motivoPrestamo</label>
				<input type='text' id='motivoPrestamo_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='usuario_nombre_valor_original'>usuario_nombre</label>
				<input type='text' id='usuario_nombre_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='usuario_cargo_valor_original'>usuario_cargo</label>
				<input type='text' id='usuario_cargo_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='usuario_adscripcion_valor_original'>usuario_adscripcion</label>
				<input type='text' id='usuario_adscripcion_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='usuario_expediente_valor_original'>usuario_expediente</label>
				<input type='text' id='usuario_expediente_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='usuario_correoe_valor_original'>usuario_correoe</label>
				<input type='text' id='usuario_correoe_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='usuario_telefono_valor_original'>usuario_telefono</label>
				<input type='text' id='usuario_telefono_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='usuario_procedencia_externa_valor_original'>usuario_procedencia_externa</label>
				<input type='text' id='usuario_procedencia_externa_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='observaciones_valor_original'>observaciones</label>
				<input type='text' id='observaciones_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='fechaDevolucion_valor_original'>fechaDevolucion</label>
				<input type='text' id='fechaDevolucion_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='fechaProrroga_valor_original'>fechaProrroga</label>
				<input type='text' id='fechaProrroga_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='nombreEntregaExpedientes_valor_original'>nombreEntregaExpedientes</label>
				<input type='text' id='nombreEntregaExpedientes_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='estatus_valor_original'>estatus</label>
				<input type='text' id='estatus_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
							
							
							<div class='feature'>
								<div class='span7' style='text-align:left;' >
									<fieldset style='margin-top:50px; padding-right:30px;'>
										<span class='comoLink botonSubmit' onClick='guardarModificarFormulario_vales_de_prestamo_archivistico();'>Guardar cambios</span>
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
							<label for='fechaPrestamo_nuevaLinea'>fechaPrestamo</label>
							<input type='text' id='fechaPrestamo_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='organoTecnicoAdministrativo_nuevaLinea'>organoTecnicoAdministrativo</label>
							<input type='text' id='organoTecnicoAdministrativo_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='tipoPrestamo_nuevaLinea'>tipoPrestamo</label>
							<input type='text' id='tipoPrestamo_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='motivoPrestamo_nuevaLinea'>motivoPrestamo</label>
							<input type='text' id='motivoPrestamo_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='usuario_nombre_nuevaLinea'>usuario_nombre</label>
							<input type='text' id='usuario_nombre_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='usuario_cargo_nuevaLinea'>usuario_cargo</label>
							<input type='text' id='usuario_cargo_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='usuario_adscripcion_nuevaLinea'>usuario_adscripcion</label>
							<input type='text' id='usuario_adscripcion_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='usuario_expediente_nuevaLinea'>usuario_expediente</label>
							<input type='text' id='usuario_expediente_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='usuario_correoe_nuevaLinea'>usuario_correoe</label>
							<input type='text' id='usuario_correoe_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='usuario_telefono_nuevaLinea'>usuario_telefono</label>
							<input type='text' id='usuario_telefono_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='usuario_procedencia_externa_nuevaLinea'>usuario_procedencia_externa</label>
							<input type='text' id='usuario_procedencia_externa_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='observaciones_nuevaLinea'>observaciones</label>
							<input type='text' id='observaciones_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='fechaDevolucion_nuevaLinea'>fechaDevolucion</label>
							<input type='text' id='fechaDevolucion_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='fechaProrroga_nuevaLinea'>fechaProrroga</label>
							<input type='text' id='fechaProrroga_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='nombreEntregaExpedientes_nuevaLinea'>nombreEntregaExpedientes</label>
							<input type='text' id='nombreEntregaExpedientes_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='estatus_nuevaLinea'>estatus</label>
							<input type='text' id='estatus_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
					
					<div class='feature'>
						<div class='span7' style='text-align:left;' >
								<fieldset style='margin-top:50px; padding-right:30px;'>
									<span class='comoLink botonSubmit' onClick='validarFormularioNuevaLinea_vales_de_prestamo_archivistico();'>Guardar nuevo registro</span>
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
/*Requisito para validar sesion */
include("lib/php/variablesEntorno.php");
session_name("$nombreSesion"); /* ACTRUALIZAR MEDIANTE VARIABLES DE ENTORNO */
session_start();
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
	function modificarFormulario_vales_de_prestamo_archivistico(idTabla){
		var ajax=funcionAjax();
		bandera=0;
		_('idTabla').value=idTabla;

	/* VALIDACIONES */
		if (idTabla==''){bandera=1; return false;}
	/* VALIDACIONES */
	
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
		if (bandera==1){alert('proporcione el Identificador ');return false;}
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
	
	
		ajax.open('POST', 'lib/php/CRUD_vales_de_prestamo_archivistico.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_vales_de_prestamo_archivistico= JSON.parse(ajax.responseText);
															_('mensajesRetorno').innerHTML=ajax.responseText;
															
															_('fechaPrestamo_valor_original').value=respuesta_vales_de_prestamo_archivistico.fechaPrestamo;
															_('organoTecnicoAdministrativo_valor_original').value=respuesta_vales_de_prestamo_archivistico.organoTecnicoAdministrativo;
															_('tipoPrestamo_valor_original').value=respuesta_vales_de_prestamo_archivistico.tipoPrestamo;
															_('motivoPrestamo_valor_original').value=respuesta_vales_de_prestamo_archivistico.motivoPrestamo;
															_('usuario_nombre_valor_original').value=respuesta_vales_de_prestamo_archivistico.usuario_nombre;
															_('usuario_cargo_valor_original').value=respuesta_vales_de_prestamo_archivistico.usuario_cargo;
															_('usuario_adscripcion_valor_original').value=respuesta_vales_de_prestamo_archivistico.usuario_adscripcion;
															_('usuario_expediente_valor_original').value=respuesta_vales_de_prestamo_archivistico.usuario_expediente;
															_('usuario_correoe_valor_original').value=respuesta_vales_de_prestamo_archivistico.usuario_correoe;
															_('usuario_telefono_valor_original').value=respuesta_vales_de_prestamo_archivistico.usuario_telefono;
															_('usuario_procedencia_externa_valor_original').value=respuesta_vales_de_prestamo_archivistico.usuario_procedencia_externa;
															_('observaciones_valor_original').value=respuesta_vales_de_prestamo_archivistico.observaciones;
															_('fechaDevolucion_valor_original').value=respuesta_vales_de_prestamo_archivistico.fechaDevolucion;
															_('fechaProrroga_valor_original').value=respuesta_vales_de_prestamo_archivistico.fechaProrroga;
															_('nombreEntregaExpedientes_valor_original').value=respuesta_vales_de_prestamo_archivistico.nombreEntregaExpedientes;
															_('estatus_valor_original').value=respuesta_vales_de_prestamo_archivistico.estatus;
									}
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send('idTabla= '+ idTabla+'&accion=BF2M');
	}//FIN de la funcion modificarFormulario_
	/*LEER*/
	
	
	/*ELIMINAR LINEA SELECCIONADA*/	
	function eliminarLinea_vales_de_prestamo_archivistico(){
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
	
	
		ajax.open('POST', 'lib/php/CRUD_vales_de_prestamo_archivistico.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_vales_de_prestamo_archivistico= JSON.parse(ajax.responseText);
															
															if (respuesta_vales_de_prestamo_archivistico.RESPUESTA=='BORRADO_EXITOSO'){alert('La línea se ha elimando de manera exitosa');location.reload();}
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
	function guardarModificarFormulario_vales_de_prestamo_archivistico(){
		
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
	
	
		ajax.open('POST', 'lib/php/CRUD_vales_de_prestamo_archivistico.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															//alert(ajax.responseText);
															respuesta_vales_de_prestamo_archivistico= JSON.parse(ajax.responseText);
															if (respuesta_vales_de_prestamo_archivistico.RESPUESTA=='MODIFICACION_EXITOSA'){alert('Cambios realizados con éxito');location.reload();}
															else{alert('NO SE REALIZO EL CAMBIO');}
															_('mensajesRetorno').innerHTML=ajax.responseText;
		
										}
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send(
				'accion=xE2M'+
				'&idTabla='+idTabla + 
					'&fechaPrestamo_nuevoValor='+_('fechaPrestamo_valor_original').value+
					'&organoTecnicoAdministrativo_nuevoValor='+_('organoTecnicoAdministrativo_valor_original').value+
					'&tipoPrestamo_nuevoValor='+_('tipoPrestamo_valor_original').value+
					'&motivoPrestamo_nuevoValor='+_('motivoPrestamo_valor_original').value+
					'&usuario_nombre_nuevoValor='+_('usuario_nombre_valor_original').value+
					'&usuario_cargo_nuevoValor='+_('usuario_cargo_valor_original').value+
					'&usuario_adscripcion_nuevoValor='+_('usuario_adscripcion_valor_original').value+
					'&usuario_expediente_nuevoValor='+_('usuario_expediente_valor_original').value+
					'&usuario_correoe_nuevoValor='+_('usuario_correoe_valor_original').value+
					'&usuario_telefono_nuevoValor='+_('usuario_telefono_valor_original').value+
					'&usuario_procedencia_externa_nuevoValor='+_('usuario_procedencia_externa_valor_original').value+
					'&observaciones_nuevoValor='+_('observaciones_valor_original').value+
					'&fechaDevolucion_nuevoValor='+_('fechaDevolucion_valor_original').value+
					'&fechaProrroga_nuevoValor='+_('fechaProrroga_valor_original').value+
					'&nombreEntregaExpedientes_nuevoValor='+_('nombreEntregaExpedientes_valor_original').value+
					'&estatus_nuevoValor='+_('estatus_valor_original').value
		);
	}
/* FIN de la funcion guardarModificarFormulario_ */

	
/* NUEVA LA LINEA  */
	function validarFormularioNuevaLinea_vales_de_prestamo_archivistico(){
	var ajax=funcionAjax();
	bandera=0;

	/* OBJETOS */ 
		
 fechaPrestamo= _('fechaPrestamo_nuevaLinea').value;
 organoTecnicoAdministrativo= _('organoTecnicoAdministrativo_nuevaLinea').value;
 tipoPrestamo= _('tipoPrestamo_nuevaLinea').value;
 motivoPrestamo= _('motivoPrestamo_nuevaLinea').value;
 usuario_nombre= _('usuario_nombre_nuevaLinea').value;
 usuario_cargo= _('usuario_cargo_nuevaLinea').value;
 usuario_adscripcion= _('usuario_adscripcion_nuevaLinea').value;
 usuario_expediente= _('usuario_expediente_nuevaLinea').value;
 usuario_correoe= _('usuario_correoe_nuevaLinea').value;
 usuario_telefono= _('usuario_telefono_nuevaLinea').value;
 usuario_procedencia_externa= _('usuario_procedencia_externa_nuevaLinea').value;
 observaciones= _('observaciones_nuevaLinea').value;
 fechaDevolucion= _('fechaDevolucion_nuevaLinea').value;
 fechaProrroga= _('fechaProrroga_nuevaLinea').value;
 nombreEntregaExpedientes= _('nombreEntregaExpedientes_nuevaLinea').value;
 estatus= _('estatus_nuevaLinea').value;
	/* OBJETOS */ 
			
	/* VALIDACIONES */
		
 if (fechaPrestamo==''){cambiarClase('fechaPrestamo_nuevaLinea','color2  form-control');alert('fechaPrestamo_nuevaLinea');bandera=1; return false;}
 if (organoTecnicoAdministrativo==''){cambiarClase('organoTecnicoAdministrativo_nuevaLinea','color2  form-control');alert('organoTecnicoAdministrativo_nuevaLinea');bandera=1; return false;}
 if (tipoPrestamo==''){cambiarClase('tipoPrestamo_nuevaLinea','color2  form-control');alert('tipoPrestamo_nuevaLinea');bandera=1; return false;}
 if (motivoPrestamo==''){cambiarClase('motivoPrestamo_nuevaLinea','color2  form-control');alert('motivoPrestamo_nuevaLinea');bandera=1; return false;}
 if (usuario_nombre==''){cambiarClase('usuario_nombre_nuevaLinea','color2  form-control');alert('usuario_nombre_nuevaLinea');bandera=1; return false;}
 if (usuario_cargo==''){cambiarClase('usuario_cargo_nuevaLinea','color2  form-control');alert('usuario_cargo_nuevaLinea');bandera=1; return false;}
 if (usuario_adscripcion==''){cambiarClase('usuario_adscripcion_nuevaLinea','color2  form-control');alert('usuario_adscripcion_nuevaLinea');bandera=1; return false;}
 if (usuario_expediente==''){cambiarClase('usuario_expediente_nuevaLinea','color2  form-control');alert('usuario_expediente_nuevaLinea');bandera=1; return false;}
 if (usuario_correoe==''){cambiarClase('usuario_correoe_nuevaLinea','color2  form-control');alert('usuario_correoe_nuevaLinea');bandera=1; return false;}
 if (usuario_telefono==''){cambiarClase('usuario_telefono_nuevaLinea','color2  form-control');alert('usuario_telefono_nuevaLinea');bandera=1; return false;}
 if (usuario_procedencia_externa==''){cambiarClase('usuario_procedencia_externa_nuevaLinea','color2  form-control');alert('usuario_procedencia_externa_nuevaLinea');bandera=1; return false;}
 if (observaciones==''){cambiarClase('observaciones_nuevaLinea','color2  form-control');alert('observaciones_nuevaLinea');bandera=1; return false;}
 if (fechaDevolucion==''){cambiarClase('fechaDevolucion_nuevaLinea','color2  form-control');alert('fechaDevolucion_nuevaLinea');bandera=1; return false;}
 if (fechaProrroga==''){cambiarClase('fechaProrroga_nuevaLinea','color2  form-control');alert('fechaProrroga_nuevaLinea');bandera=1; return false;}
 if (nombreEntregaExpedientes==''){cambiarClase('nombreEntregaExpedientes_nuevaLinea','color2  form-control');alert('nombreEntregaExpedientes_nuevaLinea');bandera=1; return false;}
 if (estatus==''){cambiarClase('estatus_nuevaLinea','color2  form-control');alert('estatus_nuevaLinea');bandera=1; return false;}
	/* VALIDACIONES */

	/*Verifica si algun campo de captura se encuentra vacio*/					
		if (bandera==1){alert('campos incompletos');return false;}
	/*Verifica si algun campo de captura se encuentra vacio*/					
	
		ajax.open('POST', 'lib/php/vales_de_prestamo_archivisticoMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_vales_de_prestamo_archivistico= JSON.parse(ajax.responseText);
															if (respuesta_vales_de_prestamo_archivistico.RESPUESTA=='REGISTRO_EXITOSO'){alert('El registro se realizo con éxito');location.reload();}
															_('mensajesRetorno').innerHTML=ajax.responseText;
									}	
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send(
					
 'fechaPrestamo= '+ fechaPrestamo +
 '&organoTecnicoAdministrativo= '+ organoTecnicoAdministrativo +
 '&tipoPrestamo= '+ tipoPrestamo +
 '&motivoPrestamo= '+ motivoPrestamo +
 '&usuario_nombre= '+ usuario_nombre +
 '&usuario_cargo= '+ usuario_cargo +
 '&usuario_adscripcion= '+ usuario_adscripcion +
 '&usuario_expediente= '+ usuario_expediente +
 '&usuario_correoe= '+ usuario_correoe +
 '&usuario_telefono= '+ usuario_telefono +
 '&usuario_procedencia_externa= '+ usuario_procedencia_externa +
 '&observaciones= '+ observaciones +
 '&fechaDevolucion= '+ fechaDevolucion +
 '&fechaProrroga= '+ fechaProrroga +
 '&nombreEntregaExpedientes= '+ nombreEntregaExpedientes +
 '&estatus= '+ estatus +'&accion=CF2M'
				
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
							<label for='fechaPrestamo_nuevaLinea'>fechaPrestamo</label>
							<input type='text' id='fechaPrestamo_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='organoTecnicoAdministrativo_nuevaLinea'>organoTecnicoAdministrativo</label>
							<input type='text' id='organoTecnicoAdministrativo_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='tipoPrestamo_nuevaLinea'>tipoPrestamo</label>
							<input type='text' id='tipoPrestamo_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='motivoPrestamo_nuevaLinea'>motivoPrestamo</label>
							<input type='text' id='motivoPrestamo_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='usuario_nombre_nuevaLinea'>usuario_nombre</label>
							<input type='text' id='usuario_nombre_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='usuario_cargo_nuevaLinea'>usuario_cargo</label>
							<input type='text' id='usuario_cargo_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='usuario_adscripcion_nuevaLinea'>usuario_adscripcion</label>
							<input type='text' id='usuario_adscripcion_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='usuario_expediente_nuevaLinea'>usuario_expediente</label>
							<input type='text' id='usuario_expediente_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='usuario_correoe_nuevaLinea'>usuario_correoe</label>
							<input type='text' id='usuario_correoe_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='usuario_telefono_nuevaLinea'>usuario_telefono</label>
							<input type='text' id='usuario_telefono_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='usuario_procedencia_externa_nuevaLinea'>usuario_procedencia_externa</label>
							<input type='text' id='usuario_procedencia_externa_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='observaciones_nuevaLinea'>observaciones</label>
							<input type='text' id='observaciones_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='fechaDevolucion_nuevaLinea'>fechaDevolucion</label>
							<input type='text' id='fechaDevolucion_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='fechaProrroga_nuevaLinea'>fechaProrroga</label>
							<input type='text' id='fechaProrroga_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='nombreEntregaExpedientes_nuevaLinea'>nombreEntregaExpedientes</label>
							<input type='text' id='nombreEntregaExpedientes_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='estatus_nuevaLinea'>estatus</label>
							<input type='text' id='estatus_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
					
					<div class='feature'>
						<div class='span7' style='text-align:left;' >
								<fieldset style='margin-top:50px; padding-right:30px;'>
									<span class='comoLink botonSubmit' onClick='validarFormularioNuevaLinea_vales_de_prestamo_archivistico();'>Guardar nuevo registro</span>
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
/*Requisito para validar sesion */
include("lib/php/variablesEntorno.php");
session_name("$nombreSesion"); /* ACTRUALIZAR MEDIANTE VARIABLES DE ENTORNO */
session_start();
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
$nombreTabla="vales_de_prestamo_archivistico";
$comando = "SELECT id,fechaPrestamo,organoTecnicoAdministrativo,tipoPrestamo,motivoPrestamo,usuario_nombre,usuario_cargo,usuario_adscripcion,usuario_expediente,usuario_correoe,usuario_telefono,usuario_procedencia_externa,observaciones,fechaDevolucion,fechaProrroga,nombreSolicitaExpedientes,nombreAutorizaExpedientes,nombreEntregaExpedientes,nombreQuienEntregaExpedientes,nombreQuienRecibeExpedientes,estatus FROM $nombreTabla";
$consulta = mysqli_query($conexionMySQL,$comando) or die(mysqli_error($conexionMySQL));
$totalLineas = mysqli_num_rows($consulta);


if ($totalLineas> 0) {
		
print<<<eof

	<!-- SCRIPT LINEA EDITABLE -->
	<script>
	/*LEER VALORES GUARDADOS PREVIAMENTE*/	
	function modificarFormulario_vales_de_prestamo_archivistico(idTabla){
		var ajax=funcionAjax();
		bandera=0;
		_('idTabla').value=idTabla;

	/* VALIDACIONES */
		if (idTabla==''){bandera=1; return false;}
	/* VALIDACIONES */
	
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
		if (bandera==1){alert('proporcione el Identificador ');return false;}
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
	
	
		ajax.open('POST', 'lib/php/CRUD_vales_de_prestamo_archivistico.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_vales_de_prestamo_archivistico= JSON.parse(ajax.responseText);
															_('mensajesRetorno').innerHTML=ajax.responseText;
															
															_('fechaPrestamo_valor_original').value=respuesta_vales_de_prestamo_archivistico.fechaPrestamo;
															_('organoTecnicoAdministrativo_valor_original').value=respuesta_vales_de_prestamo_archivistico.organoTecnicoAdministrativo;
															_('tipoPrestamo_valor_original').value=respuesta_vales_de_prestamo_archivistico.tipoPrestamo;
															_('motivoPrestamo_valor_original').value=respuesta_vales_de_prestamo_archivistico.motivoPrestamo;
															_('usuario_nombre_valor_original').value=respuesta_vales_de_prestamo_archivistico.usuario_nombre;
															_('usuario_cargo_valor_original').value=respuesta_vales_de_prestamo_archivistico.usuario_cargo;
															_('usuario_adscripcion_valor_original').value=respuesta_vales_de_prestamo_archivistico.usuario_adscripcion;
															_('usuario_expediente_valor_original').value=respuesta_vales_de_prestamo_archivistico.usuario_expediente;
															_('usuario_correoe_valor_original').value=respuesta_vales_de_prestamo_archivistico.usuario_correoe;
															_('usuario_telefono_valor_original').value=respuesta_vales_de_prestamo_archivistico.usuario_telefono;
															_('usuario_procedencia_externa_valor_original').value=respuesta_vales_de_prestamo_archivistico.usuario_procedencia_externa;
															_('observaciones_valor_original').value=respuesta_vales_de_prestamo_archivistico.observaciones;
															_('fechaDevolucion_valor_original').value=respuesta_vales_de_prestamo_archivistico.fechaDevolucion;
															_('fechaProrroga_valor_original').value=respuesta_vales_de_prestamo_archivistico.fechaProrroga;
															_('nombreSolicitaExpedientes_valor_original').value=respuesta_vales_de_prestamo_archivistico.nombreSolicitaExpedientes;
															_('nombreAutorizaExpedientes_valor_original').value=respuesta_vales_de_prestamo_archivistico.nombreAutorizaExpedientes;
															_('nombreEntregaExpedientes_valor_original').value=respuesta_vales_de_prestamo_archivistico.nombreEntregaExpedientes;
															_('nombreQuienEntregaExpedientes_valor_original').value=respuesta_vales_de_prestamo_archivistico.nombreQuienEntregaExpedientes;
															_('nombreQuienRecibeExpedientes_valor_original').value=respuesta_vales_de_prestamo_archivistico.nombreQuienRecibeExpedientes;
															_('estatus_valor_original').value=respuesta_vales_de_prestamo_archivistico.estatus;
									}
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send('idTabla= '+ idTabla+'&accion=BF2M');
	}//FIN de la funcion modificarFormulario_
	/*LEER*/
	
	
	/*ELIMINAR LINEA SELECCIONADA*/	
	function eliminarLinea_vales_de_prestamo_archivistico(){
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
	
	
		ajax.open('POST', 'lib/php/CRUD_vales_de_prestamo_archivistico.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_vales_de_prestamo_archivistico= JSON.parse(ajax.responseText);
															
															if (respuesta_vales_de_prestamo_archivistico.RESPUESTA=='BORRADO_EXITOSO'){alert('La línea se ha elimando de manera exitosa');location.reload();}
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
	function guardarModificarFormulario_vales_de_prestamo_archivistico(){
		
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
	
	
		ajax.open('POST', 'lib/php/CRUD_vales_de_prestamo_archivistico.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															//alert(ajax.responseText);
															respuesta_vales_de_prestamo_archivistico= JSON.parse(ajax.responseText);
															if (respuesta_vales_de_prestamo_archivistico.RESPUESTA=='MODIFICACION_EXITOSA'){alert('Cambios realizados con éxito');location.reload();}
															else{alert('NO SE REALIZO EL CAMBIO');}
															_('mensajesRetorno').innerHTML=ajax.responseText;
		
										}
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send(
				'accion=xE2M'+
				'&idTabla='+idTabla + 
					'&fechaPrestamo_nuevoValor='+_('fechaPrestamo_valor_original').value+
					'&organoTecnicoAdministrativo_nuevoValor='+_('organoTecnicoAdministrativo_valor_original').value+
					'&tipoPrestamo_nuevoValor='+_('tipoPrestamo_valor_original').value+
					'&motivoPrestamo_nuevoValor='+_('motivoPrestamo_valor_original').value+
					'&usuario_nombre_nuevoValor='+_('usuario_nombre_valor_original').value+
					'&usuario_cargo_nuevoValor='+_('usuario_cargo_valor_original').value+
					'&usuario_adscripcion_nuevoValor='+_('usuario_adscripcion_valor_original').value+
					'&usuario_expediente_nuevoValor='+_('usuario_expediente_valor_original').value+
					'&usuario_correoe_nuevoValor='+_('usuario_correoe_valor_original').value+
					'&usuario_telefono_nuevoValor='+_('usuario_telefono_valor_original').value+
					'&usuario_procedencia_externa_nuevoValor='+_('usuario_procedencia_externa_valor_original').value+
					'&observaciones_nuevoValor='+_('observaciones_valor_original').value+
					'&fechaDevolucion_nuevoValor='+_('fechaDevolucion_valor_original').value+
					'&fechaProrroga_nuevoValor='+_('fechaProrroga_valor_original').value+
					'&nombreSolicitaExpedientes_nuevoValor='+_('nombreSolicitaExpedientes_valor_original').value+
					'&nombreAutorizaExpedientes_nuevoValor='+_('nombreAutorizaExpedientes_valor_original').value+
					'&nombreEntregaExpedientes_nuevoValor='+_('nombreEntregaExpedientes_valor_original').value+
					'&nombreQuienEntregaExpedientes_nuevoValor='+_('nombreQuienEntregaExpedientes_valor_original').value+
					'&nombreQuienRecibeExpedientes_nuevoValor='+_('nombreQuienRecibeExpedientes_valor_original').value+
					'&estatus_nuevoValor='+_('estatus_valor_original').value
		);
	}
/* FIN de la funcion guardarModificarFormulario_ */

	
/* NUEVA LA LINEA  */
	function validarFormularioNuevaLinea_vales_de_prestamo_archivistico(){
	var ajax=funcionAjax();
	bandera=0;

	/* OBJETOS */ 
		
 fechaPrestamo= _('fechaPrestamo_nuevaLinea').value;
 organoTecnicoAdministrativo= _('organoTecnicoAdministrativo_nuevaLinea').value;
 tipoPrestamo= _('tipoPrestamo_nuevaLinea').value;
 motivoPrestamo= _('motivoPrestamo_nuevaLinea').value;
 usuario_nombre= _('usuario_nombre_nuevaLinea').value;
 usuario_cargo= _('usuario_cargo_nuevaLinea').value;
 usuario_adscripcion= _('usuario_adscripcion_nuevaLinea').value;
 usuario_expediente= _('usuario_expediente_nuevaLinea').value;
 usuario_correoe= _('usuario_correoe_nuevaLinea').value;
 usuario_telefono= _('usuario_telefono_nuevaLinea').value;
 usuario_procedencia_externa= _('usuario_procedencia_externa_nuevaLinea').value;
 observaciones= _('observaciones_nuevaLinea').value;
 fechaDevolucion= _('fechaDevolucion_nuevaLinea').value;
 fechaProrroga= _('fechaProrroga_nuevaLinea').value;
 nombreSolicitaExpedientes= _('nombreSolicitaExpedientes_nuevaLinea').value;
 nombreAutorizaExpedientes= _('nombreAutorizaExpedientes_nuevaLinea').value;
 nombreEntregaExpedientes= _('nombreEntregaExpedientes_nuevaLinea').value;
 nombreQuienEntregaExpedientes= _('nombreQuienEntregaExpedientes_nuevaLinea').value;
 nombreQuienRecibeExpedientes= _('nombreQuienRecibeExpedientes_nuevaLinea').value;
 estatus= _('estatus_nuevaLinea').value;
	/* OBJETOS */ 
			
	/* VALIDACIONES */
		
 if (fechaPrestamo==''){cambiarClase('fechaPrestamo_nuevaLinea','color2  form-control');alert('fechaPrestamo_nuevaLinea');bandera=1; return false;}
 if (organoTecnicoAdministrativo==''){cambiarClase('organoTecnicoAdministrativo_nuevaLinea','color2  form-control');alert('organoTecnicoAdministrativo_nuevaLinea');bandera=1; return false;}
 if (tipoPrestamo==''){cambiarClase('tipoPrestamo_nuevaLinea','color2  form-control');alert('tipoPrestamo_nuevaLinea');bandera=1; return false;}
 if (motivoPrestamo==''){cambiarClase('motivoPrestamo_nuevaLinea','color2  form-control');alert('motivoPrestamo_nuevaLinea');bandera=1; return false;}
 if (usuario_nombre==''){cambiarClase('usuario_nombre_nuevaLinea','color2  form-control');alert('usuario_nombre_nuevaLinea');bandera=1; return false;}
 if (usuario_cargo==''){cambiarClase('usuario_cargo_nuevaLinea','color2  form-control');alert('usuario_cargo_nuevaLinea');bandera=1; return false;}
 if (usuario_adscripcion==''){cambiarClase('usuario_adscripcion_nuevaLinea','color2  form-control');alert('usuario_adscripcion_nuevaLinea');bandera=1; return false;}
 if (usuario_expediente==''){cambiarClase('usuario_expediente_nuevaLinea','color2  form-control');alert('usuario_expediente_nuevaLinea');bandera=1; return false;}
 if (usuario_correoe==''){cambiarClase('usuario_correoe_nuevaLinea','color2  form-control');alert('usuario_correoe_nuevaLinea');bandera=1; return false;}
 if (usuario_telefono==''){cambiarClase('usuario_telefono_nuevaLinea','color2  form-control');alert('usuario_telefono_nuevaLinea');bandera=1; return false;}
 if (usuario_procedencia_externa==''){cambiarClase('usuario_procedencia_externa_nuevaLinea','color2  form-control');alert('usuario_procedencia_externa_nuevaLinea');bandera=1; return false;}
 if (observaciones==''){cambiarClase('observaciones_nuevaLinea','color2  form-control');alert('observaciones_nuevaLinea');bandera=1; return false;}
 if (fechaDevolucion==''){cambiarClase('fechaDevolucion_nuevaLinea','color2  form-control');alert('fechaDevolucion_nuevaLinea');bandera=1; return false;}
 if (fechaProrroga==''){cambiarClase('fechaProrroga_nuevaLinea','color2  form-control');alert('fechaProrroga_nuevaLinea');bandera=1; return false;}
 if (nombreSolicitaExpedientes==''){cambiarClase('nombreSolicitaExpedientes_nuevaLinea','color2  form-control');alert('nombreSolicitaExpedientes_nuevaLinea');bandera=1; return false;}
 if (nombreAutorizaExpedientes==''){cambiarClase('nombreAutorizaExpedientes_nuevaLinea','color2  form-control');alert('nombreAutorizaExpedientes_nuevaLinea');bandera=1; return false;}
 if (nombreEntregaExpedientes==''){cambiarClase('nombreEntregaExpedientes_nuevaLinea','color2  form-control');alert('nombreEntregaExpedientes_nuevaLinea');bandera=1; return false;}
 if (nombreQuienEntregaExpedientes==''){cambiarClase('nombreQuienEntregaExpedientes_nuevaLinea','color2  form-control');alert('nombreQuienEntregaExpedientes_nuevaLinea');bandera=1; return false;}
 if (nombreQuienRecibeExpedientes==''){cambiarClase('nombreQuienRecibeExpedientes_nuevaLinea','color2  form-control');alert('nombreQuienRecibeExpedientes_nuevaLinea');bandera=1; return false;}
 if (estatus==''){cambiarClase('estatus_nuevaLinea','color2  form-control');alert('estatus_nuevaLinea');bandera=1; return false;}
	/* VALIDACIONES */

	/*Verifica si algun campo de captura se encuentra vacio*/					
		if (bandera==1){alert('campos incompletos');return false;}
	/*Verifica si algun campo de captura se encuentra vacio*/					
	
		ajax.open('POST', 'lib/php/vales_de_prestamo_archivisticoMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_vales_de_prestamo_archivistico= JSON.parse(ajax.responseText);
															if (respuesta_vales_de_prestamo_archivistico.RESPUESTA=='REGISTRO_EXITOSO'){alert('El registro se realizo con éxito');location.reload();}
															_('mensajesRetorno').innerHTML=ajax.responseText;
									}	
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send(
					
 'fechaPrestamo= '+ fechaPrestamo +
 '&organoTecnicoAdministrativo= '+ organoTecnicoAdministrativo +
 '&tipoPrestamo= '+ tipoPrestamo +
 '&motivoPrestamo= '+ motivoPrestamo +
 '&usuario_nombre= '+ usuario_nombre +
 '&usuario_cargo= '+ usuario_cargo +
 '&usuario_adscripcion= '+ usuario_adscripcion +
 '&usuario_expediente= '+ usuario_expediente +
 '&usuario_correoe= '+ usuario_correoe +
 '&usuario_telefono= '+ usuario_telefono +
 '&usuario_procedencia_externa= '+ usuario_procedencia_externa +
 '&observaciones= '+ observaciones +
 '&fechaDevolucion= '+ fechaDevolucion +
 '&fechaProrroga= '+ fechaProrroga +
 '&nombreSolicitaExpedientes= '+ nombreSolicitaExpedientes +
 '&nombreAutorizaExpedientes= '+ nombreAutorizaExpedientes +
 '&nombreEntregaExpedientes= '+ nombreEntregaExpedientes +
 '&nombreQuienEntregaExpedientes= '+ nombreQuienEntregaExpedientes +
 '&nombreQuienRecibeExpedientes= '+ nombreQuienRecibeExpedientes +
 '&estatus= '+ estatus +'&accion=CF2M'
				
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
			<h1>VALE DE PRÉSTAMO ARCHIVO HISTÓRICO Y CONSULTA PÚBLICA</h1>
			<legend class='legends'>DESCRIPCIÓN</legend>
			<div class="comoLinkAlternativo" on="tap:formulario_nuevaLinea.toggle" style='padding:10px;width:150px;' ><span class ='icon icon-plus-circle '></span></div>
		</center>
	</div>
	
	 	<div class=' table-responsive'><table class='table content content-width'><tr><th style='background-color:#353535; color:#ffffff;padding:12pt;'></th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>fechaPrestamo</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>organoTecnicoAdministrativo</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>tipoPrestamo</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>motivoPrestamo</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>usuario_nombre</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>usuario_cargo</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>usuario_adscripcion</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>usuario_expediente</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>usuario_correoe</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>usuario_telefono</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>usuario_procedencia_externa</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>observaciones</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>fechaDevolucion</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>fechaProrroga</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>nombreSolicitaExpedientes</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>nombreAutorizaExpedientes</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>nombreEntregaExpedientes</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>nombreQuienEntregaExpedientes</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>nombreQuienRecibeExpedientes</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>estatus</th></tr>
eof;
		
	$i=0;
	$color=0;
					
	while ($columnas = mysqli_fetch_assoc($consulta)) {
			$i++;
			
		$idTabla=$columnas['id'];
		$idTabla=codificarV4($idTabla);
	$fechaPrestamo=$columnas["fechaPrestamo"];
$organoTecnicoAdministrativo=$columnas["organoTecnicoAdministrativo"];
$tipoPrestamo=$columnas["tipoPrestamo"];
$motivoPrestamo=$columnas["motivoPrestamo"];
$usuario_nombre=$columnas["usuario_nombre"];
$usuario_cargo=$columnas["usuario_cargo"];
$usuario_adscripcion=$columnas["usuario_adscripcion"];
$usuario_expediente=$columnas["usuario_expediente"];
$usuario_correoe=$columnas["usuario_correoe"];
$usuario_telefono=$columnas["usuario_telefono"];
$usuario_procedencia_externa=$columnas["usuario_procedencia_externa"];
$observaciones=$columnas["observaciones"];
$fechaDevolucion=$columnas["fechaDevolucion"];
$fechaProrroga=$columnas["fechaProrroga"];
$nombreSolicitaExpedientes=$columnas["nombreSolicitaExpedientes"];
$nombreAutorizaExpedientes=$columnas["nombreAutorizaExpedientes"];
$nombreEntregaExpedientes=$columnas["nombreEntregaExpedientes"];
$nombreQuienEntregaExpedientes=$columnas["nombreQuienEntregaExpedientes"];
$nombreQuienRecibeExpedientes=$columnas["nombreQuienRecibeExpedientes"];
$estatus=$columnas["estatus"];

			echo"<tr class='divs'><td>$i <span class='icon icon-lapiz comoLink' onclick=\"modificarFormulario_vales_de_prestamo_archivistico('$idTabla')\" on='tap:formulario.toggle' ></span></td><td  align='center'>$fechaPrestamo</td><td  align='center'>$organoTecnicoAdministrativo</td><td  align='center'>$tipoPrestamo</td><td  align='center'>$motivoPrestamo</td><td  align='center'>$usuario_nombre</td><td  align='center'>$usuario_cargo</td><td  align='center'>$usuario_adscripcion</td><td  align='center'>$usuario_expediente</td><td  align='center'>$usuario_correoe</td><td  align='center'>$usuario_telefono</td><td  align='center'>$usuario_procedencia_externa</td><td  align='center'>$observaciones</td><td  align='center'>$fechaDevolucion</td><td  align='center'>$fechaProrroga</td><td  align='center'>$nombreSolicitaExpedientes</td><td  align='center'>$nombreAutorizaExpedientes</td><td  align='center'>$nombreEntregaExpedientes</td><td  align='center'>$nombreQuienEntregaExpedientes</td><td  align='center'>$nombreQuienRecibeExpedientes</td><td  align='center'>$estatus</td><tr>";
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
					<legend class='legends'><span class='icon icon-lapiz'></span> Datos a modificar  <div onclick='eliminarLinea_vales_de_prestamo_archivistico();' align='right' class='comoLinkAlternativo' style=' width:40px; ' ><span class='icon icon-cross-circle '></span></div></legend>
						<input type='text' id='idTabla'>
						<div class='features'>
							
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='fechaPrestamo_valor_original'>fechaPrestamo</label>
				<input type='text' id='fechaPrestamo_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='organoTecnicoAdministrativo_valor_original'>organoTecnicoAdministrativo</label>
				<input type='text' id='organoTecnicoAdministrativo_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='tipoPrestamo_valor_original'>tipoPrestamo</label>
				<input type='text' id='tipoPrestamo_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='motivoPrestamo_valor_original'>motivoPrestamo</label>
				<input type='text' id='motivoPrestamo_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='usuario_nombre_valor_original'>usuario_nombre</label>
				<input type='text' id='usuario_nombre_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='usuario_cargo_valor_original'>usuario_cargo</label>
				<input type='text' id='usuario_cargo_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='usuario_adscripcion_valor_original'>usuario_adscripcion</label>
				<input type='text' id='usuario_adscripcion_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='usuario_expediente_valor_original'>usuario_expediente</label>
				<input type='text' id='usuario_expediente_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='usuario_correoe_valor_original'>usuario_correoe</label>
				<input type='text' id='usuario_correoe_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='usuario_telefono_valor_original'>usuario_telefono</label>
				<input type='text' id='usuario_telefono_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='usuario_procedencia_externa_valor_original'>usuario_procedencia_externa</label>
				<input type='text' id='usuario_procedencia_externa_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='observaciones_valor_original'>observaciones</label>
				<input type='text' id='observaciones_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='fechaDevolucion_valor_original'>fechaDevolucion</label>
				<input type='text' id='fechaDevolucion_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='fechaProrroga_valor_original'>fechaProrroga</label>
				<input type='text' id='fechaProrroga_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='nombreSolicitaExpedientes_valor_original'>nombreSolicitaExpedientes</label>
				<input type='text' id='nombreSolicitaExpedientes_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='nombreAutorizaExpedientes_valor_original'>nombreAutorizaExpedientes</label>
				<input type='text' id='nombreAutorizaExpedientes_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='nombreEntregaExpedientes_valor_original'>nombreEntregaExpedientes</label>
				<input type='text' id='nombreEntregaExpedientes_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='nombreQuienEntregaExpedientes_valor_original'>nombreQuienEntregaExpedientes</label>
				<input type='text' id='nombreQuienEntregaExpedientes_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='nombreQuienRecibeExpedientes_valor_original'>nombreQuienRecibeExpedientes</label>
				<input type='text' id='nombreQuienRecibeExpedientes_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='estatus_valor_original'>estatus</label>
				<input type='text' id='estatus_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
							
							
							<div class='feature'>
								<div class='span7' style='text-align:left;' >
									<fieldset style='margin-top:50px; padding-right:30px;'>
										<span class='comoLink botonSubmit' onClick='guardarModificarFormulario_vales_de_prestamo_archivistico();'>Guardar cambios</span>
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
							<label for='fechaPrestamo_nuevaLinea'>fechaPrestamo</label>
							<input type='text' id='fechaPrestamo_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='organoTecnicoAdministrativo_nuevaLinea'>organoTecnicoAdministrativo</label>
							<input type='text' id='organoTecnicoAdministrativo_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='tipoPrestamo_nuevaLinea'>tipoPrestamo</label>
							<input type='text' id='tipoPrestamo_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='motivoPrestamo_nuevaLinea'>motivoPrestamo</label>
							<input type='text' id='motivoPrestamo_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='usuario_nombre_nuevaLinea'>usuario_nombre</label>
							<input type='text' id='usuario_nombre_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='usuario_cargo_nuevaLinea'>usuario_cargo</label>
							<input type='text' id='usuario_cargo_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='usuario_adscripcion_nuevaLinea'>usuario_adscripcion</label>
							<input type='text' id='usuario_adscripcion_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='usuario_expediente_nuevaLinea'>usuario_expediente</label>
							<input type='text' id='usuario_expediente_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='usuario_correoe_nuevaLinea'>usuario_correoe</label>
							<input type='text' id='usuario_correoe_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='usuario_telefono_nuevaLinea'>usuario_telefono</label>
							<input type='text' id='usuario_telefono_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='usuario_procedencia_externa_nuevaLinea'>usuario_procedencia_externa</label>
							<input type='text' id='usuario_procedencia_externa_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='observaciones_nuevaLinea'>observaciones</label>
							<input type='text' id='observaciones_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='fechaDevolucion_nuevaLinea'>fechaDevolucion</label>
							<input type='text' id='fechaDevolucion_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='fechaProrroga_nuevaLinea'>fechaProrroga</label>
							<input type='text' id='fechaProrroga_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='nombreSolicitaExpedientes_nuevaLinea'>nombreSolicitaExpedientes</label>
							<input type='text' id='nombreSolicitaExpedientes_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='nombreAutorizaExpedientes_nuevaLinea'>nombreAutorizaExpedientes</label>
							<input type='text' id='nombreAutorizaExpedientes_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='nombreEntregaExpedientes_nuevaLinea'>nombreEntregaExpedientes</label>
							<input type='text' id='nombreEntregaExpedientes_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='nombreQuienEntregaExpedientes_nuevaLinea'>nombreQuienEntregaExpedientes</label>
							<input type='text' id='nombreQuienEntregaExpedientes_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='nombreQuienRecibeExpedientes_nuevaLinea'>nombreQuienRecibeExpedientes</label>
							<input type='text' id='nombreQuienRecibeExpedientes_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='estatus_nuevaLinea'>estatus</label>
							<input type='text' id='estatus_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
					
					<div class='feature'>
						<div class='span7' style='text-align:left;' >
								<fieldset style='margin-top:50px; padding-right:30px;'>
									<span class='comoLink botonSubmit' onClick='validarFormularioNuevaLinea_vales_de_prestamo_archivistico();'>Guardar nuevo registro</span>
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
/*Requisito para validar sesion */
include("lib/php/variablesEntorno.php");
session_name("$nombreSesion"); /* ACTRUALIZAR MEDIANTE VARIABLES DE ENTORNO */
session_start();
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
	function modificarFormulario_vales_de_prestamo_archivistico(idTabla){
		var ajax=funcionAjax();
		bandera=0;
		_('idTabla').value=idTabla;

	/* VALIDACIONES */
		if (idTabla==''){bandera=1; return false;}
	/* VALIDACIONES */
	
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
		if (bandera==1){alert('proporcione el Identificador ');return false;}
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
	
	
		ajax.open('POST', 'lib/php/CRUD_vales_de_prestamo_archivistico.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_vales_de_prestamo_archivistico= JSON.parse(ajax.responseText);
															_('mensajesRetorno').innerHTML=ajax.responseText;
															
															_('fechaPrestamo_valor_original').value=respuesta_vales_de_prestamo_archivistico.fechaPrestamo;
															_('organoTecnicoAdministrativo_valor_original').value=respuesta_vales_de_prestamo_archivistico.organoTecnicoAdministrativo;
															_('tipoPrestamo_valor_original').value=respuesta_vales_de_prestamo_archivistico.tipoPrestamo;
															_('motivoPrestamo_valor_original').value=respuesta_vales_de_prestamo_archivistico.motivoPrestamo;
															_('usuario_nombre_valor_original').value=respuesta_vales_de_prestamo_archivistico.usuario_nombre;
															_('usuario_cargo_valor_original').value=respuesta_vales_de_prestamo_archivistico.usuario_cargo;
															_('usuario_adscripcion_valor_original').value=respuesta_vales_de_prestamo_archivistico.usuario_adscripcion;
															_('usuario_expediente_valor_original').value=respuesta_vales_de_prestamo_archivistico.usuario_expediente;
															_('usuario_correoe_valor_original').value=respuesta_vales_de_prestamo_archivistico.usuario_correoe;
															_('usuario_telefono_valor_original').value=respuesta_vales_de_prestamo_archivistico.usuario_telefono;
															_('usuario_procedencia_externa_valor_original').value=respuesta_vales_de_prestamo_archivistico.usuario_procedencia_externa;
															_('observaciones_valor_original').value=respuesta_vales_de_prestamo_archivistico.observaciones;
															_('fechaDevolucion_valor_original').value=respuesta_vales_de_prestamo_archivistico.fechaDevolucion;
															_('fechaProrroga_valor_original').value=respuesta_vales_de_prestamo_archivistico.fechaProrroga;
															_('nombreSolicitaExpedientes_valor_original').value=respuesta_vales_de_prestamo_archivistico.nombreSolicitaExpedientes;
															_('nombreAutorizaExpedientes_valor_original').value=respuesta_vales_de_prestamo_archivistico.nombreAutorizaExpedientes;
															_('nombreEntregaExpedientes_valor_original').value=respuesta_vales_de_prestamo_archivistico.nombreEntregaExpedientes;
															_('nombreQuienEntregaExpedientes_valor_original').value=respuesta_vales_de_prestamo_archivistico.nombreQuienEntregaExpedientes;
															_('nombreQuienRecibeExpedientes_valor_original').value=respuesta_vales_de_prestamo_archivistico.nombreQuienRecibeExpedientes;
															_('estatus_valor_original').value=respuesta_vales_de_prestamo_archivistico.estatus;
									}
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send('idTabla= '+ idTabla+'&accion=BF2M');
	}//FIN de la funcion modificarFormulario_
	/*LEER*/
	
	
	/*ELIMINAR LINEA SELECCIONADA*/	
	function eliminarLinea_vales_de_prestamo_archivistico(){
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
	
	
		ajax.open('POST', 'lib/php/CRUD_vales_de_prestamo_archivistico.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_vales_de_prestamo_archivistico= JSON.parse(ajax.responseText);
															
															if (respuesta_vales_de_prestamo_archivistico.RESPUESTA=='BORRADO_EXITOSO'){alert('La línea se ha elimando de manera exitosa');location.reload();}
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
	function guardarModificarFormulario_vales_de_prestamo_archivistico(){
		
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
	
	
		ajax.open('POST', 'lib/php/CRUD_vales_de_prestamo_archivistico.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															//alert(ajax.responseText);
															respuesta_vales_de_prestamo_archivistico= JSON.parse(ajax.responseText);
															if (respuesta_vales_de_prestamo_archivistico.RESPUESTA=='MODIFICACION_EXITOSA'){alert('Cambios realizados con éxito');location.reload();}
															else{alert('NO SE REALIZO EL CAMBIO');}
															_('mensajesRetorno').innerHTML=ajax.responseText;
		
										}
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send(
				'accion=xE2M'+
				'&idTabla='+idTabla + 
					'&fechaPrestamo_nuevoValor='+_('fechaPrestamo_valor_original').value+
					'&organoTecnicoAdministrativo_nuevoValor='+_('organoTecnicoAdministrativo_valor_original').value+
					'&tipoPrestamo_nuevoValor='+_('tipoPrestamo_valor_original').value+
					'&motivoPrestamo_nuevoValor='+_('motivoPrestamo_valor_original').value+
					'&usuario_nombre_nuevoValor='+_('usuario_nombre_valor_original').value+
					'&usuario_cargo_nuevoValor='+_('usuario_cargo_valor_original').value+
					'&usuario_adscripcion_nuevoValor='+_('usuario_adscripcion_valor_original').value+
					'&usuario_expediente_nuevoValor='+_('usuario_expediente_valor_original').value+
					'&usuario_correoe_nuevoValor='+_('usuario_correoe_valor_original').value+
					'&usuario_telefono_nuevoValor='+_('usuario_telefono_valor_original').value+
					'&usuario_procedencia_externa_nuevoValor='+_('usuario_procedencia_externa_valor_original').value+
					'&observaciones_nuevoValor='+_('observaciones_valor_original').value+
					'&fechaDevolucion_nuevoValor='+_('fechaDevolucion_valor_original').value+
					'&fechaProrroga_nuevoValor='+_('fechaProrroga_valor_original').value+
					'&nombreSolicitaExpedientes_nuevoValor='+_('nombreSolicitaExpedientes_valor_original').value+
					'&nombreAutorizaExpedientes_nuevoValor='+_('nombreAutorizaExpedientes_valor_original').value+
					'&nombreEntregaExpedientes_nuevoValor='+_('nombreEntregaExpedientes_valor_original').value+
					'&nombreQuienEntregaExpedientes_nuevoValor='+_('nombreQuienEntregaExpedientes_valor_original').value+
					'&nombreQuienRecibeExpedientes_nuevoValor='+_('nombreQuienRecibeExpedientes_valor_original').value+
					'&estatus_nuevoValor='+_('estatus_valor_original').value
		);
	}
/* FIN de la funcion guardarModificarFormulario_ */

	
/* NUEVA LA LINEA  */
	function validarFormularioNuevaLinea_vales_de_prestamo_archivistico(){
	var ajax=funcionAjax();
	bandera=0;

	/* OBJETOS */ 
		
 fechaPrestamo= _('fechaPrestamo_nuevaLinea').value;
 organoTecnicoAdministrativo= _('organoTecnicoAdministrativo_nuevaLinea').value;
 tipoPrestamo= _('tipoPrestamo_nuevaLinea').value;
 motivoPrestamo= _('motivoPrestamo_nuevaLinea').value;
 usuario_nombre= _('usuario_nombre_nuevaLinea').value;
 usuario_cargo= _('usuario_cargo_nuevaLinea').value;
 usuario_adscripcion= _('usuario_adscripcion_nuevaLinea').value;
 usuario_expediente= _('usuario_expediente_nuevaLinea').value;
 usuario_correoe= _('usuario_correoe_nuevaLinea').value;
 usuario_telefono= _('usuario_telefono_nuevaLinea').value;
 usuario_procedencia_externa= _('usuario_procedencia_externa_nuevaLinea').value;
 observaciones= _('observaciones_nuevaLinea').value;
 fechaDevolucion= _('fechaDevolucion_nuevaLinea').value;
 fechaProrroga= _('fechaProrroga_nuevaLinea').value;
 nombreSolicitaExpedientes= _('nombreSolicitaExpedientes_nuevaLinea').value;
 nombreAutorizaExpedientes= _('nombreAutorizaExpedientes_nuevaLinea').value;
 nombreEntregaExpedientes= _('nombreEntregaExpedientes_nuevaLinea').value;
 nombreQuienEntregaExpedientes= _('nombreQuienEntregaExpedientes_nuevaLinea').value;
 nombreQuienRecibeExpedientes= _('nombreQuienRecibeExpedientes_nuevaLinea').value;
 estatus= _('estatus_nuevaLinea').value;
	/* OBJETOS */ 
			
	/* VALIDACIONES */
		
 if (fechaPrestamo==''){cambiarClase('fechaPrestamo_nuevaLinea','color2  form-control');alert('fechaPrestamo_nuevaLinea');bandera=1; return false;}
 if (organoTecnicoAdministrativo==''){cambiarClase('organoTecnicoAdministrativo_nuevaLinea','color2  form-control');alert('organoTecnicoAdministrativo_nuevaLinea');bandera=1; return false;}
 if (tipoPrestamo==''){cambiarClase('tipoPrestamo_nuevaLinea','color2  form-control');alert('tipoPrestamo_nuevaLinea');bandera=1; return false;}
 if (motivoPrestamo==''){cambiarClase('motivoPrestamo_nuevaLinea','color2  form-control');alert('motivoPrestamo_nuevaLinea');bandera=1; return false;}
 if (usuario_nombre==''){cambiarClase('usuario_nombre_nuevaLinea','color2  form-control');alert('usuario_nombre_nuevaLinea');bandera=1; return false;}
 if (usuario_cargo==''){cambiarClase('usuario_cargo_nuevaLinea','color2  form-control');alert('usuario_cargo_nuevaLinea');bandera=1; return false;}
 if (usuario_adscripcion==''){cambiarClase('usuario_adscripcion_nuevaLinea','color2  form-control');alert('usuario_adscripcion_nuevaLinea');bandera=1; return false;}
 if (usuario_expediente==''){cambiarClase('usuario_expediente_nuevaLinea','color2  form-control');alert('usuario_expediente_nuevaLinea');bandera=1; return false;}
 if (usuario_correoe==''){cambiarClase('usuario_correoe_nuevaLinea','color2  form-control');alert('usuario_correoe_nuevaLinea');bandera=1; return false;}
 if (usuario_telefono==''){cambiarClase('usuario_telefono_nuevaLinea','color2  form-control');alert('usuario_telefono_nuevaLinea');bandera=1; return false;}
 if (usuario_procedencia_externa==''){cambiarClase('usuario_procedencia_externa_nuevaLinea','color2  form-control');alert('usuario_procedencia_externa_nuevaLinea');bandera=1; return false;}
 if (observaciones==''){cambiarClase('observaciones_nuevaLinea','color2  form-control');alert('observaciones_nuevaLinea');bandera=1; return false;}
 if (fechaDevolucion==''){cambiarClase('fechaDevolucion_nuevaLinea','color2  form-control');alert('fechaDevolucion_nuevaLinea');bandera=1; return false;}
 if (fechaProrroga==''){cambiarClase('fechaProrroga_nuevaLinea','color2  form-control');alert('fechaProrroga_nuevaLinea');bandera=1; return false;}
 if (nombreSolicitaExpedientes==''){cambiarClase('nombreSolicitaExpedientes_nuevaLinea','color2  form-control');alert('nombreSolicitaExpedientes_nuevaLinea');bandera=1; return false;}
 if (nombreAutorizaExpedientes==''){cambiarClase('nombreAutorizaExpedientes_nuevaLinea','color2  form-control');alert('nombreAutorizaExpedientes_nuevaLinea');bandera=1; return false;}
 if (nombreEntregaExpedientes==''){cambiarClase('nombreEntregaExpedientes_nuevaLinea','color2  form-control');alert('nombreEntregaExpedientes_nuevaLinea');bandera=1; return false;}
 if (nombreQuienEntregaExpedientes==''){cambiarClase('nombreQuienEntregaExpedientes_nuevaLinea','color2  form-control');alert('nombreQuienEntregaExpedientes_nuevaLinea');bandera=1; return false;}
 if (nombreQuienRecibeExpedientes==''){cambiarClase('nombreQuienRecibeExpedientes_nuevaLinea','color2  form-control');alert('nombreQuienRecibeExpedientes_nuevaLinea');bandera=1; return false;}
 if (estatus==''){cambiarClase('estatus_nuevaLinea','color2  form-control');alert('estatus_nuevaLinea');bandera=1; return false;}
	/* VALIDACIONES */

	/*Verifica si algun campo de captura se encuentra vacio*/					
		if (bandera==1){alert('campos incompletos');return false;}
	/*Verifica si algun campo de captura se encuentra vacio*/					
	
		ajax.open('POST', 'lib/php/vales_de_prestamo_archivisticoMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_vales_de_prestamo_archivistico= JSON.parse(ajax.responseText);
															if (respuesta_vales_de_prestamo_archivistico.RESPUESTA=='REGISTRO_EXITOSO'){alert('El registro se realizo con éxito');location.reload();}
															_('mensajesRetorno').innerHTML=ajax.responseText;
									}	
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send(
					
 'fechaPrestamo= '+ fechaPrestamo +
 '&organoTecnicoAdministrativo= '+ organoTecnicoAdministrativo +
 '&tipoPrestamo= '+ tipoPrestamo +
 '&motivoPrestamo= '+ motivoPrestamo +
 '&usuario_nombre= '+ usuario_nombre +
 '&usuario_cargo= '+ usuario_cargo +
 '&usuario_adscripcion= '+ usuario_adscripcion +
 '&usuario_expediente= '+ usuario_expediente +
 '&usuario_correoe= '+ usuario_correoe +
 '&usuario_telefono= '+ usuario_telefono +
 '&usuario_procedencia_externa= '+ usuario_procedencia_externa +
 '&observaciones= '+ observaciones +
 '&fechaDevolucion= '+ fechaDevolucion +
 '&fechaProrroga= '+ fechaProrroga +
 '&nombreSolicitaExpedientes= '+ nombreSolicitaExpedientes +
 '&nombreAutorizaExpedientes= '+ nombreAutorizaExpedientes +
 '&nombreEntregaExpedientes= '+ nombreEntregaExpedientes +
 '&nombreQuienEntregaExpedientes= '+ nombreQuienEntregaExpedientes +
 '&nombreQuienRecibeExpedientes= '+ nombreQuienRecibeExpedientes +
 '&estatus= '+ estatus +'&accion=CF2M'
				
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
							<label for='fechaPrestamo_nuevaLinea'>fechaPrestamo</label>
							<input type='text' id='fechaPrestamo_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='organoTecnicoAdministrativo_nuevaLinea'>organoTecnicoAdministrativo</label>
							<input type='text' id='organoTecnicoAdministrativo_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='tipoPrestamo_nuevaLinea'>tipoPrestamo</label>
							<input type='text' id='tipoPrestamo_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='motivoPrestamo_nuevaLinea'>motivoPrestamo</label>
							<input type='text' id='motivoPrestamo_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='usuario_nombre_nuevaLinea'>usuario_nombre</label>
							<input type='text' id='usuario_nombre_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='usuario_cargo_nuevaLinea'>usuario_cargo</label>
							<input type='text' id='usuario_cargo_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='usuario_adscripcion_nuevaLinea'>usuario_adscripcion</label>
							<input type='text' id='usuario_adscripcion_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='usuario_expediente_nuevaLinea'>usuario_expediente</label>
							<input type='text' id='usuario_expediente_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='usuario_correoe_nuevaLinea'>usuario_correoe</label>
							<input type='text' id='usuario_correoe_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='usuario_telefono_nuevaLinea'>usuario_telefono</label>
							<input type='text' id='usuario_telefono_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='usuario_procedencia_externa_nuevaLinea'>usuario_procedencia_externa</label>
							<input type='text' id='usuario_procedencia_externa_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='observaciones_nuevaLinea'>observaciones</label>
							<input type='text' id='observaciones_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='fechaDevolucion_nuevaLinea'>fechaDevolucion</label>
							<input type='text' id='fechaDevolucion_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='fechaProrroga_nuevaLinea'>fechaProrroga</label>
							<input type='text' id='fechaProrroga_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='nombreSolicitaExpedientes_nuevaLinea'>nombreSolicitaExpedientes</label>
							<input type='text' id='nombreSolicitaExpedientes_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='nombreAutorizaExpedientes_nuevaLinea'>nombreAutorizaExpedientes</label>
							<input type='text' id='nombreAutorizaExpedientes_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='nombreEntregaExpedientes_nuevaLinea'>nombreEntregaExpedientes</label>
							<input type='text' id='nombreEntregaExpedientes_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='nombreQuienEntregaExpedientes_nuevaLinea'>nombreQuienEntregaExpedientes</label>
							<input type='text' id='nombreQuienEntregaExpedientes_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='nombreQuienRecibeExpedientes_nuevaLinea'>nombreQuienRecibeExpedientes</label>
							<input type='text' id='nombreQuienRecibeExpedientes_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='estatus_nuevaLinea'>estatus</label>
							<input type='text' id='estatus_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
					
					<div class='feature'>
						<div class='span7' style='text-align:left;' >
								<fieldset style='margin-top:50px; padding-right:30px;'>
									<span class='comoLink botonSubmit' onClick='validarFormularioNuevaLinea_vales_de_prestamo_archivistico();'>Guardar nuevo registro</span>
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
