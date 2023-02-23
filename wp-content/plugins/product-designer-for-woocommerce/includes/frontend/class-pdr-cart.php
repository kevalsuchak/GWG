<?php

/**
 *  Handles the cart.
 * */
if ( ! defined( 'ABSPATH' ) ) {
	exit ; // Exit if accessed directly.
}
if ( ! class_exists( 'PDR_Cart' ) ) {

	/**
	 * Class.
	 * */
	class PDR_Cart {

		/**
		 * Class Initialization.
		 * */
		public static function init() {

			// May be get the custom itme data in the cart.
			add_action( 'woocommerce_get_item_data' , array( __CLASS__ , 'maybe_get_custom_item_data' ) , 10 , 2 ) ;
			// Alter the product price based on product customizer.
			add_action( 'woocommerce_before_calculate_totals' , array( __CLASS__ , 'set_price' ) , 1 , 1 ) ;
			// Alter the cart item thumbnail.
			add_filter( 'woocommerce_cart_item_thumbnail' , array( __CLASS__ , 'alter_cart_item_thumbnail' ) , 10 , 3 ) ;
			// Alter the cart item thumbnail.
			add_filter( 'woocommerce_cart_item_name' , array( __CLASS__ , 'alter_cart_item_name' ) , 10 , 3 ) ;
			// Remove Files from server upon cart item delete
			//add_action( 'woocommerce_remove_cart_item' , array( __CLASS__ , 'remove_file_from_server' ) , 10 , 2 ) ;
		}

		/**
		 * May be get the custom item data in the cart.
		 * 
		 * @return array
		 * */
		public static function maybe_get_custom_item_data( $item_data, $cart_item ) {

			if ( ! isset( $cart_item[ 'pdr_product_designer' ] ) ) {
				return $item_data ;
			}

			$item_data = pdr_attributes_in_readable_format( $item_data , $cart_item[ 'pdr_product_designer' ][ 'product_base_id' ] , $cart_item[ 'pdr_product_designer' ][ 'data' ] ) ;



			return $item_data ;
		}

		/**
		 * Alter the product price based on customizer.
		 * 
		 * @return void.
		 */
		public static function set_price( $cart_object ) {

			foreach ( $cart_object->cart_contents as $cart_item_key => $value ) {
				if ( ! isset( $value[ 'pdr_product_designer' ] ) ) {
					continue ;
				}

				$value[ 'data' ]->set_price( $value[ 'pdr_product_designer' ][ 'price' ] ) ;
			}
		}

		/**
		 * Alter the cart item thumbnail.
		 * 
		 * @return mixed
		 * */
		public static function alter_cart_item_thumbnail( $thumbnail, $cart_item, $cart_item_key ) {

			if ( ! isset( $cart_item[ 'pdr_product_designer' ] ) ) {
				return $thumbnail ;
			}
			$pdr_thumbnail = $thumbnail ;
			$width         = get_option( 'pdr_thumbnail_width' , '80' ) ;
			$height        = get_option( 'pdr_thumbnail_height' , '80' ) ;
			$image_data    = $cart_item[ 'pdr_product_designer' ][ 'img_url' ] ; //get image file name;
			$bg            = isset( $cart_item[ 'pdr_product_designer' ][ 'bg' ] ) ? $cart_item[ 'pdr_product_designer' ][ 'bg' ] : '' ;

			$file_api   = new PDR_File( '' , $image_data ) ;
			$image_data = $file_api->retrieve() ;
			if ( $image_data ) {
				$pdr_thumbnail = '<div class="pdr-cart-thumbnail">' ;
				$image_data    = json_decode( $image_data , true , JSON_UNESCAPED_SLASHES ) ;

				if ( is_array( $image_data ) && ! empty( $image_data ) ) {
					foreach ( $image_data as $each_view => $each_url ) {
						$pdr_thumbnail .= '<img style="background:' . $bg . '; border-radius: 0px;" src="' . $each_url . '" width="' . esc_attr( $width ) . 'px" height="' . esc_attr( $height ) . 'px"/>' ;
					}
				}
				$pdr_thumbnail .= '</div>' ;
			}



			return $pdr_thumbnail ;
		}

		/**
		 * Alter the cart item name.
		 * 
		 * @return mixed
		 * */
		public static function alter_cart_item_name( $name, $cart_item, $cart_item_key ) {

			if ( ! isset( $cart_item[ 'pdr_product_designer' ] ) ) {
				return $name ;
			}

			if ( ! is_cart() ) {
				return $name ;
			}

			if ( '2' == get_option( 'pdr_product_customization_info_cart' ) ) {
				return $name ;
			}

			$product_id        = ! empty( $cart_item[ 'variation_id' ] ) ? $cart_item[ 'variation_id' ] : $cart_item[ 'product_id' ] ;
			$url               = get_permalink( get_option( 'pdr_product_designer_page_id' ) ) ;
			$design_editor_url = add_query_arg( array( 'product_id' => $product_id , 'pdr_id' => $cart_item[ 'pdr_product_designer' ][ 'product_base_id' ] , 'cart_id' => $cart_item[ 'pdr_product_designer' ][ 'canvas_data' ] , 'cart_item' => $cart_item_key ) , $url ) ;

			$pdr_name = '<div class="pdr-cart-item-name">' ;
			$pdr_name .= '<a href="' . esc_url( $design_editor_url ) . '" class="pdr-cart-item-edit-design">' . esc_html__( 'Edit Design' , 'product-designer-for-woocommerce' ) . '</a>' ;
			$pdr_name .= '</div>' ;

			return $name . $pdr_name ;
		}

		/**
		 * Remove File from Server
		 * 
		 * @return null;
		 */
		public static function remove_file_from_server( $cart_item_key, $instance ) {
			$cart_item = $instance->cart_contents[ $cart_item_key ] ;
			if ( isset( $cart_item[ 'pdr_product_designer' ] ) ) {
				$image_data = $cart_item[ 'pdr_product_designer' ][ 'img_url' ] ; //get image file name;
				$canvas_obj = $cart_item[ 'pdr_product_designer' ][ 'canvas_data' ] ; //get canvas file name;
				$file_api   = new PDR_File( '' , $image_data ) ;
				$file_api->delete() ;
				$file_api   = new PDR_File( '' , $canvas_obj ) ;
				$file_api->delete() ;
			}
		} 

	}

	PDR_Cart::init() ;
}
