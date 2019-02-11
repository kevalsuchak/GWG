<?php
/**

  Template Name: Contact us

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
        <div class="contact-form">
                <?php while (have_posts()) : the_post(); ?>
                <div class="aside">
    <?php the_content(); ?>
                </div>

                <div class="right-content">
                    <h2><?php the_title(); ?></h2>                    
    <?php echo do_shortcode('[contact-form-7 id="333" title="Contact form 1"]'); ?>

                </div>

<?php endwhile; ?>

        </div>
    </div><!-- #primary -->
</section><!-- .wrap -->

<?php
get_footer();
