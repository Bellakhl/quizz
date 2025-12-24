<?php

namespace QuizzTemplate\Quizz\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Quiz extends Model
{
    use HasFactory;

    protected static function newFactory()
    {
        return \QuizzTemplate\Quizz\Database\Factories\QuizFactory::new();
    }

    protected $fillable = [
        'title',
        'description',
        'is_published',
        'time_limit',
        'max_attempts',
        'passing_score',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'time_limit' => 'integer',
            'max_attempts' => 'integer',
            'passing_score' => 'decimal:2',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class, 'created_by');
    }

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class)->orderBy('order');
    }

    public function attempts(): HasMany
    {
        return $this->hasMany(QuizAttempt::class);
    }
}

