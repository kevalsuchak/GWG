<?php
/**

  Template Name: Artwork info

 */
get_header();
?>

<!--Main Banner-->
<section class="inner-banner margin-top">
    <div class="bg-wrap">
        <?php if (has_post_thumbnail()) the_post_thumbnail('full');
        else { ?>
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
        <div class="artwork-wrap">
            <?php while (have_posts()) : the_post(); ?>
                <div class="description">
                    <div class="blue-bg">
                      <?php the_content();?>
                    </div>
                    <div class="red-bg">

                        <div class="pdf-link">
                            <a target="_blank" href="<?php if(CFS()->get('file_format_guideline')) echo CFS()->get('file_format_guideline'); else echo '#';?>">Click here for file fomat guidelines</a>
                            <a target="_blank" href="<?php if(CFS()->get('stock_colours')) echo CFS()->get('stock_colours'); else echo '#';?>">Great West Stock Colours 2013 </a>
                        </div>


                    </div>
                </div>
                <?php if(CFS()->get('artwork_image')) {?>
                    <div class="image-box">
                        <img src="<?php echo CFS()->get('artwork_image');?>" width="542" height="595" alt="">
                    </div>
                <?php }?>

            <?php endwhile; ?>

        </div>
    </div><!-- #primary -->
</section><!-- .wrap -->

<?php
get_footer();
