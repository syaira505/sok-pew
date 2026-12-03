<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Antrean Pesanan - Persib Store</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background: #0d1b2a;
            color: #222;
        }

        .sok-screen {
            width: 390px;
            height: 844px;
            margin: 0 auto;
            background: #fff;
            position: relative;
            overflow: hidden;
        }

        /* HEADER */
        .header {
            height: 65px;
            display: flex;
            align-items: center;
            padding: 0 25px;
            border-bottom: 1px solid #eeeeee;
        }

        .header-title {
            font-size: 18px;
            font-weight: 700;
            margin-left: 12px;
        }

        /* CONTENT */
        .content {
            height: calc(100% - 65px);
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 55px 25px 25px;
            text-align: center;
        }

        .success-icon {
            width: 76px;
            height: 76px;
            border-radius: 50%;
            background: #eaf0ff;
            color: #1933ac;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            font-weight: 700;
            margin-bottom: 22px;
        }

        .title {
            font-size: 23px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .subtitle {
            font-size: 13px;
            line-height: 1.5;
            color: #777;
            max-width: 310px;
        }

        /* QUEUE CARD */
        .queue-card {
            width: 100%;
            margin-top: 30px;
            padding: 20px;
            border: 1px solid #e0e0e0;
            border-radius: 12px;
            background: #fff;
        }

        .queue-label {
            font-size: 12px;
            color: #777;
            margin-bottom: 8px;
        }

        .queue-number {
            font-size: 42px;
            font-weight: 700;
            color: #1933ac;
            margin-bottom: 10px;
        }

        .queue-info {
            font-size: 12px;
            line-height: 1.5;
            color: #555;
        }

        .divider {
            width: 100%;
            height: 1px;
            background: #eeeeee;
            margin: 18px 0;
        }

        .order-row {
            display: flex;
            justify-content: space-between;
            font-size: 12px;
        }

        .order-label {
            color: #777;
        }

        .order-value {
            font-weight: 700;
        }

        /* INFO */
        .waiting-info {
            margin-top: 20px;
            width: 100%;
            padding: 13px;
            border-radius: 9px;
            background: #f5f7ff;
            color: #1933ac;
            font-size: 12px;
            line-height: 1.5;
        }

        /* BUTTON */
        .button-area {
            width: 100%;
            margin-top: auto;
        }

        .home-button {
            width: 100%;
            height: 52px;
            border: none;
            border-radius: 10px;
            background: #1933ac;
            color: #fff;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
        }

        .home-button:active {
            transform: scale(0.99);
        }
    </style>
</head>

<body>

    <div class="sok-screen">

        <!-- HEADER -->
        <div class="header">

            <div class="header-title">
                Pesanan
            </div>

        </div>

        <!-- CONTENT -->
        <div class="content">

            <div class="success-icon">
                ✓
            </div>

            <div class="title">
                Pesanan Berhasil
            </div>

            <div class="subtitle">
                Pembayaran berhasil diterima. Silakan tunggu hingga pesanan Anda selesai diproses
            </div>

            <!-- QUEUE -->
            <div class="queue-card">

                <div class="queue-label">
                    Nomor Antrean
                </div>

                <div class="queue-number" id="queue-number">
                    A-001
                </div>

                <div class="queue-info">
                    Nomor antrean Anda akan dipanggil ketika pesanan sudah siap diambil
                </div>

                <div class="divider"></div>

                <div class="order-row">

                    <span class="order-label">
                        Nomor Pesanan
                    </span>

                    <span class="order-value" id="order-number">
                        PSB-001
                    </span>

                </div>

            </div>

            <div class="waiting-info">
                Mohon tetap berada di area pengambilan pesanan dan perhatikan nomor antrean Anda
            </div>

            <!-- BUTTON -->
            <div class="button-area">

                <button class="home-button" onclick="backToHome()">
                    Kembali ke Beranda
                </button>

            </div>

        </div>

    </div>

    <script>

        function generateOrderNumber() {

            let currentOrder =
                localStorage.getItem('sokCurrentOrderNumber');

            let currentQueue =
                localStorage.getItem('sokCurrentQueueNumber');

            /*
             * Jika pesanan saat ini belum memiliki nomor,
             * buat nomor baru
             */
            if (!currentOrder || !currentQueue) {

                let counter =
                    parseInt(
                        localStorage.getItem('sokOrderCounter') || '0',
                        10
                    );

                counter++;

                let number =
                    String(counter).padStart(3, '0');

                currentOrder =
                    'PSB-' + number;

                currentQueue =
                    'A-' + number;

                /*
                 * Simpan nomor counter
                 */
                localStorage.setItem(
                    'sokOrderCounter',
                    counter
                );

                /*
                 * Simpan nomor pesanan aktif
                 */
                localStorage.setItem(
                    'sokCurrentOrderNumber',
                    currentOrder
                );

                localStorage.setItem(
                    'sokCurrentQueueNumber',
                    currentQueue
                );
            }

            /*
             * Tampilkan nomor pada halaman
             */
            document.getElementById('queue-number').textContent =
                currentQueue;

            document.getElementById('order-number').textContent =
                currentOrder;
        }


        function backToHome() {

            /*
             * Hapus nomor pesanan aktif
             * supaya checkout berikutnya mendapatkan
             * nomor baru
             */
            localStorage.removeItem(
                'sokCurrentOrderNumber'
            );

            localStorage.removeItem(
                'sokCurrentQueueNumber'
            );

            /*
             * Bersihkan data pesanan sebelumnya
             */
            localStorage.removeItem('sokCart');

            localStorage.removeItem(
                'sokPaymentTotal'
            );

            localStorage.removeItem(
                'sokPaymentMethod'
            );

            window.location.href = "{{ url('/') }}";
        }


        /*
         * Jalankan ketika halaman dibuka
         */
        generateOrderNumber();

    </script>
@include('products.language-script')
</body>

</html>
