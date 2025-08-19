<?php include '../admin_header.php'; ?>
<div class="container mt-5">
    <h2>Add category</h2>
    <form method="post" action="add.php">
        <div class="form-group">
            <label for="name">Category name</label>
            <input type="text" class="form-control" id="name" name="name" required>
        </div>
        <button type="submit" class="btn btn-success">More</button>
        <a href="index.php" class="btn btn-secondary">Come back</a>
    </form>
</div>
<?php include '../admin_footer.php'; ?>
