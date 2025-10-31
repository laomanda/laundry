@extends('layouts.panel')

@section('title', 'Entri Transaksi Baru')

@section('page-title', 'Entri Transaksi Baru')
@section('page-subtitle', 'Buat data transaksi laundry baru.')

@section('content')
<form id="transaction-form" class="grid grid-cols-1 lg:grid-cols-5 gap-6">
    @csrf

    <!-- KOLOM KIRI: PELANGGAN & INFO -->
    <div class="lg:col-span-2 space-y-6">
        <div class="card bg-light shadow-lg rounded-2xl">
            <div class="card-header bg-transparent border-b px-6 py-4">
                <h3 class="font-poppins font-semibold text-lg text-dark">Informasi Utama</h3>
            </div>
            <div class="card-body p-6 space-y-4">
                <div>
                    <label for="outlet_id" class="block text-xs font-bold text-gray-700 mb-1">Outlet Transaksi</label>
                    <select id="outlet_id" name="outlet_id"
                        class="w-full px-4 py-2 bg-gray-50 border-2 border-gray-200 rounded-lg" required
                        @if (auth()->user()->role === 'kasir') disabled @endif>

                        @if (auth()->user()->role === 'admin')
                            <option value="">Pilih Outlet</option>
                        @endif

                        @foreach ($outlets as $outlet)
                            <option value="{{ $outlet->id }}" selected>{{ $outlet->name }}</option>
                        @endforeach
                    </select>

                    @if (auth()->user()->role === 'kasir')
                        <input type="hidden" name="outlet_id" value="{{ auth()->user()->outlet_id }}">
                    @endif

                    <div id="outlet_id-error" class="text-red-500 text-xs mt-1"></div>
                </div>
                <div>
                    <label for="customer_id" class="block text-xs font-bold text-gray-700 mb-1">Pilih Pelanggan</label>
                    <select id="customer_id" name="customer_id"
                        class="w-full px-4 py-2 bg-gray-50 border-2 border-gray-200 rounded-lg" required>
                        <option value="">Cari atau Pilih Pelanggan</option>
                        @foreach ($customers as $customer)
                            <option value="{{ $customer->id }}">{{ $customer->nama }} - {{ $customer->tlp }}</option>
                        @endforeach
                    </select>
                    <div id="customer_id-error" class="text-red-500 text-xs mt-1"></div>
                </div>
            </div>
        </div>

        <div class="card bg-light shadow-lg rounded-2xl">
            <div class="card-header bg-transparent border-b px-6 py-4">
                <h3 class="font-poppins font-semibold text-lg text-dark">Detail Tambahan</h3>
            </div>
            <div class="card-body p-6 grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="batas_waktu" class="block text-xs font-bold text-gray-700 mb-1">Batas Waktu</label>
                    <input type="datetime-local" id="batas_waktu" name="batas_waktu" class="w-full px-4 py-2 bg-gray-50 border-2 border-gray-200 rounded-lg" required>
                    <div id="batas_waktu-error" class="text-red-500 text-xs mt-1"></div>
                </div>
                <div>
                    <label for="biaya_tambahan" class="block text-xs font-bold text-gray-700 mb-1">Biaya Tambahan</label>
                    <input type="number" id="biaya_tambahan" name="biaya_tambahan" class="w-full px-4 py-2 bg-gray-50 border-2 border-gray-200 rounded-lg" value="0">
                </div>
                <div>
                    <label for="diskon" class="block text-xs font-bold text-gray-700 mb-1">Diskon (Rp)</label>
                    <input type="number" id="diskon" name="diskon" class="w-full px-4 py-2 bg-gray-50 border-2 border-gray-200 rounded-lg" value="0">
                </div>
                <div>
                    <label for="pajak" class="block text-xs font-bold text-gray-700 mb-1">Pajak (Rp)</label>
                    <input type="number" id="pajak" name="pajak" class="w-full px-4 py-2 bg-gray-50 border-2 border-gray-200 rounded-lg" value="0">
                </div>
                <div class="md:col-span-2">
                    <label for="dibayar" class="block text-xs font-bold text-gray-700 mb-1">Status Pembayaran</label>
                    <select id="dibayar" name="dibayar" class="w-full px-4 py-2 bg-gray-50 border-2 border-gray-200 rounded-lg" required>
                        <option value="belum_dibayar">Belum Dibayar</option>
                        <option value="dibayar">Sudah Dibayar</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <!-- KOLOM KANAN: ITEM CUCUAN & TOTAL -->
    <div class="lg:col-span-3 space-y-6">
        <div class="card bg-light shadow-lg rounded-2xl">
            <div class="card-header bg-transparent border-b px-6 py-4 flex justify-between items-center">
                <h3 class="font-poppins font-semibold text-lg text-dark">Detail Cucian</h3>
                <button type="button" id="add-item-btn" class="btn bg-success hover:bg-opacity-90 text-light font-bold py-2 px-4 rounded-lg flex items-center" disabled>
                    <i class="fas fa-plus mr-2"></i>
                    Tambah Item
                </button>
            </div>
            <div class="card-body p-6">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="text-left text-xs font-bold text-gray-700">
                                <th class="px-2 pb-2">Paket Cucian</th>
                                <th class="px-2 pb-2">Keterangan</th>
                                <th class="px-2 pb-2 w-20">Qty</th>
                                <th class="px-2 pb-2 text-right">Subtotal</th>
                                <th class="px-2 pb-2 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="transaction-items-body"></tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card bg-light shadow-lg rounded-2xl">
             <div class="card-body p-6 space-y-3">
                <div class="flex justify-between items-center text-dark">
                    <span class="font-semibold">Subtotal Items</span>
                    <span id="subtotal-text" class="font-semibold">Rp 0</span>
                </div>
                <div class="flex justify-between items-center text-dark">
                    <span>Biaya Tambahan</span>
                    <span id="biaya-tambahan-text">Rp 0</span>
                </div>
                <div class="flex justify-between items-center text-dark">
                    <span>Diskon</span>
                    <span id="diskon-text">- Rp 0</span>
                </div>
                <div class="flex justify-between items-center text-dark">
                    <span>Pajak</span>
                    <span id="pajak-text">Rp 0</span>
                </div>
                <hr>
                <div class="flex justify-between items-center text-dark">
                    <span class="font-poppins font-bold text-xl">Grand Total</span>
                    <span id="grand-total-text" class="font-poppins font-bold text-xl text-primary">Rp 0</span>
                </div>
                <button type="submit" id="save-transaction-btn" class="w-full mt-4 btn bg-primary hover:bg-opacity-90 text-light font-bold py-3 px-4 rounded-lg transition text-lg">
                    <i class="fas fa-save mr-2"></i>
                    Simpan Transaksi
                </button>
             </div>
        </div>
    </div>
</form>

<template id="item-row-template">
    <tr class="item-row border-t">
        <td class="p-2">
            <select name="items[][package_id]" class="package-select w-full bg-gray-50 border-gray-200 rounded-lg text-sm" required>
                <!-- Opsi paket akan diisi oleh JavaScript -->
            </select>
        </td>
        <td class="p-2"><input type="text" name="items[][keterangan]" class="w-full bg-gray-50 border-gray-200 rounded-lg text-sm" placeholder="Opsional"></td>
        <td class="p-2"><input type="number" name="items[][qty]" class="qty-input w-full bg-gray-50 border-gray-200 rounded-lg text-sm" value="1" step="0.1" required></td>
        <td class="p-2 text-right"><span class="subtotal-item-text">Rp 0</span></td>
        <td class="p-2 text-center"><button type="button" class="remove-item-btn text-red-500 hover:text-red-700"><i class="fas fa-trash"></i></button></td>
    </tr>
</template>
@endsection

@push('scripts')
{{-- Library untuk membuat dropdown bisa dicari --}}
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    const allPackages = @json($packages->groupBy('outlet_id'));
    const formatRupiah = (number) => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(number);

    document.addEventListener('DOMContentLoaded', function () {
        // --- Inisialisasi Select2 ---
        $('#customer_id').select2({
            placeholder: "Cari atau Pilih Pelanggan",
            theme: "classic",
            width: '100%'
        });

        // Hanya inisialisasi Select2 untuk outlet jika rolenya admin
        @if(auth()->user()->role === 'admin')
            $('#outlet_id').select2({
                placeholder: "Pilih Outlet",
                theme: "classic",
                width: '100%'
            });
        @endif

        // --- DEKLARASI ELEMEN ---
        const outletSelect = document.getElementById('outlet_id');
        const addItemBtn = document.getElementById('add-item-btn');
        const itemsBody = document.getElementById('transaction-items-body');
        const itemRowTemplate = document.getElementById('item-row-template');
        const transactionForm = document.getElementById('transaction-form');
        const subtotalText = document.getElementById('subtotal-text');
        const biayaTambahanText = document.getElementById('biaya-tambahan-text');
        const diskonText = document.getElementById('diskon-text');
        const pajakText = document.getElementById('pajak-text');
        const grandTotalText = document.getElementById('grand-total-text');
        const biayaTambahanInput = document.getElementById('biaya_tambahan');
        const diskonInput = document.getElementById('diskon');
        const pajakInput = document.getElementById('pajak');

        const Toast = Swal.mixin({ toast: true, position: 'top-end', showConfirmButton: false, timer: 3000, timerProgressBar: true });
        const showSuccessToast = (message) => { Toast.fire({ icon: 'success', title: message }); };
        const showErrorAlert = (message, errors = {}) => {
            let errorText = message;
            if (Object.keys(errors).length > 0) {
                errorText += '<ul class="text-left list-disc list-inside mt-2">';
                for (const key in errors) { errorText += `<li>${errors[key][0]}</li>`; }
                errorText += '</ul>';
            }
            Swal.fire({ icon: 'error', title: 'Oops...', html: errorText });
        };

        const updateSummary = () => {
            let subtotalItems = 0;
            document.querySelectorAll('.item-row').forEach(row => {
                const packageSelect = row.querySelector('.package-select');
                const selectedOption = packageSelect.options[packageSelect.selectedIndex];
                const harga = parseFloat(selectedOption.dataset.harga) || 0;
                const qty = parseFloat(row.querySelector('.qty-input').value) || 0;
                const itemSubtotal = harga * qty;
                row.querySelector('.subtotal-item-text').textContent = formatRupiah(itemSubtotal);
                subtotalItems += itemSubtotal;
            });
            const biayaTambahan = parseFloat(biayaTambahanInput.value) || 0;
            const diskon = parseFloat(diskonInput.value) || 0;
            const pajak = parseFloat(pajakInput.value) || 0;
            const grandTotal = subtotalItems + biayaTambahan - diskon + pajak;
            subtotalText.textContent = formatRupiah(subtotalItems);
            biayaTambahanText.textContent = formatRupiah(biayaTambahan);
            diskonText.textContent = `- ${formatRupiah(diskon)}`;
            pajakText.textContent = formatRupiah(pajak);
            grandTotalText.textContent = formatRupiah(grandTotal);
        };

        const updatePackageOptions = (row) => {
            const packageSelect = row.querySelector('.package-select');
            const selectedOutletId = outletSelect.value;
            packageSelect.innerHTML = '<option value="">Pilih Paket</option>';
            if (selectedOutletId && allPackages[selectedOutletId]) {
                allPackages[selectedOutletId].forEach(pkg => {
                    const option = new Option(`${pkg.nama_paket}`, pkg.id);
                    option.dataset.harga = pkg.harga;
                    packageSelect.add(option);
                });
            }
        };

        const addItemRow = () => {
            const newRow = itemRowTemplate.content.cloneNode(true);
            updatePackageOptions(newRow.querySelector('.item-row'));
            itemsBody.appendChild(newRow);
            updateSummary();
        };

        // --- EVENT LISTENERS ---
        // jQuery diperlukan untuk event 'change' dari Select2
        $('#outlet_id').on('change', function() {
            itemsBody.innerHTML = '';
            addItemBtn.disabled = !this.value;
            if (this.value) { addItemRow(); }
            updateSummary();
        });

        addItemBtn.addEventListener('click', addItemRow);

        itemsBody.addEventListener('change', (e) => {
            if (e.target.classList.contains('package-select') || e.target.classList.contains('qty-input')) {
                updateSummary();
            }
        });
        itemsBody.addEventListener('click', (e) => {
            if (e.target.closest('.remove-item-btn')) {
                e.target.closest('.item-row').remove();
                updateSummary();
            }
        });

        biayaTambahanInput.addEventListener('input', updateSummary);
        diskonInput.addEventListener('input', updateSummary);
        pajakInput.addEventListener('input', updateSummary);

        transactionForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const saveBtn = document.getElementById('save-transaction-btn');
            saveBtn.disabled = true;
            saveBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Menyimpan...';
            const formData = {
                outlet_id: $('#outlet_id').val(), // Ambil nilai dari Select2
                customer_id: $('#customer_id').val(), // Ambil nilai dari Select2
                batas_waktu: document.getElementById('batas_waktu').value,
                biaya_tambahan: biayaTambahanInput.value,
                diskon: diskonInput.value,
                pajak: pajakInput.value,
                dibayar: document.getElementById('dibayar').value,
                items: []
            };
            document.querySelectorAll('.item-row').forEach(row => {
                formData.items.push({
                    package_id: row.querySelector('.package-select').value,
                    keterangan: row.querySelector('input[name*="keterangan"]').value,
                    qty: row.querySelector('.qty-input').value
                });
            });
            try {
                const response = await fetch('{{ route("transactions.store") }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: JSON.stringify(formData)
                });
                const result = await response.json();
                if (!response.ok) { throw { message: result.message, errors: result.errors }; }
                showSuccessToast('Transaksi berhasil disimpan!');
                window.location.href = `/transactions/${result.data.id}/print`;
            } catch (error) {
                showErrorAlert(error.message, error.errors);
            } finally {
                saveBtn.disabled = false;
                saveBtn.innerHTML = '<i class="fas fa-save mr-2"></i> Simpan Transaksi';
            }
        });

        // --- INISIALISASI HALAMAN ---
        function initializePage() {
            if (outletSelect.value && outletSelect.disabled) {
                // Untuk kasir, aktifkan tombol & tambahkan baris karena outlet sudah terpilih
                addItemBtn.disabled = false;
                addItemRow();
            }
        }

        initializePage();
    });
</script>
@endpush
