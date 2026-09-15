<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package louna-parron-portfolio
 */

?>

<footer id="colophon" class="site-footer mt-16 bg-grey md:mt-38">
	<div class="site-info main-container">
		<div
			class="flex flex-col sm:flex-row justify-between items-center mt-18 mb-18 sm:mt-28 sm:mb-28 lg:mt-58 lg:mb-58">
			<nav id="" class="">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'menu-1',
						'menu_id' => 'primary-menu',
						'menu_class' => '!flex !flex-col sm:!items-start !items-center !gap-[40px] !m-0 !list-none [&>li>a]:text-open [&>li>a]:text-[22px] md:[&>li>a]:text-[30px]',
					)
				);
				?>
			</nav>
			<div class="w-fit mt-8 sm:m-0">
				<div class="h-[1px] bg-cream"></div>
				<?php
				$bouton = get_field('footer_cta', 'option');
				if ($bouton):
					$url = $bouton['url'];
					$title = $bouton['title'];
					$target = $bouton['target'] ? $bouton['target'] : '_self';
					?>
					<a href="<?php echo esc_url($url); ?>" target="<?php echo esc_attr($target); ?>"
						class="font-ubuntu inline-flex items-center gap-3 float-right mt-2 text-[25px] md:text-[40px] lg:text-[80px]">

						<?php echo esc_html($title); ?>

						<img src="<?php echo get_template_directory_uri(); ?>/assets/images/arrow-bt.svg" alt=""
							class="w-5 h-5 md:w-7 md:h-7 lg:w-14 lg:h-14">

					</a>
				<?php endif; ?>
			</div>
		</div>
		<?php if (have_rows('footer_reseaux', 'option')): ?>
			<div class="flex justify-center md:justify-end gap-6">
				<?php while (have_rows('footer_reseaux', 'option')):
					the_row(); ?>
					<?php
					$logo = get_sub_field('footer_logos');
					if ($logo):
						?>
						<img src="<?php echo esc_url($logo['url']); ?>" alt="<?php echo esc_attr($logo['alt']); ?>" class="w-fit">
					<?php endif; ?>

				<?php endwhile; ?>
			</div>
		<?php endif; ?>
		<div class="h-[1px] bg-cream mt-5 mb-5"></div>
		<div class="flex flex-col-reverse sm:flex-row sm:justify-between">
			<p class="site-title">
							<a class="flex items-center font-open text-lg font-light text-cream"
								href="<?php echo esc_url(home_url('/')); ?>" rel="footer">
								<img src="<?php echo get_template_directory_uri(); ?>/assets/images/logo-nav-lp.svg"
									alt="Louns Parron" />
								Louna Parron  <?php echo date('Y'); ?>
							</a>
						</p>
			<nav class="footer-nav">
				<?php
				wp_nav_menu(array(
					'theme_location' => 'menu-2',
					'menu_class' => '!list-none flex gap-8 !m-0 font-open text-lg font-light',
					'container' => false,
				));
				?>
			</nav>
		</div>
	</div><!-- .site-info -->
</footer><!-- #colophon -->
</div><!-- #page -->

<?php wp_footer(); ?>

</body>

</html>