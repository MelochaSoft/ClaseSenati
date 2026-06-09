<div class="full-box page-header">
	<h3 class="text-left">
		<i class="fas fa-clipboard-list fa-fw"></i> &nbsp; LISTA DE RESERVACIONES
	</h3>
	<p class="text-justify">
		Aquí se mostrará la lista de reservas pendientes.
	</p>
</div>

<div class="container-fluid">
	<ul class="full-box list-unstyled page-nav-tabs">
		<li>
			<a class="active" href="<?php echo SERVERURL; ?>reservas-list/"><i class="fas fa-clipboard-list fa-fw"></i> &nbsp; LISTA DE RESERVACIONES</a>
		</li>
	</ul>	
</div>

<div class="container-fluid">
	<div class="table-responsive">
		<table class="table table-dark table-sm">
			<thead>
				<tr class="text-center roboto-medium">
					<th>#</th>
					<th>CLIENTE</th>
					<th>TELEFONO</th>
					<th>FECHA RESERVA</th>
					<th>HORA RESERVA</th>
					<th>CANT. PERSONAS</th>
                    <TH>ESTADO</TH>
					<th>ACTUALIZAR</th>
					<th>ELIMINAR</th>
				</tr>
			</thead>
			<tbody>
				<tr class="text-center" >
					<td>1</td>
					<td>Juan</td>
					<td>Juan@gmail.com</td>
					<td>969451898</td>
					<td>Activo</td>
					<td>31/05/2026</td>
                    <td>asd</td>
					<td>
						<a href="<?php echo SERVERURL; ?>reservas-update/" class="btn btn-success">
								<i class="fas fa-sync-alt"></i>	
						</a>
					</td>
					<td>
						<form action="">
							<button type="button" class="btn btn-warning">
									<i class="far fa-trash-alt"></i>
							</button>
						</form>
					</td>
				</tr>
				<tr class="text-center" >
					<td>2</td>
					<td>Juan</td>
					<td>Juan@gmail.com</td>
					<td>969451898</td>
					<td>Activo</td>
					<td>31/05/2026</td>
                    <td>asd</td>
					<td>
						<a href="<?php echo SERVERURL; ?>reservas-update/" class="btn btn-success">
								<i class="fas fa-sync-alt"></i>	
						</a>
					</td>
					<td>
						<form action="">
							<button type="button" class="btn btn-warning">
									<i class="far fa-trash-alt"></i>
							</button>
						</form>
					</td>
				</tr>
				<tr class="text-center" >
					<td>3</td>
					<td>Juan</td>
					<td>Juan@gmail.com</td>
					<td>969451898</td>
					<td>Activo</td>
					<td>31/05/2026</td>
                    <td>asd</td>
					<td>
						<a href="<?php echo SERVERURL; ?>reservas-update/" class="btn btn-success">
								<i class="fas fa-sync-alt"></i>	
						</a>
					</td>
					<td>
						<form action="">
							<button type="button" class="btn btn-warning">
									<i class="far fa-trash-alt"></i>
							</button>
						</form>
					</td>
				</tr>
				<tr class="text-center" >
					<td>4</td>
					<td>Juan</td>
					<td>Juan@gmail.com</td>
					<td>969451898</td>
					<td>Activo</td>
					<td>31/05/2026</td>
                    <td>asd</td>
					<td>
						<a href="<?php echo SERVERURL; ?>reservas-update/" class="btn btn-success">
								<i class="fas fa-sync-alt"></i>	
						</a>
					</td>
					<td>
						<form action="">
							<button type="button" class="btn btn-warning">
									<i class="far fa-trash-alt"></i>
							</button>
						</form>
					</td>
				</tr>
			</tbody>
		</table>
	</div>
	<nav aria-label="Page navigation example">
		<ul class="pagination justify-content-center">
			<li class="page-item disabled">
				<a class="page-link" href="#" tabindex="-1">Previous</a>
			</li>
			<li class="page-item"><a class="page-link" href="#">1</a></li>
			<li class="page-item"><a class="page-link" href="#">2</a></li>
			<li class="page-item"><a class="page-link" href="#">3</a></li>
			<li class="page-item">
				<a class="page-link" href="#">Next</a>
			</li>
		</ul>
	</nav>
</div>