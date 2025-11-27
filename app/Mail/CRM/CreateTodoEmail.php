<?php

namespace App\Mail\CRM;

use App\Models\CRM\CrmTodo;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use App\Mail\Mailer\Mailer;

class CreateTodoEmail extends Mailer
{
    use Queueable, SerializesModels;

    public $seller;
    public $todoTask;
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(CrmTodo $todo, User $seller)
    {
        $this->todoTask = $todo;
        $this->seller = $seller;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->to($this->seller->email)
            ->subject('Invite to ' . $this->todoTask->header)
            ->view('emails.crm.create-todo');
    }
}
