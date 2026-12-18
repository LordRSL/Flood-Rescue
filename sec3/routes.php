<?php
$controllers = array(
    'pages'          => ['home', 'error'],
    'callers'        => ['index', 'search', 'show', 'addForm', 'add', 'updateForm', 'update', 'deleteConfirm', 'delete', 'deactivate'],
    'base_staff'     => ['index', 'search', 'show', 'addForm', 'add', 'updateForm', 'update', 'deleteConfirm', 'delete'],
    'operating_base' => ['index', 'search', 'show', 'addForm', 'add', 'updateForm', 'update', 'deleteConfirm', 'delete'],
    'caller_require' => ['index', 'search', 'addForm', 'add', 'updateForm', 'update', 'deleteConfirm', 'delete']
);

function call($controller, $action){
    require_once("controllers/".$controller."_controller.php");
    switch($controller)
    {
        case "pages": $controller_obj = new PagesController();
        break;
        case "callers": $controller_obj = new CallersController();
        break;
        case "base_staff": $controller_obj = new BaseStaffController();
        break;
        case "operating_base": $controller_obj = new OperatingBaseController();
        break;
        case "caller_require": $controller_obj = new CallerRequireController();
        break;
    }
    $controller_obj->{$action}();
}

if(array_key_exists($controller, $controllers))
{
    if(in_array($action, $controllers[$controller]))
    {
        call($controller, $action);
    }
    else call('pages', 'error');
}
else call('pages', 'error');

?>
