<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;
use App\Models\Finance\AccountingPeriod;
use App\Models\Finance\AccountingPeriodMonth;
use App\Models\Finance\AccountingPeriodQuarter;
use App\Models\Finance\Holiday;
use App\Models\Finance\Week;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AccountingPeriodController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $accountingperiod = AccountingPeriod::where([['name', '!=', Null], [function ($query) use ($request) {
                if (($search = $request->search)) {
                    foreach (AccountingPeriod::$searchable as $search_field) {
                        $query->orWhere($search_field, 'LIKE', '%' . $search . '%')->get();
                    }
                }
            }]])->orderBy('id', 'desc')->paginate(10);
        return view('finance.accounting-period.index', compact('accountingperiod'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('finance.accounting-period.create');
    }
    public function createweek($id)
    {
        $accountingperiod = AccountingPeriodMonth::find($id);
        return view('finance.accounting-period.create-accounting-period-week', compact('accountingperiod'));
    }
    public function createmonth($id)
    {
        $accountingperiod = AccountingPeriod::find($id);


        return view('finance.accounting-period.create-accounting-period-month', compact('accountingperiod'));
    }
  

    public function createquarter($id)
    {
        $accountingperiod = AccountingPeriod::find($id);


        return view('finance.accounting-period.create-accounting-period-quarter', compact('accountingperiod'));
    }


    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $data = $request->all();
        $today = date('Y-m-d');
        $data['today'] = $today;
       
        if ($data['year_start_date'] <= $data['today'] && $data['year_end_date'] >= $data['today']) {
            $data['is_current_year'] = '1';
            $data['is_closed'] = '0';
           
        } else {
            $data['is_current_year'] = '0';
            $data['is_closed'] = '1';
        }
        
        AccountingPeriod::create($data);

        return redirect()->route('accountingperiod.index')
            ->with('success', 'Accounting Period created successfully.');
    }
    public function monthstore(Request $request, $id)
    {
        
        $data = $request->all();
        $today = date('Y-m-d');
        $data['today'] = $today;
        
        if ($data['month_start_date'] <= $data['today'] && $data['month_end_date'] >= $data['today']) {
            $data['is_current_month'] = '1';
            AccountingPeriodMonth::where('is_current_month','1')->update(['is_current_month'=>'0']);
        } else {
            $data['is_current_month'] = '0';
        }
        
        AccountingPeriodMonth::create($data);
        $accountingperiodmonth = AccountingPeriodMonth::find($id);

        return redirect()->route('accountingperiod.show', ['accountingperiod' => $id])
            ->with('success', 'Accounting Period Month created successfully.');
    }
    public function weekstore(Request $request, $id)
    {
        try {
            $request->validate([
                'start_date' => [
                    'required',
                    'date',
                    function ($attribute, $value, $fail) use ($request) {
                        $conflictingRecord = DB::table('weeks')
                            ->where(function ($query) use ($request) {
                                $query->where(function ($query) use ($request) {
                                    $query->where('start_date', '>=', $request->input('start_date'))
                                        ->where('start_date', '<=', $request->input('end_date'));
                                })
                                ->orWhere(function ($query) use ($request) {
                                    $query->where('end_date', '>=', $request->input('start_date'))
                                        ->where('end_date', '<=', $request->input('end_date'));
                                })
                                ->orWhere(function ($query) use ($request) {
                                    $query->where('start_date', '<=', $request->input('start_date'))
                                        ->where('end_date', '>=', $request->input('end_date'));
                                });
                            })
                            ->first();
    
                        if ($conflictingRecord) {
                            $fail('Error: This week conflicts with an existing record.');
                        }
                    },
                ],
                'end_date' => [
                    'required',
                    'date',
                    'after_or_equal:start_date',
                ],
            ]);
    
          
    
            // Perform any additional actions or redirect as needed
    
         } catch (ValidationException $e) {
            return redirect()->route('showmonth', ['id' => $id])->withErrors($e->errors())->withInput();        }
        $data = $request->all();
        $weeks = Week::where('accounting_period_id', $id)
        ->where('name', $data['name'])
        ->count();
        if($weeks){
            return redirect()->route('showmonth', ['id' => $id])
            ->with('error', 'week name is already registered');
        }

        $accountingperiodmonth = AccountingPeriodMonth::where('id',$data['accounting_period_id'])->first();
         if($data['start_date'] <  $accountingperiodmonth->month_start_date || 
         $data['end_date'] >  $accountingperiodmonth->month_end_date){
             return redirect()->route('showmonth', ['id' => $id])
            ->with('error', 'start date and end date should be in the same month');
        }
      
       


     
        
        Week::create($data);

        return redirect()->route('showmonth', ['id' => $id])
            ->with('success', 'Week created successfully.');
    }

    public function quarterstore(Request $request, $id)
    {
        $data = $request->all();

        $today = date('Y-m-d');
        $data['today'] = $today;

        if ($data['quarter_start_date'] <= $data['today'] && $data['quarter_end_date'] >= $data['today']) {
            $data['is_current_quarter'] = '1';
        } else {
            $data['is_current_quarter'] = '0';
        }
        AccountingPeriodQuarter::create($data);
        $accountingperiodmonth = AccountingPeriodQuarter::find($id);

        return redirect()->route('accountingperiod.show', ['accountingperiod' => $id])
            ->with('success', 'Accounting Period Quarter created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request,$id)
    {
        $accountingperiod = AccountingPeriod::find($id);

        $accountingperiodmonth = AccountingPeriodMonth::where('accounting_period_id', $id)->get();
        $accountingperiodquarter = AccountingPeriodQuarter::where('accounting_period_id', $id)->get();
        $year_id = $request->yearFilter ?? AccountingPeriod::where('is_current_year', 1)->first()->id;
        $All_months = AccountingPeriodMonth::where('accounting_period_id', $year_id)
            ->get();
        $All_years = AccountingPeriod::all();
        $holidays=Holiday::leftjoin('accounting_period_month','holidays.month_id','accounting_period_month.id')
        ->leftjoin('accounting_period','accounting_period_month.accounting_period_id','accounting_period.id')
        ->whereBetween('holidays.date',[$accountingperiod->year_start_date,$accountingperiod->year_end_date])
        ->select('holidays.*')
        ->get();
        return view('finance.accounting-period.show', compact('accountingperiod', 'accountingperiodmonth', 'accountingperiodquarter',
        'All_years','All_months','year_id','holidays'));
    }
    public function showmonth(Request $request,$id)
    {
        $accountingperiodmonth = AccountingPeriodMonth::find($id);

        $weeks = Week::where('accounting_period_id', $id)->get();

        return view('finance.accounting-period.show-month-weeks', compact('accountingperiodmonth','weeks'));
    }
    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $accountingperiod = AccountingPeriod::where('id', $id)->first();

        return view('finance.accounting-period.edit', compact('accountingperiod'));
    }
    public function editmonth($id)
    {
        $accountingperiodmonth = AccountingPeriodMonth::where('id', $id)->first();

        return view('finance.accounting-period.edit-accounting-period-month', compact('accountingperiodmonth'));
    }
    public function editweek($id)
    {
        $accountingperiodmonth = Week::where('id', $id)->first();

        return view('finance.accounting-period.edit-accounting-period-week', compact('accountingperiodmonth'));
    }
    public function editquarter($id)
    {
        $accountingperiodquarter = AccountingPeriodQuarter::where('id', $id)->first();

        return view('finance.accounting-period.edit-accounting-period-quarter', compact('accountingperiodquarter'));
    }
    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $data = $request->all();
        $today = date('Y-m-d');
        $data['today'] = $today;
        if ($data['year_start_date'] <= $data['today'] && $data['year_end_date'] >= $data['today']) {
            $data['is_current_year'] = '1';
            $data['is_closed'] = '0';
        } else {
            $data['is_current_year'] = '0';
            $data['is_closed'] = '1';
        }
        $accountingperiod = AccountingPeriod::find($id);
        $accountingperiod->update($data);

        return redirect()->route('accountingperiod.index')
            ->with('success', 'Accounting Period updated successfully.');
    }

    public function updatemonth(Request $request, $id)
    {
        $data = $request->all();

        $today = date('Y-m-d');
        $data['today'] = $today;

        if ($data['month_start_date'] <= $data['today'] && $data['month_end_date'] >= $data['today']) {
            $data['is_current_month'] = '1';
        } else {
            $data['is_current_month'] = '0';
        }

        $accountingperiodmonth = AccountingPeriodMonth::find($id);

        $accountingperiodmonth->update($data);

        return redirect()->route('accountingperiod.show', ['accountingperiod' => $accountingperiodmonth->accounting_period_id])
            ->with('success', 'Accounting Period Month Updated successfully.');
    }
    public function updateweek(Request $request, $id)
    {
        $data = $request->all();
        $week = Week::find($id);
        $weeks = Week::where('accounting_period_id', $week->accounting_period_id)
        ->where('id','!=',$id)
        ->where('name', $data['name'])
        ->count();
        if($weeks){
            return redirect()->route('showmonth', ['id' =>$week->accounting_period_id])
            ->with('error', 'week name is already registered');
        }
       

        $week->update($data);

        return redirect()->route('showmonth', ['id' => $week->accounting_period_id])
            ->with('success', 'Accounting Period Month Updated successfully.');
    }


    public function updatequarter(Request $request, $id)
    {
        $data = $request->all();

        $today = date('Y-m-d');
        $data['today'] = $today;

        if ($data['quarter_start_date'] <= $data['today'] && $data['quarter_end_date'] >= $data['today']) {
            $data['is_current_quarter'] = '1';
        } else {
            $data['is_current_quarter'] = '0';
        }

        $accountingperiodmonth = AccountingPeriodQuarter::find($id);

        $accountingperiodmonth->update($data);

        return redirect()->route('accountingperiod.show', ['accountingperiod' => $accountingperiodmonth->accounting_period_id])
            ->with('success', 'Accounting Period Quarter Updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        AccountingPeriod::find($id)->delete();
        return redirect()->back()
            ->with('success', 'Accounting Period deleted successfully');
    }
    public function destroymonth($id)
    {
        \Log::debug('Attempting to delete Accounting Period Month with ID: ' . $id);   
        $accountingPeriodMonth = AccountingPeriodMonth::find($id);       
        
            $accountingPeriodMonth->delete();
            return redirect()->back()
                ->with('success', 'Accounting Period Month deleted successfully');
       
    }
    
    
    public function destroyweek($id)
    {
        Week::find($id)->delete();
        return redirect()->back()
            ->with('success', 'Week deleted successfully');
    }
    public function destroyquarter($id)
    {
        AccountingPeriodQuarter::find($id)->delete();
        return redirect()->back()
            ->with('success', 'Accounting Period Quarter deleted successfully');
    }
    public function createHoliday($id)
    {
        // Fetch months based on accounting period
        $months = DB::table('accounting_period_month')
            ->where('accounting_period_id', $id)
            ->get();
    
        // Define the holiday types
        $holidayTypes = ['Public Holiday', 'Bank Holiday', 'Company Holiday'];
    
        return view('finance.accounting-period.create-holiday', [
            'id' => $id,
            'months' => $months,
            'holidayTypes' => $holidayTypes
        ]);
    }
    
    
    
    
    public function storeHoliday(Request $request){
        // dd($request);
        $this->validate($request,['date'=>'unique:holidays,date']);
        Holiday::create($request->all());
        return redirect()->route('accountingperiod.show',$request->accountingperiod_id)->with('success', 'Holiday Created Successfully');
        
      
    }
    public function editHoliday($id){
        $holiday=Holiday::find($id);
        $year_id = Holiday::leftjoin('accounting_period_month','holidays.month_id','accounting_period_month.id')
        ->leftjoin('accounting_period','accounting_period_month.accounting_period_id','accounting_period.id')
        ->where('holidays.month_id',$holiday->month_id)
        ->select('accounting_period.id')
        ->pluck('accounting_period.id')->first();
        $All_months = AccountingPeriodMonth::where('accounting_period_id', $year_id)->get();
        $All_years = AccountingPeriod::all();
        $holidayTypes = ['public','company'];
        return view('finance.accounting-period.edit-holiday',compact('holiday','year_id','All_months','All_years','holidayTypes'));
    }
    public function updateHoliday(Request $request,$id){
        $holiday = Holiday::find($id);
        $this->validate($request,['date'=>'unique:holidays,date,'.$id]);
        $holiday->update($request->all());
        // $this->show()
         return redirect()->route('accountingperiod.show',$request->accountingperiod_id)->with('success', 'Holiday Updated Successfully');
      
    }
    public function deleteHoliday($id){
       Holiday::find($id)->delete();
        return redirect()->back()->with('success', 'Holiday Deleted Successfully');
    }
}
