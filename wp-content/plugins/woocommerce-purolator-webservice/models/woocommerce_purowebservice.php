<?php
/*
 Main Purolator Webserivce Class
 woocommerce_purowebservice.php

Copyright (c) 2014-2022 Jamez Picard

*/
class woocommerce_purowebservice extends purowebservice_shippingmethod
{
    
    /*
     * Displays for labels/text.
     */
    public function get_resource($id) {
        return purowebservice_r::resource($id);
    }
    
    		
		
	/*
	 * Defined Services
	*/
	function init_available_services() {
		$this->available_services = array(
				'PurolatorGround'=>__('Purolator Ground', 'woocommerce-purolator-webservice'),
				'PurolatorGround9AM'=>__('Purolator Ground 9AM', 'woocommerce-purolator-webservice'),
				'PurolatorGround10:30AM'=>__('Purolator Ground 10:30AM', 'woocommerce-purolator-webservice'),
				'PurolatorGroundEvening'=>__('Purolator Ground Evening', 'woocommerce-purolator-webservice'),
				'PurolatorExpress'=>__('Purolator Express', 'woocommerce-purolator-webservice'),
				'PurolatorExpress9AM'=>__('Purolator Express 9AM', 'woocommerce-purolator-webservice'),
				'PurolatorExpress10:30AM'=>__('Purolator Express 10:30AM', 'woocommerce-purolator-webservice'),
				'PurolatorExpressEvening'=>__('Purolator Express Evening', 'woocommerce-purolator-webservice'),
				'PurolatorExpressEnvelope9AM'=>__('Purolator Express Envelope 9AM', 'woocommerce-purolator-webservice'),
				'PurolatorExpressEnvelope10:30AM'=>__('Purolator Envelope 10:30AM', 'woocommerce-purolator-webservice'),
				'PurolatorExpressEnvelope'=>__('Purolator Express Envelope', 'woocommerce-purolator-webservice'),
				'PurolatorExpressEnvelopeEvening'=>__('Purolator Envelope Evening', 'woocommerce-purolator-webservice'),
				'PurolatorExpressPack'=>__('Purolator Express Pack', 'woocommerce-purolator-webservice'),
				'PurolatorExpressPack9AM'=>__('Purolator Express Pack 9AM', 'woocommerce-purolator-webservice'),
				'PurolatorExpressPack10:30AM'=>__('Purolator Express Pack 10:30AM', 'woocommerce-purolator-webservice'),
				'PurolatorExpressPackEvening'=>__('Purolator Express Pack Evening', 'woocommerce-purolator-webservice'),
				'PurolatorExpressBox9AM'=>__('Purolator Express Box 9AM', 'woocommerce-purolator-webservice'),
				'PurolatorExpressBox10:30AM'=>__('Purolator Express Box 10:30AM', 'woocommerce-purolator-webservice'),
				'PurolatorExpressBox'=>__('Purolator Express Box', 'woocommerce-purolator-webservice'),
				'PurolatorExpressBoxEvening'=>__('Purolator Express Box Evening', 'woocommerce-purolator-webservice'),

				'PurolatorGroundU.S.'=>__('Purolator Ground U.S.', 'woocommerce-purolator-webservice'),
				'PurolatorExpressU.S.'=>__('Purolator Express U.S.', 'woocommerce-purolator-webservice'),
				'PurolatorExpressU.S.9AM'=>__('Purolator Express U.S. 9AM', 'woocommerce-purolator-webservice'),
				'PurolatorExpressU.S.10:30AM'=>__('Purolator Express U.S. 10:30AM', 'woocommerce-purolator-webservice'),
				'PurolatorExpressU.S.12:00'=>__('Purolator Express U.S. 12:00PM', 'woocommerce-purolator-webservice'),
				'PurolatorExpressEnvelopeU.S.'=>__('Purolator Express Envelope U.S.', 'woocommerce-purolator-webservice'),
				'PurolatorExpressU.S.Envelope9AM'=>__('Purolator Express U.S. Envelope 9AM', 'woocommerce-purolator-webservice'),
				'PurolatorExpressU.S.Envelope10:30AM'=>__('Purolator U.S. Envelope 10:30AM', 'woocommerce-purolator-webservice'),
				'PurolatorExpressU.S.Envelope12:00'=>__('Purolator U.S. Envelope 12:00PM', 'woocommerce-purolator-webservice'),
				'PurolatorExpressPackU.S.'=>__('Purolator Express Pack U.S.', 'woocommerce-purolator-webservice'),
				'PurolatorExpressU.S.Pack9AM'=>__('Purolator Express U.S. Pack 9AM', 'woocommerce-purolator-webservice'),
				'PurolatorExpressU.S.Pack10:30AM'=>__('Purolator Express U.S. Pack 10:30AM', 'woocommerce-purolator-webservice'),
				'PurolatorExpressU.S.Pack12:00'=>__('Purolator Express U.S. Pack12:00PM', 'woocommerce-purolator-webservice'),
				'PurolatorExpressBoxU.S.'=>__('Purolator Express Box U.S.', 'woocommerce-purolator-webservice'),
				'PurolatorExpressU.S.Box9AM'=>__('Purolator Express U.S. Box 9AM', 'woocommerce-purolator-webservice'),
				'PurolatorExpressU.S.Box10:30AM'=>__('Purolator Express U.S. Box 10:30AM', 'woocommerce-purolator-webservice'),
				'PurolatorExpressU.S.Box12:00'=>__('Purolator Express U.S. Box 12:00PM', 'woocommerce-purolator-webservice'),
				
				'PurolatorExpressInternational'=>__('Purolator Express International', 'woocommerce-purolator-webservice'),
				'PurolatorExpressInternational9AM'=>__('Purolator Express International 9AM', 'woocommerce-purolator-webservice'),
				'PurolatorExpressInternational10:30AM'=>__('Purolator Express International 10:30AM', 'woocommerce-purolator-webservice'),
				'PurolatorExpressInternational12:00'=>__('Purolator Express International 12:00PM', 'woocommerce-purolator-webservice'),
				'PurolatorExpressEnvelopeInternational'=>__('Purolator Express Envelope International', 'woocommerce-purolator-webservice'),
				'PurolatorExpressInternationalEnvelope9AM'=>__('Purolator Express International Envelope 9AM', 'woocommerce-purolator-webservice'),
				'PurolatorExpressInternationalEnvelope10:30AM'=>__('Purolator Express International Envelope 10:30AM', 'woocommerce-purolator-webservice'),
				'PurolatorExpressInternationalEnvelope12:00'=>__('Purolator Express International Envelope 12:00PM', 'woocommerce-purolator-webservice'),
				'PurolatorExpressPackInternational'=>__('Purolator Express Pack International', 'woocommerce-purolator-webservice'),
				'PurolatorExpressInternationalPack9AM'=>__('Purolator Express International Pack 9AM', 'woocommerce-purolator-webservice'),
				'PurolatorExpressInternationalPack10:30AM'=>__('Purolator Express International Pack 10:30AM', 'woocommerce-purolator-webservice'),
				'PurolatorExpressInternationalPack12:00'=>__('Purolator Express International Pack 12:00PM', 'woocommerce-purolator-webservice'),
				'PurolatorExpressBoxInternational'=>__('Purolator Express Box International', 'woocommerce-purolator-webservice'),
				'PurolatorExpressInternationalBox9AM'=>__('Purolator Express International Box 9AM', 'woocommerce-purolator-webservice'),
				'PurolatorExpressInternationalBox10:30AM'=>__('Purolator Express International Box 10:30AM', 'woocommerce-purolator-webservice'),
				'PurolatorExpressInternationalBox12:00'=>__('Purolator Express International Box 12:00PM', 'woocommerce-purolator-webservice'),
		);
		
		$this->packagetypes = array(
		    'CustomerPackaging'=>__('Customer Packaging (Default)', 'woocommerce-purolator-webservice'),
		    'ExpressEnvelope'=>__('Express Envelope', 'woocommerce-purolator-webservice'),
		    'ExpressPack'=>__('Express Pack', 'woocommerce-purolator-webservice'),
		    'ExpressBox' => __('Express Box', 'woocommerce-purolator-webservice')
		);
	}
	
	
	
	/**
	 * Provides translated Service Name
	 * @param string $serviceId
	 * @return string
	 */
	function get_service_name($serviceId){
		if (isset($this->available_services[$serviceId])){
			return $this->available_services[$serviceId];
		}
		return $serviceId;
	}

	// Helps group services.
	function get_destination_from_service($service_code){
		if (!empty($service_code)) {
			if (stristr($service_code,'U.S.') !== false) {
				return __('USA', 'woocommerce-purolator-webservice');
			} else if (stristr($service_code,'International') !== false){
				return __('International', 'woocommerce-purolator-webservice');
			} else {
				return __('Canada', 'woocommerce-purolator-webservice');
			}
		}
		return '';
	}
	
	/*
	 * Return 2-char Country Code (CA, US, ZZ) ZZ is international from Service code.
	 */
	public function get_destination_country_code_from_service($service_code){
	    if (!empty($service_code)) {
	        if (stristr($service_code,'U.S.') !== false) {
	             return 'US'; // USA
	        } else if (stristr($service_code,'International') !== false){
	            return 'ZZ'; // International
	        } else {
	            return 'CA'; // Canada
	        }
	    }
	    return '';
	}
	
	
	// Helps group services.
	function get_css_class_package_type($service_code){
		if (!empty($service_code) && stristr($service_code,'Express') !== false) {
			if (stristr($service_code,'Envelope') !== false) {
				return 'purowebservice-package purowebservice-envelope';
			} else if (stristr($service_code,'Pack') !== false){
				return 'purowebservice-package purowebservice-pack';
			} else if (stristr($service_code,'Box') !== false){
				return 'purowebservice-package purowebservice-box';
			}
		}
		return '';
	}
	
	
	// Purolator API rates lookup function
	function get_rates($dest_country, $dest_state, $dest_city, $dest_postal_code, $weight_kg, $length, $width, $height, $limit_services = array(), $add_options = null, $price_details = null) {
	    
	    $rates = array();
	    
	    $is_international = ($dest_country != 'CA');

        $username = ($this->options->mode=='live') ? $this->options->api_user : $this->options->api_dev_user;
		$password = ($this->options->mode=='live') ? $this->options->api_key  : $this->options->api_dev_key;

		// REST URL
		$service_url = ($this->options->mode=='live') ? 'https://webservices.purolator.com/EWS/V2/Estimating/EstimatingService.asmx' : 'https://devwebservices.purolator.com/EWS/V2/Estimating/EstimatingService.asmx'; // dev. 

		// Available services
		$services = $this->services;

		// if $services param is set, only request services within this array.
		if (!empty($limit_services) && is_array($limit_services) && count($limit_services) > 0) {
		    $services = $limit_services;
		}

		// Has Services flag (Services are enabled)
		$has_services = (count($services)>0);

		$xmlRequest =  new SimpleXMLElement(<<<XML
<?xml version="1.0" encoding="utf-8"?>
<soap:Envelope xmlns:soap="http://schemas.xmlsoap.org/soap/envelope/" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xmlns:xsd="http://www.w3.org/2001/XMLSchema">
<soap:Header><RequestContext xmlns="http://purolator.com/pws/datatypes/v2"><Version>2.0</Version><Language>en</Language><GroupID></GroupID><RequestReference></RequestReference><UserToken xsi:nil="true" /></RequestContext></soap:Header>
<soap:Body><GetQuickEstimateRequest xmlns="http://purolator.com/pws/datatypes/v2"><BillingAccountNumber></BillingAccountNumber><SenderPostalCode></SenderPostalCode><ReceiverAddress><City></City><Province></Province><Country></Country><PostalCode></PostalCode></ReceiverAddress>
<PackageType>CustomerPackaging</PackageType><TotalWeight><Value></Value><WeightUnit>lb</WeightUnit></TotalWeight></GetQuickEstimateRequest></soap:Body></soap:Envelope>
XML
		);
		
		// Create GetRates request xml
		$xmlNameSpaces = $xmlRequest->getNamespaces(true);
		$xmlReqHeader = $xmlRequest->children($xmlNameSpaces['soap'])->Header->children()->RequestContext[0];
		$xmlReqBody = $xmlRequest->children($xmlNameSpaces['soap'])->Body->children()->GetQuickEstimateRequest[0];
		
		// Customer Number
		$xmlReqBody->BillingAccountNumber = $this->options->account;
		
		// SenderPostalCode
		$xmlReqBody->SenderPostalCode = $this->options->source_postalcode;
		
		// Destination Address
		$postalCode = str_replace(' ','',strtoupper($dest_postal_code)); //N0N0N0 (no spaces, uppercase)
		if ($dest_country == 'CA'){ $postalCode = str_replace('-', '', $postalCode); }
		
		$xmlReqBody->ReceiverAddress->PostalCode = $postalCode; 

		$xmlReqBody->ReceiverAddress->Country = $dest_country;
		$xmlReqBody->ReceiverAddress->Province = $dest_state;
		if ($is_international){
		  $xmlReqBody->ReceiverAddress->City = $dest_city;
		}
        
		// Package Options:
		$package_options = array('CustomerPackaging','ExpressEnvelope','ExpressPack','ExpressBox');
		if (in_array($this->options->packagetype, $package_options)) {
			$xmlReqBody->PackageType = $this->options->packagetype;
		} else {
			$xmlReqBody->PackageType = "CustomerPackaging";
		}
		
		// Total Weight
		// Send weight in lbs to be more accurate, since Value field is an integer.
		$weight_lb = $weight_kg * 2.20462;
		$xmlReqBody->TotalWeight->Value = $weight_lb < 1 ? 1 : round( $weight_lb, 0 ); // 0 decimal places : integer
		$xmlReqBody->TotalWeight->WeightUnit = "lb";

		// Service Language: (English or French) 
		// If using WPML:
		if (defined('ICL_LANGUAGE_CODE')){
			$service_language = (ICL_LANGUAGE_CODE=='fr') ? 'fr':'en'; // 'en' is default
		} else if (get_locale() == 'fr_FR' || get_locale() == 'fr_CA'){
			$service_language = 'fr';
		} else {
			$service_language = 'en';
		}
		$service_language = apply_filters('purowebservice_service_language', $service_language);
		
		// api timeout of 9 seconds.
		$timeout = intval(apply_filters('purowebservice_rates_timeout', 9));
		
		$xmlReqHeader->Language = $service_language;
		
		$is_international = ($dest_country != 'US' && $dest_country != 'CA');
		
		// Zip/PostalCode Required.
		if ($this->options->display_required_notice && $has_services && empty($postalCode) && !$is_international && isset($_POST['calc_shipping_country'])) {
		    if ( function_exists('wc_add_notice') ){  // 2.1 and higher
		        wc_add_notice(__( 'Zip or Postal Code is required to calculate shipping.', 'woocommerce-purolator-webservice' ), 'notice' );
		    } else { // 2.0
		        global $woocommerce;
		        $woocommerce->add_message(__( 'Zip or Postal Code is required to calculate shipping.', 'woocommerce-purolator-webservice' ) );
		    }
		}
		if ($has_services && ( !empty($username) && !empty($password) ) && !empty($postalCode) && !empty($this->options->source_postalcode) ){ // Postal code cannot be empty
			try {
			    
			    $xmlRequestString = $xmlRequest->asXML();
			    
				$request_args = array(
				    'method' => 'POST',
				    'httpversion' => apply_filters( 'http_request_version', '1.1' ),
				    'headers' => array( 'Accept' => 'text/xml',
				        'Content-Type' => 'text/xml;charset="utf-8"',
				        'Cache-Control' => 'no-cache',
				        'Pragma' => 'no-cache',
				        'SOAPAction' => 'http://purolator.com/pws/service/v2/GetQuickEstimate',
				        'Content-length'=> strlen($xmlRequestString),
				        'Accept-language' => $service_language,
				        'Authorization' => 'Basic ' . base64_encode( $username . ':' . $password ) ),
				    'body' => $xmlRequestString,
				    'sslverify' => true,
				    'timeout' => $timeout,
				    'sslcertificates' => ABSPATH . WPINC . '/certificates/ca-bundle.crt'
				);
				$response = wp_remote_request($service_url, $request_args);
				
				if ( is_wp_error( $response ) ) {
				    if ($this->options->log_enable){
				        $this->log->request['http'] = 'Failed. Error: ' . $response->get_error_code() . ": " . $response->get_error_message() . "\n";
				    }
				    return;
				}
				 
				// Retrieve http body
				$http_response = wp_remote_retrieve_body( $response );
				 
				// Using SimpleXML to parse xml response
				libxml_use_internal_errors(true);
				$xml = simplexml_load_string( '<root>' . preg_replace('(<(\/?)s:Body>|<(\/?)s:Header>|<s:Envelope xmlns:s="http://schemas.xmlsoap.org/soap/envelope/">|<\/s:Envelope>)','', preg_replace('/<\?xml.*\?>/','',$http_response)) . '</root>');
				if (!$xml && ($this->options->log_enable)) {
					$errmsg = 'Failed loading XML' . "\n";
					$errmsg .= $http_response . "\n";
					foreach(libxml_get_errors() as $error) {
						$errmsg.= "\t" . $error->message;
					}
					$this->log->request['errmsg'] = $errmsg;
				} else {
					$error = isset($xml->{'s:Fault'}) ? $xml->{'s:Fault'} : null;
					if (!$error ) {
						if ($xml->GetQuickEstimateResponse && $xml->GetQuickEstimateResponse->ShipmentEstimates){
							$priceQuotes = $xml->GetQuickEstimateResponse->ShipmentEstimates->children();
							if (count($priceQuotes) > 0) {
								foreach ( $priceQuotes as $priceQuote ) {
									// If Enabled Service (from Services array) 
									$serviceID = trim((string)$priceQuote->ServiceID);
									if (in_array(trim($serviceID), $services)) { 
										$rate = new stdClass();
										$rate->service_code = $serviceID;
										$rate->service = $this->service_name_label($rate->service_code, $this->get_service_name($serviceID));
										$rate->price = round(floatval((string)$priceQuote->TotalPrice),2);
										$rate->guaranteed = ((int)$priceQuote->EstimatedTransitDays < 2);
										$rate->expected_delivery = $this->leadtime_to_delivery( (string) $priceQuote->ExpectedDeliveryDate);
										$rate->expected_mailing_date = (string) $priceQuote->ShipmentDate;
										// Add rate
										$rates[] = $rate;
		
										if ($this->options->log_enable) {
											$this->log->request['service'] .= "\nService: " . $rate->service  . "\n";
											$this->log->request['service'] .= 'Price: ' . $rate->price . "\n";
											$this->log->request['service'] .= 'Est Transit Days: ' . $priceQuote->EstimatedTransitDays . "\n";
											$this->log->request['service'] .= 'Expected Mailing: ' . $rate->expected_mailing_date . "\n";
											$this->log->request['service'] .= 'Expected Delivery: ' . $priceQuote->ExpectedDeliveryDate . "\n\n";
										}
									}
								}								
							}
						}
						if ($xml->GetQuickEstimateResponse && $xml->GetQuickEstimateResponse->ResponseInformation->Errors) {
							$messages = $xml->GetQuickEstimateResponse->ResponseInformation->Errors->children();
							if (count($messages) > 0 && ($this->options->log_enable)) {
								$apierror = '';
								foreach ( $messages as $message ) {
									$apierror .= 'Error Code: ' . $message->Code . "\n";
									$apierror .= 'Error Msg: ' . $message->Description . "\n\n";
								}
								$this->log->request['apierror'] = $apierror;
							}
						} else if (!isset($xml->GetQuickEstimateResponse) && $this->options->log_enable) {
							$this->log->request['apierror'] = 'Failed loading Rates. Response:' . "\n";
							$this->log->request['apierror'] .= htmlentities($xml->asXML());
						}
					} else {
						$apierror = '';
						$errors = $xml->children();
						foreach ( $errors as $error ) {
							$apierror .= 'Error Code: ' . $error->faultcode . "\n";
							$apierror .= 'Error Msg: ' . $error->faultstring . "\n\n";
						}
						$this->log->request['apierror'] = $apierror;
						if(isset($this->testing_rates) && $this->testing_rates){  }
					}
				}
			} catch (Exception $ex) {
				// Http request went wrong.
				if ($this->options->log_enable){
					$this->log->request['error'] = 'Error: ' . $ex;
				}
			}
		} // endif $has_services
		else
		{
		    $this->log->request['service'] = "No services were available for the destination address. Look at enabled Services (ie. Express, etc) or Class rules. This also occurs if your API username/password is incorrect for " . ($this->options->mode=='live' ? 'Production' : 'Development');
		    if (empty($username)) {
		        $this->log->request['service'] .= ' - API Username cannot be empty';
		    }
		}

		// If testing rates
		if (isset($this->testing_rates) && $this->testing_rates) {
		    echo isset($this->log->request['errmsg']) ? esc_html($this->log->request['errmsg']) : '';
		    echo isset($this->log->request['apierror']) ? str_replace("\n","<br />", esc_html($this->log->request['apierror'])) : '';
		    echo isset($this->log->request['error']) ? esc_html($this->log->request['error']) : '';
		    echo isset($this->log->request['service']) ? esc_html($this->log->request['service']) : '';
		}
		
		
		return $rates;
	}
	
	
	
	/*
	 * Adds leadtime to expected delivery date.
	 */
	function leadtime_to_delivery($expected_delivery_date){
	    if (!empty($expected_delivery_date) && !empty($this->options->delivery)){
	        // Add lead times.
	        $lead_time = null;
	        if (!empty($this->options->delivery) && floatval($this->options->delivery) > 0){
	            
	            // Add $lead_time to $expected_delivery_date
	            $exp_date = DateTime::createFromFormat('Y-m-d',$expected_delivery_date);
	            $exp_date->add(DateInterval::createFromDateString( floatval($this->options->delivery) . ' days'));
	            
	            if (!empty($this->options->delivery_format) && ($this->options->delivery_format == 'D M j, Y' || $this->options->delivery_format == 'F j, Y' || $this->options->delivery_format == 'M j, Y' || $this->options->delivery_format == 'M j' || $this->options->delivery_format == 'l M j, Y' || $this->options->delivery_format == 'D j M Y') ){
	                return date_i18n( $this->options->delivery_format , $exp_date->getTimestamp() );
	            } else {
	                return  date_format($exp_date, 'Y-m-d');
	            }
	        }
	    }
	    else {
	        return $expected_delivery_date;
	    }
	}
	
	/*
	 * Do verification lookup with service. This method outputs the info.
	 */
	public function call_validate_api_credentials($customerid,$contractid,$api_user,$api_key,$source_postalcode, $mode) {
				 
			$apiValid = false;
			$message = "";
			
			 // Check API.
    	    $username = $this->options->api_user = $api_user;
    	    $password = $this->options->api_key = $api_key;
    	    $this->options->account = $customerid;
    	    $this->options->contractid = $contractid;
    	    $this->options->source_postalcode = $source_postalcode;
    	    $this->testing_rates = true;
    	    
    	    // Change mode (temporarily) so that rates also operate in the same mode.
    	    $this->options->mode=$mode;
    	    
			// REST URL  (Get Service Info)
			$service_url = ($this->options->mode=='live') ? 'https://webservices.purolator.com/EWS/V1/Tracking/TrackingService.asmx' : 'https://devwebservices.purolator.com/EWS/V1/Tracking/TrackingService.asmx';
			
			// If using WPML:
			if (defined('ICL_LANGUAGE_CODE')){
				$service_language = (ICL_LANGUAGE_CODE=='fr') ? 'fr':'en'; // 'en' is default
			} else if (get_locale() == 'fr_FR' || get_locale() == 'fr_CA'){
				$service_language = 'fr';
			} else {
				$service_language = 'en';
			}
			$service_language = apply_filters('purowebservice_service_language', $service_language);
			
			$xmlRequest =  new SimpleXMLElement(<<<XML
<?xml version="1.0" encoding="UTF-8"?>
<soap-env:Envelope xmlns:soap-env="http://schemas.xmlsoap.org/soap/envelope/" xmlns:ns1="http://purolator.com/pws/datatypes/v1"><soap-env:Header><ns1:RequestContext><ns1:Version>1.1</ns1:Version><ns1:Language>en</ns1:Language><ns1:GroupID></ns1:GroupID><ns1:RequestReference></ns1:RequestReference></ns1:RequestContext></soap-env:Header>
<soap-env:Body><ns1:TrackPackagesByReferenceRequest><ns1:TrackPackageByReferenceSearchCriteria><ns1:Reference></ns1:Reference><ns1:BillingAccountNumber></ns1:BillingAccountNumber><ns1:ShipmentFromDate></ns1:ShipmentFromDate><ns1:ShipmentToDate></ns1:ShipmentToDate></ns1:TrackPackageByReferenceSearchCriteria></ns1:TrackPackagesByReferenceRequest></soap-env:Body></soap-env:Envelope>
XML
			);
			
			$xmlNameSpaces = $xmlRequest->getNamespaces(true);
			$soapHeader = $xmlRequest->children($xmlNameSpaces['soap-env'])->Header->children($xmlNameSpaces['ns1'])->RequestContext[0];
			$soapBody = $xmlRequest->children($xmlNameSpaces['soap-env'])->Body->children($xmlNameSpaces['ns1'])->TrackPackagesByReferenceRequest[0];
			
			// Soap Request Values
			$soapHeader->Language = $service_language;
			
			$soapBody->TrackPackageByReferenceSearchCriteria->Reference = "0000";
			$soapBody->TrackPackageByReferenceSearchCriteria->BillingAccountNumber = $this->options->account;
			$soapBody->TrackPackageByReferenceSearchCriteria->ShipmentFromDate = date("Y-m-d", time() - 86400); // "2025-04-22";
			$soapBody->TrackPackageByReferenceSearchCriteria->ShipmentToDate = date("Y-m-d");
			
			$xmlRequestString = $xmlRequest->asXML();
			
			echo ($this->options->mode=='live') ? esc_html__('Production/Live Server', 'woocommerce-purolator-webservice') . ': ' : esc_html__('Development Server', 'woocommerce-purolator-webservice') . ': ';
			
			if (!empty($username) && !empty($password)){ 
				try { 
				    
					$request_args = array( 
				    'method' => 'POST',
				    'httpversion' => apply_filters( 'http_request_version', '1.1' ),
				    'headers' => array( 'Accept' => 'text/xml',
				        'Content-Type' => 'text/xml;charset="utf-8"',
    				        'Cache-Control' => 'no-cache',
    				        'Pragma' => 'no-cache',
    				        'SOAPAction' => 'http://purolator.com/pws/service/v1/TrackPackagesByReference',
    				        'Content-length'=> strlen($xmlRequestString),
    				        'Accept-language' => $service_language,
    				        'Authorization' => 'Basic ' . base64_encode( $username . ':' . $password ) ),
    				    'body' => $xmlRequestString,
    				    'sslverify' => true,
    				    'sslcertificates' => ABSPATH . WPINC . '/certificates/ca-bundle.crt'
    				);
					
    				$response = wp_remote_request($service_url, $request_args);
		    	
    			    if ( is_wp_error( $response ) ) {
    			        if ($this->options->log_enable){
    			             $this->log->request['http'] = 'Failed. Error: ' . $response->get_error_code() . ": " . $response->get_error_message() . "\n";
    			        }
    			       return;
    			    }
    			    
    			    // Retrieve http body
    			    $http_response = wp_remote_retrieve_body( $response );
				    
					// Using SimpleXML to parse xml response
					libxml_use_internal_errors(true);
					$xml = simplexml_load_string( '<root>' . preg_replace('(<(\/?)s:Body>|<(\/?)s:Header>|<s:Envelope xmlns:s="http://schemas.xmlsoap.org/soap/envelope/">|<\/s:Envelope>)','', $http_response) . '</root>');
					if (!$xml) {
						$errmsg = 'Failed loading SOAP XML' . "\n";
						$errmsg .= $http_response . "\n";
						foreach(libxml_get_errors() as $error) {
							$errmsg.= "\t" . $error->message;
						}
						$message .= $errmsg;
					} else {
						
						$error = isset($xml->{'s:Fault'}) ? $xml->{'s:Fault'} : null;
						if (!$error ) {

							// Not expecting it to find anything. Just want to see if the request can be made successfully.
							if ($xml->TrackPackagesByReferenceResponse->ResponseInformation) {
								// Success! API correctly responded.
								$apiValid = true;
							}
							// Because this is validation of connectivity, we do not need to process the response, so the following is commented out.
							// if ($xml->TrackPackagesByReferenceResponse->ResponseInformation->Errors && count($xml->TrackPackagesByReferenceResponse->ResponseInformation->Errors->children()) > 0) {
							// 	$apierror = '';
							// 	$messages = $xml->TrackPackagesByReferenceResponse->ResponseInformation->Errors->children();
							// 	foreach ( $messages as $message ) {
							// 		$apierror .= 'Error Code: ' . $message->Code . "\n";
							// 		$apierror .= 'Error Msg: ' . $message->Description . "\n\n";
							// 	}
							// 	$message .= $apierror;
							// } 
						} else {
							$apierror = '';
							$errors = $xml->children();
							foreach ( $errors as $error ) {
								$apierror .= 'Error Code: ' . $error->faultcode . "\n";
								$apierror .= 'Error Msg: ' . $error->faultstring . "\n\n";
							}
							$message .= $apierror;
						}
					}
					
				} catch (Exception $ex) {
					// Http request went wrong.
					$message .= 'Error: ' . $ex . "\n";
				}
			}
			
			echo str_replace("\n","<br />", esc_html($message));
			
			if ($apiValid) {
				echo '<strong>'.esc_html_e('Success', 'woocommerce-purolator-webservice').'!</strong> '.esc_html_e('API Credentials validated with Purolator', 'woocommerce-purolator-webservice');
			} else {
				echo '<strong>'.esc_html_e('Failed', 'woocommerce-purolator-webservice').'</strong> '.esc_html_e('API Credentials did not validate', 'woocommerce-purolator-webservice');
			}
			
			// Try get_rates to see if customer info works.
			if ($apiValid) {
				echo '<br /><strong>Testing Rates Lookup:</strong><br />';
				$this->options->log_enable = true;
				$rates = $this->get_rates('CA','BC','Burnaby', 'V5J0A2',0.5,5,5,2); // Ship 5x5x2cm package to Purolator headquarters, Burnaby BC.
				if (is_array($rates) && !empty($rates)) {
					echo '<br /><strong>Rates Lookup Success!</strong> Account information appears to be valid.';
				} else {
					echo '<br /><strong>Rates Lookup Failed</strong> Unable to look up rates. Account number may be invalid or inactive.';
				}
			}
			
			exit;
	}
}