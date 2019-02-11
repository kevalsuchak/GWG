jQuery( function ( $ ) {
	
	
	/**
	 * Attaches the event handler for .purowebservice_iframe_modal.click
	 */
	$( '#purowebservice_shipping_info').on('click', '.purowebservice_iframe_modal_btn', function ( e ) {
		e.preventDefault();

		// Retrieve the URL for th iframe stored in data-content-url created in Plugin::metabox_content
		var url = this.href ,
			$dialogHTML = $('<div tabindex="0" id="purowebservice_iframe_modal_dialog" role="dialog"><div class="purowebservice_iframe_modal" ><a role="button" class="purowebservice_iframe_modal-close" href="#" title="Close"><span class="purowebservice_iframe_modal-icon purowebservice_ir">Close</span></a><div class="purowebservice_iframe_modal-content"><iframe id="purowebservice_iframe_modal-frame" src="" scrolling="no" frameborder="0" allowtransparency="true"></iframe></div></div><div class="purowebservice_iframe_modal-backdrop" role="presentation"></div></div>' );

		if( typeof window.purowebservice_iframe_modal_l10n === 'object' ) {
			$dialogHTML.find( '.purowebservice_iframe_modal-close' ).attr( 'title' , purowebservice_iframe_modal_l10n.close_label ) ;
			$dialogHTML.find( '.purowebservice_iframe_modal-icon' ).text( purowebservice_iframe_modal_l10n.close_label ) ;
		}
		// Sets the URL of the iframe
		$dialogHTML.find('#purowebservice_iframe_modal-frame' ).attr('src' , url );

		// Attach the close button event handler.
		$dialogHTML.find( '.purowebservice_iframe_modal-close' ).on( "click" , window.purowebservice_iframe_modal_close_handler ) ;

		// When the user shifts focus (typically through pressing the tab key ).
		// If the new focus target is not a child of the modal or the modal itself,
		// set the focus on the modal -- thus resetting the tab order.
		$( document ).on( "focusin" , function( e ) {
			var $element = $( '#purowebservice_iframe_modal_dialog' );
			if ( $element[0] !== e.target && !$element.has( e.target ).length ) {
				$element.focus();
			}
		} ) ;
		// Set overflow to hidden on the body, preventing the user from scrolling the
		// disabled content and append the dialog to the body.
		$( "body" ).css( { "overflow": "hidden" } ).append( $dialogHTML );
		
		return false;
	} );

	/**
	 *  Global Modal.close method.
	 *  We must expose the method globally so that the iframe can access the method, removing
	 *  event-handlers added during Modal.open
	 * @param e jQuery-Normalized event object
	 */
	window.purowebservice_iframe_modal_close_handler = function( e ){
		e.preventDefault();
		$( document ).off( "focusin" ) ;
		$( "body" ).css( { "overflow": "auto" } );
		$( ".purowebservice_iframe_modal-close" ).off( "click" );
		$( "#purowebservice_iframe_modal_dialog").remove( ) ;
	};
	
	

} );