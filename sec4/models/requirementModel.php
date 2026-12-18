<?php
class Requirement
{
    public $id, $type, $description, $reportCount;

    public function __construct($id, $type, $description, $reportCount)
    {
        $this->id = $id;
        $this->type = $type;
        $this->description = $description;
        $this->reportCount = $reportCount;
    }

    const SELECT = "select q.requirement_id, q.type, q.description,
                    (select count(*) from report r where r.requirement_id = q.requirement_id) as report_count
                    from requirement q";

    private static function fromRow($row)
    {
        return new Requirement($row['requirement_id'], $row['type'], $row['description'], $row['report_count']);
    }

    public static function get($id)
    {
        require("connection_connect.php");
        $stmt = $conn->prepare(self::SELECT . " where q.requirement_id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        require("connection_close.php");
        return $row ? self::fromRow($row) : null;
    }

    public static function getAll()
    {
        $list = array();
        require("connection_connect.php");
        $result = $conn->query(self::SELECT . " order by q.requirement_id");
        while ($row = $result->fetch_assoc()) {
            $list[] = self::fromRow($row);
        }
        require("connection_close.php");
        return $list;
    }

    public static function search($key)
    {
        $list = array();
        $like = like_key($key);
        require("connection_connect.php");
        $stmt = $conn->prepare(self::SELECT . " where (q.type like ? or q.description like ?) order by q.requirement_id");
        $stmt->bind_param("ss", $like, $like);
        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $list[] = self::fromRow($row);
        }
        require("connection_close.php");
        return $list;
    }

    public static function add($type, $description)
    {
        require("connection_connect.php");
        $stmt = $conn->prepare("insert into requirement (type, description) values (?, ?)");
        $stmt->bind_param("ss", $type, $description);
        $ok = $stmt->execute();
        require("connection_close.php");
        return $ok;
    }

    public static function update($id, $type, $description)
    {
        require("connection_connect.php");
        $stmt = $conn->prepare("update requirement set type = ?, description = ? where requirement_id = ?");
        $stmt->bind_param("ssi", $type, $description, $id);
        $ok = $stmt->execute();
        require("connection_close.php");
        return $ok;
    }

    // คืน false ถ้าลบไม่ได้ (เช่นถูก report / caller_Require อ้างอิงอยู่)
    public static function delete($id)
    {
        require("connection_connect.php");
        $stmt = $conn->prepare("delete from requirement where requirement_id = ?");
        $stmt->bind_param("i", $id);
        $ok = $stmt->execute();
        require("connection_close.php");
        return $ok;
    }
}
