<html lang="en">
@include('layouts.head')

<body>

    <!-- =============== START OF WRAPPER =============== -->
    <div class="wrapper">
        <main class="login-register-page"
            style="background-image: url({{ asset('images/branding/posters/movie-collection.webp') }})">
            <div class="container">

                <!-- =============== START OF LOGIN & REGISTER POPUP =============== -->
                <div class="small-dialog login-register">

                    <!-- ===== Start of Signin wrapper ===== -->
                    <div class="signin-wrapper">
                        <div class="small-dialog-headline">
                            <h4 class="text-center">Sign in</h4>
                        </div>

                        <div class="small-dialog-content">

                            <!-- Start of Login form -->
                            <form id="login_form" method="post" action="login">
                                @csrf

                                <div class="form-group">
                                    <label for="email">Email*</label>
                                    <input type="text" class="form-control" id="email" name="email"
                                        placeholder="Your Email *" value="{{ old('email') }}" required />
                                </div>

                                {{-- ===== Password field with Show/Hide toggle ===== --}}
                                <div class="form-group">
                                    <label for="password">Password*</label>
                                    <div class="password-wrapper" style="position: relative;">
                                        <input type="password" class="form-control" id="password" name="password"
                                            placeholder="Your Password *" required
                                            style="padding-right: 44px;" />
                                        <button type="button"
                                            class="toggle-password"
                                            data-target="password"
                                            title="Show/Hide Password"
                                            style="
                                                position: absolute;
                                                top: 50%;
                                                right: 10px;
                                                transform: translateY(-50%);
                                                background: none;
                                                border: none;
                                                cursor: pointer;
                                                padding: 0;
                                                color: #888;
                                                font-size: 16px;
                                                line-height: 1;
                                            ">
                                            <i class="fa fa-eye" id="password-eye"></i>
                                        </button>
                                    </div>
                                </div>
                                {{-- ===== End Password toggle ===== --}}

                                <div class="form-group">
                                    <div class="checkbox pad-bottom-10">
                                        <input id="remember-me" type="checkbox" name="remember-me" value="yes">
                                        <label for="remember-me">Keep me signed in</label>
                                    </div>
                                </div>

                                @include('components.error-message', ['field_name' => 'email'])

                                <div class="form-group">
                                    <input type="submit" value="Sign in" class="btn btn-main btn-effect nomargin" />
                                </div>
                            </form>
                            <!-- End of Login form -->

                            <div class="bottom-links">
                                <span>
                                    Not a member?
                                    <a href="{{ route('register') }}">Sign up</a>
                                </span>
                            </div>
                        </div>

                    </div>
                    <!-- ===== End of Signin wrapper ===== -->

                    <!-- ===== Start of Forget Password wrapper ===== -->
                    <div class="forgetpassword-wrapper">
                        <div class="small-dialog-headline">
                            <h4 class="text-center">Forgotten Password</h4>
                        </div>

                        <div class="small-dialog-content">

                            <form id="forget_pass_form" action="#" method="post">
                                <p class="status"></p>

                                <div class="form-group">
                                    <label for="email3">Email Address *</label>
                                    <input type="email" name="user_login" class="form-control" id="email3"
                                        placeholder="Email Address *" />
                                </div>

                                <div class="form-group">
                                    <input type="submit" name="submit" value="Get New Password"
                                        class="btn btn-main btn-effect nomargin" />
                                </div>
                            </form>

                            <div class="bottom-links">
                                <a class="cancelClick">Cancel</a>
                            </div>

                        </div>
                    </div>
                    <!-- ===== End of Forget Password wrapper ===== -->

                </div>
                <!-- =============== END OF LOGIN & REGISTER POPUP =============== -->

                <a href={{ route('home') }} class="text-white">Back to Home</a>
            </div>
        </main>
    </div>
    <!-- =============== END OF WRAPPER =============== -->

    @include('layouts.includes')

    {{-- ===== Show/Hide Password Script ===== --}}
    <script>
        document.querySelectorAll('.toggle-password').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var targetId = this.getAttribute('data-target');
                var input    = document.getElementById(targetId);
                var icon     = this.querySelector('i');

                if (input.type === 'password') {
                    input.type = 'text';
                    // When text is VISIBLE, show the OPEN eye
                    icon.classList.remove('fa-eye-slash');
                    icon.classList.add('fa-eye');
                    btn.title = 'Hide Password';
                } else {
                    input.type = 'password';
                    // When text is HIDDEN (dots), show the SLASHED eye
                    icon.classList.remove('fa-eye');
                    icon.classList.add('fa-eye-slash');
                    btn.title = 'Show Password';
                }
            });
        });
    </script>
    {{-- ===== End Script ===== --}}

</body>
</html>