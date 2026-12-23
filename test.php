<?php
declare(strict_types=1);

use MuseVideo\ShotTimeline;

require getcwd() . '/vendor/autoload.php';
$plan = ShotTimeline::plan([120, 90, 60], [12, 6]);
if ($plan !== ['clips' => [
    ['start'=>0, 'end'=>120], ['start'=>108, 'end'=>198], ['start'=>192, 'end'=>252]
], 'frames'=>252]) {
    throw new RuntimeException('Unexpected crossfade plan');
}
foreach ([[[1],null,1], [[5,7],null,12], [[5,5,6],[2,3],11]] as [$lengths,$fades,$expected]) {
    if (ShotTimeline::plan($lengths,$fades)['frames'] !== $expected) {
        throw new RuntimeException('Wrong length');
    }
}
foreach ([[[],null], [[0],null], [['1'],null], [[1,2],[]], [[3,1],[2]], [[2,2,2],[1,2]],
          [[1,2],[-1]], [[2,2],[null]], [[2,2],[1.5]], [[1=>3],null]] as [$lengths,$fades]) {
    try {
        ShotTimeline::plan($lengths,$fades);
        throw new RuntimeException('Accepted invalid data');
    } catch (InvalidArgumentException) {}
}
try {
    ShotTimeline::plan([PHP_INT_MAX,1]);
    throw new RuntimeException('Missed overflow');
} catch (OverflowException) {}
echo "15 checks passed\n";
