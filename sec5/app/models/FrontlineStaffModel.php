<?php
/** frontline_Staff = เจ้าหน้าที่ภาคสนาม (คนที่ลงพื้นที่จริง) */
class FrontlineStaffModel extends Model {
    protected string $table = 'frontline_Staff';
    protected string $pk = 'front_line_id';

    /** สถานะ "กำลังปฏิบัติงาน" = ทีมที่สังกัดมีใบสั่งการที่ยังไม่จบ (คำนวณ ไม่ได้เก็บในตาราง) */
    public const BUSY = "EXISTS(SELECT 1 FROM team_member m
        JOIN dispatch_Team d ON d.team_id = m.team_id
        WHERE m.front_line_id = f.front_line_id AND m.end_at IS NULL AND d.status IN (" . DispatchModel::ACTIVE_SQL . "))";

    public function search(string $q = ''): array {
        $sql = "SELECT f.*,
                    (SELECT GROUP_CONCAT(t.teamname SEPARATOR ', ')
                       FROM team_member m JOIN frontline_team t ON t.team_id = m.team_id
                      WHERE m.front_line_id = f.front_line_id AND m.end_at IS NULL) AS teams,
                    " . self::BUSY . " AS is_busy
                FROM frontline_Staff f";
        $p = [];
        if ($q !== '') {
            $sql .= " WHERE f.name LIKE ? OR f.role LIKE ? OR CONCAT('F', LPAD(f.front_line_id, 3, '0')) LIKE ?";
            $l = $this->like($q);
            $p = [$l, $l, $l];
        }
        return $this->q($sql . " ORDER BY f.front_line_id", $p)->fetchAll();
    }

    public function roles(): array {
        return $this->q("SELECT DISTINCT role FROM frontline_Staff WHERE role IS NOT NULL AND role <> '' ORDER BY role")->fetchAll(PDO::FETCH_COLUMN);
    }

    /** ใช้เป็นตัวเลือกใน dropdown ของฟอร์มสมาชิก */
    public function options(): array {
        return $this->q("SELECT front_line_id, name, role FROM frontline_Staff ORDER BY front_line_id")->fetchAll();
    }

    /** เจ้าหน้าที่ที่ยังไม่มีทีม (ไม่มีช่วงสมาชิกที่ active) — รวมสมาชิกเก่าที่กลับเข้าทีมได้ */
    public function available(): array {
        return $this->q("SELECT f.front_line_id, f.name, f.role FROM frontline_Staff f
                          WHERE NOT EXISTS (SELECT 1 FROM team_member m WHERE m.front_line_id = f.front_line_id AND m.end_at IS NULL)
                          ORDER BY f.front_line_id")->fetchAll();
    }

    public function save(array $d, ?int $id): int {
        if ($id === null) {
            $this->q("INSERT INTO frontline_Staff (name, role, base_id) VALUES (?, ?, ?)", [$d['name'], $d['role'], $d['base_id']]);
            return (int)$this->db->lastInsertId();
        }
        $this->q("UPDATE frontline_Staff SET name = ?, role = ?, base_id = ? WHERE front_line_id = ?", [$d['name'], $d['role'], $d['base_id'], $id]);
        return $id;
    }

    public function remove(int $id): void {
        $n = (int)$this->q("SELECT COUNT(*) FROM team_member WHERE front_line_id = ?", [$id])->fetchColumn();
        if ($n > 0) { throw new DomainException('ลบไม่ได้ เจ้าหน้าที่คนนี้มีประวัติการเป็นสมาชิกทีม (ถ้ายังอยู่ในทีมให้นำออกก่อน แต่ประวัติจะยังอยู่)'); }
        $this->delete($id);
    }
}
