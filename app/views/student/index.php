<h2>Student List</h2>
<a href="/?url=StudentController/create">Add Student</a>
<table border="1" cellpadding="8">
<tr><th>ID</th><th>Name</th><th>Email</th><th>Action</th></tr>
<?php while($row = $students->fetch_assoc()): ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= $row['name'] ?></td>
<td><?= $row['email'] ?></td>
<td>
<a href="/?url=StudentController/edit/<?= $row['id'] ?>">Edit</a> |
<a href="/?url=StudentController/delete/<?= $row['id'] ?>">Delete</a>
</td>
</tr>
<?php endwhile; ?>
</table>