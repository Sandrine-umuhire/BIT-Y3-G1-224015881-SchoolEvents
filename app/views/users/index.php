<h1>Users</h1>
<div class="table-wrap"><table>
  <thead><tr><th>ID</th><th>Username</th><th>Email</th><th>Role</th><th>Joined</th><th>Actions</th></tr></thead>
  <tbody>
  <?php foreach ($users as $u): ?>
    <tr>
      <td><?= (int)$u['user_id'] ?></td>
      <td><?= e($u['username']) ?></td>
      <td><?= e($u['email']) ?></td>
      <td><span class="badge"><?= e($u['role']) ?></span></td>
      <td><?= e(date('d M Y', strtotime($u['created_at']))) ?></td>
      <td class="actions">
        <a class="btn btn-small btn-outline" href="<?= e(url('users/edit', ['id' => $u['user_id']])) ?>">Edit</a>
        <?php if ($u['role'] !== 'admin'): ?>
          <form method="post" action="<?= e(url('users/delete')) ?>" class="inline" data-confirm="Delete this user?">
            <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$u['user_id'] ?>">
            <button class="btn btn-small btn-danger" type="submit" aria-label="Delete <?= e($u['username']) ?>">Delete</button>
          </form>
        <?php endif; ?>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table></div>
