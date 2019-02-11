<?php
/**
 Template Name: FAQs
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

		<div class="accordian-all">
		 <?php
			$args = array('post_type' => 'faq', 'posts_per_page' => -1, 'order' => 'ASC', 'orderby'=>'ID');
			$faqs = new WP_Query($args);
			$count = 1;
			while ($faqs->have_posts()) : $faqs->the_post();?> 
			  <h3 class="accordingHead"><?php the_title();?></h3>
			  <div class="accordianContent">
				<?php the_content();?>
			  </div>
			<?php endwhile;?>
		</div>

		
	</div><!-- #primary -->
</section><!-- .wrap -->

<?php get_footer();
