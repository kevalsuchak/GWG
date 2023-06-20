<?php
/**
 * Custom Update class
 * 
* Copyright (c) 2014-2023 Jamez Picard
*/
class woocommerce_purowebservice_update extends purowebservice_update
{
    /*
     * Constructor
     */
    function __construct( $_api_url, $_slug, $_api_data ) {
        parent::__construct($_api_url, $_slug, $_api_data);
    }
    
    function get_resource($id) {
        return purowebservice_r::resource($id);
    }
}