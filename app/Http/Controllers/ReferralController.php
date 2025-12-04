<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\ReferralSetting;
use App\Workplace;
use App\Staff;
use Validator;

class ReferralController extends Controller
{
    
     public function get_staff_referral_message(Request $request)
    {
        $input = $request->all();

        $validator = Validator::make($input, [
            'staff_id' => 'required',
            'lang' => 'required'
        ]);

        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        if($input['lang'] == 'en'){
            $data = ReferralSetting::select('id','referral_message')->first();
            $code = Staff::where('id',$input['staff_id'])->value('referral_code');
        }else{
            $data = ReferralSetting::select('id','referral_message_ar as referral_message')->first();
            $code = Staff::where('id',$input['staff_id'])->value('referral_code');
        }
        $referred_by_names = Staff::select('first_name', 'last_name')->where('refered_by',$input['staff_id'])->first();

        return response()->json([
            "result" => $data,
            "referred_name" => $referred_by_names,
            "code" => $code,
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
