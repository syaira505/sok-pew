
<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Cara Penggunaan SOK - Persib Store</title>


    <style>

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }


        body {
            width: 100%;
            min-height: 100vh;

            font-family: Arial, Helvetica, sans-serif;

            background-color: #0d1b2a;

            display: flex;
            justify-content: center;
            align-items: center;

            overflow: hidden;
        }


        /* =========================
           CONTAINER SOK
        ========================= */

        .app-container {
            position: relative;

            width: 390px;
            height: 844px;

            background-color: #ffffff;

            overflow: hidden;
        }


        /* =========================
           HEADER
        ========================= */

        .header {
            width: 390px;
            height: 150px;

            background-color: #0b1a82;

            display: flex;
            flex-direction: column;

            align-items: center;
            justify-content: center;

            padding-top: 8px;
        }


        .logo {
            width: 55px;
            height: 55px;

            border-radius: 50%;

            object-fit: contain;

            background-color: #ffffff;

            margin-bottom: 8px;
        }


        .header-title {
            color: #ffffff;

            font-size: 20px;

            font-weight: 700;

            text-align: center;
        }


        .header-subtitle {
            margin-top: 5px;

            color: #ffffff;

            font-size: 10px;

            opacity: 0.9;

            text-align: center;
        }


        /* =========================
           CONTENT
        ========================= */

        .content {
            width: 390px;

            height: 694px;

            padding: 15px 18px 18px;

            overflow-y: auto;
        }


        .content::-webkit-scrollbar {
            width: 4px;
        }


        .content::-webkit-scrollbar-thumb {
            background-color: #c9c9c9;

            border-radius: 10px;
        }


        /* =========================
           INTRO
        ========================= */

        .intro {
            text-align: center;

            margin-bottom: 15px;
        }


        .intro-title {
            font-size: 17px;

            font-weight: 700;

            color: #1a1a1a;

            margin-bottom: 5px;
        }


        .intro-text {
            color: #777777;

            font-size: 10px;

            line-height: 1.4;
        }


        /* =========================
           STEP
        ========================= */

        .step {
            display: flex;

            gap: 10px;

            width: 100%;

            padding: 11px;

            margin-bottom: 8px;

            border: 1px solid #e5e5e5;

            border-radius: 8px;

            background-color: #ffffff;

            box-shadow:
                0 1px 3px rgba(0,0,0,0.04);
        }


        .step-number {
            flex-shrink: 0;

            width: 30px;
            height: 30px;

            border-radius: 50%;

            background-color: #0b1a82;

            color: #ffffff;

            display: flex;

            align-items: center;
            justify-content: center;

            font-size: 12px;

            font-weight: 700;
        }


        .step-content {
            flex: 1;

            padding-top: 1px;
        }


        .step-title {
            font-size: 12px;

            font-weight: 700;

            color: #222222;

            margin-bottom: 3px;
        }


        .step-text {
            color: #666666;

            font-size: 9px;

            line-height: 1.4;
        }


        /* =========================
           INFORMATION
        ========================= */

        .footer-info {
            margin-top: 10px;

            padding: 11px;

            border-radius: 7px;

            background-color: #f5f7ff;

            text-align: center;

            color: #0b1a82;

            font-size: 9px;

            line-height: 1.4;
        }


        /* =========================
           BACK BUTTON
        ========================= */

        .back-button {
            width: 100%;

            height: 40px;

            margin-top: 10px;

            border: none;

            border-radius: 6px;

            background-color: #ffe000;

            color: #111111;

            font-size: 11px;

            font-weight: 700;

            cursor: pointer;
        }


        .back-button:active {
            transform: scale(0.98);
        }

    </style>

</head>


<body>


<div class="app-container">


    <!-- =========================
         HEADER
    ========================= -->

    <div class="header">


        <img
            src="/images/products/Logo.png"
            alt="Persib Store"
            class="logo"
        >


        <div class="header-title" id="guideHeaderTitle">
            Cara Penggunaan SOK
        </div>


        <div class="header-subtitle" id="guideHeaderSubtitle">
            Self Ordering Kiosk Persib Store
        </div>


    </div>


    <!-- =========================
         CONTENT
    ========================= -->

    <div class="content">


        <!-- INTRO -->

        <div class="intro">


            <div class="intro-title" id="guideIntroTitle">
                Cara Menggunakan SOK
            </div>


            <div class="intro-text" id="guideIntroText">
                Ikuti langkah berikut untuk melakukan
                pemesanan melalui Self Ordering Kiosk
                Persib Store
            </div>


        </div>


        <!-- =========================
             STEP 1
        ========================= -->

        <div class="step">

            <div class="step-number">
                1
            </div>


            <div class="step-content">

                <div class="step-title" id="guideStepTitle1">
                    Pilih Produk
                </div>


                <div class="step-text" id="guideStepText1">
                    Tekan tombol "Mulai Pesanan",
                    kemudian pilih produk yang ingin dibeli
                </div>

            </div>

        </div>


        <!-- =========================
             STEP 2
        ========================= -->

        <div class="step">

            <div class="step-number">
                2
            </div>


            <div class="step-content">

                <div class="step-title" id="guideStepTitle2">
                    Pilih Ukuran dan Jumlah
                </div>


                <div class="step-text" id="guideStepText2">
                    Pilih ukuran produk dan tentukan
                    jumlah produk yang ingin dibeli
                </div>

            </div>

        </div>


        <!-- =========================
             STEP 3
        ========================= -->

        <div class="step">

            <div class="step-number">
                3
            </div>


            <div class="step-content">

                <div class="step-title" id="guideStepTitle3">
                    Periksa Pesanan
                </div>


                <div class="step-text" id="guideStepText3">
                    Periksa kembali produk, ukuran,
                    jumlah, dan total harga sebelum
                    melakukan pembayaran
                </div>

            </div>

        </div>


        <!-- =========================
             STEP 4
        ========================= -->

        <div class="step">

            <div class="step-number">
                4
            </div>


            <div class="step-content">

                <div class="step-title" id="guideStepTitle4">
                    Pilih Pembayaran
                </div>


                <div class="step-text" id="guideStepText4">
                    Pilih lokasi pembayaran sesuai
                    kebutuhan, kemudian pilih metode
                    pembayaran yang tersedia
                </div>

            </div>

        </div>


        <!-- =========================
             STEP 5
        ========================= -->

        <div class="step">

            <div class="step-number">
                5
            </div>


            <div class="step-content">

                <div class="step-title" id="guideStepTitle5">
                    Selesaikan Pembayaran
                </div>


                <div class="step-text" id="guideStepText5">
                    Ikuti instruksi pembayaran yang
                    tampil pada layar Self Ordering Kiosk
                </div>

            </div>

        </div>


        <!-- =========================
             STEP 6
        ========================= -->

        <div class="step">

            <div class="step-number">
                6
            </div>


            <div class="step-content">

                <div class="step-title" id="guideStepTitle6">
                    Simpan Nomor Antrean
                </div>


                <div class="step-text" id="guideStepText6">
                    Setelah pembayaran berhasil,
                    perhatikan nomor antrean dan
                    nomor pesanan Anda
                </div>

            </div>

        </div>


        <!-- =========================
             STEP 7
        ========================= -->

        <div class="step">

            <div class="step-number">
                7
            </div>


            <div class="step-content">

                <div class="step-title" id="guideStepTitle7">
                    Ambil Pesanan
                </div>


                <div class="step-text" id="guideStepText7">
                    Tunggu hingga nomor antrean Anda
                    dipanggil, kemudian ambil pesanan
                    di area pengambilan
                </div>

            </div>

        </div>


        <!-- =========================
             INFO
        ========================= -->

        <div class="footer-info" id="guideFooterInfo">

            Pastikan Anda memeriksa kembali pesanan
            sebelum menyelesaikan pembayaran

        </div>


        <!-- =========================
             BACK
        ========================= -->

        <button
            type="button"
            class="back-button"
            id="guideBackButton"
            onclick="goHome()"
        >
            Kembali ke Beranda
        </button>


    </div>


</div>


<script>

    function goHome() {
        window.location.href = "/";
    }

</script>


@include('products.language-script')

</body>

</html>
