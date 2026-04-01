<div class="app-header header-shadow position-fixed fixed-top w-100">
    <div class="app-header__logo d-flex align-items-center px-4">
        <div class="logo-src"><img src="../../../<?php echo SITE_LOGO; ?>"></div>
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
    <div class="app-header__mobile-menu d-none px-4 align-items-center">
        <div>
            <button type="button" class="hamburger hamburger--elastic mobile-toggle-nav">
                <span class="hamburger-box">
                    <span class="hamburger-inner"></span>
                </span>
            </button>
        </div>
    </div>
    <div class="app-header__menu d-none px-4 align-items-center">
        <span>
            <button type="button" class="btn-icon btn-icon-only btn btn-primary btn-sm mobile-toggle-header-nav">
                <span class="btn-icon-wrapper">
                    <i class="fa fa-ellipsis-v fa-w-6"></i>
                </span>
            </button>
        </span>
    </div>
    <div class="app-header__content">
        <div class="app-header-right d-flex ml-auto align-items-center">
            <div class="header-btn-lg pr-0">
                <div class="widget-content p-0">
                    <div class="widget-content-wrapper">
                        <div class="widget-content-left">
                            <div class="btn-group">
                                <a data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="p-0 btn">
                                    <img width="42" class="rounded-circle" src="../../sc-assets/images/avatars/user.jpg" alt="">
                                    <i class="fa fa-angle-down ml-2 opacity-8"></i>
                                </a>
                                <div tabindex="-1" role="menu" aria-hidden="true" class="dropdown-menu dropdown-menu-right">
                                    <a href="<?php echo ABSPATH_LINK ?>user/user-edit.php" class="dropdown-item">Meus dados</a>
                                    <a href="../../../logout.php" class="dropdown-item">Sair</a>
                                </div>
                            </div>
                        </div>
                        <div class="widget-content-left  ml-3 header-user-info">
                            <div class="widget-heading">
                                <?php 
                                    $user_info = $core->userInfo(); 
                                    echo $user_info["username"];
                                ?>
                            </div>
                            <div class="widget-subheading">
                                Administrador
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>