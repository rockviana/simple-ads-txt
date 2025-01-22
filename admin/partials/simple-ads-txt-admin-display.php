<?php
// Previne acesso direto
if (!defined('ABSPATH')) {
    exit;
}
?>

<div class="wrap">
    <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
    
    <div class="notice notice-info">
        <p>
            <?php _e('O arquivo ads.txt será servido em:', 'simple-ads-txt'); ?>
            <code><?php echo esc_url(home_url('/ads.txt')); ?></code>
        </p>
    </div>

    <form method="post" action="options.php">
        <?php
        settings_fields('simple_ads_txt_options');
        $options = get_option('simple_ads_txt_options');
        ?>

        <div class="simple-card">
            <h2><?php _e('Configurações do ads.txt', 'simple-ads-txt'); ?></h2>
            
            <table class="form-table">
                <tr>
                    <th scope="row">
                        <label for="ads-txt-content"><?php _e('Conteúdo do ads.txt', 'simple-ads-txt'); ?></label>
                    </th>
                    <td>
                        <textarea name="simple_ads_txt_options[content]" id="ads-txt-content" rows="15" class="large-text code"><?php echo esc_textarea($options['content']); ?></textarea>
                        <p class="description">
                            <?php _e('Digite uma entrada por linha no formato: domain.com, publisher-id, relationship, certification-id', 'simple-ads-txt'); ?>
                        </p>
                    </td>
                </tr>
                
                <tr>
                    <th scope="row">
                        <?php _e('Modo de Operação', 'simple-ads-txt'); ?>
                    </th>
                    <td>
                        <fieldset>
                            <label>
                                <input type="checkbox" name="simple_ads_txt_options[use_file]" value="1" <?php checked($options['use_file']); ?>>
                                <?php _e('Usar arquivo físico (se existir em vez de servir dinamicamente)', 'simple-ads-txt'); ?>
                            </label>
                        </fieldset>
                    </td>
                </tr>
            </table>
        </div>

        <div class="simple-card">
            <h3><?php _e('Estatísticas', 'simple-ads-txt'); ?></h3>
            <?php
            $lines = array_filter(explode("\n", $options['content']));
            $entries = array_filter($lines, function($line) {
                return !empty(trim($line)) && strpos(trim($line), '#') !== 0;
            });
            ?>
            <p>
                <?php 
                printf(
                    __('Total de linhas: %d', 'simple-ads-txt'),
                    count($lines)
                );
                ?>
                <br>
                <?php
                printf(
                    __('Total de entradas ativas: %d', 'simple-ads-txt'),
                    count($entries)
                );
                ?>
            </p>
            <?php if (!empty($options['last_updated'])): ?>
                <p>
                    <?php
                    printf(
                        __('Última atualização: %s', 'simple-ads-txt'),
                        date_i18n(get_option('date_format') . ' ' . get_option('time_format'), strtotime($options['last_updated']))
                    );
                    ?>
                </p>
            <?php endif; ?>
        </div>

        <div class="simple-card">
            <h3><?php _e('Ferramentas', 'simple-ads-txt'); ?></h3>
            <p>
                <button type="button" class="button" id="export-ads-txt">
                    <?php _e('Exportar ads.txt', 'simple-ads-txt'); ?>
                </button>
                
                <button type="button" class="button" id="import-ads-txt">
                    <?php _e('Importar ads.txt', 'simple-ads-txt'); ?>
                </button>
                <input type="file" id="import-file" accept=".txt" style="display: none;">
            </p>
        </div>

        <?php submit_button(__('Salvar Alterações', 'simple-ads-txt')); ?>
    </form>
</div>
