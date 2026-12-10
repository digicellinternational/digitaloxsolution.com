<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Digital Ox Solution LLC - Virtual Assistant Services Agreement</title>
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@400;700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        :root {
            --primary-color: #0D7A3A; /* Digital Ox Solution Emerald Green */
            --text-color: #000000;
            --border-color: #cccccc;
            --bg-color: #ffffff;
            --input-bg: #f9f9f9;
        }

        body {
            font-family: 'Open Sans', Arial, sans-serif;
            line-height: 1.6;
            color: var(--text-color);
            background: #f5f5f5;
            padding: 20px;
        }

        .print-controls {
            position: fixed;
            top: 0; left: 0; right: 0;
            background: var(--primary-color);
            padding: 12px 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.15);
            z-index: 1000;
            display: flex;
            justify-content: center;
            gap: 15px;
            align-items: center;
        }

        .print-btn {
            background: white;
            color: var(--primary-color);
            border: none;
            padding: 10px 28px;
            font-size: 15px;
            font-weight: 600;
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .print-btn:hover {
            background: #f0f0f0;
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }

        .document-container {
            max-width: 870px;
            margin: 75px auto 50px;
            background: var(--bg-color);
            padding: 60px 80px;
            box-shadow: 0 0 25px rgba(0,0,0,0.1);
        }

        .document-header {
            text-align: center;
            margin-bottom: 25px;
            padding-bottom: 20px;
            border-bottom: 3px solid var(--primary-color);
        }

        .document-header img { max-width: 100%; height: auto; }

        .company-tagline {
            font-size: 13px;
            color: #555;
            margin-top: 6px;
            font-style: italic;
        }

        .document-title {
            text-align: center;
            font-family: 'Merriweather', serif;
            font-size: 22px;
            font-weight: 700;
            color: var(--primary-color);
            margin: 28px 0 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .document-subtitle {
            text-align: center;
            font-size: 13px;
            color: #555;
            margin-bottom: 28px;
        }

        /* Client Info Box */
        .client-info-box {
            border: 1px solid #bbf7d0;
            border-radius: 6px;
            background: #f0fdf4;
            padding: 18px 24px;
            margin-bottom: 28px;
            font-size: 13.5px;
        }

        .client-info-box h3 {
            font-size: 13px;
            text-transform: uppercase;
            color: var(--primary-color);
            margin-bottom: 10px;
            letter-spacing: 0.5px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4px 20px;
        }

        .info-row { display: flex; gap: 6px; font-size: 13px; }
        .info-label { font-weight: 600; color: #444; white-space: nowrap; }
        .info-value { color: #222; }

        /* Paragraphs & Sections */
        .doc-paragraph {
            margin-bottom: 16px;
            text-align: justify;
            font-size: 13.5px;
            line-height: 1.85;
        }

        .section-title {
            font-weight: 700;
            font-size: 15px;
            margin: 28px 0 12px;
            color: var(--text-color);
            border-bottom: 1px solid #ddd;
            padding-bottom: 5px;
        }

        .subsection-title {
            font-weight: 700;
            font-size: 13.5px;
            margin: 16px 0 6px 0;
            color: #222;
        }

        .subsection-item {
            margin: 8px 0 8px 28px;
            text-align: justify;
            font-size: 13.5px;
            line-height: 1.8;
        }

        .bullet-item {
            margin: 5px 0 5px 50px;
            font-size: 13.5px;
            line-height: 1.75;
            list-style-type: disc;
        }

        /* Fee Table */
        .fee-table {
            width: 100%;
            border-collapse: collapse;
            margin: 16px 0;
            font-size: 13.5px;
        }

        .fee-table th {
            background: var(--primary-color);
            color: white;
            padding: 10px 16px;
            text-align: left;
            font-weight: 600;
        }

        .fee-table td {
            padding: 10px 16px;
            border: 1px solid #d0d9e8;
        }

        .fee-table tr:nth-child(even) td { background: #f8fafc; }
        .fee-table tr:nth-child(odd) td { background: #ffffff; }

        /* Editable Fields */
        .editable-field {
            display: inline-block;
            min-width: 200px;
            padding: 3px 8px;
            border: none;
            border-bottom: 2px solid var(--border-color);
            background: var(--input-bg);
            font-family: inherit;
            font-size: inherit;
            transition: all 0.3s ease;
        }

        .editable-field:focus {
            outline: none;
            border-bottom-color: var(--primary-color);
            background: #fff;
        }

        .editable-field.wide { min-width: 350px; }

        .editable-field.full-width {
            width: 100%;
            display: block;
            margin: 6px 0;
        }

        .date-field {
            min-width: 150px;
            padding: 3px 8px;
            border: none;
            border-bottom: 2px solid var(--border-color);
            background: var(--input-bg);
            font-family: inherit;
            font-size: inherit;
            cursor: pointer;
        }

        .date-field:focus {
            outline: none;
            border-bottom-color: var(--primary-color);
            background: #fff;
        }

        /* Signature Section */
        .signature-section { margin-top: 40px; page-break-inside: avoid; }

        .signature-block {
            margin: 24px 0;
            padding: 22px;
            border: 1px solid #ccc;
            border-radius: 6px;
            background: #fafafa;
        }

        .signature-title {
            font-weight: 700;
            font-size: 14px;
            margin-bottom: 18px;
            color: var(--primary-color);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .signature-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin: 14px 0;
        }

        .signature-field { display: flex; flex-direction: column; }

        .signature-label {
            font-weight: 600;
            font-size: 11px;
            margin-bottom: 5px;
            text-transform: uppercase;
            color: #666;
            letter-spacing: 0.3px;
        }

        .signature-canvas {
            border: 2px solid var(--border-color);
            cursor: crosshair;
            background: white;
            border-radius: 5px;
            width: 100%;
            height: 130px;
        }

        .signature-controls {
            margin-top: 8px;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .signature-controls button,
        .signature-controls label {
            padding: 7px 14px;
            font-size: 13px;
            border-radius: 4px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .clear-btn { background: #dc3545; color: white; border: none; }
        .clear-btn:hover { background: #c82333; }

        .upload-label {
            background: var(--primary-color);
            color: white;
            border: none;
            display: inline-block;
        }

        .upload-label:hover { background: #095E2D; }
        .upload-input { display: none; }

        .ceo-sig-img {
            max-height: 80px;
            max-width: 260px;
            border: 2px solid #ddd;
            border-radius: 4px;
            background: white;
            padding: 5px;
        }

        .pre-filled-field {
            display: inline-block;
            font-weight: 600;
            font-size: 13.5px;
            color: #111;
            padding: 3px 0;
            border-bottom: 2px solid #bbb;
            min-width: 200px;
        }

        /* WHEREAS block */
        .whereas-block {
            margin: 0 0 14px 0;
            font-size: 13.5px;
            line-height: 1.85;
            text-align: justify;
        }

        /* Divider */
        .section-divider {
            border: none;
            border-top: 1px solid #e0e0e0;
            margin: 24px 0;
        }

        /* Page break */
        .page-break { page-break-before: always; }

        /* NOW THEREFORE */
        .now-therefore {
            font-weight: 700;
            text-align: center;
            margin: 18px 0;
            font-size: 13.5px;
        }

        /* Footer */
        .doc-footer {
            text-align: center;
            margin-top: 40px;
            padding-top: 20px;
            border-top: 2px solid var(--primary-color);
        }

        .doc-footer img { max-width: 100%; height: auto; }

        /* Print Styles */
        @media print {
            body { background: white; padding: 0; }
            .print-controls { display: none !important; }
            .signature-controls { display: none !important; }
            .document-container {
                margin: 0;
                box-shadow: none;
                padding: 40px;
                max-width: 100%;
            }
            .editable-field, .date-field {
                border-bottom: 1px solid #000;
                background: transparent;
                padding: 2px 0;
            }
            .signature-canvas { border: 1px solid #000; }
            .page-break { page-break-before: always; }
            @page { size: letter; margin: 0.5in; }
        }

        @media (max-width: 768px) {
            .document-container { padding: 28px 18px; margin: 65px 8px 24px; }
            .signature-row { grid-template-columns: 1fr; }
            .info-grid { grid-template-columns: 1fr; }
            .editable-field.wide { min-width: 100%; }
        }
    </style>
</head>
<body>

<!-- Print / PDF Controls -->
<div class="print-controls">
    <button class="print-btn" onclick="window.print()">🖨️ Print / Save as PDF</button>
</div>

<div class="document-container">

    <!-- Header -->
    <div class="document-header">
        <img src="header.png" alt="Digital Ox Solution LLC">
        <div class="company-tagline">"We handle the billing, you handle the healing"</div>
    </div>

    <!-- Title -->
    <div class="document-title">Virtual Assistant Services Agreement</div>
    <div class="document-subtitle">
        Effective Date: <input type="date" class="date-field" id="effectiveDate">
    </div>

    <!-- Client Details Box -->
    <div class="client-info-box">
        <h3>Covered Entity Information</h3>
        <div class="info-grid">
            <div class="info-row"><span class="info-label">Provider Name:</span><input type="text" class="editable-field" id="providerName" placeholder="Enter Name"></div>
            <div class="info-row"><span class="info-label">Group Name:</span><input type="text" class="editable-field" id="groupName" placeholder="Enter Group Name"></div>
            <div class="info-row"><span class="info-label">Tax ID:</span><input type="text" class="editable-field" id="taxId" placeholder="Enter Tax ID"></div>
            <div class="info-row"><span class="info-label">Email:</span><input type="text" class="editable-field" id="clientEmail" placeholder="Enter Email"></div>
        </div>
    </div>

    <!-- Opening Recitals -->
    <div class="whereas-block">
        This Service Agreement (<strong>"Agreement"</strong>) is made and entered into as of the Effective Date above, by and between:
    </div>

    <div class="whereas-block">
        <strong><input type="text" class="editable-field" id="clientNameRecital" placeholder="Enter Client Business Name"></strong>, having its principal office at <strong><input type="text" class="editable-field wide" id="clientAddressRecital" placeholder="Enter Client Address"></strong> (hereinafter "<strong>Client</strong>" or "<strong>Covered Entity</strong>");
    </div>

    <div class="whereas-block">
        — AND —
    </div>

    <div class="whereas-block">
        <strong>Digital Ox Solution LLC</strong>, a medical billing and healthcare services company, (hereinafter "<strong>Company</strong>" or "<strong>Business Associate</strong>").
    </div>

    <div class="whereas-block">
        <strong>WHEREAS</strong>, Digital Ox Solution LLC is a medical services company that provides computerized claims, billing, coding, credentialing, virtual assistance, and collection services to healthcare providers; and
    </div>

    <div class="whereas-block">
        <strong>WHEREAS</strong>, Client wishes to retain Digital Ox Solution LLC to provide Virtual Assistant services ("<strong>Services</strong>") pursuant to the terms and conditions of this Agreement.
    </div>

    <div class="now-therefore">NOW, THEREFORE, in consideration of the foregoing promises and mutual covenants set forth herein, the parties agree as follows:</div>

    <hr class="section-divider">

    <!-- Section 1: Services -->
    <h2 class="section-title">1. SERVICES</h2>

    <div class="subsection-title">1.1 Virtual Scribing / Assistant Services</div>
    <div class="doc-paragraph">
        Digital Ox Solution LLC shall provide the following Virtual Assistant Services to <strong><input type="text" class="editable-field" id="clientNameServices" placeholder="Enter Client Business Name"></strong> (the "Client"):
    </div>
    <ol style="margin: 0 0 14px 46px; font-size: 13.5px; line-height: 1.85;">
        <li>Prepares and assembles medical record documentation and charts for physician(s) and designated provider(s).</li>
        <li>Supports the provider during patient visits by capturing and transcribing medical record documentation utilizing electronic medical record (EMR/EHR) applications.</li>
        <li>Ensures medical record compliance through self-documentation attestation and quality review.</li>
        <li>Updates patient history, physical examination notes, and other pertinent health information in the patient record as directed by the provider.</li>
        <li>Prepares and transmits all documentation to providers for review and approval via authentication of detailed data entry and facility-specific procedures.</li>
        <li>Monitors the duration of basic lab results and screening procedures to support provider workflow.</li>
        <li>Complies with all applicable hospital, clinic, and medical facility policies, including HIPAA, the Joint Commission standards, and applicable federal and state regulations.</li>
        <li>Performs other clerical, administrative, and coordination duties as assigned to improve provider productivity and clinic workflow.</li>
    </ol>

    <!-- Section 2: Client Responsibilities -->
    <h2 class="section-title">2. CLIENT RESPONSIBILITIES</h2>

    <div class="subsection-title">2.1 Reasonable Assistance</div>
    <div class="doc-paragraph">
        The Client agrees to provide Digital Ox Solution LLC with all necessary records, information, and assistance to enable the Company to provide Virtual Assistant Services. The Client agrees to promptly provide Digital Ox Solution LLC with all copies of Explanation of Benefits (EOB) forms received from third-party payors, as well as records of payments received directly from patients.
    </div>

    <div class="subsection-title">2.2 Systems Access</div>
    <div class="doc-paragraph">
        The Client hereby grants Digital Ox Solution LLC the right to access and use its EHR/EMR software, if any, to facilitate the Virtual Assistant Services. All patient information and data provided by the Client to Digital Ox Solution LLC shall be kept strictly confidential and shall only be disclosed to parties necessary to successfully process and submit claims on behalf of the Client.
    </div>

    <div class="subsection-title">2.3 Client Acknowledgement</div>
    <div class="doc-paragraph">
        The Client acknowledges and agrees to provide access to its EMR/EHR software as required for the provision of Services. The Client shall be responsible for maintaining all original source documents. Digital Ox Solution LLC shall have no liability or responsibility whatsoever regarding the accuracy or completeness of the coding or determinations regarding medical necessity where such determinations are solely within the provider's clinical judgment.
    </div>

    <!-- Section 3: Fees -->
    <h2 class="section-title">3. FEES AND PAYMENT</h2>

    <div class="subsection-title">3.1 Setup Cost</div>
    <div class="doc-paragraph">
        There is no charge for the initial setup of the Services.
    </div>

    <div class="subsection-title">3.2 Service Fees</div>
    <div class="doc-paragraph">
        The Client agrees to pay Digital Ox Solution LLC based on the following rates:
    </div>

    <table class="fee-table">
        <thead>
            <tr>
                <th>Service</th>
                <th>Fee</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Virtual Assistant Services</td>
                <td>
                    <input type="text" class="editable-field" id="serviceFee" placeholder="Enter Fee (e.g. $250.00 / Month)">
                </td>
            </tr>
        </tbody>
    </table>

    <div class="subsection-title">3.3 Terms of Payment</div>
    <div class="doc-paragraph">
        Digital Ox Solution LLC shall invoice the Client at the beginning of each calendar month for the prior month's Services, either by electronic mail or U.S. mail. The invoice will summarize the cost based on the mutual understanding between both parties. Payments are due within <strong>seven (7) calendar days</strong> of receipt of the invoice. The Client agrees to pay Digital Ox Solution LLC via bank ACH auto-pay or online wire transfer.
    </div>

    <div class="page-break"></div>

    <!-- Section 4: Confidentiality & HIPAA -->
    <h2 class="section-title">4. CONFIDENTIALITY AND HIPAA</h2>

    <div class="subsection-title">4.1 Business Associate Agreement</div>
    <div class="doc-paragraph">
        Digital Ox Solution LLC and Client will abide by the covenants and provisions of the separately executed <strong>Business Associate Agreement (HIPAA)</strong>, which is incorporated herein by reference. In the event Business Associate creates, receives, maintains, or otherwise is exposed to Protected Health Information ("PHI"), Business Associate shall comply with all applicable provisions of HIPAA, HITECH, and related regulations (including 45 C.F.R. Parts 160 and 164).
    </div>

    <div class="subsection-title">4.2 Confidential Information</div>
    <div class="doc-paragraph">
        Each party agrees to keep confidential all non-public information received from the other party in connection with this Agreement. Neither party shall disclose such information to any third party without the prior written consent of the disclosing party, except as required by law or as necessary to perform the Services under this Agreement.
    </div>

    <!-- Section 5: Term & Termination -->
    <h2 class="section-title">5. TERM AND TERMINATION</h2>

    <div class="subsection-title">5.1 Term</div>
    <div class="doc-paragraph">
        The term of this Agreement shall be for <strong>one (1) year</strong> commencing on the Effective Date. Unless sooner terminated pursuant to the terms herein, the term shall renew automatically for successive one (1) month periods following the expiration of the initial term unless and until either party elects to terminate the Agreement.
    </div>

    <div class="subsection-title">5.2 Termination</div>
    <div class="doc-paragraph">
        This Agreement shall remain in effect until terminated by either party. This Agreement may be terminated for a material breach of contract or for convenience. The terminating party is required to provide <strong>Thirty (30) days'</strong> prior written notice to the other party along with any explanation for the termination.
    </div>

    <div class="subsection-title">5.3 Rights on Termination</div>
    <div class="doc-paragraph">
        Upon termination, the Client shall be permitted to immediately revoke Digital Ox Solution LLC's access to its systems. The Client shall be required to pay all fees accrued as of the effective date of termination. Digital Ox Solution LLC shall return or destroy all PHI upon termination in accordance with the Business Associate Agreement.
    </div>

    <!-- Section 6: Limitations -->
    <h2 class="section-title">6. LIMITATIONS OF WARRANTY AND LIABILITY</h2>

    <div class="subsection-title">6.1 Limited Warranty</div>
    <div class="doc-paragraph">
        Other than as expressly set forth herein, all Services are provided "as is," without any warranty whatsoever, whether express or implied, including but not limited to the warranties of merchantability and fitness for a particular purpose.
    </div>

    <div class="subsection-title">6.2 Limitation of Liability</div>
    <div class="doc-paragraph">
        The Client hereby agrees to indemnify and hold Digital Ox Solution LLC, its owners, directors, employees, and contractors harmless from and against all liability, claims, causes of action, damages, fines, assessments, penalties, costs (including reasonable attorney fees), and responsibility of any kind arising from the performance or non-performance of this Agreement or any acts or omissions associated. The Client shall hold Digital Ox Solution LLC harmless from claims submitted on behalf of the Client for which the Client has provided false, fraudulent, incomplete, misleading, or otherwise incorrect information or data.
    </div>

    <div class="doc-paragraph">
        To the maximum extent permitted by applicable law, in no event shall either party be liable for special, indirect, incidental, punitive, or consequential damages, whether arising under contract, warranty, tort (including negligence or strict liability), or any other theory of liability.
    </div>

    <div class="doc-paragraph">
        The submission of false, fraudulent, or misleading data, information, or statements to the government and/or commercial third-party payors in connection with health insurance coding, billing, and claims submission is a crime and may subject the violator to imprisonment and civil fines.
    </div>

    <div class="doc-paragraph">
        In no event shall Digital Ox Solution LLC's liability for damages, regardless of the form of action, exceed the amount of fees paid by Client hereunder during the most recent <strong>three (3) months</strong> immediately preceding the event giving rise to the claim.
    </div>

    <div class="doc-paragraph">
        The parties will not incur liability to each other for failing to perform any obligation under this Agreement if such failure results from a force majeure event or any force beyond their reasonable control, including but not limited to acts of God, natural disasters, war, pandemic, or governmental action.
    </div>

    <div class="subsection-title">6.3 Observed Holidays</div>
    <div class="doc-paragraph">
        Digital Ox Solution LLC observes <strong>eight (8) paid U.S. public/bank holidays</strong> per year. The following days are observed:
    </div>
    <ul style="margin: 6px 0 14px 46px; font-size: 13.5px; line-height: 1.8;">
        <li>New Year's Day</li>
        <li>Birthday of Martin Luther King, Jr.</li>
        <li>Memorial Day</li>
        <li>Independence Day</li>
        <li>Labor Day</li>
        <li>Veterans' Day</li>
        <li>Thanksgiving Day</li>
        <li>Christmas Day</li>
    </ul>
    <div class="doc-paragraph">
        If any of these holidays falls on a Saturday, the preceding Friday shall be observed. If any falls on a Sunday, the following Monday shall be observed. Services required on holidays must be requested at least <strong>15 days in advance</strong> and will be charged separately upon mutual written agreement.
    </div>

    <!-- Section 7: General -->
    <h2 class="section-title">7. GENERAL PROVISIONS</h2>

    <div class="subsection-title">7.1 Choice of Law and Jurisdiction</div>
    <div class="doc-paragraph">
        This Agreement is governed by the laws of the <strong>United States of America</strong> and, where applicable, the laws of the <strong>State of Texas</strong>, without regard to conflict of law provisions.
    </div>

    <div class="subsection-title">7.2 Entire Agreement</div>
    <div class="doc-paragraph">
        This Agreement (together with the incorporated Business Associate Agreement) constitutes the entire agreement and understanding between the parties concerning the subject matter hereof, and supersedes all prior negotiations, representations, agreements, or understandings, whether written or oral.
    </div>

    <div class="subsection-title">7.3 Notices</div>
    <div class="doc-paragraph">
        All communications or notices permitted or required under this Agreement shall be in writing and delivered via email or U.S. postal mail to the addresses set forth in this Agreement. Notices to Digital Ox Solution LLC shall be sent to its principal business address on file.
    </div>

    <div class="subsection-title">7.4 Amendments</div>
    <div class="doc-paragraph">
        This Agreement may not be amended or modified except by a written instrument duly executed by authorized representatives of both parties.
    </div>

    <div class="subsection-title">7.5 Counterparts</div>
    <div class="doc-paragraph">
        This Agreement may be executed in one or more counterparts, each of which shall be deemed an original, and all of which together shall constitute the same instrument. Electronic, facsimile, or PDF signatures shall be binding and treated as originals.
    </div>

    <div class="subsection-title">7.6 Severability</div>
    <div class="doc-paragraph">
        If any provision of this Agreement is held invalid or unenforceable, the remaining provisions shall continue in full force and effect.
    </div>

    <hr class="section-divider">

    <!-- Witness Block -->
    <div class="doc-paragraph" style="margin-top: 10px;">
        <strong>IN WITNESS WHEREOF</strong>, the parties hereto have caused this Agreement to be executed by their respective duly authorized representatives as of the Effective Date first written above.
    </div>

    <!-- Signature Section -->
    <div class="signature-section">

        <!-- CLIENT Signature Block -->
        <div class="signature-block">
            <div class="signature-title">Covered Entity (Client)</div>

            <div class="signature-field" style="margin-bottom: 18px;">
                <label class="signature-label">Entity / Group Name:</label>
                <input type="text" class="editable-field full-width" id="clientEntityName" placeholder="Entity Name">
            </div>

            <div class="signature-row">
                <div class="signature-field">
                    <label class="signature-label">Authorized Signature:</label>
                    <div>
                        <canvas class="signature-canvas" id="clientSignatureCanvas" width="350" height="130"></canvas>
                        <div class="signature-controls">
                            <button class="clear-btn" onclick="clearSignature('clientSignatureCanvas')">✕ Clear</button>
                            <label class="upload-label">
                                ↑ Upload Signature
                                <input type="file" class="upload-input" accept="image/*" onchange="uploadSignature(event, 'clientSignatureCanvas')">
                            </label>
                        </div>
                    </div>
                </div>

                <div class="signature-field">
                    <label class="signature-label">Date Signed:</label>
                    <input type="date" class="date-field" id="clientDate">
                    <br><br>
                    <label class="signature-label" style="margin-top: 14px;">Provider NPI:</label>
                    <input type="text" class="editable-field full-width" id="clientNpi" placeholder="Enter NPI">
                </div>
            </div>

            <div class="signature-row">
                <div class="signature-field">
                    <label class="signature-label">Print Name:</label>
                    <input type="text" class="editable-field full-width" id="clientPrintName" placeholder="Print Name">
                </div>
                <div class="signature-field">
                    <label class="signature-label">Title / Role:</label>
                    <input type="text" class="editable-field full-width" id="clientTitle" placeholder="Title">
                </div>
            </div>

            <div class="signature-row">
                <div class="signature-field">
                    <label class="signature-label">Address:</label>
                    <input type="text" class="editable-field full-width" id="clientAddressSig" placeholder="Enter Address">
                </div>
                <div class="signature-field">
                    <label class="signature-label">Email:</label>
                    <input type="text" class="editable-field full-width" id="clientEmailSig" placeholder="Enter Email">
                </div>
            </div>
        </div>

        <!-- BUSINESS ASSOCIATE Signature Block -->
        <div class="signature-block">
            <div class="signature-title">BUSINESS ASSOCIATE (Digital Ox Solution LLC)</div>

            <div class="signature-row">
                <div class="signature-field">
                    <label class="signature-label">Authorized Signature:</label>
                    <div>
                        <img src="ceo-signature.png" alt="Sami Khan Signature" class="ceo-sig-img">
                    </div>
                </div>
                <div class="signature-field">
                    <label class="signature-label">Date Signed:</label>
                    <input type="date" class="date-field" id="businessDate">
                </div>
            </div>

            <div class="signature-row">
                <div class="signature-field">
                    <label class="signature-label">Print Name:</label>
                    <input type="text" class="editable-field full-width" value="SAMI KHAN" readonly style="background: transparent; border-bottom: none;">
                </div>
                <div class="signature-field">
                    <label class="signature-label">Title:</label>
                    <input type="text" class="editable-field full-width" value="Founder and CEO" readonly style="background: transparent; border-bottom: none;">
                </div>
            </div>
        </div>

    </div>

    <!-- Footer -->
    <div class="doc-footer">
        <img src="footer.png" alt="Digital Ox Solution Footer">
    </div>

</div>

<script>
    // ── Signature Canvas Setup ────────────────────────────────────────────────
    const canvases = {};

    function initSignaturePad(canvasId) {
        const canvas = document.getElementById(canvasId);
        if (!canvas) return;
        const ctx = canvas.getContext('2d');
        let isDrawing = false, lastX = 0, lastY = 0;

        ctx.fillStyle = 'white';
        ctx.fillRect(0, 0, canvas.width, canvas.height);
        ctx.strokeStyle = '#000';
        ctx.lineWidth = 2;
        ctx.lineCap = 'round';
        ctx.lineJoin = 'round';

        canvas.addEventListener('mousedown', e => {
            isDrawing = true;
            const r = canvas.getBoundingClientRect();
            lastX = e.clientX - r.left;
            lastY = e.clientY - r.top;
        });
        canvas.addEventListener('mousemove', e => {
            if (!isDrawing) return;
            const r = canvas.getBoundingClientRect();
            const x = e.clientX - r.left, y = e.clientY - r.top;
            ctx.beginPath(); ctx.moveTo(lastX, lastY); ctx.lineTo(x, y); ctx.stroke();
            lastX = x; lastY = y;
        });
        canvas.addEventListener('mouseup', () => isDrawing = false);
        canvas.addEventListener('mouseout', () => isDrawing = false);

        canvas.addEventListener('touchstart', e => {
            e.preventDefault();
            const t = e.touches[0], r = canvas.getBoundingClientRect();
            isDrawing = true; lastX = t.clientX - r.left; lastY = t.clientY - r.top;
        });
        canvas.addEventListener('touchmove', e => {
            e.preventDefault();
            if (!isDrawing) return;
            const t = e.touches[0], r = canvas.getBoundingClientRect();
            const x = t.clientX - r.left, y = t.clientY - r.top;
            ctx.beginPath(); ctx.moveTo(lastX, lastY); ctx.lineTo(x, y); ctx.stroke();
            lastX = x; lastY = y;
        });
        canvas.addEventListener('touchend', () => isDrawing = false);

        canvases[canvasId] = { canvas, ctx };
    }

    function clearSignature(canvasId) {
        const { canvas, ctx } = canvases[canvasId];
        ctx.fillStyle = 'white';
        ctx.fillRect(0, 0, canvas.width, canvas.height);
    }

    function uploadSignature(event, canvasId) {
        const file = event.target.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = function(e) {
            const img = new Image();
            img.onload = function() {
                const { canvas, ctx } = canvases[canvasId];
                ctx.fillStyle = 'white';
                ctx.fillRect(0, 0, canvas.width, canvas.height);
                const scale = Math.min(canvas.width / img.width, canvas.height / img.height);
                const x = (canvas.width - img.width * scale) / 2;
                const y = (canvas.height - img.height * scale) / 2;
                ctx.drawImage(img, x, y, img.width * scale, img.height * scale);
            };
            img.src = e.target.result;
        };
        reader.readAsDataURL(file);
    }

    // ── Init ─────────────────────────────────────────────────────────────────
    document.addEventListener('DOMContentLoaded', function() {
        initSignaturePad('clientSignatureCanvas');

        // Set today's date as default for all dates
        const today = new Date().toISOString().split('T')[0];
        document.getElementById('clientDate').value = today;
        document.getElementById('businessDate').value = today;
        document.getElementById('effectiveDate').value = today;

        // Auto-save / restore
        const saved = localStorage.getItem('vaAgreementDos');
        if (saved) {
            try {
                const d = JSON.parse(saved);
                Object.keys(d).forEach(id => {
                    const el = document.getElementById(id);
                    if (el) el.value = d[id];
                });
            } catch(e) {}
        }
    });

    // Save data on input change
    document.querySelectorAll('input').forEach(el => {
        el.addEventListener('change', () => {
            const data = {};
            document.querySelectorAll('input').forEach(input => {
                if(input.id) data[input.id] = input.value;
            });
            localStorage.setItem('vaAgreementDos', JSON.stringify(data));
        });
    });
</script>
</body>
</html>