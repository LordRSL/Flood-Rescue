<?php
class DashboardModel
{
    public function __construct()
    {
    }

    // นับจำนวนแถวของตาราง
    public function countRows($table)
    {
        require('connection_connect.php');
        $sql = "SELECT COUNT(*) AS total FROM $table";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();
        require('connection_close.php');
        return $row['total'];
    }

    // จำนวนรถแต่ละสถานะ
    public function countByStatus()
    {
        require('connection_connect.php');
        $sql = "SELECT status, COUNT(*) AS vehicle_count
                FROM vehicles
                GROUP BY status
                ORDER BY vehicle_count DESC";
        $result = $conn->query($sql);
        $statuses = array();
        while ($row = $result->fetch_assoc()) {
            $statuses[] = $row;
        }
        require('connection_close.php');
        return $statuses;
    }

    // รถแต่ละประเภท พร้อมชื่อรถและจำนวน
    public function getVehiclesByType()
    {
        require('connection_connect.php');
        $sql = "SELECT t.vehicle_type_id, t.type_name,
                       GROUP_CONCAT(v.name ORDER BY v.vehicle_id SEPARATOR '|') AS vehicle_names,
                       COUNT(v.vehicle_id) AS vehicle_count,
                       SUM(v.status = 'พร้อมใช้งาน') AS ready_count
                FROM vehicle_type t
                LEFT JOIN vehicles v ON v.vehicle_type_id = t.vehicle_type_id
                GROUP BY t.vehicle_type_id, t.type_name
                ORDER BY t.vehicle_type_id";
        $result = $conn->query($sql);
        $types = array();
        while ($row = $result->fetch_assoc()) {
            $types[] = $row;
        }
        require('connection_close.php');
        return $types;
    }

    // การส่งรถล่าสุด
    public function getRecentDispatches($limit = 5)
    {
        require('connection_connect.php');
        $sql = "SELECT dv.dispatch_vehicle_id, dv.dispatch_team_id, ft.teamname, v.name
                FROM dispatch_Vehicle dv
                JOIN vehicles v ON dv.vehicle_id = v.vehicle_id
                JOIN dispatch_Team dt ON dv.dispatch_team_id = dt.dispatch_team_id
                JOIN frontline_team ft ON dt.team_id = ft.team_id
                ORDER BY dv.dispatch_vehicle_id DESC
                LIMIT $limit";
        $result = $conn->query($sql);
        $dispatches = array();
        while ($row = $result->fetch_assoc()) {
            $dispatches[] = $row;
        }
        require('connection_close.php');
        return $dispatches;
    }
}
?>
