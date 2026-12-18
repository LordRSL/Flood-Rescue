<?php
require_once('models/vehicleModel.php');
require_once('models/vehicleTypeModel.php');
require_once('models/dispatchTeamModel.php');
require_once('models/dispatchVehicleModel.php');

class DispatchController
{
    // หน้าเลือกยานพาหนะ  + แรงงาน
    public function index()
    {
        $keyword = isset($_GET['keyword']) ? $_GET['keyword'] : '';
        $vehicle_type_id = isset($_GET['vehicle_type_id']) ? $_GET['vehicle_type_id'] : '';

        $vehicleModel = new VehicleModel();
        $vehicles = $vehicleModel->getReady($keyword, $vehicle_type_id);

        $typeModel = new VehicleTypeModel();
        $vehicle_types = $typeModel->getAll();

        $teamModel = new DispatchTeamModel();
        $dispatch_teams = $teamModel->getActive();
        require('views/dispatch/index.php');
    }

    // หน้ายืนยัน
    public function confirm()
    {
        $vehicle_ids = isset($_POST['vehicle_ids']) ? $_POST['vehicle_ids'] : array();
        $dispatch_team_id = isset($_POST['dispatch_team_id']) ? $_POST['dispatch_team_id'] : '';

        // กด ลบ → เอาคันนั้นออกแล้วแสดงหน้าเดิม
        if (isset($_POST['remove_id'])) {
            $vehicle_ids = array_values(array_diff($vehicle_ids, array($_POST['remove_id'])));
        }

        if (count($vehicle_ids) == 0 || $dispatch_team_id == '') {
            header("Location: index.php?controller=dispatch&action=index&msg=" . urlencode("กรุณาเลือกยานพาหนะอย่างน้อย 1 คัน และเลือกทีม"));
            exit();
        }

        $vehicleModel = new VehicleModel();
        $vehicles = $vehicleModel->getByIds($vehicle_ids);
        $teamModel = new DispatchTeamModel();
        $dispatch_team = $teamModel->getById($dispatch_team_id);
        require('views/dispatch/confirm.php');
    }

    // กดยืนยันบันทึกลง dispatch_Vehicle
    public function insert()
    {
        $vehicle_ids = isset($_POST['vehicle_ids']) ? $_POST['vehicle_ids'] : array();
        $dispatch_team_id = $_POST['dispatch_team_id'];

        $model = new DispatchVehicleModel();
        $sent_count = $model->insertGroup($dispatch_team_id, $vehicle_ids);

        $msg = "ส่งยานพาหนะเรียบร้อย " . $sent_count . " คัน";
        if ($sent_count < count($vehicle_ids)) {
            $msg .= " (บางคันไม่ได้ส่ง เพราะไม่พร้อมใช้งานแล้ว)";
        }
        header("Location: index.php?controller=dispatch&action=sent&msg=" . urlencode($msg));
        exit();
    }

    // หน้ายานพาหนะที่ส่งไปแล้ว
    public function sent()
    {
        $keyword = isset($_GET['keyword']) ? $_GET['keyword'] : '';
        $model = new DispatchVehicleModel();
        $rows = $model->getActiveVehicles($keyword);

        // จัดกลุ่มรถตาม dispatch_team_id
        $groups = array();
        foreach ($rows as $row) {
            $id = $row['dispatch_team_id'];
            if (!isset($groups[$id])) {
                $groups[$id] = array(
                    'dispatch_team_id' => $id,
                    'teamname' => $row['teamname'],
                    'incident_id' => $row['incident_id'],
                    'address' => $row['address'],
                    'incident_status' => $row['incident_status'],
                    'vehicles' => array()
                );
            }
            $groups[$id]['vehicles'][] = $row;
        }
        require('views/dispatch/sent.php');
    }

    // รับรถกลับทั้งทีม
    public function returnTeam()
    {
        $dispatch_team_id = $_POST['dispatch_team_id'];
        $model = new DispatchVehicleModel();
        $returned_count = $model->returnTeam($dispatch_team_id);
        header("Location: index.php?controller=dispatch&action=sent&msg=" . urlencode("รับรถกลับเรียบร้อย " . $returned_count . " คัน"));
        exit();
    }

    // รับรถกลับทีละคัน
    public function returnVehicle()
    {
        $vehicle_id = $_POST['vehicle_id'];
        $model = new VehicleModel();
        $model->updateStatus($vehicle_id, 'พร้อมใช้งาน');
        header("Location: index.php?controller=dispatch&action=sent&msg=" . urlencode("รับรถกลับเรียบร้อย 1 คัน"));
        exit();
    }

    // หน้าแก้ไข (ย้ายทีม)
    public function edit()
    {
        $dispatch_vehicle_id = $_GET['dispatch_vehicle_id'];
        $model = new DispatchVehicleModel();
        $dispatch = $model->getById($dispatch_vehicle_id);
        $teamModel = new DispatchTeamModel();
        $dispatch_teams = $teamModel->getActive();
        require('views/dispatch/edit.php');
    }

    public function update()
    {
        $dispatch_vehicle_id = $_POST['dispatch_vehicle_id'];
        $dispatch_team_id = $_POST['dispatch_team_id'];
        $model = new DispatchVehicleModel($dispatch_vehicle_id, $dispatch_team_id);
        $model->update();
        header("Location: index.php?controller=dispatch&action=sent&msg=" . urlencode("ย้ายทีมเรียบร้อย"));
        exit();
    }

    // หน้ายืนยันยกเลิกการส่ง
    public function delete()
    {
        $dispatch_vehicle_id = $_GET['dispatch_vehicle_id'];
        $model = new DispatchVehicleModel();
        $dispatch = $model->getById($dispatch_vehicle_id);
        require('views/dispatch/delete.php');
    }

    public function destroy()
    {
        $dispatch_vehicle_id = $_POST['dispatch_vehicle_id'];
        $model = new DispatchVehicleModel($dispatch_vehicle_id);
        $model->delete();
        header("Location: index.php?controller=dispatch&action=sent&msg=" . urlencode("ยกเลิกการส่งเรียบร้อย"));
        exit();
    }
}
?>
