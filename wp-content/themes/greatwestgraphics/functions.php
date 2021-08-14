<?php
add_action('after_setup_theme', 'woocommerce_support');

function woocommerce_support() {
    add_theme_support('woocommerce');
}

/**
 * Twenty Seventeen functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package WordPress
 * @subpackage Twenty_Seventeen
 * @since 1.0
 */
/**
 * Twenty Seventeen only works in WordPress 4.7 or later.
 */
if (version_compare($GLOBALS['wp_version'], '4.7-alpha', '<')) {
    require get_template_directory() . '/inc/back-compat.php';
    return;
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function gwg_setup() {
    /*
     * Make theme available for translation.
     * Translations can be filed at WordPress.org. See: https://translate.wordpress.org/projects/wp-themes/twentyseventeen
     * If you're building a theme based on Twenty Seventeen, use a find and replace
     * to change 'twentyseventeen' to the name of your theme in all the template files.
     */
    load_theme_textdomain('twentyseventeen');

    // Add default posts and comments RSS feed links to head.
    add_theme_support('automatic-feed-links');

    /*
     * Let WordPress manage the document title.
     * By adding theme support, we declare that this theme does not use a
     * hard-coded <title> tag in the document head, and expect WordPress to
     * provide it for us.
     */
    add_theme_support('title-tag');

    /*
     * Enable support for Post Thumbnails on posts and pages.
     *
     * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
     */

    add_image_size('gwg-featured-image', 2000, 1200, true);

    add_image_size('gwg-thumbnail-avatar', 100, 100, true);

    add_image_size('gwg-homepage1', 216, 255, true);

    add_image_size('gwg-category', 574, 377, true);

    add_image_size('gwg-sub-category', 250, 264, true);

    add_image_size('gwg-category-listing', 172, 221, true);

    add_image_size('gwg-product-details', 537, 600, true);



    // Set the default content width.
    $GLOBALS['content_width'] = 525;

    // This theme uses wp_nav_menu() in two locations.
    register_nav_menus(array(
        'top' => __('Top Menu', 'twentyseventeen'),
        'information' => __('Information Menu', 'twentyseventeen'),
        'why_buy' => __('Why Buy From Us Menu', 'twentyseventeen')
    ));

    /*
     * Switch default core markup for search form, comment form, and comments
     * to output valid HTML5.
     */
    add_theme_support('html5', array(
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ));

    /*
     * Enable support for Post Formats.
     *
     * See: https://codex.wordpress.org/Post_Formats
     */
    add_theme_support('post-formats', array(
        'aside',
        'image',
        'video',
        'quote',
        'link',
        'gallery',
        'audio',
    ));

    // Add theme support for Custom Logo.
    add_theme_support('custom-logo', array(
        'width' => 250,
        'height' => 250,
        'flex-width' => true,
    ));

    // Add theme support for selective refresh for widgets.
    add_theme_support('customize-selective-refresh-widgets');

    /*
     * This theme styles the visual editor to resemble the theme style,
     * specifically font, colors, and column width.
     */
    add_editor_style(array('assets/css/editor-style.css', twentyseventeen_fonts_url()));

    // Define and register starter content to showcase the theme on new sites.
    $starter_content = array(
        'widgets' => array(
            // Place three core-defined widgets in the sidebar area.
            'sidebar-1' => array(
                'text_business_info',
                'search',
                'text_about',
            ),
            // Add the core-defined business info widget to the footer 1 area.
            'sidebar-2' => array(
                'text_business_info',
            ),
            // Put two core-defined widgets in the footer 2 area.
            'sidebar-3' => array(
                'text_about',
                'search',
            ),
        ),
        // Specify the core-defined pages to create and add custom thumbnails to some of them.
        'posts' => array(
            'home',
            'about' => array(
                'thumbnail' => '{{image-sandwich}}',
            ),
            'contact' => array(
                'thumbnail' => '{{image-espresso}}',
            ),
            'blog' => array(
                'thumbnail' => '{{image-coffee}}',
            ),
            'homepage-section' => array(
                'thumbnail' => '{{image-espresso}}',
            ),
        ),
        // Create the custom image attachments used as post thumbnails for pages.
        'attachments' => array(
            'image-espresso' => array(
                'post_title' => _x('Espresso', 'Theme starter content', 'twentyseventeen'),
                'file' => 'assets/images/espresso.jpg', // URL relative to the template directory.
            ),
            'image-sandwich' => array(
                'post_title' => _x('Sandwich', 'Theme starter content', 'twentyseventeen'),
                'file' => 'assets/images/sandwich.jpg',
            ),
            'image-coffee' => array(
                'post_title' => _x('Coffee', 'Theme starter content', 'twentyseventeen'),
                'file' => 'assets/images/coffee.jpg',
            ),
        ),
        // Default to a static front page and assign the front and posts pages.
        'options' => array(
            'show_on_front' => 'page',
            'page_on_front' => '{{home}}',
            'page_for_posts' => '{{blog}}',
        ),
        // Set the front page section theme mods to the IDs of the core-registered pages.
        'theme_mods' => array(
            'panel_1' => '{{homepage-section}}',
            'panel_2' => '{{about}}',
            'panel_3' => '{{blog}}',
            'panel_4' => '{{contact}}',
        ),
        // Set up nav menus for each of the two areas registered in the theme.
        'nav_menus' => array(
            // Assign a menu to the "top" location.
            'top' => array(
                'name' => __('Top Menu', 'twentyseventeen'),
                'items' => array(
                    'link_home', // Note that the core "home" page is actually a link in case a static front page is not used.
                    'page_about',
                    'page_blog',
                    'page_contact',
                ),
            ),
            // Assign a menu to the "social" location.
            'social' => array(
                'name' => __('Social Links Menu', 'twentyseventeen'),
                'items' => array(
                    'link_yelp',
                    'link_facebook',
                    'link_twitter',
                    'link_instagram',
                    'link_email',
                ),
            ),
        ),
    );

    /**
     * Filters Twenty Seventeen array of starter content.
     *
     * @since Twenty Seventeen 1.1
     *
     * @param array $starter_content Array of starter content.
     */
    $starter_content = apply_filters('twentyseventeen_starter_content', $starter_content);

    add_theme_support('starter-content', $starter_content);
}

add_action('after_setup_theme', 'gwg_setup');

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function twentyseventeen_content_width() {

    $content_width = $GLOBALS['content_width'];

    // Get layout.
    $page_layout = get_theme_mod('page_layout');

    // Check if layout is one column.
    if ('one-column' === $page_layout) {
        if (twentyseventeen_is_frontpage()) {
            $content_width = 644;
        } elseif (is_page()) {
            $content_width = 740;
        }
    }

    // Check if is single post and there is no sidebar.
    if (is_single() && !is_active_sidebar('sidebar-1')) {
        $content_width = 740;
    }

    /**
     * Filter Twenty Seventeen content width of the theme.
     *
     * @since Twenty Seventeen 1.0
     *
     * @param int $content_width Content width in pixels.
     */
    $GLOBALS['content_width'] = apply_filters('twentyseventeen_content_width', $content_width);
}

add_action('template_redirect', 'twentyseventeen_content_width', 0);

/**
 * Register custom fonts.
 */
function twentyseventeen_fonts_url() {
    $fonts_url = '';

    /*
     * Translators: If there are characters in your language that are not
     * supported by Libre Franklin, translate this to 'off'. Do not translate
     * into your own language.
     */
    $libre_franklin = _x('on', 'Libre Franklin font: on or off', 'twentyseventeen');

    if ('off' !== $libre_franklin) {
        $font_families = array();

        $font_families[] = 'Libre Franklin:300,300i,400,400i,600,600i,800,800i';

        $query_args = array(
            'family' => urlencode(implode('|', $font_families)),
            'subset' => urlencode('latin,latin-ext'),
        );

        $fonts_url = add_query_arg($query_args, 'https://fonts.googleapis.com/css');
    }

    return esc_url_raw($fonts_url);
}

/**
 * Add preconnect for Google Fonts.
 *
 * @since Twenty Seventeen 1.0
 *
 * @param array  $urls           URLs to print for resource hints.
 * @param string $relation_type  The relation type the URLs are printed.
 * @return array $urls           URLs to print for resource hints.
 */
function twentyseventeen_resource_hints($urls, $relation_type) {
    if (wp_style_is('twentyseventeen-fonts', 'queue') && 'preconnect' === $relation_type) {
        $urls[] = array(
            'href' => 'https://fonts.gstatic.com',
            'crossorigin',
        );
    }

    return $urls;
}

//add_filter('wp_resource_hints', 'twentyseventeen_resource_hints', 10, 2);

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function twentyseventeen_widgets_init() {
    register_sidebar(array(
        'name' => __('Sidebar', 'twentyseventeen'),
        'id' => 'sidebar-1',
        'description' => __('Add widgets here to appear in your sidebar on category page.', 'twentyseventeen'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget' => '</section>',
        'before_title' => '<h2 class="widget-title">',
        'after_title' => '</h2>',
    ));

    register_sidebar(array(
        'name' => __('Footer 1', 'twentyseventeen'),
        'id' => 'sidebar-2',
        'description' => __('Add widgets here to appear in your footer.', 'twentyseventeen'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget' => '</section>',
        'before_title' => '<h2 class="widget-title">',
        'after_title' => '</h2>',
    ));

    register_sidebar(array(
        'name' => __('Footer 2', 'twentyseventeen'),
        'id' => 'sidebar-3',
        'description' => __('Add widgets here to appear in your footer.', 'twentyseventeen'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget' => '</section>',
        'before_title' => '<h2 class="widget-title">',
        'after_title' => '</h2>',
    ));
}

add_action('widgets_init', 'twentyseventeen_widgets_init');

/**
 * Replaces "[...]" (appended to automatically generated excerpts) with ... and
 * a 'Continue reading' link.
 *
 * @since Twenty Seventeen 1.0
 *
 * @param string $link Link to single post/page.
 * @return string 'Continue reading' link prepended with an ellipsis.
 */
function twentyseventeen_excerpt_more($link) {
    if (is_admin()) {
        return $link;
    }

    $link = sprintf('<p class="link-more"><a href="%1$s" class="more-link">%2$s</a></p>', esc_url(get_permalink(get_the_ID())),
            /* translators: %s: Name of current post */ sprintf(__('Continue reading<span class="screen-reader-text"> "%s"</span>', 'twentyseventeen'), get_the_title(get_the_ID()))
    );
    return ' &hellip; ' . $link;
}

//add_filter('excerpt_more', 'twentyseventeen_excerpt_more');

/**
 * Handles JavaScript detection.
 *
 * Adds a `js` class to the root `<html>` element when JavaScript is detected.
 *
 * @since Twenty Seventeen 1.0
 */
function twentyseventeen_javascript_detection() {
    echo "<script>(function(html){html.className = html.className.replace(/\bno-js\b/,'js')})(document.documentElement);</script>\n";
}

//add_action('wp_head', 'twentyseventeen_javascript_detection', 0);

/**
 * Add a pingback url auto-discovery header for singularly identifiable articles.
 */
function twentyseventeen_pingback_header() {
    if (is_singular() && pings_open()) {
        printf('<link rel="pingback" href="%s">' . "\n", get_bloginfo('pingback_url'));
    }
}

//add_action('wp_head', 'twentyseventeen_pingback_header');

/**
 * Display custom color CSS.
 */
function twentyseventeen_colors_css_wrap() {
    if ('custom' !== get_theme_mod('colorscheme') && !is_customize_preview()) {
        return;
    }

    require_once( get_parent_theme_file_path('/inc/color-patterns.php') );
    $hue = absint(get_theme_mod('colorscheme_hue', 250));
    ?>
    <style type="text/css" id="custom-theme-colors" <?php
    if (is_customize_preview()) {
        echo 'data-hue="' . $hue . '"';
    }
    ?>>
    <?php echo twentyseventeen_custom_colors_css();
    ?>
    </style>
    <?php
}

//add_action('wp_head', 'twentyseventeen_colors_css_wrap');

/**
 * Enqueue scripts and styles.
 */
function twentyseventeen_scripts() {
    // Add custom fonts, used in the main stylesheet.
    wp_enqueue_style('twentyseventeen-fonts', twentyseventeen_fonts_url(), array(), null);

    // Theme stylesheet.
    wp_enqueue_style('twentyseventeen-style', get_stylesheet_uri());

    // Load the dark colorscheme.
    if ('dark' === get_theme_mod('colorscheme', 'light') || is_customize_preview()) {
        wp_enqueue_style('twentyseventeen-colors-dark', get_theme_file_uri('/assets/css/colors-dark.css'), array('twentyseventeen-style'), '1.0');
    }

    // Load the Internet Explorer 9 specific stylesheet, to fix display issues in the Customizer.
    if (is_customize_preview()) {
        wp_enqueue_style('twentyseventeen-ie9', get_theme_file_uri('/assets/css/ie9.css'), array('twentyseventeen-style'), '1.0');
        wp_style_add_data('twentyseventeen-ie9', 'conditional', 'IE 9');
    }

    // Load the Internet Explorer 8 specific stylesheet.
    wp_enqueue_style('twentyseventeen-ie8', get_theme_file_uri('/assets/css/ie8.css'), array('twentyseventeen-style'), '1.0');
    wp_style_add_data('twentyseventeen-ie8', 'conditional', 'lt IE 9');

    // Load the html5 shiv.
    wp_enqueue_script('html5', get_theme_file_uri('/assets/js/html5.js'), array(), '3.7.3');
    wp_script_add_data('html5', 'conditional', 'lt IE 9');

    wp_enqueue_script('twentyseventeen-skip-link-focus-fix', get_theme_file_uri('/assets/js/skip-link-focus-fix.js'), array(), '1.0', true);

    $twentyseventeen_l10n = array(
        'quote' => twentyseventeen_get_svg(array('icon' => 'quote-right')),
    );

    if (has_nav_menu('top')) {
        wp_enqueue_script('twentyseventeen-navigation', get_theme_file_uri('/assets/js/navigation.js'), array('jquery'), '1.0', true);
        $twentyseventeen_l10n['expand'] = __('Expand child menu', 'twentyseventeen');
        $twentyseventeen_l10n['collapse'] = __('Collapse child menu', 'twentyseventeen');
        $twentyseventeen_l10n['icon'] = twentyseventeen_get_svg(array('icon' => 'angle-down', 'fallback' => true));
    }

    wp_enqueue_script('twentyseventeen-global', get_theme_file_uri('/assets/js/global.js'), array('jquery'), '1.0', true);

    wp_enqueue_script('jquery-scrollto', get_theme_file_uri('/assets/js/jquery.scrollTo.js'), array('jquery'), '2.1.2', true);

    wp_localize_script('twentyseventeen-skip-link-focus-fix', 'twentyseventeenScreenReaderText', $twentyseventeen_l10n);

    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }
}

//add_action('wp_enqueue_scripts', 'twentyseventeen_scripts');

/**
 * Add custom image sizes attribute to enhance responsive image functionality
 * for content images.
 *
 * @since Twenty Seventeen 1.0
 *
 * @param string $sizes A source size value for use in a 'sizes' attribute.
 * @param array  $size  Image size. Accepts an array of width and height
 *                      values in pixels (in that order).
 * @return string A source size value for use in a content image 'sizes' attribute.
 */
function twentyseventeen_content_image_sizes_attr($sizes, $size) {
    $width = $size[0];

    if (740 <= $width) {
        $sizes = '(max-width: 706px) 89vw, (max-width: 767px) 82vw, 740px';
    }

    if (is_active_sidebar('sidebar-1') || is_archive() || is_search() || is_home() || is_page()) {
        if (!( is_page() && 'one-column' === get_theme_mod('page_options') ) && 767 <= $width) {
            $sizes = '(max-width: 767px) 89vw, (max-width: 1000px) 54vw, (max-width: 1071px) 543px, 580px';
        }
    }

    return $sizes;
}

add_filter('wp_calculate_image_sizes', 'twentyseventeen_content_image_sizes_attr', 10, 2);

/**
 * Filter the `sizes` value in the header image markup.
 *
 * @since Twenty Seventeen 1.0
 *
 * @param string $html   The HTML image tag markup being filtered.
 * @param object $header The custom header object returned by 'get_custom_header()'.
 * @param array  $attr   Array of the attributes for the image tag.
 * @return string The filtered header image HTML.
 */
function twentyseventeen_header_image_tag($html, $header, $attr) {
    if (isset($attr['sizes'])) {
        $html = str_replace($attr['sizes'], '100vw', $html);
    }
    return $html;
}

add_filter('get_header_image_tag', 'twentyseventeen_header_image_tag', 10, 3);

/**
 * Add custom image sizes attribute to enhance responsive image functionality
 * for post thumbnails.
 *
 * @since Twenty Seventeen 1.0
 *
 * @param array $attr       Attributes for the image markup.
 * @param int   $attachment Image attachment ID.
 * @param array $size       Registered image size or flat array of height and width dimensions.
 * @return array The filtered attributes for the image markup.
 */
function twentyseventeen_post_thumbnail_sizes_attr($attr, $attachment, $size) {
    if (is_archive() || is_search() || is_home()) {
        $attr['sizes'] = '(max-width: 767px) 89vw, (max-width: 1000px) 54vw, (max-width: 1071px) 543px, 580px';
    } else {
        $attr['sizes'] = '100vw';
    }

    return $attr;
}

add_filter('wp_get_attachment_image_attributes', 'twentyseventeen_post_thumbnail_sizes_attr', 10, 3);

/**
 * Use front-page.php when Front page displays is set to a static page.
 *
 * @since Twenty Seventeen 1.0
 *
 * @param string $template front-page.php.
 *
 * @return string The template to be used: blank if is_home() is true (defaults to index.php), else $template.
 */
function twentyseventeen_front_page_template($template) {
    return is_home() ? '' : $template;
}

add_filter('frontpage_template', 'twentyseventeen_front_page_template');

/**
 * Modifies tag cloud widget arguments to display all tags in the same font size
 * and use list format for better accessibility.
 *
 * @since Twenty Seventeen 1.4
 *
 * @param array $args Arguments for tag cloud widget.
 * @return array The filtered arguments for tag cloud widget.
 */
function twentyseventeen_widget_tag_cloud_args($args) {
    $args['largest'] = 1;
    $args['smallest'] = 1;
    $args['unit'] = 'em';
    $args['format'] = 'list';

    return $args;
}

add_filter('widget_tag_cloud_args', 'twentyseventeen_widget_tag_cloud_args');

/**
 * Implement the Custom Header feature.
 */
require get_parent_theme_file_path('/inc/custom-header.php');

/**
 * Custom template tags for this theme.
 */
require get_parent_theme_file_path('/inc/template-tags.php');

/**
 * Additional features to allow styling of the templates.
 */
require get_parent_theme_file_path('/inc/template-functions.php');

/**
 * Customizer additions.
 */
require get_parent_theme_file_path('/inc/customizer.php');

/**
 * SVG icons functions and filters.
 */
//require get_parent_theme_file_path('/inc/icon-functions.php');

add_action('init', 'cptui_register_my_cpt_slider');

function cptui_register_my_cpt_slider() {
    register_post_type('slider', array(
        'label' => 'Home Sliders',
        'description' => '',
        'public' => true,
        'show_ui' => true,
        'show_in_menu' => true,
        'capability_type' => 'post',
        'map_meta_cap' => true,
        'hierarchical' => false,
        'rewrite' => array('slug' => 'slider', 'with_front' => true),
        'query_var' => true,
        'supports' => array('title', 'editor', 'excerpt', 'trackbacks', 'custom-fields', 'comments', 'revisions', 'thumbnail', 'author', 'page-attributes', 'post-formats'),
        'labels' => array(
            'name' => 'Home Sliders',
            'singular_name' => 'Slider',
            'menu_name' => 'Home Sliders',
            'add_new' => 'Add Slider',
            'add_new_item' => 'Add New Slider',
            'edit' => 'Edit',
            'edit_item' => 'Edit Slider',
            'new_item' => 'New Slider',
            'view' => 'View Slider',
            'view_item' => 'View Slider',
            'search_items' => 'Search Home Sliders',
            'not_found' => 'No Home Sliders Found',
            'not_found_in_trash' => 'No Home Sliders Found in Trash',
            'parent' => 'Parent Slider',
        )
    ));

    // FAQ Post type
    register_post_type('faq', array(
        'label' => 'FAQs',
        'description' => '',
        'public' => true,
        'show_ui' => true,
        'show_in_menu' => true,
        'capability_type' => 'post',
        'map_meta_cap' => true,
        'hierarchical' => false,
        'rewrite' => array('slug' => 'faq', 'with_front' => true),
        'query_var' => true,
        'supports' => array('title', 'editor', 'excerpt', 'trackbacks', 'custom-fields', 'comments', 'revisions', 'thumbnail', 'author', 'page-attributes', 'post-formats'),
        'labels' => array(
            'name' => 'FAQs',
            'singular_name' => 'FAQ',
            'menu_name' => 'FAQs',
            'add_new' => 'Add FAQ',
            'add_new_item' => 'Add New FAQ',
            'edit' => 'Edit',
            'edit_item' => 'Edit FAQ',
            'new_item' => 'New FAQ',
            'view' => 'View FAQ',
            'view_item' => 'View FAQ',
            'search_items' => 'Search FAQs',
            'not_found' => 'No FAQs Found',
            'not_found_in_trash' => 'No FAQs Found in Trash',
            'parent' => 'Parent FAQ',
        )
    ));
}

// We can upload svg and xml image from media
function cc_mime_types($mimes) {
    $mimes['svg'] = 'image/svg+xml';
    return $mimes;
}

add_filter('upload_mimes', 'cc_mime_types');

/* Social Media Links */
add_action('admin_menu', 'social_links_menu');

function social_links_menu() {
    add_menu_page('Get Connected', 'Get Connected', 'manage_options', 'social-links', 'social_link_page');
}

function social_link_page() {
    ?>
    <div class="wrap">
        <h2>Contact details and Social Media Links</h2>
        <form method="post" action="options.php">
            <?php wp_nonce_field('update-options') ?>
            <p><strong>Top header order message:</strong><br />
                <input type="text" name="top_header_msg" size="45" value="<?php echo get_option('top_header_msg'); ?>" />
            </p>
            <p><strong>Address:</strong><br />
                <textarea name="address"><?php echo get_option('address'); ?></textarea>
            </p>
            <p><strong>Phone No.:</strong><br />
                <input type="text" name="phoneno" size="45" value="<?php echo get_option('phoneno'); ?>" />
            </p>
            <p><strong>Fax:</strong><br />
                <input type="text" name="fax" size="45" value="<?php echo get_option('fax'); ?>" />
            </p>
            <p><strong>Email ID:</strong><br />
                <input type="text" name="emailid" size="45" value="<?php echo get_option('emailid'); ?>" />
            </p>
            <p><strong>Facebook ID:</strong><br />
                <input type="text" name="facebookid" size="45" value="<?php echo get_option('facebookid'); ?>" />
            </p>
            <p><strong>Twitter ID:</strong><br />
                <input type="text" name="twitterid" size="45" value="<?php echo get_option('twitterid'); ?>" />
            </p>
            <p><strong>Linkedin ID:</strong><br />
                <input type="text" name="linkedinid" size="45" value="<?php echo get_option('linkedinid'); ?>" />
            </p>
            <p><strong>G-Plus:</strong><br />
                <input type="text" name="gplusid" size="45" value="<?php echo get_option('gplusid'); ?>" />
            </p>
            <p>
                <input class="button-primary" type="submit" name="Submit" value="Save" />
            </p>
            <input type="hidden" name="action" value="update" />
            <input type="hidden" name="page_options" value="top_header_msg,address,phoneno,fax,emailid,facebookid,twitterid,linkedinid,gplusid" />
        </form>
    </div>
    <?php
}

// woocommerce customization start

remove_action('woocommerce_before_shop_loop_item', 'woocommerce_template_loop_product_link_open', 10);

remove_action('woocommerce_before_shop_loop_item_title', 'woocommerce_show_product_loop_sale_flash', 10);

remove_action('woocommerce_before_shop_loop_item_title', 'woocommerce_template_loop_product_thumbnail', 10);


add_action('woocommerce_before_shop_loop_item_title', 'csm_template_loop_product_thumbnail', 10);

function csm_template_loop_product_thumbnail() {
    global $post,$product;
    echo do_shortcode('[yith_wcwl_add_to_wishlist]');
    ?>
    <a href="#" class="yith-wcqv-button" data-product_id="<?php echo get_the_ID();?>"><span class="view"></span></a>
    <a href="<?php echo get_permalink($post->ID); ?>"> 
    <?php
		$product = wc_get_product($product->id);
        // Get children product variation IDs in an array
        $children_ids = $product->get_children();
        // Get the first ID value
        $children_id = reset($children_ids); 
        $product = wc_get_product( $children_id );
    
        
        $thumbnail_id = get_woocommerce_term_meta($product->id, 'thumbnail_id', true);
        if(get_post_meta($thumbnail_id, '_wp_attachment_image_alt', TRUE))
            $alt = get_post_meta($thumbnail_id, '_wp_attachment_image_alt', TRUE);
        else
            $alt = get_the_title();

	 if($product->get_sale_price()){ ?>
        <span class="tags"> Sale </span>
      <?php }?>
        <div class="lazy-image">
             <i class="fa fa-spinner shop_page_loader" style="display:none; font-size:25px;color: rgba(0,0,0,0); position:absolute; top:50%; left:50%; -moz-transform:translate(-50%,-50%);-webkit-transform:translate(-50%,-50%);-ms-transform:translate(-50%,-50%);-o-transform:translate(-50%,-50%);transform:translate(-50%,-50%); z-index:9"></i>
            <?php if (has_post_thumbnail()) { ?>
                <?php the_post_thumbnail('gwg-category-listing', array('class' => 'lazyFade', 'alt' =>$alt )); ?>
            <?php } else { ?>
                <img height="1" width="1" alt="<?php echo $alt;?>" class="lazyFade" src="<?php bloginfo('template_directory'); ?>/images/no-image-found.jpg" data-src="<?php bloginfo('template_directory'); ?>/images/loader.png">
            <?php } ?>
        </div>
    </a>
    <?php
}

remove_action('woocommerce_shop_loop_item_title', 'woocommerce_template_loop_product_title', 10);


remove_action('woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_price', 10);

add_filter('woocommerce_after_shop_loop_item_title', 'csm_template_loop_product_price');

function csm_template_loop_product_price() {
    global $product;
    ?>
    <div class="description" >
        <h3><a href="<?php echo get_permalink($product->ID); ?>">
                <?php the_title(); ?>
            </a></h3>
        <?php
        if (get_post_meta($product->id, '_bv_type', true)) {
        global $wpdb;
        $sql = "SELECT range_value FROM ".$wpdb->prefix."markup_range_type". " where `print_type`='Print' AND `garment_type`='coloured' AND `range_type`='markup_first' AND `number_of_rows`=1";   
        $fst_range_arr = $wpdb->get_results($sql, ARRAY_A);       
        $markup_price_12=$fst_range_arr[0]['range_value'];        
        $sql = "SELECT range_value FROM ".$wpdb->prefix."markup_range_type". " where `print_type`='Print' AND `garment_type`='coloured' AND `range_type`='markup_first' AND `number_of_rows`=4";   
        $fourth_range_arr = $wpdb->get_results($sql, ARRAY_A);
        $markup_price_144=$fourth_range_arr[0]['range_value'];
        
       
        $product = wc_get_product($product->id);
        
        // Get children product variation IDs in an array
        $price = $product->get_variation_regular_price('min');
        //if($product->get_sale_price())
         //   $price = $product->get_sale_price();
        //else
        //    $price = $product->get_regular_price();
       
        $srprice_12 = round(($price*12*$markup_price_12)/12,2);
        $srprice_144 = round(($price*144*$markup_price_144)/144,2);
        echo '<p class="price asd"><small>12 - '.$srprice_12.' CAD</small><small>144 - '.$srprice_144.' CAD</small></p>';
        ?>
         <div class="color-wrap">
                <div class="tawcvs-swatches" data-attribute_name="attribute_pa_color">
                     <?php
                     $values = wc_get_product_terms($product->id, 'pa_color', array('fields' => 'all'));
                   
                     foreach ($values as $val) {
                         $term = get_term_by('slug', $val->slug, 'pa_color');
                         $color_code = get_term_meta($term->term_id, 'color', true);
                         ?>
                         <span  product-id="<?php echo get_the_ID(); ?>" class="swatch swatch-color swatch-<?php echo $val->slug; ?>" style="background-color:<?php echo $color_code; ?>" title="<?php echo $val->name; ?>" data-value="<?php echo $val->slug; ?>"><?php echo $val->name; ?></span> 
                     <?php } ?>
                </div>
        </div>
        <?php }?>
    </div>
    <?php
}

remove_action('woocommerce_after_shop_loop', 'woocommerce_pagination', 10);
remove_action('woocommerce_after_shop_loop_item', 'woocommerce_template_loop_add_to_cart', 10);


remove_action('woocommerce_before_single_product_summary', 'woocommerce_show_product_sale_flash', 10);

remove_action('woocommerce_before_single_product_summary', 'woocommerce_show_product_images', 20);

add_action('woocommerce_before_single_product_summary', 'gwg_show_product_images', 20);

function gwg_show_product_images() {
    echo do_shortcode('[yith_wcwl_add_to_wishlist]');
    global $post, $product, $woocommerce;
    $attachment_ids = $product->get_gallery_attachment_ids();
    
		$product = wc_get_product($product->id);
        // Get children product variation IDs in an array
        $children_ids = $product->get_children();
        // Get the first ID value
        $children_id = reset($children_ids); 
        $product = wc_get_product( $children_id );
	
	 if($product->get_sale_price()){ ?>
        <span class="tags"> Sale </span>
      <?php } ?>
	  <div class="image-box">
          <div id="thumb-slide" class="flexslider product-banner">
            <ul class="slides">
              <li><img class="xzoom lazyFade" id="xzoom-magnific" src="https://www.greatwestgraphics.com/wp-content/uploads/2019/12/SWX-2_4_GRAPHITE_BLACK_b9277a37-6d4f-4eea-80c1-b071486417a3_800x1-537x600.jpg" xoriginal="https://www.greatwestgraphics.com/wp-content/uploads/2019/12/SWX-2_4_GRAPHITE_BLACK_b9277a37-6d4f-4eea-80c1-b071486417a3_800x1.jpg"></li>
              <li><img class="xzoom lazyFade" id="xzoom-magnific" src="https://www.greatwestgraphics.com/wp-content/uploads/2019/12/SWX-2_4_GRAPHITE_BLACK_b9277a37-6d4f-4eea-80c1-b071486417a3_800x1-537x600.jpg" xoriginal="https://www.greatwestgraphics.com/wp-content/uploads/2019/12/SWX-2_4_GRAPHITE_BLACK_b9277a37-6d4f-4eea-80c1-b071486417a3_800x1.jpg"></li>
              <li><img class="xzoom lazyFade" id="xzoom-magnific" src="https://www.greatwestgraphics.com/wp-content/uploads/2019/12/SWX-2_4_GRAPHITE_BLACK_b9277a37-6d4f-4eea-80c1-b071486417a3_800x1-537x600.jpg" xoriginal="https://www.greatwestgraphics.com/wp-content/uploads/2019/12/SWX-2_4_GRAPHITE_BLACK_b9277a37-6d4f-4eea-80c1-b071486417a3_800x1.jpg"></li>
              <li><img class="xzoom lazyFade" id="xzoom-magnific" src="https://www.greatwestgraphics.com/wp-content/uploads/2019/12/SWX-2_4_GRAPHITE_BLACK_b9277a37-6d4f-4eea-80c1-b071486417a3_800x1-537x600.jpg" xoriginal="https://www.greatwestgraphics.com/wp-content/uploads/2019/12/SWX-2_4_GRAPHITE_BLACK_b9277a37-6d4f-4eea-80c1-b071486417a3_800x1.jpg"></li>
              <li><img class="xzoom lazyFade" id="xzoom-magnific" src="https://www.greatwestgraphics.com/wp-content/uploads/2019/12/SWX-2_4_GRAPHITE_BLACK_b9277a37-6d4f-4eea-80c1-b071486417a3_800x1-537x600.jpg" xoriginal="https://www.greatwestgraphics.com/wp-content/uploads/2019/12/SWX-2_4_GRAPHITE_BLACK_b9277a37-6d4f-4eea-80c1-b071486417a3_800x1.jpg"></li>
              <li><img class="xzoom lazyFade" id="xzoom-magnific" src="https://www.greatwestgraphics.com/wp-content/uploads/2019/12/SWX-2_4_GRAPHITE_BLACK_b9277a37-6d4f-4eea-80c1-b071486417a3_800x1-537x600.jpg" xoriginal="https://www.greatwestgraphics.com/wp-content/uploads/2019/12/SWX-2_4_GRAPHITE_BLACK_b9277a37-6d4f-4eea-80c1-b071486417a3_800x1.jpg"></li>
            </ul>
          </div>
          <div id="thumb-slide-small" class="flexslider product-banner">
            <ul class="slides">
              <li><img src="https://www.greatwestgraphics.com/wp-content/uploads/2019/12/SWX-2_4_GRAPHITE_BLACK_b9277a37-6d4f-4eea-80c1-b071486417a3_800x1-537x600.jpg"></li>
              <li><img src="https://www.greatwestgraphics.com/wp-content/uploads/2019/12/SWX-2_4_GRAPHITE_BLACK_b9277a37-6d4f-4eea-80c1-b071486417a3_800x1-537x600.jpg"></li>
              <li><img src="https://www.greatwestgraphics.com/wp-content/uploads/2019/12/SWX-2_4_GRAPHITE_BLACK_b9277a37-6d4f-4eea-80c1-b071486417a3_800x1-537x600.jpg"></li>
              <li><img src="https://www.greatwestgraphics.com/wp-content/uploads/2019/12/SWX-2_4_GRAPHITE_BLACK_b9277a37-6d4f-4eea-80c1-b071486417a3_800x1-537x600.jpg"></li>
              <li><img src="https://www.greatwestgraphics.com/wp-content/uploads/2019/12/SWX-2_4_GRAPHITE_BLACK_b9277a37-6d4f-4eea-80c1-b071486417a3_800x1-537x600.jpg"></li>
              <li><img src="https://www.greatwestgraphics.com/wp-content/uploads/2019/12/SWX-2_4_GRAPHITE_BLACK_b9277a37-6d4f-4eea-80c1-b071486417a3_800x1-537x600.jpg"></li>
            </ul>
          </div>
        </div>
	  
  <div class="lazy-image zoom-gallery">
      <i class="fa fa-spinner shop_page_loader" style="display:none; font-size:25px;color: rgba(0,0,0,0); position:absolute; top:50%; left:50%; -moz-transform:translate(-50%,-50%);-webkit-transform:translate(-50%,-50%);-ms-transform:translate(-50%,-50%);-o-transform:translate(-50%,-50%);transform:translate(-50%,-50%); z-index:9"></i>
    <?php if (has_post_thumbnail()) { ?>
        <?php
        $large_image_url = wp_get_attachment_image_src(get_post_thumbnail_id(), 'full');

        $productDetails = wp_get_attachment_image_src(get_post_thumbnail_id(), 'gwg-product-details');
        ?>
   <a href="<?php echo $large_image_url[0]; ?>">     
 <img class="xzoom lazyFade" id="xzoom-magnific" src="<?php echo $productDetails[0]; ?>" xoriginal="<?php echo $large_image_url[0]; ?>" /> 
   </a>
    <?php } else { ?>
      <img data-src="<?php bloginfo('template_directory'); ?>/images/no-image-found.jpg" src="<?php bloginfo('template_directory') ?>/images/loader.png" class="lazy"> 

   <?php } ?>
    
</div>
  <div class="gallery_swatch">  
      <div class="color-wrap">
              <div class="tawcvs-swatches" data-attribute_name="attribute_pa_color">
                  <?php
                  $values = wc_get_product_terms(get_the_ID(), 'pa_color', array('fields' => 'all'));
                  foreach ($values as $val) {
                      $term = get_term_by('slug', $val->slug, 'pa_color');
                      $color_code = get_term_meta($term->term_id, 'color', true);
                      ?>
                      <span  product-id="<?php echo get_the_ID(); ?>" class="swatch swatch-color swatch-<?php echo $val->slug; ?>" style="background-color:<?php echo $color_code; ?>" title="<?php echo $val->name; ?>" data-value="<?php echo $val->slug; ?>"><?php echo $val->name; ?></span> 
                  <?php } ?>
              </div>
          </div>
    </div>
    
    
    <?php
}

remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_title', 5);

add_action('woocommerce_single_product_summary', 'gwg_show_prodduct_title_and_sku', 5);

function gwg_show_prodduct_title_and_sku() {
    global $product;
    ?>
    <div class="description">
        <h1>
            <?php
            the_title();
            if ($product->get_sku()) {
                ?>
                <span class="Itemcode">Item code: <?php echo $product->get_sku(); ?></span>
            <?php } ?>
        </h1>
        <div class="overview"> <?php echo get_the_content(); ?>
            
        </div>
        <?php 

        $term_list = wp_get_post_terms(get_the_ID(), 'product_cat', array('fields' => 'ids'));
       
        if (!in_array(78, $term_list) || !in_array(167, $term_list) || !in_array(1051, $term_list) || !in_array(1053, $term_list) || !in_array(1063, $term_list) || !in_array(1064, $term_list)) {
         if (CFS()->get('pdf_media_file')) { ?>           
                <p class="specification_pdf"><a href="<?php echo CFS()->get('pdf_media_file'); ?>" target="_blank" class="btn pdf-btn">Product Specifications</a></p>                
            <?php } }
			
			 if (!(in_array(1045, $term_list) || in_array(1051, $term_list) || in_array(1053, $term_list) || in_array(1063, $term_list) || in_array(1064, $term_list))) { ?>
       			<p class="check_product_price">Notes: Select Decoration, location and sizes to get a price.<br>We need minimum 12 Nos. of any product  for a single logo printing.</p>				
            <?php } ?>
    </div>    
    <?php
}

remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_rating', 10);

remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_price', 10);


add_action('woocommerce_single_product_summary', 'fr_show_prodduct_price', 10);

function fr_show_prodduct_price() {
    global $product;
    $WOOCS;
    ?>

    <?php
    global $woocommerce, $wc_bulk_variations, $post;
    if (get_post_meta($post->ID, '_bv_type', true)) {
        remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_add_to_cart', 30);

        $matrix_data = woocommerce_bulk_variations_create_matrix($post->ID);




        $matrix = $matrix_data['matrix'];
        $matrix_columns = $matrix_data['matrix_columns'];
        $matrix_rows = $matrix_data['matrix_rows'];
        $row_attribute = $matrix_data['row_attribute'];
        $column_attribute = $matrix_data['column_attribute'];

        //Set up some locals

        $row_index = 0;
        $column_index = 0;
        $cell_index = 0;
        $row_index_init = 0;
        $info_boxes = array();
        ?>
        <?php
        do_action('woocommerce_bv_before_add_to_cart_form');

        if (count($matrix_data['matrix'])) {
            ?>
           
            <div class="group_products">
                
                <form id="wholesale_form" action="" class="bulk_variations_form cart matrix" method="post" enctype='multipart/form-data'>
                    
                      
                    
                    <div class="box-row-wrap">
                        <div class="box-row">
                          <?php
					
							$term_list = wp_get_post_terms(get_the_ID(), 'product_cat', array('fields' => 'ids'));       
        					if (in_array(1045, $term_list) || in_array(1051, $term_list) || in_array(1053, $term_list) || in_array(1063, $term_list) || in_array(1064, $term_list)) {
                    	 	global $wpdb;
							$sql = "SELECT range_value FROM ".$wpdb->prefix."markup_range_type". " where `print_type`='Print' AND `garment_type`='coloured' AND `range_type`='markup_first' AND `number_of_rows`=1";   
							$fst_range_arr = $wpdb->get_results($sql, ARRAY_A);       
							$markup_price_12=$fst_range_arr[0]['range_value'];        
							$sql = "SELECT range_value FROM ".$wpdb->prefix."markup_range_type". " where `print_type`='Print' AND `garment_type`='coloured' AND `range_type`='markup_first' AND `number_of_rows`=4";   
							$fourth_range_arr = $wpdb->get_results($sql, ARRAY_A);
							$markup_price_144=$fourth_range_arr[0]['range_value'];
							
						   
							$product = wc_get_product($product->id);
							
							// Get children product variation IDs in an array
							$price = $product->get_variation_regular_price('min');
							//if($product->get_sale_price())
							 //   $price = $product->get_sale_price();
							//else
							//    $price = $product->get_regular_price();
						   
							$srprice_12 = round(($price*12*$markup_price_12)/12,2);
							$srprice_144 = round(($price*144*$markup_price_144)/144,2); ?>							
                            <table class="has-data-title simple-table" id="tblCustomers" cellpadding="0" cellspacing="0" border="1">
                                <thead class="has-data-hide">
                                    <tr>
                                        <th>Quantity</th>
                                        <th>12</th>
                                        <th>144</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="mltrow"> 
                                        <td data-title="Quantity">Your Price (each):</td>
                                        <td data-title="12"><?php echo $srprice_12;?></td>
                                        <td data-title="144"><?php echo $srprice_144;?></td>
                                     </tr>  
                                 </tbody>
                            </table> 
                    <?php } else { ?>         
                            <table class="has-data-title" id="tblCustomers" cellpadding="0" cellspacing="0" border="1">
                                <thead class="has-data-hide">
                                    <tr>
                                        <th>Decoration type</th>
                                        <th>Location</th>
                                        <th># of colours</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    <tr class="mltrow">                                       
                                             <td data-title="Decoration type"><input type="hidden" name="add_col_val_0"  id="add_col_val_0">
                                                <select name="print_type" id="print_type_0" class="print_type" onchange="myDecoration(this.value,0)">
                                                    <option value="">Choose Decoration</option>
                                                    <?php
                                                    $term_list = wp_get_post_terms($post->ID, 'product_cat', array('fields' => 'ids')); ?>
                                                    <?php if (in_array(165, $term_list) || in_array(78, $term_list)) { ?>   
                                                    <option value="Print">Print</option> 
                                                    <option value="Embroidery">Embroidery</option> 
                                                    <?php } else if (in_array(167, $term_list)) { ?> 
                                                     <option value="Embroidery">Embroidery</option> 
                                                    <?php } else {?>
                                                    <option value="Print">Print</option> 
                                                    <option value="Embroidery">Embroidery</option> 
                                                    <option value="Name">Name</option> 
                                                    <option value="Number">Number</option> 
                                                    <?php }?>                                                     
                                                </select></td>
                                                <td data-title="Location"><table>
                                                    <tr>
                                                      
                                                      <td><select name="location_type" id="location_type_0">
                                                            <option value="">Choose Location</option>
                                                             <?php
                                                            
															global $wpdb;                                         
															$cat = get_the_terms($post->ID, 'product_cat' );
															foreach ($cat as $categoria) {
															if($categoria->parent == 0){
															   $top_level_cat=$categoria->term_id;
															}
															}
															
                                                            $sql = "SELECT `location_type` FROM `gwg_cat_location_type` where `category_type`='$top_level_cat'";
                                                            $number_of_row_arr = $wpdb->get_results($sql, ARRAY_A);
                                                            if(count($number_of_row_arr)){
															foreach($number_of_row_arr as $val) { ?>
                                                                  <option value="<?php echo $val['location_type']; ?>"><?php echo $val['location_type']; ?></option>           
                                                            <?php } ?> 
															
                                                            <?php } else if(in_array(167, $term_list)){?> 
                                                            <option value="left_chest">Left chest</option>
                                                            <option value="right_chest">Right chest</option>                                                
                                                            <option value="full_front">Full front</option>
                                                            <option value="full_back">Full back</option>                                                   
                                                            <?php } else {?>
                                                            <option value="left_chest">Left chest</option>
                                                            <option value="right_chest">Right chest</option>
                                                            <option value="nape">Nape</option>
                                                            <option value="full_front">Full front</option>
                                                            <option value="full_back">Full back</option>
                                                            <option value="lsleeve">Lsleeve</option>
                                                            <option value="rsleeve">RSleeve</option>
                                                            <?php }?>                                                           
                                                        </select></td>                                                    
                                                    <td class="loc_width_height_0"  style="display:none"><input type="number" placeholder="width"  pattern="^\d+(?:\.\d{1,2})?$"  name="width_col_val_0"   id="width_col_val_0"/></td><td class="loc_width_height_0"  style="display:none"><input type="number" placeholder="height"  pattern="^\d+(?:\.\d{1,2})?$"   name="height_col_val_0"  id="height_col_val_0"/></td></tr></table>



                                                </td>
                                            <td data-title="# of colours"><?php
                                                global $wpdb;
                                                $colour_garments_price = $wpdb->prefix . 'colour_garments_price';
                                                $number_of_colour = "SELECT DISTINCT number_of_colour FROM $colour_garments_price where `print_type`='print' AND `location_type`='left_right'";
                                                $number_of_colour_arr = $wpdb->get_results($number_of_colour, ARRAY_A);

                                                $n_o_c_s = $number_of_colour_arr[0]['number_of_colour'];
                                                                ?>
                                                                    <select name="number_of_colour" id="number_of_colour_0" onchange="myFunction()">
                                                                        <option value="">Choose Colour</option>
                                    <?php for ($colour = 1; $colour <= 8; $colour++) { ?>
                                                                            <option value="<?php echo $colour; ?>"><?php echo $colour; ?> Colour</option>
                                                                        <?php } ?>
                                                </select>
                                            </td>
                                         
                                        <td><input type="button" onclick="Remove(this);" class="btn" value="Remove"></td></tr>

                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td class="td-hide">&nbsp;</td>
                                        <td class="td-hide">&nbsp;</td>
                                        <td class="td-hide">&nbsp; </td>
                                        <td><input type="button" onclick="AddRow()" class="btn" value="Add" /></td>
                                    </tr>
                                </tfoot>
                            </table>
                             <div class="box upload-artwork">
                                <input type="file" name="upload_your_network[]" class="filestyle" multiple>
                            </div>
                            <?php }?>
                            <input type="hidden" name="print_type_multiple" id="print_type_multiple" value="0" />
                            <input type="hidden" name="location_type_multiple" id="location_type_multiple" value="0" />
                            <input type="hidden" name="number_of_colour_multiple" id="number_of_colour_multiple" value="0" />
                            <input type="hidden" name="mlt_dlc_val" id="mlt_dlc_val" value="0" />

                            <input type="hidden" name="number_of_colour_price" id="number_of_colour_price" value="0" />
                            <input type="hidden" name="markup_price_fixed" id="markup_price_fixed" value="0" />
                           
                            <p>(Required file type png, jpg, pdf, doc, docx and maximum size 50MB)<br/><strong>Note:</strong> For multiple artwork please select all files together to upload.</p>
                        </div>
                    </div>
					

                    <div class="clearfix"></div>
                    <img class="loader_img" src="<?php echo get_bloginfo("template_directory"); ?>/images/preloader.gif" style="display:none;width:10%" /> 
                    <div class="overflowMain">
                        <p class="color_size_msg" id="check_product_price">Enter the quantity of each color/ size to calculate the price of plain and printed items</p>
                        <div class="table-head-wrap">
                        <div class="table-head-fix">
                        <table id="matrix_form_table">
                            <thead>
                                <tr>
                                    <th></th>
            <?php foreach ($matrix_columns as $column) : ?>
                                        <th><?php echo woocommerce_bulk_variations_get_title($column_attribute, $column); ?></th>
                                    <?php endforeach; ?>
                                    <?php if ($wc_bulk_variations->get_setting('use_quantity_selectors', false)) : ?>
                                        <th></th>
                                    <?php endif; ?>
                                    <th>Plain Product Price</th>
                                    <th>Printed Product Price</th>
                                </tr>
                            </thead>
                            <tbody>
            <?php foreach ($matrix as $row => $columns) : ?>
                                    <?php $column_index = 0; ?>
                                    <tr class="trss <?php echo $row_index % 2 == 0 ? '' : 'alt'; ?>" data-index="<?php echo $row_index; ?>">
                                        <td class="row-label" style="vertical-align:top"><span style="display: block;">
                <?php
                $term = get_term_by('slug', $matrix_rows[$row_index], 'pa_color');
                $color_code = get_term_meta($term->term_id, 'color', true);
                echo woocommerce_bulk_variations_get_title($row_attribute, $matrix_rows[$row_index]);
                ?>
                                            </span>
                                            <div class="tawcvs-swatches" data-attribute_name="attribute_pa_color"><span class="swatch swatch-color swatch-<?php echo $matrix_rows[$row_index]; ?>" style="background-color:<?php echo $color_code; ?>" title="<?php echo woocommerce_bulk_variations_get_title($row_attribute, $matrix_rows[$row_index]); ?>" data-value="<?php echo $matrix_rows[$row_index]; ?>"><?php echo woocommerce_bulk_variations_get_title($row_attribute, $matrix_rows[$row_index]); ?></span></div></td>
                <?php 
                
                foreach ($columns as $key => $field_data): ?>
                                            <?php $column_index ++; ?>
                                        <td data-title="<?php echo $field_data['attributes']['attribute_pa_size'];?>"><?php if ($field_data) : ?>
                                                <?php
                                                $variation = new WC_Product_Variation($field_data['variation_id']);
                                                $managing_stock = WC_Bulk_Variations_Compatibility::is_wc_version_gte_2_7() ? $variation->get_manage_stock() : $variation->manage_stock;
                                                $vmsg = $variation->get_stock_quantity() ? sprintf(__('Only %s available', 'woocommerce-bulk-variations'), $variation->get_stock_quantity()) : sprintf(__('Currently unavailable', 'woocommerce-bulk-variations'));
                                                ?>
                                                    <input
                                                        data-manage-stock="<?php echo $managing_stock; ?>"
                                                        data-purchasable="<?php echo $variation->is_purchasable() ? '1' : '0'; ?>"
                                                        data-instock="<?php echo $variation->is_in_stock() ? '1' : '0'; ?>"
                                                        data-backorders="<?php echo $variation->backorders_allowed() ? '1' : '0'; ?>"
                                                        data-max="<?php echo $variation->get_stock_quantity(); ?>"
                                                        data-price="<?php echo $variation->get_price(); ?>"
                                                        data-vmsg="<?php echo $vmsg; ?>"                                               
                                                        id="qty_input_<?php echo $cell_index; ?>"
                                                        data-column="<?php echo $column_index; ?>"
                                                        class="number qty_input row_<?php echo $row_index; ?>"
                                                        type="text"

                        <?php
                        $image = '';
                        $image = wp_get_attachment_url(get_post_thumbnail_id($field_data['variation_id'], 'full'));

                        if ($image) {
                            ?>
                                                            data-src="<?php echo $image; ?>"
                                                        <?php } ?>

                                                        name="order_info[<?php echo $cell_index; ?>][quantity]"
                                                        />
                                                    <!--    
                        <?php if ($wc_bulk_variations->get_setting('show_prices_in_grid', true)) : ?>
                                                            <p><?php echo $field_data['price_html']; ?></p>
                                                    <?php endif; ?>
                                                    -->       
                                                    <?php
                                                    $info_boxes['qty_input_' . $cell_index . '_info'] = array($row_attribute => $row,
                                                        $column_attribute => $key,
                                                        'variation_data' => $field_data,
                                                        'variation' => $variation
                                                    );
                                                    ?>
                                                    <input type="hidden" name="order_info[<?php echo $cell_index; ?>][variation_id]" value="<?php echo $field_data['variation_id']; ?>"/>
                                                    <input type="hidden" name="order_info[<?php echo $cell_index; ?>][variation_data][attribute_<?php echo $column_attribute; ?>]" value="<?php echo $key; ?>"/>
                                                    <input type="hidden" name="order_info[<?php echo $cell_index; ?>][variation_data][attribute_<?php echo $row_attribute; ?>]" value="<?php echo $row; ?>"/>
                    <?php else : ?>
                                                <?php endif; ?></td>
                                                <?php
                                                $cell_index ++;
                                                $column_index ++;
                                                ?>
                                        <?php endforeach; ?>
                                        <?php if ($wc_bulk_variations->get_setting('use_quantity_selectors', false)) : ?>
                                            <?php $column_index ++; ?>
                                            <td width="32px"><div class="quantity buttons_added">
                                                    <input type="hidden" name="order_info[<?php echo $cell_index; ?>][quantity]" value="1"/>
                                                    <input type="button" value="-" class="minus" rel="<?php echo $row_index; ?>">
                                                    <input type="button" value="+" class="plus" rel="<?php echo $row_index; ?>">
                                                </div></td>
                <?php endif; ?>
                                        <td data-title="Plain Product Price"><span class="price calc_prices" id="total_price_<?php echo $row_index; ?>"></span></td>
                                        <td data-title="Printed Product Price"><span class="price calc_printing_prices" id="total_printing_price_<?php echo $row_index; ?>"></span></td>
                                    </tr>
                <?php
                $row_index ++;
                $row_index_init = $cell_index;
                ?>
                                <?php endforeach; ?>

                            </tbody>
                        </table>
                        </div>
                        </div>
                            <?php do_action('woocommerce_bv_before_add_to_cart_button'); ?>
                        <div class="price BG-P">Total Plain Product Price: <span id="total_col_price_val"></span>
                            <input type="hidden" id="total_col_price_fixed_val" name="total_col_price_fixed_val"/>
                            <input type="hidden" id="total_col_price_qty" name="total_col_price_qty"/>
                        </div>
                        <div class="price BG-P">Total Printed Product Price: <span id="total_col_printing_price_val"></span><input type="hidden" name="print_price_hidden_val" id="print_price_hidden_val"/></div>
                    </div>
                    <img class="loader_img" src="<?php echo get_bloginfo("template_directory"); ?>/images/preloader.gif" style="display:none;width:10%" /> 
                    <div class="matrix-add-to-cart-wrap" style="display:none;">
                        <button type="submit" class="single_add_to_cart_button button alt"><?php echo apply_filters('single_add_to_cart_text', __('Add to cart', 'woocommerce'), 'variable'); ?></button>
                    </div>
                    <?php do_action('woocommerce_bv_after_add_to_cart_button'); ?>
                    <div>
                        <input type="hidden" name="add-variations-to-cart" value="true"/>
                        <input type="hidden" name="product_id" value="<?php echo esc_attr($post->ID); ?>"/>
                    </div>
                </form>
                <div id="matrix_form_info_holder" style="display:none;">
                    <?php foreach ($info_boxes as $key => $field_data) : ?>
                        <?php $variation = $field_data['variation']; ?>
                        <div id="<?php echo $key; ?>" class="qty_input_info">
                            <div class="images"> <?php echo $variation->get_image(); ?> </div>
                            <div class="summary">
                                <p itemprop="name" class="product_title entry-title"><?php echo $variation->get_title(); ?></p>
                                <?php echo $variation->get_price_html(); ?>
                                <ul>
                                    <li><?php echo WC_Bulk_Variations_Compatibility::wc_attribute_label($row_attribute); ?>: <?php echo woocommerce_bulk_variations_get_title($row_attribute, $field_data[$row_attribute]); ?></li>
                                    <li><?php echo WC_Bulk_Variations_Compatibility::wc_attribute_label($column_attribute); ?>: <?php echo woocommerce_bulk_variations_get_title($column_attribute, $field_data[$column_attribute]); ?></li>
                                    <?php if ($variation->get_sku()) : ?>
                                        <li><?php echo $field_data['variation_data']['sku']; ?></li>
                                    <?php endif; ?>
                                </ul>
                                <?php echo $field_data['variation_data']['availability_html'] ? $field_data['variation_data']['availability_html'] : '<p class="stock">&nbsp;</p>'; ?> </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php
        }

        do_action('woocommerce_bv_after_add_to_cart_form');
    }
    ?>
    <?php
}

remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_meta', 40);


remove_action('woocommerce_after_single_product_summary', 'woocommerce_output_product_data_tabs', 10);
remove_action('woocommerce_after_single_product_summary', 'woocommerce_upsell_display', 15);

/**
 * 
 * Display custom field on the front end
 */
function cfwc_save_custom_field($post_id) {
    $product = wc_get_product($post_id);
    $print_type = isset($_POST['print_type']) ? $_POST['print_type'] : '';
    if ($print_type)
        $product->update_meta_data('print_type', sanitize_text_field($print_type));


    $location_type = isset($_POST['location_type']) ? $_POST['location_type'] : '';
    if ($location_type)
        $product->update_meta_data('location_type', sanitize_text_field($location_type));


    $location_type_text = isset($_POST['location_type_text']) ? $_POST['location_type_text'] : '';
    if ($location_type_text)
        $product->update_meta_data('location_type_text', sanitize_text_field($location_type_text));



    $number_of_colour = isset($_POST['number_of_colour']) ? $_POST['number_of_colour'] : '';
    if ($number_of_colour)
        $product->update_meta_data('number_of_colour', sanitize_text_field($number_of_colour));
        
        
        
    $markup_price_fixed = isset($_POST['markup_price_fixed']) ? $_POST['markup_price_fixed'] : '';
    if ($markup_price_fixed)
        $product->update_meta_data('markup_price_fixed', sanitize_text_field($markup_price_fixed));
	
	
	
	$number_of_colour_price = isset($_POST['number_of_colour_price']) ? $_POST['number_of_colour_price'] : '';
    if ($number_of_colour_price)
        $product->update_meta_data('number_of_colour_price', sanitize_text_field($number_of_colour_price));	    


    $print_price_hidden_val = isset($_POST['print_price_hidden_val']) ? $_POST['print_price_hidden_val'] : '';
    if ($print_price_hidden_val > 0)
        $product->update_meta_data('print_price_hidden_val', $print_price_hidden_val);


    $total_col_price_fixed_val = isset($_POST['total_col_price_fixed_val']) ? $_POST['total_col_price_fixed_val'] : '';
    if ($total_col_price_fixed_val > 0)
        $product->update_meta_data('total_col_price_fixed_val', $total_col_price_fixed_val);

    $total_col_price_qty = isset($_POST['total_col_price_qty']) ? $_POST['total_col_price_qty'] : '';
    if ($total_col_price_qty > 0)
        $product->update_meta_data('total_col_price_qty', $total_col_price_qty);


    $product->save();
}

add_action('woocommerce_process_product_meta', 'cfwc_save_custom_field');

function cfwc_add_custom_field_item_data($cart_item_data, $product_id, $variation_id, $quantity) {




// muplitple uploads file  start				
    $a = wp_upload_dir();
    if (count($_FILES["upload_your_network"]['name'])) {
        foreach ($_FILES["upload_your_network"]['name'] as $key => $index) {
            $path = $a['basedir'] . "/artwork/";
            if (basename($_FILES["upload_your_network"]['name'][$key])) {
                $filen = $_FILES["upload_your_network"]['name'][$key]; //file name
                $path = $path . $product_id . '_' . $filen; //generate the destination path
                move_uploaded_file($_FILES["upload_your_network"]['tmp_name'][$key], $path);
                $url = get_bloginfo('url') . "/wp-content/uploads/artwork/" . $product_id . '_' . basename($_FILES['upload_your_network']['name'][$key]);

                chmod("{$path}", 0755);

                update_post_meta($product_id, 'upload_your_network', $url);
                $upload_your_network .= $url . ',';
            }
        }
        $cart_item_data['upload_your_network'] = $upload_your_network;
    }

// muplitple uploads file  end
    // Add the item data
    if ($_POST['markup_price_fixed'])
        $cart_item_data['markup_price_fixed'] = $_POST['markup_price_fixed'];
    if ($_POST['number_of_colour_price'])
        $cart_item_data['number_of_colour_price'] = $_POST['number_of_colour_price'];
    if ($_POST['mlt_dlc_val'])
        $cart_item_data['mlt_dlc_val'] = $_POST['mlt_dlc_val'];
    if ($_POST['print_price_hidden_val'])
        $cart_item_data['print_price_hidden_val'] = $_POST['print_price_hidden_val'];
    if ($_POST['total_col_price_fixed_val'] > 0)
        $cart_item_data['total_col_price_fixed_val'] = $_POST['total_col_price_fixed_val'];
    if ($_POST['total_col_price_qty'] > 0)
        $cart_item_data['total_col_price_qty'] = $_POST['total_col_price_qty'];


    return $cart_item_data;
}

add_filter('woocommerce_add_cart_item_data', 'cfwc_add_custom_field_item_data', 10, 4);

/**
 * Display the custom field value in the cart
 * @since 1.0.0
 */
function cfwc_cart_item_name($name, $cart_item, $cart_item_key) {

    $location_arr = array();
    if (isset($cart_item['mlt_dlc_val'])) {
        $mlt_dlc_val_arr = explode('|', $cart_item['mlt_dlc_val']);
        if (count($mlt_dlc_val_arr)) {

            foreach ($mlt_dlc_val_arr as $mlt_type) {

                $mlt_type = rtrim($mlt_type, ",");
                $mlt_type_arr = explode(',', $mlt_type);
                if ($mlt_type_arr[0]) {
                    $print_type .= $mlt_type_arr[0] . ',';
                }

                if ($mlt_type_arr[0]=='Print') {
                    $loc_type_arr = explode('_', $mlt_type_arr[1]);
                    $loc_name = ucwords($loc_type_arr[0]) . ' ' . $loc_type_arr[1];
                    $location_type .= $loc_name . ',';
                } else if($mlt_type_arr[0]=='Embroidery' || $mlt_type_arr[0]=='Name' || $mlt_type_arr[0]=='Number'){
                    $loc_type_arr = explode('_', $mlt_type_arr[2]);
                    $loc_name = ucwords($loc_type_arr[0]) . ' ' . $loc_type_arr[1];
                    $location_type .= $loc_name . 'Inches square,';
                    
                }


                if ($mlt_type_arr[2] && $mlt_type_arr[0]=='Print') {
                    $colour_val = trim(preg_replace('/\s+/', ' ', $mlt_type_arr[2]));
                    $ttl_clt_val = $ttl_clt_val + $colour_val;
                    $colour_type .= 'Colour ' . $colour_val . ',';
                }
            }



            if ($print_type) {
                $print_type = rtrim($print_type, ",");
                $name .= sprintf(
                        '<p>Print Type: %s</p>', esc_html($print_type)
                );
            }


            if ($location_type) {
                $location_type = rtrim($location_type, ",");
                $name .= sprintf(
                        '<p>Location Type: %s</p>', esc_html($location_type)
                );
            }

            if ($colour_type) {
                $colour_type = rtrim($colour_type, ",");
                $name .= sprintf(
                        '<p>Colour: %s</p>', esc_html($colour_type)
                );
            }
        }
    }

    if ($cart_item['upload_your_network']) {
        $upload_your_network_arr = explode(',', rtrim($cart_item['upload_your_network'], ","));
        $inil = 1;
        foreach ($upload_your_network_arr as $val)
            $url_file .= '<a target="_blank" href="' . $val . '">Download ' . $inil++ . '</a>,';

        $url_file = rtrim($url_file, ",");
        $name .= sprintf(
                '<p>Uploaded Your Artwork: %s</p>', $url_file);
    }

    return $name;
}

add_filter('woocommerce_cart_item_name', 'cfwc_cart_item_name', 10, 3);

/**
 * Add custom field to order object
 */
function cfwc_add_custom_data_to_order($item, $cart_item_key, $values, $order) {
    foreach ($item as $cart_item_key => $values) {
        if (isset($values['print_type'])) {
            $item->add_meta_data(__('Print Type', 'cfwc'), $values['print_type'], true);
        }
        if (isset($values['location_type'])) {
            $item->add_meta_data(__('Location', 'cfwc'), $values['location_type'], true);
        }
        if (isset($values['location_type_text'])) {
            $item->add_meta_data(__('Location', 'cfwc'), $values['location_type_text'], true);
        }
        if (isset($values['number_of_colour'])) {
            $item->add_meta_data(__('No. Colour', 'cfwc'), $values['number_of_colour'], true);
        }

//        if (isset($values['print_price_hidden_val'])) {
//            $item->add_meta_data(__('print_price_hidden_val', 'cfwc'), $values['print_price_hidden_val'], true);
//        }
//        if (isset($values['total_col_printing_price_val'])) {
//            $item->add_meta_data(__('total_col_printing_price_val', 'cfwc'), $values['total_col_printing_price_val'], true);
//        }
    }
}

add_action('woocommerce_checkout_create_order_line_item', 'cfwc_add_custom_data_to_order', 10, 4);


add_action( 'woocommerce_after_order_notes', 'my_custom_checkout_field' );

function my_custom_checkout_field( $checkout ) {

        global $woocommerce;

       
       
        // Get the Cart's total number of products
        $cart_item = WC()->cart;
        $upload_your_network = $cart_item->cart_contents;
       
        $hidden_fields ='';
        foreach( $upload_your_network as  $key=>$val):
           
             if ($val['upload_your_network']):          
                $hidden_fields .= '<input type="hidden" name="upload_your_network" value="'.$val['upload_your_network'].'"/>';
             endif;
             if ($val['mlt_dlc_val']):          
                $hidden_fields .= '<input type="hidden" name="mlt_dlc_val" value="'.$val['mlt_dlc_val'].'"/>';
             endif;
             
        endforeach;    
        echo $hidden_fields;
       


    }

add_action('woocommerce_checkout_update_order_meta', 'gwg_checkout_field_update_order_meta');
 
function gwg_checkout_field_update_order_meta( $order_id ) {
    
        if ($_POST['upload_your_network']) update_post_meta( $order_id, 'upload_your_network', esc_attr($_POST['upload_your_network']));                
        if ($_POST['mlt_dlc_val']) update_post_meta( $order_id, 'mlt_dlc_val', esc_attr($_POST['mlt_dlc_val']));
    
}

/**
 * Display field value on the order edit page
 */
add_action( 'woocommerce_admin_order_data_after_billing_address', 'gwg_checkout_field_display_admin_order_meta', 10, 1 );

function gwg_checkout_field_display_admin_order_meta($order){
   if(get_post_meta( $order->get_id(), 'upload_your_network', true )){
    $upload_your_network = get_post_meta( $order->get_id(), 'upload_your_network', true );
    $upload_your_network_arr = explode(',', rtrim($upload_your_network, ","));
        $inil = 1;
        foreach ($upload_your_network_arr as $val)
            $url_file .= '<a target="_blank" href="' . $val . '">Download ' . $inil++ . '</a>,';

        $url_file = rtrim($url_file, ",");
        $name .= sprintf(
                '<p>Uploaded Your Artwork: %s</p>', $url_file);
        echo   $name;   
    }


    if(get_post_meta( $order->get_id(), 'mlt_dlc_val', true )){
        $name ='';
        $mlt_dlc_val = get_post_meta( $order->get_id(), 'mlt_dlc_val', true );
        $mlt_dlc_val_arr = explode('|', $mlt_dlc_val);
        if (count($mlt_dlc_val_arr)) {

            foreach ($mlt_dlc_val_arr as $mlt_type) {

                $mlt_type = rtrim($mlt_type, ",");
                $mlt_type_arr = explode(',', $mlt_type);
                if ($mlt_type_arr[0]) {
                    $print_type .= $mlt_type_arr[0] . ',';
                }

                if ($mlt_type_arr[0]=='Print') {
                    $loc_type_arr = explode('_', $mlt_type_arr[1]);
                    $loc_name = ucwords($loc_type_arr[0]) . ' ' . $loc_type_arr[1];
                    $location_type .= $loc_name . ',';
                } else if($mlt_type_arr[0]=='Embroidery' || $mlt_type_arr[0]=='Name' || $mlt_type_arr[0]=='Number'){
                    $loc_type_arr = explode('_', $mlt_type_arr[2]);
                    $loc_name = ucwords($loc_type_arr[0]) . ' ' . $loc_type_arr[1];
                    $location_type .= $loc_name . 'Inches square,';
                    
                }


                if ($mlt_type_arr[2] && $mlt_type_arr[0]=='Print') {
                    $colour_val = trim(preg_replace('/\s+/', ' ', $mlt_type_arr[2]));
                    $ttl_clt_val = $ttl_clt_val + $colour_val;
                    $colour_type .= 'Colour ' . $colour_val . ',';
                }
            }



            if ($print_type) {
                $print_type = rtrim($print_type, ",");
                $name .= sprintf(
                        '<p>Print Type: %s</p>', esc_html($print_type)
                );
            }


            if ($location_type) {
                $location_type = rtrim($location_type, ",");
                $name .= sprintf(
                        '<p>Location Type: %s</p>', esc_html($location_type)
                );
            }

            if ($colour_type) {
                $colour_type = rtrim($colour_type, ",");
                $name .= sprintf(
                        '<p>Colour: %s</p>', esc_html($colour_type)
                );
            }
        }
        echo $name;
    }

    
    
}



add_action( 'woocommerce_email_order_meta', 'gwg_add_email_order_meta', 10, 3 );

function gwg_add_email_order_meta( $order_obj, $sent_to_admin, $plain_text ){
    $order_id = $order_obj->get_order_number();
    if(get_post_meta( $order_id, 'upload_your_network', true )){
        $artwork ='';
        $upload_your_network = get_post_meta($order_id, 'upload_your_network', true );
        $upload_your_network_arr = explode(',', rtrim($upload_your_network, ","));
            $inil = 1;
            foreach ($upload_your_network_arr as $val)
                $url_file .= '<a target="_blank" href="' . $val . '">Download ' . $inil++ . '</a>,';
    
            $url_file = rtrim($url_file, ",");
            $artwork .= sprintf(
                    '<p>Uploaded Your Artwork: %s</p>', $url_file);

            echo   $artwork;       
              
        }
    
    
        if(get_post_meta($order_id, 'mlt_dlc_val', true )){
            $name ='';
            $mlt_dlc_val = get_post_meta( $order_id, 'mlt_dlc_val', true );
            $mlt_dlc_val_arr = explode('|', $mlt_dlc_val);
            if (count($mlt_dlc_val_arr)) {
    
                foreach ($mlt_dlc_val_arr as $mlt_type) {
    
                    $mlt_type = rtrim($mlt_type, ",");
                    $mlt_type_arr = explode(',', $mlt_type);
                    if ($mlt_type_arr[0]) {
                        $print_type .= $mlt_type_arr[0] . ',';
                    }
    
                    if ($mlt_type_arr[0]=='Print') {
                        $loc_type_arr = explode('_', $mlt_type_arr[1]);
                        $loc_name = ucwords($loc_type_arr[0]) . ' ' . $loc_type_arr[1];
                        $location_type .= $loc_name . ',';
                    } else if($mlt_type_arr[0]=='Embroidery' || $mlt_type_arr[0]=='Name' || $mlt_type_arr[0]=='Number'){
                        $loc_type_arr = explode('_', $mlt_type_arr[2]);
                        $loc_name = ucwords($loc_type_arr[0]) . ' ' . $loc_type_arr[1];
                        $location_type .= $loc_name . 'Inches square,';
                        
                    }
    
    
                    if ($mlt_type_arr[2] && $mlt_type_arr[0]=='Print') {
                        $colour_val = trim(preg_replace('/\s+/', ' ', $mlt_type_arr[2]));
                        $ttl_clt_val = $ttl_clt_val + $colour_val;
                        $colour_type .= 'Colour ' . $colour_val . ',';
                    }
                }
    
    
    
                if ($print_type) {
                    $print_type = rtrim($print_type, ",");
                    $name .= sprintf(
                            '<p>Print Type: %s</p>', esc_html($print_type)
                    );
                }
    
    
                if ($location_type) {
                    $location_type = rtrim($location_type, ",");
                    $name .= sprintf(
                            '<p>Location Type: %s</p>', esc_html($location_type)
                    );
                }
    
                if ($colour_type) {
                    $colour_type = rtrim($colour_type, ",");
                    $name .= sprintf(
                            '<p>Colour: %s</p>', esc_html($colour_type)
                    );
                }
            }
            echo $name;
        }
    

}


/**
 * add custom fields for single product end
 * */
function my_wpcf7_dropdown_form($html) {
    $text = 'Please select...';
    $html = str_replace('---', '-- Please select --', $html);
    return $html;
}

add_filter('wpcf7_form_elements', 'my_wpcf7_dropdown_form');


add_action('init', function() {
    global $wp_taxonomies;

    unregister_taxonomy_for_object_type('product_color', 'product');
    unregister_taxonomy_for_object_type('product_size', 'product');
    if (taxonomy_exists('product_color'))
        unset($wp_taxonomies['product_color']);
    if (taxonomy_exists('product_size'))
        unset($wp_taxonomies['product_size']);
    unregister_taxonomy('product_color');
    unregister_taxonomy('product_size');
});



//add product price based on the user role in cart items start

add_action('woocommerce_before_calculate_totals', 'add_custom_price');

function add_custom_price($cart_object) {
    global $wpdb;	
	
	$lrn_arr = array('left_chest','right_chest', 'nape');
	$fblrs_arr = array('full_front','full_back', 'lsleeve','rsleeve');
  
    foreach ($cart_object->cart_contents as $value) {     
		$mark_price = $value['markup_price_fixed'];
		$colour_price = $value['number_of_colour_price'];
	
		$setup_price =0;		
		$set_clr_pri =0;
		
		
		if (isset($value['mlt_dlc_val'])) {
			$mlt_dlc_val_arr = explode('|', $value['mlt_dlc_val']);
		
			if (count($mlt_dlc_val_arr)) {
				foreach ($mlt_dlc_val_arr as $mlt_type) {
					$mlt_type = rtrim($mlt_type, ",");
                    $mlt_type_arr = explode(',', $mlt_type); 

					if($mlt_type_arr[2])						
						$GLOBALS['noc'] = $mlt_type_arr[2];	
					
					if ($mlt_type_arr[0]=='Print') {
						if(in_array($mlt_type_arr[1],$lrn_arr)){
                                                    $set_clr_pri = $set_clr_pri + 25; 
                                                    //	$set_clr_pri = $set_clr_pri + 25 * $mlt_type_arr[2];
                                                    //	$setup_price = round($set_clr_pri / $value['quantity'], 5);
						} else if(in_array($mlt_type_arr[1],$fblrs_arr)){
                                                    $set_clr_pri = $set_clr_pri + 30;
                                                    //	$set_clr_pri = $set_clr_pri + 30 * $mlt_type_arr[2];
                                                    //	$setup_price = round($set_clr_pri / $value['quantity'], 5);
						}			
					} 
				}
				
			}
		}

        $variable_product1 = new WC_Product_Variation($value['variation_id']);
        $prod_price = $variable_product1->sale_price ? $variable_product1->sale_price: $variable_product1->regular_price;
        if ($colour_price) { 
            if($value['total_col_price_qty']){
				
				if($GLOBALS['noc']>1)
					$setup_price = ($set_clr_pri/$value['total_col_price_qty'])*$GLOBALS['noc'];
				else
					$setup_price = $set_clr_pri/$value['total_col_price_qty'];
            } $markup_prie = $mark_price * $prod_price + $colour_price + $setup_price;
            $custom_price = round($markup_prie, 4);
        } else if ($mark_price)
            $custom_price = round($mark_price * $prod_price, 4);
        else
            $custom_price = round(($prod_price), 4);
		
		
		if($value['print_price_hidden_val']!="")
		{
			$custom_price=round($value['print_price_hidden_val']/$value['total_col_price_qty'],4);
		}
		
		
        $value['data']->set_price($custom_price);
    }
}

//add product price based on the user role in cart items end  
// Set a minimum number of products requirement before checking out
add_action('woocommerce_checkout_process', 'spyr_set_min_num_products');
add_action('woocommerce_add_to_cart', 'spyr_set_min_num_products');
add_action('woocommerce_before_cart', 'spyr_set_min_num_products');
add_action('woocommerce_check_cart_items', 'spyr_set_min_num_products');

function spyr_set_min_num_products() {
    // Only run in the Cart or Checkout pages
    if (is_cart() || is_checkout()) {
        global $woocommerce;

        // Set the minimum number of products before checking out
        $minimum_num_products = 12;
        // Get the Cart's total number of products
        $cart_num_products = WC()->cart->cart_contents_count;

        // Compare values and add an error is Cart's total number of products
        // happens to be less than the minimum required before checking out.
        // Will display a message along the lines of
        // A Minimum of 20 products is required before checking out. (Cont. below)
        // Current number of items in the cart: 6	
        if ($cart_num_products < $minimum_num_products) {

            wc_add_notice(sprintf('<strong>A Minimum of %s products is required before checking out.</strong>'
                            . '<br />Current number of items in the cart: %s.', $minimum_num_products, $cart_num_products), 'error');

            return false;
        }
    }
}


add_action( 'wp_footer', 'redirect_cf7' );
 
function redirect_cf7() {
?>
<script type="text/javascript">
document.addEventListener( 'wpcf7mailsent', function( event ) {
       location = '<?php echo get_bloginfo('url');?>/thank-you/';
}, false );
</script>
<?php
}

add_action( 'woocommerce_before_shop_loop', 'woocommerce_catalog_page_ordering', 20 );

// remove query string
function _remove_script_version($src) {
    $parts = explode('?ver', $src);
    return $parts[0];
}

add_filter('script_loader_src', '_remove_script_version', 15, 1);
add_filter('style_loader_src', '_remove_script_version', 15, 1);

/** Disable Ajax Call from WooCommerce */
add_action( 'wp_enqueue_scripts', 'dequeue_woocommerce_cart_fragments', 11); 
function dequeue_woocommerce_cart_fragments() {
    if(is_page('home'))
    wp_dequeue_script('wc-cart-fragments'); 
    
}

add_filter( 'loop_shop_per_page', 'new_loop_shop_per_page', 20 );

function new_loop_shop_per_page( $cols ) {
  // $cols contains the current number of products per page based on the value stored on Options -> Reading
  // Return the number of products you wanna show per page.
  $cols = 9;
  return $cols;
}


/**
* Returns ID of top-level parent category, or current category if you are viewing a top-level
*
* @param    string      $catid      Category ID to be checked
* @return   string      $catParent  ID of top-level parent category
*/
function gwg_category_top_parent_id($catid) {
    while ($catid) {
        $cat = get_category($catid); // get the object for the catid
        $catid = $cat->category_parent; // assign parent ID (if exists) to $catid          
        $catParent = $cat->cat_ID;
    }
    return $catParent;
}


//add_filter( 'woocommerce_checkout_fields' , 'gwg_remove_billing_postcode_checkout' );
 
function gwg_remove_billing_postcode_checkout( $fields ) {
	unset($fields['billing']['billing_company']);	   
	unset($fields['billing']['billing_address_1']);
	unset($fields['billing']['billing_address_2']);
	unset($fields['billing']['billing_city']);
	unset($fields['billing']['billing_state']);
	unset($fields['billing']['billing_postcode']);
	unset($fields['billing']['billing_country']);
	
  return $fields;
}

add_filter( 'woocommerce_checkout_fields' , 'gwg_alternative_override_postcode_validation' );
 
function gwg_alternative_override_postcode_validation( $fields ) {
$fields['billing']['billing_phone']['required'] = false;

return $fields;
}

add_filter ( 'woocommerce_account_menu_items', 'gwg_rename_downloads' );
 
function gwg_rename_downloads( $menu_links ){
 
	// $menu_links['TAB ID HERE'] = 'NEW TAB NAME HERE';
	$menu_links['downloads'] = 'Mockup Download';
 
	return $menu_links;
}