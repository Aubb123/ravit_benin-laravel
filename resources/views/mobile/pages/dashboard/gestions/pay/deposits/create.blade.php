@extends('mobile/layouts/app')

@section('title')
    dashboard/gestions/deposits/pay/create
@endsection

@section('content')
    <div class="account-section">
        <h4>Rechargez votre compte facilement avec MTN Mobile Money</h4>
        <form class="m-b20" method="POST" action="{{ route('mobile.deposits.pay.store') }}">
            @csrf
            <div class="mb-4">
                <label class="form-label" for="amount">Montant à recharger</label>
                <div class="input-group input-mini input-lg">
                    <input type="number" id="amount" class="form-control" name="amount" value="{{ old('amount', '') }}" placeholder="1000" min="1000" required>
                </div>
                @error('amount') <div class="text-danger">{{ $message }}</div> @enderror
            </div>

            <div class="mb-4">
                <label class="form-label" for="paymentMethodToken">Moyen de paiement</label>
                <div class="input-group input-mini input-lg">
                    <select id="paymentMethodToken" class="form-control" name="paymentMethodToken" required>
                        <option value="">-- Choisir un moyen --</option>
                        @foreach($paymentMethods as $paymentMethod)
                            <option value="{{$paymentMethod->token}}" {{ old('paymentMethodToken') == $paymentMethod->token ? 'selected' : '' }}>{{$paymentMethod->name}}</option>
                        @endforeach
                    </select>
                </div>
                @error('paymentMethodToken') <div class="text-danger">{{ $message }}</div> @enderror
            </div>

            <div class="mb-4" id="phone_section">
                <label class="form-label" for="number_phone">Numéro de téléphone</label>
                <div class="input-group input-mini input-lg">
                    <input type="tel" id="number_phone" class="form-control" name="number_phone" value="{{ old('number_phone', '') }}" pattern="^\+2290\d{9}$" title="Format: +22901XXXXXXXX" placeholder="+229 67123456">
                </div>
                @error('number_phone') <div class="text-danger">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn btn-thin btn-lg w-100 btn-primary rounded-xl">Recharger mon compte</button>

        </form>
        <div class="text-center">
            <p class="form-text">La recharge sera créditée instantanément sur votre compte</p>
        </div>
    </div>	
@endsection