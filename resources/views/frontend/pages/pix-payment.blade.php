@extends('frontend.layouts.master')

@section('main-content')
    <div class="container">
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <div class="card">
                    <div class="card-header">
                        <h3>Scan the PIX QR Code</h3>
                    </div>
                    <div class="card-body text-center">
                        <img src="data:image/jpeg;base64,{{ $paymentData['qr_code_base64'] }}" alt="PIX QR Code">
                        <p class="mt-3">
                            <a href="{{ $paymentData['ticket_url'] }}" target="_blank">Click here to pay</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
