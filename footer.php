<?php
/** Footer situs. */
if (!defined('ABSPATH')) {
	exit;
}
$c = fc_company();
$img = function ($file) {
	return fc_asset('images/' . $file);
};
?>
</main>

<footer class="site-footer">
	<div class="fc-container">
		<div class="site-footer__grid">
			<div class="site-footer__about">
				<a class="site-logo" href="<?php echo esc_url(home_url('/')); ?>" aria-label="Beranda">
					<?php echo fc_logo(true); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				</a>
				<h2 class="site-footer__company"><?php echo esc_html($c['name']); ?></h2>
				<p class="site-footer__address"><?php echo esc_html($c['address']); ?></p>
				<div class="site-footer__certs">
					<div>
						<p class="site-footer__label">Terdaftar di</p>
						<img class="cert cert--alpk3" src="<?php echo esc_url($img('alpk3.svg')); ?>" alt="ALPK3 Indonesia" width="182" height="62">
					</div>
					<div>
						<p class="site-footer__label">Tersertifikasi</p>
						<div class="cert-row">
							<img class="cert cert--iso" src="<?php echo esc_url($img('iso-9001.svg')); ?>" alt="ISO 9001:2015" width="62" height="62">
							<img class="cert cert--iso" src="<?php echo esc_url($img('iso-45001.svg')); ?>" alt="ISO 45001:2018" width="62" height="62">
						</div>
					</div>
				</div>
			</div>

			<nav class="site-footer__nav" aria-label="Navigasi footer">
				<h2 class="site-footer__title">Navigasi</h2>
				<?php
				wp_nav_menu([
					'theme_location' => 'footer',
					'container'      => false,
					'menu_class'     => 'menu',
					'fallback_cb'    => 'fc_footer_menu_fallback',
					'depth'          => 1,
				]);
				?>
			</nav>

			<div class="site-footer__help" id="kontak">
				<h2 class="site-footer__title">Butuh bantuan?</h2>
				<div class="contact">
					<span class="contact__icon"><?php echo fc_icon('phone', 18); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
					<div>
						<strong>Kontak</strong>
						<a href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', $c['phone'])); ?>"><?php echo esc_html($c['phone']); ?></a>
					</div>
				</div>
				<div class="contact">
					<span class="contact__icon"><?php echo fc_icon('mail', 18); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
					<div>
						<strong>Email</strong>
						<a href="mailto:<?php echo esc_attr($c['email']); ?>"><?php echo esc_html($c['email']); ?></a>
					</div>
				</div>
			</div>
		</div>

		<div class="site-footer__bottom">
			<p>Copyright <?php echo esc_html(wp_date('Y')); ?>. <?php echo esc_html($c['name']); ?></p>
			<ul class="social">
				<?php foreach ($c['social'] as $network => $url) : ?>
					<li><a href="<?php echo esc_url($url); ?>" aria-label="<?php echo esc_attr(ucfirst($network)); ?>" target="_blank" rel="noopener noreferrer"><?php echo fc_icon($network, 16); // phpcs:ignore WordPress.Security.EscapeOutput ?></a></li>
				<?php endforeach; ?>
			</ul>
		</div>
	</div>
</footer>

<div class="fc-toasts" id="fc-toasts" aria-live="polite" aria-atomic="false"></div>
<?php wp_footer(); ?>
</body>
</html>
