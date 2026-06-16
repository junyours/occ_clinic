@extends('layouts.public')

@section('title', 'Login')

@section('content')
<div class="container-custom mx-auto px-4 py-8 md:py-12">
    <div class="max-w-6xl mx-auto animate-fade-in">
        <!-- Card -->
        <div class="bg-white rounded-2xl md:rounded-3xl shadow-xl overflow-hidden">
            <div class="grid grid-cols-1 lg:grid-cols-2 min-h-[600px]">
                <!-- Left Side - Logo and Brand Section -->
                <div class="bg-gradient-to-br from-blue-600 to-indigo-700 p-8 md:p-12 flex flex-col justify-center relative overflow-hidden">
                    <!-- Background Pattern -->
                    <div class="absolute inset-0 opacity-10">
                        <div class="absolute top-0 left-0 w-72 h-72 bg-white rounded-full -translate-x-1/2 -translate-y-1/2"></div>
                        <div class="absolute bottom-0 right-0 w-96 h-96 bg-white rounded-full translate-x-1/2 translate-y-1/2"></div>
                    </div>
                    
                    <!-- Logo and Text Content -->
                    <div class="relative z-10 text-center">
                        <div class="flex flex-col items-center">
                            <img src="{{ asset('images/occ-logo.png') }}" 
                                 alt="OCC Logo"
                                 class="h-32 w-32 md:h-48 md:w-48 object-contain logo-clickable mb-8"
                                 onclick="this.classList.add('logo-spin'); setTimeout(() => this.classList.remove('logo-spin'), 1000);">
                            <div class="text-white">
                                <h1 class="text-3xl md:text-4xl font-bold mb-3">Opol Community College</h1>
                                <p class="text-xl md:text-2xl text-blue-100 font-medium">Clinic Management System</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Side - Login Form -->
                <div class="p-6 md:p-8 lg:p-12 flex flex-col justify-center">
                    <div class="w-full max-w-md mx-auto">
                        <!-- Form Header -->
                        <div class="text-center mb-8">
                            <h2 class="text-2xl md:text-3xl font-bold text-gray-900">Welcome</h2>
                            <p class="text-gray-600 mt-2">Sign in to your account</p>
                        </div>

                        <form method="POST" action="{{ route('login') }}" class="space-y-5">
                            @csrf

                            <!-- Email Field -->
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                                    Email Address
                                </label>
                                <input type="email" 
                                       id="email" 
                                       name="email" 
                                       value="{{ old('email') }}" 
                                       required 
                                       autocomplete="email" 
                                       autofocus
                                       class="input-field w-full px-4 py-3 border border-gray-300 rounded-lg text-base @error('email') border-red-400 @enderror"
                                       placeholder="Enter your email">
                                @error('email')
                                    <p class="text-red-500 text-xs mt-2 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-1"></i>
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <!-- Password Field -->
                            <div>
                                <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                                    Password
                                </label>
                                <div class="relative">
                                    <input type="password" 
                                           id="password" 
                                           name="password" 
                                           required 
                                           autocomplete="current-password"
                                           class="input-field w-full px-4 py-3 pr-12 border border-gray-300 rounded-lg text-base @error('password') border-red-400 @enderror"
                                           placeholder="Enter your password">
                                    <button type="button" 
                                            class="btn-touch absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 hover:text-gray-700 p-2" 
                                            onclick="togglePassword()">
                                        <i class="fas fa-eye" id="password-icon"></i>
                                    </button>
                                </div>
                                @error('password')
                                    <p class="text-red-500 text-xs mt-2 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-1"></i>
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <!-- Remember Me & Forgot Password -->
                            <div class="flex items-center justify-between text-sm">
                                <label class="flex items-center">
                                    <input type="checkbox" 
                                           id="remember" 
                                           name="remember" 
                                           class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                    <span class="ml-2 text-gray-700">Remember me</span>
                                </label>
                                @if (Route::has('password.request'))
                                    <a href="{{ route('password.request') }}" 
                                       class="text-blue-600 hover:text-blue-700 font-medium">
                                        Forgot password?
                                    </a>
                                @endif
                            </div>

                            <!-- Submit Button -->
                            <button type="submit"
                                    class="btn-touch w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 md:py-3.5 rounded-lg transition flex items-center justify-center">
                                <span>Sign In</span>
                                <i class="fas fa-arrow-right ml-2"></i>
                            </button>

                            <!-- Register Link -->
                            <div class="text-center pt-4 border-t">
                                <p class="text-sm text-gray-600">
                                    Don't have an account?
                                    <a href="{{ route('register') }}" 
                                       class="text-blue-600 hover:text-blue-700 font-semibold">
                                        Create account
                                    </a>
                                </p>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Additional Info -->
        <div class="mt-6 text-center">
            <p class="text-xs text-gray-500">
                By signing in, you agree to our 
                <a href="#" class="text-blue-600 hover:underline">Terms of Service</a> and 
                <a href="#" class="text-blue-600 hover:underline">Privacy Policy</a>
            </p>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function togglePassword() {
        const passwordInput = document.getElementById('password');
        const passwordIcon = document.getElementById('password-icon');
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            passwordIcon.classList.remove('fa-eye');
            passwordIcon.classList.add('fa-eye-slash');
        } else {
            passwordInput.type = 'password';
            passwordIcon.classList.remove('fa-eye-slash');
            passwordIcon.classList.add('fa-eye');
        }
    }
</script>
@endpush