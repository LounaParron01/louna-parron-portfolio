<?php
/**
 * Template Name: Contact
 */

get_header(); ?>
<main class="main-container js-site-main">
    <?php
    $contactH1 = get_field('contact_h1');
    $contactDescription = get_field('contact_description');
    $contactBoutonAppel = get_field('contact_appel');
    $contactBoutonMail = get_field('contact_message');
    ?>

    <section class="mt-29 mb-29">
        <div class="flex flex-col items-center text-center">
            <?php if ($contactDescription): ?>
                <div class="font-open-sans text-lg font-light text-glow">
                    <?php echo wp_kses_post($contactDescription); ?>
                </div>
            <?php endif; ?>
            <?php if ($contactH1): ?>
                <h1 class="!font-ubuntu md:!text-[80px] !m-0">
                    <?php echo esc_html($contactH1); ?>
                </h1>
            <?php endif; ?>
            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/contact-moon.svg'); ?>"
                alt="moon" class="w-fit">
        </div>
        <div>
            <?php if ($contactBoutonAppel || $contactBoutonMail): ?>
                <div class="mt-10 flex flex-col gap-4 sm:flex-row justify-center">
                    <?php if ($contactBoutonAppel): ?>
                        <a href="<?php echo esc_url($contactBoutonAppel['url']); ?>"
                            target="<?php echo esc_attr($contactBoutonAppel['target'] ?: '_self'); ?>" class="btn-primary">
                            <?php echo esc_html($contactBoutonAppel['title']); ?>
                        </a>
                    <?php endif; ?>
                    <?php if ($contactBoutonMail): ?>
                        <a href="<?php echo esc_url($contactBoutonMail['url']); ?>"
                            target="<?php echo esc_attr($contactBoutonMail['target'] ?: '_self'); ?>" class="btn-primary">
                            <?php echo esc_html($contactBoutonMail['title']); ?>
                        </a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>
    <?php if (have_rows('contact_reseau')): ?>
        <div class="flex justify-center gap-6">
            <?php while (have_rows('contact_reseau')):
                the_row(); ?>
                <?php
                $logo = get_sub_field('contact_logos');
                if ($logo):
                    ?>
                    <img src="<?php echo esc_url($logo['url']); ?>" alt="<?php echo esc_attr($logo['alt']); ?>" class="w-fit">
                <?php endif; ?>
            <?php endwhile; ?>
        </div>
    <?php endif; ?>
</main>
<?php
get_footer();
?>