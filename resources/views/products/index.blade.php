<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pesan Sekarang - Persib Store</title>

    <style>

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html,
        body {
            width: 100%;
            min-height: 100%;
            font-family: Arial, Helvetica, sans-serif;
            background: #0d1b2a;
        }

        body {
            display: flex;
            justify-content: center;
        }

        .sok-screen {
            position: relative;
            width: 390px;
            height: 844px;
            background: #fff;
            overflow: hidden;
        }

        /* =========================
           HEADER
        ========================= */

        .header {
            position: absolute;
            top: 65px;
            left: 25px;
            right: 25px;
            height: 65px;
            display: flex;
            align-items: center;
        }

        .logo {
            width: 65px;
            height: 65px;
            border-radius: 50%;
            object-fit: cover;
        }

        .header-title {
            margin-left: 33px;
            font-family: "Arial Black", Arial, sans-serif;
            font-size: 20px;
            font-weight: 900;
            color: #111;
        }

        /* =========================
           PRODUCT AREA
        ========================= */

        .product-area {
            position: absolute;
            top: 162px;
            left: 11px;
            right: 11px;
            bottom: 121px;
            display: flex;
            overflow: hidden;
        }

        /* =========================
           SIDEBAR
        ========================= */

        .category-sidebar {
            width: 90px;
            flex-shrink: 0;
            border: 1px solid #d8d8d8;
            background: #fff;
            overflow-y: auto;
        }

        .category-header {
            height: 29px;
            display: flex;
            align-items: center;
            border-bottom: 1px solid #d8d8d8;
            font-size: 8px;
            color: #333;
            cursor: pointer;
        }

        .category-header:hover {
            background: #f5f5f5;
        }

        .category-header-icon {
            width: 29px;
            height: 29px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-right: 1px solid #d8d8d8;
            font-size: 14px;
        }

        .category-header-text {
            flex: 1;
            text-align: center;
        }

        .category-item {
            min-height: 31px;
            display: flex;
            align-items: center;
            border-bottom: 1px solid #d8d8d8;
            cursor: pointer;
            background: #fff;
        }

        .category-item:hover {
            background: #f5f5f5;
        }

        .category-image {
            width: 29px;
            height: 31px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-right: 1px solid #d8d8d8;
        }

        .category-image img {
            width: 25px;
            height: 27px;
            object-fit: contain;
        }

        .category-name {
            flex: 1;
            padding: 2px 3px;
            text-align: center;
            font-size: 7px;
            line-height: 1.05;
            color: #222;
        }

        /* =========================
           PRODUCTS
        ========================= */

        .products-wrapper {
            flex: 1;
            overflow-y: auto;
            padding-left: 20px;
            padding-right: 8px;
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            column-gap: 9px;
            row-gap: 10px;
        }

        .product-card {
            width: 75px;
            height: 82px;
            border: 1px solid #cfcfcf;
            background: #fff;
            cursor: pointer;
            overflow: hidden;
            position: relative;
        }

        .product-card:hover {
            border-color: #1934bd;
        }

        .product-card.sold-out {
            cursor: not-allowed;
            opacity: 0.6;
        }

        .product-card.sold-out:hover {
            border-color: #cfcfcf;
        }

        .product-image-area {
            width: 100%;
            height: 52px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f7f7f7;
        }

        .product-image {
            width: 62px;
            height: 43px;
            object-fit: contain;
        }

        .product-info {
            height: 30px;
            padding: 2px 3px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            text-align: center;
        }

        .product-name {
            font-size: 5.5px;
            line-height: 1.05;
            font-weight: 700;
            color: #111;
        }

        .product-price {
            font-size: 6px;
            font-weight: 700;
            color: #111;
        }

        .product-sold {
            font-size: 6px;
            font-weight: 700;
            color: #d00000;
        }

        .products-wrapper::-webkit-scrollbar {
            width: 8px;
        }

        .products-wrapper::-webkit-scrollbar-track {
            background: #eee;
        }

        .products-wrapper::-webkit-scrollbar-thumb {
            background: #cfcfcf;
        }

        .category-sidebar::-webkit-scrollbar {
            width: 4px;
        }

        .category-sidebar::-webkit-scrollbar-thumb {
            background: #ccc;
        }

        /* =========================
           CART FOOTER
        ========================= */

        .cart-footer {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            height: 115px;
            border-top: 1px solid #ddd;
            background: #fff;
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            padding: 0 60px 20px 75px;
        }

        .cart-info {
            position: relative;
            width: 112px;
            height: 58px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .cart-icon {
            position: absolute;
            left: 0;
            top: 0;
            width: 27px;
            height: 27px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .cart-icon svg {
            display: block;
            width: 27px;
            height: 40px;
        }

        .cart-total {
            position: absolute;
            left: 35px;
            top: 7px;
            font-size: 10px;
            font-weight: 700;
            color: #111;
        }

        .cart-start {
            position: absolute;
            left: 0;
            bottom: 0;
            width: 112px;
            height: 18px;
            margin: 0;
            border: 1px solid #d4d4d4;
            background: #fff;
            font-size: 7px;
            color: #333;
            cursor: pointer;
        }

        .view-order {
            width: 84px;
            height: 20px;
            border: none;
            background: #ffe000;
            font-size: 7px;
            font-weight: 700;
            color: #111;
            cursor: pointer;
        }

        .view-order:hover {
            background: #f3d500;
        }

        @media (max-width:390px) {

            .sok-screen {
                width: 100vw;
                height: 100vh;
            }

        }

    </style>

</head>

<body>

<div class="sok-screen">

    <!-- =========================
         HEADER
    ========================= -->

    <div class="header">

        <img
            src="/images/products/Logo.png"
            class="logo"
            alt="Persib Store"
        >

        <div class="header-title">
            Pesan Sekarang
        </div>

    </div>


    <!-- =========================
         PRODUCT AREA
    ========================= -->

    <div class="product-area">

        <!-- =========================
             SIDEBAR
        ========================= -->

        <aside class="category-sidebar">

            <!-- SEMUA PRODUK -->

            <div
                class="category-header"
                onclick="showAllProducts()"
            >

                <div class="category-header-icon">
                    ◼
                </div>

                <div class="category-header-text">
                    Produk
                </div>

            </div>


            <!-- JERSEY PLAYER ISSUE ACL -->

            <div
                class="category-item"
                onclick="filterCategory('Jersey Player Issue ACL 2026/2027')"
            >

                <div class="category-image">

                    <img
                        src="/images/products/Jersey%20acl/aclgkhome_2026.webp"
                        alt="Jersey Player Issue ACL"
                    >

                </div>

                <div class="category-name">

                    Jersey Player<br>
                    Issue ACL 2026/2027

                </div>

            </div>


            <!-- JERSEY PLAYER ISSUE -->

            <div
                class="category-item"
                onclick="filterCategory('Jersey Player Issue 2026/2027')"
            >

                <div class="category-image">

                    <img
                        src="/images/products/PO%20jersey%20PI%202526/PI_away_2526.webp"
                        alt="Jersey Player Issue"
                    >

                </div>

                <div class="category-name">

                    Jersey Player<br>
                    Issue 2025/2026

                </div>

            </div>


            <!-- JERSEY GK -->

            <div
                class="category-item"
                onclick="filterCategory('Jersey GK 2025/26')"
            >

                <div class="category-image">

                    <img
                        src="/images/products/Jersey%20Gk%202526/PI_GK_Away_2526.webp"
                        alt="Jersey GK"
                    >

                </div>

                <div class="category-name">

                    Jersey GK<br>
                    2025/26

                </div>

            </div>


            <!-- JERSEY ALTERNATE -->

            <div
                class="category-item"
                onclick="filterCategory('Jersey Alternate 2025/26')"
            >

                <div class="category-image">

                    <img
                        src="/images/products/Jersey%20Alternate%2020252026/PI_Alternate_2526.webp"
                        alt="Jersey Alternate"
                    >

                </div>

                <div class="category-name">

                    Jersey<br>
                    Alternate 2025/26

                </div>

            </div>


            <!-- JERSEY AWAY -->

            <div
                class="category-item"
                onclick="filterCategory('Jersey Away 2025/2026')"
            >

                <div class="category-image">

                    <img
                        src="/images/products/Jersey%20Away%202526/PI_away_2526.webp"
                        alt="Jersey Away"
                    >

                </div>

                <div class="category-name">

                    Jersey Away<br>
                    2025/2026

                </div>

            </div>


            <!-- JERSEY HOME -->

            <div
                class="category-item"
                onclick="filterCategory('Jersey Home 2025/2026')"
            >

                <div class="category-image">

                    <img
                        src="/images/products/Jersey%20Home%202526/PI_home_2526.webp"
                        alt="Jersey Home"
                    >

                </div>

                <div class="category-name">

                    Jersey Home<br>
                    2025/2026

                </div>

            </div>


            <!-- BOTTOM -->

            <div
                class="category-item"
                onclick="filterCategory('Bottom')"
            >

                <div class="category-image">

                    <img
                        src="/images/products/bottom/trackpants_2526.webp"
                        alt="Bottom"
                    >

                </div>

                <div class="category-name">
                    Bottom
                </div>

            </div>


            <!-- OFFICIAL -->

            <div
                class="category-item"
                onclick="filterCategory('Official 25-26')"
            >

                <div class="category-image">

                    <img
                        src="/images/products/official_2526/Var2.webp"
                        alt="Official 25-26"
                    >

                </div>

                <div class="category-name">

                    Official<br>
                    25-26

                </div>

            </div>


            <!-- PERSIB X MISCHIEF -->

            <div
                class="category-item"
                onclick="filterCategory('Persib X Mischief')"
            >

                <div class="category-image">

                    <img
                        src="/images/products/Mischief/totebag.webp"
                        alt="Persib X Mischief"
                    >

                </div>

                <div class="category-name">

                    Persib<br>
                    X<br>
                    Mischief

                </div>

            </div>


            <!-- KOLABORASIB -->

            <div
                class="category-item"
                onclick="filterCategory('Kolaborasi')"
            >

                <div class="category-image">

                    <img
                        src="/images/products/Kolaborasib/koil.webp"
                        alt="Kolaborasib"
                    >

                </div>

                <div class="category-name">
                    Kolaborasi
                </div>

            </div>


            <!-- TOP -->

            <div
                class="category-item"
                onclick="filterCategory('TOP')"
            >

                <div class="category-image">

                    <img
                        src="/images/products/top/vr5.webp"
                        alt="TOP"
                    >

                </div>

                <div class="category-name">
                    TOP
                </div>

            </div>


            <!-- ACCESSORIES -->

            <div
                class="category-item"
                onclick="filterCategory('Accessories')"
            >

                <div class="category-image">

                    <img
                        src="/images/products/accessories/keychain_logo_3d.webp"
                        alt="Accessories"
                    >

                </div>

                <div class="category-name">
                    Accessories
                </div>

            </div>


            <!-- NAMESET -->

<div
    class="category-item"
    style="cursor: not-allowed; opacity: 0.6;"
    onclick="alert('Nameset sedang habis')"
>

    <div class="category-image">
        🧣
    </div>

    <div class="category-name">
        Nameset<br>
        <span style="color:#d00000; font-weight:700;">
            Sedang Habis
        </span>
    </div>

</div>

        </aside>


        <!-- =========================
             PRODUCTS
        ========================= -->

        <div class="products-wrapper">

            <div class="products-grid">

                @php

                    $categoryNames = [

                        'accessories' => 'Accessories',

                        'bottom' => 'Bottom',

                        'Jersey acl' =>
                            'Jersey Player Issue ACL 2026/2027',

                        'PO jersey PI 2526' =>
                            'Jersey Player Issue 2026/2027',

                        'Jersey Gk 2526' =>
                            'Jersey GK 2025/26',

                        'Jersey Alternate 20252026' =>
                            'Jersey Alternate 2025/26',

                        'Jersey Away 2526' =>
                            'Jersey Away 2025/2026',

                        'Jersey Home 2526' =>
                            'Jersey Home 2025/2026',

                        'official_2526' =>
                            'Official 25-26',

                        'Mischief' =>
                            'Persib X Mischief',

                        'Kolaborasib' =>
                            'Kolaborasi',

                        'top' =>
                            'TOP',

                    ];


                    $productData = [

                        'accessories' => [

                            '3starsbuff.webp' => [
                                'name' => 'PERSIB 3 STARS BUFF',
                                'price' => 99000,
                                'sold_out' => false
                            ],

                            'beermug3.webp' => [
                                'name' => 'PERSIB BEER MUG 3 STARS',
                                'price' => 149000,
                                'sold_out' => false
                            ],

                            'beltlogoblue.webp' => [
                                'name' => 'WEBBING BELT PERSIB LOGO BLUE',
                                'price' => 129000,
                                'sold_out' => false
                            ],

                            'buff.webp' => [
                                'name' => 'PERSIB ABSTRACT BUFF',
                                'price' => 99000,
                                'sold_out' => false
                            ],

                            'camobuff.webp' => [
                                'name' => 'PERSIB CAMO BUFF',
                                'price' => 99000,
                                'sold_out' => false
                            ],

                            'dot3black.webp' => [
                                'name' => 'PERSIB DOT 3 STARS FLIPFLOPS BLACK',
                                'price' => 129000,
                                'sold_out' => false
                            ],

                            'flipflopsblack.webp' => [
                                'name' => 'PERSIB DOT BDG TIGER FLIPFLOPS BLACK',
                                'price' => 129000,
                                'sold_out' => false
                            ],

                            'flipflopsblue.webp' => [
                                'name' => 'PERSIB DOT BDG TIGER FLIPFLOPS BLUE',
                                'price' => 129000,
                                'sold_out' => false
                            ],

                            'flipflopsblue3stars.webp' => [
                                'name' => 'PERSIB DOT 3 STARS FLIPFLOPS BLACK',
                                'price' => 129000,
                                'sold_out' => false
                            ],

                            'flipflopsnavy3stars.webp' => [
                                'name' => 'PERSIB DOT 3 STARS FLIPFLOPS BLUE',
                                'price' => 129000,
                                'sold_out' => false
                            ],

                            'flipflopsnavyblack.webp' => [
                                'name' => 'PERSIB DOT 3 STARS FLIPFLOPS NAVY BLACK',
                                'price' => 129000,
                                'sold_out' => false
                            ],

                            'flipflopsyellow.webp' => [
                                'name' => 'PERSIB DOT 3 STARS FLIPFLOPS YELLOW',
                                'price' => 129000,
                                'sold_out' => false
                            ],

                            'keychain_logo_3d.webp' => [
                                'name' => 'PERSIB KEYCHAIN LOGO 3D',
                                'price' => 39000,
                                'sold_out' => false
                            ],

                            'logobuff.webp' => [
                                'name' => 'PERSIB LOGO BUFF',
                                'price' => 99000,
                                'sold_out' => false
                            ],

                            'logogrey.webp' => [
                                'name' => 'PERSIB',
                                'price' => 129000,
                                'sold_out' => false
                            ],

                            'trontotebagcamo.webp' => [
                                'name' => 'PERSIB - TRON TOTE BAG CAMO',
                                'price' => 229000,
                                'sold_out' => false
                            ],

                            'wearepersibputih3d.webp' => [
                                'name' => 'MAGNET WE ARE PERSIB PUTIH 3D',
                                'price' => 39000,
                                'sold_out' => false
                            ],

                            'weizen3stars.webp' => [
                                'name' => 'PERSIB WEIZEN 3 STARS',
                                'price' => 79000,
                                'sold_out' => false
                            ],

                        ],


                        'bottom' => [

                            'homeground_wabash_mischief.webp' => [
                                'name' => 'HOMEGROUND WABASH PANTS PERSIB X MISCHIEF',
                                'price' => 699000,
                                'sold_out' => false
                            ],

                            'slevedge_mischief.webp' => [
                                'name' => 'SLEVEDGE MISCHIEF',
                                'price' => 0,
                                'sold_out' => true
                            ],

                            'trackpants_2526.webp' => [
                                'name' => 'TRACK PANTS OFFICIAL 25-26',
                                'price' => 599000,
                                'sold_out' => false
                            ],

                            'washed_denim_michief.webp' => [
                                'name' => 'FRONTIER SS WASHED DENIM PANTS PERSIB X MISCHIEF',
                                'price' => 759000,
                                'sold_out' => false
                            ],

                        ],


                        'Jersey acl' => [

                            'aclaway_2026.webp' => [
                                'name' => 'JERSEY PERSIB ACL AWAY - PLAYER ISSUE 26-27',
                                'price' => 0,
                                'sold_out' => true
                            ],

                            'aclgkhome_2026.webp' => [
                                'name' => 'JERSEY PERSIB ACL GK HOME - PLAYER ISSUE 26-27',
                                'price' => 999000,
                                'sold_out' => false
                            ],

                            'aclhome_2026.webp' => [
                                'name' => 'JERSEY PERSIB ACL HOME - PLAYER ISSUE 26-27',
                                'price' => 999000,
                                'sold_out' => false
                            ],

                        ],


                        'Jersey Alternate 20252026' => [

                            'PI_Alternate_2526.webp' => [
                                'name' => 'PERSIB JERSEY PLAYER ISSUE ALTERNATE 25-26',
                                'price' => 1191900,
                                'sold_out' => false
                            ],

                        ],


                        'Jersey Away 2526' => [

                            'PI_away_2526.webp' => [
                                'name' => 'PERSIB JERSEY PLAYER ISSUE AWAY 25-26',
                                'price' => 1191900,
                                'sold_out' => false
                            ],

                            'Replika_2526.webp' => [
                                'name' => 'PERSIB JERSEY REPLIKA AWAY 25-26',
                                'price' => 599000,
                                'sold_out' => false
                            ],

                            'supp_away_2526.webp' => [
                                'name' => 'PERSIB JERSEY SUPPORTER EDITION AWAY 25-26',
                                'price' => 199000,
                                'sold_out' => false
                            ],

                        ],


                        'Jersey Gk 2526' => [

                            'ACL_GK_PI_home_25.webp' => [
                                'name' => 'ACL GK PI HOME 25-26',
                                'price' => 999000,
                                'sold_out' => false
                            ],

                            'GK_Awaykids_2526.webp' => [
                                'name' => 'PERSIB JERSEY PLAYER ISSUE GK KIDS AWAY SET',
                                'price' => 299000,
                                'sold_out' => false
                            ],

                            'PI_Gk_away_2526.webp' => [
                                'name' => 'PERSIB JERSEY PLAYER ISSUE GK AWAY 25-26',
                                'price' => 1191900,
                                'sold_out' => false
                            ],

                            'PI_GK_Home_2526.webp' => [
                                'name' => 'PERSIB JERSEY PLAYER ISSUE GK HOME 25-26',
                                'price' => 1191900,
                                'sold_out' => false
                            ],

                            'PI_GK_Longsleeve_away_25.webp' => [
                                'name' => 'JERSEY ACL GK PI LONGSLEEVE HOME',
                                'price' => 0,
                                'sold_out' => true
                            ],

                        ],


                        'Jersey Home 2526' => [

                            'Kids_home_2526.webp' => [
                                'name' => 'PERSIB JERSEY PLAYER ISSUE GK KIDS HOME SET',
                                'price' => 299000,
                                'sold_out' => false
                            ],

                            'PI_home_2526.webp' => [
                                'name' => 'PERSIB JERSEY PLAYER ISSUE HOME 25-26',
                                'price' => 1191900,
                                'sold_out' => false
                            ],

                            'Replika_home_2526.webp' => [
                                'name' => 'PERSIB JERSEY REPLIKA HOME 25-26',
                                'price' => 0,
                                'sold_out' => true
                            ],

                        ],


                        'Kolaborasib' => [

                            'dandywhite.webp' => [
                                'name' => 'TSHIRT KOLABORASIB PERSIB X SIR DANDY WHITE',
                                'price' => 219000,
                                'sold_out' => false
                            ],

                            'dnim.webp' => [
                                'name' => 'TYPE III CHAMPIONS DENIM JACKET PERSIB X MISCHIEF',
                                'price' => 799000,
                                'sold_out' => false
                            ],

                            'dt09.webp' => [
                                'name' => "PERSIB X DT09 TOKYO'24",
                                'price' => 195000,
                                'sold_out' => false
                            ],

                            'koil.webp' => [
                                'name' => 'PERSIB X KOIL HANYA UNTUK MENANG T-SHIRT',
                                'price' => 239000,
                                'sold_out' => false
                            ],

                            'totebagmischief.webp' => [
                                'name' => 'CHAMPIONS TOTEBAG PERSIB X MISCHIEF',
                                'price' => 300000,
                                'sold_out' => false
                            ],

                            'trackjacket.webp' => [
                                'name' => 'UNDEVIDED DENIM TRACK JACKET PERSIB X MISCHIEF',
                                'price' => 699000,
                                'sold_out' => false
                            ],

                            'wabashpants.webp' => [
                                'name' => 'HOMEGROUND WABASH PANTS PERSIB X MISCHIEF',
                                'price' => 699000,
                                'sold_out' => false
                            ],

                            'washeddenimpants.webp' => [
                                'name' => 'FRONTIER SS WASHED DENIM PANTS PERSIB X MISCHIEF',
                                'price' => 759000,
                                'sold_out' => false
                            ],

                        ],


                        'Mischief' => [

                            'denimjacket_mischier.webp' => [
                                'name' => 'TYPE III CHAMPIONS DENIM JACKET PERSIB X MISCHIEF',
                                'price' => 799000,
                                'sold_out' => false
                            ],

                            'totebag.webp' => [
                                'name' => 'CHAMPIONS TOTEBAG PERSIB X MISCHIEF',
                                'price' => 300000,
                                'sold_out' => false
                            ],

                            'wabashpants.webp' => [
                                'name' => 'HOMEGROUND WABASH PANTS PERSIB X MISCHIEF',
                                'price' => 699000,
                                'sold_out' => false
                            ],

                        ],


                        'official_2526' => [

                            'gkvar2.webp' => [
                                'name' => 'JERSEY TRAINING PLAYER GK VAR 2 25-26',
                                'price' => 329000,
                                'sold_out' => false
                            ],

                            'trackpants.webp' => [
                                'name' => 'TRACK PANTS OFFICIAL 25-26',
                                'price' => 599000,
                                'sold_out' => false
                            ],

                            'trackshort.webp' => [
                                'name' => 'TRACK SHORT OFFICIAL 25-26',
                                'price' => 449000,
                                'sold_out' => false
                            ],

                            'tshirtvar1.webp' => [
                                'name' => 'TSHIRT OFFICIAL VAR 1 WHITE',
                                'price' => 349000,
                                'sold_out' => false
                            ],

                            'tshirtvar2.webp' => [
                                'name' => 'TSHIRT OFFICIAL VAR 2 SKY BLUE',
                                'price' => 349000,
                                'sold_out' => false
                            ],

                            'tshirtvar3.webp' => [
                                'name' => 'TSHIRT OFFICIAL VAR 3 NAVY',
                                'price' => 349000,
                                'sold_out' => false
                            ],

                            'tshirtvar5.webp' => [
                                'name' => 'TSHIRT OFFICIAL VAR 5 ROYAL BLUE',
                                'price' => 349000,
                                'sold_out' => false
                            ],

                            'var1.webp' => [
                                'name' => 'JERSEY TRAINING PLAYER VAR 1 25-26',
                                'price' => 329000,
                                'sold_out' => false
                            ],

                            'Var2.webp' => [
                                'name' => 'JERSEY TRAINING PLAYER VAR 2 25-26',
                                'price' => 329000,
                                'sold_out' => false
                            ],

                        ],


                        'PO jersey PI 2526' => [

                            'PI_Alternate_2526.webp' => [
                                'name' => 'PERSIB JERSEY PLAYER ISSUE ALTERNATE 25-26',
                                'price' => 1191900,
                                'sold_out' => false
                            ],

                            'PI_away_2526.webp' => [
                                'name' => 'PERSIB JERSEY PLAYER ISSUE AWAY 25-26',
                                'price' => 1191900,
                                'sold_out' => false
                            ],

                            'PI_GKhome_2526.webp' => [
                                'name' => 'PERSIB JERSEY PLAYER ISSUE GK HOME 25-26',
                                'price' => 1191900,
                                'sold_out' => true
                            ],

                            'PI_GK_Away_2526.webp' => [
                                'name' => 'PERSIB JERSEY PLAYER ISSUE GK AWAY 25-26',
                                'price' => 1191900,
                                'sold_out' => false
                            ],

                            'PI_home_2526.webp' => [
                                'name' => 'PERSIB JERSEY PLAYER ISSUE HOME 25-26',
                                'price' => 1191900,
                                'sold_out' => false
                            ],

                            'Replika_Alternate2526.webp' => [
                                'name' => 'PERSIB REPLIKA ALTERNATE 25-26',
                                'price' => 599000,
                                'sold_out' => false
                            ],

                            'Replika_away_2526.webp' => [
                                'name' => 'PERSIB REPLIKA AWAY 25-26',
                                'price' => 599000,
                                'sold_out' => false
                            ],

                            'Supp_Away_2526.webp' => [
                                'name' => 'PERSIB JERSEY SUPPORTER EDITION AWAY 25-26',
                                'price' => 199000,
                                'sold_out' => false
                            ],

                        ],


                        'top' => [

                            'coffe_brown.webp' => [
                                'name' => 'PERSIB TSHIRT LOGO COFFEE BROWN',
                                'price' => 99000,
                                'sold_out' => false
                            ],

                            'dandy.webp' => [
                                'name' => 'TSHIRT KOLABORASIB PERSIB X SIR DANDY WHITE',
                                'price' => 219000,
                                'sold_out' => false
                            ],

                            'dotbasicyellow.webp' => [
                                'name' => 'PERSIB TSHIRT DOT BASIC YELLOW',
                                'price' => 99000,
                                'sold_out' => false
                            ],

                            'dt09tokyo.webp' => [
                                'name' => "PERSIB X DT09 TOKYO'24",
                                'price' => 195000,
                                'sold_out' => false
                            ],

                            'gkPiaway24.webp' => [
                                'name' => 'PERSIB JERSEY GK PLAYER ISSUE AWAY PRE SEASON 2024',
                                'price' => 799000,
                                'sold_out' => false
                            ],

                            'GK_PIhom_24.webp' => [
                                'name' => 'PERSIB JERSEY GK PLAYER ISSUE HOME PRE SEASON 2024',
                                'price' => 799000,
                                'sold_out' => false
                            ],

                            'juaradeuiwhite.webp' => [
                                'name' => 'PERSIB JU4RA DEUI WHITE',
                                'price' => 199000,
                                'sold_out' => false
                            ],

                            'koilhanyauntukmenang.webp' => [
                                'name' => 'PERSIB X KOIL HANYA UNTUK MENANG T-SHIRT',
                                'price' => 239000,
                                'sold_out' => false
                            ],

                            'p3.webp' => [
                                'name' => 'TSHIRT PERSIB 3 COLOR',
                                'price' => 229000,
                                'sold_out' => false
                            ],

                            'purpledewasa.webp' => [
                                'name' => 'PERSIB TSHIRT PURPLE DEWASA',
                                'price' => 229000,
                                'sold_out' => false
                            ],

                            'slomoblack.webp' => [
                                'name' => 'PERSIB TSHIRT SLOMO BLACK',
                                'price' => 229000,
                                'sold_out' => false
                            ],

                            'slomonavy.webp' => [
                                'name' => 'PERSIB TSHIRT SLOMO NAVY',
                                'price' => 229000,
                                'sold_out' => false
                            ],

                            'th_33_blue.webp' => [
                                'name' => 'TSHIRT PERSIB T.H 33 BLUE',
                                'price' => 229000,
                                'sold_out' => false
                            ],

                            'th_33_white.webp' => [
                                'name' => 'TSHIRT PERSIB T.H 33 WHITE',
                                'price' => 229000,
                                'sold_out' => false
                            ],

                            'vr2.webp' => [
                                'name' => 'TSHIRT OFFICIAL VAR 2 SKY BLUE',
                                'price' => 349000,
                                'sold_out' => false
                            ],

                            'vr3.webp' => [
                                'name' => 'TSHIRT OFFICIAL VAR 3 NAVY',
                                'price' => 349000,
                                'sold_out' => false
                            ],

                            'vr5.webp' => [
                                'name' => 'TSHIRT OFFICIAL VAR 5 ROYAL BLUE',
                                'price' => 349000,
                                'sold_out' => false
                            ],

                        ],

                    ];

                @endphp


                <!-- =========================
                     PRODUCT CARDS
                ========================= -->

                @foreach($productData as $folder => $products)

                    @foreach($products as $file => $product)

                        @php

                            $category =
                                $categoryNames[$folder] ?? $folder;

                            $imagePath =
                                '/images/products/' .
                                rawurlencode($folder) .
                                '/' .
                                rawurlencode($file);

                        @endphp


                        <div
                            class="product-card {{ $product['sold_out'] ? 'sold-out' : '' }}"
                            data-category="{{ $category }}"
                            data-sold-out="{{ $product['sold_out'] ? '1' : '0' }}"
                            onclick="openProduct(
                                @js($product['name']),
                                @js($imagePath),
                                @js($product['price']),
                                @js($product['sold_out'])
                            )"
                        >

                            <div class="product-image-area">

                                <img
                                    src="{{ $imagePath }}"
                                    class="product-image"
                                    alt="{{ $product['name'] }}"
                                >

                            </div>


                            <div class="product-info">

                                <div class="product-name">

                                    {{ $product['name'] }}

                                </div>


                                @if($product['sold_out'])

                                    @if($product['price'] > 0)

                                        <div class="product-price">

                                            Rp{{ number_format(
                                                $product['price'],
                                                0,
                                                ',',
                                                '.'
                                            ) }}

                                        </div>

                                    @endif


                                    <div class="product-sold">

                                        Habis

                                    </div>

                                @else

                                    <div class="product-price">

                                        Rp{{ number_format(
                                            $product['price'],
                                            0,
                                            ',',
                                            '.'
                                        ) }}

                                    </div>

                                @endif

                            </div>

                        </div>

                    @endforeach

                @endforeach

            </div>

        </div>

    </div>


    <!-- =========================
         CART FOOTER
    ========================= -->

    <div class="cart-footer">

        <div class="cart-info">

            <div class="cart-icon">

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
                class="cart-total"
                id="cartTotal"
            >
                Rp0
            </div>


            <button
                class="cart-start"
                onclick="startFromBeginning()"
            >
                Mulai dari Awal
            </button>

        </div>


        <button
            class="view-order"
            onclick="viewOrder()"
        >
            Lihat Pesanan Saya
        </button>

    </div>

</div>


<script>

    /* =========================
       SHOW ALL PRODUCTS
    ========================= */

    function showAllProducts() {

        const products =
            document.querySelectorAll('.product-card');

        products.forEach(function(product) {

            product.style.display = 'block';

        });

        document
            .querySelector('.products-wrapper')
            .scrollTop = 0;

    }


    /* =========================
       FILTER CATEGORY
    ========================= */

    function filterCategory(category) {

        const products =
            document.querySelectorAll('.product-card');

        products.forEach(function(product) {

            const productCategory =
                product.getAttribute('data-category');

            if (productCategory === category) {

                product.style.display = 'block';

            } else {

                product.style.display = 'none';

            }

        });

        document
            .querySelector('.products-wrapper')
            .scrollTop = 0;

    }


    /* =========================
       OPEN PRODUCT
    ========================= */

    function openProduct(
        productName,
        productImage,
        productPrice,
        soldOut
    ) {

        if (
            soldOut === true ||
            soldOut === '1'
        ) {

            alert('Produk ini sedang habis');

            return;

        }


        const params =
            new URLSearchParams();


        params.set(
            'name',
            productName
        );


        params.set(
            'image',
            productImage
        );


        params.set(
            'price',
            productPrice
        );


        window.location.href =
            "/product-detail?" +
            params.toString();

    }


    /* =========================
       VIEW ORDER
    ========================= */

    function viewOrder() {

        window.location.href =
            "/cart";

    }


    /* =========================
       START FROM BEGINNING
    ========================= */

    function startFromBeginning() {

        localStorage.removeItem(
            'sokCart'
        );

        window.location.href =
            "/";

    }


    /* =========================
       LOAD CART TOTAL
    ========================= */

    function loadCartTotal() {

        const savedCart =
            localStorage.getItem(
                'sokCart'
            );


        if (!savedCart) {

            document
                .getElementById('cartTotal')
                .textContent = 'Rp0';

            return;

        }


        let cart =
            JSON.parse(savedCart);


        if (!Array.isArray(cart)) {

            cart = [cart];

        }


        let total = 0;


        cart.forEach(function(item) {

            total +=
                Number(item.price) *
                Number(item.quantity);

        });


        document
            .getElementById('cartTotal')
            .textContent =
                'Rp' +
                total.toLocaleString('id-ID');

    }


    loadCartTotal();

</script>
@include('products.language-script')
</body>

</html>