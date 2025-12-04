<?php

namespace App\Admin\Controllers;

use App\Models\CategoryItem;
use App\Models\SubCategory;
use App\Models\Category;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Layout\Content;

class CategoryItemController extends AdminController
{
    protected $title = 'Category Items';

    protected function grid()
    {
        $grid = new Grid(new CategoryItem);

        $grid->model()->with(['subcategory.category', 'options']);

        $grid->column('ItemID', __('ID'));
        $grid->column('ItemName', __('Item Name'));
        $grid->column('SubCategoryID', __('SubCategory'))->display(function ($subCategoryId) {
            $subCategory = SubCategory::find($subCategoryId);
            return $subCategory ? $subCategory->SubCategoryName : '-';
        });
        $grid->column('CategoryName', __('Category'))->display(function () {
            $subCategory = $this->subcategory;
            $category = $subCategory ? $subCategory->category : null;
            return $category ? $category->CategoryName : '-';
        });
        $grid->column('Details', __('Details'));
        $grid->column('Options', __('Options'))->display(function () {
            return $this->options->pluck('OptionText')->implode(', ');
        });
        $grid->column('CategoryColor', __('Category Color'))->display(function () {
            $subCategory = $this->subcategory;
            $category = $subCategory ? $subCategory->category : null;
            return $category ? "<span style='color: {$category->CategoryColor};'>{$category->CategoryColor}</span>" : '-';
        });

        $grid->actions(function ($actions) {
            $actions->disableView();
        });

        $grid->filter(function ($filter) {
            $filter->like('ItemName', 'Item Name');
            $filter->equal('SubCategoryID', 'SubCategory')->select(SubCategory::all()->pluck('SubCategoryName', 'SubCategoryID'));
            $filter->equal('subcategory.category.CategoryID', 'Category')->select(Category::all()->pluck('CategoryName', 'CategoryID'));
        });

        return $grid;
    }

    protected function form()
    {
        $form = new Form(new CategoryItem);

        $form->select('SubCategoryID', __('SubCategory'))
            ->options(SubCategory::all()->pluck('SubCategoryName', 'SubCategoryID'))
            ->rules('required');
        $form->text('ItemName', __('Item Name'))->rules('required|max:255');
        $form->textarea('Details', __('Details'))->rules('required');
        
        $form->hasMany('options', function (Form\NestedForm $form) {
            $form->text('OptionText', __('Option Text'))->rules('required');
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
            ->title('Create Category Item')
            ->description('Create a new Category Item')
            ->body($this->form());
    }

    public function store()
    {
        return $this->form()->store();
    }

    public function edit($id, Content $content)
    {
        return $content
            ->title('Edit Category Item')
            ->description('Edit an existing Category Item')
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
