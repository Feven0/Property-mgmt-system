<?php
namespace App\Http\Controllers;

use App\Models\Block\Block;
use App\Models\Floor\Floor;
use App\Models\Properties\Invoice;
use App\Models\Properties\PurchaseHeader;
use App\Models\Properties\Suppliers;
use App\Models\Rental\Rental;
use App\Models\Tenant\Tenant;
use App\Models\Maintenance\MaintenanceRequests;
use App\Models\Properties\Category;
use App\Models\Properties\Item;
use App\Models\Properties\ProductGroup;
use App\Models\Properties\PurchaseRequest;
use App\Models\Properties\PurchaseRequestHeader;
use App\Models\Properties\PurchaseRequestLine;
use App\Models\Utilities\Utilities;
use App\Models\Properties\UnitOfMeasure;
use App\Models\Properties\StoreIssueHeader;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $income_till_date = Invoice::sum('total_amount');
        $cost_till_date = PurchaseHeader::sum('grand_total');

        $chartData = [
            'income_till_date' => $income_till_date,
            'cost_till_date' => $cost_till_date,
        ];

        $tenants = Tenant::count();
        $income_this_month = Invoice::where('status', 'complete')->sum('total_amount');

        $active_tenants = Rental::count();
        $floors = Floor::count();
        $blocks = Block::count();
        $totalShops = Block::where('type', 'Shop')->count();
        $totalOffices = Block::where('type', 'Office')->count();
        $totalApartments = Block::where('type', 'Apartment')->count();


        $rentedShops = Block::where('type', 'Shop')
            ->whereIn('block_id', function ($query) {
                $query->select('block_id')->from('rentals');
            })->count();

        $rentedOffices = Block::where('type', 'Office')
            ->whereIn('block_id', function ($query) {
                $query->select('block_id')->from('rentals');
            })->count();

        $rentedApartments = Block::where('type', 'Apartment')
            ->whereIn('block_id', function ($query) {
                $query->select('block_id')->from('rentals');
            })->count();


        $shops = $totalShops - $rentedShops;
        $offices = $totalOffices - $rentedOffices;
        $apartments = $totalApartments - $rentedApartments;
        $rented_shops = Block::where('type', 'Shop')
            ->leftjoin('rentals', 'rentals.block_id', 'blocks.block_id')
            ->count();
        $rented_offices = Block::where('type', 'Office')
            ->leftjoin('rentals', 'rentals.block_id', 'blocks.block_id')
            ->count();
        $rented_apartments = Block::where('type', 'Apartment')
            ->leftjoin('rentals', 'rentals.block_id', 'blocks.block_id')
            ->count();
        $data = [
            'tenants' => $tenants,
            'income' => $income_this_month,
            'active_tenants' => $active_tenants,
            'floors' => $floors,
            'blocks' => $blocks
        ];
        $all_tenats = Tenant::paginate(5);

        $floors = Floor::leftJoin('blocks', 'blocks.floor_id', '=', 'floors.floor_id')
            ->select('floors.floor_id', 'floors.building_id', DB::raw('MAX(blocks.block_id) as block_id'))
            ->groupBy('floors.floor_id', 'floors.building_id')
            ->get();

        $blocks = Block::leftJoin('rentals', 'rentals.block_id', '=', 'blocks.block_id')
            ->select('blocks.*', 'rentals.block_id as rented_block_id')
            ->get();

        $rentedBlocks = Rental::select('block_id')->get();


        $rented_shops = Block::where('type', 'Shop')
            ->leftJoin('rentals', 'rentals.block_id', 'blocks.block_id')
            ->count();
        $rented_offices = Block::where('type', 'Office')
            ->leftJoin('rentals', 'rentals.block_id', 'blocks.block_id')
            ->count();
        $rented_apartments = Block::where('type', 'Apartment')
            ->leftJoin('rentals', 'rentals.block_id', 'blocks.block_id')
            ->count();
        $rented_storage = Block::where('type', 'Storage')
            ->leftJoin('rentals', 'rentals.block_id', 'blocks.block_id')
            ->count(); // Assuming you have a Storage type

        // Prepare data for the donut chart
        $rentalTypes = [
            'Shops' => $rented_shops,
            'Offices' => $rented_offices,
            'Apartments' => $rented_apartments,
            'Storage' => $rented_storage,
        ];

        $totalItems = Item::count();
        $totalSuppliers = Suppliers::count();
        $totalCategories = Category::count();
        $totalProductGroups = ProductGroup::count();

        $maintenanceRequestData = MaintenanceRequests::select(
            'maintenance_request_types',
            DB::raw('COUNT(*) as count')
        )
            ->groupBy('maintenance_request_types')
            ->pluck('count', 'maintenance_request_types')
            ->toArray();

        // Prepare labels and values for Chart.js
        $maintenanceRequestLabels = array_map(function ($type) {
            return config('enums.maintenance_request_types')[$type] ?? 'Unknown';
        }, array_keys($maintenanceRequestData));

        $maintenanceRequestCounts = array_values($maintenanceRequestData);

        // Ensure labels are properly formatted
        $maintenanceRequestLabels = array_map(function ($type) {
            return (string) $type; // Ensure it's treated as a string
        }, $maintenanceRequestLabels);

        $maintenanceRequestStatusData = MaintenanceRequests::select(
            'status',
            DB::raw('COUNT(*) as count')
        )
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        $statusNames = config('enums.status');
        $maintenanceRequestStatusLabels = array_map(function ($status) use ($statusNames) {
            return $statusNames[$status] ?? 'Unknown';
        }, array_keys($maintenanceRequestStatusData));

        $maintenanceRequestStatusCounts = array_values($maintenanceRequestStatusData);

        $requestsByFloor = DB::table('maintenance_requests')
            ->leftJoin('floors', 'maintenance_requests.floor_id', '=', 'floors.floor_id')
            ->select('floors.floor_number', DB::raw('count(maintenance_requests.request_id) as request_count'))
            ->groupBy('floors.floor_number')
            ->orderBy('floors.floor_number')
            ->get();


        //invoice
        $invoiceStatusData = Invoice::select('status', DB::raw('COUNT(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        $monthlyInvoiceData = Invoice::select('accounting_period_month.name', DB::raw('SUM(total_amount) as total_amount'))
            ->join('accounting_period_month', 'accounting_period_month.id', '=', 'invoices.month_id')
            ->groupBy('accounting_period_month.name')
            ->pluck('total_amount', 'accounting_period_month.name')
            ->toArray();

        $outstandingAmountData = Invoice::select('accounting_period_month.name', DB::raw('SUM(remaining_amount) as remaining_amount'))
            ->join('accounting_period_month', 'accounting_period_month.id', '=', 'invoices.month_id')
            ->groupBy('accounting_period_month.name')
            ->pluck('remaining_amount', 'accounting_period_month.name')
            ->toArray();

        $invoiceTypeMapping = config('enums.invoice_types');

        $invoiceTypeData = Invoice::select('type', DB::raw('SUM(total_amount) as total_amount'))
            ->groupBy('type')
            ->pluck('total_amount', 'type')
            ->toArray();

        $invoiceTypeData = array_map(function ($type, $amount) use ($invoiceTypeMapping) {
            return ['type' => $invoiceTypeMapping[$type] ?? 'Unknown', 'amount' => $amount];
        }, array_keys($invoiceTypeData), $invoiceTypeData);

        $invoiceTypeData = array_column($invoiceTypeData, 'amount', 'type');

        $invoicePaidUnpaidData = Invoice::select('status', DB::raw('SUM(total_amount) as total_amount'))
            ->groupBy('status')
            ->pluck('total_amount', 'status')
            ->toArray();

        $tenantInvoiceData = Invoice::select('rental.floor_id', 'floors.floor_number', DB::raw('SUM(invoices.total_amount) as total_amount'))
            ->leftJoin('rentals as rental', 'invoices.tenant_id', '=', 'rental.tenant_id')
            ->leftJoin('floors as floors', 'rental.floor_id', '=', 'floors.floor_id')
            ->groupBy('rental.floor_id', 'floors.floor_number')
            ->pluck('total_amount', 'floors.floor_number')
            ->toArray();



        //utility
        $utilityTypeMapping = config('enums.utility_type');
        $utilityTypeData = Utilities::select('utility_type', DB::raw('SUM(amount) as total_amount'))
            ->groupBy('utility_type')
            ->pluck('total_amount', 'utility_type')
            ->mapWithKeys(function ($amount, $type) use ($utilityTypeMapping) {
                return [$utilityTypeMapping[$type] ?? 'Unknown' => $amount];
            })
            ->toArray();

        $monthlyUtilityData = Utilities::selectRaw('utilities.month_id, accounting_period_month.name as month_name, SUM(utilities.amount) as total_amount')
            ->join('accounting_period_month', 'utilities.month_id', '=', 'accounting_period_month.id')
            ->groupBy('utilities.month_id', 'accounting_period_month.name')
            ->get();


        $monthlyLabels = $monthlyUtilityData->pluck('month_name')->toArray();
        $monthlyAmounts = $monthlyUtilityData->pluck('total_amount')->toArray();



        //purchase
        $purchasedata = PurchaseRequestLine::select(
            'items.description as item_code',
            DB::raw('SUM(purchase_request_lines.quantity) as total_quantity')
        )
            ->join('items', 'purchase_request_lines.item_id', '=', 'items.id')
            ->groupBy('items.description')
            ->orderBy('total_quantity', 'DESC')
            ->get();

        $labels = $purchasedata->pluck('item_code')->toArray();
        $values = $purchasedata->pluck('total_quantity')->toArray();

        $newPurchaseRequests = DB::table('purchase_request_lines as prl')
            ->leftJoin('items as i', 'prl.item_id', '=', 'i.id')
            ->leftJoin('purchase_request_headers as prh', 'prl.purchase_id', '=', 'prh.id')
            ->select('i.id as item_id', 'i.description as item_name', DB::raw('COUNT(prl.quantity) as request_count'))
            ->groupBy('i.id', 'i.description')
            ->orderBy('request_count', 'DESC')
            ->get()
            ->toArray();

        $itemsByCategory = Item::select('item_categories.code as category_code', \DB::raw('count(items.id) as item_count'))
            ->leftJoin('item_categories', 'items.item_category_code', '=', 'item_categories.id')
            ->groupBy('item_categories.code')
            ->orderBy('item_categories.code')
            ->get();


        $itemsByCategory = $itemsByCategory->map(function ($item) {
            if (is_null($item->category_code)) {
                $item->category_code = 'Uncategorized';
            }
            return $item;
        });

        $itemsByProductGroup = Item::select('product_groups.id as product_group_id', 'product_groups.code as product_group_code', \DB::raw('count(items.id) as item_count'))
            ->leftJoin('product_groups', 'items.product_group_code', '=', 'product_groups.id')
            ->groupBy('product_groups.id', 'product_groups.code')
            ->orderBy('product_groups.code')
            ->get();


        $itemsByProductGroup = $itemsByProductGroup->map(function ($item) {
            if (is_null($item->product_group_code)) {
                $item->product_group_code = 'Uncategorized';
            }
            return $item;
        });

        if (auth()->user()->hasRole('tenant')) {
            return $this->tenantDashboard();
        }
        if (auth()->user()->hasRole('finance')) {
            return $this->financeDashboard();
        }

        if (auth()->user()->hasRole('maintainer')) {
            return $this->maintenanceDashboard();

        }

        if (auth()->user()->hasRole('storekeeper') || auth()->user()->hasRole('purchaser')) {
            return $this->storekeeperDashboard();
        }
        // dd($itemsByCategory);
// dd($itemsByProductGroup);
// dd($purchaseRequests);
// dd($maintenanceRequestStatusData, $maintenanceRequestData);

        return view(
            auth()->user()->hasRole('tenant') ? 'dashboards.tenant' : 'home',
            compact(
                'chartData',
                'data',
                'all_tenats',
                'shops',
                'apartments',
                'offices',
                'rented_shops',
                'rented_offices',
                'rented_apartments',
                'floors',
                'blocks',
                'rentedBlocks',
                'rentalTypes',
                'totalItems',
                'totalSuppliers',
                'totalCategories',
                'totalProductGroups',
                'cost_till_date',
                'income_till_date',
                'maintenanceRequestLabels',
                'maintenanceRequestCounts',
                'maintenanceRequestStatusLabels',
                'maintenanceRequestStatusCounts',
                'invoiceStatusData',
                'monthlyInvoiceData',
                'outstandingAmountData',
                'invoiceTypeData',
                'invoicePaidUnpaidData',
                'tenantInvoiceData',
                'utilityTypeData',
                'monthlyUtilityData',
                'monthlyLabels',
                'monthlyAmounts',
                'requestsByFloor',
                'labels',
                'values',
                'newPurchaseRequests',
                'itemsByCategory',
                'itemsByProductGroup'
            )
        );
    }
    public function maintenanceDashboard()
    {
        $open_requests = MaintenanceRequests::where('status', 'pending')->count();
        $in_progress_requests = MaintenanceRequests::where('status', 'in_progress')->count();
        $completed_requests = MaintenanceRequests::where('status', 'Completed')->count();

        $statusData = [
            'Pending' => $open_requests,
            'In Progress' => $in_progress_requests,
            'Completed' => $completed_requests,
        ];


        $maintenanceRequestTypes = config('enums.maintenance_request_types');


        $maintenanceTypeCounts = MaintenanceRequests::select('maintenance_request_types', DB::raw('count(*) as count'))
            ->groupBy('maintenance_request_types')
            ->get();


        $maintenanceTypeData = [];
        foreach ($maintenanceTypeCounts as $typeCount) {
            $typeKey = $typeCount->maintenance_request_types;
            if (isset($maintenanceRequestTypes[$typeKey])) {
                $maintenanceTypeData[$maintenanceRequestTypes[$typeKey]] = $typeCount->count;
            }
        }

        $buildingCounts = MaintenanceRequests::select('building_id', DB::raw('count(*) as count'))
            ->groupBy('building_id')
            ->get();

        $buildingData = $buildingCounts->pluck('count', 'building_id')->toArray(); // Ensure this is defined

        $loggedInUserId = auth()->id();


        $buildingBlockSummary = MaintenanceRequests::query()
            ->leftJoin('buildings', 'maintenance_requests.building_id', '=', 'buildings.id')
            ->leftJoin('floors', 'maintenance_requests.floor_id', '=', 'floors.floor_id')
            ->leftJoin('blocks', 'maintenance_requests.block_id', '=', 'blocks.block_id')

            ->selectRaw('
                buildings.name as building_name, 
                blocks.block_number, 
                floors.floor_number, 
                COUNT(*) as request_count
            ')
            ->where('maintenance_requests.maintainer_id', $loggedInUserId) // Match maintainer_id
            ->groupBy('buildings.name', 'blocks.block_number', 'floors.floor_number')
            ->orderByDesc('request_count')
            ->get();

        $statusMonthlyData = [
            'Pending' => array_fill(0, 12, 0),
            'In Progress' => array_fill(0, 12, 0),
            'Completed' => array_fill(0, 12, 0),
        ];


        $monthlyStatusCounts = MaintenanceRequests::selectRaw('MONTH(request_date) as month, status, COUNT(*) as count')
            ->whereYear('request_date', date('Y')) // Current year
            ->groupBy('month', 'status')
            ->orderBy('month')
            ->get();

        foreach ($monthlyStatusCounts as $statusCount) {
            $statusMonthlyData[$statusCount->status][$statusCount->month - 1] = $statusCount->count;
        }

        $data = [
            'open_requests' => $open_requests,
            'in_progress_requests' => $in_progress_requests,
            'completed_requests' => $completed_requests,
            'statusData' => $statusData,
            'maintenanceTypeData' => $maintenanceTypeData,
            'buildingData' => $buildingData,
            'buildingBlockSummary' => $buildingBlockSummary,
            'statusMonthlyData' => $statusMonthlyData,
        ];

        return view('dashboards.maintenance', compact('data', 'buildingBlockSummary'));
    }

    public function storekeeperDashboard()
    {
        $totalItems = Item::count();
        $totalSuppliers = Suppliers::count();
        $totalCategories = Category::count();
        $totalProductGroups = ProductGroup::count();
        $totalUnits = ProductGroup::join('item_categories', 'product_groups.category_id', '=', 'item_categories.id')
            ->selectRaw('item_categories.description as category, COUNT(product_groups.id) as group_count')
            ->groupBy('item_categories.description')
            ->get()
            ->sum('group_count');

        $recentPurchases = PurchaseHeader::join('suppliers', 'purchase_headers.supplier_id', '=', 'suppliers.id')
            ->select('purchase_headers.po_number', 'purchase_headers.order_date', 'suppliers.supplier_name')
            ->orderBy('purchase_headers.order_date', 'desc')
            ->take(5)
            ->get();

        $suppliers = Suppliers::select('suppliers.supplier_name', DB::raw('COUNT(purchase_headers.id) as outstanding_orders'))
            ->leftJoin('purchase_headers', 'suppliers.id', '=', 'purchase_headers.supplier_id')
            ->where('purchase_headers.status', '!=', 'completed')
            ->groupBy('suppliers.id', 'suppliers.supplier_name')
            ->get();

        $totalPurchase = PurchaseHeader::sum('grand_total');
        $averageOrderValue = PurchaseHeader::avg('grand_total');


        $purchaseByStatus = PurchaseHeader::select('status', DB::raw('SUM(grand_total) as total'))
            ->groupBy('status')
            ->get();

        $statusLabels = $purchaseByStatus->pluck('status');
        $statusTotals = $purchaseByStatus->pluck('total');

        //from the home blade

        //purchase
        $purchasedata = PurchaseRequestLine::select(
            'items.description as item_code',
            DB::raw('SUM(purchase_request_lines.quantity) as total_quantity')
        )
            ->join('items', 'purchase_request_lines.item_id', '=', 'items.id')
            ->groupBy('items.description')
            ->orderBy('total_quantity', 'DESC')
            ->get();

        $labels = $purchasedata->pluck('item_code')->toArray();
        $values = $purchasedata->pluck('total_quantity')->toArray();

        $newPurchaseRequests = DB::table('purchase_request_lines as prl')
            ->leftJoin('items as i', 'prl.item_id', '=', 'i.id')
            ->leftJoin('purchase_request_headers as prh', 'prl.purchase_id', '=', 'prh.id')
            ->select('i.id as item_id', 'i.description as item_name', DB::raw('COUNT(prl.quantity) as request_count'))
            ->groupBy('i.id', 'i.description')
            ->orderBy('request_count', 'DESC')
            ->get()
            ->toArray();

        $itemsByCategory = Item::select('item_categories.code as category_code', \DB::raw('count(items.id) as item_count'))
            ->leftJoin('item_categories', 'items.item_category_code', '=', 'item_categories.id')
            ->groupBy('item_categories.code')
            ->orderBy('item_categories.code')
            ->get();


        $itemsByCategory = $itemsByCategory->map(function ($item) {
            if (is_null($item->category_code)) {
                $item->category_code = 'Uncategorized';
            }
            return $item;
        });

        $itemsByProductGroup = Item::select('product_groups.id as product_group_id', 'product_groups.code as product_group_code', \DB::raw('count(items.id) as item_count'))
            ->leftJoin('product_groups', 'items.product_group_code', '=', 'product_groups.id')
            ->groupBy('product_groups.id', 'product_groups.code')
            ->orderBy('product_groups.code')
            ->get();


        $itemsByProductGroup = $itemsByProductGroup->map(function ($item) {
            if (is_null($item->product_group_code)) {
                $item->product_group_code = 'Uncategorized';
            }
            return $item;
        });

        // dd($itemsByCategory);
// dd($itemsByProductGroup);


        return view('dashboards.store_keeper', compact(
            'totalItems',
            'totalSuppliers',
            'totalCategories',
            'totalProductGroups',
            'totalUnits',
            'recentPurchases',
            'suppliers',
            'totalPurchase',
            'averageOrderValue',
            'statusLabels',
            'statusTotals',
            'itemsByCategory',
            'itemsByProductGroup'
        ));
    }

    public function tenantDashboard()
    {
        $tenantId = auth()->user()->tenant_id;


        $rentData = Invoice::where('tenant_id', $tenantId)
            ->join('accounting_period_month', 'invoices.month_id', '=', 'accounting_period_month.id')
            ->selectRaw('accounting_period_month.name as month, SUM(total_amount) as total_amount')
            ->groupBy('accounting_period_month.name')
            ->get();

        $rentChart = [
            'months' => $rentData->pluck('month')->toArray(),
            'amounts' => $rentData->pluck('total_amount')->toArray(),
        ];



        $utilityData = Invoice::where('tenant_id', $tenantId)
            ->where('type', 1) // Utility type
            ->join('accounting_period_month', 'invoices.month_id', '=', 'accounting_period_month.id')
            ->selectRaw('accounting_period_month.name as month, SUM(total_amount) as total_amount')
            ->groupBy('accounting_period_month.name')
            ->get();

        $utilityChart = [
            'months' => $utilityData->pluck('month')->toArray(),
            'amounts' => $utilityData->pluck('total_amount')->toArray(),
        ];


        $maintenanceData = MaintenanceRequests::where('tenant_id', $tenantId)
            ->selectRaw('accounting_period_month.name as month, COUNT(*) as total_requests')
            ->join('accounting_period_month', function ($join) {
                $join->on(DB::raw('MONTH(request_date)'), '=', 'accounting_period_month.id');
            })
            ->groupBy('accounting_period_month.name')
            ->get();

        $maintenanceChart = [
            'months' => $maintenanceData->pluck('month')->toArray(),
            'requests' => $maintenanceData->pluck('total_requests')->toArray(),
        ];


        $maintenanceStatusCounts = MaintenanceRequests::select('status', DB::raw('COUNT(*) as count'))
            ->where('tenant_id', $tenantId)
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();


        $maintenanceStatusLabels = ['Open', 'In Progress', 'Closed'];
        foreach ($maintenanceStatusLabels as $label) {
            if (!isset($maintenanceStatusCounts[$label])) {
                $maintenanceStatusCounts[$label] = 0;
            }
        }


        $invoiceStatusCounts = Invoice::where('tenant_id', $tenantId)
            ->select('status', DB::raw('COUNT(*) as count'))
            ->whereIn('status', ['pending', 'complete'])
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();


        $invoiceStatusLabels = ['Pending', 'Complete'];
        foreach ($invoiceStatusLabels as $label) {
            if (!isset($invoiceStatusCounts[$label])) {
                $invoiceStatusCounts[$label] = 0;
            }
        }

        return view('dashboards.tenant', compact('rentChart', 'utilityChart', 'maintenanceChart', 'maintenanceStatusLabels', 'maintenanceStatusCounts', 'invoiceStatusCounts', 'invoiceStatusLabels'));
    }


    public function financeDashboard()
    {
        $total_income = Invoice::where('status', 'complete')->sum('paid_amount');
        $total_cost = PurchaseHeader::where('status', 'finance_approved')->sum('grand_total');
        $transactions = PurchaseHeader::where('status', 'finance_approved')->count();
        $suppliers = Suppliers::count();
        $purchase_request = PurchaseRequestHeader::where('status', '!=', 'Converted')->count();


        //invoice
        $invoiceStatusData = Invoice::select('status', DB::raw('COUNT(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        $monthlyInvoiceData = Invoice::select('accounting_period_month.name', DB::raw('SUM(total_amount) as total_amount'))
            ->join('accounting_period_month', 'accounting_period_month.id', '=', 'invoices.month_id')
            ->groupBy('accounting_period_month.name')
            ->pluck('total_amount', 'accounting_period_month.name')
            ->toArray();

        $outstandingAmountData = Invoice::select('accounting_period_month.name', DB::raw('SUM(remaining_amount) as remaining_amount'))
            ->join('accounting_period_month', 'accounting_period_month.id', '=', 'invoices.month_id')
            ->groupBy('accounting_period_month.name')
            ->pluck('remaining_amount', 'accounting_period_month.name')
            ->toArray();


        $invoiceTypeMapping = config('enums.invoice_types');

        $invoiceTypeData = Invoice::select('type', DB::raw('SUM(total_amount) as total_amount'))
            ->groupBy('type')
            ->pluck('total_amount', 'type')
            ->toArray();

        $invoiceTypeData = array_map(function ($type, $amount) use ($invoiceTypeMapping) {
            return ['type' => $invoiceTypeMapping[$type] ?? 'Unknown', 'amount' => $amount];
        }, array_keys($invoiceTypeData), $invoiceTypeData);

        $invoiceTypeData = array_column($invoiceTypeData, 'amount', 'type');

        $invoicePaidUnpaidData = Invoice::select('status', DB::raw('SUM(total_amount) as total_amount'))
            ->groupBy('status')
            ->pluck('total_amount', 'status')
            ->toArray();

        $tenantInvoiceData = Invoice::select('rental.floor_id', 'floors.floor_number', DB::raw('SUM(invoices.total_amount) as total_amount'))
            ->leftJoin('rentals as rental', 'invoices.tenant_id', '=', 'rental.tenant_id')
            ->leftJoin('floors as floors', 'rental.floor_id', '=', 'floors.floor_id')
            ->groupBy('rental.floor_id', 'floors.floor_number')
            ->pluck('total_amount', 'floors.floor_number')
            ->toArray();


        //utility income
        $utilityTypeMapping = config('enums.utility_type');
        $utilityTypeData = Utilities::select('utility_type', DB::raw('SUM(amount) as total_amount'))
            ->groupBy('utility_type')
            ->pluck('total_amount', 'utility_type')
            ->mapWithKeys(function ($amount, $type) use ($utilityTypeMapping) {
                return [$utilityTypeMapping[$type] ?? 'Unknown' => $amount];
            })
            ->toArray();

        $monthlyUtilityData = Utilities::selectRaw('utilities.month_id, accounting_period_month.name as month_name, SUM(utilities.amount) as total_amount')
            ->join('accounting_period_month', 'utilities.month_id', '=', 'accounting_period_month.id')
            ->groupBy('utilities.month_id', 'accounting_period_month.name')
            ->get();


        $monthlyLabels = $monthlyUtilityData->pluck('month_name')->toArray();
        $monthlyAmounts = $monthlyUtilityData->pluck('total_amount')->toArray();
        $invoiceStatusData = Invoice::select('status', DB::raw('COUNT(*) as count'))
        ->groupBy('status')
        ->pluck('count', 'status')
        ->toArray();


           // Invoice Status Data
           $invoiceStatusData = Invoice::select('status', DB::raw('COUNT(*) as count'))
           ->groupBy('status')
           ->pluck('count', 'status')
           ->toArray();
   
       // Monthly Invoice Data
       $monthlyInvoiceData = Invoice::select('accounting_period_month.name', DB::raw('SUM(total_amount) as total_amount'))
           ->join('accounting_period_month', 'accounting_period_month.id', '=', 'invoices.month_id')
           ->groupBy('accounting_period_month.name')
           ->pluck('total_amount', 'accounting_period_month.name')
           ->toArray();

        return view('dashboards.finance', compact('total_income','invoicePaidUnpaidData','tenantInvoiceData','utilityTypeData', 'outstandingAmountData','monthlyInvoiceData','invoiceStatusData', 'total_cost', 'transactions', 'suppliers', 'purchase_request', 'monthlyLabels', 'monthlyAmounts', 'invoiceTypeData'));
    }


}