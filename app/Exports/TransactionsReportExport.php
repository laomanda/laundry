<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class TransactionsReportExport implements FromCollection, WithHeadings, WithMapping
{
    protected $transactions;

    public function __construct(Collection $transactions)
    {
        $this->transactions = $transactions;
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return $this->transactions;
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'Invoice',
            'Pelanggan',
            'Outlet',
            'Kasir',
            'Tanggal Masuk',
            'Batas Waktu',
            'Tanggal Bayar',
            'Subtotal Paket',
            'Biaya Tambahan',
            'Diskon',
            'Pajak',
            'Total Bayar',
            'Status',
            'Pembayaran',
        ];
    }

    /**
     * @var Transaction $transaction
     * @return array
     */
    public function map($transaction): array
    {
        return [
            $transaction->kode_invoice,
            $transaction->customer->nama,
            $transaction->outlet->name,
            $transaction->user->nama,
            $transaction->created_at->format('d/m/Y H:i'),
            \Carbon\Carbon::parse($transaction->batas_waktu)->format('d/m/Y H:i'),
            $transaction->tgl_bayar ? \Carbon\Carbon::parse($transaction->tgl_bayar)->format('d/m/Y H:i') : 'N/A',
            $transaction->total_harga_paket,
            $transaction->biaya_tambahan,
            $transaction->diskon,
            $transaction->pajak,
            $transaction->total_bayar,
            ucfirst($transaction->status),
            ucwords(str_replace('_', ' ', $transaction->dibayar)),
        ];
    }
}
