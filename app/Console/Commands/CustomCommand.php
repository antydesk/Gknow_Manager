<?php

namespace App\Console\Commands;

use Illuminate\Console\GeneratorCommand;
use Illuminate\Contracts\Filesystem\FileNotFoundException;

class CustomCommand extends GeneratorCommand
{
    /**
     * Имя и сигнатура консольной команды.
     *
     * @var string
     */
    protected $signature = 'make:kanban-board {name} {model} {statusModel} {projectId}';

    /**
     * Описание консольной команды.
     *
     * @var string
     */
    protected $description = 'Create a kanban board with specified model';

    /**
     * Получаем путь к шаблону (stub).
     */
    protected function getStub(): string
    {
        return __DIR__ . '/board_construct.stub';
    }

    /**
     * Пространство имен по умолчанию.
     */
    protected function getDefaultNamespace($rootNamespace): string
    {
        return $rootNamespace . '\Filament\Pages';
    }

    /**
     * Переменные для шаблона.
     * @throws FileNotFoundException
     */
    protected function buildClass($name): array|string
    {
        $stub = parent::buildClass($name);

        // Заменяем плейсхолдеры на переданные параметры
        return str_replace(
            ['DummyNamespace', 'DummyClass', 'DummyModel', 'DummyStatusModel', 'DummyProjectId'],
            [
                $this->getNamespace($name),
                $this->argument('name'),
                $this->argument('model'),
                $this->argument('statusModel'),
                $this->argument('projectId')
            ],
            $stub
        );
    }
}
