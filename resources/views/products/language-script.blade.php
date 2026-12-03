
<script>
/* =========================================================
   SOK LANGUAGE SCRIPT
   id = Indonesia
   su = Sunda
   en = English
   ========================================================= */

const SOK_LANGUAGE_KEY = "sokLanguage";
const DEFAULT_SOK_LANGUAGE = "id";
const SOK_USD_EXCHANGE_RATE = 17900;

const SOK_TRANSLATIONS = {
    en: {
        // Home
        "Mulai Pesanan": "Start Order",
        "Translate": "Translate",
        "Ketuk gambar dibawah ini melihat petunjuk penggunaan": "Tap the image below to see the user guide",
        "Pilih Terjemahan Bahasa": "Choose Language Translation",
        "Terjemahan Teks Aksara Sunda": "Sundanese Script Translation",
        "Teks Aksara Sunda (Asli)": "Original Sundanese Script",
        "Latin:": "Latin:",
        "Pilih Bahasa Tujuan:": "Choose Target Language:",
        "Konteks & Makna:": "Context & Meaning:",
        "Mengerti & Tutup": "Got it & Close",

        // Product Detail
        "Pesan Sekarang": "Order Now",
        "Produk": "Products",
        "Stok": "Stock",
        "stok": "Stock",
        "Ukuran": "Size",
        "ukuran": "Size",
        "Ukuran:": "Size:",
        "Pilih Ukuran": "Choose Size",
        "Pilih Jumlah": "Choose Quantity",
        "Jumlah": "Quantity",
        "Jumlah :": "Quantity:",
        "Jumlah:": "Quantity:",
        "Harga": "Price",
        "Tambah": "Add",
        "Tambah ke Pesanan": "Add to Order",
        "Batal": "Cancel",
        "Batal, Tambahkan ke keranjang": "Cancel, Add to Cart",
        "Tambahkan ke keranjang": "Add to Cart",
        "Sedang Habis": "Sold Out",
        "Produk ini sedang habis": "This product is currently sold out",
        "Habis": "Sold Out",
        "Tersedia": "Available",

        // Product Added
        "Produk berhasil ditambahkan": "Product successfully added",
        "Produk Ditambahkan": "Product Added",
        "Menu ditambahkan": "Item added",
        "dalam pesanan": "to the order",
        "Jumlah Total telah diperbaharui": "Total amount has been updated",
        "Jumlah total telah diperbaharui": "Total amount has been updated",
        "Lanjut Belanja": "Continue Shopping",
        "Lihat Pesanan Saya": "View My Order",
        "Mulai dari Awal": "Start Over",
        "Mulai dari awal": "Start Over",

        // Cart
        "Keranjang": "Cart",
        "Pesanan saya": "My Order",
        "Pesanan Saya": "My Order",
        "Pesanan Anda": "Your Order",
        "Belum ada produk": "No products yet",
        "Subtotal": "Subtotal",
        "Total": "Total",
        "Hapus": "Delete",
        "Checkout": "Checkout",
        "Lanjut ke pembayaran": "Proceed to Payment",
        "Lanjut ke Pembayaran": "Proceed to Payment",
        "Lanjut Ke Pembayaran": "Proceed to Payment",
        "Lanjutkan pembayaran": "Proceed to Payment",
        "Lanjutkan Pembayaran": "Proceed to Payment",
        "Tambahkan Produk": "Add Products",
        "Jumlah produk": "Product quantity",

        // Payment Location
        "Pilih Lokasi Pembayaran": "Choose Payment Location",
        "Dimana anda ingin membayar": "Where would you like to pay",
        "Dimana Anda ingin membayar": "Where would you like to pay",
        "Di mana anda ingin membayar": "Where would you like to pay",
        "Di mana Anda ingin membayar": "Where would you like to pay",
        "Di mana Anda": "Where would you",
        "ingin membayar": "like to pay",
        "Bayar di Sini": "Pay Here",
        "Bayar di Kasir": "Pay at Cashier",
        "Atau": "Or",

        // Payment Method
        "Pilih jenis pembayaran Anda": "Choose your payment method",
        "Credit/Debit Card": "Credit/Debit Card",
        "Virtual Account Bank": "Bank Virtual Account",
        "E-Wallet": "E-Wallet",
        "Payment Method": "Payment Method",
        "Metode pemabayaran": "Payment Method",
        "Metode pembayaran": "Payment Method",
        "Metode Pembayaran": "Payment Method",
        "Cara Pembayaran": "Payment Method",
        "Nominal Pembayaran": "Payment Amount",
        "Total pembayaran": "Total Payment",
        "Total Pembayaran": "Total Payment",

        // Payment Instruction
        "Instruksi Pembayaran": "Payment Instructions",
        "Pilih bank yang ingin digunakan untuk melakukan pembayaran": "Choose the bank you want to use for payment",
        "Masukkan nomor Virtual Account yang ditampilkan pada layar": "Enter the Virtual Account number displayed on the screen",
        "Konfirmasi pembayaran dan tunggu hingga transaksi berhasil": "Confirm the payment and wait for the transaction to complete",
        "Silakan masukkan atau tempelkan kartu Debit/Kredit pada mesin EDC": "Please insert or tap your Debit/Credit card on the EDC machine",
        "Ikuti instruksi pada mesin EDC dan masukkan PIN jika diminta": "Follow the instructions on the EDC machine and enter your PIN if prompted",
        "Tunggu hingga transaksi berhasil dan pembayaran dikonfirmasi": "Wait until the transaction is successful and the payment is confirmed",
        "Silakan masukkan atau tempelkan kartu Debit/Kredit pada mesin EDC.": "Please insert or tap your Debit/Credit card on the EDC machine.",
        "Ikuti instruksi pada mesin EDC dan masukkan PIN jika diminta.": "Follow the instructions on the EDC machine and enter your PIN if prompted.",
        "Tunggu hingga transaksi berhasil dan pembayaran dikonfirmasi.": "Wait until the transaction is successful and the payment is confirmed.",
        "Total Payment": "Total Payment",
        "Back": "Back",

        // Queue
        "Pesanan": "Order",
        "pesanan": "order",
        "Pesanan Berhasil": "Order Successful",
        "Pembayaran berhasil diterima. Silakan tunggu hingga pesanan Anda selesai diproses": "Payment has been received. Please wait while your order is being processed",
        "Nomor Antrean": "Queue Number",
        "Nomor antrean": "Queue number",
        "Nomor Pesanan": "Order Number",
        "Silakan tunggu hingga pesanan Anda selesai diproses": "Please wait while your order is being processed",
        "Nomor antrean Anda akan dipanggil ketika pesanan sudah siap diambil": "Your queue number will be called when your order is ready for pickup",
        "Mohon tetap berada di area pengambilan pesanan dan perhatikan nomor antrean Anda": "Please remain in the order pickup area and watch for your queue number",
        "Kembali ke Beranda": "Back to Home",
        "Kembali": "Back",

        // Guide
        "Cara Penggunaan SOK": "How to Use SOK",
        "Cara Menggunakan SOK": "How to Use SOK",
        "Self Ordering Kiosk Persib Store": "Persib Store Self Ordering Kiosk",
        "Ikuti langkah berikut untuk melakukan pemesanan melalui Self Ordering Kiosk Persib Store": "Follow these steps to place an order using the Persib Store Self Ordering Kiosk",
        "Panduan Penggunaan": "User Guide",

        "Pilih Produk": "Choose Product",
        "Tekan tombol \"Mulai Pesanan\", kemudian pilih produk yang ingin dibeli": "Tap the \"Start Order\" button, then select the product you want to buy",

        "Pilih Ukuran dan Jumlah": "Choose Size and Quantity",
        "Pilih ukuran produk dan tentukan jumlah produk yang ingin dibeli": "Choose the product size and specify the quantity you want to buy",

        "Periksa Pesanan": "Review Your Order",
        "Periksa kembali produk, ukuran, jumlah, dan total harga sebelum melakukan pembayaran": "Review the products, sizes, quantities, and total price before making payment",

        "Pilih Pembayaran": "Choose Payment Method",
        "Pilih lokasi pembayaran sesuai kebutuhan, kemudian pilih metode pembayaran yang tersedia": "Choose your preferred payment location, then select an available payment method",

        "Selesaikan Pembayaran": "Complete Payment",
        "Ikuti instruksi pembayaran yang tampil pada layar Self Ordering Kiosk": "Follow the payment instructions displayed on the Self Ordering Kiosk screen",

        "Simpan Nomor Antrean": "Keep Your Queue Number",
        "Setelah pembayaran berhasil, perhatikan nomor antrean dan nomor pesanan Anda": "After payment is successful, take note of your queue number and order number",

        "Ambil Pesanan": "Collect Your Order",
        "Tunggu hingga nomor antrean Anda dipanggil, kemudian ambil pesanan di area pengambilan": "Wait until your queue number is called, then collect your order from the pickup area",

        "Pastikan Anda memeriksa kembali pesanan sebelum menyelesaikan pembayaran": "Make sure to review your order before completing payment"
    },

    su: {
        // Home
        "Mulai Pesanan": "Mimitian Pesenan",
        "Translate": "Tarjamahkeun",
        "Ketuk gambar dibawah ini melihat petunjuk penggunaan": "Ketok gambar di handap pikeun ningali pituduh pamakean",
        "Pilih Terjemahan Bahasa": "Pilih Tarjamahan Basa",
        "Terjemahan Teks Aksara Sunda": "Tarjamahan Téks Aksara Sunda",
        "Teks Aksara Sunda (Asli)": "Téks Aksara Sunda (Asli)",
        "Latin:": "Latin:",
        "Pilih Bahasa Tujuan:": "Pilih Basa Tujuan:",
        "Konteks & Makna:": "Kontéks & Harti:",
        "Mengerti & Tutup": "Ngartos & Tutup",

        // Product Detail
        "Pesan Sekarang": "Pesen Ayeuna",
        "Produk": "Produk",
        "Stok": "Stok",
        "stok": "Stok",
        "Ukuran": "Ukuran",
        "ukuran": "ukuran",
        "Ukuran:": "Ukuran:",
        "Pilih Ukuran": "Pilih Ukuran",
        "Pilih Jumlah": "Pilih Jumlah",
        "Jumlah": "Jumlah",
        "Jumlah :": "Jumlah:",
        "Jumlah:": "Jumlah:",
        "Harga": "Harga",
        "Tambah": "Tambah",
        "Tambah ke Pesanan": "Tambah kana Pesenan",
        "Batal": "Bolay",
        "Batal, Tambahkan ke keranjang": "Bolay, Tambahkeun kana Karanjang",
        "Tambahkan ke keranjang": "Tambahkeun kana Karanjang",
        "Sedang Habis": "Nuju Habis",
        "Produk ini sedang habis": "Produk ieu nuju béak",
        "Habis": "Habis",
        "Tersedia": "Aya",

        // Product Added
        "Produk berhasil ditambahkan": "Produk hasil ditambahkeun",
        "Produk Ditambahkan": "Produk Ditambahkeun",
        "Menu ditambahkan": "Produk ditambihkeun",
        "dalam pesanan": "kana pesenan",
        "Jumlah Total telah diperbaharui": "Jumlah total parantos diropéa",
        "Jumlah total telah diperbaharui": "Jumlah total parantos diropéa",
        "Lanjut Belanja": "Teraskeun Balanja",
        "Lihat Pesanan Saya": "Tingali Pesenan Abdi",
        "Mulai dari Awal": "Mimitian Ti Mimiti",
        "Mulai dari awal": "Mimitian ti Mimiti",

        // Cart
        "Keranjang": "Karanjang",
        "Pesanan saya": "Pesenan Abdi",
        "Pesanan Saya": "Pesenan Abdi",
        "Pesanan Anda": "Pesenan Anjeun",
        "Belum ada produk": "Can aya produk",
        "Subtotal": "Subtotal",
        "Total": "Total",
        "Hapus": "Hapus",
        "Checkout": "Checkout",
        "Lanjut ke pembayaran": "Teraskeun kana Pamayaran",
        "Lanjut ke Pembayaran": "Teraskeun kana Pamayaran",
        "Lanjut Ke Pembayaran": "Teraskeun kana Pamayaran",
        "Lanjutkan pembayaran": "Teraskeun kana Pamayaran",
        "Lanjutkan Pembayaran": "Teraskeun kana Pamayaran",
        "Tambahkan Produk": "Tambahkeun Produk",
        "Jumlah produk": "Jumlah produk",

        // Payment Location
        "Pilih Lokasi Pembayaran": "Pilih Lokasi Pamayaran",
        "Dimana anda ingin membayar": "Di mana anjeun badé mayar",
        "Dimana Anda ingin membayar": "Di mana anjeun badé mayar",
        "Di mana anda ingin membayar": "Di mana anjeun badé mayar",
        "Di mana Anda ingin membayar": "Di mana anjeun badé mayar",
        "Di mana Anda": "Di mana anjeun",
        "ingin membayar": "rék mayar",
        "Bayar di Sini": "Bayar di dieu",
        "Bayar di Kasir": "Bayar di Kasir",
        "Atau": "Atanapi",

        // Payment Method
        "Pilih jenis pembayaran Anda": "Pilih jinis pamayaran anjeun",
        "Credit/Debit Card": "Kartu Kredit/Débit",
        "Virtual Account Bank": "Virtual Account Bank",
        "E-Wallet": "E-Wallet",
        "Payment Method": "Métode Pamayaran",
        "Metode pemabayaran": "Métode Pamayaran",
        "Metode pembayaran": "Métode Pamayaran",
        "Metode Pembayaran": "Métode Pamayaran",
        "Cara Pembayaran": "Cara Pamayaran",
        "Nominal Pembayaran": "Jumlah Pamayaran",
        "Total pembayaran": "Jumlah Pamayaran",
        "Total Pembayaran": "Jumlah Pamayaran",

        // Payment Instruction
        "Instruksi Pembayaran": "Pituduh Pamayaran",
        "Pilih bank yang ingin digunakan untuk melakukan pembayaran": "Pilih bank anu badé dianggo pikeun mayar",
        "Masukkan nomor Virtual Account yang ditampilkan pada layar": "Lebetkeun nomer Virtual Account anu dipintonkeun dina layar",
        "Konfirmasi pembayaran dan tunggu hingga transaksi berhasil": "Pastikeun pamayaran sareng antosan dugi ka transaksi hasil",
        "Silakan masukkan atau tempelkan kartu Debit/Kredit pada mesin EDC": "Mangga lebetkeun atanapi tempelkeun kartu Debit/Kredit kana mesin EDC",
        "Ikuti instruksi pada mesin EDC dan masukkan PIN jika diminta": "Turutan pituduh dina mesin EDC sareng lebetkeun PIN upami dipénta",
        "Tunggu hingga transaksi berhasil dan pembayaran dikonfirmasi": "Antosan dugi ka transaksi hasil sareng pamayaran dikonfirmasi",
        "Silakan masukkan atau tempelkan kartu Debit/Kredit pada mesin EDC.": "Mangga lebetkeun atanapi tempelkeun kartu Debit/Kredit kana mesin EDC.",
        "Ikuti instruksi pada mesin EDC dan masukkan PIN jika diminta.": "Turutan pituduh dina mesin EDC sareng lebetkeun PIN upami dipénta.",
        "Tunggu hingga transaksi berhasil dan pembayaran dikonfirmasi.": "Antosan dugi ka transaksi hasil sareng pamayaran dikonfirmasi.",
        "Total Payment": "Jumlah Pamayaran",
        "Back": "Balik",

        // Queue
        "Pesanan": "Pesenan",
        "pesanan": "pesenan",
        "Pesanan Berhasil": "Pesenan Suksés",
        "Pembayaran berhasil diterima. Silakan tunggu hingga pesanan Anda selesai diproses": "Pamayaran parantos ditampi. Mangga antosan dugi ka pesenan anjeun réngsé diprosés",
        "Nomor Antrean": "Nomer Antrean",
        "Nomor antrean": "Nomer antrean",
        "Nomor Pesanan": "Nomer Pesenan",
        "Silakan tunggu hingga pesanan Anda selesai diproses": "Mangga antosan dugi ka pesenan anjeun réngsé diprosés",
        "Nomor antrean Anda akan dipanggil ketika pesanan sudah siap diambil": "Nomer antrean anjeun bakal disebat nalika pesenan parantos siap dicandak",
        "Mohon tetap berada di area pengambilan pesanan dan perhatikan nomor antrean Anda": "Mangga tetep aya di tempat nyandak pesenan sareng perhatikeun nomer antrean anjeun",
        "Kembali ke Beranda": "Balik ka Beranda",
        "Kembali": "Balik",

        // Guide
        "Cara Penggunaan SOK": "Cara Ngagunakeun SOK",
        "Cara Menggunakan SOK": "Cara Ngagunakeun SOK",
        "Self Ordering Kiosk Persib Store": "Self Ordering Kiosk Persib Store",
        "Ikuti langkah berikut untuk melakukan pemesanan melalui Self Ordering Kiosk Persib Store": "Turutan léngkah ieu pikeun mesen ngaliwatan Self Ordering Kiosk Persib Store",
        "Panduan Penggunaan": "Pituduh Pamakean",

        "Pilih Produk": "Pilih Produk",
        "Tekan tombol \"Mulai Pesanan\", kemudian pilih produk yang ingin dibeli": "Pencét tombol \"Mimitian Pesenan\", tuluy pilih produk anu rék dibeuli",

        "Pilih Ukuran dan Jumlah": "Pilih Ukuran jeung Jumlah",
        "Pilih ukuran produk dan tentukan jumlah produk yang ingin dibeli": "Pilih ukuran produk jeung tangtukeun jumlah produk anu rék dibeuli",

        "Periksa Pesanan": "Pariksa Pesenan",
        "Periksa kembali produk, ukuran, jumlah, dan total harga sebelum melakukan pembayaran": "Pariksa deui produk, ukuran, jumlah, jeung total harga saméméh mayar",

        "Pilih Pembayaran": "Pilih Pamayaran",
        "Pilih lokasi pembayaran sesuai kebutuhan, kemudian pilih metode pembayaran yang tersedia": "Pilih lokasi pamayaran anu dipikahayang, tuluy pilih cara pamayaran anu sayogi",

        "Selesaikan Pembayaran": "Réngsékeun Pamayaran",
        "Ikuti instruksi pembayaran yang tampil pada layar Self Ordering Kiosk": "Turutan pituduh pamayaran anu dipintonkeun dina layar Self Ordering Kiosk",

        "Simpan Nomor Antrean": "Simpen Nomer Antrean",
        "Setelah pembayaran berhasil, perhatikan nomor antrean dan nomor pesanan Anda": "Sanggeus pamayaran hasil, perhatikeun nomer antrean jeung nomer pesenan anjeun",

        "Ambil Pesanan": "Candak Pesenan",
        "Tunggu hingga nomor antrean Anda dipanggil, kemudian ambil pesanan di area pengambilan": "Antosan dugi ka nomer antrean anjeun disebat, tuluy candak pesenan di tempat pangambilan",

        "Pastikan Anda memeriksa kembali pesanan sebelum menyelesaikan pembayaran": "Pastikeun anjeun mariksa deui pesenan saméméh ngaréngsékeun pamayaran"
    }
};


/* =========================================================
   BAHASA AKTIF
   ========================================================= */

function getSokLanguage() {
    try {
        const language = localStorage.getItem(SOK_LANGUAGE_KEY);

        return ["id", "en", "su"].includes(language)
            ? language
            : DEFAULT_SOK_LANGUAGE;
    } catch (error) {
        return DEFAULT_SOK_LANGUAGE;
    }
}

function setSokLanguage(language) {
    if (!["id", "en", "su"].includes(language)) {
        language = DEFAULT_SOK_LANGUAGE;
    }

    try {
        localStorage.setItem(SOK_LANGUAGE_KEY, language);
    } catch (error) {
        console.warn("Bahasa tidak dapat disimpan", error);
    }

    return language;
}


/* =========================================================
   TERJEMAHKAN TEKS DAN HARGA
   ========================================================= */

function translateSokText(text, language) {
    if (!text) {
        return text;
    }

    // Konversi harga Rupiah ke USD untuk tampilan English
    if (language === "en") {
        text = text.replace(
            /Rp\s*([\d.]+)/gi,
            function (match, amount) {
                const rupiah = Number(amount.replace(/\./g, ""));

                if (!Number.isFinite(rupiah)) {
                    return match;
                }

                const usd = rupiah / SOK_USD_EXCHANGE_RATE;

                return "$" + usd.toFixed(2) + " USD";
            }
        );
    }

    if (language === "id") {
        return text;
    }

    const dictionary = SOK_TRANSLATIONS[language];

    if (!dictionary) {
        return text;
    }

    const cleanText = text.trim();

    // Cari terjemahan tanpa membedakan huruf besar dan kecil
    const matchedKey = Object.keys(dictionary).find(function (key) {
        return key.toLowerCase() === cleanText.toLowerCase();
    });

    if (matchedKey !== undefined) {
        const startSpace = text.match(/^\s*/)?.[0] || "";
        const endSpace = text.match(/\s*$/)?.[0] || "";

        return startSpace + dictionary[matchedKey] + endSpace;
    }

    return text;
}


/* =========================================================
   PENGECUALIAN ELEMEN
   ========================================================= */

function shouldSkipSokElement(element) {
    if (!element) {
        return true;
    }

    const tag = element.tagName?.toLowerCase();

    if (["script", "style", "noscript"].includes(tag)) {
        return true;
    }

    if (element.closest(".category-sidebar, .keep-language")) {
        return true;
    }

    if (["input", "textarea", "select"].includes(tag)) {
        return true;
    }

    return false;
}


/* =========================================================
   SIMPAN TEKS ASLI
   ========================================================= */

function saveOriginalSokTextNodes(root = document.body) {
    const walker = document.createTreeWalker(
        root,
        NodeFilter.SHOW_TEXT
    );

    let node;

    while ((node = walker.nextNode())) {
        const parent = node.parentElement;

        if (!parent || shouldSkipSokElement(parent)) {
            continue;
        }

        if (node.nodeValue && node.nodeValue.trim()) {
            if (node._sokOriginal === undefined) {
                node._sokOriginal = node.nodeValue;
            }
        }
    }
}


/* =========================================================
   TERJEMAHKAN TEXT NODE
   ========================================================= */

function translateSokTextNodes(language, root = document.body) {
    const walker = document.createTreeWalker(
        root,
        NodeFilter.SHOW_TEXT
    );

    let node;

    while ((node = walker.nextNode())) {
        const parent = node.parentElement;

        if (!parent || shouldSkipSokElement(parent)) {
            continue;
        }

        if (node._sokOriginal === undefined) {
            continue;
        }

        node.nodeValue = translateSokText(
            node._sokOriginal,
            language
        );
    }
}


/* =========================================================
   TERJEMAHKAN ATRIBUT
   ========================================================= */

function translateSokAttributes(language) {
    const elements = document.querySelectorAll(
        "[placeholder], [title], [aria-label]"
    );

    elements.forEach(element => {
        if (shouldSkipSokElement(element)) {
            return;
        }

        ["placeholder", "title", "aria-label"].forEach(attribute => {
            if (!element.hasAttribute(attribute)) {
                return;
            }

            const dataKey = "sokOriginal" +
                attribute.charAt(0).toUpperCase() +
                attribute.slice(1);

            if (element.dataset[dataKey] === undefined) {
                element.dataset[dataKey] =
                    element.getAttribute(attribute);
            }

            element.setAttribute(
                attribute,
                translateSokText(
                    element.dataset[dataKey],
                    language
                )
            );
        });
    });
}


/* =========================================================
   TERJEMAHAN KHUSUS TOMBOL CART
   ========================================================= */

function translateCartCheckout(language) {
    const button = document.getElementById("checkoutButton");

    if (!button) {
        return;
    }

    if (language === "en") {
        button.textContent = "Proceed to Payment";
    } else if (language === "su") {
        button.textContent = "Teraskeun kana Pamayaran";
    } else {
        button.textContent = "Lanjut ke Pembayaran";
    }
}


/* =========================================================
   TERJEMAHAN KHUSUS JUDUL PAYMENT LOCATION
   ========================================================= */

function translatePaymentLocationTitle(language) {
    const title = document.getElementById("paymentLocationTitle");

    if (!title) {
        return;
    }

    if (language === "en") {
        title.innerHTML = "Where would you<br>like to pay";
    } else if (language === "su") {
        title.innerHTML = "Di mana anjeun<br>rék mayar";
    } else {
        title.innerHTML = "Di mana Anda<br>ingin membayar";
    }
}


/* =========================================================
   TERJEMAHAN KHUSUS PAYMENT INSTRUCTION
   ========================================================= */

function translatePaymentInstruction(language) {
    const translations = {
        en: {
            paymentInstructionTitle: "Payment Instructions",
            paymentInstructionStep1: "Please insert or tap your Debit/Credit card on the EDC machine",
            paymentInstructionStep2: "Follow the instructions on the EDC machine and enter your PIN if prompted",
            paymentInstructionStep3: "Wait until the transaction is successful and the payment is confirmed",
            paymentInstructionMethod: "Payment Method",
            paymentInstructionType: "Credit/Debit Card",
            paymentInstructionTotal: "Total Payment",
            paymentInstructionBack: "Back"
        },

        su: {
            paymentInstructionTitle: "Pituduh Pamayaran",
            paymentInstructionStep1: "Mangga lebetkeun atanapi tempelkeun kartu Debit/Kredit kana mesin EDC",
            paymentInstructionStep2: "Turutan pituduh dina mesin EDC sareng lebetkeun PIN upami dipénta",
            paymentInstructionStep3: "Antosan dugi ka transaksi hasil sareng pamayaran dikonfirmasi",
            paymentInstructionMethod: "Métode Pamayaran",
            paymentInstructionType: "Kartu Kredit/Débit",
            paymentInstructionTotal: "Jumlah Pamayaran",
            paymentInstructionBack: "Balik"
        },

        id: {
            paymentInstructionTitle: "Instruksi Pembayaran",
            paymentInstructionStep1: "Silakan masukkan atau tempelkan kartu Debit/Kredit pada mesin EDC",
            paymentInstructionStep2: "Ikuti instruksi pada mesin EDC dan masukkan PIN jika diminta",
            paymentInstructionStep3: "Tunggu hingga transaksi berhasil dan pembayaran dikonfirmasi",
            paymentInstructionMethod: "Metode Pembayaran",
            paymentInstructionType: "Credit/Debit Card",
            paymentInstructionTotal: "Total Pembayaran",
            paymentInstructionBack: "Kembali"
        }
    };

    const current = translations[language] || translations.id;

    Object.keys(current).forEach(function (id) {
        const element = document.getElementById(id);

        if (element) {
            element.textContent = current[id];
        }
    });
}


/* =========================================================
   TERJEMAHAN KHUSUS GUIDE
   ========================================================= */

function translateSokGuide(language) {
    const guideTranslations = {
        en: {
            guideHeaderTitle: "How to Use SOK",
            guideHeaderSubtitle: "Persib Store Self Ordering Kiosk",
            guideIntroTitle: "How to Use SOK",
            guideIntroText: "Follow these steps to place an order using the Persib Store Self Ordering Kiosk",

            guideStepTitle1: "Choose Product",
            guideStepText1: "Tap the \"Start Order\" button, then select the product you want to buy",

            guideStepTitle2: "Choose Size and Quantity",
            guideStepText2: "Choose the product size and specify the quantity you want to buy",

            guideStepTitle3: "Review Your Order",
            guideStepText3: "Review the products, sizes, quantities, and total price before making payment",

            guideStepTitle4: "Choose Payment Method",
            guideStepText4: "Choose your preferred payment location, then select an available payment method",

            guideStepTitle5: "Complete Payment",
            guideStepText5: "Follow the payment instructions displayed on the Self Ordering Kiosk screen",

            guideStepTitle6: "Keep Your Queue Number",
            guideStepText6: "After payment is successful, take note of your queue number and order number",

            guideStepTitle7: "Collect Your Order",
            guideStepText7: "Wait until your queue number is called, then collect your order from the pickup area",

            guideFooterInfo: "Make sure to review your order before completing payment",
            guideBackButton: "Back to Home"
        },

        su: {
            guideHeaderTitle: "Cara Ngagunakeun SOK",
            guideHeaderSubtitle: "Self Ordering Kiosk Persib Store",
            guideIntroTitle: "Cara Ngagunakeun SOK",
            guideIntroText: "Turutan léngkah ieu pikeun mesen ngaliwatan Self Ordering Kiosk Persib Store",

            guideStepTitle1: "Pilih Produk",
            guideStepText1: "Pencét tombol \"Mimitian Pesenan\", tuluy pilih produk anu rék dibeuli",

            guideStepTitle2: "Pilih Ukuran jeung Jumlah",
            guideStepText2: "Pilih ukuran produk jeung tangtukeun jumlah produk anu rék dibeuli",

            guideStepTitle3: "Pariksa Pesenan",
            guideStepText3: "Pariksa deui produk, ukuran, jumlah, jeung total harga saméméh mayar",

            guideStepTitle4: "Pilih Pamayaran",
            guideStepText4: "Pilih lokasi pamayaran anu dipikahayang, tuluy pilih cara pamayaran anu sayogi",

            guideStepTitle5: "Réngsékeun Pamayaran",
            guideStepText5: "Turutan pituduh pamayaran anu dipintonkeun dina layar Self Ordering Kiosk",

            guideStepTitle6: "Simpen Nomer Antrean",
            guideStepText6: "Sanggeus pamayaran hasil, perhatikeun nomer antrean jeung nomer pesenan anjeun",

            guideStepTitle7: "Candak Pesenan",
            guideStepText7: "Antosan dugi ka nomer antrean anjeun disebat, tuluy candak pesenan di tempat pangambilan",

            guideFooterInfo: "Pastikeun anjeun mariksa deui pesenan saméméh ngaréngsékeun pamayaran",
            guideBackButton: "Balik ka Beranda"
        },

        id: {
            guideHeaderTitle: "Cara Penggunaan SOK",
            guideHeaderSubtitle: "Self Ordering Kiosk Persib Store",
            guideIntroTitle: "Cara Menggunakan SOK",
            guideIntroText: "Ikuti langkah berikut untuk melakukan pemesanan melalui Self Ordering Kiosk Persib Store",

            guideStepTitle1: "Pilih Produk",
            guideStepText1: "Tekan tombol \"Mulai Pesanan\", kemudian pilih produk yang ingin dibeli",

            guideStepTitle2: "Pilih Ukuran dan Jumlah",
            guideStepText2: "Pilih ukuran produk dan tentukan jumlah produk yang ingin dibeli",

            guideStepTitle3: "Periksa Pesanan",
            guideStepText3: "Periksa kembali produk, ukuran, jumlah, dan total harga sebelum melakukan pembayaran",

            guideStepTitle4: "Pilih Pembayaran",
            guideStepText4: "Pilih lokasi pembayaran sesuai kebutuhan, kemudian pilih metode pembayaran yang tersedia",

            guideStepTitle5: "Selesaikan Pembayaran",
            guideStepText5: "Ikuti instruksi pembayaran yang tampil pada layar Self Ordering Kiosk",

            guideStepTitle6: "Simpan Nomor Antrean",
            guideStepText6: "Setelah pembayaran berhasil, perhatikan nomor antrean dan nomor pesanan Anda",

            guideStepTitle7: "Ambil Pesanan",
            guideStepText7: "Tunggu hingga nomor antrean Anda dipanggil, kemudian ambil pesanan di area pengambilan",

            guideFooterInfo: "Pastikan Anda memeriksa kembali pesanan sebelum menyelesaikan pembayaran",
            guideBackButton: "Kembali ke Beranda"
        }
    };

    const translations = guideTranslations[language] || guideTranslations.id;

    Object.entries(translations).forEach(([id, translatedText]) => {
        const element = document.getElementById(id);

        if (element) {
            element.textContent = translatedText;
        }
    });
}


/* =========================================================
   TERAPKAN BAHASA
   ========================================================= */

function applySokLanguage(language = getSokLanguage()) {
    if (!["id", "en", "su"].includes(language)) {
        language = DEFAULT_SOK_LANGUAGE;
    }

    saveOriginalSokTextNodes();
    translateSokTextNodes(language);
    translateSokAttributes(language);

    // Tombol checkout cart
    translateCartCheckout(language);

    // Judul payment location
    translatePaymentLocationTitle(language);

    // Teks khusus payment instruction
    translatePaymentInstruction(language);

    // Teks khusus Guide
    translateSokGuide(language);

    document.documentElement.lang = language;
}


/* =========================================================
   GANTI BAHASA LANGSUNG
   ========================================================= */

function applySelectedSokLanguage(language) {
    language = setSokLanguage(language);
    applySokLanguage(language);
}


/* =========================================================
   TEKS DINAMIS
   ========================================================= */

let sokTranslationObserver = null;

function observeSokDynamicContent() {
    if (sokTranslationObserver || !document.body) {
        return;
    }

    sokTranslationObserver = new MutationObserver(mutations => {
        let hasNewContent = false;

        mutations.forEach(mutation => {
            mutation.addedNodes.forEach(node => {
                if (node.nodeType === Node.TEXT_NODE) {
                    const parent = node.parentElement;

                    if (
                        parent &&
                        !shouldSkipSokElement(parent) &&
                        node.nodeValue &&
                        node.nodeValue.trim()
                    ) {
                        if (node._sokOriginal === undefined) {
                            node._sokOriginal = node.nodeValue;
                        }

                        node.nodeValue = translateSokText(
                            node._sokOriginal,
                            getSokLanguage()
                        );
                    }

                    return;
                }

                if (node.nodeType === Node.ELEMENT_NODE) {
                    if (shouldSkipSokElement(node)) {
                        return;
                    }

                    saveOriginalSokTextNodes(node);

                    translateSokTextNodes(
                        getSokLanguage(),
                        node
                    );

                    hasNewContent = true;
                }
            });
        });

        if (hasNewContent) {
            translateSokAttributes(getSokLanguage());
            translateCartCheckout(getSokLanguage());
            translatePaymentLocationTitle(getSokLanguage());
            translatePaymentInstruction(getSokLanguage());
            translateSokGuide(getSokLanguage());
        }
    });

    sokTranslationObserver.observe(document.body, {
        childList: true,
        subtree: true
    });
}


/* =========================================================
   SAAT HALAMAN SELESAI DIMUAT
   ========================================================= */

function initializeSokLanguage() {
    applySokLanguage(getSokLanguage());
    observeSokDynamicContent();
}

if (document.readyState === "loading") {
    document.addEventListener(
        "DOMContentLoaded",
        initializeSokLanguage,
        { once: true }
    );
} else {
    initializeSokLanguage();
}
</script>
