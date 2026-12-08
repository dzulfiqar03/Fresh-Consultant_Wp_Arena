<?php
/** Fallback untuk konten selain pelatihan (artikel, 404, dll). */
get_header(); ?>
<div class="fc-page-content fc-container">
	<?php if (is_404()) : ?>
		<h1>Halaman tidak ditemukan</h1>
		<p>Alamat yang Anda buka tidak ada. Coba lihat <a href="<?php echo esc_url(get_post_type_archive_link('pelatihan')); ?>">daftar pelatihan</a>.</p>
	<?php elseif (have_posts()) : ?>
		<?php while (have_posts()) : the_post(); ?>
			<article <?php post_class(); ?>>
				<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
				<div class="fc-prose"><?php the_excerpt(); ?></div>
			</article>
		<?php endwhile; the_posts_pagination(); ?>
	<?php else : ?>
		<p>Belum ada konten.</p>
	<?php endif; ?>
</div>
<?php get_footer();
