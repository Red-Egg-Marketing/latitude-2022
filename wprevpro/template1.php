<?php
/**
 * WP Review Slider Pro — theme override for template style 1.
 *
 * The plugin includes this file from {theme}/wprevpro/template{style}.php
 * inside its review loop, in place of its own per-review markup. Every
 * variable used here ($review, $userpic, $starhtml, $rdmorescroll, ...) is
 * set by plugins/wp-review-slider-pro/public/partials/template_style_1.php
 * right before the include.
 *
 *   ┌────────────────────────────────────┐
 *   │  (◉G)  Mark Fisher ✓               │
 *   │        21 days ago                 │
 *   │        ★★★★★                       │
 *   │        I've been working with...   │
 *   │        Read more                   │
 *   └────────────────────────────────────┘
 *
 * Keep the indrevdiv / indrevtxt / outerrevdiv classes — the plugin's JS uses
 * them for equal-height cards and the read more clamp.
 *
 * @package latitude
 */

$latitude_review_name = wp_kses_post( stripslashes( $tempreviewername ) );
$latitude_review_alt  = esc_attr( wp_strip_all_tags( stripslashes( $review->reviewer_name ) ) );
$latitude_review_ago  = '';

if ( ! empty( $review->created_time_stamp ) ) {
	/* translators: %s: human-readable time difference, e.g. "2 months". */
	$latitude_review_ago = sprintf( esc_html__( '%s ago', 'latitude' ), human_time_diff( (int) $review->created_time_stamp ) );
}
?>
<div class="<?php echo esc_attr( $tempmasonrydiv ); ?> outerrevdiv">
	<div class="indrevdiv review-card">

		<div class="review-header">
			<span class="review-avatar">
				<?php if ( $userpic ) : ?>
					<img loading="lazy" src="<?php echo esc_url( $userpic ); ?>" alt="<?php echo $latitude_review_alt; ?>" class="wprevpro_avatarimg" width="40" height="40" />
				<?php else : ?>
					<span class="review-initial"><?php echo esc_html( mb_substr( wp_strip_all_tags( $latitude_review_name ), 0, 1 ) ); ?></span>
				<?php endif; ?>
				<?php if ( 'Google' === $review->type ) : ?>
					<img loading="lazy" src="<?php echo esc_url( $imgs_url . 'google_small_icon.svg' ); ?>" alt="" class="review-source" width="26" height="26" />
				<?php endif; ?>
			</span>
			<div class="review-meta">
				<div class="review-name wprevname">
					<?php echo $latitude_review_name; ?>
					<svg class="review-verified" viewBox="0 0 24 24" width="14" height="14" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="12" fill="currentColor"/><path d="M7 12.5l3.2 3.2L17 9" fill="none" stroke="#fff" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
				</div>
				<?php if ( $latitude_review_ago ) : ?>
					<div class="review-date wprevdate"><?php echo $latitude_review_ago; ?></div>
				<?php endif; ?>
			</div>
		</div><!-- .review-header -->

		<div class="review-body">
			<div class="review-stars wprevpro_star_imgs_T<?php echo esc_attr( $currentform[0]->style ); ?>"><?php echo $starhtml; ?></div>
			<div class="indrevtxt review-text"><?php echo $rdmorescroll[0]; ?><?php echo stripslashes( $reviewtext ); ?><?php echo $rdmorescroll[1]; ?></div>
		</div><!-- .review-body -->

	</div><!-- .review-card -->
	<?php echo $readmorepopup; ?>
</div><!-- .outerrevdiv -->
