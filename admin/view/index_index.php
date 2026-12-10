<!DOCTYPE html>
<html lang="en">

<head>
	<!-- Required meta tags -->
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">

	<!-- Bootstrap CSS -->
	<link href="../assets/css/slick.css" rel="stylesheet">
	<link href="../assets/css/slick-theme.css" rel="stylesheet">
	<link href="../assets/css/bootstrap.min.css" rel="stylesheet">
	<link href="../assets/css/new-style.css" rel="stylesheet">
	<!--<link href="../assets/css/estilos-internas.css" rel="stylesheet">-->
	<link href="../assets/css/todos.css" rel="stylesheet">
	<link href="../assets/css/st-767.css" rel="stylesheet">
	<link href="../assets/css/st-768-991.css" rel="stylesheet">
	<link href="../assets/css/st-992-1024.css" rel="stylesheet">
	<link href="../assets/css/st-1680-2000.css" rel="stylesheet">
	<link href="../assets/css/st-2001-2500.css" rel="stylesheet">
	<link href="../assets/css/st-2501.css" rel="stylesheet">
	<!--<link href="../assets/css/st-767-int.css" rel="stylesheet">
  <link href="../assets/css/st-768-991-int.css" rel="stylesheet">-->
	<link href="../assets/css/buttons-style.css" rel="stylesheet">
	<script src="../assets/js/jquery-3.4.1.min.js"></script>
	<script src="../assets/js/jquery-migrate-1.2.1.min.js"></script>

	<title>Login Asohofrucol</title>
</head>

<body>
	<header>
		<div class="BackintVerde1 menu-sup-login">
			<div class="container-fluid">
				<div class="row">
					<div class="col-lg-4 col-2"></div>
					<div class="col-lg-4 col-8">
						<img src="../assets/img/LOGOS - Blanco.png" class="logo img-fluid" alt="Logo">
					</div>
					<div class="col-lg-4 col-2"></div>
				</div>
			</div>
		</div>
	</header>

	<div class="row">
		<div class="col-sm-6">
			<div class="b-width80 box-center">
				<div class="b-height45"></div>
				<form id="form1" action="<?php echo PATO; ?>entrada/" method="post" class="form-contacto form-login">
					<div class="formgroup">
						<label for="username">Usuario</label>
						<input type="text" id="username" name="username" class="formconta" required>
					</div>

					<div class="b-height8"></div>

					<div class="formgroup">
						<label for="password">Contraseña</label>
						<div class="input_container">
							<input type="password" id="password" name="password" class="formconta contra-text" required>
							<span id="imgContrasena" data-activo="false">
								<img src="../assets/img/login/icon_login_intranet_ver_contraseña.svg" class="icon-form" alt="Ver contraseña">
							</span>
							<span class="img-contra">
								<img src="../assets/img/login/icon_login_intranet_contraseña2.svg" alt="Icono contraseña">
							</span>
						</div>
					</div>

					<div class="b-height15"></div>

					<div class="btn-rectangulo btn-rectangulo-verde">
						<a href="javascript:{}" onclick="document.getElementById('form1').submit();">
							<span>Ingresar</span>
							<i class="icon i-arrow-large-right"></i>
						</a>
					</div>

					<!--
					<div class="checkb">
						<label class="container tazul">¿Olvidó su contraseña?
							<input type="checkbox" name="radio" required="">
							<span class="checkmark"></span>
						</label>
					</div>
					-->
				</form>

				<?php if (isset($_GET['error'])) { ?>
					<div class="b-width70 box-center">
						<div class="b-height8"></div>
						<div class="middle">
							<img src="../assets/img/login/icon_login_intranet_datos_incorrectos.svg" class="icon-red-contra img-fluid" alt="Error">
							<h2 class="text-red-contra">
								<?php
								if ($_GET['error'] == 1) {
									echo __('Nombre de usuario o contraseña inválido. Por favor intente nuevamente');
								}
								if ($_GET['error'] == 2) {
									echo __('Falta el nombre de usuario o contraseña. Por favor intente nuevamente');
								}
								if ($_GET['error'] == 3) {
									// echo __('Por favor verifique que usted no es un robot.');
								}
								?>
							</h2>
						</div>
						<div class="b-height30"></div>
					</div>
				<?php } ?>
			</div>
		</div>

		<!--<div class="col-sm-6 sinespa">
			<img src="../assets/img/login/imag_login_intranet_mobile2.jpg" class="mobil img-fluid" alt="Imagen Login Móvil">
			<div class="box-img-log log2 pc">
				<img src="../assets/img/login/imag_login_intranet_desktop.jpg" class="w-100" alt="Imagen Login Escritorio">
			</div>
		</div>-->
	</div>

	<!-- Scripts -->
	<script src="../assets/js/bootstrap.min.js"></script>
	<script src="../assets/js/slick.min.js"></script>
	<script src="../assets/js/carruseles.js"></script>
	<script src="../assets/js/main.js"></script>
	<script src="../assets/js/new-main.js"></script>

	<!-- Script para ver/ocultar contraseña -->
	<script>
		document.addEventListener('DOMContentLoaded', function () {
			const toggleBtn = document.getElementById('imgContrasena');
			const passwordInput = document.getElementById('password');

			toggleBtn.addEventListener('click', function () {
				const activo = toggleBtn.getAttribute('data-activo') === 'true';

				if (activo) {
					passwordInput.type = 'password';
					toggleBtn.setAttribute('data-activo', 'false');
				} else {
					passwordInput.type = 'text';
					toggleBtn.setAttribute('data-activo', 'true');
				}
			});
		});
	</script>

	<!-- Validación simple de formulario -->
	<script>
		document.getElementById('form1').addEventListener('submit', function (e) {
			const username = document.getElementById('username').value.trim();
			const password = document.getElementById('password').value.trim();

			if (!username || !password) {
				e.preventDefault();
				alert('Por favor, complete ambos campos: usuario y contraseña.');
			}
		});
	</script>

</body>

</html>