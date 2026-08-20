<?php

function search_web_tool(array $args): string
{
    $query = trim($args["query"] ?? "");

    if ($query === "") {
        return json_encode([
            "success" => false,
            "message" => "Search query is empty"
        ]);
    }

    return json_encode([
        "success" => false,
        "message" => "Web search tool is not implemented yet."
    ]);
}