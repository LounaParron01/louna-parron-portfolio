<?php
/**
 * Template Name: Contact
 */

get_header();

$contact_h1 = get_field('contact_h1');
$contact_description = get_field('contact_description');
$contact_appel = get_field('contact_appel');
$contact_text_bt = get_field('contact_text_bt');
?>

<main class="main-container js-site-main" data-no-footer-curtain>
    <div class="my-12 grid gap-y-10 lg:my-24 lg:grid-cols-[2fr_3fr] lg:grid-rows-[auto_1fr] lg:gap-x-16 lg:gap-y-8">
        <header class="lg:col-start-1 lg:row-start-1">
            <h1 class="!m-0 !font-ubuntu !text-[clamp(2.5rem,5vw,5rem)] uppercase leading-none">
                <?php echo esc_html($contact_h1 ?: 'Parlons de votre projet'); ?>
            </h1>

            <div class="mt-5 flex items-center gap-5 lg:block">
                <?php if ($contact_description): ?>
                    <p class="!m-0 font-open-sans text-lg font-light !text-grey">
                        <?php echo esc_html($contact_description); ?>
                    </p>
                <?php endif; ?>

                <img
                    src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/contact-moon.svg'); ?>"
                    alt=""
                    class="ml-auto w-20 shrink-0 lg:mx-auto lg:mt-8 lg:w-52"
                >
            </div>
        </header>

        <section
            class="contact-form min-w-0 border-t border-cream/60 pt-6 lg:col-start-2 lg:row-span-2 lg:row-start-1"
            aria-label="<?php esc_attr_e('Formulaire de contact', 'louna-parron-portfolio'); ?>"
        >
            <?php echo do_shortcode('[fluentform id="3"]'); ?>
        </section>

        <?php if (!empty($contact_appel['url'])): ?>
            <aside class="border-t border-cream/60 pt-6 lg:col-start-1 lg:row-start-2 lg:self-start lg:border-0 lg:pt-0 lg:text-center">
                <?php if ($contact_text_bt): ?>
    <p class="mb-4 font-open-sans text-lg">
        <?php echo esc_html($contact_text_bt); ?>
    </p>
<?php endif; ?>
                <a
                    class="btn-primary"
                    href="<?php echo esc_url($contact_appel['url']); ?>"
                    target="<?php echo esc_attr($contact_appel['target'] ?: '_self'); ?>"
                    <?php if (($contact_appel['target'] ?? '') === '_blank'): ?>
                        rel="noopener noreferrer"
                    <?php endif; ?>
                >
                    <?php echo esc_html($contact_appel['title'] ?: 'Réserver un appel'); ?>
                </a>
            </aside>
        <?php endif; ?>
    </div>
</main>

<?php get_footer(); ?>