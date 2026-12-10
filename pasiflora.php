<script>
      document.addEventListener('DOMContentLoaded', () => { 

        //===
        // VARIABLES
        //===
        const DATE_TARGET = new Date('05/26/2022 08:01 AM');
        // DOM for render
        const SPAN_DAYS = document.querySelector('span#days');
        const SPAN_HOURS = document.querySelector('span#hours');
        const SPAN_MINUTES = document.querySelector('span#minutes');
        const SPAN_SECONDS = document.querySelector('span#seconds');
        // Milliseconds for the calculations
        const MILLISECONDS_OF_A_SECOND = 1000;
        const MILLISECONDS_OF_A_MINUTE = MILLISECONDS_OF_A_SECOND * 60;
        const MILLISECONDS_OF_A_HOUR = MILLISECONDS_OF_A_MINUTE * 60;
        const MILLISECONDS_OF_A_DAY = MILLISECONDS_OF_A_HOUR * 24

        //===
        // FUNCTIONS
        //===

        /**
        * Method that updates the countdown and the sample
        */
        function updateCountdown() {
            // Calcs
            const NOW = new Date()
            const DURATION = DATE_TARGET - NOW;
            const REMAINING_DAYS = Math.floor(DURATION / MILLISECONDS_OF_A_DAY);
            const REMAINING_HOURS = Math.floor((DURATION % MILLISECONDS_OF_A_DAY) / MILLISECONDS_OF_A_HOUR);
            const REMAINING_MINUTES = Math.floor((DURATION % MILLISECONDS_OF_A_HOUR) / MILLISECONDS_OF_A_MINUTE);
            const REMAINING_SECONDS = Math.floor((DURATION % MILLISECONDS_OF_A_MINUTE) / MILLISECONDS_OF_A_SECOND);
            // Thanks Pablo Monteserín (https://pablomonteserin.com/cuenta-regresiva/)

            // Render
            SPAN_DAYS.textContent = REMAINING_DAYS;
            SPAN_HOURS.textContent = REMAINING_HOURS;
            SPAN_MINUTES.textContent = REMAINING_MINUTES;
            SPAN_SECONDS.textContent = REMAINING_SECONDS;
        }

        //===
        // INIT
        //===
        updateCountdown();
        // Refresh every second
        setInterval(updateCountdown, MILLISECONDS_OF_A_SECOND);
    });
    </script>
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
<!-- Eventos -->
<section>
  <a id="eventos"></a>
  <div class="container">
    <div class="b-width80 box-center">
      <div class="intitulo middle">
        <img src="assets\img\noticiasyeventos\eventos.png" class="img-fluid">
		<h2 class="col3azul">Seminario internacional de pasifloras</h2> 
        <div class="texto pt-md-3">    
			
</div>      
    </div><!-- 80% =======-->
	</div>
  </div><!-- fin container =======-->
</section>
<!-- Noticias -->

<section class="bloq-sup" >
 <div class="container">

 

    <div class="imgfoot">
      <div class="container">
        <div class="anc85">
         
            <div class="texto-t">

              <p>La transmisión del evento comenzará en: </p>
              <span><span id="days"></span> días / <span id="hours"></span> horas /  <span id="minutes"></span> minutos / <span id="seconds"></span> segundos
            </span></div>
       
       
        </div>
      </div>
    
    </div>
  <iframe frameborder="0" width="1150" height="750"  
    src="https://www.youtube.com/channel/UC7t2SMRaySEMAQvyRPoP1Ug/live?autoplay=1&controls=0&showinfo=0&autohide=1">
  </iframe>
<iframe width="1150" height="750" src="https://www.youtube.com/channel/UC7t2SMRaySEMAQvyRPoP1Ug/live" frameborder="0" ></iframe>
<div id="ytplayer"></div>
<script>
// Load the IFrame Player API code asynchronously.
var tag = document.createElement('script');
tag.src = "https://www.youtube.com/player_api";
var firstScriptTag = document.getElementsByTagName('script')[0];
firstScriptTag.parentNode.insertBefore(tag, firstScriptTag);
// Replace the 'ytplayer' element with an <iframe> and
// YouTube player after the API code downloads.
var player;
function onYouTubePlayerAPIReady() {
    player = new YT.Player('ytplayer', {
        height: '750',
        width: '1150',
        videoId: 'JW5meKfy3fY',
        playerVars: {
            'autoplay': 1,
            'showinfo': 0,
            'controls': 0
        }
    });
}
</script>
</div>
</section>

<section>
  <div class="container-fluid sinespa">
    <div class="b-height15"></div>
	 <div class="b-height15"></div>
    <div class="imgfoot">
      <div class="container">
        <div class="anc85">
          <div class="box-texto-foot">
            <div class="texto-t">

            <!-- <span><?php $rssql->MoveNext(); echo $rssql->fields["titulo"]; ?></span>
              <p><?php echo $rssql->fields["subtitulo"]; ?></p>--> 
            </div>
       
          </div>
        </div>
      </div>
      <img src="<?php $banners->MoveNext(); echo $banners->fields["img"]; ?> "  class="back-imgboot">
    </div>
    </div>
</section>

<!-- Start of CuterCounter Code -->
<img src="https://www.cutercounter.com/hits.php?id=hrxacfxq&nd=6&style=48" border="0" alt="contador de visitas">
<!-- End of CuterCounter Code -->