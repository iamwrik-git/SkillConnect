<?php
// admin/demonstation.php
// SkillConnect - Interactive Technical Demonstration & Viva Pitch
require_once __DIR__ . '/../includes/session.php';

define('DEMO_AUTH_HASH', 'b531631ca1ec1dffaf1987510072b30bd0bbd90916bddbd28bfae7f003a52440');

// Bash code security check (via session or verified cookie - zero login/account session required)
$hasAccess = (!empty($_SESSION['demo_authenticated']) && $_SESSION['demo_authenticated'] === true)
    || (isset($_COOKIE['demo_auth']) && hash_equals(DEMO_AUTH_HASH, (string)$_COOKIE['demo_auth']));

if (!$hasAccess) {
    header("Location: infoAuth.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkillConnect - System Demonstration</title>
    <link rel="icon" type="image/png" href="../assets/images/favicon.png">
    <style>
        :root {
            /* Rich High-Contrast Light Palette */
            --bg-base: #f8fafc;
            --bg-sidebar: #ffffff;
            --bg-card: #ffffff;
            --bg-card-subtle: #f1f5f9;
            --border-card: #cbd5e1;
            --border-light: #e2e8f0;
            --border-focus: #2563eb;
            --text-heading: #090d16;
            --text-body: #1e293b;
            --text-muted: #475569;
            --primary: #2563eb;
            --primary-hover: #1d4ed8;
            --primary-light: #eff6ff;
            --accent-green: #059669;
            --accent-purple: #7c3aed;
            --accent-amber: #d97706;
            --accent-cyan: #0284c7;
            --font-sans: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            --font-mono: 'JetBrains Mono', 'Fira Code', 'SF Mono', Menlo, Consolas, monospace;
            --sidebar-width: 255px;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html, body {
            height: 100%;
            width: 100%;
            overflow: hidden;
            background-color: var(--bg-base);
            background-image: 
                radial-gradient(at 0% 0%, rgba(37, 99, 235, 0.05) 0px, transparent 50%),
                radial-gradient(at 100% 100%, rgba(5, 150, 105, 0.05) 0px, transparent 50%),
                radial-gradient(at 100% 0%, rgba(124, 58, 237, 0.04) 0px, transparent 50%);
            color: var(--text-body);
            font-family: var(--font-sans);
            -webkit-font-smoothing: antialiased;
        }

        /* Top Progress Strip */
        .progress-line {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: #e2e8f0;
            z-index: 999;
        }
        .progress-line-fill {
            height: 100%;
            width: 14.28%;
            background: linear-gradient(90deg, #2563eb, #38bdf8);
            transition: width 0.3s ease;
        }

        .layout-container {
            display: flex;
            height: 100vh;
            width: 100vw;
        }

        /* ==========================================================================
           SIDEBAR (Clean Green Dot + Demonstration)
           ========================================================================== */
        .sidebar {
            width: var(--sidebar-width);
            background: var(--bg-sidebar);
            border-right: 1px solid var(--border-light);
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
            z-index: 50;
            box-shadow: 2px 0 12px rgba(0, 0, 0, 0.04);
        }

        .sidebar-brand-zone {
            padding: 22px 24px;
            border-bottom: 1px solid var(--border-light);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .status-dot {
            width: 11px;
            height: 11px;
            border-radius: 50%;
            background: var(--accent-green);
            box-shadow: 0 0 0 4px rgba(5, 150, 105, 0.22);
            flex-shrink: 0;
            animation: pulseDot 2s infinite ease-in-out;
        }

        @keyframes pulseDot {
            0%, 100% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.15); opacity: 0.85; }
        }

        .sidebar-title {
            font-size: 1.12rem;
            font-weight: 800;
            color: var(--text-heading);
            letter-spacing: -0.3px;
        }

        .sidebar-nav {
            flex: 1;
            padding: 18px 14px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .nav-step-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 14px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s ease;
            font-size: 0.94rem;
            font-weight: 600;
            color: var(--text-muted);
            border-left: 3px solid transparent;
        }

        .nav-step-item:hover {
            background: #f1f5f9;
            color: var(--text-heading);
        }

        .nav-step-item.active {
            background: linear-gradient(90deg, #eff6ff 0%, #dbeafe 100%);
            color: #1d4ed8;
            font-weight: 700;
            border-left-color: var(--primary);
            box-shadow: 0 2px 8px rgba(37, 99, 235, 0.1);
        }

        .nav-step-left {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .nav-step-num {
            font-family: var(--font-mono);
            font-size: 0.8rem;
            color: var(--text-muted);
            width: 20px;
        }

        .nav-step-item.active .nav-step-num {
            color: var(--primary);
            font-weight: 800;
        }

        .nav-step-badge {
            font-size: 0.78rem;
            font-family: var(--font-mono);
            color: var(--text-muted);
            font-weight: 800;
        }

        .nav-step-item.completed .nav-step-badge {
            color: var(--accent-green);
        }

        .sidebar-footer {
            padding: 16px 22px;
            border-top: 1px solid var(--border-light);
            background: #fafbfc;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 0.82rem;
            color: var(--text-muted);
            font-weight: 600;
        }

        .kbd-pill {
            background: #ffffff;
            border: 1px solid #cbd5e1;
            padding: 2px 8px;
            border-radius: 5px;
            font-family: var(--font-mono);
            font-weight: 700;
            color: var(--text-heading);
            font-size: 0.76rem;
            box-shadow: 0 1px 2px rgba(0,0,0,0.06);
            cursor: pointer;
        }

        /* ==========================================================================
           MAIN PRESENTATION VIEWPORT (Rich Contrast, Spaced Layout)
           ========================================================================== */
        .main-stage {
            flex: 1;
            position: relative;
            overflow: hidden;
            display: flex;
        }

        .slide-frame {
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            padding: 34px 50px;
            overflow-y: auto;
            opacity: 0;
            transform: translateX(25px);
            pointer-events: none;
            transition: opacity 0.28s cubic-bezier(0.2, 0.8, 0.2, 1), transform 0.28s cubic-bezier(0.2, 0.8, 0.2, 1);
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .slide-frame.active {
            opacity: 1;
            transform: translateX(0);
            pointer-events: auto;
        }

        .slide-top-header {
            margin-bottom: 20px;
        }

        .section-tag {
            font-size: 0.84rem;
            font-family: var(--font-mono);
            font-weight: 800;
            color: var(--primary);
            text-transform: uppercase;
            letter-spacing: 1.4px;
            margin-bottom: 5px;
            display: inline-block;
        }

        .section-title {
            font-size: 2.2rem;
            font-weight: 800;
            color: var(--text-heading);
            letter-spacing: -0.7px;
            margin-bottom: 6px;
        }

        .section-desc {
            font-size: 1.02rem;
            color: var(--text-muted);
            max-width: 860px;
            line-height: 1.5;
        }

        /* Buttons */
        .btn-group-nav {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .prev-prompt-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #ffffff;
            color: var(--text-heading);
            font-weight: 700;
            font-size: 0.92rem;
            padding: 10px 18px;
            border-radius: 8px;
            border: 1px solid var(--border-card);
            cursor: pointer;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            transition: all 0.2s ease;
        }

        .prev-prompt-btn:hover {
            background: #f1f5f9;
            border-color: #94a3b8;
        }

        .next-prompt-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            color: #ffffff !important;
            font-weight: 700;
            font-size: 0.95rem;
            padding: 11px 22px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            box-shadow: 0 4px 14px rgba(37, 99, 235, 0.3);
            transition: all 0.2s ease;
        }

        .next-prompt-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(37, 99, 235, 0.42);
        }

        /* ==========================================================================
           SLIDE 0: OVERVIEW (Hero, Official Logo, Feature Cards)
           ========================================================================== */
        .overview-box {
            max-width: 920px;
            margin: 0 auto;
            text-align: center;
        }

        .overview-logo-wrap {
            margin-bottom: 20px;
        }

        .overview-logo-img {
            height: 76px;
            width: auto;
            filter: drop-shadow(0 6px 16px rgba(37, 99, 235, 0.16));
        }

        .overview-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1d4ed8;
            padding: 6px 20px;
            border-radius: 999px;
            font-size: 0.92rem;
            font-weight: 700;
            margin-bottom: 18px;
        }

        .overview-heading {
            font-size: 2.75rem;
            font-weight: 800;
            color: var(--text-heading);
            line-height: 1.2;
            margin-bottom: 14px;
            letter-spacing: -0.8px;
        }

        .overview-heading span {
            background: linear-gradient(135deg, #2563eb, #0284c7);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .overview-subtext {
            font-size: 1.15rem;
            color: var(--text-body);
            line-height: 1.6;
            margin-bottom: 28px;
            max-width: 800px;
            margin-left: auto;
            margin-right: auto;
        }

        .overview-cards-row {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            text-align: left;
            margin-bottom: 30px;
        }

        .overview-stat-card {
            background: #ffffff;
            border: 1px solid var(--border-card);
            border-radius: 14px;
            padding: 22px;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.05);
            border-top: 4px solid var(--primary);
            transition: all 0.2s;
        }

        .overview-stat-card.card-green {
            border-top-color: var(--accent-green);
        }

        .overview-stat-card.card-purple {
            border-top-color: var(--accent-purple);
        }

        .overview-card-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 8px;
        }

        .overview-card-icon {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .overview-stat-card h3 {
            font-size: 1.12rem;
            color: var(--text-heading);
            font-weight: 800;
        }

        .overview-stat-card p {
            font-size: 0.92rem;
            color: var(--text-body);
            line-height: 1.5;
        }

        /* ==========================================================================
           SLIDE 1: HOW IT WORKS (Simplified Text, Guided Highlighting)
           ========================================================================== */
        .pipeline-container {
            position: relative;
        }

        .pipeline-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            position: relative;
            z-index: 2;
        }

        .pipeline-card {
            background: #ffffff;
            border: 1px solid var(--border-card);
            border-radius: 14px;
            padding: 22px 18px;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            position: relative;
            display: flex;
            flex-direction: column;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.05);
            opacity: 0.42;
            filter: grayscale(15%);
            transform: scale(0.96);
        }

        .pipeline-card.highlighted {
            opacity: 1;
            filter: none;
            transform: scale(1.04) translateY(-6px);
            border: 2px solid var(--primary);
            box-shadow: 0 20px 40px -10px rgba(37, 99, 235, 0.25), 0 0 0 4px rgba(37, 99, 235, 0.12);
            background: #ffffff;
            z-index: 10;
        }

        .pipeline-step-pill {
            font-family: var(--font-mono);
            font-size: 0.74rem;
            font-weight: 800;
            padding: 3px 10px;
            border-radius: 6px;
            width: fit-content;
            margin-bottom: 12px;
            background: #f1f5f9;
            color: var(--text-muted);
            border: 1px solid var(--border-card);
        }

        .pipeline-card.highlighted .pipeline-step-pill {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: #ffffff;
            border-color: #2563eb;
        }

        .pipeline-icon-circle {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 14px;
        }

        .pipeline-card h3 {
            font-size: 1.12rem;
            font-weight: 800;
            color: var(--text-heading);
            margin-bottom: 6px;
        }

        .pipeline-card p {
            font-size: 0.9rem;
            color: var(--text-body);
            line-height: 1.45;
            flex: 1;
            margin-bottom: 12px;
        }

        .pipeline-tag {
            font-family: var(--font-mono);
            font-size: 0.74rem;
            font-weight: 700;
            background: #f1f5f9;
            color: var(--text-muted);
            padding: 3px 8px;
            border-radius: 6px;
            width: fit-content;
            border: 1px solid var(--border-card);
        }

        .pipeline-presenter-bar {
            margin-top: 22px;
            background: #ffffff;
            border: 1px solid var(--border-card);
            border-left: 5px solid var(--primary);
            border-radius: 12px;
            padding: 16px 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.06);
        }

        .presenter-text h4 {
            font-size: 1.1rem;
            color: var(--text-heading);
            font-weight: 800;
            margin-bottom: 4px;
        }

        .presenter-text p {
            font-size: 0.94rem;
            color: var(--text-body);
            max-width: 680px;
            line-height: 1.45;
        }

        /* ==========================================================================
           SLIDE 2: DATABASE (Split: Spacious Table Left & Auto-scroll Purpose Right)
           ========================================================================== */
        .db-split-layout {
            display: grid;
            grid-template-columns: 1.22fr 0.78fr;
            gap: 22px;
            align-items: stretch;
            min-height: 480px;
        }

        .db-table-side {
            background: #ffffff;
            border: 1px solid var(--border-card);
            border-radius: 14px;
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.05);
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .db-tabs-bar {
            background: #f8fafc;
            border-bottom: 1px solid var(--border-card);
            padding: 10px 14px;
            display: flex;
            gap: 8px;
            overflow-x: auto;
            scroll-behavior: smooth;
        }

        .db-tab-btn {
            background: #ffffff;
            border: 1px solid var(--border-card);
            padding: 7px 15px;
            border-radius: 7px;
            font-family: var(--font-mono);
            font-size: 0.84rem;
            font-weight: 700;
            color: var(--text-muted);
            cursor: pointer;
            transition: all 0.2s;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .db-tab-btn.active {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: #ffffff;
            border-color: #2563eb;
            box-shadow: 0 2px 8px rgba(37, 99, 235, 0.25);
        }

        .db-table-content {
            padding: 16px 20px;
            flex: 1;
            overflow-y: auto;
            scroll-behavior: smooth;
        }

        .schema-view-table {
            width: 100%;
            border-collapse: collapse;
            font-family: var(--font-mono);
            font-size: 0.84rem;
            table-layout: auto;
        }

        .schema-view-table th {
            text-align: left;
            padding: 8px 10px;
            background: #f1f5f9;
            color: var(--text-heading);
            font-weight: 800;
            border-bottom: 2px solid var(--border-card);
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            position: sticky;
            top: 0;
            z-index: 5;
        }

        .schema-view-table td {
            padding: 8px 10px;
            border-bottom: 1px solid var(--border-light);
            color: var(--text-body);
            word-break: break-word;
        }

        .schema-view-table tr:hover {
            background: #f8fafc;
        }

        .badge-pk {
            background: #fef3c7;
            color: #b45309;
            border: 1px solid #fde68a;
            padding: 2px 6px;
            border-radius: 4px;
            font-weight: 800;
            font-size: 0.72rem;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            white-space: nowrap;
        }

        .badge-fk {
            background: #eff6ff;
            color: #1d4ed8;
            border: 1px solid #bfdbfe;
            padding: 2px 6px;
            border-radius: 4px;
            font-weight: 800;
            font-size: 0.72rem;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            white-space: nowrap;
        }

        .badge-uq {
            background: #f5f3ff;
            color: #6d28d9;
            border: 1px solid #ddd6fe;
            padding: 2px 6px;
            border-radius: 4px;
            font-weight: 800;
            font-size: 0.72rem;
            white-space: nowrap;
        }

        .col-type {
            color: #475569;
            font-weight: 600;
        }

        .db-purpose-side {
            background: #ffffff;
            border: 1px solid var(--border-card);
            border-radius: 14px;
            padding: 26px;
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.05);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .purpose-badge {
            font-family: var(--font-mono);
            font-size: 0.76rem;
            font-weight: 800;
            background: #eff6ff;
            color: var(--primary);
            border: 1px solid #bfdbfe;
            padding: 4px 12px;
            border-radius: 6px;
            width: fit-content;
            margin-bottom: 12px;
        }

        .purpose-title {
            font-size: 1.45rem;
            font-weight: 800;
            color: var(--text-heading);
            margin-bottom: 10px;
        }

        .purpose-desc {
            font-size: 0.95rem;
            color: var(--text-body);
            line-height: 1.55;
            margin-bottom: 18px;
        }

        .purpose-points-list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-bottom: 22px;
        }

        .purpose-points-list li {
            font-size: 0.92rem;
            color: var(--text-body);
            display: flex;
            align-items: flex-start;
            gap: 10px;
            line-height: 1.4;
        }

        .point-icon {
            color: var(--accent-green);
            font-weight: 800;
            font-size: 0.95rem;
        }

        /* ==========================================================================
           SLIDE 3: PROJECT STRUCTURE (Dynamic Collapse / Expand Per Folder)
           ========================================================================== */
        .dir-split-layout {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 22px;
            align-items: stretch;
            min-height: 460px;
        }

        .dir-tree-window {
            background: #ffffff;
            border: 1px solid var(--border-card);
            border-radius: 14px;
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.05);
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .dir-window-titlebar {
            background: #f1f5f9;
            border-bottom: 1px solid var(--border-card);
            padding: 10px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-family: var(--font-mono);
            font-size: 0.82rem;
            font-weight: 700;
            color: var(--text-heading);
        }

        .mac-dots {
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .mac-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
        }
        .dot-red { background: #ef4444; }
        .dot-yellow { background: #f59e0b; }
        .dot-green { background: #10b981; }

        .dir-window-body {
            padding: 14px 16px;
            font-family: var(--font-mono);
            font-size: 0.88rem;
            flex: 1;
            overflow-y: auto;
        }

        .tree-folder-group {
            margin-bottom: 6px;
        }

        .tree-folder-row {
            padding: 9px 12px;
            border-radius: 7px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            cursor: pointer;
            transition: all 0.2s;
            color: var(--text-heading);
            font-weight: 700;
            border: 1px solid transparent;
        }

        .tree-folder-row:hover {
            background: #f1f5f9;
        }

        .tree-folder-row.active-folder {
            background: linear-gradient(90deg, #eff6ff 0%, #dbeafe 100%);
            border-color: #bfdbfe;
            color: #1d4ed8;
            box-shadow: 0 2px 8px rgba(37, 99, 235, 0.12);
        }

        .tree-folder-left {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .tree-file-list {
            margin-left: 26px;
            padding: 4px 0 6px 12px;
            border-left: 1px dashed #cbd5e1;
            display: flex;
            flex-direction: column;
            gap: 4px;
            font-size: 0.82rem;
            font-weight: 500;
            animation: fadeIn 0.25s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-4px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .tree-file-item {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 4px 6px;
            border-radius: 4px;
            color: var(--text-body);
        }

        .vsc-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 18px;
            height: 18px;
            flex-shrink: 0;
        }

        .dir-detail-window {
            background: #ffffff;
            border: 1px solid var(--border-card);
            border-radius: 14px;
            padding: 26px;
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.05);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        /* ==========================================================================
           SLIDE 4: TECH STACK (Original Logos from demologos)
           ========================================================================== */
        .tech-tabs-nav {
            display: flex;
            gap: 12px;
            margin-bottom: 20px;
        }

        .tech-nav-pill {
            background: #ffffff;
            border: 1px solid var(--border-card);
            padding: 10px 22px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 0.94rem;
            color: var(--text-muted);
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .tech-nav-pill.active {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: #ffffff;
            border-color: #2563eb;
            box-shadow: 0 4px 14px rgba(37, 99, 235, 0.28);
        }

        .tech-subframe-card {
            background: #ffffff;
            border: 1px solid var(--border-card);
            border-radius: 14px;
            padding: 28px 32px;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.05);
            display: none;
            min-height: 380px;
        }

        .tech-subframe-card.active {
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .tech-items-row {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-top: 20px;
        }

        .tech-item-box {
            background: #f8fafc;
            border: 1px solid var(--border-card);
            border-radius: 14px;
            padding: 22px;
            display: flex;
            align-items: center;
            gap: 18px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
            transition: all 0.2s;
        }

        .tech-item-box:hover {
            border-color: var(--primary);
            background: #ffffff;
            transform: translateY(-3px);
            box-shadow: 0 8px 24px rgba(37, 99, 235, 0.14);
        }

        .tech-logo-container {
            width: 72px;
            height: 72px;
            background: #ffffff;
            border: 1px solid var(--border-light);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 6px;
            flex-shrink: 0;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
        }

        .tech-logo-img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }

        .tech-item-info h4 {
            font-size: 1.15rem;
            font-weight: 800;
            color: var(--text-heading);
            margin-bottom: 4px;
        }

        .tech-item-info p {
            font-size: 0.88rem;
            color: var(--text-body);
            line-height: 1.45;
        }

        /* ==========================================================================
           SLIDE 5: REPOSITORY METRICS (GitHub Language Bar & Key Numbers)
           ========================================================================== */
        .stats-main-card {
            background: #ffffff;
            border: 1px solid var(--border-card);
            border-radius: 14px;
            padding: 34px 40px;
            box-shadow: 0 6px 25px rgba(15, 23, 42, 0.06);
            max-width: 920px;
            margin: 0 auto;
        }

        .stats-header-line {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 22px;
        }

        .repo-title-flex {
            display: flex;
            align-items: center;
            gap: 12px;
            font-family: var(--font-mono);
            font-size: 1.2rem;
            font-weight: 800;
            color: var(--text-heading);
        }

        .github-bar-track {
            height: 14px;
            border-radius: 7px;
            display: flex;
            overflow: hidden;
            margin-bottom: 24px;
            background: #e2e8f0;
        }

        .bar-slice-css { background: #563d7c; width: 57.2%; }
        .bar-slice-php { background: #4F5D95; width: 36.2%; }
        .bar-slice-js  { background: #f1e05a; width: 6.0%; }
        .bar-slice-sql { background: #e38c00; width: 0.7%; }

        .legend-row {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 30px;
        }

        .legend-chip {
            display: flex;
            align-items: center;
            gap: 10px;
            font-family: var(--font-mono);
            font-size: 0.92rem;
            color: var(--text-heading);
            font-weight: 600;
        }

        .legend-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
        }

        .dot-css { background: #563d7c; }
        .dot-php { background: #4F5D95; }
        .dot-js  { background: #f1e05a; }
        .dot-sql { background: #e38c00; }

        .kpi-row {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            border-top: 1px solid var(--border-light);
            padding-top: 24px;
        }

        .kpi-card {
            background: #f8fafc;
            border: 1px solid var(--border-card);
            border-radius: 12px;
            padding: 18px 16px;
            text-align: center;
        }

        .kpi-val {
            font-size: 1.9rem;
            font-weight: 800;
            font-family: var(--font-mono);
            color: var(--primary);
            margin-bottom: 4px;
        }

        .kpi-name {
            font-size: 0.84rem;
            color: var(--text-muted);
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* ==========================================================================
           SLIDE 6: LAUNCH APPLICATION
           ========================================================================== */
        .launch-center-box {
            text-align: center;
            max-width: 700px;
            margin: 0 auto;
        }

        .rocket-circle {
            width: 88px;
            height: 88px;
            border-radius: 50%;
            background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
            border: 2px solid var(--primary);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px;
            box-shadow: 0 10px 30px rgba(37, 99, 235, 0.22);
        }

        .launch-btn-cta {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            color: #ffffff !important;
            font-size: 1.25rem;
            font-weight: 800;
            padding: 18px 44px;
            border-radius: 14px;
            text-decoration: none;
            box-shadow: 0 10px 35px rgba(37, 99, 235, 0.4);
            transition: all 0.2s ease;
            margin-top: 16px;
        }

        .launch-btn-cta:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 45px rgba(37, 99, 235, 0.55);
        }

        .quick-nav-sublinks {
            display: flex;
            justify-content: center;
            gap: 16px;
            margin-top: 30px;
        }

        .quick-sublink {
            font-size: 0.94rem;
            color: var(--text-heading);
            text-decoration: none;
            padding: 9px 18px;
            border-radius: 8px;
            background: #ffffff;
            border: 1px solid var(--border-card);
            font-weight: 700;
            transition: all 0.2s;
            box-shadow: 0 2px 6px rgba(0,0,0,0.03);
        }

        .quick-sublink:hover {
            border-color: var(--primary);
            color: var(--primary);
        }

        /* Keyboard Legend Bar */
        .bottom-hud {
            position: fixed;
            bottom: 22px;
            right: 28px;
            background: #ffffff;
            border: 1px solid var(--border-card);
            padding: 9px 20px;
            border-radius: 999px;
            display: flex;
            align-items: center;
            gap: 14px;
            font-size: 0.84rem;
            font-family: var(--font-mono);
            color: var(--text-muted);
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.08);
            z-index: 100;
        }

        .hud-clickable {
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: color 0.2s;
        }

        .hud-clickable:hover {
            color: var(--primary);
        }
    </style>
</head>
<body>

    <!-- Top Progress Line -->
    <div class="progress-line">
        <div class="progress-line-fill" id="progress-fill"></div>
    </div>

    <div class="layout-container">

        <!-- ==========================================================================
             SIDEBAR (Clean Green Dot + Demonstration)
             ========================================================================== -->
        <aside class="sidebar">
            <div class="sidebar-brand-zone">
                <span class="status-dot"></span>
                <span class="sidebar-title">Demonstration</span>
            </div>

            <nav class="sidebar-nav">
                <div class="nav-step-item active" data-slide="0" onclick="goToSlide(0)">
                    <div class="nav-step-left">
                        <span class="nav-step-num">01</span>
                        <span>Overview</span>
                    </div>
                    <span class="nav-step-badge" id="badge-0">◉</span>
                </div>

                <div class="nav-step-item" data-slide="1" onclick="goToSlide(1)">
                    <div class="nav-step-left">
                        <span class="nav-step-num">02</span>
                        <span>How It Works</span>
                    </div>
                    <span class="nav-step-badge" id="badge-1">...</span>
                </div>

                <div class="nav-step-item" data-slide="2" onclick="goToSlide(2)">
                    <div class="nav-step-left">
                        <span class="nav-step-num">03</span>
                        <span>Database Schema</span>
                    </div>
                    <span class="nav-step-badge" id="badge-2">...</span>
                </div>

                <div class="nav-step-item" data-slide="3" onclick="goToSlide(3)">
                    <div class="nav-step-left">
                        <span class="nav-step-num">04</span>
                        <span>Project Structure</span>
                    </div>
                    <span class="nav-step-badge" id="badge-3">...</span>
                </div>

                <div class="nav-step-item" data-slide="4" onclick="goToSlide(4)">
                    <div class="nav-step-left">
                        <span class="nav-step-num">05</span>
                        <span>Technology Stack</span>
                    </div>
                    <span class="nav-step-badge" id="badge-4">...</span>
                </div>

                <div class="nav-step-item" data-slide="5" onclick="goToSlide(5)">
                    <div class="nav-step-left">
                        <span class="nav-step-num">06</span>
                        <span>Repository Stats</span>
                    </div>
                    <span class="nav-step-badge" id="badge-5">...</span>
                </div>

                <div class="nav-step-item" data-slide="6" onclick="goToSlide(6)">
                    <div class="nav-step-left">
                        <span class="nav-step-num">07</span>
                        <span>Launch Platform</span>
                    </div>
                    <span class="nav-step-badge" id="badge-6">...</span>
                </div>
            </nav>

            <div class="sidebar-footer">
                <span>Presenter Control</span>
                <span class="kbd-pill" onclick="nextAction()">Enter ↵</span>
            </div>
        </aside>

        <!-- ==========================================================================
             MAIN PRESENTATION STAGE
             ========================================================================== -->
        <main class="main-stage">

            <!-- SLIDE 0: Overview -->
            <section class="slide-frame active" id="slide-0">
                <div class="overview-box">
                    <div class="overview-logo-wrap">
                        <img src="../assets/images/skillconnect-logo.svg" alt="SkillConnect" class="overview-logo-img">
                    </div>
                    <div class="overview-badge">
                        <span>🚀</span>
                        <span>Peer-to-Peer Mentorship &amp; Technical Skill Growth</span>
                    </div>
                    <h1 class="overview-heading">Bridging The Practical Skill Gap In <span>Tech Education</span></h1>
                    <p class="overview-subtext">
                        SkillConnect links aspiring student developers directly with verified senior mentors for structured learning paths, project reviews, and placement guidance without middlemen.
                    </p>

                    <div class="overview-cards-row">
                        <div class="overview-stat-card">
                            <div class="overview-card-header">
                                <div class="overview-card-icon" style="background:#eff6ff; color:#2563eb;">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path></svg>
                                </div>
                                <h3>Direct Peer Mentorship</h3>
                            </div>
                            <p>Trainees connect 1-on-1 with mentors who already walked the path and cracked industry roles.</p>
                        </div>
                        <div class="overview-stat-card card-green">
                            <div class="overview-card-header">
                                <div class="overview-card-icon" style="background:#ecfdf5; color:#059669;">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                                </div>
                                <h3>Smart Skill Match</h3>
                            </div>
                            <p>Multi-criteria recommendation algorithm matching student goals with trainer domain expertise.</p>
                        </div>
                        <div class="overview-stat-card card-purple">
                            <div class="overview-card-header">
                                <div class="overview-card-icon" style="background:#f5f3ff; color:#7c3aed;">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
                                </div>
                                <h3>Integrated Direct Chat</h3>
                            </div>
                            <p>Real-time communication and notification stream automatically unlocked upon accepted request.</p>
                        </div>
                    </div>

                    <div>
                        <button type="button" class="next-prompt-btn" onclick="nextAction()">
                            <span>Begin Technical Presentation</span>
                            <span class="kbd-pill" style="background:#1d4ed8; color:#fff; border-color:#3b82f6;">Enter ↵</span>
                        </button>
                    </div>
                </div>
            </section>

            <!-- SLIDE 1: How It Works (Simplified Text, Guided Highlighting) -->
            <section class="slide-frame" id="slide-1">
                <div class="slide-top-header">
                    <span class="section-tag">Core Workflow</span>
                    <h2 class="section-title">How SkillConnect Works</h2>
                    <p class="section-desc">A guided 4-stage pipeline connecting learners to mentors from onboarding to direct peer collaboration.</p>
                </div>

                <div class="pipeline-container">
                    <div class="pipeline-grid">
                        <!-- Step 1 -->
                        <div class="pipeline-card highlighted" id="pipe-card-1" onclick="setPipelineStep(1)">
                            <span class="pipeline-step-pill">STAGE 1</span>
                            <div class="pipeline-icon-circle" style="background:#eff6ff; color:#2563eb;">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="12" cy="7" r="4"></circle>
                                </svg>
                            </div>
                            <h3>Role &amp; Skill Intake</h3>
                            <p>Trainees choose 1–3 target goals. Mentors list domain expertise &amp; seniority tier.</p>
                            <span class="pipeline-tag">user_skills table</span>
                        </div>

                        <!-- Step 2 -->
                        <div class="pipeline-card" id="pipe-card-2" onclick="setPipelineStep(2)">
                            <span class="pipeline-step-pill">STAGE 2</span>
                            <div class="pipeline-icon-circle" style="background:#f5f3ff; color:#7c3aed;">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                    <circle cx="11" cy="11" r="8"></circle>
                                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                </svg>
                            </div>
                            <h3>Smart Match Engine</h3>
                            <p>Custom usort() algorithm ranks mentors by skill match count, mentee load &amp; seniority.</p>
                            <span class="pipeline-tag">Multi-tier usort()</span>
                        </div>

                        <!-- Step 3 -->
                        <div class="pipeline-card" id="pipe-card-3" onclick="setPipelineStep(3)">
                            <span class="pipeline-step-pill">STAGE 3</span>
                            <div class="pipeline-icon-circle" style="background:#fffbeb; color:#d97706;">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="9" cy="7" r="4"></circle>
                                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                                </svg>
                            </div>
                            <h3>Handshake Protocol</h3>
                            <p>1-click requests enter pending state. Mentors accept or reject with instant alerts.</p>
                            <span class="pipeline-tag">mentorships state</span>
                        </div>

                        <!-- Step 4 -->
                        <div class="pipeline-card" id="pipe-card-4" onclick="setPipelineStep(4)">
                            <span class="pipeline-step-pill">STAGE 4</span>
                            <div class="pipeline-icon-circle" style="background:#ecfdf5; color:#059669;">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                                </svg>
                            </div>
                            <h3>Direct Messaging</h3>
                            <p>Accepted matches unlock real-time direct 1-on-1 peer chat with zero external bloat.</p>
                            <span class="pipeline-tag">AJAX / notifications</span>
                        </div>
                    </div>

                    <!-- Guided Presenter Bar -->
                    <div class="pipeline-presenter-bar">
                        <div class="presenter-text">
                            <h4 id="pipeline-title">Stage 1: Role &amp; Skill Intake</h4>
                            <p id="pipeline-desc">Trainees pick up to 3 target skills to master. Mentors declare their experience level and domain expertise.</p>
                        </div>
                        <div class="btn-group-nav">
                            <button type="button" class="prev-prompt-btn" onclick="prevAction()">
                                <span>&larr; Back</span>
                            </button>
                            <button type="button" class="next-prompt-btn" onclick="nextPipelineStep()">
                                <span id="pipeline-btn-text">Next: Smart Match Algorithm</span>
                                <span class="kbd-pill" style="background:#1d4ed8; color:#fff; border-color:#3b82f6;">Enter ↵</span>
                            </button>
                        </div>
                    </div>
                </div>
            </section>

            <!-- SLIDE 2: Database Architecture (Spacious Table & Auto-scroll) -->
            <section class="slide-frame" id="slide-2">
                <div class="slide-top-header">
                    <span class="section-tag">Database Architecture</span>
                    <h2 class="section-title">Relational Schema &amp; Data Model</h2>
                    <p class="section-desc">Six normalized tables with composite primary keys, compound indexes, and ON DELETE CASCADE integrity constraints.</p>
                </div>

                <div class="db-split-layout">
                    <!-- Left: Table Schema View -->
                    <div class="db-table-side">
                        <div class="db-tabs-bar" id="db-tabs-bar">
                            <button type="button" class="db-tab-btn active" id="db-tab-0" onclick="setDbTable(0)">users</button>
                            <button type="button" class="db-tab-btn" id="db-tab-1" onclick="setDbTable(1)">skills</button>
                            <button type="button" class="db-tab-btn" id="db-tab-2" onclick="setDbTable(2)">user_skills</button>
                            <button type="button" class="db-tab-btn" id="db-tab-3" onclick="setDbTable(3)">mentorships</button>
                            <button type="button" class="db-tab-btn" id="db-tab-4" onclick="setDbTable(4)">saved_trainers</button>
                            <button type="button" class="db-tab-btn" id="db-tab-5" onclick="setDbTable(5)">notifications</button>
                        </div>
                        <div class="db-table-content" id="db-table-content">
                            <!-- Dynamic Table Schema populated by JS -->
                        </div>
                    </div>

                    <!-- Right: Table Purpose & Architectural Role -->
                    <div class="db-purpose-side">
                        <div>
                            <span class="purpose-badge" id="db-purpose-badge">PRIMARY USER ENTITY</span>
                            <h3 class="purpose-title" id="db-purpose-title">users</h3>
                            <p class="purpose-desc" id="db-purpose-desc">
                                Core user entity holding authentication credentials, role segregation, onboarding completion status, and cryptographic security recovery hashes.
                            </p>
                            <ul class="purpose-points-list" id="db-purpose-points">
                                <li><span class="point-icon">✓</span> <span><strong>Role-Based Access:</strong> Enforces distinct trainee, trainer, and admin permissions.</span></li>
                                <li><span class="point-icon">✓</span> <span><strong>Password Security:</strong> Bcrypt hashing with cost factor 10.</span></li>
                                <li><span class="point-icon">✓</span> <span><strong>Security Recovery:</strong> Case-insensitive hashed security answers.</span></li>
                            </ul>
                        </div>
                        <div class="btn-group-nav" style="justify-content: flex-end;">
                            <button type="button" class="prev-prompt-btn" onclick="prevAction()">
                                <span>&larr; Prev Table</span>
                            </button>
                            <button type="button" class="next-prompt-btn" onclick="nextDbTable()">
                                <span id="db-btn-text">Next Table (skills)</span>
                                <span class="kbd-pill" style="background:#1d4ed8; color:#fff; border-color:#3b82f6;">Enter ↵</span>
                            </button>
                        </div>
                    </div>
                </div>
            </section>

            <!-- SLIDE 3: Project Directory Structure (Dynamic Collapse / Expand) -->
            <section class="slide-frame" id="slide-3">
                <div class="slide-top-header">
                    <span class="section-tag">Code Organization</span>
                    <h2 class="section-title">Project Directory &amp; File Structure</h2>
                    <p class="section-desc">Modular procedural architecture with isolated backend request handlers, middleware security, and presentation views.</p>
                </div>

                <div class="dir-split-layout">
                    <!-- Left: VS Code Styled Directory Window -->
                    <div class="dir-tree-window">
                        <div class="dir-window-titlebar">
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div class="mac-dots">
                                    <span class="mac-dot dot-red"></span>
                                    <span class="mac-dot dot-yellow"></span>
                                    <span class="mac-dot dot-green"></span>
                                </div>
                                <span style="font-weight:800; font-size:0.8rem; color:#334155;">EXPLORER: SKILLCONNECT</span>
                            </div>
                            <span class="kbd-pill" style="font-size:0.72rem; color:var(--primary);">VS Code Layout</span>
                        </div>

                        <div class="dir-window-body">
                            <!-- Folder 0: actions/ -->
                            <div class="tree-folder-group">
                                <div class="tree-folder-row active-folder" id="dir-row-0" onclick="setDirFolder(0)">
                                    <div class="tree-folder-left">
                                        <span id="folder-icon-0" style="color:#d97706; font-size:1.05rem;">📂</span>
                                        <span>actions/</span>
                                    </div>
                                    <span style="font-size:0.75rem; color:var(--primary); font-weight:700;">Backend Controllers</span>
                                </div>
                                <div class="tree-file-list" id="files-list-0">
                                    <div class="tree-file-item">
                                        <span class="vsc-icon"><svg width="16" height="16" viewBox="0 0 256 256"><rect width="256" height="256" rx="40" fill="#777bb4"/><text x="128" y="160" font-family="sans-serif" font-weight="900" font-size="90" fill="#fff" text-anchor="middle">PHP</text></svg></span>
                                        <span>auth_process.php</span>
                                    </div>
                                    <div class="tree-file-item">
                                        <span class="vsc-icon"><svg width="16" height="16" viewBox="0 0 256 256"><rect width="256" height="256" rx="40" fill="#777bb4"/><text x="128" y="160" font-family="sans-serif" font-weight="900" font-size="90" fill="#fff" text-anchor="middle">PHP</text></svg></span>
                                        <span>mentorship_process.php</span>
                                    </div>
                                    <div class="tree-file-item">
                                        <span class="vsc-icon"><svg width="16" height="16" viewBox="0 0 256 256"><rect width="256" height="256" rx="40" fill="#777bb4"/><text x="128" y="160" font-family="sans-serif" font-weight="900" font-size="90" fill="#fff" text-anchor="middle">PHP</text></svg></span>
                                        <span>message_process.php</span>
                                    </div>
                                    <div class="tree-file-item">
                                        <span class="vsc-icon"><svg width="16" height="16" viewBox="0 0 256 256"><rect width="256" height="256" rx="40" fill="#777bb4"/><text x="128" y="160" font-family="sans-serif" font-weight="900" font-size="90" fill="#fff" text-anchor="middle">PHP</text></svg></span>
                                        <span>profile_update.php</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Folder 1: includes/ -->
                            <div class="tree-folder-group">
                                <div class="tree-folder-row" id="dir-row-1" onclick="setDirFolder(1)">
                                    <div class="tree-folder-left">
                                        <span id="folder-icon-1" style="color:#d97706; font-size:1.05rem;">📁</span>
                                        <span>includes/</span>
                                    </div>
                                    <span style="font-size:0.75rem; color:var(--text-muted); font-weight:700;">Middleware &amp; Guards</span>
                                </div>
                                <div class="tree-file-list" id="files-list-1" style="display:none;">
                                    <div class="tree-file-item">
                                        <span class="vsc-icon"><svg width="16" height="16" viewBox="0 0 256 256"><rect width="256" height="256" rx="40" fill="#777bb4"/><text x="128" y="160" font-family="sans-serif" font-weight="900" font-size="90" fill="#fff" text-anchor="middle">PHP</text></svg></span>
                                        <span>auth.php</span>
                                    </div>
                                    <div class="tree-file-item">
                                        <span class="vsc-icon"><svg width="16" height="16" viewBox="0 0 256 256"><rect width="256" height="256" rx="40" fill="#777bb4"/><text x="128" y="160" font-family="sans-serif" font-weight="900" font-size="90" fill="#fff" text-anchor="middle">PHP</text></svg></span>
                                        <span>session.php</span>
                                    </div>
                                    <div class="tree-file-item">
                                        <span class="vsc-icon"><svg width="16" height="16" viewBox="0 0 256 256"><rect width="256" height="256" rx="40" fill="#777bb4"/><text x="128" y="160" font-family="sans-serif" font-weight="900" font-size="90" fill="#fff" text-anchor="middle">PHP</text></svg></span>
                                        <span>db_connect.php</span>
                                    </div>
                                    <div class="tree-file-item">
                                        <span class="vsc-icon"><svg width="16" height="16" viewBox="0 0 256 256"><rect width="256" height="256" rx="40" fill="#777bb4"/><text x="128" y="160" font-family="sans-serif" font-weight="900" font-size="90" fill="#fff" text-anchor="middle">PHP</text></svg></span>
                                        <span>partials/sidebar.php</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Folder 2: admin/ -->
                            <div class="tree-folder-group">
                                <div class="tree-folder-row" id="dir-row-2" onclick="setDirFolder(2)">
                                    <div class="tree-folder-left">
                                        <span id="folder-icon-2" style="color:#d97706; font-size:1.05rem;">📁</span>
                                        <span>admin/</span>
                                    </div>
                                    <span style="font-size:0.75rem; color:var(--text-muted); font-weight:700;">Admin Control Room</span>
                                </div>
                                <div class="tree-file-list" id="files-list-2" style="display:none;">
                                    <div class="tree-file-item">
                                        <span class="vsc-icon"><svg width="16" height="16" viewBox="0 0 256 256"><rect width="256" height="256" rx="40" fill="#777bb4"/><text x="128" y="160" font-family="sans-serif" font-weight="900" font-size="90" fill="#fff" text-anchor="middle">PHP</text></svg></span>
                                        <span>dashboard.php</span>
                                    </div>
                                    <div class="tree-file-item">
                                        <span class="vsc-icon"><svg width="16" height="16" viewBox="0 0 256 256"><rect width="256" height="256" rx="40" fill="#777bb4"/><text x="128" y="160" font-family="sans-serif" font-weight="900" font-size="90" fill="#fff" text-anchor="middle">PHP</text></svg></span>
                                        <span>manage_users.php</span>
                                    </div>
                                    <div class="tree-file-item">
                                        <span class="vsc-icon"><svg width="16" height="16" viewBox="0 0 256 256"><rect width="256" height="256" rx="40" fill="#777bb4"/><text x="128" y="160" font-family="sans-serif" font-weight="900" font-size="90" fill="#fff" text-anchor="middle">PHP</text></svg></span>
                                        <span>manage_skills.php</span>
                                    </div>
                                    <div class="tree-file-item">
                                        <span class="vsc-icon"><svg width="16" height="16" viewBox="0 0 256 256"><rect width="256" height="256" rx="40" fill="#777bb4"/><text x="128" y="160" font-family="sans-serif" font-weight="900" font-size="90" fill="#fff" text-anchor="middle">PHP</text></svg></span>
                                        <span>infoAuth.php</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Folder 3: assets/ -->
                            <div class="tree-folder-group">
                                <div class="tree-folder-row" id="dir-row-3" onclick="setDirFolder(3)">
                                    <div class="tree-folder-left">
                                        <span id="folder-icon-3" style="color:#d97706; font-size:1.05rem;">📁</span>
                                        <span>assets/</span>
                                    </div>
                                    <span style="font-size:0.75rem; color:var(--text-muted); font-weight:700;">Design Tokens &amp; JS</span>
                                </div>
                                <div class="tree-file-list" id="files-list-3" style="display:none;">
                                    <div class="tree-file-item">
                                        <span class="vsc-icon"><svg width="16" height="16" viewBox="0 0 256 256"><rect width="256" height="256" rx="40" fill="#2563eb"/><text x="128" y="160" font-family="sans-serif" font-weight="900" font-size="90" fill="#fff" text-anchor="middle">CSS</text></svg></span>
                                        <span>css/style.css</span>
                                    </div>
                                    <div class="tree-file-item">
                                        <span class="vsc-icon"><svg width="16" height="16" viewBox="0 0 256 256"><rect width="256" height="256" rx="40" fill="#2563eb"/><text x="128" y="160" font-family="sans-serif" font-weight="900" font-size="90" fill="#fff" text-anchor="middle">CSS</text></svg></span>
                                        <span>css/admin.css</span>
                                    </div>
                                    <div class="tree-file-item">
                                        <span class="vsc-icon"><svg width="16" height="16" viewBox="0 0 256 256"><rect width="256" height="256" rx="40" fill="#f59e0b"/><text x="128" y="160" font-family="sans-serif" font-weight="900" font-size="100" fill="#000" text-anchor="middle">JS</text></svg></span>
                                        <span>js/nav.js</span>
                                    </div>
                                    <div class="tree-file-item">
                                        <span class="vsc-icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="#e11d48"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg></span>
                                        <span>images/skillconnect-logo.svg</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Folder 4: Root Application Pages -->
                            <div class="tree-folder-group">
                                <div class="tree-folder-row" id="dir-row-4" onclick="setDirFolder(4)">
                                    <div class="tree-folder-left">
                                        <span id="folder-icon-4" style="color:#d97706; font-size:1.05rem;">📁</span>
                                        <span>Root Views</span>
                                    </div>
                                    <span style="font-size:0.75rem; color:var(--text-muted); font-weight:700;">Presentation Views</span>
                                </div>
                                <div class="tree-file-list" id="files-list-4" style="display:none;">
                                    <div class="tree-file-item">
                                        <span class="vsc-icon"><svg width="16" height="16" viewBox="0 0 256 256"><rect width="256" height="256" rx="40" fill="#777bb4"/><text x="128" y="160" font-family="sans-serif" font-weight="900" font-size="90" fill="#fff" text-anchor="middle">PHP</text></svg></span>
                                        <span>index.php</span>
                                    </div>
                                    <div class="tree-file-item">
                                        <span class="vsc-icon"><svg width="16" height="16" viewBox="0 0 256 256"><rect width="256" height="256" rx="40" fill="#777bb4"/><text x="128" y="160" font-family="sans-serif" font-weight="900" font-size="90" fill="#fff" text-anchor="middle">PHP</text></svg></span>
                                        <span>dashboard.php</span>
                                    </div>
                                    <div class="tree-file-item">
                                        <span class="vsc-icon"><svg width="16" height="16" viewBox="0 0 256 256"><rect width="256" height="256" rx="40" fill="#777bb4"/><text x="128" y="160" font-family="sans-serif" font-weight="900" font-size="90" fill="#fff" text-anchor="middle">PHP</text></svg></span>
                                        <span>search.php</span>
                                    </div>
                                    <div class="tree-file-item">
                                        <span class="vsc-icon"><svg width="16" height="16" viewBox="0 0 256 256"><rect width="256" height="256" rx="40" fill="#777bb4"/><text x="128" y="160" font-family="sans-serif" font-weight="900" font-size="90" fill="#fff" text-anchor="middle">PHP</text></svg></span>
                                        <span>messages.php</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Directory Purpose & Explanation -->
                    <div class="dir-detail-window">
                        <div>
                            <span class="purpose-badge" id="dir-purpose-badge">ATOMIC CONTROLLER MODULE</span>
                            <h3 class="purpose-title" id="dir-purpose-title">actions/ Directory</h3>
                            <p class="purpose-desc" id="dir-purpose-desc">
                                Contains all state-changing backend processors. Every POST submission is routed here for strict CSRF verification, input sanitization, rate limiting, and atomic database execution.
                            </p>
                            <ul class="purpose-points-list" id="dir-purpose-points">
                                <li><span class="point-icon">✓</span> <span><strong>auth_process.php:</strong> Registration, Bcrypt password hashing, sign-in rate-limiting.</span></li>
                                <li><span class="point-icon">✓</span> <span><strong>mentorship_process.php:</strong> Manages state machine for connection requests and unlinking.</span></li>
                                <li><span class="point-icon">✓</span> <span><strong>message_process.php:</strong> Real-time messaging delivery between connected peers.</span></li>
                            </ul>
                        </div>
                        <div class="btn-group-nav" style="justify-content: flex-end;">
                            <button type="button" class="prev-prompt-btn" onclick="prevAction()">
                                <span>&larr; Prev Folder</span>
                            </button>
                            <button type="button" class="next-prompt-btn" onclick="nextDirFolder()">
                                <span id="dir-btn-text">Next Folder (includes/)</span>
                                <span class="kbd-pill" style="background:#1d4ed8; color:#fff; border-color:#3b82f6;">Enter ↵</span>
                            </button>
                        </div>
                    </div>
                </div>
            </section>

            <!-- SLIDE 4: Tech Stack (Original Logos from demologos) -->
            <section class="slide-frame" id="slide-4">
                <div class="slide-top-header">
                    <span class="section-tag">Engineering Stack</span>
                    <h2 class="section-title">Technology Stack &amp; Implementation</h2>
                    <p class="section-desc">Zero runtime bloat. Engineered with modern native web standards, strict typing, and relational persistence.</p>
                </div>

                <div class="tech-tabs-nav">
                    <button type="button" class="tech-nav-pill active" onclick="setTechTab(0)">
                        <span>1. Frontend Core</span>
                    </button>
                    <button type="button" class="tech-nav-pill" onclick="setTechTab(1)">
                        <span>2. Backend &amp; Database</span>
                    </button>
                    <button type="button" class="tech-nav-pill" onclick="setTechTab(2)">
                        <span>3. Server Environment</span>
                    </button>
                    <button type="button" class="tech-nav-pill" onclick="setTechTab(3)">
                        <span>4. Browser Testing</span>
                    </button>
                </div>

                <!-- Sub-frame 1: Frontend Core -->
                <div class="tech-subframe-card active" id="tech-card-0">
                    <h3 style="font-size:1.35rem; color:var(--text-heading); font-weight:800;">Frontend Architecture</h3>
                    <p style="color:var(--text-body); font-size:0.95rem; margin-top:4px;">Built with 100% native client-side web technologies without bulky build steps or bundler overhead.</p>
                    
                    <div class="tech-items-row">
                        <!-- HTML5 -->
                        <div class="tech-item-box">
                            <div class="tech-logo-container">
                                <img src="../assets/images/demologos/HTML5_logo_and_wordmark.svg.webp" alt="HTML5" class="tech-logo-img">
                            </div>
                            <div class="tech-item-info">
                                <h4>HTML5</h4>
                                <p>Semantic structure, accessible landmarks, and native input constraints.</p>
                            </div>
                        </div>

                        <!-- CSS3 -->
                        <div class="tech-item-box">
                            <div class="tech-logo-container">
                                <img src="../assets/images/demologos/CSS3_logo_and_wordmark.svg.webp" alt="CSS3" class="tech-logo-img">
                            </div>
                            <div class="tech-item-info">
                                <h4>CSS3 Custom Props</h4>
                                <p>CSS variables, responsive flex/grid layouts, and zero-FOUC theme state.</p>
                            </div>
                        </div>

                        <!-- JavaScript ES6+ -->
                        <div class="tech-item-box">
                            <div class="tech-logo-container">
                                <img src="../assets/images/demologos/JavaScript-logo.png" alt="JavaScript" class="tech-logo-img">
                            </div>
                            <div class="tech-item-info">
                                <h4>JavaScript (ES6+)</h4>
                                <p>Vanilla fetch polling, modal controllers, and smooth client-side interactions.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sub-frame 2: Backend & Database -->
                <div class="tech-subframe-card" id="tech-card-1">
                    <h3 style="font-size:1.35rem; color:var(--text-heading); font-weight:800;">Backend &amp; Relational Persistence</h3>
                    <p style="color:var(--text-body); font-size:0.95rem; margin-top:4px;">Server-side execution engine and ACID-compliant relational storage with strict input sanitization.</p>
                    
                    <div class="tech-items-row" style="grid-template-columns: 1fr 1fr;">
                        <!-- PHP 8.3 -->
                        <div class="tech-item-box">
                            <div class="tech-logo-container">
                                <img src="../assets/images/demologos/php_8_3_released.png" alt="PHP 8.3" class="tech-logo-img">
                            </div>
                            <div class="tech-item-info">
                                <h4>PHP 8.3</h4>
                                <p>Strict parameter binding, PDO prepared statements, Bcrypt hashing, and rate limiting.</p>
                            </div>
                        </div>

                        <!-- MySQL 8.0 -->
                        <div class="tech-item-box">
                            <div class="tech-logo-container">
                                <img src="../assets/images/demologos/MySQL8.png" alt="MySQL 8.0" class="tech-logo-img">
                            </div>
                            <div class="tech-item-info">
                                <h4>MySQL 8.0</h4>
                                <p>InnoDB transactional engine, foreign key cascades, and compound index optimization.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sub-frame 3: Server Environment -->
                <div class="tech-subframe-card" id="tech-card-2">
                    <h3 style="font-size:1.35rem; color:var(--text-heading); font-weight:800;">Localhost Runtime Environment</h3>
                    <p style="color:var(--text-body); font-size:0.95rem; margin-top:4px;">Self-contained local server architecture without third-party cloud hosting requirements.</p>
                    
                    <div class="tech-items-row" style="grid-template-columns: 1fr;">
                        <!-- MAMP Core -->
                        <div class="tech-item-box">
                            <div class="tech-logo-container" style="width: 80px; height: 80px;">
                                <img src="../assets/images/demologos/images.png" alt="MAMP" class="tech-logo-img">
                            </div>
                            <div class="tech-item-info">
                                <h4>MAMP</h4>
                                <p>Local development server environment orchestrating PHP 8.3, Apache 2.4 (port 8888), and MySQL 8.0 (port 8889) with zero external cloud dependencies.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sub-frame 4: Browser Testing -->
                <div class="tech-subframe-card" id="tech-card-3">
                    <h3 style="font-size:1.35rem; color:var(--text-heading); font-weight:800;">Browser Compatibility &amp; Rendering Engines</h3>
                    <p style="color:var(--text-body); font-size:0.95rem; margin-top:4px;">Validated across primary desktop engines for responsive performance and zero layout shift.</p>
                    
                    <div class="tech-items-row" style="grid-template-columns: 1fr 1fr;">
                        <!-- Google Chrome -->
                        <div class="tech-item-box">
                            <div class="tech-logo-container" style="width: 76px; height: 76px; padding: 0; overflow: hidden; border-radius: 50%; box-shadow: 0 3px 10px rgba(0,0,0,0.08); border: 2px solid #e2e8f0; flex-shrink: 0;">
                                <img src="../assets/images/demologos/images-4.jpeg" alt="Google Chrome" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%; transform: scale(1.08);">
                            </div>
                            <div class="tech-item-info">
                                <h4>Google Chrome (V8 / Blink)</h4>
                                <p>Verified flexbox normalization, CSS transitions, and local session cookie handling.</p>
                            </div>
                        </div>

                        <!-- Apple Safari -->
                        <div class="tech-item-box">
                            <div class="tech-logo-container" style="width: 76px; height: 76px; padding: 0; overflow: hidden; border-radius: 50%; box-shadow: 0 3px 10px rgba(0,0,0,0.08); border: 2px solid #e2e8f0; flex-shrink: 0;">
                                <img src="../assets/images/demologos/Safari-iOS-Logo-2017-present.png" alt="Apple Safari" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%; transform: scale(1.05);">
                            </div>
                            <div class="tech-item-info">
                                <h4>Apple Safari (WebKit)</h4>
                                <p>Retina display optimization, native macOS typography, and zero-FOUC theme stability.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- SLIDE 5: Repository Stats & Code Metrics -->
            <section class="slide-frame" id="slide-5">
                <div class="slide-top-header">
                    <span class="section-tag">Repository Analytics</span>
                    <h2 class="section-title">Codebase Composition &amp; Metrics</h2>
                    <p class="section-desc">Physical breakdown of source lines of code and file count across the project.</p>
                </div>

                <div class="stats-main-card">
                    <div class="stats-header-line">
                        <div class="repo-title-flex">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M12 0C5.37 0 0 5.37 0 12c0 5.31 3.435 9.795 8.205 11.385.6.105.825-.255.825-.57 0-.285-.015-1.23-.015-2.235-3.015.555-3.795-.735-4.035-1.41-.135-.345-.72-1.41-1.23-1.695-.42-.225-1.02-.78-.015-.795.945-.015 1.62.87 1.845 1.23 1.08 1.815 2.805 1.305 3.495.99.105-.78.42-1.305.765-1.605-2.67-.3-5.46-1.335-5.46-5.925 0-1.305.465-2.385 1.23-3.225-.12-.3-.54-1.53.12-3.18 0 0 1.005-.315 3.3 1.23.96-.27 1.98-.405 3-.405s2.04.135 3 .405c2.295-1.56 3.3-1.23 3.3-1.23.66 1.65.24 2.88.12 3.18.765.84 1.23 1.905 1.23 3.225 0 4.605-2.805 5.625-5.475 5.925.435.375.81 1.095.81 2.22 0 1.605-.015 2.895-.015 3.3 0 .315.225.69.825.57A12.02 12.02 0 0024 12c0-6.63-5.37-12-12-12z"/>
                            </svg>
                            <span>SkillConnect / main</span>
                        </div>
                        <span class="kbd-pill" style="color:var(--primary); background:#eff6ff; border-color:#bfdbfe; font-size:0.8rem;">Local Build Verified</span>
                    </div>

                    <!-- Multi-segment Colored Language Bar -->
                    <div class="github-bar-track">
                        <div class="bar-slice-css" title="CSS3: 57.2%"></div>
                        <div class="bar-slice-php" title="PHP: 36.2%"></div>
                        <div class="bar-slice-js" title="JavaScript: 6.0%"></div>
                        <div class="bar-slice-sql" title="SQL: 0.7%"></div>
                    </div>

                    <!-- Language Legend -->
                    <div class="legend-row">
                        <div class="legend-chip">
                            <span class="legend-dot dot-css"></span>
                            <span>CSS3 <strong>57.2%</strong></span>
                        </div>
                        <div class="legend-chip">
                            <span class="legend-dot dot-php"></span>
                            <span>PHP <strong>36.2%</strong></span>
                        </div>
                        <div class="legend-chip">
                            <span class="legend-dot dot-js"></span>
                            <span>JavaScript <strong>6.0%</strong></span>
                        </div>
                        <div class="legend-chip">
                            <span class="legend-dot dot-sql"></span>
                            <span>SQL &amp; Assets <strong>0.7%</strong></span>
                        </div>
                    </div>

                    <!-- Key KPIs -->
                    <div class="kpi-row">
                        <div class="kpi-card">
                            <div class="kpi-val">48</div>
                            <div class="kpi-name">Source Files</div>
                        </div>
                        <div class="kpi-card">
                            <div class="kpi-val">32,278</div>
                            <div class="kpi-name">Lines of Code</div>
                        </div>
                        <div class="kpi-card">
                            <div class="kpi-val" style="color:var(--accent-green);">24 / 24</div>
                            <div class="kpi-name">Tests Passed</div>
                        </div>
                        <div class="kpi-card">
                            <div class="kpi-val" style="color:var(--accent-purple);">175 Hrs</div>
                            <div class="kpi-name">Dev Effort</div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- SLIDE 6: Launch Application -->
            <section class="slide-frame" id="slide-6">
                <div class="launch-center-box">
                    <div class="rocket-circle">
                        <svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4.5 16.5c-1.5 1.26-2 5-2 5s3.74-.5 5-2c.71-.84.7-2.13-.09-2.91a2.18 2.18 0 0 0-2.91-.09z"></path>
                            <path d="m12 15-3-3a22 22 0 0 1 2-3.95A12.88 12.88 0 0 1 22 2c0 2.72-.78 7.5-6 11a22.35 22.35 0 0 1-4 2z"></path>
                            <path d="M9 12H4s.55-3.03 2-4c1.62-1.08 5 0 5 0"></path>
                            <path d="M12 15v5s3.03-.55 4-2c1.08-1.62 0-5 0-5"></path>
                        </svg>
                    </div>

                    <h2 class="section-title" style="font-size:2.7rem; margin-bottom:12px;">Architecture Briefing Complete</h2>
                    <p class="section-desc" style="margin: 0 auto 32px; font-size:1.15rem;">
                        All database models, security gatekeepers, and matching algorithms have been validated. You can now launch the live web application.
                    </p>

                    <div>
                        <a href="../index.php" class="launch-btn-cta">
                            <span>Launch Live SkillConnect Platform</span>
                            <span>&rarr;</span>
                        </a>
                    </div>

                    <div class="quick-nav-sublinks">
                        <a href="../login.php" class="quick-sublink">Sign In / Sign Up &rarr;</a>
                        <a href="dashboard.php" class="quick-sublink">Admin Control Panel &rarr;</a>
                    </div>
                </div>
            </section>

        </main>
    </div>

    <!-- Bottom Floating Keyboard HUD -->
    <div class="bottom-hud">
        <span>Slide <strong id="hud-slide-idx" style="color:var(--text-heading);">1</strong> / 7</span>
        <span>&bull;</span>
        <span class="hud-clickable" onclick="nextAction()"><span class="kbd-pill">Enter ↵</span> or <span class="kbd-pill">&rarr;</span> Next</span>
        <span>&bull;</span>
        <span class="hud-clickable" onclick="prevAction()"><span class="kbd-pill">&larr;</span> Back</span>
        <span>&bull;</span>
        <span class="hud-clickable" onclick="toggleFullscreen()"><span class="kbd-pill">F</span> Fullscreen</span>
    </div>

    <script>
        // Presentation State Engine
        const TOTAL_SLIDES = 7;
        let currentSlide = 0;

        // Sub-step indices for interactive slides
        let pipelineStep = 1; // 1 to 4
        let currentDbTable = 0; // 0 to 5
        let currentDirFolder = 0; // 0 to 4
        let currentTechTab = 0; // 0 to 3

        const slides = document.querySelectorAll('.slide-frame');
        const navItems = document.querySelectorAll('.nav-step-item');
        const progressFill = document.getElementById('progress-fill');
        const hudSlideIdx = document.getElementById('hud-slide-idx');

        // =========================================================================
        // SLIDE NAVIGATION
        // =========================================================================
        function updatePresentationUI() {
            slides.forEach((s, idx) => {
                s.classList.toggle('active', idx === currentSlide);
                if (idx === currentSlide) {
                    s.scrollTop = 0;
                }
            });

            const percent = ((currentSlide + 1) / TOTAL_SLIDES) * 100;
            progressFill.style.width = percent + '%';
            hudSlideIdx.textContent = (currentSlide + 1);

            navItems.forEach((item, idx) => {
                const badge = document.getElementById('badge-' + idx);
                item.classList.toggle('active', idx === currentSlide);
                if (idx < currentSlide) {
                    item.classList.add('completed');
                    if (badge) badge.textContent = '✓';
                } else if (idx === currentSlide) {
                    item.classList.remove('completed');
                    if (badge) badge.textContent = '◉';
                } else {
                    item.classList.remove('completed');
                    if (badge) badge.textContent = '...';
                }
            });
        }

        function goToSlide(index) {
            if (index >= 0 && index < TOTAL_SLIDES) {
                currentSlide = index;
                updatePresentationUI();
            }
        }

        function nextSlide() {
            if (currentSlide < TOTAL_SLIDES - 1) {
                currentSlide++;
                updatePresentationUI();
            } else {
                window.location.href = '../index.php';
            }
        }

        function prevSlide() {
            if (currentSlide > 0) {
                currentSlide--;
                updatePresentationUI();
            }
        }

        // =========================================================================
        // SMART ENTER & BACK CONTROLLER: Steps through sub-elements in both directions!
        // =========================================================================
        function nextAction() {
            if (currentSlide === 1) {
                // How It Works: Step through pipeline 1 -> 2 -> 3 -> 4
                if (pipelineStep < 4) {
                    pipelineStep++;
                    setPipelineStep(pipelineStep);
                } else {
                    pipelineStep = 1;
                    nextSlide();
                }
            } else if (currentSlide === 2) {
                // Database Schema: Step through tables 0 -> 1 -> 2 -> 3 -> 4 -> 5
                if (currentDbTable < 5) {
                    currentDbTable++;
                    setDbTable(currentDbTable);
                } else {
                    currentDbTable = 0;
                    nextSlide();
                }
            } else if (currentSlide === 3) {
                // Project Directory: Step through folders 0 -> 1 -> 2 -> 3 -> 4
                if (currentDirFolder < 4) {
                    currentDirFolder++;
                    setDirFolder(currentDirFolder);
                } else {
                    currentDirFolder = 0;
                    nextSlide();
                }
            } else if (currentSlide === 4) {
                // Tech Stack: Step through tabs 0 -> 1 -> 2 -> 3
                if (currentTechTab < 3) {
                    currentTechTab++;
                    setTechTab(currentTechTab);
                } else {
                    currentTechTab = 0;
                    nextSlide();
                }
            } else {
                nextSlide();
            }
        }

        function prevAction() {
            if (currentSlide === 1) {
                // How It Works: Step backwards 4 -> 3 -> 2 -> 1 -> Overview
                if (pipelineStep > 1) {
                    pipelineStep--;
                    setPipelineStep(pipelineStep);
                } else {
                    goToSlide(0);
                }
            } else if (currentSlide === 2) {
                // Database Schema: Step backwards 5 -> 4 -> 3 -> 2 -> 1 -> 0 -> How it Works
                if (currentDbTable > 0) {
                    currentDbTable--;
                    setDbTable(currentDbTable);
                } else {
                    goToSlide(1);
                    pipelineStep = 4;
                    setPipelineStep(4);
                }
            } else if (currentSlide === 3) {
                // Project Directory: Step backwards 4 -> 3 -> 2 -> 1 -> 0 -> Database
                if (currentDirFolder > 0) {
                    currentDirFolder--;
                    setDirFolder(currentDirFolder);
                } else {
                    goToSlide(2);
                    currentDbTable = 5;
                    setDbTable(5);
                }
            } else if (currentSlide === 4) {
                // Tech Stack: Step backwards 3 -> 2 -> 1 -> 0 -> Project Directory
                if (currentTechTab > 0) {
                    currentTechTab--;
                    setTechTab(currentTechTab);
                } else {
                    goToSlide(3);
                    currentDirFolder = 4;
                    setDirFolder(4);
                }
            } else {
                prevSlide();
            }
        }

        // Keyboard Listener
        window.addEventListener('keydown', (e) => {
            if (e.target.tagName === 'INPUT' || e.target.tagName === 'TEXTAREA') return;

            if (e.key === 'Enter' || e.key === ' ' || e.key === 'ArrowRight' || e.key === 'PageDown') {
                e.preventDefault();
                nextAction();
            } else if (e.key === 'ArrowLeft' || e.key === 'Backspace' || e.key === 'PageUp') {
                e.preventDefault();
                prevAction();
            } else if (e.key.toLowerCase() === 'f') {
                e.preventDefault();
                toggleFullscreen();
            }
        });

        function toggleFullscreen() {
            if (!document.fullscreenElement) {
                document.documentElement.requestFullscreen().catch(() => {});
            } else {
                if (document.exitFullscreen) document.exitFullscreen().catch(() => {});
            }
        }

        // =========================================================================
        // 1. HOW IT WORKS POPUP HIGHLIGHT LOGIC (Simplified & Punchy)
        // =========================================================================
        const pipelineInfo = {
            1: {
                title: "Stage 1: Role & Skill Intake",
                desc: "Trainees pick up to 3 target skills to master. Mentors declare their experience level and domain expertise.",
                nextText: "Next: Smart Match Algorithm"
            },
            2: {
                title: "Stage 2: Smart Match Algorithm",
                desc: "Multi-tier scoring comparator ranks mentors using skill match count, active mentee load, and seniority.",
                nextText: "Next: Handshake Protocol"
            },
            3: {
                title: "Stage 3: Handshake Protocol",
                desc: "1-click requests enter pending state. Mentors accept or reject with automated notification alerts.",
                nextText: "Next: Direct Messaging"
            },
            4: {
                title: "Stage 4: Direct Messaging",
                desc: "Accepted connections unlock real-time direct 1-on-1 peer chat with zero third-party dependencies.",
                nextText: "Next Slide: Database Schema"
            }
        };

        function setPipelineStep(step) {
            pipelineStep = step;
            for (let i = 1; i <= 4; i++) {
                const card = document.getElementById('pipe-card-' + i);
                if (card) card.classList.toggle('highlighted', i === step);
            }
            const info = pipelineInfo[step];
            if (info) {
                document.getElementById('pipeline-title').textContent = info.title;
                document.getElementById('pipeline-desc').textContent = info.desc;
                document.getElementById('pipeline-btn-text').textContent = info.nextText;
            }
        }

        function nextPipelineStep() {
            nextAction();
        }

        // =========================================================================
        // 2. DATABASE SCHEMA DATA & PURPOSE (Auto-scroll & Full Visibility)
        // =========================================================================
        const dbTables = [
            {
                name: "users",
                badge: "PRIMARY USER ENTITY",
                title: "users Table",
                desc: "Core user entity holding authentication credentials, role segregation, onboarding completion status, and cryptographic security recovery hashes.",
                points: [
                    "Role-Based Access: Enforces distinct trainee, trainer, and admin permissions.",
                    "Password Security: Bcrypt hashing with cost factor 10.",
                    "Security Recovery: Case-insensitive hashed security answers."
                ],
                columns: [
                    { name: "user_id", type: "INT AUTO_INCREMENT", key: "PK" },
                    { name: "name", type: "VARCHAR(100)", key: "" },
                    { name: "email", type: "VARCHAR(100)", key: "UQ" },
                    { name: "password_hash", type: "VARCHAR(255)", key: "" },
                    { name: "role", type: "ENUM('trainee','trainer')", key: "IDX" },
                    { name: "exp_level", type: "ENUM('Beginner','Intermediate','Expert')", key: "" },
                    { name: "security_question", type: "VARCHAR(255)", key: "" },
                    { name: "security_answer_hash", type: "VARCHAR(255)", key: "" }
                ]
            },
            {
                name: "skills",
                badge: "MASTER TAXONOMY",
                title: "skills Table",
                desc: "Master taxonomy catalog containing standard software engineering, systems, and AI skills used across search, onboarding, and mentor profiles.",
                points: [
                    "Unique Consistency: Every skill name is unique to prevent duplicate tags.",
                    "Indexed Search: Optimized for rapid LIKE and autocomplete queries."
                ],
                columns: [
                    { name: "skill_id", type: "INT AUTO_INCREMENT", key: "PK" },
                    { name: "skill_name", type: "VARCHAR(50)", key: "UQ" }
                ]
            },
            {
                name: "user_skills",
                badge: "MANY-TO-MANY BRIDGE",
                title: "user_skills Table",
                desc: "Associative table linking users with their selected skills. Capped at 3 skills per trainee and fully cascade-protected.",
                points: [
                    "Composite Primary Key: (user_id, skill_id) prevents duplicate assignments.",
                    "Cascade Integrity: Automatically unlinks upon user deletion."
                ],
                columns: [
                    { name: "user_id", type: "INT", key: "PK, FK -> users" },
                    { name: "skill_id", type: "INT", key: "PK, FK -> skills" }
                ]
            },
            {
                name: "mentorships",
                badge: "STATE MACHINE RELATION",
                title: "mentorships Table",
                desc: "Recursive relational table managing peer mentorship requests between trainees and trainers with atomic status handling.",
                points: [
                    "State Machine: Transitions between 'pending', 'accepted', and 'rejected'.",
                    "Duplicate Guard: SQL constraints prevent redundant active requests.",
                    "Cascade Safety: Deleting a mentor safely removes all active links."
                ],
                columns: [
                    { name: "request_id", type: "INT AUTO_INCREMENT", key: "PK" },
                    { name: "trainer_id", type: "INT", key: "FK -> users.user_id" },
                    { name: "trainee_id", type: "INT", key: "FK -> users.user_id" },
                    { name: "status", type: "ENUM('pending','accepted','rejected')", key: "IDX" },
                    { name: "created_at", type: "TIMESTAMP", key: "" }
                ]
            },
            {
                name: "saved_trainers",
                badge: "FAVORITES BOOKMARKS",
                title: "saved_trainers Table",
                desc: "Quick bookmarking bridge enabling trainees to save mentors for one-click reference from their dashboard or dedicated saved view.",
                points: [
                    "Unique Pair: (user_id, trainer_id) unique constraint prevents duplicate saves.",
                    "Lightweight: Minimal footprint for instantaneous AJAX toggling."
                ],
                columns: [
                    { name: "save_id", type: "INT AUTO_INCREMENT", key: "PK" },
                    { name: "user_id", type: "INT", key: "FK -> users.user_id" },
                    { name: "trainer_id", type: "INT", key: "FK -> users.user_id" },
                    { name: "saved_at", type: "TIMESTAMP", key: "" }
                ]
            },
            {
                name: "notifications",
                badge: "MULTI-PURPOSE EVENT & CHAT STORE",
                title: "notifications Table",
                desc: "Dual-purpose event and messaging store holding both platform updates AND real-time direct chat messages with zero schema bloat.",
                points: [
                    "Zero Extra Tables: Direct messages reuse this table with type='message'.",
                    "Read Receipts: Tracks unread counters instantly with compound indexes.",
                    "Real-time Polling: Delivers async message bubbles to active chat threads."
                ],
                columns: [
                    { name: "notification_id", type: "BIGINT AUTO_INCREMENT", key: "PK" },
                    { name: "recipient_user_id", type: "INT", key: "FK -> users.user_id" },
                    { name: "sender_user_id", type: "INT", key: "FK -> users.user_id" },
                    { name: "notification_type", type: "VARCHAR(40)", key: "IDX" },
                    { name: "message", type: "TEXT", key: "" },
                    { name: "is_read", type: "TINYINT(1) DEFAULT 0", key: "IDX" },
                    { name: "created_at", type: "TIMESTAMP", key: "IDX" }
                ]
            }
        ];

        function renderDbTable(idx) {
            const table = dbTables[idx];
            if (!table) return;

            let html = `
                <table class="schema-view-table">
                    <thead>
                        <tr>
                            <th style="width:30%;">Column</th>
                            <th style="width:38%;">Data Type</th>
                            <th style="width:32%;">Constraint</th>
                        </tr>
                    </thead>
                    <tbody>
            `;

            table.columns.forEach(c => {
                let badge = '-';
                if (c.key.includes("PK")) {
                    badge = `<span class="badge-pk">🔑 ${c.key}</span>`;
                } else if (c.key.includes("FK")) {
                    badge = `<span class="badge-fk">🔗 ${c.key}</span>`;
                } else if (c.key.includes("UQ")) {
                    badge = `<span class="badge-uq">UNIQUE</span>`;
                } else if (c.key.includes("IDX")) {
                    badge = `<span class="badge-uq" style="background:#f1f5f9; color:#475569; border-color:#cbd5e1;">INDEX</span>`;
                }

                html += `
                    <tr>
                        <td><strong>${c.name}</strong></td>
                        <td class="col-type">${c.type}</td>
                        <td>${badge}</td>
                    </tr>
                `;
            });

            html += `</tbody></table>`;
            
            const contentEl = document.getElementById('db-table-content');
            contentEl.innerHTML = html;
            contentEl.scrollTop = 0; // Auto-scroll content to top

            document.getElementById('db-purpose-badge').textContent = table.badge;
            document.getElementById('db-purpose-title').textContent = table.title;
            document.getElementById('db-purpose-desc').textContent = table.desc;

            let pointsHtml = '';
            table.points.forEach(p => {
                pointsHtml += `<li><span class="point-icon">✓</span> <span>${p}</span></li>`;
            });
            document.getElementById('db-purpose-points').innerHTML = pointsHtml;

            const nextIdx = (idx + 1) % dbTables.length;
            const nextName = dbTables[nextIdx].name;
            document.getElementById('db-btn-text').textContent = (idx < 5) ? `Next Table (${nextName})` : "Next Slide: Project Structure";

            // Update tab buttons and auto-scroll the active tab into view
            document.querySelectorAll('.db-tab-btn').forEach((b, i) => {
                const isActive = (i === idx);
                b.classList.toggle('active', isActive);
                if (isActive) {
                    b.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
                }
            });
        }

        function setDbTable(idx) {
            currentDbTable = idx;
            renderDbTable(idx);
        }

        function nextDbTable() {
            nextAction();
        }

        // Initialize table 0 on load
        renderDbTable(0);

        // =========================================================================
        // 3. PROJECT DIRECTORY (Dynamic Collapse & Expand on Enter / Navigation)
        // =========================================================================
        const dirFolders = [
            {
                badge: "ATOMIC CONTROLLER MODULE",
                title: "actions/ Directory",
                desc: "Contains all state-changing backend processors. Every POST request is routed here for strict CSRF verification, input sanitization, rate limiting, and atomic database execution.",
                points: [
                    "auth_process.php: Registration, Bcrypt password hashing, sign-in rate-limiting.",
                    "mentorship_process.php: Manages state machine for connection requests and unlinking.",
                    "message_process.php: Real-time messaging delivery between connected peers.",
                    "profile_update.php: Photo upload MIME validation and bio updates."
                ]
            },
            {
                badge: "MIDDLEWARE & SECURITY ENGINE",
                title: "includes/ Directory",
                desc: "The backbone of platform security and database connectivity. Houses core session guards, rate-limiting handlers, and reusable component partials.",
                points: [
                    "auth.php: Role-based access control (RBAC) and directory path normalization.",
                    "session.php: Hardened cookie headers (HttpOnly, SameSite=Lax), CSRF token generation.",
                    "db_connect.php: Singleton PDO database instance with ERRMODE_EXCEPTION.",
                    "partials/sidebar.php: Unified trainee and trainer sidebar navigation with active path matching."
                ]
            },
            {
                badge: "ADMINISTRATIVE CONTROL PLANE",
                title: "admin/ Directory",
                desc: "Isolated administrative control room strictly guarded behind requireAdmin() checks. Enables platform moderation and platform observability.",
                points: [
                    "dashboard.php: Real-time user metrics, mentor ratios, and 7-day registration analytics.",
                    "manage_users.php: User deletion with complete multi-table cascade cleanup.",
                    "manage_skills.php: Master skill taxonomy management and catalog edits.",
                    "infoAuth.php: Stealth terminal gateway protecting system demonstration."
                ]
            },
            {
                badge: "DESIGN TOKENS & CLIENT SCRIPTS",
                title: "assets/ Directory",
                desc: "Houses the zero-framework CSS design tokens, responsive breakpoints, and modular vanilla ES6 scripts.",
                points: [
                    "css/style.css: 18,000+ lines of custom CSS variables, themes, and layouts.",
                    "css/admin.css: Dedicated administration portal design styling.",
                    "js/nav.js: Dropdowns, theme switcher, and async notification handlers.",
                    "images/skillconnect-logo.svg: Official scalable vector project branding."
                ]
            },
            {
                badge: "PRESENTATION VIEWS & DASHBOARD",
                title: "Root Application Views",
                desc: "User-facing page entry points serving trainees, trainers, and public visitors.",
                points: [
                    "index.php: Public landing page with secret demonstration heart trigger.",
                    "dashboard.php: Core application dashboard with smart mentor recommendation engine.",
                    "search.php: Multi-filter mentor search with batched skill preloading.",
                    "messages.php: Direct messaging interface with real-time stream."
                ]
            }
        ];

        function renderDirFolder(idx) {
            const data = dirFolders[idx];
            if (!data) return;

            document.getElementById('dir-purpose-badge').textContent = data.badge;
            document.getElementById('dir-purpose-title').textContent = data.title;
            document.getElementById('dir-purpose-desc').textContent = data.desc;

            let pointsHtml = '';
            data.points.forEach(p => {
                pointsHtml += `<li><span class="point-icon">✓</span> <span>${p}</span></li>`;
            });
            document.getElementById('dir-purpose-points').innerHTML = pointsHtml;

            // Collapse all folders except the active one (User Rule: collapse current & open next)
            for (let i = 0; i <= 4; i++) {
                const row = document.getElementById('dir-row-' + i);
                const fileList = document.getElementById('files-list-' + i);
                const icon = document.getElementById('folder-icon-' + i);
                
                const isCurrent = (i === idx);
                if (row) row.classList.toggle('active-folder', isCurrent);
                if (fileList) fileList.style.display = isCurrent ? 'flex' : 'none';
                if (icon) icon.textContent = isCurrent ? '📂' : '📁';
                
                if (isCurrent && row) {
                    row.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                }
            }

            const names = ["includes/", "admin/", "assets/", "Root Views", "Next Slide: Tech Stack"];
            document.getElementById('dir-btn-text').textContent = (idx < 4) ? `Next Folder (${names[idx]})` : "Next Slide: Tech Stack";
        }

        function setDirFolder(idx) {
            currentDirFolder = idx;
            renderDirFolder(idx);
        }

        function nextDirFolder() {
            nextAction();
        }

        renderDirFolder(0);

        // =========================================================================
        // 4. TECH STACK CAROUSEL TABS (Original Logos)
        // =========================================================================
        function setTechTab(tabIdx) {
            currentTechTab = tabIdx;
            document.querySelectorAll('.tech-nav-pill').forEach((pill, i) => {
                pill.classList.toggle('active', i === tabIdx);
            });
            document.querySelectorAll('.tech-subframe-card').forEach((card, i) => {
                card.classList.toggle('active', i === tabIdx);
            });
        }
    </script>
</body>
</html>
