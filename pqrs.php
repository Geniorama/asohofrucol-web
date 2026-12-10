<?php 
$paginanot = isset($_GET["paginanot"]) ? $_GET["paginanot"] : 1;
$paginaevento = isset($_GET["paginaevento"]) ? $_GET["paginaevento"] : 1;

$banners = $db->Execute("SELECT * FROM bannersHome WHERE seccion=8");   
$rssql = $db->Execute("SELECT * FROM contenidos WHERE seccion=8");
$noticias = $db->pageExecute("SELECT * FROM noticias ORDER BY fecha DESC", 12, $paginanot);
$eventos = $db->pageExecute("SELECT * FROM eventos ORDER BY fecha DESC", 6, $paginaevento);

$totalnoticias = $db->Execute("SELECT count(*) as total FROM noticias");
$totaleventos = $db->Execute("SELECT count(*) as total FROM eventos");
$total_paginasnot = ceil($totalnoticias->fields["total"] / 12);
$total_paginaseventos = ceil($totaleventos->fields["total"] / 6);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
  <style>
        .iframe-container {
            position: relative;
            width: 90%; /* Ajusta el ancho si es necesario */
            height: calc(250vh - 60px); /* Ajusta según la altura de tu menú */
            margin: 0 auto; /* Centra el contenedor horizontalmente */
            display: flex;
            justify-content: center;
        }
        .iframe-container iframe {
            width: 100%;
            height: 100%;
            border: none;
        }
        .accordion-button {
            cursor: pointer;
            margin: 5px;
            padding: 10px;
            text-align: center;
            background-color: #00B300;
            color: white;
            border: none;
            outline: none;
            width: auto;
            display: inline-block;
        }
        .accordion-button.active {
            background-color: #00b300;
            font-weight: bold;
            color: white;
        }
        .accordion-button:focus {
            outline: none;
        }
        .accordion-content {
            display: none;
            overflow: hidden;
            background-color: white;
        }
        .accordion-container {
            display: flex;
            justify-content: center;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

<div class="container-fluid mt-5">
    <div class="accordion-container">
        <button class="accordion-button" id="btnOne" onclick="showContent('contentOne', this)">Registre PQRS</button>
       <button class="accordion-button" id="btnTwo" onclick="showContent('contentTwo', this)">Consulte PQRS</button>
       <button class="accordion-button" id="btnTree" onclick="showContent('contentTree', this)">Consulte PQRS ANONIMAS</button> 
    </div>

    <div id="contentOne" class="accordion-content">
        <div class="iframe-container">
            <iframe src="https://sgdea.asohofrucol.com.co/clients/asohofrucol/process/pqrds-pag-web" frameborder="10"></iframe>
        </div>
    </div>
    <div id="contentTwo" class="accordion-content">
        <div class="iframe-container">
            <iframe src="https://sgdea.asohofrucol.com.co/clients/asohofrucol/search" frameborder="0"></iframe>
        </div>
    </div>
</div>
    <div id="contentTree" class="accordion-content">
        <div class="iframe-container">
            <iframe src="https://sgdea.asohofrucol.com.co/clients/asohofrucol/search-results-pqrs-anonimas?num_solicitud=&vigencia=&fecha_desde=&fecha_hasta=" frameborder="0"></iframe>
        </div>
    </div>
</div>


<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
<script>
    function showContent(contentId, button) {
        $('.accordion-content').hide(); // Hide all content
        $('#' + contentId).show(); // Show the selected content
        $('.accordion-button').removeClass('active'); // Remove active class from all buttons
        $(button).addClass('active'); // Add active class to the clicked button
    }

    // Show the first content by default
    $(document).ready(function() {
        showContent('contentOne', $('#btnOne'));
    });
</script>
</body>
</html>
