@extends('master.back')

@section('content')
<div class="container-fluid">
    <div class="card mb-4">
        <div class="card-body">
            <div class="d-sm-flex align-items-center justify-content-between">
                <h3 class="mb-0 bc-title"><b>{{ __('Delivery Rates') }}</b></h3>
                <a class="btn btn-primary btn-sm" href="{{ route('back.delivery.create') }}">
                    <i class="fas fa-plus"></i> {{ __('Add') }}
                </a>
            </div>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-body">
            @include('alerts.alerts')
            <div class="gd-responsive-table">
                <table class="table table-bordered table-striped" id="admin-table" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>{{ __('Country') }}</th>
                            <th>{{ __('First Item Charge') }}</th>
                            <th>{{ __('Additional Item Charge') }}</th>
                            <th>{{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @include('back.delivery.table', compact('datas'))
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
