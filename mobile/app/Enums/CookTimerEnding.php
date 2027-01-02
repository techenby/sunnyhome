<?php

namespace App\Enums;

/**
 * What cook mode makes of a timer that has ended.
 */
enum CookTimerEnding
{
    /** Too soon to tell: the alarm is about to ring, or word that it was stopped may still be on its way. */
    case Waiting;

    /** The alarm rang (it is ringing, was snoozed or was stopped), or the notification was shown. */
    case Alerted;

    /** Nothing told the cook, so cook mode vibrates and shows a toast. */
    case Missed;

    /** The cook was away and the alarm is gone with no word of it ringing, so cook mode shows a toast but doesn't vibrate. */
    case Unknown;
}
