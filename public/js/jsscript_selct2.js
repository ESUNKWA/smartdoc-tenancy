$(function(){
  $('.select2').select2();

});

$('#exampleModal').on('shown.bs.modal', function () {
  $('.select2Modal').select2({
      dropdownParent: $('#exampleModal') // Fixe l'affichage à l'intérieur de la modal
  });
});

