<?php

class Simple_Ads_Txt_Loader {
    protected $actions;
    protected $filters;
    protected $admin;
    protected $public;

    public function __construct() {
        $this->actions = array();
        $this->filters = array();
        $this->load_dependencies();
        $this->define_admin_hooks();
        $this->define_public_hooks();
    }

    private function load_dependencies() {
        // Admin
        require_once SIMPLE_ADS_TXT_PLUGIN_DIR . 'admin/class-simple-ads-txt-admin.php';
        // Public
        require_once SIMPLE_ADS_TXT_PLUGIN_DIR . 'public/class-simple-ads-txt-public.php';
    }

    private function define_admin_hooks() {
        $this->admin = new Simple_Ads_Txt_Admin();
        
        // Adiciona menu no painel administrativo
        $this->add_action('admin_menu', $this->admin, 'add_plugin_menu');
        
        // Registra configurações
        $this->add_action('admin_init', $this->admin, 'register_settings');
        
        // Adiciona links de ação no painel de plugins
        $this->add_filter('plugin_action_links', $this->admin, 'add_action_links', 10, 2);
        
        // Carrega assets do admin
        $this->add_action('admin_enqueue_scripts', $this->admin, 'enqueue_styles');
        $this->add_action('admin_enqueue_scripts', $this->admin, 'enqueue_scripts');
    }

    private function define_public_hooks() {
        $this->public = new Simple_Ads_Txt_Public();
        
        // Intercepta requisições para ads.txt
        $this->add_action('init', $this->public, 'handle_ads_txt_request');
        
        // Adiciona rewrite rules
        $this->add_action('init', $this->public, 'add_rewrite_rules');
    }

    public function add_action($hook, $component, $callback, $priority = 10, $accepted_args = 1) {
        $this->actions = $this->add($this->actions, $hook, $component, $callback, $priority, $accepted_args);
    }

    public function add_filter($hook, $component, $callback, $priority = 10, $accepted_args = 1) {
        $this->filters = $this->add($this->filters, $hook, $component, $callback, $priority, $accepted_args);
    }

    private function add($hooks, $hook, $component, $callback, $priority, $accepted_args) {
        $hooks[] = array(
            'hook'          => $hook,
            'component'     => $component,
            'callback'      => $callback,
            'priority'      => $priority,
            'accepted_args' => $accepted_args
        );

        return $hooks;
    }

    public function run() {
        foreach ($this->filters as $hook) {
            add_filter(
                $hook['hook'],
                array($hook['component'], $hook['callback']),
                $hook['priority'],
                $hook['accepted_args']
            );
        }

        foreach ($this->actions as $hook) {
            add_action(
                $hook['hook'],
                array($hook['component'], $hook['callback']),
                $hook['priority'],
                $hook['accepted_args']
            );
        }
    }
}
