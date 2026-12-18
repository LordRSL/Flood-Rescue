<?php
//list available controller and action
$controllers = array(
    'pages' => ['error'],
    'dashboard' => ['index'],
    'vehicle' => ['index', 'detail', 'add', 'insert', 'edit', 'update', 'delete', 'destroy', 'returnVehicle'],
    'vehicleType' => ['index', 'add', 'insert', 'edit', 'update', 'delete', 'destroy', 'resetId'],
    'dispatch' => ['index', 'confirm', 'insert', 'sent', 'returnTeam', 'returnVehicle', 'edit', 'update', 'delete', 'destroy']
);

//create function call to load controller and call action
function call($controller, $action)
{
    // load controller
    require("controllers/" . $controller . "_controller.php");
    switch ($controller) {
        case "pages":
            $controller_obj = new PagesController();
            break;
        case "dashboard":
            $controller_obj = new DashboardController();
            break;
        case "vehicle":
            $controller_obj = new VehicleController();
            break;
        case "vehicleType":
            $controller_obj = new VehicleTypeController();
            break;
        case "dispatch":
            $controller_obj = new DispatchController();
            break;
    }
    // call action
    $controller_obj->{$action}();
}

// if controller and action not available
// call controller pages action error
if (array_key_exists($controller, $controllers)) {
    if (in_array($action, $controllers[$controller])) {
        call($controller, $action);
    } else {
        call('pages', 'error');
    }
} else {
    call('pages', 'error');
}
?>
