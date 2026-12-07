<?php
if (!defined('ABSPATH')) {
	exit;
}

/** CPT "pelatihan", taksonomi "kategori_pelatihan", dan CPT "pendaftaran" (inbox form). */
function fc_register_types() {
	register_post_type('pelatihan', [
		'labels' => [
			'name'               => 'Pelatihan',
			'singular_name'      => 'Pelatihan',
			'add_new_item'       => 'Tambah Pelatihan',
			'edit_item'          => 'Ubah Pelatihan',
			'new_item'           => 'Pelatihan Baru',
			'view_item'          => 'Lihat Pelatihan',
			'search_items'       => 'Cari Pelatihan',
			'not_found'          => 'Belum ada pelatihan.',
			'not_found_in_trash' => 'Tidak ada pelatihan di tempat sampah.',
			'all_items'          => 'Semua Pelatihan',
		],
		'public'       => true,
		'has_archive'  => 'pelatihan',
		'rewrite'      => ['slug' => 'pelatihan', 'with_front' => false],
		'menu_icon'    => 'dashicons-welcome-learn-more',
		'menu_position' => 20,
		'supports'     => ['title', 'editor', 'thumbnail', 'excerpt'],
		'show_in_rest' => true,
	]);

	register_taxonomy('kategori_pelatihan', 'pelatihan', [
		'labels' => [
			'name'          => 'Kategori Pelatihan',
			'singular_name' => 'Kategori',
			'add_new_item'  => 'Tambah Kategori',
		],
		'hierarchical'      => true,
		'show_admin_column' => true,
		'show_in_rest'      => true,
		'rewrite'           => ['slug' => 'kategori-pelatihan', 'with_front' => false],
	]);

	register_post_type('pendaftaran', [
		'labels' => [
			'name'          => 'Pendaftaran',
			'singular_name' => 'Pendaftaran',
			'all_items'     => 'Semua Pendaftaran',
			'edit_item'     => 'Detail Pendaftaran',
			'not_found'     => 'Belum ada pendaftaran masuk.',
		],
		'public'              => false,
		'show_ui'             => true,
		'exclude_from_search' => true,
		'menu_icon'           => 'dashicons-clipboard',
		'menu_position'       => 21,
		'supports'            => ['title'],
		'capability_type'     => 'post',
		'capabilities'        => ['create_posts' => 'do_not_allow'],
		'map_meta_cap'        => true,
	]);
}
add_action('init', 'fc_register_types');

/* ---------- Tampilan admin untuk Pendaftaran ---------- */

add_filter('manage_pendaftaran_posts_columns', function ($cols) {
	return [
		'cb'         => $cols['cb'],
		'title'      => 'Pendaftar',
		'fc_company' => 'Perusahaan',
		'fc_contact' => 'Kontak',
		'fc_type'    => 'Jenis form',
		'date'       => $cols['date'],
	];
});

add_action('manage_pendaftaran_posts_custom_column', function ($col, $id) {
	$d = get_post_meta($id, '_fc_data', true);
	$d = is_array($d) ? $d : [];
	if ($col === 'fc_company') {
		echo esc_html($d['perusahaan'] ?? '-');
	} elseif ($col === 'fc_contact') {
		echo esc_html(($d['email'] ?? '-') . ' / ' . ($d['hp'] ?? '-'));
	} elseif ($col === 'fc_type') {
		echo get_post_meta($id, '_fc_form_type', true) === 'wizard' ? 'Pendaftaran bertahap' : 'Form detail pelatihan';
	}
}, 10, 2);

add_action('add_meta_boxes', function () {
	add_meta_box('fc_reg_data', 'Data pendaftaran', function ($post) {
		$d = get_post_meta($post->ID, '_fc_data', true);
		if (!is_array($d) || !$d) {
			echo '<p>Tidak ada data.</p>';
			return;
		}
		$labels = fc_field_labels();
		echo '<table class="widefat striped"><tbody>';
		foreach ($d as $k => $v) {
			echo '<tr><th style="width:200px">' . esc_html($labels[$k] ?? $k) . '</th><td>' . nl2br(esc_html($v)) . '</td></tr>';
		}
		echo '</tbody></table>';
	}, 'pendaftaran', 'normal', 'high');
});
