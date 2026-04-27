<?php

namespace App\Notifications;

use App\Models\LeaveRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewLeaveRequestSubmitted extends Notification
{
    use Queueable;

    public function __construct(protected LeaveRequest $leaveRequest)
    {
    }

    public function via($notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject(__('New Leave Request Submitted'))
            ->line(__('A new leave request has been submitted by :employee.', [
                'employee' => $this->leaveRequest->employee->name,
            ]))
            ->line(__('Leave type: :type', ['type' => ucfirst($this->leaveRequest->type)]))
            ->line(__('Period: :start to :end', [
                'start' => $this->leaveRequest->start_date,
                'end' => $this->leaveRequest->end_date,
            ]))
            ->action(__('Review Request'), url(route('leaves.index')))
            ->line(__('Please review and approve or reject the request.'));
    }

    public function toArray($notifiable): array
    {
        return [
            'leave_request_id' => $this->leaveRequest->id,
            'employee' => $this->leaveRequest->employee->name,
            'status' => $this->leaveRequest->status,
        ];
    }
}
