<?php
// models/Song.php
use Illuminate\Database\Eloquent\Model;

class Song extends Model
{
    protected $table = 'karaoke';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'name',
        'artist',
        'genre',
        'year',
        'artist_type'
    ];

    protected $casts = [
        'year' => 'integer'
    ];

    // Accessor for artist_type to match frontend naming
    public function getArtistTypeAttribute($value)
    {
        return $value;
    }

    // Mutator for artist_type
    public function setArtistTypeAttribute($value)
    {
        $this->attributes['artist_type'] = $value;
    }

    // Scopes for filtering
    public function scopeSearch($query, $search)
    {
        if ($search) {
            return $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('artist', 'LIKE', "%{$search}%");
            });
        }
        return $query;
    }

    public function scopeFilterByGenre($query, $genre)
    {
        if ($genre) {
            return $query->where('genre', $genre);
        }
        return $query;
    }

    public function scopeFilterByYear($query, $year)
    {
        if ($year) {
            return $query->where('year', $year);
        }
        return $query;
    }

    public function scopeFilterByArtistType($query, $artistType)
    {
        if ($artistType) {
            return $query->where('artist_type', $artistType);
        }
        return $query;
    }

    public function scopeFilterByLetter($query, $letter)
    {
        if ($letter) {
            return $query->where('name', 'LIKE', "{$letter}%");
        }
        return $query;
    }
    public static function getGenres()
    {
        return static::distinct()
            ->whereNotNull('genre')
            ->where('genre', '!=', '')
            ->orderBy('genre')
            ->pluck('genre')
            ->toArray();
    }

    public static function getYears()
    {
        return static::distinct()
            ->whereNotNull('year')
            ->where('year', '!=', '')
            ->orderBy('year')
            ->pluck('year')
            ->toArray();
    }

    public static function getArtistTypes()
    {
        return static::distinct()
            ->whereNotNull('artist_type')
            ->where('artist_type', '!=', '')
            ->orderBy('artist_type')
            ->pluck('artist_type')
            ->toArray();
    }
}
