<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\ActivityLog;
use Illuminate\Support\Facades\DB;

class ActivityLogController extends Controller
{
    /**
     * create a new instance of the class
     *
     * @return void
     */


    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     *
     *
     *
     */

    public function index(Request $request)
    {
        $search = $request->input('search') ?? "";
        $selected_user=null;
     
        if($request->users ){ 
        $data = DB::table('activity_log')->join('users', 'activity_log.causer_id', '=', 'users.id')
                    ->where('users.id',$request->users)
                    ->select(
                    'activity_log.id',
                    'activity_log.log_name',
                    'activity_log.description',
                    'activity_log.subject_type',
                    'activity_log.subject_id',
                    'activity_log.properties',
                    'activity_log.created_at'
                    ,'users.name')
                    ->where('properties','LIKE',"%{$search}%")
                    ->orderBy('activity_log.created_at', 'DESC')
                    ->paginate(10);
        $selected_user=$request->users != 'all' ? User::where('id',$request->users)->pluck('id')->first() : null;

        
        }
        else {
        $data = DB::table('activity_log')->join('users', 'activity_log.causer_id', '=', 'users.id')
                    ->select(
                    'activity_log.id',
                    'activity_log.log_name',
                    'activity_log.description',
                    'activity_log.subject_type',
                    'activity_log.subject_id',
                    'activity_log.properties',
                    'activity_log.created_at'
                    ,'users.name')
                    ->where('properties','LIKE',"%{$search}%")
                    ->orWhere('users.name','LIKE',"%{$search}%")
                    ->orderBy('activity_log.created_at', 'DESC')
                    ->paginate(10);
        }
        $users = User::get();
        return view('activityindex', compact('data','users','selected_user'))->with('i', (request()->input('page', 1) - 1) * 5);
    }

    public function show($id){

       $details= DB::table('activity_log')->where('activity_log.id',$id)
       ->join('users', 'activity_log.causer_id', '=', 'users.id')       
       ->select(
        'users.name',       
        'activity_log.description',
        'activity_log.subject_type',
        'activity_log.properties',
        'activity_log.created_at'

       )
       ->get();
       $causer=DB::table('activity_log')->where('activity_log.id',$id)->first();
    
       return view('logdetail',compact('details','causer'));
    }
    public function datesearch(Request $request){
        $search = $request->input('date') ?? "";
        $users = User::get();
        $data = DB::table('activity_log')->join('users', 'activity_log.causer_id', '=', 'users.id')
                    ->select(
                    'activity_log.id',
                    'activity_log.log_name',
                    'activity_log.description',
                    'activity_log.subject_type',
                    'activity_log.subject_id',
                    'activity_log.properties',
                    'activity_log.created_at'
                    ,'users.name')
                    ->where('activity_log.created_at','LIKE',"%{$search}%")
                    ->orderBy('activity_log.created_at', 'DESC')
                    ->paginate(5);
        $selected_user=$request->users ?? "";              
        return view('activityindex', compact('data','users','selected_user'))->with('i', (request()->input('page', 1) - 1) * 5);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */

}
