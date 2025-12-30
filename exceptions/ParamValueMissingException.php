<?php declare(strict_types=1);

namespace php_cmd\exceptions;

class ParamValueMissingException extends AbstractPhpCmdException
{
    public function __construct(string $paramsString)
    {
        parent::__construct($paramsString);

        $this->message =  "Param '" . $this->params[0] . "' value is missing";
    }
}