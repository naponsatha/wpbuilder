<?php if ( ! defined( 'ABSPATH' ) ) exit;
$brand  = wpb_field( 'brand', 'wpbuilder' );
$phone  = wpb_field( 'phone', '02-114-5678' );
$line   = wpb_field( 'line', '@wpbuilder' );
$email  = wpb_field( 'email', 'hello@wpbuilder.co.th' );
$blurb  = wpb_field( 'footer_blurb', 'ดิจิทัลเอเจนซี่ครบวงจร รับทำเว็บไซต์ SEO และ Google Ads เพื่อการเติบโตของธุรกิจคุณ' );
?>
<footer class="cd-foot">
	<div class="cd-wrap cd-foot-grid">
		<div>
			<div class="cd-foot-logo"><i></i><?php echo esc_html( $brand ); ?></div>
			<p style="margin-top:16px; max-width:300px"><?php echo esc_html( $blurb ); ?></p>
		</div>
		<div>
			<h5>Services</h5>
			<a href="#">รับทำเว็บไซต์</a>
			<a href="#">รับทำ SEO</a>
			<a href="#">รับทำ Google Ads</a>
			<a href="#">ผลงาน</a>
		</div>
		<div>
			<h5>Contact</h5>
			<p>โทร <?php echo esc_html( $phone ); ?></p>
			<p>LINE <?php echo esc_html( $line ); ?></p>
			<p><?php echo esc_html( $email ); ?></p>
		</div>
	</div>
	<div class="cd-wrap cd-foot-bot">
		<span>© <?php echo esc_html( date( 'Y' ) ); ?> <?php echo esc_html( $brand ); ?>. All rights reserved.</span>
		<span>Privacy · Terms</span>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
