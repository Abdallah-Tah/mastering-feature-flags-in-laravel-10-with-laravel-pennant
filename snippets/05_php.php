@if (feature('new-dashboard'))
    @include('dashboard.new')
@else
    @include('dashboard.old')
@endif
