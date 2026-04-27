<?php

namespace App\Notifications;

use App\Models\LeaveRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class LeaveRequestStatusChanged extends Notification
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
            ->subject(__('Leave Request :status', ['status' => ucfirst($this->leaveRequest->status)]))
            ->line(__('Your leave request from :start to :end has been :status.', [
                'start' => $this->leaveRequest->start_date,
                'end' => $this->leaveRequest->end_date,
                'status' => $this->leaveRequest->status,
            ]))
            ->line(__('Leave type: :type', ['type' => ucfirst($this->leaveRequest->type)]))
            ->line(__('Requested days: :days', ['days' => $this->leaveRequest->requested_days]))
            ->line(__('Comments: :comment', ['comment' => $this->leaveRequest->admin_comment ?? __('None')]))
            ->action(__('View Leave Requests'), url(route('leaves.index')))
            ->line(__('Thank you for using our attendance and leave system.'));
    }

    public function toArray($notifiable): array
    {
        return [
            'leave_request_id' => $this->leaveRequest->id,
            'status' => $this->leaveRequest->status,
            'start_date' => $this->leaveRequest->start_date,
            'end_date' => $this->leaveRequest->end_date,
            'comment' => $this->leaveRequest->admin_comment,
        ];
    }
}
