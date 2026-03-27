<?php
include "../db.php";

$q = mysqli_query($conn, "SELECT * FROM businesses ORDER BY id DESC");

echo "<table class='table table-bordered'>";
echo "<tr>
        <th>ID</th>
        <th>Name</th>
        <th>Address</th>
        <th>Phone</th>
        <th>Email</th>
        <th>Actions</th>
        <th>Rating</th>
      </tr>";

while ($row = mysqli_fetch_assoc($q)) {

    $bid = $row['id'];

    // AVG RATING
    $avgQ = mysqli_query($conn, "SELECT AVG(rating) as avg FROM ratings WHERE business_id=$bid");
    $avgRow = mysqli_fetch_assoc($avgQ);
    $avg = $avgRow['avg'] ? round($avgRow['avg'] * 2) / 2 : 0;

    echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['name']}</td>
        <td>{$row['address']}</td>
        <td>{$row['phone']}</td>
        <td>{$row['email']}</td>

        <td>
            <button class='btn btn-warning btn-sm'
                onclick='editBusiness($bid, \"{$row['name']}\", \"{$row['address']}\", \"{$row['phone']}\", \"{$row['email']}\")'>
                Edit
            </button>

            <button class='btn btn-danger btn-sm'
                onclick='deleteBusiness($bid)'>
                Delete
            </button>
        </td>   

        <td>
            <!-- ⭐ Raty Display -->
            <div class='rating'
                 data-id='$bid'
                 data-score='$avg'
                 style='cursor:pointer;'></div>

            <br>
            <small>Avg: " . number_format($avg, 1) . "</small>
        </td>
    </tr>";
}

echo "</table>";
?>

<script>
    // ⭐ INIT RATY (READ ONLY DISPLAY)
    $('.rating').raty({
        readOnly: true,
        half: true,
        path: "https://cdnjs.cloudflare.com/ajax/libs/raty/2.7.1/images",
        score: function() {
            return $(this).attr("data-score");
        }
    });

    // ⭐ CLICK ON RATING → OPEN MODAL
    $('.rating').on('click', function() {
        let id = $(this).attr("data-id");
        openRatingModal(id);
    });
</script>