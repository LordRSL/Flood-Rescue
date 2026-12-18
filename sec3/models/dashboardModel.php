<?php
    class Dashboard {

        private static function rows($sql) {
            require("connection_connect.php");
            $rows = $conn->query($sql)->fetch_all(MYSQLI_ASSOC);
            require("connection_close.php");
            return $rows;
        }

        public static function getTotals() {
            $rows = self::rows("SELECT
                (SELECT COUNT(*) FROM operating_base) AS bases,
                (SELECT COUNT(*) FROM base_Staff) AS staff,
                (SELECT COUNT(*) FROM callers) AS callers,
                (SELECT COUNT(*) FROM callers WHERE status = 'รอโทรกลับ') AS pending,
                (SELECT COUNT(*) FROM callers WHERE base_id IS NULL) AS no_base");
            return $rows[0];
        }

        public static function getCallersByStatus() {
            return self::rows("SELECT status, COUNT(*) AS n FROM callers GROUP BY status ORDER BY n DESC");
        }

        public static function getPerBase() {
            return self::rows("SELECT b.base_id, b.phone, b.address_description,
                (SELECT COUNT(*) FROM base_Staff s WHERE s.base_id = b.base_id) AS staff_count,
                (SELECT COUNT(*) FROM callers c WHERE c.base_id = b.base_id) AS caller_count
                FROM operating_base b ORDER BY b.base_id");
        }

        public static function getLatestCallers() {
            return self::rows("SELECT caller_id, name, base_id, status FROM callers ORDER BY caller_id DESC LIMIT 5");
        }

        public static function getLatestStaff() {
            return self::rows("SELECT base_staff_id, name, base_id FROM base_Staff ORDER BY base_staff_id DESC LIMIT 5");
        }
    }
?>
