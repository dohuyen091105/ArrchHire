<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Models\Candidate;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CandidatePageController extends Controller
{
    public function show(Request $request, string $page): View|RedirectResponse
    {
        $user = $request->user();
        if (! $user) {
            return redirect()->guest('/views/auth/login.php');
        }
        abort_unless($user->role === 'candidate', 403);

        $candidate = Candidate::firstOrCreate(
            ['user_id' => $user->id],
            ['full_name' => $user->name],
        );

        $data = [
            'user' => $user,
            'candidate' => $candidate,
            'savedCount' => DB::table('saved_jobs')->where('candidate_id', $candidate->id)->count(),
            'candidateApplicationCount' => DB::table('applications')->where('candidate_id', $candidate->id)->count(),
            'unreadNotificationCount' => DB::table('notifications')->where('user_id', $user->id)->where('is_read', false)->count(),
        ];

        switch ($page) {
            case 'dashboard':
                $data += $this->dashboardData($candidate);
                break;
            case 'jobs':
                $data += $this->jobsData($request, $candidate);
                break;
            case 'saved-jobs':
                $data['jobs'] = $this->savedJobs($candidate);
                $today = today()->toDateString();
                $expiringThrough = today()->addDays(3)->toDateString();
                $openJobs = $data['jobs']->filter(fn ($job): bool => $job->status === 'approved' && (! $job->deadline || $job->deadline >= $today));
                $data['savedJobStats'] = [
                    'total' => $data['jobs']->count(),
                    'open' => $openJobs->count(),
                    'expiring' => $openJobs->filter(fn ($job): bool => $job->deadline && $job->deadline <= $expiringThrough)->count(),
                    'applied' => $data['jobs']->filter(fn ($job): bool => $job->application_id !== null)->count(),
                ];
                break;
            case 'applications':
                $data['applications'] = $this->applications($candidate);
                break;
            case 'application-detail':
                $applicationId = $request->integer('id');
                abort_unless($applicationId > 0, 404);
                $data['application'] = $this->applications($candidate)->firstWhere('id', $applicationId);
                abort_unless($data['application'], 404);
                $data['cvs'] = DB::table('cvs')
                    ->where('candidate_id', $candidate->id)
                    ->where(function ($query): void {
                        $query->whereNull('file_type')->orWhere('file_type', '<>', 'archhire-builder');
                    })
                    ->latest('created_at')
                    ->get();
                break;
            case 'profile':
                return app(ProfileController::class)->show($request);
            case 'my-cv':
                $data['cvs'] = DB::table('cvs')->where('candidate_id', $candidate->id)->latest('created_at')->get();
                $builder = $data['cvs']->firstWhere('file_type', 'archhire-builder');
                $data['cvBuilder'] = $builder?->builder_data ? json_decode($builder->builder_data, true, 512, JSON_THROW_ON_ERROR) : [];
                $data['profileCompletion'] = $this->profileCompletion($candidate);
                break;
            case 'create-cv':
                $builder = DB::table('cvs')
                    ->where('candidate_id', $candidate->id)
                    ->where('file_type', 'archhire-builder')
                    ->latest('updated_at')
                    ->first();
                $data['cvBuilder'] = $builder?->builder_data ? json_decode($builder->builder_data, true, 512, JSON_THROW_ON_ERROR) : [];
                break;
            case 'notifications':
                $data['notifications'] = DB::table('notifications')
                    ->where('user_id', $user->id)
                    ->latest('created_at')
                    ->get();
                break;
            case 'job-detail':
            case 'apply':
                $jobId = $request->integer('id');
                abort_unless($jobId > 0, 404);

                $jobQuery = $this->jobQuery();
                $data['job'] = $jobQuery->where('jobs.id', $jobId)->first();
                abort_unless($data['job'], 404);
                $data['isSaved'] = DB::table('saved_jobs')
                    ->where('candidate_id', $candidate->id)
                    ->where('job_id', $data['job']->id)
                    ->exists();
                $data['isApplied'] = DB::table('applications')
                    ->where('candidate_id', $candidate->id)
                    ->where('job_id', $data['job']->id)
                    ->where('status', '<>', 'withdrawn')
                    ->exists();
                $data['relatedJobs'] = $this->jobQuery()
                    ->where('jobs.id', '<>', $data['job']->id)
                    ->when($data['job']->category_id, fn ($query) => $query->where('jobs.category_id', $data['job']->category_id))
                    ->latest('jobs.created_at')
                    ->limit(3)
                    ->get();
                if ($page === 'apply') {
                    $data['cvs'] = DB::table('cvs')
                        ->where('candidate_id', $candidate->id)
                        ->where(function ($query): void {
                            $query->whereNull('file_type')->orWhere('file_type', '<>', 'archhire-builder');
                        })
                        ->latest('created_at')
                        ->get();
                }
                break;
            default:
                abort(404);
        }

        return view("legacy.views.candidate.{$page}", $data);
    }

    private function dashboardData(Candidate $candidate): array
    {
        $applicationCounts = DB::table('applications')
            ->where('candidate_id', $candidate->id)
            ->selectRaw('count(*) as total')
            ->selectRaw("sum(status = 'reviewing') as reviewing")
            ->selectRaw("sum(status = 'interview') as interviews")
            ->selectRaw("sum(status = 'accepted') as offers")
            ->first();

        return [
            'applicationCounts' => $applicationCounts,
            'savedCount' => DB::table('saved_jobs')->where('candidate_id', $candidate->id)->count(),
            'profileCompletion' => $this->profileCompletion($candidate),
            'jobs' => $this->jobQuery()->latest('jobs.created_at')->limit(4)->get(),
            'savedJobIds' => DB::table('saved_jobs')->where('candidate_id', $candidate->id)->pluck('job_id')->all(),
            'upcomingInterviews' => DB::table('interviews')
                ->join('applications', 'applications.id', '=', 'interviews.application_id')
                ->join('jobs', 'jobs.id', '=', 'applications.job_id')
                ->leftJoin('companies', 'companies.id', '=', 'jobs.company_id')
                ->where('applications.candidate_id', $candidate->id)
                ->where('interviews.status', 'scheduled')
                ->where('interviews.scheduled_at', '>=', now())
                ->select('interviews.*', 'jobs.title as job_title', 'companies.name as company_name')
                ->orderBy('interviews.scheduled_at')
                ->limit(3)
                ->get(),
            'recentApplications' => $this->applications($candidate)->take(5),
        ];
    }

    private function jobsData(Request $request, Candidate $candidate): array
    {
        $query = $this->jobQuery();

        if ($keyword = trim((string) $request->query('keyword', ''))) {
            $query->where(function ($builder) use ($keyword): void {
                $builder->where('jobs.title', 'like', "%{$keyword}%")
                    ->orWhere('jobs.description', 'like', "%{$keyword}%")
                    ->orWhere('jobs.requirements', 'like', "%{$keyword}%")
                    ->orWhere('companies.name', 'like', "%{$keyword}%");
            });
        }

        if ($location = $request->query('location')) {
            $locationTerms = [
                'hn' => ['Hà Nội', 'Ha Noi'],
                'hcm' => ['Hồ Chí Minh', 'Ho Chi Minh', 'TP. HCM'],
                'dn' => ['Đà Nẵng', 'Da Nang'],
                'remote' => ['remote'],
            ];
            if (isset($locationTerms[$location])) {
                $query->where(function ($builder) use ($location, $locationTerms): void {
                    foreach ($locationTerms[$location] as $term) {
                        $builder->orWhere('jobs.location', 'like', '%'.$term.'%');
                    }
                    if ($location === 'remote') {
                        $builder->orWhere('jobs.employment_type', 'remote');
                    }
                });
            } elseif ($location !== 'all') {
                $query->where('jobs.location', 'like', "%{$location}%");
            }
        }

        if ($salary = $request->query('salary')) {
            match ($salary) {
                'under-15' => $query->whereNotNull('jobs.salary_max')->where('jobs.salary_max', '<', 15000000),
                '15-25' => $query->where('jobs.salary_max', '>=', 15000000)->where('jobs.salary_min', '<=', 25000000),
                '25-40' => $query->where('jobs.salary_max', '>=', 25000000)->where('jobs.salary_min', '<=', 40000000),
                'over-40' => $query->where('jobs.salary_max', '>', 40000000),
                'negotiable' => $query->whereNull('jobs.salary_min')->whereNull('jobs.salary_max'),
                default => null,
            };
        }

        if ($categoryId = $request->integer('category_id')) {
            $query->where('jobs.category_id', $categoryId);
        }

        if ($employmentType = $request->query('employment_type')) {
            if (in_array($employmentType, ['full_time', 'part_time', 'hybrid', 'remote', 'internship'], true)) {
                $query->where('jobs.employment_type', $employmentType);
            }
        }

        if ($experience = trim((string) $request->query('experience', ''))) {
            if (in_array($experience, ['Thực tập sinh', 'Junior', 'Middle', 'Senior', 'Trưởng nhóm / Quản lý'], true)) {
                $query->where('jobs.experience', 'like', "%{$experience}%");
            }
        }

        $query = match ($request->query('sort')) {
            'salary' => $query->orderByDesc('jobs.salary_max'),
            'deadline' => $query->orderBy('jobs.deadline'),
            default => $query->latest('jobs.created_at'),
        };

        $jobs = $query->paginate(10)->withQueryString();

        return [
            'jobs' => $jobs,
            'savedJobIds' => DB::table('saved_jobs')->where('candidate_id', $candidate->id)->pluck('job_id')->all(),
            'filters' => $request->only(['keyword', 'location', 'salary', 'sort', 'category_id', 'employment_type', 'experience']),
            'categories' => DB::table('job_categories')->orderBy('name')->get(['id', 'name']),
        ];
    }

    private function savedJobs(Candidate $candidate)
    {
        return DB::table('jobs')
            ->leftJoin('companies', 'companies.id', '=', 'jobs.company_id')
            ->join('saved_jobs', 'saved_jobs.job_id', '=', 'jobs.id')
            ->leftJoin('applications', function ($join) use ($candidate): void {
                $join->on('applications.job_id', '=', 'jobs.id')
                    ->where('applications.candidate_id', '=', $candidate->id)
                    ->where('applications.status', '<>', 'withdrawn');
            })
            ->where('saved_jobs.candidate_id', $candidate->id)
            ->select('jobs.*', 'companies.name as company_name', 'companies.logo as company_logo', 'companies.address as company_address', 'saved_jobs.created_at as saved_at', 'applications.id as application_id')
            ->latest('saved_jobs.created_at')
            ->get();
    }

    private function applications(Candidate $candidate)
    {
        return DB::table('applications')
            ->join('jobs', 'jobs.id', '=', 'applications.job_id')
            ->leftJoin('companies', 'companies.id', '=', 'jobs.company_id')
            ->leftJoin('cvs', 'cvs.id', '=', 'applications.cv_id')
            ->leftJoin('interviews', function ($join): void {
                $join->on('interviews.application_id', '=', 'applications.id')
                    ->where('interviews.status', '=', 'scheduled');
            })
            ->where('applications.candidate_id', $candidate->id)
            ->select(
                'applications.*',
                'jobs.title as job_title',
                'jobs.location',
                'companies.name as company_name',
                'cvs.file_name as cv_name',
                'interviews.scheduled_at as interview_at',
                'interviews.meeting_url',
                'interviews.location as interview_location',
            )
            ->latest('applications.applied_at')
            ->get();
    }

    private function jobQuery()
    {
        return DB::table('jobs')
            ->leftJoin('companies', 'companies.id', '=', 'jobs.company_id')
            ->leftJoin('job_categories', 'job_categories.id', '=', 'jobs.category_id')
            ->where('jobs.status', 'approved')
            ->where(function ($query): void {
                $query->whereNull('jobs.deadline')->orWhereDate('jobs.deadline', '>=', today());
            })
            ->select(
                'jobs.*',
                'companies.name as company_name',
                'companies.logo as company_logo',
                'companies.address as company_address',
                'companies.description as company_description',
                'companies.verification_status as company_verification_status',
                'job_categories.name as category_name',
            );
    }

    private function profileCompletion(Candidate $candidate): int
    {
        $fields = ['full_name', 'phone', 'date_of_birth', 'gender', 'city', 'address', 'bio', 'job_title'];
        $filled = collect($fields)->filter(fn (string $field): bool => filled($candidate->{$field}))->count();

        return (int) round($filled / count($fields) * 100);
    }
}
