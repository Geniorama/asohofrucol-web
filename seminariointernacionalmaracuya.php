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

  <!-- <div class="b-height30"></div> -->
  <img src="<?php echo $banners->fields["img"]; ?>" class="d-none d-md-block w-100">
  <img src="<?php echo $banners->fields["img"]; ?>" class="d-md-none w-100">
</section>
<!-- menu -->
<!-- titulo -->

<!-- Eventos -->
<section>
  <a id="eventos"></a>
  <div class="container">
    <div class="b-width80 box-center">
      <div class="intitulo middle">
        <img src="assets/img/fnfh/titulo02.png" class="img-fluid"> 
        <div class="texto pt-md-3">     <h2 class="col3azul">Seminario internacional de maracuyá</h2>     
          <!-- -->
          <div class="row">
            <div class="col-sm-6">
              <div class="b-height10"></div>
              <h2 class="col3azul"></h2>
            </div>
            <div class="col-sm-6">
              <div class="b-height10"></div>
              <p class="textparrafo">
                
              </p>
            </div>
          </div>

   
        </div> <iframe width="1440px" height= "2250px"src="https://forms.office.com/Pages/ResponsePage.aspx?id=zfn1k32xd0eRJ_Yfpqy-WtKla8V7K5tAtbF1u3QqskFUQkJONE9MUTVUNEJKRDNTUE5JRlE2QlZQUS4u&embed=true" frameborder= "0" marginwidth= "0" marginheight= "0" style= "border: none; max-width:110%; max-height:800vh" allowfullscreen webkitallowfullscreen mozallowfullscreen msallowfullscreen> </iframe>
        <div class="baGris except">
                                    <p class="texto-gris">Granada Meta</p>
                                    <p class="nombre">Seminario Internacional de maracuyá</p>
                                    <p class="descripcion">El objetivo de esta jornada académica es socializar y divulgar los conocimientos en la producción, comercialización y administración de maracuyá, de cara al mejoramiento productivo y competitivo de la cadena.p>
                                    <div class="datos">
										<div class="space-around"><span><img src="assets/img/hoja-morada.png" class="img-fluid mini"> Cofrem Ariari</span></div>
                                        <div class="space-around"><span><img src="assets/img/hoja-morada.png" class="img-fluid mini"> 16 de junio de 2022</span></div>
                                        <div class="space-around"><span><img src="assets/img/hoja-morada.png" class="img-fluid mini"> 8 a 5 p.m.</span></div>
                                    </div>
                                   
                                </div>
		<div class="row mt-5">
              <div class="col-md-8">
                <div class="event">
                        <div class="row">
                           
                        </div>
                    </div>
              </div>
              <div class="col-md-4">

                  
              </div>
              
          </div>

      <div class="b-height30"></div>
      
    </div><!-- 80% =======-->
  </div><!-- fin container =======-->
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
       
          </div>
        </div>
      </div>
      <img src="<?php $banners->MoveNext(); echo $banners->fields["img"]; ?> "  class="back-imgboot">
    </div>
    </div>
</section>

