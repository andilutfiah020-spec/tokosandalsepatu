<?php
/**
 * LangkahKita Shoes - functions
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function langkahkita_setup() {
	add_theme_support( 'title-tag' );
}
add_action( 'after_setup_theme', 'langkahkita_setup' );

/* Preconnect untuk Google Fonts + warna bar browser */
function langkahkita_head_extras() {
	echo '<meta name="theme-color" content="#1e293b" />' . "\n";
	echo '<link rel="preconnect" href="https://fonts.googleapis.com" />' . "\n";
	echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />' . "\n";
}
add_action( 'wp_head', 'langkahkita_head_extras', 1 );

function langkahkita_assets() {
	$dir = get_template_directory();
	$uri = get_template_directory_uri();

	wp_enqueue_style(
		'langkahkita-fonts',
		'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'langkahkita-style',
		get_stylesheet_uri(),
		array( 'langkahkita-fonts' ),
		filemtime( get_stylesheet_directory() . '/style.css' )
	);

	// Dimuat di footer agar elemen #appRoot, #overlay, dan #toast sudah ada.
	wp_enqueue_script(
		'langkahkita-app',
		$uri . '/assets/js/app.js',
		array(),
		filemtime( $dir . '/assets/js/app.js' ),
		true
	);

	// Baca data toko & produk dari assets/data/products.json lalu kirim ke JavaScript.
	$json_file = $dir . '/assets/data/products.json';
	$data      = array( 'version' => 1, 'stores' => array(), 'products' => array() );
	if ( file_exists( $json_file ) ) {
		$decoded = json_decode( file_get_contents( $json_file ), true );
		if ( is_array( $decoded ) ) {
			$data = $decoded;
		}
	}
	wp_add_inline_script(
		'langkahkita-app',
		'window.LANGKAHKITA_DATA = ' . wp_json_encode( $data ) . ';',
		'before'
	);
}
add_action( 'wp_enqueue_scripts', 'langkahkita_assets' );
