<?php

namespace App\Admin\Controllers;

use App\Http\Controllers\Controller;
use App\Branch;
use App\Models\Zone;
use Encore\Admin\Auth\Database\Administrator;
use Illuminate\Http\Request;
use Encore\Admin\Controllers\HasResourceActions;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;
use Encore\Admin\Layout\Content;

class BranchController extends Controller
{
    use HasResourceActions;

    /**
     * Display a list of branches.
     *
     * @return Content
     */
    public function index(Content $content)
    {
        return $content
            ->header('Branches')
            ->description('View and manage branches')
            ->body($this->grid());
    }

    /**
     * Show the details of a branch.
     *
     * @param int $id
     * @param Content $content
     * @return Content
     */
    public function show($id, Content $content)
    {
        return $content
            ->header('Branch Details')
            ->description('View branch details')
            ->body($this->detail($id));
    }

    /**
     * Make a show builder for branches.
     *
     * @param int $id
     * @return Show
     */
    protected function detail($id)
    {
        $show = new Show(Branch::findOrFail($id));

        $show->field('id', 'ID');
        $show->field('name', 'Branch Name');
        $show->field('address', 'Address');
        $show->field('zone.name', 'Zone');
        $show->field('admin.username', 'Admin');
        $show->field('created_at', 'Created At');
        $show->field('updated_at', 'Updated At');

        return $show;
    }

    /**
     * Create interface for a new branch.
     *
     * @return Content
     */
    public function create(Content $content)
    {
        return $content
            ->header('Create New Branch')
            ->description('Create a new branch')
            ->body($this->form());
    }

    /**
     * Edit interface for a branch.
     *
     * @param int $id
     * @param Content $content
     * @return Content
     */
    public function edit($id, Content $content)
    {
        return $content
            ->header('Edit Branch')
            ->description('Modify the details of the branch')
            ->body($this->form()->edit($id));
    }

    /**
     * Update the branch in storage.
     *
     * @param Request $request
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $id)
    {
        $branch = Branch::findOrFail($id);
        
        // Debugging: Log the request data
        \Log::info('Branch update request data: ', $request->all());

        // Update the branch details
        $branch->update($request->all());

        // Debugging: Log the updated branch data
        \Log::info('Updated branch data: ', $branch->toArray());

        return redirect()->route('admin.branches.index')->with('success', 'Branch updated successfully!');
    }

    /**
     * Make a grid builder for branches.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new Branch);

        $grid->id('ID');
        $grid->column('name', 'Branch Name');
        $grid->column('zone.name', 'Zone');
        $grid->column('admin_id', 'Admin')->display(function ($adminId) {
            $admin = Administrator::find($adminId);
            return $admin ? $admin->username : 'No admin assigned';
        });
        $grid->column('address', 'Address');

        $grid->actions(function ($actions) {
            $actions->disableView();
            $actions->disableDelete();
        });

        return $grid;
    }

    /**
     * Make a form builder for branches.
     *
     * @return Form
     */
    protected function form()
    {
        $form = new Form(new Branch);

        $form->display('id', 'ID');
        $form->text('name', 'Branch Name')->rules('required');
        $form->textarea('address', 'Address')->rules('required');
        $form->select('zone_id', 'Zone')
            ->options(Zone::pluck('name', 'id'))
            ->rules('required');
        $form->select('admin_id', 'Admin')
            ->options(Administrator::pluck('username', 'id'))
            ->rules('required');

        return $form;
    }
}
