<?php
/**
 * MedLink Analytics LLC — Employee Registration Form Handler
 * File: public_html/admin/submit.php
 */

ob_start();
header('Content-Type: application/json');

// Allow POST — if Hostinger redirected and stripped POST body, fail gracefully
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    if (empty($_POST) && empty($_FILES)) {
        http_response_code(405);
        ob_end_clean();
        echo json_encode(['success' => false, 'message' => 'Method not allowed. The request was not a POST. Check for server-side redirects on submit.php.']);
        exit;
    }
}

// Debug log
$debugLog = __DIR__ . '/submit_debug.log';
$log = [];
$log[] = '=== ' . date('Y-m-d H:i:s') . ' ===';
$log[] = 'POST keys: ' . implode(', ', array_keys($_POST));
$log[] = 'FILES keys: ' . implode(', ', array_keys($_FILES));
$log[] = 'fullName: ' . ($_POST['fullName'] ?? 'NOT SET');
file_put_contents($debugLog, implode("\n", $log) . "\n\n", FILE_APPEND);

$to       = 'hr@medlinkanalytics.com';
$cc       = 'medlinkanalytics.llc@gmail.com';
$from     = 'noreply@medlinkanalytics.com';
$fromName = 'MedLink Analytics HR System';

function clean($key) {
    $val = trim($_POST[$key] ?? '');
    return $val !== '' ? htmlspecialchars($val, ENT_QUOTES, 'UTF-8') : '—';
}

function row($label, $value) {
    return "<tr>
      <td style='padding:8px 14px;font-weight:600;color:#444;background:#f3f6fc;border:1px solid #dde3f0;width:38%;font-size:13px;vertical-align:top;'>{$label}</td>
      <td style='padding:8px 14px;color:#1a1a2e;border:1px solid #dde3f0;font-size:13px;'>{$value}</td>
    </tr>";
}

function section($title) {
    return "<tr><td colspan='2' style='background:#0066cc;color:#fff;padding:10px 14px;font-weight:700;font-size:13px;letter-spacing:.5px;text-transform:uppercase;'>{$title}</td></tr>";
}

$name = clean('fullName');
$date = date('l, F j, Y \a\t g:i A');

$body = '<!DOCTYPE html><html><head><meta charset="UTF-8"></head>
<body style="font-family:Arial,sans-serif;background:#f0f4fc;margin:0;padding:20px;">
<div style="max-width:700px;margin:0 auto;background:#fff;border-radius:10px;box-shadow:0 4px 20px rgba(0,102,204,.15);overflow:hidden;">
<div style="background:#0066cc;padding:28px 32px;text-align:center;">
  <h1 style="color:#fff;margin:0;font-size:20px;letter-spacing:1px;">MEDLINK ANALYTICS LLC</h1>
  <p style="color:#b3d4ff;margin:6px 0 0;font-size:13px;">Employee Registration Submission</p>
</div>
<div style="background:#e8f0fb;padding:14px 24px;font-size:13px;color:#444;">
  <strong>Submitted:</strong> ' . $date . ' &nbsp;|&nbsp; <strong>Employee:</strong> ' . $name . '
</div>
<div style="padding:24px;"><table style="width:100%;border-collapse:collapse;">';

$body .= section('1. Personal Details');
$body .= row('Full Name',              clean('fullName'));
$body .= row("Father's Name",          clean('fatherName'));
$body .= row('CNIC / B-Form',          clean('cnic'));
$body .= row('Date of Birth',          clean('dob'));
$body .= row('Gender',                 clean('gender'));
$body .= row('Nationality',            clean('nationality'));
$body .= row('Permanent Address',      clean('permAddress'));
$body .= row('City',                   clean('city'));
$body .= row('Domicile Province',      clean('domProvince'));
$body .= row('Domicile District',      clean('domDistrict'));
$body .= row('Tehsil',                 clean('tehsil'));
$body .= row('Belonging Area',         clean('area'));
$body .= row('Postal Address',         clean('postalAddress'));
$body .= row('Postal City',            clean('postalCity'));
$body .= row('Phone',                  clean('phone'));
$body .= row('WhatsApp',               clean('whatsapp'));
$body .= row('Email',                  clean('email'));
$body .= row('Religion',               clean('religion'));
$body .= row('Marital Status',         clean('marital'));
$body .= row('Disability',             clean('disability'));
$body .= row('Blood Group',            clean('bloodGroup'));
$body .= row('Height',                 clean('height'));
$body .= row('Weight',                 clean('weight'));
$body .= row('Govt. Employee',         clean('govtEmployee'));
$body .= row('Retired Govt. Employee', clean('retiredGovt'));

$body .= section('2. Emergency Contact');
$body .= row('Contact Name', clean('emergencyName'));
$body .= row('Relationship', clean('emergencyRel'));
$body .= row('Phone',        clean('emergencyPhone'));

$body .= section('3. Academic Details');
$body .= row('Highest Qualification', clean('qualification'));
$body .= row('Field / Major',         clean('major'));
$body .= row('Institution',           clean('institution'));
$body .= row('Year of Graduation',    clean('gradYear'));
$body .= row('CGPA / Percentage',     clean('cgpa'));
$body .= row('Certifications',        clean('certs'));

$body .= section('4. Work Experience');
$body .= row('Previous Employer',  clean('prevEmployer'));
$body .= row('Previous Job Title', clean('prevTitle'));
$body .= row('Employment Period',  clean('empPeriod'));
$body .= row('Reason for Leaving', clean('leaveReason'));
$body .= row('Total Experience',   clean('totalExp'));

$body .= section('5. Employment Details');
$body .= row('Job Title / Designation', clean('jobTitle'));
$body .= row('Department',              clean('department'));
$body .= row('Employment Type',         clean('empType'));
$body .= row('Start Date',              clean('startDate'));
$body .= row('Agreed Salary',           clean('salary'));
$body .= row('Reporting Manager',       clean('manager'));

$body .= section('6. Bank / Payment Details');
$body .= row('Bank Name',          clean('bankName'));
$body .= row('Account Title',      clean('accountTitle'));
$body .= row('Account No. / IBAN', clean('accountNum'));

$body .= section('7 & 8. Agreement & Signatures');
$body .= row('Agreement Accepted',   clean('agreeCheck'));
$body .= row('Employee Print Name',  clean('empPrintName'));
$body .= row('Employee Date',        clean('empSigDate'));
$body .= row('Employee Designation', clean('empSigTitle'));
$body .= row('Company Signatory',    clean('ceoPrintName') . ' — ' . clean('ceoSigTitle'));
$body .= row('Company Date',         clean('ceoSigDate'));

$body .= '</table></div>
<div style="background:#fff8e1;border-top:1px solid #f0c040;padding:14px 24px;font-size:13px;color:#666;">
  📎 <strong>Attachments:</strong> Profile photo, CNIC front &amp; back, and employee signature are attached below.
</div>
<div style="background:#f3f6fc;padding:16px 24px;text-align:center;font-size:12px;color:#888;border-top:1px solid #dde3f0;">
  MedLink Analytics LLC &nbsp;|&nbsp; hr@medlinkanalytics.com &nbsp;|&nbsp; Automated HR system email.
</div>
</div></body></html>';

// Attachments
$fileFields = [
    'profilePhoto' => 'Profile_Photo',
    'cnicFront'    => 'CNIC_Front',
    'cnicBack'     => 'CNIC_Back',
    'degreeUpload' => 'Latest_Degree',
    'resumeUpload' => 'Resume_CV',
    'empSignature' => 'Employee_Signature',
];

$attachments = [];
foreach ($fileFields as $field => $label) {
    if (isset($_FILES[$field]) && $_FILES[$field]['error'] === UPLOAD_ERR_OK && is_uploaded_file($_FILES[$field]['tmp_name'])) {
        $tmp      = $_FILES[$field]['tmp_name'];
        $origName = preg_replace('/[^a-zA-Z0-9._-]/', '_', basename($_FILES[$field]['name']));
        $mime     = mime_content_type($tmp) ?: 'application/octet-stream';
        $data     = base64_encode(file_get_contents($tmp));
        $attachments[] = ['filename' => $label . '_' . $origName, 'mime' => $mime, 'data' => $data];
        $log[] = "Attached: {$label} ({$origName})";
    } else {
        $log[] = "No file: {$field} (error: " . ($_FILES[$field]['error'] ?? 'not set') . ")";
    }
}
file_put_contents($debugLog, implode("\n", $log) . "\n\n", FILE_APPEND);

// Build MIME
$boundary = '----=_MedLink_' . md5(uniqid(mt_rand(), true));
$subject  = '=?UTF-8?B?' . base64_encode("[MedLink] Employee Registration — $name") . '?=';

$headers  = "From: =?UTF-8?B?" . base64_encode($fromName) . "?= <{$from}>\r\n";
$headers .= "Reply-To: {$from}\r\n";
$headers .= "Cc: {$cc}\r\n";
$headers .= "MIME-Version: 1.0\r\n";
$headers .= "Content-Type: multipart/mixed; boundary=\"{$boundary}\"\r\n";
$headers .= "X-Mailer: MedLink-HR/2.0\r\n";

$message  = "--{$boundary}\r\n";
$message .= "Content-Type: text/html; charset=UTF-8\r\n";
$message .= "Content-Transfer-Encoding: base64\r\n\r\n";
$message .= chunk_split(base64_encode($body)) . "\r\n";

foreach ($attachments as $att) {
    $message .= "--{$boundary}\r\n";
    $message .= "Content-Type: {$att['mime']}; name=\"{$att['filename']}\"\r\n";
    $message .= "Content-Transfer-Encoding: base64\r\n";
    $message .= "Content-Disposition: attachment; filename=\"{$att['filename']}\"\r\n\r\n";
    $message .= chunk_split($att['data']) . "\r\n";
}
$message .= "--{$boundary}--";

$sent = mail($to, $subject, $message, $headers);
ob_end_clean();

if ($sent) {
    echo json_encode(['success' => true, 'message' => 'Submitted successfully.']);
} else {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'mail() failed. Check submit_debug.log on server.']);
}
