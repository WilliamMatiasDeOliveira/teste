<?php

	define( 'SYS_NAME',  'Controle de Conteúdo' );

	/* ----------------------------------------------------------------------------- */

	define( 'SITE_NAME', 'Sintiespav' );
	define( 'SITE_LOGO', '../assets/img/icons/logo.png' );
	
	define( 'SITE_MAIN_IMG', '../../../../capas/' );

	define( 'SITE_MAIN_IMG_WIDTH', 1600 );
	define( 'SITE_MAIN_IMG_HEIGHT', 500 );
	
	/* Para slider half ative estas */
	/* define( 'SITE_MAIN_IMG_WIDTH', 640 );
	define( 'SITE_MAIN_IMG_HEIGHT', 358 ); */
	define( 'SITE_MAIN_IMG_QUALITY', 0.9 );

	define( 'SITE_GALLERY', '../../../../arquivos/galerias/' );
	define( 'POST_GALLERY', '../../../../posts-galerias/' );
	
	define( 'SITE_BANNER', '../../../../banners/' );
	define( 'SITE_BANNER_QUALITY', 0.9 );

	define( 'SITE_EDITOR_KEY', 'c7x5ajkdAsd90oOpsH5d92v4n5V3Salkdj73gasdg' );
	define( 'SITE_EDITOR_PATH', '/' );

	/* ----------------------------------------------------------------------------- */

	if ( ! defined( 'ABSPATH' ) ) {
		define( 'ABSPATH', __DIR__ . '/');
	}
	if ( ! defined( 'ABSPATH_VENDORS' ) ) {
		define( 'ABSPATH_VENDORS', '../../sc-vendors/' );
	}	
	if ( ! defined( 'ABSPATH_LINK' ) ) {
		define( 'ABSPATH_LINK', '../' );
	}

	if (!file_exists( __DIR__ . "/dbase.php" )) {
	    header("location:error.php");
	    die();
	} else {
		require_once( "dbase.php" ); 
	}

?>