<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barbershop POS - Sistem Kasir</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        /* Pengaturan khusus agar saat print hanya area struk yang tercetak */
        @media print {
            body * {
                visibility: hidden;
            }
            #print-area, #print-area * {
                visibility: visible;
            }
            #print-area {
                position: fixed;
                left: 0;
                top: 0;
                width: 80mm; /* Ukuran standar kertas thermal kasir */
                padding: 10px;
                background: white;
            }
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body class="bg-gray-100 font-sans antialiased text-gray-800" x-data="posApp()">

    <!-- Header / Navbar -->
    <header class="bg-gray-900 text-white shadow-md">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <div class="flex items-center space-x-3">
                <span class="text-2xl">💈</span>
                <h1 class="text-xl font-bold tracking-wide">Barbershop POS</h1>
            </div>
            <div class="flex items-center space-x-4 text-sm">
                <span class="bg-gray-800 px-3 py-1.5 rounded-lg border border-gray-700">Kasir: <strong class="text-indigo-400">Administrator</strong></span>
            </div>
        </div>
    </header>

    <!-- Main Content Area -->
    <main class="container mx-auto px-6 py-6 grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Kolom Kiri: Menu Layanan & Input Pelanggan (2 Kolom) -->
        <div class="lg:col-span-2 space-y-6">
            
            <!-- Pilihan Barber & Input Nama Pelanggan Manual -->
            <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-200 grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-500 mb-1.5">Pilih Barber / Kapster:</label>
                    <select x-model="barberId" @change="updateBarberName($event)" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm bg-gray-50 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                        <option value="">-- Pilih Barber --</option>
                        @foreach($barbers as $barber)
                            <option value="{{ $barber->id }}" data-name="{{ $barber->name }}">{{ $barber->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-500 mb-1.5">Nama Pelanggan:</label>
                    <input type="text" x-model="customerName" placeholder="Ketik nama pelanggan..." 
                        class="w-full border border-gray-300 rounded-lg p-2.5 text-sm bg-white focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                </div>
            </div>

            <!-- Daftar Katalog Layanan Cukur -->
            <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-200">
                <h2 class="text-base font-bold text-gray-800 mb-4 flex items-center justify-between">
                    <span>Daftar Layanan Cukur</span>
                    <span class="text-xs font-normal text-gray-500">Klik untuk menambahkan ke keranjang</span>
                </h2>
                
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                    @foreach($services as $service)
                    <button @click="addToCart({{ $service->id }}, '{{ $service->name }}', {{ $service->price }})"
                        class="p-4 bg-white hover:bg-indigo-50/60 border border-gray-200 hover:border-indigo-300 rounded-xl text-left transition shadow-xs flex flex-col justify-between group">
                        <span class="font-semibold text-gray-800 text-sm group-hover:text-indigo-600 line-clamp-2">{{ $service->name }}</span>
                        <span class="text-indigo-600 font-bold text-sm mt-3">Rp {{ number_format($service->price, 0, ',', '.') }}</span>
                    </button>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Keranjang & Panel Pembayaran (1 Kolom) -->
        <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-200 flex flex-col justify-between">
            <div>
                <h2 class="text-base font-bold text-gray-800 mb-4 border-b border-gray-100 pb-3 flex justify-between items-center">
                    <span>Keranjang Transaksi</span>
                    <span class="text-xs bg-indigo-100 text-indigo-700 px-2 py-0.5 rounded-full font-medium" x-text="cart.length + ' Item'"></span>
                </h2>
                
                <!-- List Item di Keranjang -->
                <div class="space-y-3 max-h-72 overflow-y-auto mb-4 pr-1">
                    <template x-for="(item, index) in cart" :key="index">
                        <div class="flex justify-between items-center bg-gray-50 p-3 rounded-lg border border-gray-100 text-sm">
                            <div class="flex-1 pr-2">
                                <p class="font-semibold text-gray-800 leading-snug" x-text="item.name"></p>
                                <p class="text-xs text-gray-500 mt-0.5">Rp <span x-text="item.price.toLocaleString('id-ID')"></span></p>
                            </div>
                            <div class="flex items-center space-x-2">
                                <button @click="decreaseQty(index)" class="w-6 h-6 bg-white border border-gray-200 rounded flex items-center justify-center text-xs font-bold hover:bg-gray-100">-</button>
                                <span x-text="item.qty" class="text-sm font-medium w-4 text-center"></span>
                                <button @click="increaseQty(index)" class="w-6 h-6 bg-white border border-gray-200 rounded flex items-center justify-center text-xs font-bold hover:bg-gray-100">+</button>
                                <button @click="removeFromCart(index)" class="text-red-400 hover:text-red-600 font-bold ml-1 text-xs">✕</button>
                            </div>
                        </div>
                    </template>
                    <div x-show="cart.length === 0" class="text-center py-12 text-gray-400">
                        <p class="text-sm">Keranjang masih kosong</p>
                        <p class="text-xs text-gray-300 mt-1">Silakan pilih layanan di sebelah kiri</p>
                    </div>
                </div>
            </div>

            <!-- Bagian Total & Tombol Bayar -->
            <div class="border-t border-gray-100 pt-4 space-y-3 bg-gray-50/50 -mx-5 -mb-5 p-5 rounded-b-xl">
                <div class="flex justify-between text-base font-bold text-gray-800">
                    <span>Total Pembayaran:</span>
                    <span class="text-indigo-600">Rp <span x-text="total.toLocaleString('id-ID')"></span></span>
                </div>
                
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-500 mb-1">Nominal Tunai (Rp):</label>
                    <input type="number" x-model.number="payment" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm bg-white focus:ring-2 focus:ring-indigo-500 focus:outline-none" placeholder="Masukkan jumlah uang">
                </div>

                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Kembalian:</span>
                    <span class="font-bold text-green-600">Rp <span x-text="change >= 0 ? change.toLocaleString('id-ID') : 0"></span></span>
                </div>

                <button @click="checkout" 
                    class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3 rounded-lg transition shadow-sm text-sm mt-2">
                    Proses Pembayaran & Cetak Struk
                </button>
            </div>
        </div>

    </main>

    <!-- MODAL POP-UP STRUK TRANSAKSI -->
    <div x-show="showReceipt" style="display: none;" class="fixed inset-0 bg-black/60 backdrop-blur-xs flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-xl shadow-2xl max-w-sm w-full overflow-hidden">
            
            <!-- Area Struk yang Akan Dicetak -->
            <div id="print-area" class="p-6 font-mono text-xs text-gray-800 bg-white">
                <div class="text-center border-b border-dashed border-gray-400 pb-3 mb-3">
                    <h2 class="text-base font-bold uppercase tracking-wider">💈 BARBERSHOP POS</h2>
                    <p class="text-[11px] text-gray-500 mt-0.5">Jl. Raya Barbershop No. 1</p>
                    <p class="text-[11px] text-gray-500">Telp: 0812-3456-7890</p>
                </div>

                <div class="space-y-1 border-b border-dashed border-gray-400 pb-3 mb-3 text-[11px]">
                    <div class="flex justify-between">
                        <span>No. Nota:</span>
                        <span class="font-bold" x-text="receiptData.invoice"></span>
                    </div>
                    <div class="flex justify-between">
                        <span>Tanggal:</span>
                        <span x-text="receiptData.date"></span>
                    </div>
                    <div class="flex justify-between">
                        <span>Pelanggan:</span>
                        <span class="font-semibold" x-text="receiptData.customer"></span>
                    </div>
                    <div class="flex justify-between">
                        <span>Barber:</span>
                        <span x-text="receiptData.barber"></span>
                    </div>
                </div>

                <!-- Item Layanan di Struk -->
                <div class="space-y-2 border-b border-dashed border-gray-400 pb-3 mb-3">
                    <template x-for="(item, idx) in receiptData.items" :key="idx">
                        <div>
                            <div class="font-semibold" x-text="item.name"></div>
                            <div class="flex justify-between text-[11px] text-gray-600">
                                <span><span x-text="item.qty"></span> x Rp <span x-text="item.price.toLocaleString('id-ID')"></span></span>
                                <span>Rp <span x-text="(item.qty * item.price).toLocaleString('id-ID')"></span></span>
                            </div>
                        </div>
                    </template>
                </div>

                <!-- Rincian Total -->
                <div class="space-y-1 text-[11px]">
                    <div class="flex justify-between font-bold text-sm">
                        <span>TOTAL</span>
                        <span>Rp <span x-text="receiptData.total.toLocaleString('id-ID')"></span></span>
                    </div>
                    <div class="flex justify-between">
                        <span>TUNAI</span>
                        <span>Rp <span x-text="receiptData.payment.toLocaleString('id-ID')"></span></span>
                    </div>
                    <div class="flex justify-between font-bold">
                        <span>KEMBALI</span>
                        <span>Rp <span x-text="receiptData.change.toLocaleString('id-ID')"></span></span>
                    </div>
                </div>

                <div class="text-center border-t border-dashed border-gray-400 pt-3 mt-4 text-[11px] text-gray-500">
                    <p>Terima kasih atas kunjungan Anda!</p>
                    <p>Sampai jumpa kembali ✂️</p>
                </div>
            </div>

            <!-- Tombol Aksi Modal (Tidak Ikut Tercetak) -->
            <div class="bg-gray-100 px-6 py-3 flex space-x-3 no-print border-t border-gray-200">
                <button @click="printReceipt()" class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 rounded-lg text-xs transition flex items-center justify-center space-x-1">
                    <span>🖨️ Cetak Struk</span>
                </button>
                <button @click="closeReceipt()" class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold py-2 rounded-lg text-xs transition">
                    Selesai / Tutup
                </button>
            </div>
        </div>
    </div>

    <!-- Script Logika Alpine.js -->
    <script>
        function posApp() {
            return {
                cart: [],
                barberId: '',
                barberName: '',
                customerName: '',
                payment: 0,
                showReceipt: false,
                receiptData: {
                    invoice: '',
                    date: '',
                    customer: '',
                    barber: '',
                    items: [],
                    total: 0,
                    payment: 0,
                    change: 0
                },
                get total() {
                    return this.cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
                },
                get change() {
                    return this.payment - this.total;
                },
                updateBarberName(event) {
                    const selectedOption = event.target.options[event.target.selectedIndex];
                    this.barberName = selectedOption.getAttribute('data-name') || '';
                },
                addToCart(id, name, price) {
                    let existing = this.cart.find(item => item.id === id);
                    if (existing) {
                        existing.qty++;
                    } else {
                        this.cart.push({ id, name, price, qty: 1 });
                    }
                },
                increaseQty(index) {
                    this.cart[index].qty++;
                },
                decreaseQty(index) {
                    if (this.cart[index].qty > 1) {
                        this.cart[index].qty--;
                    } else {
                        this.removeFromCart(index);
                    }
                },
                removeFromCart(index) {
                    this.cart.splice(index, 1);
                },
                checkout() {
                    if (this.cart.length === 0) {
                        alert('Keranjang masih kosong!');
                        return;
                    }
                    if (!this.barberId) {
                        alert('Silakan pilih Barber terlebih dahulu!');
                        return;
                    }
                    if (this.payment < this.total) {
                        alert('Uang pembayaran kurang!');
                        return;
                    }

                    // Siapkan data struk
                    const now = new Date();
                    const formattedDate = now.toLocaleDateString('id-ID') + ' ' + now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
                    const randomInv = 'INV-' + Math.floor(100000 + Math.random() * 900000);

                    this.receiptData = {
                        invoice: randomInv,
                        date: formattedDate,
                        customer: this.customerName.trim() !== '' ? this.customerName.trim() : 'Umum / Guest',
                        barber: this.barberName,
                        items: JSON.parse(JSON.stringify(this.cart)),
                        total: this.total,
                        payment: this.payment,
                        change: this.change
                    };

                    // Tampilkan Pop-up Struk
                    this.showReceipt = true;
                },
                printReceipt() {
                    window.print();
                },
                closeReceipt() {
                    this.showReceipt = false;
                    // Reset form untuk transaksi berikutnya
                    this.cart = [];
                    this.payment = 0;
                    this.customerName = '';
                    this.barberId = '';
                    this.barberName = '';
                }
            }
        }
    </script>
</body>
</html>