<?php

namespace App\Admin\Controllers;

use App\StaffEarning;
use App\Work;
use App\Staff;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;

class StaffEarningController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Staff Earnings';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new StaffEarning);

        $grid->column('id', __('Id'));
        $grid->column('work_id', __('Work id'))->display(function($work_id){
            return Work::where('id',$work_id)->value('work_id');
        });
        $grid->column('staff_id', __('Staff name'))->display(function($vendor_id){
            return Staff::where('id',$vendor_id)->value('first_name');
        });
        $grid->column('amount', __('Amount'));
        $grid->disableActions();
        $grid->disableRowSelector();
        $grid->disableCreateButton();
        $grid->disableCreation();
        
        $grid->filter(function ($filter) {
            //Get All status
            $works = Work::pluck('work_id', 'id');
            $staffs = Staff::pluck('first_name', 'id');
            $filter->like('work_id', 'Work')->select($works);
            $filter->like('staff_id', 'Staff')->select($staffs);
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
        $form = new Form(new StaffEarning);
        $staff = Staff::pluck('first_name', 'id');
        $work = Work::pluck('work_id', 'id');

        $form->select('work_id', __('Work id'))->options($work)->rules(function ($form) {
            return 'required';
        });
        $form->select('staff_id', __('Staff name'))->options($staff)->rules(function ($form) {
            return 'required';
        });
        $form->decimal('amount', __('Amount'))->rules(function ($form) {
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
