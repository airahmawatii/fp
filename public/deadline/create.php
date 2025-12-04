<form action="/TEST_FP/project-root/api/deadline/store.php" method="POST">

    <label>Judul</label>
    <input type="text" name="title" required><br>

    <label>Deskripsi</label>
    <textarea name="description"></textarea><br>

    <label>Mata Kuliah</label>
    <input type="text" name="subject" required><br>

    <label>Tanggal Deadline</label>
    <input type="date" name="due_date" required><br>

    <button type="submit">Simpan Deadline</button>
</form>
