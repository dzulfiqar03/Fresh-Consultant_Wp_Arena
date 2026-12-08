<?php
if (!defined('ABSPATH')) {
	exit;
}

function fc_asset($path) {
	return get_theme_file_uri('assets/' . ltrim($path, '/'));
}

function fc_asset_exists($path) {
	return file_exists(get_theme_file_path('assets/' . ltrim($path, '/')));
}

/** Data perusahaan untuk footer. Bisa diubah lewat filter `fc_company`. */
function fc_company() {
	return apply_filters('fc_company', [
		'name'    => 'PT FRESH GALANG MANDIRI',
		'address' => 'No. 41/B1, Perum Nitikan Jaya Residence Jl. Nitikan Baru, Sorosutan, Kec. Umbulharjo, Kota Yogyakarta, Daerah Istimewa Yogyakarta 55162',
		'phone'   => '(0274) 422-1986',
		'email'   => 'fresh_consultant@yahoo.com',
		'social'  => [
			'linkedin'  => '#',
			'instagram' => '#',
			'facebook'  => '#',
			'youtube'   => '#',
			'tiktok'    => '#',
		],
	]);
}

/** Ikon SVG inline (gaya Feather). */
function fc_icon($name, $size = 20, $class = '') {
	static $paths = null;
	if ($paths === null) {
		$paths = [
			'search'        => '<circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/>',
			'chevron-down'  => '<path d="m6 9 6 6 6-6"/>',
			'chevron-up'    => '<path d="m18 15-6-6-6 6"/>',
			'chevron-left'  => '<path d="m15 18-6-6 6-6"/>',
			'chevron-right' => '<path d="m9 18 6-6-6-6"/>',
			'calendar'      => '<rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>',
			'map-pin'       => '<path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/>',
			'book'          => '<path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>',
			'check-circle'  => '<path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="m9 11 3 3L22 4"/>',
			'phone'         => '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/>',
			'mail'          => '<path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><path d="m22 6-10 7L2 6"/>',
			'linkedin'      => '<path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-4 0v7h-4v-7a6 6 0 0 1 6-6z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/>',
			'instagram'     => '<rect x="2" y="2" width="20" height="20" rx="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><path d="M17.5 6.5h.01"/>',
			'facebook'      => '<path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>',
			'youtube'       => '<path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.25 29 29 0 0 0-.46-5.33z"/><path d="m9.75 15.02 5.75-3.27-5.75-3.27z"/>',
			'tiktok'        => '<path d="M9 12a4 4 0 1 0 4 4V4a5 5 0 0 0 5 5"/>',
			'menu'          => '<path d="M3 6h18M3 12h18M3 18h18"/>',
			'close'         => '<path d="M18 6 6 18M6 6l12 12"/>',
			'arrow-right'   => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		];
	}
	if (!isset($paths[$name])) {
		return '';
	}
	return '<svg class="fc-icon ' . esc_attr($class) . '" width="' . (int) $size . '" height="' . (int) $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $paths[$name] . '</svg>';
}

function fc_has_hero() {
	return is_front_page() || is_post_type_archive('pelatihan');
}

function fc_logo($white = false) {
	$custom = (int) get_theme_mod('custom_logo');
	if ($custom) {
		$src = wp_get_attachment_image_url($custom, 'full');
		if ($src) {
			return '<img class="site-logo__img' . ($white ? ' is-white' : '') . '" src="' . esc_url($src) . '" alt="' . esc_attr(get_bloginfo('name')) . '">';
		}
	}
	$file = $white ? 'images/logo-white.svg' : 'images/logo.svg';
	return '<img class="site-logo__img" src="' . esc_url(fc_asset($file)) . '" alt="' . esc_attr(get_bloginfo('name')) . '" width="170" height="60">';
}

/* ---------- Tanggal (bahasa Indonesia) ---------- */

function fc_months() {
	return ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
}

function fc_format_date($start, $end = '') {
	$s = $start ? date_create($start) : false;
	if (!$s) {
		return '';
	}
	$m = fc_months();
	$e = $end ? date_create($end) : false;
	$sm = $m[(int) $s->format('n')];

	if (!$e || $e <= $s) {
		return sprintf('%d %s %s', $s->format('j'), $sm, $s->format('Y'));
	}
	$em = $m[(int) $e->format('n')];
	if ($s->format('Y-n') === $e->format('Y-n')) {
		return sprintf('%d – %d %s %s', $s->format('j'), $e->format('j'), $sm, $s->format('Y'));
	}
	if ($s->format('Y') === $e->format('Y')) {
		return sprintf('%d %s – %d %s %s', $s->format('j'), $sm, $e->format('j'), $em, $s->format('Y'));
	}
	return sprintf('%d %s %s – %d %s %s', $s->format('j'), $sm, $s->format('Y'), $e->format('j'), $em, $e->format('Y'));
}

/* ---------- Data pelatihan ---------- */

function fc_lines($text) {
	$lines = preg_split('/\r\n|\r|\n/', (string) $text);
	return array_values(array_filter(array_map('trim', $lines), 'strlen'));
}

/** Baris "# Judul grup" memulai grup baru, baris lain menjadi item. */
function fc_parse_modules($text) {
	$groups = [];
	$current = null;
	foreach (fc_lines($text) as $line) {
		if (strpos($line, '#') === 0) {
			$groups[] = ['title' => trim(ltrim($line, '# ')), 'items' => []];
			$current = count($groups) - 1;
			continue;
		}
		if ($current === null) {
			$groups[] = ['title' => 'Modul', 'items' => []];
			$current = 0;
		}
		$groups[$current]['items'][] = $line;
	}
	return $groups;
}

/** Baris jadwal: "Tanggal | Tempat | Kota". */
function fc_parse_schedule($text) {
	$rows = [];
	foreach (fc_lines($text) as $line) {
		$p = array_map('trim', explode('|', $line));
		$rows[] = [
			'date'  => $p[0] ?? '-',
			'place' => ($p[1] ?? '') !== '' ? $p[1] : '-',
			'city'  => ($p[2] ?? '') !== '' ? $p[2] : '-',
		];
	}
	return $rows;
}

function fc_training_meta($id = 0) {
	$id = $id ? $id : get_the_ID();
	$g = function ($k) use ($id) {
		return get_post_meta($id, '_fc_' . $k, true);
	};
	$terms = get_the_terms($id, 'kategori_pelatihan');
	$method = $g('method') === 'online' ? 'online' : 'offline';

	return [
		'certified'    => $g('certified') === '1',
		'badge'        => (string) $g('badge'),
		'method'       => $method,
		'method_short' => $method === 'online' ? 'Online' : 'Offline',
		'method_label' => $method === 'online' ? 'Online' : 'Tatap Muka (Offline)',
		'city'         => (string) $g('city'),
		'start'        => (string) $g('date_start'),
		'end'          => (string) $g('date_end'),
		'date'         => fc_format_date($g('date_start'), $g('date_end')),
		'category'     => ($terms && !is_wp_error($terms)) ? $terms[0]->name : '',
		'modules'      => fc_parse_modules($g('modules')),
		'requirements' => fc_lines($g('requirements')),
		'facilities'   => fc_lines($g('facilities')),
		'methods'      => fc_lines($g('methods')),
		'schedule'     => fc_parse_schedule($g('schedule')),
	];
}

function fc_register_url($training_id = 0) {
	$pages = get_pages(['meta_key' => '_wp_page_template', 'meta_value' => 'page-pendaftaran.php', 'number' => 1]);
	$url = $pages ? get_permalink($pages[0]) : home_url('/pendaftaran-pelatihan/');
	return $training_id ? add_query_arg('pelatihan', (int) $training_id, $url) : $url;
}

/* ---------- Menu ---------- */

function fc_primary_menu_fallback() {
	$archive = get_post_type_archive_link('pelatihan');
	echo '<ul class="menu">';
	echo '<li class="menu-item"><a href="' . esc_url(home_url('/')) . '">Beranda</a></li>';
	echo '<li class="menu-item"><a href="#">Tentang Kami</a></li>';
	echo '<li class="menu-item menu-item-has-children"><a href="' . esc_url($archive) . '">Pelatihan</a><ul class="sub-menu">';
	echo '<li class="menu-item"><a href="' . esc_url($archive . '#sertifikasi') . '">Sertifikasi</a></li>';
	echo '<li class="menu-item"><a href="' . esc_url($archive . '#non-sertifikasi') . '">Non Sertifikasi</a></li>';
	echo '</ul></li>';
	echo '<li class="menu-item"><a href="#">Artikel</a></li>';
	echo '<li class="menu-item"><a href="#">Aktivitas</a></li>';
	echo '<li class="menu-item"><a href="#kontak">Kontak</a></li>';
	echo '</ul>';
}

function fc_footer_menu_fallback() {
	echo '<ul class="menu">';
	foreach (['Beranda' => home_url('/'), 'Tentang Kami' => '#', 'Kontak' => '#kontak', 'Artikel' => '#', 'Aktivitas' => '#'] as $label => $url) {
		echo '<li><a href="' . esc_url($url) . '">' . esc_html($label) . '</a></li>';
	}
	echo '</ul>';
}

/* ---------- Filter & query daftar pelatihan ---------- */

/*
 * Catatan: parameter pencarian memakai `q`, bukan `s`, supaya WordPress tidak
 * mengalihkan halaman ke template pencarian bawaan (search.php).
 */
function fc_get_filters() {
	$get = function ($k) {
		return isset($_GET[$k]) ? sanitize_text_field(wp_unslash($_GET[$k])) : '';
	};
	$metode = $get('metode');
	$sert = $get('sertifikasi');
	$sort = $get('urutkan');
	return [
		'q'           => $get('q'),
		'kategori'    => sanitize_title($get('kategori')),
		'metode'      => in_array($metode, ['online', 'offline'], true) ? $metode : '',
		'sertifikasi' => in_array($sert, ['sert', 'non'], true) ? $sert : '',
		'lokasi'      => $get('lokasi'),
		'urutkan'     => in_array($sort, ['terbaru', 'terdekat', 'az'], true) ? $sort : 'terbaru',
	];
}

function fc_has_active_filters($f) {
	return $f['q'] !== '' || $f['kategori'] !== '' || $f['metode'] !== '' || $f['sertifikasi'] !== '' || $f['lokasi'] !== '';
}

function fc_cities() {
	global $wpdb;
	return $wpdb->get_col("SELECT DISTINCT meta_value FROM {$wpdb->postmeta} WHERE meta_key = '_fc_city' AND meta_value <> '' ORDER BY meta_value ASC");
}

function fc_query_args($f, $certified, $paged) {
	$cert_clause = $certified
		? ['key' => '_fc_certified', 'value' => '1']
		: [
			'relation' => 'OR',
			['key' => '_fc_certified', 'value' => '0'],
			['key' => '_fc_certified', 'compare' => 'NOT EXISTS'],
		];
	$meta = ['relation' => 'AND', $cert_clause];
	if ($f['metode']) {
		$meta[] = ['key' => '_fc_method', 'value' => $f['metode']];
	}
	if ($f['lokasi']) {
		$meta[] = ['key' => '_fc_city', 'value' => $f['lokasi']];
	}

	$args = [
		'post_type'      => 'pelatihan',
		'post_status'    => 'publish',
		'posts_per_page' => 12,
		'paged'          => max(1, (int) $paged),
		'meta_query'     => $meta,
	];
	if ($f['q'] !== '') {
		$args['s'] = $f['q'];
	}
	if ($f['kategori']) {
		$args['tax_query'] = [['taxonomy' => 'kategori_pelatihan', 'field' => 'slug', 'terms' => $f['kategori']]];
	}
	switch ($f['urutkan']) {
		case 'az':
			$args['orderby'] = 'title';
			$args['order'] = 'ASC';
			break;
		case 'terdekat':
			$args['meta_key'] = '_fc_date_start';
			$args['meta_type'] = 'DATE';
			$args['orderby'] = 'meta_value';
			$args['order'] = 'ASC';
			break;
		default:
			$args['orderby'] = 'date';
			$args['order'] = 'DESC';
	}
	return $args;
}

/** Pagination bergaya lingkaran. $param = nama query var halaman, $anchor = id section. */
function fc_pagination($query, $param, $anchor) {
	$total = (int) $query->max_num_pages;
	if ($total < 2) {
		return;
	}
	$cur = isset($_GET[$param]) ? max(1, min($total, (int) $_GET[$param])) : 1;
	$url = function ($n) use ($param, $anchor) {
		return esc_url(add_query_arg($param, $n) . '#' . $anchor);
	};
	$start = max(1, min($cur - 2, $total - 4));
	$end = min($total, $start + 4);

	echo '<nav class="fc-pagination" aria-label="Halaman ' . esc_attr($anchor) . '">';
	if ($cur > 1) {
		echo '<a class="fc-page fc-page--nav" href="' . $url($cur - 1) . '" aria-label="Halaman sebelumnya">' . fc_icon('chevron-left', 16) . '</a>';
	} else {
		echo '<span class="fc-page fc-page--nav is-disabled" aria-disabled="true">' . fc_icon('chevron-left', 16) . '</span>';
	}
	for ($i = $start; $i <= $end; $i++) {
		if ($i === $cur) {
			echo '<span class="fc-page is-current" aria-current="page">' . (int) $i . '</span>';
		} else {
			echo '<a class="fc-page" href="' . $url($i) . '">' . (int) $i . '</a>';
		}
	}
	if ($cur < $total) {
		echo '<a class="fc-page fc-page--nav" href="' . $url($cur + 1) . '" aria-label="Halaman berikutnya">' . fc_icon('chevron-right', 16) . '</a>';
	} else {
		echo '<span class="fc-page fc-page--nav is-disabled" aria-disabled="true">' . fc_icon('chevron-right', 16) . '</span>';
	}
	echo '</nav>';
}
