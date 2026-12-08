<?php
get_header();
while (have_posts()) :
	the_post(); ?>
	<article <?php post_class('fc-page-content fc-container'); ?>>
		<h1><?php the_title(); ?></h1>
		<div class="fc-prose"><?php the_content(); ?></div>
	</article>
<?php endwhile;
get_footer();
