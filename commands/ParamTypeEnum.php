<?php declare(strict_types=1);

namespace php_cmd\commands;

/**
 * Available param types
 */
enum ParamTypeEnum: string
{
    case STRING = 'string';
    case INTEGER = 'int';
    case FLOAT = 'float';
    case BOOLEAN = 'bool';
    case FLAG = 'flag';
}
