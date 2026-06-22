<?php
/** Single post / portfolio item detail. */
if ( ! defined( 'ABSPATH' ) ) exit;
get_header(); ?>
<main class="cd-wrap cd-sec">
	<?php while ( have_posts() ) : the_post();
		$cat = get_post_meta( get_the_ID(), 'portfolio_cat', true );
		if ( ! $cat ) { $cats = get_the_category(); $cat = $cats ? $cats[0]->name : ''; } ?>
		<article>
			<?php if ( $cat ) : ?>
				<div style="font-family:'IBM Plex Mono',monospace;font-size:12px;letter-spacing:.14em;text-transform:uppercase;color:#1d4ed8;font-weight:500;margin-bottom:14px"><?php echo esc_html( $cat ); ?></div>
			<?php endif; ?>
			<h1 class="cd-h2" style="margin-bottom:24px"><?php the_title(); ?></h1>
			<?php if ( has_post_thumbnail() ) : ?>
				<div style="border-radius:16px;overflow:hidden;margin-bottom:32px">
					<?php the_post_thumbnail( 'large', array( 'style' => 'width:100%;height:auto;display:block' ) ); ?>
				</div>
			<?php endif; ?>
			<div class="cd-acc-a" style="max-width:760px;font-size:18px"><?php the_content(); ?></div>
		</article>
		<div style="margin-top:48px">
			<a class="cd-btn cd-btn-line" href="<?php echo esc_url( wpb_line_url() ); ?>">＋ Add LINE ปรึกษาทำเว็บฟรี</a>
		</div>
	<?php endwhile; ?>
</main>
<?php get_footer();
