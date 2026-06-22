<?php
/**
 * Front-page parts: Special Offer + FAQ + About.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

$img      = get_theme_file_uri( 'assets/img/' );
$line_url = wpb_line_url();

/* ===== SPECIAL OFFER ===== */
$sp_value = wpb_field( 'special_value', '50,000' );
$sp_limit = wpb_field( 'special_limit', 'เดือนนี้เหลือแค่ 5 ที่เท่านั้น' );
$sp_bg    = wpb_field( 'special_bg', $img . 'bg-network.jpg' );
$gifts    = wpb_field( 'special_gifts', array(
	array('text'=>'Set-up Google Analytics + Search Console','value'=>'3,500 THB'),
	array('text'=>'Set-up Tag Manager + Event Conversion','value'=>'5,000 THB'),
	array('text'=>'Set-up Meta Pixel, Google Ads Conversion','value'=>'5,000 THB'),
	array('text'=>'Set-up SEO พื้นฐาน + ยื่นจัดอันดับ Google','value'=>'10,000 THB'),
	array('text'=>'ย้ายข้อมูลจากเว็บไซต์เก่า','value'=>'5,000 THB'),
	array('text'=>'Graphic Banner 2 ภาพ','value'=>'4,000 THB'),
	array('text'=>'Graphic พร้อมภาพถูกลิขสิทธิ์บนเว็บไซต์','value'=>'7,000 THB'),
	array('text'=>'ระบบ Cyber Security 3 เดือน','value'=>'3,500 THB'),
	array('text'=>'คู่มือการใช้งาน Website','value'=>'2,000 THB'),
	array('text'=>'บริการหลังการขายเพิ่มอีก 6 เดือน','value'=>'5,000 THB'),
) );
?>
<section class="cd-special cd-wrap cd-sec" style="padding-top:0">
	<div class="cd-special-card">
		<img class="cd-special-bg" src="<?php echo esc_url( $sp_bg ); ?>" alt="" loading="lazy">
		<div class="cd-special-tint"></div>
		<div class="grid"></div>
		<span class="orb o1"></span><span class="orb o2"></span><span class="orb o3"></span><span class="orb o4"></span>
		<span class="tag">★ Special Offer</span>
		<div class="gift">ฟรี! ของแถมมูลค่า<b><?php echo esc_html( $sp_value ); ?> บาท</b></div>
		<div class="limit"><?php echo esc_html( $sp_limit ); ?></div>
		<div>
			<button class="cd-gift-toggle" type="button">
				<span class="ic">+</span>
				<span class="cd-gift-label">ดูรายละเอียดของแถมทั้งหมด</span>
			</button>
		</div>
		<ul class="cd-gift-list" hidden>
			<?php foreach ( (array) $gifts as $g ) :
				$gt = $g['text'] ?? ''; $gv = $g['value'] ?? ''; ?>
				<li><span><?php echo esc_html( $gt ); ?></span><span class="gv"><?php echo esc_html( $gv ); ?></span></li>
			<?php endforeach; ?>
		</ul>
		<div style="margin-top:26px;position:relative">
			<a class="cd-btn cd-btn-line" href="<?php echo esc_url( $line_url ); ?>">Add LINE เพื่อรับ Special Offer</a>
		</div>
	</div>
</section>

<?php
/* ===== FAQ ===== */
$faq_img = wpb_field( 'faq_image', $img . 'qa-support.png' );
$faqs = wpb_field( 'faqs', array(
	array('q'=>'ยังไม่มีเนื้อหาหรือรูปภาพ เริ่มโปรเจกต์ได้ไหม?','a'=>'ได้แน่นอน เพียงเข้ามาคุยโจทย์กับเรา เราช่วยออกแบบเนื้อหาและรูปภาพที่เหมาะสมได้ หากรูปที่มีใช้งานไม่ได้ เรามีรูป Stock บริการ หรือเสนอบริการรับถ่ายสินค้าได้เช่นกัน'),
	array('q'=>'ต้องเตรียมข้อมูลอะไรบ้างก่อนเริ่มโปรเจกต์?','a'=>'เตรียมข้อมูลธุรกิจเบื้องต้น, กลุ่มเป้าหมายที่อยากสื่อสาร และวัตถุดิบเกี่ยวกับแบรนด์ เช่น โลโก้ เนื้อหา รูปภาพ แต่ถ้ายังไม่มีไม่ต้องกังวล เราเริ่มงานจากข้อมูลเท่าที่คุณมีได้เลย และช่วยวางแผนส่วนที่ขาด'),
	array('q'=>'ราคาเว็บไซต์ทำไมแต่ละที่ไม่เท่ากัน?','a'=>'การสร้างเว็บไซต์เหมือนสร้างบ้าน ภายนอกอาจเหมือนกัน แต่ภายในสร้างด้วยวัสดุต่างกัน ส่งผลกับคุณภาพ ประสิทธิภาพ และความปลอดภัย อีกส่วนคือความซับซ้อน จำนวนหน้า และฟังก์ชันที่ต้องการ ราคาจึงขึ้นอยู่กับคุณภาพและความซับซ้อนที่ออกแบบเพื่อธุรกิจของคุณโดยเฉพาะ'),
	array('q'=>'ใช้ WordPress ต่างกับสร้างเว็บด้วย HTML อย่างไร?','a'=>'HTML สร้างเว็บโดยเขียนโค้ดขึ้นมา หากต้องการแก้ข้อมูล รูปภาพ หรือทำ SEO ต้องเข้าไปยุ่งระดับโค้ด ถ้าไม่ใช่โปรแกรมเมอร์จะแก้ยาก ส่วน WordPress แก้ไขได้ง่าย และมี Plug-in เสริมช่วยให้เว็บมีคุณภาพได้โดยไม่ต้องเป็นโปรแกรมเมอร์'),
	array('q'=>'ใช้ WordPress ต่างกับเว็บไซต์สำเร็จรูปยังไง?','a'=>'เว็บสำเร็จรูปแก้จาก Template ที่มีไม่ได้ ดีไซน์ไม่อิสระ และถ้าอยากทำ SEO หรือ Google Ads ต้องใช้ทีมเขาเท่านั้น จะย้ายเว็บออกก็ทำได้แค่สร้างใหม่ เสียเงินและเวลาซ้ำซ้อน แต่ WordPress ไม่มีปัญหานั้น ไม่พอใจผู้ให้บริการก็เปลี่ยนได้ทันที เว็บไซต์เป็นสินทรัพย์ของคุณ 100%'),
	array('q'=>'ระหว่างออกแบบ ฉันแก้ไขงานได้ไหม?','a'=>'ได้แน่นอน เราทำงานกับคุณอย่างใกล้ชิด มีขั้นตอนชัดเจน โดยการแก้ไขงานจะอยู่ในขั้นตอนออกแบบ เพื่อให้ได้ดีไซน์ที่ตรงใจที่สุดก่อนเริ่มพัฒนา และส่งมอบได้ตามกำหนด'),
	array('q'=>'หลังส่งมอบงานแล้ว มีการสอนใช้งานไหม?','a'=>'มีแน่นอน เรามีบริการหลังการขายถึง 6 เดือน และคู่มือการใช้งานเว็บไซต์ ไม่ใช่แค่ส่งมอบเว็บ เราดูแลคุณพร้อมให้คำปรึกษาในฐานะพาร์ทเนอร์ทางธุรกิจที่พร้อมเติบโตไปกับคุณ'),
	array('q'=>'ทำไมต้องเลือก wpbuilder?','a'=>'ถึงเป็นบริการรับทำเว็บไซต์ แต่ทีมเราคือการรวมตัวของนักการตลาดและโปรแกรมเมอร์ เราจึงออกแบบเว็บเพื่อมุ่งผลลัพธ์ทางธุรกิจเป็นอันดับหนึ่ง นอกจากเว็บไซต์เรายังรับทำโฆษณาและ SEO มั่นใจได้ว่าการออกแบบจะช่วยให้คุณสร้างรายได้และเติบโตผ่านการตลาดออนไลน์'),
) );
?>
<section class="cd-wrap cd-sec" style="padding-top:0">
	<div class="cd-faq-grid">
		<div>
			<h2 class="cd-h2">Q&amp;A</h2>
			<img src="<?php echo esc_url( $faq_img ); ?>" alt="ปรึกษาทีมงาน wpbuilder" style="width:100%;border-radius:16px;margin-top:28px;display:block;box-shadow:0 18px 40px rgba(15,23,42,.12)">
		</div>
		<div>
			<?php $first = true; foreach ( (array) $faqs as $f ) : ?>
				<div class="cd-acc-item<?php echo $first ? ' is-open' : ''; ?>">
					<div class="cd-acc-q">
						<span><?php echo esc_html( $f['q'] ?? '' ); ?></span>
						<span class="ic"><?php echo $first ? '−' : '+'; ?></span>
					</div>
					<div class="cd-acc-a"<?php echo $first ? '' : ' hidden'; ?>><?php echo esc_html( $f['a'] ?? '' ); ?></div>
				</div>
			<?php $first = false; endforeach; ?>
		</div>
	</div>
</section>

<?php
/* ===== ABOUT ===== */
$about_h    = wpb_field( 'about_heading', 'เราคือ <em>wpbuilder</em>' );
$about_text = wpb_field( 'about_text', 'wpbuilder คือทีม Digital Agency และ Software House รับทำเว็บไซต์ รับทำ SEO รับยิงแอด ดูแลลูกค้าอย่างครบวงจรเพื่อสร้างรายได้ผ่านการตลาดออนไลน์ เราสร้างงานที่เน้นการวัดผล และการเติบโตที่ยั่งยืนผ่านเครื่องมือการตลาดออนไลน์' );
$about_img  = wpb_field( 'about_image', $img . 'stock-team.jpg' );
$about_link = wpb_field( 'about_link_url', '#' );
?>
<section class="cd-about cd-sec">
	<div class="cd-wrap cd-about-grid">
		<div>
			<h2 class="cd-h2" style="margin-bottom:22px"><?php echo wp_kses_post( $about_h ); ?></h2>
			<p><?php echo esc_html( $about_text ); ?></p>
			<a class="cd-link" href="<?php echo esc_url( $about_link ); ?>" style="display:inline-block;margin-top:18px">รู้จักเราเพิ่มเติม</a>
		</div>
		<div class="cd-about-photo" style="position:relative;overflow:hidden;border-radius:16px">
			<img src="<?php echo esc_url( $about_img ); ?>" alt="ทีมงาน wpbuilder" loading="lazy" style="width:100%;height:100%;object-fit:cover;display:block">
			<div style="position:absolute;inset:0;background:linear-gradient(180deg,rgba(8,22,52,0) 40%,rgba(8,22,52,.45) 100%)"></div>
			<span style="position:absolute;left:16px;bottom:16px;font-family:'IBM Plex Mono',monospace;font-size:10.5px;letter-spacing:.16em;color:#fff;text-transform:uppercase;background:rgba(15,23,42,.55);border:1px solid rgba(255,255,255,.25);padding:5px 11px;border-radius:999px;font-weight:500">OUR TEAM</span>
		</div>
	</div>
</section>
