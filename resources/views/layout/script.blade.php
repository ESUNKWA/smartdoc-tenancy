<!-- latest jquery-->
<script src="{{asset('assets/js/jquery-3.6.3.min.js')}}"></script>

<!-- Bootstrap js-->
<script src="{{asset('assets/vendor/bootstrap/bootstrap.bundle.min.js')}}"></script>

<!-- Simple bar js-->
<script src="{{asset('assets/vendor/simplebar/simplebar.js')}}"></script>

<!-- phosphor js -->
<script src="{{asset('assets/vendor/phosphor/phosphor.js')}}"></script>

<!-- Customizer js-->
<script src="{{asset('assets/js/customizer.js')}}"></script>

<!-- prism js-->
<script src="{{asset('assets/vendor/prism/prism.min.js')}}"></script>

<!-- App js-->
<script src="{{asset('assets/js/script.js')}}"></script>
<script>

    function confirmDelete(id) {
        Swal.fire({
            title: "Supprimer ce document ?",
            text: "Souhaitez-vous vraiment supprimer ce fichier ? Vous pourrez toujours le retrouver dans la corbeille, si activée.",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Oui, je confirme!",
            cancelButtonText:"Annuler"
            }).then((result) => {
                if (result.isConfirmed) {

                    fetch(`/document/delete/${id}`, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json',
                                'Content-Type': 'application/json'
                            }
                        })
                        .then(response => {
                            if (!response.ok) throw new Error('Erreur serveur');
                            return response.json();
                        })
                        .then(data => {
                            Swal.fire('Supprimé !', data?.message || 'Le document a été supprimé.', 'success');
                            // Après 2 secondes, rediriger ou appeler une autre route
                            setTimeout(() => {
                                const params = new URLSearchParams(data);

                                window.location.href = `/document/dossier?${params.toString()}`;

                            }, 2000);
                        })
                        .catch(error => {
                            Swal.fire('Erreur', 'Une erreur est survenue.', 'error');
                            console.error(error);
                        });

                    /* Swal.fire({
                    title: "Deleted!",
                    text: "Your file has been deleted.",
                    icon: "success"
                    }); */
                }
            });
    }

    $(function() {
        $('.dd').nestable({ /* config options */ });
    })
</script>


@yield('script')
