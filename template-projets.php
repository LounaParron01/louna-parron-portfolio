<?php
/**
 * Template Name: Projets
 */

get_header(); ?>
<main id="primary" class="main-container">
  <section class="page-projets">
    <div class="hero md:mt-52 md:mb-52 flex md:gap-12 flex-col-reverse md:flex-row justify-between">
      <?php
      $h2 = get_field('projets_h2');
      $description = get_field('projets_hero_desc');
      $bouton = get_field('projets_hero_bt');
      $titre_part_1 = get_field('projets_h1_1');
      $titre_part_2 = get_field('projets_h1_2');
      ?>
      <h1 class="sr-only">
        <?php esc_html_e('Projets', 'louna-parron-portfolio'); ?>
      </h1>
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
              class="hero-cta text-lg font-ubuntu inline-flex items-center gap-3 float-right mt-2 md:text-body lg:text-[20px]">
              <span class="hero-cta__label"><?php echo esc_html($title); ?></span>
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/arrow-bt.svg" alt="" class="w-4 h-4">
            </a>
          <?php endif; ?>
        </div>
      </div>
      <div class="flex justify-center md:hidden" aria-hidden="true">
    <img
        src="<?php echo esc_url(get_theme_file_uri('/assets/images/projets-title.png')); ?>"
        alt=""
    >
</div>

<div class="hero__visual hidden md:block -mt-10" aria-hidden="true">
    <div class="!font-ubuntu font-normal !m-0 leading-[0.5] text-cream">
        <span class="flex items-center md:text-[80px] xl:text-[170px]">
            <?php if ($titre_part_1): ?>
                <span><?php echo esc_html($titre_part_1); ?></span>
            <?php endif; ?>

            <img
                src="<?php echo esc_url(get_theme_file_uri('/assets/images/moon-projets.svg')); ?>"
                alt=""
                class="md:-ml-8 xl:-ml-14 md:w-[32%] xl:w-full"
            >

            <?php if ($titre_part_2): ?>
                <span class="md:text-[80px] xl:text-[170px] md:-ml-8 xl:-ml-14">
                    <?php echo esc_html($titre_part_2); ?>
                </span>
            <?php endif; ?>
        </span>
    </div>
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
    <section class="projets-section" aria-labelledby="liste-projets-titre">
      <h2 id="liste-projets-titre" class="sr-only">
        <?php esc_html_e('Liste des projets', 'louna-parron-portfolio'); ?>
      </h2>
      <?php
      $terms = get_terms([
        'taxonomy' => 'type_projet',
        'hide_empty' => true,
      ]);
      ?>
      <?php if (!empty($terms) && !is_wp_error($terms)): ?>
        <div class="projets-filters flex flex-wrap justify-center xl:justify-start gap-1 md:gap-3 py-12  md:py-24">
          <button class="filter-btn active" data-filter="all">
            Tous
          </button>

          <?php foreach ($terms as $term): ?>
            <button class="filter-btn" data-filter="<?php echo esc_attr($term->slug); ?>">
              <?php echo esc_html($term->name); ?>
            </button>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
      <div class="liste-projets grid grid-cols-1 gap-y-20 gap-x-8 md:grid-cols-2 xl:grid-cols-3">
        <?php
        $args = [
          'post_type' => 'projets',
          'posts_per_page' => -1,
          'orderby' => 'date',
          'order' => 'DESC',
        ];

        $query = new WP_Query($args);

        if ($query->have_posts()):
          while ($query->have_posts()):
            $query->the_post();

            $project_terms = get_the_terms(get_the_ID(), 'type_projet');
            $project_classes = '';

            if ($project_terms && !is_wp_error($project_terms)) {
              foreach ($project_terms as $project_term) {
                $project_classes .= ' ' . $project_term->slug;
              }
            }
            ?>
            <article class="projet-item<?php echo esc_attr($project_classes); ?> w-full">
              <a href="<?php the_permalink(); ?>" class="projet-link block"
                aria-labelledby="projet-titre-<?php the_ID(); ?>">
                <?php if (has_post_thumbnail()): ?>
                  <div class="projet-image overflow-hidden">
                    <?php the_post_thumbnail('post-thumbnail', ['class' => 'block w-full h-auto']); ?>
                  </div>
                <?php endif; ?>

                <h3 id="projet-titre-<?php the_ID(); ?>" class="font-ubuntu text-[20px] md:text-[30px] font-light pt-1.5">
                  <?php the_title(); ?>
                </h3>

                <div class="mt-8 md:mt-0">
                  <div class="w-full h-px bg-cream"></div>
                  <div class="flex justify-end">
                    <span
                      class="hero-cta text-lg font-ubuntu inline-flex items-center gap-3 mt-2 md:text-body lg:text-[20px]">
                      <span class="hero-cta__label">Voir plus</span>
                      <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/arrow-bt.svg'); ?>" alt=""
                        class="w-4 h-4">
                    </span>
                  </div>
                </div>
              </a>
            </article>

          <?php endwhile;
          wp_reset_postdata();
        else: ?>
          <p>Aucun projet trouvé.</p>
        <?php endif; ?>
      </div>
    </section>
  </section>
</main>
<?php get_footer(); ?>