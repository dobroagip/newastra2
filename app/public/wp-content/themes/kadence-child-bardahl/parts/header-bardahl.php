<?php defined('ABSPATH') || exit; ?>
<header class="bardahl-header">
    <div class="bardahl-header__container">
        
        <!-- Верхний ряд: Логотип + Меню -->
        <div class="bardahl-header__top">
            <!-- Логотип -->
            <div class="bardahl-header__logo">
                <?php 
                if (has_custom_logo()) {
                    the_custom_logo();
                } else {
                    echo '<a href="' . esc_url(home_url('/')) . '">';
                    echo '<img src="' . get_stylesheet_directory_uri() . '/images/logo-yellow.png" alt="Bardahl">';
                    echo '</a>';
                }
                ?>
            </div>

            <!-- Меню (десктоп) -->
            <nav class="bardahl-header__nav">
                <?php
                wp_nav_menu([
                    'theme_location' => 'primary',
                    'container'      => false,
                    'menu_class'     => 'bardahl-menu',
                    'depth'          => 2,
                    'fallback_cb'    => false,
                ]);
                ?>
            </nav>
        </div>

        <!-- Нижний ряд: Телефон + Иконки + Кнопка -->
        <div class="bardahl-header__bottom">
            <!-- Телефон -->
            <div class="bardahl-header__phone-wrapper">
                <a href="tel:+380674862117" class="bardahl-header__phone">
                    +380 (67) 486-21-17
                </a>
            </div>

            <!-- Иконки: Избранное + Корзина -->
            <div class="bardahl-header__icons">
                <?php if (class_exists('WooCommerce')) : ?>
                    
                    <?php if (class_exists('YITH_WCWL')) : ?>
                        <a href="<?php echo esc_url(YITH_WCWL()->get_wishlist_url()); ?>" class="bardahl-icon">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                            </svg>
                            <?php 
                            $wishlist_count = yith_wcwl_count_all_products();
                            if ($wishlist_count > 0) : ?>
                                <span class="count"><?php echo $wishlist_count; ?></span>
                            <?php endif; ?>
                        </a>
                    <?php endif; ?>

                    <a href="<?php echo esc_url(wc_get_cart_url()); ?>" class="bardahl-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/>
                            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
                        </svg>
                        <?php if (WC()->cart->get_cart_contents_count() > 0) : ?>
                            <span class="count"><?php echo WC()->cart->get_cart_contents_count(); ?></span>
                        <?php endif; ?>
                    </a>
                    
                <?php endif; ?>
            </div>

            <!-- Кнопка Підібрати -->
            <a href="#consult-form" class="bardahl-header__cta">
                Підібрати
            </a>

            <!-- Гамбургер для мобильных -->
            <button class="bardahl-header__toggle" id="bardahl-mobile-toggle" aria-label="Меню">
                <span></span><span></span><span></span>
            </button>
        </div>
        
    </div>
</header>

<!-- Мобильное меню -->
<div class="bardahl-mobile-menu" id="bardahl-mobile-menu">
    <div class="bardahl-mobile-menu__inner">
        <ul class="bardahl-mobile-menu__list">
            <?php
            if (has_nav_menu('primary')) {
                wp_nav_menu([
                    'theme_location' => 'primary',
                    'container'      => false,
                    'items_wrap'     => '%3$s',
                    'depth'          => 1,
                ]);
            }
            ?>
        </ul>
        <a href="tel:+380674862117" class="bardahl-mobile-menu__phone">
            +380 (67) 486-21-17
        </a>
        <a href="#consult-form" class="bardahl-mobile-menu__cta">
            Підібрати
        </a>
    </div>
</div>


