<?php
/**
 * Footer Widgets Template Part
 * @package AuraAudio
 */
?>
<div class="aura-footer__widgets">
    <?php for ( $i = 1; $i <= 4; $i++ ) : ?>
        <?php if ( is_active_sidebar( "footer-{$i}" ) ) : ?>
            <div class="aura-footer__widget-col">
                <?php dynamic_sidebar( "footer-{$i}" ); ?>
            </div>
        <?php endif; ?>
    <?php endfor; ?>
</div>
