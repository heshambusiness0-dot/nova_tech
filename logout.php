<?php
require_once __DIR__ . '/includes/auth.php';

logoutUser();
header('Location: /final_project_onsite/');
exit;
