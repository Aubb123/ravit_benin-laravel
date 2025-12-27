{{-- Configuration Toast Bootstrap --}}
<script>
    // Fonction pour gérer les toasts Bootstrap
    function showBootstrapToast(type, title, message, duration = 4000) {
        // Créer dynamiquement le toast
        const toastId = 'toast-' + Date.getDateTime();
        const iconMap = {
            success: '<i class="fas fa-check-circle"></i>',
            error: '<i class="fas fa-exclamation-circle"></i>',
            warning: '<i class="fas fa-exclamation-triangle"></i>',
            info: '<i class="fas fa-info-circle"></i>'
        };

        const colorMap = {
            success: 'toast-success',
            error: 'toast-danger',
            warning: 'toast-warning',
            info: 'toast-info'
        };

        const toastHtml = `
            <div id="${toastId}" class="toast ${colorMap[type]} position-fixed top-0 end-0 m-3" role="alert" aria-live="assertive" aria-atomic="true" style="z-index: 1050;">
                <div class="toast-header">
                    ${iconMap[type]}
                    <strong class="me-auto ms-2">${title}</strong>
                    <small class="text-muted">...</small>
                    <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
                <div class="toast-body">
                    ${message}
                </div>
            </div>
        `;

        // Ajouter le toast au DOM
        document.body.insertAdjacentHTML('beforeend', toastHtml);
        
        // Initialiser et afficher le toast
        const toastElement = document.getElementById(toastId);
        const toast = new bootstrap.Toast(toastElement, {
            autohide: true,
            delay: duration
        });
        
        toast.show();

        // Supprimer le toast du DOM après fermeture
        toastElement.addEventListener('hidden.bs.toast', function () {
            toastElement.remove();
        });
    }

    // Fonction pour les toasts avec gestion des événements souris (comme SweetAlert2)
    function showAdvancedToast(type, title, message, duration = 4000) {
        const toastId = 'toast-' + Date.getDateTime();
        const iconMap = {
            success: '<i class="fas fa-check-circle text-success"></i>',
            error: '<i class="fas fa-exclamation-circle text-danger"></i>',
            warning: '<i class="fas fa-exclamation-triangle text-warning"></i>',
            info: '<i class="fas fa-info-circle text-info"></i>'
        };

        const toastHtml = `
            <div id="${toastId}" class="toast position-fixed top-0 end-0 m-3 toast-${type}" role="alert" aria-live="assertive" aria-atomic="true" style="z-index: 1050;">
                <div class="toast-header">
                    ${iconMap[type]}
                    <strong class="me-auto ms-2">${title}</strong>
                    <small class="text-muted">...</small>
                    <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
                <div class="toast-body">
                    ${message}
                    <div class="progress mt-2" style="height: 3px;">
                        <div class="progress-bar progress-bar-${type}" role="progressbar" style="width: 100%; animation: countdown ${duration}ms linear;"></div>
                    </div>
                </div>
            </div>
        `;

        document.body.insertAdjacentHTML('beforeend', toastHtml);
        
        const toastElement = document.getElementById(toastId);
        const toast = new bootstrap.Toast(toastElement, {
            autohide: true,
            delay: duration
        });

        let timer;
        
        // Pause au survol
        toastElement.addEventListener('mouseenter', function() {
            toast._clearTimeout();
            const progressBar = toastElement.querySelector('.progress-bar');
            if (progressBar) {
                progressBar.style.animationPlayState = 'paused';
            }
        });

        // Reprendre au départ de la souris
        toastElement.addEventListener('mouseleave', function() {
            const progressBar = toastElement.querySelector('.progress-bar');
            if (progressBar) {
                progressBar.style.animationPlayState = 'running';
            }
            toast._clearTimeout();
            toast._setTimeout(() => {
                toast.hide();
            }, duration);
        });

        toast.show();

        toastElement.addEventListener('hidden.bs.toast', function () {
            toastElement.remove();
        });
    }
</script>

{{-- CSS pour les styles des toasts --}}
<style>
    .toast-success {
        border-left: 4px solid #28a745;
        background-color: #e8f5e8;
    }
    
    .toast-danger {
        border-left: 4px solid #dc3545;
        background-color: #ffeaea;
    }
    
    .toast-warning {
        border-left: 4px solid #ffc107;
        background-color: #fff8e1;
    }
    
    .toast-info {
        border-left: 4px solid #17a2b8;
        background-color: #e6f3ff;
    }

    .progress-bar-success {
        background-color: #28a745;
    }
    
    .progress-bar-danger {
        background-color: #dc3545;
    }
    
    .progress-bar-warning {
        background-color: #ffc107;
    }
    
    .progress-bar-info {
        background-color: #17a2b8;
    }

    @keyframes countdown {
        from {
            width: 100%;
        }
        to {
            width: 0%;
        }
    }
</style>

{{-- Gestion des erreurs de validation --}}
@if ($errors->any())
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            showAdvancedToast('error', 'Erreur de validation !', 'Veuillez remplir correctement tous les champs.', 5000);
        });
    </script>
@endif

{{-- Message de succès --}}
@if ($message = Session::get('success'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            showAdvancedToast('success', 'Succès !', "{!! addslashes($message) !!}", 4000);
        });
    </script>
@endif

{{-- Message d'information --}}
@if ($message = Session::get('info'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            showAdvancedToast('info', 'Information !', "{!! addslashes($message) !!}", 4000);
        });
    </script>
@endif

{{-- Message d'avertissement --}}
@if ($message = Session::get('warning'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            showAdvancedToast('warning', 'Attention !', "{!! addslashes($message) !!}", 4000);
        });
    </script>
@endif

{{-- Message d'erreur --}}
@if ($message = Session::get('error'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            showAdvancedToast('error', 'Erreur !', "{!! addslashes($message) !!}", 6000);
        });
    </script>
@endif

{{-- Fonction pour afficher la confirmation de suppression avec Bootstrap Modal --}}
<script>
    function showConfirmation(token, message) {
        // Créer une modal Bootstrap pour la confirmation
        const modalId = 'confirmModal-' + token;
        const modalHtml = `
            <div class="modal fade" id="${modalId}" tabindex="-1" aria-labelledby="confirmModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="confirmModalLabel">
                                <i class="fas fa-exclamation-triangle text-warning"></i> Confirmation
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            ${message}
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                            <button type="button" class="btn btn-danger" onclick="confirmDelete('${token}', '${modalId}')">
                                <i class="fas fa-trash"></i> &nbsp; Oui, supprimer
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `;

        document.body.insertAdjacentHTML('beforeend', modalHtml);
        const modal = new bootstrap.Modal(document.getElementById(modalId));
        modal.show();

        // Nettoyer après fermeture
        document.getElementById(modalId).addEventListener('hidden.bs.modal', function () {
            document.getElementById(modalId).remove();
        });
    }

    function confirmDelete(token, modalId) {
        // Fermer la modal
        const modal = bootstrap.Modal.getInstance(document.getElementById(modalId));
        modal.hide();

        // Afficher un toast de chargement
        showBootstrapToast('info', 'Suppression en cours...', 'Veuillez patienter', 2000);

        // Soumettre le formulaire
        document.getElementById('delete-form-' + token).submit();
    }
</script>

{{-- Alternative : Garder SweetAlert2 pour les confirmations et Bootstrap Toast pour les notifications --}}
<script>
    // Version hybride - SweetAlert2 pour les confirmations, Bootstrap Toast pour les notifications
    function showHybridConfirmation(token, message) {
        Swal.fire({
            title: 'Confirmation',
            text: message,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Oui, supprimer',
            cancelButtonText: 'Annuler',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + token).submit();
                
                // Utiliser Bootstrap Toast pour le message de chargement
                showBootstrapToast('info', 'Suppression en cours...', 'Veuillez patienter', 2000);
            }
        });
    }
</script>