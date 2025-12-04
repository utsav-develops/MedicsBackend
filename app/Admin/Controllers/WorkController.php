<?php

namespace App\Admin\Controllers;

use App\Work;
use App\Workplace;
use App\Staff;
use App\PromoCode;
use App\StaffSpeciality;
use App\PaymentMethod;
use App\BookingStatus;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;

class WorkController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Work';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */ 
    protected function grid()
    {
        $grid = new Grid(new Work());
        $grid->model()->orderBy('id','desc');

        $grid->column('id', __('Id'));
        $grid->column('work_id', __('Work id'));
        $grid->column('workplace_id', __('Workplace name'))->display(function($workplace){
            $workplace_name = Workplace::where('id',$workplace)->value('first_name');
                return "$workplace_name";
        });
        $grid->column('staff_id', __('Staff name'))->display(function($staff){
            $staff_name = Staff::where('id',$staff)->value('first_name');
                return "$staff_name";
        });
        $grid->column('pickup_date', __('Pickup date'))->hide();
        $grid->column('start_time', __('Start time'))->hide();
        $grid->column('pickup_location_address', __('Pickup location address'))->hide();
        $grid->column('drop_location_address', __('Drop location address'))->hide();
        $grid->column('pickup_location_lat', __('Pickup location latitude'))->hide();
        $grid->column('pickup_location_lng', __('Pickup location longitute'))->hide();
       
        $grid->column('speciality_id', __('Speciality number'))->display(function($speciality){
            $speciality_number = StaffSpeciality::where('id',$speciality)->value('speciality_number');
                return "$speciality_number";
        });
        $grid->column('payment_method', __('Payment method'))->display(function($payment){
            $payment_mode = PaymentMethod::where('id',$payment)->value('payment');
                return "$payment_mode";
        });
         $grid->column('promo_code', __('Promo code'))->display(function($promo){
            $promo_code = PromoCode::where('id',$promo)->value('promo_code');
                return "$promo_code";
        });
        $grid->column('surge', __('Surge'));
        $grid->column('sub_total', __('Sub total'));
        $grid->column('discount', __('Discount'));
        $grid->column('total', __('Total Rate'));
        $grid->column('otp', __('Otp'))->hide();
        $grid->column('status', __('Status'))->display(function($status){
            $status_name = BookingStatus::where('id',$status)->value('status_name');
            
                return "$status_name";
            
        });
        
        //$grid->disableExport();
        $grid->disableCreation();
        if(env('MODE') == 'DEMO'){
            $grid->disableActions();
            $grid->disableRowSelector();
            $grid->disableCreateButton();
            $grid->disableExport();
        }else{
            $grid->actions(function ($actions) {
                $actions->disableView();
                $actions->disableDelete();
            });
        }
        
        $grid->filter(function ($filter) {
         $statuses = BookingStatus::pluck('status_name','id');
         $workplace = Workplace::pluck('first_name', 'id');
         $staff = Staff::pluck('first_name', 'id');
         $payment_method = PaymentMethod::pluck('payment', 'id');
         $speciality_number = StaffSpeciality::pluck('speciality_number', 'id');

            $filter->disableIdFilter();
            $filter->equal('workplace_id', 'Workplace Name')->select($workplace);
            $filter->equal('staff_id', 'Staff Name')->select($staff);        
            $filter->equal('payment_method', 'Payment Method')->select($payment_method);
            $filter->equal('speciality_id', 'Speciality Number')->select($speciality_number);
            $filter->date('pickup_date', 'Pickup Date');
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
        $form = new Form(new Work());
         $staffs = Staff::pluck('first_name', 'id');
         $workplace = Workplace::pluck('first_name', 'id');
         $payment = PaymentMethod::pluck('payment', 'id');
         $promo_code = PromoCode::pluck('promo_code', 'id');
         $speciality_number = StaffSpeciality::pluck('speciality_number', 'id');
         $statuses = BookingStatus::pluck('status_name','id');
         $pickupdate= Work::pluck('pickup_date','id');

        $form->text('work_id', __('Work id'));
        $form->select('workplace_id', __('Workplace name'))->options($workplace)->rules(function ($form) {
            return 'required';
        });
        $form->select('staff_id', __('Staff name'))->options($staffs)->rules(function ($form) {
            return 'required';
        });
        $form->date('pickup_date', __('Pickup date'))->default(date('Y-m-d'))->rules(function ($form) {
            return 'required';
        });
        
        $form->time('start_time', __('Start time'))->default(date('H:i:s'))->rules(function ($form) {
            return 'required';
        });
        $form->textarea('pickup_address', __('Pickup address'))->rules(function ($form) {
            return 'required';
        });
        $form->textarea('drop_address', __('Drop  address'))->rules(function ($form) {
            return 'required';
        });
        $form->text('pickup_lat', __('Pickup latitude'))->rules(function ($form) {
            return 'required';
        });
        $form->text('pickup_lng', __('Pickup logitude'))->rules(function ($form) {
            return 'required';
        });
        $form->select('speciality_id', __('Speciality number'))->options($speciality_number)->rules(function ($form) {
            return 'required';
        });
        $form->select('payment_method', __('Payment method'))->options($payment)->rules(function ($form) {
            return 'required';
        });
         $form->select('promo_code', __('Promo code'))->options($promo_code)->rules(function ($form) {
            return 'required';
        });
        $form->decimal('sub_total', __('Sub total'))->rules(function ($form) {
            return 'required|max:100';
        });
        $form->decimal('discount', __('Discount'));
        $form->decimal('total', __('Total Rate'))->rules(function ($form) {
            return 'required|max:100';
        });
       
        $form->text('otp', __('Otp'));
        $form->select('status', __('Status'))->options($statuses)->rules(function ($form) {
            return 'required';
        });

        return $form;
    }
}
