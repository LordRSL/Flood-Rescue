<?php
require_once('models/dashboardModel.php');
require_once('models/vehicleModel.php');

class DashboardController
{
    // หน้า dashboard
    public function index()
    {
        $model = new DashboardModel();
        $vehicle_total = $model->countRows('vehicles');
        $type_total = $model->countRows('vehicle_type');
        $dispatch_total = $model->countRows('dispatch_Vehicle');
        $statuses = $model->countByStatus();
        $types = $model->getVehiclesByType();
        $recent_dispatches = $model->getRecentDispatches();

        $vehicleModel = new VehicleModel();
        $ready_vehicles = $vehicleModel->getReady();
        require('views/dashboard/index.php');
    }
}
?>
