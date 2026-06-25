<?php

use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\CS\BanController;
use App\Http\Controllers\CS\ReportController as CSReportController;
use App\Http\Controllers\CS\SupportChatController as CSSupportChatController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EditionController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Seller\CustomerOrderController;
use App\Http\Controllers\Seller\DashboardController as SellerDashboardController;
use App\Http\Controllers\Seller\MessageController as SellerChatController;
use App\Http\Controllers\Seller\OrderController;
use App\Http\Controllers\Seller\OrderController as SellerOrderController;
use App\Http\Controllers\Seller\ReportController as SellerReportController;
use App\Http\Controllers\Seller\StockController;
use App\Http\Controllers\Seller\TopupController as SellerTopupController;
use App\Http\Controllers\User\ReportController as UserReportController;
use App\Http\Controllers\User\SellerMessageController;
use App\Http\Controllers\User\ShopController;
use App\Http\Controllers\User\SupportChatController as UserSupportChatController;
use App\Http\Controllers\User\SwitchRoleController;
use App\Http\Controllers\User\TopupController;
use App\Models\AdminOrder;
use App\Models\News;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return match (auth()->user()->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'seller' => redirect()->route('seller.dashboard'),
            default => redirect()->route('user.dashboard'),
        };
    }

    return redirect()->route('login');
});

// Auth
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register')->middleware('guest');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Semua route admin yang sudah ada, bungkus jadi:
Route::middleware(['role:admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/about', fn () => view('admin.about'))->name('admin.about');

    Route::match(['get'], '/brands', [BrandController::class, 'index'])->name('brands.index');
    Route::match(['get'], '/brands/view/{id}', [BrandController::class, 'view'])->name('brands.view');
    Route::match(['get'], '/brands/create', [BrandController::class, 'create'])->name('brands.create');
    Route::match(['post'], '/brands/insert', [BrandController::class, 'insert'])->name('brands.insert');
    Route::match(['get'], '/brands/edit/{id}', [BrandController::class, 'edit'])->name('brands.edit');
    Route::match(['post'], '/brands/update/', [BrandController::class, 'update'])->name('brands.update');
    Route::match(['post'], '/brands/delete/', [BrandController::class, 'delete'])->name('brands.delete');

    Route::match(['get'], '/editions', [EditionController::class, 'index'])->name('editions.index');
    Route::match(['get'], '/editions/view/{id}', [EditionController::class, 'view'])->name('editions.view');
    Route::match(['get'], '/editions/create', [EditionController::class, 'create'])->name('editions.create');
    Route::match(['post'], '/editions/insert', [EditionController::class, 'insert'])->name('editions.insert');
    Route::match(['get'], '/editions/edit/{id}', [EditionController::class, 'edit'])->name('editions.edit');
    Route::match(['post'], '/editions/update/', [EditionController::class, 'update'])->name('editions.update');
    Route::match(['post'], '/editions/delete/', [EditionController::class, 'delete'])->name('editions.delete');

    Route::match(['get'], '/products', [ProductController::class, 'index'])->name('products.index');
    Route::match(['get'], '/products/view/{id}', [ProductController::class, 'view'])->name('products.view');
    Route::match(['get'], '/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::match(['post'], '/products/insert', [ProductController::class, 'insert'])->name('products.insert');
    Route::match(['get'], '/products/edit/{id}', [ProductController::class, 'edit'])->name('products.edit');
    Route::match(['post'], '/products/update/', [ProductController::class, 'update'])->name('products.update');
    Route::match(['post'], '/products/delete/', [ProductController::class, 'delete'])->name('products.delete');

    Route::match(['get'], '/news', [NewsController::class, 'index'])->name('news.index');
    Route::match(['get'], '/news/view/{id}', [NewsController::class, 'view'])->name('news.view');
    Route::match(['get'], '/news/create', [NewsController::class, 'create'])->name('news.create');
    Route::match(['post'], '/news/insert', [NewsController::class, 'insert'])->name('news.insert');
    Route::match(['get'], '/news/edit/{id}', [NewsController::class, 'edit'])->name('news.edit');
    Route::match(['post'], '/news/update/', [NewsController::class, 'update'])->name('news.update');
    Route::match(['post'], '/news/delete/', [NewsController::class, 'delete'])->name('news.delete');

    Route::get('/admin/profile', [ProfileController::class, 'edit'])->name('admin.profile');
    Route::post('/admin/profile', [ProfileController::class, 'update'])->name('admin.profile.update');

    Route::get('/admin/orders', [AdminOrderController::class, 'index'])->name('admin.orders.index');
    Route::get('/admin/orders/{id}', [AdminOrderController::class, 'show'])->name('admin.orders.show');
    Route::post('/admin/orders/{id}/accept', [AdminOrderController::class, 'accept'])->name('admin.orders.accept');
    Route::post('/admin/orders/{id}/reject', [AdminOrderController::class, 'reject'])->name('admin.orders.reject');
    Route::post('/admin/orders/{id}/status', [AdminOrderController::class, 'updateStatus'])->name('admin.orders.status');
    Route::get('/admin/reports', [AdminReportController::class, 'index'])->name('admin.reports.index');
    Route::get('/admin/reports/export', [AdminReportController::class, 'export'])->name('admin.reports.export');

    Route::get('/admin/users', [UserController::class, 'index'])->name('admin.users.index');
    Route::get('/admin/users/create', [UserController::class, 'create'])->name('admin.users.create');
    Route::post('/admin/users', [UserController::class, 'store'])->name('admin.users.store');
    Route::get('/admin/users/{id}/edit', [UserController::class, 'edit'])->name('admin.users.edit');
    Route::put('/admin/users/{id}', [UserController::class, 'update'])->name('admin.users.update');
    Route::delete('/admin/users/{id}', [UserController::class, 'destroy'])->name('admin.users.destroy');
});

Route::middleware(['role:seller'])->group(function () {
    Route::get('/seller/dashboard', [SellerDashboardController::class, 'index'])->name('seller.dashboard');
    Route::get('/seller/profile', [ProfileController::class, 'editUser'])->name('seller.profile');
    Route::post('/seller/profile', [ProfileController::class, 'updateUser'])->name('seller.profile.update');
    Route::get('/seller/topup', [SellerTopupController::class, 'index'])->name('seller.topup.index');
    Route::get('/seller/topup/form', [SellerTopupController::class, 'showForm'])->name('seller.topup.form');
    Route::post('/seller/topup/form', [SellerTopupController::class, 'submitAmount'])->name('seller.topup.submit');
    Route::get('/seller/topup/otp', [SellerTopupController::class, 'showOtp'])->name('seller.topup.otp');
    Route::post('/seller/topup/otp', [SellerTopupController::class, 'verifyOtp'])->name('seller.topup.verify');
    Route::get('/seller/switch-role', [SwitchRoleController::class, 'show'])->name('seller.switch_role');
    Route::post('/seller/switch-role', [SwitchRoleController::class, 'submit'])->name('seller.switch_role.submit');
    Route::get('/seller/switch-role/otp', [SwitchRoleController::class, 'showOtp'])->name('seller.switch_role.otp');
    Route::post('/seller/switch-role/otp', [SwitchRoleController::class, 'verifyOtp'])->name('seller.switch_role.verify');

    Route::get('/seller/orders/products', [SellerOrderController::class, 'products'])->name('seller.orders.products');
    Route::post('/seller/orders/checkout', [SellerOrderController::class, 'checkout'])->name('seller.orders.checkout');
    Route::post('/seller/orders/submit', [SellerOrderController::class, 'submit'])->name('seller.orders.submit');
    Route::get('/seller/orders', [SellerOrderController::class, 'index'])->name('seller.orders.index');
    Route::get('/seller/orders/{id}', [SellerOrderController::class, 'show'])->name('seller.orders.show');
    Route::post('/seller/orders/{id}/confirm', [SellerOrderController::class, 'confirm'])->name('seller.orders.confirm');

    Route::get('/seller/stocks', [StockController::class, 'index'])->name('seller.stocks.index');
    Route::get('/seller/orders/{id}/waiting', function ($id) {
        $order = AdminOrder::where('seller_id', auth()->id())->findOrFail($id);

        return view('seller.orders.waiting', compact('order'));
    })->name('seller.orders.waiting');
    Route::get('/seller/orders/{id}/status', function ($id) {
        $order = AdminOrder::where('seller_id', auth()->id())->findOrFail($id);

        return response()->json(['verified' => $order->payment_verified]);
    })->name('seller.orders.status');

    Route::delete('/seller/orders/{id}/cancel', [SellerOrderController::class, 'cancel'])->name('seller.orders.cancel');

    Route::get('/seller/customer-orders', [CustomerOrderController::class, 'index'])->name('seller.customer_orders.index');
    Route::get('/seller/customer-orders/{id}', [CustomerOrderController::class, 'show'])->name('seller.customer_orders.show');
    Route::post('/seller/customer-orders/{id}/status', [CustomerOrderController::class, 'updateStatus'])->name('seller.customer_orders.status');

    Route::post('/seller/customer-orders/{id}/accept', [CustomerOrderController::class, 'accept'])->name('seller.customer_orders.accept');
    Route::post('/seller/customer-orders/{id}/reject', [CustomerOrderController::class, 'reject'])->name('seller.customer_orders.reject');
    Route::get('/seller/reports', [SellerReportController::class, 'index'])->name('seller.reports.index');
    Route::get('/seller/reports/export', [SellerReportController::class, 'export'])->name('seller.reports.export');

    Route::get('/seller/messages', [SellerChatController::class, 'index'])->name('seller.messages.index');
    Route::get('/seller/messages/{sellerStockId}/{userId}', [SellerChatController::class, 'show'])->name('seller.messages.show');
    Route::post('/seller/messages/{sellerStockId}/{userId}/send', [SellerChatController::class, 'send'])->name('seller.messages.send');
    Route::get('/seller/messages/{sellerStockId}/{userId}/poll', [SellerChatController::class, 'poll'])->name('seller.messages.poll');
});

Route::middleware(['role:user'])->group(function () {
    Route::get('/user/dashboard', fn () => view('user.dashboard'))->name('user.dashboard');
    Route::get('/user/profile', [ProfileController::class, 'editUser'])->name('user.profile');
    Route::post('/user/profile', [ProfileController::class, 'updateUser'])->name('user.profile.update');

    // Topup
    Route::get('/user/topup', [TopupController::class, 'index'])->name('user.topup.index');
    Route::get('/user/topup/form', [TopupController::class, 'showForm'])->name('user.topup.form');
    Route::post('/user/topup/form', [TopupController::class, 'submitAmount'])->name('user.topup.submit');
    Route::get('/user/topup/otp', [TopupController::class, 'showOtp'])->name('user.topup.otp');
    Route::post('/user/topup/otp', [TopupController::class, 'verifyOtp'])->name('user.topup.verify');

    // Switch role
    Route::get('/user/switch-role', [SwitchRoleController::class, 'show'])->name('user.switch_role');
    Route::post('/user/switch-role', [SwitchRoleController::class, 'submit'])->name('user.switch_role.submit');
    Route::get('/user/switch-role/otp', [SwitchRoleController::class, 'showOtp'])->name('user.switch_role.otp');
    Route::post('/user/switch-role/otp', [SwitchRoleController::class, 'verifyOtp'])->name('user.switch_role.verify');

    Route::get('/user/news', function () {
        $news = News::latest()->get();

        return view('user.news.index', compact('news'));
    })->name('user.news.index');

    Route::get('/user/news/{id}', function ($id) {
        $news = News::findOrFail($id);

        return view('user.news.view', compact('news'));
    })->name('user.news.view');

    Route::get('/user/about', fn () => view('user.about'))->name('user.about');

    Route::get('/user/shop', [ShopController::class, 'index'])->name('user.shop.index');
    Route::post('/user/shop/checkout', [ShopController::class, 'checkout'])->name('user.shop.checkout');
    Route::post('/user/shop/submit', [ShopController::class, 'submit'])->name('user.shop.submit');
    Route::get('/user/shop/waiting/{id}', [ShopController::class, 'waiting'])->name('user.shop.waiting');
    Route::get('/user/shop/waiting/{id}/status', [ShopController::class, 'paymentStatus'])->name('user.shop.status');
    Route::delete('/user/shop/{id}/cancel', [ShopController::class, 'cancel'])->name('user.shop.cancel');
    Route::get('/user/orders', [ShopController::class, 'orders'])->name('user.orders.index');
    Route::get('/user/orders/{id}', [ShopController::class, 'orderShow'])->name('user.shop.order.show');
    Route::post('/user/orders/{id}/confirm', [ShopController::class, 'confirm'])->name('user.shop.confirm');

    Route::get('/user/support', [UserSupportChatController::class, 'index'])->name('user.support.index');
    Route::get('/user/support/{id}', [UserSupportChatController::class, 'show'])->name('user.support.show');
    Route::post('/user/support/{id}/send', [UserSupportChatController::class, 'send'])->name('user.support.send');
    Route::get('/user/support/{id}/poll', [UserSupportChatController::class, 'poll'])->name('user.support.poll');
    Route::post('/user/report', [UserReportController::class, 'store'])->name('user.report.store');
    Route::get('/user/messages/{sellerStockId}', [SellerMessageController::class, 'show'])->name('user.messages.show');
    Route::post('/user/messages/{sellerStockId}/send', [SellerMessageController::class, 'send'])->name('user.messages.send');
    Route::get('/user/messages/{sellerStockId}/poll', [SellerMessageController::class, 'poll'])->name('user.messages.poll');
});

Route::middleware(['role:customer_support'])->group(function () {
    Route::get('/cs/dashboard', fn () => view('cs.dashboard'))->name('cs.dashboard');
    Route::get('/cs/bans', [BanController::class, 'index'])->name('cs.bans.index');
    Route::post('/cs/bans/{id}', [BanController::class, 'ban'])->name('cs.bans.ban');
    Route::post('/cs/bans/{id}/unban', [BanController::class, 'unban'])->name('cs.bans.unban');
    Route::get('/cs/reports', [CSReportController::class, 'index'])->name('cs.reports.index');
    Route::post('/cs/reports/{id}/status', [CSReportController::class, 'updateStatus'])->name('cs.reports.status');
    Route::get('/cs/chats', [CSSupportChatController::class, 'index'])->name('cs.chats.index');
    Route::get('/cs/chats/{id}', [CSSupportChatController::class, 'show'])->name('cs.chats.show');
    Route::post('/cs/chats/{id}/send', [CSSupportChatController::class, 'send'])->name('cs.chats.send');
    Route::get('/cs/chats/{id}/poll', [CSSupportChatController::class, 'poll'])->name('cs.chats.poll');
});

Route::get('/pay/{token}', [OrderController::class, 'verifyPayment'])->name('seller.orders.pay');

Route::get('/user-pay/{token}', [ShopController::class, 'verifyPayment'])->name('user.shop.pay');
