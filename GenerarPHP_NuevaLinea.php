<?php
	function GenerarPHP_NuevaLinea($cuantosCajasDeTexto,$nombreCajasDeTexto,$nombreTabla){

	$GenerarPHP_NuevaLinea="";
	$postTxT="";
	$postTxTColumnas="";



		for ($i=1;$i<=$cuantosCajasDeTexto;$i++){
		if ($i==$cuantosCajasDeTexto){$comma="";}else{$comma=",";}
		
		$postTxT.='
		$'.$nombreCajasDeTexto[$i].'=isset($_POST["'.$nombreCajasDeTexto[$i].'"]) ? $_POST["'.$nombreCajasDeTexto[$i].'"]:NULL; 
		$'.$nombreCajasDeTexto[$i].'=eliminarInyecciones($'.$nombreCajasDeTexto[$i].'); 
		';
		
		$postTxTColumnas.='[APOSTROFE]$'.$nombreCajasDeTexto[$i].'[APOSTROFE]'.$comma;
		
		}
		
		$GenerarPHP_NuevaLinea='
				'.$postTxT.'

		$comando="INSERT INTO '.$nombreTabla.' values (NULL,'.$postTxTColumnas.');";
		mysqli_query($conexionMySQL,$comando) or die ( mysqli_error($conexionMySQL) );
		
		$columnas=Array([APOSTROFE]respuesta[APOSTROFE]=>[APOSTROFE]REGISTRO_EXITOSO[APOSTROFE]);
		echo json_encode($columnas);
		';
		
		return $GenerarPHP_NuevaLinea;
}