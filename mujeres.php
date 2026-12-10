<?php
$noticias = $db->Execute("SELECT TOP 3 * FROM noticias WHERE tipo=6 order by fecha DESC");
//$noticias = $db->Execute("SELECT TOP 3 * FROM noticias order by fecha DESC");

$pmp = $_GET["pmp"];if(!$pmp){$pmp = 1;}

$bannershome = $db->Execute("SELECT * FROM bannersHome WHERE seccion=30 AND estado=1");
$rssql = $db->Execute("SELECT * FROM contenidos WHERE seccion=30");
$direcciones = $db->Execute("SELECT departamentos.codigo FROM directoriooficinas LEFT JOIN departamentos ON departamentos.id=directoriooficinas.departamento_id WHERE directoriooficinas.estado=1");
$directorios = $db->Execute("SELECT DISTINCT dependencia FROM asodirectorios WHERE estado=1");
$rssqlnuevo = $db->Execute("SELECT * FROM contenidos WHERE seccion=30 AND estado=1 AND nuevocontenido=1");
$mujeresatendidas = $db->Execute("SELECT departamentos.codigo FROM mujeresatendidas LEFT JOIN departamentos ON departamentos.id=mujeresatendidas.departamento_id WHERE mujeresatendidas.estado=1");

$mrurales = $db->Execute("SELECT TOP 6 * FROM mrurales order by id DESC");
$mprotagonistas = $db->pageExecute("SELECT * FROM mprotagonistas order by id DESC",6,$pmp);
$totalmp = $db->Execute("SELECT count(*) as total FROM mprotagonistas WHERE estado=1");
$total_paginasmp = ceil($totalmp->fields["total"] / 6);

$mujerestrabajan = $db->Execute("SELECT * FROM mujerestrabajan ORDER BY id ASC");

?>
<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-8JE9E6WFTB"></script>
<script>
	window.dataLayer = window.dataLayer || [];
	function gtag(){dataLayer.push(arguments);}
	gtag('js',new Date());
	gtag('config', 'G-8JE9E6WFTB');
</script>
<meta name="description" content="Esta sección está dedicada a resaltar el trabajo realizado por Asohofrucol-FNFH en torno a la mujer y su rol como líder en el sector Hortifrutícola.">
<meta name="keywords" content="Mujeres,Liderezas,Campesinas,Mujeres protagonistas">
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
@media(min-width:768px){}		/*md*/
@media(max-width:991.98px){
	.bg-tramader{background-size:30%;}
}
@media(min-width:992px){		/*lg*/
	.bg-tramader{background-image:url('img/textura2.svg');background-position:right center;background-repeat:no-repeat;background-size:10%;}
}
@media(max-width:1199.98px){}
@media(min-width:1200px){}		/*xl*/
@media(max-width:1399.98px){}
@media(min-width:1400px){}		/*xxl*/
</style>


<div class="container-fluid bg-tramader">
	<div class="container py-5">
		<div class="row justify-content-center align-items-center py-3">
			<div class="col-4 col-lg-1"><img src="/img/mujer.svg" class="img-fluid" title="<?php echo $rssql->fields["alt1"]; ?>" alt="<?php echo $rssql->fields["alt1"]; ?>" /></div>
			<div class="col-8 col-lg-3 ttGrand"><h2 class="morado pt-3">Mujeres</h2></div>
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
		<div class="col p-0"><a href="#mujeresatendidas" class="btn w-100 py-3 rounded-0 btn-morado" aria-current="page">Mujeres atendidas por departamento</a></div>
		<div class="col p-0"><a href="#mujerestrabajans" class="btn w-100 py-3 rounded-0 btn-morado">Mujeres que trabajan en Asohofrucol</a></div>
		<div class="col p-0"><a href="#mujeresruralestit" class="btn w-100 py-3 rounded-0 btn-morado">Mujeres rurales</a></div>
		<div class="col p-0"><a href="#muprotagonistastit" class="btn w-100 py-3 rounded-0 btn-morado">Mujeres protagonistas</a></div>
		<div class="col p-0"><a href="#lideresastit" class="btn w-100 py-3 rounded-0 btn-morado">Historias de lideresas</a></div>
	</div>
</div>
<script>
$(function(){let h=0;$('.btn-morado').map(function(){if($(this).height()>h){h=$(this).height();}});$('.btn-morado').height(h);});
</script>


<?php $rssql->MoveNext(); ?>
<div class="container-fluid">
	<div class="container">
		<div class="row justify-content-center align-items-center mt-5 mb-3 py-3">
			<div class="col-12 col-lg-6">
				<div class="row">
					<div class="col-12 d-lg-none mb-4"><img src="<?php echo $rssql->fields["img"]; ?>" class="img-fluid" title="<?php echo $rssql->fields["alt1"]; ?>" alt="<?php echo $rssql->fields["alt1"]; ?>" /></div>
					<div class="col-12"><?php echo $rssql->fields["texto1"]; ?></div>
				</div>
			</div>
			<div class="col-4 d-none d-lg-block"><img src="<?php echo $rssql->fields["img"]; ?>" class="img-fluid" title="<?php echo $rssql->fields["alt1"]; ?>" alt="<?php echo $rssql->fields["alt1"]; ?>" /></div>
		</div>
	</div>
</div>


<div class="container-fluid" id="mujeresatendidas">
	<div class="container ttGrand">
		<div class="row justify-content-center align-items-center mt-3 mb-5">
			<div class="col-3 col-lg-1"><img src="/img/mmorado.svg" class="img-fluid" alt="" /></div>
			<div class="col-9 col-lg-11 ttGran7 fs-30"><h2 class="morado pt-3 fs-30">Mujeres atendidas por departamento</h2></div>
		</div>
	</div>
</div>


<section id="elmapamujeresatendidas">
  <div class="mapa-interac" style="position: relative;">
	<img src="assets/img/quieneSomos/icon_mano.png" class="img-fluid mobil box-center">
	<div class="b-height15 mobil"></div>
	<div style="width: 100%; height: 600px" id="map"></div>
	<div class="box-mapa box-mapa2" style="display:none">
	  <h3 class="textgrandcollp morado text-left" id="mapadir">Meta</h3>
	  <ul class="list-bloque">
		<li>
		  <img src="assets/img/pnfh/cf7.png" class="img-fluid iconomap">
		  <div class="btextmap"><p><strong id="nombredir">900</strong></p><span>Mujeres atendidas</span></div>
		</li>
	  </ul>
	</div>
  </div>
</section>
<script>
$(function(){
	var mapa1 = $('#map').vectorMap({
		map: 'co_merc',
		series: {
			regions: [{
				values: {<?php while(!$mujeresatendidas->EOF){echo "'".$mujeresatendidas->fields["codigo"]."': '#8C6DFF',";$mujeresatendidas->MoveNext();} ?>},
				attribute: 'fill'
			}]
		},
		onRegionClick: function(event, code){
			var name = (code);
			$.ajax({
				type: "POST",
				url: "traermujeresatendidas.php",
				data: "codigo=" + name,
				success: function(datos){
					if(datos!='na'){
						var arr = datos.split('&');
						//alert(datos);
						$(".box-mapa").show();
						$("#nombredir").html(arr[0]);
						$("#mapadir").html(arr[4]);
					}
				}
			});
		}
	});
});
</script>
<div class="container-fluid bg-gris5 d-none">
	<div class="container py-4">
		<div class="row justify-content-center align-items-center py-4">
			<div class="col-12 col-lg-10 text-center"><img src="img/mapa/completo.svg" class="img-fluid" alt="" /></div>
		</div>
	</div>
</div>


<div class="container-fluid p-0"><div class="row mx-0 mt-2"><div class="col-12 p-0"><img src="img/3f.png" class="img-fluid" alt="" /></div></div></div>


<!-- Trabajan y Contadores -->
<div class="container-fluid bg-gris4" id="mujerestrabajans">
	<div class="container pb-5 ttGrand">
		<div class="row justify-content-center align-items-center py-5">
			<div class="col-3 col-lg-1"><img src="/img/mmorado.svg" class="img-fluid" alt="" /></div>
			<div class="col-9 col-lg-11 ttGran7"><h2 class="morado pt-3 fs-30">Mujeres que trabajan con Asohofrucol</h2></div>
		</div>
		<div class="row justify-content-around align-items-center py-4 my-2 text-center">
			<div class="col-12 col-lg-3 my-2">
				<img src="img/matendidas.svg" class="img-fluid w-50" alt="" /><br>
				<span class="stco h2"><?php echo $mujerestrabajan->fields['valor']; ?></span><br><p><?php echo $mujerestrabajan->fields['nombre']; ?></p>
			</div>
			<?php $mujerestrabajan->MoveNext(); ?>
			<div class="col-12 col-lg-3 my-2">
				<img src="img/mempleadas.svg" class="img-fluid w-50" alt="" /><br>
				<span class="stco h2"><?php echo $mujerestrabajan->fields['valor']; ?></span><br><p><?php echo $mujerestrabajan->fields['nombre']; ?></p>
			</div>
			<?php $mujerestrabajan->MoveNext(); ?>
			<div class="col-12 col-lg-3 my-2">
				<img src="img/mcontratistas.svg" class="img-fluid w-50" alt="" /><br>
				<span class="stco h2"><?php echo $mujerestrabajan->fields['valor']; ?></span><br><p><?php echo $mujerestrabajan->fields['nombre']; ?></p>
			</div>
			<?php $mujerestrabajan->MoveNext(); ?>
			<div class="col-12 col-lg-3 my-2">
				<img src="img/mgremio.svg" class="img-fluid w-50" alt="" /><br>
				<span class="stco h2"><?php echo $mujerestrabajan->fields['valor']; ?></span><br><p><?php echo $mujerestrabajan->fields['nombre']; ?></p>
			</div>
		</div>
	</div>
</div>


<!-- Rurales -->
<div class="container-fluid mb-3" id="mujeresruralestit">
	<div class="container ttGrand">
		<div class="row justify-content-center align-items-center pt-5 pb-5">
			<div class="col-3 col-lg-1"><img src="/img/gmorado.svg" class="img-fluid" alt="" /></div>
			<div class="col-9 col-lg-11 ttGran7"><h2 class="morado pt-3 fs-30">Mujeres rurales</h2></div>
		</div>
	</div>
	<div class="container acametemas">
		<div class="row justify-content-center align-items-center">
			<div class="col-12 col-lg-3 py-3">
				<div class="box-galeria mh60vh">
					<img src="<?php echo $mrurales->fields["img"] ?>" class="objetfit pongrande mw90vw" title="<?php echo $mrurales->fields["titulo"] ?>" alt="<?php echo $mrurales->fields["titulo"] ?>" />
				</div>
			</div>
			<?php $mrurales->MoveNext(); ?>
			<div class="col-12 col-lg-3 py-3">
				<div class="box-galeria mh60vh">
					<img src="<?php echo $mrurales->fields["img"] ?>" class="objetfit pongrande mw90vw" title="<?php echo $mrurales->fields["titulo"] ?>" alt="<?php echo $mrurales->fields["titulo"] ?>" />
				</div>
			</div>
			<?php $mrurales->MoveNext(); ?>
			<div class="col-12 col-lg-3 py-3">
				<div class="box-galeria mh60vh">
					<img src="<?php echo $mrurales->fields["img"] ?>" class="objetfit pongrande mw90vw" title="<?php echo $mrurales->fields["titulo"] ?>" alt="<?php echo $mrurales->fields["titulo"] ?>" />
				</div>
			</div>
			<?php $mrurales->MoveNext(); ?>
			<div class="col-12 col-lg-3 py-3">
				<div class="box-galeria mh60vh">
					<img src="<?php echo $mrurales->fields["img"] ?>" class="objetfit pongrande mw90vw" title="<?php echo $mrurales->fields["titulo"] ?>" alt="<?php echo $mrurales->fields["titulo"] ?>" />
				</div>
			</div>
			<?php $mrurales->MoveNext(); ?>
			<div class="col-12 col-lg-3 py-3">
				<div class="box-galeria mh60vh">
					<img src="<?php echo $mrurales->fields["img"] ?>" class="objetfit pongrande mw90vw" title="<?php echo $mrurales->fields["titulo"] ?>" alt="<?php echo $mrurales->fields["titulo"] ?>" />
				</div>
			</div>
			<?php $mrurales->MoveNext(); ?>
			<div class="col-12 col-lg-3 py-3">
				<div class="box-galeria mh60vh">
					<img src="<?php echo $mrurales->fields["img"] ?>" class="objetfit pongrande mw90vw" title="<?php echo $mrurales->fields["titulo"] ?>" alt="<?php echo $mrurales->fields["titulo"] ?>" />
				</div>
			</div>
		</div>
	</div>
	<div class="container mt-2" id="elbtvmax">
		<div class="row justify-content-center align-items-center py-3">
			<div class="col-4 col-lg-2">
				<div class="c-btnagrandar d-flex align-items-center">
					<p class="txt-verde">Ver</p>
					<div class="btn-circulo btn-circulo-masmenos btn-circulo-verde"><button id="displayNone" class="verMasMenos" role="button" onclick="facametemas()"></button></div>
				</div>
			</div>
		</div>
	</div>
</div>
<div id="lafoto" onclick="this.style.display='none';"></div>
<style>
div#lafoto{display:none;position: fixed; z-index: 9999; top: 0; left: 0; width: 100vw; height: 100vh;   background-size: contain; background-repeat: no-repeat no-repeat;   background-position: center center; background-color: black; cursor:pointer;}
</style>
<script>
var cuantosva=3;
function facametemas(){
	$.ajax({method:"GET",url:"mas_rurales",data:{k:cuantosva}}).done(function(x){$('.acametemas').append(x);cuantosva++;});
}
(function(){
	const imgs = document.querySelectorAll('img.pongrande');
	const fullPage = document.querySelector('div#lafoto');
	imgs.forEach(img => {img.addEventListener('click',function(){
		fullPage.style.backgroundImage = 'url(' + img.src + ')';
		fullPage.style.display = 'block';
	});});
})();
</script>


<!-- Protagonistas -->
<div class="container-fluid mb-3" id="muprotagonistastit">
	<div class="container ttGrand">
		<div class="row justify-content-center align-items-center mt-3 mb-5">
			<div class="col-3 col-lg-1"><img src="img/mmorado.svg" class="img-fluid" alt="" /></div>
			<div class="col-9 col-lg-11 ttGran7"><h2 class="morado pt-3 fs-30">Mujeres protagonistas</h2></div>
		</div>
		<div class="row justify-content-center align-items-center pt-3 pb-5">
			<div class="col-10 d-none d-lg-block"><hr></div>
			<div class="col-10">
				<div class="row row-cols-1 row-cols-md-3 g-4">
					<div class="col">
						<div class="card h-100">
							<!--img src="<?php echo $mprotagonistas->fields["img"] ?>" class="card-img-top" alt="<?php echo $mrurales->fields["alt"] ?>" /-->
							<div class="card-body"><p class="card-text"><?php echo $mprotagonistas->fields["texto"] ?></p></div>
							<div class="card-body"><p class="card-text"><?php echo $mprotagonistas->fields["titulo"] ?></p></div>
						</div>
					</div>
					<?php $mprotagonistas->MoveNext();if(!$mprotagonistas->EOF){ ?>
					<div class="col">
						<div class="card h-100">
							<div class="card-body"><p class="card-text"><?php echo $mprotagonistas->fields["texto"] ?></p></div>
							<div class="card-body"><p class="card-text"><?php echo $mprotagonistas->fields["titulo"] ?></p></div>
						</div>
					</div>
					<?php }$mprotagonistas->MoveNext();if(!$mprotagonistas->EOF){ ?>
					<div class="col">
						<div class="card h-100">
							<div class="card-body"><p class="card-text"><?php echo $mprotagonistas->fields["texto"] ?></p></div>
							<div class="card-body"><p class="card-text"><?php echo $mprotagonistas->fields["titulo"] ?></p></div>
						</div>
					</div>
					<?php } ?>
				</div>
			</div>
			<div class="col-10 d-none d-lg-block"><hr></div>
			<div class="col-10">
				<div class="row row-cols-1 row-cols-md-3 g-4">
					<?php $mprotagonistas->MoveNext();if(!$mprotagonistas->EOF){ ?>
					<div class="col">
						<div class="card h-100">
							<div class="card-body"><p class="card-text"><?php echo $mprotagonistas->fields["texto"] ?></p></div>
							<div class="card-body"><p class="card-text"><?php echo $mprotagonistas->fields["titulo"] ?></p></div>
						</div>
					</div>
					<?php }$mprotagonistas->MoveNext();if(!$mprotagonistas->EOF){ ?>
					<div class="col">
						<div class="card h-100">
							<div class="card-body"><p class="card-text"><?php echo $mprotagonistas->fields["texto"] ?></p></div>
							<div class="card-body"><p class="card-text"><?php echo $mprotagonistas->fields["titulo"] ?></p></div>
						</div>
					</div>
					<?php }$mprotagonistas->MoveNext();if(!$mprotagonistas->EOF){ ?>
					<div class="col">
						<div class="card h-100">
							<div class="card-body"><p class="card-text"><?php echo $mprotagonistas->fields["texto"] ?></p></div>
							<div class="card-body"><p class="card-text"><?php echo $mprotagonistas->fields["titulo"] ?></p></div>
						</div>
					</div>
					<?php } ?>
				</div>
			</div>
			<?php if($total_paginasmp > 1){ ?>
				<div class="row justify-content-center text-center">
					<div class="col">
						<!-- paginador amarillo -->
						<div class="c-paginador c-paginador-amarillo d-flex align-items-center">
							<div class="arrow">
								<button role="button" onclick="window.location.href='mujeres?pmp=<?php echo $pmp - 1; ?>'"><i class="icon i-arrow-left"></i></button>
							</div>
							<?php
							//muestro los distintos índices de las páginas, si es que hay varias páginas
							for ($i = 1; $i <= $total_paginasmp; $i++){
								if($pmp == $i){
									//si muestro el índice de la página actual, no coloco enlace
									?>
									<div class="btn-circulo btn-circulo-amarillo"><button role="button" style="background-color: #FFCE00;color: #ffffff;" value="<?php echo $i; ?>"><?php echo $i; ?></button></div>
								<?php }else{ ?>
									<div class="btn-circulo btn-circulo-amarillo"><button role="button" value="'.$i.'" onclick="window.location.href='mujeres?pmp=<?php echo $i; ?>#muprotagonistastit'"><?php echo $i; ?></button></div>
									<?php
								}
								//si el índice no corresponde con la página mostrada actualmente, coloco el enlace para ir a esa página
							}
							?>
							<div class="arrow">
								<button role="button" onclick="window.location.href='mujeres?pmp=<?php echo $pmp + 1; ?>'"><i class="icon i-arrow-right"></i></button>
							</div>
						</div>
					</div>
				</div>
			<?php }  ?>
			<div class="col-10 d-none d-lg-block"><hr></div>
		</div>
	</div>
</div>


<!-- Liderezas noticias -->
<div class="container-fluid mb-3" id="lideresastit">
	<div class="container ttGrand">
		<div class="row justify-content-center align-items-center mt-3 mb-5">
			<div class="col-2 col-lg-1"><img src="img/hmorado.svg" class="img-fluid" alt="" /></div>
			<div class="col-10 col-lg-11 ttGran7"><h2 class="morado pt-3 fs-30">Historias de lideresas</h2></div>
		</div>
		<div class="row justify-content-center align-items-center py-5">
			<div class="col-10">
				<div class="row row-cols-1 row-cols-md-3 g-4">
					<?php if(!$noticias->EOF){ ?>
					<div class="col">
						<div class="card h-100 noticia">
							<div class="imagen-noticia">
								<img src="<?php echo $noticias->fields["img"]; ?>" class="card-img-top" alt="" />
							</div>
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
							<div class="imagen-noticia">
								<img src="<?php echo $noticias->fields["img"]; ?>" class="card-img-top" alt="" />
							</div>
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
							<div class="imagen-noticia">
								<img src="<?php echo $noticias->fields["img"]; ?>" class="card-img-top" alt="" />
							</div>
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
