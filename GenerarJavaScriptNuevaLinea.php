<?php
/////////////////////////////////////////////////////  El SCRIPT de JAVA SCRIPT
/////////////////////////////////////////////////////  El SCRIPT de JAVA SCRIPT
/////////////////////////////////////////////////////  El SCRIPT de JAVA SCRIPT
/////////////////////////////////////////////////////  El SCRIPT de JAVA SCRIPT
/////////////////////////////////////////////////////  El SCRIPT de JAVA SCRIPT
/////////////////////////////////////////////////////  El SCRIPT de JAVA SCRIPT
/////////////////////////////////////////////////////  El SCRIPT de JAVA SCRIPT
function GenerarJavaScriptNuevaLinea($cuantosCajasDeTexto,$nombreCajasDeTexto,$nombreFormulario) {
$validaciones="";
$objetos="";
$variablesPost="";

/*GENERA OBJETOS */
for ($i = 1; $i <= $cuantosCajasDeTexto; $i++){
		$nombreCajasDeTexto[$i]=str_replace(" ","",$nombreCajasDeTexto[$i]);
		$objetos.="\n $nombreCajasDeTexto[$i]= _('$nombreCajasDeTexto[$i]_nuevaLinea').value;";
	}	
/*GENERA VALIDACIONES*/
for ($i = 1; $i <= $cuantosCajasDeTexto; $i++){
	$nombreCajasDeTexto[$i]=str_replace(" ","",$nombreCajasDeTexto[$i]);
	$validaciones.="\n if ($nombreCajasDeTexto[$i]==''){cambiarClase('$nombreCajasDeTexto[$i]_nuevaLinea','color2  form-control');alert('$nombreCajasDeTexto[$i]_nuevaLinea');bandera=1; return false;}";
}

/*GENERA VARIABLES POST NUEVA LINEA*/
for ($i = 1; $i <= $cuantosCajasDeTexto; $i++){
	$nombreCajasDeTexto[$i]=str_replace(" ","",$nombreCajasDeTexto[$i]);
	if($i>1){$y='&';}else{$y='';}
	if($i<$cuantosCajasDeTexto AND $i>0){$signoMas="+";}else{$signoMas="";}
	$variablesPost.="\n '".$y."$nombreCajasDeTexto[$i]= '+ $nombreCajasDeTexto[$i] $signoMas";
}
	$variablesPost.= "+'&accion=CF2M'";


$ElScriptDeJava=
"function validarFormularioNuevaLinea_".$nombreFormulario."(){
	var ajax=funcionAjax();
	bandera=0;

	/* OBJETOS */ 
		$objetos
	/* OBJETOS */ 
			
	/* VALIDACIONES */
		$validaciones
	/* VALIDACIONES */

	/*Verifica si algun campo de captura se encuentra vacio*/					
		if (bandera==1){alert('campos incompletos');return false;}
	/*Verifica si algun campo de captura se encuentra vacio*/					
	
		ajax.open('POST', 'lib/php/".$nombreFormulario."Mysql_CRUD.php', true);
		ajax.onreadystatechange=function(){
									if (ajax.readyState==4)	{
															alert(ajax.responseText);
															respuesta_".$nombreFormulario."= JSON.parse(ajax.responseText);
															if (respuesta_".$nombreFormulario.".RESPUESTA=='REGISTRO_EXITOSO'){alert('El registro se realizo con éxito');location.reload();}
															_('mensajesRetorno').innerHTML=ajax.responseText;
									}	
									else{_('mensajesRetorno').innerHTML='Cargando...';}	
		}
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		ajax.send(
					$variablesPost
				
				);
}";
return $ElScriptDeJava;
}
/////////////////////////////////////////////////////  El SCRIPT de JAVA SCRIPT
/////////////////////////////////////////////////////  El SCRIPT de JAVA SCRIPT
/////////////////////////////////////////////////////  El SCRIPT de JAVA SCRIPT
/////////////////////////////////////////////////////  El SCRIPT de JAVA SCRIPT
/////////////////////////////////////////////////////  El SCRIPT de JAVA SCRIPT
/////////////////////////////////////////////////////  El SCRIPT de JAVA SCRIPT
/////////////////////////////////////////////////////  El SCRIPT de JAVA SCRIPT
?>