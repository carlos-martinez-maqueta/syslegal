        <!-- Sidebar Menu -->
        <!--div id="menu" class="hidden-print hidden-xs  sidebar-white">
            <div id="sidebar-collapse-wrapper">
                <div id="brandWrapper">
                    <a href="menu.php" class="display-block-inline pull-left logo">
                        <img src="assets/images/logo/logo.png" alt="">
                    </a>
                    <a href="menu.php">
                        <span class="text">LegalSys</span>
                    </a>
                </div>
                <ul class="menu list-unstyled" id="navigation_current_page">
                    <li class="hasSubmenu ">
                        <a href="#sidebar-collapse-overview" data-toggle="collapse" class="glyphicons home ">
                            <span class="badge pull-right badge-primary hidden-md">2</span><i></i>
                            <span>Overview</span>
                        </a>
                        <ul id="sidebar-collapse-overview" class="collapse  ">
                            <li><a href="menu.php"><i class="fa fa-rss"></i> Analytics</a>
                            </li>
                            <li><a href="dashboard_users.html?lang=en"><i class="fa fa-group"></i> Users</a>
                            </li>
                        </ul>
                    </li>
                    <li class="hasSubmenu ">
                        <a href="#sidebar-collapse-support" data-toggle="collapse" class="glyphicons life_preserver"><i></i><span>Persona Natural</span></a>
                        <ul id="sidebar-collapse-support" class="collapse ">
                            <li><a href="fclientes.php"><i class="fa fa-file-text-o"></i><span>Clientes</span></a>
                            </li>
                            <li><a href="fcontactos.php"><i class="fa fa-file-text-o"></i><span>Contactos</span></a>
                            </li>
                            <li><a href="fdeudores.php"><i class="fa fa-file-text-o"></i><span>Deudores</span></a>
                            </li>
                            <li><a href="fempresas.php"><i class="fa fa-file-text-o"></i><span>Empresas</span></a>
                            </li>
                            <li><a href="fcentro.php"><i class="fa fa-file-text-o"></i><span>Centro Conciliaci&oacute;n</span></a>
                            </li>
                        </ul>
                    </li>
                    <li class="hasSubmenu ">
                        <a href="#sidebar-collapse-medical" data-toggle="collapse" class="glyphicons circle_plus"><i></i><span>Persona Jur&iacute;dica</span></a>
                        <ul id="sidebar-collapse-medical" class="collapse ">
                            <li class="">
                                <a href="medical_memos.html?lang=en"><i class="fa fa-file-text-o"></i> Reportes</a>
                            </li>
                            <li class="border-bottom-none">
                                <a href="medical_metrics.html?lang=en"><i class="fa fa-bar-chart-o"></i> Estadísticas</a>
                            </li>
                        </ul>
                    </li>
                    <li class="hasSubmenu ">
                        <a href="#sidebar-collapse-content" data-toggle="collapse" class="glyphicons notes_2"><i></i><span>B&uacute;squedas</span></a>
                        <ul id="sidebar-collapse-content" class="collapse ">
                            <li><a href="search.html?lang=en"><i class="fa fa-search"></i> Buscar</a>
                            </li>
                        </ul>
                    </li>
                    <li class="hasSubmenu ">
                        <a href="#sidebar-collapse-account" data-toggle="collapse" class="glyphicons user"><i></i><span>Usuarios</span></a>
                        <ul id="sidebar-collapse-account" class="collapse ">
                            <li><a href="my_account.html?lang=en"><i class="fa fa-user"></i> Mi Cuenta</a>
                            </li>
                            <li>
                                <a href="login.html?lang=en" class="no-ajaxify"><i class="fa fa-lock"></i> Login</a>
                            </li>
                            <li>
                                <a href="signup.html?lang=en" class="no-ajaxify"><i class="fa fa-pencil"></i> Salir</a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div-->
        <!-- // Sidebar Menu END -->
        <!-- Content -->
        <div id="content">
            <nav class="navbar hidden-print main " role="navigation">
                <div class="navbar-header pull-left">
                <a href="menu.php">
                    <div class="user-action user-action-btn-navbar pull-left border-right">
                        <button class="btn btn-sm btn-navbar btn-inverse btn-stroke"><i class="fa fa-bars fa-2x"></i>
                        </button>
                    </div>
                    </a>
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
                            <a data-toggle="dropdown" class="dropdown-toggle" href="">Persona Natural<span class="caret"></span></a>
                            <ul class="dropdown-menu">
                                <li><a href="fclientes.php">Clientes</a>
                                </li>
                                <li><a href="fcontactos.php">Contactos</a>
                                </li>
                                <li><a href="fdeudores.php">Deudores</a>
                                </li>
                                <li><a href="fempresas.php">Empresas</a>
                                </li>
                                <li><a href="fconciliar.php">Conciliaci&oacute;n</a>
                                </li>
                                <li><a href="fjudicial.php">Etapa Judicial</a>
                                </li>
                                <li><a href="fproceso.php">Proceso Judicial</a>
                                </li>
                            </ul>
                        </li>
                        <li class="dropdown">
                            <a data-toggle="dropdown" class="dropdown-toggle" href="">Persona Jur&iacute;dica<span class="caret"></span></a>
                            <ul class="dropdown-menu">
                                <li><a href="jclientes.php">Clientes</a>
                                </li>
                                <li><a href="jrepresenta.php">Representante Legal</a>
                                </li>
                                <li><a href="jcontacto.php">Contactos</a>
                                </li>
                                <li><a href="jdeudores.php">Deudores</a>
                                </li>
                                <li><a href="jempresas.php">Empresas</a>
                                </li>
                                <li><a href="jconciliar.php">Conciliaci&oacute;n</a>
                                </li>
                                <li><a href="jjudicial.php">Etapa Judicial</a>
                                </li>
                                <li><a href="jproceso.php">Proceso Judicial</a>
                                </li>
                            </ul>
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
                                <li class="active"><a href="buscadorlp.php">Buscador Lado Peru Recupera</a>
                                </li>
                                <li class="active"><a href="buscadorlc.php">Buscador Lado Cliente</a>
                                </li>
                                <li class="active"><a href="buscadorh.php">Buscador Hechos y Pagos</a>
                                </li>
                            </ul>
                        </li>
                        <li class="dropdown active">
                            <a data-toggle="dropdown" class="dropdown-toggle" href="">Usuarios<span class="caret"></span></a>
                            <ul class="dropdown-menu">
                                <li class="active"><a href="permisos.php">Permisos de Usuarios</a>
                                </li>
                            </ul>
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