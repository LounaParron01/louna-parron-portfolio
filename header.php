<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package louna-parron-portfolio
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>

<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link
		href="https://fonts.googleapis.com/css2?family=Ubuntu:ital,wght@0,300;0,400;0,500;0,700;1,300;1,400;1,500;1,700&display=swap"
		rel="stylesheet">

	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
	<?php wp_body_open(); ?>
	<div id="page" class="site">
		<a class="skip-link screen-reader-text"
			href="#primary"><?php esc_html_e('Skip to content', 'louna-parron-portfolio'); ?>
		</a>
		<header id="masthead" class="site-header main-container">
			<div class="flex flex-col xs:flex-row xs:justify-between header-menu-row">
				<div class="site-branding">
					<?php
					the_custom_logo();
					if (is_front_page() && is_home()):
						?>
						<h1 class="site-title">
							<a class="flex items-center" href="<?php echo esc_url(home_url('/')); ?>" rel="home">
								<img src="<?php echo get_template_directory_uri(); ?>/assets/images/logo-nav-lp.svg"
									alt="Logo" />
								Louna Parron
							</a>
						</h1>
						<?php
					else:
						?>
						<p class="site-title">
							<a class="flex items-center font-open text-lg font-light text-cream text-glow"
								href="<?php echo esc_url(home_url('/')); ?>" rel="home">
								<img src="<?php echo get_template_directory_uri(); ?>/assets/images/logo-nav-lp.svg"
									alt="Louna Parron" />
								Louna Parron
							</a>
						</p>
						<?php
					endif;
					$louna_parron_portfolio_description = get_bloginfo('description', 'display');
					if ($louna_parron_portfolio_description || is_customize_preview()):
						?>
						<p class="site-description">
							<?php echo esc_html($louna_parron_portfolio_description); ?>
						</p>
					<?php endif; ?>
				</div>
				<nav id="site-navigation" class="main-navigation xs:!w-fit">
					<button type="button" class="menu-toggle" aria-controls="primary-menu" aria-expanded="false"
						aria-label="Menu principal">
						<svg class="mobile-menu-icon" width="26" height="26" viewBox="0 0 26 26" fill="none"
							stroke="currentColor" stroke-width="1.5" stroke-linecap="round" aria-hidden="true"
							focusable="false">
							<path d="M4 9h18" />
							<path d="M4 17h18" />
						</svg>
					</button>
					<?php
					wp_nav_menu([
						'theme_location' => 'menu-1',
						'menu_id' => 'primary-menu',
						'menu_class' => 'xs:mt-0',
					]);
					?>
				</nav>
			</div>
		</header><!-- #masthead -->