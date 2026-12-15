<?php
/* PSAN demo 12-11-2026 (Index::index): full screen, only a Back bar and the demo iframe.
 * A standalone page, so the few styles it needs are here instead of the full site stylesheet. */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>PSAN demo | Audit-IT</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        html,
        body {
            height: 100%;
            margin: 0;
        }
        body {
            display: flex;
            flex-direction: column;
            background: #fff;
            color: #111827;
            font-family: Inter, Arial, sans-serif;
        }
        .psan-demo-bar {
            display: flex;
            flex-shrink: 0;
            align-items: center;
            gap: 14px;
            padding: 10px 16px;
            padding-top: max(10px, env(safe-area-inset-top));
            background: #fff;
            border-bottom: 1px solid #dedbd5;
            box-shadow: 0 1px 4px #30281e15;
        }
        .psan-demo-back {
            min-height: 40px;
            padding: 8px 14px;
            background: #fff;
            border: 1px solid #806a50;
            border-radius: 4px;
            color: #806a50;
            font: inherit;
            font-size: 13px;
            cursor: pointer;
        }
        .psan-demo-back:hover {
            background: #f7f3ee;
        }
        .psan-demo-back:focus-visible {
            outline: 2px solid #416781;
            outline-offset: 2px;
        }
        .psan-demo-bar h1 {
            margin: 0;
            font-size: 16px;
            font-weight: 700;
            line-height: 22px;
            color: #806a50;
        }
        .psan-demo-frame {
            display: block;
            flex: 1 1 auto;
            width: 100%;
            min-height: 0;
            border: 0;
        }
        @media (max-width: 760px) {
            .psan-demo-bar {
                padding: 8px 12px;
                padding-top: max(8px, env(safe-area-inset-top));
            }
            .psan-demo-back {
                min-height: 44px;
            }
            .psan-demo-bar h1 {
                font-size: 15px;
            }
        }
    </style>
</head>
<body>
    <header class="psan-demo-bar">
        <button id="psan_demo_back" class="psan-demo-back" type="button">&larr; Back</button>
        <h1>PSAN demo</h1>
    </header>
    <iframe id="psan_demo" class="psan-demo-frame" title="Plumber Demo"></iframe>

    <script>
        (function() {
            var demoUrl = <?php echo json_encode($demo_url); ?>;
            var fallbackUrl = <?php echo json_encode($fallback_url); ?>;

            /* A new demo session every time the page opens. crypto.randomUUID needs HTTPS and a recent browser */
            function sessionId() {
                if (window.crypto && typeof window.crypto.randomUUID === 'function') return window.crypto.randomUUID();
                if (window.crypto && window.crypto.getRandomValues) {
                    var bytes = window.crypto.getRandomValues(new Uint8Array(16));
                    bytes[6] = (bytes[6] & 15) | 64;
                    bytes[8] = (bytes[8] & 63) | 128;
                    var hex = Array.prototype.map.call(bytes, function(b) { return ('0' + b.toString(16)).slice(-2); }).join('');
                    return hex.slice(0, 8) + '-' + hex.slice(8, 12) + '-' + hex.slice(12, 16) + '-' + hex.slice(16, 20) + '-' + hex.slice(20);
                }
                return Date.now().toString(36) + '-' + Math.random().toString(36).slice(2);
            }

            document.getElementById('psan_demo').src = demoUrl + '?demoSession=' + encodeURIComponent(sessionId()) + '#demo';

            /* Back: the page the plumber came from when it is on this site, otherwise the plumber dashboard */
            document.getElementById('psan_demo_back').addEventListener('click', function() {
                var destination = fallbackUrl;
                try {
                    var previous = document.referrer ? new URL(document.referrer) : null;
                    if (previous && previous.origin === location.origin && previous.pathname !== location.pathname) destination = document.referrer;
                } catch (e) {}
                location.replace(destination);
            });
        })();
    </script>
</body>
</html>
