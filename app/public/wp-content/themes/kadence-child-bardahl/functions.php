<?php
/**
 * Kadence Child Theme – Bardahl Украина
 * Полностью рабочая версия 2025 года
 * Убирает kadence-global-inline-css на главной + все стили темы
 */

defined('ABSPATH') || exit;

// ==================================================================
// 1. Подключаем стили дочерней темы ПОСЛЕ ВСЕГО и с обходом кэша
// ==================================================================
add_action('wp_enqueue_scripts', 'bardahl_child_styles_final', PHP_INT_MAX);
function bardahl_child_styles_final() {
    wp_enqueue_style(
        'bardahl-child-style',
        get_stylesheet_uri(),
        array(),
        filemtime(get_stylesheet_directory() . '/style.css') // всегда свежая версия
    );
}

// ==================================================================
// 2. Подключаем Google Fonts (Manrope + Montserrat)
// ==================================================================
add_action('wp_enqueue_scripts', 'bardahl_load_google_fonts');
function bardahl_load_google_fonts() {
    wp_enqueue_style(
        'bardahl-fonts',
        'https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;700;800&family=Montserrat:wght@700;800;900&display=swap',
        array(),
        null
    );
}

// ==================================================================
// 3. УБИВАЕМ ВСЕ стили Kadence ТОЛЬКО на главной странице
// ==================================================================
add_action('wp_enqueue_scripts', 'bardahl_kill_kadence_on_home', 999999);
function bardahl_kill_kadence_on_home() {
    if (!is_front_page()) return;

    // Убираем файлы стилей
    wp_dequeue_style('kadence-global-css');
    wp_dequeue_style('kadence-global-inline-css');
    wp_dequeue_style('kadence-style');
    wp_dequeue_style('kadence-header');
    wp_dequeue_style('kadence-footer');
    wp_dequeue_style('kadence-components');
    wp_dequeue_style('kadence-woocommerce');
}

// Убираем печать глобальных стилей Kadence
add_action('wp_head', function() {
    if (is_front_page()) {
        remove_all_actions('wp_head', 11);   // kadence_print_global_styles
        remove_all_actions('wp_footer', 11);
    }
}, 1);

// ==================================================================
// 4. ФИЗИЧЕСКОЕ удаление <style id="kadence-global-inline-css"> из HTML
// ==================================================================
add_action('wp_head', 'bardahl_buffer_start', 1);
function bardahl_buffer_start() {
    if (is_front_page()) {
        ob_start('bardahl_remove_kadence_inline_styles');
    }
}

add_action('wp_footer', 'bardahl_buffer_end', PHP_INT_MAX);
function bardahl_buffer_end() {
    if (is_front_page() && ob_get_level()) {
        ob_end_flush();
    }
}

function bardahl_remove_kadence_inline_styles($buffer) {
    $patterns = array(
        '/<style id="kadence-global-inline-css"[^>]*>.*?<\/style>/is',
        '/<style id="kadence-global-css"[^>]*>.*?<\/style>/is',
        '/<style id="kadence-header-inline-css"[^>]*>.*?<\/style>/is',
        '/<style id="kadence-footer-inline-css"[^>]*>.*?<\/style>/is'
    );
    return preg_replace($patterns, '', $buffer);
}

// ==================================================================
// 5. Отключаем стандартный хедер Kadence + подключаем свой
// ==================================================================
remove_all_actions('kadence_header');
remove_all_actions('kadence_do_header');
remove_all_actions('kadence_mobile_header');
add_filter('kadence_display_header', '__return_false');
add_filter('kadence_header_enabled', '__return_false');
add_filter('kadence_mobile_header_enabled', '__return_false');

add_action('wp_body_open', 'bardahl_full_custom_header', 1);
function bardahl_full_custom_header() {
    get_template_part('parts/header-bardahl');
}

// Убираем лишние элементы Kadence из wp_body_open
remove_action('wp_body_open', 'kadence_do_skip_to_content_link', 2);
remove_action('wp_body_open', 'kadence_do_mobile_header', 10);
remove_action('wp_body_open', 'kadence_do_header_mobile', 10);

// ==================================================================
// 6. Регистрация меню + скрипт мобильного хедера
// ==================================================================
add_action('init', 'bardahl_register_menus');
function bardahl_register_menus() {
    register_nav_menus(array(
        'primary' => __('Главное меню', 'kadence-child-bardahl'),
    ));
}

add_action('wp_enqueue_scripts', 'bardahl_enqueue_scripts');
function bardahl_enqueue_scripts() {
    wp_enqueue_script(
        'bardahl-header-js',
        get_stylesheet_directory_uri() . '/js/bardahl-header.js',
        array(),
        '1.0.1',
        true
    );
}

// ==================================================================
// 7. Социальные сети в Кастомайзере
// ==================================================================
add_action('customize_register', 'bardahl_social_customizer');
function bardahl_social_customizer($wp_customize) {
    $wp_customize->add_section('bardahl_social_links', array(
        'title'    => __('Социальные сети', 'kadence-child-bardahl'),
        'priority' => 30,
    ));

    $socials = array('facebook', 'youtube', 'telegram');
    foreach ($socials as $social) {
        $wp_customize->add_setting("bardahl_{$social}_url", array(
            'default'           => '',
            'sanitize_callback' => 'esc_url_raw',
        ));
        $wp_customize->add_control("bardahl_{$social}_url", array(
            'label'   => __('URL ', 'kadence-child-bardahl') . ucfirst($social),
            'section' => 'bardahl_social_links',
            'type'    => 'url',
        ));
    }
}

// ==================================================================
// 8. Шорткод: Найпопулярніші продукти Bardahl
// ==================================================================
add_shortcode('bardahl_popular_products', 'bardahl_popular_products_shortcode');
function bardahl_popular_products_shortcode($atts) {
    $atts = shortcode_atts(array(
        'limit'   => 4,
        'columns' => 4,
        'title'   => 'Найпопулярніші продукти Bardahl'
    ), $atts, 'bardahl_popular_products');

    $query = new WP_Query(array(
        'post_type'      => 'product',
        'posts_per_page' => $atts['limit'],
        'meta_key'       => 'total_sales',
        'orderby'        => 'meta_value_num',
        'order'          => 'DESC',
        'no_found_rows'  => true,
    ));

    if (!$query->have_posts()) {
        return '<p class="text-center fw-bold">Товари тимчасово відсутні</p>';
    }

    ob_start(); ?>

    <section class="bardahl-popular-products py-6">
        <div class="container">
            <h2 class="section-title text-center mb-5"><?php echo esc_html($atts['title']); ?></h2>

            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-<?php echo (int)$atts['columns']; ?> g-4">
                <?php while ($query->have_posts()) : $query->the_post(); global $product; ?>
                    <div class="col">
                        <div class="bardahl-product-card h-100 d-flex flex-column text-center bg-white rounded-4 shadow-sm p-4">
                            <a href="<?php the_permalink(); ?>" class="product-image mb-4">
                                <?php if (has_post_thumbnail()) :
                                    the_post_thumbnail('medium', ['class' => 'img-fluid rounded']);
                                else : ?>
                                    <img src="<?php echo wc_placeholder_img_src('medium'); ?>" alt="Placeholder" class="img-fluid rounded">
                                <?php endif; ?>
                            </a>

                            <h3 class="product-title fs-6 fw-bold mb-3">
                                <a href="<?php the_permalink(); ?>" class="text-dark text-decoration-none"><?php the_title(); ?></a>
                            </h3>

                            <div class="product-price fw-bold text-primary mb-4 fs-5">
                                <?php echo $product->get_price_html(); ?>
                            </div>

                            <div class="mt-auto">
                                <?php echo apply_filters('woocommerce_loop_add_to_cart_link',
                                    sprintf('<a href="%s" data-quantity="1" data-product_id="%s" class="button add_to_cart_button alt w-100">%s</a>',
                                        esc_url($product->add_to_cart_url()),
                                        esc_attr($product->get_id()),
                                        esc_html($product->add_to_cart_text())
                                    ),
                                    $product);
                                ?>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    </section>

    <?php
    wp_reset_postdata();
    return ob_get_clean();
}