<?php function urlIs(string $value): bool
{
    $pattern = $_SERVER['REQUEST_URI'];
    return $pattern == $value;
}

function dd($value)
{
    echo "<pre>";
    var_dump($value);
    echo "</pre>";
    die(); // exit the script
}

function authorize($condition, $status = Response::FORBIDDEN)
{
    if (! $condition) {
        abort($status);
    }
}
