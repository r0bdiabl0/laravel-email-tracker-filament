<?php

declare(strict_types=1);

namespace R0bdiabl0\EmailTrackerFilament\Tests;

use PHPUnit\Framework\TestCase;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

class ClassLoadingTest extends TestCase
{
    public function test_every_source_class_can_be_loaded(): void
    {
        $source = dirname(__DIR__).'/src';
        $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($source));

        foreach ($files as $file) {
            if ($file->getExtension() !== 'php') {
                continue;
            }

            $relativePath = substr($file->getPathname(), strlen($source) + 1, -4);
            $class = 'R0bdiabl0\\EmailTrackerFilament\\'.str_replace(DIRECTORY_SEPARATOR, '\\', $relativePath);

            self::assertTrue(class_exists($class), "Could not load {$class}");
        }
    }
}
