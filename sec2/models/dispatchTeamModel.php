<?php
class DispatchTeamModel
{
    public $dispatch_team_id;
    public $team_id;
    public $base_staff_id;
    public $incident_id;

    public function __construct($dispatch_team_id = '', $team_id = '', $base_staff_id = '', $incident_id = '')
    {
        $this->dispatch_team_id = $dispatch_team_id;
        $this->team_id = $team_id;
        $this->base_staff_id = $base_staff_id;
        $this->incident_id = $incident_id;
    }

    // รอบการส่งทีมที่เหตุการณ์ยังไม่เสร็จ (หน้า Dispatch)
    public function getActive()
    {
        require('connection_connect.php');
        $sql = "SELECT dt.dispatch_team_id, ft.teamname, i.incident_id, i.address, i.status AS incident_status
                FROM dispatch_Team dt
                JOIN frontline_team ft ON dt.team_id = ft.team_id
                JOIN incident i ON dt.incident_id = i.incident_id
                WHERE i.status <> 'เสร็จสิ้น'
                ORDER BY dt.dispatch_team_id";
        $result = $conn->query($sql);
        $dispatch_teams = array();
        while ($row = $result->fetch_assoc()) {
            $dispatch_teams[] = $row;
        }
        require('connection_close.php');
        return $dispatch_teams;
    }

    public function getById($dispatch_team_id)
    {
        require('connection_connect.php');
        $sql = "SELECT dt.dispatch_team_id, ft.teamname, i.incident_id, i.address, i.status AS incident_status
                FROM dispatch_Team dt
                JOIN frontline_team ft ON dt.team_id = ft.team_id
                JOIN incident i ON dt.incident_id = i.incident_id
                WHERE dt.dispatch_team_id = '$dispatch_team_id'";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();
        require('connection_close.php');
        return $row;
    }
}
?>
