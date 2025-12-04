<?php

// app/Admin/Controllers/UserCategorySelectionController.php

namespace App\Admin\Controllers;

use App\UserCategorySelection;
use App\Category;
use App\SubCategory;
use App\CategoryItem;
use App\User;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;

class UserCategorySelectionController extends AdminController
{
    protected $title = 'User Category Selections';

    protected function grid()
    {
        $grid = new Grid(new UserCategorySelection);

        $grid->column('SelectionID', __('ID'));
        $grid->column('UserID', __('User'))->display(function($userId) {
            return User::find($userId)->name;
        });
        $grid->column('CategoryID', __('Category'))->display(function($categoryId) {
            return Category::find($categoryId)->CategoryName;
        });
        $grid->column('SubCategoryID', __('SubCategory'))->display(function($subCategoryId) {
            return SubCategory::find($subCategoryId)->SubCategoryName;
        });
        $grid->column('ItemID', __('Item'))->display(function($itemId) {
            return CategoryItem::find($itemId)->ItemName;
        });
        $grid->column('Timestamp', __('Timestamp'));
        $grid->column('AdditionalInfo', __('Additional Info'));

        return $grid;
    }

    protected function detail($id)
    {
        $show = new Show(UserCategorySelection::findOrFail($id));

        $show->field('SelectionID', __('ID'));
        $show->field('UserID', __('User'))->as(function($userId) {
            return User::find($userId)->name;
        });
        $show->field('CategoryID', __('Category'))->as(function($categoryId) {
            return Category::find($categoryId)->CategoryName;
        });
        $show->field('SubCategoryID', __('SubCategory'))->as(function($subCategoryId) {
            return SubCategory::find($subCategoryId)->SubCategoryName;
        });
        $show->field('ItemID', __('Item'))->as(function($itemId) {
            return CategoryItem::find($itemId)->ItemName;
        });
        $show->field('Timestamp', __('Timestamp'));
        $show->field('AdditionalInfo', __('Additional Info'));

        return $show;
    }

    protected function form()
    {
        $form = new Form(new UserCategorySelection);

        $form->select('UserID', __('User'))->options(User::all()->pluck('name', 'UserID'))->rules('required');
        $form->select('CategoryID', __('Category'))->options(Category::all()->pluck('CategoryName', 'CategoryID'))->rules('required');
        $form->select('SubCategoryID', __('SubCategory'))->options(SubCategory::all()->pluck('SubCategoryName', 'SubCategoryID'))->rules('required');
        $form->select('ItemID', __('Item'))->options(CategoryItem::all()->pluck('ItemName', 'ItemID'))->rules('required');
        $form->datetime('Timestamp', __('Timestamp'))->default(now())->rules('required');
        $form->textarea('AdditionalInfo', __('Additional Info'));

        return $form;
    }
}
