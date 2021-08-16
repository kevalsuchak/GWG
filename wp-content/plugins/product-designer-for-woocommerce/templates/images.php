<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit ;
}
?>
<div class="cliparts-image-container">
	<div class="pdr-custom-image-container">
		<a class="ui green label"><?php echo wp_kses_post( wc_price( $price ) ) ; ?></a>
		<input data-price="<?php echo esc_attr( $price ) ; ?>"  type="file" id="pdr-image-file">
	</div>
</div>
