{{-- resources/views/nurse/medical-records/edit.blade.php --}}
@extends('layouts.nurse-app')

@section('title', 'Edit Medical Record - ' . $medicalRecord->user->full_name)

@section('content')
<div class="container mx-auto px-4 py-6">
    <!-- Header Section -->
    <div class="mb-8">
        <div class="flex items-center">
            <div class="p-2 bg-orange-100 rounded-lg mr-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
            </div>
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Edit Medical Record</h1>
                <p class="text-gray-600 mt-1">Update medical record for {{ $medicalRecord->user->full_name }}</p>
            </div>
        </div>
    </div>

    <!-- Patient Information Display -->
    <div class="bg-blue-50 border border-blue-200 rounded-xl p-6 mb-6">
        <h3 class="text-xl font-semibold text-blue-800 mb-4">Patient Information</h3>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm text-gray-700">
            <div>
                <span class="font-medium text-blue-700">Name:</span> {{ $medicalRecord->user->full_name }}
            </div>
            <div>
                <span class="font-medium text-blue-700">Student ID:</span> {{ $medicalRecord->user->student_id }}
            </div>
            <div>
                <span class="font-medium text-blue-700">Course:</span> {{ $medicalRecord->user->course ?? 'Not specified' }}
            </div>
        </div>
    </div>

    <!-- Form Container -->
    <form action="{{ route('nurse.medical-records.update', $medicalRecord) }}" method="POST" enctype="multipart/form-data" class="space-y-6" id="medical-form">
        @csrf
        @method('PUT')

        <!-- Basic Medical Information Section -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="bg-blue-600 px-6 py-4">
                <h3 class="text-xl font-semibold text-white flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                    </svg>
                    Basic Medical Information
                </h3>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-6">
                    <div>
                        <label for="blood_type" class="block text-sm font-medium text-gray-700 mb-2">Blood Type</label>
                        <select name="blood_type" id="blood_type" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('blood_type') border-red-500 @enderror">
                            <option value="">Select blood type...</option>
                            @foreach(['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'] as $type)
                                <option value="{{ $type }}" {{ old('blood_type', $medicalRecord->blood_type) == $type ? 'selected' : '' }}>{{ $type }}</option>
                            @endforeach
                        </select>
                        @error('blood_type')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="height" class="block text-sm font-medium text-gray-700 mb-2">Height (cm)</label>
                        <input type="number" name="height" id="height" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('height') border-red-500 @enderror" 
                               value="{{ old('height', $medicalRecord->height) }}" min="50" max="300" step="0.1" placeholder="e.g., 165.5">
                        @error('height')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="weight" class="block text-sm font-medium text-gray-700 mb-2">Weight (kg)</label>
                        <input type="number" name="weight" id="weight" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('weight') border-red-500 @enderror" 
                               value="{{ old('weight', $medicalRecord->weight) }}" min="20" max="500" step="0.1" placeholder="e.g., 65.5">
                        @error('weight')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                <div>
                    <label for="allergies" class="block text-sm font-medium text-gray-700 mb-2">Allergies</label>
                    <textarea name="allergies" id="allergies" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('allergies') border-red-500 @enderror" 
                              rows="4" placeholder="List any known allergies...">{{ old('allergies', $medicalRecord->allergies) }}</textarea>
                    @error('allergies')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Medical History Section -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="bg-purple-600 px-6 py-4">
                <h3 class="text-xl font-semibold text-white flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Medical History
                </h3>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- Left Column -->
                    <div class="space-y-4">
                        <!-- Pregnancy -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <div class="flex items-center">
                                <input type="hidden" name="has_been_pregnant" value="0">
                                <input type="checkbox" name="has_been_pregnant" id="has_been_pregnant" 
                                       class="h-5 w-5 text-blue-600 focus:ring-blue-500 border-gray-300 rounded" 
                                       value="1" {{ old('has_been_pregnant', $medicalRecord->has_been_pregnant) ? 'checked' : '' }}>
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
                                       class="h-5 w-5 text-blue-600 focus:ring-blue-500 border-gray-300 rounded toggle-trigger" 
                                       value="1" {{ old('has_undergone_surgery', $medicalRecord->has_undergone_surgery) ? 'checked' : '' }} data-target="surgery-details">
                                <label class="ml-3 text-sm font-medium text-gray-700" for="has_undergone_surgery">
                                    Has undergone surgery
                                </label>
                            </div>
                            <div class="surgery-details transition-opacity duration-300 {{ old('has_undergone_surgery', $medicalRecord->has_undergone_surgery) ? '' : 'hidden' }}">
                                <label for="surgery_details" class="block text-sm font-medium text-gray-700 mb-2">Surgery Details</label>
                                <textarea name="surgery_details" id="surgery_details" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('surgery_details') border-red-500 @enderror" 
                                          rows="4" placeholder="Describe the surgery...">{{ old('surgery_details', $medicalRecord->surgery_details) }}</textarea>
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
                                       class="h-5 w-5 text-blue-600 focus:ring-blue-500 border-gray-300 rounded toggle-trigger" 
                                       value="1" {{ old('is_taking_maintenance_drugs', $medicalRecord->is_taking_maintenance_drugs) ? 'checked' : '' }} data-target="maintenance-drugs">
                                <label class="ml-3 text-sm font-medium text-gray-700" for="is_taking_maintenance_drugs">
                                    Taking maintenance drugs
                                </label>
                            </div>
                            <div class="maintenance-drugs transition-opacity duration-300 {{ old('is_taking_maintenance_drugs', $medicalRecord->is_taking_maintenance_drugs) ? '' : 'hidden' }}">
                                <label for="maintenance_drugs_specify" class="block text-sm font-medium text-gray-700 mb-2">Specify Maintenance Drugs</label>
                                <textarea name="maintenance_drugs_specify" id="maintenance_drugs_specify" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('maintenance_drugs_specify') border-red-500 @enderror" 
                                          rows="4" placeholder="List maintenance drugs...">{{ old('maintenance_drugs_specify', $medicalRecord->maintenance_drugs_specify) }}</textarea>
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
                                       class="h-5 w-5 text-blue-600 focus:ring-blue-500 border-gray-300 rounded toggle-trigger" 
                                       value="1" {{ old('has_been_hospitalized_6_months', $medicalRecord->has_been_hospitalized_6_months) ? 'checked' : '' }} data-target="hospitalization-details">
                                <label class="ml-3 text-sm font-medium text-gray-700" for="has_been_hospitalized_6_months">
                                    Hospitalized in last 6 months
                                </label>
                            </div>
                            <div class="hospitalization-details transition-opacity duration-300 {{ old('has_been_hospitalized_6_months', $medicalRecord->has_been_hospitalized_6_months) ? '' : 'hidden' }}">
                                <label for="hospitalization_details_6_months" class="block text-sm font-medium text-gray-700 mb-2">Hospitalization Details</label>
                                <textarea name="hospitalization_details_6_months" id="hospitalization_details_6_months" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('hospitalization_details_6_months') border-red-500 @enderror" 
                                          rows="4" placeholder="Describe hospitalization...">{{ old('hospitalization_details_6_months', $medicalRecord->hospitalization_details_6_months) }}</textarea>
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
                                       class="h-5 w-5 text-blue-600 focus:ring-blue-500 border-gray-300 rounded toggle-trigger" 
                                       value="1" {{ old('is_pwd', $medicalRecord->is_pwd) ? 'checked' : '' }} data-target="pwd-details">
                                <label class="ml-3 text-sm font-medium text-gray-700" for="is_pwd">
                                    Person with Disability (PWD)
                                </label>
                            </div>
                            <div class="pwd-details transition-opacity duration-300 {{ old('is_pwd', $medicalRecord->is_pwd) ? '' : 'hidden' }}">
                                <label for="pwd_disability_details" class="block text-sm font-medium text-gray-700 mb-2">Disability Details</label>
                                <textarea name="pwd_disability_details" id="pwd_disability_details" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('pwd_disability_details') border-red-500 @enderror" 
                                          rows="4" placeholder="Describe disability...">{{ old('pwd_disability_details', $medicalRecord->pwd_disability_details) }}</textarea>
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
                              rows="4" placeholder="List any past illnesses...">{{ old('past_illnesses', $medicalRecord->past_illnesses) }}</textarea>
                    @error('past_illnesses')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Health Problems Notes -->
                <div class="mt-6">
                    <label for="notes_health_problems" class="block text-sm font-medium text-gray-700 mb-2">Health Problems Notes</label>
                    <textarea name="notes_health_problems" id="notes_health_problems" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('notes_health_problems') border-red-500 @enderror" 
                              rows="4" placeholder="Any additional health problems or notes...">{{ old('notes_health_problems', $medicalRecord->notes_health_problems) }}</textarea>
                    @error('notes_health_problems')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Medical Certificates Section -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="bg-teal-600 px-6 py-4">
                <h3 class="text-xl font-semibold text-white flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Medical Certificates & Documents
                </h3>
            </div>
            <div class="p-6">
                <div class="space-y-6">
                    <!-- Existing Medical Certificate -->
                    @if($medicalRecord->medical_certificate_path)
                    <div class="bg-blue-50 p-4 rounded-lg border border-blue-200">
                        <h4 class="text-md font-semibold text-blue-800 mb-3 flex items-center">
                            <svg class="h-5 w-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" />
                            </svg>
                            Current Medical Certificate
                        </h4>
                        <div class="flex items-center justify-between flex-wrap gap-3">
                            <div class="flex items-center space-x-3">
                                <div>
                                    <p class="text-sm text-gray-700">Current certificate on file</p>
                                    @if($medicalRecord->medical_certificate_type)
                                        <p class="text-xs text-gray-500">Type: {{ ucwords(str_replace('_', ' ', $medicalRecord->medical_certificate_type)) }}</p>
                                    @endif
                                    @if($medicalRecord->certificate_issue_date)
                                        <p class="text-xs text-gray-500">Issued: {{ $medicalRecord->certificate_issue_date->format('M j, Y') }}</p>
                                    @endif
                                </div>
                            </div>
                            <a href="{{ Storage::url($medicalRecord->medical_certificate_path) }}" target="_blank"
                               class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition text-sm">
                                <svg class="h-4 w-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" />
                                </svg>
                                View Current
                            </a>
                        </div>
                        <div class="mt-3">
                            <label class="inline-flex items-center">
                                <input type="checkbox" name="remove_medical_certificate" value="1" class="rounded border-gray-300 text-red-600 focus:ring-red-500">
                                <span class="ml-2 text-sm text-red-600">Remove current medical certificate</span>
                            </label>
                        </div>
                    </div>
                    @endif

                    <!-- Medical Certificate Upload -->
                    <div class="bg-green-50 p-4 rounded-lg border border-green-200">
                        <h4 class="text-md font-semibold text-green-800 mb-3 flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                            </svg>
                            {{ $medicalRecord->medical_certificate_path ? 'Replace Medical Certificate' : 'Upload Medical Certificate' }}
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
                                            <span id="certificate_filename" class="text-sm text-gray-700"></span>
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
                                    <option value="fitness_to_study" {{ old('medical_certificate_type', $medicalRecord->medical_certificate_type) == 'fitness_to_study' ? 'selected' : '' }}>Fitness to Study</option>
                                    <option value="medical_clearance" {{ old('medical_certificate_type', $medicalRecord->medical_certificate_type) == 'medical_clearance' ? 'selected' : '' }}>Medical Clearance</option>
                                    <option value="vaccination_certificate" {{ old('medical_certificate_type', $medicalRecord->medical_certificate_type) == 'vaccination_certificate' ? 'selected' : '' }}>Vaccination Certificate</option>
                                    <option value="laboratory_results" {{ old('medical_certificate_type', $medicalRecord->medical_certificate_type) == 'laboratory_results' ? 'selected' : '' }}>Laboratory Results</option>
                                    <option value="medical_history" {{ old('medical_certificate_type', $medicalRecord->medical_certificate_type) == 'medical_history' ? 'selected' : '' }}>Medical History Document</option>
                                    <option value="other" {{ old('medical_certificate_type', $medicalRecord->medical_certificate_type) == 'other' ? 'selected' : '' }}>Other Medical Document</option>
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
                                       value="{{ old('certificate_issue_date', $medicalRecord->certificate_issue_date ? $medicalRecord->certificate_issue_date->format('Y-m-d') : '') }}"
                                       class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                @error('certificate_issue_date')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="certificate_expiry_date" class="block text-sm font-medium text-gray-700 mb-2">Expiry Date (if applicable)</label>
                                <input type="date" name="certificate_expiry_date" id="certificate_expiry_date"
                                       value="{{ old('certificate_expiry_date', $medicalRecord->certificate_expiry_date ? $medicalRecord->certificate_expiry_date->format('Y-m-d') : '') }}"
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
                                      placeholder="Additional information about this medical certificate...">{{ old('certificate_description', $medicalRecord->certificate_description) }}</textarea>
                            @error('certificate_description')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Existing Additional Documents -->
                    @if($medicalRecord->additional_documents && count($medicalRecord->additional_documents) > 0)
                    <div class="bg-purple-50 p-4 rounded-lg border border-purple-200">
                        <h4 class="text-md font-semibold text-purple-800 mb-3 flex items-center">
                            <svg class="h-5 w-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" />
                            </svg>
                            Current Additional Documents ({{ count($medicalRecord->additional_documents) }})
                        </h4>
                        <div class="space-y-2">
                            @foreach($medicalRecord->additional_documents as $index => $doc)
                            <div class="flex items-center justify-between p-3 bg-white rounded-lg border border-purple-200">
                                <div class="flex items-center space-x-3">
                                    <svg class="h-5 w-5 text-purple-500" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" />
                                    </svg>
                                    <div>
                                        <p class="text-sm font-medium text-gray-700">{{ $doc['original_name'] ?? 'Document' }}</p>
                                        <p class="text-xs text-gray-500">Type: {{ ucwords(str_replace('_', ' ', $doc['type'] ?? 'other_doc')) }}</p>
                                    </div>
                                </div>
                                <div class="flex space-x-2">
                                    <a href="{{ Storage::url($doc['path']) }}" target="_blank"
                                       class="text-blue-600 hover:text-blue-800 text-sm">
                                        View
                                    </a>
                                    <label class="inline-flex items-center ml-3">
                                        <input type="checkbox" name="remove_additional_documents[]" value="{{ $index }}" 
                                               class="rounded border-gray-300 text-red-600 focus:ring-red-500">
                                        <span class="ml-1 text-xs text-red-600">Remove</span>
                                    </label>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <!-- Add New Additional Documents -->
                    <div class="bg-purple-50 p-4 rounded-lg border border-purple-200">
                        <h4 class="text-md font-semibold text-purple-800 mb-3 flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-2.586-2.586a1 1 0 00-.707-.293H6a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V9.414a1 1 0 00-.293-.707L15.172 7z" />
                            </svg>
                            Add New Documents
                            <span class="text-sm font-normal ml-2 text-purple-600">(Optional)</span>
                        </h4>
                        <p class="text-sm text-gray-600 mb-4">Upload any additional medical documents (e.g., laboratory results, prescriptions, medical reports, drug test results, X-ray results, urinalysis, blood test results, physical examination)</p>
                        
                        <div id="additional_documents_container">
                            <!-- Document template will be added here -->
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
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="bg-indigo-600 px-6 py-4">
                <h3 class="text-xl font-semibold text-white flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 7.172V5L8 4z" />
                    </svg>
                    Vaccination Information
                </h3>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- Primary Vaccination -->
                    <div>
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <div class="flex items-center mb-4">
                                <input type="hidden" name="is_fully_vaccinated" value="0">
                                <input type="checkbox" name="is_fully_vaccinated" id="is_fully_vaccinated" 
                                       class="h-5 w-5 text-blue-600 focus:ring-blue-500 border-gray-300 rounded toggle-trigger" 
                                       value="1" {{ old('is_fully_vaccinated', $medicalRecord->is_fully_vaccinated) ? 'checked' : '' }} data-target="vaccination-details">
                                <label class="ml-3 text-sm font-medium text-gray-700" for="is_fully_vaccinated">
                                    Fully Vaccinated
                                </label>
                            </div>
                            <div class="vaccination-details space-y-4 transition-opacity duration-300 {{ old('is_fully_vaccinated', $medicalRecord->is_fully_vaccinated) ? '' : 'hidden' }}">
                                <div>
                                    <label for="vaccine_name" class="block text-sm font-medium text-gray-700 mb-2">Vaccine Type</label>
                                    <select name="vaccine_name" id="vaccine_name" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('vaccine_name') border-red-500 @enderror">
                                        <option value="">Select vaccine type...</option>
                                        <option value="Pfizer-BioNTech" {{ old('vaccine_name', $medicalRecord->vaccine_name) == 'Pfizer-BioNTech' ? 'selected' : '' }}>Pfizer-BioNTech</option>
                                        <option value="Moderna" {{ old('vaccine_name', $medicalRecord->vaccine_name) == 'Moderna' ? 'selected' : '' }}>Moderna</option>
                                        <option value="Sinovac" {{ old('vaccine_name', $medicalRecord->vaccine_name) == 'Sinovac' ? 'selected' : '' }}>Sinovac</option>
                                        <option value="AstraZeneca" {{ old('vaccine_name', $medicalRecord->vaccine_name) == 'AstraZeneca' ? 'selected' : '' }}>AstraZeneca</option>
                                        <option value="Johnson & Johnson" {{ old('vaccine_name', $medicalRecord->vaccine_name) == 'Johnson & Johnson' ? 'selected' : '' }}>Johnson & Johnson</option>
                                        <option value="Other" {{ old('vaccine_name', $medicalRecord->vaccine_name) == 'Other' ? 'selected' : '' }}>Other</option>
                                    </select>
                                    @error('vaccine_name')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label for="vaccine_date" class="block text-sm font-medium text-gray-700 mb-2">Vaccination Date</label>
                                    <input type="date" name="vaccine_date" id="vaccine_date" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('vaccine_date') border-red-500 @enderror" 
                                           value="{{ old('vaccine_date', $medicalRecord->vaccine_date ? $medicalRecord->vaccine_date->format('Y-m-d') : '') }}" max="{{ date('Y-m-d') }}">
                                    @error('vaccine_date')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label for="number_of_doses" class="block text-sm font-medium text-gray-700 mb-2">Number of Doses</label>
                                    <select name="number_of_doses" id="number_of_doses" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('number_of_doses') border-red-500 @enderror">
                                        <option value="">Select number of doses...</option>
                                        <option value="1 dose" {{ old('number_of_doses', $medicalRecord->number_of_doses) == '1 dose' ? 'selected' : '' }}>1 dose</option>
                                        <option value="2 doses" {{ old('number_of_doses', $medicalRecord->number_of_doses) == '2 doses' ? 'selected' : '' }}>2 doses</option>
                                        <option value="3 doses" {{ old('number_of_doses', $medicalRecord->number_of_doses) == '3 doses' ? 'selected' : '' }}>3 doses</option>
                                        <option value="N/A" {{ old('number_of_doses', $medicalRecord->number_of_doses) == 'N/A' ? 'selected' : '' }}>N/A</option>
                                    </select>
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
                                       class="h-5 w-5 text-blue-600 focus:ring-blue-500 border-gray-300 rounded toggle-trigger" 
                                       value="1" {{ old('has_received_booster', $medicalRecord->has_received_booster) ? 'checked' : '' }} data-target="booster-details">
                                <label class="ml-3 text-sm font-medium text-gray-700" for="has_received_booster">
                                    Received Booster
                                </label>
                            </div>
                            <div class="booster-details space-y-4 transition-opacity duration-300 {{ old('has_received_booster', $medicalRecord->has_received_booster) ? '' : 'hidden' }}">
                                <div>
                                    <label for="booster_type" class="block text-sm font-medium text-gray-700 mb-2">Booster Type</label>
                                    <select name="booster_type" id="booster_type" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('booster_type') border-red-500 @enderror">
                                        <option value="">Select booster type...</option>
                                        <option value="Pfizer-BioNTech" {{ old('booster_type', $medicalRecord->booster_type) == 'Pfizer-BioNTech' ? 'selected' : '' }}>Pfizer-BioNTech</option>
                                        <option value="Moderna" {{ old('booster_type', $medicalRecord->booster_type) == 'Moderna' ? 'selected' : '' }}>Moderna</option>
                                        <option value="Sinovac" {{ old('booster_type', $medicalRecord->booster_type) == 'Sinovac' ? 'selected' : '' }}>Sinovac</option>
                                        <option value="AstraZeneca" {{ old('booster_type', $medicalRecord->booster_type) == 'AstraZeneca' ? 'selected' : '' }}>AstraZeneca</option>
                                        <option value="Johnson & Johnson" {{ old('booster_type', $medicalRecord->booster_type) == 'Johnson & Johnson' ? 'selected' : '' }}>Johnson & Johnson</option>
                                        <option value="None" {{ old('booster_type', $medicalRecord->booster_type) == 'None' ? 'selected' : '' }}>None</option>
                                        <option value="Other" {{ old('booster_type', $medicalRecord->booster_type) == 'Other' ? 'selected' : '' }}>Other</option>
                                    </select>
                                    @error('booster_type')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label for="number_of_boosters" class="block text-sm font-medium text-gray-700 mb-2">Number of Boosters</label>
                                    <select name="number_of_boosters" id="number_of_boosters" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('number_of_boosters') border-red-500 @enderror">
                                        <option value="">Select number of boosters...</option>
                                        <option value="1 dose" {{ old('number_of_boosters', $medicalRecord->number_of_boosters) == '1 dose' ? 'selected' : '' }}>1 dose</option>
                                        <option value="2 doses" {{ old('number_of_boosters', $medicalRecord->number_of_boosters) == '2 doses' ? 'selected' : '' }}>2 doses</option>
                                        <option value="None" {{ old('number_of_boosters', $medicalRecord->number_of_boosters) == 'None' ? 'selected' : '' }}>None</option>
                                    </select>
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
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="bg-red-600 px-6 py-4">
                <h3 class="text-xl font-semibold text-white flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                    </svg>
                    Emergency Contacts
                </h3>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- Primary Contact -->
                    <div class="bg-red-50 p-4 rounded-lg">
                        <h4 class="text-lg font-medium text-red-800 mb-4">Primary Contact <span class="text-red-500">*</span></h4>
                        <div class="space-y-4">
                            <div>
                                <label for="emergency_contact_name_1" class="block text-sm font-medium text-gray-700 mb-2">
                                    Name <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="emergency_contact_name_1" id="emergency_contact_name_1" 
                                       class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('emergency_contact_name_1') border-red-500 @enderror" 
                                       value="{{ old('emergency_contact_name_1', $medicalRecord->emergency_contact_name_1) }}" required>
                                @error('emergency_contact_name_1')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="emergency_contact_number_1" class="block text-sm font-medium text-gray-700 mb-2">
                                    Phone Number <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="emergency_contact_number_1" id="emergency_contact_number_1" 
                                       class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('emergency_contact_number_1') border-red-500 @enderror" 
                                       value="{{ old('emergency_contact_number_1', $medicalRecord->emergency_contact_number_1) }}" required>
                                @error('emergency_contact_number_1')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="emergency_contact_relationship_1" class="block text-sm font-medium text-gray-700 mb-2">
                                    Relationship <span class="text-red-500">*</span>
                                </label>
                                <select name="emergency_contact_relationship_1" id="emergency_contact_relationship_1" 
                                        class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('emergency_contact_relationship_1') border-red-500 @enderror" required>
                                    <option value="">Select relationship...</option>
                                    @foreach(['Parent', 'Mother', 'Father', 'Guardian', 'Spouse', 'Sibling', 'Sister', 'Brother', 'Aunt', 'Uncle', 'Grandparent', 'Friend', 'Other'] as $relationship)
                                        <option value="{{ $relationship }}" {{ old('emergency_contact_relationship_1', $medicalRecord->emergency_contact_relationship_1) == $relationship ? 'selected' : '' }}>{{ $relationship }}</option>
                                    @endforeach
                                </select>
                                @error('emergency_contact_relationship_1')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Secondary Contact -->
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h4 class="text-lg font-medium text-gray-700 mb-4">Secondary Contact (Optional)</h4>
                        <div class="space-y-4">
                            <div>
                                <label for="emergency_contact_name_2" class="block text-sm font-medium text-gray-700 mb-2">Name</label>
                                <input type="text" name="emergency_contact_name_2" id="emergency_contact_name_2" 
                                       class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                                       value="{{ old('emergency_contact_name_2', $medicalRecord->emergency_contact_name_2) }}">
                            </div>
                            <div>
                                <label for="emergency_contact_number_2" class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
                                <input type="text" name="emergency_contact_number_2" id="emergency_contact_number_2" 
                                       class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                                       value="{{ old('emergency_contact_number_2', $medicalRecord->emergency_contact_number_2) }}">
                            </div>
                            <div>
                                <label for="emergency_contact_relationship_2" class="block text-sm font-medium text-gray-700 mb-2">Relationship</label>
                                <select name="emergency_contact_relationship_2" id="emergency_contact_relationship_2" 
                                        class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    <option value="">Select relationship...</option>
                                    @foreach(['Parent', 'Mother', 'Father', 'Guardian', 'Spouse', 'Sibling', 'Sister', 'Brother', 'Aunt', 'Uncle', 'Grandparent', 'Friend', 'Other'] as $relationship)
                                        <option value="{{ $relationship }}" {{ old('emergency_contact_relationship_2', $medicalRecord->emergency_contact_relationship_2) == $relationship ? 'selected' : '' }}>{{ $relationship }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Actions -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex flex-col sm:flex-row gap-4 justify-end">
                <a href="{{ route('nurse.medical-records.show', $medicalRecord) }}" 
                   class="inline-flex items-center justify-center px-6 py-3 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors duration-200">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    Cancel
                </a>
                <button type="submit" 
                        class="inline-flex items-center justify-center px-6 py-3 border border-transparent rounded-lg text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-200">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    Update Medical Record
                </button>
            </div>
        </div>
    </form>
</div>

<script>
let docCounter = {{ $medicalRecord->additional_documents ? count($medicalRecord->additional_documents) : 0 }};

// File preview functions
function previewFile(input, previewId) {
    const preview = document.getElementById(previewId);
    const filenameSpan = document.getElementById(`${previewId}_filename`);
    
    if (input.files && input.files[0]) {
        const file = input.files[0];
        if (filenameSpan) {
            filenameSpan.textContent = file.name;
        }
        preview.classList.remove('hidden');
    } else {
        preview.classList.add('hidden');
    }
}

function removeFile(inputId, previewId) {
    const input = document.getElementById(inputId);
    const preview = document.getElementById(previewId);
    
    input.value = '';
    preview.classList.add('hidden');
}

function previewAdditionalDoc(input, index) {
    const preview = document.getElementById(`additional_doc_preview_${index}`);
    const filenameSpan = document.getElementById(`additional_doc_filename_${index}`);
    
    if (input.files && input.files[0]) {
        const file = input.files[0];
        if (filenameSpan) {
            filenameSpan.textContent = file.name;
        }
        preview.classList.remove('hidden');
    } else {
        preview.classList.add('hidden');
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
                <button type="button" onclick="removeAdditionalDoc(this.parentElement.parentElement.parentElement)" 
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

function removeAdditionalDoc(element) {
    element.remove();
}

// Toggle functions for conditional fields
function toggleVaccinationDetails() {
    const checkbox = document.getElementById('is_fully_vaccinated');
    const details = document.getElementById('vaccination_details');
    if (checkbox && details) {
        if (checkbox.checked) {
            details.classList.remove('hidden');
        } else {
            details.classList.add('hidden');
            const inputs = details.querySelectorAll('input, select, textarea');
            inputs.forEach(input => {
                if (input.type !== 'checkbox') input.value = '';
            });
        }
    }
}

document.addEventListener('DOMContentLoaded', function() {
    // Initialize toggle states
    const toggleTriggers = document.querySelectorAll('.toggle-trigger');
    toggleTriggers.forEach(trigger => {
        const targetClass = trigger.dataset.target;
        const targetElement = document.querySelector('.' + targetClass);
        if (targetElement) {
            if (trigger.checked) {
                targetElement.classList.remove('hidden');
            } else {
                targetElement.classList.add('hidden');
            }
        }
    });

    // Add change event listeners
    toggleTriggers.forEach(trigger => {
        trigger.addEventListener('change', function() {
            const targetClass = this.dataset.target;
            const targetElement = document.querySelector('.' + targetClass);
            if (targetElement) {
                if (this.checked) {
                    targetElement.classList.remove('hidden');
                } else {
                    targetElement.classList.add('hidden');
                    const inputs = targetElement.querySelectorAll('input, select, textarea');
                    inputs.forEach(input => {
                        if (input.type !== 'checkbox' && input.name !== '_token' && input.name !== '_method') {
                            input.value = '';
                        }
                    });
                }
            }
        });
    });
});
</script>
@endsection