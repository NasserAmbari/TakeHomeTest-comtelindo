<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Invoice;

class InvoiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $invoices = [
            [
                'invoice_number' => 'INV/2026/07/00001',
                'subtotal' => 200,
                'tax' => 22,
                'total' => 222,
                'status' => 'paid',
                'paid_at' => '2026-10-24',
                'member_id'=>2,
            ],
            [
                'invoice_number' => 'INV/2026/07/00002',
                'subtotal' => 300,
                'tax' => 33,
                'total' => 333,
                'status' => 'unpaid',
                'paid_at' => '2026-10-25',
                'member_id'=>3,
            ],
             [
                'invoice_number' => 'INV/2026/07/00003',
                'subtotal' => 400,
                'tax' => 44,
                'total' => 444,
                'status' => 'paid',
                'paid_at' => '2026-10-26',
                'member_id'=>1,
            ],
        ];

         foreach ($invoices as $invoice) {
            Invoice::create($invoice);
        }
    }
}
