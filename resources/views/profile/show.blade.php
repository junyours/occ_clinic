@extends('layouts.app')

@section('title', 'My Profile')

@section('content')
<div class="max-w-7xl mx-auto px-3 sm:px-4 py-4 sm:py-8">
    <!-- Header -->
    <div class="mb-6 sm:mb-8">
        <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">Student Profile</h1>
        <p class="text-gray-500 text-sm sm:text-base mt-1 sm:mt-2">Manage your personal information and account settings</p>
    </div>

    <!-- Success/Error Messages -->
    @if(session('success'))
    <div class="mb-4 sm:mb-6 bg-green-50 border border-green-200 rounded-lg sm:rounded-xl p-3 sm:p-4 animate-fade-in">
        <div class="flex items-start gap-2 sm:gap-3">
            <div class="flex-shrink-0">
                <svg class="h-4 w-4 sm:h-5 sm:w-5 text-green-600" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
            </div>
            <div>
                <p class="font-medium text-green-900 text-sm sm:text-base">{{ session('success') }}</p>
            </div>
        </div>
    </div>
    @endif

    @if(session('error'))
    <div class="mb-4 sm:mb-6 bg-red-50 border border-red-200 rounded-lg sm:rounded-xl p-3 sm:p-4 animate-fade-in">
        <div class="flex items-start gap-2 sm:gap-3">
            <div class="flex-shrink-0">
                <svg class="h-4 w-4 sm:h-5 sm:w-5 text-red-600" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                </svg>
            </div>
            <div>
                <p class="font-medium text-red-900 text-sm sm:text-base">{{ session('error') }}</p>
            </div>
        </div>
    </div>
    @endif

    @if($errors->any())
    <div class="mb-4 sm:mb-6 bg-red-50 border border-red-200 rounded-lg sm:rounded-xl p-3 sm:p-4">
        <div class="flex items-start gap-2 sm:gap-3">
            <div class="flex-shrink-0">
                <svg class="h-4 w-4 sm:h-5 sm:w-5 text-red-600" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                </svg>
            </div>
            <div>
                <p class="font-medium text-red-900 text-sm sm:text-base">Please fix the following errors:</p>
                <ul class="mt-1 sm:mt-2 list-disc list-inside text-xs sm:text-sm text-red-700 space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
    @endif

    <!-- Edit Modal -->
    <div id="editModal" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
        <div class="flex items-center justify-center min-h-screen p-2 sm:p-4 text-center">
            <div class="fixed inset-0 transition-opacity" aria-hidden="true">
                <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
            </div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div class="inline-block align-bottom bg-white rounded-lg sm:rounded-2xl text-left overflow-hidden shadow-xl transform transition-all w-full max-w-lg mx-auto">
                <form id="editProfileForm" method="POST" action="{{ route('profile.update') }}" onsubmit="return validateForm()">
                    @csrf
                    @method('PUT')
                    <div class="bg-white p-4 sm:p-6">
                        <!-- Modal Header -->
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg sm:text-xl font-bold text-gray-900">Edit Profile</h3>
                            <button type="button" onclick="closeEditModal()" class="text-gray-400 hover:text-gray-500 p-1">
                                <svg class="h-5 w-5 sm:h-6 sm:w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>
                        
                        <!-- Form Fields -->
                        <div class="space-y-3 sm:space-y-4">
                            <!-- Student ID -->
                            <div>
                                <label for="student_id" class="block text-sm font-medium text-gray-700 mb-1">Student ID *</label>
                                <input type="text" id="student_id" name="student_id" 
                                       value="{{ old('student_id', $user->student_id) }}"
                                       required
                                       class="w-full px-3 py-2 text-sm sm:text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                                       placeholder="Enter your student ID">
                                <p id="student_id_error" class="text-red-500 text-xs mt-1 hidden">Student ID is required</p>
                            </div>
                            
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                                <div>
                                    <label for="first_name" class="block text-sm font-medium text-gray-700 mb-1">First Name *</label>
                                    <input type="text" id="first_name" name="first_name" value="{{ old('first_name', $user->first_name) }}"
                                           required
                                           class="w-full px-3 py-2 text-sm sm:text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                                    <p id="first_name_error" class="text-red-500 text-xs mt-1 hidden">First name is required</p>
                                </div>
                                <div>
                                    <label for="last_name" class="block text-sm font-medium text-gray-700 mb-1">Last Name *</label>
                                    <input type="text" id="last_name" name="last_name" value="{{ old('last_name', $user->last_name) }}"
                                           required
                                           class="w-full px-3 py-2 text-sm sm:text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                                    <p id="last_name_error" class="text-red-500 text-xs mt-1 hidden">Last name is required</p>
                                </div>
                            </div>
                            
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email Address *</label>
                                <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}"
                                       required
                                       class="w-full px-3 py-2 text-sm sm:text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                                <p id="email_error" class="text-red-500 text-xs mt-1 hidden">Valid email is required</p>
                            </div>
                            
                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                                <input type="tel" id="phone" name="phone" value="{{ old('phone', $user->phone) }}"
                                       placeholder="Optional"
                                       class="w-full px-3 py-2 text-sm sm:text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                            </div>
                            
                            <div>
                                <label for="date_of_birth" class="block text-sm font-medium text-gray-700 mb-1">Date of Birth *</label>
                                <input type="date" id="date_of_birth" name="date_of_birth" 
                                       value="{{ old('date_of_birth', $user->date_of_birth ? \Carbon\Carbon::parse($user->date_of_birth)->format('Y-m-d') : '') }}"
                                       required
                                       class="w-full px-3 py-2 text-sm sm:text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                                <p id="date_of_birth_error" class="text-red-500 text-xs mt-1 hidden">Date of birth is required</p>
                                @if($user->date_of_birth)
                                <p class="text-xs text-gray-500 mt-1">
                                    Current age: {{ \Carbon\Carbon::parse($user->date_of_birth)->age }} years old
                                </p>
                                @endif
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Gender *</label>
                                <p id="gender_error" class="text-red-500 text-xs mt-1 hidden">Please select a gender</p>
                                <div class="flex flex-wrap gap-3 sm:gap-4">
                                    <label class="inline-flex items-center">
                                        <input type="radio" name="gender" value="male" 
                                               {{ old('gender', $user->gender) == 'male' ? 'checked' : '' }}
                                               class="form-radio h-4 w-4 text-blue-600" required>
                                        <span class="ml-2 text-gray-700 text-sm sm:text-base">Male</span>
                                    </label>
                                    <label class="inline-flex items-center">
                                        <input type="radio" name="gender" value="female"
                                               {{ old('gender', $user->gender) == 'female' ? 'checked' : '' }}
                                               class="form-radio h-4 w-4 text-blue-600" required>
                                        <span class="ml-2 text-gray-700 text-sm sm:text-base">Female</span>
                                    </label>
                                </div>
                            </div>
                            
                            <div>
                                <label for="address" class="block text-sm font-medium text-gray-700 mb-1">Address *</label>
                                <textarea id="address" name="address" rows="2" required
                                          placeholder="Enter your complete address"
                                          class="w-full px-3 py-2 text-sm sm:text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">{{ old('address', $user->address) }}</textarea>
                                <p id="address_error" class="text-red-500 text-xs mt-1 hidden">Address is required</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Modal Footer -->
                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:py-4 sm:flex sm:flex-row-reverse">
                        <button type="submit" id="submitButton"
                                class="w-full sm:w-auto inline-flex justify-center rounded-lg border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-sm sm:text-base font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition sm:ml-3 disabled:opacity-50 disabled:cursor-not-allowed">
                            Save Changes
                        </button>
                        <button type="button" onclick="closeEditModal()"
                                class="mt-2 sm:mt-0 w-full sm:w-auto inline-flex justify-center rounded-lg border border-gray-300 shadow-sm px-4 py-2 bg-white text-sm sm:text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition sm:ml-3">
                            Cancel
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Profile Card -->
    <div class="bg-white rounded-lg sm:rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <!-- Profile Header -->
        <div class="bg-gradient-to-br from-blue-500 to-blue-600 h-32 sm:h-48 relative">
            <!-- Avatar/Initial -->
            <div class="absolute -bottom-8 sm:-bottom-16 left-4 sm:left-6">
                <div class="h-16 w-16 sm:h-32 sm:w-32 rounded-lg sm:rounded-2xl bg-white shadow-lg sm:shadow-xl flex items-center justify-center border-4 sm:border-8 border-white">
                    <span class="text-2xl sm:text-5xl font-bold text-blue-600">{{ strtoupper(substr($user->first_name, 0, 1)) }}</span>
                </div>
            </div>
            
            <!-- Edit Button -->
            <div class="absolute top-3 sm:top-6 right-3 sm:right-6">
                <button onclick="openEditModal()" 
                        class="inline-flex items-center gap-1 sm:gap-2 bg-white/10 hover:bg-white/20 text-white backdrop-blur-sm px-2 sm:px-4 py-1.5 sm:py-2 rounded-lg sm:rounded-xl font-medium sm:font-semibold text-sm sm:text-base transition-all duration-200 shadow hover:shadow-lg active:scale-95 touch-manipulation">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                    <span class="hidden xs:inline">Edit Profile</span>
                    <span class="xs:hidden">Edit</span>
                </button>
            </div>
        </div>

        <!-- Profile Content -->
        <div class="pt-12 sm:pt-20 px-3 sm:px-6 pb-4 sm:pb-8">
            <!-- Name and Student ID -->
            <div class="mb-4 sm:mb-8">
                <h2 class="text-xl sm:text-3xl font-bold text-gray-900">{{ $user->full_name }}</h2>
                <p class="text-gray-500 font-mono text-xs sm:text-sm mt-0.5">Student ID: {{ $user->student_id }}</p>
            </div>

            <!-- Personal Information Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-6">
                <!-- Student ID -->
                <div class="space-y-1 sm:space-y-2">
                    <label class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Student ID</label>
                    <div class="bg-gray-50 rounded-lg sm:rounded-xl px-3 py-2 sm:px-4 sm:py-3 border border-gray-100">
                        <p class="text-gray-900 font-medium font-mono text-sm sm:text-base">{{ $user->student_id }}</p>
                    </div>
                </div>

                <!-- First Name -->
                <div class="space-y-1 sm:space-y-2">
                    <label class="text-xs font-semibold text-gray-500 uppercase tracking-wide">First Name</label>
                    <div class="bg-gray-50 rounded-lg sm:rounded-xl px-3 py-2 sm:px-4 sm:py-3 border border-gray-100">
                        <p class="text-gray-900 font-medium text-sm sm:text-base">{{ $user->first_name }}</p>
                    </div>
                </div>

                <!-- Last Name -->
                <div class="space-y-1 sm:space-y-2">
                    <label class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Last Name</label>
                    <div class="bg-gray-50 rounded-lg sm:rounded-xl px-3 py-2 sm:px-4 sm:py-3 border border-gray-100">
                        <p class="text-gray-900 font-medium text-sm sm:text-base">{{ $user->last_name }}</p>
                    </div>
                </div>

                <!-- Email -->
                <div class="space-y-1 sm:space-y-2 sm:col-span-2 lg:col-span-1">
                    <label class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Email Address</label>
                    <div class="bg-gray-50 rounded-lg sm:rounded-xl px-3 py-2 sm:px-4 sm:py-3 border border-gray-100">
                        <p class="text-gray-900 font-medium text-sm sm:text-base break-all">{{ $user->email }}</p>
                    </div>
                </div>

                <!-- Phone -->
                <div class="space-y-1 sm:space-y-2">
                    <label class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Phone Number</label>
                    <div class="bg-gray-50 rounded-lg sm:rounded-xl px-3 py-2 sm:px-4 sm:py-3 border border-gray-100">
                        <p class="text-gray-900 font-medium text-sm sm:text-base">{{ $user->phone ?? 'Not provided' }}</p>
                    </div>
                </div>

                <!-- Date of Birth -->
                <div class="space-y-1 sm:space-y-2">
                    <label class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Date of Birth</label>
                    <div class="bg-gray-50 rounded-lg sm:rounded-xl px-3 py-2 sm:px-4 sm:py-3 border border-gray-100">
                        <p class="text-gray-900 font-medium text-sm sm:text-base">
                            @if($user->date_of_birth)
                                {{ \Carbon\Carbon::parse($user->date_of_birth)->format('F d, Y') }}
                            @else
                                Not provided
                            @endif
                        </p>
                    </div>
                </div>

                <!-- Age -->
                <div class="space-y-1 sm:space-y-2">
                    <label class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Age</label>
                    <div class="bg-gray-50 rounded-lg sm:rounded-xl px-3 py-2 sm:px-4 sm:py-3 border border-gray-100">
                        <p class="text-gray-900 font-medium text-sm sm:text-base">
                            @if($user->date_of_birth)
                                @php
                                    $age = \Carbon\Carbon::parse($user->date_of_birth)->age;
                                @endphp
                                {{ $age }} years old
                                <span class="text-xs text-gray-500 block mt-1">
                                    (Born in {{ \Carbon\Carbon::parse($user->date_of_birth)->format('Y') }})
                                </span>
                            @else
                                Not provided
                            @endif
                        </p>
                    </div>
                </div>

                <!-- Gender -->
                <div class="space-y-1 sm:space-y-2">
                    <label class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Gender</label>
                    <div class="bg-gray-50 rounded-lg sm:rounded-xl px-3 py-2 sm:px-4 sm:py-3 border border-gray-100">
                        <p class="text-gray-900 font-medium text-sm sm:text-base">{{ $user->gender ? ucfirst($user->gender) : 'Not specified' }}</p>
                    </div>
                </div>

                <!-- Address -->
                <div class="space-y-1 sm:space-y-2 sm:col-span-2 lg:col-span-3">
                    <label class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Address</label>
                    <div class="bg-gray-50 rounded-lg sm:rounded-xl px-3 py-2 sm:px-4 sm:py-3 border border-gray-100">
                        <p class="text-gray-900 font-medium text-sm sm:text-base">{{ $user->address ?? 'Not provided' }}</p>
                    </div>
                </div>
            </div>

            <!-- Academic Information Section -->
            <div class="mt-6 sm:mt-8 pt-4 sm:pt-8 border-t border-gray-200">
                <h3 class="text-lg sm:text-xl font-bold text-gray-900 mb-3 sm:mb-4">Academic Information</h3>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-6">
                    <!-- Course -->
                    <div class="space-y-1 sm:space-y-2">
                        <label class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Course</label>
                        <div class="bg-gray-50 rounded-lg sm:rounded-xl px-3 py-2 sm:px-4 sm:py-3 border border-gray-100">
                            <p class="text-gray-900 font-medium text-sm sm:text-base">
                                @if($user->course)
                                    @php
                                        $courseLabels = [
                                            'BSIT' => 'BS Information Technology',
                                            'BSBA-MM' => 'BS Business Admin - Marketing Management',
                                            'BSBA-FM' => 'BS Business Admin - Financial Management',
                                            'BSED' => 'BS Secondary Education',
                                            'BEED' => 'BS Elementary Education'
                                        ];
                                    @endphp
                                    {{ $courseLabels[$user->course] ?? $user->course }}
                                @else
                                    Not assigned
                                @endif
                            </p>
                        </div>
                    </div>

                    <!-- Year Level -->
                    <div class="space-y-1 sm:space-y-2">
                        <label class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Year Level</label>
                        <div class="bg-gray-50 rounded-lg sm:rounded-xl px-3 py-2 sm:px-4 sm:py-3 border border-gray-100">
                            @if($user->year_level)
                                <span class="inline-flex items-center px-2 py-0.5 sm:px-3 sm:py-1 rounded text-xs sm:text-sm font-semibold bg-indigo-100 text-indigo-700">
                                    {{ ucfirst($user->year_level) }}
                                </span>
                            @else
                                <p class="text-gray-900 font-medium text-sm sm:text-base">Not assigned</p>
                            @endif
                        </div>
                    </div>

                    <!-- Section -->
                    <div class="space-y-1 sm:space-y-2">
                        <label class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Section</label>
                        <div class="bg-gray-50 rounded-lg sm:rounded-xl px-3 py-2 sm:px-4 sm:py-3 border border-gray-100">
                            <p class="text-gray-900 font-medium text-sm sm:text-base">
                                {{ $user->section ? 'Section ' . $user->section : 'Not assigned' }}
                            </p>
                        </div>
                    </div>

                    <!-- Enrollment Status -->
                    <div class="space-y-1 sm:space-y-2 sm:col-span-3">
                        <label class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Enrollment Status</label>
                        <div class="bg-gray-50 rounded-lg sm:rounded-xl px-3 py-2 sm:px-4 sm:py-3 border border-gray-100">
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 sm:px-3 sm:py-1 rounded text-xs sm:text-sm font-semibold bg-green-100 text-green-700">
                                <svg class="w-3 h-3 sm:w-4 sm:h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                </svg>
                                Active
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Account Information Section -->
            <div class="mt-6 sm:mt-8 pt-4 sm:pt-8 border-t border-gray-200">
                <h3 class="text-lg sm:text-xl font-bold text-gray-900 mb-3 sm:mb-4">Account Information</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-6">
                    <div class="space-y-1 sm:space-y-2">
                        <label class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Account Created</label>
                        <div class="bg-blue-50 rounded-lg sm:rounded-xl px-3 py-2 sm:px-4 sm:py-3 border border-blue-100">
                            <p class="text-blue-900 font-medium text-sm sm:text-base">
                                {{ $user->created_at->format('F d, Y') }}
                            </p>
                            <p class="text-xs sm:text-sm text-blue-700 mt-0.5">
                                {{ $user->created_at->diffForHumans() }}
                            </p>
                        </div>
                    </div>

                    <div class="space-y-1 sm:space-y-2">
                        <label class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Last Updated</label>
                        <div class="bg-purple-50 rounded-lg sm:rounded-xl px-3 py-2 sm:px-4 sm:py-3 border border-purple-100">
                            <p class="text-purple-900 font-medium text-sm sm:text-base">
                                {{ $user->updated_at->format('F d, Y') }}
                            </p>
                            <p class="text-xs sm:text-sm text-purple-700 mt-0.5">
                                {{ $user->updated_at->diffForHumans() }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function openEditModal() {
    // Get the current date of birth from the user data
    const currentDateOfBirth = "{{ $user->date_of_birth ? \Carbon\Carbon::parse($user->date_of_birth)->format('Y-m-d') : '' }}";
    
    // Set the date of birth field value
    const dateOfBirthField = document.getElementById('date_of_birth');
    if (dateOfBirthField && currentDateOfBirth) {
        dateOfBirthField.value = currentDateOfBirth;
    }
    
    // Calculate max date (today)
    const today = new Date().toISOString().split('T')[0];
    if (dateOfBirthField) {
        dateOfBirthField.max = today;
    }
    
    // Show modal
    document.getElementById('editModal').style.display = 'block';
    document.body.style.overflow = 'hidden';
}

function closeEditModal() {
    document.getElementById('editModal').style.display = 'none';
    document.body.style.overflow = 'auto';
    clearErrors();
}

function validateForm() {
    let isValid = true;
    
    // Clear previous errors
    clearErrors();
    
    // Get form values
    const studentId = document.getElementById('student_id').value.trim();
    const firstName = document.getElementById('first_name').value.trim();
    const lastName = document.getElementById('last_name').value.trim();
    const email = document.getElementById('email').value.trim();
    const dateOfBirth = document.getElementById('date_of_birth').value;
    const gender = document.querySelector('input[name="gender"]:checked');
    const address = document.getElementById('address').value.trim();
    
    // Validate Student ID
    if (!studentId) {
        showError('student_id_error', 'Student ID is required');
        isValid = false;
    }
    
    // Validate First Name
    if (!firstName) {
        showError('first_name_error', 'First name is required');
        isValid = false;
    }
    
    // Validate Last Name
    if (!lastName) {
        showError('last_name_error', 'Last name is required');
        isValid = false;
    }
    
    // Validate Email
    if (!email) {
        showError('email_error', 'Email is required');
        isValid = false;
    } else if (!isValidEmail(email)) {
        showError('email_error', 'Please enter a valid email address');
        isValid = false;
    }
    
    // Validate Date of Birth
    if (!dateOfBirth) {
        showError('date_of_birth_error', 'Date of birth is required');
        isValid = false;
    } else {
        const selectedDate = new Date(dateOfBirth);
        const today = new Date();
        if (selectedDate >= today) {
            showError('date_of_birth_error', 'Date of birth must be in the past');
            isValid = false;
        }
    }
    
    // Validate Gender
    if (!gender) {
        showError('gender_error', 'Please select a gender');
        isValid = false;
    }
    
    // Validate Address
    if (!address) {
        showError('address_error', 'Address is required');
        isValid = false;
    }
    
    // Disable submit button if invalid
    const submitButton = document.getElementById('submitButton');
    submitButton.disabled = !isValid;
    
    if (!isValid) {
        // Scroll to first error
        const firstError = document.querySelector('.text-red-500:not(.hidden)');
        if (firstError) {
            firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    }
    
    return isValid;
}

function showError(elementId, message) {
    const errorElement = document.getElementById(elementId);
    if (errorElement) {
        errorElement.textContent = message;
        errorElement.classList.remove('hidden');
    }
}

function clearErrors() {
    const errorElements = document.querySelectorAll('.text-red-500');
    errorElements.forEach(element => {
        element.classList.add('hidden');
    });
    
    // Re-enable submit button
    document.getElementById('submitButton').disabled = false;
}

function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

// Real-time validation
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('editProfileForm');
    const inputs = form.querySelectorAll('input[required], textarea[required], select[required]');
    
    inputs.forEach(input => {
        input.addEventListener('blur', function() {
            validateField(this);
        });
        
        input.addEventListener('input', function() {
            // Clear error when user starts typing
            const errorId = this.id + '_error';
            const errorElement = document.getElementById(errorId);
            if (errorElement) {
                errorElement.classList.add('hidden');
            }
        });
    });
    
    // Real-time validation for radio buttons
    const genderRadios = document.querySelectorAll('input[name="gender"]');
    genderRadios.forEach(radio => {
        radio.addEventListener('change', function() {
            document.getElementById('gender_error').classList.add('hidden');
        });
    });
    
    // Real-time validation for date of birth
    const dateOfBirthField = document.getElementById('date_of_birth');
    if (dateOfBirthField) {
        dateOfBirthField.addEventListener('change', function() {
            validateDateOfBirth(this);
        });
    }
});

function validateField(field) {
    const value = field.value.trim();
    const errorId = field.id + '_error';
    const errorElement = document.getElementById(errorId);
    
    if (!errorElement) return;
    
    if (!value) {
        errorElement.textContent = field.name.replace('_', ' ') + ' is required';
        errorElement.classList.remove('hidden');
        return false;
    }
    
    // Field-specific validations
    if (field.id === 'email' && !isValidEmail(value)) {
        errorElement.textContent = 'Please enter a valid email address';
        errorElement.classList.remove('hidden');
        return false;
    }
    
    if (field.id === 'date_of_birth' && value) {
        return validateDateOfBirth(field);
    }
    
    errorElement.classList.add('hidden');
    return true;
}

function validateDateOfBirth(field) {
    const value = field.value;
    const errorId = field.id + '_error';
    const errorElement = document.getElementById(errorId);
    
    if (!errorElement) return true;
    
    if (!value) {
        errorElement.textContent = 'Date of birth is required';
        errorElement.classList.remove('hidden');
        return false;
    }
    
    const selectedDate = new Date(value);
    const today = new Date();
    
    if (selectedDate >= today) {
        errorElement.textContent = 'Date of birth must be in the past';
        errorElement.classList.remove('hidden');
        return false;
    }
    
    errorElement.classList.add('hidden');
    return true;
}

// Close modal when clicking outside
document.addEventListener('click', function(event) {
    const modal = document.getElementById('editModal');
    if (event.target === modal) {
        closeEditModal();
    }
});

// Close modal with Escape key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeEditModal();
    }
});

// Prevent body scroll when modal is open
const modal = document.getElementById('editModal');
modal.addEventListener('touchmove', function(e) {
    if (modal.style.display === 'block') {
        e.preventDefault();
    }
}, { passive: false });

// iOS Safari viewport height fix
function setViewportHeight() {
    let vh = window.innerHeight * 0.01;
    document.documentElement.style.setProperty('--vh', `${vh}px`);
}

window.addEventListener('resize', setViewportHeight);
window.addEventListener('orientationchange', setViewportHeight);
setViewportHeight();

// Initialize form validation
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('editProfileForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            if (!validateForm()) {
                e.preventDefault();
            }
        });
    }
});

// Prevent date of birth field from losing value on modal open
window.addEventListener('load', function() {
    const dateOfBirthField = document.getElementById('date_of_birth');
    if (dateOfBirthField) {
        // Store the initial value
        const initialValue = dateOfBirthField.value;
        
        // Restore value when modal opens
        document.querySelector('[onclick="openEditModal()"]').addEventListener('click', function() {
            if (initialValue) {
                dateOfBirthField.value = initialValue;
            }
        });
    }
});
</script>

<style>
/* Mobile-first responsive design */
@media (max-width: 640px) {
    .container {
        padding-left: 1rem;
        padding-right: 1rem;
    }
}

/* iOS Safari tap highlight fix */
button, 
a,
input,
label {
    -webkit-tap-highlight-color: transparent;
}

/* Smooth transitions */
* {
    transition: background-color 0.2s ease, border-color 0.2s ease, transform 0.2s ease;
}

/* Prevent text size adjustment on orientation change */
html {
    -webkit-text-size-adjust: 100%;
}

/* Improve scrolling on mobile */
.modal-content {
    -webkit-overflow-scrolling: touch;
}

/* Touch-friendly button feedback */
.touch-manipulation {
    touch-action: manipulation;
}

/* Fix for iOS form zoom */
@media screen and (-webkit-min-device-pixel-ratio: 0) {
    select,
    textarea,
    input {
        font-size: 16px !important;
    }
}

/* Modal animations */
#editModal {
    animation: modalFadeIn 0.3s ease-out;
}

@keyframes modalFadeIn {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Safe area insets for notched phones */
.safe-area-inset-bottom {
    padding-bottom: env(safe-area-inset-bottom);
}

.safe-area-inset-top {
    padding-top: env(safe-area-inset-top);
}

/* Responsive text */
@media (max-width: 380px) {
    .text-responsive {
        font-size: 0.875rem;
    }
}

/* Grid gap adjustments for very small screens */
@media (max-width: 360px) {
    .gap-responsive {
        gap: 0.5rem;
    }
}

/* Modal backdrop blur for iOS */
@supports (-webkit-backdrop-filter: none) or (backdrop-filter: none) {
    #editModal .bg-gray-500 {
        -webkit-backdrop-filter: blur(4px);
        backdrop-filter: blur(4px);
    }
}

/* Animation for success/error messages */
.animate-fade-in {
    animation: fadeIn 0.3s ease-out;
}

/* Error styling for invalid fields */
input:invalid:not(:focus):not(:placeholder-shown),
textarea:invalid:not(:focus):not(:placeholder-shown) {
    border-color: #f87171;
}

input:valid:not(:focus):not(:placeholder-shown),
textarea:valid:not(:focus):not(:placeholder-shown) {
    border-color: #10b981;
}

/* Button disabled state */
button:disabled {
    cursor: not-allowed;
    opacity: 0.6;
}

/* Required field indicator */
.required::after {
    content: ' *';
    color: #ef4444;
}

/* Scrollbar styling for modal */
#editModal .overflow-y-auto {
    scrollbar-width: thin;
    scrollbar-color: #d1d5db #f3f4f6;
}

#editModal .overflow-y-auto::-webkit-scrollbar {
    width: 8px;
}

#editModal .overflow-y-auto::-webkit-scrollbar-track {
    background: #f3f4f6;
    border-radius: 4px;
}

#editModal .overflow-y-auto::-webkit-scrollbar-thumb {
    background: #d1d5db;
    border-radius: 4px;
}

#editModal .overflow-y-auto::-webkit-scrollbar-thumb:hover {
    background: #9ca3af;
}

/* Date of birth field styling */
#date_of_birth {
    position: relative;
}

#date_of_birth::-webkit-calendar-picker-indicator {
    background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="%23374151" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>');
    cursor: pointer;
    padding: 4px;
    border-radius: 4px;
    transition: background-color 0.2s ease;
}

#date_of_birth::-webkit-calendar-picker-indicator:hover {
    background-color: #f3f4f6;
}

/* Age display styling */
.age-display {
    font-size: 0.875rem;
    color: #6b7280;
    margin-top: 0.25rem;
}

.age-display strong {
    color: #374151;
    font-weight: 600;
}
</style>
@endsection