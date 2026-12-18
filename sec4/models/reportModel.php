<?php
class Report
{
    public $id, $detail, $staffID, $staffName, $teamID, $teamName;
    public $incidentID, $reqID, $reqType, $reqDesc;

    public function __construct($id, $detail, $staffID, $staffName, $teamID, $teamName,
                                $incidentID, $reqID, $reqType, $reqDesc)
    {
        $this->id = $id;
        $this->detail = $detail;
        $this->staffID = $staffID;
        $this->staffName = $staffName;
        $this->teamID = $teamID;
        $this->teamName = $teamName;
        $this->incidentID = $incidentID;
        $this->reqID = $reqID;
        $this->reqType = $reqType;
        $this->reqDesc = $reqDesc;
    }

    const SELECT = "select r.report_id, r.report_detail, r.base_staff_id, s.name as staff_name,
                    r.dispatch_team_id, t.teamname, d.incident_id,
                    r.requirement_id, q.type as req_type, q.description as req_desc
                    from report r
                    join base_Staff s     on s.base_staff_id = r.base_staff_id
                    join dispatch_Team d  on d.dispatch_team_id = r.dispatch_team_id
                    join frontline_team t on t.team_id = d.team_id
                    join requirement q    on q.requirement_id = r.requirement_id";

    private static function fromRow($r)
    {
        return new Report($r['report_id'], $r['report_detail'], $r['base_staff_id'], $r['staff_name'],
                          $r['dispatch_team_id'], $r['teamname'], $r['incident_id'],
                          $r['requirement_id'], $r['req_type'], $r['req_desc']);
    }

    public static function get($id)
    {
        require("connection_connect.php");
        $stmt = $conn->prepare(self::SELECT . " where r.report_id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        require("connection_close.php");
        return $row ? self::fromRow($row) : null;
    }

    public static function getAll()
    {
        $list = array();
        require("connection_connect.php");
        $result = $conn->query(self::SELECT . " order by r.report_id");
        while ($row = $result->fetch_assoc()) {
            $list[] = self::fromRow($row);
        }
        require("connection_close.php");
        return $list;
    }

    // ค้นจากรายละเอียด ผู้รายงาน ชื่อทีม ประเภท/รายละเอียดความต้องการ
    public static function search($key)
    {
        $list = array();
        $like = like_key($key);
        require("connection_connect.php");
        $stmt = $conn->prepare(self::SELECT . " where (r.report_detail like ? or s.name like ? or t.teamname like ?
                               or q.type like ? or q.description like ?) order by r.report_id");
        $stmt->bind_param("sssss", $like, $like, $like, $like, $like);
        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $list[] = self::fromRow($row);
        }
        require("connection_close.php");
        return $list;
    }

    public static function add($detail, $staffID, $teamID, $reqID)
    {
        require("connection_connect.php");
        $stmt = $conn->prepare("insert into report (report_detail, base_staff_id, dispatch_team_id, requirement_id)
                                values (?, ?, ?, ?)");
        $stmt->bind_param("siii", $detail, $staffID, $teamID, $reqID);
        $ok = $stmt->execute();
        require("connection_close.php");
        return $ok;
    }

    public static function update($id, $detail, $staffID, $teamID, $reqID)
    {
        require("connection_connect.php");
        $stmt = $conn->prepare("update report set report_detail = ?, base_staff_id = ?,
                                dispatch_team_id = ?, requirement_id = ? where report_id = ?");
        $stmt->bind_param("siiii", $detail, $staffID, $teamID, $reqID, $id);
        $ok = $stmt->execute();
        require("connection_close.php");
        return $ok;
    }

    public static function delete($id)
    {
        require("connection_connect.php");
        $stmt = $conn->prepare("delete from report where report_id = ?");
        $stmt->bind_param("i", $id);
        $ok = $stmt->execute();
        require("connection_close.php");
        return $ok;
    }
}
