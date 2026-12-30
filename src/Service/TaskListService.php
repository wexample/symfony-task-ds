<?php

namespace Wexample\SymfonyTaskDs\Service;

use Wexample\SymfonyTask\Entity\Task;

/**
 * Tasks as the `task-list` component takes them, whether the page hands them
 * over or an api answers with them.
 */
final readonly class TaskListService
{
    /**
     * Without their body: a list is read by title, and a body runs to pages.
     *
     * @param iterable<Task> $tasks
     *
     * @return list<array{id: string, title: string, status: string, author: string|null, date: string|null}>
     */
    public function describe(iterable $tasks): array
    {
        $described = [];

        foreach ($tasks as $task) {
            $described[] = [
                'id' => $task->getId()->toRfc4122(),
                'title' => (string) $task->getTitle(),
                'status' => $task->getStatus()->value,
                'author' => $task->getAuthorLabel(),
                'date' => $task->getDateTouched()?->format(DATE_ATOM),
            ];
        }

        return $described;
    }
}
