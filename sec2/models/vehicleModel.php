<?php
class VehicleModel
{
    public $vehicle_id;
    public $name;
    public $status;
    public $vehicle_type_id;
    public $base_id;

    public function __construct($vehicle_id = '', $name = '', $status = '', $vehicle_type_id = '', $base_id = '')
    {
        $this->vehicle_id = $vehicle_id;
        $this->name = $name;
        $this->status = $status;
        $this->vehicle_type_id = $vehicle_type_id;
        $this->base_id = $base_id;
    }

    // สถานะที่ใช้ในระบบ
    public static function getStatusList()
    {
        return array('พร้อมใช้งาน', 'กำลังใช้งาน', 'อยู่ระหว่างซ่อมบำรุง');
    }
    public function getAll($keyword = '', $vehicle_type_id = '', $status = '')
    {
        require('connection_connect.php');
        $sql = "SELECT v.vehicle_id, v.name, v.status, t.type_name, b.address_description
                FROM vehicles v
                JOIN vehicle_type t ON v.vehicle_type_id = t.vehicle_type_id
                LEFT JOIN operating_base b ON v.base_id = b.base_id
                WHERE v.name LIKE '%$keyword%'";
        if ($vehicle_type_id != '') {
            $sql .= " AND v.vehicle_type_id = '$vehicle_type_id'";
        }
        if ($status != '') {
            $sql .= " AND v.status = '$status'";
        }
        $sql .= " ORDER BY v.vehicle_id";
        $result = $conn->query($sql);
        $vehicles = array();
        while ($row = $result->fetch_assoc()) {
            $vehicles[] = $row;
        }
        require('connection_close.php');
        return $vehicles;
    }
    public function getReady($keyword = '', $vehicle_type_id = '')
    {
        return $this->getAll($keyword, $vehicle_type_id, 'พร้อมใช้งาน');
    }
    public function getByIds($vehicle_ids)
    {
        if (count($vehicle_ids) == 0) {
            return array();
        }
        require('connection_connect.php');
        $id_list = implode(',', array_map('intval', $vehicle_ids));
        $sql = "SELECT v.vehicle_id, v.name, v.status, t.type_name
                FROM vehicles v
                JOIN vehicle_type t ON v.vehicle_type_id = t.vehicle_type_id
                WHERE v.vehicle_id IN ($id_list)
                ORDER BY v.vehicle_id";
        $result = $conn->query($sql);
        $vehicles = array();
        while ($row = $result->fetch_assoc()) {
            $vehicles[] = $row;
        }
        require('connection_close.php');
        return $vehicles;
    }
    public function getById($vehicle_id)
    {
        require('connection_connect.php');
        $sql = "SELECT v.*, t.type_name, b.address_description
                FROM vehicles v
                JOIN vehicle_type t ON v.vehicle_type_id = t.vehicle_type_id
                LEFT JOIN operating_base b ON v.base_id = b.base_id
                WHERE v.vehicle_id = '$vehicle_id'";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();
        require('connection_close.php');
        return $row;
    }
    public function getDispatchHistory($vehicle_id)
    {
        require('connection_connect.php');
        $sql = "SELECT dv.dispatch_team_id, ft.teamname, i.incident_id, i.address, i.status AS incident_status
                FROM dispatch_Vehicle dv
                JOIN dispatch_Team dt ON dv.dispatch_team_id = dt.dispatch_team_id
                JOIN frontline_team ft ON dt.team_id = ft.team_id
                JOIN incident i ON dt.incident_id = i.incident_id
                WHERE dv.vehicle_id = '$vehicle_id'
                ORDER BY dv.dispatch_vehicle_id DESC";
        $result = $conn->query($sql);
        $history = array();
        while ($row = $result->fetch_assoc()) {
            $history[] = $row;
        }
        require('connection_close.php');
        return $history;
    }

    public function insert()
    {
        require('connection_connect.php');
        $base_id = $this->base_id == '' ? "NULL" : "'$this->base_id'";
        $sql = "INSERT INTO vehicles (name, status, vehicle_type_id, base_id)
                VALUES ('$this->name', '$this->status', '$this->vehicle_type_id', $base_id)";
        $conn->query($sql);
        require('connection_close.php');
    }

    public function update()
    {
        require('connection_connect.php');
        $base_id = $this->base_id == '' ? "NULL" : "'$this->base_id'";
        $sql = "UPDATE vehicles
                SET name = '$this->name',
                    status = '$this->status',
                    vehicle_type_id = '$this->vehicle_type_id',
                    base_id = $base_id
                WHERE vehicle_id = '$this->vehicle_id'";
        $conn->query($sql);
        require('connection_close.php');
    }

    public function updateStatus($vehicle_id, $status)
    {
        require('connection_connect.php');
        $sql = "UPDATE vehicles SET status = '$status' WHERE vehicle_id = '$vehicle_id'";
        $conn->query($sql);
        require('connection_close.php');
    }
    public function delete()
    {
        require('connection_connect.php');
        $sql = "DELETE FROM vehicles WHERE vehicle_id = '$this->vehicle_id'";
        try {
            $conn->query($sql);
            $success = true;
        } catch (mysqli_sql_exception $e) {
            $success = false;
        }
        require('connection_close.php');
        return $success;
    }
}
?>
