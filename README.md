# popup-ofertas
Solución sencilla para para mostrar un popup de bienvenida en Wordpress
=== Popup Oferta ===
Contributors: luisgar, 104cubes
Tags: popup, oferta, promoción, marketing, cookies, complianz, call to action
Requires at least: 5.0
Tested up to: 6.5
Stable tag: 1.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Muestra un popup de imagen promocional al hacer scroll, solo una vez por sesión, y respetando el consentimiento de cookies. Ideal para ofertas o campañas especiales.

== Description ==

**Popup Oferta** es un plugin ligero que permite mostrar una imagen promocional como popup cuando el usuario hace scroll por primera vez, tras aceptar las cookies (compatible con Complianz).

Características destacadas:

- Selección de imagen desde la biblioteca de medios
- Activación/desactivación con interruptor en el panel de administración
- Compatible con Complianz: el popup solo se muestra si el usuario ha aceptado cookies
- Animación de entrada tipo “bounce”
- Se muestra solo una vez por sesión
- Botón de cierre incluido
- Posibilidad de cerrar al hacer clic fuera del popup
- Enlace opcional al hacer clic en la imagen (a una página, post o URL personalizada)

Es ideal para campañas puntuales, rebajas, ofertas especiales o como llamada a la acción.

== Installation ==

1. Sube la carpeta `popup-oferta` al directorio `/wp-content/plugins/` o instala el ZIP desde el panel de administración de WordPress.
2. Activa el plugin desde el menú ‘Plugins’ de WordPress.
3. Ve al menú "Popup Oferta" en el escritorio de WordPress.
4. Sube o selecciona una imagen, activa el popup y (opcional) añade una URL de destino.

== Screenshots ==

1. Página de configuración del plugin
2. Popup mostrado en el frontend con imagen promocional
3. Animación de entrada con botón de cierre

== Changelog ==

= 1.1 =
* Añadido campo de enlace clicable a la imagen
* Se puede cerrar el popup al hacer clic fuera del mismo
* Botón de cierre incluido
* Ajuste visual para limitar la altura al 90% del viewport

= 1.0 =
* Versión inicial con activación por scroll, compatibilidad con Complianz y animación

== Frequently Asked Questions ==

= ¿Se puede usar sin Complianz? =
Sí, pero si el usuario no acepta cookies el popup no se mostrará (por diseño). Complianz es altamente recomendado.

= ¿Funciona con cualquier tema? =
Sí, siempre que el tema incluya `wp_footer()`.

= ¿Puedo usarlo para redirigir a una URL? =
Sí, puedes definir una URL que se abre al hacer clic en la imagen.

== Upgrade Notice ==

= 1.1 =
Nueva opción de enlace clicable y mejoras visuales. Recomendado actualizar.
