<?php
get_header();
?>

<main id="primary" class="main-container">
    <?php if (have_posts()): ?>
        <?php while (have_posts()):
            the_post(); ?>
            <div class="hero md:mt-52 md:mb-52 flex md:gap-12 flex-col-reverse md:flex-row justify-between">
                <?php
                $h2 = get_field('h_h2');
                $description = get_field('h_description');
                $bouton = get_field('h_bouton');
                $titre_part_1 = get_field('h_titre_part_1');
                $titre_part_2 = get_field('h_titre_part_2');
                $titre_part_3 = get_field('h_titre_part_3');
                ?>
                <h1 class="sr-only">
                    <?php esc_html_e('Louna Parron', 'louna-parron-portfolio'); ?>
                </h1>
                <div class="hero__content md:max-w-[375px] lg:max-w-[475px]">
<?php if ($h2): ?>
    <h2 class="mb-4 last:mb-0 font-normal text-2xl xl:text-[40px]">
        <?php echo esc_html($h2); ?>
    </h2>
<?php endif; ?>
                    <?php if ($description): ?>
                        <div class="font-light text-lg [&>p]:!text-grey  md:text-base xl:text-lg">
                            <?php echo wp_kses_post($description); ?>
                        </div>
                    <?php endif; ?>
                    <div>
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
                <div class="flex justify-center md:hidden"> <img
                        src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/home-title.svg'); ?>"
                        alt="Louna Parron"> </div>
                <div class="hero__visual hidden md:block -mt-10">
                    <!-- ton SVG / visuel -->
                    <p class="!font-ubuntu font-normal !m-0 leading-[0.5]">
                        <span class="flex items-center text-[170px]">
                            <?php if ($titre_part_1): ?>
                                <span>
                                    <?php echo esc_html($titre_part_1); ?>
                                </span>
                            <?php endif; ?>
                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/moon-home.svg'); ?>"
                                alt="O" class="-ml-14">

                            <?php if ($titre_part_2): ?>
                                <span class="text-[170px] -ml-14">
                                    <?php echo esc_html($titre_part_2); ?>
                                </span>
                            <?php endif; ?>
                        </span>
                        <?php if ($titre_part_3): ?>
                            <span class="block text-[140px]">
                                <?php echo esc_html($titre_part_3); ?>
                            </span>
                        <?php endif; ?>
                    </p>
                </div>
            </div>
            <section class="relative left-1/2 right-1/2 w-screen -translate-x-1/2 overflow-hidden mt-12 mb-12 md:m-0 ">
                <div class="js-marquee overflow-hidden w-full">
                    <div class="js-marquee-track flex w-max flex-nowrap gap-12 items-center">

                        <span
                            class="flex items-center shrink-0 whitespace-nowrap font-ubuntu font-normal text-[40px] md:text-[80px] gap-2">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/moon-droite.svg" alt=""
                                class="ml-2 mr-2">
                            BE WILD, CREATIVE &amp; COOL
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/moon-gauche.svg" alt=""
                                class="ml-2 mr-2">
                        </span>

                        <span
                            class="flex items-center shrink-0 whitespace-nowrap font-ubuntu font-normal text-[40px] md:text-[80px] gap-2">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/moon-droite.svg" alt=""
                                class="ml-2 mr-2">
                            BE WILD, CREATIVE &amp; COOL
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/moon-gauche.svg" alt=""
                                class="ml-2 mr-2">
                        </span>

                        <!-- duplication pour loop -->
                        <span aria-hidden="true"
                            class="flex items-center shrink-0 whitespace-nowrap font-ubuntu font-normal text-[40px] md:text-[80px] gap-2">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/moon-droite.svg" alt=""
                                class="ml-2 mr-2">
                            BE WILD, CREATIVE &amp; COOL
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/moon-gauche.svg" alt=""
                                class="ml-2 mr-2">
                        </span>

                        <span aria-hidden="true"
                            class="flex items-center shrink-0 whitespace-nowrap font-ubuntu font-normal text-[40px] md:text-[80px] gap-2">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/moon-droite.svg" alt=""
                                class="ml-2 mr-2">
                            BE WILD, CREATIVE &amp; COOL
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/moon-gauche.svg" alt=""
                                class="ml-2 mr-2">
                        </span>
                    </div>
                </div>
            </section>
            <section class="home-services md:mt-52">
                <div>
                    <?php
                        $serviceTitle = get_field('home_services_title');
                        $serviceDescription = get_field('home_services_desc');
                        $ServiceDesc = get_field('home_sevices_pt_desc');
                        ?>
                    <?php if ($serviceTitle): ?>
                        <h2 class="text-glow md:text-[40px] font-ubuntu font-normal mb-7">
                            <?php echo esc_html($serviceTitle); ?>
                        </h2>
                    <?php endif; ?>
                    <?php if ($serviceDescription): ?>
                        <p class="md:text-[40px] font-ubuntu font-normal !mb-2">
                            <?php echo esc_html($serviceDescription); ?>
                        </p>
                    <?php endif; ?>
                    <?php if ($ServiceDesc): ?>
                        <p class="text-lg font-light font-open-sans !mb-0 !text-grey">
                            <?php echo esc_html($ServiceDesc); ?>
                        </p>
                    <?php endif; ?>
                </div>
            </section>






            <?php
$citations = [
    get_field('home_citation_1'),
    get_field('home_citation_2'),
    get_field('home_citation_3'),
];

$services = get_field('home_service_rpt');
$services_link = get_field('home_bt_services');
?>

<section class="home-services main-container pl-0 pr-0">

    <div class="home-services-frame">

        <!-- Citations fixes -->
        <div class="home-services-citations">
            <?php foreach ($citations as $citation) : ?>
                <?php if ($citation) : ?>
                    <p class="home-services-citation">
                        <?php echo esc_html($citation); ?>
                    </p>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>

        <!-- Fenêtre de défilement -->
        <div class="home-services-window" data-services-marquee>

            <?php if ($services) : ?>
                <div class="home-services-track">

                    <ul class="home-services-list">
                        <?php foreach ($services as $service) :
                            $icon = $service['home_service_svg'] ?? null;
                            $title = $service['home_title_list'] ?? '';
                            $examples = $service['home_exp_services'] ?? [];

                            // Accepte les formats ACF : tableau, ID ou URL.
                            $icon_url = '';

                            if (is_array($icon)) {
                                $icon_url = $icon['url'] ?? '';
                            } elseif (is_numeric($icon)) {
                                $icon_url = wp_get_attachment_url((int) $icon);
                            } elseif (is_string($icon)) {
                                $icon_url = $icon;
                            }
                            ?>

                            <li class="home-services-item">

                                <?php if ($icon_url) : ?>
                                    <div class="home-services-icon">
                                        <img
                                            src="<?php echo esc_url($icon_url); ?>"
                                            alt=""
                                            width="72"
                                            height="72"
                                        >
                                    </div>
                                <?php endif; ?>

                                <div class="home-services-content">
                                    <?php if ($title): ?>
                                        <p class="home-services-title">
                                        <?php echo esc_html($title); ?>
                                        </p>
                                    <?php endif; ?>

                                    <?php if ($examples) : ?>
                                        <ul class="home-services-examples">
                                            <?php foreach ($examples as $example) : ?>
                                                <?php if (!empty($example['home_nom_service'])) : ?>
                                                    <li>
                                                        <?php
                                                        echo esc_html(
                                                            $example['home_nom_service']
                                                        );
                                                        ?>
                                                    </li>
                                                <?php endif; ?>
                                            <?php endforeach; ?>
                                        </ul>
                                    <?php endif; ?>
                                </div>

                            </li>

                        <?php endforeach; ?>
                    </ul>

                </div>
            <?php endif; ?>

        </div>

    </div>

    <?php if (is_array($services_link) && !empty($services_link['url'])) :
        $target = !empty($services_link['target'])
            ? $services_link['target']
            : '_self';
        ?>
       <div class="home-services-footer">
    <div class="home-services-cta">
        <a
            class="hero-cta mt-2 inline-flex items-center gap-3 font-ubuntu text-lg md:text-body lg:text-[20px]"
            href="<?php echo esc_url($services_link['url']); ?>"
            target="<?php echo esc_attr($target); ?>"
            <?php if ($target === '_blank') : ?>
                rel="noopener noreferrer"
            <?php endif; ?>
        >
            <span class="hero-cta__label">
                <?php echo esc_html($services_link['title'] ?: 'Voir les services'); ?>
            </span>

            <img
                src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/arrow-bt.svg'); ?>"
                alt=""
                class="h-4 w-4"
            >
        </a>
    </div>
</div>
    <?php endif; ?>
</section>
        <?php endwhile; ?>
    <?php endif; ?>

    <?php
$home_projects = new WP_Query([
    'post_type'      => 'projets',
    'post_status'    => 'publish',
    'posts_per_page' => 3,
    'orderby'        => 'date',
    'order'          => 'DESC',
    'no_found_rows'  => true,
]);

if ($home_projects->posts) :
    $projects_page = get_page_by_path('projets');
    $projects_url = $projects_page
        ? get_permalink($projects_page)
        : home_url('/projets/');
    ?>

    <section class="home-projects" aria-labelledby="home-projects-title">
        <h2 id="home-projects-title" class="sr-only">
            <?php esc_html_e('Projets', 'louna-parron-portfolio'); ?>
        </h2>
        
        <div class="home-projects__heading text-cream" aria-hidden="true">
            <span class="home-projects__wordmark">
                <span>PR</span>
                <img src="<?php echo esc_url(get_theme_file_uri('/assets/images/moon-projets.svg')); ?>" alt="">
                <span>JETS</span>
            </span>
        </div>

        <ul class="home-projects__list">
            <?php foreach ($home_projects->posts as $home_project) : ?>
                <?php
                $project_id = $home_project->ID;
                $project_terms = get_the_terms($project_id, 'type_projet');
                $project_categories = $project_terms && !is_wp_error($project_terms)
                    ? implode(' · ', wp_list_pluck($project_terms, 'name'))
                    : '';
                ?>

                <li class="home-projects__item">
                    <a class="home-projects__link" href="<?php echo esc_url(get_permalink($project_id)); ?>">
                        <span class="home-projects__name">
                            <?php echo esc_html(get_the_title($project_id)); ?>
                        </span>

                        <span class="home-projects__meta">
                            <?php if ($project_categories) : ?>
                                <span><?php echo esc_html($project_categories); ?></span>
                            <?php endif; ?>

                            <time datetime="<?php echo esc_attr(get_the_date('Y-m-d', $project_id)); ?>">
                                <?php echo esc_html(get_the_date('Y.m', $project_id)); ?>
                            </time>
                        </span>

                        <?php if (has_post_thumbnail($project_id)) : ?>
                            <span class="home-projects__preview" aria-hidden="true">
                                <?php
                                echo get_the_post_thumbnail($project_id, 'medium_large', [
                                    'alt'      => '',
                                    'decoding' => 'async',
                                ]);
                                ?>
                            </span>
                        <?php endif; ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>

        <div class="home-projects__footer">
            <a class="btn-primary" href="<?php echo esc_url($projects_url); ?>">
                Voir tous les projets
            </a>
        </div>
    </section>

<?php endif; ?>


</main>
<?php
get_footer();