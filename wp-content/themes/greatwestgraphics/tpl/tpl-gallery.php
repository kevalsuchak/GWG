<?php
/**

  Template Name: Gallery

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
        <div class="gallery-row">
            <?php while (have_posts()) : the_post(); ?>
                <?php
                $fields = CFS()->get('multiple_gallery');
                if (count($fields)) {

                    foreach ($fields as $field) {
                        if ($field['title']) {

                            $image_path = '';
                            $i = 0;
                            foreach ($field['gallery'] as $img)
                                $image_path .= $img['image'] . ',';

                            $image_path = rtrim($image_path, ',');
                            
                           if($field['gallery'][0]['image'])
                                $gallery_img = $field['gallery'][0]['image'];
                           else
                               $gallery_img = $field['gallery'][1]['image'];
                            ?>   
                            <div class="gallery-box"> <a href="javascript:void(0)" data-links="<?php echo $image_path; ?>" class="multiple-gallery" >
                                    <div class="lazy-image-wrap">
                                        <div class="lazy-image"> <img data-src="<?php echo $gallery_img; ?>" src="<?php bloginfo('template_directory'); ?>/images/loader.png" width="1" height="1" alt="<?php echo $field['title']; ?>" class="lazy"> </div>
                                    </div>
                                    <h3><?php echo $field['title']; ?></h3>
                                </a> </div>

            <?php }
        }
    } ?>		

             </div>
                <?php
                $fields = CFS()->get('monthly_specials');
                $count =1;
                if (count($fields)) {?>
                    <div class="offer-row">
                        <?php if ($field['title']) {
                            foreach ($fields as $field) {
                                ?>                                           
                                <div class="<?php if($count==1) echo 'monthly-offer'; else echo 'grad-wear';?> box"> <a href="<?php echo $field['url']; ?>">    
                                    <?php if($count==1) {?>
                                        <img src="<?php echo $field['image']; ?>" width="235" height="208" alt="<?php echo $field['title']; ?>">
                                    <?php } else {?>    
                                        <img src="<?php echo $field['image']; ?>" width="395" height="169" alt="<?php echo $field['title']; ?>">
                                    <?php }?>     
                                        <div class="description">
                                            <h3><?php echo $field['title']; ?></h3>
                                <?php echo $field['description']; ?>
                                        </div>
                                    </a> </div>
                        <?php $count++;}
                    } ?>
                    </div>  
    <?php } ?>
<?php endwhile; ?>

       
    </div><!-- #primary -->
</section><!-- .wrap -->

<?php
get_footer();
