# SLGE Services | Internship Portfolio

สำเนาโค้ด Laravel 12 สำหรับให้ทีมฝึกงานดูโครงสร้างและทดลองรันในเครื่อง ใช้ฐานข้อมูล SQLite ที่สร้างใหม่และบัญชีตัวอย่าง

## ส่วนของระบบที่ดูได้

- แดชบอร์ดนักศึกษา ระบบเช็กอินกิจกรรม และการสร้างใบประกาศ อยู่ใน `app/Http/Controllers/` และ `resources/views/`
- ระบบห้องสมุด การนัดหมาย และฟังก์ชันอื่น ๆ ของ AERIS ดูเส้นทางได้ใน `routes/web.php`
- เมนูมือถือที่ลากเลือกปลายทางได้และหน้า Contacts อยู่ใน `resources/views/layouts/components.blade.php`
- โครงสร้างฐานข้อมูลอยู่ใน `database/migrations/`

## วิธีเปิดในเครื่อง

ต้องมี PHP 8.2 ขึ้นไปพร้อมส่วนขยาย PDO SQLite, Composer และ Node.js 22 ให้รันคำสั่งนี้ใน PowerShell จากโฟลเดอร์ที่มีไฟล์ `artisan`

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
New-Item -ItemType File -Path database/database.sqlite
php artisan migrate --seed
npm ci
npm run build
php artisan serve
```

เปิด [หน้าเข้าสู่ระบบ](http://127.0.0.1:8000/login) แล้วใช้ Student ID `DEMO001` และรหัสผ่าน `slge-demo-local` บัญชีนี้เป็นนักศึกษาตัวอย่างสำหรับรันในเครื่อง

สำเนานี้ใช้ข้อมูลติดต่อสมมติและไอคอนแทนรูปโปรไฟล์ เก็บภาพแบนเนอร์ โลโก้ และภาพพื้นหลังของเว็บไว้ให้ตรวจหน้าจอได้ การจอง เช็กอิน และใบประกาศเริ่มจากฐานข้อมูลว่าง

แชร์กับผู้ตรวจงานผ่าน GitHub แบบ Private หากต้องการเผยแพร่โค้ดหรือภาพของหน่วยงานแบบสาธารณะ ควรขออนุญาตหน่วยงานก่อน
