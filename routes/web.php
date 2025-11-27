<?php

use App\Http\Controllers\AboutUsController;
use App\Http\Controllers\Ajax\Contacts\ContactsController as NewContactsController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ContactsController;
use App\Http\Controllers\ContactUsController;
use App\Http\Controllers\CRM\CallListController;
use App\Http\Controllers\CRM\CommentsController;
use App\Http\Controllers\CRM\ContactController;
use App\Http\Controllers\CRM\CrmCategoryController;
use App\Http\Controllers\CRM\CrmCompany;
use App\Http\Controllers\CRM\CrmSettingsController;
use App\Http\Controllers\CRM\CrmTodoController;
use App\Http\Controllers\CRM\CrmToDoTypeController;
use App\Http\Controllers\CRM\DashboardController;
use App\Http\Controllers\CRM\FolderController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DriverOrderController;
use App\Http\Controllers\EconomyController;
use App\Http\Controllers\ImportTranslationController;
use App\Http\Controllers\LiveStatisticController;
use App\Http\Controllers\MeetCalendarController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PoliceReportController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductSearchController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QRController;
use App\Http\Controllers\SearchExcelController;
use App\Http\Controllers\SellerController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\Sign\SignController;
use App\Http\Controllers\Sign\TestController;
use App\Http\Controllers\StatisticController;
use App\Http\Controllers\SupportContoller;
use App\Http\Controllers\WishlistController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/signin', [AuthController::class, 'signin']);
Route::get('/callback', [AuthController::class, 'callback']);
Route::get('/signout', [AuthController::class, 'signout']);


Route::get('/one-qr', [\App\Http\Controllers\OneQrController::class, 'index'])->name('one-qr');
Route::get('/one-qr/setup', [\App\Http\Controllers\OneQrController::class, 'setup'])->name('one-qr-setup');
Route::post('/one-qr/setup', [\App\Http\Controllers\OneQrController::class, 'save'])->name('one-qr-save');

Route::multilingual('/ie-browser', [\App\Http\Controllers\IEBrowserController::class, 'index'])->name('ie-browser');

Route::middleware(['ieBrowser'])->group(function () {
    Route::multilingual('/login', [AuthController::class, 'show'])->name('auth-login');
    Route::multilingual('/welcome/{token}', [AuthController::class, 'welcome'])->name('auth-welcome');
    Route::multilingual('/login', [AuthController::class, 'login'])->name('auth-login')->method('post');
    Route::multilingual('/login-token/{token}', [AuthController::class, 'tokenLogin'])->name('token-login')->method('post');
    Route::multilingual('/forgot-password', [AuthController::class, 'forgotPassword'])->name('auth-forgot-password');
    /*Route::multilingual('/forgot-password', [AuthController::class, 'resetPassword'])
        ->method('post')->name('auth-forgot-password');*/
});
Route::multilingual('download/{token}', [\App\Http\Controllers\DownloadController::class, 'download'])
    ->name('download');

Route::middleware(['setDefaultUser', 'ieBrowser'])->group(function () {

    Route::multilingual('meet-calendar', [MeetCalendarController::class, 'index'])->name('meet-calendar');
    Route::multilingual('save-user-meet',[MeetCalendarController::class, 'saveMeet'])->name('save-meet')->method('post');
    Route::multilingual('qr-code-generate',[MeetCalendarController::class, 'createQRCodeForUser'])->name('qr-code-generate');
    Route::multilingual('show-qr-code',[MeetCalendarController::class, 'showUserQrCode'])->name('show-qr-code');
    Route::multilingual('success-meet',[MeetCalendarController::class, 'successMeet'])->name('success-meet');
    Route::multilingual('update-one-user',[MeetCalendarController::class, 'updateOneUser'])->name('update-one-user');

    Route::middleware(['isSellerLogin'])->group(function () {
        Route::prefix('stats')->name('stats.')->group(function () {
            Route::multilingual('stock', [LiveStatisticController::class, 'stock'])->name('stock');
            Route::multilingual('stock/income', [LiveStatisticController::class, 'income'])->name('stockIncome');
            Route::multilingual('stock/lastOrders', [LiveStatisticController::class, 'lastOrders'])->name('stockLastOrders');
            Route::multilingual('stock/packed', [LiveStatisticController::class, 'packed'])->name('stockPacked');
            Route::multilingual('stock/created-orders', [LiveStatisticController::class, 'createdOrders'])
                ->name('createdOrders');
            Route::multilingual('stock/delivered-orders', [LiveStatisticController::class, 'deliveredOrders'])
                ->name('deliveredOrders');
            Route::multilingual('stock/orders-chart', [LiveStatisticController::class, 'ordersChart'])
                ->name('ordersChart');
            Route::multilingual('stock/deliveries-chart', [LiveStatisticController::class, 'deliveriesChart'])
                ->name('deliveriesChart');
            Route::multilingual('stock/type-of-orders', [LiveStatisticController::class, 'typeOrders'])
                ->name('typeOrders');
            Route::multilingual('stock/live', [LiveStatisticController::class, 'stockLive'])
                ->name('stockLive');

            Route::multilingual('sellers', [LiveStatisticController::class, 'sellers'])->name('sellers');
            Route::multilingual('sellers-data', [LiveStatisticController::class, 'getSellers'])
                ->name('getSellerStats');
            Route::multilingual('sellers-report', [LiveStatisticController::class, 'sellersReport'])
                ->name('getSellerReport');


            Route::multilingual('advanced', [LiveStatisticController::class, 'advanced'])->name('advanced');
            Route::multilingual('passThrough', [LiveStatisticController::class, 'passThrough'])->name('passThrough')->method('post');

        });

        Route::multilingual('go-to-object/{customer_id}/{object_id}', [DashboardController::class, 'redirectToObject'])
            ->name('go-to-object');
        Route::multilingual('crm', [DashboardController::class, 'index'])->name('crm-dashboard');
        Route::group(['prefix' => 'crm'], function() {
            Route::multilingual('dashboard/top', [DashboardController::class, 'top'])->name('crm-dashboard-top');
            Route::multilingual('dashboard/top-seller', [DashboardController::class, 'topSellers'])
                ->name('crm-dashboard-top-sellers');
            Route::multilingual('dashboard/seller-customers', [DashboardController::class, 'sellerCustomers'])
                ->name('crm-dashboard-companies');
            Route::multilingual('dashboard/todos', [DashboardController::class, 'todos'])
                ->name('crm-dashboard-todos');
            Route::multilingual('todo', [CrmTodoController::class, 'index'])->name('todo-index');
            Route::multilingual('todo/{crmTodo}', [CrmTodoController::class, 'get'])->name('todo-get');
            Route::multilingual('todo/get', [CrmTodoController::class, 'getTodoList'])->name('get-todo-list');
            Route::multilingual('todo/store', [CrmTodoController::class, 'store'])->method('post')->name('todo-store');
            Route::multilingual('todo/create', [CrmTodoController::class, 'create'])->name('todo-create');
            Route::multilingual('todo/edit/{id}', [CrmTodoController::class, 'edit'])->name('todo-edit');
            Route::multilingual('todo/update/{id}', [CrmTodoController::class, 'update'])->method('post')->name('todo-update');
            Route::multilingual('todo/add-contact-notice', [CrmTodoController::class, 'addTodoComment'])->method('post')->name('add-contact-notice');
            Route::multilingual('todo/remove/{id?}', [CrmTodoController::class, 'destroy'])->method('post')->name('todo-remove');
            Route::multilingual('todo/remove-outlook/', [CrmTodoController::class, 'destroyOutlook'])->method('post')->name('todo-remove-outlook');
            Route::multilingual('todo/get-contacts', [CrmTodoController::class, 'getContactByCompanyId'])->method('post')->name('todo-get-contacts');
            Route::multilingual('todo/show-unfinished-todo', [CrmTodoController::class, 'showUnfinishedTodo'])->method('post')->name('show-unfinished-todo');
            Route::multilingual('todo/get-todo-by-contact-id', [CrmTodoController::class, 'getTodoByContactId'])->method('post')->name('get-todo-by-contact-id');
//            Route::multilingual('/calendar/new', [CrmTodoController::class, 'createNewEvent'])->method('post')->name('create-new-event');
//            Route::multilingual('/delete-event', [CrmTodoController::class, 'deleteEvent'])->method('post')->name('delete-event');
//            Route::multilingual('/update-event', [CrmTodoController::class, 'updateEvent'])->method('post')->name('update-event');

            Route::multilingual('todo/accept', [CrmTodoController::class, 'acceptTodo'])->name('todo-accept')->method('post');
            Route::multilingual('todo/decline', [CrmTodoController::class, 'declineTodo'])->name('todo-decline')->method('post');


            Route::multilingual('save-category', [CrmCategoryController::class, 'saveCategory'])->method('post')->name('save-category');
            Route::multilingual('get-company', [CrmCompany::class, 'getCompanyDataById'])->method('post')->name('get-company');
            Route::multilingual('create-company', [CrmCompany::class, 'createCompany'])->method('get')->name('create-company');
            Route::multilingual('create-company-confirm', [CrmCompany::class, 'createCompanyConfirm'])->method('post')->name('create-company-confirm');

            Route::multilingual('get-contacts/{id}', [CrmCompany::class, 'getCompanyContactsById'])->method('get')->name('get-company-contacts');

            Route::multilingual('last-set-statuses', [CrmCompany::class, 'lastSetStatuses'])->method('POST')->name('last-set-statuses');
            Route::multilingual('get-primary-contact', [CrmCompany::class, 'getCompanyPrimaryUser'])->method('POST')->name('get-primary-contact');

            Route::multilingual('get-company/{id?}', [CrmCompany::class, 'getCompany'])->name('get-company-id');
            Route::multilingual('insert-tags-list/{company?}', [CrmCompany::class, 'insertTagsList'])->method('post')->name('insert-tags-list');
            Route::multilingual('delete-tags-relation/{company?}/{tag?}', [CrmCompany::class, 'deleteTagsRelation'])->method('post')->name('delete-tags-relation');
            Route::multilingual('get-company-by-ids', [CrmCompany::class, 'getListCompanyByIds'])->name('get-company-by-ids');
            Route::multilingual('change-company-status', [CrmCompany::class, 'changeCompanyStatus'])->method('post')->name('change-company-status');
            Route::multilingual('filter-company', [CrmCompany::class, 'filtersCompany'])->name('filter-company');
            Route::multilingual('upload-files-company', [CrmCompany::class, 'uploadFilesCompany'])->method('post')->name('upload-files-company');
            Route::multilingual('attach-seller', [CrmCompany::class, 'attachSellerToCompany'])->method('post')->name('attach-seller');
            Route::multilingual('detach-seller', [CrmCompany::class, 'detachSellerToCompany'])->method('post')->name('detach-seller');
            Route::multilingual('primary-seller', [CrmCompany::class, 'changePrimarySeller'])->method('post')->name('primary-seller');
            Route::multilingual('settings', [CrmSettingsController::class, 'index'])->name('index-settings');
            Route::multilingual('settings/create-status', [CrmSettingsController::class, 'createStatus'])->method('post')->name('create-status');
            Route::multilingual('settings/edit-status', [CrmSettingsController::class, 'editStatus'])->method('post')->name('edit-status');
            Route::multilingual('settings/delete-status', [CrmSettingsController::class, 'deleteStatus'])->method('post')->name('delete-status');
            Route::multilingual('settings/todo-types', [CrmToDoTypeController::class, 'index'])->name('index-todo-types');
            Route::multilingual('settings/create-todo-type', [CrmToDoTypeController::class, 'create'])->method('post')->name('create-todo-type');
            Route::multilingual('settings/edit-todo-type', [CrmToDoTypeController::class, 'edit'])->method('post')->name('edit-todo-type');
            Route::multilingual('settings/delete-todo-type', [CrmToDoTypeController::class, 'delete'])->method('post')->name('delete-todo-type');
            Route::multilingual('settings/create-shop-message', [CrmSettingsController::class, 'createShopMessage'])->method('post')->name('create-shop-message');
            Route::multilingual('settings/delete-shop-message/{shopMessage?}', [CrmSettingsController::class, 'deleteShopMessage'])->method('post')->name('delete-shop-message');
            Route::multilingual('settings/update-shop-message/{shopMessage?}', [CrmSettingsController::class, 'updateShopMessage'])->method('post')->name('update-shop-message');
            Route::multilingual('move-to-in-progress', [CrmCompany::class, 'moveToInProgressCompany'])->method('post')->name('move-to-in-progress');
            Route::multilingual('move-to-in-customer', [CrmCompany::class, 'moveToInCustomerCompany'])->method('post')->name('move-to-in-customer');
            Route::multilingual('customer-info/{company_id}', [CrmCompany::class, 'customerInfo'])->name('customer-info');
            Route::multilingual('back-to-call-list', [CrmCompany::class, 'returnBackToCallList'])->method('post')->name('back-to-call-list');
            Route::multilingual('company-search', [CallListController::class, 'searchCompany'])->method('post')->name('company-search');
            Route::multilingual('company-comments/{company}', [CrmCompany::class, 'getCompanyComments'])->method('get')->name('get-company-comments');
            Route::multilingual('company-todos/{company}', [CrmCompany::class, 'getCompanyTodos'])->method('get')->name('get-company-todos');


            Route::multilingual('call-list', [CallListController::class, 'index'])->name('call-list');
            Route::multilingual('call-list/in-progress', [CrmCompany::class, 'inProgressCompany'])->name('in-progress');
            Route::multilingual('call-list/in-customer', [CrmCompany::class, 'inCustomerCompany'])->name('in-customer');
            Route::multilingual('call-list/save-new-call-list', [CallListController::class, 'saveNewCallList'])->method('post')->name('save-new-call-list');
            Route::multilingual('call-list/add-call-list', [CallListController::class, 'addToCompanyToCreatedCallList'])->method('post')->name('add-call-list');
            Route::multilingual('call-list/all-call-list', [CallListController::class, 'callLists'])->name('all-call-list');
            Route::multilingual('call-list/add-call-list-all', [CallListController::class, 'addCallListToAll'])->method('post')->name('add-call-list-all');
            Route::multilingual('call-list/add-call-list-not-assigned', [CallListController::class, 'addCallListNotAssign'])->method('post')->name('add-call-list-not-assigned');
            Route::multilingual('call-list/add-call-list-me', [CallListController::class, 'addCallListMe'])->method('post')->name('add-call-list-me');
            Route::multilingual('call-list/assign-callList', [CallListController::class, 'assignCallList'])->method('post')->name('assign-callList');
            Route::multilingual('call-list/update-assign-callList', [CallListController::class, 'updateAssignCallList'])->method('post')->name('update-assign-callList');
            Route::multilingual('call-list/live-search', [CallListController::class, 'liveSearchCallList'])->method('post')->name('live-search');
            Route::multilingual('call-list/soft-delete', [CallListController::class, 'softDeleteCallList'])->method('post')->name('soft-delete');
            Route::multilingual('call-list/soft-archive', [CallListController::class, 'softArchiveCallList'])->method('post')->name('soft-archive');
            Route::multilingual('call-list/return-call-list', [CallListController::class, 'returnCallList'])->method('post')->name('return-call-list');
            Route::multilingual('call-list/return-deleted-call-list', [CallListController::class, 'returnDeletedCallList'])->method('post')->name('return-deleted-call-list');

            Route::multilingual('import', [CallListController::class, 'importExel'])->method('post')->name('import');
            Route::multilingual('remove-file-upload-file-company/{id}/{company_id}', [CrmCompany::class, 'removeUploadFile'])->name('remove-file-upload-file-company');
            Route::multilingual('remove-file-upload-file-contact/{id}/{contact_id}', [ContactController::class, 'removeUploadFile'])->name('remove-file-upload-file-contact');

            Route::multilingual('add-new-contact', [ContactController::class, 'addNewContact'])->method('post')->name('add-new-contact');
            Route::multilingual('upload-files-contact', [ContactController::class, 'uploadFilesContact'])->method('post')->name('upload-files-contact');
            Route::multilingual('edit-contact', [ContactController::class, 'editContact'])->method('post')->name('edit-contact');
            Route::multilingual('send-invite-contact', [ContactController::class, 'sendInvite'])->method('post')->name('send-invite-contact');
            Route::multilingual('contact-edit-has-account', [ContactController::class, 'editHasAccountContact'])->method('post')->name('contact-edit-has-account');
            Route::multilingual('contact-edit-store-admin', [ContactController::class, 'editStoreAdminContact'])->method('post')->name('contact-edit-store-admin');
            Route::multilingual('remove-contact/{id}/{company_id}', [ContactController::class, 'removeContact'])->name('remove-contact');
            Route::multilingual('get-contact/{id}', [ContactController::class, 'getContactById'])->name('get-contact');
            Route::multilingual('change-contact-status', [ContactController::class, 'changeContactStatus'])->method('post')->name('change-contact-status');

            // HOTFIX TODO: remove post route
            Route::multilingual('last-contact-comment', [ContactController::class, 'lastComments'])->method('post')->name('last-contact-comment');
            Route::multilingual('last-contact-comment', [ContactController::class, 'lastComments'])->method('get')->name('get-last-contact-comment');

            Route::multilingual('contact/{contact}/todo', [ContactController::class, 'getTodos'])->method('get')->name('contact.todo.index');

            Route::multilingual('add-new-comment', [CommentsController::class, 'addNewComment'])->method('post')->name('add-new-comment');
            Route::multilingual('edit-comment', [CommentsController::class, 'editComment'])->method('post')->name('edit-comment');
            Route::multilingual('live-edit-comment', [CommentsController::class, 'liveEditComment'])->method('post')->name('live-edit-comment');
            Route::multilingual('remove-comment', [CommentsController::class, 'removeComment'])->method('post')->name('remove-comment');



            Route::multilingual('files', [FolderController::class, 'index'])->name('folders');
            Route::multilingual('files/create-folder', [FolderController::class, 'createFolder'])
                ->method('post')->name('createFolder');
            Route::multilingual('upload-files', [FolderController::class, 'uploadFilesToFolder'])->method('post')->name('upload-files');
            Route::multilingual('ajax-upload-files', [FolderController::class, 'ajaxResponseFileUpload'])->method('post')->name('ajax-upload-files');
            Route::multilingual('delete-files', [FolderController::class, 'deleteFiles'])->method('post')->name('delete-files');
            Route::multilingual('rename-file-or-folder', [FolderController::class, 'renameFileOrFolder'])
                ->method('post')->name('rename-file-or-folder');
        });

        Route::multilingual('route-planning', [DriverOrderController::class, 'index'])->name('driver-order.index');
        Route::multilingual('route-planning/drivers', [DriverOrderController::class, 'drivers'])->name('driver-order.drivers');
    });

    Route::multilingual('ajax-search', [ProductSearchController::class, 'ajaxSearch'])->method('post')
        ->name('ajax-search');

    Route::middleware(['sellerHasChosenCustomer'])->group(function () {
        Route::multilingual('/test-ui', [TestController::class, 'devUi'])
            ->name('dev-ui');

        Route::middleware(['userHasToken'])->group(function () {
            Route::multilingual('/economy', [EconomyController::class, 'index'])->name('menu-economy-index');
            Route::multilingual('/police-report', [PoliceReportController::class, 'index'])->name('police-report');
            Route::multilingual('/police-report-finish',
                [PoliceReportController::class, 'policeReportFinish'])->name('police-report-finish');
            Route::multilingual('/police-report/export-translates',
                [PoliceReportController::class, 'exportTranslatesCsv'])->name('export-translates');
            Route::multilingual('/police-report/chosen-object',
                [PoliceReportController::class, 'showObjects'])->name('chosen-object');
            Route::multilingual('/police-report/save-object',
                [PoliceReportController::class, 'saveObject'])->name('save-object')->method('post');
            Route::multilingual('/police-report/chosen-products/',
                [PoliceReportController::class, 'showProduct'])->name('chosen-products');
            Route::multilingual('/police-report/save-products/',
                [PoliceReportController::class, 'saveProducts'])->name('save-product')->method('post');
            Route::multilingual('/police-report/delete-report/',
                [PoliceReportController::class, 'deleteRepost'])->name('delete-report')->method('post');
            Route::multilingual('/police-report/chosen-list-product',
                [PoliceReportController::class, 'showChosenListProduct'])->name('chosen-list-product');
            Route::multilingual('/police-report/report', [PoliceReportController::class, 'report'])->name('report');
            Route::multilingual('/police-report/upload-report',
                [PoliceReportController::class, 'uploadPoliceReport'])->name('upload-report')->method('post');
            Route::multilingual('/police-report/upload-report-back',
                [PoliceReportController::class, 'uploadPoliceReportBack'])->name('upload-report-back')->method('post');
            Route::multilingual('/police-report/insurance',
                [PoliceReportController::class, 'insurance'])->name('insurance');
            Route::multilingual('/police-report/save-insurance-data',
                [PoliceReportController::class, 'saveInsuranceData'])->name('save-insurance-data')->method('post');
        });

        Route::multilingual('/', [ShopController::class, 'index'])->name('shop-index');
        Route::multilingual('/order-from-not-auth-user', [ShopController::class, 'orderFromNotAuthUser'])->method('post')->name('order-from-not-auth-user');
        Route::multilingual('search-products', [ProductSearchController::class, 'search'])->method('get')
            ->name('search-products');
        Route::multilingual('filtered-products', [ProductSearchController::class, 'filteredProducts'])->method('post')
            ->name('filtered-products');
        //TODO переделать категории , сделать неограниченную вложеность
        Route::multilingual('kategori/{slug?}/{child_one?}/{child_two?}/{child_three?}/{child_four?}/{child_five?}', [ShopController::class, 'category'])
            ->name('shop-category');
        //TODO переделать категории , сделать неограниченную вложеность
        Route::multilingual(
            'kategori/{slug?}/{child_one?}/{child_two?}/{child_three?}/{child_four?}/{child_five?}',
            [ShopController::class, 'ajaxCategoryProducts']
        )->method('post')->name('shop-ajax-products');

        Route::multilingual('produkt/{slug?}', [ShopController::class, 'product'])->name('shop-product');
        Route::multilingual('translation/import-category', [ImportTranslationController::class, 'importCategory'])
            ->method('post')->name('translation.import-category');
        Route::multilingual('translation/import-parameter', [ImportTranslationController::class, 'importParameter'])
            ->method('post')->name('translation.import-parameter');
        Route::multilingual('qr/{code?}', [QRController::class, 'show'])->name('qr');

        Route::middleware('userHasToken')->group(function () {
            Route::multilingual('/change-password', [AuthController::class, 'changePassword'])
                ->method('post')->name('auth-change-password');
            Route::multilingual('/profile', [ProfileController::class, 'index'])->name('profile-show');
            Route::multilingual('/profile/{id}', [ProfileController::class, 'show'])->name('profile-show-contact');

            Route::middleware('isShopAdmin')->group(function () {
                Route::multilingual('/edit-company', [CrmCompany::class, 'editCompany'])->method('post')->name('edit-company');
            });

            Route::multilingual('/objects', [CustomerController::class, 'objects'])->name('customer-objects');
            Route::multilingual('/objects/archive', [CustomerController::class, 'objectsArchive'])->name('customer-objects-archive');
            Route::multilingual('/objects', [CustomerController::class, 'createObject'])
                ->method('post')->name('customer-create-object');
            Route::multilingual('/objects/{id}', [CustomerController::class, 'showObject'])->name('customer-object');
            Route::multilingual('/objects/unarchive/{id}', [CustomerController::class, 'unarchiveObject'])->method('post')->name('customer-object-unarchive');
            Route::multilingual('/objects/{id}', [CustomerController::class, 'closeObject'])
                ->method('post')->name('customer-close-object');

            Route::multilingual('/objects/export/{id}', [CustomerController::class, 'exportObject'])
                ->name('customer-export-object');

            Route::multilingual('/change-contact-in-object', [CustomerController::class, 'changeContact'])
                ->method('post')->name('change-contact-in-object');
            Route::multilingual('/update-object', [CustomerController::class, 'updateObject'])
                ->method('post')->name('update-object');
            Route::multilingual('/object-move-tools/{id}', [CustomerController::class, 'moveObject'])
                ->name('object-move-tools');
            Route::multilingual('/object-move-tools/{id}', [CustomerController::class, 'moveObjectPost'])
                ->method('post');
            Route::multilingual('/change-secondary-in-object', [CustomerController::class, 'secondaryContact'])
                ->method('post')->name('change-secondary-in-object');
            Route::multilingual('/profile/contacts', [CustomerController::class, 'contacts'])
                ->name('customer-contacts');
            Route::multilingual('/profile/contacts/{id}', [CustomerController::class, 'contactsSizes'])
                ->name('customer-contacts-sizes');
            Route::multilingual('/profile/clear-duplicates', [CustomerController::class, 'clearDuplicatedContacts'])
                ->name('clear-duplicates');
            Route::multilingual('/profile/contacts', [CustomerController::class, 'createContact'])->method('post')
            ->name('create-contact');
            Route::multilingual('/profile/edit-contact', [CustomerController::class, 'editContact'])
                ->method('post')->name('editContact');
            Route::multilingual('/profile/contacts/{id}', [CustomerController::class, 'removeContact'])
                ->method('delete')->name('removeContact');
            Route::multilingual('get-resource-product/{primary_id?}/{order_id?}', [ProductController::class, 'getResourceProduct'])
                ->name('get-resource-product');

            Route::multilingual('profile/search-words', [SearchExcelController::class, 'index'])->name('search-words');
            Route::multilingual('/download_search_exсel', [SearchExcelController::class, 'download']);

            Route::multilingual('/contacts', [ContactsController::class, 'index'])->method('get')
                ->name('contacts');

            Route::prefix('order')->name('order.')->group(function () {
                Route::multilingual('list', [OrderController::class, 'list'])->name('list');
                Route::multilingual('{id}', [OrderController::class, 'info'])->name('info');
                Route::multilingual('cancel/{id}', [OrderController::class, 'cancel'])->name('cancel');
            });

            Route::prefix('cart')->name('cart.')->group(function () {
                Route::multilingual('add-product', [CartController::class, 'addProduct'])
                    ->name('add-product')->method('post');
                Route::multilingual('add-package', [CartController::class, 'addPackage'])
                    ->name('add-package')->method('post');
                Route::multilingual('remove-product', [CartController::class, 'remove'])
                    ->name('remove-product')->method('post');
                Route::multilingual('change-discount-product', [CartController::class, 'changeDiscount'])->name('change-discount-product')->method('post');
                Route::multilingual('change-price-product', [CartController::class, 'changePrice'])->name('change-price-product')->method('post');
                Route::multilingual('change-amount-product', [CartController::class, 'changeAmount'])->name('change-amount-product')->method('post');
                Route::multilingual('get-cart', [CartController::class, 'getCart'])->name('getCart');
                Route::multilingual('empty-cart', [CartController::class, 'emptyCart'])->name('emptyCart')->method('post');

                Route::multilingual('return-order', [CartController::class, 'returnOrder'])
                    ->name('return-order')->method('post');
            });

            Route::multilingual('wishlist', [WishlistController::class, 'index'])->name('wishlist');

            Route::prefix('wishlist')->name('wishlist.')->group(function () {
                Route::multilingual('shared', [WishlistController::class, 'shared'])->name('shared');
                Route::multilingual('archived', [WishlistController::class, 'archived'])->name('archived');

                Route::multilingual('{id}', [WishlistController::class, 'page'])->where('id', '[0-9]+')->name('page');
                Route::multilingual('{id}/cart', [WishlistController::class, 'cartPage'])->where('id', '[0-9]+')->name('cart');

                Route::multilingual('setting/{id}', [WishlistController::class, 'setting'])->name('setting');

                Route::multilingual('create', [WishlistController::class, 'create'])->name('create')->method('get');
            });

            Route::prefix('checkout')->name('checkout.')->group(function () {
                Route::multilingual('checkout', [CheckoutController::class, 'index'])
                    ->name('index')->middleware('isEmptyCart');
                Route::multilingual('create-order', [CheckoutController::class, 'createOrder'])
                    ->name('create-order')->method('post');
                Route::multilingual('return-order', [CheckoutController::class, 'returnOrderShow'])
                    ->name('return-order');
                Route::multilingual('return-order', [CheckoutController::class, 'returnOrder'])
                    ->name('return-order')->method('post');
                Route::multilingual('checkout-items', [CheckoutController::class, 'getCheckoutItems'])
                    ->name('checkout-items');
            });

            Route::multilingual('statistic', [StatisticController::class, 'index'])->name('statistic');
            Route::multilingual('email-to-support', [SupportContoller::class, 'emailToSupport'])
                ->name('email-to-support')->method('post');
        });

    });

    Route::multilingual('about-us', [AboutUsController::class, 'index'])->name('aboutUs');
    Route::multilingual('contact-us', [ContactUsController::class, 'index'])->name('contactUs');
    Route::multilingual('contact-us', [ContactUsController::class, 'sendEmail'])->method('post');

    Route::prefix('seller')->name('seller.')->middleware(['userHasToken'])->group(function () {
        Route::multilingual('customers', [SellerController::class, 'customers'])
            ->name('customers');
        Route::multilingual('set-customer/{id}', [SellerController::class, 'setCustomer'])
            ->name('set-customer');
    });

    Route::multilingual('/logout', [AuthController::class, 'logout'])->name('auth-logout');

    // Sign
    Route::prefix('bli-kund')->name('sign.')->group(function() {
        Route::multilingual('', [SignController::class, 'index'])->name('index');
        Route::multilingual('company/{token}', [SignController::class, 'company'])->name('company');
        Route::multilingual('form/{token}/{orgnumber?}', [SignController::class, 'form'])->name('form');
        Route::multilingual('done/{token}', [SignController::class, 'done'])->name('done')->method('post');
        Route::multilingual('login-bankid', [SignController::class, 'doLogingBankid'])->name('login-bankid')->method('post');
        Route::multilingual('login-bankid/poll', [SignController::class, 'pollLogingBankid'])->name('poll_login_bankid')->method('post');
        Route::multilingual('get-cs-data/{orgnumber}', [SignController::class, 'getCsData'])->method('get');
    });
});
