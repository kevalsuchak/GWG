"use strict";
/**
 *  Plugin Settings page
 */
jQuery( function($){
	
	// activates tabs
	$("#purowebservice_tabs a").on('click', function(e) {
		e.preventDefault();
		purowebservice_openpanel($(this).attr('href'), '#'+this.id);		
    });

	var purowebservice_openpanel = function (id, link){
		$('.purowebservice_panel').hide();
		var panel = $(id);
		if (panel.length > 0){
			panel.show();
		}
		$('#purowebservice_tabs a.nav-tab-active').removeClass('nav-tab-active');
		$(link).addClass('nav-tab-active');
		location.hash = id+'_panel';
		
		return false;
	}
	
	// Display active tab.
	if (location.hash && location.hash.indexOf('purowebservice') && location.hash.indexOf('_panel')){
		var id = location.hash.replace('_panel','');
		purowebservice_openpanel(id, id+'_tab');
	}
	// update notice
	$( '#purowebservice_update_notice' ).on('click', '.purowebservice_update_notice_link', function(e){
			e.preventDefault();
			purowebservice_openpanel('#purowebservice_update', '#purowebservice_update_tab');	
	});
	$( '.purolator-notice-close' ).on( 'click', function( e ) {
		e.preventDefault();
        var dismiss_url = $(this).attr('href');
        // ajax request.
        $.post( dismiss_url, { } );
        $( '#purowebservice_update_notice' ).hide();
    });
	
	// Settings Page
	$('.purolator-mode').on('change', function() {
		var dev = false;
		$('.purolator-mode').each(function(){
			dev = ($(this).val()=='dev');
			if (dev){ return false; } // break;
		});
		$('.woocommerce-purolator-development-api').toggleClass('hidden',!dev);
	});
	$('.purolator-mode-rates').on('change',function(){
		var dev = ($(this).val()=='dev');
		$('.purolator-mode-rates-dev-msg').toggle(dev);
		$('.purolator-mode-rates-live-msg').toggle(!dev);
	});
	$('.purolator-mode-shipment').on('change',function(){
		var dev = ($(this).val()=='dev');
		$('.purolator-mode-shipment-dev-msg').toggle(dev);
		$('.purolator-mode-shipment-live-msg').toggle(!dev);
	});

	$('#woocommerce_purowebservice_delivery_hide').on('click', function(){
		$('#woocommerce_purowebservice_delivery').val(this.checked?'1':'');
	});
	
	$('#purowebservice_address').on('change','.purolator-postalcode-origin', function() {
		display_origin_postal();
	});
	var display_origin_postal = function() {
		var p = [];
		$('.purolator-shipment-postal').each(function(){ 
			var i = $(this);
			var req = i.nextAll('.purolator-postalcode-origin-label').children('input:checkbox');
			if (req.length > 0 && req[0].checked==true){
				p.push(i.val());
			}
		});
		// display
		$('.purolator-postal-array').html((p.length > 0) ? p.join(',') : '');
		// if none:
		$('.purolator-postal-requires-one').toggle((p.length == 0));
	};
	var display_geolocate_for_multiple = function() {
		$('.purolator-display-geolocate').toggle($('div.purowebservice_address_item').length > 1);
	};
	// Removing elements
	$('#purowebservice_address').on('click', '.purolator-address-remove', function() {
		if (confirm(purowebservice_admin_settings.confirm)){ 
			jQuery(this).parent().parent('div').remove(); 
		}
		display_geolocate_for_multiple();
		display_origin_postal();
		return false;
	});
	// Adding elements
	$('#btn_purowebservice_address').click(function() {
		purowebservice_add_elements('#purowebservice_address','div.purowebservice_address_item');
		display_geolocate_for_multiple();
		display_origin_postal();
		return false;
	});
	
	// Validate Postal Code
	var validPostalCode = function(value, label) {
		var regex = /^[A-Za-z]{1}\d{1}[A-Za-z]{1} *\d{1}[A-Za-z]{1}\d{1}$/;
		$(label).toggle(regex.test(value) == false);
	}
	// Validate Zip Code
	var validZipCode = function(value, label) {
		var regex = /^([0-9]{5})(-[0-9]{4})?$/i; 
		$(label).toggle(regex.test(value) == false);
	}
	
	// Multiple postal codes now.
	//if ($('.purolator-postal').val() != '') { validPostalCode($(this).val(), '.purolator-postal-error'); }
	//$('#purowebservice_settings').on('blur', '.purolator-postal', function() { validPostalCode($(this).val(), '.purolator-postal-error'); });

	$('.purolator-shipment-postal').each(function(index, el) { 
		if ($(el).val() != '') { 
			if ($(el).data('postaltype') == 'zip'){
				validZipCode($(el).val(), '#'+el.id+'_error');
			} else {
				validPostalCode($(el).val(), '#'+el.id+'_error');
			}
		}
	});
	$('#purowebservice_address').on('blur', '.purolator-shipment-postal', function() { 
		if ($(this).data('postaltype') == 'zip'){
			validZipCode($(this).val(), '#'+this.id+'_error');
		} else {
			validPostalCode($(this).val(), '#'+this.id+'_error');
		}
		display_origin_postal();
	});
	
	// Handles Country dropdown changes to populate Prov/State dropdown.
	$('#purowebservice_address').on('change', '.purolator-shipment-country', function(e) { 
		var country = $(e.target).val();
		var prov = $(e.target).prevAll('.purolator-shipment-prov');
		var provlist = [];
		if (country=='US'){
			provlist = $('#purowebservice_lettermail_statearray').data('states');
		}
		if (country=='CA'){
			provlist = $('#purowebservice_lettermail_provarray').data('provs');
		}
		prov.find('option').remove();
		prov.append('<option value=""></option>');
		// Populate.
		$.each(provlist,function(key, value) 
		{
			prov.append('<option value=' + key + '>' + value + '</option>');
		});
		// Display if more than 1 option (which is blank)
		var hasOptions = (prov.find('option').length > 1);
		prov.toggle(hasOptions);
		prov.prev('.purolator-shipment-prov-label').toggle(hasOptions);
	});
	
	$('.woocommerce_purowebservice_contractid_button').click(function(){
		$('#woocommerce_purowebservice_contractid_display').toggle(this.value=="1");
		if (this.value=="0"){ $('#woocommerce_purowebservice_contractid').val(''); }
	});

	// Validate Credentials Ajax
	$('.purolator-validate').click(function(){
		var url = $(this).attr('href');
		var postvalues= { api_user:$('input#woocommerce_purowebservice_api_user').val(),
				api_key:$('input#woocommerce_purowebservice_api_key').val(),
				customerid:$('input#woocommerce_purowebservice_account').val(),
				contractid:$('input#woocommerce_purowebservice_contractid').val(),
				source_postalcode:$('#woocommerce_purowebservice_shipment_postalcode0').val() };
		// ajax request.
		$('.purowebservice_ajaxupdate').show();
		$.post(url,postvalues,function(data){
			//console.log('Data:'+data);
			$('#woocommerce_purowebservice_validate p').html(data);
			$('#woocommerce_purowebservice_validate').show();
		}).fail(function(jqXHR,textStatus,errorThrown){
			var data = 'Error: Please check your PHP Error log and ensure this plugins requirements are met (PHP5.4+, SimpleXML)' + '<br />' + errorThrown +
						'<br />' + (jqXHR.responseText != null ? jqXHR.responseText : '');
			$('#woocommerce_purowebservice_validate p').html(data);
			$('#woocommerce_purowebservice_validate').show();
			$('.purowebservice_ajaxupdate').hide();
		})
		.done(function() { 
			$('.purowebservice_ajaxupdate').hide();
		});
		return false;
	});
	
	// Validate DEV Credentials Ajax
	$('.purolator-validate-dev').click(function(){
		var url = $(this).attr('href');
		var postvalues= { api_user:$('input#woocommerce_purowebservice_api_dev_user').val(),
				api_key:$('input#woocommerce_purowebservice_api_dev_key').val(),
				customerid:$('input#woocommerce_purowebservice_account').val(),
				contractid:$('input#woocommerce_purowebservice_contractid').val(),
				source_postalcode:$('#woocommerce_purowebservice_shipment_postalcode0').val()  };
		// ajax request.
		$('.purowebservice_ajaxupdate_dev').show();
		$.post(url,postvalues,function(data){
			//console.log('Data:'+data);
			$('#woocommerce_purowebservice_validate_dev p').html(data);
			$('#woocommerce_purowebservice_validate_dev').show();
		}).fail(function(jqXHR,textStatus,errorThrown){
			var data = 'Error: Please check your PHP Error log and ensure this plugins requirements are met (PHP5.4+, SimpleXML)' + '<br />' + errorThrown + 
					   '<br />' + (jqXHR.responseText != null ? jqXHR.responseText : '');
			$('#woocommerce_purowebservice_validate_dev p').html(data);
			$('#woocommerce_purowebservice_validate_dev').show();
			$('.purowebservice_ajaxupdate').hide();
		})
		.done(function() { 
			$('.purowebservice_ajaxupdate_dev').hide();
		});
		return false;
	}); 
	$('.purolator-validate-close').on('click', function() {
		$(this).parent().hide();
		return false;
	});

	// Log Display Ajax
	$('.purolator-log-display').click(function(){
		var url = $(this).attr('href');
		$('.purolator-log-display-loading').show();
		$('#purowebservice_log_display').hide();
		$('.purolator-log-close').hide();
		$.get(url,function(data){
			//console.log('Data:'+data);
			$('#purowebservice_log_display').html(data);
			$('#purowebservice_log_display').slideDown();
			$('.purolator-log-display-loading').hide();
			$('.purolator-log-close').show();
		});
		return false;
	});
	// Shipment Log Display Ajax
	$('.purolator-shipment-log-display').click(function(){
		var url = $(this).attr('href');
		$('.purolator-shipment-log-display-loading').show();
		$('#purowebservice_shipment_log_display').hide();
		$('.purolator-shipment-log-close').hide();
		$.get(url,function(data){
			//console.log('Data:'+data);
			$('#purowebservice_shipment_log_display').html(data);
			$('#purowebservice_shipment_log_display').slideDown();
			$('.purolator-shipment-log-display-loading').hide();
			$('.purolator-shipment-log-close').show();
		});
		return false;
	});
	$('.purolator-shipment-log-close').on('click', function() {
		$('#purowebservice_shipment_log_display,.purolator-shipment-log-close').hide();
	});
	$('.purolator-log-close').on('click', function() {
		$('#purowebservice_log_display,.purolator-log-close').hide();
	});
	
	$('#btn_purowebservice_boxes').click(function() {
		purowebservice_add_elements('#purowebservice_boxes','div.purowebservice_boxes_item');
	});
	$('#purowebservice_boxes').on('click','.purowebservice_box_remove', function() {
		$(this).closest('div.purowebservice_boxes_item').remove(); return false;
	});
	$('#btn_purowebservice_lettermail').click(function() {
		purowebservice_add_elements('#purowebservice_lettermail','.purowebservice_lettermail_item');
        $('#purowebservice_lettermail .purowebservice_lettermail_item').last().find('.purowebservice_lettermail_country').val('CA').trigger('change');
        // re-activate select2.
        var fields = $('#purowebservice_lettermail .purowebservice_lettermail_item');
		purowebservice_reactivate_select(fields, fields.length - 1);
	});
	$('#purowebservice_lettermail').on('change', '.purowebservice_lettermail_country', function(e) {
		var country = $(e.target).val();
		var prov = $(e.target).nextAll('.purowebservice_lettermail_prov');
		var provlist = [];
		if (country=='US'){
			provlist = $('#purowebservice_lettermail_statearray').data('states');
		}
		if (country=='CA'){
			provlist = $('#purowebservice_lettermail_provarray').data('provs');
		}
		prov.find('option').remove();
		prov.append('<option value=""></option>');
		// Populate.
		$.each(provlist,function(key, value) 
		{
			prov.append('<option value=' + key + '>' + value + '</option>');
		});
		// Display if more than 1 option (which is blank)
		prov.toggle(prov.find('option').length > 1);
		
	});
	$('#purowebservice_lettermail').on('click', '.purowebservice_lettermail_remove', function(){
		$(this).closest('.purowebservice_lettermail_item').remove(); return false;
	});
	
	// Service Options: Label and Margin
	$('.purolator-service-label-edit').on('click', function() {
		var input = $(this).hide().nextAll('.purolator-service-label-wrapper').show().children('input');
		if (input.val() == ''){
			input.val(input.prop('placeholder'));
		}
		return false;
	});
	$('.purolator-service-label-remove').on('click', function() {
		$(this).prev('input').val('');
		$(this).parent().hide().prevAll('.purolator-service-label-edit').show();
		return false;
	});
	$('.purolator-service-margin-edit').on('click', function() {
		var input = $(this).hide().nextAll('.purolator-service-margin-wrapper').show().children('input');
		return false;
	});
	$('.purolator-service-margin-remove').on('click', function() {
		$(this).prev('input').val('');
		$(this).parent().hide().prevAll('.purolator-service-margin-edit').show();
		return false;
	});

	// Shipping class rules
	$('#purowebservice_class_rules').on('click', '.btn_purowebservice_rules_clear', function(e) {
		var fields = $(e.target).parent().parent().find('select').each(function() { 
			$(this).find('option:selected').prop('selected', false); 
		});
		if (typeof(jQuery.fn.select2) != 'undefined') {
			fields.trigger('change');
		} else { // chosen
			fields.trigger('chosen:updated');
		}
		return false;
	});
	
	$('#btn_purowebservice_add_rule').click(function() {
		var row = $('tr.purowebservice_rules').first().clone(false);
		$('#purowebservice_class_rules tbody').append(row);
        // re-activate select2.
        var fields = $('#purowebservice_class_rules tr:last td');
        // update names.
        var index = $('#purowebservice_class_rules tr').length - 1;
		purowebservice_reactivate_select(fields, index);
	});
	
	$('#btn_purowebservice_license').on('click', function() {
		var url = $(this).attr('href');
		if ($('input#woocommerce_purowebservice_licenseid').val() != ''){
			var postvalues= { licenseid:$('input#woocommerce_purowebservice_licenseid').val(),
					email:$('input#woocommerce_purowebservice_license_email').val() };
			if (postvalues.licenseid != '')
			// ajax request.
			$('.purowebservice_ajax_licenseupdate').show();
			$('#purowebservice_update_error').hide();
			$.post(url,postvalues,function(data){
				//console.log('Data:'+data);
				if (data && !(/response_false/i.test(data))){
				$('#purowebservice_update_display').html(data);
				$('#purowebservice_update_display').show();
				$('#purowebservice_update_form').hide();
				$( '#purowebservice_update_notice' ).hide();
				} else {
					// error
					$('#purowebservice_update_error').show();
				}
			})
			.done(function() { 
				$('.purowebservice_ajax_licenseupdate').hide();
			});
		} else {
			$('input#woocommerce_purowebservice_licenseid').addClass('invalid');
		}
		return false;
	});
	$('#purowebservice_update_display').on('click','#btn_purowebservice_license_refresh', function() {
		$('#purowebservice_update_display').hide();
		$('#purowebservice_update_form').show();
	});
	$('#btn_purowebservice_license_refresh_cancel').on('click', function() {
		$('#purowebservice_update_display').show();
		$('#purowebservice_update_form').hide();
    });
    $('#purowebservice_btn_tracking_migrate').on('click', function() {
        var url = $(this).attr('href');
        $('.purowebservice_ajax_tracking_migrate').show();
        $.post(url,'',function(data){
            $('#purowebservice_result_tracking_migrate').text(data);
        })
        .done(function() { 
            $('.purowebservice_ajax_tracking_migrate').hide();
        });
        return false;
    });
	$('#purowebservice_btn_shipping_migrate').on('click', function() {
        var url = $(this).attr('href');
        if ($('#purowebservice_btn_shipping_migrate').data('continue')) {
            url += '&continue=' + $('#purowebservice_btn_shipping_migrate').data('continue');
        }
        $('.purowebservice_ajax_shipping_migrate').show();
        $.post(url,'',function(data){
            if (data.indexOf('Continue') === 0){
                window.setTimeout(function() { 
                    var numupdated = /[0-9]+/g;
                    $('#purowebservice_btn_shipping_migrate').data('continue', data.match(numupdated)[0]);
                    $('#purowebservice_btn_shipping_migrate').click(); 
                }, 100);
            } else {
                // complete
                $('#purowebservice_btn_shipping_migrate').data('continue', 0);
            }
            $('#purowebservice_result_shipping_migrate').text(data);
        })
        .done(function() { 
            $('.purowebservice_ajax_shipping_migrate').hide();
        });
        return false;
    });
    $('.purowebservice_tracking_template').on('change', function(e) { 
		var template = $(e.target).find(':selected').data('template');
		$('#purowebservice_tracking_template_preview img').attr('src', template);
	});
    // On Load
    $('#purowebservice_tracking_template_preview img').attr('src', $('.purowebservice_tracking_template').find(':selected').data('template')).parent().show();
});


function purowebservice_reactivate_select(fields, itemindex) {
    
    fields.children('select').each(function () {
        jQuery(this).attr('name', jQuery(this).attr('name').replace('[0]', '[' + itemindex + ']'));
    });
    if (typeof (jQuery.fn.select2) != 'undefined') {
        fields.find('.select2-chosen,.select2-container').remove();
        fields.children('select').select2();
    } else { // chosen
        fields.find('.chosen-container').remove();
        fields.children('select').chosen();
    }
}

// Adds elements (by using the first element as a template)
function purowebservice_add_elements(id,el) {
	var list = jQuery(id+' '+el);
	var i = list.size(); // one p tag.
	// Copy fields.
	var fields = list.first().clone(false);
	// clear the info in fields.
	fields.children().each(function(){
		var item = jQuery(this);
		if (item.prop('id')){
			item.prop('id', item.prop('id').replace('0', i));
		}
		if (item.is('input[type=text],select')){ 
			item.val(''); 
		}
		if (item.is('label')){ // checkbox/radio
			item.children().prop('checked', false);
		}
		if (item.is('input[type=checkbox]')){ // checkbox/radio
			item.prop('checked', false);
		}
		if (item.hasClass('purolator-remove-btn')){
			item.removeClass('hidden');
		}
		if (item.hasClass('purolator-hide-new')){
			item.addClass('hidden');
		}
	});
	jQuery(fields).appendTo(id);

}

