<?php
$banners = $db->Execute("SELECT * FROM bannersHome WHERE seccion=9");
$rssql = $db->Execute("SELECT * FROM contenidos WHERE seccion=9");
$archivosgenerales = $db->Execute("SELECT * FROM archivosGenerales WHERE seccion=9");
$rssqlnuevo = $db->Execute("SELECT * FROM contenidos WHERE seccion=9 AND estado=1 AND nuevocontenido=1");
//$videoypodcast = $db->Execute("SELECT * FROM videoypodcasts WHERE estado=1 AND tipo=1 ORDER BY orden");
//libros
$paginalib = $_GET["paginalib"];
if(!$paginalib){$paginalib = 1;}
$wherelibro = "";
if(isset($_POST["ano"]) && $_POST["ano"] != ""){$wherelibro .= " AND YEAR(fecha)='" . $_POST["ano"] . "'";}
if(isset($_POST["tema"]) && $_POST["tema"] != ""){$wherelibro .= " AND tema like '%" . $_POST["tema"] . "%'";}
if(isset($_POST["producto"]) && $_POST["producto"] != ""){$wherelibro .= " AND producto like '%" . $_POST["producto"] . "%'";}
$libros = $db->pageExecute("SELECT  * FROM libros WHERE estado=1 " . $wherelibro . " ORDER BY fecha DESC", 4, $paginalib);
$totallibros = $db->Execute("SELECT count(*) as total FROM libros WHERE estado=1 " . $wherelibro);
$total_paginaslib = ceil($totallibros->fields["total"] / 4);
//revistas
$whererevista = "";
if(isset($_POST["anor"]) && $_POST["anor"] != ""){$whererevista .= "AND periodo like '%" . $_POST["anor"] . "%'";}
if(isset($_POST["temar"]) && $_POST["temar"] != ""){$whererevista .= "AND titulo like '%" . $_POST["temar"] . "%'";}
if(isset($_POST["productor"]) && $_POST["productor"] != ""){$whererevista .= "AND producto like '%" . $_POST["productor"] . "%'";}
$revistalib = $_GET["revistalib"];
if(!$revistalib){$revistalib = 1;}
$revistas = $db->pageExecute("SELECT  * FROM revistas WHERE estado=1 " . $whererevista . " ORDER BY fecha DESC", 8, $revistalib);
$totalrevistas = $db->Execute("SELECT count(*) as total FROM revistas WHERE estado=1 " . $whererevista);
$total_paginasrev = ceil($totalrevistas->fields["total"] / 8);
//videos
$paginasvid = $_GET["paginasvid"];
if(!$paginasvid){$paginasvid = 1;}
$videos = $db->pageExecute("SELECT * FROM videoypodcasts WHERE estado=1 AND tipo=1 ORDER BY orden", 9, $paginasvid);
$totalvideos = $db->Execute("SELECT count(*) as total FROM videoypodcasts WHERE estado=1 AND tipo=1");
$total_paginasvid = ceil($totalvideos->fields["total"] / 9);
//boletines
$paginasbolvid = $_GET["paginasbolvid"];
if(!$paginasbolvid){$paginasbolvid = 1;}
$boletines = $db->pageExecute("SELECT * FROM boletines WHERE estado=1 ORDER BY fecha", 9, $paginasbolvid);
$totalboletines = $db->Execute("SELECT count(*) as total FROM boletines WHERE estado=1");
$total_paginasbolvid = ceil($totalboletines->fields["total"] / 9);
//galerias de imagen
$paginagal = $_GET["paginagal"];
if(!$paginagal){$paginagal = 1;}
$galerias = $db->pageExecute("SELECT * FROM galerias WHERE estado=1", 9, $paginagal);
$totalgalerias = $db->Execute("SELECT count(*) as total FROM galerias WHERE estado=1");
$total_paginasgal = ceil($totalgalerias->fields["total"] / 9);
?>
<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-8JE9E6WFTB"></script>
<script>
  window.dataLayer = window.dataLayer || [];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','G-8JE9E6WFTB');
</script>
<meta name="description" content="Conozca y descargue de manera gratuita publicaciones del sector hortifrutícola, que tienen como objetivo contribuir con el desarrollo integral del subsector.">
<meta name="keywords" content="libros,revistas,boletines,documentos,videos,podcast,Galería fotográfica,Paute con nosotros,Cronograma,Inversión">
<section class="bloq-sup">
  <div class="b-height30"></div>
  <div class="box-titulo">
    <div class="container">
      <div class="b-width85 box-center">
        <div class="row ttGrand">
          <div class="col-sm-6">
            <div class="row">
              <div class="col-4 col-md-4 align-self-center rectborder">
                <img src="<?php echo $rssql->fields["img"]; ?>" title="<?php echo $rssql->fields["alt1"]; ?>" alt="<?php echo $rssql->fields["alt1"]; ?>"  class="img-fluid" />
              </div>
              <div class="col-8 col-md-8 align-self-center"><h2 class="rojo"><?php echo $rssql->fields["titulo"]; ?></h2></div>
            </div>
          </div>
          <div class="col-sm-6 align-self-center"><p><?php echo $rssql->fields["subtitulo"]; ?></p></div>
        </div>
      </div><!-- 85% =======-->
    </div><!-- fin container =======-->
  </div>
  <div class="b-height30"></div>
  <?php if($banners->fields["estado"] == 1){ ?>
    <a target="_blank" href="<?php echo $banners->fields["vinculo"]; ?>"> <img src="<?php echo $banners->fields["img"]; ?>" title="<?php echo $banners->fields["alt1"]; ?>" alt="<?php echo $banners->fields["alt1"]; ?>" class="img-fluid pc"></a>
    <a target="_blank" href="<?php echo $banners->fields["vinculo"]; ?>"> <img src="<?php echo $banners->fields["img"]; ?>" title="<?php echo $banners->fields["alt1"]; ?>" alt="<?php echo $banners->fields["alt1"]; ?>" class="img-fluid mobil"></a>
  <?php } ?>
</section>

<section class="menuInt">
  <div class="container-fluid sinespa">
    <div class="row" style="--bs-gutter-x: 0rem !important;">
      <div class="col-6 col-sm sinespa"><a class="itemR1 submenuint menurojo" href="#libros">Libros</a></div>
      <div class="col-6 col-sm sinespa"><a class="itemR2 submenuint menurojo" href="#revistas">Revista F&H </a></div>
      <div class="col-6 col-sm sinespa"><a class="itemR3 submenuint menurojo" href="#ejecutores">Documentos para ejecutores</a></div>
      <div class="col-6 col-sm sinespa"><a class="itemR4 submenuint menurojo" href="#videos">Videos</a></div>
      <div class="col-6 col-sm sinespa"><a class="itemR5 submenuint menurojo" href="#podcast">Podcast</a></div>
      <div class="col-6 col-sm sinespa"><a class="itemR6 submenuint menurojo" href="#galerias1">Galería Fotográfica</a></div>
      <!--<div class="col-sm sinespa"><a class="itemR7 submenuint menurojo" href="#pautaconm">Paute con nosotros</a></div>-->
    </div>
  </div>
</section>

<div class="b-height60"></div>

<div class="container">
  <div class="b-width80 box-center">
    <section>
      <div class="row align-items-center">
        <div class="col-sm-6">
          <div class="intitulo middle">
            <img src="assets/img/biblioteca/iconblio1.png" class="img-fluid" />
            <h2 class="rojo"><?php $rssql->MoveNext(); echo $rssql->fields["titulo"]; ?></h2>
          </div>
          <div class="b-height15"></div>
          <p class="textparrafo"><?php echo $rssql->fields["texto1"]; ?></p>
        </div>
        <div class="col-sm-6">
          <img src="<?php echo $rssql->fields["img"]; ?>" title="<?php echo $rssql->fields["alt1"]; ?>" alt="<?php echo $rssql->fields["alt1"]; ?>" class="img-fluid" />
        </div>
      </div>
      <div class="b-height15"></div>
      <form name="formulariolibros" id="formulariolibros" action="biblioteca#libros" method="POST" class="form-int">
        <!--div class="col-sm-6">
          <p class="textparrafo"><?php echo $rssql->fields["texto1"]; ?></p>
        </div-->
  </div>
  <div class="b-height15"></div>
  <div class="row">
    <div class="col-sm-3">
      <select name="ano" id="ano" class="selec-report">
        <option value="">Todos los Años</option>
        <option <?php if(isset($_POST["ano"]) && $_POST["ano"] == "2025"){echo "selected";} ?>>2025</option>
        <option <?php if(isset($_POST["ano"]) && $_POST["ano"] == "2024"){echo "selected";} ?>>2024</option>
        <option <?php if(isset($_POST["ano"]) && $_POST["ano"] == "2023"){echo "selected";} ?>>2023</option>
        <option <?php if(isset($_POST["ano"]) && $_POST["ano"] == "2022"){echo "selected";} ?>>2022</option>
        <option <?php if(isset($_POST["ano"]) && $_POST["ano"] == "2021"){echo "selected";} ?>>2021</option>
        <option <?php if(isset($_POST["ano"]) && $_POST["ano"] == "2020"){echo "selected";} ?>>2020</option>
        <option <?php if(isset($_POST["ano"]) && $_POST["ano"] == "2019"){echo "selected";} ?>>2019</option>
        <option <?php if(isset($_POST["ano"]) && $_POST["ano"] == "2018"){echo "selected";} ?>>2018</option>
        <option <?php if(isset($_POST["ano"]) && $_POST["ano"] == "2017"){echo "selected";} ?>>2017</option>
        <option <?php if(isset($_POST["ano"]) && $_POST["ano"] == "2016"){echo "selected";} ?>>2016</option>
        <option <?php if(isset($_POST["ano"]) && $_POST["ano"] == "2015"){echo "selected";} ?>>2015</option>
        <option <?php if(isset($_POST["ano"]) && $_POST["ano"] == "2014"){echo "selected";} ?>>2014</option>
        <option <?php if(isset($_POST["ano"]) && $_POST["ano"] == "2013"){echo "selected";} ?>>2013</option>
        <option <?php if(isset($_POST["ano"]) && $_POST["ano"] == "2012"){echo "selected";} ?>>2012</option>
        <option <?php if(isset($_POST["ano"]) && $_POST["ano"] == "2011"){echo "selected";} ?>>2011</option>
        <option <?php if(isset($_POST["ano"]) && $_POST["ano"] == "2010"){echo "selected";} ?>>2010</option>
        <option <?php if(isset($_POST["ano"]) && $_POST["ano"] == "2009"){echo "selected";} ?>>2009</option>
        <option <?php if(isset($_POST["ano"]) && $_POST["ano"] == "2008"){echo "selected";} ?>>2008</option>
        <option <?php if(isset($_POST["ano"]) && $_POST["ano"] == "2007"){echo "selected";} ?>>2007</option>
        <option <?php if(isset($_POST["ano"]) && $_POST["ano"] == "2006"){echo "selected";} ?>>2006</option>
        <option <?php if(isset($_POST["ano"]) && $_POST["ano"] == "2005"){echo "selected";} ?>>2005</option>
      </select>
    </div>
    <div class="col-sm-3">
      <input type="text" name="tema" id="tema" class="input-text" value="<?php if(isset($_POST["tema"]) && $_POST["tema"] != ""){echo $_POST["tema"];} ?>" placeholder="Tema" />
    </div>
    <div class="col-sm-3">
      <input type="text" name="producto" id="producto" class="input-text" value="<?php if(isset($_POST["producto"]) && $_POST["producto"] != ""){echo $_POST["producto"];} ?>" placeholder="Producto" />
    </div>
    <div class="col-sm-3">
      <div class="btn-rectangulo btn-rectangulo-rojo" style="position: absolute; right: 0; top:-9px;">
        <a href="javascript:{}" onclick="document.getElementById('formulariolibros').submit();" style="color: white; text-decoration: none;">
          <span>Buscar</span>
          <i class="icon i-arrow-large-right"></i>
        </a>
      </div>
      <!--<button class="btbusca bakrojo pc" href="javascript:{}" onclick="document.getElementById('formulariolibros').submit();" type="button">Buscar</button>
      <button class="btbusca bakrojo mobil" href="javascript:{}" onclick="document.getElementById('formulariolibros').submit();" type="button"><img src="assets/img/biblioteca/lupabiblio.png"></button>-->
    </div>
  </div>
  </form>
  </section>
  <div class="b-height30"></div>
  <div id="libros"></div>
  <section>
    <span class="linenegra"></span>
    <div class="b-height10"></div>
<?php
 if(!$libros->EOF){
	while(!$libros->EOF){ ?>
      <div class="box-libro">
        <div class="row">
          <div class="col-lg-5 sinespa">
            <div class="row">
              <div class="col-sm-6 col-6 sinespa">
                <div class="box-img-biblio" style="background-image: url(<?php echo $libros->fields["img"]; ?>)" title="<?php echo $libros->fields["alt1"]; ?>" alt="<?php echo $libros->fields["alt1"]; ?>"></div>
                <img src="<?php echo $libros->fields["img"]; ?>" title="<?php echo $libros->fields["alt1"]; ?>" alt="<?php echo $libros->fields["alt1"]; ?>" class="img-fluid mobil">
              </div>
              <div class="col-sm-6 col-6">
                <div class="datoslibro">
                  <span><?php echo $libros->fields["fecha"]; ?></span>
                  <h2><?php echo $libros->fields["titulo"]; ?></h2>
                  <p><?php echo $libros->fields["subtitulo"]; ?></p>
                </div>
                <div class="btn-circulo btn-circulo-rojo flechabaja" style="margin-top: -5px;">
                  <a href="<?php echo $libros->fields["archivo"]; ?>">
                    <i class="icon i-arrow-short-down"></i>
                  </a>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-2"></div>
          <?php $libros->MoveNext();
          if(!$libros->EOF){ ?>
            <div class="col-lg-5 sinespa">
              <div class="row">
                <div class="col-sm-6 col-6 sinespa">
                  <div class="box-img-biblio" style="background-image: url(<?php echo $libros->fields["img"]; ?>)" title="<?php echo $libros->fields["alt1"]; ?>" alt="<?php echo $libros->fields["alt1"]; ?>"></div>
                  <img src="<?php echo $libros->fields["img"]; ?>" title="<?php echo $libros->fields["alt1"]; ?>" alt="<?php echo $libros->fields["alt1"]; ?>" class="img-fluid mobil">
                </div>
                <div class="col-sm-6 col-6">
                  <div class="datoslibro">
                    <span><?php echo $libros->fields["fecha"]; ?></span>
                    <h2><?php echo $libros->fields["titulo"]; ?></h2>
                    <p><?php echo $libros->fields["subtitulo"]; ?></p>
                  </div>
                  <div class="btn-circulo btn-circulo-rojo flechabaja" style="margin-top: -5px;">
                    <a href="<?php echo $libros->fields["archivo"]; ?>">
                      <i class="icon i-arrow-short-down"></i>
                    </a>
                  </div>
                </div>
              </div>
            </div>
          <?php } ?>
        </div>
      </div>
    <?php $libros->MoveNext();
    } }else{
		  echo '<div style="color: red; text-align: center;">No se encontraron resultados</div>';
	} ?>
    <div class="b-height30"></div>
    <?php if($total_paginaslib > 1){ ?>
			<div class="row justify-content-center">
				<div class="">
					<div class="c-paginador c-paginador-rojo d-flex align-items-center">
						<div class="arrow">
							<button role="button" onclick="window.location.href='biblioteca?paginalib=<?php echo $paginalib - 1; ?>#libros'">
								<i class="icon i-arrow-left"></i>
							</button>
						</div>
						<?php for($i=1;$i<=$total_paginaslib;$i++){if($paginalib == $i){ ?>
							<div class="btn-circulo btn-circulo-rojo">
								<button role="button" style="background-color: #FF0000;color: #ffffff;" value="<?php echo $i; ?>"><?php echo $i; ?></button>
							</div>
						<?php }else{ ?>
							<div class="btn-circulo btn-circulo-rojo">
								<button role="button" value="<?php echo $i; ?>" onclick="window.location.href='biblioteca?paginalib=<?php echo $i; ?>#libros'"><?php echo $i; ?></button>
							</div>
						<?php }} ?>
						<div class="arrow">
							<button role="button" onclick="window.location.href='biblioteca?paginalib=<?php echo $paginalib + 1; ?>#libros'">
								<i class="icon i-arrow-right"></i>
							</button>
						</div>
					</div>
				</div>
			</div>
      <!--nav aria-label="Page navigation example">
        <ul class="pagination justify-content-center pbiblio">
          <li class="pagt">
            <a class="" href="biblioteca?paginalib=<?php echo $paginalib - 1; ?>#libros" aria-label="Previous">
              <span aria-hidden="true">&laquo;</span>
            </a>
          </li>
          <?php
          //muestro los distintos índices de las páginas, si es que hay varias páginas
          for ($i = 1; $i <= $total_paginaslib; $i++){
            if($paginalib == $i){
              //si muestro el índice de la página actual, no coloco enlace
          ?>
              <li class="paget"><a class="" href="#" style="color: #fff;background-color: #FF0000;"><?php echo $i; ?></a></li>
            <?php
            }else{
            ?>
              <li class="paget"><a class="" href="biblioteca?paginalib=<?php echo $i; ?>#libros"><?php echo $i; ?></a></li>
          <?php
            }
            //si el índice no corresponde con la página mostrada actualmente, coloco el enlace para ir a esa página
          }
          ?>
          <li class="pagt"><a class="" href="biblioteca?paginalib=<?php echo $paginalib + 1; ?>#libros" aria-label="Next"><span aria-hidden="true">&raquo;</span></a></li>
        </ul>
      </nav>
  </section-->
<?php }  ?>
<div id="revistas"></div>
<div class="b-height60"></div>
<section>
  <div class="row align-items-center">
    <div class="col-sm-6">
      <div class="intitulo middle">
        <img src="<?php $rssql->MoveNext();echo $rssql->fields["img"]; ?>" title="<?php echo $rssql->fields["alt1"]; ?>" alt="<?php echo $rssql->fields["alt1"]; ?>" class="img-fluid" />
        <h2 class="rojo"> <?php echo $rssql->fields["titulo"]; ?></h2>
      </div>
      <div class="b-height15"></div>
    </div>
    <form name="formulariorevista" id="formulariorevista" action="biblioteca#revistas" method="POST">
      <div class="col-sm-6"><p class="textparrafo"><?php echo $rssql->fields["texto1"]; ?></p></div>
  </div>
  <div class="b-height15"></div>
  <div class="row">
    <div class="col-sm-3">
      <select name="anor" id="anor">
        <option value="">Todos los Años</option>
        <option <?php if(isset($_POST["anor"]) && $_POST["anor"] == "2025"){echo "selected";} ?>>2025</option>
        <option <?php if(isset($_POST["anor"]) && $_POST["anor"] == "2024"){echo "selected";} ?>>2024</option>
        <option <?php if(isset($_POST["anor"]) && $_POST["anor"] == "2023"){echo "selected";} ?>>2023</option>
        <option <?php if(isset($_POST["anor"]) && $_POST["anor"] == "2022"){echo "selected";} ?>>2022</option>
        <option <?php if(isset($_POST["anor"]) && $_POST["anor"] == "2021"){echo "selected";} ?>>2021</option>
        <option <?php if(isset($_POST["anor"]) && $_POST["anor"] == "2020"){echo "selected";} ?>>2020</option>
        <option <?php if(isset($_POST["anor"]) && $_POST["anor"] == "2019"){echo "selected";} ?>>2019</option>
        <option <?php if(isset($_POST["anor"]) && $_POST["anor"] == "2018"){echo "selected";} ?>>2018</option>
        <option <?php if(isset($_POST["anor"]) && $_POST["anor"] == "2017"){echo "selected";} ?>>2017</option>
        <option <?php if(isset($_POST["anor"]) && $_POST["anor"] == "2016"){echo "selected";} ?>>2016</option>
        <option <?php if(isset($_POST["anor"]) && $_POST["anor"] == "2015"){echo "selected";} ?>>2015</option>
        <option <?php if(isset($_POST["anor"]) && $_POST["anor"] == "2014"){echo "selected";} ?>>2014</option>
        <option <?php if(isset($_POST["anor"]) && $_POST["anor"] == "2013"){echo "selected";} ?>>2013</option>
        <option <?php if(isset($_POST["anor"]) && $_POST["anor"] == "2012"){echo "selected";} ?>>2012</option>
        <option <?php if(isset($_POST["anor"]) && $_POST["anor"] == "2011"){echo "selected";} ?>>2011</option>
        <option <?php if(isset($_POST["anor"]) && $_POST["anor"] == "2010"){echo "selected";} ?>>2010</option>
        <option <?php if(isset($_POST["anor"]) && $_POST["anor"] == "2009"){echo "selected";} ?>>2009</option>
        <option <?php if(isset($_POST["anor"]) && $_POST["anor"] == "2008"){echo "selected";} ?>>2008</option>
        <option <?php if(isset($_POST["anor"]) && $_POST["anor"] == "2007"){echo "selected";} ?>>2007</option>
        <option <?php if(isset($_POST["anor"]) && $_POST["anor"] == "2006"){echo "selected";} ?>>2006</option>
        <option <?php if(isset($_POST["anor"]) && $_POST["anor"] == "2005"){echo "selected";} ?>>2005</option>
      </select>
    </div>
    <div class="col-sm-3">
      <input type="text" name="temar" id="temar" value="<?php if(isset($_POST["temar"]) && $_POST["temar"] != ""){echo $_POST["temar"];} ?>" placeholder="Tema" />
    </div>
    <div class="col-sm-3">
      <input type="text" name="productor" id="productor" value="<?php if(isset($_POST['productor']) && $_POST['productor'] != ''){echo $_POST['productor'];} ?>" placeholder="Producto" />
    </div>
    <div class="col-sm-3">
      <div class="btn-rectangulo btn-rectangulo-rojo" style="position: absolute; right: 0; top:-9px;">
        <a href="javascript:{}" onclick="document.getElementById('formulariorevista').submit();" style="color: white; text-decoration: none;">
          <span>Buscar</span>
          <i class="icon i-arrow-large-right"></i>
        </a>
      </div>
      <!---<button class="btbusca bakrojo pc" href="javascript:{}" onclick="document.getElementById('formulariorevista').submit();" type="button">Buscar</button>
      <button class="btbusca bakrojo mobil" href="javascript:{}" onclick="document.getElementById('formulariorevista').submit();" type="button"><img src="assets/img/biblioteca/lupabiblio.png"></button>
    </div>-->
    </div>
    </form>
</section>
<div class="b-height30"></div>
<section>
  <span class="linenegra"></span>
  <div class="b-height10"></div>
<?php
  if(!$revistas->EOF){
  while(!$revistas->EOF){ ?>
    <div class="box-libro">
      <div class="row">
        <?php if(!$revistas->EOF){ ?>
          <div class="col-sm-3 col-6">
            <div class="box-revista pc" style="background-image: url(<?php echo $revistas->fields["img"]; ?>) !important;" title="<?php echo $revistas->fields["alt1"]; ?>" alt="<?php echo $revistas->fields["alt1"]; ?>"></div>
            <img src="<?php echo $revistas->fields["img"]; ?>" title="<?php echo $revistas->fields["alt1"]; ?>" alt="<?php echo $revistas->fields["alt1"]; ?>" class="img-fluid mobil">
            <div class="b-height10"></div>
            <div class="datosrevista">
              <div class="row">
                <div class="col-8 sinespa">
                  <span><?php echo $revistas->fields["periodo"]; ?></span>
                  <h2>F&H No. <?php echo $revistas->fields["edicion"]; ?></h2>
                </div>
                <div class="col-4 sinespa">
                  <div class="btn-circulo btn-circulo-rojo flechabaja"><a href="<?php echo $revistas->fields["archivo"]; ?>"><i class="icon i-arrow-short-down"></i></a></div>
                </div>
              </div>
            </div>
          </div>
        <?php }
        $revistas->MoveNext();   ?>
        <?php if(!$revistas->EOF){ ?>
          <div class="col-sm-3 col-6">
            <div class="box-revista pc" style="background-image: url(<?php echo $revistas->fields["img"]; ?>) !important;" title="<?php echo $revistas->fields["alt1"]; ?>" alt="<?php echo $revistas->fields["alt1"]; ?>"></div>
            <img src="<?php echo $revistas->fields["img"]; ?>" title="<?php echo $revistas->fields["alt1"]; ?>" alt="<?php echo $revistas->fields["alt1"]; ?>" class="img-fluid mobil">
            <div class="b-height10"></div>
            <div class="datosrevista">
              <div class="row">
                <div class="col-8 sinespa">
                  <span><?php echo $revistas->fields["periodo"]; ?></span>
                  <h2>F&H No. <?php echo $revistas->fields["edicion"]; ?></h2>
                </div>
                <div class="col-4 sinespa">
                  <div class="btn-circulo btn-circulo-rojo flechabaja"><a href="<?php echo $revistas->fields["archivo"]; ?>"><i class="icon i-arrow-short-down"></i></a></div>
                </div>
              </div>
            </div>
          </div>
        <?php }
        $revistas->MoveNext();   ?>
        <?php if(!$revistas->EOF){ ?>
          <div class="col-sm-3 col-6">
            <div class="box-revista pc" style="background-image: url(<?php echo $revistas->fields["img"]; ?>) !important;" title="<?php echo $revistas->fields["alt1"]; ?>" alt="<?php echo $revistas->fields["alt1"]; ?>"></div>
            <img src="<?php echo $revistas->fields["img"]; ?>" title="<?php echo $revistas->fields["alt1"]; ?>" alt="<?php echo $revistas->fields["alt1"]; ?>" class="img-fluid mobil">
            <div class="b-height10"></div>
            <div class="datosrevista">
              <div class="row">
                <div class="col-8 sinespa">
                  <span><?php echo $revistas->fields["periodo"]; ?></span>
                  <h2>F&H No. <?php echo $revistas->fields["edicion"]; ?></h2>
                </div>
                <div class="col-4 sinespa">
                  <div class="btn-circulo btn-circulo-rojo flechabaja"><a href="<?php echo $revistas->fields["archivo"]; ?>"><i class="icon i-arrow-short-down"></i></a></div>
                </div>
              </div>
            </div>
          </div>
        <?php }
        $revistas->MoveNext();   ?>
        <?php if(!$revistas->EOF){ ?>
          <div class="col-sm-3 col-6">
            <div class="box-revista pc" style="background-image: url(<?php echo $revistas->fields["img"]; ?>) !important;" title="<?php echo $revistas->fields["alt1"]; ?>" alt="<?php echo $revistas->fields["alt1"]; ?>" ></div>
            <img src="<?php echo $revistas->fields["img"]; ?>" title="<?php echo $revistas->fields["alt1"]; ?>" alt="<?php echo $revistas->fields["alt1"]; ?>" class="img-fluid mobil">
            <div class="b-height10"></div>
            <div class="datosrevista">
              <div class="row">
                <div class="col-8 sinespa">
                  <span><?php echo $revistas->fields["periodo"]; ?></span>
                  <h2>F&H No. <?php echo $revistas->fields["edicion"]; ?></h2>
                </div>
                <div class="col-4 sinespa">
                  <div class="btn-circulo btn-circulo-rojo flechabaja"><a href="<?php echo $revistas->fields["archivo"]; ?>"><i class="icon i-arrow-short-down"></i></a></div>
                </div>
              </div>
            </div>
          </div>
        <?php }
        $revistas->MoveNext();   ?>
      </div>
    </div>
  <?php   } }else{
	    echo '<div style="color: red; text-align: center;">No se encontraron resultados</div>';
  } ?>
  <div class="b-height30"></div>
  <?php if($total_paginasrev > 1){ ?>
			<div class="row justify-content-center">
				<div class="">
					<div class="c-paginador c-paginador-rojo d-flex align-items-center">
						<div class="arrow">
							<button role="button" onclick="window.location.href='biblioteca?revistalib=<?php echo $revistalib - 1; ?>#revistas'">
								<i class="icon i-arrow-left"></i>
							</button>
						</div>
						<?php for($i=1;$i<=$total_paginasrev;$i++){if($revistalib == $i){ ?>
							<div class="btn-circulo btn-circulo-rojo">
								<button role="button" style="background-color: #FF0000;color: #ffffff;" value="<?php echo $i; ?>"><?php echo $i; ?></button>
							</div>
						<?php }else{ ?>
							<div class="btn-circulo btn-circulo-rojo">
								<button role="button" value="<?php echo $i; ?>" onclick="window.location.href='biblioteca?revistalib=<?php echo $i; ?>#revistas'"><?php echo $i; ?></button>
							</div>
						<?php }} ?>
						<div class="arrow">
							<button role="button" onclick="window.location.href='biblioteca?revistalib=<?php echo $revistalib + 1; ?>#revistas'">
								<i class="icon i-arrow-right"></i>
							</button>
						</div>
					</div>
				</div>
			</div>
    <!--nav aria-label="Page navigation example">
      <ul class="pagination justify-content-center pbiblio">
        <li class="pagt">
          <a class="" href="biblioteca?paginalib=<?php echo $revistalib - 1; ?>#revistas" aria-label="Previous">
            <span aria-hidden="true">&laquo;</span>
          </a>
        </li>
        <?php
        //muestro los distintos índices de las páginas, si es que hay varias páginas
        for ($i = 1; $i <= $total_paginasrev; $i++){
          if($revistalib == $i){
            //si muestro el índice de la página actual, no coloco enlace
        ?>
            <li class="paget"><a class="" href="#" style="color: #fff;background-color: #FF0000;"><?php echo $i; ?></a></li>
          <?php
          }else{
          ?>
            <li class="paget"><a class="" href="biblioteca?revistalib=<?php echo $i; ?>#revistas"><?php echo $i; ?></a></li>
        <?php
          }
          //si el índice no corresponde con la página mostrada actualmente, coloco el enlace para ir a esa página
        }
        ?>
        <li class="pagt">
          <a class="" href="biblioteca?revistalib=<?php echo $revistalib + 1; ?>#revistas" aria-label="Next"><span aria-hidden="true">&raquo;</span></a>
        </li>
      </ul>
    </nav-->
</section>
<?php }  ?>
<div class="b-height30"></div>
<div class="row align-items-center bakrojo">
  <div class="col-sm-6 sinespa">
    <img src="<?php $rssql->MoveNext();echo $rssql->fields["img"]; ?>" title="<?php echo $rssql->fields["alt1"]; ?>" alt="<?php echo $rssql->fields["alt1"]; ?>" class="img-fluid" />
  </div>
  <div class="col-sm-6 bakrojo sinespa text-center">
    <h2 class="txtbn b-width70 box-center texbiblio"><?php echo $rssql->fields["subtitulo"]; ?></h2>
    <div class="tbton middle">
      <div class="d-flex flex-column flex-md-row justify-content-around">
        <div class="d-flex align-items-center">
          <h2><?php echo $rssql->fields["titulo"]; ?></h2>
          <div class="btn-arrow btn-arrow-right btn-arrow-rojo"><a href="#"><i class="icon i-arrow-large-right"></i></a></div>
        </div>
      </div>
    </div>
  </div>
</div>
<div class="b-height30"></div>

<!-- Boletines -->
<section>
    <div class="b-height45" id="podcast"></div>
    <div class="row align-items-center">
      <div class="col-sm-6">
        <div class="intitulo middle">
          <img src="assets/img/biblioteca/iconblio2.png" class="img-fluid" />
          <h2 class="rojo">Boletines</h2>
        </div>
        <div class="b-height15"></div>
      </div>
    </div>
  <span class="linenegra"></span>
  <div class="b-height10"></div>
  <?php while(!$boletines->EOF){ ?>
    <div class="box-boletin">
      <div class="row">
        <?php if(!$boletines->EOF){ ?>
          <a href="boletin?id=<?php echo $boletines->fields["id"]; ?>" style="text-decoration:none; color:black;"><div class="col-sm-3 col-6">
            <div class="box-revista pc" style="background-image: url(<?php echo $boletines->fields["img"]; ?>) !important;" title="<?php echo $boletines->fields["alt1"]; ?>" alt="<?php echo $boletines->fields["alt1"]; ?>"></div>
            <img src="<?php echo $boletines->fields["img"]; ?>" title="<?php echo $boletines->fields["alt1"]; ?>" alt="<?php echo $boletines->fields["alt1"]; ?>"  class="img-fluid mobil">
            <div class="b-height10"></div>
            <div class="datosboletines">
              <div class="row">
                <div class="col-8 sinespa">
                  <span><?php echo $boletines->fields["fecha"]; ?></span>
                  <h2><?php echo $boletines->fields["titulo"]; ?></h2>
                </div>
              </div>
            </div>
          </div>
		  </a>
        <?php }
        $boletines->MoveNext();   ?>
        <?php if(!$boletines->EOF){ ?>
          <a href="boletin?id=<?php echo $boletines->fields["id"]; ?>" style="text-decoration:none; color:black;"><div class="col-sm-3 col-6">
            <div class="box-revista pc" style="background-image: url(<?php echo $boletines->fields["img"]; ?>) !important;" title="<?php echo $boletines->fields["alt1"]; ?>" alt="<?php echo $boletines->fields["alt1"]; ?>"></div>
            <img src="<?php echo $boletines->fields["img"]; ?>" title="<?php echo $boletines->fields["alt1"]; ?>" alt="<?php echo $boletines->fields["alt1"]; ?>" class="img-fluid mobil">
            <div class="b-height10"></div>
            <div class="datosboletines">
              <div class="row">
                <div class="col-8 sinespa">
                  <span><?php echo $boletines->fields["fecha"]; ?></span>
                  <h2><?php echo $boletines->fields["titulo"]; ?></h2>
                </div>
              </div>
            </div>
          </div>
		  </a>
        <?php }
        $boletines->MoveNext();   ?>
        <?php if(!$boletines->EOF){ ?>
          <a href="boletin?id=<?php echo $boletines->fields["id"]; ?>" style="text-decoration:none; color:black;"><div class="col-sm-3 col-6">
            <div class="box-revista pc" style="background-image: url(<?php echo $boletines->fields["img"]; ?>) !important;" title="<?php echo $boletines->fields["alt1"]; ?>" alt="<?php echo $boletines->fields["alt1"]; ?>" ></div>
            <img src="<?php echo $boletines->fields["img"]; ?>" title="<?php echo $boletines->fields["alt1"]; ?>" alt="<?php echo $boletines->fields["alt1"]; ?>" class="img-fluid mobil">
            <div class="b-height10"></div>
            <div class="datosboletines">
              <div class="row">
                <div class="col-8 sinespa">
                  <span><?php echo $boletines->fields["fecha"]; ?></span>
                  <h2><?php echo $boletines->fields["titulo"]; ?></h2>
                </div>
              </div>
            </div>
          </div>
		  </a>
        <?php }
        $boletines->MoveNext();   ?>
        <?php if(!$boletines->EOF){ ?>
          <a href="boletin?id=<?php echo $boletines->fields["id"]; ?>" style="text-decoration:none; color:black;"><div class="col-sm-3 col-6">
            <div class="box-revista pc" style="background-image: url(<?php echo $boletines->fields["img"]; ?>) !important;" title="<?php echo $boletines->fields["alt1"]; ?>" alt="<?php echo $boletines->fields["alt1"]; ?>"></div>
            <img src="<?php echo $boletines->fields["img"]; ?>" title="<?php echo $boletines->fields["alt1"]; ?>" alt="<?php echo $boletines->fields["alt1"]; ?>"  class="img-fluid mobil">
            <div class="b-height10"></div>
            <div class="datosboletines">
              <div class="row">
                <div class="col-8 sinespa">
                  <span><?php echo $boletines->fields["fecha"]; ?></span>
                  <h2><?php echo $boletines->fields["titulo"]; ?></h2>
                </div>
              </div>
            </div>
          </div>
		  </a>
        <?php }
        $boletines->MoveNext();   ?>
      </div>
    </div>
  <?php } ?>
  <div class="b-height30"></div>
  <?php if($total_paginasbolvid > 1){ ?>
			<div class="row justify-content-center">
				<div class="">
					<div class="c-paginador c-paginador-rojo d-flex align-items-center">
						<div class="arrow">
							<button role="button" onclick="window.location.href='biblioteca?paginasbolvid=<?php echo $paginasbolvid - 1; ?>#boletines'">
								<i class="icon i-arrow-left"></i>
							</button>
						</div>
						<?php for($i=1;$i<=$total_paginasbolvid;$i++){if($paginasbolvid == $i){ ?>
							<div class="btn-circulo btn-circulo-rojo">
								<button role="button" style="background-color: #FF0000;color: #ffffff;" value="<?php echo $i; ?>"><?php echo $i; ?></button>
							</div>
						<?php }else{ ?>
							<div class="btn-circulo btn-circulo-rojo">
								<button role="button" value="<?php echo $i; ?>" onclick="window.location.href='biblioteca?paginasbolvid=<?php echo $i; ?>#boletines'"><?php echo $i; ?></button>
							</div>
						<?php }} ?>
						<div class="arrow">
							<button role="button" onclick="window.location.href='biblioteca?paginasbolvid=<?php echo $paginasbolvid + 1; ?>#boletines'">
								<i class="icon i-arrow-right"></i>
							</button>
						</div>
					</div>
				</div>
			</div>
    <!--nav aria-label="Page navigation example">
      <ul class="pagination justify-content-center pbiblio">
        <li class="pagt">
          <a class="" href="biblioteca?paginalib=<?php echo $paginasbolvid - 1; ?>#revistas" aria-label="Previous">
            <span aria-hidden="true">&laquo;</span>
          </a>
        </li>
        <?php
        //muestro los distintos índices de las páginas, si es que hay varias páginas
        for ($i = 1; $i <= $total_paginasbolvid; $i++){
          if($paginasbolvid == $i){
            //si muestro el índice de la página actual, no coloco enlace
        ?>
            <li class="paget"><a class="" href="#" style="color: #fff;background-color: #FF0000;"><?php echo $i; ?></a></li>
          <?php
          }else{
          ?>
            <li class="paget"><a class="" href="biblioteca?paginasbolvid=<?php echo $i; ?>#boletines"><?php echo $i; ?></a></li>
        <?php
          }
          //si el índice no corresponde con la página mostrada actualmente, coloco el enlace para ir a esa página
        }
        ?>
        <li class="pagt">
          <a class="" href="biblioteca?paginasbolvid=<?php echo $paginasbolvid + 1; ?>#boletines" aria-label="Next"><span aria-hidden="true">&raquo;</span></a>
        </li>
      </ul>
    </nav-->
</section>
<?php }  ?>
<div class="b-height60"></div>
</div>
</div>
<div class="bckgris" id="ejecutores">
  <section class="cont-int">
    <div class="container">
      <div class="b-width80 box-center">
        <div class="row">
          <div class="col-sm-7">
            <div class="intitulo middle">
              <img src="assets/img/biblioteca/iconblio3.png" class="img-fluid" />
              <h2 class="rojo"><?php $rssql->MoveNext();echo $rssql->fields["titulo"]; ?></h2>
            </div>
            <div class="b-height30"></div>
            <?php echo $rssql->fields["texto1"]; ?>
          </div>
          <div class="col-sm-5 sinmgMobil">
            <div class="imgprograma-comercio" style="position: relative;">
              <img src="assets/img/biblioteca/biblioteicon.png" class="positonImg">
              <div class="b-width90 float-right">
                <img src="<?php echo $rssql->fields["img"]; ?>" title="<?php echo $rssql->fields["alt1"]; ?>" alt="<?php echo $rssql->fields["alt1"]; ?>"  class="img-fluid imgfull">
              </div>
            </div>
          </div>
        </div>
        <div class="b-height60"></div>
        <div class="collTnt">
          <div class="row sinespa">
            <div class="col-sm-11 col-2 align-self-center sinespa">
              <div class="middle" style="padding: 0:">
                <img src="assets/img/biblioteca/hojitaroja.png" class="img-fluid" />
                <h2 class="htexto"><?php echo $archivosgenerales->fields["nombre"]; ?></h2>
              </div>
            </div>
            <div class="col-sm-1 col-2">
              <div class="btn-circulo btn-circulo-rojo">
                <a href='<?php echo $archivosgenerales->fields["archivo"]; ?>'>
                  <i class="icon i-arrow-short-down"></i>
                </a>
              </div>
            </div>
          </div>
        </div>
        <div class="collTnt">
          <div class="row sinespa">
            <div class="col-sm-11 col-2 align-self-center sinespa">
              <div class="middle" style="padding: 0:">
                <img src="assets/img/biblioteca/hojitaroja.png" class="img-fluid" />
                <h2 class="htexto"><?php $archivosgenerales->MoveNext();echo $archivosgenerales->fields["nombre"]; ?></h2>
              </div>
            </div>
            <div class="col-sm-1 col-2">
              <div class="btn-circulo btn-circulo-rojo">
                <a href='<?php echo $archivosgenerales->fields["archivo"]; ?>'>
                  <i class="icon i-arrow-short-down"></i>
                </a>
              </div>
            </div>
          </div>
        </div>
        <div class="collTnt">
          <div class="row sinespa">
            <div class="col-sm-11 col-2 align-self-center sinespa">
              <div class="middle" style="padding: 0:">
                <img src="assets/img/biblioteca/hojitaroja.png" class="img-fluid" />
                <h2 class="htexto"><?php $archivosgenerales->MoveNext();echo $archivosgenerales->fields["nombre"]; ?> </h2>
              </div>
            </div>
            <div class="col-sm-1 col-2">
              <div class="btn-circulo btn-circulo-rojo">
                <a href='<?php echo $archivosgenerales->fields["archivo"]; ?>'>
                  <i class="icon i-arrow-short-down"></i>
                </a>
              </div>
            </div>
          </div>
        </div>
        <div class="collTnt">
          <div class="row sinespa">
            <div class="col-sm-11 col-2 align-self-center sinespa">
              <div class="middle" style="padding: 0:">
                <img src="assets/img/biblioteca/hojitaroja.png" class="img-fluid" />
                <h2 class="htexto"><?php $archivosgenerales->MoveNext();echo $archivosgenerales->fields["nombre"]; ?></h2>
              </div>
            </div>
            <div class="col-sm-1 col-2">
              <div class="btn-circulo btn-circulo-rojo">
                <a href='<?php echo $archivosgenerales->fields["archivo"]; ?>'>
                  <i class="icon i-arrow-short-down"></i>
                </a>
              </div>
            </div>
          </div>
        </div>
        <div class="b-height15"></div>
        <!--   <div class="d-flex justify-content-around">
        	<div class="d-flex align-items-center">
        		<p class="txt-rojo mb-0"><strong>Ver más informes</strong></p>
        		<div class="btn-circulo-solido btn-circulo-solido-rojo">
        			<button role="button">
        				<i class="icon i-ver-mas"></i>
        			</button>
        		</div>
        	</div>
        </div> -->
        <div class="b-height30"></div>
      </div><!-- 80% =======-->
    </div><!-- fin container =======-->
  </section>
</div>
<div class="b-height60" id="videos"></div>

<!-- Videos -->
<div class="container">
  <div class="b-width80 box-center">
    <div class="row align-items-center">
      <div class="col-sm-6">
        <div class="intitulo middle">
          <img src="assets/img/biblioteca/iconblio2.png" class="img-fluid" />
          <h2 class="rojo">Videos</h2>
        </div>
        <div class="b-height15"></div>
      </div>
    </div>
    <div class="b-height30"></div>
    <span class="linenegra"></span>
    <div class="b-height10"></div>
    <div id="videos"></div>
    <?php while(!$videos->EOF){ ?>
      <div class="box-libro">
        <div class="row">
          <div class="col-sm-4">
            <div class="box-video">
              <iframe src="<?php echo $videos->fields["vinculo"]; ?>?rel=0&hl=es&cc_lang_pref=es&cc_load_policy=1" frameborder="0" allow="autoplay; encrypted-media" allowfullscreen></iframe>
            </div>
            <div class="datosvideo">
              <h2><?php echo $videos->fields["titulo"]; ?></h2>
              <!--   <span>Autor</span> -->
            </div>
          </div>
          <div class="col-sm-4">
            <div class="box-video">
              <iframe src="<?php $videos->MoveNext();echo $videos->fields["vinculo"]; ?>?rel=0&hl=es&cc_lang_pref=es&cc_load_policy=1" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
            </div>
            <div class="datosvideo">
              <h2><?php echo $videos->fields["titulo"]; ?></h2>
              <!-- <span>Autor</span> -->
            </div>
          </div>
          <div class="col-sm-4">
            <div class="box-video">
              <iframe src="<?php $videos->MoveNext();echo $videos->fields["vinculo"]; ?>?rel=0&hl=es&cc_lang_pref=es&cc_load_policy=1" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
            </div>
            <div class="datosvideo">
              <h2><?php echo $videos->fields["titulo"]; ?></h2>
              <!-- <span>Autor</span>-->
            </div>
          </div>
        </div>
      </div>
      <?php $videos->MoveNext();
      if(!$videos->EOF){ ?>
        <div class="box-libro">
          <div class="row">
            <div class="col-sm-4">
              <div class="box-video">
                <iframe src="<?php echo $videos->fields["vinculo"]; ?>?rel=0&hl=es&cc_lang_pref=es&cc_load_policy=1" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
              </div>
              <div class="datosvideo">
                <h2><?php echo $videos->fields["titulo"]; ?></h2>
                <!--   <span>Autor</span> -->
              </div>
            </div>
            <?php $videos->MoveNext();
            if(!$videos->EOF){ ?>
              <div class="col-sm-4">
                <div class="box-video">
                  <iframe src="<?php echo $videos->fields["vinculo"]; ?>?rel=0&hl=es&cc_lang_pref=es&cc_load_policy=1" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                </div>
                <div class="datosvideo">
                  <h2><?php echo $videos->fields["titulo"]; ?></h2>
                  <!-- <span>Autor</span> -->
                </div>
              </div>
            <?php } ?>
            <?php $videos->MoveNext();
            if(!$videos->EOF){ ?>
              <div class="col-sm-4">
                <div class="box-video">
                  <iframe src="<?php echo $videos->fields["vinculo"]; ?>?rel=0&hl=es&cc_lang_pref=es&cc_load_policy=1" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                </div>
                <div class="datosvideo">
                  <h2><?php echo $videos->fields["titulo"]; ?></h2>
                  <!-- <span>Autor</span>-->
                </div>
              </div>
            <?php } ?>
          </div>
        </div>
    <?php }
      $videos->MoveNext();
    } ?>
    <div class="b-height30"></div>
    <?php if($total_paginasvid > 1){ ?>
			<div class="row justify-content-center">
				<div class="">
					<div class="c-paginador c-paginador-rojo d-flex align-items-center">
						<div class="arrow">
							<button role="button" onclick="window.location.href='biblioteca?paginasvid=<?php echo $paginasvid - 1; ?>#videos'">
								<i class="icon i-arrow-left"></i>
							</button>
						</div>
						<?php for($i=1;$i<=$total_paginasvid;$i++){if($paginasvid == $i){ ?>
							<div class="btn-circulo btn-circulo-rojo">
								<button role="button" style="background-color: #FF0000;color: #ffffff;" value="<?php echo $i; ?>"><?php echo $i; ?></button>
							</div>
						<?php }else{ ?>
							<div class="btn-circulo btn-circulo-rojo">
								<button role="button" value="<?php echo $i; ?>" onclick="window.location.href='biblioteca?paginasvid=<?php echo $i; ?>#videos'"><?php echo $i; ?></button>
							</div>
						<?php }} ?>
						<div class="arrow">
							<button role="button" onclick="window.location.href='biblioteca?paginasvid=<?php echo $paginasvid + 1; ?>#videos'">
								<i class="icon i-arrow-right"></i>
							</button>
						</div>
					</div>
				</div>
			</div>
      <!--nav aria-label="Page navigation example">
        <ul class="pagination justify-content-center pbiblio">
          <li class="pagt">
            <a class="" href="biblioteca?paginasvid=<?php echo $paginasvid - 1; ?>#videos" aria-label="Previous">
              <span aria-hidden="true">&laquo;</span>
            </a>
          </li>
          <?php
          //muestro los distintos índices de las páginas, si es que hay varias páginas
          for ($i = 1; $i <= $total_paginasvid; $i++){
            if($paginasvid == $i){
              //si muestro el índice de la página actual, no coloco enlace
          ?>
              <li class="paget"><a class="" href="#" style="color: #fff;background-color: #FF0000;"><?php echo $i; ?></a></li>
            <?php
            }else{
            ?>
              <li class="paget"><a class="" href="biblioteca?paginasvid=<?php echo $i; ?>#videos"><?php echo $i; ?></a></li>
          <?php
            }
            //si el índice no corresponde con la página mostrada actualmente, coloco el enlace para ir a esa página
          }
          ?>
          <li class="pagt">
            <a class="" href="biblioteca?paginasvid=<?php echo $paginasvid + 1; ?>#videos" aria-label="Next">
              <span aria-hidden="true">&raquo;</span>
            </a>
          </li>
        </ul>
      </nav-->
      </section>
    <?php }  ?>
    <div class="b-height45" id="podcast"></div>
    <div class="row align-items-center">
      <div class="col-sm-6">
        <div class="intitulo middle">
          <img src="assets/img/biblioteca/iconblio2.png" class="img-fluid" />
          <h2 class="rojo">Podcast</h2>
        </div>
        <div class="b-height15"></div>
      </div>
    </div>
    <div>
      <iframe width="100%" height="166" scrolling="no" frameborder="no" allow="autoplay" src="https://w.soundcloud.com/player/?url=https%3A//api.soundcloud.com/tracks/249836511&color=ff0000"></iframe>
      <div style="font-size: 10px; color: #cccccc;line-break: anywhere;word-break: normal;overflow: hidden;white-space: nowrap;text-overflow: ellipsis; font-family: Interstate,Lucida Grande,Lucida Sans Unicode,Lucida Sans,Garuda,Verdana,Tahoma,sans-serif;font-weight: 100;"><a href="https://soundcloud.com/asohofrucol" title="Asohofrucol" target="_blank" style="color: #cccccc; text-decoration: none;">Asohofrucol</a> · <a href="https://soundcloud.com/asohofrucol/himno-asohofrucol" title="Himno Asohofrucol" target="_blank" style="color: #cccccc; text-decoration: none;">Himno Asohofrucol</a></div>
    </div>
    <div class="b-height15"></div>
    <div class="row sinespa">
      <div class="col-sm-6">
        <iframe width="100%" height="166" scrolling="no" frameborder="no" allow="autoplay" src="https://w.soundcloud.com/player/?url=https%3A//api.soundcloud.com/tracks/249836511&color=%23ff5500&auto_play=false&hide_related=false&show_comments=true&show_user=true&show_reposts=false&show_teaser=true"></iframe>
        <div style="font-size: 10px; color: #cccccc;line-break: anywhere;word-break: normal;overflow: hidden;white-space: nowrap;text-overflow: ellipsis; font-family: Interstate,Lucida Grande,Lucida Sans Unicode,Lucida Sans,Garuda,Verdana,Tahoma,sans-serif;font-weight: 100;"><a href="https://soundcloud.com/asohofrucol" title="Asohofrucol" target="_blank" style="color: #cccccc; text-decoration: none;">Asohofrucol</a> · <a href="https://soundcloud.com/asohofrucol/himno-asohofrucol" title="Himno Asohofrucol" target="_blank" style="color: #cccccc; text-decoration: none;">Himno Asohofrucol</a></div>
      </div>
      <div class="col-sm-6">
        <iframe width="100%" height="166" scrolling="no" frameborder="no" allow="autoplay" src="https://w.soundcloud.com/player/?url=https%3A//api.soundcloud.com/tracks/249836511&color=%23ff5500&auto_play=false&hide_related=false&show_comments=true&show_user=true&show_reposts=false&show_teaser=true"></iframe>
        <div style="font-size: 10px; color: #cccccc;line-break: anywhere;word-break: normal;overflow: hidden;white-space: nowrap;text-overflow: ellipsis; font-family: Interstate,Lucida Grande,Lucida Sans Unicode,Lucida Sans,Garuda,Verdana,Tahoma,sans-serif;font-weight: 100;"><a href="https://soundcloud.com/asohofrucol" title="Asohofrucol" target="_blank" style="color: #cccccc; text-decoration: none;">Asohofrucol</a> · <a href="https://soundcloud.com/asohofrucol/himno-asohofrucol" title="Himno Asohofrucol" target="_blank" style="color: #cccccc; text-decoration: none;">Himno Asohofrucol</a></div>
      </div>
    </div>
    <div class="b-height30"></div>
    <div class="d-flex justify-content-around">
      <div class="textcenterInt botoncontaint rojo">
        Ver más
        <div class="btn-arrow btn-arrow-right btn-arrow-rojo">
          <a href="#">
            <i class="icon i-arrow-large-right"></i>
          </a>
        </div>
      </div>
    </div>
    <div class="b-height60"></div>
    <div class="row align-items-center">
      <div class="col-sm-8">
        <div class="intitulo middle">
          <img src="assets/img/biblioteca/iconblio2.png" class="img-fluid" />
          <h2 class="rojo">Galería fotográfica</h2>
        </div>
        <div class="b-height15" id="galerias1"></div>
      </div>
    </div>
    <div class="b-height30"></div>
    <?php while(!$galerias->EOF){ ?>
      <div class="row">
        <?php if(!$galerias->EOF){ ?>
          <div class="col-sm-4">
            <div class="box-galeria">
              <img src="<?php echo $galerias->fields["img"];  ?>" title="<?php echo $galerias->fields["alt1"]; ?>" alt="<?php echo $galerias->fields["alt1"]; ?>" class="objetfit" />
            </div>
          </div>
        <?php }
        $galerias->MoveNext(); ?>
        <?php if(!$galerias->EOF){ ?>
          <div class="col-sm-4">
            <div class="box-galeria">
              <img src="<?php echo $galerias->fields["img"];  ?>" title="<?php echo $galerias->fields["alt1"]; ?>" alt="<?php echo $galerias->fields["alt1"]; ?>" class="objetfit" />
            </div>
          </div>
        <?php }
        $galerias->MoveNext(); ?>
        <?php if(!$galerias->EOF){ ?>
          <div class="col-sm-4">
            <div class="box-galeria">
              <img src="<?php echo $galerias->fields["img"];  ?>" title="<?php echo $galerias->fields["alt1"]; ?>" alt="<?php echo $galerias->fields["alt1"]; ?>" class="objetfit" />
            </div>
          </div>
        <?php }
        $galerias->MoveNext(); ?>
      </div>
      <div class="b-height10"></div>
      <div class="row">
        <?php if(!$galerias->EOF){ ?>
          <div class="col-sm-4">
            <div class="box-galeria">
              <img src="<?php echo $galerias->fields["img"];  ?>" title="<?php echo $galerias->fields["alt1"]; ?>" alt="<?php echo $galerias->fields["alt1"]; ?>" class="objetfit" />
            </div>
          </div>
        <?php }
        $galerias->MoveNext(); ?>
        <?php if(!$galerias->EOF){ ?>
          <div class="col-sm-4">
            <div class="box-galeria">
              <img src="<?php echo $galerias->fields["img"];  ?>" title="<?php echo $galerias->fields["alt1"]; ?>" alt="<?php echo $galerias->fields["alt1"]; ?>" class="objetfit" />
            </div>
          </div>
        <?php }
        $galerias->MoveNext(); ?>
        <?php if(!$galerias->EOF){ ?>
          <div class="col-sm-4">
            <div class="box-galeria">
              <img src="<?php echo $galerias->fields["img"];  ?>" title="<?php echo $galerias->fields["alt1"]; ?>" alt="<?php echo $galerias->fields["alt1"]; ?>" class="objetfit" />
            </div>
          </div>
        <?php }
        $galerias->MoveNext(); ?>
      </div>
      <div class="b-height10"></div>
      <div class="row">
        <?php if(!$galerias->EOF){ ?>
          <div class="col-sm-4">
            <div class="box-galeria">
              <img src="<?php echo $galerias->fields["img"];  ?>" title="<?php echo $galerias->fields["alt1"]; ?>" alt="<?php echo $galerias->fields["alt1"]; ?>" class="img-fluid" />
            </div>
          </div>
        <?php }
        $galerias->MoveNext(); ?>
        <?php if(!$galerias->EOF){ ?>
          <div class="col-sm-4">
            <div class="box-galeria">
              <img src="<?php echo $galerias->fields["img"];  ?>" title="<?php echo $galerias->fields["alt1"]; ?>" alt="<?php echo $galerias->fields["alt1"]; ?>" class="img-fluid" />
            </div>
          </div>
        <?php }
        $galerias->MoveNext(); ?>
        <?php if(!$galerias->EOF){ ?>
          <div class="col-sm-4">
            <div class="box-galeria">
              <img src="<?php echo $galerias->fields["img"];  ?>" title="<?php echo $galerias->fields["alt1"]; ?>" alt="<?php echo $galerias->fields["alt1"]; ?>" class="img-fluid" />
            </div>
          </div>
        <?php }
        ?>
      </div>
    <?php $galerias->MoveNext();
    } ?>
    <br>
    <div class="b-height40"></div>
    <?php if($total_paginasgal > 1){ ?>
			<div class="row justify-content-center">
				<div class="">
					<div class="c-paginador c-paginador-rojo d-flex align-items-center">
						<div class="arrow">
							<button role="button" onclick="window.location.href='biblioteca?paginagal=<?php echo $paginagal - 1; ?>#galerias1'">
								<i class="icon i-arrow-left"></i>
							</button>
						</div>
						<?php for($i=1;$i<=$total_paginasgal;$i++){if($paginagal == $i){ ?>
							<div class="btn-circulo btn-circulo-rojo">
								<button role="button" style="background-color: #FF0000;color: #ffffff;" value="<?php echo $i; ?>"><?php echo $i; ?></button>
							</div>
						<?php }else{ ?>
							<div class="btn-circulo btn-circulo-rojo">
								<button role="button" value="<?php echo $i; ?>" onclick="window.location.href='biblioteca?paginagal=<?php echo $i; ?>#galerias1'"><?php echo $i; ?></button>
							</div>
						<?php }} ?>
						<div class="arrow">
							<button role="button" onclick="window.location.href='biblioteca?paginagal=<?php echo $paginagal + 1; ?>#galerias1'">
								<i class="icon i-arrow-right"></i>
							</button>
						</div>
					</div>
				</div>
			</div>
      <!--nav aria-label="Page navigation example">
        <ul class="pagination justify-content-center pbiblio">
          <li class="pagt">
            <a class="" href="biblioteca?paginagal=<?php echo $paginagal - 1; ?>#galerias1" aria-label="Previous">
              <span aria-hidden="true">&laquo;</span>
            </a>
          </li>
          <?php
          //muestro los distintos índices de las páginas, si es que hay varias páginas
          for ($i = 1; $i <= $total_paginasgal; $i++){
            if($paginagal == $i){
              //si muestro el índice de la página actual, no coloco enlace
          ?>
              <li class="paget"><a class="" href="#" style="color: #fff;background-color: #FF0000;"><?php echo $i; ?></a></li>
            <?php
            }else{
            ?>
              <li class="paget"><a class="" href="biblioteca?paginagal=<?php echo $i; ?>#galerias1"><?php echo $i; ?></a></li>
          <?php
            }
            //si el índice no corresponde con la página mostrada actualmente, coloco el enlace para ir a esa página
          }
          ?>
          <li class="pagt">
            <a class="" href="biblioteca?paginagal=<?php echo $paginagal + 1; ?>#galerias1" aria-label="Next">
              <span aria-hidden="true">&raquo;</span>
            </a>
          </li>
        </ul>
      </nav-->
      </section>
    <?php }  ?>
    <!-- <div class="textcenterInt botoncontaint rojo">
      Ver más
      <img src="assets/img/flecha-roj.png" style="width: 30px;">
    </div> -->
    <div class="b-height60"></div>
  </div><!-- 80% =======-->
</div><!-- fin container =======-->


<!--Paute con Nosostros-->
<!--<section>
  <div class="container-fluid sinespa">
    <div class="row sinespa">
      <div class="col-12 mobil sinespa">
        <img src="assets/img/proyectos/imgpy05.png" class="img-fluid d-block w-100">
      </div>
      <div class="container">
        <div class="b-width80 box-center">
          <div class="row">
            <div class="col-sm-8">
              <div class="row align-items-center">
                <div class="col-sm-12">
                  <div class="intitulo middle">
                    <img src="assets/img/biblioteca/iconblio2.png" class="img-fluid" />
                    <h2 class="rojo"> <?php $rssql->MoveNext();
                                      echo $rssql->fields["titulo"]; ?></h2>
                  </div>
                  <div class="b-height15"></div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-sm-6 sinespa" id="pautaconm">
        <div class="b-width80 frit">
          <div class="b-height10"></div>
          <?php echo $rssql->fields["texto1"]; ?>
          <div class="b-height45"></div>
        </div>
      </div>
      <div class="col-sm-1 sinespa"></div>
      <div class="col-sm-5 sinespa">
        <img src="<?php echo $rssql->fields["img"]; ?>" title="<?php echo $rssql->fields["alt1"]; ?>" alt="<?php echo $rssql->fields["alt1"]; ?>" class="img-fluid img-paute">
      </div>
    </div>
  </div>
  <div class="b-height15"></div>
</section>-->

<!--<div class="b-height60"></div>-->

<!-- tap -->
 <!--Perfil, cronograma e inversión-->
<!--<section>
  <div class="">
    <div class="l-tap">
      <div class="container">
        <ul class="nav datos-pauta datos-infograficos" id="myTab" role="tablist">
          <li class="" role="presentation">
            <a class="txt-pauta active" id="impresa-tab" data-toggle="tab" href="#impresa" role="tab" aria-controls="impresa" aria-selected="true">
              <img src="assets/img/pauta/impresa.svg" class="img-fluid" /> <br>
              <strong class="title-menu">Revista impresa</strong>
            </a>
          </li>
          <li class="" role="presentation">
            <a class="txt-pauta" id="digital-tab" data-toggle="tab" href="#digital" role="tab" aria-controls="digital" aria-selected="false">
              <img src="assets/img/pauta/digital.svg" class="img-fluid" /> <br>
              <strong class="title-menu">Revista digital</strong>
            </a>
          </li>
        </ul>
      </div>
      <div class="tab-content bg-light-blue" id="myTabContent">
        <===Revista impresa==>
        <div class="tab-pane fade show active" id="impresa" role="tabpanel" aria-labelledby="impresa-tab">
          <div class="container">
            <div class="b-height30"></div>
            <=subtitulo =>
            <h2 class="c-subtitle txt-red mb-4 pb-2">Perfil del lector</h2>
            <= grafica =>
            <div class="bordertop">
              <img src="assets/img/pauta/grafica.svg" alt="grafica" class="img-fluid" />
            </div>
            <div class="row">
              <div class="col-6 col-md-4">
                <div class="c-box-icon">
                  <img src="assets/img/pauta/icons/icon-circulacion.svg" class="img-fluid" />
                  <h4>CIRCULACIÓN</h4>
                  <h4>Bimestral</h4>
                  <h3 class="txt-red txt-big">6</h3>
                  <h4>Ediciones al año</h4>
                </div>
              </div>
              <div class="col-6 col-md-4">
                <div class="c-box-icon">
                  <img src="assets/img/pauta/icons/icon-tiraje.svg" class="img-fluid" />
                  <h4 class="my-4">TIRAJE</h4>
                  <h3 class="txt-red txt-big">5.000</h3>
                  <h4>Ejemplares</h4>
                </div>
              </div>
              <div class="col-6 col-md-4">
                <div class="c-box-icon">
                  <img src="assets/img/pauta/icons/icon-distribucion.svg" class="img-fluid" />
                  <h4 class="my-4">DISTRIBUCIÓN</h4>
                  <h3 class="txt-red txt-big">22</h3>
                  <h4>Departamentos</h4>
                </div>
              </div>
            </div>
            <div class="b-height30"></div>
            <=subtitulo ==>
            <h2 class="c-subtitle txt-red  mb-4 pb-2">Cronograma</h2>
            <== colapsables ==>
            <div>
              <== Enero - Febrero 2021 ==>
              <div class="c-coll collTnt collTnt-naranja bordertop py-0">
                <div class="row align-items-center sinespa py-3">
                  <div class="col-11 align-self-center sinespa">
                    <h3 class="txt-negro">
                      <img src="assets/img/pauta/flechita_roja.png" class="img-fluid mb-2">
                      <text class="txt-rojo2">Enero - Febrero 2021 - </text> Edición No. 75
                    </h3>
                  </div>
                  <div class="col-1 align-self-center sinespa">
                    <div class="btn-circulo btn-circulo-masmenos btn-circulo-rojo">
                      <button role="button" class="btn-coll" data-targetcoll="enefeb"></button>
                    </div>
                  </div>
                </div>
                <div id="enefeb" class="contenido mostrarInt bg-light-blue" style="visibility: visible;">
                  <div class="b-height15"></div>
                  <div class="c-tabla c-tabla-pauta table-responsive-sm mb-4">
                    <table>
                      <tbody>
                        <tr>
                          <td class="">
                            <div class="">
                              <h5 class="mb-0">
                                <img src="assets/img/pauta/bullet.png" class="img-flui mb-1">
                                <strong class="txt-negro">Consejo de redacción</strong>
                              </h5>
                            </div>
                          </td>
                          <td>
                            <p class="mb-0">
                              <span class="pl-1">15 de enero</span>
                            </p>
                          </td>
                        </tr>
                        <tr>
                          <td class="">
                            <div class="">
                              <h5 class="mb-0">
                                <img src="assets/img/pauta/bullet.png" class="img-flui mb-1">
                                <strong class="txt-negro">Elaboración de contenidos</strong>
                              </h5>
                            </div>
                          </td>
                          <td>
                            <p class="mb-0">
                              <span class="pl-1">19 de enero – 3 de marzo</span>
                            </p>
                          </td>
                        </tr>
                        <tr>
                          <td class="">
                            <div class="">
                              <h5 class="mb-0">
                                <img src="assets/img/pauta/bullet.png" class="img-flui mb-1">
                                <strong class="txt-negro">Fecha límite entrega de artículos</strong>
                              </h5>
                            </div>
                          </td>
                          <td>
                            <p class="mb-0">
                              <span class="pl-1">1 de marzo</span>
                            </p>
                          </td>
                        </tr>
                        <tr>
                          <td class="">
                            <div class="">
                              <h5 class="mb-0">
                                <img src="assets/img/pauta/bullet.png" class="img-flui mb-1">
                                <strong class="txt-negro">Revisión contenido (fecha límite)</strong>
                              </h5>
                            </div>
                          </td>
                          <td>
                            <p class="mb-0">
                              <span class="pl-1">4 de marzo</span>
                            </p>
                          </td>
                        </tr>
                        <tr>
                          <td class="">
                            <div class="">
                              <h5 class="mb-0">
                                <img src="assets/img/pauta/bullet.png" class="img-flui mb-1">
                                <strong class="txt-negro">Correcciones</strong>
                              </h5>
                            </div>
                          </td>
                          <td>
                            <p class="mb-0">
                              <span class="pl-1">4 de marzo</span>
                            </p>
                          </td>
                        </tr>
                        <tr>
                          <td class="">
                            <div class="">
                              <h5 class="mb-0">
                                <img src="assets/img/pauta/bullet.png" class="img-flui mb-1">
                                <strong class="txt-negro">Entrega de material a diseño</strong>
                              </h5>
                            </div>
                          </td>
                          <td>
                            <p class="mb-0">
                              <span class="pl-1">5 de marzo</span>
                            </p>
                          </td>
                        </tr>
                        <tr>
                          <td class="">
                            <div class="">
                              <h5 class="mb-0">
                                <img src="assets/img/pauta/bullet.png" class="img-flui mb-1">
                                <strong class="txt-negro">Diseño - Reporte de publicidad</strong>
                              </h5>
                            </div>
                          </td>
                          <td>
                            <p class="mb-0">
                              <span class="pl-1">13 de febrero - 25 de febrero</span>
                            </p>
                          </td>
                        </tr>
                        <tr>
                          <td class="">
                            <div class="">
                              <h5 class="mb-0">
                                <img src="assets/img/pauta/bullet.png" class="img-flui mb-1">
                                <strong class="txt-negro">Revisión de edición digital</strong>
                              </h5>
                            </div>
                          </td>
                          <td>
                            <p class="mb-0">
                              <span class="pl-1">26 de febrero</span>
                            </p>
                          </td>
                        </tr>
                        <tr>
                          <td class="">
                            <div class="">
                              <h5 class="mb-0">
                                <img src="assets/img/pauta/bullet.png" class="img-flui mb-1">
                                <strong class="txt-negro">Correcciones finales</strong>
                              </h5>
                            </div>
                          </td>
                          <td>
                            <p class="mb-0">
                              <span class="pl-1">17 de marzo</span>
                            </p>
                          </td>
                        </tr>
                        <tr>
                          <td class="">
                            <div class="">
                              <h5 class="mb-0">
                                <img src="assets/img/pauta/bullet.png" class="img-flui mb-1">
                                <strong class="txt-negro">Aprobación final</strong>
                              </h5>
                            </div>
                          </td>
                          <td>
                            <p class="mb-0">
                              <span class="pl-1">19 de marzo</span>
                            </p>
                          </td>
                        </tr>
                        <tr>
                          <td class="">
                            <div class="">
                              <h5 class="mb-0">
                                <img src="assets/img/pauta/bullet.png" class="img-flui mb-1">
                                <strong class="txt-negro">Entrega de material a Legis</strong>
                              </h5>
                            </div>
                          </td>
                          <td>
                            <p class="mb-0">
                              <span class="pl-1">22 de marzo</span>
                            </p>
                          </td>
                        </tr>
                        <tr>
                          <td class="">
                            <div class="">
                              <h5 class="mb-0">
                                <img src="assets/img/pauta/bullet.png" class="img-flui mb-1">
                                <strong class="txt-negro">Revisión de sherpas de impresión</strong>
                              </h5>
                            </div>
                          </td>
                          <td>
                            <p class="mb-0">
                              <span class="pl-1">23 de marzo</span>
                            </p>
                          </td>
                        </tr>
                        <tr>
                          <td class="">
                            <div class="">
                              <h5 class="mb-0">
                                <img src="assets/img/pauta/bullet.png" class="img-flui mb-1">
                                <strong class="txt-negro">Impresión</strong>
                              </h5>
                            </div>
                          </td>
                          <td>
                            <p class="mb-0">
                              <span class="pl-1">24 - 30 de marzo</span>
                            </p>
                          </td>
                        </tr>
                        <tr>
                          <td class="">
                            <div class="">
                              <h5 class="mb-0">
                                <img src="assets/img/pauta/bullet.png" class="img-flui mb-1">
                                <strong class="txt-negro">Circulación</strong>
                              </h5>
                            </div>
                          </td>
                          <td>
                            <p class="mb-0">
                              <span class="pl-1">31 de marzo - 2 de abril</span>
                            </p>
                          </td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
              <==Marzo - Abril 2021 ==>
              <div class="c-coll collTnt collTnt-naranja py-0">
                <div class="row align-items-center sinespa py-3">
                  <div class="col-11 align-self-center sinespa">
                    <h3 class="txt-negro">
                      <img src="assets/img/pauta/flechita_roja.png" class="img-fluid mb-2">
                      <text class="txt-rojo2">Marzo - Abril 2021 -</text> Edición No. 76
                    </h3>
                  </div>
                  <div class="col-1 align-self-center sinespa">
                    <div class="btn-circulo btn-circulo-masmenos btn-circulo-rojo">
                      <button role="button" class="btn-coll" data-targetcoll="marabr"></button>
                    </div>
                  </div>
                </div>
                <div id="marabr" class="contenido mostrarInt bg-light-blue" style="visibility: visible;">
                  <div class="b-height15"></div>
                  <div class="c-tabla c-tabla-pauta table-responsive-sm mb-5">
                    <table>
                      <tbody>
                        <tr>
                          <td class="">
                            <div class="">
                              <h5 class="mb-0">
                                <img src="assets/img/pauta/bullet.png" class="img-flui mb-1">
                                <strong class="txt-negro">Consejo de redacción</strong>
                              </h5>
                            </div>
                          </td>
                          <td>
                            <p class="mb-0">
                              <span class="pl-1">15 de enero</span>
                            </p>
                          </td>
                        </tr>
                        <tr>
                          <td class="">
                            <div class="">
                              <h5 class="mb-0">
                                <img src="assets/img/pauta/bullet.png" class="img-flui mb-1">
                                <strong class="txt-negro">Elaboración de contenidos</strong>
                              </h5>
                            </div>
                          </td>
                          <td>
                            <p class="mb-0">
                              <span class="pl-1">19 de enero – 3 de marzo</span>
                            </p>
                          </td>
                        </tr>
                        <tr>
                          <td class="">
                            <div class="">
                              <h5 class="mb-0">
                                <img src="assets/img/pauta/bullet.png" class="img-flui mb-1">
                                <strong class="txt-negro">Fecha límite entrega de artículos</strong>
                              </h5>
                            </div>
                          </td>
                          <td>
                            <p class="mb-0">
                              <span class="pl-1">1 de marzo</span>
                            </p>
                          </td>
                        </tr>
                        <tr>
                          <td class="">
                            <div class="">
                              <h5 class="mb-0">
                                <img src="assets/img/pauta/bullet.png" class="img-flui mb-1">
                                <strong class="txt-negro">Revisión contenido (fecha límite)</strong>
                              </h5>
                            </div>
                          </td>
                          <td>
                            <p class="mb-0">
                              <span class="pl-1">4 de marzo</span>
                            </p>
                          </td>
                        </tr>
                        <tr>
                          <td class="">
                            <div class="">
                              <h5 class="mb-0">
                                <img src="assets/img/pauta/bullet.png" class="img-flui mb-1">
                                <strong class="txt-negro">Correcciones</strong>
                              </h5>
                            </div>
                          </td>
                          <td>
                            <p class="mb-0">
                              <span class="pl-1">4 de marzo</span>
                            </p>
                          </td>
                        </tr>
                        <tr>
                          <td class="">
                            <div class="">
                              <h5 class="mb-0">
                                <img src="assets/img/pauta/bullet.png" class="img-flui mb-1">
                                <strong class="txt-negro">Entrega de material a diseño</strong>
                              </h5>
                            </div>
                          </td>
                          <td>
                            <p class="mb-0">
                              <span class="pl-1">5 de marzo</span>
                            </p>
                          </td>
                        </tr>
                        <tr>
                          <td class="">
                            <div class="">
                              <h5 class="mb-0">
                                <img src="assets/img/pauta/bullet.png" class="img-flui mb-1">
                                <strong class="txt-negro">Diseño - Reporte de publicidad</strong>
                              </h5>
                            </div>
                          </td>
                          <td>
                            <p class="mb-0">
                              <span class="pl-1">13 de febrero - 25 de febrero</span>
                            </p>
                          </td>
                        </tr>
                        <tr>
                          <td class="">
                            <div class="">
                              <h5 class="mb-0">
                                <img src="assets/img/pauta/bullet.png" class="img-flui mb-1">
                                <strong class="txt-negro">Revisión de edición digital</strong>
                              </h5>
                            </div>
                          </td>
                          <td>
                            <p class="mb-0">
                              <span class="pl-1">26 de febrero</span>
                            </p>
                          </td>
                        </tr>
                        <tr>
                          <td class="">
                            <div class="">
                              <h5 class="mb-0">
                                <img src="assets/img/pauta/bullet.png" class="img-flui mb-1">
                                <strong class="txt-negro">Correcciones finales</strong>
                              </h5>
                            </div>
                          </td>
                          <td>
                            <p class="mb-0">
                              <span class="pl-1">17 de marzo</span>
                            </p>
                          </td>
                        </tr>
                        <tr>
                          <td class="">
                            <div class="">
                              <h5 class="mb-0">
                                <img src="assets/img/pauta/bullet.png" class="img-flui mb-1">
                                <strong class="txt-negro">Aprobación final</strong>
                              </h5>
                            </div>
                          </td>
                          <td>
                            <p class="mb-0">
                              <span class="pl-1">19 de marzo</span>
                            </p>
                          </td>
                        </tr>
                        <tr>
                          <td class="">
                            <div class="">
                              <h5 class="mb-0">
                                <img src="assets/img/pauta/bullet.png" class="img-flui mb-1">
                                <strong class="txt-negro">Entrega de material a Legis</strong>
                              </h5>
                            </div>
                          </td>
                          <td>
                            <p class="mb-0">
                              <span class="pl-1">22 de marzo</span>
                            </p>
                          </td>
                        </tr>
                        <tr>
                          <td class="">
                            <div class="">
                              <h5 class="mb-0">
                                <img src="assets/img/pauta/bullet.png" class="img-flui mb-1">
                                <strong class="txt-negro">Revisión de sherpas de impresión</strong>
                              </h5>
                            </div>
                          </td>
                          <td>
                            <p class="mb-0">
                              <span class="pl-1">23 de marzo</span>
                            </p>
                          </td>
                        </tr>
                        <tr>
                          <td class="">
                            <div class="">
                              <h5 class="mb-0">
                                <img src="assets/img/pauta/bullet.png" class="img-flui mb-1">
                                <strong class="txt-negro">Impresión</strong>
                              </h5>
                            </div>
                          </td>
                          <td>
                            <p class="mb-0">
                              <span class="pl-1">24 - 30 de marzo</span>
                            </p>
                          </td>
                        </tr>
                        <tr>
                          <td class="">
                            <div class="">
                              <h5 class="mb-0">
                                <img src="assets/img/pauta/bullet.png" class="img-flui mb-1">
                                <strong class="txt-negro">Circulación</strong>
                              </h5>
                            </div>
                          </td>
                          <td>
                            <p class="mb-0">
                              <span class="pl-1">31 de marzo - 2 de abril</span>
                            </p>
                          </td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
              <== Mayo - Junio 2021 ==>
              <div class="c-coll collTnt collTnt-naranja py-0">
                <div class="row align-items-center sinespa py-3">
                  <div class="col-11 align-self-center sinespa">
                    <h3 class="txt-negro">
                      <img src="assets/img/pauta/flechita_roja.png" class="img-fluid mb-2">
                      <text class="txt-rojo2">Mayo - Junio 2021 -</text> Edición No. 77
                    </h3>
                  </div>
                  <div class="col-1 align-self-center sinespa">
                    <div class="btn-circulo btn-circulo-masmenos btn-circulo-rojo">
                      <button role="button" class="btn-coll" data-targetcoll="mayjun"></button>
                    </div>
                  </div>
                </div>
                <div id="mayjun" class="contenido mostrarInt bg-light-blue" style="visibility: visible;">
                  <div class="b-height15"></div>
                  <div class="c-tabla c-tabla-pauta table-responsive-sm mb-4">
                    <table>
                      <tbody>
                        <tr>
                          <td class="">
                            <div class="">
                              <h5 class="mb-0">
                                <img src="assets/img/pauta/bullet.png" class="img-flui mb-1">
                                <strong class="txt-negro">Consejo de redacción</strong>
                              </h5>
                            </div>
                          </td>
                          <td>
                            <p class="mb-0">
                              <span class="pl-1">15 de enero</span>
                            </p>
                          </td>
                        </tr>
                        <tr>
                          <td class="">
                            <div class="">
                              <h5 class="mb-0">
                                <img src="assets/img/pauta/bullet.png" class="img-flui mb-1">
                                <strong class="txt-negro">Elaboración de contenidos</strong>
                              </h5>
                            </div>
                          </td>
                          <td>
                            <p class="mb-0">
                              <span class="pl-1">19 de enero – 3 de marzo</span>
                            </p>
                          </td>
                        </tr>
                        <tr>
                          <td class="">
                            <div class="">
                              <h5 class="mb-0">
                                <img src="assets/img/pauta/bullet.png" class="img-flui mb-1">
                                <strong class="txt-negro">Fecha límite entrega de artículos</strong>
                              </h5>
                            </div>
                          </td>
                          <td>
                            <p class="mb-0">
                              <span class="pl-1">1 de marzo</span>
                            </p>
                          </td>
                        </tr>
                        <tr>
                          <td class="">
                            <div class="">
                              <h5 class="mb-0">
                                <img src="assets/img/pauta/bullet.png" class="img-flui mb-1">
                                <strong class="txt-negro">Revisión contenido (fecha límite)</strong>
                              </h5>
                            </div>
                          </td>
                          <td>
                            <p class="mb-0">
                              <span class="pl-1">4 de marzo</span>
                            </p>
                          </td>
                        </tr>
                        <tr>
                          <td class="">
                            <div class="">
                              <h5 class="mb-0">
                                <img src="assets/img/pauta/bullet.png" class="img-flui mb-1">
                                <strong class="txt-negro">Correcciones</strong>
                              </h5>
                            </div>
                          </td>
                          <td>
                            <p class="mb-0">
                              <span class="pl-1">4 de marzo</span>
                            </p>
                          </td>
                        </tr>
                        <tr>
                          <td class="">
                            <div class="">
                              <h5 class="mb-0">
                                <img src="assets/img/pauta/bullet.png" class="img-flui mb-1">
                                <strong class="txt-negro">Entrega de material a diseño</strong>
                              </h5>
                            </div>
                          </td>
                          <td>
                            <p class="mb-0">
                              <span class="pl-1">5 de marzo</span>
                            </p>
                          </td>
                        </tr>
                        <tr>
                          <td class="">
                            <div class="">
                              <h5 class="mb-0">
                                <img src="assets/img/pauta/bullet.png" class="img-flui mb-1">
                                <strong class="txt-negro">Diseño - Reporte de publicidad</strong>
                              </h5>
                            </div>
                          </td>
                          <td>
                            <p class="mb-0">
                              <span class="pl-1">13 de febrero - 25 de febrero</span>
                            </p>
                          </td>
                        </tr>
                        <tr>
                          <td class="">
                            <div class="">
                              <h5 class="mb-0">
                                <img src="assets/img/pauta/bullet.png" class="img-flui mb-1">
                                <strong class="txt-negro">Revisión de edición digital</strong>
                              </h5>
                            </div>
                          </td>
                          <td>
                            <p class="mb-0">
                              <span class="pl-1">26 de febrero</span>
                            </p>
                          </td>
                        </tr>
                        <tr>
                          <td class="">
                            <div class="">
                              <h5 class="mb-0">
                                <img src="assets/img/pauta/bullet.png" class="img-flui mb-1">
                                <strong class="txt-negro">Correcciones finales</strong>
                              </h5>
                            </div>
                          </td>
                          <td>
                            <p class="mb-0">
                              <span class="pl-1">17 de marzo</span>
                            </p>
                          </td>
                        </tr>
                        <tr>
                          <td class="">
                            <div class="">
                              <h5 class="mb-0">
                                <img src="assets/img/pauta/bullet.png" class="img-flui mb-1">
                                <strong class="txt-negro">Aprobación final</strong>
                              </h5>
                            </div>
                          </td>
                          <td>
                            <p class="mb-0">
                              <span class="pl-1">19 de marzo</span>
                            </p>
                          </td>
                        </tr>
                        <tr>
                          <td class="">
                            <div class="">
                              <h5 class="mb-0">
                                <img src="assets/img/pauta/bullet.png" class="img-flui mb-1">
                                <strong class="txt-negro">Entrega de material a Legis</strong>
                              </h5>
                            </div>
                          </td>
                          <td>
                            <p class="mb-0">
                              <span class="pl-1">22 de marzo</span>
                            </p>
                          </td>
                        </tr>
                        <tr>
                          <td class="">
                            <div class="">
                              <h5 class="mb-0">
                                <img src="assets/img/pauta/bullet.png" class="img-flui mb-1">
                                <strong class="txt-negro">Revisión de sherpas de impresión</strong>
                              </h5>
                            </div>
                          </td>
                          <td>
                            <p class="mb-0">
                              <span class="pl-1">23 de marzo</span>
                            </p>
                          </td>
                        </tr>
                        <tr>
                          <td class="">
                            <div class="">
                              <h5 class="mb-0">
                                <img src="assets/img/pauta/bullet.png" class="img-flui mb-1">
                                <strong class="txt-negro">Impresión</strong>
                              </h5>
                            </div>
                          </td>
                          <td>
                            <p class="mb-0">
                              <span class="pl-1">24 - 30 de marzo</span>
                            </p>
                          </td>
                        </tr>
                        <tr>
                          <td class="">
                            <div class="">
                              <h5 class="mb-0">
                                <img src="assets/img/pauta/bullet.png" class="img-flui mb-1">
                                <strong class="txt-negro">Circulación</strong>
                              </h5>
                            </div>
                          </td>
                          <td>
                            <p class="mb-0">
                              <span class="pl-1">31 de marzo - 2 de abril</span>
                            </p>
                          </td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
              <== Julio - Agosto 2021 ==>
              <div class="c-coll collTnt collTnt-naranja py-0">
                <div class="row align-items-center sinespa py-3">
                  <div class="col-11 align-self-center sinespa">
                    <h3 class="txt-negro">
                      <img src="assets/img/pauta/flechita_roja.png" class="img-fluid mb-2">
                      <text class="txt-rojo2">Julio - Agosto 2021 -</text> Edición No. 78
                    </h3>
                  </div>
                  <div class="col-1 align-self-center sinespa">
                    <div class="btn-circulo btn-circulo-masmenos btn-circulo-rojo">
                      <button role="button" class="btn-coll" data-targetcoll="julago"></button>
                    </div>
                  </div>
                </div>
                <div id="julago" class="contenido mostrarInt bg-light-blue" style="visibility: visible;">
                  <div class="b-height15"></div>
                  <div class="c-tabla c-tabla-pauta table-responsive-sm mb-4">
                    <table>
                      <tbody>
                        <tr>
                          <td class="">
                            <div class="">
                              <h5 class="mb-0">
                                <img src="assets/img/pauta/bullet.png" class="img-flui mb-1">
                                <strong class="txt-negro">Consejo de redacción</strong>
                              </h5>
                            </div>
                          </td>
                          <td>
                            <p class="mb-0">
                              <span class="pl-1">15 de enero</span>
                            </p>
                          </td>
                        </tr>
                        <tr>
                          <td class="">
                            <div class="">
                              <h5 class="mb-0">
                                <img src="assets/img/pauta/bullet.png" class="img-flui mb-1">
                                <strong class="txt-negro">Elaboración de contenidos</strong>
                              </h5>
                            </div>
                          </td>
                          <td>
                            <p class="mb-0">
                              <span class="pl-1">19 de enero – 3 de marzo</span>
                            </p>
                          </td>
                        </tr>
                        <tr>
                          <td class="">
                            <div class="">
                              <h5 class="mb-0">
                                <img src="assets/img/pauta/bullet.png" class="img-flui mb-1">
                                <strong class="txt-negro">Fecha límite entrega de artículos</strong>
                              </h5>
                            </div>
                          </td>
                          <td>
                            <p class="mb-0">
                              <span class="pl-1">1 de marzo</span>
                            </p>
                          </td>
                        </tr>
                        <tr>
                          <td class="">
                            <div class="">
                              <h5 class="mb-0">
                                <img src="assets/img/pauta/bullet.png" class="img-flui mb-1">
                                <strong class="txt-negro">Revisión contenido (fecha límite)</strong>
                              </h5>
                            </div>
                          </td>
                          <td>
                            <p class="mb-0">
                              <span class="pl-1">4 de marzo</span>
                            </p>
                          </td>
                        </tr>
                        <tr>
                          <td class="">
                            <div class="">
                              <h5 class="mb-0">
                                <img src="assets/img/pauta/bullet.png" class="img-flui mb-1">
                                <strong class="txt-negro">Correcciones</strong>
                              </h5>
                            </div>
                          </td>
                          <td>
                            <p class="mb-0">
                              <span class="pl-1">4 de marzo</span>
                            </p>
                          </td>
                        </tr>
                        <tr>
                          <td class="">
                            <div class="">
                              <h5 class="mb-0">
                                <img src="assets/img/pauta/bullet.png" class="img-flui mb-1">
                                <strong class="txt-negro">Entrega de material a diseño</strong>
                              </h5>
                            </div>
                          </td>
                          <td>
                            <p class="mb-0">
                              <span class="pl-1">5 de marzo</span>
                            </p>
                          </td>
                        </tr>
                        <tr>
                          <td class="">
                            <div class="">
                              <h5 class="mb-0">
                                <img src="assets/img/pauta/bullet.png" class="img-flui mb-1">
                                <strong class="txt-negro">Diseño - Reporte de publicidad</strong>
                              </h5>
                            </div>
                          </td>
                          <td>
                            <p class="mb-0">
                              <span class="pl-1">13 de febrero - 25 de febrero</span>
                            </p>
                          </td>
                        </tr>
                        <tr>
                          <td class="">
                            <div class="">
                              <h5 class="mb-0">
                                <img src="assets/img/pauta/bullet.png" class="img-flui mb-1">
                                <strong class="txt-negro">Revisión de edición digital</strong>
                              </h5>
                            </div>
                          </td>
                          <td>
                            <p class="mb-0">
                              <span class="pl-1">26 de febrero</span>
                            </p>
                          </td>
                        </tr>
                        <tr>
                          <td class="">
                            <div class="">
                              <h5 class="mb-0">
                                <img src="assets/img/pauta/bullet.png" class="img-flui mb-1">
                                <strong class="txt-negro">Correcciones finales</strong>
                              </h5>
                            </div>
                          </td>
                          <td>
                            <p class="mb-0">
                              <span class="pl-1">17 de marzo</span>
                            </p>
                          </td>
                        </tr>
                        <tr>
                          <td class="">
                            <div class="">
                              <h5 class="mb-0">
                                <img src="assets/img/pauta/bullet.png" class="img-flui mb-1">
                                <strong class="txt-negro">Aprobación final</strong>
                              </h5>
                            </div>
                          </td>
                          <td>
                            <p class="mb-0">
                              <span class="pl-1">19 de marzo</span>
                            </p>
                          </td>
                        </tr>
                        <tr>
                          <td class="">
                            <div class="">
                              <h5 class="mb-0">
                                <img src="assets/img/pauta/bullet.png" class="img-flui mb-1">
                                <strong class="txt-negro">Entrega de material a Legis</strong>
                              </h5>
                            </div>
                          </td>
                          <td>
                            <p class="mb-0">
                              <span class="pl-1">22 de marzo</span>
                            </p>
                          </td>
                        </tr>
                        <tr>
                          <td class="">
                            <div class="">
                              <h5 class="mb-0">
                                <img src="assets/img/pauta/bullet.png" class="img-flui mb-1">
                                <strong class="txt-negro">Revisión de sherpas de impresión</strong>
                              </h5>
                            </div>
                          </td>
                          <td>
                            <p class="mb-0">
                              <span class="pl-1">23 de marzo</span>
                            </p>
                          </td>
                        </tr>
                        <tr>
                          <td class="">
                            <div class="">
                              <h5 class="mb-0">
                                <img src="assets/img/pauta/bullet.png" class="img-flui mb-1">
                                <strong class="txt-negro">Impresión</strong>
                              </h5>
                            </div>
                          </td>
                          <td>
                            <p class="mb-0">
                              <span class="pl-1">24 - 30 de marzo</span>
                            </p>
                          </td>
                        </tr>
                        <tr>
                          <td class="">
                            <div class="">
                              <h5 class="mb-0">
                                <img src="assets/img/pauta/bullet.png" class="img-flui mb-1">
                                <strong class="txt-negro">Circulación</strong>
                              </h5>
                            </div>
                          </td>
                          <td>
                            <p class="mb-0">
                              <span class="pl-1">31 de marzo - 2 de abril</span>
                            </p>
                          </td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
              <== Septiembre - Octubre 2021 ==>
              <div class="c-coll collTnt collTnt-naranja py-0">
                <div class="row align-items-center sinespa py-3">
                  <div class="col-11 align-self-center sinespa">
                    <h3 class="txt-negro">
                      <img src="assets/img/pauta/flechita_roja.png" class="img-fluid mb-2">
                      <text class="txt-rojo2">Septiembre - Octubre 2021 -</text> Edición No. 79
                    </h3>
                  </div>
                  <div class="col-1 align-self-center sinespa">
                    <div class="btn-circulo btn-circulo-masmenos btn-circulo-rojo">
                      <button role="button" class="btn-coll" data-targetcoll="sepoct"></button>
                    </div>
                  </div>
                </div>
                <div id="sepoct" class="contenido mostrarInt bg-light-blue" style="visibility: visible;">
                  <div class="b-height15"></div>
                  <div class="c-tabla c-tabla-pauta table-responsive-sm mb-4">
                    <table>
                      <tbody>
                        <tr>
                          <td class="">
                            <div class="">
                              <h5 class="mb-0">
                                <img src="assets/img/pauta/bullet.png" class="img-flui mb-1">
                                <strong class="txt-negro">Consejo de redacción</strong>
                              </h5>
                            </div>
                          </td>
                          <td>
                            <p class="mb-0">
                              <span class="pl-1">15 de enero</span>
                            </p>
                          </td>
                        </tr>
                        <tr>
                          <td class="">
                            <div class="">
                              <h5 class="mb-0">
                                <img src="assets/img/pauta/bullet.png" class="img-flui mb-1">
                                <strong class="txt-negro">Elaboración de contenidos</strong>
                              </h5>
                            </div>
                          </td>
                          <td>
                            <p class="mb-0">
                              <span class="pl-1">19 de enero – 3 de marzo</span>
                            </p>
                          </td>
                        </tr>
                        <tr>
                          <td class="">
                            <div class="">
                              <h5 class="mb-0">
                                <img src="assets/img/pauta/bullet.png" class="img-flui mb-1">
                                <strong class="txt-negro">Fecha límite entrega de artículos</strong>
                              </h5>
                            </div>
                          </td>
                          <td>
                            <p class="mb-0">
                              <span class="pl-1">1 de marzo</span>
                            </p>
                          </td>
                        </tr>
                        <tr>
                          <td class="">
                            <div class="">
                              <h5 class="mb-0">
                                <img src="assets/img/pauta/bullet.png" class="img-flui mb-1">
                                <strong class="txt-negro">Revisión contenido (fecha límite)</strong>
                              </h5>
                            </div>
                          </td>
                          <td>
                            <p class="mb-0">
                              <span class="pl-1">4 de marzo</span>
                            </p>
                          </td>
                        </tr>
                        <tr>
                          <td class="">
                            <div class="">
                              <h5 class="mb-0">
                                <img src="assets/img/pauta/bullet.png" class="img-flui mb-1">
                                <strong class="txt-negro">Correcciones</strong>
                              </h5>
                            </div>
                          </td>
                          <td>
                            <p class="mb-0">
                              <span class="pl-1">4 de marzo</span>
                            </p>
                          </td>
                        </tr>
                        <tr>
                          <td class="">
                            <div class="">
                              <h5 class="mb-0">
                                <img src="assets/img/pauta/bullet.png" class="img-flui mb-1">
                                <strong class="txt-negro">Entrega de material a diseño</strong>
                              </h5>
                            </div>
                          </td>
                          <td>
                            <p class="mb-0">
                              <span class="pl-1">5 de marzo</span>
                            </p>
                          </td>
                        </tr>
                        <tr>
                          <td class="">
                            <div class="">
                              <h5 class="mb-0">
                                <img src="assets/img/pauta/bullet.png" class="img-flui mb-1">
                                <strong class="txt-negro">Diseño - Reporte de publicidad</strong>
                              </h5>
                            </div>
                          </td>
                          <td>
                            <p class="mb-0">
                              <span class="pl-1">13 de febrero - 25 de febrero</span>
                            </p>
                          </td>
                        </tr>
                        <tr>
                          <td class="">
                            <div class="">
                              <h5 class="mb-0">
                                <img src="assets/img/pauta/bullet.png" class="img-flui mb-1">
                                <strong class="txt-negro">Revisión de edición digital</strong>
                              </h5>
                            </div>
                          </td>
                          <td>
                            <p class="mb-0">
                              <span class="pl-1">26 de febrero</span>
                            </p>
                          </td>
                        </tr>
                        <tr>
                          <td class="">
                            <div class="">
                              <h5 class="mb-0">
                                <img src="assets/img/pauta/bullet.png" class="img-flui mb-1">
                                <strong class="txt-negro">Correcciones finales</strong>
                              </h5>
                            </div>
                          </td>
                          <td>
                            <p class="mb-0">
                              <span class="pl-1">17 de marzo</span>
                            </p>
                          </td>
                        </tr>
                        <tr>
                          <td class="">
                            <div class="">
                              <h5 class="mb-0">
                                <img src="assets/img/pauta/bullet.png" class="img-flui mb-1">
                                <strong class="txt-negro">Aprobación final</strong>
                              </h5>
                            </div>
                          </td>
                          <td>
                            <p class="mb-0">
                              <span class="pl-1">19 de marzo</span>
                            </p>
                          </td>
                        </tr>
                        <tr>
                          <td class="">
                            <div class="">
                              <h5 class="mb-0">
                                <img src="assets/img/pauta/bullet.png" class="img-flui mb-1">
                                <strong class="txt-negro">Entrega de material a Legis</strong>
                              </h5>
                            </div>
                          </td>
                          <td>
                            <p class="mb-0">
                              <span class="pl-1">22 de marzo</span>
                            </p>
                          </td>
                        </tr>
                        <tr>
                          <td class="">
                            <div class="">
                              <h5 class="mb-0">
                                <img src="assets/img/pauta/bullet.png" class="img-flui mb-1">
                                <strong class="txt-negro">Revisión de sherpas de impresión</strong>
                              </h5>
                            </div>
                          </td>
                          <td>
                            <p class="mb-0">
                              <span class="pl-1">23 de marzo</span>
                            </p>
                          </td>
                        </tr>
                        <tr>
                          <td class="">
                            <div class="">
                              <h5 class="mb-0">
                                <img src="assets/img/pauta/bullet.png" class="img-flui mb-1">
                                <strong class="txt-negro">Impresión</strong>
                              </h5>
                            </div>
                          </td>
                          <td>
                            <p class="mb-0">
                              <span class="pl-1">24 - 30 de marzo</span>
                            </p>
                          </td>
                        </tr>
                        <tr>
                          <td class="">
                            <div class="">
                              <h5 class="mb-0">
                                <img src="assets/img/pauta/bullet.png" class="img-flui mb-1">
                                <strong class="txt-negro">Circulación</strong>
                              </h5>
                            </div>
                          </td>
                          <td>
                            <p class="mb-0">
                              <span class="pl-1">31 de marzo - 2 de abril</span>
                            </p>
                          </td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
            <div class="b-height30"></div>
            <== subtitulo ==>
            <h2 class="c-subtitle txt-red  mb-3">Inversión</h2>
            <div class="b-height10"></div>
            <== tabla ==>
            <div class="bordertop">
              <div class="table-responsive">
                <table class="table table-borderless">
                  <thead style="border-bottom: 1px solid #000; border-top: 1px solid #000;">
                    <tr>
                      <th scope="col" style="background-color: #FF0000 !important;" class="bakrojo txtbn text-center">
                        <p class="text-center mb-0">UBICACIÓN</p>
                      </th>
                      <th scope="col">
                        <p class="text-center mb-0">VALOR NETO</p>
                      </th>
                      <th scope="col">
                        <p class="text-center mb-0">2 EDICIONES <br><span class="rojo">10% DTO.</span></p>
                      </th>
                      <th scope="col">
                        <p class="text-center mb-0">4 EDICIONES <br><span class="rojo">15% DTO.</span></p>
                      </th>
                      <th scope="col">
                        <p class="text-center mb-0">6 EDICIONES <br><span class="rojo">20% DTO.</span></p>
                      </th>
                    </tr>
                  </thead>
                  <tbody style="border-bottom: 1px solid #ff0000;">
                    <tr>
                      <th scope="row" class="bakrojo txtbn" style="background-color: #FF0000 !important;">
                        <img src="assets/img/biblioteca/hojitabn.png">
                        Contraportada exterior
                      </th>
                      <td class="text-center">$2.962.228</td>
                      <td class="text-center">$5.332.011</td>
                      <td class="text-center">$10.071.575</td>
                      <td class="text-center">$14.218.694</td>
                    </tr>
                    <tr>
                      <th scope="row" class="bakrojo txtbn" style="background-color: #FF0000 !important;">
                        <img src="assets/img/biblioteca/hojitabn.png">
                        Contraportada interior
                      </th>
                      <td class="text-center">$2.508.020</td>
                      <td class="text-center">$4.514.436</td>
                      <td class="text-center">$8.527.268</td>
                      <td class="text-center">$12.038.496</td>
                    </tr>
                    <tr>
                      <th scope="row" class="bakrojo txtbn" style="background-color: #FF0000 !important;">
                        <img src="assets/img/biblioteca/hojitabn.png">
                        Portada interior
                      </th>
                      <td class="text-center">$3.258.451</td>
                      <td class="text-center">$5.865.211</td>
                      <td class="text-center">$11.078.733</td>
                      <td class="text-center">$15.640.564</td>
                    </tr>
                    <tr>
                      <th scope="row" class="bakrojo txtbn" style="background-color: #FF0000 !important;">
                        <img src="assets/img/biblioteca/hojitabn.png">
                        Página impar
                      </th>
                      <td class="text-center">$2.384.594</td>
                      <td class="text-center">$4.292.269</td>
                      <td class="text-center">$8.107.619</td>
                      <td class="text-center">$11.446.051</td>
                    </tr>
                    <tr>
                      <th scope="row" class="bakrojo txtbn" style="background-color: #FF0000 !important;">
                        <img src="assets/img/biblioteca/hojitabn.png">
                        Media Página horizontal
                      </th>
                      <td class="text-center">$1.150.331</td>
                      <td class="text-center">$2.070.595</td>
                      <td class="text-center">$3.911.125</td>
                      <td class="text-center">$5.521.588</td>
                    </tr>
                    <tr>
                      <th scope="row" class="bakrojo txtbn" style="background-color: #FF0000 !important;">
                        <img src="assets/img/biblioteca/hojitabn.png">
                        Un Cuarto de página vertical
                      </th>
                      <td class="text-center">$632.929</td>
                      <td class="text-center">$1.139.272</td>
                      <td class="text-center">$2.151.958</td>
                      <td class="text-center">$3.038.059</td>
                    </tr>
                  </tbody>
                </table>
              </div>
              <div class="b-height10"></div>
              <div class="row align-items-center">
                <div class="col-sm-7 sinespa">
                  <div class="table-responsive">
                    <table class="table table-borderless">
                      <thead style="border-top: 1px solid #000;">
                        <tr>
                          <th scope="col">
                            <p class="text-center mb-0">OTRAS OPCIONES PUBLICITARIAS</p>
                          </th>
                        </tr>
                        <tr>
                          <th scope="col" style="padding:0;">
                            <div class="table-responsive">
                              <table class="table table-borderless">
                                <thead style="border-bottom: 1px solid #000; border-top: 1px solid #000;">
                                  <tr>
                                    <th scope="col" style="background-color: #FF0000 !important;" class="bakrojo txtbn text-center">Ubicación Preferencial</th>
                                    <th scope="col">20% de recargo sobre el<br> tamaño seleccionado</th>
                                  </tr>
                                </thead>
                                <tbody style="border-bottom: 1px solid #ff0000;">
                                  <tr>
                                    <th scope="row" style="background-color: #FF0000 !important;" class="bakrojo txtbn">
                                      <img src="assets/img/biblioteca/hojitabn.png">
                                      Publireportaje (3 páginas)
                                    </th>
                                    <td>$ 3.675.000</td>
                                  </tr>
                                  <tr>
                                    <th scope="row" style="background-color: #FF0000 !important;" class="bakrojo txtbn">
                                      <img src="assets/img/biblioteca/hojitabn.png">
                                      Publireportaje (2 páginas)
                                    </th>
                                    <td>$ 2.625.000</td>
                                  </tr>
                                </tbody>
                              </table>
                            </div>
                          </th>
                        </tr>
                      </thead>
                    </table>
                  </div>
                </div>
                <div class="col-sm-5">
                  <p class="mb-0">Nota: </p>
                  <ul>
                    <li>Los precios no incluyen IVA</li>
                    <li>Los artes son proporcionados por el cliente</li>
                  </ul>
                </div>
              </div>
              <div class="b-height30"></div>
            </div>
            <div class="row align-items-center">
              <div class="col-12 col-md-6">
                <div class="c-text-download">
                  <hr>
                  <h5 class="mb-4">Descargue aquí todas las características técnicas para pautar en la revista</h5>
                  <div class="btn-circulo btn-circulo-rojo">
                    <a href="#">
                      <i class="icon i-arrow-short-down"></i>
                    </a>
                  </div>
                </div>
              </div>
              <div class="col-12 col-md-6">
                <div class="w-75">
                  <img src="assets/img/pauta/frutas-hortalizas.png" alt="" class="img-fluid" />
                </div>
              </div>
            </div>
            <div class="b-height60"></div>
          </div>
        </div>
        <== Revista digital ==>
        <div class="tab-pane fade" id="digital" role="tabpanel" aria-labelledby="digital-tab">
          <div class="container">
            <div class="b-height30"></div>
            <== subtitulo ==>
            <h2 class="c-subtitle txt-red mb-3">Publireportaje</h2>
            <div class="bordertop pt-5">
              <div class="row align-items-center">
                <div class="col-12 col-md-6">
                  <div class="w-75">
                    <h5 class="mb-3">Características </h5>
                    <p><img src="assets/img/pauta/bullet.png" alt="" class="img-fluid" /> Contenido con imagen suministrados por el cliente. (la fotografía debe ser de mas de 1000 pixeles en buena calidad)</p>
                    <p><img src="assets/img/pauta/bullet.png" alt="" class="img-fluid" /> Publicación en la sección Noticias.</p>
                    <p><img src="assets/img/pauta/bullet.png" alt="" class="img-fluid" /> Tiempo de publicación 1 mes.</p>
                  </div>
                  <div class="c-precio mt-5">
                    <div class="d-flex align-items-center justify-content-around">
                      <h5 class="mb-0">TARIFA</h5>
                      <h3 class="mb-0"><strong>$ 1.000.000</strong></h3>
                    </div>
                  </div>
                </div>
                <div class="col-12 col-md-6">
                  <img src="assets/img/pauta/publireportaje.png" alt="" class="img-fluid" />
                </div>
              </div>
            </div>
            <div class="b-height30"></div>
            <== subtitulo ==>
            <h2 class="c-subtitle txt-red  mb-3">Banner</h2>
            <div class="bordertop pt-5">
              <div class="row align-items-center">
                <div class="col-12 col-md-6">
                  <img src="assets/img/pauta/banner.png" alt="" class="img-fluid" />
                </div>
                <div class="col-12 col-md-6">
                  <div class="w-75">
                    <h5 class="mb-3">Características </h5>
                    <p><img src="assets/img/pauta/bullet.png" alt="" class="img-fluid" /> Publicación en el home.</p>
                    <p><img src="assets/img/pauta/bullet.png" alt="" class="img-fluid" /> Medidas para desktop 1280 X 312 px de alto; mobile 322 X410 px de alto.</p>
                    <p><img src="assets/img/pauta/bullet.png" alt="" class="img-fluid" /> Peso máximo 1 mega.</p>
                    <p><img src="assets/img/pauta/bullet.png" alt="" class="img-fluid" /> Formato jpg.</p>
                    <p><img src="assets/img/pauta/bullet.png" alt="" class="img-fluid" /> Tiempo de publicación 1 mes.</p>
                  </div>
                  <div class="c-precio mt-5">
                    <div class="d-flex align-items-center justify-content-around">
                      <h5 class="mb-0">TARIFA</h5>
                      <h3 class="mb-0"><strong>$ 500.000</strong></h3>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="b-height60"></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>-->

<!--<div class="b-height30"></div>-->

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
        <?php if($rssqlnuevo->fields["img"] != ""){ ?><img src="<?php echo $rssqlnuevo->fields["img"]; ?>" title="<?php echo $rssqlnuevo->fields["alt1"]; ?>" alt="<?php echo $rssqlnuevo->fields["alt1"]; ?>" class="img-fluid" /> <?php } ?>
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
              <span><?php $rssql->MoveNext(); echo $rssql->fields["titulo"]; ?></span>
              <p><?php echo $rssql->fields["subtitulo"]; ?></p>
            </div>
            <a href="<?php echo $vinculolafiliece; ?>" class="boton2"> <img src="assets/img/Grupo 4616.png"></a>
          </div>
        </div>
      </div>
      <?php $banners->MoveNext();
      if($banners->fields["estado"] == 1){ ?>
        <a target="_blank" href="<?php echo $banners->fields["vinculo"]; ?>"><img src="<?php echo $banners->fields["img"]; ?>" title="<?php echo $banners->fields["alt1"]; ?>" alt="<?php echo $banners->fields["alt1"]; ?>" class="back-imgboot"></a>
      <?php } ?>
    </div>
  </div>
</section>

<div class="clearfix"></div>