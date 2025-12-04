<!DOCTYPE html>
<html>
<head>
    <title>Submit Tugas</title>
</head>
<body>

<h2>Submit Tugas — <?= $deadline['title']; ?></h2>

<?php if (!empty($error)): ?>
<p style="color:red;"><?= $error ?></p>
<?php endif; ?>

<form action="" method="POST" enctype="multipart/form-data">
    <label>Upload File (PDF/DOCX/ZIP):</label><br>
    <input type="file" name="file_upload" required><br><br>
    
    <button type="submit">Submit</button>
</form>

</body>
</html>
