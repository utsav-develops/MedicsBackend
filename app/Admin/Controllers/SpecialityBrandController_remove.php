<?php

namespace App\Admin\Controllers;

use App\SpecialityBrand;
use App\SpecialityCategory;
use App\SpecialityType;
use App\Status;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;

class SpecialityBrandController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Speciality Brand';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new SpecialityBrand);

        $grid->column('id', __('Id'));
        $grid->column('speciality_category_id', __('Speciality Category'))->display(function ($speciality_category_id) {
            $value = SpecialityCategory::find($speciality_category_id)->category;
            if ($value == '') {
                return "-----";
            } else {
                return $value;
            }
        });
        $grid->column('speciality_type_id', __('Speciality Type'))->display(function ($speciality_type_id) {
            $value = SpecialityType::find($speciality_type_id)->type;
            if ($value == '') {
                return "-----";
            } else {
                return $value;
            }
        });
        $grid->column('brand', __('Brand'));
        $grid->column('status', __('Status'))->display(function ($status) {
            $value = Status::find($status)->status;
            if ($status == 1) {
                return "<span class='label label-success'>$value</span>";
            } else {
                return "<span class='label label-danger'>$value</span>";
            }
        });
        
        if(env('MODE') == 'DEMO'){
            $grid->disableActions();
        }else{
            $grid->actions(function ($actions) {
                $actions->disableView();
            });
        }
        
        $grid->disableExport();
        $grid->filter(function ($filter) {
            //Get All status
            $statuses = Status::pluck('status', 'id');
            //Get All speciality categories
            $speciality_categories = SpecialityCategory::pluck('category', 'id');
            //Get All speciality categories
            $speciality_types = SpecialityType::pluck('type', 'id');

            $filter->equal('speciality_category_id', 'Speciality Category')->select($speciality_categories);
            $filter->equal('speciality_type_id', 'Speciality Type')->select($speciality_types);
            $filter->like('brand', 'Brand');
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
        //Get All status
        $statuses = Status::pluck('status', 'id');
        //Get All speciality categories
        $speciality_categories = SpecialityCategory::pluck('category', 'id');

        $form = new Form(new SpecialityBrand);

        $form->select('speciality_category_id', __('Speciality Category'))->options($speciality_categories)->load('speciality_type_id', '/admin/speciality_types', 'id', 'type')->rules('required');
        $form->select('speciality_type_id', "Speciality Type")->options(function ($id) {
            $speciality_type = SpecialityType::find($id);

            if ($speciality_type) {
                return [$speciality_type->id => $speciality_type->type];
            }
        })->rules('required');

        $form->text('brand', __('Brand'))->rules('required|max:100');
        $form->select('status', __('Status'))->options($statuses)->value(1);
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
