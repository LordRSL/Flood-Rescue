<?php
// list controller and action ที่อนุญาตให้เรียกใช้
$controllers = array(
    'pages'       => ['home', 'error'],
    'report'      => ['index', 'show', 'newReport', 'addReport', 'search', 'updateForm', 'update', 'deleteConfirm', 'delete'],
    'incident'    => ['index', 'show', 'newIncident', 'addIncident', 'search', 'updateForm', 'update', 'deleteConfirm', 'delete'],
    'requirement' => ['index', 'newRequirement', 'addRequirement', 'search', 'updateForm', 'update', 'deleteConfirm', 'delete'],
);

function call($controller, $action)
{
    require_once("controllers/" . $controller . "_controller.php");
    switch ($controller) {
        case "pages":
            require_once("models/dashboardModel.php");
            require_once("models/incidentModel.php");
            $controller_obj = new PagesController();
            break;
        case "report":
            require_once("models/reportModel.php");
            require_once("models/baseStaffModel.php");
            require_once("models/dispatchTeamModel.php");
            require_once("models/requirementModel.php");
            $controller_obj = new ReportController();
            break;
        case "incident":
            require_once("models/incidentModel.php");
            require_once("models/baseStaffModel.php");
            require_once("models/callerModel.php");
            $controller_obj = new IncidentController();
            break;
        case "requirement":
            require_once("models/requirementModel.php");
            $controller_obj = new RequirementController();
            break;
    }
    $controller_obj->{$action}();
}

if (array_key_exists($controller, $controllers)) {          // Check controller
    if (in_array($action, $controllers[$controller])) {     // Check action in controller
        call($controller, $action);
    } else {
        call('pages', 'error');
    }
} else {
    call('pages', 'error');
}
?>
