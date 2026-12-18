<?php
    class OperatingBase {
        public $id;
        public $phone;
        public $address;
        public $staffCount;
        public $callerCount;

        public function __construct($id,$phone,$address,$staffCount = 0,$callerCount = 0) {
            $this->id = $id;
            $this->phone = $phone;
            $this->address = $address;
            $this->staffCount = $staffCount;
            $this->callerCount = $callerCount;
        }

        public static function label($id) {
            return ($id === null || $id === '') ? '-' : sprintf("BAS-%03d", $id);
        }

        public static function phoneLabel($phone) {
            $d = preg_replace('/\D+/', '', (string)$phone);
            if ($d === '') return '-';
            if (strlen($d) == 9 || strlen($d) == 10) return substr($d,0,3).'-'.substr($d,3,3).'-'.substr($d,6);
            return (string)$phone;
        }

        private static function listSql($where = "") {
            return "SELECT b.base_id, b.phone, b.address_description,
                           (SELECT COUNT(*) FROM base_Staff s WHERE s.base_id = b.base_id) AS staff_count,
                           (SELECT COUNT(*) FROM callers c WHERE c.base_id = b.base_id) AS caller_count
                    FROM operating_base b $where ORDER BY b.base_id";
        }

        public static function getAll()
        {
            $baseList = [];
            require("connection_connect.php");
            $result = $conn->query(self::listSql());

            while($my_row = $result->fetch_assoc())
            {
                $baseList[] = new OperatingBase($my_row['base_id'], $my_row['phone'], $my_row['address_description'], $my_row['staff_count'], $my_row['caller_count']);
            }

            require("connection_close.php");

            return $baseList;
        }

        public static function search($key) {
            $baseList = [];
            require("connection_connect.php");
            $sql = self::listSql("WHERE b.phone LIKE ? OR b.address_description LIKE ? OR CONCAT('BAS-', LPAD(b.base_id, 3, '0')) LIKE ?");
            $like = "%".$key."%";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sss", $like, $like, $like);
            $stmt->execute();
            $result = $stmt->get_result();

            while($my_row = $result->fetch_assoc())
            {
                $baseList[] = new OperatingBase($my_row['base_id'], $my_row['phone'], $my_row['address_description'], $my_row['staff_count'], $my_row['caller_count']);
            }

            require("connection_close.php");

            return $baseList;
        }

        public static function get($id) {
            require("connection_connect.php");
            $sql = "SELECT base_id, phone, address_description FROM operating_base WHERE base_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $my_row = $stmt->get_result()->fetch_assoc();
            require("connection_close.php");
            if (!$my_row) return null;
            return new OperatingBase($my_row['base_id'], $my_row['phone'], $my_row['address_description']);
        }

        public static function Add($phone, $address)
        {
            require("connection_connect.php");
            $sql = "INSERT INTO operating_base(phone, address_description) VALUES (?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ss", $phone, $address);
            $stmt->execute();
            $newID = $conn->insert_id;
            require("connection_close.php");
            return $newID;
        }

        public static function update($id, $phone, $address) {
            require("connection_connect.php");
            $sql = "UPDATE operating_base SET phone = ?, address_description = ? WHERE base_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssi", $phone, $address, $id);
            $stmt->execute();
            require("connection_close.php");
        }

        public static function delete($id) {
            require("connection_connect.php");
            $sql = "DELETE FROM operating_base WHERE base_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $id);
            $stmt->execute();
            require("connection_close.php");
        }

        public static function linkedCounts($id) {
            require("connection_connect.php");
            $sql = "SELECT
                      (SELECT COUNT(*) FROM base_Staff WHERE base_id = ?) AS a,
                      (SELECT COUNT(*) FROM callers WHERE base_id = ?) AS b,
                      (SELECT COUNT(*) FROM frontline_Staff WHERE base_id = ?) AS c,
                      (SELECT COUNT(*) FROM base_supplies WHERE base_id = ?) AS d,
                      (SELECT COUNT(*) FROM vehicles WHERE base_id = ?) AS e";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("iiiii", $id, $id, $id, $id, $id);
            $stmt->execute();
            $r = $stmt->get_result()->fetch_assoc();
            require("connection_close.php");
            return [
                'เจ้าหน้าที่ประจำฐาน' => (int)$r['a'],
                'ผู้แจ้งเหตุ'          => (int)$r['b'],
                'เจ้าหน้าที่ภาคสนาม'  => (int)$r['c'],
                'พัสดุประจำฐาน'       => (int)$r['d'],
                'ยานพาหนะ'            => (int)$r['e']
            ];
        }

        // ใช้กับฟังก์ชัน getStaff, getCallers, getFrontline, getVehicles, getSupplies เพื่อดึงข้อมูลที่เกี่ยวข้องกับ base
        private static function rows($sql, $id) {
            require("connection_connect.php");
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
            require("connection_close.php");
            return $rows;
        }

        public static function getStaff($id) {
            return self::rows("SELECT base_staff_id, name FROM base_Staff WHERE base_id = ? ORDER BY base_staff_id", $id);
        }

        public static function getCallers($id) {
            return self::rows("SELECT caller_id, name, phone_number, status FROM callers WHERE base_id = ? ORDER BY caller_id", $id);
        }

        public static function getFrontline($id) {
            return self::rows("SELECT front_line_id, name, role FROM frontline_Staff WHERE base_id = ? ORDER BY front_line_id", $id);
        }

        public static function getVehicles($id) {
            return self::rows("SELECT vehicle_id, name, status FROM vehicles WHERE base_id = ? ORDER BY vehicle_id", $id);
        }

        public static function getSupplies($id) {
            return self::rows("SELECT bs.base_supply_id, bs.quantity, sc.category_name
                               FROM base_supplies bs
                               JOIN supply_category sc ON sc.category_id = bs.category_id
                               WHERE bs.base_id = ? ORDER BY bs.base_supply_id", $id);
        }
    }
?>
