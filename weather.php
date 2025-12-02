<?php
if ($argc < 2) {
    echo "Usage: php weather.php \"City Name\"\n";
    exit;
}

$location = $argv[1];
$geocode = "https://nominatim.openstreetmap.org/search?q=" . urlencode($location) . "&format=json&limit=1";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $geocode);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);
curl_setopt($ch, CURLOPT_USERAGENT, "Test");
$geo = curl_exec($ch);
$code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($code != 200) {
    echo "Could not find location.\n";
    exit;
}

$data = json_decode($geo, true);

if (!$data) {
    echo "Location not found.\n";
    exit;
}

$lat = $data[0]["lat"];
$lon = $data[0]["lon"];
$name = $data[0]["display_name"];

$weatherUrl = "https://api.open-meteo.com/v1/forecast?latitude=$lat&longitude=$lon&current=temperature_2m,relative_humidity_2m,weather_code,wind_speed_10m&timezone=auto";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $weatherUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);
$weather = curl_exec($ch);
$code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($code != 200) {
    echo "Could not get weather.\n";
    exit;
}

$w = json_decode($weather, true);

$codes = array(
    0=>"Clear sky",1=>"Mainly clear",2=>"Partly cloudy",3=>"Overcast",
    45=>"Fog",48=>"Depositing rime fog",51=>"Light drizzle",53=>"Moderate drizzle",
    55=>"Dense drizzle",56=>"Light freezing drizzle",57=>"Dense freezing drizzle",
    61=>"Slight rain",63=>"Moderate rain",65=>"Heavy rain",
    66=>"Light freezing rain",67=>"Heavy freezing rain",
    71=>"Slight snow fall",73=>"Moderate snow fall",75=>"Heavy snow fall",
    77=>"Snow grains",
    80=>"Slight rain showers",81=>"Moderate rain showers",82=>"Violent rain showers",
    85=>"Slight snow showers",86=>"Heavy snow showers",
    95=>"Thunderstorm",96=>"Thunderstorm with slight hail",99=>"Thunderstorm with heavy hail"
);

$t = $w["current"]["temperature_2m"];
$h = $w["current"]["relative_humidity_2m"];
$c = $w["current"]["weather_code"];
$d = isset($codes[$c]) ? $codes[$c] : "Unknown";
$ws = $w["current"]["wind_speed_10m"];

echo "Weather for $name\n";
echo "Temperature: " . $t . "°C\n";
echo "Humidity: " . $h . "%\n";
echo "Description: " . $d . "\n";
echo "Wind Speed: " . $ws . " km/h\n";
?>
