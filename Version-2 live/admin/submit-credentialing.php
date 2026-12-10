<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}

// Get form data
$providerName = trim($_POST['providerName'] ?? '');
$individualNpi = trim($_POST['individualNpi'] ?? '');
$providerCell = trim($_POST['providerCell'] ?? '');
$providerEmail = trim($_POST['providerEmail'] ?? '');
$practiceName = trim($_POST['practiceName'] ?? '');
$practiceNpi = trim($_POST['practiceNpi'] ?? '');
$practiceEin = trim($_POST['practiceEin'] ?? '');
$serviceAddress = trim($_POST['serviceAddress'] ?? '');
$serviceAddress2 = trim($_POST['serviceAddress2'] ?? '');
$mailingAddress = trim($_POST['mailingAddress'] ?? '');
$billingAddress = trim($_POST['billingAddress'] ?? '');
$billingAddress2 = trim($_POST['billingAddress2'] ?? '');
$practicePhone = trim($_POST['practicePhone'] ?? '');
$practiceFax = trim($_POST['practiceFax'] ?? '');
$caqhUser = trim($_POST['caqhUser'] ?? '');
$caqhPass = trim($_POST['caqhPass'] ?? '');
$nppesUser = trim($_POST['nppesUser'] ?? '');
$nppesPass = trim($_POST['nppesPass'] ?? '');
$providerTypes = isset($_POST['providerTypes']) ? json_decode($_POST['providerTypes'], true) : [];
$selectedInsurances = isset($_POST['selectedInsurances']) ? json_decode($_POST['selectedInsurances'], true) : [];

if (empty($providerName)) {
    echo json_encode(['success' => false, 'message' => 'Provider Name is required.']);
    exit;
}

if (empty($providerEmail)) {
    echo json_encode(['success' => false, 'message' => 'Provider Email is required.']);
    exit;
}

// Handle file uploads
$uploadedFiles = [];
$uploadDir = __DIR__ . '/uploads/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

// FIX 1: Added 'file_w9_form' to the list
$documentLabels = [
    'file_irs_letter' => 'IRS Letter',
    'file_state_license' => 'State License',
    'file_degree_diploma' => 'Degree/Diploma',
    'file_voided_check' => 'Voided Check',
    'file_malpractice_coi' => 'Malpractice COI',
    'file_resume' => 'Resume',
    'file_board_cert' => 'Board Certification',
    'file_dea_cert' => 'DEA Certification',
    'file_signature' => 'Signature',
    'file_w9_form' => 'W-9 Form'
];

$filePaths = [];
foreach ($documentLabels as $fieldName => $label) {
    if (isset($_FILES[$fieldName]) && $_FILES[$fieldName]['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES[$fieldName];
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $newFilename = date('Ymd_His') . '_' . preg_replace('/[^a-zA-Z0-9]/', '_', $label) . '.' . $extension;
        $destination = $uploadDir . $newFilename;
        
        if (move_uploaded_file($file['tmp_name'], $destination)) {
            $uploadedFiles[] = $label . ': ' . $file['name'];
            $filePaths[$fieldName] = $destination;
        }
    }
}

// Build HTML email
$htmlMessage = '
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: "Segoe UI", Arial, sans-serif; background: #f4f8fc; padding: 20px; margin: 0; }
        .container { max-width: 800px; margin: 0 auto; background: white; border-radius: 16px; padding: 30px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); }
        .header { text-align: center; padding-bottom: 20px; border-bottom: 3px solid #1a6bc4; margin-bottom: 25px; }
        .header h1 { color: #0b2b4a; font-size: 24px; margin: 0; }
        .header .subtitle { color: #4a6a8a; font-size: 14px; margin-top: 5px; }
        .section { margin-bottom: 20px; }
        .section-title { font-size: 16px; font-weight: 600; color: #0b2b4a; border-left: 4px solid #1a6bc4; padding-left: 12px; margin-bottom: 12px; background: #f0f5fe; padding: 8px 12px; border-radius: 4px; }
        .field-row { display: flex; padding: 6px 0; border-bottom: 1px solid #eef2f7; }
        .field-label { font-weight: 500; color: #4a5a72; width: 160px; flex-shrink: 0; }
        .field-value { color: #0b2b4a; }
        .badge { display: inline-block; background: #d4edda; color: #155724; padding: 2px 12px; border-radius: 20px; font-size: 12px; margin: 2px 4px; }
        .insurance-list { columns: 2; column-gap: 30px; padding: 10px 0; }
        .insurance-item { padding: 4px 0; color: #0b2b4a; }
        .insurance-item:before { content: "✓ "; color: #28a745; font-weight: bold; }
        .footer { margin-top: 30px; padding-top: 20px; border-top: 2px solid #eef2f7; text-align: center; color: #7a8ba3; font-size: 13px; }
        .footer .highlight { color: #1a6bc4; font-weight: 600; }
        .doc-list { padding-left: 20px; }
        .doc-list li { padding: 4px 0; color: #0b2b4a; }
        .file-attachment { background: #f8fafd; padding: 8px 12px; border-radius: 6px; margin: 4px 0; border-left: 3px solid #1a6bc4; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📋 Credentialing &amp; Recredentialing Checklist</h1>
            <div class="subtitle">Submitted on ' . date('F d, Y') . ' at ' . date('h:i A') . '</div>
        </div>

        <div class="section">
            <div class="section-title">Provider Type</div>
            <div>' . (count($providerTypes) ? implode(' ', array_map(function($t) { return '<span class="badge">' . htmlspecialchars($t) . '</span>'; }, $providerTypes)) : '<span style="color: #999;">None selected</span>') . '</div>
        </div>

        <div class="section">
            <div class="section-title">Provider Information</div>
            <div class="field-row"><span class="field-label">Provider Name:</span><span class="field-value">' . htmlspecialchars($providerName) . '</span></div>
            <div class="field-row"><span class="field-label">Individual NPI:</span><span class="field-value">' . htmlspecialchars($individualNpi) . '</span></div>
            <div class="field-row"><span class="field-label">Provider Cell:</span><span class="field-value">' . htmlspecialchars($providerCell) . '</span></div>
            <div class="field-row"><span class="field-label">Provider Email:</span><span class="field-value">' . htmlspecialchars($providerEmail) . '</span></div>
        </div>

        <div class="section">
            <div class="section-title">Business Information</div>
            <div class="field-row"><span class="field-label">Practice Name:</span><span class="field-value">' . htmlspecialchars($practiceName) . '</span></div>
            <div class="field-row"><span class="field-label">Practice NPI:</span><span class="field-value">' . htmlspecialchars($practiceNpi) . '</span></div>
            <div class="field-row"><span class="field-label">Practice EIN:</span><span class="field-value">' . htmlspecialchars($practiceEin) . '</span></div>
            <div class="field-row"><span class="field-label">Service Address:</span><span class="field-value">' . htmlspecialchars($serviceAddress . ' ' . $serviceAddress2) . '</span></div>
            <div class="field-row"><span class="field-label">Mailing Address:</span><span class="field-value">' . htmlspecialchars($mailingAddress) . '</span></div>
            <div class="field-row"><span class="field-label">Billing Address:</span><span class="field-value">' . htmlspecialchars($billingAddress . ' ' . $billingAddress2) . '</span></div>
            <div class="field-row"><span class="field-label">Practice Phone:</span><span class="field-value">' . htmlspecialchars($practicePhone) . '</span></div>
            <div class="field-row"><span class="field-label">Practice Fax:</span><span class="field-value">' . htmlspecialchars($practiceFax) . '</span></div>
        </div>

        <div class="section">
            <div class="section-title">Portal Credentials</div>
            <div class="field-row"><span class="field-label">CAQH Username:</span><span class="field-value">' . htmlspecialchars($caqhUser) . '</span></div>
            <div class="field-row"><span class="field-label">CAQH Password:</span><span class="field-value">' . htmlspecialchars($caqhPass) . '</span></div>
            <div class="field-row"><span class="field-label">NPPES/PECOS Username:</span><span class="field-value">' . htmlspecialchars($nppesUser) . '</span></div>
            <div class="field-row"><span class="field-label">NPPES/PECOS Password:</span><span class="field-value">' . htmlspecialchars($nppesPass) . '</span></div>
        </div>

        <div class="section">
            <div class="section-title">📎 Uploaded Documents</div>';
            
if (count($uploadedFiles)) {
    $htmlMessage .= '<ul class="doc-list">';
    foreach ($uploadedFiles as $file) {
        $htmlMessage .= '<li class="file-attachment">📄 ' . htmlspecialchars($file) . '</li>';
    }
    $htmlMessage .= '</ul>';
} else {
    $htmlMessage .= '<p style="color: #999;">No documents uploaded</p>';
}

$htmlMessage .= '
        </div>

        <div class="section">
            <div class="section-title">Selected Insurances</div>
            <div class="insurance-list">';
if (count($selectedInsurances)) {
    foreach ($selectedInsurances as $ins) {
        $htmlMessage .= '<div class="insurance-item">' . htmlspecialchars($ins) . '</div>';
    }
} else {
    $htmlMessage .= '<div style="color: #999;">No insurance selected</div>';
}
$htmlMessage .= '</div>
        </div>

        <div class="footer">
            <p>This submission was sent through the MedLink Analytics Credentialing Portal</p>
            <p><span class="highlight">MedLink Analytics</span> • Professional Credentialing Services</p>
        </div>
    </div>
</body>
</html>';

// Plain text version
$plainMessage = "CREDENTIALING & RECREDENTIALING CHECKLIST\n";
$plainMessage .= "============================================\n\n";
$plainMessage .= "Submitted on: " . date('Y-m-d H:i:s') . "\n\n";
$plainMessage .= "PROVIDER TYPE: " . (count($providerTypes) ? implode(', ', $providerTypes) : 'None') . "\n\n";
$plainMessage .= "--- PROVIDER INFORMATION ---\n";
$plainMessage .= "Provider Name: " . $providerName . "\n";
$plainMessage .= "Individual NPI: " . $individualNpi . "\n";
$plainMessage .= "Provider Cell: " . $providerCell . "\n";
$plainMessage .= "Provider Email: " . $providerEmail . "\n\n";
$plainMessage .= "--- BUSINESS INFORMATION ---\n";
$plainMessage .= "Practice Name: " . $practiceName . "\n";
$plainMessage .= "Practice NPI: " . $practiceNpi . "\n";
$plainMessage .= "Practice EIN: " . $practiceEin . "\n";
$plainMessage .= "Service Address: " . $serviceAddress . " " . $serviceAddress2 . "\n";
$plainMessage .= "Mailing Address: " . $mailingAddress . "\n";
$plainMessage .= "Billing Address: " . $billingAddress . " " . $billingAddress2 . "\n";
$plainMessage .= "Practice Phone: " . $practicePhone . "\n";
$plainMessage .= "Practice Fax: " . $practiceFax . "\n\n";
$plainMessage .= "--- PORTAL CREDENTIALS ---\n";
$plainMessage .= "CAQH Username: " . $caqhUser . "\n";
$plainMessage .= "CAQH Password: " . $caqhPass . "\n";
$plainMessage .= "NPPES/PECOS Username: " . $nppesUser . "\n";
$plainMessage .= "NPPES/PECOS Password: " . $nppesPass . "\n\n";
$plainMessage .= "--- UPLOADED DOCUMENTS ---\n";
if (count($uploadedFiles)) {
    foreach ($uploadedFiles as $file) {
        $plainMessage .= "• " . $file . "\n";
    }
} else {
    $plainMessage .= "No documents uploaded\n";
}
$plainMessage .= "\n--- SELECTED INSURANCES (" . count($selectedInsurances) . ") ---\n";
foreach ($selectedInsurances as $i => $ins) {
    $plainMessage .= ($i+1) . ". " . $ins . "\n";
}

// Email setup with attachments
$to = "contact@digitaloxsolution.com";
$subject = "Credentialing Checklist Submission - " . $providerName;

// Boundary for multipart email with attachments
$boundary = md5(time());
$boundaryAlt = md5(time() . 'alt');

// Headers
$headers = "From: MedLink Portal <noreply@medlinkanalytics.com>\r\n";
$headers .= "Reply-To: " . ($providerEmail ?: "contact@digitaloxsolution.com") . "\r\n";
$headers .= "MIME-Version: 1.0\r\n";
$headers .= "Content-Type: multipart/mixed; boundary=\"" . $boundary . "\"\r\n";

// Build email body
$emailBody = "--" . $boundary . "\r\n";
$emailBody .= "Content-Type: multipart/alternative; boundary=\"" . $boundaryAlt . "\"\r\n\r\n";

// Alternative part (plain text)
$emailBody .= "--" . $boundaryAlt . "\r\n";
$emailBody .= "Content-Type: text/plain; charset=UTF-8\r\n";
$emailBody .= "Content-Transfer-Encoding: 7bit\r\n\r\n";
$emailBody .= $plainMessage . "\r\n\r\n";

// Alternative part (HTML)
$emailBody .= "--" . $boundaryAlt . "\r\n";
$emailBody .= "Content-Type: text/html; charset=UTF-8\r\n";
$emailBody .= "Content-Transfer-Encoding: 7bit\r\n\r\n";
$emailBody .= $htmlMessage . "\r\n\r\n";
$emailBody .= "--" . $boundaryAlt . "--\r\n";

// Attach files
foreach ($filePaths as $fieldName => $filePath) {
    if (file_exists($filePath)) {
        $fileContent = file_get_contents($filePath);
        $fileName = basename($filePath);
        $fileMime = mime_content_type($filePath) ?: 'application/octet-stream';
        
        $emailBody .= "--" . $boundary . "\r\n";
        $emailBody .= "Content-Type: " . $fileMime . "; name=\"" . $fileName . "\"\r\n";
        $emailBody .= "Content-Disposition: attachment; filename=\"" . $fileName . "\"\r\n";
        $emailBody .= "Content-Transfer-Encoding: base64\r\n\r\n";
        $emailBody .= chunk_split(base64_encode($fileContent)) . "\r\n";
    }
}

$emailBody .= "--" . $boundary . "--";

// Send email
$mailSent = false;
$mailError = '';

try {
    $mailSent = mail($to, $subject, $emailBody, $headers);
    if (!$mailSent) {
        $mailError = 'Mail function returned false. Check server mail configuration.';
    }
} catch (Exception $e) {
    $mailError = $e->getMessage();
}

if ($mailSent) {
    echo json_encode([
        'success' => true, 
        'message' => 'Form submitted successfully! Email with attachments sent to contact@digitaloxsolution.com'
    ]);
} else {
    error_log("Credentialing form email failed: " . $mailError);
    echo json_encode([
        'success' => false, 
        'message' => 'Failed to send email. Error: ' . $mailError
    ]);
}
?>