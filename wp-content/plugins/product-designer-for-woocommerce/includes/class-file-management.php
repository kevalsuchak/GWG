<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit ;
}

if ( ! class_exists( 'PDR_File' ) ) {

	class PDR_File {

		public function __construct( $content = '', $filename = '' ) {
			$this->content  = $content ;
			$this->filename = $filename ;
		}

		private function path() {
			$upload_dir   = wp_upload_dir() ;
			$base_dir     = $upload_dir[ 'basedir' ] ;
			$frontend_dir = '/pdr/' ;
			return $base_dir . $frontend_dir ;
		}

		public function create() {
			$content = $this->content ;
			$file    = $this->path() . $this->filename . '.txt' ;
			if ( ! file_exists( $file ) ) {
				$temphandle = @fopen( $file , 'w+' ) ; // @codingStandardsIgnoreLine.
				@fclose( $temphandle ) ; // @codingStandardsIgnoreLine.
				@chmod( $file , FS_CHMOD_FILE ) ; // @codingStandardsIgnoreLine.
			}

			$resource = @fopen( $file , 'a' ) ; // @codingStandardsIgnoreLine.
			if ( $resource ) {
				$result = fwrite( $resource , $content ) ; // @codingStandardsIgnoreLine.
			}
			fclose( $resource ) ;
			return $this->filename ;
		}

		public function update() {
			$this->delete() ;
			$this->create() ;
		}

		public function retrieve() {
			$result   = false ;
			$filename = $this->filename ;
			if ( '' == $filename ) {
				return ;
			}
			$path = $this->path() . $filename . '.txt' ;
			if ( file_exists( $path ) ) {
				$result = file_get_contents( $path ) ;
			}
			return $result ;
		}

		public function delete() {
			$result   = false ;
			$filename = $this->filename ;
			$path     = $this->path() . $filename . '.txt' ;
			if ( file_exists( $path ) ) {
				$result = unlink( $path ) ;
			}
			return $result ;
		}

	}

}
