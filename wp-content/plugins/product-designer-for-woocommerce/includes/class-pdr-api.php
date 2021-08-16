<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit ;
}

if ( ! class_exists( 'PDR_API' ) ) {

	class PDR_API {

		public function __construct( $pdr_id = '', $product_id = '' ) {
			$this->pdr_id     = $pdr_id ;
			$this->product_id = $product_id ;
		}

		public function get_cliparts() {
			$data_cliparts = array() ;
			$featured_args = array(
				'numberposts' => -1 ,
				'post_type'   => 'pdr_cliparts' ,
				'post_status' => 'publish' ,
				'fields'      => 'ids' ,
				'meta_query'  => array(
					array(
						'key'     => 'pdr_featured' ,
						'value'   => 'yes' ,
						'compare' => '=' ,
					)
				) ) ;

			$args = array(
				'numberposts' => -1 ,
				'post_type'   => 'pdr_cliparts' ,
				'post_status' => 'publish' ,
				'fields'      => 'ids' ,
					) ;


			$featured_cliparts = get_posts( $featured_args ) ;
			$cliparts          = get_posts( $args ) ;
			$latest_cliparts   = array_unique( array_filter( array_merge( $featured_cliparts , $cliparts ) ) ) ;

			if ( is_array( $latest_cliparts ) && ! empty( $latest_cliparts ) ) {
				//fetch featured image
				foreach ( $latest_cliparts as $each_clipart ) {

					$data_cliparts[] = pdr_get_clipart( $each_clipart ) ;
				}
			}
			return $data_cliparts ;
		}

		public function get_shapes() {
			$data_shapes = array() ;
			$args        = array(
				'numberposts' => -1 ,
				'post_type'   => 'pdr_shapes' ,
				'post_status' => 'publish' ,
				'fields'      => 'ids'
					) ;
			$get_shapes  = get_posts( $args ) ;
			if ( is_array( $get_shapes ) && ! empty( $get_shapes ) ) {
				foreach ( $get_shapes as $each_shape ) {
					$data_shapes[] = pdr_get_shape( $each_shape ) ;
				}
			}
			return $data_shapes ;
		}

		public function get_templates() {
			$design_templates_data     = array() ;
			$args                      = array(
				'numberposts' => -1 ,
				'post_type'   => 'pdr_design_templates' ,
				'post_status' => 'publish' ,
				'fields'      => 'ids'
					) ;
			$featured_args             = array(
				'numberposts' => -1 ,
				'post_type'   => 'pdr_design_templates' ,
				'post_status' => 'publish' ,
				'fields'      => 'ids' ,
				'meta_query'  => array(
					array(
						'key'     => 'pdr_featured' ,
						'value'   => 'yes' ,
						'compare' => '=' ,
					)
				) ) ;
			$featured_design_templates = get_posts( $featured_args ) ;
			$design_templates          = get_posts( $args ) ;
			$design_templates          = array_unique( array_filter( array_merge( $featured_design_templates , $design_templates ) ) ) ;

			if ( is_array( $design_templates ) && ! empty( $design_templates ) ) {
				foreach ( $design_templates as $design_template ) {
					$design_templates_data[] = pdr_get_design_template( $design_template ) ;
				}
			}

			return $design_templates_data ;
		}

		public function product_base_data() {
			return get_post_meta( $this->pdr_id , 'pdr_rules' , true ) ;
		}

	}

}

