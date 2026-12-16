<?php
/** Optional data table widget for Elementor. */
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'elementor/controls/register', static function( $manager ) {
    if ( ! xw_feature_enabled( 'elementor_table' ) ) { return; }
    require_once __DIR__ . '/elementor-table/text-control.php';
    $manager->register( new XW_Elementor_Table_Text_Control() );
} );

add_action( 'elementor/widgets/register', static function( $manager ) {
    if ( ! xw_feature_enabled( 'elementor_table' ) ) { return; }
    require_once __DIR__ . '/elementor-table/widget.php';
    $manager->register( new XW_Elementor_Table_Widget() );
} );

function xw_register_elementor_table_assets() {
    if ( ! did_action( 'elementor/loaded' ) || ! xw_feature_enabled( 'elementor_table' ) ) { return; }

    $file = 'assets/elementor-table/table.css';
    wp_register_style( 'xw-elementor-table', plugin_dir_url( XW_FUNCTIONS_FILE ) . $file, array(), filemtime( plugin_dir_path( XW_FUNCTIONS_FILE ) . $file ) );

    $file = 'assets/elementor-table/table.js';
    wp_register_script( 'xw-elementor-table', plugin_dir_url( XW_FUNCTIONS_FILE ) . $file, array( 'elementor-frontend' ), filemtime( plugin_dir_path( XW_FUNCTIONS_FILE ) . $file ), true );
}
add_action( 'elementor/frontend/after_register_styles', 'xw_register_elementor_table_assets' );
add_action( 'wp_enqueue_scripts', 'xw_register_elementor_table_assets' );

add_action( 'elementor/editor/after_enqueue_scripts', static function() {
    if ( ! xw_feature_enabled( 'elementor_table' ) ) { return; }
    wp_enqueue_media();
    $file = 'assets/elementor-table/editor.js';
    wp_enqueue_script( 'xw-elementor-table-editor', plugin_dir_url( XW_FUNCTIONS_FILE ) . $file, array( 'elementor-editor', 'media-editor' ), filemtime( plugin_dir_path( XW_FUNCTIONS_FILE ) . $file ), true );

    $file = 'assets/elementor-table/column-order.js';
    wp_enqueue_script( 'xw-elementor-table-order', plugin_dir_url( XW_FUNCTIONS_FILE ) . $file, array( 'elementor-editor' ), filemtime( plugin_dir_path( XW_FUNCTIONS_FILE ) . $file ), true );
    wp_localize_script( 'xw-elementor-table-order', 'xwTableColumnOrder', array(
        'move' => xw_t( 'Mover %s', 'Move %s' ),
        'hint' => xw_t( 'Arrastra o usa las flechas arriba y abajo', 'Drag or use the up and down arrow keys' ),
    ) );
} );

add_action( 'elementor/editor/after_enqueue_styles', static function() {
    if ( ! xw_feature_enabled( 'elementor_table' ) ) { return; }
    $file = 'assets/elementor-table/editor.css';
    wp_enqueue_style( 'xw-elementor-table-editor', plugin_dir_url( XW_FUNCTIONS_FILE ) . $file, array(), filemtime( plugin_dir_path( XW_FUNCTIONS_FILE ) . $file ) );
} );
