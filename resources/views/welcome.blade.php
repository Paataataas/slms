<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SLMS - Student Learning Management System</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: Arial, Helvetica, sans-serif;
            background-color: #f5f5f5;
            color: #333;
            min-height: 100vh;
        }

        /* ---- Login Page ---- */
        #login-screen {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            background: #e8f0fe;
            padding: 20px;
        }
        .login-box {
            background: #fff;
            border: 1px solid #ccc;
            border-radius: 8px;
            padding: 35px 30px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            text-align: center;
        }
        .login-box h1 {
            font-size: 26px;
            color: #2c3e50;
            margin-bottom: 5px;
        }
        .login-box .subtitle {
            color: #777;
            font-size: 13px;
            margin-bottom: 25px;
        }
        .login-tabs {
            display: flex;
            margin-bottom: 20px;
            border-bottom: 2px solid #ddd;
        }
        .login-tab {
            flex: 1;
            padding: 10px;
            border: none;
            background: none;
            font-size: 14px;
            cursor: pointer;
            color: #888;
            font-family: inherit;
            border-bottom: 2px solid transparent;
            margin-bottom: -2px;
        }
        .login-tab.active {
            color: #3474d4;
            border-bottom-color: #3474d4;
            font-weight: bold;
        }
        .form-group { margin-bottom: 14px; text-align: left; }
        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            color: #555;
            margin-bottom: 5px;
        }
        .form-input {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
            font-family: inherit;
            outline: none;
        }
        .form-input:focus { border-color: #3474d4; }
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            font-size: 14px;
            cursor: pointer;
            font-family: inherit;
            font-weight: bold;
        }
        .btn-primary {
            background: #3474d4;
            color: #fff;
            width: 100%;
        }
        .btn-primary:hover { background: #2a5fb0; }
        .btn-sm { width: auto; padding: 8px 16px; font-size: 13px; }
        .btn-cancel {
            background: #eee;
            color: #555;
            border: 1px solid #ccc;
        }
        .btn-cancel:hover { background: #ddd; }
        .error-msg { color: #e74c3c; font-size: 13px; margin-top: 8px; display: none; }
        .error-msg.show { display: block; }

        /* ---- App Layout ---- */
        #app-screen { display: none; min-height: 100vh; }
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 200px;
            height: 100vh;
            background: #2c3e50;
            color: #fff;
            padding: 20px 0;
            overflow-y: auto;
        }
        .sidebar-title {
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            padding: 0 15px 20px;
            border-bottom: 1px solid #3d566e;
            margin-bottom: 10px;
        }
        .nav-item {
            display: block;
            width: 100%;
            border: none;
            background: none;
            color: #bbb;
            text-align: left;
            padding: 12px 20px;
            font-size: 14px;
            cursor: pointer;
            font-family: inherit;
        }
        .nav-item:hover { background: #34495e; color: #fff; }
        .nav-item.active { background: #3474d4; color: #fff; }
        .nav-icon { margin-right: 10px; }
        .sidebar-bottom {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            border-top: 1px solid #3d566e;
            padding: 10px 0;
        }
        .main-content {
            margin-left: 200px;
            padding: 25px 30px;
            min-height: 100vh;
        }

        /* ---- Dashboard (Blue) ---- */
        #section-dashboard .page-title { color: #2c6fbb; }
        #section-dashboard .stat-card {
            background: #fff;
            border: 1px solid #d4e3f5;
            border-left: 4px solid #3474d4;
            border-radius: 6px;
            padding: 18px;
        }
        #section-dashboard .btn-primary { background: #3474d4; }
        #section-dashboard .btn-primary:hover { background: #2a5fb0; }

        /* ---- Pomodoro (Red) ---- */
        #section-pomodoro .page-title { color: #c0392b; }
        #section-pomodoro .card {
            background: #fff;
            border: 1px solid #f0c8c4;
            border-top: 3px solid #e74c3c;
            border-radius: 6px;
            padding: 20px;
        }
        #section-pomodoro .btn-primary { background: #e74c3c; }
        #section-pomodoro .btn-primary:hover { background: #c0392b; }

        /* ---- Attendance (Green) ---- */
        #section-attendance .page-title { color: #1e8449; }
        #section-attendance .stat-card {
            background: #fff;
            border: 1px solid #c8e6d0;
            border-left: 4px solid #27ae60;
            border-radius: 6px;
            padding: 18px;
        }
        #section-attendance .card {
            background: #fff;
            border: 1px solid #c8e6d0;
            border-radius: 6px;
            padding: 20px;
        }
        #section-attendance .btn-primary { background: #27ae60; }
        #section-attendance .btn-primary:hover { background: #1e8449; }

        /* ---- Notes (Purple) ---- */
        #section-notes .page-title { color: #7d3c98; }
        #section-notes .btn-primary { background: #8e44ad; }
        #section-notes .btn-primary:hover { background: #7d3c98; }

        /* ---- Tasks (Orange) ---- */
        #section-tasks .page-title { color: #d68910; }
        #section-tasks .stat-card {
            background: #fff;
            border: 1px solid #f5deb3;
            border-left: 4px solid #f39c12;
            border-radius: 6px;
            padding: 18px;
        }
        #section-tasks .btn-primary { background: #e67e22; }
        #section-tasks .btn-primary:hover { background: #d68910; }

        /* ---- Common Elements ---- */
        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 25px;
        }
        .page-title { font-size: 22px; font-weight: bold; }
        .greeting { font-size: 13px; color: #888; margin-bottom: 3px; }
        .user-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #3474d4;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 16px;
        }
        .subsystem { display: none; }
        .subsystem.active { display: block; }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 15px;
            margin-bottom: 25px;
        }
        .stat-card {
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 6px;
            padding: 18px;
        }
        .stat-value { font-size: 28px; font-weight: bold; color: #333; }
        .stat-label { font-size: 12px; color: #888; margin-top: 3px; }
        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 15px;
        }
        .card {
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 6px;
            padding: 20px;
        }
        .card-title { font-size: 15px; font-weight: bold; margin-bottom: 15px; color: #444; }

        /* Timer */
        .timer-display { text-align: center; padding: 30px 0; }
        .timer-circle {
            width: 220px;
            height: 220px;
            border-radius: 50%;
            border: 5px solid #e74c3c;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
            background: #fff;
            position: relative;
        }
        .timer-circle svg { position: absolute; top: -5px; left: -5px; width: calc(100% + 10px); height: calc(100% + 10px); transform: rotate(-90deg); }
        .timer-circle svg circle { fill: none; stroke-width: 5; stroke-linecap: round; }
        .timer-circle svg .progress-ring { stroke: #e74c3c; transition: stroke-dashoffset 1s linear; }
        .timer-time { font-size: 48px; font-weight: bold; color: #333; }
        .timer-label-text { font-size: 13px; color: #888; margin-top: 3px; text-transform: uppercase; }
        .timer-controls { display: flex; gap: 10px; justify-content: center; margin-top: 15px; }
        .timer-btn {
            padding: 12px 28px;
            border: none;
            border-radius: 5px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            font-family: inherit;
        }
        .timer-btn-start { background: #e74c3c; color: #fff; }
        .timer-btn-start:hover { background: #c0392b; }
        .timer-btn-pause { background: #f39c12; color: #fff; }
        .timer-btn-reset { background: #eee; color: #555; border: 1px solid #ccc; }
        .timer-btn-reset:hover { background: #ddd; }
        .timer-settings { display: flex; gap: 15px; justify-content: center; margin-top: 20px; flex-wrap: wrap; }
        .timer-setting { text-align: center; }
        .timer-setting label { display: block; font-size: 12px; color: #888; margin-bottom: 5px; }
        .timer-setting input {
            width: 70px;
            padding: 7px;
            text-align: center;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
            font-family: inherit;
            outline: none;
        }
        .timer-setting input:focus { border-color: #e74c3c; }

        /* History / List Items */
        .history-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 14px;
            background: #fff;
            border: 1px solid #eee;
            border-radius: 5px;
            margin-bottom: 8px;
        }
        .history-item .label { font-weight: bold; font-size: 14px; }
        .history-item .meta { font-size: 12px; color: #999; }

        /* Attendance Table */
        .attendance-table { width: 100%; border-collapse: collapse; }
        .attendance-table th {
            text-align: left;
            padding: 10px 14px;
            font-size: 12px;
            font-weight: bold;
            color: #888;
            text-transform: uppercase;
            background: #f9f9f9;
            border-bottom: 2px solid #ddd;
        }
        .attendance-table td {
            padding: 12px 14px;
            font-size: 14px;
            border-bottom: 1px solid #eee;
        }
        .status-badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: bold;
            text-transform: capitalize;
        }
        .status-present { background: #d4edda; color: #27ae60; }
        .status-absent { background: #fde2e2; color: #e74c3c; }
        .status-late { background: #fff3cd; color: #d68910; }
        .status-excused { background: #d6eaf8; color: #2e86c1; }

        /* Notes */
        .notes-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 15px;
        }
        .note-card {
            background: #fff;
            border: 1px solid #ddd;
            border-top: 4px solid #8e44ad;
            border-radius: 6px;
            padding: 16px;
        }
        .note-card:hover { box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        .note-title { font-size: 15px; font-weight: bold; margin-bottom: 6px; }
        .note-content { font-size: 13px; color: #666; line-height: 1.5; max-height: 90px; overflow: hidden; }
        .note-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 12px;
            font-size: 11px;
            color: #aaa;
        }
        .note-actions { display: flex; gap: 6px; }
        .note-action-btn {
            width: 26px;
            height: 26px;
            border: 1px solid #ddd;
            background: #f9f9f9;
            color: #888;
            border-radius: 4px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
        }
        .note-action-btn:hover { background: #eee; color: #333; }
        .add-note-card {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 150px;
            border: 2px dashed #ccc;
            border-radius: 6px;
            cursor: pointer;
            color: #aaa;
        }
        .add-note-card:hover { border-color: #8e44ad; color: #8e44ad; }
        .add-note-card .plus { font-size: 28px; margin-bottom: 5px; }

        /* Tasks */
        .task-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            background: #fff;
            border: 1px solid #eee;
            border-radius: 5px;
            margin-bottom: 8px;
        }
        .task-checkbox {
            width: 20px;
            height: 20px;
            border: 2px solid #ccc;
            border-radius: 4px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #fff;
            color: transparent;
            font-size: 12px;
            flex-shrink: 0;
        }
        .task-checkbox.checked { background: #27ae60; border-color: #27ae60; color: #fff; }
        .task-info { flex: 1; }
        .task-title { font-size: 14px; }
        .task-title.completed { text-decoration: line-through; color: #aaa; }
        .task-meta { display: flex; gap: 10px; margin-top: 3px; font-size: 12px; color: #999; }
        .priority-dot { width: 8px; height: 8px; border-radius: 50%; display: inline-block; margin-right: 3px; }
        .priority-high { background: #e74c3c; }
        .priority-medium { background: #f39c12; }
        .priority-low { background: #27ae60; }
        .task-delete {
            width: 28px;
            height: 28px;
            border: none;
            background: none;
            color: #ccc;
            cursor: pointer;
            font-size: 16px;
        }
        .task-delete:hover { color: #e74c3c; }

        /* Modals */
        .modal-overlay {
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0,0,0,0.4);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 1000;
        }
        .modal-overlay.show { display: flex; }
        .modal {
            background: #fff;
            border: 1px solid #ccc;
            border-radius: 8px;
            width: 90%;
            max-width: 480px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.15);
        }
        .modal-title { font-size: 18px; font-weight: bold; margin-bottom: 20px; color: #333; }
        .modal-actions { display: flex; gap: 10px; justify-content: flex-end; margin-top: 20px; }
        .form-select {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
            font-family: inherit;
            outline: none;
        }
        .form-select:focus { border-color: #3474d4; }
        .form-textarea {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
            font-family: inherit;
            outline: none;
            resize: vertical;
            min-height: 70px;
        }
        .form-textarea:focus { border-color: #3474d4; }
        .color-picker { display: flex; gap: 8px; margin-top: 8px; }
        .color-dot {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            cursor: pointer;
            border: 3px solid transparent;
        }
        .color-dot:hover, .color-dot.active { border-color: #333; }

        /* Toast */
        .toast {
            position: fixed;
            bottom: 20px;
            right: 20px;
            padding: 12px 20px;
            border-radius: 5px;
            font-size: 14px;
            z-index: 9999;
            transform: translateY(80px);
            opacity: 0;
            transition: all 0.3s;
        }
        .toast.show { transform: translateY(0); opacity: 1; }
        .toast-success { background: #27ae60; color: #fff; }
        .toast-error { background: #e74c3c; color: #fff; }

        .empty-state { text-align: center; padding: 35px 15px; color: #aaa; }
        .empty-state .icon { font-size: 36px; margin-bottom: 10px; }
        .empty-state p { font-size: 13px; }

        /* Mobile */
        @media (max-width: 768px) {
            .sidebar { width: 100%; height: auto; position: relative; }
            .sidebar-bottom { position: relative; }
            .main-content { margin-left: 0; padding: 15px; }
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
        }
    </style>
</head>
<body>
    <div id="toast" class="toast"></div>

    <!-- LOGIN -->
    <div id="login-screen">
        <div class="login-box">
            <h1>SLMS</h1>
            <p class="subtitle">Student Learning Management System</p>
            <div class="login-tabs">
                <button class="login-tab active" onclick="switchAuthTab('login')">Sign In</button>
                <button class="login-tab" onclick="switchAuthTab('register')">Sign Up</button>
            </div>
            <form id="login-form" onsubmit="handleLogin(event)">
                <div class="form-group"><label>Email</label><input type="email" class="form-input" id="login-email" placeholder="student@school.edu" required></div>
                <div class="form-group"><label>Password</label><input type="password" class="form-input" id="login-password" placeholder="Enter your password" required></div>
                <div id="login-error" class="error-msg"></div>
                <button type="submit" class="btn btn-primary" id="login-btn" style="margin-top:10px">Sign In</button>
            </form>
            <form id="register-form" onsubmit="handleRegister(event)" style="display:none">
                <div class="form-group"><label>Full Name</label><input type="text" class="form-input" id="reg-name" placeholder="Juan Dela Cruz" required></div>
                <div class="form-group"><label>Email</label><input type="email" class="form-input" id="reg-email" placeholder="student@school.edu" required></div>
                <div class="form-group"><label>Password</label><input type="password" class="form-input" id="reg-password" placeholder="Minimum 6 characters" required minlength="6"></div>
                <div class="form-group"><label>Confirm Password</label><input type="password" class="form-input" id="reg-password-confirm" placeholder="Confirm your password" required></div>
                <div id="register-error" class="error-msg"></div>
                <button type="submit" class="btn btn-primary" id="register-btn" style="margin-top:10px">Create Account</button>
            </form>
        </div>
    </div>

    <!-- MAIN APP -->
    <div id="app-screen">
        <nav class="sidebar">
            <div class="sidebar-title">SLMS</div>
            <button class="nav-item active" data-section="dashboard" onclick="switchSection('dashboard')">
                <span class="nav-icon">&#9633;</span> Dashboard
            </button>
            <button class="nav-item" data-section="pomodoro" onclick="switchSection('pomodoro')">
                <span class="nav-icon">&#9200;</span> Pomodoro
            </button>
            <button class="nav-item" data-section="attendance" onclick="switchSection('attendance')">
                <span class="nav-icon">&#9745;</span> Attendance
            </button>
            <button class="nav-item" data-section="notes" onclick="switchSection('notes')">
                <span class="nav-icon">&#9997;</span> Notes
            </button>
            <button class="nav-item" data-section="tasks" onclick="switchSection('tasks')">
                <span class="nav-icon">&#10003;</span> Tasks
            </button>
            <div class="sidebar-bottom">
                <button class="nav-item" onclick="handleLogout()">
                    <span class="nav-icon">&#10140;</span> Logout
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
                    <div class="stat-card">
                        <div class="stat-value" id="dash-attendance-rate">0%</div>
                        <div class="stat-label">Attendance Rate</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value" id="dash-focus-hours">0h</div>
                        <div class="stat-label">Focus Time</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value" id="dash-tasks-done">0</div>
                        <div class="stat-label">Tasks Completed</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value" id="dash-notes-count">0</div>
                        <div class="stat-label">Study Notes</div>
                    </div>
                </div>
                <div class="cards-grid">
                    <div class="card"><h3 class="card-title">Upcoming Tasks</h3><div id="dash-upcoming-tasks"><div class="empty-state"><p>No upcoming tasks</p></div></div></div>
                    <div class="card"><h3 class="card-title">Recent Attendance</h3><div id="dash-recent-attendance"><div class="empty-state"><p>No attendance records yet</p></div></div></div>
                </div>
            </div>

            <!-- POMODORO -->
            <div id="section-pomodoro" class="subsystem">
                <div class="page-header"><h1 class="page-title">Pomodoro Timer</h1></div>
                <div class="card" style="max-width:600px;margin:0 auto;">
                    <div class="timer-display">
                        <div class="timer-circle">
                            <svg viewBox="0 0 230 230"><circle cx="115" cy="115" r="110" stroke="#eee" stroke-width="5"/><circle class="progress-ring" cx="115" cy="115" r="110" id="timer-progress" stroke-dasharray="691.2" stroke-dashoffset="0"/></svg>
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
                            <div class="timer-setting"><label>Label</label><input type="text" id="pomodoro-label" placeholder="Studying..." style="width:140px"></div>
                        </div>
                    </div>
                </div>
                <div style="margin-top:20px;max-width:600px;margin-left:auto;margin-right:auto;">
                    <h3 class="card-title">Session History</h3>
                    <div id="pomodoro-history-list"><div class="empty-state"><div class="icon">&#128337;</div><p>No sessions yet. Start your first Pomodoro!</p></div></div>
                </div>
            </div>

            <!-- ATTENDANCE -->
            <div id="section-attendance" class="subsystem">
                <div class="page-header"><h1 class="page-title">Attendance Tracker</h1><button class="btn btn-primary btn-sm" onclick="openModal('attendance-modal')">+ Record</button></div>
                <div class="stats-grid">
                    <div class="stat-card"><div class="stat-value" id="att-total" style="color:#2e86c1">0</div><div class="stat-label">Total Records</div></div>
                    <div class="stat-card"><div class="stat-value" id="att-present" style="color:#27ae60">0</div><div class="stat-label">Present</div></div>
                    <div class="stat-card"><div class="stat-value" id="att-absent" style="color:#e74c3c">0</div><div class="stat-label">Absent</div></div>
                    <div class="stat-card"><div class="stat-value" id="att-rate" style="color:#2e86c1">0%</div><div class="stat-label">Attendance Rate</div></div>
                </div>
                <div class="card"><div id="attendance-list"><div class="empty-state"><div class="icon">&#128203;</div><p>No attendance records yet. Click "+ Record" to add one.</p></div></div></div>
            </div>

            <!-- NOTES -->
            <div id="section-notes" class="subsystem">
                <div class="page-header"><h1 class="page-title">Study Notes</h1><button class="btn btn-primary btn-sm" onclick="openModal('note-modal')">+ New Note</button></div>
                <div class="notes-grid" id="notes-list"><div class="add-note-card" onclick="openModal('note-modal')"><div class="plus">+</div><div>Add a new note</div></div></div>
            </div>

            <!-- TASKS -->
            <div id="section-tasks" class="subsystem">
                <div class="page-header"><h1 class="page-title">Task Planner</h1><button class="btn btn-primary btn-sm" onclick="openModal('task-modal')">+ New Task</button></div>
                <div class="stats-grid">
                    <div class="stat-card"><div class="stat-value" id="tasks-pending" style="color:#f39c12">0</div><div class="stat-label">Pending</div></div>
                    <div class="stat-card"><div class="stat-value" id="tasks-completed" style="color:#27ae60">0</div><div class="stat-label">Completed</div></div>
                </div>
                <div id="tasks-list"><div class="empty-state"><div class="icon">&#9989;</div><p>No tasks yet. Click "+ New Task" to get started.</p></div></div>
            </div>
        </div>
    </div>

    <!-- MODALS -->
    <div class="modal-overlay" id="attendance-modal"><div class="modal"><h2 class="modal-title">Record Attendance</h2><form onsubmit="submitAttendance(event)">
        <div class="form-group"><label>Subject</label><input type="text" class="form-input" id="att-subject" placeholder="e.g. Mathematics" required></div>
        <div class="form-group"><label>Date</label><input type="date" class="form-input" id="att-date" required></div>
        <div class="form-group"><label>Status</label><select class="form-select" id="att-status" required><option value="present">Present</option><option value="absent">Absent</option><option value="late">Late</option><option value="excused">Excused</option></select></div>
        <div class="form-group"><label>Remarks (optional)</label><input type="text" class="form-input" id="att-remarks" placeholder="Any notes..."></div>
        <div class="modal-actions"><button type="button" class="btn btn-cancel btn-sm" onclick="closeModal('attendance-modal')">Cancel</button><button type="submit" class="btn btn-primary btn-sm">Save Record</button></div>
    </form></div></div>

    <div class="modal-overlay" id="note-modal"><div class="modal"><h2 class="modal-title" id="note-modal-title">New Note</h2><form onsubmit="submitNote(event)">
        <input type="hidden" id="note-edit-id">
        <div class="form-group"><label>Title</label><input type="text" class="form-input" id="note-title" placeholder="Note title" required></div>
        <div class="form-group"><label>Subject (optional)</label><input type="text" class="form-input" id="note-subject" placeholder="e.g. Physics"></div>
        <div class="form-group"><label>Content</label><textarea class="form-textarea" id="note-content" placeholder="Write your notes here..." rows="5"></textarea></div>
        <div class="form-group"><label>Color</label><div class="color-picker" id="color-picker"><div class="color-dot active" style="background:#8e44ad" data-color="#8e44ad"></div><div class="color-dot" style="background:#e74c3c" data-color="#e74c3c"></div><div class="color-dot" style="background:#27ae60" data-color="#27ae60"></div><div class="color-dot" style="background:#f39c12" data-color="#f39c12"></div><div class="color-dot" style="background:#2e86c1" data-color="#2e86c1"></div><div class="color-dot" style="background:#e67e22" data-color="#e67e22"></div></div></div>
        <div class="modal-actions"><button type="button" class="btn btn-cancel btn-sm" onclick="closeModal('note-modal')">Cancel</button><button type="submit" class="btn btn-primary btn-sm">Save Note</button></div>
    </form></div></div>

    <div class="modal-overlay" id="task-modal"><div class="modal"><h2 class="modal-title">New Task</h2><form onsubmit="submitTask(event)">
        <div class="form-group"><label>Task Title</label><input type="text" class="form-input" id="task-title" placeholder="What needs to be done?" required></div>
        <div class="form-group"><label>Description (optional)</label><textarea class="form-textarea" id="task-description" placeholder="Add more details..." rows="3"></textarea></div>
        <div class="form-group"><label>Due Date (optional)</label><input type="date" class="form-input" id="task-due-date"></div>
        <div class="form-group"><label>Priority</label><select class="form-select" id="task-priority"><option value="low">Low</option><option value="medium" selected>Medium</option><option value="high">High</option></select></div>
        <div class="modal-actions"><button type="button" class="btn btn-cancel btn-sm" onclick="closeModal('task-modal')">Cancel</button><button type="submit" class="btn btn-primary btn-sm">Add Task</button></div>
    </form></div></div>

    <script>
    var CSRF = document.querySelector('meta[name="csrf-token"]').content;
    var currentUser = null, timerInterval = null, timerRunning = false, timerSeconds = 25 * 60, totalTimerSeconds = 25 * 60, isBreak = false, timerStartedAt = null, selectedNoteColor = '#8e44ad';

    function api(url, method, data) {
        method = method || 'GET';
        var options = {
            method: method,
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': CSRF,
                'Accept': 'application/json'
            }
        };
        if (data) options.body = JSON.stringify(data);
        return fetch(url, options).then(function(r) {
            if (!r.ok) {
                return r.json().catch(function() { return {}; }).then(function(e) { throw e; });
            }
            return r.json();
        });
    }

    function esc(s) { var d = document.createElement('div'); d.textContent = s; return d.innerHTML; }
    function escA(s) { return String(s).replace(/&/g,'&amp;').replace(/"/g,'&quot;').replace(/</g,'&lt;').replace(/>/g,'&gt;'); }
    function fmtD(d) { if (!d) return ''; var p = d.split('-'); return p[1] + '/' + p[2] + '/' + p[0]; }
    function fmtDT(d) { if (!d) return ''; var dt = new Date(d); return (dt.getMonth()+1) + '/' + dt.getDate() + '/' + dt.getFullYear(); }

    function showToast(m, t) {
        t = t || 'success';
        var el = document.getElementById('toast');
        el.textContent = m;
        el.className = 'toast toast-' + t + ' show';
        setTimeout(function() { el.classList.remove('show'); }, 3000);
    }

    function switchAuthTab(tab) {
        var tabs = document.querySelectorAll('.login-tab');
        for (var i = 0; i < tabs.length; i++) tabs[i].classList.remove('active');
        event.target.classList.add('active');
        document.getElementById('login-form').style.display = tab === 'login' ? 'block' : 'none';
        document.getElementById('register-form').style.display = tab === 'register' ? 'block' : 'none';
    }

    function handleLogin(e) {
        e.preventDefault();
        var btn = document.getElementById('login-btn');
        var err = document.getElementById('login-error');
        btn.textContent = 'Signing in...';
        btn.disabled = true;
        err.classList.remove('show');
        api('/auth/login', 'POST', {
            email: document.getElementById('login-email').value,
            password: document.getElementById('login-password').value
        }).then(function(d) {
            currentUser = d.user;
            enterApp();
        }).catch(function(er) {
            var m = (er.errors && er.errors.email && er.errors.email[0]) || er.message || 'Login failed.';
            err.textContent = m;
            err.classList.add('show');
        }).finally(function() {
            btn.textContent = 'Sign In';
            btn.disabled = false;
        });
    }

    function handleRegister(e) {
        e.preventDefault();
        var btn = document.getElementById('register-btn');
        var err = document.getElementById('register-error');
        btn.textContent = 'Creating account...';
        btn.disabled = true;
        err.classList.remove('show');
        api('/auth/register', 'POST', {
            name: document.getElementById('reg-name').value,
            email: document.getElementById('reg-email').value,
            password: document.getElementById('reg-password').value,
            password_confirmation: document.getElementById('reg-password-confirm').value
        }).then(function(d) {
            currentUser = d.user;
            enterApp();
            showToast('Account created successfully!');
        }).catch(function(er) {
            var m = er.errors ? Object.values(er.errors).flat()[0] : 'Registration failed.';
            err.textContent = m;
            err.classList.add('show');
        }).finally(function() {
            btn.textContent = 'Create Account';
            btn.disabled = false;
        });
    }

    function handleLogout() {
        api('/auth/logout', 'POST').catch(function() {});
        currentUser = null;
        if (timerInterval) { clearInterval(timerInterval); timerRunning = false; }
        fetch('/', { credentials: 'same-origin' }).then(function(r) {
            return r.text();
        }).then(function(html) {
            var m = html.match(/meta name="csrf-token" content="([^"]+)"/);
            if (m) { CSRF = m[1]; document.querySelector('meta[name="csrf-token"]').content = CSRF; }
        }).catch(function() {});
        document.getElementById('login-screen').style.display = 'flex';
        document.getElementById('app-screen').style.display = 'none';
    }

    function checkAuth() {
        api('/auth/user').then(function(d) {
            if (d.authenticated) { currentUser = d.user; enterApp(); }
        }).catch(function() {});
    }

    function enterApp() {
        document.getElementById('login-screen').style.display = 'none';
        document.getElementById('app-screen').style.display = 'block';
        document.getElementById('user-name-display').textContent = currentUser.name.split(' ')[0];
        document.getElementById('user-avatar').textContent = currentUser.name.charAt(0).toUpperCase();
        var h = new Date().getHours();
        var g = 'Good evening,';
        if (h < 12) g = 'Good morning,';
        else if (h < 17) g = 'Good afternoon,';
        document.getElementById('greeting-text').textContent = g;
        document.getElementById('att-date').value = new Date().toISOString().split('T')[0];
        loadDashboard();
        loadPomodoroHistory();
        loadAttendance();
        loadNotes();
        loadTasks();
    }

    function switchSection(s) {
        var subs = document.querySelectorAll('.subsystem');
        for (var i = 0; i < subs.length; i++) subs[i].classList.remove('active');
        var navs = document.querySelectorAll('.nav-item[data-section]');
        for (var i = 0; i < navs.length; i++) navs[i].classList.remove('active');
        document.getElementById('section-' + s).classList.add('active');
        document.querySelector('.nav-item[data-section="' + s + '"]').classList.add('active');
    }

    function openModal(id) { document.getElementById(id).classList.add('show'); }
    function closeModal(id) {
        document.getElementById(id).classList.remove('show');
        if (id === 'note-modal') {
            document.getElementById('note-edit-id').value = '';
            document.getElementById('note-title').value = '';
            document.getElementById('note-subject').value = '';
            document.getElementById('note-content').value = '';
            document.getElementById('note-modal-title').textContent = 'New Note';
            selectedNoteColor = '#8e44ad';
            var dots = document.querySelectorAll('.color-dot');
            for (var i = 0; i < dots.length; i++) dots[i].classList.remove('active');
            document.querySelector('.color-dot[data-color="#8e44ad"]').classList.add('active');
        }
    }

    var overlays = document.querySelectorAll('.modal-overlay');
    for (var i = 0; i < overlays.length; i++) {
        overlays[i].addEventListener('click', function(e) {
            if (e.target === this) this.classList.remove('show');
        });
    }
    var dots = document.querySelectorAll('.color-dot');
    for (var i = 0; i < dots.length; i++) {
        dots[i].addEventListener('click', function() {
            var all = document.querySelectorAll('.color-dot');
            for (var j = 0; j < all.length; j++) all[j].classList.remove('active');
            this.classList.add('active');
            selectedNoteColor = this.dataset.color;
        });
    }

    function loadDashboard() {
        api('/api/dashboard/stats').then(function(s) {
            document.getElementById('dash-attendance-rate').textContent = s.attendance_rate + '%';
            document.getElementById('dash-focus-hours').textContent = s.total_focus_minutes >= 60 ? Math.round(s.total_focus_minutes / 60) + 'h' : s.total_focus_minutes + 'm';
            document.getElementById('dash-tasks-done').textContent = s.completed_tasks;
            document.getElementById('dash-notes-count').textContent = s.total_notes;

            var te = document.getElementById('dash-upcoming-tasks');
            if (s.upcoming_tasks.length > 0) {
                te.innerHTML = s.upcoming_tasks.map(function(t) {
                    return '<div class="task-item" style="margin-bottom:8px"><div class="task-info"><div class="task-title">' + esc(t.title) + '</div><div class="task-meta"><span><span class="priority-dot priority-' + t.priority + '"></span>' + t.priority + '</span>' + (t.due_date ? '<span>Due: ' + fmtD(t.due_date) + '</span>' : '') + '</div></div></div>';
                }).join('');
            } else {
                te.innerHTML = '<div class="empty-state"><p>No upcoming tasks</p></div>';
            }

            var ae = document.getElementById('dash-recent-attendance');
            if (s.recent_attendance.length > 0) {
                ae.innerHTML = s.recent_attendance.map(function(a) {
                    return '<div class="history-item"><div><div class="label">' + esc(a.subject) + '</div><div class="meta">' + fmtD(a.date) + '</div></div><span class="status-badge status-' + a.status + '">' + a.status + '</span></div>';
                }).join('');
            } else {
                ae.innerHTML = '<div class="empty-state"><p>No attendance records yet</p></div>';
            }
        }).catch(function(e) { console.error('Dashboard:', e); });
    }

    function updateTimerDisplay() {
        var m = Math.floor(timerSeconds / 60);
        var s = timerSeconds % 60;
        document.getElementById('timer-display').textContent = String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0');
        var c = 2 * Math.PI * 110;
        var p = 1 - (timerSeconds / totalTimerSeconds);
        var o = c * (1 - p);
        document.getElementById('timer-progress').style.strokeDashoffset = o;
    }

    function updateTimerSettings() {
        if (timerRunning) return;
        var f = parseInt(document.getElementById('focus-duration').value) || 25;
        timerSeconds = f * 60;
        totalTimerSeconds = f * 60;
        isBreak = false;
        document.getElementById('timer-phase').textContent = 'Focus Time';
        updateTimerDisplay();
    }

    function toggleTimer() { if (timerRunning) pauseTimer(); else startTimer(); }

    function startTimer() {
        if (!timerStartedAt) timerStartedAt = new Date().toISOString();
        timerRunning = true;
        document.getElementById('timer-start-btn').textContent = 'Pause';
        document.getElementById('timer-start-btn').className = 'timer-btn timer-btn-pause';
        timerInterval = setInterval(function() {
            timerSeconds--;
            updateTimerDisplay();
            if (timerSeconds <= 0) {
                clearInterval(timerInterval);
                timerRunning = false;
                if (!isBreak) {
                    savePomodoroSession(true);
                    showToast('Focus session complete! Time for a break.');
                    isBreak = true;
                    var bm = parseInt(document.getElementById('break-duration').value) || 5;
                    timerSeconds = bm * 60;
                    totalTimerSeconds = bm * 60;
                    document.getElementById('timer-phase').textContent = 'Break Time';
                    timerStartedAt = null;
                    updateTimerDisplay();
                    document.getElementById('timer-start-btn').textContent = 'Start Break';
                    document.getElementById('timer-start-btn').className = 'timer-btn timer-btn-start';
                } else {
                    showToast('Break over! Ready for another session?');
                    isBreak = false;
                    var fm = parseInt(document.getElementById('focus-duration').value) || 25;
                    timerSeconds = fm * 60;
                    totalTimerSeconds = fm * 60;
                    document.getElementById('timer-phase').textContent = 'Focus Time';
                    timerStartedAt = null;
                    updateTimerDisplay();
                    document.getElementById('timer-start-btn').textContent = 'Start';
                    document.getElementById('timer-start-btn').className = 'timer-btn timer-btn-start';
                }
            }
        }, 1000);
    }

    function pauseTimer() {
        clearInterval(timerInterval);
        timerRunning = false;
        document.getElementById('timer-start-btn').textContent = 'Resume';
        document.getElementById('timer-start-btn').className = 'timer-btn timer-btn-start';
    }

    function resetTimer() {
        clearInterval(timerInterval);
        timerRunning = false;
        isBreak = false;
        timerStartedAt = null;
        var f = parseInt(document.getElementById('focus-duration').value) || 25;
        timerSeconds = f * 60;
        totalTimerSeconds = f * 60;
        document.getElementById('timer-phase').textContent = 'Focus Time';
        document.getElementById('timer-start-btn').textContent = 'Start';
        document.getElementById('timer-start-btn').className = 'timer-btn timer-btn-start';
        updateTimerDisplay();
    }

    function savePomodoroSession(completed) {
        api('/api/pomodoro', 'POST', {
            label: document.getElementById('pomodoro-label').value || 'Focus Session',
            duration_minutes: parseInt(document.getElementById('focus-duration').value) || 25,
            break_minutes: parseInt(document.getElementById('break-duration').value) || 5,
            completed: completed,
            started_at: timerStartedAt,
            ended_at: new Date().toISOString()
        }).then(function() {
            loadPomodoroHistory();
            loadDashboard();
        }).catch(function(e) { console.error('Pomodoro save:', e); });
    }

    function loadPomodoroHistory() {
        api('/api/pomodoro').then(function(ss) {
            var el = document.getElementById('pomodoro-history-list');
            if (ss.length > 0) {
                el.innerHTML = ss.map(function(s) {
                    return '<div class="history-item"><div><div class="label">' + esc(s.label || 'Focus Session') + '</div><div class="meta">' + s.duration_minutes + 'min - ' + fmtDT(s.created_at) + '</div></div><span class="status-badge ' + (s.completed ? 'status-present' : 'status-absent') + '">' + (s.completed ? 'Completed' : 'Incomplete') + '</span></div>';
                }).join('');
            } else {
                el.innerHTML = '<div class="empty-state"><div class="icon">&#128337;</div><p>No sessions yet. Start your first Pomodoro!</p></div>';
            }
        }).catch(function(e) { console.error('Pomodoro history:', e); });
    }

    function loadAttendance() {
        Promise.all([api('/api/attendances'), api('/api/attendances/stats')]).then(function(res) {
            var records = res[0], stats = res[1];
            document.getElementById('att-total').textContent = stats.total;
            document.getElementById('att-present').textContent = stats.present;
            document.getElementById('att-absent').textContent = stats.absent;
            document.getElementById('att-rate').textContent = stats.rate + '%';
            var el = document.getElementById('attendance-list');
            if (records.length > 0) {
                el.innerHTML = '<table class="attendance-table"><thead><tr><th>Subject</th><th>Date</th><th>Status</th><th>Remarks</th><th></th></tr></thead><tbody>' +
                    records.map(function(r) {
                        return '<tr><td>' + esc(r.subject) + '</td><td>' + fmtD(r.date) + '</td><td><span class="status-badge status-' + r.status + '">' + r.status + '</span></td><td style="color:#999">' + (r.remarks ? esc(r.remarks) : '-') + '</td><td><button class="task-delete" onclick="deleteAttendance(' + r.id + ')" title="Delete">&times;</button></td></tr>';
                    }).join('') + '</tbody></table>';
            } else {
                el.innerHTML = '<div class="empty-state"><div class="icon">&#128203;</div><p>No attendance records yet. Click "+ Record" to add one.</p></div>';
            }
        }).catch(function(e) { console.error('Attendance:', e); });
    }

    function submitAttendance(e) {
        e.preventDefault();
        api('/api/attendances', 'POST', {
            subject: document.getElementById('att-subject').value,
            date: document.getElementById('att-date').value,
            status: document.getElementById('att-status').value,
            remarks: document.getElementById('att-remarks').value
        }).then(function() {
            closeModal('attendance-modal');
            showToast('Attendance recorded!');
            document.getElementById('att-subject').value = '';
            document.getElementById('att-remarks').value = '';
            loadAttendance();
            loadDashboard();
        }).catch(function() { showToast('Failed to save attendance', 'error'); });
    }

    function deleteAttendance(id) {
        if (!confirm('Delete this record?')) return;
        api('/api/attendances/' + id, 'DELETE').then(function() {
            showToast('Record deleted');
            loadAttendance();
            loadDashboard();
        }).catch(function() { showToast('Failed to delete', 'error'); });
    }

    function loadNotes() {
        api('/api/notes').then(function(notes) {
            var el = document.getElementById('notes-list');
            var h = '';
            notes.forEach(function(n) {
                h += '<div class="note-card" style="border-top-color:' + escA(n.color) + '">' +
                    '<div class="note-title">' + esc(n.title) + '</div>' +
                    (n.subject ? '<div style="font-size:12px;color:#8e44ad;margin-bottom:6px">' + esc(n.subject) + '</div>' : '') +
                    '<div class="note-content">' + esc(n.content || '') + '</div>' +
                    '<div class="note-footer"><span>' + fmtDT(n.updated_at) + '</span>' +
                    '<div class="note-actions">' +
                    '<button class="note-action-btn" onclick="editNote(' + n.id + ')" data-title="' + escA(n.title) + '" data-subject="' + escA(n.subject || '') + '" data-content="' + escA(n.content || '') + '" data-color="' + escA(n.color) + '" title="Edit">&#9998;</button>' +
                    '<button class="note-action-btn" onclick="togglePin(' + n.id + ',' + (n.pinned ? 'false' : 'true') + ')" title="' + (n.pinned ? 'Unpin' : 'Pin') + '">' + (n.pinned ? '&#128204;' : '&#128205;') + '</button>' +
                    '<button class="note-action-btn" onclick="deleteNote(' + n.id + ')" title="Delete">&times;</button>' +
                    '</div></div></div>';
            });
            h += '<div class="add-note-card" onclick="openModal(\'note-modal\')"><div class="plus">+</div><div>Add a new note</div></div>';
            el.innerHTML = h;
        }).catch(function(e) { console.error('Notes:', e); });
    }

    function editNote(id) {
        var btn = event.currentTarget;
        document.getElementById('note-edit-id').value = id;
        document.getElementById('note-title').value = btn.dataset.title;
        document.getElementById('note-subject').value = btn.dataset.subject;
        document.getElementById('note-content').value = btn.dataset.content;
        document.getElementById('note-modal-title').textContent = 'Edit Note';
        selectedNoteColor = btn.dataset.color;
        var allDots = document.querySelectorAll('.color-dot');
        for (var i = 0; i < allDots.length; i++) {
            if (allDots[i].dataset.color === btn.dataset.color) allDots[i].classList.add('active');
            else allDots[i].classList.remove('active');
        }
        openModal('note-modal');
    }

    function submitNote(e) {
        e.preventDefault();
        var editId = document.getElementById('note-edit-id').value;
        var data = {
            title: document.getElementById('note-title').value,
            subject: document.getElementById('note-subject').value,
            content: document.getElementById('note-content').value,
            color: selectedNoteColor
        };
        var p = editId ? api('/api/notes/' + editId, 'PUT', data) : api('/api/notes', 'POST', data);
        p.then(function() {
            showToast(editId ? 'Note updated!' : 'Note created!');
            closeModal('note-modal');
            loadNotes();
            loadDashboard();
        }).catch(function() { showToast('Failed to save note', 'error'); });
    }

    function togglePin(id, pinned) {
        api('/api/notes/' + id, 'PUT', { pinned: pinned }).then(function() {
            loadNotes();
        }).catch(function() { showToast('Failed to update', 'error'); });
    }

    function deleteNote(id) {
        if (!confirm('Delete this note?')) return;
        api('/api/notes/' + id, 'DELETE').then(function() {
            showToast('Note deleted');
            loadNotes();
            loadDashboard();
        }).catch(function() { showToast('Failed to delete', 'error'); });
    }

    function loadTasks() {
        api('/api/tasks').then(function(tasks) {
            var el = document.getElementById('tasks-list');
            var pend = tasks.filter(function(t) { return !t.completed; });
            var comp = tasks.filter(function(t) { return t.completed; });
            document.getElementById('tasks-pending').textContent = pend.length;
            document.getElementById('tasks-completed').textContent = comp.length;
            if (tasks.length > 0) {
                el.innerHTML = tasks.map(function(t) {
                    return '<div class="task-item"><div class="task-checkbox ' + (t.completed ? 'checked' : '') + '" onclick="toggleTask(' + t.id + ',' + !t.completed + ')">' + (t.completed ? '&#10003;' : '') + '</div><div class="task-info"><div class="task-title ' + (t.completed ? 'completed' : '') + '">' + esc(t.title) + '</div><div class="task-meta"><span><span class="priority-dot priority-' + t.priority + '"></span>' + t.priority + '</span>' + (t.due_date ? '<span>Due: ' + fmtD(t.due_date) + '</span>' : '') + '</div></div><button class="task-delete" onclick="deleteTask(' + t.id + ')">&times;</button></div>';
                }).join('');
            } else {
                el.innerHTML = '<div class="empty-state"><div class="icon">&#9989;</div><p>No tasks yet. Click "+ New Task" to get started.</p></div>';
            }
        }).catch(function(e) { console.error('Tasks:', e); });
    }

    function submitTask(e) {
        e.preventDefault();
        api('/api/tasks', 'POST', {
            title: document.getElementById('task-title').value,
            description: document.getElementById('task-description').value,
            due_date: document.getElementById('task-due-date').value || null,
            priority: document.getElementById('task-priority').value
        }).then(function() {
            closeModal('task-modal');
            showToast('Task added!');
            document.getElementById('task-title').value = '';
            document.getElementById('task-description').value = '';
            document.getElementById('task-due-date').value = '';
            loadTasks();
            loadDashboard();
        }).catch(function() { showToast('Failed to add task', 'error'); });
    }

    function toggleTask(id, completed) {
        api('/api/tasks/' + id, 'PUT', { completed: completed }).then(function() {
            loadTasks();
            loadDashboard();
        }).catch(function() { showToast('Failed to update task', 'error'); });
    }

    function deleteTask(id) {
        if (!confirm('Delete this task?')) return;
        api('/api/tasks/' + id, 'DELETE').then(function() {
            showToast('Task deleted');
            loadTasks();
            loadDashboard();
        }).catch(function() { showToast('Failed to delete', 'error'); });
    }

    checkAuth();
    </script>
</body>
</html>
