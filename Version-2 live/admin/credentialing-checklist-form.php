<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Credentialing & Recredentialing Checklist - Digital Ox Solution LLC</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            font-family: 'Segoe UI', Roboto, Arial, sans-serif;
            background: #eef2f7;
            padding: 24px 16px;
            display: flex;
            justify-content: center;
        }
        .form-wrapper {
            max-width: 1000px;
            width: 100%;
            background: white;
            border-radius: 20px;
            box-shadow: 0 12px 30px rgba(0,0,0,0.08);
            padding: 30px 35px 40px;
            transition: all 0.2s;
        }
        @media (max-width: 700px) {
            .form-wrapper { padding: 20px 16px; }
        }
        .header-logo {
            text-align: center;
            margin-bottom: 12px;
        }
        .header-logo img {
            max-width: 80%;
            width: 100%;
            height: auto;
        }
        h1 {
            font-size: 22px;
            font-weight: 600;
            letter-spacing: 0.5px;
            color: #132D47; /* Navy Blue */
            text-align: center;
            margin: 6px 0 12px 0;
            border-bottom: 2px solid #e9edf4;
            padding-bottom: 18px;
        }
        .subtitle-tags {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px 40px;
            font-size: 13px;
            font-weight: 500;
            color: #0D7A3A; /* Emerald Green */
            background: #f0fdf4;
            padding: 10px 16px;
            border-radius: 60px;
            margin: 6px 0 22px 0;
        }
        .subtitle-tags span {
            background: white;
            padding: 4px 18px;
            border-radius: 40px;
            box-shadow: 0 1px 4px rgba(0,0,0,0.02);
            border: 1px solid #d1fae5;
        }
        .section-title {
            font-weight: 600;
            font-size: 16px;
            color: #132D47;
            margin: 28px 0 14px 0;
            border-left: 5px solid #0D7A3A;
            padding-left: 12px;
            background: #f8fafc;
            line-height: 1.4;
        }
        .checkbox-group {
            margin: 16px 0 8px 0;
        }
        .checkbox-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 8px 16px;
            background: #fafcff;
            padding: 16px 18px;
            border-radius: 16px;
            border: 1px solid #e2eaf5;
        }
        .checkbox-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            font-weight: 450;
        }
        .checkbox-item input[type="checkbox"] {
            width: 18px;
            height: 18px;
            accent-color: #0D7A3A;
            cursor: pointer;
        }
        .field-group {
            margin-bottom: 16px;
        }
        .field-group label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            color: #1f3a57;
            margin-bottom: 4px;
            letter-spacing: 0.2px;
        }
        .field-group input, .field-group textarea {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #d5dce6;
            border-radius: 12px;
            font-size: 14px;
            background: white;
            transition: 0.2s;
        }
        .field-group input:focus, .field-group textarea:focus {
            border-color: #0D7A3A;
            outline: none;
            box-shadow: 0 0 0 3px rgba(13, 122, 58, 0.15);
        }
        .two-column {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        @media (max-width: 550px) {
            .two-column { grid-template-columns: 1fr; gap: 4px; }
        }
        
        .file-upload-group {
            margin-bottom: 16px;
            padding: 12px 16px;
            background: #f8fafd;
            border-radius: 12px;
            border: 1px solid #e2eaf5;
            transition: all 0.3s;
        }
        .file-upload-group:hover {
            background: #f0fdf4;
            border-color: #bbf7d0;
        }
        .file-upload-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #1f3a57;
            margin-bottom: 6px;
        }
        .file-upload-group .file-input-wrapper {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }
        .file-upload-group input[type="file"] {
            flex: 1;
            min-width: 200px;
            padding: 8px;
            border: 2px dashed #c5d5e8;
            border-radius: 8px;
            background: white;
            cursor: pointer;
            font-size: 13px;
        }
        .file-upload-group input[type="file"]:hover {
            border-color: #0D7A3A;
            background: #fafcff;
        }
        .file-upload-group .file-name {
            font-size: 12px;
            color: #0D7A3A;
            font-weight: 500;
            max-width: 200px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .file-upload-group .file-types {
            font-size: 11px;
            color: #7a8ba3;
            margin-top: 4px;
        }
        
        /* Updated Insurance Styles */
        .insurance-group {
            margin-bottom: 24px;
            border-radius: 16px;
            border: 1px solid #dde5ef;
            overflow: hidden;
            background: white;
        }
        .insurance-subheading {
            background: #f8fafc;
            color: #132D47;
            font-weight: 700;
            font-size: 15px;
            padding: 14px 20px;
            margin: 0;
            border-bottom: 2px solid #e2e8f0;
        }
        .insurance-list {
            list-style-type: none;
            padding: 0;
            margin: 0;
        }
        .insurance-list li {
            display: flex;
            align-items: center;
            padding: 10px 20px;
            border-bottom: 1px solid #e2eaf5;
            font-size: 14px;
            transition: background 0.2s;
            background: white;
        }
        .insurance-list li:last-child {
            border-bottom: none;
        }
        .insurance-list li:hover {
            background: #fafcff;
        }
        .insurance-list li.dragging {
            opacity: 0.5;
            background: #e2e8f0;
            border: 2px dashed #0D7A3A;
        }
        .drag-handle {
            cursor: grab;
            color: #a0b0c8;
            margin-right: 10px;
            font-size: 18px;
            user-select: none;
        }
        .drag-handle:active {
            cursor: grabbing;
        }
        .insurance-number {
            min-width: 24px;
            font-weight: 600;
            color: #132D47;
            text-align: right;
            margin-right: 12px;
        }
        .insurance-list input[type="checkbox"] {
            width: 20px;
            height: 20px;
            accent-color: #0D7A3A;
            cursor: pointer;
            margin-right: 16px;
            flex-shrink: 0;
        }
        .insurance-name {
            font-weight: 450;
            color: #333;
            flex: 1;
        }
        .insurance-name-input {
            flex: 1;
            border: 1px solid #d5dce6;
            border-radius: 6px;
            padding: 6px 10px;
            font-size: 14px;
            font-family: inherit;
            margin-right: 10px;
        }
        .insurance-name-input:focus {
            outline: none;
            border-color: #0D7A3A;
        }
        .remove-btn {
            background: #ffebee;
            color: #d32f2f;
            border: none;
            padding: 6px 10px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 12px;
            font-weight: 600;
            transition: 0.2s;
        }
        .remove-btn:hover {
            background: #ffcdd2;
        }
        .add-more-container {
            padding: 12px 20px;
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
            text-align: left;
        }
        .add-more-btn {
            background: white;
            color: #0D7A3A;
            border: 1px dashed #0D7A3A;
            padding: 8px 16px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            transition: 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        .add-more-btn:hover {
            background: #f0fdf4;
        }

        .footer-logo {
            text-align: center;
            margin: 30px 0 16px 0;
        }
        .footer-logo img {
            width: 100%;
            height: auto;
        }
        .action-btn {
            background: #0D7A3A;
            color: white;
            border: none;
            padding: 14px 32px;
            font-size: 18px;
            font-weight: 600;
            border-radius: 50px;
            cursor: pointer;
            box-shadow: 0 8px 18px rgba(13, 122, 58, 0.25);
            transition: 0.2s;
            display: inline-block;
            letter-spacing: 0.5px;
            margin-top: 6px;
        }
        .action-btn:hover:not(:disabled) {
            background: #095E2D;
            transform: scale(1.01);
            box-shadow: 0 10px 22px rgba(13, 122, 58, 0.35);
        }
        .action-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }
        .btn-center {
            text-align: center;
            margin: 18px 0 8px 0;
        }
        @media print {
            body { background: white; padding: 0; }
            .form-wrapper { box-shadow: none; border-radius: 0; padding: 20px; }
            .action-btn { display: none; }
            .subtitle-tags { background: #f1f5fa; }
            .insurance-group { border: 1px solid #aaa; }
            .insurance-subheading { background: #f1f5fa; border-bottom: 1px solid #aaa; }
            .insurance-list li { border-bottom: 1px solid #ddd; }
            .drag-handle, .add-more-container, .remove-btn { display: none; }
        }
        .hidden-print { 
            display: block; 
        }
        @media print {
            .hidden-print { display: none; }
        }
        .spinner {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255,255,255,.3);
            border-radius: 50%;
            border-top-color: #fff;
            animation: spin 1s ease-in-out infinite;
            vertical-align: middle;
            margin-right: 8px;
        }
        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(4px);
            z-index: 1000;
            justify-content: center;
            align-items: center;
            animation: fadeIn 0.3s ease;
        }
        .modal-overlay.active {
            display: flex;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.9); }
            to { opacity: 1; transform: scale(1); }
        }
        .modal-box {
            background: white;
            max-width: 520px;
            width: 90%;
            border-radius: 24px;
            padding: 40px 35px 35px;
            box-shadow: 0 25px 60px rgba(0,0,0,0.3);
            text-align: center;
            position: relative;
        }
        .modal-success-icon {
            width: 80px;
            height: 80px;
            background: #d1fae5;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 44px;
            color: #0D7A3A;
        }
        .modal-box h2 {
            font-size: 24px;
            color: #132D47;
            margin-bottom: 10px;
        }
        .modal-box p {
            color: #526477;
            font-size: 15px;
            line-height: 1.6;
            margin-bottom: 8px;
        }
        .modal-box .highlight-text {
            color: #0D7A3A;
            font-weight: 600;
        }
        .modal-box .response-time {
            background: #f0fdf4;
            padding: 12px 16px;
            border-radius: 12px;
            margin: 16px 0 20px;
            font-size: 14px;
            color: #0D7A3A;
            border: 1px solid #bbf7d0;
        }
        .modal-btn {
            background: #0D7A3A;
            color: white;
            border: none;
            padding: 12px 40px;
            font-size: 16px;
            font-weight: 600;
            border-radius: 50px;
            cursor: pointer;
            transition: 0.2s;
        }
        .modal-btn:hover {
            background: #095E2D;
            transform: scale(1.02);
        }
        .modal-close {
            position: absolute;
            top: 16px;
            right: 20px;
            font-size: 28px;
            color: #a0b0c8;
            cursor: pointer;
            transition: 0.2s;
            background: none;
            border: none;
            line-height: 1;
        }
        .modal-close:hover {
            color: #132D47;
        }
    </style>
</head>
<body>
<div class="form-wrapper" id="checklistForm">
    <div class="header-logo">
        <img src="../header-medlinkanalytics.png" alt="Digital Ox Solution" onerror="this.style.display='none'">
    </div>

    <h1>CREDENTIALING &amp; RECREDENTIALING CHECKLIST</h1>
    <div class="subtitle-tags">
        <span>Initial Credentialing</span>
        <span>Demographic Updates</span>
        <span>Re Credentialing</span>
        <span>Medical Licensure</span>
    </div>

    <div class="checkbox-group">
        <div class="section-title" style="margin-top:0;">PROVIDER TYPE (Choose Below)</div>
        <div class="checkbox-grid">
            <div class="checkbox-item"><input type="checkbox" id="physician"> <label for="physician">Physician</label></div>
            <div class="checkbox-item"><input type="checkbox" id="dentist"> <label for="dentist">Dentist</label></div>
            <div class="checkbox-item"><input type="checkbox" id="therapist"> <label for="therapist">Therapist (PT, OT, ST)</label></div>
            <div class="checkbox-item"><input type="checkbox" id="nurse"> <label for="nurse">Nurse Practitioner</label></div>
            <div class="checkbox-item"><input type="checkbox" id="behavioral"> <label for="behavioral">Behavioral Health Provider</label></div>
            <div class="checkbox-item"><input type="checkbox" id="ancillary"> <label for="ancillary">Ancillary Facility (DME, Home Health, etc.)</label></div>
            <div class="checkbox-item"><input type="checkbox" id="other"> <label for="other">Other</label></div>
        </div>
    </div>

    <div class="section-title">Provider INFORMATION</div>
    <div class="field-group"><label>Provider Name:</label><input type="text" id="providerName" placeholder="Full name"></div>
    <div class="field-group"><label>Individual NPI:</label><input type="text" id="individualNpi" placeholder="NPI number"></div>
    <div class="field-group"><label>Provider Cell:</label><input type="text" id="providerCell" placeholder="Phone number"></div>
    <div class="field-group"><label>Provider Email Address:</label><input type="email" id="providerEmail" placeholder="email@domain.com"></div>

    <div class="section-title">BUSINESS INFORMATION</div>
    <div class="field-group"><label>Practice Name:</label><input type="text" id="practiceName" placeholder="Practice name"></div>
    <div class="field-group"><label>Practice NPI:</label><input type="text" id="practiceNpi" placeholder="Practice NPI"></div>
    <div class="field-group"><label>Practice EIN:</label><input type="text" id="practiceEin" placeholder="EIN"></div>
    <div class="field-group"><label>Service Location Address:</label><input type="text" id="serviceAddress" placeholder="Street address"></div>
    <div class="field-group"><input type="text" id="serviceAddress2" placeholder="Suite / floor etc."></div>
    <div class="field-group"><label>Mailing Address:</label><input type="text" id="mailingAddress" placeholder="Mailing address"></div>
    <div class="field-group"><label>Billing Address:</label><input type="text" id="billingAddress" placeholder="Billing address"></div>
    <div class="field-group"><input type="text" id="billingAddress2" placeholder="Suite / floor etc."></div>
    <div class="field-group"><label>Practice Phone #</label><input type="text" id="practicePhone" placeholder="Phone"></div>
    <div class="field-group"><label>Practice Fax #</label><input type="text" id="practiceFax" placeholder="Fax"></div>

    <div class="section-title">REQUIRED DOCUMENTS &amp; PORTAL CREDENTIALS</div>
    <div class="two-column">
        <div class="field-group"><label>CAQH Proview Username:</label><input type="text" id="caqhUser"></div>
        <div class="field-group"><label>CAQH Password:</label><input type="text" id="caqhPass"></div>
    </div>
    <div class="two-column">
        <div class="field-group"><label>NPPES/PECOS Username:</label><input type="text" id="nppesUser"></div>
        <div class="field-group"><label>NPPES/PECOS Password:</label><input type="text" id="nppesPass"></div>
    </div>

    <div class="section-title">UPLOAD REQUIRED DOCUMENTS</div>
    <div id="fileUploadsContainer"></div>

    <div class="section-title" style="margin-top: 30px;">INSURANCE LIST</div>
    
    <!-- Restructured Insurance Section -->
    <div id="insuranceContainer">
        <!-- Commercial Insurance -->
        <div class="insurance-group">
            <h3 class="insurance-subheading">Commercial Insurance</h3>
            <ul class="insurance-list" id="commercialList" data-type="Commercial"></ul>
            <div class="add-more-container">
                <button type="button" class="add-more-btn" onclick="addNewInsurance('commercialList')">+ Add More Commercial Insurance</button>
            </div>
        </div>

        <!-- Medicaid -->
        <div class="insurance-group">
            <h3 class="insurance-subheading">Medicaid</h3>
            <ul class="insurance-list" id="medicaidList" data-type="Medicaid"></ul>
            <div class="add-more-container">
                <button type="button" class="add-more-btn" onclick="addNewInsurance('medicaidList')">+ Add More Medicaid</button>
            </div>
        </div>

        <!-- Medicare / Medicare Advantage -->
        <div class="insurance-group">
            <h3 class="insurance-subheading">Medicare / Medicare Advantage</h3>
            <ul class="insurance-list" id="medicareList" data-type="Medicare"></ul>
            <div class="add-more-container">
                <button type="button" class="add-more-btn" onclick="addNewInsurance('medicareList')">+ Add More Medicare</button>
            </div>
        </div>
    </div>

    <div class="footer-logo">
        <img src="../footer-medlink.png" alt="Digital Ox Solution" onerror="this.style.display='none'">
    </div>

    <div class="btn-center hidden-print">
        <button class="action-btn" id="submitBtn">Submit Form</button>
    </div>
</div>

<div class="modal-overlay" id="successModal">
    <div class="modal-box">
        <button class="modal-close" onclick="closeModal()">&times;</button>
        <div class="modal-success-icon">✅</div>
        <h2>Submission Successful!</h2>
        <p>Your credentialing checklist has been submitted successfully.</p>
        <p><span class="highlight-text">Email sent to contact@digitaloxsolution.com</span></p>
        <div class="response-time">
            ⏱️ We will respond to you within <strong>24 hours</strong>
        </div>
        <p style="font-size: 13px; color: #7a8ba3;">A confirmation email has been sent to your provided email address.</p>
        <br>
        <button class="modal-btn" onclick="closeModal()">OK, Got it!</button>
    </div>
</div>

<script>
(function() {
    // 1. Document Uploads
    const documentList = [
        { id: 'irs_letter', label: 'IRS Letter (SS-4, CP 575 or 147C)' },
        { id: 'state_license', label: 'Professional State License or Business License' },
        { id: 'degree_diploma', label: 'Degree/Diploma' },
        { id: 'voided_check', label: 'Voided Check or Bank Letter (Exact name as IRS)' },
        { id: 'malpractice_coi', label: 'Professional Liability Insurance Certificate (Malpractice COI)' },
        { id: 'resume', label: 'Provider Resume in MM/YYYY format' },
        { id: 'board_cert', label: 'Board Certification (if applicable)' },
        { id: 'dea_cert', label: 'DEA Certification (if applicable)' },
        { id: 'signature', label: 'Scanned Signature – on Blank paper' },
        { id: 'w9_form', label: 'W-9 Form' }
    ];

    const container = document.getElementById('fileUploadsContainer');
    documentList.forEach(doc => {
        const div = document.createElement('div');
        div.className = 'file-upload-group';
        div.innerHTML = `
            <label for="file_${doc.id}">${doc.label}</label>
            <div class="file-input-wrapper">
                <input type="file" id="file_${doc.id}" name="file_${doc.id}" 
                       accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.rtf,.odt,.ods,.odp,.jpg,.jpeg,.png,.gif,.bmp,.webp,.svg,.tiff,.tif,.zip,.rar,.7z">
                <span class="file-name" id="file_name_${doc.id}">No file selected</span>
            </div>
            <div class="file-types">Accepted: PDF, Word, Excel, PowerPoint, Images, Text, Archives</div>
        `;
        container.appendChild(div);

        const fileInput = div.querySelector('input[type="file"]');
        const fileNameSpan = div.querySelector('.file-name');
        fileInput.addEventListener('change', function(e) {
            if (this.files && this.files[0]) {
                fileNameSpan.textContent = this.files[0].name;
                fileNameSpan.style.color = '#0D7A3A';
            } else {
                fileNameSpan.textContent = 'No file selected';
                fileNameSpan.style.color = '#7a8ba3';
            }
        });
    });

    // 2. Insurance Lists Array Data
    const commercialInsurances = [
        "Blue Cross Blue Shield of Illinois (BCBSIL)",
        "Aetna",
        "UnitedHealthcare (UHC / Optum)",
        "Cigna Healthcare / Evernorth",
        "Humana",
        "Health Alliance",
        "MultiPlan / PHCS",
        "First Health Network",
        "Oscar Health",
        "Ambetter",
        "TRICARE"
    ];

    const medicaidInsurances = [
        "Aetna Better Health of Illinois",
        "Blue Cross Community Health Plans",
        "Meridian Health Plan of Illinois",
        "Molina Healthcare of Illinois",
        "CountyCare (Cook County)",
        "YouthCare (DCFS-eligible members)"
    ];

    const medicareInsurances = [
        "Medicare",
        "Aetna Medicare",
        "BCBSIL Medicare Advantage",
        "UnitedHealthcare Medicare Advantage",
        "Humana Medicare Advantage",
        "Wellcare",
        "Molina Medicare Advantage"
    ];

    // 3. Render Insurance Lists Function
    function renderInsuranceList(listData, containerId) {
        const ul = document.getElementById(containerId);
        ul.innerHTML = '';
        listData.forEach((ins) => {
            const li = document.createElement('li');
            li.draggable = true;
            
            li.innerHTML = `
                <span class="drag-handle" title="Drag to reorder">☰</span>
                <span class="insurance-number"></span>
                <input type="checkbox" class="ins-checkbox" data-ins-name="${ins}">
                <span class="insurance-name">${ins}</span>
            `;
            
            ul.appendChild(li);
        });
        updateNumbers(ul);
    }

    // Render all three lists
    renderInsuranceList(commercialInsurances, 'commercialList');
    renderInsuranceList(medicaidInsurances, 'medicaidList');
    renderInsuranceList(medicareInsurances, 'medicareList');

    // 4. Dynamic Numbering Logic
    function updateNumbers(ul) {
        const items = ul.querySelectorAll('li');
        items.forEach((li, index) => {
            const numSpan = li.querySelector('.insurance-number');
            if (numSpan) numSpan.textContent = `${index + 1}.`;
        });
    }

    // 5. Add New Insurance Logic
    window.addNewInsurance = function(containerId) {
        const ul = document.getElementById(containerId);
        const type = ul.dataset.type || 'Custom';
        
        const li = document.createElement('li');
        li.draggable = true;
        
        li.innerHTML = `
            <span class="drag-handle" title="Drag to reorder">☰</span>
            <span class="insurance-number"></span>
            <input type="checkbox" class="ins-checkbox" data-ins-name="">
            <input type="text" class="insurance-name-input" placeholder="Enter ${type} Insurance Name" oninput="this.parentElement.querySelector('.ins-checkbox').dataset.insName = this.value">
            <button type="button" class="remove-btn" onclick="removeInsurance(this)">Remove</button>
        `;
        
        ul.appendChild(li);
        updateNumbers(ul);
        
        // Focus the new input
        const input = li.querySelector('.insurance-name-input');
        if (input) input.focus();
    };

    // 6. Remove Insurance Logic
    window.removeInsurance = function(btn) {
        const li = btn.closest('li');
        const ul = li.parentElement;
        li.remove();
        updateNumbers(ul);
    };

    // 7. Drag and Drop Logic
    let draggedItem = null;

    document.addEventListener('dragstart', function(e) {
        if (e.target.tagName === 'LI' && e.target.parentElement.classList.contains('insurance-list')) {
            draggedItem = e.target;
            e.target.classList.add('dragging');
        }
    });

    document.addEventListener('dragend', function(e) {
        if (draggedItem) {
            draggedItem.classList.remove('dragging');
            draggedItem = null;
        }
    });

    document.addEventListener('dragover', function(e) {
        if (draggedItem && e.target.tagName === 'LI' && e.target.parentElement === draggedItem.parentElement) {
            e.preventDefault();
            const afterElement = getDragAfterElement(e.target.parentElement, e.clientY);
            if (afterElement == null) {
                e.target.parentElement.appendChild(draggedItem);
            } else {
                e.target.parentElement.insertBefore(draggedItem, afterElement);
            }
            updateNumbers(e.target.parentElement);
        }
    });

    function getDragAfterElement(container, y) {
        const draggableElements = [...container.querySelectorAll('li:not(.dragging)')];
        
        return draggableElements.reduce((closest, child) => {
            const box = child.getBoundingClientRect();
            const offset = y - box.top - box.height / 2;
            if (offset < 0 && offset > closest.offset) {
                return { offset: offset, element: child };
            } else {
                return closest;
            }
        }, { offset: Number.NEGATIVE_INFINITY }).element;
    }

    // 8. Form Submission Logic
    const submitBtn = document.getElementById('submitBtn');
    const modal = document.getElementById('successModal');

    window.closeModal = function() {
        modal.classList.remove('active');
        document.querySelectorAll('input[type="text"], input[type="email"]').forEach(input => input.value = '');
        document.querySelectorAll('input[type="checkbox"]').forEach(cb => cb.checked = false);
        document.querySelectorAll('input[type="file"]').forEach(input => {
            input.value = '';
            const id = input.id.replace('file_', 'file_name_');
            const span = document.getElementById(id);
            if (span) span.textContent = 'No file selected';
        });
    };

    modal.addEventListener('click', function(e) {
        if (e.target === this) {
            closeModal();
        }
    });

    submitBtn.addEventListener('click', function(e) {
        e.preventDefault();

        const formData = new FormData();
        
        const textFields = [
            'providerName', 'individualNpi', 'providerCell', 'providerEmail',
            'practiceName', 'practiceNpi', 'practiceEin',
            'serviceAddress', 'serviceAddress2', 'mailingAddress',
            'billingAddress', 'billingAddress2', 'practicePhone', 'practiceFax',
            'caqhUser', 'caqhPass', 'nppesUser', 'nppesPass'
        ];
        textFields.forEach(id => {
            const el = document.getElementById(id);
            if (el) formData.append(id, el.value || '');
        });

        const providerTypes = [];
        document.querySelectorAll('.checkbox-grid input[type="checkbox"]').forEach(cb => {
            if (cb.checked) {
                const label = document.querySelector(`label[for="${cb.id}"]`);
                providerTypes.push(label ? label.innerText : cb.id);
            }
        });
        formData.append('providerTypes', JSON.stringify(providerTypes));

        // Gather selected insurances (including newly added ones)
        const selectedInsurances = [];
        document.querySelectorAll('.ins-checkbox').forEach(cb => {
            if (cb.checked) {
                const name = cb.dataset.insName || cb.parentElement.querySelector('.insurance-name-input').value;
                if (name && name.trim() !== '') {
                    selectedInsurances.push(name);
                }
            }
        });
        formData.append('selectedInsurances', JSON.stringify(selectedInsurances));

        documentList.forEach(doc => {
            const fileInput = document.getElementById(`file_${doc.id}`);
            if (fileInput && fileInput.files && fileInput.files[0]) {
                formData.append(`file_${doc.id}`, fileInput.files[0]);
            }
        });

        if (!formData.get('providerName').trim()) {
            alert('❌ Please enter Provider Name.');
            return;
        }

        if (!formData.get('providerEmail').trim()) {
            alert('❌ Please enter Provider Email.');
            return;
        }

        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<span class="spinner"></span> Submitting...';
        submitBtn.disabled = true;

        const phpUrl = 'submit-credentialing.php';
        
        fetch(phpUrl, {
            method: 'POST',
            body: formData
        })
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
            
            if (data.success) {
                modal.classList.add('active');
            } else {
                alert('❌ ' + data.message);
            }
        })
        .catch(error => {
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
            alert('❌ Error submitting form: ' + error.message);
            console.error('Error:', error);
        });
    });
})();
</script>
</body>
</html>