<?php
require_once('models/vehicleModel.php');
require_once('models/vehicleTypeModel.php');
require_once('models/operatingBaseModel.php');

class VehicleController
{
    public function index()
    {
        $keyword = isset($_GET['keyword']) ? $_GET['keyword'] : '';
        $vehicle_type_id = isset($_GET['vehicle_type_id']) ? $_GET['vehicle_type_id'] : '';
        $status = isset($_GET['status']) ? $_GET['status'] : '';

        $model = new VehicleModel();
        $vehicles = $model->getAll($keyword, $vehicle_type_id, $status);

        $typeModel = new VehicleTypeModel();
        $vehicle_types = $typeModel->getAll();
        $status_list = VehicleModel::getStatusList();
        require('views/vehicle/index.php');
    }

    public function detail()
    {
        $vehicle_id = $_GET['vehicle_id'];
        $model = new VehicleModel();
        $vehicle = $model->getById($vehicle_id);
        $history = $model->getDispatchHistory($vehicle_id);
        require('views/vehicle/detail.php');
    }

    public function add()
    {
        $typeModel = new VehicleTypeModel();
        $vehicle_types = $typeModel->getAll();
        $baseModel = new OperatingBaseModel();
        $bases = $baseModel->getAll();
        $status_list = VehicleModel::getStatusList();
        require('views/vehicle/add.php');
    }

    public function insert()
    {
        $name = $_POST['name'];
        $status = $_POST['status'];
        $vehicle_type_id = $_POST['vehicle_type_id'];
        $base_id = $_POST['base_id'];
        $model = new VehicleModel('', $name, $status, $vehicle_type_id, $base_id);
        $model->insert();
        header("Location: index.php?controller=vehicle&action=index&msg=" . urlencode("เพิ่มยานพาหนะเรียบร้อย"));
        exit();
    }

    public function edit()
    {
        $vehicle_id = $_GET['vehicle_id'];
        $model = new VehicleModel();
        $vehicle = $model->getById($vehicle_id);
        $typeModel = new VehicleTypeModel();
        $vehicle_types = $typeModel->getAll();
        $baseModel = new OperatingBaseModel();
        $bases = $baseModel->getAll();
        $status_list = VehicleModel::getStatusList();
        require('views/vehicle/edit.php');
    }

    public function update()
    {
        $vehicle_id = $_POST['vehicle_id'];
        $name = $_POST['name'];
        $status = $_POST['status'];
        $vehicle_type_id = $_POST['vehicle_type_id'];
        $base_id = $_POST['base_id'];
        $model = new VehicleModel($vehicle_id, $name, $status, $vehicle_type_id, $base_id);
        $model->update();
        header("Location: index.php?controller=vehicle&action=index&msg=" . urlencode("แก้ไขยานพาหนะเรียบร้อย"));
        exit();
    }

    // หน้ายืนยันการลบ
    public function delete()
    {
        $vehicle_id = $_GET['vehicle_id'];
        $model = new VehicleModel();
        $vehicle = $model->getById($vehicle_id);
        require('views/vehicle/delete.php');
    }

    public function destroy()
    {
        $vehicle_id = $_POST['vehicle_id'];
        $model = new VehicleModel($vehicle_id);
        if ($model->delete()) {
            $msg = "ลบยานพาหนะเรียบร้อย";
        } else {
            $msg = "ลบไม่ได้ เพราะยานพาหนะนี้เคยถูกส่งไปปฏิบัติงานแล้ว";
        }
        header("Location: index.php?controller=vehicle&action=index&msg=" . urlencode($msg));
        exit();
    }

    // รับรถกลับ
    public function returnVehicle()
    {
        $vehicle_id = $_POST['vehicle_id'];
        $model = new VehicleModel();
        $model->updateStatus($vehicle_id, 'พร้อมใช้งาน');
        header("Location: index.php?controller=vehicle&action=index&msg=" . urlencode("รับรถกลับเรียบร้อย พร้อมใช้งานแล้ว"));
        exit();
    }
}
?>
