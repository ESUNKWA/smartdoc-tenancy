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
});
