<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    /**
     * Display the user's profile.
     */
    public function showProfile()
    {
        $user = auth()->user();
        return view('profile.show', compact('user'));
    }

    /**
     * Update the user's profile.
     */
    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'student_id' => ['required', 'string', 'max:50', Rule::unique('users')->ignore($user->id)],
            'phone' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date|before:today',
            'gender' => 'nullable|in:male,female',
            'address' => 'nullable|string|max:500',
        ], [
            'student_id.required' => 'Student ID is required.',
            'student_id.unique' => 'This Student ID is already taken.',
        ]);

        $user->update($validated);

        return back()->with('success', 'Profile updated successfully.');
    }

    /**
     * Update student's profile (for student-specific fields).
     */
    public function updateStudentProfile(Request $request)
    {
        $user = auth()->user();

        // Only students can update these fields
        if (!$user->isStudent()) {
            return back()->with('error', 'Only students can update academic information.');
        }

        $validated = $request->validate([
            'course' => 'nullable|in:BSIT,BSBA-MM,BSBA-FM,BSED,BEED',
            'year_level' => 'nullable|in:1st year,2nd year,3rd year,4th year',
            'section' => 'nullable|string|max:10',
            'academic_year' => 'nullable|integer|min:2000|max:' . (date('Y') + 1),
        ]);

        $user->update($validated);

        return back()->with('success', 'Academic information updated successfully.');
    }

    /**
     * Update the user's password.
     */
    public function updatePassword(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'new_password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user->update([
            'password' => Hash::make($validated['new_password']),
            'must_change_password' => false,
            'password_changed_at' => now(),
        ]);

        return back()->with('success', 'Password updated successfully.');
    }

    /**
     * Force password change (for first login or admin reset).
     */
    public function forcePasswordChange(Request $request)
    {
        $user = auth()->user();

        // Check if user must change password
        if (!$user->must_change_password) {
            return redirect()->route('dashboard');
        }

        $validated = $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user->update([
            'password' => Hash::make($validated['password']),
            'must_change_password' => false,
            'password_changed_at' => now(),
        ]);

        return redirect()->route('dashboard')->with('success', 'Password set successfully. You can now access your dashboard.');
    }

    /**
     * Show password change form for forced password change.
     */
    public function showForcePasswordChange()
    {
        $user = auth()->user();

        if (!$user->must_change_password) {
            return redirect()->route('dashboard');
        }

        return view('auth.force-password-change');
    }

    /**
     * Update the user's avatar.
     */
    public function updateAvatar(Request $request)
    {
        $request->validate([
            'avatar' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $user = auth()->user();

        // Delete old avatar if exists
        if ($user->avatar) {
            Storage::disk('public')->delete($user->avatar);
        }

        // Store new avatar
        $path = $request->file('avatar')->store('avatars', 'public');
        $user->update(['avatar' => $path]);

        return back()->with('success', 'Avatar updated successfully.');
    }

    /**
     * Delete the user's avatar.
     */
    public function deleteAvatar()
    {
        $user = auth()->user();

        if ($user->avatar) {
            Storage::disk('public')->delete($user->avatar);
            $user->update(['avatar' => null]);
        }

        return back()->with('success', 'Avatar removed successfully.');
    }

    /**
     * Search users for various purposes.
     */
    public function searchUsers(Request $request)
    {
        $query = $request->input('q', '');
        $role = $request->input('role', '');
        
        $users = User::when($query, function ($q) use ($query) {
                $q->where(function ($subQ) use ($query) {
                    $subQ->where('first_name', 'like', "%{$query}%")
                         ->orWhere('last_name', 'like', "%{$query}%")
                         ->orWhere('email', 'like', "%{$query}%")
                         ->orWhere('student_id', 'like', "%{$query}%");
                });
            })
            ->when($role, function ($q) use ($role) {
                $q->where('role', $role);
            })
            ->limit(10)
            ->get(['id', 'first_name', 'last_name', 'email', 'student_id', 'role', 'course', 'year_level']);

        return response()->json(['users' => $users]);
    }

    /**
     * Show activity log for user.
     */
    public function activityLog()
    {
        $user = auth()->user();
        return view('activity.log', compact('user'));
    }

    /**
     * Update user's online status.
     */
    public function updateOnlineStatus(Request $request)
    {
        $user = auth()->user();
        $status = $request->input('is_online', true);

        $user->updateOnlineStatus($status);

        return response()->json([
            'success' => true,
            'is_online' => $user->is_online,
            'last_seen_at' => $user->last_seen_at,
        ]);
    }

    /**
     * Get user's profile data for editing.
     */
    public function getProfileData()
    {
        $user = auth()->user();
        
        return response()->json([
            'success' => true,
            'profile' => $user->getProfileData(),
        ]);
    }

    /**
     * Update multiple profile fields at once.
     */
    public function updateProfileFields(Request $request)
    {
        $user = auth()->user();
        
        $validated = $request->validate([
            'first_name' => 'sometimes|required|string|max:255',
            'last_name' => 'sometimes|required|string|max:255',
            'email' => ['sometimes', 'required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'phone' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date|before:today',
            'gender' => 'nullable|in:male,female',
            'address' => 'nullable|string|max:500',
            'course' => 'nullable|in:BSIT,BSBA-MM,BSBA-FM,BSED,BEED',
            'year_level' => 'nullable|in:1st year,2nd year,3rd year,4th year',
            'section' => 'nullable|string|max:10',
        ]);

        // Only update the fields that were provided
        $user->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Profile updated successfully.',
            'user' => $user->fresh()->getProfileData(),
        ]);
    }

    /**
     * Validate profile data before updating.
     */
    public function validateProfileData(Request $request)
    {
        $user = auth()->user();
        
        $validator = Validator::make($request->all(), [
            'first_name' => 'sometimes|required|string|max:255',
            'last_name' => 'sometimes|required|string|max:255',
            'email' => ['sometimes', 'required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'phone' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date|before:today',
            'gender' => 'nullable|in:male,female',
            'address' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        return response()->json([
            'success' => true,
            'message' => 'Validation passed.',
        ]);
    }

    /**
     * Show profile edit page.
     */
    public function editProfile()
    {
        $user = auth()->user();
        return view('profile.edit', compact('user'));
    }

    /**
     * Show student profile edit page with academic fields.
     */
    public function editStudentProfile()
    {
        $user = auth()->user();
        
        if (!$user->isStudent()) {
            return redirect()->route('profile.edit')->with('error', 'Only students can edit academic information.');
        }

        return view('profile.student-edit', compact('user'));
    }

    /**
     * Bulk update user profiles (admin only).
     */
    public function bulkUpdate(Request $request)
    {
        $request->validate([
            'users' => 'required|array',
            'users.*.id' => 'required|exists:users,id',
            'field' => 'required|in:course,year_level,section,academic_year,department',
            'value' => 'required',
        ]);

        $field = $request->input('field');
        $value = $request->input('value');
        $userIds = array_column($request->input('users'), 'id');

        // Validate field-specific rules
        $validationRules = [
            'course' => 'in:BSIT,BSBA-MM,BSBA-FM,BSED,BEED',
            'year_level' => 'in:1st year,2nd year,3rd year,4th year',
            'section' => 'string|max:10',
            'academic_year' => 'integer|min:2000|max:' . (date('Y') + 1),
            'department' => 'in:BSIT,BSBA,EDUC',
        ];

        if (isset($validationRules[$field])) {
            $validator = Validator::make(['value' => $value], ['value' => $validationRules[$field]]);
            
            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors(),
                ], 422);
            }
        }

        $updatedCount = User::whereIn('id', $userIds)
            ->update([$field => $value]);

        return response()->json([
            'success' => true,
            'message' => "Updated {$updatedCount} user(s) successfully.",
            'updated_count' => $updatedCount,
        ]);
    }

    /**
     * Get user statistics.
     */
    public function getUserStats()
    {
        $user = auth()->user();
        
        $stats = [
            'total_appointments' => $user->appointments()->count(),
            'pending_appointments' => $user->appointments()->where('status', 'pending')->count(),
            'completed_appointments' => $user->appointments()->where('status', 'completed')->count(),
            'total_consultations' => $user->consultations()->count(),
            'active_consultations' => $user->consultations()
                ->whereIn('status', ['registered', 'waiting', 'in_progress'])
                ->whereDate('created_at', today())
                ->count(),
            'medical_record_completion' => $user->hasMedicalRecord() ? $user->getMedicalRecordCompletion() : 0,
            'unread_messages' => $user->getUnreadMessagesCount(),
        ];

        return response()->json([
            'success' => true,
            'stats' => $stats,
        ]);
    }

    /**
     * Export user data (PDF/Excel).
     */
    public function exportData(Request $request)
    {
        $user = auth()->user();
        $format = $request->input('format', 'pdf');
        
        // This would typically generate a PDF or Excel file
        // For now, return JSON response
        return response()->json([
            'success' => true,
            'message' => 'Export functionality would be implemented here.',
            'user_data' => $user->getProfileData(),
        ]);
    }

    /**
     * Delete user account (soft delete).
     */
    public function deleteAccount(Request $request)
    {
        $user = auth()->user();
        
        $request->validate([
            'password' => ['required', 'current_password'],
            'confirmation' => ['required', 'string', 'in:DELETE MY ACCOUNT'],
        ]);

        // Soft delete the user
        $user->delete();

        // Logout the user
        auth()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Your account has been deleted successfully.');
    }

    /**
     * Restore deleted account (within 30 days).
     */
    public function restoreAccount(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $user = User::onlyTrashed()->where('email', $request->email)->first();

        if (!$user) {
            return back()->with('error', 'No deleted account found with that email.');
        }

        // Check if account was deleted within last 30 days
        if ($user->deleted_at->diffInDays(now()) > 30) {
            return back()->with('error', 'Account cannot be restored after 30 days.');
        }

        $user->restore();

        return redirect()->route('login')->with('success', 'Account restored successfully. Please log in.');
    }

    /**
     * Show account deletion confirmation page.
     */
    public function showDeleteAccount()
    {
        return view('profile.delete-account');
    }
}