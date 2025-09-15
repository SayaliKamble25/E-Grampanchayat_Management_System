<?php
header('Content-Type: application/json');
require_once '../includes/functions.php';

$gp = new GrampanchayatSystem();

// Check login
if (!$gp->isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

if ($_POST) {
    $family_id = $_POST['family_id'] ?? '';
    $tax_type = $_POST['tax_type'] ?? '';
    $year = $_POST['year'] ?? '';
    
    if (empty($family_id) || empty($tax_type) || empty($year)) {
        echo json_encode(['success' => false, 'message' => 'Required parameters missing']);
        exit;
    }
    
    $result = $gp->payTax($family_id, $tax_type, $year);
    
    if ($result) {
        echo json_encode(['success' => true, 'message' => 'Tax paid successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update tax payment']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>