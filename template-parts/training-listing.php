<?php
/** Hero + pencarian + dua daftar (Sertifikasi / Non Sertifikasi). */
if (!defined('ABSPATH')) {
	exit;
}
$f = fc_get_filters();
$archive = get_post_type_archive_link('pelatihan');
$cats = get_terms(['taxonomy' => 'kategori_pelatihan', 'hide_empty' => true]);
$cities = fc_cities();

$sections = [];
if ($f['sertifikasi'] !== 'non') {
	$sections[] = ['id' => 'sertifikasi', 'title' => 'Sertifikasi', 'cert' => true, 'param' => 'pg_sert', 'soft' => false];
}
if ($f['sertifikasi'] !== 'sert') {
	$sections[] = ['id' => 'non-sertifikasi', 'title' => 'Non Sertifikasi', 'cert' => false, 'param' => 'pg_non', 'soft' => true];
}

$currentSlide = 0;
?>

<section class="fc-hero">
	<?php
	$slides = [
		[
			'image' => 'https://images.unsplash.com/photo-1581092160607-ee22621dd758?q=80&w=2070',
			'title' => 'Budaya K3 & Safety First',
			'desc' => 'Mengutamakan keselamatan dan kesehatan kerja di setiap aktivitas operasional.'
		],
		[
			'image' => 'https://images.unsplash.com/photo-1504307651254-35680f356dfd?q=80&w=2070',
			'title' => 'Pembinaan & Pelatihan HSE',
			'desc' => 'Peningkatan kompetensi, safety briefing, dan kesiapsiagaan tanggap darurat.'
		],
		[
			'image' => 'https://images.unsplash.com/photo-1581092921461-eab62e97a780?q=80&w=2070',
			'title' => 'Inspeksi & Pengendalian Risiko',
			'desc' => 'Identifikasi bahaya, kepatuhan APD, dan pemantauan lingkungan kerja berkelanjutan.'
		]
	];
	?>


	<?php foreach ($slides as $index => $slide): ?>
		<div class="slide" style="background-image: url('<?php echo esc_url($slide['image']); ?>'); opacity: <?php echo $index === 0 ? '1' : '0'; ?>; z-index: <?php echo $index === 0 ? '10' : '0'; ?>;">
			<div class="fc-container fc-hero__inner">
				<p class="fc-hero__eyebrow"><?php echo esc_html($slide['title']); ?></p>
				<h1 class="fc-hero__title"><?php echo esc_html($slide['desc']); ?></h1>
			</div>
		</div>
	<?php endforeach; ?>
</section>

<style>
	.fc-hero {
		position: relative;
		width: 100%;
		min-height: 500px;
		overflow: hidden;
	}
	.fc-hero .slide {
		position: absolute;
		inset: 0;
		background-size: cover;
		background-position: center;
		transition: opacity 0.5s ease-in-out;
		display: flex;
		align-items: center;
	}
	.fc-hero .slide::before {
		content: "";
		position: absolute;
		inset: 0;
		background: rgba(0, 0, 0, 0.45);
		z-index: 1;
	}
	.fc-hero__inner {
		position: relative;
		z-index: 2;
		color: #fff;
		padding: 2rem;
	}
</style>

<script>
	document.addEventListener('DOMContentLoaded', () => {
		const slides = document.querySelectorAll('.fc-hero .slide');
		const totalSlides = slides.length;
		let currentSlide = 0;

		if (totalSlides <= 1) return;

		const showSlide = (index) => {
			currentSlide = index;
			slides.forEach((slide, i) => {
				slide.style.opacity = i === currentSlide ? '1' : '0';
				slide.style.zIndex = i === currentSlide ? '10' : '0';
			});
		};

		const nextSlide = () => {
			currentSlide = (currentSlide + 1) % totalSlides;
			showSlide(currentSlide);
		};

		setInterval(nextSlide, 5000);
	});
</script>


<section class="fc-filter">
	<div class="fc-container">
		<form id="fc-filter" class="fc-filter__form" method="get" action="<?php echo esc_url($archive); ?>" role="search">
			<?php if (!get_option('permalink_structure')) : ?>
				<input type="hidden" name="post_type" value="pelatihan">
			<?php endif; ?>

			<div class="fc-search">
				<span class="fc-search__icon"><?php echo fc_icon('search', 18); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
				<label class="screen-reader-text" for="fc-q">Cari pelatihan atau kompetensi</label>
				<input id="fc-q" type="search" name="q" value="<?php echo esc_attr($f['q']); ?>" placeholder="Cari pelatihan atau kompetensi…">
				<button class="btn btn--primary fc-search__btn" type="submit">Cari Pelatihan</button>
			</div>

			<div class="fc-selects">
				<label class="fc-select">
					<span class="screen-reader-text">Kategori</span>
					<select name="kategori" data-autosubmit>
						<option value="">Kategori</option>
						<?php if (!is_wp_error($cats)) : foreach ($cats as $t) : ?>
							<option value="<?php echo esc_attr($t->slug); ?>" <?php selected($f['kategori'], $t->slug); ?>><?php echo esc_html($t->name); ?></option>
						<?php endforeach; endif; ?>
					</select>
				</label>
				<label class="fc-select">
					<span class="screen-reader-text">Metode</span>
					<select name="metode" data-autosubmit>
						<option value="">Metode</option>
						<option value="online" <?php selected($f['metode'], 'online'); ?>>Online</option>
						<option value="offline" <?php selected($f['metode'], 'offline'); ?>>Tatap Muka (Offline)</option>
					</select>
				</label>
				<label class="fc-select">
					<span class="screen-reader-text">Sertifikasi</span>
					<select name="sertifikasi" data-autosubmit>
						<option value="">Sertifikasi</option>
						<option value="sert" <?php selected($f['sertifikasi'], 'sert'); ?>>Bersertifikat</option>
						<option value="non" <?php selected($f['sertifikasi'], 'non'); ?>>Non Sertifikasi</option>
					</select>
				</label>
				<label class="fc-select">
					<span class="screen-reader-text">Lokasi</span>
					<select name="lokasi" data-autosubmit>
						<option value="">Lokasi</option>
						<?php foreach ($cities as $city) : ?>
							<option value="<?php echo esc_attr($city); ?>" <?php selected($f['lokasi'], $city); ?>><?php echo esc_html($city); ?></option>
						<?php endforeach; ?>
					</select>
				</label>
				<label class="fc-select">
					<span class="screen-reader-text">Urutkan</span>
					<select name="urutkan" data-autosubmit>
						<option value="terbaru" <?php selected($f['urutkan'], 'terbaru'); ?>>Urutkan: Terbaru</option>
						<option value="terdekat" <?php selected($f['urutkan'], 'terdekat'); ?>>Urutkan: Jadwal terdekat</option>
						<option value="az" <?php selected($f['urutkan'], 'az'); ?>>Urutkan: A–Z</option>
					</select>
				</label>
				<?php if (fc_has_active_filters($f)) : ?>
					<a class="fc-filter__reset" href="<?php echo esc_url($archive); ?>">Hapus filter</a>
				<?php endif; ?>
			</div>
		</form>
	</div>
</section>

<?php
$total_found = 0;
foreach ($sections as $s) :
	$paged = isset($_GET[$s['param']]) ? max(1, (int) $_GET[$s['param']]) : 1;
	$q = new WP_Query(fc_query_args($f, $s['cert'], $paged));
	$total_found += (int) $q->found_posts;
	?>
	<section class="fc-section <?php echo $s['soft'] ? 'fc-section--soft' : ''; ?>" id="<?php echo esc_attr($s['id']); ?>">
		<div class="fc-container">
			<h2 class="fc-section__title"><?php echo esc_html($s['title']); ?></h2>

			<?php if ($q->have_posts()) : ?>
				<div class="fc-grid">
					<?php
					while ($q->have_posts()) {
						$q->the_post();
						get_template_part('template-parts/training-card');
					}
					?>
				</div>
				<?php fc_pagination($q, $s['param'], $s['id']); ?>
			<?php else : ?>
				<div class="fc-empty">
					<p><strong>Belum ada pelatihan <?php echo $s['cert'] ? 'bersertifikasi' : 'non sertifikasi'; ?> yang cocok.</strong></p>
					<p>Coba kata kunci lain atau <a href="<?php echo esc_url($archive); ?>">hapus semua filter</a>.</p>
				</div>
			<?php endif; ?>
		</div>
	</section>
	<?php
	wp_reset_postdata();
endforeach;
