<?php
namespace App\Http\Controllers\Properties\Reports;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Properties\PurchaseHeader; 
use App\Models\Properties\Supplier; 
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;


class PurchaseReportController extends Controller
{
    
    public function index(Request $request)
    {
        $search = $request->input('search');
        $startDate = $request->input('from_date') ? Carbon::parse($request->input('from_date')) : now()->startOfMonth();
        $endDate = $request->input('to_date') ? Carbon::parse($request->input('to_date')) : now()->endOfMonth();
    
        $query = PurchaseHeader::query()
            ->select('purchase_headers.order_date', 'purchase_headers.reference_no', 'purchase_headers.remark', 'purchase_headers.status', 'suppliers.supplier_name as supplier_name')
            ->leftJoin('suppliers', 'purchase_headers.supplier_id', '=', 'suppliers.id');
    
        if ($request->has('from_date') && $request->has('to_date')) {
            $query->whereBetween('purchase_headers.order_date', [$startDate, $endDate]);
        }
    
        if ($search) {
            $query->where('suppliers.supplier_name', 'like', '%' . $search . '%');
        }
    
        $purchaseData = $query->paginate(10)->withQueryString();
    
        return view('properties.reports.purchase-report', [
            'purchaseData' => $purchaseData,
            'search' => $search,
            'from_date' => $startDate->format('Y-m-d'),
            'to_date' => $endDate->format('Y-m-d'),
        ]);
    }
    
}
