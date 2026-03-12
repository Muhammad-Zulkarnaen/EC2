<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Web Kelompok - Pemrograman Web</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap');
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #0f2027 0%, #203a43 50%, #2c5364 100%);
            min-height: 100vh;
            padding: 20px;
            position: relative;
            overflow-x: hidden;
        }
        
        /* Animated Background Particles */
        body::before,
        body::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            background: rgba(16, 185, 129, 0.1);
            animation: float 20s infinite ease-in-out;
        }
        
        body::before {
            width: 400px;
            height: 400px;
            top: -100px;
            left: -100px;
        }
        
        body::after {
            width: 500px;
            height: 500px;
            bottom: -150px;
            right: -150px;
            animation-delay: -10s;
            background: rgba(5, 150, 105, 0.08);
        }
        
        @keyframes float {
            0%, 100% { transform: translate(0, 0) scale(1); }
            50% { transform: translate(60px, 60px) scale(1.15); }
        }
        
        .container {
            max-width: 1400px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }
        
        /* Header dengan Animasi */
        .header {
            background: linear-gradient(135deg, rgba(5, 150, 105, 0.95) 0%, rgba(16, 185, 129, 0.95) 100%);
            backdrop-filter: blur(15px);
            color: white;
            padding: 60px 40px;
            text-align: center;
            border-radius: 30px;
            margin-bottom: 40px;
            box-shadow: 0 25px 70px rgba(5, 150, 105, 0.4);
            animation: slideDown 0.8s ease-out;
            border: 2px solid rgba(16, 185, 129, 0.3);
        }
        
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .header h1 {
            font-size: 3.5em;
            font-weight: 700;
            margin-bottom: 15px;
            text-shadow: 3px 3px 6px rgba(0, 0, 0, 0.4);
            animation: glow 2s ease-in-out infinite alternate;
        }
        
        @keyframes glow {
            from { text-shadow: 0 0 15px #fff, 0 0 25px #10b981, 0 0 35px #10b981; }
            to { text-shadow: 0 0 25px #fff, 0 0 35px #10b981, 0 0 45px #10b981; }
        }
        
        .header p {
            font-size: 1.4em;
            opacity: 0.95;
            font-weight: 300;
        }
        
        .subtitle {
            display: inline-block;
            background: rgba(255, 255, 255, 0.25);
            padding: 12px 35px;
            border-radius: 50px;
            margin-top: 20px;
            font-size: 1em;
            backdrop-filter: blur(5px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        
        /* Info Section dengan Card Style */
        .info-section {
            background: rgba(255, 255, 255, 0.98);
            padding: 50px 40px;
            border-radius: 30px;
            margin-bottom: 40px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            animation: fadeIn 1s ease-out 0.3s both;
            border: 2px solid rgba(16, 185, 129, 0.2);
        }
        
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .section-title {
            text-align: center;
            color: #059669;
            font-size: 2.5em;
            font-weight: 700;
            margin-bottom: 40px;
            position: relative;
            padding-bottom: 20px;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 120px;
            height: 5px;
            background: linear-gradient(90deg, #059669, #10b981, #34d399);
            border-radius: 3px;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-top: 30px;
        }
        
        .info-item {
            background: linear-gradient(135deg, #f0fdf4 0%, #ffffff 100%);
            padding: 25px 20px;
            border-radius: 18px;
            border-left: 5px solid #10b981;
            box-shadow: 0 5px 20px rgba(16, 185, 129, 0.15);
            transition: all 0.3s ease;
            animation: fadeIn 1s ease-out calc(0.5s + var(--delay)) both;
            text-align: center;
        }
        
        .info-item:nth-child(1) { --delay: 0s; }
        .info-item:nth-child(2) { --delay: 0.1s; }
        .info-item:nth-child(3) { --delay: 0.2s; }
        .info-item:nth-child(4) { --delay: 0.3s; }
        
        .info-item:hover {
            transform: translateY(-10px) scale(1.05);
            box-shadow: 0 20px 40px rgba(16, 185, 129, 0.3);
            border-left-color: #059669;
        }
        
        .info-item .icon {
            font-size: 2.5em;
            margin-bottom: 12px;
            display: block;
        }
        
        .info-item strong {
            color: #059669;
            display: block;
            margin-bottom: 10px;
            font-size: 0.9em;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.8px;
        }
        
        .info-item .info-value {
            color: #1f2937;
            font-size: 1.1em;
            font-weight: 500;
            line-height: 1.5;
            word-wrap: break-word;
        }
        
        /* Members Section */
        .members-section {
            background: rgba(255, 255, 255, 0.98);
            padding: 50px 40px;
            border-radius: 30px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            animation: fadeIn 1s ease-out 0.6s both;
            border: 2px solid rgba(16, 185, 129, 0.2);
        }
        
        .members-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 35px;
            margin-top: 30px;
        }
        
        .member-card {
            background: white;
            border-radius: 25px;
            box-shadow: 0 15px 40px rgba(16, 185, 129, 0.2);
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            animation: fadeIn 1s ease-out calc(0.8s + var(--card-delay)) both;
            border: 2px solid rgba(16, 185, 129, 0.1);
        }
        
        .member-card:nth-child(1) { --card-delay: 0s; }
        .member-card:nth-child(2) { --card-delay: 0.2s; }
        .member-card:nth-child(3) { --card-delay: 0.4s; }
        
        .member-card:hover {
            transform: translateY(-15px) scale(1.03);
            box-shadow: 0 25px 60px rgba(16, 185, 129, 0.4);
            border-color: rgba(16, 185, 129, 0.3);
        }

        .member-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
}
        
        .member-photo {
            width: 100%;
            height: 500px;
            background: linear-gradient(135deg, #059669 0%, #10b981 50%, #34d399 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 5em;
            font-weight: 700;
            position: relative;
            overflow: hidden;
        }
        
        .member-photo::before {
            content: '';
            position: absolute;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, transparent, rgba(255,255,255,0.4), transparent);
            animation: shine 3s infinite;
        }
        
        @keyframes shine {
            0% { transform: translateX(-100%) translateY(-100%) rotate(45deg); }
            100% { transform: translateX(100%) translateY(100%) rotate(45deg); }
        }
        
        .member-photo span {
            position: relative;
            z-index: 1;
            text-shadow: 4px 4px 8px rgba(0, 0, 0, 0.3);
        }
        
        .member-info {
            padding: 30px 25px;
            background: linear-gradient(to bottom, #ffffff 0%, #f0fdf4 100%);
        }
        
        .member-info h3 {
            color: #059669;
            font-size: 1.5em;
            margin-bottom: 20px;
            font-weight: 700;
            text-align: center;
            min-height: 75px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .member-detail {
            margin: 12px 0;
            padding: 14px 16px;
            background: white;
            border-radius: 12px;
            border-left: 4px solid #10b981;
            transition: all 0.3s ease;
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }
        
        .member-detail:hover {
            transform: translateX(8px);
            border-left-color: #059669;
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.2);
        }
        
        .member-detail .detail-icon {
            font-size: 1.3em;
            line-height: 1.5;
            flex-shrink: 0;
            width: 30px;
        }
        
        .member-detail .detail-label {
            color: #059669;
            font-weight: 600;
            font-size: 0.9em;
            white-space: nowrap;
            line-height: 1.5;
            flex-shrink: 0;
            min-width: 90px;
        }
        
        .member-detail .detail-value {
            color: #1f2937;
            font-size: 1em;
            font-weight: 400;
            word-break: break-all;
            line-height: 1.5;
            flex: 1;
        }
        
        /* Footer */
        .footer {
            background: linear-gradient(135deg, rgba(5, 150, 105, 0.95) 0%, rgba(16, 185, 129, 0.95) 100%);
            color: white;
            text-align: center;
            padding: 35px;
            border-radius: 30px;
            margin-top: 40px;
            box-shadow: 0 20px 60px rgba(5, 150, 105, 0.4);
            animation: fadeIn 1s ease-out 1s both;
            border: 2px solid rgba(16, 185, 129, 0.3);
        }
        
        .footer p {
            margin: 10px 0;
            font-size: 1.05em;
            line-height: 1.6;
        }
        
        .footer .heart {
            color: #fca5a5;
            animation: heartbeat 1.5s infinite;
            display: inline-block;
        }
        
        @keyframes heartbeat {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.3); }
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            body {
                padding: 15px;
            }
            
            .header {
                padding: 40px 25px;
            }
            
            .header h1 {
                font-size: 2.2em;
            }
            
            .header p {
                font-size: 1.1em;
            }
            
            .section-title {
                font-size: 2em;
            }
            
            .info-section,
            .members-section {
                padding: 35px 25px;
            }
            
            .info-grid {
                grid-template-columns: 1fr;
                gap: 15px;
            }
            
            .members-grid {
                grid-template-columns: 1fr;
                gap: 25px;
            }
            
            .member-photo {
                height: 250px;
                font-size: 4em;
            }
            
            .member-detail {
                display: flex;
                flex-direction: column;
                gap: 5px;
                align-items: flex-start;
            }
            
            .member-detail .detail-icon {
                display: inline;
            }
            
            .member-detail .detail-label {
                display: inline;
                min-width: auto;
            }
            
            .member-detail .detail-value {
                padding-left: 30px;
                word-break: break-all;
            }
        }
        
        @media (max-width: 480px) {
            .header h1 {
                font-size: 1.8em;
            }
            
            .member-info h3 {
                font-size: 1.3em;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header Section -->
        <div class="header">
            <h1>✨ Hamba Allah ✨</h1>
            <p>Kelompok 3 - Praktikum Pemrograman Web</p>
        </div>
        
        <!-- Info Section -->
        <div class="info-section">
            <h2 class="section-title">📋 Informasi Kelompok</h2>
            <div class="info-grid">
                <div class="info-item">
                    <span class="icon">🏫</span>
                    <strong>Sekolah</strong>
                    <div class="info-value">SMK Telkom Malang</div>
                </div>
                <div class="info-item">
                    <span class="icon">📖</span>
                    <strong>Mata Pelajaran</strong>
                    <div class="info-value">TKJ</div>
                </div>
                <div class="info-item">
                    <span class="icon">🎓</span>
                    <strong>Kelas</strong>
                    <div class="info-value">XI RPL 8</div>
                </div>
                <div class="info-item">
                    <span class="icon">👥</span>
                    <strong>Jumlah Anggota</strong>
                    <div class="info-value">3 Orang</div>
                </div>
            </div>
        </div>
        
        <!-- Members Section -->
        <div class="members-section">
            <h2 class="section-title">👨‍💻 Anggota Kelompok</h2>
            <div class="members-grid">
                <div class="member-card">
                    <div class="member-photo">
                        <img src="images/jasmir.jpeg" alt="Muhammad Zia Jasmir Muhafiz">
                    </div>
                    <div class="member-info">
                        <h3>Muhammad Zia Jasmir Muhafiz</h3>
                        
                        <div class="member-detail">
                            <span class="detail-icon">🔢</span>
                            <span class="detail-label">No. Absen:</span>
                            <span class="detail-value">24</span>
                        </div>
                        
                        <div class="member-detail">
                            <span class="detail-icon">🎓</span>
                            <span class="detail-label">Kelas:</span>
                            <span class="detail-value">XI RPL 8</span>
                        </div>
                    </div>
                </div>
                
                <div class="member-card">
                    <div class="member-photo">
                        <img src="images/zulkar.jpg" alt="Muhammad Zulkarnaen">
                    </div>
                    <div class="member-info">
                        <h3>Muhammad Zulkarnaen</h3>
                        
                        <div class="member-detail">
                            <span class="detail-icon">🔢</span>
                            <span class="detail-label">No. Absen:</span>
                            <span class="detail-value">25</span>
                        </div>
                        
                        <div class="member-detail">
                            <span class="detail-icon">🎓</span>
                            <span class="detail-label">Kelas:</span>
                            <span class="detail-value">XI RPL 8</span>
                        </div>
                    </div>
                </div>
                
                <div class="member-card">
                    <div class="member-photo">
                        <img src="images/rafael.jpg" alt="Rafael Frandhika">
                    </div>
                    <div class="member-info">
                        <h3>Rafael Frandhika</h3>
                        
                        <div class="member-detail">
                            <span class="detail-icon">🔢</span>
                            <span class="detail-label">No. Absen:</span>
                            <span class="detail-value">29</span>
                        </div>
                        
                        <div class="member-detail">
                            <span class="detail-icon">🎓</span>
                            <span class="detail-label">Kelas:</span>
                            <span class="detail-value">XI RPL 8</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Footer -->
        <div class="footer">
            <p>&copy; 2025 - Hamba Allah | SMK Telkom Malang</p>
            <p>Dibuat dengan <span class="heart">❤️</span> menggunakan PHP & CSS</p>
            <p>✨ Praktikum Web Server Dinamis ✨</p>
        </div>
    </div>
</body>
</html>