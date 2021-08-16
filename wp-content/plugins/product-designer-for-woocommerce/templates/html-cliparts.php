<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit ;
}
if ( pdr_check_is_array( $cliparts ) ) {
	foreach ( $cliparts as $clipart ) {
		?>
		<div class="cliparts-thumbnail">
			<div class="ui image">
				<a class="ui green right ribbon label"><?php echo wp_kses_post( $clipart->get_price() ? wc_price( esc_attr( $clipart->get_price() ) ) : wc_price( 0 )  ) ; ?></a>
				<img class="clipart-thumbnail-image" src="<?php echo esc_url( $clipart->get_thumbnail_url() ) ; ?>" data-thumbnail_id ="<?php echo esc_attr( $clipart->get_thumbnail_id() ) ; ?>" data-price="<?php echo esc_attr( $clipart->get_price() ) ; ?>"/>
			</div>
		</div>
		<?php
	}
}
