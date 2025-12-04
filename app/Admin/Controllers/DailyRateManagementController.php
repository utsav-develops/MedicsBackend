<?php

namespace App\Admin\Controllers;

use App\SpecialityCategory;
use App\Status;
use App\Models\DailyRateManagement;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;

class DailyRateManagementController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Daily Rate Management';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new DailyRateManagement());

        $grid->column('id', __('Id'));
        $grid->column('speciality_type', __('Speciality Type'))->display(function($speciality_type){
            return SpecialityCategory::where('id',$speciality_type)->value('speciality_type');
        });
        $grid->column('base_rate', __('Base Rate'));
        $grid->column('price_per_km', __('Price Per Km'));
        $grid->column('status', __('Status'))->display(function($status){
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
                $actions->disableDelete();
            });
        }
        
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
        $form = new Form(new DailyRateManagement());
        
        $statuses = Status::where('type','general')->pluck('name','id');
        $speciality_categories = SpecialityCategory::where('speciality_mode',18)->pluck('speciality_type', 'id');
        
        $form->select('speciality_type', __('Speciality type'))->options($speciality_categories)->rules('required');
        $form->decimal('base_rate', __('Base Rate'))->rules('required');
        $form->decimal('price_per_km', __('Price Per Km'))->rules('required');
        $form->select('status', __('Status'))->options($statuses)->rules('required');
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
