<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use EloquentFilter\Filterable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Http\FileHelpers;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Cache;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, FileHelpers, HasRoles, Filterable;

    /**
     * scope to remove logged in user from the list 
     */
    public function scopeNotMe(Builder $query)
    {
        return $query->where('id', '!=', auth()->id());
    }


    protected $guard_name = 'web';
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'reference',
        'auth',
        'active',
        'state',
        'type',
        'phone_number_1',
        'phone_number_2',
        'address',
        'city',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function document(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function getResourcesAttribute()
    {
        // Cache the permissions to avoid querying the database multiple times
        $permissions = Cache::remember('permissions', 60 * 60, function () {
            return Permission::all();
        });

        // Map over the permissions and check if the user has each permission
        return $permissions->map(function ($permission) {
            return [
                'resource_name' => $permission->name,
                'authorized' => $this->hasRole('admin') || $this->hasPermissionTo($permission->name),
            ];
        });
    }
}
