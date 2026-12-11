@extends('layouts.app')

@section('title', 'access granted')

@section('content')
    <style>
        #boot .row { margin: 6px 0; font-size: 15px; min-height: 20px; }
        #boot .ok { color: var(--green); }
        #boot .warn { color: var(--red); }
        #result { display: none; opacity: 0; transition: opacity .8s ease; }
        #result.show { opacity: 1; }
        .glitch { animation: shake .4s steps(2) 3; }
        @keyframes shake {
            0%   { transform: translate(0, 0); }
            25%  { transform: translate(-3px, 1px); }
            50%  { transform: translate(3px, -1px); }
            75%  { transform: translate(-2px, -2px); }
            100% { transform: translate(0, 0); }
        }
        .welcome { color: var(--red); margin: 14px 0 4px; font-size: 14px; letter-spacing: 2px; }
        .skip { margin-top: 14px; font-size: 12px; color: var(--dim); cursor: pointer; text-align: right; }
        .skip:hover { color: var(--green); }
    </style>

    {{-- tahap 1: animasi boot --}}
    <div id="boot"></div>
    <div class="skip" id="skip">[ skip &gt;&gt; ]</div>

    {{-- tahap 2: hasil akhir --}}
    <div id="result">
        <h1 class="glitch">ACCESS GRANTED</h1>
        <div class="welcome">// YOU ARE NOW PART OF fsociety //</div>
        <div class="sub">Welcome, {{ $nama }}<span class="cursor"></span></div>

        <div class="line"><span>$</span> whoami</div>
        <div class="line">&gt; Nama : {{ $nama }}</div>
        <div class="line">&gt; NIM  : {{ $nim }}</div>

        <form action="{{ route('hapus') }}" method="POST">
            @csrf
            <button type="submit" class="btn danger">[ WIPE SESSION ]</button>
        </form>
    </div>

    <script>
        const nama = @json($nama);
        const boot = document.getElementById('boot');
        const result = document.getElementById('result');
        const skip = document.getElementById('skip');
        let finished = false;

        const steps = [
            { text: '> Initializing secure connection...', tag: ' [OK]' },
            { text: '> Bypassing firewall...',             tag: ' [OK]' },
            { text: '> Decrypting credentials...',         tag: ' [OK]' },
            { text: '> Verifying identity: ' + nama,       tag: ' [VERIFIED]' },
            { text: '> Injecting payload into fsociety mainframe...', tag: ' [DONE]' },
        ];

        const sleep = ms => new Promise(r => setTimeout(r, ms));

        async function typeRow(step) {
            const row = document.createElement('div');
            row.className = 'row';
            boot.appendChild(row);
            for (const ch of step.text) {
                if (finished) return;
                row.textContent += ch;
                await sleep(18);
            }
            const tag = document.createElement('span');
            tag.className = 'ok';
            tag.textContent = step.tag;
            row.appendChild(tag);
            await sleep(250);
        }

        function showResult() {
            if (finished) return;
            finished = true;
            boot.style.display = 'none';
            skip.style.display = 'none';
            result.style.display = 'block';
            requestAnimationFrame(() => result.classList.add('show'));
        }

        (async function run() {
            for (const s of steps) {
                if (finished) return;
                await typeRow(s);
            }
            await sleep(400);
            showResult();
        })();

        skip.addEventListener('click', showResult);
    </script>
@endsection