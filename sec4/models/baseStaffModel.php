<?php
// เจ้าหน้าที่ศูนย์ (ใช้แสดงใน dropdown)
class BaseStaff
{
    public $id, $name;

    public function __construct($id, $name)
    {
        $this->id = $id;
        $this->name = $name;
    }

    public static function getAll()
    {
        $list = array();
        require("connection_connect.php");
        $sql = "select base_staff_id, concat(name, ' (ศูนย์ ', base_id, ')') as label
                from base_Staff order by base_staff_id";
        $result = $conn->query($sql);
        while ($row = $result->fetch_assoc()) {
            $list[] = new BaseStaff($row['base_staff_id'], $row['label']);
        }
        require("connection_close.php");
        return $list;
    }
}
