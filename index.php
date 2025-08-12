<?php get_header(); ?>
<div class="kb-search">
  <input type="text" id="kb-search-input" placeholder="Search articles..." />
  <div id="kb-search-results"></div>
</div>

<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
  <article class="kb-item">
    <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
    <div><?php echo wp_trim_words(get_the_content(),30); ?></div>
  </article>
<?php endwhile; else: ?>
  <p>No posts found.</p>
<?php endif; ?>

<?php get_footer(); ?>
