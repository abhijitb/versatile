<?php
/**
 * Title: Personal About Section
 * Slug: versatile/personal-about
 * Categories: versatile
 * Description: A portrait beside a short biography and a list of interests.
 * Keywords: personal, about, biography, profile
 *
 * @package Versatile
 */

?>
<!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|60","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"40%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:40%"><!-- wp:image {"sizeSlug":"large","style":{"border":{"radius":"24px"}}} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/patterns/portrait.svg' ); ?>" alt=""/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"60%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:60%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"0.75rem","fontStyle":"normal","fontWeight":"700","letterSpacing":"0.1em","textTransform":"uppercase"}},"textColor":"primary","fontFamily":"manrope"} -->
<p class="has-primary-color has-text-color has-manrope-font-family" style="font-size:0.75rem;font-style:normal;font-weight:700;letter-spacing:0.1em;text-transform:uppercase">About me</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"fontSize":"large"} -->
<h2 class="wp-block-heading has-large-font-size">What I care about</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>I have spent the last decade writing and building on the open web, always trying to explain complicated things simply.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"text-muted"} -->
<p class="has-text-muted-color has-text-color">When I am not writing, I am usually tinkering with small tools, walking long trails, or reading far too many books at once.</p>
<!-- /wp:paragraph -->

<!-- wp:list -->
<ul><!-- wp:list-item -->
<li>Design systems and typography</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Accessibility and inclusive interfaces</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Slow, deliberate craft</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"backgroundColor":"ink","textColor":"white"} -->
<div class="wp-block-button"><a class="wp-block-button__link has-white-color has-ink-background-color has-text-color has-background wp-element-button" href="<?php echo esc_url( versatile_pattern_cta_url() ); ?>">Say hello</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
