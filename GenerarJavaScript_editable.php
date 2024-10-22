	<?php
/*////////////////////////////////////////////////////  El SCRIPT de JAVA SCRIPT EDITABLE/////////////////////////////////////////*/
/* 
	El proceso se compone de dos funciones
		
		modificarFormulario_ 
							Realiza la solicitud de la información al archivo *Mysql_CRUD.php en la tabla y proporciona los datos encontrados mediante un identificador.

		guardarModificarFormulario_
							Envia la información modificada mediante ajax al archivo *Mysql_CRUD.php que realizara la operacion de guardado en la tabla proporcionada.
*/

/**/

function GenerarJavaScript_editable($cuantosCajasDeTexto,$nombreCajasDeTexto,$nombreFormulario,$GenerarJavaScriptNuevaLinea) {
$objetosAsignacionValores="";
$objetosGuardarValores="";
$bandera=1;


/*VARIABLES POST */
	/* 1: SE LEEN LOS DATOS A MODIFICAR  */
	/* LEER DATOS GUARDADOS PREVIAMENTE*/
		$objetoJSONparaAsignarValoresAvariablesFalsas="";
		for ($i=1;$i<=$cuantosCajasDeTexto;$i++){
			
				if ($bandera<$cuantosCajasDeTexto){$signoMas="+";$bandera++;}else{$signoMas="";}
				$objetoJSONparaAsignarValoresAvariablesFalsas.="
															_('".$nombreCajasDeTexto[$i]."_valor_original').value=respuesta_".$nombreFormulario.".".$nombreCajasDeTexto[$i].";";
		}
	/* LEER DATOS GUARDADOS PREVIAMENTE*/
	
	
	
	/* 2: SE ENVIAN LOS DATOS A MODIFICADOS*/
	/*variables SCRIPT de modificacion*/
		/*Genera las variables del JavaScript en objeto con la funcion _() para asignar el valor a modificar*/
		$objetosGuardarValores="";
		$bandera=1;
		for ($i=1;$i<=$cuantosCajasDeTexto;$i++){
			if ($bandera<$cuantosCajasDeTexto){$signoMas="+";$bandera++;}else{$signoMas="";}
			
				$objetosGuardarValores.="
					'&".$nombreCajasDeTexto[$i]."_nuevoValor='+_('".$nombreCajasDeTexto[$i]."_valor_original').value".$signoMas;
		}
			
	/*variables SCRIPT de guardado de cambios efectuados en las columnas seleccionadas*/


	/*1  Se crea el script para registrar un nueva linea*/
	

/*VARIABLES POST */



$GenerarJavaScript_editable=
	"/*LEER VALORES GUARDADOS PREVIAMENTE*/	
	function modificarFormulario_".$nombreFormulario."(idTabla){
		var ajax=funcionAjax();
		bandera=0;
		_('idTabla').value=idTabla;

	/* VALIDACIONES */
		if (idTabla==''){bandera=1; return false;}
	/* VALIDACIONES */
	
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
		if (bandera==1){alert('proporcione el Identificador ');return false;}
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
	
	
		ajax.open('POST', 'lib/php/".$nombreFormulario."Mysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_".$nombreFormulario."= JSON.parse(ajax.responseText);
															_('mensajesRetorno').innerHTML=ajax.responseText;
															".$objetoJSONparaAsignarValoresAvariablesFalsas."
									}
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send('idTabla= '+ idTabla+'&accion=BF2M');
	}//FIN de la funcion modificarFormulario_
	/*LEER*/
	
	
	/*ELIMINAR LINEA SELECCIONADA*/	
	function eliminarLinea_".$nombreFormulario."(){
		var ajax=funcionAjax();
		bandera=0;
		
		if (! confirm([apostrofe]Eliminará la línea seleccionada, ¿Desea continuar? [apostrofe])){return false;}
		
		idTabla=_('idTabla').value;

	/* VALIDACIONES */
		if (idTabla==''){bandera=1; return false;}
	/* VALIDACIONES */
	
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
		if (bandera==1){alert('proporcione el Identificador ');return false;}
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
	
	
		ajax.open('POST', 'lib/php/".$nombreFormulario."Mysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_".$nombreFormulario."= JSON.parse(ajax.responseText);
															
															if (respuesta_".$nombreFormulario.".RESPUESTA==[apostrofe]BORRADO_EXITOSO[apostrofe]){alert([apostrofe]La línea se ha elimando de manera exitosa[apostrofe]);location.reload();}
															else{alert([apostrofe]Error al borrar la línea[apostrofe]);}
															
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
	function guardarModificarFormulario_".$nombreFormulario."(){
		
		var ajax=funcionAjax();
		bandera=0;
	
	/* OBJETOS */ 
		idTabla= _('idTabla').value;
		".$objetosAsignacionValores."
	/* OBJETOS */ 
				
	/* VALIDACIONES */
		if (idTabla==''){bandera=1; return false;}
	/* VALIDACIONES */
	
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
		if (bandera==1){alert('proporcione el Identificador ');return false;}
	/*RETORNA FALSO SI EL IDENTIFICADOR SE ENCUENTRA VACIO*/
	
	
		ajax.open('POST', 'lib/php/".$nombreFormulario."Mysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															//alert(ajax.responseText);
															respuesta_".$nombreFormulario."= JSON.parse(ajax.responseText);
															if (respuesta_".$nombreFormulario.".RESPUESTA==[apostrofe]MODIFICACION_EXITOSA[apostrofe]){alert([apostrofe]Cambios realizados con éxito[apostrofe]);location.reload();}
															else{alert([apostrofe]NO SE REALIZO EL CAMBIO[apostrofe]);}
															_('mensajesRetorno').innerHTML=ajax.responseText;
		
										}
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send(
				'accion=xE2M'+
				'&idTabla='+idTabla + ".$objetosGuardarValores."
		);
	}
/* FIN de la funcion guardarModificarFormulario_ */

	
/* NUEVA LA LINEA  */
	".$GenerarJavaScriptNuevaLinea."
/* NUEVA LA LINEA  */




";


return $GenerarJavaScript_editable;
}
/////////////////////////////////////////////////////  El SCRIPT de JAVA SCRIPT
/////////////////////////////////////////////////////  El SCRIPT de JAVA SCRIPT
/////////////////////////////////////////////////////  El SCRIPT de JAVA SCRIPT
/////////////////////////////////////////////////////  El SCRIPT de JAVA SCRIPT
/////////////////////////////////////////////////////  El SCRIPT de JAVA SCRIPT
/////////////////////////////////////////////////////  El SCRIPT de JAVA SCRIPT
/////////////////////////////////////////////////////  El SCRIPT de JAVA SCRIPT
?>