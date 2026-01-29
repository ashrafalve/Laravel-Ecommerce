@extends('admin.layouts.app')

@section('title', $title ?? ucfirst(request()->segment(3)) . ' Management')

@section('toolbar')
    @yield('actions')
@endsection

@section('content')
    <div class="container-fluid">
        @yield('header')
        
        <div class="row">
            <div class="col-12">
                @yield('table')
                
                @yield('form')
                
                @yield('details')
            </div>
        </div>
    </div>
@endsection