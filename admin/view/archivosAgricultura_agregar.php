<h4><?php echo __("Nuevo Archivo Agricultura"); ?></h4>

<form id="archivosAgricultura-agregando" name="archivosAgricultura-agregando" class="form-horizontal" method="post" action="<?php echo PATO; ?>archivosAgricultura/agregando/" enctype="multipart/form-data">

    <div class="row">
        <div class="col-12">&nbsp;</div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="form-group row">
                <label for="titulo" class="col-3"><?php echo __("Titulo"); ?></label>
                <div class="col-7"><input id="nombre" name="nombre" type="text" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Titulo"); ?>" required /></div>
            </div>

            <div class="form-group row">
                <label for="archivo" class="col-3"><?php echo __("Archivo"); ?></label>
                <div class="col-9"><input type="file" id="archivo" name="archivo" accept=".pdf,.doc,.docx,.xls,.xlsx" /></div>
            </div>

            <div class="form-group row">
                <label for="titulo" class="col-3"><?php echo __("Vinculo"); ?></label>
                <div class="col-7"><input id="vinculo" name="vinculo" type="text" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Vinculo"); ?>" /></div>
            </div>

            <div class="form-group row">
                <label for="img" class="col-3"><?php echo __("Imagen"); ?></label>
                <div class="col-6"><input type="file" id="img" name="img" accept="image/*" /></div>
            </div>

            <div class="form-group row">
                <label for="seccion" class="col-3"><?php echo __("Sección"); ?></label>
                <div class="col-7">
                    <select id="seccion" name="seccion" class="form-control">
                        <option value="bioinsumos">Bioinsumos</option>
                        <!-- Agrega aquí más opciones si lo deseas -->
                    </select>
                </div>
            </div>

            <div class="form-group row">
                <label for="estado" class="col-3"><?php echo __("Estado"); ?></label>
                <div class="col-7">
                    <select name="estado" id="estado" class="custom-select">
                        <option value="1"><?php echo __("Activo"); ?></option>
                        <option value="0"><?php echo __("Inactivo"); ?></option>
                    </select>
                </div>
            </div>

            <div class="form-group row">
                <div class="col-10">
                    <button type="submit" class="btn btn-primary"><?php echo __("Guardar"); ?></button>
                    <a href="<?php echo PATO; ?>archivosAgricultura/" class="btn btn-default"><?php echo __("Cancelar"); ?></a>
                </div>
            </div>
        </div>
    </div>
</form> 