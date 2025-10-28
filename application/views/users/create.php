<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Add User</title>
    <style>
        body { font-family: Arial; background: #f4f6f8; padding: 20px; }
        form { background: #fff; padding: 20px; max-width: 400px; margin: auto; border-radius: 5px; }
        input { width: 100%; padding: 8px; margin: 10px 0; border: 1px solid #ccc; border-radius: 4px; }
        button { background: #27ae60; color: #fff; border: none; padding: 10px 15px; border-radius: 4px; cursor: pointer; }
		.error {color:red}
        a { display: inline-block; margin-top: 10px; color: #2980b9; text-decoration: none; }
    </style>
</head>
<body>

<h2 style="text-align:center;">Add User</h2>

<?php if (validation_errors()): ?>
    <div style="color: red; background: #ffe6e6; padding: 10px; border-radius: 5px;">
        <?php echo validation_errors(); ?>
    </div>
<?php endif; ?>

<?php if ($this->session->flashdata('success')): ?>
    <div style="color: green; background: #e6ffe6; padding: 10px; border-radius: 5px;">
        <?php echo $this->session->flashdata('success'); ?>
    </div>
<?php endif; ?>


<form action="<?php echo site_url('users/create'); ?>" method="post">
    <input type="text" name="name" placeholder="Name" value="<?php echo set_value('name'); ?>">
    <input type="email" name="email" placeholder="Email" value="<?php echo set_value('email'); ?>">
    <button type="submit">Save</button>
</form>

<p style="text-align:center;"><a href="<?php echo site_url('users'); ?>">Back</a></p>

</body>
</html>
