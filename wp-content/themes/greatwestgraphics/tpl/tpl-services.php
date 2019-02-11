<?php
/**
 Template Name: Services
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
  <div class="container">  
  <div class="service-row">
		<?php
		while ( have_posts() ) : the_post(); ?>
			 <?php
			 $fields = CFS()->get('services');
				if (count($fields)) {
						$count = 0;
						foreach ($fields as $field) {
							if ($field['title'] || $field['image']) {
								?>   
								<div class="box <?php echo $field['color_class']; ?>">
								  <h3><?php echo $field['title']; ?></h3>
								  <?php if($field['image']){?>
								  <div class="logo-wrap">
								   <img src="<?php echo $field['image']; ?>" width="282" height="179" alt="" ></div>
								  <?php }?> 
								  <?php echo $field['description']; ?>
								</div>
						<?php } $count++;}?>		
						
				<?php } endwhile; 	?>

	</div>
	</div><!-- #primary -->
</section><!-- .wrap -->

<?php get_footer();
