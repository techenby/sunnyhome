<?php

namespace App\Enums;

/**
 * What tells the cook a timer is done once they leave the app.
 */
enum CookTimerAlert: string
{
    /** An alarm that rings on the second. */
    case Alarm = 'alarm';

    /** An alarm that may ring minutes late, because Android won't allow exact alarms. */
    case LateAlarm = 'late-alarm';

    /** A notification, where alarms can't ring. */
    case Notification = 'notification';
}
