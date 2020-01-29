<?php
/**

Template Name: How to order

 */

get_header(); ?>

<!--Main Banner-->
<section class="inner-banner margin-top">
  <div class="bg-wrap">
      <?php if(has_post_thumbnail()) the_post_thumbnail('full'); else {?>
        <img src="<?php bloginfo( 'template_directory' ); ?>/images/inner-banner.jpg"  width="1349" height="174" alt="">
    <?php }?>   
     </div>
  <div class="container">
    <div class="description">
      <h1 class="heading"><?php the_title();?></h1>
    </div>
  </div>
</section>

<!--Content-->
<section class="content-sec blue-bg">
  <div class="how-to-order-on order-bg-white ng-scope">
    <div class="container">
      <div class="box-1">
        <h3>Do you Have a <strong>Design?</strong></h3>
        <p><a href="#" class="btn" onclick="yesDesign()">Yes</a> <a href="#" class="btn" onclick="noDesign()">No</a></p>
      </div>
    </div>
  </div>
  <div id="Step2True" class="how-to-order-on  order-bg-blue ng-scope"  >
    <div class="container">
      <div class="box-1">
        <h3>Would you like to order <a class="btn" href="#"  onclick="online()">Online</a> or by <a href="#" class="btn"  onclick="phone()">Phone/Email</a> </h3>
      </div>
    </div>
  </div>
  <div id="Step2False" class="how-to-order-on  order-bg-blue ng-scope"  >
    <div class="container">
      <div class="box-1">
        <h3>We're here to help. </h3>
        <p>Have one of our graphic experts assist in creating your design!</p>
        <p><a href="<?php bloginfo('url')?>/contact-us/" class="btn" >Contact Us Now!</a></p>
      </div>
    </div>
  </div>
  <div id="Step3Online" class="how-to-order-on order-step3 ng-scope"  >
    <div class="container">
      <div class="box-1">
          <?php while(have_posts()): the_post();
         the_content();
         
         endwhile;
         ?>
      </div>
    </div>
  </div>
  <div  id="Step3PhoneEmail" class="how-to-order-on  order-step4 ng-scope">
    <div class="container">
      <p>Send your order to <a href="mailto:info@greatwestgraphics.com">info@greatwestgraphics.com</a> or call us at<br/>
        <strong>(604) 321-3285</strong></p>
    </div>
  </div>
  </div>
</section>

<?php get_footer(); ?>
<script>
       function scrollTo(target){
            var $target = $(target);
            $('html, body').stop().animate({
                'scrollTop': $target.offset().top
            }, 900, 'swing', function () {

            });
        }
    </script> 
<script class="ng-scope">
    function online(){
        $('#Step3Online').show();$('#Step3PhoneEmail').hide();scrollTo('#Step3OnlineMiddle')
    }

    function phone() {
        $('#Step3Online').hide();$('#Step3PhoneEmail').show();scrollTo('#Step3PhoneEmail')
    }

    function yesDesign(){
        $('#Step2True').show();scrollTo('#Step2True');$('#Step2False').hide();
    }

    function noDesign(){
        $('#Step2False').show();scrollTo('#Step2False');$('#Step2True').hide();$('#Step3Online').hide();$('#Step3PhoneEmail').hide()
    }
</script>
<script class="ng-scope">
// Set Up
$('#Step2True').hide()
$('#Step2False').hide()

$('#Step3Online').hide()
$('#Step3PhoneEmail').hide()

</script>

