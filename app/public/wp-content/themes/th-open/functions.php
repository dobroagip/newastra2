<?php

/**********************/

use function PHPSTORM_META\type;

// child style enqueue
/**********************/
function th_open_styles()
{
	$themeVersion = wp_get_theme()->get('Version');
	// Enqueue our style.css with our own version
	wp_enqueue_style('th-open-styles', get_template_directory_uri() . '/style.css', array(), $themeVersion);
	wp_add_inline_style('th-open-styles', th_open_custom_styles());
}
add_action('wp_enqueue_scripts', 'th_open_styles', 100);
define('TH_OPEN_LAYOUT_FOUR', get_theme_file_uri() . "/images/header-layout-4.png");


/**********************/
//customize setting
/**********************/

function th_open_setting($wp_customize)
{

	/******************/
	// theme color
	/******************/
	$wp_customize->add_setting('open_shop_theme_clr', array(
		'default'        => '#111485',
		'capability'     => 'edit_theme_options',
		'sanitize_callback' => 'open_shop_sanitize_color',
		'transport'         => 'postMessage',
	));
	$wp_customize->add_control(
		new WP_Customize_Color_Control($wp_customize, 'open_shop_theme_clr', array(
			'label'      => __('Theme Color', 'th-open'),
			'section'    => 'open-shop-gloabal-color',
			'settings'   => 'open_shop_theme_clr',
			'priority' => 1,
		))
	);
	// choose col layout
	if (class_exists('Open_Shop_WP_Customize_Control_Radio_Image')) {
		$wp_customize->add_setting(
			'open_shop_main_header_layout',
			array(
				'default'           => 'mhdrthree',
				'sanitize_callback' => 'open_shop_sanitize_radio',
			)
		);
		$wp_customize->add_control(
			new Open_Shop_WP_Customize_Control_Radio_Image(
				$wp_customize,
				'open_shop_main_header_layout',
				array(
					'label'    => esc_html__('Header Layout', 'th-open'),
					'section'  => 'open-shop-main-header',
					'choices'  => array(
						'mhdrthree' => array(
							'url' => TH_OPEN_LAYOUT_FOUR,
						),
						'mhdrdefault'   => array(
							'url' => OPEN_SHOP_MAIN_HEADER_LAYOUT_ONE,
						),
						'mhdrone'   => array(
							'url' => OPEN_SHOP_MAIN_HEADER_LAYOUT_TWO,
						),
						'mhdrtwo' => array(
							'url' => OPEN_SHOP_MAIN_HEADER_LAYOUT_THREE,
						),

					),
					'priority' => 1,
				)
			)
		);
	}

	//Main menu option
	$wp_customize->add_setting('open_shop_main_header_option', array(
		'default'        => 'none',
		'capability'     => 'edit_theme_options',
		'sanitize_callback' => 'open_shop_sanitize_select',
	));
	$wp_customize->add_control('open_shop_main_header_option', array(
		'settings' => 'open_shop_main_header_option',
		'label'    => __('Column 1', 'th-open'),
		'section'  => 'open-shop-main-header',
		'type'     => 'select',
		'choices'    => array(
			'none'       => __('None', 'th-open'),
			'callto'     => __('Call-To', 'th-open'),
			'button'     => __('Button', 'th-open'),
			'widget'     => __('Widget', 'th-open'),
		),
	));
}

add_action('customize_register', 'th_open_setting', 100);

/***************************/
//custom style
/***************************/
function th_open_custom_styles()
{
	$open_shop_theme_clr = esc_html(get_theme_mod('open_shop_theme_clr', '#111485'));
	$open_shop_color_scheme = esc_html(get_theme_mod('open_shop_color_scheme', 'opn-light'));

	$th_open_custom_style = "";

	$th_open_custom_style .= "a:hover, .open-shop-menu li a:hover, .open-shop-menu .current-menu-item a,.woocommerce .thunk-woo-product-list .price,.thunk-product-hover .th-button.add_to_cart_button, .woocommerce ul.products .thunk-product-hover .add_to_cart_button, .woocommerce .thunk-product-hover a.th-butto, .woocommerce ul.products li.product .product_type_variable, .woocommerce ul.products li.product a.button.product_type_grouped,.thunk-compare .compare-button a:hover, .thunk-product-hover .th-button.add_to_cart_button:hover, .woocommerce ul.products .thunk-product-hover .add_to_cart_button :hover, .woocommerce .thunk-product-hover a.th-button:hover,.thunk-product .yith-wcwl-wishlistexistsbrowse.show:before, .thunk-product .yith-wcwl-wishlistaddedbrowse.show:before,.woocommerce ul.products li.product.thunk-woo-product-list .price,.summary .yith-wcwl-add-to-wishlist.show .add_to_wishlist::before, .summary .yith-wcwl-add-to-wishlist .yith-wcwl-wishlistaddedbrowse.show a::before, .summary .yith-wcwl-add-to-wishlist .yith-wcwl-wishlistexistsbrowse.show a::before,.woocommerce .entry-summary a.compare.button.added:before,.header-icon a:hover,.thunk-related-links .nav-links a:hover,.woocommerce .thunk-list-view ul.products li.product.thunk-woo-product-list .price,.woocommerce .woocommerce-error .button, .woocommerce .woocommerce-info .button, .woocommerce .woocommerce-message .button,article.thunk-post-article .thunk-readmore.button,.thunk-wishlist a:hover, .thunk-compare a:hover,.woocommerce .thunk-product-hover a.th-button,.woocommerce ul.cart_list li .woocommerce-Price-amount, .woocommerce ul.product_list_widget li .woocommerce-Price-amount,.open-shop-load-more button, 
.summary .yith-wcwl-add-to-wishlist .yith-wcwl-wishlistaddedbrowse a::before,
 .summary .yith-wcwl-add-to-wishlist .yith-wcwl-wishlistexistsbrowse a::before,.thunk-hglt-icon,.thunk-product .yith-wcwl-wishlistexistsbrowse:before, .thunk-product .yith-wcwl-wishlistaddedbrowse:before,.woocommerce a.button.product_type_simple,.woosw-btn:hover:before,.woosw-added:before,.wooscp-btn:hover:before,.woocommerce #reviews #comments .star-rating span ,.woocommerce p.stars a,.woocommerce .woocommerce-product-rating .star-rating,.woocommerce .star-rating span::before, .woocommerce .entry-summary a.th-product-compare-btn.btn_type:before{color:{$open_shop_theme_clr};} header #thaps-search-button,header #thaps-search-button:hover,.nav-links .page-numbers.current, .nav-links .page-numbers:hover{background:{$open_shop_theme_clr};}";

	if ($open_shop_color_scheme == 'opn-dark') {
		$th_open_custom_style .= "body.open-shop-dark a:hover, body.open-shop-dark .open-shop-menu > li > a:hover, body.open-shop-dark .open-shop-menu li ul.sub-menu li a:hover,body.open-shop-dark .thunk-product-cat-list li a:hover,body.open-shop-dark .main-header a:hover, body.open-shop-dark #sidebar-primary .open-shop-widget-content a:hover,.open-shop-dark .thunk-woo-product-list .woocommerce-loop-product__title a:hover{color:{$open_shop_theme_clr}} body.open-shop-dark #searchform [type='submit']{background:{$open_shop_theme_clr};border-color:{$open_shop_theme_clr}}";
	}

	$th_open_custom_style .= ".toggle-cat-wrap,#search-button,.thunk-icon .cart-icon, .single_add_to_cart_button.button.alt, .woocommerce #respond input#submit.alt, .woocommerce a.button.alt, .woocommerce button.button.alt, .woocommerce input.button.alt, .woocommerce #respond input#submit, .woocommerce button.button, .woocommerce input.button,.thunk-woo-product-list .thunk-quickview a,.cat-list a:after,.tagcloud a:hover, .thunk-tags-wrapper a:hover,.btn-main-header,.woocommerce div.product form.cart .button, .thunk-icon .cart-icon .taiowc-cart-item{background:{$open_shop_theme_clr}}
  .open-cart p.buttons a:hover,
  .woocommerce #respond input#submit.alt:hover, .woocommerce a.button.alt:hover, .woocommerce button.button.alt:hover, .woocommerce input.button.alt:hover, .woocommerce #respond input#submit:hover, .woocommerce button.button:hover, .woocommerce input.button:hover,.thunk-slide .owl-nav button.owl-prev:hover, .thunk-slide .owl-nav button.owl-next:hover, .open-shop-slide-post .owl-nav button.owl-prev:hover, .open-shop-slide-post .owl-nav button.owl-next:hover,.thunk-list-grid-switcher a.selected, .thunk-list-grid-switcher a:hover,.woocommerce .woocommerce-error .button:hover, .woocommerce .woocommerce-info .button:hover, .woocommerce .woocommerce-message .button:hover,#searchform [type='submit']:hover,article.thunk-post-article .thunk-readmore.button:hover,.open-shop-load-more button:hover,.woocommerce nav.woocommerce-pagination ul li a:focus, .woocommerce nav.woocommerce-pagination ul li a:hover, .woocommerce nav.woocommerce-pagination ul li span.current{background-color:{$open_shop_theme_clr};} 
  .thunk-product-hover .th-button.add_to_cart_button, .woocommerce ul.products .thunk-product-hover .add_to_cart_button, .woocommerce .thunk-product-hover a.th-butto, .woocommerce ul.products li.product .product_type_variable, .woocommerce ul.products li.product a.button.product_type_grouped,.open-cart p.buttons a:hover,.thunk-slide .owl-nav button.owl-prev:hover, .thunk-slide .owl-nav button.owl-next:hover, .open-shop-slide-post .owl-nav button.owl-prev:hover, .open-shop-slide-post .owl-nav button.owl-next:hover,body .woocommerce-tabs .tabs li a::before,.thunk-list-grid-switcher a.selected, .thunk-list-grid-switcher a:hover,.woocommerce .woocommerce-error .button, .woocommerce .woocommerce-info .button, .woocommerce .woocommerce-message .button,#searchform [type='submit']:hover,article.thunk-post-article .thunk-readmore.button,.woocommerce .thunk-product-hover a.th-button,.open-shop-load-more button,.woocommerce a.button.product_type_simple{border-color:{$open_shop_theme_clr}} .loader {
    border-right: 4px solid {$open_shop_theme_clr};
    border-bottom: 4px solid {$open_shop_theme_clr};
    border-left: 4px solid {$open_shop_theme_clr};}";

	//ribbon  
	$th_open_custom_style .= ".openshop-site section.thunk-ribbon-section .content-wrap:before {
    content:'';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background:{$open_shop_theme_clr};}";

	return $th_open_custom_style;
}
function th_open_customizer_script_registers()
{
	wp_enqueue_script('th_open_custom_customizer_script', get_theme_file_uri() . '/customizer/js/customizer.js', array("jquery"), '', true);
}
add_action('customize_controls_enqueue_scripts', 'th_open_customizer_script_registers', 100);



//* Used when the widget is displayed as a dropdown
add_filter('woocommerce_product_categories_widget_dropdown_args', 'sb_exclude_wc_widget_categories');
//* Used when the widget is displayed as a list
add_filter('woocommerce_product_categories_widget_args', 'sb_exclude_wc_widget_categories');
function sb_exclude_wc_widget_categories($cat_args)
{
	$term = get_term_by('slug', 'uncategorized', 'product_cat');

	if ($term) {
		$cat_args['exclude'] = array($term->term_id); // category to exclude
		// remove category ID from include list if an include list exists
		if (isset($cat_args['include'])) {
			$includes = wp_parse_id_list($cat_args['include']);
			$key = array_search($term->term_id, $includes);
			if (isset($includes[$key])) {
				unset($includes[$key]); // unset the category from include list
			}
			$cat_args['include'] = implode(', ', $includes);
		}
		return $cat_args;
	}
}
//*  tech SEO*/
remove_action('wp_head', 'wp_resource_hints', 2);
remove_action('wp_head', 'wp_generator');
remove_action('wp_head', 'wlwmanifest_link');
remove_action('wp_head', 'rsd_link');

//*delete fields from checkpot*/
add_filter('woocommerce_checkout_fields', 'remove_checkout_fields');
function remove_checkout_fields($fields)
{
	// unset($fields['billing']['billing_company']);
	unset($fields['billing']['billing_country']);
	unset($fields['billing']['billing_address_1']);
	unset($fields['billing']['billing_address_2']);
	unset($fields['billing']['billing_city']);
	unset($fields['billing']['billing_postcode']);
	unset($fields['billing']['billing_state']);
	unset($fields['shipping']['shipping_country']);
	unset($fields['shipping']['shipping_address_1']);
	unset($fields['shipping']['shipping_postcode']);
	unset($fields['shipping']['shipping_first_name']);
	unset($fields['shipping']['shipping_last_name']);
	unset($fields['shipping']['shipping_state']);
	unset($fields['shipping']['shipping_city']);

	return $fields;
}

add_filter('woocommerce_checkout_fields', 'wc_email_field_optional');
function wc_email_field_optional($fields)
{
	$fields['billing']['billing_email']['required'] = false;
	return $fields;
}

// add_filter( 'woocommerce_default_address_fields', 'sb_reorder_checkout_fields' );

// function sb_reorder_checkout_fields( $fields ) {

// default priorities:
// 'first_name' - 10
// 'last_name' - 20
// 'company' - 30
// 'country' - 40
// 'address_1' - 50
// 'address_2' - 60
// 'city' - 70
// 'state' - 80
// 'postcode' - 90
// 'phone' - 100
// 'email' -110

// e.g. move 'company' above 'first_name':
// just assign priority less than 10
//   $fields['company']['priority'] = 130;
//   $fields['EDRPOU']['priority'] = 140;

//   return $fields;

add_filter('woocommerce_checkout_fields', 'sb_add_company_and__EDRPOU_fields');

function sb_add_company_and__EDRPOU_fields($fields)
{

	// Add New Fields

	$fields['billing']['billing_company1'] = array(
		'label'     => 'Компанія',
		'placeholder'   => 'Компанія',
		'priority' => 155,
		'required'  => false,
		'autocomplete' => " organization",
		'clear'     => true
	);

	$fields['billing']['billing_EDRPOU'] = array(
		'label'     => 'ЄДРПОУ',
		'placeholder'   => 'ЄДРПОУ',
		'priority' => 150,
		'required'  => false,
		'clear'     => true
	);
	return $fields;

	add_filter('woocommerce_order_formatted_billing_address', 'sb_default_billing_address_fields', 10, 2);

	function sb_default_billing_address_fields($fields, $order)
	{
		$fields['billing_company1'] = get_post_meta($order->get_id(), 'Компанія', true);
		$fields['billing_EDRPOU'] = get_post_meta($order->get_id(), 'ЄДРПОУ', true);

		return $fields;
	}
}


// удалить текст «Отображение 1-21 из 26»

remove_action('woocommerce_before_shop_loop', 'woocommerce_result_count', 20);


/** Меняем ярлык "Распродажа" на процент скидки
 */
add_filter('woocommerce_sale_flash', 'add_percentage_to_sale_badge', 20, 3);
function add_percentage_to_sale_badge($html, $post, $product)
{
	if ($product->is_type('variable')) {
		$percentages = array();

		// Get all variation prices
		$prices = $product->get_variation_prices();

		// Loop through variation prices
		foreach ($prices['price'] as $key => $price) {
			// Only on sale variations
			if ($prices['regular_price'][$key] !== $price) {
				// Calculate and set in the array the percentage for each variation on sale
				$percentages[] = round(100 - ($prices['sale_price'][$key] / $prices['regular_price'][$key] * 100));
			}
		}
		$percentage = max($percentages) . '%';
	} else {
		$regular_price = (float) $product->get_regular_price();
		$sale_price    = (float) $product->get_sale_price();

		$percentage    = round(100 - ($sale_price / $regular_price * 100)) . '%';
	}
	return '<span class="onsale">' . esc_html__('Акція', 'woocommerce') . ' ' . $percentage . '</span>';
}
/*
 * Remove site name from title
 */
add_filter( 'document_title_parts', 'cody_remove_title' );
function cody_remove_title( $title ){
	// вы можете задать свои условия, где выводить, а где оставить название
	if ( !is_home() ) {
		$title['site'] = '';
	}
	return $title;
}


/**
 * Добавляем цену вариаций в выпадающий список
 */
add_filter('woocommerce_variation_option_name', 'true_price_in_variation_option_name', 10, 4);

function true_price_in_variation_option_name($option, $null, $attribute, $product)
{

	// помним, что атрибуты это термины
	// нам понадобится получить ярлык термина
	$term = get_term_by('name', $option, $attribute);
	// теперь ярлык доступкен в $term->slug

	global $wpdb;

	// для получения ID вариации воспользуюсь SQL-запросом
	$variation_id = $wpdb->get_var(
		$wpdb->prepare(
			"
			SELECT postmeta.post_id AS product_id
			FROM $wpdb->postmeta AS postmeta
			LEFT JOIN $wpdb->posts AS products ON ( products.ID = postmeta.post_id )
			WHERE postmeta.meta_key LIKE 'attribute_%'
			AND postmeta.meta_value = '%s'
			AND products.post_parent = %d
			",
			array(
				$term->slug,
				$product->get_id()
			)
		)
	);

	if ($variation_id) {
		// получаем объект вариации, он нам пригодится для получения цены
		$_product = new WC_Product_Variation($variation_id);
		return $option . ' (' . $_product->get_price() . get_woocommerce_currency_symbol() . ')';
	} else {
		return $option;
	}
}
// первая цена
add_action('template_redirect', 'true_hide_variations_price_1');

function true_hide_variations_price_1()
{
	// если не на странице товара
	if (!is_singular('product')) {
		return;
	}
	// чекаем, что вариативный
	$product = wc_get_product(get_queried_object_id());
	if ($product->is_type('variable')) {
		remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_price', 10);
	}
}
add_action('wp_head', 'true_hide_variations_price_2');

// вторая цена
function true_hide_variations_price_2()
{

	echo '<style>.woocommerce-variation-price{ display:none }</style>';
}


/**perenesti v shorcode */
/**шорткод для вывода недавно просмотренных пользователем товаров */
add_action('template_redirect', 'sb_recently_viewed_product_cookie', 20);

function sb_recently_viewed_product_cookie()
{

	if (!is_product()) {
		return;
	}

	if (empty($_COOKIE['woocommerce_recently_viewed_2'])) {
		$viewed_products = array();
	} else {
		$viewed_products = (array) explode('|', $_COOKIE['woocommerce_recently_viewed_2']);
	}

	// добавляем в массив текущий товар
	if (!in_array(get_the_ID(), $viewed_products)) {
		$viewed_products[] = get_the_ID();
	}

	if (sizeof($viewed_products) > 5) {
		array_shift($viewed_products); // выкидываем первый элемент
	}

	// устанавливаем в куки
	wc_setcookie('woocommerce_recently_viewed_2', join('|', $viewed_products));
}
add_shortcode('recently_viewed_products', 'sb_recently_viewed_products');

function sb_recently_viewed_products()
{

	if (empty($_COOKIE['woocommerce_recently_viewed_2'])) {
		$viewed_products = array();
	} else {
		$viewed_products = (array) explode('|', $_COOKIE['woocommerce_recently_viewed_2']);
	}

	if (empty($viewed_products)) {
		return;
	}

	$viewed_products = array_reverse(array_map('absint', $viewed_products));

	$title = '<h3>Нещодавно переглянуті товари</h3>';

	$product_ids = join(",", $viewed_products);

	return $title . do_shortcode("[products ids='$product_ids']");
}
//end shortcode/


/**short description */
add_action('woocommerce_after_shop_loop_item', 'sb_short_description', 7);

function sb_short_description()
{
	the_excerpt();
}

add_action('woocommerce_thankyou', 'sb_buy_more');

function sb_buy_more()
{
	echo '<h2>Можливо придбаєте щось ще?</h2>';
	echo do_shortcode('[products ids="4959,4883"]');
}

add_filter('get_the_archive_title_prefix', '__return_empty_string');

/**
 * @snippet       Вспомогательная функция для вывода сообщения
 * @param  string $desc Входящий параметр
 */
function art_shipping_method_notice($desc = '')
{

	if (empty($desc)) {
		return;
	}
?>
	<div class="order-notice">
		<?php echo $desc; ?>
	</div>
<?php

}

add_action('woocommerce_after_shipping_rate', 'art_action_after_shipping_rate', 20, 2);

/**
 * @snippet       Функция вывода сообщения для выбранного метода доставки
 **/
function art_action_after_shipping_rate($method, $index)
{

	// Переменная для сообщения
	$notice = '';

	// Если корзина, то ничего не выводим
	// if ( is_cart() ) {
	// 	return;
	// }

	// Получаем выбранный метод
	$chosen_methods = WC()->session->get('chosen_shipping_methods');

	if ('shipping_nova_poshta_for_woocommerce' === $chosen_methods[0] && 'shipping_nova_poshta_for_woocommerce' === $method->id) {
		// Сообщение для конкретного способа доставки
		$notice = 'Вартість доставки: розраховується згідно з тарифами перевізника ';

		// Вывод сообщения.
		art_shipping_method_notice($notice);
	}
	if ('free_shipping:1' === $chosen_methods[0] && 'free_shipping:1' === $method->id) {
		$notice = '  Доставка  здійснюється за  наш рахунок ';
		art_shipping_method_notice($notice);
	}
}
// icons to payment metods*/

add_filter('woocommerce_gateway_icon', 'art_gateway_icon', 10, 2);
function art_gateway_icon($icon_html, $gateway_id)
{

	switch ($gateway_id) {
		case 'bacs':
			$icon_html = '<svg version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" 
			viewBox="0 0 512 512" xml:space="preserve">
	   <polygon style="fill:#F2BF7E;" points="504.093,503.994 7.907,503.994 7.907,207.882 111.945,143.859 111.945,279.91 256,375.946 
		   400.055,279.91 400.055,159.865 432.067,159.865 504.093,207.882 "/>
	   <g>
		   <polygon style="fill:#E2804F;" points="432.067,159.967 400.427,159.967 400.427,279.91 504.28,207.934 	"/>
		   <polygon style="fill:#E2804F;" points="7.534,207.882 111.573,143.859 111.573,279.91 	"/>
	   </g>
	   <path style="fill:#D4E4AC;" d="M191.693,47.823c0-22.099-17.961-40.015-40.06-40.015s-40.06,17.915-40.06,40.015V279.91L256,375.946
		   l144.427-96.036V159.967H191.693V47.823z"/>
	   <path style="fill:#F2BF7E;" d="M151.633,8.161h288.436c22.099,0,40.477,17.561,40.477,39.661v112.145H191.693V47.823
		   c0-22.099-17.633-39.661-39.732-39.661"/>
	   <path d="M363.219,136.047c-10.019,4.51-18.71,6.014-30.57,6.014c-27.729,0-52.121-19.878-52.121-52.621
		   c0-34.079,24.724-63.649,62.481-63.649c29.402,0,50.448,20.214,50.448,48.28c0,24.388-13.696,39.757-31.738,39.757
		   c-7.855,0-13.533-4.009-14.369-12.86h-0.332c-5.181,8.519-12.696,12.86-21.551,12.86c-10.859,0-18.71-8.018-18.71-21.716
		   c0-20.383,15.033-38.925,39.089-38.925c7.354,0,15.706,1.836,19.882,4.178l-5.014,30.902c-1.669,9.859-0.5,14.369,4.178,14.536
		   c7.182,0.164,16.205-9.023,16.205-28.233c0-21.716-14.033-38.588-39.925-38.588c-25.56,0-47.948,20.047-47.948,51.954
		   c0,27.898,17.874,43.771,42.766,43.771c8.519,0,17.542-1.841,24.224-5.346L363.219,136.047z M348.355,67.052
		   c-1.337-0.332-3.009-0.668-5.181-0.668c-11.024,0-19.711,10.859-19.711,23.724c0,6.346,2.841,10.355,8.355,10.355
		   c6.178,0,12.693-7.851,14.197-17.542L348.355,67.052z"/>
	   <g>
		   <rect x="135.824" y="80.901" style="fill:#FFFFFF;" width="15.813" height="15.813"/>
		   <rect x="135.824" y="112.527" style="fill:#FFFFFF;" width="15.813" height="15.813"/>
		   <rect x="135.824" y="145.207" style="fill:#FFFFFF;" width="15.813" height="15.813"/>
		   <rect x="135.824" y="176.834" style="fill:#FFFFFF;" width="15.813" height="15.813"/>
	   </g>
	   <rect x="160.071" y="176.834" width="207.679" height="15.813"/>
	   <rect x="135.824" y="209.514" style="fill:#FFFFFF;" width="15.813" height="15.813"/>
	   <rect x="160.071" y="209.514" width="207.679" height="15.813"/>
	   <rect x="135.824" y="241.14" style="fill:#FFFFFF;" width="15.813" height="15.813"/>
	   <rect x="160.071" y="241.14" width="207.679" height="15.813"/>
	   <rect x="224.378" y="272.767" width="23.193" height="15.813"/>
	   <g>
		   <rect x="264.438" y="272.767" style="fill:#FFFFFF;" width="87.499" height="15.813"/>
		   <rect x="264.438" y="305.447" style="fill:#FFFFFF;" width="47.439" height="15.813"/>
	   </g>
	   <rect x="224.378" y="305.447" width="23.193" height="15.813"/>
	   <rect x="247.571" y="337.073" style="fill:#FFFFFF;" width="16.867" height="15.813"/>
	   <rect x="247.571" y="464.633" width="16.867" height="15.813"/>
	   <rect x="224.378" y="464.633" width="15.813" height="15.813"/>
	   <rect x="271.817" y="464.633" width="15.813" height="15.813"/>
	   <path d="M454.806,168.401h32.066V47.823c0-26.377-20.558-47.041-46.803-47.041H159.399c-2.578-0.434-5.225-0.682-7.924-0.682
		   c-26.246,0-47.599,21.766-47.599,48.122h0.164v91.467L0,203.456V511.9h512V203.456L454.806,168.401z M477.867,201.081H416.24v15.813
		   h60.452l-68.731,46.56v-95.054h16.585L477.867,201.081z M440.069,16.595c17.666,0,30.99,13.424,30.99,31.228v104.765h-42.052
		   l-0.816-0.501l-0.307,0.501H199.073V47.823c0-11.932-4.394-22.854-11.645-31.228C187.428,16.595,440.069,16.595,440.069,16.595z
			M151.474,15.541c0.054,0,0.106,0,0.159,0v1.054h6.443c14.551,2.971,25.183,15.623,25.183,31.228v33.079h-23.193v15.813h23.193
		   v15.813h-23.193v15.813h23.193v16.867h-23.193v15.813h23.193v7.379h208.887v105.766L256,366.395l-136.147-92.229V47.823h-0.154
		   C119.909,30.082,134.079,15.541,151.474,15.541z M104.039,158.236v105.219l-68.731-46.56h60.452v-15.813H34.133L104.039,158.236z
			M15.813,222.789l198.226,134.282L15.813,489.221V222.789z M34.02,496.087l194.158-129.439L256,385.495l27.822-18.847
		   L477.98,496.087H34.02z M496.187,489.221l-198.226-132.15l198.226-134.282V489.221z"/></svg>';
			break;
		case 'cod':
			$icon_html = '<svg height="800px" width="800px" version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" 
			viewBox="0 0 512.853 512.853" xml:space="preserve">
	   <g transform="translate(1 1)">
		   <path style="fill:#D0E8F9;" d="M255,417.56c-122.88,0-221.867-25.6-221.867-51.2v59.733c0,25.6,98.987,51.2,221.867,51.2
			   s221.867-25.6,221.867-51.2V366.36C476.867,391.96,377.88,417.56,255,417.56L255,417.56z"/>
		   <path style="fill:#0096E6;" d="M255,485.827c-95.573,0-230.4-18.773-230.4-59.733V366.36h17.067
			   c0,14.507,82.773,42.667,213.333,42.667s213.333-28.16,213.333-42.667H485.4v59.733C485.4,467.053,350.573,485.827,255,485.827z
				M41.667,389.4v36.693c0,14.507,82.773,42.667,213.333,42.667s213.333-28.16,213.333-42.667V389.4
			   C431.64,412.44,342.04,426.093,255,426.093S78.36,412.44,41.667,389.4z"/>
		   <path style="fill:#D0E8F9;" d="M75.8,395.373v59.733"/>
		   <path style="fill:#0096E6;" d="M75.8,463.64c-5.12,0-8.533-3.413-8.533-8.533v-59.733c0-5.12,3.413-8.533,8.533-8.533
			   c5.12,0,8.533,3.413,8.533,8.533v59.733C84.333,460.227,80.92,463.64,75.8,463.64z"/>
		   <path style="fill:#D0E8F9;" d="M434.2,455.107v-59.733"/>
		   <path style="fill:#0096E6;" d="M434.2,463.64c-5.12,0-8.533-3.413-8.533-8.533v-59.733c0-5.12,3.413-8.533,8.533-8.533
			   c5.12,0,8.533,3.413,8.533,8.533v59.733C442.733,460.227,439.32,463.64,434.2,463.64z"/>
		   <path style="fill:#D0E8F9;" d="M118.467,405.613v59.733"/>
		   <path style="fill:#0096E6;" d="M118.467,473.88c-5.12,0-8.533-3.413-8.533-8.533v-59.733c0-5.12,3.413-8.533,8.533-8.533
			   s8.533,3.413,8.533,8.533v59.733C127,470.467,123.587,473.88,118.467,473.88z"/>
		   <path style="fill:#D0E8F9;" d="M391.533,465.347v-59.733"/>
		   <path style="fill:#0096E6;" d="M391.533,473.88c-5.12,0-8.533-3.413-8.533-8.533v-59.733c0-5.12,3.413-8.533,8.533-8.533
			   s8.533,3.413,8.533,8.533v59.733C400.067,470.467,396.653,473.88,391.533,473.88z"/>
		   <path style="fill:#D0E8F9;" d="M161.133,412.44v59.733"/>
		   <path style="fill:#0096E6;" d="M161.133,480.707c-5.12,0-8.533-3.413-8.533-8.533V412.44c0-5.12,3.413-8.533,8.533-8.533
			   c5.12,0,8.533,3.413,8.533,8.533v59.733C169.667,476.44,166.253,480.707,161.133,480.707z"/>
		   <path style="fill:#D0E8F9;" d="M348.867,472.173V412.44"/>
		   <path style="fill:#0096E6;" d="M348.867,480.707c-5.12,0-8.533-3.413-8.533-8.533V412.44c0-5.12,3.413-8.533,8.533-8.533
			   c5.12,0,8.533,3.413,8.533,8.533v59.733C357.4,476.44,353.987,480.707,348.867,480.707z"/>
		   <path style="fill:#D0E8F9;" d="M203.8,415.853v59.733"/>
		   <path style="fill:#0096E6;" d="M203.8,484.12c-5.12,0-8.533-3.413-8.533-8.533v-59.733c0-5.12,3.413-8.533,8.533-8.533
			   c5.12,0,8.533,3.413,8.533,8.533v59.733C212.333,480.707,208.92,484.12,203.8,484.12z"/>
		   <path style="fill:#D0E8F9;" d="M306.2,475.587v-59.733"/>
		   <path style="fill:#0096E6;" d="M306.2,484.12c-5.12,0-8.533-3.413-8.533-8.533v-59.733c0-5.12,3.413-8.533,8.533-8.533
			   s8.533,3.413,8.533,8.533v59.733C314.733,480.707,311.32,484.12,306.2,484.12z"/>
		   <path style="fill:#D0E8F9;" d="M255,417.56v59.733"/>
		   <path style="fill:#0096E6;" d="M255,485.827c-5.12,0-8.533-3.413-8.533-8.533V417.56c0-5.12,3.413-8.533,8.533-8.533
			   s8.533,3.413,8.533,8.533v59.733C263.533,482.413,260.12,485.827,255,485.827z"/>
		   <path style="fill:#D0E8F9;" d="M229.4,323.693c-122.88,0-221.867-25.6-221.867-51.2v59.733c0,25.6,98.987,51.2,221.867,51.2
			   s221.867-25.6,221.867-51.2v-59.733C451.267,298.093,352.28,323.693,229.4,323.693L229.4,323.693z"/>
		   <path style="fill:#0096E6;" d="M229.4,391.96C133.827,391.96-1,373.187-1,332.227v-59.733h17.067
			   C16.067,287,98.84,315.16,229.4,315.16S442.733,287,442.733,272.493H459.8v59.733C459.8,373.187,324.973,391.96,229.4,391.96z
				M16.067,295.533v36.693c0,14.507,82.773,42.667,213.333,42.667s213.333-28.16,213.333-42.667v-36.693
			   c-36.693,23.04-126.293,36.693-213.333,36.693S52.76,318.573,16.067,295.533z"/>
		   <path style="fill:#D0E8F9;" d="M50.2,301.507v59.733"/>
		   <path style="fill:#0096E6;" d="M50.2,369.773c-5.12,0-8.533-3.413-8.533-8.533v-59.733c0-5.12,3.413-8.533,8.533-8.533
			   s8.533,3.413,8.533,8.533v59.733C58.733,366.36,55.32,369.773,50.2,369.773z"/>
		   <path style="fill:#D0E8F9;" d="M408.6,361.24v-59.733"/>
		   <path style="fill:#0096E6;" d="M408.6,369.773c-5.12,0-8.533-3.413-8.533-8.533v-59.733c0-5.12,3.413-8.533,8.533-8.533
			   c5.12,0,8.533,3.413,8.533,8.533v59.733C417.133,366.36,413.72,369.773,408.6,369.773z"/>
		   <path style="fill:#D0E8F9;" d="M92.867,311.747v59.733"/>
		   <path style="fill:#0096E6;" d="M92.867,380.013c-5.12,0-8.533-3.413-8.533-8.533v-59.733c0-5.12,3.413-8.533,8.533-8.533
			   s8.533,3.413,8.533,8.533v59.733C101.4,376.6,97.987,380.013,92.867,380.013z"/>
		   <path style="fill:#D0E8F9;" d="M365.933,371.48v-59.733"/>
		   <path style="fill:#0096E6;" d="M365.933,380.013c-5.12,0-8.533-3.413-8.533-8.533v-59.733c0-5.12,3.413-8.533,8.533-8.533
			   s8.533,3.413,8.533,8.533v59.733C374.467,376.6,371.053,380.013,365.933,380.013z"/>
		   <path style="fill:#D0E8F9;" d="M135.533,318.573v59.733"/>
		   <path style="fill:#0096E6;" d="M135.533,386.84c-5.12,0-8.533-3.413-8.533-8.533v-59.733c0-5.12,3.413-8.533,8.533-8.533
			   s8.533,3.413,8.533,8.533v59.733C144.067,382.573,140.653,386.84,135.533,386.84z"/>
		   <path style="fill:#D0E8F9;" d="M323.267,378.307v-59.733"/>
		   <path style="fill:#0096E6;" d="M323.267,386.84c-5.12,0-8.533-3.413-8.533-8.533v-59.733c0-5.12,3.413-8.533,8.533-8.533
			   c5.12,0,8.533,3.413,8.533,8.533v59.733C331.8,382.573,328.387,386.84,323.267,386.84z"/>
		   <path style="fill:#D0E8F9;" d="M178.2,321.987v59.733"/>
		   <path style="fill:#0096E6;" d="M178.2,390.253c-5.12,0-8.533-3.413-8.533-8.533v-59.733c0-5.12,3.413-8.533,8.533-8.533
			   c5.12,0,8.533,3.413,8.533,8.533v59.733C186.733,386.84,183.32,390.253,178.2,390.253z"/>
		   <path style="fill:#D0E8F9;" d="M280.6,381.72v-59.733"/>
		   <path style="fill:#0096E6;" d="M280.6,390.253c-5.12,0-8.533-3.413-8.533-8.533v-59.733c0-5.12,3.413-8.533,8.533-8.533
			   s8.533,3.413,8.533,8.533v59.733C289.133,386.84,285.72,390.253,280.6,390.253z"/>
		   <path style="fill:#D0E8F9;" d="M229.4,323.693v59.733"/>
		   <path style="fill:#0096E6;" d="M229.4,391.96c-5.12,0-8.533-3.413-8.533-8.533v-59.733c0-5.12,3.413-8.533,8.533-8.533
			   c5.12,0,8.533,3.413,8.533,8.533v59.733C237.933,388.547,234.52,391.96,229.4,391.96z"/>
		   <path style="fill:#D0E8F9;" d="M280.6,229.827c-122.88,0-221.867-25.6-221.867-51.2v59.733c0,25.6,98.987,51.2,221.867,51.2
			   s221.867-25.6,221.867-51.2v-59.733C502.467,204.227,403.48,229.827,280.6,229.827L280.6,229.827z"/>
		   <path style="fill:#0096E6;" d="M280.6,298.093c-95.573,0-230.4-18.773-230.4-59.733v-59.733h17.067
			   c0,14.507,82.773,42.667,213.333,42.667s213.333-28.16,213.333-42.667H511v59.733C511,279.32,376.173,298.093,280.6,298.093z
				M67.267,201.667v36.693c0,14.507,82.773,42.667,213.333,42.667s213.333-28.16,213.333-42.667v-36.693
			   C457.24,224.707,367.64,238.36,280.6,238.36S103.96,224.707,67.267,201.667z"/>
		   <path style="fill:#D0E8F9;" d="M101.4,207.64v59.733"/>
		   <path style="fill:#0096E6;" d="M101.4,275.907c-5.12,0-8.533-3.413-8.533-8.533V207.64c0-5.12,3.413-8.533,8.533-8.533
			   c5.12,0,8.533,3.413,8.533,8.533v59.733C109.933,272.493,106.52,275.907,101.4,275.907z"/>
		   <path style="fill:#D0E8F9;" d="M459.8,267.373V207.64"/>
		   <path style="fill:#0096E6;" d="M459.8,275.907c-5.12,0-8.533-3.413-8.533-8.533V207.64c0-5.12,3.413-8.533,8.533-8.533
			   s8.533,3.413,8.533,8.533v59.733C468.333,272.493,464.92,275.907,459.8,275.907z"/>
		   <path style="fill:#D0E8F9;" d="M144.067,217.88v59.733"/>
		   <path style="fill:#0096E6;" d="M144.067,286.147c-5.12,0-8.533-3.413-8.533-8.533V217.88c0-5.12,3.413-8.533,8.533-8.533
			   c5.12,0,8.533,3.413,8.533,8.533v59.733C152.6,282.733,149.187,286.147,144.067,286.147z"/>
		   <path style="fill:#D0E8F9;" d="M417.133,277.613V217.88"/>
		   <path style="fill:#0096E6;" d="M417.133,286.147c-5.12,0-8.533-3.413-8.533-8.533V217.88c0-5.12,3.413-8.533,8.533-8.533
			   s8.533,3.413,8.533,8.533v59.733C425.667,282.733,422.253,286.147,417.133,286.147z"/>
		   <path style="fill:#D0E8F9;" d="M186.733,224.707v59.733"/>
		   <path style="fill:#0096E6;" d="M186.733,292.973c-5.12,0-8.533-3.413-8.533-8.533v-59.733c0-5.12,3.413-8.533,8.533-8.533
			   c5.12,0,8.533,3.413,8.533,8.533v59.733C195.267,288.707,191.853,292.973,186.733,292.973z"/>
		   <path style="fill:#D0E8F9;" d="M374.467,284.44v-59.733"/>
		   <path style="fill:#0096E6;" d="M374.467,292.973c-5.12,0-8.533-3.413-8.533-8.533v-59.733c0-5.12,3.413-8.533,8.533-8.533
			   c5.12,0,8.533,3.413,8.533,8.533v59.733C383,288.707,379.587,292.973,374.467,292.973z"/>
		   <path style="fill:#D0E8F9;" d="M229.4,228.12v59.733"/>
		   <path style="fill:#0096E6;" d="M229.4,296.387c-5.12,0-8.533-3.413-8.533-8.533V228.12c0-5.12,3.413-8.533,8.533-8.533
			   c5.12,0,8.533,3.413,8.533,8.533v59.733C237.933,292.973,234.52,296.387,229.4,296.387z"/>
		   <path style="fill:#D0E8F9;" d="M331.8,287.853V228.12"/>
		   <path style="fill:#0096E6;" d="M331.8,296.387c-5.12,0-8.533-3.413-8.533-8.533V228.12c0-5.12,3.413-8.533,8.533-8.533
			   s8.533,3.413,8.533,8.533v59.733C340.333,292.973,336.92,296.387,331.8,296.387z"/>
		   <path style="fill:#D0E8F9;" d="M280.6,229.827v59.733"/>
		   <path style="fill:#0096E6;" d="M280.6,298.093c-5.12,0-8.533-3.413-8.533-8.533v-59.733c0-5.12,3.413-8.533,8.533-8.533
			   s8.533,3.413,8.533,8.533v59.733C289.133,294.68,285.72,298.093,280.6,298.093z"/>
		   <path style="fill:#FFFFFF;" d="M451.267,77.08c0,25.6-98.987,50.347-221.867,50.347S7.533,103.533,7.533,77.08
			   c0-25.6,98.987-43.52,221.867-43.52S451.267,51.48,451.267,77.08L451.267,77.08z"/>
		   <path style="fill:#0096E6;" d="M229.4,135.96C117.613,135.96-1,115.48-1,77.08c0-50.347,206.507-52.053,230.4-52.053
			   s230.4,1.707,230.4,52.053C459.8,115.48,341.187,135.96,229.4,135.96z M229.4,42.093C87.747,42.093,16.067,64.28,16.067,77.08
			   c0,14.507,81.067,41.813,213.333,41.813S442.733,91.587,442.733,77.08C442.733,64.28,371.053,42.093,229.4,42.093z"/>
		   <path style="fill:#D0E8F9;" d="M229.4,127.427c-122.88,0-221.867-25.6-221.867-51.2v59.733c0,25.6,98.987,51.2,221.867,51.2
			   s221.867-25.6,221.867-51.2V76.227C451.267,101.827,352.28,127.427,229.4,127.427L229.4,127.427z"/>
		   <path style="fill:#0096E6;" d="M229.4,195.693C133.827,195.693-1,176.92-1,135.96V76.227h17.067
			   c0,14.507,82.773,42.667,213.333,42.667s213.333-28.16,213.333-42.667H459.8v59.733C459.8,176.92,324.973,195.693,229.4,195.693z
				M16.067,99.267v36.693c0,14.507,82.773,42.667,213.333,42.667s213.333-28.16,213.333-42.667V99.267
			   C406.04,122.307,316.44,135.96,229.4,135.96S52.76,122.307,16.067,99.267z"/>
		   <path style="fill:#D0E8F9;" d="M50.2,105.24v59.733"/>
		   <path style="fill:#0096E6;" d="M50.2,173.507c-5.12,0-8.533-3.413-8.533-8.533V105.24c0-5.12,3.413-8.533,8.533-8.533
			   s8.533,3.413,8.533,8.533v59.733C58.733,170.093,55.32,173.507,50.2,173.507z"/>
		   <path style="fill:#D0E8F9;" d="M408.6,164.973V105.24"/>
		   <path style="fill:#0096E6;" d="M408.6,173.507c-5.12,0-8.533-3.413-8.533-8.533V105.24c0-5.12,3.413-8.533,8.533-8.533
			   c5.12,0,8.533,3.413,8.533,8.533v59.733C417.133,170.093,413.72,173.507,408.6,173.507z"/>
		   <path style="fill:#D0E8F9;" d="M92.867,115.48v59.733"/>
		   <path style="fill:#0096E6;" d="M92.867,183.747c-5.12,0-8.533-3.413-8.533-8.533V115.48c0-5.12,3.413-8.533,8.533-8.533
			   s8.533,3.413,8.533,8.533v59.733C101.4,180.333,97.987,183.747,92.867,183.747z"/>
		   <path style="fill:#D0E8F9;" d="M365.933,175.213V115.48"/>
		   <path style="fill:#0096E6;" d="M365.933,183.747c-5.12,0-8.533-3.413-8.533-8.533V115.48c0-5.12,3.413-8.533,8.533-8.533
			   s8.533,3.413,8.533,8.533v59.733C374.467,180.333,371.053,183.747,365.933,183.747z"/>
		   <path style="fill:#D0E8F9;" d="M135.533,122.307v59.733"/>
		   <path style="fill:#0096E6;" d="M135.533,190.573c-5.12,0-8.533-3.413-8.533-8.533v-59.733c0-5.12,3.413-8.533,8.533-8.533
			   s8.533,3.413,8.533,8.533v59.733C144.067,186.307,140.653,190.573,135.533,190.573z"/>
		   <path style="fill:#D0E8F9;" d="M323.267,182.04v-59.733"/>
		   <path style="fill:#0096E6;" d="M323.267,190.573c-5.12,0-8.533-3.413-8.533-8.533v-59.733c0-5.12,3.413-8.533,8.533-8.533
			   c5.12,0,8.533,3.413,8.533,8.533v59.733C331.8,186.307,328.387,190.573,323.267,190.573z"/>
		   <path style="fill:#D0E8F9;" d="M178.2,125.72v59.733"/>
		   <path style="fill:#0096E6;" d="M178.2,193.987c-5.12,0-8.533-3.413-8.533-8.533V125.72c0-5.12,3.413-8.533,8.533-8.533
			   c5.12,0,8.533,3.413,8.533,8.533v59.733C186.733,190.573,183.32,193.987,178.2,193.987z"/>
		   <path style="fill:#D0E8F9;" d="M280.6,185.453V125.72"/>
		   <path style="fill:#0096E6;" d="M280.6,193.987c-5.12,0-8.533-3.413-8.533-8.533V125.72c0-5.12,3.413-8.533,8.533-8.533
			   s8.533,3.413,8.533,8.533v59.733C289.133,190.573,285.72,193.987,280.6,193.987z"/>
		   <path style="fill:#D0E8F9;" d="M229.4,127.427v59.733"/>
		   <path style="fill:#0096E6;" d="M229.4,195.693c-5.12,0-8.533-3.413-8.533-8.533v-59.733c0-5.12,3.413-8.533,8.533-8.533
			   c5.12,0,8.533,3.413,8.533,8.533v59.733C237.933,192.28,234.52,195.693,229.4,195.693z"/>
		   <path style="fill:#FFFFFF;" d="M444.44,344.173c-23.893,21.333-110.933,39.253-215.04,39.253
			   c-81.067,0-151.893-11.093-191.147-26.453c-3.413,3.413-5.12,6.827-5.12,10.24c0,25.6,98.987,50.347,221.867,50.347
			   s221.867-23.893,221.867-50.347C476.867,358.68,464.92,350.147,444.44,344.173L444.44,344.173z"/>
		   <path style="fill:#0096E6;" d="M255,426.093c-111.787,0-230.4-20.48-230.4-58.88c0-5.973,2.56-11.093,8.533-16.213l4.267-3.413
			   l4.267,1.707c40.96,15.36,112.64,25.6,187.733,25.6c108.373,0,188.587-19.627,209.92-37.547l3.413-3.413L447,335.64
			   c25.6,8.533,38.4,18.773,38.4,31.573C485.4,405.613,366.787,426.093,255,426.093z M41.667,367.213
			   c0,14.507,81.067,41.813,213.333,41.813s213.333-27.307,213.333-41.813c0-1.707-4.267-7.68-22.187-13.653
			   c-31.573,22.187-120.32,38.4-216.747,38.4C156.013,391.96,85.187,382.573,41.667,367.213z"/>
		   <path style="fill:#FFFFFF;" d="M280.6,289.56c-112.64,0-205.653-21.333-220.16-45.227c-33.28,7.68-52.907,17.92-52.907,29.013
			   c0,25.6,98.987,50.347,221.867,50.347s221.867-23.893,221.867-50.347c0-0.853,0-2.56-0.853-3.413
			   C410.307,281.88,348.867,289.56,280.6,289.56L280.6,289.56z"/>
		   <path style="fill:#0096E6;" d="M229.4,332.227c-111.787,0-230.4-20.48-230.4-58.88c0-16.213,19.627-28.16,59.733-37.547
			   l5.973-1.707l3.413,5.12c10.24,17.92,91.307,41.813,212.48,41.813c64,0,124.587-6.827,168.107-18.773l7.68-2.56l2.56,7.68
			   c0.853,2.56,0.853,4.267,0.853,5.973C459.8,311.747,341.187,332.227,229.4,332.227z M57.027,253.72
			   c-34.133,8.533-40.96,17.067-40.96,19.627c0,14.507,81.067,41.813,213.333,41.813c106.667,0,180.053-17.067,203.947-31.573
			   c-41.813,9.387-96.427,14.507-152.747,14.507C174.787,298.093,82.627,279.32,57.027,253.72z"/>
		   <path style="fill:#FFFFFF;" d="M442.733,148.76c-26.453,21.333-111.787,38.4-213.333,38.4c-65.707,0-124.587-6.827-164.693-17.92
			   c-4.267,3.413-5.973,6.827-5.973,10.24c0,25.6,98.987,50.347,221.867,50.347s221.867-23.893,221.867-50.347
			   C502.467,167.533,479.427,156.44,442.733,148.76L442.733,148.76z"/>
		   <path style="fill:#0096E6;" d="M280.6,238.36c-111.787,0-230.4-20.48-230.4-58.88c0-5.973,2.56-11.947,8.533-17.067L62.147,159
			   l4.267,0.853c42.667,11.093,101.547,17.92,162.987,17.92c104.96,0,185.173-18.773,208.213-35.84l3.413-2.56l4.267,0.853
			   c45.227,9.387,66.56,22.187,66.56,39.253C511,217.88,392.387,238.36,280.6,238.36z M67.267,178.627v0.853
			   c0,14.507,81.067,41.813,213.333,41.813s213.333-27.307,213.333-41.813c0-3.413-9.387-12.8-49.493-21.333
			   c-32.427,22.187-119.467,37.547-215.04,37.547C169.667,195.693,110.787,189.72,67.267,178.627z"/>
	   </g>
	   </svg>';
			break;
		case 'cheque':
			$icon_html = '<svg version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" 
				viewBox="0 0 456 456" xml:space="preserve">
		   <g>
			   <rect x="104" y="56" style="fill:#FFF8EF;" width="336" height="24"/>
			   <path style="fill:#FFF8EF;" d="M440,144v128h-72v-96c0-4-4-8-8-8H104v-24H440z"/>
			   <path style="fill:#FFF8EF;" d="M328,344c0-22.4-17.6-40-40-40c-7.2,0-14.4,2.4-20,5.6c-5.6-3.2-12.8-5.6-20-5.6
				   c-22.4,0-40,17.6-40,40s17.6,40,40,40c7.2,0,14.4-2.4,20-5.6c5.6,3.2,12.8,5.6,20,5.6C310.4,384,328,366.4,328,344z M184,352h-32
				   v16h32V352z M184,328v-16h-32v16H184z M48,200c-4.8,0-8,4-8,8v64c0,4,3.2,8,8,8h96c4,0,8-4,8-8v-64c0-4-4-8-8-8H48z M16,184h336
				   v216H16V184z M40,328h96v-16H40V328z M136,352H40v16h96V352z"/>
		   </g>
		   <path style="fill:#FF7D00;" d="M268,330.4c2.4,4,4,8,4,13.6s-1.6,9.6-4,13.6c-2.4-4-4-8-4-13.6S265.6,334.4,268,330.4z"/>
		   <path style="fill:#2FB4C2;" d="M224,344c0-13.6,10.4-24,24-24c2.4,0,4.8,0.8,7.2,1.6c-4.8,6.4-7.2,13.6-7.2,22.4s2.4,16,7.2,22.4
			   c-2.4,0.8-4.8,1.6-7.2,1.6C234.4,368,224,357.6,224,344z"/>
		   <path style="fill:#FF7D00;" d="M288,320c13.6,0,24,10.4,24,24s-10.4,24-24,24c-2.4,0-4.8-0.8-7.2-1.6c4.8-6.4,7.2-13.6,7.2-22.4
			   s-2.4-16-7.2-22.4C283.2,320.8,285.6,320,288,320z"/>
		   <path style="fill:#2FB4C2;" d="M136,216v48h-24v-32c0-4-4-8-8-8h-8v-8H136z"/>
		   <path style="fill:#FF7D00;" d="M80,232c0,4,3.2,8,8,8h8v24H56v-48h24V232z"/>
		   <rect x="104" y="96" style="fill:#996632;" width="336" height="32"/>
		   <g>
			   <path style="fill:#42210B;" d="M272,344c0-4.8-1.6-9.6-4-13.6c-2.4,4-4,8-4,13.6s1.6,9.6,4,13.6C270.4,353.6,272,348.8,272,344z
					M312,344c0-13.6-10.4-24-24-24c-2.4,0-4.8,0.8-7.2,1.6c4.8,6.4,7.2,13.6,7.2,22.4s-2.4,16-7.2,22.4c2.4,0.8,4.8,1.6,7.2,1.6
				   C301.6,368,312,357.6,312,344z M208,344c0-22.4,17.6-40,40-40c7.2,0,14.4,2.4,20,5.6c5.6-3.2,12.8-5.6,20-5.6c22.4,0,40,17.6,40,40
				   s-17.6,40-40,40c-7.2,0-14.4-2.4-20-5.6c-5.6,3.2-12.8,5.6-20,5.6C225.6,384,208,366.4,208,344z M248,320c-13.6,0-24,10.4-24,24
				   s10.4,24,24,24c2.4,0,4.8-0.8,7.2-1.6c-4.8-6.4-7.2-13.6-7.2-22.4s2.4-16,7.2-22.4C252.8,320.8,250.4,320,248,320z"/>
			   <rect x="152" y="352" style="fill:#42210B;" width="32" height="16"/>
			   <rect x="152" y="312" style="fill:#42210B;" width="32" height="16"/>
			   <rect x="40" y="352" style="fill:#42210B;" width="96" height="16"/>
			   <rect x="40" y="312" style="fill:#42210B;" width="96" height="16"/>
			   <path style="fill:#42210B;" d="M136,264v-48H96v8h8c4,0,8,4,8,8v32H136z M48,200h96c4,0,8,4,8,8v64c0,4-4,8-8,8H48c-4.8,0-8-4-8-8
				   v-64C40,204,43.2,200,48,200z M80,232v-16H56v48h40v-24h-8C83.2,240,80,236,80,232z"/>
			   <path style="fill:#42210B;" d="M104,96v32h336V96H104z M104,168h256c4,0,8,4,8,8v96h72V144H104V168z M104,56v24h336V56H104z M8,168
				   h80v-32V88V48c0-4.8,3.2-8,8-8h352c4,0,8,3.2,8,8v40v48v144c0,4-4,8-8,8h-80v120c0,4-4,8-8,8H8c-4.8,0-8-4-8-8V176
				   C0,172,3.2,168,8,168z M352,184H16v216h336V184z"/>
		   </g>
		   <g>
			   <path style="fill:#E0CBB5;" d="M16,400h141.6l-112-13.6c-12-1.6-21.6-12-21.6-24V212c0-11.2,8.8-20.8,20-20.8l292-7.2H16V400z"/>
			   <path style="fill:#E0CBB5;" d="M440,144l-7.2,108c-0.8,7.2-5.6,12-12.8,13.6l-52,6.4h72V144z"/>
		   </g>
		   </svg>';
	}

	return $icon_html;
}

add_filter('woocommerce_order_formatted_line_subtotal', 'sb_price_not_total', 25, 2);

function sb_price_not_total($subtotal, $item)
{

	$price = wc_price(($item->get_total() / $item->get_quantity()));


	return $price;
}
add_filter('woocommerce_email_downloads_columns', 'filter_wc_email_downloads_columns');
function filter_wc_email_downloads_columns($columns)
{
	$columns['subtotal'] = __('Price', 'woocommerce');

	return $columns;
}

// change view of coupon window*/
add_filter('woocommerce_checkout_coupon_message', 'sb_coupon_message');
function sb_coupon_message()
{
	return '<i class="fa fa-ticket" aria-hidden="true"></i> МАЄТЕ КУПОН? <a href="#" class="showcoupon" style="text-decoration: underline">Натисніть тут, щоб ввести свій купон</a>';
}
//* change format phone*/
add_filter('woocommerce_checkout_fields', 'sb_checkout_phone_ua_format');

function sb_checkout_phone_ua_format($fields)
{
	$fields['billing']['billing_phone']['placeholder'] = '+38';
	$fields['billing']['billing_phone']['maxlength'] = 13; // +38 067 667 55 44 is 12 chars long
	return $fields;
}
/**Переименование вкладки "Дополнительная информация" в "Характеристики"*/
add_filter('woocommerce_product_tabs', 'sb_rename_reviews_tab', 98);
function sb_rename_reviews_tab($tabs)
{
	$tabs['additional_information']['title'] = 'Характеристики';
	return $tabs;
}

/**
 * @snippet       Custom Captcha @ WooCommerce My Account Registration
 * @how-to        Get CustomizeWoo.com FREE
 * @author        Rodolfo Melogli
 * @compatible    WooCommerce 8
 */

add_action('woocommerce_register_form', 'bbloomer_register_form_honeypot', 9999);

function bbloomer_register_form_honeypot()
{
	echo '<p style="opacity: 0; position: absolute; top: 0; left: 0; height: 0; width: 0; z-index: -1;"><input type="text" name="bb_reg_hp" value="" tabindex="-1" autocomplete="off"></p>';
}

add_filter('woocommerce_registration_errors', 'bbloomer_register_form_honeypot_check', 9999, 3);

function bbloomer_register_form_honeypot_check($errors, $username, $email)
{
	if (isset($_POST['bb_reg_hp']) && !empty($_POST['bb_reg_hp'])) {
		$errors->add('registration-error-invalid-honeypot', 'Sorry, our system flagged this registration attempt as non-human.');
	}
	return $errors;
}
/* Edit endpoint names */
function my_account_menu_order() {
	$menuOrder = array(
	   'dashboard'          => __( 'Консоль', 'woocommerce' ),
		'orders'             => __( 'Замовлення', 'woocommerce' ),
		'edit-address'       => __( 'Адреса', 'woocommerce' ),
		'edit-account'       => __( 'Особисті дані', 'woocommerce' ),
		'customer-logout'    => __( 'Вийти', 'woocommerce' ),
	);
	return $menuOrder;
}
add_filter ( 'woocommerce_account_menu_items', 'my_account_menu_order' );

//* merge tabs in MyAccount
add_filter( 'woocommerce_account_menu_items', 'bbloomer_remove_address_my_account', 999 );
 
function bbloomer_remove_address_my_account( $items ) {
   unset( $items['edit-address'] );
   return $items;
}

add_action( 'woocommerce_account_edit-account_endpoint', 'woocommerce_account_edit_address' );