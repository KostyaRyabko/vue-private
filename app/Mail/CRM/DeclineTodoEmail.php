<?php

namespace App\Mail\CRM;

use App\Models\CRM\CrmTodo;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use App\Mail\Mailer\Mailer;

class DeclineTodoEmail extends Mailer
{
    use Queueable, SerializesModels;

    public $currentUser;
    public $todoTask;
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(CrmTodo $todo, User $currentUser)
    {
        $this->todoTask = $todo;
        $this->currentUser = $currentUser;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->to($this->todoTask->author->email)
            ->subject('Decline ' . $this->todoTask->header)
            ->view('emails.crm.decline-todo');
    }
}
