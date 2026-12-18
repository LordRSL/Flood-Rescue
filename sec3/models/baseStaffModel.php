<?php
    class BaseStaff {
        public $id;
        public $name;
        public $baseID;
        public $baseAddress;
        public $basePhone;
        public $incidentCount;

        public function __construct($id,$name,$baseID,$baseAddress = "",$basePhone = "",$incidentCount = 0) {
            $this->id = $id;
            $this->name = $name;
            $this->baseID = $baseID;
            $this->baseAddress = $baseAddress;
            $this->basePhone = $basePhone;
            $this->incidentCount = $incidentCount;
        }

        public static function label($id) {
            return ($id === null || $id === '') ? '-' : sprintf("STF-%03d", $id);
        }

        private static function listSql($where = "") {
            return "SELECT s.base_staff_id, s.name, s.base_id, b.address_description, b.phone,
                           (SELECT COUNT(*) FROM incident i WHERE i.base_staff_id = s.base_staff_id) AS incident_count
                    FROM base_Staff s
                    JOIN operating_base b ON b.base_id = s.base_id
                    $where ORDER BY s.base_staff_id";
        }

        public static function getAll()
        {
            $staffList = [];
            require("connection_connect.php");
            $result = $conn->query(self::listSql());

            while($my_row = $result->fetch_assoc())
            {
                $staffList[] = new BaseStaff($my_row['base_staff_id'], $my_row['name'], $my_row['base_id'], $my_row['address_description'], $my_row['phone'], $my_row['incident_count']);
            }

            require("connection_close.php");

            return $staffList;
        }

        public static function search($key) {
            $staffList = [];
            require("connection_connect.php");
            $sql = self::listSql("WHERE s.name LIKE ? OR b.address_description LIKE ?
                                  OR CONCAT('STF-', LPAD(s.base_staff_id, 3, '0')) LIKE ?
                                  OR CONCAT('BAS-', LPAD(s.base_id, 3, '0')) LIKE ?");
            $like = "%".$key."%";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssss", $like, $like, $like, $like);
            $stmt->execute();
            $result = $stmt->get_result();

            while($my_row = $result->fetch_assoc())
            {
                $staffList[] = new BaseStaff($my_row['base_staff_id'], $my_row['name'], $my_row['base_id'], $my_row['address_description'], $my_row['phone'], $my_row['incident_count']);
            }

            require("connection_close.php");

            return $staffList;
        }

        public static function get($id) {
            require("connection_connect.php");
            $sql = self::listSql("WHERE s.base_staff_id = ?");
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $my_row = $stmt->get_result()->fetch_assoc();
            require("connection_close.php");
            if (!$my_row) return null;
            return new BaseStaff($my_row['base_staff_id'], $my_row['name'], $my_row['base_id'], $my_row['address_description'], $my_row['phone'], $my_row['incident_count']);
        }

        public static function Add($name, $baseID)
        {
            require("connection_connect.php");
            $sql = "INSERT INTO base_Staff(name, base_id) VALUES (?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("si", $name, $baseID);
            $stmt->execute();
            $newID = $conn->insert_id;
            require("connection_close.php");
            return $newID;
        }

        public static function update($id, $name, $baseID) {
            require("connection_connect.php");
            $sql = "UPDATE base_Staff SET name = ?, base_id = ? WHERE base_staff_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sii", $name, $baseID, $id);
            $stmt->execute();
            require("connection_close.php");
        }

        public static function delete($id) {
            require("connection_connect.php");
            $sql = "DELETE FROM base_Staff WHERE base_staff_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $id);
            $stmt->execute();
            require("connection_close.php");
        }

        public static function linkedCounts($id) {
            require("connection_connect.php");
            $sql = "SELECT
                      (SELECT COUNT(*) FROM incident WHERE base_staff_id = ?) AS a,
                      (SELECT COUNT(*) FROM dispatch_Team WHERE base_staff_id = ?) AS b,
                      (SELECT COUNT(*) FROM report WHERE base_staff_id = ?) AS c";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("iii", $id, $id, $id);
            $stmt->execute();
            $r = $stmt->get_result()->fetch_assoc();
            require("connection_close.php");
            return [
                'เหตุการณ์ที่รับผิดชอบ'   => (int)$r['a'],
                'การจัดทีมออกปฏิบัติการ' => (int)$r['b'],
                'รายงาน'                => (int)$r['c']
            ];
        }

        // ใช้สำหรับดึงข้อมูล incident และ report ของ base staff จะได้ไม่ต้องเขียนโค้ดหลายรอบ
        private static function rows($sql, $id) {
            require("connection_connect.php");
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
            require("connection_close.php");
            return $rows;
        }

        public static function getIncidents($id) {
            return self::rows("SELECT i.incident_id, i.status, i.address, i.water_lv, i.caller_id, c.name AS caller_name
                               FROM incident i LEFT JOIN callers c ON c.caller_id = i.caller_id
                               WHERE i.base_staff_id = ? ORDER BY i.incident_id", $id);
        }

        public static function getReports($id) {
            return self::rows("SELECT report_id, report_detail, dispatch_team_id
                               FROM report WHERE base_staff_id = ? ORDER BY report_id", $id);
        }

        public static function dispatchCount($id) {
            require("connection_connect.php");
            $stmt = $conn->prepare("SELECT COUNT(*) FROM dispatch_Team WHERE base_staff_id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $n = (int)$stmt->get_result()->fetch_row()[0];
            require("connection_close.php");
            return $n;
        }
    }
?>
