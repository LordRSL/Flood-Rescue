<?php
/** frontline_team = "ทีม" (ชุดปฏิบัติการ) มีสมาชิกเป็น frontline_Staff ผ่าน team_member */
class TeamModel extends Model {
    protected string $table = 'frontline_team';
    protected string $pk = 'team_id';

    public const TYPES = ['ทีมแพทย์', 'ทีมกู้ภัย', 'ทีมสำรวจหน้างาน', 'ทีมลำเลียงสิ่งของ', 'ทีมอพยพ'];

    /** ทีมกำลังปฏิบัติงาน = มีใบสั่งการที่ยังไม่จบ (dispatch_Team.status อยู่ในกลุ่ม ACTIVE) */
    private const BUSY = "EXISTS(SELECT 1 FROM dispatch_Team d WHERE d.team_id = t.team_id AND d.status IN (" . DispatchModel::ACTIVE_SQL . "))";
    private const COLS = "t.team_id, t.teamname, t.type,
        (SELECT COUNT(*) FROM team_member m WHERE m.team_id = t.team_id AND m.end_at IS NULL) AS member_count";

    public function search(string $q = ''): array {
        $sql = "SELECT " . self::COLS . ", " . self::BUSY . " AS is_busy FROM frontline_team t";
        $p = [];
        if ($q !== '') {
            $sql .= " WHERE t.teamname LIKE ? OR t.type LIKE ? OR CONCAT('T', LPAD(t.team_id, 3, '0')) LIKE ?";
            $l = $this->like($q);
            $p = [$l, $l, $l];
        }
        return $this->q($sql . " ORDER BY t.team_id", $p)->fetchAll();
    }

    public function findWithStats(int $id): ?array {
        $r = $this->q("SELECT " . self::COLS . ", " . self::BUSY . " AS is_busy FROM frontline_team t WHERE t.team_id = ?", [$id])->fetch();
        return $r ?: null;
    }

    public function options(): array {
        return $this->q("SELECT team_id, teamname, type FROM frontline_team ORDER BY team_id")->fetchAll();
    }

    /** สมาชิกที่ยังอยู่ในทีม (end_at IS NULL) */
    public function members(int $id): array {
        return $this->q("SELECT m.member_id, m.start_at, f.front_line_id, f.name, f.role, " . FrontlineStaffModel::BUSY . " AS is_busy
                           FROM team_member m JOIN frontline_Staff f ON f.front_line_id = m.front_line_id
                          WHERE m.team_id = ? AND m.end_at IS NULL ORDER BY m.member_id", [$id])->fetchAll();
    }

    /** ประวัติสมาชิกที่ออกจากทีมไปแล้ว */
    public function pastMembers(int $id): array {
        return $this->q("SELECT m.member_id, m.start_at, m.end_at, f.front_line_id, f.name, f.role
                           FROM team_member m JOIN frontline_Staff f ON f.front_line_id = m.front_line_id
                          WHERE m.team_id = ? AND m.end_at IS NOT NULL ORDER BY m.end_at DESC", [$id])->fetchAll();
    }

    /** ผู้จัดทีม = base_Staff ที่สั่งส่งทีมนี้ (ผ่าน dispatch_Team) */
    public function organizers(int $id): array {
        return $this->q("SELECT d.dispatch_team_id, d.incident_id, d.status, b.base_staff_id, b.name
                           FROM dispatch_Team d JOIN base_Staff b ON b.base_staff_id = d.base_staff_id
                          WHERE d.team_id = ? ORDER BY d.dispatch_team_id", [$id])->fetchAll();
    }

    public function nameTaken(string $name, ?int $exceptId): bool {
        return (int)$this->q("SELECT COUNT(*) FROM frontline_team WHERE teamname = ? AND team_id <> ?", [$name, $exceptId ?? 0])->fetchColumn() > 0;
    }

    public function save(array $d, ?int $id): int {
        if ($id === null) {
            $this->q("INSERT INTO frontline_team (teamname, `type`) VALUES (?, ?)", [$d['teamname'], $d['type']]);
            return (int)$this->db->lastInsertId();
        }
        $this->q("UPDATE frontline_team SET teamname = ?, `type` = ? WHERE team_id = ?", [$d['teamname'], $d['type'], $id]);
        return $id;
    }

    /** ลบได้เฉพาะทีมที่ไม่มีประวัติเลย (ไม่เคยมีสมาชิก ไม่เคยถูกส่งปฏิบัติการ) เพื่อไม่ให้ประวัติหาย */
    public function remove(int $id): void {
        $n = (int)$this->q("SELECT COUNT(*) FROM dispatch_Team WHERE team_id = ?", [$id])->fetchColumn();
        if ($n > 0) { throw new DomainException("ลบไม่ได้ ทีมนี้มีประวัติการส่งทีมปฏิบัติการ $n รายการ"); }
        $m = (int)$this->q("SELECT COUNT(*) FROM team_member WHERE team_id = ?", [$id])->fetchColumn();
        if ($m > 0) { throw new DomainException("ลบไม่ได้ ทีมนี้มีสมาชิก/ประวัติสมาชิก $m รายการ (นำสมาชิกออกจากทีมได้ แต่ประวัติจะยังอยู่)"); }
        $this->delete($id);
    }
}
