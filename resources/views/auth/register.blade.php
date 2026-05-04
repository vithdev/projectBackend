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

                    <!-- ===== Start of Signup wrapper ===== -->
                    <div>
                        <div class="small-dialog-headline">
                            <h4 class="text-center">Sign Up</h4>
                        </div>

                        <div class="small-dialog-content">

                            <!-- Start of Registration form -->
                            <form id="registration_form" action="/register" method="POST">
                                @csrf

                                <p class="status"></p>

                                <div class="row">
                                    <div class="form-group col-6">
                                        <label for="first_name">First Name*</label>
                                        <input name="first_name" id="first_name" class="form-control" type="text"
                                            value="{{ old('first_name') }}" required />
                                        @include('components.error-message', ['field_name' => 'first_name'])
                                    </div>
                                    <div class="form-group col-6">
                                        <label for="last_name">Last Name</label>
                                        <input name="last_name" id="last_name" class="form-control" type="text"
                                            value="{{ old('last_name') }}" />
                                        @include('components.error-message', ['field_name' => 'last_name'])
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="username">Username*</label>
                                    <input name="username" id="username" class="form-control" type="text"
                                        value="{{ old('username') }}" required />
                                    @include('components.error-message', ['field_name' => 'username'])
                                </div>

                                <div class="form-group">
                                    <label for="email">Email*</label>
                                    <input name="email" id="email" class="form-control" type="email"
                                        value="{{ old('email') }}" required />
                                    @include('components.error-message', ['field_name' => 'email'])
                                </div>

                                {{-- ===== Password with Show/Hide + Strength ===== --}}
                                <div class="form-group">
                                    <label for="password">Password*</label>
                                    <div class="password-wrapper" style="position: relative;">
                                        <input name="password" id="password" class="form-control" type="password"
                                            placeholder="Create a password" required
                                            style="padding-right: 44px;" />
                                        <button type="button"
                                            class="toggle-password"
                                            data-target="password"
                                            title="Show Password"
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

                                    {{-- Password Strength Bar --}}
                                    <div id="strength-bar-wrap" style="margin-top: 6px; display: none;">
                                        <div style="
                                            height: 5px;
                                            border-radius: 4px;
                                            background: #e0e0e0;
                                            overflow: hidden;
                                        ">
                                            <div id="strength-bar" style="
                                                height: 100%;
                                                width: 0%;
                                                border-radius: 4px;
                                                transition: width 0.3s ease, background 0.3s ease;
                                            "></div>
                                        </div>
                                        <small id="strength-text" style="font-size: 11px; margin-top: 3px; display: block;"></small>
                                    </div>
                                    {{-- End Strength Bar --}}

                                    @include('components.error-message', ['field_name' => 'password'])
                                </div>

                                {{-- ===== Confirm Password with Show/Hide ===== --}}
                                <div class="form-group">
                                    <label for="password_confirmation">Re-Enter Password*</label>
                                    <div class="password-wrapper" style="position: relative;">
                                        <input name="password_confirmation" id="password_confirmation"
                                            class="form-control" type="password"
                                            placeholder="Confirm your password" required
                                            style="padding-right: 44px;" />
                                        <button type="button"
                                            class="toggle-password"
                                            data-target="password_confirmation"
                                            title="Show Password"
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
                                            <i class="fa fa-eye"></i>
                                        </button>
                                    </div>
                                    {{-- Match indicator --}}
                                    <small id="match-msg" style="font-size: 11px; margin-top: 3px; display: none;"></small>
                                </div>
                                {{-- ===== End Confirm Password ===== --}}

                                <div class="form-group">
                                    <label for="role_id">Role*</label>
                                    <select name="role_id" id="role_id" required>
                                        @foreach ($roles as $role)
                                            <option value="{{ $role->id }}"
                                                {{ old('role_id') == $role->id ? 'selected' : '' }}>
                                                {{ $role->title }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @include('components.error-message', ['field_name' => 'role_id'])
                                </div>

                                <div class="form-group">
                                    <input type="submit" id="submit-btn" class="btn btn-main btn-effect nomargin" value="Register" />
                                </div>
                            </form>
                            <!-- End of Registration form -->

                            <div class="bottom-links">
                                <span>
                                    Already have an account?
                                    <a href="{{ route('login') }}">Sign in</a>
                                </span>
                            </div>

                        </div>
                    </div>
                    <!-- ===== End of Signup wrapper ===== -->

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

    {{-- ===== Show/Hide Password + Strength + Match Script ===== --}}
    <script>
        // ── Show / Hide Password ──────────────────────────────
        // ── Show / Hide Password ──────────────────────────────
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

        // ── Password Strength Checker ─────────────────────────
        var passwordInput  = document.getElementById('password');
        var strengthBar    = document.getElementById('strength-bar');
        var strengthText   = document.getElementById('strength-text');
        var strengthWrap   = document.getElementById('strength-bar-wrap');

        if (passwordInput) {
            passwordInput.addEventListener('input', function () {
                var val = this.value;

                if (val.length === 0) {
                    strengthWrap.style.display = 'none';
                    return;
                }

                strengthWrap.style.display = 'block';

                var score = 0;
                if (val.length >= 8)              score++;
                if (/[A-Z]/.test(val))            score++;
                if (/[0-9]/.test(val))            score++;
                if (/[^A-Za-z0-9]/.test(val))     score++;

                var levels = [
                    { label: 'Very Weak', color: '#e74c3c', width: '20%' },
                    { label: 'Weak',      color: '#e67e22', width: '40%' },
                    { label: 'Fair',      color: '#f1c40f', width: '60%' },
                    { label: 'Strong',    color: '#2ecc71', width: '80%' },
                    { label: 'Very Strong', color: '#27ae60', width: '100%' },
                ];

                var level = levels[score] || levels[0];
                strengthBar.style.width      = level.width;
                strengthBar.style.background = level.color;
                strengthText.style.color     = level.color;
                strengthText.textContent     = level.label;
            });
        }

        // ── Password Match Checker ────────────────────────────
        var confirmInput = document.getElementById('password_confirmation');
        var matchMsg     = document.getElementById('match-msg');
        var submitBtn    = document.getElementById('submit-btn');

        function checkMatch() {
            if (!confirmInput.value) {
                matchMsg.style.display = 'none';
                return;
            }
            matchMsg.style.display = 'block';
            if (passwordInput.value === confirmInput.value) {
                matchMsg.textContent  = '✓ Passwords match';
                matchMsg.style.color  = '#2ecc71';
                submitBtn.disabled    = false;
            } else {
                matchMsg.textContent  = '✗ Passwords do not match';
                matchMsg.style.color  = '#e74c3c';
                submitBtn.disabled    = true;
            }
        }

        if (confirmInput) {
            confirmInput.addEventListener('input', checkMatch);
            passwordInput.addEventListener('input', function () {
                if (confirmInput.value) checkMatch();
            });
        }
    </script>
    {{-- ===== End Script ===== --}}

</body>
</html>