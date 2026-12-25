<?php
/**
 * Title: Newsletter Intro
 * Slug: versatile/newsletter
 * Categories: versatile-sections
 * Description: A soft invitation to subscribe. The button links to your contact page; replace it with your newsletter plugin's block after inserting.
 * Keywords: newsletter, subscribe, email, signup
 *
 * @package Versatile
 */

?>
<!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}},"border":{"radius":"24px"}},"backgroundColor":"chip","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignwide has-chip-background-color has-background" style="border-radius:24px;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:paragraph {"align":"center","style":{"typography":{"fontSize":"0.75rem","fontStyle":"normal","fontWeight":"700","letterSpacing":"0.1em","textTransform":"uppercase"}},"textColor":"primary","fontFamily":"manrope"} -->
<p class="has-text-align-center has-primary-color has-text-color has-manrope-font-family" style="font-size:0.75rem;font-style:normal;font-weight:700;letter-spacing:0.1em;text-transform:uppercase">Newsletter</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textAlign":"center","fontSize":"large"} -->
<h2 class="wp-block-heading has-text-align-center has-large-font-size">Stay in the loop</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","textColor":"text-muted"} -->
<p class="has-text-align-center has-text-muted-color has-text-color">Occasional notes on new work, ideas, and things worth reading. No spam, ever.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button {"backgroundColor":"ink","textColor":"white"} -->
<div class="wp-block-button"><a class="wp-block-button__link has-white-color has-ink-background-color has-text-color has-background wp-element-button" href="<?php echo esc_url( versatile_pattern_cta_url() ); ?>">Get in touch</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
