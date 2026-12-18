<?php
/**
 * กำหนดเกณฑ์เสบียงใกล้หมดเริ่มต้น 10 หน่วย หาก config กำหนด LOW_STOCK ไว้แล้วจะใช้ค่านั้น
 */
if (!defined('LOW_STOCK')) {
    define('LOW_STOCK', 10);
}

/** คืนค่าเกณฑ์เสบียงใกล้หมดที่ใช้ร่วมกันทั้ง Dashboard และหน้ารายการ */
function low_stock_threshold(): int
{
    return max(0, (int)LOW_STOCK);
}

/**
 * ฟังก์ชันช่วยที่ใช้ทั้งระบบ (เรียกได้จากทุก controller และ view)
 * แบ่งเป็น: ความปลอดภัย/เส้นทาง, ข้อความแจ้งเตือน, CSRF, จัดรูปแบบแสดงผล, รหัส/สถานะ, แบ่งหน้า, ไอคอน
 */
// escape ข้อความก่อนพิมพ์ลง HTML กันโจมตีแบบ XSS  (ทุกค่าที่แสดงในหน้าเว็บต้องผ่านฟังก์ชันนี้)
function e($v): string
{
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}

// สร้างลิงก์ภายในระบบ เช่น url('base_supply','edit',['id'=>3]) -> .../index.php?controller=base_supply&action=edit&id=3
function url(string $c, string $a = 'index', array $params = []): string
{
    $query = array_merge(['controller' => $c, 'action' => $a], $params);
    return BASE_URL . '/index.php?' . http_build_query($query);
}

// ส่งผู้ใช้ไปหน้าอื่น (ใช้หลังบันทึกสำเร็จ) แล้วหยุดการทำงานของสคริปต์ทันที
function redirect(string $to): void
{
    header('Location: ' . $to);
    exit;
}

// ข้อความแจ้งเตือนครั้งเดียว (flash): เก็บใน session แล้วแสดงในหน้าถัดไปครั้งเดียวก็หายไป type = success / error
function set_flash(string $type, string $msg): void
{
    $_SESSION['flash'] = ['type' => $type, 'msg' => $msg];
}

// อ่านข้อความ flash แล้วลบทิ้งทันที (layout เรียกใช้ตอนแสดงหน้า)
function get_flash(): ?array
{
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}

// พิมพ์ input ซ่อนที่ใส่ CSRF token ในทุกฟอร์ม POST
function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e($_SESSION['csrf']) . '">';
}

// ตรวจ token ที่ส่งมากับ POST ว่าตรงกับใน session ถ้าไม่ตรงปฏิเสธคำขอ (กันฟอร์มปลอมจากเว็บอื่น)
function csrf_verify(): void
{
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['_csrf'] ?? '')) {
        http_response_code(419);
        exit('คำขอหมดอายุ กรุณารีเฟรชหน้าแล้วลองใหม่');
    }
}

// แปลงวันเวลาเป็นรูปแบบไทย เช่น 3 พ.ย. 2569 16:38 (ปี พ.ศ.)
function fmt_date(?string $dt): string
{
    if (!$dt) return '-';
    $t = strtotime($dt);
    $months = ['', 'ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.', 'พ.ค.', 'มิ.ย.', 'ก.ค.', 'ส.ค.', 'ก.ย.', 'ต.ค.', 'พ.ย.', 'ธ.ค.'];
    return date('j', $t) . ' ' . $months[(int)date('n', $t)] . ' ' . ((int)date('Y', $t) + 543) . ' ' . date('H:i', $t);
}

// จัดตัวเลขให้มีจุลภาค เช่น 1200 -> 1,200
function fmt_int($n): string
{
    return number_format((int)$n);
}

// นับตัวอักษร UTF-8 โดยไม่ต้องพึ่ง extension mbstring
function str_len(string $s): int
{
    return (int)preg_match_all('/./us', $s);
}

// ---------- รหัสแสดงผล เช่น BS-001, OB-01 ----------
// สร้างรหัสแสดงผลจาก id เช่น code('BS', 5) -> BS-005 (ไม่ได้เก็บในฐานข้อมูล คำนวณตอนแสดง)
function code(string $prefix, $id, int $pad = 3): string
{
    return sprintf('%s-%0' . $pad . 'd', $prefix, (int)$id);
}

// กลับกัน: แปลงคำค้นที่เป็นรหัส เช่น 'BS-012' หรือ '12' เป็นเลข id 12 ใช้ให้ช่องค้นหาพิมพ์รหัสได้ (ไม่ตรงรูปแบบ = 0)
function code_to_id(string $q, string $prefix): int
{
    return preg_match('/^(?:' . preg_quote($prefix, '/') . '-?)?0*(\d+)$/i', trim($q), $m) ? (int)$m[1] : 0;
}

// สถานะของเสบียงคำนวณจากจำนวนคงเหลือ: <=0 หมด, <=LOW_STOCK ใกล้หมด, นอกนั้นพร้อมเบิก
function supply_status(int $qty): array
{
    if ($qty <= 0)         return ['key' => 'out', 'label' => 'หมด'];
    if ($qty <= low_stock_threshold()) return ['key' => 'low', 'label' => 'ใกล้หมด'];
    return ['key' => 'ok', 'label' => 'พร้อมเบิก'];
}

// ตัดข้อมูลทั้งหมดเป็นหน้าๆ (หน้าละ $per รายการ) คืน [แถวของหน้านี้, ข้อมูลหน้า เช่น total/page/pages/from/to]
function paginate(array $rows, int $page, int $per = 10): array
{
    $total = count($rows);
    $pages = max(1, (int)ceil($total / $per));
    $page  = min(max(1, $page), $pages);
    $from  = $total ? ($page - 1) * $per + 1 : 0;
    return [
        array_slice($rows, ($page - 1) * $per, $per),
        ['total' => $total, 'page' => $page, 'pages' => $pages, 'per' => $per,
         'from' => $from, 'to' => min($page * $per, $total)],
    ];
}

// ลิงก์หน้าอื่นโดยคงตัวกรองเดิมไว้
function page_url(int $p): string
{
    return BASE_URL . '/index.php?' . http_build_query(array_merge($_GET, ['page' => $p]));
}

// ไอคอน SVG แบบเส้น (ไม่ต้องพึ่งไลบรารีภายนอก)
function icon(string $name): string
{
    $paths = [
        'search'   => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
        'building' => '<path d="M4 21V8l8-5 8 5v13"/><path d="M9 21v-6h6v6M4 21h16M9 11h.01M15 11h.01"/>',
        'edit'     => '<path d="M4 20h4L19 9a2.1 2.1 0 0 0-3-3L5 17z"/><path d="m14 7 3 3"/>',
        'plus'     => '<path d="M12 5v14M5 12h14"/>',
        'left'     => '<path d="m14 6-6 6 6 6"/>',
        'right'    => '<path d="m10 6 6 6-6 6"/>',
        'trash'    => '<path d="M5 7h14M10 7V4h4v3m-8 0 1 13h10l1-13"/>',
    ];
    return '<svg class="ico" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" '
         . 'stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
         . ($paths[$name] ?? '') . '</svg>';
}
