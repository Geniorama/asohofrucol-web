<?php 
$banners = $db->Execute("SELECT * FROM bannersHome WHERE seccion=7");   
$rssql = $db->Execute("SELECT * FROM contenidos WHERE seccion=7");
$videofaltante=$db->Execute("SELECT * FROM contenidos WHERE id=106");
 $archivosgenerales=$db->Execute("SELECT * FROM archivosGenerales WHERE seccion=7");
?>
<!-- recaudo -->
<section class="bloq-sup" >
  <div class="b-height30"></div>
  <div class="box-titulo">
    <div class="container">
      <div class="b-width85 box-center">
        <div class="row ttGrand">
          <div class="col-sm-6">
            <div class="row">
              <div class="col-4 col-md-4 align-self-center rectborder" >
                <img src="<?php echo $rssql->fields["img"]; ?>" class="img-fluid"> 
              </div>
              <div class="col-8 col-md-8 align-self-center">
                <h2 class="txt-naranja"><?php echo $rssql->fields["titulo"]; ?></h2>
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
  <img src="<?php echo $banners->fields["img"]; ?>" class="d-none d-md-block w-100">
  <img src="<?php echo $banners->fields["img"]; ?>" class="d-md-none w-100">
</section>
<!-- menu -->
<section class="menuInt">
  <div class="container-fluid sinespa">
    <div class="row">
      <div class="col-6 col-sm sinespa">
        <a class="boxmenuqs boxmenuqs-short naranja item1 activeMenuItem" href="#leyes">
          Leyes y Decretos de Recaudo
        </a>
      </div>
      <div class="col-6 col-sm sinespa">
        <a class="boxmenuqs naranja item2" href="#certificado">
          Certificado de traslado
        </a>
      </div>
      <div class="col-6 col-sm sinespa">
        <a class="boxmenuqs naranja item3" href="#pazysalvo">
          Pasos para paz y salvo
        </a>
      </div>
      <div class="col-6 col-sm sinespa">
        <a class="boxmenuqs naranja item4" href="#gestores">
          Información gestores de recaudo
        </a>
      </div>
    </div>
    <div class="row">
      <div class="col-6 col-sm sinespa">
        <a class="boxmenuqs naranja item5" href="#sujetos">
          Lista de productos sujetos a recaudo
        </a>
      </div>
      <div class="col-6 col-sm sinespa">
        <a class="boxmenuqs naranja item6" href="#instructivos">
          Instructivos y videos
        </a>
      </div>
      <div class="col-6 col-sm sinespa">
        <a class="boxmenuqs naranja item7" href="#preguntas">
          Preguntas frecuentes
        </a>
      </div>
      <div class="col-6 col-sm sinespa">
        <a class="boxmenuqs naranja item8" href="#pasarela">
          Pasarela de pagos
        </a>
      </div>
    </div>
  </div><!-- fin container =======-->
</section>
<!-- titulo : Leyes y Decretos -->
<section class="titulos">
  <a id="leyes"></a>
  <div class="b-height60"></div>
  <div class="container">
    <div class="b-width80 box-center">
      <!-- titulo -->
      <div class="intitulo middle">
        <img src="assets/img/recaudo/titulo01.png" class="img-fluid"> 
        <div class="texto">
          <h2 class="txt-naranja"><?php  $rssql->MoveNext(); echo $rssql->fields["titulo"]; ?></h2>
        </div>                 
      </div>      
    </div><!-- 80% =======-->
  </div><!-- fin container =======-->
  <div class="b-height60"></div>
</section>
<!-- Leyes y Decretos --->
<section class="cont-int">
  <div class="container">
    <div class="b-width80 box-center">
      <div class="row align-items-center">
        <div class="col-12 col-sm-6" >          
          <div class="subtInt">
            <h2><?php  echo $rssql->fields["subtitulo"]; ?></h2>
            <div class="b-height10"></div>
            <span class="lineInt bg-naranja"></span>                    
          </div>
        </div>
        <div class="col-12 col-sm-6" >          
          <div class="subtInt">
            <p class="textparrafo">
              <?php echo $rssql->fields["texto1"]; ?>
            </p>
            <div class="b-height10"></div>                
          </div>
        </div>
      </div>
      <div class="b-height10"></div>
      <!-- colapsables -->
      <div>
        <div class="c-coll collTnt collTnt-naranja2 bordertop">
          <div class="row sinespa">
            <div class="col-2 col-sm-1 align-self-center sinespa">
              <img src="assets/img/recaudo/flechita_naranja.png" class="img-fluid">
              <span>1</span>
            </div>
            <div class="col-8 col-sm-10 align-self-center sinespa">
              <p><strong>Ley 101 de 1993 - Ley General de Desarrollo Agropecuario y Pesquero</strong></p>
            </div>
            <div class="col-2 col-sm-1 align-self-center sinespa">
              <div class="btn-circulo btn-circulo-naranja">
                <a href="#">
                  <i class="icon i-arrow-short-right"></i>
                </a>
              </div>
            </div>
          </div>
        </div>
        <div class="c-coll collTnt collTnt-naranja2">
          <div class="row sinespa">
            <div class="col-2 col-sm-1 align-self-center sinespa">
              <img src="assets/img/recaudo/flechita_naranja.png" class="img-fluid">
              <span>2</span>
            </div>
            <div class="col-8 col-sm-10 align-self-center sinespa">
              <p><strong>Ley 118 de 1994 - Creación del Fondo Nacional de Fomento Hortifrutícola</strong></p>
            </div>
            <div class="col-2 col-sm-1 align-self-center sinespa">
              <div class="btn-circulo btn-circulo-naranja">
                <a href="#">
                  <i class="icon i-arrow-short-right"></i>
                </a>
              </div>
            </div>
          </div>
        </div>
        <div class="c-coll collTnt collTnt-naranja2">
          <div class="row sinespa">
            <div class="col-2 col-sm-1 align-self-center sinespa">
              <img src="assets/img/recaudo/flechita_naranja.png" class="img-fluid">
              <span>3</span>
            </div>
            <div class="col-8 col-sm-10 align-self-center sinespa">
              <p><strong>Ley 726 de 2001 - Por medio de la cual se modifican algunos artículos de la Ley 118 de 1994</strong></p>
            </div>
            <div class="col-2 col-sm-1 align-self-center sinespa">
              <div class="btn-circulo btn-circulo-naranja">
                <a href="#">
                  <i class="icon i-arrow-short-right"></i>
                </a>
              </div>
            </div>
          </div>
        </div>
        <!-- -->
        <div class="d-flex align-items-center">
          <p class="txt-naranja mb-0"><strong>Ver más informes</strong></p>
          <div class="btn-circulo-solido btn-circulo-solido-naranja">
            <button role="button">
              <i class="icon i-ver-mas"></i>
            </button>
          </div>  
        </div>
      </div>
      <!-- video -->
      <div class="b-height30"></div>
      <div class="box-videoInt">
       <?php  $rssql->MoveNext(); echo $rssql->fields["texto1"]; ?>
      </div>
    </div><!-- 80% =======-->
  </div><!-- fin container =======-->
  <div class="b-height60"></div>
</section>
<!-- Certificado de traslado -->
<section>
  <a id="certificado"></a>
  <div class="container">
    <div class="b-width80 box-center">
      <div class="row align-items-center">
        <div class="col-12 col-sm-6">
          <div class="intitulo middle">
            <img src="assets/img/recaudo/titulo02.png" class="img-fluid"> 
            <div class="texto">
              <h2 class="txt-naranja">Certificado de traslado</h2>
            </div>            
          </div>
        </div>
      </div>
      <div class="b-height30"></div>
      <!-- colapsables -->
      <div>
        <div class="c-coll collTnt collTnt-naranja2 bordertop">
          <div class="row align-items-center sinespa">
            <div class="col-2 col-sm-1 align-self-center sinespa pl-4 pb-3">
              <img src="assets/img/recaudo/bullet.png" class="img-fluid">
            </div>
            <div class="col-8 col-sm-10 align-self-center sinespa">
              <p><strong><?php echo $archivosgenerales->fields["nombre"];  ?> </strong></p>
            </div>
            <div class="col-2 col-sm-1 align-self-center sinespa">
              <div class="btn-circulo btn-circulo-naranja">
                  <a target="_blank" href="<?php echo $archivosgenerales->fields["archivo"]; ?>">
                  <i class="icon i-arrow-short-down"></i>
                </a>
              </div>
            </div>
          </div>
        </div>
        <div class="c-coll collTnt collTnt-naranja2">
          <div class="row align-items-center sinespa">
            <div class="col-2 col-sm-1 align-self-center sinespa pl-4 pb-3">
              <img src="assets/img/recaudo/bullet.png" class="img-fluid">
            </div>
            <div class="col-8 col-sm-10 align-self-center sinespa">
              <p><strong><?php $archivosgenerales->MoveNext(); echo $archivosgenerales->fields["nombre"]; ?></strong></p>
            </div>
            <div class="col-2 col-sm-1 align-self-center sinespa">
              <div class="btn-circulo btn-circulo-naranja">
               <a target="_blank" href="<?php  echo $archivosgenerales->fields["archivo"]; ?>">
                  <i class="icon i-arrow-short-down"></i>
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="b-height60"></div>
</section>
<!-- Pasos para paz y salvo -->
<section class="cont-int">
  <a id="pazysalvo"></a>
  <div class="b-height60"></div>
  <div class="container">
    <div class="b-width80 box-center">
      <div class="row">
        <div class="col-sm-7">
          <div class="intitulo middle">
            <img src="assets/img/recaudo/titulo03.png" class="img-fluid"> 
            <h2 class="txt-naranja"><?php $rssql->MoveNext(); echo $rssql->fields["titulo"]; ?></h2>
          </div>
          <!-- contenido ingles / español ===-->
          <div class="b-height15"></div>
          <div class="subtInt">
            <h2><?php echo $rssql->fields["subtitulo"]; ?></h2>
            <div class="b-height10"></div>
            <span class="lineInt bg-naranja"></span>                    
          </div>
        </div>
        <div class="col-sm-5 sinmgMobil">
          <div class="imgprograma-comercio" style="position: relative;">
            <div class="b-width90 box-center">
              <img src="<?php echo $rssql->fields["img"]; ?>" class="img-fluid imgfull">
            </div>
          </div>
        </div>
      </div>
      <!-- -->
      <div class="row">
        <div class="col-12 col-sm-7">
          <div class="b-height10"></div>
   <?php echo $rssql->fields["texto1"]; ?>
        </div>
        <div class="col-12 col-sm-5">
 <?php echo $rssql->fields["texto2"]; ?> 
        </div>
      </div>  
      <div class="b-height60"></div>
    </div><!-- 80% =======-->
  </div><!-- fin container =======-->
</section>
<!-- bloque recaudo -->
<section>
  <div class="row">
    <div class="col-sm-4 inthj sinespa imgBackrecaudo" style="background-image: url(<?php $banners->MoveNext(); echo $banners->fields["img"]; ?>) !important;">
    </div>
    <div class="col-sm-8 inthj bg-amarillo">
      <div class="b-height15"></div>
      <div class="b-width75 box-center">
        <div class="b-height30"></div>
        <div class="text-center b-width80 mb-4">
          <img src="<?php $rssql->MoveNext(); echo $rssql->fields["img"]; ?>" class="img-fluid">
        </div>
<?php  echo $rssql->fields["texto1"]; ?>
        <div class="b-height30"></div>
      </div>
    </div>
  </div>
  <div class="b-height60"></div>
</section>
<!-- gestores -->
<section class="titulos">
  <a id="gestores"></a>
  <div class="container">
    <div class="b-width80 box-center">
      <!-- titulo -->
      <div class="intitulo middle">
        <img src="assets/img/recaudo/titulo04.png" class="img-fluid"> 
        <div class="texto">
          <h2 class="txt-naranja">Información gestores <br>de recaudo</h2>
        </div>
        <div class="b-height10"></div>
      </div> 
      <!-- colapsables -->
      <div>
        <div class="c-coll collTnt collTnt-naranja bordertop">
          <div class="row align-items-center sinespa">
            <div class="col-10 col-sm-11 align-self-center sinespa">
              <img src="assets/img/recaudo/flechita_naranja.png" class="img-fluid">
              <span class="txt-naranja">Antioquia</span>
            </div>
            <div class="col-2 col-sm-1 align-self-center sinespa">
              <div class="d-flex align-items-center">
                <div class="btn-circulo btn-circulo-masmenos btn-circulo-naranja" >
                  <button role="button" class="btn-coll" data-targetcoll="botonplus1"></button>
                </div>
              </div>
            </div>
          </div>
          <div id="botonplus1" class="contenido mostrarInt" style="visibility: visible;">
            <div class="b-height15"></div>
            <div class="c-tabla c-tabla2 table-responsive-sm">
              <table>
                <tbody>
                  <tr>
                    <td class="">
                      <div class=""> 
                        <h5 class="txt-negro"><strong>Daniela Rey Vásquez</strong></h5>
                        <p><b class="txt-naranja">Cargo: </b>Abogada Gestora De Recaudo</p>
                      </div>
                    </td>
                    <td class="">
                      <p class="mt-4"><b class="txt-naranja">Correo electrónico: </b>gestor3@asohofrucol.com.co </p>
                    </td>
                    <td>
                      <p class="mt-4"><b class="txt-naranja">Teléfono: </b>310 559 7482</p>
                    </td>
                  </tr>
                  <tr class="b-none"> 
                    <td class="">
                      <div class=""> 
                        <h5 class="txt-negro"><strong>Aura Carolina Perea Coneo </strong></h5>
                        <p><b class="txt-naranja">Cargo: </b>Contadora Gestor De Recaudo</p>
                      </div>
                    </td>
                    <td class="">
                      <p class="mt-4"><b class="txt-naranja">Correo electrónico: </b>gestor16@asohofrucol.com.co</p>
                    </td>
                    <td>
                      <p class="mt-4"><b class="txt-naranja">Teléfono: </b>310 764 9134</p>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
        <div class="c-coll collTnt collTnt-naranja">
          <div class="row align-items-center sinespa">
            <div class="col-10 col-sm-11 align-self-center sinespa">
              <img src="assets/img/recaudo/flechita_naranja.png" class="img-fluid">
              <span class="txt-naranja">Bogotá - Boyacá y Llanos Orientales</span>
            </div>
            <div class="col-2 col-sm-1 align-self-center sinespa">
              <div class="d-flex align-items-center">
                <div class="btn-circulo btn-circulo-masmenos btn-circulo-naranja" >
                  <button role="button" class="btn-coll" data-targetcoll="botonplus2"></button>
                </div>
              </div>
            </div>
          </div>
          <div id="botonplus2" class="contenido mostrarInt" style="visibility: visible;">
            <div class="b-height15"></div>
            <div class="c-tabla c-tabla2 table-responsive-sm">
              <table>
                <tbody>
                  <tr>
                    <td class="">
                      <div class=""> 
                        <h5 class="txt-negro"><strong>Daniela Rey Vásquez</strong></h5>
                        <p><b class="txt-naranja">Cargo: </b>Abogada Gestora De Recaudo</p>
                      </div>
                    </td>
                    <td class="">
                      <p class="mt-4"><b class="txt-naranja">Correo electrónico: </b>gestor3@asohofrucol.com.co </p>
                    </td>
                    <td>
                      <p class="mt-4"><b class="txt-naranja">Teléfono: </b>310 559 7482</p>
                    </td>
                  </tr>
                  <tr class="b-none"> 
                    <td class="">
                      <div class=""> 
                        <h5 class="txt-negro"><strong>Aura Carolina Perea Coneo </strong></h5>
                        <p><b class="txt-naranja">Cargo: </b>Contadora Gestor De Recaudo</p>
                      </div>
                    </td>
                    <td class="">
                      <p class="mt-4"><b class="txt-naranja">Correo electrónico: </b>gestor16@asohofrucol.com.co</p>
                    </td>
                    <td>
                      <p class="mt-4"><b class="txt-naranja">Teléfono: </b>310 764 9134</p>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
        <div class="c-coll collTnt collTnt-naranja">
          <div class="row align-items-center sinespa">
            <div class="col-10 col-sm-11 align-self-center sinespa">
              <img src="assets/img/recaudo/flechita_naranja.png" class="img-fluid">
              <span class="txt-naranja">Bogotá - Huila - Tolima - Caquetá</span>
            </div>
            <div class="col-2 col-sm-1 align-self-center sinespa">
              <div class="d-flex align-items-center">
                <div class="btn-circulo btn-circulo-masmenos btn-circulo-naranja" >
                  <button role="button" class="btn-coll" data-targetcoll="botonplus3"></button>
                </div>
              </div>
            </div>
          </div>
          <div id="botonplus3" class="contenido mostrarInt" style="visibility: visible;">
            <div class="b-height15"></div>
            <div class="c-tabla c-tabla2 table-responsive-sm">
              <table>
                <tbody>
                  <tr>
                    <td class="">
                      <div class=""> 
                        <h5 class="txt-negro"><strong>Daniela Rey Vásquez</strong></h5>
                        <p><b class="txt-naranja">Cargo: </b>Abogada Gestora De Recaudo</p>
                      </div>
                    </td>
                    <td class="">
                      <p class="mt-4"><b class="txt-naranja">Correo electrónico: </b>gestor3@asohofrucol.com.co </p>
                    </td>
                    <td>
                      <p class="mt-4"><b class="txt-naranja">Teléfono: </b>310 559 7482</p>
                    </td>
                  </tr>
                  <tr class="b-none"> 
                    <td class="">
                      <div class=""> 
                        <h5 class="txt-negro"><strong>Aura Carolina Perea Coneo </strong></h5>
                        <p><b class="txt-naranja">Cargo: </b>Contadora Gestor De Recaudo</p>
                      </div>
                    </td>
                    <td class="">
                      <p class="mt-4"><b class="txt-naranja">Correo electrónico: </b>gestor16@asohofrucol.com.co</p>
                    </td>
                    <td>
                      <p class="mt-4"><b class="txt-naranja">Teléfono: </b>310 764 9134</p>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div> 
      <!-- -->
      <div class="d-flex align-items-center mt-3">
        <p class="txt-naranja mb-0"><strong>Ver más informes</strong></p>
        <div class="btn-circulo-solido btn-circulo-solido-naranja">
          <button role="button">
            <i class="icon i-ver-mas"></i>
          </button>
        </div>  
      </div>
    </div><!-- 80% =======-->
  </div><!-- fin container =======-->
  <div class="b-height60"></div>
</section>
<!-- productos -->
<section class="cont-int">
  <a id="sujetos"></a>
  <div class="container">
    <div class="b-width80 box-center">
      <div class="row">
        <div class="col-sm-7">
          <div class="intitulo middle">
            <img src="assets/img/recaudo/titulo03.png" class="img-fluid"> 
            <h2 class="txt-naranja"><?php $rssql->MoveNext(); echo $rssql->fields["titulo"]; ?></h2>
          </div>
          <!-- contenido ingles / español ===-->
          <div class="b-height15"></div>
          <div class="subtInt">
            <h2><?php  echo $rssql->fields["subtitulo"]; ?></h2>
            <span class="lineInt bg-naranja"></span>  
            <div class="b-height10"></div>     
              <?php  echo $rssql->fields["texto1"]; ?>   
          </div>
        </div>
        <div class="col-sm-5 sinmgMobil">
          <div class="imgprograma-comercio" style="position: relative;">
            <div class="b-width90 box-center">
              <!-- imagen -->
              <div class="c-image d-flex justify-content-center align-items-center h-100">
                <img src=" <?php  echo $rssql->fields["img"]; ?>   " class="img-fluid">  
                <img src="assets/img/recaudo/decoration01.png" class="img-fluid decoration decoration-bottom-right">                 
              </div>
            </div>
          </div>
        </div>
      </div> 
      <div class="b-height45"></div>
      <div class="row">        
        <div class="col-12 col-md-6">
          <div class="c-tabla c-tabla3 table-responsive-sm">
            <table>
              <tbody>
                <tr>
                  <td class="">
                    <div class=""> 
                      <img src="assets/img/recaudo/flechita_naranja.png" class="img-fluid mr-3">
                      <strong class="h3 txt-naranja">Frutas</strong>
                    </div>
                  </td>
                </tr>
                <tr> 
                  <td class="">
                    <ul class="c-list-frutas"> 
                      <li class="d-flex align-items-center">
                        <img src="assets/img/recaudo/icon_agraz.svg" class="img-fluid">
                        <p><span class="txt-naranja">Agraz /</span> Agraz</p>
                      </li>
                      <li class="d-flex align-items-center">
                        <img src="assets/img/recaudo/icon_aguacate.svg" class="img-fluid">
                        <p><span class="txt-naranja">Aguacate /</span> Avocado</p>
                      </li>
                      <li class="d-flex align-items-center">
                        <img src="assets/img/recaudo/icon_anon.svg" class="img-fluid">
                        <p><span class="txt-naranja">Anón /</span> Anon</p>
                      </li>
                      <li class="d-flex align-items-center mb-0">
                        <img src="assets/img/recaudo/icon_arandano.svg" class="img-fluid">
                        <p><span class="txt-naranja">Arándano /</span> Blueberry</p>
                      </li>
                    </ul>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
        <div class="col-12 col-md-6">
          <div class="c-tabla c-tabla3 table-responsive-sm">
            <table>
              <tbody>
                <tr>
                  <td class="">
                    <div class=""> 
                      <img src="assets/img/recaudo/flechita_naranja.png" class="img-fluid mr-3">
                      <strong class="h3 txt-naranja">Hortalizas</strong>
                    </div>
                  </td>
                </tr>
                <tr> 
                  <td class="">
                    <ul class="c-list-frutas"> 
                      <li class="d-flex align-items-center">
                        <img src="assets/img/recaudo/icon_acelga.svg" class="img-fluid">
                        <p><span class="txt-naranja">Acelga /</span> Chard</p>
                      </li>
                      <li class="d-flex align-items-center">
                        <img src="assets/img/recaudo/icon_ahuyama.svg" class="img-fluid">
                        <p><span class="txt-naranja">Ahuyama - Zapallo  /</span> Ahuyama</p>
                      </li>
                      <li class="d-flex align-items-center">
                        <img src="assets/img/recaudo/icon_aji.svg" class="img-fluid">
                        <p><span class="txt-naranja">Ají /</span> Chili pepper</p>
                      </li>
                      <li class="d-flex align-items-center mb-0">
                        <img src="assets/img/recaudo/icon_ajo.svg" class="img-fluid">
                        <p><span class="txt-naranja">Ajo /</span> Garlic</p>
                      </li>
                    </ul>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
      <div class="b-height15"></div>
      <div class="text-center">
        <div class="c-btnagrandar d-flex align-items-center justify-content-center">
          <p class="txt-naranja">Ver</p>
          <div class="btn-circulo btn-circulo-masmenos btn-circulo-naranja">
            <button class="verMasMenos" role="button"></button>
          </div>  
        </div>
      </div>        
      <div class="b-height60"></div>
    </div><!-- 80% =======-->
  </div><!-- fin container =======-->
</section>
<!-- comunicados -->
<section class="cont-int">
  <div class="container">
    <div class="b-width80 box-center">
      <div class="row align-items-center">
        <div class="col-12 col-sm-6">          
          <div class="subtInt">
            <h2>Comunicados</h2>
            <span class="lineInt bg-naranja"></span>                    
          </div>
        </div>
      </div>
      <div class="b-height10"></div>
      <!-- colapsables -->
      <div>
        <div class="c-coll collTnt collTnt-naranja2 bordertop">
          <div class="row sinespa">
            <div class="col-4 col-sm-2 align-self-center sinespa">
              <img src="assets/img/recaudo/flechita_naranja.png" class="img-fluid">
              <img src="assets/img/recaudo/comunicado.png" class="img-fluid">
            </div>
            <div class="col-6 col-sm-9 align-self-center sinespa">
              <h4><strong class="txt-naranja">Comunicado 002 De 2020 Exclusión de listado</strong></h4>
            </div>
            <div class="col-2 col-sm-1 align-self-center sinespa">
              <div class="btn-circulo btn-circulo-naranja">
                <a href="#">
                  <i class="icon i-arrow-short-down"></i>
                </a>
              </div>
            </div>
          </div>
        </div>
        <div class="c-coll collTnt collTnt-naranja2">
          <div class="row sinespa">
            <div class="col-4 col-sm-2 align-self-center sinespa">
              <img src="assets/img/recaudo/flechita_naranja.png" class="img-fluid">
              <img src="assets/img/recaudo/comunicado.png" class="img-fluid">
            </div>
            <div class="col-6 col-sm-9 align-self-center sinespa">
              <h4><strong class="txt-naranja">Comunicado 001 De 2020 Actualización de listado</strong></h4>
            </div>
            <div class="col-2 col-sm-1 align-self-center sinespa">
              <div class="btn-circulo btn-circulo-naranja">
                <a href="#">
                  <i class="icon i-arrow-short-down"></i>
                </a>
              </div>
            </div>
          </div>
        </div>
        <div class="d-flex align-items-center">
          <p class="txt-naranja mb-0"><strong>Ver más informes</strong></p>
          <div class="btn-circulo-solido btn-circulo-solido-naranja">
            <button role="button">
              <i class="icon i-ver-mas"></i>
            </button>
          </div>  
        </div>
      </div>
    </div><!-- 80% =======-->
  </div><!-- fin container =======-->
  <div class="b-height60"></div>
</section>
<!-- Instructivos y videos -->
<section class="titulos">
  <a id="instructivos"></a>
  <div class="container">
    <div class="b-width80 box-center">
      <!-- titulo -->
      <div class="intitulo middle">
        <img src="assets/img/recaudo/titulo05.png" class="img-fluid"> 
        <div class="texto">
          <h2 class="txt-naranja mt-md-4">Instructivos y videos</h2>
        </div>
      </div> 
      <div class="b-height30"></div>      
      <!-- consignación Cuota -->
      <div>
        <div class="row align-items-center">
          <div class="col-12 col-sm-8">          
            <div class="subtInt">
              <h2>Instructivo para consignación Cuota de Fomento Hortifrutícola</h2>
              <span class="lineInt bg-naranja"></span>                    
            </div>
          </div>
        </div>
        <div class="b-height10"></div>
        <!-- collapse -->
        <div class="c-coll collTnt collTnt-naranja2 bordertop">
          <div class="row sinespa">
            <div class="col-4 col-sm-2 align-self-center sinespa">
              <img src="assets/img/recaudo/flechita_naranja.png" class="img-fluid">
              <img src="<?php $archivosgenerales->MoveNext(); echo $archivosgenerales->fields["img"]; ?>" class="img-fluid">
            </div>
            <div class="col-6 col-sm-9 align-self-center sinespa">
              <h4><strong class="txt-naranja"><?php echo $archivosgenerales->fields["nombre"]; ?></strong></h4>
            </div>
            <div class="col-2 col-sm-1 align-self-center sinespa">
              <div class="btn-circulo btn-circulo-naranja">
                 <a target="_blank" href="<?php echo $archivosgenerales->fields["archivo"]; ?>">
                  <i class="icon i-arrow-short-down"></i>
                </a>
              </div>
            </div>
          </div>
        </div>
        <div class="c-coll collTnt b-none collTnt-naranja2">
          <div class="row sinespa">
            <div class="col-4 col-sm-2 align-self-center sinespa">
              <img src="assets/img/recaudo/flechita_naranja.png" class="img-fluid">
              <img src="<?php echo $videofaltante->fields["img"]; ?>" class="img-fluid">
            </div>
            <div class="col-6 col-sm-9 align-self-center sinespa">
              <h4><strong class="txt-naranja"><?php echo $videofaltante->fields["titulo"]; ?></strong></h4>
            </div>
            <div class="col-2 col-sm-1 align-self-center sinespa">
              <div class="btn-circulo btn-circulo-naranja">
                <a href="#">
                  <i class="icon i-arrow-short-down"></i>
                </a>
              </div>
            </div>
            <div class="col-12">
              <div class="b-height10"></div>
              <div class="box-videoInt">
              <?php echo $videofaltante->fields["texto1"]; ?>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="b-height30"></div>
      <!-- información Cuota -->
      <div>
        <div class="row align-items-center">
          <div class="col-12 col-sm-8">          
            <div class="subtInt">
              <h2>Instructivo para reporte de información Cuota de Fomento Hortifrutícola</h2>
              <span class="lineInt bg-naranja"></span>                    
            </div>
          </div>
        </div>
        <div class="b-height10"></div>
        <!-- collapse -->
        <div class="c-coll collTnt collTnt-naranja2 bordertop">
          <div class="row sinespa">
            <div class="col-4 col-sm-2 align-self-center sinespa">
              <img src="assets/img/recaudo/flechita_naranja.png" class="img-fluid">
              <img src="assets/img/recaudo/instructivo.png" class="img-fluid">
            </div>
            <div class="col-6 col-sm-9 align-self-center sinespa">
              <h4><strong class="txt-naranja"><?php $archivosgenerales->MoveNext(); echo $archivosgenerales->fields["nombre"]; ?></strong></h4>
            </div>
            <div class="col-2 col-sm-1 align-self-center sinespa">
              <div class="btn-circulo btn-circulo-naranja">
                 <a target="_blank" href="<?php echo $archivosgenerales->fields["archivo"]; ?>">
                  <i class="icon i-arrow-short-down"></i>
                </a>
              </div>
            </div>
          </div>
        </div>
        <div class="c-coll collTnt b-none collTnt-naranja2">
          <div class="row sinespa">
            <div class="col-4 col-sm-2 align-self-center sinespa">
              <img src="assets/img/recaudo/flechita_naranja.png" class="img-fluid">
              <img src="<?php $rssql->MoveNext();  echo $rssql->fields["img"]; ?>" class="img-fluid">
            </div>
            <div class="col-6 col-sm-9 align-self-center sinespa">
              <h4><strong class="txt-naranja"><?php echo $rssql->fields["titulo"]; ?> </strong></h4>
            </div>
            <div class="col-2 col-sm-1 align-self-center sinespa">
              <div class="btn-circulo btn-circulo-naranja">
                <a href="#">
                  <i class="icon i-arrow-short-down"></i>
                </a>
              </div>
            </div>
            <div class="col-12">
              <div class="b-height10"></div>
              <div class="box-videoInt">
              <?php echo $rssql->fields["texto1"]; ?>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div><!-- 80% =======-->
  </div><!-- fin container =======-->
  <div class="b-height60"></div>
</section>
<!-- imagen -->
<section>
  <div class="container-fluid sinespa">
    <div class="c-image-full">
      <img src="<?php $banners->MoveNext();  echo $banners->fields["img"]; ?>" >
    </div>
  </div>
</section>
<!-- preguntas frecuentes -->
<section >
  <a id="preguntas"></a>
  <div class="b-height60"></div>  
  <div class="container">
    <div class="b-width80 box-center">
      <div class="intitulo middle">
        <img src="assets/img/recaudo/titulo06.png" class="img-fluid"> 
        <div class="texto pt-md-3">          
          <!-- -->
          <div class="row">
            <div class="col-sm-8">
              <h2 class="txt-naranja">Preguntas frecuentes</h2>
            </div>
          </div>
        </div>
      </div>
      <div class="b-height30"></div>
      <!-- colapsables -->
      <div>
        <div class="c-coll collTnt collTnt-naranja bordertop">
          <div class="row align-items-center sinespa">
            <div class="col-12 col-sm-6 align-self-center sinespa">
              <img src="assets/img/recaudo/bullet.png" class="img-fluid">
              <span class="h5 txt-negro">¿Qué es Asohofrucol?</span>
            </div>
            <div class="col-10 col-sm-5 align-self-center sinespa">
              <span class="h5 txt-negro txt-light c-line-left">What is Asohofrucol?</span>
            </div>
            <div class="col-2 col-sm-1 align-self-center sinespa">
              <div class="d-flex align-items-center">
                <div class="btn-circulo btn-circulo-masmenos btn-circulo-naranja">
                  <button role="button" class="btn-coll" data-targetcoll="botonpf1"></button>
                </div>
              </div>
            </div>
          </div>
          <div id="botonpf1" class="contenido mostrarInt" style="visibility: visible;">
            <div class="b-height15"></div>
            <p>
              Lorem ipsum dolor sit amet, consectetur adipiscing elit. Maecenas sagittis, urna interdum dictum molestie, augue mauris vestibulum nunc, eget efficitur purus ante ut est. Curabitur aliquet ornare lacinia. Vestibulum in elementum eros. Nullam id imperdiet arcu. Fusce nisl mi, ultrices a scelerisque ut, volutpat non eros. Maecenas semper libero eros, non consectetur ligula tristique id. Mauris vitae diam sollicitudin felis ornare elementum vel ut augue. Pellentesque non ligula ac orci faucibus tristique. Cras at iaculis ex, et congue erat.
            </p>
          </div>
        </div>
        <div class="c-coll collTnt collTnt-naranja">
          <div class="row align-items-center sinespa">
            <div class="col-12 col-sm-6 align-self-center sinespa">
              <img src="assets/img/recaudo/bullet.png" class="img-fluid">
              <span class="h5 txt-negro">¿Qué es el Fondo de Fomento Hortifrutícola? </span>
            </div>
            <div class="col-10 col-sm-5 align-self-center sinespa">
              <span class="h5 txt-negro txt-light c-line-left">What is the Fondo de Fomento Hortifrutícola?</span>
            </div>
            <div class="col-2 col-sm-1 align-self-center sinespa">
              <div class="d-flex align-items-center">
                <div class="btn-circulo btn-circulo-masmenos btn-circulo-naranja">
                  <button role="button" class="btn-coll" data-targetcoll="botonpf2"></button>
                </div>
              </div>
            </div>
          </div>
          <div id="botonpf2" class="contenido mostrarInt" style="visibility: visible;">
            <div class="b-height15"></div>
            <p>
              Lorem ipsum dolor sit amet, consectetur adipiscing elit. Maecenas sagittis, urna interdum dictum molestie, augue mauris vestibulum nunc, eget efficitur purus ante ut est. Curabitur aliquet ornare lacinia. Vestibulum in elementum eros. Nullam id imperdiet arcu. Fusce nisl mi, ultrices a scelerisque ut, volutpat non eros. Maecenas semper libero eros, non consectetur ligula tristique id. Mauris vitae diam sollicitudin felis ornare elementum vel ut augue. Pellentesque non ligula ac orci faucibus tristique. Cras at iaculis ex, et congue erat.
            </p>
          </div>
        </div>
        <div class="c-coll collTnt collTnt-naranja">
          <div class="row align-items-center sinespa">
            <div class="col-12 col-sm-6 align-self-center sinespa">
              <img src="assets/img/recaudo/bullet.png" class="img-fluid">
              <span class="h5 txt-negro">¿Qué es la Cuota de Fomento Hortifrutícola?</span>
            </div>
            <div class="col-10 col-sm-5 align-self-center sinespa">
              <span class="h5 txt-negro txt-light c-line-left">What is the Cuota de Fomento Hortifrutícola?</span>
            </div>
            <div class="col-2 col-sm-1 align-self-center sinespa">
              <div class="d-flex align-items-center">
                <div class="btn-circulo btn-circulo-masmenos btn-circulo-naranja">
                  <button role="button" class="btn-coll" data-targetcoll="botonpf3"></button>
                </div>
              </div>
            </div>
          </div>
          <div id="botonpf3" class="contenido mostrarInt" style="visibility: visible;">
            <div class="b-height15"></div>
            <p>
              Lorem ipsum dolor sit amet, consectetur adipiscing elit. Maecenas sagittis, urna interdum dictum molestie, augue mauris vestibulum nunc, eget efficitur purus ante ut est. Curabitur aliquet ornare lacinia. Vestibulum in elementum eros. Nullam id imperdiet arcu. Fusce nisl mi, ultrices a scelerisque ut, volutpat non eros. Maecenas semper libero eros, non consectetur ligula tristique id. Mauris vitae diam sollicitudin felis ornare elementum vel ut augue. Pellentesque non ligula ac orci faucibus tristique. Cras at iaculis ex, et congue erat.
            </p>
          </div>
        </div>
        <div class="c-coll collTnt collTnt-naranja">
          <div class="row align-items-center sinespa">
            <div class="col-12 col-sm-6 align-self-center sinespa">
              <img src="assets/img/recaudo/bullet.png" class="img-fluid">
              <span class="h5 txt-negro">¿Cuándo se causa y recauda la contribución parafiscal Cuota de Fomento Hortifrutícola? </span>
            </div>
            <div class="col-10 col-sm-5 align-self-center sinespa">
              <span class="h5 txt-negro txt-light c-line-left">When is the parafiscal contribution Cuota de Fomento Hortifrutícola caused and collected?</span>
            </div>
            <div class="col-2 col-sm-1 align-self-center sinespa">
              <div class="d-flex align-items-center">
                <div class="btn-circulo btn-circulo-masmenos btn-circulo-naranja">
                  <button role="button" class="btn-coll" data-targetcoll="botonpf4"></button>
                </div>
              </div>
            </div>
          </div>
          <div id="botonpf4" class="contenido mostrarInt" style="visibility: visible;">
            <div class="b-height15"></div>
            <p>
              Lorem ipsum dolor sit amet, consectetur adipiscing elit. Maecenas sagittis, urna interdum dictum molestie, augue mauris vestibulum nunc, eget efficitur purus ante ut est. Curabitur aliquet ornare lacinia. Vestibulum in elementum eros. Nullam id imperdiet arcu. Fusce nisl mi, ultrices a scelerisque ut, volutpat non eros. Maecenas semper libero eros, non consectetur ligula tristique id. Mauris vitae diam sollicitudin felis ornare elementum vel ut augue. Pellentesque non ligula ac orci faucibus tristique. Cras at iaculis ex, et congue erat.
            </p>
          </div>
        </div>
      </div>
      <div class="b-height30"></div>
      <!-- colapsables -->
      <div>
        <h2 class="txt-naranja"><strong>Elementos de la cuota de fomento hortifrutícola</strong></h2>
        <div class="c-coll collTnt collTnt-naranja bordertop">
          <div class="row align-items-center sinespa">
            <div class="col-12 col-sm-6 align-self-center sinespa pr-5">
              <img src="assets/img/recaudo/bullet.png" class="img-fluid">
              <span class="h5 txt-negro">¿Quiénes son los  sujetos  obligados al pago de la Cuota de Fomento Hortifrutícola?</span>
            </div>
            <div class="col-10 col-sm-5 align-self-center sinespa">
              <span class="h5 txt-negro txt-light c-line-left">Who are the subjects obligated to pay the Cuota de Fomento Hortifrutícola?</span>
            </div>
            <div class="col-2 col-sm-1 align-self-center sinespa">
              <div class="d-flex align-items-center">
                <div class="btn-circulo btn-circulo-masmenos btn-circulo-naranja">
                  <button role="button" class="btn-coll" data-targetcoll="botonelement1"></button>
                </div>
              </div>
            </div>
          </div>
          <div id="botonelement1" class="contenido mostrarInt" style="visibility: visible;">
            <div class="b-height15"></div>
            <p>
              Lorem ipsum dolor sit amet, consectetur adipiscing elit. Maecenas sagittis, urna interdum dictum molestie, augue mauris vestibulum nunc, eget efficitur purus ante ut est. Curabitur aliquet ornare lacinia. Vestibulum in elementum eros. Nullam id imperdiet arcu. Fusce nisl mi, ultrices a scelerisque ut, volutpat non eros. Maecenas semper libero eros, non consectetur ligula tristique id. Mauris vitae diam sollicitudin felis ornare elementum vel ut augue. Pellentesque non ligula ac orci faucibus tristique. Cras at iaculis ex, et congue erat.
            </p>
          </div>
        </div>
        <div class="c-coll collTnt collTnt-naranja">
          <div class="row align-items-center sinespa">
            <div class="col-12 col-sm-6 align-self-center sinespa pr-5">
              <img src="assets/img/recaudo/bullet.png" class="img-fluid">
              <span class="h5 txt-negro">¿Quiénes son los sujetos obligados al recaudo de la Cuota de Fomento Hortifrutícola?</span>
            </div>
            <div class="col-10 col-sm-5 align-self-center sinespa">
              <span class="h5 txt-negro txt-light c-line-left">Who are the subjects obliged to collect the Cuota de Fomento Hortifrutícola?</span>
            </div>
            <div class="col-2 col-sm-1 align-self-center sinespa">
              <div class="d-flex align-items-center">
                <div class="btn-circulo btn-circulo-masmenos btn-circulo-naranja">
                  <button role="button" class="btn-coll" data-targetcoll="botonelement2"></button>
                </div>
              </div>
            </div>
          </div>
          <div id="botonelement2" class="contenido mostrarInt" style="visibility: visible;">
            <div class="b-height15"></div>
            <p>
              Lorem ipsum dolor sit amet, consectetur adipiscing elit. Maecenas sagittis, urna interdum dictum molestie, augue mauris vestibulum nunc, eget efficitur purus ante ut est. Curabitur aliquet ornare lacinia. Vestibulum in elementum eros. Nullam id imperdiet arcu. Fusce nisl mi, ultrices a scelerisque ut, volutpat non eros. Maecenas semper libero eros, non consectetur ligula tristique id. Mauris vitae diam sollicitudin felis ornare elementum vel ut augue. Pellentesque non ligula ac orci faucibus tristique. Cras at iaculis ex, et congue erat.
            </p>
          </div>
        </div>
        <div class="c-coll collTnt collTnt-naranja">
          <div class="row align-items-center sinespa">
            <div class="col-12 col-sm-6 align-self-center sinespa pr-5">
              <img src="assets/img/recaudo/bullet.png" class="img-fluid">
              <span class="h5 txt-negro">¿Cuándo y dónde se consignan los valores retenidos? </span>
            </div>
            <div class="col-10 col-sm-5 align-self-center sinespa">
              <span class="h5 txt-negro txt-light c-line-left">When and where are the held values?</span>
            </div>
            <div class="col-2 col-sm-1 align-self-center sinespa">
              <div class="d-flex align-items-center">
                <div class="btn-circulo btn-circulo-masmenos btn-circulo-naranja">
                  <button role="button" class="btn-coll" data-targetcoll="botonelement3"></button>
                </div>
              </div>
            </div>
          </div>
          <div id="botonelement3" class="contenido mostrarInt" style="visibility: visible;">
            <div class="b-height15"></div>
            <p>
              Lorem ipsum dolor sit amet, consectetur adipiscing elit. Maecenas sagittis, urna interdum dictum molestie, augue mauris vestibulum nunc, eget efficitur purus ante ut est. Curabitur aliquet ornare lacinia. Vestibulum in elementum eros. Nullam id imperdiet arcu. Fusce nisl mi, ultrices a scelerisque ut, volutpat non eros. Maecenas semper libero eros, non consectetur ligula tristique id. Mauris vitae diam sollicitudin felis ornare elementum vel ut augue. Pellentesque non ligula ac orci faucibus tristique. Cras at iaculis ex, et congue erat.
            </p>
          </div>
        </div>
        <div class="c-coll collTnt collTnt-naranja">
          <div class="row align-items-center sinespa">
            <div class="col-12 col-sm-6 align-self-center sinespa pr-5">
              <img src="assets/img/recaudo/bullet.png" class="img-fluid">
              <span class="h5 txt-negro">¿Cuáles son las obligaciones de los sujetos obligados al recaudo?</span>
            </div>
            <div class="col-10 col-sm-5 align-self-center sinespa">
              <span class="h5 txt-negro txt-light c-line-left">What are the obligations of the subjects obliged to collect?</span>
            </div>
            <div class="col-2 col-sm-1 align-self-center sinespa">
              <div class="d-flex align-items-center">
                <div class="btn-circulo btn-circulo-masmenos btn-circulo-naranja">
                  <button role="button" class="btn-coll" data-targetcoll="botonelement4"></button>
                </div>
              </div>
            </div>
          </div>
          <div id="botonelement4" class="contenido mostrarInt" style="visibility: visible;">
            <div class="b-height15"></div>
            <p>
              Lorem ipsum dolor sit amet, consectetur adipiscing elit. Maecenas sagittis, urna interdum dictum molestie, augue mauris vestibulum nunc, eget efficitur purus ante ut est. Curabitur aliquet ornare lacinia. Vestibulum in elementum eros. Nullam id imperdiet arcu. Fusce nisl mi, ultrices a scelerisque ut, volutpat non eros. Maecenas semper libero eros, non consectetur ligula tristique id. Mauris vitae diam sollicitudin felis ornare elementum vel ut augue. Pellentesque non ligula ac orci faucibus tristique. Cras at iaculis ex, et congue erat.
            </p>
          </div>
        </div>
        <div class="c-coll collTnt collTnt-naranja">
          <div class="row align-items-center sinespa">
            <div class="col-12 col-sm-6 align-self-center sinespa pr-5">
              <img src="assets/img/recaudo/bullet.png" class="img-fluid">
              <span class="h5 txt-negro">¿Cuál es el destino de los dineros recaudados y cuáles son los beneficios? </span>
            </div>
            <div class="col-10 col-sm-5 align-self-center sinespa">
              <span class="h5 txt-negro txt-light c-line-left">What is the destination of the money collected and what are the benefits?</span>
            </div>
            <div class="col-2 col-sm-1 align-self-center sinespa">
              <div class="d-flex align-items-center">
                <div class="btn-circulo btn-circulo-masmenos btn-circulo-naranja">
                  <button role="button" class="btn-coll" data-targetcoll="botonelement5"></button>
                </div>
              </div>
            </div>
          </div>
          <div id="botonelement5" class="contenido mostrarInt" style="visibility: visible;">
            <div class="b-height15"></div>
            <p>
              Lorem ipsum dolor sit amet, consectetur adipiscing elit. Maecenas sagittis, urna interdum dictum molestie, augue mauris vestibulum nunc, eget efficitur purus ante ut est. Curabitur aliquet ornare lacinia. Vestibulum in elementum eros. Nullam id imperdiet arcu. Fusce nisl mi, ultrices a scelerisque ut, volutpat non eros. Maecenas semper libero eros, non consectetur ligula tristique id. Mauris vitae diam sollicitudin felis ornare elementum vel ut augue. Pellentesque non ligula ac orci faucibus tristique. Cras at iaculis ex, et congue erat.
            </p>
          </div>
        </div>
      </div>
    </div><!-- 80% =======-->
  </div><!-- fin container =======-->
  <div class="b-height60"></div>
</section>
<!-- pasarela de pagos -->
<section>
  <a id="inversion"></a>
  <div class="container">
    <div class="b-width80 box-center">
      <div class="row align-items-center">
        <div class="col-sm-7">
          <div class="intitulo middle">
            <img src="assets/img/recaudo/titulo07.png" class="img-fluid">             
              <h2 class="txt-naranja"> <?php $rssql->MoveNext(); echo $rssql->fields["titulo"]; ?></h2>                       
          </div>
          <div class="prebox">
            <h4 class="txt-naranja"><strong> <?php echo $rssql->fields["subtitulo"]; ?></strong></h4>
            <!-- -->
            <div class="btn-arrow btn-arrow-right btn-arrow-naranja">
              <a href="#">
                <i class="icon i-arrow-large-right"></i>
              </a>
            </div>
          </div>
        </div>
        <div class="col-sm-5">
          <img src="<?php echo $rssql->fields["img"]; ?>" class="img-fluid"> 
        </div>
      </div>     
    </div>
  </div>
  <div class="b-height30"></div>
</section>
<!-- footer -->
<section>
  <div class="container-fluid sinespa">
    <div class="b-height15"></div>
    <div class="imgfoot">
      <div class="container">
        <div class="anc85">
          <div class="box-texto-foot">
            <div class="texto-t">
              <span><?php $rssql->MoveNext(); echo $rssql->fields["titulo"]; ?></span>
              <p><?php  echo $rssql->fields["subtitulo"]; ?></p>
            </div>
            <a href="#" class="boton2"> <img src="assets/img/Grupo 4616.png"></a>
          </div>
        </div>
      </div>
      <img src="<?php $banners->MoveNext(); echo $banners->fields["img"]; ?>"  class="back-imgboot">
    </div>
    </div>
</section>
<div class="clearfix"></div>