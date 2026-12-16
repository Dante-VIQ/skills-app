<?php

use App\Models\ContentCategory;
use App\Models\LearningResource;

test('a learning resource belongs to its content category', function () {
    $category = ContentCategory::factory()->create(['name' => 'Financial Literacy']);
    $resource = LearningResource::factory()->create(['content_category_id' => $category->id]);

    expect($resource->category)->not->toBeNull()
        ->and($resource->category->id)->toBe($category->id)
        ->and($resource->category->name)->toBe('Financial Literacy');
});
