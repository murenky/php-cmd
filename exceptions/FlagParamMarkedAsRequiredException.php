<?php declare(strict_types=1);

namespace php_cmd\exceptions;

class FlagParamMarkedAsRequiredException extends AbstractPhpCmdException
{
    public function __construct(string $paramsString)
    {
        parent::__construct($paramsString);

        $this->message = "Flag param '" . $this->params[0] . "' is marked as required";
    }
}