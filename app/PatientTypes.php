<?php



namespace App;



use Illuminate\Database\Eloquent\Model;



class PatientTypes extends Model

{

     protected $fillable = [

        'id','category','specific_task','caregiver','nurse'

    ];

}


