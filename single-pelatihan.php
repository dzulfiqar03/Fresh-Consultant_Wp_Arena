<?php
/** Detail pelatihan. */
get_header();

while (have_posts()) :
	the_post();
	$m = fc_training_meta(get_the_ID());

	$check = function ($items) {
		echo '<ul class="fc-checklist">';
		foreach ($items as $item) {
			echo '<li>' . fc_icon('check-circle', 20) . '<span>' . esc_html($item) . '</span></li>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
		echo '</ul>';
	};

	$tabs = [['overview', 'Overview']];
	if ($m['modules'])      { $tabs[] = ['kurikulum', 'Kurikulum']; }
	if ($m['requirements']) { $tabs[] = ['persyaratan', 'Persyaratan']; }
	if ($m['facilities'])   { $tabs[] = ['fasilitas', 'Fasilitas']; }
	if ($m['methods'])      { $tabs[] = ['metode', 'Training Method']; }
	if ($m['schedule'])     { $tabs[] = ['jadwal', 'Jadwal']; }
	?>

	<article <?php post_class('fc-single'); ?>>
		<section class="fc-single-hero">
			<div class="fc-container fc-single-hero__grid">
				<div class="fc-single-hero__text">
					<h1><?php the_title(); ?></h1>
					<?php if ($m['badge']) : ?>
						<p class="fc-note"><?php echo fc_icon('check-circle', 18); // phpcs:ignore WordPress.Security.EscapeOutput ?> <span><?php echo esc_html($m['badge']); ?></span></p>
					<?php endif; ?>
					<a class="btn btn--primary" href="#daftar">Daftar Pelatihan Sekarang</a>
				</div>
				<div class="fc-single-hero__media">
					<?php
					if (has_post_thumbnail()) {
						the_post_thumbnail('fc-hero', ['alt' => esc_attr(get_the_title())]);
					} else {
						echo '<img src="' . esc_url(fc_asset('images/placeholder.svg')) . '" alt="" width="600" height="400">';
					}
					?>
				</div>
			</div>
		</section>

		<section class="fc-metabar" aria-label="Ringkasan pelatihan">
			<div class="fc-container fc-metabar__grid">
				<?php if ($m['date']) : ?>
					<div class="fc-metabar__item"><?php echo fc_icon('calendar', 20); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php echo esc_html($m['date']); ?></span></div>
				<?php endif; ?>
				<div class="fc-metabar__item"><?php echo fc_icon('book', 20); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php echo esc_html($m['method_label']); ?></span></div>
				<?php if ($m['city']) : ?>
					<div class="fc-metabar__item"><?php echo fc_icon('map-pin', 20); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php echo esc_html($m['city']); ?></span></div>
				<?php endif; ?>
			</div>
		</section>

		<nav class="fc-tabs" aria-label="Bagian halaman">
			<div class="fc-container fc-tabs__list">
				<?php foreach ($tabs as $i => $t) : ?>
					<a href="#<?php echo esc_attr($t[0]); ?>" data-tab="<?php echo esc_attr($t[0]); ?>" class="<?php echo $i === 0 ? 'is-active' : ''; ?>"><?php echo esc_html($t[1]); ?></a>
				<?php endforeach; ?>
			</div>
		</nav>

		<div class="fc-container fc-detail">
			<div class="fc-detail__main">
				<section id="overview" class="fc-block" data-section>
					<h2>Tentang Pelatihan</h2>
					<div class="fc-prose"><?php the_content(); ?></div>
				</section>

				<?php if ($m['modules']) : ?>
					<section id="kurikulum" class="fc-block" data-section>
						<h2>Modul yang Dipelajari</h2>
						<?php foreach ($m['modules'] as $g) : ?>
							<div class="fc-acc is-open">
								<button class="fc-acc__head" type="button" aria-expanded="true">
									<span><?php echo esc_html($g['title']); ?></span>
									<?php echo fc_icon('chevron-up', 20, 'fc-acc__chev'); // phpcs:ignore WordPress.Security.EscapeOutput ?>
								</button>
								<div class="fc-acc__panel"><div class="fc-acc__inner"><?php $check($g['items']); ?></div></div>
							</div>
						<?php endforeach; ?>
					</section>
				<?php endif; ?>

				<?php if ($m['requirements']) : ?>
					<section id="persyaratan" class="fc-block" data-section>
						<h2>Persyaratan Peserta</h2>
						<?php $check($m['requirements']); ?>
					</section>
				<?php endif; ?>

				<?php if ($m['facilities']) : ?>
					<section id="fasilitas" class="fc-block" data-section>
						<h2>Fasilitas</h2>
						<?php $check($m['facilities']); ?>
					</section>
				<?php endif; ?>

				<?php if ($m['methods']) : ?>
					<section id="metode" class="fc-block" data-section>
						<h2>Training Method</h2>
						<?php $check($m['methods']); ?>
					</section>
				<?php endif; ?>

				<?php if ($m['schedule']) : ?>
					<section id="jadwal" class="fc-block" data-section>
						<h2>Jadwal Pelatihan Tersedia</h2>
						<div class="fc-table-wrap">
							<table class="fc-table">
								<thead><tr><th scope="col">Tanggal</th><th scope="col">Tempat</th><th scope="col">Kota</th></tr></thead>
								<tbody>
									<?php foreach ($m['schedule'] as $row) : ?>
										<tr>
											<td><?php echo esc_html($row['date']); ?></td>
											<td><?php echo esc_html($row['place']); ?></td>
											<td><?php echo esc_html($row['city']); ?></td>
										</tr>
									<?php endforeach; ?>
								</tbody>
							</table>
						</div>
					</section>
				<?php endif; ?>
			</div>

			<aside class="fc-detail__side" aria-label="Form pendaftaran">
				<div class="fc-card-form">
					<?php get_template_part('template-parts/quick-form'); ?>
				</div>
			</aside>
		</div>
	</article>

	<?php
	// Pelatihan terkait: kategori yang sama dulu, lalu isi sisanya dari pelatihan lain.
	$ids = [get_the_ID()];
	$related = [];
	$terms = wp_get_post_terms(get_the_ID(), 'kategori_pelatihan', ['fields' => 'ids']);
	if ($terms && !is_wp_error($terms)) {
		$related = get_posts([
			'post_type'      => 'pelatihan',
			'posts_per_page' => 3,
			'post__not_in'   => $ids,
			'tax_query'      => [['taxonomy' => 'kategori_pelatihan', 'field' => 'term_id', 'terms' => $terms]],
		]);
	}
	if (count($related) < 3) {
		$have = array_merge($ids, wp_list_pluck($related, 'ID'));
		$related = array_merge($related, get_posts([
			'post_type'      => 'pelatihan',
			'posts_per_page' => 3 - count($related),
			'post__not_in'   => $have,
		]));
	}
	if ($related) :
		?>
		<section class="fc-section fc-section--soft fc-related">
			<div class="fc-container">
				<h2 class="fc-section__title">Pelatihan yang Mungkin Anda Butuhkan</h2>
				<div class="fc-grid">
					<?php
					global $post;
					foreach ($related as $post) {
						setup_postdata($post);
						get_template_part('template-parts/training-card');
					}
					wp_reset_postdata();
					?>
				</div>
			</div>
		</section>
	<?php endif; ?>
<?php endwhile;

get_footer();
