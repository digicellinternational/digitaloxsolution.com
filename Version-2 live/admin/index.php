<?php
/**
 * Digital Ox Solution LLC - Admin Dashboard
 * Main admin panel with navigation to all tools and resources
 */

// Include authentication check
require_once 'auth_check.php';

// Get user info
$logged_in_user = getLoggedInUser();
$remaining_time = getRemainingSessionTime();
$remaining_minutes = floor($remaining_time / 60);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Admin Dashboard - Digital Ox Solution LLC</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Fira+Code:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #0D7A3A; /* Emerald Green */
            --primary-dark: #095E2D;
            --primary-light: #159447;
            --secondary: #132D47; /* Navy Blue */
            --accent: #ff6b6b;
            --bg-dark: #0a0e1a;
            --bg-card: #1e2337;
            --text-primary: #ffffff;
            --text-secondary: #a8b3cf;
            --border: #2a3247;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background: var(--bg-dark);
            color: var(--text-primary);
            min-height: 100vh;
            line-height: 1.6;
            overflow-x: hidden;
        }

        /* Animated background */
        .bg-animation {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
            overflow: hidden;
            pointer-events: none;
        }

        .bg-animation::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 800px;
            height: 800px;
            background: radial-gradient(circle, rgba(13, 122, 58, 0.15) 0%, transparent 70%);
            border-radius: 50%;
            animation: float 20s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            33% { transform: translate(30px, -30px) rotate(120deg); }
            66% { transform: translate(-20px, 20px) rotate(240deg); }
        }

        /* Container */
        .container {
            position: relative;
            z-index: 1;
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem;
        }

        /* Header */
        .header {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 1.5rem 2rem;
            margin-bottom: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .logo {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            font-weight: 800;
            color: white;
        }

        .header-title h1 {
            font-size: 1.5rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary-light), var(--primary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .header-title p {
            font-size: 0.9rem;
            color: var(--text-secondary);
            margin-top: 0.25rem;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .user-info { text-align: right; }

        .user-name {
            font-weight: 600;
            color: var(--text-primary);
            display: flex;
            align-items: center;
            gap: 0.5rem;
            justify-content: flex-end;
        }

        .user-badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .session-time {
            font-size: 0.85rem;
            color: var(--text-secondary);
            font-family: 'Fira Code', monospace;
            margin-top: 0.25rem;
        }

        .logout-btn {
            padding: 0.75rem 1.5rem;
            background: rgba(255, 107, 107, 0.1);
            border: 1px solid rgba(255, 107, 107, 0.3);
            color: var(--accent);
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .logout-btn:hover {
            background: var(--accent);
            color: white;
            transform: translateY(-2px);
        }

        /* Welcome Section */
        .welcome {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            border-radius: 20px;
            padding: 3rem;
            margin-bottom: 2rem;
            position: relative;
            overflow: hidden;
        }

        .welcome-content { position: relative; z-index: 1; }

        .welcome h2 {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
        }

        .welcome p {
            font-size: 1.1rem;
            opacity: 0.9;
            margin-bottom: 2rem;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 12px;
            padding: 1.5rem;
            transition: all 0.3s ease;
        }

        .stat-card:hover { background: rgba(255, 255, 255, 0.15); }

        .stat-label {
            font-size: 0.85rem;
            opacity: 0.8;
            margin-bottom: 0.5rem;
            text-transform: uppercase;
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 700;
            font-family: 'Fira Code', monospace;
        }

        /* Section Title */
        .section-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .section-title::before {
            content: '';
            width: 4px;
            height: 30px;
            background: linear-gradient(to bottom, var(--primary), var(--primary-light));
            border-radius: 2px;
        }

        /* Cards Grid */
        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 2rem;
            position: relative;
            overflow: hidden;
            transition: all 0.4s ease;
            text-decoration: none;
            display: block;
        }

        .card:hover {
            transform: translateY(-8px);
            border-color: var(--primary);
            box-shadow: 0 20px 60px rgba(13, 122, 58, 0.2);
        }

        .card-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            margin-bottom: 1.5rem;
            transition: all 0.4s ease;
        }

        .card:hover .card-icon { transform: scale(1.1); }

        .card-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 0.75rem;
        }

        .card-description {
            font-size: 0.95rem;
            color: var(--text-secondary);
            margin-bottom: 1rem;
        }

        .card-link {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--primary-light);
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        .card:hover .card-link { gap: 0.75rem; color: var(--primary); }

        .card-badge {
            position: absolute;
            top: 1rem;
            right: 1rem;
            padding: 0.4rem 0.8rem;
            background: rgba(13, 122, 58, 0.15);
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--primary-light);
        }

        /* Company Profile Card */
        .card-profile {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            display: flex;
            align-items: flex-start;
            gap: 1rem;
        }

        .card-profile-icon {
            background: rgba(13, 122, 58, 0.1);
            padding: 1rem;
            border-radius: 12px;
            font-size: 1.5rem;
        }
        
        .card-profile-content h3 {
            font-size: 1.1rem;
            margin-bottom: 0.5rem;
            color: var(--primary-light);
        }
        
        .card-profile-content p {
            font-size: 0.95rem;
            color: var(--text-secondary);
            line-height: 1.5;
            margin-bottom: 0.25rem;
        }

        /* Client Instructions Box */
        .client-instructions {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 2rem;
            margin-top: 2rem;
            margin-bottom: 2rem;
            position: relative;
            overflow: hidden;
        }

        .client-instructions::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: var(--primary);
        }

        .client-instructions h3 {
            font-size: 1.2rem;
            margin-bottom: 1rem;
            color: var(--primary-light);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .client-instructions p {
            font-size: 0.95rem;
            color: var(--text-secondary);
            margin-bottom: 1rem;
            line-height: 1.6;
        }

        .copy-box {
            background: var(--bg-dark);
            padding: 1.5rem;
            border-radius: 8px;
            border: 1px dashed var(--border);
            font-family: 'Fira Code', monospace;
            font-size: 0.9rem;
            color: #e2e8f0;
            white-space: pre-wrap;
            margin-bottom: 1.5rem;
            position: relative;
            user-select: all;
        }

        .copy-box a {
            color: var(--primary-light);
            text-decoration: underline;
        }

        .copy-btn {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: var(--primary);
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.8rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .copy-btn:hover {
            background: var(--primary-dark);
        }

        /* Footer */
        .footer {
            text-align: center;
            padding: 2rem;
            color: var(--text-secondary);
            font-size: 0.9rem;
            border-top: 1px solid var(--border);
            margin-top: 3rem;
        }

        .footer p { margin-bottom: 0.5rem; }

        /* Responsive */
        @media (max-width: 768px) {
            .container { padding: 1rem; }
            .header { flex-direction: column; gap: 1rem; text-align: center; }
            .header-left, .header-right { flex-direction: column; width: 100%; }
            .user-info { text-align: center; }
            .user-name { justify-content: center; }
            .welcome { padding: 2rem; }
            .welcome h2 { font-size: 2rem; }
            .cards-grid { grid-template-columns: 1fr; }
            .card-profile { flex-direction: column; align-items: center; text-align: center; }
        }
    </style>
</head>
<body>
    <div class="bg-animation"></div>

    <div class="container">
        <!-- Header -->
        <header class="header">
            <div class="header-left">
                <div class="logo">DOS</div>
                <div class="header-title">
                    <h1>Digital Ox Solution LLC</h1>
                    <p>Admin Control Panel</p>
                </div>
            </div>
            <div class="header-right">
                <div class="user-info">
                    <div class="user-name">
                        <span>👤 <?php echo htmlspecialchars($logged_in_user); ?></span>
                        <span class="user-badge">Admin</span>
                    </div>
                    <div class="session-time">
                        ⏱️ Session: <?php echo $remaining_minutes; ?> min remaining
                    </div>
                </div>
                <a href="?logout=1" class="logout-btn">
                    <span>🚪</span>
                    <span>Logout</span>
                </a>
            </div>
        </header>

        <!-- Welcome Section -->
        <section class="welcome">
            <div class="welcome-content">
                <h2>Welcome Back! 👋</h2>
                <p>Manage your medical billing operations, salary slips, and credentialing from one central dashboard.</p>
                
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-label">Active Tools</div>
                        <div class="stat-value">8</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-label">Quick Access</div>
                        <div class="stat-value">24/7</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-label">Secure Login</div>
                        <div class="stat-value">✓</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Company Profile Card -->
        <div class="card-profile">
            <div class="card-profile-icon">🏢</div>
            <div class="card-profile-content">
                <h3>Digital Ox Solution LLC</h3>
                <p><strong>📍 Texas, United States</strong></p>
                <p><strong>Registered Address:</strong> 17027 Enchanted Cir E, Sugar Land, TX 77498-4833, United States.</p>
                <p><strong>📞 Phone:</strong> +1 (832) 278-2592 &nbsp;|&nbsp; <strong>✉️ Email:</strong> contact@digitaloxsolution.com</p>
            </div>
        </div>

        <!-- Quick Links Section -->
        <h2 class="section-title">📊 Quick Access Tools</h2>
        
        <div class="cards-grid">
            
            <!-- 1. Business Associate Agreement (Moved to Top) -->
            <a href="business-associate-agreement.php" class="card">
                <span class="card-badge">BAA (HIPAA)</span>
                <div class="card-icon">🛡️</div>
                <h3 class="card-title">Business Associate Agreement</h3>
                <p class="card-description">Modify and download professional Business Associate Agreement.</p>
                <span class="card-link">Open Tool <span>→</span></span>
            </a>

            <!-- 2. Billing Agreement -->
            <a href="billing-services-agreement.php" class="card">
                <span class="card-badge">Billing Agreement</span>
                <div class="card-icon">📋</div>
                <h3 class="card-title">Billing Agreement</h3>
                <p class="card-description">Create and manage professional Billing Agreement with dynamic data.</p>
                <span class="card-link">Open File <span>→</span></span>
            </a>

            <!-- 3. Credentialing Agreement -->
            <a href="credentialing-services-agreement.php" class="card">
                <span class="card-badge">Credentialing</span>
                <div class="card-icon">📋</div>
                <h3 class="card-title">Credentialing Agreement</h3>
                <p class="card-description">Modify and download professional Credentialing Agreement with dynamic data.</p>
                <span class="card-link">Open Tool <span>→</span></span>
            </a>

            <!-- 4. Virtual Assistant Agreement -->
            <a href="virtual-assistant-services-agreement.php" class="card">
                <span class="card-badge">VA Agreement</span>
                <div class="card-icon">🤝</div>
                <h3 class="card-title">Virtual Assistant Agreement</h3>
                <p class="card-description">Manage and generate Virtual Assistant service agreements.</p>
                <span class="card-link">Open Tool <span>→</span></span>
            </a>

            <!-- 5. Web Development & Digital Marketing -->
            <a href="digital-marketing-and-web-development-services-agreement.php" class="card">
                <span class="card-badge">Marketing & Web</span>
                <div class="card-icon">🌐</div>
                <h3 class="card-title">Web & Marketing Agreement</h3>
                <p class="card-description">Manage web development and digital marketing service agreements.</p>
                <span class="card-link">Open Tool <span>→</span></span>
            </a>

            <!-- 6. Credentialing Checklist -->
            <a href="credentialing-checklist-form.php" class="card">
                <span class="card-badge">Essential</span>
                <div class="card-icon">📋</div>
                <h3 class="card-title">Credentialing Checklist</h3>
                <p class="card-description">Complete credentialing verification checklist for healthcare providers.</p>
                <span class="card-link">Open Form <span>→</span></span>
            </a>

            <!-- 7. Provider Billing Data (Billing Form) -->
            <a href="provider-billing-data-form.php" class="card">
                <span class="card-badge">Data Entry</span>
                <div class="card-icon">📊</div>
                <h3 class="card-title">Provider Billing Data</h3>
                <p class="card-description">Manage provider billing information, rates, and payment data.</p>
                <span class="card-link">Enter Data <span>→</span></span>
            </a>

            <!-- 8. Salary Slip -->
            <a href="salary-slip.php" class="card">
                <span class="card-badge">Salary Slip</span>
                <div class="card-icon">💰</div>
                <h3 class="card-title">Salary Slip Generator</h3>
                <p class="card-description">Create and manage professional salary slips with dynamic employee data.</p>
                <span class="card-link">Open Tool <span>→</span></span>
            </a>

        </div>

        <!-- Client Instructions & Copyable Text -->
        <div class="client-instructions">
            <h3>📋 Client Instructions & Quick Links</h3>
            <p>Copy and send this message along with the credentials and links to your clients:</p>
            
            <div class="copy-box" id="clientMessage">
                <button class="copy-btn" onclick="copyToClipboard()">Copy Text</button>
To access the Agreement documents, please use the following login credentials:

Username: client
Password: client14@555

After logging in, please complete all required editable fields. In the signature section, you may either upload an image of your signature or use the pointer tool to sign directly on the document. Once you have completed the form, click the Print button to download the document as a PDF to your computer, then email the completed PDF back to us at "contact@digitaloxsolution.com".

The quick links are:

1. BUSINESS ASSOCIATE AGREEMENT (HIPAA)
https://digitaloxsolution.com/admin/business-associate-agreement.php

2. BILLING SERVICES AGREEMENT
https://digitaloxsolution.com/admin/billing-services-agreement.php

3. Credentialing SERVICES AGREEMENT
https://digitaloxsolution.com/admin/credentialing-services-agreement.php

4. Virtual Assistant Services Agreement
https://digitaloxsolution.com/admin/virtual-assistant-services-agreement.php

5. DIGITAL MARKETING & WEB DEVELOPMENT SERVICES AGREEMENT
https://digitaloxsolution.com/admin/digital-marketing-and-web-development-services-agreement.php

6. CREDENTIALING & RECREDENTIALING CHECKLIST
https://digitaloxsolution.com/admin/credentialing-checklist-form.php

Thank You!
            </div>
        </div>

        <!-- Footer -->
        <footer class="footer">
            <p><strong>Digital Ox Solution LLC</strong> - Professional Medical Billing Solutions</p>
            <p>📍 17027 Enchanted Cir E, Sugar Land, TX 77498-4833, United States.</p>
            <p>📞 +1 (832) 278-2592 | ✉️ contact@digitaloxsolution.com</p>
            <p style="margin-top: 1rem; font-size: 0.8rem; opacity: 0.7;">© <?php echo date('Y'); ?> Digital Ox Solution LLC. All rights reserved. | Protected Area</p>
        </footer>
    </div>

    <script>
        // Session timeout warning
        const remainingMinutes = <?php echo $remaining_minutes; ?>;
        if (remainingMinutes <= 5) {
            console.warn('Session expiring soon! ' + remainingMinutes + ' minutes remaining.');
        }

        // Copy to clipboard function
        function copyToClipboard() {
            const copyText = document.getElementById("clientMessage").innerText;
            // Remove the "Copy Text" button text from the copied content
            const textToCopy = copyText.replace('Copy Text', '').trim();
            
            navigator.clipboard.writeText(textToCopy).then(function() {
                const btn = document.querySelector('.copy-btn');
                const originalText = btn.innerText;
                btn.innerText = 'Copied!';
                btn.style.background = '#159447';
                setTimeout(() => {
                    btn.innerText = originalText;
                    btn.style.background = 'var(--primary)';
                }, 2000);
            }, function(err) {
                alert('Failed to copy text: ', err);
            });
        }
    </script>
</body>
</html>