<?php

class Simple_Ads_Txt_Admin {
    private $plugin_name;
    private $version;

    public function __construct() {
        $this->plugin_name = 'simple-ads-txt';
        $this->version = SIMPLE_ADS_TXT_VERSION;
    }

    public function enqueue_styles($hook) {
        if ('settings_page_simple-ads-txt' !== $hook) {
            return;
        }

        wp_enqueue_style(
            $this->plugin_name,
            SIMPLE_ADS_TXT_PLUGIN_URL . 'admin/css/simple-ads-txt-admin.css',
            array(),
            $this->version
        );
    }

    public function enqueue_scripts($hook) {
        if ('settings_page_simple-ads-txt' !== $hook) {
            return;
        }

        wp_enqueue_script(
            $this->plugin_name,
            SIMPLE_ADS_TXT_PLUGIN_URL . 'admin/js/simple-ads-txt-admin.js',
            array('jquery'),
            $this->version,
            true
        );

        wp_localize_script($this->plugin_name, 'simpleAdsTxt', array(
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('simple_ads_txt_nonce'),
            'strings' => array(
                'saved' => __('ads.txt atualizado com sucesso!', 'simple-ads-txt'),
                'error' => __('Erro ao salvar ads.txt. Tente novamente.', 'simple-ads-txt')
            )
        ));
    }

    public function add_plugin_menu() {
        add_options_page(
            __('Simple ads.txt', 'simple-ads-txt'),
            __('Simple ads.txt', 'simple-ads-txt'),
            'manage_options',
            'simple-ads-txt',
            array($this, 'display_plugin_page')
        );
    }

    public function register_settings() {
        register_setting(
            'simple_ads_txt_options',
            'simple_ads_txt_options',
            array($this, 'validate_settings')
        );
    }

    public function validate_settings($input) {
        $output = array();
        
        // Sanitiza e valida o conteúdo do ads.txt
        if (isset($input['content'])) {
            $content = trim($input['content']);
            $lines = explode("\n", $content);
            $valid_lines = array();
            
            foreach ($lines as $line) {
                $line = trim($line);
                
                // Pula linhas vazias e comentários
                if (empty($line) || strpos($line, '#') === 0) {
                    $valid_lines[] = $line;
                    continue;
                }
                
                // Valida o formato: domain.com, publisher-id, relationship, certification-id
                $parts = array_map('trim', explode(',', $line));
                if (count($parts) >= 3) {
                    $valid_lines[] = implode(', ', $parts);
                }
            }
            
            $output['content'] = implode("\n", $valid_lines);
        }
        
        // Atualiza a data da última modificação
        $output['last_updated'] = current_time('mysql');
        
        // Modo de operação (dinâmico ou arquivo)
        $output['use_file'] = isset($input['use_file']) ? (bool) $input['use_file'] : false;
        
        // Limpa o cache
        delete_transient('simple_ads_txt_content');
        
        return $output;
    }

    public function display_plugin_page() {
        // Verifica permissões
        if (!current_user_can('manage_options')) {
            return;
        }

        $options = get_option('simple_ads_txt_options', array(
            'content' => '',
            'use_file' => false,
            'last_updated' => ''
        ));

        // Carrega o template da página de administração
        include SIMPLE_ADS_TXT_PLUGIN_DIR . 'admin/partials/simple-ads-txt-admin-display.php';
    }

    public function add_action_links($links, $file) {
        if (plugin_basename(SIMPLE_ADS_TXT_PLUGIN_DIR . 'simple-ads-txt.php') === $file) {
            $settings_link = sprintf(
                '<a href="%s">%s</a>',
                admin_url('options-general.php?page=simple-ads-txt'),
                __('Configurações', 'simple-ads-txt')
            );
            array_unshift($links, $settings_link);
        }
        return $links;
    }
}
