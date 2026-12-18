<?php
// ผู้แจ้งเหตุ (ใช้แสดงใน dropdown)
class Caller
{
    public $id, $name;

    // สถานะของผู้แจ้งเหตุที่ถูกปิดใช้งาน (ค่าเดียวกับที่หน้า Callers บันทึก)
    const INACTIVE = 'ปิดใช้งาน';

    public function __construct($id, $name)
    {
        $this->id = $id;
        $this->name = $name;
    }

    public static function getAll()
    {
        $list = array();
        require("connection_connect.php");
        $sql = "select caller_id,
                       concat(coalesce(name, 'ไม่ระบุชื่อ'), ' - ', coalesce(phone_number, '-')) as label
                from callers order by caller_id";
        $result = $conn->query($sql);
        while ($row = $result->fetch_assoc()) {
            $list[] = new Caller($row['caller_id'], $row['label']);
        }
        require("connection_close.php");
        return $list;
    }

    // ผู้แจ้งเหตุที่เลือกได้ในฟอร์มเหตุการณ์: ไม่รวมผู้ที่ปิดใช้งาน
    // $currentID = ผู้แจ้งที่บันทึกอยู่เดิมของเหตุการณ์ที่กำลังแก้ไข จะยังแสดงอยู่เพื่อไม่ให้ค่าเดิมหายไปเอง
    public static function getSelectable($currentID = null)
    {
        $list = array();
        $currentID = (int)$currentID;
        require("connection_connect.php");
        $sql = "select caller_id, status,
                       concat(coalesce(name, 'ไม่ระบุชื่อ'), ' - ', coalesce(phone_number, '-')) as label
                from callers
                where status <> ? or caller_id = ?
                order by caller_id";
        $inactive = self::INACTIVE;
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("si", $inactive, $currentID);
        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $label = $row['label'] . ($row['status'] === self::INACTIVE ? ' (ปิดใช้งาน)' : '');
            $list[] = new Caller($row['caller_id'], $label);
        }
        require("connection_close.php");
        return $list;
    }

    public static function isInactive($id)
    {
        require("connection_connect.php");
        $stmt = $conn->prepare("select count(*) from callers where caller_id = ? and status = ?");
        $inactive = self::INACTIVE;
        $stmt->bind_param("is", $id, $inactive);
        $stmt->execute();
        $n = (int)$stmt->get_result()->fetch_row()[0];
        require("connection_close.php");
        return $n > 0;
    }
}
