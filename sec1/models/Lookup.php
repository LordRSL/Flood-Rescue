<?php
/**
 * Model ช่วยดึงข้อมูลสำหรับ drop-down และตรวจโครงสร้างตารางที่ใช้ร่วมกับ SEC3/SEC5
 *
 * รองรับทั้งชื่อ operation_base / operating_base และ dispatch_team / dispatch_Team
 * เพราะชื่อที่ใช้ใน source ของแต่ละส่วนอาจต่างกัน และ MySQL บน Linux อาจแยกตัวพิมพ์เล็ก-ใหญ่
 * ตารางของเพื่อนเป็นข้อมูลอ้างอิงเท่านั้น: SEC1 อ่านข้อมูล ไม่แก้ไขข้อมูลหลักของ SEC3/SEC5
 */
class Lookup
{
    // ป้ายชื่อฐาน ใช้คอลัมน์ตาม SEC3/SEC5: base_id และ address_description
    const BASE_LABEL = "CONCAT('OB-', LPAD(ob.base_id, 2, '0'), IFNULL(CONCAT(' - ', ob.address_description), ''))";

    /** คืนชื่อตารางที่มีอยู่จริง โดยตรวจชื่อแบบ exact ก่อน แล้วจึงลองแบบไม่แยกตัวพิมพ์ */
    private static function resolveTable(array $candidates): string
    {
        static $cache = [];
        $key = implode('|', $candidates);
        if (isset($cache[$key])) return $cache[$key];

        $db = Database::pdo();
        $exact = $db->prepare(
            "SELECT TABLE_NAME FROM information_schema.TABLES
             WHERE TABLE_SCHEMA = DATABASE() AND BINARY TABLE_NAME = BINARY ? LIMIT 1"
        );
        foreach ($candidates as $candidate) {
            $exact->execute([$candidate]);
            $found = $exact->fetchColumn();
            if ($found !== false) return $cache[$key] = (string)$found;
        }

        $folded = $db->prepare(
            "SELECT TABLE_NAME FROM information_schema.TABLES
             WHERE TABLE_SCHEMA = DATABASE() AND LOWER(TABLE_NAME) = LOWER(?) LIMIT 1"
        );
        foreach ($candidates as $candidate) {
            $folded->execute([$candidate]);
            $found = $folded->fetchColumn();
            if ($found !== false) return $cache[$key] = (string)$found;
        }

        throw new RuntimeException('ไม่พบตารางที่ต้องเชื่อมต่อ: ' . implode(' หรือ ', $candidates) . ' ในฐานข้อมูลปัจจุบัน');
    }

    /** ครอบชื่อ identifier ที่ได้จาก information_schema เพื่อใช้ใน SQL อย่างปลอดภัย */
    public static function quoteIdentifier(string $name): string
    {
        return '`' . str_replace('`', '``', $name) . '`';
    }

    public static function baseTableName(): string
    {
        return self::resolveTable(['operation_base', 'operating_base']);
    }

    public static function teamTableName(): string
    {
        return self::resolveTable(['dispatch_team', 'dispatch_Team']);
    }

    public static function baseTableSql(): string
    {
        return self::quoteIdentifier(self::baseTableName());
    }

    public static function teamTableSql(): string
    {
        return self::quoteIdentifier(self::teamTableName());
    }

    public static function hasTable(string $table): bool
    {
        $st = Database::pdo()->prepare(
            "SELECT COUNT(*) FROM information_schema.TABLES
             WHERE TABLE_SCHEMA = DATABASE() AND LOWER(TABLE_NAME) = LOWER(?)"
        );
        $st->execute([$table]);
        return (int)$st->fetchColumn() > 0;
    }

    // ตรวจว่าตารางมีคอลัมน์นี้หรือไม่ (จำผลไว้ ลด query ซ้ำ)
    public static function hasColumn(string $table, string $column): bool
    {
        static $cache = [];
        $key = strtolower($table . '.' . $column);
        if (!array_key_exists($key, $cache)) {
            $st = Database::pdo()->prepare(
                "SELECT COUNT(*) FROM information_schema.COLUMNS
                 WHERE TABLE_SCHEMA = DATABASE() AND LOWER(TABLE_NAME) = LOWER(?)
                   AND LOWER(COLUMN_NAME) = LOWER(?)"
            );
            $st->execute([$table, $column]);
            $cache[$key] = (int)$st->fetchColumn() > 0;
        }
        return $cache[$key];
    }

    // รายชื่อฐานปฏิบัติการจากตารางของ SEC3 (อ่านอย่างเดียว)
    public static function bases(): array
    {
        return Database::pdo()->query(
            "SELECT ob.base_id, " . self::BASE_LABEL . " AS label
             FROM " . self::baseTableSql() . " ob ORDER BY ob.base_id"
        )->fetchAll();
    }

    // รายการประเภทเสบียงของ SEC1
    public static function categories(): array
    {
        return Database::pdo()->query(
            "SELECT category_id, category_name FROM supply_category ORDER BY category_name"
        )->fetchAll();
    }

    /**
     * รายการใบสั่งการจาก dispatch_team ของ SEC5 (ไม่ใช่ตารางรายชื่อทีมโดยตรง)
     * ถ้ามี frontline_team และ incident จะ JOIN เพื่อให้เห็นชื่อทีม/สถานที่เกิดเหตุใน dropdown
     */
    public static function teams(): array
    {
        $tableName = self::teamTableName();
        $teamSql = self::teamTableSql();
        $hasTeamId = self::hasColumn($tableName, 'team_id');
        $hasIncidentId = self::hasColumn($tableName, 'incident_id');
        $joinFrontline = $hasTeamId && self::hasTable('frontline_team')
            && self::hasColumn('frontline_team', 'team_id') && self::hasColumn('frontline_team', 'teamname');
        $joinIncident = $hasIncidentId && self::hasTable('incident')
            && self::hasColumn('incident', 'incident_id') && self::hasColumn('incident', 'address');

        $label = "CONCAT('DT-', LPAD(dt.dispatch_team_id, 3, '0'))";
        $joins = '';
        if ($joinFrontline) {
            $label = "CONCAT($label, ' - ', COALESCE(ft.teamname, CONCAT('ทีม #', dt.team_id)))";
            $joins .= " LEFT JOIN frontline_team ft ON ft.team_id = dt.team_id";
        } elseif ($hasTeamId) {
            $label = "CONCAT($label, ' - ทีม #', dt.team_id)";
        }
        if ($joinIncident) {
            $label = "CONCAT($label, ' / ', COALESCE(NULLIF(i.address, ''), CONCAT('เหตุ #', dt.incident_id)))";
            $joins .= " LEFT JOIN incident i ON i.incident_id = dt.incident_id";
        } elseif ($hasIncidentId) {
            $label = "CONCAT($label, ' / เหตุ #', dt.incident_id)";
        }

        return Database::pdo()->query(
            "SELECT dt.dispatch_team_id, $label AS label
             FROM $teamSql dt $joins
             ORDER BY dt.dispatch_team_id DESC"
        )->fetchAll();
    }

    // รายการสต็อกทุกฐานสำหรับ dropdown ตอนเบิก
    public static function stockItems(): array
    {
        return Database::pdo()->query(
            "SELECT bs.base_supply_id, bs.quantity,
                    CONCAT(" . self::BASE_LABEL . ", ' / ', sc.category_name) AS label
             FROM base_supplies bs
             JOIN " . self::baseTableSql() . " ob ON ob.base_id = bs.base_id
             JOIN supply_category sc ON sc.category_id = bs.category_id
             ORDER BY bs.base_id, sc.category_name"
        )->fetchAll();
    }

    // รหัสถัดไปที่จะได้ (ใช้แสดงในฟอร์มเพิ่ม)
    public static function nextId(string $table, string $pk): int
    {
        // table/pk เป็นชื่อภายในโปรแกรม ไม่ได้รับมาจาก input ของผู้ใช้
        return (int)Database::pdo()->query("SELECT COALESCE(MAX($pk), 0) + 1 FROM $table")->fetchColumn();
    }
}
