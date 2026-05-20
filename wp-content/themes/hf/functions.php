<?php
/**
 * holyfamily Startup Theme Functions
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// ─── Theme Setup ────────────────────────────────────────────────────────────
function holyfamily_theme_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', [ 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption' ] );
    add_theme_support( 'custom-logo' );
    add_theme_support( 'menus' );

    register_nav_menus( [
        'primary' => __( 'Primary Menu', 'holyfamily' ),
        'footer'  => __( 'Footer Menu',  'holyfamily' ),
    ] );
}
add_action( 'after_setup_theme', 'holyfamily_theme_setup' );

// ─── Enqueue Scripts & Styles ────────────────────────────────────────────────
function holyfamily_enqueue_assets() {
    $v = wp_get_theme()->get( 'Version' );

    // Styles
    wp_enqueue_style( 'holyfamily-vendors',   get_template_directory_uri() . '/assets/css/vendors.min.css',   [], $v );
    wp_enqueue_style( 'holyfamily-icon',      get_template_directory_uri() . '/assets/css/icon.min.css',      [ 'holyfamily-vendors' ], $v );
    wp_enqueue_style( 'holyfamily-style',     get_template_directory_uri() . '/assets/css/style.min.css',     [ 'holyfamily-icon' ],    $v );
    wp_enqueue_style( 'holyfamily-responsive',get_template_directory_uri() . '/assets/css/responsive.min.css',[ 'holyfamily-style' ],   $v );
    wp_enqueue_style( 'holyfamily-startup',   get_template_directory_uri() . '/assets/css/startup.css',       [ 'holyfamily-responsive' ], $v );

    // Scripts
    wp_enqueue_script( 'holyfamily-jquery',   get_template_directory_uri() . '/assets/js/jquery.js',      [], $v, true );
    wp_enqueue_script( 'holyfamily-vendors',  get_template_directory_uri() . '/assets/js/vendors.min.js', [ 'holyfamily-jquery' ], $v, true );
    wp_enqueue_script( 'holyfamily-main',     get_template_directory_uri() . '/assets/js/main.js',        [ 'holyfamily-vendors' ], $v, true );

    // Comment reply script
    if ( is_singular() && comments_open() ) {
        wp_enqueue_script( 'comment-reply' );
    }
}
add_action( 'wp_enqueue_scripts', 'holyfamily_enqueue_assets' );



// ─── Author Archive Redirection ──────────────────────────────────────────────
function holyfamily_redirect_author_archive() {
    if ( is_author() ) {
        wp_safe_redirect( home_url(), 301 );
        exit;
    }
}
add_action( 'template_redirect', 'holyfamily_redirect_author_archive' );


// ─── Widget Areas ────────────────────────────────────────────────────────────
function holyfamily_register_sidebars() {
    register_sidebar( [
        'name'          => __( 'Blog Sidebar', 'holyfamily' ),
        'id'            => 'blog-sidebar',
        'before_widget' => '<div class="widget %2$s mb-30px">',
        'after_widget'  => '</div>',
        'before_title'  => '<h5 class="alt-font fw-600 text-dark-gray mb-20px">',
        'after_title'   => '</h5>',
    ] );
}
add_action( 'widgets_init', 'holyfamily_register_sidebars' );

// ─── Helper: Page Title Banner ────────────────────────────────────────────────
function holyfamily_page_title_banner( $title = '', $subtitle = '', $bg_image = '' ) {
    if ( ! $bg_image ) {
        $bg_image = get_template_directory_uri() . '/assets/img/hf_website_img_2_banner.jpg';
    }
    ?>
    <section class="page-title-big-typography bg-dark-gray ipad-top-space-margin xs-py-0 cover-background background-position-center-top"
             style="background-image: url(<?php echo esc_url( $bg_image ); ?>)">
        <div class="opacity-extra-medium bg-gradient-black-green"></div>
        <div class="container">
            <div class="row align-items-center justify-content-center small-screen">
                <div class="col-xl-6 col-lg-7 col-sm-8 position-relative text-center page-title-extra-small">
                    <?php if ( $subtitle ) : ?>
                        <div><h1 class="text-uppercase mb-15px alt-font text-white opacity-6 fw-500 ls-2px"><?php echo esc_html( $subtitle ); ?></h1></div>
                    <?php endif; ?>
                    <?php if ( $title ) : ?>
                        <h2 class="m-auto text-white alt-font text-shadow-double-large fw-700 w-90 xl-w-100"><?php echo esc_html( $title ); ?></h2>
                    <?php endif; ?>
                </div>
                <div class="down-section text-center">
                    <a href="#down-section" class="section-link">
                        <div class="text-white"><i class="line-icon-Down icon-medium"></i></div>
                    </a>
                </div>
            </div>
        </div>
    </section>
    <?php
}

// ─── Excerpt Length ───────────────────────────────────────────────────────────
function holyfamily_excerpt_length( $length ) { return 20; }
add_filter( 'excerpt_length', 'holyfamily_excerpt_length' );

/**
 * Safe Page Link by Path
 */
function holyfamily_get_page_url_by_path( $path, $fallback = '#' ) {
    $page = get_page_by_path( $path );
    return $page ? get_page_link( $page ) : $fallback;
}


/**
 * Nav Walker & Fallback Menu
 */
if ( ! class_exists( 'holyfamily_Nav_Walker' ) ) :
class holyfamily_Nav_Walker extends Walker_Nav_Menu {

    public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
        $classes   = empty( $item->classes ) ? [] : (array) $item->classes;
        $has_child = in_array( 'menu-item-has-children', $classes );
        
        // Handle Top Level vs Sub Level classes
        if ( $depth === 0 ) {
            $li_class  = $has_child ? 'nav-item hf-dropdown menu-item-has-children' : 'nav-item';
            $link_class = 'nav-link';
        } else {
            $li_class  = $has_child ? 'hf-dropdown menu-item-has-children' : '';
            $link_class = 'dropdown-item';
        }
        
        $li_class .= in_array( 'current-menu-item', $classes ) ? ' active' : '';
        $li_class .= in_array( 'current-menu-ancestor', $classes ) ? ' active' : '';

        $output .= '<li class="' . esc_attr( trim($li_class) ) . '">';
        
        $atts = [
            'href'           => $item->url,
            'class'          => $link_class,
            'target'         => $item->target ? $item->target : '',
            'rel'            => $item->xfn,
        ];
        
        $attr_str = '';
        foreach ( $atts as $key => $val ) {
            if ( $val ) $attr_str .= ' ' . $key . '="' . esc_attr( $val ) . '"';
        }

        $item_output = '<a' . $attr_str . '>';
        $item_output .= apply_filters( 'the_title', $item->title, $item->ID );
        $item_output .= '</a>';

        // Add Mobile Toggle Button
        if ( $has_child ) {
            $item_output .= '<button type="button" class="hf-sub-toggle"><i class="fa-solid fa-angle-down"></i></button>';
        }

        $output .= apply_filters( 'walker_nav_menu_start_el', $item_output, $item, $depth, $args );
    }

    public function start_lvl( &$output, $depth = 0, $args = null ) {
        $output .= '<ul class="dropdown-menu">';
    }

    public function end_lvl( &$output, $depth = 0, $args = null ) {
        $output .= '</ul>';
    }

    public function end_el( &$output, $item, $depth = 0, $args = null ) {
        $output .= '</li>';
    }
}
endif;

function holyfamily_fallback_menu() {
    echo '<ul class="navbar-nav alt-font">';
    echo '<li class="nav-item"><a href="' . esc_url( home_url( '/' ) ) . '" class="nav-link">Home</a></li>';
    
    $about_url = holyfamily_get_page_url_by_path( 'about', '' );
    if ( $about_url ) {
        echo '<li class="nav-item"><a href="' . esc_url( $about_url ) . '" class="nav-link">About</a></li>';
    }


    
    $blog_id = get_option( 'page_for_posts' );
    if ( $blog_id ) {
        echo '<li class="nav-item"><a href="' . esc_url( get_permalink( $blog_id ) ) . '" class="nav-link">Blog</a></li>';
    }

    $contact_url = holyfamily_get_page_url_by_path( 'contact', '' );
    if ( $contact_url ) {
        echo '<li class="nav-item"><a href="' . esc_url( $contact_url ) . '" class="nav-link">Contact</a></li>';
    }
    echo '</ul>';
}

// DEPARTMENT CUSTOM FIELD
function college_departments_post_type() {

    $args = array(
        'labels' => array(
            'name' => 'Departments',
            'singular_name' => 'Department',
        ),

        'public' => true,

        'has_archive' => true,

        'menu_icon' => 'dashicons-building',

        'supports' => array(
            'title',
            'editor',
            'thumbnail'
        ),

        'rewrite' => array(
            'slug' => 'departments'
        ),

        'show_in_rest' => true,
    );

    register_post_type('departments', $args);
}

add_action('init', 'college_departments_post_type');