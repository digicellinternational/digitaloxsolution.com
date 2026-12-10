<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salary Slip Generator - Digital Ox Solution LLC</title>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #0D7A3A; /* Emerald Green */
            --primary-dark: #095E2D; /* Dark Emerald */
            --secondary: #132D47; /* Navy Blue */
            --accent: #ff6b35;
            --bg-main: #f8fafc;
            --bg-card: #ffffff;
            --text-primary: #132D47;
            --text-secondary: #526477;
            --border: #e2e8f0;
            --shadow: rgba(19, 45, 71, 0.08);
            --shadow-lg: rgba(19, 45, 71, 0.12);
        }

        body {
            font-family: 'IBM Plex Sans', sans-serif;
            background: linear-gradient(135deg, #132D47 0%, #0D7A3A 100%);
            min-height: 100vh;
            padding: 2rem;
            color: var(--text-primary);
            animation: gradientShift 15s ease infinite;
            background-size: 200% 200%;
        }

        @keyframes gradientShift {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
            animation: slideUp 0.6s ease-out;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .controls {
            background: var(--bg-card);
            padding: 1.5rem;
            border-radius: 16px;
            margin-bottom: 2rem;
            box-shadow: 0 8px 32px var(--shadow-lg);
            border: 1px solid rgba(255, 255, 255, 0.6);
            backdrop-filter: blur(10px);
        }

        .controls h3 {
            color: var(--primary-dark);
            margin-bottom: 1rem;
            font-size: 1.1rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .controls h3::before {
            content: '⚙️';
            font-size: 1.2rem;
        }

        .employee-selector {
            margin-bottom: 1.5rem;
            padding: 1rem;
            background: var(--bg-main);
            border-radius: 8px;
            border: 1px solid var(--border);
        }

        .employee-selector label {
            display: block;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
            font-size: 0.95rem;
        }

        .employee-selector select {
            width: 100%;
            padding: 0.75rem;
            border: 2px solid var(--border);
            border-radius: 6px;
            font-family: 'IBM Plex Sans', sans-serif;
            font-size: 1rem;
            font-weight: 500;
            color: var(--text-primary);
            background: white;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .employee-selector select:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(13, 122, 58, 0.1);
        }

        .btn-group {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .btn {
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 8px;
            font-family: 'IBM Plex Sans', sans-serif;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(13, 122, 58, 0.4);
        }

        .btn-secondary {
            background: var(--secondary);
            color: white;
        }

        .btn-secondary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(19, 45, 71, 0.4);
        }

        .btn-accent {
            background: var(--accent);
            color: white;
        }

        .btn-accent:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 107, 53, 0.4);
        }

        .salary-slip {
            background: var(--bg-card);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 20px 60px var(--shadow-lg);
            border: 1px solid var(--border);
            animation: fadeIn 0.8s ease-out 0.2s both;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.95); }
            to { opacity: 1; transform: scale(1); }
        }

        .slip-header {
            color: white;
            position: relative;
            overflow: hidden;
        }

        .slip-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 300px;
            height: 300px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(180deg); }
        }

        .company-info {
            position: relative;
            z-index: 1;
        }

        .company-info img,
        .slip-footer img {
            max-width: 100%;
        }

        .slip-title {
            text-align: center;
            padding: 1.5rem 2rem;
            background: var(--bg-main);
            border-bottom: 2px solid var(--border);
        }

        .slip-title h2 {
            font-size: 1.5rem;
            color: var(--primary-dark);
            font-weight: 700;
            margin-bottom: 0.75rem;
        }

        .date-info {
            display: flex;
            justify-content: center;
            gap: 2rem;
            margin-top: 0.75rem;
            flex-wrap: wrap;
        }

        .date-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.25rem;
        }

        .date-label {
            font-size: 0.8rem;
            color: var(--text-secondary);
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .date-value {
            font-size: 0.95rem;
            color: var(--text-primary);
            font-family: 'JetBrains Mono', monospace;
            font-weight: 600;
            padding: 0.4rem 0.8rem;
            background: white;
            border-radius: 4px;
            border: 1px solid var(--border);
        }

        .date-select, .date-input {
            font-size: 0.95rem;
            color: var(--text-primary);
            font-family: 'JetBrains Mono', monospace;
            font-weight: 600;
            padding: 0.4rem 0.8rem;
            background: white;
            border-radius: 4px;
            border: 2px solid var(--border);
            cursor: pointer;
            transition: all 0.2s ease;
            min-width: 140px;
        }

        .date-select:focus, .date-input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(13, 122, 58, 0.1);
        }

        .date-input::-webkit-calendar-picker-indicator {
            cursor: pointer;
            filter: invert(0.5);
        }

        .slip-body {
            padding: 2rem;
        }

        .section {
            margin-bottom: 2rem;
        }

        .section-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--primary-dark);
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid var(--primary);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1rem;
        }

        .info-item {
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
        }

        .info-label {
            font-size: 0.85rem;
            color: var(--text-secondary);
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .info-value {
            font-size: 1rem;
            color: var(--text-primary);
            font-weight: 600;
            padding: 0.5rem;
            background: var(--bg-main);
            border-radius: 6px;
            border: 1px solid var(--border);
            transition: all 0.2s ease;
            min-height: 40px;
            display: flex;
            align-items: center;
        }

        .earnings-table, .deductions-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }

        .earnings-table th, .deductions-table th {
            background: var(--bg-main);
            padding: 0.75rem;
            text-align: left;
            font-weight: 600;
            color: var(--text-primary);
            border-bottom: 2px solid var(--border);
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .earnings-table td, .deductions-table td {
            padding: 0.75rem;
            border-bottom: 1px solid var(--border);
        }

        .editable-cell {
            background: white;
            border: 1px solid var(--border);
            padding: 0.5rem;
            border-radius: 4px;
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.95rem;
            transition: all 0.2s ease;
        }

        .editable-cell:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(13, 122, 58, 0.1);
        }

        .amount-cell {
            text-align: right;
            font-family: 'JetBrains Mono', monospace;
            font-weight: 600;
            color: var(--primary);
        }

        .summary {
            background: linear-gradient(135deg, var(--bg-main) 0%, #e2e8f0 100%);
            padding: 1.5rem;
            border-radius: 12px;
            margin-top: 2rem;
            border: 2px solid var(--border);
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 0.75rem 0;
            font-size: 1rem;
        }

        .summary-row.total {
            border-top: 3px solid var(--primary);
            margin-top: 0.75rem;
            padding-top: 1rem;
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--primary-dark);
        }

        .summary-label {
            font-weight: 600;
            color: var(--text-primary);
        }

        .summary-value {
            font-family: 'JetBrains Mono', monospace;
            font-weight: 700;
            color: var(--primary);
        }

        .summary-row.total .summary-value {
            color: var(--primary-dark);
            font-size: 1.5rem;
        }

        .slip-footer {
            background: var(--bg-main);
            padding: 2rem;
            border-top: 2px solid var(--border);
            text-align: center;
            color: var(--text-secondary);
            font-size: 0.85rem;
        }

        .disclaimer {
            background: #fff8f0;
            border-top: 2px solid var(--accent);
            padding: 1.25rem 2rem;
            font-size: 0.75rem;
            line-height: 1.6;
            color: var(--text-secondary);
            text-align: left;
        }

        .disclaimer-title {
            font-weight: 700;
            color: var(--accent);
            margin-bottom: 0.5rem;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .add-row-btn {
            margin-top: 0.75rem;
            padding: 0.5rem 1rem;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-family: 'IBM Plex Sans', sans-serif;
            font-size: 0.85rem;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .add-row-btn:hover {
            background: var(--primary-dark);
            transform: translateY(-1px);
        }

        .delete-row-btn {
            background: var(--accent);
            color: white;
            border: none;
            padding: 0.4rem 0.75rem;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.75rem;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .delete-row-btn:hover {
            background: #ff4500;
            transform: scale(1.05);
        }

        .loading {
            text-align: center;
            padding: 1rem;
            color: var(--text-secondary);
            font-style: italic;
        }

        @media print {
            * {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            body {
                background: white !important;
                padding: 0 !important;
                margin: 0 !important;
            }
            .controls {
                display: none !important;
            }
            .container {
                max-width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
            }
            .salary-slip {
                box-shadow: none !important;
                border: none !important;
                border-radius: 0 !important;
                width: 100% !important;
                max-width: 100% !important;
                margin: 0 !important;
            }
            .slip-header {
                padding: 0.8rem 1rem !important;
                page-break-after: avoid;
            }
            .slip-header::before {
                display: none !important;
            }
            .company-info img {
                max-height: 60px !important;
                width: auto !important;
                display: block;
            }
            .slip-title {
                padding: 0.8rem 1rem !important;
                page-break-after: avoid;
            }
            .slip-title h2 {
                font-size: 1.2rem !important;
                margin-bottom: 0.4rem !important;
            }
            .date-info {
                gap: 0.8rem !important;
                margin-top: 0.4rem !important;
            }
            .date-select, .date-input {
                border: 1px solid var(--border) !important;
                background: white !important;
                appearance: none !important;
                -webkit-appearance: none !important;
                -moz-appearance: none !important;
                padding: 0.25rem 0.5rem !important;
                font-size: 0.8rem !important;
                min-width: auto !important;
            }
            .slip-body {
                padding: 0.8rem 1rem !important;
            }
            .section {
                margin-bottom: 0.8rem !important;
                page-break-inside: avoid;
            }
            .section-title {
                font-size: 0.95rem !important;
                margin-bottom: 0.5rem !important;
                padding-bottom: 0.3rem !important;
            }
            .info-grid {
                display: grid !important;
                grid-template-columns: repeat(3, 1fr) !important;
                gap: 0.5rem !important;
            }
            .info-label {
                font-size: 0.7rem !important;
            }
            .info-value {
                font-size: 0.85rem !important;
                padding: 0.3rem 0.4rem !important;
                min-height: auto !important;
            }
            .earnings-table, .deductions-table {
                font-size: 0.85rem !important;
                margin-top: 0.4rem !important;
            }
            .earnings-table th, .deductions-table th,
            .earnings-table td, .deductions-table td {
                padding: 0.4rem !important;
            }
            .editable-cell {
                font-size: 0.8rem !important;
                padding: 0.25rem !important;
                border: 1px solid var(--border) !important;
            }
            .delete-row-btn, .add-row-btn,
            .earnings-table th:last-child, .earnings-table td:last-child,
            .deductions-table th:last-child, .deductions-table td:last-child {
                display: none !important;
            }
            .summary {
                padding: 0.8rem !important;
                margin-top: 0.8rem !important;
                page-break-inside: avoid;
            }
            .summary-row {
                padding: 0.4rem 0 !important;
                font-size: 0.9rem !important;
            }
            .summary-row.total {
                padding-top: 0.6rem !important;
                margin-top: 0.4rem !important;
                font-size: 1rem !important;
            }
            .summary-row.total .summary-value {
                font-size: 1.2rem !important;
            }
            .disclaimer {
                padding: 0.6rem 1rem !important;
                font-size: 0.65rem !important;
                line-height: 1.4 !important;
                page-break-inside: avoid;
            }
            .slip-footer {
                padding: 0.8rem 1rem !important;
                page-break-inside: avoid;
            }
            .slip-footer img {
                max-height: 50px !important;
                width: auto !important;
                display: block;
                margin: 0 auto;
            }
            .slip-footer p {
                display: none !important;
            }
            @page {
                size: A4 portrait;
                margin: 0.5cm;
            }
            html, body {
                height: auto !important;
                overflow: visible !important;
            }
        }

        @media (max-width: 768px) {
            body { padding: 1rem; }
            .info-grid { grid-template-columns: 1fr; }
            .btn-group { flex-direction: column; }
            .btn { width: 100%; justify-content: center; }
            .date-info { gap: 1rem; }
            .date-select, .date-input { min-width: 120px; font-size: 0.85rem; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="controls">
            <h3>Controls</h3>
            
            <!-- Employee Selector -->
            <div class="employee-selector">
                <label for="employeeSelect">Select Employee ID:</label>
                <select id="employeeSelect" onchange="loadEmployeeData()">
                    <option value="">-- Select Employee --</option>
                    <option value="DOS-0001">DOS-0001 - John Doe</option>
                    <option value="DOS-0002">DOS-0002 - Jane Smith</option>
                    <option value="DOS-0003">DOS-0003 - Michael Johnson</option>
                    <option value="DOS-0004">DOS-0004 - Sarah Williams</option>
                    <option value="DOS-0005">DOS-0005 - David Brown</option>
                </select>
            </div>

            <div class="btn-group">
                <button class="btn btn-primary" onclick="toggleEdit()">
                    <span>📝</span> Toggle Edit Mode
                </button>
                <button class="btn btn-secondary" onclick="window.print()">
                    <span>🖨️</span> Print Slip
                </button>
                <button class="btn btn-accent" onclick="resetSlip()">
                    <span>🔄</span> Reset
                </button>
            </div>
        </div>

        <div class="salary-slip" id="salarySlip">
            <div class="slip-header">
                <div class="company-info">
                    <!-- Update this image path to your actual header logo -->
                    <img src="header.png" alt="Digital Ox Solution LLC">
                </div>
            </div>

            <div class="slip-title">
                <h2>SALARY SLIP</h2>
                <div class="date-info">
                    <div class="date-item">
                        <span class="date-label">Month</span>
                        <select class="date-value date-select" id="salaryMonth">
                            <option value="January">January</option>
                            <option value="February">February</option>
                            <option value="March">March</option>
                            <option value="April">April</option>
                            <option value="May">May</option>
                            <option value="June">June</option>
                            <option value="July">July</option>
                            <option value="August">August</option>
                            <option value="September">September</option>
                            <option value="October">October</option>
                            <option value="November">November</option>
                            <option value="December">December</option>
                        </select>
                    </div>
                    <div class="date-item">
                        <span class="date-label">Year</span>
                        <select class="date-value date-select" id="salaryYear">
                            <!-- Years will be populated by JavaScript -->
                        </select>
                    </div>
                    <div class="date-item">
                        <span class="date-label">Pay Date</span>
                        <input type="date" class="date-value date-input" id="payDate" value="2026-01-31">
                    </div>
                </div>
            </div>

            <div class="slip-body">
                <!-- Employee Information -->
                <div class="section">
                    <h3 class="section-title">Employee Information</h3>
                    <div class="info-grid">
                        <div class="info-item">
                            <label class="info-label">Employee ID</label>
                            <div class="info-value" id="empId">-</div>
                        </div>
                        <div class="info-item">
                            <label class="info-label">Employee Name</label>
                            <div class="info-value" id="empName">-</div>
                        </div>
                        <div class="info-item">
                            <label class="info-label">Designation</label>
                            <div class="info-value" id="designation">-</div>
                        </div>
                        <div class="info-item">
                            <label class="info-label">Department</label>
                            <div class="info-value" id="department">-</div>
                        </div>
                        <div class="info-item">
                            <label class="info-label">Date of Joining</label>
                            <div class="info-value" id="doj">-</div>
                        </div>
                        <div class="info-item">
                            <label class="info-label">Bank Account</label>
                            <div class="info-value" id="bankAccount">-</div>
                        </div>
                        <div class="info-item">
                            <label class="info-label">Phone</label>
                            <div class="info-value" id="phone">-</div>
                        </div>
                        <div class="info-item">
                            <label class="info-label">Email</label>
                            <div class="info-value" id="email">-</div>
                        </div>
                    </div>
                </div>

                <!-- Earnings -->
                <div class="section">
                    <h3 class="section-title">Earnings</h3>
                    <table class="earnings-table">
                        <thead>
                            <tr>
                                <th>Description</th>
                                <th style="text-align: right;">Amount (USD)</th>
                                <th style="width: 80px; text-align: center;">Action</th>
                            </tr>
                        </thead>
                        <tbody id="earningsBody">
                            <tr>
                                <td colspan="3" class="loading">Select an employee to view earnings</td>
                            </tr>
                        </tbody>
                    </table>
                    <button class="add-row-btn" onclick="addEarningRow()">+ Add Earning</button>
                </div>

                <!-- Deductions -->
                <div class="section">
                    <h3 class="section-title">Deductions</h3>
                    <table class="deductions-table">
                        <thead>
                            <tr>
                                <th>Description</th>
                                <th style="text-align: right;">Amount (USD)</th>
                                <th style="width: 80px; text-align: center;">Action</th>
                            </tr>
                        </thead>
                        <tbody id="deductionsBody">
                            <tr>
                                <td colspan="3" class="loading">Select an employee to view deductions</td>
                            </tr>
                        </tbody>
                    </table>
                    <button class="add-row-btn" onclick="addDeductionRow()">+ Add Deduction</button>
                </div>

                <!-- Summary -->
                <div class="summary">
                    <div class="summary-row">
                        <span class="summary-label">Total Earnings:</span>
                        <span class="summary-value" id="totalEarnings">USD 0.00</span>
                    </div>
                    <div class="summary-row">
                        <span class="summary-label">Total Deductions:</span>
                        <span class="summary-value" id="totalDeductions">USD 0.00</span>
                    </div>
                    <div class="summary-row total">
                        <span class="summary-label">Net Salary:</span>
                        <span class="summary-value" id="netSalary">USD 0.00</span>
                    </div>
                </div>
            </div>

            <!-- Disclaimer -->
            <div class="disclaimer">
                <div class="disclaimer-title">Disclaimer</div>
                <p>* This is a computer generated salary slip therefore no signature and stamp is required.</p>
                <p>* This salary certificate is being issued upon specific request of the employee. Digital Ox Solution LLC assumes no liability or obligation to any person, banking company, financial institution, bank or any corporate or other entity by virtue or arising out of this salary certificate.</p>
                <p>* For verification email us at contact@digitaloxsolution.com</p>
            </div>

            <div class="slip-footer">
                <!-- Update this image path to your actual footer logo -->
                <img src="footer.png" alt="Digital Ox Solution LLC">
            </div>
        </div>
    </div>

    <script>
        const CURRENCY = 'USD';
        let editMode = true;

        // Initialize year dropdown with years from 2026 onwards
        function initializeYearDropdown() {
            const yearSelect = document.getElementById('salaryYear');
            const currentYear = 2026;
            const numberOfYears = 50;
            
            for (let i = 0; i < numberOfYears; i++) {
                const year = currentYear + i;
                const option = document.createElement('option');
                option.value = year;
                option.textContent = year;
                if (year === currentYear) {
                    option.selected = true;
                }
                yearSelect.appendChild(option);
            }
        }

        // Dummy Employee Database
        const employeeDatabase = {
            "DOS-0001": {
                name: "John Doe",
                designation: "Senior Medical Biller",
                department: "Medical Billing",
                doj: "01/15/2024",
                bankAccount: "XXXX-XXXX-1234",
                phone: "+1 555-0101",
                email: "john.doe@digitaloxsolution.com",
                earnings: [
                    { description: "Basic Salary", amount: 4500 },
                    { description: "Performance Bonus", amount: 500 },
                    { description: "Health Allowance", amount: 300 }
                ],
                deductions: [
                    { description: "Federal Tax", amount: 450 },
                    { description: "State Tax", amount: 150 },
                    { description: "401k Contribution", amount: 200 }
                ]
            },
            "DOS-0002": {
                name: "Jane Smith",
                designation: "Credentialing Specialist",
                department: "Credentialing",
                doj: "03/10/2023",
                bankAccount: "XXXX-XXXX-5678",
                phone: "+1 555-0102",
                email: "jane.smith@digitaloxsolution.com",
                earnings: [
                    { description: "Basic Salary", amount: 4000 },
                    { description: "Overtime Pay", amount: 250 },
                    { description: "Internet Allowance", amount: 100 }
                ],
                deductions: [
                    { description: "Federal Tax", amount: 400 },
                    { description: "State Tax", amount: 120 },
                    { description: "Health Insurance", amount: 150 }
                ]
            },
            "DOS-0003": {
                name: "Michael Johnson",
                designation: "Medical Coder",
                department: "Coding",
                doj: "06/22/2022",
                bankAccount: "XXXX-XXXX-9012",
                phone: "+1 555-0103",
                email: "michael.j@digitaloxsolution.com",
                earnings: [
                    { description: "Basic Salary", amount: 4200 },
                    { description: "Certification Bonus", amount: 300 },
                    { description: "Remote Work Allowance", amount: 150 }
                ],
                deductions: [
                    { description: "Federal Tax", amount: 420 },
                    { description: "State Tax", amount: 130 },
                    { description: "Dental Insurance", amount: 50 }
                ]
            },
            "DOS-0004": {
                name: "Sarah Williams",
                designation: "AR Follow-up Specialist",
                department: "Accounts Receivable",
                doj: "09/05/2023",
                bankAccount: "XXXX-XXXX-3456",
                phone: "+1 555-0104",
                email: "sarah.w@digitaloxsolution.com",
                earnings: [
                    { description: "Basic Salary", amount: 3800 },
                    { description: "Attendance Bonus", amount: 200 },
                    { description: "Transport Allowance", amount: 150 }
                ],
                deductions: [
                    { description: "Federal Tax", amount: 380 },
                    { description: "State Tax", amount: 110 },
                    { description: "401k Contribution", amount: 150 }
                ]
            },
            "DOS-0005": {
                name: "David Brown",
                designation: "Virtual Assistant",
                department: "Administration",
                doj: "11/12/2023",
                bankAccount: "XXXX-XXXX-7890",
                phone: "+1 555-0105",
                email: "david.b@digitaloxsolution.com",
                earnings: [
                    { description: "Basic Salary", amount: 3500 },
                    { description: "Client Retention Bonus", amount: 400 },
                    { description: "Health Allowance", amount: 200 }
                ],
                deductions: [
                    { description: "Federal Tax", amount: 350 },
                    { description: "State Tax", amount: 100 },
                    { description: "Health Insurance", amount: 180 }
                ]
            }
        };

        // Function to load employee data from "database"
        function loadEmployeeData() {
            const empId = document.getElementById('employeeSelect').value;
            
            if (!empId) {
                clearSlip();
                return;
            }

            const employee = employeeDatabase[empId];
            
            if (!employee) {
                alert('Employee data not found!');
                return;
            }

            // Populate employee information
            document.getElementById('empId').textContent = empId;
            document.getElementById('empName').textContent = employee.name;
            document.getElementById('designation').textContent = employee.designation || '-';
            document.getElementById('department').textContent = employee.department || '-';
            document.getElementById('doj').textContent = employee.doj;
            document.getElementById('bankAccount').textContent = employee.bankAccount || '-';
            document.getElementById('phone').textContent = employee.phone || '-';
            document.getElementById('email').textContent = employee.email || '-';

            // Populate earnings table
            const earningsBody = document.getElementById('earningsBody');
            earningsBody.innerHTML = '';
            employee.earnings.forEach(earning => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td><input type="text" class="editable-cell" value="${earning.description}" style="width: 100%;"></td>
                    <td class="amount-cell"><input type="number" class="editable-cell" value="${earning.amount}" style="width: 100%; text-align: right;" onchange="calculateTotal()"></td>
                    <td style="text-align: center;"><button class="delete-row-btn" onclick="deleteRow(this)">Delete</button></td>
                `;
                earningsBody.appendChild(row);
            });

            // Populate deductions table
            const deductionsBody = document.getElementById('deductionsBody');
            deductionsBody.innerHTML = '';
            employee.deductions.forEach(deduction => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td><input type="text" class="editable-cell" value="${deduction.description}" style="width: 100%;"></td>
                    <td class="amount-cell"><input type="number" class="editable-cell" value="${deduction.amount}" style="width: 100%; text-align: right;" onchange="calculateTotal()"></td>
                    <td style="text-align: center;"><button class="delete-row-btn" onclick="deleteRow(this)">Delete</button></td>
                `;
                deductionsBody.appendChild(row);
            });

            // Calculate totals
            calculateTotal();
        }

        function clearSlip() {
            document.getElementById('empId').textContent = '-';
            document.getElementById('empName').textContent = '-';
            document.getElementById('designation').textContent = '-';
            document.getElementById('department').textContent = '-';
            document.getElementById('doj').textContent = '-';
            document.getElementById('bankAccount').textContent = '-';
            document.getElementById('phone').textContent = '-';
            document.getElementById('email').textContent = '-';

            document.getElementById('earningsBody').innerHTML = '<tr><td colspan="3" class="loading">Select an employee to view earnings</td></tr>';
            document.getElementById('deductionsBody').innerHTML = '<tr><td colspan="3" class="loading">Select an employee to view deductions</td></tr>';

            document.getElementById('totalEarnings').textContent = `${CURRENCY} 0.00`;
            document.getElementById('totalDeductions').textContent = `${CURRENCY} 0.00`;
            document.getElementById('netSalary').textContent = `${CURRENCY} 0.00`;
        }

        function calculateTotal() {
            // Calculate total earnings
            const earningInputs = document.querySelectorAll('#earningsBody input[type="number"]');
            let totalEarnings = 0;
            earningInputs.forEach(input => {
                totalEarnings += parseFloat(input.value) || 0;
            });

            // Calculate total deductions
            const deductionInputs = document.querySelectorAll('#deductionsBody input[type="number"]');
            let totalDeductions = 0;
            deductionInputs.forEach(input => {
                totalDeductions += parseFloat(input.value) || 0;
            });

            // Calculate net salary
            const netSalary = totalEarnings - totalDeductions;

            // Update display
            document.getElementById('totalEarnings').textContent = `${CURRENCY} ${totalEarnings.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",")}`;
            document.getElementById('totalDeductions').textContent = `${CURRENCY} ${totalDeductions.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",")}`;
            document.getElementById('netSalary').textContent = `${CURRENCY} ${netSalary.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",")}`;
        }

        function addEarningRow() {
            const tbody = document.getElementById('earningsBody');
            
            // Remove loading message if present
            if (tbody.querySelector('.loading')) {
                tbody.innerHTML = '';
            }
            
            const newRow = document.createElement('tr');
            newRow.innerHTML = `
                <td><input type="text" class="editable-cell" value="New Earning" style="width: 100%;"></td>
                <td class="amount-cell"><input type="number" class="editable-cell" value="0" style="width: 100%; text-align: right;" onchange="calculateTotal()"></td>
                <td style="text-align: center;"><button class="delete-row-btn" onclick="deleteRow(this)">Delete</button></td>
            `;
            tbody.appendChild(newRow);
            calculateTotal();
        }

        function addDeductionRow() {
            const tbody = document.getElementById('deductionsBody');
            
            // Remove loading message if present
            if (tbody.querySelector('.loading')) {
                tbody.innerHTML = '';
            }
            
            const newRow = document.createElement('tr');
            newRow.innerHTML = `
                <td><input type="text" class="editable-cell" value="New Deduction" style="width: 100%;"></td>
                <td class="amount-cell"><input type="number" class="editable-cell" value="0" style="width: 100%; text-align: right;" onchange="calculateTotal()"></td>
                <td style="text-align: center;"><button class="delete-row-btn" onclick="deleteRow(this)">Delete</button></td>
            `;
            tbody.appendChild(newRow);
            calculateTotal();
        }

        function deleteRow(btn) {
            if (confirm('Are you sure you want to delete this row?')) {
                const row = btn.parentElement.parentElement;
                row.remove();
                calculateTotal();
            }
        }

        function toggleEdit() {
            editMode = !editMode;
            const editableElements = document.querySelectorAll('[contenteditable]');
            const inputs = document.querySelectorAll('.editable-cell');
            const deleteButtons = document.querySelectorAll('.delete-row-btn');
            const addButtons = document.querySelectorAll('.add-row-btn');
            const dateSelectors = document.querySelectorAll('.date-select, .date-input');

            editableElements.forEach(el => {
                el.contentEditable = editMode;
                el.style.cursor = editMode ? 'text' : 'default';
            });

            inputs.forEach(input => {
                input.disabled = !editMode;
                input.style.cursor = editMode ? 'text' : 'default';
            });

            deleteButtons.forEach(btn => {
                btn.style.display = editMode ? 'inline-block' : 'none';
            });

            addButtons.forEach(btn => {
                btn.style.display = editMode ? 'inline-block' : 'none';
            });

            dateSelectors.forEach(selector => {
                selector.disabled = !editMode;
            });

            alert(editMode ? 'Edit mode enabled' : 'Edit mode disabled');
        }

        function resetSlip() {
            if (confirm('Are you sure you want to reset the salary slip? All changes will be lost.')) {
                document.getElementById('employeeSelect').value = '';
                document.getElementById('salaryMonth').value = 'January';
                document.getElementById('salaryYear').value = '2026';
                document.getElementById('payDate').value = '2026-01-31';
                clearSlip();
            }
        }

        // Initial setup
        document.addEventListener('DOMContentLoaded', function() {
            initializeYearDropdown();
            clearSlip();
        });
    </script>
</body>
</html>