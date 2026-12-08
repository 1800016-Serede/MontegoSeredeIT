<?php

namespace App\Mail;

use App\Models\EmailTemplate;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class DatabaseMailable extends Mailable
{
    use Queueable, SerializesModels;

    protected string $templateName;
    protected array $data;
    protected ?EmailTemplate $template = null;
    protected string $fallbackView;
    protected array $fallbackViewData;

    /**
     * Create a new message instance.
     * 
     * @param string $templateName The template name (e.g., 'booking_confirmation')
     * @param array $data Data to pass to the template placeholders
     * @param string $fallbackView Fallback Blade view if template not found
     * @param array $fallbackViewData Data for the fallback view
     */
    public function __construct(string $templateName, array $data = [], string $fallbackView = '', array $fallbackViewData = [])
    {
        $this->templateName = $templateName;
        $this->data = $data;
        $this->fallbackView = $fallbackView;
        $this->fallbackViewData = $fallbackViewData;
        
        // Add common data
        $this->data['app_name'] = $this->data['app_name'] ?? config('app.name', 'Milestour');
        $this->data['support_email'] = $this->data['support_email'] ?? config('mail.from.address', 'support@milestour.com');
        
        // Try to load the template
        $this->template = EmailTemplate::getTemplate($templateName);
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $subject = $this->template 
            ? $this->template->renderSubject($this->data)
            : ($this->fallbackViewData['subject'] ?? 'Notification from ' . config('app.name'));

        return new Envelope(
            subject: $subject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        // If template exists, use it
        if ($this->template) {
            return new Content(
                htmlString: $this->template->render($this->data),
            );
        }

        // Fallback to Blade view
        if ($this->fallbackView) {
            Log::info("Email template '{$this->templateName}' not found, using fallback view: {$this->fallbackView}");
            return new Content(
                view: $this->fallbackView,
                with: $this->fallbackViewData,
            );
        }

        // Last resort - simple text message
        Log::warning("No email template or fallback view for '{$this->templateName}'");
        return new Content(
            htmlString: '<p>Thank you for your action. This is an automated message from ' . config('app.name') . '.</p>',
        );
    }

    /**
     * Get the attachments for the message.
     */
    public function attachments(): array
    {
        return [];
    }
}
