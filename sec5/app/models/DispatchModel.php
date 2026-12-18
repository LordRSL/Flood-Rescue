<?php
/** dispatch_Team = ใบสั่งการ: ส่ง 1 ทีม ไป 1 เหตุ (ผู้สั่ง = base_staff ของเหตุนั้น) */
class DispatchModel extends Model {
    protected string $table = 'dispatch_Team';
    protected string $pk = 'dispatch_team_id';

    /** สถานะใบสั่งการ (คอลัมน์ dispatch_Team.status ที่เพิ่มใน migration.sql) */
    public const STATUSES   = ['ส่งออกแล้ว', 'กำลังเดินทาง', 'กำลังปฏิบัติงาน', 'เสร็จสิ้นภารกิจ', 'ยกเลิก'];
    /** สถานะที่ถือว่า "ทีมไม่ว่าง" */
    public const ACTIVE     = ['ส่งออกแล้ว', 'กำลังเดินทาง', 'กำลังปฏิบัติงาน'];
    public const ACTIVE_SQL = "'ส่งออกแล้ว','กำลังเดินทาง','กำลังปฏิบัติงาน'";

    public function stats(): array {
        return $this->q("SELECT
            (SELECT COUNT(*) FROM frontline_team)  AS teams,
            (SELECT COUNT(*) FROM frontline_Staff) AS staff,
            (SELECT COUNT(DISTINCT team_id) FROM dispatch_Team WHERE status IN (" . self::ACTIVE_SQL . ")) AS busy_teams,
            (SELECT COUNT(*) FROM incident WHERE status <> 'เสร็จสิ้น') AS open_incidents")->fetch();
    }

    /** รายละเอียดใบสั่งการสำหรับหน้าแสดง Requirement */
    public function findForRequirementView(int $dispatchTeamId): ?array {
        $row = $this->q("SELECT
                d.dispatch_team_id, d.team_id, d.incident_id, d.status,
                t.teamname, t.type,
                i.address, i.water_lv, i.status AS incident_status,
                b.name AS base_staff_name
            FROM dispatch_Team d
            JOIN frontline_team t ON t.team_id = d.team_id
            JOIN incident i ON i.incident_id = d.incident_id
            JOIN base_Staff b ON b.base_staff_id = d.base_staff_id
            WHERE d.dispatch_team_id = ?", [$dispatchTeamId])->fetch();

        return $row ?: null;
    }

    public function search(string $q = ''): array {
        $sql = "SELECT d.dispatch_team_id, d.team_id, d.incident_id, d.status,
                       t.teamname, t.type, i.address, i.status AS incident_status, b.name AS base_staff_name
                  FROM dispatch_Team d
                  JOIN frontline_team t ON t.team_id = d.team_id
                  JOIN incident i       ON i.incident_id = d.incident_id
                  JOIN base_Staff b     ON b.base_staff_id = d.base_staff_id";
        $p = [];
        if ($q !== '') {
            $sql .= " WHERE t.teamname LIKE ? OR d.status LIKE ? OR i.address LIKE ?
                         OR CONCAT('Di-', LPAD(d.dispatch_team_id, 3, '0')) LIKE ?
                         OR CONCAT('INC-', LPAD(d.incident_id, 3, '0')) LIKE ?";
            $l = $this->like($q);
            $p = [$l, $l, $l, $l, $l];
        }
        return $this->q($sql . " ORDER BY d.dispatch_team_id DESC", $p)->fetchAll();
    }

    /** รายชื่อทีมสำหรับเลือก พร้อมจำนวนสมาชิก และเหตุที่ทีมกำลังไปอยู่ (ถ้าไม่ว่าง) */
    public function teamPicker(): array {
        return $this->q("SELECT t.team_id, t.teamname, t.type,
                (SELECT COUNT(*) FROM team_member m WHERE m.team_id = t.team_id AND m.end_at IS NULL) AS member_count,
                (SELECT d.incident_id FROM dispatch_Team d WHERE d.team_id = t.team_id
                    AND d.status IN (" . self::ACTIVE_SQL . ") ORDER BY d.dispatch_team_id DESC LIMIT 1) AS busy_incident
              FROM frontline_team t ORDER BY t.team_id")->fetchAll();
    }

    /**
     * ดึง Requirement ทั้งหมดของ Incident จาก 2 แหล่ง:
     * 1) ความต้องการเริ่มต้นจาก caller_Require
     * 2) Requirement ที่ถูกเลือกใน Report ของทุกทีมใน Incident เดียวกัน
     * รวมรายการซ้ำให้เหลือ 1 รายการ พร้อมแสดงแหล่งที่มา
     */
    public function requirementsForIncident(int $incidentId): array {
        if ($incidentId <= 0) {
            return [];
        }

        $sql = "SELECT
                    x.requirement_id,
                    x.type,
                    x.description,
                    GROUP_CONCAT(DISTINCT x.source ORDER BY x.source SEPARATOR ' / ') AS sources
                FROM (
                    SELECT
                        r.requirement_id,
                        r.type,
                        r.description,
                        'ผู้แจ้งเหตุ' AS source
                    FROM incident i
                    JOIN caller_Require cr ON cr.caller_id = i.caller_id
                    JOIN requirement r ON r.requirement_id = cr.requirement_id
                    WHERE i.incident_id = ?

                    UNION ALL

                    SELECT
                        r.requirement_id,
                        r.type,
                        r.description,
                        'Report' AS source
                    FROM dispatch_Team d
                    JOIN report rp ON rp.dispatch_team_id = d.dispatch_team_id
                    JOIN requirement r ON r.requirement_id = rp.requirement_id
                    WHERE d.incident_id = ?
                ) AS x
                GROUP BY x.requirement_id, x.type, x.description
                ORDER BY x.requirement_id";

        return $this->q($sql, [$incidentId, $incidentId])->fetchAll();
    }

    /** ถ้าทีมนี้มีใบสั่งการที่ยังไม่จบอยู่แล้ว คืนรหัสเหตุนั้น (ไม่นับใบสั่งการ $exceptId) */
    public function activeConflict(int $teamId, ?int $exceptId = null): ?int {
        $r = $this->q("SELECT incident_id FROM dispatch_Team
                        WHERE team_id = ? AND dispatch_team_id <> ? AND status IN (" . self::ACTIVE_SQL . ") LIMIT 1",
            [$teamId, $exceptId ?? 0])->fetchColumn();
        return $r === false ? null : (int)$r;
    }

    /** ส่งหลายทีมในคราวเดียว = 1 ทีม 1 แถว */
    public function createMany(int $incidentId, int $baseStaffId, array $teamIds): void {
        $this->db->beginTransaction();
        try {
            foreach ($teamIds as $tid) {
                $this->q("INSERT INTO dispatch_Team (team_id, base_staff_id, incident_id, status) VALUES (?, ?, ?, 'ส่งออกแล้ว')",
                    [$tid, $baseStaffId, $incidentId]);
            }
            $this->db->commit();
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function updateRow(int $id, int $incidentId, int $teamId, int $baseStaffId, string $status): void {
        $this->q("UPDATE dispatch_Team SET incident_id = ?, team_id = ?, base_staff_id = ?, status = ? WHERE dispatch_team_id = ?",
            [$incidentId, $teamId, $baseStaffId, $status, $id]);
    }

    public function remove(int $id): void {
        $r = $this->q("SELECT
                (SELECT COUNT(*) FROM dispatch_Vehicle WHERE dispatch_team_id = ?) AS v,
                (SELECT COUNT(*) FROM dispatch_supply  WHERE dispatch_team_id = ?) AS s,
                (SELECT COUNT(*) FROM report           WHERE dispatch_team_id = ?) AS r", [$id, $id, $id])->fetch();
        if ($r['v'] + $r['s'] + $r['r'] > 0) {
            throw new DomainException("ลบไม่ได้ ใบสั่งการนี้มีข้อมูลต่อเนื่องอยู่ (ยานพาหนะ {$r['v']} / เสบียง {$r['s']} / รายงาน {$r['r']}) — ถ้าไม่ไปแล้วให้เปลี่ยนสถานะเป็น \"ยกเลิก\" แทน");
        }
        $this->delete($id);
    }
}
