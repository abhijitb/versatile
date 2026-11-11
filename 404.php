<?php
/**
 * Template for displaying 404 error pages
 * Versatile WordPress Theme
 *
 * @package Versatile
 */

get_header(); ?>

<main class="site-main error-404-main">
	
	<!-- 404 Hero Section -->
	<section class="error-404-hero">
		<div class="container">
			<div class="error-404-content">
				
				<!-- 404 Animation/Graphic -->
				<div class="error-404-graphic">
					<div class="error-number">
						<span class="number-4">4</span>
						<span class="number-0">
							<i class="fas fa-search"></i>
						</span>
						<span class="number-4">4</span>
					</div>
					<div class="error-illustration">
						<i class="fas fa-exclamation-triangle"></i>
					</div>
				</div>
				
				<div class="error-404-text">
					<h1 class="error-title"><?php esc_html_e( 'Oops! Page Not Found', 'versatile' ); ?></h1>
					<p class="error-description">
						<?php esc_html_e( 'The page you are looking for might have been removed, had its name changed, or is temporarily unavailable.', 'versatile' ); ?>
					</p>
					
					<!-- Search Form -->
					<div class="error-search">
						<h3><?php esc_html_e( 'Try searching for what you need:', 'versatile' ); ?></h3>
						<form role="search" method="get" class="error-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
							<div class="search-input-group">
								<input type="search" 
										class="search-field" 
										placeholder="<?php esc_attr_e( 'Search...', 'versatile' ); ?>" 
										name="s" 
										title="<?php esc_attr_e( 'Search for:', 'versatile' ); ?>"
										autocomplete="off">
								<button type="submit" class="search-submit">
									<i class="fas fa-search"></i>
								</button>
							</div>
						</form>
					</div>
					
					<!-- Action Buttons -->
					<div class="error-actions">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn-primary btn-lg">
							<i class="fas fa-home"></i>
							<?php esc_html_e( 'Go to Homepage', 'versatile' ); ?>
						</a>
						<button type="button" class="btn btn-secondary btn-lg js-history-back">
							<i class="fas fa-arrow-left"></i>
							<?php esc_html_e( 'Go Back', 'versatile' ); ?>
						</button>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- Helpful Content Section -->
	<section class="error-404-content-section">
		<div class="container">
			<div class="row">
				
				<!-- Popular Content -->
				<div class="col-lg-4 col-md-6">
					<div class="helpful-widget">
						<h3><?php esc_html_e( 'Popular Posts', 'versatile' ); ?></h3>
						<?php
						$popular_posts = get_posts(
							array(
								'numberposts' => 5,
								'orderby'     => 'comment_count',
								'order'       => 'DESC',
								'post_status' => 'publish',
							)
						);

						if ( $popular_posts ) :
							?>
							<div class="popular-posts-list">
								<?php foreach ( $popular_posts as $post_object ) : ?>
									<div class="popular-post-item">
										<div class="post-thumb">
											<a href="<?php echo esc_html( get_permalink( $post_object->ID ) ); ?>">
												<?php echo esc_html( versatile_get_small_post_image( $post_object->ID, array( 60, 60 ) ) ); ?>
											</a>
										</div>
										<div class="post-content">
											<h5><a href="<?php echo esc_html( get_permalink( $post_object->ID ) ); ?>"><?php echo esc_html( get_the_title( $post_object->ID ) ); ?></a></h5>
											<span class="post-date"><?php echo esc_html( get_the_date( 'M j, Y', $post_object->ID ) ); ?></span>
										</div>
									</div>
								<?php endforeach; ?>
							</div>
						<?php else : ?>
							<p><?php esc_html_e( 'No popular posts found.', 'versatile' ); ?></p>
						<?php endif; ?>
					</div>
				</div>
				
				<!-- Categories -->
				<div class="col-lg-4 col-md-6">
					<div class="helpful-widget">
						<h3><?php esc_html_e( 'Browse Categories', 'versatile' ); ?></h3>
						<?php
						$categories = get_categories(
							array(
								'orderby'    => 'count',
								'order'      => 'DESC',
								'number'     => 8,
								'hide_empty' => true,
							)
						);

						if ( $categories ) :
							?>
							<div class="categories-grid">
								<?php foreach ( $categories as $category_object ) : ?>
									<a href="<?php echo esc_html( get_category_link( $category_object->term_id ) ); ?>" class="category-item">
										<div class="category-info">
											<span class="category-name"><?php echo esc_html( $category_object->name ); ?></span>
											<span class="category-count"><?php echo esc_html( $category_object->count ); ?> <?php echo esc_html( _n( 'post', 'posts', $category_object->count, 'versatile' ) ); ?></span>
										</div>
										<i class="fas fa-arrow-right"></i>
									</a>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>
					</div>
				</div>
				
				<!-- Recent Posts -->
				<div class="col-lg-4 col-md-12">
					<div class="helpful-widget">
						<h3><?php esc_html_e( 'Recent Posts', 'versatile' ); ?></h3>
						<?php
						$recent_posts = get_posts(
							array(
								'numberposts' => 5,
								'orderby'     => 'date',
								'order'       => 'DESC',
								'post_status' => 'publish',
							)
						);

						if ( $recent_posts ) :
							?>
							<div class="recent-posts-list">
								<?php foreach ( $recent_posts as $post_object ) : ?>
									<div class="recent-post-item">
										<div class="post-thumb">
											<a href="<?php echo esc_html( get_permalink( $post_object->ID ) ); ?>">
												<?php echo esc_html( versatile_get_small_post_image( $post_object->ID, array( 60, 60 ) ) ); ?>
											</a>
										</div>
										<div class="post-content">
											<h5><a href="<?php echo esc_html( get_permalink( $post_object->ID ) ); ?>"><?php echo esc_html( get_the_title( $post_object->ID ) ); ?></a></h5>
											<div class="post-meta">
												<span class="post-date"><?php echo esc_html( get_the_date( 'M j, Y', $post_object->ID ) ); ?></span>
												<span class="post-author"><?php echo esc_html( get_the_author_meta( 'display_name', $post_object->post_author ) ); ?></span>
											</div>
										</div>
									</div>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- Tags Cloud Section -->
	<section class="error-404-tags-section">
		<div class="container">
			<div class="tags-widget">
				<h3><?php esc_html_e( 'Popular Tags', 'versatile' ); ?></h3>
				<?php
				$tags = get_tags(
					array(
						'orderby'    => 'count',
						'order'      => 'DESC',
						'number'     => 20,
						'hide_empty' => true,
					)
				);

				if ( $tags ) :
					?>
					<div class="tags-cloud">
						<?php foreach ( $tags as $tag_object ) : ?>
							<a href="<?php echo esc_html( get_tag_link( $tag_object->term_id ) ); ?>" 
								class="tag-link" 
								style="font-size: <?php echo esc_html( min( 20, 12 + ( $tag_object->count * 2 ) ) ); ?>px;">
								<?php echo esc_html( $tag_object->name ); ?>
							</a>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<!-- Contact/Help Section -->
	<section class="error-404-help-section">
		<div class="container">
			<div class="help-content">
				<div class="row align-items-center">
					<div class="col-lg-6">
						<div class="help-text">
							<h3><?php esc_html_e( 'Still need help?', 'versatile' ); ?></h3>
							<p><?php esc_html_e( 'If you can\'t find what you\'re looking for, don\'t hesitate to get in touch. We\'re here to help!', 'versatile' ); ?></p>
							
							<div class="help-options">
								<?php
								// Get contact page URL.
								$contact_page = get_page_by_path( 'contact' );
								if ( ! $contact_page ) {
									$contact_page = get_page_by_path( 'contact-us' );
								}

								if ( $contact_page ) :
									?>
									<a href="<?php echo esc_html( get_permalink( $contact_page->ID ) ); ?>" class="btn btn-outline-primary">
										<i class="fas fa-envelope"></i>
										<?php esc_html_e( 'Contact Us', 'versatile' ); ?>
									</a>
								<?php endif; ?>
								
								<?php
								// Check if there's a support or FAQ page.
								$faq_page = get_page_by_path( 'faq' );
								if ( ! $faq_page ) {
									$faq_page = get_page_by_path( 'frequently-asked-questions' );
								}

								if ( $faq_page ) :
									?>
									<a href="<?php echo esc_html( get_permalink( $faq_page->ID ) ); ?>" class="btn btn-outline-secondary">
										<i class="fas fa-question-circle"></i>
										<?php esc_html_e( 'FAQ', 'versatile' ); ?>
									</a>
								<?php endif; ?>
							</div>
						</div>
					</div>
					
					<div class="col-lg-6">
						<div class="help-illustration">
							<i class="fas fa-life-ring fa-5x"></i>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
</main>

<?php get_footer(); ?>