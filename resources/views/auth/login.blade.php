@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-center align-items-center" style="min-height: 80vh; padding: 2rem;">
  <div class="card border" style="width: 100%; max-width: 400px; border-radius: 16px; padding: 2.5rem 2rem;">

    <div class="text-center mb-4">
      <h5 class="fw-medium mb-1">Bienvenido</h5>
      <p class="text-muted small mb-0">Ingresa tus credenciales para continuar</p>
    </div>

    <form method="POST" action="{{ route('login') }}">
      @csrf

      <div class="mb-3">
        <label for="email" class="form-label small fw-medium text-secondary">{{ __('Email Address') }}</label>
        <input id="email" type="email"
          class="form-control form-control-sm @error('email') is-invalid @enderror"
          name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
        @error('email')
          <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
        @enderror
      </div>

      <div class="mb-3">
        <label for="password" class="form-label small fw-medium text-secondary">{{ __('Password') }}</label>
        <input id="password" type="password"
          class="form-control form-control-sm @error('password') is-invalid @enderror"
          name="password" required autocomplete="current-password">
        @error('password')
          <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
        @enderror
      </div>

      <div class="d-flex align-items-center justify-content-between mb-4">
        <div class="form-check mb-0">
          <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
          <label class="form-check-label small" for="remember">{{ __('Remember Me') }}</label>
        </div>
        @if (Route::has('password.request'))
          <a class="small text-decoration-none" href="{{ route('password.request') }}">{{ __('Forgot Your Password?') }}</a>
        @endif
      </div>

      <div class="d-flex flex-column gap-2">
        <button type="submit" class="btn btn-dark w-100">{{ __('Login') }}</button>
        <a href="/login/google" class="btn btn-outline-secondary w-100 d-flex align-items-center justify-content-center gap-2">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
            <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
            <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l3.66-2.84z" fill="#FBBC05"/>
            <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
          </svg>
          Iniciar sesión con Google
        </a>

        <a href="/login/facebook" class="btn btn-primary w-100 d-flex align-items-center justify-content-center gap-2">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
            <path d="M24 12.073C24 5.405 18.627 0 12 0S0 5.405 0 12.073c0 6.019 4.388 11.009 10.125 11.927v-8.437H7.078v-3.49h3.047V9.413c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953h-1.514c-1.491 0-1.956.926-1.956 1.874v2.267h3.328l-.532 3.49h-2.796V24C19.612 23.082 24 18.092 24 12.073z"/>
          </svg>
          Iniciar sesión con Facebook
        </a>

        <a href="/login/github" class="btn btn-dark w-100 d-flex align-items-center justify-content-center gap-2">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
            <path d="M12 .5C5.73.5.75 5.6.75 11.97c0 5.11 3.29 9.44 7.86 10.97.58.11.79-.26.79-.58v-2.02c-3.2.71-3.88-1.57-3.88-1.57-.53-1.38-1.3-1.75-1.3-1.75-1.06-.74.08-.73.08-.73 1.17.08 1.78 1.24 1.78 1.24 1.04 1.82 2.73 1.29 3.4.99.11-.78.41-1.29.74-1.59-2.56-.3-5.25-1.31-5.25-5.82 0-1.29.45-2.35 1.19-3.18-.12-.3-.52-1.5.11-3.13 0 0 .98-.32 3.2 1.22a10.7 10.7 0 0 1 2.92-.4c.99 0 1.98.13 2.92.4 2.22-1.54 3.2-1.22 3.2-1.22.63 1.63.23 2.83.11 3.13.74.83 1.19 1.89 1.19 3.18 0 4.52-2.7 5.51-5.27 5.81.42.37.79 1.1.79 2.22v3.29c0 .32.21.7.8.58 4.57-1.53 7.86-5.86 7.86-10.97C23.25 5.6 18.27.5 12 .5z"/>
          </svg>
          Iniciar sesión con GitHub
        </a>
        
      </div>

    </form>
  </div>
</div>
@endsection