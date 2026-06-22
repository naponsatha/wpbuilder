<?php
/** Generic page template. */
if ( ! defined( 'ABSPATH' ) ) exit;
get_header(); ?>
<main class="cd-wrap cd-sec">
	<?php while ( have_posts() ) : the_post(); ?>
		<h1 class="cd-h2" style="margin-bottom:24px"><?php the_title(); ?></h1>
		<div class="cd-acc-a" style="max-width:760px;font-size:18px"><?php the_content(); ?></div>
	<?php endwhile; ?>
</main>
<?php get_footer();
