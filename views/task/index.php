<!DOCTYPE html>
<html>
<head>
    <title>Todo List</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="container mx-auto p-4">
        <h1 class="text-2xl font-bold mb-4">Todo List</h1>
        <a href="index.php?action=create" class="bg-blue-500 text-white px-4 py-2 rounded">Add Task</a>
        <table class="min-w-full bg-white mt-4">
            <thead>
                <tr>
                    <th class="py-2">Title</th>
                    <th class="py-2">Description</th>
                    <th class="py-2">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tasks as $task): ?>
                <tr>
                    <td class="border px-4 py-2"><?php echo $task['title']; ?></td>
                    <td class="border px-4 py-2"><?php echo $task['description']; ?></td>
                    <td class="border px-4 py-2">
                        <a href="index.php?action=delete&id=<?php echo $task['id']; ?>" class="text-red-500">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>