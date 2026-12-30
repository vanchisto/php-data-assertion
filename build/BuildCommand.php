<?php declare(strict_types=1);

namespace Build;

use ReflectionClass;
use Vanchisto\Data\Validation\Validation as V;

use function dirname;

class BuildCommand
{
    /**
     * @return void
     */
    public static function run(): void
    {
        $basePath = dirname(__DIR__) . '/src';
        $sourceClass = new ReflectionClass(V::class);
        (new TraitFileCreator($basePath, $sourceClass, FunctionPrefix::ARG))->create();
        (new TraitFileCreator($basePath, $sourceClass, FunctionPrefix::VAR))->create();
    }
}
