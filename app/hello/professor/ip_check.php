<?php
// IP Restriction Check for take_attendance.php
// Only allow access from specific IP: 196.203.13.37

function checkIPRestriction() {
    // Get client IP address
    $clientIP = $_SERVER['REMOTE_ADDR'];

    // Check X-Forwarded-For header (for proxies)
    if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ips = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
        $clientIP = trim($ips[0]);
    }

    // Allowed IP for attendance access
    $allowedIP = '196.203.13.37';

    // Check if IP matches allowed address
    if ($clientIP !== $allowedIP) {
        http_response_code(403);
        die('<h1>Access Denied</h1><p>You must access this page from the authorized location (196.203.13.37) to take attendance.</p><p>Your IP: ' . htmlspecialchars($clientIP) . '</p>');
    }
}

// Call this at the top of take_attendance.php
checkIPRestriction();   
?>