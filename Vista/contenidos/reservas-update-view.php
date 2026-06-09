<div class="full-box page-header">
	<h3 class="text-left">
		<i class="fas fa-sync-alt fa-fw"></i> &nbsp; ACTUALIZAR RESERVACION DEL CLIENTE
	</h3>
	<p class="text-justify">
		Modifica el estado de cada reservacion de los clientes y presiona 'Actualizar' para aplicar las actualizaciones en todo el sistema.
	</p>
</div>

<div class="container-fluid">
	<ul class="full-box list-unstyled page-nav-tabs">
		<li>
			<a href="<?php echo SERVERURL; ?>reservas-list/"><i class="fas fa-clipboard-list fa-fw"></i> &nbsp; LISTA DE RESERVACIONES POR CLIENTE</a>
		</li>
	</ul>	
</div>

<div class="container-fluid">

	<form action="" class="form-neon" autocomplete="off">
		<fieldset>
			<legend><i class="fas fa-user"></i> &nbsp; Modificar Estado</legend>
			<div class="container-fluid">
				<div class="row">
					<div class="col-12 col-md-6">
						<div class="form-group">
							<label for="reserva_estado" class="bmd-label-floating">Estado</label>
							<select class="form-control" name="reserva_estado" id="reserva_estado">
								<option value="" selected="" disabled="">Seleccione una opción</option>
								<option value="Confirmado">Confirmado</option>
                                <option value="Rechazado">Rechazado</option>
							</select>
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