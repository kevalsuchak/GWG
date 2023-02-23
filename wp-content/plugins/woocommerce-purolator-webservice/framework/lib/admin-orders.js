"use strict";
/* Order Details */
jQuery( function ( $ ) {

	/* Shipments */
	
	// Remove btn.
	$('#purowebservice_shipping_info').on('click', '.purowebservice_shipment_remove', function(e) {
		e.preventDefault();
		var postUrl = this.href;
		if (confirm(purowebservice_order_actions.confirm)){
			$.ajax({ url : postUrl, method : 'POST', data: { _wpnonce : purowebservice_order_actions.removeNonce },
				success : function(data) {
					alert(data);
					window.purowebservice_order_refresh();
				} 
			});
			
		}
		
		return false;
	});
    $('#purowebservice_shipping_info').on('click', '.purowebservice_package_remove', function(e) {
		e.preventDefault();
		var postUrl = this.href;
		if (confirm(purowebservice_order_actions.confirm)){
			$.ajax({ url : postUrl, method : 'POST', data: { _wpnonce : purowebservice_order_actions.removePackageNonce },
				success : function(data) {
					alert(data);
					window.purowebservice_order_refresh();
				} 
			});
			
		}
		
		return false;
	});
	
	/* Tracking */
	$('.purolator-tracking').on('click', function(event) {
		var pin = $('input#purowebservice_trackingid').val();
		var url = $(this).attr('href') + pin;
		if (pin != ''){
			// ajax request.
			$('.purowebservice_ajaxsave').show();
			$.get(url,function(data){
				if (data!='Duplicate Pin.') {
					$('#purowebservice_tracking_result').append(data);
				}
				$('.purowebservice_ajaxsave').hide();
			});
		}
		return false;
	});
	$('#purowebservice_tracking_result').on('click','.purowebservice_refresh',function() {
		var url = $(this).attr('href');
		var pin = $(this).data('pin');
		$('.purowebservice_ajaxsave').show();
		$.get(url,function(data){
			$('#purowebservice_tracking_result').find('.purowebservice_track_'+pin).replaceWith(data);
			$('.purowebservice_ajaxsave').hide();
		});
		return false;
	});
	$('#purowebservice_tracking_result').on('click','.purowebservice_remove',function() {
		if (confirm(purowebservice_admin_orders.confirm)){
			var url = $(this).attr('href');
			var pin = $(this).data('pin');
			$('.purowebservice_ajaxsave').show();
			$.get(url,function(data){
				$('#purowebservice_tracking_result').find('.purowebservice_track_'+pin).remove();
				$('.purowebservice_ajaxsave').hide();
			});
		}
		return false;
	});
    $('.purowebservice_admin_notice').on('click', '.notice-dismiss', function() {
         $.get(purowebservice_order_actions.ajaxurl + '?action=purowebservice_admin_notice_clear');
         return false;
    });
});

// Global methods
function purowebservice_updatetracking(pin) {
	jQuery('input#purowebservice_trackingid').val(pin);
	jQuery('.purolator-tracking').trigger('click');
}
//Global method for refreshing order_actions
function purowebservice_order_refresh(e) {
	jQuery.ajax({ url : purowebservice_order_actions.ajaxurl + '?action=purowebservice_order_actions&'+ jQuery.param({ '_wpnonce' : purowebservice_order_actions.postNonce, 'order_id' : jQuery('#purowebservice_shipping_info').data('orderid') }),
		success : function(data) {
				jQuery('#purowebservice_order_actions').html(data);
				// Update Create Button
				var url = jQuery('.purowebservice_createnew');
				if (url){
					jQuery('.purowebservice_createnew_btn').attr('href', url.data('url'));
				}
		} 
	});
	return false;
};

