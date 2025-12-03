<?php
/**********************/
// child style enqueue
/**********************/
function thread_styles(){

    $themeVersion = wp_get_theme()->get('Version');

    // Enqueue our style.css with our own version

    wp_enqueue_style('thread-styles', get_template_directory_uri() . '/style.css',array(), $themeVersion);
}
add_action('wp_enqueue_scripts', 'thread_styles', 100);

add_action( 'admin_enqueue_scripts', function() {
    wp_enqueue_style('thread-admin-css', get_theme_file_uri('/assets/admin.css'), [], '1.0.0');
});

//my own code//
/**
 * @snippet       Remove "Payments" Tab | WordPress Dashboard
 * @tutorial      Get CustomizeWoo.com FREE
 * @author        Rodolfo Melogli, Business Bloomer
 * @compatible    WooCommerce 9
 * @community     https://businessbloomer.com/club/
 */
 
 add_action( 'admin_menu', 'bbloomer_remove_payments_from_wp_sidebar_menu', 9999 );
 
 function bbloomer_remove_payments_from_wp_sidebar_menu() {   
    remove_menu_page( 'admin.php?page=wc-settings&tab=checkout' );
    remove_menu_page( 'admin.php?page=wc-admin&path=/wc-pay-welcome-page' ); 
    remove_menu_page( 'admin.php?page=wc-admin&task=payments' ); 
    remove_menu_page( 'admin.php?page=wc-admin&task=woocommerce-payments' ); 
}
 //*control fields*/
//  add_filter( 'woocommerce_checkout_fields' , 'misha_print_all_fields' );

// function misha_print_all_fields( $fields ) {

// 	//if( !current_user_can( 'manage_options' ) )
// 	//	return; // in case your website is live
// 	echo '<pre>';
// 	print_r( $fields ); // wrap results in pre html tag to make it clearer
// 	exit;
// }

/**
 * @snippet       Shipping Method Description @ WooCommerce Checkout
 */
 
add_action( 'woocommerce_after_shipping_rate', 'sb_shipping_rate_description' );
  
function sb_shipping_rate_description( $method ) {
    if ( $method->id === 'flat_rate:4' ) {
       echo '<p style="
     padding: 10px 10px 20px;
     border: none;
     margin-bottom: 30px;
     text-align: center;
     font-weight: 500;
     color: black;
     margin-top: 30px;
     bottom: 0;
     z-index: 100000;
     background-color: #dcd7e3;
     box-shadow: -10px -10px 20px 4px rgba(0, 0, 0, 0.1), 10px 10px 20px 4px rgba(45, 78, 255, 0.15);
     width: 100%;
     max-width: 1000px"
     > Вартість доставки згідно з тарифами перевізника сплачує покупець при отриманні </p>';
    }
    
}
 
// call to landing -page
// ********************************
add_action('rest_api_init', function() {
    register_rest_route('leads/v1', '/submit', [
        'methods' => 'POST',
        'callback' => 'handle_lead_submission',
        'permission_callback' => '__return_true',
        'args' => [
            'phone' => [
                'required' => true,
                'validate_callback' => function($param) {
                    return preg_match('/^[\d\s\(\)\+\-]{10,20}$/', $param);
                }
            ],
            'lastName' => [
                'required' => true,
                'sanitize_callback' => 'sanitize_text_field'
            ]
        ]
    ]);
});

function handle_lead_submission(WP_REST_Request $request) {
    // 1. Получаем и проверяем параметры
    $phone = $request->get_param('phone');
    $last_name = $request->get_param('lastName');
    $utm_source = $request->get_param('utm_source');
    $page_url = $request->get_param('page_url');

    // 2. Обязательная проверка телефона
    if (empty($phone)) {
        return new WP_Error('validation_error', 'Phone number is required', ['status' => 400]);
    }

    // 3. Защита от спама (пример с reCAPTCHA)
    $recaptcha_token = $request->get_param('recaptcha_token');
    if (!verify_recaptcha($recaptcha_token)) {
        return new WP_Error('spam_detected', 'Recaptcha verification failed', ['status' => 403]);
    }

    // 4. Сохранение данных
    $lead_id = wp_insert_post([
        'post_title' => 'Lead from ' . current_time('d.m.Y H:i'),
        'post_type' => 'lead',
        'post_status' => 'publish',
        'meta_input' => [
            '_lead_phone' => $phone,
            '_lead_name' => $last_name,
            '_utm_source' => $utm_source,
            '_page_url' => $page_url
        ]
    ]);

    // 5. Ответ
    return new WP_REST_Response([
        'success' => true,
        'lead_id' => $lead_id,
        'redirect_url' => home_url('/thank-you')
    ], 200);
}

// Вспомогательная функция для reCAPTCHA
if (!function_exists('verify_recaptcha')) {
    function verify_recaptcha($token) {
        $secret = 'YOUR_RECAPTCHA_SECRET'; // Лучше вынести в настройки
        $response = wp_remote_post('https://www.google.com/recaptcha/api/siteverify', [
            'body' => [
                'secret' => $secret,
                'response' => $token
            ]
        ]);
        
        if (is_wp_error($response)) {
            return false;
        }

        $body = json_decode($response['body']);
        return $body && !empty($body->success);
    }
}

// Регистрация кастомного типа записи
add_action('init', function() {
    register_post_type('lead', [
        'labels' => [
            'name' => __('Leads', 'your-textdomain'),
            'singular_name' => __('Lead', 'your-textdomain')
        ],
        'public' => false,
        'show_ui' => true,
        'capability_type' => 'post',
        'supports' => ['title', 'custom-fields']
    ]);
});