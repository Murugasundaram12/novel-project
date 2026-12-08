<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_ADMIN = 'admin';
    public const ROLE_MODERATOR = 'moderator';
    public const ROLE_AUTHOR = 'author';
    public const ROLE_USER = 'user';

    public const STATUS_ACTIVE = 1;
    public const STATUS_BANNED = 0;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'phone',
        'password',
        'role',
        'status',
        'avatar',
        'slug',
        'about_me',
        'facebook_url',
        'twitter_url',
        'instagram_url',
        'pinterest_url',
        'linkedin_url',
        'vk_url',
        'youtube_url',
        'balance',
        'total_pageviews',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'status' => 'integer',
        ];
    }

    /**
     * Posts authored by this user.
     */
    public function posts(): HasMany
    {
        return $this->hasMany(Post::class, 'user_id');
    }

    /**
     * Users who follow this author.
     */
    public function followers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'author_follows', 'author_id', 'follower_id')
            ->withTimestamps();
    }

    /**
     * Authors this user is following.
     */
    public function following(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'author_follows', 'follower_id', 'author_id')
            ->withTimestamps();
    }

    /**
     * Ratings submitted by this user.
     */
    public function novelRatings(): HasMany
    {
        return $this->hasMany(NovelRating::class, 'user_id');
    }

    /**
     * Ratings moderated (approved/rejected) by this admin/moderator.
     */
    public function moderatedRatings(): HasMany
    {
        return $this->hasMany(NovelRating::class, 'reviewed_by');
    }

    /**
     * Determine whether this user is an eligible followable author (active and has published novels).
     */
    public function isFollowableAuthor(): bool
    {
        return $this->isActive() && $this->posts()->visibleOnWebsite()->exists();
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isModerator(): bool
    {
        return $this->role === self::ROLE_MODERATOR;
    }

    public function isAuthor(): bool
    {
        return $this->role === self::ROLE_AUTHOR;
    }

    public function isUser(): bool
    {
        return $this->role === self::ROLE_USER;
    }

    public function isActive(): bool
    {
        return (int)$this->status === self::STATUS_ACTIVE;
    }

    public function isBanned(): bool
    {
        return (int)$this->status === self::STATUS_BANNED;
    }

    public function hasPermission(string $permission): bool
    {
        return checkUserPermission($permission, $this);
    }

    public function getAuthorNameAttribute(): string
    {
        if (!empty($this->name) && !in_array(strtolower($this->name), ['admin', 'superadmin', 'administrator'])) {
            return $this->name;
        }
        return 'Sujachandran';
    }

    public function getBioTextAttribute(): string
    {
        return !empty($this->about_me) ? $this->about_me : 'நானும் ரவுடிதான்பா';
    }

    public function getAvatarUrlAttribute(): string
    {
        if (!empty($this->avatar) && file_exists(public_path($this->avatar))) {
            return asset($this->avatar);
        }
        return asset('images/sujachandran-avatar.svg');
    }

    public function getProfileUrlAttribute(): string
    {
        return url('/profile/' . ($this->slug ?: $this->username ?: $this->id));
    }

    /**
     * Generate a unique slug for users to prevent SQL duplicate key exceptions.
     */
    public static function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $baseSlug = \Illuminate\Support\Str::slug($title);
        if (empty($baseSlug)) {
            $baseSlug = 'user';
        }

        $slug = $baseSlug;
        $counter = 1;
        while (self::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
