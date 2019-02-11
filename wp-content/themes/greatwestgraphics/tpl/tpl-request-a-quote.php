<?php
/**

  Template Name: Request a Quote

 */
get_header();
?>

<!--Main Banner-->
<section class="inner-banner margin-top">
    <div class="bg-wrap">
        <?php if (has_post_thumbnail())
            the_post_thumbnail('full');
        else {
            ?>
            <img src="<?php bloginfo('template_directory'); ?>/images/inner-banner.jpg"  width="1349" height="174" alt="">
<?php } ?>   
    </div>
    <div class="container">
        <div class="description">
            <h1 class="heading"><?php the_title(); ?></h1>
        </div>
    </div>
</section>

<!--Content-->
<section class="content-sec blue-bg">
  <div class="container">
  <?php
		while ( have_posts() ) : the_post(); 
			echo do_shortcode('[contact-form-7 id="341" title="Request a quote"]');
 
  endwhile; 	?>
  </div>
</section>

<?php
get_footer();
