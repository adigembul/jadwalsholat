<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Mading Kiosk Masjid - Standalone 3D</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* BASE RESET & FONTS */
        body, html { margin: 0; padding: 0; width: 100vw; height: 100vh; background-color: #000; overflow: hidden; font-family: 'Montserrat', sans-serif; color: white; user-select: none; }
        
        /* GERBANG FULLSCREEN AUTO */
        #start-overlay { position: fixed; inset: 0; z-index: 99999999; background: radial-gradient(circle, #0f172a 0%, #020617 100%); display: flex; flex-direction: column; justify-content: center; align-items: center; text-align: center; backdrop-filter: blur(20px); }
        .btn-start-fs { padding: 25px 60px; font-size: 2.5rem; background: linear-gradient(135deg, #024b8f, #012b54); color: #ffffff; border-radius: 30px; font-weight: 900; cursor: pointer; border: 4px solid #facc15; box-shadow: 0 15px 40px rgba(2, 75, 143, 0.6); transition: transform 0.2s, box-shadow 0.2s; text-transform: uppercase; letter-spacing: 2px;}
        .btn-start-fs:active { transform: scale(0.95); box-shadow: 0 5px 15px rgba(2, 75, 143, 0.6); }

        /* KANVAS VIRTUAL 1920x1080 (SMART SCALING) */
        #kiosk-canvas {
            position: absolute; top: 50%; left: 50%;
            width: 1920px; height: 1080px;
            background-color: #000;
            border: 12px solid #b8860b;
            box-sizing: border-box;
            transform-origin: center center; overflow: hidden; display: flex; flex-direction: column;
            perspective: 1000px;
        }

        /* BACKGROUND MADING (MASJIDIL HARAM) */
        #mading-layer {
            position: absolute; top: 0; right: 0; bottom: 60px; left: 28%; z-index: 1;
            background-size: cover; background-position: center; background-repeat: no-repeat;
            transition: all 1s ease;
        }
        #mading-display { width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: rgba(0,0,0,0.3); } 
        .pure-text-display { font-size: 70px; padding: 60px; line-height: 1.3; background: rgba(15, 23, 42, 0.85); backdrop-filter:blur(10px); color: #fff; width: 100%; height: 100%; display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; font-weight: 900; text-transform: uppercase; }

        /* SIDEBAR KIRI (JADWAL SHOLAT) */
        #sidebar-left {
            position: absolute; left: 0; top: 0; bottom: 60px; width: 30%;
            background: linear-gradient(180deg, #024b8f, #011a36);
            border-right: 4px solid rgba(0,0,0,0.6);
            z-index: 10; display: flex; flex-direction: column;
            box-shadow: 15px 0 40px rgba(0,0,0,0.7);
        }
        .prayer-row { flex: 1; display: flex; align-items: center; padding: 0 40px; border-bottom: 2px solid rgba(255,255,255,0.08); gap: 25px; transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); position: relative; overflow: hidden; }
        .prayer-row:last-child { border-bottom: none; }
        
        /* EFEK 3D & GLOW PADA JADWAL AKTIF */
        .prayer-row.next-prayer { 
            background: linear-gradient(90deg, rgba(250, 204, 21, 0.15) 0%, rgba(0,0,0,0) 100%);
            border-left: 12px solid #facc15; padding-left: 28px;
            transform: scale(1.02) translateX(10px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
            z-index: 2;
        }
        .prayer-row.next-prayer::before {
            content: ''; position: absolute; inset: 0;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.1), transparent);
            animation: pulse-glow 2s infinite linear;
        }
        @keyframes pulse-glow { 0% { transform: translateX(-100%); opacity: 0; } 50% { opacity: 1; } 100% { transform: translateX(100%); opacity: 0; } }

        .prayer-row.next-prayer .p-time, .prayer-row.next-prayer .p-name { color: #facc15; text-shadow: 0 0 20px rgba(250, 204, 21, 0.6);}
        .prayer-row.next-prayer .p-icon { color: #facc15; transform: scale(1.1); transition: transform 0.3s;}
        .p-icon { font-size: 45px; color: #fff; width: 60px; text-align: center; filter: drop-shadow(0 2px 5px rgba(0,0,0,0.5)); }
        .p-info { display: flex; flex-direction: column; justify-content: center;}
        .p-name { font-size: 26px; font-weight: 600; color: #fff; line-height: 1; letter-spacing: 1px;}
        .p-time { font-size: 65px; font-weight: 900; line-height: 1; color: #fff; margin-top: 5px; font-variant-numeric: tabular-nums; letter-spacing: -1px;}

        /* JAM ANALOG MELAYANG 3D */
        #analog-clock-wrapper {
            position: absolute; left: 30%; top: 50%; 
            width: 440px; height: 440px; border-radius: 50%;
            background: radial-gradient(circle at 30% 30%, #01437c, #01162e);
            border: 15px solid #005cba; 
            z-index: 20;
            transform-style: preserve-3d;
            box-shadow: 
                -15px 25px 45px rgba(0,0,0,0.8), 
                inset 0 0 30px rgba(255,255,255,0.2), 
                inset -10px -10px 20px rgba(0,0,0,0.5);
            animation: floating 6s ease-in-out infinite;
        }
        @keyframes floating {
            0% { transform: translate(-50%, -50%) translateY(0px) rotateX(5deg) rotateY(-5deg); }
            50% { transform: translate(-50%, -50%) translateY(-15px) rotateX(0deg) rotateY(0deg); box-shadow: -10px 40px 50px rgba(0,0,0,0.6), inset 0 0 30px rgba(255,255,255,0.2); }
            100% { transform: translate(-50%, -50%) translateY(0px) rotateX(5deg) rotateY(-5deg); }
        }
        #analog-clock-wrapper::before { content: ''; position: absolute; inset: -15px; border-radius: 50%; border: 15px dashed rgba(255,255,255,0.15); pointer-events: none; }
        #clock-face { position: relative; width: 100%; height: 100%; }
        .clock-center { position: absolute; top:50%; left:50%; width:26px; height:26px; background:radial-gradient(circle, #ff4757, #c0392b); border-radius:50%; transform:translate(-50%,-50%); z-index:30; box-shadow: 0 4px 10px rgba(0,0,0,0.7); border: 2px solid white;}
        .hand { position: absolute; bottom: 50%; left: 50%; transform-origin: bottom center; background: white; border-radius: 10px; box-shadow: 0 10px 20px rgba(0,0,0,0.6); }
        #hand-hour { width: 14px; height: 110px; margin-left: -7px; z-index: 25; background: linear-gradient(to top, #e2e8f0, #ffffff);}
        #hand-min { width: 10px; height: 155px; margin-left: -5px; z-index: 26; background: linear-gradient(to top, #e2e8f0, #ffffff);}
        #hand-sec { width: 4px; height: 175px; margin-left: -2px; background: linear-gradient(to top, #ff4757, #ff6b81); z-index: 27; }
        .clock-num { position: absolute; top: 50%; left: 50%; font-size: 28px; font-weight: 800; color: #fff; width: 40px; height: 40px; margin-left: -20px; margin-top: -20px; text-align: center; line-height: 40px; text-shadow: 0 2px 5px rgba(0,0,0,0.8);}
        .clock-tick { position: absolute; top: 50%; left: 50%; width: 3px; height: 12px; background: rgba(255,255,255,0.7); transform-origin: 0 0; box-shadow: 0 1px 3px rgba(0,0,0,0.8);}
        .clock-brand { position: absolute; top: 65%; left: 50%; transform: translate(-50%, -50%); text-align: center; color: rgba(255,255,255,0.9); }
        .clock-brand .b-name { font-size: 18px; font-weight: 900; letter-spacing: 3px; margin-bottom: 2px; text-shadow: 0 2px 5px rgba(0,0,0,0.8);}
        .clock-brand .b-ver { font-size: 11px; font-weight: 700; letter-spacing: 1px; color: #facc15;}

        /* HEADER KANAN ATAS */
        #top-header { position: absolute; right: 40px; top: 30px; z-index: 10; display: flex; align-items: center; justify-content: flex-end; gap: 20px; }
        .th-text { text-align: right; text-shadow: 0 4px 15px rgba(0,0,0,0.9); }
        .th-title { font-size: 55px; font-weight: 900; color: #fff; margin: 0; line-height: 1.1; text-transform: uppercase; letter-spacing: 1px;}
        .th-title span { color: #facc15; }
        .th-sub { font-size: 20px; font-weight: 700; color: #f8fafc; margin: 0; margin-top: 5px; letter-spacing: 1px;}
        .th-logo { width: 90px; height: 90px; background: radial-gradient(circle, #ffffff, #e2e8f0); border-radius: 50%; display: flex; justify-content: center; align-items: center; font-size: 48px; color: #333; box-shadow: 0 10px 25px rgba(0,0,0,0.6);}

        /* BAR TANGGAL */
        #date-bar { position: absolute; right: 0; top: 150px; width: 68%; height: 55px; background: rgba(1, 26, 54, 0.85); border-left: 5px solid #005cba; z-index: 10; display: flex; align-items: center; justify-content: flex-end; padding: 0 40px; font-size: 24px; font-weight: 800; color: #fff; box-shadow: 0 10px 25px rgba(0,0,0,0.4); backdrop-filter: blur(10px); letter-spacing: 1px;}
        #date-bar span.bullet { margin: 0 15px; color: #facc15; }

        /* PILL COUNTDOWN KANAN BAWAH */
        #cd-pill { position: absolute; bottom: 85px; right: 40px; z-index: 10; background: linear-gradient(to right, #ffffff, #f8fafc); border-radius: 40px; padding: 12px 30px 12px 12px; display: flex; align-items: center; gap: 20px; font-size: 34px; font-weight: 900; color: #020617; box-shadow: 0 15px 35px rgba(0,0,0,0.6); }
        .cd-icon-btn { background: linear-gradient(135deg, #024b8f, #011a36); color: white; width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 30px; box-shadow: inset 0 0 10px rgba(0,0,0,0.5);}

        /* TICKER BAR BAWAH */
        #ticker-bar { position: absolute; bottom: 0; width: 100%; height: 60px; background: #000; z-index: 90; display: flex; align-items: center; overflow: hidden; border-top: 3px solid #222;}
        .ticker-wrapper { display: inline-block; white-space: nowrap; padding-left: 100%; font-size: 32px; font-weight: 700; text-transform: uppercase; animation: marquee linear infinite; color: #fff; letter-spacing: 1px;}
        .ticker-sep { color: #facc15; margin: 0 60px; font-size: 26px; vertical-align: middle; }
        @keyframes marquee { 0% { transform: translateX(0); } 100% { transform: translateX(-100%); } }

        /* ========================================== */
        /* ADZAN & IQOMAH OVERLAY                     */
        /* ========================================== */
        #iqomah-overlay { 
            position: fixed; inset: 0; 
            background: #050B14; 
            z-index: 9999999; display: none; flex-direction: column; align-items: center; justify-content: center; 
            text-transform: uppercase; cursor: pointer; 
        }
        .iq-title { 
            font-size: 5rem; font-weight: 900; letter-spacing: 6px; color: #D4AF37; 
            margin-bottom: 20px; text-shadow: 0 0 25px rgba(212, 175, 55, 0.4); text-align:center;
        }
        .iq-timer { 
            font-size: 18rem; font-weight: 900; line-height: 1; color: #fff;
            text-shadow: 0 0 50px rgba(212, 175, 55, 0.8); 
            margin-bottom: 40px; font-variant-numeric: tabular-nums; 
        }
        .iq-msg { 
            font-size: 3.5rem; font-weight: 900; letter-spacing: 3px; 
            background: #D4AF37; color: #000; padding: 25px 60px; border-radius: 50px; 
            box-shadow: 0 15px 40px rgba(212, 175, 55, 0.3); text-align: center; 
        }
        .iq-hint { position: absolute; bottom: 30px; font-size: 14px; color: rgba(255,255,255,0.2); letter-spacing: 2px; }

        /* PIN SECURE OVERLAY */
        #pin-overlay { position: fixed; inset: 0; background: rgba(2, 6, 23, 0.98); z-index: 9999990; display: none; flex-direction: column; align-items: center; justify-content: center; backdrop-filter: blur(20px); transition: opacity 0.4s ease; }
        .pin-box { display: flex; gap: 20px; margin-bottom: 50px; justify-content: center; }
        .pin-dot { width: 35px; height: 35px; border-radius: 50%; border: 4px solid #facc15; transition: all 0.2s ease-out; }
        .pin-dot.filled { background: #facc15; box-shadow: 0 0 20px rgba(250, 204, 21, 0.8); transform: scale(1.15); }
        .numpad { display: grid; grid-template-columns: repeat(3, 1fr); gap: 25px; justify-items: center; }
        .numpad button { width: 110px; height: 110px; border-radius: 50%; background: rgba(255,255,255,0.05); border: 2px solid rgba(250, 204, 21, 0.3); color: white; font-size: 40px; font-weight: 900; cursor: pointer; transition: all 0.2s ease; box-shadow: 0 5px 15px rgba(0,0,0,0.4); display: flex; align-items: center; justify-content: center; }
        .numpad button:active { background: #facc15; color: #000; border-color: #fff; transform: scale(1.08); box-shadow: 0 0 25px rgba(250, 204, 21, 0.6); }
    </style>
</head>
<body>

    <script>
        const CONFIG = {
            // Pengaturan Identitas Masjid
            masjidName: "Masjid Fathan Mubina",
            masjidAddress: "Wisata Kota Tua Jakarta",
            
            // Pengaturan Visual (Wallpaper Masjidil Haram / Ka'bah HD)
            wallpaperUrl: "https://images.unsplash.com/photo-1565557623262-b51c2513a641?q=80&w=1920&auto=format&fit=crop", 
            pinKiosk: "", // Biarkan kosong "" jika tidak ingin pakai PIN
            
            // Pengaturan Teks Berjalan
            runningText: "Selamat Datang di Masjid Fathan Mubina ◆ Luruskan dan rapatkan shaf sebelum sholat dimulai ◆ Harap menonaktifkan handphone saat berada di dalam masjid ◆ Mari tingkatkan infaq dan sedekah kita",
            tickerSpeed: 60, // Sesuai permintaan: 60 Detik
            
            // Pengaturan Lokasi (Untuk sinkronisasi Sholat Otomatis jika terhubung ke internet)
            city: "Depok",
            
            // Pengaturan Jadwal Sholat Mode Offline (Cadangan jika internet putus)
            offlinePrayerTimes: {
                'FAJR': '04:05',     // Shubuh
                'SUNRISE': '05:23',  // Syuruq
                'DHUHR': '11:44',    // Dzuhur / Jumat
                'ASR': '15:07',      // Ashar
                'MAGHRIB': '17:57',  // Maghrib
                'ISHA': '19:11'      // Isya
            },

            // Pengaturan Konten Mading Utama
            playlist: [
                { type: 'text', content: 'JAGA KEBERSIHAN<br>MASJID KITA BERSAMA', duration: 15 }
            ]
        };
    </script>
    <div id="start-overlay">
        <div class="text-[5rem] mb-6" style="animation: floating 3s ease-in-out infinite;">🕌</div>
        <h1 class="text-white text-5xl font-black tracking-widest mb-10 drop-shadow-lg">SISTEM KIOSK MASJID</h1>
        <button onclick="startKioskMode()" class="btn-start-fs">MULAI TAYANG</button>
        <p class="text-slate-400 mt-8 text-sm font-bold tracking-widest uppercase">Klik tombol di atas untuk masuk ke mode layar penuh.</p>
    </div>

    <div id="kiosk-canvas">
        
        <div id="pin-overlay">
            <div class="pin-container">
                <h1 class="text-5xl font-black mb-4 tracking-widest text-[#facc15] uppercase drop-shadow-lg text-center" style="font-size:70px;">KEAMANAN KIOSK</h1>
                <p class="text-slate-300 mb-8 font-bold text-xl uppercase tracking-widest text-center" style="font-size:30px;">Masukkan 6 Digit PIN</p>
                <div class="pin-box" id="pin-dots"><div class="pin-dot"></div><div class="pin-dot"></div><div class="pin-dot"></div><div class="pin-dot"></div><div class="pin-dot"></div><div class="pin-dot"></div></div>
                <div class="numpad">
                    <button onclick="pressPin(1)">1</button><button onclick="pressPin(2)">2</button><button onclick="pressPin(3)">3</button>
                    <button onclick="pressPin(4)">4</button><button onclick="pressPin(5)">5</button><button onclick="pressPin(6)">6</button>
                    <button onclick="pressPin(7)">7</button><button onclick="pressPin(8)">8</button><button onclick="pressPin(9)">9</button>
                    <button onclick="clearPin()" style="color: #ef4444; border-color: rgba(239,68,68,0.5); font-size:30px;">HAPUS</button>
                    <button onclick="pressPin(0)">0</button>
                    <button onclick="submitPin()" style="background:#facc15; color:#000; border-color:#facc15; font-size:30px;">OK</button>
                </div>
            </div>
        </div>

        <div id="iqomah-overlay" ondblclick="dismissIqomah()">
            <div class="iq-title" id="iq-title">WAKTU SHOLAT</div>
            <div class="iq-timer" id="iq-timer">00:00</div>
            <div class="iq-msg" id="iq-msg">MOHON BERSIAP, IQOMAH SEGERA BERKUMANDANG</div>
            <div class="iq-hint">DBL-CLICK UNTUK SKIP (TESTING)</div>
        </div>

        <div id="mading-layer">
            <div id="mading-display"></div>
        </div>

        <div id="sidebar-left">
            <div class="prayer-row" id="pi-fajr">
                <div class="p-icon">🌅</div>
                <div class="p-info"><div class="p-name">Shubuh</div><div class="p-time" id="p-fajr">--:--</div></div>
            </div>
            <div class="prayer-row" id="pi-sunrise">
                <div class="p-icon">🌤️</div>
                <div class="p-info"><div class="p-name">Syuruq</div><div class="p-time" id="p-sunrise">--:--</div></div>
            </div>
            <div class="prayer-row" id="pi-dhuhr">
                <div class="p-icon">☀️</div>
                <div class="p-info"><div class="p-name" id="p-dhuhr-label">Dzuhur</div><div class="p-time" id="p-dhuhr">--:--</div></div>
            </div>
            <div class="prayer-row" id="pi-asr">
                <div class="p-icon">🌥️</div>
                <div class="p-info"><div class="p-name">Ashar</div><div class="p-time" id="p-asr">--:--</div></div>
            </div>
            <div class="prayer-row" id="pi-maghrib">
                <div class="p-icon">🌇</div>
                <div class="p-info"><div class="p-name">Maghrib</div><div class="p-time" id="p-maghrib">--:--</div></div>
            </div>
            <div class="prayer-row" id="pi-isha">
                <div class="p-icon">🌙</div>
                <div class="p-info"><div class="p-name">Isya</div><div class="p-time" id="p-isha">--:--</div></div>
            </div>
        </div>

        <div id="analog-clock-wrapper">
            <div id="clock-face">
                <div class="clock-center"></div>
                <div class="hand" id="hand-hour"></div>
                <div class="hand" id="hand-min"></div>
                <div class="hand" id="hand-sec"></div>
                <div class="clock-brand">
                    <div class="b-name">MASAJID</div>
                    <div class="b-ver">VERSI 2.0</div>
                </div>
            </div>
        </div>

        <div id="top-header">
            <div class="th-text">
                <h1 class="th-title" id="tv-header-title"><span>Masjid</span> Name</h1>
                <p class="th-sub" id="tv-header-subtitle">Alamat Masjid</p>
            </div>
            <div class="th-logo">🕌</div>
        </div>

        <div id="date-bar">
            <span class="bullet">•</span>
            <span id="full-date-masehi">Jumat 26 Nov 2021</span>
            <span style="margin: 0 10px; color:#cbd5e1;">/</span>
            <span id="full-date-hijri">21 Rabiul Akhir 1443H</span>
        </div>

        <div id="cd-pill">
            <div class="cd-icon-btn">🕒</div>
            <span id="next-prayer-name-cd">Maghrib</span> <span id="next-prayer-countdown">-00:00:00</span>
        </div>

        <div id="ticker-bar">
            <div class="ticker-wrapper" id="ticker-text"></div>
        </div>

    </div> 

    <script>
        // --- 1. INISIALISASI KONFIGURASI ---
        document.getElementById('tv-header-title').innerHTML = `<span>${CONFIG.masjidName.split(' ')[0]}</span> ${CONFIG.masjidName.substring(CONFIG.masjidName.indexOf(' ') + 1)}`;
        document.getElementById('tv-header-subtitle').innerText = CONFIG.masjidAddress;
        document.getElementById('mading-layer').style.backgroundImage = `url('${CONFIG.wallpaperUrl}')`;
        
        let requiredPin = CONFIG.pinKiosk || "";
        let enteredPin = ""; let isScreenUnlocked = (requiredPin === ""); 
        
        if(isScreenUnlocked) {
            document.getElementById('pin-overlay').style.display = 'none';
        }

        const tickerBar = document.getElementById('ticker-bar');
        if (CONFIG.runningText && CONFIG.runningText.trim() !== '') {
            const texts = CONFIG.runningText.split('◆').filter(t => t.trim() !== '');
            document.getElementById('ticker-text').innerHTML = texts.join('<span class="ticker-sep">◆</span>');
            document.getElementById('ticker-text').style.animationDuration = CONFIG.tickerSpeed + 's';
        }

        // --- 2. SISTEM PIN & LAYAR PENUH ---
        function scaleKiosk() {
            const canvas = document.getElementById('kiosk-canvas');
            const winW = window.innerWidth; const winH = window.innerHeight;
            let scale = Math.min(winW / 1920, winH / 1080); 
            canvas.style.transform = `translate(-50%, -50%) scale(${scale})`;
        }
        window.addEventListener('resize', scaleKiosk); scaleKiosk(); 

        function startKioskMode() {
            let elem = document.documentElement;
            if (elem.requestFullscreen) { elem.requestFullscreen(); } else if (elem.webkitRequestFullscreen) { elem.webkitRequestFullscreen(); } 
            document.getElementById('start-overlay').style.display = 'none';
            if(isScreenUnlocked) playNext();
        }

        function pressPin(num) { if(enteredPin.length < 6) { enteredPin += num.toString(); document.querySelectorAll('.pin-dot')[enteredPin.length - 1].classList.add('filled'); } }
        function clearPin() { enteredPin = ""; document.querySelectorAll('.pin-dot').forEach(dot => dot.classList.remove('filled')); }
        function submitPin() {
            if(enteredPin === requiredPin) {
                isScreenUnlocked = true; document.getElementById('pin-overlay').style.opacity = '0';
                setTimeout(() => { document.getElementById('pin-overlay').style.display = 'none'; playNext(); }, 400);
            } else { alert("PIN SALAH!"); clearPin(); }
        }

        // --- 3. MADING PLAYER OFFLINE ---
        let currentIndex = 0; let timerId = null;
        const contentContainer = document.getElementById('mading-display');
        function playNext() {
            if(!isScreenUnlocked || isIqomahActive) return;
            if (CONFIG.playlist.length === 0) { contentContainer.innerHTML = ''; return; }
            if(currentIndex >= CONFIG.playlist.length) currentIndex = 0; 
            const item = CONFIG.playlist[currentIndex];
            
            let htmlContent = '';
            if(item.type === 'text') {
                htmlContent = `<div class="pure-text-display">${item.content}</div>`;
            } else if(item.type === 'image') {
                htmlContent = `<img src="${item.url}" style="width:100%; height:100%; object-fit:contain;">`;
            }
            
            contentContainer.innerHTML = htmlContent;
            currentIndex++;
            timerId = setTimeout(playNext, (item.duration || 10) * 1000);
        }

        // --- 4. JAM ANALOG & JADWAL SHOLAT PINTAR (ADZAN AKTIF) ---
        function initAnalogClockFace() {
            const face = document.getElementById('clock-face');
            for(let i=1; i<=12; i++) {
                let num = document.createElement('div'); num.className = 'clock-num'; num.innerText = i;
                num.style.transform = `rotate(${i*30}deg) translate(0, -165px) rotate(-${i*30}deg)`; face.appendChild(num);
            }
            for(let i=0; i<60; i++) {
                if(i%5 !== 0) { let tick = document.createElement('div'); tick.className = 'clock-tick'; tick.style.transform = `translate(-50%, -50%) rotate(${i*6}deg) translateY(-190px)`; face.appendChild(tick); }
            }
        }
        initAnalogClockFace();

        let currentPrayerTimes = CONFIG.offlinePrayerTimes; 
        let isIqomahActive = false; let iqomahInterval = null; 
        let triggeredToday = {}; // Menyimpan histori trigger agar adzan tidak berulang-ulang

        const hrHand = document.getElementById('hand-hour');
        const minHand = document.getElementById('hand-min');
        const secHand = document.getElementById('hand-sec');

        // FUNGSI NOTIFIKASI ADZAN & IQOMAH (Diperbarui sesuai referensi)
        function triggerIqomah(prayerKey) {
            // Kamus Penamaan Sholat Bahasa Indonesia
            const localNames = { 'FAJR': 'Shubuh', 'DHUHR': 'Dzuhur', 'ASR': 'Ashar', 'MAGHRIB': 'Maghrib', 'ISHA': 'Isya' };
            let prayerName = localNames[prayerKey] || prayerKey;
            
            // Khusus Jumat
            if(prayerKey === 'DHUHR' && new Date().getDay() === 5) prayerName = "Jumat";

            isIqomahActive = true; 
            if(timerId) clearTimeout(timerId); 
            
            const overlay = document.getElementById('iqomah-overlay'); 
            overlay.style.display = 'flex'; 
            document.getElementById('iq-title').innerText = `WAKTU SHOLAT ${prayerName.toUpperCase()}`;
            
            let tl = 10 * 60; // 10 menit hitung mundur
            
            // Set tampilan awal agar tidak kedip
            let m = Math.floor(tl / 60); let s = tl % 60; 
            document.getElementById('iq-timer').innerText = `${String(m).padStart(2,'0')}:${String(s).padStart(2,'0')}`;

            iqomahInterval = setInterval(() => {
                tl--; 
                if (tl > 0) { 
                    let m = Math.floor(tl / 60); let s = tl % 60; 
                    document.getElementById('iq-timer').innerText = `${String(m).padStart(2,'0')}:${String(s).padStart(2,'0')}`; 
                } 
                else if (tl <= 0) { 
                    document.getElementById('iq-timer').innerText = "00:00"; 
                    document.getElementById('iq-msg').innerText = "LURUSKAN DAN RAPATKAN SHAF. SHOLAT BERJAMAAH DIMULAI."; 
                    
                    // Hilang otomatis setelah 3 menit
                    setTimeout(() => { dismissIqomah(); }, 180000); 
                    clearInterval(iqomahInterval);
                }
            }, 1000);
        }

        function dismissIqomah() { 
            if(!isIqomahActive) return; 
            clearInterval(iqomahInterval); 
            document.getElementById('iqomah-overlay').style.display = 'none'; 
            
            // Reset Pesan ke default
            document.getElementById('iq-msg').innerText = "MOHON BERSIAP, IQOMAH SEGERA BERKUMANDANG";
            
            isIqomahActive = false; 
            playNext(); 
        }

        function updateClockAndCountdown() {
            const now = new Date(); 
            const hrs = String(now.getHours()).padStart(2, '0'); 
            const mins = String(now.getMinutes()).padStart(2, '0'); 
            const secs = String(now.getSeconds()).padStart(2, '0');
            const timeStr = `${hrs}:${mins}`; // Contoh: "15:07"
            
            // Animasi Jarum Jam Analog
            const hr = now.getHours(); const min = now.getMinutes(); const sec = now.getSeconds();
            hrHand.style.transform = `translateX(-50%) rotate(${(hr % 12) * 30 + min * 0.5}deg)`;
            minHand.style.transform = `translateX(-50%) rotate(${min * 6 + sec * 0.1}deg)`;
            secHand.style.transform = `translateX(-50%) rotate(${sec * 6}deg)`;

            // Tanggal Masehi
            const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
            const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agt', 'Sep', 'Okt', 'Nov', 'Des'];
            document.getElementById('full-date-masehi').innerText = `${days[now.getDay()]} ${String(now.getDate()).padStart(2,'0')} ${months[now.getMonth()]} ${now.getFullYear()}`;

            const isFriday = now.getDay() === 5;
            document.getElementById('p-dhuhr-label').innerText = isFriday ? "Jumat" : "Dzuhur";

            // LOGIKA PEMICU ADZAN YANG ROBUST
            const todayStr = now.toLocaleDateString();
            for (const [p, t] of Object.entries(currentPrayerTimes)) {
                if(p === 'SUNRISE') continue; // Syuruq tidak diadzani
                // Pemicu Aktif: Tepat pada waktu jam & menit yang sama, dan detik 00, serta belum terpicu hari ini
                if (timeStr === t && secs === '00' && triggeredToday[p] !== todayStr && isScreenUnlocked && !isIqomahActive) { 
                    triggeredToday[p] = todayStr; // Tandai sudah ditrigger hari ini
                    triggerIqomah(p); 
                }
            }

            // Hitung Mundur (Countdown)
            const currentSecs = now.getHours() * 3600 + now.getMinutes() * 60 + now.getSeconds();
            let minDiff = 999999; let nextName = "Shubuh"; let nextPrayerId = "pi-fajr";
            const prayerNames = { 'FAJR': 'Shubuh', 'SUNRISE': 'Syuruq', 'DHUHR': isFriday ? "Jumat" : "Dzuhur", 'ASR': 'Ashar', 'MAGHRIB': 'Maghrib', 'ISHA': 'Isya' };
            const prayerIds = { 'FAJR': 'pi-fajr', 'SUNRISE': 'pi-sunrise', 'DHUHR': 'pi-dhuhr', 'ASR': 'pi-asr', 'MAGHRIB': 'pi-maghrib', 'ISHA': 'pi-isha' };

            for (const [p, t] of Object.entries(currentPrayerTimes)) {
                const [h, m] = t.split(':').map(Number); let pSecs = h * 3600 + m * 60;
                if (pSecs > currentSecs && (pSecs - currentSecs) < minDiff) { minDiff = pSecs - currentSecs; nextName = prayerNames[p]; nextPrayerId = prayerIds[p]; }
            }

            if(minDiff === 999999) { // Reset ke Subuh hari berikutnya
                const [h, m] = currentPrayerTimes['FAJR'].split(':').map(Number);
                minDiff = (24 * 3600 - currentSecs) + (h * 3600 + m * 60);
                nextName = "Shubuh"; nextPrayerId = "pi-fajr";
            }

            // Highlight Sidebar Jadwal dengan Efek Glow
            document.querySelectorAll('.prayer-row').forEach(el => el.classList.remove('next-prayer'));
            const nextEl = document.getElementById(nextPrayerId); if(nextEl) nextEl.classList.add('next-prayer');

            // Format angka Countdown Pill
            let diffH = Math.floor(minDiff / 3600); let diffM = Math.floor((minDiff % 3600) / 60); let diffS = minDiff % 60;
            document.getElementById('next-prayer-name-cd').innerText = nextName;
            document.getElementById('next-prayer-countdown').innerText = `-${String(diffH).padStart(2,'0')}:${String(diffM).padStart(2,'0')}:${String(diffS).padStart(2,'0')}`;
        }
        setInterval(updateClockAndCountdown, 1000);

        // Fetch Data Sholat Online & Konversi Nama Bulan Hijriah Standar Indonesia
        async function fetchPrayerTimes() {
            try {
                const date = new Date();
                const resP = await fetch(`https://api.aladhan.com/v1/calendarByCity?city=${CONFIG.city}&country=Indonesia&method=11&month=${date.getMonth()+1}&year=${date.getFullYear()}`);
                
                if(resP.ok) {
                    const dataP = await resP.json();
                    let todayData = dataP.data.find(d => parseInt(d.date.gregorian.day) === date.getDate());
                    
                    if(todayData) {
                        const cleanTime = (timeStr) => timeStr.split(' ')[0]; 
                        const t = todayData.timings;
                        
                        // Timpa data jadwal dari config offline dengan data API terupdate
                        currentPrayerTimes = { 
                            'FAJR': cleanTime(t.Fajr), 'SUNRISE': cleanTime(t.Sunrise), 
                            'DHUHR': cleanTime(t.Dhuhr), 'ASR': cleanTime(t.Asr), 
                            'MAGHRIB': cleanTime(t.Maghrib), 'ISHA': cleanTime(t.Isha) 
                        };
                        
                        // Penamaan Bulan Hijriah Indonesia Baku
                        const indoHijriMonths = { 
                            1: "Muharram", 2: "Safar", 3: "Rabiul Awal", 4: "Rabiul Akhir", 
                            5: "Jumadil Awal", 6: "Jumadil Akhir", 7: "Rajab", 8: "Sya'ban", 
                            9: "Ramadhan", 10: "Syawal", 11: "Dzulqa'dah", 12: "Dzulhijjah" 
                        };
                        
                        let hijriDay = todayData.date.hijri.day;
                        let hijriMonthNum = todayData.date.hijri.month.number;
                        let hijriYear = todayData.date.hijri.year;
                        let indoMonthName = indoHijriMonths[hijriMonthNum] || todayData.date.hijri.month.en;

                        document.getElementById('full-date-hijri').innerText = `${hijriDay} ${indoMonthName} ${hijriYear}H`;
                    }
                }
            } catch(e) {
                console.log("Internet terputus, menggunakan Jadwal Offline Cadangan.");
            }

            // Perbarui antarmuka jadwal kiri (sidebar)
            ['Fajr', 'Sunrise', 'Dhuhr', 'Asr', 'Maghrib', 'Isha'].forEach(p => { 
                const el = document.getElementById('p-'+p.toLowerCase()); 
                if(el) el.innerText = currentPrayerTimes[p.toUpperCase()]; 
            });
        }
        
        // Panggil saat aplikasi baru dibuka
        fetchPrayerTimes();
        
        // Cek update API Sholat setiap hari (Setiap 1 jam)
        setInterval(fetchPrayerTimes, 3600000); 

    </script>
</body>
</html>