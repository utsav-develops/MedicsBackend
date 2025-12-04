<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\PrivacyPolicy;
use App\UserType;
use Validator;
use App\TcpAcceptance;

class PrivacyPolicyController extends Controller
{
    
    
    public function staff_policy(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($input, [
            'lang' => 'required'
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        if($input['lang'] == 'en'){
            $data = PrivacyPolicy::select('id','title','description','status')->where('status',1)->where('user_type_id',2)->get();
        }else{
            $data = PrivacyPolicy::select('id','title_ar as title','description_ar as description','status')->where('status',1)->where('user_type_id',2)->get();
        }
        
        return response()->json([
            "result" => $data,
            "count" => count($data),
            "message" => 'Success',
            "status" => 1
        ]);
    }
    
    public function accept_policies(Request $request)
{
    $input = $request->all();
    $validator = Validator::make($input, [
        'privacy_policy_id' => 'required|exists:privacy_policies,id',
        'status' => 'required',
        'accepted_at' => 'required',
        'staff_id' => 'required',
        'workplace_id' => 'required',
    ]);
    if ($validator->fails()) {
        return $this->sendError($validator->errors());
    }
    $data['privacy_policy_id'] = $input['privacy_policy_id'];
    $data['status'] = $input['status'];
    $data['accepted_at'] = $input['accepted_at'];
    if($input['staff_id']==0){
        $data['workplace_id']=$input['workplace_id'];
    }
    else if($input['workplace_id']==0){
        $data['staff_id']=$input['staff_id'];
    }
    TcpAcceptance::create($data);

    // $acceptance = new TcpAcceptance();
    // $acceptance->privacy_policy_id = $input['privacy_policy_id'];
    // $acceptance->user_id = auth()->user()->id; // Assuming the user is authenticated
    // $acceptance->accepted = $input['accepted'];
    // $acceptance->accepted_at = $input['accepted_at'];
    // $acceptance->save();

    if($input['privacy_policy_id']){
        $result = TcpAcceptance::where('id',$input['privacy_policy_id'])->first();
        return $result;
    }
}

public function check_policies(Request $request)
{
    $input = $request->all();
    $validator = Validator::make($input, [
        'staff_id' => 'required'
    ]);
    if ($validator->fails()) {
        return $this->sendError($validator->errors());
    }
    if($input['staff_id']){
    $result = TcpAcceptance::where('staff_id', $input['staff_id'])->first();
    return $result ?? ['status' => 0];
    }
    else{
        return ['status' => 0];
    }
}

public function check_workplace_policies(Request $request)
{
    $input = $request->all();
    $validator = Validator::make($input, [
        'workplace_id' => 'required'
    ]);
    if ($validator->fails()) {
        return $this->sendError($validator->errors());
    }
    if($input['workplace_id']){
    $result = TcpAcceptance::where('workplace_id', $input['workplace_id'])->first();
    return $result ?? ['status' => 0];
    }
    else{
        return ['status' => 0];
    }
}

    public function sendError($message) {
        $message = $message->all();
        $response['error'] = "validation_error";
        $response['message'] = implode('',$message);
        $response['status'] = "0";
        return response()->json($response, 200);
    } 
}
