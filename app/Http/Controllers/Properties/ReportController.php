<?php

namespace App\Http\Controllers\Properties;

use App\Exports\DetailFactoryOutstandingExport;
use App\Exports\DetailGrnExport;
use App\Exports\PurchaseDetailExport;
use App\Exports\PurchaseExport;
use App\Exports\SupplierLedgerEntryExport;
use App\Http\Controllers\Controller;
use App\Models\Commons\SupplierLedgerEntry;
use App\Models\CRM\Customer;
use App\Models\CRM\SalesPrice;
use App\Models\Finance\AccountingPeriod;
use App\Models\Finance\AccountingPeriodMonth;
use App\Models\Finance\Holiday;
use App\Models\Procurement\Item;
use App\Models\Procurement\ItemStandard;
use App\Models\Properties\PurchaseHeader;
use App\Models\Properties\PurchaseLine;
use App\Models\Properties\PurchaseReceiveHeader;
use App\Models\Properties\PurchaseReceiveLine;
use App\Models\Procurement\StockBalance;
use App\Models\Procurement\Supplier;
use App\Models\Sales\SalesShipmentHeader;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\HR\Branch;
use App\Models\Procurement\Logistics;
use App\Models\Procurement\PurchasePlan;
use App\Models\Procurement\PurchaseReturnHeader;
use App\Models\Properties\ItemLedgerEntry;
use App\Models\Properties\StoreLocation;
use App\Models\Sales\BranchPlan;
use App\Models\Sales\SalesHeader;
use App\Models\Sales\SalesLine;

use function PHPUnit\Framework\countOf;

class ReportController extends Controller
{

    public function index()
    {
        $accounting_month = AccountingPeriodMonth::where('is_current_month', 1)->first();
        $from_date =   $accounting_month->month_start_date;
        $to_date =    $accounting_month->month_end_date;
        $purchases = PurchaseHeader::count();
        $purchase_month = PurchaseHeader::whereBetween('order_date', [$from_date, $to_date])
            ->count();
        $items = Item::count();
        $suppliers = Supplier::count();
        $stores = StoreLocation::count();

        $last_purchases = PurchaseHeader::select('purchase_headers.*', 'suppliers.tin_number', 'suppliers.supplier_name')
            ->join('suppliers', 'purchase_headers.supplier_id', '=', 'suppliers.id')->orderBy('id', 'desc')->take(5)->get();

        $bincard = ItemLedgerEntry::select(
            'items.description',
            'store_locations.code',
            ItemLedgerEntry::raw("SUM(quantity) as total_quantity"),
        )
            ->leftjoin('store_locations', 'item_ledger_entry.location', '=', 'store_locations.id')
            ->leftjoin('items', 'item_ledger_entry.item_id', '=', 'items.id')
            ->groupBy('items.id', 'items.description', 'store_locations.code')
            ->orderBy('items.description', 'DESC')
            ->get();

        $stock_balance = $this->getStockByLocation();
        $bincard_balance = $this->getBincardByLocation();

        $store_transfer = DB::table('transfer_header')
            ->join('store_locations as transfer_from', 'transfer_header.transfer_from', '=', 'transfer_from.id')
            ->join('store_locations as transfer_to', 'transfer_header.transfer_to', '=', 'transfer_to.id')
            ->select(
                'transfer_header.*',
                'transfer_from.description as transfer_from_description',
                'transfer_to.description as transfer_to_description',
            )->orderBy('id', 'desc')->take(5)->get();

        $grn_report = PurchaseReceiveHeader::where([
            ['grn_unmber', '!=', null],
        ])->orderBy('id', 'desc')->take(5)->get();

        $do_report = SalesShipmentHeader::orderBy('id', 'desc')->take(5)->get();
        $locations = StoreLocation::orderBy('id', 'desc')->get();
        $all_grn = ItemLedgerEntry::where('entry_type', '=', 'purchase_receive')->get()->sum('quantity');
        $all_do = ItemLedgerEntry::where('entry_type', '=', 'sales')->get()->sum('quantity') * -1;
        $factoryOutstandingSummary = PurchaseLine::leftJoin('purchase_headers', 'purchase_lines.purchase_id', '=', 'purchase_headers.id')
            ->whereIn('purchase_headers.status', ['data_encoder', 'finance_approved'])
            ->select(
                DB::raw('SUM(purchase_lines.quantity) as total_quantity'),
                DB::raw('SUM(purchase_lines.quantity_received) as total_quantity_received')
            )
            ->first();

        $totalFactoryOutstanding = $factoryOutstandingSummary->total_quantity - $factoryOutstandingSummary->total_quantity_received;


        $customerOutstandingSummary = SalesLine::leftJoin('sales_header', 'sales_line.sales_header_id', '=', 'sales_header.id')
            ->whereIn('sales_header.status', ['data_encoder', 'payment_finished'])
            ->select(
                DB::raw('SUM(sales_line.quantity) as total_quantity'),
                DB::raw('SUM(sales_line.quantity_shipped) as total_quantity_shiped')
            )
            ->first();
        $top_products = Item::leftJoin('sales_line', 'sales_line.item_id', 'items.id')
            ->select('items.description as description', DB::raw('SUM(sales_line.quantity) as total_purchase'))
            ->groupBy('items.id')
            ->orderBy('total_purchase', 'desc')
            ->take(5)
            ->get();
        $totalCustomerOutstanding = $customerOutstandingSummary->total_quantity - $customerOutstandingSummary->total_quantity_shiped;
        return view(
            'pages.dashboard.purchaser',
            compact(
                'purchases',
                'top_products',
                'totalCustomerOutstanding',
                'totalFactoryOutstanding',
                'items',
                'suppliers',
                'stores',
                'last_purchases',
                'bincard_balance',
                'stock_balance',
                'store_transfer',
                'grn_report',
                'bincard',
                'do_report',
                'purchase_month',
                'all_do',
                'all_grn'
            )
        );
    }

    public function getBincardByLocation()
    {
        $items = Item::get();
        $data = array();
        foreach ($items as $item) {
            array_push(
                $data,
                [
                    'item' => $item->description,
                    'item_id' => $item->id,
                    'sum_aa' => ItemLedgerEntry::where([['item_id', '=', $item->id], ['location', '=', 1]])->sum('quantity'),
                    'sum_bdr' => ItemLedgerEntry::where([['item_id', '=', $item->id], ['location', '=', 2]])->sum('quantity'),
                    'total' => ItemLedgerEntry::where('item_id', '=', $item->id)->sum('quantity'),
                ]
            );
        }
        return $data;
    }

    public function getStockByLocation()
    {
        $items = Item::get();
        $data = array();
        foreach ($items as $item) {
            array_push(
                $data,
                [
                    'item' => $item->description,
                    'item_id' => $item->id,
                    'sum_aa' => StockBalance::where([['item_id', '=', $item->id], ['location_id', '=', 1]])->sum('quantity'),
                    'sum_bdr' => StockBalance::where([['item_id', '=', $item->id], ['location_id', '=', 2]])->sum('quantity'),
                    'total' => StockBalance::where('item_id', '=', $item->id)->sum('quantity'),
                ]
            );
        }
        return $data;
    }

    public function factoryoutstanding(Request $request)
    {
        $purchasereport = DB::table('purchase_headers')
            ->join('purchase_lines', 'purchase_lines.purchase_id', '=', 'purchase_headers.id')
            ->join('suppliers', 'purchase_headers.supplier_id', '=', 'suppliers.id')
            ->leftjoin('store_locations', 'purchase_lines.location_id', '=', 'store_locations.id')
            ->whereIn('purchase_headers.status',['finace_approved','data_encoder'])
            ->select(
                'purchase_lines.*',
                'purchase_headers.supplier_id',
                'purchase_headers.po_number as po_number',
                'purchase_headers.order_date',
                'purchase_headers.reference_no',
                'purchase_headers.payment_type',
                'purchase_headers.id as purchase_header_id',
                'suppliers.supplier_name',
                'store_locations.code',
                'purchase_headers.external_document_no',
            )->groupBy('purchase_lines.purchase_id')
            ->havingRaw('SUM(purchase_lines.quantity_received) < SUM(purchase_lines.quantity)')
            ->where([['item_id', '!=', Null], [function ($query) use ($request) {
                if (($search = $request->search)) {
                    foreach (PurchaseHeader::$searchable as $search_field) {
                        $query->orWhere($search_field, 'LIKE', '%' . $search . '%')->get();
                    }
                }
            }]])->paginate(10);

        return view('pages.procurement.reports.factory-outstanding', compact('purchasereport'));
    }


    public function factoryoutstandingsummary(Request $request)
    {

        $factoryoutstandingsummary = Supplier::leftjoin('purchase_headers', 'purchase_headers.supplier_id', '=', 'suppliers.id')
            ->leftjoin('purchase_lines', 'purchase_lines.purchase_id', '=', 'purchase_headers.id')
            ->whereColumn('purchase_lines.quantity', '<>', 'purchase_lines.quantity_received')
            ->select(
                'suppliers.supplier_name',
                'purchase_headers.id as purchase_id',
            )
            ->groupBy('purchase_headers.supplier_id')->get();


        foreach ($factoryoutstandingsummary as  $items_list) {

            $items_list['items'] = PurchaseLine::where('purchase_id', $items_list['purchase_id'])
                ->leftjoin('items', 'items.id', '=', 'purchase_lines.item_id')
                ->select(
                    'purchase_lines.item_id as item_id',
                    'purchase_lines.id as purchase_line_id',
                    'items.description as item',
                    'purchase_lines.quantity as quantity_in_pcs',
                )->get();
            foreach ($items_list['items'] as  $items_listss) {
                $items_listss['item_standard'] = ItemStandard::where('item_id', $items_listss['item_id'])->sum("std_value");
                $items_listss['quantiy_in_kg'] = (float)($items_listss->quantity_in_pcs) * (float)($items_listss['item_standard']);
            }
        }
        return view('pages.procurement.reports.factory-outstanding-summary', compact('factoryoutstandingsummary'));
    }

    public function grnlist($id)
    {
        $purchase_header = PurchaseHeader::leftjoin('suppliers', 'purchase_headers.supplier_id', '=', 'suppliers.id')
            ->select(
                'purchase_headers.*',
                'suppliers.supplier_name as supplier_name'
            )



            ->where('purchase_headers.id', $id)->first();

        $purchase_receive_count = PurchaseReceiveHeader::where('order_id', $purchase_header->id)->count();

        $purchase_receive_header = PurchaseReceiveHeader::where('order_id', $purchase_header->id)
            ->select(
                'purchase_receive_headers.id as purchase_receive_header_id',
                'purchase_receive_headers.grn_unmber as grn_nunmber',
                'purchase_receive_headers.plate_no as plate_no',
                'purchase_receive_headers.received_date as received_date',


            )->get();

        foreach ($purchase_receive_header as  $purchase_receive_headers) {
            $purchase_receive_headers['purchase_receive_line'] = PurchaseReceiveLine::where('purchase_receive_id', $purchase_receive_headers['purchase_receive_header_id'])
                ->leftjoin('items', 'items.id', 'purchase_receive_lines.item_id')
                ->select(
                    'purchase_receive_lines.quantity as quantity',
                    'items.description as item_description',
                )
                ->get();
        }




        return view('properties.reports.grn-list', compact('purchase_header', 'purchase_receive_header', 'purchase_receive_count'));
    }







    public function factoryoutstandingdetail($id)
    {

        $purchaseheader = PurchaseHeader::find($id);
        $user = User::find($purchaseheader->user_id);
        $purchaseline = PurchaseLine::WHERE([
            ['purchase_id', $id],
        ])
            ->leftjoin('items', 'purchase_lines.item_id', '=', 'items.id')
            ->leftjoin('purchase_headers', 'purchase_lines.purchase_id', '=', 'purchase_headers.id')
            ->leftjoin('unit_of_measures', 'purchase_lines.unit_of_measure_id', '=', 'unit_of_measures.id')
            ->leftjoin('users', 'purchase_headers.user_id', '=', 'users.id')
            ->leftjoin('store_locations', 'purchase_lines.location_id', '=', 'store_locations.id')
            ->select(
                'purchase_lines.*',
                'items.item_no as items_item_no',
                'items.description as items_description',
                'unit_of_measures.code as unit_of_measures_code',
                'unit_of_measures.description as unit_of_measures_description',
                'unit_of_measures.id as unit_of_measures_id',
                'users.id as user_id',
                'users.name',
                'store_locations.code as store_locations_code',
                'store_locations.description as store_locations_description'
            )->get();

        return view('pages.procurement.reports.factory-outstanding-detail', compact('purchaseheader', 'purchaseline', 'user'));
    }

    public function detailgrnreport(Request $request)
    {
        $accounting_month = AccountingPeriodMonth::where('is_current_month', 1)->first();

        $fromDate = $request->input('from_date') ?? $accounting_month->month_start_date;
        $toDate = $request->input('to_date') ?? $accounting_month->month_end_date;
        $search = $request->input('search') ?? $accounting_month->month_end_date;

        $detailgrnreprot = PurchaseReceiveLine::leftjoin('purchase_receive_headers', 'purchase_receive_lines.purchase_receive_id', '=', 'purchase_receive_headers.id')
            ->leftjoin('items', 'items.id', '=', 'purchase_receive_lines.item_id')

            ->leftjoin('purchase_headers', 'purchase_receive_headers.order_id', '=', 'purchase_headers.id')
            ->leftjoin('suppliers', 'purchase_headers.supplier_id', '=', 'suppliers.id')

            ->leftjoin('store_locations', 'purchase_receive_lines.location_id', '=', 'store_locations.id')
            ->select(
                'purchase_receive_headers.received_date',
                'purchase_headers.po_number',
                'purchase_receive_headers.plate_no',
                'purchase_receive_headers.grn_unmber',
                'purchase_headers.external_document_no as external_document_no',
                'suppliers.supplier_name',
                'items.id as item_id',
                'items.description as item_description',
                'purchase_receive_lines.quantity as quantity',
                'purchase_receive_lines.unit_price as unit_price',


            )->whereBetween('purchase_receive_headers.received_date', [$fromDate, $toDate])
            ->orderBy('purchase_receive_headers.received_date', 'desc')->paginate(10);
        foreach ($detailgrnreprot as  $detailgrnreprots) {

            $detailgrnreprots['item_standard'] = ItemStandard::where('item_id', $detailgrnreprots['item_id'])->sum("std_value");
            $detailgrnreprots['item_kg_sum'] = (float)($detailgrnreprots['quantity']) * (float)($detailgrnreprots['item_standard']);
        }


        return view('pages.procurement.reports.detail-grn-report', compact('detailgrnreprot'));
    }






    public function detailfactoryoutstandingreport(Request $request)
    {
        $accounting_month = AccountingPeriodMonth::where('is_current_month', 1)->first();

        $fromDate = $request->input('from_date') ?? $accounting_month->month_start_date;
        $toDate = $request->input('to_date') ?? $accounting_month->month_end_date;
        $search = $request->input('search') ?? $accounting_month->month_end_date;


        $deatilfactoryoutstanding = PurchaseLine::leftjoin('purchase_headers', 'purchase_lines.purchase_id', '=', 'purchase_headers.id')
            ->leftjoin('items', 'items.id', '=', 'purchase_lines.item_id')
            ->leftjoin('suppliers', 'purchase_headers.supplier_id', '=', 'suppliers.id')
            ->leftjoin('store_locations', 'purchase_lines.location_id', '=', 'store_locations.id')
            ->whereIn('purchase_headers.status', ['finace_approved', 'data_encoder'])
            ->whereRaw('purchase_lines.quantity - purchase_lines.quantity_received > 0')
            ->select(
                'purchase_headers.order_date',
                'purchase_headers.po_number',
                'purchase_headers.id as purchase_header_id',
                'suppliers.supplier_name',
                'items.id as item_id',
                'items.description as item_description',
                'purchase_lines.quantity',
                'purchase_lines.quantity_received',
                'purchase_lines.unit_cost as unit_cost_per_pcs',
            )
            ->orderBy('purchase_headers.order_date', 'desc')->paginate(10);

        foreach ($deatilfactoryoutstanding as  $deatilfactoryoutstandings) {

            $deatilfactoryoutstandings['item_standard'] = ItemStandard::where('item_id', $deatilfactoryoutstandings['item_id'])->sum("std_value");
            $deatilfactoryoutstandings['item_kg_sum'] = (float)(($deatilfactoryoutstandings['quantity'] - $deatilfactoryoutstandings['quantity_received'])) * (float)($deatilfactoryoutstandings['item_standard']);
            $deatilfactoryoutstandings['unit_cost_per_kg'] = (float)($deatilfactoryoutstandings['unit_cost_per_pcs']) / (float)($deatilfactoryoutstandings['item_standard']);
            $deatilfactoryoutstandings['total_cost_before_vat'] = (float)($deatilfactoryoutstandings['unit_cost_per_pcs']) * (float)(($deatilfactoryoutstandings['quantity'] - $deatilfactoryoutstandings['quantity_received']));
        }


        return view('pages.procurement.reports.detail-factory-outstanding-report', compact('deatilfactoryoutstanding'));
    }












    public function supplierledgerentry(Request $request)
    {
        $customerledger = DB::table('supplier_ledger_entry')
            ->leftJoin('suppliers', 'suppliers.id', '=', 'supplier_ledger_entry.supplier_id')
            ->leftJoin('bank', 'bank.id', '=', 'supplier_ledger_entry.bank_id')
            ->leftJoin('users', 'users.id', '=', 'supplier_ledger_entry.user_id')
            ->select(
                'supplier_ledger_entry.*',
                'bank.name as bank_name',
                'bank.branch as bank_branch',
                'users.name as user_name',
                'suppliers.supplier_name as supplier_name',
            )->orderBy('posting_date', 'desc')
            ->where([['supplier_id', '!=', Null], [function ($query) use ($request) {
                if (($search = $request->search)) {
                    foreach (SupplierLedgerEntry::$searchable as $search_field) {
                        $query->orWhere($search_field, 'LIKE', '%' . $search . '%')->get();
                    }
                }
            }]])
            ->paginate(10);

        return view('pages.procurement.reports.supplier-ledger', compact('customerledger'));
    }

    public function detailprocurmentreport(Request $request)
    {

        $accounting_month = AccountingPeriodMonth::where('is_current_month', 1)->first();
        $fromDate = $request->input('from_date') ?? $accounting_month->month_start_date;
        $toDate = $request->input('to_date') ?? $accounting_month->month_end_date;
        $search = $request->input('search') ?? $accounting_month->month_end_date;

        $purchaseline =  PurchaseLine::leftjoin('items', 'purchase_lines.item_id', '=', 'items.id')
            ->leftjoin('purchase_headers', 'purchase_lines.purchase_id', '=', 'purchase_headers.id')
            ->leftjoin('store_locations', 'purchase_lines.location_id', '=', 'store_locations.id')
            ->leftjoin('unit_of_measures', 'purchase_lines.unit_of_measure_id', '=', 'unit_of_measures.id')
            ->leftjoin('suppliers', 'purchase_headers.supplier_id', '=', 'suppliers.id')

            ->select(
                'items.id as item_id',
                'suppliers.supplier_name as supplier_name',
                'purchase_headers.order_date as order_date',
                'items.item_no as item_no',
                'items.description as items_description',
                'purchase_headers.po_number as po_number',
                'purchase_headers.payment_type as payment_type',
                'store_locations.description as store_locations_description',
                'purchase_lines.unit_cost as unit_cost',
                'purchase_lines.quantity as quantity',
            )
            ->whereBetween('purchase_headers.order_date', [$fromDate, $toDate])
            ->orderBy('purchase_headers.id', 'desc')->paginate(10);


        foreach ($purchaseline as  $purchaselines) {

            $purchaselines['item_standard'] = ItemStandard::where('item_id', $purchaselines['item_id'])->sum("std_value");

            $purchaselines['item_kg_sum'] = (float)($purchaselines['quantity']) * (float)($purchaselines['item_standard']);
            $purchaselines['unit_cost_per_kg'] = (float)($purchaselines['unit_cost']) / (float)($purchaselines['item_standard']);
            $purchaselines['total_cost_before_vat'] = (float)($purchaselines['unit_cost']) * (float)($purchaselines['quantity']);
        }
        return view('pages.procurement.reports.detail-purchase-report', compact('purchaseline'));
    }
    public function exportdetailfactoryoutstandingreport(Request $request)
    {
        // $accounting_month = AccountingPeriodMonth::where('is_current_month', 1)->first();
        // $from_date=   $request->input('from_date')  ?? $accounting_month->month_start_date;
        // $to_date =    $request->input('to_date')  ?? $accounting_month->month_end_date;
        $mytime = Carbon::now()->toDateTimeString();
        return Excel::download(new DetailFactoryOutstandingExport(), $mytime . '_detail_factory_outstanding_report.xlsx');
    }

    public function exportdetailgrnreport(Request $request)
    {
        $accounting_month = AccountingPeriodMonth::where('is_current_month', 1)->first();
        $from_date =   $request->input('from_date')  ?? $accounting_month->month_start_date;
        $to_date =    $request->input('to_date')  ?? $accounting_month->month_end_date;
        $mytime = Carbon::now()->toDateTimeString();
        return Excel::download(new DetailGrnExport($from_date, $to_date), $mytime . '_detail_grn_report.xlsx');
    }

    public function exportdetailprocurmentreport(Request $request)
    {
        $accounting_month = AccountingPeriodMonth::where('is_current_month', 1)->first();
        $from_date =   $request->input('from_date')  ?? $accounting_month->month_start_date;
        $to_date =    $request->input('to_date')  ?? $accounting_month->month_end_date;
        $current_time = Carbon::now()->toDateTimeString();
        return Excel::download(new PurchaseDetailExport($from_date, $to_date), $current_time . '_detail_purchase_report.csv');
    }

    public function exportPurchaseReportToExel(Request $request)
    {
        $accounting_month = AccountingPeriodMonth::where('is_current_month', 1)->first();
        $from_date =  $request->input('from_date') ?? $accounting_month->month_start_date;
        $to_date  =   $request->input('to_date')  ?? $accounting_month->month_end_date;

        return Excel::download(new PurchaseExport($from_date, $to_date), 'purchaserepor.xlsx');
    }
    public function exportsupplierledgerentrytoexel(Request $request)
    {
        return Excel::download(new SupplierLedgerEntryExport(), 'supplier_ledger_entry_report.csv');
    }

    public function factoryoutstandingExcelFormatReport()
    {
        $items = Item::where('product_group_code', '!=', 1)
            ->leftjoin('purchase_lines', 'purchase_lines.item_id', 'items.id')
            ->leftjoin('item_standard', 'item_standard.item_id', 'items.id')
            ->whereRaw('purchase_lines.quantity - purchase_lines.quantity_received > 0')
            ->where('items.item_category_code', 1)
            ->select(
                'items.*',
                'item_standard.std_value'

            )
            ->groupBy('items.id')
            ->orderBy('items.id')
            ->get();
        $suppliers = DB::table('purchase_lines')
            ->join('purchase_headers', 'purchase_lines.purchase_id', '=', 'purchase_headers.id')
            ->join('suppliers', 'purchase_headers.supplier_id', '=', 'suppliers.id')
            ->leftjoin('store_locations', 'purchase_lines.location_id', '=', 'store_locations.id')
            ->leftjoin('items', 'items.id', 'purchase_lines.item_id')
            ->where('items.item_category_code', 1)
            ->where('purchase_headers.status', '=', 'finace_approved')
            ->orWhere('purchase_headers.status', '=', 'data_encoder')
            ->select(
                'purchase_lines.*',
                'purchase_headers.supplier_id',
                'purchase_headers.po_number as po_number',
                'purchase_headers.order_date',
                'purchase_headers.reference_no',
                'purchase_headers.payment_type',
                'purchase_headers.id as purchase_header_id',
                'suppliers.supplier_name',
                'store_locations.code',
                'suppliers.id as suppliers_id'
            )->groupBy('purchase_headers.supplier_id')
            ->havingRaw('SUM(purchase_lines.quantity_received) < SUM(purchase_lines.quantity)')
            ->get();
        $purchasereport = PurchaseLine::leftjoin('purchase_headers', 'purchase_lines.purchase_id', '=', 'purchase_headers.id')
            ->leftjoin('suppliers', 'purchase_headers.supplier_id', '=', 'suppliers.id')
            ->leftjoin('items', 'items.id', '=', 'purchase_lines.item_id')
            ->leftjoin('item_standard', 'item_standard.item_id', 'items.id')
            ->whereIn('purchase_headers.status', ['finace_approved', 'data_encoder'])
            ->whereRaw('purchase_lines.quantity - purchase_lines.quantity_received > 0')
            ->select(
                'purchase_headers.id as purchase_header_id',
                'suppliers.supplier_name',
                'suppliers.id as supplier_id',
                'items.id as item_id',
                'items.description as item_description',
                'item_standard.std_value as item_std',
                'purchase_lines.quantity',
                'purchase_lines.quantity_received',
            )
            ->get();
        $current_time = Carbon::now();
        return view('pages.procurement.reports.monthly-reports.factoryoutstanding-excelformat-report', compact('items', 'suppliers', 'purchasereport', 'current_time'));
    }
    public function monthlyReports(Request $request)
    {
        $year_id = $request->yearFilter ?? AccountingPeriod::where('is_current_year', 1)->first()->id;
        $accounting_month = AccountingPeriodMonth::where('is_current_month', 1)->first();
        $All_months = AccountingPeriodMonth::where('accounting_period_id', $year_id)
            ->get();
        $All_years = AccountingPeriod::all();
        $defaultYear = AccountingPeriod::where('id', $year_id)->pluck('name')->first();
        $month_start_date = $request->input('from_date') ?? $accounting_month->month_start_date;
        $month_end_date = $request->input('to_date') ?? $accounting_month->month_end_date;
        $monthly_purchase = PurchaseLine::leftJoin('purchase_headers', 'purchase_headers.id', 'purchase_lines.purchase_id')
            ->leftJoin('suppliers', 'purchase_headers.supplier_id', 'suppliers.id')
            ->leftJoin('items', 'purchase_lines.item_id', '=', 'items.id')
            ->leftJoin('item_standard', 'item_standard.item_id', 'items.id')
            ->leftJoin('item_categories', 'items.item_category_code', 'item_categories.id')
            ->whereIn('purchase_headers.status', ['finace_approved', 'data_encoder'])
            ->select(
                'suppliers.*',
                'purchase_headers.*',
                DB::raw('SUM(purchase_lines.quantity * item_standard.std_value) as purchasing_quantity'),
                'item_categories.description as rebar_type',
                DB::raw('SUM(purchase_lines.quantity * purchase_lines.unit_cost * 1.15) as total_cost')
            )
            ->whereBetween('purchase_headers.order_date', [$month_start_date, $month_end_date])
            ->where('items.item_category_code', 1)

            ->groupBy('suppliers.id')
            ->get();

        $sum = PurchaseHeader::leftjoin('suppliers', 'purchase_headers.supplier_id', 'suppliers.id')
            ->whereBetween('order_date', [$month_start_date, $month_end_date])
            ->select('suppliers.*', 'purchase_headers.*')
            ->whereIn('purchase_headers.status', ['finace_approved', 'data_encoder'])
            ->sum('purchase_headers.total_cost');
            $month_name = Carbon::parse($month_start_date)->format('F-Y');
        return view(
            'pages.procurement.reports.monthly-reports.supplier-contribution',
            compact('monthly_purchase', 'sum', 'All_months', 'All_years', 'defaultYear', 'year_id','month_name')
        );
    }
    public function creditRatio(Request $request)
    {
        $accounting_month = AccountingPeriodMonth::where('is_current_month', 1)->first();
        $from_date =  $request->from_date ?? $accounting_month->month_start_date;
        $to_date = $request->to_date ??    $accounting_month->month_end_date;
        $curent_month_id = $request->month_id ??  $accounting_month->id;
        $year_id = $request->yearFilter ?? AccountingPeriod::where('is_current_year', 1)->first()->id;
        $All_years = AccountingPeriod::all();
        $All_months = AccountingPeriodMonth::where('accounting_period_id', $year_id)
            ->get();
        $purchase_info = PurchaseHeader::leftjoin('suppliers', 'purchase_headers.supplier_id', 'suppliers.id')
            ->select(
                'suppliers.*',
                'purchase_headers.*',
                DB::raw('SUM(purchase_headers.total_cost) as total_cost'),
            )
            ->whereBetween('purchase_headers.order_date', [$from_date, $to_date])
            ->whereIn('purchase_headers.status', ['data_encoder', 'finace_approved'])
            ->groupBy('suppliers.id')
            ->get();
        $current_month_target = PurchasePlan::where('plan_month', $curent_month_id)
            ->select(
                DB::raw('(purchase_plan.target_amount * (purchase_plan.credit_percentage/100)) as credit_target'),
            )

            ->first();
        $month_name = Carbon::parse($from_date)->format('F-Y');
        return view('pages.procurement.reports.monthly-reports.credit-ratio', compact('purchase_info', 'current_month_target', 'All_years', 'All_months', 'year_id','month_name'));
    }
    public function mtdPerformance(Request $request)
    {
        $accounting_month = AccountingPeriodMonth::where('is_current_month', 1)->first();
        $startDate =  $request->from_date ?? $accounting_month->month_start_date;
        $endDate = $request->to_date ??    $accounting_month->month_end_date;
        $curent_month_id = $request->month_id ??  $accounting_month->id;
        $year_id = $request->yearFilter ?? AccountingPeriod::where('is_current_year', 1)->first()->id;
        $All_years = AccountingPeriod::all();
        $All_months = AccountingPeriodMonth::where('accounting_period_id', $year_id)
            ->get();

        $workingDays = $this->getWorkingDays($startDate, $endDate);
        $weeks =  $this->divideIntoWeeks($workingDays);
        $explodedArray = [];
        $current_month = AccountingPeriodMonth::where('accounting_period_month.id', $curent_month_id)->leftjoin('accounting_period', 'accounting_period.id', 'accounting_period_month.accounting_period_id')
            ->select(
                'accounting_period.name as year',
                'accounting_period_month.name as month',
                'accounting_period_month.month_start_date'
            )
            ->first();
        $month_name = Carbon::parse($current_month->month_start_date)->format('F-Y');
        foreach ($weeks as $key => $value) {

            $startOfWeek = $value[0]['date']->toDateString();
            $endOfWeek = $value[count($value) - 1]['date']->toDateString();

            $purchaseAmount = PurchaseLine::leftJoin('purchase_headers', 'purchase_lines.purchase_id', 'purchase_headers.id')
                ->whereBetween('order_date', [$startOfWeek, $endOfWeek])
                ->leftJoin('items', 'purchase_lines.item_id', '=', 'items.id')
                ->where('items.item_category_code', 1)
                ->select(DB::raw('SUM(purchase_lines.amount_including_vat) as grand_total'))
                ->pluck('grand_total')
                ->first();

            $purchase_plan = PurchasePlan::leftjoin('accounting_period_month', 'accounting_period_month.id', 'purchase_plan.plan_month')
                ->select('purchase_plan.target_amount', 'purchase_plan.target_ton')
                ->where('plan_month', $curent_month_id)
                ->first();
            $ton = PurchaseHeader::whereBetween('order_date', [$startOfWeek, $endOfWeek])
                ->leftjoin('purchase_lines', 'purchase_lines.purchase_id', 'purchase_headers.id')
                ->leftJoin('items', 'purchase_lines.item_id', '=', 'items.id')
                ->leftjoin('item_standard', 'item_standard.item_id', 'items.id')
                ->select(
                    DB::raw('(SUM((purchase_lines.quantity) * item_standard.std_value)/1000) as purchase_in_ton')
                )
                ->where('items.item_category_code', 1)
                ->pluck('purchase_in_ton')->first();
            $explodedArray[] = [
                'count' => count($value),
                'total' => $purchaseAmount,
                'target' => (($purchase_plan->target_amount ?? 0) / count($workingDays)) * count($value),
                'ton_target' => (($purchase_plan->target_ton ?? 0) / count($workingDays)) * count($value),
                'ton' => $ton

            ];
        }

        return view('pages.procurement.reports.monthly-reports.mtd-performance', compact(
            'explodedArray',
            'workingDays',
            'All_years',
            'All_months',
            'year_id',
            'month_name'
        ));
    }
    function getWorkingDays($startDate, $endDate)
    {
        $startDate = Carbon::parse($startDate)->startOfDay();
        $endDate = Carbon::parse($endDate)->startOfDay();
        $holidays = Holiday::all()->pluck('date')->toArray();
        $workingDays = [];
        while ($startDate <= $endDate) {
            if ($startDate->isWeekday() || $startDate->dayOfWeek === Carbon::SATURDAY  && !in_array($startDate->toDateString(), $holidays)) {
                $workingDays[] = [
                    'date' => $startDate->copy(),
                    'day' => $startDate->isoFormat('dddd')
                ];
            }
            $startDate->addDay();
        }
        $workingDays = array_filter($workingDays, function ($day) use ($holidays) {
            return !in_array($day['date']->toDateString(), $holidays);
        });
        return $workingDays;
    }
    function divideIntoWeeks($workingDays)
    {
        $weeks = [];

        foreach ($workingDays as $day) {
            $weekNumber = $day['date']->weekOfYear;

            if (!isset($weeks[$weekNumber])) {
                $weeks[$weekNumber] = [];
            }

            $weeks[$weekNumber][] = $day;
        }

        return $weeks;
    }
    public function mtdPurchase(Request $request)
    {
        $year_id = $request->yearFilter ?? AccountingPeriod::where('is_current_year', 1)->first()->id;
        $accounting_month = AccountingPeriodMonth::where('is_current_month', 1)->first();
        $All_months = AccountingPeriodMonth::where('accounting_period_id', $year_id)
            ->get();
        $All_years = AccountingPeriod::all();
        $defaultYear = AccountingPeriod::where('id', $year_id)->pluck('name')->first();
        $month_start_date = $request->input('from_date') ?? $accounting_month->month_start_date;
        $month_end_date = $request->input('to_date') ?? $accounting_month->month_end_date;
        $month = AccountingPeriodMonth::where('month_start_date', $month_start_date)
            ->where('month_end_date', $month_end_date)->select('id', 'name')->first();
        $target = PurchasePlan::where('plan_month', $month->id)
        ->where('item_category', 'rebar')
        ->select('target_amount')->first();
        $builder_target=PurchasePlan::where('plan_month', $month->id)
        ->where('item_category', 'non-rebar')
        ->select('target_amount')->first();
        $target_ton = PurchasePlan::where('plan_month', $month->id)->select('target_ton')->first();
        $purchases = PurchaseHeader::whereBetween('order_date', [$month_start_date, $month_end_date])
            ->leftjoin('purchase_lines', 'purchase_lines.purchase_id', 'purchase_headers.id')
            ->leftjoin('items', 'items.id', '=', 'purchase_lines.item_id')
            ->where('items.item_category_code', 1)
            ->sum('purchase_lines.amount_including_vat');
        $builder_purchases = PurchaseHeader::whereBetween('order_date', [$month_start_date, $month_end_date])
            ->leftjoin('purchase_lines', 'purchase_lines.purchase_id', 'purchase_headers.id')
            ->leftjoin('items', 'items.id', '=', 'purchase_lines.item_id')
            ->where('items.item_category_code', '!=',1)
            ->sum('purchase_lines.amount_including_vat');    
        $previous_year = AccountingPeriod::where('name', $defaultYear - 1)->first();
        $previous_year_month = AccountingPeriodMonth::where('accounting_period_id', $previous_year->id)
            ->where('name', $month->name)
            ->select('month_start_date', 'month_end_date')->first();
        if ($previous_year_month != null) {
            $purchases_previous = PurchaseHeader::whereBetween('order_date', [$previous_year_month->month_start_date, $previous_year_month->month_end_date])
                ->leftjoin('purchase_lines', 'purchase_lines.purchase_id', 'purchase_headers.id')
                ->leftjoin('items', 'items.id', '=', 'purchase_lines.item_id')
                ->where('items.item_category_code', 1)
                ->sum('purchase_lines.amount_including_vat');
                $builder_previous_year_purchase = PurchaseHeader::whereBetween('order_date', [$previous_year_month->month_start_date, $previous_year_month->month_end_date])
                ->leftjoin('purchase_lines', 'purchase_lines.purchase_id', 'purchase_headers.id')
                ->leftjoin('items', 'items.id', '=', 'purchase_lines.item_id')
                ->where('items.item_category_code','!=' ,1)
                ->sum('purchase_lines.amount_including_vat');
        } else {
            $purchases_previous = 0;
            $builder_previous_year_purchase=0;
        }
        $purchase_ton = PurchaseLine::leftjoin('purchase_headers', 'purchase_lines.purchase_id', 'purchase_headers.id')
            ->leftjoin('items', 'items.id', '=', 'purchase_lines.item_id')
            ->leftjoin('item_standard', 'item_standard.item_id', 'items.id')
            ->where('items.item_category_code', 1)
            ->whereIn('purchase_headers.status', ['data_encoder', 'finace_approved'])
            ->whereBetween('order_date', [$month_start_date, $month_end_date])
            ->select(
                DB::raw('(SUM((purchase_lines.quantity) * item_standard.std_value)/1000) as purchase_in_ton')
            )
            ->pluck('purchase_in_ton')
            ->first();
        if ($previous_year_month != null) {
            $previous_purchase_ton = PurchaseLine::leftjoin('purchase_headers', 'purchase_lines.purchase_id', 'purchase_headers.id')
                ->leftjoin('items', 'items.id', '=', 'purchase_lines.item_id')
                ->leftjoin('item_standard', 'item_standard.item_id', 'items.id')
                ->where('items.item_category_code', 1)
                ->whereIn('purchase_headers.status', ['data_encoder', 'finace_approved'])
                ->whereBetween('order_date', [$previous_year_month->month_start_date, $previous_year_month->month_end_date])
                ->select(
                    DB::raw('(SUM((purchase_lines.quantity) * item_standard.std_value)/1000) as purchase_in_ton')
                )
                ->pluck('purchase_in_ton')
                ->first();
        } else {
            $previous_purchase_ton = 0;
        }
        $month_name = Carbon::parse($month_start_date)->format('F-Y');
        return view('pages.procurement.reports.monthly-reports.mtd-purchase', compact(
            'All_years',
            'All_months',
            'year_id',
            'defaultYear',
            'purchases',
            'month',
            'target',
            'target_ton',
            'purchases_previous',
            'purchase_ton',
            'previous_purchase_ton',
            'month_name',
            'builder_purchases',
            'builder_target',
            'builder_previous_year_purchase'
        ));
    }
    public function deliveredStocks(Request $request)
    {
        $year_id = $request->yearFilter ?? AccountingPeriod::where('is_current_year', 1)->first()->id;
        $accounting_month = AccountingPeriodMonth::where('is_current_month', 1)->first();
        $All_months = AccountingPeriodMonth::where('accounting_period_id', $year_id)
            ->get();
        $All_years = AccountingPeriod::all();
        $defaultYear = AccountingPeriod::where('id', $year_id)->pluck('name')->first();
        $month_start_date = $request->input('from_date') ?? $accounting_month->month_start_date;
        $month_end_date = $request->input('to_date') ?? $accounting_month->month_end_date;
        $month_name = Carbon::parse($month_start_date)->format('F-Y');
        $branchs=SalesHeader::leftjoin('branch','sales_header.branch_id','branch.id')
        ->whereBetween('sales_header.order_date',[$month_start_date,$month_end_date])
        ->groupBy('branch.id')
        ->get();
        foreach ($branchs as $value) {
         $value->total_delivered =  SalesShipmentHeader::leftjoin('sales_shipment_line','sales_shipment_line.sales_shipment_id','sales_shipment_header.id')
            ->leftjoin('sales_header','sales_header.id','sales_shipment_header.sales_header_id')
            ->leftjoin('branch','sales_header.branch_id','branch.id')
            ->where('branch.id',$value->id)
            ->leftjoin('items','sales_shipment_line.item_id','items.id')
            ->leftjoin('item_standard', 'item_standard.item_id', 'items.id')
            ->where('items.item_category_code', 1)
            ->whereBetween('sales_shipment_header.shipment_date',[$month_start_date,$month_end_date])
            ->select('sales_shipment_line.*',
            'sales_shipment_header.shipment_date',
            'branch.id as branch_id',
                 DB::raw('(SUM((sales_shipment_line.quantity) * item_standard.std_value)/1000) as delivered_in_ton',
            ))
          -> pluck ('delivered_in_ton')->first();
             }
        $workingDays = $this->getWorkingDays($month_start_date, $month_end_date);
        $weeks =  $this->divideIntoWeeks($workingDays);
        foreach ($weeks as $key => $value) {

            $startOfWeek = $value[0]['date']->toDateString();
            $endOfWeek = $value[count($value) - 1]['date']->toDateString();
            foreach ($branchs as $value) {
               $weeks[$key][$value->name] =  SalesShipmentHeader::leftjoin('sales_shipment_line','sales_shipment_line.sales_shipment_id','sales_shipment_header.id')
               ->leftjoin('sales_header','sales_header.id','sales_shipment_header.sales_header_id')
               ->leftjoin('branch','sales_header.branch_id','branch.id')
               ->where('branch.id',$value->id)
               ->leftjoin('items','sales_shipment_line.item_id','items.id')
               ->leftjoin('item_standard', 'item_standard.item_id', 'items.id')
               ->where('items.item_category_code', 1)
               ->whereBetween('sales_shipment_header.shipment_date',[$startOfWeek,$endOfWeek])
               ->select('sales_shipment_line.*',
               'sales_shipment_header.shipment_date',
               'branch.id as branch_id',
                    DB::raw('(SUM((sales_shipment_line.quantity) * item_standard.std_value)/1000) as delivered_in_ton',
               ))
             -> pluck ('delivered_in_ton')->first();
                }
                $weeks[$key]['total'] =  SalesShipmentHeader::leftjoin('sales_shipment_line','sales_shipment_line.sales_shipment_id','sales_shipment_header.id')
                ->leftjoin('sales_header','sales_header.id','sales_shipment_header.sales_header_id')
                ->leftjoin('items','sales_shipment_line.item_id','items.id')
                ->leftjoin('item_standard', 'item_standard.item_id', 'items.id')
                ->where('items.item_category_code', 1)
                ->whereBetween('sales_shipment_header.shipment_date',[$startOfWeek,$endOfWeek])
                ->select('sales_shipment_line.*',
                     DB::raw('(SUM((sales_shipment_line.quantity) * item_standard.std_value)/1000) as delivered_in_ton',
                ))
              -> pluck('delivered_in_ton')->first();

        }


        $total_delivered=0;
        foreach($branchs as $branch){
            $total_delivered += $branch->total_delivered;
        }
        return view('pages.procurement.reports.monthly-reports.delivered-stocks', compact(
            'All_years',
            'All_months',
            'year_id',
            'defaultYear',
            'branchs',
            'total_delivered',
            'month_name',
            'weeks'
        ));
    }
    public function receivedStocks(Request $request){
        $year_id = $request->yearFilter ?? AccountingPeriod::where('is_current_year', 1)->first()->id;
        $accounting_month = AccountingPeriodMonth::where('is_current_month', 1)->first();
        $All_months = AccountingPeriodMonth::where('accounting_period_id', $year_id)
            ->get();
        $All_years = AccountingPeriod::all();
        $defaultYear = AccountingPeriod::where('id', $year_id)->pluck('name')->first();
        $month_start_date = $request->input('from_date') ?? $accounting_month->month_start_date;
        $month_end_date = $request->input('to_date') ?? $accounting_month->month_end_date;
        $month_name = Carbon::parse($month_start_date)->format('F-Y');
        $suppliers=PurchaseHeader::leftjoin('suppliers','purchase_headers.supplier_id','suppliers.id')
        ->leftjoin('purchase_receive_headers','purchase_receive_headers.order_id','purchase_headers.id')
        ->leftjoin('purchase_receive_lines','purchase_receive_lines.purchase_receive_id','purchase_receive_headers.id')
        ->leftjoin('items','purchase_receive_lines.item_id','items.id')
        ->leftjoin('item_standard', 'item_standard.item_id', 'items.id')
        ->where('items.item_category_code', 1)
        ->whereBetween('purchase_receive_headers.received_date',[$month_start_date,$month_end_date])
        ->groupBy('suppliers.id')
        ->get();
        // dd($suppliers);
        foreach ($suppliers as $value) {
         $value->total_delivered =  PurchaseReceiveHeader::leftjoin('purchase_receive_lines','purchase_receive_lines.purchase_receive_id','purchase_receive_headers.id')
            ->leftjoin('purchase_headers','purchase_headers.id','purchase_receive_headers.order_id')
            ->leftjoin('suppliers','suppliers.id','purchase_headers.supplier_id')
            ->where('suppliers.id',$value->supplier_id)
            ->leftjoin('items','purchase_receive_lines.item_id','items.id')
            ->leftjoin('item_standard', 'item_standard.item_id', 'items.id')
            ->where('items.item_category_code', 1)
            ->whereBetween('purchase_receive_headers.received_date',[$month_start_date,$month_end_date])
            ->select('purchase_receive_lines.*',
            'purchase_receive_headers.received_date',
            'suppliers.id as branch_id',
                 DB::raw('(SUM((purchase_receive_lines.quantity) * item_standard.std_value)/1000) as delivered_in_ton',
            ))
          -> pluck ('delivered_in_ton')->first();
             }
        $workingDays = $this->getWorkingDays($month_start_date, $month_end_date);
        $weeks =  $this->divideIntoWeeks($workingDays);
        foreach ($weeks as $key => $value) {

            $startOfWeek = $value[0]['date']->toDateString();
            $endOfWeek = $value[count($value) - 1]['date']->toDateString();
            foreach ($suppliers as $value) {
               $weeks[$key][$value->supplier_name] =  PurchaseReceiveHeader::leftjoin('purchase_receive_lines','purchase_receive_lines.purchase_receive_id','purchase_receive_headers.id')
               ->leftjoin('purchase_headers','purchase_headers.id','purchase_receive_headers.order_id')
               ->leftjoin('suppliers','suppliers.id','purchase_headers.supplier_id')
               ->where('suppliers.id',$value->supplier_id)
               ->leftjoin('items','purchase_receive_lines.item_id','items.id')
               ->leftjoin('item_standard', 'item_standard.item_id', 'items.id')
               ->where('items.item_category_code', 1)
               ->whereBetween('purchase_receive_headers.received_date',[$startOfWeek,$endOfWeek])
               ->select('purchase_receive_lines.*',
               'purchase_receive_headers.received_date',
                    DB::raw('(SUM((purchase_receive_lines.quantity) * item_standard.std_value)/1000) as delivered_in_ton',
               ))
             -> pluck ('delivered_in_ton')->first();
                }
                $weeks[$key]['total'] =  PurchaseReceiveHeader::leftjoin('purchase_receive_lines','purchase_receive_lines.purchase_receive_id','purchase_receive_headers.id')
                ->leftjoin('purchase_headers','purchase_headers.id','purchase_receive_headers.order_id')
                ->leftjoin('items','purchase_receive_lines.item_id','items.id')
                ->leftjoin('item_standard', 'item_standard.item_id', 'items.id')
                ->where('items.item_category_code', 1)
                ->whereBetween('purchase_receive_headers.received_date',[$startOfWeek,$endOfWeek])
                ->select('purchase_receive_lines.*',
                     DB::raw('(SUM((purchase_receive_lines.quantity) * item_standard.std_value)/1000) as delivered_in_ton',
                ))
              -> pluck('delivered_in_ton')->first();

        }

        $total_delivered=0;
        foreach($suppliers as $branch){
            $total_delivered += $branch->total_delivered;
        }
        return view('pages.procurement.reports.monthly-reports.received-stocks', compact(
            'All_years',
            'All_months',
            'year_id',
            'defaultYear',
            'suppliers',
            'total_delivered',
            'month_name',
            'weeks'
        ));
    }
    public function logisticsCost(Request $request){
        $year_id = $request->yearFilter ?? AccountingPeriod::where('is_current_year', 1)->first()->id;
        $accounting_month = AccountingPeriodMonth::where('is_current_month', 1)->first();
        $All_months = AccountingPeriodMonth::where('accounting_period_id', $year_id)
            ->get();
        $All_years = AccountingPeriod::all();
        $defaultYear = AccountingPeriod::where('id', $year_id)->pluck('name')->first();
        $month_start_date = $request->input('from_date') ?? $accounting_month->month_start_date;
        $month_end_date = $request->input('to_date') ?? $accounting_month->month_end_date;
        $month_name = Carbon::parse($month_start_date)->format('F-Y');

        $shipment_details=PurchaseReceiveHeader::leftjoin('purchase_headers','purchase_receive_headers.order_id','purchase_headers.id')
        ->leftjoin('suppliers','purchase_headers.supplier_id','suppliers.id')
        ->leftjoin('factory_locations','factory_locations.supplier_id','suppliers.id')
        ->leftjoin('logistics_cost','factory_locations.city','logistics_cost.supplier_location')
        ->select('factory_locations.city','purchase_receive_headers.*',
        'logistics_cost.price as price',
        DB::raw('count(purchase_receive_headers.grn_unmber) as total_loaded_trucks'))
        ->where('logistics_cost.price_type','trip')
        ->whereBetween('received_date',[ $month_start_date, $month_end_date])
        ->groupBy('factory_locations.city')
        ->get();
        $sales=SalesHeader::whereBetween('order_date',[$month_start_date,$month_end_date])
        ->sum('total_amount')/1.15;
        $sum=0;
       
        foreach($shipment_details as $shipment_detail){
            $sum+=$shipment_detail->total_loaded_trucks*$shipment_detail->price;
        }
        return view('pages.procurement.reports.monthly-reports.logistics-cost',compact(
            'All_years',
            'All_months',
            'year_id',
            'defaultYear',
            'month_name',
            'shipment_details',
            'sales',
            'sum'
        ));
    }

    public function shipmnetReport(Request $request){
        $accounting_month = AccountingPeriodMonth::where('is_current_month', 1)->first();
        $current_month_start = $accounting_month->month_start_date;
        $current_month_end =$accounting_month->month_end_date;
        $from_date=$request->get('from_date') ?? $current_month_start;
        $to_date=$request->get('to_date') ?? $current_month_end;
        $do=SalesShipmentHeader::whereBetween('shipment_date',[$from_date,$to_date])
        ->leftjoin('sales_shipment_line','sales_shipment_line.sales_shipment_id','sales_shipment_header.id')
        ->leftjoin('item_standard', 'sales_shipment_line.item_id', 'item_standard.item_id')
        ->select('sales_shipment_line.*','sales_shipment_header.*',
        'item_standard.std_value as std',
        DB::raw('(SUM((sales_shipment_line.quantity) * item_standard.std_value)/1000) as delivered_in_ton',
        ))
        ->groupBy('sales_shipment_header.shipment_date')
        ->get();
        $do_ton=0;
        foreach ($do as $d){
            $do_ton+=$d->delivered_in_ton;
        }
        $grn=PurchaseReceiveHeader::whereBetween('received_date',[$from_date,$to_date])
        ->leftjoin('purchase_receive_lines','purchase_receive_lines.purchase_receive_id','purchase_receive_headers.id')
        ->leftjoin('item_standard', 'purchase_receive_lines.item_id', 'item_standard.item_id')
        ->select('purchase_receive_lines.*','purchase_receive_headers.*',
        DB::raw('(SUM((purchase_receive_lines.quantity) * item_standard.std_value)/1000) as received_in_ton'))
        ->groupBy('purchase_receive_headers.received_date')
        ->get(); 
        $grn_ton=0;
        foreach ($grn as $g){
            $grn_ton+=$g->received_in_ton;
        }
        return view('pages.procurement.reports.shipment-report',compact('current_month_start','current_month_end','do','grn','grn_ton','do_ton'));
    }


    public function bincardReport(Request $request){
       {
        $id = $request->get('location', '');
        $where = ItemLedgerEntry::where('location', $id);
        if ($id == '') {
            $where = ItemLedgerEntry::where('location', ">", 0);
        }
        $subquery = DB::table('item_ledger_entry')
        ->select(
            'item_id',
            DB::raw("SUM(quantity) as total_quantity")
        )
        ->groupBy('item_id');


        $products = $where->select(
            'items.id',
            'items.description',
            'store_locations.code',
            'sub.total_quantity' 
        )
        ->leftJoin('store_locations', 'item_ledger_entry.location', '=', 'store_locations.id')
        ->leftJoin('items', 'item_ledger_entry.item_id', '=', 'items.id')
        ->leftJoinSub($subquery, 'sub', 'sub.item_id', '=', 'item_ledger_entry.item_id')
        ->orderBy('items.description', 'DESC')
        ->groupBy('items.id','items.description', 'store_locations.code','sub.total_quantity')
        ->paginate(10);

        $locations = StoreLocation::orderBy('id', 'desc')->get();
    
            return view('properties.reports.bin-card', compact('products','locations'));
        }
    }
}
