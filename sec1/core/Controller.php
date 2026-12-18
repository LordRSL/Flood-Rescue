<?php
/**
 * คลาสแม่ของทุก controller: รวมของที่ controller ทุกตัวใช้ร่วมกัน
 * - render()  แสดง view ภายใน layout
 * - post()    บังคับว่า action ที่แก้ข้อมูลต้องเป็น POST และผ่าน CSRF
 * - intParam()/intPost()  อ่านและตรวจค่าตัวเลขจาก URL / ฟอร์ม
 */
abstract class Controller
{
    // แสดง view ภายใน layout (ตัวแปรใน $data ใช้ใน view ได้โดยตรง)
    // render: ใส่ตัวแปรใน $data ให้ view ใช้ได้โดยตรง (เช่น $rows) แล้วโหลด layout ซึ่ง include view ที่เลือกอีกที
    protected function render(string $view, array $data = []): void
    {
        extract($data);
        $viewFile = __DIR__ . '/../views/' . $view . '.php';
        include __DIR__ . '/../views/layout/layout.php';
    }

    // แสดงหน้า "ยืนยันการลบ" (views/layout/confirm_delete.php)
    // $details = [ป้ายชื่อ => ค่า] แสดงรายละเอียดรายการที่จะลบ, $blocked = ข้อความเหตุผลที่ลบไม่ได้ (ถ้ามีจะไม่แสดงปุ่มยืนยัน)
    protected function renderConfirm(string $heading, array $details, string $deleteUrl, string $cancelUrl, string $note = '', string $blocked = ''): void
    {
        $this->render('layout/confirm_delete', [
            'title' => $heading, 'details' => $details, 'deleteUrl' => $deleteUrl,
            'cancelUrl' => $cancelUrl, 'note' => $note, 'blocked' => $blocked,
        ]);
    }

    // action ที่เปลี่ยนข้อมูลต้องเป็น POST และผ่านการตรวจ CSRF
    // ใช้ต้นทุก action ที่เปลี่ยนข้อมูล (store/update/delete): ไม่ใช่ POST = ปฏิเสธ, token ไม่ตรง = ปฏิเสธ
    protected function post(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('ต้องส่งแบบ POST');
        }
        csrf_verify();
    }

    // อ่านเลขจาก URL (GET) เช่น ?id=3 ไม่ใช่ตัวเลข = 0
    protected function intParam(string $key): int
    {
        return (int)($_GET[$key] ?? 0);
    }

    // จำนวนเต็มจากฟอร์ม คืน null ถ้าไม่ใช่ตัวเลขหรือต่ำกว่า $min
    // อ่านเลขจากฟอร์ม (POST) และตรวจขอบล่าง $min ถ้าไม่ใช่จำนวนเต็มหรือต่ำกว่า $min คืน null เพื่อให้ controller แจ้ง error
    protected function intPost(string $key, int $min): ?int
    {
        $v = filter_var($_POST[$key] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => $min]]);
        return $v === false ? null : $v;
    }
}
