<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Provider Billing Data Form - Digital Ox Solution LLC</title>
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Roboto, Arial, sans-serif;
            max-width: 1000px;
            margin: 20px auto;
            padding: 20px;
            background: #eef2f7;
            color: #333;
        }
        .form-container {
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        }
        .header-logo {
            text-align: center;
            margin-bottom: 20px;
        }
        .header-logo img {
            max-width: 80%;
            height: auto;
        }
        .intro-text {
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 30px;
            color: #526477;
            background: #f8fafc;
            padding: 15px;
            border-left: 4px solid #0D7A3A;
            border-radius: 4px;
        }
        .section-title {
            font-weight: 700;
            margin-top: 35px;
            margin-bottom: 15px;
            font-size: 16px;
            color: #132D47;
            border-bottom: 2px solid #e2e8f0;
            padding-bottom: 8px;
        }
        .field-group {
            margin-bottom: 20px;
        }
        .field-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 5px;
            color: #132D47;
        }
        .field-group input[type="text"] {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #d5dce6;
            border-radius: 8px;
            font-size: 14px;
            background: white;
            transition: 0.2s;
        }
        .field-group input[type="text"]:focus {
            outline: none;
            border-color: #0D7A3A;
            box-shadow: 0 0 0 3px rgba(13, 122, 58, 0.15);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            margin-bottom: 25px;
            font-size: 13px;
        }
        th {
            background: #f8fafc;
            padding: 12px;
            text-align: left;
            border: 1px solid #d5dce6;
            font-weight: 600;
            color: #132D47;
        }
        td {
            padding: 8px;
            border: 1px solid #d5dce6;
        }
        td input {
            width: 100%;
            border: none;
            padding: 6px;
            font-size: 13px;
            background: transparent;
        }
        td input:focus {
            outline: 2px solid #0D7A3A;
            background: #f0fdf4;
            border-radius: 4px;
        }
        .btn-center {
            text-align: center;
            margin-top: 30px;
        }
        .print-btn {
            background: #0D7A3A;
            color: white;
            border: none;
            padding: 14px 32px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(13, 122, 58, 0.2);
        }
        .print-btn:hover {
            background: #095E2D;
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(13, 122, 58, 0.3);
        }
        .footer-logo {
            text-align: center;
            margin-top: 40px;
        }
        .footer-logo img {
            max-width: 100%;
            height: auto;
        }
        @media print {
            body {
                background: white;
                margin: 0;
                padding: 0;
            }
            .form-container {
                box-shadow: none;
                padding: 20px;
                border-radius: 0;
            }
            .print-btn {
                display: none;
            }
            .intro-text {
                border: 1px solid #ccc;
            }
        }
        @media (max-width: 768px) {
            .form-container {
                padding: 20px;
            }
            table {
                font-size: 12px;
            }
        }
    </style>
</head>
<body>
    
    <div class="form-container">
        <div class="header-logo">
            <img src="header.png" alt="Digital Ox Solution" onerror="this.style.display='none'">
        </div>

        <div class="intro-text">
            In the following section, we will require the following information to complete the onboarding process.
            Our billing team will be responsible for on-time and accurate billing, working on any denials,
            performing audits, and qualifying patients.
        </div>

        <div class="field-group">
            <label>Clearinghouse / Billing *</label>
            <input type="text">
        </div>

        <div class="field-group">
            <label>Billing Platform (PM and EHR) *</label>
            <input type="text">
        </div>

        <div class="section-title">Basic Information</div>

        <div class="field-group">
            <label>Tax ID</label>
            <input type="text">
        </div>

        <div class="field-group">
            <label>Group NPI *</label>
            <input type="text">
        </div>

        <div class="field-group">
            <label>Billing Address*</label>
            <input type="text">
        </div>

        <div class="field-group">
            <label>Services Address*</label>
            <input type="text">
        </div>

        <div class="field-group">
            <label>Remit/ Pay to Address:</label>
            <input type="text">
        </div>

        <div class="field-group">
            <label>Medicare PTAN(s)</label>
            <input type="text">
        </div>

        <div class="field-group">
            <label>Numbers of Providers</label>
            <input type="text">
        </div>

        <div class="section-title">Credentialing Status</div>

        <table>
            <thead>
                <tr>
                    <th>Sr. no</th>
                    <th>Insurance</th>
                    <th>Status</th>
                    <th>Provider ID</th>
                    <th>Effective Date</th>
                </tr>
            </thead>
            <tbody>
                <?php for($i=1; $i<=28; $i++): ?>
                <tr>
                    <td><?= $i ?></td>
                    <td><input type="text"></td>
                    <td><input type="text"></td>
                    <td><input type="text"></td>
                    <td><input type="text"></td>
                </tr>
                <?php endfor; ?>
            </tbody>
        </table>

        <div class="section-title">Individual Provider Information</div>

        <table>
            <thead>
                <tr>
                    <th>Sr. no</th>
                    <th>Name</th>
                    <th>Specialty</th>
                    <th>Individual NPI</th>
                    <th>SSN</th>
                </tr>
            </thead>
            <tbody>
                <?php for($i=1; $i<=6; $i++): ?>
                <tr>
                    <td><?= $i ?></td>
                    <td><input type="text"></td>
                    <td><input type="text"></td>
                    <td><input type="text"></td>
                    <td><input type="text"></td>
                </tr>
                <?php endfor; ?>
            </tbody>
        </table>

        <div class="section-title">Access to Billing Software</div>

        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Username</th>
                    <th>Password</th>
                </tr>
            </thead>
            <tbody>
                <tr><td>Clearinghouse/Billing Access</td><td><input type="text"></td><td><input type="text"></td></tr>
                <tr><td>PM Access</td><td><input type="text"></td><td><input type="text"></td></tr>
                <tr><td>EHR Access</td><td><input type="text"></td><td><input type="text"></td></tr>
            </tbody>
        </table>
        
        <div class="footer-logo">
            <img src="footer.png" alt="Digital Ox Solution" onerror="this.style.display='none'">
        </div>

        <div class="btn-center">
            <button class="print-btn" onclick="window.print()">🖨️ Print / Save as PDF</button>
        </div>
    </div>
     
</body>
</html>