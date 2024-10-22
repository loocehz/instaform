<?php
function GenerarConsultaSoloLectura($cuantosCajasDeTexto,$nombreCajasDeTexto,$nombreTabla,$nombreSession,$tituloFormulario,$VAR_HEAD){
		
	$cabeceraTabla=" 	<div class=[apostrofe]table-responsive[apostrofe]><table class=[apostrofe]table content content-width[apostrofe]><tr><th style='background-color:#353535; color:#ffffff;padding:12pt;'></th>";
	$COLUMNAS_COMANDO="";
	$COLUMNAS="";
	$COLUMNASTD="";

for ($i=1;$i<=$cuantosCajasDeTexto;$i++){
	$cabeceraTabla.='<th style=[apostrofe]background-color:#353535; color:#ffffff;padding:12pt;[apostrofe] align=[apostrofe]center[apostrofe]>'.$nombreCajasDeTexto[$i].'</th>';
												
	if ($i<=1){$COLUMNAS_COMANDO =$nombreCajasDeTexto[$i];}
		else{$COLUMNAS_COMANDO .=','.$nombreCajasDeTexto[$i];}

$COLUMNAS  .='$'.$nombreCajasDeTexto[$i].'=$columnas[[commas]'.$nombreCajasDeTexto[$i].'[commas]];
';
$COLUMNASTD.='<td  align=[apostrofe]center[apostrofe]>$'.$nombreCajasDeTexto[$i].'</td>';
		}
		$cabeceraTabla.="</tr>";


$consultaTieneVariablesGlobales='<?php
$conexionMySQL=conexionMySQL();
$nombreTabla="'.$nombreTabla.'";
$comando = "SELECT '.$COLUMNAS_COMANDO.' FROM $nombreTabla";
$consulta = mysqli_query($conexionMySQL,$comando) or die(mysqli_error($conexionMySQL));
$totalLineas = mysqli_num_rows($consulta);
';

		
$GenerarConsultaSoloLectura='
'.$VAR_HEAD.'

'.$consultaTieneVariablesGlobales.'

if ($totalLineas> 0) {
		
print<<<eof

	</head>

	<body>
	<section class=[apostrofe]content content-width[apostrofe] id=[apostrofe]contenido[apostrofe] style=[apostrofe]display:none;[apostrofe]>
	<div class=[apostrofe]titulos[apostrofe]>
		<center>
			<h1>'.$tituloFormulario.'</h1>
			<legend class=[apostrofe]legends[apostrofe]>DESCRIPCIÓN</legend>
		</center>
	</div>
	
	'.$cabeceraTabla.'
eof;
		
	$i=0;
	$color=0;
					
	while ($columnas = mysqli_fetch_assoc($consulta)) {
			'.$COLUMNAS.'
			echo[commas]<tr class=[apostrofe]divs[apostrofe]><td>$i</td>'.$COLUMNASTD.'<tr>[commas];
	}
		
	echo [commas]</table>
	
	</section>
	<script>$( document ).ready(function() {ocultarMe([apostrofe]cargando[apostrofe]);desvanecerAparecer([apostrofe]contenido[apostrofe])});	</script>
	<div name=[apostrofe]divResultado[apostrofe]  id=[apostrofe]divResultado[apostrofe] style=[apostrofe]display:block;[apostrofe]></div>
	<div name=[apostrofe]debug[apostrofe]  id=[apostrofe]cargando[apostrofe]><h1>Cargando...</h1></div>
	<div name=[apostrofe]debug[apostrofe]  id=[apostrofe]debug[apostrofe]></div>
	</body>
	</html>[commas];
}
			
			
	else{
print<<<eof
		'.$VAR_HEAD.'
		</head>
		<body>
		<center><h1>No contiene registros</h1></center>
		<hr>
eof;
		}
				
?>
';
$GenerarConsultaSoloLectura=str_replace("[commas]",'"',$GenerarConsultaSoloLectura);
$GenerarConsultaSoloLectura=str_replace("[apostrofe]","'",$GenerarConsultaSoloLectura);

$GenerarConsultaSoloLectura=str_replace("_:::SESSION:::_",$nombreSession,$GenerarConsultaSoloLectura);

echo "<textarea cols='200' rows='50'>";
echo "$GenerarConsultaSoloLectura";
echo "</textarea>";
$archivo=fopen("ver_$nombreTabla.php","a+");
 fwrite($archivo,$GenerarConsultaSoloLectura);
 fclose($archivo);


 }
?>