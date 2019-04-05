//Navigation
!function(i){i.fn.menumaker=function(n){var e=i(this),s=i.extend({title:"Menu",format:"language-changer",sticky:!1},n);return this.each(function(){return e.find("li ul").parent().addClass("has-sub"),multiTg=function(){e.find(".has-sub").prepend('<span data-title="" class="submenu-button"></span>'),e.find(".submenu-button").on("click",function(){i(this).toggleClass("submenu-opened").parent().toggleClass("menu-opened"),i(this).siblings("ul").hasClass("open")?i(this).siblings("ul").removeClass("open").hide():i(this).siblings("ul").addClass("open").show()})},"multitoggle"===s.format?multiTg():e.addClass("language-changer"),s.sticky===!0&&e.css("position","fixed"),resizeFix=function(){i(window).width()>1024&&e.find("ul").show(),i(window).width()<=1024&&e.find("ul").hide().removeClass("open")},function(){jQuery(window).width()>1024?(resizeFix("resize"),i(window).on(resizeFix)):(resizeFix(),i(window).on(resizeFix))}})}}(jQuery),function(i){i(document).ready(function(){i("#push_sidebar").menumaker({title:"",format:"multitoggle"})})}(jQuery);
// For small screen Nav
$(document).mouseup(function(a){	
var f=$(a.target).closest(".nav-trigger"),g=$(a.target).closest("#push_sidebar");f.length?(a.preventDefault(),$("html").toggleClass('sidebar_active'),$(".nav-trigger").toggleClass("closemenu"),$(".submenu-button").removeClass("submenu-opened"),$(".has-sub").removeClass("menu-opened"),$(".sub-menu").removeClass("open").hide()):g.length||($("html").removeClass('sidebar_active'),$(".nav-trigger").removeClass("closemenu"), $(".submenu-button").removeClass("submenu-opened"),$(".has-sub").removeClass("menu-opened"),$(".sub-menu").removeClass("open").hide());});





// For menu position
function isTouchDevice(){return true == ("ontouchstart" in window || window.DocumentTouch && document instanceof DocumentTouch);}if(isTouchDevice()===true){}else{$(window).load(function(){jQuery("ul.nav > li.has-sub").hover(function(){var s=$("header").offset(),t=$("header").width(),e=s.left+t,i=$(this).find(".submenu-button").siblings("ul").offset(),n=$(this).find(".submenu-button").siblings("ul").width();e<i.left+n&&$(this).addClass("align-left-menu")},function(){$(this).removeClass("align-left-menu")}),jQuery("ul.nav ul li.has-sub").hover(function(){var s=$("header").offset(),t=$("header").width(),e=s.left,i=e+t,n=$(this).find(".submenu-button").siblings("ul").offset(),l=$(this).find(".submenu-button").siblings("ul").width(),u=n.left;i<u+l&&($(this).addClass("align-left-menu")),e>u&&$(this).addClass("align-right-menu")},function(){$(this).removeClass("align-left-menu"),$(this).removeClass("align-right-menu")}),
$(".nav-wrap nav ul.nav ul .has-sub").each(function(iz) {$(this).css("z-index","1"+iz);});});}



/*$(window).load(function() {
$(".nav-wrap nav .has-sub").each(function(ie) {$(this).css("z-index","111"+ie)});
});*/
//Navigation End

// Click Dropdown
//$(document).mouseup(function(a){
//	
//	alert("sfdgsfdg")
//	
//var f=$(a.target).closest(".small-screen-icon"),g=$(a.target).closest(".aside-left .small-screen-box");f.length?(a.preventDefault(),$(".aside-left .small-screen-box").slideToggle(),$(".small-screen-icon").toggleClass("active")):g.length||('');
//	
//		
//var sf=$(a.target).closest(".search-triger , .search-close"),sg=$(a.target).closest(".search-field");sf.length?(a.preventDefault(),$(".search-wrap").fadeToggle(),$(".search-wrap").toggleClass("active")):sg.length||($(".search-wrap").hide(),$(".search-triger").removeClass("active"));
//
//});



$('.small-screen-icon').click(function() {
$(this).toggleClass("active");
$(".aside-left .small-screen-box").slideToggle()
});


$(document).click(function(fc) 
{
    var click_box = $(".aside-left");
    if (!click_box.is(fc.target) && click_box.has(fc.target).length === 0) 
    {
        $(".aside-left .small-screen-box").slideUp()
		$(".small-screen-icon").removeClass("active");
    }
});


$('.search-triger').click(function() {
$(this).toggleClass("active");
$(".search-wrap").fadeToggle();
});


$(document).click(function(fc) 
{
    var click_box = $(".search-triger , .search-wrap");
    if (!click_box.is(fc.target) && click_box.has(fc.target).length === 0) 
    {
        $(".search-wrap").fadeOut();
		$(".small-screen-icon").removeClass("active");
    }
});





// Header Shrink
$(function(){function b(){return window.pageYOffset||document.documentElement.scrollTop}$(window).scroll(function(){b()>=1?($("html").addClass("head-fix")):($("html").removeClass("head-fix"))})});
// Header Shrink End

// Scroll Top Js
var offset=0,duration=500;jQuery(window).scroll(function(){jQuery(this).scrollTop()>offset?jQuery(".scrollup").fadeIn():jQuery(".scrollup").fadeOut()}),jQuery(".scrollup").click(function(a){return a.preventDefault(),jQuery("html, body").animate({scrollTop:0},duration),!1});

// For smooth scroll click
$(".bounce-out a[href*=#]").click(function(a){$("html, body").animate({scrollTop:$($.attr(this,"href")).offset().top},500),a.preventDefault()});
// All combine script

jQuery(window).load(function(){
$(".nav-wrap nav ul.nav ul .has-sub .submenu-button").each(function() {
	var texts=$(this).next("a").text();
    $(this).attr('',texts);
	alert(texts)
});
});

jQuery(document).ready(function(){

$(".bg-wrap img").each(function(da){var db=$(this).attr("src");$(this).parent().css("background-image","url("+db+")")});


// Margin top	
var setMargin=$("header").outerHeight();jQuery(".margin-top").css("margin-top",setMargin);
$(".alignright,.alignleft").closest("p").addClass("pn")
// Table wrap
$("table").wrap("<div class='table-responsive'></div>");

$(function() {
function resize_query() {
	var ww = jQuery(window).innerWidth();
	var cw = jQuery("footer .container").innerWidth()-30;
	var calw = ww-cw;
	var dw = calw/2;
	$(".left-space").css('padding-left',dw);
	$(".right-space").css('padding-right',dw)
}	
$(window).load(function() {
resize_query();
});
$(window).resize(function() {
resize_query();
});
});


// Equal Height	
equalheight = function(container){
var currentTallest = 0,
     currentRowStart = 0,
     rowDivs = new Array(),
     $el,
     topPosition = 0;
 $(container).each(function() {
   $el = $(this);
   $($el).height('auto')
   topPostion = $el.position().top;
   if (currentRowStart != topPostion) {
     for (currentDiv = 0 ; currentDiv < rowDivs.length ; currentDiv++) {
       rowDivs[currentDiv].height(currentTallest);
     }
     rowDivs.length = 0; // empty the array
     currentRowStart = topPostion;
     currentTallest = $el.height();
     rowDivs.push($el);
   } else {
     rowDivs.push($el);
     currentTallest = (currentTallest < $el.height()) ? ($el.height()) : (currentTallest);
  }
   for (currentDiv = 0 ; currentDiv < rowDivs.length ; currentDiv++) {
     rowDivs[currentDiv].height(currentTallest);
   }
 });
}
var all_elemnt = $(".category-box .description, .reviews-box .equal-box, .offer-row .box , .service-row .box");

all_elemnt2 = $(".related-styles.Featured .product-box .description");


$(window).load(function() {
equalheight(all_elemnt);
equalheight(all_elemnt2);
setTimeout(function() {
equalheight(all_elemnt);  
equalheight(all_elemnt2);
   
},300 );

});
$(window).resize(function(){
equalheight(all_elemnt);
equalheight(all_elemnt2);
setTimeout(function() {
equalheight(all_elemnt);   
equalheight(all_elemnt2);   
},300 );
});
// Lazy load
jQuery(function(a){var b=function(){a("img.lazy").each(function(){var b=a(this).offset().top,c=a(window).scrollTop(),d=a(window).height(),e=b-c<d;e&&(a(this).attr("src",a(this).attr("data-src")).removeClass("lazy"),a(this).attr("src",a(this).attr("data-src")).addClass("lazyFade"),$(".bg-photo img").each(function(da){var db=$(this).attr("src");$(this).parent().css("background-image","url("+db+")")}))})};a(function(){b(),a(window).scroll(function(){b()}),a(window).load(function(){b()})})});

// Read More
var maxLength = 135;
    $(".show-read-more").each(function(){
        var myStr = $(this).text();
        if($.trim(myStr).length > maxLength){
            var newStr = myStr.substring(0, maxLength);
            var removedStr = myStr.substring(maxLength, $.trim(myStr).length);
            $(this).empty().html(newStr);
            $(this).append('<span class="more-text">' + removedStr + '</span>');
			$(this).append('<br><a href="javascript:void(0);" class="read-more">Read more</a>');
        }
    });
    $(".read-more").click(function(){
        $(this).siblings(".more-text").toggle();
      //  $(this).remove();
    });

// Accordian
$('.aside-accordian > .aside-accordianContent:first-of-type').css('display','block');
$('.aside-accordingHead').addClass('active');
$('.aside-accordianContent').addClass('active').css('display','block');
$('.aside-accordingHead').click(function(){
$(this).toggleClass('active');
$(this).next('.aside-accordianContent').slideToggle('slow');
$(this).next('.aside-accordianContent').toggleClass('active');
});
// Multilevel Menu
jQuery('.side-menu li.active').addClass('open').children('ul').show();
jQuery('.side-menu li.current-menu-item').addClass('open').children('ul').show();
jQuery('.side-menu li.current-menu-ancestor').addClass('open').children('ul').show();
jQuery('.side-menu li ul').parent().addClass("has-sub");
//jQuery('.side-menu >ul > li.has-sub >a').attr("href","javascript:void(0);"); 
jQuery('.side-menu li.has-sub').prepend('<span class="submenu-button"></span>')
jQuery('.side-menu li.has-sub>span.submenu-button').on('click', function(){
 	var element = jQuery(this).parent('ul li');
    if (element.hasClass('open')) {
    element.removeClass('open');
    element.find('li').removeClass('open');
    element.find('ul').slideUp(200);
  } else {
	element.addClass('open');
    element.children('ul').slideDown(200);
    element.siblings('li').children('ul').slideUp(200);
    element.siblings('li').removeClass('open');
    element.siblings('li').find('li').removeClass('open');
    element.siblings('li').find('ul').slideUp(200);
  }
});

//Collapsing Position
var navPos =$('header .nav-wrap').height()+20;
$('.collapsing-all').on('shown.bs.collapse', function (e) {
var panelHeadingHeight = $('.collapsing-all .panel-heading').height();
var animationSpeed = 100; // animation speed in milliseconds
var currentScrollbarPosition = $(document).scrollTop();
var topOfPanelContent = $(e.target).offset().top;
if ( currentScrollbarPosition >  topOfPanelContent - panelHeadingHeight) {
$("html, body").animate({ scrollTop: topOfPanelContent - panelHeadingHeight-navPos }, animationSpeed);
}});
});


// Accordian
$('.accordian-all > .accordianContent:first-of-type').css('display','block');
$('.accordingHead:first').addClass('active');
$('.accordianContent:first').addClass('active');
$('.accordingHead').click(function(){
$('.accordingHead').removeClass('active');
$('.accordianContent').slideUp('slow');
$('.accordianContent').removeClass('active');
$(this).addClass('active');
$(this).next('.accordianContent').slideDown('100').addClass('active');
});

$('#cardclick').click(function() {
if($('#cardclick').is(':checked')) { $(".CreditCardField").show(); }
});
$("#paypalclick").click(function() {
$(".CreditCardField").hide();
});

// Table fix
(function($) {
   $.fn.fixMe = function() {
      return this.each(function() {
         var $this = $(this),
             $t_fixed;
         function init() {
            //$this.wrap('<div class="container" />');
            $t_fixed = $this.clone().removeAttr( "id" );
            $t_fixed.find("tbody").remove().end().addClass("fixed").insertBefore($this);
			$(".product-detail .group_products .overflowMain table:not(.fixed) thead").css('opacity',0)
			
			
			resizeFixed();
			
         }
         function resizeFixed() {
            $t_fixed.find("th").each(function(index) {
               $(this).css("width",$this.find("th").eq(index).outerWidth()+"px");
			   $t_fixed.css("width",$this.eq(index).outerWidth()+"px")
			   //$(".product-detail .group_products .overflowMain .table-responsive").css("width",$this.eq(index).outerWidth()+"px")
			  
            });
         }
         function scrollFixed() {
            var offset = $(this).scrollTop(),
            tableOffsetTop = $this.offset().top,
            tableOffsetBottom = tableOffsetTop + $this.height() - $this.find("thead").height();
            if(offset < tableOffsetTop || offset > tableOffsetBottom)
              // $t_fixed.hide();
			 // $t_fixed.css("top",tableOffsetTop),	  
			  
			  $t_fixed.show();
            else if(offset >= tableOffsetTop && offset <= tableOffsetBottom && $t_fixed.is(":hidden"))
			//$t_fixed.css("top",tableOffsetTop),
               $t_fixed.show();
         }
         $(window).resize(resizeFixed);
         $(window).scroll(scrollFixed);
         init();
      });
   };
})(jQuery);
$(document).ready(function(){
$(".product-detail .group_products .overflowMain table").fixMe();
var scroll_pos = $('.product-detail .group_products .overflowMain .table-responsive');
$(scroll_pos).scroll(function(tsp) {
$('.product-detail .group_products .overflowMain table.fixed').css("left", -$(scroll_pos).scrollLeft());	
$('.product-detail .group_products .row-label').css("left", $(scroll_pos).scrollLeft());
$('.product-detail .group_products .row-label').css("left", $(scroll_pos).scrollLeft());});
});