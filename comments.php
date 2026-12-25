<?php
/**
 * Template for displaying comments and comment form
 * Versatile WordPress Theme
 *
 * @package Versatile
 */

// Custom comment callback function.
if ( ! function_exists( 'versatile_comment_callback' ) ) {
	/**
	 * Custom comment callback function.
	 *
	 * @param WP_Comment $comment The comment object.
	 * @param array      $args    The arguments array.
	 * @param int        $depth   The depth of the comment.
	 */
	function versatile_comment_callback( $comment, $args, $depth ) {
		// Extract specific arguments we need.
		$style       = isset( $args['style'] ) ? $args['style'] : 'ul';
		$avatar_size = isset( $args['avatar_size'] ) ? $args['avatar_size'] : 32;
		$max_depth   = isset( $args['max_depth'] ) ? $args['max_depth'] : 5;

		if ( 'div' === $style ) {
			$tag       = 'div';
			$add_below = 'comment';
		} else {
			$tag       = 'li';
			$add_below = 'div-comment';
		}
		?>
		
		<<?php echo esc_html( $tag ); ?> <?php comment_class( 'comment-item' ); ?> id="comment-<?php comment_ID(); ?>">
			
			<div class="comment-body" id="div-comment-<?php comment_ID(); ?>">
				
				<div class="comment-avatar">
					<?php echo wp_kses_post( get_avatar( $comment, $avatar_size ) ); ?>
				</div>
				
				<div class="comment-content">
					
					<div class="comment-header">
						<div class="comment-author-info">
							<h4 class="comment-author">
								<?php
								// translators: %s is the comment author link.
								printf( '<cite class="fn">%s</cite>', wp_kses_post( get_comment_author_link( $comment ) ) );
								?>
								<?php if ( get_the_author_meta( 'ID' ) === $comment->user_id ) : ?>
									<span class="author-badge">
										<?php versatile_icon( 'crown' ); ?>
										<?php esc_html_e( 'Author', 'versatile' ); ?>
									</span>
								<?php endif; ?>
							</h4>
							
							<div class="comment-meta">
								<time class="comment-date" datetime="<?php comment_time( 'c' ); ?>">
									<?php versatile_icon( 'clock' ); ?>
									<a href="<?php echo esc_url( get_comment_link( $comment->comment_ID ) ); ?>">
										<?php
										printf(
											// translators: %1$s is the comment date, %2$s is the comment time.
											esc_html__( '%1$s at %2$s', 'versatile' ),
											esc_html( get_comment_date() ),
											esc_html( get_comment_time() )
										);
										?>
									</a>
								</time>
								
								<?php if ( '0' === $comment->comment_approved ) : ?>
									<span class="comment-awaiting-moderation">
										<?php versatile_icon( 'hourglass-half' ); ?>
										<?php esc_html_e( 'Your comment is awaiting moderation.', 'versatile' ); ?>
									</span>
								<?php endif; ?>
							</div>
						</div>
						
						<div class="comment-actions">
							<?php
							comment_reply_link(
								array_merge(
									$args,
									array(
										'add_below'  => $add_below,
										'depth'      => $depth,
										'max_depth'  => $max_depth,
										'before'     => '<div class="reply-link">',
										'after'      => '</div>',
										'reply_text' => versatile_get_icon_svg( 'reply' ) . ' ' . esc_html__( 'Reply', 'versatile' ),
									)
								)
							);
							?>
							
							<?php if ( current_user_can( 'edit_comment', $comment->comment_ID ) ) : ?>
								<div class="edit-link">
									<a href="<?php echo esc_url( get_edit_comment_link() ); ?>">
										<?php versatile_icon( 'edit' ); ?>
										<?php esc_html_e( 'Edit', 'versatile' ); ?>
									</a>
								</div>
							<?php endif; ?>
						</div>
					</div>
					
					<div class="comment-text">
						<?php comment_text(); ?>
					</div>
					
					<!-- Comment Rating (if using a plugin) -->
					<?php if ( function_exists( 'the_ratings' ) && get_post_type() === 'product' ) : ?>
						<div class="comment-rating">
							<?php the_ratings(); ?>
						</div>
					<?php endif; ?>
					
					<div class="comment-footer">
						<div class="comment-share">
							<button type="button" class="share-btn js-share-comment" data-url="<?php echo esc_url( get_comment_link() ); ?>" data-copied="<?php esc_attr_e( 'Link copied', 'versatile' ); ?>">
								<?php versatile_icon( 'share' ); ?>
								<span class="share-btn__label" aria-live="polite"><?php esc_html_e( 'Share', 'versatile' ); ?></span>
							</button>
						</div>
					</div>
				</div>
			</div>
			
			<?php if ( 'div' !== $style ) : ?>
				</li>
				<?php
			endif;
	}
}

if ( post_password_required() ) {
	return;
}
?>

<section id="comments" class="comments-section">
	<div class="comments-wrapper">

		<?php if ( have_comments() ) : ?>
			<div class="comments-header">
				<h3 class="comments-title">
					<?php versatile_icon( 'comments' ); ?>
					<?php
					$comment_count = get_comments_number();
					if ( 1 === $comment_count ) {
						printf( esc_html__( 'One Comment', 'versatile' ) );
					} else {
						printf(
							// translators: %1$s is the number of comments.
							esc_html( _n( '%1$s Comment', '%1$s Comments', $comment_count, 'versatile' ) ),
							esc_html( number_format_i18n( $comment_count ) )
						);
					}
					?>
				</h3>

				<div class="comments-meta">
					<span class="comments-count"><?php echo esc_html( get_comments_number() ); ?> <?php echo esc_html( _n( 'response', 'responses', get_comments_number(), 'versatile' ) ); ?></span>
					<?php if ( comments_open() ) : ?>
						<a href="#respond" class="scroll-to-form">
							<?php versatile_icon( 'reply' ); ?>
							<?php esc_html_e( 'Leave a Comment', 'versatile' ); ?>
						</a>
					<?php endif; ?>
				</div>
			</div>

			<div class="comments-list-wrapper">
				<ol class="comments-list">
					<?php
					wp_list_comments(
						array(
							'style'       => 'ol',
							'short_ping'  => true,
							'avatar_size' => 60,
							'callback'    => 'versatile_comment_callback',
						)
					);
					?>
				</ol>
			</div>

			<?php if ( get_comment_pages_count() > 1 && get_option( 'page_comments' ) ) : ?>
				<nav class="comments-navigation" aria-label="Comments Navigation">
					<div class="nav-links">
						<?php
						$prev_link = get_previous_comments_link();
						if ( $prev_link ) {
							echo '<div class="nav-previous">' . esc_html( $prev_link ) . '</div>';
						}
						$next_link = get_next_comments_link();
						if ( $next_link ) {
							echo '<div class="nav-next">' . esc_html( $next_link ) . '</div>';
						}
						?>
					</div>
				</nav>
			<?php endif; ?>

		<?php endif; ?>

		<?php if ( ! comments_open() && get_comments_number() && post_type_supports( get_post_type(), 'comments' ) ) : ?>
			<div class="comments-closed">
				<?php versatile_icon( 'lock' ); ?>
				<p><?php esc_html_e( 'Comments are closed for this post.', 'versatile' ); ?></p>
			</div>
		<?php endif; ?>

		<?php
		// Comment form.
		if ( comments_open() ) :
			$commenter = wp_get_current_commenter();
			$req       = get_option( 'require_name_email' );
			$html_req  = ( $req ? ' required="required"' : '' );
			$aria_req  = ( $req ? ' aria-required="true"' : '' );

			$comment_form_args = array(
				'title_reply'          => esc_html__( 'Leave a Comment', 'versatile' ),
				// translators: %s is the comment author.
				'title_reply_to'       => esc_html__( 'Leave a Reply to %s', 'versatile' ),
				'cancel_reply_link'    => esc_html__( 'Cancel Reply', 'versatile' ),
				'label_submit'         => esc_html__( 'Post Comment', 'versatile' ),
				'submit_button'        => '<button type="submit" id="%2$s" class="%3$s btn btn-primary btn-lg">' . versatile_get_icon_svg( 'paper-plane' ) . ' %4$s</button>',
				'comment_notes_before' => '<div class="comment-notes"><p>' . esc_html__( 'Your email address will not be published. Required fields are marked *', 'versatile' ) . '</p></div>',
				'comment_notes_after'  => '',
				'fields'               => array(
					'author' => '<div class="comment-form-row"><div class="comment-form-author">' .
								'<label for="author">' . esc_html__( 'Name', 'versatile' ) . ( $req ? ' <span class="required">*</span>' : '' ) . '</label>' .
								'<input id="author" name="author" type="text" value="' . esc_attr( $commenter['comment_author'] ) . '" size="30"' . $aria_req . $html_req . ' class="form-control" placeholder="' . esc_attr__( 'Your Name', 'versatile' ) . '">' .
								'</div>',
					'email'  => '<div class="comment-form-email">' .
								'<label for="email">' . esc_html__( 'Email', 'versatile' ) . ( $req ? ' <span class="required">*</span>' : '' ) . '</label>' .
								'<input id="email" name="email" type="email" value="' . esc_attr( $commenter['comment_author_email'] ) . '" size="30"' . $aria_req . $html_req . ' class="form-control" placeholder="' . esc_attr__( 'your@email.com', 'versatile' ) . '">' .
								'</div></div>',
					'url'    => '<div class="comment-form-url">' .
								'<label for="url">' . esc_html__( 'Website', 'versatile' ) . '</label>' .
								'<input id="url" name="url" type="url" value="' . esc_attr( $commenter['comment_author_url'] ) . '" size="30" class="form-control" placeholder="' . esc_attr__( 'https://yourwebsite.com (optional)', 'versatile' ) . '">' .
								'</div>',
				),
				'comment_field'        => '<div class="comment-form-comment">' .
									'<label for="comment">' . esc_html__( 'Comment', 'versatile' ) . ' <span class="required">*</span></label>' .
									'<textarea id="comment" name="comment" cols="45" rows="6" maxlength="65525" required="required" class="form-control" placeholder="' . esc_attr__( 'Share your thoughts...', 'versatile' ) . '"></textarea>' .
									'</div>',
				'class_form'           => 'comment-form',
				'class_submit'         => 'submit',
			);

			comment_form( $comment_form_args );
		endif;
		?>
	</div>
</section>
