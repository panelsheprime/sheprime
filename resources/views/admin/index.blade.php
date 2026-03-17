@extends('layouts.admin')

@section('title')
    Administration
@endsection

@section('content-header')
    <h1>Administrative Overview<small>A quick glance at your system.</small></h1>
    <ol class="breadcrumb">
        <li><a href="{{ route('admin.index') }}">Admin</a></li>
        <li class="active">Index</li>
    </ol>
@endsection

@section('content')
<div class="row">
    <div class="col-xs-12">
        <div class="box
            @if($version->isLatestPanel())
                box-success
            @else
                box-danger
            @endif
        ">
            <div class="box-header with-border">
                <h3 class="box-title">System Information</h3>
            </div>
            <div class="box-body">
                @if ($version->isLatestPanel())
                    You are running sheprime version <code>{{ config('app.version') }}</code>. Your panel is up-to-date!
                @else
                    Your panel is <strong>not up-to-date!</strong> The latest available version is <code>{{ $version->getPanel() }}</code> and you are currently running version <code>{{ config('app.version') }}</code>.
                @endif
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-xs-6 col-sm-3 text-center">
        <a href="{{ route('index') }}"><button class="btn btn-warning" style="width:100%;"><i class="fa fa-fw fa-home"></i> Client Panel</button></a>
    </div>
    <div class="col-xs-6 col-sm-3 text-center">
        <a href="{{ route('admin.settings') }}"><button class="btn btn-primary" style="width:100%;"><i class="fa fa-fw fa-wrench"></i> Settings</button></a>
    </div>
    <div class="clearfix visible-xs-block">&nbsp;</div>
    <div class="col-xs-6 col-sm-3 text-center">
        <a href="{{ route('admin.servers') }}"><button class="btn btn-primary" style="width:100%;"><i class="fa fa-fw fa-server"></i> Servers</button></a>
    </div>
    <div class="col-xs-6 col-sm-3 text-center">
        <a href="{{ route('admin.users') }}"><button class="btn btn-success" style="width:100%;"><i class="fa fa-fw fa-users"></i> Users</button></a>
    </div>
</div>
@endsection
