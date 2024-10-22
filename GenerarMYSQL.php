<?php
/////////////////////////////////////////////////////  El CODIGO DE CREACION DE LA TABLA
/////////////////////////////////////////////////////  El CODIGO DE CREACION DE LA TABLA
function GenerarMYSQL($cuantosCajasDeTexto,$nombreCajasDeTexto,$nombreTabla) {
$lasColumnas="";

/*GENERA LAS COLUMNAS */
for ($i = 1; $i <= $cuantosCajasDeTexto; $i++){
		$nombreCajasDeTexto[$i]=str_replace(" ","",$nombreCajasDeTexto[$i]);
		if ($i == $cuantosCajasDeTexto){$comma="";}else{$comma=",";}
		$lasColumnas.="\n `$nombreCajasDeTexto[$i]` text NOT NULL $comma";
	}	
/*GENERA LAS COLUMNAS */

$ElCodigoMYSQL="CREATE TABLE `$nombreTabla` (
  `id` int(11) NOT NULL,
  ".$lasColumnas."
  
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

ALTER TABLE `$nombreTabla`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `$nombreTabla`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;
";


return $ElCodigoMYSQL;
}
/////////////////////////////////////////////////////  El CODIGO DE CREACION DE LA TABLA
/////////////////////////////////////////////////////  El CODIGO DE CREACION DE LA TABLA
?>