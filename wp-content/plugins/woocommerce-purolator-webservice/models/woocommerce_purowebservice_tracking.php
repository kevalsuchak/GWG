<?php
/*
 Main Purolator Tracking Class
woocommerce_purowebservice_tracking.php

Copyright (c) 2014-2023 Jamez Picard, TrueMedia

*/
class woocommerce_purowebservice_tracking extends purowebservice_tracking
{

    function get_resource($id) {
        return purowebservice_r::resource($id);
    }
    
    // Provide Tracking Url
    public function tracking_url($pin, $locale) {
        return 'https://www.purolator.com/'.($locale=='fr' ? 'fr' : 'purolator').'/ship-track/tracking-details.page?pin='.esc_attr($pin);
    }
	
    /*
     * Look up tracking from Purolator API
     */
	public function lookup_tracking($order_id, $trackingPin, $refresh=false){
		if (!empty($trackingPin)) {
			// Get tracking data
			$tracking = $this->get_tracking_pin($order_id, $trackingPin);
			$trackingData = $this->get_tracking_meta($tracking);
			if (empty($tracking)){
                $tracking = (object) array('pin'=> $trackingPin, 'meta' => array(), 'events'=> array(), 'dateshipped'=>'','datedelivered'=>'');
            }
			
			// If data is older than 4 hrs but less than 1 week, auto-update.
			if (!empty($trackingData) && is_array($trackingData) && isset($trackingData[0]['update-date-time'])){
				$update = intval($trackingData[0]['update-date-time']);
				if ($update > 0){
					$diff = time() - $update;
					if ($diff > 14400 && $diff < 604800){ // More then 4 hrs but less than 7 days in seconds
						$refresh = true;
					}
				}
			}
			
			// Run Live Lookup
			if (empty($trackingData) || $refresh){
	
				// Live Lookup at Purolator.
				$trackingData = array();
				
				// Get shipping postal code from order.
				$order = new WC_Order($order_id);
				$postal_code = $order->get_shipping_postcode();
				$dest_prov = $order->get_shipping_state();
								
				// Options Data
				$username = ($this->options->mode=='live') ? $this->options->api_user : $this->options->api_dev_user;
		        $password = ($this->options->mode=='live') ? $this->options->api_key  : $this->options->api_dev_key;
				
				// SOAP URL
				$service_url = ($this->options->mode=='live') ? 'https://webservices.purolator.com/EWS/V1/Tracking/TrackingService.asmx' : 'https://devwebservices.purolator.com/EWS/V1/Tracking/TrackingService.asmx'; 
				
				// Service Language: (English or Francais) sent as Accept-language header with a value of 'fr-CA' or 'en-CA'
				// If using WPML:
				if (defined('ICL_LANGUAGE_CODE')){
					$service_language = (ICL_LANGUAGE_CODE=='fr') ? 'fr':'en'; // 'en-CA' is default
				} else if (get_locale() == 'fr_FR' || get_locale() == 'fr_CA'){
					$service_language = 'fr';
				} else {
					$service_language = 'en';
				}
				$service_language = apply_filters('purowebservice_service_language', $service_language);

				// Create XML Request
				$xmlRequest =  new SimpleXMLElement(<<<XML
<?xml version="1.0" encoding="UTF-8"?>
<soap-env:Envelope xmlns:soap-env="http://schemas.xmlsoap.org/soap/envelope/" xmlns:ns1="http://purolator.com/pws/datatypes/v1"><soap-env:Header><ns1:RequestContext><ns1:Version>1.1</ns1:Version><ns1:Language>en</ns1:Language><ns1:GroupID></ns1:GroupID><ns1:RequestReference></ns1:RequestReference></ns1:RequestContext></soap-env:Header>
<soap-env:Body><ns1:TrackPackagesByPinRequest><ns1:PINs><ns1:PIN><ns1:Value></ns1:Value></ns1:PIN></ns1:PINs></ns1:TrackPackagesByPinRequest></soap-env:Body></soap-env:Envelope>
XML
				);
				
				$xmlNameSpaces = $xmlRequest->getNamespaces(true);
				$soapHeader = $xmlRequest->children($xmlNameSpaces['soap-env'])->Header->children($xmlNameSpaces['ns1'])->RequestContext[0];
				$soapBody = $xmlRequest->children($xmlNameSpaces['soap-env'])->Body->children($xmlNameSpaces['ns1'])->TrackPackagesByPinRequest[0];
				
				// Soap Request Values
				$soapHeader->Language = $service_language;
				$soapBody->PINs->PIN->Value = $trackingPin;
				
				$xmlRequestString = $xmlRequest->asXML();
				
				try {

				    $request_args = array(
				        'method' => 'POST',
				        'httpversion' => apply_filters( 'http_request_version', '1.1' ),
				        'headers' => array( 'Accept' => 'text/xml',
				            'Content-Type' => 'text/xml;charset="utf-8"',
				            'Cache-Control' => 'no-cache',
				            'Pragma' => 'no-cache',
				            'SOAPAction' => 'http://purolator.com/pws/service/v1/TrackPackagesByPin',
				            'Content-length'=> strlen($xmlRequestString),
				            'Accept-language' => $service_language,
				            'Authorization' => 'Basic ' . base64_encode( $username . ':' . $password ) ),
				        'body' => $xmlRequestString,
				        'timeout' => 10,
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
					if (!$xml && $this->options->log_enable) {
						$this->log->apierror .= 'Failed loading XML' . "\n";
						$this->log->apierror .= $http_response . "\n";
						foreach(libxml_get_errors() as $error) {
							$this->log->apierror .= "\t" . $error->message;
						}
					} else if ($xml) {
						
						$error = isset($xml->{'s:Fault'}) ? $xml->{'s:Fault'} : null;
						if (!$error) {
							$trackingSummary = $xml->TrackPackagesByPinResponse->TrackingInformationList->TrackingInformation;
							if ($trackingSummary && $trackingSummary->Scans) {
								
								$row['pin'] = $trackingPin;
								
								$trackingDataRaw = array();
								
								$first_scan_date = new DateTime("tomorrow");
								$last_scan_date = new DateTime("2000-01-01");
								$scan_date = null;

								$trackingScans = $trackingSummary->Scans->children();
								// Returns scans from tracking.  We need to save the most recent one.								
								foreach ( $trackingScans as $pinSummary ) {
									$row['pin'] = (string)$pinSummary->PIN->Value;
									$row['event-description'] =  (string)$pinSummary->Description;
									// Scan date
									$scan_date = DateTime::createFromFormat('Y-m-d H:i:s',(string) $pinSummary->ScanDate . ' ' . $this->format_puro_time((string)$pinSummary->ScanTime));
									$row['event-date-time'] = $scan_date->format('Y-m-d H:i:s');
									
									if ( $scan_date <  $first_scan_date ){ // current is earlier
										$first_scan_date = $scan_date;
									}
									if ( $scan_date > $last_scan_date ){ // current is later
										$last_scan_date = $scan_date;
									}
									
									$row['mailed-on-date'] =  '';
									$row['origin-postal-id'] =  '';
									$row['destination-postal-id'] =  ''; //strlen($postal_code) > 3 ? substr($postal_code,0,3) : $postal_code;
									$row['destination-province'] = $dest_prov;
									$row['service-name'] =  '';
									$row['expected-delivery-date'] =  '';
									$row['actual-delivery-date'] = '';
									
									$row['attempted-date'] = '';
									$row['customer-ref-1'] =  '';
									$row['event-type'] =  (string)$pinSummary->ScanType;
									$row['event-location'] =  (string)$pinSummary->Depot->Name;
									$row['update-date-time'] = time();
									
									// Save to Raw tracking data array.
									if (!array_key_exists($scan_date->format('Y-m-d H:i:s'),$trackingDataRaw)){
										$trackingDataRaw[$scan_date->format('Y-m-d H:i:s')] = $row;
									}
									
								} // end foreach
								$last_scan_index = $last_scan_date->format('Y-m-d H:i:s');
								$first_scan_index = $first_scan_date->format('Y-m-d H:i:s');
								
								// Assign tracking data that was parsed to TrackingData array.
								if (!empty($trackingDataRaw) && isset($trackingDataRaw[$last_scan_index])){
								
									// Use latest scan and first scan information. (sometimes they're the same)
									$row = $trackingDataRaw[$last_scan_index];
									
									if (stristr($row['event-description'],'delivered')){
										$row['actual-delivery-date'] = $row['event-date-time'];
									}
									
									if (isset($trackingDataRaw[$first_scan_index])){
										// match $trackingDataRaw[$first_scan_date]['event-description']  // created with reference : 1070976
										preg_match('/reference : (?P<ref>\d+)/', $trackingDataRaw[$first_scan_index]['event-description'], $matches);
										if (count($matches) > 0 && isset($matches['ref'])){
											$row['customer-ref-1'] =  $matches['ref'];
										}
										$row['mailed-on-date'] = $trackingDataRaw[$first_scan_index]['event-date-time'];
                                    }
                                    
                                    if (!empty($row['mailed-on-date'])){
                                        $tracking->dateshipped = $row['mailed-on-date'];
                                    }
                                    if (!empty($row['actual-delivery-date'])){
                                        $tracking->datedelivered = $row['actual-delivery-date'];
                                    }

									// Save to Tracking Data.
									$trackingData[] = $row;
								}
								
							}
							if ($xml->TrackPackagesByPinResponse->ResponseInformation->Errors && count($xml->TrackPackagesByPinResponse->ResponseInformation->Errors->children()) > 0) {
								$apierror = '';
								$messages = $xml->TrackPackagesByPinResponse->ResponseInformation->Errors->children();
								foreach ( $messages as $message ) {
									$apierror .= 'Error Code: ' . $message->Code . "\n";
									$apierror .= 'Error Msg: ' . $message->Description . "\n\n";
								}
								$message .= $apierror;
								if ($this->options->log_enable) { $this->log->apierror .= $message; }
							}
						} else {
							$apierror = '';
							$errors = $xml->children();
							foreach ( $errors as $error ) {
								$apierror .= 'Error Code: ' . $error->faultcode . "\n";
								$apierror .= 'Error Msg: ' . $error->faultstring . "\n\n";
							}
							$message .= $apierror;
							if ($this->options->log_enable) { $this->log->apierror .= $message; }
						}
						
					} else {
						// No tracking available for that pin.
					}
				} catch (Exception $ex) {
						// Https request went wrong.
						if ($this->options->log_enable){
							$this->log->apierror .= 'Error: ' . $ex; 
						}
				}
				
				if (empty($trackingData)){
					// No tracking was available. just save pin so that this can be displayed to user/and/or able to be removed.
					$row['pin'] = $trackingPin;
					$trackingData[] = $row;
                }
                $tracking->pin = $trackingPin;
                $tracking->meta = $trackingData;
			
				// Save tracking data
				$this->save_tracking($order_id, $tracking->pin, $tracking->meta, $tracking->events, $tracking->dateshipped, $tracking->datedelivered);
			}
			
			return $trackingData;
			
		}
		
		return array();
	}
	
	
	
	
	public function format_puro_time($puroTime)
	{
		// 001300 to xx:xx:xx GMT
		if (strlen($puroTime) == 6)
		{
			$puroTime = substr($puroTime,0,2) . ':' . substr($puroTime,2,2) . ':' . substr($puroTime,3,2);
		}
		return $puroTime;
	}
	
	public function format_location($location){
		// Format location to be title case but last 2 digits is Province.
		if (strlen($location) > 0){
			$prov = substr($location,-2,2);
			$location = ucwords(strtolower(substr($location,0,-2))) . $prov;
		}
		return $location;
	}
	

	
}