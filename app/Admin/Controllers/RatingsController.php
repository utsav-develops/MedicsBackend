<?php

namespace App\Admin\Controllers;

use App\Models\Ratings;
use App\Workplace;
use App\Staff;
use App\Work;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;

class RatingsController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Ratings';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new Ratings());
        
        $grid->model()->orderBy('id','desc');
        $grid->column('id', __('Id'));
        $grid->column('work_id', __('Work Id'))->display(function($works){
            $work_id = Work::where('id',$works)->value('work_id');
                return "$work_id";
        });
        $grid->column('workplace_id', __('Workplace Id'))->display(function($workplaces){
            $first_name = Workplace::where('id',$workplaces)->value('first_name');
                return "$first_name";
        });
        $grid->column('staff_id', __('Staff Id'))->display(function($staffs){
            $first_name = Staff::where('id',$staffs)->value('first_name');
                return "$first_name";
        });
        $grid->column('rating', __('Rating'));
        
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
           $works = Work::pluck('work_id', 'id');
           $workplaces = Workplace::pluck('first_name', 'id');
           $staffs = Staff::pluck('first_name', 'id');

           $filter->equal('work_id', __('Work id'))->select($works);
           $filter->equal('workplace_id', __('Workplace id'))->select($workplaces);
           $filter->equal('staff_id', __('Staff id'))->select($staffs);     
           $filter->like('rating', __('Rating'));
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
        $form = new Form(new Ratings());
        $works = Work::pluck('work_id', 'id');
        $workplaces = Workplace::pluck('first_name', 'id');
        $staffs = Staff::pluck('first_name', 'id');
        
        $form->select('work_id', __('Work Id'))->options($works)->rules(function ($form) {
            return 'required';
        });
        $form->select('workplace_id', __('Workplace Id'))->options($workplaces)->rules(function ($form) {
            return 'required';
        });
        $form->select('staff_id', __('Staff Id'))->options($staffs)->rules(function ($form) {
            return 'required';
        });
        $form->text('rating', __('Rating'))->required();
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
