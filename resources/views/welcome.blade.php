<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ghost Rider - API Portal</title>
    <!-- Premium Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&family=Orbitron:wght@700;900&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-color: #050505;
            --card-bg: rgba(20, 20, 20, 0.65);
            --gold: #D4AF37;
            --gold-glow: rgba(212, 175, 55, 0.15);
            --red: #FF3B3B;
            --red-glow: rgba(255, 59, 59, 0.15);
            --text-color: #f3f4f6;
            --text-muted: rgba(255, 255, 255, 0.4);
            --border-color: rgba(212, 175, 55, 0.12);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            background-color: var(--bg-color);
            color: var(--text-color);
            font-family: 'Outfit', sans-serif;
            min-height: 100vh;
            overflow-x: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            background-image: 
                radial-gradient(circle at 10% 20%, rgba(212, 175, 55, 0.05) 0%, transparent 40%),
                radial-gradient(circle at 90% 80%, rgba(255, 59, 59, 0.05) 0%, transparent 40%);
        }

        /* Ambient scanline effect */
        body::before {
            content: " ";
            display: block;
            position: fixed;
            top: 0; left: 0; bottom: 0; right: 0;
            background: linear-gradient(rgba(18, 16, 16, 0) 50%, rgba(0, 0, 0, 0.25) 50%), linear-gradient(90deg, rgba(255, 0, 0, 0.06), rgba(0, 255, 0, 0.02), rgba(0, 0, 255, 0.06));
            z-index: 10;
            background-size: 100% 4px, 6px 100%;
            pointer-events: none;
        }

        header {
            width: 100%;
            padding: 2rem;
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .logo-icon {
            width: 2.5rem;
            height: 2.5rem;
            border-radius: 50%;
            border: 1px solid var(--gold);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 0 15px var(--gold-glow);
        }

        .logo-icon svg {
            width: 1.25rem;
            height: 1.25rem;
            fill: var(--gold);
        }

        .logo-text {
            font-family: 'Orbitron', sans-serif;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-size: 1.2rem;
            background: linear-gradient(135deg, #fff 0%, var(--gold) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .status-badge {
            background: rgba(34, 197, 94, 0.08);
            border: 1px solid rgba(34, 197, 94, 0.25);
            color: #4ade80;
            padding: 0.5rem 1rem;
            border-radius: 2rem;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .status-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background-color: #4ade80;
            box-shadow: 0 0 10px #4ade80;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { transform: scale(0.9); opacity: 0.6; }
            50% { transform: scale(1.2); opacity: 1; }
            100% { transform: scale(0.9); opacity: 0.6; }
        }

        main {
            max-width: 900px;
            width: calc(100% - 4rem);
            margin: 2rem auto;
            z-index: 2;
        }

        .hero {
            text-align: center;
            margin-bottom: 3rem;
            animation: fadeInDown 0.8s ease-out;
        }

        .hero h1 {
            font-family: 'Orbitron', sans-serif;
            font-size: 2.5rem;
            font-weight: 900;
            letter-spacing: 4px;
            margin-bottom: 0.5rem;
            text-transform: uppercase;
            text-shadow: 0 0 30px var(--gold-glow);
        }

        .hero p {
            color: var(--text-muted);
            font-size: 1rem;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .glass-card {
            background: var(--card-bg);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid var(--border-color);
            border-radius: 1.25rem;
            padding: 2.5rem;
            box-shadow: 
                0 30px 60px rgba(0, 0, 0, 0.5), 
                inset 0 1px 0 rgba(255, 255, 255, 0.05);
            animation: fadeInUp 0.8s ease-out;
        }

        .section-title {
            font-family: 'Orbitron', sans-serif;
            font-size: 1.1rem;
            letter-spacing: 3px;
            color: var(--gold);
            text-transform: uppercase;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .section-title::after {
            content: "";
            flex: 1;
            height: 1px;
            background: linear-gradient(90deg, var(--border-color) 0%, transparent 100%);
        }

        .endpoints-list {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .endpoint {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1rem;
            border-radius: 0.75rem;
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid rgba(255, 255, 255, 0.04);
            transition: all 0.3s ease;
        }

        .endpoint:hover {
            border-color: rgba(212, 175, 55, 0.25);
            background: rgba(212, 175, 55, 0.02);
            transform: translateX(4px);
        }

        .method-path {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .method {
            padding: 0.25rem 0.6rem;
            border-radius: 0.25rem;
            font-size: 0.75rem;
            font-weight: 600;
            font-family: 'Orbitron', sans-serif;
            min-width: 65px;
            text-align: center;
            letter-spacing: 1px;
        }

        .method.get {
            background: rgba(212, 175, 55, 0.15);
            border: 1px solid var(--gold);
            color: var(--gold);
        }

        .method.post {
            background: rgba(255, 59, 59, 0.15);
            border: 1px solid var(--red);
            color: var(--red);
        }

        .method.put {
            background: rgba(59, 130, 246, 0.15);
            border: 1px solid #3b82f6;
            color: #3b82f6;
        }

        .method.delete {
            background: rgba(239, 68, 68, 0.15);
            border: 1px solid #ef4444;
            color: #ef4444;
        }

        .path {
            font-family: monospace;
            font-size: 0.95rem;
            color: #fff;
        }

        .desc {
            font-size: 0.85rem;
            color: var(--text-muted);
        }

        .auth-lock {
            display: flex;
            align-items: center;
            gap: 0.25rem;
            font-size: 0.75rem;
            color: var(--gold);
            text-transform: uppercase;
            letter-spacing: 1px;
            background: rgba(212, 175, 55, 0.08);
            padding: 0.25rem 0.5rem;
            border-radius: 4px;
            border: 1px solid rgba(212, 175, 55, 0.2);
        }

        footer {
            width: 100%;
            padding: 2rem;
            text-align: center;
            font-size: 0.75rem;
            color: var(--text-muted);
            letter-spacing: 2px;
            text-transform: uppercase;
            border-top: 1px solid rgba(255, 255, 255, 0.02);
            max-width: 1200px;
            margin: 0 auto;
        }

        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 768px) {
            body { padding: 1rem; }
            header { padding: 1rem 0; }
            .logo-text { font-size: 1rem; }
            .glass-card { padding: 1.5rem; }
            .path { font-size: 0.8rem; }
            .endpoint { flex-direction: column; align-items: flex-start; gap: 0.5rem; }
            .auth-lock { align-self: flex-end; }
        }
    </style>
</head>
<body>
    <header>
        <div class="logo">
            <div class="logo-icon">
                <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z"/>
                </svg>
            </div>
            <span class="logo-text">Ghost Rider</span>
        </div>

        <?php
        $dbStatus = "Offline";
        $badgeStyle = "background: rgba(239, 68, 68, 0.08); border: 1px solid rgba(239, 68, 68, 0.25); color: #f87171;";
        $dotStyle = "background-color: #ef4444; box-shadow: 0 0 10px #ef4444;";
        try {
            \Illuminate\Support\Facades\DB::connection()->getPdo();
            $dbStatus = "Online";
            $badgeStyle = "background: rgba(34, 197, 94, 0.08); border: 1px solid rgba(34, 197, 94, 0.25); color: #4ade80;";
            $dotStyle = "background-color: #4ade80; box-shadow: 0 0 10px #4ade80;";
        } catch (\Exception $e) {}
        ?>

        <div class="status-badge" style="<?php echo $badgeStyle; ?>">
            <div class="status-dot" style="<?php echo $dotStyle; ?>"></div>
            API Service <?php echo $dbStatus; ?>
        </div>
    </header>

    <main>
        <div class="hero">
            <h1>Ghost Rider API Portal</h1>
            <p>Luxury Superbike Inventory & Administrative Services</p>
        </div>

        <div class="glass-card">
            <h2 class="section-title">Endpoints Directory</h2>

            <div class="endpoints-list">
                <!-- Login -->
                <div class="endpoint">
                    <div class="method-path">
                        <span class="method post">POST</span>
                        <span class="path">/api/login</span>
                    </div>
                    <span class="desc">Authenticate admin portal credentials</span>
                </div>

                <!-- Bikes GET -->
                <div class="endpoint">
                    <div class="method-path">
                        <span class="method get">GET</span>
                        <span class="path">/api/bikes</span>
                    </div>
                    <span class="desc">Retrieve all bikes (supports ?featured=1, ?showcase=1)</span>
                </div>

                <!-- Contact Post -->
                <div class="endpoint">
                    <div class="method-path">
                        <span class="method post">POST</span>
                        <span class="path">/api/contacts</span>
                    </div>
                    <span class="desc">Submit a contact form query</span>
                </div>

                <!-- Protected sections header -->
                <h3 class="section-title" style="margin-top: 2rem; color: var(--red);">Administrative Operations</h3>

                <!-- Bikes POST -->
                <div class="endpoint">
                    <div class="method-path">
                        <span class="method post">POST</span>
                        <span class="path">/api/bikes</span>
                    </div>
                    <span class="auth-lock">
                        <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-right:2px; vertical-align:middle;">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                        </svg>
                        Token
                    </span>
                </div>

                <!-- Bikes PUT -->
                <div class="endpoint">
                    <div class="method-path">
                        <span class="method put">PUT</span>
                        <span class="path">/api/bikes/{id}</span>
                    </div>
                    <span class="auth-lock">
                        <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-right:2px; vertical-align:middle;">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                        </svg>
                        Token
                    </span>
                </div>

                <!-- Bikes DELETE -->
                <div class="endpoint">
                    <div class="method-path">
                        <span class="method delete">DELETE</span>
                        <span class="path">/api/bikes/{id}</span>
                    </div>
                    <span class="auth-lock">
                        <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-right:2px; vertical-align:middle;">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                        </svg>
                        Token
                    </span>
                </div>

                <!-- Contacts GET -->
                <div class="endpoint">
                    <div class="method-path">
                        <span class="method get">GET</span>
                        <span class="path">/api/contacts</span>
                    </div>
                    <span class="auth-lock">
                        <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-right:2px; vertical-align:middle;">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                        </svg>
                        Token
                    </span>
                </div>

                <!-- Contacts DELETE -->
                <div class="endpoint">
                    <div class="method-path">
                        <span class="method delete">DELETE</span>
                        <span class="path">/api/contacts/{id}</span>
                    </div>
                    <span class="auth-lock">
                        <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-right:2px; vertical-align:middle;">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                        </svg>
                        Token
                    </span>
                </div>

                <!-- Stats GET -->
                <div class="endpoint">
                    <div class="method-path">
                        <span class="method get">GET</span>
                        <span class="path">/api/stats</span>
                    </div>
                    <span class="auth-lock">
                        <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-right:2px; vertical-align:middle;">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                        </svg>
                        Token
                    </span>
                </div>
            </div>
        </div>
    </main>

    <footer>
        Ghost Rider Luxury Bikes &copy; 2026. Designed for speed, styled for royalty.
    </footer>
</body>
</html>
