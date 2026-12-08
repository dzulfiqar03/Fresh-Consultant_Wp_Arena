<?php
/**
 * Template Name: Pendaftaran Pelatihan
 * Form pendaftaran 3 langkah.
 */
get_header();

$prefill = '';
$training_id = isset($_GET['pelatihan']) ? absint($_GET['pelatihan']) : 0;
if ($training_id && get_post_type($training_id) === 'pelatihan' && get_post_status($training_id) === 'publish') {
	$prefill = get_the_title($training_id);
} else {
	$training_id = 0;
}

$f = function ($id, $label, $type = 'text', $placeholder = '', $rules = '', $required = false, $value = '', $ac = '') {
	?>
	<div class="fc-field" data-field="<?php echo esc_attr($id); ?>">
		<label for="w-<?php echo esc_attr($id); ?>"><?php echo esc_html($label); ?><?php echo $required ? ' <span class="req" aria-hidden="true">*</span>' : ''; ?></label>
		<?php if ($type === 'textarea') : ?>
			<textarea id="w-<?php echo esc_attr($id); ?>" name="<?php echo esc_attr($id); ?>" rows="4" placeholder="<?php echo esc_attr($placeholder); ?>" data-rules="<?php echo esc_attr($rules); ?>" aria-describedby="w-<?php echo esc_attr($id); ?>-err"></textarea>
		<?php else : ?>
			<input id="w-<?php echo esc_attr($id); ?>" type="<?php echo esc_attr($type); ?>" name="<?php echo esc_attr($id); ?>" value="<?php echo esc_attr($value); ?>" placeholder="<?php echo esc_attr($placeholder); ?>" data-rules="<?php echo esc_attr($rules); ?>" autocomplete="<?php echo esc_attr($ac); ?>" <?php echo $type === 'number' ? 'min="1" step="1" inputmode="numeric"' : ''; ?> aria-describedby="w-<?php echo esc_attr($id); ?>-err">
		<?php endif; ?>
		<p class="fc-error" id="w-<?php echo esc_attr($id); ?>-err" role="alert"></p>
	</div>
	<?php
};
?>
<section class="fc-register">
	<div class="fc-container">
		<div class="fc-wizard">
			<aside class="fc-wizard__intro" aria-hidden="false">
				<h1>Pendaftaran<br>Pelatihan</h1>
				<p>Lengkapi data secara bertahap</p>
				<?php if (fc_asset_exists('images/register-worker.png')) : ?>
					<img class="fc-wizard__photo" src="<?php echo esc_url(fc_asset('images/register-worker.png')); ?>" alt="">
				<?php else : ?>
					<img class="fc-wizard__photo fc-wizard__photo--ph" src="<?php echo esc_url(fc_asset('images/helmet.svg')); ?>" alt="">
				<?php endif; ?>
			</aside>

			<div class="fc-wizard__body">
				<h2 class="fc-wizard__heading">Daftarkan kebutuhan pelatihan Anda</h2>

				<div class="fc-progress" role="progressbar" aria-valuemin="1" aria-valuemax="3" aria-valuenow="1" aria-label="Langkah pendaftaran">
					<span class="fc-progress__bar is-done"></span>
					<span class="fc-progress__bar"></span>
					<span class="fc-progress__bar"></span>
				</div>
				<div class="fc-progress__labels">
					<span id="fc-step-count">Langkah 1 dari 3</span>
					<span id="fc-step-name">Informasi Pelatihan</span>
				</div>

				<form class="fc-form fc-wizard-form" method="post" novalidate data-fc-form data-form-type="wizard" data-wizard>
					<input type="hidden" name="action" value="fc_register">
					<input type="hidden" name="form_type" value="wizard">
					<input type="hidden" name="pelatihan_id" value="<?php echo (int) $training_id; ?>">
					<div class="fc-hp" aria-hidden="true"><label>Jangan diisi <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>

					<fieldset class="fc-step is-active" data-step="1" data-title="Informasi Pelatihan">
						<legend class="fc-step__title">Informasi Pelatihan</legend>
						<div class="fc-row">
							<?php $f('judul', 'Judul Pelatihan', 'text', 'Masukkan judul pelatihan', '', false, $prefill); ?>
							<?php $f('jumlah', 'Jumlah Peserta', 'number', 'Contoh : 10 Peserta', 'number'); ?>
						</div>
						<?php $f('perusahaan', 'Nama Perusahaan', 'text', 'Masukkan nama perusahaan', 'required', true, '', 'organization'); ?>
					</fieldset>

					<fieldset class="fc-step" data-step="2" data-title="Data Kontak" hidden>
						<legend class="fc-step__title">Data Kontak</legend>
						<div class="fc-row">
							<?php $f('nama', 'Nama Lengkap (PIC)', 'text', 'Masukkan nama lengkap Anda', 'required', true, '', 'name'); ?>
							<?php $f('jabatan', 'Jabatan', 'text', 'Contoh : HRD Manager', '', false, '', 'organization-title'); ?>
						</div>
						<div class="fc-row">
							<?php $f('email', 'Email', 'email', 'Masukkan email Anda', 'required,email', true, '', 'email'); ?>
							<?php $f('hp', 'No Hp', 'tel', 'Masukkan nomor HP Anda', 'required,phone', true, '', 'tel'); ?>
						</div>
					</fieldset>

					<fieldset class="fc-step" data-step="3" data-title="Kebutuhan Pelatihan" hidden>
						<legend class="fc-step__title">Kebutuhan Pelatihan</legend>
						<div class="fc-field" data-field="metode">
							<span class="fc-label" id="w-metode-label">Metode pelatihan <span class="req" aria-hidden="true">*</span></span>
							<div class="fc-choices" role="radiogroup" aria-labelledby="w-metode-label">
								<?php foreach (['online' => 'Online', 'offline' => 'Tatap muka', 'hybrid' => 'Hybrid'] as $val => $lab) : ?>
									<label class="fc-choice"><input type="radio" name="metode" value="<?php echo esc_attr($val); ?>" data-rules="required"><span><?php echo esc_html($lab); ?></span></label>
								<?php endforeach; ?>
							</div>
							<p class="fc-error" id="w-metode-err" role="alert"></p>
						</div>
						<div class="fc-row">
							<?php $f('lokasi', 'Lokasi Pelatihan', 'text', 'Contoh : Yogyakarta'); ?>
							<?php $f('waktu', 'Perkiraan Waktu', 'text', 'Contoh : Oktober 2026'); ?>
						</div>
						<?php $f('catatan', 'Catatan Kebutuhan', 'textarea', 'Ceritakan kebutuhan atau tujuan pelatihan Anda'); ?>
					</fieldset>

					<div class="fc-wizard__actions">
						<button class="btn btn--ghost" type="button" data-prev hidden>Kembali</button>
						<button class="btn btn--primary" type="button" data-next>
							<span class="btn__label">Selanjutnya</span> <?php echo fc_icon('chevron-right', 16); // phpcs:ignore WordPress.Security.EscapeOutput ?>
						</button>
						<button class="btn btn--primary" type="submit" data-submit hidden><span class="btn__label">Kirim Pendaftaran</span></button>
					</div>
				</form>

				<div class="fc-success" hidden tabindex="-1">
					<span class="fc-success__icon"><?php echo fc_icon('check-circle', 40); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
					<h3>Pendaftaran terkirim</h3>
					<p data-success-text></p>
					<a class="btn btn--primary" href="<?php echo esc_url(get_post_type_archive_link('pelatihan')); ?>">Lihat pelatihan lainnya</a>
				</div>
			</div>
		</div>
	</div>
</section>
<?php
get_footer();
