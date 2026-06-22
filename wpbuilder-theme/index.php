<?php
/**
 * Fallback template. wpbuilder is a single landing-page theme;
 * front-page.php handles the homepage. This catches everything else.
 */
if ( ! defined( 'ABSPATH' ) ) exit;
get_header(); ?>
<main class="cd-wrap cd-sec">
	<?php if ( have_posts() ) : ?>
		<h2 class="cd-h2"><?php echo esc_html( get_the_archive_title() ?: 'บทความ' ); ?></h2>
		<div class="cd-port-grid" style="margin-top:40px">
			<?php while ( have_posts() ) : the_post(); ?>
				<a class="cd-port" href="<?php the_permalink(); ?>" style="text-decoration:none;color:inherit;display:block">
					<?php if ( has_post_thumbnail() ) : ?>
						<div class="shot" style="border-radius:12px;overflow:hidden">
							<?php the_post_thumbnail( 'wpb_portfolio', array( 'style' => 'width:100%;height:100%;object-fit:cover;display:block' ) ); ?>
						</div>
					<?php endif; ?>
					<div class="meta"><h4><?php the_title(); ?></h4><span><?php echo esc_html( get_the_date() ); ?></span></div>
				</a>
			<?php endwhile; ?>
		</div>
		<div style="margin-top:40px"><?php the_posts_pagination(); ?></div>
	<?php else : ?>
		<p>ไม่พบเนื้อหา</p>
	<?php endif; ?>
</main>
<?php get_footer();
