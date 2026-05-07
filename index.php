<?php
include "db.php";
$result = $conn->query("SELECT * FROM teams");
?>

<h1>Team Management App 🚀</h1>

<a href="add.php">➕ Add Team</a>
<br><br>

<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>Team Name</th>
    <th>Leader</th>
    <th>Members</th>
</tr>

<?php while($row = $result->fetch_assoc()) { ?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['leader']; ?></td>
    <td><?php echo $row['members']; ?></td>
</tr>
<?php } ?>

</table>