<?php
/** Header situs. */
if (!defined('ABSPATH')) {
	exit;
}
$hero = fc_has_hero();
$archive = get_post_type_archive_link('pelatihan');
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<script>document.documentElement.className += ' js';</script>
	<?php wp_head(); ?>
</head>
<body <?php body_class($hero ? 'has-hero' : ''); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#main">Lewati ke konten</a>

<header class="site-header" id="top">
	<data class="site-header__bg" value="0"></data>
	<div class="fc-container site-header__inner">
		<a class="site-logo" href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php echo esc_attr(get_bloginfo('name')); ?> — Beranda">
			<?php echo fc_logo($hero); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		</a>

		<nav class="primary-nav" id="primary-nav" aria-label="Menu utama">
			<?php
			wp_nav_menu([
				'theme_location' => 'primary',
				'container'      => false,
				'menu_class'     => 'menu',
				'fallback_cb'    => 'fc_primary_menu_fallback',
				'depth'          => 2,
			]);
			?>
		</nav>

		<div class="site-header__actions">
			<button class="icon-btn search-toggle" type="button" aria-expanded="false" aria-controls="header-search" aria-label="Cari pelatihan">
				<?php echo fc_icon('search', 18); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			</button>
			<a class="btn btn--primary header-cta" href="#kontak">Hubungi Kami</a>
			<button class="icon-btn nav-toggle" type="button" aria-expanded="false" aria-controls="primary-nav" aria-label="Buka menu">
				<?php echo fc_icon('menu', 22); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			</button>
		</div>
	</div>

	<form class="header-search" id="header-search" role="search" method="get" action="<?php echo esc_url($archive); ?>" hidden>
		<div class="fc-container header-search__inner">
			<?php if (!get_option('permalink_structure')) : ?>
				<input type="hidden" name="post_type" value="pelatihan">
			<?php endif; ?>
			<label class="screen-reader-text" for="header-search-input">Cari pelatihan</label>
			<input id="header-search-input" type="search" name="q" placeholder="Cari pelatihan atau kompetensi…" autocomplete="off">
			<button class="btn btn--primary" type="submit">Cari</button>
		</div>
	</form>
</header>

<main id="main" class="site-main">

<script>
	
	// Header progress bar
	const headerBg = document.querySelector('.site-header__bg');
	if (headerBg) {
		const updateHeaderProgress = () => {
			const scrollTop = window.scrollY || document.documentElement.scrollTop;
			const docHeight = document.documentElement.scrollHeight - document.documentElement.clientHeight;
			const progress = docHeight > 0 ? scrollTop / docHeight : 0;
			headerBg.style.transform = `scaleX(${progress})`;
		};
		window.addEventListener('scroll', updateHeaderProgress);
		window.addEventListener('resize', updateHeaderProgress);
		updateHeaderProgress();
	}
</script>

<style>
	 .site-header__bg {
		position: fixed;
		inset: 0 0 auto 0;
		height: 4px;
		background: orange;
		transform-origin: left center;
		transform: scaleX(0);
		transition: transform 0.2s ease-out;
		z-index: 50;
	}
</style>

