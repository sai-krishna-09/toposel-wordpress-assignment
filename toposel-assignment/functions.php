<?php
add_action('acf/init', function () {
    acf_add_options_page([
        'page_title' => 'Homepage Settings',
        'menu_title' => 'Homepage Settings',
        'menu_slug'  => 'homepage-settings',
        'redirect'   => false
    ]);
});
