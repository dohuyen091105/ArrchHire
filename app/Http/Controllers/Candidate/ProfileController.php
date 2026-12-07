<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Models\Candidate;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function show(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->guest('/views/auth/login.php');
        }

        abort_unless($user->role === 'candidate', 403);

        $candidate = Candidate::firstOrNew(
            ['user_id' => $user->id],
            ['full_name' => $user->name],
        );
        $preferences = DB::table('candidate_preferences')->where('candidate_id', $candidate->id)->value('settings');

        return view('legacy.views.candidate.profile', [
            'user' => $user,
            'candidate' => $candidate,
            'settings' => $preferences ? json_decode($preferences, true, 512, JSON_THROW_ON_ERROR) : [
                'weekly_jobs' => true,
                'application_updates' => true,
                'profile_visible' => true,
            ],
        ]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->guest('/views/auth/login.php');
        }

        abort_unless($user->role === 'candidate', 403);

        $validated = $request->validate([
            'fullname' => ['required', 'string', 'min:2', 'max:150'],
            'job_title' => ['nullable', 'string', 'max:150'],
            'phone' => ['required', 'string', 'max:20', 'regex:/^[0-9+\s().-]{8,20}$/'],
            'dob' => ['nullable', 'date', 'before_or_equal:today'],
            'gender' => ['nullable', Rule::in(['male', 'female', 'other'])],
            'city' => ['nullable', Rule::in(['hn', 'hcm', 'dn', 'other'])],
            'address' => ['nullable', 'string', 'max:255'],
            'bio' => ['nullable', 'string', 'max:2000'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,gif', 'max:2048'],
            'remove_avatar' => ['sometimes', 'boolean'],
        ]);

        $candidate = Candidate::firstOrNew(['user_id' => $user->id]);
        $oldAvatar = $candidate->avatar;
        $newAvatar = null;
        if ($request->hasFile('avatar')) {
            $directory = public_path('uploads/candidates/'.$user->id);
            if (! is_dir($directory)) {
                mkdir($directory, 0775, true);
            }
            $extension = strtolower($request->file('avatar')->getClientOriginalExtension());
            $filename = time().'_'.bin2hex(random_bytes(6)).'.'.$extension;
            $request->file('avatar')->move($directory, $filename);
            $newAvatar = '/uploads/candidates/'.$user->id.'/'.$filename;
        }
        if ($request->hasFile('avatar') && ! $newAvatar) {
            throw new \RuntimeException('Unable to store candidate avatar.');
        }

        DB::transaction(function () use ($user, $validated, $candidate, $newAvatar, $request): void {
            $user->name = trim($validated['fullname']);
            $user->save();

            $candidate->fill([
                'full_name' => trim($validated['fullname']),
                'job_title' => $validated['job_title'] ?? null,
                'phone' => trim($validated['phone']),
                'date_of_birth' => $validated['dob'] ?? null,
                'gender' => $validated['gender'] ?? null,
                'city' => $validated['city'] ?? null,
                'address' => $validated['address'] ?? null,
                'bio' => $validated['bio'] ?? null,
            ]);
            if ($newAvatar) {
                $candidate->avatar = $newAvatar;
            } elseif ($request->boolean('remove_avatar')) {
                $candidate->avatar = null;
            }
            $candidate->save();
        });

        if ($oldAvatar && ($newAvatar || $request->boolean('remove_avatar'))) {
            if (str_starts_with($oldAvatar, '/uploads/')) {
                @unlink(public_path(ltrim($oldAvatar, '/')));
            } else {
                Storage::disk('public')->delete($oldAvatar);
            }
        }

        return redirect()
            ->route('candidate.profile')
            ->with('status', 'Cập nhật thông tin cá nhân thành công.');
    }
}
