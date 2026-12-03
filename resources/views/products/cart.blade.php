<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Pesanan Saya - Persib Store</title>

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
            min-height: 844px;
            margin: 0 auto;
            background: #ffffff;
            position: relative;
            padding-bottom: 115px;
        }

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

        .title {
            margin-top: 23px;
            width: 100%;
            text-align: center;
            font-size: 15px;
            line-height: 19px;
            font-weight: 800;
        }

        .cart-content {
            width: 256px;
            margin: 21px auto 0;
            position: relative;
        }

        .cart-list {
            width: 256px;
        }

        .cart-item {
            width: 256px;
            min-height: 105px;

            border: 1px solid #c9c9c9;

            display: flex;
            align-items: center;

            padding: 8px;

            position: relative;
        }

        .cart-item + .cart-item {
            margin-top: 10px;
        }

        .item-image {
            width: 80px;
            height: 80px;

            object-fit: contain;
        }

        .item-info {
            margin-left: 12px;
            flex: 1;
        }

        .item-name {
            font-size: 8px;
            line-height: 11px;
            font-weight: 800;
            text-transform: uppercase;
        }

        .item-detail {
            margin-top: 7px;

            font-size: 7px;
            line-height: 11px;

            color: #555555;
        }

        .item-price {
            margin-top: 7px;

            font-size: 10px;
            font-weight: 700;
        }

        /* TOMBOL HAPUS */

        .delete-button {
            position: absolute;

            left: -45px;
            top: 43px;

            border: none;
            background: none;

            padding: 0;

            font-family: Arial, Helvetica, sans-serif;
            font-size: 10px;
            color: #333333;

            cursor: pointer;
        }

        .delete-button:hover {
            text-decoration: underline;
        }

        .checkout-button {
            width: 256px;
            height: 30px;

            margin-top: 18px;

            background: #ffe500;
            border: 1px solid #d5c000;

            font-size: 7px;
            font-weight: 700;

            cursor: pointer;
        }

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

        .cart-left {
            position: relative;

            width: 112px;
            height: 58px;
        }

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

        .total {
            position: absolute;

            left: 35px;
            top: 7px;

            font-size: 10px;
            font-weight: 700;
        }

        .start-button {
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

        .footer-order {
            width: 84px;
            height: 20px;

            border: none;
            background: #ffe000;

            font-size: 7px;
            font-weight: 700;

            cursor: pointer;
        }

    </style>

</head>


<body>

<div class="screen">


    <div class="logo-area">

        <img
            src="/images/products/Logo.png"
            alt="Persib Store"
            class="logo"
        >

    </div>


    <div class="title">

        Pesanan Saya

    </div>


    <div class="cart-content">

        <!-- DAFTAR PRODUK -->

        <div
            class="cart-list"
            id="cartList"
        >

        </div>


        <button
            class="checkout-button"
            id="checkoutButton"
            onclick="checkout()"
        >
            Lanjut ke Pembayaran
        </button>

    </div>


    <div class="cart-footer">

        <div class="cart-left">

            <div class="bag-icon">

                <svg
                    width="27"
                    height="40"
                    viewBox="0 0 27 40"
                    xmlns="http://www.w3.org/2000/svg">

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


            <div
                class="total"
                id="footerTotal"
            >
                Rp0
            </div>


            <button
                class="start-button"
                onclick="startFromBeginning()"
            >
                Mulai dari awal
            </button>

        </div>


        <button
            class="footer-order"
            onclick="window.location.href='/products'"
        >
            Tambahkan Produk
        </button>

    </div>

</div>


<script>

    function formatRupiah(number) {

        return 'Rp' +
            Number(number)
                .toLocaleString('id-ID');

    }


    /* =========================
       CEK PRODUK TANPA UKURAN
    ========================= */

    function isNoSizeProduct(item) {

        const imageUrl =
            item.image || '';

        return (
            imageUrl.includes('/accessories/') ||
            imageUrl.includes('/Mischief/totebag.webp') ||
            imageUrl.includes('/Kolaborasib/totebagmischief.webp')
        );

    }


    function loadCart() {

        const savedCart =
            localStorage.getItem('sokCart');


        if (!savedCart) {

            return;

        }


        let cart =
            JSON.parse(savedCart);


        /*
         * Kalau masih ada data lama
         * yang berbentuk object, ubah menjadi array
         */

        if (!Array.isArray(cart)) {

            cart = [cart];

        }


        const cartList =
            document.getElementById('cartList');


        cartList.innerHTML = '';


        let grandTotal = 0;


        cart.forEach(function (item, index) {

            const itemTotal =
                Number(item.price) *
                Number(item.quantity);


            grandTotal += itemTotal;


            const cartItem =
                document.createElement('div');

            cartItem.className =
                'cart-item';


            /*
             * DETAIL PRODUK
             *
             * Produk Accessories dan Totebag
             * tidak menampilkan ukuran
             */

            let itemDetail = '';


            
const language = localStorage.getItem('sokLanguage') || 'id';

const labels = {
    id: {
        size: 'Ukuran',
        quantity: 'Jumlah'
    },
    en: {
        size: 'Size',
        quantity: 'Quantity'
    },
    su: {
        size: 'Ukuran',
        quantity: 'Jumlah'
    }
};

const currentLabels = labels[language] || labels.id;

if (isNoSizeProduct(item)) {

    itemDetail = `
        ${currentLabels.quantity}:
        ${item.quantity}
    `;

} else {

    itemDetail = `
        ${currentLabels.size}:
        ${item.size}
        |
        ${currentLabels.quantity}:
        ${item.quantity}
    `;

}



            cartItem.innerHTML = `

                <button
                    class="delete-button"
                    onclick="deleteItem(${index})"
                >
                    Hapus
                </button>


                <img
                    class="item-image"
                    src="${item.image}"
                    alt="Produk"
                >


                <div class="item-info">

                    <div class="item-name">

                        ${item.name}

                    </div>


                    <div class="item-detail">

                        ${itemDetail}

                    </div>


                    <div class="item-price">

                        ${formatRupiah(itemTotal)}

                    </div>

                </div>

            `;


            cartList.appendChild(cartItem);

        });


        document
            .getElementById('footerTotal')
            .textContent =
                formatRupiah(grandTotal);

    }


    /* =========================
       HAPUS SATU PRODUK
    ========================= */

    function deleteItem(index) {

        const savedCart =
            localStorage.getItem('sokCart');


        if (!savedCart) {

            return;

        }


        let cart =
            JSON.parse(savedCart);


        if (!Array.isArray(cart)) {

            cart = [cart];

        }


        cart.splice(index, 1);


        /*
         * Kalau semua produk sudah dihapus
         */

        if (cart.length === 0) {

            localStorage.removeItem('sokCart');

            window.location.href =
                '/products';

            return;

        }


        localStorage.setItem(
            'sokCart',
            JSON.stringify(cart)
        );


        loadCart();

    }


    function checkout() {

    const savedCart =
        localStorage.getItem('sokCart');

    if (!savedCart) {

        alert('Pesanan masih kosong');

        return;

    }

    let cart =
        JSON.parse(savedCart);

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

    /*
     * Simpan total pembayaran
     * untuk digunakan pada halaman pembayaran
     */

    localStorage.setItem(
        'sokPaymentTotal',
        grandTotal
    );

    /*
     * Lanjut ke halaman lokasi pembayaran
     */

    window.location.href =
        '/payment-location';

}


    loadCart();


    /* =========================
       MULAI DARI AWAL
    ========================= */

    function startFromBeginning() {

        localStorage.removeItem('sokCart');

        window.location.href = '/';

    }

</script>
@include('products.language-script')
</body>

</html>