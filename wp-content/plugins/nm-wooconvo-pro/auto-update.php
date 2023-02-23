<?php
/**
 * Auto Update for New version
 * */
 

define("WOOCONVO_PRO_CHANGELOG_JSON", 'https://nm-plugins.s3.amazonaws.com/'.WOOCONVO_PRO_PLUGIN_ID.'/plugin-info.json');
define("WOOCONVO_PRO_TRANSIENT_KEY", "plugin_update_transient_".WOOCONVO_PRO_PLUGIN_ID);
define("WOOCONVO_PRO_SLUG", 'nm-wooconvo-pro');
define("WOOCONVO_PRO_FILENAME", 'nm-wooconvo-pro.php');

add_filter('plugins_api', 'wooconvo_plugin_info', WOOCONVO_PRO_PLUGIN_ID, 3);
/*
 * $res empty at this step
 * $action 'plugin_information'
 * $args stdClass Object ( [slug] => woocommerce [is_ssl] => [fields] => Array ( [banners] => 1 [reviews] => 1 [downloaded] => [active_installs] => 1 ) [per_page] => 24 [locale] => en_US )
 */
function wooconvo_plugin_info( $res, $action, $args ){
	
		// Check if Plugi is verified by N-Media System
	if(! NM_AUTH(WOOCONVO_PRO_PLUGIN_PATH, WOOCONVO_PRO_REDIRECT_URL, WOOCONVO_PRO_PLUGIN_ID) -> api_key_found() ) 
	     return $res;

	// do nothing if this is not about getting plugin information
	if( $action !== 'plugin_information' )
		return $res;

	// do nothing if it is not our plugin
	if( 'nm-wooconvo-pro' !== $args->slug )
		return $res;

	// trying to get from cache first
	if( false == $remote = get_transient( WOOCONVO_PRO_TRANSIENT_KEY ) ) {
		

		// info.json is the file with the actual plugin information on your server
		$remote = wp_remote_get( WOOCONVO_PRO_CHANGELOG_JSON, array(
			'timeout' => 10,
			'headers' => array(
				'Accept' => 'application/json'
			) )
		);
		
// 		var_dump($remote);

		if ( !is_wp_error( $remote ) && isset( $remote['response']['code'] ) && $remote['response']['code'] == 200 && !empty( $remote['body'] ) ) {
			set_transient( WOOCONVO_PRO_TRANSIENT_KEY, $remote, 43200 ); // 12 hours cache
		}

	}
	
	

	if( !is_wp_error( $remote ) ) {

		$remote = json_decode( $remote['body'], FALSE);
		
		
// 		return $remote;
// 	}
		
		$res = new stdClass();
		$res->name = $remote->name;
		$res->slug = 'nm-wooconvo-pro';
		$res->version = $remote->version;
		$res->tested = $remote->tested;
		$res->requires = isset($remote->requires) ? $remote->requires : 0;
		$res->author = '<a href="https://najeebmedia.com.com">N-Media</a>';
		$res->author_profile = 'https://profiles.wordpress.org/nmedia82';
		$res->download_link = $remote->download_url;
		$res->trunk = $remote->download_url;
		$res->last_updated = isset($remote->last_updated) ? $remote->last_updated : 0;
			$res->sections = array(
			'description' =>nl2br($remote->sections->description),
			//'installation' => $remote->sections->installation,
			'changelog'  => nl2br($remote->sections->description),
			// you can add your custom sections (tabs) here
		);
		if( !empty( $remote->sections->screenshots ) ) {
			$res->sections['screenshots'] = $remote->sections->screenshots;
		}

		$res->banners = array(
			'low' => $remote->banners->low,
            // 'high' => 'https://YOUR_WEBSITE/banner-1544x500.jpg'
		);
		
    // ppom_pa($res);
          	return $res;

	}

	return false;

}
add_filter('site_transient_update_plugins', 'wooconvo_push_update' );

function wooconvo_push_update( $transient ){

    // delete_transient( WOOCONVO_PRO_TRANSIENT_KEY );
	if ( empty($transient->checked ) ) {
            return $transient;
        }

	// trying to get from cache first
	if( false == $remote = get_transient( WOOCONVO_PRO_TRANSIENT_KEY ) ) {

		// info.json is the file with the actual plugin information on your server
		$remote = wp_remote_get( WOOCONVO_PRO_CHANGELOG_JSON, array(
			'timeout' => 10,
			'headers' => array(
				'Accept' => 'application/json'
			) )
		);

		if ( !is_wp_error( $remote ) && isset( $remote['response']['code'] ) && $remote['response']['code'] == 200 && !empty( $remote['body'] ) ) {
			set_transient( WOOCONVO_PRO_TRANSIENT_KEY, $remote, 43200 ); // 12 hours cache
		}

	}

	if( !is_wp_error( $remote ) ) {

		$remote = json_decode( $remote['body'] );
		$req = isset($remote->requires) ? $remote->requires : 0;
		if( $remote && version_compare( WOOCONVO_VERSION_PRO, $remote->version, '<' )
			&& version_compare($req, get_bloginfo('version'), '<' ) ) {
				$res = new stdClass();
				$res->id = 'nm-plugin-'.WOOCONVO_PRO_PLUGIN_ID;
				$res->slug = WOOCONVO_PRO_SLUG;
				$res->plugin = WOOCONVO_PRO_FILENAME;
				$res->new_version = $remote->version;
				$res->tested = $remote->tested;
				$res->package = $remote->download_url;
				$res->compatibility = new stdClass();
				$transient_key = $res->slug.'/'.$res->plugin;
           		$transient->response[$transient_key] = $res;
           		//$transient->checked[$res->plugin] = $remote->version;
           	}

	}
    // ppom_pa($transient); exit;
    return $transient;
}

add_action( 'upgrader_process_complete', 'wooconvo_after_update', 10, 2 );

function wooconvo_after_update( $upgrader_object, $options ) {
	if ( $options['action'] == 'update' && $options['type'] === 'plugin' )  {
		delete_transient( WOOCONVO_PRO_TRANSIENT_KEY );
	}
}