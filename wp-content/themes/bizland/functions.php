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
        $output .= "\n<ul>\n";
    }

    public function start_el(&$output, $item, $depth = 0, $args = null, $id = 0) {
        $item_classes = empty($item->classes) ? array() : (array) $item->classes;
        $has_children = in_array('menu-item-has-children', $item_classes, true);
        $is_active = in_array('current-menu-item', $item_classes, true) || in_array('current-menu-ancestor', $item_classes, true);

        $li_classes = array();
        if ($has_children) {
            $li_classes[] = 'dropdown';
        }
        if ($is_active) {
            $li_classes[] = 'active';
        }

        $output .= '<li' . (!empty($li_classes) ? ' class="' . esc_attr(implode(' ', $li_classes)) . '"' : '') . '>';

        $attributes = '';
        if (!empty($item->url)) {
            $attributes .= ' href="' . esc_url($item->url) . '"';
        }
        if (!empty($item->target)) {
            $attributes .= ' target="' . esc_attr($item->target) . '"';
        }
        if (!empty($item->xfn)) {
            $attributes .= ' rel="' . esc_attr($item->xfn) . '"';
        }
        if (!empty($item->attr_title)) {
            $attributes .= ' title="' . esc_attr($item->attr_title) . '"';
        }

        $title = esc_html(apply_filters('the_title', $item->title, $item->ID));

        $output .= '<a' . $attributes . '>';
        $output .= $has_children
            ? '<span>' . $title . '</span> <i class="bi bi-chevron-down toggle-dropdown"></i>'
            : $title;
        $output .= '</a>';
    }

    public function end_el(&$output, $item, $depth = 0, $args = null) {
        $output .= "</li>\n";
    }
}

function bizland_nav_fallback() {
    echo '<ul>
        <li><a href="#hero">Home</a></li>
        <li><a href="#about">About</a></li>
        <li><a href="#services">Services</a></li>
        <li><a href="#portfolio">Portfolio</a></li>
        <li><a href="#team">Team</a></li>
        <li><a href="#contact">Contact</a></li>
    </ul>';
}
