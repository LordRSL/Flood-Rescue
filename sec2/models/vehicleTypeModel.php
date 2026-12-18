<?php
class VehicleTypeModel
{
    public $vehicle_type_id;
    public $type_name;

    public function __construct($vehicle_type_id = '', $type_name = '')
    {
        $this->vehicle_type_id = $vehicle_type_id;
        $this->type_name = $type_name;
    }

    public function getAll($keyword = '')
    {
        require('connection_connect.php');
        $sql = "SELECT t.vehicle_type_id, t.type_name, COUNT(v.vehicle_id) AS vehicle_count
                FROM vehicle_type t
                LEFT JOIN vehicles v ON v.vehicle_type_id = t.vehicle_type_id
                WHERE t.type_name LIKE '%$keyword%'
                GROUP BY t.vehicle_type_id, t.type_name
                ORDER BY t.vehicle_type_id";
        $result = $conn->query($sql);
        $vehicle_types = array();
        while ($row = $result->fetch_assoc()) {
            $vehicle_types[] = $row;
        }
        require('connection_close.php');
        return $vehicle_types;
    }

    public function getById($vehicle_type_id)
    {
        require('connection_connect.php');
        $sql = "SELECT * FROM vehicle_type WHERE vehicle_type_id = '$vehicle_type_id'";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();
        require('connection_close.php');
        return $row;
    }

    public function insert()
    {
        require('connection_connect.php');
        $sql = "INSERT INTO vehicle_type (type_name) VALUES ('$this->type_name')";
        $conn->query($sql);
        require('connection_close.php');
    }

    public function update()
    {
        require('connection_connect.php');
        $sql = "UPDATE vehicle_type
                SET type_name = '$this->type_name'
                WHERE vehicle_type_id = '$this->vehicle_type_id'";
        $conn->query($sql);
        require('connection_close.php');
    }

    public function delete()
    {
        require('connection_connect.php');
        $sql = "DELETE FROM vehicle_type WHERE vehicle_type_id = '$this->vehicle_type_id'";
        try {
            $conn->query($sql);
            $success = true;
        } catch (mysqli_sql_exception $e) {
            $success = false;
        }
        require('connection_close.php');
        return $success;
    }

    // เรียง id ใหม่ให้ต่อกัน 1, 2, 3, ... และรีเซ็ตตัวนับ
    public function resetId()
    {
        require('connection_connect.php');
        $conn->begin_transaction();
        $conn->query("SET FOREIGN_KEY_CHECKS = 0");

        $result = $conn->query("SELECT vehicle_type_id FROM vehicle_type ORDER BY vehicle_type_id");
        $new_id = 1;
        while ($row = $result->fetch_assoc()) {
            $old_id = $row['vehicle_type_id'];
            if ($old_id != $new_id) {
                $conn->query("UPDATE vehicle_type SET vehicle_type_id = '$new_id' WHERE vehicle_type_id = '$old_id'");
                $conn->query("UPDATE vehicles SET vehicle_type_id = '$new_id' WHERE vehicle_type_id = '$old_id'");
            }
            $new_id++;
        }

        $conn->query("SET FOREIGN_KEY_CHECKS = 1");
        $conn->commit();
        $conn->query("ALTER TABLE vehicle_type AUTO_INCREMENT = 1");
        require('connection_close.php');
    }
}
?>
