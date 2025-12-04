<?php

namespace App\Admin\Controllers;

use App\SpecialityCategory;
use App\Status;
use App\Models\DeliveryRateManagement;
use App\Models\WorkSubType;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;

class DeliveryRateManagementController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Delivery Rate Management';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new DeliveryRateManagement());

        $grid->column('id', __('Id'));
        $grid->column('speciality_type', __('Speciality type'))->display(function($speciality_type){
            return SpecialityCategory::where('id',$speciality_type)->value('speciality_type');
        });
        $grid->column('work_sub_type_id', __('Work Sub Type'))->display(function($work_sub_type){
            return WorkSubType::where('id',$work_sub_type)->value('work_sub_type');
        });
        $grid->column('base_rate', __('Base rate'));
        $grid->column('price_per_km', __('Price per km'));
        $grid->column('staff_allowance', __('Staff allowance'));
        $grid->column('status', __('Status'))->display(function($status){
            $status_name = Status::where('id',$status)->value('name');
            if ($status == 1) {
                return "<span class='label label-success'>$status_name</span>";
            } else {
                return "<span class='label label-danger'>$status_name</span>";
            }
        $grid->column('created_at', __('Created at'))->hide();
        $grid->column('updated_at', __('Updated at'))->hide();
        });
        $grid->disableActions();
        $grid->disableRowSelector();
        $grid->disableCreateButton();
        $grid->disableExport();
        //$grid->disableCreateButton();
        $grid->actions(function ($actions) {
            $actions->disableView();
            $actions->disableDelete();
        });
         $grid->filter(function ($filter) {
        
            $statuses = Status::where('type','general')->pluck('name','id');
            $specialitycategories = SpecialityCategory::pluck('speciality_type', 'id');
         
            
            $filter->equal('speciality_type', 'Speciality Type')->select($specialitycategories);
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
        $form = new Form(new DeliveryRateManagement());

        $statuses = Status::where('type','general')->pluck('name','id');
        $speciality_categories = SpecialityCategory::where('speciality_mode',19)->pluck('speciality_type', 'id');
        $work_sub_type = WorkSubType::where('work_type','4')->pluck('work_sub_type', 'id');
        
        $form->select('speciality_type', 'Speciality Type')->options($speciality_categories)->rules(function ($form) {
            return 'required';
        });
        $form->select('work_sub_type_id', __('Work Sub Type'))->options($work_sub_type)->rules('required');
        $form->decimal('base_rate', __('Base rate'))->rules('required');
        $form->decimal('price_per_km', __('Price per km'))->rules('required');
        $form->decimal('staff_allowance', __('Staff allowance'))->rules('required');
        $form->select('status', __('Status'))->default(1)->options($statuses)->rules('required');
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
