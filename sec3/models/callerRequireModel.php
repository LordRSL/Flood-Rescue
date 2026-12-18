<?php
class CallerRequire
{
    public $id;
    public $incidentID;
    public $requirementID;
    public $callerID;
    public $callerName;
    public $callerPhone;
    public $incidentStatus;
    public $incidentAddress;
    public $requirementType;
    public $requirementDescription;

    public function __construct($id, $incidentID, $requirementID)
    {
        $this->id = $id;
        $this->incidentID = $incidentID;
        $this->requirementID = $requirementID;
    }

    public static function label($id)
    {
        return ($id === null || $id === "") ? "-" : sprintf("CRQ-%03d", $id);
    }

    private static function selectSql()
    {
        return "SELECT cr.caller_require_id, cr.incident_id, cr.requirement_id,
                       i.caller_id, i.status AS incident_status, i.address AS incident_address,
                       c.name AS caller_name, c.phone_number,
                       r.type AS requirement_type, r.description AS requirement_description
                FROM caller_Require cr
                INNER JOIN incident i ON i.incident_id = cr.incident_id
                LEFT JOIN callers c ON c.caller_id = i.caller_id
                INNER JOIN requirement r ON r.requirement_id = cr.requirement_id";
    }

    private static function fromRow($row)
    {
        $item = new CallerRequire(
            (int)$row["caller_require_id"],
            (int)$row["incident_id"],
            (int)$row["requirement_id"]
        );
        $item->callerID = isset($row["caller_id"]) ? (int)$row["caller_id"] : null;
        $item->callerName = $row["caller_name"] ?? "";
        $item->callerPhone = $row["phone_number"] ?? "";
        $item->incidentStatus = $row["incident_status"] ?? "";
        $item->incidentAddress = $row["incident_address"] ?? "";
        $item->requirementType = $row["requirement_type"] ?? "";
        $item->requirementDescription = $row["requirement_description"] ?? "";
        return $item;
    }

    public static function getAll()
    {
        $list = [];
        require("connection_connect.php");
        $result = $conn->query(self::selectSql() . " ORDER BY cr.caller_require_id DESC");
        while ($row = $result->fetch_assoc()) $list[] = self::fromRow($row);
        require("connection_close.php");
        return $list;
    }

    public static function search($key)
    {
        $list = [];
        $like = "%" . $key . "%";
        require("connection_connect.php");
        $sql = self::selectSql() . "
                WHERE CAST(cr.caller_require_id AS CHAR) LIKE ?
                   OR c.name LIKE ? OR c.phone_number LIKE ?
                   OR r.type LIKE ? OR r.description LIKE ?
                   OR i.address LIKE ? OR i.status LIKE ?
                   OR CONCAT('INC-', LPAD(i.incident_id, 3, '0')) LIKE ?
                   OR CONCAT('REQ-', LPAD(r.requirement_id, 3, '0')) LIKE ?
                   OR CONCAT('CRQ-', LPAD(cr.caller_require_id, 3, '0')) LIKE ?
                ORDER BY cr.caller_require_id DESC";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssssssss", $like, $like, $like, $like, $like, $like, $like, $like, $like, $like);
        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) $list[] = self::fromRow($row);
        require("connection_close.php");
        return $list;
    }

    public static function get($id)
    {
        require("connection_connect.php");
        $stmt = $conn->prepare(self::selectSql() . " WHERE cr.caller_require_id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        require("connection_close.php");
        return $row ? self::fromRow($row) : null;
    }

    public static function add($incidentID, $requirementID)
    {
        require("connection_connect.php");
        $stmt = $conn->prepare("INSERT INTO caller_Require (incident_id, requirement_id) VALUES (?, ?)");
        $stmt->bind_param("ii", $incidentID, $requirementID);
        $ok = $stmt->execute();
        $id = $ok ? $conn->insert_id : 0;
        require("connection_close.php");
        return $id;
    }

    public static function update($id, $incidentID, $requirementID)
    {
        require("connection_connect.php");
        $stmt = $conn->prepare("UPDATE caller_Require SET incident_id = ?, requirement_id = ? WHERE caller_require_id = ?");
        $stmt->bind_param("iii", $incidentID, $requirementID, $id);
        $ok = $stmt->execute();
        require("connection_close.php");
        return $ok;
    }

    public static function delete($id)
    {
        require("connection_connect.php");
        $stmt = $conn->prepare("DELETE FROM caller_Require WHERE caller_require_id = ?");
        $stmt->bind_param("i", $id);
        $ok = $stmt->execute();
        require("connection_close.php");
        return $ok;
    }

    public static function existsPair($incidentID, $requirementID, $excludeID = 0)
    {
        require("connection_connect.php");
        $stmt = $conn->prepare("SELECT COUNT(*) AS total FROM caller_Require
                                WHERE incident_id = ? AND requirement_id = ? AND caller_require_id <> ?");
        $stmt->bind_param("iii", $incidentID, $requirementID, $excludeID);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        require("connection_close.php");
        return (int)$row["total"] > 0;
    }

    public static function incidentExists($id)
    {
        require("connection_connect.php");
        $stmt = $conn->prepare("SELECT incident_id FROM incident WHERE incident_id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $exists = $stmt->get_result()->num_rows > 0;
        require("connection_close.php");
        return $exists;
    }

    public static function requirementExists($id)
    {
        require("connection_connect.php");
        $stmt = $conn->prepare("SELECT requirement_id FROM requirement WHERE requirement_id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $exists = $stmt->get_result()->num_rows > 0;
        require("connection_close.php");
        return $exists;
    }

    // แสดง Incident พร้อมผู้แจ้งเหตุที่เป็นเจ้าของเหตุการณ์นั้น
    public static function getIncidentOptions()
    {
        $list = [];
        require("connection_connect.php");
        $sql = "SELECT i.incident_id, i.status, i.address, i.water_lv,
                       i.caller_id, c.name AS caller_name, c.phone_number
                FROM incident i
                LEFT JOIN callers c ON c.caller_id = i.caller_id
                ORDER BY i.incident_id DESC";
        $result = $conn->query($sql);
        while ($row = $result->fetch_assoc()) $list[] = $row;
        require("connection_close.php");
        return $list;
    }

    public static function getRequirementOptions()
    {
        $list = [];
        require("connection_connect.php");
        $result = $conn->query("SELECT requirement_id, type, description FROM requirement ORDER BY requirement_id");
        while ($row = $result->fetch_assoc()) $list[] = $row;
        require("connection_close.php");
        return $list;
    }
}
?>
