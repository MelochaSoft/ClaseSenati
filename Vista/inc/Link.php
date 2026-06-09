	<!-- Normalize V8.0.1 -->
    <link rel="stylesheet" href="<?php echo SERVERURL;?>Vista/css/normalize.css">

	<!-- Bootstrap V4.3 -->
	<link rel="stylesheet" href="<?php echo SERVERURL; ?>Vista/css/bootstrap.min.css">

	<!-- Bootstrap Material Design V4.0 -->
	<link rel="stylesheet" href="<?php echo SERVERURL; ?>Vista/css/bootstrap-material-design.min.css">

	<!-- Font Awesome V5.9.0 -->
	<link rel="stylesheet" href="<?php echo SERVERURL; ?>Vista/css/all.css">

	<!-- Sweet Alerts V8.13.0 CSS file -->
	<link rel="stylesheet" href="<?php echo SERVERURL; ?>Vista/css/sweetalert2.min.css">

	<!-- Sweet Alert V8.13.0 JS file-->
	<script src="<?php echo SERVERURL; ?>Vista/js/sweetalert2.min.js" ></script>

	<!-- jQuery Custom Content Scroller V3.1.5 -->
	<link rel="stylesheet" href="<?php echo SERVERURL; ?>Vista/css/jquery.mCustomScrollbar.css">
	
	<!-- General Styles -->
	<link rel="stylesheet" href="<?php echo SERVERURL; ?>Vista/css/style.css">

	<!-- Dark Mode -->
	<link rel="stylesheet" href="<?php echo SERVERURL; ?>Vista/css/dark-mode.css">
	<script>
		// Aplicar tema guardado antes de renderizar para evitar parpadeo
		(function(){
			var t = localStorage.getItem('cafeteria-theme');
			if(t === 'dark') document.documentElement.setAttribute('data-theme','dark');
		})();
	</script>