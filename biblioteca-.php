<?php
$banners = $db->Execute("SELECT * FROM bannersHome WHERE seccion=9");
$rssql = $db->Execute("SELECT * FROM contenidos WHERE seccion=9");
$archivosgenerales = $db->Execute("SELECT * FROM archivosGenerales WHERE seccion=9");
$rssqlnuevo = $db->Execute("SELECT * FROM contenidos WHERE seccion=9 AND estado=1 AND nuevocontenido=1");

//$videoypodcast = $db->Execute("SELECT * FROM videoypodcasts WHERE estado=1 AND tipo=1 ORDER BY orden");

//libros 
$paginalib = $_GET["paginalib"];
if (!$paginalib) {
  $paginalib = 1;
}



$wherelibro = "";

if (isset($_POST["ano"]) && $_POST["ano"] != "") {
  $wherelibro .= " AND YEAR(fecha)='" . $_POST["ano"];
}

if (isset($_POST["tema"]) && $_POST["tema"] != "") {
  $wherelibro .= "AND tema like '%" . $_POST["tema"] . "%'";
}

if (isset($_POST["producto"]) && $_POST["producto"] != "") {
  $wherelibro .= "AND producto like '%" . $_POST["producto"] . "%'";
}



$libros = $db->pageExecute("SELECT  * FROM libros WHERE estado=1 " . $wherelibro . " ORDER BY fecha DESC", 4, $paginalib);
$totallibros = $db->Execute("SELECT count(*) as total FROM libros WHERE estado=1 " . $wherelibro);
$total_paginaslib = ceil($totallibros->fields["total"] / 4);


//revistas



$whererevista = "";

if (isset($_POST["anor"]) && $_POST["anor"] != "") {
  $whererevista .= "AND periodo like '%" . $_POST["anor"] . "%'";
}

if (isset($_POST["temar"]) && $_POST["temar"] != "") {
  $whererevista .= "AND titulo like '%" . $_POST["temar"] . "%'";
}

if (isset($_POST["productor"]) && $_POST["productor"] != "") {
  $whererevista .= "AND producto like '%" . $_POST["productor"] . "%'";
}






$revistalib = $_GET["revistalib"];
if (!$revistalib) {
  $revistalib = 1;
}
$revistas = $db->pageExecute("SELECT  * FROM revistas WHERE estado=1 " . $whererevista . " ORDER BY fecha DESC", 8, $revistalib);
$totalrevistas = $db->Execute("SELECT count(*) as total FROM revistas WHERE estado=1 " . $whererevista);
$total_paginasrev = ceil($totalrevistas->fields["total"] / 8);


//videos
$paginasvid = $_GET["paginasvid"];
if (!$paginasvid) {
  $paginasvid = 1;
}

$videos = $db->pageExecute("SELECT * FROM videoypodcasts WHERE estado=1 AND tipo=1 ORDER BY orden", 9, $paginasvid);
$totalvideos = $db->Execute("SELECT count(*) as total FROM videoypodcasts WHERE estado=1 AND tipo=1");
$total_paginasvid = ceil($totalvideos->fields["total"] / 9);




//galerias de imagen

$paginagal = $_GET["paginagal"];
if (!$paginagal) {
  $paginagal = 1;
}

$galerias = $db->pageExecute("SELECT * FROM galerias WHERE estado=1", 9, $paginagal);
$totalgalerias = $db->Execute("SELECT count(*) as total FROM galerias WHERE estado=1");
$total_paginasgal = ceil($totalgalerias->fields["total"] / 9);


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
  <div class="b-height30"></div>
  <div class="box-titulo">
    <div class="container">
      <div class="b-width85 box-center">
        <div class="row ttGrand">
          <div class="col-sm-6">
            <div class="row">
              <div class="col-4 col-md-4 align-self-center rectborder">
                <img src="<?php echo $rssql->fields["img"]; ?>" class="img-fluid">
              </div>
              <div class="col-8 col-md-8 align-self-center">
                <h2 class="rojo"><?php echo $rssql->fields["titulo"]; ?></h2>
              </div>
            </div>
          </div>
          <div class="col-sm-6 align-self-center">
            <p><?php echo $rssql->fields["subtitulo"]; ?></p>
          </div>
        </div>
      </div><!-- 85% =======-->
    </div><!-- fin container =======-->
  </div>
  <div class="b-height30"></div>
  <?php if ($banners->fields["estado"] == 1) { ?>
    <a target="_blank" href="<?php echo $banners->fields["vinculo"]; ?>"> <img src="<?php echo $banners->fields["img"]; ?>" class="img-fluid pc"></a>
    <a target="_blank" href="<?php echo $banners->fields["vinculo"]; ?>"> <img src="<?php echo $banners->fields["img"]; ?>" class="img-fluid mobil"></a>
  <?php } ?>
</section>


<section class="menuInt">
  <div class="container-fluid sinespa">
    <div class="row">
      <div class="col-6 col-sm sinespa">
        <a class="itemR1 submenuint menurojo activeMenuRojo" href="#libros">
          Libros
        </a>
      </div>
      <div class="col-6 col-sm sinespa">
        <a class="itemR2 submenuint menurojo" href="#revista">
          Revista F&H
        </a>
      </div>
      <div class="col-6 col-sm sinespa">
        <a class="itemR3 submenuint menurojo" href="">
          Documentos para ejecutores
        </a>
      </div>
      <div class="col-6 col-sm sinespa">
        <a class="itemR4 submenuint menurojo" href="">
          Videos
        </a>
      </div>
      <div class="col-6 col-sm sinespa">
        <a class="itemR5 submenuint menurojo" href="">
          Podcast
        </a>
      </div>
      <div class="col-6 col-sm sinespa">
        <a class="itemR6 submenuint menurojo" href="">
          Galería Fotográfica
        </a>
      </div>
      <div class="col-sm sinespa">
        <a class="itemR7 submenuint menurojo" href="">
          Paute con nosotros
        </a>
      </div>

    </div>
  </div><!-- fin container =======-->
</section>


<div class="b-height60"></div>
<div class="container">
  <div class="b-width80 box-center">
    <section>
      <div class="row align-items-center">
        <div class="col-sm-6">
          <div class="intitulo middle">
            <img src="assets/img/biblioteca/iconblio1.png" class="img-fluid">
            <h2 class="rojo"><?php $rssql->MoveNext();
                              echo $rssql->fields["titulo"]; ?></h2>
          </div>
          <div class="b-height15"></div>
          <p class="textparrafo">
            <?php echo $rssql->fields["texto1"]; ?></p>
        </div>
        <div class="col-sm-6">
          <img src=" <?php echo $rssql->fields["img"]; ?>" class="img-fluid">
        </div>
      </div>
      <div class="b-height15"></div>
      <form name="formulariolibros" id="formulariolibros" action="biblioteca#libros" method="POST">
        <div class="col-sm-6">
          <p class="textparrafo">
            <?php echo $rssql->fields["texto1"]; ?></p>
        </div>
  </div>
  <div class="b-height15"></div>

  <div class="row">
    <div class="col-sm-3">
      <select name="ano" id="ano">
        <option value="">Todos los Años</option>
        <option <?php if (isset($_POST["ano"]) && $_POST["ano"] == "2025") {
                  echo "selected";
                } ?>>2025</option>

        <option <?php if (isset($_POST["ano"]) && $_POST["ano"] == "2024") {
                  echo "selected";
                } ?>>2024</option>
        <option <?php if (isset($_POST["ano"]) && $_POST["ano"] == "2023") {
                  echo "selected";
                } ?>>2023</option>
        <option <?php if (isset($_POST["ano"]) && $_POST["ano"] == "2022") {
                  echo "selected";
                } ?>>2022</option>
        <option <?php if (isset($_POST["ano"]) && $_POST["ano"] == "2021") {
                  echo "selected";
                } ?>>2021</option>
        <option <?php if (isset($_POST["ano"]) && $_POST["ano"] == "2020") {
                  echo "selected";
                } ?>>2020</option>
        <option <?php if (isset($_POST["ano"]) && $_POST["ano"] == "2019") {
                  echo "selected";
                } ?>>2019</option>
        <option <?php if (isset($_POST["ano"]) && $_POST["ano"] == "2018") {
                  echo "selected";
                } ?>>2018</option>
        <option <?php if (isset($_POST["ano"]) && $_POST["ano"] == "2017") {
                  echo "selected";
                } ?>>2017</option>
        <option <?php if (isset($_POST["ano"]) && $_POST["ano"] == "2016") {
                  echo "selected";
                } ?>>2016</option>
        <option <?php if (isset($_POST["ano"]) && $_POST["ano"] == "2015") {
                  echo "selected";
                } ?>>2015</option>
        <option <?php if (isset($_POST["ano"]) && $_POST["ano"] == "2014") {
                  echo "selected";
                } ?>>2014</option>
        <option <?php if (isset($_POST["ano"]) && $_POST["ano"] == "2013") {
                  echo "selected";
                } ?>>2013</option>
        <option <?php if (isset($_POST["ano"]) && $_POST["ano"] == "2012") {
                  echo "selected";
                } ?>>2012</option>
        <option <?php if (isset($_POST["ano"]) && $_POST["ano"] == "2011") {
                  echo "selected";
                } ?>>2011</option>
        <option <?php if (isset($_POST["ano"]) && $_POST["ano"] == "2010") {
                  echo "selected";
                } ?>>2010</option>
        <option <?php if (isset($_POST["ano"]) && $_POST["ano"] == "2009") {
                  echo "selected";
                } ?>>2009</option>
        <option <?php if (isset($_POST["ano"]) && $_POST["ano"] == "2008") {
                  echo "selected";
                } ?>>2008</option>
        <option <?php if (isset($_POST["ano"]) && $_POST["ano"] == "2007") {
                  echo "selected";
                } ?>>2007</option>
        <option <?php if (isset($_POST["ano"]) && $_POST["ano"] == "2006") {
                  echo "selected";
                } ?>>2006</option>
        <option <?php if (isset($_POST["ano"]) && $_POST["ano"] == "2005") {
                  echo "selected";
                } ?>>2005</option>
      </select>
    </div>
    <div class="col-sm-3">
      <input type="text" name="tema" id="tema" value="<?php if (isset($_POST["tema"]) && $_POST["tema"] != "") {
                                                        echo $_POST["tema"];
                                                      } ?>" placeholder="Tema" />
    </div>
    <div class="col-sm-3">
      <input type="text" name="producto" id="producto" value="<?php if (isset($_POST["producto"]) && $_POST["producto"] != "") {
                                                                echo $_POST["producto"];
                                                              } ?>" placeholder="Producto" />
    </div>
    <div class="col-sm-3">
      <button class="btbusca bakrojo pc" href="javascript:{}" onclick="document.getElementById('formulariolibros').submit();" type="button">Buscar</button>
      <button class="btbusca bakrojo mobil" href="javascript:{}" onclick="document.getElementById('formulariolibros').submit();" type="button"><img src="assets/img/biblioteca/lupabiblio.png"></button>
    </div>
  </div>

  </form>
  </section>
  <div class="b-height30"></div>
  <div id="libros"></div>
  <section>
    <span class="linenegra"></span>
    <div class="b-height10"></div>

    <?php while (!$libros->EOF) { ?>
      <div class="box-libro">
        <div class="row">
          <div class="col-lg-5 sinespa">
            <div class="row">
              <div class="col-sm-6 col-6 sinespa">
                <div class="box-img-biblio" style="background-image: url(<?php echo $libros->fields["img"]; ?>)"></div>
                <img src="<?php echo $libros->fields["img"]; ?>" class="img-fluid mobil">
              </div>
              <div class="col-sm-6 col-6">
                <div class="datoslibro">
                  <span><?php echo $libros->fields["fecha"]; ?></span>
                  <h2><?php echo $libros->fields["titulo"]; ?></h2>
                  <p><?php echo $libros->fields["subtitulo"]; ?></p>
                </div>
                <a href="<?php echo $libros->fields["archivo"]; ?>" target="_blank"><img src="assets/img/biblioteca/bajaricon.png" class="img-fluid flechabaja"></a>
              </div>
            </div>
          </div>
          <div class="col-lg-2"></div>
          <?php $libros->MoveNext();
          if (!$libros->EOF) { ?>

            <div class="col-lg-5 sinespa">
              <div class="row">
                <div class="col-sm-6 col-6 sinespa">
                  <div class="box-img-biblio" style="background-image: url(<?php echo $libros->fields["img"]; ?>)"></div>
                  <img src="<?php echo $libros->fields["img"]; ?>" class="img-fluid mobil">
                </div>
                <div class="col-sm-6 col-6">
                  <div class="datoslibro">
                    <span><?php echo $libros->fields["fecha"]; ?></span>
                    <h2><?php echo $libros->fields["titulo"]; ?></h2>
                    <p><?php echo $libros->fields["subtitulo"]; ?></p>
                  </div>
                  <a href="<?php echo $libros->fields["archivo"]; ?>" target="_blank"><img src="assets/img/biblioteca/bajaricon.png" class="img-fluid flechabaja"></a>
                </div>
              </div>
            </div>
          <?php } ?>

        </div>
      </div>
    <?php $libros->MoveNext();
    } ?>


    <div class="b-height30"></div>




    <?php if ($total_paginaslib > 1) { ?>


      <nav aria-label="Page navigation example">
        <ul class="pagination justify-content-center pbiblio">
          <li class="pagt">
            <a class="" href="biblioteca?paginalib=<?php echo $paginalib - 1; ?>#libros" aria-label="Previous">
              <span aria-hidden="true">&laquo;</span>
            </a>
          </li>



          <?php
          //muestro los distintos índices de las páginas, si es que hay varias páginas

          for ($i = 1; $i <= $total_paginaslib; $i++) {
            if ($paginalib == $i) {
              //si muestro el índice de la página actual, no coloco enlace
          ?>
              <li class="paget"><a class="" href="#" style="color: #fff;background-color: #FF0000;"><?php echo $i; ?></a></li>
            <?php
            } else {
            ?>
              <li class="paget"><a class="" href="biblioteca?paginalib=<?php echo $i; ?>#libros"><?php echo $i; ?></a></li>
          <?php
            }
            //si el índice no corresponde con la página mostrada actualmente, coloco el enlace para ir a esa página


          }


          ?>

          <li class="pagt">
            <a class="" href="biblioteca?paginalib=<?php echo $paginalib + 1; ?>#libros" aria-label="Next">
              <span aria-hidden="true">&raquo;</span>
            </a>
          </li>
        </ul>
      </nav>
  </section>

<?php }  ?>






<div id="revistas"></div>
<div class="b-height60"></div>
<section>
  <div class="row align-items-center">
    <div class="col-sm-6">
      <div class="intitulo middle">
        <img src="<?php $rssql->MoveNext();
                  echo $rssql->fields["img"]; ?>" class="img-fluid">
        <h2 class="rojo"> <?php echo $rssql->fields["titulo"]; ?></h2>
      </div>
      <div class="b-height15"></div>
    </div>
    <form name="formulariorevista" id="formulariorevista" action="biblioteca#revistas" method="POST">
      <div class="col-sm-6">
        <p class="textparrafo">
          <?php echo $rssql->fields["texto1"]; ?></p>
      </div>
  </div>
  <div class="b-height15"></div>

  <div class="row">
    <div class="col-sm-3">
      <select name="anor" id="anor">
        <option value="">Todos los Años</option>
        <option <?php if (isset($_POST["anor"]) && $_POST["anor"] == "2025") {
                  echo "selected";
                } ?>>2025</option>

        <option <?php if (isset($_POST["anor"]) && $_POST["anor"] == "2024") {
                  echo "selected";
                } ?>>2024</option>
        <option <?php if (isset($_POST["anor"]) && $_POST["anor"] == "2023") {
                  echo "selected";
                } ?>>2023</option>
        <option <?php if (isset($_POST["anor"]) && $_POST["anor"] == "2022") {
                  echo "selected";
                } ?>>2022</option>
        <option <?php if (isset($_POST["anor"]) && $_POST["anor"] == "2021") {
                  echo "selected";
                } ?>>2021</option>
        <option <?php if (isset($_POST["anor"]) && $_POST["anor"] == "2020") {
                  echo "selected";
                } ?>>2020</option>
        <option <?php if (isset($_POST["anor"]) && $_POST["anor"] == "2019") {
                  echo "selected";
                } ?>>2019</option>
        <option <?php if (isset($_POST["anor"]) && $_POST["anor"] == "2018") {
                  echo "selected";
                } ?>>2018</option>
        <option <?php if (isset($_POST["anor"]) && $_POST["anor"] == "2017") {
                  echo "selected";
                } ?>>2017</option>
        <option <?php if (isset($_POST["anor"]) && $_POST["anor"] == "2016") {
                  echo "selected";
                } ?>>2016</option>
        <option <?php if (isset($_POST["anor"]) && $_POST["anor"] == "2015") {
                  echo "selected";
                } ?>>2015</option>
        <option <?php if (isset($_POST["anor"]) && $_POST["anor"] == "2014") {
                  echo "selected";
                } ?>>2014</option>
        <option <?php if (isset($_POST["anor"]) && $_POST["anor"] == "2013") {
                  echo "selected";
                } ?>>2013</option>
        <option <?php if (isset($_POST["anor"]) && $_POST["anor"] == "2012") {
                  echo "selected";
                } ?>>2012</option>
        <option <?php if (isset($_POST["anor"]) && $_POST["anor"] == "2011") {
                  echo "selected";
                } ?>>2011</option>
        <option <?php if (isset($_POST["anor"]) && $_POST["anor"] == "2010") {
                  echo "selected";
                } ?>>2010</option>
        <option <?php if (isset($_POST["anor"]) && $_POST["anor"] == "2009") {
                  echo "selected";
                } ?>>2009</option>
        <option <?php if (isset($_POST["anor"]) && $_POST["anor"] == "2008") {
                  echo "selected";
                } ?>>2008</option>
        <option <?php if (isset($_POST["anor"]) && $_POST["anor"] == "2007") {
                  echo "selected";
                } ?>>2007</option>
        <option <?php if (isset($_POST["anor"]) && $_POST["anor"] == "2006") {
                  echo "selected";
                } ?>>2006</option>
        <option <?php if (isset($_POST["anor"]) && $_POST["anor"] == "2005") {
                  echo "selected";
                } ?>>2005</option>
      </select>
    </div>
    <div class="col-sm-3">
      <input type="text" name="temar" id="temar" value="<?php if (isset($_POST["temar"]) && $_POST["temar"] != "") {
                                                          echo $_POST["temar"];
                                                        } ?>" placeholder="Tema" />
    </div>
    <div class="col-sm-3">
      <input type="text" name="productor" id="productor" value="<?php if (isset($_POST["productor"]) && $_POST["productor"] != "") {
                                                                  echo $_POST["productor"];
                                                                } ?>" placeholder="Producto" />
    </div>
    <div class="col-sm-3">
      <button class="btbusca bakrojo pc" href="javascript:{}" onclick="document.getElementById('formulariorevista').submit();" type="button">Buscar</button>
      <button class="btbusca bakrojo mobil" href="javascript:{}" onclick="document.getElementById('formulariorevista').submit();" type="button"><img src="assets/img/biblioteca/lupabiblio.png"></button>
    </div>
  </div>

  </form>
</section>
<div class="b-height30"></div>
<section>
  <span class="linenegra"></span>
  <div class="b-height10"></div>

  <?php while (!$revistas->EOF) { ?>
    <div class="box-libro">
      <div class="row">



        <?php if (!$revistas->EOF) { ?>
          <div class="col-sm-3 col-6">
            <div class="box-revista pc" style="background-image: url(<?php echo $revistas->fields["img"]; ?>) !important;"></div>
            <img src="<?php echo $revistas->fields["img"]; ?>" class="img-fluid mobil">
            <div class="b-height10"></div>
            <div class="datosrevista">
              <div class="row">
                <div class="col-8 sinespa">
                  <span><?php echo $revistas->fields["periodo"]; ?></span>
                  <h2>F&H No. <?php echo $revistas->fields["edicion"]; ?></h2>
                </div>
                <div class="col-4 sinespa">
                  <a href="<?php echo $revistas->fields["archivo"]; ?>"> <img src="assets/img/biblioteca/bajaricon.png" class="img-fluid flechabaja"> </a>
                </div>
              </div>
            </div>
          </div>
        <?php }
        $revistas->MoveNext();   ?>

        <?php if (!$revistas->EOF) { ?>
          <div class="col-sm-3 col-6">
            <div class="box-revista pc" style="background-image: url(<?php echo $revistas->fields["img"]; ?>) !important;"></div>
            <img src="<?php echo $revistas->fields["img"]; ?>" class="img-fluid mobil">
            <div class="b-height10"></div>
            <div class="datosrevista">
              <div class="row">
                <div class="col-8 sinespa">
                  <span><?php echo $revistas->fields["periodo"]; ?></span>
                  <h2>F&H No. <?php echo $revistas->fields["edicion"]; ?></h2>
                </div>
                <div class="col-4 sinespa">
                  <a href="<?php echo $revistas->fields["archivo"]; ?>"> <img src="assets/img/biblioteca/bajaricon.png" class="img-fluid flechabaja"> </a>
                </div>
              </div>
            </div>
          </div>
        <?php }
        $revistas->MoveNext();   ?>

        <?php if (!$revistas->EOF) { ?>
          <div class="col-sm-3 col-6">
            <div class="box-revista pc" style="background-image: url(<?php echo $revistas->fields["img"]; ?>) !important;"></div>
            <img src="<?php echo $revistas->fields["img"]; ?>" class="img-fluid mobil">
            <div class="b-height10"></div>
            <div class="datosrevista">
              <div class="row">
                <div class="col-8 sinespa">
                  <span><?php echo $revistas->fields["periodo"]; ?></span>
                  <h2>F&H No. <?php echo $revistas->fields["edicion"]; ?></h2>
                </div>
                <div class="col-4 sinespa">
                  <a href="<?php echo $revistas->fields["archivo"]; ?>"> <img src="assets/img/biblioteca/bajaricon.png" class="img-fluid flechabaja"> </a>
                </div>
              </div>
            </div>
          </div>
        <?php }
        $revistas->MoveNext();   ?>

        <?php if (!$revistas->EOF) { ?>
          <div class="col-sm-3 col-6">
            <div class="box-revista pc" style="background-image: url(<?php echo $revistas->fields["img"]; ?>) !important;"></div>
            <img src="<?php echo $revistas->fields["img"]; ?>" class="img-fluid mobil">
            <div class="b-height10"></div>
            <div class="datosrevista">
              <div class="row">
                <div class="col-8 sinespa">
                  <span><?php echo $revistas->fields["periodo"]; ?></span>
                  <h2>F&H No. <?php echo $revistas->fields["edicion"]; ?></h2>
                </div>
                <div class="col-4 sinespa">
                  <a href="<?php echo $revistas->fields["archivo"]; ?>"> <img src="assets/img/biblioteca/bajaricon.png" class="img-fluid flechabaja"> </a>
                </div>
              </div>
            </div>
          </div>
        <?php }
        $revistas->MoveNext();   ?>
      </div>
    </div>
  <?php   } ?>


  <div class="b-height30"></div>






  <?php if ($total_paginasrev > 1) { ?>


    <nav aria-label="Page navigation example">
      <ul class="pagination justify-content-center pbiblio">
        <li class="pagt">
          <a class="" href="biblioteca?paginalib=<?php echo $revistalib - 1; ?>#revistas" aria-label="Previous">
            <span aria-hidden="true">&laquo;</span>
          </a>
        </li>



        <?php
        //muestro los distintos índices de las páginas, si es que hay varias páginas

        for ($i = 1; $i <= $total_paginasrev; $i++) {
          if ($revistalib == $i) {
            //si muestro el índice de la página actual, no coloco enlace
        ?>
            <li class="paget"><a class="" href="#" style="color: #fff;background-color: #FF0000;"><?php echo $i; ?></a></li>
          <?php
          } else {
          ?>
            <li class="paget"><a class="" href="biblioteca?revistalib=<?php echo $i; ?>#revistas"><?php echo $i; ?></a></li>
        <?php
          }
          //si el índice no corresponde con la página mostrada actualmente, coloco el enlace para ir a esa página


        }


        ?>

        <li class="pagt">
          <a class="" href="biblioteca?revistalib=<?php echo $revistalib + 1; ?>#revistas" aria-label="Next">
            <span aria-hidden="true">&raquo;</span>
          </a>
        </li>
      </ul>
    </nav>
</section>

<?php }  ?>








</section>
<div class="b-height30"></div>
<div class="row align-items-center bakrojo">
  <div class="col-sm-6 sinespa">
    <img src="<?php $rssql->MoveNext();
              echo $rssql->fields["img"]; ?>" class="img-fluid">
  </div>
  <div class="col-sm-6 bakrojo sinespa text-center">
    <h2 class="txtbn b-width70 box-center texbiblio"><?php echo $rssql->fields["subtitulo"]; ?></h2>
    <div class="tbton middle">
      <h2><?php echo $rssql->fields["titulo"]; ?></h2><a target="_blank" href="contacto"><img src="assets/img/flecha-roj.png"></a>
    </div>
  </div>
</div>
<div class="b-height60"></div>
</div>
</div>

<div class="bckgris">
  <section class="cont-int">
    <div class="container">
      <div class="b-width80 box-center">
        <div class="row">
          <div class="col-sm-7">
            <div class="intitulo middle">
              <img src="assets/img/biblioteca/iconblio3.png" class="img-fluid">
              <h2 class="rojo"><?php $rssql->MoveNext();
                                echo $rssql->fields["titulo"]; ?></h2>
            </div>
            <div class="b-height30"></div>
            <?php echo $rssql->fields["texto1"]; ?>
          </div>
          <div class="col-sm-5 sinmgMobil">
            <div class="imgprograma-comercio" style="position: relative;">
              <img src="assets/img/biblioteca/biblioteicon.png" class="positonImg">
              <div class="b-width90 float-right">
                <img src=" <?php echo $rssql->fields["img"]; ?>" class="img-fluid imgfull">
              </div>
            </div>
          </div>
        </div>
        <div class="b-height60"></div>
        <div class="collTnt verazul bordertop">
          <div class="row sinespa ">
            <div class="col-sm-11 align-self-center sinespa">
              <div class="middle">
                <img src="assets/img/biblioteca/hojitaroja.png" class="img-fluid">
                <h2 class="textoh2"><?php echo $archivosgenerales->fields["nombre"]; ?></h2>
              </div>
            </div>
            <div class="col-sm-1 align-self-center sinespa">
              <button onclick="window.location.href='<?php echo $archivosgenerales->fields["archivo"]; ?>'" class="botonbitca">
                <img src="assets/img/biblioteca/flechitaR.png" class="img-fluid">
              </button>
            </div>
          </div>
        </div>
        <div class="collTnt verazul">
          <div class="row sinespa">
            <div class="col-sm-11 align-self-center sinespa">
              <div class="middle">
                <img src="assets/img/biblioteca/hojitaroja.png" class="img-fluid">
                <h2 class="textoh2"><?php $archivosgenerales->MoveNext();
                                    echo $archivosgenerales->fields["nombre"]; ?></h2>
              </div>
            </div>
            <div class="col-sm-1 align-self-center sinespa">
              <button class="botonbitca" onclick="window.location.href='<?php echo $archivosgenerales->fields["archivo"]; ?>'">
                <img src="assets/img/biblioteca/flechitaR.png" class="img-fluid">
              </button>
            </div>
          </div>
        </div>
        <div class="collTnt verazul">
          <div class="row sinespa">
            <div class="col-sm-11 align-self-center sinespa">
              <div class="middle">
                <img src="assets/img/biblioteca/hojitaroja.png" class="img-fluid">
                <h2 class="textoh2"><?php $archivosgenerales->MoveNext();
                                    echo $archivosgenerales->fields["nombre"]; ?> </h2>
              </div>
            </div>
            <div class="col-sm-1 align-self-center sinespa">
              <button class="botonbitca" onclick="window.location.href='<?php echo $archivosgenerales->fields["archivo"]; ?>'">
                <img src="assets/img/biblioteca/flechitaR.png" class="img-fluid">
              </button>
            </div>
          </div>
        </div>
        <div class="collTnt verazul">
          <div class="row sinespa">
            <div class="col-sm-11 align-self-center sinespa">
              <div class="middle">
                <img src="assets/img/biblioteca/hojitaroja.png" class="img-fluid">
                <h2 class="textoh2"><?php $archivosgenerales->MoveNext();
                                    echo $archivosgenerales->fields["nombre"]; ?></h2>
              </div>
            </div>
            <div class="col-sm-1 align-self-center sinespa">
              <button class="botonbitca" onclick="window.location.href='<?php echo $archivosgenerales->fields["archivo"]; ?>'">
                <img src="assets/img/biblioteca/flechitaR.png" class="img-fluid">
              </button>
            </div>
          </div>
        </div>
        <div class="b-height30"></div>
      </div><!-- 80% =======-->
    </div><!-- fin container =======-->
  </section>
</div>
<div class="b-height60" id="videos"></div>
<div class="container">
  <div class="b-width80 box-center">
    <div class="row align-items-center">
      <div class="col-sm-6">
        <div class="intitulo middle">
          <img src="assets/img/biblioteca/iconblio2.png" class="img-fluid">
          <h2 class="rojo">Videos</h2>
        </div>
        <div class="b-height15"></div>
      </div>
    </div>
    <div class="b-height30"></div>
    <span class="linenegra"></span>
    <div class="b-height10"></div>
    <div id="videos"></div>
    <?php while (!$videos->EOF) { ?>
      <div class="box-libro">
        <div class="row">
          <div class="col-sm-4">
            <div class="box-video">
              <iframe src="<?php echo $videos->fields["vinculo"]; ?>" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
            </div>
            <div class="datosvideo">
              <h2><?php echo $videos->fields["titulo"]; ?></h2>
              <!--   <span>Autor</span> -->
            </div>
          </div>
          <div class="col-sm-4">
            <div class="box-video">
              <iframe src="<?php $videos->MoveNext();
                            echo $videos->fields["vinculo"]; ?>" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
            </div>
            <div class="datosvideo">
              <h2><?php echo $videos->fields["titulo"]; ?></h2>
              <!-- <span>Autor</span> -->
            </div>
          </div>
          <div class="col-sm-4">
            <div class="box-video">
              <iframe src="<?php $videos->MoveNext();
                            echo $videos->fields["vinculo"]; ?>" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
            </div>
            <div class="datosvideo">
              <h2><?php echo $videos->fields["titulo"]; ?></h2>
              <!-- <span>Autor</span>-->
            </div>
          </div>
        </div>
      </div>
      <?php $videos->MoveNext();
      if (!$videos->EOF) { ?>
        <div class="box-libro">
          <div class="row">
            <div class="col-sm-4">
              <div class="box-video">
                <iframe src="<?php echo $videos->fields["vinculo"]; ?>" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
              </div>
              <div class="datosvideo">
                <h2><?php echo $videos->fields["titulo"]; ?></h2>
                <!--   <span>Autor</span> -->
              </div>
            </div>
            <?php $videos->MoveNext();
            if (!$videos->EOF) { ?>
              <div class="col-sm-4">
                <div class="box-video">
                  <iframe src="<?php
                                echo $videos->fields["vinculo"]; ?>" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                </div>
                <div class="datosvideo">
                  <h2><?php echo $videos->fields["titulo"]; ?></h2>
                  <!-- <span>Autor</span> -->
                </div>
              </div>
            <?php } ?>
            <?php $videos->MoveNext();
            if (!$videos->EOF) { ?>
              <div class="col-sm-4">
                <div class="box-video">
                  <iframe src="<?php $videos->MoveNext();
                                echo $videos->fields["vinculo"]; ?>" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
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

    <?php if ($total_paginasrvid > 1) { ?>


      <nav aria-label="Page navigation example">
        <ul class="pagination justify-content-center pbiblio">
          <li class="pagt">
            <a class="" href="biblioteca?paginasvid=<?php echo $paginasvid - 1; ?>#videos" aria-label="Previous">
              <span aria-hidden="true">&laquo;</span>
            </a>
          </li>



          <?php
          //muestro los distintos índices de las páginas, si es que hay varias páginas

          for ($i = 1; $i <= $total_paginasvid; $i++) {
            if ($paginasvid == $i) {
              //si muestro el índice de la página actual, no coloco enlace
          ?>
              <li class="paget"><a class="" href="#" style="color: #fff;background-color: #FF0000;"><?php echo $i; ?></a></li>
            <?php
            } else {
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
      </nav>
      </section>

    <?php }  ?>



    <div class="b-height45" id="podcast"></div>
    <div class="row align-items-center">
      <div class="col-sm-6">
        <div class="intitulo middle">
          <img src="assets/img/biblioteca/iconblio2.png" class="img-fluid">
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
    <div class="textcenterInt botoncontaint rojo">
      Ver más
      <img src="assets/img/flecha-roj.png" style="width: 30px;">
    </div>
    <div class="b-height60"></div>
    <div class="row align-items-center">
      <div class="col-sm-8">
        <div class="intitulo middle">
          <img src="assets/img/biblioteca/iconblio2.png" class="img-fluid">
          <h2 class="rojo">Galería fotográfica</h2>
        </div>
        <div class="b-height15" id="galerias1"></div>
      </div>
    </div>
    <div class="b-height30"></div>
    <?php while (!$galerias->EOF) { ?>
      <div class="row">
        <?php if (!$galerias->EOF) { ?>
          <div class="col-sm-4">

            <div class="box-galeria">
              <img src="<?php echo $galerias->fields["img"];  ?>" class="img-fluid">
            </div>

          </div>
        <?php }
        $galerias->MoveNext(); ?>
        <?php if (!$galerias->EOF) { ?>
          <div class="col-sm-4">

            <div class="box-galeria">
              <img src="<?php echo $galerias->fields["img"];  ?>" class="img-fluid">
            </div>

          </div>
        <?php }
        $galerias->MoveNext(); ?>
        <?php if (!$galerias->EOF) { ?>
          <div class="col-sm-4">

            <div class="box-galeria">
              <img src="<?php echo $galerias->fields["img"];  ?>" class="img-fluid">
            </div>

          </div>
        <?php }
        $galerias->MoveNext(); ?>
      </div>
      <div class="b-height10"></div>
      <div class="row">
        <?php if (!$galerias->EOF) { ?>
          <div class="col-sm-4">

            <div class="box-galeria">
              <img src="<?php echo $galerias->fields["img"];  ?>" class="img-fluid">
            </div>

          </div>
        <?php }
        $galerias->MoveNext(); ?>
        <?php if (!$galerias->EOF) { ?>
          <div class="col-sm-4">

            <div class="box-galeria">
              <img src="<?php echo $galerias->fields["img"];  ?>" class="img-fluid">
            </div>

          </div>
        <?php }
        $galerias->MoveNext(); ?>
        <?php if (!$galerias->EOF) { ?>
          <div class="col-sm-4">

            <div class="box-galeria">
              <img src="<?php echo $galerias->fields["img"];  ?>" class="img-fluid">
            </div>

          </div>
        <?php }
        $galerias->MoveNext(); ?>
      </div>
      <div class="b-height10"></div>
      <div class="row">
        <?php if (!$galerias->EOF) { ?>
          <div class="col-sm-4">

            <div class="box-galeria">
              <img src="<?php echo $galerias->fields["img"];  ?>" class="img-fluid">
            </div>

          </div>
        <?php }
        $galerias->MoveNext(); ?>
        <?php if (!$galerias->EOF) { ?>
          <div class="col-sm-4">

            <div class="box-galeria">
              <img src="<?php echo $galerias->fields["img"];  ?>" class="img-fluid">
            </div>

          </div>
        <?php }
        $galerias->MoveNext(); ?>
        <?php if (!$galerias->EOF) { ?>
          <div class="col-sm-4">

            <div class="box-galeria">
              <img src="<?php echo $galerias->fields["img"];  ?>" class="img-fluid">
            </div>

          </div>
        <?php }
        ?>
      </div>
    <?php $galerias->MoveNext();
    } ?>
    <br>
    <div class="b-height40"></div>
    <?php if ($total_paginasgal > 1) { ?>


      <nav aria-label="Page navigation example">
        <ul class="pagination justify-content-center pbiblio">
          <li class="pagt">
            <a class="" href="biblioteca?paginagal=<?php echo $paginagal - 1; ?>#galerias1" aria-label="Previous">
              <span aria-hidden="true">&laquo;</span>
            </a>
          </li>



          <?php
          //muestro los distintos índices de las páginas, si es que hay varias páginas

          for ($i = 1; $i <= $total_paginasgal; $i++) {
            if ($paginagal == $i) {
              //si muestro el índice de la página actual, no coloco enlace
          ?>
              <li class="paget"><a class="" href="#" style="color: #fff;background-color: #FF0000;"><?php echo $i; ?></a></li>
            <?php
            } else {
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
      </nav>
      </section>

    <?php }  ?>
    <!-- <div class="textcenterInt botoncontaint rojo">
      Ver más
      <img src="assets/img/flecha-roj.png" style="width: 30px;">
    </div> -->
    <div class="b-height60"></div>
  </div><!-- 80% =======-->
</div><!-- fin container =======-->
<section>

  <div class="container-fluid sinespa">
    <div class="row sinespa">
      <!--<div class="col-12 mobil sinespa">
        <img src="assets/img/proyectos/imgpy05.png" class="img-fluid d-block w-100">
      </div>-->
      <div class="container">
        <div class="b-width80 box-center">
          <div class="row">
            <div class="col-sm-8">
              <div class="row align-items-center">
                <div class="col-sm-12">
                  <div class="intitulo middle">
                    <img src="assets/img/biblioteca/iconblio2.png" class="img-fluid">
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
      <div class="col-sm-6 sinespa ">
        <div class="b-width80 frit">
          <div class="b-height10"></div>
          <?php echo $rssql->fields["texto1"]; ?>
          <div class="b-height45"></div>
        </div>
      </div>
      <div class="col-sm-1 sinespa"></div>
      <div class="col-sm-5 sinespa">
        <img src="<?php echo $rssql->fields["img"]; ?>" class="img-fluid img-paute">
      </div>
    </div>
  </div>
  <div class="b-height15"></div>
</section>
<div class="b-height60"></div>
<section>
  <div class="container">
    <div class="b-width80 box-center">
      <ul class="nav pillrojo" id="myTab" role="tablist">
        <li class="nav-item" role="presentation">
          <a class="active" id="impreso-tab" data-toggle="tab" href="#impreso" role="tab" aria-controls="impreso" aria-selected="true">
            <span class="box-img-pills">
              <img src="assets/img/biblioteca/iconbibiot1.png" class="img-fluid">
            </span>
            <div class="b-height15"></div>
            Revista impresa
            <div class="b-height10"></div>
          </a>
        </li>
        <li class="nav-item" role="presentation">
          <a class="" id="Rweb-tab" data-toggle="tab" href="#Rweb" role="tab" aria-controls="Rweb" aria-selected="false">
            <span class="box-img-pills">
              <img src="assets/img/biblioteca/iconbibiot2.png" class="img-fluid">
            </span>
            <div class="b-height15"></div>
            Página Web
            <div class="b-height10"></div>
          </a>
        </li>
      </ul>
    </div>
  </div>
  <div class="tab-content" id="myTabContent">
    <div class="tab-pane fade show active" id="impreso" role="tabpanel" aria-labelledby="impreso-tab">
      <div class="box-azulito">
        <div class="container">
          <div class="b-width80 box-center">
            <div class="table-responsive">
              <table class="table table-borderless">
                <thead style="border-bottom: 1px solid #000; border-top: 1px solid #000;">
                  <tr>
                    <th scope="col" class="bakrojo txtbn text-center">UBICACIÓN</th>
                    <th scope="col">VALOR NETO</th>
                    <th scope="col">2 EDICIONES <span class="rojo"> 10%</span></th>
                    <th scope="col">3 a 4 EDICIONES <span class="rojo">15%</span></th>
                    <th scope="col">5 a 6 EDICIONES <span class="rojo">20% </span></th>
                  </tr>
                </thead>
                <tbody style="border-bottom: 1px solid #ff0000;">
                  <tr>
                    <th scope="row" class="bakrojo txtbn">
                      <img src="assets/img/biblioteca/hojitabn.png">
                      Contraportada exterior
                    </th>
                    <td>$ 2.614.500</td>
                    <td>$ 4.706.100</td>
                    <td>$ 8.889.300</td>
                    <td>$ 12.549.600</td>
                  </tr>
                  ÿ  圠٢   <tr>
                    <th scope="row" class="bakrojo txtbn">
                      <img src="assets/img/biblioteca/hojitabn.png">
                      Contraportada interior
                    </th>
                    <td>$ 2.213.610</td>
                    <td>$ 3.984.498</td>
                    <td>$ 7.526.274</td>
                    <td>$ 10.625.328</td>
                  </tr>
                  <tr>
                    <th scope="row" class="bakrojo txtbn">
                      <img src="assets/img/biblioteca/hojitabn.png">
                      Portada interior
                    </th>
                    <td>$ 2.875.950</td>
                    <td>$ 5.176.710</td>
                    <td>$ 9.778.230</td>
                    <td>$ 13.804.560</td>
                  </tr>
                  <tr>
                    <th scope="row" class="bakrojo txtbn">
                      <img src="assets/img/biblioteca/hojitabn.png">
                      Página impar
                    </th>
                    <td>$ 2.104.673</td>
                    <td>$ 3.788.411</td>
                    <td>$ 7.155.888</td>
                    <td>$ 10.102.430</td>
                  </tr>
                  <tr>
                    <th scope="row" class="bakrojo txtbn">
                      <img src="assets/img/biblioteca/hojitabn.png">
                      Media Página horizontal
                    </th>
                    <td>$ 1.015.298</td>
                    <td>$ 1.827.536</td>
                    <td>$ 3.452.013</td>
                    <td>$ 4.873.430</td>
                  </tr>
                  <tr>
                    <th scope="row" class="bakrojo txtbn">
                      <img src="assets/img/biblioteca/hojitabn.png">
                      Un Tercio de página vertical
                    </th>
                    <td>$ 558.632</td>
                    <td>$ 1.005.538</td>
                    <td>$ 1.899.349</td>
                    <td>$ 2.681.434</td>
                  </tr>
                </tbody>
              </table>
            </div>
            <div class="b-height10"></div>
            <div class="row align-items-center">
              <div class="col-sm-6 sinespa">
                <div class="table-responsive">
                  <table class="table table-borderless">
                    <thead style="border-bottom: 1px solid #000; border-top: 1px solid #000;">
                      <tr>
                        <th scope="col" class="bakrojo txtbn text-center">Ubicación Preferencial</th>
                        <th scope="col">20% de recargo sobre el<br> tamaño seleccionado</th>
                      </tr>
                    </thead>
                    <tbody style="border-bottom: 1px solid #ff0000;">
                      <tr>
                        <th scope="row" class="bakrojo txtbn">
                          <img src="assets/img/biblioteca/hojitabn.png">
                          Publireportaje (3 páginas)
                        </th>
                        <td>$ 3.675.000</td>
                      </tr>
                      <tr>
                        <th scope="row" class="bakrojo txtbn">
                          <img src="assets/img/biblioteca/hojitabn.png">
                          Publireportaje (2 páginas)
                        </th>
                        <td>$ 2.625.000</td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
              <div class="col-sm-6 sinespa">
                <div class="b-width80 box-center">
                  <strong>Nota: A estos valores se debe <br>agregar el 19% del IVA.</strong>
                </div>
              </div>
            </div>
            <div class="b-height30"></div>
            <h2 class="rojo h2biblioteca-pills">Características técnicas</h2>
          </div>
        </div>
      </div>
      <div class="container">
        <div class="b-width80 box-center">
          <div class="b-height10"></div>
          <hr class="hrrojo ">
          <div class="b-height10"></div>
          <div class="row">
            <div class="col-sm-7">
              <img src="assets/img/biblioteca/ilus_biblioteca_caracteristicas_tecnicas.png" class="img-fluid">
            </div>
            <div class="col-sm-4 offset-sm-1">
              <ul class="listniblio">
                <li>
                  <h2>Artes</h2>
                  <hr>
                  <p>Los archivos deben estar a 250 dpi (resolución) como mínimo, en uno de los siguientes formatos: .Tiff, .EPS, PDF en alta, .FH, .AI.
                  </p>
                  <p>
                    No se admiten archivos en baja resolución, formatos JPG ni Corel.
                  </p>
                  <p>
                    Todos los archivos deben tener un sangrado de mínimo 5 milímetros.</p>
                </li>
                <li>
                  <h2>Tamaño</h2>
                  <hr>
                  <p>20.5 x 28 cms. (sangrado).
                  </p>
                </li>
                <li>
                  <h2>Página</h2>
                  <span class="linerojo1"></span>
                  <div class="clearfix"></div>
                  <hr>
                  <p><span class="rojo" style="margin-right: 20px;">Ancho</span>21,5 cm <br>
                    <span class="rojo" style="margin-right: 32px;">Alto</span>28 cm
                  </p>
                </li>
                <li>
                  <h2>Sangrado</h2>
                  <span class="linerojo2"></span>
                  <div class="clearfix"></div>
                  <hr>
                  <p><span class="rojo" style="margin-right: 20px;">Superior</span>0,5 cm<br>
                    <span class="rojo" style="margin-right: 25px;">Inferior</span>0,5 cm<br>
                    <span class="rojo" style="margin-right: 25px;">Inferior</span>0,5 cm<br>
                    <span class="rojo" style="margin-right: 25px;">Exterior</span>0,5 cm
                  </p>
                </li>
                <li>
                  <h2>Caja de texto</h2>
                  <hr>
                  <p><span class="rojo" style="margin-right: 20px;">Superior</span>0,5 cm<br>
                    <span class="rojo" style="margin-right: 25px;">Inferior</span>0,5 cm<br>
                    <span class="rojo" style="margin-right: 25px;">Inferior</span>0,5 cm<br>
                    <span class="rojo" style="margin-right: 25px;">Exterior</span>0,5 cm
                  </p>
                </li>
              </ul>
            </div>
          </div>
          <div class="b-height15"></div>
          <hr class="hrrojo ">
          <div class="b-height15"></div>
        </div>
      </div>
      <div class="box-azulito">
        <div class="container">
          <div class="b-width80 box-center">
            <div class="row">
              <div class="col-sm-6">
                <div class="b-height15"></div>
                <h2 class="rojo h2biblioteca-pills">Formatos</h2>
              </div>
            </div>
            <div class="b-height15"></div>
            <div class="row">
              <div class="col-sm-5">
                <div class="b-height15"></div>
                <div class="box-list-mp">
                  <ul class="listniblio">
                    <li>
                      <h2>Página sangrada</h2>
                      <hr style="width: 35%;">
                      <p>20.5 x 28 cms. </p>
                    </li>
                    <li>
                      <h2>Página al margen</h2>
                      <hr style="width: 30%;">
                      <p>17 x 24.3 cm.</p>
                    </li>
                    <li>
                      <h2 class="rojo">Media página horizontal sangrada</h2>
                      <hr style="width: 35%;">
                      <p>20.5 x 14 cm.</p>
                    </li>
                    <li>
                      <h2>Media página horizontal al margen</h2>
                      <hr style="width: 35%;">
                      <p>17 x 12 cm.</p>
                    </li>
                    <li>
                      <h2>Media página vertical sangrada</h2>
                      <hr style="width: 35%;">
                      <p>10.2 x 28 cm.</p>
                    </li>
                    <li>
                      <h2>Media página vertical al margen</h2>
                      <hr style="width: 35%;">
                      <p>8.1 x 24.3 cm.</p>
                    </li>
                    <li>
                      <h2>Un cuarto de página vertical sangrada</h2>
                      <hr style="width: 35%;">
                      <p>10.2 x 14 cm.</p>
                    </li>
                    <li>
                      <h2>Un cuarto de página vertical al margen</h2>
                      <hr style="width: 35%;">
                      <p>8.1 x 12 cm.</p>
                    </li>
                    <li>
                      <h2>Doble página sangrada</h2>
                      <hr style="width: 35%;">
                      <p>41 x 28 cm.</p>
                    </li>
                  </ul>
                </div>
              </div>
              <div class="col-sm-7">
                <div class="b-height15"></div>
                <ul class="listniblio" style="float: right;">
                  <li>Pauta
                    <hr>
                  </li>
                </ul>
                <div class="clearfix"></div>
                <div class="row">
                  <div class="col-sm-3">
                    <img src="assets/img/biblioteca/rev1.png" class="img-fluid">
                  </div>
                  <div class="col-sm-3">
                    <img src="assets/img/biblioteca/rev2.png" class="img-fluid">
                  </div>
                  <div class="col-sm-3">
                    <img src="assets/img/biblioteca/rev3.png" class="img-fluid">
                  </div>
                  <div class="col-sm-3">
                    <span class="crojo"></span>
                    <img src="assets/img/biblioteca/rev4.png" class="img-fluid">
                  </div>
                </div>
                <div class="b-height30"></div>
                <div class="row">
                  <div class="col-sm-3">
                    <img src="assets/img/biblioteca/rev5.png" class="img-fluid">
                  </div>
                  <div class="col-sm-3">
                    <img src="assets/img/biblioteca/rev6.png" class="img-fluid">
                  </div>
                  <div class="col-sm-3">
                    <img src="assets/img/biblioteca/rev7.png" class="img-fluid">
                  </div>
                  <div class="col-sm-3">
                    <span class="crojo"></span>
                    <img src="assets/img/biblioteca/rev8.png" class="img-fluid">
                  </div>
                </div>

                <div class="b-height30"></div>
                <div class="row">
                  <div class="col-sm-3">
                    <img src="assets/img/biblioteca/rev9.png" class="img-fluid">
                  </div>
                  <div class="col-sm-3">
                    <img src="assets/img/biblioteca/rev10.png" class="img-fluid">
                  </div>
                  <div class="col-sm-6">
                    <span style="height: 120px; display: block;">
                      <img src="assets/img/biblioteca/rev11.png" class="img-fluid">
                    </span>
                  </div>
                </div>

              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="tab-pane fade" id="Rweb" role="tabpanel" aria-labelledby="Rweb-tab">
      <div class="box-azulito">
        <div class="container">
          <div class="b-width80 box-center">
            <p class="b-width60 box-center text-center">Asohofrucol con su página web ofrece el servicio de banner publicitarios, para dar a conocer productos o marcas con el fin de buscar la persuasión de nuevos clientes.
            </p>
            <div class="b-height30"></div>
            <div class="row">
              <div class="col-sm-4">
                <div class="prebox">
                  <div class="box-circulo">
                    <img src="assets/img/pnfh/circle1.png" class="img-fluid">
                  </div>
                  <p class="text-cirpnfh rojo">Aumente sus ventas</p>
                </div>
                <div class="b-height30"></div>
                <p class="textpnfh b-width80 box-center">
                  Con una campaña pensada en base a sus objetivos publicitarios, los clientes potenciales podrán encontrar a su empresa fácilmente y de esta forma podrá aumentar sus ventas.
                </p>
              </div>
              <div class="col-sm-4">
                <div class="prebox">
                  <div class="box-circulo">
                    <img src="assets/img/pnfh/circle2.png" class="img-fluid">
                  </div>
                  <p class="text-cirpnfh colpnfh2">Mapa BPA</p>
                  <a href="#">
                    <img src="assets/img/pnfh/flechapnfh-2.png" class="flecha">
                  </a>
                </div>
                <div class="b-height30"></div>
                <p class="textpnfh b-width80 box-center">
                  Las Buenas Prácticas Agrícolas -BPA- son un conjunto de principios aplicados a todas las actividades realizadas en la producción, procesamiento y transporte dentro de una unidad productiva, con el fin de obtener productos sanos y seguros para el consumidor, garantizando la sostenibilidad social, ambiental y económica.
                </p>
              </div>
              <div class="col-sm-4">
                <div class="prebox">
                  <div class="box-circulo">
                    <img src="assets/img/pnfh/circle3.png" class="img-fluid">
                  </div>
                  <p class="text-cirpnfh colpnfh3">Componente Técnico</p>
                  <a href="#">
                    <img src="assets/img/pnfh/flechapnfh-3.png" class="flecha">
                  </a>
                </div>
                <div class="b-height30"></div>
                <p class="textpnfh b-width80 box-center">
                  El componente técnico del PNFH se enmarca en un contexto amplio, asociado a la proyección y propuesta de conocimiento a determinados escenarios productivos, planteando para ello un proceso holístico que incluye cuatro etapas fundamentales: Sembrar, Cultivar, Empresarizar y Comercializar.
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  </div>
  </div>
</section>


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
        <?php if ($rssqlnuevo->fields["img"] != "") { ?><img src="<?php echo $rssqlnuevo->fields["img"]; ?>" class="img-fluid"> <?php } ?>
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
              <span><?php $rssql->MoveNext();
                    echo $rssql->fields["titulo"]; ?></span>
              <p><?php echo $rssql->fields["subtitulo"]; ?></p>
            </div>
            <a href="#" class="boton2"> <img src="assets/img/Grupo 4616.png"></a>
          </div>
        </div>
      </div>
      <?php $banners->MoveNext();
      if ($banners->fields["estado"] == 1) { ?>
        <a target="_blank" href="<?php echo $banners->fields["vinculo"]; ?>"><img src="<?php
                                                                                        echo $banners->fields["img"]; ?>" class="back-imgboot"></a>
      <?php } ?>
    </div>
  </div>
</section>
<div class="clearfix"></div>