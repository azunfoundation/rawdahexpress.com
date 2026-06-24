<?php
/**
 * 404 Error Page Template
 * @package Rawdah_Express
 */
get_header();
?>

<section class="re-page-hero" style="min-height:70vh;display:flex;align-items:center;">
    <div class="re-container re-page-hero__content" style="padding:4rem 0;">
        <div class="re-animate" style="text-align:center;">
            <div style="font-size:8rem;line-height:1;margin-bottom:1rem;opacity:.15;font-family:'Playfair Display',serif;color:#C5A572;">404</div>
            <span class="re-page-hero__label">Page Not Found</span>
            <h1 class="re-page-hero__title" style="margin-top:.5rem;">This Page Doesn't Exist</h1>
            <p class="re-page-hero__subtitle">The page you're looking for may have been moved, deleted, or the URL may be incorrect.</p>
            <div style="display:flex;gap:1rem;justify-content:center;flex-wrap:wrap;margin-top:2rem;">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="re-btn re-btn--primary re-btn--large">Go Home</a>
                <a href="<?php echo esc_url(home_url('/umrah-packages/')); ?>" class="re-btn re-btn--outline re-btn--large">View Packages</a>
                <a href="<?php echo esc_url(home_url('/contact')); ?>" class="re-btn re-btn--outline re-btn--large">Contact Us</a>
            </div>
            <div style="margin-top:3rem;padding-top:2rem;border-top:1px solid rgba(255,255,255,.15);">
                <p style="color:rgba(255,255,255,.6);margin-bottom:1rem;font-size:.9rem;">Or search for what you need:</p>
                <?php get_search_form(); ?>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>
