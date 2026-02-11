<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>@yield('title')</title>
        <link rel="icon" type="image/png" href="https://brooksidegroup.org/wp-content/uploads/2021/04/BGC-transparent.png">
        <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
        <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
        <link rel="stylesheet" href="{{ asset('assets/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css') }}">
        <style>
            body {
                background: linear-gradient(135deg, #0172CE 0%, #3E8CDE 100%);
                min-height: 100vh;
                padding: 20px 0;
            }
            .registration-card {
                background: rgba(255, 255, 255, 0.95);
                backdrop-filter: blur(10px);
                border-radius: 20px;
                box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
                border: 1px solid rgba(255, 255, 255, 0.2);
            }
            .form-control:focus {
                border-color: #667eea;
                box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
            }
            .btn-primary {
                background: linear-gradient(45deg, #0172CE, #3E8CDE);
                border: none;
                border-radius: 50px;
                padding: 12px 30px;
                font-weight: 600;
                transition: transform 0.3s ease;
            }
            .btn-primary:hover {
                transform: translateY(-2px);
                box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
            }
            .form-label {
                font-weight: 600;
                color: #333;
                margin-bottom: 8px;
            }
            .loading-spinner {
                display: none;
                width: 20px;
                height: 20px;
                border: 2px solid #f3f3f3;
                border-top: 2px solid #667eea;
                border-radius: 50%;
                animation: spin 1s linear infinite;
            }
            @keyframes spin {
                0% { transform: rotate(0deg); }
                100% { transform: rotate(360deg); }
            }
            .address-section {
                background: rgba(102, 126, 234, 0.05);
                border-radius: 15px;
                padding: 20px;
                margin: 20px 0;
            }
            .section-title {
                color: #0172CE;
                font-weight: 700;
                margin-bottom: 20px;
                display: flex;
                align-items: center;
                gap: 10px;
            }
        </style>
        @livewireStyles
    </head>
    <body>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-{{ Route::is('applicant.register') ? '12' : '6'}}">
                    <div class="registration-card p-5">
                        <div class="text-center mb-4">
                            <img src="https://brooksidegroup.org/wp-content/uploads/2021/04/BGC-transparent.png"
                                alt="Brookside Logo"
                                style="max-width: 100%; height: auto;
                                        width: {{ Route::is('applicant.register') ? '400px' : '300px' }};
                                        height: {{ Route::is('applicant.register') ? '200px' : '150px' }};"
                                class="pb-3">
                            <h2 class="fw-bold text-dark">
                                HR Portal - @yield('title') <br><br>
                                <span style="color: #0172CE;">
                                    <i class="fas fa-user-{{ Route::is('applicant.register') ? 'plus' : 'check' }} me-2"></i>
                                    {{ Route::is('applicant.register') ? 'Create Account' : 'Sign In' }}
                                </span>
                            </h2>
                        </div>

                        @yield('content')

                        <div class="text-center mt-4">
                            <p class="text-muted">
                                {{ Route::is('applicant.register') ? 'Already have an account?' : 'Don\'t have an account?' }}
                                <a href="{{ Route::is('applicant.register') ? route('applicant.signin') : route('applicant.register') }}" class="text-decoration-none fw-bold">
                                    {{ Route::is('applicant.register') ? 'Sign In' : 'Register' }}
                                </a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="termsModal" tabindex="-1" aria-labelledby="termsModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-scrollable modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="termsModalLabel">Terms and Conditions</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p>Welcome to the BROOKSIDE RECRUITMENT PORTAL. By accessing or using our site, you agree to the following terms:</p>
                        <ul>
                        <li>All content is for general information only and may change without notice.</li>
                        <li>We do not guarantee accuracy or completeness of information at all times.</li>
                        <li>You must not misuse this website or engage in harmful activities.</li>
                        <li>Your data may be used in accordance with our Privacy Policy.</li>
                        <li>Brookside Group is not liable for any damages arising from website use.</li>
                        </ul>
                        <p>By continuing to use our site, you accept these terms. If you disagree, please do not use the website.</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>

        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
        {{-- @yield('scriptss') --}}
        @yield('scriptss')
        @livewireScripts
        @stack('scripts')
        {{-- @stack('scriptsis')
        @stack('scripts_item_history')
        @stack('alert_scripts') --}}
    </body>
</html>
