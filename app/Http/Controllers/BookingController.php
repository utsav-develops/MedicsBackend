<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Faq;
use App\Work;
use App\PromoCode;
use App\SpecialityCategory;
use App\Workplace;
use App\AppSetting;
use App\Country;
use App\Status;
use App\Models\StaffHiringRequest;
use App\Models\StaffHiringStatus;
use App\Currency;
use App\Models\MissedWorkRequest;
use App\Models\StaffWorkRequest;
use App\Models\WorkplacePromoHistory;
use App\Models\StaffTip;
use App\PaymentMethod;
use App\PatientTypes;
use App\StaffEarning;
use App\StaffWalletHistory;
use App\BookingStatus;
use App\PaymentHistory;
use App\Staff;
use App\WorkCancellation;
use App\StaffSpeciality;
use App\WorkSetting;
use App\WorkRequest;
use App\UserType;
use App\Models\ScratchCardSetting;
use App\Models\WorkplaceOffer;
use App\Models\LuckyOffer;
use App\InstantOffer;
use App\WorkType;
use Validator;
use Illuminate\Support\Facades\DB;
use Kreait\Firebase;
use Kreait\Firebase\Factory;
use Kreait\Firebase\ServiceAccount;
use Kreait\Firebase\Database;
use Kreait\Firebase\Database\Reference;
use DateTime;
use DateTimeZone;
use App\WorkplaceWalletHistory;
use Twilio\Jwt\AccessToken;
use Twilio\Jwt\Grants\VoiceGrant;
use Twilio\Jwt\Grants\VideoGrant;
use Twilio\Rest\Client;
use Twilio\TwiML\VoiceResponse;
use App\Models\Stop;
use Cartalyst\Stripe\Stripe;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class BookingController extends Controller
{
    public function find_staff($work_request_id){
        $factory = (new Factory)
        ->withServiceAccount(config_path().'/'.env('FIREBASE_FILE'));

        $firebase = $factory->withDatabaseUri(env('FIREBASE_DB'));

        $database = $firebase->createDatabase();
        
        $work_request = WorkRequest::where('id',$work_request_id)->first();
        $staffs = $database->getReference('staffs/'.$work_request->speciality_type)
                    ->getSnapshot()->getValue();
        $rejected_staffs = StaffWorkRequest::where('work_request_id',$work_request_id)->where('status',4)->pluck('staff_id')->toArray();
        $min_earning = 0;
        $min_staff_id = 0;
        $booking_searching_radius = WorkSetting::value('booking_searching_radius');
        $shared_work_settings = DB::table('shared_work_settings')->first();
        $shared_booking_mode = 0;
        $i=0;
        $tt_name = '';
        if($work_request->work_type != 5){
            foreach($staffs as $key => $value){
                if($value && array_key_exists('staff_id', $value)){
                    if (!in_array($value['staff_id'], $rejected_staffs)){
                        $distance = $this->distance($work_request->pickup_lat, $work_request->pickup_lng, $value['geo']['lat'], $value['geo']['lng'], 'K') ;
                        // $distance = $this->get_driving_distance($work_request->pickup_lat, $value['geo']['lat'], $work_request->pickup_lng, $value['geo']['lng']) ;
                        
                        $staff_wallet = Staff::where('id',$value['staff_id'])->value('wallet');
                        if($distance <= $booking_searching_radius && $value['online_status'] == 1 && $value['booking']['booking_status'] == 0){
                            $earning = $this->get_today_staff_earnings($value['staff_id']);
                            if($min_earning == 0 && $i == 0){
                                $min_earning = $earning;
                                $min_staff_id = $value['staff_id'];
                            }else if($earning < $min_earning){
                                $min_earning = $earning;
                                $min_staff_id = $value['staff_id'];
                            }
                            $i++;
                        }
                    }
                }
            }    
        }else{
            $tt_name = 'Shared';
            foreach($staffs as $key => $value){
                if($value && array_key_exists('staff_id', $value)){
                    if (!in_array($value['staff_id'], $rejected_staffs)){
                        $check = $this->check_shared_nearest_staff($value['staff_id'], $work_request->pickup_lat, $work_request->pickup_lng, $work_request->drop_lat, $work_request->drop_lng, $value, $booking_searching_radius, $shared_work_settings);
                        if($check != 0 && $min_staff_id == 0){
                            $min_staff_id = $value['staff_id'];
                            $shared_booking_mode = 1;
                        }else if($check == 2){
                            $min_staff_id = $value['staff_id'];
                            $shared_booking_mode = 2;
                        }
                    }
                }
            }
        }
        if($min_staff_id == 0){
            $this->add_missed_work_request($work_request->workplace_id,$work_request->pickup_lat,$work_request->pickup_lng,$work_request->zone);
            $newPost = $database
            ->getReference('workplaces/'.$work_request->workplace_id)
            ->update([
                'booking_id' => 0,
                'booking_status' => 0,
                'is_searching' => 0
            ]);
            return 0;
        }
        if($work_request->work_type == 2){
            $work_request->drop_address = "Sorry, workplace not mentioned";
        }
        
        WorkRequest::where('id',$work_request->id)->update([ 'staff_id' => $min_staff_id ]);
        if($work_request->work_type == 5 && $shared_booking_mode == 2){
            $newPost = $database
            ->getReference('shared/'.$min_staff_id)
            ->update([
                'booking_id' => $work_request->id,
                'pickup_address' => $work_request->pickup_address,
                'drop_address' => $work_request->drop_address,
                'total' => $work_request->total,
                'workplace_name' => Workplace::where('id',$work_request->workplace_id)->value('first_name')
            ]);
        }else{
            $newPost = $database
            ->getReference('staffs/'.$work_request->speciality_type.'/'.$min_staff_id.'/booking')
            ->update([
                'booking_id' => $work_request->id,
                'booking_status' => 1,
                'work_type' => $tt_name
            ]);
        }     
        return $work_request->id;
    }
    
    public function check_shared_nearest_staff($staff_id, $p_lat, $p_lng, $d_lat, $d_lng, $val, $booking_searching_radius, $shared_work_settings){
        $staff = DB::table('staffs')->where('id',$staff_id)->first();
     
        if($staff->wallet > 0 && $staff->shared_booking_status == 1 && $val['online_status'] == 1 && $val['booking']['booking_status'] == 0){
            
            $distance = $this->distance($p_lat, $p_lng, $val['geo']['lat'], $val['geo']['lng'], 'K');
            if($distance <= $booking_searching_radius){
                return 1;
            }else{
                return 0;
            }
            
        }else if($staff->wallet > 0 && $staff->shared_booking_status == 1 && $val['online_status'] == 1 && $val['booking']['booking_status'] == 2 && $val['booking']['work_type'] == "Shared"){
            $work_locations = DB::table('works')->where('staff_id',$staff_id)->where('status','<', 4)->select('pickup_lat','pickup_lng','drop_lat','drop_lng')->get();
            
            if($work_locations->count()){
                foreach($work_locations as $key => $value){
                    $pickup_distance = $this->distance($p_lat, $p_lng, $val['geo']['lat'], $val['geo']['lng'], 'K');
                    $drop_distance = $this->distance($d_lat, $d_lng, $value->drop_lat, $value->drop_lng, 'K');
                    if($pickup_distance <= $shared_work_settings->pickup_radius && $drop_distance <= $shared_work_settings->drop_radius){
                        return 2;
                    }else {
                        return 0;
                    }
                }
            }else{
                return 2;
            }
        }else{
            return 0;
        }
    }
    
    public function get_today_staff_earnings($staff_id){
         $data = StaffEarning::where('staff_id',$staff_id)->whereDate('created_at', DB::raw('CURDATE()'))->sum('amount');
         return $data;
    }

    
    
    public function booking_later(){
        $data = WorkRequest::select('id','pickup_date')->where('status',2)->where('booking_type',2)->orderBy('pickup_date')->get();
    
        $timeout_work_time = 15;
        $future_work_time = 30;

        foreach($data as $key => $value){
            $value->pickup_date = date("Y-m-d H:i:s", strtotime($value->pickup_date));
            $current_date = $this->get_date();
            
            $interval_time = $this->date_difference($value->pickup_date,$current_date);
            
            if($value->pickup_date > $current_date) {
                if($interval_time <= $future_work_time){
                    $this->find_staff($value->id);
                }
            }else{
                if($interval_time <= $timeout_work_time){
                    $this->find_staff($value->id);
                }else{
                    WorkRequest::where('id',$value->id)->update([ 'status' => 5 ]);
                }
            }
        }
    }

    public function booking_hiring_confirm(Request $request){
        $input = $request->all();
        $validator = Validator::make($input, [
            'id' => 'required',
        ]);

        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }

        $id = $input['id'];

        $staffhiredata = StaffHiringRequest::where('id',$id)->first()->toArray();
        $data = StaffHiringRequest::select('id','pickup_date')->where('status',[2,9])->orderBy('pickup_date')->get();
        $factory = (new Factory)
        ->withServiceAccount(config_path().'/'.env('FIREBASE_FILE'));

        $firebase = $factory->withDatabaseUri(env('FIREBASE_DB'));

        
        //Storing in work
        $workplace_id = $staffhiredata['workplace_id'];
        $phone_with_code = Workplace::where('id',$workplace_id)->value('phone_with_code');

        $data = $staffhiredata;
        $data['staff_id'] = $staffhiredata['staff_id'];
        $data['promo_code'] = 0;
        unset($data['promo']);
        unset($data['id']);
        $data['pickup_date'] = $staffhiredata['pickup_date'];
        $data['package_id'] = 0;
        $data['work_type'] = 2;
        $data['discount'] = 0;
        $data['work_id'] = 'SHR'.$staffhiredata['id'];
        $data['start_time'] = date('Y-m-d'). ' ' .$staffhiredata['pickup_time'];
        $data['end_time'] = date('Y-m-d'). ' ' .$staffhiredata['drop_time'];
        $data['total'] = $staffhiredata['rate_per_day'];
        $data['pickup_address'] = $staffhiredata['pickup_location'];
        $data['surge'] = 0;
        $data['rate_per_day'] = $staffhiredata['rate_per_day'];
        $data['package_id'] = $staffhiredata['package_id'];

        $admin_commission_percent = WorkSetting::value('admin_commission');
        $total = number_format((float)$data['total'], 2, '.', '');
        $admin_commission = ($admin_commission_percent / 100) * $total;
        $admin_commission = number_format((float)$admin_commission, 2, '.', '');
        $vendor_commission = $total - $admin_commission;
        $vendor_commission = number_format((float)$vendor_commission, 2, '.', '');

        $data['collection_amount'] = $vendor_commission;

        $url = 'https://maps.googleapis.com/maps/api/staticmap?center='.$staffhiredata['pickup_lat'].','.$staffhiredata['pickup_lng'].'&zoom=16&size=600x300&maptype=roadmap&markers=color:red%7Clabel:L%7C'.$staffhiredata['pickup_lat'].','.$staffhiredata['pickup_lng'].'&key='.env('MAP_KEY');
        $img = 'work_request_static_map/'.md5(time()).'.png';
        file_put_contents('uploads/'.$img, file_get_contents($url));

        $data['static_map'] = $img;
        // $data['work_sub_type'] = $work['work_sub_type'];
        $data['is_multiple_drops'] = 0;

        //calculating hours between times
        $timestamp1 = strtotime($staffhiredata['pickup_time']);
        $timestamp2 = strtotime($staffhiredata['drop_time']);
        $differenceInSeconds = abs($timestamp2 - $timestamp1);
        $differenceInHours = $differenceInSeconds / 3600;

        $data['distance'] = $differenceInHours;
        $data['status'] = 1;
        $data['speciality_type'] = DB::table('staff_specialities')->where('staff_id',$staffhiredata['staff_id'])->value('speciality_type');
        $data['speciality_id'] = DB::table('staff_specialities')->where('staff_id',$staffhiredata['staff_id'])->value('id');
        $data['otp'] = $otp = rand(1000,9999);
        //$message = "Hi ".env('APP_NAME')." , Your OTP code is:  ".$data['otp'];
            //$this->sendSms($phone_with_code,$message);
        $id = Work::create($data)->id;
        $work_details = Work::where('id',$id)->first();

        $database = $firebase->createDatabase();

        $newPost = $database
        ->getReference('works/'.$work_details->id)
        ->update(['status' => $work_details->status]);
        $newPost = $database
        ->getReference('workplaces/'.$staffhiredata['workplace_id'])
        ->update([
            'booking_id' => $id,
            'booking_status' => 2,
            'is_searching' => 0
        ]);

        //Triggers Staff work screen
        $newPost = $database
            ->getReference('staffs/'.$data['speciality_type'].'/'.$data['staff_id'].'/booking')
            ->update([
                'booking_id' => $id,
                'booking_status' => 2,
            ]);
        // Fetch the record
    $staffhiredata = StaffHiringRequest::where('id', $input['id'])->first();

    if (Carbon::parse($staffhiredata->pickup_date)->eq(Carbon::parse($staffhiredata->drop_date))) {
        StaffHiringRequest::where('id', $input['id'])->update([ 'status' => 6]);
    }

    if ($staffhiredata) {
        // Decode the JSON `multiple_dates` to an array
        $multiple_dates = json_decode($staffhiredata->multiple_dates, true);

        // Ensure `pickup_date` is a Carbon instance
        $pickup_date = Carbon::parse($staffhiredata->pickup_date);

        // Remove `pickup_date` from `multiple_dates`
        $multiple_dates = array_filter($multiple_dates, function($date) use ($pickup_date) {
            return Carbon::parse($date)->ne($pickup_date);
        });

        // Sort the dates
        usort($multiple_dates, function($a, $b) {
            $dateA = Carbon::parse($a);
            $dateB = Carbon::parse($b);
            return $dateA->gt($dateB) ? -1 : 1;
        });

        if (!empty($multiple_dates)) {
            $new_pickup_date = end($multiple_dates);  // Get the last (most recent) date
            $staffhiredata->pickup_date = Carbon::parse($new_pickup_date)->toDateString();
        }

        // Encode the sorted dates back to JSON
        $staffhiredata->multiple_dates = json_encode($multiple_dates);

        // Save the updated record
        $staffhiredata->save();


        return response()->json([
            "result" => $id,
            "message" => 'Success',
            "status" => 1
        ]);
    }
}
    
    public function get_date(){
        $date = new DateTime();
        return $date->format('Y-m-d H:i:s');
    }
    
    public function date_difference($date1,$date2){
        $date1=date_create($date1);
        $date2=date_create($date2);
        $diff=date_diff($date1,$date2);
        $days = $diff->format("%a");
        $hours = $diff->format("%h");
        $min = $diff->format("%i");
        
        $minutes = $days * 24 * 60;
        $minutes += $hours * 60;
        $minutes += $min;
        return $minutes;
    }
    
    /*public function get_rate(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($input, [
            'work_type' => 'required',
            'km' => 'required',
            'speciality_type' => 'required',
            'promo' => 'required',
            'country_id' => 'required',
            'surge' => 'required'
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        if($input['work_type'] == 1){
            $rates = $this->calculate_daily_rate($input['speciality_type'],$input['km'],$input['promo'],$input['country_id'],$input['surge']);
        }else if($input['work_type'] == 2){
            $rates = $this->calculate_rental_rate($input['speciality_type'],$input['package_id'],$input['promo'],$input['country_id'],0,0,$input['surge']);
        }else if($input['work_type'] == 3){
            $rates = $this->calculate_outstation_rate($input['speciality_type'],$input['km'],$input['promo'],$input['country_id'],$input['days'],$input['work_sub_type'],$input['surge']);
        }else if($input['work_type'] == 4){
            $rates = $this->calculate_delivery_rate($input['speciality_type'],$input['km'],$input['promo'],$input['country_id'],$input['days'],$input['work_sub_type'],$input['surge']);
        }else if($input['work_type'] == 5){
            $rates = $this->calculate_shared_rate($input['speciality_type'],$input['km'],$input['promo'],$input['country_id'],$input['surge']);
        }
        
        
        return response()->json([
            "result" => $rates,
            "message" => 'Success',
            "status" => 1
        ]);
        
    }*/
    
    /*public function calculate_daily_rate($speciality_type,$km,$promo,$country_id,$surge){
        
        $data = [];
        $speciality = DB::table('daily_rate_management')->where('country_id',$country_id)->where('speciality_type',$speciality_type)->first();
        
        if(is_object($speciality)){
            $data['base_rate'] = number_format((float)$speciality->base_rate, 2, '.', '');
            $data['km'] = $km;
            $data['price_per_km'] = number_format((float)$speciality->price_per_km, 2, '.', '');
            $additional_rate = number_format((float)$data['km'],2,'.','') * number_format((float)$data['price_per_km'],2,'.','');
            $data['additional_rate'] = number_format((float)$additional_rate, 2, '.', '');
            $rate =  $data['base_rate'] + $data['additional_rate'];
            $data['rate'] = number_format((float)$rate, 2, '.', '');
            
            //Tax
            $taxes = DB::table('tax_lists')->where('country_id',$country_id)->get();
            $total_tax = 0.00;
            if(count($taxes)){
                foreach($taxes as $key => $value){
                    $total_tax = $total_tax + ($value->percent / 100) * $data['rate'];
                }
            }
            $data['tax'] = number_format((float)$total_tax, 2, '.', '');
            $total_rate = $data['tax'] + $data['rate'];
            $data['total_rate'] = number_format((float)$total_rate, 2, '.', '');
        }
        
        if($promo == 0){
            $data['discount'] = 0.00;
        }else{
            //Calculate discount
            $dd = $this->apply_discount($promo,$data['total_rate']);
            $data['discount'] = $dd['discount'];
            $data['total_rate'] = $dd['total_rate'];
        }
        
        $data['surge'] = $surge;
        $data['total_rate'] = $data['total_rate'] * $surge;
        $data['total_rate'] = number_format((float)$data['total_rate'], 2, '.', '');
        
        return $data;
    }
    
    public function calculate_rental_rate($speciality_type,$package_id,$promo,$country_id,$extra_km,$extra_hour,$surge){
        
        $data = [];
        $package_price = DB::table('rental_rate_management')->where('country_id',$country_id)->where('package_id',$package_id)->first();
        
        if(is_object($package_price)){
            $data['price_per_km'] = number_format((float)$package_price->price_per_km, 2, '.', '');
            $data['price_per_hour'] = number_format((float)$package_price->price_per_hour, 2, '.', '');
            $data['base_rate'] = number_format((float)$package_price->package_price, 2, '.', '');
            
            $additional_km_rate = $extra_km * $data['price_per_km'];
            $data['additional_km_rate'] = number_format((float)$additional_km_rate, 2, '.', '');
            $additional_hour_rate = $extra_hour * $data['price_per_hour'];
            $data['additional_hour_rate'] = number_format((float)$additional_hour_rate, 2, '.', '');
            
            $data['price_per_hour'] = number_format((float)$package_price->price_per_hour, 2, '.', '');
            $rate = $data['additional_km_rate'] + $data['additional_hour_rate'] + $data['base_rate'];
            $data['rate'] = number_format((float)$rate, 2, '.', '');
            
            //Tax
            $taxes = DB::table('tax_lists')->where('country_id',$country_id)->get();
            $total_tax = 0.00;
            if(count($taxes)){
                foreach($taxes as $key => $value){
                    $total_tax = $total_tax + ($value->percent / 100) * $data['rate'];
                }
            }
            $data['tax'] = number_format((float)$total_tax, 2, '.', '');
            $total_rate = $data['tax'] + $data['rate'];
            $data['total_rate'] = number_format((float)$total_rate, 2, '.', '');
        }
        
        if($promo == 0){
            $data['discount'] = 0.00;
        }else{
            //Calculate discount
            $dd = $this->apply_discount($promo,$data['total_rate']);
            $data['discount'] = $dd['discount'];
            $data['total_rate'] = $dd['total_rate'];
        }
        
        $data['surge'] = $surge;
        $data['total_rate'] = $data['total_rate'] * $surge;
        $data['total_rate'] = number_format((float)$data['total_rate'], 2, '.', '');
        
        return $data;
    }
    
    public function calculate_outstation_rate($speciality_type,$km,$promo,$country_id,$days,$work_sub_type,$surge){
        
        $data = [];
        $speciality = DB::table('outstation_rate_management')->where('country_id',$country_id)->where('speciality_type',$speciality_type)->where('work_sub_type_id',$work_sub_type)->first();
        if(is_object($speciality)){
            $data['base_rate'] = number_format((float)$speciality->base_rate, 2, '.', '');
            $data['km'] = $km;
            $data['price_per_km'] = number_format((float)$speciality->price_per_km, 2, '.', '');
            $data['staff_allowance'] = number_format((float)$speciality->staff_allowance, 2, '.', '');
            $data['staff_allowance'] = $data['staff_allowance'] * $days;
            $additional_rate = number_format($data['km']) * $data['price_per_km'];
            $data['additional_rate'] = number_format((float)$additional_rate, 2, '.', '');
            $rate =  $data['base_rate'] + $data['additional_rate'] + $data['staff_allowance'];
            $data['rate'] = number_format((float)$rate, 2, '.', '');
            
            //Tax
            $taxes = DB::table('tax_lists')->where('country_id',$country_id)->get();
            $total_tax = 0.00;
            if(count($taxes)){
                foreach($taxes as $key => $value){
                    $total_tax = $total_tax + ($value->percent / 100) * $data['rate'];
                }
            }
            $data['tax'] = number_format((float)$total_tax, 2, '.', '');
            $total_rate = $data['tax'] + $data['rate'];
            $data['total_rate'] = number_format((float)$total_rate, 2, '.', '');
        }
        
        if($promo == 0){
            $data['discount'] = 0.00;
        }else{
            //Calculate discount
            $dd = $this->apply_discount($promo,$data['total_rate']);
            $data['discount'] = $dd['discount'];
            $data['total_rate'] = $dd['total_rate'];
        }
        
        $data['surge'] = $surge;
        $data['total_rate'] = $data['total_rate'] * $surge;
        $data['total_rate'] = number_format((float)$data['total_rate'], 2, '.', '');
        
        return $data;
    }
    
    public function calculate_delivery_rate($speciality_type,$km,$promo,$country_id,$days,$work_sub_type,$surge){
        
        $data = [];
        $speciality = DB::table('delivery_rate_management')->where('country_id',$country_id)->where('speciality_type',$speciality_type)->where('work_sub_type_id',$work_sub_type)->first();
        if(is_object($speciality)){
            $data['base_rate'] = number_format((float)$speciality->base_rate, 2, '.', '');
            $data['km'] = $km;
            $data['price_per_km'] = number_format((float)$speciality->price_per_km, 2, '.', '');
            $data['staff_allowance'] = number_format((float)$speciality->staff_allowance, 2, '.', '');
            $data['staff_allowance'] = $data['staff_allowance'] * $days;
            $additional_rate = number_format($data['km']) * $data['price_per_km'];
            $data['additional_rate'] = number_format((float)$additional_rate, 2, '.', '');
            $rate =  $data['base_rate'] + $data['additional_rate'] + $data['staff_allowance'];
            $data['rate'] = number_format((float)$rate, 2, '.', '');
            
            //Tax
            $taxes = DB::table('tax_lists')->where('country_id',$country_id)->get();
            $total_tax = 0.00;
            if(count($taxes)){
                foreach($taxes as $key => $value){
                    $total_tax = $total_tax + ($value->percent / 100) * $data['rate'];
                }
            }
            $data['tax'] = number_format((float)$total_tax, 2, '.', '');
            $total_rate = $data['tax'] + $data['rate'];
            $data['total_rate'] = number_format((float)$total_rate, 2, '.', '');
        }
        
        if($promo == 0){
            $data['discount'] = 0.00;
        }else{
            //Calculate discount
            $dd = $this->apply_discount($promo,$data['total_rate']);
            $data['discount'] = $dd['discount'];
            $data['total_rate'] = $dd['total_rate'];
        }
        
        $data['surge'] = $surge;
        $data['total_rate'] = $data['total_rate'] * $surge;
        $data['total_rate'] = number_format((float)$data['total_rate'], 2, '.', '');
        
        return $data;
    }
    
    public function calculate_shared_rate($speciality_type,$km,$promo,$country_id,$surge){
        
        $data = [];
        $speciality = DB::table('shared_rate_management')->where('country_id',$country_id)->where('speciality_type',$speciality_type)->first();
        
        if(is_object($speciality)){
            $data['base_rate'] = number_format((float)$speciality->base_rate, 2, '.', '');
            $data['km'] = $km;
            $data['price_per_km'] = number_format((float)$speciality->price_per_km, 2, '.', '');
            $additional_rate = number_format((float)$data['km'],2,'.','') * number_format((float)$data['price_per_km'],2,'.','');
            $data['additional_rate'] = number_format((float)$additional_rate, 2, '.', '');
            $rate =  $data['base_rate'] + $data['additional_rate'];
            $data['rate'] = number_format((float)$rate, 2, '.', '');
            
            //Tax
            $taxes = DB::table('tax_lists')->where('country_id',$country_id)->get();
            $total_tax = 0.00;
            if(count($taxes)){
                foreach($taxes as $key => $value){
                    $total_tax = $total_tax + ($value->percent / 100) * $data['rate'];
                }
            }
            $data['tax'] = number_format((float)$total_tax, 2, '.', '');
            $total_rate = $data['tax'] + $data['rate'];
            $data['total_rate'] = number_format((float)$total_rate, 2, '.', '');
        }
        
        if($promo == 0){
            $data['discount'] = 0.00;
        }else{
            //Calculate discount
            $dd = $this->apply_discount($promo,$data['total_rate']);
            $data['discount'] = $dd['discount'];
            $data['total_rate'] = $dd['total_rate'];
        }
        
        $data['surge'] = $surge;
        $data['total_rate'] = $data['total_rate'] * $surge;
        $data['total_rate'] = number_format((float)$data['total_rate'], 2, '.', '');
        
        return $data;
    }*/
    
    public function apply_discount($promo_id,$total_rate){
        $data = [];
        $promo = DB::table('promo_codes')->where('id',$promo_id)->first();
        if($promo->min_rate > $total_rate){
            $data['discount'] = 0.00;
            $data['total_rate'] = number_format((float)$total_rate, 2, '.', '');
            return $data;
        }
        
        if($promo->promo_type == 5){
            $total_rate = $total_rate - $promo->discount;
            if($total_rate > 0){
                $data['discount'] = number_format((float)$promo->discount, 2, '.', '');
                $data['total_rate'] = number_format((float)$total_rate, 2, '.', '');
            }else{
                $data['discount'] = number_format((float)$total_rate, 2, '.', '');
                $data['total_rate'] = 0.00;
            }
        }else{
            $discount = ($promo->discount / 100) * $total_rate;
            if($discount > $promo->max_discount_value){
                $discount = $promo->max_discount_value;
            }
            $total_rate = $total_rate - $discount;
            $data['discount'] = number_format((float)$discount, 2, '.', '');
            $data['total_rate'] = number_format((float)$total_rate, 2, '.', '');
        }
        
        return $data;
    }
    
    public function staff_bookings(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($input, [
            'staff_id' => 'required'
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }

        $Hiring_Bookings = StaffHiringRequest::whereIn('status', [1, 2, 9])->get();

        foreach ($Hiring_Bookings as $booking) {
            if (Carbon::parse($booking->pickup_date)->isBefore(Carbon::today())) 
            {
            $booking->status = 8;
            $booking->save();
            }
        }


        
         if($input['lang'] == 'en'){
            if($input['filter'] == 1){
                $data = DB::table('works')
                    ->leftJoin('workplaces','workplaces.id','works.workplace_id')
                    ->leftJoin('staffs','staffs.id','works.staff_id')
                    ->leftJoin('payment_methods','payment_methods.id','works.payment_method')
                    ->leftJoin('work_types','work_types.id','works.work_type')
                    ->leftJoin('staff_specialities','staff_specialities.id','works.speciality_id')
                    ->leftJoin('speciality_categories','speciality_categories.id','staff_specialities.speciality_type')
                    ->leftJoin('booking_statuses','booking_statuses.id','works.status')
                    ->select('works.*','workplaces.first_name as workplace_name','staffs.first_name as staff_name','workplaces.profile_picture','payment_methods.payment','staff_specialities.brand','staff_specialities.color','staff_specialities.speciality_name','staff_specialities.speciality_number','work_types.name as work_type','booking_statuses.status_name','speciality_categories.speciality_type', )
                    ->where('works.staff_id',$input['staff_id'])
                    ->whereIn('works.status',[1,2,3,4,8])->orderBy('id', 'DESC')
                    ->get(); 



            }else if($input['filter'] == 2){
                $data = DB::table('works')
                    ->leftJoin('workplaces','workplaces.id','works.workplace_id')
                    ->leftJoin('staffs','staffs.id','works.staff_id')
                    ->leftJoin('payment_methods','payment_methods.id','works.payment_method')
                    ->leftJoin('work_types','work_types.id','works.work_type')
                    ->leftJoin('staff_specialities','staff_specialities.id','works.speciality_id')
                    ->leftJoin('speciality_categories','speciality_categories.id','staff_specialities.speciality_type')
                    ->leftJoin('booking_statuses','booking_statuses.id','works.status')
                    ->select('works.*','workplaces.first_name as workplace_name','staffs.first_name as staff_name','workplaces.profile_picture','payment_methods.payment','staff_specialities.brand','staff_specialities.color','staff_specialities.speciality_name','staff_specialities.speciality_number','work_types.name as work_type','booking_statuses.status_name','speciality_categories.speciality_type')
                    ->where('works.staff_id',$input['staff_id'])
                    ->where('works.status',5)->orderBy('id', 'DESC')
                    ->get();
            }else if($input['filter'] == 3){
                $data = DB::table('works')
                    ->leftJoin('workplaces','workplaces.id','works.workplace_id')
                    ->leftJoin('staffs','staffs.id','works.staff_id')
                    ->leftJoin('payment_methods','payment_methods.id','works.payment_method')
                    ->leftJoin('work_types','work_types.id','works.work_type')
                    ->leftJoin('staff_specialities','staff_specialities.id','works.speciality_id')
                    ->leftJoin('speciality_categories','speciality_categories.id','staff_specialities.speciality_type')
                    ->leftJoin('booking_statuses','booking_statuses.id','works.status')
                    ->select('works.*','workplaces.first_name as workplace_name','staffs.first_name as staff_name','workplaces.profile_picture','payment_methods.payment','staff_specialities.brand','staff_specialities.color','staff_specialities.speciality_name','staff_specialities.speciality_number','work_types.name as work_type','booking_statuses.status_name','speciality_categories.speciality_type')
                    ->where('works.staff_id',$input['staff_id'])
                    ->whereIn('works.status',[6,7])->orderBy('id', 'DESC')
                    ->get();

            }else if($input['filter'] == 4){
                $data = DB::table('works')
                    ->leftJoin('workplaces','workplaces.id','works.workplace_id')
                    ->leftJoin('staffs','staffs.id','works.staff_id')
                    ->leftJoin('payment_methods','payment_methods.id','works.payment_method')
                    ->leftJoin('work_types','work_types.id','works.work_type')
                    ->leftJoin('staff_specialities','staff_specialities.id','works.speciality_id')
                    ->leftJoin('speciality_categories','speciality_categories.id','staff_specialities.speciality_type')
                    ->leftJoin('booking_statuses','booking_statuses.id','works.status')
                    ->select('works.*','workplaces.first_name as workplace_name','staffs.first_name as staff_name','workplaces.profile_picture','payment_methods.payment','staff_specialities.brand','staff_specialities.color','staff_specialities.speciality_name','staff_specialities.speciality_number','work_types.name as work_type','booking_statuses.status_name','speciality_categories.speciality_type')
                    ->where('works.staff_id',$input['staff_id'])
                    ->whereIn('works.status',[8])->orderBy('id', 'DESC')
                    ->get();

            }else if($input['filter'] == 5){
                $data = DB::table('staff_hiring_requests')
                    ->leftJoin('workplaces','workplaces.id','staff_hiring_requests.workplace_id')
                    ->leftJoin('staffs','staffs.id','staff_hiring_requests.staff_id')
                    ->leftJoin('payment_methods','payment_methods.id','staff_hiring_requests.payment_method')
                    // ->leftJoin('work_types','work_types.id','works.work_type')
                    // ->leftJoin('staff_specialities','staff_specialities.id','works.speciality_id')
                    // ->leftJoin('speciality_categories','speciality_categories.id','staff_specialities.speciality_type')
                    ->leftJoin('booking_statuses','booking_statuses.id','staff_hiring_requests.status')
                    ->select('staff_hiring_requests.*','workplaces.first_name as workplace_name','workplaces.first_name as staff_name','workplaces.profile_picture','payment_methods.payment','booking_statuses.status_name','staff_hiring_requests.id as hiring_id','staffs.overall_ratings as staff_rating', 'workplaces.overall_ratings as workplace_rating')
                    ->whereJsonContains('staff_hiring_requests.staffs', $input['staff_id'])
                    ->whereIn('staff_hiring_requests.status',[1,2,9])->orderBy('id', 'DESC')
                    ->get();
        }
        }else{
            if($input['filter'] == 1){
                $data = DB::table('works')
                    ->leftJoin('workplaces','workplaces.id','works.workplace_id')
                    ->leftJoin('staffs','staffs.id','works.staff_id')
                    ->leftJoin('payment_methods','payment_methods.id','works.payment_method')
                    ->leftJoin('work_types','work_types.id','works.work_type')
                    ->leftJoin('staff_specialities','staff_specialities.id','works.speciality_id')
                    ->leftJoin('speciality_categories','speciality_categories.id','staff_specialities.speciality_type')
                    ->leftJoin('booking_statuses','booking_statuses.id','works.status')
                    ->select('works.*','workplaces.first_name as workplace_name','staffs.first_name as staff_name','workplaces.profile_picture','payment_methods.payment','staff_specialities.brand','staff_specialities.color','staff_specialities.speciality_name','staff_specialities.speciality_number','work_types.name_ar as work_type','booking_statuses.status_name','speciality_categories.speciality_type_ar as speciality_type')
                    ->where('works.staff_id',$input['staff_id'])
                    ->whereIn('works.status',[1,2,3,4,8])->orderBy('id', 'DESC')
                    ->get();
            }else if($input['filter'] == 2){
                $data = DB::table('works')
                    ->leftJoin('workplaces','workplaces.id','works.workplace_id')
                    ->leftJoin('staffs','staffs.id','works.staff_id')
                    ->leftJoin('payment_methods','payment_methods.id','works.payment_method')
                    ->leftJoin('work_types','work_types.id','works.work_type')
                    ->leftJoin('staff_specialities','staff_specialities.id','works.speciality_id')
                    ->leftJoin('speciality_categories','speciality_categories.id','staff_specialities.speciality_type')
                    ->leftJoin('booking_statuses','booking_statuses.id','works.status')
                    ->select('works.*','workplaces.first_name as workplace_name','staffs.first_name as staff_name','workplaces.profile_picture','payment_methods.payment','staff_specialities.brand','staff_specialities.color','staff_specialities.speciality_name','staff_specialities.speciality_number','work_types.name_ar as work_type','booking_statuses.status_name','speciality_categories.speciality_type_ar as speciality_type')
                    ->where('works.staff_id',$input['staff_id'])
                    ->where('works.status',5)->orderBy('id', 'DESC')
                    ->get();
            }else if($input['filter'] == 3){
                $data = DB::table('works')
                    ->leftJoin('workplaces','workplaces.id','works.workplace_id')
                    ->leftJoin('staffs','staffs.id','works.staff_id')
                    ->leftJoin('payment_methods','payment_methods.id','works.payment_method')
                    ->leftJoin('work_types','work_types.id','works.work_type')
                    ->leftJoin('staff_specialities','staff_specialities.id','works.speciality_id')
                    ->leftJoin('speciality_categories','speciality_categories.id','staff_specialities.speciality_type')
                    ->leftJoin('booking_statuses','booking_statuses.id','works.status')
                    ->select('works.*','workplaces.first_name as workplace_name','staffs.first_name as staff_name','workplaces.profile_picture','payment_methods.payment','staff_specialities.brand','staff_specialities.color','staff_specialities.speciality_name','staff_specialities.speciality_number','work_types.name_ar as work_type','booking_statuses.status_name','speciality_categories.speciality_type_ar as speciality_type')
                    ->where('works.staff_id',$input['staff_id'])
                    ->whereIn('works.status',[6,7])->orderBy('id', 'DESC')
                    ->get();

                       }else if($input['filter'] == 4){
                $data = DB::table('works')
                    ->leftJoin('workplaces','workplaces.id','works.workplace_id')
                    ->leftJoin('staffs','staffs.id','works.staff_id')
                    ->leftJoin('payment_methods','payment_methods.id','works.payment_method')
                    ->leftJoin('work_types','work_types.id','works.work_type')
                    ->leftJoin('staff_specialities','staff_specialities.id','works.speciality_id')
                    ->leftJoin('speciality_categories','speciality_categories.id','staff_specialities.speciality_type')
                    ->leftJoin('booking_statuses','booking_statuses.id','works.status')
                    ->select('works.*','workplaces.first_name as workplace_name','staffs.first_name as staff_name','workplaces.profile_picture','payment_methods.payment','staff_specialities.brand','staff_specialities.color','staff_specialities.speciality_name','staff_specialities.speciality_number','work_types.name as work_type','booking_statuses.status_name','speciality_categories.speciality_type')
                    ->where('works.staff_id',$input['staff_id'])
                    ->whereIn('works.status',[8])->orderBy('id', 'DESC')
                    ->get();

            }
        }
                
        return response()->json([
            "result" => $data,
            "count" => count($data),
            "message" => 'Success',
            "status" => 1
        ]);
    }
    
    public function check_subscription_work($work_id,$work_type,$workplace_id){
        if($work_type == 5){
            $workplace = DB::table('workplaces')->where('id',$workplace_id)->first();
            if($workplace->current_sub_id && $workplace->subscription_works > 0){
                Work::where('id',$work_id)->update([ 'is_subscription_work' => 1 ]);
                //Workplace::where('id',$workplace_id)->update([ 'is_subscription_work' => $workplace->subscription_works - 1 ]);
            }else{
                return 0;
            }
        }else{
            return 0;
        }
    }
    
    public function update_promo_histories($promo_id,$workplace_id){
        if($promo_id){
            WorkplacePromoHistory::create([ 'workplace_id' => $workplace_id, "promo_id" =>$promo_id ]);
        }
    }
    
    function distance($lat1, $lon1, $lat2, $lon2, $unit) {

      $theta = $lon1 - $lon2;
      $dist = sin(deg2rad($lat1)) * sin(deg2rad($lat2)) +  cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * cos(deg2rad($theta));
      $dist = acos($dist);
      $dist = rad2deg($dist);
      $miles = $dist * 60 * 1.1515;
      $unit = strtoupper($unit);
      if ($unit == "K") {
          return ($miles * 1.609344);
      } else if ($unit == "N") {
          return ($miles * 0.8684);
      } else {
          return $miles;
      }
    }
    
    public function calculate_earnings($work_id, $hiringidconcat){
        $work = Work::where('id',$work_id)->first();
        $payment_method = PaymentMethod::where('id',$work->payment_method)->first();
        $admin_commission_percent = WorkSetting::value('admin_commission');
        $total = $work->total;
        $total = number_format((float)$total, 2, '.', '');
        $admin_commission = ($admin_commission_percent / 100) * $total;
        $admin_commission = number_format((float)$admin_commission, 2, '.', '');
        $vendor_commission = $total - $admin_commission;
        $vendor_commission = number_format((float)$vendor_commission, 2, '.', '');


        
        StaffEarning::create([ 'work_id' => $work_id, 'staff_id' => $work->staff_id, 'amount' => $vendor_commission ]);
        $old_wallet = Staff::where('id',$work->staff_id)->value('wallet');
        
        if ($payment_method->payment_type == 2) {
            $this->add_staff_wallet_history($work->staff_id,1,$work->id,$vendor_commission);
            $new_wallet = $old_wallet + $vendor_commission;
        }else if ($payment_method->payment_type == 1) {
           $this->add_staff_wallet_history($work->staff_id,2,$work->id,$admin_commission);
           $new_wallet = $old_wallet - $admin_commission;
        }else if ($payment_method->payment_type == 3) {
            $wallet_payment = PaymentHistory::where('work_id',$work->id)->where('mode','Wallet')->value('amount');
            $this->add_staff_wallet_history($work->staff_id,1,$work->id,$wallet_payment);
            $secondry_wallet = $old_wallet + $wallet_payment;
            $secondry_wallet = number_format((float)$secondry_wallet, 2, '.', '');
            Staff::where('id',$work->staff_id)->update([ 'wallet' => $secondry_wallet ]);
            $this->add_staff_wallet_history($work->staff_id,2,$work->id,$admin_commission);
            $new_wallet = $secondry_wallet - $admin_commission;
        }else if($payment_method->payment_type == 4) {
            $this->add_staff_wallet_history($work->staff_id,1,$work->id,$vendor_commission);
            $new_wallet = $old_wallet + $vendor_commission;
        }
        if($work->tip){
            $this->add_staff_wallet_history($work->staff_id,1,$work->id,$work->tip);
            $new_wallet = $new_wallet + $work->tip;
            StaffTip::create([ 'staff_id' => $work->staff_id, 'workplace_id' => $work->workplace_id, 'tip' => $work->tip ,'work_id' => $work->id, 'tip_mode' => $work->payment_method ]);
        }
        
        $new_wallet = number_format((float)$new_wallet, 2, '.', '');
        Staff::where('id',$work->staff_id)->update([ 'wallet' => $new_wallet ]);
    }

    public function add_staff_wallet_history($staff_id,$type,$work_id,$amount){
        if($type == 1){
            $message = 'credited to your account for the booking '.$work_id;
            $message_ar = 'ضة  اب لطل '.$work_id;
        }else if($type == 2){
            $message = 'debited from your account for the booking '.$work_id;
            $message_ar = 'إ ل سابك للط '.$work_id;
        }else{
            $message = 'credited your tip for the booking '.$work_id;
            $message_ar = 'ات ملا حلة '.$work_id;
            $type=1;
        }
        StaffWalletHistory::create([ 'staff_id' => $staff_id, 'type' => $type, 'message' => $message,'message_ar' => $message_ar, 'amount' => $amount ]);
    }
    
    public function direct_booking(Request $request){
        $input = $request->all();
        $validator = Validator::make($input, [
            'phone_number' => 'required',
            'workplace_name' => 'required',
            'pickup_address' => 'required',
            'pickup_lat' => 'required',
            'pickup_lng' => 'required',
            'drop_address' => 'required',
            'drop_lat' => 'required',
            'drop_lng' => 'required',
            'staff_id' => 'required',
            'km' => 'required'
        ]);
        
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        $staff = Staff::where('id',$input['staff_id'])->first();
        $speciality = StaffSpeciality::where('staff_id',$input['staff_id'])->first();
        $workplace = Workplace::where('phone_number',$input['phone_number'])->first();
        if(!is_object($workplace)){
            
            $country = Country::where('id',$staff->country_id)->first();
            $currency = Currency::where('country_id',$country->id)->first();
            
            $workplace['first_name'] = $input['workplace_name'];
            $workplace['country_id'] = $country->id;
            $workplace['country_code'] = $country->phone_code;
            $workplace['currency'] = $currency->currency;
            $workplace['currency_short_code'] = $currency->currency_short_code;
            $workplace['phone_number'] = $input['phone_number'];
            $workplace['phone_with_code'] = $country->phone_code.$input['phone_number'];
            $workplace['status'] = 1;
            Workplace::create($workplace);
            $workplace = Workplace::where('phone_number',$input['phone_number'])->first();
        }
        
        $data['km'] = $input['km'];
        $data['speciality_type'] = $speciality->speciality_type;
        $data['workplace_id'] = $workplace->id;
        $data['booking_type'] = 2;
        $data['promo'] = 0;
        $data['zone'] = $staff->zone;
        $data['country_id'] = $workplace->country_id;
        $data['payment_method'] = PaymentMethod::where('country_id',$workplace->country_id)->where('payment_type',1)->value('id');
        $data['pickup_address'] = $input['pickup_address'];
        $data['pickup_lat'] = $input['pickup_lat'];
        $data['pickup_lng'] = $input['pickup_lng'];
        $data['drop_address'] = $input['drop_address'];
        $data['drop_lat'] = $input['drop_lat'];
        $data['drop_lng'] = $input['drop_lng'];
        
        $url = 'https://maps.googleapis.com/maps/api/staticmap?center='.$input['pickup_lat'].','.$input['pickup_lng'].'&zoom=16&size=600x300&maptype=roadmap&markers=color:red%7Clabel:L%7C'.$input['pickup_lat'].','.$input['pickup_lng'].'&key='.env('MAP_KEY');
        $img = 'work_request_static_map/'.md5(time()).'.png';
        file_put_contents('uploads/'.$img, file_get_contents($url));
        
        $rates = $this->calculate_daily_rate($data['speciality_type'],$data['km'],$data['promo']);
        
        $booking_request = $data;
        $booking_request['distance'] = $data['km'];
        unset($booking_request['km']);
        $booking_request['total'] = $rates['total_rate'];
        $booking_request['sub_total'] = $rates['rate'];
        $booking_request['discount'] = $rates['discount'];
        $booking_request['tax'] = $rates['tax'];
        $booking_request['work_type'] = 1;
        $booking_request['booking_type'] = 1;
        $booking_request['package_id'] = 0;
        $booking_request['static_map'] = $img;
        $booking_request['pickup_date'] = date("Y-m-d H:i:s");
        $id = WorkRequest::create($booking_request)->id;
        //print_r($id);exit;
        
        $factory = (new Factory)
        ->withServiceAccount(config_path().'/'.env('FIREBASE_FILE'));

        $firebase = $factory->withDatabaseUri(env('FIREBASE_DB'));

        $database = $firebase->createDatabase();
        
        $newPost = $database
        ->getReference('workplaces/'.$data['workplace_id'])
        ->update([
            'booking_id' => 0,
            'booking_status' => 0,
            'is_searching' => 0
        ]);
        
        $newPost = $database
        ->getReference('staffs/'.$data['speciality_type'].'/'.$input['staff_id'].'/booking')
        ->update([
            'booking_id' => $id,
            'booking_status' => 1,
        ]);
        
        //$this->auto_work_accept($id,$input['staff_id']);
        return response()->json([
            "result" => $id,
            "message" => 'Success',
            "status" => 1
        ]);
        
    }
    
    public function auto_work_accept($work_id,$staff_id)
    {
        $input['work_id'] = $work_id;
        $input['staff_id'] = $staff_id;
        
        $work = WorkRequest::where('id',$input['work_id'])->first()->toArray();
        $workplace_id = WorkRequest::where('id',$input['work_id'])->value('workplace_id');
        $phone_with_code = Workplace::where('id',$workplace_id)->value('phone_with_code');
        
        $data = $work;
        $data['staff_id'] = $input['staff_id'];
        $data['promo_code'] = $data['promo'];
        unset($data['promo']);
        unset($data['id']);
        $data['pickup_date'] = $work['pickup_date'];
        $data['country_id'] = $work['country_id'];
        $data['package_id'] = $work['package_id'];
        $data['work_type'] = $work['work_type'];
        $data['status'] = 1;
        $data['speciality_type'] = $work['speciality_type'];
        $data['speciality_id'] = DB::table('staff_specialities')->where('staff_id',$input['staff_id'])->value('id');
        $data['otp'] = $otp = rand(1000,9999);
        $message = "Hi ".env('APP_NAME')." , Your OTP code is:  ".$data['otp'];
            $this->sendSms($phone_with_code,$message);
        $id = Work::create($data)->id;
        
        $work_id = str_pad($id,6,"0",STR_PAD_LEFT);
        Work::where('id',$id)->update([ 'work_id' => $work_id ]);
        
        
        $factory = (new Factory)
        ->withServiceAccount(config_path().'/'.env('FIREBASE_FILE'));

        $firebase = $factory->withDatabaseUri(env('FIREBASE_DB'));

        $database = $firebase->createDatabase();
        
        
        
        $work_details = Work::where('id',$id)->first();
        $workplace = Workplace::where('id',$work_details->workplace_id)->first();
        $staff = Staff::where('id',$work_details->staff_id)->first();
        $speciality = StaffSpeciality::where('id',$work_details->speciality_id)->first();
        $current_status = BookingStatus::where('id',1)->first();
        $new_status = BookingStatus::where('id',2)->first();
        $payment_method = PaymentMethod::where('id',$work_details->payment_method)->value('Payment');
        
        $data['staff_id'] = $input['staff_id'];
        $data['work_request_id'] = $input['work_id'];
        $data['status'] = 3;
        
        StaffWorkRequest::create($data);
        
        //Work Firebase 
        $data = [];
        $data['id'] = $id;
        $data['work_id'] = $work_id;
        $data['work_type'] = $work_details->work_type;
        $data['workplace_id'] = $work_details->workplace_id;
        $data['workplace_name'] = $workplace->first_name;
        $data['workplace_profile_picture'] = $workplace->profile_picture;
        $data['workplace_phone_number'] = $workplace->phone_number;
        $data['staff_id'] = $work_details->staff_id;
        $data['staff_name'] = $staff->first_name;
        $data['staff_profile_picture'] = $staff->profile_picture;
        $data['staff_phone_number'] = $staff->phone_number;
        $data['pickup_address'] = $work_details->pickup_address;
        $data['pickup_lat'] = $work_details->pickup_lat;
        $data['pickup_lng'] = $work_details->pickup_lng;
        $data['drop_address'] = $work_details->drop_address;
        $data['drop_lat'] = $work_details->drop_lat;
        $data['drop_lng'] = $work_details->drop_lng;
        $data['payment_method'] = $payment_method;
        $data['pickup_date'] = $work_details->pickup_date;
        $data['total'] = $work_details->total;
        $data['collection_amount'] = $work_details->total;
        $data['speciality_id'] = $work_details->speciality_id;
        $data['otp'] = $work_details->otp;
        $data['speciality_image'] = $speciality->speciality_image;
        $data['speciality_number'] = $speciality->speciality_number;
        $data['speciality_color'] = $speciality->color;
        $data['speciality_name'] = $speciality->speciality_name;
        $data['workplace_status_name'] = $current_status->workplace_status_name;
        $data['staff_status_name'] = $current_status->status_name;
        $data['status'] = 1;
        $data['new_staff_status_name'] = $new_status->status_name;
        $data['new_status'] = 2;
        $data['staff_lat'] = 0;
        $data['staff_lng'] = 0;
        $data['bearing'] = 0;
        
        $newPost = $database
        ->getReference('works/'.$work_details->id)
        ->update($data);
        
        $newPost = $database
        ->getReference('workplaces/'.$work['workplace_id'])
        ->update([
            'booking_id' => 0,
            'booking_status' => 0,
            'is_searching' => 0,
        ]);
        
        $newPost = $database
        ->getReference('staffs/'.$work['speciality_type'].'/'.$input['staff_id'].'/booking')
        ->update([
            'booking_id' => $id,
            'booking_status' => 2
        ]);
        
        WorkRequest::where('id',$input['work_id'])->update([ 'status' => 3 ]);
        
        if($workplace->fcm_token != "" && $workplace->fcm_token != "123456"){
        $this->send_fcm($current_status->status_name,$current_status->workplace_status_name,$workplace->fcm_token);
        }
        
        return response()->json([
            "result" => $id,
            "message" => 'Success',
            "status" => 1
        ]);
        
    }
    
    public function create_reward($work_id){
        $work = Work::where('id',$work_id)->first();
        $scratch_settings = ScratchCardSetting::first();
        if($scratch_settings->coupon_type == 2){
            $rand = rand(10,100);
            if ($rand % 2 == 0) {
                $data['workplace_id'] = $work->workplace_id;
                $data['title'] = "Better Luck Next Time !";
                $data['description'] = "Take Advantage of this Amazing offer before. Now it's too late. Better Luck next time";
                $data['view_status'] = 0;
                $data['image'] = "rewards/better_luck.png";
                $data['type'] = 0;
                $data['ref_id'] = 0;
                $data['status'] = 1;
                WorkplaceOffer::create($data);
                return true;
            }
        }
        $lucky_offer_limit = $scratch_settings->lucky_offer;
        $last_lucky_offer = WorkplaceOffer::where('type',2)->orderBy('id', 'DESC')->value('id');
        $last_offer = WorkplaceOffer::orderBy('id', 'DESC')->value('id');
        $lucky_find = $last_offer - $last_lucky_offer;
        
        if($lucky_find >= $lucky_offer_limit){
            $lucky_status = 1;
        }else{
            $lucky_status = 0;
        }
        
        if($lucky_status == 1){
            $lucky_count = LuckyOffer::count();
            $lucky_id = rand(1,$lucky_count);
            $lucky = LuckyOffer::where('id',$lucky_id)->first();
            $data['workplace_id'] = $work->workplace_id;
            $data['title'] = $lucky->offer_name;
            $data['description'] = $lucky->offer_description;
            $data['image'] = $lucky->image;
            $data['ref_id'] = $lucky_id;
            $data['view_status'] = 0;
            $data['type'] = 2;
            $data['status'] = 1;
            WorkplaceOffer::create($data);
        }else{
            $instant_count = InstantOffer::count();
            $instant_id = rand(1,$instant_count);
            $instant = InstantOffer::where('id',$instant_id)->first();
            $data['workplace_id'] = $work->workplace_id;
            $data['title'] = $instant->offer_name;
            $data['description'] = $instant->offer_description;
            $data['view_status'] = 0;
            $data['ref_id'] = $instant_id;
            $data['image'] = "rewards/reward_image.png";
            $data['type'] = 1;
            $data['status'] = 1;
            WorkplaceOffer::create($data);
        }
        return true;
    }
    
    public function spot_booking_otp(Request $request){

         $input = $request->all();
        $validator = Validator::make($input, [
            'phone_number' => 'required',
            'workplace_name' => 'required',
            'pickup_address' => 'required',
            'pickup_lat' => 'required',
            'pickup_lng' => 'required',
            'drop_address' => 'required',
            'drop_lat' => 'required',
            'drop_lng' => 'required',
            'staff_id' => 'required',
            'km' => 'required',
            'rate' => 'required'
        ]);

        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        
        $staff = Staff::where('id',$input['staff_id'])->first();
        $speciality = StaffSpeciality::where('staff_id',$input['staff_id'])->first();
        $country = Country::where('id',$staff->country_id)->first();
        $phone_with_code = $country->phone_code.$input['phone_number'];
        $currency = Currency::where('country_id',$country->id)->value('currency');
        //print_r($currency);exit;
        
        $data['km'] = $input['km'];
        $data['speciality_type'] = $speciality->speciality_type;
        $data['booking_type'] = 2;
        $data['promo'] = 0;
        $data['country_id'] = $staff->country_id;
        
        //$data['rate'] = [];
           $rates = $this->calculate_daily_rate($data['speciality_type'],$data['km'],$data['promo']); 
            $data['otp'] = rand(1000,9999);
            $message = "Hi ".env('APP_NAME')." , Your OTP code is:  ".$data['otp'].". Pickup location:  ".$input['pickup_address'].", Drop location:" .$input['drop_address'].". Total rate:" .$currency.$input['rate'];
            $this->sendSms($phone_with_code,$message);
            return response()->json([
                "result" => $data,
                "message" => 'Success',
                "status" => 1
            ]);
       

    }
    public function send_invoice(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($input, [
            'id' => 'required',
            'country_code' => 'required'
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
            $booking_details = Work::where('id',$input['id'])->first();
            $workplace = Workplace::where('id',$booking_details->workplace_id)->first();
            $email = $workplace->email;
            $app_setting = AppSetting::first();
            $data = array();
            $data['logo'] = $app_setting->logo;
            $data['booking_id'] = $booking_details->work_id;
            $data['workplace_name'] = Workplace::where('id',$booking_details->workplace_id)->value('first_name');
            $data['pickup_address'] = $booking_details->pickup_address;
            $data['drop_address'] = $booking_details->drop_address;
            $data['start_time'] = $booking_details->start_time;
            $data['end_time'] = $booking_details->end_time;
            
            
            $data['staff'] = (Staff::where('id',$booking_details->staff_id)->value('first_name') != '' ) ? Staff::where('id',$booking_details->staff_id)->value('first_name') : "---" ;
            $country = Country::where('phone_code',$input['country_code'])->value('id');
            $data['country_id'] = $country;
            $data['currency'] = Currency::where('country_id',$data['country_id'])->value('currency');
           
            $data['payment_method'] = PaymentMethod::where('id',$booking_details->payment_method)->value('payment');
            $data['sub_total'] = $booking_details->sub_total;
            $data['discount'] =  $booking_details->discount;
            $data['total'] =  $booking_details->total;
            $data['tax'] =  $booking_details->tax;
            $data['status'] =  Status::where('id',$booking_details->status)->value('name');
            
            $mail_header = array("data" => $data);
            $this->send_order_mail($mail_header,'Your Booking',$email);
            return response()->json([
            "message" => 'Success',
            "status" => 1
        ]);

    }
    
    public function get_access_token(Request $request){
       
        $input = $request->all();
        $validator = Validator::make($input, [
            'type' => 'required',
            'work_id' => 'required'
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        
       $data = $this->generate_twillio_key();
       // Required for all Twilio access tokens
        $twilioAccountSid = env('TWILIO_SID');
        $twilioApiKey = $data['key'];
        $twilioApiSecret = $data['secret'];
        
        // Required for Voice grant
        $outgoingApplicationSid = $this->create_app_sid($input['type'],$input['work_id']);
        
        // An identifier for your app - can be anything you'd like
        $identity = 'WeCare';
        
        // Create access token, which we will serialize and send to the client
        $token = new AccessToken(
            $twilioAccountSid,
            $twilioApiKey,
            $twilioApiSecret,
            3600,
            $identity
        );
        
        // Create Voice grant
        $voiceGrant = new VoiceGrant();
        $voiceGrant->setOutgoingApplicationSid($outgoingApplicationSid);
        
        // Optional: add to allow incoming calls
        $voiceGrant->setIncomingAllow(true);
        
        // Add grant to token
        $token->addGrant($voiceGrant);
        
        return response()->json([
            "result" => $token->toJWT(),
            "outgoing_id" => $outgoingApplicationSid,
            "message" => 'Success',
            "status" => 1
        ]);
   }


   public function generate_twillio_key(){
        $sid    = env('TWILIO_SID');
        $token  = env('TWILIO_TOKEN');
        $twilio = new Client($sid, $token);
        
        $new_key = $twilio->newKeys
                          ->create();
        
        $data['key'] = $new_key->sid;
        $data['secret'] = $new_key->secret;
        
        return $data;
        
   }
   
   public function create_app_sid($type,$work_id){
       $sid    = env('TWILIO_SID');
        $token  = env('TWILIO_TOKEN');
       $twilio = new Client($sid, $token);
        
        $application = $twilio->applications
                              ->create([
                                           "voiceMethod" => "GET",
                                           "voiceUrl" => env('APP_URL')."/api/make_call/".$type.'/'.$work_id,
                                           "friendlyName" => "Phone Me"
                                       ]
                              );
       return $application->sid;
       
   }
   
   public function make_call($type,$work_id){
       
       $response = new VoiceResponse();
       $phone_number = "";
       if($type == 1){
           $phone_number = DB::table('works')
                            ->join('staffs', 'staffs.id', '=', 'works.staff_id')
                            ->where('works.id',$work_id)->value('staffs.phone_with_code');
       }else{
           $phone_number = DB::table('works')
                            ->join('workplaces', 'workplaces.id', '=', 'works.workplace_id')
                            ->where('works.id',$work_id)->value('workplaces.phone_with_code');
       }
       $response->say('Welcome to tuk tuk taxi service, please wait we will connect the call', ['voice' => 'woman', 'language' => 'ar-Ar']);
        $dial = $response->dial('', ['callerId' => env('TWILIO_FROM')]);
        $dial->number($phone_number);
        $response->say('Thanks for calling us', ['voice' => 'woman', 'language' => 'ar-Ar']);
        echo $response;
   }
   
   public function verify_caller_id(){
       $sid    = env('TWILIO_SID');
       $token  = env('TWILIO_TOKEN');
       $twilio = new Client($sid, $token);
        
        $validation_request = $twilio->validationRequests
                                     ->create("+919789354285",
                                              ["friendlyName" => "Sarath"]
                                     );
        
        print($validation_request->friendlyName);
   }
   
   public function get_drop_addresses(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($input, [
            'work_id' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        
        $result = DB::table('stops')->where('work_id',$input['work_id'])->get();
        
        return response()->json([
            "result" => $result,
            "message" => 'Success',
            "status" => 1
        ]);
        
    }

    public function get_patient_types(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($input, [
            'lang' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        
        $result = PatientTypes::all();
        
        return response()->json([
            "result" => $result,
            "message" => 'Success',
            "status" => 1
        ]);
        
    }
    
    
    public function get_stops(Request $request){
        
        $input = $request->all();
        $validator = Validator::make($input, [
            'work_id' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        
        $data = DB::table('stops')->where('work_id',$input['work_id'])->get();
        
        return response()->json([
            "result" => $data,
            "message" => 'Success',
            "status" => 1
        ]);
    }

    public function hiring_cancel_by_workplace(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($input, [
            'hiring_id' => 'required'
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        
        
        $staffhiredata = StaffHiringRequest::where('id',$input['hiring_id'])->first();
        
        $factory = (new Factory)
        ->withServiceAccount(config_path().'/'.env('FIREBASE_FILE'));

        $firebase = $factory->withDatabaseUri(env('FIREBASE_DB'));

        $database = $firebase->createDatabase();

        $workplace_name = Workplace::where('id',$staffhiredata['workplace_id'])->pluck('first_name')->first();
        $speciality_type = StaffSpeciality::where('staff_id',$staffhiredata['staff_id'])->pluck('speciality_type')->first();

        if($staffhiredata['status'] == 2){

            $fcm_token = $database->getReference('staffs/'.$speciality_type.'/'.$staffhiredata['staff_id'].'/booking/fcm')->getSnapshot()->getValue();
    
            if ($fcm_token != "" && $fcm_token != "123456") {
                $this->send_fcm("Sorry", "The booking you accepted for ".$workplace_name." has been canceled by the patient", $fcm_token);
            }
            StaffHiringRequest::where('id',$input['hiring_id'])->update([ 'status' => 8 ]);
        }
        else{
            StaffHiringRequest::where('id',$input['hiring_id'])->update([ 'status' => 8 ]);
        }
        
        
        return response()->json([
            "message" => 'Success',
            "status" => 1
        ]);
        
    }

    public function hiring_cancel_by_staff(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($input, [
            'hiring_id' => 'required'
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        
        
        $staffhiredata = StaffHiringRequest::where('id',$input['hiring_id'])->first();
        
        $factory = (new Factory)
        ->withServiceAccount(config_path().'/'.env('FIREBASE_FILE'));

        $firebase = $factory->withDatabaseUri(env('FIREBASE_DB'));

        $database = $firebase->createDatabase();

        $staff_name = Staff::where('id',$staffhiredata['staff_id'])->get('first_name');

        if($staffhiredata['status'] == 2){

            $fcm_token = $database->getReference('workplaces/'.$staffhiredata['workplace_id'].'/fcm')->getSnapshot()->getValue();
    
            if ($fcm_token != "" && $fcm_token != "123456") {
                $this->send_fcm("Sorry", "The booking that was accepted by ".$staff_name." has been canceled due to unforeseen circumstances", $fcm_token);
            }
            StaffHiringRequest::where('id',$input['hiring_id'])->update([ 'status' => 10 ]);
        }
        else{
            StaffHiringRequest::where('id',$input['hiring_id'])->update([ 'status' => 10 ]);
        }
        
        
        return response()->json([
            "message" => 'Success',
            "status" => 1
        ]);
        
    }
    
    
    public function work_request_cancel_by_workplace(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($input, [
            'work_request_id' => 'required'
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        
        
        $work = WorkRequest::where('id',$input['work_request_id'])->first();
        
        $factory = (new Factory)
        ->withServiceAccount(config_path().'/'.env('FIREBASE_FILE'));

        $firebase = $factory->withDatabaseUri(env('FIREBASE_DB'));

        $database = $firebase->createDatabase();
        
        $newPost = $database
        ->getReference('workplaces/'.$work->workplace_id)
        ->update([
            'booking_id' => 0,
            'work_request_id' => 0,
            'booking_status' => 0,
            'is_searching' => 0,
        ]);
        
        $workId = $input['work_request_id'];
        $specialityType = $work->speciality_type;
        $staffsRef = $database->getReference('staffs/'.$specialityType)->getSnapshot()->getValue();
        $booking_idss = [];
        $staffs = [];

        foreach($staffsRef as $key => $value){
            if($value && array_key_exists('staff_id', $value)){
                $booking_id = $database->getReference('staffs/' . $specialityType . '/' . $value['staff_id'] . '/booking/booking_id')->getSnapshot()->getValue();
                $staffs[] = $value['staff_id'];
                $booking_idss[] = $booking_id;
                if($booking_id == $workId){
                    $newPost = $database->getReference('staffs/'. $specialityType . '/' . $value['staff_id'] . '/booking')
                    ->update([
                        'booking_id' => 0,
                        'booking_status' => 0,
                    ]);
                }

                
            }}
        
        WorkRequest::where('id',$input['work_request_id'])->update([ 'status' => 6 ]);
        
        return response()->json([
            "staffs" => $staffs,
            "bookids" => $booking_idss,
            "workid" => $workId,
            "message" => 'Success',
            "status" => 1
        ]);
        
    }
    
    public function get_ongoing_work_details(Request $request){
        $input = $request->all();
        $validator = Validator::make($input, [
            'work_id' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        $result = DB::table('works')
                    ->join('workplaces','workplaces.id','=','works.workplace_id')
                    ->join('staffs','staffs.id','=','works.staff_id')
                    ->join('booking_statuses','booking_statuses.id','=','works.status')
                    ->join('staff_specialities','staff_specialities.staff_id','=','works.staff_id')
                    ->where('works.id',$input['work_id'])
                    ->select('works.*','workplaces.first_name as workplace_name','workplaces.phone_with_code as workplace_phone_number','workplaces.profile_picture as workplace_profile_picture','booking_statuses.workplace_status_name','booking_statuses.workplace_status_name_ar','staffs.first_name as staff_name','staffs.phone_with_code as staff_phone_number','staffs.profile_picture as staff_profile_picture','booking_statuses.status_name as staff_status_name','booking_statuses.status_name_ar as staff_status_name_ar','staff_specialities.speciality_image','staff_specialities.color as speciality_color','staff_specialities.speciality_name','staff_specialities.speciality_number','works.total as collection_amount')->first();
                    
        if($result->status != 5){
            $new_status = BookingStatus::where('id',$result->status+1)->first();
        }else{
            $new_status = BookingStatus::where('id',$result->status)->first();
        }
        
        $result->new_staff_status_name = $new_status->status_name;
        $result->new_staff_status_name_ar = $new_status->status_name_ar;
        $result->new_status = $new_status->id;
        $result->payment_method = DB::table('payment_methods')->where('id',$result->payment_method)->value('payment');
        
        return response()->json([
            "result"=>$result,
            "message" => 'Success',
            "status" => 1
        ]);
    }
    
    public function get_ongoing_work_details_shared(Request $request){
        $input = $request->all();
        $validator = Validator::make($input, [
            'staff_id' => 'required',
            'lat' => 'required',
            'lng' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        $pending_work = DB::table('works')->where('staff_id',$input['staff_id'])->where('status',4)->value('id');
        if($pending_work){
            $result = $this->get_shared_work_data($pending_work);
            $data['cancellation_reasons'] = DB::table('cancellation_reasons')->where('type',2)->get();
            $data['work'] = $result;
            return response()->json([
                "result"=>$data,
                "message" => 'Success',
                "status" => 1
            ]);
        }
        $work_d = $this->get_shared_current_work($input['staff_id'],$input['lat'],$input['lng']);

        if($work_d['work_id'] == 0){
            return response()->json([
                "message" => 'Sorry no works available',
                "status" => 0
            ]);
        }else{
            $result = $this->get_shared_work_data($work_d['work_id']);
            $result->mode = $work_d['work_mode'];
            $data['cancellation_reasons'] = DB::table('cancellation_reasons')->where('type',2)->get();
            $data['work'] = $result;
            return response()->json([
                "result"=>$data,
                "message" => 'Success',
                "status" => 1
            ]);
        }
    }
    
    public function get_shared_work_data($id){
        $result = DB::table('works')
                    ->join('workplaces','workplaces.id','=','works.workplace_id')
                    ->join('staffs','staffs.id','=','works.staff_id')
                    ->join('booking_statuses','booking_statuses.id','=','works.status')
                    ->join('staff_specialities','staff_specialities.staff_id','=','works.staff_id')
                    ->where('works.id',$id)
                    ->select('works.*','workplaces.first_name as workplace_name','workplaces.phone_with_code as workplace_phone_number','workplaces.profile_picture as workplace_profile_picture','booking_statuses.workplace_status_name','booking_statuses.workplace_status_name_ar','staffs.first_name as staff_name','staffs.phone_with_code as staff_phone_number','staffs.profile_picture as staff_profile_picture','booking_statuses.status_name as staff_status_name','booking_statuses.status_name_ar as staff_status_name_ar','staff_specialities.speciality_image','staff_specialities.color as speciality_color','staff_specialities.speciality_name','staff_specialities.speciality_number','works.total as collection_amount')->first();
                    
        if($result->status != 5){
            $new_status = BookingStatus::where('id',$result->status+1)->first();
        }else{
            $new_status = BookingStatus::where('id',$result->status)->first();
        }
        
        $result->new_status = BookingStatus::where('id',$result->status+1)->first();
        $result->payment_method = DB::table('payment_methods')->where('id',$result->payment_method)->value('payment');
        $result->speciality_slug = DB::table('speciality_categories')->join('speciality_slugs','speciality_slugs.id','speciality_categories.speciality_slug')->where('speciality_categories.id',$result->speciality_type)->value('speciality_slugs.slug');
        $result->work_type_name = DB::table('work_types')->where('id',$result->work_type)->value('name');
        $result->workplace = DB::table('workplaces')->where('id',$result->workplace_id)->first();
        $result->speciality = DB::table('staff_specialities')->where('staff_id',$result->staff_id)->first();
        return $result;
    }
    
    public function add_missed_work_request($workplace_id,$latitude,$longitude,$zone){
        $data['workplace_id'] = $workplace_id;
        $data['zone'] = $zone;
        $data['latitude'] = $latitude;
        $data['longitude'] = $longitude;
        $data['weight'] = 0.25;
        MissedWorkRequest::create($data);
        return true;
    }
    public function get_hiring_staffs_list(Request $request){
        $input = $request->all();
        $validator = Validator::make($input, [
            'zone_id' => 'required',
            'lang' => 'required'
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        if($input['lang'] == 'en'){
            $staffs = DB::table('staffs')->join('zones','zones.id','=','staffs.zone')->where('staffs.zone',$input['zone_id'])->where('staffs.staff_hiring_status',1)->where('staffs.status',1)->select('staffs.*','zones.name as zone_name')->get();
        }else{
            $staffs = DB::table('staffs')->join('zones','zones.id','=','staffs.zone')->where('staffs.zone',$input['zone_id'])->where('staffs.staff_hiring_status',1)->where('staffs.status',1)->select('staffs.*','zones.name_ar as zone_name')->get();
        }
        return response()->json([
            "result"=> $staffs,
            "message" => 'Success',
            "status" => 1
        ]);
    }

    public function get_cancellation_reasons(Request $request){
        $input = $request->all();
        $validator = Validator::make($input, [
            'staff_id' => 'required'
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }

        $data = DB::table('cancellation_reasons')->where('type',2)->get();

        return response()->json([
            "result"=> $data,
            "message" => 'Success',
            "status" => 1
        ]);
    }
    
    
    public function staff_hiring_request(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($input, [
            'workplace_id' => 'required',
            'staff_id' => 'required',
            'pickup_location' => 'required',
            'pickup_date' => 'required',
            'pickup_time' => 'required',
            'pickup_lat' => 'required',
            'pickup_lng' => 'required',
            'drop_location' => 'required',
            'drop_lat' => 'required',
            'drop_lng' => 'required',
            'zone' => 'required',
            'country_id' => 'required',
            'payment_method' => 'required'
            
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        
        $input['pickup_date'] = date("Y-m-d H:i:s", strtotime($input['pickup_date']));
        $input['drop_date'] = date("Y-m-d H:i:s", strtotime($input['drop_date']));
        $input['status'] = 1;
        
        $id = StaffHiringRequest::create($input)->id;
        $booking = StaffHiringRequest::where('id',$id)->first();

        //CODE SETUP FOR FCM >>>>

        $factory = (new Factory)
        ->withServiceAccount(config_path().'/'.env('FIREBASE_FILE'));

        $firebase = $factory->withDatabaseUri(env('FIREBASE_DB'));

        $database = $firebase->createDatabase();

        $speciality_type = DB::table('staff_specialities')->where('staff_id',$input['staff_id'])->value('speciality_type');
        $fcm_token = $database->getReference('staffs/'.$speciality_type.'/'.$input['staff_id'].'/booking/fcm')->getSnapshot()->getValue();

        
        if($fcm_token != "" && $fcm_token != "123456"){
        $this->send_fcm("Re-hired!!","Please visit booking page to view details",$fcm_token);
        }

        // <<<< CODE SETUP FOR FCM
    
        return response()->json([
            "result" => $booking,
            "message" => 'Success',
            "status" => 1
        ]);
    }

    public function all_staff_hiring_request(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($input, [
            'workplace_id' => 'required',
            'pickup_location' => 'required',
            'speciality_type' => 'required',
            'pickup_date' => 'required',
            'pickup_time' => 'required',
            'pickup_lat' => 'required',
            'pickup_lng' => 'required',
            'drop_location' => 'required',
            'package_id' => 'required',
            'drop_lat' => 'required',
            'drop_lng' => 'required',
            'drop_time' => 'required',
            'zone' => 'required',
            'country_id' => 'required',
            'payment_method' => 'required',
            'multiple_dates' =>  'required'
        ]);

    // Check validation
    if ($validator->fails()) {
        return response()->json([
            "message" => $validator->errors()->first(),
            "status" => 0
        ], 400);
    }
        $rate_per_day = $input['total'] / $input['days'];
        
        $input['pickup_date'] = date("Y-m-d H:i:s", strtotime($input['pickup_date']));
        $input['drop_date'] = date("Y-m-d H:i:s", strtotime($input['drop_date']));
        $input['status'] = 1;

        $workplace_holding_amount = StaffHiringRequest::where('workplace_id', $input['workplace_id'])
        ->whereIn('status', [1, 2])
        ->sum('total');    

        $workplace_total_amount = Workplace::where('id',$input['workplace_id'])->value('wallet');
        $remaining_amount = $workplace_total_amount - $workplace_holding_amount;

        if ($input['total'] > $remaining_amount){
            return response()->json([
                "holding_amount" => $workplace_holding_amount,
                "message" => 'Sorry, Your previous bookings has amount holded for you, Please topup your wallet for further bookings.',
                "status" => 3
            ]);

        }
        else{

        //CODE SETUP FOR FCM >>>>
        $speciality_type = $input['speciality_type'];

        $factory = (new Factory)
        ->withServiceAccount(config_path().'/'.env('FIREBASE_FILE'));

        $firebase = $factory->withDatabaseUri(env('FIREBASE_DB'));

        $database = $firebase->createDatabase();

        // Retrieve all staff members for the given speciality_type

        $staffs_ref = $database->getReference('staffs/'.$speciality_type)->getSnapshot()->getValue();


        $staffs_ref_json = json_encode($staffs_ref);

        $booking_searching_radius = WorkSetting::value('booking_searching_radius');


        function isDateCollision($newDates, $workplaceId) {
            $newDates = json_decode($newDates, true);

            $existingRequests = DB::table('staff_hiring_requests')
                ->where('workplace_id', $workplaceId)
                ->whereIn('status', [1,2,3,4,5,9])
                ->pluck('multiple_dates')
                ->toArray();
            
            // Flatten the array of dates
            $existingDates = [];
            foreach ($existingRequests as $dates) {
                $existingDates = array_merge($existingDates, json_decode($dates, true));
            }
            
            // Check for collisions
            foreach ($newDates as $newDate) {
                if (in_array($newDate, $existingDates)) {
                    return true; // Collision detected
                }
            }
            return false; // No collision detected
        }

        function isDateCollision_staff($newDates, $staffId) {
            $newDates = json_decode($newDates, true);
            Log::info('New Dates:', $newDates);


            $existingRequests = DB::table('staff_hiring_requests')
                ->where('staff_id', $staffId)
                ->whereIn('status', [2,9])
                ->pluck('multiple_dates')
                ->toArray();
            

                Log::info('Existing Requests:', $existingRequests);

            // Flatten the array of dates
            $existingDates = [];
            foreach ($existingRequests as $dates) {
                $decodedDates = json_decode($dates, true);
                Log::info('Decoded Dates from Existing Requests:', $decodedDates);
                $existingDates = array_merge($existingDates, json_decode($dates, true));
            }
            Log::info('Flattened Existing Dates:', $existingDates);

            // Check for collisions
            foreach ($newDates as $newDate) {
                if (in_array($newDate, $existingDates)) {
                    Log::info('Collision detected for date:', ['date' => $newDate]);
                    return true; // Collect all collided dates
                }
            }
            Log::info('No collision detected');
            return false; // Return true if any collision detected
        }
        

        $staff_ids = [];
        $fcm_tokens = [];

       
            // Iterate through staffs and store their details
            if (isDateCollision($input['multiple_dates'], $input['workplace_id'])) {
                return response()->json([
                "message" => 'Sorry, The date you have selected are already booked by you. Please cancle it or finish it before booking for the same date.',
                "status" => 2
            ]);
            } 
            else {
            if($input['rehire_status'] == 1){
                $fcm_token = $database->getReference('staffs/' . $speciality_type . '/' . $input['staff_id'] . '/booking/fcm')->getSnapshot()->getValue();
                $this->send_fcm("Booking Request !!!", "Please check your bookings page for more details.", $fcm_token);
                $staff_ids[] = (string)$input['staff_id'];
            }
            else{
                foreach($staffs_ref as $key => $value){
                    if($value && array_key_exists('staff_id', $value)){
                        $distance = $this->distance($input['pickup_lat'], $input['pickup_lng'], $value['geo']['lat'], $value['geo']['lng'], 'K') ;
                        if($distance <= $booking_searching_radius){
                            if (!(isDateCollision_staff($input['multiple_dates'], $value['staff_id']))){

                            $staff_ids[] = (string)$value['staff_id'];
                            $fcm_token = $database->getReference('staffs/' . $speciality_type . '/' . $value['staff_id'] . '/booking/fcm')->getSnapshot()->getValue();
        
                            if ($fcm_token && $fcm_token !== "123456") {
                                $fcm_tokens[] = $fcm_token;
                                $this->send_fcm("Booking Request !!!", "Please check your bookings page for more details.", $fcm_token);
                            }    
                        }
                        }
                        
                    }}
            }


        $admin_commission_percent = WorkSetting::value('admin_commission');
        $total = number_format((float)$input['total'], 2, '.', '');
        $admin_commission = ($admin_commission_percent / 100) * $total;
        $admin_commission = number_format((float)$admin_commission, 2, '.', '');
        $vendor_commission = $total - $admin_commission;
        $vendor_commission = number_format((float)$vendor_commission, 2, '.', '');

        $collection_amount = $vendor_commission;
        
        $staff_hiring_request_id = DB::table('staff_hiring_requests')->insertGetId([
            'staffs' => json_encode($staff_ids),
            'workplace_id' => $input['workplace_id'],
            'pickup_location' => $input['pickup_location'],
            'package_id' => $input['package_id'],
            'pickup_date' => $input['pickup_date'],
            'pickup_time' => $input['pickup_time'],
            'pickup_lat' => $input['pickup_lat'],
            'pickup_lng' => $input['pickup_lng'],
            'drop_location' => $input['drop_location'],
            'drop_lat' => $input['drop_lat'],
            'drop_lng' => $input['drop_lng'],
            'drop_date' => $input['drop_date'],
            'drop_time' => $input['drop_time'],
            'zone' => $input['zone'],
            'payment_method' => $input['payment_method'],
            'status' => $input['status'],
            'multiple_dates' => $input['multiple_dates'],
            'total' => $input['total'],
            'rate_per_day' => $rate_per_day,
            'collection_amount_total' => $collection_amount,
        ]);

        if($input['rehire_status'] == 1){
            StaffHiringRequest::where('id', $staff_hiring_request_id)->update([ 'staff_id'=> $input['staff_id']]);
        }


        $booking = StaffHiringRequest::where('id', $staff_hiring_request_id)->first();
  
    
        return response()->json([
            "result" => $booking,
            "message" => 'Success',
            "status" => 1
        ]);
    }
    }
    }
    
    public function get_workplace_hire_bookings(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($input, [
            'workplace_id' => 'required',
        ]);

        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        
        $data = DB::table('staff_hiring_requests')
                    ->leftJoin('workplaces','workplaces.id','staff_hiring_requests.workplace_id')
                    ->leftJoin('staffs','staffs.id','staff_hiring_requests.staff_id')
                    ->leftJoin('payment_methods','payment_methods.id','staff_hiring_requests.payment_method')
                    ->leftJoin('staff_hiring_statuses','staff_hiring_statuses.id','staff_hiring_requests.status')
                    ->select('staff_hiring_requests.*','workplaces.first_name as workplace_name','staffs.first_name as staff_name','staffs.profile_picture','payment_methods.payment','staff_hiring_statuses.status_name')
                    ->where('staff_hiring_requests.workplace_id',$input['workplace_id'])->orderBy('id', 'DESC')
                    ->get();
        
        return response()->json([
            "result" => $data,
            "count" => count($data),
            "message" => 'Success',
            "status" => 1
        ]);
    }
    
    public function get_staff_hire_bookings(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($input, [
            'staff_id' => 'required'
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        
        $data = DB::table('staff_hiring_requests')
                ->leftJoin('workplaces','workplaces.id','staff_hiring_requests.workplace_id')
                ->leftJoin('staffs','staffs.id','staff_hiring_requests.staff_id')
                ->leftJoin('payment_methods','payment_methods.id','staff_hiring_requests.payment_method')
                ->leftJoin('staff_hiring_statuses','staff_hiring_statuses.id','staff_hiring_requests.status')
                ->select('staff_hiring_requests.*','workplaces.first_name as workplace_name','staffs.first_name as staff_name','workplaces.profile_picture','payment_methods.payment','staff_hiring_statuses.status_name')
                ->where('staff_hiring_requests.staff_id',$input['staff_id'])->orderBy('id', 'DESC')
                ->get();
                
        return response()->json([
            "result" => $data,
            "count" => count($data),
            "message" => 'Success',
            "status" => 1
        ]);
    }
    
    public function hiring_status_change(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($input, [
            'booking_id' => 'required',
            'status' => 'required'
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        
        $factory = (new Factory)
        ->withServiceAccount(config_path().'/'.env('FIREBASE_FILE'));

        $firebase = $factory->withDatabaseUri(env('FIREBASE_DB'));

        $database = $firebase->createDatabase();
        $booking = StaffHiringRequest::where('id',$input['booking_id'])->first();

        
        StaffHiringRequest::where('id',$input['booking_id'])->update([ 'status' => $input['status']]);
        
        if($input['status'] == 5){
            StaffHiringRequest::where('id',$input['booking_id'])->update([ 'drop_date' => date('Y-m-d'), 'drop_time' => date('H:i:s') ]);
            $this->rate_calculation($booking->id);
        }   
    
        $newPost = $database
        ->getReference('hire_bookings/'.$input['booking_id'])
        ->update([
            'status' => $input['status']
        ]);

        

        $current_status = DB::table('staff_hiring_statuses')->where('id',$input['status'])->first();

        // $fcm_token = $database->getReference('workplaces/'.$booking->workplace_id.'/fcm')->getSnapshot()->getValue();

        // if($fcm_token != "" && $fcm_token != "123456"){
        //     $this->send_fcm('Booking Notification',$current_status->workplace_status_name,$fcm_token);
        // }
        
        return response()->json([
            "message" => 'Success',
            "status" => 1
        ]);
    }
    
    public function rate_calculation($booking_id){
        $booking = DB::table('staff_hiring_requests')->where('id',$booking_id)->first();
        $data = DB::table('staff_hiring_rate_management')->first();
        
        $from_time = strtotime($booking->pickup_date.' '.$booking->pickup_time);
        $to_time = strtotime($booking->drop_date.' '.$booking->drop_time);
        $minutes = round(abs($to_time - $from_time) / 60);
        $hour = ceil($minutes/60);
        
        if($hour <= $data->base_hours){
            $sub_total = $data->base_rate;
        }else{
            $extra_hour = $hour - $data->base_hours;
            $sub_total = $data->base_rate + ($extra_hour * $data->extra_hour_charge);
        }
        
        //Tax
        $taxes = DB::table('tax_lists')->get();
        $total_tax = 0.00;
        if(count($taxes)){
            foreach($taxes as $key => $value){
                $total_tax = $total_tax + ($value->percent / 100) * $sub_total;
            }
        }
        $tax = number_format((float)$total_tax, 2, '.', '');
        $total_rate = $tax + $sub_total;
        $total_rate = number_format((float)$total_rate, 2, '.', '');
        
        StaffHiringRequest::where('id',$booking->id)->update([ 'sub_total' => $sub_total, 'tax' => $tax, 'total' => $total_rate ]);
        
        return response()->json([
            "message" => 'Success',
            "status" => 1
        ]);
    }
    
    public function hiring_accept_reject(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($input, [
            'booking_id' => 'required',
            'status' => 'required'
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }

        $workplace_id = StaffHiringRequest::where('id', $input['booking_id'])->value('workplace_id');
        $staff_name = Staff::where('id',$input['staff_id'])->value('first_name');


        
        if($input['status'] == 2){
            $factory = (new Factory)
            ->withServiceAccount(config_path().'/'.env('FIREBASE_FILE'));
    
            $firebase = $factory->withDatabaseUri(env('FIREBASE_DB'));
    
            $database = $firebase->createDatabase();
        
            $newPost = $database
            ->getReference('hire_bookings/'.$input['booking_id'])
            ->update([
                'status' => $input['status']
            ]);

            $fcm_token_work = null;
            $fcm_token_work = $database->getReference('workplaces/'.$workplace_id.'/fcm')->getSnapshot()->getValue();

            if(!empty($fcm_token_work)){
                $this->send_fcm('Booking Notification',$staff_name." has accepted your booking. See Booking Page for more details",$fcm_token_work);
            }
            
        }


        $staffs_arr = StaffHiringRequest::where('id', $input['booking_id'])->value('staffs');
        

        if (!empty($staffs_arr)){
            if (in_array($input['staff_id'], $staffs_arr)){
                if(count($staffs_arr) !== 1){
                    if($input['status'] == 2){
                        $staffs_arr = [(string)$input['staff_id']];
                        StaffHiringRequest::where('id',$input['booking_id'])->update([ 
                            'status' => $input['status'] ,
                            'staff_id' => $input['staff_id']
                        ]);
                    }
                    else if ($input['status'] == 7){
                        $index_element = array_search($input['staff_id'], $staffs_arr);
                        array_splice($staffs_arr, $index_element, 1);
                    }

                    // $staffs_arr = json_encode($staffs_arr, true);
                    StaffHiringRequest::where('id',$input['booking_id'])->update([ 'staffs' => $staffs_arr ]);
                    
                }
                else{
                    if($input['status'] == 2){
                        $staffs_arr = [(string)$input['staff_id']];
                        StaffHiringRequest::where('id',$input['booking_id'])->update([
                            'staffs' => $staffs_arr,
                            'staff_id' => $input['staff_id']
                        ]);
                    }
                    else if ($input['status'] == 7){
                        $index_element = array_search($input['staff_id'], $staffs_arr);
                        array_splice($staffs_arr, $index_element, 1);
                    }

                    // $staffs_arr = json_encode($staffs_arr, true);
                    StaffHiringRequest::where('id', $input['booking_id'])->update([
                        'staffs' => $staffs_arr,
                        'status' => $input['status']
                    ]);
                    
                }

            }
        }



    
        return response()->json([
            "array" => $staffs_arr,
            "message" => 'Success',
            "status" => 1
        ]);
    }
    
    public function hiring_booking_details(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($input, [
            'booking_id' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        
        $data = StaffHiringRequest::where('id',$input['booking_id'])->first();
      	$data['workplace_number'] = Workplace::where('id',$data->workplace_id)->value('phone_with_code');
      	$data['staff_number'] = Staff::where('id',$data->staff_id)->value('phone_with_code');
      	$data['current_status_name'] = StaffHiringStatus::where('id',$data->status)->value('status_name');
        
        if($data->status < 6){
            $new = DB::table('staff_hiring_statuses')->where('id',$data->status+1)->first();
            $data->new_status_label = $new->status_name;
            $data->new_status = $new->id;
        }else{
            $new = DB::table('staff_hiring_statuses')->where('id',$data->status)->first();
            $data->new_status_label = $new->status_name;
            $data->new_status = $new->id;
        }
        
        return response()->json([
            "result" => $data,
            "message" => 'Success',
            "status" => 1
        ]);
    }
    
    //v4
    public function get_estimation_rate(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($input, [
            'work_type' => 'required',
            'promo' => 'required',
            'hours' => 'required',
            'pickup_lat' => 'required',
            'pickup_lng' => 'required',
            'drop_lat' => 'required',
            'drop_lng' => 'required',
            'workplace_id' => 'required',
            'lang' => 'required'
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        
        if($input['work_type'] == 4){
            $speciality_mode = 19;
        }else{
            $speciality_mode = 18;
        }
    
        if($input['work_type'] != 2){
            $distance = $this->get_driving_distance($input['pickup_lat'],$input['drop_lat'],$input['pickup_lng'],$input['drop_lng']);
            $input['distance'] = $distance['distance'];
        }
        if($input['lang'] == 'en'){
            $specialities = SpecialityCategory::select('id','speciality_type','active_icon','inactive_icon','description','status')->where('speciality_mode',$speciality_mode)->get();
        }else{
            $specialities = SpecialityCategory::select('id','speciality_type_ar as speciality_type','base_rate','price_per_km','active_icon','inactive_icon','description_ar as description','status')->where('speciality_mode',$speciality_mode)->get();
        }
    
        $wallet_balance = Workplace::where('id',$input['workplace_id'])->value('wallet');
        
        foreach($specialities as $key => $value){
            $param = $input;
            $param['speciality_type'] = $value->id;
            $specialities[$key]->rates = $this->get_rate($param);
        }
        $data['specialities'] = $specialities;
        $data['wallet'] = $wallet_balance;
        return response()->json([
            "result" => $data,
            "message" => 'Success',
            "status" => 1
        ]);
    }
    
    public function get_rate($input){
        if($input['work_type'] == 1){
            $rates = $this->calculate_daily_rate($input['speciality_type'],$input['hours'],$input['promo']);
        }else if($input['work_type'] == 2){
            $rates = $this->calculate_rental_rate($input['speciality_type'],$input['package_id'], $input['hours'],$input['promo'],0,0);
        }else if($input['work_type'] == 3){
            $rates = $this->calculate_outstation_rate($input['speciality_type'],$input['distance'],$input['promo'],$input['days'],$input['work_sub_type']);
        }else if($input['work_type'] == 4){
            $rates = $this->calculate_delivery_rate($input['speciality_type'],$input['distance'],$input['promo'],$input['days'],$input['work_sub_type']);
        }else if($input['work_type'] == 5){
            $rates = $this->calculate_shared_rate($input['speciality_type'],$input['distance'],$input['promo']);
        }
        return $rates;
    }
    
    public function get_driving_distance($lat1, $lat2, $long1, $long2)
    {
        $url = "https://maps.googleapis.com/maps/api/distancematrix/json?origins=".$lat1.",".$long1."&destinations=".$lat2.",".$long2."&mode=driving&language=pl-PL&key=".env('MAP_KEY');
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_PROXYPORT, 3128);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
        $response = curl_exec($ch);
        curl_close($ch);
        $response_a = json_decode($response, true);
        $dist = $response_a['rows'][0]['elements'][0]['distance']['text'];
        $time = $response_a['rows'][0]['elements'][0]['duration']['text'];
        
        $data['distance_with_mes'] = str_replace(",",".",$dist);
        $data['distance'] = substr($data['distance_with_mes'], 0, strlen($dist) - 3);
        $data['time'] = $time;
        
        return $data;
    }
    
    public function calculate_daily_rate($speciality_type,$km,$promo){
        
        $data = [];
        $speciality = DB::table('daily_rate_management')->where('speciality_type',$speciality_type)->first();
        
        if(is_object($speciality)){
            $data['base_rate'] = number_format((float)$speciality->base_rate, 2, '.', '');
            $data['km'] = $km;
            $data['price_per_km'] = number_format((float)$speciality->price_per_km, 2, '.', '');
            $additional_rate = number_format((float)$data['km'],2,'.','') * number_format((float)$data['price_per_km'],2,'.','');
            $data['additional_rate'] = number_format((float)$additional_rate, 2, '.', '');
            $rate =  $data['base_rate'] + $data['additional_rate'];
            $data['rate'] = number_format((float)$rate, 2, '.', '');
            
            //Tax
            $taxes = DB::table('tax_lists')->where('status',1)->get();
            $total_tax = 0.00;
            if(count($taxes)){
                foreach($taxes as $key => $value){
                    $total_tax = $total_tax + ($value->percent / 100) * $data['rate'];
                }
            }
            $data['tax'] = number_format((float)$total_tax, 2, '.', '');
            $total_rate = $data['tax'] + $data['rate'];
            $data['total_rate'] = number_format((float)$total_rate, 2, '.', '');
        }
        
        if($promo == 0){
            $data['discount'] = 0.00;
        }else{
            //Calculate discount
            $dd = $this->apply_discount($promo,$data['total_rate']);
            $data['discount'] = $dd['discount'];
            $data['total_rate'] = $dd['total_rate'];
        }
        
        return $data;
    }
    
    


  public function calculate_rental_rate($speciality_type,$package_id,$hours,$promo,$extra_km,$extra_hour){
        
        $data = [];
        $package_price = DB::table('rental_rate_management')
                       ->where('speciality_type', $speciality_type)
                       ->where('package_id', $package_id)
                       ->where('status', 1) // assuming you want to fetch only active rates
                       ->first();
        
        if(is_object($package_price)){
            if(is_object($package_price)){
                $data['price_per_hour'] = number_format((float)$package_price->price_per_hour, 2, '.', '');
                $data['base_rate'] = number_format((float)$package_price->package_price, 2, '.', '');
                $data['hours'] = $hours;
                $additional_hour_rate = number_format((float)$data['hours'],2,'.','') * number_format((float)$data['price_per_hour'],2,'.','');
                $data['additional_hour_rate'] = number_format((float)$additional_hour_rate, 2, '.', '');
                
                $rate = $data['additional_hour_rate'] + $data['base_rate'];
                $data['rate'] = number_format((float)$rate, 2, '.', '');
                $data['km'] = 0;
            
            //Tax
            $taxes = DB::table('tax_lists')->where('status',1)->get();
            $total_tax = 0.00;
            if(count($taxes)){
                foreach($taxes as $key => $value){
                    $total_tax = $total_tax + ($value->percent / 100) * $data['rate'];
                }
            }
            $data['tax'] = number_format((float)$total_tax, 2, '.', '');
            $total_rate = $data['tax'] + $data['rate'];
            $data['total_rate'] = number_format((float)$total_rate, 2, '.', '');
        }
        
        if($promo == 0){
            $data['discount'] = 0.00;
        }else{
            //Calculate discount
            $dd = $this->apply_discount($promo,$data['total_rate']);
            $data['discount'] = $dd['discount'];
            $data['total_rate'] = $dd['total_rate'];
        }
        
           // Update total rate after discount
           $data['total_rate'] = number_format((float)($data['rate'] - $data['discount']), 2, '.', '');
        } else {
            // handle the case where the package price details are not found
            // this could involve setting default values or returning an error
        }
        
        return $data;
    }


    
    public function calculate_outstation_rate($speciality_type,$km,$promo,$days,$work_sub_type){
        
        $data = [];
        $speciality = DB::table('outstation_rate_management')->where('speciality_type',$speciality_type)->where('work_sub_type_id',$work_sub_type)->first();
        if(is_object($speciality)){
            $data['base_rate'] = number_format((float)$speciality->base_rate, 2, '.', '');
            $data['km'] = $km;
            $data['price_per_km'] = number_format((float)$speciality->price_per_km, 2, '.', '');
            $data['staff_allowance'] = number_format((float)$speciality->staff_allowance, 2, '.', '');
            $data['staff_allowance'] = $data['staff_allowance'] * $days;
            $additional_rate = number_format($data['km']) * $data['price_per_km'];
            $data['additional_rate'] = number_format((float)$additional_rate, 2, '.', '');
            $rate =  $data['base_rate'] + $data['additional_rate'] + $data['staff_allowance'];
            $data['rate'] = number_format((float)$rate, 2, '.', '');
            
            //Tax
            $taxes = DB::table('tax_lists')->where('status',1)->get();
            $total_tax = 0.00;
            if(count($taxes)){
                foreach($taxes as $key => $value){
                    $total_tax = $total_tax + ($value->percent / 100) * $data['rate'];
                }
            }
            $data['tax'] = number_format((float)$total_tax, 2, '.', '');
            $total_rate = $data['tax'] + $data['rate'];
            $data['total_rate'] = number_format((float)$total_rate, 2, '.', '');
        }
        
        if($promo == 0){
            $data['discount'] = 0.00;
        }else{
            //Calculate discount
            $dd = $this->apply_discount($promo,$data['total_rate']);
            $data['discount'] = $dd['discount'];
            $data['total_rate'] = $dd['total_rate'];
        }
        
        return $data;
    }
    
    public function calculate_delivery_rate($speciality_type,$km,$promo,$days,$work_sub_type){
        
        $data = [];
        $speciality = DB::table('delivery_rate_management')->where('speciality_type',$speciality_type)->where('work_sub_type_id',$work_sub_type)->first();
        if(is_object($speciality)){
            $data['base_rate'] = number_format((float)$speciality->base_rate, 2, '.', '');
            $data['km'] = $km;
            $data['price_per_km'] = number_format((float)$speciality->price_per_km, 2, '.', '');
            $data['staff_allowance'] = number_format((float)$speciality->staff_allowance, 2, '.', '');
            $data['staff_allowance'] = $data['staff_allowance'] * $days;
            $additional_rate = number_format($data['km']) * $data['price_per_km'];
            $data['additional_rate'] = number_format((float)$additional_rate, 2, '.', '');
            $rate =  $data['base_rate'] + $data['additional_rate'] + $data['staff_allowance'];
            $data['rate'] = number_format((float)$rate, 2, '.', '');
            
            //Tax
            $taxes = DB::table('tax_lists')->where('status',1)->get();
            $total_tax = 0.00;
            if(count($taxes)){
                foreach($taxes as $key => $value){
                    $total_tax = $total_tax + ($value->percent / 100) * $data['rate'];
                }
            }
            $data['tax'] = number_format((float)$total_tax, 2, '.', '');
            $total_rate = $data['tax'] + $data['rate'];
            $data['total_rate'] = number_format((float)$total_rate, 2, '.', '');
        }
        
        if($promo == 0){
            $data['discount'] = 0.00;
        }else{
            //Calculate discount
            $dd = $this->apply_discount($promo,$data['total_rate']);
            $data['discount'] = $dd['discount'];
            $data['total_rate'] = $dd['total_rate'];
        }
        
        return $data;
    }
    
    public function calculate_shared_rate($speciality_type,$km,$promo){
        
        $data = [];
        $speciality = DB::table('shared_rate_management')->where('speciality_type',$speciality_type)->first();
        
        if(is_object($speciality)){
            $data['base_rate'] = number_format((float)$speciality->base_rate, 2, '.', '');
            $data['km'] = $km;
            $data['price_per_km'] = number_format((float)$speciality->price_per_km, 2, '.', '');
            $additional_rate = number_format((float)$data['km'],2,'.','') * number_format((float)$data['price_per_km'],2,'.','');
            $data['additional_rate'] = number_format((float)$additional_rate, 2, '.', '');
            $rate =  $data['base_rate'] + $data['additional_rate'];
            $data['rate'] = number_format((float)$rate, 2, '.', '');
            
            //Tax
            $taxes = DB::table('tax_lists')->where('status',1)->get();
            $total_tax = 0.00;
            if(count($taxes)){
                foreach($taxes as $key => $value){
                    $total_tax = $total_tax + ($value->percent / 100) * $data['rate'];
                }
            }
            $data['tax'] = number_format((float)$total_tax, 2, '.', '');
            $total_rate = $data['tax'] + $data['rate'];
            $data['total_rate'] = number_format((float)$total_rate, 2, '.', '');
        }
        
        if($promo == 0){
            $data['discount'] = 0.00;
        }else{
            //Calculate discount
            $dd = $this->apply_discount($promo,$data['total_rate']);
            $data['discount'] = $dd['discount'];
            $data['total_rate'] = $dd['total_rate'];
        }
        
        return $data;
    }
    
    public function check_surge(Request $request){
        $input = $request->all();
        $validator = Validator::make($input, [
            'workplace_id' => 'required',
            'latitude' => 'required',
            'longitude' => 'required',
            'zone' => 'required'
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        $surge_settings = DB::table('surge_settings')->first();
        $date = new DateTime;
        $date->modify('-'.$surge_settings->searching_time.' seconds');
        $formatted_date = $date->format('Y-m-d H:i:s');
        $data = DB::table('missed_work_requests')->where('created_at','>=',$formatted_date)->where('zone',$input['zone'])->select('latitude','longitude','weight')->get();
        $count = 0;
        foreach($data as $key => $value){
            $distance = $this->distance($input['latitude'], $input['longitude'], $value->latitude, $value->longitude, 'K') ;
            if($distance <= 1){
                $count = $count + 1;
            }
        }
        if($count >= $surge_settings->minimum_works){
            $result = DB::table('surge_rate_settings')->where('requests','>=',$count)->where('requests','<=', $count)->value('surge');
        }else{
            $result = 1;
        }
        return response()->json([
            "result" => $result,
            "message" => 'Success',
            "status" => 1
        ]);
    }
    
    public function workplace_bookings(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($input, [
            'workplace_id' => 'required',
            'lang' => 'required',
            'filter' => 'required'
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        $Hiring_Bookings = StaffHiringRequest::whereIn('status', [1, 2, 7])->get();

        foreach ($Hiring_Bookings as $booking) {
            if (Carbon::parse($booking->pickup_date)->isBefore(Carbon::today())) 
            {
            $booking->status = 8;
            $booking->save();
            }
        }

        if($input['lang'] == 'en'){
            if($input['filter'] == 1){
                $data = DB::table('works')
                    ->leftJoin('workplaces','workplaces.id','works.workplace_id')
                    ->leftJoin('staffs','staffs.id','works.staff_id')
                    ->leftJoin('payment_methods','payment_methods.id','works.payment_method')
                    ->leftJoin('work_types','work_types.id','works.work_type')
                    ->leftJoin('staff_specialities','staff_specialities.id','works.speciality_id')
                    ->leftJoin('speciality_categories','speciality_categories.id','staff_specialities.speciality_type')
                    ->leftJoin('booking_statuses','booking_statuses.id','works.status')
                    ->select('works.*','workplaces.first_name as workplace_name','staffs.first_name as staff_name','staffs.profile_picture','payment_methods.payment','staff_specialities.brand','staff_specialities.color','staff_specialities.speciality_name','staff_specialities.speciality_number','work_types.name as work_type','booking_statuses.status_name','speciality_categories.speciality_type')
                    ->where('works.workplace_id',$input['workplace_id'])
                    ->whereIn('works.status',[1,2,3,4,])->orderBy('id', 'DESC')
                    ->get();
            }else if($input['filter'] == 2){
                $data = DB::table('works')
                    ->leftJoin('workplaces','workplaces.id','works.workplace_id')
                    ->leftJoin('staffs','staffs.id','works.staff_id')
                    ->leftJoin('payment_methods','payment_methods.id','works.payment_method')
                    ->leftJoin('work_types','work_types.id','works.work_type')
                    ->leftJoin('staff_specialities','staff_specialities.id','works.speciality_id')
                    ->leftJoin('speciality_categories','speciality_categories.id','staff_specialities.speciality_type')
                    ->leftJoin('booking_statuses','booking_statuses.id','works.status')
                    ->select('works.*','workplaces.first_name as workplace_name','staffs.first_name as staff_name','staffs.profile_picture','payment_methods.payment','staff_specialities.brand','staff_specialities.color','staff_specialities.speciality_name','staff_specialities.speciality_number','work_types.name as work_type','booking_statuses.status_name','speciality_categories.speciality_type')
                    ->where('works.workplace_id',$input['workplace_id'])
                    ->where('works.status',5)->orderBy('id', 'DESC')
                    ->get();
            }else if($input['filter'] == 3){
                $data = DB::table('works')
                    ->leftJoin('workplaces','workplaces.id','works.workplace_id')
                    ->leftJoin('staffs','staffs.id','works.staff_id')
                    ->leftJoin('payment_methods','payment_methods.id','works.payment_method')
                    ->leftJoin('work_types','work_types.id','works.work_type')
                    ->leftJoin('staff_specialities','staff_specialities.id','works.speciality_id')
                    ->leftJoin('speciality_categories','speciality_categories.id','staff_specialities.speciality_type')
                    ->leftJoin('booking_statuses','booking_statuses.id','works.status')
                    ->select('works.*','workplaces.first_name as workplace_name','staffs.first_name as staff_name','staffs.profile_picture','payment_methods.payment','staff_specialities.brand','staff_specialities.color','staff_specialities.speciality_name','staff_specialities.speciality_number','work_types.name as work_type','booking_statuses.status_name','speciality_categories.speciality_type')
                    ->where('works.workplace_id',$input['workplace_id'])
                    ->whereIn('works.status',[6,7])->orderBy('id', 'DESC')
                    ->get();

                    // New code for filter == 5 to fetch data from 'staff_hiring_request for upcoming work schedules'

            }else if($input['filter'] == 5){
                $data = DB::table('staff_hiring_requests')
                    ->leftJoin('workplaces','workplaces.id','staff_hiring_requests.workplace_id')
                    ->leftJoin('staffs','staffs.id','staff_hiring_requests.staff_id')
                    ->leftJoin('payment_methods','payment_methods.id','staff_hiring_requests.payment_method')
                    // ->leftJoin('work_types','work_types.id','works.work_type')
                    // ->leftJoin('staff_specialities','staff_specialities.id','works.speciality_id')
                    // ->leftJoin('speciality_categories','speciality_categories.id','staff_specialities.speciality_type')
                    ->leftJoin('booking_statuses','booking_statuses.id','staff_hiring_requests.status')
                    ->select('staff_hiring_requests.*','workplaces.first_name as workplace_name','staffs.first_name as staff_name','staffs.profile_picture','payment_methods.payment','booking_statuses.status_name',)
                    ->where('staff_hiring_requests.workplace_id',$input['workplace_id'])
                    ->whereIn('staff_hiring_requests.status',[1,2,7,9])->orderBy('id', 'DESC')
                    ->get();


            } elseif($input['filter'] == 4){
            // New code for filter == 4 to fetch data from 'work_requests'
            $data = DB::table('work_requests')
                ->leftJoin('workplaces', 'workplaces.id', '=', 'work_requests.workplace_id')
                ->leftJoin('speciality_categories', 'speciality_categories.id', '=', 'work_requests.speciality_type')
                ->leftJoin('payment_methods', 'payment_methods.id', '=', 'work_requests.payment_method')
                ->select(
                    'work_requests.id as work_request_id',
                    'work_requests.workplace_id',
                    'work_requests.staff_id',
                    'work_requests.package_id',
                    'work_requests.speciality_type',
                    'work_requests.payment_method',
                    'work_requests.total',
                    'work_requests.sub_total',
                    'work_requests.updated_at',
                    'workplaces.first_name as workplace_name',
                    'speciality_categories.speciality_type as speciality_type',
                    'payment_methods.id as id',
                    DB::raw("'Not Assigned' as staff_assignment")
                )
                ->where('work_requests.workplace_id', $input['workplace_id'])
                // If you need to filter by status or other conditions, add them here.
                ->orderBy('work_requests.id', 'DESC')
                ->get();

            }
            
        }else{
            if($input['filter'] == 1){
                $data = DB::table('works')
                    ->leftJoin('workplaces','workplaces.id','works.workplace_id')
                    ->leftJoin('staffs','staffs.id','works.staff_id')
                    ->leftJoin('payment_methods','payment_methods.id','works.payment_method')
                    ->leftJoin('work_types','work_types.id','works.work_type')
                    ->leftJoin('staff_specialities','staff_specialities.id','works.speciality_id')
                    ->leftJoin('speciality_categories','speciality_categories.id','staff_specialities.speciality_type')
                    ->leftJoin('booking_statuses','booking_statuses.id','works.status')
                    ->select('works.*','workplaces.first_name as workplace_name','staffs.first_name as staff_name','staffs.profile_picture','payment_methods.payment_ar as payment','staff_specialities.brand','staff_specialities.color','staff_specialities.speciality_name','staff_specialities.speciality_number','work_types.name_ar as work_type','booking_statuses.status_name','speciality_categories.speciality_type_ar as speciality_type')
                    ->where('works.workplace_id',$input['workplace_id'])
                    ->whereIn('works.status',[1,2,3,4])->orderBy('id', 'DESC')
                    ->get();
            }else if($input['filter'] == 2){
                $data = DB::table('works')
                    ->leftJoin('workplaces','workplaces.id','works.workplace_id')
                    ->leftJoin('staffs','staffs.id','works.staff_id')
                    ->leftJoin('payment_methods','payment_methods.id','works.payment_method')
                    ->leftJoin('work_types','work_types.id','works.work_type')
                    ->leftJoin('staff_specialities','staff_specialities.id','works.speciality_id')
                    ->leftJoin('speciality_categories','speciality_categories.id','staff_specialities.speciality_type')
                    ->leftJoin('booking_statuses','booking_statuses.id','works.status')
                    ->select('works.*','workplaces.first_name as workplace_name','staffs.first_name as staff_name','staffs.profile_picture','payment_methods.payment_ar as payment','staff_specialities.brand','staff_specialities.color','staff_specialities.speciality_name','staff_specialities.speciality_number','work_types.name_ar as work_type','booking_statuses.status_name','speciality_categories.speciality_type_ar as speciality_type')
                    ->where('works.workplace_id',$input['workplace_id'])
                    ->where('works.status',5)->orderBy('id', 'DESC')
                    ->get();
            }else if($input['filter'] == 3){
                $data = DB::table('works')
                    ->leftJoin('workplaces','workplaces.id','works.workplace_id')
                    ->leftJoin('staffs','staffs.id','works.staff_id')
                    ->leftJoin('payment_methods','payment_methods.id','works.payment_method')
                    ->leftJoin('work_types','work_types.id','works.work_type')
                    ->leftJoin('staff_specialities','staff_specialities.id','works.speciality_id')
                    ->leftJoin('speciality_categories','speciality_categories.id','staff_specialities.speciality_type')
                    ->leftJoin('booking_statuses','booking_statuses.id','works.status')
                    ->select('works.*','workplaces.first_name as workplace_name','staffs.first_name as staff_name','staffs.profile_picture','payment_methods.payment_ar as payment','staff_specialities.brand','staff_specialities.color','staff_specialities.speciality_name','staff_specialities.speciality_number','work_types.name_ar as work_type','booking_statuses.status_name','speciality_categories.speciality_type_ar as speciality_type')
                    ->where('works.workplace_id',$input['workplace_id'])
                    ->whereIn('works.status',[6,7])->orderBy('id', 'DESC')
                    ->get();
            // New code for filter == 5 to fetch data from 'staff_hiring_request for upcoming work schedules'

            }else if($input['filter'] == 5){
                $data = DB::table('staff_hiring_requests')
                    ->leftJoin('workplaces','workplaces.id','staff_hiring_requests.workplace_id')
                    ->leftJoin('staffs','staffs.id','staff_hiring_requests.staff_id')
                    ->leftJoin('payment_methods','payment_methods.id','staff_hiring_requests.payment_method')
                    // ->leftJoin('work_types','work_types.id','works.work_type')
                    // ->leftJoin('staff_specialities','staff_specialities.id','works.speciality_id')
                    // ->leftJoin('speciality_categories','speciality_categories.id','staff_specialities.speciality_type')
                    ->leftJoin('booking_statuses','booking_statuses.id','staff_hiring_requests.status')
                    ->select('staff_hiring_requests.*','workplaces.first_name as workplace_name','staffs.first_name as staff_name','staffs.profile_picture','payment_methods.payment','booking_statuses.status_name')
                    ->where('staff_hiring_requests.workplace_id',$input['workplace_id'])
                    ->whereIn('staff_hiring_requests.status',[1])->orderBy('id', 'DESC')
                    ->get();

            } elseif($input['filter'] == 4){
            // New code for filter == 4 to fetch data from 'work_requests'
            $data = DB::table('work_requests')
                ->leftJoin('workplaces', 'workplaces.id', '=', 'work_requests.workplace_id')
                ->leftJoin('speciality_categories', 'speciality_categories.id', '=', 'work_requests.speciality_type')
                ->leftJoin('payment_methods', 'payment_methods.id', '=', 'work_requests.payment_method')
                ->select(
                    'work_requests.id as work_request_id',
                    'work_requests.workplace_id',
                    'work_requests.staff_id',
                    'work_requests.package_id',
                    'work_requests.speciality_type',
                    'work_requests.payment_method',
                    'work_requests.total',
                    'work_requests.sub_total',
                    'work_requests.updated_at',
                    'workplaces.first_name as workplace_name',
                    'speciality_categories.speciality_type as speciality_type',
                    'payment_methods.id as id',
                    DB::raw("'Not Assigned' as staff_assignment")
                )
                ->where('work_requests.workplace_id', $input['workplace_id'])
                // If you need to filter by status or other conditions, add them here.
                ->orderBy('work_requests.id', 'DESC')
                ->get();





            }
            
        }
        return response()->json([
            "result" => $data,
            "message" => 'Success',
            "status" => 1
        ]);
    }
    
    public function get_tips(Request $request){
        $input = $request->all();
        $validator = Validator::make($input, [
            'work_id' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        $result['data'] = DB::table('tips')->pluck('tip');
        $result['tip'] = DB::table('works')->where('id',$input['work_id'])->value('tip');
        return response()->json([
            "result"=>$result,
            "message" => 'Success',
            "status" => 1
        ]);
    }
    
    public function add_tip(Request $request){
        $input = $request->all();
        $validator = Validator::make($input, [
            'work_id' => 'required',
            'tip' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        $data = DB::table('works')->where('id',$input['work_id'])->update([ "tip" => $input['tip']]);
        return response()->json([
            "message" => 'Success',
            "status" => 1
        ]);
    }
    
    public function get_heatmap_coordinates(Request $request){
        $input = $request->all();
        $validator = Validator::make($input, [
            'zone' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        $surge_settings = DB::table('surge_settings')->first();
        
        $date = new DateTime;
        $date->modify('-'.$surge_settings->searching_time.' seconds');
        $formatted_date = $date->format('Y-m-d H:i:s');
        $data = MissedWorkRequest::where('created_at','>=',$formatted_date)->where('zone',$input['zone'])->select('latitude','longitude','weight')->get();
        if(count($data) >= $surge_settings->minimum_works){
            $result = $data;            
        }else{
            $result = [];
        }
        return response()->json([
            "result" => $result,
            "message" => 'Success',
            "status" => 1
        ]);
    }
    

public function booking_confirm(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($input, [
            'km' => 'required',
            'speciality_type' => 'required',
            'workplace_id' => 'required',
            'pickup_address' => 'required',
            'pickup_date' => 'required',
            'pickup_lat' => 'required',
            'pickup_lng' => 'required',
            'work_type' => 'required',
            'zone' => 'required',
            'surge' => 'required'
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        $stops = json_decode($input['stops']);
        $input['pickup_date'] = date("Y-m-d H:i:s", strtotime($input['pickup_date']));
        $current_date = $this->get_date();
        $interval_time = $this->date_difference($input['pickup_date'],$current_date);
        if($interval_time <= 30){
            $input['booking_type'] = 1;
            $input['status'] = 1;
        }else{
            $input['booking_type'] = 2;
            $input['status'] = 2;
        }
        if($stops){
            $input['is_multiple_drops'] = 1;
        }else{
            $input['is_multiple_drops'] = 0;
        }
        $factory = (new Factory)
        ->withServiceAccount(config_path().'/'.env('FIREBASE_FILE'));

        $firebase = $factory->withDatabaseUri(env('FIREBASE_DB'));

        $database = $firebase->createDatabase();
        $staffs = $database->getReference('staffs/'.$input['speciality_type'])
                    ->getSnapshot()->getValue();
        $min_earning = 0;
        $min_staff_id = 0;
        $booking_searching_radius = WorkSetting::value('booking_searching_radius');
        $shared_work_settings = DB::table('shared_work_settings')->first();
        $shared_booking_mode = 0;
        $i=0;
        if($input['work_type'] == 1 || $input['work_type'] == 2 || $input['work_sub_type'] == 5){
            $input['work_sub_type'] = 0;
        }
        if(!$staffs){
            $this->add_missed_work_request($input['workplace_id'],$input['pickup_lat'],$input['pickup_lng'],$input['zone']);
            return response()->json([
                "message" => 'Sorry staffs not available right now',
                "status" => 0
            ]);
        }
        $all_online_staffs = [];
        if($input['work_type'] != 5){
            foreach($staffs as $key => $value){
                if($value && array_key_exists('staff_id', $value)){
                    $distance = $this->distance($input['pickup_lat'], $input['pickup_lng'], $value['geo']['lat'], $value['geo']['lng'], 'K') ;
                    $staff_wallet = Staff::where('id',$value['staff_id'])->value('wallet');
                    if($distance <= $booking_searching_radius && $value['online_status'] == 1 && $value['booking']['booking_status'] == 0){
                        $all_online_staffs[] = $value['staff_id'];
                        $earning = $this->get_today_staff_earnings($value['staff_id']);
                        if($min_earning == 0 && $i == 0){
                            $min_earning = $earning;
                            $min_staff_id = $value['staff_id'];
                        }else if($earning < $min_earning){
                            $min_earning = $earning;
                            $min_staff_id = $value['staff_id'];
                        }
                        $i++;
                        
                    }
                }

                
                
            }
        }else{
            foreach($staffs as $key => $value){
                if($value && array_key_exists('staff_id', $value)){
                    $check = $this->check_shared_nearest_staff($value['staff_id'], $input['pickup_lat'], $input['pickup_lng'], $input['drop_lat'], $input['drop_lng'], $value, $booking_searching_radius, $shared_work_settings);
                    if($check != 0 && $min_staff_id == 0){
                        $min_staff_id = $value['staff_id'];
                        $shared_booking_mode = $check;
                    }else if($check == 2){
                        $min_staff_id = $value['staff_id'];
                        $shared_booking_mode = $check;
                    }
                }
                
            }
        }
        if($min_staff_id == 0 && $input['booking_type'] == 1){
            $this->add_missed_work_request($input['workplace_id'],$input['pickup_lat'],$input['pickup_lng'],$input['zone']);
            return response()->json([
                "message" => 'Sorry staffs not available right now',
                "status" => 0
            ]);
        }
        $url = 'https://maps.googleapis.com/maps/api/staticmap?center='.$input['pickup_lat'].','.$input['pickup_lng'].'&zoom=16&size=600x300&maptype=roadmap&markers=color:red%7Clabel:L%7C'.$input['pickup_lat'].','.$input['pickup_lng'].'&key='.env('MAP_KEY');
            $img = 'work_request_static_map/'.md5(time()).'.png';
        file_put_contents('uploads/'.$img, file_get_contents($url));
        
        $tt_name = '';
        if($input['work_type'] == 1){
            $rates = $this->calculate_daily_rate($input['speciality_type'],$input['km'],$input['promo'],$input['surge']);
        }
        
        if($input['work_type'] == 2){
            $rates = $this->calculate_rental_rate($input['speciality_type'],$input['package_id'],$input['km'],$input['promo'],0,0);
        }
        
        if($input['work_type'] == 3){
            $rates = $this->calculate_outstation_rate($input['speciality_type'],$input['km'],$input['promo'],1,$input['work_sub_type'],$input['surge']);
        }
        
        if($input['work_type'] == 4){
            $rates = $this->calculate_delivery_rate($input['speciality_type'],$input['km'],$input['promo'],1,$input['work_sub_type'],$input['surge']);
        }
        
        if($input['work_type'] == 5){
            $tt_name = "Shared";
            $rates = $this->calculate_shared_rate($input['speciality_type'],$input['km'],$input['promo'],$input['surge']);
        }
        
        $admin_commission_percent = WorkSetting::value('admin_commission');
        $total = number_format((float)$rates['total_rate'], 2, '.', '');
        $admin_commission = ($admin_commission_percent / 100) * $total;
        $admin_commission = number_format((float)$admin_commission, 2, '.', '');
        $vendor_commission = $total - $admin_commission;
        $vendor_commission = number_format((float)$vendor_commission, 2, '.', '');


        unset($input['stops']);
        $booking_request = $input;
        $booking_request['distance'] = $input['km'];
        unset($booking_request['km']);
        $booking_request['total'] = $rates['total_rate'];
        $booking_request['collection_amount'] = $vendor_commission;
        $booking_request['sub_total'] = $rates['rate'];
        $booking_request['discount'] = $rates['discount'];
        $booking_request['tax'] = $rates['tax'];
        $booking_request['static_map'] = $img;
        $booking_request['staff_id'] = $min_staff_id;
        $id = WorkRequest::create($booking_request)->id;
        WorkRequest::where('id',$id)->update([
            "collection_amount" => $vendor_commission
        ]);
        WorkRequest::where('id',$id)->update([
            "multiple_dates" => json_encode($input['multiple_dates'])
        ]);
        $work_request_exam = WorkRequest::where('id',$id)->first();
        
        if($stops){
            foreach($stops as $key => $value){
                Stop::create([
                   "work_request_id" =>  $id,
                   "work_id" => 0,
                   "address" => $value->address,
                   "latitude" => $value->lat,
                   "longitude" => $value->lng
                ]);    
            }
        }
            
        if($input['booking_type'] == 2){
            return response()->json([
                "work_request" => $work_request_exam,
                "result" => $id,
                "booking_type" => $input['booking_type'],
                "message" => 'Success',
                "status" => 1
            ]);
        }
        
        $newPost = $database
        ->getReference('workplaces/'.$input['workplace_id'])
        ->update([
            'booking_id' => 0,
            'work_request_id' => $id,
            'booking_status' => 0,
            'is_searching' => 1
        ]);
        if($input['work_type'] == 2){
            $input['drop_address'] = "Sorry, workplace not mentioned";
        }

        $totalStaffs = count($all_online_staffs);
        $currentIndex = 0;

        shuffle($all_online_staffs);

        while ($currentIndex < $totalStaffs) {
            // Determine how many staff members to process in this chunk (up to 5)
            $chunkSize = min(5, $totalStaffs - $currentIndex);

            // Array to store staff members processed in this chunk
            $processedStaffs = [];

            // Process each staff member in the current chunk
            for ($i = 0; $i < $chunkSize; $i++) {
                $temp_staff = $all_online_staffs[$currentIndex + $i];

                if ($input['work_type'] == 5 && $shared_booking_mode == 2) {
                    $newPost = $database
                        ->getReference('shared/'.$temp_staff)
                        ->update([
                            'booking_id' => $id,
                            'pickup_address' => $input['pickup_address'],
                            'drop_address' => $input['drop_address'],
                            'total' => $rates['total_rate'],
                            'workplace_name' => Workplace::where('id', $input['workplace_id'])->value('first_name'),
                        ]);
                } else {
                    $timestamp = new DateTime();
                    $minutes = (int) $timestamp->format('i');
                    $seconds = (int) $timestamp->format('s');
                    $totalseconds = $minutes * 60 + $seconds;

                    $newPost = $database
                        ->getReference('staffs/'.$input['speciality_type'].'/'.$temp_staff.'/booking')
                        ->update([
                            'booking_id' => $id,
                            'booking_status' => 1,
                            'work_type' => $tt_name,
                            'current_time' => $totalseconds,
                            
                        ]);
    
                    $fcm_token = $database->getReference('staffs/'.$input['speciality_type'].'/'.$temp_staff.'/booking/fcm')->getSnapshot()->getValue();
    
                    if ($fcm_token != "" && $fcm_token != "123456") {
                        $this->send_fcm("Instant", "A client needs your care immediately. Respond within 30 seconds to confirm!", $fcm_token);
                    }
                }

                // Add staff member to processed list
                $processedStaffs[] = $temp_staff;
            }

            // Increment the index by chunkSize to move to the next chunk of staff members
            $currentIndex += $chunkSize;

            // Wait for 30 seconds before calling temp_work_reject for this chunk
            sleep(30);
            
            $work_request_exam = WorkRequest::where('id', $id)->first();
            if ($work_request_exam['status'] == 3) {
                break; // Exit both loops
            }

            // Call temp_work_reject for each staff member in the processed chunk
            foreach ($processedStaffs as $index => $staff) {
                $is_last_staff = ($index === count($processedStaffs) - 1) ? 1 : 0;
                    $this->temp_work_reject($id, $staff, 1, $is_last_staff);
            }
        }


        return response()->json([
            "result" => $id,
            "booking_type" => $input['booking_type'],
            "message" => 'Success',
            "all_online_staffs" => $all_online_staffs,
            "status" => 1
        ]);
    }


    public function work_accept(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($input, [
            'work_id' => 'required',
            'staff_id' => 'required'
        ]);
    
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
    
        // Start database transaction
        DB::beginTransaction();
    
        try {
            // Lock the row to prevent race condition
            $work = WorkRequest::where('id', $input['work_id'])
                ->lockForUpdate()
                ->first();
    
            if (!$work) {
                return response()->json([
                    "message" => 'Work request not found',
                    "status" => 0
                ]);
            }
    
            // Check if work request is already accepted
            if ($work->status != 1) {
                return response()->json([
                    "message" => 'Sorry booking not available',
                    "status" => 0
                ]);
            }
    
            $workplace_id = $work->workplace_id;
            $phone_with_code = Workplace::where('id', $workplace_id)->value('phone_with_code');
    
            $data = $work->toArray();
            $data['staff_id'] = $input['staff_id'];
            $data['promo_code'] = $data['promo'];
            unset($data['promo']);
            unset($data['id']);
            $data['status'] = 1;
            $data['speciality_id'] = DB::table('staff_specialities')->where('staff_id', $input['staff_id'])->value('id');
            $data['otp'] = $otp = rand(1000, 9999);
    
            $id = Work::create($data)->id;
            Stop::where('work_request_id', $input['work_id'])->update(["work_id" => $id]);
            $work_id = str_pad($id, 6, "0", STR_PAD_LEFT);
            Work::where('id', $id)->update(['work_id' => $work_id, 'collection_amount' => $work->collection_amount]);
    
            $factory = (new Factory)->withServiceAccount(config_path() . '/' . env('FIREBASE_FILE'));
            $firebase = $factory->withDatabaseUri(env('FIREBASE_DB'));
            $database = $firebase->createDatabase();
    
            $work_details = Work::where('id', $id)->first();
            $workplace = Workplace::where('id', $work_details->workplace_id)->first();
            $staff = Staff::where('id', $work_details->staff_id)->first();
            $speciality = StaffSpeciality::where('id', $work_details->speciality_id)->first();
            $current_status = BookingStatus::where('id', 1)->first();
            $new_status = BookingStatus::where('id', 2)->first();
            $payment_method = PaymentMethod::where('id', $work_details->payment_method)->value('Payment');
    
            $data['staff_id'] = $input['staff_id'];
            $data['work_request_id'] = $input['work_id'];
            $data['status'] = 3;
            StaffWorkRequest::create($data);
    
            $database->getReference('works/' . $work_details->id)->update(['status' => $work_details->status]);
            $database->getReference('workplaces/' . $work->workplace_id)->update([
                'booking_id' => $id,
                'booking_status' => 2,
                'is_searching' => 0
            ]);
    
            $shared_booking_count = DB::table('works')
                ->where('staff_id', $input['staff_id'])
                ->where('work_type', 5)
                ->where('status', '<', 5)
                ->where('id', '!=', $id)
                ->count();
    
            if ($work_details->work_type == 5 && $shared_booking_count > 0) {
                $database->getReference('shared/' . $input['staff_id'])->update([
                    'booking_id' => 0,
                    'pickup_address' => '',
                    'drop_address' => '',
                    'total' => 0,
                    'workplace_name' => '',
                ]);
            } else {
                $staffsRef = $database->getReference('staffs/' . $work->speciality_type);
                $staffsSnapshot = $staffsRef->getSnapshot();
    
                if ($staffsSnapshot->exists()) {
                    $staffs = $staffsSnapshot->getValue();
                    if (!empty($staffs)) {
                        foreach ($staffs as $existingStaffId => $staffData) {
                            if ($existingStaffId !== $input['staff_id']) {
                                $bookingRef = $staffsRef->getChild($existingStaffId . '/booking');
                                $bookingRef->update([
                                    'booking_id' => 0,
                                    'booking_status' => 0
                                ]);
                            }
                        }
                    }
                }
    
                $database->getReference('staffs/' . $work->speciality_type . '/' . $input['staff_id'] . '/booking')
                    ->update([
                        'booking_id' => $id,
                        'booking_status' => 2
                    ]);
            }
    
            WorkRequest::where('id', $input['work_id'])->update(['status' => 3]);
    
            DB::commit();
    
            return response()->json([
                "result" => $id,
                "message" => 'Success',
                "status" => 1
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                "message" => 'Failed to accept work',
                "status" => 0
            ]);
        }
    }
    
    public function work_reject(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($input, [
            'work_id' => 'required',
            'staff_id' => 'required',
            'from' => 'required'
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        $work = WorkRequest::where('id',$input['work_id'])->first();
        $factory = (new Factory)
        ->withServiceAccount(config_path().'/'.env('FIREBASE_FILE'));

        $firebase = $factory->withDatabaseUri(env('FIREBASE_DB'));

        $database = $firebase->createDatabase();
        
        if($input['from'] == 1){
            $newPost = $database
            ->getReference('staffs/'.$work->speciality_type.'/'.$input['staff_id'].'/booking')
            ->update([
                'booking_id' => 0,
                'booking_status' => 0,
            ]);
        }else{
            $newPost = $database
            ->getReference('/shared/'.$input['staff_id'])
            ->update([
                'booking_id' => 0,
                'pickup_address' => "",
                'drop_address' => "",
                'total' => 0,
                'workplace_name' => "",
            ]);
        }
        
        $data['staff_id'] = $input['staff_id'];
        $data['work_request_id'] = $input['work_id'];
        $data['status'] = 4;
        
        StaffWorkRequest::create($data);
        // if($work->booking_type == 1 && $work->status == 1){
        //     WorkRequest::where('id',$input['work_id'])->update([ 'status' => 4 ]);
        //     $this->find_staff($input['work_id']);
        // }
        return response()->json([
            "message" => 'Success',
            "status" => 1
        ]);
    }

    public function temp_work_reject($work_id, $staff_id, $from, $is_last_staff)
    {
        $work = WorkRequest::where('id',$work_id)->first();
        $factory = (new Factory)
        ->withServiceAccount(config_path().'/'.env('FIREBASE_FILE'));

        $firebase = $factory->withDatabaseUri(env('FIREBASE_DB'));

        $database = $firebase->createDatabase();
        
        if($from == 1){
            $newPost = $database
            ->getReference('staffs/'.$work->speciality_type.'/'.$staff_id.'/booking')
            ->update([
                'booking_id' => 0,
                'booking_status' => 0,
            ]);
        }else{
            $newPost = $database
            ->getReference('/shared/'.$staff_id)
            ->update([
                'booking_id' => 0,
                'pickup_address' => "",
                'drop_address' => "",
                'total' => 0,
                'workplace_name' => "",
            ]);
        }
        
        $data['staff_id'] = $staff_id;
        $data['work_request_id'] = $work_id;
        $data['status'] = 4;
        
        StaffWorkRequest::create($data);
        if ($is_last_staff == 1){
            WorkRequest::where('id', $work_id)->update(['status' => 4]);

            $newPost = $database
            ->getReference('workplaces/'.$work->workplace_id)
            ->update([
                'booking_id' => 0,
                'work_request_id' => 0,
                'booking_status' => 0,
                'is_searching' => 0
            ]);
        }
        return 1;
    }
    
    public function work_request_details(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($input, [
            'work_request_id' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        
        $data = DB::table('work_requests')
                ->join('workplaces','workplaces.id','=','work_requests.workplace_id')
                ->join('work_types','work_types.id','=','work_requests.work_type')
                ->where('work_requests.id',$input['work_request_id'])
                ->select('work_requests.*','workplaces.first_name','work_types.name as work_type_name')
                ->first();
        return response()->json([
            "result" => $data,
            "message" => 'Success',
            "status" => 1
        ]);
    }    
    
    public function workplace_work_details(Request $request){
        $input = $request->all();
        $validator = Validator::make($input, [
            'work_id' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        $work = DB::table('works')->where('id',$input['work_id'])->first();
        $staff = DB::table('staffs')->where('id',$work->staff_id)->first();
        $work->speciality_slug = DB::table('speciality_categories')->join('speciality_slugs','speciality_slugs.id','speciality_categories.speciality_slug')->where('speciality_categories.id',$work->speciality_type)->value('speciality_slugs.slug');
        $work->work_type_name = DB::table('work_types')->where('id',$work->work_type)->value('name');
        $work->status_name = DB::table('booking_statuses')->where('id',$work->status)->value('status_name');
        $work->staff = DB::table('staffs')->where('id',$work->staff_id)->first();
        $work->speciality = DB::table('staff_specialities')->where('staff_id',$work->staff_id)->first();
        $data['work'] = $work;
        $data['cancellation_reasons'] = DB::table('cancellation_reasons')->where('type',1)->get();
        return response()->json([
            "result" => $data,
            "message" => 'Success',
            "status" => 1
        ]);
    }
    
    public function staff_work_details(Request $request){
        $input = $request->all();
        $validator = Validator::make($input, [
            'work_id' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        
        $work = DB::table('works')->where('id',$input['work_id'])->first();
        $work->speciality_slug = DB::table('speciality_categories')->join('speciality_slugs','speciality_slugs.id','speciality_categories.speciality_slug')->where('speciality_categories.id',$work->speciality_type)->value('speciality_slugs.slug');
        $work->work_type_name = DB::table('work_types')->where('id',$work->work_type)->value('name');
        $work->workplace = DB::table('workplaces')->where('id',$work->workplace_id)->first();
        $work->speciality = DB::table('staff_specialities')->where('staff_id',$work->staff_id)->first();
        $work->new_status = BookingStatus::where('id',$work->status+1)->first();
        if($work->work_type == 2){
            $work->package_details = DB::table('packages')->where('id',$work->package_id)->first();
        }
        $data['work'] = $work;
        $data['cancellation_reasons'] = DB::table('cancellation_reasons')->where('type',2)->get();
        return response()->json([
            "result" => $data,
            "message" => 'Success',
            "status" => 1
        ]);
    }
    
    public function promo_codes(Request $request){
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
            $codes = PromoCode::select('id','promo_name','promo_code','description','promo_type','discount','redemptions','min_rate','max_discount_value','status')->where('workplace_id',$input['workplace_id'])->orWhere('workplace_id',0)->get();
            
            foreach($codes as $key => $value){
                $using_count = WorkplacePromoHistory::where('workplace_id',$input['workplace_id'])->where('promo_id',$value->id)->where('status',1)->count();
                if($value->redemptions > $using_count){
                    array_push($data,$value);
                }
            }
        }else{
            $data = [];
            $codes = PromoCode::select('id','promo_name_ar as promo_name','promo_code_ar as promo_code','description_ar as description','promo_type','discount','redemptions','min_rate','max_discount_value','status')->where('workplace_id',$input['workplace_id'])->orWhere('workplace_id',0)->get();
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
    
    public function change_work_status(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($input, [
            'work_id' => 'required',
            'status' => 'required'
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        $factory = (new Factory)
        ->withServiceAccount(config_path().'/'.env('FIREBASE_FILE'));

        $firebase = $factory->withDatabaseUri(env('FIREBASE_DB'));

        $database = $firebase->createDatabase();
        
        Work::where('id',$input['work_id'])->update([ 'status' => $input['status']]);
        
        
        if($input['status'] == 3){
            Work::where('id',$input['work_id'])->update([ 'start_time' => date('Y-m-d H:i:s'), 'actual_pickup_address' => $input['address'], 'actual_pickup_lat' => $input['lat'], 'actual_pickup_lng' => $input['lng'] ]);
        }
        
        $work = Work::where('id',$input['work_id'])->first();

        
        if($input['status'] == 4){
            Work::where('id',$input['work_id'])->update([ 'end_time' => date('Y-m-d H:i:s'),'actual_drop_address' => $input['address'], 'actual_drop_lat' => $input['lat'], 'actual_drop_lng' => $input['lng'] ]);
            
            $this->calculate_rate($input['work_id']);
            $newPost = $database
            ->getReference('workplaces/'.$work->workplace_id)
            ->update([
                'booking_id' => 0,
                'booking_status' => 0,
                'is_searching' => 0
            ]);
            $speciality_type = StaffSpeciality::where('id',$work->speciality_id)->value('speciality_type');
            $newPost = $database
            ->getReference('staffs/'.$speciality_type.'/'.$work->staff_id.'/booking')
            ->update([
                'booking_id' => 0,
                'booking_status' => 0,
            ]);
           $this->get_shared_current_work($work->staff_id,$input['lat'],$input['lng']);
        }
        
        if($input['status'] != 5){
            $current_status = BookingStatus::where('id',$input['status'])->first();
        }else{
            $current_status = BookingStatus::where('id',$input['status'])->first();
            $hiringidconcat = Work::where('id',$input['work_id'])->value('work_id');

            $this->calculate_earnings($input['work_id'], $hiringidconcat);

            //hiring table change status to complete

            if (stripos($hiringidconcat, "SHR") !== false)
                {
                preg_match('/\d+/', $hiringidconcat, $hiringidconc);
                $hiring_id = $hiringidconc[0];
                $staffhiredata = StaffHiringRequest::where('id', $hiring_id)->first();
                if (Carbon::parse($staffhiredata->pickup_date)->ne(Carbon::parse($staffhiredata->drop_date))) {
                    StaffHiringRequest::where('id', $hiring_id)->update([ 'status' => 9]);
                }
            }

            // After calculating earnings, check if it's the first completed work by the staff
            $completedWorksCount = Work::where('staff_id', $work->staff_id)->where('status', 5)->count();
    
            // If this is the first completed work
            if($completedWorksCount == 1) {
                $staff = Staff::findOrFail($work->staff_id);
    
                // If this staff was referred by someone
                if($staff->refered_by) {
                    $referrel_id = $staff->refered_by;
                    $referral_amount = AppSetting::where('id',1)->value('staff_referral_amount');
                    $existing_wallet_amount = Staff::where('id', $referrel_id)->value('wallet');
    
                    $wallet = $existing_wallet_amount + $referral_amount;
                    Staff::where('id', $referrel_id)->update(['wallet' => $wallet]);
    
                    $content = "Referral Bonus";
                    StaffWalletHistory::create(['staff_id' => $referrel_id, 'type' => 3, 'message' => $content, 'amount' => $referral_amount]);
                }
            }
        }

        // $fcm_token = $database->getReference('workplaces/'.$work->workplace_id.'/fcm')->getSnapshot()->getValue();

        // if($fcm_token != "" && $fcm_token != "123456"){
        //     $this->send_fcm($current_status->status_name,$current_status->workplace_status_name,$fcm_token);
        // }
        
        $newPost = $database
        ->getReference('works/'.$input['work_id'])
        ->update([
            'status' => $current_status->id,
        ]);
        return response()->json([
            "message" => 'Success',
            "status" => 1
        ]);
    }
    
    public function get_shared_current_work($staff_id,$lat,$lng){
        $works = DB::table('works')->select('id','pickup_lat','pickup_lng','drop_lat','drop_lng','status')->where('staff_id',$staff_id)->where('status','<',4)->get();
        //$works = DB::table('works')->select('id','pickup_lat','pickup_lng','drop_lat','drop_lng','status')->where('staff_id',$staff_id)->get();
        $min_work_id = 0;
        $distance = 0;
        $work_mode = "";
        if($works->count()){
            $at_point = DB::table('works')->where('staff_id',$staff_id)->where('status','=',2)->value('id');
            if(!$at_point){
                foreach($works as $key => $value){
                    if($value->status < 3){
                        $p_distance = $this->distance($value->pickup_lat, $value->pickup_lng, $lat, $lng, 'K') ;
                        $d_distance = $this->distance($value->drop_lat, $value->drop_lng, $lat, $lng, 'K');
                        $l_distance = 0;
                        $mode = 0;
                        if($p_distance < $d_distance){
                            $l_distance = $p_distance;
                            $mode = 1;
                        }else{
                            $l_distance = $d_distance;
                            $mode = 2;
                        }
                    }else{
                        $l_distance = $this->distance($value->drop_lat, $value->drop_lng, $lat, $lng, 'K');
                        $mode = 2;
                    }
                    if($distance == 0 || $l_distance <= $distance){
                        $min_work_id = $value->id;
                        $work_mode = $mode;
                        $distance = $l_distance;
                    }
                }
                $data['work_id'] = $min_work_id;
                $data['work_mode'] = $work_mode;
                $this->update_shared_current_booking($min_work_id);
            }else{
                $data['work_id'] = $at_point;
                $data['work_mode'] = 1;
                $this->update_shared_current_booking($at_point);
            }
        }else{
            $data['work_id'] = 0;
            $data['work_mode'] = 0;
        }
        return $data;
    }
    
    public function update_shared_current_booking($work_id){
        $factory = (new Factory)
        ->withServiceAccount(config_path().'/'.env('FIREBASE_FILE'));

        $firebase = $factory->withDatabaseUri(env('FIREBASE_DB'));

        $database = $firebase->createDatabase();
        
        $work = DB::table('works')->where('id',$work_id)->first();
        $workplace_name = DB::table('workplaces')->where('id',$work->workplace_id)->value('first_name');
        $work_type = DB::table('work_types')->where('id',$work->work_type)->first();
        $newPost = $database
            ->getReference('staffs/'.$work->speciality_type.'/'.$work->staff_id.'/booking')
            ->update([
                'booking_id' => $work->id,
                'booking_status' => 2,
            ]);
    }
    
    public function calculate_rate($work_id){
        $factory = (new Factory)
        ->withServiceAccount(config_path().'/'.env('FIREBASE_FILE'));

        $firebase = $factory->withDatabaseUri(env('FIREBASE_DB'));

        $database = $firebase->createDatabase();
        $work = Work::where('id',$work_id)->first();
        $distance = $work->distance;

        if($distance != 0 && is_object($work)){
            if($work->work_type == 1){
                // $rate = $this->calculate_daily_rate($work->speciality_type,$distance,$work->promo_code,$work->surge);
                $rate['total_rate'] = $work->total;
                $rate['discount'] = $work->discount;
            }else if($work->work_type == 2){
                $input['start_date'] = date("Y-m-d H:i:s", strtotime($work->start_time));
                $input['end_date'] = date("Y-m-d H:i:s", strtotime($work->end_time));
                $interval_time = $this->date_difference($input['start_date'],$input['end_date']);
                
                $hours = ceil($interval_time/60);
                $rate['total_rate'] = $work->total;    
                $rate['discount'] = $work->discount;
            //    $rate = $this->calculate_rental_rate($work->speciality_type,$work->package_id,$work->promo_code,$distance,$hours,$work->surge);
            }else if($work->work_type == 3){
                $input['start_date'] = date("Y-m-d H:i:s", strtotime($work->start_date));
                $input['end_date'] = date("Y-m-d H:i:s", strtotime($work->end_date));
                $interval_time = $this->date_difference($input['start_date'],$input['end_date']);
                
                $days = ceil($interval_time/1440);
                
                $rate = $this->calculate_outstation_rate($work->speciality_type,$distance,$work->promo_code,$days,$work->work_sub_type,$work->surge);
            
            }else if($work->work_type == 4){
                $input['start_date'] = date("Y-m-d H:i:s", strtotime($work->start_date));
                $input['end_date'] = date("Y-m-d H:i:s", strtotime($work->end_date));
                $interval_time = $this->date_difference($input['start_date'],$input['end_date']);
                
                $days = ceil($interval_time/1440);
                
                $rate = $this->calculate_delivery_rate($work->speciality_type,$distance,$work->promo_code,$days,$work->work_sub_type,$work->surge);
            
            }else if($work->work_type == 5){
                $rate = $this->calculate_shared_rate($work->speciality_type,$distance,$work->promo_code,$work->surge);
            }
            
            if($work->work_type == 5){
                $rate['total_rate'] = $work->total;
            }
            
            if($rate['total_rate'] > $work->total){
                if($work->tip){
                    $rate['total_rate'] = $rate['total_rate'] + $work->tip;   
                }
                $collection_amount = $this->update_payment_mode($work->id,$work,$rate['total_rate']);
                Work::where('id',$work_id)->update([ 'total' => $rate['total_rate'], 'sub_total' => $rate['rate'], 'tax' => $rate['tax'], 'discount' => $rate['discount'], 'distance' => $distance, 'collection_amount' => $collection_amount]);
                $data['total'] = $rate['total_rate'];
            }else{
                if($work->tip){
                    $work->total = $work->total + $work->tip;   
                    Work::where('id',$work_id)->update([ 'total' => $work->total]);
                }
                $this->check_subscription_work($work->id,$work->work_type,$work->workplace_id); 
                $collection_amount = $this->update_payment_mode($work->id,$work,$work->total);
                Work::where('id',$work_id)->update(['collection_amount' => $collection_amount]);
            }
            
            //Check promo applied or not
            if($rate['discount']){
                $this->update_promo_histories($work->promo_code,$work,$work->workplace_id);
            }else{
                Work::where('id',$work_id)->update([ "promo_code" => 0 ]);
            }
        }
    }
    
    public function get_distance($work_id){
        $work = Work::where('id',$work_id)->first();
        if($work->is_multiple_drops == 1){
            $stops = DB::table('stops')->where('work_id',$work_id)->get();
            $waypoints = "";
            foreach($stops as $key => $value){
                if($key == 0){
                    $waypoints .= 'via:'.$value->latitude.",".$value->longitude;
                }else{
                    $waypoints .= '|via:'.$value->latitude.",".$value->longitude;
                }
            }
            $url= 'https://maps.googleapis.com/maps/api/directions/json?origin='.$work->actual_pickup_lat.','.$work->actual_pickup_lng.'&destination='.$work->actual_drop_lat.','.$work->actual_drop_lng.'&waypoints='.$waypoints.'&key='.env('MAP_KEY');
        }else{
            $url= 'https://maps.googleapis.com/maps/api/directions/json?origin='.$work->actual_pickup_lat.','.$work->actual_pickup_lng.'&destination='.$work->actual_drop_lat.','.$work->actual_drop_lng.'&key='.env('MAP_KEY');
        }
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, 0);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    
        $response = curl_exec ($ch);
        $err = curl_error($ch);  //if you need
        curl_close ($ch);
        $result = json_decode($response);
        if(@$result->routes[0]->legs[0]->distance->text){
            $distance = str_replace(" km","",$result->routes[0]->legs[0]->distance->text);
            $distance = str_replace(" m","",$distance);
            $distance = str_replace(" ft","",$distance);
            return $distance;
        }else{
             return 0;
        }
    }
    
    public function update_payment_mode($work_id,$work,$rate){
        $work = Work::where('id',$work_id)->first();

        //Calculating earnings with admin commision
        $admin_commission_percent = WorkSetting::value('admin_commission');
        $total = $work->total;
        $total = number_format((float)$total, 2, '.', '');
        $admin_commission = ($admin_commission_percent / 100) * $total;
        $admin_commission = number_format((float)$admin_commission, 2, '.', '');
        $vendor_commission = $total - $admin_commission;
        $vendor_commission = number_format((float)$vendor_commission, 2, '.', '');
        // echo "vendor_commision : $vendor_commission";
        
        $is_subscription_work = Work::where('id',$work_id)->value('is_subscription_work');
        if($is_subscription_work){
            Work::where('id',$work_id)->update(['payment_method' => PaymentMethod::where('payment_type',4)->value('id') ]);
            $payment_history['work_id'] = $work_id;
            $payment_history['mode'] = "Subscription";
            $payment_history['amount'] = $rate;
            PaymentHistory::create($payment_history);
            return 0;
        }
        $workplace_wallet = Workplace::where('id',$work->workplace_id)->value('wallet');
        if($workplace_wallet && $workplace_wallet > 0){
            $remaining_rate = $workplace_wallet - $rate;
            $remaining_rate = number_format((float)$remaining_rate, 2, '.', '');
            if($remaining_rate >= 0){
                Work::where('id',$work_id)->update(['payment_method' => 2 ]);
                Workplace::where('id',$work->workplace_id)->update([ 'wallet' => $remaining_rate ]);
               
                $payment_history['work_id'] = $work_id;
                $payment_history['mode'] = "Wallet";
                $payment_history['amount'] = $rate;
                PaymentHistory::create($payment_history);
                WorkplaceWalletHistory::create(['workplace_id' => $work->workplace_id, 'type' => 2, 'message' => 'Amount debited for booking(#'.$work->work_id.')','message_ar' => 'ام لم للحجز(#'.$work->work_id.')', 'amount' => $rate, 'transaction_type' => 3 ]);
                return $vendor_commission;
            }else{
                Work::where('id',$work_id)->update(['payment_method' => 3 ]);
                Workplace::where('id',$work->workplace_id)->update([ 'wallet' => 0 ]);
                $payment_history['work_id'] = $work_id;
                $payment_history['mode'] = "Wallet";
                $payment_history['amount'] = $workplace_wallet;
                PaymentHistory::create($payment_history);
                $payment_history['work_id'] = $work_id;
                $payment_history['mode'] = "Cash";
                $payment_history['amount'] = abs($remaining_rate);
                PaymentHistory::create($payment_history);
                WorkplaceWalletHistory::create(['workplace_id' => $work->workplace_id, 'type' => 2, 'message' => 'Amount debited for booking(#'.$work->work_id.')','message_ar' => 'المبلغ المخو حز(#'.$work->work_id.')', 'amount' => $workplace_wallet, 'transaction_type' => 3 ]);
                return abs($remaining_rate);
            }
            
        }else{
            $payment_history['work_id'] = $work_id;
            $payment_history['mode'] = "Cash";
            $payment_history['amount'] = $rate;
            PaymentHistory::create($payment_history);
            return abs($rate);
        }
    }
    
    public function work_cancel_by_workplace(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($input, [
            'work_id' => 'required',
            'status' => 'required',
            'reason_id' => 'required',
            'cancelled_by' => 'required'
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        
        $data['work_id'] = $input['work_id'];
        $data['reason_id'] = $input['reason_id'];
        $data['cancelled_by'] = $input['cancelled_by'];
        
        WorkCancellation::create($data);
        
        Work::where('id',$input['work_id'])->update([ 'status' => $input['status']]);
        
        $work = Work::where('id',$input['work_id'])->first();

        $factory = (new Factory)
        ->withServiceAccount(config_path().'/'.env('FIREBASE_FILE'));

        $firebase = $factory->withDatabaseUri(env('FIREBASE_DB'));

        $database = $firebase->createDatabase();
        $newPost = $database
        ->getReference('workplaces/'.$work->workplace_id)
        ->update([
            'booking_id' => 0,
            'booking_status' => 0,
            'is_searching' => 0
        ]);
        
        $speciality_type = StaffSpeciality::where('id',$work->speciality_id)->value('speciality_type');
        
        $newPost = $database
        ->getReference('staffs/'.$speciality_type.'/'.$work->staff_id.'/booking')
        ->update([
            'booking_id' => 0,
            'booking_status' => 0,
        ]);
        
        $newPost = $database
        ->getReference('works/'.$input['work_id'])
        ->update([
            'status' => $input['status']
        ]);
        
        return response()->json([
            "message" => 'Success',
            "status" => 1
        ]);
    }
    
    public function work_cancel_by_staff(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($input, [
            'work_id' => 'required',
            'status' => 'required',
            'reason_id' => 'required',
            'cancelled_by' => 'required'
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        
        $data['work_id'] = $input['work_id'];
        $data['reason_id'] = $input['reason_id'];
        $data['cancelled_by'] = $input['cancelled_by'];
        
        WorkCancellation::create($data);
        
        Work::where('id',$input['work_id'])->update([ 'status' => $input['status']]);
        
        $current_status = BookingStatus::where('id',$input['status'])->first();
        $work = Work::where('id',$input['work_id'])->first();


        
        $factory = (new Factory)
        ->withServiceAccount(config_path().'/'.env('FIREBASE_FILE'));

        $firebase = $factory->withDatabaseUri(env('FIREBASE_DB'));

        $database = $firebase->createDatabase();

        // $fcm_token = $database->getReference('workplaces/'.$work->workplace_id.'/fcm')->getSnapshot()->getValue();
        
        // if($fcm_token != "" && $fcm_token != "123456"){
        //     $this->send_fcm($current_status->status_name,$current_status->workplace_status_name, $fcm_token);
        // }
        
        $newPost = $database
        ->getReference('workplaces/'.$work->workplace_id)
        ->update([
            'booking_id' => 0,
            'booking_status' => 0,
            'is_searching' => 0
        ]);
        
        $speciality_type = StaffSpeciality::where('id',$work->speciality_id)->value('speciality_type');
        
        $newPost = $database
        ->getReference('staffs/'.$speciality_type.'/'.$work->staff_id.'/booking')
        ->update([
            'booking_id' => 0,
            'booking_status' => 0,
        ]);
        
        $newPost = $database
        ->getReference('works/'.$input['work_id'])
        ->update([
            'status' => $input['status']
        ]);
        
        return response()->json([
            "message" => 'Success',
            "status" => 1
        ]);
        
    }
    
    public function get_bill(Request $request){
        $input = $request->all();
        $validator = Validator::make($input, [
            'work_id' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        
        $work = DB::table('works')->where('id',$input['work_id'])->first();
        $work->workplace = DB::table('workplaces')->where('id',$work->workplace_id)->first();
        $work->staff = DB::table('staffs')->where('id',$work->staff_id)->first();
        $work->work_type_name = DB::table('work_types')->where('id',$work->work_type)->value('name');
        $work->speciality_type = DB::table('speciality_categories')->where('id',$work->speciality_type)->value('speciality_type');
        return response()->json([
            "result" => $work,
            "message" => 'Success',
            "status" => 1
        ]);
    }
    
    public function get_payment_intent(Request $request){
        $input = $request->all();
        $validator = Validator::make($input, [
        	'email' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        
        $stripe = Stripe::make(env('STRIPE_SECRET_KEY'));
        $workplace = $stripe->workplaces()->create([
            'email' => $input['email'],
        ]);
        $paymentIntent = $stripe->paymentIntents()->create([
            'amount' => 20,
            'currency' => 'usd',
            'payment_method_types' => [
                'card',
            ],
        ]);
        $epkey = $stripe->EphemeralKey()->create($workplace['id']);
        $data['ephemeralKey'] = $epkey['secret'];
        $data['workplace'] = $workplace['id'];
        $data['paymentIntent'] = $paymentIntent['client_secret'];
        
        return response()->json([
            "result" => $data,
            "message" => 'Success',
            "status" => 1
        ]);    
    }
    
    public function get_staff_payment_intent(Request $request){
        $input = $request->all();
        $validator = Validator::make($input, [
        	'email' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        
        $stripe = Stripe::make(env('STRIPE_SECRET_KEY'));
        $staff = $stripe->staffs()->create([
            'email' => $input['email'],
        ]);
        $paymentIntent = $stripe->paymentIntents()->create([
            'amount' => 20,
            'currency' => 'usd',
            'payment_method_types' => [
                'card',
            ],
        ]);
        $epkey = $stripe->EphemeralKey()->create($staff['id']);
        $data['ephemeralKey'] = $epkey['secret'];
        $data['staff'] = $staff['id'];
        $data['paymentIntent'] = $paymentIntent['client_secret'];
        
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
