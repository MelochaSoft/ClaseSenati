<div class="full-box page-header">
    <h3 class="text-left">
        <i class="fas fa-sync-alt fa-fw"></i> &nbsp; ACTUALIZAR PRODUCTO
    </h3>
    <p class="text-justify">
        Actualiza la información de productos existentes para mantener los datos correctos y actualizados.</p>
</div>

<div class="container-fluid">
    <ul class="full-box list-unstyled page-nav-tabs">
        <li>
            <a href="<?php echo SERVERURL; ?>item-new/"><i class="fas fa-plus fa-fw"></i> &nbsp; AGREGAR PRODUCTO</a>
        </li>
        <li>
            <a href="<?php echo SERVERURL; ?>item-list/"><i class="fas fa-clipboard-list fa-fw"></i> &nbsp; LISTA DE PRODUCTOS</a>
        </li>
        <li>
            <a href="<?php echo SERVERURL; ?>item-search/"><i class="fas fa-search fa-fw"></i> &nbsp; BUSCAR PRODUCTO</a>
        </li>
    </ul>
</div>

<div class="container-fluid">

	<form action="" class="form-neon" autocomplete="off">
		<fieldset>
			<legend><i class="far fa-plus-square"></i> &nbsp; Información del Producto</legend>
			<div class="container-fluid">
				<div class="row">
					<div class="col-12 col-md-4">
						<div class="form-group">
							<label for="item_nombre" class="bmd-label-floating">Nombre del producto</label>
							<input type="text" pattern="[a-zA-Z0-9-]{1,45}" class="form-control" name="item_nombre" id="item_nombre" maxlength="45">
						</div>
					</div>
					
					<div class="col-12 col-md-4">
						<div class="form-group">
							<label for="item_desc" class="bmd-label-floating">Descripcion</label>
							<input type="text" pattern="[a-zA-záéíóúÁÉÍÓÚñÑ0-9 ]{1,140}" class="form-control" name="item_desc" id="item_desc" maxlength="140">
						</div>
					</div>
					<div class="col-12 col-md-4">
						<div class="form-group">
							<label for="item_precio" class="bmd-label-floating">Precio</label>
							<input type="num" pattern="[0-9]{1,9}" class="form-control" name="item_precio" id="item_precio" maxlength="9">
						</div>
					</div>
					<div class="col-12 col-md-4">
						<div class="form-group">
							<label for="item_imagen" class="bmd-label-floating">Imagen</label>
							 <input type="file" class="form-control" id="imagen" name="imagen" accept="image/*" required>
						</div>
					</div>
					<div class="col-12 col-md-4">
						<div class="form-group">
							<label for="item_stock" class="bmd-label-floating">Stock</label>
							<input type="num" pattern="[0-9]{1,9}" class="form-control" name="item_stock_reg" id="item_stock" maxlength="9">
						</div>
					</div>
					<div class="col-12 col-md-6">
						<div class="form-group">
							<label for="item_estado" class="bmd-label-floating">Disponibilidad</label>
							<select class="form-control" name="item_estado_reg" id="item_estado">
								<option value="" selected="" disabled="">Seleccione una opción</option>
								<option value="Habilitado">Habilitado</option>
								<option value="Deshabilitado">Deshabilitado</option>
							</select>
						</div>
					</div>
					<div class="col-12 col-md-6">
						<div class="form-group">
							<label for="item_cat" class="bmd-label-floating">Categoria</label>
							<select class="form-control" name="item_cat" id="item_cat">
								<option value="" selected="" disabled="">Seleccione una opción</option>
								<option value="Habilitado">Bebidas</option>
								<option value="Deshabilitado">Postres</option>
							</select>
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