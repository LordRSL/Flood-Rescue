<?php
class DispatchVehicleModel
{
    public $dispatch_vehicle_id;
    public $dispatch_team_id;
    public $vehicle_id;

    public function __construct($dispatch_vehicle_id = '', $dispatch_team_id = '', $vehicle_id = '')
    {
        $this->dispatch_vehicle_id = $dispatch_vehicle_id;
        $this->dispatch_team_id = $dispatch_team_id;
        $this->vehicle_id = $vehicle_id;
    }

    // ส่งรถหลายคันไปกับ dispatch_Team เดียว
    // บันทึกลง dispatch_Vehicle คันละ 1 แถว
    // คืนค่าจำนวนคันที่ส่งได้จริง
    public function insertGroup($dispatch_team_id, $vehicle_ids)
    {
        require('connection_connect.php');
        $sent_count = 0;
        $conn->begin_transaction();
        foreach ($vehicle_ids as $vehicle_id) {
            $vehicle_id = intval($vehicle_id);
            $sql = "UPDATE vehicles SET status = 'กำลังใช้งาน'
                    WHERE vehicle_id = '$vehicle_id' AND status = 'พร้อมใช้งาน'";
            $conn->query($sql);
            if ($conn->affected_rows == 1) {
                $sql = "INSERT INTO dispatch_Vehicle (dispatch_team_id, vehicle_id)
                        VALUES ('$dispatch_team_id', '$vehicle_id')";
                $conn->query($sql);
                $sent_count++;
            }
        }
        $conn->commit();
        require('connection_close.php');
        return $sent_count;
    }

    public function getActiveVehicles($keyword = '')
    {
        require('connection_connect.php');
        $sql = "SELECT dv.dispatch_vehicle_id, dv.dispatch_team_id, ft.teamname, i.incident_id, i.address, i.status AS incident_status,
                       v.vehicle_id, v.name, t.type_name
                FROM dispatch_Vehicle dv
                JOIN (SELECT vehicle_id, MAX(dispatch_vehicle_id) AS last_id
                      FROM dispatch_Vehicle
                      GROUP BY vehicle_id) last_dispatch ON dv.dispatch_vehicle_id = last_dispatch.last_id
                JOIN vehicles v ON dv.vehicle_id = v.vehicle_id
                JOIN vehicle_type t ON v.vehicle_type_id = t.vehicle_type_id
                JOIN dispatch_Team dt ON dv.dispatch_team_id = dt.dispatch_team_id
                JOIN frontline_team ft ON dt.team_id = ft.team_id
                JOIN incident i ON dt.incident_id = i.incident_id
                WHERE v.status = 'กำลังใช้งาน'
                  AND (ft.teamname LIKE '%$keyword%' OR v.name LIKE '%$keyword%')
                ORDER BY dv.dispatch_team_id, v.vehicle_id";
        $result = $conn->query($sql);
        $rows = array();
        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }
        require('connection_close.php');
        return $rows;
    }
    // รับรถกลับทั้งทีม
    public function returnTeam($dispatch_team_id)
    {
        require('connection_connect.php');
        $sql = "UPDATE vehicles v
                JOIN (SELECT vehicle_id, MAX(dispatch_vehicle_id) AS last_id
                      FROM dispatch_Vehicle
                      GROUP BY vehicle_id) last_dispatch ON v.vehicle_id = last_dispatch.vehicle_id
                JOIN dispatch_Vehicle dv ON dv.dispatch_vehicle_id = last_dispatch.last_id
                SET v.status = 'พร้อมใช้งาน'
                WHERE dv.dispatch_team_id = '$dispatch_team_id'
                  AND v.status = 'กำลังใช้งาน'";
        $conn->query($sql);
        $returned_count = $conn->affected_rows;
        require('connection_close.php');
        return $returned_count;
    }

    // ดึงรายการส่ง 1 แถว
    public function getById($dispatch_vehicle_id)
    {
        require('connection_connect.php');
        $sql = "SELECT dv.dispatch_vehicle_id, dv.dispatch_team_id, dv.vehicle_id,
                       v.name, v.status, t.type_name, ft.teamname, i.incident_id
                FROM dispatch_Vehicle dv
                JOIN vehicles v ON dv.vehicle_id = v.vehicle_id
                JOIN vehicle_type t ON v.vehicle_type_id = t.vehicle_type_id
                JOIN dispatch_Team dt ON dv.dispatch_team_id = dt.dispatch_team_id
                JOIN frontline_team ft ON dt.team_id = ft.team_id
                JOIN incident i ON dt.incident_id = i.incident_id
                WHERE dv.dispatch_vehicle_id = '$dispatch_vehicle_id'";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();
        require('connection_close.php');
        return $row;
    }

    // ย้ายรถไปทีมอื่น
    public function update()
    {
        require('connection_connect.php');
        $sql = "UPDATE dispatch_Vehicle
                SET dispatch_team_id = '$this->dispatch_team_id'
                WHERE dispatch_vehicle_id = '$this->dispatch_vehicle_id'";
        $conn->query($sql);
        require('connection_close.php');
    }

    // ยกเลิกการส่ง: ลบรายการ แล้วรถกลับเป็นพร้อมใช้งาน
    public function delete()
    {
        require('connection_connect.php');
        $conn->begin_transaction();
        $sql = "UPDATE vehicles v
                JOIN dispatch_Vehicle dv ON dv.vehicle_id = v.vehicle_id
                SET v.status = 'พร้อมใช้งาน'
                WHERE dv.dispatch_vehicle_id = '$this->dispatch_vehicle_id'
                  AND v.status = 'กำลังใช้งาน'";
        $conn->query($sql);
        $sql = "DELETE FROM dispatch_Vehicle WHERE dispatch_vehicle_id = '$this->dispatch_vehicle_id'";
        $conn->query($sql);
        $conn->commit();
        require('connection_close.php');
    }
}
?>
