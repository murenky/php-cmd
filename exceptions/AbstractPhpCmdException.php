<?php declare(strict_types=1);

namespace php_cmd\exceptions;

/**
 * Abstract php-cmd exception
 */
abstract class AbstractPhpCmdException extends \Exception
{
    /** @var array|string[] array of input params */
    protected array $params;

    /**
     * @param string $paramsString string of input params, separated by | symbol
     */
    public function __construct(string $paramsString = '')
    {
        parent::__construct($paramsString);

        $params = explode('|', $paramsString);

        $this->params = $params ?? [];
    }
}