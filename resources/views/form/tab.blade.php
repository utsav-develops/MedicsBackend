@include('templates.header')

<div class="nav-tabs-custom">
    <ul class="nav nav-tabs">
        @foreach($tabs as $tab)
            <li @if($loop->first) class="active" @endif>
                <a href="#tab-{{ $tab['id'] }}" data-toggle="tab">{{ $tab['title'] }}</a>
            </li>
        @endforeach
    </ul>
    <div class="tab-content fields-group">
        @foreach($tabs as $tab)
            <div class="tab-pane @if($loop->first) active @endif" id="tab-{{ $tab['id'] }}">
                {!! $tab['content'] !!}
            </div>
        @endforeach
    </div>
</div>
