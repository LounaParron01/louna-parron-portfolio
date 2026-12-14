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
            <p class="font-normal text-2xl xl:text-[40px] mb-2 md:mb-0">
                <?php echo esc_html($h2); ?>
            </p>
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
                        class="hero-cta text-lg font-ubuntu inline-flex items-center gap-3 float-right mt-2 md:text-body lg:text-[20px]">
                        <span class="hero-cta__label"><?php echo esc_html($title); ?></span>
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
    <?php endif; ?>
    <div class="services mt-24 ">
        <?php
        $services_titre = get_field('sercices_titre');
        $services_bouton = get_field('services_bouton');
        $services_target = $services_bouton['target'] ?? '_self';
        $services_cta_affiche = false;
        ?>

        <?php if (have_rows('services_list')): ?>
            <section class="services my-24 md:my-32">
                <?php if ($services_titre): ?>
                    <h2 class="mb-8 !font-ubuntu text-[30px] font-normal text-glow md:mb-12 md:text-[40px]">
                        <?php echo esc_html($services_titre); ?>
                    </h2>
                <?php endif; ?>

                <div class="services-list grid grid-cols-1 items-stretch gap-x-8 gap-y-10 sm:grid-cols-2 xl:grid-cols-4">
                    <?php while (have_rows('services_list')):
                        the_row();

                        $numero = get_sub_field('services_numero');
                        $categorie = get_sub_field('services_categories');
                        $description = get_sub_field('services_desc_cat');
                        $mise_en_avant = get_sub_field('services_mise_en_avant');
                        ?>

                        <article
                            class="single-service flex min-w-0 flex-col px-4 py-4<?php echo $mise_en_avant ? ' bg-cream/[0.07]' : ''; ?>">
                            <?php if ($numero): ?>
                                <p class="!m-0 pb-2 font-ubuntu text-base" aria-hidden="true">
                                    <?php echo esc_html($numero); ?>
                                </p>
                            <?php endif; ?>

                            <div class="border-t border-cream/70 pt-3">
                                <?php if ($categorie): ?>
                                    <h3 class="!m-0 !font-ubuntu text-2xl font-normal">
                                        <?php echo esc_html($categorie); ?>
                                    </h3>
                                <?php endif; ?>

                                <?php if ($description): ?>
                                    <div
                                        class="mt-2 text-base font-light leading-relaxed text-grey xl:min-h-[4.5rem] [&>p]:!m-0 [&>p]:!text-grey">
                                        <?php echo wp_kses_post($description); ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <?php if (have_rows('services_sous_cat')): ?>
                                <ul class="!m-0 !mt-4 grid !list-none gap-2 !p-0">
                                    <?php while (have_rows('services_sous_cat')):
                                        the_row();
                                        $sous_categorie = get_sub_field('services_sous_cat_2');

                                        if (!$sous_categorie) {
                                            continue;
                                        }
                                        ?>
                                        <li class="flex items-start gap-2.5 text-base leading-relaxed text-cream">
                                            <img src="<?php echo esc_url(get_theme_file_uri('/assets/images/list-moon.svg')); ?>" alt=""
                                                class="mt-0.5 size-5 shrink-0">
                                            <span>
                                                <?php echo esc_html($sous_categorie); ?>
                                            </span>
                                        </li>
                                    <?php endwhile; ?>
                                </ul>
                            <?php endif; ?>

                            <?php if ($mise_en_avant && !$services_cta_affiche && !empty($services_bouton['url'])): ?>
                                <div class="mt-auto pt-6">
                                    <a class="hero-cta inline-flex items-center gap-3 border-b border-cream/70 pb-1 font-ubuntu"
                                        href="<?php echo esc_url($services_bouton['url']); ?>"
                                        target="<?php echo esc_attr($services_target); ?>" <?php if ($services_target === '_blank'): ?>rel="noopener noreferrer"
                                        <?php endif; ?>
                                        >
                                        <span class="hero-cta__label">
                                            <?php echo esc_html($services_bouton['title']); ?>
                                        </span>
                                        <img src="<?php echo esc_url(get_theme_file_uri('/assets/images/arrow-bt.svg')); ?>" alt=""
                                            class="size-4 shrink-0">
                                    </a>
                                </div>
                                <?php $services_cta_affiche = true; ?>
                            <?php endif; ?>
                        </article>
                    <?php endwhile; ?>
                </div>

                <?php if (!$services_cta_affiche && !empty($services_bouton['url'])): ?>
                    <div class="mt-10 flex justify-center">
                        <a class="btn-primary" href="<?php echo esc_url($services_bouton['url']); ?>"
                            target="<?php echo esc_attr($services_target); ?>" <?php if ($services_target === '_blank'): ?>rel="noopener noreferrer"
                            <?php endif; ?>
                            >
                            <?php echo esc_html($services_bouton['title']); ?>
                        </a>
                    </div>
                <?php endif; ?>
            </section>
        <?php endif; ?>
    </div>
    <?php
    $apropos_titre = get_field('apropos_titre') ?: __('À propos', 'louna-parron-portfolio');
    $apropos_nom = get_field('apropos_nom');
    $apropos_h3 = get_field('apropos_h3');
    $apropos_description = get_field('apropos_description');
    $apropos_portrait = get_field('apropos_image');
    $apropos_paysage = get_field('apropos_paysage');

    $portrait_id = $apropos_portrait['ID'] ?? 0;
    $paysage_id = $apropos_paysage['ID'] ?? 0;
    $titre_avec_lunes = preg_match('/^à propos$/iu', trim($apropos_titre)) === 1;
    ?>
    
    <section class="my-28 md:my-40" aria-labelledby="apropos-titre">
        <div class="grid items-start gap-8 xl:grid-cols-[minmax(0,0.9fr)_minmax(0,1.1fr)] xl:gap-12">
            <div class="min-w-0">
                <h2 id="apropos-titre" aria-label="<?php echo esc_attr($apropos_titre); ?>" class="!m-0 !font-ubuntu text-[clamp(2rem,4.6vw,5.75rem)] font-normal uppercase leading-none">
                    <?php
                    if ($titre_avec_lunes):
                        $fragments = preg_split('/(o)/i', $apropos_titre, -1, PREG_SPLIT_DELIM_CAPTURE);

                        foreach ($fragments as $fragment):
                            if (strcasecmp($fragment, 'o') === 0):
                                ?><span
                                    class="relative inline text-transparent before:absolute before:left-1/2 before:top-1/2 before:size-[0.78em] before:-translate-x-1/2 before:-translate-y-1/2 before:rounded-full before:border before:border-cream/70 before:bg-dark before:shadow-[0_0_0.28em_rgba(238,237,231,0.75)] before:content-['']"><?php echo esc_html($fragment); ?></span><?php
                            else:
                                echo esc_html($fragment);
                            endif;
                        endforeach;
                    else:
                        echo esc_html($apropos_titre);
                    endif;
                    ?>
                </h2>
    
                <?php if ($apropos_nom): ?>
                    <div class="mt-7 flex items-center gap-4 md:mt-9">
                        <p class="!m-0 font-ubuntu text-sm uppercase tracking-[0.22em]">
                            <?php echo esc_html($apropos_nom); ?>
                        </p>
                        <span class="h-px flex-1 bg-cream/60" aria-hidden="true"></span>
                    </div>
                <?php endif; ?>
    
                <?php if ($apropos_h3): ?>
                    <h3 class="!mb-0 mt-6 !font-ubuntu text-[clamp(2rem,4vw,3.5rem)] font-normal leading-tight">
                        <?php echo esc_html($apropos_h3); ?>
                    </h3>
                <?php endif; ?>
    
                <?php if ($apropos_description): ?>
                    <div class="mt-4 max-w-prose font-open text-base font-light leading-relaxed md:text-lg [&>p]:!text-grey">
                        <?php echo wp_kses_post($apropos_description); ?>
                    </div>
                <?php endif; ?>
            </div>
    
        <?php if ($portrait_id || $paysage_id): ?>
            <div class="relative mx-auto w-full min-w-0 max-w-[36rem] xl:max-w-none">
                <?php if ($portrait_id): ?>
                    <div
                        class="aspect-[4/5] max-w-md overflow-hidden<?php echo $paysage_id ? ' w-[76%] sm:w-[70%] xl:w-[68%]' : ' mx-auto w-full'; ?>">
                        <?php
                        echo wp_get_attachment_image(
                            $portrait_id,
                            'large',
                            false,
                            ['class' => 'h-full w-full object-cover grayscale']
                        );
                        ?>
                    </div>
                <?php endif; ?>
        
                <?php if ($paysage_id): ?>
                    <?php
                    $paysage_position = $portrait_id
                        ? ' absolute bottom-0 right-0 w-[52%] max-w-[21rem] xl:w-[56%]'
                        : ' mx-auto w-full max-w-[21rem]';
                    ?>
                    <figure class="!m-0<?php echo esc_attr($paysage_position); ?>">
                        <div class="aspect-video overflow-hidden border border-cream/70">
                            <?php
                            echo wp_get_attachment_image(
                                $paysage_id,
                                'large',
                                false,
                                ['class' => 'h-full w-full object-cover grayscale']
                            );
                            ?>
                        </div>
                    </figure>
                <?php endif; ?>
            </div>
        <?php endif; ?>
        </div>
    
        <?php if (have_rows('apropos_parcours')): ?>
            <ol class="!m-0 !mt-10 grid !list-none gap-6 !p-0 md:!mt-14 md:grid-cols-3">
                <?php while (have_rows('apropos_parcours')):
                    the_row();

                    $parcours_titre = get_sub_field('parcours_titre');
                    $parcours_description = get_sub_field('parcours_description');
                    ?>
                    <li
                        class="relative border-t border-cream/60 pt-4 md:before:absolute md:before:-top-1.5 md:before:left-0 md:before:size-3 md:before:rounded-full md:before:border md:before:border-cream md:before:bg-dark">
                        <?php if ($parcours_titre): ?>
                            <p class="!m-0 font-ubuntu text-xl md:text-2xl">
                                <?php echo esc_html($parcours_titre); ?>
                            </p>
                        <?php endif; ?>
    
                        <?php if ($parcours_description): ?>
                            <p class="!mb-0 !mt-1 font-open text-sm !text-grey md:text-base">
                                <?php echo esc_html($parcours_description); ?>
                            </p>
                        <?php endif; ?>
                    </li>
                <?php endwhile; ?>
            </ol>
        <?php endif; ?>
    </section>
</main>
<?php
get_footer();
?>