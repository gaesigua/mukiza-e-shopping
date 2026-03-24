<?php
require_once __DIR__ . '/../includes/auth.php';

$_SESSION = [];
session_destroy();

session_start();
setFlash('success', 'You have logged out.');
redirect('/mukiza-e-shopping/auth/login.php');
