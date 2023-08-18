<?php

/**
 * Plugin Name: Plus Minus button
 * Author:    Sb
 * Version:    1.0
 *
 * Requires at least: 2.5
 * Requires PHP: 5.4
 *
 * License:     GPL2
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 *
 * Network:     "true"
 */

 //1. Show plus minus buttons
  
 add_action( 'woocommerce_after_quantity_input_field', 'sb_display_quantity_plus' );
   
 function sb_display_quantity_plus() {
    echo '<button type="button" class="plus">+</button>';
 }
   
 add_action( 'woocommerce_before_quantity_input_field', 'sb_display_quantity_minus' );
   
 function sb_display_quantity_minus() {
    echo '<button type="button" class="minus">-</button>';
 }
   
 // -------------
 // 2. Trigger update quantity script
   
 add_action( 'wp_footer', 'sb_add_cart_quantity_plus_minus' );
   
 function sb_add_cart_quantity_plus_minus() {
  
    if ( ! is_product() && ! is_cart() ) return;
     
    wc_enqueue_js( "   
            
       $(document).on( 'click', 'button.plus, button.minus', function() {
   
          var qty = $( this ).parent( '.quantity' ).find( '.qty' );
          var val = parseFloat(qty.val());
          var max = parseFloat(qty.attr( 'max' ));
          var min = parseFloat(qty.attr( 'min' ));
          var step = parseFloat(qty.attr( 'step' ));
  
          if ( $( this ).is( '.plus' ) ) {
             if ( max && ( max <= val ) ) {
                qty.val( max ).change();
             } else {
                qty.val( val + step ).change();
             }
          } else {
             if ( min && ( min >= val ) ) {
                qty.val( min ).change();
             } else if ( val > 1 ) {
                qty.val( val - step ).change();
             }
          }
  
       });
         
    " );
 }