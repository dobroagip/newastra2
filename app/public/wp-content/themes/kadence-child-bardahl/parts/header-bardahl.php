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

            <!-- Переключатель языков Polylang -->
            <?php if (function_exists('pll_the_languages')) : ?>
                <div class="bardahl-header__lang">
                    <?php 
                    pll_the_languages([
                        'show_flags' => 0,
                        'show_names' => 1,
                        'display_names_as' => 'slug',
                        'hide_current' => 0,
                        'dropdown' => 0,
                    ]); 
                    ?>
                </div>
            <?php endif; ?>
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

            <!-- Социальные сети -->
            <div class="bardahl-header__social">
                <?php
                $facebook_url = get_theme_mod('bardahl_facebook_url');
                $youtube_url = get_theme_mod('bardahl_youtube_url');
                $telegram_url = get_theme_mod('bardahl_telegram_url');
                
                if ($facebook_url) : ?>
                    <a href="<?php echo esc_url($facebook_url); ?>" class="bardahl-social-icon" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="#1877F2">
                            <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                        </svg>
                    </a>
                <?php endif;
                
                if ($youtube_url) : ?>
                    <a href="<?php echo esc_url($youtube_url); ?>" class="bardahl-social-icon" target="_blank" rel="noopener noreferrer" aria-label="YouTube">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="#FF0000">
                            <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                        </svg>
                    </a>
                <?php endif;
                
                if ($telegram_url) : ?>
                    <a href="<?php echo esc_url($telegram_url); ?>" class="bardahl-social-icon" target="_blank" rel="noopener noreferrer" aria-label="Telegram">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="#0088cc">
                            <path d="M11.944 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0a12 12 0 0 0-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z"/>
                        </svg>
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
        
        <!-- Переключатель языков в мобильном меню -->
        <?php if (function_exists('pll_the_languages')) : ?>
            <div class="bardahl-mobile-menu__lang">
                <?php 
                pll_the_languages([
                    'show_flags' => 0,
                    'show_names' => 1,
                    'display_names_as' => 'slug',
                    'hide_current' => 0,
                    'dropdown' => 0,
                ]); 
                ?>
            </div>
        <?php endif; ?>
        
        <a href="tel:+380674862117" class="bardahl-mobile-menu__phone">
            +380 (67) 486-21-17
        </a>
        <a href="#consult-form" class="bardahl-mobile-menu__cta">
            Підібрати
        </a>
    </div>
</div>


