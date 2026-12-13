<?php

namespace App\Models;

use App\Models\Concerns\FaqListItem;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Faq extends Model
{
    use FaqListItem;

    public const MAX_ITEMS = 200;

    protected $fillable = ['faq_category_id', 'question', 'answer', 'sort_order', 'is_active', 'created_by', 'updated_by'];

    protected $casts = [
        'faq_category_id' => 'integer',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(FaqCategory::class, 'faq_category_id');
    }
}
