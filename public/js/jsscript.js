$(function(){
    let sous_dossiers = [];
    let option = '<option>';

    //Récupération des sous-dossiers par dossiers
    $('#dossier').on('change', function(e){
      e.preventDefault();
      $('#sousdossiers').empty();
      let data = $(this).val();

      sous_dossiers = JSON.parse(data).children_recursive;
      
      sous_dossiers.forEach(elt => {
        $('#sousdossiers').append($('<option>', {
          value: elt.id,
          text: elt.r_nom
        }));
      });

    });

    //Récupération des conteneurs par emplacement
    $('#emplacement').on('change', function(e){
      e.preventDefault();
      $('#conteneur').empty();
      let data = $(this).val();
      conteneur = JSON.parse(data).conteneur;

      conteneur.forEach(elt => {
        $('#conteneur').append($('<option>', {
          value: elt.id,
          text: elt.r_nom
        }));
      });

    });


    //Récupération des champs dynamiques
    $('#type_document').on('change', function () {

        let selectedOption = $(this).find(':selected');
        let fields = selectedOption.data('form');

        let container = $('#dynamic-fields');
        container.html(''); // vider avant de régénérer
        console.log(fields);
        console.log(fields);
        
        if (!fields || fields.length === 0) {
          $('#container_form_dynamik').attr('hidden', true);
            return;
        }

        fields.forEach(function(field) {

            let html = `
                <div class="col-md-12 mb-3">
                    <label class="fw-bold">${field.label}</label>
            `;

            switch(field.type) {

                case 'text':
                    html += `<input type="text" name="fields[${field.id}]" class="form-control">`;
                    break;

                case 'textarea':
                    html += `<textarea name="fields[${field.id}]" class="form-control"></textarea>`;
                    break;

                case 'date':
                    html += `<input type="date" name="fields[${field.id}]" class="form-control">`;
                    break;

                case 'number':
                    html += `<input type="number" name="fields[${field.id}]" class="form-control">`;
                    break;

                case 'select':
                    html += `<select name="fields[${field.id}]" class="form-control">`;

                    if (field.options) {
                        field.options.forEach(function(option) {
                            html += `<option value="${option}">${option}</option>`;
                        });
                    }

                    html += `</select>`;
                    break;
            }

            html += `</div>`;

            container.append(html);
        });

        $('#container_form_dynamik').removeAttr('hidden');

    });

});
