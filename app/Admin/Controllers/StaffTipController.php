<?php

namespace App\Admin\Controllers;

use App\Models\StaffTip;
use App\Workplace;
use App\Staff;
use App\PaymentMethod;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;

class StaffTipController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Staff Tips';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new StaffTip());

        $grid->column('id', __('Id'));
        $grid->column('workplace_id', __('Workplace'))->display(function($workplace_id){
            $workplace_name = Workplace::where('id',$workplace_id)->value('first_name');
            return $workplace_name;
        });
        $grid->column('staff_id', __('Staff'))->display(function($staff_id){
            $staff_name = Staff::where('id',$staff_id)->value('first_name');
            return $staff_name;
        });
        $grid->column('tip_mode', __('Tip Mode'))->display(function($tip_mode){
            $staff_name = PaymentMethod::where('id',$tip_mode)->value('payment');
            return $staff_name; 
        });
        $grid->column('tip', __('Tip'))->display(function($tip){
            return $tip;
        });
        $grid->disableActions();
        $grid->disableRowSelector();
        $grid->disableCreateButton();
        $grid->disableExport();
        
        $grid->filter(function ($filter) {
            $workplaces = Workplace::pluck('first_name', 'id');
            $staffs = Staff::pluck('first_name', 'id');
            
            $filter->equal('workplace_id', 'Workplace')->select($workplaces);
            $filter->equal('staff_id', 'Staffs')->select($staffs);
            
        });

        return $grid;
    }
}
