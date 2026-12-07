<?php
if (!defined('ABSPATH')) {
	exit;
}

/**
 * Saat tema diaktifkan: buat data contoh (hanya sekali) dan halaman Pendaftaran Pelatihan.
 * Data contoh bisa dihapus dari dashboard tanpa memengaruhi tema.
 */
function fc_on_activate() {
	fc_register_types();
	fc_seed_demo();
	flush_rewrite_rules();
}
add_action('after_switch_theme', 'fc_on_activate');

function fc_seed_demo() {
	if (get_option('fc_demo_seeded')) {
		return;
	}

	// Halaman form pendaftaran bertahap.
	if (!get_page_by_path('pendaftaran-pelatihan')) {
		$page_id = wp_insert_post([
			'post_type'   => 'page',
			'post_status' => 'publish',
			'post_title'  => 'Pendaftaran Pelatihan',
			'post_name'   => 'pendaftaran-pelatihan',
		]);
		if ($page_id && !is_wp_error($page_id)) {
			update_post_meta($page_id, '_wp_page_template', 'page-pendaftaran.php');
		}
	}

	if (wp_count_posts('pelatihan')->publish > 0) {
		update_option('fc_demo_seeded', 1);
		return;
	}

	$cats = [];
	foreach (['K3 & Safety', 'Manajemen Mutu', 'Lingkungan Hidup'] as $name) {
		$t = term_exists($name, 'kategori_pelatihan');
		if (!$t) {
			$t = wp_insert_term($name, 'kategori_pelatihan');
		}
		if (!is_wp_error($t)) {
			$cats[$name] = (int) (is_array($t) ? $t['term_id'] : $t);
		}
	}

	$cities = ['Yogyakarta', 'Jakarta', 'Surabaya', 'Bandung'];
	$base = strtotime('2026-09-12');

	// Pelatihan contoh pertama: lengkap, mengikuti halaman detail pada desain.
	$first = wp_insert_post([
		'post_type'    => 'pelatihan',
		'post_status'  => 'publish',
		'post_title'   => 'Pembinaan dan Sertifikasi Tenaga Kerja Bangunan Tinggi (TKBT) Tingkat 2 by KEMNAKER RI',
		'post_content' => "Terjatuh dari ketinggian adalah salah satu penyebab kematian paling umum di lokasi konstruksi. Dalam setiap jenis usaha, bekerja di ketinggian adalah kegiatan berisiko tinggi. Bekerja dari tangga, perancah dan platform adalah contoh yang jelas, tetapi ada banyak kegiatan yang lebih di mana orang diharuskan untuk bekerja di ketinggian.\n\nContohnya termasuk bekerja pada atap dan di atas tangki, lubang dan struktur. Pelatihan Kesadaran \"Bekerja di Ketinggian\" dirancang untuk menyediakan personil dengan kemampuan untuk mengenali potensi cedera serius saat bekerja di ketinggian dan menentukan metode yang aman yang tersedia untuk meminimalkan risiko.\n\nMengurangi kecelakaan di tempat kerja adalah praktik manajemen yang baik. Bukan hanya tidak membuat tenaga kerja Anda bahagia, tetapi Anda akan menuai manfaat melalui meningkatkan output dan mengurangi risiko denda dan klaim kompensasi. Pelatihan ini dirancang untuk membekali pekerja dengan pengetahuan dan keterampilan untuk bekerja dengan aman dalam setiap situasi ketinggian.",
		'meta_input'   => [
			'_fc_certified'  => '1',
			'_fc_badge'      => 'Termasuk Sertifikat Kompetensi KEMNAKER RI (Lulus Ujian Evaluasi)',
			'_fc_method'     => 'offline',
			'_fc_city'       => 'Yogyakarta',
			'_fc_date_start' => '2026-09-02',
			'_fc_date_end'   => '2026-09-04',
			'_fc_modules'    => "# Kelompok Dasar\nPeraturan Perundang-Undangan K3 dalam Pekerjaan Pada Ketinggian (2JP)\n# Kelompok Inti\nKarakteristik Lantai Kerja Tetap dan Lantai Kerja Sementara (1JP)\nAlat Pencegah dan Penahan Jatuh Kolektif serta Alat Pembatas Gerak (1JP)\nPrinsip Penerapan Faktor Jatuh (1JP)\nTeori dan Praktek Bergerak Horizontal atau Vertikal Menggunakan Struktur Bangunan (4JP)\nTeori dan Praktek Teknik Bekerja Aman pada Struktur Bangunan dan Bekerja dengan Posisi Miring dan Struktur Miring (1JP)\nTeori dan Praktek Teknik Menaikkan dan Menurunkan Barang dengan Sistem Katrol (1JP)\n# Kelompok Penunjang\nTeori dan Praktek Upaya Penyelamatan dalam Keadaan Darurat (2JP)",
			'_fc_requirements' => "Berpendidikan sekurang-kurangnya berpendidikan SD\nBerbadan sehat\nBerkelakuan baik\nBekerja penuh di instansi yang bersangkutan",
			'_fc_facilities'   => "Training Kit\nHandout\nSertifikat\n1x Makan Siang & 2x Coffee Break\nSouvenir",
			'_fc_methods'      => "Pre Test\nPresentation\nDiscussion\nCase Study\nPost Test\nEvaluation",
			'_fc_schedule'     => '12 – 16 Agustus 2026 | - | Yogyakarta',
		],
	]);
	if ($first && !is_wp_error($first) && isset($cats['K3 & Safety'])) {
		wp_set_object_terms($first, [$cats['K3 & Safety']], 'kategori_pelatihan');
	}

	$sert = ['Pelatihan Ahli K3 Umum', 'Ahli K3 Konstruksi', 'Ahli K3 Listrik', 'Ahli K3 Lingkungan Kerja', 'Auditor SMK3', 'Operator Forklift', 'Ahli K3 Kimia', 'Petugas P3K di Tempat Kerja', 'Ahli K3 Pesawat Angkat', 'Petugas Penanggulangan Kebakaran', 'Ahli K3 Pesawat Uap & Bejana Tekan'];
	$non = ['Basic Fire Safety', 'Manajemen Risiko K3', 'Hazard Identification Workshop', 'Safety Leadership', 'Investigasi Kecelakaan Kerja', 'Budaya K3 di Tempat Kerja', 'Dasar Pengelolaan Limbah B3', 'Internal Audit ISO 9001', 'Penerapan ISO 45001', 'Ergonomi di Tempat Kerja', 'Emergency Response Team', 'Safety Induction untuk Kontraktor'];
	$cat_names = array_keys($cats);

	foreach ([[$sert, '1'], [$non, '0']] as $group) {
		foreach ($group[0] as $i => $title) {
			$cat = $cat_names ? $cat_names[$i % count($cat_names)] : '';
			$id = wp_insert_post([
				'post_type'    => 'pelatihan',
				'post_status'  => 'publish',
				'post_title'   => $title,
				'post_content' => 'Program pelatihan ' . strtolower($title) . ' yang dirancang agar peserta memahami dasar teori, regulasi, dan praktik penerapannya di tempat kerja. Isi halaman ini dapat diganti dari dashboard WordPress.',
				'meta_input'   => [
					'_fc_certified'  => $group[1],
					'_fc_method'     => $i % 3 === 0 ? 'offline' : 'online',
					'_fc_city'       => $cities[$i % count($cities)],
					'_fc_date_start' => gmdate('Y-m-d', $base + ($i * 7 * DAY_IN_SECONDS)),
					'_fc_date_end'   => '',
					'_fc_facilities' => "Training Kit\nHandout\nSertifikat",
					'_fc_methods'    => "Presentation\nDiscussion\nPost Test",
				],
			]);
			if ($id && !is_wp_error($id) && $cat && isset($cats[$cat])) {
				wp_set_object_terms($id, [$cats[$cat]], 'kategori_pelatihan');
			}
		}
	}

	update_option('fc_demo_seeded', 1);
}
