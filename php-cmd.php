<?php declare(strict_types=1);

/**  */
/** @author Andrei Murenkii */
/** @version 0.1 */
/** @license GNU-GPL 3 */

use php_cmd\exceptions as ex;
use php_cmd\commands as cmd;

const CLASS_FOLDERS = ['commands'];

spl_autoload_register('autoloadClass');

try {
    $command = $argv[1] ?? throw new ex\CommandMissingException();
    if (str_starts_with($command, '-')) {
        throw new ex\CommandMissingException();
    }

    $params = array_slice($argv, 2);

    $commandClass = getCommandClass($command);

    if (in_array('--help', $params)) {
        echo $commandClass->getDescription();
        die();
    }

    $commandClass->setParams($params);
    $commandClass->run();

} catch (Throwable $e) {
    echo $e->getMessage();
}

/**
 * Class autoload method
 *
 * @param string $className class name
 * @return void
 */
function autoloadClass(string $className): void
{
    if (str_starts_with($className, 'php_cmd\\')) {
        $fileName = str_replace(
            '\\',
            DIRECTORY_SEPARATOR,
            str_replace('php_cmd\\', '', $className)
        ) . '.php';

        if (file_exists($fileName)) {
            include_once $fileName;
        }
    }
}

/**
 * Gets instance of command class
 *
 * @param string $command
 * @return cmd\AbstractCommand
 */
function getCommandClass(string $command): cmd\AbstractCommand
{
    $nameParts = explode('-', $command);

    $fullyQualifiedClassName = 'php_cmd\\';

    for ($i = 0; $i < count($nameParts) - 1; $i++) {
        $folderParts = array_slice($nameParts, 0, $i);
        $classParts = array_slice($nameParts, $i);

        foreach (CLASS_FOLDERS as $folder) {
            $filePath = !empty($folderParts) ?
                $folder . DIRECTORY_SEPARATOR . implode(DIRECTORY_SEPARATOR, $folderParts) :
                $folder;

            $fileName = '';
            foreach ($nameParts as $part) {
                $fileName .= ucfirst($part);
            }
            $fileName .= '.php';

            $filePath .= DIRECTORY_SEPARATOR . $fileName;

            if (file_exists($filePath)) {
                include_once $filePath;

                $fullyQualifiedClassName .= str_replace(
                    '.php',
                    '',
                    str_replace(DIRECTORY_SEPARATOR, '\\', $filePath)
                );

                break 2;
            }
        }
    }

    return new $fullyQualifiedClassName();
}
