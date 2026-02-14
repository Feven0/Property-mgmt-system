<?php

namespace App\Http\Controllers\HR;

use App\Models\HR\Feedback;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //

        $feedback= Feedback::orderBy('created_at', 'desc')->paginate(13);
        return view('feedback.index', compact('feedback'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        //
       return view('feedback.create');
    
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
   
    public function store(Request $request)
    {
        //
        $this->validate($request, []);
        Feedback::create($request->all()); 
       
       $email=['mulugetaawoke7007@gmail.com'];
       $sub=$request->type;   
       $message=$request->comment;
     //  $this->sendMail($email,$message,$sub); 
       $request->session()->flash('feed', 'Your Feedback has been Submitted');
      return redirect()->back()->with('feed_success', 'feedback submitted successfully');;
      
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Feedback  $feedback
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
        $feedback_detail=Feedback::find($id);
        return view('feedback.show',compact('feedback_detail'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Feedback  $feedback
     * @return \Illuminate\Http\Response
     */
    public function edit(Feedback $feedback,$id)
    {
        //
        
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Feedback  $feedback
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        
    }
    public function statusupdate(Request $request, $id)
    {   
        
        $input = $request->all();       
        $feedback = Feedback::find($id);
        $feedback->update($input);
         return redirect()->back()
            ->with('success', 'marked successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Feedback  $feedback
     * @return \Illuminate\Http\Response
     */
    public function destroy(Feedback $feedback)
    {
        //
    }

   public function sendMail($email,  $message ,$sub){
        Mail::raw($message, function($message) use ($email,$sub)
        {
            $message->from('system@yegnatradinget.com', 'test company -- ')->subject($sub);

            $message->to($email);
        });
       }  

}
