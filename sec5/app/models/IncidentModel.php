<?php
/** incident = เหตุการณ์ (อ่านอย่างเดียวในชุดนี้ — ส่วนสร้างเหตุเป็นของเพื่อนในทีม) */
class IncidentModel extends Model {
    protected string $table = 'incident';
    protected string $pk = 'incident_id';

    private function base(): string {
        return "SELECT i.incident_id, i.status, i.address, i.water_lv, i.base_staff_id, b.name AS base_staff_name,
                   (SELECT COUNT(*) FROM dispatch_Team d WHERE d.incident_id = i.incident_id
                       AND d.status IN (" . DispatchModel::ACTIVE_SQL . ")) AS active_teams
                FROM incident i JOIN base_Staff b ON b.base_staff_id = i.base_staff_id";
    }

    /** เหตุที่ยังไม่เสร็จสิ้น — ใช้เลือกในหน้าสร้างการส่งทีม */
    public function openList(): array {
        return $this->q($this->base() . " WHERE i.status <> 'เสร็จสิ้น' ORDER BY i.incident_id")->fetchAll();
    }
    public function findFull(int $id): ?array {
        $r = $this->q($this->base() . " WHERE i.incident_id = ?", [$id])->fetch();
        return $r ?: null;
    }
    /** ทุกเหตุ — ใช้ใน dropdown หน้าแก้ไข */
    public function options(): array {
        return $this->q("SELECT incident_id, status, address FROM incident ORDER BY incident_id")->fetchAll();
    }
}
