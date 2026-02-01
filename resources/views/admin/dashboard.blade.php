<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Admin Dashboard - USANT Portal</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        :root{
            --maroon:#5b0f14;
            --maroon-dark:#3f0b0f;
            --border:#e5e7eb;
            --muted:#6b7280;
            --bg:#f6f7f9;
            --chip:#f3f4f6;
        }

        body{
            margin:0;
            font-family: Arial, sans-serif;
            background:var(--bg);
            color:#111827;
        }

        /* ===== NAVBAR ===== */
        .topbar{
            background:var(--maroon-dark);
            color:white;
            padding:14px 24px;
            display:flex;
            justify-content:space-between;
            align-items:center;
        }

        .brand{
            font-weight:700;
            letter-spacing:.3px;
        }

        .badge{
            background:rgba(255,255,255,.15);
            padding:6px 12px;
            border-radius:20px;
            font-size:12px;
        }

        /* ===== HERO ===== */
        .hero{
            background:var(--maroon);
            color:white;
            padding:32px 24px 70px;
        }

        .hero h1{
            margin:0;
            font-size:28px;
        }

        .hero p{
            margin-top:6px;
            opacity:.9;
        }

        /* ===== LAYOUT ===== */
        .wrap{
            max-width:1200px;
            margin:-40px auto 40px;
            padding:0 24px;

            display:grid;
            grid-template-columns: 1.5fr .9fr; /* inbox bigger */
            gap:20px;
        }

        /* ===== CARD ===== */
        .card{
            background:white;
            border:1px solid var(--border);
            border-radius:14px;
            box-shadow:0 6px 18px rgba(0,0,0,.06);
            padding:20px;
        }

        .card h2{
            margin:0 0 12px;
            font-size:18px;
        }

        .muted{
            color:var(--muted);
            font-size:13px;
            line-height:1.5;
        }

        /* ===== INPUTS ===== */
        .row{
            display:flex;
            gap:12px;
            flex-wrap:wrap;
            margin:10px 0 14px;
        }

        .input{
            padding:11px 12px;
            border:1px solid var(--border);
            border-radius:10px;
            background:#fff;
            min-width:190px;
            flex:1;
        }

        .btn{
            background:var(--maroon);
            color:white;
            border:none;
            padding:12px 14px;
            border-radius:10px;
            font-weight:700;
            cursor:pointer;
        }

        .btn:hover{ background:#4a0c11; }

        .btn.secondary{
            background:#111827;
        }

        .btn.secondary:hover{
            background:#0b1220;
        }

        /* ===== TABLE ===== */
        table{
            width:100%;
            border-collapse:separate;
            border-spacing:0;
            overflow:hidden;
            border:1px solid var(--border);
            border-radius:12px;
        }

        th, td{
            padding:12px 12px;
            text-align:left;
            font-size:13px;
            border-bottom:1px solid var(--border);
            vertical-align:top;
        }

        th{
            background:#fafafa;
            font-weight:700;
        }

        tr:last-child td{ border-bottom:none; }

        .chip{
            display:inline-block;
            padding:5px 10px;
            background:var(--chip);
            border:1px solid var(--border);
            border-radius:999px;
            font-size:12px;
            color:#111827;
            white-space:nowrap;
        }

        .chip.red{
            background: rgba(91,15,20,.10);
            border-color: rgba(91,15,20,.25);
            color: var(--maroon);
            font-weight:700;
        }

        .stack{
            display:flex;
            flex-direction:column;
            gap:18px;
        }

        .kpis{
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:12px;
        }

        .kpi{
            border:1px solid var(--border);
            border-radius:12px;
            padding:14px;
            background:#fff;
        }

        .kpi .num{
            font-size:22px;
            font-weight:800;
        }

        .kpi .lbl{
            margin-top:4px;
            color:var(--muted);
            font-size:12px;
        }

        @media (max-width: 980px){
            .wrap{ grid-template-columns: 1fr; }
        }
    </style>
</head>

<body>

<!-- NAV -->
<div class="topbar">
    <div class="brand">USANT Complaint Portal</div>
    <div class="badge">Admin</div>
</div>

<!-- HERO -->
<div class="hero">
    <h1>Admin Dashboard</h1>
    <p>Review and manage complaints/suggestions directed to your office.</p>
</div>

<!-- CONTENT -->
<div class="wrap">

    <!-- LEFT: INBOX -->
    <div class="card">
        <h2>Inbox</h2>
        <p class="muted">Filter and review submissions.</p>

        <div class="row">
            <input class="input" type="text" placeholder="Search keyword...">
            <select class="input">
                <option>All Status</option>
                <option>New</option>
                <option>In Review</option>
                <option>Resolved</option>
            </select>
            <select class="input">
                <option>All Tags</option>
                <option>Educational</option>
                <option>Personnel</option>
                <option>Facilities</option>
                <option>Suggestions</option>
                <option>Equipment</option>
            </select>
            <button class="btn">Apply</button>
        </div>

        <table>
            <thead>
                <tr>
                    <th style="width:120px;">Date</th>
                    <th>Summary</th>
                    <th style="width:140px;">Tag</th>
                    <th style="width:120px;">Status</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="muted">—</td>
                    <td class="muted">No submissions yet.</td>
                    <td class="muted">—</td>
                    <td><span class="chip">—</span></td>
                </tr>
                <tr>
                    <td>2026-02-01</td>
                    <td>
                        Classroom aircon not working in Room 204.
                        <div class="muted" style="margin-top:6px;">(sample row)</div>
                    </td>
                    <td><span class="chip">Facilities</span></td>
                    <td><span class="chip red">New</span></td>
                </tr>
            </tbody>
        </table>

    </div>

    <!-- RIGHT: SUMMARY -->
    <div class="stack">

        <div class="card">
            <h2>Overview</h2>

            <div class="kpis">
                <div class="kpi">
                    <div class="num">40</div>
                    <div class="lbl">New</div>
                </div>
                <div class="kpi">
                    <div class="num">28</div>
                    <div class="lbl">In Review</div>
                </div>
                <div class="kpi">
                    <div class="num">62</div>
                    <div class="lbl">Resolved</div>
                </div>
                <div class="kpi">
                    <div class="num">68</div>
                    <div class="lbl">Total (Unresolved)</div>
                </div>
            </div>
        </div>

        <div class="card">
            <h2>Office Information</h2>
            <p class="muted">
                Office: <strong>College of Information and Business Management</strong><br>
                Admin access limited to submissions tagged to this office.
            </p>
        </div>

        <div class="card">
            <h2>Quick Actions</h2>
            <div class="row" style="margin:0;">
                <button class="btn">Export List</button>
                <button class="btn secondary">View Guidelines</button>
                <button class="btn">Clear</button>
            </div>
        </div>

    </div>

</div>

</body>
</html>
