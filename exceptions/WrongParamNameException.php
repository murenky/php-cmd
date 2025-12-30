<?php declare(strict_types=1);

namespace php_cmd\exceptions;

class WrongParamNameException extends AbstractPhpCmdException
{
    public function __construct(string $paramsString)
    {
        parent::__construct($paramsString);

        $this->message = 'Wrong param name: ' . $this->params[0];
    }
}