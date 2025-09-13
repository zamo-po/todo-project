<?php

namespace Todo\Model;

class TaskRepository {
    private $file;

    public function __construct($file) {
        $this->file = $file;
        if (!file_exists($file)) file_put_contents($file, json_encode([]));
    }

    private function load() {
        return json_decode(file_get_contents($this->file), true);
    }

    private function save($tasks) {
        file_put_contents($this->file, json_encode($tasks, JSON_PRETTY_PRINT));
    }

    public function getAllSorted() {
        $tasks = $this->load();
        usort($tasks, fn($a, $b) => $b['priority'] <=> $a['priority']);
        return $tasks;
    }

    public function addTask($title, $priority) {
        $tasks = $this->load();
        $tasks[] = [
            'id' => uniqid(),
            'title' => $title,
            'priority' => (int)$priority,
            'done' => false
        ];
        $this->save($tasks);
    }

    public function deleteTask($id) {
        $tasks = array_filter($this->load(), fn($t) => $t['id'] !== $id);
        $this->save($tasks);
    }

    public function markAsDone($id) {
        $tasks = $this->load();
        foreach ($tasks as &$task) {
            if ($task['id'] === $id) $task['done'] = true;
        }
        $this->save($tasks);
    }
}