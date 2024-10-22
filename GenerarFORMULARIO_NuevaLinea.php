<?php
function GenerarFORMULARIO_NuevaLinea($cuantosCajasDeTexto,$nombreCajasDeTexto,$nombreTabla){

	$GenerarFORMULARIO_NuevaLinea="";
	
		for ($i=1;$i<=$cuantosCajasDeTexto;$i++){
		if ($i==$cuantosCajasDeTexto){$comma="";}else{$comma=",";}
		
		$GenerarFORMULARIO_NuevaLinea.='
				<div class=[APOSTROFE]feature[APOSTROFE]>
					<div class=[APOSTROFE]span7[APOSTROFE] style=[APOSTROFE]text-align:left;[APOSTROFE]>
						<fieldset style=[APOSTROFE]padding-right:30px;[APOSTROFE]>
							<label for=[APOSTROFE]'.$nombreCajasDeTexto[$i].'_nuevaLinea[APOSTROFE]>'.$nombreCajasDeTexto[$i].'</label>
							<input type=[APOSTROFE]text[APOSTROFE] id=[APOSTROFE]'.$nombreCajasDeTexto[$i].'_nuevaLinea[APOSTROFE] value=[APOSTROFE][APOSTROFE] class=[APOSTROFE]form-control[APOSTROFE] onfocus=\" cambiarClase(this.id,[APOSTROFE]color1 form-control[APOSTROFE]);\"> 
						</fieldset>
					</div>
				</div>
		';
		
		
		}
		


		$GenerarFORMULARIO_NuevaLinea=str_ireplace ("[APOSTROFE]","'",$GenerarFORMULARIO_NuevaLinea);
return 	$GenerarFORMULARIO_NuevaLinea;
}