@extends('frontend.layouts.master')

@section('main-content')
    <div class="container">
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <div class="card">
                    <div class="card-header">
                        <h3>Mercado Pago PIX Payment</h3>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('mercadopago.process') }}" method="POST">
                            @csrf
                            <div class="form-group">
                                <label for="transaction_amount">Transaction Amount</label>
                                <input type="number" name="transaction_amount" id="transaction_amount" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label for="description">Description</label>
                                <input type="text" name="description" id="description" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" name="email" id="email" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label for="first_name">First Name</label>
                                <input type="text" name="first_name" id="first_name" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label for="last_name">Last Name</label>
                                <input type="text" name="last_name" id="last_name" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label for="identification_type">Identification Type</label>
                                <input type="text" name="identification_type" id="identification_type" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label for="identification_number">Identification Number</label>
                                <input type="text" name="identification_number" id="identification_number" class="form-control" required>
                            </div>
                            <button type="submit" class="btn btn-primary">Pay with PIX</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
