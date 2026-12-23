<?php
declare(strict_types=1);

namespace MuseVideo;

use InvalidArgumentException;
use OverflowException;

final class ShotTimeline
{
    /**
     * All positions are zero-based frames. End points are exclusive.
     * @param list<int> $lengths Positive clip lengths
     * @param list<int>|null $fades Frames shared by each adjacent pair
     * @return array{clips:list<array{start:int,end:int}>,frames:int}
     */
    public static function plan(array $lengths, ?array $fades = null): array
    {
        if (!$lengths || !array_is_list($lengths)) {
            throw new InvalidArgumentException('Provide a nonempty list of clip lengths.');
        }
        $fades ??= array_fill(0, count($lengths) - 1, 0);
        if (!array_is_list($fades) || count($fades) !== count($lengths) - 1) {
            throw new InvalidArgumentException('Expected one transition per adjacent pair.');
        }

        $end = 0;
        $clips = [];
        foreach ($lengths as $i => $length) {
            $in = $fades[$i - 1] ?? 0;
            $out = $fades[$i] ?? 0;
            if (!is_int($length) || $length <= 0) {
                throw new InvalidArgumentException("Invalid length at clip $i.");
            }
            if ($i < count($fades)) {
                if (!is_int($fades[$i]) || $out < 0) {
                    throw new InvalidArgumentException("Invalid transition after clip $i.");
                }
            }
            if ($in > $length || $out > $length - $in) {
                throw new InvalidArgumentException("Transitions exceed clip $i.");
            }
            $start = $end - $in;
            if ($start > PHP_INT_MAX - $length) {
                throw new OverflowException('Timeline exceeds integer range.');
            }
            $end = $start + $length;
            $clips[] = ['start' => $start, 'end' => $end];
        }
        return ['clips' => $clips, 'frames' => $end];
    }
}
