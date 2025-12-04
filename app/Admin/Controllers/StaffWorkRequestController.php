<?php

namespace App\Admin\Controllers;

use App\Models\WorkRequestStatus;
use App\Staff;
use App\WorkRequest;
use App\Models\StaffWorkRequest;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;

class StaffWorkRequestController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Staff Work Request';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new StaffWorkRequest());
        $grid->model()->orderBy('id','desc');

        $grid->column('id', __('Id'));
        $grid->column('staff_id', __('Staff Id'))->display(function($staff_id){
            return Staff::where('id',$staff_id)->value('first_name');
        });
        
        $grid->column('work_request_id', __('Work Request Id'))->display(function($work_request_id){
            return WorkRequest::where('id',$work_request_id)->value('pickup_address');
        });
        $grid->column('status', __('Status'))->display(function($status){
            $name = WorkRequestStatus::where('id',$status)->value('status');
            if ($status == 1) {
                return "<span class='label label-success'>$name</span>";
            } else {
                return "<span class='label label-danger'>$name</span>";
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
            //Get All status
            $statuses = WorkRequestStatus::pluck('status', 'id');
            $work_requests = WorkRequest::pluck('pickup_address', 'id');
            $staffs = Staff::pluck('first_name', 'id');

            $filter->equal('work_request_id', 'Work request id')->select($work_requests);
            $filter->equal('staff_id', 'Staff id')->select($staffs);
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
        $form = new Form(new StaffWorkRequest());

        $statuses = WorkRequestStatus::pluck('status', 'id');
        $work_requests = WorkRequest::pluck('pickup_address', 'id');
        $staffs = Staff::pluck('first_name', 'id');

        $form->select('staff_id', __('Staff Id'))->rules(function ($form) {
            return 'required';
        });
        $form->select('work_request_id', __('Work Request Id'))->rules(function ($form) {
            return 'required';
        });
         $form->select('status', __('Status'))->options($statuses)->default(1)->rules(function ($form) {
            return 'required';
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
}
