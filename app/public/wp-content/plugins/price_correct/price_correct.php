<?php
/**
 * @version 1.0.1
 * */
/* Plugin Name: price-correct WC
Description: change currency,change "sale", add buttom "delete", 
Author: Serg Bard
 */




/**change currency from to grn */
add_filter('woocommerce_currencies', 'add_my_currency');
function add_my_currency($currencies)
{

	$currencies['UAH'] = __('Українська гривня', 'woocommerce');

	return $currencies;
}

add_filter('woocommerce_currency_symbol', 'add_my_currency_symbol', 10, 2);

function add_my_currency_symbol($currency_symbol, $currency)
{

	switch ($currency) {

		case 'UAH':
			$currency_symbol = 'грн';
			break;
	}
	return $currency_symbol;
}
/**  delete sale and change to Akcia */
add_filter('woocommerce_sale_flash', 'my_custom_sale_flash', 10, 3);
function my_custom_sale_flash($text, $post, $_product)
{
	return '
<div class="callout badge badge-circle">
<div class="badge-inner secondary on-sale">
<span class="onsale">  Акція! 
</span>
</div>
</div>

';
}

 /* Add a button to remove from the cart */   

 function empty_cart_button(){ ?>

    <a class="button alt" href="?empty-cart=true">Очистити кошик</a>
    
    <?php  }
    
          add_action("woocommerce_cart_actions", "empty_cart_button");
          function   empty_cart(){

            if(isset($_GET['empty-cart'])):
            
                global $woocommerce;
            
                $woocommerce->cart->empty_cart();
            
            endif;
            
            }
            
            add_action("init", "empty_cart");

            // error messages*/

add_action( 'wp_enqueue_scripts', 'true_checkout_error_fade_out', 25 );
 
function true_checkout_error_fade_out() {
 
	// если находимся не на странице оформления заказа, то ничего не делаем
	if( ! is_checkout() ) {
		return;
	}
 
	// по желанию можете проверять страницу оплаты заказа из личного кабинета
	if( is_wc_endpoint_url( 'order-pay' ) ) {
		return;
	}
 
	wc_enqueue_js( "
		$( document.body ).on( 'checkout_error', function(){
			setTimeout( function(){
				$('.woocommerce-error').fadeOut( 600 );
			}, 6000);
		})
	" );
 
}
/** сообщение о добавлении товара в корзину */

add_filter( 'wc_add_to_cart_message_html', 'tovar_v_korzine_new', 10, 3 );
 
function tovar_v_korzine_new( $message, $products, $show_qty ) {
 
	$message = 'Вітаю! ';
 
	if( 1 < count( $products ) ) {
		$message .= 'товари';
		$iteration = 0;
		foreach( $products as $product_id => $qty ) {
 
			$iteration++;
			if( $iteration == count( $products ) ) {
				$message .= 'i &laquo;' . get_the_title( $product_id ) . '&raquo;';
			} else {
				$message .= '&laquo;' . get_the_title( $product_id ) . '&raquo;, ';
			}
 
		}
		$message .= ' у вашому кошику!';
	} else {
		$products = array_keys( $products );
		$message .= '&laquo;' . get_the_title( $products[0] ) . '&raquo; у вашому кошику!';
	}
 
	return $message;
}
// для страницы самого товара
add_filter( 'woocommerce_product_single_add_to_cart_text', 'single_product_btn_text' );
 
function single_product_btn_text( $text ) {
 
	if( WC()->cart->find_product_in_cart( WC()->cart->generate_cart_id( get_the_ID() ) ) ) {
		$text = 'Вже у кошику, додати знову?';
	}
 
	return $text;
 
}
 
// для страниц каталога товаров, категорий товаров и т д
add_filter( 'woocommerce_product_add_to_cart_text', 'product_btn_text', 20, 2 );
 
function product_btn_text( $text, $product ) {
 
	if( 
	   $product->is_type( 'simple' )
	   && $product->is_purchasable()
	   && $product->is_in_stock()
	   && WC()->cart->find_product_in_cart( WC()->cart->generate_cart_id( $product->get_id() ) )
	) {
 
		$text = 'Вже у кошику, додати знову?';
 
	}
 
	return $text;
 
}


//don't link img to img/
add_filter( 'the_content', 'del_image_link' );
function del_image_link( $content ) {
 $content =
 preg_replace(array('{<a[^>]*><img}','{/></a>}'), array('<img','/>'), $content);
 return $content;
}
/**add  'Можливо вам буде цікаво' search form */
   
add_action( 'woocommerce_no_products_found', 'true_products_on_no_products_found', 25 );
 
function true_products_on_no_products_found() {
	echo '<h2>Можливо вам буде цікаво</h2>';
	echo do_shortcode( '[recent_products per_page="4"]' );
}
//**remove mistake of enter to wordpress */
function no_wordpress_errors(){
    return 'Something is wrong!';
  }
  add_filter( 'login_errors', 'no_wordpress_errors' );

// Скрыть категорию Uncategorized со страницы магазина
add_filter( 'get_terms', 'ts_get_subcategory_terms', 10, 3 );
function ts_get_subcategory_terms( $terms, $taxonomies, $args ) {
  $new_terms = array();
	if ( in_array( 'product_cat', $taxonomies ) && ! is_admin() &&is_shop() ) {
		foreach( $terms as $key => $term ) {
			if ( !in_array( $term->slug, array( 'uncategorized' ) ) ) { //ваш слаг категории
				$new_terms[] = $term;
			}
		}
	$terms = $new_terms;
	}
	return $terms;
}

/**Change the breadcrumb home text from 'Home' to 'Магазин'*/
add_filter( 'open_breadcrumb_trail_labels', 'axio_change_breadcrumb_home_text' );
function axio_change_breadcrumb_home_text( $defaults ) {
   // Change the breadcrumb home text from 'Home' to 'Магазин'
   $defaults['home'] = 'Головна';
   return $defaults;
}
//**text variable goods */
add_filter( 'woocommerce_product_add_to_cart_text', 'sb_variable_button_text', 25 );
 
function sb_variable_button_text( $text ) {
 
	global $product;
	if ( $product->is_type( 'variable' ) ) { // если вариативный товар
		$text = $product->is_purchasable() ? 'Виберіть пакування...' : 'Подробнее';
	}
	return $text;
 
}
//**sort by stock */
add_filter( 'woocommerce_get_catalog_ordering_args', 'sb_sort_by_stock', 25 );
 
function sb_sort_by_stock( $args ) {
 
	$args[ 'meta_key' ] = '_stock_status';
	$args[ 'orderby' ] = 'meta_value';
	$args[ 'order' ] = 'ASC';
 
	return $args;
 
}
/*
 * Добавление опции сортировки
 */
add_filter( 'woocommerce_default_catalog_orderby_options', 'sb_new_orderby_option', 25 );
add_filter( 'woocommerce_catalog_orderby', 'sb_new_orderby_option', 25 );
 
function sb_new_orderby_option( $sortby ) {
	$sortby[ 'vnalichii' ] = 'Спочатку товари в наявності';
	return $sortby;
}
 
