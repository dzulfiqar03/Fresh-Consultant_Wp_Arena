<?php
if (!defined('ABSPATH')) {
	exit;
}

/** Definisi kolom: label, wajib atau tidak, dan tipe validasi. */
function fc_form_specs($type) {
	if ($type === 'wizard') {
		return [
			'judul'      => ['Judul pelatihan', false, 'text'],
			'jumlah'     => ['Jumlah peserta', false, 'number'],
			'perusahaan' => ['Nama perusahaan', true, 'text'],
			'nama'       => ['Nama lengkap (PIC)', true, 'text'],
			'jabatan'    => ['Jabatan', false, 'text'],
			'email'      => ['Email', true, 'email'],
			'hp'         => ['No HP', true, 'phone'],
			'metode'     => ['Metode pelatihan', true, 'metode'],
			'lokasi'     => ['Lokasi pelatihan', false, 'text'],
			'waktu'      => ['Perkiraan waktu', false, 'text'],
			'catatan'    => ['Catatan kebutuhan', false, 'textarea'],
		];
	}
	return [
		'nama'       => ['Nama lengkap', true, 'text'],
		'perusahaan' => ['Nama perusahaan', true, 'text'],
		'email'      => ['Email', true, 'email'],
		'hp'         => ['No HP', true, 'phone'],
		'judul'      => ['Judul pelatihan', true, 'text'],
		'pesan'      => ['Pesan', true, 'textarea'],
	];
}

function fc_field_labels() {
	$labels = [];
	foreach (['quick', 'wizard'] as $t) {
		foreach (fc_form_specs($t) as $k => $s) {
			$labels[$k] = $s[0];
		}
	}
	return $labels;
}

function fc_handle_registration() {
	check_ajax_referer('fc_form', 'nonce');

	// Honeypot: bot mengisi kolom tersembunyi. Pura-pura sukses, jangan simpan.
	if (!empty($_POST['website'])) {
		wp_send_json_success(['message' => 'Terima kasih.']);
	}

	// Batasi kiriman beruntun dari IP yang sama.
	$ip_key = 'fc_rate_' . md5(isset($_SERVER['REMOTE_ADDR']) ? sanitize_text_field(wp_unslash($_SERVER['REMOTE_ADDR'])) : 'x');
	if (get_transient($ip_key)) {
		wp_send_json_error(['message' => 'Tunggu beberapa detik sebelum mengirim lagi.'], 429);
	}

	$type = (isset($_POST['form_type']) && $_POST['form_type'] === 'wizard') ? 'wizard' : 'quick';
	$clean = [];
	$errors = [];

	foreach (fc_form_specs($type) as $key => $spec) {
		list($label, $required, $kind) = $spec;
		$raw = isset($_POST[$key]) ? wp_unslash($_POST[$key]) : '';
		$val = $kind === 'textarea' ? sanitize_textarea_field($raw) : sanitize_text_field($raw);

		if ($val === '') {
			if ($required) {
				$errors[$key] = $label . ' wajib diisi.';
			}
			continue;
		}
		if (mb_strlen($val) > ($kind === 'textarea' ? 2000 : 200)) {
			$errors[$key] = $label . ' terlalu panjang.';
			continue;
		}
		if ($kind === 'email' && !is_email($val)) {
			$errors[$key] = 'Format email belum benar.';
		} elseif ($kind === 'phone' && !preg_match('/^[0-9+\-\s()]{8,20}$/', $val)) {
			$errors[$key] = 'Nomor HP hanya boleh berisi angka, spasi, +, atau tanda hubung (8–20 karakter).';
		} elseif ($kind === 'number' && (!ctype_digit($val) || (int) $val < 1 || (int) $val > 100000)) {
			$errors[$key] = $label . ' harus berupa angka bulat lebih dari 0.';
		} elseif ($kind === 'metode' && !in_array($val, ['online', 'offline', 'hybrid'], true)) {
			$errors[$key] = 'Pilih salah satu metode pelatihan.';
		}
		$clean[$key] = $val;
	}

	if ($errors) {
		wp_send_json_error(['message' => 'Beberapa kolom belum sesuai. Periksa kolom yang ditandai.', 'fields' => $errors], 422);
	}

	$training_id = isset($_POST['pelatihan_id']) ? absint($_POST['pelatihan_id']) : 0;
	$nama = $clean['nama'];
	$perusahaan = $clean['perusahaan'];

	$post_id = wp_insert_post([
		'post_type'   => 'pendaftaran',
		'post_status' => 'private',
		'post_title'  => $nama . ' — ' . $perusahaan,
	], true);

	if (is_wp_error($post_id)) {
		wp_send_json_error(['message' => 'Data belum tersimpan karena kendala di server. Coba kirim lagi sebentar lagi.'], 500);
	}

	update_post_meta($post_id, '_fc_data', $clean);
	update_post_meta($post_id, '_fc_form_type', $type);
	if ($training_id) {
		update_post_meta($post_id, '_fc_training_id', $training_id);
	}
	set_transient($ip_key, 1, 15);

	// Email ke admin. Kegagalan kirim email tidak membatalkan pendaftaran (data sudah tersimpan).
	$labels = fc_field_labels();
	$body = '';
	foreach ($clean as $k => $v) {
		$body .= ($labels[$k] ?? $k) . ': ' . $v . "\n";
	}
	$body .= "\nLihat di dashboard: " . admin_url('post.php?post=' . $post_id . '&action=edit');
	$subject = '[Pendaftaran Pelatihan] ' . ($clean['judul'] ?? 'Kebutuhan pelatihan') . ' — ' . $perusahaan;
	$headers = ['Reply-To: ' . $nama . ' <' . $clean['email'] . '>'];
	wp_mail(get_option('admin_email'), $subject, $body, $headers);

	wp_send_json_success([
		'message' => 'Terima kasih, ' . $nama . '. Pendaftaran dari ' . $perusahaan . ' sudah kami terima. Tim kami akan segera menghubungi Anda.',
	]);
}
add_action('wp_ajax_fc_register', 'fc_handle_registration');
add_action('wp_ajax_nopriv_fc_register', 'fc_handle_registration');
