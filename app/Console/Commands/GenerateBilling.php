<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use App\Models\Invoice;
use App\Models\Member;
use Carbon\Carbon;

#[Signature('billing:generate')]
#[Description('Generate Invoices for Membership')]
class GenerateBilling extends Command
{
    protected $signature = 'billing:generate';
    protected $description = 'Generate billing Invoices';

    /**
     * Execute the console command.
     */
    public function handle(){
        $this->info("Start Generating Invoices");

        $now = Carbon::now();
        $year  = $now->format('Y');
        $month = $now->format('m');
 
        $invoiceNumber = 'INV/'.$year.'/'.$month.'/';

        $activeMembers = Member::where('status','active')->get();  
        $currentPeriod = $now->format('Y-m');

        foreach($activeMembers as $activeMember){
            $invoice = Invoice::where('member_id', $activeMember->id)
                        ->where('invoice_number','like', $invoiceNumber.'%')
                        ->exists();

            if($invoice){
                $this->info("Skipping Invoicesclear");
                continue;
            }

            $subtotal = $activeMember->membership->price;
            $tax = $subtotal * 0.11;
            $total = $subtotal + $tax;
            $generateInvoiceNumber = $this->generateNumberInvoice($currentPeriod,$invoiceNumber);

            Invoice::create([
                'invoice_number' =>$generateInvoiceNumber,
                'subtotal' => $subtotal,
                'tax' => $tax,
                'total' => $total,
                'status' => 'unpaid',
                'member_id' => $activeMember->id
            ]);

            $this->info("Generating Invoices ".$generateInvoiceNumber);
        }

        $this->info("Generating Invoices Done");
    }

    private function generateNumberInvoice($currentPeriod,$invoiceNumber){
        $lastInvoice = Invoice::where('invoice_number','like', $invoiceNumber.'%')->orderByDesc('invoice_number')->first();

        if($lastInvoice){
            $lastNumberInvoice = (int) substr($lastInvoice->invoice_number, -5);
            $nextNumberSequence = $lastNumberInvoice + 1;
        } else {
            $nextNumberSequence = 1;
        }

        return $invoiceNumber.str_pad($nextNumberSequence, 5, '0', STR_PAD_LEFT);
    }
}
