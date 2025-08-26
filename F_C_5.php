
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
$nombreTabla="C_5";
$comando = "SELECT id,seccion,serie,subserie,tipoMaterial,titulo,periodo,ano,ubicacion_comentarios FROM $nombreTabla";
$consulta = mysqli_query($conexionMySQL,$comando) or die(mysqli_error($conexionMySQL));
$totalLineas = mysqli_num_rows($consulta);


if ($totalLineas> 0) {
		
print<<<eof

	<!-- SCRIPT LINEA EDITABLE -->
	<script>
	/*LEER VALORES GUARDADOS PREVIAMENTE*/	
	function modificarFormulario_C_5(idTabla){
		var ajax=funcionAjax();
		bandera=0;
		_('idTabla').value=idTabla;

	/* VALIDACIONES */
		if (idTabla==''){bandera=1; return false;}
	/* VALIDACIONES */
	
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
		if (bandera==1){alert('proporcione el Identificador ');return false;}
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
	
	
		ajax.open('POST', 'lib/php/CRUD_C_5.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_C_5= JSON.parse(ajax.responseText);
															_('mensajesRetorno').innerHTML=ajax.responseText;
															
															_('seccion_valor_original').value=respuesta_C_5.seccion;
															_('serie_valor_original').value=respuesta_C_5.serie;
															_('subserie_valor_original').value=respuesta_C_5.subserie;
															_('tipoMaterial_valor_original').value=respuesta_C_5.tipoMaterial;
															_('titulo_valor_original').value=respuesta_C_5.titulo;
															_('periodo_valor_original').value=respuesta_C_5.periodo;
															_('ano_valor_original').value=respuesta_C_5.ano;
															_('ubicacion_comentarios_valor_original').value=respuesta_C_5.ubicacion_comentarios;
									}
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send('idTabla= '+ idTabla+'&accion=BF2M');
	}//FIN de la funcion modificarFormulario_
	/*LEER*/
	
	
	/*ELIMINAR LINEA SELECCIONADA*/	
	function eliminarLinea_C_5(){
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
	
	
		ajax.open('POST', 'lib/php/CRUD_C_5.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_C_5= JSON.parse(ajax.responseText);
															
															if (respuesta_C_5.RESPUESTA=='BORRADO_EXITOSO'){alert('La línea se ha elimando de manera exitosa');location.reload();}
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
	function guardarModificarFormulario_C_5(){
		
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
	
	
		ajax.open('POST', 'lib/php/CRUD_C_5.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															//alert(ajax.responseText);
															respuesta_C_5= JSON.parse(ajax.responseText);
															if (respuesta_C_5.RESPUESTA=='MODIFICACION_EXITOSA'){alert('Cambios realizados con éxito');location.reload();}
															else{alert('NO SE REALIZO EL CAMBIO');}
															_('mensajesRetorno').innerHTML=ajax.responseText;
		
										}
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send(
				'accion=xE2M'+
				'&idTabla='+idTabla + 
					'&seccion_nuevoValor='+_('seccion_valor_original').value+
					'&serie_nuevoValor='+_('serie_valor_original').value+
					'&subserie_nuevoValor='+_('subserie_valor_original').value+
					'&tipoMaterial_nuevoValor='+_('tipoMaterial_valor_original').value+
					'&titulo_nuevoValor='+_('titulo_valor_original').value+
					'&periodo_nuevoValor='+_('periodo_valor_original').value+
					'&ano_nuevoValor='+_('ano_valor_original').value+
					'&ubicacion_comentarios_nuevoValor='+_('ubicacion_comentarios_valor_original').value
		);
	}
/* FIN de la funcion guardarModificarFormulario_ */

	
/* NUEVA LA LINEA  */
	function validarFormularioNuevaLinea_C_5(){
	var ajax=funcionAjax();
	bandera=0;

	/* OBJETOS */ 
		
 seccion= _('seccion_nuevaLinea').value;
 serie= _('serie_nuevaLinea').value;
 subserie= _('subserie_nuevaLinea').value;
 tipoMaterial= _('tipoMaterial_nuevaLinea').value;
 titulo= _('titulo_nuevaLinea').value;
 periodo= _('periodo_nuevaLinea').value;
 ano= _('ano_nuevaLinea').value;
 ubicacion_comentarios= _('ubicacion_comentarios_nuevaLinea').value;
	/* OBJETOS */ 
			
	/* VALIDACIONES */
		
 if (seccion==''){cambiarClase('seccion_nuevaLinea','color2  form-control');alert('seccion_nuevaLinea');bandera=1; return false;}
 if (serie==''){cambiarClase('serie_nuevaLinea','color2  form-control');alert('serie_nuevaLinea');bandera=1; return false;}
 if (subserie==''){cambiarClase('subserie_nuevaLinea','color2  form-control');alert('subserie_nuevaLinea');bandera=1; return false;}
 if (tipoMaterial==''){cambiarClase('tipoMaterial_nuevaLinea','color2  form-control');alert('tipoMaterial_nuevaLinea');bandera=1; return false;}
 if (titulo==''){cambiarClase('titulo_nuevaLinea','color2  form-control');alert('titulo_nuevaLinea');bandera=1; return false;}
 if (periodo==''){cambiarClase('periodo_nuevaLinea','color2  form-control');alert('periodo_nuevaLinea');bandera=1; return false;}
 if (ano==''){cambiarClase('ano_nuevaLinea','color2  form-control');alert('ano_nuevaLinea');bandera=1; return false;}
 if (ubicacion_comentarios==''){cambiarClase('ubicacion_comentarios_nuevaLinea','color2  form-control');alert('ubicacion_comentarios_nuevaLinea');bandera=1; return false;}
	/* VALIDACIONES */

	/*Verifica si algun campo de captura se encuentra vacio*/					
		if (bandera==1){alert('campos incompletos');return false;}
	/*Verifica si algun campo de captura se encuentra vacio*/					
	
		ajax.open('POST', 'lib/php/C_5Mysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_C_5= JSON.parse(ajax.responseText);
															if (respuesta_C_5.RESPUESTA=='REGISTRO_EXITOSO'){alert('El registro se realizo con éxito');location.reload();}
															_('mensajesRetorno').innerHTML=ajax.responseText;
									}	
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send(
					
 'seccion= '+ seccion +
 '&serie= '+ serie +
 '&subserie= '+ subserie +
 '&tipoMaterial= '+ tipoMaterial +
 '&titulo= '+ titulo +
 '&periodo= '+ periodo +
 '&ano= '+ ano +
 '&ubicacion_comentarios= '+ ubicacion_comentarios +'&accion=CF2M'
				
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
			<h1>SUBSERIE 5 (Informes de Presidentes de la República)</h1>
			<legend class='legends'>DESCRIPCIÓN</legend>
			<div class="comoLinkAlternativo" on="tap:formulario_nuevaLinea.toggle" style='padding:10px;width:150px;' ><span class ='icon icon-plus-circle '></span></div>
		</center>
	</div>
	
	 	<div class=' table-responsive'><table class='table content content-width'><tr><th style='background-color:#353535; color:#ffffff;padding:12pt;'></th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>seccion</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>serie</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>subserie</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>tipoMaterial</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>titulo</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>periodo</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>ano</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>ubicacion_comentarios</th></tr>
eof;
		
	$i=0;
	$color=0;
					
	while ($columnas = mysqli_fetch_assoc($consulta)) {
			$i++;
			
		$idTabla=$columnas['id'];
		$idTabla=codificarV4($idTabla);
	$seccion=$columnas["seccion"];
$serie=$columnas["serie"];
$subserie=$columnas["subserie"];
$tipoMaterial=$columnas["tipoMaterial"];
$titulo=$columnas["titulo"];
$periodo=$columnas["periodo"];
$ano=$columnas["ano"];
$ubicacion_comentarios=$columnas["ubicacion_comentarios"];

			echo"<tr class='divs'><td>$i <span class='icon icon-lapiz comoLink' onclick=\"modificarFormulario_C_5('$idTabla')\" on='tap:formulario.toggle' ></span></td><td  align='center'>$seccion</td><td  align='center'>$serie</td><td  align='center'>$subserie</td><td  align='center'>$tipoMaterial</td><td  align='center'>$titulo</td><td  align='center'>$periodo</td><td  align='center'>$ano</td><td  align='center'>$ubicacion_comentarios</td><tr>";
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
					<legend class='legends'><span class='icon icon-lapiz'></span> Datos a modificar  <div onclick='eliminarLinea_C_5();' align='right' class='comoLinkAlternativo' style=' width:40px; ' ><span class='icon icon-cross-circle '></span></div></legend>
						<input type='text' id='idTabla'>
						<div class='features'>
							
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='seccion_valor_original'>seccion</label>
				<input type='text' id='seccion_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='serie_valor_original'>serie</label>
				<input type='text' id='serie_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='subserie_valor_original'>subserie</label>
				<input type='text' id='subserie_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='tipoMaterial_valor_original'>tipoMaterial</label>
				<input type='text' id='tipoMaterial_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='titulo_valor_original'>titulo</label>
				<input type='text' id='titulo_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='periodo_valor_original'>periodo</label>
				<input type='text' id='periodo_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='ano_valor_original'>ano</label>
				<input type='text' id='ano_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='ubicacion_comentarios_valor_original'>ubicacion_comentarios</label>
				<input type='text' id='ubicacion_comentarios_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
							
							
							<div class='feature'>
								<div class='span7' style='text-align:left;' >
									<fieldset style='margin-top:50px; padding-right:30px;'>
										<span class='comoLink botonSubmit' onClick='guardarModificarFormulario_C_5();'>Guardar cambios</span>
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
							<label for='seccion_nuevaLinea'>seccion</label>
							<input type='text' id='seccion_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='serie_nuevaLinea'>serie</label>
							<input type='text' id='serie_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='subserie_nuevaLinea'>subserie</label>
							<input type='text' id='subserie_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='tipoMaterial_nuevaLinea'>tipoMaterial</label>
							<input type='text' id='tipoMaterial_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='titulo_nuevaLinea'>titulo</label>
							<input type='text' id='titulo_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='periodo_nuevaLinea'>periodo</label>
							<input type='text' id='periodo_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='ano_nuevaLinea'>ano</label>
							<input type='text' id='ano_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='ubicacion_comentarios_nuevaLinea'>ubicacion_comentarios</label>
							<input type='text' id='ubicacion_comentarios_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
					
					<div class='feature'>
						<div class='span7' style='text-align:left;' >
								<fieldset style='margin-top:50px; padding-right:30px;'>
									<span class='comoLink botonSubmit' onClick='validarFormularioNuevaLinea_C_5();'>Guardar nuevo registro</span>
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
	function modificarFormulario_C_5(idTabla){
		var ajax=funcionAjax();
		bandera=0;
		_('idTabla').value=idTabla;

	/* VALIDACIONES */
		if (idTabla==''){bandera=1; return false;}
	/* VALIDACIONES */
	
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
		if (bandera==1){alert('proporcione el Identificador ');return false;}
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
	
	
		ajax.open('POST', 'lib/php/CRUD_C_5.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_C_5= JSON.parse(ajax.responseText);
															_('mensajesRetorno').innerHTML=ajax.responseText;
															
															_('seccion_valor_original').value=respuesta_C_5.seccion;
															_('serie_valor_original').value=respuesta_C_5.serie;
															_('subserie_valor_original').value=respuesta_C_5.subserie;
															_('tipoMaterial_valor_original').value=respuesta_C_5.tipoMaterial;
															_('titulo_valor_original').value=respuesta_C_5.titulo;
															_('periodo_valor_original').value=respuesta_C_5.periodo;
															_('ano_valor_original').value=respuesta_C_5.ano;
															_('ubicacion_comentarios_valor_original').value=respuesta_C_5.ubicacion_comentarios;
									}
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send('idTabla= '+ idTabla+'&accion=BF2M');
	}//FIN de la funcion modificarFormulario_
	/*LEER*/
	
	
	/*ELIMINAR LINEA SELECCIONADA*/	
	function eliminarLinea_C_5(){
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
	
	
		ajax.open('POST', 'lib/php/CRUD_C_5.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_C_5= JSON.parse(ajax.responseText);
															
															if (respuesta_C_5.RESPUESTA=='BORRADO_EXITOSO'){alert('La línea se ha elimando de manera exitosa');location.reload();}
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
	function guardarModificarFormulario_C_5(){
		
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
	
	
		ajax.open('POST', 'lib/php/CRUD_C_5.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															//alert(ajax.responseText);
															respuesta_C_5= JSON.parse(ajax.responseText);
															if (respuesta_C_5.RESPUESTA=='MODIFICACION_EXITOSA'){alert('Cambios realizados con éxito');location.reload();}
															else{alert('NO SE REALIZO EL CAMBIO');}
															_('mensajesRetorno').innerHTML=ajax.responseText;
		
										}
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send(
				'accion=xE2M'+
				'&idTabla='+idTabla + 
					'&seccion_nuevoValor='+_('seccion_valor_original').value+
					'&serie_nuevoValor='+_('serie_valor_original').value+
					'&subserie_nuevoValor='+_('subserie_valor_original').value+
					'&tipoMaterial_nuevoValor='+_('tipoMaterial_valor_original').value+
					'&titulo_nuevoValor='+_('titulo_valor_original').value+
					'&periodo_nuevoValor='+_('periodo_valor_original').value+
					'&ano_nuevoValor='+_('ano_valor_original').value+
					'&ubicacion_comentarios_nuevoValor='+_('ubicacion_comentarios_valor_original').value
		);
	}
/* FIN de la funcion guardarModificarFormulario_ */

	
/* NUEVA LA LINEA  */
	function validarFormularioNuevaLinea_C_5(){
	var ajax=funcionAjax();
	bandera=0;

	/* OBJETOS */ 
		
 seccion= _('seccion_nuevaLinea').value;
 serie= _('serie_nuevaLinea').value;
 subserie= _('subserie_nuevaLinea').value;
 tipoMaterial= _('tipoMaterial_nuevaLinea').value;
 titulo= _('titulo_nuevaLinea').value;
 periodo= _('periodo_nuevaLinea').value;
 ano= _('ano_nuevaLinea').value;
 ubicacion_comentarios= _('ubicacion_comentarios_nuevaLinea').value;
	/* OBJETOS */ 
			
	/* VALIDACIONES */
		
 if (seccion==''){cambiarClase('seccion_nuevaLinea','color2  form-control');alert('seccion_nuevaLinea');bandera=1; return false;}
 if (serie==''){cambiarClase('serie_nuevaLinea','color2  form-control');alert('serie_nuevaLinea');bandera=1; return false;}
 if (subserie==''){cambiarClase('subserie_nuevaLinea','color2  form-control');alert('subserie_nuevaLinea');bandera=1; return false;}
 if (tipoMaterial==''){cambiarClase('tipoMaterial_nuevaLinea','color2  form-control');alert('tipoMaterial_nuevaLinea');bandera=1; return false;}
 if (titulo==''){cambiarClase('titulo_nuevaLinea','color2  form-control');alert('titulo_nuevaLinea');bandera=1; return false;}
 if (periodo==''){cambiarClase('periodo_nuevaLinea','color2  form-control');alert('periodo_nuevaLinea');bandera=1; return false;}
 if (ano==''){cambiarClase('ano_nuevaLinea','color2  form-control');alert('ano_nuevaLinea');bandera=1; return false;}
 if (ubicacion_comentarios==''){cambiarClase('ubicacion_comentarios_nuevaLinea','color2  form-control');alert('ubicacion_comentarios_nuevaLinea');bandera=1; return false;}
	/* VALIDACIONES */

	/*Verifica si algun campo de captura se encuentra vacio*/					
		if (bandera==1){alert('campos incompletos');return false;}
	/*Verifica si algun campo de captura se encuentra vacio*/					
	
		ajax.open('POST', 'lib/php/C_5Mysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_C_5= JSON.parse(ajax.responseText);
															if (respuesta_C_5.RESPUESTA=='REGISTRO_EXITOSO'){alert('El registro se realizo con éxito');location.reload();}
															_('mensajesRetorno').innerHTML=ajax.responseText;
									}	
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send(
					
 'seccion= '+ seccion +
 '&serie= '+ serie +
 '&subserie= '+ subserie +
 '&tipoMaterial= '+ tipoMaterial +
 '&titulo= '+ titulo +
 '&periodo= '+ periodo +
 '&ano= '+ ano +
 '&ubicacion_comentarios= '+ ubicacion_comentarios +'&accion=CF2M'
				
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
							<label for='seccion_nuevaLinea'>seccion</label>
							<input type='text' id='seccion_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='serie_nuevaLinea'>serie</label>
							<input type='text' id='serie_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='subserie_nuevaLinea'>subserie</label>
							<input type='text' id='subserie_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='tipoMaterial_nuevaLinea'>tipoMaterial</label>
							<input type='text' id='tipoMaterial_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='titulo_nuevaLinea'>titulo</label>
							<input type='text' id='titulo_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='periodo_nuevaLinea'>periodo</label>
							<input type='text' id='periodo_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='ano_nuevaLinea'>ano</label>
							<input type='text' id='ano_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='ubicacion_comentarios_nuevaLinea'>ubicacion_comentarios</label>
							<input type='text' id='ubicacion_comentarios_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
					
					<div class='feature'>
						<div class='span7' style='text-align:left;' >
								<fieldset style='margin-top:50px; padding-right:30px;'>
									<span class='comoLink botonSubmit' onClick='validarFormularioNuevaLinea_C_5();'>Guardar nuevo registro</span>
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
$nombreTabla="C_5";
$comando = "SELECT id,seccion,serie,subserie,tipoMaterial,titulo,periodo,ano,ubicacion_comentarios FROM $nombreTabla";
$consulta = mysqli_query($conexionMySQL,$comando) or die(mysqli_error($conexionMySQL));
$totalLineas = mysqli_num_rows($consulta);


if ($totalLineas> 0) {
		
print<<<eof

	<!-- SCRIPT LINEA EDITABLE -->
	<script>
	/*LEER VALORES GUARDADOS PREVIAMENTE*/	
	function modificarFormulario_C_5(idTabla){
		var ajax=funcionAjax();
		bandera=0;
		_('idTabla').value=idTabla;

	/* VALIDACIONES */
		if (idTabla==''){bandera=1; return false;}
	/* VALIDACIONES */
	
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
		if (bandera==1){alert('proporcione el Identificador ');return false;}
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
	
	
		ajax.open('POST', 'lib/php/CRUD_C_5.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_C_5= JSON.parse(ajax.responseText);
															_('mensajesRetorno').innerHTML=ajax.responseText;
															
															_('seccion_valor_original').value=respuesta_C_5.seccion;
															_('serie_valor_original').value=respuesta_C_5.serie;
															_('subserie_valor_original').value=respuesta_C_5.subserie;
															_('tipoMaterial_valor_original').value=respuesta_C_5.tipoMaterial;
															_('titulo_valor_original').value=respuesta_C_5.titulo;
															_('periodo_valor_original').value=respuesta_C_5.periodo;
															_('ano_valor_original').value=respuesta_C_5.ano;
															_('ubicacion_comentarios_valor_original').value=respuesta_C_5.ubicacion_comentarios;
									}
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send('idTabla= '+ idTabla+'&accion=BF2M');
	}//FIN de la funcion modificarFormulario_
	/*LEER*/
	
	
	/*ELIMINAR LINEA SELECCIONADA*/	
	function eliminarLinea_C_5(){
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
	
	
		ajax.open('POST', 'lib/php/CRUD_C_5.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_C_5= JSON.parse(ajax.responseText);
															
															if (respuesta_C_5.RESPUESTA=='BORRADO_EXITOSO'){alert('La línea se ha elimando de manera exitosa');location.reload();}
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
	function guardarModificarFormulario_C_5(){
		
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
	
	
		ajax.open('POST', 'lib/php/CRUD_C_5.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															//alert(ajax.responseText);
															respuesta_C_5= JSON.parse(ajax.responseText);
															if (respuesta_C_5.RESPUESTA=='MODIFICACION_EXITOSA'){alert('Cambios realizados con éxito');location.reload();}
															else{alert('NO SE REALIZO EL CAMBIO');}
															_('mensajesRetorno').innerHTML=ajax.responseText;
		
										}
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send(
				'accion=xE2M'+
				'&idTabla='+idTabla + 
					'&seccion_nuevoValor='+_('seccion_valor_original').value+
					'&serie_nuevoValor='+_('serie_valor_original').value+
					'&subserie_nuevoValor='+_('subserie_valor_original').value+
					'&tipoMaterial_nuevoValor='+_('tipoMaterial_valor_original').value+
					'&titulo_nuevoValor='+_('titulo_valor_original').value+
					'&periodo_nuevoValor='+_('periodo_valor_original').value+
					'&ano_nuevoValor='+_('ano_valor_original').value+
					'&ubicacion_comentarios_nuevoValor='+_('ubicacion_comentarios_valor_original').value
		);
	}
/* FIN de la funcion guardarModificarFormulario_ */

	
/* NUEVA LA LINEA  */
	function validarFormularioNuevaLinea_C_5(){
	var ajax=funcionAjax();
	bandera=0;

	/* OBJETOS */ 
		
 seccion= _('seccion_nuevaLinea').value;
 serie= _('serie_nuevaLinea').value;
 subserie= _('subserie_nuevaLinea').value;
 tipoMaterial= _('tipoMaterial_nuevaLinea').value;
 titulo= _('titulo_nuevaLinea').value;
 periodo= _('periodo_nuevaLinea').value;
 ano= _('ano_nuevaLinea').value;
 ubicacion_comentarios= _('ubicacion_comentarios_nuevaLinea').value;
	/* OBJETOS */ 
			
	/* VALIDACIONES */
		
 if (seccion==''){cambiarClase('seccion_nuevaLinea','color2  form-control');alert('seccion_nuevaLinea');bandera=1; return false;}
 if (serie==''){cambiarClase('serie_nuevaLinea','color2  form-control');alert('serie_nuevaLinea');bandera=1; return false;}
 if (subserie==''){cambiarClase('subserie_nuevaLinea','color2  form-control');alert('subserie_nuevaLinea');bandera=1; return false;}
 if (tipoMaterial==''){cambiarClase('tipoMaterial_nuevaLinea','color2  form-control');alert('tipoMaterial_nuevaLinea');bandera=1; return false;}
 if (titulo==''){cambiarClase('titulo_nuevaLinea','color2  form-control');alert('titulo_nuevaLinea');bandera=1; return false;}
 if (periodo==''){cambiarClase('periodo_nuevaLinea','color2  form-control');alert('periodo_nuevaLinea');bandera=1; return false;}
 if (ano==''){cambiarClase('ano_nuevaLinea','color2  form-control');alert('ano_nuevaLinea');bandera=1; return false;}
 if (ubicacion_comentarios==''){cambiarClase('ubicacion_comentarios_nuevaLinea','color2  form-control');alert('ubicacion_comentarios_nuevaLinea');bandera=1; return false;}
	/* VALIDACIONES */

	/*Verifica si algun campo de captura se encuentra vacio*/					
		if (bandera==1){alert('campos incompletos');return false;}
	/*Verifica si algun campo de captura se encuentra vacio*/					
	
		ajax.open('POST', 'lib/php/C_5Mysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_C_5= JSON.parse(ajax.responseText);
															if (respuesta_C_5.RESPUESTA=='REGISTRO_EXITOSO'){alert('El registro se realizo con éxito');location.reload();}
															_('mensajesRetorno').innerHTML=ajax.responseText;
									}	
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send(
					
 'seccion= '+ seccion +
 '&serie= '+ serie +
 '&subserie= '+ subserie +
 '&tipoMaterial= '+ tipoMaterial +
 '&titulo= '+ titulo +
 '&periodo= '+ periodo +
 '&ano= '+ ano +
 '&ubicacion_comentarios= '+ ubicacion_comentarios +'&accion=CF2M'
				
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
			<h1>SUBSERIE 5 (Informes de Presidentes de la República)</h1>
			<legend class='legends'>DESCRIPCIÓN</legend>
			<div class="comoLinkAlternativo" on="tap:formulario_nuevaLinea.toggle" style='padding:10px;width:150px;' ><span class ='icon icon-plus-circle '></span></div>
		</center>
	</div>
	
	 	<div class=' table-responsive'><table class='table content content-width'><tr><th style='background-color:#353535; color:#ffffff;padding:12pt;'></th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>seccion</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>serie</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>subserie</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>tipoMaterial</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>titulo</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>periodo</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>ano</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>ubicacion_comentarios</th></tr>
eof;
		
	$i=0;
	$color=0;
					
	while ($columnas = mysqli_fetch_assoc($consulta)) {
			$i++;
			
		$idTabla=$columnas['id'];
		$idTabla=codificarV4($idTabla);
	$seccion=$columnas["seccion"];
$serie=$columnas["serie"];
$subserie=$columnas["subserie"];
$tipoMaterial=$columnas["tipoMaterial"];
$titulo=$columnas["titulo"];
$periodo=$columnas["periodo"];
$ano=$columnas["ano"];
$ubicacion_comentarios=$columnas["ubicacion_comentarios"];

			echo"<tr class='divs'><td>$i <span class='icon icon-lapiz comoLink' onclick=\"modificarFormulario_C_5('$idTabla')\" on='tap:formulario.toggle' ></span></td><td  align='center'>$seccion</td><td  align='center'>$serie</td><td  align='center'>$subserie</td><td  align='center'>$tipoMaterial</td><td  align='center'>$titulo</td><td  align='center'>$periodo</td><td  align='center'>$ano</td><td  align='center'>$ubicacion_comentarios</td><tr>";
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
					<legend class='legends'><span class='icon icon-lapiz'></span> Datos a modificar  <div onclick='eliminarLinea_C_5();' align='right' class='comoLinkAlternativo' style=' width:40px; ' ><span class='icon icon-cross-circle '></span></div></legend>
						<input type='text' id='idTabla'>
						<div class='features'>
							
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='seccion_valor_original'>seccion</label>
				<input type='text' id='seccion_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='serie_valor_original'>serie</label>
				<input type='text' id='serie_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='subserie_valor_original'>subserie</label>
				<input type='text' id='subserie_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='tipoMaterial_valor_original'>tipoMaterial</label>
				<input type='text' id='tipoMaterial_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='titulo_valor_original'>titulo</label>
				<input type='text' id='titulo_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='periodo_valor_original'>periodo</label>
				<input type='text' id='periodo_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='ano_valor_original'>ano</label>
				<input type='text' id='ano_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='ubicacion_comentarios_valor_original'>ubicacion_comentarios</label>
				<input type='text' id='ubicacion_comentarios_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
							
							
							<div class='feature'>
								<div class='span7' style='text-align:left;' >
									<fieldset style='margin-top:50px; padding-right:30px;'>
										<span class='comoLink botonSubmit' onClick='guardarModificarFormulario_C_5();'>Guardar cambios</span>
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
							<label for='seccion_nuevaLinea'>seccion</label>
							<input type='text' id='seccion_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='serie_nuevaLinea'>serie</label>
							<input type='text' id='serie_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='subserie_nuevaLinea'>subserie</label>
							<input type='text' id='subserie_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='tipoMaterial_nuevaLinea'>tipoMaterial</label>
							<input type='text' id='tipoMaterial_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='titulo_nuevaLinea'>titulo</label>
							<input type='text' id='titulo_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='periodo_nuevaLinea'>periodo</label>
							<input type='text' id='periodo_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='ano_nuevaLinea'>ano</label>
							<input type='text' id='ano_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='ubicacion_comentarios_nuevaLinea'>ubicacion_comentarios</label>
							<input type='text' id='ubicacion_comentarios_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
					
					<div class='feature'>
						<div class='span7' style='text-align:left;' >
								<fieldset style='margin-top:50px; padding-right:30px;'>
									<span class='comoLink botonSubmit' onClick='validarFormularioNuevaLinea_C_5();'>Guardar nuevo registro</span>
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
	function modificarFormulario_C_5(idTabla){
		var ajax=funcionAjax();
		bandera=0;
		_('idTabla').value=idTabla;

	/* VALIDACIONES */
		if (idTabla==''){bandera=1; return false;}
	/* VALIDACIONES */
	
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
		if (bandera==1){alert('proporcione el Identificador ');return false;}
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
	
	
		ajax.open('POST', 'lib/php/CRUD_C_5.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_C_5= JSON.parse(ajax.responseText);
															_('mensajesRetorno').innerHTML=ajax.responseText;
															
															_('seccion_valor_original').value=respuesta_C_5.seccion;
															_('serie_valor_original').value=respuesta_C_5.serie;
															_('subserie_valor_original').value=respuesta_C_5.subserie;
															_('tipoMaterial_valor_original').value=respuesta_C_5.tipoMaterial;
															_('titulo_valor_original').value=respuesta_C_5.titulo;
															_('periodo_valor_original').value=respuesta_C_5.periodo;
															_('ano_valor_original').value=respuesta_C_5.ano;
															_('ubicacion_comentarios_valor_original').value=respuesta_C_5.ubicacion_comentarios;
									}
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send('idTabla= '+ idTabla+'&accion=BF2M');
	}//FIN de la funcion modificarFormulario_
	/*LEER*/
	
	
	/*ELIMINAR LINEA SELECCIONADA*/	
	function eliminarLinea_C_5(){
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
	
	
		ajax.open('POST', 'lib/php/CRUD_C_5.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_C_5= JSON.parse(ajax.responseText);
															
															if (respuesta_C_5.RESPUESTA=='BORRADO_EXITOSO'){alert('La línea se ha elimando de manera exitosa');location.reload();}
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
	function guardarModificarFormulario_C_5(){
		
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
	
	
		ajax.open('POST', 'lib/php/CRUD_C_5.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															//alert(ajax.responseText);
															respuesta_C_5= JSON.parse(ajax.responseText);
															if (respuesta_C_5.RESPUESTA=='MODIFICACION_EXITOSA'){alert('Cambios realizados con éxito');location.reload();}
															else{alert('NO SE REALIZO EL CAMBIO');}
															_('mensajesRetorno').innerHTML=ajax.responseText;
		
										}
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send(
				'accion=xE2M'+
				'&idTabla='+idTabla + 
					'&seccion_nuevoValor='+_('seccion_valor_original').value+
					'&serie_nuevoValor='+_('serie_valor_original').value+
					'&subserie_nuevoValor='+_('subserie_valor_original').value+
					'&tipoMaterial_nuevoValor='+_('tipoMaterial_valor_original').value+
					'&titulo_nuevoValor='+_('titulo_valor_original').value+
					'&periodo_nuevoValor='+_('periodo_valor_original').value+
					'&ano_nuevoValor='+_('ano_valor_original').value+
					'&ubicacion_comentarios_nuevoValor='+_('ubicacion_comentarios_valor_original').value
		);
	}
/* FIN de la funcion guardarModificarFormulario_ */

	
/* NUEVA LA LINEA  */
	function validarFormularioNuevaLinea_C_5(){
	var ajax=funcionAjax();
	bandera=0;

	/* OBJETOS */ 
		
 seccion= _('seccion_nuevaLinea').value;
 serie= _('serie_nuevaLinea').value;
 subserie= _('subserie_nuevaLinea').value;
 tipoMaterial= _('tipoMaterial_nuevaLinea').value;
 titulo= _('titulo_nuevaLinea').value;
 periodo= _('periodo_nuevaLinea').value;
 ano= _('ano_nuevaLinea').value;
 ubicacion_comentarios= _('ubicacion_comentarios_nuevaLinea').value;
	/* OBJETOS */ 
			
	/* VALIDACIONES */
		
 if (seccion==''){cambiarClase('seccion_nuevaLinea','color2  form-control');alert('seccion_nuevaLinea');bandera=1; return false;}
 if (serie==''){cambiarClase('serie_nuevaLinea','color2  form-control');alert('serie_nuevaLinea');bandera=1; return false;}
 if (subserie==''){cambiarClase('subserie_nuevaLinea','color2  form-control');alert('subserie_nuevaLinea');bandera=1; return false;}
 if (tipoMaterial==''){cambiarClase('tipoMaterial_nuevaLinea','color2  form-control');alert('tipoMaterial_nuevaLinea');bandera=1; return false;}
 if (titulo==''){cambiarClase('titulo_nuevaLinea','color2  form-control');alert('titulo_nuevaLinea');bandera=1; return false;}
 if (periodo==''){cambiarClase('periodo_nuevaLinea','color2  form-control');alert('periodo_nuevaLinea');bandera=1; return false;}
 if (ano==''){cambiarClase('ano_nuevaLinea','color2  form-control');alert('ano_nuevaLinea');bandera=1; return false;}
 if (ubicacion_comentarios==''){cambiarClase('ubicacion_comentarios_nuevaLinea','color2  form-control');alert('ubicacion_comentarios_nuevaLinea');bandera=1; return false;}
	/* VALIDACIONES */

	/*Verifica si algun campo de captura se encuentra vacio*/					
		if (bandera==1){alert('campos incompletos');return false;}
	/*Verifica si algun campo de captura se encuentra vacio*/					
	
		ajax.open('POST', 'lib/php/C_5Mysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_C_5= JSON.parse(ajax.responseText);
															if (respuesta_C_5.RESPUESTA=='REGISTRO_EXITOSO'){alert('El registro se realizo con éxito');location.reload();}
															_('mensajesRetorno').innerHTML=ajax.responseText;
									}	
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send(
					
 'seccion= '+ seccion +
 '&serie= '+ serie +
 '&subserie= '+ subserie +
 '&tipoMaterial= '+ tipoMaterial +
 '&titulo= '+ titulo +
 '&periodo= '+ periodo +
 '&ano= '+ ano +
 '&ubicacion_comentarios= '+ ubicacion_comentarios +'&accion=CF2M'
				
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
							<label for='seccion_nuevaLinea'>seccion</label>
							<input type='text' id='seccion_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='serie_nuevaLinea'>serie</label>
							<input type='text' id='serie_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='subserie_nuevaLinea'>subserie</label>
							<input type='text' id='subserie_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='tipoMaterial_nuevaLinea'>tipoMaterial</label>
							<input type='text' id='tipoMaterial_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='titulo_nuevaLinea'>titulo</label>
							<input type='text' id='titulo_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='periodo_nuevaLinea'>periodo</label>
							<input type='text' id='periodo_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='ano_nuevaLinea'>ano</label>
							<input type='text' id='ano_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='ubicacion_comentarios_nuevaLinea'>ubicacion_comentarios</label>
							<input type='text' id='ubicacion_comentarios_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
					
					<div class='feature'>
						<div class='span7' style='text-align:left;' >
								<fieldset style='margin-top:50px; padding-right:30px;'>
									<span class='comoLink botonSubmit' onClick='validarFormularioNuevaLinea_C_5();'>Guardar nuevo registro</span>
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
$nombreTabla="C_5";
$comando = "SELECT id,seccion,serie,subserie,tipoMaterial,titulo,periodo,ano,ubicacion_comentarios FROM $nombreTabla";
$consulta = mysqli_query($conexionMySQL,$comando) or die(mysqli_error($conexionMySQL));
$totalLineas = mysqli_num_rows($consulta);


if ($totalLineas> 0) {
		
print<<<eof

	<!-- SCRIPT LINEA EDITABLE -->
	<script>
	/*LEER VALORES GUARDADOS PREVIAMENTE*/	
	function modificarFormulario_C_5(idTabla){
		var ajax=funcionAjax();
		bandera=0;
		_('idTabla').value=idTabla;

	/* VALIDACIONES */
		if (idTabla==''){bandera=1; return false;}
	/* VALIDACIONES */
	
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
		if (bandera==1){alert('proporcione el Identificador ');return false;}
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
	
	
		ajax.open('POST', 'lib/php/CRUD_C_5.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_C_5= JSON.parse(ajax.responseText);
															_('mensajesRetorno').innerHTML=ajax.responseText;
															
															_('seccion_valor_original').value=respuesta_C_5.seccion;
															_('serie_valor_original').value=respuesta_C_5.serie;
															_('subserie_valor_original').value=respuesta_C_5.subserie;
															_('tipoMaterial_valor_original').value=respuesta_C_5.tipoMaterial;
															_('titulo_valor_original').value=respuesta_C_5.titulo;
															_('periodo_valor_original').value=respuesta_C_5.periodo;
															_('ano_valor_original').value=respuesta_C_5.ano;
															_('ubicacion_comentarios_valor_original').value=respuesta_C_5.ubicacion_comentarios;
									}
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send('idTabla= '+ idTabla+'&accion=BF2M');
	}//FIN de la funcion modificarFormulario_
	/*LEER*/
	
	
	/*ELIMINAR LINEA SELECCIONADA*/	
	function eliminarLinea_C_5(){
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
	
	
		ajax.open('POST', 'lib/php/CRUD_C_5.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_C_5= JSON.parse(ajax.responseText);
															
															if (respuesta_C_5.RESPUESTA=='BORRADO_EXITOSO'){alert('La línea se ha elimando de manera exitosa');location.reload();}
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
	function guardarModificarFormulario_C_5(){
		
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
	
	
		ajax.open('POST', 'lib/php/CRUD_C_5.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															//alert(ajax.responseText);
															respuesta_C_5= JSON.parse(ajax.responseText);
															if (respuesta_C_5.RESPUESTA=='MODIFICACION_EXITOSA'){alert('Cambios realizados con éxito');location.reload();}
															else{alert('NO SE REALIZO EL CAMBIO');}
															_('mensajesRetorno').innerHTML=ajax.responseText;
		
										}
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send(
				'accion=xE2M'+
				'&idTabla='+idTabla + 
					'&seccion_nuevoValor='+_('seccion_valor_original').value+
					'&serie_nuevoValor='+_('serie_valor_original').value+
					'&subserie_nuevoValor='+_('subserie_valor_original').value+
					'&tipoMaterial_nuevoValor='+_('tipoMaterial_valor_original').value+
					'&titulo_nuevoValor='+_('titulo_valor_original').value+
					'&periodo_nuevoValor='+_('periodo_valor_original').value+
					'&ano_nuevoValor='+_('ano_valor_original').value+
					'&ubicacion_comentarios_nuevoValor='+_('ubicacion_comentarios_valor_original').value
		);
	}
/* FIN de la funcion guardarModificarFormulario_ */

	
/* NUEVA LA LINEA  */
	function validarFormularioNuevaLinea_C_5(){
	var ajax=funcionAjax();
	bandera=0;

	/* OBJETOS */ 
		
 seccion= _('seccion_nuevaLinea').value;
 serie= _('serie_nuevaLinea').value;
 subserie= _('subserie_nuevaLinea').value;
 tipoMaterial= _('tipoMaterial_nuevaLinea').value;
 titulo= _('titulo_nuevaLinea').value;
 periodo= _('periodo_nuevaLinea').value;
 ano= _('ano_nuevaLinea').value;
 ubicacion_comentarios= _('ubicacion_comentarios_nuevaLinea').value;
	/* OBJETOS */ 
			
	/* VALIDACIONES */
		
 if (seccion==''){cambiarClase('seccion_nuevaLinea','color2  form-control');alert('seccion_nuevaLinea');bandera=1; return false;}
 if (serie==''){cambiarClase('serie_nuevaLinea','color2  form-control');alert('serie_nuevaLinea');bandera=1; return false;}
 if (subserie==''){cambiarClase('subserie_nuevaLinea','color2  form-control');alert('subserie_nuevaLinea');bandera=1; return false;}
 if (tipoMaterial==''){cambiarClase('tipoMaterial_nuevaLinea','color2  form-control');alert('tipoMaterial_nuevaLinea');bandera=1; return false;}
 if (titulo==''){cambiarClase('titulo_nuevaLinea','color2  form-control');alert('titulo_nuevaLinea');bandera=1; return false;}
 if (periodo==''){cambiarClase('periodo_nuevaLinea','color2  form-control');alert('periodo_nuevaLinea');bandera=1; return false;}
 if (ano==''){cambiarClase('ano_nuevaLinea','color2  form-control');alert('ano_nuevaLinea');bandera=1; return false;}
 if (ubicacion_comentarios==''){cambiarClase('ubicacion_comentarios_nuevaLinea','color2  form-control');alert('ubicacion_comentarios_nuevaLinea');bandera=1; return false;}
	/* VALIDACIONES */

	/*Verifica si algun campo de captura se encuentra vacio*/					
		if (bandera==1){alert('campos incompletos');return false;}
	/*Verifica si algun campo de captura se encuentra vacio*/					
	
		ajax.open('POST', 'lib/php/C_5Mysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_C_5= JSON.parse(ajax.responseText);
															if (respuesta_C_5.RESPUESTA=='REGISTRO_EXITOSO'){alert('El registro se realizo con éxito');location.reload();}
															_('mensajesRetorno').innerHTML=ajax.responseText;
									}	
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send(
					
 'seccion= '+ seccion +
 '&serie= '+ serie +
 '&subserie= '+ subserie +
 '&tipoMaterial= '+ tipoMaterial +
 '&titulo= '+ titulo +
 '&periodo= '+ periodo +
 '&ano= '+ ano +
 '&ubicacion_comentarios= '+ ubicacion_comentarios +'&accion=CF2M'
				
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
			<h1>SUBSERIE 5 (Informes de Presidentes de la República)</h1>
			<legend class='legends'>DESCRIPCIÓN</legend>
			<div class="comoLinkAlternativo" on="tap:formulario_nuevaLinea.toggle" style='padding:10px;width:150px;' ><span class ='icon icon-plus-circle '></span></div>
		</center>
	</div>
	
	 	<div class=' table-responsive'><table class='table content content-width'><tr><th style='background-color:#353535; color:#ffffff;padding:12pt;'></th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>seccion</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>serie</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>subserie</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>tipoMaterial</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>titulo</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>periodo</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>ano</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>ubicacion_comentarios</th></tr>
eof;
		
	$i=0;
	$color=0;
					
	while ($columnas = mysqli_fetch_assoc($consulta)) {
			$i++;
			
		$idTabla=$columnas['id'];
		$idTabla=codificarV4($idTabla);
	$seccion=$columnas["seccion"];
$serie=$columnas["serie"];
$subserie=$columnas["subserie"];
$tipoMaterial=$columnas["tipoMaterial"];
$titulo=$columnas["titulo"];
$periodo=$columnas["periodo"];
$ano=$columnas["ano"];
$ubicacion_comentarios=$columnas["ubicacion_comentarios"];

			echo"<tr class='divs'><td>$i <span class='icon icon-lapiz comoLink' onclick=\"modificarFormulario_C_5('$idTabla')\" on='tap:formulario.toggle' ></span></td><td  align='center'>$seccion</td><td  align='center'>$serie</td><td  align='center'>$subserie</td><td  align='center'>$tipoMaterial</td><td  align='center'>$titulo</td><td  align='center'>$periodo</td><td  align='center'>$ano</td><td  align='center'>$ubicacion_comentarios</td><tr>";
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
					<legend class='legends'><span class='icon icon-lapiz'></span> Datos a modificar  <div onclick='eliminarLinea_C_5();' align='right' class='comoLinkAlternativo' style=' width:40px; ' ><span class='icon icon-cross-circle '></span></div></legend>
						<input type='text' id='idTabla'>
						<div class='features'>
							
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='seccion_valor_original'>seccion</label>
				<input type='text' id='seccion_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='serie_valor_original'>serie</label>
				<input type='text' id='serie_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='subserie_valor_original'>subserie</label>
				<input type='text' id='subserie_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='tipoMaterial_valor_original'>tipoMaterial</label>
				<input type='text' id='tipoMaterial_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='titulo_valor_original'>titulo</label>
				<input type='text' id='titulo_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='periodo_valor_original'>periodo</label>
				<input type='text' id='periodo_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='ano_valor_original'>ano</label>
				<input type='text' id='ano_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='ubicacion_comentarios_valor_original'>ubicacion_comentarios</label>
				<input type='text' id='ubicacion_comentarios_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
							
							
							<div class='feature'>
								<div class='span7' style='text-align:left;' >
									<fieldset style='margin-top:50px; padding-right:30px;'>
										<span class='comoLink botonSubmit' onClick='guardarModificarFormulario_C_5();'>Guardar cambios</span>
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
							<label for='seccion_nuevaLinea'>seccion</label>
							<input type='text' id='seccion_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='serie_nuevaLinea'>serie</label>
							<input type='text' id='serie_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='subserie_nuevaLinea'>subserie</label>
							<input type='text' id='subserie_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='tipoMaterial_nuevaLinea'>tipoMaterial</label>
							<input type='text' id='tipoMaterial_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='titulo_nuevaLinea'>titulo</label>
							<input type='text' id='titulo_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='periodo_nuevaLinea'>periodo</label>
							<input type='text' id='periodo_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='ano_nuevaLinea'>ano</label>
							<input type='text' id='ano_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='ubicacion_comentarios_nuevaLinea'>ubicacion_comentarios</label>
							<input type='text' id='ubicacion_comentarios_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
					
					<div class='feature'>
						<div class='span7' style='text-align:left;' >
								<fieldset style='margin-top:50px; padding-right:30px;'>
									<span class='comoLink botonSubmit' onClick='validarFormularioNuevaLinea_C_5();'>Guardar nuevo registro</span>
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
	function modificarFormulario_C_5(idTabla){
		var ajax=funcionAjax();
		bandera=0;
		_('idTabla').value=idTabla;

	/* VALIDACIONES */
		if (idTabla==''){bandera=1; return false;}
	/* VALIDACIONES */
	
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
		if (bandera==1){alert('proporcione el Identificador ');return false;}
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
	
	
		ajax.open('POST', 'lib/php/CRUD_C_5.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_C_5= JSON.parse(ajax.responseText);
															_('mensajesRetorno').innerHTML=ajax.responseText;
															
															_('seccion_valor_original').value=respuesta_C_5.seccion;
															_('serie_valor_original').value=respuesta_C_5.serie;
															_('subserie_valor_original').value=respuesta_C_5.subserie;
															_('tipoMaterial_valor_original').value=respuesta_C_5.tipoMaterial;
															_('titulo_valor_original').value=respuesta_C_5.titulo;
															_('periodo_valor_original').value=respuesta_C_5.periodo;
															_('ano_valor_original').value=respuesta_C_5.ano;
															_('ubicacion_comentarios_valor_original').value=respuesta_C_5.ubicacion_comentarios;
									}
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send('idTabla= '+ idTabla+'&accion=BF2M');
	}//FIN de la funcion modificarFormulario_
	/*LEER*/
	
	
	/*ELIMINAR LINEA SELECCIONADA*/	
	function eliminarLinea_C_5(){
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
	
	
		ajax.open('POST', 'lib/php/CRUD_C_5.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_C_5= JSON.parse(ajax.responseText);
															
															if (respuesta_C_5.RESPUESTA=='BORRADO_EXITOSO'){alert('La línea se ha elimando de manera exitosa');location.reload();}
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
	function guardarModificarFormulario_C_5(){
		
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
	
	
		ajax.open('POST', 'lib/php/CRUD_C_5.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															//alert(ajax.responseText);
															respuesta_C_5= JSON.parse(ajax.responseText);
															if (respuesta_C_5.RESPUESTA=='MODIFICACION_EXITOSA'){alert('Cambios realizados con éxito');location.reload();}
															else{alert('NO SE REALIZO EL CAMBIO');}
															_('mensajesRetorno').innerHTML=ajax.responseText;
		
										}
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send(
				'accion=xE2M'+
				'&idTabla='+idTabla + 
					'&seccion_nuevoValor='+_('seccion_valor_original').value+
					'&serie_nuevoValor='+_('serie_valor_original').value+
					'&subserie_nuevoValor='+_('subserie_valor_original').value+
					'&tipoMaterial_nuevoValor='+_('tipoMaterial_valor_original').value+
					'&titulo_nuevoValor='+_('titulo_valor_original').value+
					'&periodo_nuevoValor='+_('periodo_valor_original').value+
					'&ano_nuevoValor='+_('ano_valor_original').value+
					'&ubicacion_comentarios_nuevoValor='+_('ubicacion_comentarios_valor_original').value
		);
	}
/* FIN de la funcion guardarModificarFormulario_ */

	
/* NUEVA LA LINEA  */
	function validarFormularioNuevaLinea_C_5(){
	var ajax=funcionAjax();
	bandera=0;

	/* OBJETOS */ 
		
 seccion= _('seccion_nuevaLinea').value;
 serie= _('serie_nuevaLinea').value;
 subserie= _('subserie_nuevaLinea').value;
 tipoMaterial= _('tipoMaterial_nuevaLinea').value;
 titulo= _('titulo_nuevaLinea').value;
 periodo= _('periodo_nuevaLinea').value;
 ano= _('ano_nuevaLinea').value;
 ubicacion_comentarios= _('ubicacion_comentarios_nuevaLinea').value;
	/* OBJETOS */ 
			
	/* VALIDACIONES */
		
 if (seccion==''){cambiarClase('seccion_nuevaLinea','color2  form-control');alert('seccion_nuevaLinea');bandera=1; return false;}
 if (serie==''){cambiarClase('serie_nuevaLinea','color2  form-control');alert('serie_nuevaLinea');bandera=1; return false;}
 if (subserie==''){cambiarClase('subserie_nuevaLinea','color2  form-control');alert('subserie_nuevaLinea');bandera=1; return false;}
 if (tipoMaterial==''){cambiarClase('tipoMaterial_nuevaLinea','color2  form-control');alert('tipoMaterial_nuevaLinea');bandera=1; return false;}
 if (titulo==''){cambiarClase('titulo_nuevaLinea','color2  form-control');alert('titulo_nuevaLinea');bandera=1; return false;}
 if (periodo==''){cambiarClase('periodo_nuevaLinea','color2  form-control');alert('periodo_nuevaLinea');bandera=1; return false;}
 if (ano==''){cambiarClase('ano_nuevaLinea','color2  form-control');alert('ano_nuevaLinea');bandera=1; return false;}
 if (ubicacion_comentarios==''){cambiarClase('ubicacion_comentarios_nuevaLinea','color2  form-control');alert('ubicacion_comentarios_nuevaLinea');bandera=1; return false;}
	/* VALIDACIONES */

	/*Verifica si algun campo de captura se encuentra vacio*/					
		if (bandera==1){alert('campos incompletos');return false;}
	/*Verifica si algun campo de captura se encuentra vacio*/					
	
		ajax.open('POST', 'lib/php/C_5Mysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_C_5= JSON.parse(ajax.responseText);
															if (respuesta_C_5.RESPUESTA=='REGISTRO_EXITOSO'){alert('El registro se realizo con éxito');location.reload();}
															_('mensajesRetorno').innerHTML=ajax.responseText;
									}	
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send(
					
 'seccion= '+ seccion +
 '&serie= '+ serie +
 '&subserie= '+ subserie +
 '&tipoMaterial= '+ tipoMaterial +
 '&titulo= '+ titulo +
 '&periodo= '+ periodo +
 '&ano= '+ ano +
 '&ubicacion_comentarios= '+ ubicacion_comentarios +'&accion=CF2M'
				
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
							<label for='seccion_nuevaLinea'>seccion</label>
							<input type='text' id='seccion_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='serie_nuevaLinea'>serie</label>
							<input type='text' id='serie_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='subserie_nuevaLinea'>subserie</label>
							<input type='text' id='subserie_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='tipoMaterial_nuevaLinea'>tipoMaterial</label>
							<input type='text' id='tipoMaterial_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='titulo_nuevaLinea'>titulo</label>
							<input type='text' id='titulo_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='periodo_nuevaLinea'>periodo</label>
							<input type='text' id='periodo_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='ano_nuevaLinea'>ano</label>
							<input type='text' id='ano_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='ubicacion_comentarios_nuevaLinea'>ubicacion_comentarios</label>
							<input type='text' id='ubicacion_comentarios_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
					
					<div class='feature'>
						<div class='span7' style='text-align:left;' >
								<fieldset style='margin-top:50px; padding-right:30px;'>
									<span class='comoLink botonSubmit' onClick='validarFormularioNuevaLinea_C_5();'>Guardar nuevo registro</span>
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
$nombreTabla="C_5";
$comando = "SELECT id,seccion,serie,subserie,tipoMaterial,titulo,periodo,ano,ubicacion_comentarios,estatus FROM $nombreTabla";
$consulta = mysqli_query($conexionMySQL,$comando) or die(mysqli_error($conexionMySQL));
$totalLineas = mysqli_num_rows($consulta);


if ($totalLineas> 0) {
		
print<<<eof

	<!-- SCRIPT LINEA EDITABLE -->
	<script>
	/*LEER VALORES GUARDADOS PREVIAMENTE*/	
	function modificarFormulario_C_5(idTabla){
		var ajax=funcionAjax();
		bandera=0;
		_('idTabla').value=idTabla;

	/* VALIDACIONES */
		if (idTabla==''){bandera=1; return false;}
	/* VALIDACIONES */
	
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
		if (bandera==1){alert('proporcione el Identificador ');return false;}
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
	
	
		ajax.open('POST', 'lib/php/CRUD_C_5.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_C_5= JSON.parse(ajax.responseText);
															_('mensajesRetorno').innerHTML=ajax.responseText;
															
															_('seccion_valor_original').value=respuesta_C_5.seccion;
															_('serie_valor_original').value=respuesta_C_5.serie;
															_('subserie_valor_original').value=respuesta_C_5.subserie;
															_('tipoMaterial_valor_original').value=respuesta_C_5.tipoMaterial;
															_('titulo_valor_original').value=respuesta_C_5.titulo;
															_('periodo_valor_original').value=respuesta_C_5.periodo;
															_('ano_valor_original').value=respuesta_C_5.ano;
															_('ubicacion_comentarios_valor_original').value=respuesta_C_5.ubicacion_comentarios;
															_('estatus_valor_original').value=respuesta_C_5.estatus;
									}
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send('idTabla= '+ idTabla+'&accion=BF2M');
	}//FIN de la funcion modificarFormulario_
	/*LEER*/
	
	
	/*ELIMINAR LINEA SELECCIONADA*/	
	function eliminarLinea_C_5(){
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
	
	
		ajax.open('POST', 'lib/php/CRUD_C_5.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_C_5= JSON.parse(ajax.responseText);
															
															if (respuesta_C_5.RESPUESTA=='BORRADO_EXITOSO'){alert('La línea se ha elimando de manera exitosa');location.reload();}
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
	function guardarModificarFormulario_C_5(){
		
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
	
	
		ajax.open('POST', 'lib/php/CRUD_C_5.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															//alert(ajax.responseText);
															respuesta_C_5= JSON.parse(ajax.responseText);
															if (respuesta_C_5.RESPUESTA=='MODIFICACION_EXITOSA'){alert('Cambios realizados con éxito');location.reload();}
															else{alert('NO SE REALIZO EL CAMBIO');}
															_('mensajesRetorno').innerHTML=ajax.responseText;
		
										}
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send(
				'accion=xE2M'+
				'&idTabla='+idTabla + 
					'&seccion_nuevoValor='+_('seccion_valor_original').value+
					'&serie_nuevoValor='+_('serie_valor_original').value+
					'&subserie_nuevoValor='+_('subserie_valor_original').value+
					'&tipoMaterial_nuevoValor='+_('tipoMaterial_valor_original').value+
					'&titulo_nuevoValor='+_('titulo_valor_original').value+
					'&periodo_nuevoValor='+_('periodo_valor_original').value+
					'&ano_nuevoValor='+_('ano_valor_original').value+
					'&ubicacion_comentarios_nuevoValor='+_('ubicacion_comentarios_valor_original').value+
					'&estatus_nuevoValor='+_('estatus_valor_original').value
		);
	}
/* FIN de la funcion guardarModificarFormulario_ */

	
/* NUEVA LA LINEA  */
	function validarFormularioNuevaLinea_C_5(){
	var ajax=funcionAjax();
	bandera=0;

	/* OBJETOS */ 
		
 seccion= _('seccion_nuevaLinea').value;
 serie= _('serie_nuevaLinea').value;
 subserie= _('subserie_nuevaLinea').value;
 tipoMaterial= _('tipoMaterial_nuevaLinea').value;
 titulo= _('titulo_nuevaLinea').value;
 periodo= _('periodo_nuevaLinea').value;
 ano= _('ano_nuevaLinea').value;
 ubicacion_comentarios= _('ubicacion_comentarios_nuevaLinea').value;
 estatus= _('estatus_nuevaLinea').value;
	/* OBJETOS */ 
			
	/* VALIDACIONES */
		
 if (seccion==''){cambiarClase('seccion_nuevaLinea','color2  form-control');alert('seccion_nuevaLinea');bandera=1; return false;}
 if (serie==''){cambiarClase('serie_nuevaLinea','color2  form-control');alert('serie_nuevaLinea');bandera=1; return false;}
 if (subserie==''){cambiarClase('subserie_nuevaLinea','color2  form-control');alert('subserie_nuevaLinea');bandera=1; return false;}
 if (tipoMaterial==''){cambiarClase('tipoMaterial_nuevaLinea','color2  form-control');alert('tipoMaterial_nuevaLinea');bandera=1; return false;}
 if (titulo==''){cambiarClase('titulo_nuevaLinea','color2  form-control');alert('titulo_nuevaLinea');bandera=1; return false;}
 if (periodo==''){cambiarClase('periodo_nuevaLinea','color2  form-control');alert('periodo_nuevaLinea');bandera=1; return false;}
 if (ano==''){cambiarClase('ano_nuevaLinea','color2  form-control');alert('ano_nuevaLinea');bandera=1; return false;}
 if (ubicacion_comentarios==''){cambiarClase('ubicacion_comentarios_nuevaLinea','color2  form-control');alert('ubicacion_comentarios_nuevaLinea');bandera=1; return false;}
 if (estatus==''){cambiarClase('estatus_nuevaLinea','color2  form-control');alert('estatus_nuevaLinea');bandera=1; return false;}
	/* VALIDACIONES */

	/*Verifica si algun campo de captura se encuentra vacio*/					
		if (bandera==1){alert('campos incompletos');return false;}
	/*Verifica si algun campo de captura se encuentra vacio*/					
	
		ajax.open('POST', 'lib/php/C_5Mysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_C_5= JSON.parse(ajax.responseText);
															if (respuesta_C_5.RESPUESTA=='REGISTRO_EXITOSO'){alert('El registro se realizo con éxito');location.reload();}
															_('mensajesRetorno').innerHTML=ajax.responseText;
									}	
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send(
					
 'seccion= '+ seccion +
 '&serie= '+ serie +
 '&subserie= '+ subserie +
 '&tipoMaterial= '+ tipoMaterial +
 '&titulo= '+ titulo +
 '&periodo= '+ periodo +
 '&ano= '+ ano +
 '&ubicacion_comentarios= '+ ubicacion_comentarios +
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
			<h1>SUBSERIE 5 (Informes de Presidentes de la República)</h1>
			<legend class='legends'>DESCRIPCIÓN</legend>
			<div class="comoLinkAlternativo" on="tap:formulario_nuevaLinea.toggle" style='padding:10px;width:150px;' ><span class ='icon icon-plus-circle '></span></div>
		</center>
	</div>
	
	 	<div class=' table-responsive'><table class='table content content-width'><tr><th style='background-color:#353535; color:#ffffff;padding:12pt;'></th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>seccion</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>serie</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>subserie</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>tipoMaterial</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>titulo</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>periodo</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>ano</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>ubicacion_comentarios</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>estatus</th></tr>
eof;
		
	$i=0;
	$color=0;
					
	while ($columnas = mysqli_fetch_assoc($consulta)) {
			$i++;
			
		$idTabla=$columnas['id'];
		$idTabla=codificarV4($idTabla);
	$seccion=$columnas["seccion"];
$serie=$columnas["serie"];
$subserie=$columnas["subserie"];
$tipoMaterial=$columnas["tipoMaterial"];
$titulo=$columnas["titulo"];
$periodo=$columnas["periodo"];
$ano=$columnas["ano"];
$ubicacion_comentarios=$columnas["ubicacion_comentarios"];
$estatus=$columnas["estatus"];

			echo"<tr class='divs'><td>$i <span class='icon icon-lapiz comoLink' onclick=\"modificarFormulario_C_5('$idTabla')\" on='tap:formulario.toggle' ></span></td><td  align='center'>$seccion</td><td  align='center'>$serie</td><td  align='center'>$subserie</td><td  align='center'>$tipoMaterial</td><td  align='center'>$titulo</td><td  align='center'>$periodo</td><td  align='center'>$ano</td><td  align='center'>$ubicacion_comentarios</td><td  align='center'>$estatus</td><tr>";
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
					<legend class='legends'><span class='icon icon-lapiz'></span> Datos a modificar  <div onclick='eliminarLinea_C_5();' align='right' class='comoLinkAlternativo' style=' width:40px; ' ><span class='icon icon-cross-circle '></span></div></legend>
						<input type='text' id='idTabla'>
						<div class='features'>
							
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='seccion_valor_original'>seccion</label>
				<input type='text' id='seccion_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='serie_valor_original'>serie</label>
				<input type='text' id='serie_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='subserie_valor_original'>subserie</label>
				<input type='text' id='subserie_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='tipoMaterial_valor_original'>tipoMaterial</label>
				<input type='text' id='tipoMaterial_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='titulo_valor_original'>titulo</label>
				<input type='text' id='titulo_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='periodo_valor_original'>periodo</label>
				<input type='text' id='periodo_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='ano_valor_original'>ano</label>
				<input type='text' id='ano_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='ubicacion_comentarios_valor_original'>ubicacion_comentarios</label>
				<input type='text' id='ubicacion_comentarios_valor_original' value='' class='form-control'> 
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
										<span class='comoLink botonSubmit' onClick='guardarModificarFormulario_C_5();'>Guardar cambios</span>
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
							<label for='seccion_nuevaLinea'>seccion</label>
							<input type='text' id='seccion_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='serie_nuevaLinea'>serie</label>
							<input type='text' id='serie_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='subserie_nuevaLinea'>subserie</label>
							<input type='text' id='subserie_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='tipoMaterial_nuevaLinea'>tipoMaterial</label>
							<input type='text' id='tipoMaterial_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='titulo_nuevaLinea'>titulo</label>
							<input type='text' id='titulo_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='periodo_nuevaLinea'>periodo</label>
							<input type='text' id='periodo_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='ano_nuevaLinea'>ano</label>
							<input type='text' id='ano_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='ubicacion_comentarios_nuevaLinea'>ubicacion_comentarios</label>
							<input type='text' id='ubicacion_comentarios_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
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
									<span class='comoLink botonSubmit' onClick='validarFormularioNuevaLinea_C_5();'>Guardar nuevo registro</span>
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
	function modificarFormulario_C_5(idTabla){
		var ajax=funcionAjax();
		bandera=0;
		_('idTabla').value=idTabla;

	/* VALIDACIONES */
		if (idTabla==''){bandera=1; return false;}
	/* VALIDACIONES */
	
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
		if (bandera==1){alert('proporcione el Identificador ');return false;}
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
	
	
		ajax.open('POST', 'lib/php/CRUD_C_5.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_C_5= JSON.parse(ajax.responseText);
															_('mensajesRetorno').innerHTML=ajax.responseText;
															
															_('seccion_valor_original').value=respuesta_C_5.seccion;
															_('serie_valor_original').value=respuesta_C_5.serie;
															_('subserie_valor_original').value=respuesta_C_5.subserie;
															_('tipoMaterial_valor_original').value=respuesta_C_5.tipoMaterial;
															_('titulo_valor_original').value=respuesta_C_5.titulo;
															_('periodo_valor_original').value=respuesta_C_5.periodo;
															_('ano_valor_original').value=respuesta_C_5.ano;
															_('ubicacion_comentarios_valor_original').value=respuesta_C_5.ubicacion_comentarios;
															_('estatus_valor_original').value=respuesta_C_5.estatus;
									}
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send('idTabla= '+ idTabla+'&accion=BF2M');
	}//FIN de la funcion modificarFormulario_
	/*LEER*/
	
	
	/*ELIMINAR LINEA SELECCIONADA*/	
	function eliminarLinea_C_5(){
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
	
	
		ajax.open('POST', 'lib/php/CRUD_C_5.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_C_5= JSON.parse(ajax.responseText);
															
															if (respuesta_C_5.RESPUESTA=='BORRADO_EXITOSO'){alert('La línea se ha elimando de manera exitosa');location.reload();}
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
	function guardarModificarFormulario_C_5(){
		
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
	
	
		ajax.open('POST', 'lib/php/CRUD_C_5.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															//alert(ajax.responseText);
															respuesta_C_5= JSON.parse(ajax.responseText);
															if (respuesta_C_5.RESPUESTA=='MODIFICACION_EXITOSA'){alert('Cambios realizados con éxito');location.reload();}
															else{alert('NO SE REALIZO EL CAMBIO');}
															_('mensajesRetorno').innerHTML=ajax.responseText;
		
										}
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send(
				'accion=xE2M'+
				'&idTabla='+idTabla + 
					'&seccion_nuevoValor='+_('seccion_valor_original').value+
					'&serie_nuevoValor='+_('serie_valor_original').value+
					'&subserie_nuevoValor='+_('subserie_valor_original').value+
					'&tipoMaterial_nuevoValor='+_('tipoMaterial_valor_original').value+
					'&titulo_nuevoValor='+_('titulo_valor_original').value+
					'&periodo_nuevoValor='+_('periodo_valor_original').value+
					'&ano_nuevoValor='+_('ano_valor_original').value+
					'&ubicacion_comentarios_nuevoValor='+_('ubicacion_comentarios_valor_original').value+
					'&estatus_nuevoValor='+_('estatus_valor_original').value
		);
	}
/* FIN de la funcion guardarModificarFormulario_ */

	
/* NUEVA LA LINEA  */
	function validarFormularioNuevaLinea_C_5(){
	var ajax=funcionAjax();
	bandera=0;

	/* OBJETOS */ 
		
 seccion= _('seccion_nuevaLinea').value;
 serie= _('serie_nuevaLinea').value;
 subserie= _('subserie_nuevaLinea').value;
 tipoMaterial= _('tipoMaterial_nuevaLinea').value;
 titulo= _('titulo_nuevaLinea').value;
 periodo= _('periodo_nuevaLinea').value;
 ano= _('ano_nuevaLinea').value;
 ubicacion_comentarios= _('ubicacion_comentarios_nuevaLinea').value;
 estatus= _('estatus_nuevaLinea').value;
	/* OBJETOS */ 
			
	/* VALIDACIONES */
		
 if (seccion==''){cambiarClase('seccion_nuevaLinea','color2  form-control');alert('seccion_nuevaLinea');bandera=1; return false;}
 if (serie==''){cambiarClase('serie_nuevaLinea','color2  form-control');alert('serie_nuevaLinea');bandera=1; return false;}
 if (subserie==''){cambiarClase('subserie_nuevaLinea','color2  form-control');alert('subserie_nuevaLinea');bandera=1; return false;}
 if (tipoMaterial==''){cambiarClase('tipoMaterial_nuevaLinea','color2  form-control');alert('tipoMaterial_nuevaLinea');bandera=1; return false;}
 if (titulo==''){cambiarClase('titulo_nuevaLinea','color2  form-control');alert('titulo_nuevaLinea');bandera=1; return false;}
 if (periodo==''){cambiarClase('periodo_nuevaLinea','color2  form-control');alert('periodo_nuevaLinea');bandera=1; return false;}
 if (ano==''){cambiarClase('ano_nuevaLinea','color2  form-control');alert('ano_nuevaLinea');bandera=1; return false;}
 if (ubicacion_comentarios==''){cambiarClase('ubicacion_comentarios_nuevaLinea','color2  form-control');alert('ubicacion_comentarios_nuevaLinea');bandera=1; return false;}
 if (estatus==''){cambiarClase('estatus_nuevaLinea','color2  form-control');alert('estatus_nuevaLinea');bandera=1; return false;}
	/* VALIDACIONES */

	/*Verifica si algun campo de captura se encuentra vacio*/					
		if (bandera==1){alert('campos incompletos');return false;}
	/*Verifica si algun campo de captura se encuentra vacio*/					
	
		ajax.open('POST', 'lib/php/C_5Mysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_C_5= JSON.parse(ajax.responseText);
															if (respuesta_C_5.RESPUESTA=='REGISTRO_EXITOSO'){alert('El registro se realizo con éxito');location.reload();}
															_('mensajesRetorno').innerHTML=ajax.responseText;
									}	
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send(
					
 'seccion= '+ seccion +
 '&serie= '+ serie +
 '&subserie= '+ subserie +
 '&tipoMaterial= '+ tipoMaterial +
 '&titulo= '+ titulo +
 '&periodo= '+ periodo +
 '&ano= '+ ano +
 '&ubicacion_comentarios= '+ ubicacion_comentarios +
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
							<label for='seccion_nuevaLinea'>seccion</label>
							<input type='text' id='seccion_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='serie_nuevaLinea'>serie</label>
							<input type='text' id='serie_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='subserie_nuevaLinea'>subserie</label>
							<input type='text' id='subserie_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='tipoMaterial_nuevaLinea'>tipoMaterial</label>
							<input type='text' id='tipoMaterial_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='titulo_nuevaLinea'>titulo</label>
							<input type='text' id='titulo_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='periodo_nuevaLinea'>periodo</label>
							<input type='text' id='periodo_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='ano_nuevaLinea'>ano</label>
							<input type='text' id='ano_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='ubicacion_comentarios_nuevaLinea'>ubicacion_comentarios</label>
							<input type='text' id='ubicacion_comentarios_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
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
									<span class='comoLink botonSubmit' onClick='validarFormularioNuevaLinea_C_5();'>Guardar nuevo registro</span>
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
