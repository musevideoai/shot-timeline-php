# Shot Timeline for PHP

Plan a sequence before rendering it. Each crossfade consumes frames from
both adjacent clips, so adding the source lengths alone overstates runtime.

Install with `composer require musevideoai/shot-timeline` (PHP 8.1+).

```php
<?php
require 'vendor/autoload.php';

$plan = MuseVideo\ShotTimeline::plan([120, 90, 60], [12, 6]);
echo $plan['frames']; // 252 frames, or 8.4 seconds at 30 fps
```

| Clip | Start frame | End frame (exclusive) |
| --- | ---: | ---: |
| 0 | 0 | 120 |
| 1 | 108 | 198 |
| 2 | 192 | 252 |

Use one frame rate throughout. Read the ranges from `$plan['clips']`.
Omit the second argument for hard cuts. To mix cuts and fades, pass a
zero for each hard cut. A clip can be entirely covered by transitions,
but its incoming and outgoing fades cannot overlap.

For example, `plan([50, 10, 60], [6, 5])` throws `InvalidArgumentException`
because the middle clip needs 11 frames. Empty lists of clips, nonpositive
lengths, and negative or noninteger fades also fail. An unrepresentable
total raises `OverflowException`.

The library operates on integers only. It reads no media and makes no network requests.
Run `composer install` and `composer test` from the source directory.

Maintained by [Muse Video](https://muse-video.ai/). MIT license.
