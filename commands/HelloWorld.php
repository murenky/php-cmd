<?php declare(strict_types=1);

namespace php_cmd\commands;

/**
 * Example command class
 */
class HelloWorld extends AbstractCommand
{
    protected array $params = [
        [
            'full' => 'name',
            'short' => 'n',
            'type' => ParamTypeEnum::STRING,
            'required' => true,
            'desc' => 'name'
        ],
        [
            'full' => 'surname',
            'short' => 's',
            'type' => ParamTypeEnum::STRING,
            'required' => false,
            'desc' => 'surname'
        ],
    ];

    protected string $description = 'Command example';

    public function run(): void
    {
        $hello = 'Hello, ' . $this->getParam('name');

        $surname = $this->getParam('surname');

        if ($surname !== null) {
            $hello .= ' ' . $surname;
        }

        echo $hello . '!!!' . PHP_EOL;
    }
}