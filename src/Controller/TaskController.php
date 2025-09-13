<?php

namespace Todo\Controller;

use Todo\Model\TaskRepository;
use Twig\Loader\FilesystemLoader;
use Twig\Environment;

class TaskController {
    private $twig;
    private $taskRepo;

    public function __construct() {
        $loader = new FilesystemLoader(__DIR__ . '/../../../templates');
        $this->twig = new Environment($loader);
        $this->taskRepo = new TaskRepository(__DIR__ . '/../../../data/tasks.json');
    }

    public function handleRequest($get, $post) {
        if (isset($post['title'])) {
            $this->taskRepo->addTask($post['title'], $post['priority']);
        }

        if (isset($get['delete'])) {
            $this->taskRepo->deleteTask($get['delete']);
        }

        if (isset($get['done'])) {
            $this->taskRepo->markAsDone($get['done']);
        }

        $tasks = $this->taskRepo->getAllSorted();
        echo $this->twig->render('list.twig', ['tasks' => $tasks]);
    }
}