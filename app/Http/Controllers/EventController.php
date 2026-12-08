<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    /**
     * GET /events — public listing
     */
    public function index(Request $request)
    {
        $query = Event::with('ticketTiers')
            ->active()
            ->orderBy('start_date');

        // Category filter
        if ($request->filled('category') && $request->category !== 'all') {
            $query->ofCategory($request->category);
        }

        // Search
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('venue', 'like', "%{$q}%")
                    ->orWhere('organiser', 'like', "%{$q}%")
                    ->orWhere('city', 'like', "%{$q}%");
            });
        }

        $events     = $query->paginate(12)->withQueryString();
        $totalCount = Event::active()->count();
        $categories = ['all', 'sports', 'travel', 'music', 'networking', 'corporate', 'awards'];

        return view('events.index', compact('events', 'totalCount', 'categories'));
    }

    /**
     * GET /events/{slug} — single event detail
     */
    public function show(Event $event)
    {
        if (!$event->is_active) {
            abort(404);
        }

        $event->load([
            'ticketTiers'     => fn ($q) => $q->active(),
            'awardCategories' => fn ($q) => $q->where('is_active', true),
        ]);

        return view('events.show', compact('event'));
    }

}
