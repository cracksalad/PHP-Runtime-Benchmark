<?php
declare(strict_types=1);

use Bootgly\API\Endpoints\Server\Modes;
use Bootgly\WPI\Nodes\HTTP_Server_CLI;
use Bootgly\WPI\Nodes\HTTP_Server_CLI\Configs;
use Bootgly\WPI\Nodes\HTTP_Server_CLI\Events;
use Bootgly\WPI\Nodes\HTTP_Server_CLI\Request;
use Bootgly\WPI\Nodes\HTTP_Server_CLI\Response;

require_once dirname(__DIR__).'/vendor/autoload.php';

// Listen on port 1337 with 1 worker process
$Server = new HTTP_Server_CLI(Modes::Foreground);
$Server->configure(new Configs(host: '0.0.0.0', port: 1337, workers: 1));

// Reply with "Hello, world!" to every request
$Server->on(Events::RequestReceived, function (Request $Request, Response $Response): Response {
    return $Response(
        code: 200,
        headers: ['Content-Type' => 'text/plain'],
        body: 'Hello, world!'
    );
});

$Server->start();
