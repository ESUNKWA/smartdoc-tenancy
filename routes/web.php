<?php


use App\Http\Controllers\ArchiveController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\configuration\ConteneurController;
use App\Http\Controllers\configuration\DossierController;
use App\Http\Controllers\configuration\DroitAccesController;
use App\Http\Controllers\configuration\EmplacementPhysiqueController;
use App\Http\Controllers\configuration\ServiceController;
use App\Http\Controllers\Dashboard;
use App\Http\Controllers\document\DocumentController;
use App\Http\Controllers\document\PartageDocController;
use App\Http\Controllers\document\RechercheAvanceeController;
use App\Http\Controllers\document\ValidationDocController;
use App\Http\Controllers\FormFieldController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\RolePermissionController;
use App\Http\Controllers\TenantController;
use App\Http\Controllers\TypeDocumentController;
use App\Http\Controllers\UserRoleController;
use App\Http\Controllers\users\usersController;
use Illuminate\Support\Facades\Route;


//Route::prefix('tenants')->middleware(['auth'])->group(function () {
    Route::get('/tenants', [TenantController::class, 'index'])->name('tenants.index');
    Route::get('/tenants/create', [TenantController::class, 'create'])->name('tenants.create');
    Route::post('/tenants/store', [TenantController::class, 'store'])->name('tenants.store');
//});

// routes/web.php

// Route::middleware(['auth','role:SuperAdmin|admin|consultation|responsable'])->group(function () {

//     // Gestion des utilisateurs et rôles
//     Route::get('/users', [UserRoleController::class, 'index'])->name('users.index');
//     Route::get('/users/{user}/edit-role', [UserRoleController::class, 'edit'])->name('users.editRole');
//     Route::put('/users/{user}/update-role', [UserRoleController::class, 'update'])->name('users.updateRole');

//     //Route::get('/users/list', [usersController::class, 'index'])->name('users.list');
//     Route::get('/users/create', [usersController::class, 'create'])->name('create.users');
//     Route::post('/users/store', [usersController::class, 'store'])->name('store.users');
//     Route::put('/users/update/{user}', [usersController::class, 'update'])->name('update.users');
//     Route::get('/users/edit/{user}', [usersController::class, 'edit'])->name('edit.users');

//     // Rôles et permissions
//     Route::resource('roles', RolePermissionController::class);
//    Route::resource('permissions', PermissionController::class);

//     //Route: types de documents
//     Route::resource('type-document', TypeDocumentController::class);
    
// });

// Route::middleware(['auth', 'role:SuperAdmin|admin|responsable'])->group(function () {
//     //Route: services
//     Route::resource('services', ServiceController::class);
// });

// Route::middleware(['auth'])->group(function () {
    
    

//     //Dashboard
//     Route::get('/dash', [Dashboard::class, 'dash'])->name('dash');


    
   

    
    

//     //Login
//     Route::get('/logout', [LoginController::class, 'logout'])->name('logout');

//      Route::get('/organisation/document', [DossierController::class, 'tree'])->name('dossiers.tree');

//     //Dossiers
//     Route::get('/dossier', [DossierController::class, 'index'])->name('folders.list');
//      Route::post('/dossier/store', [DossierController::class, 'store'])->name('folders.store');
     
//     // Création d’un dossier
//     Route::get('/dossier/create/{parent?}', [DossierController::class, 'create'])->name('folders.create');
   
//     Route::get('/dossier/{folder}', [DossierController::class, 'show'])->name('folders.show');

//     // Afficher formulaire de modification
//     Route::get('/dossier/{folder}/edit', [DossierController::class, 'edit'])->name('folders.edit');

//     // Mettre à jour le dossier
//     Route::put('/dossier/{folder}', [DossierController::class, 'update'])->name('folders.update');

//     Route::get('/dossier/create', [DossierController::class, 'create'])->name('dossier.create');
//     Route::get('/dossier/edit/{id}', [DossierController::class, 'edit'])->name('dossier.edit');
//     Route::put('/dossier/update/{id}', [DossierController::class, 'update'])->name('dossier.update');

//     //Droit d'accès
//     Route::get('/droit/acces', [DroitAccesController::class, 'index'])->name('droit.acces.list');
//     Route::get('/droit/acces/create', [DroitAccesController::class, 'create'])->name('droit.acces.create');
//     Route::post('/droit/acces/store', [DroitAccesController::class, 'store'])->name('droit.acces.store');
//     Route::get('/droit/acces/edit/{id}', [DroitAccesController::class, 'edit'])->name('droit.acces.edit');
//     Route::put('/droit/acces/update/{id}', [DroitAccesController::class, 'update'])->name('droit.acces.update');

//     //Emplacement physique des documents
//     Route::get('/emplacement/physique', [EmplacementPhysiqueController::class, 'index'])->name('emplacement.physique');
//     Route::get('/emplacement/physique/create', [EmplacementPhysiqueController::class, 'create'])->name('emplacement.physique.create');
//     Route::post('/emplacement/physique/store', [EmplacementPhysiqueController::class, 'store'])->name('emplacement.physique.store');
//     Route::get('/emplacement/physique/edit/{id}', [EmplacementPhysiqueController::class, 'edit'])->name('emplacement.physique.edit');
//     Route::put('/emplacement/physique/update/{id}', [EmplacementPhysiqueController::class, 'update'])->name('emplacement.physique.update');

//     //Conteurs
//     Route::get('/conteneur', [ConteneurController::class, 'index'])->name('conteneur');
//     Route::get('/conteneur/create', [ConteneurController::class, 'create'])->name('conteneur.create');
//     Route::post('/conteneur/store', [ConteneurController::class, 'store'])->name('conteneur.store');
//     Route::get('/conteneur/edit/{id}', [ConteneurController::class, 'edit'])->name('conteneur.edit');
//     Route::put('/conteneur/update/{id}', [ConteneurController::class, 'update'])->name('conteneur.update');


//     // web.php
//     Route::post('/documents/assign', [DocumentController::class, 'assignToFolder'])->name('documents.assign');
//     Route::post('/folders/remove-documents', [DossierController::class, 'removeDocuments'])
//      ->name('folders.removeDocuments');
     
//     Route::post('/document/store', [DocumentController::class, 'store'])->name('document.store');
   

//     Route::get('/document', [DocumentController::class, 'index'])->name('document.list');
//     Route::get('/document/create', [DocumentController::class, 'create'])->name('document.create');
    
//     //Route::get('/document/dossier', [DocumentController::class, 'list_docs_by_dossier'])->name('list_docs_by_dossier');
//     Route::get('/document/edit/{document}', [DocumentController::class, 'edit'])->name('document.edit');
//     Route::delete('/document/delete/{document}', [DocumentController::class, 'destroy'])->name('document.destroy');
//     Route::put('/document/update/{document}', [DocumentController::class, 'update'])->name('document.update');
//     //Route::get('/document/view/{dossier}/{sousdossier}/{id_document}', [DocumentController::class, 'list_docs_by_dossier2'])->name('list_docs_by_dossier2');

//     Route::get('/recherche/avancee', [RechercheAvanceeController::class, 'index'])->name('recherche.avancee.get');
//     Route::get('/recherche/document', [RechercheAvanceeController::class, 'rechercheDocument'])->name('recherche.document');
//     Route::get('/view/document/{id_document}/{search}', [RechercheAvanceeController::class, 'show_document'])->name('document.view');

//     //Partage
//    /*  Route::post('/document/partage', [PartageDocController::class, 'store'])->name('partage.document');
//     Route::get('/document/partage', [PartageDocController::class, 'index'])->name('show.partage.document');
//     Route::get('/document/partager/check', [PartageDocController::class, 'documentPartages'])->name('check.document.partage');
//     Route::get('/document/traitement/{id_document}', [PartageDocController::class, 'show'])->name('traitement.document');
//  */
//     //Validation doc partagés
    
//     Route::prefix('document/')->group(function () {

//         Route::post('/validate', [ValidationDocController::class, 'validation'])->name('validation.document.partager');
        
//         Route::post('/partage', [PartageDocController::class, 'store'])->name('partage.document');
//         Route::get('/partage', [PartageDocController::class, 'index'])->name('show.partage.document');
//         Route::get('/partager/check', [PartageDocController::class, 'documentPartages'])->name('check.document.partage');
//         Route::get('/traitement/{id_document}', [PartageDocController::class, 'show'])->name('traitement.document');

//         Route::get('/fin_conservation', [ArchiveController::class, 'fin_de_conservation'])->name('fin_conservation');

//     });

//     Route::prefix('types-documents/{type_document}/form-fields')->group(function () {
//         Route::get('/', [FormFieldController::class, 'index'])->name('form-fields.index');
//         Route::get('/create', [FormFieldController::class, 'create'])->name('form-fields.create');
//         Route::post('/', [FormFieldController::class, 'store'])->name('form-fields.store');
//         Route::get('/{formField}/edit', [FormFieldController::class, 'edit'])->name('form-fields.edit');
//         Route::put('/{formField}', [FormFieldController::class, 'update'])->name('form-fields.update');
//         Route::delete('/{formField}', [FormFieldController::class, 'destroy'])->name('form-fields.destroy');

//     });

//     Route::prefix('archives')->group(function(){
//         Route::get('/', [ArchiveController::class, 'index'])->name('archives.index');
//         Route::post('/', [ArchiveController::class, 'archive'])->name('archives.archive');
//     });

// });

// Route::get('/', function(){
//     return  redirect('/login');
// });

// Route::view('demo', 'pages.blog_details')->name('demo');
// //Route::view('dynamik-form', 'pages.dynamique_forms.add_dynamik_forms')->name('demo');





// Route::get('/login', [LoginController::class, 'index'])->name('login');
// Route::post('/login', [LoginController::class, 'store'])->name('login.store');

// Route::view('index', 'index')->name('index');
// Route::view('project_dashboard', 'project_dashboard')->name('project_dashboard');
// Route::view('crypto_dashboard', 'crypto_dashboard')->name('crypto_dashboard');
// Route::view('education_dashboard', 'education_dashboard')->name('education_dashboard');

// Route::view('accordions', 'accordions')->name('accordions');
// Route::view('add_blog', 'add_blog')->name('add_blog');
// Route::view('add_product', 'add_product')->name('add_product');
// Route::view('advance_table', 'advance_table')->name('advance_table');
// Route::view('alert', 'alert')->name('alert');
// Route::view('alignment', 'alignment')->name('alignment');
// Route::view('animated_icon', 'animated_icon')->name('animated_icon');
// Route::view('animation', 'animation')->name('animation');
// Route::view('api', 'api')->name('api');
// Route::view('area_chart', 'area_chart')->name('area_chart');
// Route::view('avatar', 'avatar')->name('avatar');

// Route::view('background', 'background')->name('background');
// Route::view('badges', 'badges')->name('badges');
// Route::view('bar_chart', 'bar_chart')->name('bar_chart');
// Route::view('base_inputs', 'base_inputs')->name('base_inputs');
// Route::view('basic_table', 'basic_table')->name('basic_table');
// Route::view('blank', 'blank')->name('blank');
// Route::view('block_ui', 'block_ui')->name('block_ui');
// Route::view('blog', 'blog')->name('blog');
// Route::view('blog_details', 'blog_details')->name('blog_details');
// Route::view('bookmark', 'bookmark')->name('bookmark');
// Route::view('bootstrap_slider', 'bootstrap_slider')->name('bootstrap_slider');
// Route::view('boxplot_chart', 'boxplot_chart')->name('boxplot_chart');
// Route::view('bubble_chart', 'bubble_chart')->name('bubble_chart');
// Route::view('bullet', 'bullet')->name('bullet');
// Route::view('buttons', 'buttons')->name('buttons');

// Route::view('calendar', 'calendar')->name('calendar');
// Route::view('candlestick_chart', 'candlestick_chart')->name('candlestick_chart');
// Route::view('cards', 'cards')->name('cards');
// Route::view('cart', 'cart')->name('cart');
// Route::view('chart_js', 'chart_js')->name('chart_js');
// Route::view('chat', 'chat')->name('chat');
// Route::view('cheatsheet', 'cheatsheet')->name('cheatsheet');
// Route::view('checkbox_radio', 'checkbox_radio')->name('checkbox_radio');
// Route::view('checkout', 'checkout')->name('checkout');
// Route::view('clipboard', 'clipboard')->name('clipboard');
// Route::view('collapse', 'collapse')->name('collapse');
// Route::view('column_chart', 'column_chart')->name('column_chart');
// Route::view('coming_soon', 'coming_soon')->name('coming_soon');
// Route::view('count_down', 'count_down')->name('count_down');
// Route::view('count_up', 'count_up')->name('count_up');

// Route::view('data_table', 'data_table')->name('data_table');
// Route::view('date_picker', 'date_picker')->name('date_picker');
// Route::view('default_forms', 'default_forms')->name('default_forms');
// Route::view('divider', 'divider')->name('divider');
// Route::view('draggable', 'draggable')->name('draggable');
// Route::view('dropdown', 'dropdown')->name('dropdown');
// Route::view('dual_list_boxes', 'dual_list_boxes')->name('dual_list_boxes');

// Route::view('editor', 'editor')->name('editor');
// Route::view('email', 'email')->name('email');
// Route::view('error_400', 'error_400')->name('error_400');
// Route::view('error_403', 'error_403')->name('error_403');
// Route::view('error_404', 'error_404')->name('error_404');
// Route::view('error_500', 'error_500')->name('error_500');
// Route::view('error_503', 'error_503')->name('error_503');

// Route::view('faq', 'faq')->name('faq');
// Route::view('file_manager', 'file_manager')->name('file_manager');
// Route::view('file_upload', 'file_upload')->name('file_upload');
// Route::view('flag_icons', 'flag_icons')->name('flag_icons');
// Route::view('floating_labels', 'floating_labels')->name('floating_labels');
// Route::view('fontawesome', 'fontawesome')->name('fontawesome');
// Route::view('footer_page', 'footer_page')->name('footer_page');
// Route::view('form_validation', 'form_validation')->name('form_validation');
// Route::view('form_wizard_1', 'form_wizard_1')->name('form_wizard_1');
// Route::view('form_wizard_2', 'form_wizard_2')->name('form_wizard_2');
// Route::view('form_wizards', 'form_wizards')->name('form_wizards');

// Route::view('gallery', 'gallery')->name('gallery');
// Route::view('google_map', 'google_map')->name('google_map');
// Route::view('grid', 'grid')->name('grid');

// Route::view('heatmap', 'heatmap')->name('heatmap');
// Route::view('helper_classes', 'helper_classes')->name('helper_classes');

// Route::view('iconoir_icon', 'iconoir_icon')->name('iconoir_icon');
// Route::view('input_groups', 'input_groups')->name('input_groups');
// Route::view('input_masks', 'input_masks')->name('input_masks');
// Route::view('invoice', 'invoice')->name('invoice');

// Route::view('kanban_board', 'kanban_board')->name('kanban_board');

// Route::view('landing', 'landing')->name('landing');
// Route::view('leaflet_map', 'leaflet_map')->name('leaflet_map');
// Route::view('line_chart', 'line_chart')->name('line_chart');
// Route::view('list', 'list')->name('list');
// Route::view('list_table', 'list_table')->name('list_table');
// Route::view('lock_screen', 'lock_screen')->name('lock_screen');
// Route::view('lock_screen_1', 'lock_screen_1')->name('lock_screen_1');


// Route::view('maintenance', 'maintenance')->name('maintenance');
// Route::view('misc', 'misc')->name('misc');
// Route::view('mixed_chart', 'mixed_chart')->name('mixed_chart');
// Route::view('modals', 'modals')->name('modals');
// Route::view('notifications', 'notifications')->name('notifications');

// Route::view('offcanvas', 'offcanvas')->name('offcanvas');
// Route::view('orders', 'orders')->name('orders');
// Route::view('order_details', 'order_details')->name('order_details');
// Route::view('order_list', 'order_list')->name('order_list');

// Route::view('password_create_1', 'password_create_1')->name('password_create_1');
// Route::view('password_reset_1', 'password_reset_1')->name('password_reset_1');
// Route::view('phosphor', 'phosphor')->name('phosphor');
// Route::view('pie_charts', 'pie_charts')->name('pie_charts');
// Route::view('placeholder', 'placeholder')->name('placeholder');
// Route::view('pricing', 'pricing')->name('pricing');
// Route::view('prismjs', 'prismjs')->name('prismjs');
// Route::view('privacy_policy', 'privacy_policy')->name('privacy_policy');
// Route::view('product', 'product')->name('product');
// Route::view('product_details', 'product_details')->name('product_details');
// Route::view('product_list', 'product_list')->name('product_list');
// Route::view('profile', 'profile')->name('profile');
// Route::view('progress', 'progress')->name('progress');
// Route::view('project_app', 'project_app')->name('project_app');
// Route::view('project_details', 'project_details')->name('project_details');
// Route::view('password_create', 'password_create')->name('password_create');
// Route::view('password_reset', 'password_reset')->name('password_reset');

// Route::view('radar_chart', 'radar_chart')->name('radar_chart');
// Route::view('radial_bar_chart', 'radial_bar_chart')->name('radial_bar_chart');
// Route::view('range_slider', 'range_slider')->name('range_slider');
// Route::view('ratings', 'ratings')->name('ratings');
// Route::view('read_email', 'read_email')->name('read_email');
// Route::view('ready_to_use_form', 'ready_to_use_form')->name('ready_to_use_form');
// Route::view('ready_to_use_table', 'ready_to_use_table')->name('ready_to_use_table');
// Route::view('ribbons', 'ribbons')->name('ribbons');

// Route::view('scatter_chart', 'scatter_chart')->name('scatter_chart');
// Route::view('scrollbar', 'scrollbar')->name('scrollbar');
// Route::view('scrollpy', 'scrollpy')->name('scrollpy');
// Route::view('select', 'select')->name('select');
// Route::view('setting', 'setting')->name('setting');
// Route::view('shadow', 'shadow')->name('shadow');
// Route::view('sign_in', 'sign_in')->name('sign_in');
// Route::view('sign_in_1', 'sign_in_1')->name('sign_in_1');
// Route::view('sign_up', 'sign_up')->name('sign_up');
// Route::view('sign_up_1', 'sign_up_1')->name('sign_up_1');
// Route::view('sitemap', 'sitemap')->name('sitemap');
// Route::view('slick_slider', 'slick_slider')->name('slick_slider');
// Route::view('spinners', 'spinners')->name('spinners');
// Route::view('sweetalert', 'sweetalert')->name('sweetalert');
// Route::view('switch', 'switch')->name('switch');

// Route::view('tabler_icons', 'tabler_icons')->name('tabler_icons');
// Route::view('tabs', 'tabs')->name('tabs');
// Route::view('team', 'team')->name('team');
// Route::view('terms_condition', 'terms_condition')->name('terms_condition');
// Route::view('textarea', 'textarea')->name('textarea');
// Route::view('ticket', 'ticket')->name('ticket');
// Route::view('ticket_details', 'ticket_details')->name('ticket_details');
// Route::view('timeline', 'timeline')->name('timeline');
// Route::view('timeline_range_charts', 'timeline_range_charts')->name('timeline_range_charts');
// Route::view('to_do', 'to_do')->name('to_do');
// Route::view('tooltips_popovers', 'tooltips_popovers')->name('tooltips_popovers');
// Route::view('touch_spin', 'touch_spin')->name('touch_spin');
// Route::view('tour', 'tour')->name('tour');
// Route::view('tree-view', 'tree-view')->name('tree-view');
// Route::view('treemap_chart', 'treemap_chart')->name('treemap_chart');
// Route::view('two_step_verification', 'two_step_verification')->name('two_step_verification');
// Route::view('two_step_verification_1', 'two_step_verification_1')->name('two_step_verification_1');
// Route::view('typeahead', 'typeahead')->name('typeahead');

// Route::view('vector_map', 'vector_map')->name('vector_map');
// Route::view('video_embed', 'video_embed')->name('video_embed');
// Route::view('weather_icon', 'weather_icon')->name('weather_icon');
// Route::view('widget', 'widget')->name('widget');
// Route::view('wishlist', 'wishlist')->name('wishlist');
// Route::view('wrapper', 'wrapper')->name('wrapper');
