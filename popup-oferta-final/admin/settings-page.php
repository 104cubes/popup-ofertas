<div class="wrap">
    <h1>Configuración Popup Oferta</h1>
    <form method="post" action="options.php">
        <?php
        settings_fields('popup_oferta_settings');
        do_settings_sections('popup_oferta_settings');
        $image_id = get_option('popup_oferta_image');
        $image_url = $image_id ? wp_get_attachment_url($image_id) : '';
        $enabled = get_option('popup_oferta_enabled');
        ?>
        <table class="form-table">
            <tr valign="top">
                <th scope="row">Imagen del popup</th>
                <td>
                    <input type="hidden" id="popup_oferta_image" name="popup_oferta_image" value="<?php echo esc_attr($image_id); ?>">
                    <img id="popup_oferta_preview" src="<?php echo esc_url($image_url); ?>" style="max-width: 300px; display: block;" />
                    <button type="button" class="button" id="popup_oferta_upload">Seleccionar imagen</button>
                </td>
            </tr>
            <tr valign="top">
                <th scope="row">Enlace del popup</th>
                <td>
                    <?php $link = get_option('popup_oferta_link'); ?>
                    <input type="url" name="popup_oferta_link" value="<?php echo esc_url($link); ?>" class="regular-text" placeholder="https://tusitio.com/pagina" />
                    <p class="description">Enlace al que se redirige al hacer clic en la imagen del popup.</p>
                </td>
            </tr>
            <tr valign="top">
                <th scope="row">¿Mostrar popup?</th>
                <td>
                    <label class="switch">
                        <input type="checkbox" name="popup_oferta_enabled" value="1" <?php checked($enabled, '1'); ?>>
                        <span class="slider round"></span>
                    </label>
                </td>
            </tr>

        </table>
        <?php submit_button(); ?>
    </form>
</div>

<script>
    jQuery(document).ready(function($) {
        $('#popup_oferta_upload').on('click', function(e) {
            e.preventDefault();
            var frame = wp.media({
                title: 'Seleccionar Imagen',
                multiple: false
            });
            frame.on('select', function() {
                var attachment = frame.state().get('selection').first().toJSON();
                $('#popup_oferta_image').val(attachment.id);
                $('#popup_oferta_preview').attr('src', attachment.url);
            });
            frame.open();
        });
    });
</script>

<style>
    .switch {
        position: relative;
        display: inline-block;
        width: 50px;
        height: 24px;
    }

    .switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: #ccc;
        transition: .4s;
        border-radius: 24px;
    }

    .slider:before {
        position: absolute;
        content: "";
        height: 18px;
        width: 18px;
        left: 3px;
        bottom: 3px;
        background-color: white;
        transition: .4s;
        border-radius: 50%;
    }

    input:checked+.slider {
        background-color: #4CAF50;
    }

    input:checked+.slider:before {
        transform: translateX(26px);
    }
</style>