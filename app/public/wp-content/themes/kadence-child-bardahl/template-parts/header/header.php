<?php
/**
 * Переопределённый хедер — полностью наш, Kadence больше ничего не рендерит
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

namespace Kadence;

// Подключаем только стили хедера (чтобы не сломать остальные стили Kadence)
kadence()->print_styles( 'kadence-header' );
?>

<header id="masthead" class="site-header bardahl-custom-header" role="banner">
    <div class="bardahl-header__wrapper">
        
        <?php
        // Здесь наш полностью кастомный хедер
        get_template_part('parts/header-bardahl');
        ?>
        
    </div>
    
    <!-- Мобильный хедер тоже наш (если нужно отдельно) -->
    <?php // get_template_part('parts/header-mobile'); // раскомментируй, если сделаешь отдельно ?>
</header>