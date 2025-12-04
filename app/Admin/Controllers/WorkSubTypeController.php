<?php

namespace App\Admin\Controllers;

use App\Status;
use App\Models\WorkSubType;
use App\Models\WorkType;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;

class WorkSubTypeController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Work Sub Types';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new WorkSubType());

        $grid->column('id', __('Id'));
        $grid->column('work_type', __('Work Type'))->display(function($work_type){
            $work_type = WorkType::where('id',$work_type)->value('name');
                return "$work_type";
        });
        $grid->column('work_sub_type', __('Work Sub Type'));
        $grid->column('created_at', __('Created at'))->hide();
        $grid->column('updated_at', __('Updated at'))->hide();

        
        //$grid->disableExport();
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
        $form = new Form(new WorkSubType());

         $work_type = WorkType::pluck('name','id');

        $form->select('work_type', __('Work Type'))->options($work_type)->rules('required');
        $form->text('work_sub_type', __('Work sub Type'))->rules('required');
        $form->text('work_sub_type_ar', __('Work sub Type Arabic'));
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
