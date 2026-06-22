# wpbuilder — WordPress Setup Guide

แปลงหน้า "รับทำเว็บไซต์" เป็น WordPress theme (**วิธี A: static / PHP hardcode** — content อยู่ในไฟล์ PHP, perf เบาสุด ดีไซน์ตรง prototype 100% + Portfolio ดึงจาก Post)

## ไฟล์ที่ส่งมอบ
- `wpbuilder-theme.zip` — theme พร้อม upload
- `wpbuilder-import.xml` — portfolio 4 ตัวอย่าง + Page Contact (optional)

## สิ่งที่ต้องมี
- WordPress 6.0+ / PHP 8.0+
- **ไม่ต้องลง plugin อะไรเลย** (ไม่ใช้ ACF) — Contact form ถ้าต้องการค่อยลง CF7

## แก้ content ยังไง
content ทั้งหมดอยู่ใน PHP — แก้ที่ argument ตัวที่ 2 ของ `wpb_field()`:
```php
// front-page.php
$hero_title = wpb_field( 'hero_title', "รับทำเว็บไซต์ ที่เป็นของคุณ 100%\n..." );
//                                       ^^^ แก้ข้อความตรงนี้
```
- **Hero / Solution / Why / RTB / Process / Featured / Pricing** → `front-page.php`, `template-parts/front-portfolio-pricing.php`
- **Special Offer / FAQ / About** → `template-parts/front-offer-faq-about.php`
- **Brand / phone / LINE url / footer** → ตอนนี้ใช้ default ใน header.php/footer.php
- **ปุ่ม Add LINE ทุกปุ่ม** → แก้ default ของ `line_url` (ค้นใน functions.php `wpb_line_url`) หรือบอกให้ช่วยแก้
> แก้ไฟล์ผ่าน WP admin: Appearance → Theme File Editor (หรือ FTP/SFTP)
> หรือส่งให้ช่วยแก้แล้ว re-upload

---

## STAGE A — ทดสอบบนเครื่อง (LocalWP)

### A1. ลง WordPress local
- โหลด **LocalWP** (localwp.com) ฟรี → สร้าง site ใหม่ "wpbuilder-local"
- จด local URL (เช่น `http://wpbuilder-local.local`)

### A2. ลง Theme
- WP Admin → Appearance → Themes → Add New → Upload Theme
- อัป `wpbuilder-theme.zip` → **Activate**

### A3. ลง Plugin
- **ไม่ต้องลงอะไร** (theme เป็น static PHP)
- (ภายหลังถ้าต้องการ contact form → ลง Contact Form 7)

### A4. ตั้งหน้าแรก
- Pages → Add New → ชื่อ "Home" → Publish
- Settings → Reading → "A static page" → Homepage: **Home** → Save
  > theme ใช้ `front-page.php` อัตโนมัติ — หน้าแรกจะแสดง landing ทันที

### A5. แก้ content
- content อยู่ในไฟล์ PHP (ดูหัวข้อ "แก้ content ยังไง" ด้านบน)
- แก้ผ่าน Appearance → **Theme File Editor** หรือ FTP/SFTP
- หรือส่งไฟล์ให้ช่วยแก้แล้ว re-upload theme
  - **ปุ่ม Add LINE:** ตอนนี้ default ลิงก์เป็น `#` — แก้ที่ `functions.php` → `wpb_line_url()` ใส่ลิงก์ LINE OA

### A6. Portfolio (ดึงจาก Post)
- Posts → Add New → ชื่อโครงการ (เช่น "Siri Property")
- ใส่ **Featured Image** (รูปผลงาน)
- ใส่ **Tag: `portfolio`** (สำคัญ — ดึงเฉพาะ post ที่ติด tag นี้)
- (optional) Custom Field `portfolio_cat` = หมวด เช่น "Real Estate · Website"
- Publish → หน้าแรกจะแสดง 4 อันล่าสุดอัตโนมัติ
  > หรือ import 4 ตัวอย่าง: Tools → Import → WordPress → อัป `wpbuilder-import.xml`
  > (ต้องเพิ่ม Featured Image เองภายหลัง — XML ไม่มีรูป)

### A7. เมนู (optional)
- Appearance → Menus → สร้าง "Primary" → เพิ่ม Home / Contact ฯลฯ
- Location: ✅ Primary Navigation
  > ถ้าไม่สร้างเมนู theme จะใช้ nav default (หน้าแรก/รับทำเว็บไซต์/SEO/Google Ads/ผลงาน/ติดต่อเรา)

### A8. ทดสอบ checklist
- [ ] หน้าแรกแสดงครบทุก section
- [ ] เลขวิ่ง (ตัวเลขพิสูจน์ได้) วิ่งตอน scroll ถึง
- [ ] FAQ accordion กดเปิด/ปิดได้
- [ ] ปุ่ม "ดูรายละเอียดของแถม" กดแล้ว list โผล่
- [ ] ปุ่ม Add LINE ลิงก์ไปถูก
- [ ] Portfolio แสดง post ที่ติด tag portfolio
- [ ] Responsive: ย่อ browser เป็น 375px
- [ ] Console (F12) ไม่มี error / 404

---

## STAGE B — ขึ้น server จริง

### B1. Hosting
- แนะนำ Cloudways + DigitalOcean (Singapore) หรือ Hostinger
- ลง WordPress ผ่าน dashboard hosting

### B2. ย้าย local → production
- **วิธีง่าย:** ลง plugin **All-in-One WP Migration** ทั้ง 2 ฝั่ง
  - Local: Export → ได้ไฟล์ `.wpress`
  - Production: Import ไฟล์ `.wpress`
- หรือทำ A2–A6 ซ้ำบน production แล้วลง theme + ACF ใหม่

### B3. DNS + SSL
- ชี้ domain → server IP (A record)
- เปิด SSL (Let's Encrypt ผ่าน hosting panel หรือ Cloudflare Full Strict)

### B4. Plugin production
- Cache: LiteSpeed Cache / WP Super Cache
- SEO: Rank Math (ตั้ง title/description หน้าแรก)
- Security: Wordfence (optional)

### B5. ตรวจสุดท้าย
- [ ] `https://domain.com` โหลดได้ มี SSL
- [ ] ทุก section + interactive ทำงาน
- [ ] ปุ่ม Add LINE ลิงก์ถูก
- [ ] PageSpeed (mobile) > 80
- [ ] เปิด cache + backup

---

## หมายเหตุทางเทคนิค
- **CSS** อยู่ใน `assets/css/main.css` (ยกจาก prototype 1:1 + WP additions) — ไม่ต้องแก้
- **Interactive** เขียนใหม่เป็น vanilla JS (`assets/js/main.js`) แทน React:
  FAQ accordion / gift toggle / count-up (ใช้ setInterval + scroll detect ไม่พึ่ง IntersectionObserver)
  / pricing hover lift (CSS) — ทำงานครบเหมือน prototype
- **default values** ฝังใน code ทุก field → ถึงไม่ลง ACF เลย หน้าก็แสดงถูกต้อง (แค่แก้ผ่าน admin ไม่ได้)
- ยังไม่ได้ test บน PHP runtime จริง (เครื่อง dev ไม่มี PHP) — ผ่าน structural lint แล้ว
  ให้ทดสอบจริงบน LocalWP ตาม Stage A ก่อนขึ้น production
- **ถ้าวิธี B (ACF) ไม่เวิร์ค** อยากลอง C (Elementor): บอกได้ จะ rebuild section เป็น Elementor template
