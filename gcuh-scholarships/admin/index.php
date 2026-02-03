<?php include 'includes/security.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - GCUH</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <?php include 'css/style.css.php'; ?>
</head>
<body class="bg-gray-100">
    <?php include 'includes/header.php';?>

    <div class="flex pt-16">
        
    <?php include 'includes/sidebar.php';?>

        <main class="flex-1 p-8 ml-64"> 
            <h2 class="text-3xl font-bold text-gray-800 mb-6">Dashboard Summary</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white p-6 rounded-lg shadow-lg border-l-4 border-accent">
                    <p class="text-sm font-medium text-gray-500">Pending Applications</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1">45</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-lg border-l-4 border-accent">
                    <p class="text-sm font-medium text-gray-500">Registered Students</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1">2,100</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-lg border-l-4 border-accent">
                    <p class="text-sm font-medium text-gray-500">Active Scholarship Types</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1">8</p>
                </div>
            </div>

            <div class="mt-8 bg-white p-6 rounded-lg shadow-lg">
                <h3 class="text-xl font-semibold text-gray-800 mb-4">Quick Actions</h3>
                <p class="text-gray-600">Use the sidebar to navigate and manage <b>Users</b>, <b>Scholarships</b>, and the <b>Grading System</b>.</p>
                <div class="mt-4 space-x-4">
                    <a href="manage_scholarships.php" class="bg-accent hover:bg-yellow-500 text-primary font-bold py-2 px-4 rounded transition duration-150">Review Applications</a>
                    <a href="manage_users.php" class="border border-primary text-primary hover:bg-gray-200 font-bold py-2 px-4 rounded transition duration-150">View All Users</a>
                </div>
            </div>

            </main>
    </div>

</body>
</html>


<select class="form-control">
                                                    <?php
                                                        $select = "SELECT * FROM category";
                                                        $result = mysqli_query($conn, $select);
                                                        while ($fetch = mysqli_fetch_assoc($result)) {
                                                            ?>
                                                                <option value="<?= $fetch['id'] ?>"><?= $fetch["category_name"] ?></option>
                                                            <?php
                                                        }
                                                    ?>
                                                </select>
                    </div>



                    <?php

if (isset($_POST["submit"])) {
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if (!empty($_POST["name"]) && !empty($_POST["price"]) && !empty($_POST["category"]) && !empty($_FILES["image"])) {
            $name = $_POST["name"];
            $price = $_POST["price"];
            $category = $_POST["category"];
            $image = $_FILES["image"];
            $img_name = $image["name"];
            $tmp_name = $image["tmp_name"];
            $path = "upload/" . $img_name;
            $upload = move_uploaded_file($tmp_name, $path);

            if ($upload) {
                $insert = "INSERT INTO products(name,price,category_id,image) VALUES('$name','$price','$category','$path')";
                $send = mysqli_query($conn, $insert);
                if ($send) {
?>
                    <script>
                        alert("product add successfuly");
                    </script>
                <?php
                } else {
                ?>
                    <script>
                        alert("product not add");
                    </script>
                <?php
                }
            } else {
                ?>
                <script>
                    alert("image not upload");
                </script>
            <?php
            }
        } else {
            ?>
            <script>
                alert("fill all fields");
            </script>
<?php
        }
    }
}


?>
</html>
