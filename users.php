<?php
session_start();
include_once "php/connect.php";

if(!isset($_SESSION['unique_id'])){
    header("location: login.php");
}

include_once "header.php";
?>

<body>
    <div class="wrapper">
        <section class="users">
            <header>
                <div class="content">
                    <?php
                    $sql = mysqli_query($conn, "SELECT * FROM users WHERE unique_id = {$_SESSION['unique_id']}");
                    if($sql && mysqli_num_rows($sql) > 0 ){
                        $row = mysqli_fetch_assoc($sql);
                    }

                    // fallback values
                    $img = $row['img'] ?? "default.png";
                    $name = ($row['fname'] ?? "Unknown") . " " . ($row['lname'] ?? "User");
                    $status = $row['status'] ?? "Offline now";
                    ?>
                    <img src="php/images/<?php echo $img; ?>" alt="">
                    <div class="details">
                        <span><?php echo $name; ?></span>
                       <div class="status-dot <?php echo ($status === "Offline now") ? "offline" : "online"; ?>"></div>
                       <p><?php echo ($status === "Offline now") ? "Offline" : "Online"; ?></p>

                    </div>
                </div>
                <a href="php/logout.php?logout_id=<?php echo $row['unique_id']; ?>" class="logout">Logout</a>
            </header>

            <div class="search">
                <span class="text">Select a user to start chat</span>
                <input type="text" placeholder="Enter name to search...">
                <button><i class="fas fa-search"></i></button>
            </div>

            <div class="users-list">
                <?php
                $current_user_id = $_SESSION['unique_id'];
                $users = mysqli_query($conn, "SELECT * FROM users WHERE unique_id != $current_user_id");
                if($users && mysqli_num_rows($users) > 0){
                    while($user = mysqli_fetch_assoc($users)){
                        $status_class = ($user['status'] === "Offline now") ? "offline" : "online";
                        $status_text = ($user['status'] === "Offline now") ? "Offline" : "Online";
                        echo '<a href="chat.php?user_id='.$user['unique_id'].'">
                                <div class="content">
                                    <img src="php/images/'.$user['img'].'" alt="">
                                    <div class="details">
                                        <span>'.$user['fname'].' '.$user['lname'].'</span>
                                        <div class="status-dot '.$status_class.'"></div>
                                        <p>'.$status_text.'</p>
                                    </div>
                                </div>
                              </a>';
                    }
                } else {
                    echo '<p class="text">No users available to chat</p>';
                }
                ?>
            </div>
        </section>
    </div>
    <script type="text/javascript" src="js/users.js"></script>
</body>
</html>