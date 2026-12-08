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

<style>
    .btmNav {
        position: fixed;
        bottom: 1.5rem;
        right: 1.5rem;
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        transition: transform 0.5s ease-in-out;
        z-index: 50;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const scrollBtn = document.querySelector('.fc-hero__scroll');
        if (!scrollBtn) return;

        const downIcon = scrollBtn.querySelector('.is-down');
        const upIcon = scrollBtn.querySelector('.is-up');
        const scrollThreshold = 100;

        const updateScrollIcon = () => {
            const isScrolled = window.scrollY > scrollThreshold;

            if (downIcon) downIcon.style.display = isScrolled ? 'none' : '';
            if (upIcon) upIcon.style.display = isScrolled ? '' : 'none';

            if (isScrolled) {
                scrollBtn.setAttribute('href', '#top');
                scrollBtn.setAttribute('aria-label', 'Kembali ke atas');
            } else {
                scrollBtn.setAttribute('href', '#fc-filter');
                scrollBtn.setAttribute('aria-label', 'Lanjut ke pencarian pelatihan');
            }
        };

        window.addEventListener('scroll', updateScrollIcon, {
            passive: true
        });
        updateScrollIcon();
    });
</script>