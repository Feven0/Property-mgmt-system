<?php

namespace App\Http\Controllers;

use App\Models\Properties\Invoice;
use App\Models\Rental\RentalAttachements;
use App\Models\Tenant\Tenant;
use App\Models\Tenant\TenantLedgerEntry;
use Carbon\Carbon;
use Chapa\Chapa\Chapa;
use Exception;
use Illuminate\Database\Events\TransactionBeginning;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    /**
     * Initialize Rave payment process
     * @return void
     */
    protected $reference;

    public function __construct()
    {
        $this->reference = Chapa::generateReference();
    }
    public function initialize(Request $request)
    {
        //This generates a payment reference
        $reference = Chapa::generateReference();
        
        $tenant=Invoice::where('invoices.id',$request->invoice_id)
        ->leftjoin('tenants','tenants.id','invoices.tenant_id')->first();
        // Enter the details of the payment
        $data = [

            'amount' => $request['amount'],
            'email' => $tenant->email,
            'tx_ref' => $reference,
            'currency' => "ETB",
            'callback_url' => route('callback', [$reference]),
            'first_name' => $tenant->full_name,
            "customization" => [
                "title" => 'Chapa ',
                "description" => "Pay For Building Rent"
            ]
        ];

        try {
            $invoice = Invoice::find($request->invoice_id);
            $invoice->update(["document_no" => $reference, 'status' => 'verifying']);

            RentalAttachements::create([
                'invoice_id' => $request->invoice_id,
                'tenant_id' => $invoice->tenant_id,
                'file_path' => '',
                'attachment_type' => 'invoice from chapa',
            ]);
            TenantLedgerEntry::create([
                'invoice_id' => $request->invoice_id,
                'tenant_id' => $invoice->tenant_id,
                'amount' => $request->amount,
                'path' => '',
                'document_type' => 'payment',
                'document_no' => $reference,
                'payment_date' => Carbon::now()
            ]);

            $payment = Chapa::initializePayment($data);
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'please try again' . $e);
        }

        if ($payment['status'] !== 'success') {
            // notify something went wrong
            return response();
        }

        return redirect()->away($payment['data']['checkout_url']);
    }

    /**
     * Obtain Rave callback information
     * @return void
     */
    public function callback(Request $request, $reference)
    {
        $data = Chapa::verifyTransaction($reference);
        //if payment is successful
        if ($data['status'] ==  'success') {
            TenantLedgerEntry::where('invoice_id', $request->invoice_id)->update(
                [
                    'approver_id' => auth()->id()
                ]
            );
           $invoice= Invoice::find($request->invoice_id);
           $invoice->update([
            'status'=>'complete',
            'paid_amount' => $invoice->total_amount,
            'remaining_amount'=>0
            ]);

            return redirect()->back()->with('success', 'verification successfull');

        } else {
            $invoice= Invoice::find($request->invoice_id)->update(['document_no'=> null]);
            return redirect()->back()->with('error', 'verification failed');
        }
    }
}
