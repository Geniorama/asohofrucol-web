<div>
    <h4><?php echo __("Archivos Agricultura"); ?> <span class="badge badge-primary"><?php if (isset($sale->_numOfRows)) {
                                                                                        echo $sale->_numOfRows;
                                                                                    } else {
                                                                                        echo "0";
                                                                                    } ?></span></h4>

    <nav class="navbar navbar-default" role="navigation">
        <div class="navbar-header">
            <form action="<?php echo PATO; ?>archivosAgricultura/filtrar/" method="post" name="archivosAgricultura-filtrar" id="archivosAgricultura-filtrar" class="form-inline navbar-text">
                <div class="form-group">
                    <input id="nombre" name="nombre" placeholder="<?php echo __("Titulo"); ?>" type="text" value="<?php if (isset($_POST["nombre"]) && $_POST["nombre"] != "") {
                                                                                                                    echo $_POST["nombre"];
                                                                                                                } ?>" class="form-control" />
                    <select name="estado" id="estado" class="custom-select">
                        <option value="-1" <?php if (!isset($_POST["estado"]) || $_POST["estado"] == -1) { ?> selected="selected" <?php } ?>><?php echo __("Seleccione Estado"); ?></option>
                        <option value="1" <?php if (isset($_POST["estado"]) && $_POST["estado"] == 1) { ?> selected="selected" <?php } ?>><?php echo __("Activo"); ?></option>
                        <option value="0" <?php if (isset($_POST["estado"]) && $_POST["estado"] == 0) { ?> selected="selected" <?php } ?>><?php echo __("Inactivo"); ?></option>
                    </select>
                    <button type="submit" class="btn btn-primary"><?php echo __("Filtrar"); ?></button>
                    <a href="<?php echo PATO; ?>archivosAgricultura/agregar/" class="btn btn-success"><?php echo __("Agregar"); ?></a>
                </div>
            </form>
        </div>
    </nav>

    <?php if ($sale->EOF) { ?>
        <div class="row">
            <div class="col-12" align="left">
                <?php
                if ($msg == 1) echo __("No hay archivosAgricultura");
                if ($msg == 2) echo __("Para ver resultados por favor filtre primero");
                ?>
            </div>
        </div>
    <?php } else { ?>
        <div class="table-responsive">
            <table border="0" id="tb_sale_archivosAgricultura" class="table table-bordered table-striped table-hover table-condensed">
                <thead>
                    <tr>
                        <th align="left" valign="top"><?php echo __("Titulo"); ?></th>
                        <th align="left" valign="top"><?php echo __("Estado"); ?></th>
                        <th class="acciones" align="center" width="130"><?php echo __("Acciones"); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php while (!$sale->EOF) { ?>
                        <tr>
                            <td align="left" valign="top"><?php echo $sale->fields["nombre"]; ?></td>
                            <td align="left" valign="top"><?php echo ($sale->fields["estado"] == 1) ? __("Activo") : __("Inactivo"); ?></td>
                            <td align="center" valign="top">
                                <a href="<?php echo PATO; ?>archivosAgricultura/editar/<?php echo $sale->fields["id"]; ?>/" data-toggle="tooltip" title="<?php echo __("Editar"); ?>" class="btn btn-default"><i class="fas fa-edit"></i></a>
                                <a href="JavaScript:;" onClick="eliminararchivosAgricultura(<?php echo $sale->fields["id"]; ?>)" data-toggle="tooltip" title="<?php echo __("Eliminar"); ?>" class="btn btn-default"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                    <?php
                        $sale->MoveNext();
                    } ?>
                </tbody>
            </table>
        </div>
    <?php } ?>
</div>

<script type="application/javascript">
function eliminararchivosAgricultura(a) {
    confirma1('<?php echo iinterro() . __("Esta seguro de eliminar el archivo?"); ?>', '<?php echo __("Si"); ?>', 'eliminandoarchivosAgricultura', a)
}
function eliminandoarchivosAgricultura(a) {
    window.location.href = "<?php echo PATO; ?>archivosAgricultura/eliminar/" + a + "/";
}
</script> 