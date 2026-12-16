<?php
/** Optional data table widget for Elementor. */
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'elementor/widgets/register', static function( $manager ) {
    if ( ! xw_feature_enabled( 'elementor_table' ) ) { return; }
    require_once __DIR__ . '/elementor-table/widget.php';
    $manager->register( new XW_Elementor_Table_Widget() );
} );

function xw_register_elementor_table_styles() {
    if ( ! did_action( 'elementor/loaded' ) || ! xw_feature_enabled( 'elementor_table' ) ) { return; }

    $file = 'assets/elementor-table/table.css';
    wp_register_style( 'xw-elementor-table', plugin_dir_url( XW_FUNCTIONS_FILE ) . $file, array(), filemtime( plugin_dir_path( XW_FUNCTIONS_FILE ) . $file ) );
}
add_action( 'elementor/frontend/after_register_styles', 'xw_register_elementor_table_styles' );
add_action( 'wp_enqueue_scripts', 'xw_register_elementor_table_styles' );
