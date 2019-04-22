<?php
get_header();

if (is_shop()) { ?>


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
       

                    

                        <?php if (have_posts()) : ?>

                            <div class="clearfix"></div>

                           <?php  $cnt= 0; if ( have_posts() ) : 

				echo do_shortcode('[ajax_load_more post_type="product" posts_per_page="6" transition="masonry" masonry_selector=".product-box"  masonry_animation="none"]');

		   else : ?>
			<p><?php _e( 'Sorry we currently do not have any programs that match this criteria.' ); ?></p>
			<?php endif; ?>
                        <?php else: ?>	

                            <p><?php _e('Sorry, no posts matched your criteria.'); ?></p>

                        <?php endif; ?>	
                 
                   
        </div>
        <div style="display:none;"><?php wp_pagenavi(); ?> </div>      
        </div>

   
    </div>
</section>
<?php } ?>

<?php if(is_product_category()){
    $term = get_queried_object();		
    $children = get_terms( $term->taxonomy, array(
    'parent'    => $term->term_id,
    'hide_empty' => false
    ) );  
    
    
if($children) { ?>
<!--Main Banner-->
<section class="inner-banner margin-top">
  <div class="bg-wrap">      
        <img src="<?php bloginfo( 'template_directory' ); ?>/images/inner-banner.jpg"  width="1349" height="174" alt="">
     </div>
  <div class="container">
    <div class="description">
      <h1 class="heading">Product</h1>
    </div>
  </div>
</section>
 
 
 <!--Content-->
<section class="content-sec blue-bg text-center">
  <div class="container">
    
    <h1><?php echo $term->name;?></h1>
    <?php if($term->description) {?>
      <p> <?php echo $description = term_description();?></p>
    <?php }?>    
  
   <div class="category-row">
                
                 <?php 
                    $term = get_queried_object();
                    
                    $childrens = get_terms('product_cat', array(
                                'parent'    => $term->term_id,
                                'hide_empty' => false
                                ) );
                    
                    foreach($childrens as $category) {                  
                    ?>                   
                    <div class="category-box"><a href="<?php echo esc_url( get_term_link( $category ) )?>">                       
                        <div class="lazy-image">
                        <?php 
                                 $cat_thumb_id = get_woocommerce_term_meta( $category->term_id, 'thumbnail_id', true );
                                 $shop_catalog_img = wp_get_attachment_image_src( $cat_thumb_id, 'full' );
                                 if($shop_catalog_img[0]) {?>
                                                <img data-src="<?php echo $shop_catalog_img[0];?>" src="<?php bloginfo('template_directory');?>/images/loaderr.png" width="1" height="1" alt="" class="lazy">
                                 <?php } else {?>
                                                <img data-src="<?php bloginfo('template_directory');?>/images/no-image-found.jpg" src="<?php bloginfo('template_directory');?>/images/loader.png" width="1" height="1" alt="" class="lazy">
                                 <?php }?>	
                        </div> 
                        <div class="description">     
                            <h4><?php echo $category->name; ?></h4>                           
                        </div>
                        </a> 
                    </div>
                    <?php
                    
                    } ?>
                   
                    
         </div>
        
   </div>
  </div>
</section>
<?php } else { 
    
 
	echo $term_slug = $term->slug; 
            $tax = $term->taxonomy;
    ?>

        
<!--Main Banner-->
<section class="inner-banner margin-top">
  <div class="bg-wrap">
      
        <img src="<?php bloginfo( 'template_directory' ); ?>/images/inner-banner.jpg"  width="1349" height="174" alt="">
 
     </div>
  <div class="container">
    <div class="description">
      <h1 class="heading">Product</h1>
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
       

                    

                        <?php if (have_posts()) : ?>

                            <div class="clearfix"></div>

                           <?php  $cnt= 0; if ( have_posts() ) : 

				echo do_shortcode('[ajax_load_more post_type="product" posts_per_page="6" transition="masonry" masonry_selector=".product-box" taxonomy="'. $tax .'" taxonomy_terms="'.$term_slug.'"   masonry_animation="none"]');

		   else : ?>
			<p><?php _e( 'Sorry we currently do not have any programs that match this criteria.' ); ?></p>
			<?php endif; ?>
                        <?php else: ?>	

                            <p><?php _e('Sorry, no posts matched your criteria.'); ?></p>

                        <?php endif; ?>	
                 
                   
        </div>
        <div style="display:none;"><?php wp_pagenavi(); ?> </div> 

        </div>

   
    </div>
</section>

  

<?php }} if (is_product()) { ?>





<!--Main Banner-->
<!--Main Banner-->
<section class="inner-banner margin-top">
  <div class="bg-wrap">
     
        <img src="<?php bloginfo( 'template_directory' ); ?>/images/inner-banner.jpg"  width="1349" height="174" alt="">
  
     </div>
  <div class="container">
    <div class="description">
      <div class="heading"><?php the_title();?></div>
    </div>
  </div>
</section>

<!--Products details start-->

  <!--Content-->
<section class="content-sec blue-bg">
  
    
        <?php if (have_posts()) while (have_posts()) : the_post(); ?>


                <?php woocommerce_get_template_part('content', 'single-product'); ?>



            <?php endwhile; // end of the loop.    ?>		

     
    
 </section>

<?php } ?>


<?php if (is_account_page()) { ?> 
    <!--Content Starts-->
    <section class="content-sec login-wrap">
        <div class="container">
            <h1>Customers login</h1>
            <?php
            while (have_posts()) : the_post();
                the_content();
            endwhile; // End of the loop.
            ?>
        </div>  
    </section>
<?php } ?>   
<?php
get_footer();

