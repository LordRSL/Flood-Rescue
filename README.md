# Flood Rescue Operations Database System

**ระบบฐานข้อมูลศูนย์สั่งการและประสานงานปฏิบัติการกู้ภัยน้ำท่วมหาดใหญ่**

โปรเจกต์กลุ่มสำหรับจัดการข้อมูลและประสานงานการปฏิบัติการกู้ภัยน้ำท่วม โดยแบ่งระบบออกเป็น 5 ส่วนที่เชื่อมโยงกับฐานข้อมูลร่วมกัน

> **My contribution:** Section 1 — Inventory & Supply Management (ระบบคลังและเบิกจ่ายเสบียงประจำฐาน)
>
> Repository นี้เก็บภาพรวมของโปรเจกต์กลุ่ม ส่วน Section 2–5 เป็นงานของผู้ร่วมทีมแต่ละส่วน ควรให้เครดิตผู้พัฒนาแต่ละส่วนตามจริงก่อนนำไปเผยแพร่หรือใช้เป็น Portfolio

## Project Overview

| Section | Module | Main responsibilities |
|---|---|---|
| 1 | Inventory & Supply Management | จัดการประเภทเสบียง สต็อกประจำฐาน และการเบิกจ่ายเสบียงให้ทีม |
| 2 | Vehicle Management | จัดการข้อมูลยานพาหนะ ประเภทยานพาหนะ และรายการจัดส่ง/ปฏิบัติการ |
| 3 | Operations Base & Personnel | จัดการฐานปฏิบัติการ เจ้าหน้าที่ภาคสนาม ผู้แจ้งเหตุ และความต้องการของผู้แจ้งเหตุ |
| 4 | Incident & Reports | จัดการเหตุการณ์ รายงาน และความต้องการที่เกี่ยวข้อง |
| 5 | Teams & Dispatch | จัดการสมาชิก ทีม เจ้าหน้าที่ภาคสนาม และการมอบหมายงาน |

## My Contribution — Section 1

Section 1 พัฒนาด้วยแนวทาง MVC แยกการทำงานเป็น Controller, Model และ View โดยมีความสามารถหลักดังนี้

- **Supply Categories:** เพิ่ม ดู ค้นหา แก้ไข และลบประเภทเสบียง
- **Base Supplies:** จัดการจำนวนเสบียงของแต่ละฐานปฏิบัติการ พร้อมค้นหา กรองตามฐาน และกรองสถานะสต็อก
- **Dispatch Supplies:** บันทึกการเบิกเสบียงให้ทีม ค้นหา/กรองรายการ แก้ไข และลบรายการเบิก
- **Stock Adjustment:** เมื่อลงรายการเบิก ระบบจะหักจำนวนจากคลังของฐาน และเมื่อแก้ไขหรือลบรายการจะปรับ/คืนจำนวนตามรายการ
- **Dashboard:** แสดงข้อมูลสรุปประเภทเสบียง รายการสต็อก การเบิกจ่าย จำนวนทีมที่ได้รับเสบียง สต็อกต่ำ และรายการเบิกล่าสุด

### Technical details in Section 1

- Front controller และ route whitelist สำหรับกำหนด Controller/Action ที่เรียกใช้งานได้
- ใช้ PDO และ prepared statements สำหรับคำสั่งฐานข้อมูล
- ใช้ database transactions ในกระบวนการเบิก/แก้ไข/ลบ เพื่อให้การปรับสต็อกและประวัติการเบิกเป็นชุดการทำงานเดียวกัน
- มี CSRF token สำหรับคำขอที่เปลี่ยนแปลงข้อมูล
- แยก Controller, Model, View และ helper functions ออกจากกัน

## Tech Stack

- PHP 8.0+
- MySQL หรือ MariaDB
- HTML, CSS, JavaScript
- PDO และ MySQLi (แต่ละ Section มีรูปแบบการเชื่อมต่อฐานข้อมูลของตนเอง)
- XAMPP สำหรับสภาพแวดล้อมพัฒนาในเครื่อง

## Project Structure

```text
Flood-Rescue-GitHub/
├── README.md
├── .gitignore
├── database.local.example.php
├── g07/                 # หน้าเชื่อมไปยังแต่ละ Section
├── sec1/                # Inventory & Supply Management (my contribution)
│   ├── config/
│   ├── controllers/
│   ├── core/
│   ├── models/
│   ├── views/
│   └── index.php
├── sec2/                # Vehicle Management
├── sec3/                # Operations Base & Personnel
├── sec4/                # Incident & Reports
└── sec5/                # Teams & Dispatch
```

## Setup (Local Development)

1. ติดตั้ง XAMPP หรือสภาพแวดล้อมที่มี PHP 8.0+, MySQL/MariaDB และเปิด Apache กับ MySQL
2. วางหรือ clone repository นี้ไว้ในโฟลเดอร์ `htdocs` (เช่น `htdocs/Flood-Rescue-GitHub`)
3. คัดลอก `database.local.example.php` เป็น `database.local.php`
4. แก้ `host`, `name`, `user` และ `pass` ใน `database.local.php` ให้ตรงกับฐานข้อมูลในเครื่อง
5. สร้างฐานข้อมูลและนำเข้า **ไฟล์ SQL schema ที่ผ่านการตรวจสอบและได้รับจากทีม**
6. เปิด `http://localhost/<ชื่อโฟลเดอร์โปรเจกต์>/g07/` เช่น `http://localhost/Flood-Rescue-GitHub/g07/`

### Database note

ไฟล์ที่ได้รับสำหรับจัดทำ Repository นี้ **ไม่มีไฟล์ `.sql` สำหรับสร้าง schema หรือข้อมูลตัวอย่าง** จึงยังไม่สามารถยืนยันการติดตั้งและรันระบบครบทุก Section ได้ ต้องขอ schema จากทีมก่อน และควรตรวจสอบ/ลบข้อมูลส่วนบุคคลหรือข้อมูลจริงออกจากไฟล์ SQL ก่อนนำขึ้น GitHub

## Configuration & Security

- `database.local.php` ใช้เก็บ credentials ในเครื่องและถูก ignore โดย Git
- อย่า commit รหัสผ่าน ฐานข้อมูลจริง API keys หรือข้อมูลส่วนบุคคล
- `database.local.example.php` เป็นเพียงค่าตัวอย่าง ต้องแก้ให้ตรงกับ environment ก่อนใช้งาน
- ใช้ `DEBUG = false` เป็นค่าเริ่มต้น และเปิด debug เฉพาะระหว่างพัฒนาในเครื่อง
- ก่อนเปิด Repository เป็น Public ควรได้รับอนุญาตจากสมาชิกกลุ่ม และตรวจสอบสิทธิ์การเผยแพร่ไฟล์ของทุก Section

## Notes from Developer

โปรเจกต์นี้เป็นผลงานกลุ่ม ควรอธิบายขอบเขตงานของตนเองอย่างชัดเจน โดยใน Repository นี้ระบุ Section 1 เป็นส่วนที่รับผิดชอบหลัก ไม่ควรอ้างว่าเป็นผู้พัฒนาทั้งระบบเพียงคนเดียว

สามารถเพิ่มภาพหน้าจอของ Section 1, รายละเอียดปัญหาที่พบ, แนวทางแก้ไข และสิ่งที่ได้เรียนรู้ได้ในภายหลัง โดยควรใช้ข้อมูลตัวอย่างแทนข้อมูลจริง
