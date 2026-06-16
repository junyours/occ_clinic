@extends('layouts.app')

@section('title', 'My Medical Record')

@section('content')
<div class="min-h-screen bg-gray-50 py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Header Section --}}
        <div class="mb-8">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">
                        <span class="bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">
                            My Medical Record
                        </span>
                    </h1>
                    <p class="text-gray-600 mt-2 text-sm sm:text-base">View your complete health profile</p>
                </div>
                <div class="flex items-center space-x-3">
                    <a href="{{ route('student.medical-records.edit', $medicalRecord) }}"
                       class="flex items-center bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-medium py-2.5 px-5 rounded-lg transition-all duration-200 shadow-md hover:shadow-lg text-sm sm:text-base">
                        <i class="fas fa-edit mr-2"></i>
                        Edit Record
                    </a>
                    <a href="{{ route('student.medical-records.index') }}"
                       class="flex items-center bg-white text-gray-700 border border-gray-300 hover:bg-gray-50 font-medium py-2.5 px-4 rounded-lg transition-all duration-200 shadow-sm text-sm sm:text-base">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Back
                    </a>
                </div>
            </div>
        </div>

        {{-- Session Messages --}}
        @if(session('success'))
        <div class="mb-6 bg-green-50 border-l-4 border-green-400 p-4 rounded-r-lg">
            <div class="flex items-center">
                <i class="fas fa-check-circle text-green-500 mr-3"></i>
                <p class="text-green-700">{{ session('success') }}</p>
            </div>
        </div>
        @endif

        @if(session('error'))
        <div class="mb-6 bg-red-50 border-l-4 border-red-400 p-4 rounded-r-lg">
            <div class="flex items-center">
                <i class="fas fa-exclamation-circle text-red-500 mr-3"></i>
                <p class="text-red-700">{{ session('error') }}</p>
            </div>
        </div>
        @endif

        {{-- Basic Info Card --}}
        <div class="medical-card bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden mb-6">
            <div class="gradient-bg text-white px-6 py-4">
                <h2 class="text-xl font-semibold flex items-center">
                    <i class="fas fa-user-circle mr-2"></i>
                    Basic Information
                </h2>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
                    <div class="text-center p-4 bg-blue-50 rounded-lg">
                        <p class="text-sm text-gray-600 mb-1">Blood Type</p>
                        <p class="text-2xl font-bold text-blue-600">{{ $medicalRecord->blood_type ?: 'Not Set' }}</p>
                    </div>
                    <div class="text-center p-4 bg-green-50 rounded-lg">
                        <p class="text-sm text-gray-600 mb-1">Height</p>
                        <p class="text-2xl font-bold text-green-600">{{ $medicalRecord->height ? $medicalRecord->height . ' cm' : 'Not Set' }}</p>
                    </div>
                    <div class="text-center p-4 bg-purple-50 rounded-lg">
                        <p class="text-sm text-gray-600 mb-1">Weight</p>
                        <p class="text-2xl font-bold text-purple-600">{{ $medicalRecord->weight ? $medicalRecord->weight . ' kg' : 'Not Set' }}</p>
                    </div>
                    <div class="text-center p-4 bg-indigo-50 rounded-lg">
                        <p class="text-sm text-gray-600 mb-1">BMI</p>
                        <p class="text-2xl font-bold text-indigo-600">{{ $medicalRecord->calculateBMI() ? number_format($medicalRecord->calculateBMI(), 1) : 'N/A' }}</p>
                        <p class="text-xs text-gray-500">{{ $medicalRecord->getBMICategory() ?? '' }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Allergies Alert --}}
        @if($medicalRecord->allergies && $medicalRecord->allergies !== 'none' && $medicalRecord->allergies !== 'None')
        <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-lg mb-6">
            <div class="flex items-center">
                <i class="fas fa-exclamation-triangle text-red-500 mr-3 text-xl"></i>
                <div>
                    <p class="font-semibold text-red-800">Allergies Alert</p>
                    <p class="text-red-700">{{ $medicalRecord->allergies }}</p>
                </div>
            </div>
        </div>
        @endif

        {{-- Medical History and Vaccination Grid --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
            {{-- Medical History Card --}}
            <div class="medical-card bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="bg-purple-600 text-white px-6 py-4">
                    <h2 class="text-xl font-semibold flex items-center">
                        <i class="fas fa-file-medical mr-2"></i>
                        Medical History
                    </h2>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        <div class="flex justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-gray-700">Previous Pregnancy:</span>
                            <span class="font-semibold {{ $medicalRecord->has_been_pregnant ? 'text-orange-600' : 'text-green-600' }}">
                                {{ $medicalRecord->has_been_pregnant ? 'Yes' : 'No' }}
                            </span>
                        </div>
                        <div class="flex justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-gray-700">Previous Surgery:</span>
                            <span class="font-semibold {{ $medicalRecord->has_undergone_surgery ? 'text-orange-600' : 'text-green-600' }}">
                                {{ $medicalRecord->has_undergone_surgery ? 'Yes' : 'No' }}
                            </span>
                        </div>
                        <div class="flex justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-gray-700">Maintenance Drugs:</span>
                            <span class="font-semibold {{ $medicalRecord->is_taking_maintenance_drugs ? 'text-orange-600' : 'text-green-600' }}">
                                {{ $medicalRecord->is_taking_maintenance_drugs ? 'Yes' : 'No' }}
                            </span>
                        </div>
                        <div class="flex justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-gray-700">Person with Disability:</span>
                            <span class="font-semibold {{ $medicalRecord->is_pwd ? 'text-orange-600' : 'text-green-600' }}">
                                {{ $medicalRecord->is_pwd ? 'Yes' : 'No' }}
                            </span>
                        </div>
                        <div class="flex justify-between p-3 {{ $medicalRecord->has_been_hospitalized_6_months ? 'bg-red-50' : 'bg-gray-50' }} rounded-lg">
                            <span class="text-gray-700">Hospitalized (last 6 months):</span>
                            <span class="font-semibold {{ $medicalRecord->has_been_hospitalized_6_months ? 'text-red-600' : 'text-green-600' }}">
                                {{ $medicalRecord->has_been_hospitalized_6_months ? 'Yes' : 'No' }}
                            </span>
                        </div>

                        @if($medicalRecord->has_undergone_surgery && $medicalRecord->surgery_details)
                        <div class="p-3 bg-blue-50 rounded-lg">
                            <p class="font-semibold text-blue-800">Surgery Details:</p>
                            <p class="text-blue-700 text-sm">{{ $medicalRecord->surgery_details }}</p>
                        </div>
                        @endif

                        @if($medicalRecord->is_taking_maintenance_drugs && $medicalRecord->maintenance_drugs_specify)
                        <div class="p-3 bg-green-50 rounded-lg">
                            <p class="font-semibold text-green-800">Medications:</p>
                            <p class="text-green-700 text-sm">{{ $medicalRecord->maintenance_drugs_specify }}</p>
                        </div>
                        @endif

                        @if($medicalRecord->has_been_hospitalized_6_months && $medicalRecord->hospitalization_details_6_months)
                        <div class="p-3 bg-red-50 rounded-lg">
                            <p class="font-semibold text-red-800">Hospitalization Details:</p>
                            <p class="text-red-700 text-sm">{{ $medicalRecord->hospitalization_details_6_months }}</p>
                        </div>
                        @endif

                        @if($medicalRecord->past_illnesses && $medicalRecord->past_illnesses !== 'none' && $medicalRecord->past_illnesses !== 'None')
                        <div class="p-3 bg-purple-50 rounded-lg">
                            <p class="font-semibold text-purple-800">Past Illnesses:</p>
                            <p class="text-purple-700 text-sm">{{ $medicalRecord->past_illnesses }}</p>
                        </div>
                        @endif

                        @if($medicalRecord->notes_health_problems)
                        <div class="p-3 bg-amber-50 rounded-lg">
                            <p class="font-semibold text-amber-800">Additional Notes:</p>
                            <p class="text-amber-700 text-sm">{{ $medicalRecord->notes_health_problems }}</p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Vaccination Information Card --}}
            <div class="medical-card bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="bg-indigo-600 text-white px-6 py-4">
                    <h2 class="text-xl font-semibold flex items-center">
                        <i class="fas fa-syringe mr-2"></i>
                        Vaccination Information
                    </h2>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        <div class="flex justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-gray-700">COVID-19 Vaccination:</span>
                            <span class="font-semibold {{ $medicalRecord->is_fully_vaccinated ? 'text-green-600' : 'text-red-600' }}">
                                {{ $medicalRecord->is_fully_vaccinated ? 'Complete' : 'Incomplete' }}
                            </span>
                        </div>

                        @if($medicalRecord->is_fully_vaccinated)
                            @if($medicalRecord->vaccine_name)
                            <div class="p-3 bg-green-50 rounded-lg">
                                <p class="font-semibold text-green-800">Vaccine:</p>
                                <p class="text-green-700">{{ $medicalRecord->vaccine_name }}</p>
                            </div>
                            @endif
                            
                            @if($medicalRecord->number_of_doses && $medicalRecord->number_of_doses !== 'N/A')
                            <div class="p-3 bg-green-50 rounded-lg">
                                <p class="font-semibold text-green-800">Number of Doses:</p>
                                <p class="text-green-700">{{ $medicalRecord->number_of_doses }}</p>
                            </div>
                            @endif
                            
                            @if($medicalRecord->vaccine_date)
                            <div class="p-3 bg-green-50 rounded-lg">
                                <p class="font-semibold text-green-800">Last Dose Date:</p>
                                <p class="text-green-700">{{ $medicalRecord->vaccine_date->format('M j, Y') }}</p>
                            </div>
                            @endif
                        @endif

                        <div class="border-t border-gray-200 pt-4 mt-2">
                            <p class="font-semibold text-gray-700 mb-3">Booster Information</p>
                            @if($medicalRecord->has_received_booster || ($medicalRecord->booster_type && $medicalRecord->booster_type !== 'None'))
                                @if($medicalRecord->number_of_boosters && $medicalRecord->number_of_boosters !== 'None')
                                <div class="p-3 bg-blue-50 rounded-lg mb-3">
                                    <p class="font-semibold text-blue-800">Number of Boosters:</p>
                                    <p class="text-blue-700">{{ $medicalRecord->number_of_boosters }}</p>
                                </div>
                                @endif
                                @if($medicalRecord->booster_type && $medicalRecord->booster_type !== 'None')
                                <div class="p-3 bg-blue-50 rounded-lg">
                                    <p class="font-semibold text-blue-800">Booster Type:</p>
                                    <p class="text-blue-700">{{ $medicalRecord->booster_type }}</p>
                                </div>
                                @endif
                            @else
                                <div class="p-3 bg-gray-50 rounded-lg text-center">
                                    <p class="text-gray-500">No booster shots recorded</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Medical Certificates Section with Image Preview --}}
        @if($medicalRecord->medical_certificate_path || ($medicalRecord->additional_documents && count($medicalRecord->additional_documents) > 0))
        <div class="medical-card bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden mb-6">
            <div class="bg-teal-600 text-white px-6 py-4">
                <h2 class="text-xl font-semibold flex items-center">
                    <i class="fas fa-certificate mr-2"></i>
                    My Medical Certificates & Documents
                </h2>
            </div>
            <div class="p-6">
                <div class="space-y-5">
                    {{-- Main Medical Certificate --}}
                    @if($medicalRecord->medical_certificate_path)
                    @php
                        $certificatePath = Storage::url($medicalRecord->medical_certificate_path);
                        $certificateExtension = pathinfo($medicalRecord->medical_certificate_path, PATHINFO_EXTENSION);
                        $isImage = in_array(strtolower($certificateExtension), ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                    @endphp
                    <div class="bg-green-50 border border-green-200 rounded-xl p-5">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
                            <div class="flex items-center space-x-3">
                                <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                                    @if($isImage)
                                        <i class="fas fa-image text-green-600 text-xl"></i>
                                    @else
                                        <i class="fas fa-file-pdf text-green-600 text-xl"></i>
                                    @endif
                                </div>
                                <div>
                                    <h3 class="font-bold text-green-800 text-lg">Medical Certificate</h3>
                                    @if($medicalRecord->medical_certificate_type)
                                        <p class="text-sm text-green-700">Type: {{ ucwords(str_replace('_', ' ', $medicalRecord->medical_certificate_type)) }}</p>
                                    @endif
                                    <div class="flex flex-wrap gap-3 mt-1">
                                        @if($medicalRecord->certificate_issue_date)
                                            <p class="text-xs text-green-600">Issued: {{ $medicalRecord->certificate_issue_date->format('M j, Y') }}</p>
                                        @endif
                                        @if($medicalRecord->certificate_expiry_date)
                                            <p class="text-xs {{ $medicalRecord->certificate_expiry_date->isPast() ? 'text-red-600' : 'text-orange-600' }}">
                                                Expires: {{ $medicalRecord->certificate_expiry_date->format('M j, Y') }}
                                            </p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <a href="{{ $certificatePath }}" target="_blank"
                               class="inline-flex items-center justify-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition text-sm">
                                <i class="fas {{ $isImage ? 'fa-eye' : 'fa-download' }} mr-2"></i>
                                {{ $isImage ? 'View Image' : 'Download PDF' }}
                            </a>
                        </div>
                        
                        {{-- Image Preview for Medical Certificate --}}
                        @if($isImage)
                        <div class="mt-3 border-t border-green-200 pt-4">
                            <p class="text-sm font-medium text-gray-700 mb-2">Preview:</p>
                            <div class="bg-white rounded-lg border border-gray-200 p-3 inline-block shadow-sm">
                                <img src="{{ $certificatePath }}" 
                                     alt="Medical Certificate" 
                                     class="max-w-full h-auto max-h-64 rounded-lg cursor-pointer hover:opacity-90 transition"
                                     onclick="openImageModal('{{ $certificatePath }}', 'Medical Certificate')">
                            </div>
                        </div>
                        @endif
                        
                        @if($medicalRecord->certificate_description)
                            <div class="mt-3 pt-3 border-t border-green-200">
                                <p class="text-sm text-gray-600"><span class="font-medium">Note:</span> {{ $medicalRecord->certificate_description }}</p>
                            </div>
                        @endif
                    </div>
                    @endif
                    
                    {{-- Additional Documents --}}
                    @if($medicalRecord->additional_documents && count($medicalRecord->additional_documents) > 0)
                    <div class="bg-purple-50 border border-purple-200 rounded-xl p-5">
                        <h3 class="font-bold text-purple-800 mb-4 flex items-center">
                            <i class="fas fa-paperclip mr-2"></i>
                            Additional Documents ({{ count($medicalRecord->additional_documents) }})
                        </h3>
                        <div class="space-y-3">
                            @foreach($medicalRecord->additional_documents as $index => $doc)
                            @php
                                $docPath = Storage::url($doc['path']);
                                $docExtension = pathinfo($doc['path'], PATHINFO_EXTENSION);
                                $isDocImage = in_array(strtolower($docExtension), ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                                $docTypeDisplay = [
                                    'laboratory' => 'Laboratory Results',
                                    'drug_test' => 'Drug Test Result',
                                    'prescription' => 'Prescription',
                                    'medical_report' => 'Medical Report',
                                    'referral' => 'Referral Letter',
                                    'xray' => 'X-Ray Result',
                                    'urinalysis' => 'Urinalysis',
                                    'blood_test' => 'Blood Test Result',
                                    'physical_exam' => 'Physical Examination',
                                    'other_doc' => 'Other Document'
                                ][$doc['type'] ?? 'other_doc'] ?? 'Document';
                            @endphp
                            <div class="bg-white rounded-lg border border-purple-200 p-4">
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                    <div class="flex items-center space-x-3">
                                        @if($isDocImage)
                                            <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                                                <i class="fas fa-image text-purple-600"></i>
                                            </div>
                                        @else
                                            <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                                                <i class="fas fa-file-alt text-purple-600"></i>
                                            </div>
                                        @endif
                                        <div>
                                            <p class="font-medium text-gray-800">{{ $doc['original_name'] ?? 'Document ' . ($index + 1) }}</p>
                                            <p class="text-xs text-purple-600">Type: {{ $docTypeDisplay }}</p>
                                            @if(isset($doc['uploaded_at']))
                                                <p class="text-xs text-gray-500">Uploaded: {{ \Carbon\Carbon::parse($doc['uploaded_at'])->format('M j, Y') }}</p>
                                            @endif
                                        </div>
                                    </div>
                                    <a href="{{ $docPath }}" target="_blank"
                                       class="inline-flex items-center justify-center px-3 py-1.5 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition text-sm">
                                        <i class="fas {{ $isDocImage ? 'fa-eye' : 'fa-download' }} mr-1"></i>
                                        {{ $isDocImage ? 'View Image' : 'Download' }}
                                    </a>
                                </div>
                                
                                {{-- Image Preview for Additional Documents --}}
                                @if($isDocImage)
                                <div class="mt-3 pt-3 border-t border-purple-200">
                                    <div class="bg-gray-50 rounded-lg border border-gray-200 p-2 inline-block">
                                        <img src="{{ $docPath }}" 
                                             alt="{{ $doc['original_name'] ?? 'Document' }}" 
                                             class="max-w-full h-auto max-h-48 rounded-lg cursor-pointer hover:opacity-90 transition"
                                             onclick="openImageModal('{{ $docPath }}', '{{ $doc['original_name'] ?? 'Document' }}')">
                                    </div>
                                </div>
                                @endif
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        @endif

        {{-- Emergency Contacts Card --}}
        <div class="medical-card bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden mb-6">
            <div class="bg-red-600 text-white px-6 py-4">
                <h2 class="text-xl font-semibold flex items-center">
                    <i class="fas fa-address-book mr-2"></i>
                    Emergency Contacts
                </h2>
            </div>
            <div class="p-6">
                @if($medicalRecord->emergency_contact_name_1 || $medicalRecord->emergency_contact_name_2)
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @if($medicalRecord->emergency_contact_name_1)
                        <div class="bg-red-50 rounded-xl p-5 border-l-4 border-red-400">
                            <div class="flex items-center mb-3">
                                <div class="w-10 h-10 bg-red-500 rounded-full flex items-center justify-center mr-3">
                                    <i class="fas fa-user text-white"></i>
                                </div>
                                <h3 class="font-bold text-red-800 text-lg">Primary Contact</h3>
                            </div>
                            <p class="text-gray-800 font-medium">{{ $medicalRecord->emergency_contact_name_1 }}</p>
                            @if($medicalRecord->emergency_contact_relationship_1)
                                <p class="text-sm text-gray-600 mt-1">Relationship: {{ ucfirst($medicalRecord->emergency_contact_relationship_1) }}</p>
                            @endif
                            @if($medicalRecord->emergency_contact_number_1)
                                <p class="mt-2">
                                    <a href="tel:{{ $medicalRecord->emergency_contact_number_1 }}" 
                                       class="text-red-600 hover:text-red-800 font-medium">
                                        <i class="fas fa-phone-alt mr-2"></i>{{ $medicalRecord->emergency_contact_number_1 }}
                                    </a>
                                </p>
                            @endif
                        </div>
                        @endif
                        
                        @if($medicalRecord->emergency_contact_name_2)
                        <div class="bg-orange-50 rounded-xl p-5 border-l-4 border-orange-400">
                            <div class="flex items-center mb-3">
                                <div class="w-10 h-10 bg-orange-500 rounded-full flex items-center justify-center mr-3">
                                    <i class="fas fa-user-friends text-white"></i>
                                </div>
                                <h3 class="font-bold text-orange-800 text-lg">Secondary Contact</h3>
                            </div>
                            <p class="text-gray-800 font-medium">{{ $medicalRecord->emergency_contact_name_2 }}</p>
                            @if($medicalRecord->emergency_contact_relationship_2)
                                <p class="text-sm text-gray-600 mt-1">Relationship: {{ ucfirst($medicalRecord->emergency_contact_relationship_2) }}</p>
                            @endif
                            @if($medicalRecord->emergency_contact_number_2)
                                <p class="mt-2">
                                    <a href="tel:{{ $medicalRecord->emergency_contact_number_2 }}" 
                                       class="text-orange-600 hover:text-orange-800 font-medium">
                                        <i class="fas fa-phone-alt mr-2"></i>{{ $medicalRecord->emergency_contact_number_2 }}
                                    </a>
                                </p>
                            @endif
                        </div>
                        @endif
                    </div>
                @else
                    <div class="text-center py-8">
                        <i class="fas fa-info-circle text-gray-400 text-5xl mb-3"></i>
                        <p class="text-gray-500">No emergency contacts added yet.</p>
                        <a href="{{ route('student.medical-records.edit', $medicalRecord) }}" 
                           class="inline-block mt-3 text-blue-600 hover:text-blue-700">
                            Add emergency contacts now
                        </a>
                    </div>
                @endif
            </div>
        </div>

        {{-- Record Information Footer --}}
        <div class="bg-gray-50 rounded-xl p-6 border border-gray-200">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm text-gray-600">
                <div>
                    <p><strong>Record Created:</strong> {{ $medicalRecord->created_at->format('F j, Y \a\t g:i A') }}</p>
                </div>
                @if($medicalRecord->updated_at != $medicalRecord->created_at)
                <div>
                    <p><strong>Last Updated:</strong> {{ $medicalRecord->updated_at->format('F j, Y \a\t g:i A') }}</p>
                </div>
                @endif
            </div>
            <div class="mt-4 pt-4 border-t border-gray-200">
                <div class="flex justify-between items-center mb-2">
                    <span class="text-sm font-medium text-gray-700">Record Completion</span>
                    <span class="text-sm font-medium text-gray-700">{{ $medicalRecord->getCompletenessPercentage() }}%</span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-2.5">
                    <div class="bg-blue-600 h-2.5 rounded-full" style="width: {{ $medicalRecord->getCompletenessPercentage() }}%"></div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Image Modal for Full-Screen Preview --}}
<div id="imageModal" class="fixed inset-0 bg-black bg-opacity-90 z-50 hidden items-center justify-center" onclick="closeImageModal()">
    <div class="relative max-w-5xl max-h-screen p-4" onclick="event.stopPropagation()">
        <button onclick="closeImageModal()" 
                class="absolute -top-12 right-0 text-white hover:text-gray-300 text-2xl focus:outline-none">
            <i class="fas fa-times-circle text-2xl"></i>
        </button>
        <img id="modalImage" src="" alt="Document Preview" class="max-w-full max-h-[85vh] rounded-lg shadow-2xl mx-auto">
        <p id="modalCaption" class="text-white text-center mt-4 text-sm"></p>
    </div>
</div>

<style>
    .medical-card {
        transition: all 0.3s ease;
    }
    
    @media (min-width: 640px) {
        .medical-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 5px 10px -5px rgba(0, 0, 0, 0.04);
        }
    }
    
    .gradient-bg {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    
    /* Mobile-specific styles */
    @media (max-width: 640px) {
        .medical-card {
            margin-left: -1rem;
            margin-right: -1rem;
            border-radius: 0;
            border-left: none;
            border-right: none;
        }
        
        .medical-card:hover {
            transform: none;
        }
        
        input, select, textarea {
            font-size: 16px;
        }
    }
    
    /* Image Modal Animation */
    #imageModal {
        transition: all 0.3s ease;
    }
    
    #imageModal img {
        animation: zoomIn 0.3s ease;
    }
    
    @keyframes zoomIn {
        from {
            transform: scale(0.95);
            opacity: 0;
        }
        to {
            transform: scale(1);
            opacity: 1;
        }
    }
    
    /* Image hover effect */
    .cursor-pointer {
        cursor: pointer;
        transition: opacity 0.2s ease;
    }
    
    .cursor-pointer:hover {
        opacity: 0.9;
    }
</style>

<script>
    // Image Modal Functions
    function openImageModal(imageUrl, caption) {
        const modal = document.getElementById('imageModal');
        const modalImage = document.getElementById('modalImage');
        const modalCaption = document.getElementById('modalCaption');
        
        modalImage.src = imageUrl;
        modalCaption.textContent = caption || 'Document Preview';
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        
        // Prevent body scroll when modal is open
        document.body.style.overflow = 'hidden';
    }
    
    function closeImageModal() {
        const modal = document.getElementById('imageModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        
        // Restore body scroll
        document.body.style.overflow = '';
    }
    
    // Close modal with Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeImageModal();
        }
    });
    
    // Close modal when clicking outside the image (on the overlay)
    document.getElementById('imageModal')?.addEventListener('click', function(e) {
        if (e.target === this) {
            closeImageModal();
        }
    });
</script>
@endsection