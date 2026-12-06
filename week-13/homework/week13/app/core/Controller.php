<?php
namespace App\Core;
abstract class Controller {
    protected function view(string $template, array $data = []): void {
        extract($data, EXTR_SKIP);
        require dirname(__DIR__).'/views/layout.php';
    }
    protected function redirect(string $route, string $message): void {
        $_SESSION['flash']=$message;
        header('Location: '.url($route)); exit;
    }
    protected function id(): int {
        $id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);
        return $id ?: 0;
    }
    protected function notFound(): void { http_response_code(404); $this->view('not_found',['title'=>'Not found']); }
    protected function checkPost(): void {
        if (!hash_equals(csrf(), input($_POST,'csrf'))) { http_response_code(403); exit('Invalid form token. Reload the form.'); }
    }
}
