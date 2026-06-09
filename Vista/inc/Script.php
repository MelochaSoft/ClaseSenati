	<!-- jQuery V3.4.1 -->
	<script src="<?php echo SERVERURL; ?>Vista/js/jquery-3.4.1.min.js" ></script>

	<!-- popper -->
	<script src="<?php echo SERVERURL; ?>Vista/js/popper.min.js" ></script>

	<!-- Bootstrap V4.3 -->
	<script src="<?php echo SERVERURL; ?>Vista/js/bootstrap.min.js" ></script>

	<!-- jQuery Custom Content Scroller V3.1.5 -->
	<script src="<?php echo SERVERURL; ?>Vista/js/jquery.mCustomScrollbar.concat.min.js" ></script>

	<!-- Bootstrap Material Design V4.0 -->
	<script src="<?php echo SERVERURL; ?>Vista/js/bootstrap-material-design.min.js" ></script>
	<script>$(document).ready(function() { $('body').bootstrapMaterialDesign(); });</script>
	
	<script src="<?php echo SERVERURL; ?>Vista/js/main.js" ></script>

	<!-- Toggle Modo Oscuro -->
	<script>
		(function(){
			// Insertar botón
			var btn = document.createElement('button');
			btn.id = 'dark-mode-toggle';
			btn.title = 'Cambiar modo';
			btn.innerHTML = '<i class="fas fa-moon"></i>';
			document.body.appendChild(btn);

			var root = document.documentElement;

			function applyTheme(theme){
				if(theme === 'dark'){
					root.setAttribute('data-theme','dark');
					btn.innerHTML = '<i class="fas fa-sun"></i>';
				} else {
					root.removeAttribute('data-theme');
					btn.innerHTML = '<i class="fas fa-moon"></i>';
				}
				localStorage.setItem('cafeteria-theme', theme);
			}

			// Inicializar según preferencia guardada
			var saved = localStorage.getItem('cafeteria-theme');
			if(saved === 'dark'){
				applyTheme('dark');
			} else {
				applyTheme('light');
			}

			btn.addEventListener('click', function(){
				var current = root.getAttribute('data-theme');
				applyTheme(current === 'dark' ? 'light' : 'dark');
			});
		})();
	</script>