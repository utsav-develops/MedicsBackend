<?php

namespace App\Admin\Controllers;

use App\Models\StaffHiringRateManagement;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;

class StaffHiringRateManagementController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Staff Hiring Rate Management';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new StaffHiringRateManagement());

        $grid->column('id', __('Id'));
        $grid->column('base_rate', __('Base Rate'));
        $grid->column('base_hours', __('Base Hours'));
        $grid->column('extra_hour_charge', __('Extra Hour Charge'));

        if(env('MODE') == 'DEMO'){
            $grid->disableActions();
            $grid->disableRowSelector();
            $grid->disableCreateButton();
        }else{
            $grid->actions(function ($actions) {
                $actions->disableView();
                $actions->disableDelete();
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
        $form = new Form(new StaffHiringRateManagement());

        $form->decimal('base_rate', __('Base Rate'));
        $form->text('base_hours', __('Base Hours'));
        $form->decimal('extra_hour_charge', __('Extra Hour Charge'));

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
