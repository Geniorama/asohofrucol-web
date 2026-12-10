<div class="container-fluid">
<div class="container px-0 py-2">
	<div class="row p-0 m-0">
		<div class="col-12 p-0 m-0">


<div class="row marmen">
	<div class="col my-4"><h1 class="text-amo"><?php echo __("Accede para publicar"); ?></h1></div>
</div>

<div class="row justify-content-md-center">
	<div class="col-12 col-md-6 mb-3">
		<form method="post" action="<?php echo PATO; ?>entrada/entrando/" name="entrada-entrada" id="entrada-entrada">
			<h1><?php echo __("Entrada"); ?></h1>
			<div class="input-group mb-3">
				<div class="input-group-prepend"><span class="input-group-text"><i class="fa fa-envelope fa-fw" aria-hidden="true"></i></span></div>
				<input type="email" class="form-control" id="username" name="username" placeholder="<?php echo __("EMail"); ?>" required />
				<div class="invalid-feedback"><?php echo __("Por favor escriba su EMail"); ?></div>
			</div>
			<div class="input-group mb-3">
				<div class="input-group-prepend"><span class="input-group-text"><i class="fa fa-key fa-fw" aria-hidden="true"></i></span></div>
				<input type="password" class="form-control" id="password" name="password" placeholder="<?php echo __("Clave"); ?>" required />
				<div class="invalid-feedback"><?php echo __("Por favor escriba su Clave"); ?></div>
			</div>
			<div class="row">
				<div class="col-6"><button id="btentrar" type="submit" class="btn btn-block bg-ama text-amo"><i class="fa fa-sign-in" aria-hidden="true"></i> <?php echo __("Entrar"); ?></button></div>
				<div class="col-6"><a href="JavaScript:;" class="btn btn-secondary btn-block" onclick="olvidoclc('<?php echo PATO; ?>entrada/olvidoclave/')"><?php echo __("Olvide mi clave"); ?></a></div>
			</div>
			<input type="hidden" name="desde" id="desde" value="<?php echo MODULO; ?>" />
			<input type="hidden" id="grca" name="g-recaptcha-response" />
		</form>
	</div>
	<div class="col-12 col-md-6">
		<h1><?php echo __("Registro"); ?></h1>
		<p><?php echo __("Tambien puede con sus datos"); ?> <a href="<?php echo PATO; ?>entrada/registro/" class="btn btn-block bg-ama text-amo"><?php echo __("Registrarse aqui"); ?> <i class="fa fa-user fa-fw" aria-hidden="true"></i></a>
		<div>
			<hr />
			<h2><?php echo __("Entrada con Facebook"); ?></h2>
			<a href="<?php echo htmlspecialchars($loginUrl); ?>"><img src="/img/fb-login-es.png" alt="FaceBook" /></a>
		</div>
	</div>
</div>

<script type="text/javascript">
var pavem=0;
$(function(){
	//$('#username').focus();
	$('#entrada-entrada').submit(function(){var err=0;$('#errcaptcha').hide();
		$("#btenvio").html('<?php echo __('Entrando...'); ?> <i class="fa fa-circle-o-notch fa-spin"></i>');
		$('.is-invalid').removeClass('is-invalid');
		if($('#username').val()==''){$('#username').addClass('is-invalid');if(err==0)$('#username').focus();err++;}
		if($('#password').val()==''){$('#password').addClass('is-invalid');if(err==0)$('#password').focus();err++;}
		//if(grecaptcha.getResponse(grcaptcha)==""){$('#errcaptcha').show();err++;}
		if(err==0){return true;}else{$("#btentrar").html('<i class="fa fa-sign-in" aria-hidden="true"></i> <?php echo __("Entrar"); ?>');return false;}
	});
});
grecaptcha.ready(function(){grecaptcha.execute('<?php echo GOOGLE_CLAVE_SITIO_V3; ?>',{action:'login'}).then(function(token){$('#grca').val(token);$('#btregistro').removeAttr('disabled');});});
</script>



		</div>
	</div>
</div>
</div>
