<?php
function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

/** URL แบบดิบ (ใช้กับ header Location) */
function url(string $c = 'home', string $a = 'index', array $p = []): string {
    return 'index.php?' . http_build_query(['c' => $c, 'a' => $a] + $p);
}
/** URL ที่ escape แล้ว (ใช้ใน HTML) */
function u(string $c = 'home', string $a = 'index', array $p = []): string { return e(url($c, $a, $p)); }

function flash(?string $msg = null, string $type = 'ok'): ?array {
    if ($msg !== null) { $_SESSION['flash'] = ['msg' => $msg, 'type' => $type]; return null; }
    $f = $_SESSION['flash'] ?? null; unset($_SESSION['flash']); return $f;
}

function csrf_token(): string { return $_SESSION['csrf'] ??= bin2hex(random_bytes(16)); }
function csrf_field(): string { return '<input type="hidden" name="_csrf" value="' . csrf_token() . '">'; }
function csrf_ok(): bool { return hash_equals($_SESSION['csrf'] ?? '', (string)($_POST['_csrf'] ?? '')); }

/** รหัสแสดงผลตามดีไซน์ เช่น T001, F001, BAS-001, Di-001, INC-001 */
function code(string $prefix, int $id, int $pad = 3): string { return $prefix . str_pad((string)$id, $pad, '0', STR_PAD_LEFT); }

function badge(bool $busy): string {
    return $busy ? '<span class="badge busy">กำลังปฏิบัติงาน</span>' : '<span class="badge ready">พร้อม</span>';
}

function icon(string $name, int $s = 22): string {
    static $p = [
        'search'   => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
        'trash'    => '<path d="M3 6h18M8 6V4h8v2M6 6l1 14h10l1-14M10 10v7M14 10v7"/>',
        'user'     => '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4.4 3.6-7 8-7s8 2.6 8 7"/>',
        'users'    => '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c0-3.6 2.9-6 6.5-6s6.5 2.4 6.5 6"/><circle cx="17" cy="9" r="2.8"/><path d="M17 14c2.8.2 4.5 2.2 4.5 5"/>',
        'truck'    => '<path d="M2 6h11v10H2zM13 9h4l4 4v3h-8"/><circle cx="7" cy="18" r="2"/><circle cx="17" cy="18" r="2"/>',
        'mail'     => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
        'alert'    => '<path d="M12 3 2 20h20z"/><path d="M12 10v4M12 17v.5"/>',
        'pulse'    => '<path d="M12 20s-8-5-8-11a4.5 4.5 0 0 1 8-2.5A4.5 4.5 0 0 1 20 9c0 6-8 11-8 11z"/><path d="M6 12h3l1.5-3 3 6 1.5-3h3"/>',
        'radio'    => '<circle cx="12" cy="12" r="2"/><path d="M8 8a5.6 5.6 0 0 0 0 8M16 8a5.6 5.6 0 0 1 0 8M5 5a10 10 0 0 0 0 14M19 5a10 10 0 0 1 0 14"/>',
        'plus'     => '<path d="M12 5v14M5 12h14"/>',
        'userplus' => '<circle cx="9" cy="8" r="4"/><path d="M2 21c0-4 3-6.5 7-6.5M19 8v6M16 11h6"/>',
        'chevron'  => '<path d="m9 6 6 6-6 6"/>',
        'eye'      => '<path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>',
        'menu'     => '<path d="M4 6h16M4 12h16M4 18h16"/>',
    ];
    return '<svg width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . ($p[$name] ?? '') . '</svg>';
}

function team_icon(?string $type): string {
    return match ($type) {
        'ทีมแพทย์'          => icon('pulse', 26),
        'ทีมกู้ภัย'         => icon('radio', 26),
        'ทีมสำรวจหน้างาน'   => icon('eye', 26),
        'ทีมลำเลียงสิ่งของ' => icon('truck', 26),
        default             => icon('users', 26),
    };
}

function pill(string $text, string $cls): string { return '<span class="badge ' . e($cls) . '">' . e($text) . '</span>'; }

/** ป้ายสถานะใบสั่งการ (dispatch_Team.status) */
function dispatch_badge(string $s): string {
    static $m = ['ส่งออกแล้ว' => 'sent', 'กำลังเดินทาง' => 'travel', 'กำลังปฏิบัติงาน' => 'busy', 'เสร็จสิ้นภารกิจ' => 'ready', 'ยกเลิก' => 'off'];
    return pill($s, $m[$s] ?? 'off');
}
/** ป้ายสถานะเหตุการณ์ (incident.status) */
function incident_badge(?string $s): string {
    static $m = ['รอดำเนินการ' => 'sent', 'กำลังดำเนินการ' => 'busy', 'เสร็จสิ้น' => 'ready'];
    return pill((string)$s, $m[$s] ?? 'off');
}

function field_err(array $errors, string $k): string {
    return isset($errors[$k]) ? '<p class="err">' . e($errors[$k]) . '</p>' : '';
}

/** ป้ายสถานะของเหตุการณ์/ใบสั่งการ (เก็บที่ incident.status) */
function status_badge(string $status): string {
    $cls = match ($status) { 'เสร็จสิ้น' => 'ready', 'กำลังดำเนินการ' => 'busy', default => 'wait' };
    return '<span class="badge ' . $cls . '">' . e($status) . '</span>';
}

function fmt_dt(?string $dt): string { return $dt ? date('d/m/Y H:i', strtotime($dt)) : '—'; }
