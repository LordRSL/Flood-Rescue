<?php
require_once("models/dashboardModel.php");
require_once("models/callerModel.php");
require_once("models/baseStaffModel.php");
require_once("models/operatingBaseModel.php");

class PagesController
{
    public function home() {
        $totals        = Dashboard::getTotals();
        $status_list   = Dashboard::getCallersByStatus();
        $base_list     = Dashboard::getPerBase();
        $last_callers  = Dashboard::getLatestCallers();
        $last_staff    = Dashboard::getLatestStaff();
        require_once("views/pages/home.php");
    }
    public function error() {
        require_once("views/pages/error.php");
    }
}
?>
