<?php
//อันนี้ใช้เพื่อ referenced เอา incident ที่เป็น constrant ของ callers
    class Incident {
        public $id;
        public $status;
        public $address;
        public $callerID;

        public function __construct($id,$status,$address,$callerID) {
            $this->id = $id;
            $this->status = $status;
            $this->address = $address;
            $this->callerID = $callerID;
        }

        public static function label($id) {
            return ($id === null || $id === '') ? '-' : sprintf("INC-%03d", $id);
        }

        public static function getAll()
        {
            $incidentList = [];
            require("connection_connect.php");
            $sql = "SELECT incident_id, status, address, caller_id FROM incident ORDER BY incident_id";
            $result = $conn->query($sql);

            while($my_row = $result->fetch_assoc())
            {
                $incidentList[] = new Incident($my_row['incident_id'], $my_row['status'], $my_row['address'], $my_row['caller_id']);
            }

            require("connection_close.php");

            return $incidentList;
        }

        public static function get($id) {
            require("connection_connect.php");
            $sql = "SELECT incident_id, status, address, caller_id FROM incident WHERE incident_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $my_row = $stmt->get_result()->fetch_assoc();
            require("connection_close.php");
            if (!$my_row) return null;
            return new Incident($my_row['incident_id'], $my_row['status'], $my_row['address'], $my_row['caller_id']);
        }
    }
?>
