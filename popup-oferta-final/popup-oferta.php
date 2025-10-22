<?php
/*
Plugin Name: Popup Oferta Final
Description: Muestra un popup de oferta al hacer scroll tras aceptar cookies. Incluye interruptor, botón de cierre y compatibilidad con Complianz.
Version: 1.1
Author: TuNombre
*/

define('POPUP_OFERTA_URL', plugin_dir_url(__FILE__));

add_action('admin_menu', function() {
    add_menu_page('Popup Oferta', 'Popup Oferta', 'manage_options', 'popup-oferta', 'popup_oferta_settings_page');
});

add_action('admin_init', function() {
    register_setting('popup_oferta_settings', 'popup_oferta_image');
    register_setting('popup_oferta_settings', 'popup_oferta_enabled');
    register_setting('popup_oferta_settings', 'popup_oferta_link');
});

add_action('admin_enqueue_scripts', function($hook) {
    if ($hook === 'toplevel_page_popup-oferta') {
        wp_enqueue_media();
    }
});

function popup_oferta_settings_page() {
    include plugin_dir_path(__FILE__) . 'admin/settings-page.php';
}

add_action('wp_enqueue_scripts', function() {
    if (is_admin()) return;

   	$style_path = plugin_dir_path(__FILE__) . 'assets/style.css';
	$style_version = file_exists($style_path) ? filemtime($style_path) : false;
	wp_enqueue_style('popup-oferta-style', POPUP_OFERTA_URL . 'assets/style.css', [], $style_version);
    $script_path = plugin_dir_path(__FILE__) . 'assets/script.js';
	$script_version = file_exists($script_path) ? filemtime($script_path) : false;
	wp_enqueue_script('popup-oferta-script', POPUP_OFERTA_URL . 'assets/script.js', [], $script_version, true);

    $image_id = get_option('popup_oferta_image');
    $image_url = $image_id ? wp_get_attachment_url($image_id) : '';
    $enabled = get_option('popup_oferta_enabled');
    $link = get_option('popup_oferta_link');

    wp_localize_script('popup-oferta-script', 'popupOferta', [
        'image' => $image_url,
        'enabled' => $enabled === '1',
        'link' => $link
    ]);
    wp_localize_script('popup-oferta-script', 'popupOferta', [
        'image' => $image_url,
        'enabled' => $enabled === '1'
    ]);
});

add_action('wp_footer', function() {
    if (!is_admin()) {
        echo '<div id="popup-oferta" class="popup-oferta-hidden">
                <div class="popup-content">
                    <button class="popup-close">&times;</button>
                    <a id="popup-oferta-link" href="#" target="_blank" rel="noopener">
                        <img id="popup-oferta-img" src="" alt="Oferta" />
                    </a>
                </div>
              </div>';
    }
});