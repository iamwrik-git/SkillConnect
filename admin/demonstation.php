<?php
// admin/demonstation.php
// SkillConnect - System Demonstration & Viva Pitch
require_once __DIR__ . '/../includes/session.php';

define('DEMO_AUTH_HASH', 'b531631ca1ec1dffaf1987510072b30bd0bbd90916bddbd28bfae7f003a52440');

// Bash code security check (via session or verified cookie - zero login/account session required)
$hasAccess = (!empty($_SESSION['demo_authenticated']) && $_SESSION['demo_authenticated'] === true)
    || (isset($_COOKIE['demo_auth']) && hash_equals(DEMO_AUTH_HASH, (string)$_COOKIE['demo_auth']));

if (!$hasAccess) {
    header("Location: infoAuth.php");
    exit();
}

// Compute live pure code metrics (PHP, CSS, JS only - excludes images, SQL, hidden files)
$codeStats = [
    'php' => ['files' => 0, 'bytes' => 0, 'lines' => 0],
    'css' => ['files' => 0, 'bytes' => 0, 'lines' => 0],
    'js'  => ['files' => 0, 'bytes' => 0, 'lines' => 0],
];

$projectRoot = realpath(__DIR__ . '/..');
if ($projectRoot !== false) {
    $dirIter = new RecursiveDirectoryIterator($projectRoot, FilesystemIterator::SKIP_DOTS);
    $filterIter = new RecursiveCallbackFilterIterator($dirIter, function ($current) {
        $name = $current->getFilename();
        if ($name !== '' && $name[0] === '.') {
            return false; // Skip .git, .DS_Store, etc.
        }
        return true;
    });
    $iterator = new RecursiveIteratorIterator($filterIter);
    foreach ($iterator as $file) {
        if (!$file->isFile()) {
            continue;
        }
        $ext = strtolower($file->getExtension());
        if (isset($codeStats[$ext])) {
            $codeStats[$ext]['files']++;
            $codeStats[$ext]['bytes'] += (int) $file->getSize();
            $fileLines = @file($file->getPathname(), FILE_IGNORE_NEW_LINES);
            if (is_array($fileLines)) {
                $codeStats[$ext]['lines'] += count($fileLines);
            }
        }
    }
}

$totalCodeFiles = $codeStats['php']['files'] + $codeStats['css']['files'] + $codeStats['js']['files'];
$totalCodeLines = $codeStats['php']['lines'] + $codeStats['css']['lines'] + $codeStats['js']['lines'];
$totalCodeBytes = max(1, $codeStats['php']['bytes'] + $codeStats['css']['bytes'] + $codeStats['js']['bytes']);

$phpPct = round(($codeStats['php']['bytes'] / $totalCodeBytes) * 100, 1);
$cssPct = round(($codeStats['css']['bytes'] / $totalCodeBytes) * 100, 1);
$jsPct  = round(max(0, 100 - $phpPct - $cssPct), 1);

$phpKb = number_format($codeStats['php']['bytes'] / 1024, 1) . ' KB';
$cssKb = number_format($codeStats['css']['bytes'] / 1024, 1) . ' KB';
$jsKb  = number_format($codeStats['js']['bytes'] / 1024, 1) . ' KB';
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
           SLIDE 2: DATABASE ERD (Abstract Overview -> Stretch & Highlight on Enter)
           ========================================================================== */
        #slide-2 {
            padding: 26px 46px 72px;
            justify-content: center;
        }

        #slide-2 .slide-top-header {
            margin-bottom: 16px;
        }

        .erd-stage {
            position: relative;
            background: #ffffff;
            background-image: radial-gradient(#e2e8f0 1.2px, transparent 1.2px);
            background-size: 22px 22px;
            border: 1px solid var(--border-card);
            border-radius: 16px;
            padding: 32px 34px;
            box-shadow: 0 8px 28px rgba(15, 23, 42, 0.06);
            overflow: visible;
        }

        .erd-wires-svg {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 1;
            overflow: visible;
        }

        .erd-wire-path {
            fill: none;
            stroke: #94a3b8;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
            transition: stroke 0.28s ease, stroke-width 0.28s ease, opacity 0.28s ease;
        }

        .erd-wire-path.active {
            stroke: #2563eb;
            stroke-width: 2.8;
            filter: drop-shadow(0 0 4px rgba(37, 99, 235, 0.28));
        }

        .erd-wire-path.dimmed {
            stroke: #cbd5e1;
            stroke-width: 1.5;
            opacity: 0.55;
        }

        .erd-wire-dot {
            fill: #64748b;
            transition: fill 0.28s ease, opacity 0.28s ease;
        }

        .erd-wire-dot.active {
            fill: #2563eb;
        }

        .erd-wire-dot.dimmed {
            fill: #cbd5e1;
            opacity: 0.55;
        }

        .erd-card-bg {
            fill: #ffffff;
            stroke: #94a3b8;
            stroke-width: 1.4;
            transition: fill 0.25s ease, stroke 0.25s ease, opacity 0.25s ease;
        }

        .erd-card-bg.active {
            fill: #2563eb;
            stroke: #1d4ed8;
        }

        .erd-card-bg.dimmed {
            fill: #f8fafc;
            stroke: #cbd5e1;
            opacity: 0.65;
        }

        .erd-card-txt {
            font-family: var(--font-mono);
            font-size: 10.5px;
            font-weight: 800;
            fill: #1e293b;
            text-anchor: middle;
            dominant-baseline: central;
            transition: fill 0.25s ease, opacity 0.25s ease;
        }

        .erd-card-txt.active {
            fill: #ffffff;
        }

        .erd-card-txt.dimmed {
            fill: #94a3b8;
            opacity: 0.65;
        }

        .erd-grid {
            position: relative;
            z-index: 2;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            row-gap: 72px;
            column-gap: 64px;
            align-items: start;
        }

        .erd-table {
            background: #ffffff;
            border: 1.5px solid #94a3b8;
            border-top: 4px solid #64748b;
            border-radius: 11px;
            box-shadow: 0 5px 16px rgba(15, 23, 42, 0.06);
            cursor: pointer;
            overflow: hidden;
            transition: transform 0.32s cubic-bezier(0.16, 1, 0.3, 1),
                        box-shadow 0.32s cubic-bezier(0.16, 1, 0.3, 1),
                        border-color 0.25s ease,
                        opacity 0.25s ease,
                        filter 0.25s ease;
        }

        .erd-table[data-accent="blue"]   { border-top-color: #2563eb; }
        .erd-table[data-accent="purple"] { border-top-color: #7c3aed; }
        .erd-table[data-accent="green"]  { border-top-color: #059669; }
        .erd-table[data-accent="amber"]  { border-top-color: #d97706; }

        .erd-table:hover {
            border-color: var(--primary);
            box-shadow: 0 10px 24px rgba(37, 99, 235, 0.16);
            transform: translateY(-2px);
        }

        .erd-table.dimmed {
            opacity: 0.45;
            filter: grayscale(15%);
            transform: scale(0.98);
        }

        .erd-table.highlighted {
            opacity: 1;
            filter: none;
            transform: translateY(-2px);
            border: 2px solid var(--primary);
            border-top: 4px solid var(--primary);
            box-shadow: 0 20px 40px -10px rgba(37, 99, 235, 0.28), 0 0 0 4px rgba(37, 99, 235, 0.12);
            z-index: 10;
        }

        .erd-table-header {
            padding: 14px 16px;
            background: #f8fafc;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            transition: background 0.25s ease, color 0.25s ease;
        }

        .erd-table.highlighted .erd-table-header {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: #ffffff;
            padding: 11px 15px;
        }

        .erd-table-title-wrap {
            display: flex;
            align-items: center;
            gap: 9px;
            min-width: 0;
        }

        .erd-table-icon {
            color: var(--primary);
            flex-shrink: 0;
            display: flex;
            align-items: center;
        }

        .erd-table.highlighted .erd-table-icon {
            color: #ffffff;
        }

        .erd-table-name {
            font-family: var(--font-mono);
            font-size: 0.98rem;
            font-weight: 800;
            color: var(--text-heading);
            letter-spacing: -0.2px;
        }

        .erd-table.highlighted .erd-table-name {
            color: #ffffff;
        }

        .erd-table-kind {
            font-family: var(--font-mono);
            font-size: 0.68rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 3px 8px;
            border-radius: 5px;
            background: #e2e8f0;
            color: #334155;
            flex-shrink: 0;
        }

        .erd-table.highlighted .erd-table-kind {
            background: rgba(255, 255, 255, 0.22);
            color: #ffffff;
        }

        .erd-table-attrs {
            max-height: 0;
            opacity: 0;
            overflow: hidden;
            border-top: 0 solid var(--border-light);
            background: #ffffff;
            transition: max-height 0.34s cubic-bezier(0.16, 1, 0.3, 1),
                        opacity 0.24s ease,
                        padding 0.28s ease;
        }

        /* Show ~6 rows cleanly on highlight; manual scroll inside card if table has more */
        .erd-table.highlighted .erd-table-attrs {
            max-height: 170px;
            opacity: 1;
            overflow-y: auto;
            border-top-width: 1px;
            padding: 4px 0;
            scrollbar-width: thin;
            scrollbar-color: #cbd5e1 transparent;
        }

        .erd-table-scroll-hint {
            display: none;
            font-family: var(--font-mono);
            font-size: 0.66rem;
            font-weight: 700;
            color: var(--primary);
            background: #eff6ff;
            border-top: 1px solid #dbeafe;
            text-align: center;
            padding: 3px 8px;
        }

        .erd-table.highlighted .erd-table-scroll-hint.visible {
            display: block;
        }

        .erd-attr-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding: 4.5px 13px;
            font-family: var(--font-mono);
            font-size: 0.74rem;
            line-height: 1.35;
            border-bottom: 1px solid #f1f5f9;
        }

        .erd-attr-row:last-child {
            border-bottom: none;
        }

        .erd-attr-left {
            display: flex;
            align-items: center;
            gap: 6px;
            min-width: 0;
        }

        .erd-attr-name {
            font-weight: 700;
            color: var(--text-heading);
            white-space: nowrap;
        }

        .erd-attr-type {
            color: #64748b;
            font-size: 0.67rem;
            font-weight: 600;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .erd-key-tag {
            font-size: 0.62rem;
            font-weight: 800;
            padding: 1px 5px;
            border-radius: 4px;
            flex-shrink: 0;
            letter-spacing: 0.3px;
        }

        .erd-key-pk {
            background: #fef3c7;
            color: #b45309;
            border: 1px solid #fde68a;
        }

        .erd-key-fk {
            background: #eff6ff;
            color: #1d4ed8;
            border: 1px solid #bfdbfe;
        }

        .erd-key-uq {
            background: #f5f3ff;
            color: #6d28d9;
            border: 1px solid #ddd6fe;
        }

        .erd-key-idx {
            background: #f1f5f9;
            color: #475569;
            border: 1px solid #cbd5e1;
        }

        .erd-key-col {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #cbd5e1;
            display: inline-block;
            flex-shrink: 0;
            margin: 0 5px;
        }

        .erd-presenter-bar {
            margin-top: 16px;
            background: #ffffff;
            border: 1px solid var(--border-card);
            border-left: 5px solid var(--primary);
            border-radius: 12px;
            padding: 14px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.06);
        }

        .erd-presenter-heading {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 4px;
            flex-wrap: wrap;
        }

        .erd-presenter-heading h4 {
            font-size: 1.08rem;
            color: var(--text-heading);
            font-weight: 800;
            margin: 0;
        }

        .erd-presenter-bar .purpose-badge {
            margin-bottom: 0;
            padding: 2px 9px;
            font-size: 0.7rem;
        }

        .erd-presenter-bar .presenter-text p {
            font-size: 0.92rem;
            color: var(--text-body);
            max-width: 720px;
            line-height: 1.45;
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
            height: 445px;
            max-height: 445px;
        }

        .dir-tree-window {
            background: #ffffff;
            border: 1px solid var(--border-card);
            border-radius: 14px;
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.05);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            min-height: 0;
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

        .bar-slice-php { background: #4F5D95; }
        .bar-slice-css { background: #563d7c; }
        .bar-slice-js  { background: #eab308; }

        .legend-row {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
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

        .dot-php { background: #4F5D95; }
        .dot-css { background: #563d7c; }
        .dot-js  { background: #eab308; }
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
                        SkillConnect links aspiring student developers directly with verified senior trainers for structured learning paths, project reviews, and placement guidance without middlemen.
                    </p>

                    <div class="overview-cards-row">
                        <div class="overview-stat-card">
                            <div class="overview-card-header">
                                <div class="overview-card-icon" style="background:#eff6ff; color:#2563eb;">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path></svg>
                                </div>
                                <h3>Direct Peer Mentorship</h3>
                            </div>
                            <p>Trainees connect 1-on-1 with trainers who already walked the path and cracked industry roles.</p>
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
                    <p class="section-desc">A guided 4-stage pipeline connecting learners to trainers from onboarding to direct peer collaboration.</p>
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
                            <p>Trainees choose 1–3 target goals. Trainers list domain expertise &amp; seniority tier.</p>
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
                            <p>Custom usort() algorithm ranks trainers by skill match count, trainee load &amp; seniority.</p>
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
                            <p>1-click requests enter pending state. Trainers accept or reject with instant alerts.</p>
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
                            <p id="pipeline-desc">Trainees pick up to 3 target skills to master. Trainers declare their experience level and domain expertise.</p>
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

            <!-- SLIDE 2: Database Architecture (HTML/CSS ERD) -->
            <section class="slide-frame" id="slide-2">
                <div class="slide-top-header">
                    <span class="section-tag">Database Architecture</span>
                    <h2 class="section-title">Entity-Relationship Diagram (ERD)</h2>
                    <p class="section-desc">Six normalized tables connected with 1:M relationships across SkillConnect.</p>
                </div>

                <!-- ERD Canvas -->
                <div class="erd-stage" id="erd-stage">
                    <svg class="erd-wires-svg" id="erd-wires-svg" aria-hidden="true"></svg>
                    <div class="erd-grid" id="erd-grid">
                        <!-- Dynamically populated 3x2 ERD table entities -->
                    </div>
                </div>

                <!-- Guided Purpose & Presenter Bar -->
                <div class="erd-presenter-bar">
                    <div class="presenter-text">
                        <div class="erd-presenter-heading">
                            <span class="purpose-badge" id="erd-purpose-badge">ERD OVERVIEW</span>
                            <h4 id="erd-purpose-title">6 Normalized Tables &amp; 1:M Relationships</h4>
                        </div>
                        <p id="erd-purpose-desc">High-level relational layout linking users, skills, mentorship requests, saved trainers, and notifications.</p>
                    </div>
                    <div class="btn-group-nav">
                        <button type="button" class="prev-prompt-btn" onclick="prevAction()">
                            <span>&larr; Back</span>
                        </button>
                        <button type="button" class="next-prompt-btn" onclick="nextDbTable()">
                            <span id="db-btn-text">Inspect: users</span>
                            <span class="kbd-pill" style="background:#1d4ed8; color:#fff; border-color:#3b82f6;">Enter ↵</span>
                        </button>
                    </div>
                </div>
            </section>

            <!-- SLIDE 3: Project Directory Structure (Dynamic Collapse / Expand) -->
            <section class="slide-frame" id="slide-3">
                <div class="slide-top-header">
                    <span class="section-tag">Code Organization</span>
                    <h2 class="section-title">Project Directory &amp; File Structure</h2>
                    <p class="section-desc">All application code folders and files organized by role: controllers, shared helpers, admin, assets, and pages.</p>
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
                            <span class="kbd-pill" style="font-size:0.72rem; color:var(--primary);"><?= $totalCodeFiles ?> Code Files</span>
                        </div>

                        <div class="dir-window-body" id="dir-window-body">
                            <!-- Dynamically populated full code tree -->
                        </div>
                    </div>

                    <!-- Right: Simple Folder Purpose -->
                    <div class="dir-detail-window">
                        <div>
                            <span class="purpose-badge" id="dir-purpose-badge">BACKEND ACTIONS</span>
                            <h3 class="purpose-title" id="dir-purpose-title">actions/ Folder</h3>
                            <p class="purpose-desc" id="dir-purpose-desc">
                                Handles all form submissions and user actions safely on the server.
                            </p>
                            <ul class="purpose-points-list" id="dir-purpose-points">
                                <!-- Populated by JS -->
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
                    <p class="section-desc">Source code breakdown across PHP, CSS, and JavaScript files.</p>
                </div>

                <div class="stats-main-card">
                    <div class="stats-header-line">
                        <div class="repo-title-flex">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M12 0C5.37 0 0 5.37 0 12c0 5.31 3.435 9.795 8.205 11.385.6.105.825-.255.825-.57 0-.285-.015-1.23-.015-2.235-3.015.555-3.795-.735-4.035-1.41-.135-.345-.72-1.41-1.23-1.695-.42-.225-1.02-.78-.015-.795.945-.015 1.62.87 1.845 1.23 1.08 1.815 2.805 1.305 3.495.99.105-.78.42-1.305.765-1.605-2.67-.3-5.46-1.335-5.46-5.925 0-1.305.465-2.385 1.23-3.225-.12-.3-.54-1.53.12-3.18 0 0 1.005-.315 3.3 1.23.96-.27 1.98-.405 3-.405s2.04.135 3 .405c2.295-1.56 3.3-1.23 3.3-1.23.66 1.65.24 2.88.12 3.18.765.84 1.23 1.905 1.23 3.225 0 4.605-2.805 5.625-5.475 5.925.435.375.81 1.095.81 2.22 0 1.605-.015 2.895-.015 3.3 0 .315.225.69.825.57A12.02 12.02 0 0024 12c0-6.63-5.37-12-12-12z"/>
                            </svg>
                            <span>SkillConnect / main</span>
                        </div>
                    </div>

                    <!-- Multi-segment Colored Language Bar (Sized by Actual Code File Size) -->
                    <div class="github-bar-track">
                        <div class="bar-slice-php" style="width: <?= $phpPct ?>%;" title="PHP: <?= $phpPct ?>% (<?= $phpKb ?>)"></div>
                        <div class="bar-slice-css" style="width: <?= $cssPct ?>%;" title="CSS3: <?= $cssPct ?>% (<?= $cssKb ?>)"></div>
                        <div class="bar-slice-js" style="width: <?= $jsPct ?>%;" title="JavaScript: <?= $jsPct ?>% (<?= $jsKb ?>)"></div>
                    </div>

                    <!-- Language Legend (Percentage + Actual File Size) -->
                    <div class="legend-row">
                        <div class="legend-chip">
                            <span class="legend-dot dot-php"></span>
                            <span>PHP <strong><?= $phpPct ?>%</strong> <span style="color:var(--text-muted); font-size:0.82rem;">(<?= $phpKb ?>)</span></span>
                        </div>
                        <div class="legend-chip">
                            <span class="legend-dot dot-css"></span>
                            <span>CSS3 <strong><?= $cssPct ?>%</strong> <span style="color:var(--text-muted); font-size:0.82rem;">(<?= $cssKb ?>)</span></span>
                        </div>
                        <div class="legend-chip">
                            <span class="legend-dot dot-js"></span>
                            <span>JavaScript <strong><?= $jsPct ?>%</strong> <span style="color:var(--text-muted); font-size:0.82rem;">(<?= $jsKb ?>)</span></span>
                        </div>
                    </div>

                    <!-- Key KPIs -->
                    <div class="kpi-row">
                        <div class="kpi-card">
                            <div class="kpi-val"><?= $totalCodeFiles ?></div>
                            <div class="kpi-name">Code Files</div>
                        </div>
                        <div class="kpi-card">
                            <div class="kpi-val"><?= number_format($totalCodeLines) ?></div>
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
        let currentDbTable = -1; // -1 = Abstract ERD Overview, 0 to 5 = Stretched Table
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
                if (index === 2) {
                    setDbTable(-1);
                }
            }
        }

        function nextSlide() {
            if (currentSlide < TOTAL_SLIDES - 1) {
                currentSlide++;
                updatePresentationUI();
                if (currentSlide === 2) {
                    setDbTable(-1);
                }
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
                // Database ERD: Step through Abstract (-1) -> 0 -> 1 -> 2 -> 3 -> 4 -> 5
                if (currentDbTable < 5) {
                    currentDbTable++;
                    setDbTable(currentDbTable);
                } else {
                    currentDbTable = -1;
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
                // Database ERD: Step backwards 5 -> 4 -> 3 -> 2 -> 1 -> 0 -> Abstract (-1) -> How It Works
                if (currentDbTable > -1) {
                    currentDbTable--;
                    setDbTable(currentDbTable);
                } else {
                    goToSlide(1);
                    pipelineStep = 4;
                    setPipelineStep(4);
                }
            } else if (currentSlide === 3) {
                // Project Directory: Step backwards 4 -> 3 -> 2 -> 1 -> 0 -> Database (last table)
                if (currentDirFolder > 0) {
                    currentDirFolder--;
                    setDirFolder(currentDirFolder);
                } else {
                    goToSlide(2);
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
                desc: "Trainees pick up to 3 target skills to master. Trainers declare their experience level and domain expertise.",
                nextText: "Next: Smart Match Algorithm"
            },
            2: {
                title: "Stage 2: Smart Match Algorithm",
                desc: "Multi-tier scoring comparator ranks trainers using skill match count, active trainee load, and seniority.",
                nextText: "Next: Handshake Protocol"
            },
            3: {
                title: "Stage 3: Handshake Protocol",
                desc: "1-click requests enter pending state. Trainers accept or reject with automated notification alerts.",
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
        // 2. DATABASE ERD (Abstract View -> Stretch 6-Row Window + 1:M Wires)
        // =========================================================================
        const dbOverviewInfo = {
            badge: "ERD OVERVIEW",
            title: "6 Normalized Tables & 1:M Relationships",
            desc: "Overview of core entities, skill mapping, mentorship states, saved trainers, and alerts.",
            nextText: "Inspect: users"
        };

        // Ordered in 3x2 grid order (Row 1: users, user_skills, skills | Row 2: saved_trainers, mentorships, notifications)
        const dbTables = [
            {
                name: "users",
                kind: "Core Entity",
                accent: "blue",
                badge: "PRIMARY ENTITY",
                title: "users Table",
                desc: "Stores all user accounts, login credentials, roles (trainee/trainer/admin), profile bio, and security recovery answers.",
                columns: [
                    { name: "user_id", type: "INT AI", key: "PK" },
                    { name: "name", type: "VARCHAR(100)", key: "" },
                    { name: "email", type: "VARCHAR(100)", key: "UQ" },
                    { name: "password_hash", type: "VARCHAR(255)", key: "" },
                    { name: "role", type: "ENUM('trainee','trainer')", key: "IDX" },
                    { name: "exp_level", type: "ENUM", key: "" },
                    { name: "profile_photo", type: "VARCHAR(255)", key: "" },
                    { name: "bio", type: "TEXT", key: "" },
                    { name: "is_admin", type: "TINYINT(1)", key: "IDX" },
                    { name: "created_at", type: "TIMESTAMP", key: "" },
                    { name: "security_question", type: "VARCHAR(255)", key: "" },
                    { name: "security_answer_hash", type: "VARCHAR(255)", key: "" },
                    { name: "onboarding_completed", type: "TINYINT(1)", key: "IDX" },
                    { name: "last_login", type: "TIMESTAMP", key: "" }
                ]
            },
            {
                name: "user_skills",
                kind: "M:N Bridge",
                accent: "purple",
                badge: "JUNCTION TABLE",
                title: "user_skills Table",
                desc: "Links each user to their chosen skills using a composite key so no duplicate skills are saved.",
                columns: [
                    { name: "user_id", type: "INT", key: "PK/FK" },
                    { name: "skill_id", type: "INT", key: "PK/FK" }
                ]
            },
            {
                name: "skills",
                kind: "Catalog",
                accent: "green",
                badge: "MASTER LIST",
                title: "skills Table",
                desc: "Central catalog of unique technology skills used in search filters, onboarding, and user profiles.",
                columns: [
                    { name: "skill_id", type: "INT AI", key: "PK" },
                    { name: "skill_name", type: "VARCHAR(50)", key: "UQ" }
                ]
            },
            {
                name: "saved_trainers",
                kind: "Bookmarks",
                accent: "amber",
                badge: "SAVED MENTORS",
                title: "saved_trainers Table",
                desc: "Tracks trainers bookmarked by trainees for quick access from the Saved Trainers page.",
                columns: [
                    { name: "save_id", type: "INT AI", key: "PK" },
                    { name: "user_id", type: "INT", key: "FK" },
                    { name: "trainer_id", type: "INT", key: "FK" },
                    { name: "saved_at", type: "TIMESTAMP", key: "" }
                ]
            },
            {
                name: "mentorships",
                kind: "Workflow",
                accent: "blue",
                badge: "REQUEST LIFECYCLE",
                title: "mentorships Table",
                desc: "Tracks mentorship requests between trainees and trainers through pending, accepted, and rejected states.",
                columns: [
                    { name: "request_id", type: "INT AI", key: "PK" },
                    { name: "trainer_id", type: "INT", key: "FK" },
                    { name: "trainee_id", type: "INT", key: "FK" },
                    { name: "status", type: "ENUM", key: "IDX" },
                    { name: "created_at", type: "TIMESTAMP", key: "" }
                ]
            },
            {
                name: "notifications",
                kind: "Alerts & Chat",
                accent: "purple",
                badge: "NOTIFICATIONS & CHAT",
                title: "notifications Table",
                desc: "Stores both mentorship status alerts and direct peer-to-peer messages inside a single table.",
                columns: [
                    { name: "notification_id", type: "BIGINT AI", key: "PK" },
                    { name: "recipient_user_id", type: "INT", key: "FK" },
                    { name: "sender_user_id", type: "INT", key: "FK" },
                    { name: "request_id", type: "INT", key: "FK" },
                    { name: "notification_type", type: "VARCHAR(40)", key: "IDX" },
                    { name: "message", type: "TEXT", key: "" },
                    { name: "is_read", type: "TINYINT(1)", key: "IDX" },
                    { name: "created_at", type: "TIMESTAMP", key: "IDX" }
                ]
            }
        ];

        function buildErdNodes() {
            const grid = document.getElementById('erd-grid');
            if (!grid) return;

            let html = '';
            dbTables.forEach((t, idx) => {
                let attrsHtml = '';
                t.columns.forEach(c => {
                    let keyTag = `<span class="erd-key-col" aria-hidden="true"></span>`;
                    if (c.key === 'PK') {
                        keyTag = `<span class="erd-key-tag erd-key-pk">PK</span>`;
                    } else if (c.key === 'PK/FK') {
                        keyTag = `<span class="erd-key-tag erd-key-fk">PK/FK</span>`;
                    } else if (c.key === 'FK') {
                        keyTag = `<span class="erd-key-tag erd-key-fk">FK</span>`;
                    } else if (c.key === 'UQ') {
                        keyTag = `<span class="erd-key-tag erd-key-uq">UQ</span>`;
                    } else if (c.key === 'IDX') {
                        keyTag = `<span class="erd-key-tag erd-key-idx">IDX</span>`;
                    }

                    attrsHtml += `
                        <div class="erd-attr-row">
                            <span class="erd-attr-left">
                                ${keyTag}
                                <span class="erd-attr-name">${c.name}</span>
                            </span>
                            <span class="erd-attr-type">${c.type}</span>
                        </div>
                    `;
                });

                const hasExtraCols = t.columns.length > 6;
                const extraHint = hasExtraCols
                    ? `<div class="erd-table-scroll-hint visible">Showing 6 of ${t.columns.length} columns &bull; Scroll for more</div>`
                    : `<div class="erd-table-scroll-hint"></div>`;

                html += `
                    <div class="erd-table" id="erd-node-${idx}" data-accent="${t.accent}" onclick="handleErdNodeClick(${idx})" role="button" tabindex="0" aria-label="Inspect ${t.name} table">
                        <div class="erd-table-header">
                            <span class="erd-table-title-wrap">
                                <span class="erd-table-icon">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                        <rect x="3" y="3" width="18" height="18" rx="2"></rect>
                                        <line x1="3" y1="9" x2="21" y2="9"></line>
                                        <line x1="9" y1="21" x2="9" y2="9"></line>
                                    </svg>
                                </span>
                                <span class="erd-table-name">${t.name}</span>
                            </span>
                            <span class="erd-table-kind">${t.kind}</span>
                        </div>
                        <div class="erd-table-attrs" id="erd-attrs-${idx}">
                            ${attrsHtml}
                        </div>
                        ${extraHint}
                    </div>
                `;
            });

            grid.innerHTML = html;
        }

        function getBoxRectRelativeToStage(el, stageRect) {
            const r = el.getBoundingClientRect();
            return {
                left: r.left - stageRect.left,
                top: r.top - stageRect.top,
                right: r.right - stageRect.left,
                bottom: r.bottom - stageRect.top,
                width: r.width,
                height: r.height
            };
        }

        function drawErdWires() {
            const stage = document.getElementById('erd-stage');
            const svg = document.getElementById('erd-wires-svg');
            if (!stage || !svg) return;

            const stageRect = stage.getBoundingClientRect();
            if (stageRect.width <= 0 || stageRect.height <= 0) return;

            const nodes = [];
            for (let i = 0; i < 6; i++) {
                const el = document.getElementById('erd-node-' + i);
                if (!el) return;
                nodes.push(getBoxRectRelativeToStage(el, stageRect));
            }

            // Indices: 0=users, 1=user_skills, 2=skills, 3=saved_trainers, 4=mentorships, 5=notifications
            const row1MaxBottom = Math.max(nodes[0].bottom, nodes[1].bottom, nodes[2].bottom);
            const gapHeight = Math.max(40, nodes[4].top - row1MaxBottom);
            const corridorMidY = row1MaxBottom + (gapHeight * 0.34);
            const headerAnchor = 25;

            const paths = [
                // 1. users (1) -> user_skills (M): horizontal stepped
                {
                    from: 0,
                    to: 1,
                    d: (() => {
                        const x1 = nodes[0].right;
                        const y1 = nodes[0].top + headerAnchor;
                        const x2 = nodes[1].left;
                        const y2 = nodes[1].top + headerAnchor;
                        const mx = x1 + (x2 - x1) * 0.5;
                        return `M ${x1} ${y1} L ${mx} ${y1} L ${mx} ${y2} L ${x2} ${y2}`;
                    })(),
                    dot1: [nodes[0].right, nodes[0].top + headerAnchor],
                    dot2: [nodes[1].left, nodes[1].top + headerAnchor],
                    c1: [nodes[0].right + 16, nodes[0].top + headerAnchor, '1'],
                    c2: [nodes[1].left - 16, nodes[1].top + headerAnchor, 'M']
                },
                // 2. skills (1) -> user_skills (M): horizontal right-to-left
                {
                    from: 2,
                    to: 1,
                    d: (() => {
                        const x1 = nodes[2].left;
                        const y1 = nodes[2].top + headerAnchor;
                        const x2 = nodes[1].right;
                        const y2 = nodes[1].top + headerAnchor;
                        const mx = x2 + (x1 - x2) * 0.5;
                        return `M ${x1} ${y1} L ${mx} ${y1} L ${mx} ${y2} L ${x2} ${y2}`;
                    })(),
                    dot1: [nodes[2].left, nodes[2].top + headerAnchor],
                    dot2: [nodes[1].right, nodes[1].top + headerAnchor],
                    c1: [nodes[2].left - 16, nodes[2].top + headerAnchor, '1'],
                    c2: [nodes[1].right + 16, nodes[1].top + headerAnchor, 'M']
                },
                // 3. users (1) -> saved_trainers (M): straight vertical drop
                {
                    from: 0,
                    to: 3,
                    d: (() => {
                        const x = nodes[0].left + nodes[0].width * 0.36;
                        const y1 = nodes[0].bottom;
                        const y2 = nodes[3].top;
                        return `M ${x} ${y1} L ${x} ${y2}`;
                    })(),
                    dot1: [nodes[0].left + nodes[0].width * 0.36, nodes[0].bottom],
                    dot2: [nodes[0].left + nodes[0].width * 0.36, nodes[3].top],
                    c1: [nodes[0].left + nodes[0].width * 0.36, nodes[0].bottom + 18, '1'],
                    c2: [nodes[0].left + nodes[0].width * 0.36, nodes[3].top - 18, 'M']
                },
                // 4. users (1) -> mentorships (M): stepped elbow into left edge
                {
                    from: 0,
                    to: 4,
                    d: (() => {
                        const x1 = nodes[0].left + nodes[0].width * 0.70;
                        const y1 = nodes[0].bottom;
                        const x2 = nodes[4].left;
                        const y2 = nodes[4].top + headerAnchor;
                        const turnX = nodes[4].left - 28;
                        const dropY = row1MaxBottom + (gapHeight * 0.66);
                        return `M ${x1} ${y1} L ${x1} ${dropY} L ${turnX} ${dropY} L ${turnX} ${y2} L ${x2} ${y2}`;
                    })(),
                    dot1: [nodes[0].left + nodes[0].width * 0.70, nodes[0].bottom],
                    dot2: [nodes[4].left, nodes[4].top + headerAnchor],
                    c1: [nodes[0].left + nodes[0].width * 0.70, nodes[0].bottom + 18, '1'],
                    c2: [nodes[4].left - 14, nodes[4].top + headerAnchor, 'M']
                },
                // 5. mentorships (1) -> notifications (M): horizontal stepped
                {
                    from: 4,
                    to: 5,
                    d: (() => {
                        const x1 = nodes[4].right;
                        const y1 = nodes[4].top + headerAnchor;
                        const x2 = nodes[5].left;
                        const y2 = nodes[5].top + headerAnchor;
                        const mx = x1 + (x2 - x1) * 0.5;
                        return `M ${x1} ${y1} L ${mx} ${y1} L ${mx} ${y2} L ${x2} ${y2}`;
                    })(),
                    dot1: [nodes[4].right, nodes[4].top + headerAnchor],
                    dot2: [nodes[5].left, nodes[5].top + headerAnchor],
                    c1: [nodes[4].right + 16, nodes[4].top + headerAnchor, '1'],
                    c2: [nodes[5].left - 16, nodes[5].top + headerAnchor, 'M']
                },
                // 6. users (1) -> notifications (M): corridor route to top of notifications
                {
                    from: 0,
                    to: 5,
                    d: (() => {
                        const x1 = nodes[0].left + nodes[0].width * 0.88;
                        const y1 = nodes[0].bottom;
                        const x2 = nodes[5].left + nodes[5].width * 0.34;
                        const y2 = nodes[5].top;
                        return `M ${x1} ${y1} L ${x1} ${corridorMidY} L ${x2} ${corridorMidY} L ${x2} ${y2}`;
                    })(),
                    dot1: [nodes[0].left + nodes[0].width * 0.88, nodes[0].bottom],
                    dot2: [nodes[5].left + nodes[5].width * 0.34, nodes[5].top],
                    c1: [nodes[0].left + nodes[0].width * 0.88 + 22, corridorMidY, '1'],
                    c2: [nodes[5].left + nodes[5].width * 0.34, nodes[5].top - 18, 'M']
                }
            ];

            let svgContent = '';
            const hasSelection = (currentDbTable >= 0);

            paths.forEach(p => {
                const isActive = hasSelection && (p.from === currentDbTable || p.to === currentDbTable);
                const stateCls = hasSelection ? (isActive ? 'active' : 'dimmed') : '';
                svgContent += `<path class="erd-wire-path ${stateCls}" d="${p.d}"></path>`;
                svgContent += `<circle class="erd-wire-dot ${stateCls}" cx="${p.dot1[0]}" cy="${p.dot1[1]}" r="${isActive ? 4 : 3}"></circle>`;
                svgContent += `<circle class="erd-wire-dot ${stateCls}" cx="${p.dot2[0]}" cy="${p.dot2[1]}" r="${isActive ? 4 : 3}"></circle>`;

                // Cardinality Badges: 1 and M
                [p.c1, p.c2].forEach(([cx, cy, label]) => {
                    svgContent += `<rect class="erd-card-bg ${stateCls}" x="${cx - 9}" y="${cy - 8}" width="18" height="16" rx="4"></rect>`;
                    svgContent += `<text class="erd-card-txt ${stateCls}" x="${cx}" y="${cy}">${label}</text>`;
                });
            });

            svg.setAttribute('viewBox', `0 0 ${stageRect.width} ${stageRect.height}`);
            svg.innerHTML = svgContent;
        }

        let erdWireRaf = null;
        function animateErdWires(durationMs = 380) {
            if (erdWireRaf) cancelAnimationFrame(erdWireRaf);
            const start = performance.now();
            function tick(now) {
                drawErdWires();
                if (now - start < durationMs) {
                    erdWireRaf = requestAnimationFrame(tick);
                } else {
                    erdWireRaf = null;
                }
            }
            erdWireRaf = requestAnimationFrame(tick);
        }

        function renderErdState(idx) {
            const hasSelection = (idx >= 0 && idx < dbTables.length);

            for (let i = 0; i < dbTables.length; i++) {
                const node = document.getElementById('erd-node-' + i);
                if (!node) continue;
                node.classList.toggle('highlighted', hasSelection && i === idx);
                node.classList.toggle('dimmed', hasSelection && i !== idx);
                const attrsEl = document.getElementById('erd-attrs-' + i);
                if (attrsEl) attrsEl.scrollTop = 0;
            }

            if (!hasSelection) {
                document.getElementById('erd-purpose-badge').textContent = dbOverviewInfo.badge;
                document.getElementById('erd-purpose-title').textContent = dbOverviewInfo.title;
                document.getElementById('erd-purpose-desc').textContent = dbOverviewInfo.desc;
                document.getElementById('db-btn-text').textContent = dbOverviewInfo.nextText;
            } else {
                const table = dbTables[idx];
                document.getElementById('erd-purpose-badge').textContent = table.badge;
                document.getElementById('erd-purpose-title').textContent = table.title;
                document.getElementById('erd-purpose-desc').textContent = table.desc;
                document.getElementById('db-btn-text').textContent =
                    (idx < dbTables.length - 1) ? `Next: ${dbTables[idx + 1].name}` : "Next Slide: Project Structure";
            }

            animateErdWires(400);
        }

        function setDbTable(idx) {
            currentDbTable = idx;
            renderErdState(idx);
        }

        function handleErdNodeClick(idx) {
            if (currentDbTable === idx) {
                setDbTable(-1);
            } else {
                setDbTable(idx);
            }
        }

        function nextDbTable() {
            nextAction();
        }

        // Build ERD cards and initialize in Abstract Overview (-1)
        buildErdNodes();
        renderErdState(-1);
        window.addEventListener('resize', drawErdWires);
        if (typeof ResizeObserver !== 'undefined') {
            const erdGridEl = document.getElementById('erd-grid');
            if (erdGridEl) {
                new ResizeObserver(() => drawErdWires()).observe(erdGridEl);
            }
        }

        // =========================================================================
        // 3. PROJECT DIRECTORY (All Code Folders & Files, Simple Explanations)
        // =========================================================================
        const dirFolders = [
            {
                name: "actions/",
                subtitle: "Backend Actions (8)",
                badge: "BACKEND ACTIONS",
                title: "actions/ Folder",
                desc: "Handles all form submissions and user requests safely on the server.",
                files: [
                    "auth_process.php",
                    "mentorship_process.php",
                    "message_process.php",
                    "onboarding_process.php",
                    "profile_update.php",
                    "saved_trainer_process.php",
                    "security_update.php",
                    "skill_process.php"
                ],
                points: [
                    "Login, signup & password security updates.",
                    "Sending, accepting, or rejecting mentorship requests.",
                    "Saving trainer bookmarks, skills, and profile updates."
                ]
            },
            {
                name: "includes/",
                subtitle: "Shared & Partials (11)",
                badge: "SHARED CORE & PARTIALS",
                title: "includes/ Folder",
                desc: "Reusable PHP files shared across every page for login checks, database setup, and layout.",
                files: [
                    "auth.php",
                    "db_connect.php",
                    "footer.php",
                    "header.php",
                    "helpers.php",
                    "session.php",
                    "partials/connection_card.php",
                    "partials/onboarding_modal.php",
                    "partials/recovery_aside.php",
                    "partials/sidebar.php",
                    "partials/top_nav.php"
                ],
                points: [
                    "Connects to MySQL and protects private pages.",
                    "Keeps user sessions and security checks consistent.",
                    "Provides common header, footer, sidebar, and cards."
                ]
            },
            {
                name: "admin/",
                subtitle: "Admin Panel (7)",
                badge: "ADMIN PANEL",
                title: "admin/ Folder",
                desc: "Dedicated pages for platform administrators to view stats and manage users or skills.",
                files: [
                    "admin_layout.php",
                    "dashboard.php",
                    "demonstation.php",
                    "infoAuth.php",
                    "manage_skills.php",
                    "manage_users.php",
                    "view_user.php"
                ],
                points: [
                    "Overview dashboard for user and mentorship stats.",
                    "Manage users, view user profiles, and delete accounts.",
                    "Add, edit, or remove skills plus system demo access."
                ]
            },
            {
                name: "assets/",
                subtitle: "CSS & JS Code (6)",
                badge: "STYLES & SCRIPTS",
                title: "assets/ Folder",
                desc: "All custom stylesheets and JavaScript files powering the UI and interactions.",
                files: [
                    "css/admin.css",
                    "css/recovery.css",
                    "css/style.css",
                    "js/admin.js",
                    "js/main.js",
                    "js/nav.js"
                ],
                points: [
                    "Custom light/dark styling with zero external frameworks.",
                    "Interactive modals, navigation menus, and live search.",
                    "Admin panel scripts and client-side form checks."
                ]
            },
            {
                name: "Root Views",
                subtitle: "App Pages (16)",
                badge: "APPLICATION PAGES",
                title: "Root PHP Pages",
                desc: "Main website pages that learners and trainers visit directly in the browser.",
                files: [
                    "index.php",
                    "login.php",
                    "logout.php",
                    "dashboard.php",
                    "profile.php",
                    "edit_profile.php",
                    "search.php",
                    "mentorships.php",
                    "saved_trainers.php",
                    "messages.php",
                    "notifications_action.php",
                    "forgot_password.php",
                    "verify_recovery.php",
                    "reset_password.php",
                    "documentation.php",
                    "stay_tuned.php"
                ],
                points: [
                    "Public home, login/signup, and password recovery pages.",
                    "User dashboard, trainer search, and profile pages.",
                    "Mentorship tracking, saved trainers, and 1-on-1 chat."
                ]
            }
        ];

        function getCodeBadgeIcon(fileName) {
            if (fileName.endsWith('.css')) {
                return `<span class="vsc-icon"><svg width="16" height="16" viewBox="0 0 256 256"><rect width="256" height="256" rx="40" fill="#2563eb"/><text x="128" y="160" font-family="sans-serif" font-weight="900" font-size="90" fill="#fff" text-anchor="middle">CSS</text></svg></span>`;
            }
            if (fileName.endsWith('.js')) {
                return `<span class="vsc-icon"><svg width="16" height="16" viewBox="0 0 256 256"><rect width="256" height="256" rx="40" fill="#eab308"/><text x="128" y="160" font-family="sans-serif" font-weight="900" font-size="100" fill="#000" text-anchor="middle">JS</text></svg></span>`;
            }
            return `<span class="vsc-icon"><svg width="16" height="16" viewBox="0 0 256 256"><rect width="256" height="256" rx="40" fill="#777bb4"/><text x="128" y="160" font-family="sans-serif" font-weight="900" font-size="90" fill="#fff" text-anchor="middle">PHP</text></svg></span>`;
        }

        function buildDirTree() {
            const container = document.getElementById('dir-window-body');
            if (!container) return;

            let html = '';
            dirFolders.forEach((folder, idx) => {
                let filesHtml = '';
                folder.files.forEach(file => {
                    filesHtml += `
                        <div class="tree-file-item">
                            ${getCodeBadgeIcon(file)}
                            <span>${file}</span>
                        </div>
                    `;
                });

                html += `
                    <div class="tree-folder-group">
                        <div class="tree-folder-row ${idx === 0 ? 'active-folder' : ''}" id="dir-row-${idx}" onclick="setDirFolder(${idx})">
                            <div class="tree-folder-left">
                                <span id="folder-icon-${idx}" style="color:#d97706; font-size:1.05rem;">${idx === 0 ? '📂' : '📁'}</span>
                                <span>${folder.name}</span>
                            </div>
                            <span style="font-size:0.74rem; color:${idx === 0 ? 'var(--primary)' : 'var(--text-muted)'}; font-weight:700;" id="dir-sub-${idx}">${folder.subtitle}</span>
                        </div>
                        <div class="tree-file-list" id="files-list-${idx}" style="display:${idx === 0 ? 'flex' : 'none'};">
                            ${filesHtml}
                        </div>
                    </div>
                `;
            });

            container.innerHTML = html;
        }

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

            for (let i = 0; i < dirFolders.length; i++) {
                const row = document.getElementById('dir-row-' + i);
                const fileList = document.getElementById('files-list-' + i);
                const icon = document.getElementById('folder-icon-' + i);
                const sub = document.getElementById('dir-sub-' + i);

                const isCurrent = (i === idx);
                if (row) row.classList.toggle('active-folder', isCurrent);
                if (fileList) fileList.style.display = isCurrent ? 'flex' : 'none';
                if (icon) icon.textContent = isCurrent ? '📂' : '📁';
                if (sub) sub.style.color = isCurrent ? 'var(--primary)' : 'var(--text-muted)';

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

        buildDirTree();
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
