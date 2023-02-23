/* global pdr_product_params */

'use strict' ;
jQuery( function ( $ ) {

    var PDR_Frontend = {
        init : function () {
            $( document ).on( 'click' , '.pdr_customize_button' , this.force_guest_user ) ;
        } ,

        force_guest_user : function ( event ) {

            if ( '1' != pdr_product_params.force_guest || '0' != pdr_product_params.user_id ) {
                return true ;
            }

            event.preventDefault( ) ;

            PDR_Frontend.pdr_alert( pdr_product_params.force_guest_alert_message ) ;

            return false ;
        } , pdr_block : function ( id ) {
            if ( !this.pdr_is_blocked( id ) ) {
                $( id ).addClass( 'processing' ).block( {
                    message : null ,
                    overlayCSS : {
                        background : '#fff' ,
                        opacity : 0.7
                    }

                } )
            }
        } ,
        pdr_unblock : function ( id ) {
            $( id ).removeClass( 'processing' ).unblock() ;
        } ,
        pdr_is_blocked : function ( id ) {
            return $( id ).is( '.processing' ) || $( id ).parents( '.processing' ).length ;
        } , pdr_alert : function ( msg ) {
            $.alertable.alert( msg , {
                html : true
            } )
        }

    } ;

    PDR_Frontend.init() ;
} ) ;
