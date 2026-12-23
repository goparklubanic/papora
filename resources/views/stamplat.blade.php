<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Stamplat</title>

    @vite('resources/js/stamplat.js')

    <style>
        html, body { height: 100%; margin: 0; }
        body {
            background: #1a0615;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
            box-sizing: border-box;
        }
        .window {
            width: 100%;
            max-width: 960px;
            height: min(86vh, 640px);
            display: flex;
            flex-direction: column;
            border-radius: 10px 10px 6px 6px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0, 0, 0, .55);
        }
        .titlebar {
            background: #3c3b37;
            color: #dfdbd2;
            font: 14px system-ui, sans-serif;
            padding: 8px 14px;
            display: flex;
            align-items: center;
            gap: 8px;
            user-select: none;
        }
        .dot { width: 12px; height: 12px; border-radius: 50%; background: #77767b; }
        .dot.close { background: #e95420; }
        .title { flex: 1; text-align: center; margin-right: 44px; }

        /* Wadah xterm: FitAddon menghitung kolom/baris dari ukuran elemen ini. */
        #stamplat {
            flex: 1;
            min-height: 0;
            background: #2b0a22;
            padding: 8px 0 8px 12px;
        }

        @media (max-width: 520px) {
            body { padding: 0; }
            .window { height: 100vh; max-width: none; border-radius: 0; }
        }
    </style>
</head>
<body>
    <div class="window">
        <div class="titlebar">
            <span class="dot close"></span><span class="dot"></span><span class="dot"></span>
            <span class="title">guest@{{ request()->getHost() }}: ~</span>
        </div>

        <div id="stamplat"
             data-exec-url="{{ route('stamplat.exec', [], false) }}"
             data-host="{{ request()->getHost() }}"
             data-commands="{{ json_encode($commands) }}"></div>
    </div>
</body>
</html>
