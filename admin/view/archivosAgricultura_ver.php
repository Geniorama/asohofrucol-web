<h4><?php echo __("Ver Archivo Agricultura"); ?></h4>

<div class="row">
    <div class="col-12">&nbsp;</div>
</div>

<div class="row">
    <div class="col-12">
        <div class="form-group row">
            <label class="col-3"><?php echo __("Titulo"); ?></label>
            <div class="col-7"><?php echo $sale["nombre"]; ?></div>
        </div>

        <?php if (!empty($sale["archivo"])) { ?>
            <div class="form-group row">
                <label class="col-3"><?php echo __("Archivo"); ?></label>
                <div class="col-7">
                    <a href="<?php echo PATO; ?>archivosAgricultura/descargar/<?php echo $sale["id"]; ?>/archivo/" class="btn btn-info">
                        <i class="fas fa-download"></i> <?php echo __("Descargar Archivo"); ?>
                    </a>
                </div>
            </div>
        <?php } ?>

        <?php if (!empty($sale["vinculo"])) { ?>
            <div class="form-group row">
                <label class="col-3"><?php echo __("Vinculo"); ?></label>
                <div class="col-7">
                    <a href="<?php echo $sale["vinculo"]; ?>" target="_blank"><?php echo $sale["vinculo"]; ?></a>
                </div>
            </div>
        <?php } ?>

        <?php if (!empty($sale["img"])) { ?>
            <div class="form-group row">
                <label class="col-3"><?php echo __("Imagen"); ?></label>
                <div class="col-7">
                    <img src="<?php echo PATO; ?>uploads/archivosAgricultura/<?php echo $sale["img"]; ?>" alt="<?php echo $sale["nombre"]; ?>" class="img-thumbnail" style="max-width: 300px;">
                </div>
            </div>
        <?php } ?>

        <div class="form-group row">
            <label class="col-3"><?php echo __("Estado"); ?></label>
            <div class="col-7">
                <?php if ($sale["estado"] == 1) { ?>
                    <span class="badge badge-success"><?php echo __("Activo"); ?></span>
                <?php } else { ?>
                    <span class="badge badge-danger"><?php echo __("Inactivo"); ?></span>
                <?php } ?>
            </div>
        </div>

        <div class="form-group row">
            <div class="col-10">
                <a href="<?php echo PATO; ?>archivosAgricultura/editar/<?php echo $sale["id"]; ?>/" class="btn btn-primary"><?php echo __("Editar"); ?></a>
                <a href="<?php echo PATO; ?>archivosAgricultura/" class="btn btn-default"><?php echo __("Volver"); ?></a>
            </div>
        </div>
    </div>
</div> 