<?php
if (!defined('ABSPATH')) {
	exit;
}

add_action('add_meta_boxes', function () {
	add_meta_box('fc_training', 'Detail Pelatihan', 'fc_render_training_box', 'pelatihan', 'normal', 'high');
});

function fc_render_training_box($post) {
	wp_nonce_field('fc_training', 'fc_training_nonce');
	$v = function ($k) use ($post) {
		return get_post_meta($post->ID, '_fc_' . $k, true);
	};
	$method = $v('method') ?: 'offline';
	?>
	<style>
		.fc-mb{display:grid;grid-template-columns:1fr 1fr;gap:14px 20px}
		.fc-mb label{display:block;font-weight:600;margin-bottom:4px}
		.fc-mb input[type=text],.fc-mb input[type=date],.fc-mb select,.fc-mb textarea{width:100%}
		.fc-mb .full{grid-column:1/-1}
		.fc-mb small{display:block;color:#646970;margin-top:3px}
	</style>
	<div class="fc-mb">
		<div>
			<label><input type="checkbox" name="fc_certified" value="1" <?php checked($v('certified'), '1'); ?>> Pelatihan bersertifikasi</label>
			<small>Dicentang = tampil di bagian "Sertifikasi", kosong = "Non Sertifikasi".</small>
		</div>
		<div>
			<label for="fc_method">Metode</label>
			<select id="fc_method" name="fc_method">
				<option value="offline" <?php selected($method, 'offline'); ?>>Tatap Muka (Offline)</option>
				<option value="online" <?php selected($method, 'online'); ?>>Online</option>
			</select>
		</div>
		<div>
			<label for="fc_city">Kota</label>
			<input type="text" id="fc_city" name="fc_city" value="<?php echo esc_attr($v('city')); ?>" placeholder="Yogyakarta">
		</div>
		<div>
			<label for="fc_badge">Keterangan sertifikat (kotak biru di halaman detail)</label>
			<input type="text" id="fc_badge" name="fc_badge" value="<?php echo esc_attr($v('badge')); ?>" placeholder="Termasuk Sertifikat Kompetensi KEMNAKER RI (Lulus Ujian Evaluasi)">
		</div>
		<div>
			<label for="fc_date_start">Tanggal mulai</label>
			<input type="date" id="fc_date_start" name="fc_date_start" value="<?php echo esc_attr($v('date_start')); ?>">
		</div>
		<div>
			<label for="fc_date_end">Tanggal selesai (opsional)</label>
			<input type="date" id="fc_date_end" name="fc_date_end" value="<?php echo esc_attr($v('date_end')); ?>">
		</div>
		<div class="full">
			<label for="fc_modules">Modul yang dipelajari</label>
			<textarea id="fc_modules" name="fc_modules" rows="8"><?php echo esc_textarea($v('modules')); ?></textarea>
			<small>Satu modul per baris. Awali baris dengan <code>#</code> untuk judul kelompok, contoh: <code># Kelompok Dasar</code>.</small>
		</div>
		<div>
			<label for="fc_requirements">Persyaratan peserta</label>
			<textarea id="fc_requirements" name="fc_requirements" rows="5"><?php echo esc_textarea($v('requirements')); ?></textarea>
			<small>Satu poin per baris.</small>
		</div>
		<div>
			<label for="fc_facilities">Fasilitas</label>
			<textarea id="fc_facilities" name="fc_facilities" rows="5"><?php echo esc_textarea($v('facilities')); ?></textarea>
			<small>Satu poin per baris.</small>
		</div>
		<div>
			<label for="fc_methods">Training method</label>
			<textarea id="fc_methods" name="fc_methods" rows="5"><?php echo esc_textarea($v('methods')); ?></textarea>
			<small>Satu poin per baris.</small>
		</div>
		<div>
			<label for="fc_schedule">Jadwal tersedia</label>
			<textarea id="fc_schedule" name="fc_schedule" rows="5"><?php echo esc_textarea($v('schedule')); ?></textarea>
			<small>Satu jadwal per baris: <code>Tanggal | Tempat | Kota</code></small>
		</div>
	</div>
	<p class="description" style="margin-top:14px">Deskripsi "Tentang Pelatihan" diambil dari editor utama, dan foto dari Featured Image.</p>
	<?php
}

add_action('save_post_pelatihan', function ($post_id) {
	if (!isset($_POST['fc_training_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['fc_training_nonce'])), 'fc_training')) {
		return;
	}
	if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
		return;
	}
	if (!current_user_can('edit_post', $post_id)) {
		return;
	}

	$text = function ($k) {
		return isset($_POST[$k]) ? sanitize_text_field(wp_unslash($_POST[$k])) : '';
	};
	$area = function ($k) {
		return isset($_POST[$k]) ? sanitize_textarea_field(wp_unslash($_POST[$k])) : '';
	};
	$date = function ($k) use ($text) {
		$d = $text($k);
		return preg_match('/^\d{4}-\d{2}-\d{2}$/', $d) ? $d : '';
	};

	update_post_meta($post_id, '_fc_certified', empty($_POST['fc_certified']) ? '0' : '1');
	update_post_meta($post_id, '_fc_method', $text('fc_method') === 'online' ? 'online' : 'offline');
	update_post_meta($post_id, '_fc_city', $text('fc_city'));
	update_post_meta($post_id, '_fc_badge', $text('fc_badge'));
	update_post_meta($post_id, '_fc_date_start', $date('fc_date_start'));
	update_post_meta($post_id, '_fc_date_end', $date('fc_date_end'));
	foreach (['modules', 'requirements', 'facilities', 'methods', 'schedule'] as $k) {
		update_post_meta($post_id, '_fc_' . $k, $area('fc_' . $k));
	}
});
