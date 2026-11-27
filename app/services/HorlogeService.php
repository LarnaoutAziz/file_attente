<?php
// Simple service to provide the current time for the dashboard.
// It first attempts to fetch the time from an external API and
// falls back to the server time if the request fails.
class HorlogeService
{
    public function __construct()
    {
        if (!ini_get('date.timezone')) {
            date_default_timezone_set('Africa/Tunis');
        }
    }

    /**
     * Retourne l'heure courante au format H:i (ex: 14:30)
     *
     * @return string
     */
    public function obtenirHeure(): string
    {
        // Try remote API first (optional). Keep it non-blocking and tolerant.
        try {
            $ctx = stream_context_create([
                'http' => [
                    'timeout' => 2, // seconds
                ],
            ]);

            $json = @file_get_contents('https://worldtimeapi.org/api/timezone/Africa/Tunis', false, $ctx);
            if ($json) {
                $data = json_decode($json, true);
                if (isset($data['datetime'])) {
                    $dt = new DateTime($data['datetime']);
                    // Ensure the returned time is represented in Tunisia timezone
                    try {
                        $tz = new DateTimeZone('Africa/Tunis');
                        $dt->setTimezone($tz);
                    } catch (Exception $e) {
                        // ignore; DateTime will keep parsed timezone
                    }
                    return $dt->format('H:i');
                }
            }
        } catch (Exception $e) {
            // ignore and fallback to local time
        }

        // Fallback: use server-local time in Tunisia timezone
        $dt = new DateTime('now', new DateTimeZone('Africa/Tunis'));
        return $dt->format('H:i');
    }
}
