<?php
// Toutes les valeurs viennent des variables d'environnement (Coolify).
// Aucun secret, aucune adresse, aucun nom de domaine dans ce fichier.

function rs_env(string $name): string
{
    $value = getenv($name);
    if ($value === false || $value === '') {
        http_response_code(500);
        exit("Configuration manquante : variable $name");
    }
    return $value;
}

$mysql_server   = rs_env('RS_DB_HOST');
$mysql_username = rs_env('RS_DB_USER');
$mysql_password = rs_env('RS_DB_PASSWORD');
$mysql_db       = rs_env('RS_DB_NAME');

$baseurl         = rtrim(rs_env('RS_BASE_URL'), '/');
$applicationname = getenv('RS_APP_NAME') ?: 'ResourceSpace';
$defaultlanguage = getenv('RS_LANGUAGE') ?: 'en-US';

$email_from   = rs_env('RS_EMAIL');
$email_notify = rs_env('RS_EMAIL');

$scramble_key     = rs_env('RS_SCRAMBLE_KEY');
$api_scramble_key = rs_env('RS_API_SCRAMBLE_KEY');
$spider_password  = hash('sha256', 'spider' . $scramble_key);

$imagemagick_path = '/usr/bin';
$ghostscript_path = '/usr/bin';
$ffmpeg_path      = '/usr/bin';
$exiftool_path    = '/usr/bin';
