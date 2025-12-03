<h2>Buat Deadline Baru</h2>

<form action="/TEST_FP/project-root/api/deadline/store.php" method="POST">

    <label>Judul</label>
    <input type="text" name="title" required>

    <label>Deskripsi</label>
    <textarea name="description"></textarea>

    <label>Mata Kuliah</label>
    <input type="text" name="subject" required>

    <label>Tanggal Deadline</label>
    <input type="date" name="due_date" required>

    <button type="submit">Simpan Deadline</button>
</form>
