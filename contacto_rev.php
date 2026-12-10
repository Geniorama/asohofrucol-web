<?php
$bannershome = $db->Execute("SELECT * FROM bannersHome WHERE seccion=10 AND estado=1");
$rssql = $db->Execute("SELECT * FROM contenidos WHERE seccion=10");
$direcciones = $db->Execute("SELECT departamentos.codigo FROM directoriooficinas LEFT JOIN departamentos ON departamentos.id=directoriooficinas.departamento_id WHERE directoriooficinas.estado=1");
$directorios = $db->Execute("SELECT DISTINCT dependencia FROM asodirectorios WHERE estado=1");
$rssqlnuevo = $db->Execute("SELECT * FROM contenidos WHERE seccion=10 AND estado=1 AND nuevocontenido=1");
?>

<!--<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">-->
<style>
	.iframe-container {
		position: relative;
		width: 90%;
		margin: 0 auto;
	}

	.iframe-container iframe {
		width: 100%;
		min-height: 100px;
		border: none;
		display: block;
	}

	.accordion-button {
		cursor: pointer;
		margin: 5px;
		padding: 10px;
		text-align: center;
		background-color: #00B300;
		color: white;
		border: none;
		outline: none;
		width: auto;
		display: inline-block;
	}

	.accordion-button.active {
		background-color: #00b300;
		font-weight: bold;
		color: white;
	}

	.accordion-button:focus {
		outline: none;
	}

	.accordion-content {
		display: none;
		overflow: hidden;
		background-color: white;
	}

	.accordion-container {
		display: flex;
		justify-content: center;
		margin-bottom: 20px;
	}

	#PQRSD {
		padding-bottom: 20px;
		margin-bottom: 0;
	}

	#directorioC {
		margin-top: 20px;
	}

	/*stilos para tabla de extensiones*/

	.contenedor-tabla {
		width: 100%;
		overflow: hidden;
	}

	.tabla-contacto {
		width: 100%;
		border-collapse: separate;
		border-spacing: 0;
		margin-top: 20px;
		border-radius: 12px;
		overflow: hidden;
		box-shadow: 0 2px 8px rgba(0, 0, 0, .08);
		font-size: 14px;
	}

	.tabla-contacto thead {
		background: #00CE7B;
		color: #fff;
	}

	.tabla-contacto th,
	.tabla-contacto td {
		padding: 12px 8px;
		text-align: center;
		vertical-align: middle;
	}

	.tabla-contacto td {
		background: #fff;
		border-bottom: 1px solid #eaeaea;
	}

	.tabla-contacto tbody tr:nth-child(even) td {
		background: #F5FCF8;
	}

	.tabla-contacto tbody tr:hover td {
		background: #E9FFF4;
		transition: .3s;
	}

	.ext {
		font-weight: 700;
		width: 15%;
		white-space: nowrap;
	}

	.proceso {
		width: 35%;
	}
</style>
<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-8JE9E6WFTB"></script>
<script>
	window.dataLayer = window.dataLayer || [];

	function gtag() {
		dataLayer.push(arguments);
	}
	gtag('js', new Date());
	gtag('config', 'G-8JE9E6WFTB');
</script>
<meta name="description" content="Contamos con una sede nacional para atender las necesidades de los productores de frutas y hortalizas.">
<meta name="keywords" content="Contáctenos,Oficina Central,Consultas,Directorio">

<section class="bloq-sup">
	<div class="b-height30"></div>
	<div class="box-titulo">
		<div class="container">
			<div class="b-width85 box-center">
				<div class="row ttGrand">
					<div class="col-sm-6">
						<div class="row">
							<div class="col-4 col-md-4 align-self-center rectborder">
								<img src="<?php echo $rssql->fields["img"]; ?>" title="<?php echo $rssql->fields["alt1"]; ?>" alt="<?php echo $rssql->fields["alt1"]; ?>" class="img-fluid">
							</div>
							<div class="col-8 col-md-8 align-self-center">
								<h2 class="color-contacto"><?php echo $rssql->fields["titulo"]; ?></h2>
							</div>
						</div>
					</div>
					<div class="col-sm-5 offset-sm-1 align-self-center">
						<p><?php echo $rssql->fields["subtitulo"]; ?></p>
					</div>
				</div>
			</div><!-- 85% =======-->
		</div><!-- fin container =======-->
	</div>
	<div class="b-height30"></div>
	<?php if ($bannershome->fields["estado"] == 1) { ?>
		<a target="_blank" href="<?php echo $bannershome->fields["vinculo"]; ?>"><img src="<?php echo $bannershome->fields["img"]; ?>" title="<?php echo $bannershome->fields["alt1"]; ?>" alt="<?php echo $bannershome->fields["alt1"]; ?>" class="d-block w-100 contactomb"></a>
	<?php } ?>
</section>

<section class="menuInt">
	<div class="container-fluid sinespa">
		<div class="row" style="--bs-gutter-x: 0rem !important;">
			<div class="col-6 col-sm sinespa"><a class="submenuint menucontacto activeMenucontacto" href="#oficina">Dónde estamos</a></div>
			<!--<div class="col-6 col-sm sinespa"><a class="submenuint menucontacto item2" href="#oficina">Oficina central</a></div>-->
			<div class="col-6 col-sm sinespa"><a class="submenuint menucontacto item3" href="#PQRSD">PQRSD</a></div>
			<div class="col-6 col-sm sinespa"><a class="submenuint menucontacto item4" href="#directorioC">Directorio</a></div>
		</div>
	</div><!-- fin container =======-->
</section>
<!--<div class="b-height60"></div>

<a id="donde"></a> ====Inicio Seccion mapa de oficinas oculto=====
<section>
	<div class="container">
		<div class="b-width80 box-center">
			<a id="directorio"></a>
			<div class="row align-items-center">
				<div class="col-sm-8">
					<div class="intitulo middle">
						<img src="assets/img/contacto/contacto(de).png" class="img-fluid">
						<h2 class="color-contacto"><?php $rssql->MoveNext();
													echo $rssql->fields["titulo"]; ?></h2>
					</div>
				</div>
				<div class="col-sm-4">
					<img src="<?php echo $rssql->fields["img"];  ?>" class="img-fluid box-center">
				</div>
			</div>
			<div class="b-height15"></div>
		</div>
	</div>
</section>

 <section>
	<div class="mapa-interac" style="position: relative;">
		<img src="assets/img/quieneSomos/icon_mano.png" class="img-fluid mobil box-center">
		<div class="b-height15 mobil"></div>
		<div style="width: 100%; height: 600px" id="map">

		</div>

		<div class="box-mapa" style="display:none">
			<h3 class="textgrandcollp limon text-left" id="mapadir">Meta</h3>
			<ul class="list-bloque">
				<li>
					<img src="assets/img/pnfh/cf1.png" class="img-fluid iconomap">
					<div class="btextmap">
						<p><strong>Nombre</strong></p>
						<span id="nombredir">Luz Adriana Sarria Osorio</span>
					</div>
				</li>
				<li>
					<img src="assets/img/pnfh/cf1.png" class="img-fluid iconomap">
					<div class="btextmap">
						<p><strong>Dirección</strong></p>
						<span id="direcciondir">Carrera 11 No. 13 A-19 Apto 102</span>
					</div>
				</li>
				<li>
					<img src="assets/img/pnfh/cf1.png" class="img-fluid iconomap">
					<div class="btextmap">
						<p><strong>Celular</strong></p>
						<span id="celulardir">313-2831082</span>
					</div>
				</li>
				<li>
					<img src="assets/img/pnfh/cf1.png" class="img-fluid iconomap">
					<div class="btextmap">
						<p><strong>E-mail</strong></p>
						<span id="emaildir">luzsarria@gmail.com</span>
					</div>
				</li>
			</ul>
		</div>
	</div>
</section> ====Fin Seccion mapa de oficinas oculto===== -->
<div class="b-height45"></div>

<a id="oficina"></a>
<section>
	<div class="container">
		<div class="b-width80 box-center">
			<a id="directorio"></a>
			<div class="row align-items-center">
				<div class="col-sm-12">
					<div class="intitulo middle">
						<img src="/assets/img/contacto/contacto(oc).png" class="img-fluid" />
						<h2 class="color-contacto">Oficina Central</h2>
					</div>
				</div>
			</div>
			<div class="b-height15"></div>
		</div>
	</div>
</section>
<div class="b-height20"></div>

<section>
	<img src="assets/img/contacto/imag_10_contactenos_2_oficina_desktop.jpg" class="img-fluid imgfull mobil">
	<div class="container">
		<div class="b-width80 box-center">
			<div class="row">
				<div class="col-sm-6 sinmgMobil">
					<div class="imgprograma-comercio" style="position: relative;">
						<img src="assets/img/contacto/imag_10_contactenos_2_fondooficina_618x442.png" alt="Un productor abraza a su burro, mientras que éste hala una carga." title="Un productor abraza a su burro, mientras que éste hala una carga." class="img1py">
						<div class="b-width85">
							<img src="assets/img/contacto/imag_10_contactenos_2_oficina_desktop.jpg" alt="Un productor abraza a su burro, mientras que éste hala una carga." title="Un productor abraza a su burro, mientras que éste hala una carga." class="img-fluid imgfull pc">
						</div>
					</div>
				</div>
				<div class="col-sm-6 align-self-center">
					<div class="subtInt mobil">
						<div class="b-height15"></div>
						<h2>Dónde estamos</h2>
						<span class="lineInt back-color-contacto"></span>
						<div class="b-height15"></div>
					</div>
					<div class="row">
						<div class="col-4 align-self-center">
							<img src="<?php $rssql->MoveNext();
										echo $rssql->fields["img"]; ?>" title="<?php echo $rssql->fields["alt1"]; ?>" alt="<?php echo $rssql->fields["alt1"]; ?>" class="img-fluid" />
						</div>
						<div class="col-8 align-self-center">
							<div class="subtInt">
								<h2 class="pc"><?php echo $rssql->fields["titulo"]; ?></h2>
								<span class="lineInt back-color-contacto pc"></span>
								<div class="b-height15"></div>
								<p class="texparrafo"><?php echo $rssql->fields["subtitulo"]; ?></p>
							</div>
						</div>
					</div>
					<div class="b-height30"></div>
					<div class="subtInt mobil">
						<div class="b-height15"></div>
						<h2>Nuestros teléfonos</h2>
						<span class="lineInt back-color-contacto"></span>
						<div class="b-height15"></div>
					</div>
					<div class="row">
						<div class="col-4 align-self-center">
							<img src="<?php $rssql->MoveNext();
										echo $rssql->fields["img"]; ?>" title="<?php echo $rssql->fields["alt1"]; ?>" alt="<?php echo $rssql->fields["alt1"]; ?>" class="img-fluid">
						</div>
						<div class="col-8 align-self-center">
							<div class="subtInt">
								<h2 class="pc"><?php echo $rssql->fields["titulo"]; ?></h2>
								<span class="lineInt back-color-contacto pc"></span>
								<div class="b-height15"></div>
								<p class="texparrafo tamanoog"><?php echo $rssql->fields["subtitulo"]; ?></p>

								<style>

								</style>

								<div class="contenedor-tabla">

									<table class="tabla-contacto">

										<thead>
											<tr>
												<th>Ext</th>
												<th>Proceso</th>
												<th>Ext</th>
												<th>Proceso</th>
											</tr>
										</thead>

										<tbody>
											<tr>
												<td class="ext">1100</td>
												<td>Recepción</td>
												<td class="ext">1106</td>
												<td>Gestión Documental</td>
											</tr>
											<tr>
												<td class="ext">1101</td>
												<td>Desarrollo Gremial</td>
												<td class="ext">1107</td>
												<td>Recaudo Información</td>
											</tr>
											<tr>
												<td class="ext">1102</td>
												<td>Comunicaciones</td>
												<td class="ext">1108</td>
												<td>Recaudo Reportes</td>
											</tr>
											<tr>
												<td class="ext">1103</td>
												<td>Contabilidad</td>
												<td class="ext">1109</td>
												<td>Thumano Solicitudes</td>
											</tr>
											<tr>
												<td class="ext">1104</td>
												<td>Jurídica</td>
												<td class="ext">1110</td>
												<td>Thumano Verificaciones</td>
											</tr>
											<tr>
												<td class="ext">1105</td>
												<td>Formulación</td>
												<td class="ext">1111</td>
												<td>Tesorería</td>
											</tr>
										</tbody>

									</table>

								</div>

							</div>





						</div>
					</div>
				</div>
			</div>
		</div>
	</div><!-- 80% =======-->
	</div>
</section>
<div class="b-height15"></div>

<section>
	<div class="container">
		<div class="b-width80 box-center">
			<a id="directorio"></a>
			<div class="row align-items-center">
				<div class="col-sm-12">
					<div class="intitulo middle">
						<img src="/assets/img/contacto/contacto(pq).png" class="img-fluid" />
						<h2 class="color-contacto">PQRSD</h2>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<a id="PQRSD"></a>
<div class="boxgrisamigos">
	<div class="container-fluid mt-5">
		<div class="accordion-container">
			<button class="accordion-button" id="btnOne" onclick="showContent('contentOne', this)">Registre PQRS</button>
			<button class="accordion-button" id="btnTwo" onclick="showContent('contentTwo', this)">Consulte PQRS</button>
		</div>

		<div id="contentOne" class="accordion-content">
			<div class="iframe-container">
				<iframe id="iframePqrs" src="https://www.asohofrucol.com.co/pqrs" frameborder="0"></iframe>
			</div>
		</div>

		<div id="contentTwo" class="accordion-content">
			<div class="iframe-container">
				<iframe id="iframeSearch" src="https://www.asohofrucol.com.co/search" frameborder="0"></iframe>
			</div>
		</div>
	</div>
</div>
<div class="b-height15"></div>
<script>
	function validamail(email) {
		var re = /^(([^<>()\[\]\\.,;:\s@"]+(\.[^<>()\[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
		return re.test(email);
	}

	function is_empty(x) {
		return ((typeof x == 'undefined') || (x == null) || (x == false) || (x.length == 0) || (x == 0) || (x == "") || (x.replace(/\s/g, "") == "") || (!/[^\s]/.test(x)) || (/^\s*$/.test(x)));
	}

	function enviar() {
		var err = 0;
		$(".is-invalid").removeClass("is-invalid");
		$(".invalido").removeClass("invalido");
		$('#btenviar').html('Enviando...');
		$('#btenviar').attr('disabled');
		$('#wlf').hide();
		$('#epoliticas').hide()

		if (is_empty($("#nombre").val())) {
			if (err == 0) {
				var upa = $("#nombre").data('pa');
				if (!is_empty(upa)) {
					eval(upa + '.show()');
				}
				$("#nombre").focus();
			}
			err++;
			$("#nombre").addClass("is-invalid");
		}

		if (is_empty($("#documento").val())) {
			if (err == 0) {
				var upa = $("#documento").data('pa');
				if (!is_empty(upa)) {
					eval(upa + '.show()');
				}
				$("#documento").focus();
			}
			err++;
			$("#documento").addClass("is-invalid");
		}

		if (is_empty($("#email").val())) {
			if (err == 0) {
				var upa = $("#email").data('pa');
				if (!is_empty(upa)) {
					eval(upa + '.show()');
				}
				$("#email").focus();
			}
			err++;
			$("#email").addClass("is-invalid");
		}
		if (!validamail($("#email").val())) {
			if (err == 0) {
				var upa = $("#email").data('pa');
				if (!is_empty(upa)) {
					eval(upa + '.show()');
				}
				$("#email").focus();
			}
			err++;
			$("#email").addClass("is-invalid");
		}

		if ($("#categoria").val() == 'Seleccione') {
			if (err == 0) {
				var upa = $("#categoria").data('pa');
				if (!is_empty(upa)) {
					eval(upa + '.show()');
				}
				$("#categoria").focus();
			}
			err++;
			$("#categoria").addClass("is-invalid");
		}

		if (is_empty($("#mensaje").val())) {
			if (err == 0) {
				var upa = $("#mensaje").data('pa');
				if (!is_empty(upa)) {
					eval(upa + '.show()');
				}
				$("#mensaje").focus();
			}
			err++;
			$("#mensaje").addClass("is-invalid");
		}

		if ($("#politicas:checked").length == 0) {
			if (err == 0) $("#politicas").focus();
			err++;
			$(".checkmark").addClass("invalido");
			$('#epoliticas').show();
		}

		if (err == 0) {
			$('#contactoform').submit();
		} else {
			$('#btenviar').html('<i class="fa-regular fa-floppy-disk"></i> GUARDAR Y ENVIAR').removeAttr('disabled');
		}
	}
</script>

<a id="directorioC"></a>
<section>
	<div class="container">
		<div class="b-width80 box-center">
			<a id="directorio"></a>
			<div class="row align-items-center">
				<div class="col-sm-8">
					<div class="intitulo middle">
						<img src="assets/img/contacto/contacto(d).png" class="img-fluid">
						<h2 class="color-contacto">Directorio</h2>
					</div>
				</div>
			</div>
			<div class="b-height30"></div>
		</div>
	</div>
</section>

<section>
	<div class="container">
		<div class="b-width80 box-center">

			<div class="copt">
				<span class="textgrandcollp color-contacto t-r">
					Directorio Asociación Hortifrutícola de Colombia -ASOHOFRUCOL-
				</span>

				<?php
				$dd = 1;
				while (!$directorios->EOF) {
					$directorios1 = $db->Execute("SELECT * FROM asodirectorios WHERE estado=1 AND dependencia like '" . $directorios->fields["dependencia"] . "'");

				?>
					<div class="c-coll collTnt bordertop">
						<div class="row sinespa">
							<div class="col-sm-11 col-10 align-self-center sinespa">
								<div class="middle">
									<img src="assets/img/contacto/hojita-contacto.png" class="img-fluid">
									<span style="margin-left: 10px;"><?php echo $directorios1->fields["dependencia"]; ?></span>
								</div>
							</div>
							<div class="col-1 align-self-center">
								<div class="btn-circulo btn-circulo-masmenos btn-circulo-cian">
									<button role="button" class="btn-coll" data-targetcoll="btncontacto<?php echo $dd; ?>"></button>
								</div>
							</div>
						</div>
						<div id="btncontacto<?php echo $dd; ?>" class="contenido mostrarInt" style="visibility: visible;">
							<?php while (!$directorios1->EOF) { ?>
								<div class="b-height15"></div>
								<div class="b-width95 mgcontacto box-junta">
									<div class="row">
										<div class="col-sm-6">
											<p class="teleyt"><strong class="color-contacto">Cargo:</strong> <?php echo utf8_encode($directorios1->fields["cargo"]); ?></p>
										</div>
										<div class="col-sm-6">
											<p class="teleyt"><strong class="color-contacto">Correo electrónico:</strong> <?php echo $directorios1->fields["email"]; ?></p>
										</div>
										<div class="col-sm-6">
											<p class="teleyt"><strong class="color-contacto">Nombre:</strong> <?php echo utf8_encode($directorios1->fields["nombre"]); ?></p>
										</div>
										<div class="col-sm-6">
											<p class="teleyt"><strong class="color-contacto">Ciudad:</strong> <?php echo $directorios1->fields["ciudad"]; ?></p>
										</div>
										<div class="col-sm-6">
											<p class="teleyt"><strong class="color-contacto">Teléfono:</strong> <?php echo $directorios1->fields["telefono"]; ?></p>
										</div>
										<div class="col-sm-6">
											<p class="teleyt"><strong class="color-contacto">Extensión:</strong><?php echo $directorios1->fields["extension"]; ?></p>
										</div>
										<div class="col-sm-5">
											<p class="teleyt"><strong class="color-contacto">Dirección:</strong><?php echo $directorios1->fields["direccion"]; ?></p>
										</div>
									</div>
								</div>
							<?php $directorios1->MoveNext();
							} ?>
						</div>
					</div>

				<?php $dd++;
					$directorios->MoveNext();
				} ?>
			</div>

			<!--	<div class="espaciointernotabla">
				<div class="d-flex align-items-center">
					<p class="color-contacto mb-0"><strong>Ver más </strong></p>
					<div class="btn-circulo-solido btn-circulo-solido-cian">
						<button role="button">
							<i class="icon i-ver-mas"></i>
						</button>
					</div>
				</div>
			</div> -->
		</div>
	</div>
</section>
<div class="b-height45"></div>
<?php while (!$rssqlnuevo->EOF) { ?>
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
						<?php if ($rssqlnuevo->fields["texto1en"] != "") { ?>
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

							<?php if ($rssqlnuevo->fields["texto1en"] != "") { ?>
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
				<?php if ($rssqlnuevo->fields["img"] != "") { ?><img src="<?php echo $rssqlnuevo->fields["img"]; ?>" title="<?php echo $rssqlnuevo->fields["alt1"]; ?>" alt="<?php echo $rssqlnuevo->fields["alt1"]; ?>" class="img-fluid"> <?php } ?>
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
<section>
	<div class="container-fluid sinespa">
		<div class="b-height15"></div>
		<div class="imgfoot">
			<div class="container">
				<div class="anc85">
					<div class="box-texto-foot">
						<div class="texto-t">
							<span>Trabajamos<br>para fortalecer</span>
							<p>el sector <br>hortifrutícola</p>
						</div>
						<a href="<?php echo $vinculolafiliece; ?>" class="boton2"> <img src="assets/img/Grupo 4616.png"></a>
					</div>
				</div>
			</div>
			<img src="assets/img/quieneSomos/backfoot-qs.png" class="back-imgboot">
		</div>
	</div>
</section>
<div class="clearfix"></div>
<script>
	$(function() {

		var mapa1 = $('#map').vectorMap({
			map: 'co_merc',
			series: {
				regions: [{
					values: {
						<?php while (!$direcciones->EOF) {
							echo "'" . $direcciones->fields["codigo"] . "': '#b4e817',";
							$direcciones->MoveNext();
						} ?>
					},
					attribute: 'fill'
				}]
			},
			onRegionClick: function(event, code) {
				var name = (code);
				//alert(name);

				$.ajax({
					type: "POST",
					url: "traerdatodirectorio.php",
					data: "codigo=" + name,

					success: function(datos) {
						var arr = datos.split('&');

						//alert(datos);
						$(".box-mapa").show();
						$("#nombredir").html(arr[0]);
						$("#direcciondir").html(arr[1]);
						$("#celulardir").html(arr[2]);
						$("#emaildir").html(arr[3]);
						$("#mapadir").html(arr[4]);
					}
				});
			}
		});
	});
</script>
<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
<script>
	function resizeIframe(iframe) {

		if (!iframe) return;

		try {

			const doc = iframe.contentWindow.document;
			const body = doc.body;
			const html = doc.documentElement;
			const height = Math.max(
				body.scrollHeight,
				html.scrollHeight
			);

			if (height > 100) {
				iframe.style.height = height + "px";
			}

		} catch (e) {
			console.log(e);
		}
	}

	function stabilizeIframe(iframe) {

		let attempts = 0;
		let lastHeight = 0;
		let stableCount = 0;

		const timer = setInterval(function() {

			try {

				const doc = iframe.contentWindow.document;
				const currentHeight = Math.max(
					doc.body.scrollHeight,
					doc.documentElement.scrollHeight
				);

				if (Math.abs(currentHeight - lastHeight) < 3) {
					stableCount++;

				} else {
					stableCount = 0;
					iframe.style.height =
						currentHeight + "px";
					lastHeight = currentHeight;
				}

				// detener si se estabilizó
				if (stableCount >= 3) {
					clearInterval(timer);
				}

				attempts++;

				if (attempts >= 20) {

					clearInterval(timer);

				}

			} catch (e) {
				clearInterval(timer);
			}

		}, 1000);
	}

	function showContent(contentId, button) {

		$('.accordion-content').hide();
		$('#' + contentId).show();
		$('.accordion-button')
			.removeClass('active');
		$(button)
			.addClass('active');

		setTimeout(function() {

			const iframe =
				$('#' + contentId + ' iframe')[0];

			if (iframe) {
				resizeIframe(iframe);
				stabilizeIframe(iframe);
			}

		}, 500);
	}

	$(document).ready(function() {

		const iframes =
			document.querySelectorAll(
				'.iframe-container iframe'
			);

		iframes.forEach(function(iframe) {

			iframe.onload = function() {
				resizeIframe(iframe);
				stabilizeIframe(iframe);
			};
		});

		showContent(
			'contentOne',
			$('#btnOne')
		);
	});
</script>