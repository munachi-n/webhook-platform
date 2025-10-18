<?php
namespace App\Actions;

use Illuminate\Support\Facades\Mail;

class EmailAction
{
    public function run($event, array $config): bool
    {
        $to = $config['to'];
        $subject = $config['subject'];
        $body = $config['body'] ?? json_encode($event->data);

        try {
            Mail::raw($body, function ($message) use ($to, $subject) {
                $message->to($to)->subject($subject);
            });
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }
}
