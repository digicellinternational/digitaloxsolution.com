<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Digital Ox Solution LLC - Digital Marketing & Web Development Agreement</title>
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@400;700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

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

        /* Print Button - Fixed at top */
        .print-controls {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background: var(--primary-color);
            padding: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            z-index: 1000;
            text-align: center;
        }

        .print-btn {
            background: white;
            color: var(--primary-color);
            border: none;
            padding: 12px 30px;
            font-size: 16px;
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

        /* Document Container */
        .document-container {
            max-width: 850px;
            margin: 80px auto 40px;
            background: var(--bg-color);
            padding: 60px 80px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }

        /* Header with Logo */
        .document-header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 3px solid var(--primary-color);
        }

        .document-header img {
            max-width: 250px;
            height: auto;
        }

        .company-tagline {
            font-size: 14px;
            color: #666;
            margin-top: 10px;
            font-style: italic;
        }

        /* Document Title */
        .document-title {
            text-align: center;
            font-family: 'Merriweather', serif;
            font-size: 24px;
            font-weight: 700;
            color: var(--primary-color);
            margin: 30px 0;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Paragraphs */
        .doc-paragraph {
            margin-bottom: 20px;
            text-align: justify;
            font-size: 14px;
            line-height: 1.8;
        }

        /* Sections */
        .section-title {
            font-weight: 700;
            font-size: 16px;
            margin: 25px 0 15px 0;
            color: var(--text-color);
        }

        .subsection-title {
            font-weight: 600;
            font-size: 14px;
            margin: 15px 0 10px 0;
        }

        .subsection-item {
            margin: 10px 0 10px 30px;
            text-align: justify;
            font-size: 14px !important;
        }

        /* Editable Fields */
        .editable-field {
            display: inline-block;
            min-width: 200px;
            padding: 4px 8px;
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

        .editable-field.wide {
            min-width: 400px;
        }

        .editable-field.full-width {
            width: 100%;
            display: block;
            margin: 10px 0;
        }

        /* Date Picker */
        .date-field {
            min-width: 150px;
            padding: 4px 8px;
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

        /* Table Styling */
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
        }

        table th {
            background: #f0fdf4; /* Light Emerald */
            padding: 12px;
            text-align: left;
            font-weight: 600;
            border: 1px solid var(--border-color);
            color: var(--primary-color);
        }

        table td {
            padding: 12px;
            border: 1px solid var(--border-color);
        }

        table td input {
            width: 100%;
            border: none;
            background: transparent;
            font-family: inherit;
            font-size: inherit;
            padding: 5px;
        }

        table td input:focus {
            outline: none;
            background: var(--input-bg);
        }

        /* Signature Section */
        .signature-section {
            margin-top: 40px;
            page-break-inside: avoid;
        }

        .signature-block {
            margin: 30px 0;
            padding: 20px;
            border: 1px solid var(--border-color);
            border-radius: 5px;
            background: #fafafa;
        }

        .signature-title {
            font-weight: 700;
            font-size: 16px;
            margin-bottom: 20px;
            color: var(--primary-color);
        }

        .signature-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin: 15px 0;
        }

        .signature-field {
            display: flex;
            flex-direction: column;
        }

        .signature-label {
            font-weight: 600;
            font-size: 12px;
            margin-bottom: 5px;
            text-transform: uppercase;
            color: #666;
        }

        /* Signature Pad */
        .signature-pad-container {
            position: relative;
            margin: 10px 0;
        }

        .signature-canvas {
            border: 2px solid var(--border-color);
            cursor: crosshair;
            background: white;
            border-radius: 5px;
            width: 100%;
            height: 150px;
        }

        .signature-controls {
            margin-top: 10px;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .signature-controls button,
        .signature-controls label {
            padding: 8px 16px;
            font-size: 14px;
            border-radius: 4px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .clear-btn {
            background: #dc3545;
            color: white;
            border: none;
        }

        .clear-btn:hover {
            background: #c82333;
        }

        .upload-label {
            background: var(--primary-color);
            color: white;
            border: none;
            display: inline-block;
        }

        .upload-label:hover {
            background: #095E2D;
        }

        .upload-input {
            display: none;
        }

        .signature-image {
            max-width: 100%;
            height: auto;
            border: 2px solid var(--border-color);
            border-radius: 5px;
            background: white;
            padding: 10px;
        }

        /* Print Styles */
        @media print {
            body {
                background: white;
                padding: 0;
            }

            .print-controls {
                display: none !important;
            }

            .signature-controls {
                display: none !important;
            }

            .document-container {
                margin: 0;
                box-shadow: none;
                padding: 40px;
                max-width: 100%;
            }

            .editable-field,
            .date-field {
                border-bottom: 1px solid #000;
                background: transparent;
                padding: 2px 0;
            }

            table td input {
                border-bottom: 1px solid #000;
            }

            .signature-canvas {
                border: 1px solid #000;
            }

            .page-break {
                page-break-before: always;
            }

            @page {
                size: letter;
                margin: 0.5in;
            }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .document-container {
                padding: 30px 20px;
                margin: 70px 10px 20px;
            }

            .signature-row {
                grid-template-columns: 1fr;
            }

            .editable-field.wide {
                min-width: 100%;
            }
        }

        /* Loading indicator */
        .loading {
            display: none;
            color: var(--primary-color);
            font-size: 14px;
            margin-top: 10px;
        }

        .loading.active {
            display: block;
        }
        center img {
            max-width: 100%;
        }
    </style>
</head>
<body>
    <!-- Print Button (Fixed at Top) -->
    <div class="print-controls">
        <button class="print-btn" onclick="window.print()">
            🖨️ Print Document
        </button>
    </div>

    <!-- Main Document Container -->
    <div class="document-container">
        <!-- Header with Logo -->
        <div class="document-header">
            <center>
            <img src="header.png" alt="Digital Ox Solution Header">
            </center>
            <div class="company-tagline">
                "We handle the billing, you handle the healing"
            </div>
        </div>

        <!-- Document Title -->
        <h1 class="document-title">DIGITAL MARKETING &amp; WEB DEVELOPMENT<br>SERVICES AGREEMENT</h1>

        <!-- Agreement Opening -->
        <div class="doc-paragraph">
            This Services Agreement ("Agreement") is made and entered into as of 
            <input type="date" class="date-field" id="agreementDate">, by and between:
        </div>

        <div class="doc-paragraph">
            <strong>Digital Ox Solution LLC</strong>, a Texas limited liability company, having its principal office at 
            <strong>17027 Enchanted Cir E, Sugar Land, TX 77498-4833, United States</strong> (hereinafter referred to as "<strong>Agency</strong>" or "<strong>Company</strong>");
        </div>

        <div class="doc-paragraph" style="text-align: center; font-weight: 600;">— AND —</div>

        <div class="doc-paragraph">
            <strong><input type="text" class="editable-field wide" id="clientNameRecital" placeholder="Enter Client Business Name"></strong>, having its principal office at 
            <strong><input type="text" class="editable-field full-width" id="clientAddressRecital" placeholder="Enter Client Address"></strong> 
            (hereinafter referred to as "<strong>Client</strong>").
        </div>

        <div class="doc-paragraph">
            <strong>WHEREAS,</strong> the Agency is engaged in the business of providing digital marketing, website development, search engine optimization (SEO), and related consulting services; and
        </div>

        <div class="doc-paragraph">
            <strong>WHEREAS,</strong> the Client wishes to retain the Agency to provide such services pursuant to the terms and conditions of this Agreement.
        </div>

        <div class="doc-paragraph">
            <strong>NOW, THEREFORE,</strong> in consideration of the foregoing promises and mutual covenants set forth herein, the parties agree as follows:
        </div>

        <!-- Section 1: Services -->
        <h2 class="section-title">1. SERVICES</h2>
        
        <h3 class="subsection-title">1.1 Scope of Work:</h3>
        <div class="doc-paragraph">
            The Agency agrees to provide the following services to the Client (collectively, the "Services"):
        </div>
        <div class="subsection-item">
            <strong>(a) Web Development:</strong> Design, development, and deployment of a professional website, including UI/UX design, responsive coding, and basic on-page SEO setup.
        </div>
        <div class="subsection-item">
            <strong>(b) Digital Marketing:</strong> Search Engine Optimization (SEO), social media management, content marketing, and/or Pay-Per-Click (PPC) advertising as mutually agreed upon in a separate Statement of Work (SOW) or proposal.
        </div>
        <div class="subsection-item">
            <strong>(c) Maintenance & Support:</strong> Ongoing website maintenance, security updates, and performance monitoring (if selected).
        </div>

        <h3 class="subsection-title">1.2 Project Timeline:</h3>
        <div class="doc-paragraph">
            The Agency will use commercially reasonable efforts to complete the Services within the timeline outlined in the project proposal. Delays caused by the Client (e.g., failure to provide content, feedback, or approvals) will result in a corresponding extension of the timeline.
        </div>

        <!-- Section 2: Client Responsibilities -->
        <h2 class="section-title">2. CLIENT RESPONSIBILITIES</h2>
        
        <h3 class="subsection-title">2.1 Provision of Materials:</h3>
        <div class="doc-paragraph">
            The Client agrees to provide the Agency with all necessary content, images, logos, branding guidelines, and access to necessary accounts (e.g., hosting, domain, Google Analytics) to enable the Agency to perform the Services.
        </div>

        <h3 class="subsection-title">2.2 Approvals and Feedback:</h3>
        <div class="doc-paragraph">
            The Client agrees to provide timely feedback and approvals during the design and development process. The Agency is not responsible for delays resulting from the Client's failure to respond within a reasonable timeframe.
        </div>

        <h3 class="subsection-title">2.3 Compliance:</h3>
        <div class="doc-paragraph">
            The Client warrants that any materials provided to the Agency (including text, images, and trademarks) do not infringe on any third-party intellectual property rights. The Client shall be solely responsible for ensuring that its website and marketing materials comply with all applicable laws and regulations (including HIPAA if applicable, though the Agency does not guarantee HIPAA compliance for third-party plugins or tools).
        </div>

        <!-- Section 3: Fees -->
        <h2 class="section-title">3. FEES AND PAYMENT</h2>
        
        <h3 class="subsection-title">3.1 Project Fees:</h3>
        <div class="doc-paragraph">
            The Client agrees to pay the Agency based on the following rates for the Services:
        </div>

        <table>
            <thead>
                <tr>
                    <th>Service Category</th>
                    <th>Description / Scope</th>
                    <th>Contractual Fee</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>Web Development</strong></td>
                    <td>
                        <input type="text" class="editable-field" id="webDesc" placeholder="e.g., 5-page custom website" style="width: 100%;">
                    </td>
                    <td>
                        <input type="text" class="editable-field" id="webFee" placeholder="e.g., $2,500 one-time" style="width: 100%;">
                    </td>
                </tr>
                <tr>
                    <td><strong>Digital Marketing</strong></td>
                    <td>
                        <input type="text" class="editable-field" id="marketingDesc" placeholder="e.g., Monthly SEO & Social Media" style="width: 100%;">
                    </td>
                    <td>
                        <input type="text" class="editable-field" id="marketingFee" placeholder="e.g., $500 / month" style="width: 100%;">
                    </td>
                </tr>
            </tbody>
        </table>

        <h3 class="subsection-title">3.2 Payment Terms:</h3>
        <div class="doc-paragraph">
            For web development projects, a non-refundable deposit of <input type="text" class="editable-field" id="depositPercent" value="50%" style="min-width: 80px;"> is required before work commences. The remaining balance is due upon project completion and prior to final deployment. For ongoing digital marketing services, invoices will be issued monthly and are due within <strong>seven (7) days</strong> of receipt. 
        </div>

        <h3 class="subsection-title">3.3 Late Payments:</h3>
        <div class="doc-paragraph">
            Late payments may result in a suspension of Services. A late fee of <input type="text" class="editable-field" id="lateFee" value="5%" style="min-width: 60px;"> per month may be applied to overdue balances.
        </div>

        <!-- Section 4: Intellectual Property Rights -->
        <h2 class="section-title">4. INTELLECTUAL PROPERTY RIGHTS</h2>
        
        <h3 class="subsection-title">4.1 Transfer of Ownership (Upon Full Payment):</h3>
        <div class="doc-paragraph">
            Upon full and final payment of all fees associated with the Web Development services, the Agency assigns to the Client all rights, title, and interest in the final approved website design and custom code. 
        </div>

        <h3 class="subsection-title">4.2 Agency Retained Rights:</h3>
        <div class="doc-paragraph">
            The Agency retains the right to use the work (including pre-existing code, frameworks, and third-party plugins) for other clients. The Agency also retains the right to display the completed website and marketing materials in its portfolio and marketing materials unless otherwise agreed in writing.
        </div>

        <h3 class="subsection-title">4.3 Third-Party Assets:</h3>
        <div class="doc-paragraph">
            Any third-party assets (e.g., premium plugins, fonts, or stock images) used in the project remain subject to the terms and conditions of their respective licenses. The Client is responsible for purchasing or renewing these licenses unless explicitly included in the Agency's proposal.
        </div>

        <!-- Page Break for Print -->
        <div class="page-break"></div>

        <!-- Section 5: Confidentiality -->
        <h2 class="section-title">5. CONFIDENTIALITY</h2>
        
        <div class="doc-paragraph">
            Each party agrees to keep confidential all non-public information received from the other party in connection with this Agreement. Neither party shall disclose such information to any third party without the prior written consent of the disclosing party, except as required by law or as necessary to perform the Services under this Agreement.
        </div>

        <!-- Section 6: Term and Termination -->
        <h2 class="section-title">6. TERM AND TERMINATION</h2>
        
        <h3 class="subsection-title">6.1 Term:</h3>
        <div class="doc-paragraph">
            For ongoing marketing services, this Agreement shall commence on the Effective Date and continue on a month-to-month basis unless terminated by either party.
        </div>

        <h3 class="subsection-title">6.2 Termination for Convenience:</h3>
        <div class="doc-paragraph">
            Either party may terminate this Agreement for any reason by providing <strong>Thirty (30) days'</strong> written notice to the other party. The Client shall be responsible for paying for all Services rendered up to the date of termination.
        </div>

        <h3 class="subsection-title">6.3 Termination for Breach:</h3>
        <div class="doc-paragraph">
            Either party may terminate this Agreement immediately upon written notice if the other party materially breaches this Agreement and fails to cure such breach within ten (10) days of receiving written notice thereof.
        </div>

        <!-- Section 7: Limitation of Liability -->
        <h2 class="section-title">7. LIMITATIONS OF WARRANTY AND LIABILITY</h2>
        
        <h3 class="subsection-title">7.1 Limited Warranty:</h3>
        <div class="doc-paragraph">
            The Agency warrants that the Services will be performed in a professional and workmanlike manner. However, the Agency does not guarantee specific results, including but not limited to, specific search engine rankings, website traffic, or sales conversions.
        </div>

        <h3 class="subsection-title">7.2 Disclaimer:</h3>
        <div class="doc-paragraph">
            Other than the foregoing limited warranty, all Services are provided "as is", without any warranty whatsoever, whether express or implied, including but not limited to the warranties of merchantability and fitness for a particular purpose.
        </div>

        <h3 class="subsection-title">7.3 Limitation of Liability:</h3>
        <div class="doc-paragraph">
            In no event shall the Agency's liability for damages, regardless of the form of the action, exceed the amount of fees paid by the Client hereunder during the most recent <strong>three (3) months</strong> immediately preceding the event giving rise to the claim. The Agency shall not be liable for any indirect, incidental, special, or consequential damages.
        </div>

        <!-- Section 8: General -->
        <h2 class="section-title">8. GENERAL PROVISIONS</h2>
        
        <h3 class="subsection-title">8.1 Choice of Law and Jurisdiction:</h3>
        <div class="doc-paragraph">
            This Agreement is governed by the laws of the <strong>State of Texas</strong>, United States, without regard to its conflict of law provisions. Any legal action must be brought in the state or federal courts located in Texas.
        </div>

        <h3 class="subsection-title">8.2 Entire Agreement:</h3>
        <div class="doc-paragraph">
            This Agreement constitutes the entire agreement and understanding between the parties concerning the subject matter of this Agreement and supersedes all prior agreements or understandings.
        </div>

        <h3 class="subsection-title">8.3 Notices:</h3>
        <div class="doc-paragraph">
            All communications or notices permitted or required to be given or served under this Agreement shall be in writing via email or postal mailed to the addresses set forth on the first page of this Agreement.
        </div>

        <h3 class="subsection-title">8.4 Counterparts:</h3>
        <div class="doc-paragraph">
            This Agreement may be executed in one or more counterparts, each of which shall constitute all of which shall constitute the same document. Facsimile signatures on any such counterpart shall be binding as originals.
        </div>

        <!-- Signature Section -->
        <div class="signature-section">
            <div class="doc-paragraph" style="font-weight: 600; text-align: center; margin: 30px 0;">
                IN WITNESS WHEREOF, the parties hereto have caused this Agreement to be executed by their respective duly authorized representative as of the Effective Date.
            </div>

            <!-- Client Signature Block -->
            <div class="signature-block">
                <div class="signature-title">CLIENT</div>
                
                <div class="signature-field" style="margin-bottom: 20px;">
                    <label class="signature-label">Business Name:</label>
                    <input type="text" class="editable-field full-width" id="clientEntityName" placeholder="Enter Business Name">
                </div>

                <div class="signature-row">
                    <div class="signature-field">
                        <label class="signature-label">Signature:</label>
                        <div class="signature-pad-container">
                            <canvas class="signature-canvas" id="clientSignatureCanvas" width="350" height="150"></canvas>
                            <div class="signature-controls">
                                <button class="clear-btn" onclick="clearSignature('clientSignatureCanvas')">Clear</button>
                                <label class="upload-label">
                                    Upload Signature
                                    <input type="file" class="upload-input" accept="image/*" onchange="uploadSignature(event, 'clientSignatureCanvas')">
                                </label>
                            </div>
                            <div class="loading" id="clientLoading">Uploading...</div>
                        </div>
                    </div>
                    
                    <div class="signature-field">
                        <label class="signature-label">Date:</label>
                        <input type="date" class="date-field" id="clientDate">
                    </div>
                </div>

                <div class="signature-row">
                    <div class="signature-field">
                        <label class="signature-label">Print Name:</label>
                        <input type="text" class="editable-field full-width" id="clientPrintName" placeholder="Enter Name">
                    </div>
                    
                    <div class="signature-field">
                        <label class="signature-label">Title:</label>
                        <input type="text" class="editable-field full-width" id="clientTitle" placeholder="Enter Title">
                    </div>
                </div>
            </div>

            <!-- Agency Signature Block -->
            <div class="signature-block">
                <div class="signature-title">AGENCY (Digital Ox Solution LLC)</div>
                
                <div class="signature-row">
                    <div class="signature-field">
                        <label class="signature-label">Signature:</label>
                        <div class="signature-pad-container">
                            <img src="ceo-signature.png" alt="Sami Khan Signature" class="signature-image">
                        </div>
                    </div>
                    
                    <div class="signature-field">
                        <label class="signature-label">Date:</label>
                        <input type="date" class="date-field" id="agencyDate">
                    </div>
                </div>

                <div class="signature-row">
                    <div class="signature-field">
                        <label class="signature-label">Print Name:</label>
                        <input type="text" class="editable-field full-width" id="agencyPrintName" value="SAMI KHAN" readonly style="background: transparent; border-bottom: none;">
                    </div>
                    
                    <div class="signature-field">
                        <label class="signature-label">Title:</label>
                        <input type="text" class="editable-field full-width" id="agencyTitle" value="Founder and CEO" readonly style="background: transparent; border-bottom: none;">
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div style="text-align: center; margin-top: 40px; font-size: 12px; color: #666;">
             <center>
                    <img src="footer.png" alt="Digital Ox Solution Footer">
            </center>
        </div>
    </div>

    <!-- JavaScript for Signature Pad Functionality -->
    <script>
        const canvases = {
            clientSignatureCanvas: null
        };

        document.addEventListener('DOMContentLoaded', function() {
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('agreementDate').value = today;
            document.getElementById('clientDate').value = today;
            document.getElementById('agencyDate').value = today;
            
            initSignaturePad('clientSignatureCanvas');
        });

        function initSignaturePad(canvasId) {
            const canvas = document.getElementById(canvasId);
            if (!canvas) return;
            
            const ctx = canvas.getContext('2d');
            let isDrawing = false;
            let lastX = 0;
            let lastY = 0;

            ctx.fillStyle = 'white';
            ctx.fillRect(0, 0, canvas.width, canvas.height);
            
            ctx.strokeStyle = '#000';
            ctx.lineWidth = 2;
            ctx.lineCap = 'round';
            ctx.lineJoin = 'round';

            canvas.addEventListener('mousedown', startDrawing);
            canvas.addEventListener('mousemove', draw);
            canvas.addEventListener('mouseup', stopDrawing);
            canvas.addEventListener('mouseout', stopDrawing);

            canvas.addEventListener('touchstart', handleTouchStart);
            canvas.addEventListener('touchmove', handleTouchMove);
            canvas.addEventListener('touchend', stopDrawing);

            function startDrawing(e) {
                isDrawing = true;
                const rect = canvas.getBoundingClientRect();
                lastX = e.clientX - rect.left;
                lastY = e.clientY - rect.top;
            }

            function draw(e) {
                if (!isDrawing) return;
                
                const rect = canvas.getBoundingClientRect();
                const currentX = e.clientX - rect.left;
                const currentY = e.clientY - rect.top;

                ctx.beginPath();
                ctx.moveTo(lastX, lastY);
                ctx.lineTo(currentX, currentY);
                ctx.stroke();

                lastX = currentX;
                lastY = currentY;
            }

            function stopDrawing() {
                isDrawing = false;
            }

            function handleTouchStart(e) {
                e.preventDefault();
                const touch = e.touches[0];
                const rect = canvas.getBoundingClientRect();
                isDrawing = true;
                lastX = touch.clientX - rect.left;
                lastY = touch.clientY - rect.top;
            }

            function handleTouchMove(e) {
                e.preventDefault();
                if (!isDrawing) return;
                
                const touch = e.touches[0];
                const rect = canvas.getBoundingClientRect();
                const currentX = touch.clientX - rect.left;
                const currentY = touch.clientY - rect.top;

                ctx.beginPath();
                ctx.moveTo(lastX, lastY);
                ctx.lineTo(currentX, currentY);
                ctx.stroke();

                lastX = currentX;
                lastY = currentY;
            }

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

            const loadingEl = document.getElementById('clientLoading');
            if(loadingEl) loadingEl.classList.add('active');

            const reader = new FileReader();
            reader.onload = function(e) {
                const img = new Image();
                img.onload = function() {
                    const { canvas, ctx } = canvases[canvasId];
                    
                    ctx.fillStyle = 'white';
                    ctx.fillRect(0, 0, canvas.width, canvas.height);
                    
                    const scale = Math.min(
                        canvas.width / img.width,
                        canvas.height / img.height
                    );
                    
                    const x = (canvas.width - img.width * scale) / 2;
                    const y = (canvas.height - img.height * scale) / 2;
                    
                    ctx.drawImage(img, x, y, img.width * scale, img.height * scale);
                    
                    if(loadingEl) loadingEl.classList.remove('active');
                };
                img.src = e.target.result;
            };
            reader.readAsDataURL(file);
        }

        // Auto-save functionality
        function autoSave() {
            const formData = {
                agreementDate: document.getElementById('agreementDate').value,
                clientNameRecital: document.getElementById('clientNameRecital').value,
                clientAddressRecital: document.getElementById('clientAddressRecital').value,
                webDesc: document.getElementById('webDesc').value,
                webFee: document.getElementById('webFee').value,
                marketingDesc: document.getElementById('marketingDesc').value,
                marketingFee: document.getElementById('marketingFee').value,
                depositPercent: document.getElementById('depositPercent').value,
                lateFee: document.getElementById('lateFee').value,
                clientEntityName: document.getElementById('clientEntityName').value,
                clientPrintName: document.getElementById('clientPrintName').value,
                clientTitle: document.getElementById('clientTitle').value,
                clientDate: document.getElementById('clientDate').value
            };
            
            localStorage.setItem('digitalMarketingAgreement', JSON.stringify(formData));
        }

        window.addEventListener('load', function() {
            const savedData = localStorage.getItem('digitalMarketingAgreement');
            if (savedData) {
                const formData = JSON.parse(savedData);
                Object.keys(formData).forEach(key => {
                    const element = document.getElementById(key);
                    if (element && formData[key]) element.value = formData[key];
                });
                
                // Sync entity name
                if (formData.clientNameRecital) {
                    document.getElementById('clientEntityName').value = formData.clientNameRecital;
                }
            }
        });

        document.querySelectorAll('input').forEach(input => {
            input.addEventListener('change', autoSave);
        });
    </script>
</body>
</html>