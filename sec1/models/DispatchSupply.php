<?php
/**
 * Model ของตาราง dispatch_supply (การเบิกเสบียงให้ทีมปฏิบัติการ)
 * จุดสำคัญ: เพิ่ม/แก้/ลบการเบิก ต้องปรับจำนวนใน base_supplies ด้วย จึงทำใน transaction เดียวกัน
 * ถ้าขั้นตอนใดพลาด ทุกอย่างถูกย้อนกลับ (rollback) ไม่ทำให้สต็อกเพี้ยน
 *   เพิ่ม = หักเสบียงของฐาน | แก้ไข = คืนของเดิมแล้วหักใหม่ | ลบ = คืนเข้าเสบียงของฐาน
 */
// การเบิกสิ่งของให้ทีม: ทุกการเพิ่ม/แก้/ลบ ปรับสต็อกใน base_supplies ใน transaction เดียวกัน
class DispatchSupply
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::pdo();
    }

    // ดึงรายการเบิกพร้อมฐานและประเภทเสบียง (JOIN) กรองตามทีม และค้นหา (ประเภท ที่ตั้งฐาน หรือรหัส DS-xxx) เรียงใหม่สุดก่อน
    public function all(string $q = '', int $teamId = 0): array
    {
        $teamTable = Lookup::teamTableSql();
        $teamNameJoin = Lookup::hasColumn(Lookup::teamTableName(), 'team_id')
            && Lookup::hasTable('frontline_team')
            && Lookup::hasColumn('frontline_team', 'team_id')
            && Lookup::hasColumn('frontline_team', 'teamname');
        $incidentJoin = Lookup::hasColumn(Lookup::teamTableName(), 'incident_id')
            && Lookup::hasTable('incident')
            && Lookup::hasColumn('incident', 'incident_id')
            && Lookup::hasColumn('incident', 'address');

        $hasIssued = Lookup::hasColumn('dispatch_supply', 'issued_at');
        $hasDispatched = Lookup::hasColumn('dispatch_supply', 'dispatched_at');

        if ($hasIssued && $hasDispatched) {
            $selectTime = 'COALESCE(ds.issued_at, ds.dispatched_at) AS issued_at, COALESCE(ds.issued_at, ds.dispatched_at) AS dispatched_at';
            $orderByTime = 'COALESCE(ds.issued_at, ds.dispatched_at) DESC, ';
        } elseif ($hasIssued) {
            $selectTime = 'ds.issued_at AS issued_at, ds.issued_at AS dispatched_at';
            $orderByTime = 'ds.issued_at DESC, ';
        } elseif ($hasDispatched) {
            $selectTime = 'ds.dispatched_at AS dispatched_at, ds.dispatched_at AS issued_at';
            $orderByTime = 'ds.dispatched_at DESC, ';
        } else {
            $selectTime = 'NULL AS issued_at, NULL AS dispatched_at';
            $orderByTime = '';
        }

        $selectTeam = $teamNameJoin ? 'ft.teamname AS team_name' : 'NULL AS team_name';
        $selectAddress = $incidentJoin ? 'i.address AS incident_address' : 'NULL AS incident_address';
        $joins = " LEFT JOIN $teamTable dt ON dt.dispatch_team_id = ds.dispatch_team_id";
        if ($teamNameJoin) $joins .= " LEFT JOIN frontline_team ft ON ft.team_id = dt.team_id";
        if ($incidentJoin) $joins .= " LEFT JOIN incident i ON i.incident_id = dt.incident_id";

        $sql = "SELECT ds.dispatch_supply_id, ds.dispatch_team_id, ds.base_supply_id, ds.quantity,
                       $selectTime, bs.base_id, ob.address_description AS base_name, sc.category_name,
                       $selectTeam, $selectAddress
                FROM dispatch_supply ds
                JOIN base_supplies bs ON bs.base_supply_id = ds.base_supply_id
                JOIN " . Lookup::baseTableSql() . " ob ON ob.base_id = bs.base_id
                JOIN supply_category sc ON sc.category_id = bs.category_id
                $joins
                WHERE 1 = 1";
        $params = [];
        if ($teamId > 0) {
            $sql .= " AND ds.dispatch_team_id = :team";
            $params[':team'] = $teamId;
        }
        if ($q !== '') {
            $searchTeam = $teamNameJoin ? ' OR ft.teamname LIKE :q3' : '';
            $searchAddress = $incidentJoin ? ' OR i.address LIKE :q4' : '';
            $sql .= " AND (sc.category_name LIKE :q1 OR ob.address_description LIKE :q2
                         OR ds.dispatch_supply_id = :qid$searchTeam$searchAddress)";
            $params[':q1']  = "%$q%";
            $params[':q2']  = "%$q%";
            $params[':qid'] = code_to_id($q, 'DS');
            if ($teamNameJoin) $params[':q3'] = "%$q%";
            if ($incidentJoin) $params[':q4'] = "%$q%";
        }
        $st = $this->db->prepare($sql . " ORDER BY {$orderByTime}ds.dispatch_supply_id DESC");
        $st->execute($params);
        return $st->fetchAll();
    }

    // ดึง 1 แถวตาม id (ใช้ในฟอร์มแก้ไข)
    public function find(int $id): ?array
    {
        $st = $this->db->prepare("SELECT * FROM dispatch_supply WHERE dispatch_supply_id = ?");
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    // บันทึกการเบิกใหม่: หักเสบียงของฐาน แล้วค่อย INSERT (ถ้าเสบียงไม่พอ deduct() โยน exception ทุกอย่างถูก rollback)
    public function create(int $teamId, int $baseSupplyId, int $qty): void
    {
        $this->transaction(function () use ($teamId, $baseSupplyId, $qty) {
            $this->deduct($baseSupplyId, $qty);
            $hasIssued = Lookup::hasColumn('dispatch_supply', 'issued_at');
            $hasDispatched = Lookup::hasColumn('dispatch_supply', 'dispatched_at');

            if ($hasIssued && $hasDispatched) {
                $this->db->prepare("INSERT INTO dispatch_supply (dispatch_team_id, base_supply_id, quantity, issued_at, dispatched_at) VALUES (?, ?, ?, NOW(), NOW())")
                         ->execute([$teamId, $baseSupplyId, $qty]);
            } elseif ($hasIssued) {
                $this->db->prepare("INSERT INTO dispatch_supply (dispatch_team_id, base_supply_id, quantity, issued_at) VALUES (?, ?, ?, NOW())")
                         ->execute([$teamId, $baseSupplyId, $qty]);
            } elseif ($hasDispatched) {
                $this->db->prepare("INSERT INTO dispatch_supply (dispatch_team_id, base_supply_id, quantity, dispatched_at) VALUES (?, ?, ?, NOW())")
                         ->execute([$teamId, $baseSupplyId, $qty]);
            } else {
                $this->db->prepare("INSERT INTO dispatch_supply (dispatch_team_id, base_supply_id, quantity) VALUES (?, ?, ?)")
                         ->execute([$teamId, $baseSupplyId, $qty]);
            }
        });
    }

    // แก้การเบิก: ล็อกแถวเดิม -> คืนจำนวนเดิมเข้าฐานเดิม -> หักตามค่าใหม่ -> UPDATE (รองรับการเปลี่ยนฐานหรือจำนวน)
    public function update(int $id, int $teamId, int $baseSupplyId, int $qty): void
    {
        $this->transaction(function () use ($id, $teamId, $baseSupplyId, $qty) {
            $old = $this->lockRow($id);
            $this->restore((int)$old['base_supply_id'], (int)$old['quantity']); // คืนของเดิมก่อน
            $this->deduct($baseSupplyId, $qty);                                  // แล้วหักตามค่าใหม่
            $this->db->prepare("UPDATE dispatch_supply SET dispatch_team_id = ?, base_supply_id = ?, quantity = ? WHERE dispatch_supply_id = ?")
                     ->execute([$teamId, $baseSupplyId, $qty, $id]);
        });
    }

    // ลบการเบิก: คืนจำนวนที่เบิกเข้าเสบียงของฐานก่อน แล้วค่อยลบแถว
    public function delete(int $id): void
    {
        $this->transaction(function () use ($id) {
            $old = $this->lockRow($id);
            $this->restore((int)$old['base_supply_id'], (int)$old['quantity']); // ลบการเบิก = คืนเข้าสต็อก
            $this->db->prepare("DELETE FROM dispatch_supply WHERE dispatch_supply_id = ?")->execute([$id]);
        });
    }

    // ---------- helpers ----------
    private function transaction(callable $fn): void
    {
        $this->db->beginTransaction();
        try {
            $fn();
            $this->db->commit();
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    private function lockRow(int $id): array
    {
        $st = $this->db->prepare("SELECT * FROM dispatch_supply WHERE dispatch_supply_id = ? FOR UPDATE");
        $st->execute([$id]);
        $row = $st->fetch();
        if (!$row) {
            throw new DomainException('ไม่พบรายการเบิกนี้ (อาจถูกลบไปแล้ว)');
        }
        return $row;
    }

    private function deduct(int $baseSupplyId, int $qty): void
    {
        $st = $this->db->prepare("SELECT quantity FROM base_supplies WHERE base_supply_id = ? FOR UPDATE");
        $st->execute([$baseSupplyId]);
        $row = $st->fetch();
        if (!$row) {
            throw new DomainException('ไม่พบเสบียงที่เลือก');
        }
        if ((int)$row['quantity'] < $qty) {
            throw new DomainException('เสบียงในฐานไม่พอ: คงเหลือ ' . (int)$row['quantity'] . ' แต่ต้องการ ' . $qty);
        }
        $this->db->prepare("UPDATE base_supplies SET quantity = quantity - ? WHERE base_supply_id = ?")
                 ->execute([$qty, $baseSupplyId]);
    }

    private function restore(int $baseSupplyId, int $qty): void
    {
        $this->db->prepare("UPDATE base_supplies SET quantity = quantity + ? WHERE base_supply_id = ?")
                 ->execute([$qty, $baseSupplyId]);
    }
}
