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

<!--js-->
<script src="{{asset('assets/js/formvalidation.js')}}"></script>
<!-- select2 -->
<script src="{{asset('assets/vendor/select/select2.min.js')}}"></script>
<!--js-->
<script src="{{asset('assets/js/select.js')}}"></script>

<script src="{{ asset('js/jsscript.js') }}" ></script>


<script>

    const fichierInput = document.getElementById('fichierInput');
    const fileTableBody = document.querySelector('#fileTable tbody');
    const pdfPreview = document.getElementById('pdfPreview');
    const form = document.getElementById('pdfForm');

    let selectedFiles = [];
    

    function showDocument(file, doc) {

        const url = "/storage/" + file.r_chemin;
        
        console.log(doc);
        
        document.getElementById('documentViewer').src = url;
        document.getElementById('documentViewer2').src = url;
        document.getElementById('current_doc_libelle').innerHTML = file.r_nom_fichier;
        document.getElementById('document_id').value = file.id;
        document.getElementById('localisation').innerHTML = doc?.emplacement?.r_localisation;
        document.getElementById('rayon').innerHTML = doc?.emplacement?.r_nom;
        document.getElementById('boite_archive').innerHTML = doc?.conteneur?.r_nom;

        
    }

    

    fichierInput.addEventListener('change', function () {
        const file = this.files[0];
        if (!file || file.type !== 'application/pdf') return;

        selectedFiles.push(file);
        renderFileTable();
        fichierInput.value = ''; // Reset input for re-upload
    });

    function renderFileTable() {
        fileTableBody.innerHTML = '';

        selectedFiles.forEach((file, index) => {
            const row = document.createElement('tr');

            // Nom
            const nameCell = document.createElement('td');
            nameCell.textContent = file.name;

            // Aperçu
            const previewCell = document.createElement('td');
            const viewBtn = document.createElement('button');
            viewBtn.textContent = "Voir";
            viewBtn.type = "button";
            viewBtn.className = "btn btn-sm btn-secondary";
            viewBtn.onclick = () => {
                const url = URL.createObjectURL(file);
                pdfPreview.src = url;
                pdfPreview.style.display = 'block';
            };
            previewCell.appendChild(viewBtn);

            // Supprimer
            const actionCell = document.createElement('td');
            const deleteBtn = document.createElement('button');
            deleteBtn.textContent = "Supprimer";
            deleteBtn.type = "button";
            deleteBtn.className = "btn btn-sm btn-danger";
            deleteBtn.onclick = () => {
                selectedFiles.splice(index, 1);
                renderFileTable();
            };
            actionCell.appendChild(deleteBtn);

            row.appendChild(nameCell);
            row.appendChild(previewCell);
            row.appendChild(actionCell);
            fileTableBody.appendChild(row);
        });
    }

    // Soumettre tous les fichiers
    form.addEventListener('submit', function (e) {
        if (selectedFiles.length === 0) {
            e.preventDefault();
            alert("Veuillez ajouter au moins un fichier.");
            return;
        }

        // Création dynamique des fichiers dans le formulaire
        selectedFiles.forEach((file, i) => {
            const fileInput = document.createElement('input');
            fileInput.type = 'file';
            fileInput.name = 'fichiers[]';
            fileInput.files = createFileList([file]);
            fileInput.style.display = 'none';
            form.appendChild(fileInput);
        });
    });

    // Fonction pour générer un FileList compatible (non natif)
    function createFileList(files) {
        const dataTransfer = new DataTransfer();
        files.forEach(file => dataTransfer.items.add(file));
        return dataTransfer.files;
    }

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

   
</script>


@yield('script')
