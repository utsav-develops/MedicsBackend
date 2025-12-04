<?php

namespace App\Admin\Controllers;

use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Illuminate\Http\Request;
use App\Task;

class TaskController extends AdminController
{
    // ... other methods ...

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
protected function grid()
{
    $grid = new Grid(new Task);

    // Custom styling for the ID column
    $grid->column('id', __('ID'))->sortable()->display(function ($id) {
        $style = $this->is_completed ? 'color:green;' : 'color:red;';
        return "<span style='{$style}'>{$id}</span>";
    });

    $grid->column('description', __('Description'));

    // Custom checkbox column for Completed
    $grid->column('is_completed', __('Completed'))->display(function ($is_completed) {
        $checked = $is_completed ? 'checked' : '';
        $color = $is_completed ? 'green' : 'red';
    return "<div style='text-align:center; background-color:{$color};'><input type='checkbox' class='grid-completed-checkbox' data-id='{$this->id}' {$checked} disabled style='transform:scale(1.5);' /></div>";
})->sortable();

// Add a filter for the `is_completed` column
$grid->filter(function ($filter) {
    $filter->equal('is_completed', 'Completed')->select([
        1 => 'Completed',
        0 => 'Not completed',
    ]);
});

    $grid->column('created_at', __('Created at'))->display(function ($created_at) {
        return date('Y-m-d H:i', strtotime($created_at));
    })->sortable();

    $grid->column('updated_at', __('Updated at'))->display(function ($updated_at) {
        return date('Y-m-d H:i', strtotime($updated_at));
    })->sortable();

    // Script for handling the checkbox state change
    $grid->script = <<<SCRIPT
$(document).ready(function () {
    $('.grid-completed-checkbox').on('change', function () {
        var id = $(this).data('id');
        var completed = $(this).is(':checked') ? 1 : 0;
        var token = $('meta[name="csrf-token"]').attr('content'); 
        $.ajax({
            method: 'POST',
            url: '/admin/tasks/' + id + '/complete',
            data: {
                _token: token,
                is_completed: completed
            },
            success: function () {
                $.pjax.reload('#pjax-container');
                toastr.success('Task updated successfully.');
                var cell = $(this).closest('td');
                if(completed) {
                    cell.css('background-color', 'green');
                } else {
                    cell.css('background-color', 'red');
                }
            }.bind(this) // bind this to function to maintain checkbox context
        });
    });
});
SCRIPT;

    return $grid;
}



    /**
     * Make a form builder.
     *
     * @return Form
     */
    protected function form()
    {
        $form = new Form(new Task);

        $form->text('description', __('Description'))->rules('required|string|max:255');
        $form->switch('is_completed', __('Completed'));

        return $form;
    }

    /**
     * Mark a task as completed or not based on checkbox.
     *
     * @param Request $request
     * @param Task $task
     * @return \Illuminate\Http\JsonResponse
     */
    public function markAsCompleted(Request $request, $taskId)
    {
        $task = Task::findOrFail($taskId);
        $isCompleted = $request->input('is_completed', false);
        $task->update(['is_completed' => $isCompleted]);

        return response()->json(['status' => true, 'message' => 'Task updated successfully.']);
    }

   
}


