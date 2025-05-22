<?php

    namespace App\Models;

    use Illuminate\Database\Eloquent\Factories\HasFactory;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\Relations\BelongsTo;
    use Illuminate\Database\Eloquent\SoftDeletes;

    class AuditTrail extends Model
    {
        use HasFactory;
        use Uuid;

        public $incrementing = false;
        protected $keyType = 'string';

        protected $guarded = [];
        protected $table = 'audit_trails';


        public function User(): BelongsTo
        {
            return $this->belongsTo(User::class);
        }

        public function getUsername()
        {
            return $this->user->username;
        }

        public function getUserCompleteName() : string {
            return $this->user->getCompleteName();
        }

        public function getUserRole()
        {
            return $this->user->getPosition();
        }

        public function getAction(): string {
            $text = $this->action;
            $maxLength = 50;
            if (strlen($text) > $maxLength) {
                // Truncate the text and add ellipsis
                return substr($text, 0, $maxLength) . '...';
            }
            // Return the original text if it's within the limit
            return $text;

        }


    }
