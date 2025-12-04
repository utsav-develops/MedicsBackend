<?php



namespace App\Http\Controllers;



use Illuminate\Http\Request;

use Illuminate\Support\Facades\Hash;

use Validator;

use App\Staff;

use App\AppSetting;

use App\ContactSetting;

use App\StaffRecharge;

use App\PaymentMethod;

use App\Models\StaffQuery;

use App\NotificationMessage;

use App\StaffEarning;

use App\Workplace;

use App\StaffBankKycDetail;

use App\Country;

use App\Currency;

use App\Status;

use App\Faq;

use App\Work;

use App\StaffTutorial;

use App\StaffSpeciality;

use App\StaffSosContact;

use App\SpecialityCategory;

use App\StaffWithdrawal;

use App\StaffWalletHistory;

use App\WorkplaceWalletHistory;

use Illuminate\Support\Facades\DB;

use Kreait\Firebase;

use Kreait\Firebase\Factory;

use Kreait\Firebase\ServiceAccount;

use Kreait\Firebase\Database;

use App\PrivacyPolicy;



class StaffController extends Controller

{

    //Registration Process

    

    public function get_zones(Request $request)

    {

        $input = $request->all();

        $validator = Validator::make($input, [

            'country_code' => 'required',

            'lang' => 'required'

        ]);

        if ($validator->fails()) {

            return $this->sendError($validator->errors());

        }

        

        $country_id = DB::table('countries')->where('phone_code',$input['country_code'])->value('id');

        

        if($country_id){

            if($input['lang'] == 'en'){

                $zones = DB::table('zones')->select('id','name')->where('country_id',$country_id)->get();

            }else{

                $zones = DB::table('zones')->select('id','name_ar as name')->where('country_id',$country_id)->get();

            }

            

            return response()->json([

                "result" => $zones,

                "message" => 'Success',

                "status" => 1

            ]);

        }else{

            return response()->json([

                "message" => 'Sorry we not provide service at this country',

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

        

        if (Staff::where('id',$input['id'])->update($input)) {

            return response()->json([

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

        

    public function profile_update(Request $request)

        {

            $input = $request->all();

            $validator = Validator::make($input, [

                'staff_id' => 'required'

                

            ]);

            $input['id'] = $input['staff_id'];

            unset($input['staff_id']);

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



            if (Staff::where('id',$input['id'])->update($input)) {

                return response()->json([

                    "result" => Staff::select('id', 'first_name', 'last_name', 'phone_with_code','email','profile_picture','password','status')->where('id',$input['id'])->first(),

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

    

     public function staff_earnings(Request $request){

        $input = $request->all();

        $validator = Validator::make($input, [

            'id' => 'required',

            'date' => 'required'

        ]);

        if ($validator->fails()) {

            return $this->sendError($validator->errors());

        }

        

        $today_earnings = StaffEarning::where('staff_id',$input['id'])->whereDate('created_at','=',$input['date'])->sum("amount");

        $data['today_earnings'] = number_format((float)$today_earnings, 2, '.', '');

        $data['earnings'] = StaffEarning::where('staff_id',$input['id'])->whereDate('created_at','=',$input['date'])->get();

        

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

    

    public function get_tutorials(Request $request)

    {

        $input = $request->all();

        $validator = Validator::make($input, [

            'lang' => 'required'

        ]);

        if ($validator->fails()) {

            return $this->sendError($validator->errors());

        }

        

        if($input['lang'] == 'en'){

            $data = StaffTutorial::select('id','title','description','file','thumbnail_image','status')->orderBy('id', 'DESC')->get();

        }else{

            $data = StaffTutorial::select('id','title_ar as title','description_ar as description','file','thumbnail_image','status')->orderBy('id', 'DESC')->get();

        }

        

        return response()->json([

            "result" => $data,

            "message" => 'Success',

            "status" => 1

        ]);

    }



    public function get_referral_message(Request $request)

    {

        $input = $request->all();

        $validator = Validator::make($input, [

            'staff_id' => 'required'

        ]);

        if ($validator->fails()) {

            return $this->sendError($validator->errors());

        }



        

        return response()->json([

            "result" => $referred_by_names,

            "message" => 'Success',

            "status" => 1

        ]);

    }

    

    public function get_specialities(Request $request)

    {

        $input = $request->all();

        $validator = Validator::make($input, [

            'staff_id' => 'required'

        ]);

        if ($validator->fails()) {

            return $this->sendError($validator->errors());

        }

        $data = StaffSpeciality::where('staff_id',$input['staff_id'])->first();

        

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

            Work::where('id',$input['work_id'])->update([ 'workplace_rating' => $input['ratings']]);

            $work = Work::where('id',$input['work_id'])->first();

            if(is_object($work)){

                 $this->workplace_rating($work->workplace_id);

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

    

    public function workplace_rating($workplace_id)

    {

        $ratings_data = Work::where('workplace_id',$workplace_id)->where('workplace_rating','!=', '0')->get();

        $data_sum = Work::where('workplace_id',$workplace_id)->get()->sum("workplace_rating");

        $data = $data_sum / count($ratings_data);

        if($data){

            Workplace::where('id',$workplace_id)->update(['overall_ratings'=>number_format((float)$data, 1, '.', ''), 'no_of_ratings'=> count($ratings_data)]);

        }

    }

    



public function get_staff_rating(Request $request){

    $input = $request->all();

    $validator = Validator::make($input, [

        'staff_id' => 'required', // assuming you're sending a 'staff_id' from the app

    ]);



    if ($validator->fails()) {

        return response()->json([

            "message" => $validator->errors(),

            "status" => 0

        ]);

    }



    // Retrieve the staff member's overall rating and number of ratings

    $staff = Staff::find($input['staff_id']);

    if(!$staff){

        return response()->json([

            "message" => "Staff not found",

            "status" => 0

        ]);

    }



    $ratings_data = Work::where('staff_id', $input['staff_id'])->where('workplace_rating', '!=', 0)->get(['workplace_rating']);



    // Calculate the average rating if ratings exist

    if(count($ratings_data) > 0){

        $average_rating = $ratings_data->avg('workplace_rating');

        $ratings_count = $ratings_data->count();

    } else {

        $average_rating = 0;

        $ratings_count = 0;

    }



    // Return the average rating and count of ratings

    return response()->json([

        "result" => [

            "average_rating" => number_format((float)$average_rating, 1, '.', ''),

            "ratings_count" => $ratings_count

        ],

        "message" => "Staff rating retrieved successfully",

        "status" => 1

    ]);

}









    public function booking_completeion_mail(Request $request){

        $input = $request->all();

        $booking_id = $id;

        $data = DB::table('works')

                ->leftJoin('workplaces','workplaces.id','works.workplace_id')

                ->leftJoin('staffs','staffs.id','works.staff_id')

                ->leftJoin('payment_methods','payment_methods.id','works.payment_method')

                ->leftJoin('staff_specialities','staff_specialities.id','works.speciality_id')

                ->leftJoin('speciality_categories','speciality_categories.id','staff_specialities.speciality_type')

                ->leftJoin('booking_statuses','booking_statuses.id','works.status')

                ->select('works.*','workplaces.first_name as workplace_name','workplaces.email as email','staffs.first_name as staff_name','staffs.profile_picture','payment_methods.payment as payment_method','staff_specialities.brand as speciality_brand','staff_specialities.color','staff_specialities.speciality_name as speciality_name','staff_specialities.speciality_number as speciality_number','booking_statuses.status_name','speciality_categories.speciality_type')

                ->where('works.id',$booking_id)

                ->first();

        $mail_header = array("data" => $data);

        $this->booking_completeion($mail_header,'Book Completed Successfully',$data->email);

    }

    









public function booking_completion_details(Request $request)

{

    // Validate the request data

    $validator = Validator::make($request->all(), [

        'booking_id' => 'required|integer', // Ensure booking_id is provided and is an integer

    ]);



    if ($validator->fails()) {

        return response()->json([

            "message" => $validator->errors(),

            "status" => 0

        ]);

    }



    $booking_id = $request->input('booking_id'); // Get the booking_id from the request



    // Query to fetch booking completion details

    $data = DB::table('works')

                ->leftJoin('workplaces', 'workplaces.id', '=', 'works.workplace_id')

                ->leftJoin('staffs', 'staffs.id', '=', 'works.staff_id')

                ->leftJoin('payment_methods', 'payment_methods.id', '=', 'works.payment_method')

                ->leftJoin('staff_specialities', 'staff_specialities.id', '=', 'works.speciality_id')

                ->leftJoin('speciality_categories', 'speciality_categories.id', '=', 'staff_specialities.speciality_type')

                ->leftJoin('booking_statuses', 'booking_statuses.id', '=', 'works.status')

                ->select(

                    'works.id as work_id',

                    'workplaces.first_name as workplace_name',

                    'workplaces.email as email',

                    'staffs.first_name as staff_name',

                    'staffs.profile_picture',

                    'payment_methods.payment as payment_method',

                    'staff_specialities.brand as speciality_brand',

                    'staff_specialities.color',

                    'staff_specialities.speciality_name',

                    'staff_specialities.speciality_number',

                    'booking_statuses.status_name',

                    'speciality_categories.speciality_type'

                )

                ->where('works.id', $booking_id)

                ->first();



    // Return data as JSON response

    if($data) {

        return response()->json([

            "result" => $data,

            "message" => 'Booking completion details fetched successfully',

            "status" => 1

        ]);

    } else {

        return response()->json([

            "message" => 'No details found for the provided booking ID',

            "status" => 0

        ]);

    }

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

        $data = PrivacyPolicy::select('id','title','description','status')->where('status',1)->where('user_type_id',2)->get();

    }else{

        $data = PrivacyPolicy::select('id','title_ar as title','description_ar as description','status')->where('status',1)->where('user_type_id',2)->get();

    }

    $rowCount = $data->count();

    return response()->json([

        "result" => $data,

        "message" => 'Success',

        "status" => 1,

        "total_rows" => $rowCount

    ]);

}



    

    public function get_staff_settings(Request $request){

        $input = $request->all();

        $validator = Validator::make($input, [

            'staff_id' => 'required',

        ]);

        if ($validator->fails()) {

            return $this->sendError($validator->errors());

        }

        $data = DB::table('staffs')->select('staff_hiring_status','shared_booking_status')->where('id','=',$input['staff_id'])->first();

        return response()->json([

            "data" =>$data,

            "message" => 'Success',

            "status" => 1

        ]);

    }

    

    public function change_staff_settings(Request $request){

        $input = $request->all();

        $validator = Validator::make($input, [

            'id' => 'required',

            'shared_booking_status' => 'required',

        ]);

        if ($validator->fails()) {

            return $this->sendError($validator->errors());

        }

        $data = DB::table('staffs')->where('id','=',$input['id'])->update($input);

        return response()->json([

            "data" =>$data,

            "message" => 'Success',

            "status" => 1

        ]);

    }

    

    //v4

    public function staff_withdrawal_history(Request $request){

        $input = $request->all();

        $validator = Validator::make($input, [

            'id' => 'required',

            'lang' => 'required'

        ]);

        if ($validator->fails()) {

            return $this->sendError($validator->errors());

        }

        $data['wallet_amount'] = Staff::where('id',$input['id'])->value('wallet');

        if($input['lang'] == 'en'){

            $data['withdraw'] =  DB::table('staff_withdrawals')

                    ->leftjoin('statuses', 'statuses.id', '=', 'staff_withdrawals.status')

                    ->select('staff_withdrawals.*', 'statuses.name')

                    ->where('staff_withdrawals.staff_id',$input['id'])

                    ->get();

        }else{

            $data['withdraw'] =  DB::table('staff_withdrawals')

                    ->leftjoin('statuses', 'statuses.id', '=', 'staff_withdrawals.status')

                    ->select('staff_withdrawals.*', 'statuses.name_ar as name')

                    ->where('staff_withdrawals.staff_id',$input['id'])

                    ->get();

        }

        return response()->json([

            "result" => $data,

            "message" => 'Success',

            "status" => 1

        ]);

    }

    

    public function staff_withdrawal_request(Request $request){

        $input = $request->all();

        $validator = Validator::make($input, [

            'staff_id' => 'required',

            'amount' => 'required'

        ]);

        if ($validator->fails()) {

            return $this->sendError($validator->errors());

        }

        $input['status'] = 11;

        $vendor = StaffWithdrawal::create($input);

        $old_wallet = Staff::where('id',$input['staff_id'])->value('wallet');

        $new_wallet = $old_wallet - $input['amount'];

        Staff::where('id',$input['staff_id'])->update([ 'wallet' => $new_wallet ]);

        return response()->json([

            "message" => 'success',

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

    

    public function add_wallet(Request $request){

        $input = $request->all();

        $validator = Validator::make($input, [

            'id' => 'required',

            'amount' => 'required'

        ]);

        if ($validator->fails()) {

            return $this->sendError($validator->errors());

        }

        $data['staff_id'] = $input['id'];

        $data['type'] = 1;

        $data['message'] ="Added to wallet";

        $data['message_ar'] = "تمت إضافه إلى المحظة";

        $data['amount'] = $input['amount'];

        StaffWalletHistory::create($data);

        $recharge['staff_id'] = $input['id'];

        $recharge['amount'] = $input['amount'];

        StaffRecharge::create($recharge);

        $old_wallet = Staff::where('id',$input['id'])->value('wallet');

        $new_wallet = $old_wallet + $input['amount'];

        Staff::where('id',$input['id'])->update([ 'wallet' => $new_wallet ]);

        return response()->json([

            "message" => 'Success',

            "status" => 1

        ]);

    }

    

    public function add_sos_contact(Request $request)

    {

        $input = $request->all();

        $validator = Validator::make($input, [

            'staff_id' =>'required',

            'name' => 'required',

            'phone_number' => 'required|numeric|digits_between:6,20'

        ]);

        if ($validator->fails()) {

            return $this->sendError($validator->errors());

        }

        $input['status'] = 1;

        $contact = StaffSosContact::create($input);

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

            'staff_id' =>'required',

            'contact_id' => 'required'

        ]);

        if ($validator->fails()) {

            return $this->sendError($validator->errors());

        }

        StaffSosContact::where('id',$input['contact_id'])->delete();

        return response()->json([

            "message" => 'Deleted Successfully',

            "status" => 1

        ]);



    }

    

    public function sos_contact_list(Request $request)

    {

        $input = $request->all();

        $validator = Validator::make($input, [

            'staff_id' =>'required'

        ]);

        if ($validator->fails()) {

            return $this->sendError($validator->errors());

        }

        $contact = StaffSosContact::where('staff_id',$input['staff_id'])->get();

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

            'staff_id' =>'required',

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

        $staff = Staff::where('id',$input['staff_id'])->first();

        $contacts = StaffSosContact::where('staff_id',$input['staff_id'])->get();

        $work = Work::where('id',$input['booking_id'])->first();

        if($input['lang'] == 'en'){

            $location = "https://www.google.com/maps/search/?api=1&query=".$input['latitude'].",".$input['longitude'];

            $message = "Hi, this is  ".$staff->first_name."  i believe i am in danger near ".$location." . Please help me by contacting the authorities.";

            $country_code = $staff->country_code;

            if(count($contacts) > 0){

                foreach($contacts as $key => $value){

                    $this->sendSms("+977".$value->phone_number,$message);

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

            $message = "محبا .. ه ".$staff->first_name."  عد أنني في طر قر ".$location." . لرجاء معدت ن طري الاتصال باسلطا.";

            $country_code = $staff->country_code;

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

    

    public function staff_wallet(Request $request){

        $input = $request->all();

        $validator = Validator::make($input, [

            'id' => 'required',

        ]);

        if ($validator->fails()) {

            return $this->sendError($validator->errors());

        }

        $data['wallet'] = Staff::where('id',$input['id'])->value('wallet');

        

        $data['all'] = StaffWalletHistory::select('id','type','message','amount','created_at','updated_at')->where('staff_id',$input['id'])->orderBy('id', 'desc')->get();

        $data['expenses'] = StaffWalletHistory::select('id','type','message','amount','created_at','updated_at')->where('staff_id',$input['id'])->where('type',2)->orderBy('id', 'desc')->get();

        $data['receives'] = StaffWalletHistory::select('id','type','message','amount','created_at','updated_at')->where('staff_id',$input['id'])->where('type',1)->orderBy('id', 'desc')->get();

        

        return response()->json([

            "result" => $data,

            "message" => 'Success',

            "status" => 1

        ]);

    }

    

    public function speciality_type_list(Request $request)

    {

        $input = $request->all();

        $validator = Validator::make($input, [

            'lang' => 'required'

        ]);

        if ($validator->fails()) {

            return $this->sendError($validator->errors());

        }

        if($input['lang'] == 'en'){

            $data = SpecialityCategory::select('id','speciality_type','description','base_rate','price_per_km','active_icon','inactive_icon','status')->get();

        }else{

            $data = SpecialityCategory::select('id','speciality_type_ar as speciality_type','description_ar as description','base_rate','price_per_km','active_icon','inactive_icon','status')->get();

        }

        return response()->json([

            "result" => $data,

            "message" => 'Success',

            "status" => 1

        ]);

    }

    

    public function speciality_update(Request $request)

    {

        $input = $request->all();

        $validator = Validator::make($input, [

            'staff_id' => 'required',

            'speciality_type' => 'required',

            'brand' => 'required',

            'color' => 'required',

            'speciality_name' => 'required',

            'speciality_number' => 'required'

        ]);

        if ($validator->fails()) {

            return $this->sendError($validator->errors());

        }

        $input['status'] = 1;

        $staff_specialities = StaffSpeciality::create($input);

        $speciality_mode = SpecialityCategory::where('id',$input['speciality_type'])->value('speciality_mode');

    

        $factory = (new Factory)

        ->withServiceAccount(config_path().'/'.env('FIREBASE_FILE'));



        $firebase = $factory->withDatabaseUri(env('FIREBASE_DB'));



        $database = $firebase->createDatabase();

        if (is_object($staff_specialities)) {

            

            //Booking Details

            $booking['booking_status'] = 0;

            $booking['pickup_address'] = "";

            $booking['drop_address'] = "";

            $booking['static_map'] = "";

            $booking['total'] = 0;

            $booking['booking_id'] = 0;

            $booking['workplace_name'] = "";

            $booking['work_type'] = "";

            $booking['work_type_ar'] = "";

            

            //Location Details

            $geo['lat'] = 0;

            $geo['lng'] = 0;

            $geo['bearing'] = 0;

            

            $newPost = $database

            ->getReference('staffs/'.$input['speciality_type'].'/'.$input['staff_id'])

            ->update([

                'staff_id' => $input['staff_id'],

                'speciality_type' => $input['speciality_type'],

                'speciality_mode' => $speciality_mode,

                'speciality_slug' => DB::table('speciality_slugs')->where('id',SpecialityCategory::where('id',$input['speciality_type'])->value('speciality_slug'))->value('slug'),

                'staff_name' => Staff::where('id',$input['staff_id'])->value('first_name'),

                'online_status' => 0,

                'geo' => $geo,

                'booking' => $booking

            ]);

            

            $newPost = $database

            ->getReference('shared/'.$input['staff_id'])

            ->update([

                'booking_id' => 0,

                'pickup_address' => '',

                'drop_address' => '',

                'total' => 0,

                'workplace_name' => ''

            ]);



            if (is_object($staff_specialities)) {

                return response()->json([

                    "result" => $staff_specialities,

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

    }

    

    public function speciality_details(Request $request)

    {

        $input = $request->all();

        $validator = Validator::make($input, [

            'staff_id' => 'required'

        ]);

        if ($validator->fails()) {

            return $this->sendError($validator->errors());

        }

        $data = StaffSpeciality::where('staff_id',$input['staff_id'])->first();

        $staff = Staff::where('id',$input['staff_id'])->value('staff_approved_status');

        if(is_object($data)){

            $data->staff_approved_status = $staff;

        }

        if(is_object($data))

        {

            return response()->json([

                "result" => $data,

                "message" => 'Success',

                "status" => 1

            ]);

        }else{

            return response()->json([

                "message" => 'Speciality details not updated',

                "status" => 0

            ]);

        }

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

    

    public function check_phone(Request $request){

        $input = $request->all();

        $validator = Validator::make($input, [

        	'phone_with_code' => 'required',

        ]);

        if ($validator->fails()) {

            return $this->sendError($validator->errors());

        }

        $data = array();

        $staff = Staff::where('phone_with_code',$input['phone_with_code'])->first();

        if(is_object($staff)){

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

                $message = "Hi ".env('APP_NAME')." , Your OTP code is:".$data['otp'];

                $this->sendSms($input['phone_with_code'],$message);

            }

            return response()->json([

                "result" => $data,

                "message" => 'Success',

                "status" => 1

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

        $staff = Staff::where('phone_with_code',$credentials['phone_with_code'])->first();

        if (!($staff)) {

            return response()->json([

                "message" => 'Invalid phone number or password',

                "status" => 0

            ]);

        }

        if (Hash::check($credentials['password'], $staff->password)) {

            if($staff->status == 1){

                $speciality_status = StaffSpeciality::where('staff_id',$staff->id)->first();

                $speciality_document_status = DB::table('staffs')->join('staff_specialities','staff_specialities.staff_id','=','staffs.id')->where('staffs.id',$staff->id)->where('staff_specialities.speciality_certificate_status',16)->where('staff_specialities.speciality_insurance_status',16)->where('staff_specialities.speciality_image_status',16)->where('staff_specialities.speciality_dbs_status',16)->where('staff_specialities.speciality_vaccine_status',16)->where('staffs.id_proof_status',16)->count();

              //  if($staff->id_proof_status && is_object($speciality_status) && $speciality_document_status){

                if ($staff && $staff->id_proof_status && is_object($speciality_status) && $speciality_document_status) {



                    Staff::where('id', $staff->id)->update([ 'fcm_token' => $input['fcm_token']]);

                    $staff->speciality_type = $speciality_status->speciality_type;

                    $staff->speciality_id = $speciality_status->id;

                    return response()->json([

                        "result" => $staff,

                        "message" => 'Success',

                        "status" => 1

                    ]);   

                }else{

                    Staff::where('id', $staff->id)->update([ 'fcm_token' => $input['fcm_token']]);

                    $staff->speciality_type = 0;

                    $staff->speciality_id = 0;

                    return response()->json([

                        "result" => $staff,

                        "message" => 'Success',

                        "status" => 1

                    ]); 

                }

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

    

        public function register(Request $request)

    {

        $input = $request->all();

        $validator = Validator::make($input, [

            'first_name' => 'required',

            'last_name' => 'required',

            'country_code' => 'required',

            'phone_with_code' => 'required',

            'phone_number' => 'required|numeric|digits_between:6,20|unique:staffs,phone_number',

            'email' => 'required|email|regex:/^[a-zA-Z]{1}/|unique:staffs,email',

            'password' => 'required',

            'date_of_birth' => 'required',

            'licence_number' =>  'required|numeric|digits_between:3,20|unique:staffs,phone_number',

            'fcm_token' => 'required',

        ]);

        if ($validator->fails()) {

            return $this->sendError($validator->errors());

        }

        $options = [

            'cost' => 12,

        ];

        $input['date_of_birth'] = date('Y-m-d', strtotime($input['date_of_birth']));

        $input['password'] = password_hash($input["password"], PASSWORD_DEFAULT, $options);

        $input['status'] = 1;

        if(@$input['referral_code']){

            $refered_by = $input['referral_code'];

            $referrel_id = Staff::where('referral_code',$refered_by)->value('id');

            if($referrel_id){

                $input['refered_by'] = $refered_by;

            }

        }else{

            $refered_by = '';

            $referrel_id = '';

            $input['refered_by'] = '';

        }

        $staff = Staff::create($input);

        if(is_object($staff)) {

            if($refered_by != '' && $referrel_id){

                /* We're not adding the referral amount at this point, so commented these lines

                $referral_amount = AppSetting::where('id',1)->value('staff_referral_amount');

                $existing_wallet_amount = Staff::where('referral_code',$refered_by)->value('wallet');

                $wallet = $existing_wallet_amount + $referral_amount;

                Staff::where('referral_code',$refered_by)->update(['wallet' => $wallet]);

                $content = "Referral Bonus";

                StaffWalletHistory::create([ 'staff_id' => $referrel_id, 'type' => 3, 'message' => $content, 'amount' => $referral_amount]);

                */

    

                // Just update who this staff was referred by

                Staff::where('id',$staff->id)->update(['refered_by' => $referrel_id]);

            }

            $staff->referral_code = 'DEN'.str_pad($staff->id,5,"0",STR_PAD_LEFT);

            Staff::where('id',$staff->id)->update(['referral_code' => $staff->referral_code]);

            return response()->json([

                "result" => $staff,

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

    

    public function forgot_password(Request $request){

        $input = $request->all();

        $validator = Validator::make($input, [

        	'phone_with_code' => 'required',

        ]);

        if ($validator->fails()) {

            return $this->sendError($validator->errors());

        }

        $staff = Staff::where('phone_with_code',$input['phone_with_code'])->first();

        $data['id'] = $staff->id;

        if(is_object($staff)){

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

        if (Staff::where('id', $input['id'])->update([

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

        if(Staff::where('id',$input['id'])->update($input)){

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



    

    public function change_online_status(Request $request){

        $input = $request->all();

        $validator = Validator::make($input, [

            'id' => 'required',

            'online_status' => 'required'

        ]);

        if ($validator->fails()) {

            return $this->sendError($validator->errors());

        }

        $staff = Staff::where('id',$input['id'])->first();

        $speciality_status = StaffSpeciality::where('staff_id',$staff->id)->first();

        $speciality_document_status = DB::table('staffs')->join('staff_specialities','staff_specialities.staff_id','=','staffs.id')->where('staffs.id',$staff->id)->where('staff_specialities.speciality_certificate_status',16)->where('staff_specialities.speciality_insurance_status',16)->where('staff_specialities.speciality_image_status',16)->where('staff_specialities.speciality_dbs_status',16)->where('staff_specialities.speciality_vaccine_status',16)->where('staffs.id_proof_status',16)->count();

        if($staff->id_proof_status && is_object($speciality_status) && $speciality_document_status){

            Staff::where('id',$input['id'])->update([ 'online_status' => $input['online_status']]);

            $staff = Staff::where('id',$input['id'])->first();

            

            $factory = (new Factory)

            ->withServiceAccount(config_path().'/'.env('FIREBASE_FILE'));

            $firebase = $factory->withDatabaseUri(env('FIREBASE_DB'));



            $database = $firebase->createDatabase();

            $newPost = $database

            ->getReference('/staffs/'.$speciality_status->speciality_type.'/'.$staff->id)

            ->update([

                'online_status' => (int) $input['online_status']

            ]);

            

            return response()->json([

                "message" => 'Success',

                "status" => 1

            ]);

        }else{

            Staff::where('id',$input['id'])->update([ 'online_status' => $input['online_status']]);

            if(!is_object($speciality_status)){

                return response()->json([

                    "result" => $staff,

                    "message" => 'Speciality details need to update',

                    "status" => 2

                ]);

            }else{

                return response()->json([

                    "result" => $staff,

                    "message" => 'Speciality documents need to update',

                    "status" => 3

                ]);

            }

        }

    }

    

    public function staff_dashboard(Request $request){

        $input = $request->all();

        $validator = Validator::make($input, [

            'id' => 'required',

        ]);

        if ($validator->fails()) {

            return $this->sendError($validator->errors());

        }

        $today_earnings = StaffEarning::where('staff_id',$input['id'])->whereDay('created_at', now()->day)->sum("amount");

        $result['today_earnings'] = number_format((float)$today_earnings, 2, '.', '');

        $result['today_bookings'] = Work::where('staff_id',$input['id'])->where('status','!=', '6')->where('status','!=', '7')->whereDay('created_at', now()->day)->count();

        $result['today_completed_bookings'] = Work::where('staff_id',$input['id'])->where('status',5)->whereDay('updated_at', now()->day)->count();

        $result['online_status'] = Staff::where('id',$input['id'])->value('online_status');

        $result['pending_hire_bookings'] = DB::table('staff_hiring_requests')->where('staff_id',$input['id'])->where('status',1)->count();

        $result['wallet'] = Staff::where('id',$input['id'])->value('wallet');

        $result['booking_id'] = Work::where('staff_id',$input['id'])->whereIn('status',[1,2,3,4])->value('id');

        if(!$result['booking_id']){

            $result['booking_id'] = 0;

            $result['work_type'] = 0;

        }else{

            $result['work_type'] = Work::where('id',$result['booking_id'])->value('work_type');

        }

        $speciality_details = StaffSpeciality::where('staff_id',$input['id'])->first();

        $staff = Staff::where('id',$input['id'])->first();

        $speciality_document_status = DB::table('staffs')->join('staff_specialities','staff_specialities.staff_id','=','staffs.id')->where('staffs.id',$staff->id)->where('staff_specialities.speciality_certificate_status',16)->where('staff_specialities.speciality_insurance_status',16)->where('staff_specialities.speciality_image_status',16)->where('staff_specialities.speciality_dbs_status',16)->where('staff_specialities.speciality_vaccine_status',16)->where('staffs.id_proof_status',16)->count();

        if($staff->id_proof_status && is_object($speciality_details) && $speciality_document_status){

            $result['sync_status'] = 1;

            $result['speciality_type'] = $speciality_details->speciality_type;

            $result['speciality_id'] = $speciality_details->id;

        }else{

            if(!is_object($speciality_details)){

                $result['sync_status'] = 2;

                $result['speciality_type'] = 0;

                $result['speciality_id'] = 0;

            }else{

                $result['sync_status'] = 3;

                $result['speciality_type'] = $speciality_details->speciality_type;

                $result['speciality_id'] = $speciality_details->id;

            }

        }

        if($result){

            return response()->json([

                "result" => $result,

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

    

    public function get_documents(Request $request){

        $input = $request->all();

        $validator = Validator::make($input, [

            'staff_id' => 'required',

            'lang' => 'required'

        ]);

        if ($validator->fails()) {

            return $this->sendError($validator->errors());

        }

        $data = [];

        $staff_details = Staff::where('id',$input['staff_id'])->first();

        $speciality_details = StaffSpeciality::where('staff_id',$input['staff_id'])->first();

        $data[0]['path'] = $staff_details->id_proof;

        $data[0]['document_name'] = 'id_proof';

        $data[0]['status'] = $staff_details->id_proof_status;

        $data[1]['path'] = $speciality_details->speciality_image;

        $data[1]['document_name'] = 'speciality_image';

        $data[1]['status'] = $speciality_details->speciality_image_status;

        $data[2]['path'] = $speciality_details->speciality_certificate;

        $data[2]['document_name'] = 'speciality_certificate';

        $data[2]['status'] = $speciality_details->speciality_certificate_status;

        $data[3]['path'] = $speciality_details->speciality_insurance;

        $data[3]['document_name'] = 'speciality_insurance';

        $data[3]['status'] = $speciality_details->speciality_insurance_status;



        $data[4]['path'] = $speciality_details->speciality_dbs;

        $data[4]['document_name'] = 'speciality_dbs';

        $data[4]['status'] = $speciality_details->speciality_dbs_status;



        $data[5]['path'] = $speciality_details->speciality_vaccine;

        $data[5]['document_name'] = 'speciality_vaccine';

        $data[5]['status'] = $speciality_details->speciality_vaccine_status;





        if($input['lang'] == 'en'){

            $data[0]['status_name'] = Status::where('id',$staff_details->id_proof_status)->value('name');

            $data[1]['status_name'] = Status::where('id',$speciality_details->speciality_image_status)->value('name');

            $data[2]['status_name'] = Status::where('id',$speciality_details->speciality_certificate_status)->value('name');

            $data[3]['status_name'] = Status::where('id',$speciality_details->speciality_insurance_status)->value('name');

            $data[4]['status_name'] = Status::where('id',$speciality_details->speciality_dbs_status)->value('name');

            $data[5]['status_name'] = Status::where('id',$speciality_details->speciality_vaccine_status)->value('name');

        }else{

            $data[0]['status_name'] = Status::where('id',$staff_details->id_proof_status)->value('name_ar');

            $data[1]['status_name'] = Status::where('id',$speciality_details->speciality_image_status)->value('name_ar');

            $data[2]['status_name'] = Status::where('id',$speciality_details->speciality_certificate_status)->value('name_ar');

            $data[3]['status_name'] = Status::where('id',$speciality_details->speciality_insurance_status)->value('name_ar');

            $data[4]['status_name'] = Status::where('id',$speciality_details->speciality_dbs_status)->value('name_ar');

            $data[5]['status_name'] = Status::where('id',$speciality_details->speciality_vaccine_status)->value('name_ar');

        }

        $result['documents'] = $data;

        $result['details']['speciality_id'] = $speciality_details->id;

        return response()->json([

            "result" => $result,

            "message" => 'Success',

            "status" => 1

        ]);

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

            $input['update_field'] => $input['update_value'], $input['status_field'] => 15

        ]);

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

        $data['app_version'] = $about_us['staff_app_version'];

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

    

    public function get_profile(Request $request)

    {

        $input = $request->all();

        $validator = Validator::make($input, [

            'staff_id' => 'required'

        ]);

        if ($validator->fails()) {

            return $this->sendError($validator->errors());

        }

        $result = Staff::where('id',$input['staff_id'])->first();

        if (is_object($result)) {

            return response()->json([

                "result" => $result,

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

            $data = Faq::select('id','question','answer','status')->where('status',1)->where('user_type_id',2)->get();

        }else{

            $data = Faq::select('id','question_ar as question','answer_ar as answer','status')->where('status',2)->where('user_type_id',1)->get();

        }

        return response()->json([

            "result" => $data,

            "message" => 'Success',

            "status" => 1

        ]);

    }

    

    public function get_workplace_notification_messages(Request $request)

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

            $data = NotificationMessage::select('id','title','message','status','created_at')->where('status',1)->where('type',2)->orderBy('id', 'DESC')->get();

        }else{

            $data = NotificationMessage::select('id','title_ar as title','message_ar as message','status','created_at')->where('status',1)->where('type',2)->orderBy('id', 'DESC')->get();

        }

        return response()->json([

            "result" => $data,

            "count" => count($data),

            "message" => 'Success',

            "status" => 1

        ]);

    }

    

    public function get_bank_kyc_details(Request $request){

        $input = $request->all();

        $kyc_details = StaffBankKycDetail::where('staff_id', $input['staff_id'])->first();

        if(is_object($kyc_details)){

            return response()->json([

                "result" => $kyc_details,

                "message" => 'Success',

                "status" => 1

            ]);

        }else{

            return response()->json([

                "message" => 'Still not updated',

                "status" => 0

            ]);

        }

        

    }

    

    public function bank_kyc_update(Request $request)

    {

        $input = $request->all();

        $validator = Validator::make($input, [

            'staff_id' => 'required'

        ]);

        if ($validator->fails()) {

            return $this->sendError($validator->errors());

        }

        $is_details_exist = StaffBankKycDetail::where('staff_id', $input['staff_id'])->first();

        if(is_object($is_details_exist)){

            $update = StaffBankKycDetail::where('staff_id', $input['staff_id'])->update($input);  

        }else{

             $update =  StaffBankKycDetail::create($input);   

        }

        if ($update) {

            return response()->json([

                "result" => StaffBankKycDetail::select('id','staff_id', 'bank_name', 'bank_account_number','sort_code','aadhar_number','pan_number')->where('staff_id', $input['staff_id'])->first(),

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

    

public function profile_image_upload(Request $request){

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

        // Retrieve the base upload path from the .env file

        $baseUploadPath = env('UPLOAD_PATH', public_path('uploads'));

        $destinationPath = $baseUploadPath.'/staffs'; // Assuming the images go into 'staffs' subdirectory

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



    

    public function sendError($message) {

        $message = $message->all();

        $response['error'] = "validation_error";

        $response['message'] = implode('',$message);

        $response['status'] = "0";

        return response()->json($response, 200);

    } 



}

