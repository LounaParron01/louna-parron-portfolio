<?php
/**
 * Footer du site.
 *
 * @package louna-parron-portfolio
 */

$footer_cta = get_field('footer_cta', 'option');

$footer_cta_url = is_array($footer_cta)
	? ($footer_cta['url'] ?? '')
	: '';

$footer_cta_title = is_array($footer_cta)
	? ($footer_cta['title'] ?? '')
	: '';

$footer_cta_target = is_array($footer_cta)
	? (!empty($footer_cta['target']) ? $footer_cta['target'] : '_self')
	: '_self';

$theme_uri = get_template_directory_uri();
?>

<footer id="colophon" class="site-footer mt-26">
	<div class="footer-reveal">
		<div class="site-info main-container">

			<!-- Menu principal et appel à l’action -->
			<div class="footer-main flex flex-col items-center justify-between gap-10 py-18 sm:flex-row sm:pt-18 sm:pb-12 lg:pt-24 lg:pb-16">

				<?php if (has_nav_menu('menu-1')) : ?>
					<nav aria-label="Navigation du pied de page">
						<?php
						wp_nav_menu(
							array(
								'theme_location' => 'menu-1',
								'menu_id'        => 'footer-primary-menu',
								'container'      => false,
								'fallback_cb'    => false,
								'menu_class'     => '!m-0 !flex !list-none !flex-col !items-center !gap-[40px] sm:!items-start [&>li>a]:font-open [&>li>a]:text-[22px] md:[&>li>a]:text-[30px]',
							)
						);
						?>
					</nav>
				<?php endif; ?>

				<?php if ($footer_cta_url && $footer_cta_title) : ?>
					<div class="w-fit max-w-full">
						<a
							href="<?php echo esc_url($footer_cta_url); ?>"
							target="<?php echo esc_attr($footer_cta_target); ?>"
							<?php if ($footer_cta_target === '_blank') : ?>
								rel="noopener noreferrer"
							<?php endif; ?>
							class="footer-cta hero-cta inline-flex items-center gap-3 border-t border-cream pt-2 font-ubuntu text-[25px] md:text-[40px] lg:text-[80px]"
						>
							<span class="hero-cta__label">
								<?php echo esc_html($footer_cta_title); ?>
							</span>

							<img
								src="<?php echo esc_url($theme_uri . '/assets/images/arrow-bt.svg'); ?>"
								alt=""
								aria-hidden="true"
								class="h-5 w-5 shrink-0 md:h-7 md:w-7 lg:h-14 lg:w-14"
							>
						</a>
					</div>
				<?php endif; ?>

			</div>

			<!-- Réseaux sociaux -->
<?php if (have_rows('footer_reseaux', 'option')) : ?>
    <div class="flex flex-wrap items-center justify-center gap-6 md:justify-end">

        <?php while (have_rows('footer_reseaux', 'option')) : the_row(); ?>
            <?php
            $logo = get_sub_field('footer_logos');
            $link = get_sub_field('footer_lien');

            $logo_url = '';
            $logo_alt = '';

            if (is_array($logo)) {
                $logo_url = $logo['url'] ?? '';
                $logo_alt = $logo['alt'] ?? '';
            } elseif (is_numeric($logo)) {
                $logo_url = wp_get_attachment_url((int) $logo);
                $logo_alt = get_post_meta((int) $logo, '_wp_attachment_image_alt', true);
            } elseif (is_string($logo)) {
                $logo_url = $logo;
            }

            $link_url = is_array($link) ? ($link['url'] ?? '') : $link;
            $link_title = is_array($link) ? trim($link['title'] ?? '') : '';
            $opens_new_tab = is_array($link) && ($link['target'] ?? '') === '_blank';

            if (!$logo_url || !$link_url) {
                continue;
            }

            $label = $link_title ?: ($logo_alt ?: 'Réseau social');
            ?>

            <a
                class="footer-social-link"
                href="<?php echo esc_url($link_url); ?>"
                <?php if ($opens_new_tab) : ?>
                    target="_blank" rel="noopener noreferrer"
                <?php endif; ?>
            >
                <img
                    src="<?php echo esc_url($logo_url); ?>"
                    alt="<?php echo esc_attr($label); ?>"
                    class="h-auto w-auto max-w-full"
                >
            </a>
        <?php endwhile; ?>

    </div>
<?php endif; ?>

			<!-- Bas du footer -->
			<div class="mt-5 flex flex-col-reverse gap-6 border-t border-cream py-5 sm:flex-row sm:items-center sm:justify-between">

				<p class="site-title !m-0">
					<a
						href="<?php echo esc_url(home_url('/')); ?>"
						rel="home"
						class="flex items-center gap-2 font-open text-lg font-light text-cream"
					>
						<img
							src="<?php echo esc_url($theme_uri . '/assets/images/logo-nav-lp.svg'); ?>"
							alt=""
							aria-hidden="true"
						>

						<span>
							Louna Parron &copy; <?php echo esc_html(wp_date('Y')); ?>
						</span>
					</a>
				</p>

				<?php if (has_nav_menu('menu-2')) : ?>
					<nav class="footer-nav" aria-label="Informations légales">
						<?php
						wp_nav_menu(
							array(
								'theme_location' => 'menu-2',
								'menu_id'        => 'footer-legal-menu',
								'container'      => false,
								'fallback_cb'    => false,
								'menu_class'     => '!m-0 flex !list-none flex-wrap gap-x-8 gap-y-3 font-open text-lg font-light',
							)
						);
						?>
					</nav>
				<?php endif; ?>

			</div>

		</div><!-- .site-info -->
	</div><!-- .footer-reveal -->

</footer><!-- #colophon -->

</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>