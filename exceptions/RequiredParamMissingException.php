<?php declare(strict_types=1);

namespace php_cmd\exceptions;

class RequiredParamMissingException extends AbstractPhpCmdException
{
    public function __construct(string $paramsString)
    {
        parent::__construct($paramsString);

        $this->message = "Required param '" . $this->params[0] . "' is missing";
    }
}