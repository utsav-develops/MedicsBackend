<?php



namespace App;



use Illuminate\Database\Eloquent\Model;



class Work extends Model

{

     protected $fillable = [

        'id','work_id','workplace_id','booking_type','staff_id','pickup_date','start_time','end_time','pickup_address','pickup_lat','pickup_lng','drop_address','drop_lat','drop_lng','distance','speciality_id','payment_method','total','sub_total','discount','tax','promo_code','otp','ratings','status','created_at','updated_at','actual_pickup_address','actual_pickup_lat','actual_pickup_lng','actual_drop_address','actual_drop_lat','actual_drop_lng','speciality_type','work_type','package_id','work_sub_type','is_multiple_drops','workplace_rating','tip','zone','static_map','is_subscription_work','surge'

    ];
    
    // Mutator to ensure start_time is stored in datetime format
    public function setStartTimeAttribute($value)
    {
        $this->attributes['start_time'] = date('Y-m-d H:i:s', strtotime($value));
    }

}

