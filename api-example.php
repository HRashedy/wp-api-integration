<?php
function fetch_api_data() {
    $response = wp_remote_get('https://api.publicapis.org/entries');
    $body = json_decode(wp_remote_retrieve_body($response));
    foreach ($body->entries as $entry) {
        echo "<p>{$entry->API} - {$entry->Description}</p>";
    }
}
