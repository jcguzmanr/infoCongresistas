<?php
/**
 * @package WordPress
 * @subpackage HTML5-Reset-WordPress-Theme
 * @since HTML5 Reset 2.0
 */

// Options Framework (https://github.com/devinsays/options-framework-plugin)
if (!function_exists('optionsframework_init')) {
    define('OPTIONS_FRAMEWORK_DIRECTORY', get_template_directory_uri() . '/_/inc/');
    require_once dirname(__FILE__) . '/_/inc/options-framework.php';
}

// Theme Setup (based on twentythirteen: http://make.wordpress.org/core/tag/twentythirteen/)
function html5reset_setup()
{
    load_theme_textdomain('html5reset', get_template_directory() . '/languages');
    add_theme_support('automatic-feed-links');
    add_theme_support('structured-post-formats', array('link', 'video'));
    add_theme_support('post-formats', array('aside', 'audio', 'chat', 'gallery', 'image', 'quote', 'status'));
    register_nav_menu('primary', __('Navigation Menu', 'html5reset'));
    add_theme_support('post-thumbnails');
}
add_action('after_setup_theme', 'html5reset_setup');

// Scripts & Styles (based on twentythirteen: http://make.wordpress.org/core/tag/twentythirteen/)
function html5reset_scripts_styles()
{
    global $wp_styles;

    // Load Comments
    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }

    // Load Stylesheets
    //        wp_enqueue_style( 'html5reset-reset', get_template_directory_uri() . '/reset.css' );
    //        wp_enqueue_style( 'html5reset-style', get_stylesheet_uri() );

    // Load IE Stylesheet.
    //        wp_enqueue_style( 'html5reset-ie', get_template_directory_uri() . '/css/ie.css', array( 'html5reset-style' ), '20130213' );
    //        $wp_styles->add_data( 'html5reset-ie', 'conditional', 'lt IE 9' );

    // Modernizr
    // This is an un-minified, complete version of Modernizr. Before you move to production, you should generate a custom build that only has the detects you need.
    // wp_enqueue_script( 'html5reset-modernizr', get_template_directory_uri() . '/_/js/modernizr-2.6.2.dev.js' );

}
add_action('wp_enqueue_scripts', 'html5reset_scripts_styles');

// WP Title (based on twentythirteen: http://make.wordpress.org/core/tag/twentythirteen/)
function html5reset_wp_title($title, $sep)
{
    global $paged, $page;

    if (is_feed()) {
        return $title;
    }

//         Add the site name.
    $title .= get_bloginfo('name');

//         Add the site description for the home/front page.
    $site_description = get_bloginfo('description', 'display');
    if ($site_description && (is_home() || is_front_page())) {
        $title = "$title $sep $site_description";
    }

//         Add a page number if necessary.
    if ($paged >= 2 || $page >= 2) {
        $title = "$title $sep " . sprintf(__('Page %s', 'html5reset'), max($paged, $page));
    }

    return $title;
}
add_filter('wp_title', 'html5reset_wp_title', 10, 2);

//OLD STUFF BELOW

// Load jQuery
// if (!function_exists('core_mods')) {
//     function core_mods()
//     {
//         if (!is_admin()) {
//             wp_deregister_script('jquery');
//             wp_register_script('jquery', ("http://ajax.googleapis.com/ajax/libs/jquery/1.11.0/jquery.min.js"), false);
//             wp_enqueue_script('jquery');
//         }
//     }
//     add_action('wp_enqueue_scripts', 'core_mods');
// }

// Clean up the <head>, if you so desire.
//    function removeHeadLinks() {
//        remove_action('wp_head', 'rsd_link');
//        remove_action('wp_head', 'wlwmanifest_link');
//    }
//    add_action('init', 'removeHeadLinks');

// Custom Menu
register_nav_menu('primary', __('Navigation Menu', 'html5reset'));

// Widgets
if (function_exists('register_sidebar')) {
    function html5reset_widgets_init()
    {
        register_sidebar(array(
            'name' => __('Sidebar Widgets', 'html5reset'),
            'id' => 'sidebar-primary',
            'before_widget' => '<div id="%1$s" class="widget %2$s">',
            'after_widget' => '</div>',
            'before_title' => '<h3 class="widget-title">',
            'after_title' => '</h3>',
        ));
    }
    add_action('widgets_init', 'html5reset_widgets_init');
}

// Navigation - update coming from twentythirteen
function post_navigation()
{
    echo '<div class="navigation">';
    echo '	<div class="next-posts">' . get_next_posts_link('&laquo; Older Entries') . '</div>';
    echo '	<div class="prev-posts">' . get_previous_posts_link('Newer Entries &raquo;') . '</div>';
    echo '</div>';
}

// Posted On
function posted_on()
{
    printf(__('<span class="sep">Posted </span><a href="%1$s" title="%2$s" rel="bookmark"><time class="entry-date" datetime="%3$s" pubdate>%4$s</time></a> by <span class="byline author vcard">%5$s</span>', ''),
        esc_url(get_permalink()),
        esc_attr(get_the_time()),
        esc_attr(get_the_date('c')),
        esc_html(get_the_date()),
        esc_attr(get_the_author())
    );
}

add_filter('use_block_editor_for_post', '__return_false', 10);

add_image_size( 'thumb-partido', 36, 9999 );
add_image_size( 'thumb-informeespecial', 125, 9999 );
add_image_size( 'list-congresista', 57, 9999 );
add_image_size( 'single-congresista', 80, 9999 );
add_image_size( 'search-congresista', 25, 9999 );
add_image_size( 'logo', 137, 9999 );
add_image_size( 'logo_footer', 193, 9999 );
add_image_size( 'iri', 76, 9999 );

function printobj($obj) {
    echo "<pre>";
    print_r($obj);
    echo "</pre>";
}
// add_filter('acf/settings/remove_wp_meta_box', '__return_false');
require_once dirname(__FILE__) . '/includes/functions/popular-posts.php';

function admin_style() {
wp_enqueue_style('admin-styles', get_stylesheet_directory_uri().'/assets/css/admin.css');
}
add_action('admin_enqueue_scripts', 'admin_style');

function calculaedad($fechanacimiento){
    list($ano,$mes,$dia) = explode("-",$fechanacimiento);
    $ano_diferencia  = date("Y") - $ano;
    $mes_diferencia = date("m") - $mes;
    $dia_diferencia   = date("d") - $dia;
    if ($dia_diferencia < 0 || $mes_diferencia < 0)
        $ano_diferencia--;
    return $ano_diferencia;
}

function getMonth($month) {
    $months = array(
        "01" => "enero",
        "02" => "febrero",
        "03" => "marzo",
        "04" => "abril",
        "05" => "mayo",
        "06" => "junio",
        "07" => "julio",
        "08" => "agosto",
        "09" => "setiembre",
        "10" => "octubre",
        "11" => "noviembre",
        "12" => "diciembre",
    );

    return $months[$month];
}

function my_login_logo() { ?>
    <style type="text/css">
        body.login div#login h1 a img {
            display: none;
        }
        body.login div#login h1 a {
            background: #165493 url(https://infocongresistas.pe/wp-content/themes/infocongresistas/assets/images/logo.png) no-repeat center center; 
            background-size: 90% auto;
            padding-bottom: 30px;
            display: flex;
            height: 70px;
            align-items: center;
            justify-content: center;
            width: 100%;
            padding: 0;
        } 
    </style>
<?php }
add_action( 'login_enqueue_scripts', 'my_login_logo' );




// HIDE COMMMENTS
add_action('admin_init', function () {
    // Redirect any user trying to access comments page
    global $pagenow;
    
    if ($pagenow === 'edit-comments.php') {
        wp_redirect(admin_url());
        exit;
    }

    // Remove comments metabox from dashboard
    remove_meta_box('dashboard_recent_comments', 'dashboard', 'normal');

    // Disable support for comments and trackbacks in post types
    foreach (get_post_types() as $post_type) {
        if (post_type_supports($post_type, 'comments')) {
            remove_post_type_support($post_type, 'comments');
            remove_post_type_support($post_type, 'trackbacks');
        }
    }
});

// Close comments on the front-end
add_filter('comments_open', '__return_false', 20, 2);
add_filter('pings_open', '__return_false', 20, 2);

// Hide existing comments
add_filter('comments_array', '__return_empty_array', 10, 2);

// Remove comments page in menu
add_action('admin_menu', function () {
    remove_menu_page('edit-comments.php');
});

// Remove comments links from admin bar
add_action('init', function () {
    if (is_admin_bar_showing()) {
        remove_action('admin_bar_menu', 'wp_admin_bar_comments_menu', 60);
    }
});

// add_filter('manage_posts_columns', 'add_img_column');
// add_filter('manage_posts_custom_column', 'manage_img_column', 10, 2);

// function add_img_column($columns) {
//     $columns['img'] = 'Featured Image';
//     return $columns;
// }

// function manage_img_column($column_name, $post_id) {
//     if( $column_name == 'img' ) {
//         echo get_the_post_thumbnail($post_id, 'list-congresista');
//     }
//     return $column_name;
// }
/* DEVELOPER */
// function custom_taxonomy() {
//     /* $label contains parameters determining the Taxonomy’s display name
//     */
//     $labels = array(
//         'name' => 'Products',
//         'singular' => 'Products',
//         'menu_name' => 'Products'
//     );

//     /* $args declares various parameters in the custom taxonomy
//     */
//     $args = array(
//         'labels' => $labels,
//         'hierarchical' => false,
//         'public' => true,
//         'show_ui' => true,
//         'show_admin_column' => true,
//         'show_in_nav_menus' => true,
//         'show_tagcloud' => true,
//     );

//     /* register_taxonomy() to register taxonomy
//     */
//     register_taxonomy('product-type', 'post', $args);
// }

// // Hook into the 'init' action
// add_action( 'init', 'custom_taxonomy', 0 );

// function acf_to_rest_api($response, $post, $request) {
//     if (!function_exists('get_fields')) return $response;

//     if (isset($post)) {
//         $acf = get_fields($post->id);
//         $response->data['acf'] = $acf;
//     }
//     return $response;
// }
// add_filter('rest_prepare_post', 'acf_to_rest_api', 10, 3);
