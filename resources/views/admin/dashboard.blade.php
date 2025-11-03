@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
<h1>NextWave Studio</h1>
@stop

@section('content')
<div class="row">
    <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h3>{{ $stats['services'] }}</h3>
                <p>Active Services</p>
            </div>
            <div class="icon">
                <i class="fas fa-cogs"></i>
            </div>
            <a href="{{ route('services.index') }}" class="small-box-footer">
                More info <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>{{ $stats['sliders'] }}</h3>
                <p>Active Slides</p>
            </div>
            <div class="icon">
                <i class="fas fa-images"></i>
            </div>
            <a href="{{ route('sliders.index') }}" class="small-box-footer">
                More info <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3>{{ $stats['testimonials'] }}</h3>
                <p>Testimonials</p>
            </div>
            <div class="icon">
                <i class="fas fa-comments"></i>
            </div>
            <a href="{{ route('testimonials.index') }}" class="small-box-footer">
                More info <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-danger">
            <div class="inner">
                <h3>{{ $stats['faqs'] }}</h3>
                <p>FAQ Items</p>
            </div>
            <div class="icon">
                <i class="fas fa-question-circle"></i>
            </div>
            <a href="{{ route('faqs.index') }}" class="small-box-footer">
                More info <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>
</div>

<div class="row">
    <!-- Direct Chat -->
    <div class="col-md-6">
        <div class="card card-success card-outline direct-chat direct-chat-success">
            <div class="card-header">
                <h3 class="card-title">Direct Chat</h3>
                <div class="card-tools">
                    <span title="3 New Messages" class="badge bg-success">3</span>
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-minus"></i>
                    </button>
                    <button type="button" class="btn btn-tool" title="Contacts" data-widget="chat-pane-toggle">
                        <i class="fas fa-comments"></i>
                    </button>
                    <button type="button" class="btn btn-tool" data-card-widget="remove">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <!-- chat messages -->
                <div class="direct-chat-messages">
                    <div class="direct-chat-msg">
                        <div class="direct-chat-infos clearfix">
                            <span class="direct-chat-name float-left">Kai Kamal</span>
                            <span class="direct-chat-timestamp float-right">16 Sep 9:10 am</span>
                        </div>
                        <img class="direct-chat-img" src="{{ asset('image/bang kai.jpg') }}" alt="Message User Image"
                            style="width:40px; height:40px; object-fit:cover; border-radius:50%;">
                        <div class="direct-chat-text">
                            Hi, I’m Kai, a new client. Could we meet today to discuss the project?
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <form action="#" method="post">
                    <div class="input-group">
                        <input type="text" name="message" placeholder="Type Message ..." class="form-control">
                        <span class="input-group-append">
                            <button type="submit" class="btn btn-success">Send</button>
                        </span>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Social Widget -->
    <div class="col-md-6">
        <div class="card card-widget widget-user">
            <div class="widget-user-header text-white" style="background: url('{{ asset('image/Office-Building.jpg') }}') center center;">
                <h3 class="widget-user-username text-right">NextWave Studio</h3>
                <h5 class="widget-user-desc text-right">Creative Arts Company</h5>
            </div>
            <div class="widget-user-image">
                <img class="img-circle" src="{{ asset('image/bg-logo.webp') }}" alt="User Avatar"
                    style="width:100px; height:100px; object-fit:cover; border-radius:50%;">
            </div>
            <div class="card-footer">
                <div class="row">
                    <div class="col-sm-4 border-right">
                        <div class="description-block">
                            <h5 class="description-header">3,200</h5>
                            <span class="description-text">SALES</span>
                        </div>
                    </div>
                    <div class="col-sm-4 border-right">
                        <div class="description-block">
                            <h5 class="description-header">13,000</h5>
                            <span class="description-text">FOLLOWERS</span>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="description-block">
                            <h5 class="description-header">35</h5>
                            <span class="description-text">PRODUCTS</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@stop