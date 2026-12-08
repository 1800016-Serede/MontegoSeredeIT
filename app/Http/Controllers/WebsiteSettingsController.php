<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;
use Illuminate\Support\Facades\Storage;

class WebsiteSettingsController extends Controller
{
    public function index()
    {
        // Get homepage theme
        $homepageTheme = Setting::getValue('homepage_theme', 'index');

        // Get current slider images for each page
        $pages = [
            'homepage' => 'Homepage',
            'flights' => 'Flights',
            'hotels' => 'Hotels',
            'cars' => 'Cars',
            'trains' => 'Trains',
            'tours' => 'Tours',
            'buses' => 'Buses',
            'esim' => 'eSIM',
            'cruises' => 'Cruises',
            'resources' => 'Resources',
            'faqs' => 'FAQs',
            'contact' => 'Contact Us'
        ];

        $pageSliders = [];
        foreach ($pages as $key => $name) {
            $sliders = json_decode(Setting::getValue($key . '_sliders', '[]'), true);
            // Ensure we have 4 slots
            while (count($sliders) < 4) {
                $sliders[] = null;
            }
            $pageSliders[$key] = $sliders;
        }

        // Get available homepage themes
        $availableThemes = [
            'index' => 'Theme 1 (Default)',
            'index-2' => 'Theme 2',
            'index-3' => 'Theme 3',
            'index-4' => 'Theme 4',
            'index-5' => 'Theme 5',
            'index-6' => 'Theme 6',
            'index-7' => 'Theme 7',
            'index-rtl' => 'RTL Theme'
        ];

        // Get theme settings
        $theme = Setting::getValue('theme', 'light');

        // Get flight pricing settings
        $flightTaxRate = Setting::getValue('flight_tax_rate', 0);
        $flightTaxEnabled = Setting::getValue('flight_tax_enabled', false);
        $flightDiscountEnabled = Setting::getValue('flight_discount_enabled', false);
        $flightDiscountRate = Setting::getValue('flight_discount_rate', 0);
        $flightMarkupRate = Setting::getValue('flight_markup_rate', 0);

        return view('admin.website-settings', compact('pageSliders', 'pages', 'homepageTheme', 'availableThemes', 'theme', 'flightTaxRate', 'flightTaxEnabled', 'flightDiscountEnabled', 'flightDiscountRate', 'flightMarkupRate'));
    }

    public function updateSliders(Request $request, $page)
    {
        $request->validate([
            'sliders.*' => 'nullable|file|mimes:jpeg,png,jpg,gif,mp4|max:20480', // 20MB max (increased for videos)
        ]);

        $currentSliders = json_decode(Setting::getValue($page . '_sliders', '[]'), true);

        // Handle new uploads and keep existing ones
        $updatedSliders = [];
        for ($i = 0; $i < 4; $i++) {
            if ($request->hasFile("sliders.{$i}")) {
                // Delete old image if exists
                if (isset($currentSliders[$i]) && $currentSliders[$i]) {
                    Storage::disk('public')->delete($currentSliders[$i]);
                }

                // Store new image
                $file = $request->file("sliders.{$i}");
                $filename = $page . '_slider_' . ($i + 1) . '_' . time() . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('sliders', $filename, 'public');

                $updatedSliders[] = $path;
            } elseif (isset($currentSliders[$i])) {
                // Keep existing image
                $updatedSliders[] = $currentSliders[$i];
            } else {
                $updatedSliders[] = null;
            }
        }

        // Remove null values at the end
        while (count($updatedSliders) > 0 && end($updatedSliders) === null) {
            array_pop($updatedSliders);
        }

        Setting::setValue($page . '_sliders', json_encode($updatedSliders), 'appearance', ucfirst($page) . ' slider images');

        return redirect()->back()->with('success', ucfirst($page) . ' slider images updated successfully!');
    }

    public function deleteSlider(Request $request, $page, $index)
    {
        $currentSliders = json_decode(Setting::getValue($page . '_sliders', '[]'), true);

        if (isset($currentSliders[$index]) && $currentSliders[$index]) {
            // Delete the file
            Storage::disk('public')->delete($currentSliders[$index]);

            // Remove from array
            unset($currentSliders[$index]);

            // Reindex array
            $currentSliders = array_values($currentSliders);

            Setting::setValue($page . '_sliders', json_encode($currentSliders), 'appearance', ucfirst($page) . ' slider images');
        }

        return redirect()->back()->with('success', ucfirst($page) . ' slider image deleted successfully!');
    }

    public function updateTheme(Request $request)
    {
        $request->validate([
            'theme' => 'required|in:light,dark',
        ]);

        Setting::setValue('theme', $request->theme, 'appearance', 'Website theme setting');

        return redirect()->back()->with('success', 'Theme updated successfully!');
    }

    public function updateHomepageTheme(Request $request)
    {
        $request->validate([
            'homepage_theme' => 'required|string',
        ]);

        $availableThemes = ['index', 'index-2', 'index-3', 'index-4', 'index-5', 'index-6', 'index-7', 'index-rtl'];

        if (!in_array($request->homepage_theme, $availableThemes)) {
            return redirect()->back()->with('error', 'Invalid homepage theme selected.');
        }

        Setting::setValue('homepage_theme', $request->homepage_theme, 'appearance', 'Homepage theme selection');

        return redirect()->back()->with('success', 'Homepage theme updated successfully!');
    }

    public function updateBackgrounds(Request $request)
    {
        $request->validate([
            'client_section_bg' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:15360',
            'update_section_bg' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:15360',
            'about_section_bg1' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:15360',
            'about_section_bg2' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:15360',
            'testimonial_section_bg' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:15360',
            'footer_image' => 'nullable|file|mimes:jpeg,png,jpg,gif,svg|max:15360',
        ]);

        $backgroundFields = [
            'client_section_bg',
            'update_section_bg',
            'about_section_bg1',
            'about_section_bg2',
            'testimonial_section_bg',
            'footer_image'
        ];

        foreach ($backgroundFields as $field) {
            if ($request->hasFile($field)) {
                // Delete old image if exists
                $oldImage = Setting::getValue($field);
                if ($oldImage && Storage::disk('public')->exists($oldImage)) {
                    Storage::disk('public')->delete($oldImage);
                }

                // Store new image
                $file = $request->file($field);
                $filename = 'backgrounds/' . $field . '_' . time() . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('backgrounds', $filename, 'public');

                Setting::setValue($field, $path, 'appearance', ucfirst(str_replace('_', ' ', $field)));
            }
        }

        return redirect()->back()->with('success', 'Background images updated successfully!');
    }

    public function deleteBackground(Request $request, $backgroundKey)
    {
        $validKeys = [
            'client_section_bg',
            'update_section_bg',
            'about_section_bg1',
            'about_section_bg2',
            'testimonial_section_bg',
            'footer_image'
        ];

        if (!in_array($backgroundKey, $validKeys)) {
            return redirect()->back()->with('error', 'Invalid background key.');
        }

        $imagePath = Setting::getValue($backgroundKey);
        if ($imagePath && Storage::disk('public')->exists($imagePath)) {
            Storage::disk('public')->delete($imagePath);
            Setting::setValue($backgroundKey, null, 'appearance', ucfirst(str_replace('_', ' ', $backgroundKey)));
        }

        return redirect()->back()->with('success', 'Background image deleted successfully!');
    }

    public function updateSliderContent(Request $request)
    {
        $request->validate([
            'slider_title' => 'required|string|max:500',
            'slider_description' => 'required|string|max:1000',
        ]);

        Setting::setValue('slider_title', $request->slider_title, 'appearance', 'Homepage slider title');
        Setting::setValue('slider_description', $request->slider_description, 'appearance', 'Homepage slider description');

        return redirect()->back()->with('success', 'Slider content updated successfully!');
    }

    public function updateFlightPricing(Request $request)
    {
        $request->validate([
            'flight_tax_rate' => 'required|numeric|min:0|max:100',
            'flight_discount_rate' => 'required|numeric|min:0|max:100',
            'flight_markup_rate' => 'required|numeric|min:0|max:100',
            'flight_tax_enabled' => 'nullable|boolean',
            'flight_discount_enabled' => 'nullable|boolean',
        ]);

        Setting::setValue('flight_tax_rate', $request->flight_tax_rate, 'flight_pricing', 'Flight tax rate percentage');
        Setting::setValue('flight_discount_rate', $request->flight_discount_rate, 'flight_pricing', 'Flight discount rate percentage');
        Setting::setValue('flight_markup_rate', $request->flight_markup_rate, 'flight_pricing', 'Flight markup/profit margin percentage');
        Setting::setValue('flight_tax_enabled', $request->boolean('flight_tax_enabled', false), 'flight_pricing', 'Enable flight tax display');
        Setting::setValue('flight_discount_enabled', $request->boolean('flight_discount_enabled', false), 'flight_pricing', 'Enable flight discount display');

        return redirect()->back()->with('success', 'Flight pricing settings updated successfully!');
    }

    /**
     * Update Montego Vacations Hero Settings
     */
    public function updateMontegoHero(Request $request)
    {
        $request->validate([
            'montego_hero_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'montego_hero_badge_text' => 'nullable|string|max:100',
            'montego_hero_price_label' => 'nullable|string|max:50',
            'montego_hero_price_amount' => 'nullable|string|max:50',
            'montego_hero_price_subtext' => 'nullable|string|max:100',
            'montego_hero_secondary_label' => 'nullable|string|max:50',
            'montego_hero_secondary_amount' => 'nullable|string|max:50',
            'montego_hero_secondary_subtext' => 'nullable|string|max:100',
            'montego_hero_subtitle' => 'nullable|string|max:500',
            'montego_hero_button_text' => 'nullable|string|max:50',
            'montego_hero_button_url' => 'nullable|string|max:255',
            'montego_hero_disclaimer' => 'nullable|string|max:500',
            'montego_hero_use_image' => 'nullable|boolean',
        ]);

        // Handle image upload
        if ($request->hasFile('montego_hero_image')) {
            // Delete old image if exists
            $oldImage = Setting::getValue('montego_hero_image');
            if ($oldImage && Storage::disk('public')->exists($oldImage)) {
                Storage::disk('public')->delete($oldImage);
            }

            // Store new image
            $file = $request->file('montego_hero_image');
            $filename = 'montego_hero_' . time() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('hero-banners', $filename, 'public');
            Setting::setValue('montego_hero_image', $path, 'montego_vacations', 'Montego Vacations hero banner image');
        }

        // Save text settings
        Setting::setValue('montego_hero_badge_text', $request->montego_hero_badge_text ?? 'SITEWIDE DEAL!', 'montego_vacations', 'Montego hero badge text');
        Setting::setValue('montego_hero_price_label', $request->montego_hero_price_label ?? 'Up to', 'montego_vacations', 'Montego hero price label');
        Setting::setValue('montego_hero_price_amount', $request->montego_hero_price_amount ?? '$1,200', 'montego_vacations', 'Montego hero price amount');
        Setting::setValue('montego_hero_price_subtext', $request->montego_hero_price_subtext ?? 'off flights + hotel', 'montego_vacations', 'Montego hero price subtext');
        Setting::setValue('montego_hero_secondary_label', $request->montego_hero_secondary_label ?? 'Only', 'montego_vacations', 'Montego hero secondary label');
        Setting::setValue('montego_hero_secondary_amount', $request->montego_hero_secondary_amount ?? '$99', 'montego_vacations', 'Montego hero secondary amount');
        Setting::setValue('montego_hero_secondary_subtext', $request->montego_hero_secondary_subtext ?? 'deposit', 'montego_vacations', 'Montego hero secondary subtext');
        Setting::setValue('montego_hero_subtitle', $request->montego_hero_subtitle ?? 'Love is in the air and so are the savings. Plus, get up to 50% off the flight portion of your package.', 'montego_vacations', 'Montego hero subtitle');
        Setting::setValue('montego_hero_button_text', $request->montego_hero_button_text ?? 'Book now', 'montego_vacations', 'Montego hero button text');
        Setting::setValue('montego_hero_button_url', $request->montego_hero_button_url ?? '', 'montego_vacations', 'Montego hero button URL');
        Setting::setValue('montego_hero_disclaimer', $request->montego_hero_disclaimer ?? 'Book by 2/11 for travel 2/6 - 12/31. Min. spend required for up to $1,200 off promotion. Deposits are non-refundable.', 'montego_vacations', 'Montego hero disclaimer text');
        Setting::setValue('montego_hero_use_image', $request->boolean('montego_hero_use_image', false), 'montego_vacations', 'Use hero image instead of gradient');

        return redirect()->back()->with('success', 'Montego Vacations hero settings updated successfully!');
    }

    /**
     * Delete Montego Vacations Hero Image
     */
    public function deleteMontegoHeroImage(Request $request)
    {
        $imagePath = Setting::getValue('montego_hero_image');
        if ($imagePath && Storage::disk('public')->exists($imagePath)) {
            Storage::disk('public')->delete($imagePath);
            Setting::setValue('montego_hero_image', null, 'montego_vacations', 'Montego Vacations hero banner image');
        }

        return redirect()->back()->with('success', 'Montego Vacations hero image deleted successfully!');
    }

    /**
     * Update Flight Grid Hero Image
     */
    public function updateFlightGridHeroImage(Request $request)
    {
        $request->validate([
            'flight_grid_hero_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
        ]);

        // Handle image upload
        if ($request->hasFile('flight_grid_hero_image')) {
            // Delete old image if exists
            $oldImage = Setting::getValue('flight_grid_hero_image');
            if ($oldImage && Storage::disk('public')->exists($oldImage)) {
                Storage::disk('public')->delete($oldImage);
            }

            // Store new image
            $file = $request->file('flight_grid_hero_image');
            $filename = 'flight_grid_hero_' . time() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('hero-banners', $filename, 'public');
            Setting::setValue('flight_grid_hero_image', $path, 'hero_banners', 'Flight grid hero banner image');
        }

        return redirect()->back()->with('success', 'Flight grid hero image updated successfully!');
    }

    /**
     * Delete Flight Grid Hero Image
     */
    public function deleteFlightGridHeroImage(Request $request)
    {
        $imagePath = Setting::getValue('flight_grid_hero_image');
        if ($imagePath && Storage::disk('public')->exists($imagePath)) {
            Storage::disk('public')->delete($imagePath);
            Setting::setValue('flight_grid_hero_image', null, 'hero_banners', 'Flight grid hero banner image');
        }

        return redirect()->back()->with('success', 'Flight grid hero image deleted successfully!');
    }

    /**
     * Update Flight List Hero Image
     */
    public function updateFlightListHeroImage(Request $request)
    {
        $request->validate([
            'flight_list_hero_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
        ]);

        // Handle image upload
        if ($request->hasFile('flight_list_hero_image')) {
            // Delete old image if exists
            $oldImage = Setting::getValue('flight_list_hero_image');
            if ($oldImage && Storage::disk('public')->exists($oldImage)) {
                Storage::disk('public')->delete($oldImage);
            }

            // Store new image
            $file = $request->file('flight_list_hero_image');
            $filename = 'flight_list_hero_' . time() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('hero-banners', $filename, 'public');
            Setting::setValue('flight_list_hero_image', $path, 'hero_banners', 'Flight list hero banner image');
        }

        return redirect()->back()->with('success', 'Flight list hero image updated successfully!');
    }

    /**
     * Delete Flight List Hero Image
     */
    public function deleteFlightListHeroImage(Request $request)
    {
        $imagePath = Setting::getValue('flight_list_hero_image');
        if ($imagePath && Storage::disk('public')->exists($imagePath)) {
            Storage::disk('public')->delete($imagePath);
            Setting::setValue('flight_list_hero_image', null, 'hero_banners', 'Flight list hero banner image');
        }

        return redirect()->back()->with('success', 'Flight list hero image deleted successfully!');
    }

    /**
     * Update Hotels Hero Image
     */
    public function updateHotelsHeroImage(Request $request)
    {
        $request->validate([
            'hotels_hero_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
        ]);

        // Handle image upload
        if ($request->hasFile('hotels_hero_image')) {
            // Delete old image if exists
            $oldImage = Setting::getValue('hotels_hero_image');
            if ($oldImage && Storage::disk('public')->exists($oldImage)) {
                Storage::disk('public')->delete($oldImage);
            }

            // Store new image
            $file = $request->file('hotels_hero_image');
            $filename = 'hotels_hero_' . time() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('hero-banners', $filename, 'public');
            Setting::setValue('hotels_hero_image', $path, 'hero_banners', 'Hotels hero banner image');
        }

        return redirect()->back()->with('success', 'Hotels hero image updated successfully!');
    }

    /**
     * Delete Hotels Hero Image
     */
    public function deleteHotelsHeroImage(Request $request)
    {
        $imagePath = Setting::getValue('hotels_hero_image');
        if ($imagePath && Storage::disk('public')->exists($imagePath)) {
            Storage::disk('public')->delete($imagePath);
            Setting::setValue('hotels_hero_image', null, 'hero_banners', 'Hotels hero banner image');
        }

        return redirect()->back()->with('success', 'Hotels hero image deleted successfully!');
    }

    /**
     * Update Car Grid Hero Image
     */
    public function updateCarGridHeroImage(Request $request)
    {
        $request->validate([
            'car_grid_hero_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
        ]);

        // Handle image upload
        if ($request->hasFile('car_grid_hero_image')) {
            // Delete old image if exists
            $oldImage = Setting::getValue('car_grid_hero_image');
            if ($oldImage && Storage::disk('public')->exists($oldImage)) {
                Storage::disk('public')->delete($oldImage);
            }

            // Store new image
            $file = $request->file('car_grid_hero_image');
            $filename = 'car_grid_hero_' . time() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('hero-banners', $filename, 'public');
            Setting::setValue('car_grid_hero_image', $path, 'hero_banners', 'Car grid hero banner image');
        }

        return redirect()->back()->with('success', 'Car grid hero image updated successfully!');
    }

    /**
     * Delete Car Grid Hero Image
     */
    public function deleteCarGridHeroImage(Request $request)
    {
        $imagePath = Setting::getValue('car_grid_hero_image');
        if ($imagePath && Storage::disk('public')->exists($imagePath)) {
            Storage::disk('public')->delete($imagePath);
            Setting::setValue('car_grid_hero_image', null, 'hero_banners', 'Car grid hero banner image');
        }

        return redirect()->back()->with('success', 'Car grid hero image deleted successfully!');
    }

    /**
     * Update Car List Hero Image
     */
    public function updateCarListHeroImage(Request $request)
    {
        $request->validate([
            'car_list_hero_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
        ]);

        // Handle image upload
        if ($request->hasFile('car_list_hero_image')) {
            // Delete old image if exists
            $oldImage = Setting::getValue('car_list_hero_image');
            if ($oldImage && Storage::disk('public')->exists($oldImage)) {
                Storage::disk('public')->delete($oldImage);
            }

            // Store new image
            $file = $request->file('car_list_hero_image');
            $filename = 'car_list_hero_' . time() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('hero-banners', $filename, 'public');
            Setting::setValue('car_list_hero_image', $path, 'hero_banners', 'Car list hero banner image');
        }

        return redirect()->back()->with('success', 'Car list hero image updated successfully!');
    }

    /**
     * Delete Car List Hero Image
     */
    public function deleteCarListHeroImage(Request $request)
    {
        $imagePath = Setting::getValue('car_list_hero_image');
        if ($imagePath && Storage::disk('public')->exists($imagePath)) {
            Storage::disk('public')->delete($imagePath);
            Setting::setValue('car_list_hero_image', null, 'hero_banners', 'Car list hero banner image');
        }

        return redirect()->back()->with('success', 'Car list hero image deleted successfully!');
    }

    /**
     * Update Tour Grid Hero Image
     */
    public function updateTourGridHeroImage(Request $request)
    {
        $request->validate([
            'tour_grid_hero_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
        ]);

        // Handle image upload
        if ($request->hasFile('tour_grid_hero_image')) {
            // Delete old image if exists
            $oldImage = Setting::getValue('tour_grid_hero_image');
            if ($oldImage && Storage::disk('public')->exists($oldImage)) {
                Storage::disk('public')->delete($oldImage);
            }

            // Store new image
            $file = $request->file('tour_grid_hero_image');
            $filename = 'tour_grid_hero_' . time() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('hero-banners', $filename, 'public');
            Setting::setValue('tour_grid_hero_image', $path, 'hero_banners', 'Tour grid hero banner image');
        }

        return redirect()->back()->with('success', 'Tour grid hero image updated successfully!');
    }

    /**
     * Delete Tour Grid Hero Image
     */
    public function deleteTourGridHeroImage(Request $request)
    {
        $imagePath = Setting::getValue('tour_grid_hero_image');
        if ($imagePath && Storage::disk('public')->exists($imagePath)) {
            Storage::disk('public')->delete($imagePath);
            Setting::setValue('tour_grid_hero_image', null, 'hero_banners', 'Tour grid hero banner image');
        }

        return redirect()->back()->with('success', 'Tour grid hero image deleted successfully!');
    }

    /**
     * Update Tour List Hero Image
     */
    public function updateTourListHeroImage(Request $request)
    {
        $request->validate([
            'tour_list_hero_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
        ]);

        // Handle image upload
        if ($request->hasFile('tour_list_hero_image')) {
            // Delete old image if exists
            $oldImage = Setting::getValue('tour_list_hero_image');
            if ($oldImage && Storage::disk('public')->exists($oldImage)) {
                Storage::disk('public')->delete($oldImage);
            }

            // Store new image
            $file = $request->file('tour_list_hero_image');
            $filename = 'tour_list_hero_' . time() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('hero-banners', $filename, 'public');
            Setting::setValue('tour_list_hero_image', $path, 'hero_banners', 'Tour list hero banner image');
        }

        return redirect()->back()->with('success', 'Tour list hero image updated successfully!');
    }

    /**
     * Delete Tour List Hero Image
     */
    public function deleteTourListHeroImage(Request $request)
    {
        $imagePath = Setting::getValue('tour_list_hero_image');
        if ($imagePath && Storage::disk('public')->exists($imagePath)) {
            Storage::disk('public')->delete($imagePath);
            Setting::setValue('tour_list_hero_image', null, 'hero_banners', 'Tour list hero banner image');
        }

        return redirect()->back()->with('success', 'Tour list hero image deleted successfully!');
    }
}
