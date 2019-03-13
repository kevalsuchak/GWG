<?php
/*
  Template Name: Blog
 *  */
?>

<?php get_header(); ?>
<!--Main Banner-->
<section class="inner-banner margin-top">
  <div class="bg-wrap"><img src="<?php bloginfo('template_directory')?>/images/inner-banner.jpg" width="1349" height="174" alt=""> </div>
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
		<?php 
		$post_per_page = $wp_query->query_vars['posts_per_page'] ? $wp_query->query_vars['posts_per_page']:8;
		 $paged = ( $_REQUEST['page'] ) ? $_REQUEST['page'] : 1;
		$args = array(
                    'post_type' => 'post',                   
                    'post_status' => 'publish',
                    'posts_per_page'=> $post_per_page,
                    'paged' => $paged
                );
		 $wp_query = new WP_Query($args);
		 if (have_posts()) :
                while (have_posts()) : the_post();	
				global $post;
		$featured_img_url = get_the_post_thumbnail_url(get_the_ID(),'blog-listing-img');  
		?>
          <article class="post-box"> <a href="<?php the_permalink(); ?>" class="border-space">
            <div class="image-box"> <img src="<?php echo $featured_img_url ?>" width="400" height="267" alt=""> </div>
            <h3><?php the_title(); ?></h3>
            <p> <?php echo wp_trim_words( get_the_content(), 25, '...'); ?></p>
            <p class="post-date"><?php echo date('F j, Y',strtotime($post->post_modified));  ?></p>
            <p class="read-story">Read More</p>
            </a> </article>
		<?php 
		endwhile;
            else :
                echo "No post found.";
            
            endif;
			
			if(function_exists("pagination")) {
               pagination($wp_query->max_num_pages);
            }
			
		?>	
          
            
          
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

<?php get_footer(); ?>