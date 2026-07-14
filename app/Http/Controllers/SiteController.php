<?php

namespace App\Http\Controllers;

use App\Services\SiteService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SiteController extends Controller
{
    private SiteService $siteService;

    public function __construct(SiteService $siteService)
    {
        $this->siteService = $siteService;
    }

    public function themes(): JsonResponse
    {
        $theme = $this->siteService->themes();

        return response()->json($theme);
    }

    public function getTopbarMenuMenuItem(Request $request): JsonResponse
    {
        $menus = $this->siteService->getTopbarMenuMenuItem($request);

        return response()->json($menus);
    }

    public function getHeaderMenuMenuItem(Request $request): JsonResponse
    {
        $menus = $this->siteService->getHeaderMenuMenuItem($request);

        return response()->json($menus);
    }

    public function getFooterMenuMenuItem(Request $request): JsonResponse
    {
        $menus = $this->siteService->getFooterMenuMenuItem($request);

        return response()->json($menus);
    }

    public function menuItemSubMenuItems(Request $request, string $slug): JsonResponse
    {
        $menuItem = $this->siteService->menuItem($slug);

        return response()->json(
            $this->siteService->menuItemSubMenuItems($request, $menuItem)
        );
    }

    public function getGoogleAdsence(Request $request): JsonResponse
    {
        $googleAdsences = $this->siteService->getGoogleAdsence($request);

        return response()->json($googleAdsences);
    }
}
