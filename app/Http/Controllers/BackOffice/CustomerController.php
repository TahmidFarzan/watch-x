<?php
namespace App\Http\Controllers\BackOffice;

use App\Contracts\Service\BackOffice\CustomerServiceContract;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;

class CustomerController extends Controller
{
    protected CustomerServiceContract $customerService;

    public function __construct(CustomerServiceContract $customerService) {
        $this->customerService    = $customerService;
        $this->middleware(['auth', 'verified', 'administrator.only']);
    }

    public function index(Request $request)
    {
        $record = $this->customerService->new();
        Gate::authorize('viewAny', $record);

        $records = $this->customerService->search($request);

        return Inertia::render('BackOffice/Customers/Index', [
            'records' => $records,
        ]);
    }

    public function details(Request $request, $slug)
    {
        $record = $this->customerService->record($slug);
        $record = $this->customerService->lazyLoad($request, $record);

        Gate::authorize('create', $record);

        return Inertia::render('BackOffice/Customers/Details', [
            'record' => $record,
        ]);
    }
}
