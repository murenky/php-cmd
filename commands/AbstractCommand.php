<?php declare(strict_types=1);

namespace php_cmd\commands;

use php_cmd\exceptions as ex;

/**
 * Abstract command class
 */
abstract class AbstractCommand
{
    /** @var array params declaration */
    protected array $params;

    /** @var array params actual values */
    protected array $paramValues;

    /** @var string command description */
    protected string $description;

    /**
     * Command execution method
     *
     * @return void
     */
    abstract public function run(): void;

    /**
     * Sets up command params
     *
     * @param array $rawParams
     * @return void
     * @throws ex\FlagParamMarkedAsRequiredException
     * @throws ex\ParamValueMissingException
     * @throws ex\RequiredParamMissingException
     * @throws ex\WrongValueTypeException
     */
    public final function setParams(array $rawParams): void
    {
        $setParam = function($full, $short, $value) {
            if (!empty($full)) {
                $this->paramValues[$full] = $value;
            }
            if (!empty($short)) {
                $this->paramValues[$short] = $value;
            }
        };

        foreach ($this->params as $param) {
            $fullName = $param['full'] ?? '';
            $shortName = $param['short'] ?? '';
            $required = $param['required'] ?? false;
            $type = $param['type'] ?? ParamTypeEnum::STRING;

            $fullIndex = array_search('--' . $fullName, $rawParams);
            $shortIndex = array_search('-' . $shortName, $rawParams);
            $paramIndex = max($fullIndex, $shortIndex);

            if ($paramIndex === false) {
                if ($required) {
                    throw new ex\RequiredParamMissingException(max($fullName, $shortName));
                } else {
                    $setParam($fullName, $shortName, null);
                    continue;
                }
            }

            if ($type == ParamTypeEnum::FLAG) {
                if ($required) {
                    throw new ex\FlagParamMarkedAsRequiredException(max($fullName, $shortName));
                }

                $setParam($fullName, $shortName, $paramIndex !== false);
                continue;
            }

            $paramValue = $rawParams[$paramIndex + 1] ?? null;
            if ($paramValue === null || str_starts_with($paramValue, '-')) {
                throw new ex\ParamValueMissingException(max($fullName, $shortName));
            }

            $paramValue = match ($type) {
                ParamTypeEnum::STRING => $paramValue,
                ParamTypeEnum::FLOAT => filter_var(
                    $paramValue,
                    FILTER_VALIDATE_FLOAT,
                    FILTER_NULL_ON_FAILURE
                ),
                ParamTypeEnum::INTEGER => filter_var(
                    $paramValue,
                    FILTER_VALIDATE_INT,
                    FILTER_NULL_ON_FAILURE
                ),
                ParamTypeEnum::BOOLEAN => filter_var(
                    $paramValue,
                    FILTER_VALIDATE_BOOLEAN,
                    FILTER_NULL_ON_FAILURE
                )
            };

            if ($paramValue === null) {
                throw new ex\WrongValueTypeException(max($fullName, $shortName));
            }

            $setParam($fullName, $shortName, $paramValue);
        }
    }

    /**
     * Returns param value by name
     *
     * @param string $paramName param name
     * @return string|null param value
     * @throws ex\WrongParamNameException
     */
    protected final function getParam(string $paramName): ?string
    {
        if (!in_array($paramName, array_keys($this->paramValues))) {
            throw new ex\WrongParamNameException($paramName);
        }

        $value = $this->paramValues[$paramName] ?? null;

        return is_null($value) ? null : (string) $this->paramValues[$paramName];
    }

    /**
     * Returns command description
     *
     * @return string|null
     */
    public final function getDescription(): ?string
    {
        $fullDescription = 'Command description:' . PHP_EOL;
        $fullDescription .= $this->description . PHP_EOL;
        $fullDescription .= 'Params:' . PHP_EOL;

        foreach ($this->params as $param) {
            $fullName = isset($param['full']) ? '--' . $param['full'] : '';
            $shortName = isset($param['short']) ? '-' . $param['short'] : '';
            $required = $param['required'] ?? false;
            $requiredString = $required ? 'required' : 'optional';
            $type = isset($param['type']) ? $param['type']->value : 'string';
            $description = $param['desc'] ?? '';

            $paramString = !empty($fullName) && !empty($shortName) ?
                sprintf('%s/%s', $fullName, $shortName) :
                $fullName . $shortName;
            $paramString .= sprintf(' (%s, %s) %s', $type, $requiredString, $description) . PHP_EOL;

            $fullDescription .= $paramString;
        }

        return $fullDescription;
    }
}