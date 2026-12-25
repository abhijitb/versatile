<?php
/**
 * Title: Personal Introduction
 * Slug: versatile/personal-intro
 * Categories: versatile
 * Description: A portrait beside a short introduction with social links. Replace the image and the social profile URLs with your own after inserting.
 * Keywords: personal, profile, portrait, introduction, social
 *
 * @package Versatile
 */

?>
<!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|60","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"34%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:34%"><!-- wp:image {"sizeSlug":"large","style":{"border":{"radius":"999px"}},"className":"is-style-rounded"} -->
<figure class="wp-block-image size-large is-style-rounded"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/patterns/portrait.svg' ); ?>" alt=""/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"66%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:66%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"0.75rem","fontStyle":"normal","fontWeight":"700","letterSpacing":"0.1em","textTransform":"uppercase"}},"textColor":"primary","fontFamily":"manrope"} -->
<p class="has-primary-color has-text-color has-manrope-font-family" style="font-size:0.75rem;font-style:normal;font-weight:700;letter-spacing:0.1em;text-transform:uppercase">Hi, I'm Alex</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"fontSize":"huge"} -->
<h2 class="wp-block-heading has-huge-font-size">Writer, maker, and curious generalist</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"fontSize":"1.1875rem"}},"textColor":"text-muted"} -->
<p class="has-text-muted-color has-text-color" style="font-size:1.1875rem">I write about design, technology, and the small habits that make good work. This is where I share what I learn.</p>
<!-- /wp:paragraph -->

<!-- wp:social-links {"iconColor":"ink"} -->
<ul class="wp-block-social-links has-icon-color has-ink-icon-color"><!-- wp:social-link {"url":"#","service":"github"} /-->

<!-- wp:social-link {"url":"#","service":"linkedin"} /-->

<!-- wp:social-link {"url":"#","service":"mail"} /--></ul>
<!-- /wp:social-links -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"backgroundColor":"ink","textColor":"white"} -->
<div class="wp-block-button"><a class="wp-block-button__link has-white-color has-ink-background-color has-text-color has-background wp-element-button" href="<?php echo esc_url( versatile_pattern_posts_url() ); ?>">Read the blog</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
