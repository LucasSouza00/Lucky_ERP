<?php

class Controller {
    
    protected function redirect(string $rota, int $statusCode = 302): void {
        $urlDestinho = '/' . ltrim($rota, '/');

        header("Location: {$urlDestinho}", true, $statusCode);
        exit;
    }
}