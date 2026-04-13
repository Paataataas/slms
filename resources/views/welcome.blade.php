<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>NoPanic - Student Learning Management System</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800&display=swap" rel="stylesheet" />
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --bg-primary: #0f0f23;
            --bg-secondary: #1a1a3e;
            --bg-glass: rgba(255, 255, 255, 0.05);
            --bg-glass-hover: rgba(255, 255, 255, 0.1);
            --border-glass: rgba(255, 255, 255, 0.1);
            --text-primary: #ffffff;
            --text-secondary: rgba(255, 255, 255, 0.7);
            --text-muted: rgba(255, 255, 255, 0.4);
            --accent: #6366f1;
            --accent-glow: rgba(99, 102, 241, 0.3);
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --info: #3b82f6;
            --gradient-1: linear-gradient(135deg, #6366f1, #8b5cf6);
            --gradient-2: linear-gradient(135deg, #ec4899, #8b5cf6);
            --gradient-3: linear-gradient(135deg, #10b981, #3b82f6);
            --shadow-glass: 0 8px 32px rgba(0, 0, 0, 0.3);
            --shadow-glow: 0 0 40px rgba(99, 102, 241, 0.15);
        }
        [data-theme="light"] {
            --bg-primary: #f0f2ff;
            --bg-secondary: #e8eaff;
            --bg-glass: rgba(255, 255, 255, 0.7);
            --bg-glass-hover: rgba(255, 255, 255, 0.9);
            --border-glass: rgba(99, 102, 241, 0.15);
            --text-primary: #1e1b4b;
            --text-secondary: rgba(30, 27, 75, 0.7);
            --text-muted: rgba(30, 27, 75, 0.4);
            --shadow-glass: 0 8px 32px rgba(99, 102, 241, 0.1);
            --shadow-glow: 0 0 40px rgba(99, 102, 241, 0.08);
        }
        body { font-family: 'Inter', sans-serif; background: var(--bg-primary); color: var(--text-primary); min-height: 100vh; overflow-x: hidden; transition: background 0.3s ease, color 0.3s ease; }
        .bg-animation { position: fixed; top: 0; left: 0; right: 0; bottom: 0; z-index: 0; overflow: hidden; }
        .bg-orb { position: absolute; border-radius: 50%; filter: blur(80px); opacity: 0.4; animation: float 20s ease-in-out infinite; }
        .bg-orb:nth-child(1) { width: 400px; height: 400px; background: #6366f1; top: -100px; left: -100px; animation-delay: 0s; }
        .bg-orb:nth-child(2) { width: 350px; height: 350px; background: #ec4899; top: 50%; right: -100px; animation-delay: -5s; }
        .bg-orb:nth-child(3) { width: 300px; height: 300px; background: #10b981; bottom: -100px; left: 30%; animation-delay: -10s; }
        @keyframes float { 0%, 100% { transform: translate(0, 0) scale(1); } 33% { transform: translate(30px, -30px) scale(1.05); } 66% { transform: translate(-20px, 20px) scale(0.95); } }
        [data-theme="light"] .bg-orb { opacity: 0.15; }
        .glass { background: var(--bg-glass); backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px); border: 1px solid var(--border-glass); border-radius: 16px; box-shadow: var(--shadow-glass); transition: all 0.3s ease; }
        .glass:hover { background: var(--bg-glass-hover); box-shadow: var(--shadow-glow); }
        #login-screen { position: relative; z-index: 10; display: flex; align-items: center; justify-content: center; min-height: 100vh; padding: 20px; }
        .login-container { width: 100%; max-width: 440px; padding: 48px 40px; text-align: center; }
        .login-logo { font-size: 48px; font-weight: 800; background: var(--gradient-1); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; margin-bottom: 8px; letter-spacing: -1px; }
        .login-subtitle { color: var(--text-secondary); font-size: 14px; margin-bottom: 36px; }
        .login-tabs { display: flex; gap: 4px; background: rgba(255,255,255,0.05); border-radius: 12px; padding: 4px; margin-bottom: 28px; }
        [data-theme="light"] .login-tabs { background: rgba(99,102,241,0.08); }
        .login-tab { flex: 1; padding: 10px; border: none; background: transparent; color: var(--text-secondary); font-size: 14px; font-weight: 500; border-radius: 10px; cursor: pointer; transition: all 0.3s ease; font-family: inherit; }
        .login-tab.active { background: var(--accent); color: #fff; box-shadow: 0 4px 12px var(--accent-glow); }
        .form-group { margin-bottom: 16px; text-align: left; }
        .form-group label { display: block; font-size: 13px; font-weight: 500; color: var(--text-secondary); margin-bottom: 6px; }
        .form-input { width: 100%; padding: 12px 16px; background: var(--bg-glass); border: 1px solid var(--border-glass); border-radius: 12px; color: var(--text-primary); font-size: 14px; font-family: inherit; transition: all 0.3s ease; outline: none; }
        .form-input:focus { border-color: var(--accent); box-shadow: 0 0 0 3px var(--accent-glow); }
        .form-input::placeholder { color: var(--text-muted); }
        .btn { width: 100%; padding: 12px 24px; border: none; border-radius: 12px; font-size: 14px; font-weight: 600; cursor: pointer; transition: all 0.3s ease; font-family: inherit; }
        .btn-primary { background: var(--gradient-1); color: #fff; box-shadow: 0 4px 16px var(--accent-glow); }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 24px var(--accent-glow); }
        .btn-sm { width: auto; padding: 8px 16px; font-size: 13px; }
        .btn-outline { background: transparent; border: 1px solid var(--border-glass); color: var(--text-primary); }
        .btn-outline:hover { background: var(--bg-glass-hover); }
        .error-msg { color: var(--danger); font-size: 13px; margin-top: 8px; display: none; }
        .error-msg.show { display: block; }
        #app-screen { display: none; position: relative; z-index: 10; min-height: 100vh; }
        .sidebar { position: fixed; top: 0; left: 0; width: 72px; height: 100vh; padding: 20px 0; display: flex; flex-direction: column; align-items: center; gap: 8px; z-index: 100; background: var(--bg-glass); backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px); border-right: 1px solid var(--border-glass); transition: all 0.3s ease; }
        .sidebar-logo { font-size: 20px; font-weight: 800; background: var(--gradient-1); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; margin-bottom: 20px; letter-spacing: -1px; }
        .nav-btn { width: 48px; height: 48px; border: none; background: transparent; color: var(--text-muted); border-radius: 14px; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.3s ease; font-size: 20px; position: relative; }
        .nav-btn:hover { background: var(--bg-glass-hover); color: var(--text-primary); }
        .nav-btn.active { background: var(--accent); color: #fff; box-shadow: 0 4px 12px var(--accent-glow); }
        .nav-btn .tooltip { position: absolute; left: 60px; background: var(--bg-secondary); color: var(--text-primary); padding: 6px 12px; border-radius: 8px; font-size: 12px; font-weight: 500; white-space: nowrap; opacity: 0; pointer-events: none; transition: opacity 0.2s; border: 1px solid var(--border-glass); }
        .nav-btn:hover .tooltip { opacity: 1; }
        .sidebar-bottom { margin-top: auto; display: flex; flex-direction: column; gap: 8px; align-items: center; }
        .main-content { margin-left: 72px; padding: 32px 40px; min-height: 100vh; }
        .page-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 32px; }
        .page-title { font-size: 28px; font-weight: 700; letter-spacing: -0.5px; }
        .page-title span { background: var(--gradient-1); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
        .subsystem { display: none; animation: fadeIn 0.3s ease; }
        .subsystem.active { display: block; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; margin-bottom: 32px; }
        .stat-card { padding: 24px; }
        .stat-icon { width: 44px; height: 44px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 20px; margin-bottom: 16px; }
        .stat-value { font-size: 32px; font-weight: 700; letter-spacing: -1px; }
        .stat-label { font-size: 13px; color: var(--text-secondary); margin-top: 4px; }
        .cards-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 20px; }
        .card { padding: 24px; }
        .card-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px; }
        .card-title { font-size: 16px; font-weight: 600; }
        .timer-display { text-align: center; padding: 40px 0; }
        .timer-circle { width: 280px; height: 280px; border-radius: 50%; border: 4px solid var(--border-glass); display: flex; flex-direction: column; align-items: center; justify-content: center; margin: 0 auto 32px; position: relative; background: var(--bg-glass); }
        .timer-circle svg { position: absolute; top: -4px; left: -4px; width: calc(100% + 8px); height: calc(100% + 8px); transform: rotate(-90deg); }
        .timer-circle svg circle { fill: none; stroke-width: 4; stroke-linecap: round; }
        .timer-circle svg .progress-ring { stroke: var(--accent); transition: stroke-dashoffset 1s linear; }
        .timer-time { font-size: 64px; font-weight: 700; letter-spacing: -2px; }
        .timer-label-text { font-size: 14px; color: var(--text-secondary); margin-top: 4px; text-transform: uppercase; letter-spacing: 2px; }
        .timer-controls { display: flex; gap: 12px; justify-content: center; flex-wrap: wrap; }
        .timer-btn { padding: 14px 32px; border: none; border-radius: 14px; font-size: 15px; font-weight: 600; cursor: pointer; transition: all 0.3s ease; font-family: inherit; }
        .timer-btn-start { background: var(--gradient-1); color: #fff; box-shadow: 0 4px 16px var(--accent-glow); }
        .timer-btn-start:hover { transform: translateY(-2px); }
        .timer-btn-pause { background: linear-gradient(135deg, #f59e0b, #d97706); color: #fff; }
        .timer-btn-reset { background: var(--bg-glass); color: var(--text-primary); border: 1px solid var(--border-glass); }
        .timer-settings { display: flex; gap: 20px; justify-content: center; margin-top: 24px; flex-wrap: wrap; }
        .timer-setting { text-align: center; }
        .timer-setting label { display: block; font-size: 12px; color: var(--text-muted); margin-bottom: 6px; text-transform: uppercase; letter-spacing: 1px; }
        .timer-setting input { width: 80px; padding: 8px 12px; text-align: center; background: var(--bg-glass); border: 1px solid var(--border-glass); border-radius: 10px; color: var(--text-primary); font-size: 16px; font-weight: 600; font-family: inherit; outline: none; }
        .timer-setting input:focus { border-color: var(--accent); }
        .history-item { display: flex; align-items: center; justify-content: space-between; padding: 12px 16px; border-radius: 12px; margin-bottom: 8px; background: var(--bg-glass); border: 1px solid var(--border-glass); }
        .history-item .label { font-weight: 500; }
        .history-item .meta { font-size: 12px; color: var(--text-muted); }
        .attendance-table { width: 100%; border-collapse: separate; border-spacing: 0 8px; }
        .attendance-table th { text-align: left; padding: 12px 16px; font-size: 12px; font-weight: 600; color: var(--text-muted); text-transform: uppercase; letter-spacing: 1px; }
        .attendance-table td { padding: 14px 16px; background: var(--bg-glass); font-size: 14px; }
        .attendance-table tr td:first-child { border-radius: 12px 0 0 12px; }
        .attendance-table tr td:last-child { border-radius: 0 12px 12px 0; }
        .status-badge { display: inline-flex; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; text-transform: capitalize; }
        .status-present { background: rgba(16, 185, 129, 0.15); color: #10b981; }
        .status-absent { background: rgba(239, 68, 68, 0.15); color: #ef4444; }
        .status-late { background: rgba(245, 158, 11, 0.15); color: #f59e0b; }
        .status-excused { background: rgba(59, 130, 246, 0.15); color: #3b82f6; }
        .notes-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 16px; }
        .note-card { padding: 20px; border-radius: 16px; background: var(--bg-glass); border: 1px solid var(--border-glass); border-top: 4px solid var(--accent); transition: all 0.3s ease; position: relative; }
        .note-card:hover { transform: translateY(-4px); box-shadow: var(--shadow-glow); }
        .note-title { font-size: 16px; font-weight: 600; margin-bottom: 8px; }
        .note-content { font-size: 13px; color: var(--text-secondary); line-height: 1.6; max-height: 100px; overflow: hidden; }
        .note-footer { display: flex; align-items: center; justify-content: space-between; margin-top: 16px; font-size: 12px; color: var(--text-muted); }
        .note-actions { display: flex; gap: 8px; }
        .note-action-btn { width: 28px; height: 28px; border: none; background: var(--bg-glass); color: var(--text-muted); border-radius: 8px; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 14px; transition: all 0.2s; }
        .note-action-btn:hover { color: var(--text-primary); background: var(--bg-glass-hover); }
        .add-note-card { display: flex; flex-direction: column; align-items: center; justify-content: center; min-height: 180px; border: 2px dashed var(--border-glass); border-radius: 16px; cursor: pointer; transition: all 0.3s ease; color: var(--text-muted); }
        .add-note-card:hover { border-color: var(--accent); color: var(--accent); background: var(--bg-glass); }
        .add-note-card .plus { font-size: 32px; margin-bottom: 8px; }
        .task-item { display: flex; align-items: center; gap: 14px; padding: 16px 20px; border-radius: 14px; margin-bottom: 10px; background: var(--bg-glass); border: 1px solid var(--border-glass); transition: all 0.3s ease; }
        .task-item:hover { background: var(--bg-glass-hover); }
        .task-checkbox { width: 22px; height: 22px; border-radius: 6px; border: 2px solid var(--border-glass); cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.2s; flex-shrink: 0; background: transparent; color: transparent; font-size: 12px; }
        .task-checkbox.checked { background: var(--accent); border-color: var(--accent); color: #fff; }
        .task-info { flex: 1; }
        .task-title { font-size: 14px; font-weight: 500; }
        .task-title.completed { text-decoration: line-through; color: var(--text-muted); }
        .task-meta { display: flex; gap: 12px; margin-top: 4px; font-size: 12px; color: var(--text-muted); }
        .priority-dot { width: 8px; height: 8px; border-radius: 50%; display: inline-block; margin-right: 4px; }
        .priority-high { background: #ef4444; }
        .priority-medium { background: #f59e0b; }
        .priority-low { background: #10b981; }
        .task-delete { width: 32px; height: 32px; border: none; background: transparent; color: var(--text-muted); border-radius: 8px; cursor: pointer; font-size: 14px; transition: all 0.2s; }
        .task-delete:hover { background: rgba(239, 68, 68, 0.15); color: #ef4444; }
        .modal-overlay { position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0, 0, 0, 0.5); backdrop-filter: blur(8px); display: none; align-items: center; justify-content: center; z-index: 1000; }
        .modal-overlay.show { display: flex; }
        .modal { width: 90%; max-width: 500px; padding: 32px; }
        .modal-title { font-size: 20px; font-weight: 700; margin-bottom: 24px; }
        .modal-actions { display: flex; gap: 12px; justify-content: flex-end; margin-top: 24px; }
        .form-select { width: 100%; padding: 12px 16px; background: var(--bg-glass); border: 1px solid var(--border-glass); border-radius: 12px; color: var(--text-primary); font-size: 14px; font-family: inherit; outline: none; cursor: pointer; appearance: none; }
        .form-select:focus { border-color: var(--accent); }
        .form-select option { background: var(--bg-secondary); color: var(--text-primary); }
        .form-textarea { width: 100%; padding: 12px 16px; background: var(--bg-glass); border: 1px solid var(--border-glass); border-radius: 12px; color: var(--text-primary); font-size: 14px; font-family: inherit; outline: none; resize: vertical; min-height: 80px; }
        .form-textarea:focus { border-color: var(--accent); }
        .theme-toggle { width: 48px; height: 48px; border: none; background: transparent; color: var(--text-muted); border-radius: 14px; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 20px; transition: all 0.3s ease; }
        .theme-toggle:hover { background: var(--bg-glass-hover); color: var(--text-primary); }
        .color-picker { display: flex; gap: 8px; margin-top: 8px; }
        .color-dot { width: 28px; height: 28px; border-radius: 50%; cursor: pointer; border: 3px solid transparent; transition: all 0.2s; }
        .color-dot:hover, .color-dot.active { border-color: var(--text-primary); transform: scale(1.1); }
        .user-avatar { width: 40px; height: 40px; border-radius: 12px; background: var(--gradient-2); display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 16px; color: #fff; cursor: pointer; }
        .greeting { margin-bottom: 8px; font-size: 14px; color: var(--text-muted); }
        @media (max-width: 768px) {
            .sidebar { width: 100%; height: 64px; flex-direction: row; bottom: 0; top: auto; padding: 0 16px; border-right: none; border-top: 1px solid var(--border-glass); }
            .sidebar-logo, .sidebar-bottom { display: none; }
            .main-content { margin-left: 0; margin-bottom: 72px; padding: 20px 16px; }
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
        }
        .empty-state { text-align: center; padding: 48px 20px; color: var(--text-muted); }
        .empty-state .icon { font-size: 48px; margin-bottom: 16px; opacity: 0.5; }
        .empty-state p { font-size: 14px; }
        .toast { position: fixed; bottom: 24px; right: 24px; padding: 14px 24px; border-radius: 14px; font-size: 14px; font-weight: 500; z-index: 9999; transform: translateY(100px); opacity: 0; transition: all 0.3s ease; }
        .toast.show { transform: translateY(0); opacity: 1; }
        .toast-success { background: rgba(16, 185, 129, 0.9); color: #fff; backdrop-filter: blur(10px); }
        .toast-error { background: rgba(239, 68, 68, 0.9); color: #fff; backdrop-filter: blur(10px); }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: var(--border-glass); border-radius: 3px; }
    </style>
</head>
<body>
    <div class="bg-animation"><div class="bg-orb"></div><div class="bg-orb"></div><div class="bg-orb"></div></div>
    <div id="toast" class="toast"></div>

    <!-- LOGIN SCREEN -->
    <div id="login-screen">
        <div class="login-container glass">
            <div style="margin-bottom:12px"><img src="/logo.svg" alt="NoPanic" style="width:64px;height:64px;margin:0 auto;display:block;border-radius:14px;box-shadow:0 4px 24px rgba(99,102,241,0.3)"></div>
            <div class="login-logo">NoPanic</div>
            <p class="login-subtitle">Student Learning Management System</p>
            <div class="login-tabs">
                <button class="login-tab active" onclick="switchAuthTab('login')">Sign In</button>
                <button class="login-tab" onclick="switchAuthTab('register')">Sign Up</button>
            </div>
            <form id="login-form" onsubmit="handleLogin(event)">
                <div class="form-group"><label>Email</label><input type="email" class="form-input" id="login-email" placeholder="student@school.edu" required></div>
                <div class="form-group"><label>Password</label><input type="password" class="form-input" id="login-password" placeholder="Enter your password" required></div>
                <div id="login-error" class="error-msg"></div>
                <button type="submit" class="btn btn-primary" id="login-btn" style="margin-top:12px">Sign In</button>
            </form>
            <form id="register-form" onsubmit="handleRegister(event)" style="display:none">
                <div class="form-group"><label>Full Name</label><input type="text" class="form-input" id="reg-name" placeholder="Juan Dela Cruz" required></div>
                <div class="form-group"><label>Email</label><input type="email" class="form-input" id="reg-email" placeholder="student@school.edu" required></div>
                <div class="form-group"><label>Password</label><input type="password" class="form-input" id="reg-password" placeholder="Minimum 6 characters" required minlength="6"></div>
                <div class="form-group"><label>Confirm Password</label><input type="password" class="form-input" id="reg-password-confirm" placeholder="Confirm your password" required></div>
                <div id="register-error" class="error-msg"></div>
                <button type="submit" class="btn btn-primary" id="register-btn" style="margin-top:12px">Create Account</button>
            </form>
        </div>
    </div>

    <!-- MAIN APP -->
    <div id="app-screen">
        <nav class="sidebar">
            <div class="sidebar-logo" style="margin-bottom:8px"><img src="/logo.svg" alt="NP" style="width:40px;height:40px;border-radius:10px"></div>
            <button class="nav-btn active" data-section="dashboard" onclick="switchSection('dashboard')">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
                <span class="tooltip">Dashboard</span>
            </button>
            <button class="nav-btn" data-section="pomodoro" onclick="switchSection('pomodoro')">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                <span class="tooltip">Pomodoro</span>
            </button>
            <button class="nav-btn" data-section="attendance" onclick="switchSection('attendance')">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><polyline points="16 11 18 13 22 9"/></svg>
                <span class="tooltip">Attendance</span>
            </button>
            <button class="nav-btn" data-section="notes" onclick="switchSection('notes')">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                <span class="tooltip">Notes</span>
            </button>
            <button class="nav-btn" data-section="tasks" onclick="switchSection('tasks')">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                <span class="tooltip">Tasks</span>
            </button>
            <div class="sidebar-bottom">
                <button class="theme-toggle" onclick="toggleTheme()" title="Toggle theme">
                    <span id="theme-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg></span>
                </button>
                <button class="nav-btn" onclick="handleLogout()" title="Logout">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                    <span class="tooltip">Logout</span>
                </button>
            </div>
        </nav>

        <div class="main-content">
            <!-- DASHBOARD -->
            <div id="section-dashboard" class="subsystem active">
                <div class="page-header">
                    <div>
                        <p class="greeting" id="greeting-text">Good morning,</p>
                        <h1 class="page-title">Welcome back, <span id="user-name-display">Student</span></h1>
                    </div>
                    <div class="user-avatar" id="user-avatar">S</div>
                </div>
                <div class="stats-grid" id="dashboard-stats">
                    <div class="stat-card glass">
                        <div class="stat-icon" style="background:rgba(99,102,241,0.15);color:#6366f1"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><polyline points="16 11 18 13 22 9"/></svg></div>
                        <div class="stat-value" id="dash-attendance-rate">0%</div>
                        <div class="stat-label">Attendance Rate</div>
                    </div>
                    <div class="stat-card glass">
                        <div class="stat-icon" style="background:rgba(236,72,153,0.15);color:#ec4899"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></div>
                        <div class="stat-value" id="dash-focus-hours">0h</div>
                        <div class="stat-label">Focus Time</div>
                    </div>
                    <div class="stat-card glass">
                        <div class="stat-icon" style="background:rgba(16,185,129,0.15);color:#10b981"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg></div>
                        <div class="stat-value" id="dash-tasks-done">0</div>
                        <div class="stat-label">Tasks Completed</div>
                    </div>
                    <div class="stat-card glass">
                        <div class="stat-icon" style="background:rgba(59,130,246,0.15);color:#3b82f6"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/></svg></div>
                        <div class="stat-value" id="dash-notes-count">0</div>
                        <div class="stat-label">Study Notes</div>
                    </div>
                </div>
                <div class="cards-grid">
                    <div class="card glass"><div class="card-header"><h3 class="card-title">Upcoming Tasks</h3></div><div id="dash-upcoming-tasks"><div class="empty-state"><p>No upcoming tasks</p></div></div></div>
                    <div class="card glass"><div class="card-header"><h3 class="card-title">Recent Attendance</h3></div><div id="dash-recent-attendance"><div class="empty-state"><p>No attendance records yet</p></div></div></div>
                </div>
            </div>

            <!-- POMODORO -->
            <div id="section-pomodoro" class="subsystem">
                <div class="page-header"><h1 class="page-title"><span>Pomodoro</span> Timer</h1></div>
                <div class="cards-grid">
                    <div class="card glass" style="grid-column:1/-1">
                        <div class="timer-display">
                            <div class="timer-circle">
                                <svg viewBox="0 0 288 288"><circle cx="144" cy="144" r="140" stroke="rgba(255,255,255,0.05)" stroke-width="4"/><circle class="progress-ring" cx="144" cy="144" r="140" id="timer-progress" stroke-dasharray="879.6" stroke-dashoffset="0"/></svg>
                                <div class="timer-time" id="timer-display">25:00</div>
                                <div class="timer-label-text" id="timer-phase">Focus Time</div>
                            </div>
                            <div class="timer-controls">
                                <button class="timer-btn timer-btn-start" id="timer-start-btn" onclick="toggleTimer()">Start</button>
                                <button class="timer-btn timer-btn-reset" onclick="resetTimer()">Reset</button>
                            </div>
                            <div class="timer-settings">
                                <div class="timer-setting"><label>Focus (min)</label><input type="number" id="focus-duration" value="25" min="1" max="120" onchange="updateTimerSettings()"></div>
                                <div class="timer-setting"><label>Break (min)</label><input type="number" id="break-duration" value="5" min="1" max="30" onchange="updateTimerSettings()"></div>
                                <div class="timer-setting"><label>Label</label><input type="text" id="pomodoro-label" placeholder="Studying..." style="width:160px"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div style="margin-top:24px"><h3 class="card-title" style="margin-bottom:16px">Session History</h3><div id="pomodoro-history-list"><div class="empty-state"><div class="icon">&#128337;</div><p>No sessions yet. Start your first Pomodoro!</p></div></div></div>
            </div>

            <!-- ATTENDANCE -->
            <div id="section-attendance" class="subsystem">
                <div class="page-header"><h1 class="page-title"><span>Attendance</span> Tracker</h1><button class="btn btn-primary btn-sm" onclick="openModal('attendance-modal')">+ Record</button></div>
                <div class="stats-grid">
                    <div class="stat-card glass"><div class="stat-value" id="att-total" style="color:var(--accent)">0</div><div class="stat-label">Total Records</div></div>
                    <div class="stat-card glass"><div class="stat-value" id="att-present" style="color:#10b981">0</div><div class="stat-label">Present</div></div>
                    <div class="stat-card glass"><div class="stat-value" id="att-absent" style="color:#ef4444">0</div><div class="stat-label">Absent</div></div>
                    <div class="stat-card glass"><div class="stat-value" id="att-rate" style="color:#3b82f6">0%</div><div class="stat-label">Attendance Rate</div></div>
                </div>
                <div class="card glass"><div id="attendance-list"><div class="empty-state"><div class="icon">&#128203;</div><p>No attendance records yet. Click "+ Record" to add one.</p></div></div></div>
            </div>

            <!-- NOTES -->
            <div id="section-notes" class="subsystem">
                <div class="page-header"><h1 class="page-title"><span>Study</span> Notes</h1><button class="btn btn-primary btn-sm" onclick="openModal('note-modal')">+ New Note</button></div>
                <div class="notes-grid" id="notes-list"><div class="add-note-card" onclick="openModal('note-modal')"><div class="plus">+</div><div>Add a new note</div></div></div>
            </div>

            <!-- TASKS -->
            <div id="section-tasks" class="subsystem">
                <div class="page-header"><h1 class="page-title"><span>Task</span> Planner</h1><button class="btn btn-primary btn-sm" onclick="openModal('task-modal')">+ New Task</button></div>
                <div class="stats-grid">
                    <div class="stat-card glass"><div class="stat-value" id="tasks-pending" style="color:var(--warning)">0</div><div class="stat-label">Pending</div></div>
                    <div class="stat-card glass"><div class="stat-value" id="tasks-completed" style="color:var(--success)">0</div><div class="stat-label">Completed</div></div>
                </div>
                <div id="tasks-list"><div class="empty-state"><div class="icon">&#9989;</div><p>No tasks yet. Click "+ New Task" to get started.</p></div></div>
            </div>
        </div>
    </div>

    <!-- MODALS -->
    <div class="modal-overlay" id="attendance-modal"><div class="modal glass"><h2 class="modal-title">Record Attendance</h2><form onsubmit="submitAttendance(event)">
        <div class="form-group"><label>Subject</label><input type="text" class="form-input" id="att-subject" placeholder="e.g. Mathematics" required></div>
        <div class="form-group"><label>Date</label><input type="date" class="form-input" id="att-date" required></div>
        <div class="form-group"><label>Status</label><select class="form-select" id="att-status" required><option value="present">Present</option><option value="absent">Absent</option><option value="late">Late</option><option value="excused">Excused</option></select></div>
        <div class="form-group"><label>Remarks (optional)</label><input type="text" class="form-input" id="att-remarks" placeholder="Any notes..."></div>
        <div class="modal-actions"><button type="button" class="btn btn-outline btn-sm" onclick="closeModal('attendance-modal')">Cancel</button><button type="submit" class="btn btn-primary btn-sm">Save Record</button></div>
    </form></div></div>

    <div class="modal-overlay" id="note-modal"><div class="modal glass"><h2 class="modal-title" id="note-modal-title">New Note</h2><form onsubmit="submitNote(event)">
        <input type="hidden" id="note-edit-id">
        <div class="form-group"><label>Title</label><input type="text" class="form-input" id="note-title" placeholder="Note title" required></div>
        <div class="form-group"><label>Subject (optional)</label><input type="text" class="form-input" id="note-subject" placeholder="e.g. Physics"></div>
        <div class="form-group"><label>Content</label><textarea class="form-textarea" id="note-content" placeholder="Write your notes here..." rows="5"></textarea></div>
        <div class="form-group"><label>Color</label><div class="color-picker" id="color-picker"><div class="color-dot active" style="background:#6366f1" data-color="#6366f1"></div><div class="color-dot" style="background:#ec4899" data-color="#ec4899"></div><div class="color-dot" style="background:#10b981" data-color="#10b981"></div><div class="color-dot" style="background:#f59e0b" data-color="#f59e0b"></div><div class="color-dot" style="background:#3b82f6" data-color="#3b82f6"></div><div class="color-dot" style="background:#ef4444" data-color="#ef4444"></div></div></div>
        <div class="modal-actions"><button type="button" class="btn btn-outline btn-sm" onclick="closeModal('note-modal')">Cancel</button><button type="submit" class="btn btn-primary btn-sm">Save Note</button></div>
    </form></div></div>

    <div class="modal-overlay" id="task-modal"><div class="modal glass"><h2 class="modal-title">New Task</h2><form onsubmit="submitTask(event)">
        <div class="form-group"><label>Task Title</label><input type="text" class="form-input" id="task-title" placeholder="What needs to be done?" required></div>
        <div class="form-group"><label>Description (optional)</label><textarea class="form-textarea" id="task-description" placeholder="Add more details..." rows="3"></textarea></div>
        <div class="form-group"><label>Due Date (optional)</label><input type="date" class="form-input" id="task-due-date"></div>
        <div class="form-group"><label>Priority</label><select class="form-select" id="task-priority"><option value="low">Low</option><option value="medium" selected>Medium</option><option value="high">High</option></select></div>
        <div class="modal-actions"><button type="button" class="btn btn-outline btn-sm" onclick="closeModal('task-modal')">Cancel</button><button type="submit" class="btn btn-primary btn-sm">Add Task</button></div>
    </form></div></div>

    <script>
    let CSRF = document.querySelector('meta[name="csrf-token"]').content;
    let currentUser = null, timerInterval = null, timerRunning = false, timerSeconds = 25 * 60, totalTimerSeconds = 25 * 60, isBreak = false, timerStartedAt = null, selectedNoteColor = '#6366f1';

    async function api(url, method = 'GET', data = null) {
        const o = { method, headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' } };
        if (data) o.body = JSON.stringify(data);
        const r = await fetch(url, o);
        if (!r.ok) { const e = await r.json().catch(() => ({})); throw e; }
        return r.json();
    }

    function showToast(m, t = 'success') { const el = document.getElementById('toast'); el.textContent = m; el.className = 'toast toast-' + t + ' show'; setTimeout(() => el.classList.remove('show'), 3000); }

    function toggleTheme() { const h = document.documentElement, c = h.getAttribute('data-theme'), n = c === 'light' ? 'dark' : 'light'; h.setAttribute('data-theme', n); localStorage.setItem('nopanic-theme', n); updateThemeIcon(n); }

    function updateThemeIcon(t) {
        const i = document.getElementById('theme-icon');
        i.innerHTML = t === 'light'
            ? '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>'
            : '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>';
    }

    (function() { var s = localStorage.getItem('nopanic-theme') || 'dark'; document.documentElement.setAttribute('data-theme', s); updateThemeIcon(s); })();

    function switchAuthTab(tab) { document.querySelectorAll('.login-tab').forEach(t => t.classList.remove('active')); event.target.classList.add('active'); document.getElementById('login-form').style.display = tab === 'login' ? 'block' : 'none'; document.getElementById('register-form').style.display = tab === 'register' ? 'block' : 'none'; }

    async function handleLogin(e) {
        e.preventDefault(); var btn = document.getElementById('login-btn'), err = document.getElementById('login-error');
        btn.textContent = 'Signing in...'; btn.disabled = true; err.classList.remove('show');
        try { var d = await api('/auth/login', 'POST', { email: document.getElementById('login-email').value, password: document.getElementById('login-password').value }); currentUser = d.user; enterApp(); }
        catch (er) { var m = (er.errors && er.errors.email && er.errors.email[0]) || er.message || 'Login failed.'; err.textContent = m; err.classList.add('show'); }
        finally { btn.textContent = 'Sign In'; btn.disabled = false; }
    }

    async function handleRegister(e) {
        e.preventDefault(); var btn = document.getElementById('register-btn'), err = document.getElementById('register-error');
        btn.textContent = 'Creating account...'; btn.disabled = true; err.classList.remove('show');
        try { var d = await api('/auth/register', 'POST', { name: document.getElementById('reg-name').value, email: document.getElementById('reg-email').value, password: document.getElementById('reg-password').value, password_confirmation: document.getElementById('reg-password-confirm').value }); currentUser = d.user; enterApp(); showToast('Account created successfully!'); }
        catch (er) { var m = er.errors ? Object.values(er.errors).flat()[0] : 'Registration failed.'; err.textContent = m; err.classList.add('show'); }
        finally { btn.textContent = 'Create Account'; btn.disabled = false; }
    }

    async function handleLogout() { try { await api('/auth/logout', 'POST'); } catch (e) {} currentUser = null; if (timerInterval) { clearInterval(timerInterval); timerRunning = false; } try { var r = await fetch('/', { credentials: 'same-origin' }); var html = await r.text(); var m = html.match(/meta name="csrf-token" content="([^"]+)"/); if (m) { CSRF = m[1]; document.querySelector('meta[name="csrf-token"]').content = CSRF; } } catch (e) {} document.getElementById('login-screen').style.display = 'flex'; document.getElementById('app-screen').style.display = 'none'; }

    async function checkAuth() { try { var d = await api('/auth/user'); if (d.authenticated) { currentUser = d.user; enterApp(); } } catch (e) {} }

    function enterApp() {
        document.getElementById('login-screen').style.display = 'none';
        document.getElementById('app-screen').style.display = 'block';
        document.getElementById('user-name-display').textContent = currentUser.name.split(' ')[0];
        document.getElementById('user-avatar').textContent = currentUser.name.charAt(0).toUpperCase();
        var h = new Date().getHours(), g = 'Good evening,';
        if (h < 12) g = 'Good morning,'; else if (h < 17) g = 'Good afternoon,';
        document.getElementById('greeting-text').textContent = g;
        document.getElementById('att-date').value = new Date().toISOString().split('T')[0];
        loadDashboard(); loadPomodoroHistory(); loadAttendance(); loadNotes(); loadTasks();
    }

    function switchSection(s) { document.querySelectorAll('.subsystem').forEach(el => el.classList.remove('active')); document.querySelectorAll('.nav-btn[data-section]').forEach(b => b.classList.remove('active')); document.getElementById('section-' + s).classList.add('active'); document.querySelector('.nav-btn[data-section="' + s + '"]').classList.add('active'); }

    function openModal(id) { document.getElementById(id).classList.add('show'); }
    function closeModal(id) { document.getElementById(id).classList.remove('show'); if (id === 'note-modal') { document.getElementById('note-edit-id').value = ''; document.getElementById('note-title').value = ''; document.getElementById('note-subject').value = ''; document.getElementById('note-content').value = ''; document.getElementById('note-modal-title').textContent = 'New Note'; selectedNoteColor = '#6366f1'; document.querySelectorAll('.color-dot').forEach(d => d.classList.remove('active')); document.querySelector('.color-dot[data-color="#6366f1"]').classList.add('active'); } }

    document.querySelectorAll('.modal-overlay').forEach(o => { o.addEventListener('click', e => { if (e.target === o) o.classList.remove('show'); }); });
    document.querySelectorAll('.color-dot').forEach(d => { d.addEventListener('click', () => { document.querySelectorAll('.color-dot').forEach(x => x.classList.remove('active')); d.classList.add('active'); selectedNoteColor = d.dataset.color; }); });

    async function loadDashboard() {
        try {
            var s = await api('/api/dashboard/stats');
            document.getElementById('dash-attendance-rate').textContent = s.attendance_rate + '%';
            document.getElementById('dash-focus-hours').textContent = s.total_focus_minutes >= 60 ? Math.round(s.total_focus_minutes / 60) + 'h' : s.total_focus_minutes + 'm';
            document.getElementById('dash-tasks-done').textContent = s.completed_tasks;
            document.getElementById('dash-notes-count').textContent = s.total_notes;
            var te = document.getElementById('dash-upcoming-tasks');
            te.innerHTML = s.upcoming_tasks.length > 0 ? s.upcoming_tasks.map(t => '<div class="task-item" style="margin-bottom:8px"><div class="task-info"><div class="task-title">' + esc(t.title) + '</div><div class="task-meta"><span><span class="priority-dot priority-' + t.priority + '"></span>' + t.priority + '</span>' + (t.due_date ? '<span>Due: ' + fmtD(t.due_date) + '</span>' : '') + '</div></div></div>').join('') : '<div class="empty-state"><p>No upcoming tasks</p></div>';
            var ae = document.getElementById('dash-recent-attendance');
            ae.innerHTML = s.recent_attendance.length > 0 ? s.recent_attendance.map(a => '<div class="history-item"><div><div class="label">' + esc(a.subject) + '</div><div class="meta">' + fmtD(a.date) + '</div></div><span class="status-badge status-' + a.status + '">' + a.status + '</span></div>').join('') : '<div class="empty-state"><p>No attendance records yet</p></div>';
        } catch (e) { console.error('Dashboard:', e); }
    }

    function updateTimerDisplay() { var m = Math.floor(timerSeconds / 60), s = timerSeconds % 60; document.getElementById('timer-display').textContent = String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0'); var c = 2 * Math.PI * 140, p = 1 - (timerSeconds / totalTimerSeconds), o = c * (1 - p); document.getElementById('timer-progress').style.strokeDashoffset = o; }
    function updateTimerSettings() { if (timerRunning) return; var f = parseInt(document.getElementById('focus-duration').value) || 25; timerSeconds = f * 60; totalTimerSeconds = f * 60; isBreak = false; document.getElementById('timer-phase').textContent = 'Focus Time'; updateTimerDisplay(); }
    function toggleTimer() { if (timerRunning) pauseTimer(); else startTimer(); }

    function startTimer() {
        if (!timerStartedAt) timerStartedAt = new Date().toISOString();
        timerRunning = true;
        document.getElementById('timer-start-btn').textContent = 'Pause';
        document.getElementById('timer-start-btn').className = 'timer-btn timer-btn-pause';
        timerInterval = setInterval(function () {
            timerSeconds--; updateTimerDisplay();
            if (timerSeconds <= 0) {
                clearInterval(timerInterval); timerRunning = false;
                if (!isBreak) {
                    savePomodoroSession(true); showToast('Focus session complete! Time for a break.');
                    isBreak = true; var bm = parseInt(document.getElementById('break-duration').value) || 5;
                    timerSeconds = bm * 60; totalTimerSeconds = bm * 60;
                    document.getElementById('timer-phase').textContent = 'Break Time'; timerStartedAt = null; updateTimerDisplay();
                    document.getElementById('timer-start-btn').textContent = 'Start Break'; document.getElementById('timer-start-btn').className = 'timer-btn timer-btn-start';
                } else {
                    showToast('Break over! Ready for another session?');
                    isBreak = false; var fm = parseInt(document.getElementById('focus-duration').value) || 25;
                    timerSeconds = fm * 60; totalTimerSeconds = fm * 60;
                    document.getElementById('timer-phase').textContent = 'Focus Time'; timerStartedAt = null; updateTimerDisplay();
                    document.getElementById('timer-start-btn').textContent = 'Start'; document.getElementById('timer-start-btn').className = 'timer-btn timer-btn-start';
                }
            }
        }, 1000);
    }

    function pauseTimer() { clearInterval(timerInterval); timerRunning = false; document.getElementById('timer-start-btn').textContent = 'Resume'; document.getElementById('timer-start-btn').className = 'timer-btn timer-btn-start'; }
    function resetTimer() { clearInterval(timerInterval); timerRunning = false; isBreak = false; timerStartedAt = null; var f = parseInt(document.getElementById('focus-duration').value) || 25; timerSeconds = f * 60; totalTimerSeconds = f * 60; document.getElementById('timer-phase').textContent = 'Focus Time'; document.getElementById('timer-start-btn').textContent = 'Start'; document.getElementById('timer-start-btn').className = 'timer-btn timer-btn-start'; updateTimerDisplay(); }

    async function savePomodoroSession(completed) { try { await api('/api/pomodoro', 'POST', { label: document.getElementById('pomodoro-label').value || 'Focus Session', duration_minutes: parseInt(document.getElementById('focus-duration').value) || 25, break_minutes: parseInt(document.getElementById('break-duration').value) || 5, completed: completed, started_at: timerStartedAt, ended_at: new Date().toISOString() }); loadPomodoroHistory(); loadDashboard(); } catch (e) { console.error('Pomodoro save:', e); } }

    async function loadPomodoroHistory() { try { var ss = await api('/api/pomodoro'); var el = document.getElementById('pomodoro-history-list'); el.innerHTML = ss.length > 0 ? ss.map(s => '<div class="history-item"><div><div class="label">' + esc(s.label || 'Focus Session') + '</div><div class="meta">' + s.duration_minutes + 'min &bull; ' + fmtDT(s.created_at) + '</div></div><span class="status-badge ' + (s.completed ? 'status-present' : 'status-absent') + '">' + (s.completed ? 'Completed' : 'Incomplete') + '</span></div>').join('') : '<div class="empty-state"><div class="icon">&#128337;</div><p>No sessions yet. Start your first Pomodoro!</p></div>'; } catch (e) { console.error('Pomodoro history:', e); } }

    async function loadAttendance() {
        try {
            var [records, stats] = await Promise.all([api('/api/attendances'), api('/api/attendances/stats')]);
            document.getElementById('att-total').textContent = stats.total; document.getElementById('att-present').textContent = stats.present;
            document.getElementById('att-absent').textContent = stats.absent; document.getElementById('att-rate').textContent = stats.rate + '%';
            var el = document.getElementById('attendance-list');
            el.innerHTML = records.length > 0 ? '<table class="attendance-table"><thead><tr><th>Subject</th><th>Date</th><th>Status</th><th>Remarks</th><th></th></tr></thead><tbody>' + records.map(r => '<tr><td>' + esc(r.subject) + '</td><td>' + fmtD(r.date) + '</td><td><span class="status-badge status-' + r.status + '">' + r.status + '</span></td><td style="color:var(--text-muted)">' + (r.remarks ? esc(r.remarks) : '-') + '</td><td><button class="task-delete" onclick="deleteAttendance(' + r.id + ')" title="Delete">&times;</button></td></tr>').join('') + '</tbody></table>' : '<div class="empty-state"><div class="icon">&#128203;</div><p>No attendance records yet. Click "+ Record" to add one.</p></div>';
        } catch (e) { console.error('Attendance:', e); }
    }

    async function submitAttendance(e) { e.preventDefault(); try { await api('/api/attendances', 'POST', { subject: document.getElementById('att-subject').value, date: document.getElementById('att-date').value, status: document.getElementById('att-status').value, remarks: document.getElementById('att-remarks').value }); closeModal('attendance-modal'); showToast('Attendance recorded!'); document.getElementById('att-subject').value = ''; document.getElementById('att-remarks').value = ''; loadAttendance(); loadDashboard(); } catch (e) { showToast('Failed to save attendance', 'error'); } }
    async function deleteAttendance(id) { if (!confirm('Delete this record?')) return; try { await api('/api/attendances/' + id, 'DELETE'); showToast('Record deleted'); loadAttendance(); loadDashboard(); } catch (e) { showToast('Failed to delete', 'error'); } }

    async function loadNotes() {
        try {
            var notes = await api('/api/notes'); var el = document.getElementById('notes-list'); var h = '';
            notes.forEach(n => { h += '<div class="note-card" style="border-top-color:' + escA(n.color) + '"><div class="note-title">' + esc(n.title) + '</div>' + (n.subject ? '<div style="font-size:12px;color:var(--accent);margin-bottom:8px">' + esc(n.subject) + '</div>' : '') + '<div class="note-content">' + esc(n.content || '') + '</div><div class="note-footer"><span>' + fmtDT(n.updated_at) + '</span><div class="note-actions"><button class="note-action-btn" onclick="editNote(' + n.id + ')" data-title="' + escA(n.title) + '" data-subject="' + escA(n.subject || '') + '" data-content="' + escA(n.content || '') + '" data-color="' + escA(n.color) + '" title="Edit">&#9998;</button><button class="note-action-btn" onclick="togglePin(' + n.id + ',' + (n.pinned ? 'false' : 'true') + ')" title="' + (n.pinned ? 'Unpin' : 'Pin') + '">' + (n.pinned ? '&#128204;' : '&#128205;') + '</button><button class="note-action-btn" onclick="deleteNote(' + n.id + ')" title="Delete">&times;</button></div></div></div>'; });
            h += "<div class=\"add-note-card\" onclick=\"openModal('note-modal')\"><div class=\"plus\">+</div><div>Add a new note</div></div>";
            el.innerHTML = h;
        } catch (e) { console.error('Notes:', e); }
    }

    function editNote(id) { var btn = event.currentTarget; document.getElementById('note-edit-id').value = id; document.getElementById('note-title').value = btn.dataset.title; document.getElementById('note-subject').value = btn.dataset.subject; document.getElementById('note-content').value = btn.dataset.content; document.getElementById('note-modal-title').textContent = 'Edit Note'; selectedNoteColor = btn.dataset.color; document.querySelectorAll('.color-dot').forEach(d => d.classList.toggle('active', d.dataset.color === btn.dataset.color)); openModal('note-modal'); }

    async function submitNote(e) { e.preventDefault(); var editId = document.getElementById('note-edit-id').value; var data = { title: document.getElementById('note-title').value, subject: document.getElementById('note-subject').value, content: document.getElementById('note-content').value, color: selectedNoteColor }; try { if (editId) { await api('/api/notes/' + editId, 'PUT', data); showToast('Note updated!'); } else { await api('/api/notes', 'POST', data); showToast('Note created!'); } closeModal('note-modal'); loadNotes(); loadDashboard(); } catch (e) { showToast('Failed to save note', 'error'); } }
    async function togglePin(id, pinned) { try { await api('/api/notes/' + id, 'PUT', { pinned: pinned }); loadNotes(); } catch (e) { showToast('Failed to update', 'error'); } }
    async function deleteNote(id) { if (!confirm('Delete this note?')) return; try { await api('/api/notes/' + id, 'DELETE'); showToast('Note deleted'); loadNotes(); loadDashboard(); } catch (e) { showToast('Failed to delete', 'error'); } }

    async function loadTasks() {
        try {
            var tasks = await api('/api/tasks'); var el = document.getElementById('tasks-list');
            var pend = tasks.filter(t => !t.completed), comp = tasks.filter(t => t.completed);
            document.getElementById('tasks-pending').textContent = pend.length; document.getElementById('tasks-completed').textContent = comp.length;
            el.innerHTML = tasks.length > 0 ? tasks.map(t => '<div class="task-item"><div class="task-checkbox ' + (t.completed ? 'checked' : '') + '" onclick="toggleTask(' + t.id + ',' + !t.completed + ')">' + (t.completed ? '&#10003;' : '') + '</div><div class="task-info"><div class="task-title ' + (t.completed ? 'completed' : '') + '">' + esc(t.title) + '</div><div class="task-meta"><span><span class="priority-dot priority-' + t.priority + '"></span>' + t.priority + '</span>' + (t.due_date ? '<span>Due: ' + fmtD(t.due_date) + '</span>' : '') + '</div></div><button class="task-delete" onclick="deleteTask(' + t.id + ')">&times;</button></div>').join('') : '<div class="empty-state"><div class="icon">&#9989;</div><p>No tasks yet. Click "+ New Task" to get started.</p></div>';
        } catch (e) { console.error('Tasks:', e); }
    }

    async function submitTask(e) { e.preventDefault(); try { await api('/api/tasks', 'POST', { title: document.getElementById('task-title').value, description: document.getElementById('task-description').value, due_date: document.getElementById('task-due-date').value || null, priority: document.getElementById('task-priority').value }); closeModal('task-modal'); showToast('Task added!'); document.getElementById('task-title').value = ''; document.getElementById('task-description').value = ''; document.getElementById('task-due-date').value = ''; loadTasks(); loadDashboard(); } catch (e) { showToast('Failed to add task', 'error'); } }
    async function toggleTask(id, completed) { try { await api('/api/tasks/' + id, 'PUT', { completed: completed }); loadTasks(); loadDashboard(); } catch (e) { showToast('Failed to update task', 'error'); } }
    async function deleteTask(id) { if (!confirm('Delete this task?')) return; try { await api('/api/tasks/' + id, 'DELETE'); showToast('Task deleted'); loadTasks(); loadDashboard(); } catch (e) { showToast('Failed to delete', 'error'); } }

    function esc(s) { var d = document.createElement('div'); d.textContent = s; return d.innerHTML; }
    function escA(s) { return String(s).replace(/&/g, '&amp;').replace(/"/g, '&quot;').replace(/'/g, '&#39;').replace(/</g, '&lt;').replace(/>/g, '&gt;'); }
    function fmtD(s) { return new Date(s).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' }); }
    function fmtDT(s) { var d = new Date(s); return d.toLocaleDateString('en-US', { month: 'short', day: 'numeric' }) + ' ' + d.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' }); }

    checkAuth();
    updateTimerDisplay();
    </script>
</body>
</html>
