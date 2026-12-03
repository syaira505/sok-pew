<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Instruksi Pembayaran - Persib Store</title>

    <style>

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            background: #0d1b2a;
            color: #000000;
        }


        /* =========================
           SCREEN
        ========================= */

        .screen {

            width: 390px;
            min-height: 844px;

            margin: 0 auto;

            background: #ffffff;

            position: relative;

        }


        /* =========================
           HEADER / LOGO
        ========================= */

        .header {

            width: 100%;

            padding-top: 73px;
            padding-left: 26px;

        }


        .logo {

            width: 64px;
            height: 64px;

            border-radius: 50%;

            object-fit: contain;

            display: block;

        }


        /* =========================
           TITLE
        ========================= */

        .page-title {

            margin-top: 23px;

            width: 100%;

            text-align: center;

            font-size: 15px;

            line-height: 19px;

            font-weight: 800;

            margin-bottom: 21px;

        }


        /* =========================
           MAIN CONTAINER
        ========================= */

        .main-container {

            width: 256px;

            margin: 0 auto;

        }


        /* =========================
           SELECTED PAYMENT
        ========================= */

        .selected-payment {

            width: 256px;

            min-height: 70px;

            border: 1px solid #b0b0b0;

            border-radius: 2px;

            padding: 12px;

            display: flex;

            align-items: center;

            background-color: #ffffff;

            margin-bottom: 16px;

        }


        .payment-icon {

            width: 40px;

            height: 40px;

            border-radius: 50%;

            border: 1px solid #dcdcdc;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 20px;

            margin-right: 12px;

            flex-shrink: 0;

            background-color: #ffffff;

        }


        .selected-label {

            font-size: 9px;

            color: #777777;

            margin-bottom: 4px;

        }


        .selected-name {

            font-size: 13px;

            font-weight: 700;

        }


        /* =========================
           INSTRUCTION TITLE
        ========================= */

        .instruction-title {

            font-size: 12px;

            font-weight: 700;

            margin-bottom: 10px;

        }


        /* =========================
           INSTRUCTION BOX
        ========================= */

        .instruction-box {

            width: 256px;

            border: 1px solid #dcdcdc;

            border-radius: 2px;

            padding: 14px;

            margin-bottom: 15px;

            background: #ffffff;

        }


        .instruction-step {

            display: flex;

            align-items: flex-start;

            gap: 9px;

            margin-bottom: 13px;

        }


        .instruction-step:last-child {

            margin-bottom: 0;

        }


        .step-number {

            width: 22px;

            height: 22px;

            min-width: 22px;

            border-radius: 50%;

            background: #17189c;

            color: #ffffff;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 9px;

            font-weight: 700;

        }


        .step-text {

            font-size: 9px;

            line-height: 1.5;

            color: #444444;

            padding-top: 2px;

        }


        /* =========================
           TOTAL
        ========================= */

        .total-box {

            width: 256px;

            background: #f7f7f7;

            border-radius: 2px;

            padding: 13px;

        }


        .total-row {

            display: flex;

            justify-content: space-between;

            align-items: center;

        }


        .total-label {

            font-size: 10px;

            color: #555555;

        }


        .total-value {

            font-size: 13px;

            font-weight: 700;

            color: #17189c;

        }


        /* =========================
           KEMBALI
        ========================= */

        .btn-back-wrapper {

            width: 100%;

            display: flex;

            justify-content: center;

            margin-top: 15px;

        }


        .btn-back {

            width: 256px;

            height: 30px;

            background-color: #ffffff;

            border: 1px solid #c9c9c9;

            border-radius: 2px;

            font-size: 8px;

            font-weight: 700;

            color: #111111;

            text-align: center;

            cursor: pointer;

        }


        .btn-back:hover {

            border-color: #999999;

        }


        .btn-back:active {

            transform: scale(0.99);

        }

    </style>

</head>


<body>


<div class="screen">


    <!-- =========================
         HEADER / LOGO
    ========================= -->

    <header class="header">

        <img
            src="/images/products/Logo.png"
            alt="Persib Store"
            class="logo"
        >

    </header>


    <!-- =========================
         TITLE
    ========================= -->

    <h1 class="page-title">

        Instruksi Pembayaran

    </h1>


    <!-- =========================
         MAIN
    ========================= -->

    <main class="main-container">


        <!-- =========================
             SELECTED PAYMENT
        ========================= -->

        <div class="selected-payment">


            <div
                class="payment-icon"
                id="payment-icon"
            >

                💳

            </div>


            <div>

                <div class="selected-label">

                    Metode Pembayaran

                </div>


                <div
                    class="selected-name"
                    id="payment-name"
                >

                    Credit/Debit Card

                </div>

            </div>


        </div>


        <!-- =========================
             INSTRUCTION
        ========================= -->

        <div class="instruction-title">

            Cara Pembayaran

        </div>


        <div
            class="instruction-box"
            id="instruction-box"
        >


            <div class="instruction-step">


                <div class="step-number">

                    1

                </div>


                <div class="step-text">

                    Silakan lakukan pembayaran menggunakan mesin pembayaran yang tersedia

                </div>


            </div>


            <div class="instruction-step">


                <div class="step-number">

                    2

                </div>


                <div class="step-text">

                    Ikuti instruksi pada perangkat pembayaran hingga transaksi berhasil

                </div>


            </div>


            <div class="instruction-step">


                <div class="step-number">

                    3

                </div>


                <div class="step-text">

                    Tunggu hingga pembayaran berhasil dikonfirmasi

                </div>


            </div>


        </div>


        <!-- =========================
             TOTAL PEMBAYARAN
        ========================= -->

        <div class="total-box">


            <div class="total-row">


                <div class="total-label">

                    Total Pembayaran

                </div>


                <div
                    class="total-value"
                    id="total-payment"
                >

                    Rp0

                </div>


            </div>


        </div>


        <!-- =========================
             KEMBALI
        ========================= -->

        <div class="btn-back-wrapper">

            <button
                class="btn-back"
                type="button"
                onclick="goBack()"
            >

                Kembali

            </button>

        </div>


    </main>


</div>


<script>


    /* =========================
       FORMAT RUPIAH
    ========================= */

    function formatRupiah(number) {

        return 'Rp' +
            Number(number)
                .toLocaleString('id-ID');

    }


    /* =========================
       PAYMENT METHOD
    ========================= */

    const method =
        localStorage.getItem('sokPaymentMethod');


    const paymentName =
        document.getElementById('payment-name');


    const paymentIcon =
        document.getElementById('payment-icon');


    const instructionBox =
        document.getElementById('instruction-box');


    if (method) {


        paymentName.textContent =
            method;


        /* =========================
           CREDIT / DEBIT
        ========================= */

        if (method === 'Credit/Debit Card') {


            paymentIcon.textContent =
                '💳';


            instructionBox.innerHTML = `

                <div class="instruction-step">

                    <div class="step-number">
                        1
                    </div>

                    <div class="step-text">
                        Silakan masukkan atau tempelkan kartu Debit/Kredit pada mesin EDC
                    </div>

                </div>


                <div class="instruction-step">

                    <div class="step-number">
                        2
                    </div>

                    <div class="step-text">
                        Ikuti instruksi pada mesin EDC dan masukkan PIN jika diminta
                    </div>

                </div>


                <div class="instruction-step">

                    <div class="step-number">
                        3
                    </div>

                    <div class="step-text">
                        Tunggu hingga transaksi berhasil dan pembayaran dikonfirmasi
                    </div>

                </div>

            `;

        }


        /* =========================
           E-WALLET
        ========================= */

        else if (method === 'E-Wallet') {


            paymentIcon.textContent =
                '📱';


            instructionBox.innerHTML = `

                <div class="instruction-step">

                    <div class="step-number">
                        1
                    </div>

                    <div class="step-text">
                        Buka aplikasi E-Wallet yang ingin digunakan
                    </div>

                </div>


                <div class="instruction-step">

                    <div class="step-number">
                        2
                    </div>

                    <div class="step-text">
                        Pindai QR pembayaran yang tersedia pada layar kiosk
                    </div>

                </div>


                <div class="instruction-step">

                    <div class="step-number">
                        3
                    </div>

                    <div class="step-text">
                        Konfirmasi pembayaran pada aplikasi hingga transaksi berhasil
                    </div>

                </div>

            `;

        }


        /* =========================
           VIRTUAL ACCOUNT
        ========================= */

        else if (method === 'Virtual Account Bank') {


            paymentIcon.textContent =
                '🏦';


            instructionBox.innerHTML = `

                <div class="instruction-step">

                    <div class="step-number">
                        1
                    </div>

                    <div class="step-text">
                        Pilih bank yang ingin digunakan untuk melakukan pembayaran
                    </div>

                </div>


                <div class="instruction-step">

                    <div class="step-number">
                        2
                    </div>

                    <div class="step-text">
                        Masukkan nomor Virtual Account yang ditampilkan pada layar
                    </div>

                </div>


                <div class="instruction-step">

                    <div class="step-number">
                        3
                    </div>

                    <div class="step-text">
                        Konfirmasi pembayaran dan tunggu hingga transaksi berhasil
                    </div>

                </div>

            `;

        }

    }


    /* =========================
       LOAD TOTAL
    ========================= */

    function loadPaymentTotal() {


        let paymentTotal =
            Number(
                localStorage.getItem(
                    'sokPaymentTotal'
                ) || 0
            );


        if (!paymentTotal) {


            const savedCart =
                localStorage.getItem('sokCart');


            if (savedCart) {


                try {


                    let cart =
                        JSON.parse(savedCart);


                    if (!Array.isArray(cart)) {

                        cart = [cart];

                    }


                    cart.forEach(function (item) {


                        paymentTotal +=

                            Number(item.price) *

                            Number(item.quantity);


                    });


                } catch (error) {

                    paymentTotal = 0;

                }

            }

        }


        document
            .getElementById('total-payment')
            .textContent =
                formatRupiah(paymentTotal);

    }


    /* =========================
       KEMBALI
    ========================= */

    function goBack() {

        window.location.href =
            '/payment-method';

    }


    /* =========================
       LOAD
    ========================= */

    loadPaymentTotal();


</script>

@include('products.language-script')
</body>

</html>
