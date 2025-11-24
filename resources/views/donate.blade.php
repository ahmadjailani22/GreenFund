<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donasi Sekarang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f7f9fb;
        }

        .donation-card {
            border-radius: 15px;
            padding: 25px;
            background: #fff;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
        }

        .nominal-box {
            border: 2px solid #ddd;
            border-radius: 10px;
            padding: 12px;
            text-align: center;
            cursor: pointer;
            transition: 0.25s;
            font-weight: bold;
            background: #fafafa;
        }

        .nominal-box:hover,
        .nominal-active {
            border-color: #28a745;
            background: #deefe4ff;
            color: #28a745;
        }

        .btn-batal {
            background-color: #df4040ff;
            color: #fafafa;
            margin-top: 8px;
        }

        .btn-batal:hover {
            background-color: rgba(237, 15, 15, 1);
            color: #fafafa;
        }

        .section-title {
            font-weight: 700;
            margin-bottom: 15px;
        }

        .price-info-box {
            background: #f0fdf4;
            border: 2px solid #28a745;
            border-radius: 10px;
            padding: 15px;
            margin: 15px 0;
            display: none;
        }

        .price-info-box.active {
            display: block;
        }

        .price-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .price-total {
            font-size: 20px;
            font-weight: 700;
            color: #28a745;
            border-top: 2px solid #28a745;
            padding-top: 10px;
            margin-top: 10px;
        }

        .quantity-input-group {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .quantity-btn {
            width: 40px;
            height: 40px;
            padding: 0;
            border: 1px solid #ddd;
            background: #fff;
            border-radius: 5px;
            cursor: pointer;
            font-size: 18px;
            font-weight: bold;
            color: #28a745;
            transition: 0.2s;
        }

        .quantity-btn:hover {
            border-color: #28a745;
            background: #f0fdf4;
        }

        .quantity-input {
            width: 80px;
            text-align: center;
            font-weight: 600;
        }
    </style>
</head>

<body>

    <div class="container py-5">

        <div class="col-lg-6 mx-auto donation-card">

            <h2 class="mb-4 text-center fw-bold text-success">Donasi Sekarang</h2>

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

          <form action="{{ route('donations.store') }}" method="POST" enctype="multipart/form-data">

    @csrf
    

                <input type="hidden" name="project_id" value="0">

                <div>
                    <label class="section-title">Pilih Nominal Donasi</label>

                    <div class="row g-2 mb-3">
                        @foreach ([10000, 20000, 50000, 100000, 200000, 500000] as $n)
                            <div class="col-6">
                                {{-- Ubah onclick untuk menyertakan 'this' --}}
                                <div class="nominal-box" onclick="setNominal({{ $n }}, this)">
                                    Rp{{ number_format($n, 0, ',', '.') }}
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <input type="number" id="amount" name="amount" class="form-control form-control-lg"
                        placeholder="Nominal lainnya" required value="{{ old('amount') }}">
                </div>

                <hr class="my-4">

                <div>
                    <label class="section-title">Pilih Jenis Pohon</label>
                    <select name="tree_type" id="tree_type" class="form-select form-select-lg" required>
                        <option value="">Pilih jenis pohon</option>
                        @foreach($treeSpecies as $species)
                            <option value="{{ $species->name }}" data-price="{{ $species->price }}" {{ old('tree_type') == $species->name ? 'selected' : '' }}>
                                {{ $species->name }} - Rp {{ number_format($species->price, 0, ',', '.') }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3 mt-3">
                    <label class="section-title">Jumlah Pohon</label>
                    <div class="quantity-input-group">
                        <button type="button" class="quantity-btn" id="decreaseBtn">−</button>
                        <input type="number" name="quantity" id="quantity" class="form-control quantity-input" value="1" min="1" required>
                        <button type="button" class="quantity-btn" id="increaseBtn">+</button>
                    </div>
                </div>

                <div id="priceInfoBox" class="price-info-box">
                    <div class="price-row">
                        <span>Harga per pohon:</span>
                        <span id="unitPrice">-</span>
                    </div>
                    <div class="price-row">
                        <span>Jumlah:</span>
                        <span id="quantityDisplay">-</span>
                    </div>
                    <div class="price-total">
                        Total: <span id="totalPrice">-</span>
                    </div>
                </div>

                <hr class="my-4">

                <div>
                    <label class="section-title">Data Donatur</label>

                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="donor_name" class="form-control" required
                            placeholder="Masukkan nama Anda" value="{{ old('donor_name') }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email (opsional)</label>
                        <input type="email" name="donor_email" class="form-control" placeholder="Alamat email"
                            value="{{ old('donor_email') }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nomor WhatsApp</label>
                        <input type="text" name="donor_phone" class="form-control" required
                            placeholder="Contoh: 08xxxxxxxxxx" value="{{ old('donor_phone') }}">
                    </div>
                </div>

                <hr class="my-4">

                <div>
                    <label class="section-title">Metode Pembayaran</label>
                    <select name="method" class="form-select form-select-lg mb-3" required>
                        <option value="">Pilih metode pembayaran</option>
                        <option value="bank_transfer" {{ old('method') == 'bank_transfer' ? 'selected' : '' }}>Transfer
                            Bank</option>
                        <option value="e_wallet" {{ old('method') == 'e_wallet' ? 'selected' : '' }}>E-Wallet (DANA, OVO,
                            GOPAY)</option>
                        <option value="qris" {{ old('method') == 'qris' ? 'selected' : '' }}>QRIS</option>
                    </select>
                    <div id="payment-info" style="display:none;">
                        <hr class="my-4">
                        <label class="section-title">Detail Pembayaran</label>
                        <div class="mb-3" id="payment-detail"></div>

                        <label class="form-label">Upload Bukti Pembayaran</label>
                        <input type="file" name="payment_proof" class="form-control" required>
                    </div>

                </div>

                <div class="mb-4">
                    <label class="form-label">Pesan (opsional)</label>
                    <textarea name="message" class="form-control" rows="2"
                        placeholder="Tulis pesan atau doa">{{ old('message') }}</textarea>
                </div>

                <button type="submit" class="btn btn-success w-100 btn-lg">Lanjutkan Donasi</button>

                <button type="button" class="btn btn-batal w-100 btn-lg"
                    onclick="window.location='{{ route('dashboard') }}'">
                    Batal
                </button>

            </form>

        </div>

    </div>

    <script>
        const amountInput = document.getElementById('amount');
        const nominalBoxes = document.querySelectorAll('.nominal-box');
        const treeTypeSelect = document.getElementById('tree_type');
        const quantityInput = document.getElementById('quantity');
        const increaseBtn = document.getElementById('increaseBtn');
        const decreaseBtn = document.getElementById('decreaseBtn');
        const priceInfoBox = document.getElementById('priceInfoBox');
        const unitPriceSpan = document.getElementById('unitPrice');
        const quantityDisplaySpan = document.getElementById('quantityDisplay');
        const totalPriceSpan = document.getElementById('totalPrice');

        let currentPrice = 0;

        function setNominal(n, target) {
            amountInput.value = n;

            nominalBoxes.forEach(el => el.classList.remove('nominal-active'));
            target.classList.add('nominal-active');
        }

        function formatCurrency(value) {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0
            }).format(value);
        }

        function updatePriceDisplay() {
            const selectedOption = treeTypeSelect.options[treeTypeSelect.selectedIndex];
            const price = parseInt(selectedOption.dataset.price) || 0;
            const quantity = parseInt(quantityInput.value) || 1;
            const totalAmount = price * quantity;

            if (price > 0) {
                priceInfoBox.classList.add('active');
                unitPriceSpan.textContent = formatCurrency(price);
                quantityDisplaySpan.textContent = quantity + ' pohon';
                totalPriceSpan.textContent = formatCurrency(totalAmount);
                currentPrice = price;
                
                amountInput.value = totalAmount;
                nominalBoxes.forEach(el => el.classList.remove('nominal-active'));
            } else {
                priceInfoBox.classList.remove('active');
            }
        }

        treeTypeSelect.addEventListener('change', function () {
            updatePriceDisplay();
        });

        quantityInput.addEventListener('input', function () {
            let value = parseInt(this.value) || 1;
            if (value < 1) value = 1;
            this.value = value;
            updatePriceDisplay();
        });

        increaseBtn.addEventListener('click', function (e) {
            e.preventDefault();
            quantityInput.value = (parseInt(quantityInput.value) || 0) + 1;
            updatePriceDisplay();
        });

        decreaseBtn.addEventListener('click', function (e) {
            e.preventDefault();
            let value = parseInt(quantityInput.value) || 1;
            if (value > 1) {
                quantityInput.value = value - 1;
                updatePriceDisplay();
            }
        });

        amountInput.addEventListener('input', function () {
            nominalBoxes.forEach(el => el.classList.remove('nominal-active'));
        });

        const urlParams = new URLSearchParams(window.location.search);
        const treeType = urlParams.get('tree_type');
        const amount = urlParams.get('amount');

        if (treeType) {
            treeTypeSelect.value = treeType;
            updatePriceDisplay();
        }

        if (amount) {
            amountInput.value = amount;
            nominalBoxes.forEach(btn => {
                if (btn.textContent.trim() === 'Rp' + parseInt(amount).toLocaleString('id-ID')) {
                    btn.classList.add('nominal-active');
                }
            });
        }

        const methodSelect = document.querySelector('select[name="method"]');
        const paymentInfoDiv = document.getElementById('payment-info');
        const paymentDetailDiv = document.getElementById('payment-detail');

        methodSelect.addEventListener('change', function () {
            const method = this.value;
            if (!method) {
                paymentInfoDiv.style.display = 'none';
                paymentDetailDiv.innerHTML = '';
                return;
            }

            let detail = '';
            if (method === 'bank_transfer') {
                detail = `<p>Transfer ke rekening: <strong>1234567890 (BCA a/n GreenFund)</strong></p>`;
            } else if (method === 'e_wallet') {
                detail = `<p>Transfer ke E-Wallet: <strong>081234567890 (DANA / OVO / GOPAY)</strong></p>`;
            } else if (method === 'qris') {
                detail = `<p>Scan QRIS berikut untuk pembayaran:</p>
                  <img src="https://tribe-s3-production.imgix.net/noUftAIpI0pWRUbgVadTc?auto=compress,format&dl" alt="QRIS" style="max-width:200px;">`;
            }

            paymentDetailDiv.innerHTML = detail;
            paymentInfoDiv.style.display = 'block';
        });

    </script>

</body>

</html>