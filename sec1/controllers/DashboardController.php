<?php
/**
 * Controller หน้าสรุป (Dashboard)
 * ดึงข้อมูลจาก Report แล้วส่งให้ view views/dashboard/index.php แสดงเป็นตัวเลข กราฟ และตาราง
 */
class DashboardController extends Controller
{
    // index: ไม่รับค่าจากผู้ใช้ แค่รวบรวมข้อมูลสรุปทั้งหมดไป render
    public function index(): void
    {
        $r = new Report();
        $this->render('dashboard/index', [
            'title'      => 'ภาพรวม',
            'totals'     => $r->totals(),
            'stock'      => $r->stockByCategory(),
            'dispatched' => $r->dispatchedByCategory(),
            'low'        => $r->lowStock(low_stock_threshold()),
            'lowThreshold' => low_stock_threshold(),
            'recent'     => $r->recentDispatches(),
        ]);
    }
}
