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
                <div class="hero__content md:max-w-[375px] lg:max-w-[475px]">
                    <?php if ($h2): ?>
                        <h2 class="font-normal text-2xl xl:text-[40px]">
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
                                class="text-lg font-ubuntu inline-flex items-center gap-3 float-right mt-2 md:text-body lg:text-[20px]">
                                <?php echo esc_html($title); ?>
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
                    <h1 class="!font-ubuntu font-normal !m-0 leading-[0.5]">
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
                    </h1>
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
                        <h3 class="text-glow md:text-[40px] font-ubuntu font-normal mb-7">
                            <?php echo esc_html($serviceTitle); ?>
                        </h3>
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
        <?php endwhile; ?>
    <?php endif; ?>
</main>
<?php
get_footer();