
<?php
session_name("sisarco");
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
$nombreTabla="_personal_c_Personal";
$comando = "SELECT id,id,nombre,primerapellido,segundoapellido,id_personal_c_areas,id_personal_c_cargosadministrativos,id_personal_c_cargosorganigrama,foto,enable FROM $nombreTabla";
$consulta = mysqli_query($conexionMySQL,$comando) or die(mysqli_error($conexionMySQL));
$totalLineas = mysqli_num_rows($consulta);


if ($totalLineas> 0) {
		
print<<<eof

	<!-- SCRIPT LINEA EDITABLE -->
	<script>
	/*LEER VALORES GUARDADOS PREVIAMENTE*/	
	function modificarFormulario_RegistroPErsonal(idTabla){
		var ajax=funcionAjax();
		bandera=0;
		_('idTabla').value=idTabla;

	/* VALIDACIONES */
		if (idTabla==''){bandera=1; return false;}
	/* VALIDACIONES */
	
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
		if (bandera==1){alert('proporcione el Identificador ');return false;}
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
	
	
		ajax.open('POST', 'lib/php/RegistroPErsonalMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_RegistroPErsonal= JSON.parse(ajax.responseText);
															_('mensajesRetorno').innerHTML=ajax.responseText;
															
															_('id_valor_original').value=respuesta_RegistroPErsonal.id;
															_('nombre_valor_original').value=respuesta_RegistroPErsonal.nombre;
															_('primerapellido_valor_original').value=respuesta_RegistroPErsonal.primerapellido;
															_('segundoapellido_valor_original').value=respuesta_RegistroPErsonal.segundoapellido;
															_('id_personal_c_areas_valor_original').value=respuesta_RegistroPErsonal.id_personal_c_areas;
															_('id_personal_c_cargosadministrativos_valor_original').value=respuesta_RegistroPErsonal.id_personal_c_cargosadministrativos;
															_('id_personal_c_cargosorganigrama_valor_original').value=respuesta_RegistroPErsonal.id_personal_c_cargosorganigrama;
															_('foto_valor_original').value=respuesta_RegistroPErsonal.foto;
															_('enable_valor_original').value=respuesta_RegistroPErsonal.enable;
									}
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send('idTabla= '+ idTabla+'&accion=BF2M');
	}//FIN de la funcion modificarFormulario_
	/*LEER*/
	
	
	/*ELIMINAR LINEA SELECCIONADA*/	
	function eliminarLinea_RegistroPErsonal(){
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
	
	
		ajax.open('POST', 'lib/php/RegistroPErsonalMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_RegistroPErsonal= JSON.parse(ajax.responseText);
															
															if (respuesta_RegistroPErsonal.RESPUESTA=='BORRADO_EXITOSO'){alert('La línea se ha elimando de manera exitosa');location.reload();}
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
	function guardarModificarFormulario_RegistroPErsonal(){
		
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
	
	
		ajax.open('POST', 'lib/php/RegistroPErsonalMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															//alert(ajax.responseText);
															respuesta_RegistroPErsonal= JSON.parse(ajax.responseText);
															if (respuesta_RegistroPErsonal.RESPUESTA=='MODIFICACION_EXITOSA'){alert('Cambios realizados con éxito');location.reload();}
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
					'&nombre_nuevoValor='+_('nombre_valor_original').value+
					'&primerapellido_nuevoValor='+_('primerapellido_valor_original').value+
					'&segundoapellido_nuevoValor='+_('segundoapellido_valor_original').value+
					'&id_personal_c_areas_nuevoValor='+_('id_personal_c_areas_valor_original').value+
					'&id_personal_c_cargosadministrativos_nuevoValor='+_('id_personal_c_cargosadministrativos_valor_original').value+
					'&id_personal_c_cargosorganigrama_nuevoValor='+_('id_personal_c_cargosorganigrama_valor_original').value+
					'&foto_nuevoValor='+_('foto_valor_original').value+
					'&enable_nuevoValor='+_('enable_valor_original').value
		);
	}
/* FIN de la funcion guardarModificarFormulario_ */

	
/* NUEVA LA LINEA  */
	function validarFormularioNuevaLinea_RegistroPErsonal(){
	var ajax=funcionAjax();
	bandera=0;

	/* OBJETOS */ 
		
 id= _('id_nuevaLinea').value;
 nombre= _('nombre_nuevaLinea').value;
 primerapellido= _('primerapellido_nuevaLinea').value;
 segundoapellido= _('segundoapellido_nuevaLinea').value;
 id_personal_c_areas= _('id_personal_c_areas_nuevaLinea').value;
 id_personal_c_cargosadministrativos= _('id_personal_c_cargosadministrativos_nuevaLinea').value;
 id_personal_c_cargosorganigrama= _('id_personal_c_cargosorganigrama_nuevaLinea').value;
 foto= _('foto_nuevaLinea').value;
 enable= _('enable_nuevaLinea').value;
	/* OBJETOS */ 
			
	/* VALIDACIONES */
		
 if (id==''){cambiarClase('id_nuevaLinea','color2  form-control');alert('id_nuevaLinea');bandera=1; return false;}
 if (nombre==''){cambiarClase('nombre_nuevaLinea','color2  form-control');alert('nombre_nuevaLinea');bandera=1; return false;}
 if (primerapellido==''){cambiarClase('primerapellido_nuevaLinea','color2  form-control');alert('primerapellido_nuevaLinea');bandera=1; return false;}
 if (segundoapellido==''){cambiarClase('segundoapellido_nuevaLinea','color2  form-control');alert('segundoapellido_nuevaLinea');bandera=1; return false;}
 if (id_personal_c_areas==''){cambiarClase('id_personal_c_areas_nuevaLinea','color2  form-control');alert('id_personal_c_areas_nuevaLinea');bandera=1; return false;}
 if (id_personal_c_cargosadministrativos==''){cambiarClase('id_personal_c_cargosadministrativos_nuevaLinea','color2  form-control');alert('id_personal_c_cargosadministrativos_nuevaLinea');bandera=1; return false;}
 if (id_personal_c_cargosorganigrama==''){cambiarClase('id_personal_c_cargosorganigrama_nuevaLinea','color2  form-control');alert('id_personal_c_cargosorganigrama_nuevaLinea');bandera=1; return false;}
 if (foto==''){cambiarClase('foto_nuevaLinea','color2  form-control');alert('foto_nuevaLinea');bandera=1; return false;}
 if (enable==''){cambiarClase('enable_nuevaLinea','color2  form-control');alert('enable_nuevaLinea');bandera=1; return false;}
	/* VALIDACIONES */

	/*Verifica si algun campo de captura se encuentra vacio*/					
		if (bandera==1){alert('campos incompletos');return false;}
	/*Verifica si algun campo de captura se encuentra vacio*/					
	
		ajax.open('POST', 'lib/php/RegistroPErsonalMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_RegistroPErsonal= JSON.parse(ajax.responseText);
															if (respuesta_RegistroPErsonal.RESPUESTA=='REGISTRO_EXITOSO'){alert('El registro se realizo con éxito');location.reload();}
															_('mensajesRetorno').innerHTML=ajax.responseText;
									}	
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send(
					
 'id= '+ id +
 '&nombre= '+ nombre +
 '&primerapellido= '+ primerapellido +
 '&segundoapellido= '+ segundoapellido +
 '&id_personal_c_areas= '+ id_personal_c_areas +
 '&id_personal_c_cargosadministrativos= '+ id_personal_c_cargosadministrativos +
 '&id_personal_c_cargosorganigrama= '+ id_personal_c_cargosorganigrama +
 '&foto= '+ foto +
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
			<h1>Registro de personal</h1>
			<legend class='legends'>DESCRIPCIÓN</legend>
			<div class="comoLinkAlternativo" on="tap:formulario_nuevaLinea.toggle" style='padding:10px;width:150px;' ><span class ='icon icon-plus-circle '></span></div>
		</center>
	</div>
	
	 	<div class=' table-responsive'><table class='table content content-width'><tr><th style='background-color:#353535; color:#ffffff;padding:12pt;'></th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>id</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>nombre</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>primerapellido</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>segundoapellido</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>id_personal_c_areas</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>id_personal_c_cargosadministrativos</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>id_personal_c_cargosorganigrama</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>foto</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>enable</th></tr>
eof;
		
	$i=0;
	$color=0;
					
	while ($columnas = mysqli_fetch_assoc($consulta)) {
			$i++;
			
		$idTabla=$columnas['id'];
		$idTabla=codificarV4($idTabla);
	$id=$columnas["id"];
$nombre=$columnas["nombre"];
$primerapellido=$columnas["primerapellido"];
$segundoapellido=$columnas["segundoapellido"];
$id_personal_c_areas=$columnas["id_personal_c_areas"];
$id_personal_c_cargosadministrativos=$columnas["id_personal_c_cargosadministrativos"];
$id_personal_c_cargosorganigrama=$columnas["id_personal_c_cargosorganigrama"];
$foto=$columnas["foto"];
$enable=$columnas["enable"];

			echo"<tr class='divs'><td>$i <span class='icon icon-lapiz comoLink' onclick=\"modificarFormulario_RegistroPErsonal('$idTabla')\" on='tap:formulario.toggle' ></span></td><td  align='center'>$id</td><td  align='center'>$nombre</td><td  align='center'>$primerapellido</td><td  align='center'>$segundoapellido</td><td  align='center'>$id_personal_c_areas</td><td  align='center'>$id_personal_c_cargosadministrativos</td><td  align='center'>$id_personal_c_cargosorganigrama</td><td  align='center'>$foto</td><td  align='center'>$enable</td><tr>";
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
					<legend class='legends'><span class='icon icon-lapiz'></span> Datos a modificar  <div onclick='eliminarLinea_RegistroPErsonal();' align='right' class='comoLinkAlternativo' style=' width:40px; ' ><span class='icon icon-cross-circle '></span></div></legend>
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
				<label for='nombre_valor_original'>nombre</label>
				<input type='text' id='nombre_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='primerapellido_valor_original'>primerapellido</label>
				<input type='text' id='primerapellido_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='segundoapellido_valor_original'>segundoapellido</label>
				<input type='text' id='segundoapellido_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='id_personal_c_areas_valor_original'>id_personal_c_areas</label>
				<input type='text' id='id_personal_c_areas_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='id_personal_c_cargosadministrativos_valor_original'>id_personal_c_cargosadministrativos</label>
				<input type='text' id='id_personal_c_cargosadministrativos_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='id_personal_c_cargosorganigrama_valor_original'>id_personal_c_cargosorganigrama</label>
				<input type='text' id='id_personal_c_cargosorganigrama_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='foto_valor_original'>foto</label>
				<input type='text' id='foto_valor_original' value='' class='form-control'> 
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
										<span class='comoLink botonSubmit' onClick='guardarModificarFormulario_RegistroPErsonal();'>Guardar cambios</span>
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
							<label for='nombre_nuevaLinea'>nombre</label>
							<input type='text' id='nombre_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='primerapellido_nuevaLinea'>primerapellido</label>
							<input type='text' id='primerapellido_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='segundoapellido_nuevaLinea'>segundoapellido</label>
							<input type='text' id='segundoapellido_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='id_personal_c_areas_nuevaLinea'>id_personal_c_areas</label>
							<input type='text' id='id_personal_c_areas_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='id_personal_c_cargosadministrativos_nuevaLinea'>id_personal_c_cargosadministrativos</label>
							<input type='text' id='id_personal_c_cargosadministrativos_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='id_personal_c_cargosorganigrama_nuevaLinea'>id_personal_c_cargosorganigrama</label>
							<input type='text' id='id_personal_c_cargosorganigrama_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='foto_nuevaLinea'>foto</label>
							<input type='text' id='foto_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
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
									<span class='comoLink botonSubmit' onClick='validarFormularioNuevaLinea_RegistroPErsonal();'>Guardar nuevo registro</span>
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
session_name("sisarco");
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
	function modificarFormulario_RegistroPErsonal(idTabla){
		var ajax=funcionAjax();
		bandera=0;
		_('idTabla').value=idTabla;

	/* VALIDACIONES */
		if (idTabla==''){bandera=1; return false;}
	/* VALIDACIONES */
	
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
		if (bandera==1){alert('proporcione el Identificador ');return false;}
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
	
	
		ajax.open('POST', 'lib/php/RegistroPErsonalMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_RegistroPErsonal= JSON.parse(ajax.responseText);
															_('mensajesRetorno').innerHTML=ajax.responseText;
															
															_('id_valor_original').value=respuesta_RegistroPErsonal.id;
															_('nombre_valor_original').value=respuesta_RegistroPErsonal.nombre;
															_('primerapellido_valor_original').value=respuesta_RegistroPErsonal.primerapellido;
															_('segundoapellido_valor_original').value=respuesta_RegistroPErsonal.segundoapellido;
															_('id_personal_c_areas_valor_original').value=respuesta_RegistroPErsonal.id_personal_c_areas;
															_('id_personal_c_cargosadministrativos_valor_original').value=respuesta_RegistroPErsonal.id_personal_c_cargosadministrativos;
															_('id_personal_c_cargosorganigrama_valor_original').value=respuesta_RegistroPErsonal.id_personal_c_cargosorganigrama;
															_('foto_valor_original').value=respuesta_RegistroPErsonal.foto;
															_('enable_valor_original').value=respuesta_RegistroPErsonal.enable;
									}
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send('idTabla= '+ idTabla+'&accion=BF2M');
	}//FIN de la funcion modificarFormulario_
	/*LEER*/
	
	
	/*ELIMINAR LINEA SELECCIONADA*/	
	function eliminarLinea_RegistroPErsonal(){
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
	
	
		ajax.open('POST', 'lib/php/RegistroPErsonalMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_RegistroPErsonal= JSON.parse(ajax.responseText);
															
															if (respuesta_RegistroPErsonal.RESPUESTA=='BORRADO_EXITOSO'){alert('La línea se ha elimando de manera exitosa');location.reload();}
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
	function guardarModificarFormulario_RegistroPErsonal(){
		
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
	
	
		ajax.open('POST', 'lib/php/RegistroPErsonalMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															//alert(ajax.responseText);
															respuesta_RegistroPErsonal= JSON.parse(ajax.responseText);
															if (respuesta_RegistroPErsonal.RESPUESTA=='MODIFICACION_EXITOSA'){alert('Cambios realizados con éxito');location.reload();}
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
					'&nombre_nuevoValor='+_('nombre_valor_original').value+
					'&primerapellido_nuevoValor='+_('primerapellido_valor_original').value+
					'&segundoapellido_nuevoValor='+_('segundoapellido_valor_original').value+
					'&id_personal_c_areas_nuevoValor='+_('id_personal_c_areas_valor_original').value+
					'&id_personal_c_cargosadministrativos_nuevoValor='+_('id_personal_c_cargosadministrativos_valor_original').value+
					'&id_personal_c_cargosorganigrama_nuevoValor='+_('id_personal_c_cargosorganigrama_valor_original').value+
					'&foto_nuevoValor='+_('foto_valor_original').value+
					'&enable_nuevoValor='+_('enable_valor_original').value
		);
	}
/* FIN de la funcion guardarModificarFormulario_ */

	
/* NUEVA LA LINEA  */
	function validarFormularioNuevaLinea_RegistroPErsonal(){
	var ajax=funcionAjax();
	bandera=0;

	/* OBJETOS */ 
		
 id= _('id_nuevaLinea').value;
 nombre= _('nombre_nuevaLinea').value;
 primerapellido= _('primerapellido_nuevaLinea').value;
 segundoapellido= _('segundoapellido_nuevaLinea').value;
 id_personal_c_areas= _('id_personal_c_areas_nuevaLinea').value;
 id_personal_c_cargosadministrativos= _('id_personal_c_cargosadministrativos_nuevaLinea').value;
 id_personal_c_cargosorganigrama= _('id_personal_c_cargosorganigrama_nuevaLinea').value;
 foto= _('foto_nuevaLinea').value;
 enable= _('enable_nuevaLinea').value;
	/* OBJETOS */ 
			
	/* VALIDACIONES */
		
 if (id==''){cambiarClase('id_nuevaLinea','color2  form-control');alert('id_nuevaLinea');bandera=1; return false;}
 if (nombre==''){cambiarClase('nombre_nuevaLinea','color2  form-control');alert('nombre_nuevaLinea');bandera=1; return false;}
 if (primerapellido==''){cambiarClase('primerapellido_nuevaLinea','color2  form-control');alert('primerapellido_nuevaLinea');bandera=1; return false;}
 if (segundoapellido==''){cambiarClase('segundoapellido_nuevaLinea','color2  form-control');alert('segundoapellido_nuevaLinea');bandera=1; return false;}
 if (id_personal_c_areas==''){cambiarClase('id_personal_c_areas_nuevaLinea','color2  form-control');alert('id_personal_c_areas_nuevaLinea');bandera=1; return false;}
 if (id_personal_c_cargosadministrativos==''){cambiarClase('id_personal_c_cargosadministrativos_nuevaLinea','color2  form-control');alert('id_personal_c_cargosadministrativos_nuevaLinea');bandera=1; return false;}
 if (id_personal_c_cargosorganigrama==''){cambiarClase('id_personal_c_cargosorganigrama_nuevaLinea','color2  form-control');alert('id_personal_c_cargosorganigrama_nuevaLinea');bandera=1; return false;}
 if (foto==''){cambiarClase('foto_nuevaLinea','color2  form-control');alert('foto_nuevaLinea');bandera=1; return false;}
 if (enable==''){cambiarClase('enable_nuevaLinea','color2  form-control');alert('enable_nuevaLinea');bandera=1; return false;}
	/* VALIDACIONES */

	/*Verifica si algun campo de captura se encuentra vacio*/					
		if (bandera==1){alert('campos incompletos');return false;}
	/*Verifica si algun campo de captura se encuentra vacio*/					
	
		ajax.open('POST', 'lib/php/RegistroPErsonalMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_RegistroPErsonal= JSON.parse(ajax.responseText);
															if (respuesta_RegistroPErsonal.RESPUESTA=='REGISTRO_EXITOSO'){alert('El registro se realizo con éxito');location.reload();}
															_('mensajesRetorno').innerHTML=ajax.responseText;
									}	
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send(
					
 'id= '+ id +
 '&nombre= '+ nombre +
 '&primerapellido= '+ primerapellido +
 '&segundoapellido= '+ segundoapellido +
 '&id_personal_c_areas= '+ id_personal_c_areas +
 '&id_personal_c_cargosadministrativos= '+ id_personal_c_cargosadministrativos +
 '&id_personal_c_cargosorganigrama= '+ id_personal_c_cargosorganigrama +
 '&foto= '+ foto +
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
							<label for='nombre_nuevaLinea'>nombre</label>
							<input type='text' id='nombre_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='primerapellido_nuevaLinea'>primerapellido</label>
							<input type='text' id='primerapellido_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='segundoapellido_nuevaLinea'>segundoapellido</label>
							<input type='text' id='segundoapellido_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='id_personal_c_areas_nuevaLinea'>id_personal_c_areas</label>
							<input type='text' id='id_personal_c_areas_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='id_personal_c_cargosadministrativos_nuevaLinea'>id_personal_c_cargosadministrativos</label>
							<input type='text' id='id_personal_c_cargosadministrativos_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='id_personal_c_cargosorganigrama_nuevaLinea'>id_personal_c_cargosorganigrama</label>
							<input type='text' id='id_personal_c_cargosorganigrama_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='foto_nuevaLinea'>foto</label>
							<input type='text' id='foto_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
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
									<span class='comoLink botonSubmit' onClick='validarFormularioNuevaLinea_RegistroPErsonal();'>Guardar nuevo registro</span>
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
session_name("sisarco");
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
$nombreTabla="_personal_c_Personal";
$comando = "SELECT id,id,nombre,primerapellido,segundoapellido,id_personal_c_areas,id_personal_c_cargosadministrativos,id_personal_c_cargosorganigrama,foto,enable FROM $nombreTabla";
$consulta = mysqli_query($conexionMySQL,$comando) or die(mysqli_error($conexionMySQL));
$totalLineas = mysqli_num_rows($consulta);


if ($totalLineas> 0) {
		
print<<<eof

	<!-- SCRIPT LINEA EDITABLE -->
	<script>
	/*LEER VALORES GUARDADOS PREVIAMENTE*/	
	function modificarFormulario_RegistroPErsonal(idTabla){
		var ajax=funcionAjax();
		bandera=0;
		_('idTabla').value=idTabla;

	/* VALIDACIONES */
		if (idTabla==''){bandera=1; return false;}
	/* VALIDACIONES */
	
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
		if (bandera==1){alert('proporcione el Identificador ');return false;}
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
	
	
		ajax.open('POST', 'lib/php/RegistroPErsonalMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_RegistroPErsonal= JSON.parse(ajax.responseText);
															_('mensajesRetorno').innerHTML=ajax.responseText;
															
															_('id_valor_original').value=respuesta_RegistroPErsonal.id;
															_('nombre_valor_original').value=respuesta_RegistroPErsonal.nombre;
															_('primerapellido_valor_original').value=respuesta_RegistroPErsonal.primerapellido;
															_('segundoapellido_valor_original').value=respuesta_RegistroPErsonal.segundoapellido;
															_('id_personal_c_areas_valor_original').value=respuesta_RegistroPErsonal.id_personal_c_areas;
															_('id_personal_c_cargosadministrativos_valor_original').value=respuesta_RegistroPErsonal.id_personal_c_cargosadministrativos;
															_('id_personal_c_cargosorganigrama_valor_original').value=respuesta_RegistroPErsonal.id_personal_c_cargosorganigrama;
															_('foto_valor_original').value=respuesta_RegistroPErsonal.foto;
															_('enable_valor_original').value=respuesta_RegistroPErsonal.enable;
									}
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send('idTabla= '+ idTabla+'&accion=BF2M');
	}//FIN de la funcion modificarFormulario_
	/*LEER*/
	
	
	/*ELIMINAR LINEA SELECCIONADA*/	
	function eliminarLinea_RegistroPErsonal(){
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
	
	
		ajax.open('POST', 'lib/php/RegistroPErsonalMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_RegistroPErsonal= JSON.parse(ajax.responseText);
															
															if (respuesta_RegistroPErsonal.RESPUESTA=='BORRADO_EXITOSO'){alert('La línea se ha elimando de manera exitosa');location.reload();}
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
	function guardarModificarFormulario_RegistroPErsonal(){
		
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
	
	
		ajax.open('POST', 'lib/php/RegistroPErsonalMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															//alert(ajax.responseText);
															respuesta_RegistroPErsonal= JSON.parse(ajax.responseText);
															if (respuesta_RegistroPErsonal.RESPUESTA=='MODIFICACION_EXITOSA'){alert('Cambios realizados con éxito');location.reload();}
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
					'&nombre_nuevoValor='+_('nombre_valor_original').value+
					'&primerapellido_nuevoValor='+_('primerapellido_valor_original').value+
					'&segundoapellido_nuevoValor='+_('segundoapellido_valor_original').value+
					'&id_personal_c_areas_nuevoValor='+_('id_personal_c_areas_valor_original').value+
					'&id_personal_c_cargosadministrativos_nuevoValor='+_('id_personal_c_cargosadministrativos_valor_original').value+
					'&id_personal_c_cargosorganigrama_nuevoValor='+_('id_personal_c_cargosorganigrama_valor_original').value+
					'&foto_nuevoValor='+_('foto_valor_original').value+
					'&enable_nuevoValor='+_('enable_valor_original').value
		);
	}
/* FIN de la funcion guardarModificarFormulario_ */

	
/* NUEVA LA LINEA  */
	function validarFormularioNuevaLinea_RegistroPErsonal(){
	var ajax=funcionAjax();
	bandera=0;

	/* OBJETOS */ 
		
 id= _('id_nuevaLinea').value;
 nombre= _('nombre_nuevaLinea').value;
 primerapellido= _('primerapellido_nuevaLinea').value;
 segundoapellido= _('segundoapellido_nuevaLinea').value;
 id_personal_c_areas= _('id_personal_c_areas_nuevaLinea').value;
 id_personal_c_cargosadministrativos= _('id_personal_c_cargosadministrativos_nuevaLinea').value;
 id_personal_c_cargosorganigrama= _('id_personal_c_cargosorganigrama_nuevaLinea').value;
 foto= _('foto_nuevaLinea').value;
 enable= _('enable_nuevaLinea').value;
	/* OBJETOS */ 
			
	/* VALIDACIONES */
		
 if (id==''){cambiarClase('id_nuevaLinea','color2  form-control');alert('id_nuevaLinea');bandera=1; return false;}
 if (nombre==''){cambiarClase('nombre_nuevaLinea','color2  form-control');alert('nombre_nuevaLinea');bandera=1; return false;}
 if (primerapellido==''){cambiarClase('primerapellido_nuevaLinea','color2  form-control');alert('primerapellido_nuevaLinea');bandera=1; return false;}
 if (segundoapellido==''){cambiarClase('segundoapellido_nuevaLinea','color2  form-control');alert('segundoapellido_nuevaLinea');bandera=1; return false;}
 if (id_personal_c_areas==''){cambiarClase('id_personal_c_areas_nuevaLinea','color2  form-control');alert('id_personal_c_areas_nuevaLinea');bandera=1; return false;}
 if (id_personal_c_cargosadministrativos==''){cambiarClase('id_personal_c_cargosadministrativos_nuevaLinea','color2  form-control');alert('id_personal_c_cargosadministrativos_nuevaLinea');bandera=1; return false;}
 if (id_personal_c_cargosorganigrama==''){cambiarClase('id_personal_c_cargosorganigrama_nuevaLinea','color2  form-control');alert('id_personal_c_cargosorganigrama_nuevaLinea');bandera=1; return false;}
 if (foto==''){cambiarClase('foto_nuevaLinea','color2  form-control');alert('foto_nuevaLinea');bandera=1; return false;}
 if (enable==''){cambiarClase('enable_nuevaLinea','color2  form-control');alert('enable_nuevaLinea');bandera=1; return false;}
	/* VALIDACIONES */

	/*Verifica si algun campo de captura se encuentra vacio*/					
		if (bandera==1){alert('campos incompletos');return false;}
	/*Verifica si algun campo de captura se encuentra vacio*/					
	
		ajax.open('POST', 'lib/php/RegistroPErsonalMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_RegistroPErsonal= JSON.parse(ajax.responseText);
															if (respuesta_RegistroPErsonal.RESPUESTA=='REGISTRO_EXITOSO'){alert('El registro se realizo con éxito');location.reload();}
															_('mensajesRetorno').innerHTML=ajax.responseText;
									}	
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send(
					
 'id= '+ id +
 '&nombre= '+ nombre +
 '&primerapellido= '+ primerapellido +
 '&segundoapellido= '+ segundoapellido +
 '&id_personal_c_areas= '+ id_personal_c_areas +
 '&id_personal_c_cargosadministrativos= '+ id_personal_c_cargosadministrativos +
 '&id_personal_c_cargosorganigrama= '+ id_personal_c_cargosorganigrama +
 '&foto= '+ foto +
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
			<h1>Registro de personal</h1>
			<legend class='legends'>DESCRIPCIÓN</legend>
			<div class="comoLinkAlternativo" on="tap:formulario_nuevaLinea.toggle" style='padding:10px;width:150px;' ><span class ='icon icon-plus-circle '></span></div>
		</center>
	</div>
	
	 	<div class=' table-responsive'><table class='table content content-width'><tr><th style='background-color:#353535; color:#ffffff;padding:12pt;'></th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>id</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>nombre</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>primerapellido</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>segundoapellido</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>id_personal_c_areas</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>id_personal_c_cargosadministrativos</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>id_personal_c_cargosorganigrama</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>foto</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>enable</th></tr>
eof;
		
	$i=0;
	$color=0;
					
	while ($columnas = mysqli_fetch_assoc($consulta)) {
			$i++;
			
		$idTabla=$columnas['id'];
		$idTabla=codificarV4($idTabla);
	$id=$columnas["id"];
$nombre=$columnas["nombre"];
$primerapellido=$columnas["primerapellido"];
$segundoapellido=$columnas["segundoapellido"];
$id_personal_c_areas=$columnas["id_personal_c_areas"];
$id_personal_c_cargosadministrativos=$columnas["id_personal_c_cargosadministrativos"];
$id_personal_c_cargosorganigrama=$columnas["id_personal_c_cargosorganigrama"];
$foto=$columnas["foto"];
$enable=$columnas["enable"];

			echo"<tr class='divs'><td>$i <span class='icon icon-lapiz comoLink' onclick=\"modificarFormulario_RegistroPErsonal('$idTabla')\" on='tap:formulario.toggle' ></span></td><td  align='center'>$id</td><td  align='center'>$nombre</td><td  align='center'>$primerapellido</td><td  align='center'>$segundoapellido</td><td  align='center'>$id_personal_c_areas</td><td  align='center'>$id_personal_c_cargosadministrativos</td><td  align='center'>$id_personal_c_cargosorganigrama</td><td  align='center'>$foto</td><td  align='center'>$enable</td><tr>";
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
					<legend class='legends'><span class='icon icon-lapiz'></span> Datos a modificar  <div onclick='eliminarLinea_RegistroPErsonal();' align='right' class='comoLinkAlternativo' style=' width:40px; ' ><span class='icon icon-cross-circle '></span></div></legend>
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
				<label for='nombre_valor_original'>nombre</label>
				<input type='text' id='nombre_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='primerapellido_valor_original'>primerapellido</label>
				<input type='text' id='primerapellido_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='segundoapellido_valor_original'>segundoapellido</label>
				<input type='text' id='segundoapellido_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='id_personal_c_areas_valor_original'>id_personal_c_areas</label>
				<input type='text' id='id_personal_c_areas_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='id_personal_c_cargosadministrativos_valor_original'>id_personal_c_cargosadministrativos</label>
				<input type='text' id='id_personal_c_cargosadministrativos_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='id_personal_c_cargosorganigrama_valor_original'>id_personal_c_cargosorganigrama</label>
				<input type='text' id='id_personal_c_cargosorganigrama_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='foto_valor_original'>foto</label>
				<input type='text' id='foto_valor_original' value='' class='form-control'> 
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
										<span class='comoLink botonSubmit' onClick='guardarModificarFormulario_RegistroPErsonal();'>Guardar cambios</span>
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
							<label for='nombre_nuevaLinea'>nombre</label>
							<input type='text' id='nombre_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='primerapellido_nuevaLinea'>primerapellido</label>
							<input type='text' id='primerapellido_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='segundoapellido_nuevaLinea'>segundoapellido</label>
							<input type='text' id='segundoapellido_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='id_personal_c_areas_nuevaLinea'>id_personal_c_areas</label>
							<input type='text' id='id_personal_c_areas_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='id_personal_c_cargosadministrativos_nuevaLinea'>id_personal_c_cargosadministrativos</label>
							<input type='text' id='id_personal_c_cargosadministrativos_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='id_personal_c_cargosorganigrama_nuevaLinea'>id_personal_c_cargosorganigrama</label>
							<input type='text' id='id_personal_c_cargosorganigrama_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='foto_nuevaLinea'>foto</label>
							<input type='text' id='foto_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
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
									<span class='comoLink botonSubmit' onClick='validarFormularioNuevaLinea_RegistroPErsonal();'>Guardar nuevo registro</span>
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
session_name("sisarco");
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
	function modificarFormulario_RegistroPErsonal(idTabla){
		var ajax=funcionAjax();
		bandera=0;
		_('idTabla').value=idTabla;

	/* VALIDACIONES */
		if (idTabla==''){bandera=1; return false;}
	/* VALIDACIONES */
	
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
		if (bandera==1){alert('proporcione el Identificador ');return false;}
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
	
	
		ajax.open('POST', 'lib/php/RegistroPErsonalMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_RegistroPErsonal= JSON.parse(ajax.responseText);
															_('mensajesRetorno').innerHTML=ajax.responseText;
															
															_('id_valor_original').value=respuesta_RegistroPErsonal.id;
															_('nombre_valor_original').value=respuesta_RegistroPErsonal.nombre;
															_('primerapellido_valor_original').value=respuesta_RegistroPErsonal.primerapellido;
															_('segundoapellido_valor_original').value=respuesta_RegistroPErsonal.segundoapellido;
															_('id_personal_c_areas_valor_original').value=respuesta_RegistroPErsonal.id_personal_c_areas;
															_('id_personal_c_cargosadministrativos_valor_original').value=respuesta_RegistroPErsonal.id_personal_c_cargosadministrativos;
															_('id_personal_c_cargosorganigrama_valor_original').value=respuesta_RegistroPErsonal.id_personal_c_cargosorganigrama;
															_('foto_valor_original').value=respuesta_RegistroPErsonal.foto;
															_('enable_valor_original').value=respuesta_RegistroPErsonal.enable;
									}
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send('idTabla= '+ idTabla+'&accion=BF2M');
	}//FIN de la funcion modificarFormulario_
	/*LEER*/
	
	
	/*ELIMINAR LINEA SELECCIONADA*/	
	function eliminarLinea_RegistroPErsonal(){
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
	
	
		ajax.open('POST', 'lib/php/RegistroPErsonalMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_RegistroPErsonal= JSON.parse(ajax.responseText);
															
															if (respuesta_RegistroPErsonal.RESPUESTA=='BORRADO_EXITOSO'){alert('La línea se ha elimando de manera exitosa');location.reload();}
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
	function guardarModificarFormulario_RegistroPErsonal(){
		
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
	
	
		ajax.open('POST', 'lib/php/RegistroPErsonalMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															//alert(ajax.responseText);
															respuesta_RegistroPErsonal= JSON.parse(ajax.responseText);
															if (respuesta_RegistroPErsonal.RESPUESTA=='MODIFICACION_EXITOSA'){alert('Cambios realizados con éxito');location.reload();}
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
					'&nombre_nuevoValor='+_('nombre_valor_original').value+
					'&primerapellido_nuevoValor='+_('primerapellido_valor_original').value+
					'&segundoapellido_nuevoValor='+_('segundoapellido_valor_original').value+
					'&id_personal_c_areas_nuevoValor='+_('id_personal_c_areas_valor_original').value+
					'&id_personal_c_cargosadministrativos_nuevoValor='+_('id_personal_c_cargosadministrativos_valor_original').value+
					'&id_personal_c_cargosorganigrama_nuevoValor='+_('id_personal_c_cargosorganigrama_valor_original').value+
					'&foto_nuevoValor='+_('foto_valor_original').value+
					'&enable_nuevoValor='+_('enable_valor_original').value
		);
	}
/* FIN de la funcion guardarModificarFormulario_ */

	
/* NUEVA LA LINEA  */
	function validarFormularioNuevaLinea_RegistroPErsonal(){
	var ajax=funcionAjax();
	bandera=0;

	/* OBJETOS */ 
		
 id= _('id_nuevaLinea').value;
 nombre= _('nombre_nuevaLinea').value;
 primerapellido= _('primerapellido_nuevaLinea').value;
 segundoapellido= _('segundoapellido_nuevaLinea').value;
 id_personal_c_areas= _('id_personal_c_areas_nuevaLinea').value;
 id_personal_c_cargosadministrativos= _('id_personal_c_cargosadministrativos_nuevaLinea').value;
 id_personal_c_cargosorganigrama= _('id_personal_c_cargosorganigrama_nuevaLinea').value;
 foto= _('foto_nuevaLinea').value;
 enable= _('enable_nuevaLinea').value;
	/* OBJETOS */ 
			
	/* VALIDACIONES */
		
 if (id==''){cambiarClase('id_nuevaLinea','color2  form-control');alert('id_nuevaLinea');bandera=1; return false;}
 if (nombre==''){cambiarClase('nombre_nuevaLinea','color2  form-control');alert('nombre_nuevaLinea');bandera=1; return false;}
 if (primerapellido==''){cambiarClase('primerapellido_nuevaLinea','color2  form-control');alert('primerapellido_nuevaLinea');bandera=1; return false;}
 if (segundoapellido==''){cambiarClase('segundoapellido_nuevaLinea','color2  form-control');alert('segundoapellido_nuevaLinea');bandera=1; return false;}
 if (id_personal_c_areas==''){cambiarClase('id_personal_c_areas_nuevaLinea','color2  form-control');alert('id_personal_c_areas_nuevaLinea');bandera=1; return false;}
 if (id_personal_c_cargosadministrativos==''){cambiarClase('id_personal_c_cargosadministrativos_nuevaLinea','color2  form-control');alert('id_personal_c_cargosadministrativos_nuevaLinea');bandera=1; return false;}
 if (id_personal_c_cargosorganigrama==''){cambiarClase('id_personal_c_cargosorganigrama_nuevaLinea','color2  form-control');alert('id_personal_c_cargosorganigrama_nuevaLinea');bandera=1; return false;}
 if (foto==''){cambiarClase('foto_nuevaLinea','color2  form-control');alert('foto_nuevaLinea');bandera=1; return false;}
 if (enable==''){cambiarClase('enable_nuevaLinea','color2  form-control');alert('enable_nuevaLinea');bandera=1; return false;}
	/* VALIDACIONES */

	/*Verifica si algun campo de captura se encuentra vacio*/					
		if (bandera==1){alert('campos incompletos');return false;}
	/*Verifica si algun campo de captura se encuentra vacio*/					
	
		ajax.open('POST', 'lib/php/RegistroPErsonalMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_RegistroPErsonal= JSON.parse(ajax.responseText);
															if (respuesta_RegistroPErsonal.RESPUESTA=='REGISTRO_EXITOSO'){alert('El registro se realizo con éxito');location.reload();}
															_('mensajesRetorno').innerHTML=ajax.responseText;
									}	
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send(
					
 'id= '+ id +
 '&nombre= '+ nombre +
 '&primerapellido= '+ primerapellido +
 '&segundoapellido= '+ segundoapellido +
 '&id_personal_c_areas= '+ id_personal_c_areas +
 '&id_personal_c_cargosadministrativos= '+ id_personal_c_cargosadministrativos +
 '&id_personal_c_cargosorganigrama= '+ id_personal_c_cargosorganigrama +
 '&foto= '+ foto +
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
							<label for='nombre_nuevaLinea'>nombre</label>
							<input type='text' id='nombre_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='primerapellido_nuevaLinea'>primerapellido</label>
							<input type='text' id='primerapellido_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='segundoapellido_nuevaLinea'>segundoapellido</label>
							<input type='text' id='segundoapellido_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='id_personal_c_areas_nuevaLinea'>id_personal_c_areas</label>
							<input type='text' id='id_personal_c_areas_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='id_personal_c_cargosadministrativos_nuevaLinea'>id_personal_c_cargosadministrativos</label>
							<input type='text' id='id_personal_c_cargosadministrativos_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='id_personal_c_cargosorganigrama_nuevaLinea'>id_personal_c_cargosorganigrama</label>
							<input type='text' id='id_personal_c_cargosorganigrama_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='foto_nuevaLinea'>foto</label>
							<input type='text' id='foto_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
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
									<span class='comoLink botonSubmit' onClick='validarFormularioNuevaLinea_RegistroPErsonal();'>Guardar nuevo registro</span>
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
session_name("sisarco");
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
$nombreTabla="_personal_c_Personal";
$comando = "SELECT id,id,nombre,primerapellido,segundoapellido,id_personal_c_areas,id_personal_c_cargosadministrativos,id_personal_c_cargosorganigrama,foto,enable FROM $nombreTabla";
$consulta = mysqli_query($conexionMySQL,$comando) or die(mysqli_error($conexionMySQL));
$totalLineas = mysqli_num_rows($consulta);


if ($totalLineas> 0) {
		
print<<<eof

	<!-- SCRIPT LINEA EDITABLE -->
	<script>
	/*LEER VALORES GUARDADOS PREVIAMENTE*/	
	function modificarFormulario_RegistroPErsonal(idTabla){
		var ajax=funcionAjax();
		bandera=0;
		_('idTabla').value=idTabla;

	/* VALIDACIONES */
		if (idTabla==''){bandera=1; return false;}
	/* VALIDACIONES */
	
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
		if (bandera==1){alert('proporcione el Identificador ');return false;}
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
	
	
		ajax.open('POST', 'lib/php/RegistroPErsonalMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_RegistroPErsonal= JSON.parse(ajax.responseText);
															_('mensajesRetorno').innerHTML=ajax.responseText;
															
															_('id_valor_original').value=respuesta_RegistroPErsonal.id;
															_('nombre_valor_original').value=respuesta_RegistroPErsonal.nombre;
															_('primerapellido_valor_original').value=respuesta_RegistroPErsonal.primerapellido;
															_('segundoapellido_valor_original').value=respuesta_RegistroPErsonal.segundoapellido;
															_('id_personal_c_areas_valor_original').value=respuesta_RegistroPErsonal.id_personal_c_areas;
															_('id_personal_c_cargosadministrativos_valor_original').value=respuesta_RegistroPErsonal.id_personal_c_cargosadministrativos;
															_('id_personal_c_cargosorganigrama_valor_original').value=respuesta_RegistroPErsonal.id_personal_c_cargosorganigrama;
															_('foto_valor_original').value=respuesta_RegistroPErsonal.foto;
															_('enable_valor_original').value=respuesta_RegistroPErsonal.enable;
									}
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send('idTabla= '+ idTabla+'&accion=BF2M');
	}//FIN de la funcion modificarFormulario_
	/*LEER*/
	
	
	/*ELIMINAR LINEA SELECCIONADA*/	
	function eliminarLinea_RegistroPErsonal(){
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
	
	
		ajax.open('POST', 'lib/php/RegistroPErsonalMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_RegistroPErsonal= JSON.parse(ajax.responseText);
															
															if (respuesta_RegistroPErsonal.RESPUESTA=='BORRADO_EXITOSO'){alert('La línea se ha elimando de manera exitosa');location.reload();}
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
	function guardarModificarFormulario_RegistroPErsonal(){
		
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
	
	
		ajax.open('POST', 'lib/php/RegistroPErsonalMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															//alert(ajax.responseText);
															respuesta_RegistroPErsonal= JSON.parse(ajax.responseText);
															if (respuesta_RegistroPErsonal.RESPUESTA=='MODIFICACION_EXITOSA'){alert('Cambios realizados con éxito');location.reload();}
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
					'&nombre_nuevoValor='+_('nombre_valor_original').value+
					'&primerapellido_nuevoValor='+_('primerapellido_valor_original').value+
					'&segundoapellido_nuevoValor='+_('segundoapellido_valor_original').value+
					'&id_personal_c_areas_nuevoValor='+_('id_personal_c_areas_valor_original').value+
					'&id_personal_c_cargosadministrativos_nuevoValor='+_('id_personal_c_cargosadministrativos_valor_original').value+
					'&id_personal_c_cargosorganigrama_nuevoValor='+_('id_personal_c_cargosorganigrama_valor_original').value+
					'&foto_nuevoValor='+_('foto_valor_original').value+
					'&enable_nuevoValor='+_('enable_valor_original').value
		);
	}
/* FIN de la funcion guardarModificarFormulario_ */

	
/* NUEVA LA LINEA  */
	function validarFormularioNuevaLinea_RegistroPErsonal(){
	var ajax=funcionAjax();
	bandera=0;

	/* OBJETOS */ 
		
 id= _('id_nuevaLinea').value;
 nombre= _('nombre_nuevaLinea').value;
 primerapellido= _('primerapellido_nuevaLinea').value;
 segundoapellido= _('segundoapellido_nuevaLinea').value;
 id_personal_c_areas= _('id_personal_c_areas_nuevaLinea').value;
 id_personal_c_cargosadministrativos= _('id_personal_c_cargosadministrativos_nuevaLinea').value;
 id_personal_c_cargosorganigrama= _('id_personal_c_cargosorganigrama_nuevaLinea').value;
 foto= _('foto_nuevaLinea').value;
 enable= _('enable_nuevaLinea').value;
	/* OBJETOS */ 
			
	/* VALIDACIONES */
		
 if (id==''){cambiarClase('id_nuevaLinea','color2  form-control');alert('id_nuevaLinea');bandera=1; return false;}
 if (nombre==''){cambiarClase('nombre_nuevaLinea','color2  form-control');alert('nombre_nuevaLinea');bandera=1; return false;}
 if (primerapellido==''){cambiarClase('primerapellido_nuevaLinea','color2  form-control');alert('primerapellido_nuevaLinea');bandera=1; return false;}
 if (segundoapellido==''){cambiarClase('segundoapellido_nuevaLinea','color2  form-control');alert('segundoapellido_nuevaLinea');bandera=1; return false;}
 if (id_personal_c_areas==''){cambiarClase('id_personal_c_areas_nuevaLinea','color2  form-control');alert('id_personal_c_areas_nuevaLinea');bandera=1; return false;}
 if (id_personal_c_cargosadministrativos==''){cambiarClase('id_personal_c_cargosadministrativos_nuevaLinea','color2  form-control');alert('id_personal_c_cargosadministrativos_nuevaLinea');bandera=1; return false;}
 if (id_personal_c_cargosorganigrama==''){cambiarClase('id_personal_c_cargosorganigrama_nuevaLinea','color2  form-control');alert('id_personal_c_cargosorganigrama_nuevaLinea');bandera=1; return false;}
 if (foto==''){cambiarClase('foto_nuevaLinea','color2  form-control');alert('foto_nuevaLinea');bandera=1; return false;}
 if (enable==''){cambiarClase('enable_nuevaLinea','color2  form-control');alert('enable_nuevaLinea');bandera=1; return false;}
	/* VALIDACIONES */

	/*Verifica si algun campo de captura se encuentra vacio*/					
		if (bandera==1){alert('campos incompletos');return false;}
	/*Verifica si algun campo de captura se encuentra vacio*/					
	
		ajax.open('POST', 'lib/php/RegistroPErsonalMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_RegistroPErsonal= JSON.parse(ajax.responseText);
															if (respuesta_RegistroPErsonal.RESPUESTA=='REGISTRO_EXITOSO'){alert('El registro se realizo con éxito');location.reload();}
															_('mensajesRetorno').innerHTML=ajax.responseText;
									}	
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send(
					
 'id= '+ id +
 '&nombre= '+ nombre +
 '&primerapellido= '+ primerapellido +
 '&segundoapellido= '+ segundoapellido +
 '&id_personal_c_areas= '+ id_personal_c_areas +
 '&id_personal_c_cargosadministrativos= '+ id_personal_c_cargosadministrativos +
 '&id_personal_c_cargosorganigrama= '+ id_personal_c_cargosorganigrama +
 '&foto= '+ foto +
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
			<h1>Registro de personal</h1>
			<legend class='legends'>DESCRIPCIÓN</legend>
			<div class="comoLinkAlternativo" on="tap:formulario_nuevaLinea.toggle" style='padding:10px;width:150px;' ><span class ='icon icon-plus-circle '></span></div>
		</center>
	</div>
	
	 	<div class=' table-responsive'><table class='table content content-width'><tr><th style='background-color:#353535; color:#ffffff;padding:12pt;'></th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>id</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>nombre</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>primerapellido</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>segundoapellido</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>id_personal_c_areas</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>id_personal_c_cargosadministrativos</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>id_personal_c_cargosorganigrama</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>foto</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>enable</th></tr>
eof;
		
	$i=0;
	$color=0;
					
	while ($columnas = mysqli_fetch_assoc($consulta)) {
			$i++;
			
		$idTabla=$columnas['id'];
		$idTabla=codificarV4($idTabla);
	$id=$columnas["id"];
$nombre=$columnas["nombre"];
$primerapellido=$columnas["primerapellido"];
$segundoapellido=$columnas["segundoapellido"];
$id_personal_c_areas=$columnas["id_personal_c_areas"];
$id_personal_c_cargosadministrativos=$columnas["id_personal_c_cargosadministrativos"];
$id_personal_c_cargosorganigrama=$columnas["id_personal_c_cargosorganigrama"];
$foto=$columnas["foto"];
$enable=$columnas["enable"];

			echo"<tr class='divs'><td>$i <span class='icon icon-lapiz comoLink' onclick=\"modificarFormulario_RegistroPErsonal('$idTabla')\" on='tap:formulario.toggle' ></span></td><td  align='center'>$id</td><td  align='center'>$nombre</td><td  align='center'>$primerapellido</td><td  align='center'>$segundoapellido</td><td  align='center'>$id_personal_c_areas</td><td  align='center'>$id_personal_c_cargosadministrativos</td><td  align='center'>$id_personal_c_cargosorganigrama</td><td  align='center'>$foto</td><td  align='center'>$enable</td><tr>";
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
					<legend class='legends'><span class='icon icon-lapiz'></span> Datos a modificar  <div onclick='eliminarLinea_RegistroPErsonal();' align='right' class='comoLinkAlternativo' style=' width:40px; ' ><span class='icon icon-cross-circle '></span></div></legend>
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
				<label for='nombre_valor_original'>nombre</label>
				<input type='text' id='nombre_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='primerapellido_valor_original'>primerapellido</label>
				<input type='text' id='primerapellido_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='segundoapellido_valor_original'>segundoapellido</label>
				<input type='text' id='segundoapellido_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='id_personal_c_areas_valor_original'>id_personal_c_areas</label>
				<input type='text' id='id_personal_c_areas_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='id_personal_c_cargosadministrativos_valor_original'>id_personal_c_cargosadministrativos</label>
				<input type='text' id='id_personal_c_cargosadministrativos_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='id_personal_c_cargosorganigrama_valor_original'>id_personal_c_cargosorganigrama</label>
				<input type='text' id='id_personal_c_cargosorganigrama_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='foto_valor_original'>foto</label>
				<input type='text' id='foto_valor_original' value='' class='form-control'> 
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
										<span class='comoLink botonSubmit' onClick='guardarModificarFormulario_RegistroPErsonal();'>Guardar cambios</span>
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
							<label for='nombre_nuevaLinea'>nombre</label>
							<input type='text' id='nombre_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='primerapellido_nuevaLinea'>primerapellido</label>
							<input type='text' id='primerapellido_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='segundoapellido_nuevaLinea'>segundoapellido</label>
							<input type='text' id='segundoapellido_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='id_personal_c_areas_nuevaLinea'>id_personal_c_areas</label>
							<input type='text' id='id_personal_c_areas_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='id_personal_c_cargosadministrativos_nuevaLinea'>id_personal_c_cargosadministrativos</label>
							<input type='text' id='id_personal_c_cargosadministrativos_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='id_personal_c_cargosorganigrama_nuevaLinea'>id_personal_c_cargosorganigrama</label>
							<input type='text' id='id_personal_c_cargosorganigrama_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='foto_nuevaLinea'>foto</label>
							<input type='text' id='foto_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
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
									<span class='comoLink botonSubmit' onClick='validarFormularioNuevaLinea_RegistroPErsonal();'>Guardar nuevo registro</span>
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
session_name("sisarco");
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
	function modificarFormulario_RegistroPErsonal(idTabla){
		var ajax=funcionAjax();
		bandera=0;
		_('idTabla').value=idTabla;

	/* VALIDACIONES */
		if (idTabla==''){bandera=1; return false;}
	/* VALIDACIONES */
	
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
		if (bandera==1){alert('proporcione el Identificador ');return false;}
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
	
	
		ajax.open('POST', 'lib/php/RegistroPErsonalMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_RegistroPErsonal= JSON.parse(ajax.responseText);
															_('mensajesRetorno').innerHTML=ajax.responseText;
															
															_('id_valor_original').value=respuesta_RegistroPErsonal.id;
															_('nombre_valor_original').value=respuesta_RegistroPErsonal.nombre;
															_('primerapellido_valor_original').value=respuesta_RegistroPErsonal.primerapellido;
															_('segundoapellido_valor_original').value=respuesta_RegistroPErsonal.segundoapellido;
															_('id_personal_c_areas_valor_original').value=respuesta_RegistroPErsonal.id_personal_c_areas;
															_('id_personal_c_cargosadministrativos_valor_original').value=respuesta_RegistroPErsonal.id_personal_c_cargosadministrativos;
															_('id_personal_c_cargosorganigrama_valor_original').value=respuesta_RegistroPErsonal.id_personal_c_cargosorganigrama;
															_('foto_valor_original').value=respuesta_RegistroPErsonal.foto;
															_('enable_valor_original').value=respuesta_RegistroPErsonal.enable;
									}
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send('idTabla= '+ idTabla+'&accion=BF2M');
	}//FIN de la funcion modificarFormulario_
	/*LEER*/
	
	
	/*ELIMINAR LINEA SELECCIONADA*/	
	function eliminarLinea_RegistroPErsonal(){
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
	
	
		ajax.open('POST', 'lib/php/RegistroPErsonalMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_RegistroPErsonal= JSON.parse(ajax.responseText);
															
															if (respuesta_RegistroPErsonal.RESPUESTA=='BORRADO_EXITOSO'){alert('La línea se ha elimando de manera exitosa');location.reload();}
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
	function guardarModificarFormulario_RegistroPErsonal(){
		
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
	
	
		ajax.open('POST', 'lib/php/RegistroPErsonalMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															//alert(ajax.responseText);
															respuesta_RegistroPErsonal= JSON.parse(ajax.responseText);
															if (respuesta_RegistroPErsonal.RESPUESTA=='MODIFICACION_EXITOSA'){alert('Cambios realizados con éxito');location.reload();}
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
					'&nombre_nuevoValor='+_('nombre_valor_original').value+
					'&primerapellido_nuevoValor='+_('primerapellido_valor_original').value+
					'&segundoapellido_nuevoValor='+_('segundoapellido_valor_original').value+
					'&id_personal_c_areas_nuevoValor='+_('id_personal_c_areas_valor_original').value+
					'&id_personal_c_cargosadministrativos_nuevoValor='+_('id_personal_c_cargosadministrativos_valor_original').value+
					'&id_personal_c_cargosorganigrama_nuevoValor='+_('id_personal_c_cargosorganigrama_valor_original').value+
					'&foto_nuevoValor='+_('foto_valor_original').value+
					'&enable_nuevoValor='+_('enable_valor_original').value
		);
	}
/* FIN de la funcion guardarModificarFormulario_ */

	
/* NUEVA LA LINEA  */
	function validarFormularioNuevaLinea_RegistroPErsonal(){
	var ajax=funcionAjax();
	bandera=0;

	/* OBJETOS */ 
		
 id= _('id_nuevaLinea').value;
 nombre= _('nombre_nuevaLinea').value;
 primerapellido= _('primerapellido_nuevaLinea').value;
 segundoapellido= _('segundoapellido_nuevaLinea').value;
 id_personal_c_areas= _('id_personal_c_areas_nuevaLinea').value;
 id_personal_c_cargosadministrativos= _('id_personal_c_cargosadministrativos_nuevaLinea').value;
 id_personal_c_cargosorganigrama= _('id_personal_c_cargosorganigrama_nuevaLinea').value;
 foto= _('foto_nuevaLinea').value;
 enable= _('enable_nuevaLinea').value;
	/* OBJETOS */ 
			
	/* VALIDACIONES */
		
 if (id==''){cambiarClase('id_nuevaLinea','color2  form-control');alert('id_nuevaLinea');bandera=1; return false;}
 if (nombre==''){cambiarClase('nombre_nuevaLinea','color2  form-control');alert('nombre_nuevaLinea');bandera=1; return false;}
 if (primerapellido==''){cambiarClase('primerapellido_nuevaLinea','color2  form-control');alert('primerapellido_nuevaLinea');bandera=1; return false;}
 if (segundoapellido==''){cambiarClase('segundoapellido_nuevaLinea','color2  form-control');alert('segundoapellido_nuevaLinea');bandera=1; return false;}
 if (id_personal_c_areas==''){cambiarClase('id_personal_c_areas_nuevaLinea','color2  form-control');alert('id_personal_c_areas_nuevaLinea');bandera=1; return false;}
 if (id_personal_c_cargosadministrativos==''){cambiarClase('id_personal_c_cargosadministrativos_nuevaLinea','color2  form-control');alert('id_personal_c_cargosadministrativos_nuevaLinea');bandera=1; return false;}
 if (id_personal_c_cargosorganigrama==''){cambiarClase('id_personal_c_cargosorganigrama_nuevaLinea','color2  form-control');alert('id_personal_c_cargosorganigrama_nuevaLinea');bandera=1; return false;}
 if (foto==''){cambiarClase('foto_nuevaLinea','color2  form-control');alert('foto_nuevaLinea');bandera=1; return false;}
 if (enable==''){cambiarClase('enable_nuevaLinea','color2  form-control');alert('enable_nuevaLinea');bandera=1; return false;}
	/* VALIDACIONES */

	/*Verifica si algun campo de captura se encuentra vacio*/					
		if (bandera==1){alert('campos incompletos');return false;}
	/*Verifica si algun campo de captura se encuentra vacio*/					
	
		ajax.open('POST', 'lib/php/RegistroPErsonalMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_RegistroPErsonal= JSON.parse(ajax.responseText);
															if (respuesta_RegistroPErsonal.RESPUESTA=='REGISTRO_EXITOSO'){alert('El registro se realizo con éxito');location.reload();}
															_('mensajesRetorno').innerHTML=ajax.responseText;
									}	
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send(
					
 'id= '+ id +
 '&nombre= '+ nombre +
 '&primerapellido= '+ primerapellido +
 '&segundoapellido= '+ segundoapellido +
 '&id_personal_c_areas= '+ id_personal_c_areas +
 '&id_personal_c_cargosadministrativos= '+ id_personal_c_cargosadministrativos +
 '&id_personal_c_cargosorganigrama= '+ id_personal_c_cargosorganigrama +
 '&foto= '+ foto +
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
							<label for='nombre_nuevaLinea'>nombre</label>
							<input type='text' id='nombre_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='primerapellido_nuevaLinea'>primerapellido</label>
							<input type='text' id='primerapellido_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='segundoapellido_nuevaLinea'>segundoapellido</label>
							<input type='text' id='segundoapellido_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='id_personal_c_areas_nuevaLinea'>id_personal_c_areas</label>
							<input type='text' id='id_personal_c_areas_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='id_personal_c_cargosadministrativos_nuevaLinea'>id_personal_c_cargosadministrativos</label>
							<input type='text' id='id_personal_c_cargosadministrativos_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='id_personal_c_cargosorganigrama_nuevaLinea'>id_personal_c_cargosorganigrama</label>
							<input type='text' id='id_personal_c_cargosorganigrama_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='foto_nuevaLinea'>foto</label>
							<input type='text' id='foto_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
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
									<span class='comoLink botonSubmit' onClick='validarFormularioNuevaLinea_RegistroPErsonal();'>Guardar nuevo registro</span>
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
$nombreTabla="_personal_c_Personal";
$comando = "SELECT id,id,nombre,primerapellido,segundoapellido,id_personal_c_areas,id_personal_c_cargosadministrativos,id_personal_c_cargosorganigrama,foto,enable FROM $nombreTabla";
$consulta = mysqli_query($conexionMySQL,$comando) or die(mysqli_error($conexionMySQL));
$totalLineas = mysqli_num_rows($consulta);


if ($totalLineas> 0) {
		
print<<<eof

	<!-- SCRIPT LINEA EDITABLE -->
	<script>
	/*LEER VALORES GUARDADOS PREVIAMENTE*/	
	function modificarFormulario_RegistroPErsonal(idTabla){
		var ajax=funcionAjax();
		bandera=0;
		_('idTabla').value=idTabla;

	/* VALIDACIONES */
		if (idTabla==''){bandera=1; return false;}
	/* VALIDACIONES */
	
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
		if (bandera==1){alert('proporcione el Identificador ');return false;}
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
	
	
		ajax.open('POST', 'lib/php/RegistroPErsonalMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_RegistroPErsonal= JSON.parse(ajax.responseText);
															_('mensajesRetorno').innerHTML=ajax.responseText;
															
															_('id_valor_original').value=respuesta_RegistroPErsonal.id;
															_('nombre_valor_original').value=respuesta_RegistroPErsonal.nombre;
															_('primerapellido_valor_original').value=respuesta_RegistroPErsonal.primerapellido;
															_('segundoapellido_valor_original').value=respuesta_RegistroPErsonal.segundoapellido;
															_('id_personal_c_areas_valor_original').value=respuesta_RegistroPErsonal.id_personal_c_areas;
															_('id_personal_c_cargosadministrativos_valor_original').value=respuesta_RegistroPErsonal.id_personal_c_cargosadministrativos;
															_('id_personal_c_cargosorganigrama_valor_original').value=respuesta_RegistroPErsonal.id_personal_c_cargosorganigrama;
															_('foto_valor_original').value=respuesta_RegistroPErsonal.foto;
															_('enable_valor_original').value=respuesta_RegistroPErsonal.enable;
									}
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send('idTabla= '+ idTabla+'&accion=BF2M');
	}//FIN de la funcion modificarFormulario_
	/*LEER*/
	
	
	/*ELIMINAR LINEA SELECCIONADA*/	
	function eliminarLinea_RegistroPErsonal(){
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
	
	
		ajax.open('POST', 'lib/php/RegistroPErsonalMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_RegistroPErsonal= JSON.parse(ajax.responseText);
															
															if (respuesta_RegistroPErsonal.RESPUESTA=='BORRADO_EXITOSO'){alert('La línea se ha elimando de manera exitosa');location.reload();}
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
	function guardarModificarFormulario_RegistroPErsonal(){
		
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
	
	
		ajax.open('POST', 'lib/php/RegistroPErsonalMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															//alert(ajax.responseText);
															respuesta_RegistroPErsonal= JSON.parse(ajax.responseText);
															if (respuesta_RegistroPErsonal.RESPUESTA=='MODIFICACION_EXITOSA'){alert('Cambios realizados con éxito');location.reload();}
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
					'&nombre_nuevoValor='+_('nombre_valor_original').value+
					'&primerapellido_nuevoValor='+_('primerapellido_valor_original').value+
					'&segundoapellido_nuevoValor='+_('segundoapellido_valor_original').value+
					'&id_personal_c_areas_nuevoValor='+_('id_personal_c_areas_valor_original').value+
					'&id_personal_c_cargosadministrativos_nuevoValor='+_('id_personal_c_cargosadministrativos_valor_original').value+
					'&id_personal_c_cargosorganigrama_nuevoValor='+_('id_personal_c_cargosorganigrama_valor_original').value+
					'&foto_nuevoValor='+_('foto_valor_original').value+
					'&enable_nuevoValor='+_('enable_valor_original').value
		);
	}
/* FIN de la funcion guardarModificarFormulario_ */

	
/* NUEVA LA LINEA  */
	function validarFormularioNuevaLinea_RegistroPErsonal(){
	var ajax=funcionAjax();
	bandera=0;

	/* OBJETOS */ 
		
 id= _('id_nuevaLinea').value;
 nombre= _('nombre_nuevaLinea').value;
 primerapellido= _('primerapellido_nuevaLinea').value;
 segundoapellido= _('segundoapellido_nuevaLinea').value;
 id_personal_c_areas= _('id_personal_c_areas_nuevaLinea').value;
 id_personal_c_cargosadministrativos= _('id_personal_c_cargosadministrativos_nuevaLinea').value;
 id_personal_c_cargosorganigrama= _('id_personal_c_cargosorganigrama_nuevaLinea').value;
 foto= _('foto_nuevaLinea').value;
 enable= _('enable_nuevaLinea').value;
	/* OBJETOS */ 
			
	/* VALIDACIONES */
		
 if (id==''){cambiarClase('id_nuevaLinea','color2  form-control');alert('id_nuevaLinea');bandera=1; return false;}
 if (nombre==''){cambiarClase('nombre_nuevaLinea','color2  form-control');alert('nombre_nuevaLinea');bandera=1; return false;}
 if (primerapellido==''){cambiarClase('primerapellido_nuevaLinea','color2  form-control');alert('primerapellido_nuevaLinea');bandera=1; return false;}
 if (segundoapellido==''){cambiarClase('segundoapellido_nuevaLinea','color2  form-control');alert('segundoapellido_nuevaLinea');bandera=1; return false;}
 if (id_personal_c_areas==''){cambiarClase('id_personal_c_areas_nuevaLinea','color2  form-control');alert('id_personal_c_areas_nuevaLinea');bandera=1; return false;}
 if (id_personal_c_cargosadministrativos==''){cambiarClase('id_personal_c_cargosadministrativos_nuevaLinea','color2  form-control');alert('id_personal_c_cargosadministrativos_nuevaLinea');bandera=1; return false;}
 if (id_personal_c_cargosorganigrama==''){cambiarClase('id_personal_c_cargosorganigrama_nuevaLinea','color2  form-control');alert('id_personal_c_cargosorganigrama_nuevaLinea');bandera=1; return false;}
 if (foto==''){cambiarClase('foto_nuevaLinea','color2  form-control');alert('foto_nuevaLinea');bandera=1; return false;}
 if (enable==''){cambiarClase('enable_nuevaLinea','color2  form-control');alert('enable_nuevaLinea');bandera=1; return false;}
	/* VALIDACIONES */

	/*Verifica si algun campo de captura se encuentra vacio*/					
		if (bandera==1){alert('campos incompletos');return false;}
	/*Verifica si algun campo de captura se encuentra vacio*/					
	
		ajax.open('POST', 'lib/php/RegistroPErsonalMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_RegistroPErsonal= JSON.parse(ajax.responseText);
															if (respuesta_RegistroPErsonal.RESPUESTA=='REGISTRO_EXITOSO'){alert('El registro se realizo con éxito');location.reload();}
															_('mensajesRetorno').innerHTML=ajax.responseText;
									}	
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send(
					
 'id= '+ id +
 '&nombre= '+ nombre +
 '&primerapellido= '+ primerapellido +
 '&segundoapellido= '+ segundoapellido +
 '&id_personal_c_areas= '+ id_personal_c_areas +
 '&id_personal_c_cargosadministrativos= '+ id_personal_c_cargosadministrativos +
 '&id_personal_c_cargosorganigrama= '+ id_personal_c_cargosorganigrama +
 '&foto= '+ foto +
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
			<h1>Registro de personal</h1>
			<legend class='legends'>DESCRIPCIÓN</legend>
			<div class="comoLinkAlternativo" on="tap:formulario_nuevaLinea.toggle" style='padding:10px;width:150px;' ><span class ='icon icon-plus-circle '></span></div>
		</center>
	</div>
	
	 	<div class=' table-responsive'><table class='table content content-width'><tr><th style='background-color:#353535; color:#ffffff;padding:12pt;'></th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>id</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>nombre</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>primerapellido</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>segundoapellido</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>id_personal_c_areas</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>id_personal_c_cargosadministrativos</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>id_personal_c_cargosorganigrama</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>foto</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>enable</th></tr>
eof;
		
	$i=0;
	$color=0;
					
	while ($columnas = mysqli_fetch_assoc($consulta)) {
			$i++;
			
		$idTabla=$columnas['id'];
		$idTabla=codificarV4($idTabla);
	$id=$columnas["id"];
$nombre=$columnas["nombre"];
$primerapellido=$columnas["primerapellido"];
$segundoapellido=$columnas["segundoapellido"];
$id_personal_c_areas=$columnas["id_personal_c_areas"];
$id_personal_c_cargosadministrativos=$columnas["id_personal_c_cargosadministrativos"];
$id_personal_c_cargosorganigrama=$columnas["id_personal_c_cargosorganigrama"];
$foto=$columnas["foto"];
$enable=$columnas["enable"];

			echo"<tr class='divs'><td>$i <span class='icon icon-lapiz comoLink' onclick=\"modificarFormulario_RegistroPErsonal('$idTabla')\" on='tap:formulario.toggle' ></span></td><td  align='center'>$id</td><td  align='center'>$nombre</td><td  align='center'>$primerapellido</td><td  align='center'>$segundoapellido</td><td  align='center'>$id_personal_c_areas</td><td  align='center'>$id_personal_c_cargosadministrativos</td><td  align='center'>$id_personal_c_cargosorganigrama</td><td  align='center'>$foto</td><td  align='center'>$enable</td><tr>";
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
					<legend class='legends'><span class='icon icon-lapiz'></span> Datos a modificar  <div onclick='eliminarLinea_RegistroPErsonal();' align='right' class='comoLinkAlternativo' style=' width:40px; ' ><span class='icon icon-cross-circle '></span></div></legend>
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
				<label for='nombre_valor_original'>nombre</label>
				<input type='text' id='nombre_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='primerapellido_valor_original'>primerapellido</label>
				<input type='text' id='primerapellido_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='segundoapellido_valor_original'>segundoapellido</label>
				<input type='text' id='segundoapellido_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='id_personal_c_areas_valor_original'>id_personal_c_areas</label>
				<input type='text' id='id_personal_c_areas_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='id_personal_c_cargosadministrativos_valor_original'>id_personal_c_cargosadministrativos</label>
				<input type='text' id='id_personal_c_cargosadministrativos_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='id_personal_c_cargosorganigrama_valor_original'>id_personal_c_cargosorganigrama</label>
				<input type='text' id='id_personal_c_cargosorganigrama_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='foto_valor_original'>foto</label>
				<input type='text' id='foto_valor_original' value='' class='form-control'> 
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
										<span class='comoLink botonSubmit' onClick='guardarModificarFormulario_RegistroPErsonal();'>Guardar cambios</span>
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
							<label for='nombre_nuevaLinea'>nombre</label>
							<input type='text' id='nombre_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='primerapellido_nuevaLinea'>primerapellido</label>
							<input type='text' id='primerapellido_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='segundoapellido_nuevaLinea'>segundoapellido</label>
							<input type='text' id='segundoapellido_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='id_personal_c_areas_nuevaLinea'>id_personal_c_areas</label>
							<input type='text' id='id_personal_c_areas_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='id_personal_c_cargosadministrativos_nuevaLinea'>id_personal_c_cargosadministrativos</label>
							<input type='text' id='id_personal_c_cargosadministrativos_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='id_personal_c_cargosorganigrama_nuevaLinea'>id_personal_c_cargosorganigrama</label>
							<input type='text' id='id_personal_c_cargosorganigrama_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='foto_nuevaLinea'>foto</label>
							<input type='text' id='foto_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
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
									<span class='comoLink botonSubmit' onClick='validarFormularioNuevaLinea_RegistroPErsonal();'>Guardar nuevo registro</span>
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
	function modificarFormulario_RegistroPErsonal(idTabla){
		var ajax=funcionAjax();
		bandera=0;
		_('idTabla').value=idTabla;

	/* VALIDACIONES */
		if (idTabla==''){bandera=1; return false;}
	/* VALIDACIONES */
	
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
		if (bandera==1){alert('proporcione el Identificador ');return false;}
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
	
	
		ajax.open('POST', 'lib/php/RegistroPErsonalMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_RegistroPErsonal= JSON.parse(ajax.responseText);
															_('mensajesRetorno').innerHTML=ajax.responseText;
															
															_('id_valor_original').value=respuesta_RegistroPErsonal.id;
															_('nombre_valor_original').value=respuesta_RegistroPErsonal.nombre;
															_('primerapellido_valor_original').value=respuesta_RegistroPErsonal.primerapellido;
															_('segundoapellido_valor_original').value=respuesta_RegistroPErsonal.segundoapellido;
															_('id_personal_c_areas_valor_original').value=respuesta_RegistroPErsonal.id_personal_c_areas;
															_('id_personal_c_cargosadministrativos_valor_original').value=respuesta_RegistroPErsonal.id_personal_c_cargosadministrativos;
															_('id_personal_c_cargosorganigrama_valor_original').value=respuesta_RegistroPErsonal.id_personal_c_cargosorganigrama;
															_('foto_valor_original').value=respuesta_RegistroPErsonal.foto;
															_('enable_valor_original').value=respuesta_RegistroPErsonal.enable;
									}
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send('idTabla= '+ idTabla+'&accion=BF2M');
	}//FIN de la funcion modificarFormulario_
	/*LEER*/
	
	
	/*ELIMINAR LINEA SELECCIONADA*/	
	function eliminarLinea_RegistroPErsonal(){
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
	
	
		ajax.open('POST', 'lib/php/RegistroPErsonalMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_RegistroPErsonal= JSON.parse(ajax.responseText);
															
															if (respuesta_RegistroPErsonal.RESPUESTA=='BORRADO_EXITOSO'){alert('La línea se ha elimando de manera exitosa');location.reload();}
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
	function guardarModificarFormulario_RegistroPErsonal(){
		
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
	
	
		ajax.open('POST', 'lib/php/RegistroPErsonalMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															//alert(ajax.responseText);
															respuesta_RegistroPErsonal= JSON.parse(ajax.responseText);
															if (respuesta_RegistroPErsonal.RESPUESTA=='MODIFICACION_EXITOSA'){alert('Cambios realizados con éxito');location.reload();}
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
					'&nombre_nuevoValor='+_('nombre_valor_original').value+
					'&primerapellido_nuevoValor='+_('primerapellido_valor_original').value+
					'&segundoapellido_nuevoValor='+_('segundoapellido_valor_original').value+
					'&id_personal_c_areas_nuevoValor='+_('id_personal_c_areas_valor_original').value+
					'&id_personal_c_cargosadministrativos_nuevoValor='+_('id_personal_c_cargosadministrativos_valor_original').value+
					'&id_personal_c_cargosorganigrama_nuevoValor='+_('id_personal_c_cargosorganigrama_valor_original').value+
					'&foto_nuevoValor='+_('foto_valor_original').value+
					'&enable_nuevoValor='+_('enable_valor_original').value
		);
	}
/* FIN de la funcion guardarModificarFormulario_ */

	
/* NUEVA LA LINEA  */
	function validarFormularioNuevaLinea_RegistroPErsonal(){
	var ajax=funcionAjax();
	bandera=0;

	/* OBJETOS */ 
		
 id= _('id_nuevaLinea').value;
 nombre= _('nombre_nuevaLinea').value;
 primerapellido= _('primerapellido_nuevaLinea').value;
 segundoapellido= _('segundoapellido_nuevaLinea').value;
 id_personal_c_areas= _('id_personal_c_areas_nuevaLinea').value;
 id_personal_c_cargosadministrativos= _('id_personal_c_cargosadministrativos_nuevaLinea').value;
 id_personal_c_cargosorganigrama= _('id_personal_c_cargosorganigrama_nuevaLinea').value;
 foto= _('foto_nuevaLinea').value;
 enable= _('enable_nuevaLinea').value;
	/* OBJETOS */ 
			
	/* VALIDACIONES */
		
 if (id==''){cambiarClase('id_nuevaLinea','color2  form-control');alert('id_nuevaLinea');bandera=1; return false;}
 if (nombre==''){cambiarClase('nombre_nuevaLinea','color2  form-control');alert('nombre_nuevaLinea');bandera=1; return false;}
 if (primerapellido==''){cambiarClase('primerapellido_nuevaLinea','color2  form-control');alert('primerapellido_nuevaLinea');bandera=1; return false;}
 if (segundoapellido==''){cambiarClase('segundoapellido_nuevaLinea','color2  form-control');alert('segundoapellido_nuevaLinea');bandera=1; return false;}
 if (id_personal_c_areas==''){cambiarClase('id_personal_c_areas_nuevaLinea','color2  form-control');alert('id_personal_c_areas_nuevaLinea');bandera=1; return false;}
 if (id_personal_c_cargosadministrativos==''){cambiarClase('id_personal_c_cargosadministrativos_nuevaLinea','color2  form-control');alert('id_personal_c_cargosadministrativos_nuevaLinea');bandera=1; return false;}
 if (id_personal_c_cargosorganigrama==''){cambiarClase('id_personal_c_cargosorganigrama_nuevaLinea','color2  form-control');alert('id_personal_c_cargosorganigrama_nuevaLinea');bandera=1; return false;}
 if (foto==''){cambiarClase('foto_nuevaLinea','color2  form-control');alert('foto_nuevaLinea');bandera=1; return false;}
 if (enable==''){cambiarClase('enable_nuevaLinea','color2  form-control');alert('enable_nuevaLinea');bandera=1; return false;}
	/* VALIDACIONES */

	/*Verifica si algun campo de captura se encuentra vacio*/					
		if (bandera==1){alert('campos incompletos');return false;}
	/*Verifica si algun campo de captura se encuentra vacio*/					
	
		ajax.open('POST', 'lib/php/RegistroPErsonalMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_RegistroPErsonal= JSON.parse(ajax.responseText);
															if (respuesta_RegistroPErsonal.RESPUESTA=='REGISTRO_EXITOSO'){alert('El registro se realizo con éxito');location.reload();}
															_('mensajesRetorno').innerHTML=ajax.responseText;
									}	
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send(
					
 'id= '+ id +
 '&nombre= '+ nombre +
 '&primerapellido= '+ primerapellido +
 '&segundoapellido= '+ segundoapellido +
 '&id_personal_c_areas= '+ id_personal_c_areas +
 '&id_personal_c_cargosadministrativos= '+ id_personal_c_cargosadministrativos +
 '&id_personal_c_cargosorganigrama= '+ id_personal_c_cargosorganigrama +
 '&foto= '+ foto +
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
							<label for='nombre_nuevaLinea'>nombre</label>
							<input type='text' id='nombre_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='primerapellido_nuevaLinea'>primerapellido</label>
							<input type='text' id='primerapellido_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='segundoapellido_nuevaLinea'>segundoapellido</label>
							<input type='text' id='segundoapellido_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='id_personal_c_areas_nuevaLinea'>id_personal_c_areas</label>
							<input type='text' id='id_personal_c_areas_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='id_personal_c_cargosadministrativos_nuevaLinea'>id_personal_c_cargosadministrativos</label>
							<input type='text' id='id_personal_c_cargosadministrativos_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='id_personal_c_cargosorganigrama_nuevaLinea'>id_personal_c_cargosorganigrama</label>
							<input type='text' id='id_personal_c_cargosorganigrama_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='foto_nuevaLinea'>foto</label>
							<input type='text' id='foto_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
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
									<span class='comoLink botonSubmit' onClick='validarFormularioNuevaLinea_RegistroPErsonal();'>Guardar nuevo registro</span>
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
$nombreTabla="_personal_c_Personal";
$comando = "SELECT id,id,nombre,primerapellido,segundoapellido,id_personal_c_areas,id_personal_c_cargosadministrativos,id_personal_c_cargosorganigrama,foto,enable FROM $nombreTabla";
$consulta = mysqli_query($conexionMySQL,$comando) or die(mysqli_error($conexionMySQL));
$totalLineas = mysqli_num_rows($consulta);


if ($totalLineas> 0) {
		
print<<<eof

	<!-- SCRIPT LINEA EDITABLE -->
	<script>
	/*LEER VALORES GUARDADOS PREVIAMENTE*/	
	function modificarFormulario_RegistroPErsonal(idTabla){
		var ajax=funcionAjax();
		bandera=0;
		_('idTabla').value=idTabla;

	/* VALIDACIONES */
		if (idTabla==''){bandera=1; return false;}
	/* VALIDACIONES */
	
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
		if (bandera==1){alert('proporcione el Identificador ');return false;}
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
	
	
		ajax.open('POST', 'lib/php/RegistroPErsonalMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_RegistroPErsonal= JSON.parse(ajax.responseText);
															_('mensajesRetorno').innerHTML=ajax.responseText;
															
															_('id_valor_original').value=respuesta_RegistroPErsonal.id;
															_('nombre_valor_original').value=respuesta_RegistroPErsonal.nombre;
															_('primerapellido_valor_original').value=respuesta_RegistroPErsonal.primerapellido;
															_('segundoapellido_valor_original').value=respuesta_RegistroPErsonal.segundoapellido;
															_('id_personal_c_areas_valor_original').value=respuesta_RegistroPErsonal.id_personal_c_areas;
															_('id_personal_c_cargosadministrativos_valor_original').value=respuesta_RegistroPErsonal.id_personal_c_cargosadministrativos;
															_('id_personal_c_cargosorganigrama_valor_original').value=respuesta_RegistroPErsonal.id_personal_c_cargosorganigrama;
															_('foto_valor_original').value=respuesta_RegistroPErsonal.foto;
															_('enable_valor_original').value=respuesta_RegistroPErsonal.enable;
									}
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send('idTabla= '+ idTabla+'&accion=BF2M');
	}//FIN de la funcion modificarFormulario_
	/*LEER*/
	
	
	/*ELIMINAR LINEA SELECCIONADA*/	
	function eliminarLinea_RegistroPErsonal(){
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
	
	
		ajax.open('POST', 'lib/php/RegistroPErsonalMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_RegistroPErsonal= JSON.parse(ajax.responseText);
															
															if (respuesta_RegistroPErsonal.RESPUESTA=='BORRADO_EXITOSO'){alert('La línea se ha elimando de manera exitosa');location.reload();}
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
	function guardarModificarFormulario_RegistroPErsonal(){
		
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
	
	
		ajax.open('POST', 'lib/php/RegistroPErsonalMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															//alert(ajax.responseText);
															respuesta_RegistroPErsonal= JSON.parse(ajax.responseText);
															if (respuesta_RegistroPErsonal.RESPUESTA=='MODIFICACION_EXITOSA'){alert('Cambios realizados con éxito');location.reload();}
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
					'&nombre_nuevoValor='+_('nombre_valor_original').value+
					'&primerapellido_nuevoValor='+_('primerapellido_valor_original').value+
					'&segundoapellido_nuevoValor='+_('segundoapellido_valor_original').value+
					'&id_personal_c_areas_nuevoValor='+_('id_personal_c_areas_valor_original').value+
					'&id_personal_c_cargosadministrativos_nuevoValor='+_('id_personal_c_cargosadministrativos_valor_original').value+
					'&id_personal_c_cargosorganigrama_nuevoValor='+_('id_personal_c_cargosorganigrama_valor_original').value+
					'&foto_nuevoValor='+_('foto_valor_original').value+
					'&enable_nuevoValor='+_('enable_valor_original').value
		);
	}
/* FIN de la funcion guardarModificarFormulario_ */

	
/* NUEVA LA LINEA  */
	function validarFormularioNuevaLinea_RegistroPErsonal(){
	var ajax=funcionAjax();
	bandera=0;

	/* OBJETOS */ 
		
 id= _('id_nuevaLinea').value;
 nombre= _('nombre_nuevaLinea').value;
 primerapellido= _('primerapellido_nuevaLinea').value;
 segundoapellido= _('segundoapellido_nuevaLinea').value;
 id_personal_c_areas= _('id_personal_c_areas_nuevaLinea').value;
 id_personal_c_cargosadministrativos= _('id_personal_c_cargosadministrativos_nuevaLinea').value;
 id_personal_c_cargosorganigrama= _('id_personal_c_cargosorganigrama_nuevaLinea').value;
 foto= _('foto_nuevaLinea').value;
 enable= _('enable_nuevaLinea').value;
	/* OBJETOS */ 
			
	/* VALIDACIONES */
		
 if (id==''){cambiarClase('id_nuevaLinea','color2  form-control');alert('id_nuevaLinea');bandera=1; return false;}
 if (nombre==''){cambiarClase('nombre_nuevaLinea','color2  form-control');alert('nombre_nuevaLinea');bandera=1; return false;}
 if (primerapellido==''){cambiarClase('primerapellido_nuevaLinea','color2  form-control');alert('primerapellido_nuevaLinea');bandera=1; return false;}
 if (segundoapellido==''){cambiarClase('segundoapellido_nuevaLinea','color2  form-control');alert('segundoapellido_nuevaLinea');bandera=1; return false;}
 if (id_personal_c_areas==''){cambiarClase('id_personal_c_areas_nuevaLinea','color2  form-control');alert('id_personal_c_areas_nuevaLinea');bandera=1; return false;}
 if (id_personal_c_cargosadministrativos==''){cambiarClase('id_personal_c_cargosadministrativos_nuevaLinea','color2  form-control');alert('id_personal_c_cargosadministrativos_nuevaLinea');bandera=1; return false;}
 if (id_personal_c_cargosorganigrama==''){cambiarClase('id_personal_c_cargosorganigrama_nuevaLinea','color2  form-control');alert('id_personal_c_cargosorganigrama_nuevaLinea');bandera=1; return false;}
 if (foto==''){cambiarClase('foto_nuevaLinea','color2  form-control');alert('foto_nuevaLinea');bandera=1; return false;}
 if (enable==''){cambiarClase('enable_nuevaLinea','color2  form-control');alert('enable_nuevaLinea');bandera=1; return false;}
	/* VALIDACIONES */

	/*Verifica si algun campo de captura se encuentra vacio*/					
		if (bandera==1){alert('campos incompletos');return false;}
	/*Verifica si algun campo de captura se encuentra vacio*/					
	
		ajax.open('POST', 'lib/php/RegistroPErsonalMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_RegistroPErsonal= JSON.parse(ajax.responseText);
															if (respuesta_RegistroPErsonal.RESPUESTA=='REGISTRO_EXITOSO'){alert('El registro se realizo con éxito');location.reload();}
															_('mensajesRetorno').innerHTML=ajax.responseText;
									}	
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send(
					
 'id= '+ id +
 '&nombre= '+ nombre +
 '&primerapellido= '+ primerapellido +
 '&segundoapellido= '+ segundoapellido +
 '&id_personal_c_areas= '+ id_personal_c_areas +
 '&id_personal_c_cargosadministrativos= '+ id_personal_c_cargosadministrativos +
 '&id_personal_c_cargosorganigrama= '+ id_personal_c_cargosorganigrama +
 '&foto= '+ foto +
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
			<h1>Registro de personal</h1>
			<legend class='legends'>DESCRIPCIÓN</legend>
			<div class="comoLinkAlternativo" on="tap:formulario_nuevaLinea.toggle" style='padding:10px;width:150px;' ><span class ='icon icon-plus-circle '></span></div>
		</center>
	</div>
	
	 	<div class=' table-responsive'><table class='table content content-width'><tr><th style='background-color:#353535; color:#ffffff;padding:12pt;'></th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>id</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>nombre</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>primerapellido</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>segundoapellido</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>id_personal_c_areas</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>id_personal_c_cargosadministrativos</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>id_personal_c_cargosorganigrama</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>foto</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>enable</th></tr>
eof;
		
	$i=0;
	$color=0;
					
	while ($columnas = mysqli_fetch_assoc($consulta)) {
			$i++;
			
		$idTabla=$columnas['id'];
		$idTabla=codificarV4($idTabla);
	$id=$columnas["id"];
$nombre=$columnas["nombre"];
$primerapellido=$columnas["primerapellido"];
$segundoapellido=$columnas["segundoapellido"];
$id_personal_c_areas=$columnas["id_personal_c_areas"];
$id_personal_c_cargosadministrativos=$columnas["id_personal_c_cargosadministrativos"];
$id_personal_c_cargosorganigrama=$columnas["id_personal_c_cargosorganigrama"];
$foto=$columnas["foto"];
$enable=$columnas["enable"];

			echo"<tr class='divs'><td>$i <span class='icon icon-lapiz comoLink' onclick=\"modificarFormulario_RegistroPErsonal('$idTabla')\" on='tap:formulario.toggle' ></span></td><td  align='center'>$id</td><td  align='center'>$nombre</td><td  align='center'>$primerapellido</td><td  align='center'>$segundoapellido</td><td  align='center'>$id_personal_c_areas</td><td  align='center'>$id_personal_c_cargosadministrativos</td><td  align='center'>$id_personal_c_cargosorganigrama</td><td  align='center'>$foto</td><td  align='center'>$enable</td><tr>";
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
					<legend class='legends'><span class='icon icon-lapiz'></span> Datos a modificar  <div onclick='eliminarLinea_RegistroPErsonal();' align='right' class='comoLinkAlternativo' style=' width:40px; ' ><span class='icon icon-cross-circle '></span></div></legend>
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
				<label for='nombre_valor_original'>nombre</label>
				<input type='text' id='nombre_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='primerapellido_valor_original'>primerapellido</label>
				<input type='text' id='primerapellido_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='segundoapellido_valor_original'>segundoapellido</label>
				<input type='text' id='segundoapellido_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='id_personal_c_areas_valor_original'>id_personal_c_areas</label>
				<input type='text' id='id_personal_c_areas_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='id_personal_c_cargosadministrativos_valor_original'>id_personal_c_cargosadministrativos</label>
				<input type='text' id='id_personal_c_cargosadministrativos_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='id_personal_c_cargosorganigrama_valor_original'>id_personal_c_cargosorganigrama</label>
				<input type='text' id='id_personal_c_cargosorganigrama_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='foto_valor_original'>foto</label>
				<input type='text' id='foto_valor_original' value='' class='form-control'> 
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
										<span class='comoLink botonSubmit' onClick='guardarModificarFormulario_RegistroPErsonal();'>Guardar cambios</span>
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
							<label for='nombre_nuevaLinea'>nombre</label>
							<input type='text' id='nombre_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='primerapellido_nuevaLinea'>primerapellido</label>
							<input type='text' id='primerapellido_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='segundoapellido_nuevaLinea'>segundoapellido</label>
							<input type='text' id='segundoapellido_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='id_personal_c_areas_nuevaLinea'>id_personal_c_areas</label>
							<input type='text' id='id_personal_c_areas_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='id_personal_c_cargosadministrativos_nuevaLinea'>id_personal_c_cargosadministrativos</label>
							<input type='text' id='id_personal_c_cargosadministrativos_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='id_personal_c_cargosorganigrama_nuevaLinea'>id_personal_c_cargosorganigrama</label>
							<input type='text' id='id_personal_c_cargosorganigrama_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='foto_nuevaLinea'>foto</label>
							<input type='text' id='foto_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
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
									<span class='comoLink botonSubmit' onClick='validarFormularioNuevaLinea_RegistroPErsonal();'>Guardar nuevo registro</span>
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
	function modificarFormulario_RegistroPErsonal(idTabla){
		var ajax=funcionAjax();
		bandera=0;
		_('idTabla').value=idTabla;

	/* VALIDACIONES */
		if (idTabla==''){bandera=1; return false;}
	/* VALIDACIONES */
	
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
		if (bandera==1){alert('proporcione el Identificador ');return false;}
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
	
	
		ajax.open('POST', 'lib/php/RegistroPErsonalMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_RegistroPErsonal= JSON.parse(ajax.responseText);
															_('mensajesRetorno').innerHTML=ajax.responseText;
															
															_('id_valor_original').value=respuesta_RegistroPErsonal.id;
															_('nombre_valor_original').value=respuesta_RegistroPErsonal.nombre;
															_('primerapellido_valor_original').value=respuesta_RegistroPErsonal.primerapellido;
															_('segundoapellido_valor_original').value=respuesta_RegistroPErsonal.segundoapellido;
															_('id_personal_c_areas_valor_original').value=respuesta_RegistroPErsonal.id_personal_c_areas;
															_('id_personal_c_cargosadministrativos_valor_original').value=respuesta_RegistroPErsonal.id_personal_c_cargosadministrativos;
															_('id_personal_c_cargosorganigrama_valor_original').value=respuesta_RegistroPErsonal.id_personal_c_cargosorganigrama;
															_('foto_valor_original').value=respuesta_RegistroPErsonal.foto;
															_('enable_valor_original').value=respuesta_RegistroPErsonal.enable;
									}
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send('idTabla= '+ idTabla+'&accion=BF2M');
	}//FIN de la funcion modificarFormulario_
	/*LEER*/
	
	
	/*ELIMINAR LINEA SELECCIONADA*/	
	function eliminarLinea_RegistroPErsonal(){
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
	
	
		ajax.open('POST', 'lib/php/RegistroPErsonalMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_RegistroPErsonal= JSON.parse(ajax.responseText);
															
															if (respuesta_RegistroPErsonal.RESPUESTA=='BORRADO_EXITOSO'){alert('La línea se ha elimando de manera exitosa');location.reload();}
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
	function guardarModificarFormulario_RegistroPErsonal(){
		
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
	
	
		ajax.open('POST', 'lib/php/RegistroPErsonalMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															//alert(ajax.responseText);
															respuesta_RegistroPErsonal= JSON.parse(ajax.responseText);
															if (respuesta_RegistroPErsonal.RESPUESTA=='MODIFICACION_EXITOSA'){alert('Cambios realizados con éxito');location.reload();}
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
					'&nombre_nuevoValor='+_('nombre_valor_original').value+
					'&primerapellido_nuevoValor='+_('primerapellido_valor_original').value+
					'&segundoapellido_nuevoValor='+_('segundoapellido_valor_original').value+
					'&id_personal_c_areas_nuevoValor='+_('id_personal_c_areas_valor_original').value+
					'&id_personal_c_cargosadministrativos_nuevoValor='+_('id_personal_c_cargosadministrativos_valor_original').value+
					'&id_personal_c_cargosorganigrama_nuevoValor='+_('id_personal_c_cargosorganigrama_valor_original').value+
					'&foto_nuevoValor='+_('foto_valor_original').value+
					'&enable_nuevoValor='+_('enable_valor_original').value
		);
	}
/* FIN de la funcion guardarModificarFormulario_ */

	
/* NUEVA LA LINEA  */
	function validarFormularioNuevaLinea_RegistroPErsonal(){
	var ajax=funcionAjax();
	bandera=0;

	/* OBJETOS */ 
		
 id= _('id_nuevaLinea').value;
 nombre= _('nombre_nuevaLinea').value;
 primerapellido= _('primerapellido_nuevaLinea').value;
 segundoapellido= _('segundoapellido_nuevaLinea').value;
 id_personal_c_areas= _('id_personal_c_areas_nuevaLinea').value;
 id_personal_c_cargosadministrativos= _('id_personal_c_cargosadministrativos_nuevaLinea').value;
 id_personal_c_cargosorganigrama= _('id_personal_c_cargosorganigrama_nuevaLinea').value;
 foto= _('foto_nuevaLinea').value;
 enable= _('enable_nuevaLinea').value;
	/* OBJETOS */ 
			
	/* VALIDACIONES */
		
 if (id==''){cambiarClase('id_nuevaLinea','color2  form-control');alert('id_nuevaLinea');bandera=1; return false;}
 if (nombre==''){cambiarClase('nombre_nuevaLinea','color2  form-control');alert('nombre_nuevaLinea');bandera=1; return false;}
 if (primerapellido==''){cambiarClase('primerapellido_nuevaLinea','color2  form-control');alert('primerapellido_nuevaLinea');bandera=1; return false;}
 if (segundoapellido==''){cambiarClase('segundoapellido_nuevaLinea','color2  form-control');alert('segundoapellido_nuevaLinea');bandera=1; return false;}
 if (id_personal_c_areas==''){cambiarClase('id_personal_c_areas_nuevaLinea','color2  form-control');alert('id_personal_c_areas_nuevaLinea');bandera=1; return false;}
 if (id_personal_c_cargosadministrativos==''){cambiarClase('id_personal_c_cargosadministrativos_nuevaLinea','color2  form-control');alert('id_personal_c_cargosadministrativos_nuevaLinea');bandera=1; return false;}
 if (id_personal_c_cargosorganigrama==''){cambiarClase('id_personal_c_cargosorganigrama_nuevaLinea','color2  form-control');alert('id_personal_c_cargosorganigrama_nuevaLinea');bandera=1; return false;}
 if (foto==''){cambiarClase('foto_nuevaLinea','color2  form-control');alert('foto_nuevaLinea');bandera=1; return false;}
 if (enable==''){cambiarClase('enable_nuevaLinea','color2  form-control');alert('enable_nuevaLinea');bandera=1; return false;}
	/* VALIDACIONES */

	/*Verifica si algun campo de captura se encuentra vacio*/					
		if (bandera==1){alert('campos incompletos');return false;}
	/*Verifica si algun campo de captura se encuentra vacio*/					
	
		ajax.open('POST', 'lib/php/RegistroPErsonalMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_RegistroPErsonal= JSON.parse(ajax.responseText);
															if (respuesta_RegistroPErsonal.RESPUESTA=='REGISTRO_EXITOSO'){alert('El registro se realizo con éxito');location.reload();}
															_('mensajesRetorno').innerHTML=ajax.responseText;
									}	
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send(
					
 'id= '+ id +
 '&nombre= '+ nombre +
 '&primerapellido= '+ primerapellido +
 '&segundoapellido= '+ segundoapellido +
 '&id_personal_c_areas= '+ id_personal_c_areas +
 '&id_personal_c_cargosadministrativos= '+ id_personal_c_cargosadministrativos +
 '&id_personal_c_cargosorganigrama= '+ id_personal_c_cargosorganigrama +
 '&foto= '+ foto +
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
							<label for='nombre_nuevaLinea'>nombre</label>
							<input type='text' id='nombre_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='primerapellido_nuevaLinea'>primerapellido</label>
							<input type='text' id='primerapellido_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='segundoapellido_nuevaLinea'>segundoapellido</label>
							<input type='text' id='segundoapellido_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='id_personal_c_areas_nuevaLinea'>id_personal_c_areas</label>
							<input type='text' id='id_personal_c_areas_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='id_personal_c_cargosadministrativos_nuevaLinea'>id_personal_c_cargosadministrativos</label>
							<input type='text' id='id_personal_c_cargosadministrativos_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='id_personal_c_cargosorganigrama_nuevaLinea'>id_personal_c_cargosorganigrama</label>
							<input type='text' id='id_personal_c_cargosorganigrama_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='foto_nuevaLinea'>foto</label>
							<input type='text' id='foto_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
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
									<span class='comoLink botonSubmit' onClick='validarFormularioNuevaLinea_RegistroPErsonal();'>Guardar nuevo registro</span>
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
$nombreTabla="_personal_c_Personal";
$comando = "SELECT id,id,nombre,primerApellido,segundoApellido,id_personal_c_areas,id_personal_c_cargosadministrativos,id_personal_c_cargosorganigrama,foto,enable FROM $nombreTabla";
$consulta = mysqli_query($conexionMySQL,$comando) or die(mysqli_error($conexionMySQL));
$totalLineas = mysqli_num_rows($consulta);


if ($totalLineas> 0) {
		
print<<<eof

	<!-- SCRIPT LINEA EDITABLE -->
	<script>
	/*LEER VALORES GUARDADOS PREVIAMENTE*/	
	function modificarFormulario_RegistroPersonal(idTabla){
		var ajax=funcionAjax();
		bandera=0;
		_('idTabla').value=idTabla;

	/* VALIDACIONES */
		if (idTabla==''){bandera=1; return false;}
	/* VALIDACIONES */
	
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
		if (bandera==1){alert('proporcione el Identificador ');return false;}
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
	
	
		ajax.open('POST', 'lib/php/RegistroPersonalMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_RegistroPersonal= JSON.parse(ajax.responseText);
															_('mensajesRetorno').innerHTML=ajax.responseText;
															
															_('id_valor_original').value=respuesta_RegistroPersonal.id;
															_('nombre_valor_original').value=respuesta_RegistroPersonal.nombre;
															_('primerApellido_valor_original').value=respuesta_RegistroPersonal.primerApellido;
															_('segundoApellido_valor_original').value=respuesta_RegistroPersonal.segundoApellido;
															_('id_personal_c_areas_valor_original').value=respuesta_RegistroPersonal.id_personal_c_areas;
															_('id_personal_c_cargosadministrativos_valor_original').value=respuesta_RegistroPersonal.id_personal_c_cargosadministrativos;
															_('id_personal_c_cargosorganigrama_valor_original').value=respuesta_RegistroPersonal.id_personal_c_cargosorganigrama;
															_('foto_valor_original').value=respuesta_RegistroPersonal.foto;
															_('enable_valor_original').value=respuesta_RegistroPersonal.enable;
									}
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send('idTabla= '+ idTabla+'&accion=BF2M');
	}//FIN de la funcion modificarFormulario_
	/*LEER*/
	
	
	/*ELIMINAR LINEA SELECCIONADA*/	
	function eliminarLinea_RegistroPersonal(){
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
	
	
		ajax.open('POST', 'lib/php/RegistroPersonalMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_RegistroPersonal= JSON.parse(ajax.responseText);
															
															if (respuesta_RegistroPersonal.RESPUESTA=='BORRADO_EXITOSO'){alert('La línea se ha elimando de manera exitosa');location.reload();}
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
	function guardarModificarFormulario_RegistroPersonal(){
		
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
	
	
		ajax.open('POST', 'lib/php/RegistroPersonalMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															//alert(ajax.responseText);
															respuesta_RegistroPersonal= JSON.parse(ajax.responseText);
															if (respuesta_RegistroPersonal.RESPUESTA=='MODIFICACION_EXITOSA'){alert('Cambios realizados con éxito');location.reload();}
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
					'&nombre_nuevoValor='+_('nombre_valor_original').value+
					'&primerApellido_nuevoValor='+_('primerApellido_valor_original').value+
					'&segundoApellido_nuevoValor='+_('segundoApellido_valor_original').value+
					'&id_personal_c_areas_nuevoValor='+_('id_personal_c_areas_valor_original').value+
					'&id_personal_c_cargosadministrativos_nuevoValor='+_('id_personal_c_cargosadministrativos_valor_original').value+
					'&id_personal_c_cargosorganigrama_nuevoValor='+_('id_personal_c_cargosorganigrama_valor_original').value+
					'&foto_nuevoValor='+_('foto_valor_original').value+
					'&enable_nuevoValor='+_('enable_valor_original').value
		);
	}
/* FIN de la funcion guardarModificarFormulario_ */

	
/* NUEVA LA LINEA  */
	function validarFormularioNuevaLinea_RegistroPersonal(){
	var ajax=funcionAjax();
	bandera=0;

	/* OBJETOS */ 
		
 id= _('id_nuevaLinea').value;
 nombre= _('nombre_nuevaLinea').value;
 primerApellido= _('primerApellido_nuevaLinea').value;
 segundoApellido= _('segundoApellido_nuevaLinea').value;
 id_personal_c_areas= _('id_personal_c_areas_nuevaLinea').value;
 id_personal_c_cargosadministrativos= _('id_personal_c_cargosadministrativos_nuevaLinea').value;
 id_personal_c_cargosorganigrama= _('id_personal_c_cargosorganigrama_nuevaLinea').value;
 foto= _('foto_nuevaLinea').value;
 enable= _('enable_nuevaLinea').value;
	/* OBJETOS */ 
			
	/* VALIDACIONES */
		
 if (id==''){cambiarClase('id_nuevaLinea','color2  form-control');alert('id_nuevaLinea');bandera=1; return false;}
 if (nombre==''){cambiarClase('nombre_nuevaLinea','color2  form-control');alert('nombre_nuevaLinea');bandera=1; return false;}
 if (primerApellido==''){cambiarClase('primerApellido_nuevaLinea','color2  form-control');alert('primerApellido_nuevaLinea');bandera=1; return false;}
 if (segundoApellido==''){cambiarClase('segundoApellido_nuevaLinea','color2  form-control');alert('segundoApellido_nuevaLinea');bandera=1; return false;}
 if (id_personal_c_areas==''){cambiarClase('id_personal_c_areas_nuevaLinea','color2  form-control');alert('id_personal_c_areas_nuevaLinea');bandera=1; return false;}
 if (id_personal_c_cargosadministrativos==''){cambiarClase('id_personal_c_cargosadministrativos_nuevaLinea','color2  form-control');alert('id_personal_c_cargosadministrativos_nuevaLinea');bandera=1; return false;}
 if (id_personal_c_cargosorganigrama==''){cambiarClase('id_personal_c_cargosorganigrama_nuevaLinea','color2  form-control');alert('id_personal_c_cargosorganigrama_nuevaLinea');bandera=1; return false;}
 if (foto==''){cambiarClase('foto_nuevaLinea','color2  form-control');alert('foto_nuevaLinea');bandera=1; return false;}
 if (enable==''){cambiarClase('enable_nuevaLinea','color2  form-control');alert('enable_nuevaLinea');bandera=1; return false;}
	/* VALIDACIONES */

	/*Verifica si algun campo de captura se encuentra vacio*/					
		if (bandera==1){alert('campos incompletos');return false;}
	/*Verifica si algun campo de captura se encuentra vacio*/					
	
		ajax.open('POST', 'lib/php/RegistroPersonalMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_RegistroPersonal= JSON.parse(ajax.responseText);
															if (respuesta_RegistroPersonal.RESPUESTA=='REGISTRO_EXITOSO'){alert('El registro se realizo con éxito');location.reload();}
															_('mensajesRetorno').innerHTML=ajax.responseText;
									}	
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send(
					
 'id= '+ id +
 '&nombre= '+ nombre +
 '&primerApellido= '+ primerApellido +
 '&segundoApellido= '+ segundoApellido +
 '&id_personal_c_areas= '+ id_personal_c_areas +
 '&id_personal_c_cargosadministrativos= '+ id_personal_c_cargosadministrativos +
 '&id_personal_c_cargosorganigrama= '+ id_personal_c_cargosorganigrama +
 '&foto= '+ foto +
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
			<h1>Registro de personal</h1>
			<legend class='legends'>DESCRIPCIÓN</legend>
			<div class="comoLinkAlternativo" on="tap:formulario_nuevaLinea.toggle" style='padding:10px;width:150px;' ><span class ='icon icon-plus-circle '></span></div>
		</center>
	</div>
	
	 	<div class=' table-responsive'><table class='table content content-width'><tr><th style='background-color:#353535; color:#ffffff;padding:12pt;'></th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>id</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>nombre</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>primerApellido</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>segundoApellido</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>id_personal_c_areas</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>id_personal_c_cargosadministrativos</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>id_personal_c_cargosorganigrama</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>foto</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>enable</th></tr>
eof;
		
	$i=0;
	$color=0;
					
	while ($columnas = mysqli_fetch_assoc($consulta)) {
			$i++;
			
		$idTabla=$columnas['id'];
		$idTabla=codificarV4($idTabla);
	$id=$columnas["id"];
$nombre=$columnas["nombre"];
$primerApellido=$columnas["primerApellido"];
$segundoApellido=$columnas["segundoApellido"];
$id_personal_c_areas=$columnas["id_personal_c_areas"];
$id_personal_c_cargosadministrativos=$columnas["id_personal_c_cargosadministrativos"];
$id_personal_c_cargosorganigrama=$columnas["id_personal_c_cargosorganigrama"];
$foto=$columnas["foto"];
$enable=$columnas["enable"];

			echo"<tr class='divs'><td>$i <span class='icon icon-lapiz comoLink' onclick=\"modificarFormulario_RegistroPersonal('$idTabla')\" on='tap:formulario.toggle' ></span></td><td  align='center'>$id</td><td  align='center'>$nombre</td><td  align='center'>$primerApellido</td><td  align='center'>$segundoApellido</td><td  align='center'>$id_personal_c_areas</td><td  align='center'>$id_personal_c_cargosadministrativos</td><td  align='center'>$id_personal_c_cargosorganigrama</td><td  align='center'>$foto</td><td  align='center'>$enable</td><tr>";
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
					<legend class='legends'><span class='icon icon-lapiz'></span> Datos a modificar  <div onclick='eliminarLinea_RegistroPersonal();' align='right' class='comoLinkAlternativo' style=' width:40px; ' ><span class='icon icon-cross-circle '></span></div></legend>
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
				<label for='nombre_valor_original'>nombre</label>
				<input type='text' id='nombre_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='primerApellido_valor_original'>primerApellido</label>
				<input type='text' id='primerApellido_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='segundoApellido_valor_original'>segundoApellido</label>
				<input type='text' id='segundoApellido_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='id_personal_c_areas_valor_original'>id_personal_c_areas</label>
				<input type='text' id='id_personal_c_areas_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='id_personal_c_cargosadministrativos_valor_original'>id_personal_c_cargosadministrativos</label>
				<input type='text' id='id_personal_c_cargosadministrativos_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='id_personal_c_cargosorganigrama_valor_original'>id_personal_c_cargosorganigrama</label>
				<input type='text' id='id_personal_c_cargosorganigrama_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='foto_valor_original'>foto</label>
				<input type='text' id='foto_valor_original' value='' class='form-control'> 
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
										<span class='comoLink botonSubmit' onClick='guardarModificarFormulario_RegistroPersonal();'>Guardar cambios</span>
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
							<label for='nombre_nuevaLinea'>nombre</label>
							<input type='text' id='nombre_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='primerApellido_nuevaLinea'>primerApellido</label>
							<input type='text' id='primerApellido_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='segundoApellido_nuevaLinea'>segundoApellido</label>
							<input type='text' id='segundoApellido_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='id_personal_c_areas_nuevaLinea'>id_personal_c_areas</label>
							<input type='text' id='id_personal_c_areas_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='id_personal_c_cargosadministrativos_nuevaLinea'>id_personal_c_cargosadministrativos</label>
							<input type='text' id='id_personal_c_cargosadministrativos_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='id_personal_c_cargosorganigrama_nuevaLinea'>id_personal_c_cargosorganigrama</label>
							<input type='text' id='id_personal_c_cargosorganigrama_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='foto_nuevaLinea'>foto</label>
							<input type='text' id='foto_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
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
									<span class='comoLink botonSubmit' onClick='validarFormularioNuevaLinea_RegistroPersonal();'>Guardar nuevo registro</span>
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
	function modificarFormulario_RegistroPersonal(idTabla){
		var ajax=funcionAjax();
		bandera=0;
		_('idTabla').value=idTabla;

	/* VALIDACIONES */
		if (idTabla==''){bandera=1; return false;}
	/* VALIDACIONES */
	
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
		if (bandera==1){alert('proporcione el Identificador ');return false;}
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
	
	
		ajax.open('POST', 'lib/php/RegistroPersonalMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_RegistroPersonal= JSON.parse(ajax.responseText);
															_('mensajesRetorno').innerHTML=ajax.responseText;
															
															_('id_valor_original').value=respuesta_RegistroPersonal.id;
															_('nombre_valor_original').value=respuesta_RegistroPersonal.nombre;
															_('primerApellido_valor_original').value=respuesta_RegistroPersonal.primerApellido;
															_('segundoApellido_valor_original').value=respuesta_RegistroPersonal.segundoApellido;
															_('id_personal_c_areas_valor_original').value=respuesta_RegistroPersonal.id_personal_c_areas;
															_('id_personal_c_cargosadministrativos_valor_original').value=respuesta_RegistroPersonal.id_personal_c_cargosadministrativos;
															_('id_personal_c_cargosorganigrama_valor_original').value=respuesta_RegistroPersonal.id_personal_c_cargosorganigrama;
															_('foto_valor_original').value=respuesta_RegistroPersonal.foto;
															_('enable_valor_original').value=respuesta_RegistroPersonal.enable;
									}
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send('idTabla= '+ idTabla+'&accion=BF2M');
	}//FIN de la funcion modificarFormulario_
	/*LEER*/
	
	
	/*ELIMINAR LINEA SELECCIONADA*/	
	function eliminarLinea_RegistroPersonal(){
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
	
	
		ajax.open('POST', 'lib/php/RegistroPersonalMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_RegistroPersonal= JSON.parse(ajax.responseText);
															
															if (respuesta_RegistroPersonal.RESPUESTA=='BORRADO_EXITOSO'){alert('La línea se ha elimando de manera exitosa');location.reload();}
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
	function guardarModificarFormulario_RegistroPersonal(){
		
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
	
	
		ajax.open('POST', 'lib/php/RegistroPersonalMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															//alert(ajax.responseText);
															respuesta_RegistroPersonal= JSON.parse(ajax.responseText);
															if (respuesta_RegistroPersonal.RESPUESTA=='MODIFICACION_EXITOSA'){alert('Cambios realizados con éxito');location.reload();}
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
					'&nombre_nuevoValor='+_('nombre_valor_original').value+
					'&primerApellido_nuevoValor='+_('primerApellido_valor_original').value+
					'&segundoApellido_nuevoValor='+_('segundoApellido_valor_original').value+
					'&id_personal_c_areas_nuevoValor='+_('id_personal_c_areas_valor_original').value+
					'&id_personal_c_cargosadministrativos_nuevoValor='+_('id_personal_c_cargosadministrativos_valor_original').value+
					'&id_personal_c_cargosorganigrama_nuevoValor='+_('id_personal_c_cargosorganigrama_valor_original').value+
					'&foto_nuevoValor='+_('foto_valor_original').value+
					'&enable_nuevoValor='+_('enable_valor_original').value
		);
	}
/* FIN de la funcion guardarModificarFormulario_ */

	
/* NUEVA LA LINEA  */
	function validarFormularioNuevaLinea_RegistroPersonal(){
	var ajax=funcionAjax();
	bandera=0;

	/* OBJETOS */ 
		
 id= _('id_nuevaLinea').value;
 nombre= _('nombre_nuevaLinea').value;
 primerApellido= _('primerApellido_nuevaLinea').value;
 segundoApellido= _('segundoApellido_nuevaLinea').value;
 id_personal_c_areas= _('id_personal_c_areas_nuevaLinea').value;
 id_personal_c_cargosadministrativos= _('id_personal_c_cargosadministrativos_nuevaLinea').value;
 id_personal_c_cargosorganigrama= _('id_personal_c_cargosorganigrama_nuevaLinea').value;
 foto= _('foto_nuevaLinea').value;
 enable= _('enable_nuevaLinea').value;
	/* OBJETOS */ 
			
	/* VALIDACIONES */
		
 if (id==''){cambiarClase('id_nuevaLinea','color2  form-control');alert('id_nuevaLinea');bandera=1; return false;}
 if (nombre==''){cambiarClase('nombre_nuevaLinea','color2  form-control');alert('nombre_nuevaLinea');bandera=1; return false;}
 if (primerApellido==''){cambiarClase('primerApellido_nuevaLinea','color2  form-control');alert('primerApellido_nuevaLinea');bandera=1; return false;}
 if (segundoApellido==''){cambiarClase('segundoApellido_nuevaLinea','color2  form-control');alert('segundoApellido_nuevaLinea');bandera=1; return false;}
 if (id_personal_c_areas==''){cambiarClase('id_personal_c_areas_nuevaLinea','color2  form-control');alert('id_personal_c_areas_nuevaLinea');bandera=1; return false;}
 if (id_personal_c_cargosadministrativos==''){cambiarClase('id_personal_c_cargosadministrativos_nuevaLinea','color2  form-control');alert('id_personal_c_cargosadministrativos_nuevaLinea');bandera=1; return false;}
 if (id_personal_c_cargosorganigrama==''){cambiarClase('id_personal_c_cargosorganigrama_nuevaLinea','color2  form-control');alert('id_personal_c_cargosorganigrama_nuevaLinea');bandera=1; return false;}
 if (foto==''){cambiarClase('foto_nuevaLinea','color2  form-control');alert('foto_nuevaLinea');bandera=1; return false;}
 if (enable==''){cambiarClase('enable_nuevaLinea','color2  form-control');alert('enable_nuevaLinea');bandera=1; return false;}
	/* VALIDACIONES */

	/*Verifica si algun campo de captura se encuentra vacio*/					
		if (bandera==1){alert('campos incompletos');return false;}
	/*Verifica si algun campo de captura se encuentra vacio*/					
	
		ajax.open('POST', 'lib/php/RegistroPersonalMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_RegistroPersonal= JSON.parse(ajax.responseText);
															if (respuesta_RegistroPersonal.RESPUESTA=='REGISTRO_EXITOSO'){alert('El registro se realizo con éxito');location.reload();}
															_('mensajesRetorno').innerHTML=ajax.responseText;
									}	
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send(
					
 'id= '+ id +
 '&nombre= '+ nombre +
 '&primerApellido= '+ primerApellido +
 '&segundoApellido= '+ segundoApellido +
 '&id_personal_c_areas= '+ id_personal_c_areas +
 '&id_personal_c_cargosadministrativos= '+ id_personal_c_cargosadministrativos +
 '&id_personal_c_cargosorganigrama= '+ id_personal_c_cargosorganigrama +
 '&foto= '+ foto +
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
							<label for='nombre_nuevaLinea'>nombre</label>
							<input type='text' id='nombre_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='primerApellido_nuevaLinea'>primerApellido</label>
							<input type='text' id='primerApellido_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='segundoApellido_nuevaLinea'>segundoApellido</label>
							<input type='text' id='segundoApellido_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='id_personal_c_areas_nuevaLinea'>id_personal_c_areas</label>
							<input type='text' id='id_personal_c_areas_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='id_personal_c_cargosadministrativos_nuevaLinea'>id_personal_c_cargosadministrativos</label>
							<input type='text' id='id_personal_c_cargosadministrativos_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='id_personal_c_cargosorganigrama_nuevaLinea'>id_personal_c_cargosorganigrama</label>
							<input type='text' id='id_personal_c_cargosorganigrama_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='foto_nuevaLinea'>foto</label>
							<input type='text' id='foto_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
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
									<span class='comoLink botonSubmit' onClick='validarFormularioNuevaLinea_RegistroPersonal();'>Guardar nuevo registro</span>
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
$nombreTabla="_personal_c_Personal";
$comando = "SELECT id,nombre,primerApellido,segundoApellido,id_personal_c_areas,id_personal_c_cargosadministrativos,id_personal_c_cargosorganigrama,foto,enable FROM $nombreTabla";
$consulta = mysqli_query($conexionMySQL,$comando) or die(mysqli_error($conexionMySQL));
$totalLineas = mysqli_num_rows($consulta);


if ($totalLineas> 0) {
		
print<<<eof

	<!-- SCRIPT LINEA EDITABLE -->
	<script>
	/*LEER VALORES GUARDADOS PREVIAMENTE*/	
	function modificarFormulario_RegistroPersonal(idTabla){
		var ajax=funcionAjax();
		bandera=0;
		_('idTabla').value=idTabla;

	/* VALIDACIONES */
		if (idTabla==''){bandera=1; return false;}
	/* VALIDACIONES */
	
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
		if (bandera==1){alert('proporcione el Identificador ');return false;}
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
	
	
		ajax.open('POST', 'lib/php/RegistroPersonalMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_RegistroPersonal= JSON.parse(ajax.responseText);
															_('mensajesRetorno').innerHTML=ajax.responseText;
															
															_('nombre_valor_original').value=respuesta_RegistroPersonal.nombre;
															_('primerApellido_valor_original').value=respuesta_RegistroPersonal.primerApellido;
															_('segundoApellido_valor_original').value=respuesta_RegistroPersonal.segundoApellido;
															_('id_personal_c_areas_valor_original').value=respuesta_RegistroPersonal.id_personal_c_areas;
															_('id_personal_c_cargosadministrativos_valor_original').value=respuesta_RegistroPersonal.id_personal_c_cargosadministrativos;
															_('id_personal_c_cargosorganigrama_valor_original').value=respuesta_RegistroPersonal.id_personal_c_cargosorganigrama;
															_('foto_valor_original').value=respuesta_RegistroPersonal.foto;
															_('enable_valor_original').value=respuesta_RegistroPersonal.enable;
									}
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send('idTabla= '+ idTabla+'&accion=BF2M');
	}//FIN de la funcion modificarFormulario_
	/*LEER*/
	
	
	/*ELIMINAR LINEA SELECCIONADA*/	
	function eliminarLinea_RegistroPersonal(){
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
	
	
		ajax.open('POST', 'lib/php/RegistroPersonalMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_RegistroPersonal= JSON.parse(ajax.responseText);
															
															if (respuesta_RegistroPersonal.RESPUESTA=='BORRADO_EXITOSO'){alert('La línea se ha elimando de manera exitosa');location.reload();}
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
	function guardarModificarFormulario_RegistroPersonal(){
		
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
	
	
		ajax.open('POST', 'lib/php/RegistroPersonalMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															//alert(ajax.responseText);
															respuesta_RegistroPersonal= JSON.parse(ajax.responseText);
															if (respuesta_RegistroPersonal.RESPUESTA=='MODIFICACION_EXITOSA'){alert('Cambios realizados con éxito');location.reload();}
															else{alert('NO SE REALIZO EL CAMBIO');}
															_('mensajesRetorno').innerHTML=ajax.responseText;
		
										}
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send(
				'accion=xE2M'+
				'&idTabla='+idTabla + 
					'&nombre_nuevoValor='+_('nombre_valor_original').value+
					'&primerApellido_nuevoValor='+_('primerApellido_valor_original').value+
					'&segundoApellido_nuevoValor='+_('segundoApellido_valor_original').value+
					'&id_personal_c_areas_nuevoValor='+_('id_personal_c_areas_valor_original').value+
					'&id_personal_c_cargosadministrativos_nuevoValor='+_('id_personal_c_cargosadministrativos_valor_original').value+
					'&id_personal_c_cargosorganigrama_nuevoValor='+_('id_personal_c_cargosorganigrama_valor_original').value+
					'&foto_nuevoValor='+_('foto_valor_original').value+
					'&enable_nuevoValor='+_('enable_valor_original').value
		);
	}
/* FIN de la funcion guardarModificarFormulario_ */

	
/* NUEVA LA LINEA  */
	function validarFormularioNuevaLinea_RegistroPersonal(){
	var ajax=funcionAjax();
	bandera=0;

	/* OBJETOS */ 
		
 nombre= _('nombre_nuevaLinea').value;
 primerApellido= _('primerApellido_nuevaLinea').value;
 segundoApellido= _('segundoApellido_nuevaLinea').value;
 id_personal_c_areas= _('id_personal_c_areas_nuevaLinea').value;
 id_personal_c_cargosadministrativos= _('id_personal_c_cargosadministrativos_nuevaLinea').value;
 id_personal_c_cargosorganigrama= _('id_personal_c_cargosorganigrama_nuevaLinea').value;
 foto= _('foto_nuevaLinea').value;
 enable= _('enable_nuevaLinea').value;
	/* OBJETOS */ 
			
	/* VALIDACIONES */
		
 if (nombre==''){cambiarClase('nombre_nuevaLinea','color2  form-control');alert('nombre_nuevaLinea');bandera=1; return false;}
 if (primerApellido==''){cambiarClase('primerApellido_nuevaLinea','color2  form-control');alert('primerApellido_nuevaLinea');bandera=1; return false;}
 if (segundoApellido==''){cambiarClase('segundoApellido_nuevaLinea','color2  form-control');alert('segundoApellido_nuevaLinea');bandera=1; return false;}
 if (id_personal_c_areas==''){cambiarClase('id_personal_c_areas_nuevaLinea','color2  form-control');alert('id_personal_c_areas_nuevaLinea');bandera=1; return false;}
 if (id_personal_c_cargosadministrativos==''){cambiarClase('id_personal_c_cargosadministrativos_nuevaLinea','color2  form-control');alert('id_personal_c_cargosadministrativos_nuevaLinea');bandera=1; return false;}
 if (id_personal_c_cargosorganigrama==''){cambiarClase('id_personal_c_cargosorganigrama_nuevaLinea','color2  form-control');alert('id_personal_c_cargosorganigrama_nuevaLinea');bandera=1; return false;}
 if (foto==''){cambiarClase('foto_nuevaLinea','color2  form-control');alert('foto_nuevaLinea');bandera=1; return false;}
 if (enable==''){cambiarClase('enable_nuevaLinea','color2  form-control');alert('enable_nuevaLinea');bandera=1; return false;}
	/* VALIDACIONES */

	/*Verifica si algun campo de captura se encuentra vacio*/					
		if (bandera==1){alert('campos incompletos');return false;}
	/*Verifica si algun campo de captura se encuentra vacio*/					
	
		ajax.open('POST', 'lib/php/RegistroPersonalMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_RegistroPersonal= JSON.parse(ajax.responseText);
															if (respuesta_RegistroPersonal.RESPUESTA=='REGISTRO_EXITOSO'){alert('El registro se realizo con éxito');location.reload();}
															_('mensajesRetorno').innerHTML=ajax.responseText;
									}	
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send(
					
 'nombre= '+ nombre +
 '&primerApellido= '+ primerApellido +
 '&segundoApellido= '+ segundoApellido +
 '&id_personal_c_areas= '+ id_personal_c_areas +
 '&id_personal_c_cargosadministrativos= '+ id_personal_c_cargosadministrativos +
 '&id_personal_c_cargosorganigrama= '+ id_personal_c_cargosorganigrama +
 '&foto= '+ foto +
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
			<h1>Registro de personal</h1>
			<legend class='legends'>DESCRIPCIÓN</legend>
			<div class="comoLinkAlternativo" on="tap:formulario_nuevaLinea.toggle" style='padding:10px;width:150px;' ><span class ='icon icon-plus-circle '></span></div>
		</center>
	</div>
	
	 	<div class=' table-responsive'><table class='table content content-width'><tr><th style='background-color:#353535; color:#ffffff;padding:12pt;'></th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>nombre</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>primerApellido</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>segundoApellido</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>id_personal_c_areas</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>id_personal_c_cargosadministrativos</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>id_personal_c_cargosorganigrama</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>foto</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>enable</th></tr>
eof;
		
	$i=0;
	$color=0;
					
	while ($columnas = mysqli_fetch_assoc($consulta)) {
			$i++;
			
		$idTabla=$columnas['id'];
		$idTabla=codificarV4($idTabla);
	$nombre=$columnas["nombre"];
$primerApellido=$columnas["primerApellido"];
$segundoApellido=$columnas["segundoApellido"];
$id_personal_c_areas=$columnas["id_personal_c_areas"];
$id_personal_c_cargosadministrativos=$columnas["id_personal_c_cargosadministrativos"];
$id_personal_c_cargosorganigrama=$columnas["id_personal_c_cargosorganigrama"];
$foto=$columnas["foto"];
$enable=$columnas["enable"];

			echo"<tr class='divs'><td>$i <span class='icon icon-lapiz comoLink' onclick=\"modificarFormulario_RegistroPersonal('$idTabla')\" on='tap:formulario.toggle' ></span></td><td  align='center'>$nombre</td><td  align='center'>$primerApellido</td><td  align='center'>$segundoApellido</td><td  align='center'>$id_personal_c_areas</td><td  align='center'>$id_personal_c_cargosadministrativos</td><td  align='center'>$id_personal_c_cargosorganigrama</td><td  align='center'>$foto</td><td  align='center'>$enable</td><tr>";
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
					<legend class='legends'><span class='icon icon-lapiz'></span> Datos a modificar  <div onclick='eliminarLinea_RegistroPersonal();' align='right' class='comoLinkAlternativo' style=' width:40px; ' ><span class='icon icon-cross-circle '></span></div></legend>
						<input type='text' id='idTabla'>
						<div class='features'>
							
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='nombre_valor_original'>nombre</label>
				<input type='text' id='nombre_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='primerApellido_valor_original'>primerApellido</label>
				<input type='text' id='primerApellido_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='segundoApellido_valor_original'>segundoApellido</label>
				<input type='text' id='segundoApellido_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='id_personal_c_areas_valor_original'>id_personal_c_areas</label>
				<input type='text' id='id_personal_c_areas_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='id_personal_c_cargosadministrativos_valor_original'>id_personal_c_cargosadministrativos</label>
				<input type='text' id='id_personal_c_cargosadministrativos_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='id_personal_c_cargosorganigrama_valor_original'>id_personal_c_cargosorganigrama</label>
				<input type='text' id='id_personal_c_cargosorganigrama_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='foto_valor_original'>foto</label>
				<input type='text' id='foto_valor_original' value='' class='form-control'> 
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
										<span class='comoLink botonSubmit' onClick='guardarModificarFormulario_RegistroPersonal();'>Guardar cambios</span>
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
							<label for='nombre_nuevaLinea'>nombre</label>
							<input type='text' id='nombre_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='primerApellido_nuevaLinea'>primerApellido</label>
							<input type='text' id='primerApellido_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='segundoApellido_nuevaLinea'>segundoApellido</label>
							<input type='text' id='segundoApellido_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='id_personal_c_areas_nuevaLinea'>id_personal_c_areas</label>
							<input type='text' id='id_personal_c_areas_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='id_personal_c_cargosadministrativos_nuevaLinea'>id_personal_c_cargosadministrativos</label>
							<input type='text' id='id_personal_c_cargosadministrativos_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='id_personal_c_cargosorganigrama_nuevaLinea'>id_personal_c_cargosorganigrama</label>
							<input type='text' id='id_personal_c_cargosorganigrama_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='foto_nuevaLinea'>foto</label>
							<input type='text' id='foto_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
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
									<span class='comoLink botonSubmit' onClick='validarFormularioNuevaLinea_RegistroPersonal();'>Guardar nuevo registro</span>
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
	function modificarFormulario_RegistroPersonal(idTabla){
		var ajax=funcionAjax();
		bandera=0;
		_('idTabla').value=idTabla;

	/* VALIDACIONES */
		if (idTabla==''){bandera=1; return false;}
	/* VALIDACIONES */
	
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
		if (bandera==1){alert('proporcione el Identificador ');return false;}
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
	
	
		ajax.open('POST', 'lib/php/RegistroPersonalMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_RegistroPersonal= JSON.parse(ajax.responseText);
															_('mensajesRetorno').innerHTML=ajax.responseText;
															
															_('nombre_valor_original').value=respuesta_RegistroPersonal.nombre;
															_('primerApellido_valor_original').value=respuesta_RegistroPersonal.primerApellido;
															_('segundoApellido_valor_original').value=respuesta_RegistroPersonal.segundoApellido;
															_('id_personal_c_areas_valor_original').value=respuesta_RegistroPersonal.id_personal_c_areas;
															_('id_personal_c_cargosadministrativos_valor_original').value=respuesta_RegistroPersonal.id_personal_c_cargosadministrativos;
															_('id_personal_c_cargosorganigrama_valor_original').value=respuesta_RegistroPersonal.id_personal_c_cargosorganigrama;
															_('foto_valor_original').value=respuesta_RegistroPersonal.foto;
															_('enable_valor_original').value=respuesta_RegistroPersonal.enable;
									}
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send('idTabla= '+ idTabla+'&accion=BF2M');
	}//FIN de la funcion modificarFormulario_
	/*LEER*/
	
	
	/*ELIMINAR LINEA SELECCIONADA*/	
	function eliminarLinea_RegistroPersonal(){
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
	
	
		ajax.open('POST', 'lib/php/RegistroPersonalMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_RegistroPersonal= JSON.parse(ajax.responseText);
															
															if (respuesta_RegistroPersonal.RESPUESTA=='BORRADO_EXITOSO'){alert('La línea se ha elimando de manera exitosa');location.reload();}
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
	function guardarModificarFormulario_RegistroPersonal(){
		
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
	
	
		ajax.open('POST', 'lib/php/RegistroPersonalMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															//alert(ajax.responseText);
															respuesta_RegistroPersonal= JSON.parse(ajax.responseText);
															if (respuesta_RegistroPersonal.RESPUESTA=='MODIFICACION_EXITOSA'){alert('Cambios realizados con éxito');location.reload();}
															else{alert('NO SE REALIZO EL CAMBIO');}
															_('mensajesRetorno').innerHTML=ajax.responseText;
		
										}
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send(
				'accion=xE2M'+
				'&idTabla='+idTabla + 
					'&nombre_nuevoValor='+_('nombre_valor_original').value+
					'&primerApellido_nuevoValor='+_('primerApellido_valor_original').value+
					'&segundoApellido_nuevoValor='+_('segundoApellido_valor_original').value+
					'&id_personal_c_areas_nuevoValor='+_('id_personal_c_areas_valor_original').value+
					'&id_personal_c_cargosadministrativos_nuevoValor='+_('id_personal_c_cargosadministrativos_valor_original').value+
					'&id_personal_c_cargosorganigrama_nuevoValor='+_('id_personal_c_cargosorganigrama_valor_original').value+
					'&foto_nuevoValor='+_('foto_valor_original').value+
					'&enable_nuevoValor='+_('enable_valor_original').value
		);
	}
/* FIN de la funcion guardarModificarFormulario_ */

	
/* NUEVA LA LINEA  */
	function validarFormularioNuevaLinea_RegistroPersonal(){
	var ajax=funcionAjax();
	bandera=0;

	/* OBJETOS */ 
		
 nombre= _('nombre_nuevaLinea').value;
 primerApellido= _('primerApellido_nuevaLinea').value;
 segundoApellido= _('segundoApellido_nuevaLinea').value;
 id_personal_c_areas= _('id_personal_c_areas_nuevaLinea').value;
 id_personal_c_cargosadministrativos= _('id_personal_c_cargosadministrativos_nuevaLinea').value;
 id_personal_c_cargosorganigrama= _('id_personal_c_cargosorganigrama_nuevaLinea').value;
 foto= _('foto_nuevaLinea').value;
 enable= _('enable_nuevaLinea').value;
	/* OBJETOS */ 
			
	/* VALIDACIONES */
		
 if (nombre==''){cambiarClase('nombre_nuevaLinea','color2  form-control');alert('nombre_nuevaLinea');bandera=1; return false;}
 if (primerApellido==''){cambiarClase('primerApellido_nuevaLinea','color2  form-control');alert('primerApellido_nuevaLinea');bandera=1; return false;}
 if (segundoApellido==''){cambiarClase('segundoApellido_nuevaLinea','color2  form-control');alert('segundoApellido_nuevaLinea');bandera=1; return false;}
 if (id_personal_c_areas==''){cambiarClase('id_personal_c_areas_nuevaLinea','color2  form-control');alert('id_personal_c_areas_nuevaLinea');bandera=1; return false;}
 if (id_personal_c_cargosadministrativos==''){cambiarClase('id_personal_c_cargosadministrativos_nuevaLinea','color2  form-control');alert('id_personal_c_cargosadministrativos_nuevaLinea');bandera=1; return false;}
 if (id_personal_c_cargosorganigrama==''){cambiarClase('id_personal_c_cargosorganigrama_nuevaLinea','color2  form-control');alert('id_personal_c_cargosorganigrama_nuevaLinea');bandera=1; return false;}
 if (foto==''){cambiarClase('foto_nuevaLinea','color2  form-control');alert('foto_nuevaLinea');bandera=1; return false;}
 if (enable==''){cambiarClase('enable_nuevaLinea','color2  form-control');alert('enable_nuevaLinea');bandera=1; return false;}
	/* VALIDACIONES */

	/*Verifica si algun campo de captura se encuentra vacio*/					
		if (bandera==1){alert('campos incompletos');return false;}
	/*Verifica si algun campo de captura se encuentra vacio*/					
	
		ajax.open('POST', 'lib/php/RegistroPersonalMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_RegistroPersonal= JSON.parse(ajax.responseText);
															if (respuesta_RegistroPersonal.RESPUESTA=='REGISTRO_EXITOSO'){alert('El registro se realizo con éxito');location.reload();}
															_('mensajesRetorno').innerHTML=ajax.responseText;
									}	
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send(
					
 'nombre= '+ nombre +
 '&primerApellido= '+ primerApellido +
 '&segundoApellido= '+ segundoApellido +
 '&id_personal_c_areas= '+ id_personal_c_areas +
 '&id_personal_c_cargosadministrativos= '+ id_personal_c_cargosadministrativos +
 '&id_personal_c_cargosorganigrama= '+ id_personal_c_cargosorganigrama +
 '&foto= '+ foto +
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
							<label for='nombre_nuevaLinea'>nombre</label>
							<input type='text' id='nombre_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='primerApellido_nuevaLinea'>primerApellido</label>
							<input type='text' id='primerApellido_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='segundoApellido_nuevaLinea'>segundoApellido</label>
							<input type='text' id='segundoApellido_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='id_personal_c_areas_nuevaLinea'>id_personal_c_areas</label>
							<input type='text' id='id_personal_c_areas_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='id_personal_c_cargosadministrativos_nuevaLinea'>id_personal_c_cargosadministrativos</label>
							<input type='text' id='id_personal_c_cargosadministrativos_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='id_personal_c_cargosorganigrama_nuevaLinea'>id_personal_c_cargosorganigrama</label>
							<input type='text' id='id_personal_c_cargosorganigrama_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='foto_nuevaLinea'>foto</label>
							<input type='text' id='foto_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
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
									<span class='comoLink botonSubmit' onClick='validarFormularioNuevaLinea_RegistroPersonal();'>Guardar nuevo registro</span>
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
