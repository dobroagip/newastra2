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

add_action('after_setup_theme', 'child_theme_setup', 20);
function child_theme_setup() {
    // Загружаем текстовый домен для дочерней темы
    load_child_theme_textdomain('open-shop', get_stylesheet_directory() . '/languages');

    // Убеждаемся, что родительская тема также поддерживает переводы
    load_theme_textdomain('open-shop', get_template_directory() . '/languages');

    // Добавляем поддержку RSS-лент (если требуется в дочерней теме)
    add_theme_support('automatic-feed-links');
}
//my own code*/
//*  tech SEO*/
remove_action('wp_head', 'wp_resource_hints', 2);
remove_action('wp_head', 'wp_generator');
remove_action('wp_head', 'wlwmanifest_link');
remove_action('wp_head', 'rsd_link');


// удалить текст «Отображение 1-21 из 26»

remove_action('woocommerce_before_shop_loop', 'woocommerce_result_count', 20);


// Меняем ярлык "Распродажа" на процент скидки/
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
add_filter('document_title_parts', 'cody_remove_title');
function cody_remove_title($title)
{
	// вы можете задать свои условия, где выводить, а где оставить название
	if (!is_home()) {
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


/**perenesti v shortcode */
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
	echo do_shortcode('[recently_viewed_products]');
}

add_filter('get_the_archive_title_prefix', '__return_empty_string');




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
function my_account_menu_order()
{
	$menuOrder = array(
		'dashboard'          => __('Консоль', 'woocommerce'),
		'orders'             => __('Замовлення', 'woocommerce'),
		'edit-address'       => __('Адреса', 'woocommerce'),
		'edit-account'       => __('Особисті дані', 'woocommerce'),
		'customer-logout'    => __('Вийти', 'woocommerce'),
	);
	return $menuOrder;
}
add_filter('woocommerce_account_menu_items', 'my_account_menu_order');

//* merge tabs in MyAccount
add_filter('woocommerce_account_menu_items', 'bbloomer_remove_address_my_account', 999);

function bbloomer_remove_address_my_account($items)
{
	unset($items['edit-address']);
	return $items;
}

add_action('woocommerce_account_edit-account_endpoint', 'woocommerce_account_edit_address');

/**
 * @snippet       Order Again @ My Account Orders
 * @author        Rodolfo Melogli
 * @compatible    WooCommerce 6
 */

add_filter('woocommerce_my_account_my_orders_actions', 'sb_order_again_action', 9999, 2);

function sb_order_again_action($actions, $order)
{
	if ($order->has_status('completed')) {
		$actions['order-again'] = array(
			'url' => wp_nonce_url(add_query_arg('order_again', $order->get_id(), wc_get_cart_url()), 'woocommerce-order_again'),
			'name' => __('Order again', 'woocommerce'),
		);
	}
	return $actions;
}

//** search for SKU */
add_filter('posts_search', 'sb_poisk_po_sku', 25, 2);

function sb_poisk_po_sku($search, $wp_query)
{

	global $wpdb;
	// ничего не делаем в админке
	if (is_admin()) {
		return $search;
	}
	// ничего не делаем, если не страница поиска
	if (!is_search()) {
		return $search;
	}
	// чекаем наличие строки поиска и тип поста
	if (
		!isset($wp_query->query_vars['s'])
		|| (!is_array($wp_query->query_vars['post_type']) && 'product' !== $wp_query->query_vars['post_type'])
		|| (is_array($wp_query->query_vars['post_type']) && !in_array('product', $wp_query->query_vars['post_type']))
	) {
		return $search;
	}
	// получаем ID товара по точному соответствию артикула в поиске
	$product_id = wc_get_product_id_by_sku($wp_query->query_vars['s']);
	if (!$product_id) {
		return $search;
	}
	// получаем сам товар
	$product = wc_get_product($product_id);
	// если это вариативный товар, то нам нужен ID родительского
	if ($product->is_type('variation')) {
		$product_id = $product->get_parent_id();
	}
	// делаем замены в SQL запросе
	return str_replace(
		"AND (((",
		"AND (({$wpdb->posts}.ID IN ({$product_id})) OR ((",
		$search
	);
}

/**
 * @snippet       Добавить артикул поставщика в карточку товара
 */

// -----------------------------------------
// 1. Добавим поле на вкладку "Основные" после цен

add_action('woocommerce_product_options_sku', 'sb_add_vendor_sku_to_products', 5, 0);

function sb_add_vendor_sku_to_products()
{
	woocommerce_wp_text_input(
		array(
			'id' => 'vendor_sku',
			'label' => __('Артикул поставщика', 'woocommerce'),
		)
	);
}

// -----------------------------------------
// 2. Сохранить "Артикул поставщика", как "Custom field"

add_action('save_post_product', 'sb_save_vendor_sku');

function sb_save_vendor_sku($product_id)
{
	global $pagenow, $typenow;
	if ('post.php' !== $pagenow || 'product' !== $typenow) return;
	if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
	if (isset($_POST['vendor_sku'])) {
		if ($_POST['vendor_sku'])
			update_post_meta($product_id, 'vendor_sku', $_POST['vendor_sku']);
	} else delete_post_meta($product_id, 'vendor_sku');
}
//**sku vendor to variable goods */
// 1. Добавим поле на вкладку "variable" после цен
add_action( 'woocommerce_product_after_variable_attributes', 'sb_add_variable_custom_fields', 10, 3 );

function sb_add_variable_custom_fields( $loop, $variation_data, $variation ) {
    woocommerce_wp_text_input( array(
        'id' => 'vendor_sku',
		'label' => __('Артикул поставщика', 'woocommerce'),
        'value' => get_post_meta( $variation->ID, '_product_variable_vendor_sku', true ),
    ) );
}
// 2. Сохранить "Артикул поставщика", как "Custom field"

add_action( 'woocommerce_save_product_variation', 'sb_save_variation_vendor_sku', 10, 2 );

function sb_save_variation_vendor_sku($product_id) {
    global $pagenow, $typenow;
	if ('post.php' !== $pagenow || 'product' !== $typenow) return;
	if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
	if (isset($_POST['vendor_sku'])) {
		if ($_POST['vendor_sku'])
			update_post_meta($product_id, 'vendor_sku', $_POST['vendor_sku']);
	} else delete_post_meta($product_id, 'vendor_sku');
}

//**Enable Site Search SEARCH ANALYTICS */
apply_filters("thaps_enable_ga_site_search_module", "__return_true" );

//**add svg files */
add_filter( 'upload_mimes', 'svg_upload_allow' );

# Добавляет SVG в список разрешенных для загрузки файлов.
function svg_upload_allow( $mimes ) {
	$mimes['svg']  = 'image/svg+xml';

	return $mimes;
}
add_filter( 'wp_check_filetype_and_ext', 'fix_svg_mime_type', 10, 5 );

# Исправление MIME типа для SVG файлов.
function fix_svg_mime_type( $data, $file, $filename, $mimes, $real_mime = '' ){

	// WP 5.1 +
	if( version_compare( $GLOBALS['wp_version'], '5.1.0', '>=' ) ){
		$dosvg = in_array( $real_mime, [ 'image/svg', 'image/svg+xml' ] );
	}
	else {
		$dosvg = ( '.svg' === strtolower( substr( $filename, -4 ) ) );
	}

	// mime тип был обнулен, поправим его
	// а также проверим право пользователя
	if( $dosvg ){

		// разрешим
		if( current_user_can('manage_options') ){

			$data['ext']  = 'svg';
			$data['type'] = 'image/svg+xml';
		}
		// запретим
		else {
			$data['ext']  = false;
			$data['type'] = false;
		}

	}

	return $data;
}
add_filter( 'wp_prepare_attachment_for_js', 'show_svg_in_media_library' );

# Формирует данные для отображения SVG как изображения в медиабиблиотеке.
function show_svg_in_media_library( $response ) {

	if ( $response['mime'] === 'image/svg+xml' ) {

		// С выводом названия файла
		$response['image'] = [
			'src' => $response['url'],
		];
	}

	return $response;
}
//**mistake input password */
function sb_change_default_login_errors(){
	return '<strong>ПОМИЛКА</strong>: Ви помилилися при введенні логіна чи пароля.';
}
 
add_filter( 'login_errors', 'sb_change_default_login_errors' );

if (strpos($_SERVER['REQUEST_URI'], "eval(") ||	strpos($_SERVER['REQUEST_URI'], "CONCAT") || strpos($_SERVER['REQUEST_URI'], "UNION+SELECT") ||	strpos($_SERVER['REQUEST_URI'], "base64")) {
	@header("HTTP/1.1 400 Bad Request");
	@header("Status: 400 Bad Request");
	@header("Connection: Close");
	@exit;
}
## Добавляет ссылку на страницу всех настроек в пункт меню админки "Настройки"
add_action('admin_menu', 'all_settings_link');
function all_settings_link(){
	add_options_page( __('All Settings'), __('All Settings'), 'manage_options', 'options.php?foo' );
}

function bbloomer_shorten_woo_product_title( $title, $id ) {
	if ( is_shop() && get_post_type( $id ) === 'product' ) {
	   return wp_trim_words( $title, 4 ); // last number = words
	} else {
	   return $title;
	}
 }

 

/**
 * @snippet       Add edit cart link @ Checkout
 * @how-to        Get CustomizeWoo.com FREE
 * @author        Rodolfo Melogli
 * @testedwith    WooCommerce 4.1
 * @community     https://businessbloomer.com/club/
 */
 
 add_action( 'woocommerce_checkout_before_order_review', 'bbloomer_edit_cart_checkout' );
 
 function bbloomer_edit_cart_checkout() {
	echo '<a href="' . wc_get_cart_url() . '">Редагувати кошик</a>';
 }
 
/** text load remote**/
add_action('init', function() {
    load_textdomain('wp-optimize', WP_LANG_DIR . '/plugins/wp-optimize-' . get_locale() . '.mo');
});