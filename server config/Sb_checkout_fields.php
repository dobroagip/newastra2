<?php
/*
 * Plugin Name: Sb_checkout_fields
 * Plugin URI:  
 * Description: remove and add new  fields of checkout page 
 * Version: 1.0.1
 * Author: SergBard
 * Author URI: 
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 *
 * Text Domain: SB
 * Domain Path: /languages
 *
 * Network: true
 */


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



 //*delete fields from checkpot*/

 add_filter('woocommerce_checkout_fields', 'remove_checkout_fields');
function remove_checkout_fields($fields)
{
	unset($fields['billing']['billing_company']);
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

add_filter('woocommerce_checkout_fields', 'sb_add_company_and__EDRPOU_fields');

function sb_add_company_and__EDRPOU_fields($fields)
{

	// Add New Fields

	$fields['billing']['billing_company1'] = array(
		'label'     => 'Компанія',
		'placeholder'   => 'Компанія',
		'priority' => 50,
		'required'  => false,
		'autocomplete' => " organization",
		'clear'     => true
	);

	$fields['billing']['billing_EDRPOU'] = array(
		'label'     => 'ЄДРПОУ',
		'placeholder'   => 'ЄДРПОУ',
		'priority' => 60,
		'required'  => false,
		'clear'     => true
	);
	$fields['billing']['billing_city'] = array(
		'label'     => 'Населений пункт',
		'placeholder'   => 'Місто або населений пункт',
		'priority' => 30,
		'required'  => true,
		'autocomplete' => " home city",
		'clear'     => true
	);
	$fields['billing']['billing_warehouses'] = array(
		'label'     => 'Відділення',
		'placeholder'   => 'Відділення',
		'priority' => 40,
		'required'  => true,
		'autocomplete' => "off",
		'clear'     => true
	);
	return $fields;

	add_filter('woocommerce_order_formatted_billing_address', 'sb_default_billing_address_fields', 10, 2);

	function sb_default_billing_address_fields($fields, $order)
	{
		$fields['billing_company1'] = get_post_meta($order->get_id(), 'Компанія', true);
		$fields['billing_EDRPOU'] = get_post_meta($order->get_id(), 'ЄДРПОУ', true);
		$fields['billing_city'] = get_post_meta($order->get_id(), 'Населений пункт', true);
		$fields['billing_warehouses'] = get_post_meta($order->get_id(), 'Відділення', true);

		return $fields;
	}
}
// Create 'replacements' for new Address Fields

add_filter('woocommerce_formatted_address_replacements', 'add_new_replacement_fields', 10, 2);

function add_new_replacement_fields($replacements, $address)
{
	$replacements['{billing_company1}'] = isset($address['billing_company1']) ? $address['billing_company1'] : '';
	$replacements['{billing_EDRPOU}'] = isset($address['billing_EDRPOU']) ? $address['billing_EDRPOU'] : '';
	$replacements['{billing_city}'] = isset($address['billing_city']) ? $address['billing_city'] : '';
	$replacements['{billing_warehouses}'] = isset($address['billing_warehouses']) ? $address['billing_warehouses'] : '';
	return $replacements;
}
add_action( 'woocommerce_checkout_update_order_meta', 'sb_save_field', 25 );
 
function sb_save_field( $order_id ){
 
	if( ! empty( $_POST[ 'billing_company1' ] ) ) {
		update_post_meta( $order_id, 'billing_company1', sanitize_text_field( $_POST[ 'billing_company1' ] ) );
	}
	if( ! empty( $_POST[ 'billing_EDRPOU' ] ) ) {
		update_post_meta( $order_id, 'billing_EDRPOU', sanitize_text_field( $_POST[ 'billing_EDRPOU' ] ) );
	}
	if( ! empty( $_POST[ 'billing_city' ] ) ) {
		update_post_meta( $order_id, 'billing_city', sanitize_text_field( $_POST[ 'billing_city' ] ) );
	}
	if( ! empty( $_POST[ 'billing_warehouses' ] ) ) {
		update_post_meta( $order_id, 'billing_warehouses', sanitize_text_field( $_POST[ 'billing_warehouses' ] ) );
	}
 
}
//**print new field in admin bar */
add_action( 'woocommerce_admin_order_data_after_billing_address', 'sb_print_editable_field_value', 25 );
 
function sb_print_editable_field_value( $order ){
 
	$method = get_post_meta( $order->get_id(), 'billing_company1', true );
 
	echo '<div class="address">
		<p' . ( ! $method ? ' class="none_set"' : '' ) . '>
			<strong>Предприятие:</strong>
			' . ( $method ? $method : 'Не указан.' ) . '
		</p>
	</div>
	<div class="edit_address">';
	woocommerce_wp_select( array(
		'id' => 'billing_company1',
		'label' => 'Предприятие:',
		'wrapper_class' => 'form-field-wide',
		'value' => $method,
	) );
	echo '</div>';
 
} 
// **safe */
add_action( 'woocommerce_process_shop_order_meta', 'sb_save_billing_details' );
 
function sb_save_billing_details( $order_id ){
	update_post_meta( $order_id, 'billing_company1', wc_clean( $_POST[ 'billing_company1' ] ) );
}
//**edrpou */
add_action( 'woocommerce_admin_order_data_after_billing_address', 'sb_print_field_value', 30 );
 
function sb_print_field_value( $order ) {
 
	if( $method = get_post_meta( $order->get_id(), 'billing_EDRPOU', true ) ) {
		echo '<p><strong>"EDRPOU:</strong><br>' . esc_html( $method ) . '</p>';
	}
}
//**shipping fields */
add_action( 'woocommerce_admin_order_data_after_shipping_address', 'sb_print_shipping_field_value', 35 );
 
function sb_print_shipping_field_value( $order ) {
	if( $method = get_post_meta( $order->get_id(), 'billing_city', true ) ) {
	echo '<p><strong>"SHIPPING CITY:</strong><br>' . esc_html( $method ) . '</p>';
	} 
	if( $method = get_post_meta( $order->get_id(), 'billing_warehouses', true ) ) {
	echo '<p><strong>"warehouses:</strong><br>' . esc_html( $method ) . '</p>';
	}
}

//* change format phone*/
add_filter('woocommerce_checkout_fields', 'sb_checkout_phone_ua_format');

function sb_checkout_phone_ua_format($fields)
{
	$fields['billing']['billing_phone']['placeholder'] = '+38';
	$fields['billing']['billing_phone']['maxlength'] = 13; // +38 067 667 55 44 is 12 chars long
	return $fields;
}

/**
 * @snippet       order-notice of delivery
 */
function sb_shipping_method_notice($desc = '')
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

add_action('woocommerce_after_shipping_rate', 'sb_action_after_shipping_rate', 20, 2);

function sb_action_after_shipping_rate($method, $index)
{

	// Переменная для сообщения
	$notice = '';

	// Если корзина, то ничего не выводим
	// if ( is_cart() ) {
	// 	return;
	// }

	// Получаем выбранный метод
	$chosen_methods = WC()->session->get('chosen_shipping_methods');

	if ('flat_rate:7' === $chosen_methods[0] && 'flat_rate:7' === $method->id) {
		// Сообщение для конкретного способа доставки
		$notice = 'Вартість доставки:сплачує покупець при отриманні згідно з тарифами перевізника ';

		// Вывод сообщения.
		sb_shipping_method_notice($notice);
	}
	if ('free_shipping:1' === $chosen_methods[0] && 'free_shipping:1' === $method->id) {
		$notice = '  Доставка  здійснюється за  наш рахунок ';
		sb_shipping_method_notice($notice);
	}
}
