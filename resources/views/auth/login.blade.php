<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Sign In — Student Analytics LMS</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy:       #0B1F3A;
            --navy-light: #122848;
            --gold:       #C9922A;
            --gold-light: #E8B048;
            --gold-pale:  #FDF3E3;
            --white:      #FFFFFF;
            --grey-100:   #F5F6F8;
            --grey-300:   #D1D5DB;
            --grey-500:   #6B7280;
            --grey-700:   #374151;
            --danger:     #DC2626;
            --success:    #16A34A;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--grey-100);
            min-height: 100vh;
            display: flex;
            align-items: stretch;
        }

        .login-wrapper {
            display: flex;
            width: 100%;
            min-height: 100vh;
        }

        /* ─── Left Panel ─────────────────────────────────────────────────── */
        .brand-panel {
            flex: 0 0 45%;
            background: var(--navy);
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 3rem;
            overflow: hidden;
        }

        .brand-panel::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image:
                repeating-linear-gradient(45deg, transparent, transparent 20px, rgba(201,146,42,0.06) 20px, rgba(201,146,42,0.06) 21px),
                repeating-linear-gradient(-45deg, transparent, transparent 20px, rgba(201,146,42,0.06) 20px, rgba(201,146,42,0.06) 21px);
            pointer-events: none;
        }

        .brand-panel::after {
            content: '';
            position: absolute;
            top: 0; left: 0;
            width: 5px; height: 100%;
            background: linear-gradient(to bottom, var(--gold), var(--gold-light), var(--gold));
        }

        .brand-circle {
            position: absolute;
            bottom: -80px; right: -80px;
            width: 320px; height: 320px;
            border-radius: 50%;
            border: 40px solid rgba(201,146,42,0.08);
            pointer-events: none;
        }

        .brand-circle-inner {
            position: absolute;
            bottom: 20px; right: 20px;
            width: 200px; height: 200px;
            border-radius: 50%;
            border: 25px solid rgba(201,146,42,0.05);
            pointer-events: none;
        }

        .brand-logo {
            position: relative; z-index: 1;
            animation: fadeSlideDown 0.7s ease both;
        }

        .brand-crest {
            width: 64px; height: 64px;
            background: linear-gradient(135deg, var(--gold), var(--gold-light));
            border-radius: 16px;
            display: flex; align-items: center; justify-content: center;
            margin-bottom: 1.25rem;
            box-shadow: 0 8px 24px rgba(201,146,42,0.3);
        }

        .brand-crest svg { width: 36px; height: 36px; fill: var(--navy); }

        .brand-university {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem; font-weight: 700;
            color: var(--white);
            line-height: 1.3; letter-spacing: -0.02em;
        }

        .brand-subtitle {
            font-size: 0.8rem; font-weight: 400;
            color: var(--gold-light);
            letter-spacing: 0.12em; text-transform: uppercase;
            margin-top: 0.4rem;
        }

        .brand-message {
            position: relative; z-index: 1;
            animation: fadeSlideUp 0.7s ease 0.2s both;
        }

        .brand-tagline {
            font-family: 'Playfair Display', serif;
            font-size: 2.4rem; font-weight: 700;
            color: var(--white);
            line-height: 1.25; letter-spacing: -0.02em;
            margin-bottom: 1.25rem;
        }

        .brand-tagline span { color: var(--gold-light); }

        .brand-description {
            font-size: 0.9rem; font-weight: 300;
            color: rgba(255,255,255,0.6);
            line-height: 1.7; max-width: 340px;
        }

        .brand-roles {
            position: relative; z-index: 1;
            display: flex; gap: 0.6rem; flex-wrap: wrap;
            animation: fadeSlideUp 0.7s ease 0.35s both;
        }

        .role-badge {
            display: inline-flex; align-items: center; gap: 0.4rem;
            padding: 0.4rem 0.85rem;
            border-radius: 999px;
            border: 1px solid rgba(201,146,42,0.3);
            font-size: 0.75rem; font-weight: 500;
            color: rgba(255,255,255,0.7); letter-spacing: 0.04em;
        }

        .role-badge-dot {
            width: 6px; height: 6px;
            border-radius: 50%;
            background: var(--gold);
        }

        /* ─── Right Panel ────────────────────────────────────────────────── */
        .form-panel {
            flex: 1;
            display: flex; align-items: center; justify-content: center;
            padding: 2.5rem;
            background: var(--white);
            animation: fadeIn 0.5s ease both;
        }

        .form-container { width: 100%; max-width: 420px; }

        .form-header { margin-bottom: 2.25rem; }

        .form-greeting {
            font-size: 0.8rem; font-weight: 500;
            color: var(--gold);
            letter-spacing: 0.1em; text-transform: uppercase;
            margin-bottom: 0.5rem;
        }

        .form-title {
            font-family: 'Playfair Display', serif;
            font-size: 2rem; font-weight: 700;
            color: var(--navy);
            letter-spacing: -0.02em; line-height: 1.2;
        }

        .form-subtitle {
            font-size: 0.875rem; color: var(--grey-500);
            margin-top: 0.5rem; font-weight: 400;
        }

        .alert {
            padding: 0.875rem 1rem;
            border-radius: 10px;
            font-size: 0.85rem; font-weight: 500;
            margin-bottom: 1.5rem;
            display: flex; align-items: flex-start; gap: 0.6rem;
            animation: fadeIn 0.3s ease both;
        }

        .alert-error  { background: #FEF2F2; color: var(--danger);  border: 1px solid #FECACA; }
        .alert-success{ background: #F0FDF4; color: var(--success); border: 1px solid #BBF7D0; }
        .alert svg    { flex-shrink: 0; margin-top: 1px; }

        .form-group { margin-bottom: 1.25rem; }

        .form-label {
            display: block;
            font-size: 0.8rem; font-weight: 600;
            color: var(--grey-700);
            margin-bottom: 0.5rem; letter-spacing: 0.02em;
        }

        .form-input-wrapper { position: relative; }

        .form-input-icon {
            position: absolute;
            left: 1rem; top: 50%; transform: translateY(-50%);
            color: var(--grey-300);
            pointer-events: none; transition: color 0.2s;
        }

        .form-input {
            width: 100%;
            padding: 0.875rem 1rem 0.875rem 2.85rem;
            border: 1.5px solid var(--grey-300);
            border-radius: 10px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.9rem; color: var(--navy);
            background: var(--grey-100);
            transition: all 0.2s ease; outline: none;
        }

        .form-input::placeholder { color: var(--grey-300); }

        .form-input:focus {
            border-color: var(--gold);
            background: var(--white);
            box-shadow: 0 0 0 4px rgba(201,146,42,0.1);
        }

        .form-input-wrapper:focus-within .form-input-icon { color: var(--gold); }

        .form-input.is-invalid { border-color: var(--danger); background: #FEF2F2; }
        .form-input.is-invalid:focus { box-shadow: 0 0 0 4px rgba(220,38,38,0.1); }

        .field-error {
            font-size: 0.78rem; color: var(--danger);
            margin-top: 0.4rem; font-weight: 500;
        }

        .password-toggle {
            position: absolute; right: 1rem; top: 50%; transform: translateY(-50%);
            background: none; border: none; cursor: pointer;
            color: var(--grey-300); padding: 0;
            transition: color 0.2s;
            display: flex; align-items: center;
        }

        .password-toggle:hover { color: var(--gold); }

        .form-row {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 1.75rem;
        }

        .remember-label {
            display: flex; align-items: center; gap: 0.5rem;
            cursor: pointer; font-size: 0.85rem;
            color: var(--grey-500); font-weight: 400;
        }

        .remember-checkbox { width: 16px; height: 16px; accent-color: var(--gold); cursor: pointer; }

        .btn-login {
            width: 100%; padding: 0.95rem;
            background: linear-gradient(135deg, var(--navy), var(--navy-light));
            color: var(--white); border: none; border-radius: 10px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.925rem; font-weight: 600; letter-spacing: 0.03em;
            cursor: pointer; position: relative; overflow: hidden;
            transition: all 0.25s ease;
            display: flex; align-items: center; justify-content: center; gap: 0.5rem;
        }

        .btn-login::before {
            content: ''; position: absolute; inset: 0;
            background: linear-gradient(135deg, var(--gold), var(--gold-light));
            opacity: 0; transition: opacity 0.25s ease;
        }

        .btn-login:hover::before { opacity: 1; }
        .btn-login:hover { box-shadow: 0 8px 24px rgba(201,146,42,0.35); transform: translateY(-1px); }
        .btn-login:active { transform: translateY(0); }
        .btn-login span, .btn-login svg { position: relative; z-index: 1; }
        .btn-login.loading { pointer-events: none; opacity: 0.8; }

        .spinner {
            width: 18px; height: 18px;
            border: 2px solid rgba(255,255,255,0.3);
            border-top-color: white; border-radius: 50%;
            animation: spin 0.7s linear infinite; display: none;
        }

        .btn-login.loading .spinner   { display: block; }
        .btn-login.loading .btn-text  { display: none; }
        .btn-login.loading .btn-arrow { display: none; }

        .form-footer {
            margin-top: 2rem; padding-top: 1.5rem;
            border-top: 1px solid var(--grey-100);
            text-align: center;
        }

        .form-footer p { font-size: 0.8rem; color: var(--grey-500); line-height: 1.6; }
        .form-footer a { color: var(--gold); font-weight: 600; text-decoration: none; }
        .form-footer a:hover { text-decoration: underline; }

        @keyframes fadeIn       { from { opacity: 0; }                      to { opacity: 1; } }
        @keyframes fadeSlideDown{ from { opacity: 0; transform: translateY(-16px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes fadeSlideUp  { from { opacity: 0; transform: translateY(16px);  } to { opacity: 1; transform: translateY(0); } }
        @keyframes spin         { to { transform: rotate(360deg); } }

        @media (max-width: 768px) {
            .brand-panel { display: none; }
            .form-panel  { padding: 1.75rem; background: var(--grey-100); }
            .form-container {
                background: var(--white); border-radius: 20px;
                padding: 2rem; box-shadow: 0 4px 32px rgba(0,0,0,0.08);
            }
        }
    </style>
</head>
<body>

<div class="login-wrapper">

    {{-- ─── Left Panel ──────────────────────────────────────────────────── --}}
    <div class="brand-panel">
        <div class="brand-circle"></div>
        <div class="brand-circle-inner"></div>

        <div class="brand-logo">
            <div class="brand-crest">
                <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zM5 13.18v4L12 21l7-3.82v-4L12 17l-7-3.82z"/>
                </svg>
            </div>
            <div class="brand-university">Student Analytics<br>LMS</div>
            <div class="brand-subtitle">Ghanaian Higher Education</div>
        </div>

        <div class="brand-message">
            <h1 class="brand-tagline">
                Empowering<br>
                <span>Academic</span><br>
                Excellence
            </h1>
            <p class="brand-description">
                A predictive analytics platform designed for Ghanaian universities —
                tracking student performance, identifying at-risk learners,
                and enabling timely intervention.
            </p>
        </div>

        <div class="brand-roles">
            <div class="role-badge"><span class="role-badge-dot"></span> Students</div>
            <div class="role-badge"><span class="role-badge-dot"></span> Lecturers</div>
            <div class="role-badge"><span class="role-badge-dot"></span> Registry</div>
        </div>
    </div>

    {{-- ─── Right Panel ─────────────────────────────────────────────────── --}}
    <div class="form-panel">
        <div class="form-container">

            <div class="form-header">
                <p class="form-greeting">Welcome back</p>
                <h2 class="form-title">Sign in to your<br>account</h2>
                <p class="form-subtitle">Enter your university email and password to continue.</p>
            </div>

            @if (session('success'))
                <div class="alert alert-success">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41L9 16.17z"/>
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-error">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/>
                    </svg>
                    {{ session('error') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" id="loginForm" novalidate>
                @csrf

                {{-- Email --}}
                <div class="form-group">
                    <label class="form-label" for="email">University Email Address</label>
                    <div class="form-input-wrapper">
                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="form-input @error('email') is-invalid @enderror"
                            value="{{ old('email') }}"
                            placeholder="you@university.edu.gh"
                            autocomplete="email"
                            autofocus
                            required
                        >
                        <div class="form-input-icon">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                                <polyline points="22,6 12,13 2,6"/>
                            </svg>
                        </div>
                    </div>
                    @error('email')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Password --}}
                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <div class="form-input-wrapper">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-input @error('password') is-invalid @enderror"
                            placeholder="Enter your password"
                            autocomplete="current-password"
                            required
                        >
                        <div class="form-input-icon">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                            </svg>
                        </div>
                        <button type="button" class="password-toggle" id="passwordToggle" aria-label="Toggle password visibility">
                            <svg id="eyeIcon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>
                    @error('password')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Remember me --}}
                <div class="form-row">
                    <label class="remember-label">
                        <input type="checkbox" name="remember" class="remember-checkbox" {{ old('remember') ? 'checked' : '' }}>
                        Remember me
                    </label>
                </div>

                {{-- Submit --}}
                <button type="submit" class="btn-login" id="loginBtn">
                    <div class="spinner"></div>
                    <span class="btn-text">Sign In</span>
                    <svg class="btn-arrow" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <line x1="5" y1="12" x2="19" y2="12"/>
                        <polyline points="12 5 19 12 12 19"/>
                    </svg>
                </button>
            </form>

            <div class="form-footer">
                <p>
                    Having trouble signing in?<br>
                    Contact the <a href="mailto:registry@university.edu.gh">Registry Office</a>
                    or your system administrator.
                </p>
            </div>

        </div>
    </div>

</div>

<script>
    const passwordInput  = document.getElementById('password');
    const passwordToggle = document.getElementById('passwordToggle');
    const eyeIcon        = document.getElementById('eyeIcon');

    const eyeOpen  = `<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>`;
    const eyeSlash = `<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/>`;

    passwordToggle.addEventListener('click', () => {
        const isPassword   = passwordInput.type === 'password';
        passwordInput.type = isPassword ? 'text' : 'password';
        eyeIcon.innerHTML  = isPassword ? eyeSlash : eyeOpen;
    });

    document.getElementById('loginForm').addEventListener('submit', function () {
        document.getElementById('loginBtn').classList.add('loading');
    });
</script>

</body>
</html>
