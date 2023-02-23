<?php
/*
Resources class
woocommerce_purowebservice_resources.php

Copyright (c) 2013-2022 Jamez Picard
*/
class purowebservice_r extends purowebservice_resources
{
    public static function resource($id) {
        switch($id)
        {
            // Main
            case 'method_title': return __('Purolator', 'woocommerce-purolator-webservice');
            case 'method_description' : return __('Shipping method for Purolator. Provides rates and tracking.', 'woocommerce-purolator-webservice');
            case 'method_logo_url': return 'img/purolator.png';
            case 'method_logo_icon': return 'img/purolator.png';
            case 'shipment_icon': return 'img/ship_purolator.png';
            case 'version_url' : return 'https://truemedia.ca/';
            case 'version' : return PUROWEBSERVICE_VERSION;
            // Default
            case 'services_default_unselected' : return array();
            // Label Descriptions
            case 'parcel_services' : return __('(ie. if Ground and Express are same cost, keep Express Service.)', 'woocommerce-purolator-webservice');
            case 'guaranteed_services' : return __('(ie. Ground Parcel will not display, only Express Parcel, etc)', 'woocommerce-purolator-webservice');
            case 'lettermail_default' : return __('Lettermail', 'woocommerce-purolator-webservice');
            case 'margin_currency': return __('Purolator rates are in CAD.  In order to convert to USD, put the exchange rate "to USD" in the exchange rate.', 'woocommerce-purolator-webservice');
            case 'contract_description': return '';
            case 'volumetric_weight_recommend' : return __('(Recommended by Purolator)', 'woocommerce-purolator-webservice');
            // Rate Lookups 
            case 'max_cp_box': return array('length'=>305 , 'width'=> 305, 'height'=>305, 'girth'=> 549, 'weight'=> 68); // from http://www.purolator.com/en/ship-track/supplies/guidelines.page
            case 'volumetric_weight_default': return true;
            // Shipments
            case 'method_website_orders_url': return 'https://www.purolator.com/purolator/resources-and-support/resources/small-business-centre/index.page';
            case 'method_website_account_url': return 'https://www.purolator.com/purolator/resources-and-support/resources/small-business-centre/index.page';
            case 'shipment_country' : return 'CA';
            case 'shipment_country_label' : return 'Canada';
            case 'sender_shipment_countries' : return array('CA'=> 'Canada');
            case 'postalcode_warning': return __('Warning: Postal Code is invalid. Required to be a valid Canadian postal code.', 'woocommerce-purolator-webservice');
            case 'hscode_search_url' : return 'https://www.purolator.com/en/resources-and-support/resources/import-and-export-centre/international-duties-taxes-harmonized-codes.page';
            case 'dropoff_search_url': return 'http://www.purolator.com/DropOffLocator/';
            case 'shipment_payment_onfile' : return __('Credit Card (on file at your Purolator Account)', 'woocommerce-purolator-webservice');
            case 'shipment_payment_onaccount': return __('Account (Your account must be in good standing at Purolator)', 'woocommerce-purolator-webservice');
            case 'shipment_emailupdates' : return  __('Email notifications (Sent by Purolator)', 'woocommerce-purolator-webservice');
            // Display Options
            case 'default_units': return 'cm';
            case 'default_unitweight': return 'kg';
            case 'origin_postal_placeholder' : return 'A1A1A1';
            case 'display_shipmentstab' : return 'purowebservice_hidden';
            case 'tracking_dateonly' : return false;
            case 'shipments_implemented' : return false;
        }
        return '';
    }
}