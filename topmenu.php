        <!-- Content -->
        <div id="content">
            <nav class="navbar hidden-print main " role="navigation">
                <div class="navbar-header pull-left">
                </div>
                <ul class="main pull-right ">
                  <li class="dropdown username">
                      <a href="" class="dropdown-toggle" data-toggle="dropdown">
                          <img src="assets/images/user.jpg" class="img-circle"
                            width="30" /><?php echo $c_nomusu; ?>
                          <span class="caret"></span>
                      </a>
                      <ul class="dropdown-menu pull-right">
                          <li><a href="login.php" class="glyphicons lock no-ajaxify"><i></i>Salir</a>
                          </li>
                      </ul>
                    </li>
                </ul>
                <div class="navbar-collapse collapse">
                    <ul class="nav navbar-nav">
                        <li class="dropdown">
                            <a class="dropdown-toggle" href="menu.php">Inicio <?php echo $s_usutip?></a>
                        </li>
                        <li class="dropdown">
                        	  <?php 
                        	  if ($s_usutip == 2 || $s_usutip == 3)
                        	  {
                        	  ?>
                            <a data-toggle="dropdown" class="dropdown-toggle" href="">ESTUDIO<span class="caret"></span></a>
                            <ul class="dropdown-menu">
                                <li><a href="fclientes.php">Clientes</a>
                                </li>
                                <!--li><a href="fcontactos.php">Contactos</a>
                                </li-->
                                <!--<li><a href="fdeudores.php">Demandados PN</a>
                                </li>
                                <li><a href="fempresas.php">Demandados PJ</a>
                                </li>-->
                                <li><a href="fconciliar.php">Conciliaci&oacute;n</a>
                                </li>
                                <!--<li><a href="fjudicial.php">Datos de Contrato</a>
                                </li>
                                <li><a href="fproceso.php">Proceso Judicial</a>
                                </li>-->
                            </ul>
                            <?php
                            }
                            ?>
                        </li>
                        <li class="dropdown">
                        	  <?php 
                        	  if (($s_usutip==2) or ($s_usutip==3))
                        	  {
                        	  ?>
                            <a data-toggle="dropdown" class="dropdown-toggle" href="">PERU RECUPERA<span class="caret"></span></a>
                            <ul class="dropdown-menu">
                                <li><a href="jclientes.php">Clientes</a>
                                </li>
                                <!--li><a href="jrepresenta.php">Representante Legal</a>
                                </li>
                                <li><a href="jcontacto.php">Contactos</a>
                                </li-->
                                <!--<li><a href="jdeudores.php">Demandados PN</a>
                                </li>
                                <li><a href="jempresas.php">Demandados PJ</a>
                                </li>-->
                                <li><a href="jconciliar.php">Conciliaci&oacute;n</a>
                                </li>
                                <!--<li><a href="jjudicial.php">Datos de Contrato</a>
                                </li>
                                <li><a href="jproceso.php">Proceso Judicial</a>
                                </li>-->
                            </ul>
                            <?php
                            }
                            ?>
                        </li>

						<li class="dropdown active">
                            <a data-toggle="dropdown" class="dropdown-toggle" href="">Tablas<span class="caret"></span></a>
                            <ul class="dropdown-menu">
                                <li class="active"><a href="fcentros.php">Centros</a>
                                </li>
                            </ul>
                        </li>
						
                        <li class="dropdown active">
                            <a data-toggle="dropdown" class="dropdown-toggle" href="">Buscadores<span class="caret"></span></a>
                            <ul class="dropdown-menu">
                        	  <?php 
                        	  if (($s_usutip==2) or ($s_usutip==3))
                        	  {
                        	  ?>
                                <!--<li class="active"><a href="buscadorlp.php">Buscador Lado Peru Recupera</a>
                                </li>-->
								<li class="active"><a href="buscadorlp_nomemp.php">Apellidos / RS</a>
                                </li>
								<li class="active"><a href="buscadorlp_dni.php">DNI / RUC</a>
                                </li>
								<!--<li class="active"><a href="buscadorlp_ruc.php">Por RUC</a>
                                </li>-->
								<li class="active"><a href="buscadorlp_exp.php">Expediente</a>
                                </li>
								<!--<li class="active"><a href="buscadorlp_tippro.php">Por Tipo de Proceso</a>
                                </li>-->																
                                <!--<li class="active"><a href="buscadorh.php">Hechos y Pagos</a>
                                </li>
								<li class="active"><a href="buscadorlp.php">Completo</a>
                                </li>-->
								<li class="active"><a href="reporte_segexp_abreviado.php">Abreviado</a>
                                </li>
								<li class="active"><a href="reporte_segexp_sumarisimo.php">Sumarisimo</a>
                                </li>
								<li class="active"><a href="reporte_segexp_conocimiento.php">Conocimiento</a>
                                </li>								
								<li class="active"><a href="reporte_segexp_uejecucion.php">Unico de ejecucion</a>
                                </li>	
								<li class="active"><a href="reporte_segexp_alimentos.php">Alimentos</a>
                                </li>			
								<li class="active"><a href="reporte_segexp_laboral.php">Laboral</a>
                                </li>											
								<li class="active"><a href="reporte_segexp_penal.php">Penal</a>
                                </li>	
								<li class="active"><a href="reporte_segexp_constitucional.php">Constitucional</a>
                                </li>						
                            <?php
                            }
                            ?>
                                <!--<li class="active"><a href="buscadorlc.php">Lado Cliente</a>
                                </li>-->
                            </ul>
                        </li>

                       <li class="dropdown active">
                            <a data-toggle="dropdown" class="dropdown-toggle" href="">Pendientes<span class="caret"></span></a>
                            <ul class="dropdown-menu">
                        	  <?php 
                        	  if (($s_usutip==2) or ($s_usutip==3))
                        	  {
                        	  ?> 
								<li class="active"><a href="reporte_segexp_citajuez.php">Cita con el juez</a>
                                </li>
								<li class="active"><a href="reporte_segexp_audiencia.php">Audiencias</a>
                                </li>
								<li class="active"><a href="reporte_segexp_paraejecucion.php">Para ejecucion</a>
                                </li>								
                            <?php
                            }
                            ?>
                            </ul>
                        </li>

                     <li class="dropdown active">
                            <a data-toggle="dropdown" class="dropdown-toggle" href="">Papelera<span class="caret"></span></a>
                            <ul class="dropdown-menu">
                        	  <?php 
                        	  if (($s_usutip==2) or ($s_usutip==3))
                        	  {
                        	  ?> 
								<li class="active"><a href="farchivados.php">Lista de Archivados</a>
                                </li>						
                            <?php
                            }
                            ?>
                            </ul>
                        </li>

                        <li class="dropdown active">
                        	  <?php 
                        	  if ($s_usutip==3)
                        	  {
                        	  ?>
                            <a data-toggle="dropdown" class="dropdown-toggle" href="">Usuarios<span class="caret"></span></a>
                            <ul class="dropdown-menu">
                                <li class="active"><a href="permisos.php">Permisos de Usuarios</a>
                                </li>
                            </ul>
                            <?php
                            }
                            ?>
                        </li>				

						
                  </ul>
                </div>
            </nav>
        <!-- // Content END -->
        <!-- // Sidebar menu & content wrapper END -->
        <!-- // Footer END -->
    <!-- // Main Container Fluid END -->
    <!-- Global -->
    <script data-id="App.Config">
    var basePath = '',
        commonPath = 'assets/',
        rootPath = '../',
        DEV = false,
        componentsPath = 'assets/components/';
    var primaryColor = '#3695d5',
        dangerColor = '#b55151',
        successColor = '#609450',
        infoColor = '#4a8bc2',
        warningColor = '#ab7a4b',
        inverseColor = '#45484d';
    var themerPrimaryColor = primaryColor;
    App.Config = {
        ajaxify_menu_selectors: ['#menu'],
        ajaxify_layout_app: false
    };
    </script>