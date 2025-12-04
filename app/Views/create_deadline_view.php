<!DOCTYPE html>
<html>
<head>
    <title>Buat Tugas</title>
</head>
<body>

<h2>Buat Tugas Baru</h2>

<?php if ($error): ?>
<p style="color:red;"><?= $error ?></p>
<?php endif; ?>

<?php if ($success): ?>
<p style="color:green;"><?= $success ?></p>
<?php endif; ?>

<form action="" method="POST">

    <label>Mata Kuliah:</label><br>
    <select name="course_id" required>
        <?php foreach ($courses as $c): ?>
            <option value="<?= $c['id']; ?>"><?= $c['course_name']; ?></option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Judul Tugas:</label><br>
    <input type="text" name="title" required><br><br>

    <label>Deskripsi:</label><br>
    <textarea name="description" required></textarea><br><br>

    <label>Deadline:</label><br>
    <input type="datetime-local" name="deadline_date" required><br><br>

    <label>Prioritas:</label><br>
    <select name="priority">
        <option value="1">Rendah</option>
        <option value="2">Sedang</option>
        <option value="3">Tinggi</option>
    </select>
    <br><br>

    <button type="submit">Buat Tugas</button>

</form>

</body>
</html>

