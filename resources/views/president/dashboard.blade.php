<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>President Dashboard - USANT Portal</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        :root{
            --maroon:#5b0f14;
            --maroon-dark:#3f0b0f;
            --border:#e5e7eb;
            --muted:#6b7280;
            --bg:#f6f7f9;
        }

        body{
            margin:0;
            font-family: Arial, sans-serif;
            background:var(--bg);
            color:#111827;
        }

        /* ===== NAV ===== */
        .topbar{
            background:var(--maroon-dark);
            color:white;
            padding:14px 24px;
            display:flex;
            justify-content:space-between;
            align-items:center;
        }

        .brand{ font-weight:700; }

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
            display:flex;
            flex-direction:column;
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
        }

        /* ===== KPI GRID ===== */
        .kpis{
            display:grid;
            grid-template-columns: repeat(4, 1fr);
            gap:18px;
        }

        .kpi{
            border:1px solid var(--border);
            border-radius:12px;
            padding:18px;
            background:white;
        }

        .kpi .num{
            font-size:28px;
            font-weight:800;
            color:var(--maroon);
        }

        .kpi .lbl{
            margin-top:4px;
            font-size:12px;
            color:var(--muted);
        }

        /* ===== TABLE ===== */
        table{
            width:100%;
            border-collapse:separate;
            border-spacing:0;
            border:1px solid var(--border);
            border-radius:12px;
            overflow:hidden;
        }

        th, td{
            padding:12px;
            border-bottom:1px solid var(--border);
            text-align:left;
            font-size:13px;
        }

        th{
            background:#fafafa;
            font-weight:700;
        }

        tr:last-child td{ border-bottom:none; }

        /* ===== CHART PLACEHOLDER ===== */
        .chart{
            height:160px;
            border:2px dashed var(--border);
            border-radius:12px;
            display:flex;
            align-items:center;
            justify-content:center;
            color:var(--muted);
            font-size:14px;
        }

        @media (max-width: 900px){
            .kpis{
                grid-template-columns: 1fr 1fr;
            }
        }
    </style>
</head>

<body>

<!-- NAV -->
<div class="topbar">
    <div class="brand">USANT Complaint Portal</div>
    <div class="badge">President</div>
</div>

<!-- HERO -->
<div class="hero">
    <h1>Presidential Overview</h1>
    <p>All complaints and suggestions across every department.</p>
</div>

<!-- CONTENT -->
<div class="wrap">

    <!-- ===== KPI SUMMARY ===== -->
    <div class="kpis">
        <div class="kpi">
            <div class="num">102</div>
            <div class="lbl">Total Submissions</div>
        </div>
        <div class="kpi">
            <div class="num">14</div>
            <div class="lbl">New Today</div>
        </div>
        <div class="kpi">
            <div class="num">213</div>
            <div class="lbl">In Review</div>
        </div>
        <div class="kpi">
            <div class="num">399</div>
            <div class="lbl">Resolved</div>
        </div>
    </div>

    <!-- ===== TREND CARD ===== -->
    <div class="card">
        <h2>Submission Analysis</h2>
        <div class="chart">
            Chart
        </div>
    </div>

    <!-- ===== RECENT ISSUES ===== -->
    <div class="card">
        <h2>Recent Submissions (All Offices)</h2>

        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Summary</th>
                    <th>Department</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="muted">—</td>
                    <td class="muted">No submissions yet</td>
                    <td class="muted">—</td>
                    <td class="muted">—</td>
                </tr>
                <tr>
                    <td>2026-02-01</td>
                    <td>University Wi-Fi weak and unstable</td>
                    <td>MIS</td>
                    <td>New</td>
                </tr>
            </tbody>
        </table>
    </div>

</div>

</body>
</html>
