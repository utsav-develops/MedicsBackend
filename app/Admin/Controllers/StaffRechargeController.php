<?php

namespace App\Admin\Controllers;

use App\StaffRecharge;
use App\StaffWalletHistory;
use App\Staff;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;

class StaffRechargeController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Staff Recharge';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new StaffRecharge);

        $grid->column('id', __('Id'));
        $grid->column('staff_id', __('Staff'))->display(function($staff_id){
            $staff_name = Staff::where('id',$staff_id)->value('first_name');
                return $staff_name;
        });
        $grid->column('amount', __('Amount'));
        $grid->column('created_at', __('Created at'))->hide();
        $grid->column('updated_at', __('Updated at'))->hide();
        
        if(env('MODE') == 'DEMO'){
            $grid->disableActions();
            $grid->disableRowSelector();
            $grid->disableCreateButton();
        }else{
            $grid->disableActions();
        }
        
        $grid->filter(function ($filter) {
            $staffs = Staff::pluck('first_name', 'id');
            $filter->disableIdFilter();
            $filter->equal('staff_id', 'Staff')->select($staffs);
        });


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
        $show = new Show(ComplaintSubCategory::findOrFail($id));

        $show->field('id', __('Id'));
        $show->field('complaint_category', __('Complaint category'));
        $show->field('complaint_sub_category_name', __('Complaint sub category name'));
        $show->field('status', __('Status'));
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
        $form = new Form(new StaffRecharge);
      
        $staffs = Staff::pluck('first_name', 'id');
        
        $form->select('staff_id','Staff')->options($staffs)->rules(function ($form) {
            return 'required';
        });
        $form->number('amount', __('Amount'))->min(1);
        $form->saved(function (Form $form) {
            $this->update_wallet($form->model()->staff_id,$form->model()->amount);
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
    
    public function update_wallet($id,$amount){
        $data['staff_id'] = $id;
        $data['type'] = 1;
        $data['message'] ="Added to wallet";
        $data['message_ar'] = "تمت إضافته إلى المحفظة";
        $data['amount'] = $amount;
        StaffWalletHistory::create($data);
        
        $old_wallet = Staff::where('id',$id)->value('wallet');
        $new_wallet = $old_wallet + $amount;
        Staff::where('id',$id)->update([ 'wallet' => $new_wallet ]);
        
        return 1;
    }
}
