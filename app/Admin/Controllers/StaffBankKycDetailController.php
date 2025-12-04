<?php

namespace App\Admin\Controllers;

use App\StaffBankKycDetail;
use App\Status;
use App\Staff;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;

class StaffBankKycDetailController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Staff Bank & Kyc Verfication Details';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new StaffBankKycDetail());

        $grid->column('id', __('Id'));
        $grid->column('staff_id', __('Staff name'))->display(function($staff){
            $staff_name = Staff::where('id',$staff)->value('first_name');
                return "$staff_name";
        });
        $grid->column('bank_name', __('Bank name'));
        $grid->column('bank_account_number', __('Bank account number'));
        $grid->column('sort_code', __('sort code'));
        $grid->column('aadhar_number', __('ID number'));
        $grid->column('pan_number', __('Pan number'));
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
                $actions->disableDelete();
                $actions->disableEdit();
            });
        }
        
        return $grid;
    }

    /**
     * Make a show builder.
     *
     * @param mixed $id
     * @return Show
     */
    protected function detail($id)
    {
        $show = new Show(StaffBankKycDetail::findOrFail($id));

        $show->field('id', __('Id'));
        $show->field('staff_id', __('Staff Name'))->as(function($staff){
            $staff_name = Staff::where('id',$staff)->value('first_name');
                return "$staff_name";
        });
        $show->field('bank_name', __('Bank Name'));
        $show->field('bank_account_number', __('Bank Account Number'));
        $show->field('sort_code', __('sort Code'));
        $show->field('aadhar_number', __('ID Number'));
        $show->field('pan_number', __('Pan Number'));
        $show->field('status', __('Status'))->as(function($status){
            $status_name = Status::where('id',$status)->value('name');
            if ($status == 1) {
                return "<span class='label label-success'>$status_name</span>";
            } else {
                return "<span class='label label-danger'>$status_name</span>";
            }
        });
        $show->field('created_at', __('Created at'));
        $show->field('updated_at', __('Updated at'));

        return $show;
    }

    /**
     * Make a form builder.
     *
     * @return Form
     */
    protected function form()
    {
        $form = new Form(new StaffBankKycDetail());

        $form->number('staff_id', __('Staff id'));
        $form->text('bank_name', __('Bank name'));
        $form->text('bank_account_number', __('Bank account number'));
        $form->text('sort_code', __('Sort code'));
        $form->text('aadhar_number', __('ID number'));
        $form->text('pan_number', __('Pan number'));
        $form->number('status', __('Status'))->default(1);

        return $form;
    }
}
