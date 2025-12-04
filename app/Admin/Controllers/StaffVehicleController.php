<?php

namespace App\Admin\Controllers;

use App\StaffVehicle;
use App\Status;
use App\Staff;
use App\VehicleCategory;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;
use Kreait\Firebase;
use Kreait\Firebase\Factory;
use Kreait\Firebase\ServiceAccount;
use Kreait\Firebase\Database;
use Illuminate\Support\Facades\DB;
class StaffVehicleController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Staff Vehicles';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new StaffVehicle);

        $grid->column('id', __('Id'));
        $grid->column('staff_id', __('Staff'))->display(function($staffs){
            $staff_name = Staff::where('id',$staffs)->value('first_name');
                return "$staff_name";
        });
        $grid->column('vehicle_type', __('Vehicle type'))->display(function(){
            $value = VehicleCategory::where('id',$this->vehicle_type)->value('vehicle_type');
            return $value;
        });
        $grid->column('brand', __('Brand'));
        $grid->column('color', __('Color'));
        $grid->column('vehicle_name', __('Vehicle name'));
        $grid->column('vehicle_number', __('Vehicle number'));
        $grid->column('vehicle_image_status', __('Vehicle Image Status'))->display(function($status){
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
        $grid->column('vehicle_certificate_status', __('Vehicle Certificate Status'))->display(function($status){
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
        $grid->column('vehicle_insurance_status', __('Vehicle Insurance Status'))->display(function($status){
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
            $vehicle_categories= VehicleCategory::pluck('vehicle_type','id');
            $staffs = Staff::pluck('first_name', 'id');

            $filter->disableIdFilter();
            $filter->equal('staff_id', 'Staff');
            $filter->like('vehicle_type', 'Vehicle type')->select($vehicle_categories);
            $filter->like('brand', 'Brand');        
            $filter->like('color', 'Color');        
            $filter->like('vehicle_name', 'Vehicle name');
            $filter->equal('vehicle_number', 'vehicle_number');
            $filter->equal('vehicle_image_status', 'Vehicle Image Upload Status')->select([14 => 'Wainting For Upload', 15 => 'Waiting For Approval', 16 => 'Approved', 17 => 'Rejected']);
            $filter->equal('vehicle_certificate_status', 'Vehicle Certificate Upload Status')->select([14 => 'Wainting For Upload', 15 => 'Waiting For Approval', 16 => 'Approved', 17 => 'Rejected']);
            $filter->equal('vehicle_insurance_status', 'Vehicle Insurance Upload Status')->select([14 => 'Wainting For Upload', 15 => 'Waiting For Approval', 16 => 'Approved', 17 => 'Rejected']);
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
        $form = new Form(new StaffVehicle);
        $statuses = Status::where('type','general')->pluck('name','id');
        $image_statuses = Status::where('type','verification_status')->pluck('name','id');
        $vehicle_categories= VehicleCategory::pluck('vehicle_type','id');
        $staffs = Staff::pluck('first_name', 'id');
        
        $form->select('staff_id', __('Staff'))->load('vehicle_type', '/admin/get-vehicle-category', 'id', 'vehicle_type')->options(function ($id) {
            $staff = Staff::find($id);

            if ($staff) {
                return [$staff->id => $staff->first_name];
            }
        })->rules(function ($form) {
            return 'required';
        });
        $form->select('vehicle_type', __('Vehicle type'))->options(function ($id) {
            $vehicle_type = VehicleCategory::find($id);

            if ($vehicle_type) {
                return [$vehicle_type->id => $vehicle_type->vehicle_type];
            }
        })->rules(function ($form) {
            return 'required';
        });
        $form->text('brand', __('Brand'))->rules('required|max:250');
        $form->text('color', __('Color'))->rules('required|max:250');
        $form->text('vehicle_name', __('Vehicle Name'))->rules('required|max:250');
        $form->text('vehicle_number', __('Vehicle Number'))->rules('required|max:250');
        $form->image('vehicle_image', __('Vehicle Image'))->uniqueName()->move('staffs/vehicle_documents')->rules('required');
        $form->image('vehicle_certificate', __('Vehicle Certificate'))->uniqueName()->move('staffs/vehicle_documents')->rules('required');
        $form->image('vehicle_insurance', __('Vehicle Insurance'))->uniqueName()->move('staffs/vehicle_documents')->rules('required');
        $form->select('vehicle_image_status', __('Vehicle Image Status'))->default(15)->options($image_statuses)->rules('required');
        $form->select('vehicle_certificate_status', __('Vehicle Certificate Status'))->default(15)->options($image_statuses)->rules('required');
        $form->select('vehicle_insurance_status', __('Vehicle Insurance Status'))->default(15)->options($image_statuses)->rules('required');
        $form->select('status', __('status'))->options($statuses)->default(1)->rules('required');
        
        $form->saved(function (Form $form) {
            $this->update_status($form->model()->vehicle_type,$form->model()->staff_id);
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
    
    public function update_status($vehicle_type,$staff_id){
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
        ->getReference('staffs/'.$vehicle_type.'/'.$staff_id)
        ->update([
            'staff_id' => $staff_id,
            'vehicle_type' => $vehicle_type,
            'vehicle_mode' => VehicleCategory::where('id',$vehicle_type)->value('vehicle_mode'),
            'vehicle_slug' => DB::table('vehicle_slugs')->where('id',VehicleCategory::where('id',$vehicle_type)->value('vehicle_slug'))->value('slug'),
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
