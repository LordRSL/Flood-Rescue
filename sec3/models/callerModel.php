<?php
    class Caller {
        public $id;
        public $name;
        public $phone;
        public $requirement;
        public $baseID;
        public $contactTime;
        public $status;
        public $incidentIDs = "";   // เป็น string เอาไว้แสดง (INC-001)
        public $baseAddress = "";
        public $basePhone = "";

        const STATUS_LIST = ['ติดต่อแล้ว', 'รอโทรกลับ', 'ปิดใช้งาน'];

        public function __construct($id,$name,$phone,$requirement,$baseID,$contactTime,$status) {
            $this->id = $id;
            $this->name = $name;
            $this->phone = $phone;
            $this->requirement = $requirement;
            $this->baseID = $baseID;
            $this->contactTime = $contactTime;
            $this->status = $status;
        }

        public static function label($id) {
            return ($id === null || $id === '') ? '-' : sprintf("CLR-%03d", $id);
        }

        public static function phoneLabel($phone) {
            $d = preg_replace('/\D+/', '', (string)$phone);
            if ($d === '') return '-';
            if (strlen($d) == 9 || strlen($d) == 10) return substr($d,0,3).'-'.substr($d,3,3).'-'.substr($d,6);
            return (string)$phone;
        }

        public static function statusClass($status) {
            if ($status == 'ติดต่อแล้ว') return 'badge-green';
            if ($status == 'รอโทรกลับ') return 'badge-amber';
            return 'badge-gray';
        }

        private static function fromRow($my_row) {
            $caller = new Caller(
                $my_row['caller_id'], $my_row['name'], $my_row['phone_number'],
                $my_row['requirement'], $my_row['base_id'],
                $my_row['contact_time'] ? date('Y-m-d\\TH:i', strtotime($my_row['contact_time'])) : '',
                $my_row['status']
            );
            $caller->incidentIDs = $my_row['incident_ids'] ?? '';
            $caller->baseAddress = $my_row['base_address'] ?? '';
            $caller->basePhone   = $my_row['base_phone'] ?? '';
            return $caller;
        }

        private static function listSql($where = "") {
            return "SELECT c.caller_id, c.name, c.phone_number, c.requirement, c.base_id, c.contact_time, c.status,
                           GROUP_CONCAT(CONCAT('INC-', LPAD(i.incident_id, 3, '0')) ORDER BY i.incident_id SEPARATOR ', ') AS incident_ids
                    FROM callers c
                    LEFT JOIN incident i ON i.caller_id = c.caller_id
                    $where
                    GROUP BY c.caller_id, c.name, c.phone_number, c.requirement, c.base_id, c.contact_time, c.status
                    ORDER BY c.caller_id";
        }

        public static function getAll()
        {
            $callerList = [];
            require("connection_connect.php");
            $result = $conn->query(self::listSql());

            while($my_row = $result->fetch_assoc())
            {
                $callerList[] = self::fromRow($my_row);
            }

            require("connection_close.php");

            return $callerList;
        }

        public static function search($key) {
            $callerList = [];
            require("connection_connect.php");
            $sql = self::listSql("WHERE c.name LIKE ? OR c.phone_number LIKE ? OR c.status LIKE ?
                                  OR CONCAT('CLR-', LPAD(c.caller_id, 3, '0')) LIKE ?
                                  OR CONCAT('BAS-', LPAD(IFNULL(c.base_id, 0), 3, '0')) LIKE ?
                                  OR CONCAT('INC-', LPAD(IFNULL(i.incident_id, 0), 3, '0')) LIKE ?");
            $like = "%".$key."%";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssssss", $like, $like, $like, $like, $like, $like);
            $stmt->execute();
            $result = $stmt->get_result();

            while($my_row = $result->fetch_assoc())
            {
                $callerList[] = self::fromRow($my_row);
            }

            require("connection_close.php");

            return $callerList;
        }

        public static function get($id) {
            require("connection_connect.php");
            $sql = "SELECT c.*, b.phone AS base_phone, b.address_description AS base_address
                    FROM callers c
                    LEFT JOIN operating_base b ON b.base_id = c.base_id
                    WHERE c.caller_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $my_row = $stmt->get_result()->fetch_assoc();
            require("connection_close.php");
            if (!$my_row) return null;
            return self::fromRow($my_row);
        }

        // เพิ่มเฉพาะ attribute ของ callers (ความสัมพันธ์กับ incident อยู่ที่ตาราง incident จึงใช้ query แสดงผลแทน)
        public static function Add($name, $phone, $requirement, $baseID, $contactTime, $status)
        {
            require("connection_connect.php");
            $sql = "INSERT INTO callers(name, phone_number, requirement, base_id, contact_time, status)
                    VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssiss", $name, $phone, $requirement, $baseID, $contactTime, $status);
            $stmt->execute();
            $newID = $conn->insert_id;
            require("connection_close.php");
            return $newID;
        }

        public static function update($id, $name, $phone, $requirement, $baseID, $contactTime, $status) {
            require("connection_connect.php");
            $sql = "UPDATE callers SET name = ?, phone_number = ?, requirement = ?,
                                       base_id = ?, contact_time = ?, status = ?
                    WHERE caller_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssissi", $name, $phone, $requirement, $baseID, $contactTime, $status, $id);
            $stmt->execute();
            require("connection_close.php");
        }

        public static function deactivate($id) {
            require("connection_connect.php");
            $sql = "UPDATE callers SET status = 'ปิดใช้งาน' WHERE caller_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $id);
            $stmt->execute();
            require("connection_close.php");
        }

        public static function delete($id) {
            require("connection_connect.php");
            $sql = "DELETE FROM callers WHERE caller_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $id);
            $stmt->execute();
            require("connection_close.php");
        }

        public static function linkedCounts($id) {
            require("connection_connect.php");
            $sql = "SELECT
                      (SELECT COUNT(*) FROM incident WHERE caller_id = ?) AS a,
                      (SELECT COUNT(*) FROM caller_Require WHERE caller_id = ?) AS b";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ii", $id, $id);
            $stmt->execute();
            $r = $stmt->get_result()->fetch_assoc();
            require("connection_close.php");
            return [
                'เหตุการณ์'          => (int)$r['a'],
                'ความต้องการที่แจ้ง' => (int)$r['b']
            ];
        }

        // หน้าต่างดูใช้อันนี้สำหรับแสดง attribute ทั้งหมดและข้อมูลที่เกี่ยวข้อง T_T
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
            return self::rows("SELECT i.incident_id, i.status, i.address, i.water_lv, i.base_staff_id, s.name AS staff_name
                               FROM incident i LEFT JOIN base_Staff s ON s.base_staff_id = i.base_staff_id
                               WHERE i.caller_id = ? ORDER BY i.incident_id", $id);
        }

        public static function getRequirements($id) {
            return self::rows("SELECT cr.caller_require_id, r.requirement_id, r.type, r.description
                               FROM caller_Require cr JOIN requirement r ON r.requirement_id = cr.requirement_id
                               WHERE cr.caller_id = ? ORDER BY cr.caller_require_id", $id);
        }
    }
?>
