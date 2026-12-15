<?php

use App\Content\ReadingTime;

it('estimates one minute per 220 words and rounds up', function () {
    expect(ReadingTime::minutes(str_repeat('word ', 220)))->toBe(1)
        ->and(ReadingTime::minutes(str_repeat('word ', 221)))->toBe(2)
        ->and(ReadingTime::minutes('   '))->toBe(1);
});
