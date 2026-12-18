<?php
/**
 * คลาสเชื่อมต่อฐานข้อมูล MySQL ด้วย PDO
 * เรียกใช้: Database::pdo()  จะเชื่อมครั้งเดียวแล้วใช้ object เดิมซ้ำตลอดคำขอ (singleton)
 */
class Database
{
    private static ?PDO $pdo = null;

    // คืน object PDO สำหรับ query (สร้างครั้งแรกเมื่อถูกเรียก)
    public static function pdo(): PDO
    {
        if (self::$pdo === null) {
            self::$pdo = new PDO(
                'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
                DB_USER,
                DB_PASS,
                [
                    PDO::ATTR_ERRMODE             => PDO::ERRMODE_EXCEPTION,  // ถ้า SQL ผิดให้โยน exception (จับด้วย try/catch ได้)
                    PDO::ATTR_DEFAULT_FETCH_MODE  => PDO::FETCH_ASSOC,  // ผลลัพธ์เป็น array แบบ ชื่อคอลัมน์ => ค่า
                    PDO::ATTR_EMULATE_PREPARES    => false,  // ใช้ prepared statement จริงของ MySQL (กัน SQL injection)
                    PDO::MYSQL_ATTR_INIT_COMMAND  => "SET time_zone = '+07:00'",  // กำหนด timezone ของ connection ให้สอดคล้องกับระบบ
                ]
            );
        }
        return self::$pdo;
    }
}
