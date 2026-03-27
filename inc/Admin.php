<?php

namespace Wolf\Core;

class Admin
{
    public function setup()
    {
        add_action('admin_menu', [$this, 'addAdminMenu']);
    }

    public function addAdminMenu()
    {
        add_menu_page(
            __('Wolfs', 'wolf'),
            __('Wolfs', 'wolf'),
            'manage_options',
            'wolf',
            [$this, 'renderPage'],
            'dashicons-admin-generic',
            70
        );
        
        do_action('wolf_admin_menu');
    }

    public function renderPage()
    {
        echo '<h1>Hello World</h1>';
    }
}