<?php

namespace App\Admin\Controllers;

use App\SpecialityCategory;
use App\Models\SpecialitySlug;
use App\Status;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;

class SpecialityCategoryController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Speciality Categories';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new SpecialityCategory);

        $grid->column('id', __('Id'));
        $grid->column('speciality_type', __('Speciality type'));
        $grid->column('speciality_mode', __('Speciality Mode'))->display(function($speciality_mode){
            $speciality_mode = Status::where('id',$speciality_mode)->value('name');
                return "$speciality_mode";
        });
        $grid->column('status', __('Status'))->display(function($status){
            $status_name = Status::where('id',$status)->value('name');
            if ($status == 1) {
                return "<span class='label label-success'>$status_name</span>";
            } else {
                return "<span class='label label-danger'>$status_name</span>";
            }
        });
        $grid->column('created_at', __('Created at'))->hide();
        $grid->column('updated_at', __('Updated at'))->hide();
        
        if(env('MODE') == 'DEMO'){
            $grid->disableActions();
            $grid->disableExport();
            $grid->disableRowSelector();
            $grid->disableCreateButton();
        }else{
            $grid->actions(function ($actions) {
                $actions->disableView();
            });
        }
        
        $grid->filter(function ($filter) {
            $statuses = Status::where('type','general')->pluck('name','id');
        
            $filter->disableIdFilter();
            $filter->like('speciality_type', 'speciality type');
            $filter->equal('base_rate', 'Base rate');
            $filter->equal('price_per_km', 'Price per km');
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
        $form = new Form(new SpecialityCategory);
        $statuses = Status::where('type','general')->pluck('name','id');
        $speciality_mode = Status::where('type','speciality_mode')->pluck('name','id');
        $speciality_slugs = SpecialitySlug::pluck('slug','id');
        
        $form->text('speciality_type', __('Speciality type'))->rules('required|max:250');
        $form->select('speciality_mode', __('Speciality Mode'))->options($speciality_mode)->rules('required');
        $form->select('speciality_slug', __('Speciality Slug'))->options($speciality_slugs)->rules('required');
        $form->textarea('description', __('Description'))->rules('required');
        $form->text('speciality_type_ar', __('Speciality Type Arabic'));
        $form->textarea('description_ar', __('Description Arabic'));
        $form->image('active_icon', __('Active Icon'))->move('speciality_categories/')->uniquename()->rules('required');
        $form->image('inactive_icon', __('InActive Icon'))->move('speciality_categories/')->uniquename()->rules('required');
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
