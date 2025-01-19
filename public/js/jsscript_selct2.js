$(function(){
  $('.select2').select2();

});

$('#modal-normal').on('shown.bs.modal', function () {
  $('.select2Modal').select2({
      dropdownParent: $('#modal-normal') // Fixe l'affichage à l'intérieur de la modal
  });
});

