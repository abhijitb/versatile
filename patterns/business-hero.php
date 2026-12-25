<?php
/**
 * Title: Business Hero
 * Slug: versatile/business-hero
 * Categories: versatile
 * Description: A centered business hero with a primary and a secondary call-to-action.
 * Keywords: business, hero, call to action, services
 *
 * @package Versatile
 */

?>
<!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignwide" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)"><!-- wp:paragraph {"align":"center","style":{"typography":{"fontSize":"0.75rem","fontStyle":"normal","fontWeight":"700","letterSpacing":"0.1em","textTransform":"uppercase"}},"textColor":"primary","fontFamily":"manrope"} -->
<p class="has-text-align-center has-primary-color has-text-color has-manrope-font-family" style="font-size:0.75rem;font-style:normal;font-weight:700;letter-spacing:0.1em;text-transform:uppercase">Your company</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textAlign":"center","fontSize":"huge"} -->
<h2 class="wp-block-heading has-text-align-center has-huge-font-size">Grow with confidence</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","style":{"typography":{"fontSize":"1.1875rem"}},"textColor":"text-muted"} -->
<p class="has-text-align-center has-text-muted-color has-text-color" style="font-size:1.1875rem">We help small businesses look bigger, work smarter, and win the customers they deserve.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button {"backgroundColor":"ink","textColor":"white"} -->
<div class="wp-block-button"><a class="wp-block-button__link has-white-color has-ink-background-color has-text-color has-background wp-element-button" href="<?php echo esc_url( versatile_pattern_cta_url() ); ?>">Get started</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline","textColor":"ink"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link has-ink-color has-text-color wp-element-button" href="#services">View services</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
