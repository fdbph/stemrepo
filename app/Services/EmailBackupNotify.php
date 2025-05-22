<?php

	namespace App\Services;

	use Spatie\Backup\Notifications\Notifiable;

    class EmailBackupNotify extends Notifiable
	{

        public function routeNotificationForMail(): string | array
        {
            return []; // Return an empty array to avoid sending mail
        }

	}
