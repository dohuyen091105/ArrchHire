<?php

namespace App\Http\Controllers\Employer;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EmployerPageController extends Controller
{
    public function show(Request $request, string $page): View|RedirectResponse
    {
        $user = $request->user();
        if (! $user) {
            return redirect()->guest('/views/auth/login.php');
        }
        abort_unless($user->role === 'employer', 403);

        $company = DB::table('companies')->where('user_id', $user->id)->first();
        if (! $company) {
            $companyId = DB::table('companies')->insertGetId([
                'user_id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'status' => 'pending',
                'verification_status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $company = DB::table('companies')->find($companyId);
        }
        $data = [
            'user' => $user,
            'company' => $company,
            'unreadNotifications' => DB::table('notifications')
                ->where('user_id', $user->id)
                ->where('is_read', false)
                ->count(),
        ];

        switch ($page) {
            case 'dashboard':
                $data += $this->dashboardData($company);
                break;
            case 'jobs':
                $data['jobs'] = $this->jobs($company);
                break;
            case 'post-job':
                $data['categories'] = DB::table('job_categories')->orderBy('name')->get();
                $editingId = $request->query('edit');
                $data['editingJob'] = $editingId
                    ? DB::table('jobs')->where('id', $editingId)->where('company_id', $company->id)->first()
                    : null;
                abort_if($editingId && ! $data['editingJob'], 404);
                break;
            case 'job-detail':
                $jobId = $request->integer('id');
                abort_unless($jobId > 0, 404);
                $data['job'] = DB::table('jobs')
                    ->leftJoin('job_categories', 'job_categories.id', '=', 'jobs.category_id')
                    ->where('jobs.id', $jobId)
                    ->where('jobs.company_id', $company->id)
                    ->select('jobs.*', 'job_categories.name as category_name')
                    ->selectSub(
                        DB::table('applications')->selectRaw('count(*)')
                            ->whereColumn('applications.job_id', 'jobs.id'),
                        'applications_count',
                    )
                    ->first();
                abort_unless($data['job'], 404);
                $data['recentApplications'] = $this->applications($company)
                    ->where('job_id', $jobId)
                    ->take(10);
                break;
            case 'company':
                break;
            case 'review-applications':
            case 'candidates':
                $data['jobs'] = DB::table('jobs')->where('company_id', $company->id)->orderBy('title')->get();
                $selectedJobId = $request->integer('job_id');
                abort_if($selectedJobId && ! $data['jobs']->contains('id', $selectedJobId), 404);
                $data['selectedJobId'] = $selectedJobId ?: null;
                $data['applications'] = $this->applications($company)
                    ->where('status', '<>', 'withdrawn')
                    ->when($selectedJobId, fn ($applications) => $applications->where('job_id', $selectedJobId))
                    ->values();
                break;
            case 'application-detail':
                $applicationId = $request->integer('id');
                abort_unless($applicationId > 0, 404);
                $data['application'] = DB::table('applications')
                    ->join('jobs', 'jobs.id', '=', 'applications.job_id')
                    ->join('candidates', 'candidates.id', '=', 'applications.candidate_id')
                    ->leftJoin('users', 'users.id', '=', 'candidates.user_id')
                    ->leftJoin('cvs', 'cvs.id', '=', 'applications.cv_id')
                    ->where('applications.id', $applicationId)
                    ->where('jobs.company_id', $company->id)
                    ->select(
                        'applications.*',
                        'jobs.title as job_title',
                        'candidates.full_name',
                        'candidates.job_title as candidate_title',
                        'candidates.phone as candidate_phone',
                        'candidates.date_of_birth',
                        'candidates.gender',
                        'candidates.city',
                        'candidates.address as candidate_address',
                        'candidates.bio',
                        'candidates.avatar',
                        'users.email as account_email',
                        'cvs.file_name as cv_name',
                        'cvs.file_path as cv_path',
                        'cvs.file_type as cv_type',
                    )
                    ->first();
                abort_unless($data['application'], 404);
                $data['interview'] = DB::table('interviews')
                    ->where('application_id', $applicationId)
                    ->where('status', 'scheduled')
                    ->latest('scheduled_at')
                    ->first();
                break;
            case 'interviews':
                $data['interviews'] = $this->interviews($company);
                $data['applications'] = $this->applications($company)->whereNotIn('status', ['accepted', 'rejected', 'withdrawn'])->values();
                break;
            case 'notifications':
                $data['notifications'] = DB::table('notifications')
                    ->where('user_id', $user->id)
                    ->latest('created_at')
                    ->get();
                break;
            default:
                abort(404);
        }

        return view("legacy.views.employer.{$page}", $data);
    }

    private function dashboardData(object $company): array
    {
        $jobs = $this->jobs($company);
        $applications = $this->applications($company)->where('status', '<>', 'withdrawn')->values();
        $interviews = $this->interviews($company);

        return [
            'jobs' => $jobs,
            'applications' => $applications,
            'interviews' => $interviews->take(3),
            'interviewCount' => $interviews->count(),
            'recentApplicationCount' => DB::table('applications')
                ->join('jobs', 'jobs.id', '=', 'applications.job_id')
                ->where('jobs.company_id', $company->id)
                ->where('applications.status', '<>', 'withdrawn')
                ->where('applications.applied_at', '>=', now()->subDays(30))
                ->count(),
            'jobCounts' => $jobs->countBy('status'),
            'applicationCounts' => $applications->countBy('status'),
            'unreadNotifications' => DB::table('notifications')->where('user_id', $company->user_id)->where('is_read', false)->count(),
        ];
    }

    private function jobs(object $company)
    {
        return DB::table('jobs')
            ->leftJoin('job_categories', 'job_categories.id', '=', 'jobs.category_id')
            ->where('jobs.company_id', $company->id)
            ->select('jobs.*', 'job_categories.name as category_name')
            ->selectSub(
                DB::table('applications')->selectRaw('count(*)')->whereColumn('applications.job_id', 'jobs.id'),
                'applications_count',
            )
            ->orderByDesc('jobs.created_at')
            ->get();
    }

    private function applications(object $company)
    {
        return DB::table('applications')
            ->join('jobs', 'jobs.id', '=', 'applications.job_id')
            ->join('candidates', 'candidates.id', '=', 'applications.candidate_id')
            ->leftJoin('users', 'users.id', '=', 'candidates.user_id')
            ->leftJoin('cvs', 'cvs.id', '=', 'applications.cv_id')
            ->where('jobs.company_id', $company->id)
            ->select(
                'applications.*',
                'jobs.title as job_title',
                'candidates.full_name',
                'candidates.job_title as candidate_title',
                'candidates.phone',
                'candidates.city',
                'users.email',
                'cvs.file_name as cv_name',
                'cvs.file_path as cv_path',
                'cvs.file_type as cv_type',
            )
            ->orderByDesc('applications.applied_at')
            ->get();
    }

    private function interviews(object $company)
    {
        return DB::table('interviews')
            ->join('applications', 'applications.id', '=', 'interviews.application_id')
            ->join('jobs', 'jobs.id', '=', 'applications.job_id')
            ->join('candidates', 'candidates.id', '=', 'applications.candidate_id')
            ->where('jobs.company_id', $company->id)
            ->select(
                'interviews.*',
                'applications.status as application_status',
                'applications.id as application_id',
                'applications.applicant_name',
                'jobs.title as job_title',
                'candidates.full_name',
            )
            ->orderBy('interviews.scheduled_at')
            ->get();
    }
}
