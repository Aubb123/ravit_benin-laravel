{{-- success: Icône de succès (checkmark)
error: Icône d'erreur (croix rouge)
warning: Icône d'avertissement (point d'exclamation)
info: Icône d'information (point d'interrogation dans un cercle)
question: Icône de question (point d'interrogation)
question-circle: Icône de question dans un cercle --}}

@if ($errors->any())
    <script>
        var message = "Veuillez remplir correctement tous les champs.";

        Swal.fire({
            title: '<span style="color: rgb(255, 28, 28);">' + 'Erreur' + '</span>',
            html: '<span style="color: rgb(0, 0, 0);">' + message + '</span>',
            icon: 'error',
            confirmButtonText: 'OK',
            confirmButtonColor: 'rgb(255, 0, 0)',
        });
    </script>
@endif


@if ($message = Session::get('success'))
    <script>
        var successMessage = "{!! addslashes($message) !!}";

        Swal.fire({
            title: '<span style="color: rgb(26, 121, 44);">' + 'Succès !' + '</span>',
            html: '<span style="color: rgb(0, 0, 0);">' + successMessage + '</span>',
            icon: 'success',
            confirmButtonText: 'OK',
            confirmButtonColor: 'rgb(26, 121, 44)',
        });
    </script>
@endif

@if ($message = Session::get('info'))
    <script>
        var infoMessage = "{!! addslashes($message) !!}";

        Swal.fire({
            title: '<span style="color: rgb(58, 173, 240);">' + 'Info !' + '</span>',
            html: '<span style="color: rgb(0, 0, 0);">' + infoMessage + '</span>',
            icon: 'info', // Changez 'info' par 'success' si vous préférez l'icône de succès
            confirmButtonText: 'OK',
            confirmButtonColor: 'rgb(58, 173, 240)',
        });
    </script>
@endif

@if ($message = Session::get('warning'))
    <script>
        var warningMessage = "{!! addslashes($message) !!}";

        Swal.fire({
            title: '<span style="color: rgb(255, 142, 22);">' + 'Attention !' + '</span>',
            html: '<span style="color: rgb(0, 0, 0);">' + warningMessage + '</span>',
            icon: 'warning',
            confirmButtonText: 'OK',
            confirmButtonColor: 'rgb(255, 142, 22)',
        });
    </script>
@endif

@if ($message = Session::get('error'))
    <script>
        var errorMessage = "{!! addslashes($message) !!}";

        Swal.fire({
            title: '<span style="color: rgb(255, 28, 28);">' + 'Erreur' + '</span>',
            html: '<span style="color: rgb(0, 0, 0);">' + errorMessage + '</span>',
            icon: 'error',
            confirmButtonText: 'OK',
            confirmButtonColor: 'rgb(255, 0, 0)',
        });
    </script>
@endif

<!-- Autres -->

@if ($message = Session::get('success_auth'))
    <script>
        var successMessage = "{!! addslashes($message) !!}";

        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 12000,
            timerProgressBar: true,
            showCloseButton: true, // Afficher le bouton de fermeture
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        })

        Toast.fire({
            icon: 'success',
            title: successMessage,
            showClass: {
                popup: 'animate__animated animate__fadeInDown'
            },
            hideClass: {
                popup: 'animate__animated animate__fadeOutUp'
            }
        })
    </script>
@endif

<!--  -->

<script>

    // {{-- Alert de confirmation de supression --}}
    function confirmDelete(token, textDeConfirmation) {
        // Utilisation de SweetAlert2 pour afficher la confirmation avec le texte personnalisé
        Swal.fire({
            title: 'Confirmation de suppression',
            text: textDeConfirmation,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Oui, supprimer',
            cancelButtonText: 'Annuler'
        }).then((result) => {
            if (result.isConfirmed) {
                // Si l'utilisateur confirme la suppression, soumettez le formulaire
                document.getElementById('delete-form-' + token).submit();
            }
        });
    }
</script>



