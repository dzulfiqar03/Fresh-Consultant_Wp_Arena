<?php
/** Kartu pelatihan (dipakai di daftar dan "Pelatihan yang Mungkin Anda Butuhkan"). */
if (!defined('ABSPATH')) {
	exit;
}
$m = fc_training_meta(get_the_ID());
?>
<article class="fc-card">
	<a class="fc-card__link" href="<?php the_permalink(); ?>">
		<span class="fc-card__thumb">
			<?php if (has_post_thumbnail()) : ?>
				<?php the_post_thumbnail('fc-card', ['loading' => 'lazy', 'alt' => '']); ?>
			<?php else : ?>
				<img src="<?php echo esc_url(fc_asset('images/placeholder.svg')); ?>" alt="" loading="lazy" width="240" height="240">
			<?php endif; ?>
			<span class="fc-badge"><?php echo esc_html($m['method_short']); ?></span>
		</span>
		<span class="fc-card__body">
			<h3 class="fc-card__title"><?php the_title(); ?></h3>
			<?php if ($m['category'] || $m['city']) : ?>
				<span class="fc-card__meta">
					<?php if ($m['category']) : ?><span><?php echo esc_html($m['category']); ?></span><?php endif; ?>
					<?php if ($m['category'] && $m['city']) : ?><i class="fc-sep" aria-hidden="true"></i><?php endif; ?>
					<?php if ($m['city']) : ?><span><?php echo esc_html($m['city']); ?></span><?php endif; ?>
				</span>
			<?php endif; ?>
			<?php if ($m['date']) : ?>
				<span class="fc-card__date"><?php echo fc_icon('calendar', 14); // phpcs:ignore WordPress.Security.EscapeOutput ?> <?php echo esc_html($m['date']); ?></span>
			<?php endif; ?>
		</span>
	</a>
</article>
