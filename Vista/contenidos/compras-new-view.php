<div class="full-box page-header">
    <h3 class="text-left">
        <i class="fas fa-plus fa-fw"></i> &nbsp; AGREGAR COMPRA
    </h3>
    <p class="text-justify">
        Registra una nueva compra ingresando los datos necesarios para mantener actualizado el inventario y los movimientos.</p>
</div>
<div class="container-fluid">
    <ul class="full-box list-unstyled page-nav-tabs">
        <li>
            <a class="active" href="<?php echo SERVERURL; ?>compras-new/"><i class="fas fa-plus fa-fw"></i> &nbsp; AGREGAR COMPRA</a>
        </li>
        <li>
            <a href="<?php echo SERVERURL; ?>compras-list/"><i class="fas fa-clipboard-list fa-fw"></i> &nbsp; LISTA DE COMPRAS</a>
        </li>
    </ul>
</div>

<div class="container-fluid">
	<form action="" class="form-neon" autocomplete="off">
		<fieldset>
			<legend><i class="far fa-plus-square"></i> &nbsp; Información de la Compra</legend>
			<div class="container-fluid">
				<div class="row">
					<div class="col-12 col-md-6">
						<div class="form-group">
							<label for="compra_prov" class="bmd-label-floating">Proveedor</label>
							<select class="form-control" name="compra_prov" id="compra_prov">
								<option value="" selected="" disabled="">Seleccione una opción</option>
								<option value="proveedor">Cacao Peru</option>
								<option value="proveedor">Cocacola Espuma</option>
							</select>
						</div>
					</div>
					
					<div class="col-12 col-md-4">
						<div class="form-group">
							<label for="compra_nombre" class="bmd-label-floating">Producto</label>
							<input type="text" pattern="[a-zA-záéíóúÁÉÍÓÚñÑ0-9 ]{1,140}" class="form-control" name="compra_nombre" id="compra_nombre" maxlength="140">
						</div>
					</div>
										
					<div class="col-12 col-md-4">
						<div class="form-group">
							<label for="fecha_compra" class="bmd-label-floating">Selecciona una fecha:</label>
							<input type="date" min="2026-01-01" max="2026-12-31" class="form-control" id="fecha_compra" name="fecha_compra">
						</div>
					</div>
							
					<div class="col-12 col-md-4">
						<div class="form-group">
							<label for="compra_cantidad" class="bmd-label-floating">Cantidad</label>
							<input type="num" pattern="[0-9]{1,9}" class="form-control" name="compra_cantidad" id="compra_cantidad" maxlength="9">
						</div>
					</div>
					<div class="col-12 col-md-4">
						<div class="form-group">
							<label for="compra_precio" class="bmd-label-floating">Precio</label>
							<input type="num" pattern="[0-9]{1,9}" class="form-control" name="compra_precio" id="compra_precio" maxlength="9">
						</div>
					</div>

					<div class="col-12 col-md-4">
						<div class="form-group">
							<label for="compra_total class="bmd-label-floating">Total</label>
							<input type="num" pattern="[0-9]{1,9}" class="form-control" name="compra_total" id="compra_total" maxlength="9">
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