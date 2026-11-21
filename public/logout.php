<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../services/AuthService.php';

(new AuthService())->logout();
header('Location: ' . BASE_URL . '/index.php');
exit;