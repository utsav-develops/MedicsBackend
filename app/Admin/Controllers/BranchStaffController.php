<?php

namespace App\Admin\Controllers;

use App\Staff;
use App\Status;
use App\Branch;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;
use Encore\Admin\Facades\Admin;

class BranchStaffController extends AdminController
{
    protected $title = 'Branch Staffs';

    protected function grid()
    {
        $grid = new Grid(new Staff);

        $admin = Admin::user();

        if ($admin->branch_id) {
            $grid->model()->where('branch_id', $admin->branch_id);
        }

        // Exclude staff with no branch assigned
        $grid->model()->whereNotNull('branch_id');

        $grid->column('id', __('Id'));
        $grid->column('first_name', __('First Name'));
        $grid->column('last_name', __('Last Name'));
        $grid->column('branch.name', __('Branch'));
        $grid->column('phone_number', __('Phone number'));
        $grid->column('email', __('Email'));
        $grid->column('password', __('Password'))->hide();
        $grid->column('profile_picture', __('Profile picture'))->hide();
        $grid->column('date_of_birth', __('Date of birth'))->hide();
        $grid->column('licence_number', __('Registration number'));
        $grid->column('id_proof', __('Id proof'))->hide();
        $grid->column('address', __('Address'))->hide();
        $grid->column('id_proof_status', __('Id Proof Status'))->display(function ($status) {
            $status_name = Status::where('id', $status)->value('name');
            if ($status == 14) {
                return "<span class='label label-warning'>$status_name</span>";
            } if ($status == 15) {
                return "<span class='label label-info'>$status_name</span>";
            } if ($status == 16) {
                return "<span class='label label-success'>$status_name</span>";
            } if ($status == 17) {
                return "<span class='label label-danger'>$status_name</span>";
            }
        });
        $grid->column('status', __('Status'))->display(function ($status) {
            $status_name = Status::where('id', $status)->value('name');
            if ($status == 1) {
                return "<span class='label label-success'>$status_name</span>";
            } else {
                return "<span class='label label-danger'>$status_name</span>";
            }
        });
        $grid->column('View Documents')->display(function () {
            return "<a href='/admin/view_documents/".$this->id."'><span class='label label-info'>View Documents</span></a>";
        });

        if (env('MODE') == 'DEMO') {
            $grid->disableActions();
            $grid->disableRowSelector();
            $grid->disableCreateButton();
        } else {
            $grid->disableCreateButton();
            $grid->actions(function ($actions) {
                $actions->disableView();
            });
        }

        $grid->filter(function ($filter) {
            $statuses = Status::where('type', 'general')->pluck('name', 'id');

            $filter->like('first_name', 'First Name');
            $filter->like('last_name', 'Last Name');
            $filter->equal('phone_number', 'Phone number');
            $filter->like('email', 'Email');
            $filter->equal('licence_number', 'Registration number');
            $filter->equal('online_status', 'Online Status')->select([1 => 'Online', 0 => 'Offline']);
            $filter->equal('status', 'Status')->select($statuses);
            $branches = Branch::all()->pluck('name', 'id');
            $filter->equal('branch_id', 'Select Branch')->select($branches);
        });

        return $grid;
    }

    protected function form()
    {
        $form = new Form(new Staff);

        $admin = Admin::user();

        if ($admin->branch_id) {
            $branches = Branch::where('id', $admin->branch_id)->pluck('name', 'id');
        } else {
            $branches = Branch::all()->pluck('name', 'id');
        }

        $statuses = Status::where('type', 'general')->pluck('name', 'id');
        $proof_statuses = Status::where('type', 'verification_status')->pluck('name', 'id');

        $form->text('first_name', __('First name'))->rules('required|max:250');
        $form->text('last_name', __('Last name'))->rules('required|max:250');
        $form->select('branch_id', __('Branch'))->options($branches);
        $form->text('phone_number', __('Phone number'))->rules('numeric|digits_between:6,20|required');
        $form->text('phone_with_code', __('Phone number with code'))->rules('required');
        $form->email('email', __('Email'))->rules('required|max:100');
        $form->password('password', __('Password'))->rules('required|max:250');
        $form->image('profile_picture', __('Profile picture'))->move('staffs')->uniqueName()->rules('required');
        $form->date('date_of_birth', __('Date of birth'))->default(date('Y-m-d'))->rules('required');
        $form->text('licence_number', __('Registration number'))->rules('required|max:250');
        $form->image('id_proof', __('Id proof'))->move('staffs/speciality_documents')->uniqueName()->rules('required|max:250');
        $form->select('id_proof_status', 'Id Proof Status')->default(15)->options($proof_statuses)->rules('required');
        $form->select('status', 'Status')->options($statuses)->default(1)->rules('required');

        $form->saving(function ($form) {
            if ($form->password && $form->model()->password != $form->password) {
                $form->password = $this->getEncryptedPassword($form->password);
            }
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

    public function getEncryptedPassword($input, $rounds = 12) {
        $salt = "";
        $saltchars = array_merge(range('A', 'Z'), range('a', 'z'), range(0, 9));
        for ($i = 0; 22 > $i; $i++) {
            $salt .= $saltchars[array_rand($saltchars)];
        }
        return crypt($input, sprintf('$2y$%2d$', $rounds) . $salt);
    }
}
