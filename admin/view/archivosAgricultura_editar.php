<div class="px-5">
    <h4><?php echo __("Editar Archivo Agricultura"); ?></h4>

    <form id="archivosAgricultura-editando" name="archivosAgricultura-editando" class="form-horizontal" method="post" action="<?php echo PATO; ?>archivosAgricultura/editando/<?php echo $sale->fields["id"]; ?>/" enctype="multipart/form-data">

        <div class="row">
            <div class="col-12">&nbsp;</div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="form-group row">
                    <label for="titulo" class="col-3"><?php echo __("Titulo"); ?></label>
                    <div class="col-7"><input id="nombre" name="nombre" type="text" class="form-control" value="<?php echo $sale->fields["nombre"]; ?>" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Titulo"); ?>" required /></div>
                </div>

                <div class="form-group row">
                    <label for="archivo" class="col-3"><?php echo __("Archivo"); ?></label>
                    <div class="col-9">
                        <?php if (!empty($sale->fields["archivo"])) { ?>
                            <div class="mb-2">
                                <a href="<?php echo PATO; ?>archivosAgricultura/descargar/<?php echo $sale->fields["id"]; ?>/archivo/" class="btn btn-sm btn-info">
                                    <i class="fas fa-download"></i> <?php echo __("Descargar Archivo Actual"); ?>
                                </a>
                            </div>
                        <?php } ?>
                        <input type="file" id="archivo" name="archivo" accept=".pdf,.doc,.docx,.xls,.xlsx" />
                        <small class="form-text text-muted"><?php echo __("Dejar en blanco para mantener el archivo actual"); ?></small>
                    </div>
                </div>

                <div class="form-group row">
                    <label for="titulo" class="col-3"><?php echo __("Vinculo"); ?></label>
                    <div class="col-7"><input id="vinculo" name="vinculo" type="text" class="form-control" value="<?php echo $sale->fields["vinculo"]; ?>" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Vinculo"); ?>" /></div>
                </div>

                <div class="form-group row">
                    <label for="img" class="col-3"><?php echo __("Imagen"); ?></label>
                    <div class="col-6">
                        <?php if (!empty($sale->fields["img"])) { ?>
                            <div class="mb-2">
                                <img src="<?php echo PATO; ?>uploads/archivosAgricultura/<?php echo $sale->fields["img"]; ?>" alt="<?php echo $sale->fields["nombre"]; ?>" class="img-thumbnail" style="max-width: 200px;">
                            </div>
                        <?php } ?>
                        <input type="file" id="img" name="img" accept="image/*" />
                        <small class="form-text text-muted"><?php echo __("Dejar en blanco para mantener la imagen actual"); ?></small>
                    </div>
                </div>

                <div class="form-group row">
                    <label for="seccion" class="col-3"><?php echo __("Sección"); ?></label>
                    <div class="col-7">
                        <select id="seccion" name="seccion" class="form-control">
                            <option value="bioinsumos" <?php if($sale->fields['seccion'] == 'bioinsumos') echo 'selected'; ?>>Bioinsumos</option>
                            <!-- Agrega aquí más opciones si lo deseas -->
                        </select>
                    </div>
                </div>

                <div class="form-group row">
                    <label for="estado" class="col-3"><?php echo __("Estado"); ?></label>
                    <div class="col-7">
                        <select name="estado" id="estado" class="custom-select">
                            <option value="1" <?php echo ($sale->fields["estado"] == 1) ? "selected" : ""; ?>><?php echo __("Activo"); ?></option>
                            <option value="0" <?php echo ($sale->fields["estado"] == 0) ? "selected" : ""; ?>><?php echo __("Inactivo"); ?></option>
                        </select>
                    </div>
                </div>

                <div class="form-group row">
                    <div class="col-10">
                        <button type="submit" class="btn btn-primary"><?php echo __("Guardar Cambios"); ?></button>
                        <a href="<?php echo PATO; ?>archivosAgricultura/" class="btn btn-default"><?php echo __("Cancelar"); ?></a>
                    </div>
                </div>
            </div>
        </div>
    </form> 
</div>