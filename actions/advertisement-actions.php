<?php

include '../config/database.php';

if(isset($_POST['add_ad'])){

    $property_no = $_POST['property_no'];
    $platform = $_POST['platform'];
    $ad_date = $_POST['ad_date'];

    $query = "INSERT INTO advertisement(property_no, platform, ad_date)
              VALUES('$property_no', '$platform', '$ad_date')";

    mysqli_query($conn, $query);

    echo "
    <script>
        alert('Advertisement added successfully!');
        window.location.href='../pages/advertisements/ad-list.php';
    </script>
    ";
}

if(isset($_POST['update_ad'])){

    $id = $_POST['ad_id'];
    $property_no = $_POST['property_no'];
    $platform = $_POST['platform'];
    $ad_date = $_POST['ad_date'];

    $query = "UPDATE advertisement
              SET property_no='$property_no',
                  platform='$platform',
                  ad_date='$ad_date'
              WHERE ad_id='$id'";

    mysqli_query($conn, $query);

    echo "
    <script>
        alert('Advertisement updated successfully!');
        window.location.href='../pages/advertisements/ad-list.php';
    </script>
    ";
}

if(isset($_GET['delete'])){

    $id = $_GET['delete'];

    $query = "DELETE FROM advertisement WHERE ad_id='$id'";

    mysqli_query($conn, $query);

    echo "
    <script>
        alert('Advertisement deleted successfully!');
        window.location.href='../pages/advertisements/ad-list.php';
    </script>
    ";
}

?>