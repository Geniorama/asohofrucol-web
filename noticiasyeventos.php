<?php
$paginanot = $_GET["paginanot"];if(!$paginanot){$paginanot = 1;}
$paginacot = $_GET["paginacot"];if(!$paginacot){$paginacot = 1;}
$paginaevento = $_GET["paginaevento"];if(!$paginaevento){$paginaevento = 1;}
$wherenota = "";
if(isset($_POST["etiqueta"]) && $_POST["etiqueta"] != ""){$wherenota .= "AND etiqueta='" . $_POST["etiqueta"] . "'";}
if(isset($_POST["palabra"]) && $_POST["palabra"] != ""){$wherenota .= "AND titulo like '%" . $_POST["palabra"] . "%'";}

$banners = $db->Execute("SELECT * FROM bannersHome WHERE seccion=8");
$rssql = $db->Execute("SELECT * FROM contenidos WHERE seccion=8");
$rssqlnuevo = $db->Execute("SELECT * FROM contenidos WHERE seccion=8 AND estado=1 AND nuevocontenido=1");
// $noticias= $db->Execute("SELECT * FROM noticias ORDER BY fecha DESC");
$etiquetas = $db->Execute("SELECT DISTINCT etiqueta FROM noticias");
$noticias = $db->pageExecute("SELECT * FROM noticias WHERE estado=1 AND tipo<>2 " . $wherenota . " ORDER BY fecha DESC", 12, $paginanot);
$noticiasc = $db->pageExecute("SELECT * FROM noticias WHERE estado=1 AND tipo=2 ORDER BY id DESC", 3, $paginacot);
$eventos = $db->pageExecute("SELECT * FROM eventos WHERE estado=1 ORDER BY fecha DESC", 8, $paginaevento);

$totalnoticias = $db->Execute("SELECT count(*) as total FROM noticias WHERE estado=1 AND tipo<>2 " . $wherenota . "");
$totalnoticiasc = $db->Execute("SELECT count(*) as total FROM noticias WHERE estado=1 AND tipo=2");
$totaleventos = $db->Execute("SELECT count(*) as total FROM eventos WHERE estado=1");
$total_paginasnot = ceil($totalnoticias->fields["total"] / 12);
$total_paginascot = ceil($totalnoticiasc->fields["total"] / 3);
$total_paginaseventos = ceil($totaleventos->fields["total"] / 6);

?>
<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-8JE9E6WFTB"></script>
<script>
window.dataLayer = window.dataLayer || [];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','G-8JE9E6WFTB');
</script>


<!-- Noticias -->
<section class="bloq-sup">
	<div class="b-height30"></div>
	<div class="box-titulo">
		<div class="container">
			<div class="b-width85 box-center">
				<div class="row ttGrand">
					<div class="col-sm-5">
						<div class="row">
							<div class="col-4 col-md-3 col-lg-4 align-self-center rectborder">
								<img src="<?php echo $rssql->fields["img"]; ?>" title="<?php echo $rssql->fields["alt1"]; ?>" alt="<?php echo $rssql->fields["alt1"]; ?>" class="img-fluid">
							</div>
							<div class="col-8 col-md-8 align-self-center">
								<h2 class="col3amarillo font-size-50"><?php echo $rssql->fields["titulo"]; ?></h2>
							</div>
						</div>
					</div>
					<div class="col-lg-5 align-self-center">
						<p><?php echo $rssql->fields["subtitulo"]; ?></p>
					</div>
				</div>
			</div><!-- 85% =======-->
		</div><!-- fin container =======-->
	</div>
	<div class="b-height30"></div>
	<?php if($banners->fields["estado"] == 1){ ?>
		<a target="_blank" href="<?php echo $banners->fields["vinculo"]; ?>"> <img src="<?php echo $banners->fields["img"]; ?>" title="<?php echo $banners->fields["alt1"]; ?>" alt="<?php echo $banners->fields["alt1"]; ?>" class="d-none d-md-block w-100"></a>
		<a target="_blank" href="<?php echo $banners->fields["vinculo"]; ?>"><img src="<?php echo $banners->fields["img"]; ?>" title="<?php echo $banners->fields["alt1"]; ?>" alt="<?php echo $banners->fields["alt1"]; ?>" class="d-md-none w-100"></a>
	<?php } ?>
</section>

<!-- menu -->
<section class="menuInt">
	<div class="container-fluid sinespa">
		<div class="row" style="--bs-gutter-x: 0rem !important;">
			<div class="col-6 col-sm sinespa"><a class="submenuint nar item1 activeMenuItemN" href="#noticias">Noticias</a></div>
			<div class="col-6 col-sm sinespa"><a class="submenuint nar item2" href="#eventos">Eventos</a></div>
			<div class="col-6 col-sm sinespa"><a class="submenuint nar item2" href="#convocatorias">Convocatorias</a></div>
		</div>
	</div><!-- fin container =======-->
</section>

<!-- titulo -->
<section class="titulos">
	<a id="noticias"></a>
	<div class="b-height30"></div>
	<div class="container">
		<div class="b-width80 box-center">
			<!-- titulo -->
			<div class="intitulo middle">
				<div class="textoCenter">
					<img src="assets/img/noticiasyEventos/noticiasLogo.png" class="img-fluid reducir">
					<h2 class="col3amarillo">Noticias</h2>
				</div>
				<form action="noticiasyeventos#formulario1" method="post" id="formulario1" id="formulario1">
					<!-- Buscador -->
					<div class="row p-4">
						<div class="col-md-4 col-sm-6 etiquetas">
							<select name="etiqueta" id="etiqueta">
								<option value="">Seleccione Etiqueta</option>
								<?php while(!$etiquetas->EOF){ ?>
									<option value="<?php echo $etiquetas->fields["etiqueta"]; ?>" <?php if($etiquetas->fields["etiqueta"] == $_POST["etiqueta"]){echo "selected";} ?>><?php echo $etiquetas->fields["etiqueta"]; ?></option>
								<?php $etiquetas->MoveNext();
								} ?>
							</select>
							<i></i>
						</div>
						<div class="col-md-8 col-sm-6 mt-2">
							<div class="formu">
								<input type="search" name="palabra" id="palabra" value="<?php if($_POST["palabra"] != ""){echo $_POST["palabra"];} ?>" placeholder="Palabra clave">
								<!-- boton ver más/menos amarillo -->
								<div class="btn-rectangulo btn-rectangulo-amarillo absoluto">
									<a href="javascript:{}" onclick="document.getElementById('formulario1').submit();" style="color: white; text-decoration: none;">
										<span class="d-none d-md-block">Buscar</span>
										<i class="icon i-arrow-large-right  d-none d-md-block"></i>
										<img src="assets/img/noticiasyEventos/lupa.png" alt="" class="d-md-none d-block">
									</a>
								</div>
							</div>
						</div>
					</div>
				</form>
				<div class="row p-4">
					<!-- Noticia -->
					<?php $num = 0;
					while(!$noticias->EOF){ ?>
						<div class="col-md-4 col-sm-6 mb-2"> 
							<div class="noticia">
								<div class="imagen-noticia">
									<img src="<?php echo $noticias->fields["img"]; ?>" title="<?php echo $noticias->fields["alt1"]; ?>" alt="<?php echo $noticias->fields["alt1"]; ?>" class="img-fluid w-100">
								</div>
								<div class="gris derecha px-2" id="textpartNot2">
									<div class="row justify-content-center quince">
										<div class="col-6 bg-amarillito">
											<div class=""><span class="espacioI"><?php echo $noticias->fields["etiqueta"]; ?></span></div>
										</div>
										<div class="col-4 derecha2">
											<div class=""><span class="espacioI"><?php echo str_replace("-", "/", substr($noticias->fields["fecha"], 2)); ?></span></div>
										</div>
										<div class="col-12 notoSerif">
											<p class="mb-0"><?php echo $noticias->fields["titulo"]; ?></p>
											<div class="btn-arrow btn-arrow-right btn-arrow-amarillo mt-0">
												<a href="noticia?id=<?php echo $noticias->fields["id"]; ?>"><i class="icon i-arrow-large-right"></i></a>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					<?php $num = 1;$noticias->MoveNext();} ?>
				</div>
				<?php if($total_paginasnot > 1){ ?>
					<div class="row justify-content-center">
						<div class="">
							<!-- paginador amarillo -->
							<div class="c-paginador c-paginador-amarillo d-flex align-items-center">
								<div class="arrow">
									<button role="button" onclick="window.location.href='noticiasyeventos?paginanot=<?php echo $paginanot - 1; ?>'"><i class="icon i-arrow-left"></i></button>
								</div>
								<?php
								//muestro los distintos índices de las páginas, si es que hay varias páginas
								for ($i = 1; $i <= $total_paginasnot; $i++){
									if($paginanot == $i){
										//si muestro el índice de la página actual, no coloco enlace
										?>
										<div class="btn-circulo btn-circulo-amarillo"><button role="button" style="background-color: #FFCE00;color: #ffffff;" value="<?php echo $i; ?>"><?php echo $i; ?></button></div>
									<?php }else{ ?>
										<div class="btn-circulo btn-circulo-amarillo"><button role="button" value="'.$i.'" onclick="window.location.href='noticiasyeventos?paginanot=<?php echo $i; ?>#intitulo'"><?php echo $i; ?></button></div>
										<?php
									}
									//si el índice no corresponde con la página mostrada actualmente, coloco el enlace para ir a esa página
								}
								?>
								<div class="arrow">
									<button role="button" onclick="window.location.href='noticiasyeventos?paginanot=<?php echo $paginanot + 1; ?>'"><i class="icon i-arrow-right"></i></button>
								</div>
							</div>
						</div>
					</div>
				<?php }  ?>
			</div>
		</div><!-- 80% =======-->
	</div><!-- fin container =======-->
	<div class="b-height30"></div>
</section>

<!-- CONVOCATORIAS -->
<section class="titulos">
	<a id="convocatorias"></a>
	<div class="b-height30"></div>
	<div class="container">
		<div class="b-width80 box-center">
			<!-- titulo -->
			<div class="intitulo middle">
				<div class="textoCenter">
					<img src="assets/img/noticiasyEventos/noticiasLogo.png" class="img-fluid reducir">
					<h2 class="col3amarillo">Convocatorias</h2>
				</div>
			</div>
		</div>
		<div class="row p-4">
			<!-- Noticia -->
			<?php $num = 0;
			while(!$noticiasc->EOF){ ?>
				<div class="col-md-4 col-sm-6 <?php if($num == 0){echo "d-md-block";} ?> mb-2">
					<div class="noticia">
						<div class="imagen-noticia">
							<img src="<?php echo $noticiasc->fields["img"]; ?>" title="<?php echo $noticiasc->fields["alt1"]; ?>" alt="<?php echo $noticiasc->fields["alt1"]; ?>"  class="img-fluid w-100" />
						</div>
						<div class="gris derecha px-2" id="textpartNot2">
							<div class="row justify-content-center quince">
								<div class="col-6 bg-amarillito">
									<div class=""><span class="espacioI"><?php echo $noticiasc->fields["etiqueta"]; ?></span></div>
								</div>
								<div class="col-4 derecha2">
									<div class=""><span class="espacioI"><?php echo str_replace("-", "/", substr($noticiasc->fields["fecha"], 2)); ?></span></div>
								</div>
								<div class="col-12 notoSerif">
									<p class="mb-0"><?php echo $noticiasc->fields["titulo"]; ?></p>
									<div class="btn-arrow btn-arrow-right btn-arrow-amarillo mt-0">
										<a href="noticia?id=<?php echo $noticiasc->fields["id"]; ?>">
											<i class="icon i-arrow-large-right"></i>
										</a>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			<?php $num = 1;$noticiasc->MoveNext();} ?>
		</div>

		<?php				
			$paginacot = isset($_GET['paginacot']) ? max(1, intval($_GET['paginacot'])) : 1; if ($total_paginascot > 1): ?>
				<div class="row justify-content-center">
					<div>
						<div class="c-paginador c-paginador-amarillo d-flex align-items-center">

							<!-- Flecha izquierda -->
							<?php if ($paginacot > 1): ?>
								<div class="arrow">
									<button role="button" aria-label="Página anterior"
											onclick="window.location.href='noticiasyeventos?paginacot=<?php echo $paginacot - 1; ?>#convocatorias'">
										<i class="icon i-arrow-left"></i>
									</button>
								</div>
							<?php endif; ?>

							<!-- Numéros de página -->
							<?php
							$range = 3; // Numero páginas alrededor de la selección
							$prev = 0;  // para decidir si poner "..."
							for ($i = 1; $i <= $total_paginascot; $i++):
								if (
									$i == 1 ||
									$i == $total_paginascot ||
									($i >= $paginacot - $range && $i <= $paginacot + $range)
								):
									if ($prev && $i != $prev + 1) {
										echo '<span class="mx-1">...</span>';
									}
									?>
									<div class="btn-circulo btn-circulo-amarillo">
										<?php if ($i == $paginacot): ?>
											<button role="button" style="background-color: #FFCE00; color: #ffffff;" value="<?php echo $i; ?>" aria-current="page">
												<?php echo $i; ?>
											</button>
										<?php else: ?>
											<button role="button" value="<?php echo $i; ?>"
													onclick="window.location.href='noticiasyeventos?paginacot=<?php echo $i; ?>#convocatorias'">
												<?php echo $i; ?>
											</button>
										<?php endif; ?>
									</div>
									<?php
									$prev = $i;
								endif;
							endfor;
							?>

							<!-- Flecha derecha -->
							<?php if ($paginacot < $total_paginascot): ?>
								<div class="arrow">
									<button role="button" aria-label="Página siguiente"
											onclick="window.location.href='noticiasyeventos?paginacot=<?php echo $paginacot + 1; ?>#convocatorias'">
										<i class="icon i-arrow-right"></i>
									</button>
								</div>
							<?php endif; ?>

						</div>
					</div>
				</div>
		<?php endif; ?>

		<!-- paginación anterior -->
		<!--<?php if($total_paginascot > 1){ ?>
			<div class="row justify-content-center">
				<div class="">
					<div class="c-paginador c-paginador-amarillo d-flex align-items-center">
						<div class="arrow">
							<button role="button" onclick="window.location.href='noticiasyeventos?paginacot=<?php echo $paginacot - 1; ?>#convocatorias'">
								<i class="icon i-arrow-left"></i>
							</button>
						</div>
						<?php for($i=1;$i<=$total_paginascot;$i++){if($paginacot == $i){ ?>
							<div class="btn-circulo btn-circulo-amarillo">
								<button role="button" style="background-color: #FFCE00;color: #ffffff;" value="<?php echo $i; ?>"><?php echo $i; ?></button>
							</div>
						<?php }else{ ?>
							<div class="btn-circulo btn-circulo-amarillo">
								<button role="button" value="<?php echo $i; ?>" onclick="window.location.href='noticiasyeventos?paginacot=<?php echo $i; ?>#convocatorias'"><?php echo $i; ?></button>
							</div>
						<?php }} ?>
						<div class="arrow">
							<button role="button" onclick="window.location.href='noticiasyeventos?paginacot=<?php echo $paginacot + 1; ?>#convocatorias'">
								<i class="icon i-arrow-right"></i>
							</button>
						</div>
					</div>
				</div>
			</div>
		<?php }  ?>-->
	</div>
	</div><!-- 80% =======-->
	</div><!-- fin container =======-->
	<div class="b-height30"></div>
</section>

<!-- Eventos -->
<section class="as-eventos"><!-- G08: colores editables desde el CMS -->
	<a id="eventos"></a>
	<div class="container">
		<div class="b-width80 box-center">
			<div class="intitulo middle">
				<div class="texto pt-md-3">
					<div class="row">
						<div class="col-sm-6">
							<div class="b-height10"></div>
							<img src="assets/img/noticiasyEventos/eventos.png" class="img-fluid">
							<h2 class="col3azul">Eventos</h2>
						</div>
						<div class="col-sm-6">
							<div class="b-height10"></div>
							<p class="textparrafo"></p>
						</div>
					</div>
				</div>
				<div class="row mt-5">
					<div class="col-md-8">
						<div class="event">
							<div class="row">
								<div class="col-12 sinespa">
									<img src="<?php echo $eventos->fields["img"]; ?>" title="<?php echo $eventos->fields["alt1"]; ?>" alt="<?php echo $eventos->fields["alt1"]; ?>"  class="img-fluid w-100">
								</div>
								<div class="col-12 sinespa">
									<div class="baGris except">
										<p class="texto-gris"><?php echo $eventos->fields["lugar"]; ?></p>
										<p class="nombre"><?php echo $eventos->fields["titulo"]; ?></p>
										<p class="descripcion"><?php echo $eventos->fields["subtitulo"]; ?></p>
										<div class="datos">
											<div class="space-around"><span><img src="assets/img/hoja-morada.png" class="img-fluid mini"><?php echo $eventos->fields["fecha1"]; ?></span></div>
											<div class="space-around"><span><img src="assets/img/hoja-morada.png" class="img-fluid mini"> <?php echo $eventos->fields["hora"]; ?></span></div>
										</div>
										<div class="btn-arrow btn-arrow-right btn-arrow-morado">
											<a href="evento?id=<?php echo $eventos->fields["id"]; ?>"><i class="icon i-arrow-large-right"></i></a>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="col-md-4">
						<div class="row">
							<!-- tarjetica eventos -->
							<?php $eventos->MoveNext();
							while(!$eventos->EOF){ ?>
								<!-- tarjetica eventos -->
								<div class=" menosLeft col-12 as-evento-secundario"><!-- R17: antes d-none en móvil -->
									<div class="tarjetaEvento">
										<div class="row">
											<div class="col-4 gris">
												<div class="contenedor text-center">
													<div class="mes"><strong><center><?php echo $eventos->fields["fecha1"]; ?></center></strong></div>
													<!--<div class="mes">May</div>
													<div class="dia">10</div>
													<div class="anio">2021</div>-->
												</div>
											</div>
											<div class="col-8 fondoAzul">
												<div class="contenedor">
													<div class="col-12 notoSerifW">
														<p class="mb-0"><?php echo  $eventos->fields["titulo"]; ?></p>
														<div class="btn-arrow btn-arrow-right btn-arrow-blanco">
															<a href="evento?id=<?php echo $eventos->fields["id"];  ?>"><i class="icon i-arrow-large-right"></i></a>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							<?php $eventos->MoveNext();
							} ?>
						</div>
					</div>
				</div>
				<!--   <div class="row">
					<div class="ancho w-100">

						<div class="c-paginador c-paginador-morado d-flex align-items-center derecha">
							<div class="arrow"><button role="button"><i class="icon i-arrow-left"></i></button></div>
							<div class="btn-circulo btn-circulo-morado"><button role="button" value="1">1</button></div>
							<div class="btn-circulo btn-circulo-morado"><button role="button" value="2">2</button></div>
							<div class="btn-circulo btn-circulo-morado"><button role="button" value="3">3</button></div>
							<div class="btn-circulo btn-circulo-morado"><button role="button" value="4">4</button></div>
							<div class="arrow"><button role="button"><i class="icon i-arrow-right"></i></button></div>
						</div>
					</div>
				</div> -->
			</div>
			<div class="b-height30"></div>
		</div><!-- 80% =======-->
	</div><!-- fin container =======-->
	<div class="b-height60"></div>
</section>

<!-- formulario para recibir noticias-->
<!--<section class="formulario" style="position: relative;">
	<div class="contaimgbackN">
		<div class="row">
			<div class="col-xl-5 img-back">
				<img src="assets/img/noticiasyEventos/imag_fondo_fotos/back-amarillo.png" class="img-fluid">
			</div>
		</div>
	</div>
	<div class="container">
		<div class="row">
			<div class="col-md-5 text-end">
				<img src="assets/img/noticiasyEventos/imag_noti_eventos/naranjas.jpg" alt="" class="img-fluid" style="max-height:670px;" />
			</div>
			<div class="col-md-7">
				<div class="formato-form">
					<div class="titulo">Para recibir + noticias regístrese</div>
				</div>
				<form id="registronoticias" method="post" action="contactando">
					<div class="formgroup1" id="name-form1">
						<label for="nombre">Nombre*</label>
						<input type="text" id="nombre" name="nombre" class="form-control rounded-5" required />
						<div id="enombre" class="invalid-feedback">Por favor ingrese su nombre</div>
					</div>
					<div class="formgroup" id="email-form">
						<label for="email">Correo*</label>
						<input type="email" id="email" name="email" class="form-control rounded-5" required />
						<div id="eemail" class="invalid-feedback">Por favor ingrese un EMail válido</div>
					</div>
					<div class="formgroup" id="empresa-form">
						<label for="empresa">Empresa*</label>
						<input type="empresa" id="empresa" name="empresa" class="form-control rounded-5" required />
						<div id="eempresa" class="invalid-feedback">Por favor escriba el nombre de su empresa</div>
					</div>
					<div class="row">
						<div class="col-md-6">
							<div class="formgroup" id="-form">
								<label for="celular">Celular*</label>
								<input type="text" id="celular" name="celular" class="form-control rounded-5" required />
								<div id="ecelular" class="invalid-feedback">Por favor escriba el número de su teléfono</div>
							</div>
						</div>
						<div class="col-md-6">
							<div class="formgroup" id="-form">
								<label for="ocupacion">Ocupación*</label>
								<input type="text" id="ocupacion" name="ocupacion" class="form-control rounded-5" required />
								<div id="eocupacion" class="invalid-feedback">Por favor indique su ocupación</div>
							</div>
						</div>
						<div class="col-md-6">
							<div class="formgroup" id="-form">
								<label for="">País*</label>
								<select name="pais" class="form-control rounded-5">
									<option value="1">Colombia</option>
									<option value="2">Ecuador</option>
								</select>
								<i></i>
							</div>
						</div>
						<div class="col-md-6">
							<div class="formgroup" id="-form">
								<label for="">Ciudad*</label>
								<select name="ciudad" class="form-control rounded-5">
									<option value="1">Bogotá</option>
									<option value="2">Quito</option>
								</select>
								<i></i>
							</div>
						</div>
					</div>
					<div class="row mt-2">
						<div class="col-md-6 checkb mx-3">
							<label class="container px-3">He leido y acepto las políticas de tratamiento de datos
								<input type="checkbox" name="radio" id="politicas" required />
								<span class="checkmark"></span>
								<div id="epoliticas" class="invalid-feedback">Para enviar la información debe aceptar nuestras políticas</div>
							</label>
						</div>
						<div class="col-md-5">
							<div class="btn-rectangulo btn-rectangulo-verde">
								<a href="javascript:;" onclick="enviar()" style="color:white;text-decoration:none;"><span>Registrarse</span><i class="icon i-arrow-large-right"></i></a>
							</div>
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>
	<div class="b-height60"></div>
</section>
<script>
function validamail(email){var re = /^(([^<>()\[\]\\.,;:\s@"]+(\.[^<>()\[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;return re.test(email);}
function is_empty(x){return ((typeof x == 'undefined')||(x == null)||(x == false)||(x.length == 0)||(x == 0)||(x == "")||(x.replace(/\s/g,"") == "")||(!/[^\s]/.test(x))||(/^\s*$/.test(x)));}
function enviar(){
	var err=0;$(".is-invalid").removeClass("is-invalid");$(".invalido").removeClass("invalido");$('#btenviar').html('Enviando...');$('#btenviar').attr('disabled');$('#wlf').hide();
	$('#epoliticas').hide()

	if(is_empty($("#nombre").val())){if(err==0){var upa=$("#nombre").data('pa');if(!is_empty(upa)){eval(upa+'.show()');}$("#nombre").focus();}err++;$("#nombre").addClass("is-invalid");}

	if(is_empty($("#email").val())){if(err==0){var upa=$("#email").data('pa');if(!is_empty(upa)){eval(upa+'.show()');}$("#email").focus();}err++;$("#email").addClass("is-invalid");}
	if(!validamail($("#email").val())){if(err==0){var upa=$("#email").data('pa');if(!is_empty(upa)){eval(upa+'.show()');}$("#email").focus();}err++;$("#email").addClass("is-invalid");}

	if(is_empty($("#empresa").val())){if(err==0){var upa=$("#empresa").data('pa');if(!is_empty(upa)){eval(upa+'.show()');}$("#empresa").focus();}err++;$("#empresa").addClass("is-invalid");}

	if(is_empty($("#celular").val())){if(err==0){var upa=$("#celular").data('pa');if(!is_empty(upa)){eval(upa+'.show()');}$("#celular").focus();}err++;$("#celular").addClass("is-invalid");}

	if(is_empty($("#ocupacion").val())){if(err==0){var upa=$("#ocupacion").data('pa');if(!is_empty(upa)){eval(upa+'.show()');}$("#ocupacion").focus();}err++;$("#ocupacion").addClass("is-invalid");}

	if($("#politicas:checked").length==0){if(err==0)$("#politicas").focus();err++;$(".checkmark").addClass("invalido");$('#epoliticas').show();}

	if(err==0){
		$('#registronoticias').submit();
	}else{
		$('#btenviar').html('<i class="fa-regular fa-floppy-disk"></i> GUARDAR Y ENVIAR').removeAttr('disabled');
	}
}
</script>->

<?php while(!$rssqlnuevo->EOF){ ?>
	<div class="b-height30"></div>
	<section class="cont-int">
		<div class="container">
			<div class="b-width80 box-center">
				<div class="row">
					<div class="col-sm-12">
						<div class="subtInt">
							<h2><?php echo $rssqlnuevo->fields["titulo"];  ?></h2>
							<h3><?php echo $rssqlnuevo->fields["subtitulo"];  ?></h3>
							<span class="lineInt BackintVerde1"></span>
						</div>
						<!-- contenido ingles / español ===-->
						<div class="b-height15"></div>
						<?php if($rssqlnuevo->fields["texto1en"] != ""){ ?>
							<ul class="nav proycidioma" id="pills-tab" role="tablist">
								<li class="nav-item btn-circulo btn-circulo-idioma btn-circulo-idioma-verde" role="presentation">
									<button role="button" class="inglesEspanol active" id="pills-qsesp-tab" data-toggle="pill" href="#pills-qsesp" role="tab" aria-controls="pills-qsesp" aria-selected="true" data-targetidioma="esp">
										<i class="icon i-esp"></i>
									</button>
								</li>
								<li class="btn-circulo btn-circulo-idioma btn-circulo-idioma-verde" role="presentation">
									<button role="button" class="inglesEspanol" id="pills-qseng-tab" data-toggle="pill" href="#pills-qseng" role="tab" aria-controls="pills-qseng" aria-selected="false" data-targetidioma="eng">
										<i class="icon i-eng"></i>
									</button>
								</li>
							</ul>
						<?php } ?>
						<div class="b-height10"></div>
					</div>
				</div>
				<div class="row">
					<div class="col-sm-12">
						<div class="tab-content" id="pills-tabContent" style="border: 0;">
							<div class="tab-pane fade show active" id="pills-qsesp" role="tabpanel" aria-labelledby="pills-qsesp-tab">
								<?php echo $rssqlnuevo->fields["texto1"]; ?>
							</div>

							<?php if($rssqlnuevo->fields["texto1en"] != ""){ ?>
								<div class="tab-pane fade" id="pills-qseng" role="tabpanel" aria-labelledby="pills-qseng-tab">
									<?php echo $rssqlnuevo->fields["texto1en"]; ?>
								</div>
							<?php } ?>
						</div>
					</div>
				</div><!-- 80% =======-->
			</div><!-- fin container =======-->
	</section>
	<div class="b-height15"></div>
	<section>
		<div class="container">
			<div class="b-width80 box-center">
				<?php if($rssqlnuevo->fields["img"] != ""){ ?><img src="<?php echo $rssqlnuevo->fields["img"]; ?>" title="<?php echo $rssqlnuevo->fields["alt1"]; ?>" alt="<?php echo $rssqlnuevo->fields["alt1"]; ?>" class="img-fluid"> <?php } ?>
				<div class="d-flex justify-content-around">
					<!-- boton ver completo verde -->
					<!--<div class="c-btnagrandar d-flex align-items-center">
						<p class="txt-verde">Ver</p>
						<div class="btn-circulo btn-circulo-verde">
							<a href="#">
								<i class="icon i-arrow-short-down"></i>
							</a>
						</div>
					</div> -->
				</div>
			</div><!-- 80% =======-->
		</div><!-- fin container =======-->
	</section>
	<div class="b-height30"></div>

<?php $rssqlnuevo->MoveNext();
} ?>
<!-- Afiliese  -->
<section>
	<div class="container-fluid sinespa">
		<div class="b-height15"></div>
		<div class="imgfoot">
			<div class="container">
				<div class="anc85">
					<div class="box-texto-foot">
						<div class="texto-t">
							<span><?php $rssql->MoveNext();
									echo $rssql->fields["titulo"]; ?></span>
							<p><?php echo $rssql->fields["subtitulo"]; ?></p>
						</div>
						<a href="<?php echo $vinculolafiliece; ?>" class="boton2"> <img src="assets/img/Grupo 4616.png"></a>
					</div>
				</div>
			</div>
			<?php $banners->MoveNext();
			if($banners->fields["estado"] == 1){ ?>
				<a href="<?php echo $banners->fields["vinculo"]; ?>"> <img src="<?php
																				echo $banners->fields["img"]; ?>" title="<?php echo $banners->fields["alt1"]; ?>" alt="<?php echo $banners->fields["alt1"]; ?>" class="back-imgboot"></a>
			<?php } ?>
		</div>
	</div>
</section>