<?php
require __DIR__.'/app/core/Security.php';
\App\Core\Security::configure();
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    http_response_code(403);
    exit('403 Forbidden: Submit forms through the public entry point.');
}
header('Location: public/index.php');
exit;
