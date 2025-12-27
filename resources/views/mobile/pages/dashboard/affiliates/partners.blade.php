@extends('mobile/layouts/app')

@section('title', 'Espace Partenaire')

@section('content')
<div class="#">

    @include('mobile/layouts/includes/dashboard/affiliates/solde-generate')


    <!-- Lien de parrainage -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <h6 class="text-muted mb-2">Votre code de parrainage</h6>
            <div class="input-group">
                <input type="text" id="referralCode" class="form-control" readonly value="{{$referral_code}}">
                <button onclick="copyReferralCode()" class="btn btn-primary" type="button">Copier</button>
            </div>
        </div>
        <div class="card-body">
            <h6 class="text-muted mb-2">Votre lien de parrainage</h6>
            <div class="input-group">
                <input type="text" id="referralLink" class="form-control" readonly value="{{$referral_link}}">
                <button onclick="copyReferralLink()" class="btn btn-primary" type="button">Copier</button>
            </div>
        </div>
    </div>

    <!-- Voir mes affiliés -->
    <div class="text-center">
        <a href="{{ route('mobile.dashboard.affiliates.index') }}" class="btn btn-primary btn-lg px-4 py-2">
            Voir mon équipe
        </a>
        <!-- Voir mes bénéfices -->
        <a href="{{ route('mobile.dashboard.affiliates.benefits') }}" class="btn btn-secondary btn-lg px-4 py-2">
            Voir mes bénéfices
        </a>
    </div>
</div>

<!-- JS de copie -->
<script>
    function copyReferralLink() {
        const linkInput = document.getElementById('referralLink');
        linkInput.select();
        linkInput.setSelectionRange(0, 99999); // mobile support
        document.execCommand("copy");
                
        var successMessage = 'Lien copié !'

        // SweetAlert 
        Swal.fire({
            title: '<span style="color: rgb(26, 121, 44);">' + 'Succès !' + '</span>',
            html: '<span style="color: rgb(0, 0, 0);">' + successMessage + '</span>',
            icon: 'success',
            confirmButtonText: 'OK',
            confirmButtonColor: 'rgb(26, 121, 44)',
        });
    }

    function copyReferralCode() {
        const codeInput = document.getElementById('referralCode');
        codeInput.select();
        codeInput.setSelectionRange(0, 99999); // mobile support
        document.execCommand("copy");
                
        var successMessage = 'Code copié !'

        // SweetAlert 
        Swal.fire({
            title: '<span style="color: rgb(26, 121, 44);">' + 'Succès !' + '</span>',
            html: '<span style="color: rgb(0, 0, 0);">' + successMessage + '</span>',
            icon: 'success',
            confirmButtonText: 'OK',
            confirmButtonColor: 'rgb(26, 121, 44)',
        });
    }
</script>
@endsection
