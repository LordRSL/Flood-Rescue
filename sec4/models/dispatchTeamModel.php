<?php
// ทีมที่ถูกส่งไปปฏิบัติงาน (ใช้แสดงใน dropdown ของรายงาน)
class DispatchTeam
{
    public $id, $name;

    public function __construct($id, $name)
    {
        $this->id = $id;
        $this->name = $name;
    }

    public static function getAll()
    {
        $list = array();
        require("connection_connect.php");
        $sql = "select d.dispatch_team_id,
                       concat('ทีม #', d.dispatch_team_id, ' ', coalesce(t.teamname, ''),
                              ' (เหตุการณ์ #', d.incident_id, ')') as label
                from dispatch_Team d
                join frontline_team t on t.team_id = d.team_id
                order by d.dispatch_team_id";
        $result = $conn->query($sql);
        while ($row = $result->fetch_assoc()) {
            $list[] = new DispatchTeam($row['dispatch_team_id'], $row['label']);
        }
        require("connection_close.php");
        return $list;
    }
}
