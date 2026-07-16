<?php

if (!function_exists('saveIncident')) {

    function saveIncident($incident, $action, $status)
    {
        $db = db_connect();

        $db->table('incident_history')->insert([
            'incident'     => $incident,
            'action_taken' => $action,
            'status'       => $status,
            'created_at'   => date('Y-m-d H:i:s')
        ]);
    }

}