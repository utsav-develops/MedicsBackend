<?php

namespace App\Admin\Controllers;

use App\Staff;
use App\StaffSpeciality;
use App\AppSetting;
use App\Http\Controllers\Controller;
use Encore\Admin\Controllers\Dashboard;
use Encore\Admin\Layout\Column;
use Encore\Admin\Layout\Content;
use Encore\Admin\Layout\Row;
use Encore\Admin\Facades\Admin;
use Illuminate\Support\Facades\DB;
class ViewDocumentController extends Controller
{
    public function index($id)
    {
        return Admin::content(function (Content $content) use ($id) {
        $content->header('Staff Images');
        $content->description('View');

        $staffs = Staff::where('id', $id)->first();
        $specialities = StaffSpeciality::where('staff_id', $id)->first(); // Change 'id' to 'staff_id' if that's the correct foreign key
        $app_setting = AppSetting::first();

        $data = array();

        // Check if $staffs and $specialities are not null before accessing their properties
        $data['id_proof'] = $staffs ? $staffs->id_proof :'static_image/id_proof_icon.png'; // Provide a default path or handle the null case
        $data['speciality_image'] = $specialities ? $specialities->speciality_image :'default/path/if/none.jpg';
        $data['speciality_certificate'] = $specialities ? $specialities->speciality_certificate :'default/path/if/none.jpg';
        $data['speciality_insurance'] = $specialities ? $specialities->speciality_insurance :'default/path/if/none.jpg';
        $data['speciality_dbs'] = $specialities ? $specialities->speciality_dbs :'default/path/if/none.jpg';
        $data['speciality_vaccine'] = $specialities ? $specialities->speciality_vaccine :'default/path/if/none.jpg';
        $content->body(view('admin.view_documents', $data));
        });

    }
}
