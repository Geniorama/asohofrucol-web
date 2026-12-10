<style>
  .select2-container--default .select2-selection--multiple .select2-selection__choice {

    background-color: #427bff !important;

  }
</style>
<section class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1><?php echo __("Editar Perfil"); ?></h1>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="<?php echo PATO; ?>">Home</a></li>
          <li class="breadcrumb-item"><a href="<?php echo PATO . MODULO . '/'; ?>">Administradores</a></li>
          <li class="breadcrumb-item active">Editar Administrador</li>
        </ol>
      </div>
    </div>
  </div>
</section>

<div class="container-fluid">

  <div class="row justify-content-center">
    <div class="col-9">
      <form id="admins-editando" name="admins-editando" class="form-horizontal" method="post" action="<?php echo PATO; ?>perfiles/editando/<?php echo $this->valor[0]; ?>/" enctype="multipart/form-data">

        <div class="form-group row">
          <label for="nombre" class="col-3"><?php echo __("Nombre"); ?></label>
          <div class="col-9"><input id="nombre" name="nombre" value="<?php echo $sale->fields["nombre"] ?>" type="text" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Nombre"); ?>" required /></div>
        </div>



        <div class="form-group row">
          <label for="estado" class="col-3"><?php echo __("Privilegios"); ?></label>
          <div class="col-9"> <select name="privilegios[]" id="privilegios" multiple class="form-control select2">
              <option value="leytrasparencia" <?php if ($sale->fields["leytrasparencia"] == 1) { ?> selected <?php } ?>>Ley de transparencia </option>
              <option value="contactenos" <?php if ($sale->fields['contactenos'] == 1) { ?> selected <?php } ?>>Contactenos, </option>
              <option value="trabaje" <?php if ($sale->fields['trabaje'] == 1) { ?> selected <?php } ?>>Trabaje con nosotros,</option>
              <option value="fnfh" <?php if ($sale->fields['fnfh'] == 1) { ?> selected <?php } ?>>FNFH</option>
              <option value="recaudo" <?php if ($sale->fields['recaudo'] == 1) { ?> selected <?php } ?>>Recaudo</option>
              <option value="quienes" <?php if ($sale->fields['quienes'] == 1) { ?> selected <?php } ?>>Quienes somos </option>
              <option value="noticias" <?php if ($sale->fields['noticias'] == 1) { ?> selected <?php } ?>>Noticias y Eventos </option>
              <option value="pqrs" <?php if ($sale->fields['pqrs'] == 1) { ?> selected <?php } ?>>Pqrs</option>
              <option value="biblioteca" <?php if ($sale->fields['biblioteca'] == 1) { ?> selected <?php } ?>>Biblioteca</option>
              <option value="comasano" <?php if ($sale->fields['comasano'] == 1) { ?> selected <?php } ?>>Coma sano</option>
              <option value="amigos" <?php if ($sale->fields['amigos'] == 1) { ?> selected <?php } ?>> Los Amigos del FNFH </option>
              <option value="proyectos" <?php if ($sale->fields['proyectos'] == 1) { ?> selected <?php } ?>> Proyectos </option>
              <option value="contenidos" <?php if ($sale->fields['contenidos'] == 1) { ?> selected <?php } ?>> Contenidos Generales </option>
              <option value="home" <?php if ($sale->fields['home'] == 1) { ?> selected <?php } ?>> Home </option>
              <option value="pnfh" <?php if ($sale->fields['pnfh'] == 1) { ?> selected <?php } ?>> PNFH </option>
              <option value="certificados" <?php if ($sale->fields['certificados'] == 1) { ?> selected <?php } ?>> Certificados </option>
              <option value="contabilidad" <?php if ($sale->fields['contabilidad'] == 1) { ?> selected <?php } ?>> Contabilidad </option>
              <option value="generales" <?php if ($sale->fields['generales'] == 1) { ?> selected <?php } ?>>Ajustes Generales </option>
              <option value="atropical" <?php if ($sale->fields['atropical'] == 1) { ?> selected <?php } ?>>Agricultura Tropical </option>

            </select></div>
        </div>



        <div class="form-group row">
          <label for="estado" class="col-3"><?php echo __("Editor"); ?></label>
          <div class="col-9"> <select name="editor" id="editor">
              <option value="2" <?php if ($sale->fields['editor'] == 2) {
                                  echo "selected";
                                } ?>>No</option>
              <option value="1" <?php if ($sale->fields['editor'] == 1) {
                                  echo "selected";
                                } ?>>Si</option>

            </select></div>
        </div>
        <div class="form-group row">
          <label for="estado" class="col-3"><?php echo __("Creador"); ?></label>
          <div class="col-9"> <select name="creador" id="creador">
              <option value="2" <?php if ($sale->fields['creador'] == 2) {
                                  echo "selected";
                                } ?>>No</option>
              <option value="1" <?php if ($sale->fields['creador'] == 1) {
                                  echo "selected";
                                } ?>>Si</option>

            </select></div>
        </div>


        <div class="form-group row">
          <label for="estado" class="col-3"><?php echo __("Tiempo Limite Edicion Nuevo Contenido"); ?></label>
          <div class="col-9"> <select name="edicion_tiempo" id="edicion_tiempo">
              <option value="0" <?php if ($sale->fields['edicion_tiempo'] == 0) {
                                  echo "selected";
                                } ?>>Sin Limite</option>
              <option value="2" <?php if ($sale->fields['edicion_tiempo'] == 2) {
                                  echo "selected";
                                } ?>>2H</option>
              <option value="5" <?php if ($sale->fields['edicion_tiempo'] == 5) {
                                  echo "selected";
                                } ?>>5H</option>
              <option value="10" <?php if ($sale->fields['edicion_tiempo'] ==  10) {
                                    echo "selected";
                                  } ?>>10H</option>
              <option value="24" <?php if ($sale->fields['edicion_tiempo'] == 24) {
                                    echo "selected";
                                  } ?>>24H</option>
              <option value="48" <?php if ($sale->fields['edicion_tiempo'] == 48) {
                                    echo "selected";
                                  } ?>>48H</option>


            </select></div>
        </div>

        <div class="form-group row">
          <div class="col-12"><button type="submit" class="btn btn-primary btn-block" data-loading-text="Verificando..." style="margin-top:10px;"><i class="fas fa-save"></i>&nbsp;&nbsp;<?php echo __("Guardar"); ?></button></div>
        </div>

      </form>
    </div>
  </div>

</div>
<script language="javascript" type="application/javascript">
  var pavem = 0;
  $(function() {
    $("#admins-editando").submit(function() {
      var err = 0;
      $(".is-invalid").removeClass("is-invalid");
      $(".popover").hide();
      $("[type=submit]").button("loading");
      if ($("#nombre").val() == "") {
        if (err == 0) $("#nombre").focus();
        err++;
        $("#nombre").addClass("is-invalid").popover("show").parent("div").addClass("is-invalid");
      }

      if (err == 0) {
        return true;
      } else {
        $("[type=submit]").button("reset");
        return false;
      }
    });
  });
</script>
<script>
  $('.select2').select2();
</script>