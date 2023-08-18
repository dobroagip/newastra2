<?php
/**
 * version 1.0.2
 * Plugin Name: customize theme and shipping
 * Description: customs delivery, custom themes
*Author: Serg Bard
 */

/**Изменение надписи "Главная"  в хлебных крошках*/
add_filter( 'woocommerce_breadcrumb_defaults', 'axio_change_breadcrumb_home_text' );
function axio_change_breadcrumb_home_text( $defaults ) {
   // Change the breadcrumb home text from 'Home' to 'Магазин'
   $defaults['home'] = 'Каталог';
   return $defaults;
}
add_filter( 'woocommerce_breadcrumb_home_url', 'woo_custom_breadrumb_home_url' );
function woo_custom_breadrumb_home_url() {
   return 'http://newastra.local/store/';
  
}

// Страница настроек темы
function true_customizer_init( $wp_customize ) {

    $true_transport = 'postMessage';
    // Добавляем собственную секцию настроек
$wp_customize->add_section(
    'true_display_options',
    array(
    'title' => 'Отображение',
    'priority' => 400,
    'description' => 'Настройте внешний вид вашего сайта'
    )
    );
    
    // Цвета ссылок
    $wp_customize->add_setting(
    'true_link_color', // id
    array(
    'default' => '#000000',
    'transport' => $true_transport
    )
    );
    $wp_customize->add_control(
        new WP_Customize_Color_Control(
        $wp_customize,
        'true_link_color',
        array(
        'label' => 'Цвет ссылок',
        'section' => 'true_display_options',
        'settings' => 'true_link_color'
        )
        )
        );
        // Отображение шапки
$wp_customize->add_setting(
    'true_display_header',
    array(
    'default' => 'true',
    'transport' => $true_transport
    )
    );
    $wp_customize->add_control(
    'true_display_header',
    array(
    'section' => 'true_display_options',
    'label' => 'Показывать шапку сайта',
    'type' => 'checkbox'
    )
    );
    // Текст копирайта в футере
                $wp_customize->add_setting(
    'true_footer_copyright_text',
    array(
    'default' => 'Все права защищены',
    'transport' => $true_transport
    )
    );
    $wp_customize->add_control(
    'true_footer_copyright_text',
    array(
    'section' => 'true_display_options',
    'label' => 'Копирайт',
    'type' => 'text'
    )
    );
    // Телефон
$wp_customize->add_setting(
    'true_phone',
    array(
    'default' => '8 800 2000 600',
    'transport' => $true_transport
    )
    );
    $wp_customize->add_control(
    'true_phone',
    array(
    'section' => 'true_display_options',
    'label' => 'Телефон',
    'type' => 'text'
    )
    );
    
    // E-mail
$wp_customize->add_setting(
    'true_email',
    array(
    'default' => 'info@mail.ru',
    'transport' => $true_transport
    )
    );
    $wp_customize->add_control(
    'true_email',
    array(
    'section' => 'true_display_options',
    'label' => 'E-mail',
    'type' => 'text'
    )
    );
}    
add_action( 'customize_register', 'true_customizer_init' );

// CSS для хука wp_head()

function true_customizer_css() {

echo '<style>';

// Сначала стили для body
echo '.bg {';
	if ( $background_image_url = get_theme_mod( 'true_background_image' )) {
    		echo 'background-image: url( ' . $background_image_url . ' );';
	}
echo '}';


echo 'a { color: ' . get_theme_mod( 'true_link_color' ) . '; }';
if( false === get_theme_mod( 'true_display_header' ) ) {
echo '#header { display: none; }';
}

echo '</style>';
}

add_action( 'wp_head', 'true_customizer_css' );

// Функция обработки текстовых значений, перед их сохранением в базу

function true_sanitize_copyright( $value ) {
return strip_tags( stripslashes( $value ) );
}
// Подключение скриптов theme-customizer.js (для просмотра online)
function true_customizer_live() {
    wp_enqueue_script(
    'true-theme-customizer',
    get_stylesheet_directory_uri() . '/js/theme-customizer.js', // URL
    array( 'jquery', 'customize-preview' ),
    null,
    true
    );
    }
    add_action( 'customize_preview_init', 'true_customizer_live' );

    /**add menu*/
    function my_custom_menu() {
        register_nav_menus(
            array(
                'my-custom-menu' => _( 'My Custom Menu' ),
                'my-custom-menu-2' =>_('My Second Custom Menu')
            )
        );
    }
    add_action( 'init', 'my_custom_menu' );

    /**Текст copyright */
    add_action(
        'customize_register',
        function($customizer) { // $customizer — объект класса WP_Customize_Manager
    
            // Добавляем секцию «Настройки copyright»
            $customizer->add_section(
                'section_copyright', // идентификатор секции
                [
                    'title'    => 'Настройки copyright', // название секции
                    'priority' => 200, // порядок сортировки
                ]
            );
    
            // Добавляем настройку «Текст или цвет»
            $customizer->add_setting(
                'setting_copyright_choice', // идентифкатор настройки
                [
                    'default' => 'text', // значение по умолчанию
                    'type'    => 'theme_mod', // настройка только для темы
                ]
            );
            $customizer->add_control(
                'control_copyright_choice', // идентификатор элемента управления
                [
                    'label'    => 'Текст или цвет', // label элемента формы
                    'section'  => 'section_copyright', // идентификатор секции
                    'settings' => 'setting_copyright_choice', // идентификатор настройки
                    'type'     => 'radio', // тип элемента формы
                    'choices'  => [
                        'text'  => 'Текст copyright',
                        'color' => 'Цвет copyright',
                    ],
                    'priority' => 10, // порядок сортировки
                ]
            );
        }
    );

    add_action(
        'customize_register',
        function($customizer) { // $customizer — объект класса WP_Customize_Manager
    
            /*..........*/
    
            // Добавляем настройку «Текст copyright»
            $customizer->add_setting(
                'setting_copyright_text', // идентифкатор настройки
                [
                    'default' => '© Copyright. All rights reserved', // значение по умолчанию
                    'type'    => 'theme_mod', // настройка только для темы
                ]
            );
            $customizer->add_control(
                'control_copyright_text', // идентификатор элемента управления
                [
                    // label элемента формы
                    'label'           => 'Текст copyright',
                    // описание элемента формы
                    'description'     => 'Добавьте сюда текст copyright',
                    // идентификатор секции
                    'section'         => 'section_copyright',
                    // идентификатор настройки
                    'settings'        => 'setting_copyright_text',
                    // когда показывать этот элемент управления
                    'active_callback' => function ($control) {
                        $value = $control->manager->get_setting('setting_copyright_choice')->value();
                        if ($value == 'text') {
                            return true;
                        }
                        return false;
                    },
                    // порядок сортировки
                    'priority'        => 20,
                ]
            );
        }
    );

    add_action(
        'customize_register',
        function($customizer) { // $customizer — объект класса WP_Customize_Manager
    
            /*..........*/
    
            // Добавляем настройку «Цвет copyright»
            $customizer->add_setting(
                'setting_copyright_color',
                array(
                    'default' => '#000000', // значение по умолчанию
                    'type'    => 'theme_mod', // настройка только для темы
                )
            );
            $customizer->add_control(
                new WP_Customize_Color_Control(
                    $customizer,
                    'control_copyright_color', // идентификатор элемента управления
                    [
                        // label элемента формы
                        'label'           => 'Цвет copyright',
                        // описание элемента формы
                        'description'     => 'Подберите цвет для copyright',
                        // идентифиткатор секции
                        'section'         => 'section_copyright',
                        // идентифкатор настройки
                        'settings'        => 'setting_copyright_color',
                        // когда показывать этот элемент управления
                        'active_callback' => function ($control) {
                            $value = $control->manager->get_setting('setting_copyright_choice')->value();
                            if ($value == 'color') {
                                return true;
                            }
                            return false;
                        },
                        // порядок сортировки
                        'priority'        => 30,
                    ]
                )
            );
        }
    );

    /**Закажите ещё на … для бесплатной доставки */
add_action('woocommerce_before_cart', 'sb_free_shipping_notice');

function sb_free_shipping_notice()
{

	$min_amount = 4000; // укажите здесь минимальную сумму для бесплатной доставки

	$current = WC()->cart->get_subtotal();

	if ($current < $min_amount) { // если в корзине меньше, чем надо

		wc_print_notice(
			sprintf(
				'<a href="%s" class="button wc-forward">%s</a> %s',
				get_permalink(wc_get_page_id('shop')),
				'Переглянути інші товари',
				'При замовленні ще на ' . wc_price($min_amount - $current) . '  доставимо  безкоштовно!'
			),
			'notice'
		);
	}
}

/** Скрываем способы доставки, если доступна бесплатная доставка
 */
add_filter('woocommerce_package_rates', 'sb_remove_all_shippings', 10, 2);

function sb_remove_all_shippings($rates, $package)
{

	$new_rates = array();

	// 	// в цикле чекаем, если среди доставок есть бесплатная
	foreach ($rates as $rate_id => $rate) {
		if ('free_shipping' === $rate->method_id) {
			$new_rates[$rate_id] = $rate;
			break; // бесплатную доставку нашли, выходим из цикла
		}
	}

	return !empty($new_rates) ? $new_rates : $rates;
}
/**
 * @snippet       Вспомогательная функция для вывода сообщения
 * @param  string $desc Входящий параметр
 */
function art_shipping_method_notice( $desc = '' ) {

	if ( empty( $desc ) ) {
		return;
	}
	?>
	<style>
		
	</style>
	<div class="order-notice">
		<?php echo $desc; ?>
	</div>
	<?php

}

add_action( 'woocommerce_after_shipping_rate', 'art_action_after_shipping_rate', 20, 2 );

/**
 * @snippet       Функция вывода сообщения для выбранного метода доставки
 * @testedwith    WooCommerce 3.9
 *
 * @param  object $method объект метода доставки
 * @param  int    $index  счетчик
 *
 */
function art_action_after_shipping_rate( $method, $index ) {

	// Переменная для сообщения
	$notice = '';

	// Если корзина, то ничего не выводим
	// if ( is_cart() ) {
	// 	return;
	// }
	
	// Получаем выбранный метод
	$chosen_methods = WC()->session->get( 'chosen_shipping_methods' );

	if ( 'shipping_nova_poshta_for_woocommerce' === $chosen_methods[0] && 'shipping_nova_poshta_for_woocommerce' === $method->id ) {
		// Сообщение для конкретного способа доставки
		$notice = 'Вартість: розраховується згідно з тарифом перевізника ';

		// Вывод сообщения.
		art_shipping_method_notice( $notice );

	}
	if ( 'free_shipping:1' === $chosen_methods[0] && 'free_shipping:1' === $method->id ) {
		$notice = '  Доставка  здійснюється за  наш рахунок ';
		art_shipping_method_notice( $notice );

	}

}
