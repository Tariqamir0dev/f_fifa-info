<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\content_mangment;
use App\Models\CompanySection;
use App\Models\SocialMedia;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    /**
     * Display the admin dashboard with real data
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Get real data from database
        $stats = $this->getDashboardStats();
        $recentActivity = $this->getRecentActivity();
        
        return view('admin.admin', compact('stats', 'recentActivity'));
    }

    /**
     * Get dashboard statistics from database
     *
     * @return array
     */
    private function getDashboardStats()
    {
        // Count branches
        $totalBranches = Branch::count();
        $activeBranches = Branch::where('is_active', true)->count();
        
        // Count content items
        $totalContent = content_mangment::count();
        $activeContent = content_mangment::where('status', 'active')->count();
        
        // Count company sections
        $totalSections = CompanySection::count();
        $activeSections = CompanySection::where('is_active', true)->count();
        
        // Count social media links
        $totalSocialLinks = SocialMedia::count();
        $activeSocialLinks = SocialMedia::where('is_active', true)->count();
        
        // Count users
        $totalUsers = User::count();
        
        // Calculate growth percentages (comparing with last month)
        $lastMonth = now()->subMonth();
        
        $branchesLastMonth = Branch::where('created_at', '<=', $lastMonth)->count();
        $branchesGrowth = $branchesLastMonth > 0 ? 
            round((($totalBranches - $branchesLastMonth) / $branchesLastMonth) * 100, 1) : 0;
        
        $contentLastMonth = content_mangment::where('created_at', '<=', $lastMonth)->count();
        $contentGrowth = $contentLastMonth > 0 ? 
            round((($totalContent - $contentLastMonth) / $contentLastMonth) * 100, 1) : 0;
        
        $sectionsLastMonth = CompanySection::where('created_at', '<=', $lastMonth)->count();
        $sectionsGrowth = $sectionsLastMonth > 0 ? 
            round((($totalSections - $sectionsLastMonth) / $sectionsLastMonth) * 100, 1) : 0;
        
        $usersLastMonth = User::where('created_at', '<=', $lastMonth)->count();
        $usersGrowth = $usersLastMonth > 0 ? 
            round((($totalUsers - $usersLastMonth) / $usersLastMonth) * 100, 1) : 0;

        return [
            'branches' => [
                'total' => $totalBranches,
                'active' => $activeBranches,
                'growth' => $branchesGrowth
            ],
            'content' => [
                'total' => $totalContent,
                'active' => $activeContent,
                'growth' => $contentGrowth
            ],
            'sections' => [
                'total' => $totalSections,
                'active' => $activeSections,
                'growth' => $sectionsGrowth
            ],
            'social_links' => [
                'total' => $totalSocialLinks,
                'active' => $activeSocialLinks,
                'growth' => 0 // No growth calculation for social links
            ],
            'users' => [
                'total' => $totalUsers,
                'growth' => $usersGrowth
            ]
        ];
    }

    /**
     * Get recent activity from database
     *
     * @return \Illuminate\Support\Collection
     */
    private function getRecentActivity()
    {
        $activities = collect();

        // Get recent branches
        $recentBranches = Branch::latest()->take(3)->get();
        foreach ($recentBranches as $branch) {
            $activities->push([
                'type' => 'branch',
                'action' => 'created',
                'title' => 'تم إضافة فرع جديد: ' . $branch->name,
                'time' => $branch->created_at,
                'icon' => 'branch',
                'color' => 'blue'
            ]);
        }

        // Get recent content
        $recentContent = content_mangment::latest()->take(3)->get();
        foreach ($recentContent as $content) {
            $activities->push([
                'type' => 'content',
                'action' => 'created',
                'title' => 'تم إضافة محتوى جديد: ' . $content->title,
                'time' => $content->created_at,
                'icon' => 'content',
                'color' => 'green'
            ]);
        }

        // Get recent company sections
        $recentSections = CompanySection::latest()->take(2)->get();
        foreach ($recentSections as $section) {
            $activities->push([
                'type' => 'section',
                'action' => 'created',
                'title' => 'تم إضافة قسم جديد: ' . $section->title,
                'time' => $section->created_at,
                'icon' => 'section',
                'color' => 'purple'
            ]);
        }

        // Get recent users
        $recentUsers = User::latest()->take(2)->get();
        foreach ($recentUsers as $user) {
            $activities->push([
                'type' => 'user',
                'action' => 'created',
                'title' => 'تم إضافة مستخدم جديد: ' . $user->name,
                'time' => $user->created_at,
                'icon' => 'user',
                'color' => 'orange'
            ]);
        }

        // Sort by time and take the most recent 6 activities
        return $activities->sortByDesc('time')->take(6);
    }
}