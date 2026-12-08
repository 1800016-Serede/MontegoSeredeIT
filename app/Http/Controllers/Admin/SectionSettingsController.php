<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SectionSetting;
use Illuminate\Support\Facades\Cache;

class SectionSettingsController extends Controller
{
    /**
     * Display the section settings management page
     */
    public function index()
    {
        $pages = [
            'index' => 'Home Page',
            'about' => 'About Us Page',
            'contact' => 'Contact Us Page',
            'destination' => 'Destinations Page',
            'tour' => 'Tours Page',
            'hotel' => 'Hotels Page',
            'flight' => 'Flights Page',
            'car' => 'Car Rentals Page',
            'cruise' => 'Cruises Page',
            'bus' => 'Bus Page',
            'montego' => 'Montego Vacations Page',
            'faq' => 'FAQ Page',
            'blog' => 'Blog Page',
            'testimonial' => 'Testimonials Page',
            'team' => 'Team Page',
            'gallery' => 'Gallery Page',
            'privacy' => 'Privacy Policy Page',
            'terms' => 'Terms & Conditions Page',
        ];

        // Define which sections are available for each page
        $pageSections = [
            'index' => [
                'hero' => 'Hero Banner & Search',
                'destinations' => 'Search by Destinations Section',
                'deals_carousel' => 'Popular Destinations Carousel',
                'trending' => 'Trending Places Section',
                'trending_hotels' => 'Trending Hotels Section',
                'villas' => 'Handpicked Villas & Airbnbs',
                'video' => 'Video Section',
                'partners' => 'Partners/Airlines Section',
                'marketing_banner' => 'Marketing Banner Section',
                'newsletter' => 'Newsletter/Update Section',
                'faq' => 'FAQ Section',
            ],
            'about' => [
                'breadcrumb' => 'Page Breadcrumb',
                'about_content' => 'About Us Content Section',
                'why_choose_us' => 'Why Choose Us Section',
                'team' => 'Team Section',
                'testimonials' => 'User Testimonials Section',
            ],
            'contact' => [
                'breadcrumb' => 'Page Breadcrumb',
                'contact_info' => 'Contact Information',
                'contact_form' => 'Contact Form Section',
                'map' => 'Map Section',
            ],
            'destination' => [
                'breadcrumb' => 'Page Breadcrumb',
                'search' => 'Search/Filter Section',
                'listing' => 'Destinations Listing',
            ],
            'tour' => [
                'breadcrumb' => 'Page Breadcrumb',
                'search' => 'Search/Filter Section',
                'listing' => 'Tours Listing',
            ],
            'hotel' => [
                'breadcrumb' => 'Page Breadcrumb',
                'search' => 'Search/Filter Section',
                'listing' => 'Hotels Listing',
            ],
            'flight' => [
                'breadcrumb' => 'Page Breadcrumb',
                'search' => 'Search/Filter Section',
                'listing' => 'Flights Listing',
            ],
            'car' => [
                'breadcrumb' => 'Page Breadcrumb',
                'search' => 'Search/Filter Section',
                'listing' => 'Cars Listing',
            ],
            'cruise' => [
                'breadcrumb' => 'Page Breadcrumb',
                'search' => 'Search/Filter Section',
                'listing' => 'Cruises Listing',
            ],
            'bus' => [
                'breadcrumb' => 'Page Breadcrumb',
                'search' => 'Search/Filter Section',
                'listing' => 'Bus Listing',
            ],
            'montego' => [
                'hero' => 'Hero Banner Section',
                'feature_pills' => 'Feature Pills Bar',
                'buses' => 'Featured Buses Section',
                'deals' => 'Popular Deals Section',
                'family' => 'Family Friendly Stays Section',
                'all_inclusive' => 'All-Inclusive Resorts Section',
                'cta' => 'Call to Action Banner',
            ],
            'faq' => [
                'breadcrumb' => 'Page Breadcrumb',
                'faq_content' => 'FAQ Questions & Answers',
            ],
            'blog' => [
                'breadcrumb' => 'Page Breadcrumb',
                'blog_listing' => 'Blog Posts Listing',
            ],
            'testimonial' => [
                'breadcrumb' => 'Page Breadcrumb',
                'testimonials' => 'Testimonials Content',
            ],
            'team' => [
                'breadcrumb' => 'Page Breadcrumb',
                'team_members' => 'Team Members Section',
            ],
            'gallery' => [
                'breadcrumb' => 'Page Breadcrumb',
                'gallery_content' => 'Gallery Images',
            ],
            'privacy' => [
                'breadcrumb' => 'Page Breadcrumb',
                'content' => 'Privacy Policy Content',
            ],
            'terms' => [
                'breadcrumb' => 'Page Breadcrumb',
                'content' => 'Terms & Conditions Content',
            ],
        ];

        $settings = [];
        foreach ($pages as $pageKey => $pageName) {
            $settings[$pageKey] = SectionSetting::getByPage($pageKey);
        }

        // Debug: Log the data being passed to the view
        \Log::info('SectionSettingsController@index - Data being passed to view:', [
            'pages' => $pages,
            'pageSections' => $pageSections,
            'settings' => $settings,
        ]);

        return view('admin.section-settings', compact('pages', 'pageSections', 'settings'));
    }

    /**
     * Update section settings
     */
    public function update(Request $request)
    {
        try {
            $request->validate([
                'page' => 'required|string',
                'section' => 'required|string',
                'settings' => 'required|array',
            ]);

            $page = $request->input('page');
            $section = $request->input('section');
            $settings = $request->input('settings');

            // Handle file uploads
            if ($request->hasFile('settings')) {
                foreach ($request->file('settings') as $key => $file) {
                    if ($file && $file->isValid()) {
                        $filename = time() . '_' . $key . '.' . $file->getClientOriginalExtension();
                        $file->storeAs('section-settings', $filename, 'public');
                        $settings[$key] = $filename;
                    }
                }
            }

            // Update settings
            SectionSetting::bulkUpdate($page, $section, $settings);

            // Return JSON for AJAX requests
            if ($request->ajax() || $request->wantsJson() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
                return response()->json(['success' => true, 'message' => 'Section settings updated successfully!']);
            }

            return redirect()->back()->with('success', 'Section settings updated successfully!');
        } catch (\Illuminate\Validation\ValidationException $e) {
            if ($request->ajax() || $request->wantsJson() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
                return response()->json(['success' => false, 'message' => 'Validation failed: ' . implode(', ', $e->validator->errors()->all())], 422);
            }
            throw $e;
        } catch (\Exception $e) {
            \Log::error('Section settings update error: ' . $e->getMessage());
            if ($request->ajax() || $request->wantsJson() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
                return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 500);
            }
            return redirect()->back()->with('error', 'Error updating settings: ' . $e->getMessage());
        }
    }

    /**
     * Delete a specific setting
     */
    public function delete(Request $request)
    {
        $request->validate([
            'page' => 'required|string',
            'section' => 'required|string',
            'key' => 'required|string',
        ]);

        SectionSetting::deleteSetting($request->page, $request->section, $request->key);

        return redirect()->back()->with('success', 'Setting deleted successfully!');
    }

    /**
     * Get settings for a specific page and section (AJAX)
     */
    public function getSettings(Request $request)
    {
        try {
            $request->validate([
                'page' => 'required|string',
                'section' => 'required|string',
            ]);

            $settings = SectionSetting::getByPageAndSection($request->page, $request->section);

            return response()->json($settings);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['error' => 'Validation failed: ' . implode(', ', $e->validator->errors()->all())], 422);
        } catch (\Exception $e) {
            \Log::error('Section settings get error: ' . $e->getMessage());
            return response()->json(['error' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Reset settings to defaults
     */
    public function resetDefaults(Request $request)
    {
        try {
            $request->validate([
                'page' => 'required|string',
                'section' => 'required|string',
            ]);

            $page = $request->input('page');
            $section = $request->input('section');

            // Delete all settings for this page and section
            SectionSetting::where('page', $page)
                ->where('section', $section)
                ->delete();

            // Clear cache
            Cache::forget("section_settings_{$page}_{$section}");

            // Return JSON for AJAX requests
            if ($request->ajax() || $request->wantsJson() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
                return response()->json(['success' => true, 'message' => 'Settings reset to defaults successfully!']);
            }

            return redirect()->back()->with('success', 'Settings reset to defaults successfully!');
        } catch (\Illuminate\Validation\ValidationException $e) {
            if ($request->ajax() || $request->wantsJson() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
                return response()->json(['success' => false, 'message' => 'Validation failed: ' . implode(', ', $e->validator->errors()->all())], 422);
            }
            throw $e;
        } catch (\Exception $e) {
            \Log::error('Section settings reset error: ' . $e->getMessage());
            if ($request->ajax() || $request->wantsJson() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
                return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 500);
            }
            return redirect()->back()->with('error', 'Error resetting settings: ' . $e->getMessage());
        }
    }
}
