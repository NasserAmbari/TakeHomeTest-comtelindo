<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Member;
use Illuminate\Http\Request;
use Carbon\Carbon;

class InvoiceController extends Controller
{
    public function index(){
        $invoices = Invoice::all();
        return response()->json($invoices);
    }

    public function generateInvoices(){
        $now = Carbon::now();
        $year  = $now->format('Y');
        $month = $now->format('m');
 
        $invoiceNumber = 'INV/'.$year.'/'.$month.'/';

        $activeMembers = Member::where('status','active')->get();  
        $currentPeriod = $now->format('Y-m');

        foreach($activeMembers as $activeMember){
            //Check If Member Has Invoices
            $invoice = Invoice::where('member_id', $activeMember->id)
                        ->where('invoice_number','like', $invoiceNumber.'%')
                        ->exists();


            //If Has Invoice Continue to Next Iterate
            if($invoice){
                continue;
            }

            //Create Field Needed
            $subtotal = $activeMember->membership->price;
            $tax = $subtotal * 0.11;
            $total = $subtotal + $tax;

            //GenerateNumberInvoice
            $generateInvoiceNumber = $this->generateNumberInvoice($currentPeriod,$invoiceNumber);


            //Create New Invoices
            Invoice::create([
                'invoice_number' =>$generateInvoiceNumber,
                'subtotal' => $subtotal,
                'tax' => $tax,
                'total' => $total,
                'status' => 'unpaid',
                'member_id' => $activeMember->id
            ]);
        }
    }

    private function generateNumberInvoice($currentPeriod,$invoiceNumber){

        //Get Last Invoice in Current Period
        $lastInvoice = Invoice::where('invoice_number','like', $invoiceNumber.'%')->orderByDesc('invoice_number')->first();


        //If have any Invoice, create Last Number Invoice and if Doesnt Create First Invoice 
        if($lastInvoice){
            $lastNumberInvoice = (int) substr($lastInvoice->invoice_number, -5);
            $nextNumberSequence = $lastNumberInvoice + 1;
        } else {
            $nextNumberSequence = 1;
        }

        return $invoiceNumber.str_pad($nextNumberSequence, 5, '0', STR_PAD_LEFT);
    }
}
