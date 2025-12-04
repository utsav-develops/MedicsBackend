<?php

namespace App\Admin\Controllers;

use App\Models\Category;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Layout\Content;

class CategoryController extends AdminController
{
    protected $title = 'Categories';

    protected function grid()
    {
        $grid = new Grid(new Category);

        $grid->column('CategoryID', __('ID'));
        $grid->column('CategoryName', __('Name'));
        $grid->column('CategoryIcon', __('Icon'))->image();
        $grid->column('CategoryColor', __('Color'))->display(function ($color) {
            return "<span style='color: {$color};'>{$color}</span>";
        });

        $grid->actions(function ($actions) {
            $actions->disableView();
        });

        $grid->filter(function ($filter) {
            $filter->like('CategoryName', 'Name');
        });

        return $grid;
    }

    protected function form()
    {
        $form = new Form(new Category);

        $form->text('CategoryName', __('Name'))->rules('required|max:255');
        $form->image('CategoryIcon', __('Icon'))->rules('required|image');
        $form->color('CategoryColor', __('Color'))->rules('required');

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
            ->title('Create Category')
            ->description('Create a new Category')
            ->body($this->form());
    }

    public function store()
    {
        return $this->form()->store();
    }

    public function edit($id, Content $content)
    {
        return $content
            ->title('Edit Category')
            ->description('Edit an existing Category')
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
