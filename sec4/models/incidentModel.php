<?php
class Incident
{
    const STATUSES = ['รอดำเนินการ', 'กำลังดำเนินการ', 'เสร็จสิ้น'];

    public $id, $status, $address, $waterLv, $staffID, $staffName;
    public $callerID, $callerName, $phone, $callerReq;

    public function __construct($id, $status, $address, $waterLv, $staffID, $staffName,
                                $callerID, $callerName, $phone, $callerReq)
    {
        $this->id = $id;
        $this->status = $status;
        $this->address = $address;
        $this->waterLv = $waterLv;
        $this->staffID = $staffID;
        $this->staffName = $staffName;
        $this->callerID = $callerID;
        $this->callerName = $callerName;
        $this->phone = $phone;
        $this->callerReq = $callerReq;
    }

    // นิพจน์ SQL คำนวณสถานะเหตุการณ์จากทีมใน dispatch_Team (ใช้ร่วมกันทั้งหน้ารายการและแดชบอร์ด
    // เพื่อให้ตัวเลขตรงกันเสมอ) — ต้องใช้ alias ตาราง incident ว่า i
    const STATUS_SQL = "(case
                        when exists (
                            select 1 from dispatch_Team d
                            where d.incident_id = i.incident_id
                              and d.status in ('ส่งออกแล้ว', 'กำลังปฏิบัติงาน')
                        ) then 'กำลังดำเนินการ'
                        when exists (
                            select 1 from dispatch_Team d
                            where d.incident_id = i.incident_id
                        ) and not exists (
                            select 1 from dispatch_Team d
                            where d.incident_id = i.incident_id
                              and d.status != 'เสร็จสิ้นภารกิจ'
                        ) then 'เสร็จสิ้น'
                        else 'รอดำเนินการ'
                    end)";

    // คำนวณสถานะของเหตุการณ์ตามทีมปฏิบัติงานใน dispatch_Team แบบ Real-time
    const SELECT = "select i.incident_id,
                    " . self::STATUS_SQL . " as status,
                    i.address, i.water_lv, i.base_staff_id, s.name as staff_name,
                    i.caller_id, c.name as caller_name, c.phone_number, c.requirement as caller_requirement
                    from incident i
                    left join callers c    on c.caller_id = i.caller_id
                    join base_Staff s on s.base_staff_id = i.base_staff_id";

    private static function fromRow($r)
    {
        return new Incident($r['incident_id'], $r['status'], $r['address'], $r['water_lv'],
                            $r['base_staff_id'], $r['staff_name'], $r['caller_id'], $r['caller_name'],
                            $r['phone_number'], $r['caller_requirement']);
    }

    public static function get($id)
    {
        require("connection_connect.php");
        $stmt = $conn->prepare(self::SELECT . " where i.incident_id = ?");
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
        $result = $conn->query(self::SELECT . " order by i.incident_id");
        while ($row = $result->fetch_assoc()) {
            $list[] = self::fromRow($row);
        }
        require("connection_close.php");
        return $list;
    }

    // ค้นจากที่อยู่ ระดับน้ำ สถานะ ผู้แจ้งเหตุ ผู้รับเรื่อง (ครอบด้วย Subquery เพื่อค้นจากสถานะที่คำนวณใหม่ได้)
    public static function search($key)
    {
        $list = array();
        $like = like_key($key);
        require("connection_connect.php");
        
        $sql = "select * from (" . self::SELECT . ") as inc
                where (inc.address like ? or inc.water_lv like ? or inc.status like ?
                       or inc.caller_name like ? or inc.staff_name like ?)
                order by inc.incident_id";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssss", $like, $like, $like, $like, $like);
        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $list[] = self::fromRow($row);
        }
        require("connection_close.php");
        return $list;
    }

    // ทีมที่ถูกส่งไปปฏิบัติงานในเหตุการณ์นี้
    public static function teams($id)
    {
        $list = array();
        require("connection_connect.php");
        $stmt = $conn->prepare("select d.dispatch_team_id, t.teamname, s.name as staff_name, d.status
                                from dispatch_Team d
                                join frontline_team t on t.team_id = d.team_id
                                join base_Staff s on s.base_staff_id = d.base_staff_id
                                where d.incident_id = ? order by d.dispatch_team_id");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $list[] = $row;
        }
        require("connection_close.php");
        return $list;
    }

    // รายงานของทีมที่ปฏิบัติงานในเหตุการณ์นี้
    public static function reports($id)
    {
        $list = array();
        require("connection_connect.php");
        $stmt = $conn->prepare("select r.report_id, r.report_detail
                                from report r
                                join dispatch_Team d on d.dispatch_team_id = r.dispatch_team_id
                                where d.incident_id = ? order by r.report_id");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $list[] = $row;
        }
        require("connection_close.php");
        return $list;
    }

    public static function add($status, $address, $waterLv, $staffID, $callerID)
    {
        require("connection_connect.php");
        $stmt = $conn->prepare("insert into incident (status, address, water_lv, base_staff_id, caller_id)
                                values (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssii", $status, $address, $waterLv, $staffID, $callerID);
        $ok = $stmt->execute();
        require("connection_close.php");
        return $ok;
    }

    public static function update($id, $status, $address, $waterLv, $staffID, $callerID)
    {
        require("connection_connect.php");
        $stmt = $conn->prepare("update incident set status = ?, address = ?, water_lv = ?,
                                base_staff_id = ?, caller_id = ? where incident_id = ?");
        $stmt->bind_param("sssiii", $status, $address, $waterLv, $staffID, $callerID, $id);
        $ok = $stmt->execute();
        require("connection_close.php");
        return $ok;
    }

    // เมธอดสำหรับเช็กเฉพาะทีมที่ยังปฏิบัติงานไม่เสร็จ ('ส่งออกแล้ว' หรือ 'กำลังปฏิบัติงาน')
    public static function activeTeams($id)
    {
        $list = array();
        require("connection_connect.php");
        $stmt = $conn->prepare("select d.dispatch_team_id, t.teamname, s.name as staff_name, d.status
                                from dispatch_Team d
                                join frontline_team t on t.team_id = d.team_id
                                join base_Staff s on s.base_staff_id = d.base_staff_id
                                where d.incident_id = ? and d.status != 'เสร็จสิ้นภารกิจ'
                                order by d.dispatch_team_id");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $list[] = $row;
        }
        require("connection_close.php");
        return $list;
    }

    // ลบเหตุการณ์ (อนุญาตให้ลบได้หากทีมทั้งหมดที่มีอยู่ทำงาน 'เสร็จสิ้นภารกิจ' แล้ว)
    public static function delete($id)
    {
        if (count(self::activeTeams($id)) > 0) {
            return false;
        }

        require("connection_connect.php");

        // ลบข้อมูลในตารางลูกที่เกี่ยวข้องกับ dispatch_Team ของเหตุการณ์นี้
        $stmtGet = $conn->prepare("select dispatch_team_id from dispatch_Team where incident_id = ?");
        $stmtGet->bind_param("i", $id);
        $stmtGet->execute();
        $res = $stmtGet->get_result();
        while ($r = $res->fetch_assoc()) {
            $dt_id = (int)$r['dispatch_team_id'];
            $conn->query("delete from dispatch_supply where dispatch_team_id = $dt_id");
            $conn->query("delete from dispatch_Vehicle where dispatch_team_id = $dt_id");
            $conn->query("delete from report where dispatch_team_id = $dt_id");
        }

        // ลบรายการใน dispatch_Team
        $stmtDt = $conn->prepare("delete from dispatch_Team where incident_id = ?");
        $stmtDt->bind_param("i", $id);
        $stmtDt->execute();

        // ลบรายการ incident
        $stmt = $conn->prepare("delete from incident where incident_id = ?");
        $stmt->bind_param("i", $id);
        $ok = $stmt->execute();

        require("connection_close.php");
        return $ok;
    }
}