<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Persib Store - Promo Banner</title>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Arial Black', Impact, sans-serif;
        }

        body {
            background-color: #0d1b2a;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 0;
        }

        /* =========================
           CONTAINER SOK
        ========================= */

        .app-container {
            width: 390px;
            height: 844px;
            background-color: #0b1a82;
            border-radius: 0;
            overflow: hidden;
            box-shadow: none;
        }

        /* =========================
           HERO SLIDER
        ========================= */

        .hero-slider {
            position: relative;
            width: 390px;
            height: 520px;
            overflow: hidden;
            background-color: #002244;
        }

        .slide {
            position: absolute;
            width: 100%;
            height: 100%;
            opacity: 0;
            transition: opacity 0.6s ease-in-out;
        }

        .slide.active {
            opacity: 1;
        }

        .slide img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* =========================
           OVERLAY
        ========================= */

        .overlay-content {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;

            background:
                linear-gradient(
                    180deg,
                    rgba(0, 43, 154, 0.6) 0%,
                    rgba(0, 16, 71, 0.85) 100%
                );

            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;

            padding: 20px 15px 30px;

            text-align: center;
            color: #ffffff;
        }

        .logo-brand {
            font-size: 16px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .logo-brand span {
            display: block;
            font-size: 9px;
            font-family: Arial, sans-serif;
            letter-spacing: 2px;
            opacity: 0.8;
        }

        .title-ready {
            font-size: 28px;
            font-weight: 900;
            letter-spacing: 1px;

            text-shadow:
                0 2px 8px rgba(0,0,0,0.6);

            margin-top: 10px;
        }

        .badge-yellow {
            background-color: #ffea00;
            color: #000;

            font-size: 12px;
            font-family: Arial, sans-serif;
            font-weight: bold;

            padding: 6px 14px;
            border-radius: 4px;
            width: 90%;

            box-shadow:
                0 4px 6px rgba(0,0,0,0.3);
        }

        .title-main {
            font-size: 32px;
            font-weight: 900;
            letter-spacing: 1.5px;

            text-shadow:
                0 3px 10px rgba(0,0,0,0.8);

            margin-bottom: 10px;
        }

        /* =========================
           SLIDER DOTS
        ========================= */

        .slider-dots {
            position: absolute;
            bottom: 10px;
            width: 100%;

            display: flex;
            justify-content: center;

            gap: 8px;
            z-index: 10;
        }

        .dot {
            width: 10px;
            height: 10px;

            background-color:
                rgba(255, 255, 255, 0.5);

            border-radius: 50%;
            cursor: pointer;

            transition:
                all 0.3s ease;
        }

        .dot.active {
            background-color: #ffea00;
            width: 24px;
            border-radius: 10px;
        }

        /* =========================
           BOTTOM PANEL
        ========================= */

        .bottom-panel {
            width: 390px;
            height: 324px;

            background-color: #ffffff;

            padding: 20px 15px;

            display: flex;
            justify-content: space-between;
            align-items: center;

            gap: 15px;
        }

        .panel-left {
            flex: 1;

            display: flex;
            flex-direction: column;
            align-items: center;

            gap: 12px;
        }

        .sundanese-text {
            font-size: 24px;
            font-weight: bold;

            color: #1a1a1a;

            letter-spacing: 2px;
        }

        .btn-yellow {
            display: block;

            width: 100%;

            text-align: center;

            background-color: #ffea00;
            color: #000;

            padding: 10px 0;

            text-decoration: none;

            font-weight: bold;
            font-size: 14px;

            border-radius: 6px;

            box-shadow:
                0 2px 4px rgba(0,0,0,0.15);

            transition:
                transform 0.2s;
        }

        .btn-yellow:active {
            transform: scale(0.98);
        }

        .btn-translate {
            display: flex;

            align-items: center;
            justify-content: center;

            gap: 6px;

            background-color: #ffffff;

            border: 1px solid #ccc;

            padding: 6px 16px;

            border-radius: 4px;

            font-size: 12px;

            cursor: pointer;

            color: #333;
        }

        /* =========================
           PANEL KANAN
        ========================= */

        .panel-right {
            width: 130px;
        }

        .info-card {
            background-color: #ffea00;

            padding: 10px 8px;

            border-radius: 6px;

            text-align: center;
        }

        .card-text {
            font-family: Arial, sans-serif;

            font-size: 9px;

            color: #000;

            font-weight: bold;

            line-height: 1.2;

            margin-bottom: 8px;
        }

        /* =========================
           CHIBI PRABU
        ========================= */

        .mascot-wrapper {
            background-color: #ffffff;

            border-radius: 4px;

            padding: 3px;

            width: 100%;
            height: 96px;

            display: flex;
            align-items: center;
            justify-content: center;

            cursor: pointer;

            overflow: hidden;
        }

        .mascot-img {
            width: 100%;
            height: 100%;

            display: block;

            transition:
                transform 0.2s ease;
        }

        .mascot-wrapper:active .mascot-img {
            transform:
                scale(0.92, 1.08)
                translateY(3px);
        }

        /* =========================
           ANIMASI CHIBI
        ========================= */

        @keyframes gentleBob {
            0%, 100% {
                transform: translateY(0px) rotate(0deg);
            }

            50% {
                transform:
                    translateY(-5px)
                    rotate(1.5deg);
            }
        }

        .floating-head {
            animation:
                gentleBob 3.5s ease-in-out infinite;
            transform-origin: center;
        }

        @keyframes leftEarTwitch {
            0%, 80%, 100% {
                transform: rotate(0deg);
            }

            85% {
                transform: rotate(-8deg);
            }

            90% {
                transform: rotate(4deg);
            }

            95% {
                transform: rotate(-5deg);
            }
        }

        @keyframes rightEarTwitch {
            0%, 75%, 100% {
                transform: rotate(0deg);
            }

            80% {
                transform: rotate(9deg);
            }

            85% {
                transform: rotate(-3deg);
            }

            90% {
                transform: rotate(7deg);
            }
        }

        .left-ear {
            transform-origin: 120px 130px;
            animation:
                leftEarTwitch 4s ease-in-out infinite;
        }

        .right-ear {
            transform-origin: 280px 130px;
            animation:
                rightEarTwitch 4.5s ease-in-out infinite;
        }

        .right-eye-open {
            transform-origin: 260px 200px;

            transition:
                transform 0.12s ease,
                opacity 0.1s ease;

            transform: scaleY(1);
            opacity: 1;
        }

        .right-eye-wink {
            transform-origin: 260px 200px;

            transition:
                transform 0.12s ease,
                opacity 0.1s ease;

            transform: scaleY(0);
            opacity: 0;
        }

        .blush-cheek {
            transition:
                transform 0.3s ease,
                opacity 0.3s ease;

            transform-origin: center;
        }

        .mascot-wrapper.is-winking
        .right-eye-open {
            transform: scaleY(0);
            opacity: 0;
        }

        .mascot-wrapper.is-winking
        .right-eye-wink {
            transform: scaleY(1);
            opacity: 1;
        }

        .mascot-wrapper.is-winking
        .blush-cheek {
            transform: scale(1.25);
            opacity: 0.95;
        }

        /* =========================
           PARTICLE
        ========================= */

        .particle {
            position: fixed;

            pointer-events: none;

            animation:
                popAndFloat
                1.2s
                cubic-bezier(0.25, 1, 0.5, 1)
                forwards;

            z-index: 50;
        }

        @keyframes popAndFloat {

            0% {
                opacity: 1;

                transform:
                    translate(-50%, -50%)
                    scale(0.3)
                    rotate(0deg);
            }

            50% {
                opacity: 1;

                transform:
                    translate(
                        calc(-50% + var(--dx)),
                        calc(-50% + var(--dy))
                    )
                    scale(1.2)
                    rotate(var(--rot));
            }

            100% {
                opacity: 0;

                transform:
                    translate(
                        calc(-50% + var(--dx) * 1.5),
                        calc(-50% + var(--dy) - 50px)
                    )
                    scale(0.8)
                    rotate(
                        calc(var(--rot) * 1.5)
                    );
            }
        }

        /* =========================
           TRANSLATE MODAL
        ========================= */

        .translate-modal {
            position: fixed;

            inset: 0;

            background:
                rgba(11, 19, 41, 0.72);

            backdrop-filter: blur(4px);

            display: none;

            align-items: center;
            justify-content: center;

            padding: 15px;

            z-index: 100;
        }

        .translate-modal.show {
            display: flex;
        }

        .translate-modal-box {
            width: 100%;
            max-width: 360px;

            background-color: #ffffff;

            border-radius: 14px;

            overflow: hidden;

            box-shadow:
                0 15px 45px rgba(0,0,0,0.35);

            animation:
                modalPop 0.25s
                cubic-bezier(0.16, 1, 0.3, 1)
                forwards;
        }

        @keyframes modalPop {

            0% {
                opacity: 0;
                transform:
                    scale(0.95)
                    translateY(10px);
            }

            100% {
                opacity: 1;
                transform:
                    scale(1)
                    translateY(0);
            }
        }

        .translate-modal-header {
            background:
                linear-gradient(
                    90deg,
                    #0b1a82,
                    #1738b5
                );

            color: #ffffff;

            padding: 14px 16px;

            display: flex;

            align-items: center;

            justify-content: space-between;
        }

        .translate-header-left {
            display: flex;

            align-items: center;

            gap: 10px;
        }

        .translate-language-icon {
            width: 32px;
            height: 32px;

            border-radius: 8px;

            background-color:
                rgba(255,255,255,0.12);

            display: flex;

            align-items: center;
            justify-content: center;

            color: #ffea00;

            font-size: 17px;
        }

        .translate-header-title {
            font-family: Arial, sans-serif;

            font-size: 13px;

            font-weight: bold;

            line-height: 1.2;
        }

        .translate-header-subtitle {
            font-family: Arial, sans-serif;

            font-size: 9px;

            color: #c7d2fe;

            margin-top: 2px;
        }

        .translate-close {
            border: none;

            background: transparent;

            color:
                rgba(255,255,255,0.75);

            width: 28px;
            height: 28px;

            border-radius: 50%;

            cursor: pointer;

            font-size: 21px;

            display: flex;

            align-items: center;
            justify-content: center;
        }

        .translate-close:hover {
            color: #ffffff;

            background:
                rgba(255,255,255,0.1);
        }

        .translate-modal-body {
            padding: 16px;
        }

        .translate-original {
            background-color: #f8fafc;

            padding: 13px;

            border-radius: 11px;

            border: 1px solid #e2e8f0;

            text-align: center;

            margin-bottom: 15px;
        }

        .translate-label {
            display: block;

            font-family: Arial, sans-serif;

            font-size: 9px;

            font-weight: bold;

            text-transform: uppercase;

            letter-spacing: 1px;

            color: #94a3b8;

            margin-bottom: 5px;
        }

        .translate-sunda {
            font-family:
                'Noto Sans Sundanese',
                'Segoe UI Historic',
                sans-serif;

            font-size: 24px;

            font-weight: bold;

            color: #0b1a82;

            letter-spacing: 3px;

            margin: 5px 0;
        }

        .translate-latin {
            font-family: Arial, sans-serif;

            font-size: 11px;

            font-weight: 600;

            color: #64748b;
        }

        .translate-latin strong {
            color: #2563eb;
        }

        .translate-target-label {
            font-family: Arial, sans-serif;

            font-size: 9px;

            font-weight: bold;

            text-transform: uppercase;

            letter-spacing: 1px;

            color: #94a3b8;

            display: block;

            margin-bottom: 7px;
        }

        .translate-tabs {
            display: grid;

            grid-template-columns:
                repeat(3, 1fr);

            gap: 5px;

            padding: 4px;

            background-color: #f1f5f9;

            border-radius: 10px;

            border: 1px solid #e2e8f0;

            margin-bottom: 14px;
        }

        .translate-tab {
            border: none;

            background: transparent;

            color: #475569;

            padding: 9px 3px;

            border-radius: 8px;

            cursor: pointer;

            font-family: Arial, sans-serif;

            font-size: 10px;

            font-weight: bold;

            transition: 0.2s ease;

            display: flex;

            align-items: center;

            justify-content: center;

            gap: 4px;
        }

        .translate-tab.active {
            background-color: #2563eb;

            color: #ffffff;

            box-shadow:
                0 2px 5px
                rgba(37,99,235,0.25);
        }

        .translation-result {
            background:
                rgba(255, 247, 237, 0.85);

            padding: 13px;

            border-radius: 11px;

            border: 1px solid #fed7aa;

            margin-bottom: 14px;
        }

        .translation-result-top {
            display: flex;

            align-items: flex-start;

            gap: 9px;
        }

        .translation-flag {
            color: #d97706;

            font-size: 14px;

            margin-top: 2px;
        }

        .translation-language-name {
            font-family: Arial, sans-serif;

            font-size: 9px;

            font-weight: bold;

            color: #92400e;

            text-transform: uppercase;

            letter-spacing: 0.7px;

            display: block;
        }

        .translation-text {
            font-family: Arial, sans-serif;

            font-size: 14px;

            font-weight: 900;

            color: #0f172a;

            margin-top: 2px;

        }

        .translation-context {
            border-top:
                1px solid
                rgba(251,191,36,0.25);

            margin-top: 10px;

            padding-top: 9px;
        }

        .translation-context-title {
            font-family: Arial, sans-serif;

            font-size: 9px;

            font-weight: bold;

            color: #94a3b8;

            text-transform: uppercase;

            letter-spacing: 0.7px;

            display: block;
        }

        .translation-context-text {
            font-family: Arial, sans-serif;

            font-size: 10px;

            color: #475569;

            line-height: 1.5;

            margin-top: 2px;
        }

        .translate-understood {
            width: 100%;

            border: none;

            background-color: #2563eb;

            color: #ffffff;

            font-family: Arial, sans-serif;

            font-size: 11px;

            font-weight: bold;

            padding: 10px;

            border-radius: 10px;

            cursor: pointer;

            box-shadow:
                0 3px 8px
                rgba(37,99,235,0.25);

            transition:
                transform 0.2s ease,
                background-color 0.2s ease;
        }

        .translate-understood:hover {
            background-color: #1d4ed8;
        }

        .translate-understood:active {
            transform: scale(0.98);
        }

    </style>

</head>


<body>


<div class="app-container">


    <!-- =========================
         SLIDER PROMO
    ========================= -->

    <div class="hero-slider">


       <!-- SLIDE 1 -->
<div class="slide active">

    <img
        src="/images/products/i1.jpeg"
        alt="Promo 1"
    >

    ...
</div>


<!-- SLIDE 2 -->
<div class="slide">

    <img
        src="/images/products/i2.jpeg"
        alt="Promo 2"
    >

    ...
</div>


<!-- SLIDE 3 -->
<div class="slide">

    <img
        src="/images/products/i3.jpeg"
        alt="Promo 3"
    >

    ...
</div>


        <!-- DOT -->

        <div class="slider-dots">

            <span
                class="dot active"
                onclick="currentSlide(0)"
            ></span>

            <span
                class="dot"
                onclick="currentSlide(1)"
            ></span>

            <span
                class="dot"
                onclick="currentSlide(2)"
            ></span>

        </div>

    </div>


    <!-- =========================
         PANEL BAWAH
    ========================= -->

    <div class="bottom-panel">


        <!-- KIRI -->

        <div class="panel-left">


            <div class="sundanese-text">
                ᮘᮔ᮪ᮓᮥᮀ ᮏᮥᮃᮛ
            </div>


            <a
                href="/products"
                class="btn-yellow"
            >
                Mulai Pesanan
            </a>


            <button
                class="btn-translate"
                onclick="translatePage()"
            >

                <svg
                    width="16"
                    height="16"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                >

                    <path
                        d="M5 8l6 6M4 14e1 1 0 001 1h10M2 5h12M9 2v3M20 19l-5-10-5 10M12 15h6"
                    />

                </svg>

                Translate

            </button>

        </div>


        <!-- KANAN -->

        <div class="panel-right">

            <div class="info-card">


                <p class="card-text">
                    Ketuk gambar dibawah ini melihat petunjuk penggunaan
                </p>


                <!-- CHIBI PRABU -->

                <div
                    id="mascotBox"
                    class="mascot-wrapper"
                    onclick="openGuide()"
                >

                    <svg
                        class="mascot-img floating-head"
                        viewBox="0 0 400 400"
                        fill="none"
                        xmlns="http://www.w3.org/2000/svg"
                    >

                        <defs>

                            <linearGradient
                                id="chibiFur"
                                x1="200"
                                y1="60"
                                x2="200"
                                y2="340"
                                gradientUnits="userSpaceOnUse"
                            >

                                <stop
                                    offset="0%"
                                    stop-color="#FFC837"
                                />

                                <stop
                                    offset="100%"
                                    stop-color="#FF8008"
                                />

                            </linearGradient>


                            <radialGradient
                                id="blushGlow"
                                cx="50%"
                                cy="50%"
                                r="50%"
                            >

                                <stop
                                    offset="0%"
                                    stop-color="#FF4B72"
                                    stop-opacity="0.6"
                                />

                                <stop
                                    offset="100%"
                                    stop-color="#FF4B72"
                                    stop-opacity="0"
                                />

                            </radialGradient>


                            <linearGradient
                                id="eyeIris"
                                x1="0"
                                y1="0"
                                x2="0"
                                y2="1"
                            >

                                <stop
                                    offset="0%"
                                    stop-color="#FFE600"
                                />

                                <stop
                                    offset="100%"
                                    stop-color="#D97706"
                                />

                            </linearGradient>


                            <linearGradient
                                id="persibBlue"
                                x1="0"
                                y1="0"
                                x2="1"
                                y2="0"
                            >

                                <stop
                                    offset="0%"
                                    stop-color="#1D4ED8"
                                />

                                <stop
                                    offset="50%"
                                    stop-color="#2563EB"
                                />

                                <stop
                                    offset="100%"
                                    stop-color="#1E40AF"
                                />

                            </linearGradient>

                        </defs>


                        <!-- TELINGA KIRI -->

                        <g class="left-ear">

                            <path
                                d="M 85 135 C 45 75, 125 45, 145 95 Z"
                                fill="url(#chibiFur)"
                                stroke="#A75D00"
                                stroke-width="4"
                            />

                            <path
                                d="M 98 125 C 70 85, 120 65, 133 98 Z"
                                fill="#FFEBE0"
                            />

                        </g>


                        <!-- TELINGA KANAN -->

                        <g class="right-ear">

                            <path
                                d="M 315 135 C 355 75, 275 45, 255 95 Z"
                                fill="url(#chibiFur)"
                                stroke="#A75D00"
                                stroke-width="4"
                            />

                            <path
                                d="M 302 125 C 330 85, 280 65, 267 98 Z"
                                fill="#FFEBE0"
                            />

                        </g>


                        <!-- KEPALA -->

                        <path
                            d="M 90 190 C 70 270, 110 340, 200 345 C 290 340, 330 270, 310 190 C 295 110, 105 110, 90 190 Z"
                            fill="url(#chibiFur)"
                        />


                        <!-- HEADBAND PERSIB -->

                        <path
                            d="M 100 148 C 160 135, 240 135, 300 148 C 308 165, 298 178, 295 178 C 240 162, 160 162, 105 178 C 102 178, 92 165, 100 148 Z"
                            fill="url(#persibBlue)"
                        />


                        <!-- ICON -->

                        <circle
                            cx="200"
                            cy="155"
                            r="9"
                            fill="#FACC15"
                        />

                        <path
                            d="M 200 149 L 202 153 L 206 154 L 203 157 L 204 161 L 200 159 L 196 161 L 197 157 L 194 154 L 198 153 Z"
                            fill="#1E3A8A"
                        />


                        <!-- RAMBUT -->

                        <path
                            d="M 185 102 C 180 65, 200 50, 200 50 C 200 50, 220 65, 215 102 Z"
                            fill="url(#chibiFur)"
                            stroke="#B86600"
                            stroke-width="3"
                        />

                        <path
                            d="M 193 92 C 190 68, 205 58, 205 58 C 205 58, 218 68, 213 92 Z"
                            fill="#FFE082"
                        />


                        <!-- STRIPE DAHI -->

                        <path
                            d="M 192 110 L 208 110 L 204 135 L 196 135 Z"
                            fill="#1E1E1E"
                        />


                        <!-- STRIPE KIRI -->

                        <path
                            d="M 140 130 C 158 132, 170 140, 175 144 C 165 145, 148 142, 135 136 Z"
                            fill="#1E1E1E"
                        />


                        <!-- STRIPE KANAN -->

                        <path
                            d="M 260 130 C 242 132, 230 140, 225 144 C 235 145, 252 142, 265 136 Z"
                            fill="#1E1E1E"
                        />


                        <!-- BULU PIPI -->

                        <path
                            d="M 85 220 L 58 240 L 82 255 L 60 275 L 95 285 Z"
                            fill="url(#chibiFur)"
                        />

                        <path
                            d="M 315 220 L 342 240 L 318 255 L 340 275 L 305 285 Z"
                            fill="url(#chibiFur)"
                        />


                        <!-- STRIPE PIPI -->

                        <path
                            d="M 90 230 L 120 233 L 95 244 Z"
                            fill="#1E1E1E"
                        />

                        <path
                            d="M 86 255 L 115 258 L 90 268 Z"
                            fill="#1E1E1E"
                        />

                        <path
                            d="M 310 230 L 280 233 L 305 244 Z"
                            fill="#1E1E1E"
                        />

                        <path
                            d="M 314 255 L 285 258 L 310 268 Z"
                            fill="#1E1E1E"
                        />


                        <!-- MONCONG PUTIH -->

                        <path
                            d="M 135 245 C 135 195, 265 195, 265 245 C 265 295, 235 330, 200 330 C 165 330, 135 295, 135 245 Z"
                            fill="#FFFFFF"
                        />


                        <!-- BLUSH -->

                        <ellipse
                            class="blush-cheek"
                            cx="138"
                            cy="242"
                            rx="18"
                            ry="12"
                            fill="url(#blushGlow)"
                        />

                        <ellipse
                            class="blush-cheek"
                            cx="262"
                            cy="242"
                            rx="18"
                            ry="12"
                            fill="url(#blushGlow)"
                        />


                        <!-- MATA KIRI -->

                        <g>

                            <ellipse
                                cx="140"
                                cy="200"
                                rx="22"
                                ry="26"
                                fill="#1E1E1E"
                            />

                            <ellipse
                                cx="140"
                                cy="199"
                                rx="19"
                                ry="23"
                                fill="url(#eyeIris)"
                            />

                            <ellipse
                                cx="140"
                                cy="199"
                                rx="11"
                                ry="15"
                                fill="#111111"
                            />

                            <circle
                                cx="133"
                                cy="188"
                                r="7"
                                fill="#FFFFFF"
                            />

                            <circle
                                cx="147"
                                cy="208"
                                r="3.5"
                                fill="#FFFFFF"
                            />

                        </g>


                        <!-- MATA KANAN -->

                        <g>

                            <g class="right-eye-open">

                                <ellipse
                                    cx="260"
                                    cy="200"
                                    rx="22"
                                    ry="26"
                                    fill="#1E1E1E"
                                />

                                <ellipse
                                    cx="260"
                                    cy="199"
                                    rx="19"
                                    ry="23"
                                    fill="url(#eyeIris)"
                                />

                                <ellipse
                                    cx="260"
                                    cy="199"
                                    rx="11"
                                    ry="15"
                                    fill="#111111"
                                />

                                <circle
                                    cx="253"
                                    cy="188"
                                    r="7"
                                    fill="#FFFFFF"
                                />

                                <circle
                                    cx="267"
                                    cy="208"
                                    r="3.5"
                                    fill="#FFFFFF"
                                />

                            </g>


                            <g class="right-eye-wink">

                                <path
                                    d="M 235 200 Q 260 228 285 200"
                                    stroke="#1A1A1A"
                                    stroke-width="8"
                                    stroke-linecap="round"
                                    fill="none"
                                />

                                <path
                                    d="M 278 206 L 290 214"
                                    stroke="#1A1A1A"
                                    stroke-width="5"
                                    stroke-linecap="round"
                                />

                            </g>

                        </g>


                        <!-- ALIS -->

                        <path
                            d="M 122 168 Q 140 156 158 168"
                            stroke="#1E1E1E"
                            stroke-width="5"
                            stroke-linecap="round"
                            fill="none"
                        />

                        <path
                            d="M 242 168 Q 260 156 278 168"
                            stroke="#1E1E1E"
                            stroke-width="5"
                            stroke-linecap="round"
                            fill="none"
                        />


                        <!-- HIDUNG -->

                        <path
                            d="M 188 228 C 188 222, 212 222, 212 228 C 212 238, 203 246, 200 246 C 197 246, 188 238, 188 228 Z"
                            fill="#2D2D2D"
                        />

                        <ellipse
                            cx="196"
                            cy="226"
                            rx="3"
                            ry="1.5"
                            fill="#FFFFFF"
                            opacity="0.6"
                        />


                        <!-- MULUT -->

                        <path
                            class="mouth-smile"
                            d="M 185 248 Q 200 262 215 248"
                            stroke="#2D2D2D"
                            stroke-width="4.5"
                            stroke-linecap="round"
                            fill="none"
                        />

                    </svg>

                </div>

            </div>

        </div>


    </div>


</div>


<!-- =========================
     TRANSLATE MODAL
========================= -->

<div
    id="translateModal"
    class="translate-modal"
    onclick="closeTranslateFromOutside(event)"
>

    <div
        class="translate-modal-box"
        onclick="event.stopPropagation()"
    >

        <!-- MODAL HEADER -->

        <div class="translate-modal-header">

            <div class="translate-header-left">

                <div class="translate-language-icon">

                    <span>文</span>

                </div>

                <div>

                    <div class="translate-header-title">
                        Pilih Terjemahan Bahasa
                    </div>

                    <div class="translate-header-subtitle">
                        Terjemahan Teks Aksara Sunda
                    </div>

                </div>

            </div>


            <button
                class="translate-close"
                onclick="closeTranslateModal()"
                aria-label="Tutup"
            >
                ×
            </button>

        </div>


        <!-- MODAL BODY -->

        <div class="translate-modal-body">


            <!-- TEKS ASLI -->

            <div class="translate-original">

                <span class="translate-label">
                    Teks Aksara Sunda (Asli)
                </span>

                <p class="translate-sunda">
                    ᮃᮄᮀ ᮙᮃᮀᮀ
                </p>

                <span class="translate-latin">
                    Latin:
                    <strong>Aing Maung</strong>
                </span>

            </div>


            <!-- PILIH BAHASA -->

            <span class="translate-target-label">
                Pilih Bahasa Tujuan:
            </span>


            <div class="translate-tabs">


                <button
                    id="tab-id"
                    class="translate-tab active"
                    onclick="selectTranslateLanguage('id')"
                >
                    <span>🇮🇩</span>
                    Indo
                </button>


                <button
                    id="tab-su"
                    class="translate-tab"
                    onclick="selectTranslateLanguage('su')"
                >
                    <span>🐆</span>
                    Sunda
                </button>


                <button
                    id="tab-en"
                    class="translate-tab"
                    onclick="selectTranslateLanguage('en')"
                >
                    <span>🇬🇧</span>
                    English
                </button>
                

            </div>


            <!-- HASIL TERJEMAHAN -->

            <div class="translation-result">


                <div class="translation-result-top">

                    <div
                        id="translationFlag"
                        class="translation-flag"
                    >
                        🇮🇩
                    </div>


                    <div>

                        <span
                            id="translationLanguageName"
                            class="translation-language-name"
                        >
                            Bahasa Indonesia
                        </span>


                        <p
                            id="translationText"
                            class="translation-text"
                        >
                            "Saya Harimau"
                        </p>

                    </div>

                </div>


                <div class="translation-context">

                    <span class="translation-context-title">
                        Konteks & Makna:
                    </span>


                    <p
                        id="translationContext"
                        class="translation-context-text"
                    >
                        Slogan keberanian khas PERSIB Bandung yang melambangkan semangat pantang menyerah bak harimau (Maung Bandung).
                    </p>

                </div>


            </div>


            <!-- TOMBOL TUTUP -->

            <button
                class="translate-understood"
                onclick="closeTranslateModal()"
            >
                Mengerti & Tutup
            </button>


        </div>

    </div>

</div>


<script>


    /* =========================
       OPEN GUIDE
    ========================= */

    function openGuide() {

        const mascotBox =
            document.getElementById("mascotBox");

        mascotBox.classList.add(
            "is-winking"
        );


        /*
         * Efek particle
         */

        createParticleBurst(
            mascotBox.getBoundingClientRect().left +
            mascotBox.offsetWidth / 2,

            mascotBox.getBoundingClientRect().top +
            mascotBox.offsetHeight / 2
        );


        /*
         * Setelah animasi selesai,
         * buka halaman panduan
         */

        setTimeout(
            () => {

                window.location.href =
                    "/panduan";

            },
            650
        );

    }


    /* =========================
       SLIDER
    ========================= */

    let slideIndex = 0;

    const slides =
        document.querySelectorAll(".slide");

    const dots =
        document.querySelectorAll(".dot");


    function showSlide(index) {

        if (index >= slides.length) {

            slideIndex = 0;

        }

        if (index < 0) {

            slideIndex =
                slides.length - 1;

        }


        slides.forEach(
            (slide) =>
                slide.classList.remove("active")
        );


        dots.forEach(
            (dot) =>
                dot.classList.remove("active")
        );


        slides[
            slideIndex
        ].classList.add("active");


        dots[
            slideIndex
        ].classList.add("active");

    }


    function currentSlide(index) {

        slideIndex = index;

        showSlide(
            slideIndex
        );

    }


    setInterval(
        () => {

            slideIndex++;

            showSlide(
                slideIndex
            );

        },
        4000
    );


    /* =========================
       TRANSLATE MODAL
    ========================= */

    const translateData = {

        id: {

            flag: "🇮🇩",

            name: "Bahasa Indonesia",

            text: '"Saya Harimau"',

            context:
                "Slogan keberanian khas PERSIB Bandung yang melambangkan semangat pantang menyerah bak harimau (Maung Bandung)."

        },

        su: {

            flag: "🐆",

            name: "Bahasa Sunda (Lemes / Basa Loma)",

            text: '"Kuring / Aing Maung"',

            context:
                "Kosa kata 'Aing' mangrupa basa loma/kasar dina basa Sunda pikeun negaskeun jati diri jeung kawani siga maung."

        },

        en: {

            flag: "🇬🇧",

            name: "English Translation",

            text: '"I am a Tiger"',

            context:
                "An iconic chant and tagline representing the fierce spirit and pride of PERSIB Bandung, comparing the team's grit to a tiger."

        }

    };


    function translatePage() {

        const modal =
            document.getElementById(
                "translateModal"
            );

        modal.classList.add(
            "show"
        );


        const currentLanguage =
            localStorage.getItem(
                "sokLanguage"
            ) || "id";


        switchTranslateLanguage(
            currentLanguage
        );

    }


    /* =========================
       SIMPAN BAHASA YANG DIPILIH
    ========================= */

    function selectTranslateLanguage(lang) {
    // Perbarui hasil terjemahan di modal
    switchTranslateLanguage(lang);

    // Simpan bahasa yang dipilih
    localStorage.setItem("sokLanguage", lang);

    // Terapkan bahasa ke halaman Home
    if (typeof applySelectedSokLanguage === "function") {
        applySelectedSokLanguage(lang);
    } else if (typeof applySokLanguage === "function") {
        applySokLanguage(lang);
    }
}


    function closeTranslateModal() {
    const modal = document.getElementById("translateModal");

    modal.classList.remove("show");

    const selectedLanguage =
        localStorage.getItem("sokLanguage") || "id";

    if (typeof applySelectedSokLanguage === "function") {
        applySelectedSokLanguage(selectedLanguage);
    } else if (typeof applySokLanguage === "function") {
        applySokLanguage(selectedLanguage);
    }
}


    function closeTranslateFromOutside(event) {

        if (
            event.target.id ===
            "translateModal"
        ) {

            closeTranslateModal();

        }

    }


    function switchTranslateLanguage(lang) {

        const data =
            translateData[lang];


        if (!data) {
            return;
        }


        document.getElementById(
            "translationFlag"
        ).textContent =
            data.flag;


        document.getElementById(
            "translationLanguageName"
        ).textContent =
            data.name;


        document.getElementById(
            "translationText"
        ).textContent =
            data.text;


        document.getElementById(
            "translationContext"
        ).textContent =
            data.context;


        const tabs = [
            "id",
            "su",
            "en"
        ];


        tabs.forEach(
            (key) => {

                const tab =
                    document.getElementById(
                        "tab-" + key
                    );


                if (
                    key === lang
                ) {

                    tab.classList.add(
                        "active"
                    );

                } else {

                    tab.classList.remove(
                        "active"
                    );

                }

            }
        );

    }


    /* =========================
       ESC UNTUK TUTUP MODAL
    ========================= */

    document.addEventListener(
        "keydown",
        function(event) {

            if (
                event.key === "Escape"
            ) {

                closeTranslateModal();

            }

        }
    );


    /* =========================
       PARTICLE CHIBI
    ========================= */

    function createParticleBurst(x, y) {

        const particleCount = 6;

        const symbols = [
            "❤️",
            "⭐",
            "✨",
            "💙",
            "🐾"
        ];


        for (
            let i = 0;
            i < particleCount;
            i++
        ) {

            const particle =
                document.createElement("div");


            particle.className =
                "particle";


            particle.innerText =
                symbols[
                    Math.floor(
                        Math.random() *
                        symbols.length
                    )
                ];


            const angle =
                (
                    Math.PI * 2 * i
                ) /
                particleCount;


            const distance =
                35 +
                Math.random() * 35;


            const dx =
                Math.cos(angle) *
                distance +
                "px";


            const dy =
                Math.sin(angle) *
                distance +
                "px";


            const rot =
                (
                    Math.random() *
                    360 -
                    180
                ) +
                "deg";


            particle.style.left =
                x + "px";


            particle.style.top =
                y + "px";


            particle.style.setProperty(
                "--dx",
                dx
            );


            particle.style.setProperty(
                "--dy",
                dy
            );


            particle.style.setProperty(
                "--rot",
                rot
            );


            particle.style.fontSize =
                (
                    10 +
                    Math.random() * 7
                ) +
                "px";


            document.body.appendChild(
                particle
            );


            setTimeout(
                () => {

                    particle.remove();

                },
                1200
            );

        }

    }

</script>

@include('products.language-script')

</body>

</html>
