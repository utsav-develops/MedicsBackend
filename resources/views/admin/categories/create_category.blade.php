@extends('admin::index')

@section('content')
    <div class="box box-info">
        <div class="box-header with-border">
            @if(is_object($form) && method_exists($form, 'title'))
                <h3 class="box-title">{{ $form->title() }}</h3>
            @else
                <h3 class="box-title">Form Title Not Available</h3>
            @endif
        </div>
        <div class="box-body">
            @if(is_object($form) && method_exists($form, 'open'))
                {!! $form->open(['class' => 'form-horizontal']) !!}
                <div class="fields-group">
                    @foreach($form->fields() as $field)
                        {!! $field->render() !!}
                    @endforeach
                </div>
                {!! $form->submitButton() !!}
                {!! $form->resetButton() !!}
                {!! $form->hiddenFields() !!}
                {!! $form->close() !!}
            @else
                <p>Form is not available.</p>
            @endif
        </div>
    </div>
@endsection
