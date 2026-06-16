<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Storage;

class MedicalRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'created_by',
        'is_auto_created',
        'blood_type',
        'height',
        'weight',
        'allergies',
        'past_illnesses',
        'has_been_pregnant',
        'has_undergone_surgery',
        'surgery_details',
        'is_taking_maintenance_drugs',
        'maintenance_drugs_specify',
        'has_been_hospitalized_6_months',
        'hospitalization_details_6_months',
        'is_pwd',
        'pwd_id',
        'pwd_reason',
        'pwd_disability_details',
        'notes_health_problems',
        'family_history_details',
        'is_fully_vaccinated',
        'vaccine_type',
        'vaccine_name',
        'other_vaccine_type',
        'vaccine_date',
        'number_of_doses',
        'has_received_booster',
        'number_of_boosters',
        'booster_type',
        'emergency_contact_name_1',
        'emergency_contact_number_1',
        'emergency_contact_relationship_1',
        'emergency_contact_name_2',
        'emergency_contact_number_2',
        'emergency_contact_relationship_2',
        // Medical certificate fields
        'medical_certificate_path',
        'medical_certificate_type',
        'certificate_issue_date',
        'certificate_expiry_date',
        'certificate_description',
        'additional_documents',
    ];

    protected $casts = [
        'has_been_pregnant' => 'boolean',
        'has_undergone_surgery' => 'boolean',
        'is_taking_maintenance_drugs' => 'boolean',
        'has_been_hospitalized_6_months' => 'boolean',
        'is_pwd' => 'boolean',
        'is_fully_vaccinated' => 'boolean',
        'has_received_booster' => 'boolean',
        'is_auto_created' => 'boolean',
        'height' => 'decimal:2',
        'weight' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'vaccine_date' => 'date',
        // Medical certificate casts
        'certificate_issue_date' => 'date',
        'certificate_expiry_date' => 'date',
        'additional_documents' => 'array',
    ];

    protected $dates = [
        'created_at',
        'updated_at',
        'vaccine_date',
        'certificate_issue_date',
        'certificate_expiry_date',
    ];

    protected $appends = [
        'patient_name',
        'creator_name',
        'formatted_created_date',
        'formatted_updated_date',
        'emergency_contacts',
        'patient_age',
        'medical_certificate_url',
        'certificate_expiry_status',
        'certificate_expiry_color',
        'additional_documents_urls',
        'has_certificates',
        'all_documents',
    ];

    // ============= RELATIONSHIPS =============

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // ============= ACCESSORS & MUTATORS =============

    public function getPatientNameAttribute(): string
    {
        return $this->user ? $this->user->full_name : 'Unknown Patient';
    }

    public function getCreatorNameAttribute(): string
    {
        return $this->createdBy ? $this->createdBy->full_name : 'System';
    }

    public function getEmergencyContactsAttribute(): array
    {
        $contacts = [];
        
        if ($this->emergency_contact_name_1 && $this->emergency_contact_number_1) {
            $contacts['primary'] = [
                'name' => $this->emergency_contact_name_1,
                'number' => $this->emergency_contact_number_1,
                'relationship' => $this->emergency_contact_relationship_1,
            ];
        }
        
        if ($this->emergency_contact_name_2 && $this->emergency_contact_number_2) {
            $contacts['secondary'] = [
                'name' => $this->emergency_contact_name_2,
                'number' => $this->emergency_contact_number_2,
                'relationship' => $this->emergency_contact_relationship_2,
            ];
        }
        
        return $contacts;
    }

    public function getFormattedCreatedDateAttribute(): string
    {
        return $this->created_at ? $this->created_at->format('M j, Y h:i A') : 'N/A';
    }

    public function getFormattedUpdatedDateAttribute(): string
    {
        return $this->updated_at ? $this->updated_at->format('M j, Y h:i A') : 'N/A';
    }

    public function getPatientAgeAttribute(): ?int
    {
        return $this->user && $this->user->date_of_birth 
            ? Carbon::parse($this->user->date_of_birth)->age 
            : null;
    }

    // ============= MEDICAL CERTIFICATE ACCESSORS =============

    /**
     * Get medical certificate URL
     */
    public function getMedicalCertificateUrlAttribute(): ?string
    {
        if ($this->medical_certificate_path) {
            return Storage::url($this->medical_certificate_path);
        }
        return null;
    }

    /**
     * Check if file is an image based on extension
     */
    public function isMedicalCertificateImage(): bool
    {
        if (!$this->medical_certificate_path) {
            return false;
        }
        $extension = pathinfo($this->medical_certificate_path, PATHINFO_EXTENSION);
        return in_array(strtolower($extension), ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp']);
    }

    /**
     * Get medical certificate file extension
     */
    public function getMedicalCertificateExtension(): ?string
    {
        if (!$this->medical_certificate_path) {
            return null;
        }
        return strtolower(pathinfo($this->medical_certificate_path, PATHINFO_EXTENSION));
    }

    /**
     * Get additional documents with URLs and image info
     */
    public function getAdditionalDocumentsUrlsAttribute(): \Illuminate\Support\Collection
    {
        if ($this->additional_documents) {
            return collect($this->additional_documents)->map(function ($doc) {
                if (isset($doc['path'])) {
                    $doc['url'] = Storage::url($doc['path']);
                    $extension = pathinfo($doc['path'], PATHINFO_EXTENSION);
                    $doc['is_image'] = in_array(strtolower($extension), ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp']);
                    $doc['extension'] = strtolower($extension);
                    $doc['file_name'] = $doc['original_name'] ?? basename($doc['path']);
                    $doc['type_display'] = $this->getDocumentTypeDisplay($doc['type'] ?? 'other_doc');
                }
                return $doc;
            });
        }
        return collect([]);
    }

    /**
     * Get document type display name
     */
    public function getDocumentTypeDisplay(string $type): string
    {
        $types = [
            'laboratory' => 'Laboratory Results',
            'drug_test' => 'Drug Test Result',
            'prescription' => 'Prescription',
            'medical_report' => 'Medical Report',
            'referral' => 'Referral Letter',
            'xray' => 'X-Ray Result',
            'urinalysis' => 'Urinalysis',
            'blood_test' => 'Blood Test Result',
            'physical_exam' => 'Physical Examination',
            'other_doc' => 'Other Document',
        ];
        
        return $types[$type] ?? 'Document';
    }

    /**
     * Get certificate type display name
     */
    public function getCertificateTypeDisplay(): string
    {
        $types = [
            'fitness_to_study' => 'Fitness to Study',
            'medical_clearance' => 'Medical Clearance',
            'vaccination_certificate' => 'Vaccination Certificate',
            'laboratory_results' => 'Laboratory Results',
            'medical_history' => 'Medical History Document',
            'other' => 'Other Medical Document',
        ];
        
        return $types[$this->medical_certificate_type] ?? 'Medical Certificate';
    }

    /**
     * Check if certificate is expired
     */
    public function isCertificateExpired(): bool
    {
        if ($this->certificate_expiry_date) {
            return $this->certificate_expiry_date->isPast();
        }
        return false;
    }

    /**
     * Get certificate expiry status
     */
    public function getCertificateExpiryStatusAttribute(): string
    {
        if (!$this->certificate_expiry_date) {
            return 'no_expiry';
        }
        
        if ($this->certificate_expiry_date->isPast()) {
            return 'expired';
        }
        
        if ($this->certificate_expiry_date->diffInDays(now()) <= 30) {
            return 'expiring_soon';
        }
        
        return 'valid';
    }

    /**
     * Get certificate expiry color class
     */
    public function getCertificateExpiryColorAttribute(): string
    {
        return match($this->getCertificateExpiryStatusAttribute()) {
            'expired' => 'text-red-600 bg-red-100',
            'expiring_soon' => 'text-orange-600 bg-orange-100',
            'valid' => 'text-green-600 bg-green-100',
            default => 'text-gray-600 bg-gray-100',
        };
    }

    /**
     * Check if medical record has any certificates
     */
    public function getHasCertificatesAttribute(): bool
    {
        return !empty($this->medical_certificate_path) || 
               ($this->additional_documents && count($this->additional_documents) > 0);
    }

    /**
     * Get all documents (main certificate + additional) as a collection
     */
    public function getAllDocumentsAttribute(): \Illuminate\Support\Collection
    {
        $documents = collect();
        
        if ($this->medical_certificate_path) {
            $documents->push([
                'type' => 'certificate',
                'certificate_type' => $this->medical_certificate_type,
                'certificate_type_display' => $this->getCertificateTypeDisplay(),
                'path' => $this->medical_certificate_path,
                'url' => $this->medical_certificate_url,
                'is_image' => $this->isMedicalCertificateImage(),
                'extension' => $this->getMedicalCertificateExtension(),
                'issue_date' => $this->certificate_issue_date,
                'expiry_date' => $this->certificate_expiry_date,
                'expiry_status' => $this->certificate_expiry_status,
                'expiry_color' => $this->certificate_expiry_color,
                'description' => $this->certificate_description,
                'is_main' => true,
            ]);
        }
        
        if ($this->additional_documents) {
            foreach ($this->additional_documents as $doc) {
                $extension = pathinfo($doc['path'], PATHINFO_EXTENSION);
                $documents->push([
                    'type' => 'additional',
                    'document_type' => $doc['type'] ?? 'other_doc',
                    'document_type_display' => $this->getDocumentTypeDisplay($doc['type'] ?? 'other_doc'),
                    'path' => $doc['path'],
                    'url' => Storage::url($doc['path']),
                    'original_name' => $doc['original_name'] ?? null,
                    'uploaded_at' => isset($doc['uploaded_at']) ? Carbon::parse($doc['uploaded_at']) : null,
                    'is_image' => in_array(strtolower($extension), ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp']),
                    'extension' => strtolower($extension),
                    'is_main' => false,
                ]);
            }
        }
        
        return $documents;
    }

    // ============= HELPER METHODS FOR ENUM FIELDS =============
    
    /**
     * Get number of doses as a clean display value
     */
    public function getNumberOfDosesDisplayAttribute(): ?string
    {
        if (!$this->number_of_doses || $this->number_of_doses === 'N/A') {
            return null;
        }
        return $this->number_of_doses;
    }

    /**
     * Get number of boosters as a clean display value
     */
    public function getNumberOfBoostersDisplayAttribute(): ?string
    {
        if (!$this->number_of_boosters || $this->number_of_boosters === 'None') {
            return null;
        }
        return $this->number_of_boosters;
    }

    /**
     * Check if actually has booster data (regardless of boolean flag)
     */
    public function hasBoosterData(): bool
    {
        return !empty($this->booster_type) || 
               ($this->number_of_boosters && $this->number_of_boosters !== 'None');
    }

    // ============= BMI CALCULATIONS =============

    public function calculateBMI(): ?float
    {
        if (!$this->height || !$this->weight || $this->height <= 0 || $this->weight <= 0) {
            return null;
        }
        
        $heightInMeters = $this->height / 100;
        return round($this->weight / ($heightInMeters ** 2), 2);
    }

    public function getBMICategory(): ?string
    {
        $bmi = $this->calculateBMI();
        
        if ($bmi === null) {
            return null;
        }

        if ($bmi < 18.5) {
            return 'Underweight';
        } elseif ($bmi < 25) {
            return 'Normal weight';
        } elseif ($bmi < 30) {
            return 'Overweight';
        } else {
            return 'Obese';
        }
    }

    public function getBMIStatusColor(): string
    {
        $category = $this->getBMICategory();
        
        return match($category) {
            'Underweight' => 'text-blue-600',
            'Normal weight' => 'text-green-600',
            'Overweight' => 'text-yellow-600',
            'Obese' => 'text-red-600',
            default => 'text-gray-600'
        };
    }

    // ============= HEALTH STATUS METHODS =============

    public function hasHighRiskConditions(): bool
    {
        return $this->has_been_hospitalized_6_months ||
               $this->is_taking_maintenance_drugs ||
               $this->is_pwd ||
               !empty($this->allergies) ||
               $this->getBMICategory() === 'Obese';
    }

    public function getHealthRisks(): array
    {
        $risks = [];
        
        if ($this->has_been_hospitalized_6_months) {
            $risks[] = 'Recent hospitalization';
        }
        
        if ($this->is_taking_maintenance_drugs) {
            $risks[] = 'On maintenance medication';
        }
        
        if ($this->is_pwd) {
            $risks[] = 'Person with disability';
        }
        
        if (!empty($this->allergies)) {
            $risks[] = 'Has allergies';
        }
        
        if ($this->getBMICategory() === 'Obese') {
            $risks[] = 'Obesity (BMI > 30)';
        }
        
        if ($this->getBMICategory() === 'Underweight') {
            $risks[] = 'Underweight (BMI < 18.5)';
        }
        
        return $risks;
    }

    public function getHealthRiskIndicators(): array
    {
        $indicators = [];
        
        if ($this->has_been_hospitalized_6_months) {
            $indicators[] = [
                'type' => 'warning',
                'description' => 'Recently hospitalized within 6 months',
                'details' => $this->hospitalization_details_6_months
            ];
        }
        
        if ($this->is_taking_maintenance_drugs) {
            $indicators[] = [
                'type' => 'info',
                'description' => 'Currently on maintenance medication',
                'details' => $this->maintenance_drugs_specify
            ];
        }
        
        if ($this->getBMICategory() === 'Obese') {
            $indicators[] = [
                'type' => 'warning',
                'description' => 'BMI indicates obesity (≥30)',
                'details' => 'BMI: ' . $this->calculateBMI()
            ];
        }
        
        if ($this->getBMICategory() === 'Underweight') {
            $indicators[] = [
                'type' => 'warning',
                'description' => 'BMI indicates underweight (<18.5)',
                'details' => 'BMI: ' . $this->calculateBMI()
            ];
        }
        
        return $indicators;
    }

    public function canBeEditedBy($user): bool
    {
        if ($user->role === 'student' && $this->user_id === $user->id) {
            return true;
        }
        
        if (in_array($user->role, ['nurse', 'dean'])) {
            return true;
        }
        
        return false;
    }

    public function getVaccinationStatus(): array
    {
        return [
            'is_vaccinated' => $this->is_fully_vaccinated,
            'vaccine_type' => $this->vaccine_type ?? $this->vaccine_name,
            'other_vaccine' => $this->other_vaccine_type,
            'doses' => $this->number_of_doses,
            'has_booster' => $this->has_received_booster || $this->hasBoosterData(),
            'booster_type' => $this->booster_type,
            'booster_count' => $this->number_of_boosters,
            'vaccine_date' => $this->vaccine_date,
        ];
    }

    // ============= QUERY SCOPES =============

    public function scopeHighRisk(Builder $query): Builder
    {
        return $query->where(function ($q) {
            $q->where('has_been_hospitalized_6_months', true)
              ->orWhere('is_taking_maintenance_drugs', true)
              ->orWhere('is_pwd', true)
              ->orWhereNotNull('allergies');
        });
    }

    public function scopeByBloodType(Builder $query, string $bloodType): Builder
    {
        return $query->where('blood_type', $bloodType);
    }

    public function scopeVaccinated(Builder $query): Builder
    {
        return $query->where('is_fully_vaccinated', true);
    }

    public function scopeWithBooster(Builder $query): Builder
    {
        return $query->where(function($q) {
            $q->where('has_received_booster', true)
              ->orWhereNotNull('booster_type')
              ->orWhere(function($subQ) {
                  $subQ->whereNotNull('number_of_boosters')
                       ->where('number_of_boosters', '!=', 'None');
              });
        });
    }

    public function scopeCreatedBetween(Builder $query, Carbon $startDate, Carbon $endDate): Builder
    {
        return $query->whereBetween('created_at', [$startDate, $endDate]);
    }

    /**
     * Scope for records with certificates
     */
    public function scopeWithCertificates(Builder $query): Builder
    {
        return $query->whereNotNull('medical_certificate_path')
                     ->orWhereNotNull('additional_documents');
    }

    /**
     * Scope for records with expired certificates
     */
    public function scopeWithExpiredCertificates(Builder $query): Builder
    {
        return $query->whereNotNull('certificate_expiry_date')
                     ->where('certificate_expiry_date', '<', now());
    }

    /**
     * Scope for records with certificates expiring soon
     */
    public function scopeWithExpiringCertificates(Builder $query): Builder
    {
        return $query->whereNotNull('certificate_expiry_date')
                     ->whereBetween('certificate_expiry_date', [now(), now()->addDays(30)]);
    }

    // ============= VALIDATION METHODS =============

    public function isComplete(): bool
    {
        $requiredFields = [
            'blood_type',
            'height',
            'weight',
            'emergency_contact_name_1',
            'emergency_contact_number_1',
            'emergency_contact_relationship_1',
        ];
        
        foreach ($requiredFields as $field) {
            if (empty($this->{$field})) {
                return false;
            }
        }
        
        return true;
    }

    public function getMissingFields(): array
    {
        $requiredFields = [
            'blood_type' => 'Blood Type',
            'height' => 'Height',
            'weight' => 'Weight',
            'emergency_contact_name_1' => 'Primary Emergency Contact Name',
            'emergency_contact_number_1' => 'Primary Emergency Contact Number',
            'emergency_contact_relationship_1' => 'Primary Emergency Contact Relationship',
        ];
        
        $missing = [];
        
        foreach ($requiredFields as $field => $label) {
            if (empty($this->{$field})) {
                $missing[] = $label;
            }
        }
        
        return $missing;
    }

    // ============= HELPER METHODS =============

    public function needsReview(): bool
    {
        return $this->updated_at && $this->updated_at->diffInMonths(now()) >= 6;
    }

    public function getCompletenessPercentage(): int
    {
        $totalFields = [
            'blood_type',
            'height',
            'weight',
            'allergies',
            'surgery_details',
            'maintenance_drugs_specify',
            'hospitalization_details_6_months',
            'pwd_disability_details',
            'notes_health_problems',
            'vaccine_type',
            'emergency_contact_name_1',
            'emergency_contact_number_1',
            'emergency_contact_relationship_1',
            'emergency_contact_name_2',
            'emergency_contact_number_2',
            'emergency_contact_relationship_2',
        ];
        
        $completedFields = 0;
        
        foreach ($totalFields as $field) {
            if (!empty($this->{$field})) {
                $completedFields++;
            }
        }
        
        return round(($completedFields / count($totalFields)) * 100);
    }

    public function getHealthSummary(): array
    {
        $summary = [
            'conditions' => [],
            'medications' => [],
            'allergies' => [],
            'disabilities' => [],
            'vaccination' => $this->getVaccinationStatus(),
            'certificates' => [
                'has_main_certificate' => !empty($this->medical_certificate_path),
                'has_additional_documents' => !empty($this->additional_documents),
                'main_certificate_type' => $this->medical_certificate_type,
                'main_certificate_type_display' => $this->getCertificateTypeDisplay(),
                'certificate_expiry_status' => $this->certificate_expiry_status,
                'certificate_expiry_color' => $this->certificate_expiry_color,
                'total_documents' => ($this->medical_certificate_path ? 1 : 0) + ($this->additional_documents ? count($this->additional_documents) : 0),
            ],
            'bmi_info' => [
                'bmi' => $this->calculateBMI(),
                'category' => $this->getBMICategory(),
                'status_color' => $this->getBMIStatusColor(),
            ],
            'risk_level' => $this->hasHighRiskConditions() ? 'High' : 'Normal',
            'completeness' => $this->getCompletenessPercentage(),
            'emergency_contacts' => $this->emergency_contacts,
        ];
        
        if ($this->has_undergone_surgery && $this->surgery_details) {
            $summary['conditions'][] = 'Surgical History: ' . $this->surgery_details;
        }
        
        if ($this->has_been_hospitalized_6_months && $this->hospitalization_details_6_months) {
            $summary['conditions'][] = 'Recent Hospitalization: ' . $this->hospitalization_details_6_months;
        }
        
        if ($this->has_been_pregnant) {
            $summary['conditions'][] = 'Pregnancy History';
        }
        
        if ($this->is_taking_maintenance_drugs && $this->maintenance_drugs_specify) {
            $summary['medications'][] = $this->maintenance_drugs_specify;
        }
        
        if ($this->allergies) {
            $summary['allergies'] = explode(',', $this->allergies);
            $summary['allergies'] = array_map('trim', $summary['allergies']);
        }
        
        if ($this->is_pwd && ($this->pwd_disability_details || $this->pwd_reason)) {
            $summary['disabilities'][] = $this->pwd_disability_details ?: $this->pwd_reason;
        }
        
        return $summary;
    }

    // ============= STATIC METHODS =============

    public static function getBloodTypeOptions(): array
    {
        return [
            'A+' => 'A+',
            'A-' => 'A-',
            'B+' => 'B+',
            'B-' => 'B-',
            'AB+' => 'AB+',
            'AB-' => 'AB-',
            'O+' => 'O+',
            'O-' => 'O-',
        ];
    }

    public static function getVaccineTypeOptions(): array
    {
        return [
            'Pfizer-BioNTech' => 'Pfizer-BioNTech',
            'Moderna' => 'Moderna',
            'AstraZeneca' => 'AstraZeneca',
            'Johnson & Johnson' => 'Johnson & Johnson',
            'Sinopharm' => 'Sinopharm',
            'Sinovac' => 'Sinovac',
            'COVAXIN' => 'COVAXIN',
            'Covovax' => 'Covovax',
            'Sputnik V' => 'Sputnik V',
            'Other' => 'Other',
        ];
    }

    public static function getCertificateTypeOptions(): array
    {
        return [
            'fitness_to_study' => 'Fitness to Study',
            'medical_clearance' => 'Medical Clearance',
            'vaccination_certificate' => 'Vaccination Certificate',
            'laboratory_results' => 'Laboratory Results',
            'medical_history' => 'Medical History Document',
            'other' => 'Other Medical Document',
        ];
    }

    public static function getDocumentTypeOptions(): array
    {
        return [
            'laboratory' => 'Laboratory Results',
            'drug_test' => 'Drug Test Result',
            'prescription' => 'Prescription',
            'medical_report' => 'Medical Report',
            'referral' => 'Referral Letter',
            'xray' => 'X-Ray Result',
            'urinalysis' => 'Urinalysis',
            'blood_test' => 'Blood Test Result',
            'physical_exam' => 'Physical Examination',
            'other_doc' => 'Other Document',
        ];
    }

    public static function getEmergencyRelationshipOptions(): array
    {
        return [
            'parent' => 'Parent',
            'mother' => 'Mother',
            'father' => 'Father',
            'spouse' => 'Spouse',
            'sibling' => 'Sibling',
            'child' => 'Child',
            'guardian' => 'Guardian',
            'friend' => 'Friend',
            'other' => 'Other Relative',
        ];
    }

    public static function getStatistics(): array
    {
        $total = self::count();
        $vaccinated = self::where('is_fully_vaccinated', true)->count();
        $highRisk = self::highRisk()->count();
        $needsReview = self::where('updated_at', '<', now()->subMonths(6))->count();
        $withCertificates = self::withCertificates()->count();
        $expiredCertificates = self::withExpiredCertificates()->count();
        
        return [
            'total_records' => $total,
            'vaccinated_count' => $vaccinated,
            'vaccination_rate' => $total > 0 ? round(($vaccinated / $total) * 100, 1) : 0,
            'high_risk_count' => $highRisk,
            'high_risk_rate' => $total > 0 ? round(($highRisk / $total) * 100, 1) : 0,
            'needs_review_count' => $needsReview,
            'needs_review_rate' => $total > 0 ? round(($needsReview / $total) * 100, 1) : 0,
            'with_certificates' => $withCertificates,
            'expired_certificates' => $expiredCertificates,
        ];
    }

    public static function getBloodTypeDistribution(): array
    {
        return self::selectRaw('blood_type, COUNT(*) as count')
            ->whereNotNull('blood_type')
            ->groupBy('blood_type')
            ->orderBy('count', 'desc')
            ->pluck('count', 'blood_type')
            ->toArray();
    }

    public static function getVaccinationStats(): array
    {
        $vaccineTypes = self::selectRaw('
                COALESCE(vaccine_type, vaccine_name) as vaccine_name, 
                COUNT(*) as count
            ')
            ->where('is_fully_vaccinated', true)
            ->whereNotNull(\DB::raw('COALESCE(vaccine_type, vaccine_name)'))
            ->groupBy(\DB::raw('COALESCE(vaccine_type, vaccine_name)'))
            ->orderBy('count', 'desc')
            ->pluck('count', 'vaccine_name')
            ->toArray();
            
        $boosterStats = [
            'with_booster' => self::where(function($q) {
                $q->where('has_received_booster', true)
                  ->orWhereNotNull('booster_type')
                  ->orWhere(function($subQ) {
                      $subQ->whereNotNull('number_of_boosters')
                           ->where('number_of_boosters', '!=', 'None');
                  });
            })->count(),
            'without_booster' => self::where('is_fully_vaccinated', true)
                ->where('has_received_booster', false)
                ->whereNull('booster_type')
                ->where(function($q) {
                    $q->whereNull('number_of_boosters')
                      ->orWhere('number_of_boosters', 'None');
                })
                ->count(),
        ];
        
        return [
            'vaccine_types' => $vaccineTypes,
            'booster_stats' => $boosterStats,
        ];
    }

    // ============= BOOT METHOD FOR FILE CLEANUP =============

    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($medicalRecord) {
            // Delete main certificate file
            if ($medicalRecord->medical_certificate_path) {
                Storage::disk('public')->delete($medicalRecord->medical_certificate_path);
            }
            
            // Delete additional document files
            if ($medicalRecord->additional_documents) {
                foreach ($medicalRecord->additional_documents as $doc) {
                    if (isset($doc['path'])) {
                        Storage::disk('public')->delete($doc['path']);
                    }
                }
            }
        });
    }
}