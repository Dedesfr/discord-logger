<?php

namespace Dedesfr\DiscordLogger\Logging;

use Monolog\LogRecord;
use Monolog\Handler\AbstractProcessingHandler;
use Spatie\DiscordAlerts\Facades\DiscordAlert;
use Throwable;

class DiscordLogHandler extends AbstractProcessingHandler
{
    protected function write(LogRecord $record): void
    {
        $message = $this->formatMessage($record);
        
        // Discord has a 2000 character limit, so we might need to chunk the message
        if (strlen($message) > 1950) { // Leave some room for formatting
            $chunks = str_split($message, 1950);
            foreach ($chunks as $chunk) {
                DiscordAlert::message($chunk);
            }
        } else {
            DiscordAlert::message($message);
        }
    }

    protected function formatMessage(LogRecord $record): string
    {
        $output = "```php\n";

        // $output .= sprintf("[%s] %s\n", 
        //     $record->level->name,
        //     $record->message
        // );

        
        // Add Url
        $output .= sprintf("Url: %s\n", config('app.url'));
        
        // Add timestamp
        $output .= sprintf("Time: %s\n", $record->datetime->format('Y-m-d H:i:s'));

        // Add environment
        $output .= sprintf("Env: %s\n", app()->environment());


        $output .= "----------------------------------------\n";

        // Add context if available
        if (!empty($record->context)) {
            foreach ($record->context as $key => $value) {
                if ($value instanceof Throwable) {
                    $output .= $this->formatException($value);
                } else {
                    $output .= sprintf("%s: %s\n", $key, json_encode($value, JSON_PRETTY_PRINT));
                }
            }
        }

        // Add extra information if available
        if (!empty($record->extra)) {
            $output .= "\nExtra Information:\n";
            $output .= sprintf("File: %s\n", $record->extra['file'] ?? 'N/A');
            $output .= sprintf("Line: %s\n", $record->extra['line'] ?? 'N/A');
        }

        $output .= "```";

        return $output;
    }

    protected function formatException(Throwable $exception): string
    {
        $output = sprintf(
            "Exception: %s\nMessage: %s\nFile: %s\nLine: %d\n",
            get_class($exception),
            $exception->getMessage(),
            $exception->getFile(),
            $exception->getLine()
        );

        return $output;
    }
}
