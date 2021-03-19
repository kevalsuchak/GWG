<?php
/**
 * My Downloads - Deprecated
 *
 * Shows downloads on the account page.
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/myaccount/my-downloads.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see         https://docs.woocommerce.com/document/template-structure/
 * @author      WooThemes
 * @package     WooCommerce/Templates
 * @version     2.0.0
 * @deprecated  2.6.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

$my_orders_columns = apply_filters( 'woocommerce_my_account_my_orders_columns', array(
	'order-number'  => __( 'Order', 'woocommerce' ),
	'order-date'    => __( 'Item Info', 'woocommerce' ),
	'downloads'    => __( 'Downloads', 'woocommerce' )
	
) );

$customer_orders = get_posts( apply_filters( 'woocommerce_my_account_my_orders_query', array(
	'numberposts' => $order_count,
	'meta_key'    => '_customer_user',
	'meta_value'  => get_current_user_id(),
	'post_type'   => wc_get_order_types( 'view-orders' ),
	'post_status' => array_keys( wc_get_order_statuses() ),
) ) );

if ( $customer_orders ) : ?>

	<h2><?php echo apply_filters( 'woocommerce_my_account_my_orders_title', __( 'Recent orders', 'woocommerce' ) ); ?></h2>

	<table class="shop_table shop_table_responsive my_account_orders">

		<thead>
			<tr>
				<?php foreach ( $my_orders_columns as $column_id => $column_name ) : ?>
					<th class="<?php echo esc_attr( $column_id ); ?>"><span class="nobr"><?php echo esc_html( $column_name ); ?></span></th>
				<?php endforeach; ?>
			</tr>
		</thead>

		<tbody>
			<?php foreach ( $customer_orders as $customer_order ) :
				$order      = wc_get_order( $customer_order );
				$item_count = $order->get_item_count();
				?>
				<tr class="order">
					<?php foreach ( $my_orders_columns as $column_id => $column_name ) : ?>
						<td class="<?php echo esc_attr( $column_id ); ?>" data-title="<?php echo esc_attr( $column_name ); ?>">
							<?php if ( has_action( 'woocommerce_my_account_my_orders_column_' . $column_id ) ) : ?>
								<?php do_action( 'woocommerce_my_account_my_orders_column_' . $column_id, $order ); ?>

							<?php elseif ( 'order-number' === $column_id ) : ?>
								<a href="<?php echo esc_url( $order->get_view_order_url() ); ?>">
									<?php echo _x( '#', 'hash before order number', 'woocommerce' ) . $order->get_order_number(); ?>
								</a>
								
								<?php elseif ( 'downloads' === $column_id ) { 
								
								foreach ($order->get_items() as $item_id => $item ) {
									// Get an instance of corresponding the WC_Product object
									$product        = $item_data->get_product();
                                    $producID       = $product->get_id(); 
									$active_price   = $product->get_price(); // The product active raw price

									$regular_price  = $product->get_sale_price(); // The product raw sale price

									$sale_price     = $product->get_regular_price(); // The product raw regular price

									$product_name   = $item->get_name(); // Get the item name (product name)

									$item_quantity  = $item->get_quantity(); // Get the item quantity

									$item_subtotal  = $item->get_subtotal(); // Get the item line total non discounted

									$item_subto_tax = $item->get_subtotal_tax(); // Get the item line total tax non discounted

									$item_total     = $item->get_total(); // Get the item line total discounted

									$item_total_tax = $item->get_total_tax(); // Get the item line total  tax discounted

									$item_taxes     = $item->get_taxes(); // Get the item taxes array

									$item_tax_class = $item->get_tax_class(); // Get the item tax class

									$item_tax_status= $item->get_tax_status(); // Get the item tax status

									$item_downloads = $item->get_item_downloads(); // Get the item downloads
                                   
									// Displaying this data (to check)
									echo 'Product name: '.$product_name;
									if (CFS()->get('pdf_media_file',$producID)) { ?>           
                                    <p class="specification_pdf"><a href="<?php echo CFS()->get('pdf_media_file',$producID); ?>" target="_blank" class="btn pdf-btn">Product Specifications</a></p>                
            <?php }
}
 }?>
								
								
								

							<?php endif; ?>
						</td>
					<?php endforeach; ?>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
<?php endif; ?>
