<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Pilih Jenis Pembayaran - Persib Store</title>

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

            padding-bottom: 115px;

        }


        /* =========================
           HEADER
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
           PAYMENT CARDS
        ========================= */

        .cards-wrapper {

            display: flex;

            flex-direction: row;

            justify-content: space-between;

            align-items: stretch;

            width: 100%;

            gap: 8px;

        }


        .payment-card {

            width: 80px;

            height: 205px;

            border: 1px solid #b0b0b0;

            border-radius: 2px;

            padding: 10px 6px;

            display: flex;

            flex-direction: column;

            justify-content: space-between;

            align-items: center;

            background-color: #ffffff;

        }


        /* =========================
           ICON AREA
        ========================= */

        .icon-area {

            width: 100%;

            display: flex;

            justify-content: center;

            align-items: center;

            min-height: 155px;

            margin-bottom: 8px;

        }


        .icon-col {

            display: flex;

            flex-direction: column;

            gap: 8px;

            align-items: center;

        }


        .icon-grid-2x3 {

            display: grid;

            grid-template-columns: repeat(2, 1fr);

            gap: 7px;

            justify-items: center;

            align-items: center;

        }


        .icon-circle {

            width: 32px;

            height: 32px;

            border-radius: 50%;

            border: 1px solid #dcdcdc;

            display: flex;

            justify-content: center;

            align-items: center;

            background-color: #ffffff;

            box-shadow: 0 1px 3px rgba(0,0,0,0.05);

        }


        /* =========================
           CARD BUTTON
        ========================= */

        .card-btn {

            width: 100%;

            height: 30px;

            background-color: #17189c;

            color: #ffffff;

            border: none;

            border-radius: 2px;

            padding: 0 2px;

            font-size: 7px;

            font-weight: 700;

            text-align: center;

            cursor: pointer;

            line-height: 1.2;

        }


        .card-btn:hover {

            background-color: #111277;

        }


        .card-btn:active {

            transform: scale(0.99);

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


        /* =========================
           FOOTER
           SAMA DENGAN
           PAYMENT-LOCATION
        ========================= */

        .payment-footer {

            position: absolute;

            left: 0;

            bottom: 0;

            width: 100%;

            height: 115px;

            border-top: 1px solid #dddddd;

            background: #ffffff;

            display: flex;

            align-items: flex-end;

            justify-content: space-between;

            padding: 0 60px 20px 75px;

        }


        .payment-left {

            position: relative;

            width: 112px;

            height: 58px;

        }


        /* =========================
           TOTEBAG ICON
        ========================= */

        .payment-bag-icon {

            position: absolute;

            left: 0;

            top: 0;

            width: 27px;

            height: 27px;

            display: flex;

            align-items: center;

            justify-content: center;

        }


        .payment-bag-icon svg {

            display: block;

            width: 27px;

            height: 40px;

        }


        /* =========================
           TOTAL
        ========================= */

        .payment-total {

            position: absolute;

            left: 35px;

            top: 7px;

            font-size: 10px;

            font-weight: 700;

        }


        /* =========================
           MULAI DARI AWAL
        ========================= */

        .payment-start {

            position: absolute;

            left: 0;

            bottom: 0;

            width: 112px;

            height: 18px;

            border: 1px solid #d4d4d4;

            background: #ffffff;

            font-size: 7px;

            font-weight: 400;

            color: #333333;

            cursor: pointer;

        }


        .payment-start:hover {

            background: #f7f7f7;

        }


        /* =========================
           LIHAT PESANAN SAYA
        ========================= */

        .payment-order {

            width: 84px;

            height: 20px;

            border: none;

            background: #ffe000;

            font-size: 7px;

            font-weight: 700;

            cursor: pointer;

        }


        .payment-order:hover {

            background: #f5d700;

        }


    </style>

</head>


<body>


<div class="screen">


    <!-- =========================
         HEADER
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

        Pilih jenis pembayaran Anda

    </h1>


    <!-- =========================
         MAIN
    ========================= -->

    <main class="main-container">


        <!-- =========================
             PAYMENT CARDS
        ========================= -->

        <div class="cards-wrapper">


            <!-- =====================
                 CREDIT / DEBIT CARD
            ====================== -->

            <div class="payment-card">


                <div class="icon-area">

                    <div class="icon-col">


                        <!-- MASTERCARD -->

                        <div class="icon-circle">

                            <svg
                                width="28"
                                height="18"
                                viewBox="0 0 36 24"
                            >

                                <circle
                                    cx="13"
                                    cy="12"
                                    r="9"
                                    fill="#EB001B"
                                />

                                <circle
                                    cx="23"
                                    cy="12"
                                    r="9"
                                    fill="#F79E1B"
                                    fill-opacity="0.85"
                                />

                            </svg>

                        </div>


                        <!-- VISA -->

                        <div class="icon-circle">

                            <span
                                style="
                                    font-style: italic;
                                    font-weight: 900;
                                    font-size: 8px;
                                    color: #1a1f71;
                                "
                            >

                                VISA

                            </span>

                        </div>


                        <!-- JCB -->

                        <div class="icon-circle">

                            <div
                                style="
                                    display: flex;
                                    font-size: 7px;
                                    font-weight: 800;
                                    line-height: 1;
                                "
                            >

                                <span
                                    style="
                                        background: #000099;
                                        color: white;
                                        padding: 1px 2px;
                                    "
                                >
                                    J
                                </span>

                                <span
                                    style="
                                        background: #cc0000;
                                        color: white;
                                        padding: 1px 2px;
                                    "
                                >
                                    C
                                </span>

                                <span
                                    style="
                                        background: #008800;
                                        color: white;
                                        padding: 1px 2px;
                                    "
                                >
                                    B
                                </span>

                            </div>

                        </div>


                    </div>

                </div>


                <button
                    class="card-btn"
                    type="button"
                    onclick="selectPayment('Credit/Debit Card')"
                >

                    Credit/Debit<br>
                    Card

                </button>


            </div>


            <!-- =====================
                 VIRTUAL ACCOUNT BANK
            ====================== -->

            <div class="payment-card">


                <div class="icon-area">

                    <div class="icon-grid-2x3">


                        <!-- BCA -->

                        <div class="icon-circle">

                            <span
                                style="
                                    font-weight: 900;
                                    font-size: 7px;
                                    color: #005caa;
                                "
                            >

                                BCA

                            </span>

                        </div>


                        <!-- MANDIRI -->

                        <div class="icon-circle">

                            <span
                                style="
                                    font-weight: 800;
                                    font-size: 6px;
                                    color: #003d79;
                                    font-style: italic;
                                "
                            >

                                mandırı

                            </span>

                        </div>


                        <!-- PERMATA -->

                        <div class="icon-circle">

                            <span
                                style="
                                    font-weight: 800;
                                    font-size: 6px;
                                    color: #82b216;
                                "
                            >

                                wavin

                            </span>

                        </div>


                        <!-- BRI -->

                        <div
                            class="icon-circle"
                            style="background: #00529c;"
                        >

                            <span
                                style="
                                    font-weight: 900;
                                    font-size: 7px;
                                    color: white;
                                "
                            >

                                BRI

                            </span>

                        </div>


                        <!-- BTN -->

                        <div class="icon-circle">

                            <span
                                style="
                                    font-weight: 800;
                                    font-size: 6px;
                                    color: #00427a;
                                "
                            >

                                BTN

                            </span>

                        </div>


                        <!-- BANK -->

                        <div class="icon-circle">

                            <span
                                style="
                                    font-weight: 800;
                                    font-size: 6px;
                                    color: #17189c;
                                "
                            >

                                BANK

                            </span>

                        </div>


                    </div>

                </div>


                <button
                    class="card-btn"
                    type="button"
                    onclick="selectPayment('Virtual Account Bank')"
                >

                    Virtual<br>
                    Account Bank

                </button>


            </div>


            <!-- =====================
                 E-WALLET
            ====================== -->

            <div class="payment-card">


                <div class="icon-area">

                    <div
                        class="icon-grid-2x3"
                        style="
                            grid-template-rows:
                            repeat(2, 1fr);
                        "
                    >


                        <!-- LINK -->

                        <div class="icon-circle">

                            <span
                                style="
                                    font-weight: 800;
                                    font-size: 6px;
                                    color: #00a5d9;
                                "
                            >

                                LINK!

                            </span>

                        </div>


                        <!-- QRIS -->

                        <div class="icon-circle">

                            <span
                                style="
                                    font-weight: 900;
                                    font-size: 7px;
                                    color: black;
                                "
                            >

                                QRIS

                            </span>

                        </div>


                        <!-- SHOPEEPAY -->

                        <div class="icon-circle">

                            <span
                                style="
                                    font-weight: 800;
                                    font-size: 6px;
                                    color: #ee4d2d;
                                "
                            >

                                Shopee

                            </span>

                        </div>


                        <!-- BCA -->

                        <div class="icon-circle">

                            <span
                                style="
                                    font-weight: 900;
                                    font-size: 7px;
                                    color: #005caa;
                                "
                            >

                                BCA

                            </span>

                        </div>


                    </div>

                </div>


                <button
                    class="card-btn"
                    type="button"
                    onclick="selectPayment('E-Wallet')"
                >

                    E-Wallet

                </button>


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


    <!-- =========================
         FOOTER
         PERSIS SEPERTI
         PAYMENT-LOCATION
    ========================= -->

    <div class="payment-footer">


        <div class="payment-left">


            <!-- TOTEBAG -->

            <div class="payment-bag-icon">

                <svg
                    width="27"
                    height="40"
                    viewBox="0 0 27 40"
                    xmlns="http://www.w3.org/2000/svg"
                >

                    <path
                        d="M8 14V9C8 5.7 10.2 3 13.5 3C16.8 3 19 5.7 19 9V14"
                        fill="none"
                        stroke="#1818b4"
                        stroke-width="3"
                        stroke-linecap="round"
                    />

                    <path
                        d="M4 13H23L21 37H6L4 13Z"
                        fill="#1818b4"
                    />

                </svg>

            </div>


            <!-- TOTAL -->

            <div
                class="payment-total"
                id="paymentTotal"
            >

                Rp0

            </div>


            <!-- MULAI DARI AWAL -->

            <button
                class="payment-start"
                type="button"
                onclick="startFromBeginning()"
            >

                Mulai dari awal

            </button>


        </div>


        <!-- LIHAT PESANAN SAYA -->

        <button
            class="payment-order"
            type="button"
            onclick="viewMyOrder()"
        >

            Lihat Pesanan Saya

        </button>


    </div>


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
       HITUNG TOTAL CART
    ========================= */

    function loadPaymentTotal() {

        const savedCart =
            localStorage.getItem('sokCart');


        if (!savedCart) {

            document
                .getElementById('paymentTotal')
                .textContent = 'Rp0';

            return;

        }


        let cart;


        try {

            cart =
                JSON.parse(savedCart);

        } catch (error) {

            document
                .getElementById('paymentTotal')
                .textContent = 'Rp0';

            return;

        }


        if (!Array.isArray(cart)) {

            cart = [cart];

        }


        let grandTotal = 0;


        cart.forEach(function (item) {

            grandTotal +=

                Number(item.price) *

                Number(item.quantity);

        });


        document
            .getElementById('paymentTotal')
            .textContent =
                formatRupiah(grandTotal);

    }


    /* =========================
       PILIH PEMBAYARAN
    ========================= */

    function selectPayment(method) {

        const savedCart =
            localStorage.getItem('sokCart');


        if (!savedCart) {

            alert('Pesanan masih kosong');

            return;

        }


        let cart;


        try {

            cart =
                JSON.parse(savedCart);

        } catch (error) {

            alert('Data pesanan tidak valid');

            return;

        }


        if (!Array.isArray(cart)) {

            cart = [cart];

        }


        if (cart.length === 0) {

            alert('Pesanan masih kosong');

            return;

        }


        let grandTotal = 0;


        cart.forEach(function (item) {

            grandTotal +=

                Number(item.price) *

                Number(item.quantity);

        });


        if (grandTotal <= 0) {

            alert('Total pesanan tidak valid');

            return;

        }


        localStorage.setItem(
            'sokPaymentTotal',
            grandTotal
        );


        localStorage.setItem(
            'sokPaymentMethod',
            method
        );


        window.location.href =
            '/payment-instruction';

    }


    /* =========================
       KEMBALI
    ========================= */

    function goBack() {

        window.location.href =
            '/payment-location';

    }


    /* =========================
       MULAI DARI AWAL
    ========================= */

    function startFromBeginning() {

        localStorage.removeItem(
            'sokCart'
        );


        localStorage.removeItem(
            'sokPaymentTotal'
        );


        localStorage.removeItem(
            'sokPaymentMethod'
        );


        window.location.href =
            '/';

    }


    /* =========================
       LIHAT PESANAN SAYA
    ========================= */

    function viewMyOrder() {

        window.location.href =
            '/cart';

    }


    /* =========================
       LOAD TOTAL
    ========================= */

    loadPaymentTotal();


</script>

@include('products.language-script')
</body>

</html>