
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
$nombreTabla="carrera-2024";
$comando = "SELECT id,nombre,edad,curp,sexo,email,distancia,discapacidad,fecha FROM $nombreTabla";
$consulta = mysqli_query($conexionMySQL,$comando) or die(mysqli_error($conexionMySQL));
$totalLineas = mysqli_num_rows($consulta);


if ($totalLineas> 0) {
		
print<<<eof

	<!-- SCRIPT LINEA EDITABLE -->
	<script>
	/*LEER VALORES GUARDADOS PREVIAMENTE*/	
	function modificarFormulario_formularioUsuarios(idTabla){
		var ajax=funcionAjax();
		bandera=0;
		_('idTabla').value=idTabla;

	/* VALIDACIONES */
		if (idTabla==''){bandera=1; return false;}
	/* VALIDACIONES */
	
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
		if (bandera==1){alert('proporcione el Identificador ');return false;}
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
	
	
		ajax.open('POST', 'lib/php/formularioUsuariosMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_formularioUsuarios= JSON.parse(ajax.responseText);
															_('mensajesRetorno').innerHTML=ajax.responseText;
															
															_('nombre_valor_original').value=respuesta_formularioUsuarios.nombre;
															_('edad_valor_original').value=respuesta_formularioUsuarios.edad;
															_('curp_valor_original').value=respuesta_formularioUsuarios.curp;
															_('sexo_valor_original').value=respuesta_formularioUsuarios.sexo;
															_('email_valor_original').value=respuesta_formularioUsuarios.email;
															_('distancia_valor_original').value=respuesta_formularioUsuarios.distancia;
															_('discapacidad_valor_original').value=respuesta_formularioUsuarios.discapacidad;
															_('fecha_valor_original').value=respuesta_formularioUsuarios.fecha;
									}
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send('idTabla= '+ idTabla+'&accion=BF2M');
	}//FIN de la funcion modificarFormulario_
	/*LEER*/
	
	
	/*ELIMINAR LINEA SELECCIONADA*/	
	function eliminarLinea_formularioUsuarios(){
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
	
	
		ajax.open('POST', 'lib/php/formularioUsuariosMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_formularioUsuarios= JSON.parse(ajax.responseText);
															
															if (respuesta_formularioUsuarios.RESPUESTA=='BORRADO_EXITOSO'){alert('La línea se ha elimando de manera exitosa');location.reload();}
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
	function guardarModificarFormulario_formularioUsuarios(){
		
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
	
	
		ajax.open('POST', 'lib/php/formularioUsuariosMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															//alert(ajax.responseText);
															respuesta_formularioUsuarios= JSON.parse(ajax.responseText);
															if (respuesta_formularioUsuarios.RESPUESTA=='MODIFICACION_EXITOSA'){alert('Cambios realizados con éxito');location.reload();}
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
					'&edad_nuevoValor='+_('edad_valor_original').value+
					'&curp_nuevoValor='+_('curp_valor_original').value+
					'&sexo_nuevoValor='+_('sexo_valor_original').value+
					'&email_nuevoValor='+_('email_valor_original').value+
					'&distancia_nuevoValor='+_('distancia_valor_original').value+
					'&discapacidad_nuevoValor='+_('discapacidad_valor_original').value+
					'&fecha_nuevoValor='+_('fecha_valor_original').value
		);
	}
/* FIN de la funcion guardarModificarFormulario_ */

	
/* NUEVA LA LINEA  */
	function validarFormularioNuevaLinea_formularioUsuarios(){
	var ajax=funcionAjax();
	bandera=0;

	/* OBJETOS */ 
		
 nombre= _('nombre_nuevaLinea').value;
 edad= _('edad_nuevaLinea').value;
 curp= _('curp_nuevaLinea').value;
 sexo= _('sexo_nuevaLinea').value;
 email= _('email_nuevaLinea').value;
 distancia= _('distancia_nuevaLinea').value;
 discapacidad= _('discapacidad_nuevaLinea').value;
 fecha= _('fecha_nuevaLinea').value;
	/* OBJETOS */ 
			
	/* VALIDACIONES */
		
 if (nombre==''){cambiarClase('nombre_nuevaLinea','color2  form-control');alert('nombre_nuevaLinea');bandera=1; return false;}
 if (edad==''){cambiarClase('edad_nuevaLinea','color2  form-control');alert('edad_nuevaLinea');bandera=1; return false;}
 if (curp==''){cambiarClase('curp_nuevaLinea','color2  form-control');alert('curp_nuevaLinea');bandera=1; return false;}
 if (sexo==''){cambiarClase('sexo_nuevaLinea','color2  form-control');alert('sexo_nuevaLinea');bandera=1; return false;}
 if (email==''){cambiarClase('email_nuevaLinea','color2  form-control');alert('email_nuevaLinea');bandera=1; return false;}
 if (distancia==''){cambiarClase('distancia_nuevaLinea','color2  form-control');alert('distancia_nuevaLinea');bandera=1; return false;}
 if (discapacidad==''){cambiarClase('discapacidad_nuevaLinea','color2  form-control');alert('discapacidad_nuevaLinea');bandera=1; return false;}
 if (fecha==''){cambiarClase('fecha_nuevaLinea','color2  form-control');alert('fecha_nuevaLinea');bandera=1; return false;}
	/* VALIDACIONES */

	/*Verifica si algun campo de captura se encuentra vacio*/					
		if (bandera==1){alert('campos incompletos');return false;}
	/*Verifica si algun campo de captura se encuentra vacio*/					
	
		ajax.open('POST', 'lib/php/formularioUsuariosMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_formularioUsuarios= JSON.parse(ajax.responseText);
															if (respuesta_formularioUsuarios.RESPUESTA=='REGISTRO_EXITOSO'){alert('El registro se realizo con éxito');location.reload();}
															_('mensajesRetorno').innerHTML=ajax.responseText;
									}	
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send(
					
 'nombre= '+ nombre +
 '&edad= '+ edad +
 '&curp= '+ curp +
 '&sexo= '+ sexo +
 '&email= '+ email +
 '&distancia= '+ distancia +
 '&discapacidad= '+ discapacidad +
 '&fecha= '+ fecha +'&accion=CF2M'
				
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
			<h1>Registro de usuarios</h1>
			<legend class='legends'>DESCRIPCIÓN</legend>
			<div class="comoLinkAlternativo" on="tap:formulario_nuevaLinea.toggle" style='padding:10px;width:150px;' ><span class ='icon icon-plus-circle '></span></div>
		</center>
	</div>
	
	 	<div class=' table-responsive'><table class='table content content-width'><tr><th style='background-color:#353535; color:#ffffff;padding:12pt;'></th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>nombre</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>edad</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>curp</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>sexo</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>email</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>distancia</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>discapacidad</th><th style='background-color:#353535; color:#ffffff;padding:12pt;' align='center'>fecha</th></tr>
eof;
		
	$i=0;
	$color=0;
					
	while ($columnas = mysqli_fetch_assoc($consulta)) {
			$i++;
			
		$idTabla=$columnas['id'];
		$idTabla=codificarV4($idTabla);
	$nombre=$columnas["nombre"];
$edad=$columnas["edad"];
$curp=$columnas["curp"];
$sexo=$columnas["sexo"];
$email=$columnas["email"];
$distancia=$columnas["distancia"];
$discapacidad=$columnas["discapacidad"];
$fecha=$columnas["fecha"];

			echo"<tr class='divs'><td>$i <span class='icon icon-lapiz comoLink' onclick=\"modificarFormulario_formularioUsuarios('$idTabla')\" on='tap:formulario.toggle' ></span></td><td  align='center'>$nombre</td><td  align='center'>$edad</td><td  align='center'>$curp</td><td  align='center'>$sexo</td><td  align='center'>$email</td><td  align='center'>$distancia</td><td  align='center'>$discapacidad</td><td  align='center'>$fecha</td><tr>";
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
					<legend class='legends'><span class='icon icon-lapiz'></span> Datos a modificar  <div onclick='eliminarLinea_formularioUsuarios();' align='right' class='comoLinkAlternativo' style=' width:40px; ' ><span class='icon icon-cross-circle '></span></div></legend>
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
				<label for='edad_valor_original'>edad</label>
				<input type='text' id='edad_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='curp_valor_original'>curp</label>
				<input type='text' id='curp_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='sexo_valor_original'>sexo</label>
				<input type='text' id='sexo_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='email_valor_original'>email</label>
				<input type='text' id='email_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='distancia_valor_original'>distancia</label>
				<input type='text' id='distancia_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='discapacidad_valor_original'>discapacidad</label>
				<input type='text' id='discapacidad_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
	<div class='feature'>
		<div class='span7' style='text-align:left;' >
			<fieldset style='padding-right:30px;'>
				<label for='fecha_valor_original'>fecha</label>
				<input type='text' id='fecha_valor_original' value='' class='form-control'> 
			</fieldset>
		</div>
	</div>
	
							
							
							<div class='feature'>
								<div class='span7' style='text-align:left;' >
									<fieldset style='margin-top:50px; padding-right:30px;'>
										<span class='comoLink botonSubmit' onClick='guardarModificarFormulario_formularioUsuarios();'>Guardar cambios</span>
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
							<label for='edad_nuevaLinea'>edad</label>
							<input type='text' id='edad_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='curp_nuevaLinea'>curp</label>
							<input type='text' id='curp_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='sexo_nuevaLinea'>sexo</label>
							<input type='text' id='sexo_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='email_nuevaLinea'>email</label>
							<input type='text' id='email_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='distancia_nuevaLinea'>distancia</label>
							<input type='text' id='distancia_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='discapacidad_nuevaLinea'>discapacidad</label>
							<input type='text' id='discapacidad_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='fecha_nuevaLinea'>fecha</label>
							<input type='text' id='fecha_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
					
					<div class='feature'>
						<div class='span7' style='text-align:left;' >
								<fieldset style='margin-top:50px; padding-right:30px;'>
									<span class='comoLink botonSubmit' onClick='validarFormularioNuevaLinea_formularioUsuarios();'>Guardar nuevo registro</span>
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
session_name("$nombreAplicacion");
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
	function modificarFormulario_formularioUsuarios(idTabla){
		var ajax=funcionAjax();
		bandera=0;
		_('idTabla').value=idTabla;

	/* VALIDACIONES */
		if (idTabla==''){bandera=1; return false;}
	/* VALIDACIONES */
	
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
		if (bandera==1){alert('proporcione el Identificador ');return false;}
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
	
	
		ajax.open('POST', 'lib/php/formularioUsuariosMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_formularioUsuarios= JSON.parse(ajax.responseText);
															_('mensajesRetorno').innerHTML=ajax.responseText;
															
															_('nombre_valor_original').value=respuesta_formularioUsuarios.nombre;
															_('edad_valor_original').value=respuesta_formularioUsuarios.edad;
															_('curp_valor_original').value=respuesta_formularioUsuarios.curp;
															_('sexo_valor_original').value=respuesta_formularioUsuarios.sexo;
															_('email_valor_original').value=respuesta_formularioUsuarios.email;
															_('distancia_valor_original').value=respuesta_formularioUsuarios.distancia;
															_('discapacidad_valor_original').value=respuesta_formularioUsuarios.discapacidad;
															_('fecha_valor_original').value=respuesta_formularioUsuarios.fecha;
									}
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send('idTabla= '+ idTabla+'&accion=BF2M');
	}//FIN de la funcion modificarFormulario_
	/*LEER*/
	
	
	/*ELIMINAR LINEA SELECCIONADA*/	
	function eliminarLinea_formularioUsuarios(){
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
	
	
		ajax.open('POST', 'lib/php/formularioUsuariosMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_formularioUsuarios= JSON.parse(ajax.responseText);
															
															if (respuesta_formularioUsuarios.RESPUESTA=='BORRADO_EXITOSO'){alert('La línea se ha elimando de manera exitosa');location.reload();}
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
	function guardarModificarFormulario_formularioUsuarios(){
		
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
	
	
		ajax.open('POST', 'lib/php/formularioUsuariosMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															//alert(ajax.responseText);
															respuesta_formularioUsuarios= JSON.parse(ajax.responseText);
															if (respuesta_formularioUsuarios.RESPUESTA=='MODIFICACION_EXITOSA'){alert('Cambios realizados con éxito');location.reload();}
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
					'&edad_nuevoValor='+_('edad_valor_original').value+
					'&curp_nuevoValor='+_('curp_valor_original').value+
					'&sexo_nuevoValor='+_('sexo_valor_original').value+
					'&email_nuevoValor='+_('email_valor_original').value+
					'&distancia_nuevoValor='+_('distancia_valor_original').value+
					'&discapacidad_nuevoValor='+_('discapacidad_valor_original').value+
					'&fecha_nuevoValor='+_('fecha_valor_original').value
		);
	}
/* FIN de la funcion guardarModificarFormulario_ */

	
/* NUEVA LA LINEA  */
	function validarFormularioNuevaLinea_formularioUsuarios(){
	var ajax=funcionAjax();
	bandera=0;

	/* OBJETOS */ 
		
 nombre= _('nombre_nuevaLinea').value;
 edad= _('edad_nuevaLinea').value;
 curp= _('curp_nuevaLinea').value;
 sexo= _('sexo_nuevaLinea').value;
 email= _('email_nuevaLinea').value;
 distancia= _('distancia_nuevaLinea').value;
 discapacidad= _('discapacidad_nuevaLinea').value;
 fecha= _('fecha_nuevaLinea').value;
	/* OBJETOS */ 
			
	/* VALIDACIONES */
		
 if (nombre==''){cambiarClase('nombre_nuevaLinea','color2  form-control');alert('nombre_nuevaLinea');bandera=1; return false;}
 if (edad==''){cambiarClase('edad_nuevaLinea','color2  form-control');alert('edad_nuevaLinea');bandera=1; return false;}
 if (curp==''){cambiarClase('curp_nuevaLinea','color2  form-control');alert('curp_nuevaLinea');bandera=1; return false;}
 if (sexo==''){cambiarClase('sexo_nuevaLinea','color2  form-control');alert('sexo_nuevaLinea');bandera=1; return false;}
 if (email==''){cambiarClase('email_nuevaLinea','color2  form-control');alert('email_nuevaLinea');bandera=1; return false;}
 if (distancia==''){cambiarClase('distancia_nuevaLinea','color2  form-control');alert('distancia_nuevaLinea');bandera=1; return false;}
 if (discapacidad==''){cambiarClase('discapacidad_nuevaLinea','color2  form-control');alert('discapacidad_nuevaLinea');bandera=1; return false;}
 if (fecha==''){cambiarClase('fecha_nuevaLinea','color2  form-control');alert('fecha_nuevaLinea');bandera=1; return false;}
	/* VALIDACIONES */

	/*Verifica si algun campo de captura se encuentra vacio*/					
		if (bandera==1){alert('campos incompletos');return false;}
	/*Verifica si algun campo de captura se encuentra vacio*/					
	
		ajax.open('POST', 'lib/php/formularioUsuariosMysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_formularioUsuarios= JSON.parse(ajax.responseText);
															if (respuesta_formularioUsuarios.RESPUESTA=='REGISTRO_EXITOSO'){alert('El registro se realizo con éxito');location.reload();}
															_('mensajesRetorno').innerHTML=ajax.responseText;
									}	
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send(
					
 'nombre= '+ nombre +
 '&edad= '+ edad +
 '&curp= '+ curp +
 '&sexo= '+ sexo +
 '&email= '+ email +
 '&distancia= '+ distancia +
 '&discapacidad= '+ discapacidad +
 '&fecha= '+ fecha +'&accion=CF2M'
				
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
							<label for='edad_nuevaLinea'>edad</label>
							<input type='text' id='edad_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='curp_nuevaLinea'>curp</label>
							<input type='text' id='curp_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='sexo_nuevaLinea'>sexo</label>
							<input type='text' id='sexo_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='email_nuevaLinea'>email</label>
							<input type='text' id='email_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='distancia_nuevaLinea'>distancia</label>
							<input type='text' id='distancia_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='discapacidad_nuevaLinea'>discapacidad</label>
							<input type='text' id='discapacidad_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
				<div class='feature'>
					<div class='span7' style='text-align:left;'>
						<fieldset style='padding-right:30px;'>
							<label for='fecha_nuevaLinea'>fecha</label>
							<input type='text' id='fecha_nuevaLinea' value='' class='form-control' onfocus=\" cambiarClase(this.id,'color1 form-control');\"> 
						</fieldset>
					</div>
				</div>
		
					
					<div class='feature'>
						<div class='span7' style='text-align:left;' >
								<fieldset style='margin-top:50px; padding-right:30px;'>
									<span class='comoLink botonSubmit' onClick='validarFormularioNuevaLinea_formularioUsuarios();'>Guardar nuevo registro</span>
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
