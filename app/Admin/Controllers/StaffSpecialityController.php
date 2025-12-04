<?php

namespace App\Admin\Controllers;

use App\StaffSpeciality;
use App\Status;
use App\Staff;
use App\SpecialityCategory;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;
use Kreait\Firebase;
use Kreait\Firebase\Factory;
use Kreait\Firebase\ServiceAccount;
use Kreait\Firebase\Database;
use Illuminate\Support\Facades\DB;
class StaffSpecialityController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Staff Specialities';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new StaffSpeciality);

        $grid->column('id', __('Id'));
        $grid->column('staff_id', __('Staff'))->display(function($staffs){
            $staff_name = Staff::where('id',$staffs)->value('first_name');
                return "$staff_name";
        });
        $grid->column('speciality_type', __('Registration type'))->display(function(){
            $value = SpecialityCategory::where('id',$this->speciality_type)->value('speciality_type');
            return $value;
        });
        $grid->column('brand', __('Indemnity Insurance Expiry'));
        $grid->column('color', __('Color'));
        $grid->column('speciality_name', __('DBS Expiry Date'));
        $grid->column('speciality_number', __('ID Proof number'));
        $grid->column('speciality_dbs_status', __('DBS Status'))->display(function($status){
            $status_name = Status::where('id',$status)->value('name');
            if ($status == 14) {
                return "<span class='label label-warning'>$status_name</span>";
            } if ($status == 15) {
                return "<span class='label label-info'>$status_name</span>";
            }if ($status == 16) {
                return "<span class='label label-success'>$status_name</span>";
            }if ($status == 17) {
                return "<span class='label label-danger'>$status_name</span>";
            }
        });
         $grid->column('speciality_image_status', __('Staff Picture Status'))->display(function($status){
            $status_name = Status::where('id',$status)->value('name');
            if ($status == 14) {
                return "<span class='label label-warning'>$status_name</span>";
            } if ($status == 15) {
                return "<span class='label label-info'>$status_name</span>";
            }if ($status == 16) {
                return "<span class='label label-success'>$status_name</span>";
            }if ($status == 17) {
                return "<span class='label label-danger'>$status_name</span>";
            }
            });
        $grid->column('speciality_certificate_status', __('Registration Certificate Status'))->display(function($status){
            $status_name = Status::where('id',$status)->value('name');
            if ($status == 14) {
                return "<span class='label label-warning'>$status_name</span>";
            } if ($status == 15) {
                return "<span class='label label-info'>$status_name</span>";
            }if ($status == 16) {
                return "<span class='label label-success'>$status_name</span>";
            }if ($status == 17) {
                return "<span class='label label-danger'>$status_name</span>";
            }
        });
        $grid->column('speciality_insurance_status', __('Indemnity Insurance Status'))->display(function($status){
            $status_name = Status::where('id',$status)->value('name');
            if ($status == 14) {
                return "<span class='label label-warning'>$status_name</span>";
            } if ($status == 15) {
                return "<span class='label label-info'>$status_name</span>";
            }if ($status == 16) {
                return "<span class='label label-success'>$status_name</span>";
            }if ($status == 17) {
                return "<span class='label label-danger'>$status_name</span>";
            }
        });
        $grid->column('speciality_vaccine_status', __('Vaccine Status'))->display(function($status){
            $status_name = Status::where('id',$status)->value('name');
            if ($status == 14) {
                return "<span class='label label-warning'>$status_name</span>";
            } if ($status == 15) {
                return "<span class='label label-info'>$status_name</span>";
            }if ($status == 16) {
                return "<span class='label label-success'>$status_name</span>";
            }if ($status == 17) {
                return "<span class='label label-danger'>$status_name</span>";
            }
        });
        $grid->column('status', __('status'))->display(function($status){
            $status_name = Status::where('id',$status)->value('name');
            if ($status == 1) {
                return "<span class='label label-success'>$status_name</span>";
            } else {
                return "<span class='label label-danger'>$status_name</span>";
            }
        });
        
        if(env('MODE') == 'DEMO'){
            $grid->disableActions();
            $grid->disableRowSelector();
            $grid->disableCreateButton();
        }else{
            $grid->actions(function ($actions) {
                $actions->disableView();
            });
        }
        
        $grid->filter(function ($filter) {
            $statuses = Status::where('type','general')->pluck('name','id');
            $speciality_categories= SpecialityCategory::pluck('speciality_type','id');
            $staffs = Staff::pluck('first_name', 'id');

            $filter->disableIdFilter();
            $filter->equal('staff_id', 'Staff');
            $filter->like('speciality_type', 'Registration type')->select($speciality_categories);
            $filter->like('brand', 'Indemnity Insurance Expiry Date');        
            $filter->like('color', 'Color');        
            $filter->like('speciality_name', 'DBS Expiry Date');
            $filter->equal('speciality_number', 'ID Proof Number');
            $filter->equal('speciality_image_status', 'Staff Picture Upload Status')->select([14 => 'Wainting For Upload', 15 => 'Waiting For Approval', 16 => 'Approved', 17 => 'Rejected']);
            $filter->equal('speciality_dbs_status', 'DBS Upload Status')->select([14 => 'Wainting For Upload', 15 => 'Waiting For Approval', 16 => 'Approved', 17 => 'Rejected']);
            $filter->equal('speciality_certificate_status', 'Certificate Upload Status')->select([14 => 'Wainting For Upload', 15 => 'Waiting For Approval', 16 => 'Approved', 17 => 'Rejected']);
            $filter->equal('speciality_insurance_status', 'Indemnity Insurance Upload Status')->select([14 => 'Wainting For Upload', 15 => 'Waiting For Approval', 16 => 'Approved', 17 => 'Rejected']);
            $filter->equal('speciality_vaccine_status', 'Vaccine Upload Status')->select([14 => 'Wainting For Upload', 15 => 'Waiting For Approval', 16 => 'Approved', 17 => 'Rejected']);
            $filter->equal('status', 'Status')->select($statuses);
        
        });

        return $grid;
    }

    /**
     * Make a form builder.
     *
     * @return Form
     */
    protected function form()
    {
        $form = new Form(new StaffSpeciality);
        $statuses = Status::where('type','general')->pluck('name','id');
        $image_statuses = Status::where('type','verification_status')->pluck('name','id');
        $speciality_categories= SpecialityCategory::pluck('speciality_type','id');
        $staffs = Staff::pluck('first_name', 'id');
        
        $form->select('staff_id', __('Staff'))->load('speciality_type', '/admin/get-speciality-category', 'id', 'speciality_type')->options(function ($id) {
            $staff = Staff::find($id);

            if ($staff) {
                return [$staff->id => $staff->first_name];
            }
        })->rules(function ($form) {
            return 'required';
        });
        $form->select('speciality_type', __('Registration Type'))->options(function ($id) {
            $speciality_type = SpecialityCategory::find($id);

            if ($speciality_type) {
                return [$speciality_type->id => $speciality_type->speciality_type];
            }
        })->rules(function ($form) {
            return 'required';
        });
        $form->text('brand', __('Indemnity Insurance Expiry Date'))->rules('required|max:250');
        $form->text('color', __('Color'))->rules('required|max:250');
        $form->text('speciality_name', __('DBS Expiry Date'))->rules('required|max:250');
        $form->text('speciality_number', __('ID Proof Number'))->rules('required|max:250');
        $form->image('speciality_image', __('Staff Picture'))->uniqueName()->move('staffs/speciality_documents')->rules('required');
        $form->image('speciality_dbs', __('DBS'))->uniqueName()->move('staffs/speciality_documents')->rules('required');
        $form->image('speciality_certificate', __('Registration Certificate'))->uniqueName()->move('staffs/speciality_documents')->rules('required');
        $form->image('speciality_insurance', __('Indemnity Insurance'))->uniqueName()->move('staffs/speciality_documents')->rules('required');
        $form->image('speciality_vaccine', __('Vaccine Proof'))->uniqueName()->move('staffs/speciality_documents')->rules('required');

        $form->select('speciality_image_status', __('Staff Picture Status'))->default(15)->options($image_statuses)->rules('required');
        $form->select('speciality_dbs_status', __('DBS Status'))->default(15)->options($image_statuses)->rules('required');
        $form->select('speciality_certificate_status', __('Registration Certificate Status'))->default(15)->options($image_statuses)->rules('required');
        $form->select('speciality_insurance_status', __('Indemnity Insurance Status'))->default(15)->options($image_statuses)->rules('required');
        $form->select('speciality_vaccine_status', __('Vaccine Proof Status'))->default(15)->options($image_statuses)->rules('required');
        $form->select('status', __('status'))->options($statuses)->default(1)->rules('required');
        
        $form->saved(function (Form $form) {
            $this->update_status($form->model()->speciality_type,$form->model()->staff_id);
        });
        $form->tools(function (Form\Tools $tools) {
            $tools->disableDelete(); 
            $tools->disableView();
        });
        $form->footer(function ($footer) {
            $footer->disableViewCheck();
            $footer->disableEditingCheck();
            $footer->disableCreatingCheck();
        });
        
        return $form;
    }
    
    public function update_status($speciality_type,$staff_id){
        $factory = (new Factory())->withDatabaseUri(env('FIREBASE_DB'));
        $database = $factory->createDatabase();
        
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
        
        $staff = Staff::where('id',$staff_id)->first();
        $newPost = $database
        ->getReference('staffs/'.$speciality_type.'/'.$staff_id)
        ->update([
            'staff_id' => $staff_id,
            'speciality_type' => $speciality_type,
            'speciality_mode' => SpecialityCategory::where('id',$speciality_type)->value('speciality_mode'),
            'speciality_slug' => DB::table('speciality_slugs')->where('id',SpecialityCategory::where('id',$speciality_type)->value('speciality_slug'))->value('slug'),
            'staff_name' => $staff->first_name,
            'online_status' => 0,
            'geo' => $geo,
            'booking' => $booking
        ]);
        
        $newPost = $database
        ->getReference('shared/'.$staff_id)
        ->update([
            'booking_id' => 0,
            'pickup_address' => '',
            'drop_address' => '',
            'total' => 0,
            'workplace_name' => ''
        ]);
    }
}
