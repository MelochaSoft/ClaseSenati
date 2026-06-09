<div class="full-box page-header">
	<h3 class="text-left">
		<i class="fas fa-sync-alt fa-fw"></i> &nbsp; MODIFICAR DATOS DEL PROVEEDOR
	</h3>
	<p class="text-justify">
		Mantén al día la información de los Proveedores. Modifica los campos necesarios y presiona 'Actualizar' para aplicar las actualizaciones en todo el sistema.
	</p>
</div>

<div class="container-fluid">
	<ul class="full-box list-unstyled page-nav-tabs">
		<li>
			<a href="<?php echo SERVERURL; ?>proveedor-list/"><i class="fas fa-clipboard-list fa-fw"></i> &nbsp; LISTA DE PROVEEDORES</a>
		</li>
	</ul>	
</div>

<div class="container-fluid">

	<form action="" class="form-neon" autocomplete="off">
		<fieldset>
			<legend><i class="fas fa-user"></i> &nbsp; Información básica</legend>
			<div class="container-fluid">
				<div class="row">
					<div class="col-12 col-md-4">
						<div class="form-group">
							<label for="prov_nombre" class="bmd-label-floating">Nombre de la Empresa</label>
							<input type="text" pattern="[a-zA-Z0-9-]{1,45}" class="form-control" name="prov_nombre" id="prov_nombre" maxlength="45">
						</div>
					</div>
					<div class="col-12 col-md-4">
						<div class="form-group">
							<label for="prov_tel" class="bmd-label-floating">Telefono</label>
							<input type="num" pattern="[0-11]{1,11}" class="form-control" name="prov_tel" id="prov_tel" maxlength="11">
						</div>
					</div>
					<div class="col-12 col-md-4">
						<div class="form-group">
							<label for="prov_dire" class="bmd-label-floating">Direccion</label>
							<input type="text" pattern="[a-zA-Z0-9-]{1,45}" class="form-control" name="prov_dire" id="prov_dire" maxlength="45">
						</div>
					</div>				
					</div>
				</div>
			</div>
		</fieldset>
		<br><br><br>
		<p class="text-center" style="margin-top: 40px;">
			<button type="submit" class="btn btn-raised btn-success btn-sm"><i class="fas fa-sync-alt"></i> &nbsp; ACTUALIZAR</button>
		</p>
	</form>

	<div class="alert alert-danger text-center" role="alert">
		<p><i class="fas fa-exclamation-triangle fa-5x"></i></p>
		<h4 class="alert-heading">¡Ocurrió un error inesperado!</h4>
		<p class="mb-0">Lo sentimos, no podemos mostrar la información solicitada debido a un error.</p>
	</div>
	
</div>