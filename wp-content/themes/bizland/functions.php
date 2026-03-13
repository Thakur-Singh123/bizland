<?php

function bizland_assets(){

wp_enqueue_style('bootstrap', get_template_directory_uri().'/assets/vendor/bootstrap/css/bootstrap.min.css');

wp_enqueue_style('maincss', get_template_directory_uri().'/assets/css/main.css');

wp_enqueue_script('bootstrapjs', get_template_directory_uri().'/assets/vendor/bootstrap/js/bootstrap.bundle.min.js', array(), false, true);

}

add_action('wp_enqueue_scripts','bizland_assets');


function bizland_menu(){

register_nav_menus(array(
'main_menu' => 'Main Menu'
));

}

add_action('after_setup_theme','bizland_menu');


?>