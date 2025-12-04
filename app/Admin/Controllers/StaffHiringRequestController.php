<?php

namespace App\Admin\Controllers;

use App\Work;
use App\Workplace;
use App\Staff;
use App\StaffSpeciality;
use App\PaymentMethod;
use App\Models\StaffHiringStatus;
use App\Models\StaffHiringRequest;
use App\Models\StaffHiringRequestStaffs;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StaffHiringRequestController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Staff Hiring Requests';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new StaffHiringRequest());

        $grid->column('id', __('Id'));
        $grid->column('workplace_id', __('Workplace Id'))->display(function($workplace){
            return Workplace::find($workplace)->first_name;
        });
        $grid->column('staffs', __('Staffs'))->display(function() {
            return $this->staff_names->join(', ');
        });
        $grid->column('pickup_location', __('Pickup location'));
        $grid->column('pickup_lat', __('Pickup lat'))->hide();
        $grid->column('pickup_lng', __('Pickup lng'))->hide();
        $grid->column('drop_location', __('Drop location'));
        $grid->column('drop_lat', __('Drop lat'))->hide();
        $grid->column('drop_lng', __('Drop lng'))->hide();
        $grid->column('pickup_date', __('Pickup date'));
        $grid->column('pickup_time', __('Pickup time'));
        $grid->column('drop_date', __('Drop date'));
        $grid->column('drop_time', __('Drop time'));
        $grid->column('payment_method', __('Payment Method'))->display(function($payment){
            return PaymentMethod::find($payment)->payment;
        });
        $grid->column('total', __('Total'));
        $grid->column('tax', __('Tax'))->hide();
        $grid->column('sub_total', __('Sub total'))->hide();
        $grid->column('status', __('Status'))->display(function($status){
            return StaffHiringStatus::find($status)->status_name;
        });

        if (env('MODE') == 'DEMO') {
            $grid->disableActions();
            $grid->disableRowSelector();
            $grid->disableCreateButton();
        } else {
            $grid->actions(function ($actions) {
                $actions->disableView();
                $actions->disableDelete();
            });
        }

        $grid->filter(function ($filter) {
            $statuses = StaffHiringStatus::pluck('status_name', 'id');
            $workplaces = Workplace::pluck('first_name', 'id');
            $staff = Staff::pluck('first_name', 'id');
            $payment_method = PaymentMethod::pluck('payment', 'id');

            $filter->disableIdFilter();
            $filter->equal('workplace_id', 'Workplace Name')->select($workplaces);
            $filter->equal('staffs', 'Staff Name')->select($staff);
            $filter->equal('payment_method', 'Payment Method')->select($payment_method);
            $filter->date('pickup_date', 'Pickup Date');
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
        $form = new Form(new StaffHiringRequest());

        $form->number('workplace_id', __('Workplace id'));
        $form->multipleSelect('staffs', __('Staffs'))->options(Staff::all()->pluck('first_name', 'id'));
        $form->textarea('pickup_location', __('Pickup location'));
        $form->text('pickup_lat', __('Pickup lat'));
        $form->text('pickup_lng', __('Pickup lng'));
        $form->textarea('drop_location', __('Drop location'));
        $form->text('drop_lat', __('Drop lat'));
        $form->text('drop_lng', __('Drop lng'));
        $form->date('pickup_date', __('Pickup date'))->default(date('Y-m-d'));
        $form->time('pickup_time', __('Pickup time'))->default(date('H:i:s'));
        $form->date('drop_date', __('Drop date'))->default(date('Y-m-d'));
        $form->time('drop_time', __('Drop time'))->default(date('H:i:s'));
        $form->decimal('total', __('Total'));
        $form->decimal('tax', __('Tax'));
        $form->decimal('sub_total', __('Sub total'));
        $form->number('status', __('Status'));

        $form->saved(function (Form $form) {
            $staff_hiring_request_id = $form->model()->id;
            $staff_ids = request()->input('staffs');

            // Detach existing staffs
            StaffHiringRequestStaffs::where('staff_hiring_request_id', $staff_hiring_request_id)->delete();

            // Attach new staffs
            foreach ($staff_ids as $staff_id) {
                StaffHiringRequestStaffs::create([
                    'staff_hiring_request_id' => $staff_hiring_request_id,
                    'staff_id' => $staff_id,
                ]);
            }
        });

        return $form;
    }
}
