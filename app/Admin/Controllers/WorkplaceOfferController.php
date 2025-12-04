<?php

namespace App\Admin\Controllers;

use App\Workplace;
use App\Status;
use App\OfferType;
use App\Models\LuckyOffer;
use App\InstantOffer;
use App\Models\WorkplaceOffer;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;

class WorkplaceOfferController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Workplace Rewards';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new WorkplaceOffer());

        $grid->column('id', __('Id'));
        $grid->column('workplace_id', __('Workplace id'))->display(function($workplace_id){
            return Workplace::where('id',$workplace_id)->value('first_name');
        });
        $grid->column('title', __('Title'));
        $grid->column('description', __('Description'))->hide();
        //$grid->column('expiry_date', __('Expiry date'));
        $grid->column('view_status', __('View Status'))->display(function($status){
            if ($status == 0) {
                return "<span class='label label-danger'>Not Viewed</span>";
            } else if ($status == 1) {
                return "<span class='label label-info'>Viewed by Workplace</span>";
            }
        });
        
        $grid->column('status', __('Status'))->display(function($status){
            $status_name = Status::where('id',$status)->value('name');
            if ($status == 1) {
                return "<span class='label label-success'>$status_name</span>";
            } else {
                return "<span class='label label-danger'>$status_name</span>";
            }
        });
        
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
            $statuses = Status::pluck('name','id'); 
            $workplaces = Workplace::pluck('first_name', 'id');

            $filter->equal('workplace_id', 'Workplace id')->select($workplaces);
            $filter->like('title', 'Title');        
            $filter->like('description', 'Description');        
            //$filter->like('expiry_date', 'Expiry date');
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
        $form = new Form(new WorkplaceOffer());

         $statuses = Status::pluck('name','id'); 
         $workplaces = Workplace::pluck('first_name', 'id');
         $types = OfferType::pluck('type', 'id');
         $get_offer = OfferType::pluck('type', 'id');

        $form->select('workplace_id', __('Workplace id'))->options($workplaces)->rules(function ($form) {
                    return 'required';
                });
        $form->text('title', __('Title'))->rules(function ($form) {
                    return 'required';
                });
        $form->textarea('description', __('Description'))->rules(function ($form) {
                    return 'required';
                });
        $form->text('title_ar', __('Title Arabic'));
        $form->textarea('description_ar', __('Description Arabic'));
        
        $form->select('type', __('Type'))->load('ref_id', '/admin/get_offers', 'id', 'offer_name')->options($types)->rules(function ($form) {
            return 'required';
        });
        $form->select('ref_id', __('Ref id'))->options(function(){
            if($this->type == 1){
                return InstantOffer::pluck('offer_name','id');
            }else if($this->type == 2){
                return LuckyOffer::pluck('offer_name','id');
            }
        });
        
        $form->select('view_status', __('View Status'))->options(['0' => 'Not Viewed', '1'=> 'Viewed by Workplace'])->default(0)->rules(function ($form) {
            return 'required';
        });
        $form->select('status', __('Status'))->options($statuses)->default(1)->rules(function ($form) {
            return 'required';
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
}
