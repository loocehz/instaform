<?php
function GenerarConsulta_Editable($cuantosCajasDeTexto,$nombreCajasDeTexto,$nombreTabla,$nombreFormulario,$nombreSession,$tituloFormulario,$VAR_HEAD_EDITOR_HTML_PHP_FORMULARIOS,$GenerarJavaScript_editable,$GenerarScript_editablePHP,$GenerarMYSQL_nuevaLinea,$GenerarFORMULARIO_NuevaLinea){
		
/*ESTABLECE LA ESTRUCTURA DE LA TABLA CON LAS FILAS EDITABLES*/
	$cabeceraTabla=" 	<div class=[apostrofe] table-responsive[apostrofe]><table class=[apostrofe]table content content-width[apostrofe]><tr><th style='background-color:#353535; color:#ffffff;padding:12pt;'></th>";
	$COLUMNAS_COMANDO="";
	$COLUMNAS='
		$idTabla=$columnas[[apostrofe]id[apostrofe]];
		$idTabla=codificarV4($idTabla);
	';
	$COLUMNASTD="";
	$FORMULARIOFALSO="";
for ($i=1;$i<=$cuantosCajasDeTexto;$i++){
	$cabeceraTabla.='<th style=[apostrofe]background-color:#353535; color:#ffffff;padding:12pt;[apostrofe] align=[apostrofe]center[apostrofe]>'.$nombreCajasDeTexto[$i].'</th>';
	
	$FORMULARIOFALSO.='
	<div class=[apostrofe]feature[apostrofe]>
		<div class=[apostrofe]span7[apostrofe] style=[apostrofe]text-align:left;[apostrofe] >
			<fieldset style=[apostrofe]padding-right:30px;[apostrofe]>
				<label for=[apostrofe]'.$nombreCajasDeTexto[$i].'_valor_original[apostrofe]>'.$nombreCajasDeTexto[$i].'</label>
				<input type=[apostrofe]text[apostrofe] id=[apostrofe]'.$nombreCajasDeTexto[$i].'_valor_original[apostrofe] value=[apostrofe][apostrofe] class=[apostrofe]form-control[apostrofe]> 
			</fieldset>
		</div>
	</div>
	';
												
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
$comando = "SELECT id,'.$COLUMNAS_COMANDO.' FROM $nombreTabla";
$consulta = mysqli_query($conexionMySQL,$comando) or die(mysqli_error($conexionMySQL));
$totalLineas = mysqli_num_rows($consulta);
';


$GenerarConsultaSoloLectura='
'.$VAR_HEAD_EDITOR_HTML_PHP_FORMULARIOS.'



'.$consultaTieneVariablesGlobales.'

if ($totalLineas> 0) {
		
print<<<eof

	<!-- SCRIPT LINEA EDITABLE -->
	<script>
	'.$GenerarJavaScript_editable.'
	</script>
	<!-- SCRIPT LINEA EDITABLE -->
</head>

<body>
	<section class=[apostrofe]content content-width[apostrofe] id=[apostrofe]contenido[apostrofe] style=[apostrofe]display:none;[apostrofe]>
	<div class=[apostrofe]titulos[apostrofe]>
		<center>
			<h1>'.$tituloFormulario.'</h1>
			<legend class=[apostrofe]legends[apostrofe]>DESCRIPCIÓN</legend>
			<div class="comoLinkAlternativo" on="tap:formulario_nuevaLinea.toggle" style=[apostrofe]padding:10px;width:150px;[apostrofe] ><span class =[apostrofe]icon icon-plus-circle [apostrofe]></span></div>
		</center>
	</div>
	
	'.$cabeceraTabla.'
eof;
		
	$i=0;
	$color=0;
					
	while ($columnas = mysqli_fetch_assoc($consulta)) {
			$i++;
			'.$COLUMNAS.'
			echo[commas]<tr class=[apostrofe]divs[apostrofe]><td>$i <span class=[apostrofe]icon icon-lapiz comoLink[apostrofe] onclick=\"modificarFormulario_'.$nombreFormulario.'([apostrofe]$idTabla[apostrofe])\" on=[apostrofe]tap:formulario.toggle[apostrofe] ></span></td>'.$COLUMNASTD.'<tr>[commas];
	}
		
	echo [commas]</table></div>
	
	</section>
	<script>$( document ).ready(function() {ocultarMe([apostrofe]cargando[apostrofe]);desvanecerAparecer([apostrofe]contenido[apostrofe])});	</script>
	<div name=[apostrofe]divResultado[apostrofe]  id=[apostrofe]divResultado[apostrofe] style=[apostrofe]display:block;[apostrofe]></div>
	<div name=[apostrofe]cargando[apostrofe]  id=[apostrofe]cargando[apostrofe]><h1>Cargando...</h1></div>
	<div name=[apostrofe]mensajesRetorno[apostrofe]  id=[apostrofe]mensajesRetorno[apostrofe]></div>
	
	<!-- FORMULARIO MODIFICAR -->
		<amp-sidebar id=[apostrofe]formulario[apostrofe] layout=[apostrofe]nodisplay[apostrofe] side=[apostrofe]left[apostrofe]>
				<section>
					<fieldset>
					<legend class=[apostrofe]legends[apostrofe]><span class=[apostrofe]icon icon-lapiz[apostrofe]></span> Datos a modificar  <div onclick=[apostrofe]eliminarLinea_'.$nombreFormulario.'();[apostrofe] align=[apostrofe]right[apostrofe] class=[apostrofe]comoLinkAlternativo[apostrofe] style=[apostrofe] width:40px; [apostrofe] ><span class=[apostrofe]icon icon-cross-circle [apostrofe]></span></div></legend>
						<input type=[apostrofe]text[apostrofe] id=[apostrofe]idTabla[apostrofe]>
						<div class=[apostrofe]features[apostrofe]>
							'.$FORMULARIOFALSO.'
							
							
							<div class=[apostrofe]feature[apostrofe]>
								<div class=[apostrofe]span7[apostrofe] style=[apostrofe]text-align:left;[apostrofe] >
									<fieldset style=[apostrofe]margin-top:50px; padding-right:30px;[apostrofe]>
										<span class=[apostrofe]comoLink botonSubmit[apostrofe] onClick=[apostrofe]guardarModificarFormulario_'.$nombreFormulario.'();[apostrofe]>Guardar cambios</span>
									</fieldset>
								</div>
							</div>
						</div>
					</fieldset>
				</section>
		</amp-sidebar>
	<!-- FIN FORMULARIO MODIFICAR -->
	
	<!-- FORMULARIO NUEVA LINEA -->
		<amp-sidebar id=[apostrofe]formulario_nuevaLinea[apostrofe] layout=[apostrofe]nodisplay[apostrofe] side=[apostrofe]left[apostrofe]>
			<section>
				<fieldset>
				<legend class=[apostrofe]legends[apostrofe]><span class=[apostrofe]icon icon-lapiz[apostrofe]></span></legend>
					'.$GenerarFORMULARIO_NuevaLinea.'
					
					<div class=[apostrofe]feature[apostrofe]>
						<div class=[apostrofe]span7[apostrofe] style=[apostrofe]text-align:left;[apostrofe] >
								<fieldset style=[apostrofe]margin-top:50px; padding-right:30px;[apostrofe]>
									<span class=[apostrofe]comoLink botonSubmit[apostrofe] onClick=[apostrofe]validarFormularioNuevaLinea_'.$nombreFormulario.'();[apostrofe]>Guardar nuevo registro</span>
								</fieldset>
							</div>
						</div>
					</div>
				</fieldset>
			</section>
	</amp-sidebar>
					
	<!-- FORMULARIO NUEVA LINEA -->
	
	
	</body>
	</html>[commas];
}
			
			
	else{
print<<<eof
		'.$VAR_HEAD_EDITOR_HTML_PHP_FORMULARIOS.'
		
		<!-- SCRIPT LINEA EDITABLE -->
		<script>
		'.$GenerarJavaScript_editable.'
		</script>
		<!-- SCRIPT LINEA EDITABLE -->

		</head>
		<body>
		
		<div class="comoLinkAlternativo" on="tap:formulario_nuevaLinea.toggle" style=[apostrofe]padding:10px;width:150px;[apostrofe] ><span class =[apostrofe]icon icon-plus-circle [apostrofe]></span></div>
		
		<!-- FORMULARIO NUEVA LINEA -->
		<amp-sidebar id=[apostrofe]formulario_nuevaLinea[apostrofe] layout=[apostrofe]nodisplay[apostrofe] side=[apostrofe]left[apostrofe]>
			<section>
				<fieldset>
				<legend class=[apostrofe]legends[apostrofe]><span class=[apostrofe]icon icon-lapiz[apostrofe]></span></legend>
					'.$GenerarFORMULARIO_NuevaLinea.'
					
					<div class=[apostrofe]feature[apostrofe]>
						<div class=[apostrofe]span7[apostrofe] style=[apostrofe]text-align:left;[apostrofe] >
								<fieldset style=[apostrofe]margin-top:50px; padding-right:30px;[apostrofe]>
									<span class=[apostrofe]comoLink botonSubmit[apostrofe] onClick=[apostrofe]validarFormularioNuevaLinea_'.$nombreFormulario.'();[apostrofe]>Guardar nuevo registro</span>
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
';
$GenerarConsultaSoloLectura=str_replace("[commas]",'"',$GenerarConsultaSoloLectura);
$GenerarConsultaSoloLectura=str_replace("[apostrofe]","'",$GenerarConsultaSoloLectura);
$GenerarConsultaSoloLectura=str_replace("_:::SESSION:::_",$nombreSession,$GenerarConsultaSoloLectura);
$GenerarConsultaSoloLectura=str_replace('<link rel="stylesheet" href="../../../lib/fonts/icons.css">','<link rel="stylesheet" href="lib/fonts/icons.css">',$GenerarConsultaSoloLectura);




echo "<textarea cols='200' rows='50'>";
echo "$GenerarConsultaSoloLectura";
echo "</textarea>";
echo "<textarea cols='200' rows='50'>";
echo "$GenerarScript_editablePHP";
echo "</textarea>";
$archivo=fopen("ver_$nombreTabla.php","a+");
 fwrite($archivo,$GenerarConsultaSoloLectura);
 fclose($archivo);
 }
?>