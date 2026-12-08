<?php

namespace App\Http\Controllers;

use App\Models\EmailTemplate;
use Illuminate\Http\Request;

class AdminEmailTemplatesController extends Controller
{
    /**
     * Display list of email templates.
     */
    public function index()
    {
        $templates = EmailTemplate::orderBy('label')->get();
        return view('admin.email-templates.index', compact('templates'));
    }

    /**
     * Show edit form for a template.
     */
    public function edit($id)
    {
        $template = EmailTemplate::findOrFail($id);
        return view('admin.email-templates.edit', compact('template'));
    }

    /**
     * Update a template.
     */
    public function update(Request $request, $id)
    {
        $template = EmailTemplate::findOrFail($id);

        $validated = $request->validate([
            'subject' => 'required|string|max:255',
            'body' => 'required|string',
            'description' => 'nullable|string|max:500',
            'is_active' => 'boolean',
        ]);

        $template->update([
            'subject' => $validated['subject'],
            'body' => $validated['body'],
            'description' => $validated['description'] ?? $template->description,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.email-templates.index')
            ->with('success', 'Email template updated successfully!');
    }

    /**
     * Preview a template with sample data.
     */
    public function preview($id)
    {
        $template = EmailTemplate::findOrFail($id);
        
        // Generate sample data based on available placeholders
        $sampleData = $this->getSampleData($template);
        
        $subject = $template->renderSubject($sampleData);
        $body = $template->render($sampleData);
        
        return view('admin.email-templates.preview', compact('template', 'subject', 'body', 'sampleData'));
    }

    /**
     * Reset a template to its default.
     */
    public function reset($id)
    {
        $template = EmailTemplate::findOrFail($id);
        $defaults = EmailTemplate::getDefaultTemplates();
        
        $default = collect($defaults)->firstWhere('name', $template->name);
        
        if ($default) {
            $template->update([
                'subject' => $default['subject'],
                'body' => $default['body'],
                'description' => $default['description'],
                'available_placeholders' => $default['available_placeholders'],
            ]);
            
            return redirect()->route('admin.email-templates.edit', $id)
                ->with('success', 'Template reset to default successfully!');
        }
        
        return redirect()->route('admin.email-templates.edit', $id)
            ->with('error', 'No default template found for this email.');
    }

    /**
     * Send a test email.
     */
    public function sendTest(Request $request, $id)
    {
        $template = EmailTemplate::findOrFail($id);
        
        $validated = $request->validate([
            'test_email' => 'required|email',
        ]);
        
        try {
            $sampleData = $this->getSampleData($template);
            $subject = $template->renderSubject($sampleData);
            $body = $template->render($sampleData);
            
            \Mail::html($body, function ($message) use ($validated, $subject) {
                $message->to($validated['test_email'])
                    ->subject('[TEST] ' . $subject);
            });
            
            return redirect()->route('admin.email-templates.edit', $id)
                ->with('success', 'Test email sent to ' . $validated['test_email']);
        } catch (\Exception $e) {
            return redirect()->route('admin.email-templates.edit', $id)
                ->with('error', 'Failed to send test email: ' . $e->getMessage());
        }
    }

    /**
     * Get sample data for preview/testing.
     */
    private function getSampleData(EmailTemplate $template): array
    {
        $placeholders = $template->available_placeholders ?? [];
        $sampleData = [
            'app_name' => config('app.name', 'Milestour'),
            'support_email' => 'support@milestour.com',
        ];
        
        // Sample values for common placeholders
        $samples = [
            'customer_name' => 'John Doe',
            'user_name' => 'John Doe',
            'booking_id' => 'BK-' . rand(100000, 999999),
            'booking_type' => 'Flight',
            'booking_details' => '<div class="detail-row"><span>Route:</span><strong>Nairobi → Dubai</strong></div>',
            'amount_paid' => number_format(1250.00, 2),
            'currency' => 'USD',
            'payment_method' => 'Credit Card (Stripe)',
            'pnr' => '<p><strong>PNR:</strong> ABC123</p>',
            'passengers' => '<ul><li>John Doe (Adult)</li><li>Jane Doe (Adult)</li></ul>',
            'departure_city' => 'NBO',
            'arrival_city' => 'DXB',
            'departure_date' => date('l, F j, Y', strtotime('+7 days')),
            'departure_time' => '10:30 AM',
            'arrival_time' => '4:45 PM',
            'airline' => 'Kenya Airways',
            'flight_number' => 'KQ 310',
            'tour_name' => 'Maasai Mara Safari Adventure',
            'tour_date' => date('l, F j, Y', strtotime('+14 days')),
            'tour_time' => '6:00 AM',
            'meeting_point' => 'Hotel lobby pickup - we\'ll confirm exact time 24h before',
            'duration' => '3 days / 2 nights',
            'guests' => '2 Adults',
            'reset_link' => url('/password/reset/sample-token'),
            'expiry_time' => '60 minutes',
            'email' => 'john.doe@example.com',
            'login_url' => url('/login'),
        ];
        
        foreach ($placeholders as $key => $description) {
            if (isset($samples[$key])) {
                $sampleData[$key] = $samples[$key];
            } else {
                $sampleData[$key] = '[' . $key . ']';
            }
        }
        
        return $sampleData;
    }
}
