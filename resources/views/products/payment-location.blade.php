<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Payment - Persib Store</title>

    <style>

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #0d1b2a;
            color: #111111;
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
           LOGO
        ========================= */

        .logo-area {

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

        .title {

            margin-top: 23px;

            width: 100%;

            text-align: center;

            font-size: 15px;

            line-height: 19px;

            font-weight: 800;

        }


        /* =========================
           PAYMENT CONTENT
        ========================= */

        .payment-content {

            width: 256px;

            margin: 21px auto 0;

        }


        /* =========================
           BAYAR DI SINI
        ========================= */

        .pay-here {

            width: 256px;

            height: 400px;

            border: 1px solid #c9c9c9;

            background: #ffffff;

            display: flex;

            flex-direction: column;

            align-items: center;

            justify-content: center;

            cursor: pointer;

        }


        .pay-here:hover {

            border-color: #999999;

        }


        .pay-here:active {

            transform: scale(0.99);

        }


        /* =========================
           KIOSK ICON
        ========================= */

        .kiosk-icon {

            width: 64px;

            height: 96px;

            margin-bottom: 18px;

            color: #6b7280;

        }


        .pay-here-text {

            font-size: 10px;

            line-height: 14px;

            font-weight: 700;

            color: #111111;

        }


        /* =========================
           ATAU
        ========================= */

        .or-text {

            width: 100%;

            text-align: center;

            font-size: 8px;

            color: #555555;

            margin: 12px 0;

        }


        /* =========================
           BUTTON
        ========================= */

        .payment-button {

            width: 256px;

            height: 30px;

            border: 1px solid #c9c9c9;

            background: #ffffff;

            font-size: 8px;

            font-weight: 700;

            color: #111111;

            cursor: pointer;

        }


        .payment-button:hover {

            border-color: #999999;

        }


        .payment-button:active {

            transform: scale(0.99);

        }


        /* =========================
           KEMBALI
        ========================= */

        .back-button {

            width: 256px;

            height: 30px;

            margin-top: 10px;

            border: 1px solid #c9c9c9;

            background: #ffffff;

            font-size: 8px;

            font-weight: 700;

            color: #111111;

            cursor: pointer;

        }


        .back-button:hover {

            border-color: #999999;

        }


        /* =========================
           FOOTER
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
         LOGO
    ========================= -->

    <div class="logo-area">

        <img
            src="/images/products/Logo.png"
            alt="Persib Store"
            class="logo"
        >

    </div>


    <!-- =========================
         TITLE
    ========================= -->

    <div class="title" id="paymentLocationTitle">

        Di mana Anda<br>

        ingin membayar

    </div>


    <!-- =========================
         PAYMENT CONTENT
    ========================= -->

    <div class="payment-content">


        <!-- BAYAR DI SINI -->

        <button
            class="pay-here"
            onclick="payHere()"
        >

            <svg
                class="kiosk-icon"
                viewBox="0 0 60 90"
                fill="none"
                xmlns="http://www.w3.org/2000/svg"
            >

                <rect
                    x="5"
                    y="5"
                    width="50"
                    height="65"
                    rx="2"
                    stroke="currentColor"
                    stroke-width="2"
                    fill="none"
                />

                <rect
                    x="11"
                    y="11"
                    width="38"
                    height="42"
                    rx="1"
                    stroke="currentColor"
                    stroke-width="1.5"
                    fill="none"
                />

                <rect
                    x="22"
                    y="22"
                    width="20"
                    height="14"
                    rx="1"
                    stroke="currentColor"
                    stroke-width="1.5"
                    fill="none"
                />

                <rect
                    x="18"
                    y="27"
                    width="20"
                    height="14"
                    rx="1"
                    stroke="currentColor"
                    stroke-width="1.5"
                    fill="white"
                />

                <rect
                    x="12"
                    y="70"
                    width="36"
                    height="8"
                    rx="1"
                    fill="#9ca3af"
                    stroke="currentColor"
                    stroke-width="1.5"
                />

            </svg>


            <span class="pay-here-text">

                Bayar di Sini

            </span>

        </button>


        <!-- ATAU -->

        <div class="or-text">

            Atau

        </div>


        <!-- BAYAR DI KASIR -->

        <button
            class="payment-button"
            onclick="payAtCashier()"
        >

            Bayar di Kasir

        </button>


        <!-- KEMBALI -->

        <button
            class="back-button"
            onclick="goBack()"
        >

            Kembali

        </button>


    </div>


    <!-- =========================
         FOOTER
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


            <!-- TOTAL DINAMIS -->

            <div
                class="payment-total"
                id="paymentTotal"
            >

                Rp0

            </div>


            <!-- MULAI DARI AWAL -->

            <button
                class="payment-start"
                onclick="startFromBeginning()"
            >

                Mulai dari awal

            </button>


        </div>


        <!-- LIHAT PESANAN SAYA -->

        <button
            class="payment-order"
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


        /*
         * Kalau data lama masih berupa object
         * ubah menjadi array
         */

        if (!Array.isArray(cart)) {

            cart = [cart];

        }


        let grandTotal = 0;


        cart.forEach(function (item) {


            const itemTotal =

                Number(item.price) *

                Number(item.quantity);


            grandTotal += itemTotal;


        });


        document
            .getElementById('paymentTotal')
            .textContent =

                formatRupiah(grandTotal);


    }


    /* =========================
       BAYAR DI SINI
    ========================= */

    function payHere() {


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


        /*
         * Simpan total pembayaran
         */

        localStorage.setItem(

            'sokPaymentTotal',

            grandTotal

        );


        /*
         * Lanjut ke metode pembayaran
         */

        window.location.href =
            '/payment-method';


    }


    /* =========================
       BAYAR DI KASIR
    ========================= */

    function payAtCashier() {


        const savedCart =
            localStorage.getItem('sokCart');


        if (!savedCart) {

            alert('Pesanan masih kosong');

            return;

        }


        window.location.href =
            '/queue';


    }


    /* =========================
       KEMBALI
    ========================= */

    function goBack() {

        window.location.href =
            '/cart';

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
       LOAD HALAMAN
    ========================= */

    loadPaymentTotal();


</script>

@include('products.language-script')
</body>

</html>