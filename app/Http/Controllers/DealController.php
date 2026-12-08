<?php

namespace App\Http\Controllers;

use App\Models\Deal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class DealController extends Controller
{
    /**
     * Display a listing of the deals
     */
    public function index()
    {
        $deals = Deal::where('is_active', true)
            ->orderBy('price', 'asc')
            ->paginate(20);

        return view('deals.index', compact('deals'));
    }

    /**
     * Display the specified deal
     */
    public function show($id)
    {
        $deal = Deal::findOrFail($id);

        // Get similar deals from the same country
        $similarDeals = Deal::where('id', '!=', $id)
            ->where('country', $deal->country)
            ->where('is_active', true)
            ->limit(6)
            ->get();

        return view('deals.show', compact('deal', 'similarDeals'));
    }

    /**
     * Display featured deals for homepage
     */
    public function featured()
    {
        $deals = Deal::where('is_featured', true)
            ->where('is_active', true)
            ->orderBy('price', 'asc')
            ->limit(12)
            ->get();

        return response()->json($deals);
    }

    /**
     * Display deals by country
     */
    public function byCountry($country)
    {
        $deals = Deal::where('country', $country)
            ->where('is_active', true)
            ->orderBy('price', 'asc')
            ->paginate(20);

        return view('deals.country', compact('deals', 'country'));
    }

    /**
     * Display deals by destination
     */
    public function byDestination($destination)
    {
        $deals = Deal::where('destination', 'like', '%' . $destination . '%')
            ->where('is_active', true)
            ->orderBy('price', 'asc')
            ->paginate(20);

        return view('deals.destination', compact('deals', 'destination'));
    }

    /**
     * Search deals
     */
    public function search(Request $request)
    {
        $query = Deal::where('is_active', true);

        if ($request->has('destination') && $request->destination) {
            $query->where('destination', 'like', '%' . $request->destination . '%');
        }

        if ($request->has('country') && $request->country) {
            $query->where('country', $request->country);
        }

        if ($request->has('min_price') && $request->min_price) {
            $query->where('price', '>=', $request->min_price);
        }

        if ($request->has('max_price') && $request->max_price) {
            $query->where('price', '<=', $request->max_price);
        }

        if ($request->has('from_code') && $request->from_code) {
            $query->where('from_code', $request->from_code);
        }

        if ($request->has('to_code') && $request->to_code) {
            $query->where('to_code', $request->to_code);
        }

        $deals = $query->orderBy('price', 'asc')->paginate(20);

        return view('deals.search', compact('deals'));
    }

    // =================================================================
    // ADMIN — deal management
    // =================================================================

    /**
     * GET /admin/deals — management listing (includes inactive deals)
     */
    public function manage(Request $request)
    {
        $query = Deal::query();

        if ($request->filled('q')) {
            $q = $request->get('q');
            $query->where(function ($sub) use ($q) {
                $sub->where('destination', 'like', "%{$q}%")
                    ->orWhere('country', 'like', "%{$q}%")
                    ->orWhere('from_location', 'like', "%{$q}%")
                    ->orWhere('from_code', 'like', "%{$q}%")
                    ->orWhere('to_code', 'like', "%{$q}%");
            });
        }

        if ($request->filled('status')) {
            if ($request->get('status') === 'active') {
                $query->where('is_active', true);
            } elseif ($request->get('status') === 'inactive') {
                $query->where('is_active', false);
            }
        }

        $deals = $query->orderByDesc('is_featured')
            ->orderBy('display_order')
            ->orderByDesc('id')
            ->paginate(25)
            ->withQueryString();

        $stats = [
            'total'    => Deal::count(),
            'active'   => Deal::where('is_active', true)->count(),
            'featured' => Deal::where('is_featured', true)->count(),
        ];

        return view('admin.deals.index', compact('deals', 'stats'));
    }

    /**
     * GET /admin/deals/create
     */
    public function create()
    {
        return view('admin.deals.form', [
            'deal'   => new Deal(['currency' => 'USD', 'is_active' => true, 'display_order' => 0]),
            'action' => route('admin.deals.store'),
            'method' => 'POST',
        ]);
    }

    /**
     * POST /admin/deals
     */
    public function store(Request $request)
    {
        $data = $this->validated($request);

        $data['created_by'] = auth()->id();
        $data['updated_by'] = auth()->id();

        $deal = Deal::create($data);

        Log::info('Deal created', ['deal_id' => $deal->id, 'admin_id' => auth()->id()]);

        return redirect()
            ->route('admin.deals.index')
            ->with('success', 'Deal "' . $deal->destination . '" created.');
    }

    /**
     * GET /admin/deals/{id}/edit
     */
    public function edit($id)
    {
        $deal = Deal::findOrFail($id);

        return view('admin.deals.form', [
            'deal'   => $deal,
            'action' => route('admin.deals.update', $deal->id),
            'method' => 'PUT',
        ]);
    }

    /**
     * PUT /admin/deals/{id}
     */
    public function update(Request $request, $id)
    {
        $deal = Deal::findOrFail($id);

        $data = $this->validated($request, $deal->id);
        $data['updated_by'] = auth()->id();

        $deal->update($data);

        Log::info('Deal updated', ['deal_id' => $deal->id, 'admin_id' => auth()->id()]);

        return redirect()
            ->route('admin.deals.index')
            ->with('success', 'Deal "' . $deal->destination . '" updated.');
    }

    /**
     * DELETE /admin/deals/{id}
     */
    public function destroy($id)
    {
        $deal = Deal::findOrFail($id);
        $destination = $deal->destination;

        $deal->delete();

        Log::info('Deal deleted', ['deal_id' => $id, 'admin_id' => auth()->id()]);

        return redirect()
            ->route('admin.deals.index')
            ->with('success', 'Deal "' . $destination . '" deleted.');
    }

    /**
     * Shared validation for store/update.
     */
    protected function validated(Request $request, ?int $ignoreId = null): array
    {
        $validated = $request->validate([
            'destination'        => ['required', 'string', 'max:255'],
            'country'            => ['required', 'string', 'max:255'],
            'from_location'      => ['required', 'string', 'max:255'],
            'from_code'          => ['required', 'string', 'size:3', 'alpha'],
            'to_code'            => ['required', 'string', 'size:3', 'alpha'],
            'price'              => ['required', 'numeric', 'min:0', 'max:99999999'],
            'currency'           => ['required', 'string', 'size:3', 'alpha'],
            'image'              => ['nullable', 'string', 'max:2000'],
            'url'                => ['nullable', 'string', 'max:2000'],
            'description'        => ['nullable', 'string', 'max:5000'],
            'start_date'         => ['nullable', 'date'],
            'end_date'           => ['nullable', 'date', 'after_or_equal:start_date'],
            'provider'           => ['nullable', 'string', 'max:100'],
            'display_order'      => ['nullable', 'integer', 'min:0', 'max:9999'],
            'geolocation_region' => ['nullable', 'string', 'max:50'],
            'origin_country'     => ['nullable', 'string', 'size:2', 'alpha'],
            'dest_country'       => ['nullable', 'string', 'size:2', 'alpha'],
            'is_active'          => ['nullable', 'boolean'],
            'is_featured'        => ['nullable', 'boolean'],
            'is_global_featured' => ['nullable', 'boolean'],
        ]);

        // Normalise codes to upper case
        foreach (['from_code', 'to_code', 'currency', 'origin_country', 'dest_country'] as $key) {
            if (!empty($validated[$key])) {
                $validated[$key] = Str::upper(trim($validated[$key]));
            }
        }

        // Checkboxes: unchecked fields are absent from the payload
        foreach (['is_active', 'is_featured', 'is_global_featured'] as $flag) {
            $validated[$flag] = $request->boolean($flag);
        }

        $validated['display_order'] = (int) ($validated['display_order'] ?? 0);
        $validated['geolocation_region'] = $validated['geolocation_region'] ?: 'global';

        return $validated;
    }
}
