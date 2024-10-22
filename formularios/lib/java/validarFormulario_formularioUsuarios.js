function validarFormulario_formularioUsuarios(){
	var ajax=funcionAjax();
	bandera=0;

/* OBJETOS */ 
	
 nombre= _('nombre').value;
 edad= _('edad').value;
 curp= _('curp').value;
 sexo= _('sexo').value;
 email= _('email').value;
 distancia= _('distancia').value;
 discapacidad= _('discapacidad').value;
 fecha= _('fecha').value;
/* OBJETOS */ 
			
/* VALIDACIONES */
	
 if (nombre==''){cambiarClase('nombre','color2  form-control');alert('nombre');bandera=1; return false;}
 if (edad==''){cambiarClase('edad','color2  form-control');alert('edad');bandera=1; return false;}
 if (curp==''){cambiarClase('curp','color2  form-control');alert('curp');bandera=1; return false;}
 if (sexo==''){cambiarClase('sexo','color2  form-control');alert('sexo');bandera=1; return false;}
 if (email==''){cambiarClase('email','color2  form-control');alert('email');bandera=1; return false;}
 if (distancia==''){cambiarClase('distancia','color2  form-control');alert('distancia');bandera=1; return false;}
 if (discapacidad==''){cambiarClase('discapacidad','color2  form-control');alert('discapacidad');bandera=1; return false;}
 if (fecha==''){cambiarClase('fecha','color2  form-control');alert('fecha');bandera=1; return false;}
/* VALIDACIONES */

/*Verifica si algun campo de captura se encuentra vacio*/					
	if (bandera==1){alert('campos incompletos');return false;}
/*Verifica si algun campo de captura se encuentra vacio*/					

	ajax.open('POST', 'lib/php/formularioUsuariosMysql.php', true);
	ajax.onreadystatechange=function(){
								if (ajax.readyState==4)	{
														alert(ajax.responseText);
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
  '&fecha= '+ fecha );
}