@extends('layouts.master-other')

@section('content')
<!--<div class="row">
    <div class="col-md-12">
        <h1>Welcome to the Application</h1>
        <p>This is the main page of the application. You can navigate through the menu to access different features.</p>
    </div>
</div>-->
@if(Auth::check() && (Auth::user()->hasRole('ROLE_DELIBERATION') || Auth::user()->hasRole('Administrateur') ) )
    @include('admin.dashboards.dashboard-deliberation') <!-- inclus resources\views\admin\dashboards\dashboard-deliberation.blade.php --->

@endif
@endsection
