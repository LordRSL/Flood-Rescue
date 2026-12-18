<?php
// ฟังก์ชันช่วยที่ใช้ร่วมกันใน View / Controller

// ป้องกัน XSS: ใช้ครอบทุกค่าที่นำไปแสดงใน HTML
function h($v)
{
    return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
}

// สร้างลิงก์แบบ ?controller=...&action=...
function url($controller, $action = 'index', $params = array())
{
    return '?' . http_build_query(array_merge(array('controller' => $controller, 'action' => $action), $params));
}

function status_class($status)
{
    switch ($status) {
        case 'รอดำเนินการ':    return 'wait';
        case 'กำลังดำเนินการ': return 'doing';
        case 'เสร็จสิ้น':       return 'done';
        default:               return '';
    }
}

function short($text, $len = 80)
{
    return mb_strimwidth((string) $text, 0, $len, '…', 'UTF-8');
}

// ตรวจว่า id อยู่ในรายการตัวเลือก (list ของ object ที่มี ->id)
function in_list($id, $list)
{
    foreach ($list as $o) {
        if ((string) $o->id === (string) $id) {
            return true;
        }
    }
    return false;
}

// คำค้นสำหรับ LIKE (ให้ % และ _ ที่ผู้ใช้พิมพ์เป็นตัวอักษรธรรมดา)
function like_key($key)
{
    return '%' . addcslashes($key, '%_\\') . '%';
}

// สร้าง <option> จากรายการ object ที่มี ->id และ ->name
function options_html($list, $selected, $placeholder = '-- เลือก --')
{
    $out = "<option value=''>" . h($placeholder) . "</option>";
    foreach ($list as $o) {
        $sel = ((string) $o->id === (string) $selected) ? " selected='selected'" : "";
        $out .= "<option value='" . h($o->id) . "'" . $sel . ">" . h($o->name) . "</option>";
    }
    return $out;
}
// ---------- Post/Redirect/Get : กันข้อมูลถูกบันทึกซ้ำเมื่อกด Refresh / Back ----------
function flash_set($message, $type = 'ok')
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        $_SESSION['flash'] = array('msg' => $message, 'type' => $type);
    }
}

function flash_get()
{
    if (session_status() !== PHP_SESSION_ACTIVE || !isset($_SESSION['flash'])) {
        return null;
    }
    $f = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $f;
}

// ส่งผู้ใช้ไปหน้าใหม่ด้วย GET (ทิ้ง output ที่ buffer ไว้ก่อน)
function redirect_to($controller, $action = 'index', $params = array())
{
    while (ob_get_level() > 0) {
        ob_end_clean();
    }
    header('Location: ' . basename($_SERVER['SCRIPT_NAME']) . url($controller, $action, $params));
    exit;
}

// token ใช้ได้ครั้งเดียวต่อฟอร์ม "เพิ่มข้อมูล" กันกดบันทึกซ้ำ / ส่งซ้ำ
function form_token()
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        return '';
    }
    if (!isset($_SESSION['form_tokens']) || !is_array($_SESSION['form_tokens'])) {
        $_SESSION['form_tokens'] = array();
    }
    $t = bin2hex(random_bytes(16));
    $_SESSION['form_tokens'][$t] = time();
    if (count($_SESSION['form_tokens']) > 30) {
        $_SESSION['form_tokens'] = array_slice($_SESSION['form_tokens'], -30, null, true);
    }
    return "<input type='hidden' name='form_token' value='" . $t . "'>";
}

function consume_token()
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        return true;   // ไม่มี session ใช้ตรวจ token ไม่ได้ ปล่อยผ่าน
    }
    $t = isset($_POST['form_token']) ? $_POST['form_token'] : '';
    if (is_string($t) && $t !== '' && isset($_SESSION['form_tokens'][$t])) {
        unset($_SESSION['form_tokens'][$t]);
        return true;
    }
    return false;
}
?>
