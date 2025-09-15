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
    $year = $_POST['year'] ?? '';
    
    if (empty($year) || !is_numeric($year)) {
        echo json_encode(['success' => false, 'message' => 'Valid year is required']);
        exit;
    }
    
    $created = $gp->generateTaxesForYear($year);
    
    if ($created !== false) {
        echo json_encode([
            'success' => true, 
            'created' => $created,
            'message' => "$created tax records created for year $year"
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to generate taxes']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>