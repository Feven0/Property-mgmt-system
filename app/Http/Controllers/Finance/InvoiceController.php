<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;
use App\Models\Building\BuildingSettings;
use App\Models\Finance\AccountingPeriodMonth;
use App\Models\Properties\Invoice;
use App\Models\Rental\Rental;
use App\Models\Block\Block;
use App\Models\Utilities\Utilities;
use App\Models\Rental\RentalAttachements; 
use App\Models\Tenant\TenantLedgerEntry;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    //
    public function index(Request $request){
        $search = $request->input('search') ?? '';
        $month=AccountingPeriodMonth::where('is_current_month',1)->first();
      
        if(auth()->user()->hasRole('tenant')){
            $invoices=Invoice::where('month_id',$month->id)
            ->where('invoices.tenant_id',auth()->user()->tenant_id)
            ->leftjoin('tenants','tenants.id','invoices.tenant_id')
            ->leftjoin('rentals','rentals.tenant_id','invoices.tenant_id')
            ->leftJoin('buildings', 'rentals.building_id','=', 'buildings.id')
            ->leftjoin('floors','floors.floor_id','rentals.floor_id')
            ->leftjoin('accounting_period_month','accounting_period_month.id','invoices.month_id')
            ->where('tenants.full_name', 'LIKE', "%{$search}%")
            ->select('tenants.full_name','accounting_period_month.name','buildings.name as building',
            'floors.*','invoices.*','invoices.created_at as generated_date','invoices.id as invoice_id')
            ->where('total_amount','>',0)
            ->get();
        }
        else{
            $invoices=Invoice::where('month_id',$month->id)
            ->leftjoin('tenants','tenants.id','invoices.tenant_id')
            ->leftjoin('rentals','rentals.tenant_id','invoices.tenant_id')
            ->leftJoin('buildings', 'rentals.building_id','=', 'buildings.id')
            ->leftjoin('floors','floors.floor_id','rentals.floor_id')
            ->leftjoin('accounting_period_month','accounting_period_month.id','invoices.month_id')
            ->where('tenants.full_name', 'LIKE', "%{$search}%")
            ->select('tenants.full_name','accounting_period_month.name','buildings.name as building',
            'floors.*','invoices.*','invoices.created_at as generated_date','invoices.id as invoice_id')
            ->where('total_amount','>',0)
            ->get();
        }


        
        return view('Rental.invoices',compact('invoices'));
    }
    public function generate() {
        $month = AccountingPeriodMonth::where('is_current_month', 1)->first();
        $already_payed = Invoice::where('month_id',$month->id)
        ->select('tenant_id')->get()->pluck('tenant_id')->toArray();

         $paid_rent_only=Invoice::where('month_id',$month->id)
         ->where('paid_utility',false)
         ->select('tenant_id')->get()->pluck('tenant_id')->toArray();

         $already_payed = array_diff($already_payed, $paid_rent_only);

        $tenants = Rental::whereNotIn('tenant_id', $already_payed)
            ->leftjoin('floors', 'floors.floor_id', 'rentals.floor_id')
            ->leftJoin('blocks', 'rentals.block_id', '=', 'blocks.block_id')
            ->leftjoin('building_settings', 'building_settings.floor_id', 'floors.floor_id')
            ->select('blocks.size_in_kare as area', 'rentals.*')
            ->get();

        foreach ($tenants as $tenant) { 
            // Calculate the total amount for the invoice
            $is_first_payment=Invoice::where('tenant_id',$tenant->tenant_id)->count() == 0 ? true : false;

            $utility=Utilities::where('month_id',$month->id)
            ->where('building_id',$tenant->building_id)
            ->sum('amount');
            $whole_area=Rental::leftjoin('blocks', 'blocks.block_id', 'rentals.block_id')->sum('size_in_kare');
            $special=Block::where('block_id', $tenant->block_id)->first();

            if($special->price_per_kare == null){
            $totalAmount = $tenant->area * BuildingSettings::where('floor_id', $tenant->floor_id)
                ->where('block_id', $tenant->block_id)
                ->where('end_date', '>=', $tenant->contract_end_date)
                ->orderBy('id', 'desc')
                ->pluck('price_per_square_kare')->first(); 
            }else{
                $totalAmount = $tenant->area * $special->price_per_kare;
               
            }

               // check whether only rent is paid excluding utilities payment for this month
               $is_utility_paid=Invoice::where('month_id',$month->id)
               ->where('tenant_id',$tenant->tenant_id)->where('type',1)->exists();

            if($is_first_payment){

                $first_payment_months=Rental::where('tenant_id',$tenant->tenant_id)->pluck('first_payment')->first();
                for($i=0;$i<$first_payment_months;$i++){
                    $invoice = Invoice::create([
                        'tenant_id' => $tenant->tenant_id,
                        'type' => 0,
                        'paid_amount' => 0,
                        'month_id' => $month->id + $i,
                        'total_amount' => $i==0 ? ($totalAmount*$first_payment_months) : 0,
                        'status' => $i==0 ? 'pending' : 'complete'
                    ]);
        // Create the tenant ledger entry using the newly created invoice ID
        // generate only once usin $i 
        if($i == 0) {
            TenantLedgerEntry::create([
                'invoice_id' => $invoice->id, // Use the ID of the created invoice
                'amount' => $totalAmount*$first_payment_months,
                'document_type' => 'invoice',
                'document_no' => '',
                'tenant_id' => $tenant->tenant_id,
                'path' => '',
                'payment_date' => Carbon::now(),
                'approver_id' => null,
            ]);

        }
                }
            }
            if(!$is_first_payment){
            $util_payment= ($utility/$whole_area)*$tenant->area;
            //  dd($utility);
            // use invoice type 0 to indicate first payment
         
            // Create the invoice and capture the created invoice object
           $utilCount=Invoice::where('tenant_id',$tenant->tenant_id)
            ->where('month_id',$month->id)
            ->where('type',1)->count();
            if(!$utilCount > 0){
                $invoice = Invoice::create([
                    'tenant_id' => $tenant->tenant_id,
                    'type' => 1,
                    'paid_amount' => 0,
                    'month_id' => $month->id,
                    'total_amount' =>($is_utility_paid && $utility > 0) ? ( $totalAmount + $util_payment) : $util_payment,
                    'status' => 'pending'
                ]);
            }
          

            // update paid_utility column to prevent re generation
            if($utility > 0){
            Invoice::where('month_id',$month->id)
            ->where('tenant_id',$tenant->tenant_id)
            ->update(['paid_utility'=>true]);
            }
             // Create the tenant ledger entry using the newly created invoice ID
            //  check if there is a tenant ledger generated for this month
            $ledger_generated=TenantLedgerEntry::where('tenant_id',$tenant->tenant_id)
            ->whereBetween('payment_date',[$month->month_start_date,$month->month_end_date])
            ->exists();
             if(!$ledger_generated){
             TenantLedgerEntry::create([
                'invoice_id' => $invoice->id, // Use the ID of the created invoice
                'amount' => $totalAmount,
                'document_type' => 'invoice',
                'document_no' => '',
                'tenant_id' => $tenant->tenant_id,
                'path' => '',
                'payment_date' => Carbon::now(),
                'approver_id' => null,
            ]);
                }
            }
           
        }

        return redirect()->back()->with('success', 'Invoice generated successfully');
    }

    public function show($id)
    {
        $invoice = Invoice::leftJoin('tenants', 'tenants.id', '=', 'invoices.tenant_id')
            ->leftJoin('rentals', 'rentals.tenant_id', '=', 'invoices.tenant_id')
            ->leftJoin('floors', 'floors.floor_id', '=', 'rentals.floor_id')
            ->leftJoin('blocks', 'rentals.block_id', '=', 'blocks.block_id')
            ->leftJoin('buildings', 'rentals.building_id', '=', 'buildings.id')
            ->leftJoin('tenant_ledger_entry', 'tenant_ledger_entry.invoice_id', '=', 'invoices.id')
            // ->where( 'tenant_ledger_entry.document_type', '=', 'payment')
            ->leftJoin('accounting_period_month', 'accounting_period_month.id', '=', 'invoices.month_id')
            ->where('invoices.id',$id)

            ->select(
                'invoices.*',
                'invoices.document_no as ref',
                'tenants.full_name as tenant_name',
                'buildings.name as building_name',
                'buildings.id as building_id',
                'floors.floor_number as floor_number',
                'blocks.block_number as block_number',
                'accounting_period_month.name as month_name',
                'invoices.created_at as generated_date',
                'tenant_ledger_entry.approver_id as approver',
                'tenant_ledger_entry.document_type as document_type',
                'tenant_ledger_entry.document_no as document_no',
                'tenant_ledger_entry.amount as amount_paid'
            )
            ->first();
        $utilities = Utilities::where('building_id', $invoice->building_id)
            ->where('month_id', $invoice->month_id)
            ->get();
    
        $totalOccupiedSize = Block::join('rentals', 'rentals.block_id', '=', 'blocks.block_id')
            ->where('rentals.building_id', $invoice->building_id)
            ->sum('blocks.size_in_kare');
    

            $tenantBlocks = Block::join('rentals', 'rentals.block_id', '=', 'blocks.block_id')
            ->where('rentals.tenant_id', $invoice->tenant_id)
            ->sum('blocks.size_in_kare');
    
        $utilityShares = [];
        foreach ($utilities as $utility) {
            $costPerM2 = $totalOccupiedSize > 0 ? $utility->amount / $totalOccupiedSize : 0;
            $utilityShares[$utility->utility_type] = $tenantBlocks * $costPerM2;
            
        }
        
    $total_utility_payment=(Utilities::where('month_id',$invoice->month_id)
    ->where('building_id',$invoice->building_id)
    ->sum('amount')/  $totalOccupiedSize)*$tenantBlocks;
    $invoice['attachment']=RentalAttachements::where('rental_attachments.tenant_id',$invoice->tenant_id)
    ->leftjoin('invoices','invoices.id','rental_attachments.invoice_id')
    ->where('invoices.month_id',$invoice->month_id)
    ->where('invoices.id',$id)
    ->get();
    
        return view('Rental.show', compact('invoice', 'utilityShares','total_utility_payment'));
    }
    
    function print($id){
        $invoice = Invoice::leftJoin('tenants', 'tenants.id', '=', 'invoices.tenant_id')
        ->leftJoin('rentals', 'rentals.tenant_id', '=', 'invoices.tenant_id')
        ->leftJoin('floors', 'floors.floor_id', '=', 'rentals.floor_id')
        ->leftJoin('blocks', 'rentals.block_id', '=', 'blocks.block_id')
        ->leftJoin('buildings', 'rentals.building_id', '=', 'buildings.id')
        ->leftJoin('tenant_ledger_entry', 'tenant_ledger_entry.invoice_id', '=', 'invoices.id')
        // ->where( 'tenant_ledger_entry.document_type', '=', 'payment')
        ->leftJoin('accounting_period_month', 'accounting_period_month.id', '=', 'invoices.month_id')
        ->where('invoices.id',$id)

        ->select(
            'invoices.*',
            'tenants.full_name as tenant_name',
            'buildings.name as building_name',
            'buildings.id as building_id',
            'floors.floor_number as floor_number',
            'blocks.block_number as block_number',
            'accounting_period_month.name as month_name',
            'invoices.created_at as generated_date',
            'tenant_ledger_entry.approver_id as approver',
            'tenant_ledger_entry.document_type as document_type',
            'tenant_ledger_entry.document_no as document_no',
            'tenant_ledger_entry.amount as amount_paid'
        )
        ->first();
        //  dd($invoice);

    $utilities = Utilities::where('building_id', $invoice->building_id)
        ->where('month_id', $invoice->month_id)
        ->get();

    $totalOccupiedSize = Block::join('rentals', 'rentals.block_id', '=', 'blocks.block_id')
        ->where('rentals.building_id', $invoice->building_id)
        ->sum('blocks.size_in_kare');


        $tenantBlocks = Block::join('rentals', 'rentals.block_id', '=', 'blocks.block_id')
        ->where('rentals.tenant_id', $invoice->tenant_id)
        ->sum('blocks.size_in_kare');

    $utilityShares = [];
    foreach ($utilities as $utility) {
        $costPerM2 = $totalOccupiedSize > 0 ? $utility->amount / $totalOccupiedSize : 0;
        $utilityShares[$utility->utility_type] = $tenantBlocks * $costPerM2;
        
    }
    
$total_utility_payment=(Utilities::where('month_id',$invoice->month_id)
->where('building_id',$invoice->building_id)
->sum('amount')/  $totalOccupiedSize)*$tenantBlocks;
$invoice['attachment']=RentalAttachements::where('rental_attachments.tenant_id',$invoice->tenant_id)
->get();

$pdf = Pdf::loadView('Rental.invoice-print', compact('invoice', 'utilityShares','total_utility_payment'));
return $pdf->download('invoice-' . $invoice->id . '.pdf');
        // return view('Rental.invoice-print', compact('invoice', 'utilityShares','total_utility_payment'));
    }
    
    public function updatePaidAmount(Request $request)
    {       
        //  dd($request);
        $request->validate([
            'paid_amount' => 'required|numeric|min:0', 
            'invoice_id' => 'exists:invoices,id', 
        ]);
    
        $invoice = Invoice::find($request->invoice_id);
        $invoice->paid_amount =  $invoice->paid_amount + $request->paid_amount;
        $invoice->document_no = $request -> document_no;
        $invoice->remaining_amount=$invoice->total_amount-$invoice->paid_amount;
        if($invoice->remaining_amount == 0){
            $invoice->status="complete";
        }
        $invoice->update();
    
        TenantLedgerEntry::create([
            'invoice_id' => $request->invoice_id,
            'amount' => $request->paid_amount,
            'document_type' => 'payment', 
            'document_no' => $request->document_no,
            'tenant_id'=>$request->tenant_id,
            'path'=>$request->path ?? '',
            'payment_date'=>Carbon::now(),
            'approver_id'=>auth()->id()
        ]);
    
        return redirect()->back()->with('success','payment successful');
    }
    



}



