<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Work;
use App\Models\WorkSubType;
use App\Models\WorkType;
use App\StaffSpeciality;
use App\SpecialityCategory;
use App\Workplace;
use App\Rating;
use App\PaymentMethod;
use App\CancellationReason;
use App\WorkHistory;
use Validator;

class BookingDetailsController extends Controller
{
    
    public function booking_details(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($input, [
            'work_id' => 'required',
            'country_id' => 'required'
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        $dar = Work::where('id',$input['work_id'])->first();
        if($dar){
        $work['id'] = $dar->id;
        $work['work_id'] = $dar->work_id;
        $work['pickup_date'] = $dar->pickup_date;
        $work['pickup_time'] = $dar->pickup_time;
        $work['pickup_location_address'] = $dar->pickup_location_address;
        $work['drop_location_address'] = $dar->drop_location_address;
        $work['speciality-id'] = $dar->speciality-id;
        $staff_speciality = StaffSpeciality::where('id',$dar->speciality-id)->where('staff_id', $dar->staff-id)->first();
        $work['speciality_brand'] = $staff_speciality['brand'];
        $work['speciality_color'] = $staff_speciality['color'];
        $work['speciality_name'] = $staff_speciality['speciality_name'];
        $work['speciality_number'] = $staff_speciality['speciality_number'];
        $speciality_type= SpecialityCategory::where('id',$dar->speciality_type)->where('country_id', $input['country_id'])->first();
        $work['speciality_type'] = $speciality_type['speciality_type'];
        $work['base_rate'] = $speciality_type['base_rate'];
        $work['price_per_km'] = $speciality_type['price_per_km'];
        $workplace_name = Workplace::where('id',$dar->workplace-id)->first();
        $work['first_name'] = $workplace_name['first_name'];
        $work['last_name'] = $workplace_name['last_name'];
        $rating = Rating::where('work_id',$dar->id)->where('workplace_id',$dar->workplace-id)->where('staff_id',$dar->staff-id)->first();
        $work['rating'] = $rating['rating'];
        $work['rating_feedback'] = $rating['rating_feedback'];
        $work['total'] = $dar->total;
        $work['sub_total'] = $dar->sub_total;
        $work['discount'] = $dar->discount;
        $payment_method = PaymentMethod::where('id',$dar->payment_method)->where('country_id', $input['country_id'])->first();
        $work['payment_mode'] = $payment_method['payment'];
        return response()->json([
            "result" => $work,
            "message" => 'Success',
            "count" => count($work),
            "status" => 1
        ]);
    }
    }
    
    public function staff_booking_list(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($input, [
            'staff_id' => 'required',
            'country_id' => 'required'
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        $dat = WorkHistory::where('staff_id',$input['staff_id'])->get();
         $j=0;
        if(sizeof($dat) > 0){
        foreach($dat as $data){
            // echo $data; exit;
        $dar = Work::where('id',$data->work_id)->first();
        $work[$j]['id'] = $dar->id;
        $work[$j]['work_id'] = $dar->work_id;
        $work[$j]['pickup_date'] = $dar->pickup_date;
        $work[$j]['pickup_time'] = $dar->pickup_time;
        $work[$j]['pickup_location_address'] = $dar->pickup_location_address;
        $work[$j]['drop_location_address'] = $dar->drop_location_address;
        $work[$j]['speciality_id'] = $dar->speciality-id;
        $work[$j]['total'] = $dar->total;
        $work[$j]['status'] = $dar->status;
        $staff_speciality = StaffSpeciality::where('id',$dar->speciality-id)->where('staff_id', $dar->staff-id)->first();
        $work[$j]['speciality_brand'] = $staff_speciality['brand'];
        $work[$j]['speciality_color'] = $staff_speciality['color'];
        $work[$j]['speciality_name'] = $staff_speciality['speciality_name'];
        $work[$j]['speciality_number'] = $staff_speciality['speciality_number'];
        $work[$j]['speciality_type'] = SpecialityCategory::where('id',$dar->speciality_type)->where('country_id', $input['country_id'])->value('speciality_type');
        $j++;
        } 
        return response()->json([
            "result" => $work,
            "message" => 'Success',
            "count" => count($work),
            "status" => 1
        ]);
    }else {
        return response()->json([
            "message" => 'No works found',
            "status" => 0
        ]);
    }
    }
    
    public function staff_booking_details(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($input, [
            'work_id' => 'required',
            'country_id' => 'required'
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        $dar = Work::where('id',$input['work_id'])->first();
        if($dar){
        $work['id'] = $dar->id;
        $work['work_id'] = $dar->work_id;
        $work['pickup_date'] = $dar->pickup_date;
        $work['pickup_time'] = $dar->pickup_time;
        $work['pickup_location_address'] = $dar->pickup_location_address;
        $work['drop_location_address'] = $dar->drop_location_address;
        $work['speciality-id'] = $dar->speciality-id;
        $staff_speciality = StaffSpeciality::where('id',$dar->speciality-id)->where('staff_id', $dar->staff-id)->first();
        $work['speciality_brand'] = $staff_speciality['brand'];
        $work['speciality_color'] = $staff_speciality['color'];
        $work['speciality_name'] = $staff_speciality['speciality_name'];
        $work['speciality_number'] = $staff_speciality['speciality_number'];
        $speciality_type= SpecialityCategory::where('id',$dar->speciality_type)->where('country_id', $input['country_id'])->first();
        $work['speciality_type'] = $speciality_type['speciality_type'];
        $work['base_rate'] = $speciality_type['base_rate'];
        $work['price_per_km'] = $speciality_type['price_per_km'];
        $workplace_name = Workplace::where('id',$dar->workplace-id)->first();
        $work['first_name'] = $workplace_name['first_name'];
        $work['last_name'] = $workplace_name['last_name'];
        $rating = Rating::where('work_id',$dar->id)->where('workplace_id',$dar->workplace-id)->where('staff_id',$dar->staff-id)->first();
        $work['rating'] = $rating['rating'];
        $work['rating_feedback'] = $rating['rating_feedback'];
        $work['total'] = $dar->total;
        $work['sub_total'] = $dar->sub_total;
        $work['discount'] = $dar->discount;
        $payment_method = PaymentMethod::where('id',$dar->payment_method)->where('country_id', $input['country_id'])->first();
        $work['payment_mode'] = $payment_method['payment'];
        return response()->json([
            "result" => $work,
            "message" => 'Success',
            "count" => count($work),
            "status" => 1
        ]);
    }
    }
    
    
    
    public function get_work_type(Request $request)
    {
       $input = $request->all();
       if($input['lang'] == 'en'){
            $data = WorkType::select('id','name','active_icon','inactive_icon','speciality_mode','status')->where('status',1)->orderBy('sort','asc')->get();
       }else{
           $data = WorkType::select('id','name_ar as name','active_icon','inactive_icon','speciality_mode','status')->where('status',1)->orderBy('sort','asc')->get();
       }
       
        foreach($data as $key => $value){
            if($input['lang'] == 'en'){
                $sub_type = WorkSubType::select('id','work_sub_type')->where('work_type',$value->id)->get();
                $sub_type_labels = WorkSubType::where('work_type',$value->id)->pluck('work_sub_type');
            }else{
                $sub_type = WorkSubType::select('id','work_sub_type_ar as work_sub_type')->where('work_type',$value->id)->get();
                $sub_type_labels = WorkSubType::where('work_type',$value->id)->pluck('work_sub_type_ar as work_sub_type');
            }
            $data[$key]['work_sub_type'] = $sub_type;
            $data[$key]['work_sub_type_labels'] = $sub_type_labels;
            
        }
        
        return response()->json([
            "result" => $data,
            "count" => count($data),
            "message" => 'Success',
            "status" => 1
        ]);
    }
    public function sendError($message) {
        $message = $message->all();
        $response['error'] = "validation_error";
        $response['message'] = implode('',$message);
        $response['status'] = "0";
        return response()->json($response, 200);
    } 
}
