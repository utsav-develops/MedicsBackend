<?php

namespace App\Admin\Controllers;

use App\TcpAcceptance;
use App\UserType;
use App\Status;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Grid;

use App\PrivacyPolicy;

class TcpAcceptanceController extends AdminController
{
    protected $title = 'TCP Acceptance';

    protected function grid()
    {
        $grid = new Grid(new TcpAcceptance);

        // Assuming that TcpAcceptance has 'staff_id', 'workplace_id', 'privacy_policy_id', 'accepted_at', and 'status'
        $grid->column('id', __('Id'))->sortable();
        $grid->column('staff_id', __('Staff ID'))->sortable(); // You may want to use a relation to display a name
        $grid->column('workplace_id', __('Workplace ID'))->sortable(); // You may want to use a relation to display a name
        $grid->column('privacy_policy_id', __('Privacy Policy'))->display(function ($policyId) {
            // Assuming you want to display the policy title instead of ID
            return PrivacyPolicy::find($policyId)->title;
        });
        $grid->column('accepted_at', __('Accepted At'));
        $grid->column('status', __('Status'))->display(function ($status) {
            // Assuming status is a boolean
            return $status ? 'Accepted' : 'Pending';
        });
        $grid->disableCreateButton();

        // Customize the grid actions, filters, and tools as required
        // ...

        return $grid;
    }

    // If you want to provide the ability to view detailed acceptance records, you could create a show() method.
    // ...

    // If you need to provide the ability to manually create or edit acceptances, add form() method.
    // ...

    // Since you are likely not creating or editing acceptances, you might not need a form() method.
}
