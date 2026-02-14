<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
 

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css" integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous">
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.3/dist/umd/popper.min.js" integrity="sha384-ZMP7rVo3mIykV+2+9J3UJ46jBk0WLaUAdn689aCwoqbBJiSnjAK/l8WvCWPIPm49" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/js/bootstrap.min.js" integrity="sha384-ChfqqxuZUCnJSK3+MXmPNIyE6ZbWh2IMqE241rYiqJxyMiZ6OW/JmZQ5stwEULTy" crossorigin="anonymous"></script>
    <style>


    .information{
        height: 30px;
       
    }
    .information table {
       
        margin-top: 0px;
    }
  
    .container{
       padding: 3%;
       min-width: 90%;
    top:0px;
    bottom:0px;
    left:0px;
    right:0px;
    }
    .card{
        background-color: rgb(247, 244, 145);
    }
    body{
        margin: 0;
        padding: 0;
        background-color: rgb(247, 244, 145);
        max-height: 100%;
        overflow: inherit;
        
  
    }
    th{
        font-size: 14px;
         height: 70px;
    }
    p,td{
        font-size: 12px;
        text-align: center;
    }
 
    hr{
        max-width: 200px;
    }
    #tr2{
        max-width: 100%;
        padding: 5%;
        overflow: hidden;
    }
    tr{
        justify-content: center;
        align-items: center;
        height: 30px;
        
    }
    td{
        align-content: center;
        text-align: center;
        height: 20px;
        font-size: 10px;
        vertical-align: bottom;
        
    }
    table{
        align-content: space-around;
        justify-content: center;
        width: 100%;
        

    }
    #middle{
        height: 200px;
        
    }
    img{
        position: fixed-top;
        float: left;
    }
    #companyname{
        color: yellow purple orange;
    }
    .phone{
        margin-bottom: 20px;
        padding-bottom: 10px;
        margin-top: 0px;
    }
    @page { margin:0px; }
</style>
</head>
<body>
    <div class="container">
        <h2 class="text-center text-secondary">
                
            Yegna Trading PLC <br>
        </h2>
        <div class="information">
          
            <table >
                <span>Print Time: {{$printtime}}</span><p class="datetext" style="float: right;">Date : {{date('M/d/Y',strtotime($grn_print->received_date))}}</p>
                <tr style="margin-top: 0px;">
                    <td>
                        <img src="../public/assets/yegna.png" alt="Logo" width="60" height="60"
                             />
                    </td>
                    <td>
              
               
               
               
                    </td>
                </tr>
                <tr>
                    <td class="phone">
                       
                      
                        <h6><b>+251943000003</b>/ <b>+251943000004</b> /<b>+251943373737</b> /<b>+251943383838</b></h6>
                       
                    </td>
                    <td>
                       
                    </td>
                </tr>
            </table>
        </div>
        <h3 class="text-secondary text-center mt-5">
            Goods Receive Note
        </h3>
        <div class="card border-danger mt-2">
            <div class="justify-content-center align-items-center p-3">
                <div style="float: right;">
                    <h5 >No : {{$grn_print->id }}</h5>
                    <p >Invoice No :  {{$po_number}}</p>
                </div>
               
                <table  style="width: 75%;margin-top:90px;">
                    <thead class="text-center">
                        <th>From</th>
                        
                        <th>Store Location</th>
                    </thead>
                  
                    <tr>
                        <td>
                            {{$supplier_name->supplier_name}}
                           
                        </td>
                     <td>
                        {{$store_location}}
                        </td> 
                    </tr> 
                </table>
                        
                      
                  
                 
                  
             
           
            </div>
    
            <div class="card-footer">
              
                <table class="table-striped align-items-center mb-0 mt-0" id="middle" >
                    <thead class="text-center">
                        <tr>
                            <th>No.</th>
                                <th >
                                    Item  Description</th>
                            <th>
                                Unit</th>
                            <th>
                                Quantity</th>
                                <th>
                                    Unit Price
                                </th>

                                <th >
                                    Total Ammount</th>
    
                        </tr>
                    </thead>
                    <tbody>
                       @foreach ($item_purchase_data as $key=> $item)
                           
                      
                        <tr>
                            <td>
                                <p>  {{$key+1}}</p>
                              
                            </td>
                            <td>
                                <div class="d-flex ">
    
                                    <div class="my-auto">
    
                                        <p >
                                            {{ $item->item_type }}
                                        </p>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <p>
                                    {{ $item->unit_of_measure }}
                                </p>
                            </td>
                            <td>
    
                                <p>
                                    {{ $item->quantity }} </p>
                            </td>
    
                            <td>
                                <p> {{$item->unit_price}}</p>
                               
                            </td>
                            <td>
                                <p>

                               
                                {{ $item->unit_price * $item->quantity }}
                                </p>
                            </td>
    
    
                        </tr>
                        
                        
                        @endforeach
                        <tr><td></td><td></td><td></td><td></td>
                            <td>
                                
                                <h5>
                                    {{ $grn_print->grand_total }} birr
                                </h5> 
                            </td>
                        </tr>
    
    
                    </tbody>
                </table> 
              
 
            </div>
    
        </div>
        <div class="row mt-5">
            <table class="table">
                
                    <tr>
                        <td>
                        
                            {{-- Ammount In Words --}}
                        
                    </td>
                    <td>
                      <b>{{$word ?? ''}}</b>
                          
                    </td>
                </tr>
                   
                   
                <tr id="tr2" class="mt-3">
                    
                        <td class="col-md-3 p-3"><p>Delivered_By :-</p>Name & Signature _______________________________________<br>
                      <div class="mt-3">  Date ________________</div> 
                        </td>
                        <td class="col-md-3 p-3"><p>Received_By :-</p>Name & Signature _______________________________________<br>
                            <div class="mt-3">  Date ________________</div> </td>
                        <td class="col-md-3 p-3"><p>Approved_By :-</p>Name & Signature _______________________________________<br>
                            <div class="mt-3">  Date ________________</div> </td>
                   
                   
                </tr>
                  
               
                
            </table>
        </div>
        
        <div class="footer">
            
      

 

    <p class="mt-3 text-sm">
        Distribution:- Original-Finance &nbsp; &nbsp; 1 <sup>st</sup> copy - Customer&nbsp; &nbsp;   2 <sup>nd</sup> copy - Store Keeper&nbsp; &nbsp;   3 <sup>rd</sup> copy - Pad
    </p>

        </div>


        </div>
       
    
</body>
</html>
