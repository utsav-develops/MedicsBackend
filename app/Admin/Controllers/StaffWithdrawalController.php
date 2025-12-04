<?php

namespace App\Admin\Controllers;

use App\StaffWithdrawal;
use App\Staff;
use App\Status;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;
use Admin;

class StaffWithdrawalController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Staff Withdrawal';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new StaffWithdrawal);
        
        $grid->column('id', __('Id'));
        $grid->column('staff_id', __('Staff'))->display(function($staff){
            $staff = Staff::where('id',$staff)->value('first_name');
                return $staff;
        });
        $grid->column('amount', __('Amount'));
        $grid->column('reference_proof', __('Reference proof'))->image();
        $grid->column('reference_no', __('Reference no'));
        $grid->column('status', __('Status'))->display(function($status){
            $status_name = Status::where('id',$status)->where('type','withdrawal')->value('name');
            if ($status == 11) {
                return "<span class='label label-warning'>$status_name</span>";
            } if ($status == 12) {
                return "<span class='label label-success'>$status_name</span>";
            }if ($status == 13) {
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
        
        return $grid;
    }
    /**
     * Make a form builder.
     *
     * @return Form
     */
    protected function form()
    {
        $form = new Form(new StaffWithdrawal);
        $staffs = Staff::pluck('first_name', 'id');
        

        $form->select('staff_id', __('Staff id'))->options($staffs)->rules(function ($form) {
                return 'required';
            });
        $form->decimal('amount', __('Amount'))->readonly();
        $form->image('reference_proof', __('Reference proof'));
        $form->text('reference_no', __('Reference no'));
        $form->select('status', __('Status'))->options(Status::where('type','withdrawal')->pluck('name','id'))->rules(function ($form) {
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
        $form->saved(function (Form $form) {
            if($form->model()->status == 13){
                $this->update_payment($form->model()->staff_id,$form->model()->amount);
            }
        });

        return $form;
    }
    
    public function update_payment($id,$amount){
        Staff::where('id',$id)->update([ 'wallet' => $amount]);
    }
}
