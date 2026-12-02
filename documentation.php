<?php
// documentation.php
// SkillConnect - Complete A4 Academic Internship Report Viewer & Print Engine
require_once __DIR__ . '/includes/session.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkillConnect - Internship Report Documentation (A4 Print Engine)</title>
    <link rel="icon" type="image/png" href="assets/images/favicon.png">
    <style>
        /* ==========================================================================
           ROOT CONFIGURATION & PALETTES
           ========================================================================== */
        :root {
            --font-serif: 'Times New Roman', Times, 'Liberation Serif', serif;
            --font-sans: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            --font-mono: 'Courier New', Courier, 'JetBrains Mono', monospace;
            --desk-bg: #0f172a;
            --desk-text: #e2e8f0;
            --page-bg: #ffffff;
            --page-text: #111827;
            --page-border: #cbd5e1;
            --accent-blue: #2563eb;
            --accent-hover: #1d4ed8;
            --accent-green: #059669;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            background-color: var(--desk-bg);
            color: var(--desk-text);
            font-family: var(--font-sans);
            line-height: 1.4;
            padding-top: 65px;
            overflow-x: hidden;
        }

        /* ==========================================================================
           FLOATING INTERACTIVE TOOLBAR (SCREEN ONLY)
           ========================================================================== */
        .toolbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 60px;
            background: rgba(15, 23, 42, 0.95);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid #334155;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 24px;
            z-index: 9999;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.4);
        }

        .toolbar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 700;
            font-size: 15px;
            color: #f8fafc;
        }

        .toolbar-brand img {
            height: 26px;
        }

        .toolbar-controls {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .tool-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            font-size: 13px;
            font-weight: 600;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            transition: all 0.15s ease;
            text-decoration: none;
        }

        .btn-print {
            background: var(--accent-blue);
            color: #ffffff;
        }
        .btn-print:hover {
            background: var(--accent-hover);
            transform: translateY(-1px);
        }

        .btn-guide {
            background: #334155;
            color: #e2e8f0;
        }
        .btn-guide:hover {
            background: #475569;
        }

        .page-select {
            padding: 8px 12px;
            background: #1e293b;
            color: #f8fafc;
            border: 1px solid #475569;
            border-radius: 6px;
            font-size: 13px;
            cursor: pointer;
            max-width: 260px;
        }

        /* ==========================================================================
           A4 SHEET SPECIFICATIONS (SCREEN SIMULATION)
           ========================================================================== */
        .document-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 30px;
            padding: 30px 0 60px 0;
        }

        .a4-page {
            width: 210mm;
            min-height: 297mm;
            height: 297mm;
            background: var(--page-bg);
            color: var(--page-text);
            font-family: var(--font-serif);
            /* Left margin 32mm (1.25 in) for spiral/hard binding gutter! */
            padding: 22mm 20mm 20mm 32mm;
            position: relative;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5), 0 0 1px rgba(0,0,0,0.2);
            box-sizing: border-box;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        /* Subtle gutter indicator on screen */
        .a4-page::before {
            content: '';
            position: absolute;
            top: 0;
            bottom: 0;
            left: 32mm;
            width: 1px;
            border-left: 1px dashed rgba(203, 213, 225, 0.4);
            pointer-events: none;
        }

        .page-running-header {
            display: flex;
            justify-content: space-between;
            font-size: 8.5pt;
            color: #64748b;
            border-bottom: 0.5pt solid #cbd5e1;
            padding-bottom: 3px;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .page-running-footer {
            display: flex;
            justify-content: space-between;
            font-size: 8.5pt;
            color: #64748b;
            border-top: 0.5pt solid #cbd5e1;
            padding-top: 4px;
            margin-top: 10px;
        }

        .page-counter {
            font-weight: bold;
            color: #0f172a;
        }

        .page-body {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .page-top-category {
            font-size: 11pt;
            font-weight: bold;
            color: #475569;
            text-align: center;
            margin-bottom: 2px;
            letter-spacing: 0.5px;
        }

        .page-title {
            font-size: 14pt;
            font-weight: bold;
            text-align: center;
            text-transform: uppercase;
            text-decoration: underline;
            margin-bottom: 8px;
            color: #000000;
        }

        .page-text-content {
            font-size: 10.5pt;
            line-height: 1.25;
            text-align: justify;
            text-justify: inter-word;
            color: #111827;
        }

        .page-text-content p {
            margin-bottom: 6px;
        }

        .section-heading {
            font-size: 12pt;
            font-weight: bold;
            margin-top: 8px;
            margin-bottom: 3px;
            color: #000000;
        }

        .section-subheading {
            font-size: 11pt;
            font-weight: bold;
            margin-top: 6px;
            margin-bottom: 2px;
            color: #000000;
        }

        .bullet-item {
            margin-left: 18px;
            margin-bottom: 4px;
            line-height: 1.22;
        }

        .reference-item {
            font-size: 9.5pt;
            line-height: 1.2;
            margin-left: 24px;
            text-indent: -24px;
            margin-bottom: 6px;
        }

        .doc-schema-box {
            font-family: var(--font-mono);
            font-size: 8pt;
            line-height: 1.15;
            background: #f8fafc;
            border: 0.75pt solid #cbd5e1;
            padding: 5px 8px;
            margin: 6px 0;
            white-space: pre;
            overflow: hidden;
            color: #0f172a;
        }

        /* ==========================================================================
           SCREENSHOT DRAG-AND-DROP CONTAINERS
           ========================================================================== */
        .screenshot-container {
            margin-bottom: 6px;
        }

        .screenshot-box {
            height: 76mm;
            border: 1.5px dashed #94a3b8;
            background: #f8fafc;
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            overflow: hidden;
            position: relative;
            transition: all 0.2s ease;
        }

        .screenshot-box:hover {
            border-color: var(--accent-blue);
            background: #eff6ff;
        }

        .screenshot-placeholder {
            text-align: center;
            color: #64748b;
            padding: 10px;
        }

        .placeholder-icon {
            margin-bottom: 4px;
            color: #475569;
        }

        .placeholder-title {
            display: block;
            font-weight: 600;
            font-size: 11px;
            color: #1e293b;
        }

        .placeholder-hint {
            display: block;
            font-size: 10px;
            color: #94a3b8;
            margin-top: 2px;
        }

        .screenshot-img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: block;
            background: #000000;
        }

        .figure-caption {
            font-size: 9pt;
            font-style: italic;
            text-align: center;
            margin-top: 3px;
            margin-bottom: 6px;
            color: #334155;
        }

        /* ==========================================================================
           PRINT STYLES FOR NATIVE BROWSER A4 PDF GENERATION
           ========================================================================== */
        @media print {
            @page {
                size: A4 portrait;
                margin: 0;
            }

            html, body {
                background: #ffffff !important;
                margin: 0 !important;
                padding: 0 !important;
                color: #000000 !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            .toolbar, .no-print {
                display: none !important;
            }

            .document-container {
                padding: 0 !important;
                gap: 0 !important;
            }

            .a4-page {
                width: 210mm !important;
                height: 297mm !important;
                min-height: 297mm !important;
                max-height: 297mm !important;
                margin: 0 !important;
                padding: 22mm 20mm 20mm 32mm !important;
                box-shadow: none !important;
                border: none !important;
                page-break-after: always !important;
                break-after: page !important;
                overflow: hidden !important;
            }

            .a4-page::before {
                display: none !important;
            }

            .screenshot-box {
                border: 0.5pt solid #cbd5e1 !important;
            }

            .doc-schema-box {
                background: #ffffff !important;
                border: 0.5pt solid #000000 !important;
            }
        }
    </style>
</head>
<body>

    <!-- INTERACTIVE FLOATING TOOLBAR -->
    <div class="toolbar no-print">
        <div class="toolbar-brand">
            <img src="assets/images/skillconnect-logo.svg" alt="SkillConnect" onerror="this.style.display='none'">
            <span>Internship Report Documentation (A4 Engine)</span>
        </div>
        <div class="toolbar-controls">
            <select class="page-select" onchange="jumpToPage(this.value)">
                <option value="page-11">Page 11: DESCRIPTION OF WORK...</option><option value="page-12">Page 12: PROJECT UI – PRE-LOGIN LANDING PAGE...</option><option value="page-13">Page 13: PROJECT UI – USER REGISTRATION INTE...</option><option value="page-14">Page 14: PROJECT UI – USER LOGIN INTERFACE...</option><option value="page-15">Page 15: PROJECT UI – TRAINEE DASHBOARD...</option><option value="page-16">Page 16: PROJECT UI – TRAINER TEACHING DASHB...</option><option value="page-17">Page 17: PROJECT UI – MENTOR DISCOVERY &amp; SEA...</option><option value="page-18">Page 18: PROJECT UI – SAVED MENTORS DIRECTOR...</option><option value="page-19">Page 19: PROJECT UI – TRAINEE MENTORSHIP HUB...</option><option value="page-20">Page 20: PROJECT UI – TRAINER INBOUND REQUES...</option><option value="page-21">Page 21: PROJECT UI – DIRECT MESSAGING INTER...</option><option value="page-22">Page 22: PROJECT UI – USER PROFILE &amp; SKILLS...</option><option value="page-23">Page 23: PROJECT UI – ACCOUNT SETTINGS, PROF...</option><option value="page-24">Page 24: PROJECT UI – ADMINISTRATOR DASHBOAR...</option><option value="page-25">Page 25: PROJECT UI – ADMIN USER MANAGEMENT ...</option><option value="page-26">Page 26: PROJECT UI – ADMIN SKILL DIRECTORY ...</option><option value="page-27">Page 27: PROJECT UI – ADMIN USER AUDIT &amp; PRO...</option><option value="page-28">Page 28: DATABASE DESIGN – USERS TABLE...</option><option value="page-29">Page 29: DATABASE DESIGN – SKILLS TABLE...</option><option value="page-30">Page 30: DATABASE DESIGN – USER_SKILLS JUNCT...</option><option value="page-31">Page 31: DATABASE DESIGN – MENTORSHIPS TABLE...</option><option value="page-32">Page 32: DATABASE DESIGN – NOTIFICATIONS TAB...</option><option value="page-33">Page 33: DATABASE DESIGN – SAVED TRAINERS TA...</option><option value="page-34">Page 34: DATABASE DESIGN – ENTITY-RELATIONSH...</option><option value="page-35">Page 35: ABSTRACT...</option><option value="page-36">Page 36: SCOPE OF THE SYSTEM...</option><option value="page-37">Page 37: SOFTWARE REQUIREMENTS...</option><option value="page-38">Page 38: HARDWARE REQUIREMENTS...</option><option value="page-39">Page 39: NEW METHODS APPLIED &amp; LEARNING OUTC...</option><option value="page-40">Page 40: REFERENCES...</option><option value="page-41">Page 41: CONCLUSION...</option>
            </select>
            <button type="button" class="tool-btn btn-print" onclick="window.print()">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polyline points="6 9 6 2 18 2 18 9"></polyline>
                    <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                    <rect x="6" y="14" width="12" height="8"></rect>
                </svg>
                <span>Print to A4 PDF</span>
            </button>
            <a href="admin/dashboard.php" class="tool-btn btn-guide">Admin Panel &rarr;</a>
        </div>
    </div>

    <!-- DOCUMENT CONTAINER: 31 CONTINUOUS A4 PAGES -->
    <div class="document-container">
        
    <section class="a4-page" id="page-11" data-page="11">
        <header class="page-running-header">
            <span>SkillConnect &bull; 5th Semester Internship Report</span>
            <span>Bankura Sammilani College</span>
        </header>
        
        <main class="page-body">
            <h1 class="page-title">DESCRIPTION OF WORK</h1>
            
            <div class="page-text-content">
                <div class="page-top-category">DESCRIPTION OF WORK</div>
<h3 class="section-subheading">1. Name of the Internship:</h3>
<p>Web Development Internship (Full-Stack PHP, MySQL, and Responsive UI Engineering).</p>
<h3 class="section-subheading">2. Relevance of Internship to the Academic Curriculum:</h3>
<p>This internship bridges academic computer science theory with industry-grade software engineering. The project synthesizes core subjects from the university curriculum, including Database Management Systems (relational schema design, normalization, foreign key constraints, and transactional ACID properties), Object-Oriented Programming (modular PHP architecture, encapsulation, and DRY design principles), Web Technologies (semantic HTML5, modern CSS3 layout engines, and asynchronous JavaScript DOM manipulation), and Information Security (defensive programming against SQL Injection via PDO prepared statements, Cross-Site Scripting sanitization, and Cross-Site Request Forgery mitigation).</p>
<h3 class="section-subheading">3. Name and Description of the IPO:</h3>
<p>Internship Provider Organization (IPO): SkillConnect Engineering Labs / Academic Project Division. Description: An independent educational technology initiative focused on peer-to-peer knowledge transfer, academic collaboration systems, and full-stack web applications designed to bridge the gap between experienced student trainers and novice learners.</p>
<h3 class="section-subheading">4. Tailored Internship Objectives:</h3>
<li class="bullet-item">Objective 1: Architectural Design &amp; System Modeling</li>
<p>To architect and implement a robust, role-based peer-to-peer mentorship platform (&quot;SkillConnect&quot;) using procedural and object-oriented PHP 8.x, backed by a normalized MySQL relational database.</p>
<li class="bullet-item">Objective 2: Relational Database Engineering</li>
<p>To engineer an efficient multi-table database schema enforcing referential integrity across users, competencies, mentorship agreements, bookmarks, and direct messages without data redundancy.</p>
<li class="bullet-item">Objective 3: Defensive Web Application Security</li>
<p>To implement comprehensive defense-in-depth security standards, including bcrypt password hashing, PDO parameterized queries to prevent SQLi, context-aware output escaping to prevent XSS, and session-bound CSRF token validation.</p>
<li class="bullet-item">Objective 4: Responsive UI/UX &amp; Dual-Theme Architecture</li>
<p>To develop an accessible, responsive user interface utilizing modern CSS Grid, Flexbox, and CSS custom variables supporting persistent Light and Dark visual modes across desktop and mobile form factors.</p>
<li class="bullet-item">Objective 5: Back-Office Administration &amp; Governance</li>
<p>To build a dedicated administrative portal featuring analytics dashboards, user moderation controls, transactional account deletion, and taxonomy management for platform oversight.</p>
            </div>
        </main>
        
        <footer class="page-running-footer">
            <span>Department of Computer Science &bull; Bankura University</span>
            <span class="page-counter">Page 11</span>
        </footer>
    </section>
    
    <section class="a4-page" id="page-12" data-page="12">
        <header class="page-running-header">
            <span>SkillConnect &bull; 5th Semester Internship Report</span>
            <span>Bankura Sammilani College</span>
        </header>
        
        <main class="page-body">
            <h1 class="page-title">PROJECT UI – PRE-LOGIN LANDING PAGE</h1>
            
        <div class="screenshot-container">
            <div class="screenshot-box" id="box-12" onclick="triggerUpload('12')" ondragover="handleDragOver(event)" ondrop="handleDrop(event, '12')">
                <input type="file" id="file-12" accept="image/*" style="display:none;" onchange="handleFile(event, '12')">
                <div class="screenshot-placeholder" id="placeholder-12">
                    <svg class="placeholder-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                        <circle cx="8.5" cy="8.5" r="1.5"></circle>
                        <polyline points="21 15 16 10 5 21"></polyline>
                    </svg>
                    <span class="placeholder-title">Screenshot: Landing Page / Hero Section</span>
                    <span class="placeholder-hint">(Click to upload, drop image, or press Ctrl+V to paste)</span>
                </div>
                <img id="img-12" class="screenshot-img" style="display:none;" alt="Screenshot for Page 12">
            </div>
            <div class="figure-caption">Figure: Landing Page / Hero Section</div>
        </div>
        
            <div class="page-text-content">
                <div class="page-top-category">User Interfaces</div>
<p>Pre-Login Interface (Landing Page – index.php)</p>
<p>The Pre-Login Landing Page serves as the public-facing gateway for visitors, students, and prospective educators. This interface is architected to communicate the platform&#x27;s core educational proposition, establish brand identity, and guide visitors toward exploring available trainers or creating an account.</p>
<p>At the top of the interface, a fixed navigation bar provides brand identity through the SkillConnect logo, intuitive navigation links (How It Works, Features, Explore Trainers), and prominent action triggers for Sign In and Get Started. The hero section features an impactful headline (&quot;Connect, Learn, and Grow with Expert Trainers&quot;), an explanatory sub-headline, and dual call-to-action buttons directing users toward registration or discovery.</p>
<p>Beneath the hero section, the platform presents an interactive feature showcase highlighting three core pillars: Skill-Based Discovery, Structured Mentorship Requests, and Direct Collaborative Messaging. Each feature is encapsulated in an elevated card with custom iconography and descriptive text. A dedicated section outlines the advantages of personalized one-on-one guidance compared to passive video tutorials.</p>
<p>The page also integrates a live preview of popular skill categories (Web Development, Data Structures, Python, Machine Learning), allowing visitors to preview the scope of expertise available. At the bottom, a structured footer displays copyright information, platform documentation links, and institutional credits, combining modern aesthetics with responsive conversion pathways.</p>
            </div>
        </main>
        
        <footer class="page-running-footer">
            <span>Department of Computer Science &bull; Bankura University</span>
            <span class="page-counter">Page 12</span>
        </footer>
    </section>
    
    <section class="a4-page" id="page-13" data-page="13">
        <header class="page-running-header">
            <span>SkillConnect &bull; 5th Semester Internship Report</span>
            <span>Bankura Sammilani College</span>
        </header>
        
        <main class="page-body">
            <h1 class="page-title">PROJECT UI – USER REGISTRATION INTERFACE</h1>
            
        <div class="screenshot-container">
            <div class="screenshot-box" id="box-13" onclick="triggerUpload('13')" ondragover="handleDragOver(event)" ondrop="handleDrop(event, '13')">
                <input type="file" id="file-13" accept="image/*" style="display:none;" onchange="handleFile(event, '13')">
                <div class="screenshot-placeholder" id="placeholder-13">
                    <svg class="placeholder-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                        <circle cx="8.5" cy="8.5" r="1.5"></circle>
                        <polyline points="21 15 16 10 5 21"></polyline>
                    </svg>
                    <span class="placeholder-title">Screenshot: User Registration Form with Role Selection and Live Validation</span>
                    <span class="placeholder-hint">(Click to upload, drop image, or press Ctrl+V to paste)</span>
                </div>
                <img id="img-13" class="screenshot-img" style="display:none;" alt="Screenshot for Page 13">
            </div>
            <div class="figure-caption">Figure: User Registration Form with Role Selection and Live Validation</div>
        </div>
        
            <div class="page-text-content">
                <div class="page-top-category">User Interfaces</div>
<p>Registration Interface (Sign-Up Page – login.php?tab=register)</p>
<p>The Create Account interface is designed with a focused, user-centric layout to ensure a seamless onboarding experience. The interface implements a modern card-based form centered within the viewport, supporting both Dark and Light themes with high-contrast form controls, clear typography, and subtle border accents.</p>
<p>The registration card features a prominent header and a role selector allowing applicants to register as either a Trainee (learner) or a Trainer. The form prompts for essential user credentials, including legal Full Name, Email Address, Account Password, and Experience Level (Beginner, Intermediate, or Advanced).</p>
<p>Real-time client-side validation gives immediate visual feedback on password complexity, required fields, and email syntax. The interface also incorporates secure CSRF tokens embedded within hidden form elements to defend against automated registration exploits and request tampering.</p>
<p>Upon form submission, the backend securely validates inputs, hashes passwords using bcrypt, initializes the account record in the MySQL database, and redirects the user into an automated onboarding session. The interface minimizes friction while gathering necessary academic and identity credentials.</p>
            </div>
        </main>
        
        <footer class="page-running-footer">
            <span>Department of Computer Science &bull; Bankura University</span>
            <span class="page-counter">Page 13</span>
        </footer>
    </section>
    
    <section class="a4-page" id="page-14" data-page="14">
        <header class="page-running-header">
            <span>SkillConnect &bull; 5th Semester Internship Report</span>
            <span>Bankura Sammilani College</span>
        </header>
        
        <main class="page-body">
            <h1 class="page-title">PROJECT UI – USER LOGIN INTERFACE</h1>
            
        <div class="screenshot-container">
            <div class="screenshot-box" id="box-14" onclick="triggerUpload('14')" ondragover="handleDragOver(event)" ondrop="handleDrop(event, '14')">
                <input type="file" id="file-14" accept="image/*" style="display:none;" onchange="handleFile(event, '14')">
                <div class="screenshot-placeholder" id="placeholder-14">
                    <svg class="placeholder-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                        <circle cx="8.5" cy="8.5" r="1.5"></circle>
                        <polyline points="21 15 16 10 5 21"></polyline>
                    </svg>
                    <span class="placeholder-title">Screenshot: User Sign-In Form with Validation and Password Recovery Link</span>
                    <span class="placeholder-hint">(Click to upload, drop image, or press Ctrl+V to paste)</span>
                </div>
                <img id="img-14" class="screenshot-img" style="display:none;" alt="Screenshot for Page 14">
            </div>
            <div class="figure-caption">Figure: User Sign-In Form with Validation and Password Recovery Link</div>
        </div>
        
            <div class="page-text-content">
                <div class="page-top-category">User Interfaces</div>
<p>Login Interface (Sign-In Page – login.php?tab=login)</p>
<p>The User Login interface serves as the primary authentication gate for returning students, trainers, and system administrators. The interface shares a unified, tabbed authentication card with the registration form, allowing users to toggle between Sign In and Create Account without navigating to external URLs.</p>
<p>The interface presents two primary input fields: Email Address and Password. Each field features distinct visual focus outlines, accessible placeholders, and descriptive labels. An integrated &quot;Forgot Password?&quot; hyperlink is positioned directly adjacent to the password field, routing users to self-service recovery workflows.</p>
<p>Below the credential inputs, a prominent &quot;Sign In&quot; button triggers the authentication pipeline. The interface gracefully renders contextual feedback alerts: invalid credentials, account lockouts, and registration success notifications are displayed in clean flash banners directly above the input fields.</p>
<p>Architecturally, the form submits credentials over POST to backend validation handlers that verify bcrypt password hashes using `password_verify()`. Upon successful authentication, a session fixation defense regenerates the session ID, sets role-based permissions, and routes users to their respective dashboards.</p>
            </div>
        </main>
        
        <footer class="page-running-footer">
            <span>Department of Computer Science &bull; Bankura University</span>
            <span class="page-counter">Page 14</span>
        </footer>
    </section>
    
    <section class="a4-page" id="page-15" data-page="15">
        <header class="page-running-header">
            <span>SkillConnect &bull; 5th Semester Internship Report</span>
            <span>Bankura Sammilani College</span>
        </header>
        
        <main class="page-body">
            <h1 class="page-title">PROJECT UI – TRAINEE DASHBOARD</h1>
            
        <div class="screenshot-container">
            <div class="screenshot-box" id="box-15" onclick="triggerUpload('15')" ondragover="handleDragOver(event)" ondrop="handleDrop(event, '15')">
                <input type="file" id="file-15" accept="image/*" style="display:none;" onchange="handleFile(event, '15')">
                <div class="screenshot-placeholder" id="placeholder-15">
                    <svg class="placeholder-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                        <circle cx="8.5" cy="8.5" r="1.5"></circle>
                        <polyline points="21 15 16 10 5 21"></polyline>
                    </svg>
                    <span class="placeholder-title">Screenshot: Trainee Dashboard with Skills Added, My Trainers, and Quick Actions</span>
                    <span class="placeholder-hint">(Click to upload, drop image, or press Ctrl+V to paste)</span>
                </div>
                <img id="img-15" class="screenshot-img" style="display:none;" alt="Screenshot for Page 15">
            </div>
            <div class="figure-caption">Figure: Trainee Dashboard with Skills Added, My Trainers, and Quick Actions</div>
        </div>
        
            <div class="page-text-content">
                <div class="page-top-category">User Interfaces</div>
<p>Trainee Dashboard Interface (dashboard.php – Trainee View)</p>
<p>The Trainee Dashboard serves as the central operational workspace for student learners upon login. It provides an immediate, personalized overview of the student&#x27;s learning progress, active trainer connections, and platform shortcuts within a clean, distraction-free environment.</p>
<p>At the top of the interface, a personalized greeting displays the student&#x27;s name alongside an encouraging status tagline. Directly beneath, an analytical metric grid presents four key performance indicator (KPI) cards: &quot;Skills Added&quot; (tracking competencies out of the maximum 3), &quot;My Trainers&quot; (displaying active connections), &quot;Pending Requests&quot; (highlighting proposals awaiting review), and &quot;Saved Trainers&quot; (tracking bookmarked trainers).</p>
<p>The middle section houses a &quot;Quick Actions&quot; container offering rapid navigation to primary modules: Find Trainers, Edit Profile, Manage Skills, and Bookmarked Trainers. Below the quick actions, the dashboard renders an active connections carousel displaying interactive cards of connected trainers with profile avatars, verified badges, experience levels, and direct &quot;Message&quot; buttons.</p>
<p>The layout adapts responsively across mobile, tablet, and desktop screens. It balances high-level progress monitoring with immediate operational triggers, enabling learners to track active mentorships and explore new subject areas efficiently.</p>
            </div>
        </main>
        
        <footer class="page-running-footer">
            <span>Department of Computer Science &bull; Bankura University</span>
            <span class="page-counter">Page 15</span>
        </footer>
    </section>
    
    <section class="a4-page" id="page-16" data-page="16">
        <header class="page-running-header">
            <span>SkillConnect &bull; 5th Semester Internship Report</span>
            <span>Bankura Sammilani College</span>
        </header>
        
        <main class="page-body">
            <h1 class="page-title">PROJECT UI – TRAINER TEACHING DASHBOARD</h1>
            
        <div class="screenshot-container">
            <div class="screenshot-box" id="box-16" onclick="triggerUpload('16')" ondragover="handleDragOver(event)" ondrop="handleDrop(event, '16')">
                <input type="file" id="file-16" accept="image/*" style="display:none;" onchange="handleFile(event, '16')">
                <div class="screenshot-placeholder" id="placeholder-16">
                    <svg class="placeholder-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                        <circle cx="8.5" cy="8.5" r="1.5"></circle>
                        <polyline points="21 15 16 10 5 21"></polyline>
                    </svg>
                    <span class="placeholder-title">Screenshot: Trainer Dashboard showing Mentoring KPI Cards, Active Trainees, and Inbound Request Alerts</span>
                    <span class="placeholder-hint">(Click to upload, drop image, or press Ctrl+V to paste)</span>
                </div>
                <img id="img-16" class="screenshot-img" style="display:none;" alt="Screenshot for Page 16">
            </div>
            <div class="figure-caption">Figure: Trainer Dashboard showing Mentoring KPI Cards, Active Trainees, and Inbound Request Alerts</div>
        </div>
        
            <div class="page-text-content">
                <div class="page-top-category">User Interfaces</div>
<p>Trainer Teaching Dashboard (dashboard.php – Trainer View)</p>
<p>The Trainer Dashboard provides educators and industry trainers with an analytics-driven home interface tailored specifically to instructional workflows. Upon logging in with an account assigned the `trainer` role, the system dynamically presents instructor-centric performance indicators, student engagement summaries, and actionable task notifications.</p>
<p>At the top of the interface, a welcome banner acknowledges the instructor and summarizes their teaching footprint. Beneath the welcome banner, four primary KPI cards render real-time metrics: &quot;Skills Taught&quot; (displaying verified teaching competencies), &quot;Active Trainees&quot; (tracking accepted student connections), &quot;Pending Proposals&quot; (alerting the trainer to unreviewed student applications), and &quot;Total Conversations&quot; (reflecting active direct messaging threads).</p>
<p>The core of the dashboard presents the &quot;Active Students&quot; directory carousel. This container displays cards for each student currently being mentored, complete with student avatars, learning focus tags, and direct one-click buttons to resume private chat dialogues. If incoming requests exist, a high-priority alert card surfaces at the top of the workspace, displaying a direct shortcut to the request review hub.</p>
<p>The lower dashboard region features an instructor-oriented &quot;Quick Actions&quot; container, allowing trainers to update their professional bio, expand their taught skill directory, or view student feedback. By cleanly separating instructor responsibilities from learner workflows, the Trainer Dashboard delivers a focused environment that supports efficient mentorship tracking.</p>
            </div>
        </main>
        
        <footer class="page-running-footer">
            <span>Department of Computer Science &bull; Bankura University</span>
            <span class="page-counter">Page 16</span>
        </footer>
    </section>
    
    <section class="a4-page" id="page-17" data-page="17">
        <header class="page-running-header">
            <span>SkillConnect &bull; 5th Semester Internship Report</span>
            <span>Bankura Sammilani College</span>
        </header>
        
        <main class="page-body">
            <h1 class="page-title">PROJECT UI – MENTOR DISCOVERY &amp; SEARCH FILTERS</h1>
            
        <div class="screenshot-container">
            <div class="screenshot-box" id="box-17" onclick="triggerUpload('17')" ondragover="handleDragOver(event)" ondrop="handleDrop(event, '17')">
                <input type="file" id="file-17" accept="image/*" style="display:none;" onchange="handleFile(event, '17')">
                <div class="screenshot-placeholder" id="placeholder-17">
                    <svg class="placeholder-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                        <circle cx="8.5" cy="8.5" r="1.5"></circle>
                        <polyline points="21 15 16 10 5 21"></polyline>
                    </svg>
                    <span class="placeholder-title">Screenshot: Trainer Search Interface with Keyword Bar, Skill Filters, and Trainer Cards</span>
                    <span class="placeholder-hint">(Click to upload, drop image, or press Ctrl+V to paste)</span>
                </div>
                <img id="img-17" class="screenshot-img" style="display:none;" alt="Screenshot for Page 17">
            </div>
            <div class="figure-caption">Figure: Trainer Search Interface with Keyword Bar, Skill Filters, and Trainer Cards</div>
        </div>
        
            <div class="page-text-content">
                <div class="page-top-category">User Interfaces</div>
<p>Trainer Discovery Interface (search.php)</p>
<p>The Trainer Discovery interface is the central matching hub of SkillConnect, enabling trainees to locate, filter, and evaluate trainers based on specific technical domains, names, or seniority levels. The layout pairs an interactive top filtering bar with a responsive multi-column grid of trainer profiles.</p>
<p>The search header features a keyword input allowing users to search by instructor name or bio keywords. Adjacent to the search bar, a dynamic skill filter dropdown automatically populates with technical categories indexed in the database (e.g., PHP, JavaScript, Python, Data Science), alongside an experience level filter (All Levels, Beginner, Intermediate, Advanced).</p>
<p>Matching results are displayed as elevated trainer cards. Each card renders the trainer&#x27;s profile photograph, full name, experience tier badge, and a truncated biographical excerpt. Crucially, the card displays the trainer&#x27;s taught competencies as clickable badge pills, enabling users to refine searches by clicking on specific skill tags.</p>
<p>Each card integrates a primary &quot;View Profile&quot; button to examine full trainer dossiers and an interactive bookmark trigger that saves the trainer to the student&#x27;s personal shortlist. The discovery interface delivers high performance, clean visual organization, and frictionless navigation across large trainer directories.</p>
            </div>
        </main>
        
        <footer class="page-running-footer">
            <span>Department of Computer Science &bull; Bankura University</span>
            <span class="page-counter">Page 17</span>
        </footer>
    </section>
    
    <section class="a4-page" id="page-18" data-page="18">
        <header class="page-running-header">
            <span>SkillConnect &bull; 5th Semester Internship Report</span>
            <span>Bankura Sammilani College</span>
        </header>
        
        <main class="page-body">
            <h1 class="page-title">PROJECT UI – SAVED MENTORS DIRECTORY</h1>
            
        <div class="screenshot-container">
            <div class="screenshot-box" id="box-18" onclick="triggerUpload('18')" ondragover="handleDragOver(event)" ondrop="handleDrop(event, '18')">
                <input type="file" id="file-18" accept="image/*" style="display:none;" onchange="handleFile(event, '18')">
                <div class="screenshot-placeholder" id="placeholder-18">
                    <svg class="placeholder-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                        <circle cx="8.5" cy="8.5" r="1.5"></circle>
                        <polyline points="21 15 16 10 5 21"></polyline>
                    </svg>
                    <span class="placeholder-title">Screenshot: Trainee Saved Trainers / Bookmarks Page with Remove/Connect Actions</span>
                    <span class="placeholder-hint">(Click to upload, drop image, or press Ctrl+V to paste)</span>
                </div>
                <img id="img-18" class="screenshot-img" style="display:none;" alt="Screenshot for Page 18">
            </div>
            <div class="figure-caption">Figure: Trainee Saved Trainers / Bookmarks Page with Remove/Connect Actions</div>
        </div>
        
            <div class="page-text-content">
                <div class="page-top-category">User Interfaces</div>
<p>Saved Trainers Directory (saved_trainers.php)</p>
<p>The Saved Trainers interface functions as a dedicated bookmarking repository exclusively available to authenticated trainees. Recognizing that students frequently evaluate multiple prospective instructors before committing to a formal mentorship request, this interface allows learners to bookmark high-performing trainers and review them in a consolidated workspace.</p>
<p>At the top of the interface, a clear header introduces the collection, accompanied by an active counter indicating the number of trainers currently saved to the trainee&#x27;s personal repository. If no trainers have been shortlisted, the view renders an empty-state container featuring custom SVG bookmark iconography and a direct call-to-action button routing the learner to the discovery directory.</p>
<p>When populated, the interface arranges saved trainers into a multi-column responsive grid of elevated profile cards. Each card displays the trainer&#x27;s profile avatar, verified full name, experience tier, and biographical excerpt. To optimize database efficiency and eliminate $N+1$ query overhead, the backend fetches all mapped skills across the shortlisted trainers via a single batch parameterized SQL query.</p>
<p>Each card integrates a dual-action control suite: a primary button that opens direct messaging or triggers a formal mentorship application modal, and a secondary &quot;Remove Bookmark&quot; action. The bookmark removal executes asynchronously via `actions/saved_trainer_process.php` with CSRF validation, updating the underlying `saved_trainers` table and providing clear visual feedback.</p>
            </div>
        </main>
        
        <footer class="page-running-footer">
            <span>Department of Computer Science &bull; Bankura University</span>
            <span class="page-counter">Page 18</span>
        </footer>
    </section>
    
    <section class="a4-page" id="page-19" data-page="19">
        <header class="page-running-header">
            <span>SkillConnect &bull; 5th Semester Internship Report</span>
            <span>Bankura Sammilani College</span>
        </header>
        
        <main class="page-body">
            <h1 class="page-title">PROJECT UI – TRAINEE MENTORSHIP HUB (MY MENTORS)</h1>
            
        <div class="screenshot-container">
            <div class="screenshot-box" id="box-19" onclick="triggerUpload('19')" ondragover="handleDragOver(event)" ondrop="handleDrop(event, '19')">
                <input type="file" id="file-19" accept="image/*" style="display:none;" onchange="handleFile(event, '19')">
                <div class="screenshot-placeholder" id="placeholder-19">
                    <svg class="placeholder-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                        <circle cx="8.5" cy="8.5" r="1.5"></circle>
                        <polyline points="21 15 16 10 5 21"></polyline>
                    </svg>
                    <span class="placeholder-title">Screenshot: My Trainers Page showing Connected Trainers and Outgoing Request Statuses</span>
                    <span class="placeholder-hint">(Click to upload, drop image, or press Ctrl+V to paste)</span>
                </div>
                <img id="img-19" class="screenshot-img" style="display:none;" alt="Screenshot for Page 19">
            </div>
            <div class="figure-caption">Figure: My Trainers Page showing Connected Trainers and Outgoing Request Statuses</div>
        </div>
        
            <div class="page-text-content">
                <div class="page-top-category">User Interfaces</div>
<p>Trainee Mentorship Hub (mentorships.php – Trainee View)</p>
<p>The Trainee Mentorship Hub manages the complete lifecycle of mentorship engagements from the student&#x27;s perspective. It aggregates established learning partnerships, outgoing applications awaiting trainer review, and historical interactions into a unified status-driven dashboard.</p>
<p>The interface organizes connections into three distinct tabbed views: &quot;Active Trainers&quot; (accepted agreements), &quot;Pending Requests&quot; (outgoing proposals awaiting instructor action), and &quot;Archived / History&quot; (concluded or declined interactions). Each category displays count badges indicating current volume.</p>
<p>In the Active Trainers section, each trainer card displays contact details, assigned skills, and direct &quot;Send Message&quot; buttons that link straight to the real-time chat interface. In the Pending Requests section, cards display the submission timestamp and the student&#x27;s introductory note, allowing learners to track their applications transparently.</p>
<p>The interface maintains database consistency through parameterized queries, automatically reflecting status updates when a trainer accepts or declines an application. The hub eliminates ambiguity regarding mentorship status, providing students with structured access to their academic guides.</p>
            </div>
        </main>
        
        <footer class="page-running-footer">
            <span>Department of Computer Science &bull; Bankura University</span>
            <span class="page-counter">Page 19</span>
        </footer>
    </section>
    
    <section class="a4-page" id="page-20" data-page="20">
        <header class="page-running-header">
            <span>SkillConnect &bull; 5th Semester Internship Report</span>
            <span>Bankura Sammilani College</span>
        </header>
        
        <main class="page-body">
            <h1 class="page-title">PROJECT UI – TRAINER INBOUND REQUESTS &amp; APPROVALS</h1>
            
        <div class="screenshot-container">
            <div class="screenshot-box" id="box-20" onclick="triggerUpload('20')" ondragover="handleDragOver(event)" ondrop="handleDrop(event, '20')">
                <input type="file" id="file-20" accept="image/*" style="display:none;" onchange="handleFile(event, '20')">
                <div class="screenshot-placeholder" id="placeholder-20">
                    <svg class="placeholder-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                        <circle cx="8.5" cy="8.5" r="1.5"></circle>
                        <polyline points="21 15 16 10 5 21"></polyline>
                    </svg>
                    <span class="placeholder-title">Screenshot: Trainer View showing Pending Mentorship Requests with Accept/Decline Triggers and Active Trainees</span>
                    <span class="placeholder-hint">(Click to upload, drop image, or press Ctrl+V to paste)</span>
                </div>
                <img id="img-20" class="screenshot-img" style="display:none;" alt="Screenshot for Page 20">
            </div>
            <div class="figure-caption">Figure: Trainer View showing Pending Mentorship Requests with Accept/Decline Triggers and Active Trainees</div>
        </div>
        
            <div class="page-text-content">
                <div class="page-top-category">User Interfaces</div>
<p>Trainer Mentorship &amp; Request Approval Hub (mentorships.php – Trainer View)</p>
<p>The Trainer Mentorship Management interface serves as the primary operational hub for trainers to oversee incoming mentorship proposals, evaluate applicant qualifications, and manage active student connections. The interface dynamically switches its presentation layout when accessed by a logged-in trainer to display administrative decision-making controls.</p>
<p>The focal point of the trainer view is the &quot;Pending Requests&quot; section, highlighting incoming mentorship applications submitted by students. Each request container renders the applicant&#x27;s profile picture, full name, experience level, and applied skills, paired with the student&#x27;s personal introductory message outlining their learning goals. Requests are sorted chronologically with clear submission timestamps.</p>
<p>Alongside each pending proposal, the interface provides intuitive decision triggers: a prominent green &quot;Accept&quot; button and a red &quot;Decline&quot; button. Interacting with these triggers submits an authenticated POST request to `actions/mentorship_process.php` secured by anti-CSRF tokens. Accepting a proposal transitions the database record in `mentorships` from `pending` to `accepted`, triggers an internal alert in the `notifications` table, and unlocks direct messaging between participants.</p>
<p>Directly below pending requests, the interface renders the &quot;Active Trainees&quot; catalog, displaying all students currently under the instructor&#x27;s guidance. Each connected trainee card includes rapid-access shortcuts to initiate private chat dialogues (`messages.php?user_id=X`) or view their complete academic profile (`profile.php`), ensuring structured workload management for educators.</p>
            </div>
        </main>
        
        <footer class="page-running-footer">
            <span>Department of Computer Science &bull; Bankura University</span>
            <span class="page-counter">Page 20</span>
        </footer>
    </section>
    
    <section class="a4-page" id="page-21" data-page="21">
        <header class="page-running-header">
            <span>SkillConnect &bull; 5th Semester Internship Report</span>
            <span>Bankura Sammilani College</span>
        </header>
        
        <main class="page-body">
            <h1 class="page-title">PROJECT UI – DIRECT MESSAGING INTERFACE</h1>
            
        <div class="screenshot-container">
            <div class="screenshot-box" id="box-21" onclick="triggerUpload('21')" ondragover="handleDragOver(event)" ondrop="handleDrop(event, '21')">
                <input type="file" id="file-21" accept="image/*" style="display:none;" onchange="handleFile(event, '21')">
                <div class="screenshot-placeholder" id="placeholder-21">
                    <svg class="placeholder-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                        <circle cx="8.5" cy="8.5" r="1.5"></circle>
                        <polyline points="21 15 16 10 5 21"></polyline>
                    </svg>
                    <span class="placeholder-title">Screenshot: Full-Stretch Edge-to-Edge Direct Messaging Interface with Conversation List and Chat Window</span>
                    <span class="placeholder-hint">(Click to upload, drop image, or press Ctrl+V to paste)</span>
                </div>
                <img id="img-21" class="screenshot-img" style="display:none;" alt="Screenshot for Page 21">
            </div>
            <div class="figure-caption">Figure: Full-Stretch Edge-to-Edge Direct Messaging Interface with Conversation List and Chat Window</div>
        </div>
        
            <div class="page-text-content">
                <div class="page-top-category">User Interfaces</div>
<p>Direct Messaging Interface (messages.php)</p>
<p>The Direct Messaging interface facilitates private, real-time communication between connected trainees and trainers. Architected with a modern full-stretch, edge-to-edge layout, the interface maximizes screen utilization while maintaining structural consistency with the platform&#x27;s global navigation and footer.</p>
<p>The interface is structured as a dual-pane messaging console. The left pane renders the &quot;Conversations&quot; sidebar, listing all active mentorship partners with their profile avatars, online status indicators, full names, role badges (Trainer or Trainee), and previews of the most recent message with timestamps. An active indicator highlights the currently selected conversation.</p>
<p>The right pane houses the primary communication viewport. The conversation header displays the active recipient&#x27;s name, role, and a direct link to view their full profile. The central message thread organizes dialogue balloons chronologically, distinguishing sent messages (accented with primary blue styling) from received messages (neutral surface styling), accompanied by discreet delivery timestamps.</p>
<p>At the base of the chat window, an input bar features an auto-resizing text area, an emoji selector trigger, and a prominent send button. Outgoing messages are dispatched over asynchronous POST requests with CSRF validation, updating conversation state and delivering messages reliably without requiring intrusive full-page reloads.</p>
            </div>
        </main>
        
        <footer class="page-running-footer">
            <span>Department of Computer Science &bull; Bankura University</span>
            <span class="page-counter">Page 21</span>
        </footer>
    </section>
    
    <section class="a4-page" id="page-22" data-page="22">
        <header class="page-running-header">
            <span>SkillConnect &bull; 5th Semester Internship Report</span>
            <span>Bankura Sammilani College</span>
        </header>
        
        <main class="page-body">
            <h1 class="page-title">PROJECT UI – USER PROFILE &amp; SKILLS</h1>
            
        <div class="screenshot-container">
            <div class="screenshot-box" id="box-22" onclick="triggerUpload('22')" ondragover="handleDragOver(event)" ondrop="handleDrop(event, '22')">
                <input type="file" id="file-22" accept="image/*" style="display:none;" onchange="handleFile(event, '22')">
                <div class="screenshot-placeholder" id="placeholder-22">
                    <svg class="placeholder-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                        <circle cx="8.5" cy="8.5" r="1.5"></circle>
                        <polyline points="21 15 16 10 5 21"></polyline>
                    </svg>
                    <span class="placeholder-title">Screenshot: Public Profile Dossier showing Avatar, Bio, Experience Tier, and Skill Badges</span>
                    <span class="placeholder-hint">(Click to upload, drop image, or press Ctrl+V to paste)</span>
                </div>
                <img id="img-22" class="screenshot-img" style="display:none;" alt="Screenshot for Page 22">
            </div>
            <div class="figure-caption">Figure: Public Profile Dossier showing Avatar, Bio, Experience Tier, and Skill Badges</div>
        </div>
        
            <div class="page-text-content">
                <div class="page-top-category">User Interfaces</div>
<p>Public Profile Interface (profile.php)</p>
<p>The Public Profile interface serves as the verified portfolio card for members of the SkillConnect community. It provides visitors, students, and peers with a transparent overview of a user&#x27;s technical competencies, experience background, and mentorship availability.</p>
<p>The profile header showcases a high-resolution circular avatar, the user&#x27;s full name, a role badge, and their experience ranking (Beginner, Intermediate, or Advanced). A prominent action button adapts dynamically based on session context: trainees viewing a trainer see a &quot;Request Mentorship&quot; button, connected users see a &quot;Send Message&quot; trigger, and users viewing their own profile see an &quot;Edit Profile&quot; link.</p>
<p>The body of the profile is organized into structured thematic cards. The &quot;About&quot; section displays the user&#x27;s personal biography and educational background. Directly below, the &quot;Skills &amp; Competencies&quot; section renders verified technical tags retrieved via relational queries between `users`, `user_skills`, and `skills`.</p>
<p>The interface implements strict Cross-Site Scripting (XSS) defense by escaping all user-generated biography text using `htmlspecialchars`. The public profile reinforces community trust, allowing students to make informed decisions when selecting an academic trainer.</p>
            </div>
        </main>
        
        <footer class="page-running-footer">
            <span>Department of Computer Science &bull; Bankura University</span>
            <span class="page-counter">Page 22</span>
        </footer>
    </section>
    
    <section class="a4-page" id="page-23" data-page="23">
        <header class="page-running-header">
            <span>SkillConnect &bull; 5th Semester Internship Report</span>
            <span>Bankura Sammilani College</span>
        </header>
        
        <main class="page-body">
            <h1 class="page-title">PROJECT UI – ACCOUNT SETTINGS, PROFILE EDIT &amp; PASSWORD RECOVERY</h1>
            
        <div class="screenshot-container">
            <div class="screenshot-box" id="box-23" onclick="triggerUpload('23')" ondragover="handleDragOver(event)" ondrop="handleDrop(event, '23')">
                <input type="file" id="file-23" accept="image/*" style="display:none;" onchange="handleFile(event, '23')">
                <div class="screenshot-placeholder" id="placeholder-23">
                    <svg class="placeholder-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                        <circle cx="8.5" cy="8.5" r="1.5"></circle>
                        <polyline points="21 15 16 10 5 21"></polyline>
                    </svg>
                    <span class="placeholder-title">Screenshot: Combined View showing Profile Edit Form, Skills Preview, and Password Recovery Screen</span>
                    <span class="placeholder-hint">(Click to upload, drop image, or press Ctrl+V to paste)</span>
                </div>
                <img id="img-23" class="screenshot-img" style="display:none;" alt="Screenshot for Page 23">
            </div>
            <div class="figure-caption">Figure: Combined View showing Profile Edit Form, Skills Preview, and Password Recovery Screen</div>
        </div>
        
            <div class="page-text-content">
                <div class="page-top-category">User Interfaces</div>
<p>Account Settings, Profile Management &amp; Password Security (edit_profile.php / forgot_password.php)</p>
<p>The Account Settings and Credential Security interface consolidates profile maintenance, technical skill configuration, and password recovery into a secure self-service portal. Accessed via `edit_profile.php`, authenticated users can update their legal display name, experience level, and professional biography, while a dynamic profile completion widget calculates profile readiness in real time to encourage complete academic credentials.</p>
<p>The interface incorporates a dedicated &quot;Manage Your Skills&quot; module that displays a read-only preview of up to three attached competencies, complete with an empty-state illustration for new accounts and a direct link to the skill configuration modal. Users can also change their active account passwords directly within the settings tab by validating current credentials against stored bcrypt hashes.</p>
<p>For users unable to authenticate, an automated recovery pipeline (`forgot_password.php` and `reset_password.php`) provides out-of-band credential reset. The user enters their registered email, triggering backend generation of a cryptographically secure, time-bound token (`bin2hex(random_bytes(32))`). Validating this token via email link enables the user to establish a new password securely, protecting against account enumeration while eliminating manual administrative intervention.</p>
            </div>
        </main>
        
        <footer class="page-running-footer">
            <span>Department of Computer Science &bull; Bankura University</span>
            <span class="page-counter">Page 23</span>
        </footer>
    </section>
    
    <section class="a4-page" id="page-24" data-page="24">
        <header class="page-running-header">
            <span>SkillConnect &bull; 5th Semester Internship Report</span>
            <span>Bankura Sammilani College</span>
        </header>
        
        <main class="page-body">
            <h1 class="page-title">PROJECT UI – ADMINISTRATOR DASHBOARD &amp; ANALYTICS</h1>
            
        <div class="screenshot-container">
            <div class="screenshot-box" id="box-24" onclick="triggerUpload('24')" ondragover="handleDragOver(event)" ondrop="handleDrop(event, '24')">
                <input type="file" id="file-24" accept="image/*" style="display:none;" onchange="handleFile(event, '24')">
                <div class="screenshot-placeholder" id="placeholder-24">
                    <svg class="placeholder-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                        <circle cx="8.5" cy="8.5" r="1.5"></circle>
                        <polyline points="21 15 16 10 5 21"></polyline>
                    </svg>
                    <span class="placeholder-title">Screenshot: Administrator Dashboard showing Metric Cards, Mentorship Analytics, and Top Trainers</span>
                    <span class="placeholder-hint">(Click to upload, drop image, or press Ctrl+V to paste)</span>
                </div>
                <img id="img-24" class="screenshot-img" style="display:none;" alt="Screenshot for Page 24">
            </div>
            <div class="figure-caption">Figure: Administrator Dashboard showing Metric Cards, Mentorship Analytics, and Top Trainers</div>
        </div>
        
            <div class="page-text-content">
                <div class="page-top-category">User Interfaces</div>
<p>Administrator Dashboard Interface (admin/dashboard.php)</p>
<p>The Administrator Dashboard serves as the centralized command center of the SkillConnect platform, providing institutional supervisors and platform administrators with real-time operational visibility and diagnostic analytics. Access is strictly restricted through role-based access control (RBAC), verifying administrative privileges via backend session authentication before rendering system metrics.</p>
<p>At the top of the interface, the dashboard renders four primary KPI metric cards: &quot;Total Users&quot; (displaying platform-wide registered accounts excluding administrative profiles), &quot;Trainees&quot; (tracking total active learners), &quot;Trainers&quot; (tracking verified instructors), and &quot;Pending Requests&quot; (highlighting unresolved mentorship proposals awaiting action). Each card features clean numerical counters paired with intuitive SVG iconography.</p>
<p>The middle section is architected as a two-column analytical grid. The left column features the &quot;Mentorship Overview&quot; container, visualizing the ratio of accepted, pending, and rejected mentorship agreements to monitor learner engagement and trainer responsiveness. The right column highlights platform performance through two dedicated modules: the &quot;Top Trainers&quot; leaderboard and the &quot;Most Demanded Skills&quot; breakdown.</p>
<p>The bottom segment of the dashboard features the &quot;Recent Registrations&quot; data table, displaying newly onboarded users with profile avatars, full names, account roles, and registration timestamps. Direct administrative action buttons allow administrators to jump immediately into detailed user audits or manage technical skill categories, ensuring transparent governance and streamlined academic monitoring.</p>
            </div>
        </main>
        
        <footer class="page-running-footer">
            <span>Department of Computer Science &bull; Bankura University</span>
            <span class="page-counter">Page 24</span>
        </footer>
    </section>
    
    <section class="a4-page" id="page-25" data-page="25">
        <header class="page-running-header">
            <span>SkillConnect &bull; 5th Semester Internship Report</span>
            <span>Bankura Sammilani College</span>
        </header>
        
        <main class="page-body">
            <h1 class="page-title">PROJECT UI – ADMIN USER MANAGEMENT &amp; MODERATION</h1>
            
        <div class="screenshot-container">
            <div class="screenshot-box" id="box-25" onclick="triggerUpload('25')" ondragover="handleDragOver(event)" ondrop="handleDrop(event, '25')">
                <input type="file" id="file-25" accept="image/*" style="display:none;" onchange="handleFile(event, '25')">
                <div class="screenshot-placeholder" id="placeholder-25">
                    <svg class="placeholder-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                        <circle cx="8.5" cy="8.5" r="1.5"></circle>
                        <polyline points="21 15 16 10 5 21"></polyline>
                    </svg>
                    <span class="placeholder-title">Screenshot: Admin User Directory with Search, Role Filters, and Moderation Controls</span>
                    <span class="placeholder-hint">(Click to upload, drop image, or press Ctrl+V to paste)</span>
                </div>
                <img id="img-25" class="screenshot-img" style="display:none;" alt="Screenshot for Page 25">
            </div>
            <div class="figure-caption">Figure: Admin User Directory with Search, Role Filters, and Moderation Controls</div>
        </div>
        
            <div class="page-text-content">
                <div class="page-top-category">User Interfaces</div>
<p>User Management Interface (admin/manage_users.php)</p>
<p>The User Management interface provides administrators with comprehensive moderation and governance capabilities over all registered accounts on the SkillConnect platform. Architected with an administrative table layout, this interface enables supervisory staff to audit user credentials, verify student identities, and maintain community safety. Access is guarded by strict session middleware that immediately denies access to non-administrative accounts.</p>
<p>At the head of the page, a multi-functional filtering bar allows administrators to query users dynamically by full name or email address, accompanied by a role filter dropdown (&quot;All Roles&quot;, &quot;Trainees&quot;, &quot;Trainers&quot;) and a quick reset action. Directly adjacent to the search tools, live count pills summarize active query results alongside global trainee and trainer totals, giving immediate statistical feedback during user searches.</p>
<p>The core of the interface is dedicated to the Registered Users audit table. Each table row presents comprehensive account metadata, including the user&#x27;s uploaded avatar or generated monogram, full legal name, system-generated User ID, email address, account role badge (green for Trainers, blue for Trainees), self-declared experience tier, and the formatted account creation date.</p>
<p>On the right side of every user row, a dedicated action suite provides two primary functions: a &quot;View&quot; button that opens a comprehensive profile inspection card, and a &quot;Delete&quot; button that initiates account termination. The backend deletion routine implements transactional database integrity, ensuring that deleting a user safely removes related records in notifications, mentorships, saved connections, and skill mappings, while permanently unlinking the user&#x27;s uploaded profile photos from the server file system.</p>
            </div>
        </main>
        
        <footer class="page-running-footer">
            <span>Department of Computer Science &bull; Bankura University</span>
            <span class="page-counter">Page 25</span>
        </footer>
    </section>
    
    <section class="a4-page" id="page-26" data-page="26">
        <header class="page-running-header">
            <span>SkillConnect &bull; 5th Semester Internship Report</span>
            <span>Bankura Sammilani College</span>
        </header>
        
        <main class="page-body">
            <h1 class="page-title">PROJECT UI – ADMIN SKILL DIRECTORY &amp; TAXONOMY</h1>
            
        <div class="screenshot-container">
            <div class="screenshot-box" id="box-26" onclick="triggerUpload('26')" ondragover="handleDragOver(event)" ondrop="handleDrop(event, '26')">
                <input type="file" id="file-26" accept="image/*" style="display:none;" onchange="handleFile(event, '26')">
                <div class="screenshot-placeholder" id="placeholder-26">
                    <svg class="placeholder-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                        <circle cx="8.5" cy="8.5" r="1.5"></circle>
                        <polyline points="21 15 16 10 5 21"></polyline>
                    </svg>
                    <span class="placeholder-title">Screenshot: Admin Skills Inventory with Add Skill Form, Trainer Counts, and Action Triggers</span>
                    <span class="placeholder-hint">(Click to upload, drop image, or press Ctrl+V to paste)</span>
                </div>
                <img id="img-26" class="screenshot-img" style="display:none;" alt="Screenshot for Page 26">
            </div>
            <div class="figure-caption">Figure: Admin Skills Inventory with Add Skill Form, Trainer Counts, and Action Triggers</div>
        </div>
        
            <div class="page-text-content">
                <div class="page-top-category">User Interfaces</div>
<p>Skill Directory Management Interface (admin/manage_skills.php)</p>
<p>The Skill Directory Management interface empowers administrators to curate, expand, and maintain the standardized taxonomy of technical disciplines available across SkillConnect. Because user discovery and trainer filtering rely entirely on normalized skill identifiers, this interface ensures that the platform maintains a clean, duplicate-free catalog of programming languages, frameworks, and engineering tools.</p>
<p>The interface opens with a global inventory counter and a prominent &quot;Add New Skill&quot; form card. The creation form is equipped with client-side character restrictions (1 to 50 characters) and rigorous server-side validation. When an administrator submits a new technical subject—such as &quot;Cloud Computing&quot; or &quot;Cybersecurity&quot;—the backend checks for existing entries using database unique constraints, presenting clear error alerts if a duplicate entry is detected, and redirecting via Post-Redirect-Get (PRG) patterns upon successful insertion.</p>
<p>Beneath the addition card, an interactive search bar allows administrators to rapidly search through existing skills. The primary Platform Skills Directory table lists each skill alongside its primary key ID, standardized title, and a dynamic &quot;Active Trainers&quot; badge indicating how many instructors are currently teaching that topic. This gives administrators clear insight into which academic fields have adequate trainer coverage and which require additional recruitment.</p>
<p>Each table entry includes inline modal controls for &quot;Edit&quot; and &quot;Delete&quot;. The Edit modal enables instant renaming of skill titles without altering foreign key relationships across the `user_skills` table. The Delete function allows removal of deprecated skills, supported by foreign key cascade rules (`ON DELETE CASCADE`) to automatically clean up member associations, maintaining high data integrity across the platform&#x27;s core matching engine.</p>
            </div>
        </main>
        
        <footer class="page-running-footer">
            <span>Department of Computer Science &bull; Bankura University</span>
            <span class="page-counter">Page 26</span>
        </footer>
    </section>
    
    <section class="a4-page" id="page-27" data-page="27">
        <header class="page-running-header">
            <span>SkillConnect &bull; 5th Semester Internship Report</span>
            <span>Bankura Sammilani College</span>
        </header>
        
        <main class="page-body">
            <h1 class="page-title">PROJECT UI – ADMIN USER AUDIT &amp; PROFILE INSPECTOR</h1>
            
        <div class="screenshot-container">
            <div class="screenshot-box" id="box-27" onclick="triggerUpload('27')" ondragover="handleDragOver(event)" ondrop="handleDrop(event, '27')">
                <input type="file" id="file-27" accept="image/*" style="display:none;" onchange="handleFile(event, '27')">
                <div class="screenshot-placeholder" id="placeholder-27">
                    <svg class="placeholder-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                        <circle cx="8.5" cy="8.5" r="1.5"></circle>
                        <polyline points="21 15 16 10 5 21"></polyline>
                    </svg>
                    <span class="placeholder-title">Screenshot: Administrative User Profile Inspection Card with Mapped Skills and Biography</span>
                    <span class="placeholder-hint">(Click to upload, drop image, or press Ctrl+V to paste)</span>
                </div>
                <img id="img-27" class="screenshot-img" style="display:none;" alt="Screenshot for Page 27">
            </div>
            <div class="figure-caption">Figure: Administrative User Profile Inspection Card with Mapped Skills and Biography</div>
        </div>
        
            <div class="page-text-content">
                <div class="page-top-category">User Interfaces</div>
<p>User Overview &amp; Audit Interface (admin/view_user.php)</p>
<p>The User Overview interface serves as an in-depth diagnostic tool for administrators requiring a complete examination of a specific member&#x27;s account. Accessed via the User Management directory, this interface aggregates all personal, pedagogical, and relational information associated with a selected user into an elegant, card-based audit dossier.</p>
<p>At the top of the view, an intuitive back-navigation link (&quot;Back to Manage Users&quot;) ensures seamless return to administrative listings. The primary inspection card presents a high-resolution display of the user&#x27;s profile avatar alongside their system identifier, verified full name, and direct email address. Clear status badges denote whether the individual operates as a Trainee or Trainer, accompanied by their verified experience ranking (Beginner, Intermediate, or Advanced).</p>
<p>The center of the dossier highlights the user&#x27;s self-authored technical biography. This narrative section allows administrators to review self-reported qualifications, institutional backgrounds, and learning objectives, ensuring that platform conduct adheres to institutional ethical standards. All biographical text is strictly escaped using character sanitization functions (`htmlspecialchars`) to eliminate the risk of Cross-Site Scripting (XSS) attacks.</p>
<p>Directly beneath the biographical section, the interface features the &quot;Assigned Skills&quot; container, displaying a flex-wrapped grid of competence tags. These tags reflect the normalized skills the user has attached to their profile, retrieved via relational SQL joins between `user_skills` and `skills`. By combining identity verification, bio inspection, and skill audits into a single screen, this interface equips administrators with the tools necessary for student verification and dispute resolution.</p>
            </div>
        </main>
        
        <footer class="page-running-footer">
            <span>Department of Computer Science &bull; Bankura University</span>
            <span class="page-counter">Page 27</span>
        </footer>
    </section>
    
    <section class="a4-page" id="page-28" data-page="28">
        <header class="page-running-header">
            <span>SkillConnect &bull; 5th Semester Internship Report</span>
            <span>Bankura Sammilani College</span>
        </header>
        
        <main class="page-body">
            <h1 class="page-title">DATABASE DESIGN – USERS TABLE</h1>
            
        <div class="screenshot-container">
            <div class="screenshot-box" id="box-28" onclick="triggerUpload('28')" ondragover="handleDragOver(event)" ondrop="handleDrop(event, '28')">
                <input type="file" id="file-28" accept="image/*" style="display:none;" onchange="handleFile(event, '28')">
                <div class="screenshot-placeholder" id="placeholder-28">
                    <svg class="placeholder-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                        <circle cx="8.5" cy="8.5" r="1.5"></circle>
                        <polyline points="21 15 16 10 5 21"></polyline>
                    </svg>
                    <span class="placeholder-title">Screenshot: phpMyAdmin / MySQL Workbench Structure of &#x27;users&#x27; Table</span>
                    <span class="placeholder-hint">(Click to upload, drop image, or press Ctrl+V to paste)</span>
                </div>
                <img id="img-28" class="screenshot-img" style="display:none;" alt="Screenshot for Page 28">
            </div>
            <div class="figure-caption">Figure: phpMyAdmin / MySQL Workbench Structure of &#x27;users&#x27; Table</div>
        </div>
        
            <div class="page-text-content">
                <div class="page-top-category">DATABASE DESIGN: USERS TABLE</div>
<p>The `users` table serves as the primary entity within the SkillConnect relational schema, storing core identity, authentication, credential, and profile information for all participants (trainees, trainers, and administrators).</p>
<h3 class="section-subheading">Schema Definition:</h3>
<pre class="doc-schema-box">+---------------+------------------------------------+----------+----------------+---------------------------------------------+
| Column Name   | Data Type                          | Nullable | Key / Default  | Description                                 |
+---------------+------------------------------------+----------+----------------+---------------------------------------------+
| user_id       | INT(11) UNSIGNED                   | NO       | PRIMARY, AUTO  | Unique immutable surrogate primary key      |
| name          | VARCHAR(100)                       | NO       | None           | Full legal name of the registered user      |
| email         | VARCHAR(150)                       | NO       | UNIQUE         | Verified email address for authentication    |
| password      | VARCHAR(255)                       | NO       | None           | Bcrypt cryptographic hash of password       |
| role          | ENUM(&#x27;trainee&#x27;,&#x27;trainer&#x27;,&#x27;admin&#x27;)  | NO       | &#x27;trainee&#x27;      | Access control permission level             |
| exp_level     | ENUM(&#x27;beginner&#x27;,&#x27;int&#x27;,&#x27;advanced&#x27;)  | YES      | &#x27;beginner&#x27;     | Self-declared seniority tier                |
| bio           | TEXT                               | YES      | NULL           | Professional biography and learning goals   |
| profile_photo | VARCHAR(255)                       | YES      | &#x27;default.jpg&#x27;  | Relative file path to stored profile image  |
| created_at    | TIMESTAMP                          | NO       | CURRENT_TIME   | Account registration timestamp              |
| updated_at    | TIMESTAMP                          | NO       | ON UPDATE CURR | Timestamp of most recent profile update     |
+---------------+------------------------------------+----------+----------------+---------------------------------------------+</pre>
<h3 class="section-subheading">Schema Breakdown &amp; Field Purposes:</h3>
<p>The `user_id` field utilizes an unsigned auto-incrementing integer to provide unique, indexed references across foreign key relationships. The `email` column enforces a database-level `UNIQUE` constraint, preventing duplicate account registrations and supporting fast indexing during authentication queries. Passwords are stored in a 255-character variable string (`VARCHAR(255)`) to accommodate the fixed 60-character output generated by PHP&#x27;s `PASSWORD_BCRYPT` hashing algorithm, with headroom for future hashing algorithms.</p>
<p>The `role` column uses an enumerated type (`ENUM`) strictly restricted to &#x27;trainee&#x27;, &#x27;trainer&#x27;, or &#x27;admin&#x27;, eliminating invalid role assignments. The `profile_photo` stores file system path references rather than binary BLOBs, keeping database I/O lean while referencing disk assets.</p>
<h3 class="section-subheading">Conclusion:</h3>
<p>The `users` table establishes a secure, normalized foundation for user identity management, enforcing referential integrity and supporting high-speed lookups across the platform.</p>
            </div>
        </main>
        
        <footer class="page-running-footer">
            <span>Department of Computer Science &bull; Bankura University</span>
            <span class="page-counter">Page 28</span>
        </footer>
    </section>
    
    <section class="a4-page" id="page-29" data-page="29">
        <header class="page-running-header">
            <span>SkillConnect &bull; 5th Semester Internship Report</span>
            <span>Bankura Sammilani College</span>
        </header>
        
        <main class="page-body">
            <h1 class="page-title">DATABASE DESIGN – SKILLS TABLE</h1>
            
        <div class="screenshot-container">
            <div class="screenshot-box" id="box-29" onclick="triggerUpload('29')" ondragover="handleDragOver(event)" ondrop="handleDrop(event, '29')">
                <input type="file" id="file-29" accept="image/*" style="display:none;" onchange="handleFile(event, '29')">
                <div class="screenshot-placeholder" id="placeholder-29">
                    <svg class="placeholder-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                        <circle cx="8.5" cy="8.5" r="1.5"></circle>
                        <polyline points="21 15 16 10 5 21"></polyline>
                    </svg>
                    <span class="placeholder-title">Screenshot: phpMyAdmin / MySQL Workbench Structure of &#x27;skills&#x27; Table</span>
                    <span class="placeholder-hint">(Click to upload, drop image, or press Ctrl+V to paste)</span>
                </div>
                <img id="img-29" class="screenshot-img" style="display:none;" alt="Screenshot for Page 29">
            </div>
            <div class="figure-caption">Figure: phpMyAdmin / MySQL Workbench Structure of &#x27;skills&#x27; Table</div>
        </div>
        
            <div class="page-text-content">
                <div class="page-top-category">DATABASE DESIGN: SKILLS TABLE</div>
<p>The `skills` table represents the central repository of technical competencies and academic disciplines available across the platform. It provides a standardized vocabulary of skills, eliminating duplicate or misspelled categories and enabling structured trainer searches.</p>
<h3 class="section-subheading">Schema Definition:</h3>
<pre class="doc-schema-box">+-------------+------------------+----------+---------------+---------------------------------------+
| Column Name | Data Type        | Nullable | Key / Default | Description                           |
+-------------+------------------+----------+---------------+---------------------------------------+
| skill_id    | INT(11) UNSIGNED | NO       | PRIMARY, AUTO | Unique identifier for each skill      |
| skill_name  | VARCHAR(50)      | NO       | UNIQUE        | Standardized title of competency      |
| created_at  | TIMESTAMP        | NO       | CURRENT_TIME  | Timestamp of skill creation in system |
+-------------+------------------+----------+---------------+---------------------------------------+</pre>
<h3 class="section-subheading">Schema Breakdown &amp; Field Purposes:</h3>
<p>The `skill_id` field is the primary key, structured as an unsigned auto-incrementing integer. It acts as the parent reference for the many-to-many junction table `user_skills`. The `skill_name` column is constrained to a 50-character string with a database-enforced `UNIQUE` index. This guarantees that technical skills like &quot;PHP&quot;, &quot;MySQL&quot;, or &quot;Python&quot; are stored exactly once, preventing database bloat and fragmented search results.</p>
<h3 class="section-subheading">Purpose &amp; Relational Role:</h3>
<p>By isolating skills into a dedicated dictionary entity rather than storing comma-delimited strings inside user rows, the database satisfies Third Normal Form (3NF). This structure allows administrators to rename or merge skills centrally without modifying hundreds of individual user records.</p>
<h3 class="section-subheading">Conclusion:</h3>
<p>The `skills` table standardizes platform-wide competency tracking, providing an indexed foundation for skill filtering, matching algorithms, and trainer discovery.</p>
            </div>
        </main>
        
        <footer class="page-running-footer">
            <span>Department of Computer Science &bull; Bankura University</span>
            <span class="page-counter">Page 29</span>
        </footer>
    </section>
    
    <section class="a4-page" id="page-30" data-page="30">
        <header class="page-running-header">
            <span>SkillConnect &bull; 5th Semester Internship Report</span>
            <span>Bankura Sammilani College</span>
        </header>
        
        <main class="page-body">
            <h1 class="page-title">DATABASE DESIGN – USER_SKILLS JUNCTION TABLE</h1>
            
        <div class="screenshot-container">
            <div class="screenshot-box" id="box-30" onclick="triggerUpload('30')" ondragover="handleDragOver(event)" ondrop="handleDrop(event, '30')">
                <input type="file" id="file-30" accept="image/*" style="display:none;" onchange="handleFile(event, '30')">
                <div class="screenshot-placeholder" id="placeholder-30">
                    <svg class="placeholder-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                        <circle cx="8.5" cy="8.5" r="1.5"></circle>
                        <polyline points="21 15 16 10 5 21"></polyline>
                    </svg>
                    <span class="placeholder-title">Screenshot: phpMyAdmin / MySQL Workbench Structure of &#x27;user_skills&#x27; Table</span>
                    <span class="placeholder-hint">(Click to upload, drop image, or press Ctrl+V to paste)</span>
                </div>
                <img id="img-30" class="screenshot-img" style="display:none;" alt="Screenshot for Page 30">
            </div>
            <div class="figure-caption">Figure: phpMyAdmin / MySQL Workbench Structure of &#x27;user_skills&#x27; Table</div>
        </div>
        
            <div class="page-text-content">
                <div class="page-top-category">DATABASE DESIGN: USER_SKILLS JUNCTION TABLE</div>
<p>The `user_skills` table is a relational junction table resolving the many-to-many ($M:N$) relationship between `users` and `skills`. A single trainer or trainee can possess multiple competencies, and a single competency can be shared by numerous members.</p>
<h3 class="section-subheading">Schema Definition:</h3>
<pre class="doc-schema-box">+-------------+------------------+----------+---------------+------------------------------------------+
| Column Name | Data Type        | Nullable | Key / Default | Description                              |
+-------------+------------------+----------+---------------+------------------------------------------+
| id          | INT(11) UNSIGNED | NO       | PRIMARY, AUTO | Surrogate identifier for junction entry  |
| user_id     | INT(11) UNSIGNED | NO       | FOREIGN KEY   | References users.user_id (ON DELETE CASC)|
| skill_id    | INT(11) UNSIGNED | NO       | FOREIGN KEY   | References skills.skill_id (ON DELETE CS)|
| created_at  | TIMESTAMP        | NO       | CURRENT_TIME  | Timestamp when competency was attached   |
+-------------+------------------+----------+---------------+------------------------------------------+</pre>
<h3 class="section-subheading">Schema Breakdown &amp; Field Purposes:</h3>
<p>The table incorporates a composite unique index (`UNIQUE(user_id, skill_id)`), guaranteeing that a user cannot attach the same skill multiple times. Foreign key constraints link `user_id` to `users.user_id` and `skill_id` to `skills.skill_id`. Both relationships implement `ON DELETE CASCADE`, ensuring that if a user or skill is deleted from the system, all associated junction records are purged automatically.</p>
<h3 class="section-subheading">Purpose &amp; Query Optimization:</h3>
<p>This schema eliminates multi-valued attributes and supports high-speed relational queries. By joining `users`, `user_skills`, and `skills`, the platform retrieves a user&#x27;s complete skill catalog in a single SQL operation.</p>
<h3 class="section-subheading">Conclusion:</h3>
<p>The `user_skills` table establishes normalized data modeling, preventing orphaned relationships and supporting high-efficiency skill matching across the community.</p>
            </div>
        </main>
        
        <footer class="page-running-footer">
            <span>Department of Computer Science &bull; Bankura University</span>
            <span class="page-counter">Page 30</span>
        </footer>
    </section>
    
    <section class="a4-page" id="page-31" data-page="31">
        <header class="page-running-header">
            <span>SkillConnect &bull; 5th Semester Internship Report</span>
            <span>Bankura Sammilani College</span>
        </header>
        
        <main class="page-body">
            <h1 class="page-title">DATABASE DESIGN – MENTORSHIPS TABLE</h1>
            
        <div class="screenshot-container">
            <div class="screenshot-box" id="box-31" onclick="triggerUpload('31')" ondragover="handleDragOver(event)" ondrop="handleDrop(event, '31')">
                <input type="file" id="file-31" accept="image/*" style="display:none;" onchange="handleFile(event, '31')">
                <div class="screenshot-placeholder" id="placeholder-31">
                    <svg class="placeholder-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                        <circle cx="8.5" cy="8.5" r="1.5"></circle>
                        <polyline points="21 15 16 10 5 21"></polyline>
                    </svg>
                    <span class="placeholder-title">Screenshot: phpMyAdmin / MySQL Workbench Structure of &#x27;mentorships&#x27; Table</span>
                    <span class="placeholder-hint">(Click to upload, drop image, or press Ctrl+V to paste)</span>
                </div>
                <img id="img-31" class="screenshot-img" style="display:none;" alt="Screenshot for Page 31">
            </div>
            <div class="figure-caption">Figure: phpMyAdmin / MySQL Workbench Structure of &#x27;mentorships&#x27; Table</div>
        </div>
        
            <div class="page-text-content">
                <div class="page-top-category">DATABASE DESIGN: MENTORSHIPS TABLE</div>
<p>The `mentorships` table models the transactional interactions between students and instructors, managing mentorship requests, approval workflows, and ongoing learning relationships.</p>
<h3 class="section-subheading">Schema Definition:</h3>
<pre class="doc-schema-box">+-------------+------------------------------------+----------+---------------+-------------------------------------------+
| Column Name | Data Type                          | Nullable | Key / Default | Description                               |
+-------------+------------------------------------+----------+---------------+-------------------------------------------+
| request_id  | INT(11) UNSIGNED                   | NO       | PRIMARY, AUTO | Unique identifier for mentorship request  |
| trainee_id  | INT(11) UNSIGNED                   | NO       | FOREIGN KEY   | References users.user_id (student)        |
| trainer_id  | INT(11) UNSIGNED                   | NO       | FOREIGN KEY   | References users.user_id (trainer)         |
| status      | ENUM(&#x27;pending&#x27;,&#x27;accepted&#x27;,&#x27;reject&#x27;)| NO       | &#x27;pending&#x27;     | Current state of mentorship proposal      |
| message     | TEXT                               | YES      | NULL          | Introductory note from applicant          |
| created_at  | TIMESTAMP                          | NO       | CURRENT_TIME  | Proposal submission timestamp             |
| updated_at  | TIMESTAMP                          | NO       | ON UPDATE CURR| Timestamp of acceptance/rejection         |
+-------------+------------------------------------+----------+---------------+-------------------------------------------+</pre>
<h3 class="section-subheading">Schema Breakdown &amp; Field Purposes:</h3>
<p>The `trainee_id` and `trainer_id` columns store foreign keys referencing `users.user_id`, enforcing referential integrity. A business constraint ensures a user cannot propose a mentorship with themselves (`trainee_id != trainer_id`). The `status` column utilizes an `ENUM` type defaulting to &#x27;pending&#x27;. When a trainer reviews a request, this value transitions to &#x27;accepted&#x27; or &#x27;rejected&#x27;.</p>
<h3 class="section-subheading">Purpose &amp; Access Control:</h3>
<p>The `mentorships` table serves as the authorization gateway for direct messaging. The messaging subsystem verifies that an &#x27;accepted&#x27; record exists between two users before permitting peer-to-peer communication.</p>
<h3 class="section-subheading">Conclusion:</h3>
<p>The `mentorships` table coordinates student-trainer connections securely, enforcing status tracking, pedagogical accountability, and relational data integrity.</p>
            </div>
        </main>
        
        <footer class="page-running-footer">
            <span>Department of Computer Science &bull; Bankura University</span>
            <span class="page-counter">Page 31</span>
        </footer>
    </section>
    
    <section class="a4-page" id="page-32" data-page="32">
        <header class="page-running-header">
            <span>SkillConnect &bull; 5th Semester Internship Report</span>
            <span>Bankura Sammilani College</span>
        </header>
        
        <main class="page-body">
            <h1 class="page-title">DATABASE DESIGN – NOTIFICATIONS TABLE</h1>
            
        <div class="screenshot-container">
            <div class="screenshot-box" id="box-32" onclick="triggerUpload('32')" ondragover="handleDragOver(event)" ondrop="handleDrop(event, '32')">
                <input type="file" id="file-32" accept="image/*" style="display:none;" onchange="handleFile(event, '32')">
                <div class="screenshot-placeholder" id="placeholder-32">
                    <svg class="placeholder-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                        <circle cx="8.5" cy="8.5" r="1.5"></circle>
                        <polyline points="21 15 16 10 5 21"></polyline>
                    </svg>
                    <span class="placeholder-title">Screenshot: phpMyAdmin / MySQL Workbench Structure of &#x27;notifications&#x27; Table</span>
                    <span class="placeholder-hint">(Click to upload, drop image, or press Ctrl+V to paste)</span>
                </div>
                <img id="img-32" class="screenshot-img" style="display:none;" alt="Screenshot for Page 32">
            </div>
            <div class="figure-caption">Figure: phpMyAdmin / MySQL Workbench Structure of &#x27;notifications&#x27; Table</div>
        </div>
        
            <div class="page-text-content">
                <div class="page-top-category">DATABASE DESIGN: NOTIFICATIONS TABLE</div>
<p>The `notifications` table implements an asynchronous communication pipeline, alerting users to critical platform events such as new mentorship proposals, status updates, or incoming messages.</p>
<h3 class="section-subheading">Schema Definition:</h3>
<pre class="doc-schema-box">+-------------------+------------------+----------+---------------+--------------------------------------------+
| Column Name       | Data Type        | Nullable | Key / Default | Description                                |
+-------------------+------------------+----------+---------------+--------------------------------------------+
| notification_id   | INT(11) UNSIGNED | NO       | PRIMARY, AUTO | Unique identifier for notification event   |
| recipient_user_id | INT(11) UNSIGNED | NO       | FOREIGN KEY   | References users.user_id (alert receiver)  |
| sender_user_id    | INT(11) UNSIGNED | YES      | FOREIGN KEY   | References users.user_id (event initiator) |
| request_id        | INT(11) UNSIGNED | YES      | FOREIGN KEY   | References mentorships.request_id (context)|
| type              | VARCHAR(50)      | NO       | None          | Event category (request, accepted, message)|
| message           | VARCHAR(255)     | NO       | None          | Human-readable notification description    |
| is_read           | TINYINT(1)       | NO       | 0             | Read status flag (0 = unread, 1 = read)    |
| created_at        | TIMESTAMP        | NO       | CURRENT_TIME  | Notification generation timestamp          |
+-------------------+------------------+----------+---------------+--------------------------------------------+</pre>
<h3 class="section-subheading">Schema Breakdown &amp; Field Purposes:</h3>
<p>The `recipient_user_id` indexes alerts to specific users, allowing real-time retrieval of unread notifications for display in the navigation bar. The `is_read` boolean flag tracks whether the user has viewed the notification, enabling dynamic badge counts (`COUNT(*) WHERE is_read = 0`). The `type` column allows front-end templates to render contextual icons (e.g., green checks for accepted agreements, envelopes for messages).</p>
<h3 class="section-subheading">Purpose &amp; User Engagement:</h3>
<p>By offloading notification tracking into a dedicated table, the platform delivers timely, asynchronous alerts without polling heavy transactional tables.</p>
<h3 class="section-subheading">Conclusion:</h3>
<p>The `notifications` table improves platform usability and responsiveness, ensuring participants stay informed of vital collaboration milestones.</p>
            </div>
        </main>
        
        <footer class="page-running-footer">
            <span>Department of Computer Science &bull; Bankura University</span>
            <span class="page-counter">Page 32</span>
        </footer>
    </section>
    
    <section class="a4-page" id="page-33" data-page="33">
        <header class="page-running-header">
            <span>SkillConnect &bull; 5th Semester Internship Report</span>
            <span>Bankura Sammilani College</span>
        </header>
        
        <main class="page-body">
            <h1 class="page-title">DATABASE DESIGN – SAVED TRAINERS TABLE</h1>
            
        <div class="screenshot-container">
            <div class="screenshot-box" id="box-33" onclick="triggerUpload('33')" ondragover="handleDragOver(event)" ondrop="handleDrop(event, '33')">
                <input type="file" id="file-33" accept="image/*" style="display:none;" onchange="handleFile(event, '33')">
                <div class="screenshot-placeholder" id="placeholder-33">
                    <svg class="placeholder-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                        <circle cx="8.5" cy="8.5" r="1.5"></circle>
                        <polyline points="21 15 16 10 5 21"></polyline>
                    </svg>
                    <span class="placeholder-title">Screenshot: phpMyAdmin / MySQL Workbench Structure of &#x27;saved_trainers&#x27; Table</span>
                    <span class="placeholder-hint">(Click to upload, drop image, or press Ctrl+V to paste)</span>
                </div>
                <img id="img-33" class="screenshot-img" style="display:none;" alt="Screenshot for Page 33">
            </div>
            <div class="figure-caption">Figure: phpMyAdmin / MySQL Workbench Structure of &#x27;saved_trainers&#x27; Table</div>
        </div>
        
            <div class="page-text-content">
                <div class="page-top-category">DATABASE DESIGN: SAVED TRAINERS TABLE</div>
<p>The `saved_trainers` table implements a personal bookmarking mechanism for trainees, allowing students to shortlist trainers during exploration without immediately triggering formal applications.</p>
<h3 class="section-subheading">Schema Definition:</h3>
<pre class="doc-schema-box">+-------------+------------------+----------+---------------+------------------------------------------+
| Column Name | Data Type        | Nullable | Key / Default | Description                              |
+-------------+------------------+----------+---------------+------------------------------------------+
| id          | INT(11) UNSIGNED | NO       | PRIMARY, AUTO | Surrogate primary key for bookmark entry |
| user_id     | INT(11) UNSIGNED | NO       | FOREIGN KEY   | References users.user_id (trainee)       |
| trainer_id  | INT(11) UNSIGNED | NO       | FOREIGN KEY   | References users.user_id (saved trainer)  |
| saved_at    | TIMESTAMP        | NO       | CURRENT_TIME  | Timestamp when bookmark was recorded     |
+-------------+------------------+----------+---------------+------------------------------------------+</pre>
<h3 class="section-subheading">Schema Breakdown &amp; Field Purposes:</h3>
<p>The table enforces a composite unique constraint (`UNIQUE(user_id, trainer_id)`), ensuring a student cannot bookmark the same trainer multiple times. Foreign keys link both `user_id` and `trainer_id` to `users.user_id` with `ON DELETE CASCADE` rules, ensuring that if an account is removed, all corresponding bookmarks are purged automatically.</p>
<h3 class="section-subheading">Purpose &amp; Workflow Value:</h3>
<p>This table decouples casual browsing from formal mentorship agreements, giving students the flexibility to evaluate multiple candidate instructors before applying.</p>
<h3 class="section-subheading">Conclusion:</h3>
<p>The `saved_trainers` table enhances student usability, maintaining bookmark states cleanly without polluting core relationship tables.</p>
            </div>
        </main>
        
        <footer class="page-running-footer">
            <span>Department of Computer Science &bull; Bankura University</span>
            <span class="page-counter">Page 33</span>
        </footer>
    </section>
    
    <section class="a4-page" id="page-34" data-page="34">
        <header class="page-running-header">
            <span>SkillConnect &bull; 5th Semester Internship Report</span>
            <span>Bankura Sammilani College</span>
        </header>
        
        <main class="page-body">
            <h1 class="page-title">DATABASE DESIGN – ENTITY-RELATIONSHIP DIAGRAM (ERD)</h1>
            
        <div class="screenshot-container">
            <div class="screenshot-box" id="box-34" onclick="triggerUpload('34')" ondragover="handleDragOver(event)" ondrop="handleDrop(event, '34')">
                <input type="file" id="file-34" accept="image/*" style="display:none;" onchange="handleFile(event, '34')">
                <div class="screenshot-placeholder" id="placeholder-34">
                    <svg class="placeholder-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                        <circle cx="8.5" cy="8.5" r="1.5"></circle>
                        <polyline points="21 15 16 10 5 21"></polyline>
                    </svg>
                    <span class="placeholder-title">Screenshot: Full Conceptual &amp; Physical ERD of SkillConnect</span>
                    <span class="placeholder-hint">(Click to upload, drop image, or press Ctrl+V to paste)</span>
                </div>
                <img id="img-34" class="screenshot-img" style="display:none;" alt="Screenshot for Page 34">
            </div>
            <div class="figure-caption">Figure: Full Conceptual &amp; Physical ERD of SkillConnect</div>
        </div>
        
            <div class="page-text-content">
                <div class="page-top-category">DATABASE DESIGN: ENTITY-RELATIONSHIP DIAGRAM (ERD)</div>
<p>The Entity-Relationship Diagram illustrates the structural associations, cardinalities, and foreign key constraints governing the SkillConnect database.</p>
<pre class="doc-schema-box">+------------------+          1:M         +----------------------+
|      USERS       |--------------------&lt;|     USER_SKILLS      |
|------------------|                     |----------------------|
| PK  user_id      |                     | PK  id               |
|     email (UQ)   |                     | FK  user_id          |
|     name         |          1:M        | FK  skill_id         |
|     role         |-------+             +----------------------+
|     password     |       |                        |
+------------------+       |                        | M:1
         |                 |             +----------------------+
         | 1:M             |             |        SKILLS        |
         |                 +-----------&gt; |----------------------|</pre>
<p>v                               | PK  skill_id         |</p>
<pre class="doc-schema-box">+------------------+                     |     skill_name (UQ)  |
|   MENTORSHIPS    |                     +----------------------+
|------------------|
| PK  request_id   |          1:M         +----------------------+
| FK  trainee_id   |--------------------&lt;|    NOTIFICATIONS     |
| FK  trainer_id   |                     |----------------------|
|     status       |                     | PK  notification_id  |
+------------------+                     | FK  recipient_user_id|
         |                               | FK  sender_user_id   |
         | 1:M                           | FK  request_id       |</pre>
<p>v                               +----------------------+</p>
<pre class="doc-schema-box">+------------------+
|  SAVED_TRAINERS  |
|------------------|
| PK  id           |
| FK  user_id      |
| FK  trainer_id   |
+------------------+</pre>
<h3 class="section-subheading">Cardinality &amp; Structural Relationships:</h3>
<p>1. `users` to `user_skills` (One-to-Many, $1:M$): A single user maps to zero or more skill junction records. 2. `skills` to `user_skills` (One-to-Many, $1:M$): A single competency maps to zero or more user junction records, resolving the $M:N$ association. 3. `users` to `mentorships` ($1:M$): A user can participate in multiple mentorships as either a student (`trainee_id`) or trainer (`trainer_id`). 4. `users` to `notifications` ($1:M$): A user can receive multiple notification records. 5. `users` to `saved_trainers` ($1:M$): A trainee can bookmark multiple trainers.</p>
<h3 class="section-subheading">Conclusion:</h3>
<p>The schema enforces strict referential integrity through foreign keys and cascading rules, preventing orphaned records and ensuring high database performance.</p>
            </div>
        </main>
        
        <footer class="page-running-footer">
            <span>Department of Computer Science &bull; Bankura University</span>
            <span class="page-counter">Page 34</span>
        </footer>
    </section>
    
    <section class="a4-page" id="page-35" data-page="35">
        <header class="page-running-header">
            <span>SkillConnect &bull; 5th Semester Internship Report</span>
            <span>Bankura Sammilani College</span>
        </header>
        
        <main class="page-body">
            <h1 class="page-title">ABSTRACT</h1>
            
            <div class="page-text-content">
                <div class="page-top-category">ABSTRACT</div>
<p>In contemporary higher education, peer-to-peer knowledge sharing and structured academic trainership are vital drivers of student success. Traditional mentoring programs often suffer from geographic barriers, manual matching delays, and a lack of structured communication channels. This report documents the development of &quot;SkillConnect&quot;—a full-stack web-based peer-to-peer mentorship platform engineered to connect students with experienced peer trainers across verified technical and academic domains.</p>
<p>The platform was architected utilizing Object-Oriented PHP 8.x for backend application logic, structured MySQL for normalized relational data persistence, and semantic HTML5, CSS3, and JavaScript for an intuitive, responsive user interface. Key functional features include dual-role authentication (Trainee and Trainer), multi-criteria trainer search with dynamic skill filtering, structured mentorship proposal workflows, asynchronous notification systems, private direct messaging, and a comprehensive administrative portal.</p>
<p>Defensive web engineering standards were implemented across the application lifecycle, including PDO parameterized queries to prevent SQL Injection, context-sensitive escaping to eliminate Cross-Site Scripting (XSS), cryptographic session management, and anti-CSRF token verification. The resulting platform delivers an accessible, secure, and performant collaborative environment, demonstrating the practical application of software engineering principles to real-world educational needs.</p>
<p>Keywords: Peer-to-Peer Mentorship, Full-Stack Web Development, PHP, MySQL, Relational Database Modeling, Web Application Security, Responsive Design.</p>
            </div>
        </main>
        
        <footer class="page-running-footer">
            <span>Department of Computer Science &bull; Bankura University</span>
            <span class="page-counter">Page 35</span>
        </footer>
    </section>
    
    <section class="a4-page" id="page-36" data-page="36">
        <header class="page-running-header">
            <span>SkillConnect &bull; 5th Semester Internship Report</span>
            <span>Bankura Sammilani College</span>
        </header>
        
        <main class="page-body">
            <h1 class="page-title">SCOPE OF THE SYSTEM</h1>
            
            <div class="page-text-content">
                <div class="page-top-category">SCOPE OF THE SYSTEM</div>
<h3 class="section-subheading">1. Functional Scope:</h3>
<li class="bullet-item">User Identity &amp; Lifecycle Management: Secure onboarding and profile customization for Trainees, Trainers, and Administrators, including profile readiness tracking, avatar uploads, and biography authoring.</li>
<li class="bullet-item">Competency Taxonomy Management: A centralized catalog of technical skills allowing trainers to showcase teaching subjects and learners to filter profiles by specific disciplines.</li>
<li class="bullet-item">Discovery &amp; Matching Engine: Real-time search tools allowing learners to discover trainers by keyword, experience tier, and competency, with integrated bookmarking for prospective instructors.</li>
<li class="bullet-item">Mentorship Interaction Lifecycle: Structured proposal mechanisms enabling students to apply for mentorship and instructors to accept or decline applications transparently.</li>
<li class="bullet-item">Collaborative Communication Channels: Direct, private messaging between connected participants to facilitate technical discussions and academic guidance.</li>
<li class="bullet-item">Administrative Governance &amp; Moderation: Centralized tools allowing administrators to monitor platform analytics, moderate user accounts, manage skill taxonomies, and purge orphaned data safely.</li>
<h3 class="section-subheading">2. Technical &amp; Architectural Scope:</h3>
<li class="bullet-item">Backend Engineering: Developed in procedural and object-oriented PHP 8.x adhering to separation-of-concerns principles, with custom session wrappers, authentication guards, and validation helpers.</li>
<li class="bullet-item">Database Architecture: Normalized MySQL schema (3NF) enforcing referential integrity through foreign keys, composite unique constraints, and cascade delete rules.</li>
<li class="bullet-item">Application Security: Full implementation of OWASP Top 10 defenses, including bcrypt password hashing, PDO prepared statements, output sanitization, and cryptographic CSRF tokens.</li>
<li class="bullet-item">Front-End Architecture: Responsive CSS Grid and Flexbox layout supporting persistent Dark and Light theme modes without external CSS framework bloat.</li>
            </div>
        </main>
        
        <footer class="page-running-footer">
            <span>Department of Computer Science &bull; Bankura University</span>
            <span class="page-counter">Page 36</span>
        </footer>
    </section>
    
    <section class="a4-page" id="page-37" data-page="37">
        <header class="page-running-header">
            <span>SkillConnect &bull; 5th Semester Internship Report</span>
            <span>Bankura Sammilani College</span>
        </header>
        
        <main class="page-body">
            <h1 class="page-title">SOFTWARE REQUIREMENTS</h1>
            
            <div class="page-text-content">
                <div class="page-top-category">SOFTWARE REQUIREMENTS</div>
<h3 class="section-subheading">1. Development &amp; Runtime Environment:</h3>
<li class="bullet-item">Operating System: macOS Sonoma / Linux Ubuntu 22.04 LTS / Windows 11 (Cross-Platform).</li>
<li class="bullet-item">Web Server: Apache HTTP Server 2.4.x with `mod_rewrite` enabled for clean URL routing.</li>
<li class="bullet-item">Server-Side Language: PHP 8.1+ (configured with PDO, OpenSSL, GD/Imagick, and Mbstring extensions).</li>
<li class="bullet-item">Database Management System: MySQL Community Server 8.0+ / MariaDB 10.4+ with InnoDB storage engine.</li>
<li class="bullet-item">Local Development Stack: MAMP Pro / XAMPP integrated development environment.</li>
<h3 class="section-subheading">2. Client-Tier Specifications:</h3>
<li class="bullet-item">Web Browsers: Google Chrome 110+, Mozilla Firefox 110+, Apple Safari 16+, or Microsoft Edge 110+.</li>
<li class="bullet-item">Client Technologies: Native HTML5, modern CSS3 layout engines, and ECMAScript 2020+ (Fetch API, DOM manipulation).</li>
<h3 class="section-subheading">3. Development Tools &amp; Utilities:</h3>
<li class="bullet-item">Code Editor: Visual Studio Code / JetBrains PhpStorm with PHP Intelephense and Git integration.</li>
<li class="bullet-item">Database Management GUI: phpMyAdmin 5.2+ and MySQL Workbench 8.0 for schema design and indexing.</li>
<li class="bullet-item">Version Control: Git 2.39+ for distributed source code tracking and repository management.</li>
<li class="bullet-item">API &amp; Header Testing: cURL and Postman for verifying HTTP request headers and security behaviors.</li>
            </div>
        </main>
        
        <footer class="page-running-footer">
            <span>Department of Computer Science &bull; Bankura University</span>
            <span class="page-counter">Page 37</span>
        </footer>
    </section>
    
    <section class="a4-page" id="page-38" data-page="38">
        <header class="page-running-header">
            <span>SkillConnect &bull; 5th Semester Internship Report</span>
            <span>Bankura Sammilani College</span>
        </header>
        
        <main class="page-body">
            <h1 class="page-title">HARDWARE REQUIREMENTS</h1>
            
            <div class="page-text-content">
                <div class="page-top-category">HARDWARE REQUIREMENTS</div>
<h3 class="section-subheading">1. Development &amp; Server Host Machine:</h3>
<li class="bullet-item">Processor: Multi-Core Intel Core i5 / Apple Silicon M-Series / AMD Ryzen 5 or higher.</li>
<li class="bullet-item">System Memory (RAM): Minimum 8 GB (16 GB recommended for concurrent Apache, MySQL, and IDE execution).</li>
<li class="bullet-item">Storage: Minimum 256 GB Solid-State Drive (SSD) with at least 2 GB allocated for source files, profile uploads, and database logs.</li>
<li class="bullet-item">Network Interface: Standard Ethernet / Wi-Fi adapter supporting local socket connections and remote repository synchronization.</li>
<h3 class="section-subheading">2. Client Terminal (End-User Access):</h3>
<li class="bullet-item">Device Types: Desktop PCs, Laptops, Tablets, and Smartphones.</li>
<li class="bullet-item">Processor: 1.0 GHz dual-core processor or higher.</li>
<li class="bullet-item">Memory (RAM): Minimum 2 GB (4 GB recommended for modern web browser execution).</li>
<li class="bullet-item">Display Resolution: Responsive rendering from 360 x 640 px (mobile screens) up to 1920 x 1080 px (Full HD desktop monitors).</li>
<li class="bullet-item">Network Connectivity: Standard broadband or 4G/5G mobile connection capable of HTTP/HTTPS data transfer.</li>
<h3 class="section-subheading">3. System Sizing &amp; Performance Considerations:</h3>
<p>The lightweight, native architecture of SkillConnect—implemented without bulky external runtime frameworks—ensures efficient operation on modest server hardware. The application delivers rapid page generation times under $100\text{ ms}$ on local hosting environments.</p>
            </div>
        </main>
        
        <footer class="page-running-footer">
            <span>Department of Computer Science &bull; Bankura University</span>
            <span class="page-counter">Page 38</span>
        </footer>
    </section>
    
    <section class="a4-page" id="page-39" data-page="39">
        <header class="page-running-header">
            <span>SkillConnect &bull; 5th Semester Internship Report</span>
            <span>Bankura Sammilani College</span>
        </header>
        
        <main class="page-body">
            <h1 class="page-title">NEW METHODS APPLIED &amp; LEARNING OUTCOMES</h1>
            
            <div class="page-text-content">
                <div class="page-top-category">NEW METHODS APPLIED &amp; LEARNING OUTCOMES</div>
<h3 class="section-subheading">1. Modern Methodologies &amp; Technical Concepts Applied:</h3>
<li class="bullet-item">Parameterized Data Access: Elimination of string-concatenated SQL queries in favor of PDO prepared statements with explicit parameter binding, establishing total immunity against SQL Injection exploits.</li>
<li class="bullet-item">Cryptographic Password Security: Replacement of legacy hashing algorithms (MD5/SHA1) with PHP&#x27;s native `password_hash()` implementing the adaptive `PASSWORD_BCRYPT` algorithm with automated salting.</li>
<li class="bullet-item">Defense-in-Depth CSRF Tokenization: Generation and validation of cryptographically secure per-session tokens (`random_bytes(32)`) embedded within all state-changing POST forms.</li>
<li class="bullet-item">Batch SQL Query Optimization: Replacement of nested $N+1$ query loops with single-trip parameterized SQL statements using `WHERE IN (...)` clauses, minimizing database round-trips.</li>
<li class="bullet-item">Semantic CSS Theming: Implementation of CSS custom properties (variables) to deliver an instant, zero-reload theme toggle supporting persistent Light and Dark modes.</li>
<h3 class="section-subheading">2. Key Learning Outcomes:</h3>
<li class="bullet-item">Full-Stack Competency: Acquired end-to-end expertise spanning schema normalization, relational indexing, backend business logic, and front-end interface engineering.</li>
<li class="bullet-item">Defensive Web Architecture: Developed a security-first engineering mindset, understanding how to validate, sanitize, and escape data across the application stack.</li>
<li class="bullet-item">Database Normalization Mastery: Learned how to model complex relationships into Third Normal Form (3NF), write performant multi-table joins, and enforce referential integrity.</li>
<li class="bullet-item">Engineering Discipline: Cultivated professional development practices, including modular code structuring, clean error logging, and user-centric interface design.</li>
            </div>
        </main>
        
        <footer class="page-running-footer">
            <span>Department of Computer Science &bull; Bankura University</span>
            <span class="page-counter">Page 39</span>
        </footer>
    </section>
    
    <section class="a4-page" id="page-40" data-page="40">
        <header class="page-running-header">
            <span>SkillConnect &bull; 5th Semester Internship Report</span>
            <span>Bankura Sammilani College</span>
        </header>
        
        <main class="page-body">
            <h1 class="page-title">REFERENCES</h1>
            
            <div class="page-text-content">
                <div class="page-top-category">REFERENCES</div>
<p class="reference-item">[1] R. Nixon, Learning PHP, MySQL &amp; JavaScript: With jQuery, CSS &amp; HTML5, 6th ed. Sebastopol, CA: O&#x27;Reilly Media, 2021.</p>
<p class="reference-item">[2] L. Ullman, PHP and MySQL for Dynamic Web Sites: Visual QuickPro Guide, 5th ed. San Francisco, CA: Peachpit Press, 2017.</p>
<p class="reference-item">[3] A. Silberschatz, H. F. Korth, and S. Sudarshan, Database System Concepts, 7th ed. New York, NY: McGraw-Hill Education, 2019.</p>
<p class="reference-item">[4] R. Elmasri and S. B. Navathe, Fundamentals of Database Systems, 7th ed. Boston, MA: Pearson, 2016.</p>
<p class="reference-item">[5] PHP Documentation Group, &quot;PHP 8 Manual: PDO - PHP Data Objects,&quot; official documentation, 2024. Available: https://www.php.net/manual/en/book.pdo.php</p>
<p class="reference-item">[6] Oracle Corporation, &quot;MySQL 8.0 Reference Manual: InnoDB Storage Engine &amp; Foreign Key Constraints,&quot; 2024. Available: https://dev.mysql.com/doc/refman/8.0/en/</p>
<p class="reference-item">[7] Open Web Application Security Project (OWASP), &quot;OWASP Top 10 Web Application Security Risks,&quot; OWASP Foundation, 2021. Available: https://owasp.org/www-project-top-ten/</p>
<p class="reference-item">[8] Mozilla Developer Network (MDN), &quot;CSS Grid Layout and Flexible Box Engineering Guide,&quot; MDN Web Docs, 2024. Available: https://developer.mozilla.org/en-US/docs/Web/CSS</p>
<p class="reference-item">[9] W3C Web Accessibility Initiative, &quot;Web Content Accessibility Guidelines (WCAG) 2.1,&quot; World Wide Web Consortium, 2023. Available: https://www.w3.org/WAI/standards-guidelines/wcag/</p>
<p class="reference-item">[10] K. Kushwaha, &quot;Full Stack Web Development &amp; Database Modeling Lecture Series,&quot; freeCodeCamp, 2023. Available: https://www.youtube.com/c/KunalKushwaha</p>
<p class="reference-item">[11] Traversy Media, &quot;PHP Front To Back &amp; Database Design Patterns,&quot; Traversy Media Technical Tutorials, 2023. Available: https://www.youtube.com/user/TechGuyWeb</p>
<p class="reference-item">[12] The Net Ninja, &quot;Object Oriented PHP &amp; MySQL Complete Tutorial Playlist,&quot; 2023. Available: https://www.youtube.com/c/TheNetNinja</p>
<p class="reference-item">[13] FreeCodeCamp.org, &quot;Relational Database Design and SQL Queries for Beginners,&quot; FreeCodeCamp Curriculum Series, 2022. Available: https://www.youtube.com/c/Freecodecamp</p>
            </div>
        </main>
        
        <footer class="page-running-footer">
            <span>Department of Computer Science &bull; Bankura University</span>
            <span class="page-counter">Page 40</span>
        </footer>
    </section>
    
    <section class="a4-page" id="page-41" data-page="41">
        <header class="page-running-header">
            <span>SkillConnect &bull; 5th Semester Internship Report</span>
            <span>Bankura Sammilani College</span>
        </header>
        
        <main class="page-body">
            <h1 class="page-title">CONCLUSION</h1>
            
            <div class="page-text-content">
                <div class="page-top-category">CONCLUSION</div>
<p>The Web Development Internship has been an immensely productive and transformative experience, providing comprehensive exposure to the engineering workflows required to build production-grade web systems. Through the conceptualization, architectural design, database modeling, and full-stack implementation of the &quot;SkillConnect&quot; peer-to-peer mentorship platform, I successfully synthesized academic computer science theory into a functional, scalable software product.</p>
<p>The project deepened my practical competencies in Object-Oriented PHP 8.x, PDO prepared statements, relational MySQL database management, responsive front-end design, and defensive web application security. Overcoming complex technical challenges—such as architecting a zero-table-bloat messaging pipeline, optimizing SQL search queries, and ensuring visual harmony across dual-mode theme systems—fostered critical problem-solving skills, engineering resilience, and technical confidence.</p>
<p>Crucially, this internship bridged the divide between academic coursework and industry-standard software engineering practices. The competencies acquired during this period have prepared me thoroughly for future career opportunities in web development and full-stack software engineering.</p>
            </div>
        </main>
        
        <footer class="page-running-footer">
            <span>Department of Computer Science &bull; Bankura University</span>
            <span class="page-counter">Page 41</span>
        </footer>
    </section>
    
    </div>

    <!-- JAVASCRIPT IMAGE UPLOADER & LOCAL STORAGE PERSISTENCE -->
    <script>
        // Jump to page
        function jumpToPage(pageId) {
            const el = document.getElementById(pageId);
            if (el) {
                el.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        }

        // Trigger file input
        function triggerUpload(pageNum) {
            const input = document.getElementById('file-' + pageNum);
            if (input) input.click();
        }

        // Handle file select
        function handleFile(event, pageNum) {
            const file = event.target.files[0];
            if (file) {
                loadImage(file, pageNum);
            }
        }

        // Handle drag and drop
        function handleDragOver(event) {
            event.preventDefault();
            event.stopPropagation();
        }

        function handleDrop(event, pageNum) {
            event.preventDefault();
            event.stopPropagation();
            if (event.dataTransfer && event.dataTransfer.files.length > 0) {
                loadImage(event.dataTransfer.files[0], pageNum);
            }
        }

        // Load image and save to localStorage
        function loadImage(file, pageNum) {
            if (!file.type.startsWith('image/')) return;
            const reader = new FileReader();
            reader.onload = function(e) {
                const dataUrl = e.target.result;
                displayImage(pageNum, dataUrl);
                try {
                    localStorage.setItem('doc_img_' + pageNum, dataUrl);
                } catch (err) {
                    console.warn('Storage limit reached, image rendered for session only.');
                }
            };
            reader.readAsDataURL(file);
        }

        function displayImage(pageNum, src) {
            const img = document.getElementById('img-' + pageNum);
            const placeholder = document.getElementById('placeholder-' + pageNum);
            if (img && placeholder) {
                img.src = src;
                img.style.display = 'block';
                placeholder.style.display = 'none';
            }
        }

        // Restore images from localStorage on load
        window.addEventListener('DOMContentLoaded', () => {
            for (let i = 11; i <= 41; i++) {
                const saved = localStorage.getItem('doc_img_' + i);
                if (saved) {
                    displayImage(i, saved);
                }
            }
        });

        // Global Paste Listener: paste image directly to hovered box
        let activeHoverBox = null;
        document.querySelectorAll('.screenshot-box').forEach(box => {
            box.addEventListener('mouseenter', () => { activeHoverBox = box; });
            box.addEventListener('mouseleave', () => { activeHoverBox = null; });
        });

        window.addEventListener('paste', (e) => {
            if (activeHoverBox && e.clipboardData && e.clipboardData.items) {
                for (let i = 0; i < e.clipboardData.items.length; i++) {
                    const item = e.clipboardData.items[i];
                    if (item.type.indexOf('image') !== -1) {
                        const file = item.getAsFile();
                        const pageNum = activeHoverBox.id.replace('box-', '');
                        loadImage(file, pageNum);
                        break;
                    }
                }
            }
        });
    </script>
</body>
</html>
