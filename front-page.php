<?php

/** Beranda menampilkan daftar program pelatihan (desain tidak memuat halaman beranda terpisah). */
get_header();
get_template_part('template-parts/training-listing');
get_footer();

?>
<div>
    <a class="btmNav fc-hero__scroll" href="#fc-filter" aria-label="Lanjut ke pencarian pelatihan">
        <span class="fc-hero__scroll-icon is-down">
            <?php echo fc_icon('chevron-down', 24); // phpcs:ignore WordPress.Security.EscapeOutput 
            ?>
        </span>
        <span class="fc-hero__scroll-icon is-up" style="display: none;">
            <?php echo fc_icon('chevron-up', 24); // phpcs:ignore WordPress.Security.EscapeOutput 
            ?>
        </span>
    </a>
</div>