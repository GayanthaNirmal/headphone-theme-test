<?php
/**
 * Template Name: Contact
 * @package AuraAudio
 */
get_header(); ?>
<main id="primary" class="aura-page">
    <div class="aura-container">
        <div style="text-align:center;padding-top:40px;" data-aura-reveal>
            <span class="aura-section-tag">Get in Touch</span>
            <h1 class="aura-page__title" style="font-size:clamp(32px,5vw,48px);">Contact <span class="aura-text-accent">Us</span></h1>
            <p class="aura-section-subtitle" style="margin:16px auto 60px;">Have a question, need support, or want to learn more? We'd love to hear from you.</p>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:48px;" data-aura-reveal>
            <!-- Contact Form -->
            <div style="background:var(--bg-card);border:1px solid var(--glass-border);border-radius:var(--radius-lg);padding:40px;">
                <h3 style="font-family:var(--font-display);font-size:20px;margin-bottom:24px;">Send us a Message</h3>
                <form id="aura-contact-form">
                    <div class="aura-form-group">
                        <label class="aura-form-label">Full Name *</label>
                        <input type="text" name="name" class="aura-form-input" required>
                    </div>
                    <div class="aura-form-group">
                        <label class="aura-form-label">Email Address *</label>
                        <input type="email" name="email" class="aura-form-input" required>
                    </div>
                    <div class="aura-form-group">
                        <label class="aura-form-label">Subject</label>
                        <input type="text" name="subject" class="aura-form-input">
                    </div>
                    <div class="aura-form-group">
                        <label class="aura-form-label">Message *</label>
                        <textarea name="message" class="aura-form-textarea" required></textarea>
                    </div>
                    <button type="submit" class="aura-btn aura-btn--primary aura-btn--lg" style="width:100%;justify-content:center;">Send Message</button>
                    <p class="aura-contact-status" style="margin-top:12px;font-size:13px;" aria-live="polite"></p>
                </form>
            </div>

            <!-- Contact Info -->
            <div>
                <?php
                $info = array(
                    array( 'Email', 'support@auraaudio.com', 'For general inquiries and support' ),
                    array( 'Phone', '+1 (555) 123-4567', 'Mon - Fri, 9AM - 6PM EST' ),
                    array( 'Headquarters', 'San Francisco, CA', '123 Audio Way, Suite 100' ),
                    array( 'Social', '@auraaudio', 'Follow us for the latest updates' ),
                );
                foreach ( $info as $item ) : ?>
                    <div style="background:var(--bg-card);border:1px solid var(--glass-border);border-radius:var(--radius-lg);padding:28px;margin-bottom:16px;">
                        <h4 style="font-size:13px;text-transform:uppercase;letter-spacing:2px;color:var(--accent);margin-bottom:8px;"><?php echo esc_html( $item[0] ); ?></h4>
                        <p style="font-size:18px;font-weight:600;margin-bottom:4px;"><?php echo esc_html( $item[1] ); ?></p>
                        <p style="font-size:13px;color:var(--text-muted);"><?php echo esc_html( $item[2] ); ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <?php the_content(); ?>
    </div>
</main>

<script>
(function($){
    $('#aura-contact-form').on('submit', function(e) {
        e.preventDefault();
        var form = $(this), status = form.find('.aura-contact-status');
        $.ajax({
            url: auraAjax.ajaxUrl, type: 'POST',
            data: { action:'aura_contact', nonce:auraAjax.nonce,
                name: form.find('[name=name]').val(),
                email: form.find('[name=email]').val(),
                subject: form.find('[name=subject]').val(),
                message: form.find('[name=message]').val()
            },
            success: function(res) {
                status.text(res.data.message).css('color', res.success ? 'var(--accent)' : '#ff4444');
                if (res.success) form[0].reset();
            }
        });
    });
})(jQuery);
</script>
<?php get_footer();
