<?php

namespace App\Admin\Controllers;

use App\Models\SubCategory;
use App\Models\Category;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Layout\Content;

class SubCategoryController extends AdminController
{
    protected $title = 'Sub Categories';

    protected function grid()
    {
        $grid = new Grid(new SubCategory);

        $grid->model()->with(['category']);

        $grid->column('SubCategoryID', __('ID'));
        $grid->column('SubCategoryName', __('Name'));
        $grid->column('CategoryID', __('Category'))->display(function ($categoryID) {
            $category = Category::find($categoryID);
            return $category ? $category->CategoryName : '-';
        });
        $grid->column('SubCategoryIcon', __('Icon'))->display(function ($icon) {
            return "<img src='/uploads/{$icon}' style='width:30px;height:30px;'>";
        });

        $grid->actions(function ($actions) {
            $actions->disableView();
        });

        $grid->filter(function ($filter) {
            $filter->like('SubCategoryName', 'Name');
            $filter->equal('CategoryID', 'Category')->select(Category::all()->pluck('CategoryName', 'CategoryID'));
        });

        return $grid;
    }

    protected function form()
    {
        $form = new Form(new SubCategory);

        $form->select('CategoryID', __('Category'))
            ->options(Category::all()->pluck('CategoryName', 'CategoryID'))
            ->rules('required');
        $form->text('SubCategoryName', __('Name'))->rules('required|max:255');
        $form->image('SubCategoryIcon', __('Icon'))->rules('required|image');

        $form->hasMany('items', __('Category Items'), function (Form\NestedForm $form) {
            $form->text('ItemName', __('Item Name'))->rules('required|max:255');
        $form->textarea('Details', __('Details')); // Removed 'required' rule
        });

        $form->tools(function (Form\Tools $tools) {
            $tools->disableView();
        });

        $form->footer(function (Form\Footer $footer) {
            $footer->disableViewCheck();
            $footer->disableEditingCheck();
            $footer->disableCreatingCheck();
        });

        return $form;
    }

    public function create(Content $content)
    {
        return $content
            ->title('Create Sub Category')
            ->description('Create a new Sub Category')
            ->body($this->form());
    }

    public function store()
    {
        return $this->form()->store();
    }

    public function edit($id, Content $content)
    {
        return $content
            ->title('Edit Sub Category')
            ->description('Edit an existing Sub Category')
            ->body($this->form()->edit($id));
    }

    public function update($id)
    {
        return $this->form()->update($id);
    }

    public function destroy($id)
    {
        return $this->form()->destroy($id);
    }
}
