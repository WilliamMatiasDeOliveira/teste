<div class="app-sidebar sidebar-shadow">
    <div class="app-header__logo">
        <div class="logo-src"></div>
        <div class="header__pane ml-auto">
            <div>
                <button type="button" class="hamburger close-sidebar-btn hamburger--elastic" data-class="closed-sidebar">
                    <span class="hamburger-box">
                        <span class="hamburger-inner"></span>
                    </span>
                </button>
            </div>
        </div>
    </div>
    <div class="app-header__mobile-menu">
        <div>
            <button type="button" class="hamburger hamburger--elastic mobile-toggle-nav">
                <span class="hamburger-box">
                    <span class="hamburger-inner"></span>
                </span>
            </button>
        </div>
    </div>
    <div class="app-header__menu">
        <span>
            <button type="button" class="btn-icon btn-icon-only btn btn-primary btn-sm mobile-toggle-header-nav">
                <span class="btn-icon-wrapper">
                    <i class="fa fa-ellipsis-v fa-w-6"></i>
                </span>
            </button>
        </span>
    </div>
    <div class="scrollbar-sidebar ps ps--active-y">
        <div class="app-sidebar__inner">
            <ul class="vertical-nav-menu" id="metismenu">
                <?php
                    echo "<li class='app-sidebar__heading' id=page-home>Menu</li>";
                    echo "<li>";
                        echo "<a href='" . ABSPATH_LINK . "home/' id=home>";
                            echo "<i class='metismenu-icon pe-7s-home'></i>";
                            echo "Página inicial";
                        echo "</a>";
                    echo "</li>";

                    $user_id       = $core->userId();
                    $check_modulos = $core->checkModules($user_id);

                    foreach ($check_modulos as $modulo) {
                        if ($modulo["status"] == 1) {
                            if ($modulo["permissao"] == 1) {
                                echo "<li id=". $modulo["base_nome"] .">";
                                    echo "<a href='#' aria-expanded='false'>";
                                        echo "<i class='metismenu-icon ". $modulo["icone"] ."'></i>";
                                        echo $modulo["nome"];
                                        echo "<i class='metismenu-state-icon pe-7s-angle-down caret-left'></i>";
                                    echo "</a>"; 
                                    echo "<ul>";
                                        if ($modulo["menu_incluir"] != "") {
                                            echo "<li>";
                                                echo "<a href='" . ABSPATH_LINK . $modulo["caminho"] . "/" . $modulo["base_nome"] . "-inc.php' id=". $modulo["base_nome"] ."-inc>";
                                                    echo "<i class='metismenu-icon'></i>";
                                                    echo $modulo["menu_incluir"];
                                                echo "</a>";
                                            echo "</li>";
                                        }
                                        if ($modulo["menu_listar"] != "") {
                                            echo "<li>";
                                                echo "<a href='" . ABSPATH_LINK . $modulo["caminho"] . "/" . $modulo["base_nome"] . "-list.php' id=". $modulo["base_nome"] ."-list>";
                                                    echo "<i class='metismenu-icon'></i>";
                                                    echo $modulo["menu_listar"];
                                                echo "</a>";
                                            echo "</li>";
                                        }

                                        if ($modulo["categoria_listar"] != "" || $modulo["categoria_incluir"] != "") {
                                            echo "<li>";
                                                echo "<hr class=menu-divider>";
                                            echo "</li>";                                        
                                        }

                                        if ($modulo["categoria_incluir"] != "") {
                                            echo "<li>";
                                                echo "<a href='" . ABSPATH_LINK . $modulo["caminho"] . "/" . $modulo["base_nome"] . "-cat-inc.php' id=". $modulo["base_nome"] ."-cat-inc>";
                                                    echo "<i class='metismenu-icon'></i>";
                                                    echo $modulo["categoria_incluir"];
                                                echo "</a>";
                                            echo "</li>";
                                        }

                                        if ($modulo["categoria_listar"] != "") {
                                            echo "<li>";
                                                echo "<a href='" . ABSPATH_LINK . $modulo["caminho"] . "/" . $modulo["base_nome"] . "-cat-list.php' id=". $modulo["base_nome"] ."-cat-list>";
                                                    echo "<i class='metismenu-icon'></i>";
                                                    echo $modulo["categoria_listar"];
                                                echo "</a>";
                                            echo "</li>";
                                        }

                                        // INDICADORES

                                        if ($modulo["caminho"] == "indicador" && $modulo["base_nome"] == "ind") {

                                            echo "<li>";
                                                echo "<a href='" . ABSPATH_LINK . $modulo["caminho"] . "/" . $modulo["base_nome"] . "-inc.php' id=". $modulo["base_nome"] ."-inc>";
                                                    echo "<i class='metismenu-icon'></i>";
                                                    echo "Novo índice";
                                                echo "</a>";
                                            echo "</li>"; 
                                            echo "<li>";
                                                echo "<a href='" . ABSPATH_LINK . $modulo["caminho"] . "/" . $modulo["base_nome"] . "-list.php' id=". $modulo["base_nome"] ."-list>";
                                                    echo "<i class='metismenu-icon'></i>";
                                                    echo "Todos índices";
                                                echo "</a>";
                                            echo "</li>";  

                                            echo "<li>";
                                                echo "<hr class=menu-divider>";
                                            echo "</li>";                                                                                                                           

                                            echo "<li>";
                                                echo "<a href='" . ABSPATH_LINK . $modulo["caminho"] . "/" . $modulo["base_nome"] . "-inf-inc.php' id=". $modulo["base_nome"] ."-inf-inc>";
                                                    echo "<i class='metismenu-icon'></i>";
                                                    echo "Nova informação";
                                                echo "</a>";
                                            echo "</li>"; 
                                            echo "<li>";
                                                echo "<a href='" . ABSPATH_LINK . $modulo["caminho"] . "/" . $modulo["base_nome"] . "-inf-list.php' id=". $modulo["base_nome"] ."-inf-list>";
                                                    echo "<i class='metismenu-icon'></i>";
                                                    echo "Todas informações";
                                                echo "</a>";
                                            echo "</li>"; 

                                            echo "<li>";
                                                echo "<hr class=menu-divider>";
                                            echo "</li>";                                                                                                                           

                                            echo "<li>";
                                                echo "<a href='" . ABSPATH_LINK . $modulo["caminho"] . "/" . $modulo["base_nome"] . "-col-inc.php' id=". $modulo["base_nome"] ."-col-inc>";
                                                    echo "<i class='metismenu-icon'></i>";
                                                    echo "Nova coluna";
                                                echo "</a>";
                                            echo "</li>"; 
                                            echo "<li>";
                                                echo "<a href='" . ABSPATH_LINK . $modulo["caminho"] . "/" . $modulo["base_nome"] . "-col-list.php' id=". $modulo["base_nome"] ."-col-list>";
                                                    echo "<i class='metismenu-icon'></i>";
                                                    echo "Todas colunas";
                                                echo "</a>";
                                            echo "</li>";

                                            echo "<li>";
                                                echo "<hr class=menu-divider>";
                                            echo "</li>";                                                                                                                           

                                            echo "<li>";
                                                echo "<a href='" . ABSPATH_LINK . $modulo["caminho"] . "/" . $modulo["base_nome"] . "-cat-inc.php' id=". $modulo["base_nome"] ."-cat-inc>";
                                                    echo "<i class='metismenu-icon'></i>";
                                                    echo "Novo indicador";
                                                echo "</a>";
                                            echo "</li>"; 
                                            echo "<li>";
                                                echo "<a href='" . ABSPATH_LINK . $modulo["caminho"] . "/" . $modulo["base_nome"] . "-cat-list.php' id=". $modulo["base_nome"] ."-cat-list>";
                                                    echo "<i class='metismenu-icon'></i>";
                                                    echo "Todos indicadores";
                                                echo "</a>";
                                            echo "</li>"; 
                                        }

                                        // HOMOLOGACAO

                                        if ($modulo["caminho"] == "homologacao" && $modulo["base_nome"] == "hom") {
                                            require_once '../homologacao/hom-class.php';  
                                            $conn_hom = New Homologacao($connection);  
                
                                            $hom_cidades = $conn_hom->listHomCities();
                                            foreach ($hom_cidades as $hom_cidade) {
                                                $hom_id = $modulo["base_nome"] ."-". $hom_cidade["codigo"];
                                                echo "<li id=". $hom_id .">";
                                                    echo "<a href='#'>";
                                                        echo "".$hom_cidade["nome"]."";
                                                        echo "<i class='metismenu-state-icon pe-7s-angle-down caret-left'></i>";
                                                    echo "</a>";
                                                    echo "<ul>";
                                                        echo "<li><a href='" . ABSPATH_LINK . $modulo["caminho"] . "/" . $modulo["base_nome"] . "-list.php?h=" . $hom_cidade["codigo"] . "' id=". $hom_id ."-list>
                                                        <i class='metismenu-icon'></i>Listagem</a></li>";
                                                        echo "<li><a href='" . ABSPATH_LINK . $modulo["caminho"] . "/" . $modulo["base_nome"] . "-config.php?h=" . $hom_cidade["codigo"] . "' id=". $hom_id ."-conf>
                                                        <i class='metismenu-icon'></i>Configuração</a></li>";
                                                        echo "<li><a href='" . ABSPATH_LINK . $modulo["caminho"] . "/" . $modulo["base_nome"] . "-indsp.php?h=" . $hom_cidade["codigo"] . "' id=". $hom_id ."-indsp>
                                                        <i class='metismenu-icon'></i>Indisponível</a></li>";
                                                    echo "</ul>";
                                                echo "</li>";
                                            }                                            
                                        }

                                    echo "</ul>";                                                           
                                echo "</li>";                                
                            }
                        }
                    }

                    echo "<li>";
                        echo "<a href='../../../logout.php' id=logout>";
                            echo "<i class='metismenu-icon pe-7s-close-circle'></i>";
                            echo "Sair";
                        echo "</a>";
                    echo "</li>"; 
                ?>
            </ul>
        </div>
    </div>
</div>