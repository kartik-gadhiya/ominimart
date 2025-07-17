@extends('master.back')

@section('content')
<div class="container-fluid">
    <div class="card mb-4">
        <div class="card-body">
            <div class="d-sm-flex align-items-center justify-content-between">
                <h3 class="mb-0 bc-title"><b>{{ __('Edit Delivery Rate') }}</b></h3>
                <a class="btn btn-primary btn-sm" href="{{ route('back.delivery.index') }}">
                    <i class="fas fa-chevron-left"></i> {{ __('Back') }}
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card o-hidden border-0 shadow-lg">
                <div class="card-body">
                    <form class="admin-form" action="{{ route('back.delivery.update', $rate->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        @include('alerts.alerts')

                        <div class="form-group">
                            <label for="country_id">{{ __('Country') }} *</label>
                            <select name="country_id" id="country_id" class="form-control">
                                @foreach ($countries as $country)
                                    <option value="{{ $country->id }}" {{ $rate->country_id == $country->id ? 'selected' : '' }}>
                                        {{ $country->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="first_item_charge">{{ __('First Item Charge') }} *</label>
                            <input type="number" name="first_item_charge" class="form-control" min="0" step="0.01" value="{{ $rate->first_item_charge }}" required>
                        </div>

                        <div class="form-group">
                            <label for="additional_item_charge">{{ __('Additional Item Charge') }} *</label>
                            <input type="number" name="additional_item_charge" class="form-control" min="0" step="0.01" value="{{ $rate->additional_item_charge }}" required>
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-secondary">{{ __('Submit') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
