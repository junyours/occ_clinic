@extends('layouts.public')

@section('title', 'Student Registration')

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

                <!-- Right Side - Registration Form -->
                <div class="p-6 md:p-8 lg:p-12 flex flex-col justify-center">
                    <div class="w-full max-w-md mx-auto">
                        <!-- Form Header -->
                        <div class="text-center mb-8">
                            <h2 class="text-2xl md:text-3xl font-bold text-gray-900">Create Account</h2>
                            <p class="text-gray-600 mt-2">Join OCC Health Management System</p>
                        </div>

                        <form method="POST" action="{{ route('register') }}" class="space-y-5">
                            @csrf

                            <!-- Step Indicator (Mobile) -->
                            <div class="flex items-center justify-center gap-2 mb-6 lg:hidden">
                                <div class="h-2 w-12 bg-blue-600 rounded-full"></div>
                                <div class="h-2 w-12 bg-gray-300 rounded-full"></div>
                                <div class="h-2 w-12 bg-gray-300 rounded-full"></div>
                            </div>

                            <!-- Personal Information -->
                            <div class="space-y-4">
                                <h3 class="text-lg font-semibold text-gray-900 pb-2 border-b">Personal Information</h3>
                                
                                <!-- Name Fields -->
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label for="first_name" class="block text-sm font-medium text-gray-700 mb-2">
                                            First Name <span class="text-red-500">*</span>
                                        </label>
                                        <input type="text" 
                                               id="first_name" 
                                               name="first_name" 
                                               value="{{ old('first_name') }}" 
                                               required
                                               class="input-field w-full px-4 py-3 border border-gray-300 rounded-lg @error('first_name') border-red-400 @enderror"
                                               placeholder="Juan">
                                        @error('first_name')
                                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    
                                    <div>
                                        <label for="last_name" class="block text-sm font-medium text-gray-700 mb-2">
                                            Last Name <span class="text-red-500">*</span>
                                        </label>
                                        <input type="text" 
                                               id="last_name" 
                                               name="last_name" 
                                               value="{{ old('last_name') }}" 
                                               required
                                               class="input-field w-full px-4 py-3 border border-gray-300 rounded-lg @error('last_name') border-red-400 @enderror"
                                               placeholder="Dela Cruz">
                                        @error('last_name')
                                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Email -->
                                <div>
                                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                                        Email Address <span class="text-red-500">*</span>
                                    </label>
                                    <input type="email" 
                                           id="email" 
                                           name="email" 
                                           value="{{ old('email') }}" 
                                           required
                                           class="input-field w-full px-4 py-3 border border-gray-300 rounded-lg @error('email') border-red-400 @enderror"
                                           placeholder="occ.juan.delacruz@gmail.com">
                                    @error('email')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                                <!-- Password Fields -->
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                                            Password <span class="text-red-500">*</span>
                                        </label>
                                        <div class="relative">
                                            <input type="password" 
                                                   id="password" 
                                                   name="password" 
                                                   required
                                                   class="input-field w-full px-4 py-3 pr-12 border border-gray-300 rounded-lg @error('password') border-red-400 @enderror"
                                                   placeholder="••••••••"
                                                   oninput="checkPasswordStrength()">
                                            <button type="button" 
                                                    class="btn-touch absolute right-3 top-1/2 -translate-y-1/2 p-2" 
                                                    onclick="togglePasswordField('password', 'password-icon-1')">
                                                <i class="fas fa-eye text-gray-500" id="password-icon-1"></i>
                                            </button>
                                        </div>
                                        <div id="password-strength" class="text-xs mt-1"></div>
                                        @error('password')
                                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    
                                    <div>
                                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">
                                            Confirm Password <span class="text-red-500">*</span>
                                        </label>
                                        <div class="relative">
                                            <input type="password" 
                                                   id="password_confirmation" 
                                                   name="password_confirmation" 
                                                   required
                                                   class="input-field w-full px-4 py-3 pr-12 border border-gray-300 rounded-lg"
                                                   placeholder="••••••••">
                                            <button type="button" 
                                                    class="btn-touch absolute right-3 top-1/2 -translate-y-1/2 p-2" 
                                                    onclick="togglePasswordField('password_confirmation', 'password-icon-2')">
                                                <i class="fas fa-eye text-gray-500" id="password-icon-2"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Student ID -->
                                <div>
                                    <label for="student_id" class="block text-sm font-medium text-gray-700 mb-2">
                                        Student ID <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" 
                                           id="student_id" 
                                           name="student_id" 
                                           value="{{ old('student_id') }}" 
                                           required
                                           class="input-field w-full px-4 py-3 border border-gray-300 rounded-lg @error('student_id') border-red-400 @enderror"
                                           placeholder="2024-12345">
                                    @error('student_id')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Phone & DOB -->
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">
                                            Phone Number
                                        </label>
                                        <input type="tel" 
                                               id="phone" 
                                               name="phone" 
                                               value="{{ old('phone') }}"
                                               class="input-field w-full px-4 py-3 border border-gray-300 rounded-lg @error('phone') border-red-400 @enderror"
                                               placeholder="+639123456789">
                                        @error('phone')
                                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    
                                    <div>
                                        <label for="date_of_birth" class="block text-sm font-medium text-gray-700 mb-2">
                                            Date of Birth
                                        </label>
                                        <input type="date" 
                                               id="date_of_birth" 
                                               name="date_of_birth" 
                                               value="{{ old('date_of_birth') }}"
                                               class="input-field w-full px-4 py-3 border border-gray-300 rounded-lg @error('date_of_birth') border-red-400 @enderror">
                                        @error('date_of_birth')
                                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Gender -->
                                <div>
                                    <label for="gender" class="block text-sm font-medium text-gray-700 mb-2">
                                        Gender
                                    </label>
                                    <select id="gender" 
                                            name="gender"
                                            class="input-field w-full px-4 py-3 border border-gray-300 rounded-lg @error('gender') border-red-400 @enderror">
                                        <option value="">Select Gender</option>
                                        <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Male</option>
                                        <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Female</option>
                                        <option value="other" {{ old('gender') == 'other' ? 'selected' : '' }}>Other</option>
                                    </select>
                                    @error('gender')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <!-- Academic Information -->
                            <div class="space-y-4 pt-4">
                                <h3 class="text-lg font-semibold text-gray-900 pb-2 border-b">Academic Information</h3>
                                
                                <!-- Course -->
                                <div>
                                    <label for="course" class="block text-sm font-medium text-gray-700 mb-2">
                                        Course <span class="text-red-500">*</span>
                                    </label>
                                    <select id="course" 
                                            name="course" 
                                            required
                                            class="input-field w-full px-4 py-3 border border-gray-300 rounded-lg @error('course') border-red-400 @enderror">
                                        <option value="">Select Course</option>
                                        <option value="BSIT" {{ old('course') == 'BSIT' ? 'selected' : '' }}>BSIT – Information Technology</option>
                                        <option value="BSBA-MM" {{ old('course') == 'BSBA-MM' ? 'selected' : '' }}>BSBA (MM) – Marketing Management</option>
                                        <option value="BSBA-FM" {{ old('course') == 'BSBA-FM' ? 'selected' : '' }}>BSBA (FM) – Finance Management</option>
                                        <option value="BSED" {{ old('course') == 'BSED' ? 'selected' : '' }}>BSED – Secondary Education</option>
                                        <option value="BEED" {{ old('course') == 'BEED' ? 'selected' : '' }}>BEED – Elementary Education</option>
                                    </select>
                                    @error('course')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Year Level & Section -->
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label for="year_level" class="block text-sm font-medium text-gray-700 mb-2">
                                            Year Level <span class="text-red-500">*</span>
                                        </label>
                                        <select id="year_level" 
                                                name="year_level" 
                                                required
                                                class="input-field w-full px-4 py-3 border border-gray-300 rounded-lg @error('year_level') border-red-400 @enderror">
                                            <option value="">Select Year</option>
                                            <option value="1st year" {{ old('year_level') == '1st year' ? 'selected' : '' }}>1st Year</option>
                                            <option value="2nd year" {{ old('year_level') == '2nd year' ? 'selected' : '' }}>2nd Year</option>
                                            <option value="3rd year" {{ old('year_level') == '3rd year' ? 'selected' : '' }}>3rd Year</option>
                                            <option value="4th year" {{ old('year_level') == '4th year' ? 'selected' : '' }}>4th Year</option>
                                        </select>
                                        @error('year_level')
                                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    
                                    <div>
                                        <label for="section" class="block text-sm font-medium text-gray-700 mb-2">
                                            Section
                                        </label>
                                        <input type="text" 
                                               id="section" 
                                               name="section" 
                                               value="{{ old('section') }}"
                                               class="input-field w-full px-4 py-3 border border-gray-300 rounded-lg @error('section') border-red-400 @enderror"
                                               placeholder="A, B, C, etc.">
                                        @error('section')
                                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Address -->
                                <div>
                                    <label for="address" class="block text-sm font-medium text-gray-700 mb-2">
                                        Address
                                    </label>
                                    <textarea id="address" 
                                              name="address" 
                                              rows="3"
                                              class="input-field w-full px-4 py-3 border border-gray-300 rounded-lg @error('address') border-red-400 @enderror"
                                              placeholder="Enter your complete address">{{ old('address') }}</textarea>
                                    @error('address')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <div class="pt-6">
                                <button type="submit"
                                        class="btn-touch w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 md:py-3.5 rounded-lg transition flex items-center justify-center">
                                    <span>Create Account</span>
                                    <i class="fas fa-arrow-right ml-2"></i>
                                </button>
                            </div>

                            <!-- Login Link -->
                            <div class="text-center pt-4 border-t">
                                <p class="text-sm text-gray-600">
                                    Already have an account?
                                    <a href="{{ route('login') }}" 
                                       class="text-blue-600 hover:text-blue-700 font-semibold">
                                        Sign in here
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
                By creating an account, you agree to our 
                <a href="#" class="text-blue-600 hover:underline">Terms of Service</a> and 
                <a href="#" class="text-blue-600 hover:underline">Privacy Policy</a>
            </p>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function togglePasswordField(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);
        
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }

    function checkPasswordStrength() {
        const password = document.getElementById('password').value;
        const strengthDiv = document.getElementById('password-strength');
        
        if (!password) {
            strengthDiv.innerHTML = '';
            return;
        }
        
        let strength = 'Weak';
        let color = 'text-red-500';
        
        if (password.length >= 8 && /[A-Z]/.test(password) && /[0-9]/.test(password) && /[^A-Za-z0-9]/.test(password)) {
            strength = 'Strong';
            color = 'text-green-500';
        } else if (password.length >= 6 && (/[A-Z]/.test(password) || /[0-9]/.test(password))) {
            strength = 'Moderate';
            color = 'text-yellow-500';
        }
        
        strengthDiv.innerHTML = `<span class="${color}">● Password strength: ${strength}</span>`;
    }
</script>
@endpush