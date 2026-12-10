<style>
  .select2-container--default .select2-selection--multiple .select2-selection__choice {

    background-color: #427bff !important;

  }
</style>
<section class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1><?php echo __("Nuevo Perfil"); ?></h1>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="<?php echo PATO; ?>">Home</a></li>
          <li class="breadcrumb-item"><a href="<?php echo PATO . MODULO . '/'; ?>">Administradores</a></li>
          <li class="breadcrumb-item active">Agregar Perfil</li>
        </ol>
      </div>
    </div>
  </div>
</section>

<div class="container-fluid">

  <div class="row justify-content-center">
    <div class="col-9">
      <form id="admins-agregando" name="admins-agregando" class="form-horizontal" method="post" action="<?php echo PATO; ?>perfiles/agregando/" enctype="multipart/form-data">

        <div class="form-group row">
          <label for="nombre" class="col-3"><?php echo __("Nombre"); ?></label>
          <div class="col-9"><input id="nombre" name="nombre" type="text" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Nombre"); ?>" required /></div>
        </div>



        <div class="form-group row">
          <label for="estado" class="col-3"><?php echo __("Privilegios"); ?></label>
          <div class="col-9"> <select name="privilegios[]" id="privilegios" multiple class="form-control select2">
              <option value="leytrasparencia">Ley de transparencia </option>
              <option value="contactenos">Contactenos </option>
              <option value="trabaje">Trabaje con nosotros</option>
              <option value="fnfh">FNFH</option>
              <option value="recaudo">Recaudo</option>
              <option value="quienes">Quienes somos </option>
              <option value="noticias">Noticias y Eventos</option>
              <option value="pqrs">Pqrs</option>
              <option value="biblioteca">Biblioteca</option>
              <option value="comasano">Coma sano</option>
              <option value="amigos"> Los Amigos del FNFH </option>
              <option value="proyectos"> Proyectos </option>
              <option value="contenidos"> Contenidos Generales </option>
              <option value="home"> Home </option>
              <option value="pnfh"> PNFH </option>
              <option value="certificados"> Certificados </option>
              <option value="contabilidad"> Contabilidad </option>
              <option value="generales">Ajustes Generales </option>
            </select></div>
        </div>

        <div class="form-group row">
          <label for="estado" class="col-3"><?php echo __("Editor"); ?></label>
          <div class="col-9"> <select name="editor" id="editor">
              <option value="2">No</option>
              <option value="1">Si</option>

            </select></div>
        </div>
        <div class="form-group row">
          <label for="estado" class="col-3"><?php echo __("Creador"); ?></label>
          <div class="col-9"> <select name="creador" id="creador">
              <option value="2">No</option>
              <option value="1">Si</option>

            </select></div>
        </div>
        <div class="form-group row">
          <label for="estado" class="col-3"><?php echo __("Tiempo Limite Edicion Nuevo Contenido"); ?></label>
          <div class="col-9"> <select name="edicion_tiempo" id="edicion_tiempo">
              <option value="0">Sin Limite</option>
              <option value="2">2H</option>
              <option value="5">5H</option>
              <option value="10">10H</option>
              <option value="24">24H</option>
              <option value="48">48H</option>


            </select></div>
        </div>
        <div class="form-group row">
          <div class="col-12"><button type="submit" class="btn btn-primary btn-block" data-loading-text="Verificando..." style="margin-top:10px;"><i class="fas fa-save"></i>&nbsp;&nbsp;<?php echo __("Guardar"); ?></button></div>
        </div>

      </form>
    </div>
  </div>

</div>
<script>
  $('.select2').select2();
</script>
<script>
  var pavem = 0;
  $(function() {
    $("#admins-agregando").submit(function() {
      var err = 0;
      $(".is-invalid").removeClass("is-invalid");
      $(".popover").hide();
      $("[type=submit]").button("loading");

      if (err == 0) {
        return true;
      } else {
        $("[type=submit]").button("reset");
        return false;
      }
    });
  });
</script>