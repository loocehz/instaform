<?php
/////////////////////////////////////////////////////  El SCRIPT de JAVA SCRIPT
/////////////////////////////////////////////////////  El SCRIPT de JAVA SCRIPT
/////////////////////////////////////////////////////  El SCRIPT de JAVA SCRIPT
/////////////////////////////////////////////////////  El SCRIPT de JAVA SCRIPT
/////////////////////////////////////////////////////  El SCRIPT de JAVA SCRIPT
/////////////////////////////////////////////////////  El SCRIPT de JAVA SCRIPT
/////////////////////////////////////////////////////  El SCRIPT de JAVA SCRIPT
function GenerarJavaScript($cuantosCajasDeTexto,$nombreCajasDeTexto,$nombreFormulario) {
$validaciones="";
$objetos="";
$variablesPost="";

/*GENERA OBJETOS */
for ($i = 1; $i <= $cuantosCajasDeTexto; $i++){
		$nombreCajasDeTexto[$i]=str_replace(" ","",$nombreCajasDeTexto[$i]);
		$objetos.="\n $nombreCajasDeTexto[$i]= _('$nombreCajasDeTexto[$i]').value;";
	}	
/*GENERA VALIDACIONES*/
for ($i = 1; $i <= $cuantosCajasDeTexto; $i++){
	$nombreCajasDeTexto[$i]=str_replace(" ","",$nombreCajasDeTexto[$i]);
	$validaciones.="\n if ($nombreCajasDeTexto[$i]==''){cambiarClase('$nombreCajasDeTexto[$i]','color2  form-control');alert('$nombreCajasDeTexto[$i]');bandera=1; return false;}";
}

/*GENERA VARIABLESPOST*/
for ($i = 1; $i <= $cuantosCajasDeTexto; $i++){
	$nombreCajasDeTexto[$i]=str_replace(" ","",$nombreCajasDeTexto[$i]);
	if($i>1){$y='&';}else{$y='';}
	if($i<$cuantosCajasDeTexto AND $i>0){$signoMas="+";}else{$signoMas="";}
	$variablesPost.="\n  '".$y."$nombreCajasDeTexto[$i]= '+ $nombreCajasDeTexto[$i] $signoMas";
}


$ElScriptDeJava=
"function validarFormulario_".$nombreFormulario."(){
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

	ajax.open('POST', 'lib/php/".$nombreFormulario."Mysql.php', true);
	ajax.onreadystatechange=function(){
								if (ajax.readyState==4)	{
														alert(ajax.responseText);
														_('mensajesRetorno').innerHTML=ajax.responseText;
								}	
								else{_('mensajesRetorno').innerHTML='Cargando...';}	
	}
	ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
	ajax.send($variablesPost);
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