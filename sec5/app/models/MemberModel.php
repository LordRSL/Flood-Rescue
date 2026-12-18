<?php
/**
 * team_member = ช่วงเวลาที่เจ้าหน้าที่ภาคสนามอยู่ในทีม (start_at → end_at)
 * - end_at IS NULL = ยังเป็นสมาชิกอยู่ ; เจ้าหน้าที่หนึ่งคนมีช่วงที่ยังไม่สิ้นสุดได้ไม่เกิน 1 ช่วง
 * - "นำออกจากทีม" = ตั้ง end_at (ไม่ลบแถว) ; กลับเข้าทีมเดิม/ทีมใหม่ = เพิ่มแถวใหม่
 */
class MemberModel extends Model {
    protected string $table = 'team_member';
    protected string $pk = 'member_id';

    private const FROM = " FROM team_member m
        JOIN frontline_team  t ON t.team_id = m.team_id
        JOIN frontline_Staff f ON f.front_line_id = m.front_line_id";
    private const COLS = "m.member_id, m.team_id, m.front_line_id, m.start_at, m.end_at,
        t.teamname, f.name AS staff_name, f.role";

    /** $scope: active = ยังอยู่ในทีม | ended = ออกแล้ว | all = ทั้งหมด */
    public function search(?int $teamId = null, string $q = '', string $scope = 'active'): array {
        $w = []; $p = [];
        if ($scope === 'active') { $w[] = "m.end_at IS NULL"; }
        if ($scope === 'ended')  { $w[] = "m.end_at IS NOT NULL"; }
        if ($teamId) { $w[] = "m.team_id = ?"; $p[] = $teamId; }
        if ($q !== '') {
            $w[] = "(f.name LIKE ? OR f.role LIKE ? OR t.teamname LIKE ?)";
            $l = $this->like($q);
            array_push($p, $l, $l, $l);
        }
        $sql = "SELECT " . self::COLS . self::FROM . ($w ? " WHERE " . implode(" AND ", $w) : "")
             . " ORDER BY (m.end_at IS NULL) DESC, m.team_id, m.start_at, m.member_id";
        return $this->q($sql, $p)->fetchAll();
    }

    public function findFull(int $id): ?array {
        $r = $this->q("SELECT " . self::COLS . self::FROM . " WHERE m.member_id = ?", [$id])->fetch();
        return $r ?: null;
    }

    /** ทีมที่เจ้าหน้าที่คนนี้อยู่ตอนนี้ (ถ้ามี) */
    public function activeTeamOf(int $staffId): ?array {
        $r = $this->q("SELECT m.member_id, m.team_id, t.teamname FROM team_member m
                         JOIN frontline_team t ON t.team_id = m.team_id
                        WHERE m.front_line_id = ? AND m.end_at IS NULL LIMIT 1", [$staffId])->fetch();
        return $r ?: null;
    }

    /** เพิ่มเข้าทีม (เริ่มช่วงสมาชิกใหม่) — ห้ามถ้ายังอยู่ทีมอื่น */
    public function join(int $teamId, int $staffId): int {
        $cur = $this->activeTeamOf($staffId);
        if ($cur) { throw new DomainException('เจ้าหน้าที่คนนี้อยู่ในทีม "' . $cur['teamname'] . '" อยู่แล้ว (ต้องนำออกจากทีมเดิมก่อน)'); }
        try {
            $this->q("INSERT INTO team_member (team_id, front_line_id) VALUES (?, ?)", [$teamId, $staffId]);
        } catch (PDOException $e) {
            // กันกรณีกดซ้ำ/พร้อมกัน: unique index ของฐานข้อมูลจะปฏิเสธ
            if (($e->errorInfo[0] ?? '') === '23000') { throw new DomainException('เจ้าหน้าที่คนนี้อยู่ในทีมอื่นอยู่แล้ว'); }
            throw $e;
        }
        return (int)$this->db->lastInsertId();
    }

    /** นำออกจากทีม = สิ้นสุดช่วงสมาชิก (end_at) ไม่ลบประวัติ */
    public function leave(int $id): void {
        $n = $this->q("UPDATE team_member SET end_at = NOW() WHERE member_id = ? AND end_at IS NULL", [$id])->rowCount();
        if ($n === 0) { throw new DomainException('สมาชิกคนนี้ออกจากทีมไปแล้ว'); }
    }

    /** ย้ายทีม = จบช่วงเดิม + เริ่มช่วงใหม่ในทีมใหม่ (เจ้าหน้าที่คนเดิม) */
    public function move(int $id, int $newTeamId): void {
        $row = $this->find($id);
        if (!$row || $row['end_at'] !== null) { throw new DomainException('ช่วงสมาชิกนี้สิ้นสุดแล้ว แก้ไขไม่ได้'); }
        if ((int)$row['team_id'] === $newTeamId) { return; }
        $this->db->beginTransaction();
        try {
            $this->q("UPDATE team_member SET end_at = NOW() WHERE member_id = ?", [$id]);
            $this->q("INSERT INTO team_member (team_id, front_line_id) VALUES (?, ?)", [$newTeamId, $row['front_line_id']]);
            $this->db->commit();
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
}
