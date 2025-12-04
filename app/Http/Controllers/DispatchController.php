<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\PromoCode;
use App\Work;
use Illuminate\Support\Facades\DB;
class DispatchController extends Controller
{
    public function find_work(Request $request)
    {
        $input = $request->all();
        $work = Work::where('work_id',$input['work_id'])->first();
        $workplace_name = DB::table('workplaces')->where('id',$work->workplace_id)->value('first_name');
        $staff_name = DB::table('staffs')->where('id',$work->staff_id)->value('first_name');
        $status = DB::table('booking_statuses')->where('id',$work->status)->value('status_name');
        $work_type = DB::table('work_types')->where('id',$work->work_type)->value('name');
        $speciality_type = DB::table('speciality_categories')->where('id',$work->speciality_type)->value('speciality_type');
        $payment_method = DB::table('payment_methods')->where('id',$work->payment_method)->value('payment');
        $booking_type = "";
        if($work->booking_type == 1){
            $booking_type = "Instant";
        }else{
            $booking_type = "Book Later";
        }
        if(is_object($work)){
            return '<div class="col-md-6">
                <table class="table">
                <tbody><tr>
                  <th style="color:#000">Label</th>
                  <th style="color:#000">Value</th>
                </tr>
                <tr>
                  <td style="color:	#808080"><b>Work ID</b></td>
                  <td style="color:	#808080">'.$work->work_id.'</td>
                </tr>
                <tr>
                  <td style="color:	#808080"><b>Workplace name</b></td>
                  <td style="color:	#808080">'.$workplace_name.'</td>
                </tr>
                <tr>
                  <td style="color:	#808080"><b>Work type</b></td>
                  <td style="color:	#808080">'.$work_type.'</td>
                </tr>
                <tr>
                  <td style="color:	#808080"><b>Booking type</b></td>
                  <td style="color:	#808080">'.$booking_type.'</td>
                </tr>
                <tr>
                  <td style="color:	#808080"><b>Staff name</b></td>
                  <td style="color:	#808080">'.$staff_name.'</td>
                </tr>
                <tr>
                  <td style="color:	#808080"><b>Status</b></td>
                  <td style="color:	#808080">'.$status.'</td>
                </tr>
                </tbody>
            </table>
            </div>
            
            <div class="col-md-6">
                <table class="table">
                <tbody><tr>
                  <th style="color:#000">Label</th>
                  <th style="color:#000">Value</th>
                </tr>
                <tr>
                  <td style="color:	#808080"><b>Pickup location</b></td>
                  <td style="color:	#808080">'.$work->pickup_address.'</td>
                </tr>
                <tr>
                  <td style="color:	#808080"><b>Drop location</b></td>
                  <td style="color:	#808080">'.$work->drop_address.'</td>
                </tr>
                <tr>
                  <td style="color:	#808080"><b>Speciality Type</b></td>
                  <td style="color:	#808080">'.$speciality_type.'</td>
                </tr>
                <tr>
                  <td style="color:	#808080"><b>Payment method</b></td>
                  <td style="color:	#808080">'.$payment_method.'</td>
                </tr>
                <tr>
                  <td style="color:	#808080"><b>Total</b></td>
                  <td style="color:	#808080">'.$work->total.'</td>
                </tr>
                <tr>
                  <td style="color:	#808080"><b>Date & Time</b></td>
                  <td style="color:	#808080">'.$work->pickup_date.'</td>
                </tr>
                </tbody>
            </table>
            </div>';
        }else{
            return '<h4 style="color:#000"><center>Sorry, invalid work id..</center></h4>';
        }
        
    }
}
