<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Invoice;
use App\Models\Member;
use Carbon\Carbon;

class PaymentController extends Controller
{
    public function paymentMember($id){
        $now = Carbon::now();
        $currentDate = $now->format('Y-m-d');
        $invoiceNumber = $this->getInvoice($now);

        $expiredMembership = Member::where('id', $id)->value('expired_membership');
        $dateExpiredMembership = Carbon::parse($expiredMembership);
        $addOneMonth = $dateExpiredMembership->addMonth()->format("Y-m-d");

        //Check If there any Invoices on Member based on Month using Invoice Number Format
        $checkInvoiceMember = Member::whereHas('invoices',function($query) use ($invoiceNumber){
            $query
                ->where('invoice_number','like', $invoiceNumber.'%');
        })->get();

        //Update Member
        if($checkInvoiceMember){
            $member = Member::find($id);
            $member->update(['expired_membership' => $addOneMonth]);
            $member->invoices()->update([
                'paid_at' => $currentDate,
                'status' => 'paid',
            ]);
        }
    }  

    private function getInvoice($current){
        $year  = $current->format('Y');
        $month = $current->format('m');
        return 'INV/'.$year.'/'.$month.'/';
    }
}
