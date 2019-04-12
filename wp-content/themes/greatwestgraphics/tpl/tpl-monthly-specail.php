<?php
/**
Template Name: Monthly Specail
 */

get_header(); ?>

<!--Main Banner-->
<section class="inner-banner margin-top">
  <div class="bg-wrap">    
        <img src="<?php bloginfo( 'template_directory' ); ?>/images/inner-banner.jpg"  width="1349" height="174" alt="">     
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
      <div class="row">
   
       <div class="col-md-4 aside-left">
        <h3 class="small-screen-icon">Expand more filter</h3>
        <div class="small-screen-box">
          <div class="aside-accordian">           
               <?php dynamic_sidebar( 'sidebar-1' ); ?>
          </div>
        </div>
      </div>   



    <!--Main Content-->



        <div class="col-md-8 aside-right">
        <h1 class="h2"><?php the_title();?></h1>
				<div class="col-3-products">
				 <?php
					$args = array(
					   'post_type' => 'product',
					   'posts_per_page' => 12,
					   'tax_query' => array(
						  array(
							'taxonomy' => 'product_cat',
							'field' => 'name',
							'terms' => 'sale',
							   ),
					   ),
					);
					$loop = new WP_Query( $args );
					if ( $loop->have_posts() ) {
					   while ( $loop->have_posts() ) : $loop->the_post();
						  wc_get_template_part( 'content', 'product' );
					   endwhile;
					} else {
					echo __( 'No products found' );
					}
					wp_reset_postdata();

					?>

                </div>               
                   
            </div>

        </div>

   
    </div>
</section>

<?php get_footer();
