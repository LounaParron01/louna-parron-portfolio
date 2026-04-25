<?php
/*
Template Name: Services
*/
get_header();
?>

<main id="primary" class="main-container">
    <div class="hero md:mt-34 md:mb-34 xl:mt-52 xl:mb-52 flex md:gap-12 flex-col-reverse md:flex-row justify-between">
        <?php
        $h2 = get_field('services_h2');
        $description = get_field('services_description');
        $bouton = get_field('services_hero_bt');
        $titre_part_1 = get_field('services_titre_1');
        $titre_part_2 = get_field('services_titre_2');
        ?>
        <div class="hero__content md:max-w-[375px] lg:max-w-[491px]">
            <?php if ($h2): ?>
                <h2 class="font-normal text-2xl xl:text-[40px] mb-2 md:mb-0">
                    <?php echo esc_html($h2); ?>
                </h2>
            <?php endif; ?>
            <?php if ($description): ?>
                <div class="font-light text-lg [&>p]:!text-grey  md:text-base xl:text-lg">
                    <?php echo wp_kses_post($description); ?>
                </div>
            <?php endif; ?>
            <div class="mt-8 md:mt-0">
                <div class="w-full h-[1px] bg-cream"></div>
                <?php if ($bouton):
                    $url = $bouton['url'];
                    $title = $bouton['title'];
                    $target = $bouton['target'] ? $bouton['target'] : '_self';
                    ?>
                    <a href="<?php echo esc_url($url); ?>" target="<?php echo esc_attr($target); ?>"
                        class="text-lgfont-ubuntu inline-flex items-center gap-3 float-right mt-2 md:text-body lg:text-[20px]">
                        <?php echo esc_html($title); ?>
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/arrow-bt.svg" alt=""
                            class="w-4 h-4">
                    </a>
                <?php endif; ?>
            </div>
        </div>
        <div class="hero__visual lg:max-w-[612px] leading-none flex justify-center mt-9 mb-11 md:mt-0 mb:mb-11">
            <!-- ton SVG / visuel -->
            <h1 class="!font-ubuntu font-normal !m-0 flex flex-col">
                <?php if ($titre_part_1): ?>
                    <span class="text-[42px] md:text-[80px] lg:text-[140px]">
                        <?php echo esc_html($titre_part_1); ?>
                    </span>
                <?php endif; ?>
                <?php if ($titre_part_2): ?>
                    <span class="text-[42px] md:text-[80px] lg:text-[140px]">
                        <?php echo esc_html($titre_part_2); ?>
                    </span>
                <?php endif; ?>
            </h1>
        </div>
    </div>
    <?php if (have_rows('services_logos')): ?>
        <div class="flex justify-between mb-12 mt-12">
            <?php while (have_rows('services_logos')):
                the_row(); ?>
                <?php
                $logo = get_sub_field('services_svg_logo');
                if ($logo):
                    ?>
                    <img class="w-[30px] md:w-[60px] box" src="<?php echo esc_url($logo['url']); ?>"
                        alt="<?php echo esc_attr($logo['alt']); ?>">
                <?php endif; ?>
            <?php endwhile; ?>
        </div>
        <div class="services mt-24 ">
            <?php
            $sercicesTitre = get_field('sercices_titre');
            $servicesBouton = get_field('services_bouton');
            ?>
            <?php if ($sercicesTitre): ?>
                <p class="!font-ubuntu font-normal text-[30px] md:text-[40px] text-glow"><?php echo esc_html($sercicesTitre); ?>
                </p>
            <?php endif; ?>
            <?php if (have_rows('services_list')): ?>
                <div class="services-list grid grid-cols-1 gap-6 sm:grid-cols-2 xl:grid-cols-4">
                    <?php while (have_rows('services_list')):
                        the_row();
                        $servicesNumero = get_sub_field('services_numero');
                        $servicesCategories = get_sub_field('services_categories');
                        $servicesDescCat = get_sub_field('services_desc_cat');
                        ?>
                        <div class="single-service xl:max-w-[346px]">
                            <div>
                                <p class="font-ubuntu font-normal text-[22px] !m-0">
                                    <?php echo esc_html($servicesNumero); ?>
                                </p>
                                <div class="w-full h-[1px] bg-cream mt-5 mb-5"></div>
                            </div>
                            <div>
                                <p class="font-ubuntu font-normal text-[22px] !mb-[10px]">
                                    <?php echo esc_html($servicesCategories); ?>
                                </p>
                                <div class="font-open-sans text-lg font-light text-grey h-[100px] [&>*:first-child]:!mt-0 md:mb-5">
                                    <?php echo wp_kses_post($servicesDescCat); ?>
                                </div>
                                <?php if (have_rows('services_sous_cat')): ?>
                                    <ul class="!list-none !m-0">
                                        <?php while (have_rows('services_sous_cat')):
                                            the_row();
                                            $servicesSousCat = get_sub_field('services_sous_cat_2');
                                            ?>
                                            <li class="flex  gap-2 font-open-sans text-lg font-light text-grey">
                                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/list-moon.svg" alt=""
                                                    class="">
                                                <span><?php echo esc_html($servicesSousCat); ?></span>
                                            </li>
                                        <?php endwhile; ?>
                                    </ul>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php endif; ?>
            <div class="flex justify-center mt-14 md:mt-24 xl:mt-48">
                <?php if ($servicesBouton): ?>
                    <a class="btn-primary" href="<?php echo esc_url($servicesBouton['url']); ?>"
                        target="<?php echo esc_attr($servicesBouton['target'] ?: '_self'); ?>">
                        <?php echo esc_html($servicesBouton['title']); ?>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
    <section class="mt-28 md:mt-48">
        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/titre-about.png'); ?>"
            alt="A propos" class="w-[50%] md:w-[70%] lg:w-auto">
        <div class="flex flex-col gap-6 md:flex-row md:justify-between mt-8 md:mt-0">
            <div class="md:w-1/2 flex flex-col justify-center">
                <?php if ($h3 = get_field('apropos_h3')): ?>
                    <h3 class="font-ubuntu text-2xl xl:text-[40px]">
                        <?php echo esc_html($h3); ?>
                    </h3>
                <?php endif; ?>
                <?php if ($desc = get_field('apropos_description')): ?>
                    <div class="font-light text-lg md:text-base xl:text-lg [&>p]:!text-grey mt-2">
                        <?php echo wp_kses_post($desc); ?>
                    </div>
                <?php endif; ?>
            </div>
            <div class="md:w-1/2 md:flex md:justify-end">
                <?php if ($img = get_field('apropos_image')): ?>
                        <img class="w-full" src="<?php echo esc_url($img['url']); ?>" alt="<?php echo esc_attr($img['alt']); ?>">
                <?php endif; ?>
            </div>
        </div>
    </section>
</main>
<?php
get_footer();
?>