<?php
require_once('models/vehicleTypeModel.php');

class VehicleTypeController
{
    public function index()
    {
        $keyword = isset($_GET['keyword']) ? $_GET['keyword'] : '';
        $model = new VehicleTypeModel();
        $vehicle_types = $model->getAll($keyword);
        require('views/vehicleType/index.php');
    }

    public function add()
    {
        require('views/vehicleType/add.php');
    }

    public function insert()
    {
        $type_name = $_POST['type_name'];
        $model = new VehicleTypeModel('', $type_name);
        $model->insert();
        header("Location: index.php?controller=vehicleType&action=index&msg=" . urlencode("เพิ่มประเภทยานพาหนะเรียบร้อย"));
        exit();
    }

    public function edit()
    {
        $vehicle_type_id = $_GET['vehicle_type_id'];
        $model = new VehicleTypeModel();
        $vehicle_type = $model->getById($vehicle_type_id);
        require('views/vehicleType/edit.php');
    }

    public function update()
    {
        $vehicle_type_id = $_POST['vehicle_type_id'];
        $type_name = $_POST['type_name'];
        $model = new VehicleTypeModel($vehicle_type_id, $type_name);
        $model->update();
        header("Location: index.php?controller=vehicleType&action=index&msg=" . urlencode("แก้ไขประเภทยานพาหนะเรียบร้อย"));
        exit();
    }

    public function delete()
    {
        $vehicle_type_id = $_GET['vehicle_type_id'];
        $model = new VehicleTypeModel();
        $vehicle_type = $model->getById($vehicle_type_id);
        require('views/vehicleType/delete.php');
    }

    public function destroy()
    {
        $vehicle_type_id = $_POST['vehicle_type_id'];
        $model = new VehicleTypeModel($vehicle_type_id);
        if ($model->delete()) {
            $msg = "ลบประเภทยานพาหนะเรียบร้อย";
        } else {
            $msg = "ลบไม่ได้ เพราะยังมียานพาหนะที่ใช้ประเภทนี้อยู่";
        }
        header("Location: index.php?controller=vehicleType&action=index&msg=" . urlencode($msg));
        exit();
    }

    // รีเซ็ตลำดับ id
    public function resetId()
    {
        $model = new VehicleTypeModel();
        $model->resetId();
        header("Location: index.php?controller=vehicleType&action=index&msg=" . urlencode("รีเซ็ตลำดับ id เรียบร้อย"));
        exit();
    }
}
?>
