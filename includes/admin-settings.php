<?php
/**
 * Pantalla y utilidades de configuración de Creative Pear Suite.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Devuelve el idioma de interfaz compatible con el plugin.
 *
 * @return string
 */
function xw_interface_language() {
    $locale = function_exists( 'determine_locale' ) ? determine_locale() : get_locale();

    return 0 === strpos( strtolower( (string) $locale ), 'es' ) ? 'es' : 'en';
}

/**
 * Selecciona un texto en español o inglés según el idioma de WordPress.
 *
 * @param string $spanish Texto en español.
 * @param string $english Texto en inglés.
 * @return string
 */
function xw_t( $spanish, $english ) {
    return 'es' === xw_interface_language() ? $spanish : $english;
}

function xw_get_feature_definitions() {
    return array(
        'assets_styles' => array(
            'title'       => xw_t( 'Estilos CSS globales', 'Global CSS styles' ),
            'description' => xw_t( 'Elige qué estilos CSS de la suite se aplican en la web.', 'Choose which CSS styles from the suite are applied to the website.' ),
            'settings'    => true,
        ),
        'classic_editor' => array(
            'title'       => xw_t( 'Editor clásico', 'Classic editor' ),
            'description' => xw_t( 'Desactiva el editor de bloques para entradas, páginas y widgets.', 'Disables the block editor for posts, pages, and widgets.' ),
        ),
        'duplicate_page' => array(
            'title'       => 'Duplicate page',
            'description' => xw_t( 'Duplica páginas, entradas y contenido compatible conservando el diseño y sus campos.', 'Duplicates pages, posts and supported content while preserving their layout and fields.' ),
            'settings'    => true,
        ),
        'comments_control' => array(
            'title'       => xw_t( 'Comentarios', 'Comments' ),
            'description' => xw_t( 'Controla dónde se permiten comentarios y reseñas, sin borrar los existentes.', 'Control where comments and reviews are allowed without deleting existing ones.' ),
            'settings'    => true,
        ),
        'hide_wp_version' => array(
            'title'       => xw_t( 'Ocultar versión de WordPress', 'Hide WordPress version' ),
            'description' => xw_t( 'Elimina la etiqueta generator del código fuente público.', 'Removes the generator tag from the public source code.' ),
        ),
        'webp_compress' => array(
            'title'       => 'WebP - Compress',
            'description' => xw_t( 'Convierte, comprime y redimensiona imágenes nuevas en WebP sin servicios externos.', 'Converts, compresses, and resizes new images to WebP without external services.' ),
            'settings'    => true,
        ),
        'login_customization' => array(
            'title'       => xw_t( 'Personalizar acceso', 'Customize login' ),
            'description' => xw_t( 'Aplica el logotipo, los colores y el estilo personalizado a wp-login.php.', 'Applies the logo, colors, and custom styling to wp-login.php.' ),
            'settings'    => true,
        ),
        'hide_admin_bar' => array(
            'title'       => xw_t( 'Ocultar barra a no administradores', 'Hide admin bar for non-administrators' ),
            'description' => xw_t( 'Oculta la barra superior en la web para usuarios que no son administradores.', 'Hides the top admin bar on the website for non-administrator users.' ),
        ),
        'admin_bar_style' => array(
            'title'       => xw_t( 'Estilo compacto de la barra superior', 'Compact admin bar style' ),
            'description' => xw_t( 'Compacta la barra de administración en escritorio y alinea iconos, avatar y menús en móvil.', 'Compacts the desktop admin bar and aligns icons, avatar and menus on mobile.' ),
        ),
        'admin_branding' => array(
            'title'       => xw_t( 'Marca del administrador', 'Admin branding' ),
            'description' => xw_t( 'Oculta el logo de WordPress y personaliza el texto enlazado del pie del administrador.', 'Hides the WordPress logo and customizes the linked admin footer text.' ),
            'settings'    => true,
        ),
        'back_to_top' => array(
            'title'       => xw_t( 'Volver arriba', 'Back to top' ),
            'description' => xw_t( 'Muestra un botón con progreso de lectura que regresa suavemente al inicio de la página.', 'Displays a reading-progress button that smoothly returns to the top of the page.' ),
            'settings'    => true,
        ),
        'whatsapp_button' => array(
            'title'       => xw_t( 'Botón flotante de WhatsApp', 'Floating WhatsApp button' ),
            'description' => xw_t( 'Muestra un acceso flotante configurable que abre una conversación con el número indicado.', 'Displays a configurable floating shortcut that opens a conversation with the specified number.' ),
            'settings'    => true,
        ),
        'elementor_email_admin_style' => array(
            'title'       => xw_t( 'Form Elementor: correo del administrador', 'Form Elementor: admin email styles' ),
            'description' => xw_t( 'Organiza el correo del formulario con sus campos y metadatos activados. Solo para el mensaje predeterminado [all-fields].', 'Organizes the form email with its fields and enabled metadata. Only for the default [all-fields] message.' ),
            'settings'    => true,
        ),
        'elementor_email_customer_style' => array(
            'title'       => xw_t( 'Form Elementor: correo del cliente', 'Form Elementor: customer email styles' ),
            'description' => xw_t( 'Da estilo a la confirmación de Email 2 ya configurado en Elementor, con un mensaje breve editable.', 'Styles the confirmation from Email 2 already configured in Elementor, with an editable short message.' ),
            'settings'    => true,
        ),
        'elementor_table' => array(
            'title'       => xw_t( 'Tabla', 'Table' ),
            'description' => xw_t( 'Añade un widget de Elementor para crear tablas con cabeceras, filas alternas y opciones para móvil.', 'Adds an Elementor widget for tables with headers, alternating rows, and mobile layout options.' ),
        ),
        'elementor_wishlist' => array(
            'title'       => 'Wishlist',
            'description' => xw_t( 'Añade tres widgets a Elementor: tabla de deseos, icono con contador y botón para guardar productos.', 'Adds three Elementor widgets: wishlist table, counter icon, and save-product button.' ),
            'settings'    => true,
        ),
        'elementor_messages' => array(
            'title'       => xw_t( 'Form Elementor: mensajes flotantes', 'Form Elementor: floating messages' ),
            'description' => xw_t( 'Muestra avisos flotantes con los mensajes predeterminados en el idioma de WordPress. Respeta los textos personalizados en Elementor.', 'Shows floating notices with default messages in the WordPress site language. Keeps custom text set in Elementor.' ),
        ),
        'elementor_phone_mask' => array(
            'title'       => xw_t( 'Form Elementor: máscara de teléfono', 'Form Elementor: phone mask' ),
            'description' => xw_t( 'Formatea y valida números telefónicos en formularios de Elementor.', 'Formats and validates phone numbers in Elementor forms.' ),
            'settings'    => true,
        ),
        'elementor_date_input' => array(
            'title'       => xw_t( 'Form Elementor: fecha', 'Form Elementor: date' ),
            'description' => xw_t( 'Permite escribir dd/mm/aaaa con teclado numérico y elegir mes y año juntos en el calendario.', 'Allows typing dd/mm/yyyy with a numeric keyboard and choosing month and year together in the calendar.' ),
        ),
        'elementor_appointments' => array(
            'title'       => xw_t( 'Form Elementor: citas', 'Form Elementor: appointments' ),
            'description' => xw_t( 'Añade el campo Cita a los formularios y una agenda privada con horarios, días bloqueados y reservas.', 'Adds an Appointment form field and a private schedule with working hours, blocked dates and bookings.' ),
            'settings'    => true,
        ),
        'elementor_email_mask' => array(
            'title'       => xw_t( 'Form Elementor: limpieza de correo', 'Form Elementor: email cleanup' ),
            'description' => xw_t( 'Evita espacios y caracteres no válidos en campos de correo de Elementor.', 'Prevents spaces and invalid characters in Elementor email fields.' ),
        ),
        'elementor_message_mask' => array(
            'title'       => xw_t( 'Form Elementor: validación de mensajes', 'Form Elementor: message validation' ),
            'description' => xw_t( 'Acepta letras del español e inglés y bloquea enlaces y otros alfabetos en los mensajes, también en el servidor.', 'Accepts Spanish and English letters and blocks links and other alphabets in messages, including server validation.' ),
        ),
        'elementor_form_security' => array(
            'title'       => xw_t( 'Form Elementor: seguridad de formularios', 'Form Elementor: form security' ),
            'description' => xw_t( 'Limita la frecuencia de envío por dirección IP en los formularios de Elementor del sitio.', 'Limits how often each IP address can submit Elementor forms on this site.' ),
            'settings'    => true,
        ),
        'woocommerce_smart_filter' => array(
            'title'       => 'Smart Filter',
            'description' => xw_t( 'Crea grupos de filtros de WooCommerce y conéctalos a tu Loop Grid de productos en Elementor.', 'Build WooCommerce filter groups and connect them to your Elementor product Loop Grid.' ),
            'settings'    => true,
        ),
        'woocommerce_product_price' => array(
            'title'       => xw_t( 'Precio en oferta', 'Sale price' ),
            'description' => xw_t( 'Añade un widget de precios de WooCommerce con estilos independientes para el precio actual y el original tachado.', 'Adds a WooCommerce price widget with independent styles for the current and crossed-out original price.' ),
            'settings'    => true,
        ),
        'woocommerce_product_savings' => array(
            'title'       => xw_t( 'Valor relativo y absoluto', 'Relative and absolute savings' ),
            'description' => xw_t( 'Añade un widget de Elementor que muestra el ahorro de la oferta como porcentaje o importe.', 'Adds an Elementor widget showing sale savings as a percentage or amount.' ),
            'settings'    => true,
        ),
        'woocommerce_quantity_buttons' => array(
            'title'       => 'Quantity Plus Minus Button',
            'description' => xw_t( 'Añade botones + y − a los campos de cantidad de WooCommerce, con colores y dimensiones configurables.', 'Adds + and − buttons to WooCommerce quantity inputs, with configurable colors and dimensions.' ),
            'settings'    => true,
        ),
        'woocommerce_orders_menu' => array(
            'title'       => xw_t( 'WooCommerce: Pedidos en el menú principal', 'WooCommerce: Orders in the main menu' ),
            'description' => xw_t( 'Mueve Pedidos fuera del submenú y lo coloca justo debajo de WooCommerce, conservando su contador y permisos.', 'Moves Orders out of the submenu and places it directly below WooCommerce, preserving its count and permissions.' ),
        ),
        'woocommerce_auto_cart' => array(
            'title'       => xw_t( 'WooCommerce: actualizar carrito automáticamente', 'WooCommerce: update cart automatically' ),
            'description' => xw_t( 'Actualiza el importe del carrito después de cambiar la cantidad de un producto.', 'Updates the cart total after changing a product quantity.' ),
            'settings'    => true,
        ),
        'woocommerce_checkout_product_images' => array(
            'title'       => xw_t( 'WooCommerce: mostrar imágenes en el checkout', 'WooCommerce: show product images at checkout' ),
            'description' => xw_t( 'Muestra una miniatura del producto junto a su nombre en el resumen del pedido.', 'Displays a product thumbnail next to its name in the order summary.' ),
        ),
        'woocommerce_cart_css' => array(
            'title'       => xw_t( 'WooCommerce: CSS del carrito', 'WooCommerce: cart CSS' ),
            'description' => xw_t( 'Separa las variaciones del título en el carrito y mini carrito sin sobrescribir la tipografía configurada en Elementor.', 'Separates variations from the product title in the cart and mini cart without overriding typography configured in Elementor.' ),
        ),
        'woocommerce_checkout_css' => array(
            'title'       => xw_t( 'WooCommerce: CSS checkout', 'WooCommerce: checkout CSS' ),
            'description' => xw_t( 'Mejora el espacio de productos, cantidades, subtotales y métodos de envío en el resumen del pedido.', 'Improves the layout of products, quantities, subtotals, and shipping methods in the order summary.' ),
        ),
        'woocommerce_shipping' => array(
            'title'       => 'WooCommerce Shipping',
            'description' => xw_t( 'Ordena los métodos de envío, selecciona el más económico y permite añadir cargos por rangos del subtotal.', 'Sorts shipping methods, selects the lowest-priced option, and can add fees based on subtotal ranges.' ),
            'settings'    => true,
        ),
        'variation_swatches' => array(
            'title'       => 'Variation Swatches',
            'description' => xw_t( 'Convierte las variaciones del producto individual en botones, colores o imágenes configurables.', 'Turns single-product variations into configurable buttons, colors, or images.' ),
            'settings'    => true,
        ),
        'woocommerce_product_hover_image' => array(
            'title'       => xw_t( 'WooCommerce: segunda imagen al pasar el cursor', 'WooCommerce: second image on hover' ),
            'description' => xw_t( 'Cambia la imagen principal por la primera imagen de la galería en los listados de productos.', 'Changes the main image to the first gallery image in product listings.' ),
            'settings'    => true,
        ),
        'woocommerce_hide_cart_shipping' => array(
            'title'       => xw_t( 'WooCommerce: ocultar envío en el carrito', 'WooCommerce: hide shipping in the cart' ),
            'description' => xw_t( 'Oculta el cálculo y los costes de envío únicamente en el carrito; se mantienen en el checkout.', 'Hides shipping calculations and costs only in the cart; they remain available at checkout.' ),
        ),
        'woocommerce_require_account_email' => array(
            'title'       => xw_t( 'WooCommerce: correo de cuenta obligatorio', 'WooCommerce: require account email' ),
            'description' => xw_t( 'Para usuarios conectados, usa el correo de la cuenta en el checkout y evita que sea modificado.', 'For logged-in users, uses the account email at checkout and prevents it from being changed.' ),
        ),
        'woocommerce_hide_success_messages' => array(
            'title'       => xw_t( 'WooCommerce: ocultar mensajes de confirmación', 'WooCommerce: hide confirmation messages' ),
            'description' => xw_t( 'Oculta únicamente los avisos de éxito como “producto añadido” o “carrito actualizado”; mantiene visibles los errores y la información.', 'Hides only success notices such as “product added” or “cart updated”; errors and information remain visible.' ),
        ),
        'woocommerce_delete_product_images' => array(
            'title'       => xw_t( 'WooCommerce: eliminar imágenes con el producto', 'WooCommerce: delete images with product' ),
            'description' => xw_t( 'Elimina permanentemente sus imágenes al borrar un producto y conserva las usadas por otro producto.', 'Permanently deletes its images with the product while preserving images used by another product.' ),
        ),
        'admin_notices' => array(
            'title'       => xw_t( 'Organizar anuncios del escritorio', 'Organize dashboard notices' ),
            'description' => xw_t( 'Oculta avisos fuera del escritorio y los agrupa allí en un acordeón.', 'Hides notices outside the dashboard and groups them there in an accordion.' ),
        ),
    );
}

/**
 * Organiza las funciones en las secciones visibles de la pantalla de ajustes.
 *
 * @return array
 */
function xw_get_feature_groups() {
    return array(
        'wordpress' => array(
            'title'       => 'WordPress',
            'description' => xw_t( 'Funciones generales del sitio y del administrador.', 'General website and administrator features.' ),
            'features'    => array(
                'assets_styles',
                'classic_editor',
                'duplicate_page',
                'comments_control',
                'hide_wp_version',
                'webp_compress',
                'login_customization',
                'hide_admin_bar',
                'admin_bar_style',
                'admin_branding',
                'back_to_top',
                'whatsapp_button',
                'admin_notices',
            ),
        ),
        'elementor' => array(
            'title'       => 'Elementor',
            'description' => xw_t( 'Widgets y funciones para Elementor.', 'Widgets and features for Elementor.' ),
            'features'    => array(
                'elementor_email_admin_style',
                'elementor_email_customer_style',
                'elementor_table',
                'elementor_messages',
                'elementor_phone_mask',
                'elementor_date_input',
                'elementor_appointments',
                'elementor_email_mask',
                'elementor_message_mask',
                'elementor_form_security',
            ),
        ),
        'woocommerce' => array(
            'title'       => 'WooCommerce',
            'description' => xw_t( 'Funciones específicas para tiendas WooCommerce.', 'Features specifically for WooCommerce stores.' ),
            'features'    => array(
                'woocommerce_product_savings',
                'woocommerce_product_price',
                'elementor_wishlist',
                'woocommerce_smart_filter',
                'woocommerce_quantity_buttons',
                'woocommerce_orders_menu',
                'woocommerce_auto_cart',
                'woocommerce_checkout_product_images',
                'woocommerce_cart_css',
                'woocommerce_checkout_css',
                'woocommerce_shipping',
                'variation_swatches',
                'woocommerce_product_hover_image',
                'woocommerce_hide_cart_shipping',
                'woocommerce_require_account_email',
                'woocommerce_hide_success_messages',
                'woocommerce_delete_product_images',
            ),
        ),
    );
}

function xw_get_default_settings() {
    $features = array();

    foreach ( xw_get_feature_definitions() as $key => $definition ) {
        if ( ! empty( $definition['standalone'] ) ) { continue; }
        $features[ $key ] = 0;
    }

    return array(
        'features' => $features,
        'comments' => array( 'global' => 0, 'posts' => 0, 'products' => 0, 'pages' => 0 ),
        'duplicate_page' => xw_duplicate_defaults(),
        'wishlist' => array( 'page_id' => 0 ),
        'quantity_buttons' => xw_quantity_defaults(),
        'login'    => array(
            'primary_color'     => '',
            'button_text_color' => '',
            'logo_url'          => '',
            'logo_width'       => 200,
        ),
        'styles'   => array(
            'primary_color'         => '',
            'scrollbar_width'       => '',
            'scrollbar_track_color' => '',
            'scrollbar_thumb_color' => '',
            'scrollbar_radius'      => '',
            'rules'                 => array_fill_keys( array_keys( xw_global_style_files() ), 1 ),
        ),
        'admin_branding' => array(
            'footer_html' => xw_t(
                'Sitio creado por <a href="https://creativepearagency.com" target="_blank" rel="noopener noreferrer">Creative Pear Agency</a>.',
                'Website created by <a href="https://creativepearagency.com" target="_blank" rel="noopener noreferrer">Creative Pear Agency</a>.'
            ),
        ),
        'back_to_top' => array(
            'icon'              => 'arrow-up',
            'position'          => 'bottom-right',
            'shape'             => 'circle',
            'vertical_margin'   => 20,
            'horizontal_margin' => 20,
            'offset'            => 300,
            'duration'          => 500,
            'button_size'       => 46,
            'border_size'       => 1,
            'icon_size'         => 20,
            'progress_size'     => 3,
            'background_color'  => '',
            'border_color'      => '',
            'icon_color'        => '',
            'progress_color'    => '',
            'hide_mobile'       => 0,
            'hide_tablet'       => 0,
            'hide_desktop'      => 0,
        ),
        'whatsapp_button' => array(
            'phone_number'      => '',
            'position'          => 'bottom-right',
            'shape'             => 'circle',
            'vertical_margin'   => 20,
            'horizontal_margin' => 20,
            'offset'            => 300,
            'duration'          => 500,
            'button_size'       => 46,
            'border_size'       => 1,
            'icon_size'         => 20,
            'background_color'  => '#25D366',
            'border_color'      => '#25D366',
            'icon_color'        => '#FFFFFF',
            'hide_mobile'       => 0,
            'hide_tablet'       => 0,
            'hide_desktop'      => 0,
        ),
        'elementor_emails' => array( 'customer_message' => '' ),
        'form_security' => xw_form_security_sanitize( array() ),
        'phone' => array(
            'mode'              => 'area_code',
            'language'          => xw_interface_language(),
            'allowed_countries' => array(),
            'primary_countries' => array(),
        ),
        'webp' => array(
            'quality'          => 'high',
            'ignore_webp'      => 1,
            'save_original'    => 0,
            'resize_enabled'   => 1,
            'max_width'        => 2000,
            'cleanup_filename' => 1,
        ),
        'woocommerce' => array(
            'cart_update_delay'         => 1,
            'product_hover_fade_seconds' => 0.4,
            'extra_fees_enabled'         => 0,
            'extra_fee_exclude_virtual_only' => 0,
            'extra_fee_label'            => 'Extra Fees',
            'extra_fee_mode'             => 'fixed',
            'extra_fee_rules'            => array(
                array(
                    'min'    => 0,
                    'max'    => 100,
                    'amount' => 3,
                ),
            ),
        ),
        'variation_swatches' => array(
            'auto_label'                  => 1,
            'variation_images'            => 1,
            'clear_on_reselect'           => 1,
            'auto_select'                 => 'none',
            'hide_reset'                  => 0,
            'show_selected_label'         => 0,
            'alignment'                   => 'left',
            'attribute_label_alignment'   => 'center',
            'attribute_label_padding_left'=> 20,
            'attribute_label_padding_right'=> 20,
            'label_position'              => 'inherit',
            'disabled_behavior'           => 'blur-cross',
            'container_padding_top'       => 0,
            'container_padding_right'     => 0,
            'container_padding_bottom'    => 20,
            'container_padding_left'      => 0,
            'horizontal_gap'              => 10,
            'vertical_gap'                => 10,
            'attribute_gap'               => 20,
            'label_shape'                 => 'square',
            'label_flex'                  => 0,
            'label_min_width'             => 40,
            'label_height'                => 40,
            'label_font_size'             => 13,
            'label_text_color'            => '#666666',
            'label_hover_text_color'      => '#1D2327',
            'label_selected_text_color'   => '#FFFFFF',
            'label_background'            => '#FFFFFF',
            'label_hover_background'      => '#F6F7F7',
            'label_selected_background'   => '#7A1C0B',
            'label_border_color'          => '#DCDCDE',
            'label_hover_border_color'    => '#A7AAAD',
            'label_selected_border_color' => '#7A1C0B',
            'color_shape'                 => 'circle',
            'color_width'                 => 40,
            'color_height'                => 40,
            'color_padding'               => 2,
            'color_border_color'          => '#DCDCDE',
            'color_hover_border_color'    => '#A7AAAD',
            'color_selected_border_color' => '#7A1C0B',
            'image_shape'                 => 'circle',
            'image_size'                  => 40,
            'image_padding'               => 2,
            'image_border_color'          => '#DCDCDE',
            'image_hover_border_color'    => '#A7AAAD',
            'image_selected_border_color' => '#7A1C0B',
            'tooltip_enabled'             => 1,
            'tooltip_content'             => 'text_image',
            'tooltip_image_size'          => 50,
            'tooltip_padding'             => 8,
            'tooltip_radius'              => 5,
            'tooltip_background'          => '#1D2327',
            'tooltip_text_color'          => '#FFFFFF',
            'clear_color'                 => '#7A1C0B',
            'clear_hover_color'           => '#1D2327',
        ),
    );
}

function xw_get_settings() {
    $saved = get_option( 'xw_settings', array() );

    if ( ! is_array( $saved ) ) {
        $saved = array();
    }

    // Convierte una configuración anterior de tres campos al nuevo editor visual.
    if ( isset( $saved['admin_branding']['footer_text'] ) && ! isset( $saved['admin_branding']['footer_html'] ) ) {
        $text      = (string) $saved['admin_branding']['footer_text'];
        $link_text = isset( $saved['admin_branding']['link_text'] ) ? (string) $saved['admin_branding']['link_text'] : '';
        $url       = isset( $saved['admin_branding']['footer_url'] ) ? (string) $saved['admin_branding']['footer_url'] : '';
        $position  = '' !== $link_text ? strpos( $text, $link_text ) : false;

        if ( false !== $position && '' !== $url ) {
            $saved['admin_branding']['footer_html'] = esc_html( substr( $text, 0, $position ) )
                . '<a href="' . esc_url( $url ) . '" target="_blank" rel="noopener noreferrer">'
                . esc_html( $link_text )
                . '</a>'
                . esc_html( substr( $text, $position + strlen( $link_text ) ) );
        } else {
            $saved['admin_branding']['footer_html'] = esc_html( $text );
        }
    }

    $settings = array_replace_recursive( xw_get_default_settings(), $saved );
    // Preserve the off state of the removed switches as empty controls.
    $rules = $settings['styles']['rules'] ?? null;
    if ( is_array( $rules ) ) {
        if ( array_key_exists( 'elementor-extra', $rules ) && ! $rules['elementor-extra'] ) {
            $settings['styles']['primary_color'] = '';
        }
        if ( array_key_exists( 'global-scrollbar', $rules ) && ! $rules['global-scrollbar'] ) {
            foreach ( array( 'scrollbar_width', 'scrollbar_track_color', 'scrollbar_thumb_color', 'scrollbar_radius' ) as $control ) {
                $settings['styles'][ $control ] = '';
            }
        }
        unset( $settings['styles']['rules']['elementor-extra'], $settings['styles']['rules']['global-scrollbar'] );
    }
    if ( is_array( $settings['features'] ) ) { unset( $settings['features']['preloader'], $settings['features']['plugin_export'] ); }
    if ( isset( $saved['quantity_buttons'] ) && is_array( $saved['quantity_buttons'] ) && ! array_key_exists( 'button_shape', $saved['quantity_buttons'] ) ) {
        $settings['quantity_buttons']['button_shape'] = xw_quantity_sanitize( $saved['quantity_buttons'] )['button_shape'];
    }

    // Older versions had only four scope switches: preserve their active policy.
    if ( is_array( $settings['features'] ) && ( ! isset( $saved['features'] ) || ! is_array( $saved['features'] ) || ! array_key_exists( 'comments_control', $saved['features'] ) ) ) {
        foreach ( array( 'global', 'posts', 'products', 'pages' ) as $scope ) {
            if ( ! empty( $settings['comments'][ $scope ] ) ) { $settings['features']['comments_control'] = 1; break; }
        }
    }

    // Las listas dinámicas deben poder guardarse vacías sin recuperar las filas predeterminadas.
    if ( isset( $saved['woocommerce'] ) && is_array( $saved['woocommerce'] ) && array_key_exists( 'extra_fee_rules', $saved['woocommerce'] ) ) {
        $settings['woocommerce']['extra_fee_rules'] = is_array( $saved['woocommerce']['extra_fee_rules'] )
            ? array_values( $saved['woocommerce']['extra_fee_rules'] )
            : array();
    }

    return $settings;
}

/**
 * Crea los ajustes iniciales sin sobrescribir una configuración existente.
 *
 * @return void
 */
function xw_activate_plugin() {
    if ( null === get_option( 'xw_settings', null ) ) {
        add_option( 'xw_settings', xw_get_default_settings() );
    }
}

function xw_feature_enabled( $feature ) {
    $settings = xw_get_settings();

    return ! empty( $settings['features'][ $feature ] );
}

function xw_sanitize_settings( $input ) {
    $defaults  = xw_get_default_settings();
    $sanitized = $defaults;
    $input     = is_array( $input ) ? $input : array();
    $features  = isset( $input['features'] ) && is_array( $input['features'] ) ? $input['features'] : array();
    $login     = isset( $input['login'] ) && is_array( $input['login'] ) ? $input['login'] : array();
    $styles    = isset( $input['styles'] ) && is_array( $input['styles'] ) ? $input['styles'] : array();
    $branding  = isset( $input['admin_branding'] ) && is_array( $input['admin_branding'] ) ? $input['admin_branding'] : array();
    $back_to_top = isset( $input['back_to_top'] ) && is_array( $input['back_to_top'] ) ? $input['back_to_top'] : array();
    $whatsapp_button = isset( $input['whatsapp_button'] ) && is_array( $input['whatsapp_button'] ) ? $input['whatsapp_button'] : array();
    $phone     = isset( $input['phone'] ) && is_array( $input['phone'] ) ? $input['phone'] : array();
    $webp      = isset( $input['webp'] ) && is_array( $input['webp'] ) ? $input['webp'] : array();
    $woocommerce = isset( $input['woocommerce'] ) && is_array( $input['woocommerce'] ) ? $input['woocommerce'] : array();
    $variation_swatches = isset( $input['variation_swatches'] ) && is_array( $input['variation_swatches'] ) ? $input['variation_swatches'] : array();

    foreach ( xw_get_feature_definitions() as $key => $definition ) {
        if ( ! empty( $definition['standalone'] ) ) { continue; }
        $sanitized['features'][ $key ] = empty( $features[ $key ] ) ? 0 : 1;
    }
    $comments = isset( $input['comments'] ) && is_array( $input['comments'] ) ? $input['comments'] : array();
    foreach ( array( 'global', 'posts', 'products', 'pages' ) as $scope ) {
        $sanitized['comments'][ $scope ] = isset( $comments[ $scope ] ) && is_scalar( $comments[ $scope ] ) && ! empty( $comments[ $scope ] ) ? 1 : 0;
    }

    $sanitized['duplicate_page'] = xw_duplicate_sanitize( $input['duplicate_page'] ?? array() );
    $customer_email_message = $input['elementor_emails']['customer_message'] ?? '';
    $sanitized['elementor_emails']['customer_message'] = is_scalar( $customer_email_message ) ? sanitize_textarea_field( (string) $customer_email_message ) : '';
    $sanitized['form_security'] = xw_form_security_sanitize( $input['form_security'] ?? array() );
    $sanitized['quantity_buttons'] = xw_quantity_sanitize( $input['quantity_buttons'] ?? array() );
    $wishlist_page = absint( $input['wishlist']['page_id'] ?? 0 );
    $sanitized['wishlist']['page_id'] = $wishlist_page && 'page' === get_post_type( $wishlist_page ) && 'publish' === get_post_status( $wishlist_page ) ? $wishlist_page : 0;

    $primary_color = isset( $login['primary_color'] ) ? sanitize_hex_color( $login['primary_color'] ) : '';
    $button_text_color = isset( $login['button_text_color'] ) ? sanitize_hex_color( $login['button_text_color'] ) : '';
    $logo_width       = isset( $login['logo_width'] ) ? absint( $login['logo_width'] ) : $defaults['login']['logo_width'];

    $sanitized['login']['primary_color']     = $primary_color ? $primary_color : '';
    $sanitized['login']['button_text_color'] = $button_text_color ? $button_text_color : '';
    $sanitized['login']['logo_url']         = isset( $login['logo_url'] ) ? esc_url_raw( trim( $login['logo_url'] ) ) : '';
    $sanitized['login']['logo_width']       = max( 50, min( 600, $logo_width ) );

    $styles_primary = isset( $styles['primary_color'] ) ? sanitize_hex_color( $styles['primary_color'] ) : '';
    $track_color   = isset( $styles['scrollbar_track_color'] ) ? sanitize_hex_color( $styles['scrollbar_track_color'] ) : '';
    $thumb_color   = isset( $styles['scrollbar_thumb_color'] ) ? sanitize_hex_color( $styles['scrollbar_thumb_color'] ) : '';

    $sanitized['styles']['primary_color']         = $styles_primary ? $styles_primary : '';
    $sanitized['styles']['scrollbar_width']       = xw_global_optional_pixels( $styles['scrollbar_width'] ?? '', 40 );
    $sanitized['styles']['scrollbar_track_color'] = $track_color ? $track_color : '';
    $sanitized['styles']['scrollbar_thumb_color'] = $thumb_color ? $thumb_color : '';
    $sanitized['styles']['scrollbar_radius']      = xw_global_optional_pixels( $styles['scrollbar_radius'] ?? '', 50 );
    foreach ( $defaults['styles']['rules'] as $rule => $default ) {
        $value = $styles['rules'][ $rule ] ?? $default;
        $sanitized['styles']['rules'][ $rule ] = '1' === $value || 1 === $value || true === $value ? 1 : 0;
    }

    $allowed_footer_html = array(
        'a' => array(
            'href'   => true,
            'target' => true,
            'rel'    => true,
        ),
    );
    $footer_html = isset( $branding['footer_html'] ) ? $branding['footer_html'] : $defaults['admin_branding']['footer_html'];
    $sanitized['admin_branding']['footer_html'] = trim( wp_kses( $footer_html, $allowed_footer_html ) );

    $back_to_top_icons = function_exists( 'xw_get_back_to_top_icon_options' )
        ? array_keys( xw_get_back_to_top_icon_options() )
        : array( 'arrow-up' );
    $back_to_top_icon = isset( $back_to_top['icon'] ) ? sanitize_key( $back_to_top['icon'] ) : $defaults['back_to_top']['icon'];
    $back_to_top_position = isset( $back_to_top['position'] ) ? sanitize_key( $back_to_top['position'] ) : $defaults['back_to_top']['position'];
    $back_to_top_shape = isset( $back_to_top['shape'] ) ? sanitize_key( $back_to_top['shape'] ) : $defaults['back_to_top']['shape'];
    $back_to_top_button_size = isset( $back_to_top['button_size'] ) ? absint( $back_to_top['button_size'] ) : $defaults['back_to_top']['button_size'];

    $sanitized['back_to_top']['icon'] = in_array( $back_to_top_icon, $back_to_top_icons, true )
        ? $back_to_top_icon
        : $defaults['back_to_top']['icon'];
    $sanitized['back_to_top']['position'] = in_array( $back_to_top_position, array( 'bottom-right', 'bottom-left' ), true )
        ? $back_to_top_position
        : $defaults['back_to_top']['position'];
    $sanitized['back_to_top']['shape'] = in_array( $back_to_top_shape, array( 'circle', 'rounded', 'square' ), true )
        ? $back_to_top_shape
        : $defaults['back_to_top']['shape'];
    $sanitized['back_to_top']['vertical_margin'] = max( 0, min( 200, isset( $back_to_top['vertical_margin'] ) ? absint( $back_to_top['vertical_margin'] ) : $defaults['back_to_top']['vertical_margin'] ) );
    $sanitized['back_to_top']['horizontal_margin'] = max( 0, min( 200, isset( $back_to_top['horizontal_margin'] ) ? absint( $back_to_top['horizontal_margin'] ) : $defaults['back_to_top']['horizontal_margin'] ) );
    $sanitized['back_to_top']['offset'] = max( 0, min( 5000, isset( $back_to_top['offset'] ) ? absint( $back_to_top['offset'] ) : $defaults['back_to_top']['offset'] ) );
    $sanitized['back_to_top']['duration'] = max( 0, min( 3000, isset( $back_to_top['duration'] ) ? absint( $back_to_top['duration'] ) : $defaults['back_to_top']['duration'] ) );
    $sanitized['back_to_top']['button_size'] = max( 32, min( 100, $back_to_top_button_size ) );
    $sanitized['back_to_top']['border_size'] = max( 0, min( 10, isset( $back_to_top['border_size'] ) ? absint( $back_to_top['border_size'] ) : $defaults['back_to_top']['border_size'] ) );
    $sanitized['back_to_top']['icon_size'] = max( 12, min( $sanitized['back_to_top']['button_size'] - 8, isset( $back_to_top['icon_size'] ) ? absint( $back_to_top['icon_size'] ) : $defaults['back_to_top']['icon_size'] ) );
    $sanitized['back_to_top']['progress_size'] = max( 1, min( 10, isset( $back_to_top['progress_size'] ) ? absint( $back_to_top['progress_size'] ) : $defaults['back_to_top']['progress_size'] ) );

    foreach ( array( 'background_color', 'border_color', 'icon_color', 'progress_color' ) as $color_key ) {
        $color = isset( $back_to_top[ $color_key ] ) ? sanitize_hex_color( $back_to_top[ $color_key ] ) : '';
        $sanitized['back_to_top'][ $color_key ] = $color ? $color : '';
    }

    foreach ( array( 'hide_mobile', 'hide_tablet', 'hide_desktop' ) as $visibility_key ) {
        $sanitized['back_to_top'][ $visibility_key ] = empty( $back_to_top[ $visibility_key ] ) ? 0 : 1;
    }

    $whatsapp_phone = isset( $whatsapp_button['phone_number'] ) && is_scalar( $whatsapp_button['phone_number'] )
        ? preg_replace( '/\D+/', '', (string) $whatsapp_button['phone_number'] )
        : '';
    $whatsapp_position = isset( $whatsapp_button['position'] ) ? sanitize_key( $whatsapp_button['position'] ) : $defaults['whatsapp_button']['position'];
    $whatsapp_shape = isset( $whatsapp_button['shape'] ) ? sanitize_key( $whatsapp_button['shape'] ) : $defaults['whatsapp_button']['shape'];
    $whatsapp_button_size = isset( $whatsapp_button['button_size'] ) ? absint( $whatsapp_button['button_size'] ) : $defaults['whatsapp_button']['button_size'];

    $sanitized['whatsapp_button']['phone_number'] = substr( $whatsapp_phone, 0, 15 );
    $sanitized['whatsapp_button']['position'] = in_array( $whatsapp_position, array( 'bottom-right', 'bottom-left' ), true )
        ? $whatsapp_position
        : $defaults['whatsapp_button']['position'];
    $sanitized['whatsapp_button']['shape'] = in_array( $whatsapp_shape, array( 'circle', 'rounded', 'square' ), true )
        ? $whatsapp_shape
        : $defaults['whatsapp_button']['shape'];
    $sanitized['whatsapp_button']['vertical_margin'] = max( 0, min( 200, isset( $whatsapp_button['vertical_margin'] ) ? absint( $whatsapp_button['vertical_margin'] ) : $defaults['whatsapp_button']['vertical_margin'] ) );
    $sanitized['whatsapp_button']['horizontal_margin'] = max( 0, min( 200, isset( $whatsapp_button['horizontal_margin'] ) ? absint( $whatsapp_button['horizontal_margin'] ) : $defaults['whatsapp_button']['horizontal_margin'] ) );
    $sanitized['whatsapp_button']['offset'] = max( 0, min( 5000, isset( $whatsapp_button['offset'] ) ? absint( $whatsapp_button['offset'] ) : $defaults['whatsapp_button']['offset'] ) );
    $sanitized['whatsapp_button']['duration'] = max( 0, min( 3000, isset( $whatsapp_button['duration'] ) ? absint( $whatsapp_button['duration'] ) : $defaults['whatsapp_button']['duration'] ) );
    $sanitized['whatsapp_button']['button_size'] = max( 32, min( 100, $whatsapp_button_size ) );
    $sanitized['whatsapp_button']['border_size'] = max( 0, min( 10, isset( $whatsapp_button['border_size'] ) ? absint( $whatsapp_button['border_size'] ) : $defaults['whatsapp_button']['border_size'] ) );
    $sanitized['whatsapp_button']['icon_size'] = max( 12, min( $sanitized['whatsapp_button']['button_size'] - 8, isset( $whatsapp_button['icon_size'] ) ? absint( $whatsapp_button['icon_size'] ) : $defaults['whatsapp_button']['icon_size'] ) );

    foreach ( array( 'background_color', 'border_color', 'icon_color' ) as $color_key ) {
        $color = isset( $whatsapp_button[ $color_key ] ) ? sanitize_hex_color( $whatsapp_button[ $color_key ] ) : '';
        $sanitized['whatsapp_button'][ $color_key ] = $color ? $color : '';
    }

    foreach ( array( 'hide_mobile', 'hide_tablet', 'hide_desktop' ) as $visibility_key ) {
        $sanitized['whatsapp_button'][ $visibility_key ] = empty( $whatsapp_button[ $visibility_key ] ) ? 0 : 1;
    }

    if ( function_exists( 'xw_sanitize_variation_swatches_settings' ) ) {
        $sanitized['variation_swatches'] = xw_sanitize_variation_swatches_settings(
            $variation_swatches,
            $defaults['variation_swatches']
        );
    }

    $phone_mode = isset( $phone['mode'] ) && 'international' === $phone['mode'] ? 'international' : 'area_code';
    $phone_language = isset( $phone['language'] ) && 'en' === $phone['language'] ? 'en' : 'es';
    $allowed_countries = isset( $phone['allowed_countries'] ) && is_array( $phone['allowed_countries'] ) ? $phone['allowed_countries'] : array();
    $primary_countries = isset( $phone['primary_countries'] ) && is_array( $phone['primary_countries'] ) ? $phone['primary_countries'] : array();

    $allowed_countries = array_values(
        array_unique(
            array_filter(
                array_map( 'sanitize_key', $allowed_countries ),
                function ( $country ) {
                    return 1 === preg_match( '/^[a-z]{2}$/', $country );
                }
            )
        )
    );
    $primary_countries = array_values(
        array_unique(
            array_filter(
                array_map( 'sanitize_key', $primary_countries ),
                function ( $country ) use ( $allowed_countries ) {
                    return 1 === preg_match( '/^[a-z]{2}$/', $country )
                        && ( empty( $allowed_countries ) || in_array( $country, $allowed_countries, true ) );
                }
            )
        )
    );

    $sanitized['phone']['mode']              = $phone_mode;
    $sanitized['phone']['language']          = $phone_language;
    $sanitized['phone']['allowed_countries'] = $allowed_countries;
    $sanitized['phone']['primary_countries'] = array_slice( $primary_countries, 0, 2 );

    $webp_quality = isset( $webp['quality'] ) ? sanitize_key( $webp['quality'] ) : $defaults['webp']['quality'];
    $sanitized['webp']['quality'] = in_array( $webp_quality, array( 'low', 'medium', 'high', 'extra_high' ), true )
        ? $webp_quality
        : $defaults['webp']['quality'];
    $sanitized['webp']['ignore_webp'] = empty( $webp['ignore_webp'] ) ? 0 : 1;
    $sanitized['webp']['save_original'] = empty( $webp['save_original'] ) ? 0 : 1;
    $sanitized['webp']['resize_enabled'] = empty( $webp['resize_enabled'] ) ? 0 : 1;
    $sanitized['webp']['cleanup_filename'] = empty( $webp['cleanup_filename'] ) ? 0 : 1;
    $sanitized['webp']['max_width'] = max(
        320,
        min( 10000, isset( $webp['max_width'] ) ? absint( $webp['max_width'] ) : $defaults['webp']['max_width'] )
    );

    $cart_update_delay = isset( $woocommerce['cart_update_delay'] ) && is_scalar( $woocommerce['cart_update_delay'] )
        ? (float) str_replace( ',', '.', (string) $woocommerce['cart_update_delay'] )
        : $defaults['woocommerce']['cart_update_delay'];
    $sanitized['woocommerce']['cart_update_delay'] = max( 0, min( 30, round( $cart_update_delay, 1 ) ) );

    $product_hover_fade_seconds = isset( $woocommerce['product_hover_fade_seconds'] ) && is_scalar( $woocommerce['product_hover_fade_seconds'] )
        ? (float) str_replace( ',', '.', (string) $woocommerce['product_hover_fade_seconds'] )
        : $defaults['woocommerce']['product_hover_fade_seconds'];
    $sanitized['woocommerce']['product_hover_fade_seconds'] = max( 0, min( 5, round( $product_hover_fade_seconds, 1 ) ) );

    $sanitized['woocommerce']['extra_fees_enabled'] = empty( $woocommerce['extra_fees_enabled'] ) ? 0 : 1;
    $sanitized['woocommerce']['extra_fee_exclude_virtual_only'] = empty( $woocommerce['extra_fee_exclude_virtual_only'] ) ? 0 : 1;
    $extra_fee_label = isset( $woocommerce['extra_fee_label'] ) && is_scalar( $woocommerce['extra_fee_label'] )
        ? trim( sanitize_text_field( (string) $woocommerce['extra_fee_label'] ) )
        : $defaults['woocommerce']['extra_fee_label'];
    if ( function_exists( 'mb_substr' ) ) {
        $extra_fee_label = mb_substr( $extra_fee_label, 0, 60 );
    } else {
        $extra_fee_label = substr( $extra_fee_label, 0, 60 );
    }
    $sanitized['woocommerce']['extra_fee_label'] = '' !== $extra_fee_label
        ? $extra_fee_label
        : $defaults['woocommerce']['extra_fee_label'];
    $extra_fee_mode = isset( $woocommerce['extra_fee_mode'] ) && 'percentage' === $woocommerce['extra_fee_mode']
        ? 'percentage'
        : 'fixed';
    $extra_fee_rules = isset( $woocommerce['extra_fee_rules'] ) && is_array( $woocommerce['extra_fee_rules'] )
        ? $woocommerce['extra_fee_rules']
        : array();
    $sanitized_rules = array();
    $price_decimals  = function_exists( 'wc_get_price_decimals' ) ? wc_get_price_decimals() : 2;

    foreach ( array_slice( $extra_fee_rules, 0, 50 ) as $rule ) {
        if ( ! is_array( $rule ) || ! isset( $rule['min'], $rule['max'], $rule['amount'] ) ) {
            continue;
        }

        if (
            ! is_scalar( $rule['min'] ) ||
            ! is_scalar( $rule['max'] ) ||
            ! is_scalar( $rule['amount'] ) ||
            '' === trim( (string) $rule['min'] ) ||
            '' === trim( (string) $rule['max'] ) ||
            '' === trim( (string) $rule['amount'] )
        ) {
            continue;
        }

        $minimum = is_scalar( $rule['min'] )
            ? (float) str_replace( ',', '.', (string) $rule['min'] )
            : -1;
        $maximum = is_scalar( $rule['max'] )
            ? (float) str_replace( ',', '.', (string) $rule['max'] )
            : -1;
        $amount = is_scalar( $rule['amount'] )
            ? (float) str_replace( ',', '.', (string) $rule['amount'] )
            : -1;

        if ( $minimum < 0 || $maximum < 0 || $amount < 0 ) {
            continue;
        }

        $minimum = min( 999999999, $minimum );
        $maximum = min( 999999999, max( $minimum, $maximum ) );

        $sanitized_rules[] = array(
            'min'    => round( $minimum, $price_decimals ),
            'max'    => round( $maximum, $price_decimals ),
            'amount' => round( min( 'percentage' === $extra_fee_mode ? 100 : 999999999, $amount ), $price_decimals ),
        );
    }

    usort(
        $sanitized_rules,
        static function ( $left, $right ) {
            if ( $left['min'] === $right['min'] ) {
                return $left['max'] <=> $right['max'];
            }

            return $left['min'] <=> $right['min'];
        }
    );

    $sanitized['woocommerce']['extra_fee_mode']  = $extra_fee_mode;
    $sanitized['woocommerce']['extra_fee_rules'] = $sanitized_rules;

    return $sanitized;
}

add_action( 'admin_init', 'xw_register_settings' );
function xw_register_settings() {
    register_setting(
        'xw_settings_group',
        'xw_settings',
        array(
            'type'              => 'array',
            'sanitize_callback' => 'xw_sanitize_settings',
            'default'           => xw_get_default_settings(),
        )
    );
}

/** Same option/sanitizer as options.php, without a redirect or loss of editor position. */
add_action( 'wp_ajax_xw_save_settings', 'xw_ajax_save_settings' );
function xw_ajax_save_settings() {
    if ( ! current_user_can( 'manage_options' ) ) {
        wp_send_json_error( array( 'message' => xw_t( 'No tienes permisos para guardar estos ajustes.', 'You do not have permission to save these settings.' ) ), 403 );
    }
    if ( ! check_ajax_referer( 'xw_settings_group-options', '_wpnonce', false ) ) {
        wp_send_json_error( array( 'message' => xw_t( 'La verificación ha caducado; se ha renovado. Vuelve a pulsar Guardar cambios.', 'Verification expired and has been refreshed. Press Save changes again.' ), 'nonce' => wp_create_nonce( 'xw_settings_group-options' ) ), 403 );
    }
    if ( 'POST' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) || empty( $_POST['xw_settings_complete'] ) || ! isset( $_POST['xw_settings'] ) || ! is_array( $_POST['xw_settings'] ) ) {
        wp_send_json_error( array( 'message' => xw_t( 'La petición está incompleta. No se modificaron los ajustes.', 'The request is incomplete. Settings were not changed.' ) ), 400 );
    }
    $settings = xw_sanitize_settings( wp_unslash( $_POST['xw_settings'] ) );
    update_option( 'xw_settings', $settings );
    if ( get_option( 'xw_settings' ) !== $settings ) {
        wp_send_json_error( array( 'message' => xw_t( 'No se pudo confirmar el guardado. Reinténtalo.', 'Saving could not be confirmed. Please try again.' ) ), 500 );
    }
    wp_send_json_success( array( 'settings' => $settings, 'nonce' => wp_create_nonce( 'xw_settings_group-options' ) ) );
}

add_action( 'admin_menu', 'xw_add_settings_page' );
function xw_add_settings_page() {
    add_options_page(
        'Creative Pear Suite',
        'Creative Pear Suite',
        'manage_options',
        'creativepear-suite',
        'xw_render_settings_page'
    );
}

add_action( 'admin_enqueue_scripts', 'xw_settings_assets' );
function xw_admin_save_bar_assets() {
    wp_enqueue_style(
        'xw-admin-save-bar',
        plugin_dir_url( XW_FUNCTIONS_FILE ) . 'assets/css/admin-save-bar.css',
        array(),
        filemtime( plugin_dir_path( XW_FUNCTIONS_FILE ) . 'assets/css/admin-save-bar.css' )
    );
}

function xw_settings_assets( $hook_suffix ) {
    if ( 'settings_page_creativepear-suite' !== $hook_suffix ) {
        return;
    }

    xw_admin_save_bar_assets();
    wp_enqueue_media();
    wp_enqueue_script(
        'xw-country-data',
        plugin_dir_url( XW_FUNCTIONS_FILE ) . 'assets/vendor/intl-tel-input/js/data.min.js',
        array(),
        '29.1.2',
        true
    );
    wp_enqueue_style(
        'xw-admin-settings',
        plugin_dir_url( XW_FUNCTIONS_FILE ) . 'assets/css/admin-settings.css',
        array(),
        filemtime( plugin_dir_path( XW_FUNCTIONS_FILE ) . 'assets/css/admin-settings.css' )
    );
    wp_enqueue_script(
        'xw-admin-settings',
        plugin_dir_url( XW_FUNCTIONS_FILE ) . 'assets/js/admin-settings.js',
        array( 'jquery', 'xw-country-data' ),
        filemtime( plugin_dir_path( XW_FUNCTIONS_FILE ) . 'assets/js/admin-settings.js' ),
        true
    );
    wp_enqueue_script(
        'xw-admin-settings-save',
        plugin_dir_url( XW_FUNCTIONS_FILE ) . 'assets/js/admin-settings-save.js',
        array( 'xw-admin-settings' ),
        filemtime( plugin_dir_path( XW_FUNCTIONS_FILE ) . 'assets/js/admin-settings-save.js' ),
        true
    );
    wp_localize_script(
        'xw-admin-settings',
        'xwAdminSettings',
        array(
            'phone' => xw_get_settings()['phone'],
            'ajaxUrl' => admin_url( 'admin-ajax.php' ),
            'save' => array(
                'idle' => xw_t( 'Sin cambios pendientes.', 'No unsaved changes.' ),
                'pending' => xw_t( 'Hay cambios pendientes de guardar.', 'You have unsaved changes.' ),
                'saving' => xw_t( 'Guardando…', 'Saving…' ),
                'saved' => xw_t( 'Cambios guardados.', 'Changes saved.' ),
                'error' => xw_t( 'No se pudo confirmar el guardado. Conservamos tus cambios; reinténtalo.', 'Saving could not be confirmed. Your edits are still here; please try again.' ),
            ),
            'i18n'  => array(
                'chooseLogo' => xw_t( 'Elegir logotipo', 'Choose logo' ),
                'useLogo'    => xw_t( 'Usar este logotipo', 'Use this logo' ),
            ),
        )
    );
}

function xw_render_settings_page() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }

    $settings = xw_get_settings();
    ?>
    <div class="wrap xw-settings-wrap">
        <div class="xw-settings-header">
            <div>
                <h1>Creative Pear Suite</h1>
                <p><?php echo esc_html( xw_t( 'Activa solo las funciones que necesita este sitio y ajusta las que admiten personalización.', 'Enable only the features this site needs and configure the ones that support customization.' ) ); ?></p>
            </div>
            <span class="xw-version">v<?php echo esc_html( XW_FUNCTIONS_VERSION ); ?></span>
        </div>

        <?php settings_errors(); ?>

        <form action="options.php" method="post" data-xw-settings-form>
            <?php settings_fields( 'xw_settings_group' ); ?>

            <?php $feature_definitions = xw_get_feature_definitions(); ?>
            <div class="xw-feature-sections">
                <?php foreach ( xw_get_feature_groups() as $group_key => $group ) : ?>
                    <section class="xw-feature-section" aria-labelledby="xw-section-<?php echo esc_attr( $group_key ); ?>">
                        <header class="xw-feature-section-header">
                            <h2 id="xw-section-<?php echo esc_attr( $group_key ); ?>"><?php echo esc_html( $group['title'] ); ?></h2>
                            <p><?php echo esc_html( $group['description'] ); ?></p>
                        </header>

                        <?php if ( empty( $group['features'] ) ) : ?>
                            <div class="xw-feature-empty">
                                <?php echo esc_html( xw_t( 'Todavía no hay funciones disponibles en esta sección.', 'There are no features available in this section yet.' ) ); ?>
                            </div>
                        <?php else : ?>
                            <div class="xw-feature-grid">
                                <?php foreach ( $group['features'] as $key ) : ?>
                                    <?php
                                    if ( empty( $feature_definitions[ $key ] ) ) {
                                        continue;
                                    }

                                    $feature = $feature_definitions[ $key ];
                                    ?>
                    <?php $enabled = ! empty( $settings['features'][ $key ] ); ?>
                    <section class="xw-feature-card<?php echo $enabled ? ' is-enabled' : ''; ?>" data-xw-feature>
                        <div class="xw-feature-summary">
                            <div class="xw-feature-copy">
                                <h3><?php echo esc_html( $feature['title'] ); ?></h3>
                                <p><?php echo esc_html( $feature['description'] ); ?></p>
                            </div>
                            <label class="xw-switch">
                                <span class="screen-reader-text">
                                    <?php echo esc_html( sprintf( xw_t( 'Activar %s', 'Enable %s' ), $feature['title'] ) ); ?>
                                </span>
                                <input
                                    type="checkbox"
                                    name="xw_settings[features][<?php echo esc_attr( $key ); ?>]"
                                    value="1"
                                    <?php checked( $enabled ); ?>
                                    data-xw-toggle
                                >
                                <span class="xw-switch-track" aria-hidden="true"><span></span></span>
                            </label>
                        </div>

                        <?php if ( ! empty( $feature['settings'] ) ) : ?>
                            <button
                                type="button"
                                class="xw-options-toggle"
                                aria-expanded="false"
                                aria-controls="xw-options-<?php echo esc_attr( $key ); ?>"
                                data-xw-options-toggle
                            >
                                <span class="dashicons dashicons-arrow-down-alt2" aria-hidden="true"></span>
                                <span class="screen-reader-text"><?php echo esc_html( sprintf( xw_t( 'Mostrar u ocultar ajustes de %s', 'Show or hide %s settings' ), $feature['title'] ) ); ?></span>
                            </button>
                            <div
                                id="xw-options-<?php echo esc_attr( $key ); ?>"
                                class="xw-feature-options"
                                data-xw-options
                                hidden
                            >
                                <?php if ( 'assets_styles' === $key ) : ?>
                                    <div class="xw-field-row xw-field-full">
                                        <label for="xw-styles-primary-color"><?php echo esc_html( xw_t( 'Color global', 'Global color' ) ); ?> <code>--color-web</code></label>
                                        <div class="xw-color-control">
                                            <input id="xw-styles-primary-color" type="color" class="<?php echo empty( $settings['styles']['primary_color'] ) ? 'is-empty' : ''; ?>" value="<?php echo esc_attr( $settings['styles']['primary_color'] ?: '#000000' ); ?>" data-xw-color-picker>
                                            <input type="text" name="xw_settings[styles][primary_color]" class="xw-color-text" value="<?php echo esc_attr( $settings['styles']['primary_color'] ); ?>" maxlength="7" spellcheck="false" placeholder="#RRGGBB" aria-label="<?php echo esc_attr( xw_t( 'Código hexadecimal del color global', 'Global color hexadecimal code' ) ); ?>" data-xw-color-value>
                                        </div>
                                        <p><?php echo esc_html( xw_t( 'Este valor se usa en los estilos de color activos. Déjalo vacío para conservar los colores del sitio.', 'Enabled color styles use this value. Leave it empty to keep the site colors.' ) ); ?></p>
                                    </div>

                                    <h3 class="xw-options-heading"><?php echo esc_html( xw_t( 'Barra de desplazamiento', 'Scrollbar' ) ); ?></h3>
                                    <div class="xw-field-full xw-scrollbar-fields">
                                        <div class="xw-field-row">
                                            <label for="xw-scrollbar-width"><?php echo esc_html( xw_t( 'Ancho', 'Width' ) ); ?></label>
                                            <div class="xw-number-control">
                                                <input id="xw-scrollbar-width" type="number" name="xw_settings[styles][scrollbar_width]" value="<?php echo esc_attr( $settings['styles']['scrollbar_width'] ); ?>" min="0" max="40" step="1">
                                                <span>px</span>
                                            </div>
                                        </div>
                                        <div class="xw-field-row">
                                            <label for="xw-scrollbar-track-color"><?php echo esc_html( xw_t( 'Color del carril', 'Track color' ) ); ?></label>
                                            <div class="xw-color-control">
                                                <input id="xw-scrollbar-track-color" type="color" class="<?php echo empty( $settings['styles']['scrollbar_track_color'] ) ? 'is-empty' : ''; ?>" value="<?php echo esc_attr( $settings['styles']['scrollbar_track_color'] ?: '#000000' ); ?>" data-xw-color-picker>
                                                <input type="text" name="xw_settings[styles][scrollbar_track_color]" class="xw-color-text" value="<?php echo esc_attr( $settings['styles']['scrollbar_track_color'] ); ?>" maxlength="7" spellcheck="false" placeholder="#RRGGBB" aria-label="<?php echo esc_attr( xw_t( 'Código hexadecimal del color del carril', 'Track color hexadecimal code' ) ); ?>" data-xw-color-value>
                                            </div>
                                        </div>
                                        <div class="xw-field-row">
                                            <label for="xw-scrollbar-thumb-color"><?php echo esc_html( xw_t( 'Color de la barra', 'Thumb color' ) ); ?></label>
                                            <div class="xw-color-control">
                                                <input id="xw-scrollbar-thumb-color" type="color" class="<?php echo empty( $settings['styles']['scrollbar_thumb_color'] ) ? 'is-empty' : ''; ?>" value="<?php echo esc_attr( $settings['styles']['scrollbar_thumb_color'] ?: '#000000' ); ?>" data-xw-color-picker>
                                                <input type="text" name="xw_settings[styles][scrollbar_thumb_color]" class="xw-color-text" value="<?php echo esc_attr( $settings['styles']['scrollbar_thumb_color'] ); ?>" maxlength="7" spellcheck="false" placeholder="#RRGGBB" aria-label="<?php echo esc_attr( xw_t( 'Código hexadecimal del color de la barra', 'Thumb color hexadecimal code' ) ); ?>" data-xw-color-value>
                                            </div>
                                        </div>
                                        <div class="xw-field-row">
                                            <label for="xw-scrollbar-radius"><?php echo esc_html( xw_t( 'Redondeado', 'Corner radius' ) ); ?></label>
                                            <div class="xw-number-control">
                                                <input id="xw-scrollbar-radius" type="number" name="xw_settings[styles][scrollbar_radius]" value="<?php echo esc_attr( $settings['styles']['scrollbar_radius'] ); ?>" min="0" max="50" step="1">
                                                <span>px</span>
                                            </div>
                                        </div>
                                        <p class="xw-scrollbar-hint"><?php echo esc_html( xw_t( 'Deja los campos vacíos para usar la barra del sitio. Pon el ancho en 0 px para ocultarla.', 'Leave the fields empty to use the site scrollbar. Set the width to 0 px to hide it.' ) ); ?></p>
                                    </div>

                                    <h3 class="xw-options-heading" id="xw-global-rules-heading"><?php echo esc_html( xw_t( 'Estilos individuales', 'Individual styles' ) ); ?></h3>
                                    <div class="xw-field-full" data-xw-global-rules role="group" aria-labelledby="xw-global-rules-heading">
                                        <div class="xw-global-rule-actions">
                                            <button type="button" class="button" data-xw-set-global-rules="1"><?php echo esc_html( xw_t( 'Activar todos', 'Enable all' ) ); ?></button>
                                            <button type="button" class="button" data-xw-set-global-rules="0"><?php echo esc_html( xw_t( 'Desactivar todos', 'Disable all' ) ); ?></button>
                                        </div>
                                        <div class="xw-global-rule-grid">
                                            <?php $rule_labels = xw_global_style_labels(); ?>
                                            <?php foreach ( xw_global_style_files() as $rule_key => $rule_file ) : ?>
                                                <label class="xw-switch xw-global-rule-toggle">
                                                    <span class="xw-global-rule-label"><?php echo esc_html( $rule_labels[ $rule_key ] ?? pathinfo( $rule_file, PATHINFO_FILENAME ) ); ?></span>
                                                    <input type="hidden" name="xw_settings[styles][rules][<?php echo esc_attr( $rule_key ); ?>]" value="0">
                                                    <input type="checkbox" role="switch" name="xw_settings[styles][rules][<?php echo esc_attr( $rule_key ); ?>]" value="1" <?php checked( ! empty( $settings['styles']['rules'][ $rule_key ] ) ); ?> data-xw-global-rule>
                                                    <span class="xw-switch-track" aria-hidden="true"><span></span></span>
                                                </label>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                <?php elseif ( 'comments_control' === $key ) : ?>
                                    <?php xw_render_comments_settings( $settings['comments'] ); ?>
                                <?php elseif ( 'duplicate_page' === $key ) : ?>
                                    <?php xw_render_duplicate_settings( $settings['duplicate_page'] ); ?>
                                <?php elseif ( 'elementor_wishlist' === $key ) : ?>
                                    <div class="xw-field-row">
                                        <label for="xw-wishlist-page"><?php echo esc_html( xw_t( 'Página de Wishlist', 'Wishlist page' ) ); ?></label>
                                        <?php wp_dropdown_pages( array( 'id' => 'xw-wishlist-page', 'name' => 'xw_settings[wishlist][page_id]', 'selected' => $settings['wishlist']['page_id'], 'show_option_none' => xw_t( 'Seleccionar página', 'Select a page' ), 'option_none_value' => 0 ) ); ?>
                                        <p><?php echo esc_html( xw_t( 'Coloca Wishlist — Tabla en esa página. El icono con contador enlazará a ella.', 'Place Wishlist — Table on that page. The counter icon will link to it.' ) ); ?></p>
                                    </div>
                                    <div class="xw-field-row">
                                        <strong><?php echo esc_html( xw_t( 'Tres widgets', 'Three widgets' ) ); ?></strong>
                                        <p>Wishlist — <?php echo esc_html( xw_t( 'Tabla · Contador · Añadir', 'Table · Counter · Add' ) ); ?></p>
                                        <p><?php echo esc_html( xw_t( 'WooCommerce y Elementor deben estar activos. Diseño, iconos y textos se editan dentro de cada widget. No sustituye listas ni plantillas de otros plugins.', 'WooCommerce and Elementor must be active. Edit design, icons, and texts in each widget. Existing lists and templates from other plugins are not replaced.' ) ); ?></p>
                                    </div>
                                <?php elseif ( 'webp_compress' === $key && function_exists( 'xw_render_webp_compress_settings' ) ) : ?>
                                    <?php xw_render_webp_compress_settings( $settings['webp'] ); ?>
                                <?php elseif ( 'back_to_top' === $key ) : ?>
                                    <fieldset class="xw-btt-icon-picker xw-field-full">
                                        <legend><?php echo esc_html( xw_t( 'Tipo de icono', 'Icon type' ) ); ?></legend>
                                        <div class="xw-btt-icon-grid">
                                            <?php foreach ( xw_get_back_to_top_icon_options() as $icon_key => $icon_label ) : ?>
                                                <label>
                                                    <input type="radio" name="xw_settings[back_to_top][icon]" value="<?php echo esc_attr( $icon_key ); ?>" <?php checked( $settings['back_to_top']['icon'], $icon_key ); ?>>
                                                    <span>
                                                        <?php echo xw_back_to_top_icon_svg( $icon_key ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- SVG fijo de la lista permitida. ?>
                                                        <small><?php echo esc_html( $icon_label ); ?></small>
                                                    </span>
                                                </label>
                                            <?php endforeach; ?>
                                        </div>
                                    </fieldset>

                                    <h3 class="xw-options-heading"><?php echo esc_html( xw_t( 'Posición y movimiento', 'Position and movement' ) ); ?></h3>
                                    <div class="xw-field-row">
                                        <label for="xw-btt-position"><?php echo esc_html( xw_t( 'Posición del botón', 'Button position' ) ); ?></label>
                                        <select id="xw-btt-position" name="xw_settings[back_to_top][position]">
                                            <option value="bottom-right" <?php selected( $settings['back_to_top']['position'], 'bottom-right' ); ?>><?php echo esc_html( xw_t( 'Abajo a la derecha', 'Bottom right' ) ); ?></option>
                                            <option value="bottom-left" <?php selected( $settings['back_to_top']['position'], 'bottom-left' ); ?>><?php echo esc_html( xw_t( 'Abajo a la izquierda', 'Bottom left' ) ); ?></option>
                                        </select>
                                    </div>
                                    <div class="xw-field-row">
                                        <label for="xw-btt-shape"><?php echo esc_html( xw_t( 'Forma del botón', 'Button shape' ) ); ?></label>
                                        <select id="xw-btt-shape" name="xw_settings[back_to_top][shape]">
                                            <option value="circle" <?php selected( $settings['back_to_top']['shape'], 'circle' ); ?>><?php echo esc_html( xw_t( 'Circular', 'Circle' ) ); ?></option>
                                            <option value="rounded" <?php selected( $settings['back_to_top']['shape'], 'rounded' ); ?>><?php echo esc_html( xw_t( 'Redondeado', 'Rounded' ) ); ?></option>
                                            <option value="square" <?php selected( $settings['back_to_top']['shape'], 'square' ); ?>><?php echo esc_html( xw_t( 'Cuadrado', 'Square' ) ); ?></option>
                                        </select>
                                    </div>
                                    <div class="xw-field-row xw-btt-compact-field">
                                        <label for="xw-btt-vertical-margin"><?php echo esc_html( xw_t( 'Margen vertical', 'Vertical margin' ) ); ?></label>
                                        <div class="xw-number-control">
                                            <input id="xw-btt-vertical-margin" type="number" name="xw_settings[back_to_top][vertical_margin]" value="<?php echo esc_attr( $settings['back_to_top']['vertical_margin'] ); ?>" min="0" max="200" step="1">
                                            <span>px</span>
                                        </div>
                                    </div>
                                    <div class="xw-field-row xw-btt-compact-field">
                                        <label for="xw-btt-horizontal-margin"><?php echo esc_html( xw_t( 'Margen horizontal', 'Horizontal margin' ) ); ?></label>
                                        <div class="xw-number-control">
                                            <input id="xw-btt-horizontal-margin" type="number" name="xw_settings[back_to_top][horizontal_margin]" value="<?php echo esc_attr( $settings['back_to_top']['horizontal_margin'] ); ?>" min="0" max="200" step="1">
                                            <span>px</span>
                                        </div>
                                    </div>
                                    <div class="xw-field-row xw-btt-compact-field">
                                        <label for="xw-btt-offset"><?php echo esc_html( xw_t( 'Aparecer después', 'Show after' ) ); ?></label>
                                        <div class="xw-number-control">
                                            <input id="xw-btt-offset" type="number" name="xw_settings[back_to_top][offset]" value="<?php echo esc_attr( $settings['back_to_top']['offset'] ); ?>" min="0" max="5000" step="1">
                                            <span>px</span>
                                        </div>
                                    </div>
                                    <div class="xw-field-row xw-btt-compact-field">
                                        <label for="xw-btt-duration"><?php echo esc_html( xw_t( 'Duración', 'Duration' ) ); ?></label>
                                        <div class="xw-number-control">
                                            <input id="xw-btt-duration" type="number" name="xw_settings[back_to_top][duration]" value="<?php echo esc_attr( $settings['back_to_top']['duration'] ); ?>" min="0" max="3000" step="50">
                                            <span>ms</span>
                                        </div>
                                    </div>

                                    <div class="xw-field-row xw-btt-compact-field">
                                        <label for="xw-btt-button-size"><?php echo esc_html( xw_t( 'Botón', 'Button' ) ); ?></label>
                                        <div class="xw-number-control">
                                            <input id="xw-btt-button-size" type="number" name="xw_settings[back_to_top][button_size]" value="<?php echo esc_attr( $settings['back_to_top']['button_size'] ); ?>" min="32" max="100" step="1">
                                            <span>px</span>
                                        </div>
                                    </div>
                                    <div class="xw-field-row xw-btt-compact-field">
                                        <label for="xw-btt-icon-size"><?php echo esc_html( xw_t( 'Icono', 'Icon' ) ); ?></label>
                                        <div class="xw-number-control">
                                            <input id="xw-btt-icon-size" type="number" name="xw_settings[back_to_top][icon_size]" value="<?php echo esc_attr( $settings['back_to_top']['icon_size'] ); ?>" min="12" max="92" step="1">
                                            <span>px</span>
                                        </div>
                                    </div>
                                    <div class="xw-field-row xw-btt-compact-field">
                                        <label for="xw-btt-border-size"><?php echo esc_html( xw_t( 'Borde', 'Border' ) ); ?></label>
                                        <div class="xw-number-control">
                                            <input id="xw-btt-border-size" type="number" name="xw_settings[back_to_top][border_size]" value="<?php echo esc_attr( $settings['back_to_top']['border_size'] ); ?>" min="0" max="10" step="1">
                                            <span>px</span>
                                        </div>
                                    </div>
                                    <div class="xw-field-row xw-btt-compact-field">
                                        <label for="xw-btt-progress-size"><?php echo esc_html( xw_t( 'Progreso', 'Progress' ) ); ?></label>
                                        <div class="xw-number-control">
                                            <input id="xw-btt-progress-size" type="number" name="xw_settings[back_to_top][progress_size]" value="<?php echo esc_attr( $settings['back_to_top']['progress_size'] ); ?>" min="1" max="10" step="1">
                                            <span>px</span>
                                        </div>
                                    </div>

                                    <?php
                                    $back_to_top_colors = array(
                                        'background_color' => array( xw_t( 'Color de fondo', 'Background color' ), '#FFFFFF' ),
                                        'border_color'     => array( xw_t( 'Color del borde', 'Border color' ), '#DCDCDE' ),
                                        'icon_color'       => array( xw_t( 'Color del icono', 'Icon color' ), '#1D2327' ),
                                        'progress_color'   => array( xw_t( 'Color del progreso', 'Progress color' ), '#3858E9' ),
                                    );
                                    ?>
                                    <?php foreach ( $back_to_top_colors as $color_key => $color_data ) : ?>
                                        <div class="xw-field-row">
                                            <label for="xw-btt-<?php echo esc_attr( str_replace( '_', '-', $color_key ) ); ?>"><?php echo esc_html( $color_data[0] ); ?></label>
                                            <div class="xw-color-control">
                                                <input id="xw-btt-<?php echo esc_attr( str_replace( '_', '-', $color_key ) ); ?>" type="color" class="<?php echo empty( $settings['back_to_top'][ $color_key ] ) ? 'is-empty' : ''; ?>" value="<?php echo esc_attr( $settings['back_to_top'][ $color_key ] ?: $color_data[1] ); ?>" data-xw-color-picker>
                                                <input type="text" name="xw_settings[back_to_top][<?php echo esc_attr( $color_key ); ?>]" class="xw-color-text" value="<?php echo esc_attr( $settings['back_to_top'][ $color_key ] ); ?>" maxlength="7" spellcheck="false" placeholder="#RRGGBB" aria-label="<?php echo esc_attr( $color_data[0] ); ?>" data-xw-color-value>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>

                                    <fieldset class="xw-btt-visibility xw-field-full">
                                        <legend><?php echo esc_html( xw_t( 'Ocultar visibilidad por dispositivo', 'Hide visibility by device' ) ); ?></legend>
                                        <div class="xw-btt-visibility-grid">
                                            <label class="xw-check-control">
                                                <input type="checkbox" name="xw_settings[back_to_top][hide_mobile]" value="1" <?php checked( ! empty( $settings['back_to_top']['hide_mobile'] ) ); ?>>
                                                <span><?php echo esc_html( xw_t( 'Móvil', 'Mobile' ) ); ?></span>
                                            </label>
                                            <label class="xw-check-control">
                                                <input type="checkbox" name="xw_settings[back_to_top][hide_tablet]" value="1" <?php checked( ! empty( $settings['back_to_top']['hide_tablet'] ) ); ?>>
                                                <span>Tablet</span>
                                            </label>
                                            <label class="xw-check-control">
                                                <input type="checkbox" name="xw_settings[back_to_top][hide_desktop]" value="1" <?php checked( ! empty( $settings['back_to_top']['hide_desktop'] ) ); ?>>
                                                <span><?php echo esc_html( xw_t( 'Escritorio', 'Desktop' ) ); ?></span>
                                            </label>
                                        </div>
                                    </fieldset>
                                <?php elseif ( 'whatsapp_button' === $key ) : ?>
                                    <div class="xw-field-row xw-field-full xw-text-control">
                                        <label for="xw-whatsapp-phone"><?php echo esc_html( xw_t( 'Número de WhatsApp', 'WhatsApp number' ) ); ?></label>
                                        <input id="xw-whatsapp-phone" type="tel" name="xw_settings[whatsapp_button][phone_number]" value="<?php echo esc_attr( $settings['whatsapp_button']['phone_number'] ); ?>" inputmode="tel" autocomplete="tel" placeholder="+1 217 581 7106">
                                        <p><?php echo esc_html( xw_t( 'Incluya el código del país. Se guardarán únicamente los números necesarios para el enlace de WhatsApp.', 'Include the country code. Only the digits required by the WhatsApp link will be saved.' ) ); ?></p>
                                    </div>

                                    <h3 class="xw-options-heading"><?php echo esc_html( xw_t( 'Posición y movimiento', 'Position and movement' ) ); ?></h3>
                                    <div class="xw-field-row">
                                        <label for="xw-whatsapp-position"><?php echo esc_html( xw_t( 'Posición del botón', 'Button position' ) ); ?></label>
                                        <select id="xw-whatsapp-position" name="xw_settings[whatsapp_button][position]">
                                            <option value="bottom-right" <?php selected( $settings['whatsapp_button']['position'], 'bottom-right' ); ?>><?php echo esc_html( xw_t( 'Abajo a la derecha', 'Bottom right' ) ); ?></option>
                                            <option value="bottom-left" <?php selected( $settings['whatsapp_button']['position'], 'bottom-left' ); ?>><?php echo esc_html( xw_t( 'Abajo a la izquierda', 'Bottom left' ) ); ?></option>
                                        </select>
                                    </div>
                                    <div class="xw-field-row">
                                        <label for="xw-whatsapp-shape"><?php echo esc_html( xw_t( 'Forma del botón', 'Button shape' ) ); ?></label>
                                        <select id="xw-whatsapp-shape" name="xw_settings[whatsapp_button][shape]">
                                            <option value="circle" <?php selected( $settings['whatsapp_button']['shape'], 'circle' ); ?>><?php echo esc_html( xw_t( 'Circular', 'Circle' ) ); ?></option>
                                            <option value="rounded" <?php selected( $settings['whatsapp_button']['shape'], 'rounded' ); ?>><?php echo esc_html( xw_t( 'Redondeado', 'Rounded' ) ); ?></option>
                                            <option value="square" <?php selected( $settings['whatsapp_button']['shape'], 'square' ); ?>><?php echo esc_html( xw_t( 'Cuadrado', 'Square' ) ); ?></option>
                                        </select>
                                    </div>

                                    <?php
                                    $whatsapp_number_fields = array(
                                        'vertical_margin'   => array( xw_t( 'Margen vertical', 'Vertical margin' ), 'px', 0, 200, 1 ),
                                        'horizontal_margin' => array( xw_t( 'Margen horizontal', 'Horizontal margin' ), 'px', 0, 200, 1 ),
                                        'offset'            => array( xw_t( 'Aparecer después', 'Show after' ), 'px', 0, 5000, 1 ),
                                        'duration'          => array( xw_t( 'Duración', 'Duration' ), 'ms', 0, 3000, 50 ),
                                        'button_size'       => array( xw_t( 'Botón', 'Button' ), 'px', 32, 100, 1 ),
                                        'icon_size'         => array( xw_t( 'Icono', 'Icon' ), 'px', 12, 92, 1 ),
                                        'border_size'       => array( xw_t( 'Borde', 'Border' ), 'px', 0, 10, 1 ),
                                    );
                                    ?>
                                    <?php foreach ( $whatsapp_number_fields as $field_key => $field_data ) : ?>
                                        <div class="xw-field-row xw-btt-compact-field">
                                            <label for="xw-whatsapp-<?php echo esc_attr( str_replace( '_', '-', $field_key ) ); ?>"><?php echo esc_html( $field_data[0] ); ?></label>
                                            <div class="xw-number-control">
                                                <input id="xw-whatsapp-<?php echo esc_attr( str_replace( '_', '-', $field_key ) ); ?>" type="number" name="xw_settings[whatsapp_button][<?php echo esc_attr( $field_key ); ?>]" value="<?php echo esc_attr( $settings['whatsapp_button'][ $field_key ] ); ?>" min="<?php echo esc_attr( $field_data[2] ); ?>" max="<?php echo esc_attr( $field_data[3] ); ?>" step="<?php echo esc_attr( $field_data[4] ); ?>">
                                                <span><?php echo esc_html( $field_data[1] ); ?></span>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>

                                    <?php
                                    $whatsapp_colors = array(
                                        'background_color' => array( xw_t( 'Color de fondo', 'Background color' ), '#25D366' ),
                                        'border_color'     => array( xw_t( 'Color del borde', 'Border color' ), '#25D366' ),
                                        'icon_color'       => array( xw_t( 'Color del icono', 'Icon color' ), '#FFFFFF' ),
                                    );
                                    ?>
                                    <?php foreach ( $whatsapp_colors as $color_key => $color_data ) : ?>
                                        <div class="xw-field-row">
                                            <label for="xw-whatsapp-<?php echo esc_attr( str_replace( '_', '-', $color_key ) ); ?>"><?php echo esc_html( $color_data[0] ); ?></label>
                                            <div class="xw-color-control">
                                                <input id="xw-whatsapp-<?php echo esc_attr( str_replace( '_', '-', $color_key ) ); ?>" type="color" class="<?php echo empty( $settings['whatsapp_button'][ $color_key ] ) ? 'is-empty' : ''; ?>" value="<?php echo esc_attr( $settings['whatsapp_button'][ $color_key ] ?: $color_data[1] ); ?>" data-xw-color-picker>
                                                <input type="text" name="xw_settings[whatsapp_button][<?php echo esc_attr( $color_key ); ?>]" class="xw-color-text" value="<?php echo esc_attr( $settings['whatsapp_button'][ $color_key ] ); ?>" maxlength="7" spellcheck="false" placeholder="#RRGGBB" aria-label="<?php echo esc_attr( $color_data[0] ); ?>" data-xw-color-value>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>

                                    <fieldset class="xw-btt-visibility xw-field-full">
                                        <legend><?php echo esc_html( xw_t( 'Ocultar visibilidad por dispositivo', 'Hide visibility by device' ) ); ?></legend>
                                        <div class="xw-btt-visibility-grid">
                                            <label class="xw-check-control">
                                                <input type="checkbox" name="xw_settings[whatsapp_button][hide_mobile]" value="1" <?php checked( ! empty( $settings['whatsapp_button']['hide_mobile'] ) ); ?>>
                                                <span><?php echo esc_html( xw_t( 'Móvil', 'Mobile' ) ); ?></span>
                                            </label>
                                            <label class="xw-check-control">
                                                <input type="checkbox" name="xw_settings[whatsapp_button][hide_tablet]" value="1" <?php checked( ! empty( $settings['whatsapp_button']['hide_tablet'] ) ); ?>>
                                                <span>Tablet</span>
                                            </label>
                                            <label class="xw-check-control">
                                                <input type="checkbox" name="xw_settings[whatsapp_button][hide_desktop]" value="1" <?php checked( ! empty( $settings['whatsapp_button']['hide_desktop'] ) ); ?>>
                                                <span><?php echo esc_html( xw_t( 'Escritorio', 'Desktop' ) ); ?></span>
                                            </label>
                                        </div>
                                    </fieldset>
                                <?php elseif ( 'admin_branding' === $key ) : ?>
                                    <div class="xw-field-row xw-field-full xw-footer-editor">
                                        <label for="xw-admin-footer-html"><?php echo esc_html( xw_t( 'Texto del pie', 'Footer text' ) ); ?></label>
                                        <?php
                                        wp_editor(
                                            $settings['admin_branding']['footer_html'],
                                            'xw-admin-footer-html',
                                            array(
                                                'textarea_name' => 'xw_settings[admin_branding][footer_html]',
                                                'textarea_rows' => 5,
                                                'editor_height' => 120,
                                                'media_buttons' => false,
                                                'quicktags'     => false,
                                                'tinymce'       => array(
                                                    'menubar'  => false,
                                                    'toolbar1' => 'link',
                                                    'toolbar2' => '',
                                                    'toolbar3' => '',
                                                    'toolbar4' => '',
                                                ),
                                            )
                                        );
                                        ?>
                                        <p><?php echo esc_html( xw_t( 'Escriba el mensaje, seleccione una palabra o frase y pulse el botón de enlace.', 'Write the message, select a word or phrase, and press the link button.' ) ); ?></p>
                                    </div>
                                <?php elseif ( in_array( $key, array( 'elementor_email_admin_style', 'elementor_email_customer_style' ), true ) ) : ?>
                                    <div class="xw-field-row xw-field-full">
                                        <p><?php echo esc_html( xw_t( 'Se aplica al correo HTML cuando Mensaje está vacío o contiene únicamente [all-fields]. Si personalizas ese contenido en Elementor, se conserva tu correo. Los metadatos se eligen en la acción Email correspondiente.', 'Applies to HTML email when Message is empty or contains only [all-fields]. If you customize that content in Elementor, your email is preserved. Choose metadata in the corresponding Email action.' ) ); ?></p>
                                        <?php if ( 'elementor_email_customer_style' === $key ) : ?>
                                            <p><?php echo esc_html( xw_t( 'Configura primero Email 2 y su destinatario en Elementor. Esta utilidad no añade envíos ni cambia destinatarios.', 'Configure Email 2 and its recipient in Elementor first. This utility does not add sends or change recipients.' ) ); ?></p>
                                            <label for="xw-customer-email-message"><?php echo esc_html( xw_t( 'Mensaje de confirmación', 'Confirmation message' ) ); ?></label>
                                            <textarea id="xw-customer-email-message" name="xw_settings[elementor_emails][customer_message]" rows="4" placeholder="<?php echo esc_attr( xw_t( 'Gracias por ponerte en contacto con nosotros. Hemos recibido tu mensaje correctamente.', 'Thank you for contacting us. We have received your message successfully.' ) ); ?>"><?php echo esc_textarea( $settings['elementor_emails']['customer_message'] ); ?></textarea>
                                            <p><?php echo esc_html( xw_t( 'Vacío: mensaje genérico según el idioma de WordPress. El texto personalizado se muestra tal como lo escribas, sin códigos de campo.', 'Empty: generic message in the WordPress language. Custom text is displayed as written, without field shortcodes.' ) ); ?></p>
                                        <?php endif; ?>
                                    </div>
                                <?php elseif ( 'elementor_form_security' === $key ) : ?>
                                    <fieldset class="xw-field-full xw-form-security-settings" aria-describedby="xw-form-security-help">
                                        <legend><?php echo esc_html( xw_t( 'Tiempo entre envíos', 'Time between submissions' ) ); ?></legend>
                                        <div class="xw-form-security-fields">
                                            <?php foreach ( xw_form_security_fields() as $unit => $field ) : ?>
                                                <div class="xw-field-row">
                                                    <label for="xw-form-security-<?php echo esc_attr( $unit ); ?>"><?php echo esc_html( $field['label'] ); ?></label>
                                                    <input id="xw-form-security-<?php echo esc_attr( $unit ); ?>" type="number" name="xw_settings[form_security][<?php echo esc_attr( $unit ); ?>]" value="<?php echo esc_attr( $settings['form_security'][ $unit ] ); ?>" min="0" max="<?php echo esc_attr( $field['max'] ); ?>" step="1" inputmode="numeric">
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                        <p id="xw-form-security-help"><?php echo esc_html( xw_t( 'La espera comienza al completar un envío y se comparte entre los formularios del sitio. Pon los tres valores en 0 para permitir envíos sin espera.', 'The wait starts after a successful submission and is shared across the site’s forms. Set all three values to 0 to allow submissions without a wait.' ) ); ?></p>
                                    </fieldset>
                                <?php elseif ( 'elementor_appointments' === $key ) : ?>
                                    <div class="xw-field-row xw-field-full">
                                        <p><?php echo esc_html( xw_t( 'Guarda los cambios y abre la agenda para configurar horarios, días libres y reservas. Añade después un campo Cita al formulario de Elementor.', 'Save changes and open the calendar to configure working hours, days off and bookings. Then add an Appointment field to your Elementor form.' ) ); ?></p>
                                        <a class="button" href="<?php echo esc_url( admin_url( 'admin.php?page=xw-appointments' ) ); ?>"><?php echo esc_html( xw_t( 'Abrir agenda de citas', 'Open appointment calendar' ) ); ?></a>
                                    </div>
                                <?php elseif ( 'elementor_phone_mask' === $key ) : ?>
                                    <div class="xw-field-row xw-field-full">
                                        <fieldset class="xw-phone-modes">
                                            <legend><?php echo esc_html( xw_t( 'Tipo de campo telefónico', 'Phone field type' ) ); ?></legend>
                                            <label>
                                                <input type="radio" name="xw_settings[phone][mode]" value="area_code" <?php checked( $settings['phone']['mode'], 'area_code' ); ?> data-xw-phone-mode>
                                                <span>
                                                    <strong><?php echo esc_html( xw_t( 'Sin banderas', 'Without flags' ) ); ?></strong>
                                                    <small><?php echo esc_html( xw_t( 'Código de área y formato actual.', 'Area code with the current format.' ) ); ?></small>
                                                </span>
                                            </label>
                                            <label>
                                                <input type="radio" name="xw_settings[phone][mode]" value="international" <?php checked( $settings['phone']['mode'], 'international' ); ?> data-xw-phone-mode>
                                                <span>
                                                    <strong><?php echo esc_html( xw_t( 'Con bandera', 'With flag' ) ); ?></strong>
                                                    <small><?php echo esc_html( xw_t( 'Selector internacional con prefijo de país.', 'International selector with country calling code.' ) ); ?></small>
                                                </span>
                                            </label>
                                        </fieldset>
                                    </div>
                                    <div class="xw-phone-international xw-field-full" data-xw-phone-international<?php echo 'international' === $settings['phone']['mode'] ? '' : ' hidden'; ?>>
                                        <div class="xw-field-row xw-field-full">
                                            <label for="xw-phone-language"><?php echo esc_html( xw_t( 'Idioma predeterminado de países y buscador', 'Default language for countries and search' ) ); ?></label>
                                            <select id="xw-phone-language" name="xw_settings[phone][language]" data-xw-country-language>
                                                <option value="es" <?php selected( $settings['phone']['language'], 'es' ); ?>><?php echo esc_html( xw_t( 'Español', 'Spanish' ) ); ?></option>
                                                <option value="en" <?php selected( $settings['phone']['language'], 'en' ); ?>>English</option>
                                            </select>
                                            <p><?php echo esc_html( xw_t( 'Se usa como respaldo. Si la página declara español o inglés, el selector adopta automáticamente ese idioma.', 'Used as a fallback. If the page declares Spanish or English, the selector automatically adopts that language.' ) ); ?></p>
                                        </div>
                                        <div class="xw-primary-countries">
                                            <div class="xw-field-row">
                                                <label for="xw-primary-country-1"><?php echo esc_html( xw_t( 'País principal 1', 'Primary country 1' ) ); ?></label>
                                                <select id="xw-primary-country-1" name="xw_settings[phone][primary_countries][]" data-xw-primary-country data-selected="<?php echo esc_attr( $settings['phone']['primary_countries'][0] ?? '' ); ?>"></select>
                                            </div>
                                            <div class="xw-field-row">
                                                <label for="xw-primary-country-2"><?php echo esc_html( xw_t( 'País principal 2', 'Primary country 2' ) ); ?></label>
                                                <select id="xw-primary-country-2" name="xw_settings[phone][primary_countries][]" data-xw-primary-country data-selected="<?php echo esc_attr( $settings['phone']['primary_countries'][1] ?? '' ); ?>"></select>
                                            </div>
                                        </div>
                                        <div class="xw-country-selector-header">
                                            <div>
                                                <strong><?php echo esc_html( xw_t( 'Países disponibles', 'Available countries' ) ); ?></strong>
                                                <p><?php echo esc_html( xw_t( 'Los códigos seleccionados aparecerán en el selector del formulario.', 'The selected codes will appear in the form selector.' ) ); ?></p>
                                            </div>
                                            <label class="xw-select-all-countries">
                                                <input type="checkbox" data-xw-select-all-countries>
                                                <span><?php echo esc_html( xw_t( 'Seleccionar todos', 'Select all' ) ); ?></span>
                                            </label>
                                        </div>
                                        <div class="xw-country-code-grid" data-xw-country-grid></div>
                                    </div>
                                <?php elseif ( 'woocommerce_smart_filter' === $key ) : ?>
                                    <div class="xw-field-row xw-field-full">
                                        <p><?php echo esc_html( xw_t( 'Activa y guarda para abrir Smart Filter en el menú de WordPress. Crea un grupo, publícalo y selecciónalo en el widget Smart Filter y en la consulta de tu Loop Grid de productos.', 'Enable and save to open Smart Filter in the WordPress menu. Create and publish a group, then select it in the Smart Filter widget and in your product Loop Grid query.' ) ); ?></p>
                                        <?php if ( class_exists( 'WooCommerce' ) && current_user_can( 'manage_woocommerce' ) ) : ?>
                                            <p data-xw-saved-feature-link="woocommerce_smart_filter"<?php echo $enabled ? '' : ' hidden'; ?>>
                                                <a class="button" href="<?php echo esc_url( admin_url( 'edit.php?post_type=xw_smart_filter' ) ); ?>"><?php echo esc_html( xw_t( 'Abrir Smart Filter', 'Open Smart Filter' ) ); ?></a>
                                            </p>
                                        <?php endif; ?>
                                    </div>
                                <?php elseif ( 'woocommerce_product_price' === $key ) : ?>
                                    <div class="xw-field-row xw-field-full">
                                        <p><?php echo esc_html( xw_t( 'Guarda y busca «Precio en oferta» en la categoría de la suite en Elementor. Configura alineación vertical y horizontal, separación y los estilos de cada precio en el widget. Requiere WooCommerce y Elementor.', 'Save and find “Sale price” in the suite category in Elementor. Configure vertical and horizontal alignment, gap and each price style in the widget. Requires WooCommerce and Elementor.' ) ); ?></p>
                                        <p><?php echo esc_html( xw_t( 'Con oferta muestra el original tachado. Sin oferta, el precio normal adopta el estilo del precio actual. Colócalo en plantillas de producto o Loops; los importes siguen la moneda y los impuestos de la tienda.', 'Shows the crossed-out original during a sale. Without a sale, the regular price takes the current-price style. Place it in product templates or Loops; amounts follow the shop currency and tax display.' ) ); ?></p>
                                    </div>
                                <?php elseif ( 'woocommerce_product_savings' === $key ) : ?>
                                    <div class="xw-field-row xw-field-full">
                                        <p><?php echo esc_html( xw_t( 'Guarda y busca el widget «Valor relativo y absoluto» en Elementor. Elige porcentaje o importe y configura el texto, fondo, borde y redondeado en el propio widget. Requiere WooCommerce y Elementor.', 'Save and find the “Relative and absolute savings” widget in Elementor. Choose percentage or amount and configure text, background, border and radius in the widget. Requires WooCommerce and Elementor.' ) ); ?></p>
                                        <p><?php echo esc_html( xw_t( 'Colócalo junto al precio en la plantilla de producto o en un Loop. Se oculta sin oferta; en productos variables espera a que se elija una variación. No modifica los precios ni añade descuentos.', 'Place it beside the price in a product template or Loop. Hidden without a sale; variable products wait for a variation to be selected. It does not change prices or apply discounts.' ) ); ?></p>
                                    </div>
                                <?php elseif ( 'woocommerce_quantity_buttons' === $key ) : ?>
                                    <?php xw_render_quantity_settings( $settings['quantity_buttons'] ); ?>
                                <?php elseif ( 'woocommerce_auto_cart' === $key ) : ?>
                                    <div class="xw-field-row xw-field-full">
                                        <label for="xw-cart-update-delay"><?php echo esc_html( xw_t( 'Espera antes de actualizar', 'Delay before updating' ) ); ?></label>
                                        <div class="xw-number-control">
                                            <input id="xw-cart-update-delay" type="number" name="xw_settings[woocommerce][cart_update_delay]" value="<?php echo esc_attr( $settings['woocommerce']['cart_update_delay'] ); ?>" min="0" max="30" step="0.1" inputmode="decimal">
                                            <span><?php echo esc_html( xw_t( 'segundos', 'seconds' ) ); ?></span>
                                        </div>
                                        <p><?php echo esc_html( xw_t( 'La espera comienza después del último cambio de cantidad. Use 0 para actualizar inmediatamente.', 'The delay starts after the last quantity change. Use 0 to update immediately.' ) ); ?></p>
                                    </div>
                                <?php elseif ( 'woocommerce_shipping' === $key ) : ?>
                                    <?php
                                    $extra_fees_enabled = ! empty( $settings['woocommerce']['extra_fees_enabled'] );
                                    $extra_fee_label = isset( $settings['woocommerce']['extra_fee_label'] ) ? (string) $settings['woocommerce']['extra_fee_label'] : 'Extra Fees';
                                    $extra_fee_mode = 'percentage' === $settings['woocommerce']['extra_fee_mode'] ? 'percentage' : 'fixed';
                                    $extra_fee_rules = is_array( $settings['woocommerce']['extra_fee_rules'] ) ? $settings['woocommerce']['extra_fee_rules'] : array();
                                    $currency_symbol = function_exists( 'get_woocommerce_currency_symbol' ) ? get_woocommerce_currency_symbol() : '$';
                                    ?>
                                    <div class="xw-extra-fee-master xw-field-full">
                                        <div>
                                            <strong><?php echo esc_html( xw_t( 'Extra Fees', 'Extra Fees' ) ); ?></strong>
                                            <p><?php echo esc_html( xw_t( 'Añade un cargo fijo o porcentual según el rango del subtotal.', 'Adds a fixed or percentage fee based on the subtotal range.' ) ); ?></p>
                                        </div>
                                        <label class="xw-switch">
                                            <span class="screen-reader-text"><?php echo esc_html( xw_t( 'Activar Extra Fees', 'Enable Extra Fees' ) ); ?></span>
                                            <input
                                                type="checkbox"
                                                name="xw_settings[woocommerce][extra_fees_enabled]"
                                                value="1"
                                                <?php checked( $extra_fees_enabled ); ?>
                                                data-xw-extra-fees-toggle
                                            >
                                            <span class="xw-switch-track" aria-hidden="true"><span></span></span>
                                        </label>
                                    </div>

                                    <div class="xw-extra-fee-settings xw-field-full" data-xw-extra-fee-settings<?php echo $extra_fees_enabled ? '' : ' hidden'; ?>>
                                    <div class="xw-extra-fee-master xw-field-full">
                                        <div>
                                            <strong><?php echo esc_html( xw_t( 'No cobrar si solo hay productos digitales', 'Skip fee for digital-only carts' ) ); ?></strong>
                                            <p><?php echo esc_html( xw_t( 'Excluye el cargo cuando todos los productos o variaciones están marcados como Virtual. Si hay un producto físico, aplica las reglas habituales.', 'Skips the fee when every product or variation is marked Virtual. If any physical product is present, the usual rules apply.' ) ); ?></p>
                                        </div>
                                        <label class="xw-switch">
                                            <span class="screen-reader-text"><?php echo esc_html( xw_t( 'Excluir Extra Fees en carritos solo digitales', 'Exclude Extra Fees for digital-only carts' ) ); ?></span>
                                            <input type="checkbox" name="xw_settings[woocommerce][extra_fee_exclude_virtual_only]" value="1" <?php checked( ! empty( $settings['woocommerce']['extra_fee_exclude_virtual_only'] ) ); ?>>
                                            <span class="xw-switch-track" aria-hidden="true"><span></span></span>
                                        </label>
                                    </div>
                                    <fieldset class="xw-extra-fee-modes xw-field-full" data-xw-extra-fee-modes>
                                        <legend><?php echo esc_html( xw_t( 'Tipo de cargo', 'Fee type' ) ); ?></legend>
                                        <label>
                                            <input type="radio" name="xw_settings[woocommerce][extra_fee_mode]" value="fixed" <?php checked( $extra_fee_mode, 'fixed' ); ?> data-xw-extra-fee-mode>
                                            <span>
                                                <strong><?php echo esc_html( xw_t( 'Precio fijo', 'Fixed price' ) ); ?></strong>
                                                <small><?php echo esc_html( xw_t( 'Cobra el importe indicado para el tramo.', 'Charges the amount entered for the tier.' ) ); ?></small>
                                            </span>
                                        </label>
                                        <label>
                                            <input type="radio" name="xw_settings[woocommerce][extra_fee_mode]" value="percentage" <?php checked( $extra_fee_mode, 'percentage' ); ?> data-xw-extra-fee-mode>
                                            <span>
                                                <strong><?php echo esc_html( xw_t( 'Porcentaje', 'Percentage' ) ); ?></strong>
                                                <small><?php echo esc_html( xw_t( 'Calcula el porcentaje sobre el subtotal.', 'Calculates the percentage from the subtotal.' ) ); ?></small>
                                            </span>
                                        </label>
                                    </fieldset>

                                    <div
                                        class="xw-extra-fee-builder xw-field-full"
                                        data-xw-extra-fee-builder
                                        data-currency-symbol="<?php echo esc_attr( $currency_symbol ); ?>"
                                        data-fixed-label="<?php echo esc_attr( xw_t( 'Cargo fijo', 'Fixed fee' ) ); ?>"
                                        data-percentage-label="<?php echo esc_attr( xw_t( 'Porcentaje', 'Percentage' ) ); ?>"
                                    >
                                        <div class="xw-extra-fee-builder-header">
                                            <div>
                                                <strong><?php echo esc_html( xw_t( 'Tramos por subtotal', 'Subtotal tiers' ) ); ?></strong>
                                                <p><?php echo esc_html( xw_t( 'El cargo cambia cuando el subtotal entra en uno de los rangos configurados.', 'The fee changes when the subtotal falls within a configured range.' ) ); ?></p>
                                            </div>
                                            <button type="button" class="button" data-xw-extra-fee-add>
                                                <span class="dashicons dashicons-plus-alt2" aria-hidden="true"></span>
                                                <?php echo esc_html( xw_t( 'Agregar otro', 'Add another' ) ); ?>
                                            </button>
                                        </div>

                                        <div class="xw-extra-fee-label-setting">
                                            <label for="xw-extra-fee-label"><?php echo esc_html( xw_t( 'Nombre en el frontend', 'Frontend label' ) ); ?></label>
                                            <input
                                                id="xw-extra-fee-label"
                                                type="text"
                                                name="xw_settings[woocommerce][extra_fee_label]"
                                                value="<?php echo esc_attr( $extra_fee_label ); ?>"
                                                maxlength="60"
                                                placeholder="<?php echo esc_attr( xw_t( 'Ej.: Cargo de manejo', 'Example: Handling fee' ) ); ?>"
                                            >
                                            <p><?php echo esc_html( xw_t( 'Este nombre aparecerá en el resumen del pedido. Máximo 60 caracteres.', 'This name appears in the order summary. Maximum 60 characters.' ) ); ?></p>
                                        </div>

                                        <div class="xw-extra-fee-rules" data-xw-extra-fee-rules>
                                            <?php foreach ( $extra_fee_rules as $rule_index => $rule ) : ?>
                                                <div class="xw-extra-fee-rule" data-xw-extra-fee-rule>
                                                    <div class="xw-field-row">
                                                        <label><?php echo esc_html( xw_t( 'Desde', 'From' ) ); ?></label>
                                                        <div class="xw-number-control">
                                                            <span><?php echo esc_html( $currency_symbol ); ?></span>
                                                            <input type="number" name="xw_settings[woocommerce][extra_fee_rules][<?php echo esc_attr( $rule_index ); ?>][min]" value="<?php echo esc_attr( $rule['min'] ); ?>" min="0" max="999999999" step="0.01" inputmode="decimal" data-xw-extra-fee-min>
                                                        </div>
                                                    </div>
                                                    <div class="xw-field-row">
                                                        <label><?php echo esc_html( xw_t( 'Hasta', 'To' ) ); ?></label>
                                                        <div class="xw-number-control">
                                                            <span><?php echo esc_html( $currency_symbol ); ?></span>
                                                            <input type="number" name="xw_settings[woocommerce][extra_fee_rules][<?php echo esc_attr( $rule_index ); ?>][max]" value="<?php echo esc_attr( $rule['max'] ); ?>" min="0" max="999999999" step="0.01" inputmode="decimal" data-xw-extra-fee-max>
                                                        </div>
                                                    </div>
                                                    <div class="xw-field-row">
                                                        <label data-xw-extra-fee-amount-label><?php echo esc_html( 'percentage' === $extra_fee_mode ? xw_t( 'Porcentaje', 'Percentage' ) : xw_t( 'Cargo fijo', 'Fixed fee' ) ); ?></label>
                                                        <div class="xw-number-control">
                                                            <input type="number" name="xw_settings[woocommerce][extra_fee_rules][<?php echo esc_attr( $rule_index ); ?>][amount]" value="<?php echo esc_attr( $rule['amount'] ); ?>" min="0" max="<?php echo 'percentage' === $extra_fee_mode ? '100' : '999999999'; ?>" step="0.01" inputmode="decimal" data-xw-extra-fee-amount>
                                                            <span data-xw-extra-fee-unit><?php echo esc_html( 'percentage' === $extra_fee_mode ? '%' : $currency_symbol ); ?></span>
                                                        </div>
                                                    </div>
                                                    <button type="button" class="button-link-delete xw-extra-fee-remove" data-xw-extra-fee-remove aria-label="<?php echo esc_attr( xw_t( 'Eliminar este tramo', 'Remove this tier' ) ); ?>">
                                                        <span class="dashicons dashicons-trash" aria-hidden="true"></span>
                                                        <span><?php echo esc_html( xw_t( 'Eliminar', 'Remove' ) ); ?></span>
                                                    </button>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>

                                        <p class="xw-extra-fee-empty" data-xw-extra-fee-empty<?php echo empty( $extra_fee_rules ) ? '' : ' hidden'; ?>>
                                            <?php echo esc_html( xw_t( 'Agregue al menos un tramo para aplicar el cargo.', 'Add at least one tier to apply the fee.' ) ); ?>
                                        </p>
                                    </div>

                                    <template data-xw-extra-fee-template>
                                        <div class="xw-extra-fee-rule" data-xw-extra-fee-rule>
                                            <div class="xw-field-row">
                                                <label><?php echo esc_html( xw_t( 'Desde', 'From' ) ); ?></label>
                                                <div class="xw-number-control">
                                                    <span><?php echo esc_html( $currency_symbol ); ?></span>
                                                    <input type="number" min="0" max="999999999" step="0.01" inputmode="decimal" data-xw-extra-fee-min>
                                                </div>
                                            </div>
                                            <div class="xw-field-row">
                                                <label><?php echo esc_html( xw_t( 'Hasta', 'To' ) ); ?></label>
                                                <div class="xw-number-control">
                                                    <span><?php echo esc_html( $currency_symbol ); ?></span>
                                                    <input type="number" min="0" max="999999999" step="0.01" inputmode="decimal" data-xw-extra-fee-max>
                                                </div>
                                            </div>
                                            <div class="xw-field-row">
                                                <label data-xw-extra-fee-amount-label><?php echo esc_html( xw_t( 'Cargo fijo', 'Fixed fee' ) ); ?></label>
                                                <div class="xw-number-control">
                                                    <input type="number" min="0" max="999999999" step="0.01" inputmode="decimal" data-xw-extra-fee-amount>
                                                    <span data-xw-extra-fee-unit><?php echo esc_html( $currency_symbol ); ?></span>
                                                </div>
                                            </div>
                                            <button type="button" class="button-link-delete xw-extra-fee-remove" data-xw-extra-fee-remove aria-label="<?php echo esc_attr( xw_t( 'Eliminar este tramo', 'Remove this tier' ) ); ?>">
                                                <span class="dashicons dashicons-trash" aria-hidden="true"></span>
                                                <span><?php echo esc_html( xw_t( 'Eliminar', 'Remove' ) ); ?></span>
                                            </button>
                                        </div>
                                    </template>
                                    </div>
                                <?php elseif ( 'variation_swatches' === $key && function_exists( 'xw_render_variation_swatches_settings' ) ) : ?>
                                    <?php xw_render_variation_swatches_settings( $settings['variation_swatches'] ); ?>
                                <?php elseif ( 'woocommerce_product_hover_image' === $key ) : ?>
                                    <div class="xw-field-row xw-field-full">
                                        <label for="xw-product-hover-fade-seconds"><?php echo esc_html( xw_t( 'Duración del fade', 'Fade duration' ) ); ?></label>
                                        <div class="xw-number-control">
                                            <input id="xw-product-hover-fade-seconds" type="number" name="xw_settings[woocommerce][product_hover_fade_seconds]" value="<?php echo esc_attr( $settings['woocommerce']['product_hover_fade_seconds'] ); ?>" min="0" max="5" step="0.1" inputmode="decimal">
                                            <span><?php echo esc_html( xw_t( 'segundos', 'seconds' ) ); ?></span>
                                        </div>
                                        <p><?php echo esc_html( xw_t( 'Controla el tiempo de desvanecimiento al mostrar y ocultar la imagen de la galería.', 'Controls the fade time when showing and hiding the gallery image.' ) ); ?></p>
                                    </div>
                                <?php elseif ( 'login_customization' === $key ) : ?>
                                <div class="xw-field-row">
                                    <label for="xw-primary-color"><?php echo esc_html( xw_t( 'Color principal', 'Primary color' ) ); ?></label>
                                    <div class="xw-color-control">
                                        <input id="xw-primary-color" type="color" class="<?php echo empty( $settings['login']['primary_color'] ) ? 'is-empty' : ''; ?>" value="<?php echo esc_attr( $settings['login']['primary_color'] ?: '#000000' ); ?>" data-xw-color-picker>
                                        <input type="text" name="xw_settings[login][primary_color]" class="xw-color-text" value="<?php echo esc_attr( $settings['login']['primary_color'] ); ?>" maxlength="7" spellcheck="false" placeholder="#RRGGBB" aria-label="<?php echo esc_attr( xw_t( 'Código hexadecimal del color principal', 'Primary color hexadecimal code' ) ); ?>" data-xw-color-value>
                                    </div>
                                    <p><?php echo esc_html( xw_t( 'Se usa en el botón, el foco de los campos y los controles seleccionados.', 'Used for the button, field focus, and selected controls.' ) ); ?></p>
                                </div>
                                <div class="xw-field-row">
                                    <label for="xw-button-text-color"><?php echo esc_html( xw_t( 'Color del texto del botón', 'Button text color' ) ); ?></label>
                                    <div class="xw-color-control">
                                        <input id="xw-button-text-color" type="color" class="<?php echo empty( $settings['login']['button_text_color'] ) ? 'is-empty' : ''; ?>" value="<?php echo esc_attr( $settings['login']['button_text_color'] ?: '#000000' ); ?>" data-xw-color-picker>
                                        <input type="text" name="xw_settings[login][button_text_color]" class="xw-color-text" value="<?php echo esc_attr( $settings['login']['button_text_color'] ); ?>" maxlength="7" spellcheck="false" placeholder="#RRGGBB" aria-label="<?php echo esc_attr( xw_t( 'Código hexadecimal del texto del botón', 'Button text color hexadecimal code' ) ); ?>" data-xw-color-value>
                                    </div>
                                    <p><?php echo esc_html( xw_t( 'Se aplica al texto “Log In” del botón de acceso.', 'Applied to the “Log In” button text.' ) ); ?></p>
                                </div>
                                <div class="xw-field-row xw-logo-field">
                                    <label for="xw-login-logo"><?php echo esc_html( xw_t( 'Logotipo', 'Logo' ) ); ?></label>
                                    <div class="xw-media-control">
                                        <input id="xw-login-logo" type="url" name="xw_settings[login][logo_url]" value="<?php echo esc_attr( $settings['login']['logo_url'] ); ?>" placeholder="https://...">
                                        <button type="button" class="button" data-xw-media><?php echo esc_html( xw_t( 'Elegir imagen', 'Choose image' ) ); ?></button>
                                        <button type="button" class="button xw-remove-image" data-xw-media-remove aria-label="<?php echo esc_attr( xw_t( 'Quitar logotipo', 'Remove logo' ) ); ?>" title="<?php echo esc_attr( xw_t( 'Quitar logotipo', 'Remove logo' ) ); ?>">
                                            <span class="dashicons dashicons-trash" aria-hidden="true"></span>
                                        </button>
                                    </div>
                                    <div class="xw-logo-preview" data-xw-logo-preview<?php echo empty( $settings['login']['logo_url'] ) ? ' hidden' : ''; ?>>
                                        <img src="<?php echo esc_url( $settings['login']['logo_url'] ); ?>" alt="<?php echo esc_attr( xw_t( 'Vista previa del logotipo', 'Logo preview' ) ); ?>">
                                    </div>
                                </div>
                                <div class="xw-field-row">
                                    <label for="xw-logo-width"><?php echo esc_html( xw_t( 'Ancho del logotipo', 'Logo width' ) ); ?></label>
                                    <div class="xw-number-control">
                                        <input id="xw-logo-width" type="number" name="xw_settings[login][logo_width]" value="<?php echo esc_attr( $settings['login']['logo_width'] ); ?>" min="50" max="600" step="1">
                                        <span>px</span>
                                    </div>
                                    <p><?php echo esc_html( xw_t( 'Puede ajustarse entre 50 y 600 píxeles.', 'It can be adjusted between 50 and 600 pixels.' ) ); ?></p>
                                </div>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </section>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </section>
                <?php endforeach; ?>
            </div>

            <div class="xw-save-bar">
                <p data-xw-save-status role="status" aria-live="polite" aria-atomic="true"><?php echo esc_html( xw_t( 'Los cambios se aplican al guardar.', 'Changes are applied when saved.' ) ); ?></p>
                <?php submit_button( xw_t( 'Guardar cambios', 'Save changes' ), 'primary', 'submit', false ); ?>
            </div>
        </form>
    </div>
    <?php
}
