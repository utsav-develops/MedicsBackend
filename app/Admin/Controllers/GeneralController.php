<?php

namespace App\Admin\Controllers;
use App\SpecialityCategory;
use App\Staff;
use App\LuckyOffer;
use App\InstantOffer;
use App\Models\Zone;
use App\ComplaintCategory;
use App\ComplaintSubCategory;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Encore\Admin\Controllers\ModelForm;

class GeneralController extends Controller
{
    use ModelForm;

    public function GetSpecialityCategory()
    {
        $country_id = Staff::where('id',$_GET['q'])->value('country_id');
        return SpecialityCategory::where('country_id', $country_id)->get(['id', DB::raw('speciality_type')]);
    }
    
    public function GetStaffs()
    {
        return Staff::where('status', 1)->where('country_id', $_GET['q'])->get(['id', DB::raw('first_name')]);
    }
    
    public function GetComplaintCategory()
    {
        return ComplaintCategory::where('country_id', $_GET['q'])->get(['id', DB::raw('complaint_category_name')]);
    }
    
    public function GetComplaintSubCategory()
    {
        return ComplaintSubCategory::where('complaint_category', $_GET['q'])->get(['id', DB::raw('complaint_sub_category_name')]);
    }
    
    public function GetZones()
    {
        return Zone::where('country_id', $_GET['q'])->get(['id', DB::raw('name')]);
    }
    
    public function GetSpecialityType()
    {
        return SpecialityCategory::where('country_id', $_GET['q'])->where('speciality_mode', 18)->get(['id', DB::raw('speciality_type')]);
    }
    public function GetDeliverySpecialityType()
    {
        return SpecialityCategory::where('country_id', $_GET['q'])->where('speciality_mode', 19)->get(['id', DB::raw('speciality_type')]);
    }
    
    public function getOffers()
    {
        if($_GET['q'] == 1){
        return InstantOffer::get(['id', DB::raw('offer_name')]);
        }else if($_GET['q'] == 2){
        return LuckyOffer::get(['id', DB::raw('offer_name')]);
        }
        
    }
}
