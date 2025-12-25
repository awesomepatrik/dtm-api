@extends('layouts.app')

@section('title', 'Home')

@section('content')
<div class="container">
    <div class="row justify-content-center mb-5">
        <div class="col-md-8">
            <div class="card mb-4" style="height: 300px">
                <div class="card-header">
                    <div class="card-title">
                        <i class="fas fa-clipboard-list text-primary"></i> Danske Log
                        for: <span class="text-dar">{{ date('M d, Y') }} </span>
                    </div>
                </div>
                <div class="card-body overflow-auto">
                    @if(!$dansket_log->isEmpty())
                        <table class="table table-hover table-sm" id="clients-table">
                            <thead>
                                <tr>
                                    <th style="width:65px">Time</th>
                                    <th>Type</th>
                                    <th>From</th>
                                    <th>Message</th>
                                </tr>
                            </thead>
                            <tbody>
                            @foreach($dansket_log as $log)
                                <tr>
                                    <td class="text-center"><small>{{ date('g:i A', strtotime($log->time)) }}</small></td>
                                    <td class="text-center">
                                        <span class="badge badge-pill {{ $log->type == 'error' ? 'badge-danger' : 'badge-'.$log->type }}">
                                            {{ $log->type }}
                                        </span>
                                    </td>
                                    <td class="text-muted text-center"><small>{{ $log->from }}</small></td>
                                    <td class="{{ $log->type == 'error' ? 'text-danger' : 'text-muted' }} more">
                                        {{ $log->message }}
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    @else
                        <span class="text-success">No log for today.</span>
                    @endif
                </div>
            </div>
            <div class="card mb-4" style="height: 300px">
                <div class="card-header">
                    <div class="card-title">
                        <i class="fas fa-exclamation-triangle text-danger"></i> Error Log
                        for: <span class="text-dar">{{ date('M d, Y') }} </span>
                    </div>
                </div>
                <div class="card-body overflow-auto">
                    @if(!$dansket_error_log->isEmpty())
                        <table class="table table-hover table-sm" id="clients-table">
                            <thead>
                                <tr>
                                    <th style="width: 65px;">Time</th>
                                    <th style="width: 65px;">Type</th>
                                    <th style="width: 65px;">From</th>
                                    <th>Message</th>
                                </tr>
                            </thead>
                            <tbody>
                            @foreach($dansket_error_log as $log)
                                <tr>
                                    <td class="text-center"><small>{{ date('g:i A', strtotime($log->time)) }}</small></td>
                                    <td class="text-center">
                                        <span class="badge badge-pill {{ $log->type == 'error' ? 'badge-danger' : 'badge-'.$log->type }}">
                                            {{ $log->type }}
                                        </span>
                                    </td>
                                    <td class="text-muted text-center"><small>{{ $log->from }}</small></td>
                                    <td class="{{ $log->type == 'error' ? 'text-danger' : 'text-muted' }} more">
                                        {{ $log->message }}
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    @else
                        <span class="text-success">No log for today.</span>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header">
                    <div class="card-title">
                        <i class="fa fa-history text-success"></i> Activity Log
                    </div>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        @foreach($activities as $activity)
                            <li class="list-group-item text-secondary">
                                <div style="line-height: 1.0rem;">
                                    <span class="text-navy">
                                        {{ Auth::id()==$activity->causer_id ? 'You' : $activity->causer->name }}
                                    </span>
                                    <span>
                                        {{ $activity->description }}
                                        {{ $activity->log_name!='auth' ? ($activity->description=="created" ? " a new " : " an existing ") : '' }}
                                    </span>
                                    @if($activity->log_name!='auth')
                                        @if($activity->subject)
                                            <a href="{{ $activity->subject->getShowRoute() ?? '#' }}"> {{$activity->log_name}}</a>.
                                        @else
                                            {{$activity->log_name}}.
                                        @endif
                                    @endif
                                 </div>
                                 <small class="text-success">
                                    {{ ucfirst($activity->created_at->diffForHumans(
                                         ['options'=>Carbon\Carbon::JUST_NOW |
                                         Carbon\Carbon::ONE_DAY_WORDS |
                                         Carbon\Carbon::TWO_DAY_WORDS])) }}
                                    {{ $activity->created_at < today() ? ' at '.date('h:i A', strtotime($activity->created_at)) : '' }}
                                </small>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('after-scripts')
<script>
    $(document).ready(function() {
    // Configure/customize these variables.
    var maxLength = 100;  // How many characters are shown by default
    var ellipsestext = "...";
    var moretext = "[more >>]";
    var lesstext = "[<< less]";

    $('.more').each(function() {
        var content = $.trim($(this).text());

        if(content.length > maxLength) {
            var c = content.substring(0, maxLength);
            var h = content.substring(maxLength, content.length);

            var html = c + '<span class="moreellipses">'+ ellipsestext +'</span><span class="morecontent">' + h + '</span><small><a href="" class="morelink"> ' + moretext + '</a></small>';

            $(this).html(html);
        }

    });

    $(".morelink").click(function(){
        if($(this).hasClass("less")) {
            $(this).removeClass("less");
            $('.moreellipses').show();
            $(this).html(moretext);
        } else {
            $('.moreellipses').hide();
            $(this).addClass("less");
            $(this).html(lesstext);
        }
        $(this).parent().prev().toggle();
        $(this).prev().toggle();
        return false;
    });
});
</script>

@endpush
