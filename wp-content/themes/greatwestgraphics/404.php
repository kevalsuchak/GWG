<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package WordPress
 * @subpackage Twenty_Seventeen
 * @since 1.0
 * @version 1.0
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
            <div class="page-content">
                    <p><?php _e( 'Sorry but the page you are looking for does not exit, have been removed or name changed. please go back <a href="http://www.greatwestgraphics.com/"><strong><u>Home</u></strong></a>', 'twentyseventeen' ); ?></p>
            </div><!-- .page-content -->
    </div>                            
</section>			

<?php get_footer();
