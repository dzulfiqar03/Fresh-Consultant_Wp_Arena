<?php
/** Form pendaftaran singkat di sisi halaman detail pelatihan. */
if (!defined('ABSPATH')) {
	exit;
}
$field = function ($id, $label, $type, $placeholder, $rules, $value = '', $autocomplete = '') {
	?>
	<div class="fc-field" data-field="<?php echo esc_attr($id); ?>">
		<label for="qf-<?php echo esc_attr($id); ?>"><?php echo esc_html($label); ?> <span class="req" aria-hidden="true">*</span></label>
		<?php if ($type === 'textarea') : ?>
			<textarea id="qf-<?php echo esc_attr($id); ?>" name="<?php echo esc_attr($id); ?>" rows="2" placeholder="<?php echo esc_attr($placeholder); ?>" data-rules="<?php echo esc_attr($rules); ?>" aria-describedby="qf-<?php echo esc_attr($id); ?>-err"></textarea>
		<?php else : ?>
			<input id="qf-<?php echo esc_attr($id); ?>" type="<?php echo esc_attr($type); ?>" name="<?php echo esc_attr($id); ?>" value="<?php echo esc_attr($value); ?>" placeholder="<?php echo esc_attr($placeholder); ?>" data-rules="<?php echo esc_attr($rules); ?>" autocomplete="<?php echo esc_attr($autocomplete); ?>" aria-describedby="qf-<?php echo esc_attr($id); ?>-err">
		<?php endif; ?>
		<p class="fc-error" id="qf-<?php echo esc_attr($id); ?>-err" role="alert"></p>
	</div>
	<?php
};
?>
<form class="fc-form" id="daftar" method="post" novalidate data-fc-form data-form-type="quick">
	<input type="hidden" name="action" value="fc_register">
	<input type="hidden" name="form_type" value="quick">
	<input type="hidden" name="pelatihan_id" value="<?php echo (int) get_the_ID(); ?>">
	<div class="fc-hp" aria-hidden="true">
		<label>Jangan diisi <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
	</div>

	<?php
	$field('nama', 'Nama Lengkap', 'text', 'Masukkan nama lengkap Anda', 'required', '', 'name');
	$field('perusahaan', 'Nama Perusahaan', 'text', 'Masukkan nama perusahaan', 'required', '', 'organization');
	$field('email', 'Email', 'email', 'Masukkan email Anda', 'required,email', '', 'email');
	$field('hp', 'No Hp', 'tel', 'Masukkan nomor HP Anda', 'required,phone', '', 'tel');
	$field('judul', 'Judul Pelatihan', 'text', 'Masukkan judul pelatihan', 'required', get_the_title());
	$field('pesan', 'Pesan', 'textarea', 'Tulis pesan Anda', 'required');
	?>

	<button class="btn btn--primary btn--block" type="submit"><span class="btn__label">Daftar Pelatihan Sekarang</span></button>
	<p class="fc-form__alt">Butuh pelatihan untuk banyak peserta? <a href="<?php echo esc_url(fc_register_url(get_the_ID())); ?>">Ajukan kebutuhan pelatihan</a></p>
</form>
