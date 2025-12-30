<?php declare(strict_types=1);

namespace php_cmd\exceptions;

class WrongValueTypeException extends AbstractPhpCmdException
{
    public function __construct(string $paramsString)
    {
        parent::__construct($paramsString);

        $this->message = "Wrong value type for param '" . $this->params[0] . "'";
    }
}