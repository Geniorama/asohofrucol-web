<?php
$desde = (isset($_GET['k']) && !empty($_GET['k']))?$_GET['k']*3:6;
$sql = "
	SELECT *
	FROM mrurales
	ORDER by id DESC
	OFFSET ".$desde." ROWS
	FETCH NEXT 3 ROWS ONLY
";
$mrurales = $db->Execute($sql);
if(!$mrurales->EOF){
?>
		<div class="row justify-content-center align-items-center py-3">
			<div class="col-4 col-lg-3"><img src="<?php echo $mrurales->fields["img"] ?>" class="img-fluid px-lg-3" alt="<?php echo $mrurales->fields["alt"] ?>" /></div>
			<?php $mrurales->MoveNext(); ?>
			<div class="col-4 col-lg-3"><img src="<?php echo $mrurales->fields["img"] ?>" class="img-fluid px-lg-3" alt="<?php echo $mrurales->fields["alt"] ?>" /></div>
			<?php $mrurales->MoveNext(); ?>
			<div class="col-4 col-lg-3"><img src="<?php echo $mrurales->fields["img"] ?>" class="img-fluid px-lg-3" alt="<?php echo $mrurales->fields["alt"] ?>" /></div>
		</div>
		<div class="row justify-content-center align-items-center py-3">
			<?php $mrurales->MoveNext(); ?>
			<div class="col-4 col-lg-3"><img src="<?php echo $mrurales->fields["img"] ?>" class="img-fluid px-lg-3" alt="<?php echo $mrurales->fields["alt"] ?>" /></div>
			<?php $mrurales->MoveNext(); ?>
			<div class="col-4 col-lg-3"><img src="<?php echo $mrurales->fields["img"] ?>" class="img-fluid px-lg-3" alt="<?php echo $mrurales->fields["alt"] ?>" /></div>
			<?php $mrurales->MoveNext(); ?>
			<div class="col-4 col-lg-3"><img src="<?php echo $mrurales->fields["img"] ?>" class="img-fluid px-lg-3" alt="<?php echo $mrurales->fields["alt"] ?>" /></div>
		</div>
<?php }else{ ?>
		<p class="text-center py-5 my-5">No hay mas fotos para ver</p>
<script>
$(function(){
	$('#elbtvmax').hide();
});
</script>
<?php } ?>