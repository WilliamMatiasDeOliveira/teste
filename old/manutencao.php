<!doctype html>
<html lang="pt-BR">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>Site em Manutenção</title>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet" />
        <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }

            body {
                min-height: 100vh;
                background: linear-gradient(135deg, #a36beb 0%, #2563eb 100%);
                display: flex;
                align-items: center;
                justify-content: center;
                font-family: "Poppins", sans-serif;
                padding: 20px;
                position: relative;
                overflow-x: hidden;
            }
            
            @keyframes pulse {
                0%,
                100% {
                    opacity: 0.3;
                    transform: scale(1);
                }
                50% {
                    opacity: 0.6;
                    transform: scale(1.05);
                }
            }

            .card {
                max-width: 620px;
                width: 100%;
                background: rgba(0, 0, 0, 0.55);
                backdrop-filter: blur(16px);
                border-radius: 2rem;
                padding: 2.5rem 2rem;
                text-align: center;
                border: 1px solid rgba(255, 255, 255, 0.25);
                box-shadow: 0 25px 45px rgba(0, 0, 0, 0.4);
            }

            @keyframes fadeInUp {
                from {
                    opacity: 0;
                    transform: translateY(30px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            .robot-wrapper {
                display: flex;
                justify-content: center;
                margin-bottom: 1rem;
                position: relative;
            }

            .robot-svg {
                width: 240px;
                height: auto;
                filter: drop-shadow(0 10px 20px rgba(0, 0, 0, 0.3));
                animation: float 3s ease-in-out infinite;
            }

            @keyframes float {
                0%,
                100% {
                    transform: translateY(0);
                }
                50% {
                    transform: translateY(-8px);
                }
            }

            .loader {
                width: 50px;
                height: 50px;
                margin: 1.5rem auto;
                border: 4px solid rgba(255, 255, 255, 0.2);
                border-top: 4px solid #ffd966;
                border-right: 4px solid #ff6b6b;
                border-radius: 50%;
                animation: spin 0.8s linear infinite;
            }

            @keyframes spin {
                to {
                    transform: rotate(360deg);
                }
            }

            h1 {
                font-size: 2.2rem;
                font-weight: 700;
                background: linear-gradient(135deg, #fff9e6, #ffe5b4);
                background-clip: text;
                -webkit-background-clip: text;
                color: transparent;
                margin-bottom: 0.75rem;
            }

            p {
                color: #f0f0f0;
                font-size: 1rem;
                line-height: 1.5;
                opacity: 0.95;
                max-width: 460px;
                margin: 0 auto;
            }

            .highlight {
                color: #ffd966;
                font-weight: 600;
            }

            .btn-group {
                display: flex;
                gap: 1rem;
                justify-content: center;
                flex-wrap: wrap;
                margin: 2rem 0 1rem;
            }

            .btn {
                padding: 12px 28px;
                border-radius: 40px;
                font-weight: 600;
                font-size: 0.9rem;
                text-decoration: none;
                cursor: pointer;
                transition: all 0.2s ease;
                font-family: "Poppins", sans-serif;
                border: none;
            }

            .btn-primary {
                background: linear-gradient(105deg, #ff6b6b, #dc2626);
                color: white;
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
            }

            .btn-primary:hover {
                transform: translateY(-2px);
                background: linear-gradient(105deg, #ff8787, #ef4444);
                box-shadow: 0 8px 20px rgba(0, 0, 0, 0.35);
            }

            .btn-outline {
                background: rgba(37, 99, 235, 0.3);
                color: #fff;
                border: 1px solid rgba(255, 255, 255, 0.5);
                backdrop-filter: blur(4px);
            }

            .btn-outline:hover {
                background: rgba(37, 99, 235, 0.5);
                transform: translateY(-2px);
                border-color: #ffd966;
            }

            .footer {
                margin-top: 2rem;
                font-size: 0.7rem;
                color: #e0e0e0;
                opacity: 0.7;
                border-top: 1px dashed rgba(255, 255, 255, 0.3);
                padding-top: 1.2rem;
            }

            @keyframes blink {
                0%,
                48%,
                52%,
                100% {
                    transform: scaleY(1);
                }
                50% {
                    transform: scaleY(0.1);
                }
            }

            .eye {
                animation: blink 3.5s infinite;
                transform-origin: center;
            }

            @media (max-width: 520px) {
                .card {
                    padding: 1.5rem;
                }
                h1 {
                    font-size: 1.8rem;
                }
                .robot-svg {
                    width: 190px;
                }
                .btn {
                    padding: 8px 20px;
                    font-size: 0.8rem;
                }
            }
        </style>
    </head>
    <body>
        <div class="card">
            <div class="robot-wrapper">
                <svg class="robot-svg" viewBox="0 0 240 220" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <linearGradient id="bodyGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" stop-color="#FFF8EC" />
                            <stop offset="100%" stop-color="#FFEFD0" />
                        </linearGradient>
                        <linearGradient id="gearGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" stop-color="#FFD966" />
                            <stop offset="100%" stop-color="#FFA500" />
                        </linearGradient>
                        <filter id="shadow" x="-0.2" y="-0.2" width="1.4" height="1.4">
                            <feGaussianBlur in="SourceAlpha" stdDeviation="2" />
                            <feOffset dx="2" dy="2" />
                            <feMerge>
                                <feMergeNode />
                                <feMergeNode in="SourceGraphic" />
                            </feMerge>
                        </filter>
                    </defs>

                    <!-- Corpo do robô -->
                    <rect x="50" y="70" width="130" height="100" rx="24" fill="url(#bodyGrad)" stroke="#FFE1A4" stroke-width="1.5" filter="url(#shadow)" />

                    <!-- Placa frontal decorativa -->
                    <rect x="85" y="110" width="60" height="30" rx="12" fill="#F5D98F" opacity="0.5" />

                    <!-- Olhos com animação de piscar -->
                    <circle class="eye" cx="85" cy="105" r="11" fill="#3C2E24" stroke="#EFC48C" stroke-width="1.2" />
                    <circle class="eye" cx="145" cy="105" r="11" fill="#3C2E24" stroke="#EFC48C" stroke-width="1.2" />
                    <!-- Brilho nos olhos -->
                    <circle cx="82" cy="102" r="2.5" fill="white" />
                    <circle cx="142" cy="102" r="2.5" fill="white" />

                    <!-- Sorriso amigável -->
                    <path d="M95 132 Q115 143 135 132" stroke="#C9812E" stroke-width="3" fill="none" stroke-linecap="round" />

                    <!-- Antena -->
                    <path d="M115 70 L115 48" stroke="#FFF0C0" stroke-width="3.5" stroke-linecap="round" />
                    <circle cx="115" cy="44" r="8" fill="#FFDA88" stroke="#F0B546" stroke-width="1.5" />
                    <circle cx="115" cy="44" r="3" fill="#FFEFBF" />

                    <!-- Braços -->
                    <rect x="20" y="90" width="24" height="60" rx="14" fill="#FFF5E3" stroke="#EBCB94" stroke-width="1.2" filter="url(#shadow)" />
                    <rect x="186" y="90" width="24" height="60" rx="14" fill="#FFF5E3" stroke="#EBCB94" stroke-width="1.2" filter="url(#shadow)" />

                    <!-- Detalhes do corpo -->
                    <rect x="70" y="158" width="90" height="8" rx="4" fill="#D9A44C" opacity="0.6" />
                </svg>
            </div>

            <div class="loader"></div>

            <h1>Em manutenção</h1>
            <p>Estamos <span class="highlight">modernizando nossa estrutura</span> para entregar uma experiência mais rápida e incrível. Em breve estaremos de volta!</p>

            <div class="btn-group">
                <a class="btn btn-primary" id="refreshBtn" href='https://sintiespav.consir.com.br/index.php'>Gerar Contribuição</a>
            </div>

            <div class="footer">© 2026 - Todos os direitos reservados</div>
        </div>
    </body>
</html>
