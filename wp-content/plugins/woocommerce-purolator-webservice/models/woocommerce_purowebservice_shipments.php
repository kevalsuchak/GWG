<?php
/*
 Shipments (Order Details page)
woocommerce_purowebservice_shipments.php

Copyright (c) 2013-2016 Jamez Picard

*/
class woocommerce_purowebservice_shipments extends purowebservice_shipments
{	
    
    public function get_resource($id) {
        return purowebservice_r::resource($id);
    }
	
    /*
     * API function for Creating Corporate shipments
     */
	public function create_nc_shipment($shipment, $order, $package_index, $sender) {
	    return 'Not implemented';
		
	}
	
	
	/*
	 * Api function to retrieve PDF shipping label.
	 */
	public function get_shipping_label($id, $label_url, $type = "pdf") {
	    return 'Not implemented';
	}
	
	
	/*
	 * Api function for refunding Corporate shipments
	 */
	public function nc_shipment_getdetails($shipment) {
	    return 'Not implemented';
	}
	
	/*
	 * Api function for refunding non-contract shipments
	 */
	public function nc_shipment_refund($refund_url, $shipment_email) {
	    return 'Not implemented';

	}
	
	
	/*
	 * Contact Shipments!
	 */
	/*
	 * API function for Creating Contract shipments
	 */
	public function create_ct_shipment($shipment, $order, $package_index, $sender, $mode) {
	    // Add Token.
	    return $this->create_nc_shipment($shipment, $order, $package_index, $sender);
	}
	
	/*
	 * Function to get receipt details from contract shipments
	 */
	public function ct_shipment_getdetails($shipment){
	   return $this->nc_shipment_getdetails($shipment);
	}
	
	/*
	 * Api function for retrieving Manifest report/document
	 */
	function get_manifest() {
		// Get Manifest from WebService.
	}
}