<?php
$banners = $db->Execute("SELECT * FROM bannersHome WHERE seccion=11");
$rssql = $db->Execute("SELECT * FROM contenidos WHERE seccion=11");
$archivosgenerales = $db->Execute("SELECT * FROM archivosGenerales WHERE seccion=11");
$configuraciones = $db->Execute("SELECT * FROM configuraciones WHERE id=14");
$rssqlnuevo = $db->Execute("SELECT * FROM contenidos WHERE seccion=11 AND estado=1 AND nuevocontenido=1");
?>
<!-- fnfh -->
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


     <iframe src="<?php echo $vinculopse; ?>" frameborder="0"  height="500px" width="100%"></iframe>
