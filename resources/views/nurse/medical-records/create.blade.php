{{-- resources/views/nurse/medical-records/create.blade.php --}}
@extends('layouts.nurse-app')

@section('title', 'Create Medical Record - Nurse Portal')

@section('content')
<div class="container mx-auto px-4 py-6">
    <!-- Header Section -->
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-800 flex items-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 mr-3 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
            </svg>
            Create Medical Record
        </h1>
        <p class="text-gray-600">Create a comprehensive medical record for a student</p>
    </div>

    <!-- Empty State Message -->
    @if($users->isEmpty())
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-6 text-center">
        <div class="flex flex-col items-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-blue-400 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <h3 class="text-lg font-medium text-blue-800 mb-2">All Students Have Medical Records</h3>
            <p class="text-blue-600 mb-4">Great news! All students in the system already have medical records created.</p>
            <div class="flex gap-3 flex-wrap justify-center">
                <a href="{{ route('nurse.medical-records.index') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                    View All Records
                </a>
                <a href="{{ route('nurse.students.search') }}" class="inline-flex items-center px-4 py-2 border border-blue-600 text-blue-600 rounded-lg hover:bg-blue-50 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    Search Students
                </a>
            </div>
        </div>
    </div>
    @endif

    <!-- Form Container -->
    <form action="{{ route('nurse.medical-records.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6" id="medical-form">
        @csrf
        
        <!-- Patient Selection Section -->
        <div class="bg-white rounded-lg border border-gray-200">
            <div class="bg-blue-600 px-6 py-4 rounded-t-lg">
                <h3 class="text-lg font-medium text-white flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    Select Patient
                </h3>
            </div>
            <div class="p-6">
                <div class="mb-4 student-search-container">
                    <label for="student_search" class="block text-sm font-medium text-gray-700 mb-2">
                        Search Student <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <input 
                            type="text" 
                            id="student_search" 
                            class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                            placeholder="Type student name or ID to search..."
                            autocomplete="off"
                            aria-describedby="search-hint"
                            @if($users->isEmpty()) disabled @endif
                        >
                        <div class="absolute inset-y-0 right-0 flex items-center pr-3">
                            <button type="button" id="clear-search" class="text-gray-400 hover:text-gray-600 hidden" title="Clear search" aria-label="Clear search">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                    </div>
                    <p id="search-hint" class="mt-1 text-sm text-gray-600">
                        @if($users->isEmpty())
                            No students available for medical record creation
                        @else
                            Start typing to search for students by name or student ID
                        @endif
                    </p>

                    <!-- Search Results Dropdown -->
                    <div id="search-results" class="hidden mt-2 border border-gray-300 rounded-lg bg-white shadow-lg max-h-60 overflow-y-auto z-50">
                        <!-- Results will be populated here by JavaScript -->
                    </div>
                </div>

                <!-- Selected Student Display -->
                <div id="selected-student" class="hidden mt-4 p-4 bg-green-50 border border-green-200 rounded-lg">
                    <div class="flex justify-between items-center">
                        <div>
                            <h4 class="font-medium text-green-800" id="selected-student-name"></h4>
                            <p class="text-sm text-green-600" id="selected-student-details"></p>
                        </div>
                        <button type="button" id="clear-selection" class="text-green-600 hover:text-green-800 transition-colors" aria-label="Clear selection">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Hidden input for form submission -->
                <input type="hidden" name="user_id" id="user_id" value="{{ old('user_id', $selectedUserId ?? '') }}" required>
                
                @error('user_id')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        @if(!$users->isEmpty())
        <!-- Basic Medical Information Section -->
        <div class="bg-white rounded-lg border border-gray-200">
            <div class="bg-green-600 px-6 py-4 rounded-t-lg">
                <h3 class="text-lg font-medium text-white flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                    </svg>
                    Basic Medical Information
                </h3>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                    <div>
                        <label for="blood_type" class="block text-sm font-medium text-gray-700 mb-2">Blood Type</label>
                        <select name="blood_type" id="blood_type" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('blood_type') border-red-500 @enderror">
                            <option value="">Select blood type...</option>
                            @foreach(['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'] as $type)
                                <option value="{{ $type }}" {{ old('blood_type') == $type ? 'selected' : '' }}>{{ $type }}</option>
                            @endforeach
                        </select>
                        @error('blood_type')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="height" class="block text-sm font-medium text-gray-700 mb-2">Height (cm)</label>
                        <input type="number" name="height" id="height" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('height') border-red-500 @enderror" 
                               value="{{ old('height') }}" min="50" max="300" step="0.1" placeholder="e.g., 165.5">
                        @error('height')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="weight" class="block text-sm font-medium text-gray-700 mb-2">Weight (kg)</label>
                        <input type="number" name="weight" id="weight" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('weight') border-red-500 @enderror" 
                               value="{{ old('weight') }}" min="20" max="500" step="0.1" placeholder="e.g., 65.5">
                        @error('weight')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                <div>
                    <label for="allergies" class="block text-sm font-medium text-gray-700 mb-2">Allergies</label>
                    <textarea name="allergies" id="allergies" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('allergies') border-red-500 @enderror" 
                              rows="3" placeholder="List any known allergies...">{{ old('allergies') }}</textarea>
                    @error('allergies')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Medical History Section -->
        <div class="bg-white rounded-lg border border-gray-200">
            <div class="bg-purple-600 px-6 py-4 rounded-t-lg">
                <h3 class="text-lg font-medium text-white flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Medical History
                </h3>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Left Column -->
                    <div class="space-y-4">
                        <!-- Pregnancy -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <div class="flex items-center">
                                <input type="hidden" name="has_been_pregnant" value="0">
                                <input type="checkbox" name="has_been_pregnant" id="has_been_pregnant" 
                                       class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded" value="1" {{ old('has_been_pregnant') ? 'checked' : '' }}>
                                <label class="ml-3 text-sm font-medium text-gray-700" for="has_been_pregnant">
                                    Has been pregnant
                                </label>
                            </div>
                        </div>

                        <!-- Surgery -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <div class="flex items-center mb-3">
                                <input type="hidden" name="has_undergone_surgery" value="0">
                                <input type="checkbox" name="has_undergone_surgery" id="has_undergone_surgery" 
                                       class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded toggle-trigger" 
                                       value="1" {{ old('has_undergone_surgery') ? 'checked' : '' }} data-target="surgery-details">
                                <label class="ml-3 text-sm font-medium text-gray-700" for="has_undergone_surgery">
                                    Has undergone surgery
                                </label>
                            </div>
                            <div class="surgery-details {{ old('has_undergone_surgery') ? '' : 'hidden' }}">
                                <label for="surgery_details" class="block text-sm font-medium text-gray-700 mb-2">Surgery Details</label>
                                <textarea name="surgery_details" id="surgery_details" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('surgery_details') border-red-500 @enderror" 
                                          rows="3" placeholder="Describe the surgery...">{{ old('surgery_details') }}</textarea>
                                @error('surgery_details')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Maintenance Drugs -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <div class="flex items-center mb-3">
                                <input type="hidden" name="is_taking_maintenance_drugs" value="0">
                                <input type="checkbox" name="is_taking_maintenance_drugs" id="is_taking_maintenance_drugs" 
                                       class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded toggle-trigger" 
                                       value="1" {{ old('is_taking_maintenance_drugs') ? 'checked' : '' }} data-target="maintenance-drugs">
                                <label class="ml-3 text-sm font-medium text-gray-700" for="is_taking_maintenance_drugs">
                                    Taking maintenance drugs
                                </label>
                            </div>
                            <div class="maintenance-drugs {{ old('is_taking_maintenance_drugs') ? '' : 'hidden' }}">
                                <label for="maintenance_drugs_specify" class="block text-sm font-medium text-gray-700 mb-2">Specify Maintenance Drugs</label>
                                <textarea name="maintenance_drugs_specify" id="maintenance_drugs_specify" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('maintenance_drugs_specify') border-red-500 @enderror" 
                                          rows="3" placeholder="List maintenance drugs...">{{ old('maintenance_drugs_specify') }}</textarea>
                                @error('maintenance_drugs_specify')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Right Column -->
                    <div class="space-y-4">
                        <!-- Hospitalization -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <div class="flex items-center mb-3">
                                <input type="hidden" name="has_been_hospitalized_6_months" value="0">
                                <input type="checkbox" name="has_been_hospitalized_6_months" id="has_been_hospitalized_6_months" 
                                       class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded toggle-trigger" 
                                       value="1" {{ old('has_been_hospitalized_6_months') ? 'checked' : '' }} data-target="hospitalization-details">
                                <label class="ml-3 text-sm font-medium text-gray-700" for="has_been_hospitalized_6_months">
                                    Hospitalized in last 6 months
                                </label>
                            </div>
                            <div class="hospitalization-details {{ old('has_been_hospitalized_6_months') ? '' : 'hidden' }}">
                                <label for="hospitalization_details_6_months" class="block text-sm font-medium text-gray-700 mb-2">Hospitalization Details</label>
                                <textarea name="hospitalization_details_6_months" id="hospitalization_details_6_months" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('hospitalization_details_6_months') border-red-500 @enderror" 
                                          rows="3" placeholder="Describe hospitalization...">{{ old('hospitalization_details_6_months') }}</textarea>
                                @error('hospitalization_details_6_months')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- PWD -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <div class="flex items-center mb-3">
                                <input type="hidden" name="is_pwd" value="0">
                                <input type="checkbox" name="is_pwd" id="is_pwd" 
                                       class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded toggle-trigger" 
                                       value="1" {{ old('is_pwd') ? 'checked' : '' }} data-target="pwd-details">
                                <label class="ml-3 text-sm font-medium text-gray-700" for="is_pwd">
                                    Person with Disability (PWD)
                                </label>
                            </div>
                            <div class="pwd-details {{ old('is_pwd') ? '' : 'hidden' }}">
                                <label for="pwd_disability_details" class="block text-sm font-medium text-gray-700 mb-2">Disability Details</label>
                                <textarea name="pwd_disability_details" id="pwd_disability_details" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('pwd_disability_details') border-red-500 @enderror" 
                                          rows="3" placeholder="Describe disability...">{{ old('pwd_disability_details') }}</textarea>
                                @error('pwd_disability_details')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Past Illnesses -->
                <div class="mt-6 pt-6 border-t border-gray-200">
                    <label for="past_illnesses" class="block text-sm font-medium text-gray-700 mb-2">Past Illnesses</label>
                    <textarea name="past_illnesses" id="past_illnesses" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('past_illnesses') border-red-500 @enderror" 
                              rows="3" placeholder="List any past illnesses...">{{ old('past_illnesses') }}</textarea>
                    @error('past_illnesses')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Health Problems Notes -->
                <div class="mt-6">
                    <label for="notes_health_problems" class="block text-sm font-medium text-gray-700 mb-2">Health Problems Notes</label>
                    <textarea name="notes_health_problems" id="notes_health_problems" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('notes_health_problems') border-red-500 @enderror" 
                              rows="3" placeholder="Any additional health problems or notes...">{{ old('notes_health_problems') }}</textarea>
                    @error('notes_health_problems')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Medical Certificates Section -->
        <div class="bg-white rounded-lg border border-gray-200">
            <div class="bg-teal-600 px-6 py-4 rounded-t-lg">
                <h3 class="text-lg font-medium text-white flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Medical Certificates & Documents
                </h3>
            </div>
            <div class="p-6">
                <div class="space-y-6">
                    <!-- Medical Certificate Upload -->
                    <div class="bg-green-50 p-4 rounded-lg border border-green-200">
                        <h4 class="text-md font-semibold text-green-800 mb-3 flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                            </svg>
                            Upload Medical Certificate
                        </h4>
                        <p class="text-sm text-gray-600 mb-4">Upload any relevant medical certificates (e.g., fitness to study, medical clearance, vaccination certificates, etc.)</p>
                        
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                            <div>
                                <label for="medical_certificate" class="block text-sm font-medium text-gray-700 mb-2">Medical Certificate File</label>
                                <input type="file" name="medical_certificate" id="medical_certificate" 
                                       accept=".pdf,.jpg,.jpeg,.png,.doc,.docx"
                                       onchange="previewFile(this, 'certificate_preview')"
                                       class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                                <div class="text-xs text-gray-500 mt-2">
                                    Allowed formats: PDF, JPG, JPEG, PNG, DOC, DOCX (Max size: 5MB)
                                </div>
                                @error('medical_certificate')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                                
                                <div id="certificate_preview" class="mt-3 hidden">
                                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg border border-gray-200">
                                        <div class="flex items-center space-x-3">
                                            <svg class="h-5 w-5 text-gray-500" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" />
                                            </svg>
                                            <span id="certificate_preview_filename" class="text-sm text-gray-700"></span>
                                        </div>
                                        <button type="button" onclick="removeFile('medical_certificate', 'certificate_preview')" 
                                                class="text-red-500 hover:text-red-700">
                                            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <label for="medical_certificate_type" class="block text-sm font-medium text-gray-700 mb-2">Certificate Type</label>
                                <select name="medical_certificate_type" id="medical_certificate_type"
                                        class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    <option value="">Select Certificate Type</option>
                                    <option value="fitness_to_study" {{ old('medical_certificate_type') == 'fitness_to_study' ? 'selected' : '' }}>Fitness to Study</option>
                                    <option value="medical_clearance" {{ old('medical_certificate_type') == 'medical_clearance' ? 'selected' : '' }}>Medical Clearance</option>
                                    <option value="vaccination_certificate" {{ old('medical_certificate_type') == 'vaccination_certificate' ? 'selected' : '' }}>Vaccination Certificate</option>
                                    <option value="laboratory_results" {{ old('medical_certificate_type') == 'laboratory_results' ? 'selected' : '' }}>Laboratory Results</option>
                                    <option value="medical_history" {{ old('medical_certificate_type') == 'medical_history' ? 'selected' : '' }}>Medical History Document</option>
                                    <option value="other" {{ old('medical_certificate_type') == 'other' ? 'selected' : '' }}>Other Medical Document</option>
                                </select>
                                @error('medical_certificate_type')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-4">
                            <div>
                                <label for="certificate_issue_date" class="block text-sm font-medium text-gray-700 mb-2">Issue Date</label>
                                <input type="date" name="certificate_issue_date" id="certificate_issue_date"
                                       value="{{ old('certificate_issue_date') }}"
                                       class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                @error('certificate_issue_date')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="certificate_expiry_date" class="block text-sm font-medium text-gray-700 mb-2">Expiry Date (if applicable)</label>
                                <input type="date" name="certificate_expiry_date" id="certificate_expiry_date"
                                       value="{{ old('certificate_expiry_date') }}"
                                       class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                @error('certificate_expiry_date')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="mt-4">
                            <label for="certificate_description" class="block text-sm font-medium text-gray-700 mb-2">Description / Notes</label>
                            <textarea name="certificate_description" id="certificate_description" rows="2"
                                      class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                      placeholder="Additional information about this medical certificate...">{{ old('certificate_description') }}</textarea>
                            @error('certificate_description')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Additional Documents Section -->
                    <div class="bg-purple-50 p-4 rounded-lg border border-purple-200">
                        <h4 class="text-md font-semibold text-purple-800 mb-3 flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-2.586-2.586a1 1 0 00-.707-.293H6a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V9.414a1 1 0 00-.293-.707L15.172 7z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 13h4M10 17h4M8 9h8" />
                            </svg>
                            Additional Medical Documents
                            <span class="text-sm font-normal ml-2 text-purple-600">(Optional)</span>
                        </h4>
                        <p class="text-sm text-gray-600 mb-4">Upload any additional medical documents (e.g., laboratory results, prescriptions, medical reports, drug test results, X-ray results, urinalysis, blood test results, physical examination)</p>
                        
                        <div id="additional_documents_container">
                            <!-- Document 1 -->
                            <div class="additional-doc-item mb-4 p-4 bg-white rounded-lg border border-gray-200">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Document File</label>
                                        <input type="file" name="additional_documents[]" 
                                               accept=".pdf,.jpg,.jpeg,.png,.doc,.docx"
                                               onchange="previewAdditionalDoc(this, 0)"
                                               class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Document Type</label>
                                        <select name="additional_document_types[]"
                                                class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                            <option value="">Select Document Type</option>
                                            <option value="laboratory">Laboratory Results</option>
                                            <option value="drug_test">Drug Test Result</option>
                                            <option value="prescription">Prescription</option>
                                            <option value="medical_report">Medical Report</option>
                                            <option value="referral">Referral Letter</option>
                                            <option value="xray">X-Ray Result</option>
                                            <option value="urinalysis">Urinalysis</option>
                                            <option value="blood_test">Blood Test Result</option>
                                            <option value="physical_exam">Physical Examination</option>
                                            <option value="other_doc">Other Document</option>
                                        </select>
                                    </div>
                                </div>
                                <div id="additional_doc_preview_0" class="hidden mt-3">
                                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg border border-gray-200">
                                        <div class="flex items-center space-x-3">
                                            <svg class="h-5 w-5 text-gray-500" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" />
                                            </svg>
                                            <span id="additional_doc_filename_0" class="text-sm text-gray-700"></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <button type="button" onclick="addAdditionalDocument()" 
                                class="mt-2 inline-flex items-center px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors text-sm">
                            <svg class="h-4 w-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" />
                            </svg>
                            Add Another Document
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Vaccination Information Section -->
        <div class="bg-white rounded-lg border border-gray-200">
            <div class="bg-indigo-600 px-6 py-4 rounded-t-lg">
                <h3 class="text-lg font-medium text-white flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 7.172V5L8 4z" />
                    </svg>
                    Vaccination Information
                </h3>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Vaccination Status -->
                    <div>
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <div class="flex items-center mb-4">
                                <input type="hidden" name="is_fully_vaccinated" value="0">
                                <input type="checkbox" name="is_fully_vaccinated" id="is_fully_vaccinated" 
                                       class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded toggle-trigger" 
                                       value="1" {{ old('is_fully_vaccinated') ? 'checked' : '' }} data-target="vaccination-details">
                                <label class="ml-3 text-sm font-medium text-gray-700" for="is_fully_vaccinated">
                                    Fully Vaccinated
                                </label>
                            </div>
                            
                            <div class="vaccination-details space-y-4 {{ old('is_fully_vaccinated') ? '' : 'hidden' }}">
                                <div>
                                    <label for="vaccine_type" class="block text-sm font-medium text-gray-700 mb-2">Vaccine Type</label>
                                    <select name="vaccine_type" id="vaccine_type" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('vaccine_type') border-red-500 @enderror">
                                        <option value="">Select vaccine type...</option>
                                        <option value="Pfizer-BioNTech" {{ old('vaccine_type') == 'Pfizer-BioNTech' ? 'selected' : '' }}>Pfizer-BioNTech</option>
                                        <option value="Moderna" {{ old('vaccine_type') == 'Moderna' ? 'selected' : '' }}>Moderna</option>
                                        <option value="Sinovac" {{ old('vaccine_type') == 'Sinovac' ? 'selected' : '' }}>Sinovac</option>
                                        <option value="AstraZeneca" {{ old('vaccine_type') == 'AstraZeneca' ? 'selected' : '' }}>AstraZeneca</option>
                                        <option value="Johnson & Johnson" {{ old('vaccine_type') == 'Johnson & Johnson' ? 'selected' : '' }}>Johnson & Johnson</option>
                                        <option value="Other" {{ old('vaccine_type') == 'Other' ? 'selected' : '' }}>Other</option>
                                    </select>
                                    @error('vaccine_type')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="other-vaccine {{ old('vaccine_type') == 'Other' ? '' : 'hidden' }}">
                                    <label for="other_vaccine_type" class="block text-sm font-medium text-gray-700 mb-2">Other Vaccine Type</label>
                                    <input type="text" name="other_vaccine_type" id="other_vaccine_type" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('other_vaccine_type') border-red-500 @enderror" 
                                           value="{{ old('other_vaccine_type') }}" placeholder="Specify other vaccine type">
                                    @error('other_vaccine_type')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="number_of_doses" class="block text-sm font-medium text-gray-700 mb-2">Number of Doses</label>
                                    <input type="number" name="number_of_doses" id="number_of_doses" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('number_of_doses') border-red-500 @enderror" 
                                           value="{{ old('number_of_doses') }}" min="0" max="10" placeholder="e.g., 2">
                                    @error('number_of_doses')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Booster Information -->
                    <div>
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <div class="flex items-center mb-4">
                                <input type="hidden" name="has_received_booster" value="0">
                                <input type="checkbox" name="has_received_booster" id="has_received_booster" 
                                       class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded toggle-trigger" 
                                       value="1" {{ old('has_received_booster') ? 'checked' : '' }} data-target="booster-details">
                                <label class="ml-3 text-sm font-medium text-gray-700" for="has_received_booster">
                                    Received Booster
                                </label>
                            </div>

                            <div class="booster-details space-y-4 {{ old('has_received_booster') ? '' : 'hidden' }}">
                                <div>
                                    <label for="booster_type" class="block text-sm font-medium text-gray-700 mb-2">Booster Type</label>
                                    <select name="booster_type" id="booster_type" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('booster_type') border-red-500 @enderror">
                                        <option value="">Select booster type...</option>
                                        <option value="Pfizer-BioNTech" {{ old('booster_type') == 'Pfizer-BioNTech' ? 'selected' : '' }}>Pfizer-BioNTech</option>
                                        <option value="Moderna" {{ old('booster_type') == 'Moderna' ? 'selected' : '' }}>Moderna</option>
                                        <option value="Sinovac" {{ old('booster_type') == 'Sinovac' ? 'selected' : '' }}>Sinovac</option>
                                        <option value="AstraZeneca" {{ old('booster_type') == 'AstraZeneca' ? 'selected' : '' }}>AstraZeneca</option>
                                        <option value="Johnson & Johnson" {{ old('booster_type') == 'Johnson & Johnson' ? 'selected' : '' }}>Johnson & Johnson</option>
                                        <option value="Other" {{ old('booster_type') == 'Other' ? 'selected' : '' }}>Other</option>
                                    </select>
                                    @error('booster_type')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="other-booster {{ old('booster_type') == 'Other' ? '' : 'hidden' }}">
                                    <label for="other_booster_type" class="block text-sm font-medium text-gray-700 mb-2">Other Booster Type</label>
                                    <input type="text" name="other_booster_type" id="other_booster_type" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('other_booster_type') border-red-500 @enderror" 
                                           value="{{ old('other_booster_type') }}" placeholder="Specify other booster type">
                                    @error('other_booster_type')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="number_of_boosters" class="block text-sm font-medium text-gray-700 mb-2">Number of Boosters</label>
                                    <input type="number" name="number_of_boosters" id="number_of_boosters" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('number_of_boosters') border-red-500 @enderror" 
                                           value="{{ old('number_of_boosters') }}" min="0" max="10" placeholder="e.g., 1">
                                    @error('number_of_boosters')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Emergency Contacts Section -->
        <div class="bg-white rounded-lg border border-gray-200">
            <div class="bg-red-600 px-6 py-4 rounded-t-lg">
                <h3 class="text-lg font-medium text-white flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                    </svg>
                    Emergency Contacts
                </h3>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Primary Contact -->
                    <div class="bg-red-50 p-4 rounded-lg">
                        <h6 class="text-sm font-medium text-red-800 mb-4">Primary Contact <span class="text-red-500">*</span></h6>
                        <div class="space-y-4">
                            <div>
                                <label for="emergency_contact_name_1" class="block text-sm font-medium text-gray-700 mb-2">Name <span class="text-red-500">*</span></label>
                                <input type="text" name="emergency_contact_name_1" id="emergency_contact_name_1" 
                                       class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('emergency_contact_name_1') border-red-500 @enderror" 
                                       value="{{ old('emergency_contact_name_1') }}" required>
                                @error('emergency_contact_name_1')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="emergency_contact_number_1" class="block text-sm font-medium text-gray-700 mb-2">Phone Number <span class="text-red-500">*</span></label>
                                <input type="tel" name="emergency_contact_number_1" id="emergency_contact_number_1" 
                                       class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('emergency_contact_number_1') border-red-500 @enderror" 
                                       value="{{ old('emergency_contact_number_1') }}" required pattern="^\+?[\d\s-]{10,}$" title="Enter a valid phone number">
                                @error('emergency_contact_number_1')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="emergency_contact_relationship_1" class="block text-sm font-medium text-gray-700 mb-2">Relationship <span class="text-red-500">*</span></label>
                                <select name="emergency_contact_relationship_1" id="emergency_contact_relationship_1" 
                                        class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('emergency_contact_relationship_1') border-red-500 @enderror" required>
                                    <option value="">Select relationship...</option>
                                    <option value="Parent" {{ old('emergency_contact_relationship_1') == 'Parent' ? 'selected' : '' }}>Parent</option>
                                    <option value="Mother" {{ old('emergency_contact_relationship_1') == 'Mother' ? 'selected' : '' }}>Mother</option>
                                    <option value="Father" {{ old('emergency_contact_relationship_1') == 'Father' ? 'selected' : '' }}>Father</option>
                                    <option value="Guardian" {{ old('emergency_contact_relationship_1') == 'Guardian' ? 'selected' : '' }}>Guardian</option>
                                    <option value="Spouse" {{ old('emergency_contact_relationship_1') == 'Spouse' ? 'selected' : '' }}>Spouse</option>
                                    <option value="Sibling" {{ old('emergency_contact_relationship_1') == 'Sibling' ? 'selected' : '' }}>Sibling</option>
                                    <option value="Sister" {{ old('emergency_contact_relationship_1') == 'Sister' ? 'selected' : '' }}>Sister</option>
                                    <option value="Brother" {{ old('emergency_contact_relationship_1') == 'Brother' ? 'selected' : '' }}>Brother</option>
                                    <option value="Aunt" {{ old('emergency_contact_relationship_1') == 'Aunt' ? 'selected' : '' }}>Aunt</option>
                                    <option value="Uncle" {{ old('emergency_contact_relationship_1') == 'Uncle' ? 'selected' : '' }}>Uncle</option>
                                    <option value="Grandparent" {{ old('emergency_contact_relationship_1') == 'Grandparent' ? 'selected' : '' }}>Grandparent</option>
                                    <option value="Friend" {{ old('emergency_contact_relationship_1') == 'Friend' ? 'selected' : '' }}>Friend</option>
                                    <option value="Other" {{ old('emergency_contact_relationship_1') == 'Other' ? 'selected' : '' }}>Other</option>
                                </select>
                                @error('emergency_contact_relationship_1')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Secondary Contact -->
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h6 class="text-sm font-medium text-gray-600 mb-4">Secondary Contact (Optional)</h6>
                        <div class="space-y-4">
                            <div>
                                <label for="emergency_contact_name_2" class="block text-sm font-medium text-gray-700 mb-2">Name</label>
                                <input type="text" name="emergency_contact_name_2" id="emergency_contact_name_2" 
                                       class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('emergency_contact_name_2') border-red-500 @enderror" 
                                       value="{{ old('emergency_contact_name_2') }}">
                                @error('emergency_contact_name_2')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="emergency_contact_number_2" class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
                                <input type="tel" name="emergency_contact_number_2" id="emergency_contact_number_2" 
                                       class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('emergency_contact_number_2') border-red-500 @enderror" 
                                       value="{{ old('emergency_contact_number_2') }}" pattern="^\+?[\d\s-]{10,}$" title="Enter a valid phone number">
                                @error('emergency_contact_number_2')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="emergency_contact_relationship_2" class="block text-sm font-medium text-gray-700 mb-2">Relationship</label>
                                <select name="emergency_contact_relationship_2" id="emergency_contact_relationship_2" 
                                        class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('emergency_contact_relationship_2') border-red-500 @enderror">
                                    <option value="">Select relationship...</option>
                                    <option value="Parent" {{ old('emergency_contact_relationship_2') == 'Parent' ? 'selected' : '' }}>Parent</option>
                                    <option value="Mother" {{ old('emergency_contact_relationship_2') == 'Mother' ? 'selected' : '' }}>Mother</option>
                                    <option value="Father" {{ old('emergency_contact_relationship_2') == 'Father' ? 'selected' : '' }}>Father</option>
                                    <option value="Guardian" {{ old('emergency_contact_relationship_2') == 'Guardian' ? 'selected' : '' }}>Guardian</option>
                                    <option value="Spouse" {{ old('emergency_contact_relationship_2') == 'Spouse' ? 'selected' : '' }}>Spouse</option>
                                    <option value="Sibling" {{ old('emergency_contact_relationship_2') == 'Sibling' ? 'selected' : '' }}>Sibling</option>
                                    <option value="Sister" {{ old('emergency_contact_relationship_2') == 'Sister' ? 'selected' : '' }}>Sister</option>
                                    <option value="Brother" {{ old('emergency_contact_relationship_2') == 'Brother' ? 'selected' : '' }}>Brother</option>
                                    <option value="Aunt" {{ old('emergency_contact_relationship_2') == 'Aunt' ? 'selected' : '' }}>Aunt</option>
                                    <option value="Uncle" {{ old('emergency_contact_relationship_2') == 'Uncle' ? 'selected' : '' }}>Uncle</option>
                                    <option value="Grandparent" {{ old('emergency_contact_relationship_2') == 'Grandparent' ? 'selected' : '' }}>Grandparent</option>
                                    <option value="Friend" {{ old('emergency_contact_relationship_2') == 'Friend' ? 'selected' : '' }}>Friend</option>
                                    <option value="Other" {{ old('emergency_contact_relationship_2') == 'Other' ? 'selected' : '' }}>Other</option>
                                </select>
                                @error('emergency_contact_relationship_2')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Actions -->
        <div class="bg-white rounded-lg border border-gray-200 p-6">
            <div class="flex flex-col sm:flex-row gap-4 justify-end">
                <a href="{{ route('nurse.medical-records.index') }}" class="inline-flex items-center justify-center px-6 py-3 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    Cancel
                </a>
                <button type="submit" class="inline-flex items-center justify-center px-6 py-3 border border-transparent rounded-lg text-sm font-medium text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 submit-btn transition-colors" @if($users->isEmpty()) disabled @endif>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <span class="btn-text">Create Medical Record</span>
                    <span class="btn-loading hidden">Creating...</span>
                </button>
            </div>
            <p id="form-error" class="mt-4 text-sm text-red-600 hidden">Please fill all required fields before submitting.</p>
            <p id="form-success" class="mt-4 text-sm text-green-600 hidden">Medical record created successfully!</p>
            
            @if($users->isEmpty())
            <div class="mt-4 p-3 bg-yellow-50 border border-yellow-200 rounded-lg">
                <p class="text-sm text-yellow-800 flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z" />
                    </svg>
                    Form disabled - No students available for medical record creation
                </p>
            </div>
            @endif
        </div>
        @endif
    </form>
</div>

<script>
// ULTRA-FAST JavaScript - Optimized for performance
let docCounter = 1;

// File preview functions
function previewFile(input, previewId) {
    const preview = document.getElementById(previewId);
    const filenameSpan = document.getElementById(`${previewId}_filename`);
    
    if (input.files && input.files[0]) {
        const file = input.files[0];
        if (filenameSpan) {
            filenameSpan.textContent = file.name;
        }
        if (preview) preview.classList.remove('hidden');
    } else {
        if (preview) preview.classList.add('hidden');
    }
}

function removeFile(inputId, previewId) {
    const input = document.getElementById(inputId);
    const preview = document.getElementById(previewId);
    
    if (input) input.value = '';
    if (preview) preview.classList.add('hidden');
}

function previewAdditionalDoc(input, index) {
    const preview = document.getElementById(`additional_doc_preview_${index}`);
    const filenameSpan = document.getElementById(`additional_doc_filename_${index}`);
    
    if (input.files && input.files[0]) {
        const file = input.files[0];
        if (filenameSpan) {
            filenameSpan.textContent = file.name;
        }
        if (preview) preview.classList.remove('hidden');
    } else {
        if (preview) preview.classList.add('hidden');
    }
}

function addAdditionalDocument() {
    const container = document.getElementById('additional_documents_container');
    const newDocDiv = document.createElement('div');
    newDocDiv.className = 'additional-doc-item mb-4 p-4 bg-white rounded-lg border border-gray-200';
    newDocDiv.innerHTML = `
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Document File</label>
                <input type="file" name="additional_documents[]" 
                       accept=".pdf,.jpg,.jpeg,.png,.doc,.docx"
                       onchange="previewAdditionalDoc(this, ${docCounter})"
                       class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Document Type</label>
                <select name="additional_document_types[]"
                        class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Select Document Type</option>
                    <option value="laboratory">Laboratory Results</option>
                    <option value="drug_test">Drug Test Result</option>
                    <option value="prescription">Prescription</option>
                    <option value="medical_report">Medical Report</option>
                    <option value="referral">Referral Letter</option>
                    <option value="xray">X-Ray Result</option>
                    <option value="urinalysis">Urinalysis</option>
                    <option value="blood_test">Blood Test Result</option>
                    <option value="physical_exam">Physical Examination</option>
                    <option value="other_doc">Other Document</option>
                </select>
            </div>
        </div>
        <div id="additional_doc_preview_${docCounter}" class="hidden mt-3">
            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg border border-gray-200">
                <div class="flex items-center space-x-3">
                    <svg class="h-5 w-5 text-gray-500" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" />
                    </svg>
                    <span id="additional_doc_filename_${docCounter}" class="text-sm text-gray-700"></span>
                </div>
                <button type="button" onclick="this.closest('.additional-doc-item').remove()" 
                        class="text-red-500 hover:text-red-700">
                    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" />
                    </svg>
                </button>
            </div>
        </div>
    `;
    container.appendChild(newDocDiv);
    docCounter++;
}

// Remove function defined inline in the button now, but keeping legacy function just in case
function removeAdditionalDoc(element) {
    if (element && element.remove) {
        element.remove();
    }
}

document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('medical-form');
    const submitBtn = form?.querySelector('.submit-btn');
    const btnText = submitBtn?.querySelector('.btn-text');
    const btnLoading = submitBtn?.querySelector('.btn-loading');
    const studentSearch = document.getElementById('student_search');
    const searchResults = document.getElementById('search-results');
    const selectedStudent = document.getElementById('selected-student');
    const selectedStudentName = document.getElementById('selected-student-name');
    const selectedStudentDetails = document.getElementById('selected-student-details');
    const userIdInput = document.getElementById('user_id');
    const clearSearch = document.getElementById('clear-search');
    const clearSelection = document.getElementById('clear-selection');
    const formError = document.getElementById('form-error');
    const formSuccess = document.getElementById('form-success');

    let students = [];

    // Debounce function for performance
    const debounce = (func, wait) => {
        let timeout;
        return (...args) => {
            clearTimeout(timeout);
            timeout = setTimeout(() => func.apply(this, args), wait);
        };
    };

    // Load students data from the server
    function loadStudents() {
        students = [
            @foreach($users as $user)
            {
                id: "{{ $user->id }}",
                name: "{{ $user->full_name }}",
                studentId: "{{ $user->student_id }}",
                course: "{{ $user->course }}",
                searchText: "{{ strtolower($user->full_name . ' ' . $user->student_id) }}"
            },
            @endforeach
        ].filter(student => student.id);
    }

    // Filter students based on search term
    function filterStudents(searchTerm) {
        if (!searchTerm) {
            hideResults();
            return;
        }

        const terms = searchTerm.toLowerCase().trim().split(/\s+/);
        const filtered = students.filter(student => 
            terms.every(term => 
                student.searchText.includes(term) ||
                student.name.toLowerCase().includes(term) ||
                student.studentId.toLowerCase().includes(term)
            )
        );

        displayResults(filtered);
    }

    // Display search results
    function displayResults(results) {
        if (!searchResults) return;
        
        if (results.length === 0) {
            searchResults.innerHTML = `
                <div class="p-6 text-center text-gray-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto text-gray-300 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 12h6m-6-4h6m2 5.291A7.962 7.962 0 0112 15c-2.34 0-4.47-.88-6.08-2.32M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <p class="font-medium text-gray-600">No students found</p>
                    <p class="text-sm">Try a different search term</p>
                </div>
            `;
            searchResults.classList.remove('hidden');
            return;
        }

        const resultsHTML = results.map(student => `
            <div class="student-result p-3 hover:bg-blue-50 cursor-pointer border-b border-gray-100 last:border-b-0" 
                 data-id="${student.id}" 
                 data-name="${student.name.replace(/['"]/g, '&quot;')}" 
                 data-student-id="${student.studentId}" 
                 data-course="${student.course.replace(/['"]/g, '&quot;')}">
                <div class="font-medium text-gray-900">${student.name}</div>
                <div class="text-sm text-gray-600 flex justify-between items-center">
                    <span>${student.studentId}</span>
                    <span class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded">${student.course || 'No Course'}</span>
                </div>
            </div>
        `).join('');

        searchResults.innerHTML = resultsHTML;
        searchResults.classList.remove('hidden');

        // Add click event listeners to results
        document.querySelectorAll('.student-result').forEach(result => {
            result.addEventListener('click', () => {
                const dataset = result.dataset;
                selectStudent({
                    id: dataset.id,
                    name: dataset.name,
                    studentId: dataset.studentId,
                    course: dataset.course
                });
            });
        });
    }

    // Hide search results
    function hideResults() {
        if (searchResults) searchResults.classList.add('hidden');
    }

    // Select a student
    function selectStudent(student) {
        if (userIdInput) userIdInput.value = student.id;
        if (selectedStudentName) selectedStudentName.textContent = student.name;
        if (selectedStudentDetails) selectedStudentDetails.textContent = `${student.studentId} • ${student.course || 'No Course'}`;
        if (selectedStudent) selectedStudent.classList.remove('hidden');
        
        if (studentSearch) studentSearch.value = '';
        hideResults();
        if (clearSearch) clearSearch.classList.add('hidden');
        
        // Remove any existing error messages
        if (studentSearch) {
            const errorElement = studentSearch.parentNode?.querySelector('.text-red-600');
            if (errorElement) {
                errorElement.remove();
            }
        }
    }

    // Clear selection
    function clearStudentSelection() {
        if (userIdInput) userIdInput.value = '';
        if (selectedStudent) selectedStudent.classList.add('hidden');
        if (studentSearch) studentSearch.focus();
    }

    // Clear search
    function clearSearchInput() {
        if (studentSearch) {
            studentSearch.value = '';
            studentSearch.focus();
        }
        hideResults();
        if (clearSearch) clearSearch.classList.add('hidden');
    }

    // Toggle visibility of conditional fields
    function toggleFields(target, isChecked, targetClass) {
        if (!form) return;
        const targetElement = form.querySelector('.' + targetClass);
        if (targetElement) {
            targetElement.classList.toggle('hidden', !isChecked);
            if (!isChecked) {
                targetElement.querySelectorAll('input, select, textarea').forEach(input => {
                    if (input.type !== 'checkbox' && input.type !== 'hidden') input.value = '';
                });
            }
        }
    }

    // Event Listeners for Student Search
    if (studentSearch) {
        studentSearch.addEventListener('input', debounce((e) => {
            const searchTerm = e.target.value.trim();
            if (searchTerm) {
                filterStudents(searchTerm);
                if (clearSearch) clearSearch.classList.remove('hidden');
            } else {
                hideResults();
                if (clearSearch) clearSearch.classList.add('hidden');
            }
        }, 300));

        studentSearch.addEventListener('focus', () => {
            if (studentSearch.value.trim()) {
                filterStudents(studentSearch.value.trim());
            }
        });
    }

    // Hide results when clicking outside
    document.addEventListener('click', (e) => {
        if (studentSearch && !studentSearch.contains(e.target) && searchResults && !searchResults.contains(e.target)) {
            hideResults();
        }
    });

    if (clearSearch) clearSearch.addEventListener('click', clearSearchInput);
    if (clearSelection) clearSelection.addEventListener('click', clearStudentSelection);

    // Handle form changes
    if (form) {
        form.addEventListener('change', debounce(e => {
            const target = e.target;

            // Toggle fields for checkboxes
            if (target.classList.contains('toggle-trigger')) {
                toggleFields(target, target.checked, target.dataset.target);
            }

            // Handle vaccine type
            if (target.id === 'vaccine_type') {
                toggleFields(target, target.value === 'Other', 'other-vaccine');
            }

            // Handle booster type
            if (target.id === 'booster_type') {
                toggleFields(target, target.value === 'Other', 'other-booster');
            }
        }, 100));
    }

    // Client-side form validation
    if (form) {
        form.addEventListener('submit', e => {
            let valid = true;
            if (formError) formError.classList.add('hidden');
            if (formSuccess) formSuccess.classList.add('hidden');

            // Validate student selection
            if (!userIdInput || !userIdInput.value) {
                valid = false;
                if (studentSearch) {
                    studentSearch.classList.add('border-red-500');
                    const existingError = studentSearch.parentNode?.querySelector('.text-red-600');
                    if (!existingError && studentSearch.parentNode) {
                        const errorP = document.createElement('p');
                        errorP.className = 'mt-1 text-sm text-red-600';
                        errorP.textContent = 'Please select a student';
                        studentSearch.parentNode.appendChild(errorP);
                    }
                }
            } else {
                if (studentSearch) {
                    studentSearch.classList.remove('border-red-500');
                    const error = studentSearch.parentNode?.querySelector('.text-red-600');
                    if (error) error.remove();
                }
            }

            // Validate required fields
            const requiredFields = form.querySelectorAll('[required]');
            requiredFields.forEach(field => {
                if (field.id !== 'student_search' && !field.value.trim()) {
                    valid = false;
                    field.classList.add('border-red-500');
                    const error = field.nextElementSibling;
                    if (error && error.tagName === 'P' && error.classList.contains('text-red-600')) {
                        error.textContent = 'This field is required';
                    } else {
                        const errorP = document.createElement('p');
                        errorP.className = 'mt-1 text-sm text-red-600';
                        errorP.textContent = 'This field is required';
                        field.parentNode.insertBefore(errorP, field.nextSibling);
                    }
                } else if (field.id !== 'student_search') {
                    field.classList.remove('border-red-500');
                    const error = field.nextElementSibling;
                    if (error && error.tagName === 'P' && error.classList.contains('text-red-600') && error.textContent === 'This field is required') error.remove();
                }
            });

            // Validate phone numbers
            const phoneInputs = form.querySelectorAll('input[type="tel"]');
            phoneInputs.forEach(input => {
                if (input.value && !/^\+?[\d\s-]{10,}$/.test(input.value)) {
                    valid = false;
                    input.classList.add('border-red-500');
                    const error = input.nextElementSibling;
                    if (error && error.tagName === 'P' && error.classList.contains('text-red-600')) {
                        error.textContent = 'Please enter a valid phone number';
                    } else {
                        const errorP = document.createElement('p');
                        errorP.className = 'mt-1 text-sm text-red-600';
                        errorP.textContent = 'Please enter a valid phone number';
                        input.parentNode.insertBefore(errorP, input.nextSibling);
                    }
                } else {
                    input.classList.remove('border-red-500');
                    const error = input.nextElementSibling;
                    if (error && error.tagName === 'P' && error.classList.contains('text-red-600') && error.textContent === 'Please enter a valid phone number') error.remove();
                }
            });

            if (!valid) {
                e.preventDefault();
                if (formError) formError.classList.remove('hidden');
                return;
            }

            // Show loading state
            if (submitBtn) submitBtn.disabled = true;
            if (btnText) btnText.classList.add('hidden');
            if (btnLoading) btnLoading.classList.remove('hidden');
        });
    }

    // Keyboard shortcuts
    document.addEventListener('keydown', e => {
        if (e.ctrlKey && e.key === 's' && form) {
            e.preventDefault();
            form.dispatchEvent(new Event('submit'));
        }
        if (e.key === 'Escape' && studentSearch && studentSearch.value) {
            clearSearchInput();
        }
    });

    // Initialize
    loadStudents();

    // If there's a pre-selected user, show it
    const initialUserId = userIdInput ? userIdInput.value : null;
    if (initialUserId && students.length > 0) {
        const initialStudent = students.find(s => s.id === initialUserId);
        if (initialStudent) {
            selectStudent(initialStudent);
        }
    }
});
</script>

<style>
/* Optimized Styles */
* {
    transition: none !important;
    animation: none !important;
}

.student-search-container {
    position: relative;
}

#search-results {
    position: absolute;
    width: 100%;
    left: 0;
    top: 100%;
    margin-top: 4px;
    z-index: 1000;
    background: white;
    border: 1px solid #e5e7eb;
    border-radius: 0.5rem;
    box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    max-height: 300px;
    overflow-y: auto;
}

.student-result {
    border-bottom: 1px solid #f3f4f6;
    cursor: pointer;
    padding: 12px 16px;
}

.student-result:last-child {
    border-bottom: none;
}

.student-result:hover {
    background-color: #eff6ff;
}

#selected-student {
    animation: fadeIn 0.3s ease;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}

.hidden { display: none !important; }

@media (max-width: 768px) {
    #search-results {
        width: 100%;
        position: fixed;
        left: 50%;
        transform: translateX(-50%);
        width: calc(100vw - 2rem);
        max-width: 400px;
    }
}
</style>
@endsection