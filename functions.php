<?php
/**
 * Fresh Consultant — functions & definitions.
 */
if (!defined('ABSPATH')) {
	exit;
}

define('FC_VERSION', '1.0.0');

require_once get_theme_file_path('inc/helpers.php');
require_once get_theme_file_path('inc/post-types.php');
require_once get_theme_file_path('inc/meta-boxes.php');
require_once get_theme_file_path('inc/forms.php');
require_once get_theme_file_path('inc/demo-data.php');

add_action('after_setup_theme', function () {
	add_theme_support('title-tag');
	add_theme_support('post-thumbnails');
	add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script']);
	add_theme_support('custom-logo', ['height' => 60, 'width' => 170, 'flex-width' => true, 'flex-height' => true]);
	add_image_size('fc-card', 240, 240, true);
	add_image_size('fc-hero', 1200, 800, true);
	register_nav_menus([
		'primary' => __('Menu Utama', 'fresh-consultant'),
		'footer'  => __('Menu Footer', 'fresh-consultant'),
	]);
});

add_action('wp_enqueue_scripts', function () {
	wp_enqueue_style(
		'fc-fonts',
		'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap',
		[],
		null
	);
	wp_enqueue_style('fc-main', get_theme_file_uri('assets/css/main.css'), ['fc-fonts'], FC_VERSION);
	wp_enqueue_script('fc-main', get_theme_file_uri('assets/js/main.js'), [], FC_VERSION, true);
	wp_localize_script('fc-main', 'fcData', [
		'ajaxUrl' => admin_url('admin-ajax.php'),
		'nonce'   => wp_create_nonce('fc_form'),
		'i18n'    => [
			'required' => 'Kolom ini wajib diisi.',
			'email'    => 'Format email belum benar, contoh: nama@perusahaan.com.',
			'phone'    => 'Nomor HP hanya boleh berisi angka, spasi, +, atau tanda hubung (8–20 karakter).',
			'number'   => 'Isi dengan angka bulat lebih dari 0.',
			'sending'  => 'Mengirim…',
			'netError' => 'Koneksi bermasalah. Periksa internet Anda lalu coba kirim lagi.',
			'invalid'  => 'Beberapa kolom belum sesuai. Periksa kolom yang ditandai.',
		],
	]);
});

/* Arsip pelatihan menampilkan dua daftar sendiri (WP_Query), jadi query utama dibuat ringan. */
add_action('pre_get_posts', function ($q) {
	if (!is_admin() && $q->is_main_query() && $q->is_post_type_archive('pelatihan')) {
		$q->set('posts_per_page', 1);
		$q->set('no_found_rows', true);
	}
});
