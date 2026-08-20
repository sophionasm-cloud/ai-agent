<?php

require_once "gemini.php";
require_once "tool_registry.php";

try {
    $response = gemini_request(
        [
            [
                "role" => "user",
                "parts" => [
                    [
                        "text" => "Remember that my mentor submission is today."
                    ]
                ]
            ]
        ],
        tool_definitions()
    );

    echo "<pre>";
    print_r($response);
    echo "</pre>";

} catch (Throwable $e) {
    echo "Error: " . $e->getMessage();
}