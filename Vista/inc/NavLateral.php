		<!-- Nav lateral -->
		<section class="full-box nav-lateral">
			<div class="full-box nav-lateral-bg show-nav-lateral"></div>
			<div class="full-box nav-lateral-content">
				<figure class="full-box nav-lateral-avatar">
					<i class="far fa-times-circle show-nav-lateral"></i>
					<img src="<?php echo SERVERURL; ?>assets/avatar/Avatar.png" class="img-fluid" alt="Avatar">
					<figcaption class="roboto-medium text-center">
						Administrador <br><small class="roboto-condensed-light">admin@senati.pe</small>
					</figcaption>
				</figure>
				<div class="full-box nav-lateral-bar"></div>
				<nav class="full-box nav-lateral-menu">
					<ul>
						<li>
							<a href="<?php echo SERVERURL; ?>home/"><i class="fas fa-home"></i> &nbsp; Inicio</a>
						</li>

						<li>
							<a href="#" class="nav-btn-submenu"><i class="fas fa-users fa-fw"></i> &nbsp; Clientes <i class="fas fa-chevron-down"></i></a>
							<ul>
								<li>
									<a href="<?php echo SERVERURL; ?>client-list/"><i class="fas fa-clipboard-list fa-fw"></i> &nbsp; Lista de clientes</a>
								</li>
							</ul>
						</li>

						<li>
							<a href="#" class="nav-btn-submenu"><i class="fas fa-utensils fa-fw"></i> &nbsp; Menú <i class="fas fa-chevron-down"></i></a>
							<ul>
								<li>
									<a href="<?php echo SERVERURL; ?>item-list/"><i class="fas fa-hamburger fa-fw"></i> &nbsp; Productos</a>
								</li>
								<li>
									<a href="<?php echo SERVERURL; ?>categorias-list/"><i class="fas fa-tags fa-fw"></i> &nbsp; Categorías</a>
								</li>
							</ul>
						</li>

						<li>
							<a href="#" class="nav-btn-submenu"><i class="fas fa-cash-register fa-fw"></i> &nbsp; Ventas <i class="fas fa-chevron-down"></i></a>
							<ul>
								<li>
									<a href="<?php echo SERVERURL; ?>pedidos-list/"><i class="fas fa-receipt fa-fw"></i> &nbsp; Pedidos</a>
								</li>
								<li>
									<a href="<?php echo SERVERURL; ?>?views=<?php
										$key = hash('sha256', SECRET_KEY);
										$iv = substr(hash('sha256', SECRET_IV), 0, 16);
										echo urlencode(base64_encode(openssl_encrypt('pagos-list', METHOD, $key, 0, $iv)));
										?>"><i class="fas fa-money-bill-wave fa-fw"></i> &nbsp; Pagos</a>
								</li>
							</ul>
						</li>

						<li>
							<a href="#" class="nav-btn-submenu"><i class="fas fa-calendar-check fa-fw"></i> &nbsp; Reservas <i class="fas fa-chevron-down"></i></a>
							<ul>
								<li>
									<a href="<?php echo SERVERURL; ?>reservas-list/"><i class="far fa-calendar-alt fa-fw"></i> &nbsp; Lista de Reservaciones</a>
								</li>
							</ul>
						</li>

						<li>
							<a href="#" class="nav-btn-submenu"><i class="fas fa-truck fa-fw"></i> &nbsp; Compras <i class="fas fa-chevron-down"></i></a>
							<ul>
								<li>
									<a href="<?php echo SERVERURL; ?>proveedor-list/"><i class="fas fa-truck-loading"></i> &nbsp; Proveedores</a>
								</li>
								<li>
									<a href="<?php echo SERVERURL; ?>?views=<?php
										$key = hash('sha256', SECRET_KEY);
										$iv = substr(hash('sha256', SECRET_IV), 0, 16);
										echo urlencode(base64_encode(openssl_encrypt('compras-list', METHOD, $key, 0, $iv)));
										?>"><i class="fas fa-boxes fa-fw"></i> &nbsp; Compras</a>
								</li>
							</ul>
						</li>

						<li>
							<a href="<?php echo SERVERURL; ?>company/"><i class="fas fa-building"></i> &nbsp; Empresa</a>
						</li>

					</ul>
				</nav>
			</div>
		</section>
