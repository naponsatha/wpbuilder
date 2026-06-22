<?php
/** 404 error page. */
if ( ! defined( 'ABSPATH' ) ) exit;
get_header(); ?>
<main class="cd-wrap cd-sec" style="text-align:center">
	<div style="font-family:'IBM Plex Mono',monospace;font-size:64px;font-weight:700;color:#2563eb">404</div>
	<h1 class="cd-h2" style="margin:16px 0">ไม่พบหน้าที่คุณค้นหา</h1>
	<p style="font-size:18px;color:#475569;margin-bottom:30px">หน้านี้อาจถูกย้ายหรือลบไปแล้ว</p>
	<a class="cd-btn cd-btn-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">กลับหน้าแรก</a>
</main>
<?php get_footer();
