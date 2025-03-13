<?php

namespace Dedesfr\DiscordLogger\Logging;

use Monolog\Logger;

class CustomLogger
{
    public function __invoke(array $config)
    {
        $logger = new Logger('discord');
        $logger->pushHandler(new DiscordLogHandler());
        
        return $logger;
    }
}
