<div class="full-box page-header">
    <h3 class="text-left">
        <i class="fas fa-plus fa-fw"></i> &nbsp; AGREGAR PROVEEDOR
    </h3>
    <p class="text-justify">
        Registra un nuevo proveedor con sus datos de contacto e información necesaria para futuras compras.</p>
</div>
<div class="container-fluid">
    <ul class="full-box list-unstyled page-nav-tabs">
        <li>
            <a class="active" href="<?php echo SERVERURL; ?>proveedor-new/"><i class="fas fa-plus fa-fw"></i> &nbsp; AGREGAR PROVEEDOR</a>
        </li>
        <li>
            <a href="<?php echo SERVERURL; ?>proveedor-list/"><i class="fas fa-clipboard-list fa-fw"></i> &nbsp; LISTA DE PROVEEDORES</a>
        </li>
    </ul>
</div>

<div class="container-fluid">
	<form action="" class="form-neon" autocomplete="off">
		<fieldset>
			<legend><i class="far fa-plus-square"></i> &nbsp; Información del Proveedor</legend>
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
		</fieldset>
		<br><br><br>
		<p class="text-center" style="margin-top: 40px;">
			<button type="reset" class="btn btn-raised btn-secondary btn-sm"><i class="fas fa-paint-roller"></i> &nbsp; LIMPIAR</button>
			&nbsp; &nbsp;
			<button type="submit" class="btn btn-raised btn-info btn-sm"><i class="far fa-save"></i> &nbsp; GUARDAR</button>
		</p>
	</form>
</div>