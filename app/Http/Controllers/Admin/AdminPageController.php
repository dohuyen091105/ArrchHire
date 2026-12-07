<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminPageController extends Controller
{
    public function show(Request $request, string $page): View|RedirectResponse
    {
        $user = $request->user();
        if (! $user) {
            return redirect()->guest('/views/auth/login.php');
        }
        abort_unless(in_array(strtolower($user->role), ['admin', 'mod'], true), 403);

        $data = [
            'user' => $user,
            'unreadNotifications' => DB::table('notifications')
                ->where('user_id', $user->id)
                ->where('is_read', false)
                ->count(),
        ];
        switch ($page) {
            case 'dashboard':
                $data += [
                    'stats' => [
                        'users' => DB::table('users')->count(),
                        'jobs' => DB::table('jobs')->count(),
                        'pending_jobs' => DB::table('jobs')->whereIn('status', ['pending', 'reviewing'])->count(),
                        'companies' => DB::table('companies')->count(),
                        'pending_companies' => DB::table('companies')->whereIn('verification_status', ['pending', 'reviewing'])->count(),
                        'applications' => DB::table('applications')->count(),
                        'candidates' => DB::table('candidates')->count(),
                        'new_candidates_month' => DB::table('candidates')->where('created_at', '>=', now()->startOfMonth())->count(),
                        'flagged_jobs' => DB::table('jobs')->where('status', 'rejected')->count(),
                    ],
                    'pendingJobs' => DB::table('jobs')->join('companies', 'companies.id', '=', 'jobs.company_id')
                        ->whereIn('jobs.status', ['pending', 'reviewing'])
                        ->select('jobs.*', 'companies.name as company_name')->latest('jobs.created_at')->limit(6)->get(),
                    'pendingCompanies' => DB::table('companies')->whereIn('verification_status', ['pending', 'reviewing'])
                        ->latest('created_at')->limit(5)->get(),
                    'recentActivity' => DB::table('notifications')->latest('created_at')->limit(5)->get(),
                ];
                break;
            case 'accounts':
                $data['accounts'] = DB::table('users')->latest('id')->get();
                $data['accountCounts'] = DB::table('users')->select('role', 'status', DB::raw('count(*) as total'))
                    ->groupBy('role', 'status')->get();
                break;
            case 'moderation':
                $data['jobs'] = DB::table('jobs')
                    ->join('companies', 'companies.id', '=', 'jobs.company_id')
                    ->leftJoin('job_categories', 'job_categories.id', '=', 'jobs.category_id')
                    ->whereIn('jobs.status', ['pending', 'reviewing', 'approved', 'needs_revision', 'rejected'])
                    ->select('jobs.*', 'companies.name as company_name', 'job_categories.name as category_name')
                    ->latest('jobs.created_at')->get();
                $data['moderationCategories'] = DB::table('job_categories')->orderBy('name')->get(['id', 'name']);
                $data['moderationStats'] = [
                    'pending' => DB::table('jobs')->whereIn('status', ['pending', 'reviewing'])->count(),
                    'approved' => DB::table('jobs')->where('status', 'approved')->count(),
                    'needs_revision' => DB::table('jobs')->where('status', 'needs_revision')->count(),
                    'rejected' => DB::table('jobs')->where('status', 'rejected')->count(),
                ];
                break;
            case 'manage-categories':
                $data['categories'] = DB::table('job_categories')
                    ->select('job_categories.*')
                    ->selectSub(
                        DB::table('jobs')->selectRaw('count(*)')
                            ->whereColumn('jobs.category_id', 'job_categories.id'),
                        'jobs_count',
                    )
                    ->orderBy('job_categories.name')
                    ->get();
                $data['uncategorizedJobsCount'] = DB::table('jobs')->whereNull('category_id')->count();
                break;
            case 'manage-companies':
            case 'verify-companies':
                $companies = DB::table('companies')->leftJoin('users', 'users.id', '=', 'companies.user_id')
                    ->select('companies.*', 'users.name as owner_name', 'users.email as owner_email')
                    ->selectSub(DB::table('jobs')->selectRaw('count(*)')->whereColumn('jobs.company_id', 'companies.id'), 'jobs_count')
                    ->latest('companies.created_at')->get();
                $data['companies'] = $page === 'verify-companies'
                    ? $companies->whereIn('verification_status', ['pending', 'reviewing', 'needs_revision'])->values()
                    : $companies;
                if ($page === 'verify-companies') {
                    $data['verificationStats'] = [
                        'pending' => DB::table('companies')->whereIn('verification_status', ['pending', 'reviewing'])->count(),
                        'verified' => DB::table('companies')->where('verification_status', 'verified')->count(),
                        'needs_revision' => DB::table('companies')->where('verification_status', 'needs_revision')->count(),
                        'rejected' => DB::table('companies')->where('verification_status', 'rejected')->count(),
                    ];
                }
                break;
            case 'analytics':
                $data += [
                    'stats' => [
                        'users' => DB::table('users')->count(),
                        'candidates' => DB::table('users')->where('role', 'candidate')->count(),
                        'employers' => DB::table('users')->where('role', 'employer')->count(),
                        'jobs' => DB::table('jobs')->count(),
                        'approved_jobs' => DB::table('jobs')->where('status', 'approved')->count(),
                        'applications' => DB::table('applications')->count(),
                        'companies' => DB::table('companies')->count(),
                        'verified_companies' => DB::table('companies')->where('verification_status', 'verified')->count(),
                    ],
                    'monthlyJobs' => $this->monthlyJobStats(),
                    'categoryStats' => DB::table('job_categories')
                        ->select('job_categories.name')
                        ->selectSub(
                            DB::table('jobs')->selectRaw('count(*)')
                                ->whereColumn('jobs.category_id', 'job_categories.id'),
                            'total',
                        )
                        ->orderByDesc('total')
                        ->get(),
                ];
                break;
            case 'notifications':
                $data['notifications'] = DB::table('notifications')->where('user_id', $user->id)->latest('created_at')->get();
                $data['unreadCount'] = DB::table('notifications')->where('user_id', $user->id)->where('is_read', false)->count();
                $data['pendingJobsCount'] = DB::table('jobs')->whereIn('status', ['pending', 'reviewing'])->count();
                $data['pendingCompaniesCount'] = DB::table('companies')->whereIn('verification_status', ['pending', 'reviewing'])->count();
                break;
            case 'job-detail':
                $jobId = $request->integer('id');
                abort_unless($jobId > 0, 404);
                $data['job'] = DB::table('jobs')
                    ->leftJoin('companies', 'companies.id', '=', 'jobs.company_id')
                    ->leftJoin('job_categories', 'job_categories.id', '=', 'jobs.category_id')
                    ->where('jobs.id', $jobId)
                    ->select(
                        'jobs.*',
                        'companies.name as company_name',
                        'companies.user_id as company_user_id',
                        'companies.verification_status as company_verification_status',
                        'job_categories.name as category_name',
                    )
                    ->selectSub(
                        DB::table('applications')->selectRaw('count(*)')
                            ->whereColumn('applications.job_id', 'jobs.id'),
                        'applications_count',
                    )
                    ->first();
                abort_unless($data['job'], 404);
                break;
            case 'company-detail':
                $companyId = $request->integer('id');
                abort_unless($companyId > 0, 404);
                $data['company'] = DB::table('companies')
                    ->leftJoin('users', 'users.id', '=', 'companies.user_id')
                    ->where('companies.id', $companyId)
                    ->select('companies.*', 'users.name as owner_name', 'users.email as owner_email')
                    ->first();
                abort_unless($data['company'], 404);
                $data['companyJobs'] = DB::table('jobs')
                    ->leftJoin('job_categories', 'job_categories.id', '=', 'jobs.category_id')
                    ->where('jobs.company_id', $companyId)
                    ->select('jobs.*', 'job_categories.name as category_name')
                    ->latest('jobs.created_at')
                    ->limit(10)
                    ->get();
                break;
            case 'account-detail':
                $accountId = $request->integer('id');
                abort_unless($accountId > 0, 404);
                $data['account'] = DB::table('users')->where('id', $accountId)->first();
                abort_unless($data['account'], 404);
                $data['accountCompany'] = DB::table('companies')->where('user_id', $accountId)->first();
                $data['accountCandidate'] = DB::table('candidates')->where('user_id', $accountId)->first();
                $data['accountStats'] = [
                    'companies' => DB::table('companies')->where('user_id', $accountId)->count(),
                    'jobs' => $data['accountCompany']
                        ? DB::table('jobs')->where('company_id', $data['accountCompany']->id)->count()
                        : 0,
                    'applications' => $data['accountCandidate']
                        ? DB::table('applications')->where('candidate_id', $data['accountCandidate']->id)->count()
                        : 0,
                ];
                break;
            default:
                abort(404);
        }

        return view("legacy.views.admin.{$page}", $data);
    }

    private function monthlyJobStats()
    {
        $query = DB::table('jobs')->where('created_at', '>=', now()->subMonths(11)->startOfMonth());
        if (DB::getDriverName() === 'sqlite') {
            return $query->selectRaw("CAST(strftime('%Y', created_at) AS INTEGER) as year, CAST(strftime('%m', created_at) AS INTEGER) as month, count(*) as total")
                ->groupByRaw("strftime('%Y', created_at), strftime('%m', created_at)")
                ->orderBy('year')->orderBy('month')->get();
        }

        return $query->selectRaw('YEAR(created_at) as year, MONTH(created_at) as month, count(*) as total')
            ->groupByRaw('YEAR(created_at), MONTH(created_at)')
            ->orderBy('year')->orderBy('month')->get();
    }
}
