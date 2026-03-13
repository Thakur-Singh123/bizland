<?php

function bizland_assets() {
    wp_enqueue_style('bootstrap', get_template_directory_uri() . '/assets/vendor/bootstrap/css/bootstrap.min.css');
    wp_enqueue_style('maincss', get_template_directory_uri() . '/assets/css/main.css');

    wp_enqueue_script('bootstrapjs', get_template_directory_uri() . '/assets/vendor/bootstrap/js/bootstrap.bundle.min.js', array(), false, true);
}
add_action('wp_enqueue_scripts', 'bizland_assets');

function bizland_menu() {
    register_nav_menus(array(
        'main_menu' => __('Main Menu', 'bizland'),
    ));
}
add_action('after_setup_theme', 'bizland_menu');

class Bizland_Nav_Walker extends Walker_Nav_Menu {
    public function start_lvl(&$output, $depth = 0, $args = null) {
        $indent = str_repeat("\t", $depth);
        $output .= "\n$indent<ul>\n";
    }

    public function start_el(&$output, $item, $depth = 0, $args = null, $id = 0) {
        $indent = $depth ? str_repeat("\t", $depth) : '';

        $item_classes = empty($item->classes) ? array() : (array) $item->classes;
        $has_children = in_array('menu-item-has-children', $item_classes, true);

        $classes = array();
        if ($has_children) {
            $classes[] = 'dropdown';
        }

        if (in_array('current-menu-item', $item_classes, true) || in_array('current-menu-ancestor', $item_classes, true)) {
            $classes[] = 'active';
        }

        $class_names = !empty($classes) ? ' class="' . esc_attr(implode(' ', $classes)) . '"' : '';
        $output .= $indent . '<li' . $class_names . '>';

        $atts = array(
            'title'  => !empty($item->attr_title) ? $item->attr_title : '',
            'target' => !empty($item->target) ? $item->target : '',
            'rel'    => !empty($item->xfn) ? $item->xfn : '',
            'href'   => !empty($item->url) ? $item->url : '',
        );

        $attributes = '';
        foreach ($atts as $attr => $value) {
            if (!empty($value)) {
                $value = ('href' === $attr) ? esc_url($value) : esc_attr($value);
                $attributes .= ' ' . $attr . '="' . $value . '"';
            }
        }

        $title = esc_html(apply_filters('the_title', $item->title, $item->ID));

        $item_output = '<a' . $attributes . '>';
        if ($has_children) {
            $item_output .= '<span>' . $title . '</span> <i class="bi bi-chevron-down toggle-dropdown"></i>';
        } else {
            $item_output .= $title;
        }
        $item_output .= '</a>';

        $output .= $item_output;
    }

    public function end_el(&$output, $item, $depth = 0, $args = null) {
        $output .= "</li>\n";
    }
}

function bizland_nav_fallback() {
    echo '<ul>';
    echo '<li><a href="#hero">Home</a></li>';
    echo '<li><a href="#about">About</a></li>';
    echo '<li><a href="#services">Services</a></li>';
    echo '<li><a href="#portfolio">Portfolio</a></li>';
    echo '<li><a href="#team">Team</a></li>';
    echo '<li><a href="#contact">Contact</a></li>';
    echo '</ul>';
}
