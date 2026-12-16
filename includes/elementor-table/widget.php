<?php

use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use Elementor\Utils;
use Elementor\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) { exit; }

class XW_Elementor_Table_Widget extends Widget_Base {
    private const MAX_COLUMNS = 8;

    public function get_name() { return 'xw-table'; }
    public function get_title() { return xw_t( 'Tabla', 'Table' ); }
    public function get_icon() { return 'eicon-table'; }
    public function get_categories() { return array( 'xw-suite' ); }
    public function get_keywords() { return array( 'tabla', 'table', 'datos', 'data', 'filas', 'rows', 'columns' ); }
    public function get_style_depends() { return array( 'xw-elementor-table' ); }
    public function get_script_depends() { return array( 'xw-elementor-table' ); }

    protected function get_initial_config() {
        $config = parent::get_initial_config();
        // Seed new widgets from the panel without changing the defaults used by saved tables.
        $cell = static function( $text ) {
            return array( '_id' => Utils::generate_random_string(), 'text' => $text );
        };
        $config['custom']['settings'] = array(
            'column_1_heading' => 'Lorem ipsum',
            'column_2_heading' => 'Dolor sit amet',
            'column_1_cells' => array_map( $cell, array( 'Lorem ipsum dolor sit amet', 'Consectetur adipiscing elit', 'Sed do eiusmod tempor', 'Ut enim ad minim veniam' ) ),
            'column_2_cells' => array_map( $cell, array( 'Amet consectetur', 'Adipiscing elit', 'Tempor incididunt', 'Magna aliqua' ) ),
        );
        return $config;
    }

    protected function register_controls() {
        $columns = range( 1, self::MAX_COLUMNS );
        $this->start_controls_section( 'table_content', array( 'label' => $this->get_title() ) );
        $this->add_control( 'column_count', array(
            'label' => xw_t( 'Número de columnas', 'Number of columns' ),
            'type' => Controls_Manager::SELECT,
            'options' => array_combine( $columns, $columns ),
            'default' => '2',
        ) );
        $this->add_control( 'column_order', array( 'type' => Controls_Manager::HIDDEN ) );
        $this->add_control( 'caption', array(
            'label' => xw_t( 'Título de la tabla (opcional)', 'Table caption (optional)' ),
            'type' => XW_Elementor_Table_Text_Control::TYPE,
            'label_block' => true,
            'rows' => 1,
            'show_formatting' => false,
        ) );
        $this->add_responsive_control( 'narrow_layout', array(
            'label' => xw_t( 'Ajuste de la tabla', 'Table layout' ),
            'type' => Controls_Manager::SELECT,
            'label_block' => true,
            'options' => array(
                '' => xw_t( 'Por defecto', 'Default' ),
                'fit' => xw_t( 'Ajustar al ancho disponible', 'Fit available width' ),
                'scroll' => xw_t( 'Desplazamiento horizontal', 'Horizontal scroll' ),
            ),
            'default' => 'fit',
            'selectors_dictionary' => array(
                'fit' => '0px; --xw-table-overflow-x: clip',
                'scroll' => 'var(--xw-table-scroll-width, 520px); --xw-table-overflow-x: auto',
            ),
            'selectors' => array( '{{WRAPPER}} .xw-table-frame' => '--xw-table-min-width: {{VALUE}};' ),
        ) );
        $this->add_responsive_control( 'scroll_minimum', array(
            'label' => xw_t( 'Ancho mínimo al desplazar (px)', 'Minimum scroll width (px)' ),
            'type' => Controls_Manager::NUMBER,
            'min' => 240,
            'max' => 2000,
            'step' => 1,
            'default' => 520,
            'selectors' => array( '{{WRAPPER}} .xw-table-frame' => '--xw-table-scroll-width: {{VALUE}}px;' ),
        ) );
        $this->end_controls_section();

        $cell = new Repeater();
        $cell->add_control( 'text', array(
            'label' => xw_t( 'Texto de la celda', 'Cell text' ),
            'type' => XW_Elementor_Table_Text_Control::TYPE,
            'show_label' => false,
            'rows' => 3,
            'show_image' => true,
        ) );
        $cell->add_control( 'image', array(
            'type' => Controls_Manager::MEDIA,
            'media_types' => array( 'image' ),
            'classes' => 'xw-table-cell-image-setting',
            'show_label' => false,
            'dynamic' => array( 'active' => false ),
            'ai' => array( 'active' => false ),
        ) );
        foreach ( $columns as $column ) {
            $this->register_column( $column, $cell->get_controls() );
        }

        $this->register_frame_style();
        $this->register_text_style( 'heading', xw_t( 'Cabecera', 'Header' ), 'th' );
        $this->register_text_style( 'body', xw_t( 'Filas', 'Rows' ), 'td' );
        $this->register_grid_style();
        $this->register_image_style();
    }

    private function register_column( $column, $cell_controls ) {
        $key = 'column_' . $column;
        $headings = array( xw_t( 'Categoría', 'Category' ), xw_t( 'Garantía', 'Warranty' ) );
        $examples = array(
            array( xw_t( 'Equipos portátiles', 'Portable equipment' ), xw_t( 'Estaciones base', 'Base stations' ), xw_t( 'Cámaras corporales', 'Body cameras' ), xw_t( 'Accesorios y baterías', 'Accessories and batteries' ) ),
            array( xw_t( '36 meses', '36 months' ), xw_t( '24 meses', '24 months' ), xw_t( '12 meses', '12 months' ), xw_t( '6 meses', '6 months' ) ),
        );
        $this->start_controls_section( $key . '_content', array(
            'label' => sprintf( xw_t( 'Columna %d', 'Column %d' ), $column ),
            'condition' => array( 'column_count' => array_map( 'strval', range( $column, self::MAX_COLUMNS ) ) ),
        ) );
        $this->add_control( $key . '_heading', array(
            'label' => xw_t( 'Texto de la cabecera', 'Header text' ),
            'type' => XW_Elementor_Table_Text_Control::TYPE,
            'rows' => 2,
            'default' => $headings[ $column - 1 ] ?? '',
        ) );
        $this->add_control( $key . '_cells', array(
            'label' => xw_t( 'Celdas bajo esta cabecera', 'Cells below this header' ),
            'type' => Controls_Manager::REPEATER,
            'fields' => $cell_controls,
            'default' => array_map( static function( $text ) { return array( 'text' => $text ); }, $examples[ $column - 1 ] ?? array() ),
            'title_field' => '{{ window.xwTableEditorTitle ? window.xwTableEditorTitle(text) : text }}',
            'button_text' => xw_t( 'Añadir celda', 'Add cell' ),
            'prevent_empty' => false,
        ) );
        $this->add_responsive_control( $key . '_width', array(
            'label' => xw_t( 'Ancho relativo', 'Relative width' ),
            'type' => Controls_Manager::NUMBER,
            'min' => 1,
            'max' => 20,
            'step' => 1,
            'default' => 1 === $column ? 2 : 1,
            'description' => xw_t( 'Un valor de 2 ocupa el doble de espacio que uno de 1.', 'A value of 2 takes twice as much space as 1.' ),
            'selectors' => array( '{{WRAPPER}} .xw-table-frame' => '--xw-table-weight-' . $column . ': clamp(1, {{VALUE}}, 20);' ),
        ) );
        // Keep saved alignment overrides as fallbacks for existing columns.
        $selector = '{{WRAPPER}} .xw-table__column-' . $column;
        foreach ( array( 'head', 'body' ) as $part ) {
            $this->add_responsive_control( $key . '_' . $part . '_align', array(
                'type' => Controls_Manager::HIDDEN,
                'selectors' => array( $selector => '--xw-column-' . $part . '-align: {{VALUE}};' ),
            ) );
        }
        $this->end_controls_section();
    }

    private function add_alignment( $key, $label, $selector, $property, $layout = false ) {
        $this->add_responsive_control( $key, array(
            'label' => $label,
            'type' => Controls_Manager::CHOOSE,
            'options' => array(
                ( $layout ? 'flex-start' : 'left' ) => array( 'title' => xw_t( 'Izquierda', 'Left' ), 'icon' => 'eicon-text-align-left' ),
                'center' => array( 'title' => xw_t( 'Centro', 'Center' ), 'icon' => 'eicon-text-align-center' ),
                ( $layout ? 'flex-end' : 'right' ) => array( 'title' => xw_t( 'Derecha', 'Right' ), 'icon' => 'eicon-text-align-right' ),
            ),
            'selectors' => array( $selector => $property . ': {{VALUE}};' ),
        ) );
    }

    private function add_color( $key, $label, $selector, $property, $condition = array() ) {
        $this->add_control( $key, array(
            'label' => $label,
            'type' => Controls_Manager::COLOR,
            'condition' => $condition,
            'selectors' => array( $selector => $property . ': {{VALUE}};' ),
        ) );
    }

    private function register_frame_style() {
        $layout = '{{WRAPPER}} .xw-table-layout';
        $frame = '{{WRAPPER}} .xw-table-frame';
        $this->start_controls_section( 'frame_style', array( 'label' => xw_t( 'Tabla y borde exterior', 'Table and outer border' ), 'tab' => Controls_Manager::TAB_STYLE ) );
        $this->add_responsive_control( 'frame_width', array(
            'label' => xw_t( 'Ancho de la tabla', 'Table width' ),
            'type' => Controls_Manager::SLIDER,
            'size_units' => array( '%', 'px' ),
            'range' => array( '%' => array( 'min' => 10, 'max' => 100 ), 'px' => array( 'min' => 120, 'max' => 2000 ) ),
            'selectors' => array( $frame => 'width: {{SIZE}}{{UNIT}};' ),
        ) );
        $this->add_alignment( 'frame_alignment', xw_t( 'Alineación de la tabla', 'Table alignment' ), $layout, '--xw-table-justify', true );
        $this->add_group_control( Group_Control_Border::get_type(), array( 'name' => 'frame_border', 'selector' => $frame ) );
        $this->add_responsive_control( 'frame_radius', array(
            'label' => xw_t( 'Redondeado exterior', 'Outer border radius' ),
            'type' => Controls_Manager::DIMENSIONS,
            'size_units' => array( 'px', '%' ),
            'selectors' => array( $frame => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ),
        ) );
        $this->end_controls_section();
    }

    private function register_text_style( $part, $label, $tag ) {
        $frame = '{{WRAPPER}} .xw-table-frame';
        $cells = $frame . ' ' . $tag;
        $is_header = 'heading' === $part;
        $this->start_controls_section( $part . '_style', array( 'label' => $label, 'tab' => Controls_Manager::TAB_STYLE ) );
        $this->add_group_control( Group_Control_Typography::get_type(), array( 'name' => $part . '_typography', 'selector' => $cells ) );
        $this->add_color( $part . '_color', xw_t( 'Color del texto', 'Text color' ), $cells, 'color' );
        $this->add_alignment( $part . '_alignment', xw_t( 'Alineación del texto', 'Text alignment' ), $frame, '--xw-table-' . $part . '-align' );
        $this->add_responsive_control( $part . '_padding', array(
            'label' => xw_t( 'Espacio interior', 'Cell padding' ),
            'type' => Controls_Manager::DIMENSIONS,
            'size_units' => array( 'px', 'em', 'rem' ),
            'selectors' => array( $cells => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ),
        ) );
        if ( $is_header ) {
            $this->add_color( 'heading_background', xw_t( 'Fondo de la cabecera', 'Header background' ), $frame, '--xw-table-heading-bg' );
        } else {
            $this->add_control( 'striped', array(
                'label' => xw_t( 'Alternar el fondo de las filas', 'Alternate row backgrounds' ),
                'type' => Controls_Manager::SWITCHER,
                'default' => 'yes',
            ) );
            $this->add_color( 'row_background', xw_t( 'Fondo de las filas', 'Row background' ), $frame, '--xw-table-row-bg' );
            $this->add_color( 'striped_background', xw_t( 'Fondo de las filas pares', 'Even row background' ), $frame, '--xw-table-even-bg', array( 'striped' => 'yes' ) );
        }
        $this->end_controls_section();
    }

    private function register_grid_style() {
        $frame = '{{WRAPPER}} .xw-table-frame';
        $this->start_controls_section( 'grid_style', array( 'label' => xw_t( 'Bordes interiores', 'Inner borders' ), 'tab' => Controls_Manager::TAB_STYLE ) );
        $this->add_control( 'grid_lines', array(
            'label' => xw_t( 'Separadores', 'Dividers' ),
            'type' => Controls_Manager::SELECT,
            'options' => array(
                'none' => xw_t( 'Ninguno', 'None' ),
                'rows' => xw_t( 'Entre filas', 'Between rows' ),
                'columns' => xw_t( 'Entre columnas', 'Between columns' ),
                'both' => xw_t( 'Entre filas y columnas', 'Between rows and columns' ),
            ),
            'default' => 'columns',
        ) );
        $visible = array( 'grid_lines!' => 'none' );
        $this->add_control( 'grid_style_type', array(
            'label' => xw_t( 'Tipo de línea', 'Line style' ),
            'type' => Controls_Manager::SELECT,
            'options' => array( 'solid' => xw_t( 'Sólida', 'Solid' ), 'dashed' => xw_t( 'Discontinua', 'Dashed' ), 'dotted' => xw_t( 'Punteada', 'Dotted' ) ),
            'default' => 'solid',
            'condition' => $visible,
            'selectors' => array( $frame => '--xw-table-line-style: {{VALUE}};' ),
        ) );
        $this->add_responsive_control( 'grid_width', array(
            'label' => xw_t( 'Grosor', 'Width' ),
            'type' => Controls_Manager::SLIDER,
            'size_units' => array( 'px' ),
            'range' => array( 'px' => array( 'min' => 0, 'max' => 12 ) ),
            'condition' => $visible,
            'selectors' => array( $frame => '--xw-table-line-width: {{SIZE}}{{UNIT}};' ),
        ) );
        $this->add_color( 'grid_color', xw_t( 'Color de línea', 'Line color' ), $frame, '--xw-table-line-color', $visible );
        $this->end_controls_section();
    }

    private function register_image_style() {
        $image = '{{WRAPPER}} .xw-table-frame .xw-table .xw-table-cell-image img';
        $this->start_controls_section( 'images_style', array(
            'label' => xw_t( 'Imágenes', 'Images' ),
            'tab' => Controls_Manager::TAB_STYLE,
        ) );
        $this->add_responsive_control( 'image_width', array(
            'label' => xw_t( 'Ancho', 'Width' ),
            'type' => Controls_Manager::SLIDER,
            'size_units' => array( 'px', '%' ),
            'range' => array( 'px' => array( 'min' => 1, 'max' => 1200 ), '%' => array( 'min' => 1, 'max' => 100 ) ),
            'selectors' => array( $image => 'width: {{SIZE}}{{UNIT}};' ),
        ) );
        $this->add_responsive_control( 'image_height', array(
            'label' => xw_t( 'Alto', 'Height' ),
            'type' => Controls_Manager::SLIDER,
            'size_units' => array( 'px' ),
            'range' => array( 'px' => array( 'min' => 1, 'max' => 1200 ) ),
            'selectors' => array( $image => 'height: {{SIZE}}{{UNIT}};' ),
        ) );
        $this->add_responsive_control( 'image_fit', array(
            'label' => xw_t( 'Ajuste de imagen (object-fit)', 'Image fit (object-fit)' ),
            'type' => Controls_Manager::SELECT,
            'options' => array(
                '' => xw_t( 'Por defecto', 'Default' ),
                'contain' => xw_t( 'Mostrar completa', 'Contain' ),
                'cover' => xw_t( 'Cubrir', 'Cover' ),
                'fill' => xw_t( 'Estirar', 'Fill' ),
                'scale-down' => xw_t( 'Reducir si hace falta', 'Scale down' ),
                'none' => xw_t( 'Tamaño original', 'None' ),
            ),
            'selectors' => array( $image => 'object-fit: {{VALUE}};' ),
        ) );
        $this->add_responsive_control( 'image_gap', array(
            'label' => xw_t( 'Separación del texto', 'Space from text' ),
            'type' => Controls_Manager::SLIDER,
            'size_units' => array( 'px' ),
            'range' => array( 'px' => array( 'min' => 0, 'max' => 80 ) ),
            'selectors' => array( '{{WRAPPER}} .xw-table-cell-text + .xw-table-cell-image' => 'margin-block-start: {{SIZE}}{{UNIT}};' ),
        ) );
        $this->add_group_control( Group_Control_Border::get_type(), array( 'name' => 'image_border', 'selector' => $image ) );
        $this->add_responsive_control( 'image_radius', array(
            'label' => xw_t( 'Radio del borde', 'Border radius' ),
            'type' => Controls_Manager::DIMENSIONS,
            'size_units' => array( 'px', '%' ),
            'selectors' => array( $image => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ),
        ) );
        $this->add_group_control( Group_Control_Box_Shadow::get_type(), array( 'name' => 'image_shadow', 'selector' => $image ) );
        $this->end_controls_section();
    }

    protected function render() {
        if ( ! xw_feature_enabled( 'elementor_table' ) ) { return; }

        $settings = $this->get_settings_for_display();
        $count = max( 1, min( self::MAX_COLUMNS, (int) $settings['column_count'] ) );
        $columns = array();
        $row_count = 0;
        $weights = array();
        $visible_columns = range( 1, $count );
        $saved_order = explode( ',', (string) ( $settings['column_order'] ?? '' ) );
        $ordered_columns = array_unique( array_merge( array_intersect( $saved_order, $visible_columns ), $visible_columns ) );
        foreach ( $ordered_columns as $column ) {
            $column = (int) $column;
            $key = 'column_' . $column;
            $cells = array_values( (array) ( $settings[ $key . '_cells' ] ?? array() ) );
            $width = max( 1, min( 20, (int) ( ( $settings[ $key . '_width' ] ?? '' ) ?: ( 1 === $column ? 2 : 1 ) ) ) );
            $columns[ $column ] = array( 'heading' => $settings[ $key . '_heading' ] ?? '', 'cells' => $cells );
            $weights[ $column ] = 'var(--xw-table-weight-' . $column . ', ' . $width . ')';
            $row_count = max( $row_count, count( $cells ) );
        }

        $caption = trim( (string) ( $settings['caption'] ?? '' ) );
        $caption_html = XW_Elementor_Table_Text_Control::format( $caption );
        $caption_text = trim( wp_strip_all_tags( str_replace( '<br>', ' ', $caption_html ) ) );
        $scroll = 'scroll' === ( $settings['narrow_layout'] ?? 'fit' );
        $scroll_width = max( 240, min( 2000, (int) ( ( $settings['scroll_minimum'] ?? '' ) ?: 520 ) ) );
        $striped = 'yes' === $settings['striped'];
        $grid = in_array( $settings['grid_lines'], array( 'rows', 'columns', 'both' ), true ) ? $settings['grid_lines'] : 'none';
        ?>
        <div class="xw-table-layout">
            <div class="xw-table-frame<?php echo $scroll ? ' xw-table--scroll' : ''; ?>" style="--xw-table-scroll-default: <?php echo esc_attr( (string) $scroll_width ); ?>px">
                <div class="xw-table-overflow" data-scroll-label="<?php echo esc_attr( $caption_text ?: xw_t( 'Tabla con desplazamiento horizontal', 'Horizontally scrollable table' ) ); ?>">
                    <table class="xw-table xw-table--grid-<?php echo esc_attr( $grid ); ?><?php echo $striped ? ' xw-table--striped' : ''; ?>">
                        <?php if ( '' !== $caption_text ) : ?><caption><?php echo $caption_html; // Escaped or restricted to inline formatting by the text control. ?></caption><?php endif; ?>
                        <colgroup>
                            <?php foreach ( $weights as $weight ) : ?>
                                <col style="width: <?php echo esc_attr( 'calc(100% * ' . $weight . ' / (' . implode( ' + ', $weights ) . '))' ); ?>">
                            <?php endforeach; ?>
                        </colgroup>
                        <thead>
                            <tr>
                                <?php foreach ( $columns as $column => $data ) : ?>
                                    <th scope="col" class="xw-table__column-<?php echo esc_attr( (string) $column ); ?>"><?php echo XW_Elementor_Table_Text_Control::format( $data['heading'] ); ?></th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                        <?php if ( $row_count ) : ?>
                            <tbody>
                                <?php for ( $row = 0; $row < $row_count; ++$row ) : ?>
                                    <tr>
                                        <?php foreach ( $columns as $column => $data ) : ?>
                                            <td class="xw-table__column-<?php echo esc_attr( (string) $column ); ?>"><?php $this->render_cell( $data['cells'][ $row ] ?? array() ); ?></td>
                                        <?php endforeach; ?>
                                    </tr>
                                <?php endfor; ?>
                            </tbody>
                        <?php endif; ?>
                    </table>
                </div>
            </div>
        </div>
        <?php
    }

    private function render_cell( $cell ) {
        $text = XW_Elementor_Table_Text_Control::format( $cell['text'] ?? '' );
        $image = $cell['image'] ?? array();
        $id = absint( $image['id'] ?? 0 );
        $html = $id ? wp_get_attachment_image( $id, 'medium_large' ) : '';
        if ( ! $html && ! empty( $image['url'] ) ) {
            $url = esc_url( $image['url'], array( 'http', 'https' ) );
            if ( $url ) {
                $html = '<img src="' . $url . '" alt="" loading="lazy" decoding="async">';
            }
        }

        if ( ! $html ) {
            echo $text; // Escaped or restricted to inline formatting by the text control.
            return;
        }
        if ( '' !== trim( wp_strip_all_tags( $text ) ) ) {
            echo '<span class="xw-table-cell-text">' . $text . '</span>';
        }
        echo '<span class="xw-table-cell-image">' . $html . '</span>';
    }
}
