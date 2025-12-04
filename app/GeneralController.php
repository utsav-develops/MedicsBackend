<?php

namespace App\Admin\Controllers;
use App\SpecialityType;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Encore\Admin\Controllers\ModelForm;

class GeneralController extends Controller
{
    use ModelForm;

    public function SpecialityTypes()
    {
        return SpecialityType::where('speciality_category_id', $_GET['q'])->get(['id', DB::raw('type')]);
    }
}
