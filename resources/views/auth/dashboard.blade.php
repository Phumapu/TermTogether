@extends('layouts.app')

@section('title', 'Author Dashboard')

@section('content')
<section class="global-page-header">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="block">
                    <h2>Dashboard</h2>
                    <ol class="breadcrumb">
                        <li><a href="{{ url('/') }}"><i class="ion-ios-home"></i> Home</a></li>
                        <li class="active">Dashboard</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="container">
    <div class="row" style="margin-top:24px;">
        <div class="col-md-6">
            <div class="panel panel-default">
                <div class="panel-heading"><strong>Statistics</strong></div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="well text-center">
                                <h3>{{ $dictionaryCount ?? 0 }}</h3>
                                <p>Dictionaries</p>
                                <a href="{{ route('author.dictionaries') }}" class="btn btn-primary btn-sm">Manage Dictionaries</a>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="well text-center">
                                <h3>{{ $termCount ?? 0 }}</h3>
                                <p>Terms</p>
                                <a href="{{ route('terms.of.author') }}" class="btn btn-primary btn-sm">Browse Terms</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="panel panel-default">
                <div class="panel-heading"><strong>Quick Actions</strong></div>
                <div class="panel-body">
                    <a href="{{ route('dictionaries.create') }}" class="btn btn-success">Create New Dictionary</a>
                    <a href="{{ route('profile') }}" class="btn btn-default">Edit Profile</a>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="panel panel-default">
                <div class="panel-heading"><strong>Recent Activity</strong></div>
                <div class="panel-body">
                    <p>No recent activity to show.</p>
                    <!-- Optionally add a list of recent terms or dictionaries -->
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

