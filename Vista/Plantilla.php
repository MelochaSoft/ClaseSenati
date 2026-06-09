<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
	<title><?php echo EMPRESA ?></title>
<?php include "./Vista/inc/Link.php"; ?>
</head>
<body>
	<?php
	$peticionesAjax = false;
	require_once "./Controlador/vistasControlador.php";
	$IV = new vistasControlador();
	$vistas = $IV->obtener_vistas_controlador();
	if ($vistas=="login" || $vistas=="404") {
		require_once "./Vista/contenidos/".$vistas."-view.php";
	} else {
	?>
	
	<!-- Main container -->
	<main class="full-box main-container">
		<?php include "./Vista/inc/NavLateral.php"; ?>
		<section class="full-box page-content">
			<?php include "./Vista/inc/NavBar.php"; 
				  include $vistas;
			?>
		</section>
	</main>
	<?php
		}
		include "./Vista/inc/Script.php"; ?>
</body>
</html>