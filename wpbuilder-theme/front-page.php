<?php
/**
 * Front page — wpbuilder "รับทำเว็บไซต์" landing.
 * Content is hardcoded in PHP (the wpb_field defaults below) — edit here directly.
 * Portfolio pulls from posts tagged "portfolio".
 */
if ( ! defined( 'ABSPATH' ) ) exit;
get_header();

$img = get_theme_file_uri( 'assets/img/' );
$line_url = wpb_line_url();

/* ===== HERO ===== */
$hero_tag   = wpb_field( 'hero_tag', 'WEB DESIGN & DEVELOPMENT' );
$hero_title = wpb_field( 'hero_title', "รับทำเว็บไซต์ ที่เป็นของคุณ 100%\nไม่ต้องเสียค่า GP อีกต่อไป" );
$hero_sub   = wpb_field( 'hero_sub', 'ออกแบบโดยทีม Agency ไม่ต้องปวดหัว ไม่ต้องเข้าใจโค้ด เราสร้างให้ หน้าตาไม่เหมือน AI ใช้ทำเงินได้ทันที เริ่มต้นแค่ 7,990 THB' );
$hero_cta   = wpb_field( 'hero_cta', '＋ Add LINE ปรึกษาทำเว็บฟรี' );
?>
<section class="cd-hero">
	<div class="cd-herobg"></div>
	<div class="cd-heroveil"></div>
	<div class="cd-wrap cd-hero-inner">
		<div class="cd-chip"><?php echo esc_html( $hero_tag ); ?></div>
		<h1><?php echo esc_html( $hero_title ); ?></h1>
		<p><?php echo esc_html( $hero_sub ); ?></p>
		<div class="cd-actions">
			<a class="cd-btn cd-btn-line cd-btn-hero" href="<?php echo esc_url( $line_url ); ?>"><?php echo esc_html( $hero_cta ); ?></a>
		</div>
	</div>
</section>

<?php
/* ===== PROBLEM ===== */
$prob_h     = wpb_field( 'problem_heading', 'ขายดีเท่าไหร่<br>แต่กำไรให้ <em>Platform หมด</em>' );
$prob_lead  = wpb_field( 'problem_lead', 'ปัญหาที่เจ้าของธุรกิจออนไลน์ส่วนใหญ่เจอ คือยอดขายดี แต่กำไรหายไปกับค่า GP และเครื่องมือที่ควบคุมไม่ได้' );
$problems   = wpb_field( 'problems', array(
	array( 'text' => 'ค่า GP เพิ่มทุกปี กำไรค่อยๆ ลดลงเรื่อยๆ ขายดีแต่ไม่รวยขึ้น' ),
	array( 'text' => 'อยากมีเว็บไซต์เป็นของตัวเอง แต่สร้างเองหรือใช้ AI ก็ได้เว็บที่ดูไม่เป็นมืออาชีพ' ),
	array( 'text' => 'ต่อให้มีเว็บก็มีปัญหา เว็บโหลดช้า ไม่ติดอันดับ Google' ),
	array( 'text' => 'ทีมดูแลไม่เวิร์ค ย้ายออกไม่ได้ ปัญหาที่มีไม่ถูกแก้ ทำให้เสียโอกาสทางธุรกิจ' ),
) );
$prob_img   = wpb_field( 'problem_image', $img . 'stock-analytics.jpg' );
?>
<section class="cd-wrap cd-sec">
	<div class="cd-prob-grid">
		<div>
			<div class="cd-prob-head">
				<h2 class="cd-h2"><?php echo wp_kses_post( $prob_h ); ?></h2>
				<p><?php echo esc_html( $prob_lead ); ?></p>
			</div>
			<div class="cd-pain-list">
				<?php $i = 1; foreach ( (array) $problems as $p ) :
					$txt = is_array( $p ) ? ( $p['text'] ?? '' ) : $p; ?>
					<div class="cd-pain">
						<span class="n"><?php echo esc_html( str_pad( $i, 2, '0', STR_PAD_LEFT ) ); ?></span>
						<p><?php echo esc_html( $txt ); ?></p>
					</div>
				<?php $i++; endforeach; ?>
			</div>
		</div>
		<div class="cd-prob-photo" style="position:relative;overflow:hidden;border-radius:16px">
			<img src="<?php echo esc_url( $prob_img ); ?>" alt="แดชบอร์ดวิเคราะห์ข้อมูลเว็บไซต์" loading="lazy" style="width:100%;height:100%;object-fit:cover;display:block">
			<div style="position:absolute;inset:0;background:linear-gradient(180deg,rgba(8,22,52,0) 40%,rgba(8,22,52,.45) 100%)"></div>
			<span style="position:absolute;left:16px;top:16px;font-family:'IBM Plex Mono',monospace;font-size:10.5px;letter-spacing:.16em;color:rgba(255,255,255,.95);text-transform:uppercase;background:rgba(15,23,42,.55);border:1px solid rgba(255,255,255,.25);padding:5px 11px;border-radius:999px;font-weight:500">ANALYTICS</span>
		</div>
	</div>
</section>

<?php
/* ===== SOLUTION ===== */
$sol_h    = wpb_field( 'solution_heading', "เว็บไซต์ คือจุดเริ่มต้นของระบบ<br>ที่สร้างรายได้อย่างยั่งยืน" );
$sol_p    = wpb_field( 'solution_text', 'wpbuilder บริการดูแลครบตั้งแต่ต้นจนจบ รับทำเว็บไซต์ → ยิงแอด → ดัน SEO → รองรับ AI Search ให้คุณได้เว็บไซต์ที่เป็นสินทรัพย์ของคุณเอง 100%' );
?>
<section class="cd-sol cd-sec">
	<div class="cd-solbg"></div>
	<div class="cd-solveil"></div>
	<div class="cd-wrap cd-sol-inner">
		<h3><?php echo wp_kses_post( $sol_h ); ?></h3>
		<p><?php echo esc_html( $sol_p ); ?></p>
	</div>
</section>

<?php
/* ===== WHY (bento) ===== */
$why_h = wpb_field( 'why_heading', 'ทำไมต้องทำเว็บไซต์ที่ <em>wpbuilder</em>' );
$reasons = wpb_field( 'reasons', array(
	array( 'slot'=>'big',  'title'=>"รองรับ SEO\nและ AI Search เต็มรูปแบบ", 'desc'=>'โครงสร้างเว็บพร้อมติดอันดับ Google ตั้งแต่วันแรก และรองรับการค้นหาด้วย AI Search ยุคใหม่ ช่วยให้ลูกค้าเจอธุรกิจคุณก่อนใคร เพิ่ม Traffic คุณภาพแบบไม่ต้องจ่ายค่าคลิกทุกครั้ง', 'image'=>$img.'stock-laptop-code.jpg' ),
	array( 'slot'=>'sm',   'title'=>"ไม่มีค่า GP\nเว็บเป็นของคุณ 100%", 'desc'=>'เป็นระบบของคุณทั้งหมด ไม่ต้องแบ่งกำไรให้แพลตฟอร์ม', 'image'=>$img.'stock-team2.jpg' ),
	array( 'slot'=>'sm',   'title'=>'หลังบ้าน WordPress', 'desc'=>'จัดการเนื้อหาเองง่าย ต่อยอดการตลาดได้ Full Funnel', 'image'=>$img.'stock-dashboard.jpg' ),
	array( 'slot'=>'sm',   'title'=>'เก็บ Data อิสระ', 'desc'=>'นำข้อมูลลูกค้าไปยิงแอด Google, Facebook, TikTok ได้เต็มที่', 'image'=>$img.'stock-analytics.jpg' ),
	array( 'slot'=>'sm',   'title'=>'ดีไซน์มืออาชีพ', 'desc'=>'ออกแบบตรงแบรนด์ Responsive ทุกจอ ไม่เหมือน AI', 'image'=>$img.'stock-design.jpg' ),
	array( 'slot'=>'wide', 'title'=>'ทีม IT ดูแล Cyber Security', 'desc'=>'มีทีม IT เฝ้าระวังและรับมือการโจมตีเว็บไซต์ตลอด 24 ชั่วโมง พร้อมระบบ Security ที่ปกป้องข้อมูลและความน่าเชื่อถือของธุรกิจคุณ — ปัญหาใหญ่ที่เจ้าของเว็บส่วนใหญ่มองข้าม แต่เราดูแลให้ครบ', 'image'=>$img.'stock-security.jpg' ),
) );
?>
<section class="cd-why cd-sec">
	<div class="cd-wrap">
		<h2 class="cd-h2"><?php echo wp_kses_post( $why_h ); ?></h2>
		<div class="cd-why-grid">
			<?php foreach ( (array) $reasons as $r ) :
				$slot = $r['slot'] ?? 'sm';
				$title = $r['title'] ?? '';
				$desc  = $r['desc'] ?? '';
				$rimg  = $r['image'] ?? '';
				if ( is_array( $rimg ) ) $rimg = $rimg['url'] ?? ''; ?>
				<div class="cd-why-card <?php echo esc_attr( $slot ); ?>">
					<img class="cd-why-bg" src="<?php echo esc_url( $rimg ); ?>" alt="<?php echo esc_attr( str_replace( "\n", ' ', $title ) ); ?>" loading="lazy">
					<div class="cd-why-veil"></div>
					<div class="cd-why-body">
						<h4><?php echo nl2br( esc_html( $title ) ); ?></h4>
						<p><?php echo esc_html( $desc ); ?></p>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php
/* ===== RTB (count-up) ===== */
$rtb_h = wpb_field( 'rtb_heading', 'ตัวเลขที่ <em>พิสูจน์ได้</em>' );
$rtb = wpb_field( 'rtb', array(
	array( 'value'=>8,   'suffix'=>' ปี', 'label'=>'ประสบการณ์ของทีม', 'sub'=>'เว็บ · SEO · โฆษณาออนไลน์', 'accent'=>'#2563eb' ),
	array( 'value'=>95,  'suffix'=>'%',   'label'=>'ลูกค้าใช้บริการต่อเนื่อง', 'sub'=>'สร้างมาแล้วกว่า 100 เว็บ', 'accent'=>'#4f46e5' ),
	array( 'value'=>300, 'suffix'=>'+',   'label'=>'Keyword ติดอันดับ 1 Google', 'sub'=>'ผลลัพธ์ที่วัดได้จริง', 'accent'=>'#0891b2' ),
) );
?>
<section class="cd-wrap cd-sec">
	<h2 class="cd-h2"><?php echo wp_kses_post( $rtb_h ); ?></h2>
	<div class="cd-rtb-grid">
		<?php foreach ( (array) $rtb as $r ) :
			$accent = $r['accent'] ?? '#2563eb'; ?>
			<div class="cd-rtb-card" style="--rtb-accent:<?php echo esc_attr( $accent ); ?>">
				<div class="top" style="background:<?php echo esc_attr( $accent ); ?>"></div>
				<div class="num" style="color:<?php echo esc_attr( $accent ); ?>" data-value="<?php echo esc_attr( $r['value'] ?? 0 ); ?>" data-suffix="<?php echo esc_attr( $r['suffix'] ?? '' ); ?>">0<?php echo esc_html( $r['suffix'] ?? '' ); ?></div>
				<div class="lab"><?php echo esc_html( $r['label'] ?? '' ); ?></div>
				<div class="sub"><?php echo esc_html( $r['sub'] ?? '' ); ?></div>
			</div>
		<?php endforeach; ?>
	</div>
</section>

<?php
/* ===== PROCESS / FLOW ===== */
$flow_h = wpb_field( 'flow_heading', 'ขั้นตอน <em>การทำงาน</em>' );
$flow = wpb_field( 'flow', array(
	array( 'n'=>'01', 'title'=>'รับบรีฟ', 'desc'=>'ทำความเข้าใจธุรกิจ และกลุ่มเป้าหมายของคุณ' ),
	array( 'n'=>'02', 'title'=>'คอนเฟิร์ม', 'desc'=>'เลือกรูปแบบเว็บไซต์ เสนอดีไซน์ที่เหมาะกับธุรกิจ' ),
	array( 'n'=>'03', 'title'=>'ออกแบบ & พัฒนา', 'desc'=>'พัฒนางานจริง ส่งมอบตามไทม์ไลน์ที่กำหนด' ),
	array( 'n'=>'04', 'title'=>'ส่งมอบงาน', 'desc'=>'ส่งมอบงาน สร้าง User password และสอนวิธีใช้งาน' ),
) );
?>
<section class="cd-wrap cd-sec" style="padding-top:0">
	<h2 class="cd-h2"><?php echo wp_kses_post( $flow_h ); ?></h2>
	<div class="cd-flow-grid">
		<?php foreach ( (array) $flow as $f ) : ?>
			<div class="cd-step">
				<span class="n"><?php echo esc_html( $f['n'] ?? '' ); ?></span>
				<h4><?php echo esc_html( $f['title'] ?? '' ); ?></h4>
				<p><?php echo esc_html( $f['desc'] ?? '' ); ?></p>
			</div>
		<?php endforeach; ?>
	</div>
</section>

<?php get_template_part( 'template-parts/front', 'portfolio-pricing' ); ?>
<?php get_template_part( 'template-parts/front', 'offer-faq-about' ); ?>

<?php get_footer();
