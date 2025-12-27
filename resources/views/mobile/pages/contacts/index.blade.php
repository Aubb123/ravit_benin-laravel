@extends('mobile/layouts/app')

@section('title')
    Contact
@endsection

@section('content')
    <div class="container-fluid px-3 mb-4">
        <!-- En-tête avec phrases d'accroche -->
        <div class="text-center mb-4">
            <h2 class="fw-bold text-dark">Contactez-nous</h2>
            <p class="text-muted">Nous sommes là pour vous aider ! Envoyez-nous un message et nous vous répondrons dans les plus brefs délais.</p>
        </div>

        <!-- Formulaire de contact -->
        <div class="account-section">
            <form action="{{ route('mobile.contacts.store') }}" method="POST" id="contactForm">
                @csrf
                
                <!-- Nom complet -->
                <div class="mb-3">
                    <label class="form-label fw-medium" for="fullname">Nom complet *</label>
                    <input type="text" id="fullname" name="fullname" class="form-control form-control-lg @error('fullname') is-invalid @enderror" value="{{ old('fullname') }}" placeholder="Votre nom complet"
                           required>
                    @error('fullname')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <!-- Email -->
                <div class="mb-3">
                    <label class="form-label fw-medium" for="email">Email *</label>
                    <input type="email" id="email" name="email" class="form-control form-control-lg @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="votre@email.com"
                           required>
                    @error('email')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <!-- Téléphone -->
                <div class="mb-3">
                    <label class="form-label fw-medium" for="phone">Téléphone *</label>
                    <input type="tel" id="phone" name="phone" class="form-control form-control-lg @error('phone') is-invalid @enderror" value="{{ old('phone') }}" pattern="^\+2290\d{9}$" title="Format: +22901XXXXXXXX" placeholder="+229 0198765432"
                           required>
                    @error('phone')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <!-- Sélection de l'objet -->
                <div class="mb-3">
                    <label class="form-label fw-medium" for="objectsToken">Sujet de votre demande *</label>
                    <select id="objectsToken"  name="objectsToken"  class="form-select form-select-lg @error('objectsToken') is-invalid @enderror"
                            required>
                        <option value="">-- Sélectionnez un sujet --</option>
                        @foreach($objets as $objet)
                            <option value="{{ $objet->token }}" {{ old('objectsToken') == $objet->token ? 'selected' : '' }}>
                                {{ $objet->label }}
                            </option>
                        @endforeach
                    </select>
                    @error('objectsToken')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <!-- Message -->
                <div class="mb-3">
                    <label class="form-label fw-medium" for="message">Votre message *</label>
                    <textarea id="message" name="message" class="form-control @error('message') is-invalid @enderror" rows="5" placeholder="Décrivez votre demande en détail..." required>{{ old('message') }}</textarea>
                    <small class="text-muted">Maximum 1000 caractères</small>
                    @error('message')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <!-- Bouton d'envoi -->
                <div class="d-grid gap-2 mt-4">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="icon feather icon-send me-2"></i>
                        Envoyer le message
                    </button>
                </div>
            </form>
        </div>

        <!-- Informations supplémentaires -->
        <div class="mt-4">
            <div class="card">
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-12 col-md-4 mb-3">
                            <i class="icon feather icon-clock text-primary fs-3"></i>
                            <h6 class="fw-bold mt-2">Temps de réponse</h6>
                            <p class="text-muted small">Nous répondons généralement sous 24h</p>
                        </div>
                        
                        <div class="col-12 col-md-4 mb-3">
                            <i class="icon feather icon-shield text-primary fs-3"></i>
                            <h6 class="fw-bold mt-2">Confidentialité</h6>
                            <p class="text-muted small">Vos données sont protégées et sécurisées</p>
                        </div>
                        
                        <div class="col-12 col-md-4 mb-3">
                            <i class="icon feather icon-users text-primary fs-3"></i>
                            <h6 class="fw-bold mt-2">Support dédié</h6>
                            <p class="text-muted small">Une équipe à votre écoute 7j/7</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Message de motivation -->
        <div class="mt-4 mb-3">
            <div class="alert alert-info text-center">
                <strong>Une question ? Un problème ? N'hésitez pas !</strong><br>
                Nous sommes là pour vous accompagner et résoudre tous vos défis.
            </div>
        </div>
    </div>



    <!-- JavaScript pour améliorer l'UX -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Compteur de caractères pour le message
            const messageTextarea = document.getElementById('message');
            const maxLength = 1000;
            
            if (messageTextarea) {
                const counterDiv = document.createElement('div');
                counterDiv.className = 'text-muted text-end mt-1';
                counterDiv.style.fontSize = '0.75rem';
                
                const updateCounter = () => {
                    const remaining = maxLength - messageTextarea.value.length;
                    counterDiv.textContent = `${remaining} caractères restants`;
                    
                    if (remaining < 50) {
                        counterDiv.style.color = '#e74c3c';
                    } else if (remaining < 200) {
                        counterDiv.style.color = '#f39c12';
                    } else {
                        counterDiv.style.color = '#6c757d';
                    }
                };
                
                messageTextarea.addEventListener('input', updateCounter);
                messageTextarea.parentNode.appendChild(counterDiv);
                updateCounter();
            }
    
        });
    </script>
@endsection