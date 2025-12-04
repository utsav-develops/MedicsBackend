<?php

namespace App\Admin\Controllers;
use App\Staff;
use App\StaffStatement;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;

class StaffStatementController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Staff Statement';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new StaffStatement());

        $grid->column('id', __('Id'));
        $grid->column('staff_id', __('Staff id'))->display(function($staff){
            $first_name = Staff::where('id',$staff)->value('first_name');
            return "$first_name";
        });
        $grid->column('total_bookings', __('Total Bookings'));
        $grid->column('total_earnings', __('Total Earnings'));
        $grid->column('commission', __('Commission'));
        $grid->column('commission_amount', __('Commission Amount'));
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
            //Get All status
            $staffs = Staff::pluck('first_name', 'id');
            $filter->eqval('staff', 'Staff')->select($staffs);
            $filter->like('total_bookings', 'Total_Bookings');
            $filter->like('total_earnings', 'Total_Earning');
            $filter->like('commission', 'Commission');
            $filter->like('commission_amount', 'Commission_Amount');
            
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
        $form = new Form(new StaffStatement());

         $staffs = Staff::pluck('first_name', 'id');
        $form->select('staff_id', __('Staff id'))->options($staffs)->rules(function ($form) {
            return 'required';
        });
        $form->text('total_bookings', __('Total Bookings'))->rules(function ($form) {
            return 'required|max:100';
        });
        $form->text('total_earnings', __('Total Earnings'))->rules(function ($form) {
            return 'required|max:100';
        });
        $form->text('commission', __('Commission'))->rules(function ($form) {
            return 'required|max:100';
        });
        $form->text('commission_amount', __('Commission Amount'))->rules(function ($form) {
            return 'required|max:100';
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
