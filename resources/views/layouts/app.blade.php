<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>fsociety // @yield('title')</title>
    <style>
        :root { --green: #00ff41; --dim: #0a8f2a; --bg: #050505; --red: #ff1744; }
        * { box-sizing: border-box; }
        body {
            margin: 0; min-height: 100vh; background: var(--bg); color: var(--green);
            font-family: "Courier New", Courier, monospace;
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            padding: 24px;
            background-image: repeating-linear-gradient(0deg, rgba(0,255,65,.04) 0 1px, transparent 1px 3px);
        }
        .terminal {
            width: 100%; max-width: 560px; border: 1px solid var(--green);
            box-shadow: 0 0 18px rgba(0,255,65,.35); background: rgba(0,15,5,.85);
        }
        .titlebar {
            background: var(--green); color: #000; padding: 6px 12px; font-weight: bold;
            display: flex; justify-content: space-between; font-size: 14px;
        }
        .body { padding: 22px; }
        h1 { margin: 0 0 6px; font-size: 26px; letter-spacing: 2px; text-shadow: 2px 0 var(--red), -2px 0 #00e5ff; }
        .sub { color: var(--dim); margin-bottom: 22px; font-size: 14px; }
        label { display: block; margin: 14px 0 6px; font-size: 14px; }
        label::before { content: "> "; color: var(--red); }
        input {
            width: 100%; background: #000; color: var(--green); border: 1px solid var(--dim);
            padding: 10px; font-family: inherit; font-size: 16px; outline: none;
        }
        input:focus { border-color: var(--green); box-shadow: 0 0 8px var(--green); }
        input::placeholder { color: #0a5a1c; }
        .btn {
            margin-top: 20px; width: 100%; background: transparent; color: var(--green);
            border: 1px solid var(--green); padding: 11px; font-family: inherit; font-size: 16px;
            cursor: pointer; letter-spacing: 1px; transition: .15s;
        }
        .btn:hover { background: var(--green); color: #000; }
        .btn.danger { border-color: var(--red); color: var(--red); }
        .btn.danger:hover { background: var(--red); color: #000; }
        .error { color: var(--red); font-size: 13px; margin-top: 6px; }
        .line { margin: 8px 0; font-size: 17px; }
        .line span { color: var(--red); }
        .cursor::after { content: "_"; animation: blink 1s steps(1) infinite; }
        @keyframes blink { 50% { opacity: 0; } }
        .footer { margin-top: 18px; color: var(--dim); font-size: 12px; text-align: center; }
    </style>
</head>
<body>
    <div class="terminal">
        <div class="titlebar"><span>root@fsociety:~#</span><span>[ _ ] [ X ]</span></div>
        <div class="body">
            @yield('content')
        </div>
    </div>
    <div class="footer">"Hello, friend." &mdash; Mr. Robot</div>
</body>
</html>