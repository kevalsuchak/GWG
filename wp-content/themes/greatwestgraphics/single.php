<?php
/**
 * The template for displaying all single posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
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
        <img src="<?php bloginfo( 'template_directory' ); ?>/images/inner-banner.jpg"  width="1349" height="174" alt="">   
     </div>
  <div class="container">
    <div class="description">
      <h1 class="heading">Blog</h1>
    </div>
  </div>
</section>
<!--Content-->
<section class="content-sec blue-bg">
  <div class="container">
	 <div class="row blog-wrap">
		<div class="container">
		  <div class="col-md-9 left-aside">
        <div class="post-row">
		<?php   while ( have_posts() ) : the_post(); 
		global $post;
		?>
          <article class="post-box border-space full-width">
		   <?php if(has_post_thumbnail()) {?>
            <div class="image-box"> <img src="<?php echo get_the_post_thumbnail_url(get_the_ID(),'full'); ?>" alt="<?php the_title(); ?>"/> </div>
		   <?php }?>
            <h1><?php the_title();?></h1>            
            <p class="post-date"><?php echo date('F j, Y',strtotime($post->post_modified));  ?></p>
           <?php the_content();?>
            </article>        
            
        <?php endwhile; ?>
          
        </div>
        
      </div>
      <div class="col-md-3 right-aside">
        <div class="blog-aside">
            <h3>Recent Posts</h3>
            <ul>
        <?php
            $args = array('numberposts' => '6');
            $recent_posts = wp_get_recent_posts($args);
            foreach ($recent_posts as $recent) { ?>
          
            <li><a href="<?php echo get_permalink($recent["ID"]); ?>"><?php echo $recent["post_title"]; ?></a></li>
          
            <?php }?> 
            </ul>
            </div>
      </div>
		</div>
  </div>

	
 </div>
</section>

<?php get_footer();