<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Menu Ditambahkan - Persib Store</title>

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

        .screen {
            width: 390px;
            height: 844px;
            margin: 0 auto;
            background: #ffffff;
            position: relative;
            overflow: hidden;
        }


        /* =========================
           LOGO PERSIB STORE
        ========================= */

        .logo-area {
            position: absolute;
            top: 73px;
            left: 26px;
        }

        .store-logo {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            object-fit: contain;
            display: block;
        }


        /* =========================
           CONTENT
        ========================= */

        .content {
            width: 100%;
            height: 100%;

            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;

            padding-bottom: 40px;
        }


        /* =========================
           TOTEBAG + CENTANG
        ========================= */

        .success-icon {
            position: relative;

            width: 100px;
            height: 105px;

            display: flex;
            align-items: center;
            justify-content: center;
        }

        .bag {
            width: 72px;
            height: 82px;

            display: block;
        }

        .bag-body {
            fill: #1818b4;
        }

        .bag-handle {
            fill: none;
            stroke: #1818b4;
            stroke-width: 3;
            stroke-linecap: round;
        }


        /* =========================
           CENTANG
        ========================= */

        .check {
            position: absolute;

            right: 0;
            top: 0;

            width: 30px;
            height: 30px;

            border-radius: 50%;

            background: #1818b4;

            display: flex;
            align-items: center;
            justify-content: center;

            color: #ffffff;

            font-size: 17px;
            font-weight: 700;

            transform: scale(0);
            opacity: 0;

            animation:
                checkPop
                0.45s
                ease-out
                0.25s
                forwards;
        }

        @keyframes checkPop {

            0% {
                transform: scale(0);
                opacity: 0;
            }

            60% {
                transform: scale(1.2);
                opacity: 1;
            }

            80% {
                transform: scale(0.9);
            }

            100% {
                transform: scale(1);
                opacity: 1;
            }

        }


        /* =========================
           TEXT
        ========================= */

        .added-title {
            margin-top: 12px;

            font-size: 16px;
            line-height: 18px;

            font-weight: 800;

            text-align: center;
        }

        .added-subtitle {
            margin-top: 2px;

            font-size: 9px;
            line-height: 13px;

            color: #555555;

            text-align: center;
        }


        /* =========================
           TOTAL
        ========================= */

        .total-label {
            margin-top: 25px;

            font-size: 10px;
            line-height: 12px;

            font-weight: 600;

            text-align: center;
        }

        .total-price {
            margin-top: 5px;

            font-size: 14px;
            line-height: 18px;

            font-weight: 700;

            text-align: center;
        }

    </style>

</head>


<body>


<div class="screen">


    <!-- =========================
         LOGO PERSIB STORE
    ========================= -->

    <div class="logo-area">

        <img
            src="/images/products/Logo.png"
            alt="Persib Store"
            class="store-logo"
        >

    </div>


    <!-- =========================
         CONTENT
    ========================= -->

    <div class="content">


        <!-- =========================
             TOTEBAG + CENTANG
        ========================= -->

        <div class="success-icon">


            <svg
                class="bag"
                viewBox="0 0 42 50"
                xmlns="http://www.w3.org/2000/svg">


                <!-- Pegangan totebag -->

                <path
                    class="bag-handle"
                    d="M12 17V11C12 6.8 15.5 3 21 3C26.5 3 30 6.8 30 11V17"
                />


                <!-- Badan totebag -->

                <path
                    class="bag-body"
                    d="M6 16H36L33 47H9L6 16Z"
                />


            </svg>


            <!-- Centang -->

            <div class="check">

                ✓

            </div>


        </div>


        <!-- =========================
             PESAN
        ========================= -->

        <div class="added-title">

            Menu ditambahkan </br>
            dalam pesanan

        </div>



        <!-- =========================
             TOTAL
        ========================= -->

        <div class="total-label">

            Jumlah Total telah diperbaharui

        </div>


        <div
            class="total-price"
            id="totalPrice">

            Rp0

        </div>


    </div>


</div>


<script>


    function formatRupiah(number) {

        return 'Rp' +
            Number(number)
                .toLocaleString('id-ID');

    }


    function loadTotal() {


        const savedCart =
            localStorage.getItem('sokCart');


        if (!savedCart) {

            return;

        }


        let cart =
            JSON.parse(savedCart);


        /*
         * Data lama yang masih berupa
         * satu object tetap didukung
         */

        if (!Array.isArray(cart)) {

            cart = [cart];

        }


        /*
         * Hitung total seluruh produk
         */

        const total =
            cart.reduce(function (sum, item) {

                return sum +
                    (
                        Number(item.price) *
                        Number(item.quantity)
                    );

            }, 0);


        document
            .getElementById('totalPrice')
            .textContent =
                formatRupiah(total);


        /*
         * Setelah 1,5 detik
         * otomatis masuk ke
         * halaman Pesanan Saya
         */

        setTimeout(function () {

            window.location.href =
                '/cart';

        }, 1500);


    }


    loadTotal();


</script>

@include('products.language-script')
</body>

</html>
