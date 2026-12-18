<?php
// ข้อมูลสรุปสำหรับหน้าแรก (dashboard) — อ่านอย่างเดียว คืนค่าเป็น array
class Dashboard
{
    public static function totals()
    {
        require("connection_connect.php");
        $t = array();
        $t['incident'] = (int) $conn->query("select count(*) from incident")->fetch_row()[0];
        $t['open']     = (int) $conn->query("select count(*) from (select " . Incident::STATUS_SQL . " as st from incident i) x where st <> 'เสร็จสิ้น'")->fetch_row()[0];
        $t['report']   = (int) $conn->query("select count(*) from report")->fetch_row()[0];
        $t['dispatch'] = (int) $conn->query("select count(*) from dispatch_Team")->fetch_row()[0];
        require("connection_close.php");
        return $t;
    }

    // จำนวนเหตุการณ์แยกตามสถานะ => ['รอดำเนินการ' => 2, ...]
    public static function statusCounts()
    {
        $map = array();
        foreach (Incident::STATUSES as $s) {
            $map[$s] = 0;
        }
        require("connection_connect.php");
        $result = $conn->query("select st, count(*) as n from (select " . Incident::STATUS_SQL . " as st from incident i) x group by st");
        while ($row = $result->fetch_assoc()) {
            $map[$row['st']] = (int) $row['n'];
        }
        require("connection_close.php");
        return $map;
    }

    // จำนวนรายงานของแต่ละประเภทความต้องการ
    public static function requirementUsage()
    {
        $list = array();
        require("connection_connect.php");
        $result = $conn->query("select q.type, count(r.report_id) as n
                                from requirement q
                                left join report r on r.requirement_id = q.requirement_id
                                group by q.requirement_id, q.type
                                order by n desc, q.requirement_id");
        while ($row = $result->fetch_assoc()) {
            $list[] = $row;
        }
        require("connection_close.php");
        return $list;
    }

    // เหตุการณ์ที่ยังไม่เสร็จสิ้น (ล่าสุดก่อน)
    public static function openIncidents($limit = 5)
    {
        $limit = max(1, (int) $limit);
        $list = array();
        require("connection_connect.php");
        $result = $conn->query("select * from (select i.incident_id, " . Incident::STATUS_SQL . " as status, i.address, i.water_lv
                                from incident i) x
                                where status <> 'เสร็จสิ้น' order by incident_id desc limit " . $limit);
        while ($row = $result->fetch_assoc()) {
            $list[] = $row;
        }
        require("connection_close.php");
        return $list;
    }

    public static function recentReports($limit = 5)
    {
        $limit = max(1, (int) $limit);
        $list = array();
        require("connection_connect.php");
        $result = $conn->query("select r.report_id, r.report_detail, t.teamname
                                from report r
                                join dispatch_Team d  on d.dispatch_team_id = r.dispatch_team_id
                                join frontline_team t on t.team_id = d.team_id
                                order by r.report_id desc limit " . $limit);
        while ($row = $result->fetch_assoc()) {
            $list[] = $row;
        }
        require("connection_close.php");
        return $list;
    }
}
