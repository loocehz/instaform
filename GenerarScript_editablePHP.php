<?php
/*////////////////////////////////////////////////////  El SCRIPT de JAVA SCRIPT EDITABLE/////////////////////////////////////////*/
/* 
	El proceso se compone de dos funciones
		
		modificarFormulario_ 
							Realiza la solicitud de la información al archivo *Mysql_CRUD.php en la tabla y proporciona los datos encontrados mediante un identificador.

		guardarModificarFormulario_
							Envia la información modificada mediante ajax al archivo *Mysql_CRUD.php que realizara la operacion de guardado en la tabla proporcionada.


	Este script crea el receptor de variables mediante POST pone a disposición los valores que se encuentran en l a tabla seleccionada 
		El receptor de variables tiene dos funciones proveer los datos a editar y posteriormente guardar los datos editados nuevamente en la tabla seleccionada

*/

function GenerarScript_editablePHP($cuantosCajasDeTexto,$nombreCajasDeTexto,$nombreTabla,$nombreSession,$tituloFormulario,$VAR_HEAD_PHP,$GenerarPHP_NuevaLinea) {
		$CODIGO_GENERAL='<?php '.$VAR_HEAD_PHP;

/*Genera el receptor del POST para proporcionar los datos a modificar*/
		
		$CODIGO_GENERAL.='
		/*VERIFICACION DE RECEPCION*/
		//foreach($_POST as $nombre_campo => $valor){
		//			$asignacion = "\$" . $nombre_campo . "=[APOSTROFE]" . $valor . "[APOSTROFE];";
		//			eval($asignacion);
		//			echo "\n $asignacion";
		//	} 
		//
		/*VERIFICACION DE RECEPCION*/
		
		/*Captura el valor del identificador de la linea a modificar*/
			$idTabla=isset($_POST["idTabla"]) ? $_POST["idTabla"]:NULL; 
			$idTabla=eliminarInyecciones($idTabla); 
			$idTabla=decodificarV4($idTabla);
			//echo "\n idTabla $idTabla";
			if($idTabla!=is_numeric($idTabla)){exit;/*Evita inyecciones de codigo*/}
			

		/*Captura el valor de la accion a realizar*/
			$accion=isset($_POST["accion"]) ? $_POST["accion"]:NULL; 
			$accion=eliminarInyecciones($accion); 
			$accion=decodificarV4($accion);
			//echo "\n accion $accion";
			if($accion!=is_numeric($accion)){exit;/*Evita inyecciones de codigo*/}
			
			
		/*VARIABLES DE CONEXION DE BASE DE DATOS Y NOMBRE DE LA TABLA DE CONSULTA*/
			$nombreTabla="'.$nombreTabla.'";
			$conexionMySQL=conexionMySQL();
		/*VARIABLES DE CONEXION DE BASE DE DATOS Y NOMBRE DE LA TABLA DE CONSULTA*/
		
switch ($accion) {
	
	case 1:/*Si la acción es 1 proporciona los datos a modificar*/
				
			$comando = "SELECT * FROM $nombreTabla WHERE id=[APOSTROFE]$idTabla[APOSTROFE]";
			//echo $comando;
			$consulta = mysqli_query($conexionMySQL,$comando) or die(mysqli_error($conexionMySQL));
			$totalLineas = mysqli_num_rows($consulta);
			if ($totalLineas>0){$columnas = mysqli_fetch_assoc($consulta);}
			else{ $columnas=Array([APOSTROFE]RESPUESTA[APOSTROFE]=>[APOSTROFE]NO_ENCONTRADO[APOSTROFE]); }
			echo json_encode($columnas);
	break;
		

	case 2: /*Si la acción es 2 modifica los datos en la tabla, con el identificador proporcionado*/';
		
/*FIN   Genera el receptor del POST para proporcionar los datos a modificar*/


		$APOSTROFE ="'";
		$postTxT="";
		$postTxTColumnas="SET ";
		for ($i=1;$i<=$cuantosCajasDeTexto;$i++){
			if ($i==$cuantosCajasDeTexto){$comma="";}else{$comma=",";}
		
			$postTxT.='
			$'.$nombreCajasDeTexto[$i].'_nuevoValor=isset($_POST["'.$nombreCajasDeTexto[$i].'_nuevoValor"]) ? $_POST["'.$nombreCajasDeTexto[$i].'_nuevoValor"]:NULL; 
			$'.$nombreCajasDeTexto[$i].'_nuevoValor=eliminarInyecciones($'.$nombreCajasDeTexto[$i].'_nuevoValor); 
		';
		
		$postTxTColumnas.=$nombreCajasDeTexto[$i].'=[APOSTROFE]$'.$nombreCajasDeTexto[$i].'_nuevoValor[APOSTROFE]'.$comma;
		}
	

$CODIGO_GENERAL.='

			/*Variables que se recibe su valor modificado para guardar en la fila proporcionada mediante ID */
			'.$postTxT.'
			/*Variables que se recibe su valor modificado para guardar en la fila proporcionada mediante ID */

		$comando="UPDATE $nombreTabla '.$postTxTColumnas.' WHERE id =[APOSTROFE]$idTabla[APOSTROFE]";
		mysqli_query($conexionMySQL,$comando);
		$columnas=Array([APOSTROFE]RESPUESTA[APOSTROFE]=>[APOSTROFE]MODIFICACION_EXITOSA[APOSTROFE]);
		echo json_encode($columnas);
	break;
	
	case 3: /*Si la acción es 3 registra los datos en la tabla, como una nueva linea*/
	
		'.$GenerarPHP_NuevaLinea.'
	
	break;

	case 4: /*Si la acción es 4 elimina la linea seleccionada*/
		
		$comando="DELETE FROM $nombreTabla WHERE id =[APOSTROFE]$idTabla[APOSTROFE]";
		mysqli_query($conexionMySQL,$comando);
		if (mysqli_affected_rows($conexionMySQL)>0){ $columnas=Array([APOSTROFE]RESPUESTA[APOSTROFE]=>[APOSTROFE]BORRADO_EXITOSO[APOSTROFE]); }
		else{ $columnas=Array([APOSTROFE]RESPUESTA[APOSTROFE]=>[APOSTROFE]ERROR_BORRADO[APOSTROFE]); }
		echo json_encode($columnas);
	
	break;

	
	
} /*Fin de la accion */
?>';

	$CODIGO_GENERAL=str_ireplace("[APOSTROFE]","'",$CODIGO_GENERAL);
	$CODIGO_GENERAL=str_ireplace("_:::SESSION:::_",$nombreSession,$CODIGO_GENERAL);
	$CODIGO_GENERAL=str_ireplace('"lib/php/','"../../../../lib/php/',$CODIGO_GENERAL);

return $CODIGO_GENERAL;
}
?>