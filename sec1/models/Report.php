<?php
/**
 * Model สำหรับหน้าสรุป (Dashboard): ดึงตัวเลขรวม ข้อมูลกราฟ และรายการแจ้งเตือน
 * ใช้ JOIN และ GROUP BY รวมข้อมูลจากทั้ง 3 ตาราง ไม่มีการแก้ข้อมูล
 */
// ข้อมูลสรุปสำหรับหน้า dashboard
class Report
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::pdo();
    }

    public function totals(): array
    {
        $teamTable = Lookup::teamTableSql();
        $hasTeamId = Lookup::hasColumn(Lookup::teamTableName(), 'team_id');
        $servedSql = $hasTeamId
            ? "(SELECT COUNT(DISTINCT dt.team_id) FROM dispatch_supply ds LEFT JOIN $teamTable dt ON dt.dispatch_team_id = ds.dispatch_team_id)"
            : "(SELECT COUNT(DISTINCT dispatch_team_id) FROM dispatch_supply)";
        return $this->db->query(
            "SELECT (SELECT COUNT(*) FROM supply_category) AS categories,
                    (SELECT COUNT(*) FROM base_supplies) AS stock_lines,
                    (SELECT COUNT(*) FROM dispatch_supply) AS dispatches,
                    $servedSql AS teams_served"
        )->fetch();
    }

    public function stockByCategory(): array
    {
        return $this->db->query(
            "SELECT sc.category_name, COALESCE(SUM(bs.quantity), 0) AS total
             FROM supply_category sc
             LEFT JOIN base_supplies bs ON bs.category_id = sc.category_id
             GROUP BY sc.category_id, sc.category_name
             ORDER BY sc.category_name"
        )->fetchAll();
    }

    public function dispatchedByCategory(): array
    {
        return $this->db->query(
            "SELECT sc.category_name, COALESCE(SUM(ds.quantity), 0) AS total
             FROM supply_category sc
             LEFT JOIN base_supplies bs ON bs.category_id = sc.category_id
             LEFT JOIN dispatch_supply ds ON ds.base_supply_id = bs.base_supply_id
             GROUP BY sc.category_id, sc.category_name
             ORDER BY sc.category_name"
        )->fetchAll();
    }

    public function lowStock(int $threshold): array
    {
        $st = $this->db->prepare(
            "SELECT bs.base_supply_id, bs.base_id, bs.quantity, sc.category_name, ob.address_description AS base_name
             FROM base_supplies bs
             JOIN " . Lookup::baseTableSql() . " ob ON ob.base_id = bs.base_id
             JOIN supply_category sc ON sc.category_id = bs.category_id
             WHERE bs.quantity <= ?
             ORDER BY bs.quantity, bs.base_id
             LIMIT 8"
        );
        $st->execute([$threshold]);
        return $st->fetchAll();
    }

    public function recentDispatches(): array
    {
        $teamTable = Lookup::teamTableSql();
        $hasTeamName = Lookup::hasColumn(Lookup::teamTableName(), 'team_id')
            && Lookup::hasTable('frontline_team')
            && Lookup::hasColumn('frontline_team', 'team_id')
            && Lookup::hasColumn('frontline_team', 'teamname');
        
        $hasIssued = Lookup::hasColumn('dispatch_supply', 'issued_at');
        $hasDispatched = Lookup::hasColumn('dispatch_supply', 'dispatched_at');

        if ($hasIssued && $hasDispatched) {
            $timeSelect = 'COALESCE(ds.issued_at, ds.dispatched_at) AS issued_at, COALESCE(ds.issued_at, ds.dispatched_at) AS dispatched_at';
            $timeOrder = 'COALESCE(ds.issued_at, ds.dispatched_at) DESC, ';
        } elseif ($hasIssued) {
            $timeSelect = 'ds.issued_at AS issued_at, ds.issued_at AS dispatched_at';
            $timeOrder = 'ds.issued_at DESC, ';
        } elseif ($hasDispatched) {
            $timeSelect = 'ds.dispatched_at AS dispatched_at, ds.dispatched_at AS issued_at';
            $timeOrder = 'ds.dispatched_at DESC, ';
        } else {
            $timeSelect = 'NULL AS issued_at, NULL AS dispatched_at';
            $timeOrder = '';
        }

        $teamSelect = $hasTeamName ? 'ft.teamname AS team_name' : 'NULL AS team_name';
        $teamJoin = $hasTeamName ? ' LEFT JOIN frontline_team ft ON ft.team_id = dt.team_id' : '';

        return $this->db->query(
            "SELECT ds.dispatch_supply_id, ds.dispatch_team_id, ds.quantity, $timeSelect, sc.category_name, $teamSelect
             FROM dispatch_supply ds
             LEFT JOIN $teamTable dt ON dt.dispatch_team_id = ds.dispatch_team_id
             $teamJoin
             JOIN base_supplies bs ON bs.base_supply_id = ds.base_supply_id
             JOIN supply_category sc ON sc.category_id = bs.category_id
             ORDER BY {$timeOrder}ds.dispatch_supply_id DESC
             LIMIT 6"
        )->fetchAll();
    }
}
