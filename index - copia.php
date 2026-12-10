<?php
error_reporting(0);
include("config.php"); ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">

  <!-- Bootstrap CSS -->
  <link href="assets/css/slick.css" rel="stylesheet">
  <link href="assets/css/slick-theme.css" rel="stylesheet">
  <link href="assets/css/bootstrap.min.css" rel="stylesheet">
  <!--<link href="assets/css/estilos-internas.css" rel="stylesheet">-->
  <link href="assets/css/todos.css" rel="stylesheet">
  <link href="assets/css/st-767.css" rel="stylesheet">
  <link href="assets/css/st-768-991.css" rel="stylesheet">
  <link href="assets/css/st-992-1024.css" rel="stylesheet">
  <link href="assets/css/st-1680-2000.css" rel="stylesheet">
  <link href="assets/css/st-2001-2500.css" rel="stylesheet">
  <link href="assets/css/st-2501.css" rel="stylesheet">
  <!--<link href="assets/css/st-767-int.css" rel="stylesheet">
  <link href="assets/css/st-768-991-int.css" rel="stylesheet">-->
  <link href="assets/css/new-style.css" rel="stylesheet">
  <link href="assets/css/buttons-style.css" rel="stylesheet">
  <link rel="stylesheet" href="css/jquery-jvectormap-2.0.5.css" type="text/css" media="screen" />
  <link rel="stylesheet" href="js/select2/dist/css/select2.min.css">
  <!-- Bootstrap CSS Acordeon politicas -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://getbootstrap.com/docs/5.2/assets/css/docs.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/js/bootstrap.bundle.min.js"></script>
  
  <script src="assets/js/jquery-3.4.1.min.js"></script>
  <script src="assets/js/jquery-migrate-1.2.1.min.js"></script>

  <script type="text/javascript" src="assets/js/pdfmake/pdfmake.min.js"></script>

  <!-- Default font (Roboto) used by pdfmake-->
  <!--
  <script type="text/javascript" src="../libs/pdfmake/vfs_fonts.js"></script>
  -->
  <!-- Chinese font used by pdfmake-->
  <!--
  <script type="text/javascript" src="../libs/pdfmake/gbsn00lp_fonts.js"></script>
  -->

  <script type="text/javascript" src="assets/js/FileSaver/FileSaver.min.js"></script>
  <script type="text/javascript" src="assets/js/js-xlsx/xlsx.core.min.js"></script>

  <!-- For IE11 support include polyfills.umd.js before you include jspdf.umd.min.js and html2canvas.min.js
  <script type="text/javascript" src="../libs/jsPDF/polyfills.umd.js"></script>
  -->
  <script type="text/javascript" src="assets/js/jsPDF/jspdf.umd.min.js"></script>

  <script type="text/javascript" src="assets/js/html2canvas/html2canvas.min.js"></script>
    <script type="text/javascript" src="assets/js/tableExport.js"></script>
  <script src="js/jquery-jvectormap-2.0.5.min.js"></script>
  <script src="js/jquery-jvectormap-co-merc.js"></script>
  <script src="js/select2/dist/js/select2.full.min.js"></script>
  <script src="js/chart.js/Chart.js"></script>
  <script src="https://kit.fontawesome.com/7c01b05094.js" crossorigin="anonymous"></script>
  <title>Asohofrucol</title>
</head>
<body>
<?php if (CURRENT_FILE == 'menu.php') { ?>
<?php include(CURRENT_FILE); ?>
<?php } else { ?>                      
<?php include("header.php"); ?>
<?php include(CURRENT_FILE); ?>
<?php include("footer.php"); ?>
<?php } ?>
  <script src="assets/js/bootstrap.min.js"></script>
  <script src="assets/js/slick.min.js"></script>
  <script src="assets/js/carruseles.js"></script>
  <script src="assets/js/main.js"></script>
  <script src="assets/js/new-main.js"></script>
</body>

</html>