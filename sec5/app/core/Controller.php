<?php
abstract class Controller {
    protected function render(string $view, array $data = []): void {
        extract($data);
        $flash = flash();
        ob_start();
        require APP . "/views/$view.php";
        $content = ob_get_clean();
        require APP . '/views/layout.php';
    }

    protected function redirect(string $c, string $a = 'index', array $p = []): never {
        header('Location: ' . url($c, $a, $p));
        exit;
    }

    /** อนุญาตเฉพาะ POST + CSRF token ที่ถูกต้อง */
    protected function post(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_ok()) {
            http_response_code(405);
            exit('Method / CSRF token ไม่ถูกต้อง');
        }
    }

    protected function notFound(): never {
        http_response_code(404);
        exit('ไม่พบข้อมูลที่ต้องการ');
    }

    protected function input(string $key): string { return trim((string)($_POST[$key] ?? '')); }

    /** ลบข้อมูลอย่างปลอดภัย: ถ้าติด FK จะแจ้งเตือนแทนที่จะ error */
    protected function tryDelete(callable $fn, string $okMsg): void {
        try {
            $fn();
            flash($okMsg);
        } catch (DomainException $e) {
            flash($e->getMessage(), 'err');
        } catch (PDOException $e) {
            flash(($e->errorInfo[0] ?? '') === '23000'
                ? 'ลบไม่ได้ เพราะมีข้อมูลอื่นอ้างอิงอยู่'
                : 'เกิดข้อผิดพลาดของฐานข้อมูล', 'err');
        }
    }
}
