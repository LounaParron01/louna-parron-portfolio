<?php
/**
 * louna-parron-portfolio functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package louna-parron-portfolio
 */

if ( ! defined( '_S_VERSION' ) ) {
	define( '_S_VERSION', '1.0.0' );
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 */
function louna_parron_portfolio_setup() {

	load_theme_textdomain( 'louna-parron-portfolio', get_template_directory() . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );

	register_nav_menus(
		array(
			'menu-1' => esc_html__( 'Primary', 'louna-parron-portfolio' ),
			'menu-2' => esc_html__('Footer', 'louna-parron-portfolio'),
		)
	);

	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	add_theme_support(
		'custom-background',
		apply_filters(
			'louna_parron_portfolio_custom_background_args',
			array(
				'default-color' => 'ffffff',
				'default-image' => '',
			)
		)
	);

	add_theme_support( 'customize-selective-refresh-widgets' );

	add_theme_support(
		'custom-logo',
		array(
			'height'      => 250,
			'width'       => 250,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);
}
add_action( 'after_setup_theme', 'louna_parron_portfolio_setup' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 */
function louna_parron_portfolio_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'louna_parron_portfolio_content_width', 640 );
}
add_action( 'after_setup_theme', 'louna_parron_portfolio_content_width', 0 );

/**
 * Register widget area.
 */
function louna_parron_portfolio_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Sidebar', 'louna-parron-portfolio' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Add widgets here.', 'louna-parron-portfolio' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'louna_parron_portfolio_widgets_init' );

/**
 * Enqueue scripts and styles.
 */
function louna_parron_portfolio_scripts() {

	// Tailwind build output
	wp_enqueue_style(
		'tailwind-output',
		get_template_directory_uri() . '/src/output.css',
		array(),
		_S_VERSION
	);

	// Theme stylesheet (style.css). Loaded after Tailwind (so it can override if needed).
	wp_enqueue_style(
		'louna-parron-portfolio-style',
		get_stylesheet_uri(),
		array( 'tailwind-output' ),
		_S_VERSION
	);

	wp_style_add_data( 'louna-parron-portfolio-style', 'rtl', 'replace' );

	wp_enqueue_script(
		'louna-parron-portfolio-navigation',
		get_template_directory_uri() . '/js/navigation.js',
		array(),
		_S_VERSION,
		true
	);



	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'louna_parron_portfolio_scripts' );

/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';

/**
 * Load Jetpack compatibility file.
 */
if ( defined( 'JETPACK__VERSION' ) ) {
	require get_template_directory() . '/inc/jetpack.php';
}


/**
 * pour mes templates de blocs ACF, je les enregistre automatiquement à partir de leur block.json
 */
add_action('init', function () {
  if (!function_exists('register_block_type')) return;

  $blocks_dir = get_template_directory() . '/acf-blocks';

  if (!is_dir($blocks_dir)) return;

  foreach (glob($blocks_dir . '/*/block.json') as $block_json) {
    register_block_type(dirname($block_json));
  }
});


/**
 * Custom Post Type for Projects
 */
function creer_cpt_projets() {
	$labels = array(
		'name'                  => _x( 'Projets', 'Post Type General Name', 'textdomain' ),
		'singular_name'         => _x( 'Projet', 'Post Type Singular Name', 'textdomain' ),
		'menu_name'             => __( 'Projets', 'textdomain' ),
		'name_admin_bar'        => __( 'Projet', 'textdomain' ),
		'archives'              => __( 'Archives de projets', 'textdomain' ),
		'attributes'            => __( 'Attributs de projet', 'textdomain' ),
		'parent_item_colon'     => __( 'Projet parent :', 'textdomain' ),
		'all_items'             => __( 'Tous les projets', 'textdomain' ),
		'add_new_item'          => __( 'Ajouter un nouveau projet', 'textdomain' ),
		'add_new'               => __( 'Ajouter nouveau', 'textdomain' ),
		'new_item'              => __( 'Nouveau projet', 'textdomain' ),
		'edit_item'             => __( 'Modifier le projet', 'textdomain' ),
		'update_item'           => __( 'Mettre à jour le projet', 'textdomain' ),
		'view_item'             => __( 'Voir le projet', 'textdomain' ),
		'view_items'            => __( 'Voir les projets', 'textdomain' ),
		'search_items'          => __( 'Rechercher un projet', 'textdomain' ),
		'not_found'             => __( 'Aucun projet trouvé', 'textdomain' ),
		'not_found_in_trash'    => __( 'Aucun projet trouvé dans la corbeille', 'textdomain' ),
		'insert_into_item'      => __( 'Insérer dans le projet', 'textdomain' ),
		'uploaded_to_this_item' => __( 'Téléversé sur ce projet', 'textdomain' ),
		'items_list'            => __( 'Liste des projets', 'textdomain' ),
		'items_list_navigation' => __( 'Navigation dans la liste des projets', 'textdomain' ),
		'filter_items_list'     => __( 'Filtrer la liste des projets', 'textdomain' ),
	);

	$args = array(
		'label'               => __( 'Projet', 'textdomain' ),
		'description'         => __( 'Contenu pour les projets du portfolio.', 'textdomain' ),
		'labels'              => $labels,
		'supports'            => array( 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ),
		'hierarchical'        => false,
		'public'              => true,
		'show_ui'             => true,
		'show_in_menu'        => true,
		'menu_position'       => 5,
		'menu_icon'           => 'dashicons-portfolio',
		'show_in_admin_bar'   => true,
		'show_in_nav_menus'   => true,
		'can_export'          => true,
		'has_archive'         => false, // pas d’archive pour éviter conflit avec la page “Projets”
		'exclude_from_search' => false,
		'publicly_queryable'  => true,
		'capability_type'     => 'post',
		'rewrite'             => array(
			'slug'       => 'projets', // single à /projets/mon-projet
			'with_front' => false,
		),
	);

	register_post_type( 'projets', $args );
}
add_action( 'init', 'creer_cpt_projets' );

function louna_enqueue_scripts() {

    // GSAP
    wp_enqueue_script(
        'gsap',
        'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js',
        array(),
        '3.12.5',
        true
    );

    // ScrollTrigger
    wp_enqueue_script(
        'gsap-scrolltrigger',
        'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js',
        array('gsap'),
        '3.12.5',
        true
    );

    // Ton JavaScript
    wp_enqueue_script(
        'custom-marquee',
        get_template_directory_uri() . '/js/main.js',
        array('gsap', 'gsap-scrolltrigger'),
        null,
        true
    );
}

add_action('wp_enqueue_scripts', 'louna_enqueue_scripts');

if (function_exists('acf_add_options_page')) {
    acf_add_options_page(array(
        'page_title' => 'Options',
        'menu_title' => 'Options',
        'menu_slug'  => 'options',
        'capability' => 'edit_posts',
        'redirect'   => false,
    ));
}

function register_projets_taxonomy() {
    register_taxonomy('type_projet', 'projets', [
        'label' => 'Types de projet',
        'hierarchical' => true,
        'show_admin_column' => true,
        'show_in_rest' => true,

        // Pas besoin de pages archives publiques
        'public' => false,
        'show_ui' => true,
        'show_admin_column' => true,
        'rewrite' => false,
    ]);
}
add_action('init', 'register_projets_taxonomy');
