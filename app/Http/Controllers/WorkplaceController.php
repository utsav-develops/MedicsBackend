<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Validator;
use App\Workplace;
use App\Models\WorkType;
use App\Models\WorkSubType;
use App\Faq;
use App\ReferralSetting;
use App\PrivacyPolicy;
use App\CancellationReason;
use App\StaffSpeciality;
use App\NotificationMessage;
use App\WorkplaceSosContact;
use App\ContactSetting;
use App\Currency;
use App\Status;
use App\Country;
use App\Staff;
use App\ComplaintCategory;
use App\ComplaintSubCategory;
use App\Complaint;
use App\Models\Package;
use App\Models\Subscription;
use App\Models\WorkplaceSubscriptionHistory;
use App\PaymentMethod;
use App\SpecialityCategory;
use App\Models\WorkplaceOffer;
use App\WorkplaceWalletHistory;
use App\InstantOffer;
use App\PromoCode;
use App\WorkplaceFavourite;
use App\AppSetting;
use App\Work;
use Cartalyst\Stripe\Stripe;
use Illuminate\Support\Facades\DB;
use Kreait\Firebase;
use Kreait\Firebase\Factory;
use Kreait\Firebase\ServiceAccount;
use Kreait\Firebase\Database;
use Mail;
use DateTime;
class WorkplaceController extends Controller
{
    public function update_phone_number(Request $request){
        
        $input = $request->all();
        $validator = Validator::make($input, [
        	'phone_number' => 'required',
        	'id' => 'required'
        ]);

        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        
        $exist = Workplace::where('email',$input['email'])->where('id','!=',$input['id'])->value('id');
        if(!$exist){
            $token = md5($input['email'].time());
            $check_verified = Workplace::where('email',$input['email'])->where('id',$input['id'])->where('email_verification_status',1)->value('id');
            if(!$check_verified){
               $mail_header = array("token" => $token);
                $this->send_verification_email($mail_header,'Verify your email',$input['email']);
                Workplace::where('id',$input['id'])->update(['email_verification_status' => 0, 'email_verification_code' => $token, 'email' => $input['email']]);
                return response()->json([
                    "message" => 'Success',
                    "status" => 1
                ]); 
            }else{
                return response()->json([
                    "message" => 'Success',
                    "status" => 1
                ]);
            }
        }else{
            return response()->json([
                "message" => 'Sorry already exist',
                "status" => 0
            ]);
        }
    }
    
    public function verify_email($token){
        $workplace = Workplace::where('email_verification_code',$token)->first();   
        if(is_object($workplace)){
            if($workplace->email_verification_status == 0){
                Workplace::where('id',$workplace->id)->update([ 'email_verification_status' => 1 ]);
                echo "Successfully verified";
            }else{
                echo "This email already verified";
            }    
        }else{
            echo "Sorry invalid link";
        }
        
    }
    
    public function get_documents(Request $request){
        $input = $request->all();
        $validator = Validator::make($input, [
            'workplace_id' => 'required',
            'lang' => 'required'
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        $data = [];
        $workplace_favourite = WorkplaceFavourite::where('id',$input['workplace_id'])->first();
        $data[0]['path'] = $workplace_favourite->Address_Image;
        $data[0]['document_name'] = 'id_proof';
        $data[0]['status'] = $workplace_favourite->approval_status;


        if($input['lang'] == 'en'){
            $data[0]['status_name'] = Status::where('id',$workplace_favourite->approval_status)->value('name');
        }else{
            $data[0]['status_name'] = Status::where('id',$workplace_favourite->approval_status)->value('name_ar');
        }
        $result['documents'] = $data;
        $result['details']['workplace_id'] = $workplace_favourite->id;
        return response()->json([
            "result" => $result,
            "message" => 'Success',
            "status" => 1
        ]);
    }

    public function update_phone(Request $request){
        $input = $request->all();
        $validator = Validator::make($input, [
            'id' => 'required',
            'phone_with_code' => 'required',
            'phone_number' => 'required'
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        if (Workplace::where('id', $input['id'])->update([
            'phone_with_code' => $input['phone_with_code'],
            'phone_number' => $input['phone_number'],
            ])) {
            return response()->json([
                "message" => 'Success',
                "status" => 1
            ]);
        }else{
            return response()->json([
                "message" => 'Sorry something went wrong',
                "status" => 0
            ]);
        }
    }
    
    public function update_document(Request $request){
        $input = $request->all();
        $validator = Validator::make($input, [
            'table' => 'required',
            'update_field' => 'required',
            'update_value' => 'required',
            'find_field' => 'required',
            'find_value' => 'required',
            'status_field' => 'required'
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        DB::table($input['table'])->where($input['find_field'],'=',$input['find_value'])->update([
            $input['update_field'] => $input['update_value'], $input['status_field'] => "Waiting for Approval"
        ]);
        return response()->json([
            "message" => 'Success',
            "status" => 1
        ]);
    }
    
    public function image_upload(Request $request){
        $input = $request->all();
        $validator = Validator::make($input, [
            'image' => 'required|image' // Ensure the uploaded file is an image
        ]);
    
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
    
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $name = time().'.'.$image->getClientOriginalExtension();
            // Use the env function to retrieve the upload path
            $baseUploadPath = env('UPLOAD_PATH', public_path('uploads'));
            $destinationPath = $baseUploadPath.'/staffs'; // Assuming all staff images go into 'staffs' directory
            $image->move($destinationPath, $name);
            // Generate the URL to access the image
            $fileUrl = env('APP_URL')."/uploads/staffs/{$name}";
    
            return response()->json([
                "result" => $fileUrl,
                "message" => 'Success',
                "status" => 1
            ]);
        } else {
            return response()->json([
                "message" => 'Sorry, something went wrong',
                "status" => 0
            ]);
        }
    }
    
    
    public function wallet_payment_methods(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($input, [
            'country_id' => 'required',
            'lang' => 'required'
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        if($input['lang'] == 'en'){
            $data = PaymentMethod::select('id','payment','payment_type','icon','status')->where('status',1)->whereNotIn('payment_type', [1,2,3,4])->where('country_id',$input['country_id'])->get();
        }else{
            $data = PaymentMethod::select('id','payment_ar as payment','payment_type','icon','status')->where('status',1)->whereNotIn('payment_type', [1,2,3,4])->where('country_id',$input['country_id'])->get();
        }
        
        return response()->json([
            "result" => $data,
            "count" => count($data),
            "message" => 'Success',
            "status" => 1
        ]);
    }
    
    public function workplace_offers(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($input, [
            'workplace_id' => 'required',
            'lang' => 'required'
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        if($input['lang'] == 'en'){
            $data = WorkplaceOffer::select('id','title','description','image','view_status','type','ref_id','status')->where('workplace_id',$input['workplace_id'])->where('status',1)->orderBy('view_status', 'DESC')->get();
        }else{
            $data = WorkplaceOffer::select('id','title_ar as title','description_ar as description','image','view_status','type','ref_id','status')->where('workplace_id',$input['workplace_id'])->where('status',1)->orderBy('view_status', 'DESC')->get();
        }
        
        return response()->json([
            "result" => $data,
            "count" => count($data),
            "message" => 'Success',
            "status" => 1
        ]);
    }
    
    public function update_view_status(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($input, [
            'workplace_id' => 'required',
            'offer_id' => 'required',
            'status' => 'required'
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        WorkplaceOffer::where('workplace_id',$input['workplace_id'])->where('id',$input['offer_id'])->update([ 'view_status' => $input['status']]);
        $offer = WorkplaceOffer::where('id',$input['offer_id'])->first();
        if(is_object($offer) && $offer->type == 1){
            $instant = InstantOffer::where('id',$offer->ref_id)->first();
            $data['country_id'] = Workplace::where('id',$input['workplace_id'])->value('country_id');
            $data['workplace_id'] = $input['workplace_id'];
            $data['promo_name'] = $instant->offer_name;
            $data['promo_code'] = $this->getToken(8);
            $data['description'] = $instant->offer_description;
            $data['promo_type'] = $instant->discount_type;
            $data['discount'] = $instant->discount;
            $data['redemptions'] = 1;
            $data['status'] = 1;
            PromoCode::create($data);
        }
        return response()->json([
            "message" => 'Success',
            "status" => 1
        ]);
    }
    
    public function crypto_rand_secure($min, $max)
    {
        $range = $max - $min;
        if ($range < 1) return $min; // not so random...
        $log = ceil(log($range, 2));
        $bytes = (int) ($log / 8) + 1; // length in bytes
        $bits = (int) $log + 1; // length in bits
        $filter = (int) (1 << $bits) - 1; // set all lower bits to 1
        do {
            $rnd = hexdec(bin2hex(openssl_random_pseudo_bytes($bytes)));
            $rnd = $rnd & $filter; // discard irrelevant bits
        } while ($rnd > $range);
        return $min + $rnd;
    }

    public function getToken($length)
    {
        $token = "";
        $codeAlphabet = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
        $codeAlphabet.= "0123456789";
        $max = strlen($codeAlphabet); // edited
    
        for ($i=0; $i < $length; $i++) {
            $token .= $codeAlphabet[$this->crypto_rand_secure(0, $max-1)];
        }
    
        return $token;
    }

     public function stripe_payment(Request $request){
        $input = $request->all();
        $stripe = new Stripe();
        $currency_code = AppSetting::value('currency_short_code');
        
        try {
            $charge = $stripe->charges()->create([
                'source' => $input['token'],
                'currency' => $currency_code,
                'amount'   => $input['amount'],
                'description' => 'For booking'
            ]);
            
            $data['order_id'] = 0;
            $data['workplace_id'] = $input['workplace_id'];
            $data['payment_mode'] = 2;
            $data['payment_response'] = $charge['id'];
            
                return response()->json([
                    "result" => $charge['id'],
                    "message" => 'Success',
                    "status" => 1
                ]);
            
        }
        catch (customException $e) {
            return response()->json([
                "message" => 'Sorry something went wrong',
                "status" => 0
            ]);
        }
    }
    
    
    public function get_gender(Request $request){
        $input = $request->all();
        $validator = Validator::make($input, [
            'workplace_id' =>'required',
        ]);

        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        
        $gender = Workplace::where('id',$input['workplace_id'])->value('gender');
        
        return response()->json([
            "result" => $gender,
            "message" => 'Success',
            "status" => 1
        ]);
        
    }
    
    public function get_subscription_list(Request $request){
        $input = $request->all();
        $validator = Validator::make($input, [
            'workplace_id' =>'required',
        ]); 
        if($validator->fails()){
            return $this->sendError($validator->errors());
        }
        $data = Subscription::get();
        $sub_id = Workplace::where('id',$input['workplace_id'])->value('current_sub_id');
        $subscription = "";
        if($sub_id){
            $subscription = Subscription::where('id',$sub_id)->first();
        }
        return response()->json([
            "result" => $data,
            "current_subscription" => $subscription,
            "message" => 'Success',
            "status" => 1
        ]);
    }
    
    public function add_subscription(Request $request){
        $input = $request->all();
        $validator = Validator::make($input, [
            'workplace_id' =>'required',
            'sub_id' =>'required',
        ]); 
        if($validator->fails()){
            return $this->sendError($validator->errors());
        }
        
        $data['workplace_id'] = $input['workplace_id'];
        $data['sub_id'] = $input['sub_id'];
        $sub = DB::table('subscriptions')->where('id',$input['sub_id'])->first();
        $data['purchased_at'] = date("Y/m/d");
        $data['expiry_at'] = date('Y-m-d', strtotime($data['purchased_at']. ' + '.$sub->validity.' days'));
        WorkplaceSubscriptionHistory::create($data);
        
        Workplace::where('id',$input['workplace_id'])->update([ 'current_sub_id' => $input['sub_id'], 'subscription_works' => $sub->free_bookings, 'sub_purchased_at' => date("Y-m-d"), 'sub_expired_at' => date('Y/m/d', strtotime("+".$sub->validity." days"))]);
        
        return response()->json([
            "result" => Workplace::where('id',$input['workplace_id'])->select('current_sub_id','subscription_works','sub_purchased_at','sub_expired_at')->first(),
            "message" => 'Success',
            "status" => 1
        ]);
    }
    
    public function get_subscription_details(Request $request){
        $input = $request->all();
        $validator = Validator::make($input, [
            'workplace_id' =>'required',
        ]); 
        if($validator->fails()){
            return $this->sendError($validator->errors());
        }
        $workplace = Workplace::where('id',$input['workplace_id'])->select('current_sub_id','subscription_works','sub_purchased_at','sub_expired_at')->first();

        if($workplace->current_sub_id != 0){
            //Expiry check
            $today = (new DateTime())->format('Y-m-d'); 
            $expiry = (new DateTime($workplace->sub_expired_at))->format('Y-m-d');
            if(strtotime($today) > strtotime($expiry)){
                $workplace = Workplace::where('id',$input['workplace_id'])->update([ 'current_sub_id' => 0, 'subscription_works' => 0, 'sub_purchased_at' => '', 'sub_expired_at' => ''])->first();
            }else if($workplace->subscription_works == 0){
                $workplace = Workplace::where('id',$input['workplace_id'])->update([ 'current_sub_id' => 0, 'subscription_works' => 0, 'sub_purchased_at' => '', 'sub_expired_at' => ''])->first();
            }
        }
        
        return response()->json([
            "result" => $workplace,
            "message" => 'Success',
            "status" => 1
        ]);
    }
    
    public function get_package(Request $request)
    {
        $input = $request->all();
        if($input['lang'] == 'en'){
            $data = Package::select('id','package_name','hours','kilometers', 'unit')->get();
        }else{
            $data = Package::select('id','package_name_ar as package_name','hours','kilometers', 'unit')->get();
        }
        return response()->json([
            "result" => $data,
            "message" => 'Success',
            "status" => 1
        ]);
    }
    
    public function alert_message(Request $request){

        $input = $request->all();
        $validator = Validator::make($input, [
        	'work_id' => 'required',
        ]);

        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        $workplace_id = Work::where('id',$input['work_id'])->value('workplace_id');
        $workplace = Workplace::where('id',$workplace_id)->value('phone_with_code');
        //print_r($workplace);exit;

        if($workplace){
            $message = "Hi, from".env('APP_NAME'). "  , Your staff will reach within 2mins, Hurry up!";
            $this->sendSms($workplace,$message);
            return response()->json([
                "message" => 'Success',
                "status" => 1
            ]);
        }

    }
    
    public function workplace_chat($id)
    {
       return view('workplace_chat');
    }
    
    //v4
    public function get_home(Request $request){
        $input = $request->all();
        $validator = Validator::make($input, [
            'lang' =>'required',
            'workplace_id' => 'required'
        ]); 
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        
        //Get work types
        if($input['lang'] == 'en'){
            $work_types = WorkType::select('id','name','active_icon','inactive_icon','speciality_mode','status')->where('status',1)->orderBy('sort','asc')->get();
        }else{
           $work_types = WorkType::select('id','name_ar as name','active_icon','inactive_icon','speciality_mode','status')->where('status',1)->orderBy('sort','asc')->get();
        }
       
        foreach($work_types as $key => $value){
            if($input['lang'] == 'en'){
                $sub_type = WorkSubType::select('id','work_sub_type')->where('work_type',$value->id)->get();
                $sub_type_labels = WorkSubType::where('work_type',$value->id)->pluck('work_sub_type');
            }else{
                $sub_type = WorkSubType::select('id','work_sub_type_ar as work_sub_type')->where('work_type',$value->id)->get();
                $sub_type_labels = WorkSubType::where('work_type',$value->id)->pluck('work_sub_type_ar as work_sub_type');
            }
            $work_types[$key]['work_sub_type'] = $sub_type;
            $work_types[$key]['work_sub_type_labels'] = $sub_type_labels;
        }
        
        $data['work_types'] = $work_types;
        $data['workplace_favourites'] = WorkplaceFavourite::where('workplace_id',$input['workplace_id'])->get();
        if($input['lang'] == 'en'){
            $data['packages'] = Package::select('id','package_name','hours','kilometers')->get();
        }else{
            $data['packages'] = Package::select('id','package_name_ar as package_name','hours','kilometers')->get();
        }
        return response()->json([
            "result" => $data,
            "message" => 'Success',
            "status" => 1
        ]);
    }
    
    public function add_favourite(Request $request){
        $input = $request->all();
        $validator = Validator::make($input, [
            'workplace_id' =>'required',
            'address' => 'required',
            'lat' => 'required',
            'lng' => 'required',
        ]); 
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }

        $input['lat'] = number_format($input['lat'], 4);
        $input['lng'] = number_format($input['lng'], 4);

        $check_exisitng = WorkplaceFavourite::where('lat',$input['lat'])->where('lng',$input['lng'])->first();
        if(!is_object($check_exisitng)){
            $data = WorkplaceFavourite::create($input);
        }
        else{
            return response()->json([
                "result" => WorkplaceFavourite::where('workplace_id',$input['workplace_id'])->get(),
                "message" => 'Success',
                "status" => 2
            ]);
        }
        return response()->json([
            "result" => WorkplaceFavourite::where('workplace_id',$input['workplace_id'])->get(),
            "message" => 'Success',
            "status" => 1
        ]);
    }
    
    public function get_wallet(Request $request){
        $input = $request->all();
        $validator = Validator::make($input, [
            'id' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        $data['wallet'] = Workplace::where('id',$input['id'])->value('wallet');
        
            $data['all'] = WorkplaceWalletHistory::select('id','type','message','amount','created_at','updated_at')->where('workplace_id',$input['id'])->orderBy('id', 'desc')->get();
            $data['expenses'] = WorkplaceWalletHistory::select('id','type','message','amount','created_at','updated_at')->where('workplace_id',$input['id'])->where('type',2)->orderBy('id', 'desc')->get();
            $data['receives'] = WorkplaceWalletHistory::select('id','type','message','amount','created_at','updated_at')->where('workplace_id',$input['id'])->where('type',1)->orderBy('id', 'desc')->get();
        
        if($data){
            return response()->json([
                "result" => $data,
                "message" => 'Success',
                "status" => 1
            ]);
        }else{
            return response()->json([
                "message" => 'Something went wrong',
                "status" => 0
            ]);
        }
    }
    
    public function add_wallet(Request $request){
        $input = $request->all();
        $validator = Validator::make($input, [
            'id' => 'required',
            'amount' => 'required'
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        $PaypalFee = 3.6/100 * $input['amount'];
        $RemainingAmount = $input['amount'] - $PaypalFee;
        
        $data['workplace_id'] = $input['id'];
        $data['type'] = 1;
        $data['message'] ="Added to wallet";
        $data['message_ar'] ="يا إى المحفظة";
        $data['amount'] = $input['amount'];
        $data['transaction_type'] = 1;
        WorkplaceWalletHistory::create($data);
        
        $old_wallet = Workplace::where('id',$input['id'])->value('wallet');
        $new_wallet = $old_wallet + $input['amount'];
        Workplace::where('id',$input['id'])->update([ 'wallet' => $new_wallet ]);
        return response()->json([
            "message" => 'Success',
            "status" => 1
        ]);
    }
    
    public function get_about(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($input, [
            'lang' => 'required'
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        
        $about_us = AppSetting::first();
        $contact_details = ContactSetting::first();
        $data['phone_number'] = $contact_details['phone_number'];
        $data['email'] = $contact_details['email'];
        $data['address'] = $contact_details['address'];
        $data['app_version'] = $about_us['app_version'];
        if($input['lang'] == 'en'){
            $data['about_us'] = $about_us['about_us'];
        }else{
            $data['about_us'] = $about_us['about_us_ar'];
        }
        
        return response()->json([
            "result" => $data,
            "message" => 'Success',
            "status" => 1
        ]);
    }
    
    public function add_sos_contact(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($input, [
            'workplace_id' =>'required',
            'name' => 'required',
            'phone_number' => 'required|numeric|digits_between:6,20'
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        $input['status'] = 1;
        $contact = WorkplaceSosContact::create($input);
        if($contact){
            return response()->json([
                "result" => $contact,
                "message" => 'Registered Successfully',
                "status" => 1
            ]);
        } else {
            return response()->json([
                "message" => 'Sorry, something went wrong !',
                "status" => 0
            ]);
        }
    }
    
    public function delete_sos_contact(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($input, [
            'workplace_id' =>'required',
            'contact_id' => 'required'
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        WorkplaceSosContact::where('id',$input['contact_id'])->delete();
        return response()->json([
            "message" => 'Deleted Successfully',
            "status" => 1
        ]);

    }
    
    public function sos_contact_list(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($input, [
            'workplace_id' =>'required'
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        $contact = WorkplaceSosContact::where('workplace_id',$input['workplace_id'])->get();
        if($contact){
            return response()->json([
                "result" => $contact,
                "message" => 'success',
                "status" => 1
            ]);
        } else {
            return response()->json([
                "message" => 'Sorry, something went wrong !',
                "status" => 0
            ]);
        }
    }
    
    public function sos_sms(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($input, [
            'workplace_id' =>'required',
            'booking_id' => 'required',
            'latitude' => 'required',
            'longitude' => 'required',
            'lang' => 'required'
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        if(env('MODE') == 'DEMO'){
            return response()->json([
                "message" => 'Now your project in demo mode, please swith to thre production or contact admin',
                "status" => 2
            ]);
        }
        $workplace = Workplace::where('id',$input['workplace_id'])->first();
        $contacts = WorkplaceSosContact::where('workplace_id',$input['workplace_id'])->get();
        $work = Work::where('id',$input['booking_id'])->first();
        if($input['lang'] == 'en'){
            $location = "https://maps.google.com/?ll=".$input['latitude'].",".$input['longitude'];
            $message = "Hi, this is  ".$workplace->first_name."  i believe i am in danger near ".$location." . Please help me by contacting the authorities.";
            $country_code = $workplace->country_code;
            if(count($contacts) > 0){
                foreach($contacts as $key => $value){
                    $this->sendSms($country_code.$value->phone_number,$message);
                }
                return response()->json([
                    "message" => 'SOS activated',
                    "status" => 1
                ]);
            }else{
                return response()->json([
                    "message" => 'Please add emergency numbers in sos settings page',
                    "status" => 0
                ]);
            }
        }else{
            $location = "https://maps.google.com/?ll=".$input['latitude'].",".$input['longitude'];
            $message = "محبا .. ه ".$workplace->first_name."  عد أنني في طر قر ".$location." . لرجاء معدت ن طري الاتصال باسلطا.";
            $country_code = $workplace->country_code;
            if(count($contacts) > 0){
                foreach($contacts as $key => $value){
                    $this->sendSms($country_code.$value->phone_number,$message);
                }
                return response()->json([
                    "message" => 'ت تعيل SOS',
                    "status" => 1
                ]);
            }else{
                return response()->json([
                    "message" => 'الرا إضاة أقام الطورئ في صفح إعدادات sos',
                    "status" => 0
                ]);
            }
        }
    }
    
    public function get_complaint_categories(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($input, [
            'lang' => 'required'
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        if($input['lang'] == 'en'){
            $data = ComplaintCategory::select('id','complaint_category_name','status')->where('status',1)->get();
        }else{
            $data = ComplaintCategory::select('id','complaint_category_name_ar as complaint_category_name','status')->where('status',1)->get();
        }
        return response()->json([
            "result" => $data,
            "message" => 'Success',
            "status" => 1
        ]);
    }
    
    public function get_complaint_sub_categories(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($input, [
            'complaint_category_id' => 'required',
            'lang' => 'required'
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        if($input['lang'] == 'en'){
            $data = ComplaintSubCategory::select('id','complaint_sub_category_name','short_description','status')->where('complaint_category',$input['complaint_category_id'])->where('status',1)->get();
        }else{
            $data = ComplaintSubCategory::select('id','complaint_sub_category_name_ar as complaint_sub_category_name','short_description_ar as short_description','status')->where('complaint_category',$input['complaint_category_id'])->where('status',1)->get();
        }
        return response()->json([
            "result" => $data,
            "message" => 'Success',
            "status" => 1
        ]);
    }
    
    public function add_complaint(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($input, [
            'work_id' => 'required',
            'complaint_category' => 'required',
            'complaint_sub_category' => 'required',
            'subject' => 'required',
            'description' => 'required'
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        $input['status'] = DB::table('statuses')->where('type','workplace_complaints')->value('id');
        $work = Work::where('id',$input['work_id'])->first();
        $input['workplace_id'] = $work->workplace_id;
        $input['staff_id'] = $work->staff_id;
        $data = Complaint::create($input);
        return response()->json([
            "message" => 'Success',
            "status" => 1
        ]);
    }
    
    public function payment_methods(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($input, [
            'lang' => 'required'
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        if($input['lang'] == 'en'){
            $data = PaymentMethod::select('id','payment','payment_type','icon','status')->where('status',1)->where('payment_type',2)->get();
        }else{
            $data = PaymentMethod::select('id','payment_ar as payment','payment_type','icon','status')->where('status',1)->where('payment_type',2)->get();
        }
        return response()->json([
            "result" => $data,
            "message" => 'Success',
            "status" => 1
        ]);
    }
    
    public function check_email(Request $request){
        $input = $request->all();
        $validator = Validator::make($input, [
        	'email' => 'required'
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        if(@$input['id']){
            $workplace = Workplace::where('id',$input['id'])->first();
            if($workplace->email_verification_status == 0){
                $email = $workplace->email;
                $token = md5($email.time());
                $mail_header = array("token" => $token);
                $this->send_verification_email($mail_header,'Verify your email',$email);
                Workplace::where('id',$input['id'])->update([ 'email_verification_code' => $token] );
                return response()->json([
                    "message" => 'Success',
                    "status" => 1
                ]); 
            }else{
                return response()->json([
                    "message" => 'Your email account already verified',
                    "status" => 1
                ]);
            }
        }else{
            //Check mail
            $exist = Workplace::where('email',$input['email'])->value('id');
            if(!$exist){
                return response()->json([
                    "message" => 'Success',
                    "status" => 1
                ]);
            }else{
                return response()->json([
                    "message" => 'Sorry already exist',
                    "status" => 0
                ]);
            }   
        }
    }
    
    public function register(Request $request)
    {
        $input = $request->all();
        $refered_by = $input['referral_code'];
        $validator = Validator::make($input, [
            'first_name' => 'required',
            'last_name' => 'required',
            'country_code' => 'required',
            'phone_with_code' => 'required',
            'phone_number' => 'required|numeric|digits_between:6,20|unique:workplaces,phone_number',
            'email' => 'required|email|regex:/^[a-zA-Z]{1}/|unique:workplaces,email',
            'password' => 'required',
            'fcm_token' => 'required'
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        $options = [
            'cost' => 12,
        ];
        $input['password'] = password_hash($input["password"], PASSWORD_DEFAULT, $options);
        $input['status'] = 1;
        $input['referral_code'] = '';
        $referrel_id = Workplace::where('referral_code',$refered_by)->value('id');
        if($referrel_id){
            $input['refered_by'] = $refered_by;
        }else{
            $input['refered_by'] = '';
        }
        $input['profile_picture'] = "workplaces/avatar.png";
        $workplace = Workplace::create($input);

        $factory = (new Factory)
        ->withServiceAccount(config_path().'/'.env('FIREBASE_FILE'));

        $firebase = $factory->withDatabaseUri(env('FIREBASE_DB'));
        
        $database = $firebase->createDatabase();
        if (is_object($workplace)) {
            if($refered_by != '' && $referrel_id){
                $referral_amount = AppSetting::where('id',1)->value('referral_amount');
                $existing_wallet_amount = Workplace::where('referral_code',$refered_by)->value('wallet');
                $wallet = $existing_wallet_amount + $referral_amount;
                Workplace::where('referral_code',$refered_by)->update(['wallet' => $wallet]);
                Workplace::where('id',$workplace->id)->update(['refered_by' => $referrel_id]);
                $content = "Referral Bonus";
                WorkplaceWalletHistory::create(['workplace_id' => $referrel_id, 'type' => 3, 'message' => $content, 'amount' => $referral_amount, 'transaction_type' => 1  ]);
            }
            $workplace->referral_code = 'CUS'.str_pad($workplace->id,5,"0",STR_PAD_LEFT);
            Workplace::where('id',$workplace->id)->update(['referral_code' => $workplace->referral_code]);
            // $token = md5($input['email'].time());
            // $mail_header = array("token" => $token);
            // $this->send_verification_email($mail_header,'Verify your email',$input['email']);
            $newPost = $database
            ->getReference('workplaces/'.$workplace->id)
            ->update([
                'booking_id' => 0,
                'booking_status' => 0,
                'is_searching' => 0,
                'workplace_name' => $workplace->first_name
            ]);
            return response()->json([
                "result" => $workplace,
                "message" => 'Registered Successfully',
                "status" => 1
            ]);
        } else {
            return response()->json([
                "message" => 'Sorry, something went wrong !',
                "status" => 0
            ]);
        }
    }
    
    public function get_speciality_categories(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($input, [
            'lang' => 'required',
            'speciality_mode' => 'required'
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        if($input['lang'] == 'en'){
            $data = SpecialityCategory::select('id','speciality_type','base_rate','price_per_km','active_icon','inactive_icon','description','status')->where('speciality_mode',$input['speciality_mode'])->get();
        }else{
            $data = SpecialityCategory::select('id','speciality_type_ar as speciality_type','base_rate','price_per_km','active_icon','inactive_icon','description_ar as description','status')->where('speciality_mode',$input['speciality_mode'])->get();
        }
        return response()->json([
            "result" => $data,
            "message" => 'Success',
            "status" => 1
        ]);
        
    }
    
    public function get_zone(Request $request){
        $input = $request->all();
        $validator = Validator::make($input, [
            'lat' => 'required',
            'lng' => 'required'
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        $zone = $this->find_in_polygon($input['lat'],$input['lng']);
        return response()->json([
            "result" => $zone,
            "message" => 'Success',
            "status" => 1
        ]);
    }
    
    public function delete_favourite(Request $request){
        $input = $request->all();
        $validator = Validator::make($input, [
            'id' => 'required'
        ]); 
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        WorkplaceFavourite::where('id',$input['id'])->delete();
        return response()->json([
            "message" => 'Success',
            "status" => 1
        ]);
    }
    
    public function update_email(Request $request){
        $input = $request->all();
        $validator = Validator::make($input, [
        	'email' => 'required|email|regex:/^[a-zA-Z]{1}/',
        	'id' => 'required'
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        $exist = Workplace::where('email',$input['email'])->where('id','!=',$input['id'])->value('id');
        if(!$exist){
            $token = md5($input['email'].time());
            $check_verified = Workplace::where('email',$input['email'])->where('id',$input['id'])->where('email_verification_status',1)->value('id');
            if(!$check_verified){
               $mail_header = array("token" => $token);
                $this->send_verification_email($mail_header,'Verify your email',$input['email']);
                Workplace::where('id',$input['id'])->update(['email_verification_status' => 0, 'email_verification_code' => $token, 'email' => $input['email']]);
                return response()->json([
                    "message" => 'Success',
                    "status" => 1
                ]); 
            }else{
                return response()->json([
                    "message" => 'Success',
                    "status" => 1
                ]);
            }
        }else{
            return response()->json([
                "message" => 'Sorry already exist',
                "status" => 0
            ]);
        }
    }
    
    public function profile_update(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($input, [
            'id' => 'required'
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        if($request->password){
            $options = [
                'cost' => 12,
            ];
            $input['password'] = password_hash($input["password"], PASSWORD_DEFAULT, $options);
            $input['status'] = 1;
        }else{
            unset($input['password']);
        }
        if (Workplace::where('id',$input['id'])->update($input)) {
            return response()->json([
                "result" => Workplace::where('id',$input['id'])->first(),
                "message" => 'Success',
                "status" => 1
            ]);
        } else {
            return response()->json([
                "message" => 'Sorry, something went wrong',
                "status" => 0
            ]);
        }
    }
    
    public function faq(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($input, [
            'lang' => 'required'
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        if($input['lang'] == 'en'){
            $data = Faq::select('id','question','answer','status')->where('status',1)->where('user_type_id',1)->get();
        }else{
            $data = Faq::select('id','question_ar as question','answer_ar as answer','status')->where('status',1)->where('user_type_id',1)->get();
        }
        return response()->json([
            "result" => $data,
            "message" => 'Success',
            "status" => 1
        ]);
    }
    
    public function get_favourites(Request $request){
        $input = $request->all();
        $validator = Validator::make($input, [
            'workplace_id' =>'required',
        ]); 
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        $data = WorkplaceFavourite::where('workplace_id',$input['workplace_id'])->get();
        return response()->json([
            "result" => $data,
            "message" => 'Success',
            "status" => 1
        ]);
    }

    public function favourites_status(Request $request){
        $input = $request->all();
        $validator = Validator::make($input, [
            'lat' =>'required',
            'lng' =>'required'
        ]); 
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        $input['lat'] = number_format($input['lat'], 4);
        $input['lng'] = number_format($input['lng'], 4);    

        $data = WorkplaceFavourite::where('lat', 'LIKE', $input['lat'].'%')->where('lng', 'LIKE', $input['lng'].'%')->pluck('approval_status');
        return response()->json([
            "result" => $data,
            "message" => 'Success',
            "status" => 1
        ]);
    }
    
    public function check_phone(Request $request){
        $input = $request->all();
        $validator = Validator::make($input, [
        	'phone_with_code' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        $data = array();
        $workplace = Workplace::where('phone_with_code',$input['phone_with_code'])->first();
        if(is_object($workplace)){
            $data['is_available'] = 1;
            $data['otp'] = "";
            return response()->json([
                "result" => $data,
                "message" => 'Success',
                "status" => 1
            ]);
        }else{
            $data['is_available'] = 0;
            $data['otp'] = rand(1000,9999);
            if(env('MODE') != 'DEMO'){
                $message = $message = "Hi ".env('APP_NAME'). "  , Your OTP code is:".$data['otp'];
                $this->sendSms($input['phone_with_code'],$message);
            }
            return response()->json([
                "result" => $data,
                "message" => 'Success',
                "status" => 1
            ]);
        }
    }
    
    public function get_workplace_notification_messages(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($input, [
            'workplace_id' => 'required',
            'lang' => 'required'
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        if($input['lang'] == 'en'){
            $data = NotificationMessage::select('id','title','message','status','created_at')->where('status',1)->where('type',1)->orderBy('id', 'DESC')->get();
        }else{
            $data = NotificationMessage::select('id','title_ar as title','message_ar as message','status','created_at')->where('status',1)->where('type',1)->orderBy('id', 'DESC')->get();
        }
        return response()->json([
            "result" => $data,
            "count" => count($data),
            "message" => 'Success',
            "status" => 1
        ]);
    }
    
    public function forgot_password(Request $request){
        $input = $request->all();
        $validator = Validator::make($input, [
        	'phone_with_code' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        $workplace = Workplace::where('phone_with_code',$input['phone_with_code'])->first();
        if(is_object($workplace)){
            $data['id'] = $workplace->id;
            $otp = rand(1000,9999);
            $data['otp'] = $otp;
            if(env('MODE') != 'DEMO'){
                $message = "Hi".env('APP_NAME')." , Your OTP code is:".$otp;
                $this->sendSms($input['phone_with_code'],$message);
            }
            return response()->json([
                "result" => $data,
                "message" => 'Success',
                "status" => 1
            ]);
        }else{
            return response()->json([
                "message" => 'Please enter valid phone number',
                "status" => 0
            ]);
        }
    }
    
    public function login(Request $request){
        $input = $request->all();
        $validator = Validator::make($input, [
            'phone_with_code' => 'required',
            'password' => 'required',
            'fcm_token' => 'required'
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        $credentials = request(['phone_with_code', 'password']);
        $workplace = Workplace::where('phone_with_code',$credentials['phone_with_code'])->first();
        if(!($workplace)){
            return response()->json([
                "message" => 'Invalid phone number or password',
                "status" => 0
            ]);
        }
        if(Hash::check($credentials['password'], $workplace->password)) {
            if($workplace->status == 1){
                Workplace::where('id',$workplace->id)->update([ 'fcm_token' => $input['fcm_token']]);
                return response()->json([
                    "result" => $workplace,
                    "message" => 'Success',
                    "status" => 1
                ]);   
            }else{
                return response()->json([
                    "message" => 'Your account has been blocked',
                    "status" => 0
                ]);
            }
        }else{
            return response()->json([
                "message" => 'Invalid phone number or password',
                "status" => 0
            ]);
        }
    }
    
    public function privacy_policies(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($input, [
            'lang' => 'required'
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        if($input['lang'] == 'en'){
            $data = PrivacyPolicy::select('id','title','description','status')->where('status',1)->where('user_type_id',1)->get();
        }else{
            $data = PrivacyPolicy::select('id','title_ar as title','description_ar as description','status')->where('status',1)->where('user_type_id',1)->get();
        }
        $rowCount = $data->count();
        return response()->json([
            "result" => $data,
            "message" => 'Success',
            "status" => 1,
            "total_rows" => $rowCount
        ]);
    }

    public function accept_policies(Request $request)
{
    $request->validate([
        'privacy_policy_id' => 'required|exists:privacy_policies,id',
        'accepted' => 'required|boolean',
        'accepted_at' => 'required|date',
    ]);

    $acceptance = new PrivacyPolicyAcceptance();
    $acceptance->privacy_policy_id = $request->privacy_policy_id;
    $acceptance->user_id = auth()->user()->id; // Assuming the user is authenticated
    $acceptance->accepted = $request->accepted;
    $acceptance->accepted_at = $request->accepted_at;
    $acceptance->save();

    return response()->json(['message' => 'Privacy policy acceptance recorded.']);
}


    
    public function get_profile(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($input, [
            'workplace_id' => 'required',
            'lang' => 'required'
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        $result = Workplace::where('id',$input['workplace_id'])->first();
        if($result->current_sub_id){
            $result->current_sub = Subscription::where('id',$result->current_sub_id)->value('sub_name');
        }else{
            $result->current_sub = "";
        }
        if (is_object($result)) {
            if($input['lang'] == 'ar'){
                if($result->gender == 0){
                    $result->gender_name = "قم بتحدي جنس";
                }else if($result->gender == 1){
                    $result->gender_name = "ذر";
                }else if($result->gender == 2){
                    $result->gender_name = "أنثى";
                }
            }else{
                if($result->gender == 0){
                    $result->gender_name = "Update your gender";
                }else if($result->gender == 1){
                    $result->gender_name = "Male";
                }else if($result->gender == 2){
                    $result->gender_name = "Female";
                }
            }
            return response()->json([
                "result" => $result,
                "message" => 'Success',
                "status" => 1
            ]);
        } else {
            return response()->json([
                "message" => 'Sorry, something went wrong...',
                "status" => 0
            ]);
        }
    }
    
    public function profile_picture_update(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($input, [
            'id' => 'required',
            'profile_picture' => 'required'
        ]);
        if ($validator->fails()) {
          return $this->sendError($validator->errors());
        }
        if(Workplace::where('id',$input['id'])->update($input)){
            return response()->json([
                "message" => 'Success',
                "status" => 1
            ]);
        }else{
            return response()->json([
                "message" => 'Sorry, something went wrong...',
                "status" => 0
            ]);
        }
    }
    
    public function profile_picture_upload(Request $request){
        $input = $request->all();
        $validator = Validator::make($input, [
            'image' => 'required'
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $name = time().'.'.$image->getClientOriginalExtension();
            $baseUploadPath = env('UPLOAD_PATH', public_path('uploads'));
            $destinationPath = $baseUploadPath.'/workplaces'; 
            $image->move($destinationPath, $name);
            $fileUrl = env('APP_URL')."/uploads/workplaces/{$name}";
    
            return response()->json([
                "result" => $fileUrl,
                "message" => 'Success',
                "status" => 1
            ]);
        } else {
            return response()->json([
                "message" => 'Sorry, something went wrong',
                "status" => 0
            ]);
        }
    }

    public function change_phone(Request $request){
        $input = $request->all();
        $validator = Validator::make($input, [
        	'phone_with_code' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        $data = array();
            $data['is_available'] = 0;
            $data['otp'] = rand(1000,9999);
            if(env('MODE') != 'DEMO'){
                $message = "Hi ".env('APP_NAME')." , Your OTP code is:".$data['otp'];
                $this->sendSms($input['phone_with_code'],$message);
            }
            return response()->json([
                "result" => $data,
                "message" => 'Success',
                "status" => 1
            ]);
    }
    
    public function get_promo_codes(Request $request){
        $input = $request->all();
        $validator = Validator::make($input, [
            'workplace_id' => 'required',
            'lang' => 'required'
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        if($input['lang'] == 'en'){
            $data = [];
            $codes = PromoCode::select('id','promo_name','promo_code','description','promo_type','discount','redemptions','min_rate','max_discount_value','status')->where('workplace_id',$input['workplace_id'])->orwhere('workplace_id',0)->get();
            
            foreach($codes as $key => $value){
                $using_count = WorkplacePromoHistory::where('workplace_id',$input['workplace_id'])->where('promo_id',$value->id)->where('status',1)->count();
                if($value->redemptions > $using_count){
                    array_push($data,$value);
                }
            }
        }else{
            $data = [];
            $codes = PromoCode::select('id','promo_name_ar as promo_name','promo_code_ar as promo_code','description_ar as description','promo_type','discount','redemptions','min_rate','max_discount_value','status')->where('workplace_id',$input['workplace_id'])->orwhere('workplace_id',0)->get();
            foreach($codes as $key => $value){
                $using_count = WorkplacePromoHistory::where('workplace_id',$input['workplace_id'])->where('promo_id',$value->id)->where('status',1)->count();
                if($value->redemptions > $using_count){
                    array_push($data,$value);
                }
            }
        }
        return response()->json([
            "result" => $data,
            "message" => 'Success',
            "status" => 1
        ]);
    }
    
    public function add_rating(Request $request){
        $input = $request->all();
        $validator = Validator::make($input, [
            'work_id' => 'required',
            'ratings' => 'required'
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        Work::where('id',$input['work_id'])->update([ 'ratings' => $input['ratings']]);
        $work = Work::where('id',$input['work_id'])->first();
        if(is_object($work)){
            $this->calculate_rating($work->staff_id);
            return response()->json([
                "result" => $work,
                "message" => 'Success',
                "status" => 1
            ]);
        }else{
            return response()->json([
                "message" => 'Something went wrong',
                "status" => 0
            ]);
        }
    }
    
    public function calculate_rating($staff_id)
    {
        $ratings_data = Work::where('staff_id',$staff_id)->where('ratings','!=', '0')->get();
        $data_sum = Work::where('staff_id',$staff_id)->get()->sum("ratings");
        $data = $data_sum / count($ratings_data);
        if($data){
            Staff::where('id',$staff_id)->update(['overall_ratings'=>number_format((float)$data, 1, '.', ''), 'no_of_ratings'=> count($ratings_data)]);
        }
    }
    
    public function get_referral_message(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($input, [
            'workplace_id' => 'required',
            'lang' => 'required'
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        if($input['lang'] == 'en'){
            $data['details'] = ReferralSetting::select('id','referral_message')->first();
        }else{
            $data['details'] = ReferralSetting::select('id','referral_message_ar as referral_message')->first();
        }
        $data['code'] = Workplace::where('id',$input['workplace_id'])->value('referral_code');
        return response()->json([
            "result" => $data,
            "message" => 'Success',
            "status" => 1
        ]);
    }
    
    public function reset_password(Request $request){
        $input = $request->all();
        $validator = Validator::make($input, [
            'id' => 'required',
            'password' => 'required'
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        $options = [
            'cost' => 12,
        ];
        $input['password'] = password_hash($input["password"], PASSWORD_DEFAULT, $options);
        if(Workplace::where('id',$input['id'])->update($input)){
            return response()->json([
                "message" => 'Success',
                "status" => 1
            ]);
        }else{
            return response()->json([
                "message" => 'Sorry something went wrong',
                "status" => 0
            ]);
        }
    }
    
    public function booking_list(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($input, [
            'workplace_id' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        $dat = Work::where('workplace-id',$input['workplace_id'])->get();
        $j=0;
        if(sizeof($dat) > 0){
            foreach($dat as $data){
                $dar = Work::where('id',$data->id)->first();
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
                "status" => 1
            ]);
        }else {
            return response()->json([
                "message" => 'No works found',
                "status" => 0
            ]);
        }
    }
    
    public function get_cancellation_policy(Request $request){
        $input = $request->all();
        $validator = Validator::make($input, [
            'lang' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        if($input['lang'] == 'en'){
            $data = PrivacyPolicy::select('id','title','description','status')->where('slug','cancellation_policy')->where('user_type_id',1)->first();
        }else{
            $data = PrivacyPolicy::select('id','title_ar as title','description_ar as description','status')->where('slug','cancellation_policy')->where('user_type_id',1)->first();
        }
        return response()->json([
            "result" => $data,
            "message" => 'Success',
            "status" => 1
        ]);
    }
    
    public function get_cancellation_reasons(Request $request){
        $input = $request->all();
        if($input['lang'] == 'en'){
            $data = CancellationReason::select('id','reason','type')->where('type',$input['type'])->get();
        }else{
            $data = CancellationReason::select('id','reason_ar as reason','type')->where('type',$input['type'])->get();
        }
        return response()->json([
            "result" => $data,
            "message" => 'Success',
            "status" => 1
        ]);
    }
    
    public function app_settings()
    {
        $data = AppSetting::first();
        $data->stripe_key = env('STRIPE_KEY');
        $data->stripe_secret = env('STRIPE_API_KEY');
        $data->razorpay_key = env('RAZORPAY_KEY');
        $data->paystack_secret_key = env('PAYSTACK_SECRET_KEY');
        $data->paystack_public_key = env('PAYSTACK_PUBLIC_KEY');
        $data->flutterwave_public_key = env('FLUTTERWAVE_PUBLIC_KEY');
        $data->paypal_client_id = env('PAYPAL_SANDBOX_CLIENT_ID');
        $data->android_latest_version = DB::table('app_versions')->where('platform',1)->orderBy('id', 'desc')->first();
        $data->ios_latest_version = DB::table('app_versions')->where('platform',2)->orderBy('id', 'desc')->first();
        $data->mode = env('MODE');
        
        return response()->json([
            "result" => $data,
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
