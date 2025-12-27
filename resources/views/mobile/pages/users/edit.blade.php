@extends('mobile/layouts/app')

@section('title')
    Users/Edit/{{$user->token}}
@endsection

@section('content')
<form action="{{ route('mobile.users.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    
    <div class="edit-profile">
        <div class="profile-image d-flex">

            <div class="avatar-upload m-1">
                <!-- Image actuelle -->
                <small class="text-muted m-2">Image actuelle</small>
                <div class="avatar-preview">
                    <img style="height: 100px; width: 100px; border-radius: 50px;" src="{{ getImage($user->path_img) }}">
                </div>
            </div>	

            <div class="avatar-upload m-1">
                <!-- Nouvel image -->
                <small class="text-muted m-2">Nouvelle image</small>
                <div class="avatar-preview">
                    <img id="selectedImage" style="height: 100px; width: 100px; border-radius: 50px;" src="" alt="">

                    <div class="change-btn">
                        <input type="file" class="form-control d-none" id="imageUpload" name="path_img" accept=".png, .jpg, .jpeg">
                        <label for="imageUpload"> <i class="fi fi-rr-pencil"></i> </label>
                    </div>
                </div>
            </div>

        </div>
        
        <div class="mb-4">
            <label class="form-label" for="fullname">Nom complet</label>
            <div class="input-group input-mini input-sm">
                <input type="text" id="fullname" name="fullname" class="form-control @error('fullname') is-invalid @enderror" value="{{ old('fullname', $user->fullname) }}" required>
            </div>
            @error('fullname') <div class="text-danger">{{ $message }}</div> @enderror
        </div>
        
        <div class="mb-4">
            <label class="form-label" for="phone">Numéro mobile</label>
            <div class="input-group input-mini input-sm">
                <input type="tel" id="phone" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $user->phone) }}" pattern="^\+2290\d{9}$" title="Format: +22901XXXXXXXX" required>
            </div>
            @error('phone') <div class="text-danger">{{ $message }}</div> @enderror
        </div>
        
        <div class="mb-4">
            <label class="form-label" for="email">Email</label>
            <div class="input-group input-mini input-sm">
                <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required>
            </div>
            @error('email') <div class="text-danger">{{ $message }}</div> @enderror
        </div>
        
        <div class="mb-4">
            <label class="form-label" for="sexe">Sexe</label>
            <div class="input-group input-mini input-sm">
                <select id="sexe" name="sexe" class="form-control @error('sexe') is-invalid @enderror" required>
                    <option value="">Sélectionner le sexe</option>
                    <option value="homme" {{ old('sexe', $user->sexe) == 'homme' ? 'selected' : '' }}>Homme</option>
                    <option value="femme" {{ old('sexe', $user->sexe) == 'femme' ? 'selected' : '' }}>Femme</option>
                </select>
            </div>
            @error('sexe') <div class="text-danger">{{ $message }}</div> @enderror
        </div>
        
        <div class="mb-4">
            <button type="submit" class="btn btn-primary w-100">
                Mettre à jour le profil
            </button>
        </div>
    </div>
</form>

<script>
    document.getElementById('imageUpload').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                // Afficher l'image sélectionnée
                document.getElementById('selectedImage').src = e.target.result;
                document.getElementById('selectedImageContainer').style.display = 'block';
            }
            reader.readAsDataURL(file);
        }
    });

    // Fonction pour réinitialiser la sélection
    function resetImageSelection() {
        document.getElementById('imageUpload').value = '';
        document.getElementById('selectedImageContainer').style.display = 'none';
    }

    // Ajouter un bouton d'annulation si nécessaire
    document.getElementById('selectedImageContainer').addEventListener('click', function() {
        if (confirm('Voulez-vous annuler la sélection de cette image ?')) {
            resetImageSelection();
        }
    });
</script>
@endsection