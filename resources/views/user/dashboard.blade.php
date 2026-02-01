<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>User Dashboard - USANT Portal</title>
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
        }

        /* ================= NAVBAR ================= */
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

        /* ================= HERO ================= */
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

        /* ================= LAYOUT ================= */
        .wrap{
            max-width:1100px;
            margin:-40px auto 40px;
            padding:0 24px;

            display:grid;
            grid-template-columns: 1.4fr .9fr; /* main form bigger */
            gap:20px;
        }

        /* ================= CARD ================= */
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

        /* ================= FORM STYLE (FAKE) ================= */
        .label{
            font-size:13px;
            font-weight:600;
            margin:12px 0 6px;
            display:block;
        }

        .input,
        .textarea{
            width:100%;
            padding:12px;
            border:1px solid var(--border);
            border-radius:10px;
            background:#fafafa;
        }

        .textarea{
            height:120px;
            resize:none;
        }

        .btn{
            margin-top:16px;
            width:100%;
            background:var(--maroon);
            color:white;
            border:none;
            padding:13px;
            border-radius:10px;
            font-weight:700;
            cursor:pointer;
        }

        .btn:hover{
            background:#4a0c11;
        }

        /* ================= RIGHT STACK ================= */
        .stack{
            display:flex;
            flex-direction:column;
            gap:18px;
        }

        ul{
            padding-left:18px;
            margin:0;
        }

        @media (max-width: 900px){
            .wrap{
                grid-template-columns:1fr;
            }
        }
    </style>
</head>

<body>

<!-- NAV -->
<div class="topbar">
    <div class="brand">USANT Complaint Portal</div>
    <div class="badge">Student/Staff</div>
</div>

<!-- HERO -->
<div class="hero">
    <h1>Submit Your Feedback</h1>
    <p>Send complaints or suggestions to the appropriate university office.</p>
</div>

<!-- CONTENT -->
<div class="wrap">

    <!-- ================= LEFT: MAIN FORM CARD ================= -->
    <div class="card">

        <h2>Input Form</h2>
        <p class="muted">
            Choose the office and describe your concern below.
        </p>

        <label class="label">Select Office / Department</label>
        <select class="input">
            <option disabled selected>Choose Department</option>
            <option>College of Healthcare</option>
            <option>College of Engineering</option>
            <option>College of Accountancy</option>
            <option>College of Information and Business Management</option>
            <option>College of Criminolgy</option>
            <option>College of Maritime Education</option>
            <option>College of Education</option>
            <option>OSAA</option>
            <option>Administration</option>
            <option>Public Safety Office</option>
        </select>

    <label class="label">Message</label>
    <textarea class="textarea" placeholder="Type your concern here..."></textarea>


        <button class="btn">
            Submit Feedback
        </button>
    </div>


    <!-- ================= RIGHT: INFO STACK ================= -->
    <div class="stack">

        <div class="card">
            <h2>Security & Privacy</h2>
            <ul class="muted">
                <li>Only bonafide students or employees can submit</li>
                <li>No IP tracking</li>
                <li>Identity not revealed</li>
            </ul>
        </div>

        <div class="card">
            <h2>Guidelines</h2>
            <ul class="muted">
                <li>Be respectful and factual</li>
                <li>Avoid personal attacks</li>
                <li>Bawal BBB</li>
            </ul>
        </div>

        <div class="card">
            <h2>Need Help Nigga?</h2>
            <p class="muted">
                Contact MIS for account or access issues.
            </p>
        </div>

    </div>

</div>

</body>
</html>
