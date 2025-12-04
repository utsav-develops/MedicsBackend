<?php

namespace App\Admin\Controllers;

use App\Work;
use App\Models\PaymentHistory;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;

class PaymentHistoryController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Payment History';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new PaymentHistory());

        $grid->column('id', __('Id'));
        $grid->column('work_id', __('Work'))->display(function($work_id){
            return Work::where('id',$work_id)->value('work_id');
        });
        $grid->column('mode', __('Mode'));
        $grid->column('amount', __('Amount'));
        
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
            $works = Work::pluck('work_id', 'id');

            $filter->equal('work_id', 'Work')->select($works);
            $filter->like('mode', 'Mode');
            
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
        $form = new Form(new PaymentHistory());

        $works = Work::pluck('work_id', 'id');

        $form->select('work_id', __('Work'))->options($works)->rules(function ($form) {
            return 'required';
        });
        $form->text('mode', __('Mode'))->rules(function ($form) {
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
