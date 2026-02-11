<?php
/**
 * Template Name: Page Projets
 */

get_header(); ?>

<section class="page-projets">

  <header class="intro-projets">
    <h1><?php the_field('titre_intro'); // Champ ACF titre ?></h1>
    <p><?php the_field('texte_intro'); // Champ ACF texte ?></p>
  </header>

  <div class="liste-projets">
    <?php
    // Query pour récupérer tous les projets
    $args = [
      'post_type' => 'projets',
      'posts_per_page' => -1,
      'orderby' => 'date',
      'order' => 'DESC',
    ];
    $query = new WP_Query($args);

    if ($query->have_posts()) :
      while ($query->have_posts()) : $query->the_post(); ?>
        <article class="projet-item">
          <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
          <?php if (has_post_thumbnail()) : ?>
            <a href="<?php the_permalink(); ?>">
              <?php the_post_thumbnail('medium'); ?>
            </a>
          <?php endif; ?>
          <div class="excerpt">
            <?php the_excerpt(); ?>
          </div>
        </article>
      <?php endwhile;
      wp_reset_postdata();
    else : ?>
      <p>Aucun projet trouvé.</p>
    <?php endif; ?>
  </div>

</section>

<?php get_footer(); ?>
