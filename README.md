# wpbuilder — รับทำเว็บไซต์ (Landing Page)

หน้า Landing สำหรับบริการ **รับทำเว็บไซต์** ของ wpbuilder (Digital Agency / Software House)

## 🔗 ดู Preview

**[เปิดดูหน้าเว็บ →](https://naponsatha.github.io/wpbuilder/)** (GitHub Pages)

> Preview เป็น static prototype (React in-browser) — เห็นหน้าจริงครบทุก section + interactive
> (FAQ accordion, เลขวิ่ง, ปุ่มดูของแถม, hover effect)

## โครงสร้าง

| ส่วน | คืออะไร |
|---|---|
| `index.html` | Prototype ที่ GitHub Pages เสิร์ฟ (ทีมดูหน้านี้) |
| `assets/` | รูปภาพทั้งหมด (stock + graphic) |
| `wpbuilder-theme/` | WordPress theme (PHP, แบบ A: static/hardcode) สำหรับขึ้นจริง |
| `wpbuilder-SETUP-GUIDE.md` | คู่มือติดตั้ง theme บน WordPress |
| `wpbuilder-import.xml` | ตัวอย่าง Portfolio + Page Contact สำหรับ import |

## Section ในหน้า

Hero → Problem → Solution → Why (Bento) → ตัวเลขพิสูจน์ได้ (เลขวิ่ง) → ขั้นตอน → Portfolio → Featured Offer → Packages (3 + Custom) → Special Offer → FAQ → About → Footer

## WordPress Theme

- **แบบ A** — static PHP, content hardcode ในไฟล์ (perf เบาสุด, ดีไซน์ตรง prototype 100%)
- Portfolio ดึงจาก Post ที่ติด tag `portfolio`
- Interactive เขียนใหม่เป็น vanilla JS (ไม่ใช้ React)
- ดูวิธีติดตั้งใน [SETUP-GUIDE](wpbuilder-SETUP-GUIDE.md)

---
ออกแบบ + พัฒนาด้วย Claude Code
