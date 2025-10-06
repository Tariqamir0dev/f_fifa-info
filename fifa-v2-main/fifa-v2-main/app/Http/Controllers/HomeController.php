<?php

namespace App\Http\Controllers;

use App\Services\HomeService;

class HomeController extends Controller
{
    /**
     * The home service instance
     *
     * @var HomeService
     */
    protected $homeService;

    /**
     * Create a new controller instance
     *
     * @param HomeService $homeService
     */
    public function __construct(HomeService $homeService)
    {
        $this->homeService = $homeService;
    }

    /**
     * Display the home page with dynamic data
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $data = $this->homeService->getHomePageData();
        
        return view('enduser.index', $data);
    }

    /**
     * Get content data as JSON API
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getContentApi()
    {
        $content = $this->homeService->getActiveContent(1);
        
        if ($content->count() > 0) {
            $firstContent = $content->first();
            return response()->json([
                'title' => $firstContent->title,
                'description' => $firstContent->description,
                'image' => $firstContent->image_url,
                'services' => [
                    'service1' => $firstContent->service1,
                    'service2' => $firstContent->service2,
                    'service3' => $firstContent->service3,
                    'service4' => $firstContent->service4,
                ]
            ]);
        }
        
        return response()->json([
            'title' => 'شركة عطارة فيفا التجارية',
            'description' => 'عطارة فيفا - أكثر من 45 عامًا من الخبرة في تقديم أفضل الأعشاب، البهارات، والمنتجات الغذائية. نختار بعناية لنضمن لكم الجودة والتميز، ونفخر بأننا الأفضل في المملكة.',
            'image' => null,
            'services' => []
        ]);
    }
}
