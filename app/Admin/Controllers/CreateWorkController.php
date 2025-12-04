<?php

namespace App\Admin\Controllers;

use App\Models\DispatchWork;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\MessageBag;
use App\Workplace;
use App\Staff;
use App\Models\Zone;
use App\WorkRequest;
use App\WorkSetting;
use App\PromoCode;
use DateTime;
use DateTimeZone;
use App\StaffSpeciality;
use App\SpecialityCategory;
use App\PaymentMethod;
use App\BookingStatus;
use Encore\Admin\Controllers\AdminController;
use Kreait\Firebase\Factory;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Kreait\Firebase\Messaging\AndroidConfig;
use Kreait\Firebase\Messaging\ApnsConfig;
use Kreait\Firebase\Messaging\CloudMessage;

use Encore\Admin\Show;
use Illuminate\Support\Facades\DB;
class CreateWorkController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Create Work';
    

    /**
     * Make a grid builder.
     *
     * @return Grid
     */ 
    protected function grid()
    {
        $grid = new Grid(new DispatchWork());
        $grid->model()->orderBy('id','desc');

        $grid->column('id', __('Id'));
        $grid->column('workplace_name', __('Patient Name'));
        $grid->column('workplace_phone', __('Patient Phone'));
        $grid->column('pickup_address', __('Patient Address'));
        $grid->column('drop_address', __('Drop  address'));
        $grid->column('pickup_lat', __('Pickup  latitude'));
        $grid->column('pickup_lng', __('Pickup  longitute'));
        $grid->column('drop_lat', __('Drop  latitude'));
        $grid->column('drop_lng', __('Drop  longitute'));
       
        $grid->disableActions();
        $grid->disableRowSelector();
        $grid->disableCreateButton();
        $grid->disableExport();
       
        $grid->filter(function ($filter) {
            $filter->disableIdFilter();
            $filter->equal('workplace_phone', 'Patient Phone');
        });

        return $grid;
    }

    public function getStaffs($speciality_type, $userId)
    {
        // Initialize Firebase with the service account and database URI
        $factory = (new Factory)->withServiceAccount(config_path() . '/' . env('FIREBASE_FILE'));
        $firebase = $factory->withDatabaseUri(env('FIREBASE_DB'));
        $database = $firebase->createDatabase();
    
        // Fetch staff data from Firebase
        $staffs_fire = $database->getReference('staffs/' . $speciality_type)
                                ->getSnapshot()->getValue();
    
        $available_staffs = [];
    
        // Filter available staff based on online status and booking status
        if ($staffs_fire) {
            foreach ($staffs_fire as $key => $value) {
                if (isset($value['online_status']) && $value['online_status'] == 1 
                    && isset($value['booking']['booking_status']) && $value['booking']['booking_status'] == 0) {
                    $available_staffs[] = $value['staff_id'];
                }
            }
        }
    
        // Fetch staff details from the database based on availability and user role
        if ($userId == 1) {
            // If user is admin, get all available staff
            $staffs = Staff::whereIn('id', $available_staffs)->get(['first_name', 'id', 'date_of_birth']);
        } else {
            // If user is not admin, get staff for specific branch
            $branch_id = DB::table('branches')->where('admin_id', $userId)->value('id');
            $staffs = Staff::whereIn('id', $available_staffs)->where('branch_id', $branch_id)->get(['first_name', 'id', 'date_of_birth']);
        }
    
        // Format the staff data for JSON response
        $staffs_formatted = $staffs->map(function ($staff) {
            return [
                'id' => $staff->id,
                'name' => $staff->first_name . ' (' . $staff->date_of_birth . ')',
            ];
        });
    
        return response()->json($staffs_formatted);
    }


    public function getPackages($speciality_type)
    {
        // Fetch the rental rate IDs based on the speciality type
        $rental_rate_ids = DB::table('rental_rate_management')
                            ->where('speciality_type', $speciality_type)
                            ->pluck('id');

        // Fetch the package IDs based on the rental rate IDs
        $package_ids = DB::table('rental_rate_management')
                        ->whereIn('id', $rental_rate_ids)
                        ->pluck('package_id');

        // Fetch the package details based on the package IDs
        $packages = DB::table('packages')
                    ->whereIn('id', $package_ids)
                    ->get(['id', 'package_name', 'hours']);

        // Fetch the price per hour based on the rental rate IDs
        $prices_per_hour = DB::table('rental_rate_management')
                            ->whereIn('id', $rental_rate_ids)
                            ->pluck('price_per_hour', 'id');

        // Prepare the response data
        $response = [];
        foreach ($packages as $package) {
            $rental_rate_id = $rental_rate_ids->first(); // Assuming there is a single rental rate ID
            $price_per_hour = $prices_per_hour[$rental_rate_id] ?? 0;
            $total_price = $package->hours * $price_per_hour;

            $response[] = [
                'id' => $package->id,
                'name' => $package->package_name,
                'hours' => $package->hours,
                'price_per_hour' => $price_per_hour,
                'total_price' => $total_price
            ];
        }

        return response()->json($response);
    }

    
    
    /**
     * Make a form builder.
     *
     * @return Form
     */
    protected function form()
    {
        
        $form = new Form(new DispatchWork());
        $specialities = SpecialityCategory::where('speciality_mode',18)->pluck('speciality_type', 'id');         
        $form->text('workplace_name', __('Patient Name'))->rules('required|max:150');
        $form->text('workplace_phone', __('Patient Phone'))->rules(function ($form) {
                return 'numeric|digits_between:6,20|required';
        })->help('Enter phone number without country code');
        $form->select('speciality_type', __('Care Type'))->options($specialities)->rules('required');
        $form->select('staff_id', __('Online Nurses'))->rules('required');
        $form->select('package_id', __('Packages'))->rules('required');
        $form->latlong('pickup_lat', 'pickup_lng', 'Patient Address')->default(['lat' => 27.7065, 'lng' => 85.3430])->rules('required');
        // $form->latlong('drop_lat', 'drop_lng', 'Drop Address')->default(['lat' => 50.8229, 'lng' => 0.1363])->rules('required');

        $form->hidden('drop_lat')->default(28.7065)->rules('required');
        $form->hidden('drop_lng')->default(86.3430)->rules('required');

        $form->html('<div id="total-price" style="font-weight: bold; margin-top: 10px;">Total Price: Rs 0.00</div>');

        

        $script_pkg = <<<SCRIPT
        $(document).ready(function() {
            $('select[name="speciality_type"]').on('change', function() {
                var specialityType = $(this).val();
                if (specialityType) {
                    $.ajax({
                        url: '/admin/get-rate-id/' + specialityType,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            var packageSelect = $('select[name="package_id"]');
                            packageSelect.empty();
                            packageSelect.append('<option value="">Select Package</option>'); // Add default option
                            $.each(data, function(index, package) {
                                packageSelect.append('<option value="'+ package.id +'" data-total-price="'+ package.total_price +'">'+ package.name + ' - Rs ' + package.total_price +'</option>');
                            });

                            // Reset the total price display
                            $('#total-price').text('Total Price: Rs 0.00');
                        },
                        error: function() {
                            console.error('Error fetching package IDs and names.');
                        }
                    });
                } else {
                    $('select[name="package_id"]').empty();
                    $('#total-price').text('Total Price: Rs 0.00'); // Reset the total price display
                }
            });

            // Handle package selection change to display the total price
            $('select[name="package_id"]').on('change', function() {
                var selectedOption = $(this).find('option:selected');
                var totalPrice = selectedOption.data('total-price') || 0;
                $('#total-price').text('Total Price: Rs ' + totalPrice.toFixed(2));
            });
        });
        SCRIPT;
    
        // Add the script to the form
        $form->html('<script>'.$script_pkg.'</script>');
        
        $form->saved(function (Form $form) {
            $data = $this->get_distance($form->model()->pickup_lat,$form->model()->pickup_lng,$form->model()->drop_lat,$form->model()->drop_lng);
            $data['pickup_lat'] = $form->model()->pickup_lat;
            $data['pickup_lng'] = $form->model()->pickup_lng;
            $data['drop_lat'] = $form->model()->drop_lat;
            $data['drop_lng'] = $form->model()->drop_lng;
            $data['workplace_name'] = $form->model()->workplace_name;
            $data['phone_number'] = $form->model()->workplace_phone;
            $data['speciality_type'] = $form->model()->speciality_type;
            $data['package_id'] = $form->model()->package_id;
            $data['staff_id'] = $form->model()->staff_id;
            $data['promo'] = 0;
            $this->update_dispatch_booking($data);
            $success = new MessageBag([
                'title'   => 'Created',
                'message' => 'Booking successfully created!',
            ]);
        
            return back()->with(compact('success'));
        });
        $form->tools(function (Form\Tools $tools) {
            $tools->disableDelete(); 
            $tools->disableView();
            $tools->disableList();
        });
        $form->footer(function ($footer) {
            $footer->disableViewCheck();
            $footer->disableEditingCheck();
            $footer->disableCreatingCheck();
        });

        $userid = Auth::id();

         // Add JavaScript for dynamic staff selection
         $script = <<<SCRIPT
         $(document).ready(function() {
             $('select[name="speciality_type"]').on('change', function() {
                 var specialityType = $(this).val();
                 if (specialityType) {
                     $.ajax({
                         url: '/admin/get-staffs/' + specialityType + '/' + {$userid} ,
                         type: 'GET',
                         dataType: 'json',
                         success: function(data) {
                             var staffSelect = $('select[name="staff_id"]');
                             staffSelect.empty();
                             $.each(data, function(index, staff) {
                                staffSelect.append('<option value="'+ staff.id +'">'+ staff.name +'</option>');
                             });
                         }
                     });
                 } else {
                     $('select[name="staff_id"]').empty();
                 }
             });
         });
         SCRIPT;
 
         // Add the script to the form
         \Encore\Admin\Facades\Admin::script($script);

        return $form;
    }

    
    public function update_dispatch_booking($input){

        $workplace = Workplace::where('phone_number',$input['phone_number'])->first();
        $app_setting = DB::table('app_settings')->first();
    
        if(!is_object($workplace)){
            $workplace['first_name'] = $input['workplace_name'];
            $workplace['phone_number'] = $input['phone_number'];
            $workplace['country_code'] = $app_setting->phone_code;
            $workplace['phone_with_code'] = $app_setting->phone_code.$input['phone_number'];
            $workplace['status'] = 1;
            Workplace::create($workplace);
            $workplace = Workplace::where('phone_number',$input['phone_number'])->first();
        }
        
        $data['km'] = $input['km'];
        $data['speciality_type'] = $input['speciality_type'];
        $data['package_id'] = $input['package_id'];
        $data['staff_id'] = $input['staff_id'];
        $data['workplace_id'] = $workplace->id;
        $data['booking_type'] = 2;
        $data['promo'] = 0;
        $data['pickup_address'] = $input['pickup_address'];
        $data['pickup_lat'] = $input['pickup_lat'];
        $data['pickup_lng'] = $input['pickup_lng'];
        $data['drop_address'] = $input['drop_address'];
        $data['drop_lat'] = $input['drop_lat'];
        $data['drop_lng'] = $input['drop_lng'];
        
        
        $url = 'https://maps.googleapis.com/maps/api/staticmap?center='.$input['pickup_lat'].','.$input['pickup_lng'].'&zoom=16&size=600x300&maptype=roadmap&markers=color:red%7Clabel:L%7C'.$input['pickup_lat'].','.$input['pickup_lng'].'&key='.env('MAP_KEY');
        $img = 'work_request_static_map/'.md5(time()).'.png';
        file_put_contents('uploads/'.$img, file_get_contents($url));
        

        $hour = DB::table('packages')->where('id', $input['package_id'])->pluck('hours')->first();

        $rates = $this->calculate_rental_rate($input['speciality_type'],$input['package_id'], $hour ,$data['promo'],0,0);

        $userid = Auth::id();
        $zone_id = DB::table('branches')->where('admin_id', $userid)->pluck('zone_id')->first();
        
        $booking_request = $data;
        $booking_request['distance'] = $hour;
        $booking_request['zone'] = $this->get_zone($data['pickup_lat'],$data['pickup_lng']);
        unset($booking_request['km']);
        $booking_request['total'] = $rates['total_rate'];
        $booking_request['sub_total'] = $rates['rate'];
        $booking_request['discount'] = $rates['discount'];
        $booking_request['tax'] = $rates['tax'];
        $booking_request['work_type'] = 2;
        $booking_request['status'] = 1;
        $booking_request['booking_type'] = 1;
        $booking_request['package_id'] = $input['package_id'];
        $booking_request['static_map'] = $img;
        $booking_request['drop_address'] = 'null';
        $current_date = $this->get_date();
        $booking_request['pickup_date'] = date("Y/m/d H:i:s", strtotime($current_date."+30 minutes"));
        $booking_request['pickup_address'] = $this->getAddressFromLatLng($data['pickup_lat'], $data['pickup_lng']);

        // $admin_commission_percent = WorkSetting::value('admin_commission');
        // $total = number_format((float)$rates['total_rate'], 2, '.', '');
        // $admin_commission = ($admin_commission_percent / 100) * $total;
        // $admin_commission = number_format((float)$admin_commission, 2, '.', '');
        // $vendor_commission = $total - $admin_commission;
        // $vendor_commission = number_format((float)$vendor_commission, 2, '.', '');
        
        $id = WorkRequest::create($booking_request)->id;
        WorkRequest::where('id',$id)->update([
            "collection_amount" => $rates['total_rate']
        ]);

        $factory = (new Factory)
        ->withServiceAccount(config_path().'/'.env('FIREBASE_FILE'));

        $firebase = $factory->withDatabaseUri(env('FIREBASE_DB'));

        $database = $firebase->createDatabase();

        $newPost = $database
        ->getReference('workplaces/'.$data['workplace_id'])
        ->update([
            'booking_id' => 0,
            'booking_status' => 0,
            'is_searching' => 1
        ]);

        $timestamp = new DateTime();
        $minutes = (int) $timestamp->format('i');
        $seconds = (int) $timestamp->format('s');
        $totalseconds = $minutes * 60 + $seconds;

        $newPost = $database
        ->getReference('staffs/'.$input['speciality_type'].'/'.$input['staff_id'].'/booking')
        ->update([
            'booking_id' => $id,
            'booking_status' => 1,
            'work_type' => '',
            'current_time' => $totalseconds,
            
        ]);

        $fcm_token = $database->getReference('staffs/'.$input['speciality_type'].'/'.$input['staff_id'].'/booking/fcm')->getSnapshot()->getValue();

        if ($fcm_token != "" && $fcm_token != "123456") {
            $this->send_fcm("Instant", "A client needs your care immediately. Respond within 30 seconds to confirm!", $fcm_token);
        }

        
    }
    public function send_fcm($title, $description, $token) {
        $factory = (new Factory)->withServiceAccount(config_path().'/'.env('FIREBASE_FILE'));
        $messaging = $factory->createMessaging();
    
        // Create a message with common fields
        $message = CloudMessage::withTarget('token', $token)
            ->withNotification([
                'title' => $title,
                'body' => $description,
            ])
            ->withData([
                // Add custom data here if needed
            ]);
    
        // Android-specific configuration
        $androidConfig = AndroidConfig::fromArray([
            'ttl' => '3600s',
            'priority' => 'normal',
            'notification' => [
                'title' => $title,
                'body' => $description,
                'icon' => '', // Add your icon URL or path here
                'color' => '', // Add your color code here
            ],
        ]);
    
        // iOS-specific configuration
        $apnsConfig = ApnsConfig::fromArray([
            'headers' => [
                'apns-priority' => '10', // Set the priority to 10 for high priority
            ],
            'payload' => [
                'aps' => [
                    'alert' => [
                        'title' => $title,
                        'body' => $description,
                    ],
                    'sound' => 'default', // Set the sound to default
                ],
            ],
        ]);
    
        // Attach platform-specific configurations to the message
        $message = $message
            ->withAndroidConfig($androidConfig)
            ->withApnsConfig($apnsConfig);
    
        // Send the message
        $messaging->send($message);
    }

    public function getAddressFromLatLng($lat, $lng) {
        $apiKey = env('MAP_KEY'); // Your Google Maps API Key
        $url = 'https://maps.googleapis.com/maps/api/geocode/json?latlng=' . $lat . ',' . $lng . '&key=' . $apiKey;
    
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    
        $response = curl_exec($ch);
        $err = curl_error($ch);
        curl_close($ch);
    
        if ($err) {
            return 'Error: ' . $err;
        }
    
        $result = json_decode($response, true);
    
        if ($result['status'] == 'OK') {
            return $result['results'][0]['formatted_address'];
        } else {
            return 'No address found';
        }
    }
    
    
    public function get_distance($pickup_lat, $pickup_lng, $drop_lat, $drop_lng){
        $url= 'https://maps.googleapis.com/maps/api/directions/json?origin='.$pickup_lat.','.$pickup_lng.'&destination='.$drop_lat.','.$drop_lng.'&key='.env('MAP_KEY');
        $data = [];
        
         $ch = curl_init();
         curl_setopt($ch, CURLOPT_URL, $url);
         curl_setopt($ch, CURLOPT_POST, 0);
         curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    
         $response = curl_exec ($ch);
         $err = curl_error($ch); 
         curl_close ($ch);
         $result = json_decode($response);
         if(@$result->routes[0]->legs[0]->distance->text){
             
             $distance = str_replace(" km","",$result->routes[0]->legs[0]->distance->text);
             $distance = str_replace(" m","",$distance);
             $data['pickup_address'] = $result->routes[0]->legs[0]->start_address;
             $data['drop_address'] = $result->routes[0]->legs[0]->end_address;
             $data['km'] = $distance;
             return $data;
         }else{
             $data['pickup_address'] = '';
             $data['drop_address'] = '';
             $data['km'] = 0;
             return $data;
         }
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

    
    public function get_zone($lat,$lng){
        $zone = $this->find_in_polygon($lat,$lng);
        return $zone;
    }
    
    public function find_in_polygon($longitude_x,$latitude_y){
        $id = 1;
        $all_locations = Zone::all();
        foreach($all_locations as $key => $value){
            if($value->polygon){
                $polygon = explode(";",$value->polygon);
                $vertices_x = [];
                $vertices_y = [];
                foreach($polygon as $key => $value1){
                   $value1 = explode(",",$value1);
                   if(@$value1[1]){
                    $vertices_x[$key] = floatval($value1[0]);
                    $vertices_y[$key] = floatval($value1[1]);
                   }
                }

                $points_polygon = count($vertices_x); 

                if ($this->is_in_polygon($points_polygon, $vertices_x, $vertices_y, $longitude_x, $latitude_y)){
                  return $value->id;
                } 
            }
            
        }
        return 0;
    }

    public function is_in_polygon($points_polygon, $vertices_x, $vertices_y, $longitude_x, $latitude_y)
    {
      $i = $j = $c = 0;
      for ($i = 0, $j = $points_polygon-1 ; $i < $points_polygon; $j = $i++) {
        if ( (($vertices_y[$i] > $latitude_y != ($vertices_y[$j] > $latitude_y)) &&
        ($longitude_x < ($vertices_x[$j] - $vertices_x[$i]) * ($latitude_y - $vertices_y[$i]) / ($vertices_y[$j] - $vertices_y[$i]) + $vertices_x[$i]) ) ) 
            $c = !$c;
      }

      return $c;
    }
    
    public function get_date(){
        $date = new DateTime();
        return $date->format('Y-m-d H:i:s');
    }
}
