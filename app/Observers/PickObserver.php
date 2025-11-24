<?php

namespace App\Observers;

use App\Models\Pick;
use App\Traits\WhatsApp;

class PickObserver
{
    use WhatsApp;
    public function created(Pick $pick): void
    {
        $exist = Pick::where('student_id', $pick->student_id)
            ->whereDate('created_at', now()->toDateString())
            ->where('id', '!=', $pick->id)->whereNot('id', $pick->id)->first();
        if ($exist) {
            $exist->delete();
        } else {
            $this->notify($pick);
        }
    }
}
