<nav>
    <div id="menuItems">
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="contact.php">Contact</a></li>
<?php if (is_admin()): ?>
            <li><a href="mailing_list.php">List</a></li>
            <li><a href="internal.php">Admin</a></li>
            <li><a href="logout.php">Logout</a></li>
<?php else: ?>
            <li><a href="login.php">Login</a></li>
<?php endif; ?>
        </ul>
    </div>
</nav>
