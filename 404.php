<?php
/**
 * Template de la page 404.
 *
 * @package louna-parron-portfolio
 */

get_header();
?>

<main id="primary" class="main-container js-site-main" data-no-footer-curtain>
    <section
        class="mx-auto flex min-h-[65svh] max-w-3xl flex-col items-center justify-center py-16 text-center md:py-24"
        aria-labelledby="error-title"
    >
        <div
            class="mb-6 flex items-center justify-center gap-1 font-ubuntu text-cream sm:gap-3"
            aria-hidden="true"
        >
            <span class="text-[clamp(4rem,13vw,9rem)] leading-none">4</span>

            <img
                src="<?php echo esc_url(get_theme_file_uri('/assets/images/contact-moon.svg')); ?>"
                alt=""
                class="w-[clamp(5rem,15vw,11rem)]"
            >

            <span class="text-[clamp(4rem,13vw,9rem)] leading-none">4</span>
        </div>

        <h1 id="error-title" class="!m-0 !font-ubuntu !text-3xl md:!text-5xl">
            <?php esc_html_e('Page introuvable', 'louna-parron-portfolio'); ?>
        </h1>

        <p class="mt-4 max-w-md font-open text-base !text-grey md:text-lg">
            <?php esc_html_e('Cette page a peut-être été déplacée ou supprimée.', 'louna-parron-portfolio'); ?>
        </p>

        <div class="mt-6 flex flex-col items-center gap-5 sm:flex-row">
            <a class="btn-primary" href="<?php echo esc_url(home_url('/')); ?>">
                <?php esc_html_e('Retour à l’accueil', 'louna-parron-portfolio'); ?>
            </a>

            <a
                class="hero-cta inline-flex items-center gap-2"
                href="<?php echo esc_url(home_url('/projets/')); ?>"
            >
                <span class="hero-cta__label">
                    <?php esc_html_e('Voir les projets', 'louna-parron-portfolio'); ?>
                </span>
                <img
                    src="<?php echo esc_url(get_theme_file_uri('/assets/images/arrow-bt.svg')); ?>"
                    alt=""
                    class="h-4 w-4"
                >
            </a>
        </div>
    </section>
</main>

<?php get_footer(); ?>