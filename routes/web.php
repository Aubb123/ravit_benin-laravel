<?php

use App\Http\Controllers\AccountDeletionRequestController;
use App\Http\Controllers\AmbassadorController;
use App\Http\Controllers\ApiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BecomeFinancierController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepositController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\GuaranteeController;
use App\Http\Controllers\MainController;
use App\Http\Controllers\MerchantApplicationController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PackController;
use App\Http\Controllers\PayController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReplyController;
use App\Http\Controllers\RewardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WithdrawalController;
use Illuminate\Support\Facades\Route;

Route::controller(MainController::class)->group(function () {
    Route::get('/', 'onboarding')->name('onboarding');
    Route::get('terms-and-conditions', 'mobile_terms_and_conditions')->name('mobile.terms.and.conditions');
    Route::get('privacy-policy', 'mobile_privacy_policy')->name('mobile.privacy.policy');
});

Route::controller(AuthController::class)->group(function () {
    // Guest
    Route::middleware('guest')->group(function () {
        // Routes liée au système d'inscription et de connexion
        Route::get('/register', 'register')->name('register');
        Route::post('/register/store', 'register_store')->name('register.store');
        Route::get('/login', 'login')->name('login');
        Route::post('/login/store', 'login_store')->name('login.store');
        // Routes liée au système de mot de passe oublié 
        Route::get('/forgot/password', 'forgot_password')->middleware('throttle:8,1')->name('forgot.password');
        Route::post('/forgot/password/send/link', 'forgot_password_send_link')->middleware('throttle:8,1')->name('forgot.password.send.link');
        Route::get('/forgot/password/verify/otp/{token}', 'forgot_password_verify_otp')->middleware('throttle:8,1')->name('forgot.password.verify.otp');
        Route::post('/forgot/password/verify/otp/store/{token}', 'forgot_password_verify_otp_store')->middleware('throttle:8,1')->name('forgot.password.verify.otp.store');
        Route::get('/forgot/password/edit/new/password/{token}/{otp_code}', 'forgot_password_edit_new_password')->middleware('throttle:8,1')->name('forgot.password.edit.new.password');
        Route::put('/forgot/password/update/new/password/{token}', 'forgot_password_update_new_password')->middleware('throttle:8,1')->name('forgot.password.update.new.password');
    });

    // Auth
    Route::middleware('auth')->group(function () {
        // Routes de déconnexion
        Route::post('/logout', 'logout')->name('logout');
        // Routes liée au système d'activation de compte
        Route::get('/confirm/email/verifie/use_otp', 'email_verifie_use_otp')->name('email.verifie.use-otp');
        Route::post('/confirm/email/resend', 'email_resend')->middleware('throttle:8,1')->name('email.resend');
        Route::put('/confirm/email/change', 'email_change')->middleware('throttle:8,1')->name('email.change');
        Route::post('/confirm/email/confirm', 'email_confirm')->middleware(['throttle:8,1'])->name('email.confirm');
        // Route compte bloqué
        Route::get('/account/blocked', 'account_blocked')->name('account.blocked');
    });
});

Route::prefix('/mobile/mtn/momo/payment')->group(function () {
    Route::controller(ApiController::class)->group(function () {
        // Route::post('/payement', 'payement')->name('mobile.payement');
        Route::post('/callback', 'callback')->name('mobile.callback');
        Route::get('/checkMtn/{uuid}', 'checkMtn')->name('mobile.checkMtn');
        // Route d'annullation 
        Route::get('/cancel/deposit', 'mobile_cancel_deposit')->name('mobile.cancel.deposit');
    });
});

Route::middleware('auth', 'verifyUserAccount', 'verifiedUserEmailIsConfirm', 'checkCautionBalance', 'checkExpiredOrders')->group(function () {

    Route::prefix('/mobile')->group(function () {
        // Start Route des mains 
        Route::prefix('mains')->group(function () {
            Route::controller(MainController::class)->group(function () {
                Route::get('/accueil', 'mobile_mains_index')->name('mobile.index');
                Route::get('/categories/show/{token}', 'mobile_categories_show')->name('mobile.categories.show');
                Route::get('/orders/notpaid', 'mobile_orders_notpaid')->name('mobile.orders.notpaid');
            });
        });
        // End Route des mains

        // Start Route des rewards 
        Route::prefix('rewards')->group(function () {
            Route::controller(RewardController::class)->group(function () {
                Route::get('/index', 'mobile_rewards_index')->name('mobile.rewards.index');
                Route::get('/show/{token}', 'mobile_rewards_show')->name('mobile.rewards.show');
            });
        });
        // End Route des rewards

        // Start Route des blogs 
        Route::prefix('blogs')->group(function () {
            Route::controller(BlogController::class)->group(function () {
                Route::get('/index', 'mobile_blogs_index')->name('mobile.blogs.index');
                Route::get('/show/{token}', 'mobile_blogs_show')->name('mobile.blogs.show');
            });
        });
        // End Route des blogs

        // Start Route comments 
        Route::prefix('comments')->group(function () {
            Route::controller(CommentController::class)->group(function () {
                Route::post('/store', 'mobile_comments_store')->name('mobile.comments.store');
                Route::get('/show/{token}', 'mobile_comments_show')->name('mobile.comments.show');
                Route::get('/edit/{token}', 'mobile_comments_edit')->name('mobile.comments.edit');
                Route::put('/update/{token}', 'mobile_comments_update')->name('mobile.comments.update');
                Route::delete('/destroy/{token}', 'mobile_comments_destroy')->name('mobile.comments.destroy');
            });
        });
        // End Route comments

        // Start Route replies 
        Route::prefix('replies')->group(function () {
            Route::controller(ReplyController::class)->group(function () {
                Route::post('/store', 'mobile_replies_store')->name('mobile.replies.store');
                Route::get('/show/{token}', 'mobile_replies_show')->name('mobile.replies.show');
                Route::get('/edit/{token}', 'mobile_replies_edit')->name('mobile.replies.edit');
                Route::put('/update/{token}', 'mobile_replies_update')->name('mobile.replies.update');
                Route::delete('/destroy/{token}', 'mobile_replies_destroy')->name('mobile.replies.destroy');
            });
        });
        // End Route replies

        // Start Route users 
        Route::prefix('users')->group(function () {
            Route::controller(UserController::class)->group(function () {
                Route::get('/show', 'mobile_users_show')->name('mobile.users.show');
                Route::get('/edit', 'mobile_users_edit')->name('mobile.users.edit');
                Route::put('/update', 'mobile_users_update')->name('mobile.users.update');
            });
        });
        // End Route users

        // Start route de demande de suppression de compte
        Route::prefix('account-deletion-request')->group(function () {
            Route::controller(AccountDeletionRequestController::class)->group(function () {
                // Route::get('/index', 'mobile_account_deletion_request_index')->name('mobile.account_deletion_request.index');
                Route::post('/store', 'mobile_account_deletion_request_store')->name('mobile.account_deletion_request.store');
                Route::post('/cancel', 'mobile_account_deletion_request_cancel')->name('mobile.account_deletion_request.cancel'); // Route pour annuler une demande de suppression de compte en cours
            });
        });

        // Start Route contacts 
        Route::prefix('contacts')->group(function () {
            Route::controller(ContactController::class)->group(function () {
                Route::get('/index', 'mobile_contacts_index')->name('mobile.contacts.index');
                Route::post('/store', 'mobile_contacts_store')->name('mobile.contacts.store');
            });
        });
        // End Route contacts

        // Start Route faqs 
        Route::prefix('faqs')->group(function () {
            Route::controller(FaqController::class)->group(function () {
                Route::get('/index', 'mobile_faqs_index')->name('mobile.faqs.index');
                Route::get('/show/{token}', 'mobile_faqs_show')->name('mobile.faqs.show');
            });
        });
        // End Route faqs

        // Start Route des packs 
        Route::prefix('packs')->group(function () {
            Route::controller(PackController::class)->group(function () {
                Route::get('/index', 'mobile_packs_index')->name('mobile.packs.index');
                Route::get('/show/{token}', 'mobile_packs_show')->name('mobile.packs.show');
                Route::get('/choice/{token}', 'mobile_packs_choice')->name('mobile.packs.choice');
                Route::get('/edit/{token}', 'mobile_packs_edit')->name('mobile.packs.edit');
                Route::put('/custom/{token}', 'mobile_packs_custom')->name('mobile.packs.custom');
                Route::get('/noEdit/{token}', 'mobile_packs_noEdit')->name('mobile.packs.noEdit');
            });
        });
        // End Route des packs

        // Start Route des products 
        Route::prefix('products')->group(function () {
            Route::controller(ProductController::class)->group(function () {
                Route::get('/show/{token}', 'mobile_products_show')->name('mobile.products.show');
            });
        });
        // End Route des products

        // Start Route des orders 
        Route::prefix('orders')->group(function () {
            Route::controller(OrderController::class)->group(function () {
                Route::get('/index', 'mobile_orders_index')->name('mobile.orders.index');
                Route::post('/store', 'mobile_orders_store')->name('mobile.orders.store');
                Route::get('/callback/{token}', 'mobile_orders_callback')->name('mobile.orders.callback');
            });
        });
        // End Route des orders

        // Start Route des checkout 
        Route::prefix('checkout')->group(function () {
            Route::controller(CheckoutController::class)->group(function () {
                Route::get('/index', 'mobile_checkout_index')->name('mobile.checkout.index');
            });
        });
        // End Route des checkout

        // Start Route des payments 
        Route::prefix('payments')->group(function () {
            Route::controller(PaymentController::class)->group(function () {
                Route::post('/store', 'mobile_payments_store')->name('mobile.payments.store');
                Route::post('/first/store', 'mobile_payments_first_store')->name('mobile.payments.first.store');
                Route::get('/confirm/index', 'mobile_payments_confirm_index')->name('mobile.payments.confirm.index');
                Route::post('/confirm/store', 'mobile_payments_confirm_store')->name('mobile.payments.confirm.store');

                // Route pour payer maintenant
                Route::get('/pay_now', 'mobile_payments_pay_now')->name('mobile.payments.pay_now');
                // Route pour traiter le paiement
                Route::post('/process', 'mobile_payments_process')->name('mobile.payments.process');

                Route::get('/orders/checkMtn/{token}', 'mobile_orders_checkMtn')->name('mobile.orders.checkMtn');
                Route::get('/orders/checkMtn/second/{token}', 'mobile_orders_checkMtn_second')->name('mobile.orders.checkMtn.second');

            });
        });
        // End Route des payments

        // Route api 
        Route::controller(ApiController::class)->group(function () {
            Route::post('payement', 'payement')->name('mobile.payement');
            Route::post('callback', 'callback')->name('mobile.callback');
            Route::post('checkMtn', 'checkMtn')->name('mobile.checkMtn');
        });

        // Route marchand
        Route::prefix('merchant')->group(function () {
            Route::controller(MerchantApplicationController::class)->group(function () {
                Route::get('/become-merchant/index', 'mobile_become_merchant_index')->name('mobile.become.merchant.index');
                Route::get('/become-merchant/create', 'mobile_become_merchant_create')->name('mobile.become.merchant.create');
                Route::post('/become-merchant/store', 'mobile_become_merchant_store')->name('mobile.become.merchant.store');
                Route::get('/become-merchant/show/{token}', 'mobile_become_merchant_show')->name('mobile.become.merchant.show');
                Route::delete('/become-merchant/destroy/{token}', 'mobile_become_merchant_destroy')->name('mobile.become.merchant.destroy');
            });
        });

        // Route ambassadeur
        Route::prefix('ambassador')->group(function () {
            Route::controller(AmbassadorController::class)->group(function () {
                Route::get('/index', 'mobile_ambassador_index')->name('mobile.ambassador.index');
            });
        });

        // Route devenir investisseur
        Route::prefix('become-financiers')->group(function () {
            Route::controller(BecomeFinancierController::class)->group(function () {
                Route::get('/index', 'mobile_become_financiers_index')->name('mobile.become.financiers.index');
                Route::get('/create', 'mobile_become_financiers_create')->name('mobile.become.financiers.create');
                Route::post('/store', 'mobile_become_financiers_store')->name('mobile.become.financiers.store');
                Route::get('/show/{token}', 'mobile_become_financiers_show')->name('mobile.become.financiers.show');
                Route::get('/edit/{token}', 'mobile_become_financiers_edit')->name('mobile.become.financiers.edit');
                Route::put('/update/{token}', 'mobile_become_financiers_update')->name('mobile.become.financiers.update');
                Route::delete('/destroy/{token}', 'mobile_become_financiers_destroy')->name('mobile.become.financiers.destroy');
            });
        });

        // Dashboard route group
        Route::prefix('dashboard')->group(function () {
            Route::controller(DashboardController::class)->group(function () {
                Route::get('/index', 'mobile_dashboard_index')->name('mobile.dashboard.index');
                // Orders
                Route::get('/orders/index', 'mobile_dashboard_orders_index')->name('mobile.dashboard.orders.index');
                Route::get('/orders/show/{token}', 'mobile_dashboard_orders_show')->name('mobile.dashboard.orders.show');
                // OrderDeliveries
                Route::get('/orderDeliveries/show/{token}', 'mobile_dashboard_orderDeliveries_show')->name('mobile.dashboard.orderDeliveries.show');
                Route::get('/orderDeliveries/edit/{token}', 'mobile_dashboard_orderDeliveries_edit')->name('mobile.dashboard.orderDeliveries.edit');
                Route::put('/orderDeliveries/update/{token}', 'mobile_dashboard_orderDeliveries_update')->name('mobile.dashboard.orderDeliveries.update');
                Route::get('/orderDeliveries/cancel/{token}', 'mobile_dashboard_orderDeliveries_cancel')->name('mobile.dashboard.orderDeliveries.cancel');
                Route::post('/orderDeliveries/cancel/store', 'mobile_dashboard_orderDeliveries_cancel_store')->name('mobile.dashboard.orderDeliveries.cancel.store');
                // Transactions
                Route::get('transactions/index/{token}', 'mobile_dashboard_transactions_index')->name('mobile.dashboard.transactions.index');
                Route::get('transactions/create/{token}', 'mobile_dashboard_transactions_create')->name('mobile.dashboard.transactions.create');
                Route::post('transactions/store/{token}', 'mobile_dashboard_transactions_store')->name('mobile.dashboard.transactions.store');
                Route::get('transactions/checkMtn/{uuid}', 'mobile_dashboard_transactions_checkMtn')->name('mobile.dashboard.transactions.checkMtn');
                // Affiliates route 
                Route::get('affiliates', 'mobile_dashboard_affiliates')->name('mobile.dashboard.affiliates');
                Route::get('affiliates/become-an', 'mobile_dashboard_affiliates_become')->name('mobile.dashboard.affiliates.become-an');
                Route::get('affiliates/index', 'mobile_dashboard_affiliates_index')->name('mobile.dashboard.affiliates.index');
                Route::get('affiliates/show/token', 'mobile_dashboard_affiliates_show')->name('mobile.dashboard.affiliates.show');
                // New route for benefits
                Route::get('affiliates/benefits', 'mobile_dashboard_affiliates_benefits')->name('mobile.dashboard.affiliates.benefits');
                Route::post('affiliates/use-income/{income:id}', 'mobile_dashboard_affiliates_use_income')->name('mobile.dashboard.affiliates.use-income');
                // Rewards Point
                Route::get('rewards/point', 'mobile_dashboard_rewards_point')->name('mobile.dashboard.rewards-point');
                Route::post('rewards/point/redeem', 'mobile_dashboard_rewards_point_redeem')->name('mobile.dashboard.rewards-point.redeem');
            });

            Route::controller(PayController::class)->group(function () {
                Route::get('/pay/navigation_bar', 'mobile_pay_navigation_bar')->name('mobile.pay.navigation_bar');
            });

            // Route de gestion du solde principale
            Route::controller(DepositController::class)->group(function () {
                Route::get('deposits/pay/index', 'mobile_deposits_pay_index')->name('mobile.deposits.pay.index');
                Route::get('deposits/pay/create', 'mobile_deposits_pay_create')->name('mobile.deposits.pay.create');
                Route::post('deposits/pay/store', 'mobile_deposits_pay_store')->name('mobile.deposits.pay.store');
                Route::get('deposits/pay/show/{token}', 'mobile_deposits_pay_show')->name('mobile.deposits.pay.show');
            });

            Route::controller(WithdrawalController::class)->group(function () {
                Route::get('withdrawals/pay/index', 'mobile_withdrawals_pay_index')->name('mobile.withdrawals.pay.index');
                Route::get('withdrawals/pay/create', 'mobile_withdrawals_pay_create')->name('mobile.withdrawals.pay.create');
                Route::post('withdrawals/pay/store', 'mobile_withdrawals_pay_store')->name('mobile.withdrawals.pay.store');
                Route::get('withdrawals/pay/show/{token}', 'mobile_withdrawals_pay_show')->name('mobile.withdrawals.pay.show');
            });
            // Route de gestion du solde principale

            Route::controller(GuaranteeController::class)->group(function () {
                Route::get('/guarantee/navigation_bar', 'mobile_guarantee_navigation_bar')->name('mobile.guarantee.navigation_bar');
            });

            // Route de gestion caution
            Route::controller(DepositController::class)->group(function () {
                Route::get('/deposits/guarantee/index', 'mobile_deposits_guarantee_index')->name('mobile.deposits.guarantee.index');
                Route::get('/deposits/guarantee/create', 'mobile_deposits_guarantee_create')->name('mobile.deposits.guarantee.create');
                Route::post('/deposits/guarantee/store', 'mobile_deposits_guarantee_store')->name('mobile.deposits.guarantee.store');
                Route::get('/deposits/guarantee/show/{token}', 'mobile_deposits_guarantee_show')->name('mobile.deposits.guarantee.show');
                Route::get('/deposits/guarantee/callback/{token}', 'mobile_deposits_guarantee_callback')->name('mobile.deposits.guarantee.callback');
                Route::get('/deposits/guarantee/checkMtn/{token}', 'mobile_deposits_checkMtn')->name('mobile.deposits.guarantee.checkMtn');
                Route::get('/deposits/guarantee/cancelMtn', 'mobile_cancel_deposit_mtn')->name('mobile.deposits.guarantee.cancelMtn');
            });

            Route::controller(WithdrawalController::class)->group(function () {
                Route::get('withdrawals/guarantee/index', 'mobile_withdrawals_guarantee_index')->name('mobile.withdrawals.guarantee.index');
                Route::get('withdrawals/guarantee/create', 'mobile_withdrawals_guarantee_create')->name('mobile.withdrawals.guarantee.create');
                Route::post('withdrawals/guarantee/store', 'mobile_withdrawals_guarantee_store')->name('mobile.withdrawals.guarantee.store');
                Route::get('withdrawals/guarantee/show/{token}', 'mobile_withdrawals_guarantee_show')->name('mobile.withdrawals.guarantee.show');
            });
            // Route de gestion caution
        });

    }); 

});