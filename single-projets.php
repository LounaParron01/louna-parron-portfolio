<?php
get_header();
?>
<?php if (have_posts()):
    while (have_posts()):
        the_post();
        ?>
        <main class="single-projet">
            <div
                class="project-hero md:flex md:justify-between main-container md:items-end mb-11 mt-11 md:m-0 md:gap-3.5 md:mt-20 md:mb-20">
                <div>
                    <h1
                        class="project-title opacity-0 !font-ubuntu !text-[60px] md:!text-[100px] !uppercase leading-none !m-0 text-center md:text-left">
                        <?php the_title(); ?>
                    </h1>
                </div>
                <div class="mt-11 md:mt-0 project-cat1 opacity-0">
                    <?php if ($titre_cat_1 = get_field('titre_cat_1')): ?>
                        <p class=" !font-ubuntu !text-[18px] md:!text-[22px] !uppercase !font-bold !m-0">
                            <?php echo esc_html($titre_cat_1); ?>
                        </p>
                    <?php endif; ?>
                    <?php if ($desc_cat_1 = get_field('desc_cat_1')): ?>
                        <p class="!m-0 font-open-sans text-lg font-normal">
                            <?php echo esc_html($desc_cat_1); ?>
                        </p>
                    <?php endif; ?>
                </div>
                <div class="project-cat2 opacity-0">
                    <?php if ($titre_cat_2 = get_field('titre_cat_2')): ?>
                        <section class="">
                            <p class=" !font-ubuntu !text-[18px] md:!text-[22px] !uppercase !font-bold !m-0">
                                <?php echo esc_html($titre_cat_2); ?>
                            </p>
                        </section>
                    <?php endif; ?>
                    <?php if ($site_link = get_field('site_link')): ?>
                        <div class="!m-0 font-open-sans text-lg font-normal">
                            <a class="underline" href="<?php echo esc_url($site_link['url']); ?>">
                                <?php echo esc_html($site_link['url']); ?>
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php if ($projet_pres_img = get_field('projet_pres_img')): ?>
                <section class="mb-24 project-img opacity-0">
                    <div class="aspect-[16/9] w-full overflow-hidden">
                        <img src="<?php echo esc_url($projet_pres_img['url']); ?>"
                            alt="<?php echo esc_attr($projet_pres_img['alt']); ?>" class="h-full w-full object-cover">
                    </div>
                </section>
            <?php endif; ?>
            <section class="mb-24 grid grid-cols-1 gap-10 md:grid-cols-2 md:gap-16 main-container">
                <div>
                    <?php if ($titre_objectif = get_field('titre_objectif')): ?>
                        <h2 class="font-ubuntu !uppercase text-3xl md:text-[60px] objectif-title">
                            <?php echo esc_html($titre_objectif); ?>
                        </h2>
                    <?php endif; ?>
                </div>
                <div>
                    <?php if ($presentation_du_projet = get_field('presentation_du_projet')): ?>
                        <div class="project-text [&>p]:mb-5 font-light text-lg [&>p]:!text-grey">
                            <?php echo wp_kses_post($presentation_du_projet); ?>
                        </div>
                    <?php endif; ?>
                </div>
            </section>
            <section class="mb-24 grid grid-cols-1 gap-6 md:grid-cols-2 md:gap-[30px]">
                <?php for ($i = 1; $i <= 2; $i++): ?>
                    <?php
                    $media = get_field('media_carre_' . $i);
                    ?>
                    <?php if ($media): ?>
                        <div class="aspect-square overflow-hidden">
                            <?php if (strpos($media['mime_type'], 'video/') === 0): ?>
                                <video autoplay muted loop playsinline preload="metadata" class="h-full w-full object-cover">
                                    <source src="<?php echo esc_url($media['url']); ?>" type="<?php echo esc_attr($media['mime_type']); ?>">
                                </video>

                            <?php elseif (strpos($media['mime_type'], 'image/') === 0): ?>
                                <img src="<?php echo esc_url($media['url']); ?>" alt="<?php echo esc_attr($media['alt'] ?? ''); ?>"
                                    loading="lazy" class="h-full w-full object-cover">
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                <?php endfor; ?>
            </section>
            <section class="mb-24 grid grid-cols-1 gap-10 md:grid-cols-2 md:gap-16 main-container">
                <div>
                    <?php if ($titre_role = get_field('titre_role')): ?>
                        <h2 class="font-ubuntu !uppercase text-4xl md:text-[60px] role-title">
                            <?php echo esc_html($titre_role); ?>
                        </h2>
                    <?php endif; ?>
                </div>
                <div>
                    <?php if ($description_role = get_field('description_role')): ?>
                        <div class="project-text role-text [&>p]:mb-5 font-light text-lg [&>p]:!text-grey">
                            <?php echo wp_kses_post($description_role); ?>
                        </div>
                    <?php endif; ?>
                </div>
            </section>
            <?php if ($img_final_projet = get_field('img_final_projet')): ?>
                <section class="mb-24">
                    <div class="aspect-[16/9] w-full overflow-hidden">
                        <img src="<?php echo esc_url($img_final_projet['url']); ?>"
                            alt="<?php echo esc_attr($img_final_projet['alt']); ?>" class="h-full w-full object-cover">
                    </div>
                </section>
            <?php endif; ?>
            <div class="project-navigation main-container mb-24">
                <?php
                the_post_navigation(
                    array(
                        'class' => 'project-post-navigation',
                        'screen_reader_text' => esc_html__(
                            'Navigation entre les projets',
                            'louna-parron-portfolio'
                        ),

                        'prev_text' =>
                            '<span class="project-nav-arrow" aria-hidden="true">←</span>
                <span class="project-nav-content">
                    <span class="project-nav-label">' .
                            esc_html__('Projet précédent', 'louna-parron-portfolio') .
                            '</span>
                    <span class="project-nav-title">%title</span>
                </span>',

                        'next_text' =>
                            '<span class="project-nav-content">
                    <span class="project-nav-label">' .
                            esc_html__('Projet suivant', 'louna-parron-portfolio') .
                            '</span>
                    <span class="project-nav-title">%title</span>
                </span>
                <span class="project-nav-arrow" aria-hidden="true">→</span>',
                    )
                );
                ?>
                <div class="mt-10 flex justify-center">
                    <a class="btn-primary" href="<?php echo esc_url(home_url('/projets/')); ?>">
                        <?php esc_html_e('Tous les projets', 'louna-parron-portfolio'); ?>
                    </a>
                </div>
            </div>
        </main>
        <?php
    endwhile;
endif;
get_footer();