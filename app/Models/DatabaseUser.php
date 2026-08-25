<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class DatabaseUser extends Model
{
    protected $fillable = ['website_id', 'username', 'password'];
    
    protected $hidden = ['password'];

    public function website(): BelongsTo
    {
        return $this->belongsTo(Website::class);
    }

    public function databases(): BelongsToMany
    {
        return $this->belongsToMany(Database::class, 'database_database_user')
                    ->withPivot('privileges');
    }
}
