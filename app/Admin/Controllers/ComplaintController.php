<?php

namespace App\Admin\Controllers;

use App\Complaint;
use App\Status;
use App\Workplace;
use App\Staff;
use App\ComplaintCategory;
use App\ComplaintSubCategory;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;

class ComplaintController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Complaints';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new Complaint);

        $grid->column('id', __('Id'));
        $grid->column('work_id', __('Work id'));
        $grid->column('workplace_id', __('Workplace id'))->display(function(){
            $value = Workplace::where('id',$this->workplace_id)->value('first_name');
            return $value;
        });
        $grid->column('staff_id', __('Staff id'))->display(function(){
            $value = Staff::where('id',$this->staff_id)->value('first_name');
            return $value;
        });
        $grid->column('complaint_category', __('Complaint category'))->display(function(){
            $value = ComplaintCategory::where('id',$this->complaint_category)->value('complaint_category_name');
            return $value;
        });
        $grid->column('complaint_sub_category', __('Complaint sub category'))->display(function(){
            $value = ComplaintSubCategory::where('id',$this->complaint_sub_category)->value('complaint_sub_category_name');
            return $value;
        });
        $grid->column('subject', __('Subject'));
        $grid->column('status', __('Status'))->display(function($status){
            return Status::where('id',$status)->value('name');
        });
    
        if(env('MODE') == 'DEMO'){
            $grid->disableActions();
            $grid->disableRowSelector();
            $grid->disableCreateButton();
        }else{
            $grid->actions(function ($actions) {
                $actions->disableView();
                $actions->disableDelete();
            });
        }
        
        $grid->filter(function ($filter) {
            $statuses = Status::where('type','workplace_complaints')->pluck('name', 'id');
            $workplaces = Workplace::where('status',1)->pluck('first_name','id');
            $staffs = Staff::where('status',1)->pluck('first_name','id');

            $filter->like('work_id', 'Work id');
            $filter->equal('workplace_id', 'Workplace id')->select($workplaces);        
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
        $form = new Form(new Complaint);
        $statuses = Status::where('type','workplace_complaints')->pluck('name','id');
        $workplaces = Workplace::where('status',1)->pluck('first_name','id');
        $staffs = Staff::where('status',1)->pluck('first_name','id');
        $complaint_categories = complaintCategory::pluck('complaint_category_name','id');
        $complaint_sub_categories = complaintSubCategory::pluck('complaint_sub_category_name','id');


        $form->text('work_id', __('Work id'))->rules('required');
        $form->select('workplace_id', __('Workplace id'))->options($workplaces)->rules('required');
        $form->select('staff_id', __('Staff id'))->options($staffs)->rules('required');
        $form->select('complaint_category', __('Complaint category'))->load('complaint_sub_category', '/admin/get_complaint_sub_category', 'id', 'complaint_sub_category_name')->options($complaint_categories)->rules(function ($form) {
            return 'required';
        });
        $form->select('complaint_sub_category', __('Complaint sub scategory'))->options($complaint_sub_categories)->rules('required');
        $form->text('subject', __('Subject'))->rules('required');
        $form->textarea('description', __('Description'))->rules('required');
        $form->select('status','Status')->options($statuses)->rules('required');

        $form->footer(function ($footer) {
            $footer->disableViewCheck();
            $footer->disableEditingCheck();
            $footer->disableCreatingCheck();
        });

        $form->tools(function (Form\Tools $tools) {
            $tools->disableDelete(); 
            $tools->disableView();
        });

        return $form;
    }
}
