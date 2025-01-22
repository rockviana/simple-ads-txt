<?php

class Simple_Ads_Txt_Public {
    private $plugin_name;
    private $version;

    public function __construct() {
        $this->plugin_name = 'simple-ads-txt';
        $this->version = SIMPLE_ADS_TXT_VERSION;
    }

    public function add_rewrite_rules() {
        add_rewrite_rule('^ads\.txt$', 'index.php?simple_ads_txt=1', 'top');
        add_rewrite_tag('%simple_ads_txt%', '1');
    }

    public function handle_ads_txt_request() {
        if (!get_query_var('simple_ads_txt')) {
            return;
        }

        $options = get_option('simple_ads_txt_options');

        // Verifica se devemos usar o arquivo físico
        if (!empty($options['use_file'])) {
            $ads_txt_file = ABSPATH . 'ads.txt';
            if (file_exists($ads_txt_file)) {
                header('Content-Type: text/plain');
                readfile($ads_txt_file);
                exit;
            }
        }

        // Tenta obter do cache primeiro
        $content = get_transient('simple_ads_txt_content');
        
        if (false === $content) {
            $content = $this->get_ads_txt_content();
            // Cache por 1 hora
            set_transient('simple_ads_txt_content', $content, HOUR_IN_SECONDS);
        }

        // Serve o conteúdo
        header('Content-Type: text/plain');
        header('X-Robots-Tag: noindex, follow');
        
        // Cache headers
        $etag = md5($content);
        header('ETag: "' . $etag . '"');
        
        // Verifica se o navegador tem uma versão em cache válida
        if (isset($_SERVER['HTTP_IF_NONE_MATCH']) && trim($_SERVER['HTTP_IF_NONE_MATCH']) == '"' . $etag . '"') {
            header('HTTP/1.1 304 Not Modified');
            exit;
        }
        
        echo $content;
        exit;
    }

    private function get_ads_txt_content() {
        $options = get_option('simple_ads_txt_options');
        $content = !empty($options['content']) ? $options['content'] : '';
        
        // Aplica filtros para permitir que outros plugins modifiquem o conteúdo
        $content = apply_filters('simple_ads_txt_content', $content);
        
        // Garante que há uma nova linha no final do arquivo
        if (!empty($content)) {
            $content = rtrim($content) . "\n";
        }
        
        return $content;
    }

    public function flush_rewrite_rules() {
        $this->add_rewrite_rules();
        flush_rewrite_rules();
    }
}
