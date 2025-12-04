<?php

namespace App\Admin\Controllers;

use App\Models\WorkplaceFavourite;
use App\Workplace;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;

class WorkplaceFavouriteController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Workplace Favourites';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new WorkplaceFavourite());

        $grid->column('id', __('Id'));
        $grid->column('workplace_id', __('Workplace'))->display(function($workplace){
            $workplace_name = Workplace::where('id',$workplace)->value('first_name');
            return $workplace_name;
        });
        $grid->column('address', __('Address'));
        $grid->column('lat', __('Lat'));
        $grid->column('lng', __('Lng'));
        $grid->column('approval_status', __('Approval Status'));
        $grid->column('Address_Image', __('Address Image'));
        
        if(env('MODE') == 'DEMO'){
            $grid->disableActions();
            $grid->disableRowSelector();
            $grid->disableCreateButton();
        }else{
            $grid->actions(function ($actions) {
                $actions->disableView();
            });
        }

        $grid->filter(function ($filter) {
            $workplace = Workplace::pluck('first_name', 'id');
        
            $filter->equal('workplace_id', 'Workplace')->select($workplace);
            $filter->equal('type', 'Type')->select([1 => 'Pickup Location', 2 => 'Drop Location']);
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
        $form = new Form(new WorkplaceFavourite());

        $form->number('workplace_id', __('Workplace id'));
        $form->text('address', __('Address'));
        $form->text('lat', __('Lat'));
        $form->text('lng', __('Lng'));
        $form->image('Address_Image', __('Address Image'))->move('workplaces/')->uniqueName()->rules('required');
        $form->select('approval_status', __('Approval Status'))
        ->options([
            'Waiting For Upload' => 'Waiting For Upload',
            'Waiting for Approval' => 'Waiting for Approval',
            'Approved' => 'Approved',
            'Rejected' => 'Rejected'
        ])
        ->default('Waiting For Upload');





        return $form;
    }
}
