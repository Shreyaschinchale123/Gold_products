<?php
$conn = new mysqli("localhost", "root", "", "gold_project");
$result = $conn->query("SELECT * FROM products");

echo "<h2>All Products</h2>";
while ($row = $result->fetch_assoc()) {
    echo "<div style='margin:10px;padding:10px;border:1px solid #ccc;width:200px;display:inline-block'>";
    echo "<img src='" . $row['image_path'] . "' width='150'><br>";
    echo "<b>" . $row['name'] . "</b><br>";
    echo "₹" . $row['price'] . "<br>";
    echo "<small>Tags: " . $row['tags'] . "</small>";
    echo "</div>";
}
?>
