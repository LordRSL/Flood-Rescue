<?php
class PagesController
{
    // หน้าแรก = dashboard
    public function home()
    {
        $totals = Dashboard::totals();
        $status = Dashboard::statusCounts();
        $usage  = Dashboard::requirementUsage();
        $open   = Dashboard::openIncidents(5);
        $recent = Dashboard::recentReports(5);
        require_once('views/pages/home.php');
    }

    public function error()
    {
        $message = 'ไม่พบหน้าที่ต้องการ';
        require_once('views/pages/error.php');
    }
}
