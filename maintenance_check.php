<?php
require_once 'includes/functions.php';

// Check if maintenance mode is enabled
$maintenanceMode = getSetting('maintenance_mode', 0);

if ($maintenanceMode) {
    // Maintenance mode is on, redirect to maintenance page
    http_response_code(503);
    exit('MAINTENANCE_MODE_ACTIVE');
} else {
    // Maintenance mode is off, allow normal access
    exit('NORMAL_ACCESS');
}
?>
