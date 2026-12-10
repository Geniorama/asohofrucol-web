
<?php 
$banners = $db->Execute("SELECT * FROM bannersHome WHERE seccion=5");   
$rssql = $db->Execute("SELECT * FROM contenidos WHERE seccion=5");

?>
<!-- fnfh -->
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
                <h2 class="col3"><?php echo $rssql->fields["titulo"]; ?></h2>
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
  <img src="assets/img/fnfh/banner_mb.jpg" class="d-md-none w-100">
</section>
<!-- menu -->
<section class="menuInt menuInt-nar">
  <div class="container-fluid sinespa">
    <div class="row">
      <div class="col-6 col-sm sinespa">
        <a class="boxmenuqs boxmenuqs-short nar item1 activeMenuItem" href="#quees">
          Qué es FNFH
        </a>
      </div>
      <div class="col-6 col-sm sinespa">
        <a class="boxmenuqs boxmenuqs-short nar item2" href="#marcolegal">
          Marco Legal
        </a>
      </div>
      <div class="col-6 col-sm sinespa">
        <a class="boxmenuqs nar item3" href="#juntadirectiva">
          Junta Directiva del Fondo Nacional
        </a>
      </div>
      <div class="col-6 col-sm sinespa">
        <a class="boxmenuqs nar item4" href="#porque">
          ¿Por qué Asohofrucol Administra el FNFH?
        </a>
      </div>
      <div class="col-6 col-sm sinespa">
        <a class="boxmenuqs nar item5 " href="#formatos">
          Formatos de solicitudes al FNFH
        </a>
      </div>
      <div class="col-6 col-sm sinespa">
        <a class="boxmenuqs boxmenuqs-short nar item6" href="#inversion">
          Inversión
        </a>
      </div>
      <div class="col-6 col-sm sinespa">
        <a class="boxmenuqs boxmenuqs-short nar item6" href="#estadisticas">
          Estadísticas del Sector
        </a>
      </div>
    </div>
  </div><!-- fin container =======-->
</section>
<!-- titulo -->
<section class="titulos">
  <a id="quees"></a>
  <div class="b-height60"></div>
  <div class="container">
    <div class="b-width80 box-center">
      <!-- titulo -->
      <div class="intitulo middle">
        <img src="assets/img/fnfh/tituIo01.png" class="img-fluid"> 
        <div class="texto">
          <h2 class="col3"><?php $rssql->MoveNext(); echo $rssql->fields["titulo"]; ?> </h2>
          <h3 class="mt-4"><?php echo $rssql->fields["subtitulo"]; ?></h3>
        </div>
        <div class="row">
          <div class="col-12 col-sm-6">
            <!-- que es el fondo -->
            <div>              
              <div class="b-height10"></div>
              <!-- boton ingles/español mostaza -->
              <ul class="c-idioma d-flex nav proycidioma esp" id="fnfh-tab" role="tablist">
                <li class="nav-item btn-circulo btn-circulo-idioma btn-circulo-idioma-mostaza" role="presentation">
                  <button role="button" class="inglesEspanol active" id="fnfh-01-esp-tab" data-toggle="pill" href="#fnfh-01-esp" aria-controls="fnfh-01-esp" aria-selected="true" data-targetidioma="esp">
                    <i class="icon i-esp"></i>
                  </button>
                </li>
                <li class="btn-circulo btn-circulo-idioma btn-circulo-idioma-mostaza" role="presentation">
                  <button role="button" class="inglesEspanol" id="fnfh-01-eng-tab" data-toggle="pill" href="#fnfh-01-eng" aria-controls="fnfh-01-eng" aria-selected="false" data-targetidioma="eng">
                    <i class="icon i-eng"></i>
                  </button>
                </li>
              </ul>
              <div class="b-height10"></div>
              <!-- texto ingles/español -->
              <div class="tab-content" id="fnfh-tabContent" style="border: 0;">
                <div class="tab-pane fade active show" id="fnfh-01-esp" role="tabpanel" aria-labelledby="fnfh-01-esp-tab">
                 <?php echo $rssql->fields["texto1"]; ?>
                     </div>
                <div class="tab-pane fade" id="fnfh-01-eng" role="tabpanel" aria-labelledby="fnfh-01-eng-tab">
                  <?php echo $rssql->fields["texto1en"]; ?>      </div>
              </div>
            </div>
            <div class="b-height30"></div>
            <!-- que es la cuota -->
            <div>
              <div class="subtInt">
                <h2 class="ml-0"> <?php $rssql->MoveNext(); echo $rssql->fields["titulo"]; ?></h2>
                <div class="b-height10"></div>
                <h3 class="pl-0"><?php echo $rssql->fields["subtitulo"]; ?></h3>
                <span class="lineInt naranja1"></span>
              </div>
              <div class="b-height10"></div>
              <!-- boton ingles/español mostaza -->
              <ul class="c-idioma d-flex nav proycidioma esp" id="fnfh-tab" role="tablist">
                <li class="nav-item btn-circulo btn-circulo-idioma btn-circulo-idioma-mostaza" role="presentation">
                  <button role="button" class="inglesEspanol active" id="fnfh-02-esp-tab" data-toggle="pill" href="#fnfh-02-esp" aria-controls="fnfh-02-esp" aria-selected="true" data-targetidioma="esp">
                    <i class="icon i-esp"></i>
                  </button>
                </li>
                <li class="btn-circulo btn-circulo-idioma btn-circulo-idioma-mostaza" role="presentation">
                  <button role="button" class="inglesEspanol" id="fnfh-02-eng-tab" data-toggle="pill" href="#fnfh-02-eng" aria-controls="fnfh-02-eng" aria-selected="false" data-targetidioma="eng">
                    <i class="icon i-eng"></i>
                  </button>
                </li>
              </ul>
              <div class="b-height10"></div>
              <!-- texto ingles/español -->
              <div class="tab-content" id="fnfh-tabContent" style="border: 0;">
                <div class="tab-pane fade active show" id="fnfh-02-esp" role="tabpanel" aria-labelledby="fnfh-02-esp-tab">
                 <?php echo $rssql->fields["texto1"]; ?>
                </div>
                <div class="tab-pane fade" id="fnfh-02-eng" role="tabpanel" aria-labelledby="fnfh-02-eng-tab">
               <?php echo $rssql->fields["texto1en"]; ?>
                </div>
              </div>
            </div>
          </div>
          <div class="col-12 col-sm-6">
            <!-- imagen -->
            <div class="c-image d-flex justify-content-center align-items-center h-100">
              <img src="<?php echo $rssql->fields["img"]; ?>" class="img-fluid">  
              <img src="assets/img/fnfh/decoration01.png" class="img-fluid decoration decoration-bottom">                 
            </div>
          </div>            
        </div>          
      </div>      
    </div><!-- 80% =======-->
  </div><!-- fin container =======-->
  <div class="b-height60"></div>
</section>
<!-- contribucion --->
<section class="cont-int">
  <div class="container">
    <div class="b-width80 box-center">
      <div class="row">
        <div class="col-sm-6" >          
          <div class="subtInt">
            <h2><?php $rssql->MoveNext(); echo $rssql->fields["titulo"]; ?></h2>
            <div class="b-height10"></div>
            <span class="lineInt naranja1"></span>                    
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-sm-6" >
          <div class="b-height10"></div>
     <?php echo $rssql->fields["texto1"]; ?>
        </div>
        <div class="col-sm-6">
          <div class="b-height10"></div>
      <?php echo $rssql->fields["texto2"]; ?>
        </div> 
      </div>
    </div><!-- 80% =======-->
  </div><!-- fin container =======-->
  <div class="b-height60"></div>
</section>
<!-- marco legal -->
<section>
  <a id="marcolegal"></a>
  <div class="container">
    <div class="b-width80 box-center">
      <div class="intitulo middle">
        <img src="assets/img/fnfh/titulo02.png" class="img-fluid"> 
        <div class="texto pt-md-3">          
          <!-- -->
          <div class="row">
            <div class="col-sm-6">
              <div class="b-height10"></div>
              <h2 class="col3"><?php $rssql->MoveNext(); echo $rssql->fields["titulo"]; ?></h2>
            </div>
            <div class="col-sm-6">
              <div class="b-height10"></div>
              <p class="textparrafo">
                <?php echo $rssql->fields["subtitulo"]; ?>
              </p>
            </div>
          </div>
        </div>
      </div>
      <div class="b-height30"></div>
      <!-- colapsables -->
      <div>
        <div class="c-coll collTnt collTnt-naranja bordertop">
          <div class="row align-items-center sinespa">
            <div class="col-2 col-sm-1 sinespa">              
              <img src="assets/img/fnfh/flechita_naranja.png" class="img-fluid mb-2">
              <span>1</span>
            </div>
            <div class="col-8 col-sm-10 sinespa">
              <p><strong>Capítulo 1.</strong> De los mecanismos de control interno</p>
            </div>
            <div class="col-2 col-sm-1 sinespa">
              <div class="btn-circulo btn-circulo-mostaza">
                <a target="_blank" href="assets/pdf/fnfh/marco-legal/capitulo-1_de-los-mecanismos-de-control-interno.pdf" download>
                  <i class="icon i-arrow-short-down"></i>
                </a>
              </div>
            </div>
          </div>
        </div>
        <div class="c-coll collTnt collTnt-naranja">
          <div class="row align-items-center sinespa">
            <div class="col-2 col-sm-1 sinespa">
              <img src="assets/img/fnfh/flechita_naranja.png" class="img-fluid mb-2">
              <span>2</span>
            </div>
            <div class="col-8 col-sm-10 sinespa">
              <p><strong>Capítulo 2.</strong> De los mecanismos de control externo</p>
            </div>
            <div class="col-2 col-sm-1 sinespa">
              <div class="btn-circulo btn-circulo-mostaza">
                <a target="_blank" href="assets/pdf/fnfh/marco-legal/capitulo-2_de-los-mecanismos-de-control-externo.pdf" download>
                  <i class="icon i-arrow-short-down"></i>
                </a>
              </div>
            </div>
          </div>
        </div>
        <div class="c-coll collTnt collTnt-naranja">
          <div class="row align-items-center sinespa">
            <div class="col-2 col-sm-1 align-self-center sinespa">
              <img src="assets/img/fnfh/flechita_naranja.png" class="img-fluid mb-2">
              <span>3</span>
            </div>
            <div class="col-8 col-sm-10 align-self-center sinespa">
              <p><strong>Decreto</strong> 3748 de 2004</p>
            </div>
            <div class="col-2 col-sm-1 align-self-center sinespa">
              <div class="btn-circulo btn-circulo-mostaza">
                <a target="_blank" href="assets/pdf/fnfh/marco-legal/decreto-3748-de-2004.pdf" download>
                  <i class="icon i-arrow-short-down"></i>
                </a>
              </div>
            </div>
          </div>
        </div>
        <div class="c-coll collTnt collTnt-naranja">
          <div class="row align-items-center sinespa">
            <div class="col-2 col-sm-1 align-self-center sinespa">
              <img src="assets/img/fnfh/flechita_naranja.png" class="img-fluid mb-2">
              <span>4</span>
            </div>
            <div class="col-8 col-sm-10 align-self-center sinespa">
              <p><strong>Leyes desde 1992</strong> - Vigencia expresa y control de constitucionalidad - LEY_0101_1993</p>
            </div>
            <div class="col-2 col-sm-1 align-self-center sinespa">
              <div class="btn-circulo btn-circulo-mostaza">
                <a target="_blank" href="assets/pdf/fnfh/marco-legal/leyes-desde-1992_vigencia-expresa-y-control-de-constitucionalidad_ley-0101-1993.pdf" download>
                  <i class="icon i-arrow-short-down"></i>
                </a>
              </div>
            </div>
          </div>
        </div>        
        <div class="c-coll collTnt collTnt-naranja">
          <div class="row align-items-center sinespa">
            <div class="col-2 col-sm-1 align-self-center sinespa">
              <img src="assets/img/fnfh/flechita_naranja.png" class="img-fluid mb-2">
              <span>5</span>
            </div>
            <div class="col-8 col-sm-10 align-self-center sinespa">
              <p><strong>Leyes desde 1992</strong> - Vigencia expresa y control de constitucionalidad - LEY_0118_1994</p>
            </div>
            <div class="col-2 col-sm-1 align-self-center sinespa">
              <div class="btn-circulo btn-circulo-mostaza">
                <a target="_blank" href="assets/pdf/fnfh/marco-legal/leyes-desde-1992_vigencia-expresa-y-control-de-constitucionalidad_ley-0118-1994.pdf" download>
                  <i class="icon i-arrow-short-down"></i>
                </a>
              </div>
            </div>
          </div>
        </div>
        <div class="c-coll collTnt collTnt-naranja">
          <div class="row align-items-center sinespa">
            <div class="col-2 col-sm-1 align-self-center sinespa">
              <img src="assets/img/fnfh/flechita_naranja.png" class="img-fluid mb-2">
              <span>6</span>
            </div>
            <div class="col-8 col-sm-10 align-self-center sinespa">
              <p><strong>Leyes desde 1992</strong> - Vigencia expresa y control de constitucionalidad - LEY_0726_2001</p>
            </div>
            <div class="col-2 col-sm-1 align-self-center sinespa">
              <div class="btn-circulo btn-circulo-mostaza">
                <a target="_blank" href="assets/pdf/fnfh/marco-legal/leyes-desde-1992_vigencia-expresa-y-control-de-constitucionalidad_ley-0726-2001.pdf" download>
                  <i class="icon i-arrow-short-down"></i>
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div><!-- 80% =======-->
  </div><!-- fin container =======-->
  <div class="b-height60"></div>
</section>
<!-- junta directiva -->
<section>
  <a id="juntadirectiva"></a>
  <div class="container">
    <div class="b-width80 box-center">
      <div class="row align-items-center">
        <div class="col-sm-6">
          <div class="intitulo middle">
            <img src="assets/img/fnfh/titulo03.png" class="img-fluid"> 
            <div class="texto">
              <h2 class="col3">Junta Directiva</h2>
            </div>            
          </div>
        </div>
        <div class="col-sm-6">
          <img src="assets/img/fnfh/junta-directiva.png" class="img-fluid"> 
        </div>
      </div>
      <div class="b-height45"></div>
      <div class="c-tabla table-responsive-sm">
        <table>
          <tbody>
            <tr>
              <td class="">
                <div class="">               
                  <h5>
                    <img src="assets/img/fnfh/bullet.png" class="img-fluid">
                    <strong>Camilo Ernesto Santos Arévalo</strong>
                  </h5>
                </div>
              </td>
              <td>
                <p class="mb-0">
                  <img src="assets/img/fnfh/flechita_naranja.png" class="img-fluid"> 
                  <strong class="pl-1">Presidente Junta Directiva Fondo</strong>            
                </p>
                <p class="pl-4"> <span > Min. Agricultura y Desarrollo Rural </span></p>
              </td>
              <td>
                <p class="mb-0">
                  <img src="assets/img/fnfh/flechita_naranja.png" class="img-fluid"> 
                  <strong class="col3 pl-1">Email: </strong><span>camilo.santos@minagricultura.gov.co</span>
                </p>
                <p class="mb-0 pl-4"><strong class="col3">Ciudad: </strong><span>Bogotá</span></p>
                <p class="mb-0 pl-4"><strong class="col3">Departamento: </strong><span>Cundinamarca</span></p>
              </td>
            </tr>
            <tr>
              <td class="">
                <div class="">               
                  <h5>
                    <img src="assets/img/fnfh/bullet.png" class="img-fluid">
                    <strong>Álvaro Forero</strong>
                  </h5>
                </div>
              </td>
              <td>
                <p class="mb-0">
                  <img src="assets/img/fnfh/flechita_naranja.png" class="img-fluid"> 
                  <strong class="pl-1">Miembro Junta Directiva Fondo</strong>            
                </p>
                <p class="pl-4"> <span >Analdex. Director Proyectos Especiales</span></p>
              </td>
              <td>
                <p class="mb-0">
                  <img src="assets/img/fnfh/flechita_naranja.png" class="img-fluid"> 
                  <strong class="col3 pl-1">Email: </strong><span>aforero@analdex.org</span>
                </p>
                <p class="mb-0 pl-4"><strong class="col3">Ciudad: </strong><span>Bogotá</span></p>
                <p class="mb-0 pl-4"><strong class="col3">Departamento: </strong><span>Cundinamarca</span></p>
              </td>
            </tr>
            <tr>
              <td class="">
                <div class="">               
                  <h5>
                    <img src="assets/img/fnfh/bullet.png" class="img-fluid">
                    <strong>Germán Arias Ospina</strong>
                  </h5>
                </div>
              </td>
              <td>
                <p class="mb-0">
                  <img src="assets/img/fnfh/flechita_naranja.png" class="img-fluid"> 
                  <strong class="pl-1">Miembro Junta Directiva Fondo</strong>            
                </p>
                <p class="pl-4"> <span >Asoc. Colombiana de<br>Ing. Agrónomos</span></p>
              </td>
              <td>
                <p class="mb-0">
                  <img src="assets/img/fnfh/flechita_naranja.png" class="img-fluid"> 
                  <strong class="col3 pl-1">Email: </strong><span>presidencia.acia@hotmail.com</span>
                  <span class="pl-4">germanarias7@hotmail.com</span>
                </p>
                <p class="mb-0 pl-4"><strong class="col3">Ciudad: </strong><span>Bogotá</span></p>
                <p class="mb-0 pl-4"><strong class="col3">Departamento: </strong><span>Cundinamarca</span></p>
              </td>
            </tr>
            <tr>
              <td class="">
                <div class="">               
                  <h5>
                    <img src="assets/img/fnfh/bullet.png" class="img-fluid">
                    <strong>Germán Vélez</strong>
                  </h5>
                </div>
              </td>
              <td>
                <p class="mb-0">
                  <img src="assets/img/fnfh/flechita_naranja.png" class="img-fluid"> 
                  <strong class="pl-1">Representante Asohofrucol</strong>            
                </p>
              </td>
              <td>
                <p class="mb-0">
                  <img src="assets/img/fnfh/flechita_naranja.png" class="img-fluid"> 
                  <strong class="col3 pl-1">Email: </strong><span>gvelez1281@gmail.com</span>
                </p>
                <p class="mb-0 pl-4"><strong class="col3">Ciudad: </strong><span>Itagüi</span></p>
                <p class="mb-0 pl-4"><strong class="col3">Departamento: </strong><span>Antioquia</span></p>
              </td>
            </tr>
            <tr>
              <td class="">
                <div class="">               
                  <h5>
                    <img src="assets/img/fnfh/bullet.png" class="img-fluid">
                    <strong>José Hernández</strong>
                  </h5>
                </div>
              </td>
              <td>
                <p class="mb-0">
                  <img src="assets/img/fnfh/flechita_naranja.png" class="img-fluid"> 
                  <strong class="pl-1">Representante Asohofrucol</strong>            
                </p>
              </td>
              <td>
                <p class="mb-0">
                  <img src="assets/img/fnfh/flechita_naranja.png" class="img-fluid"> 
                  <strong class="col3 pl-1">Email: </strong><span>josehernandez@fedeplacol.com</span>
                </p>
                <p class="mb-0 pl-4"><strong class="col3">Ciudad: </strong><span>Pereira</span></p>
                <p class="mb-0 pl-4"><strong class="col3">Departamento: </strong><span>Risaralda</span></p>
              </td>
            </tr>
            <tr>
              <td class="">
                <div class="">               
                  <h5>
                    <img src="assets/img/fnfh/bullet.png" class="img-fluid">
                    <strong>Principal: Dilberto Trujillo<br><span class="ml-4">Secretario Agricultura del Huila</span></strong>
                  </h5>
                </div>
              </td>
              <td>
                <p class="mb-0">
                  <img src="assets/img/fnfh/flechita_naranja.png" class="img-fluid"> 
                  <strong class="pl-1">Representante Secretarias</strong>            
                </p>
                <p class="pl-4"><strong>de Agricultura</strong></p>
              </td>
              <td>
                <p class="mb-0">
                  <img src="assets/img/fnfh/flechita_naranja.png" class="img-fluid"> 
                  <strong class="col3 pl-1">Email: </strong><span>dilbertot@gmail.com</span>
                </p>
                <p class="mb-0 pl-4"><strong class="col3">Ciudad: </strong><span>Neiva</span></p>
                <p class="mb-0 pl-4"><strong class="col3">Departamento: </strong><span>Huila</span></p>
              </td>
            </tr>
            <tr>
              <td class="">
                <div class="">               
                  <h5>
                    <img src="assets/img/fnfh/bullet.png" class="img-fluid">
                    <strong>Melva Teresa Salguero Castro</strong>
                  </h5>
                </div>
              </td>
              <td>
                <p class="mb-0">
                  <img src="assets/img/fnfh/flechita_naranja.png" class="img-fluid"> 
                  <strong class="pl-1">Representante de Asociacion </strong>   
                </p>  
                <p class="pl-4"><strong>Fruticola de Jerusalén ASOFRUJER</strong></p>
              </td>
              <td>
                <p class="mb-0">
                  <img src="assets/img/fnfh/flechita_naranja.png" class="img-fluid"> 
                  <strong class="col3 pl-1">Email: </strong><span>metesaca2323@hotmail.com</span>
                </p>
                <p class="mb-0 pl-4"><strong class="col3">Ciudad: </strong><span>Jerusalén</span></p>
                <p class="mb-0 pl-4"><strong class="col3">Departamento: </strong><span>Cundinamarca</span></p>
              </td>
            </tr>
            <tr>
              <td class="">
                <div class="">               
                  <h5>
                    <img src="assets/img/fnfh/bullet.png" class="img-fluid">
                    <strong>Raúl Abdon Ocampo Rico</strong>
                  </h5>
                </div>
              </td>
              <td>
                <p class="mb-0">
                  <img src="assets/img/fnfh/flechita_naranja.png" class="img-fluid"> 
                  <strong class="pl-1">Representante de Asociación </strong>   
                </p>  
                <p class="pl-4 mb-0"><strong>de Productores de mango</strong></p>
                <p class="pl-4"><span>El Colegio - ASPROMANCOL</span></p>
              </td>
              <td>
                <p class="mb-0">
                  <img src="assets/img/fnfh/flechita_naranja.png" class="img-fluid"> 
                  <strong class="col3 pl-1">Email: </strong><span>raulabdonocampo@hotmail.com</span>
                </p>
                <p class="mb-0 pl-4"><strong class="col3">Ciudad: </strong><span>Mesitas del Colegio</span></p>
                <p class="pl-4"><strong class="col3">Departamento: </strong><span>Cundinamarca</span></p>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
  <div class="b-height60"></div>
</section>
<!-- por que -->
<section class="titulos">
  <a id="porque"></a>
  <div class="container">
    <div class="b-width80 box-center">
      <!-- titulo -->
      <div class="intitulo middle">
        <img src="assets/img/fnfh/titulo04.png" class="img-fluid"> 
        <div class="texto">
          <h2 class="col3"><?php $rssql->MoveNext(); echo $rssql->fields["titulo"]; ?></h2>
          <h3 class="mt-4"><?php echo $rssql->fields["subtitulo"]; ?></h3>          
        </div>
        <div class="b-height30"></div>
      </div> 
      <!-- -->
      <div class="row">
        <div class="col-12 col-sm-5 sinespa">
          <!-- boton ingles/español mostaza -->
          <ul class="c-idioma d-flex nav proycidioma esp" id="fnfh-tab" role="tablist">
            <li class="nav-item btn-circulo btn-circulo-idioma btn-circulo-idioma-mostaza" role="presentation">
              <button role="button" class="inglesEspanol active" id="fnfh-03-esp-tab" data-toggle="pill" href="#fnfh-03-esp" aria-controls="fnfh-03-esp" aria-selected="true" data-targetidioma="esp">
                <i class="icon i-esp"></i>
              </button>
            </li>
            <li class="btn-circulo btn-circulo-idioma btn-circulo-idioma-mostaza" role="presentation">
              <button role="button" class="inglesEspanol" id="fnfh-03-eng-tab" data-toggle="pill" href="#fnfh-03-eng" aria-controls="fnfh-03-eng" aria-selected="false" data-targetidioma="eng">
                <i class="icon i-eng"></i>
              </button>
            </li>
          </ul>
          <div class="b-height10"></div>
          <!-- texto ingles/español -->
          <div class="tab-content" id="fnfh-tabContent" style="border: 0;">
            <div class="tab-pane fade active show" id="fnfh-03-esp" role="tabpanel" aria-labelledby="fnfh-03-esp-tab">
           <?php echo $rssql->fields["texto1"]; ?>
            </div>
            <div class="tab-pane fade" id="fnfh-03-eng" role="tabpanel" aria-labelledby="fnfh-03-eng-tab">
            <?php echo $rssql->fields["texto1en"]; ?>
            </div>
          </div>
        </div>
        <div class="col-12 col-sm-7">
          <div class="c-image">
            <img src="<?php echo $rssql->fields["img"]; ?>" class="img-fluid">           
            <img src="assets/img/fnfh/decoration02.png" class="img-fluid decoration decoration-top">  
          </div>                   
        </div>
      </div>     
    </div><!-- 80% =======-->
  </div><!-- fin container =======-->
  <div class="b-height60"></div>
</section>
<!-- formatos -->
<section class="bg-light-blue">
  <a id="formatos"></a>
  <div class="b-height60"></div>  
  <div class="container">
    <div class="b-width80 box-center">
      <div class="intitulo middle">
        <img src="assets/img/fnfh/titulo05.png" class="img-fluid"> 
        <div class="texto pt-md-3">          
          <!-- -->
          <div class="row">
            <div class="col-sm-6">
              <h2 class="col3"><?php $rssql->MoveNext(); echo $rssql->fields["titulo"]; ?></h2>
            </div>
            <div class="col-sm-6">
              <div class="b-height10"></div>
              <p class="textparrafo">
               <?php  echo $rssql->fields["subtitulo"]; ?>
              </p>
            </div>
          </div>
        </div>
      </div>
      <div class="b-height30"></div>
      <!-- colapsables -->
      <div>
        <div class="c-coll collTnt collTnt-naranja bordertop">
          <div class="row align-items-center sinespa">
            <div class="col-2 col-sm-1 align-self-center sinespa">
              <img src="assets/img/fnfh/flechita_naranja.png" class="img-fluid mb-2">
              <span>1</span>
            </div>
            <div class="col-8 col-sm-10 align-self-center sinespa">
              <p><strong>Principal Ficha 017</strong></p>
            </div>
            <div class="col-2 col-sm-1 align-self-center sinespa">
                <div class="btn-circulo btn-circulo-masmenos btn-circulo-mostaza" >
                  <button role="button" class="btn-coll" data-targetcoll="botonplus1"></button>
                </div> 
            </div>
          </div>
          <div id="botonplus1" class="contenido mostrarInt" style="visibility: visible;">
            <div class="b-height15"></div>
            <div class="ml-4">
              <p class="c-link"><a target="_blank" href="assets/pdf/fnfh/formatos/Anexo 1 lineas tematicas inversion comentarios V3.docx" download>- Anexo 1 lineas tematicas inversion comentarios V3</a></p>
              <p class="c-link"><a target="_blank" href="assets/pdf/fnfh/formatos/Anexo 2 Requisitos para  proyectos que incluyen maquinaria.docx" download>- Anexo 2 Requisitos para  proyectos que incluyen maquinaria</a></p>
              <p class="c-link"><a target="_blank" href="assets/pdf/fnfh/formatos/Anexo 3 Guia indicadores.docx" download>- Anexo 3 Guia indicadores</a></p>
              <p class="c-link"><a target="_blank" href="assets/pdf/fnfh/formatos/Anexo 4 Rubros elegibles FNFH  V2.docx" download>- Anexo 4 Rubros elegibles FNFH  V2</a></p>
              <p class="c-link"><a target="_blank" href="assets/pdf/fnfh/formatos/Anexo 5 Matriz de metas por objetivo y región y presupuesto por actividades (2).xlsx" download>- Anexo 5 Matriz de metas por objetivo y región y presupuesto por actividades (2)</a></p>
              <p class="c-link"><a target="_blank" href="assets/pdf/fnfh/formatos/Anexo 6 GH-MT-008 Matriz Para La Gestión Riesgos y Oportunidades V3 (formato) (2).xls" download>- Anexo 6 GH-MT-008 Matriz Para La Gestión Riesgos y Oportunidades V3 (formato) (2)</a></p>
              <p class="c-link"><a target="_blank" href="assets/pdf/fnfh/formatos/Ficha 017 presentacion de proyectos al FNFH V22.docx" download>- Ficha 017 presentacion de proyectos al FNFH V22</a></p>
              </p>
            </div>
          </div>
        </div>
        <div class="c-coll collTnt collTnt-naranja">
          <div class="row align-items-center sinespa">
            <div class="col-2 col-sm-1 align-self-center sinespa">
              <img src="assets/img/fnfh/flechita_naranja.png" class="img-fluid mb-2">
              <span>2</span>
            </div>
            <div class="col-8 col-sm-10 align-self-center sinespa">
              <p><strong>Criterios de viabilidad de proyectos</strong></p>
            </div>
            <div class="col-2 col-sm-1 align-self-center sinespa">
              <div class="btn-circulo btn-circulo-mostaza">
                <a target="_blank" href="assets/pdf/fnfh/formatos/ficha análisis de viabilidad de proyectos de inversión.pdf" download>
                  <i class="icon i-arrow-short-down"></i>
                </a>
              </div>
            </div>
          </div>
        </div>
        <div class="c-coll collTnt collTnt-naranja">
          <div class="row align-items-center sinespa">
            <div class="col-2 col-sm-1 align-self-center sinespa">
              <img src="assets/img/fnfh/flechita_naranja.png" class="img-fluid mb-2">
              <span>3</span>
            </div>
            <div class="col-8 col-sm-10 align-self-center sinespa">
              <p><strong>Ficha de solicitudes de apoyo proyectos de difusión y divulgación financiados por el FNFH</strong></p>
            </div>
            <div class="col-2 col-sm-1 align-self-center sinespa">
              <div class="btn-circulo btn-circulo-mostaza">
                <a target="_blank" href="assets/pdf/fnfh/formatos/ficha de solicitudes de apoyo proyectos de difusión y divulgación.doc" download>
                  <i class="icon i-arrow-short-down"></i>
                </a>
              </div>
            </div>
          </div>
        </div>
        <div class="c-coll collTnt collTnt-naranja">
          <div class="row align-items-center sinespa">
            <div class="col-2 col-sm-1 align-self-center sinespa">
              <img src="assets/img/fnfh/flechita_naranja.png" class="img-fluid mb-2">
              <span>4</span>
            </div>
            <div class="col-8 col-sm-10 align-self-center sinespa">
              <p><strong>Ficha de viabilidad de eventos</strong></p>
            </div>
            <div class="col-2 col-sm-1 align-self-center sinespa">
              <div class="btn-circulo btn-circulo-mostaza">
                <a target="_blank" href="#" download>
                  <i class="icon i-arrow-short-down"></i>
                </a>
              </div>
            </div>
          </div>
        </div>   
      </div>
    </div><!-- 80% =======-->
  </div><!-- fin container =======-->
  <div class="b-height60"></div>
</section>
<div class="b-height30"></div>
<!-- inversion -->
<section>
  <a id="inversion"></a>
  <div class="container">
    <div class="b-width80 box-center">
      <div class="row align-items-center">
        <div class="col-sm-6">
          <div class="intitulo middle">
            <img src="assets/img/fnfh/titulo06.png" class="img-fluid">             
              <h2 class="col3"><?php $rssql->MoveNext(); echo $rssql->fields["titulo"]; ?></h2>                       
          </div>
        </div>
        <div class="col-sm-6">
          <img src="<?php echo $rssql->fields["img"]; ?>" class="img-fluid"> 
        </div>
      </div>      
      <!-- -->
      <div class="row">
        <div class="col-12 col-sm-6 col-md-4">
          <img src="assets/img/fnfh/proyectos-2019.svg" class="img-fluid"> 
        </div>
      </div>
    </div>
  </div>
  <div class="b-height30"></div>
</section>
<!-- tap -->
<section>
  <div class="">
    <div class="l-tap">
      <div class="container">
        <ul class="nav datos-inversion datos-infograficos" id="myTab" role="tablist">
          <li class="" role="presentation">
            <a class="txt-red active" id="ejecucion-tab" data-toggle="tab" href="#ejecucion" role="tab" aria-controls="ejecucion" aria-selected="true">
              <img src="assets/img/fnfh/resultado-ejecucion.svg" class="img-fluid"> 
              <strong class="title-menu">Resultados de Ejecución FNFH</strong>
            </a>
          </li>
          <li class="" role="presentation">
            <a class="txt-green" id="tecnologico-tab" data-toggle="tab" href="#tecnologico" role="tab" aria-controls="tecnologico" aria-selected="false">
              <img src="assets/img/fnfh/resultados-desarrollo.svg" class="img-fluid"> 
              <strong class="title-menu">Resultados Desarrollo Tecnológico</strong>
            </a>
          </li>
          <li class="" role="presentation">
            <a class="txt-mostaza" id="mercadeo-tab" data-toggle="tab" href="#mercadeo" role="tab" aria-controls="mercadeo" aria-selected="false">
              <img src="assets/img/fnfh/mercadeo-comercializacion.svg" class="img-fluid"> 
              <strong class="title-menu">Mercadeo y Comercialización</strong>
            </a>
          </li>
          <li class="" role="presentation">
            <a class="txt-mostaza" id="informacion-tab" data-toggle="tab" href="#informacion" role="tab" aria-controls="informacion" aria-selected="false">
              <img src="assets/img/fnfh/area-economica.svg" class="img-fluid"> 
              <strong class="title-menu">Área Económica y Difusión de Información</strong>
            </a>
          </li>
        </ul>
      </div>
      <div class="tab-content bg-light-blue" id="myTabContent">
        <!-- Resultados de Ejecución FNFH -->
        <div class="tab-pane fade show active" id="ejecucion" role="tabpanel" aria-labelledby="ejecucion-tab">
          <div class="container">
            <div class="b-height30"></div>
            <div class="row justify-content-center b-bottom-red">
              <div class="col-6 col-md-4">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/resultado-ejecucion/1-numero-proyectos.svg" class="img-fluid"> 
                  <h4>Número de Proyectos</h4>
                  <h3 class="txt-red txt-big">18</h3>
                </div>
              </div>
              <div class="col-6 col-md-4">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/resultado-ejecucion/2-asohofrucol.svg" class="img-fluid"> 
                  <h4>Asohofrucol</h4>
                  <h3 class="txt-red txt-big">12</h3>
                </div>
              </div>
              <div class="col-6 col-md-4">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/resultado-ejecucion/3-otros.svg" class="img-fluid"> 
                  <h4>Otros</h4>
                  <h3 class="txt-red txt-big">6</h3>
                </div>
              </div>
            </div>
            <div class="row b-bottom-red">
              <div class="col-6 col-md-3">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/resultado-ejecucion/4-area-intervenida.svg" class="img-fluid"> 
                  <h3 class="txt-red txt-big">10.501</h3>
                  <h4>Área intervenida ha</h4>
                </div>
              </div>
              <div class="col-6 col-md-3">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/resultado-ejecucion/5-beneficiarios.svg" class="img-fluid">                   
                  <h3 class="txt-red txt-big">18.022</h3>
                  <h4>Beneficiarios</h4>
                </div>
              </div>
              <div class="col-6 col-md-3">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/resultado-ejecucion/6-municipios.svg" class="img-fluid"> 
                  <h3 class="txt-red txt-big">347</h3>
                  <h4>Municipios</h4>                  
                </div>
              </div>
              <div class="col-6 col-md-3">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/resultado-ejecucion/7-departamentos.svg" class="img-fluid"> 
                  <h3 class="txt-red txt-big">21</h3>
                  <h4>Departamentos</h4>
                </div>
              </div>
            </div>
            <div class="b-height15"></div>
            <h4 class="c-title c-title-red c-title-leaves">              
              <strong>
                <img src="assets/img/fnfh/leaves-red.png" class="img-fluid">
                Valor de los proyectos (millones de pesos)
              </strong>
            </h4>
            <div class="b-height15"></div>
            <div class="row b-bottom-red">
              <div class="col-12 col-md-4">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/resultado-ejecucion/8-fnfh.svg" class="img-fluid"> 
                  <h4>FNFH</h4>
                  <h3 class="txt-red txt-big mb-1">$21.131</h3>
                  <h3 class="txt-red txt-big">51%</h3>
                </div>
              </div>
              <div class="col-12 col-md-4">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/resultado-ejecucion/9-otros.svg" class="img-fluid"> 
                  <h4>Otros</h4>
                  <h3 class="txt-red txt-big">$20.390</h3>
                  <h3 class="txt-red txt-big">49%</h3>
                </div>
              </div>
              <div class="col-12 col-md-4">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/resultado-ejecucion/10-total-proyectos.svg" class="img-fluid"> 
                  <h4>Total proyectos</h4>
                  <h3 class="txt-red txt-big">$41.521</h3>
                </div>
              </div>
            </div>
            <div class="b-height15"></div>
            <h4 class="c-title c-title-red c-title-leaves">              
              <strong>
                <img src="assets/img/fnfh/leaves-red.png" class="img-fluid">
                Objetivos del FNFH
              </strong>
            </h4>
            <div class="b-height15"></div>
            <div class="row b-bottom-black">
              <div class="col-12 col-md-4">
                <div class="c-box-icon mb-4">
                  <img src="assets/img/fnfh/bullet-red.png" class="img-fluid mb-2"> 
                  <h4>Transferencia de tecnología</h4>
                </div>
              </div>
              <div class="col-12 col-md-4">
                <div class="c-box-icon mb-4">
                  <img src="assets/img/fnfh/bullet-red.png" class="img-fluid mb-2">
                  <h4>Estabilización de precios</h4>
                </div>
              </div>
              <div class="col-12 col-md-4">
                <div class="c-box-icon mb-4">
                  <img src="assets/img/fnfh/bullet-red.png" class="img-fluid mb-2"> 
                  <h4>Canales de acopio</h4>
                </div>
              </div>
            </div>
            <div class="row b-bottom-black">
              <div class="col-12 col-md-4">
                <div class="c-box-icon mb-4">
                  <img src="assets/img/fnfh/bullet-red.png" class="img-fluid mb-2"> 
                  <h4>Comercialización</h4>
                </div>
              </div>
              <div class="col-12 col-md-4">
                <div class="c-box-icon mb-4">
                  <img src="assets/img/fnfh/bullet-red.png" class="img-fluid mb-2">
                  <h4>Asistencia técnica</h4>
                </div>
              </div>
              <div class="col-12 col-md-4">
                <div class="c-box-icon mb-4">
                  <img src="assets/img/fnfh/bullet-red.png" class="img-fluid mb-2"> 
                  <h4>Capacitación</h4>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-12 col-md-4">
                <div class="c-box-icon mb-4">
                  <img src="assets/img/fnfh/bullet-red.png" class="img-fluid mb-2"> 
                  <h4>Exportaciones</h4>
                </div>
              </div>
              <div class="col-12 col-md-4">
                <div class="c-box-icon mb-4">
                  <img src="assets/img/fnfh/bullet-red.png" class="img-fluid mb-2">
                  <h4>Investigación</h4>
                </div>
              </div>
              <div class="col-12 col-md-4">
                <div class="c-box-icon mb-4">
                  <img src="assets/img/fnfh/bullet-red.png" class="img-fluid mb-2"> 
                  <h4>Difusión</h4>
                </div>
              </div>
            </div>
            <div class="b-height60"></div>            
          </div>
        </div>
        <!-- Resultados Desarrollo Tecnológico -->
        <div class="tab-pane fade" id="tecnologico" role="tabpanel" aria-labelledby="tecnologico-tab">
          <div class="container">
            <div class="b-height30"></div>
            <h4 class="c-title c-title-white">
              <strong>Investigación, transferencia de tecnología y asistencia técnica</strong>
            </h4>
            <h4 class="c-title c-title-green c-title-leaves">              
              <strong>
              <img src="assets/img/fnfh/leaves-green.png" class="img-fluid">
                Actividades
              </strong>
            </h4>
            <div class="row b-bottom-green">
              <div class="col-6 col-md-3">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/desarrollo-tecnologico/1-visitas-realizadas.svg" class="img-fluid"> 
                  <h3 class="txt-green txt-big">60.702</h3>
                  <h4>Visitas AT realizadas</h4>
                </div>
              </div>
              <div class="col-6 col-md-3">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/desarrollo-tecnologico/2-productores-asistencia.svg" class="img-fluid">                   
                  <h3 class="txt-green txt-big">8.062</h3>
                  <h4>Productores con asistencia técnica</h4>
                </div>
              </div>
              <div class="col-6 col-md-3">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/desarrollo-tecnologico/3-talleres-tecnicos.svg" class="img-fluid"> 
                  <h3 class="txt-green txt-big">3.083</h3>
                  <h4>Talleres técnicos</h4>                  
                </div>
              </div>
              <div class="col-6 col-md-3">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/desarrollo-tecnologico/4-entrega-kits.svg" class="img-fluid"> 
                  <h3 class="txt-green txt-big">1.358</h3>
                  <h4>Entrega de kits PBA-Insumos</h4>
                </div>
              </div>
            </div>
            <div class="row b-bottom-green">
              <div class="col-6 col-md-3">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/desarrollo-tecnologico/1-visitas-realizadas.svg" class="img-fluid"> 
                  <h3 class="txt-green txt-big">371</h3>
                  <h4>Grupos ECA conformados</h4>
                </div>
              </div>
              <div class="col-6 col-md-3">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/desarrollo-tecnologico/2-productores-asistencia.svg" class="img-fluid">                   
                  <h3 class="txt-green txt-big">21</h3>
                  <h4>Días de campo</h4>
                </div>
              </div>
              <div class="col-6 col-md-3">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/desarrollo-tecnologico/3-talleres-tecnicos.svg" class="img-fluid"> 
                  <h3 class="txt-green txt-big">12</h3>
                  <h4>Giras técnicas</h4>                  
                </div>
              </div>
              <div class="col-6 col-md-3">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/desarrollo-tecnologico/4-entrega-kits.svg" class="img-fluid"> 
                  <h3 class="txt-green txt-big">34s</h3>
                  <h4>Eventos de capacitación</h4>
                </div>
              </div>
            </div>
            <h4 class="c-title c-title-green c-title-leaves">              
              <strong>
              <img src="assets/img/fnfh/leaves-green.png" class="img-fluid">
              Resultados
              </strong>
            </h4>
            <div class="row justify-content-center b-bottom-green">
              <div class="col-6 col-md-4">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/desarrollo-tecnologico/5-grupos-ECA.svg" class="img-fluid"> 
                  <h3 class="txt-green txt-big">415 Ha</h3>
                  <h4>Incremento de áreas </h4>
                </div>
              </div>
              <div class="col-6 col-md-4">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/desarrollo-tecnologico/6-dias_de_campo.svg" class="img-fluid">                   
                  <h3 class="txt-green txt-big">106</h3>
                  <h4>Productores que incrementan rendimiento</h4>
                </div>
              </div>
              <div class="col-6 col-md-4">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/desarrollo-tecnologico/7-giras-tecnicas.svg" class="img-fluid"> 
                  <h3 class="txt-green txt-big">4</h3>
                  <h4>Modelos tecnológicos</h4>                  
                </div>
              </div>
            </div>
            <div class="row justify-content-center b-bottom-green">
              <div class="col-6 col-md-4">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/desarrollo-tecnologico/8-eventos-capacitacion.svg" class="img-fluid"> 
                  <h3 class="txt-green txt-big">58</h3>
                  <h4>Parcelas demostrativas </h4>
                </div>
              </div>
              <div class="col-6 col-md-4">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/desarrollo-tecnologico/9-incremento-areas.svg" class="img-fluid">                   
                  <h3 class="txt-green txt-big">795</h3>
                  <h4>Predios en procesos: implementación BPA</h4>
                </div>
              </div>
              <div class="col-6 col-md-4">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/desarrollo-tecnologico/10-productores-incrementan.svg" class="img-fluid"> 
                  <h3 class="txt-green txt-big">722</h3>
                  <h4>Predios de aguacate monitoreados</h4>                  
                </div>
              </div>
            </div>
            <div class="row align-items-center b-bottom-green">
              <div class="col-12 col-md-6">
                <h4 class="c-title c-title-green c-title-leaves">              
                  <strong>
                  <img src="assets/img/fnfh/leaves-green.png" class="img-fluid">
                  Estudios
                  </strong>
                </h4>
                <h4 class="text-center">Análisis de riesgo de plagas para el acceso de los ARÁNDANOS a Canadá</h4>
              </div>
              <div class="col-12 col-md-6">
                <div class="my-4">
                  <img src="assets/img/fnfh/arandanos.jpg" class="img-fluid">
                </div>
              </div>
            </div>
            <h4 class="c-title c-title-green c-title-leaves">              
              <strong>
              <img src="assets/img/fnfh/leaves-green.png" class="img-fluid">
              Certificaciones
              </strong>
            </h4>
            <div class="b-bottom-green">
              <div class="row">
                <div class="col-12 col-md-4">
                  <div class="c-box-icon">
                    <img src="assets/img/fnfh/desarrollo-tecnologico/11-modelos-tecnologicos.svg" class="img-fluid"> 
                    <h3>BPA Resoluciones 30021 </h3>
                    <h3 class="txt-green txt-big">203</h3>
                    <h4>Predios</h4>
                    <h3 class="txt-green txt-big">245</h3>
                    <h4>Hectáreas</h4>
                  </div>
                </div>
                <div class="col-12 col-md-4">
                  <div class="c-box-icon">
                    <img src="assets/img/fnfh/desarrollo-tecnologico/12-parcelas-demostrativas.svg" class="img-fluid">                   
                    <h3>Local GAP</h3>
                    <h3 class="txt-green txt-big">50</h3>
                    <h4>Predios</h4>
                    <h3 class="txt-green txt-big">159</h3>
                    <h4>Hectáreas</h4>
                  </div>
                </div>
                <div class="col-12 col-md-4">
                  <div class="c-box-icon">
                    <img src="assets/img/fnfh/desarrollo-tecnologico/13-predios-procesos.svg" class="img-fluid"> 
                    <h3>Certificación Orgánicos</h3>
                    <h3 class="txt-green txt-big">2</h3>
                    <h4>Predios</h4>
                    <h3 class="txt-green txt-big">3</h3>
                    <h4>Hectáreas</h4>              
                  </div>
                </div>
              </div>
              <div class="row justify-content-center">
                <div class="col-12 col-md-3">
                  <img src="assets/img/fnfh/certificaciones-grafica.png" class="img-fluid">
                </div>
                <div class="col-12 col-md-3">
                  <div class="c-box-icon">
                    <h3><strong>Certificaciones representadas</strong></h3>
                    <h3 class="txt-green txt-big">83%</h3>
                    <h4>Aguacate, Plátano, Mango, cítricos</h4>
                  </div>
                </div>
              </div>
            </div>
            <h4 class="c-title c-title-green c-title-leaves">              
              <strong>
              <img src="assets/img/fnfh/leaves-green.png" class="img-fluid">
              Líneas productivas
              </strong>
            </h4>
            <div class="b-bottom-green">
              <div class="row justify-content-center">
                <div class="col-12 col-md-6">
                  <img src="assets/img/fnfh/frutas-verduras.jpg" class="img-fluid my-4">
                </div>
                <div class="col-12 col-md-6">
                  <div class="row py-4 h-100">
                    <div class="col-12 col-md-6">
                      <ul class="c-list-leave h-100 flex-column d-flex justify-content-between">
                        <li>
                          <img src="assets/img/fnfh/bullet-green.png" class="img-fluid">
                          <h4>Aguacate</h4>
                        </li>
                        <li>
                          <img src="assets/img/fnfh/bullet-green.png" class="img-fluid">
                          <h4>Mora</h4>
                        </li>
                        <li>
                          <img src="assets/img/fnfh/bullet-green.png" class="img-fluid">
                          <h4>Cebolla</h4>
                        </li>
                        <li>
                          <img src="assets/img/fnfh/bullet-green.png" class="img-fluid">
                          <h4>Mango</h4>
                        </li>
                        <li>
                          <img src="assets/img/fnfh/bullet-green.png" class="img-fluid">
                          <h4>Fresa</h4>
                        </li>
                        <li>
                          <img src="assets/img/fnfh/bullet-green.png" class="img-fluid">
                          <h4>Plátano</h4>
                        </li>
                      </ul>
                    </div>
                    <div class="col-12 col-md-6">
                      <ul class="c-list-leave h-100 flex-column d-flex justify-content-between">
                        <li>
                          <img src="assets/img/fnfh/bullet-green.png" class="img-fluid">
                          <h4>Cítricos</h4>
                        </li>
                        <li>
                          <img src="assets/img/fnfh/bullet-green.png" class="img-fluid">
                          <h4>Piña</h4>
                        </li>
                        <li>
                          <img src="assets/img/fnfh/bullet-green.png" class="img-fluid">
                          <h4>Hortalizas</h4>
                        </li>
                        <li>
                          <img src="assets/img/fnfh/bullet-green.png" class="img-fluid">
                          <h4>Tomate</h4>
                        </li>
                        <li>
                          <img src="assets/img/fnfh/bullet-green.png" class="img-fluid">
                          <h4>Arándanos</h4>
                        </li>
                      </ul>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <h4 class="c-title c-title-green c-title-leaves">              
              <strong>
              <img src="assets/img/fnfh/leaves-green.png" class="img-fluid">
              Proyectos en Millones 
              </strong>
            </h4>
            <div class="">
              <div class="row justify-content-center">
                <div class="col-6 col-md-4">
                  <div class="c-box-icon">
                    <img src="assets/img/fnfh/desarrollo-tecnologico/14-predios-aguacate.svg" class="img-fluid"> 
                    <h4>FNFH</h4>
                    <h3 class="txt-green txt-big">$15.396</h3>
                  </div>
                </div>
                <div class="col-6 col-md-4">
                  <div class="c-box-icon">
                    <img src="assets/img/fnfh/desarrollo-tecnologico/15-bpa-resoluciones.svg" class="img-fluid">                   
                    <h4>Otros</h4>
                    <h3 class="txt-green txt-big">$19.372</h3>
                  </div>
                </div>
                <div class="col-6 col-md-4">
                  <div class="c-box-icon">
                    <img src="assets/img/fnfh/desarrollo-tecnologico/16-local-gap.svg" class="img-fluid"> 
                    <h4>Valor total</h4>
                    <h3 class="txt-green txt-big">$35.308</h3>
                  </div>
                </div>
              </div>              
            </div>
            <div class="b-height60"></div>            
          </div>
        </div>
        <!-- Mercadeo y Comercialización -->
        <div class="tab-pane fade" id="mercadeo" role="tabpanel" aria-labelledby="mercadeo-tab">
          <div class="container">
            <div class="b-height30"></div>
            <h4 class="c-title c-title-amarillo c-title-leaves">              
              <strong>
                <img src="assets/img/fnfh/leaves-green.png" class="img-fluid">
                Fortalecimiento Socioempresarial 
              </strong>
            </h4>
            <div class="row b-bottom-amarillo">
              <div class="col-6 col-md-3">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/mercadeo/1-organizaciones-atendidas.svg" class="img-fluid"> 
                  <h3 class="txt-mostaza txt-big">383</h3>
                  <h4>Organizaciones atendidas</h4>
                </div>
              </div>
              <div class="col-6 col-md-3">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/mercadeo/2-ideo-organizaciones.svg" class="img-fluid">                   
                  <h3 class="txt-mostaza txt-big">516</h3>
                  <h4>Diagnóstico iDEO organizaciones</h4>
                </div>
              </div>
              <div class="col-6 col-md-3">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/mercadeo/3-talleres-fortalecimiento.svg" class="img-fluid"> 
                  <h3 class="txt-mostaza txt-big">3.263</h3>
                  <h4>Talleres de fortalecimiento</h4>                  
                </div>
              </div>
              <div class="col-6 col-md-3">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/mercadeo/4-planes-fortalecimiento.svg" class="img-fluid"> 
                  <h3 class="txt-mostaza txt-big">258</h3>
                  <h4>Planes de fortalecimiento</h4>
                </div>
              </div>
            </div>
            <h4 class="c-title c-title-amarillo c-title-leaves">              
              <strong>
                <img src="assets/img/fnfh/leaves-green.png" class="img-fluid">
                Venta Conjunta a través de las organizaciones
              </strong>
            </h4>
            <h4 class="text-center">Valores en millones</h4>
            <div class="row justify-content-center b-bottom-amarillo">
              <div class="col-6 col-md-4">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/mercadeo/5-nacional.svg" class="img-fluid">                   
                  <h3 class="txt-mostaza txt-big">345</h3>                  
                  <h4 class="mb-0">Nacional</h4>
                  <h4 ><strong>$12.728</strong></h4>
                </div>
              </div>
              <div class="col-6 col-md-4">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/mercadeo/6-internacional.svg" class="img-fluid"> 
                  <h3 class="txt-mostaza txt-big">38</h3>  
                  <h4 class="mb-0">Internacional</h4>
                  <h4 ><strong>$6.320</strong></h4>       
                </div>
              </div>
              <div class="col-6 col-md-4">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/mercadeo/7-valor-total.svg" class="img-fluid"> 
                  <h3 class="txt-mostaza txt-big">$19.048</h3>
                  <h4>Valor Total</h4>  
                </div>
              </div>
            </div>
            <h4 class="c-title c-title-amarillo c-title-leaves">              
              <strong>
                <img src="assets/img/fnfh/leaves-green.png" class="img-fluid">
                Recaudo de la Cuota Parafiscal
              </strong>
            </h4>
            <div class="row justify-content-center b-bottom-amarillo">
              <div class="col-12 col-md-3">
                <div class="c-box-icon d-flex justify-content-center align-items-center">
                  <img src="assets/img/fnfh/mercadeo/8-millones.svg" class="img-fluid mb-0">   
                  <div class="mx-4">
                    <h3 class="txt-mostaza txt-big">$24.426</h3>                  
                    <h4 class="mb-0">millones</h4>
                  </div>
                </div>
              </div>
            </div>
            <h4 class="c-title c-title-amarillo c-title-leaves">              
              <strong>
                <img src="assets/img/fnfh/leaves-green.png" class="img-fluid">
                Certificaciones
              </strong>
            </h4>
            <div class="row b-bottom-amarillo">
              <div class="col-12 col-md-7">
                <h4 class="text-center txt-mostaza mt-4"><strong>Global G.A.P.</strong></h4>
                <div class="row">
                  <div class="col-12 col-md-6">
                    <div class="c-box-icon">
                      <img src="assets/img/fnfh/mercadeo/9-organizacion-aguacate-mango.svg" class="img-fluid">                   
                      <h3 class="txt-mostaza txt-big">6</h3>                  
                      <h4 class="mb-0">Organizaciones aguacate y mango</h4>               
                    </div>
                  </div>
                  <div class="col-12 col-md-6">
                    <div class="c-box-icon">
                      <img src="assets/img/fnfh/mercadeo/10-productores.svg" class="img-fluid">                   
                      <h3 class="txt-mostaza txt-big">199</h3>                  
                      <h4 class="mb-0">Predios</h4> 
                      <h3 class="txt-mostaza txt-big">229</h3>                  
                      <h4 class="mb-0">Hectáreas</h4>                  
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-12 col-md-5">
                  <h4 class="text-center txt-mostaza mt-4"><strong>Registro Predio Exportado</strong></h4>
                  <div class="c-box-icon">
                    <img src="assets/img/fnfh/mercadeo/11-predios.svg" class="img-fluid">                   
                    <h3 class="txt-mostaza txt-big">199</h3>                  
                    <h4 class="mb-0">Predios</h4> 
                    <h3 class="txt-mostaza txt-big">229</h3>                  
                    <h4 class="mb-0">Hectáreas</h4>                  
                  </div>
              </div>
            </div>
            <h4 class="c-title c-title-amarillo c-title-leaves">              
              <strong>
                <img src="assets/img/fnfh/leaves-green.png" class="img-fluid">
                Proyectos en Millones
              </strong>
            </h4>
            <div class="row justify-content-center b-bottom-amarillo">
              <div class="col-6 col-md-4">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/mercadeo/12-fnfh.svg" class="img-fluid">                   
                  <h4 class="mb-0">FNFH</h4>
                  <h3 class="txt-mostaza txt-big">$1.198</h3> 
                </div>
              </div>
              <div class="col-6 col-md-4">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/mercadeo/13-otros.svg" class="img-fluid"> 
                  <h4 class="mb-0">Otros</h4>
                  <h3 class="txt-mostaza txt-big">$813</h3>
                </div>
              </div>
              <div class="col-6 col-md-4">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/mercadeo/14-valor-total.svg" class="img-fluid"> 
                  <h4 class="mb-0">Valor total</h4>  
                  <h3 class="txt-mostaza txt-big">$2.011</h3>
                </div>
              </div>
            </div>
            <h4 class="c-title c-title-amarillo c-title-leaves">              
              <strong>
                <img src="assets/img/fnfh/leaves-green.png" class="img-fluid">
                Adecuación de Plantas Agroindustriales
              </strong>
            </h4>
            <div class="row">
              <div class="col-12 col-md-4">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/mercadeo/15-COMSAB.svg" class="img-fluid">                   
                  <h3 class="txt-mostaza"><strong>COMSAB</strong></h3>
                  <h4 class="mb-0">Planta dotada para 48 Ton mensulaes. Se empacaron</h4>
                </div>
              </div>
              <div class="col-12 col-md-4">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/mercadeo/16-ASPROAGRO.svg" class="img-fluid"> 
                  <h3 class="txt-mostaza"><strong>ASPROAGRO</strong></h3>
                  <h4 class="mb-0">Se pasó de procesar 500 Kg semana a</h4>
                </div>
              </div>
              <div class="col-12 col-md-4">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/mercadeo/17-unidad_agraria.svg" class="img-fluid"> 
                  <h3 class="txt-mostaza"><strong>Unidad Agraria</strong></h3>
                  <h4 class="mb-0">Planta IQF para mora, uchuva y fresa con capacidad para</h4>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-12 col-md-4">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/mercadeo/18-platano-vendido.svg" class="img-fluid">                   
                  <h3 class="txt-mostaza"><strong>63.500 Kg</strong></h3>
                  <h4 class="mb-0">de plátano vendidos a almacenes de cadena</h4>
                </div>
              </div>
              <div class="col-12 col-md-4">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/mercadeo/19-platano-verde.svg" class="img-fluid"> 
                  <h3 class="txt-mostaza"><strong>800 Ton</strong></h3>
                  <h4 class="mb-0">de plátano verde</h4>
                </div>
              </div>
              <div class="col-12 col-md-4">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/mercadeo/20-toneladas.svg" class="img-fluid"> 
                  <h3 class="txt-mostaza"><strong>4 Ton</strong></h3>
                </div>
              </div>
            </div>
            <div class="b-height60"></div>            
          </div>
        </div>
        <!-- Área Económica y Difusión de Información -->
        <div class="tab-pane fade" id="informacion" role="tabpanel" aria-labelledby="informacion-tab">
          <div class="container">
            <div class="b-height30"></div>
            <h4 class="text-center"><strong>Revista Frutas y Hortalizas</strong></h4>
            <h3 class="text-center txt-mostaza txt-big">30.000</h3>            
            <div class="c-image mt-5">
              <img src="assets/img/fnfh/tabla-proyectos2019.svg" alt="tabla" class="img-fluid">
            </div>
            <div class="b-height60"></div>            
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- imagen -->
<section>
  <div class="container-fluid sinespa">
    <div class="c-image-full">
      <img src="<?php $banners->MoveNext(); echo $banners->fields["img"]; ?>" class="d-none d-mb-block">
      <img src="<?php  echo $banners->fields["img"]; ?>" class="d-mb-none">
    </div>
  </div>
</section>
<!-- collapse -->
<section >
  <a id="estadisticas"></a>
  <div class="b-height60"></div>  
  <div class="container">
    <div class="b-width80 box-center">
      <div class="intitulo middle">
        <img src="assets/img/fnfh/titulo07.png" class="img-fluid"> 
        <div class="texto pt-md-3">          
          <!-- -->
          <div class="row">
            <div class="col-sm-6">
              <h2 class="col3">Estadísticas del Sector</h2>
            </div>
          </div>
        </div>
      </div>
      <div class="b-height60"></div>
      <!-- subtitulo -->
      <h2 class="c-subtitle">
        <strong>Estadísticas generales por año</strong>
      </h2>
      <!-- colapsables -->
      <div>
        <!-- 2019 -->
        <div class="c-coll collTnt collTnt-naranja bordertop py-0">
          <div class="row align-items-center sinespa py-3">
            <div class="col-4 col-sm-2 align-self-center sinespa">
              <img src="assets/img/fnfh/flechita_naranja.png" class="img-fluid">
              <span>2019</span>
            </div>
            <div class="col-6 col-sm-9 align-self-center sinespa">
              <p><strong>ESTADÍSTICAS</strong></p>
            </div>
            <div class="col-2 col-sm-1 align-self-center sinespa">              
              <div class="btn-circulo btn-circulo-masmenos btn-circulo-mostaza" >
                <button role="button" class="btn-coll" data-targetcoll="2019"></button>
              </div> 
            </div>
          </div>
          <div id="2019" class="contenido mostrarInt bg-light-blue" style="visibility: visible;">
            <div class="b-height15"></div>
            <div class="row align-items-center">
              <div class="col-12 col-md-3">
                <img src="assets/img/fnfh/titulo-cifras.svg" class="img-fluid"> 
              </div>
              <div class="col-12 col-md-3">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/estadisticas/1-area-sembrada.svg" class="img-fluid mb-2"> 
                  <h3 class="txt-mostaza"><strong>1.060.796</strong></h3>
                  <p>Área sembrada<br>(HA)</p>
                </div>
              </div>      
              <div class="col-12 col-md-3">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/estadisticas/2-produccion.svg" class="img-fluid mb-2"> 
                  <h3 class="txt-mostaza"><strong>11.895.791</strong></h3>
                  <p>Producción<br>(Ton)*</p>
                </div>
              </div>      
              <div class="col-12 col-md-3">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/estadisticas/3-valor-produccion.svg" class="img-fluid mb-2"> 
                  <h3 class="txt-mostaza"><strong>7.740.534</strong></h3>
                  <p>Valor de la producción (Millones de pesos constantes 2005)</p>
                </div>
              </div>      
            </div>
            <div class="row align-items-center">
              <div class="col-12 col-md-3">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/estadisticas/4-exportaciones.svg" class="img-fluid mb-2"> 
                  <h3 class="txt-mostaza"><strong>409,38</strong></h3>
                  <p>Exportaciones capítulo 7 y 8 (Millones de $US)**</p>
                </div>
              </div> 
              <div class="col-12 col-md-3">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/estadisticas/5-importaciones.svg" class="img-fluid mb-2"> 
                  <h3 class="txt-mostaza"><strong>293,24</strong></h3>
                  <p>Importaciones (Millones de $US)</p>
                </div>
              </div>      
              <div class="col-12 col-md-3">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/estadisticas/6-empleos-directos.svg" class="img-fluid mb-2"> 
                  <h3 class="txt-mostaza"><strong>745.000</strong></h3>
                  <p>Empleos Directos***</p>
                </div>
              </div>      
              <div class="col-12 col-md-3">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/estadisticas/7-empleos-indirectos.svg" class="img-fluid mb-2"> 
                  <h3 class="txt-mostaza"><strong>1.662.392</strong></h3>
                  <p>Empleos Indirectos</p>
                </div>
              </div>      
            </div>
            <div class="px-4">
              <p>FUENTES:</p>
              <p>* lorem ipsum is a simply text.    </p>
              <p>** lorem ipsum is a simply text</p>
              <p>*** lorem ipsum is a simply text</p>
            </div>
            <div class="b-height15"></div>            
          </div>
        </div> 
        <!-- 2018 -->
        <div class="c-coll collTnt collTnt-naranja bordertop">
          <div class="row align-items-center sinespa">
            <div class="col-4 col-sm-2 align-self-center sinespa">
              <img src="assets/img/fnfh/flechita_naranja.png" class="img-fluid">
              <span>2018</span>
            </div>
            <div class="col-6 col-sm-9 align-self-center sinespa">
              <p><strong>ESTADÍSTICAS</strong></p>
            </div>
            <div class="col-2 col-sm-1 align-self-center sinespa">
              <div class="btn-circulo btn-circulo-masmenos btn-circulo-mostaza" >
                <button role="button" class="btn-coll" data-targetcoll="2018"></button>
              </div>
            </div>
          </div>          
          <div id="2018" class="contenido mostrarInt bg-light-blue" style="visibility: visible;">
          <div class="b-height15"></div>
            <div class="row align-items-center">
              <div class="col-12 col-md-3">
                <img src="assets/img/fnfh/titulo-cifras.svg" class="img-fluid"> 
              </div>
              <div class="col-12 col-md-3">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/estadisticas/1-area-sembrada.svg" class="img-fluid mb-2"> 
                  <h3 class="txt-mostaza"><strong>1.060.796</strong></h3>
                  <p>Área sembrada<br>(HA)</p>
                </div>
              </div>      
              <div class="col-12 col-md-3">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/estadisticas/2-produccion.svg" class="img-fluid mb-2"> 
                  <h3 class="txt-mostaza"><strong>11.895.791</strong></h3>
                  <p>Producción<br>(Ton)*</p>
                </div>
              </div>      
              <div class="col-12 col-md-3">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/estadisticas/3-valor-produccion.svg" class="img-fluid mb-2"> 
                  <h3 class="txt-mostaza"><strong>7.740.534</strong></h3>
                  <p>Valor de la producción (Millones de pesos constantes 2005)</p>
                </div>
              </div>      
            </div>
            <div class="row align-items-center">
              <div class="col-12 col-md-3">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/estadisticas/4-exportaciones.svg" class="img-fluid mb-2"> 
                  <h3 class="txt-mostaza"><strong>409,38</strong></h3>
                  <p>Exportaciones capítulo 7 y 8 (Millones de $US)**</p>
                </div>
              </div> 
              <div class="col-12 col-md-3">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/estadisticas/5-importaciones.svg" class="img-fluid mb-2"> 
                  <h3 class="txt-mostaza"><strong>293,24</strong></h3>
                  <p>Importaciones (Millones de $US)</p>
                </div>
              </div>      
              <div class="col-12 col-md-3">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/estadisticas/6-empleos-directos.svg" class="img-fluid mb-2"> 
                  <h3 class="txt-mostaza"><strong>745.000</strong></h3>
                  <p>Empleos Directos***</p>
                </div>
              </div>      
              <div class="col-12 col-md-3">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/estadisticas/7-empleos-indirectos.svg" class="img-fluid mb-2"> 
                  <h3 class="txt-mostaza"><strong>1.662.392</strong></h3>
                  <p>Empleos Indirectos</p>
                </div>
              </div>      
            </div>
            <div class="px-4">
              <p>FUENTES:</p>
              <p>* lorem ipsum is a simply text.    </p>
              <p>** lorem ipsum is a simply text</p>
              <p>*** lorem ipsum is a simply text</p>
            </div>
            <div class="b-height15"></div>    
          </div>
        </div> 
        <!-- boton ver más estadisticas -->
        <div class="d-flex align-items-center mt-4">
          <p class="txt-mostaza mb-0"><strong>Ver más estadísticas</strong></p>
          <div class="btn-circulo-solido btn-circulo-solido-mostaza">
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
<!-- form/filtro -->
<section>
  <div class="container">
    <div class="b-width80 box-center">
      <!-- subtitulo -->
      <h2 class="c-subtitle">
        <strong>Estadísticas dinámicas</strong>
      </h2>
      <!-- form -->
      <form class="form-int">
        <div class="row">
          <div class="col-sm-4">
            <select>
              <option>Año</option>
            </select>
          </div>
          <div class="col-sm-4">
            <select>
              <option>Etnea</option>
            </select>
          </div>
          <div class="col-sm-4">
            <select>
              <option>Departamento</option>
            </select>
          </div>
        </div>
        <div class="row">
          <div class="col-sm-4">
            <select>
              <option>Intervalo de edad</option>
            </select>
          </div>
          <div class="col-sm-4">
            <select>
              <option>Escolaridad</option>
            </select>
          </div>
        </div>
        <div class="btn-rectangulo btn-rectangulo-mostaza">
          <a href="#">
            <span>Filtrar</span>
            <i class="icon i-arrow-large-right"></i>
          </a>
        </div>
      </form>
      <div class="b-height15"></div>
      <!-- download buttons -->
      <div class="d-flex ">
        <div class="btgris">
          <button>Exportar a xlsx</button>
        </div>
        <div class="btgris">
          <button>Exportar a txt</button>
        </div>
        <div class="btgris">
          <button>Exportar a csv</button>
        </div>
        <div class="btgris">
          <button>Exportar a PDF</button>
        </div>
      </div>
      <div class="b-height15"></div>
      <!-- tabla -->
      <div class="table-responsive b-bottom-amarillo">
        <table class="table tabladatos01 table-borderless">
         <thead>
           <tr class="boredrtr">
             <th>Género de productores</th>
             <th>Edad del Productor</th>
             <th>Distribución de productores<br>víctimas del conflicto por etnia</th>
             <th>Nivel de Escolaridad</th>
           </tr>
         </thead>
         <tbody>
           <tr>
             <td>Lorem ipsum is it </td>
             <td>000 - 000</td>
             <td>12.256.025.365 </td>
             <td>12.256.025.365</td>
           </tr>
           <tr>
             <td>Lorem ipsum is it </td>
             <td>000 - 000</td>
             <td>98.254.256.369 </td>
             <td>98.254.256.369</td>
           </tr>
           <tr>
             <td>Lorem ipsum is it </td>
             <td>000 - 000</td>
             <td>11.852.963.741 </td>
             <td>11.852.963.741</td>
           </tr>
         </tbody>
         <tfoot>
           <tr>
             <th>Totales</th>
             <th>65.236</th>
             <th>124.587.256.965</th>
             <th>74.589.965.256</th>
           </tr>
         </tfoot>
       </table>
       <div class="b-height30"></div>
      </div>
      <div class="b-height30"></div>
      <!-- graficas -->
      <div class="row b-bottom-amarillo">        
        <div class="col-12 col-md-6">
          <h2><strong>Lorem Ipsum is a honor text</strong></h2>
          <div class="b-height15"></div>
          <div class="c-grafica">
            <canvas id="fnfhDoughnut" width="400" height="400"></canvas>
          </div>
          <div class="b-height15"></div>
        </div>
        <div class="col-12 col-md-6">
          <h2><strong>Lorem Ipsum is a honor text</strong></h2>
          <div class="b-height15"></div>
          <div class="c-grafica">
            <canvas id="fnfhBar01" width="400" height="400"></canvas>
          </div>
          <div class="b-height15"></div>
        </div>
      </div>
      <div class="b-height30"></div>
      <div class="row b-bottom-amarillo">        
        <div class="col-12 col-md-6">
          <h2><strong>Lorem Ipsum is a honor text</strong></h2>
          <div class="b-height15"></div>
          <div class="c-grafica">
          <canvas id="fnfhBar02" width="400" height="400"></canvas>
          </div>
          <div class="b-height15"></div>
        </div>
        <div class="col-12 col-md-6">
          <h2><strong>Lorem Ipsum is a honor text</strong></h2>
          <div class="b-height15"></div>
          <div class="c-grafica">
            <canvas id="fnfhBar03" width="400" height="400"></canvas>
          </div>
          <div class="b-height15"></div>
        </div>
      </div>
    </div>
  </div>
  <div class="b-height60"></div>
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