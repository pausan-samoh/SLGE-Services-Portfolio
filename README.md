# SLGE Services | Internship Portfolio

สำเนาโค้ด Laravel 12 สำหรับให้ทีมฝึกงานดูโครงสร้างและทดลองรันในเครื่อง ใช้ฐานข้อมูล SQLite ที่สร้างใหม่และบัญชีตัวอย่าง

## ส่วนของระบบที่ดูได้

- แดชบอร์ดนักศึกษา ระบบเช็กอินกิจกรรม และการสร้างใบประกาศ อยู่ใน `app/Http/Controllers/` และ `resources/views/`
- ระบบห้องสมุด การนัดหมาย และฟังก์ชันอื่น ๆ ของ AERIS ดูเส้นทางได้ใน `routes/web.php`
- เมนูมือถือที่ลากเลือกปลายทางได้และหน้า Contacts อยู่ใน `resources/views/layouts/components.blade.php`
- โครงสร้างฐานข้อมูลอยู่ใน `database/migrations/`

## ฐานข้อมูลและการเชื่อมต่อ

ระบบใช้ **1 ฐานข้อมูลหลักต่อการติดตั้ง** โมดูล SLGE Services และ AERIS ใช้การเชื่อมต่อเดียวกันและจัดข้อมูลคนละกลุ่มตาราง การตั้งค่าของโปรเจกต์ต้นทางที่ตรวจพบใช้ **MySQL** ส่วน Portfolio ใช้ **SQLite** ในไฟล์ `database/database.sqlite` ที่สร้างใหม่ในเครื่อง

Laravel อ่าน `DB_CONNECTION` จาก `.env` ผ่าน [config/database.php](config/database.php) เพื่อเลือกการเชื่อมต่อเริ่มต้น สำเนานี้ให้เริ่มจาก [.env.example](.env.example) และใช้ migrations ใน [database/migrations](database/migrations) สร้างตาราง Model ใน [app/Models](app/Models) ใช้ Eloquent อ่านและบันทึกข้อมูล ส่วนบางงานใน Controller ใช้ Laravel Query Builder ผ่าน `DB`

```mermaid
flowchart LR
    UI["หน้าเว็บ Blade / ฟอร์ม"] --> Route["routes/web.php"]
    Route --> Controller["Controller"]
    Controller --> Data["Eloquent Model / Query Builder"]
    Data --> Database["ฐานข้อมูลหลัก 1 ฐาน"]
    Env[".env → config/database.php"] --> Database
```

| ส่วนของระบบ | จุดที่เชื่อมจากหน้าเว็บ | ตารางที่เกี่ยวข้อง |
| --- | --- | --- |
| เข้าสู่ระบบ | `POST /login` → [LoginController](app/Http/Controllers/Auth/LoginController.php) และ [config/auth.php](config/auth.php) | `student_abroad` สำหรับนักศึกษาและ `slge_executives` สำหรับบุคลากร ผ่าน guard `web` และ `executive` ตามลำดับ |
| เช็กอินกิจกรรม | `/checkin` → [CheckinController](app/Http/Controllers/CheckinController.php) | `checkins.student_id` อ้างถึง `student_abroad.studentcode` และ `checkins.activity_id` อ้างถึง `activities.id` |
| แบบฟอร์มและใบประกาศ | [FileUploadController](app/Http/Controllers/FileUploadController.php) และ [CertificateController](app/Http/Controllers/CertificateController.php) | `form` และ `certificate` เชื่อมข้อมูลนักศึกษากับกิจกรรม ส่วน `checkins.form_id` อ้างถึง `form.id` |
| จองห้อง | `/booking` → [BookController](app/Http/Controllers/BookController.php) | `book.room_id` อ้างถึง `room.id` และ `book.student_id` อ้างถึง `student_abroad.studentcode` |
| ห้องสมุด AERIS | `/library` → [LibraryController](app/Http/Controllers/LibraryController.php) | `aeris_borrowings.book_id` อ้างถึง `aeris_books.id` โดย Model เชื่อมผู้ยืมผ่าน `student_abroad_id` หรือ `exec_id` |
| นัดหมาย AERIS | `/appointments` → [AppointmentController](app/Http/Controllers/AppointmentController.php) | `aeris_appointments.lecturer_exec_id` อ้างถึง `slge_executives.id` และ Model เชื่อมนักศึกษาผ่าน `student_abroad_id` → `student_abroad.StudentID` |

ตาราง `sessions`, `cache` และ `jobs` ใช้เก็บข้อมูลการเข้าสู่ระบบชั่วคราว แคช และงานในคิวตามการตั้งค่าของ Laravel ใน Portfolio ทั้งสามส่วนใช้ฐานเดียวกับข้อมูลแอป ดูรายละเอียดใน [config/session.php](config/session.php), [config/cache.php](config/cache.php) และ [config/queue.php](config/queue.php)

## ลำดับที่ใช้สาธิตตอนสัมภาษณ์

1. **เปิดระบบด้วยข้อมูลตัวอย่าง** ใช้บัญชีเดโมเข้าสู่ระบบ แล้วชี้ให้เห็นว่าข้อมูลนักศึกษามาจากตาราง `student_abroad`
2. **ไล่หนึ่งฟีเจอร์ตั้งแต่หน้าจอถึงฐานข้อมูล** ใช้หน้า Check-in เป็นตัวอย่าง เปิด [routes/web.php](routes/web.php) ตามไปที่ [CheckinController](app/Http/Controllers/CheckinController.php) แล้วให้ดูว่า [Checkin Model](app/Models/Checkin.php) เชื่อมนักศึกษากับกิจกรรมอย่างไร ฐานเดโมเริ่มต้นแบบไม่มีกิจกรรม จึงอธิบายการบันทึกจากโค้ดได้
3. **เปรียบเทียบกับอีกโมดูล** เปิดหน้าห้องสมุดหรือการนัดหมาย แล้วให้ดูว่า AERIS ใช้ฐานเดียวกันและอ้างถึงบัญชีนักศึกษาหรือบุคลากรเดิม
4. **โชว์งานฝั่งหน้าจอ** ใช้หน้าจอขนาดมือถือสาธิตการลากปุ่มเมนูไปยังจุดหมายและเปิดหน้า Contacts ที่ใช้ข้อมูลสมมติ [ดู Blade layout](resources/views/layouts/components.blade.php)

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
