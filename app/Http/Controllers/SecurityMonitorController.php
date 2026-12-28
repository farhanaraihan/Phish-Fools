<?php

namespace App\Http\Controllers;

use App\Models\SecurityEvent;
use Illuminate\Http\JsonResponse;

class SecurityMonitorController extends Controller
{
    /**
     * Return aggregated security information.
     */
    public function status(): JsonResponse
    {
        /*
        |--------------------------------------------------------------------------
        | Recent security events
        |--------------------------------------------------------------------------
        */

        $events = SecurityEvent::where(
            'created_at',
            '>=',
            now()->subMinutes(15)
        )->get();

        /*
        |--------------------------------------------------------------------------
        | Risk score
        |--------------------------------------------------------------------------
        */

        $riskScore = 0;

        foreach ($events as $event) {

            switch ($event->type) {

                case 'failed_login':

                    $riskScore += 15;

                    break;

                case 'account_locked':

                    $riskScore += 40;

                    break;

                case 'new_device_login':

                    $riskScore += 25;

                    break;

                case 'successful_login':

                    /*
                    |--------------------------------------------------------------------------
                    | Normal successful login adds no risk.
                    |--------------------------------------------------------------------------
                    */

                    break;

                default:

                    $riskScore += 5;

                    break;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Maximum score
        |--------------------------------------------------------------------------
        */

        $riskScore =
            min($riskScore, 100);

        /*
        |--------------------------------------------------------------------------
        | Risk level
        |--------------------------------------------------------------------------
        */

        if ($riskScore <= 30) {

            $riskLevel = 'LOW';

        } elseif ($riskScore <= 60) {

            $riskLevel = 'MEDIUM';

        } else {

            $riskLevel = 'HIGH';
        }

        /*
        |--------------------------------------------------------------------------
        | Statistics
        |--------------------------------------------------------------------------
        */

        $failedLogins =
            $events
                ->where(
                    'type',
                    'failed_login'
                )
                ->count();

        $lockedAccounts =
            $events
                ->where(
                    'type',
                    'account_locked'
                )
                ->count();

        $newDevices =
            $events
                ->where(
                    'type',
                    'new_device_login'
                )
                ->count();

        /*
        |--------------------------------------------------------------------------
        | Return safe aggregated data
        |--------------------------------------------------------------------------
        */

        return response()->json([

            'status' =>
                'operational',

            'risk_score' =>
                $riskScore,

            'risk_level' =>
                $riskLevel,

            'failed_logins' =>
                $failedLogins,

            'locked_accounts' =>
                $lockedAccounts,

            'new_devices' =>
                $newDevices,

            'events_last_15_minutes' =>
                $events->count(),

            'updated_at' =>
                now()->toIso8601String(),
        ]);
    }
}