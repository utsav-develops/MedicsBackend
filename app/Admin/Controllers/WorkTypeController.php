<?php

namespace App\Admin\Controllers;

use App\Status;
use App\Models\WorkType;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;

class WorkTypeController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Work Type';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new WorkType());

        $grid->column('id', __('Id'));
        $grid->column('active_icon', __('Active Icon'))->image();
        $grid->column('Inactive_icon', __('Inactive Icon'))->image();
        $grid->column('name', __('Name'));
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
        $grid->column('created_at', __('Created at'))->hide();
        $grid->column('updated_at', __('Updated at'))->hide();

        });
        
        if(env('MODE') == 'DEMO'){
            $grid->disableActions();
            $grid->disableRowSelector();
            $grid->disableCreateButton();
            $grid->disableExport();
        }else{
            $grid->actions(function ($actions) {
                $actions->disableView();
            });
        }

        
        $grid->filter(function ($filter) {
            $statuses = Status::where('type','general')->pluck('name','id');
            $filter->like('name', 'Name');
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
        $form = new Form(new WorkType());

         $statuses = Status::where('type','general')->pluck('name','id');
         $speciality_mode = Status::where('type','speciality_mode')->pluck('name','id');

        $form->image('active_icon', __('Active Icon'))->move('work_types/')->rules('required');
        $form->image('Inactive_icon', __('Inactive Icon'))->move('work_types/')->rules('required');
        $form->text('name', __('Name'))->rules('required');
        $form->text('name_ar', __('Name Arabic'));
        $form->select('speciality_mode', __('Speciality Mode'))->options($speciality_mode)->rules('required');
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
