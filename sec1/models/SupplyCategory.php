<?php
/**
 * Model ของตาราง supply_category (ประเภทเสบียง)
 * รับผิดชอบเฉพาะการคุยกับฐานข้อมูลของตารางนี้ ไม่ตรวจข้อมูลหรือแสดงผล (ส่วนนั้นเป็นหน้าที่ controller/view)
 */
class SupplyCategory
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::pdo();
    }

    // ดึงรายการทั้งหมด ถ้ามีคำค้นจะกรองด้วยชื่อประเภท หรือรหัส (SC-001) พร้อมนับว่ามีกี่รายการเสบียงในฐานใช้ประเภทนี้ (used_count)
    public function all(string $q = ''): array
    {
        $sql = "SELECT c.*,
                       (SELECT COUNT(*) FROM base_supplies b WHERE b.category_id = c.category_id) AS used_count
                FROM supply_category c";
        $params = [];
        if ($q !== '') {
            $sql .= " WHERE c.category_name LIKE :q1 OR c.category_id = :qid";
            $params = [':q1' => "%$q%", ':qid' => code_to_id($q, 'SC')];
        }
        $st = $this->db->prepare($sql . " ORDER BY c.category_id");
        $st->execute($params);
        return $st->fetchAll();
    }

    // ดึง 1 แถวตาม id (ไม่พบคืน null)
    public function find(int $id): ?array
    {
        $st = $this->db->prepare("SELECT * FROM supply_category WHERE category_id = ?");
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    // เพิ่มประเภทใหม่ (ชื่อซ้ำจะ error 1062 เพราะคอลัมน์เป็น UNIQUE)
    public function create(string $name): void
    {
        $this->db->prepare("INSERT INTO supply_category (category_name) VALUES (?)")->execute([$name]);
    }

    // แก้ชื่อประเภทตาม id
    public function update(int $id, string $name): void
    {
        $this->db->prepare("UPDATE supply_category SET category_name = ? WHERE category_id = ?")->execute([$name, $id]);
    }

    // ลบตาม id (ถ้ายังมี base_supplies อ้างอิงอยู่ MySQL จะ error 1451 จาก FK)
    public function delete(int $id): void
    {
        $this->db->prepare("DELETE FROM supply_category WHERE category_id = ?")->execute([$id]);
    }
}
