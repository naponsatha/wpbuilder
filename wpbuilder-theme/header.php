<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<?php wp_head(); ?>
</head>
<body <?php body_class( 'cd-root' ); ?>>
<?php wp_body_open(); ?>

<?php
$brand = wpb_field( 'brand', 'wpbuilder' );
$phone = wpb_field( 'phone', '02-114-5678' );
?>
<header class="cd-wrap cd-header">
	<a class="cd-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" style="text-decoration:none"><i></i><?php echo esc_html( $brand ); ?></a>
	<nav class="cd-nav">
		<?php
		if ( has_nav_menu( 'primary' ) ) {
			wp_nav_menu( array(
				'theme_location' => 'primary',
				'container'      => false,
				'items_wrap'     => '%3$s',
				'walker'         => new WPB_Nav_Walker(),
				'depth'          => 1,
			) );
		} else {
			// Fallback nav matching the prototype.
			$items = array(
				'หน้าแรก'           => home_url( '/' ),
				'รับทำเว็บไซต์'      => '#',
				'รับทำ SEO'         => '#',
				'รับทำ Google Ads'  => '#',
				'ผลงาน'            => '#',
				'ติดต่อเรา'         => wpb_contact_url(),
			);
			$active = 'รับทำเว็บไซต์';
			foreach ( $items as $label => $url ) {
				printf(
					'<a class="%s" href="%s">%s</a>',
					$label === $active ? 'active' : '',
					esc_url( $url ),
					esc_html( $label )
				);
			}
		}
		?>
	</nav>
	<div class="cd-hgroup">
		<span class="cd-tel">โทร <?php echo esc_html( $phone ); ?></span>
		<a class="cd-btn cd-btn-line" href="<?php echo esc_url( wpb_line_url() ); ?>" style="padding:11px 18px">แอดไลน์</a>
	</div>
</header>
<div class="cd-wrap"><div class="cd-rule"></div></div>
