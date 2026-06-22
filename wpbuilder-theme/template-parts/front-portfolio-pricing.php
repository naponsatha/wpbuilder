<?php
/**
 * Front-page parts: Portfolio (from posts tagged "portfolio") + Featured offer + Pricing.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

$img      = get_theme_file_uri( 'assets/img/' );
$line_url = wpb_line_url();

/* ===== PORTFOLIO — posts tagged "portfolio" ===== */
$port_h    = wpb_field( 'portfolio_heading', 'ผลงานของ wpbuilder' );
$port_link = wpb_field( 'portfolio_link_url', '#' );
$pq        = wpb_portfolio_query( 4 );

// Fallback demo items if no portfolio posts exist yet.
$demo = array(
	array( 'name'=>'Siri Property', 'cat'=>'Real Estate · Website', 'tag'=>'PROJECT 01', 'img'=>$img.'stock-property.jpg' ),
	array( 'name'=>'Baan Organic',  'cat'=>'E-commerce · Web + SEO', 'tag'=>'PROJECT 02', 'img'=>$img.'stock-organic.jpg' ),
	array( 'name'=>'Dental Clinic', 'cat'=>'Healthcare · Website', 'tag'=>'PROJECT 03', 'img'=>$img.'stock-dental.jpg' ),
	array( 'name'=>'Cafe Lumière',  'cat'=>'F&B · Website', 'tag'=>'PROJECT 04', 'img'=>$img.'stock-cafe.jpg' ),
);
?>
<section class="cd-wrap cd-sec" style="padding-top:0">
	<div style="display:flex; justify-content:space-between; align-items:flex-end">
		<div><h2 class="cd-h2"><?php echo esc_html( $port_h ); ?></h2></div>
		<a class="cd-link" href="<?php echo esc_url( $port_link ); ?>">ดูผลงานทั้งหมด</a>
	</div>
	<div class="cd-port-grid">
		<?php if ( $pq->have_posts() ) :
			$idx = 1;
			while ( $pq->have_posts() ) : $pq->the_post();
				$cat = get_post_meta( get_the_ID(), 'portfolio_cat', true );
				if ( ! $cat ) {
					$cats = get_the_category();
					$cat  = $cats ? $cats[0]->name : '';
				}
				$thumb = has_post_thumbnail() ? get_the_post_thumbnail_url( get_the_ID(), 'wpb_portfolio' ) : $img . 'stock-property.jpg';
				$plink = get_permalink(); ?>
				<a class="cd-port" href="<?php echo esc_url( $plink ); ?>" style="text-decoration:none;color:inherit;display:block">
					<div class="shot" style="position:relative;overflow:hidden;border-radius:12px">
						<img src="<?php echo esc_url( $thumb ); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy" style="width:100%;height:100%;object-fit:cover;display:block">
						<div style="position:absolute;inset:0;background:linear-gradient(180deg,rgba(8,22,52,0) 40%,rgba(8,22,52,.45) 100%)"></div>
						<span style="position:absolute;left:16px;top:16px;font-family:'IBM Plex Mono',monospace;font-size:10.5px;letter-spacing:.16em;color:#fff;text-transform:uppercase;background:rgba(15,23,42,.55);border:1px solid rgba(255,255,255,.25);padding:5px 11px;border-radius:999px;font-weight:500"><?php echo esc_html( 'PROJECT ' . str_pad( $idx, 2, '0', STR_PAD_LEFT ) ); ?></span>
					</div>
					<div class="meta"><h4><?php the_title(); ?></h4><span><?php echo esc_html( $cat ); ?></span></div>
				</a>
			<?php $idx++; endwhile;
			wp_reset_postdata();
		else :
			// Demo fallback (no portfolio posts yet).
			foreach ( $demo as $d ) : ?>
				<div class="cd-port">
					<div class="shot" style="position:relative;overflow:hidden;border-radius:12px">
						<img src="<?php echo esc_url( $d['img'] ); ?>" alt="<?php echo esc_attr( $d['name'] ); ?>" loading="lazy" style="width:100%;height:100%;object-fit:cover;display:block">
						<div style="position:absolute;inset:0;background:linear-gradient(180deg,rgba(8,22,52,0) 40%,rgba(8,22,52,.45) 100%)"></div>
						<span style="position:absolute;left:16px;top:16px;font-family:'IBM Plex Mono',monospace;font-size:10.5px;letter-spacing:.16em;color:#fff;text-transform:uppercase;background:rgba(15,23,42,.55);border:1px solid rgba(255,255,255,.25);padding:5px 11px;border-radius:999px;font-weight:500"><?php echo esc_html( $d['tag'] ); ?></span>
					</div>
					<div class="meta"><h4><?php echo esc_html( $d['name'] ); ?></h4><span><?php echo esc_html( $d['cat'] ); ?></span></div>
				</div>
			<?php endforeach;
		endif; ?>
	</div>
</section>

<?php
/* ===== FEATURED OFFER ===== */
$fo_badge = wpb_field( 'foffer_badge', 'ลูกค้า 8 ใน 10 คนเลือก' );
$fo_name  = wpb_field( 'foffer_name', 'Standard Package' );
$fo_title = wpb_field( 'foffer_title', 'เริ่มต้นธุรกิจออนไลน์ได้ทันที' );
$fo_fit   = wpb_field( 'foffer_fit', 'เหมาะสำหรับ บริษัท / องค์กร / หน่วยงาน' );
$fo_price = wpb_field( 'foffer_price', '13,990' );
$fo_feats = wpb_field( 'foffer_feats', array(
	array('feat'=>'เว็บไซต์ 5-10 หน้า'), array('feat'=>'ออกแบบใหม่ตาม Template มาตรฐาน'),
	array('feat'=>'รองรับการใช้งานทุกอุปกรณ์'), array('feat'=>'รองรับ 2 ภาษา TH/EN'),
	array('feat'=>'รองรับ SEO Optimize เต็มรูปแบบ'), array('feat'=>'รองรับการทำบทความ'),
	array('feat'=>'ระบบหลังบ้าน WordPress'), array('feat'=>'รองรับระบบ Form และ ปุ่มติดต่อลูกค้า'),
	array('feat'=>'Hosting Domain yourweb.com + SSL 1 ปี'), array('feat'=>'ดูแลหลังการขาย 6 เดือน'),
) );
?>
<section class="cd-wrap cd-sec" style="padding-top:0">
	<div class="cd-foffer">
		<div class="fl">
			<span class="fbadge"><?php echo esc_html( $fo_badge ); ?></span>
			<div class="fen"><?php echo esc_html( $fo_name ); ?></div>
			<h3><?php echo esc_html( $fo_title ); ?></h3>
			<p class="ffit"><?php echo esc_html( $fo_fit ); ?></p>
			<div class="fprice">ราคา<b><?php echo esc_html( $fo_price ); ?><small> THB</small></b></div>
			<a class="cd-btn cd-btn-line" href="<?php echo esc_url( $line_url ); ?>">＋ Add LINE รับข้อเสนอ</a>
		</div>
		<div class="fr">
			<p class="frtitle">สิ่งที่คุณจะได้รับ</p>
			<ul class="ffeats">
				<?php foreach ( (array) $fo_feats as $f ) :
					$t = is_array( $f ) ? ( $f['feat'] ?? '' ) : $f; ?>
					<li><?php echo esc_html( $t ); ?></li>
				<?php endforeach; ?>
			</ul>
		</div>
	</div>
</section>

<?php
/* ===== PRICING (3 packages + custom) ===== */
$pr_h = wpb_field( 'pricing_heading', '<em>Package</em>' );
$packages = wpb_field( 'packages', array(
	array( 'name'=>'Starter Package', 'price'=>'7,990', 'fit'=>'เหมาะสำหรับ ทดสอบตลาด, Sales Page, Campaign', 'featured'=>false, 'feats'=>array(
		array('feat'=>'เว็บไซต์ 1 หน้า'),array('feat'=>'ออกแบบใหม่ตามมาตรฐาน'),array('feat'=>'รองรับการใช้งานทุกอุปกรณ์'),array('feat'=>'รองรับ 2 ภาษา TH/EN'),array('feat'=>'รองรับ SEO พื้นฐาน'),array('feat'=>'ระบบหลังบ้าน WordPress'),array('feat'=>'รองรับระบบ Form และ ปุ่มติดต่อลูกค้า'),array('feat'=>'Hosting Domain yourweb.com + SSL 1 ปี'),array('feat'=>'บริการหลังการขาย 6 เดือน'),
	) ),
	array( 'name'=>'Standard Package', 'price'=>'13,990', 'fit'=>'เหมาะสำหรับ บริษัท / องค์กร / หน่วยงาน ที่ต้องการภาพลักษณ์มืออาชีพ', 'featured'=>true, 'feats'=>array(
		array('feat'=>'เว็บไซต์ 5-10 หน้า'),array('feat'=>'ออกแบบใหม่ตามมาตรฐาน'),array('feat'=>'รองรับการใช้งานทุกอุปกรณ์'),array('feat'=>'รองรับ 2 ภาษา TH/EN'),array('feat'=>'รองรับ SEO Optimize เต็มรูปแบบ'),array('feat'=>'รองรับการทำบทความ'),array('feat'=>'ระบบหลังบ้าน WordPress'),array('feat'=>'รองรับระบบ Form และ ปุ่มติดต่อลูกค้า'),array('feat'=>'Hosting Domain yourweb.com + SSL 1 ปี'),array('feat'=>'บริการหลังการขาย 6 เดือน'),
	) ),
	array( 'name'=>'Corporate Package', 'price'=>'29,990', 'fit'=>'เหมาะสำหรับ E-commerce เต็มรูปแบบ ระบบตะกร้า ชำระเงิน สต็อก', 'featured'=>false, 'feats'=>array(
		array('feat'=>'เว็บไซต์ 5-10 หน้า'),array('feat'=>'ออกแบบใหม่ Custom Design'),array('feat'=>'รองรับการใช้งานทุกอุปกรณ์'),array('feat'=>'รองรับ 2 ภาษา TH/EN'),array('feat'=>'รองรับ SEO Optimize เต็มรูปแบบ'),array('feat'=>'รองรับการทำบทความ'),array('feat'=>'ระบบหลังบ้าน WordPress'),array('feat'=>'รองรับระบบ Form และ ปุ่มติดต่อลูกค้า'),array('feat'=>'Hosting Domain yourweb.com + SSL 1 ปี'),array('feat'=>'บริการหลังการขาย 6 เดือน'),array('feat'=>'รองรับการทำ E-commerce (ระบบชำระสินค้าผ่านเว็บไซต์)'),
	) ),
) );
$custom_name = wpb_field( 'custom_name', 'Custom Package' );
$custom_desc = wpb_field( 'custom_desc', 'สำหรับท่านที่ต้องการทำเว็บไซต์ที่มีระบบเฉพาะ หรือ แอปพลิเคชัน ติดต่อพูดคุยเพื่อประเมินราคาได้ เราพร้อมออกแบบระบบที่ตอบสนองความต้องการของคุณ' );
?>
<section class="cd-wrap cd-sec" style="padding-top:0">
	<div><h2 class="cd-h2"><?php echo wp_kses_post( $pr_h ); ?></h2></div>
	<div class="cd-svc-grid">
		<?php foreach ( (array) $packages as $s ) :
			$feat = ! empty( $s['featured'] ); ?>
			<div class="cd-card<?php echo $feat ? ' feat' : ''; ?>">
				<div class="chead"><?php if ( $feat ) : ?><div class="badge">แนะนำ</div><?php endif; ?></div>
				<div class="sname"><?php echo esc_html( $s['name'] ?? '' ); ?></div>
				<div class="price"><?php echo esc_html( $s['price'] ?? '' ); ?><small> THB</small></div>
				<div class="unit"><?php echo esc_html( $s['fit'] ?? '' ); ?></div>
				<ul class="cd-feats">
					<?php foreach ( (array) ( $s['feats'] ?? array() ) as $f ) :
						$t = is_array( $f ) ? ( $f['feat'] ?? '' ) : $f; ?>
						<li><?php echo esc_html( $t ); ?></li>
					<?php endforeach; ?>
				</ul>
				<a class="cd-btn cd-btn-line" href="<?php echo esc_url( $line_url ); ?>">＋ Add LINE</a>
			</div>
		<?php endforeach; ?>
	</div>
	<div class="cd-custom">
		<div>
			<h4><?php echo esc_html( $custom_name ); ?></h4>
			<p><?php echo esc_html( $custom_desc ); ?></p>
		</div>
		<a class="cd-btn cd-btn-line" href="<?php echo esc_url( $line_url ); ?>">＋ Add LINE</a>
	</div>
</section>
