<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Login - USANT Complaint Portal</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        :root{
            --maroon:#5b0f14;
            --maroon-dark:#3f0b0f;
            --border:#e5e7eb;
            --muted:#6b7280;
            --bg:#f5f6f8;
        }
        body{
            margin:0;
            font-family: Arial, sans-serif;
            background: var(--bg);
            color:#111827;
        }
        .topbar{
            background: var(--maroon-dark);
            color:white;
            padding:14px 22px;
            display:flex;
            align-items:center;
            justify-content:space-between;
        }
        .brand{
            display:flex;
            align-items:center;
            gap:12px;
            font-weight:700;
            letter-spacing:.2px;
        }
        .logo{
            width:34px;height:34px;border-radius:8px;
            background: rgba(255,255,255,.15);
            display:inline-flex;align-items:center;justify-content:center;
            font-size:14px;
        }
        .hero{
            background: var(--maroon);
            color:white;
            padding:34px 22px 70px;
        }
        .hero h1{margin:0 0 8px;font-size:28px;}
        .hero p{margin:0;opacity:.9;max-width:720px;}
        .wrap{
            max-width:1100px;
            margin:-40px auto 40px;
            padding:0 22px;
            display:grid;
            grid-template-columns: 1.1fr .9fr;
            gap:18px;
        }
        .card{
            background:white;
            border:1px solid var(--border);
            border-radius:14px;
            box-shadow: 0 6px 18px rgba(16,24,40,.06);
            padding:18px;
        }
        .card h2{margin:0 0 10px;font-size:18px;}
        .label{display:block;margin:10px 0 6px;font-weight:600;}
        .input{
            width:100%;
            padding:12px 12px;
            border:1px solid var(--border);
            border-radius:10px;
            outline:none;
            font-size:14px;
            background:#fff;
        }
        .input:focus{
            border-color:#c7a3a6;
            box-shadow: 0 0 0 3px rgba(91,15,20,.12);
        }
        .help{font-size:12px;color:var(--muted);margin-top:8px;line-height:1.4;}
        .btn{
            margin-top:14px;
            width:100%;
            padding:12px 14px;
            background: var(--maroon);
            color:white;
            border:none;
            border-radius:10px;
            font-weight:700;
            cursor:pointer;
        }
        .btn:hover{background:#4a0c11;}
        .bullet{display:flex;gap:10px;margin:10px 0;color:#111827;}
        .dot{
            width:22px;height:22px;border-radius:999px;
            background: rgba(91,15,20,.12);
            display:flex;align-items:center;justify-content:center;
            font-weight:800;color:var(--maroon);
            flex:0 0 22px;
        }
        .muted{color:var(--muted);font-size:13px;line-height:1.45;}
        .err{margin-top:10px;color:#b91c1c;font-size:13px;}
        @media (max-width: 860px){
            .wrap{grid-template-columns:1fr;}
        }
    </style>
</head>

<body>
    <div class="topbar">
        <div class="brand">
            <div class="logo">U</div>
            <div>USANT Complaint Portal</div>
        </div>
        <div style="opacity:.9;font-size:13px;">University of Saint Anthony</div>
    </div>

    <div class="hero">
        <h1>Login</h1>
        <p>Enter your Student ID or Staff ID to verify status.</p>
    </div>

    <div class="wrap">
        <div class="card">
            <h2>Verify Student/Staff ID</h2>

            <form method="POST" action="{{ route('login.handle') }}">
                @csrf

                <label class="label">ID Number:</label>
                <input
                class="input"
                type="text"
                name="university_id"
                inputmode="numeric"
                pattern="[0-9]*"
                value="{{ old('university_id') }}"
                placeholder="Enter your Student/Employee ID"
                autocomplete="off"
            />

                @error('university_id')
                    <div class="err">{{ $message }}</div>
                @enderror

                <div class="help">
                    This login is for verification only. Complaints and suggestions remain anonymous to offices and administrators.
                </div>

                <button class="btn" type="submit">Continue</button>
            </form>
        </div>


    </div>
</body>
</html>
