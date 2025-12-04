<?php

namespace App\Admin\Controllers;

use App\SpecialityCategory;
use App\Status;
use App\Models\RateManagement;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;

class RateManagementController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Rate Management';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new RateManagement());

        $grid->column('id', __('Id'));
        $grid->column('speciality_type', __('Speciality Type'))->display(function($speciality_type){
            return SpecialityCategory::where('id',$speciality_type)->value('speciality_type');
        });
        $grid->column('rate_type', __('Rate Type'))->display(function($rate_type){
            if ($rate_type == 1) {
                return "<span class='label label-success'>Instant Booking</span>";
            } if ($rate_type == 2) {
                return "<span class='label label-info'> OutStation</span>";
            }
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
            });
        }
        
        $grid->filter(function ($filter) {
            $statuses = Status::pluck('name','id'); 
            $speciality_categories = SpecialityCategory::pluck('speciality_type', 'id');

            $filter->equal('speciality_type', 'Speciality Type')->select($speciality_categories);
            $filter->equal('rate_type', 'Rate Type')->select([1 => 'Instant Booking', 2 => 'OutStation']);        
            $filter->like('base_rate', 'Base Rate');        
            $filter->like('price_per_km', 'Price Per Km');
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
        $form = new Form(new RateManagement());

        $statuses = Status::pluck('name','id'); 
        $speciality_categories = SpecialityCategory::pluck('speciality_type', 'id');

        $form->select('speciality_type', __('Speciality Type'))->options($speciality_categories)->rules(function ($form) {
                    return 'required';
                });
        $form->select('rate_type', __('Rate Type'))->options([1 => 'Instant Booking', 2 => 'OutStation'])->rules(function ($form) {
            return 'required';
        });
        $form->decimal('base_rate', __('Base Rate'))->rules(function ($form) {
                    return 'required';
                });
        $form->number('price_per_km', __('Price Per Km'))->rules(function ($form) {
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
