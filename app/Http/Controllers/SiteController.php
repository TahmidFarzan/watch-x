<?php
namespace App\Http\Controllers;

use App\Services\SiteService;
use Illuminate\Http\Request;

class SiteController extends Controller
{
    protected SiteService $siteService;

    public function __construct(SiteService $siteService)
    {
        $this->siteService = $siteService;
    }

    public function themes()
    {
        $theme = $this->siteService->themes();
        return response()->json($theme);
    }

    public function getTopbarMenuTree()
    {
        $menus = $this->siteService->getTopbarMenuTree();
        return response()->json($menus);
    }

    public function getHeaderMenuTree()
    {
        $menus = $this->siteService->getHeaderMenuTree();
        return response()->json($menus);
    }

    public function getFooterMenuTree()
    {
        $menus = $this->siteService->getFooterMenuTree();
        return response()->json($menus);
    }

    public function getGoogleAdsence(Request $request)
    {
        $googleAdsences = $this->siteService->getGoogleAdsence($request);
        return response()->json($googleAdsences);
    }

}
