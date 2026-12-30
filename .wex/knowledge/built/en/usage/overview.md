# Screens for tasks

`wexample/symfony-task-ds` draws the tasks of symfony-task with the design system. It brings no page and no route: whose tasks they are, and where one is read, is the application's to say.

## The list

The `task-list` component, searched by title, narrowed by status — opened on what is left to do —, sorted by title or by last change. It takes its tasks as `TaskListService::describe()` gives them, and reads nothing itself:

```php
return $this->renderPage('list', [
    'tasks' => $taskListService->describe($taskRepository->findBySubject($project)),
]);
```

```twig
<task-list :app="app" :tasks="tasks" :href="href"></task-list>
```

`href(task)` answers the address of a task, opened in a panel (`target`) so the list stays where it was. A page whose tasks change while it is open hands over the new ones: what was typed, chosen or sorted stays.

## Opening one

`TaskCreateForm` asks for a title and, in markdown, what there is to know. The application writes its processor, which alone knows what the task is of and how it is kept:

```php
class TaskCreateFormProcessor extends AbstractFormProcessor
{
    public static function getFormClass(): string
    {
        return TaskCreateForm::class;
    }

    public function onValid(FormInterface $form): void
    {
        $task = $this->tasks->createNewTask($project, $form->get(TaskCreateForm::FIELD_TITLE)->getData());
        // …
        $this->setNotification('@form::success.message');
    }
}
```

```twig
{{ form_load(render_pass, form_task_create, '@WexampleSymfonyTaskDsBundle/forms/task_create_form.html.twig') }}
```

## One task

`partials/task.html.twig` draws `task` whole, under a title the page writes: where it stands, then its body, its markdown drawn by the design system.

```twig
{{ include('@WexampleSymfonyTaskDsBundle/partials/task.html.twig') }}
```

The page's stylesheet takes `@use '@wexample/symfony-task-ds/partials/task'`, and the list's `components/task-list/task-list`.
