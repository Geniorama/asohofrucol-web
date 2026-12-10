<?php
$noticias = $db->Execute("SELECT TOP 3 * FROM noticias WHERE tipo=5 ORDER by fecha DESC");
//$noticias = $db->Execute("SELECT TOP 3 * FROM noticias ORDER by fecha DESC");

$bannershome = $db->Execute("SELECT * FROM bannersHome WHERE seccion=20 AND estado=1");
$rssql = $db->Execute("SELECT * FROM contenidos WHERE seccion=20");
$recetas = $db->Execute("SELECT TOP 9 * FROM recetas WHERE estado=1 ORDER by creado DESC");

?>
<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-8JE9E6WFTB"></script>
<script>
	window.dataLayer = window.dataLayer || [];
	function gtag(){dataLayer.push(arguments);}
	gtag('js',new Date());
	gtag('config', 'G-8JE9E6WFTB');
</script>
<meta name="description" content="Contamos con una sede nacional para atender las necesidades de los productores de frutas y hortalizas.">
<meta name="keywords" content="Contáctenos,Oficina Central,Consultas,Directorio">
<style>
*{font-family:Inter,Arial;}
.lazy-background{
	background-repeat:no-repeat !important;background-attachment:fixed;-o-background-size:cover !important;-moz-background-size:cover !important;-webkit-background-size:cover !important;background-position-x:center !important;background-position-y:center !important;background-image: url("img/noimg.png");
}
.lazy-background.cargar{background-image: url("img/loadimg.svg");}

.text-verde{color:#00B300 !important;}.bg-verde{background-color:#00B300 !important;}
.text-verde2{color:#13CD35 !important;}.bg-verde2{background-color:#13CD35 !important;}
.text-verde3{color:#7ED320 !important;}.bg-verde3{background-color:#7ED320 !important;}
.text-verde4{color:#008000 !important;}.bg-verde4{background-color:#008000 !important;}
.text-verde5{color:#1AB31D !important;}.bg-verde5{background-color:#1AB31D !important;}
.text-naranja{color:#FF9D00 !important;}.bg-naranja{background-color:#FF9D00 !important;}
.text-naranja2{color:#FFB000 !important;}.bg-naranja2{background-color:#FFB000 !important;}
.text-amarillo{color:#FFE200 !important;}.bg-amarillo{background-color:#FFE200 !important;}
.text-morado{color:#6C60EA !important;}.bg-morado{background-color:#6C60EA !important;}
.text-morado2{color:#855FD9 !important;}.bg-morado2{background-color:#855FD9 !important;}
.text-menta{color:#01D9BE !important;}.bg-menta{background-color:#01D9BE !important;}
.text-azul{color:#0E0D5D !important;}.bg-azul{background-color:#0E0D5D !important;}
.text-azul2{color:#DFF8F8 !important;}.bg-azul2{background-color:#DFF8F8 !important;}
.text-magenta{color:#E81E4C !important;}.bg-magenta{background-color:#E81E4C !important;}
.text-rojito{color:#E5035A !important;}.bg-rojito{background-color:#E5035A !important;}
.text-gris{color:#EAEEF0 !important;}.bg-gris{background-color:#EAEEF0 !important;}
.text-gris2{color:#717E86 !important;}.bg-gris2{background-color:#717E86 !important;}
.text-gris3{color:#F4F4F4 !important;}.bg-gris3{background-color:#F4F4F4 !important;}
.text-gris4{color:#F0F5F7 !important;}.bg-gris4{background-color:#F0F5F7 !important;}


.nav-link{font-weight:600;}
.nav-link.activo{background-image:url('img/bolita.svg');background-position:center center;background-repeat:no-repeat;background-size:22px;}
.nav-link:hover{background-image:url('img/bolita.svg');background-position:center center;background-repeat:no-repeat;background-size:22px;}
.breadcrumb-item a{color:#1AB31D;font-weight:600;text-decoration:none;}
.breadcrumb-item.active{color:#717E86;font-weight:500;text-decoration:none;}
.t2{background-image:url('img/t2.svg');background-position:center bottom;background-repeat:no-repeat;background-size:contain;}

.maxw-25{max-width:25px !important;}
.maxw-50{max-width:50px !important;}
.maxw-200{max-width:200px !important;}
.maxh-70{max-height:70px !important;}
.maxh-90{max-height:90px !important;}
.mt-m4{margin-top:-4px;}

.navbar-toggler{color:transparent !important;background-color:transparent !important;border:transparent !important;}
.cta {height: 50px;width: 50px;cursor: pointer; }
.toggle-btn {height: 2px;width: 25px;background-color: #333;position: relative;top: 50%;left: 0;margin: auto;transition: all 0.3s ease-in-out; }
.toggle-btn:before {content: "";height: 2px;width: 25px;box-shadow: 0 -10px 0 0 #333;position: absolute;top: 0;left: 0;transition: all 0.3s ease-in-out; }
.toggle-btn:after {content: "";height: 2px;width: 25px;box-shadow: 0 10px 0 0 #333;position: absolute;top: 0;left: 0;transition: all 0.3s ease-in-out; }
.active .toggle-btn {background-color: transparent;transition: all 0.2s ease-in-out; }
.active .toggle-btn:before {top: 0;transition: all 0.3s ease-in-out; }
.active .toggle-btn:after {top: 0;transition: all 0.3s ease-in-out; }
.active .type15 {transform: rotate(360deg);transition: all 0.5s ease-in-out;}
.active .type15:before {left:6px;transform:translateY(-8px) rotate(-138deg);}
.active .type15:after {left:6px;transform:translateY(6px) rotate(-226deg);}
a.btn-rojito{background-color:#E5035A;color:#FFF;}
a.btn-rojito:hover{background-color:#FFF;color:#E5035A;}
a.btn-morado{background-color:#855FD9;color:#FFF;}
a.btn-morado:hover{background-color:#FFF;color:#855FD9;}

@media(max-width:575.98px){}
@media(min-width:576px){}		/*sm*/
@media(max-width:767.98px){}
@media(min-width:768px){		/*md*/
	.bg-tramader{background-image:url('img/tramader.svg');background-position:right center;background-repeat:no-repeat;background-size:10%;}
}
@media(max-width:991.98px){
	.bg-tramader{background-size:30%;}
}
@media(min-width:992px){}		/*lg*/
@media(max-width:1199.98px){}
@media(min-width:1200px){}		/*xl*/
@media(max-width:1399.98px){}
@media(min-width:1400px){}		/*xxl*/
</style>


<div class="container-fluid bg-tramader">
	<div class="container py-5">
		<div class="row justify-content-center align-items-center py-3">
			<div class="col-4 col-lg-1"><img src="/img/nino.svg" class="img-fluid" title="<?php echo $rssql->fields["alt1"]; ?>" alt="<?php echo $rssql->fields["alt1"]; ?>" /></div>
			<div class="col-8 col-lg-3 ttGrand"><h2 class="magent1 pt-3">Niños</h2></div>
			<div class="col-12 col-lg-6"><p><?php echo $rssql->fields["titulo"]; ?></p></div>
		</div>
	</div>
</div>


<div class="container-fluid p-0">
	<div class="row m-0">
		<div class="col-12 p-0"><img src="<?php echo $bannershome->fields["img"]; ?>" class="img-fluid"  title="<?php echo $bannershome->fields["alt1"]; ?>" alt="<?php echo $bannershome->fields["alt1"]; ?>" /></div>
	</div>
</div>
<div class="container-fluid p-0">
	<div class="row m-0">
		<div class="col-6 p-0 col-lg-3"><a href="#whoisi" class="btn w-100 py-3 rounded-0 btn-rojito">Quién es Asohofrucol</a></div>
		<div class="col-6 p-0 col-lg-3"><a href="#ffhorticultura" class="btn w-100 py-3 rounded-0 btn-rojito">¿Qué es el Fondo de Fomento Hortifrutícola?</a></div>
		<div class="col-12 p-0 col-lg-3"><a href="#losamigos" class="btn w-100 py-3 rounded-0 btn-rojito">Los amigos del Fondo Nacional de Fomento Hortifrutícola</a></div>
		<div class="col-6 p-0 col-lg-3"><a href="#importanciafruhor" class="btn w-100 py-3 rounded-0 btn-rojito">Por qué son importantes las frutas y hortalizas</a></div>
		<div class="col-6 p-0 col-lg-4"><a href="#enlainteres" class="btn w-100 py-3 rounded-0 btn-rojito">Enlaces de interés</a></div>
		<div class="col-6 p-0 col-lg-3 d-none"><a href="#djuegos" class="btn w-100 py-3 rounded-0 btn-rojito">Juegos</a></div>
		<div class="col-6 p-0 col-lg-4"><a href="#drecetasd" class="btn w-100 py-3 rounded-0 btn-rojito">Recetas divertidas</a></div>
		<div class="col-6 p-0 col-lg-4"><a href="#tnoticias" class="btn w-100 py-3 rounded-0 btn-rojito">Noticias</a></div>
	</div>
</div>
<script>
$(function(){
	let h=0;
	$('.btn-rojito').map(function(){if($(this).height()>h){h=$(this).height();}});
	$('.btn-rojito').height(h);
});
</script>

<?php $rssql->MoveNext(); ?>
<div class="container-fluid" id="whoisi">
	<div class="container">
		<div class="row justify-content-center align-items-center mt-5 mb-3 py-3">
			<div class="col-12 col-lg-7">
				<div class="row">
					<div class="col-3 col-lg-2 align-bottom"><img src="/img/qmagenta.svg" class="img-fluid mw150" alt="Quién es Asohofrucol" /></div>
					<div class="col-9 col-lg-10 align-bottom py-lg-4 ttGran7"><h2 class="magent1 pt-3 fs-30">Quién es Asohofrucol</h2></div>
					<div class="col-12 d-lg-none"><img src="<?php echo $rssql->fields["img"]; ?>" class="img-fluid" title="<?php echo $rssql->fields["alt1"]; ?>" alt="<?php echo $rssql->fields["alt1"]; ?>" /></div>
					<div class="col-12 mt-4"><?php echo $rssql->fields["texto1"]; ?></div>
				</div>
			</div>
			<div class="col-4 d-none d-lg-block"><img src="<?php echo $rssql->fields["img"]; ?>" class="img-fluid" title="<?php echo $rssql->fields["alt1"]; ?>" alt="<?php echo $rssql->fields["alt1"]; ?>" /></div>
		</div>
	</div>
</div>


<div class="container-fluid p-0 bg-azul2"><div class="row m-0"><div class="col-12 p-0"><img src="img/t1.png" class="img-fluid w-100" alt="" /></div></div></div>


<?php $rssql->MoveNext(); ?>
<div class="container-fluid bg-azul2" id="ffhorticultura">
	<div class="container">
		<div class="row justify-content-center align-items-center pt-5 pb-3">
			<div class="col-4 d-none d-lg-block"><img src="<?php echo $rssql->fields["img"]; ?>" class="img-fluid" title="<?php echo $rssql->fields["alt1"]; ?>" alt="<?php echo $rssql->fields["alt1"]; ?>" /></div>
			<div class="col-12 col-lg-8">
				<div class="row justify-content-center">
					<div class="col-3 col-lg-2 align-bottom mb-2"><img src="/img/qmagenta.svg" class="img-fluid mw150" alt="Qué es el Fondo de Fomento Hortifrutícola" /></div>
					<div class="col-9 col-lg-10 align-bottom py-lg-3 ttGran7"><h2 class="magent1 pt-3 fs-30">Qué es el Fondo de Fomento Hortifrutícola</h2></div>
					<div class="col-12 d-lg-none"><img src="<?php echo $rssql->fields["img"]; ?>" class="img-fluid" title="<?php echo $rssql->fields["alt1"]; ?>" alt="<?php echo $rssql->fields["alt1"]; ?>" /></div>
					<div class="col-12"><?php echo $rssql->fields["texto1"]; ?></div>
				</div>
			</div>
		</div>
	</div>
</div>


<?php $rssql->MoveNext(); ?>
<div class="container-fluid bg-azul2 t2" id="losamigos">
	<div class="container">
		<div class="row justify-content-center align-items-center pt-5 pb-3">
			<div class="col-1 col-lg-1 d-none d-lg-block"></div>
			<div class="col-3 col-lg-1 py-4"><img src="/img/lmagenta.svg" class="img-fluid mw150" alt="Los Amigos del Fondo Nacional de Fomento Hortifrutícola" /></div>
			<div class="col-9 col-lg-9 py-4 ttGran7"><h2 class="magent1 pt-3 fs-30">Los Amigos del Fondo Nacional de Fomento Hortifrutícola</h2></div>

			<div class="col-1"></div>
			<div class="col-12 col-lg-8 py-4"><?php echo $rssql->fields["texto1"]; ?></div>
			<div class="col-1"></div>
		</div>
		<div class="row justify-content-center align-items-center py-3">
			<div class="col-12 col-lg-10"><?php echo $rssql->fields["texto2"]; ?></div>
		</div>
	</div>
</div>

<!--Descargas para niños-->
<!--<div class="container-fluid">
	<div class="container">
		<div class="row justify-content-around align-items-center py-4 my-4 text-center">
			<div class="col-12 col-lg-4 h4">
				<img src="img/amigosdelfondo.svg" class="img-fluid w-50" alt="" /><br><p>Conoce los amigos del fondo</p><br>
				<img src="img/fechita1.svg" class="img-fluid maxw-50 mt-3" alt="" />
			</div>
			<div class="col-12 col-lg-4 h4">
				<img src="img/colorealos.svg" class="img-fluid w-50" alt="" /><br><p>Coloréalos</p><br>
				<img src="img/fechita1.svg" class="img-fluid maxw-50 mt-3" alt="" />
			</div>
			<div class="col-12 col-lg-4 h4">
				<img src="img/descargaafiche.svg" class="img-fluid w-50" alt="" /><br><p>Descarga el afiche</p><br>
				<img src="img/fechita1.svg" class="img-fluid maxw-50 mt-3" alt="" />
			</div>
		</div>
	</div>
</div>-->


<?php $rssql->MoveNext(); ?>
<div class="container-fluid bg-azul2" id="importanciafruhor">
	<div class="container mt-5">
		<div class="row justify-content-center align-items-center pt-5">
			<div class="col-12 col-lg-7">
				<div class="row align-items-center pt-4">
					<div class="col-3 col-lg-2"><img src="/img/pmagenta.svg" class="img-fluid mw150" alt="Por qué son importantes las frutas y hortalizas" /></div>
					<div class="col-9 col-lg-10 ttGran7 fs-30"><h2 class="magent1 pt-3 fs-30">Por qué son importantes las frutas y hortalizas</h2></div>
					<div class="col-12 d-lg-none"><img src="<?php echo $rssql->fields["img"]; ?>" class="img-fluid" title="<?php echo $rssql->fields["alt1"]; ?>" alt="<?php echo $rssql->fields["alt1"]; ?>" /></div>
					<div class="col-12 pt-4"><?php echo $rssql->fields["texto1"]; ?></div>
				</div>
			</div>
			<div class="col-4 d-none d-lg-block"><img src="<?php echo $rssql->fields["img"]; ?>" class="img-fluid" title="<?php echo $rssql->fields["alt1"]; ?>" alt="<?php echo $rssql->fields["alt1"]; ?>" /></div>
		</div>
	</div>
</div>


<div class="container-fluid p-0"><div class="row m-0"><div class="col-12 p-0"><img src="img/nvfresa.jpg" class="img-fluid" alt="" /></div></div></div>


<div class="container-fluid bg-rojito" id="enlainteres">
	<div class="container pb-5">
		<div class="row justify-content-center align-items-center pt-3 pb-5">
			<div class="col-1 d-none d-lg-block"></div>
			<div class="col-3 col-lg-2 text-end"><img src="/img/emagenta2.svg" class="img-fluid mw150" alt="Enlaces de interés" /></div>
			<div class="col-9 col-lg-9 ttGran7"><h2 class="text-white pt-3 fs-30">Enlaces de interés</h2></div>
		</div>
		<div class="row justify-content-around align-items-center pt-3 pb-5 text-center">
			<div class="col-12 col-md-4 h4 text-white fw-bold">
				<a href="https://cuentosparadormir.com/infantiles/cuentos-de-frutas" target="_blank"><img src="img/cuentos.svg" class="img-fluid w-50 mb-3" alt="" /></a><br>
				<p>Cuentos</p>
				<p class="card-text btn-arrow btn-arrow-right btn-arrow-amarillo">
					<a href="https://cuentosparadormir.com/infantiles/cuentos-de-frutas" target="_blank"><i class="icon i-arrow-large-right"></i></a>
				</p>
			</div>
			<div class="col-12 col-md-4 h4 text-white fw-bold">
				<a href="https://escribirte.com.ar/poemas/poemas-de-frutas/" target="_blank"><img src="img/poemas.svg" class="img-fluid w-50 mb-3" alt="" /></a><br>
				<p>Poemas</p>
				<p class="card-text btn-arrow btn-arrow-right btn-arrow-amarillo">
					<a href="https://escribirte.com.ar/poemas/poemas-de-frutas/" target="_blank"><i class="icon i-arrow-large-right"></i></a>
				</p>
			</div>
			<div class="col-12 col-md-4 h4 text-white fw-bold">
				<a href="https://www.youtube.com/watch?v=Ko8wa5dHIjw" target="_blank"><img src="img/canciones.svg" class="img-fluid w-50 mb-3" alt="" /></a><br>
				<p>Canciones</p>
				<p class="card-text btn-arrow btn-arrow-right btn-arrow-amarillo">
					<a href="https://www.youtube.com/watch?v=Ko8wa5dHIjw" target="_blank"><i class="icon i-arrow-large-right"></i></a>
				</p>
			</div>
			<!--Descargas para niños-->
			<div class="col-12 col-md-4 h4 text-white fw-bold">
				<a href="https://www.asohofrucol.com.co/lamigos" target="_blank"><img src="img/amigosdelfondo.svg" class="img-fluid w-50 mb-3" alt="" /></a><br>
				<p>Conoce los amigos del fondo</p>
				<p class="card-text btn-arrow btn-arrow-right btn-arrow-amarillo">
					<a href="https://www.asohofrucol.com.co/lamigos" target="_blank"><i class="icon i-arrow-large-right"></i></a>
				</p>
			</div>
			<div class="col-12 col-md-4 h4 text-white fw-bold">
				<a href="https://asohofrucol.com.co/img/archivosGeneralesFiles/3329Amigos_del_fondo_para_colorear.pdf" target="_blank"><img src="img/colorealos.svg" class="img-fluid w-50 mb-3" alt="" /></a><br>
				<p>Coloréalos</p>
				<p class="card-text btn-arrow btn-arrow-right btn-arrow-amarillo">
					<a href="https://asohofrucol.com.co/img/archivosGeneralesFiles/3329Amigos_del_fondo_para_colorear.pdf" target="_blank"><i class="icon i-arrow-large-right"></i></a>
				</p>
			</div>
			<div class="col-12 col-md-4 h4 text-white fw-bold">
				<a href="https://asohofrucol.com.co/img/archivosGeneralesFiles/3330Los_amigos_del_FNFH_Poster.pdf" target="_blank"><img src="img/descargaafiche.svg" class="img-fluid w-50 mb-3" alt="" /></a><br>
				<p>Descarga el afiche</p>
				<p class="card-text btn-arrow btn-arrow-right btn-arrow-amarillo">
					<a href="https://asohofrucol.com.co/img/archivosGeneralesFiles/3330Los_amigos_del_FNFH_Poster.pdf" target="_blank"><i class="icon i-arrow-large-right"></i></a>
				</p>
			</div>
		</div>
	</div>
</div>


<div class="container-fluid bg-rojito p-0">
	<div class="row m-0">
		<div class="col-12 p-0"><img src="img/t3.png" class="img-fluid" alt="" /></div>
	</div>
</div>


<div class="container-fluid mb-3 d-none" id="djuegos">
	<div class="container">
		<div class="row justify-content-center align-items-center pt-3 pb-5">
			<div class="col-12 col-lg-6"><img src="img/juegos.svg" class="img-fluid" alt="" /></div>
			<div class="col-12 col-lg-4"></div>
		</div>
		<div class="row justify-content-center align-items-center py-5">
			<div class="col-4 col-lg-3"><img src="img/juego1.png" class="img-fluid px-lg-3" alt="" /></div>
			<div class="col-4 col-lg-3"><img src="img/juego2.png" class="img-fluid px-lg-3" alt="" /></div>
			<div class="col-4 col-lg-3"><img src="img/juego3.png" class="img-fluid px-lg-3" alt="" /></div>
		</div>
	</div>
</div>

<!-- Recetas -->
<div class="container-fluid mb-3" id="drecetasd">
	<div class="container">
		<div class="row justify-content-center align-items-center pt-3 pb-5">
			<div class="col-3 col-lg-2 text-end"><img src="/img/rmagenta.svg" class="img-fluid mw150" alt="Recetas divertidas" /></div>
			<div class="col-9 col-lg-10 ttGran7"><h2 class="magent1 pt-3 fs-30">Recetas divertidas</h2></div>
		</div>
		<div class="row justify-content-center align-items-center py-5">
			<div class="col-11">
				<div class="row row-cols-1 row-cols-md-3 g-4">
					<?php $i=0;while(!$recetas->EOF){if($i==0){ ?>
					<div class="col">
						<div class="card h-100">
							<img src="<?php echo $recetas->fields["img"]; ?>" class="card-img-top" alt="<?php echo $recetas->fields["titulo"]; ?>" />
							<div class="card-body bg-rojito">
								<p class="card-text fw-bold text-amarillo"><img src="img/tiempo.svg" class="img-fluid maxw-25 mt-m4" alt="" /> <?php echo $recetas->fields["minutos"]; ?> mins</p>
								<h4 class="card-title fw-bold text-white"><?php echo $recetas->fields["titulo"]; ?></h4>
								<p class="card-text btn-arrow btn-arrow-right btn-arrow-verde">
									<a href="/receta-divertida?id=<?php echo $recetas->fields["id"]; ?>"><i class="icon i-arrow-large-right"></i></a>
								</p>
								<p class="card-text"></p>
							</div>
						</div>
					</div>
					<?php }else{ ?>
					<div class="col">
						<div class="card h-100">
							<div class="card-body bg-rojito">
								<p class="card-text fw-bold text-amarillo"><img src="img/tiempo.svg" class="img-fluid maxw-25 mt-m4" alt="" /> <?php echo $recetas->fields["minutos"]; ?> mins</p>
								<h4 class="card-title fw-bold text-white"><?php echo $recetas->fields["titulo"]; ?></h4>
								<p class="card-text btn-arrow btn-arrow-right btn-arrow-verde">
									<a href="/receta-divertida?id=<?php echo $recetas->fields["id"]; ?>"><i class="icon i-arrow-large-right"></i></a>
								</p>
								<p class="card-text"></p>
							</div>
							<img src="<?php echo $recetas->fields["img"]; ?>" class="card-img-bottom" alt="<?php echo $recetas->fields["titulo"]; ?>" />
						</div>
					</div>
					<?php }$i=($i==0)?1:0;$recetas->MoveNext();} ?>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- Noticias -->
<div class="container-fluid mb-3" id="tnoticias">
	<div class="container">
		<div class="row justify-content-center align-items-center pt-3 pb-5">
			<div class="col-3 col-lg-2 text-end"><img src="/img/nmagenta.svg" class="img-fluid mw150" alt="Noticias" /></div>
			<div class="col-9 col-lg-10 ttGran7"><h2 class="magent1 pt-3 fs-30">Noticias</h2></div>
		</div>
		<div class="row justify-content-center align-items-center py-5">
			<div class="col-11">
				<div class="row row-cols-1 row-cols-md-3 g-4">
					<?php if(!$noticias->EOF){ ?>
					<div class="col">
						<div class="card h-100 noticia">
							<div class="imagen-noticia"><img src="<?php echo $noticias->fields["img"]; ?>" class="card-img-top" alt="" /></div>
							<div class="card-body bg-gris3">
								<div class="row pb-3 small">
									<div class="col-8 fw-bold"><?php echo $noticias->fields["etiqueta"]; ?></div>
									<div class="col-4 fw-semibold"><?php echo $noticias->fields["fecha"]; ?></div>
								</div>
								<h5 class="card-title fw-bold fst-italic paig1"><?php echo $noticias->fields["titulo"]; ?></h5>
								<p class="card-text"></p>
								<p class="card-text text-end btn-arrow btn-arrow-right btn-arrow-amarillo">
									<a href="noticia?id=<?php echo $noticias->fields["id"]; ?>"><i class="icon i-arrow-large-right"></i></a>
								</p>
							</div>
						</div>
					</div>
					<?php } ?>
					<?php $noticias->MoveNext(); ?>
					<?php if(!$noticias->EOF){ ?>
					<div class="col">
						<div class="card h-100 noticia">
							<div class="imagen-noticia"><img src="<?php echo $noticias->fields["img"]; ?>" class="card-img-top" alt="" /></div>
							<div class="card-body bg-gris3">
								<div class="row pb-3 small">
									<div class="col-8 fw-bold"><?php echo $noticias->fields["etiqueta"]; ?></div>
									<div class="col-4 fw-semibold"><?php echo $noticias->fields["fecha"]; ?></div>
								</div>
								<h5 class="card-title fw-bold fst-italic paig1"><?php echo $noticias->fields["titulo"]; ?></h5>
								<p class="card-text"></p>
								<p class="card-text text-end btn-arrow btn-arrow-right btn-arrow-amarillo">
									<a href="noticia?id=<?php echo $noticias->fields["id"]; ?>"><i class="icon i-arrow-large-right"></i></a>
								</p>
							</div>
						</div>
					</div>
					<?php } ?>
					<?php $noticias->MoveNext(); ?>
					<?php if(!$noticias->EOF){ ?>
					<div class="col">
						<div class="card h-100 noticia">
							<div class="imagen-noticia"><img src="<?php echo $noticias->fields["img"]; ?>" class="card-img-top" alt="" /></div>
							<div class="card-body bg-gris3">
								<div class="row pb-3 small">
									<div class="col-8 fw-bold"><?php echo $noticias->fields["etiqueta"]; ?></div>
									<div class="col-4 fw-semibold"><?php echo $noticias->fields["fecha"]; ?></div>
								</div>
								<h5 class="card-title fw-bold fst-italic paig1"><?php echo $noticias->fields["titulo"]; ?></h5>
								<p class="card-text"></p>
								<p class="card-text text-end btn-arrow btn-arrow-right btn-arrow-amarillo">
									<a href="noticia?id=<?php echo $noticias->fields["id"]; ?>"><i class="icon i-arrow-large-right"></i></a>
								</p>
							</div>
						</div>
					</div>
					<?php } ?>
				</div>
			</div>
		</div>
	</div>
</div>
<script>
$(function(){
	let h=0;
	$('.paig1').map(function(){if($(this).height()>h){h=$(this).height();}});
	$('.paig1').height(h);
});
</script>
