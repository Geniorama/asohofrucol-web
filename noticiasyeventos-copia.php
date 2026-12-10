<?php 
$paginanot = $_GET["paginanot"];
if (!$paginanot) {
    $paginanot=1;
}

$paginaevento = $_GET["paginaevento"];
if (!$paginaevento) {
    $paginaevento=1;
}
$banners = $db->Execute("SELECT * FROM bannersHome WHERE seccion=8");   
  $rssql = $db->Execute("SELECT * FROM contenidos WHERE seccion=8");
   // $noticias= $db->Execute("SELECT * FROM noticias ORDER BY fecha DESC");
     $noticias= $db->pageExecute("SELECT  * FROM noticias ORDER BY fecha DESC",12,$paginanot);
        $eventos= $db->pageExecute("SELECT  * FROM eventos ORDER BY fecha DESC",6,$paginaevento);

$totalnoticias=$db->Execute("SELECT count(*) as total FROM noticias");
$totaleventos=$db->Execute("SELECT count(*) as total FROM eventos");
$total_paginasnot = ceil($totalnoticias->fields["total"] / 12);
$total_paginaseventos = ceil($totaleventos->fields["total"] / 6);

?>
<!-- Noticias -->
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
                <h2 class="col3amarillo"><?php echo $rssql->fields["titulo"]; ?></h2>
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
  <!-- <div class="b-height30"></div> -->
  <img src="<?php echo $banners->fields["img"]; ?>" class="d-none d-md-block w-100">
  <img src="<?php echo $banners->fields["img"]; ?>" class="d-md-none w-100">
</section>
<!-- menu -->
<section class="menuInt">
  <div class="container-fluid sinespa">
    <div class="row">
      <div class="col-6 col-sm sinespa">
        <a class="boxmenuqs boxmenuqs-short nar item1 activeMenuItem" href="#noticias">
        Noticias
        </a>
      </div>
      <div class="col-6 col-sm sinespa">
        <a class="boxmenuqs boxmenuqs-short nar item2" href="#eventos">
        Eventos
        </a>
      </div>
    </div>
  </div><!-- fin container =======-->
</section>
<!-- titulo -->
<section class="titulos">
  <a id="noticias"></a>
  <div class="b-height30"></div>
  <div class="container">
    <div class="b-width80 box-center">
      <!-- titulo -->
      <div class="intitulo middle">
        <img src="assets/img/noticiasyeventos/noticiasLogo.png" class="img-fluid reducir"> 
        <div class="textoCenter">
          <h2 class="col3amarillo">Noticias</h2>
        </div>

        <!-- Buscador -->
        <div class="row p-4">
            
            <div class="col-md-4 col-sm-6 etiquetas">
                <select name="pais">
                    <option value="1">Etiquetas</option> 
                    <option value="2">Hola</option>
                </select>
                <i></i>
            </div>

            <div class="col-md-8 col-sm-6 mt-2">
                <form action="" method="post" target="_blank" class="formu">
                        <input type="search" name="busquedamusica" placeholder="Palabra clave">
                        <!-- boton ver más/menos amarillo -->
                        <div class="btn-rectangulo btn-rectangulo-mostaza absoluto">
                            <a href="#">
                                <span class="d-none d-md-block">Buscar</span>
                                <i class="icon i-arrow-large-right  d-none d-md-block"></i>
                                <img src="assets/img/noticiasyeventos/lupa.png" alt="" class="d-md-none d-block">
                            </a>
                        </div>
                </form>
            </div>
        </div>

        <div class="row p-4">
            <!-- Noticia -->
          
          <?php $num=0; while(!$noticias->EOF){ ?>
            <div class="col-md-4 col-sm-6 <?php if($num==0){ echo "d-none d-md-block"; } ?> mb-2">
                <div class="noticia">
                    <img src="<?php echo $noticias->fields["img"]; ?>" class="img-fluid w-100">
                    <div class="gris derecha" id="textpartNot2">
                        <div class="row justify-content-center quince">
                            <div class="col-6 bg-amarillito"><div class=""><span class="espacioI"><?php echo $noticias->fields["etiqueta"]; ?></span></div></div>
                            <div class="col-4 derecha2"><div class=""><span class="espacioI"><?php echo str_replace("-","/",substr($noticias->fields["fecha"], 2)); ?></span></div></div>
                            <div class="col-12 notoSerif">
                                <p class="mb-0" ><?php echo $noticias->fields["subtitulo"]; ?></p>
                                <div class="btn-arrow btn-arrow-right btn-arrow-amarillo mt-0">
                                    <a href="#">
                                        <i class="icon i-arrow-large-right"></i>
                                    </a>
                                </div>
                            </div>
                            

                        </div>
                        
                    </div>
                </div>
                
            </div>
<?php $num=1; $noticias->MoveNext(); } ?>
 

         
        </div>
       <?php if ($total_paginasnot > 1){ ?> 
        <div class="row justify-content-center">
            <div class="">
                <!-- paginador amarillo -->
          <div class="c-paginador c-paginador-amarillo d-flex align-items-center">
            <div class="arrow">
              <button role="button" onclick="window.location.href='noticiasyeventos?paginanot=<?php echo $paginanot-1; ?>'">
                <i class="icon i-arrow-left"></i>
              </button>
            </div>
      <?php      
            //muestro los distintos índices de las páginas, si es que hay varias páginas

    for ($i=1;$i<=$total_paginasnot;$i++){
       if ($paginanot == $i){
          //si muestro el índice de la página actual, no coloco enlace
       ?>
        <div class="btn-circulo btn-circulo-amarillo"><button role="button" style="background-color: #FFCE00;color: #ffffff;"  value="<?php echo $i; ?>" ><?php echo $i; ?></button></div>
     <?php
      }
       else{
        ?>
    <div class="btn-circulo btn-circulo-amarillo"><button role="button" value="'.$i.'" onclick="window.location.href='noticiasyeventos?paginanot=<?php echo $i; ?>#intitulo'"><?php echo $i; ?></button></div>
     <?php
       }
          //si el índice no corresponde con la página mostrada actualmente, coloco el enlace para ir a esa página
       
       
             }


?>
 
            <div class="arrow">
              <button role="button" onclick="window.location.href='noticiasyeventos?paginanot=<?php echo $paginanot+1; ?>'">
                <i class="icon i-arrow-right"></i>
              </button>
            </div>
          </div>
            </div>
        </div>
          <?php }  ?>        
      </div>      
    </div><!-- 80% =======-->
  </div><!-- fin container =======-->
  <div class="b-height30"></div>
</section>

<!-- Eventos -->
<section>
  <a id="eventos"></a>
  <div class="container">
    <div class="b-width80 box-center">
      <div class="intitulo middle">
        <img src="assets/img/fnfh/titulo02.png" class="img-fluid"> 
        <div class="texto pt-md-3">          
          <!-- -->
          <div class="row">
            <div class="col-sm-6">
              <div class="b-height10"></div>
              <h2 class="col3azul">Eventos</h2>
            </div>
            <div class="col-sm-6">
              <div class="b-height10"></div>
              <p class="textparrafo">
                
              </p>
            </div>
          </div>

          
        </div>
 
        <div class="row mt-5">
              <div class="col-md-8">
                <div class="event">
                        <div class="row">
                            <div class="col-12 sinespa">
                                <img src="<?php echo $eventos->fields["img"]; ?>" class="img-fluid w-100">
                            </div>
                            <div class="col-12 sinespa">
                                <div class="baGris except">
                                    <p class="texto-gris"><?php echo $eventos->fields["lugar"]; ?></p>
                                    <p class="nombre"><?php echo $eventos->fields["titulo"]; ?></p>
                                    <p class="<?php echo $eventos->fields["subtitulo"]; ?></p>
                                    <div class="datos">
                                        <div class="space-around"><span><img src="assets/img/hoja-morada.png" class="img-fluid mini"> <?php echo $eventos->fields["fecha1"]; ?></span></div>
                                        <div class="space-around"><span><img src="assets/img/hoja-morada.png" class="img-fluid mini"> <?php echo $eventos->fields["hora"]; ?></span></div>
                                    </div>
                                    <div class="btn-arrow btn-arrow-right btn-arrow-morado">
                                        <a href="eventos?id=<?php echo $eventos->fields["id"]; ?>">
                                        <i class="icon i-arrow-large-right"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
              </div>
              <div class="col-md-4">
                  <div class="row">
                      <!-- tarjetica eventos -->
                      <div class=" menosLeft col-12">
                          <div class="tarjetaEvento">
                              <div class="row">
                                <div class="col-4 gris">
                                    <div class="contenedor text-center">
                                        <div class="mes">
                                            May
                                        </div>
                                        <div class="dia">
                                            09
                                        </div>
                                        <div class="anio">
                                            2021
                                        </div>
                                    </div>
                                </div>
                                <div class="col-8 fondoAzul">
                                    <div class="contenedor">
                                    <div class="col-12 notoSerifW">
                                <p class="mb-0" >Lorem ipsum dolor sit amet, consetetur</p>
                                <div class="btn-arrow btn-arrow-right btn-arrow-blanco">
                                    <a href="#">
                                        <i class="icon i-arrow-large-right"></i>
                                    </a>
                                </div>
                            </div>
                                    </div>
                                </div>
                              </div>
                          </div>
                      </div>

                      <!-- tarjetica eventos -->
                      <div class=" menosLeft col-12">
                          <div class="tarjetaEvento">
                              <div class="row">
                                <div class="col-4 gris">
                                    <div class="contenedor text-center">
                                        <div class="mes">
                                            May
                                        </div>
                                        <div class="dia">
                                            09
                                        </div>
                                        <div class="anio">
                                            2021
                                        </div>
                                    </div>
                                </div>
                                <div class="col-8 fondoAzul">
                                    <div class="contenedor">
                                    <div class="col-12 notoSerifW">
                                <p class="mb-0" >Lorem ipsum dolor sit amet, consetetur</p>
                                <div class="btn-arrow btn-arrow-right btn-arrow-blanco">
                                    <a href="#">
                                        <i class="icon i-arrow-large-right"></i>
                                    </a>
                                </div>
                            </div>
                                    </div>
                                </div>
                              </div>
                          </div>
                      </div>

                      <!-- tarjetica eventos -->
                      <div class=" menosLeft col-12 d-none d-md-block">
                          <div class="tarjetaEvento">
                              <div class="row">
                                <div class="col-4 gris">
                                    <div class="contenedor text-center">
                                        <div class="mes">
                                            May
                                        </div>
                                        <div class="dia">
                                            09
                                        </div>
                                        <div class="anio">
                                            2021
                                        </div>
                                    </div>
                                </div>
                                <div class="col-8 fondoAzul">
                                    <div class="contenedor">
                                    <div class="col-12 notoSerifW">
                                <p class="mb-0" >Lorem ipsum dolor sit amet, consetetur</p>
                                <div class="btn-arrow btn-arrow-right btn-arrow-blanco">
                                    <a href="#">
                                        <i class="icon i-arrow-large-right"></i>
                                    </a>
                                </div>
                            </div>
                                    </div>
                                </div>
                              </div>
                          </div>
                      </div>

                      <!-- tarjetica eventos -->
                      <div class=" menosLeft col-12 d-none d-md-block">
                          <div class="tarjetaEvento">
                              <div class="row">
                                <div class="col-4 gris">
                                    <div class="contenedor text-center">
                                        <div class="mes">
                                            May
                                        </div>
                                        <div class="dia">
                                            09
                                        </div>
                                        <div class="anio">
                                            2021
                                        </div>
                                    </div>
                                </div>
                                <div class="col-8 fondoAzul">
                                    <div class="contenedor">
                                    <div class="col-12 notoSerifW">
                                <p class="mb-0" >Lorem ipsum dolor sit amet, consetetur</p>
                                <div class="btn-arrow btn-arrow-right btn-arrow-blanco">
                                    <a href="#">
                                        <i class="icon i-arrow-large-right"></i>
                                    </a>
                                </div>
                            </div>
                                    </div>
                                </div>
                              </div>
                          </div>
                      </div>
                  </div>
                  
              </div>
              
          </div>
          
          <div class="row">
                      <div class="ancho w-100">
                          <!-- paginador morado -->
                        <div class="c-paginador c-paginador-morado d-flex align-items-center derecha">
                            <div class="arrow">
                            <button role="button">
                                <i class="icon i-arrow-left"></i>
                            </button>
                            </div>
                            <!-- boton número 1 -->
                            <div class="btn-circulo btn-circulo-morado">
                            <button role="button" value="1">1</button>
                            </div>
                            <!-- boton número 2 -->
                            <div class="btn-circulo btn-circulo-morado">
                            <button role="button" value="2">2</button>
                            </div>
                            <!-- boton número 3 -->
                            <div class="btn-circulo btn-circulo-morado">
                            <button role="button" value="3">3</button>
                            </div>
                            <!-- boton número 4 -->
                            <div class="btn-circulo btn-circulo-morado">
                            <button role="button" value="4">4</button>
                            </div>
                            <div class="arrow">
                            <button role="button">
                                <i class="icon i-arrow-right"></i>
                            </button>
                            </div>
                        </div>
                      </div>
                  </div>

      </div>
      <div class="b-height30"></div>
      
    </div><!-- 80% =======-->
  </div><!-- fin container =======-->
  <div class="b-height60"></div>
</section>


<!-- formulario -->
<section class="formulario" style="position: relative;">
    <div class="contaimgbackN">
        <div class="row">
            <div class="col-xl-5 img-back">
                <img src="assets/img/noticiasyeventos/imag_fondo_fotos/back-amarillo.png" class="img-fluid">
            </div>
        </div>
    </div>
    <div class="container">
        <div class="row">
            <div class="col-md-5">
                <img src="assets/img/noticiasyeventos/imag_noti_eventos/naranjas.jpg" alt="" class="w-100 ">
            </div>
            <div class="col-md-7">
                <div class="formato-form">
                    <div class="titulo">
                        Para recibir + noticias regístrese
                    </div>

                </div>

                <form id="form" method="post">

                    <div class="formgroup" id="name-form">
                        <label for="name">Nombre*</label>
                        <input type="text" id="name" name="name" required/>
                    </div>

                    <div class="formgroup" id="email-form">
                        <label for="email">Correo*</label>
                        <input type="email" id="email" name="email"required />
                    </div>

                    <div class="formgroup" id="empresa-form">
                        <label for="empresa">Empresa*</label>
                        <input type="empresa" id="empresa" name="empresa"required />
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="formgroup" id="-form">
                                <label for="">Celular*</label>
                                <input type="" id="" name="" required/>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="formgroup" id="-form">
                                <label for="">Ocupación*</label>
                                <input type="" id="" name="" required/>
                            </div>
                        </div>
                        <div class="col-md-6">
                            
                            <div class="formgroup" id="-form">
                                <label for="">Ciudad*</label>
                                <select name="ciudad">
                                    <option value="1">Bogotá</option> 
                                    <option value="2">Quito</option>
                                </select>
                                <i></i>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="formgroup" id="-form">
                                <label for="">País*</label>
                                <select name="pais">
                                    <option value="1">Colombia</option> 
                                    <option value="2">Ecuador</option>
                                </select>
                                <i></i>
                            </div>
                        </div>
                    </div>

                    
                    <div class="row mt-2">
                    <div class="col-md-6 checkb">
                    <label class="container">He leido y acepto las políticas de tratamiento de datos
  <input type="checkbox" name="radio" required>
  <span class="checkmark"></span>
</label>
                    </div>
                    <div class="col-md-5">
                        <!-- boton ver más/menos verde -->
                        <div class="btn-rectangulo btn-rectangulo-verde">
                            <a href="#">
                                <span>Registrarse</span>
                                <i class="icon i-arrow-large-right"></i>
                            </a>
                        </div>
                    </div>                        
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="b-height60"></div>

</section>

<!-- Afiliese  -->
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
            <a href="#" class="boton2"> <img src="assets/img/Grupo 4616.png"></a>
          </div>
        </div>
      </div>
      <img src="<?php $banners->MoveNext(); echo $banners->fields["img"]; ?> "  class="back-imgboot">
    </div>
    </div>
</section>

