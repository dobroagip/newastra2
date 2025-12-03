<?php
// Подключаем стили дочерней темы после родительской
add_action( 'wp_enqueue_scripts', 'kadence_child_bardahl_enqueue_styles', 20 );
function kadence_child_bardahl_enqueue_styles() {
    wp_enqueue_style( 'kadence-child-style', get_stylesheet_uri() );
}

// Подключаем Google Fonts (Manrope + Montserrat)
add_action( 'wp_enqueue_scripts', 'bardahl_load_google_fonts' );
function bardahl_load_google_fonts() {
    wp_enqueue_style( 'bardahl-fonts', 'https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;700;800&family=Montserrat:wght@700;800;900&display=swap', false );
}
// Отключаем ВЕСЬ хедер Kadence (все возможные хуки)
remove_all_actions('kadence_header');
remove_all_actions('kadence_do_header');
remove_all_actions('kadence_mobile_header');
add_filter('kadence_display_header', '__return_false');
add_filter('kadence_header_enabled', '__return_false');
add_filter('kadence_mobile_header_enabled', '__return_false');

// Вставляем только наш кастомный хедер
add_action('wp_body_open', 'bardahl_full_custom_header', 1);
function bardahl_full_custom_header() {
    get_template_part('parts/header-bardahl');
}

//   // Убиваем полностью wp_body_open() от Kadence — больше никаких // //
remove_action('wp_body_open', 'kadence_do_skip_to_content_link', 2);
remove_action('wp_body_open', 'kadence_do_mobile_header', 10);
remove_action('wp_body_open', 'kadence_do_header_mobile', 10);
//подключаем меню
function bardahl_register_menus() {
    register_nav_menus(array(
        'primary' => __('Главное меню', 'kadence-child-bardahl'),
    ));
}
add_action('init', 'bardahl_register_menus');
//mobильное меню
function bardahl_enqueue_scripts() {
    wp_enqueue_script(
        'bardahl-header-js',
        get_stylesheet_directory_uri() . '/js/bardahl-header.js',
        array(),
        '1.0.1',
        true
    );
}
add_action('wp_enqueue_scripts', 'bardahl_enqueue_scripts');