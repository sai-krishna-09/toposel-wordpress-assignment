<?php
/* Template Name: Home */
get_header();
?>

<!-- Announcement -->
<?php if ($text = get_field('announcement_text', 'option')): ?>
<div class="announcement-bar">
  <?php echo esc_html($text); ?>
</div>
<?php endif; ?>

<!-- Logo -->
<?php $logo = get_field('site_logo', 'option'); ?>
<?php if ($logo): ?>
<img src="<?php echo esc_url($logo['url']); ?>" width="120">
<?php endif; ?>

<!-- Hero -->
<section class="hero">
  <?php $hero = get_field('hero_image', 'option'); ?>
  <img src="<?php echo esc_url($hero['url']); ?>">
  <h1><?php the_field('hero_heading', 'option'); ?></h1>
  <p><?php the_field('hero_subheading', 'option'); ?></p>
  <a href="<?php the_field('hero_button_link', 'option'); ?>">
    <?php the_field('hero_button_text', 'option'); ?>
  </a>
</section>

<!-- Brands -->
<?php if (have_rows('brand_logos', 'option')): ?>
<div class="brands">
<?php while (have_rows('brand_logos', 'option')): the_row(); ?>
  <img src="<?php echo esc_url(get_sub_field('brand_icon')['url']); ?>" height="40">
<?php endwhile; ?>
</div>
<?php endif; ?>

<!-- New Arrivals -->
<section>
<h2>New Arrivals</h2>
<?php
$cat = get_field('new_arrivals_category', 'option');
$args = [
  'post_type' => 'product',
  'posts_per_page' => 2,
  'tax_query' => [[
    'taxonomy' => 'product_cat',
    'field' => 'term_id',
    'terms' => $cat
  ]]
];
$q = new WP_Query($args);
while ($q->have_posts()): $q->the_post();
global $product;
?>
<div class="product-card">
  <?php the_post_thumbnail('medium'); ?>
  <p><?php the_title(); ?></p>
  <p><?php echo $product->get_price_html(); ?></p>
</div>
<?php endwhile; wp_reset_postdata(); ?>
</section>

<?php get_footer(); ?>
