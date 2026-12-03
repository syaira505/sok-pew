<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Produk - Persib Store</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background: #0d1b2a;
            color: #111111;
        }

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
            border-radius: 100%;
            object-fit: contain;
            display: block;
    
        }


        /* =========================
           JUDUL
        ========================= */

        .title {
            width: 100%;
            text-align: center;
            margin-top: 23px;
            font-size: 15px;
            line-height: 19px;
            font-weight: 800;
        }


        /* =========================
           PRODUK
        ========================= */

        .product-area {
            width: 256px;
            margin: 21px auto 0;
        }

        .product-image-box {
            width: 256px;
            height: 213px;
            border: 1px solid #c9c9c9;
            padding: 8px;
            background: #ffffff;
        }

        .product-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .product-name {
            margin-top: 18px;
            text-align: center;
            font-size: 8px;
            line-height: 10px;
            font-weight: 800;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .price {
            margin-top: 3px;
            text-align: center;

            font-family: Arial, Helvetica, sans-serif;
            font-size: 8px;
            font-weight: 700;
            line-weight: normal;
            color: #111111;
        }

        .Stock {
            margin-top: 3px;
            text-align: center;
            font-size: 7px;
            color: #999999;
        }


        /* =========================
           UKURAN
        ========================= */

        .size-title {
            margin-top: 6px;
            text-align: center;
            font-size: 8px;
            font-weight: 600;
        }

        .sizes {
            margin-top: 6px;

            display: grid;
            grid-template-columns: repeat(3, 39px);
            gap: 10px 8px;

            justify-content: center;
        }

        .size-button {
            width: 39px;
            height: 21px;
            border: 1px solid #bdbdbd;
            background: #eeeeee;
            font-size: 7px;
            cursor: pointer;
        }

        .size-button.active {
            background: #d9d9d9;
            border: 1px solid #333333;
        }


        /* =========================
           JUMLAH
        ========================= */

.quantity {
    width: 203px;
    height: 33px;

    margin-top: 17px;
    margin-left: auto;
    margin-right: auto;

    display: flex;

    border: 1px solid #aaaaaa;
}
        .quantity button {
            width: 37px;
            border: none;
            background: #ffffff;
            font-size: 18px;
            cursor: pointer;
        }

        .quantity-number {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            border-left: 1px solid #aaaaaa;
            border-right: 1px solid #aaaaaa;
            font-size: 8px;
        }


        /* =========================
           TOMBOL
        ========================= */

        .action-buttons {
            width: 256px;
            height: 30px;
            margin-top: 18px;
            display: flex;
        }

        .cancel-button,
        .cart-button {
            height: 30px;
            font-size: 7px;
            cursor: pointer;
        }

        .cancel-button {
            width: 128px;
            background: #ffffff;
            border: 1px solid #999999;
        }

        .cart-button {
            width: 128px;
            background: #ffe500;
            border: 1px solid #d5c000;
        }


        /* =========================
           FOOTER KERANJANG
        ========================= */

        .cart-footer {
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


        /* =========================
           BAGIAN KIRI
        ========================= */

        .cart-left {
            position: relative;

            width: 112px;
            height: 58px;
        }


        /* =========================
           TOTEBAG
        ========================= */

        .bag-icon {
            position: absolute;

            left: 0;
            top: 0;

            width: 27px;
            height: 27px;

            display: flex;
            align-items: center;
            justify-content: center;
        }

        .bag-icon svg {
            display: block;
            width: 27px;
            height: 40px;
        }


        /* =========================
           TOTAL
        ========================= */

        .total {
            position: absolute;

            left: 35px;
            top: 7px;

            font-size: 10px;
            font-weight: 700;
        }


        /* =========================
           MULAI DARI AWAL
        ========================= */

        .start-button {
            position: absolute;

            left: 0;
            bottom: 0;

            width: 112px;
            height: 18px;

            margin:0;

            border: 1px solid #d4d4d4;
            background: #ffffff;

            font-family: Arial,Helvetica, sans-serif;
            font-size: 7px;
            font-weight:400;
            color:#333333;

            cursor: pointer;
        }


        /* =========================
           LIHAT PESANAN
        ========================= */

  .view-order {
    width: 84px;
    height: 20px;

    border: none;
    background: #ffe000;

    font-family: Arial, Helvetica, sans-serif;
    font-size: 7px;
    font-weight: 700;
    color: #111111;

    cursor: pointer;
}

.view-order:hover {
    background: #f3d500;
}

        /* =========================
           MOBILE
        ========================= */

        @media (max-width: 390px) {

            .screen {
                width: 100%;
            }

        }

    </style>
</head>


<body>

<div class="screen">


    <!-- LOGO -->

    <div class="logo-area">

        <img
            src="/images/products/Logo.png"
            alt="Persib Store"
            class="logo"
        >

    </div>


    <!-- JUDUL -->

    <div class="title" id="productTitle">

        PERSIB JERSEY PLAYER ISSUE<br>
        ALTERNATE 2025-2026

    </div>


    <!-- PRODUK -->

    <div class="product-area">

        <div class="product-image-box">

            <img
                id="detailProductImage"
                src="/images/products/player-issue.jpg"
                alt="Persib Jersey Player Issue Alternate 2025-2026"
                class="product-image"
            >

        </div>


        <div
            class="product-name"
            id="detailProductName"
        >

            PERSIB JERSEY PLAYER ISSUE ALTERNATE 2025-2026

        </div>


        <div
            class="price"
            id="detailProductPrice"
        >

            Rp0

        </div>


        <div class="Stock" id="detailProductStock">
    <span data-translate="stok">Stok</span> : 28
</div>


        <!-- UKURAN -->

        <div class="size-title">

            Ukuran

        </div>


        <div class="sizes">

            <button
                class="size-button"
                onclick="selectSize(this)"
            >
                S
            </button>

            <button
                class="size-button"
                onclick="selectSize(this)"
            >
                M
            </button>

            <button
                class="size-button"
                onclick="selectSize(this)"
            >
                L
            </button>

            <button
                class="size-button"
                onclick="selectSize(this)"
            >
                XL
            </button>

            <button
                class="size-button"
                onclick="selectSize(this)"
            >
                2XL
            </button>

            <button
                class="size-button"
                onclick="selectSize(this)"
            >
                3XL
            </button>

        </div>


        <!-- JUMLAH -->

        <div class="quantity">

            <button onclick="decreaseQuantity()">
                −
            </button>

            <div
                class="quantity-number"
                id="quantity"
            >
                1
            </div>

            <button onclick="increaseQuantity()">
                +
            </button>

        </div>


        <!-- BUTTON -->

        <div class="action-buttons">

            <button
                class="cancel-button"
                onclick="window.location.href='/products'"
            >
                Batal
            </button>

            <button
                class="cart-button"
                onclick="addToCart()"
            >
                Tambahkan ke keranjang
            </button>

        </div>

    </div>


    <!-- FOOTER -->

    <div class="cart-footer">


        <div class="cart-left">


            <!-- TOTEBAG -->

            <div class="bag-icon">

                <svg
                    width="27"
                    height="40"
                    viewBox="0 0 27 40"
                    xmlns="http://www.w3.org/2000/svg">

                    <!-- HANDLE -->

                    <path
                        d="M8 14V9C8 5.7 10.2 3 13.5 3C16.8 3 19 5.7 19 9V14"
                        fill="none"
                        stroke="#1818b4"
                        stroke-width="3"
                        stroke-linecap="round"
                    />


                    <!-- BODY -->

                    <path
                        d="M4 13H23L21 37H6L4 13Z"
                        fill="#1818b4"
                    />

                </svg>

            </div>


            <!-- TOTAL -->

            <div class="total" id="detailCartTotal">

                Rp0

            </div>


            <!-- MULAI DARI AWAL -->

            <button
                class="start-button"
                onclick="window.location.href='/'"
            >
                Mulai dari awal
            </button>

        </div>


        <!-- LIHAT PESANAN -->

        <button
            class="view-order"
            onclick="window.location.href='/cart'"
        >
            Lihat Pesanan Saya
        </button>

    </div>

</div>


<script>

    let quantity = 1;


    /* =========================
       LOAD DATA PRODUK
    ========================= */

    function loadProductData() {

        const params =
            new URLSearchParams(window.location.search);


        const productName =
            params.get('name');

        const productImage =
            params.get('image');

        const productPrice =
            params.get('price');


        /* =========================
           GAMBAR
        ========================= */

        if (productImage) {

            document
                .getElementById('detailProductImage')
                .src = productImage;

        }


        /* =========================
           NAMA PRODUK
        ========================= */

        if (productName) {

            document
                .getElementById('productTitle')
                .textContent = productName.toUpperCase();


            document
                .getElementById('detailProductName')
                .textContent = productName.toUpperCase();

        }


        /* =========================
           HARGA
        ========================= */

        if (productPrice) {

            const formattedPrice =
                Number(productPrice)
                    .toLocaleString('id-ID');


            document
                .getElementById('detailProductPrice')
                .textContent =
                'Rp' + formattedPrice;

        }


        /* =========================
           CEK PRODUK TANPA UKURAN
        ========================= */

        const imageUrl =
            productImage || '';

        const noSizeProduct =
            imageUrl.includes('/accessories/') ||
            imageUrl.includes('/Mischief/totebag.webp') ||
            imageUrl.includes('/Kolaborasib/totebagmischief.webp');


        /*
         * Jika Accessories atau Totebag
         * sembunyikan bagian ukuran
         */

        if (noSizeProduct) {

            document
                .querySelector('.size-title')
                .style.display = 'none';


            document
                .querySelector('.sizes')
                .style.display = 'none';

        }

    }


    /* =========================
       UKURAN
    ========================= */

    function selectSize(button) {

        document
            .querySelectorAll('.size-button')
            .forEach(function (item) {

                item.classList.remove('active');

            });

        button.classList.add('active');

    }


    /* =========================
       JUMLAH
    ========================= */

    function increaseQuantity() {

        if (quantity < 32) {

            quantity++;

        }

        document
            .getElementById('quantity')
            .textContent = quantity;

    }


    function decreaseQuantity() {

        if (quantity > 1) {

            quantity--;

        }

        document
            .getElementById('quantity')
            .textContent = quantity;

    }


    /* =========================
       TAMBAHKAN KE KERANJANG
    ========================= */

    function addToCart() {

        const params =
            new URLSearchParams(
                window.location.search
            );


        const productName =
            params.get('name');

        const productImage =
            params.get('image');

        const productPrice =
            params.get('price');


        /* =========================
           CEK PRODUK TANPA UKURAN
        ========================= */

        const imageUrl =
            productImage || '';

        const noSizeProduct =
            imageUrl.includes('/accessories/') ||
            imageUrl.includes('/Mischief/totebag.webp') ||
            imageUrl.includes('/Kolaborasib/totebagmischief.webp');


        /* =========================
           CEK UKURAN
        ========================= */

        let selectedSize = '';


        if (!noSizeProduct) {

            const selectedSizeButton =
                document.querySelector(
                    '.size-button.active'
                );


            
if (!selectedSizeButton) {

    const language =
        localStorage.getItem('sokLanguage') || 'id';

    const messages = {
        id: 'Silakan pilih ukuran terlebih dahulu',
        en: 'Please select a size first',
        su: 'Mangga pilih ukuran heula'
    };

    alert(messages[language] || messages.id);

    return;

}



            selectedSize =
                selectedSizeButton.textContent.trim();

        }


        /* =========================
           DATA PRODUK
        ========================= */

        const newItem = {

            name: productName,

            image: productImage,

            price: Number(productPrice),

            size: selectedSize,

            quantity: quantity

        };


        /*
         * AMBIL KERANJANG YANG SUDAH ADA
         */

        const savedCart =
            localStorage.getItem('sokCart');


        let cart = [];


        if (savedCart) {

            cart = JSON.parse(savedCart);


            if (!Array.isArray(cart)) {

                cart = [cart];

            }

        }


        /*
         * CEK APAKAH PRODUK SUDAH ADA
         */

        const existingItem =
            cart.find(function (item) {

                return (
                    item.name === newItem.name &&
                    item.size === newItem.size
                );

            });


        /*
         * JIKA SUDAH ADA
         */

        if (existingItem) {

            existingItem.quantity +=
                newItem.quantity;

        }


        /*
         * JIKA BELUM ADA
         */

        else {

            cart.push(newItem);

        }


        /*
         * SIMPAN KE LOCAL STORAGE
         */

        localStorage.setItem(
            'sokCart',
            JSON.stringify(cart)
        );


        /*
         * LANJUT KE HALAMAN
         */

        window.location.href =
            '/product-added';

    }


function updateDetailCartTotal() {
    const savedCart = localStorage.getItem('sokCart');
    let cart = [];

    try {
        cart = savedCart ? JSON.parse(savedCart) : [];

        if (!Array.isArray(cart)) {
            cart = [cart];
        }
    } catch (error) {
        cart = [];
    }

    const total = cart.reduce(function (sum, item) {
        return sum + (
            Number(item.price || 0) *
            Number(item.quantity || 0)
        );
    }, 0);

    const language =
        localStorage.getItem('sokLanguage') || 'id';

    const totalElement =
        document.getElementById('detailCartTotal');

    if (!totalElement) return;

    if (language === 'en') {
        totalElement.textContent =
            '$' + (total / 17900).toFixed(2) + ' USD';
    } else {
        totalElement.textContent =
            'Rp' + total.toLocaleString('id-ID');
    }
}

    /* =========================
       JALANKAN SAAT HALAMAN DIBUKA
    ========================= */

    loadProductData();
    updateDetailCartTotal();

    

</script>
@include('products.language-script')
</body>

</html>