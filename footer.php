<?php
$vinculos = $db->Execute("SELECT * FROM configuraciones");
$f = 0;
while (!$vinculos->EOF){
	$arrvinculos[$f] = $vinculos->fields["vinculo"];
	$arrnombres[$f] = $vinculos->fields["nombre"];
	if($f == 7 or $f == 8 or $f == 16){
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
					<h2>Información</h2>
					<p>contactenos@asohofrucol.com.co<br>
						<br>
						Conmutador: (+57) 601 745 62 28<br>
						<!--Cel. Recepción: 310 257 4615<br>
						Cel. Talento Humano: 310 297 6428<br>-->
						Horario de Atención:<br>Lunes a Viernes 8:00 am a 12:30 pm y de 1:30 pm a 4:00 pm<br><br>
						Cra 10 No. 19-45 Piso 9<br>
						Bogotá, Colombia</p>
				</div>
				<div class="titufoot">
					<h2>Notificaciónes judiciales</h2>
					<p>presidencia@asohofrucol.com.co</a></p>
				</div>
			</div>
			<div class="col-sm col-6">
				<div class="titufoot">
					<h2>Síganos en</h2>
				</div>
				<ul class="redes-foot">
					<li>
						<a target="_blank" href="https://www.facebook.com/Asohofrucol/" class="rFace">
							<img src="assets/img/redes1.png">
						</a>
						<a target="_blank" href="https://www.instagram.com/asohofrucol/?hl=es-la" class="rInst">
							<img src="assets/img/redes2.png">
						</a>
					</li>
					<li>
						<a target="_blank" href="https://twitter.com/asohofrucol?lang=es" class="rTw">
							<img src="assets/img/redes3.png">
						</a>
						<a target="_blank" href="https://www.youtube.com/channel/UCYuOre8td4YFbEficjNAEMw" class="rYou">
							<img src="assets/img/redes4.png">
						</a>
					</li>
					<li>
						<a target="_blank" href="https://www.tiktok.com/@asohofrucol" class="rTtok">
							<img src="assets/img/redes5.png">
						</a>
						<a target="_blank" href="https://whatsapp.com/channel/0029Vb2Y3Zq90x2wfYC7YQ1L" class="rwapp">
							<img src="assets/img/redes6.png">
						</a>
					</li>					
				</ul>
			</div>
			<!--<div class="col-sm col-6">
				<div class="titufoot">
					<!--<h2>Frutisitio</h2>
					<a target="_blank" href="<?php echo $arrvinculos[14]; ?>"><img src="assets/img/Grupo-2144.png" class="img-fluid"></a>
				</div>
			</div>-->
			<div class="col-sm-5 col-12">
				<hr class="hrfoot mobil">
				<ul class="logo-footer">
					<li><a href="#"><img title="Símbolo de la Asociación Hortifrutícola de Colombia en color verde." alt="Símbolo de la Asociación Hortifrutícola de Colombia en color verde." src="assets/img/logoF1.png" class="img-fluid"></a></li>
					<li><a href="#"><img title="Símbolo del Fondo Nacional de Fomento Hortifrutícola en color verde." alt="Símbolo del Fondo Nacional de Fomento Hortifrutícola en color verde." src="assets/img/logoF2.png" class="img-fluid"></a></li>
					<br>
					<li><a href="http://asohofrucol.com.co/comasano"><img title="Logo de la campaña: Coma sano, viva sano. En color verde." alt="Logo de la campaña: Coma sano, viva sano. En color verde." src="assets/img/logoF3.png" class="img-fluid"></a></li>
					<li><a href="http://asohofrucol.com.co/lamigos"><img title="Aparece el logo de 'Los Amigos', en letras de color verde." alt="Aparece el logo de 'Los Amigos', en letras de color verde. " src="assets/img/logoF4.png" class="img-fluid"></a></li>
				</ul>
			</div>
		</div>
	</div>
	<hr class="hrfoot">
	<div class="row">
		<div class="col-sm">
			<ul class="menu-foot">
				<li><a href="quienes-somos">Quiénes somos</a></li>
				<li><a href="proyecto#scproyectos">Proyectos</a></li>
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
				<li><a href="noticiasyeventos">Noticias, eventos y convocatorias</a></li>
				<li><a href="biblioteca">Biblioteca</a></li>
			</ul>
		</div>
		<div class="col-sm">
			<ul class="menu-foot">
				<li><a href="comasano">Cóma sano Viva Sano</a></li>
				<li><a href="lamigos">Amigos del fondo</a></li>
				<li><a href="contabilidad">Contabilidad</a></li>
			</ul>
		</div>
		<div class="col-sm">
			<ul class="menu-foot">
				<li><a href="<?php echo $arrvinculos[2]; ?>"><?php echo $arrnombres[2]; ?></a></li>
				<li><a target="_blank" href="<?php echo $arrvinculos[1]; ?>"><?php echo $arrnombres[1]; ?></a></li>				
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
		<div class="col-sm">
			<ul class="menu-foot">				
				<li><a target="_blank" href="<?php echo $arrvinculos[15]; ?>"><?php echo $arrnombres[15]; ?></a></li>
				<li><a target="_blank" href="<?php echo $arrvinculos[19]; ?>"><?php echo $arrnombres[19]; ?></a></li>
				<li><a target="_blank" href="<?php echo $arrvinculos[20]; ?>"><?php echo $arrnombres[20]; ?></a></li>
			</ul>
		</div>
	</div>
	<ul class="litfooot">
		<li><a href="mapadelsitio">MAPA DEL SITIO</a></li>
		<li><a target="_blank" href="<?php echo $arrvinculos[7]; ?>"><?php echo $arrnombres[7]; ?></a></li>
		<li><a target="_blank" href="<?php echo $arrvinculos[8]; ?>"><?php echo $arrnombres[8]; ?></a></li>			
		<li><a target="_blank" href="<?php echo $arrvinculos[17]; ?>"><?php echo $arrnombres[17]; ?></a></li>
		<li><a target="_blank" href="<?php echo $arrvinculos[18]; ?>"><?php echo $arrnombres[18]; ?></a></li>
		<li><a href="#">COOKIES</a></li>
		<li class="dere">© 2020 ASOHOFRUCOL, Todos los derechos reservados <span><a href="http://www.ekon7.com/">"Diseño y programación Ekon7.com</a></span></li>
	
	</ul>
</div>
<script>
  document.addEventListener('DOMContentLoaded', function(){
	// Obtén todos los enlaces internos dentro de la página
	var internalLinks = document.querySelectorAll('a[href^="#"]');
	// Elemento HTML donde se mostrarán las migas de pan
	var breadcrumbContainer = document.getElementById('breadcrumb-container');
	// Itera sobre los enlaces y agrega un controlador de eventos para capturar los clics
	for (var i = 0; i < internalLinks.length; i++){
	  internalLinks[i].addEventListener('click', function(e){
		var targetId = this.getAttribute('href').substring(1); // Obtiene el ID del destino del enlace
		// Crea una solicitud AJAX para obtener el HTML de las migas de pan actualizadas
		var xhr = new XMLHttpRequest();
		xhr.open('POST', 'guardar_migas_de_pan.php', true);
		xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		xhr.onreadystatechange = function(){
		  if(xhr.readyState === XMLHttpRequest.DONE && xhr.status === 200){
			var breadcrumbs = JSON.parse(xhr.responseText);
			// Actualiza el contenido del contenedor de migas de pan con el HTML recibido
			breadcrumbContainer.innerHTML = breadcrumbs.join('');
			// Desplázate al destino después de actualizar las migas de pan
			var targetElement = document.getElementById(targetId);
			if(targetElement){
			  targetElement.scrollIntoView({ behavior: 'smooth' });
			}
		  }
		};
		xhr.send('target=' + encodeURIComponent(targetId));
		e.preventDefault(); // Evita el comportamiento predeterminado del enlace después de enviar la solicitud AJAX
	  });
	}
  });
   window.addEventListener('scroll', function(){
		var menuSup = document.querySelector('.menu-sup');
		 var fixedmenu1 = document.querySelector('.fixed-menu');
		var scrollTop = window.pageYOffset || document.documentElement.scrollTop;
		if(!isResponsive() && scrollTop > 10){
		  menuSup.style.display = 'none';
		  fixedmenu1.style.position = 'fixed';
		}else{
		  menuSup.style.display = 'block';
		  fixedmenu1.style.position = 'relative';
		}
	  });
	  function isResponsive(){
		return window.innerWidth <= 768; // Aquí puedes ajustar el punto de quiebre responsive según tus necesidades
	  }
</script>

<script>
    jQuery(function ($) {
      $('.as-car-bioinsumos').slick({
		infinite: false,
		slidesToShow: 4,
		slidesToScroll: 1,
		arrows: true,
		dots: true,
		dotsClass: 'as-dots',
		nextArrow: `
		<button class="as-arrow as-next-arrow">
			<svg xmlns="http://www.w3.org/2000/svg" id="Layer_1" enable-background="new 0 0 128 128" height="512" viewBox="0 0 128 128" width="512"><path id="Right_Arrow_4_" d="m44 108c-1.023 0-2.047-.391-2.828-1.172-1.563-1.563-1.563-4.094 0-5.656l37.172-37.172-37.172-37.172c-1.563-1.563-1.563-4.094 0-5.656s4.094-1.563 5.656 0l40 40c1.563 1.563 1.563 4.094 0 5.656l-40 40c-.781.781-1.805 1.172-2.828 1.172z"/></svg>
		</button>`,
		prevArrow: `
		<button class="as-arrow as-prev-arrow">
			<svg xmlns="http://www.w3.org/2000/svg" id="Layer_1" enable-background="new 0 0 128 128" height="512" viewBox="0 0 128 128" width="512"><path id="Left_Arrow_4_" d="m84 108c-1.023 0-2.047-.391-2.828-1.172l-40-40c-1.563-1.563-1.563-4.094 0-5.656l40-40c1.563-1.563 4.094-1.563 5.656 0s1.563 4.094 0 5.656l-37.172 37.172 37.172 37.172c1.563 1.563 1.563 4.094 0 5.656-.781.781-1.805 1.172-2.828 1.172z"/></svg>
		</button>`,
		responsive: [
			{
				breakpoint: 1024,
				settings: {
					slidesToShow: 2,
				}
			},

			{
				breakpoint: 600,
				settings: {
					slidesToShow: 1.2,
					arrows: false,
				}
			}
		]
	  })

	  // Carrusel pilares
	  $('.as-car-pilares').slick({
		infinite: false,
		slidesToShow: 4,
		slidesToScroll: 1,
		arrows: true,
		nextArrow: `
		<button class="as-arrow as-next-arrow">
			<svg xmlns="http://www.w3.org/2000/svg" id="Layer_1" enable-background="new 0 0 128 128" height="512" viewBox="0 0 128 128" width="512"><path id="Right_Arrow_4_" d="m44 108c-1.023 0-2.047-.391-2.828-1.172-1.563-1.563-1.563-4.094 0-5.656l37.172-37.172-37.172-37.172c-1.563-1.563-1.563-4.094 0-5.656s4.094-1.563 5.656 0l40 40c1.563 1.563 1.563 4.094 0 5.656l-40 40c-.781.781-1.805 1.172-2.828 1.172z"/></svg>
		</button>`,
		prevArrow: `
		<button class="as-arrow as-prev-arrow">
			<svg xmlns="http://www.w3.org/2000/svg" id="Layer_1" enable-background="new 0 0 128 128" height="512" viewBox="0 0 128 128" width="512"><path id="Left_Arrow_4_" d="m84 108c-1.023 0-2.047-.391-2.828-1.172l-40-40c-1.563-1.563-1.563-4.094 0-5.656l40-40c1.563-1.563 4.094-1.563 5.656 0s1.563 4.094 0 5.656l-37.172 37.172 37.172 37.172c1.563 1.563 1.563 4.094 0 5.656-.781.781-1.805 1.172-2.828 1.172z"/></svg>
		</button>`,
		responsive: [
			{
				breakpoint: 1024,
				settings: {
					slidesToShow: 2,
				}
			},

			{
				breakpoint: 600,
				settings: {
					slidesToShow: 1,
				}
			}
		]
	  })
	  // Carrusel casos de exito
	  $('.as-car-casos-exito').slick({
		infinite: false,
		slidesToShow: 3,
		slidesToScroll: 1,
		arrows: true,
		nextArrow: `
		<button class="as-arrow as-next-arrow">
			<svg xmlns="http://www.w3.org/2000/svg" id="Layer_1" enable-background="new 0 0 128 128" height="512" viewBox="0 0 128 128" width="512"><path id="Right_Arrow_4_" d="m44 108c-1.023 0-2.047-.391-2.828-1.172-1.563-1.563-1.563-4.094 0-5.656l37.172-37.172-37.172-37.172c-1.563-1.563-1.563-4.094 0-5.656s4.094-1.563 5.656 0l40 40c1.563 1.563 1.563 4.094 0 5.656l-40 40c-.781.781-1.805 1.172-2.828 1.172z"/></svg>
		</button>`,
		prevArrow: `
		<button class="as-arrow as-prev-arrow">
			<svg xmlns="http://www.w3.org/2000/svg" id="Layer_1" enable-background="new 0 0 128 128" height="512" viewBox="0 0 128 128" width="512"><path id="Left_Arrow_4_" d="m84 108c-1.023 0-2.047-.391-2.828-1.172l-40-40c-1.563-1.563-1.563-4.094 0-5.656l40-40c1.563-1.563 4.094-1.563 5.656 0s1.563 4.094 0 5.656l-37.172 37.172 37.172 37.172c1.563 1.563 1.563 4.094 0 5.656-.781.781-1.805 1.172-2.828 1.172z"/></svg>
		</button>`,
		responsive: [
			{
				breakpoint: 1024,
				settings: {
					slidesToShow: 2,
				}
			},
			{
				breakpoint: 600,
				settings: {
					slidesToShow: 1,
				}
			}
		]
	  	}) 
    });
</script>