<?php declare(strict_types=1);

namespace php_cmd\exceptions;

class CommandMissingException extends AbstractPhpCmdException
{
    public function __construct()
    {
        parent::__construct();

        $this->message = 'Command is missing';
    }
}