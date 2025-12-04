<?php



namespace App;



use Illuminate\Database\Eloquent\Model;



class StaffBankKycDetail extends Model

{

     protected $fillable = [

        'id','staff_id','bank_name','bank_account_number','sort_code','aadhar_number','pan_number','status','created_at','updated_at'

    ];

}

