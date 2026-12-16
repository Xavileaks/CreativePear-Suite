# Historial de cambios

## 1.0.108

- Permite reordenar las columnas de la tabla desde el panel de Elementor arrastrando el tirador o usando las flechas del teclado.
- Añade estilos globales para las imágenes de cada tabla, con ancho, alto, ajuste, bordes y sombra.
- Las tablas nuevas empiezan con Lorem ipsum en las cabeceras y celdas de ejemplo.

## 1.0.107

- Añade un botón para seleccionar, cambiar o quitar una imagen de la biblioteca de WordPress en cada celda del widget Tabla.

## 1.0.106

- Corrige los campos vacíos del widget Tabla al volver a abrir una columna en Elementor. El texto y el formato se muestran también antes de guardar.

## 1.0.105

- Corrige el pegado desde Figma en el widget Tabla y limpia los metadatos de Figma de los textos que ya se habían pegado.
- Los botones de formato aparecen en las cabeceras y las celdas de la tabla.

## 1.0.104

- Corrige el espacio vacío bajo la tabla en móvil y permite configurar el ajuste de la tabla y los anchos relativos de las columnas por dispositivo.
- Añade negrita, cursiva y subrayado al título, las cabeceras y las celdas. La alineación se edita desde Estilo.

## 1.0.103

- Añade el widget Tabla para Elementor, con celdas que se añaden por columna, estilos de cabecera y filas, bordes y ajuste de ancho o desplazamiento horizontal en móvil.
- Mueve la caja Wishlist a la sección WooCommerce del panel de la suite.

## 1.0.102

- El color global y la barra de desplazamiento se controlan únicamente desde sus campos. Los campos vacíos conservan los estilos del sitio y el ancho de 0 px sigue ocultando la barra.

## 1.0.101

- Organiza los cuatro ajustes de la barra de desplazamiento en una fila y permite activar o desactivar los estilos CSS globales por separado o en bloque.

## 1.0.100

- El bloqueo por IP muestra un solo aviso con el tiempo de espera. Traduce los avisos predeterminados de Elementor al español o al inglés según el idioma del sitio y conserva los textos personalizados.

## 1.0.99

- Añade un límite opcional de envíos por IP para formularios de Elementor, con espera configurable en días, horas y minutos.

## 1.0.98

- Corrige Duplicar para conservar el tipo original de las plantillas Elementor, incluidos Loop Item, cabeceras, pies y plantillas individuales. Inicializa el tipo antes de los eventos de guardado y evita metadatos de tipo duplicados.

## 1.0.97

- Añade colores de texto, fondo y borde para el hover de filtros activos en Elementor. Mantiene estable el borde de las etiquetas para evitar saltos causados por los estilos globales.

## 1.0.96

- Muestra una etiqueta de filtro activo en el editor de Elementor para previsualizar sus estilos.
- Elimina los contornos de foco y el control de color de foco de Smart Filter.

## 1.0.95

- Elimina el ajuste de columnas de colores. Las muestras se distribuyen automáticamente según su tamaño, separación y ancho disponible, incluidos los grupos existentes.

## 1.0.94

- Alinea las muestras de color al borde inicial y mantiene las columnas en las filas incompletas, evitando que los últimos colores se separen hacia los extremos.

## 1.0.93

- Añade guardado AJAX con barra inferior para grupos de Smart Filter, detección de cambios y comprobación de conflictos.
- Añade formas cuadrada, redondeada y circular para muestras de color, alinea los extremos de cada fila y mueve la alineación de Aplicar y Limpiar a Contenido.

## 1.0.92

- Iguala a 36 × 36 px los botones de orden de términos y alinea los controles de orientación, selección múltiple y colores. Elimina la ayuda bajo el número de columnas.

## 1.0.91

- Smart Filter permite ocultar el título y los botones, alinear las acciones y configurar separaciones horizontales y verticales para términos y colores. Limpiar aparece al seleccionar filtros. Los fondos del widget admiten color y degradado.

## 1.0.90

- Corrige la actualización AJAX de Smart Filter cuando EasyPost intercepta las solicitudes de la tienda.

## 1.0.89

- Smart Filter busca las plantillas de Loop guardadas por nombre con el selector de Elementor. Si varias cuadrículas del documento usan la plantilla elegida, permite indicar cuál filtrar.

## 1.0.88

- Smart Filter permite elegir el Loop Grid del documento desde un desplegable en Elementor.
- Separa los campos de precio de la barra con importes en vivo. Añade botones de texto y muestras de color con orden, orientación, selección múltiple y etiquetas editables por filtro.

## 1.0.87

- Smart Filter permite indicar el ID del Loop Grid y actualizarlo automáticamente o con Aplicar, siempre con AJAX. Incluye filtros activos, contador y paginación AJAX.
- Añade barra de precio con límites de WooCommerce y selección de términos por filtro, con categorías, etiquetas y atributos repetibles.

## 1.0.86

- Smart Filter para WooCommerce con grupos reutilizables en WordPress, un widget editable en Elementor y filtrado sin recarga del Loop Grid de productos.

## 1.0.37

- Añade un interruptor, apagado por defecto, para no cobrar Extra Fees cuando todos los productos o variaciones del carrito están marcados como Virtual.
- Conserva los cargos habituales en carritos físicos o mixtos y permite excluir únicamente el cargo de la suite mediante el filtro `xw_should_apply_subtotal_extra_fee`.

## 1.0.36

- Añade Wishlist, apagado por defecto, en la sección Elementor de Creative Pear Suite.
- Registra tres widgets nativos y editables: tabla, icono con contador y añadir a Wishlist para loops/producto único.
- Incluye listas independientes de visitantes/cuentas, sincronización de widgets, carrito validado y enlaces compartidos de solo lectura.
- Conserva las dos columnas de cajas en escritorio y una columna en tablet/móvil; no modifica plantillas ni listas de otros plugins.
- Corrige la calidad WebP para aplicar Low (50), Medium (60), High (75) y Extra High (90) durante la conversión y aislar los filtros de otras operaciones.
- Hace compatible la prueba de calidad con servidores que ya tienen GD instalado. La etiqueta 1.0.35 no generó un paquete publicado por este conflicto de prueba.

## 1.0.34

- Mantiene todas las cajas, incluida WebP - Compress, en dos columnas en escritorio y a ancho completo en tablet y móvil.
- Adapta los controles WebP al ancho de su caja y guarda esta preferencia para futuras funciones.

## 1.0.33

- Añade el módulo opcional “WebP - Compress” para convertir y comprimir imágenes nuevas exclusivamente a WebP, sin AVIF ni servicios externos.
- Incorpora cuatro niveles de calidad, opción de conservar originales, omisión de WebP existentes, redimensionado por ancho máximo y limpieza de nombres de archivo con vista previa.
- Cuando se conservan originales, crea copias WebP para cada tamaño y las entrega en el frontend; también elimina esas copias al borrar el adjunto.
- Detecta soporte WebP del servidor y pausa el módulo si QuickWebP continúa activo para evitar un procesamiento duplicado.

## 1.0.32

- Evita que Variation Swatches se renderice incorrectamente dentro del editor de Elementor; allí permanecen los selectores nativos de WooCommerce y el frontend conserva los swatches configurados.

## 1.0.31

- Añade un nombre personalizado de hasta 60 caracteres para mostrar el cargo adicional en el frontend y en el resumen del pedido.

## 1.0.30

- Corrige los swatches de imagen en productos con muchas combinaciones de variaciones.
- Normaliza los valores de atributos locales para asociar correctamente imágenes aunque WooCommerce cambie mayúsculas, espacios o caracteres especiales.

## 1.0.29

- Finaliza Variation Swatches para producto individual con presentación compacta compatible con Elementor.
- Añade tooltips configurables como texto, imagen o texto e imagen, con detección automática de imágenes de variaciones locales.
- Permite alinear y ajustar el padding de las etiquetas de atributos sin alterar la alineación de los swatches.
- Añade colores normal y hover configurables para el enlace “Clear / Limpiar”.

## 1.0.28

- Nueva función “Variation Swatches” enfocada exclusivamente en la página de producto individual.
- Convierte atributos en etiquetas, colores o imágenes manteniendo el selector nativo de WooCommerce para precio, stock, galería y compra.
- Añade seis pestañas de configuración: General, Diseño, Etiquetas, Colores, Imágenes y Tooltip.
- Incorpora tipos de atributo propios y campos para asignar colores, etiquetas o imágenes desde Productos → Atributos.
- Reutiliza los metadatos de color e imagen del plugin gratuito de referencia para facilitar la migración.
- Evita ejecutar dos interfaces de swatches a la vez si el plugin de referencia continúa activo.

## 1.0.27

- Nueva función independiente “Botón flotante de WhatsApp”, desactivada por defecto.
- Permite indicar el número internacional y configurar posición, forma, márgenes, aparición, duración, tamaños, borde, colores y visibilidad por dispositivo.
- Abre la conversación mediante el enlace oficial `wa.me`, omite los controles de progreso y evita superponerse con “Volver arriba” cuando ambos botones comparten el mismo lado.

## 1.0.26

- “WooCommerce Shipping” vuelve al ancho normal de las demás funciones y deja de ocupar toda la fila.

## 1.0.25

- “WooCommerce Shipping” incorpora el submódulo opcional “Extra Fees”, que se activa por separado dentro de sus ajustes.
- Permite elegir entre importe fijo o porcentaje y añadir, eliminar y ordenar automáticamente hasta 50 rangos.
- El porcentaje se calcula únicamente sobre el subtotal; se aplica un solo rango y el cargo se recalcula con WooCommerce.
- La fila “Extra Fees” aparece antes de Total y copia la tipografía, color, alineación, espaciado y bordes calculados de Total, incluidos los cambios de Elementor y del checkout AJAX.

## 1.0.24

- Nueva opción independiente “WooCommerce Shipping”.
- Ordena las tarifas de cualquier proveedor de menor a mayor y selecciona la más económica en cada nueva carga del checkout.
- Conserva la elección manual del cliente durante las actualizaciones AJAX.
- Oculta el indicador de carga de WooCommerce que podía superponerse al encabezado fijo, sin eliminar el bloqueo temporal del checkout.

## 1.0.23

- Elementor Menu Cart: se añade espacio superior al listado para mostrar completa la insignia de cantidad del primer producto.
- El botón de eliminar queda separado 10 px del carril de desplazamiento sin modificar la distribución del producto.

## 1.0.22

- Elementor Menu Cart: la altura de línea del título responde exactamente al valor configurado en el control Typography de Elementor.
- Se elimina la caja de línea heredada del contenedor de WooCommerce sin fijar tamaños ni alturas desde el plugin.

## 1.0.21

- WooCommerce: al separar las variaciones, el título conserva su enlace original en el carrito.
- Elementor Menu Cart: la cantidad aparece como una insignia negra sobre la miniatura, igual que en el checkout.
- Elementor Menu Cart: la insignia se restaura automáticamente después de cada actualización AJAX y la cantidad original sigue disponible para lectores de pantalla.
- WooCommerce: la separación de variaciones también cubre el renderizado propio del Menu Cart de Elementor.

## 1.0.20

- WooCommerce: nueva opción “CSS del carrito” para separar todas las variaciones del nombre base en el carrito y mini carrito.
- WooCommerce: las variaciones aparecen debajo del título y se separan mediante `|`, igual que en el checkout.
- Elementor conserva el control completo sobre la tipografía y el color del título de producto del Menu Cart.

## 1.0.19

- WooCommerce: conserva en una sola actualización AJAX el envío elegido cuando EasyPost u otro proveedor refresca las tarifas disponibles.
- WooCommerce: evita que el recálculo de tarifas sustituya la selección válida por el primer método de la lista.

## 1.0.18

- WooCommerce: evita selecciones simultáneas mientras el plugin de envío calcula, sin generar peticiones AJAX adicionales desde la suite.
- WooCommerce: iguala la altura de los campos Select2 con los campos configurados desde Elementor.
- WooCommerce: en móvil coloca el encabezado de envío encima de los métodos para evitar solapamientos.
- WooCommerce: mantiene el color de los nombres de producto heredado de Elementor, sin imponer un color desde el plugin.

## 1.0.17

- WooCommerce: después de cada actualización AJAX, el radio visible se sincroniza con el método que el servidor usó para calcular el total.
- WooCommerce: los productos variables muestran el nombre base y colocan `Size`, `Color`, `Design` y demás atributos en una línea separada.

## 1.0.16

- WooCommerce: la selección del envío y el total proceden ahora de la misma respuesta AJAX, evitando que muestren métodos distintos.
- Se conserva el orden visual de las tarifas sin sobrescribir el método confirmado por WooCommerce.
- Mientras se recalcula el envío, el importe total muestra un indicador gris y el resto del checkout permanece visualmente estable.

## 1.0.15

- WooCommerce: cambiar el método de envío conserva su posición y actualiza el total por AJAX sin saltos visuales.
- WooCommerce: el método pulsado permanece seleccionado aunque el proveedor reordene las tarifas en la respuesta.

## 1.0.14

- WooCommerce: los métodos de envío quedan alineados a la derecha y el selector aparece después del texto.
- WooCommerce: subtotal, envío y total comparten el mismo borde derecho, incluso cuando el nombre del método ocupa varias líneas.
- WooCommerce: las variaciones aparecen debajo del título del producto y se separan mediante el símbolo `|`.
- WooCommerce: la distribución se restaura automáticamente después de las actualizaciones AJAX del checkout.

## 1.0.13

- WooCommerce: se amplía la columna de producto y se reduce a 10 px el espacio junto al subtotal para evitar que los importes se partan.
- WooCommerce: los selectores y métodos de envío quedan alineados hacia la derecha y conservan más espacio útil.
- WooCommerce: ciudad, estado y código postal comparten una fila en tablet y escritorio; teléfono y correo comparten otra.
- WooCommerce: el selector de país queda centrado verticalmente y la opción seleccionada mantiene texto legible al abrir la lista.

## 1.0.12

- WooCommerce: nueva opción “CSS checkout” para ampliar el espacio del producto y mantener el subtotal compacto.
- WooCommerce: la cantidad aparece como una insignia negra sobre la miniatura cuando también está activa la opción de imágenes en el checkout.
- WooCommerce: los métodos de envío usan una distribución independiente y más amplia, sin quedar comprimidos por la columna de subtotales.
- Diseño responsive verificado en escritorio y móvil.

## 1.0.11

- WooCommerce: el cambio de imagen usa ahora dos transiciones de opacidad simultáneas para crear un fundido cruzado real.
- La imagen que aparece utiliza la duración configurada y la que desaparece tarda 0,1 segundos adicionales; los tiempos se invierten al retirar el cursor.

## 1.0.10

- WooCommerce: la imagen principal del listado se oculta completamente cuando termina de aparecer la imagen secundaria.
- Al retirar el cursor, la imagen principal se restaura antes de desvanecer la secundaria para evitar espacios en blanco.

## 1.0.9

- WooCommerce: el cambio de imagen en los listados ahora utiliza un fundido cruzado real, manteniendo siempre visible la imagen principal mientras aparece la imagen de la galería.
- Se elimina el instante en blanco entre imágenes y la capa secundaria conserva el tamaño, encuadre y bordes de la imagen original.

## 1.0.8

- WooCommerce: nueva opción para mostrar la primera imagen de la galería al pasar el cursor sobre la imagen principal en los listados de productos.
- El único ajuste de esta función es la duración del fade, configurable entre 0 y 5 segundos.
- Compatible con listados clásicos de WooCommerce, Elementor Loop, bloques de productos y contenido cargado mediante AJAX.

## 1.0.7

- WooCommerce: opción para mostrar miniaturas de producto de 55 × 55 píxeles junto al nombre en el resumen del checkout.
- WooCommerce: opción para ocultar el cálculo y los costes de envío únicamente en el carrito, conservándolos en el checkout.
- WooCommerce: opción para exigir a usuarios conectados el correo de su cuenta como campo obligatorio y de solo lectura en el checkout, con validación del servidor.
- Las tres funciones nuevas están desactivadas por defecto y sus textos se adaptan al español o inglés de WordPress.

## 1.0.6

- El progreso SVG uniforme ahora se aplica a las formas circular, redondeada y cuadrada.
- Los trazados redondeado y cuadrado comienzan en el centro superior y siguen exactamente el contorno correspondiente.
- Eliminado el degradado circular anterior de las variantes redondeada y cuadrada.

## 1.0.5

- Botón «Volver arriba»: el progreso circular se dibuja con un trazo SVG centrado para mantener el mismo grosor arriba, abajo y a los lados.
- Se conserva una única sombra exterior para todo el botón y el mismo aspecto en los estados interactivos.

## 1.0.4

- Botón «Volver arriba»: el anillo de progreso y el círculo ahora forman una sola pieza visual.
- La sombra se aplica al contorno completo del botón y se elimina la sombra interior que deformaba visualmente el progreso.

## 1.0.3

- El componente queda aislado del CSS de temas, constructores y otros plugins para conservar siempre sus dimensiones y su forma.
- Botón «Volver arriba»: el indicador de progreso mantiene visible el anillo completo con el color de borde configurado.
- Eliminada la apariencia de raya flotante al comienzo del recorrido, sin introducir cambios al pasar el cursor.

## 1.0.2

- WordPress: nuevo botón «Volver arriba» con desplazamiento suave e indicador de progreso permanente.
- Personalización de icono, posición, forma, márgenes, umbral, duración, tamaños, colores y visibilidad por dispositivo.
- Ajustes compactos en dos columnas en escritorio y una columna en móvil; el botón nunca se carga en el administrador.
- El botón conserva el mismo aspecto al pasar el cursor, incluso frente a estilos globales del tema o constructor.
- Actualizador: comprobación independiente de nuevas publicaciones cada diez minutos mediante WP-Cron.

## 1.0.1

- Nombre visible corregido a Creative Pear Suite.

## 1.0.0

- Primera versión de Creative Pear Suite.
- Funciones modulares para WordPress, Elementor y WooCommerce.
