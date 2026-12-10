<?php
$bannershome = $db->Execute("SELECT * FROM bannersHome WHERE seccion=10 AND estado=1");
$rssql = $db->Execute("SELECT * FROM contenidos WHERE seccion=10");
//$direcciones = $db->Execute("SELECT departamentos.codigo FROM directoriooficinas LEFT JOIN departamentos ON departamentos.id=directoriooficinas.departamento_id WHERE directoriooficinas.estado=1");
//$directorios = $db->Execute("SELECT DISTINCT dependencia FROM asodirectorios WHERE estado=1");
//$rssqlnuevo = $db->Execute("SELECT * FROM contenidos WHERE seccion=10 AND estado=1 AND nuevocontenido=1");



?>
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
<section class="bloq-sup">
	<div class="b-height10"></div>
	<div class="box-titulo">
		<div class="container">
			<div class="b-width85 box-center">
				<div class="row ttGrand">
					<div class="col-sm-12">
						<div class="row">
							<div class="col-2 col-md-2 align-self-center rectborder">
								<img src="<?php echo $rssql->fields["img"]; ?>" class="img-fluid">
							</div>
							<div class="col-8 col-md-8 align-self-center">
								<h2 class="color-contacto">Política de privacidad y condiciones de uso</h2>
							</div>
						</div>
					</div>
					<!--<div class="col-sm-5 offset-sm-1 align-self-center">
						<p><?php echo $rssql->fields["subtitulo"]; ?></p>
					</div>-->
				</div>
			</div><!-- 85% =======-->
		</div><!-- fin container =======-->
	</div>
	<div class="b-height20"></div>
	<a target="_blank" href="<?php echo $bannershome->fields["vinculo"]; ?>"><img src="assets/img/banner1.jpg" class="d-block w-100 contactomb"></a>
	<!--<?php if ($bannershome->fields["estado"] == 1) { ?>
		<a target="_blank" href="<?php echo $bannershome->fields["vinculo"]; ?>"><img src="<?php echo $bannershome->fields["img"]; ?>" class="d-block w-100 contactomb"></a>
	<?php } ?>imagen caargada por admin-->
</section>

<!-- Acordeon =======-->
<div class="b-height30"></div>
<section>
	<div class="container">
		<div class="b-width80 box-center">
			<a id="directorio"></a>
			<div class="row align-items-center">
				<div class="col-sm-30">
					<div class="intitulo middle">
						<img src="assets/img/fnfh/leaves-green.png" class="img-fluid">
						<h2 class="color-contacto">Entidades de vigilancia y control</h2>
					</div>
					<div class="col-sm-30 offset-sm-30 align-self-center">
						<p style="text-align:justify">
							La Asociación Hortifrutícola de Colombia – ASOHOFRUCOL como administrador del Fondo Nacional de Fomento Hortifrutícola – FNFH,
							en cumplimiento de la Ley 1712 de 2014 “Ley de transparencia y del derecho de acceso a la información pública nacional.” y demás normas concordantes,
							proporciona y facilita el acceso a la información en los términos más amplios posibles y a través de los medios amparados por ley.<br>
							Por tanto, las entidades que la vigilan y los mecanismos de supervisión para ASOHOFRUCOL son:</p>
					</div>
					<section>
						<div class="accordion" id="accordionExample">
							<div class="card">
								<div class="accordion-item" role="tab" id="headingOne">
									<h2 class="accordion-header">
										<button class="btn btn-collapsed" type="button" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
											MINISTERIO DE AGRICULTURA Y DESARROLLO RURAL 
										</button>
									</h2>
								</div>

								<div id="collapseOne" class="collapse" aria-labelledby="headingOne" data-parent="#accordionExample">
									<div class="card-body">
										<h6><strong>Dependencia</strong></h6>
										<p style="text-align:justify">El MADR realiza la evaluación, control e inspección de los programas y proyectos que se desarrollen con los recursos de la cuota. Verifica los informes obtenidos y su inversión.</p>
										<p>• Viceministerio De Desarrollo Rural.<br>
											• Dirección De Cadenas Agrícolas Y Forestales.</p>
										<h6><strong>Tipo de Control</strong></h6>
										<p>Evaluación, control e inspección de los programas y proyectos; vigilancia administrativa.</p>
										<p>• Mecanismo De Control Externo.</p>
										<h6><strong>Normatividad</strong></h6>
										<p>• Art. 13 Ley 118 de 1994 <br>
											• Art. 5 Decreto 2025 de 1996 (Art. 2.10.1.2.1. Decreto 1071 de 2015)
										</p>
										<h6><strong>Datos de Contacto</strong></h6>
										<p>Dirección: Edificio Pedro A. López. Avenida Jimenez N°. 7A - 17 Bogotá D.C.<br>
											Teléfono: (+57) 601 2543300<br>
											Correo electrónico: <a href="mailto: atencionalciudadano@minagricultura.gov.co">atencionalciudadano@minagricultura.gov.co</a><br>
											Enlace sitio web: <a href="https://www.minagricultura.gov.co/paginas/default.aspx" target="_blank">Ingrese Aquí</a>
										</p>
									</div>
								</div>
							</div>
							<div class="card">
								<div class="accordion-item" role="tab" id="headingTwo">
									<h2 class="accordion-header">
										<button class="btn btn-collapsed" type="button" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
											CONTRALORÍA GENERAL DE LA REPÚBLICA
										</button>
									</h2>
								</div>

								<div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionExample">
									<div class="card-body">
										<h6><strong>Dependencia</strong></h6>
										<p style="text-align:justify">La CGR ejerce el control fiscal de las contribuciones parafiscales, de conformidad con las disposiciones legales y adecuado a las normas que regulan cada Fondo particular.</p>
										<p>• Contraloría Delegada Para El Sector Agropecuario.</p>
										<h6><strong>Tipo de Control</strong></h6>
										<p>Control Fiscal.</p>
										<p>• Mecanismo De Control Externo.</p>
										<h6><strong>Normatividad</strong></h6>
										<p>• Art. 10 Ley 118 de 1994 <br>
											• Art. 5 Decreto 2025 de 1996 (Art. 2.10.1.2.3. Decreto 1071 de 2015)
										</p>
										<h6><strong>Datos de Contacto</strong></h6>
										<p>Dirección: Cra 69 No. 44-35.<br>
											Teléfono: (+57 1) 601 5187000<br>
											Correo electrónico: <a href="mailto: cgr@contraloria.gov.co">cgr@contraloria.gov.co</a><br>
											Enlace sitio web: <a href="https://www.contraloria.gov.co" target="_blank">Ingrese Aquí</a>
										</p>
									</div>
								</div>
							</div>
							<div class="card">
								<div class="accordion-item" role="tab" id="headingThree">
									<h2 class="accordion-header">
										<button class="btn btn-collapsed" type="button" data-toggle="collapse" data-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
											INTERNATIONAL FINANCIAL ACCOUNTING SOLUTION S.A.S.
										</button>
									</h2>
								</div>

								<div id="collapseThree" class="collapse" aria-labelledby="headingThree" data-parent="#accordionExample">
									<div class="card-body">
										<h6><strong>Dependencia</strong></h6>
										<p style="text-align:justify">De conformidad con el Decreto 2025 de 1996 compilado en el Decreto 1071 de 2015 o cualquier norma que la modifique, sustituya o adicione,
											se implementa un mecanismo a través del cual se efectúa el seguimiento sobre el manejo de los recursos parafiscales.
											<br> En desarrollo de este seguimiento la auditoría interna verifica la correcta liquidación de las contribuciones parafiscales, su debido pago,
											recaudo y consignación, así como su administración, inversión y contabilización.
										</p>
										<h6><strong>Tipo de Control</strong></h6>
										<p>Auditoría Interna Del Fondo Nacional De Fomento Hortifrutícola - FNFH.</p>
										<p>• Mecanismo De Control Interno.</p>
										<h6><strong>Normatividad</strong></h6>
										<p>• Art. 1 Decreto 2025 de 1996 (Art. 2.10.1.1.1. Decreto 1071 de 2015)</p>
										<h6><strong>Datos de Contacto</strong></h6>
										<p>Dirección: Calle 97 No. 70 C 95.<br>
											Teléfono: 316 454 3013<br>
											Correo electrónico: <a href="mailto: ifrs@ifas.com.co">ifrs@ifas.com.co</a><br>
											Enlace sitio web: <a href="https://ifas.com.co/" target="_blank">Ingrese Aquí</a>
										</p>
									</div>
								</div>
							</div>
						</div>
					</section>
				</div>
			</div>
		</div>
	</div>
</section>
<!-- Fin Acordeon =======-->
<div class="b-height30"></div>
<section>
	<div class="container">
		<div class="b-width80 box-center">
			<a id="directorio"></a>
			<div class="row align-items-center">
				<div class="col-sm-30">
					<div class="intitulo middle">
						<img src="assets/img/fnfh/leaves-green.png" class="img-fluid">
						<h2 class="color-contacto">Politicas de Uso</h2>
					</div>
					<div>
						<P>El contenido de este sitio web está sujeto a las condiciones aquí expuestas. Los usuarios al acceder, navegar o usar este sitio, reconocen que han leído,
							entendido y se obligan a cumplir con estos términos, leyes y reglamentos. Si el usuario no está de acuerdo con la presente política de privacidad,
							le sugerimos abstenerse de utilizar este sitio web.</P>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<section>
	<div class="container">
		<div class="b-width80 box-center">
			<div class="copt">
				<span class="textgrandcollp color-contacto t-r">
					Política de derechos de autor y/o autorización de uso sobre los contenidos.
				</span>
				<div class="col-sm-30 offset-sm-30 align-self-center">
					<p>La Asociación Hortifrutícola de Colombia – ASOHOFRUCOL, como administrador del Fondo Nacional de Fomento Hortifrutícola – FNFH, es titular de todos los derechos
						sobre el software de este sitio web, así como de los derechos de propiedad industrial e intelectual referidos a los contenidos que en ella se incluyan, además
						se reserva todos los derechos de autor, incluidos los no mencionados en este documento.</p>

					<p>La propiedad intelectual sobre los contenidos del sitio web (textos, gráficos, logotipos, marcas, animaciones, sonidos y bases de datos, entre otros)
						o bien hacen parte del patrimonio de ASOHOFRUCOL – FNFH o, en su caso, su titularidad es de terceros que autorizaron el uso de estos en el sitio web
						o es información pública que se rige por las leyes de acceso a la información pública colombianas. Sin perjuicio de lo anterior, los nombres comerciales,
						marcas o signos distintivos que aparecen o a los que se hace alusión en el Sitio Web, pertenecen a sus respectivos propietarios y se encuentran protegidos
						por la legislación vigente al respecto. Los titulares de dichas marcas y logotipos se reservan el derecho de entablar las acciones legales que consideren
						convenientes para hacer valer sus derechos tanto en Colombia como en el exterior.</p>

					<p>Se prohíbe cualquier uso, transformación o explotación de los contenidos incluidos en el Sitio Web con finalidades comerciales o promocionales salvo autorización
						previa de ASOHOFRUCOL – FNFH; en cualquier caso, se prohíbe cualquier uso contrario a la ley y del Sitio Web para uso personal y comercial, en caso de ser utilizada,
						se deberá hacer mención de ASOHOFRUCOL – FNFH como fuente y propietaria, respetando las condiciones de uso de contenido.</p>

					<P>En todo caso, ASOHOFRUCOL al hacer uso de estas imágenes hará referencia a las fuentes oficiales de las mismas.</P>
				</div>
			</div>
			<div class="copt">
				<span class="textgrandcollp color-contacto t-r">
					Uso del sitio web por parte de los menores de edad.
				</span>
				<div class="col-sm-30 offset-sm-30 align-self-center">
					<p>Los usuarios menores de 18 años o incapaces no podrán registrarse por su propia cuenta para acceder a los servicios que presta el sitio web, sin el consentimiento de
						sus padres, tutores o curadores, según el caso.</p>

					<p>La Asociación Hortifrutícola de Colombia – ASOHOFRUCOL, como administrador del Fondo Nacional de Fomento Hortifrutícola – FNFH manifiesta, conforme a las disposiciones
						del código de la infancia y la adolescencia o de las leyes aplicables, que el objeto del sitio web no es atentar contra la moral, la salud física, ni mental de los menores de edad o incapaces,
						u obtener información confidencial e íntima del menor con el propósito de usarla en su contra. Los padres, tutores o curadores del usuario menor de edad o incapaz son
						responsables totalmente por la utilización que el usuario menor de edad o incapaz haga del sitio web.</p>
				</div>
			</div>
		</div>
	</div>
</section>
<div class="b-height60"></div>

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