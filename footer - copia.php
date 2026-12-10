<?php
$vinculos = $db->Execute("SELECT * FROM configuraciones");
$f = 0;
while (!$vinculos->EOF) {
	$arrvinculos[$f] = $vinculos->fields["vinculo"];
	$arrnombres[$f] = $vinculos->fields["nombre"];
	if ($f == 7 or $f == 8) {
		$arrvinculos[$f] = $vinculos->fields["archivo"];
	}
	$f++;
	$vinculos->MoveNext();
}
?>
<span class="ir-arriba"><img src="assets/img/Grupo-3689.png"></span>
<div class="box-foot">

	<div class="container">

		<div class="row">

			<div class="col-sm col-12">

				<div class="titufoot">

					<h2>Oficinas ASOHOFRUCOL</h2>

					<p>(57+1) 2810411 <br>

						Cra 10 No. 19-45 Piso 9<br>

						Bogotá, Colombia</p>

				</div>

			</div>

			<div class="col-sm col-6">

				<div class="titufoot">

					<h2>Síganos en</h2>

				</div>

				<ul class="redes-foot">

					<li>

						<a target="_blank" href="https://www.facebook.com/Asohofrucol/">

							<img src="assets/img/redes1.png">

						</a>

						<a target="_blank" href="https://www.instagram.com/asohofrucol/?hl=es-la">

							<img src="assets/img/redes2.png">

						</a>

					</li>

					<li>

						<a target="_blank" href="https://twitter.com/asohofrucol?lang=es">

							<img src="assets/img/redes3.png">

						</a>

						<a target="_blank" href="https://www.youtube.com/channel/UCYuOre8td4YFbEficjNAEMw">

							<img src="assets/img/redes4.png">

						</a>

					</li>

				</ul>

			</div>

			<div class="col-sm col-6">

				<div class="titufoot">

					<h2>Frutisitio</h2>

					<img src="assets/img/Grupo-2144.png" class="img-fluid">

				</div>

			</div>



			<div class="col-sm-5 col-12">

				<hr class="hrfoot mobil">

				<ul class="logo-footer">

					<li><a href="#"><img src="assets/img/logoF1.png" class="img-fluid"></a></li>

					<li><a href="#"><img src="assets/img/logoF2.png" class="img-fluid"></a></li>

					<br>

					<li><a href="http://asohofrucol.com.co/comasano"><img src="assets/img/logoF3.png" class="img-fluid"></a></li>

					<li><a href="http://asohofrucol.com.co/lamigos"><img src="assets/img/logoF4.png" class="img-fluid"></a></li>

				</ul>

			</div>

		</div>

		<hr class="hrfoot">

		<div class="row pc">

			<div class="col-sm">

				<ul class="menu-foot">

					<li><a href="quienes-somos">Quiénes somos</a></li>

					<li><a href="proyectos">Proyectos</a></li>

					<li><a href="pnfh">PNFH</a></li>

				</ul>

			</div>

			<div class="col-sm">

				<ul class="menu-foot">

					<li><a href="fnfh">FNFH</a></li>

					<li><a href="leyes">Ley de Transparencia</a></li>

					<li><a target="_blank" href="<?php echo $arrvinculos[0]; ?>"><?php echo $arrnombres[0]; ?></a></li>

				</ul>

			</div>

			<div class="col-sm">

				<ul class="menu-foot">

					<li><a href="noticiasyeventos">Noticias y eventos</a></li>

					<li><a href=biblioteca">Biblioteca</a></li>


				</ul>

			</div>

			<div class="col-sm">

				<ul class="menu-foot">

					<li><a href="comasano">Cóma sano Viva Sano</a></li>

					<li><a href="lamigos">Amigos del fondo</a></li>

					<li><a target="_blank" href="<?php echo $arrvinculos[1]; ?>"><?php echo $arrnombres[1]; ?></a></li>

				</ul>

			</div>

			<div class="col-sm">

				<ul class="menu-foot">

					<li><a href="<?php echo $arrvinculos[2]; ?>"><?php echo $arrnombres[2]; ?></a></li>

					<li><a href="contabilidad">Contabilidad</a></li>

					<li><a target="_blank" href="<?php echo $arrvinculos[3]; ?>"><?php echo $arrnombres[3]; ?></a></li>

				</ul>

			</div>
			<div class="col-sm">

				<ul class="menu-foot">

					<li><a target="_blank" href="<?php echo $arrvinculos[4]; ?>"><?php echo $arrnombres[4]; ?></a></li>

					<li><a target="_blank" href="<?php echo $arrvinculos[5]; ?>"><?php echo $arrnombres[5]; ?></a></li>
					<li><a target="_blank" href="<?php echo $arrvinculos[6]; ?>"><?php echo $arrnombres[6]; ?></a></li>



				</ul>

			</div>

		</div>

		<ul class="litfooot">

			<li><a href="mapadelsitio">MAPA DEL SITIO</a></li>

			<li><a target="_blank" href="<?php echo $arrvinculos[7]; ?>"><?php echo $arrnombres[7]; ?></a></li>

			<li><a target="_blank" href="<?php echo $arrvinculos[8]; ?>"><?php echo $arrnombres[8]; ?></a></li>

			<li><a href="#">COOKIES</a></li>

			<li class="dere">© 2020 ASOHOFRUCOL, Todos los derechos reservados <span><a href="http://www.ekon7.com/">"Diseño y programación Ekon7.com</a></span></li>

		</ul>

	</div>

</div>