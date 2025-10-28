<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>User List</title>
    <style>
        body { font-family: Arial; background: #f5f5f5; margin: 20px; }
        table { border-collapse: collapse; width: 80%; margin: auto; background: #fff; }
        th, td { padding: 10px; border: 1px solid #ccc; text-align: left; }
        a.button { padding: 6px 10px; background: #27ae60; color: #fff; text-decoration: none; border-radius: 4px; }
        a.delete { background: red;padding: 6px 10px; color: #fff; text-decoration: none; border-radius: 4px;  }
    </style>
</head>
<body>

<h2 style="text-align:center;">User List</h2>
<?php //echo site_url();?>
<p style="text-align:center;"><a href="<?php echo site_url('users/create'); ?>" class="button">+ Add New User</a></p>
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

<table>
    <tr>
        <th>Sl No</th>
        <th>Name</th>
        <th>Email</th>
        <th>Actions</th>
    </tr>

    <?php if (!empty($users)): ?>
        <?php $sl_no = 1; ?>
        <?php foreach ($users as $user): ?>
            <tr>
                <td><?php echo $sl_no++; ?></td>
                <td><?php echo htmlspecialchars($user->name, ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars($user->email, ENT_QUOTES, 'UTF-8'); ?></td>
                <td class="actions">
                    <a class="button" href="<?php echo site_url('users/edit/'.$user->id); ?>">Edit</a>
                    <a class="delete" href="<?php echo site_url('users/delete/'.$user->id); ?>" onclick="return confirm('Are you sure you want to delete this user?');">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="4" style="text-align:center;">No users found.</td>
        </tr>
    <?php endif; ?>
</table>
</body>
</html>
