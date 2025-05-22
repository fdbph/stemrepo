<?php

    namespace App\Listeners;

    use App\Models\AuditTrail;
    use Illuminate\Contracts\Queue\ShouldQueue;
    use Illuminate\Queue\InteractsWithQueue;

    class LogAuditTrailListener
    {
        /**
         * Create the event listener.
         *
         * @return void
         */
        public function __construct()
        {
            //
        }

        /**
         * Handle the event.
         *
         * @param object $event
         * @return void
         */
        public function handle($event)
        {
            $data = (object)$event->data;

            AuditTrail::create([
                'user_id' => $data->user_id,
                'action'  => $data->action
            ]);


        }
    }
