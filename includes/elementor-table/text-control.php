<?php

if ( ! defined( 'ABSPATH' ) ) { exit; }

class XW_Elementor_Table_Text_Control extends Elementor\Base_Data_Control {
    public const TYPE = 'xw_table_text';
    private const PREFIX = 'xw-table-rich-v1:';

    public function get_type() { return self::TYPE; }

    public static function format( $value ) {
        $value = (string) $value;
        if ( 0 !== strpos( $value, self::PREFIX ) ) {
            return esc_html( $value );
        }

        return wp_kses( substr( $value, strlen( self::PREFIX ) ), array(
            'b' => array(), 'i' => array(), 'u' => array(), 'br' => array(),
        ) );
    }

    public function content_template() {
        $buttons = array(
            'bold' => array( xw_t( 'Negrita', 'Bold' ), xw_t( 'N', 'B' ) ),
            'italic' => array( xw_t( 'Cursiva', 'Italic' ), xw_t( 'C', 'I' ) ),
            'underline' => array( xw_t( 'Subrayado', 'Underline' ), xw_t( 'S', 'U' ) ),
        );
        ?>
        <div class="elementor-control-field xw-table-text-field">
            <# if ( data.show_label !== false ) { #>
                <span class="elementor-control-title">{{ data.label }}</span>
            <# } #>
            <div class="xw-table-text-buttons" role="group" aria-label="<?php echo esc_attr( xw_t( 'Formato del texto', 'Text formatting' ) ); ?>">
                <?php foreach ( $buttons as $command => $button ) : ?>
                    <button type="button" class="xw-table-text-button" data-format="<?php echo esc_attr( $command ); ?>" aria-pressed="false" aria-label="<?php echo esc_attr( $button[0] ); ?>" title="<?php echo esc_attr( $button[0] ); ?>"><?php echo esc_html( $button[1] ); ?></button>
                <?php endforeach; ?>
            </div>
            <div class="xw-table-text-input" contenteditable="true" role="textbox" aria-label="{{ data.label }}" aria-multiline="true" style="--xw-text-lines: {{ data.rows || 2 }}"></div>
        </div>
        <?php
    }
}
